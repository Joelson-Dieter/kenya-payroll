<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetDisposal;
use App\Models\AssetMaintenance;
use App\Models\AssetMovement;
use App\Models\AssetTransfer;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AssetTransactionController extends Controller
{
    /**
     * Issue assets to an employee or department.
     */
    public function issue(Request $request, Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $validated = $request->validate([
            'employee_id' => ['nullable', 'integer'],
            'department_id' => ['nullable', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'issued_at' => ['nullable', 'date'],
            'expected_return_at' => ['nullable', 'date', 'after_or_equal:issued_at'],
            'condition_on_issue' => [
                'required',
                Rule::in(['good', 'fair', 'poor']),
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $hasEmployee = !empty($validated['employee_id']);
        $hasDepartment = !empty($validated['department_id']);

        if ($hasEmployee === $hasDepartment) {
            throw ValidationException::withMessages([
                'employee_id' => 'Select exactly one employee or department.',
                'department_id' => 'Select exactly one employee or department.',
            ]);
        }

        DB::transaction(function () use ($validated, $asset) {
            $lockedAsset = Asset::query()
                ->whereKey($asset->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            $companyId = (int) $lockedAsset->company_id;
            $quantity = (int) $validated['quantity'];

            if (
                $lockedAsset->tracking_type === 'individual'
                && $quantity !== 1
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'An individually tracked asset can only be issued one unit at a time.',
                ]);
            }

            if ((int) $lockedAsset->available_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient available quantity. Available: '
                        . (int) $lockedAsset->available_quantity,
                ]);
            }

            $employeeId = $validated['employee_id'] ?? null;
            $departmentId = $validated['department_id'] ?? null;

            if ($employeeId) {
                $exists = Employee::query()
                    ->where('id', $employeeId)
                    ->where('company_id', $companyId)
                    ->exists();

                if (!$exists) {
                    throw ValidationException::withMessages([
                        'employee_id' => 'The selected employee does not belong to this company.',
                    ]);
                }
            }

            if ($departmentId) {
                $exists = Department::query()
                    ->where('id', $departmentId)
                    ->where('company_id', $companyId)
                    ->exists();

                if (!$exists) {
                    throw ValidationException::withMessages([
                        'department_id' => 'The selected department does not belong to this company.',
                    ]);
                }
            }

            $assignment = AssetAssignment::create([
                'company_id' => $companyId,
                'asset_id' => $lockedAsset->id,
                'employee_id' => $employeeId,
                'department_id' => $departmentId,
                'quantity' => $quantity,
                'quantity_returned' => 0,
                'issued_at' => $validated['issued_at'] ?? now()->toDateString(),
                'expected_return_at' => $validated['expected_return_at'] ?? null,
                'condition_on_issue' => $validated['condition_on_issue'],
                'status' => 'issued',
                'issued_by' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $lockedAsset->available_quantity =
                (int) $lockedAsset->available_quantity - $quantity;

            $lockedAsset->assigned_quantity =
                (int) $lockedAsset->assigned_quantity + $quantity;

            $lockedAsset->save();

            $this->recordMovement(
                $lockedAsset,
                'asset_issued',
                $quantity,
                'available',
                'assigned',
                'asset_assignment',
                $assignment->id,
                [
                    'employee_id' => $employeeId,
                    'department_id' => $departmentId,
                ]
            );
        });

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Asset issued successfully.');
    }

    /**
     * Return all or part of an asset assignment.
     */
    public function returnAssignment(
        Request $request,
        AssetAssignment $assignment
    ) {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'condition_on_return' => [
                'required',
                Rule::in(['good', 'fair', 'poor', 'damaged']),
            ],
            'returned_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $assetId = $assignment->asset_id;

        DB::transaction(function () use ($validated, $assignment) {
            $lockedAssignment = AssetAssignment::query()
                ->whereKey($assignment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedAsset = Asset::query()
                ->whereKey($lockedAssignment->asset_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            if (
                (int) $lockedAssignment->company_id
                !== (int) $lockedAsset->company_id
            ) {
                abort(404);
            }

            $outstanding = (int) $lockedAssignment->quantity
                - (int) $lockedAssignment->quantity_returned;

            $quantity = (int) $validated['quantity'];

            if ($quantity > $outstanding || $outstanding < 1) {
                throw ValidationException::withMessages([
                    'quantity' => "The outstanding quantity on this assignment is {$outstanding}.",
                ]);
            }

            if (
                $lockedAsset->tracking_type === 'individual'
                && $quantity !== 1
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'An individually tracked asset must be returned one unit at a time.',
                ]);
            }

            if ((int) $lockedAsset->assigned_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The asset assigned quantity is insufficient for this return. Please reconcile the asset register.',
                ]);
            }

            $lockedAssignment->quantity_returned =
                (int) $lockedAssignment->quantity_returned + $quantity;

            $lockedAssignment->condition_on_return =
                $validated['condition_on_return'];

            $fullyReturned =
                $lockedAssignment->quantity_returned
                >= $lockedAssignment->quantity;

            $lockedAssignment->status = $fullyReturned
                ? 'returned'
                : 'partially_returned';

            $lockedAssignment->returned_at = $fullyReturned
                ? ($validated['returned_at'] ?? now()->toDateString())
                : null;

            if (!empty($validated['notes'])) {
                $lockedAssignment->notes = trim(
                    ($lockedAssignment->notes ?? '')
                    . "\nReturn: "
                    . $validated['notes']
                );
            }

            $lockedAssignment->received_by = auth()->id();
            $lockedAssignment->save();

            $lockedAsset->assigned_quantity =
                (int) $lockedAsset->assigned_quantity - $quantity;

            if ($validated['condition_on_return'] === 'damaged') {
                $lockedAsset->damaged_quantity =
                    (int) $lockedAsset->damaged_quantity + $quantity;
            } else {
                $lockedAsset->available_quantity =
                    (int) $lockedAsset->available_quantity + $quantity;
            }

            $lockedAsset->save();

            $this->recordMovement(
                $lockedAsset,
                'asset_returned',
                $quantity,
                'assigned',
                $validated['condition_on_return'] === 'damaged'
                    ? 'damaged'
                    : 'available',
                'asset_assignment',
                $lockedAssignment->id,
                [
                    'condition_on_return' => $validated['condition_on_return'],
                    'fully_returned' => $fullyReturned,
                ]
            );
        });

        return redirect()
            ->route('assets.show', $assetId)
            ->with('success', 'Asset return recorded successfully.');
    }

    /**
     * Transfer custody from one employee/department to another.
     */
    public function transferAssignment(
        Request $request,
        AssetAssignment $assignment
    ) {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'to_employee_id' => ['nullable', 'integer'],
            'to_department_id' => ['nullable', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'transfer_date' => ['nullable', 'date'],
            'reason' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $hasEmployee = !empty($validated['to_employee_id']);
        $hasDepartment = !empty($validated['to_department_id']);

        if ($hasEmployee === $hasDepartment) {
            throw ValidationException::withMessages([
                'to_employee_id' => 'Select exactly one destination employee or department.',
                'to_department_id' => 'Select exactly one destination employee or department.',
            ]);
        }

        $assetId = $assignment->asset_id;

        DB::transaction(function () use ($validated, $assignment) {
            $lockedAssignment = AssetAssignment::query()
                ->whereKey($assignment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedAsset = Asset::query()
                ->whereKey($lockedAssignment->asset_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            if (
                (int) $lockedAssignment->company_id
                !== (int) $lockedAsset->company_id
            ) {
                abort(404);
            }

            $quantity = (int) $validated['quantity'];

            $outstanding = (int) $lockedAssignment->quantity
                - (int) $lockedAssignment->quantity_returned;

            if ($quantity > $outstanding || $outstanding < 1) {
                throw ValidationException::withMessages([
                    'quantity' => "The outstanding quantity on this assignment is {$outstanding}.",
                ]);
            }

            if (
                $lockedAsset->tracking_type === 'individual'
                && $quantity !== 1
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'An individually tracked asset can only be transferred one unit at a time.',
                ]);
            }

            $companyId = (int) $lockedAsset->company_id;

            $employeeId = $validated['to_employee_id'] ?? null;
            $departmentId = $validated['to_department_id'] ?? null;

            if ($employeeId) {
                $exists = Employee::query()
                    ->where('id', $employeeId)
                    ->where('company_id', $companyId)
                    ->exists();

                if (!$exists) {
                    throw ValidationException::withMessages([
                        'to_employee_id' => 'The destination employee does not belong to this company.',
                    ]);
                }
            }

            if ($departmentId) {
                $exists = Department::query()
                    ->where('id', $departmentId)
                    ->where('company_id', $companyId)
                    ->exists();

                if (!$exists) {
                    throw ValidationException::withMessages([
                        'to_department_id' => 'The destination department does not belong to this company.',
                    ]);
                }
            }

            $transferDate = $validated['transfer_date']
                ?? now()->toDateString();

            $oldEmployeeId = $lockedAssignment->employee_id;
            $oldDepartmentId = $lockedAssignment->department_id;

            $lockedAssignment->quantity_returned =
                (int) $lockedAssignment->quantity_returned + $quantity;

            $lockedAssignment->condition_on_return = 'good';

            $fullyTransferred =
                $lockedAssignment->quantity_returned
                >= $lockedAssignment->quantity;

            $lockedAssignment->status = $fullyTransferred
                ? 'transferred'
                : 'partially_transferred';

            $lockedAssignment->returned_at = $fullyTransferred
                ? $transferDate
                : null;

            $lockedAssignment->save();

            $newAssignment = AssetAssignment::create([
                'company_id' => $companyId,
                'asset_id' => $lockedAsset->id,
                'employee_id' => $employeeId,
                'department_id' => $departmentId,
                'quantity' => $quantity,
                'quantity_returned' => 0,
                'issued_at' => $transferDate,
                'condition_on_issue' => 'good',
                'status' => 'issued',
                'issued_by' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $transfer = AssetTransfer::create([
                'company_id' => $companyId,
                'asset_id' => $lockedAsset->id,
                'quantity' => $quantity,
                'from_employee_id' => $oldEmployeeId,
                'from_department_id' => $oldDepartmentId,
                'to_employee_id' => $employeeId,
                'to_department_id' => $departmentId,
                'transfer_date' => $transferDate,
                'status' => 'completed',
                'transferred_by' => auth()->id(),
                'reason' => $validated['reason'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $this->recordMovement(
                $lockedAsset,
                'asset_custody_transfer',
                $quantity,
                'assigned',
                'assigned',
                'asset_transfer',
                $transfer->id,
                [
                    'from_assignment_id' => $lockedAssignment->id,
                    'to_assignment_id' => $newAssignment->id,
                    'from_employee_id' => $oldEmployeeId,
                    'from_department_id' => $oldDepartmentId,
                    'to_employee_id' => $employeeId,
                    'to_department_id' => $departmentId,
                ]
            );
        });

        return redirect()
            ->route('assets.show', $assetId)
            ->with('success', 'Asset custody transferred successfully.');
    }

    /**
     * Send available assets for maintenance.
     */
    public function startMaintenance(Request $request, Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'maintenance_type' => ['required', 'string', 'max:50'],
            'issue_description' => ['required', 'string', 'max:5000'],
            'service_provider' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'expected_completion_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'condition_before' => [
                'nullable',
                Rule::in(['good', 'fair', 'poor', 'damaged']),
            ],
            'maintenance_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated, $asset) {
            $lockedAsset = Asset::query()
                ->whereKey($asset->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            $quantity = (int) $validated['quantity'];

            if (
                $lockedAsset->tracking_type === 'individual'
                && $quantity !== 1
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'An individually tracked asset can only be sent for maintenance one unit at a time.',
                ]);
            }

            if ((int) $lockedAsset->available_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient available quantity for maintenance. Available: '
                        . (int) $lockedAsset->available_quantity,
                ]);
            }

            $maintenance = AssetMaintenance::create([
                'company_id' => $lockedAsset->company_id,
                'asset_id' => $lockedAsset->id,
                'quantity' => $quantity,
                'maintenance_type' => $validated['maintenance_type'],
                'issue_description' => $validated['issue_description'],
                'service_provider' => $validated['service_provider'] ?? null,
                'start_date' => $validated['start_date'] ?? now()->toDateString(),
                'expected_completion_date' => $validated['expected_completion_date'] ?? null,
                'maintenance_cost' => $validated['maintenance_cost'] ?? 0,
                'status' => 'in_progress',
                'condition_before' => $validated['condition_before'] ?? null,
                'recorded_by' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $lockedAsset->available_quantity =
                (int) $lockedAsset->available_quantity - $quantity;

            $lockedAsset->maintenance_quantity =
                (int) $lockedAsset->maintenance_quantity + $quantity;

            $lockedAsset->save();

            $this->recordMovement(
                $lockedAsset,
                'maintenance_started',
                $quantity,
                'available',
                'maintenance',
                'asset_maintenance',
                $maintenance->id,
                [
                    'maintenance_type' => $maintenance->maintenance_type,
                    'service_provider' => $maintenance->service_provider,
                ]
            );
        });

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Asset sent for maintenance successfully.');
    }

    /**
     * Complete a maintenance record and return assets to stock
     * or classify them as damaged.
     */
    public function completeMaintenance(
        Request $request,
        AssetMaintenance $maintenance
    ) {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'condition_after' => [
                'required',
                Rule::in(['good', 'fair', 'poor', 'damaged']),
            ],
            'completed_at' => ['nullable', 'date'],
            'maintenance_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $assetId = $maintenance->asset_id;

        DB::transaction(function () use ($validated, $maintenance) {
            $lockedMaintenance = AssetMaintenance::query()
                ->whereKey($maintenance->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedAsset = Asset::query()
                ->whereKey($lockedMaintenance->asset_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            if (
                (int) $lockedMaintenance->company_id
                !== (int) $lockedAsset->company_id
            ) {
                abort(404);
            }

            if ($lockedMaintenance->status === 'completed') {
                throw ValidationException::withMessages([
                    'maintenance' => 'This maintenance record has already been completed.',
                ]);
            }

            if ($lockedMaintenance->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'maintenance' => 'A cancelled maintenance record cannot be completed.',
                ]);
            }

            $quantity = (int) $lockedMaintenance->quantity;

            if ((int) $lockedAsset->maintenance_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'maintenance' => 'The maintenance quantity exceeds the asset maintenance balance. Please reconcile the asset register.',
                ]);
            }

            $lockedMaintenance->status = 'completed';
            $lockedMaintenance->condition_after = $validated['condition_after'];
            $lockedMaintenance->completed_at =
                $validated['completed_at'] ?? now()->toDateString();

            if (isset($validated['maintenance_cost'])) {
                $lockedMaintenance->maintenance_cost =
                    $validated['maintenance_cost'];
            }

            if (!empty($validated['notes'])) {
                $lockedMaintenance->notes = trim(
                    ($lockedMaintenance->notes ?? '')
                    . "\nCompletion: "
                    . $validated['notes']
                );
            }

            $lockedMaintenance->save();

            $lockedAsset->maintenance_quantity =
                (int) $lockedAsset->maintenance_quantity - $quantity;

            if ($validated['condition_after'] === 'damaged') {
                $lockedAsset->damaged_quantity =
                    (int) $lockedAsset->damaged_quantity + $quantity;
            } else {
                $lockedAsset->available_quantity =
                    (int) $lockedAsset->available_quantity + $quantity;
            }

            $lockedAsset->save();

            $this->recordMovement(
                $lockedAsset,
                'maintenance_completed',
                $quantity,
                'maintenance',
                $validated['condition_after'] === 'damaged'
                    ? 'damaged'
                    : 'available',
                'asset_maintenance',
                $lockedMaintenance->id,
                [
                    'condition_after' => $validated['condition_after'],
                    'maintenance_cost' => $lockedMaintenance->maintenance_cost,
                ]
            );
        });

        return redirect()
            ->route('assets.show', $assetId)
            ->with('success', 'Maintenance completed and asset quantities updated.');
    }

    /**
     * Dispose of available or damaged assets from a selected location.
     *
     * Location stock, asset balances, disposal record and movement ledger
     * are updated together. If any operation fails, the transaction rolls back.
     */
    public function dispose(Request $request, Asset $asset)
    {
        $this->ensureAdministrator();
        $this->ensureAssetAccess($asset);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'disposal_from' => [
                'required',
                Rule::in(['available', 'damaged']),
            ],
            'asset_location_id' => ['required', 'integer'],
            'disposal_date' => ['required', 'date'],
            'disposal_method' => ['nullable', 'string', 'max:50'],
            'reason' => ['required', 'string', 'max:5000'],
            'unit_value_at_disposal' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'proceeds' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated, $asset) {
            $lockedAsset = Asset::query()
                ->whereKey($asset->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAssetAccess($lockedAsset);

            $companyId = (int) $lockedAsset->company_id;
            $quantity = (int) $validated['quantity'];
            $locationId = (int) $validated['asset_location_id'];
            $source = $validated['disposal_from'];

            if (
                $lockedAsset->tracking_type === 'individual'
                && $quantity !== 1
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'An individually tracked asset can only be disposed of one unit at a time.',
                ]);
            }

            $sourceBalance = $source === 'available'
                ? (int) $lockedAsset->available_quantity
                : (int) $lockedAsset->damaged_quantity;

            if ($sourceBalance < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Insufficient {$source} quantity. Available: {$sourceBalance}.",
                ]);
            }

            /*
             * Lock the stock row for this asset and physical location.
             * The stock table stores total quantity per location, not
             * separate available and damaged balances.
             */
            $locationStock = DB::table('asset_location_stocks')
                ->where('company_id', $companyId)
                ->where('asset_id', $lockedAsset->id)
                ->where('asset_location_id', $locationId)
                ->lockForUpdate()
                ->first();

            if (!$locationStock) {
                throw ValidationException::withMessages([
                    'asset_location_id' => 'The selected location does not have a stock record for this asset.',
                ]);
            }

            if ((int) $locationStock->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The selected location does not have enough physical stock for this disposal. Location balance: '
                        . (int) $locationStock->quantity,
                ]);
            }

            $unitValue = (float) (
                $validated['unit_value_at_disposal'] ?? 0
            );

            $totalValue = round($unitValue * $quantity, 2);
            $proceeds = (float) ($validated['proceeds'] ?? 0);

            $disposal = AssetDisposal::create([
                'company_id' => $companyId,
                'asset_id' => $lockedAsset->id,
                'quantity' => $quantity,
                'disposal_date' => $validated['disposal_date'],
                'disposal_method' => $validated['disposal_method'] ?? null,
                'reason' => $validated['reason'],
                'unit_value_at_disposal' => $unitValue,
                'total_value_at_disposal' => $totalValue,
                'proceeds' => $proceeds,
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            // Reduce the selected source balance on the asset register.
            if ($source === 'available') {
                $lockedAsset->available_quantity =
                    (int) $lockedAsset->available_quantity - $quantity;
            } else {
                $lockedAsset->damaged_quantity =
                    (int) $lockedAsset->damaged_quantity - $quantity;
            }

            $lockedAsset->disposed_quantity =
                (int) $lockedAsset->disposed_quantity + $quantity;

            $lockedAsset->save();

            // Reduce the physical stock at the selected location.
            $newLocationQuantity =
                (int) $locationStock->quantity - $quantity;

            if ($newLocationQuantity === 0) {
                DB::table('asset_location_stocks')
                    ->where('company_id', $companyId)
                    ->where('asset_id', $lockedAsset->id)
                    ->where('asset_location_id', $locationId)
                    ->delete();
            } else {
                DB::table('asset_location_stocks')
                    ->where('company_id', $companyId)
                    ->where('asset_id', $lockedAsset->id)
                    ->where('asset_location_id', $locationId)
                    ->update([
                        'quantity' => $newLocationQuantity,
                        'updated_at' => now(),
                    ]);
            }

            $this->recordMovement(
                $lockedAsset,
                'asset_disposed',
                $quantity,
                $source,
                'disposed',
                'asset_disposal',
                $disposal->id,
                [
                    'disposal_from' => $source,
                    'asset_location_id' => $locationId,
                    'disposal_date' => $validated['disposal_date'],
                    'disposal_method' => $validated['disposal_method'] ?? null,
                    'reason' => $validated['reason'],
                    'unit_value_at_disposal' => $unitValue,
                    'total_value_at_disposal' => $totalValue,
                    'proceeds' => $proceeds,
                    'approved_by' => auth()->id(),
                ],
                $unitValue
            );
        });

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Asset disposal recorded successfully. Asset quantities and location stock have been updated.');
    }

    /**
     * Record a central asset movement.
     */
    protected function recordMovement(
        Asset $asset,
        string $type,
        int $quantity,
        ?string $fromStatus,
        ?string $toStatus,
        ?string $referenceType = null,
        ?int $referenceId = null,
        array $metadata = [],
        ?float $unitValueOverride = null
    ): void {
        $unitValue = $unitValueOverride ?? (float) (
            $asset->current_value
            ?? $asset->purchase_cost
            ?? 0
        );

        AssetMovement::create([
            'company_id' => $asset->company_id,
            'asset_id' => $asset->id,
            'movement_type' => $type,
            'quantity' => $quantity,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'unit_value' => $unitValue,
            'total_value' => round($unitValue * $quantity, 2),
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'performed_by' => auth()->id(),
            'movement_date' => now(),
            'metadata' => $metadata,
        ]);
    }

    /**
     * Ensure the current user is authorised to manage assets.
     */
    protected function ensureAdministrator(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isAdministrator(),
            403,
            'You are not authorised to manage company assets.'
        );
    }

    /**
     * Enforce company-level asset isolation.
     */
    protected function ensureAssetAccess(Asset $asset): void
    {
        $user = auth()->user();

        abort_unless($user, 403);

        if ($user->isSuperAdmin()) {
            return;
        }

        abort_unless(
            $user->isCompanyAdmin()
                && (int) $user->company_id === (int) $asset->company_id,
            404
        );
    }
}
