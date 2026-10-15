<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryComponent extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'type',
        'calculation_type',
        'default_value',
        'taxable',
        'pensionable',
        'statutory',
        'recurring',
        'minimum_value',
        'maximum_value',
        'sort_order',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'default_value' => 'decimal:2',
            'minimum_value' => 'decimal:2',
            'maximum_value' => 'decimal:2',
            'taxable' => 'boolean',
            'pensionable' => 'boolean',
            'statutory' => 'boolean',
            'recurring' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Salary structure component configurations.
     */
    public function structureComponents(): HasMany
    {
        return $this->hasMany(
            SalaryStructureComponent::class,
            'salary_component_id'
        );
    }

    /**
     * Salary structures using this component.
     */
    public function salaryStructures(): BelongsToMany
    {
        return $this->belongsToMany(
            SalaryStructure::class,
            'salary_structure_components',
            'salary_component_id',
            'salary_structure_id'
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

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope to active components.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to inactive components.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope to earning components.
     */
    public function scopeEarnings(Builder $query): Builder
    {
        return $query->where('type', 'earning');
    }

    /**
     * Scope to deduction components.
     */
    public function scopeDeductions(Builder $query): Builder
    {
        return $query->where('type', 'deduction');
    }

    /**
     * Scope to employer contribution components.
     */
    public function scopeEmployer(Builder $query): Builder
    {
        return $query->where('type', 'employer');
    }

    /**
     * Scope to statutory components.
     */
    public function scopeStatutory(Builder $query): Builder
    {
        return $query->where('statutory', true);
    }

    /**
     * Scope to taxable components.
     */
    public function scopeTaxable(Builder $query): Builder
    {
        return $query->where('taxable', true);
    }

    /**
     * Scope to non-taxable components.
     */
    public function scopeNonTaxable(Builder $query): Builder
    {
        return $query->where('taxable', false);
    }

    /**
     * Scope to pensionable components.
     */
    public function scopePensionable(Builder $query): Builder
    {
        return $query->where('pensionable', true);
    }

    /**
     * Scope to recurring components.
     */
    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where('recurring', true);
    }

    /**
     * Scope to one-off components.
     */
    public function scopeOneOff(Builder $query): Builder
    {
        return $query->where('recurring', false);
    }

    /**
     * Scope to fixed-value components.
     */
    public function scopeFixed(Builder $query): Builder
    {
        return $query->where('calculation_type', 'fixed');
    }

    /**
     * Scope to percentage components.
     */
    public function scopePercentage(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            'percentage'
        );
    }

    /**
     * Scope to components calculated from basic salary.
     */
    public function scopePercentageOfBasic(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            'percentage_of_basic'
        );
    }

    /**
     * Scope by component code.
     */
    public function scopeWithCode(
        Builder $query,
        string $code
    ): Builder {
        return $query->where('code', $code);
    }

    /**
     * Scope to components matching a search term.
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
    | Type Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether this is an earning.
     */
    public function isEarning(): bool
    {
        return $this->type === 'earning';
    }

    /**
     * Determine whether this is a deduction.
     */
    public function isDeduction(): bool
    {
        return $this->type === 'deduction';
    }

    /**
     * Determine whether this is an employer contribution.
     */
    public function isEmployerContribution(): bool
    {
        return $this->type === 'employer';
    }

    /**
     * Determine whether the component is statutory.
     */
    public function isStatutory(): bool
    {
        return $this->statutory;
    }

    /**
     * Determine whether the component is taxable.
     */
    public function isTaxable(): bool
    {
        return $this->taxable;
    }

    /**
     * Determine whether the component is pensionable.
     */
    public function isPensionable(): bool
    {
        return $this->pensionable;
    }

    /**
     * Determine whether the component is recurring.
     */
    public function isRecurring(): bool
    {
        return $this->recurring;
    }

    /**
     * Determine whether the component is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /*
    |--------------------------------------------------------------------------
    | Calculation Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether this component uses a fixed amount.
     */
    public function isFixed(): bool
    {
        return $this->calculation_type === 'fixed';
    }

    /**
     * Determine whether this component uses a percentage.
     */
    public function isPercentage(): bool
    {
        return $this->calculation_type === 'percentage';
    }

    /**
     * Determine whether this component is calculated
     * as a percentage of basic salary.
     */
    public function isPercentageOfBasic(): bool
    {
        return $this->calculation_type === 'percentage_of_basic';
    }

    /**
     * Calculate the component amount against a base amount.
     *
     * For fixed components:
     *     returns the configured amount.
     *
     * For percentage components:
     *     base × percentage / 100.
     *
     * For percentage_of_basic:
     *     basic salary × percentage / 100.
     */
    public function calculateAmount(
        float $baseAmount = 0,
        ?float $basicSalary = null
    ): float {
        $value = (float) $this->default_value;

        $amount = match ($this->calculation_type) {
            'percentage',
            'percentage_of_basic' => (
                ($this->calculation_type === 'percentage_of_basic'
                    ? ($basicSalary ?? $baseAmount)
                    : $baseAmount)
                * $value
            ) / 100,

            default => $value,
        };

        return $this->applyLimits($amount);
    }

    /**
     * Apply configured minimum and maximum limits.
     */
    public function applyLimits(float $amount): float
    {
        if (
            $this->minimum_value !== null
            && $amount < (float) $this->minimum_value
        ) {
            $amount = (float) $this->minimum_value;
        }

        if (
            $this->maximum_value !== null
            && $amount > (float) $this->maximum_value
        ) {
            $amount = (float) $this->maximum_value;
        }

        return round($amount, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Human-readable component type.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'earning' => 'Earning',
            'deduction' => 'Deduction',
            'employer' => 'Employer Contribution',
            default => ucfirst((string) $this->type),
        };
    }

    /**
     * Human-readable calculation type.
     */
    public function getCalculationTypeLabelAttribute(): string
    {
        return match ($this->calculation_type) {
            'fixed' => 'Fixed Amount',
            'percentage' => 'Percentage',
            'percentage_of_basic' => 'Percentage of Basic',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    (string) $this->calculation_type
                )
            ),
        };
    }

    /**
     * Human-readable status.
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
     * Format the default value for display.
     */
    public function getFormattedDefaultValueAttribute(): string
    {
        if (
            $this->isPercentage()
            || $this->isPercentageOfBasic()
        ) {
            return number_format(
                (float) $this->default_value,
                2
            ) . '%';
        }

        return number_format(
            (float) $this->default_value,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Lifecycle Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Activate the component.
     */
    public function activate(): bool
    {
        return $this->update([
            'status' => 'active',
        ]);
    }

    /**
     * Deactivate the component.
     */
    public function deactivate(): bool
    {
        return $this->update([
            'status' => 'inactive',
        ]);
    }
}