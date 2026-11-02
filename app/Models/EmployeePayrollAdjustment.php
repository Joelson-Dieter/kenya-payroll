<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class EmployeePayrollAdjustment extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Statuses
    |--------------------------------------------------------------------------
    */

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Attributes
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'employee_id',
        'payroll_adjustment_id',
        'employee_assignment_id',
        'amount',
        'rate',
        'effective_from',
        'effective_to',
        'recurring',
        'status',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'rate' => 'decimal:4',

            'effective_from' => 'date',
            'effective_to' => 'date',

            'recurring' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Employee receiving this payroll adjustment.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Master payroll adjustment configuration.
     */
    public function payrollAdjustment(): BelongsTo
    {
        return $this->belongsTo(
            PayrollAdjustment::class,
            'payroll_adjustment_id'
        );
    }

    /**
     * Employee assignment/history record to which this
     * payroll adjustment belongs.
     *
     * This allows payroll adjustments to remain tied to the
     * employee's department, position, salary and other
     * assignment details that were effective at the time.
     */
    public function employeeAssignment(): BelongsTo
    {
        return $this->belongsTo(
            EmployeeAssignment::class,
            'employee_assignment_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Only active assignments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_ACTIVE
        );
    }

    /**
     * Only inactive assignments.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_INACTIVE
        );
    }

    /**
     * Assignments belonging to an employee.
     */
    public function scopeForEmployee(
        Builder $query,
        int|Employee $employee
    ): Builder {
        $employeeId = $employee instanceof Employee
            ? $employee->getKey()
            : $employee;

        return $query->where(
            'employee_id',
            $employeeId
        );
    }

    /**
     * Assignments belonging to a particular employee assignment/history record.
     */
    public function scopeForEmployeeAssignment(
        Builder $query,
        int|EmployeeAssignment $assignment
    ): Builder {
        $assignmentId = $assignment instanceof EmployeeAssignment
            ? $assignment->getKey()
            : $assignment;

        return $query->where(
            'employee_assignment_id',
            $assignmentId
        );
    }

    /**
     * Assignments using a particular payroll adjustment.
     */
    public function scopeForAdjustment(
        Builder $query,
        int|PayrollAdjustment $adjustment
    ): Builder {
        $adjustmentId = $adjustment instanceof PayrollAdjustment
            ? $adjustment->getKey()
            : $adjustment;

        return $query->where(
            'payroll_adjustment_id',
            $adjustmentId
        );
    }

    /**
     * Assignments effective on a particular date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        $date = $date
            ? Carbon::parse($date)->toDateString()
            : now()->toDateString();

        return $query
            ->whereDate(
                'effective_from',
                '<=',
                $date
            )
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        
                        '>=',
                        $date
                    );
            });
    }

    /**
     * Current active assignments.
     */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query
            ->active()
            ->effectiveOn();
    }

    /**
     * Upcoming assignments.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate(
            'effective_from',
            '>',
            now()->toDateString()
        );
    }

    /**
     * Expired assignments.
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query
            ->whereNotNull('effective_to')
            ->whereDate(
                'effective_to',
                '<',
                now()->toDateString()
            );
    }

    /**
     * Recurring assignments.
     */
    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where(
            'recurring',
            true
        );
    }

    /**
     * One-off assignments.
     */
    public function scopeOneOff(Builder $query): Builder
    {
        return $query->where(
            'recurring',
            false
        );
    }

    /**
     * Order assignments for payroll/history screens.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    /*
    |--------------------------------------------------------------------------
    | Date Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether this assignment is effective today.
     */
    public function isEffective(): bool
    {
        return $this->isEffectiveOn(now());
    }

    /**
     * Determine whether the assignment is effective on a date.
     */
    public function isEffectiveOn(
        Carbon|string|null $date = null
    ): bool {
        $date = $date
            ? Carbon::parse($date)
            : now();

        $date = $date->startOfDay();

        if (
            $this->effective_from &&
            $this->effective_from->startOfDay()->gt($date)
        ) {
            return false;
        }

        if (
            $this->effective_to &&
            $this->effective_to->startOfDay()->lt($date)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the assignment is currently usable.
     */
    public function isCurrent(): bool
    {
        return $this->isActive()
            && $this->isEffective();
    }

    /**
     * Determine whether the assignment has expired.
     */
    public function isExpired(): bool
    {
        if (!$this->effective_to) {
            return false;
        }

        return $this->effective_to
            ->startOfDay()
            ->lt(now()->startOfDay());
    }

    /**
     * Determine whether the assignment starts in the future.
     */
    public function isUpcoming(): bool
    {
        if (!$this->effective_from) {
            return false;
        }

        return $this->effective_from
            ->startOfDay()
            ->gt(now()->startOfDay());
    }

    /*
    |--------------------------------------------------------------------------
    | Assignment Business Rules
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether this assignment overlaps a date range.
     */
    public function overlaps(
        Carbon|string $startDate,
        Carbon|string|null $endDate = null
    ): bool {
        $startDate = Carbon::parse($startDate)->startOfDay();

        $endDate = $endDate
            ? Carbon::parse($endDate)->startOfDay()
            : null;

        if (
            $endDate &&
            $startDate->gt($endDate)
        ) {
            return false;
        }

        /*
        | Assignment starts after the requested period.
        */
        if (
            $this->effective_from &&
            $endDate &&
            $this->effective_from
                ->startOfDay()
                ->gt($endDate)
        ) {
            return false;
        }

        /*
        | Assignment ends before the requested period.
        */
        if (
            $this->effective_to &&
            $this->effective_to
                ->startOfDay()
                ->lt($startDate)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether another employee payroll adjustment overlaps
     * this adjustment for the same employee and adjustment definition.
     */
    public function overlapsAssignment(
        self $assignment
    ): bool {
        if (
            $this->employee_id !==
            $assignment->employee_id
        ) {
            return false;
        }

        if (
            $this->payroll_adjustment_id !==
            $assignment->payroll_adjustment_id
        ) {
            return false;
        }

        if (
            !$this->effective_from ||
            !$assignment->effective_from
        ) {
            return false;
        }

        $thisStart = $this->effective_from;
        $thisEnd = $this->effective_to;

        $otherStart = $assignment->effective_from;
        $otherEnd = $assignment->effective_to;

        if (
            $thisEnd !== null &&
            $thisEnd->lt($otherStart)
        ) {
            return false;
        }

        if (
            $otherEnd !== null &&
            $otherEnd->lt($thisStart)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether this assignment conflicts with another
     * assignment while considering only active records.
     */
    public function conflictsWith(
        self $assignment
    ): bool {
        if (
            !$this->isActive() ||
            !$assignment->isActive()
        ) {
            return false;
        }

        return $this->overlapsAssignment($assignment);
    }

    /*
    |--------------------------------------------------------------------------
    | Calculation Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine the calculation type inherited from the master adjustment.
     */
    public function getCalculationTypeAttribute(): ?string
    {
        return $this->payrollAdjustment?->calculation_type;
    }

    /**
     * Determine the adjustment type inherited from the master adjustment.
     */
    public function getAdjustmentTypeAttribute(): ?string
    {
        return $this->payrollAdjustment?->adjustment_type;
    }

    /**
     * Determine whether this assignment is an allowance.
     */
    public function isAllowance(): bool
    {
        return $this->payrollAdjustment?->isAllowance() ?? false;
    }

    /**
     * Determine whether this assignment is a benefit.
     */
    public function isBenefit(): bool
    {
        return $this->payrollAdjustment?->isBenefit() ?? false;
    }

    /**
     * Determine whether this assignment is a deduction.
     */
    public function isDeduction(): bool
    {
        return $this->payrollAdjustment?->isDeduction() ?? false;
    }

    /**
     * Determine whether this assignment is an earning.
     */
    public function isEarning(): bool
    {
        return $this->payrollAdjustment?->isEarning() ?? false;
    }

    /**
     * Determine whether the master adjustment is taxable.
     */
    public function isTaxable(): bool
    {
        return (bool) (
            $this->payrollAdjustment?->taxable
        );
    }

    /**
     * Determine whether the master adjustment is pensionable.
     */
    public function isPensionable(): bool
    {
        return (bool) (
            $this->payrollAdjustment?->pensionable
        );
    }

    /**
     * Determine whether the master adjustment is statutory.
     */
    public function isStatutory(): bool
    {
        return (bool) (
            $this->payrollAdjustment?->statutory
        );
    }

    /**
     * Calculate the final assignment amount.
     *
     * Employee-specific amount/rate takes precedence over the
     * master adjustment default value.
     */
    public function calculateAmount(
        float $baseAmount = 0,
        ?float $basicSalary = null
    ): float {
        $adjustment = $this->payrollAdjustment;

        if (!$adjustment) {
            return 0.00;
        }

        $basicSalary ??= $baseAmount;

        /*
        | Fixed assignments use the employee-specific amount
        | when supplied; otherwise use the master default.
        */
        if ($adjustment->isFixed()) {
            $amount = $this->amount !== null
                ? (float) $this->amount
                : (float) $adjustment->default_value;

            return $adjustment->applyLimits($amount);
        }

        /*
        | Percentage assignments use the employee-specific rate
        | when supplied; otherwise use the master default rate.
        */
        $rate = $this->rate !== null
            ? (float) $this->rate
            : (float) $adjustment->default_value;

        if ($adjustment->isPercentage()) {
            return $adjustment->applyLimits(
                $baseAmount * ($rate / 100)
            );
        }

        if ($adjustment->isPercentageOfBasic()) {
            return $adjustment->applyLimits(
                $basicSalary * ($rate / 100)
            );
        }

        return 0.00;
    }

    /**
     * Return the effective employee-specific value.
     */
    public function getEffectiveValueAttribute(): float
    {
        if (
            $this->payrollAdjustment &&
            $this->payrollAdjustment->isFixed()
        ) {
            return (float) (
                $this->amount
                ?? $this->payrollAdjustment->default_value
                ?? 0
            );
        }

        return (float) (
            $this->rate
            ?? $this->payrollAdjustment?->default_value
            ?? 0
        );
    }

    /**
     * Determine whether the assignment overrides the master value.
     */
    public function hasCustomValue(): bool
    {
        if (!$this->payrollAdjustment) {
            return $this->amount !== null ||
                $this->rate !== null;
        }

        if ($this->payrollAdjustment->isFixed()) {
            return $this->amount !== null;
        }

        return $this->rate !== null;
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    public function getEmployeeNameAttribute(): string
    {
        if (!$this->employee) {
            return 'Employee';
        }

        return $this->employee->full_name
            ?? $this->employee->name
            ?? trim(
                collect([
                    $this->employee->first_name ?? null,
                    $this->employee->middle_name ?? null,
                    $this->employee->last_name ?? null,
                ])
                    ->filter()
                    ->implode(' ')
            )
            ?: 'Employee';
    }

    public function getAdjustmentNameAttribute(): string
    {
        return $this->payrollAdjustment?->name
            ?? 'Payroll Adjustment';
    }

    public function getAdjustmentCodeAttribute(): ?string
    {
        return $this->payrollAdjustment?->code;
    }

    public function getAdjustmentTypeLabelAttribute(): string
    {
        return $this->payrollAdjustment?->type_label
            ?? 'Adjustment';
    }

    public function getCalculationTypeLabelAttribute(): string
    {
        return $this->payrollAdjustment?->calculation_type_label
            ?? 'Calculation';
    }

    /**
     * Return the assignment/history display name.
     */
    public function getEmployeeAssignmentNameAttribute(): string
    {
        if (!$this->employeeAssignment) {
            return 'No assignment linked';
        }

        return $this->employeeAssignment->display_name
            ?: 'Employee Assignment';
    }

    /**
     * Return the department attached to the employee assignment.
     */
    public function getAssignmentDepartmentNameAttribute(): ?string
    {
        return $this->employeeAssignment?->department?->name;
    }

    /**
     * Return the position attached to the employee assignment.
     */
    public function getAssignmentPositionNameAttribute(): ?string
    {
        return $this->employeeAssignment?->position?->name;
    }

    /**
     * Return the assignment effective-from date.
     */
    public function getAssignmentEffectiveFromAttribute(): ?Carbon
    {
        return $this->employeeAssignment?->effective_from;
    }

    /**
     * Return the assignment effective-to date.
     */
    public function getAssignmentEffectiveToAttribute(): ?Carbon
    {
        return $this->employeeAssignment?->effective_to;
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->isCurrent()) {
            return 'Current';
        }

        if ($this->isUpcoming()) {
            return 'Upcoming';
        }

        if ($this->isExpired()) {
            return 'Expired';
        }

        return match ($this->status) {
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
            default => ucfirst((string) $this->status),
        };
    }

    public function getFormattedAmountAttribute(): ?string
    {
        if ($this->amount === null) {
            return null;
        }

        return number_format(
            (float) $this->amount,
            2
        );
    }

    public function getFormattedRateAttribute(): ?string
    {
        if ($this->rate === null) {
            return null;
        }

        return number_format(
            (float) $this->rate,
            4
        ) . '%';
    }

    public function getFormattedEffectiveFromAttribute(): ?string
    {
        return $this->effective_from?->format('d M Y');
    }

    public function getFormattedEffectiveToAttribute(): ?string
    {
        return $this->effective_to?->format('d M Y');
    }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->employee_name} — {$this->adjustment_name}";
    }

    /*
    |--------------------------------------------------------------------------
    | State Changes
    |--------------------------------------------------------------------------
    */

    public function activate(): bool
    {
        return $this->update([
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    public function deactivate(): bool
    {
        return $this->update([
            'status' => self::STATUS_INACTIVE,
        ]);
    }
}