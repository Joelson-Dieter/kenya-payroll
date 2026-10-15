<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeePensionEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'pension_scheme_id',
        'membership_number',
        'enrollment_date',
        'exit_date',
        'contribution_basis',
        'employee_contribution_type',
        'employee_contribution_rate',
        'employee_fixed_amount',
        'employer_contribution_type',
        'employer_contribution_rate',
        'employer_fixed_amount',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'employee_contribution_rate' => 'decimal:4',
        'employee_fixed_amount' => 'decimal:2',
        'employer_contribution_rate' => 'decimal:4',
        'employer_fixed_amount' => 'decimal:2',
        'enrollment_date' => 'date',
        'exit_date' => 'date',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function pensionScheme(): BelongsTo
    {
        return $this->belongsTo(
            PensionScheme::class,
            'pension_scheme_id'
        );
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(
            PensionContribution::class,
            'employee_pension_enrollment_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isCurrentlyActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $today = now()->startOfDay();

        if ($this->enrollment_date->startOfDay()->gt($today)) {
            return false;
        }

        if ($this->exit_date && $this->exit_date->startOfDay()->lt($today)) {
            return false;
        }

        return true;
    }

    public function usesCustomContributionBasis(): bool
    {
        return ! empty($this->contribution_basis);
    }

    public function usesCustomEmployeeRate(): bool
    {
        return ! is_null($this->employee_contribution_rate)
            || ! is_null($this->employee_fixed_amount);
    }

    public function usesCustomEmployerRate(): bool
    {
        return ! is_null($this->employer_contribution_rate)
            || ! is_null($this->employer_fixed_amount);
    }

    /**
     * Resolve the effective contribution basis.
     */
    public function getEffectiveContributionBasisAttribute(): string
    {
        return $this->contribution_basis
            ?: $this->pensionScheme?->contribution_basis
            ?: 'pensionable_salary';
    }

    /**
     * Resolve employee contribution type.
     */
    public function getEffectiveEmployeeContributionTypeAttribute(): string
    {
        return $this->employee_contribution_type
            ?: $this->pensionScheme?->employee_contribution_type
            ?: 'percentage';
    }

    /**
     * Resolve employer contribution type.
     */
    public function getEffectiveEmployerContributionTypeAttribute(): string
    {
        return $this->employer_contribution_type
            ?: $this->pensionScheme?->employer_contribution_type
            ?: 'percentage';
    }

    /**
     * Resolve employee percentage rate.
     */
    public function getEffectiveEmployeeContributionRateAttribute(): float
    {
        if (! is_null($this->employee_contribution_rate)) {
            return (float) $this->employee_contribution_rate;
        }

        return (float) ($this->pensionScheme?->employee_contribution_rate ?? 0);
    }

    /**
     * Resolve employer percentage rate.
     */
    public function getEffectiveEmployerContributionRateAttribute(): float
    {
        if (! is_null($this->employer_contribution_rate)) {
            return (float) $this->employer_contribution_rate;
        }

        return (float) ($this->pensionScheme?->employer_contribution_rate ?? 0);
    }

    /**
     * Resolve employee fixed contribution.
     */
    public function getEffectiveEmployeeFixedAmountAttribute(): float
    {
        if (! is_null($this->employee_fixed_amount)) {
            return (float) $this->employee_fixed_amount;
        }

        return (float) ($this->pensionScheme?->employee_fixed_amount ?? 0);
    }

    /**
     * Resolve employer fixed contribution.
     */
    public function getEffectiveEmployerFixedAmountAttribute(): float
    {
        if (! is_null($this->employer_fixed_amount)) {
            return (float) $this->employer_fixed_amount;
        }

        return (float) ($this->pensionScheme?->employer_fixed_amount ?? 0);
    }
}