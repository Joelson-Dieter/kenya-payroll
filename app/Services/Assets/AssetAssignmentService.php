<?php

namespace App\Services\Assets;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetMovement;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssetAssignmentService
{
    /**
     * Issue an asset to an employee or department.
     *
     * The company ID must come from the authenticated tenant context,
     * never directly from an untrusted form submission.
     */
    public function issue(
        int $companyId,
        int $assetId,
        int $quantity,
        ?int $employeeId,
        ?int $departmentId,
        int $issuedBy,
        array $options = []
    ): AssetAssignment {
        if (($employeeId === null) === ($departmentId === null)) {
            throw ValidationException::withMessages([
                'assignment_target' => 'Select exactly one employee or department.',
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'The issue quantity must be at least 1.',
            ]);
        }

        return DB::transaction(function () use (
            $companyId,
            $assetId,
            $quantity,
            $employeeId,
            $departmentId,
            $issuedBy,
            $options
        ) {
            $asset = Asset::query()
                ->where('company_id', $companyId)
                ->lockForUpdate()
                ->findOrFail($assetId);

            $this->validateAssetCanBeIssued($asset, $quantity);

            if ($employeeId !== null) {
                $employee = Employee::query()
                    ->where('company_id', $companyId)
                    ->find($employeeId);

                if (!$employee) {
                    throw ValidationException::withMessages([
                        'employee_id' => 'The selected employee does not belong to this company.',
                    ]);
                }
            }

            if ($departmentId !== null) {
                $department = Department::query()
                    ->where('company_id', $companyId)
                    ->find($departmentId);

                if (!$department) {
                    throw ValidationException::withMessages([
                        'department_id' => 'The selected department does not belong to this company.',
                    ]);
                }
            }

            $previousStatus = $asset->status;

            $assignment = AssetAssignment::create([
                'company_id' => $companyId,
                'asset_id' => $asset->id,
                'employee_id' => $employeeId,
                'department_id' => $departmentId,
                'quantity' => $quantity,
                'quantity_returned' => 0,
                'issued_at' => $options['issued_at'] ?? now()->toDateString(),
                'expected_return_at' => $options['expected_return_at'] ?? null,
                'condition_on_issue' => $options['condition_on_issue'] ?? $asset->condition,
                'status' => 'issued',
                'issued_by' => $issuedBy,
                'notes' => $options['notes'] ?? null,
            ]);

            $asset->available_quantity -= $quantity;
            $asset->assigned_quantity += $quantity;

            $this->refreshAssetStatus($asset);

            $asset->save();

            $this->recordMovement(
                companyId: $companyId,
                asset: $asset,
                movementType: 'asset_issued',
                quantity: $quantity,
                fromStatus: $previousStatus,
                toStatus: $asset->status,
                performedBy: $issuedBy,
                reference: $assignment
            );

            return $assignment->load([
                'asset',
                'employee',
                'department',
            ]);
        }, 3);
    }

    /**
     * Return all or part of an asset assignment.
     *
     * Returned damaged items are moved into damaged stock,
     * rather than being counted as available.
     */
    public function returnAsset(
        int $companyId,
        int $assignmentId,
        int $quantity,
        int $receivedBy,
        string $conditionOnReturn = 'good',
        ?string $notes = null
    ): AssetAssignment {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'The return quantity must be at least 1.',
            ]);
        }

        $allowedConditions = ['good', 'fair', 'damaged'];

        if (!in_array($conditionOnReturn, $allowedConditions, true)) {
            throw ValidationException::withMessages([
                'condition_on_return' => 'Select a valid return condition.',
            ]);
        }

        return DB::transaction(function () use (
            $companyId,
            $assignmentId,
            $quantity,
            $receivedBy,
            $conditionOnReturn,
            $notes
        ) {
            $assignment = AssetAssignment::query()
                ->where('company_id', $companyId)
                ->lockForUpdate()
                ->findOrFail($assignmentId);

            $asset = Asset::query()
                ->where('company_id', $companyId)
                ->lockForUpdate()
                ->findOrFail($assignment->asset_id);

            $outstandingQuantity = (int) $assignment->quantity
                - (int) $assignment->quantity_returned;

            if ($outstandingQuantity < 1) {
                throw ValidationException::withMessages([
                    'assignment' => 'This assignment has already been fully returned.',
                ]);
            }

            if ($quantity > $outstandingQuantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$outstandingQuantity} item(s) remain outstanding.",
                ]);
            }

            if ($quantity > $asset->assigned_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The asset assigned quantity is inconsistent. Please review the asset register.',
                ]);
            }

            $previousStatus = $asset->status;

            $assignment->quantity_returned += $quantity;
            $assignment->condition_on_return = $conditionOnReturn;
            $assignment->received_by = $receivedBy;

            if ($notes !== null) {
                $assignment->notes = $notes;
            }

            $fullyReturned = $assignment->quantity_returned
                >= $assignment->quantity;

            $assignment->status = $fullyReturned
                ? 'returned'
                : 'partially_returned';

            $assignment->returned_at = $fullyReturned
                ? now()->toDateString()
                : null;

            $assignment->save();

            $asset->assigned_quantity -= $quantity;

            if ($conditionOnReturn === 'damaged') {
                $asset->damaged_quantity += $quantity;
                $asset->condition = 'damaged';
            } else {
                $asset->available_quantity += $quantity;
            }

            $this->refreshAssetStatus($asset);

            $asset->save();

            $this->recordMovement(
                companyId: $companyId,
                asset: $asset,
                movementType: $conditionOnReturn === 'damaged'
                    ? 'damaged_asset_returned'
                    : 'asset_returned',
                quantity: $quantity,
                fromStatus: $previousStatus,
                toStatus: $asset->status,
                performedBy: $receivedBy,
                reference: $assignment
            );

            return $assignment->load([
                'asset',
                'employee',
                'department',
            ]);
        }, 3);
    }

    /**
     * Validate the asset and available quantity before issuing.
     */
    private function validateAssetCanBeIssued(
        Asset $asset,
        int $quantity
    ): void {
        if ($asset->status === 'disposed') {
            throw ValidationException::withMessages([
                'asset_id' => 'Disposed assets cannot be issued.',
            ]);
        }

        if ($asset->tracking_type === 'individual' && $quantity !== 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Individual assets can only be issued one at a time.',
            ]);
        }

        if ($quantity > (int) $asset->available_quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'The requested quantity exceeds available stock.',
            ]);
        }
    }

    /**
     * Keep the overall asset status consistent with its quantities.
     */
    private function refreshAssetStatus(Asset $asset): void
    {
        if ($asset->available_quantity > 0) {
            $asset->status = 'available';
        } elseif ($asset->assigned_quantity > 0) {
            $asset->status = 'assigned';
        } elseif ($asset->maintenance_quantity > 0) {
            $asset->status = 'maintenance';
        } elseif ($asset->damaged_quantity > 0) {
            $asset->status = 'damaged';
        } else {
            $asset->status = 'disposed';
        }
    }

    /**
     * Record an auditable asset movement.
     */
    private function recordMovement(
        int $companyId,
        Asset $asset,
        string $movementType,
        int $quantity,
        string $fromStatus,
        string $toStatus,
        int $performedBy,
        AssetAssignment $reference
    ): void {
        $unitValue = (float) $asset->current_value;

        AssetMovement::create([
            'company_id' => $companyId,
            'asset_id' => $asset->id,
            'movement_type' => $movementType,
            'quantity' => $quantity,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'from_location_id' => $asset->asset_location_id,
            'to_location_id' => $asset->asset_location_id,
            'unit_value' => $unitValue,
            'total_value' => $unitValue * $quantity,
            'reference_type' => $reference::class,
            'reference_id' => $reference->id,
            'performed_by' => $performedBy,
            'movement_date' => now(),
            'metadata' => [
                'asset_tag' => $asset->asset_tag,
                'asset_name' => $asset->asset_name,
            ],
        ]);
    }
}
