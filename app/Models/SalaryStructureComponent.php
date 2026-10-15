<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryStructureComponent extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'salary_structure_id',
        'salary_component_id',
        'calculation_type',
        'value',
        'minimum_value',
        'maximum_value',
        'enabled',
        'sort_order',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'minimum_value' => 'decimal:2',
            'maximum_value' => 'decimal:2',
            'enabled' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Salary structure this configuration belongs to.
     */
    public function salaryStructure(): BelongsTo
    {
        return $this->belongsTo(
            SalaryStructure::class,
            'salary_structure_id'
        );
    }

    /**
     * Salary component being configured.
     */
    public function salaryComponent(): BelongsTo
    {
        return $this->belongsTo(
            SalaryComponent::class,
            'salary_component_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope to enabled components.
     */
    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('enabled', true);
    }

    /**
     * Scope to disabled components.
     */
    public function scopeDisabled(Builder $query): Builder
    {
        return $query->where('enabled', false);
    }

    /**
     * Scope to components in calculation order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Scope to a particular salary structure.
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
     * Scope to a particular salary component.
     */
    public function scopeForComponent(
        Builder $query,
        int|SalaryComponent $component
    ): Builder {
        $componentId = $component instanceof SalaryComponent
            ? $component->getKey()
            : $component;

        return $query->where(
            'salary_component_id',
            $componentId
        );
    }

    /**
     * Scope to earning components.
     */
    public function scopeEarnings(Builder $query): Builder
    {
        return $query->whereHas(
            'salaryComponent',
            fn (Builder $componentQuery) =>
                $componentQuery->where('type', 'earning')
        );
    }

    /**
     * Scope to deduction components.
     */
    public function scopeDeductions(Builder $query): Builder
    {
        return $query->whereHas(
            'salaryComponent',
            fn (Builder $componentQuery) =>
                $componentQuery->where('type', 'deduction')
        );
    }

    /**
     * Scope to employer contributions.
     */
    public function scopeEmployerContributions(
        Builder $query
    ): Builder {
        return $query->whereHas(
            'salaryComponent',
            fn (Builder $componentQuery) =>
                $componentQuery->where('type', 'employer')
        );
    }

    /**
     * Scope to statutory components.
     */
    public function scopeStatutory(Builder $query): Builder
    {
        return $query->whereHas(
            'salaryComponent',
            fn (Builder $componentQuery) =>
                $componentQuery->where('statutory', true)
        );
    }

    /**
     * Scope to taxable components.
     */
    public function scopeTaxable(Builder $query): Builder
    {
        return $query->whereHas(
            'salaryComponent',
            fn (Builder $componentQuery) =>
                $componentQuery->where('taxable', true)
        );
    }

    /**
     * Scope to pensionable components.
     */
    public function scopePensionable(Builder $query): Builder
    {
        return $query->whereHas(
            'salaryComponent',
            fn (Builder $componentQuery) =>
                $componentQuery->where('pensionable', true)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Configuration Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether this component is enabled.
     */
    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    /**
     * Determine whether this component is disabled.
     */
    public function isDisabled(): bool
    {
        return !$this->enabled;
    }

    /**
     * Get the effective calculation type.
     *
     * The structure-specific configuration takes priority.
     * If it is not configured, use the component default.
     */
    public function getEffectiveCalculationTypeAttribute(): string
    {
        return $this->calculation_type
            ?: $this->salaryComponent?->calculation_type
            ?: 'fixed';
    }

    /**
     * Get the effective value.
     *
     * The structure-specific value takes priority.
     * Otherwise use the component default value.
     */
    public function getEffectiveValueAttribute(): float
    {
        if ($this->value !== null) {
            return (float) $this->value;
        }

        return (float) (
            $this->salaryComponent?->default_value ?? 0
        );
    }

    /**
     * Get the effective minimum value.
     */
    public function getEffectiveMinimumValueAttribute(): ?float
    {
        if ($this->minimum_value !== null) {
            return (float) $this->minimum_value;
        }

        if ($this->salaryComponent?->minimum_value !== null) {
            return (float) $this->salaryComponent->minimum_value;
        }

        return null;
    }

    /**
     * Get the effective maximum value.
     */
    public function getEffectiveMaximumValueAttribute(): ?float
    {
        if ($this->maximum_value !== null) {
            return (float) $this->maximum_value;
        }

        if ($this->salaryComponent?->maximum_value !== null) {
            return (float) $this->salaryComponent->maximum_value;
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Calculation Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate the component amount using the structure-specific
     * configuration.
     *
     * $baseAmount is used for generic percentage calculations.
     * $basicSalary is used for percentage_of_basic calculations.
     */
    public function calculateAmount(
        float $baseAmount = 0,
        ?float $basicSalary = null
    ): float {
        $calculationType = $this->effective_calculation_type;
        $value = $this->effective_value;

        $amount = match ($calculationType) {
            'percentage',
            'percentage_of_basic' => (
                (
                    $calculationType === 'percentage_of_basic'
                        ? ($basicSalary ?? $baseAmount)
                        : $baseAmount
                ) * $value
            ) / 100,

            default => $value,
        };

        return $this->applyLimits($amount);
    }

    /**
     * Apply structure-specific limits, falling back to
     * the salary component's limits where necessary.
     */
    public function applyLimits(float $amount): float
    {
        $minimum = $this->effective_minimum_value;
        $maximum = $this->effective_maximum_value;

        if ($minimum !== null && $amount < $minimum) {
            $amount = $minimum;
        }

        if ($maximum !== null && $amount > $maximum) {
            $amount = $maximum;
        }

        return round($amount, 2);
    }

    /**
     * Determine whether this configuration uses a fixed amount.
     */
    public function isFixed(): bool
    {
        return $this->effective_calculation_type === 'fixed';
    }

    /**
     * Determine whether this configuration uses a percentage.
     */
    public function isPercentage(): bool
    {
        return $this->effective_calculation_type === 'percentage';
    }

    /**
     * Determine whether this configuration is based on basic salary.
     */
    public function isPercentageOfBasic(): bool
    {
        return $this->effective_calculation_type === 'percentage_of_basic';
    }

    /*
    |--------------------------------------------------------------------------
    | Component Delegation Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the underlying component is taxable.
     */
    public function isTaxable(): bool
    {
        return (bool) ($this->salaryComponent?->taxable ?? false);
    }

    /**
     * Determine whether the underlying component is pensionable.
     */
    public function isPensionable(): bool
    {
        return (bool) ($this->salaryComponent?->pensionable ?? false);
    }

    /**
     * Determine whether the underlying component is statutory.
     */
    public function isStatutory(): bool
    {
        return (bool) ($this->salaryComponent?->statutory ?? false);
    }

    /**
     * Determine whether this is an earning.
     */
    public function isEarning(): bool
    {
        return $this->salaryComponent?->type === 'earning';
    }

    /**
     * Determine whether this is a deduction.
     */
    public function isDeduction(): bool
    {
        return $this->salaryComponent?->type === 'deduction';
    }

    /**
     * Determine whether this is an employer contribution.
     */
    public function isEmployerContribution(): bool
    {
        return $this->salaryComponent?->type === 'employer';
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get the component name.
     */
    public function getComponentNameAttribute(): string
    {
        return $this->salaryComponent?->name
            ?? 'Unknown Component';
    }

    /**
     * Get the component code.
     */
    public function getComponentCodeAttribute(): ?string
    {
        return $this->salaryComponent?->code;
    }

    /**
     * Get the component type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return $this->salaryComponent?->type_label
            ?? 'Unknown';
    }

    /**
     * Get the calculation type label.
     */
    public function getCalculationTypeLabelAttribute(): string
    {
        return match ($this->effective_calculation_type) {
            'fixed' => 'Fixed Amount',
            'percentage' => 'Percentage',
            'percentage_of_basic' => 'Percentage of Basic',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    $this->effective_calculation_type
                )
            ),
        };
    }

    /**
     * Get the effective value formatted for display.
     */
    public function getFormattedValueAttribute(): string
    {
        if (
            $this->isPercentage()
            || $this->isPercentageOfBasic()
        ) {
            return number_format(
                $this->effective_value,
                2
            ) . '%';
        }

        return number_format(
            $this->effective_value,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Lifecycle Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Enable this structure component.
     */
    public function enable(): bool
    {
        return $this->update([
            'enabled' => true,
        ]);
    }

    /**
     * Disable this structure component.
     */
    public function disable(): bool
    {
        return $this->update([
            'enabled' => false,
        ]);
    }
}