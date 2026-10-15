<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeLeaveEntitlement;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use Illuminate\Validation\ValidationException;

class LeaveBalanceService
{
    /**
     * Calculate an employee's leave balance for a leave type and year.
     *
     * Balance = entitlement + carry forward + adjustments - approved leave.
     *
     * This service only reads leave records. It does not change payroll.
     */
    public function calculate(
        Employee $employee,
        LeaveType $leaveType,
        int $year
    ): array {
        if ($year < 2000 || $year > 2200) {
            throw ValidationException::withMessages([
                'year' => 'Please provide a valid entitlement year.',
            ]);
        }

        $this->ensureCompatibleCompany($employee, $leaveType);

        $entitlement = EmployeeLeaveEntitlement::query()
            ->where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->where('entitlement_year', $year)
            ->first();

        $entitledDays = (float) (
            $entitlement?->entitled_days
            ?? $leaveType->default_entitlement_days
            ?? 0
        );

        $carryForwardDays = (float) (
            $entitlement?->carry_forward_days ?? 0
        );

        $adjustmentDays = (float) (
            $entitlement?->adjustment_days ?? 0
        );

        $yearStart = sprintf('%04d-01-01', $year);
        $yearEnd = sprintf('%04d-12-31', $year);

        /*
         * The initial workflow will require each leave application to fall
         * within one calendar year. This avoids misallocating a cross-year
         * application to the wrong entitlement period.
         */
        $usedDays = (float) LeaveApplication::query()
            ->where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->where('status', LeaveApplication::STATUS_APPROVED)
            ->whereBetween('start_date', [$yearStart, $yearEnd])
            ->whereBetween('end_date', [$yearStart, $yearEnd])
            ->sum('requested_days');

        $totalAvailable = $entitledDays
            + $carryForwardDays
            + $adjustmentDays;

        return [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'year' => $year,
            'entitlement_id' => $entitlement?->id,
            'entitled_days' => round($entitledDays, 2),
            'carry_forward_days' => round($carryForwardDays, 2),
            'adjustment_days' => round($adjustmentDays, 2),
            'total_available_days' => round($totalAvailable, 2),
            'used_days' => round($usedDays, 2),
            'remaining_days' => round($totalAvailable - $usedDays, 2),
        ];
    }

    /**
     * Prevent using a leave type belonging to a different company.
     *
     * Null company IDs are temporarily permitted for trial records.
     * Once a company is configured, controllers must also enforce
     * the authenticated user's company access.
     */
    private function ensureCompatibleCompany(
        Employee $employee,
        LeaveType $leaveType
    ): void {
        if (
            $employee->company_id !== null
            && $leaveType->company_id !== null
            && (int) $employee->company_id !== (int) $leaveType->company_id
        ) {
            throw ValidationException::withMessages([
                'leave_type_id' => 'This leave type does not belong to the employee’s company.',
            ]);
        }
    }
}
