<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class SalaryStructure extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'status',
        'effective_date',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Components assigned to this salary structure.
     */
    public function structureComponents(): HasMany
    {
        return $this->hasMany(
            SalaryStructureComponent::class,
            'salary_structure_id'
        );
    }

    /**
     * Salary components assigned to this structure.
     */
    public function components(): BelongsToMany
    {
        return $this->belongsToMany(
            SalaryComponent::class,
            'salary_structure_components',
            'salary_structure_id',
            'salary_component_id'
        )
            ->withPivot([
                'calculation_type',
                'value',
                'minimum_value',
                'maximum_value',
                'enabled',
                'sort_order',
                'notes',
            ])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    /**
     * Employee salary assignments using this structure.
     */
    public function employeeSalaryStructures(): HasMany
    {
        return $this->hasMany(
            EmployeeSalaryStructure::class,
            'salary_structure_id'
        );
    }

    /**
     * Employees currently or historically assigned to this structure.
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            Employee::class,
            'employee_salary_structures',
            'salary_structure_id',
            'employee_id'
        )
            ->withPivot([
                'effective_from',
                'effective_to',
                'basic_salary',
                'notes',
                'status',
            ])
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope to active salary structures.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to inactive salary structures.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope to structures effective on a specific date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        $date = $date
            ? Carbon::parse($date)->toDateString()
            : now()->toDateString();

        return $query->where(function (Builder $query) use ($date) {
            $query->whereNull('effective_date')
                ->orWhereDate('effective_date', '<=', $date);
        });
    }

    /**
     * Scope to structures currently available for use.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->active()
            ->effectiveOn();
    }

    /**
     * Scope by code.
     */
    public function scopeWithCode(
        Builder $query,
        string $code
    ): Builder {
        return $query->where('code', $code);
    }

    /**
     * Scope to structures matching a search term.
     */
    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        if (blank($search)) {
            return $query;
        }

        $search = trim($search);

        return $query->where(function (Builder $query) use ($search) {
            $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the structure is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Determine whether the structure is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Determine whether the structure is effective as of a date.
     */
    public function isEffectiveOn(
        Carbon|string|null $date = null
    ): bool {
        $date = $date
            ? Carbon::parse($date)
            : now();

        return $this->effective_date === null
            || $this->effective_date->lte($date);
    }

    /**
     * Determine whether the structure can currently be used.
     */
    public function isAvailable(): bool
    {
        return $this->isActive()
            && $this->isEffectiveOn();
    }

    /*
    |--------------------------------------------------------------------------
    | Component Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get enabled components belonging to this structure.
     */
    public function enabledComponents()
    {
        return $this->structureComponents()
            ->where('enabled', true)
            ->orderBy('sort_order');
    }

    /**
     * Get earning components.
     *
     * This relies on the related SalaryComponent model's `type`
     * column being set to `earning`.
     */
    public function earningComponents()
    {
        return $this->components()
            ->where('salary_components.type', 'earning');
    }

    /**
     * Get deduction components.
     */
    public function deductionComponents()
    {
        return $this->components()
            ->where('salary_components.type', 'deduction');
    }

    /**
     * Get employer contribution components.
     */
    public function employerComponents()
    {
        return $this->components()
            ->where('salary_components.type', 'employer');
    }

    /**
     * Determine whether this structure contains a component.
     */
    public function hasComponent(
        int|SalaryComponent $component
    ): bool {
        $componentId = $component instanceof SalaryComponent
            ? $component->getKey()
            : $component;

        return $this->structureComponents()
            ->where('salary_component_id', $componentId)
            ->exists();
    }

    /**
     * Count all configured components.
     */
    public function componentCount(): int
    {
        return $this->structureComponents()->count();
    }

    /**
     * Count enabled components.
     */
    public function enabledComponentCount(): int
    {
        return $this->structureComponents()
            ->where('enabled', true)
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Assignment Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get the employee assignment that is active today.
     *
     * This method intentionally checks dates in PHP because an
     * employee may have multiple historical assignments.
     */
    public function currentAssignmentFor(
        Employee|int $employee
    ): ?EmployeeSalaryStructure {
        $employeeId = $employee instanceof Employee
            ? $employee->getKey()
            : $employee;

        return $this->employeeSalaryStructures()
            ->where('employee_id', $employeeId)
            ->where('status', 'active')
            ->whereDate('effective_from', '<=', now()->toDateString())
            ->where(function (Builder $query) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        now()->toDateString()
                    );
            })
            ->latest('effective_from')
            ->first();
    }

    /**
     * Determine whether an employee is currently assigned
     * to this salary structure.
     */
    public function hasEmployee(
        Employee|int $employee
    ): bool {
        return $this->currentAssignmentFor($employee) !== null;
    }

    /**
     * Count employees assigned to this structure.
     */
    public function employeeCount(): int
    {
        return $this->employeeSalaryStructures()
            ->where('status', 'active')
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get the structure's configured basic salary component.
     *
     * Returns null if the structure does not contain one.
     */
    public function basicSalaryComponent(): ?SalaryStructureComponent
    {
        return $this->structureComponents()
            ->whereHas('salaryComponent', function (Builder $query) {
                $query->where('code', 'BASIC')
                    ->orWhere(function (Builder $query) {
                        $query
                            ->where('type', 'earning')
                            ->whereRaw('LOWER(name) = ?', ['basic salary']);
                    });
            })
            ->with('salaryComponent')
            ->orderBy('sort_order')
            ->first();
    }

    /**
     * Get all statutory components.
     */
    public function statutoryComponents()
    {
        return $this->components()
            ->where('salary_components.statutory', true);
    }

    /**
     * Get taxable components.
     */
    public function taxableComponents()
    {
        return $this->components()
            ->where('salary_components.taxable', true);
    }

    /**
     * Get pensionable components.
     */
    public function pensionableComponents()
    {
        return $this->components()
            ->where('salary_components.pensionable', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get a human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            default => ucfirst((string) $this->status),
        };
    }

    /**
     * Get the effective date in a readable format.
     */
    public function getFormattedEffectiveDateAttribute(): ?string
    {
        return $this->effective_date?->format('d M Y');
    }

    /**
     * Get a concise display name.
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} ({$this->code})";
    }

    /**
     * Get the number of days since the structure became effective.
     */
    public function getDaysEffectiveAttribute(): ?int
    {
        if (!$this->effective_date) {
            return null;
        }

        if ($this->effective_date->isFuture()) {
            return 0;
        }

        return $this->effective_date->diffInDays(now());
    }

    /*
    |--------------------------------------------------------------------------
    | Lifecycle Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Activate the salary structure.
     */
    public function activate(): bool
    {
        return $this->update([
            'status' => 'active',
        ]);
    }

    /**
     * Deactivate the salary structure.
     */
    public function deactivate(): bool
    {
        return $this->update([
            'status' => 'inactive',
        ]);
    }
}