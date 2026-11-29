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
     * Attribute casts.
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

    public function structureComponents(): HasMany
    {
        return $this->hasMany(
            SalaryStructureComponent::class,
            'salary_component_id'
        );
    }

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

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    public function scopeEarnings(Builder $query): Builder
    {
        return $query->where('type', 'earning');
    }

    public function scopeDeductions(Builder $query): Builder
    {
        return $query->where('type', 'deduction');
    }

    public function scopeEmployer(Builder $query): Builder
    {
        return $query->where('type', 'employer');
    }

    public function scopeStatutory(Builder $query): Builder
    {
        return $query->where('statutory', true);
    }

    public function scopeTaxable(Builder $query): Builder
    {
        return $query->where('taxable', true);
    }

    public function scopeNonTaxable(Builder $query): Builder
    {
        return $query->where('taxable', false);
    }

    public function scopePensionable(Builder $query): Builder
    {
        return $query->where('pensionable', true);
    }

    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where('recurring', true);
    }

    public function scopeOneOff(Builder $query): Builder
    {
        return $query->where('recurring', false);
    }

    public function scopeFixed(Builder $query): Builder
    {
        return $query->where('calculation_type', 'fixed');
    }

    public function scopePercentage(Builder $query): Builder
    {
        return $query->where('calculation_type', 'percentage');
    }

    public function scopePercentageOfBasic(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            'percentage_of_basic'
        );
    }

    public function scopeWithCode(
        Builder $query,
        string $code
    ): Builder {
        return $query->where('code', $code);
    }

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

    public function isEarning(): bool
    {
        return $this->type === 'earning';
    }

    public function isDeduction(): bool
    {
        return $this->type === 'deduction';
    }

    public function isEmployerContribution(): bool
    {
        return $this->type === 'employer';
    }

    public function isStatutory(): bool
    {
        return (bool) $this->statutory;
    }

    public function isTaxable(): bool
    {
        return (bool) $this->taxable;
    }

    public function isPensionable(): bool
    {
        return (bool) $this->pensionable;
    }

    public function isRecurring(): bool
    {
        return (bool) $this->recurring;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /*
    |--------------------------------------------------------------------------
    | Calculation Helpers
    |--------------------------------------------------------------------------
    */

    public function isFixed(): bool
    {
        return $this->calculation_type === 'fixed';
    }

    public function isPercentage(): bool
    {
        return $this->calculation_type === 'percentage';
    }

    public function isPercentageOfBasic(): bool
    {
        return $this->calculation_type === 'percentage_of_basic';
    }

    /**
     * Calculate the component amount.
     *
     * Fixed:
     * Returns the configured fixed amount.
     *
     * Percentage:
     * Calculates a percentage of the supplied base amount.
     *
     * Percentage of basic:
     * Calculates a percentage of basic salary.
     */
    public function calculateAmount(
        float $baseAmount = 0,
        ?float $basicSalary = null
    ): float {
        $value = (float) ($this->default_value ?? 0);

        $amount = match ($this->calculation_type) {
            'percentage' => ($baseAmount * $value) / 100,

            'percentage_of_basic' => (
                ($basicSalary ?? $baseAmount) * $value
            ) / 100,

            default => $value,
        };

        return $this->applyLimits($amount);
    }

    /**
     * Apply minimum and maximum amount limits.
     */
    public function applyLimits(float $amount): float
    {
        if ($this->minimum_value !== null) {
            $amount = max(
                $amount,
                (float) $this->minimum_value
            );
        }

        if ($this->maximum_value !== null) {
            $amount = min(
                $amount,
                (float) $this->maximum_value
            );
        }

        return round(max(0, $amount), 2);
    }

    /**
     * Determine whether this component can be used in payroll.
     */
    public function isAvailableForPayroll(): bool
    {
        return $this->isActive();
    }

    /**
     * Determine whether the component should be included
     * automatically in recurring payroll calculations.
     */
    public function shouldApplyAutomatically(): bool
    {
        return $this->isActive() && $this->isRecurring();
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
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

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            default => ucfirst((string) $this->status),
        };
    }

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

    public function activate(): bool
    {
        return $this->update([
            'status' => 'active',
        ]);
    }

    public function deactivate(): bool
    {
        return $this->update([
            'status' => 'inactive',
        ]);
    }
}
