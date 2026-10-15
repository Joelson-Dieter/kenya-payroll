<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class EmployeeSalaryStructure extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'salary_structure_id',
        'effective_from',
        'effective_to',
        'basic_salary',
        'notes',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'basic_salary' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Employee receiving this salary structure.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id'
        );
    }

    /**
     * Salary structure assigned to the employee.
     */
    public function salaryStructure(): BelongsTo
    {
        return $this->belongsTo(
            SalaryStructure::class,
            'salary_structure_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope to active assignments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to inactive assignments.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope to assignments currently effective today.
     */
    public function scopeCurrent(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query
            ->where('status', 'active')
            ->whereDate('effective_from', '<=', $today)
            ->where(function (Builder $query) use ($today) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $today);
            });
    }

    /**
     * Scope to assignments effective on a specific date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        $date = $date
            ? Carbon::parse($date)->toDateString()
            : now()->toDateString();

        return $query
            ->whereDate('effective_from', '<=', $date)
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $date);
            });
    }

    /**
     * Scope assignments for a particular employee.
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
     * Scope assignments for a particular salary structure.
     */
    public function scopeForStructure(
        Builder $query,
        int|SalaryStructure $structure
    ): Builder {
        $structureId = $structure instanceof SalaryStructure
            ? $structure->getKey()
            : $structure;

        return $query->where(
            'salary_structure_id',
            $structureId
        );
    }

    /**
     * Scope assignments that have ended.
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
     * Scope future assignments.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate(
            'effective_from',
            '>',
            now()->toDateString()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the assignment is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Determine whether the assignment is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Determine whether the assignment is currently effective.
     */
    public function isCurrent(): bool
    {
        if (!$this->isActive() || !$this->effective_from) {
            return false;
        }

        $today = now()->startOfDay();

        return $this->effective_from->startOfDay()->lte($today)
            && (
                $this->effective_to === null
                || $this->effective_to->startOfDay()->gte($today)
            );
    }

    /**
     * Determine whether the assignment has expired.
     */
    public function isExpired(): bool
    {
        if (!$this->effective_to) {
            return false;
        }

        return $this->effective_to->startOfDay()->lt(
            now()->startOfDay()
        );
    }

    /**
     * Determine whether the assignment is scheduled for a future date.
     */
    public function isUpcoming(): bool
    {
        if (!$this->effective_from) {
            return false;
        }

        return $this->effective_from->startOfDay()->gt(
            now()->startOfDay()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Salary Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get the effective basic salary.
     *
     * The assignment-specific salary override takes priority.
     * Otherwise the employee's current basic salary is used.
     */
    public function getEffectiveBasicSalaryAttribute(): float
    {
        if ($this->basic_salary !== null) {
            return (float) $this->basic_salary;
        }

        return (float) (
            $this->employee?->basic_salary ?? 0
        );
    }

    /**
     * Determine whether this assignment has a basic salary override.
     */
    public function hasBasicSalaryOverride(): bool
    {
        return $this->basic_salary !== null;
    }

    /**
     * Get the configured structure components query.
     *
     * This returns a Builder consistently. Use enabledComponents()
     * when an actual collection is required.
     */
    public function salaryComponents(): Builder
    {
        return $this->salaryStructure
            ->structureComponents()
            ->with('salaryComponent')
            ->enabled()
            ->ordered();
    }

    /**
     * Get all enabled salary structure components.
     */
    public function enabledComponents(): Collection
    {
        if (!$this->salaryStructure) {
            return collect();
        }

        return $this->salaryStructure
            ->structureComponents()
            ->with('salaryComponent')
            ->enabled()
            ->ordered()
            ->get();
    }

    /**
     * Get earning components.
     */
    public function earningComponents(): Collection
    {
        return $this->enabledComponents()
            ->filter(
                fn (SalaryStructureComponent $component) =>
                    $component->isEarning()
            )
            ->values();
    }

    /**
     * Get deduction components.
     */
    public function deductionComponents(): Collection
    {
        return $this->enabledComponents()
            ->filter(
                fn (SalaryStructureComponent $component) =>
                    $component->isDeduction()
            )
            ->values();
    }

    /**
     * Get employer contribution components.
     */
    public function employerComponents(): Collection
    {
        return $this->enabledComponents()
            ->filter(
                fn (SalaryStructureComponent $component) =>
                    $component->isEmployerContribution()
            )
            ->values();
    }

    /**
     * Calculate configured earning components.
     *
     * This prepares component amounts for the payroll engine.
     * Kenyan statutory calculations should remain in the
     * dedicated payroll calculation service.
     */
    public function calculateEarnings(
        ?float $basicSalary = null
    ): array {
        $basicSalary ??= $this->effective_basic_salary;

        $earnings = [];

        foreach ($this->earningComponents() as $component) {
            $amount = $component->calculateAmount(
                $basicSalary,
                $basicSalary
            );

            $earnings[] = [
                'component_id' => $component->salary_component_id,
                'code' => $component->component_code,
                'name' => $component->component_name,
                'amount' => $amount,
                'taxable' => $component->isTaxable(),
                'pensionable' => $component->isPensionable(),
                'statutory' => $component->isStatutory(),
            ];
        }

        return $earnings;
    }

    /**
     * Calculate configured deductions.
     *
     * Final statutory calculations will later be handled by
     * the dedicated payroll calculation service.
     */
    public function calculateDeductions(
        float $baseAmount = 0,
        ?float $basicSalary = null
    ): array {
        $basicSalary ??= $this->effective_basic_salary;

        $deductions = [];

        foreach ($this->deductionComponents() as $component) {
            $amount = $component->calculateAmount(
                $baseAmount,
                $basicSalary
            );

            $deductions[] = [
                'component_id' => $component->salary_component_id,
                'code' => $component->component_code,
                'name' => $component->component_name,
                'amount' => $amount,
                'taxable' => $component->isTaxable(),
                'pensionable' => $component->isPensionable(),
                'statutory' => $component->isStatutory(),
            ];
        }

        return $deductions;
    }

    /**
     * Calculate configured employer contributions.
     */
    public function calculateEmployerContributions(
        float $baseAmount = 0,
        ?float $basicSalary = null
    ): array {
        $basicSalary ??= $this->effective_basic_salary;

        $contributions = [];

        foreach ($this->employerComponents() as $component) {
            $amount = $component->calculateAmount(
                $baseAmount,
                $basicSalary
            );

            $contributions[] = [
                'component_id' => $component->salary_component_id,
                'code' => $component->component_code,
                'name' => $component->component_name,
                'amount' => $amount,
                'statutory' => $component->isStatutory(),
                'pensionable' => $component->isPensionable(),
            ];
        }

        return $contributions;
    }

    /*
    |--------------------------------------------------------------------------
    | Date & Overlap Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether this assignment overlaps a date range.
     *
     * Both start and end dates are inclusive.
     */
    public function overlaps(
        Carbon|string $startDate,
        Carbon|string $endDate
    ): bool {
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->startOfDay();

        if ($startDate->gt($endDate)) {
            return false;
        }

        if (
            $this->effective_from
            && $this->effective_from->startOfDay()->gt($endDate)
        ) {
            return false;
        }

        if (
            $this->effective_to
            && $this->effective_to->startOfDay()->lt($startDate)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether another assignment overlaps this assignment.
     *
     * This is useful when validating employee salary history.
     */
    public function overlapsAssignment(
        self $assignment
    ): bool {
        if (
            $this->employee_id !== $assignment->employee_id
        ) {
            return false;
        }

        $thisStart = $this->effective_from;
        $thisEnd = $this->effective_to;

        $otherStart = $assignment->effective_from;
        $otherEnd = $assignment->effective_to;

        if (!$thisStart || !$otherStart) {
            return false;
        }

        if (
            $thisEnd !== null
            && $thisEnd->lt($otherStart)
        ) {
            return false;
        }

        if (
            $otherEnd !== null
            && $otherEnd->lt($thisStart)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Get the number of days covered by this assignment.
     *
     * For an open-ended assignment, the number of days is calculated
     * up to today.
     */
    public function daysCovered(): ?int
    {
        if (!$this->effective_from) {
            return null;
        }

        $endDate = $this->effective_to ?? now();

        if ($endDate->lt($this->effective_from)) {
            return 0;
        }

        return $this->effective_from->diffInDays($endDate) + 1;
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get a readable status label.
     */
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
            'active' => 'Active',
            'inactive' => 'Inactive',
            default => ucfirst((string) $this->status),
        };
    }

    /**
     * Get formatted effective-from date.
     */
    public function getFormattedEffectiveFromAttribute(): ?string
    {
        return $this->effective_from?->format('d M Y');
    }

    /**
     * Get formatted effective-to date.
     */
    public function getFormattedEffectiveToAttribute(): ?string
    {
        return $this->effective_to?->format('d M Y');
    }

    /**
     * Get formatted basic salary.
     */
    public function getFormattedBasicSalaryAttribute(): string
    {
        return number_format(
            $this->effective_basic_salary,
            2
        );
    }

    /**
     * Get a readable assignment title.
     */
    public function getDisplayNameAttribute(): string
    {
        $structureName = $this->salaryStructure?->name
            ?? 'Salary Structure';

        $employeeName = $this->employee?->full_name
            ?? $this->employee?->name
            ?? trim(
                collect([
                    $this->employee?->first_name,
                    $this->employee?->middle_name,
                    $this->employee?->last_name,
                ])->filter()->implode(' ')
            )
            ?? 'Employee';

        return "{$employeeName} — {$structureName}";
    }

    /*
    |--------------------------------------------------------------------------
    | Lifecycle Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Activate this salary assignment.
     */
    public function activate(): bool
    {
        return $this->update([
            'status' => 'active',
        ]);
    }

    /**
     * Deactivate this salary assignment.
     */
    public function deactivate(): bool
    {
        return $this->update([
            'status' => 'inactive',
        ]);
    }
}