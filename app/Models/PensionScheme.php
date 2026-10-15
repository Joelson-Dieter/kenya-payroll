<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PensionScheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'scheme_type',
        'provider_name',
        'registration_number',
        'description',
        'contribution_basis',
        'employee_contribution_type',
        'employee_contribution_rate',
        'employee_fixed_amount',
        'employer_contribution_type',
        'employer_contribution_rate',
        'employer_fixed_amount',
        'tax_deductible_monthly_limit',
        'maximum_monthly_contribution',
        'effective_from',
        'effective_to',
        'is_active',
    ];

    protected $casts = [
        'employee_contribution_rate' => 'decimal:4',
        'employee_fixed_amount' => 'decimal:2',
        'employer_contribution_rate' => 'decimal:4',
        'employer_fixed_amount' => 'decimal:2',
        'tax_deductible_monthly_limit' => 'decimal:2',
        'maximum_monthly_contribution' => 'decimal:2',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employeeEnrollments(): HasMany
    {
        return $this->hasMany(
            EmployeePensionEnrollment::class,
            'pension_scheme_id'
        );
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(
            PensionContribution::class,
            'pension_scheme_id'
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

    public function isCurrentlyEffective(): bool
    {
        $today = now()->toDateString();

        if (! $this->is_active) {
            return false;
        }

        if ($this->effective_from && $this->effective_from->toDateString() > $today) {
            return false;
        }

        if ($this->effective_to && $this->effective_to->toDateString() < $today) {
            return false;
        }

        return true;
    }

    public function employeeUsesPercentage(): bool
    {
        return $this->employee_contribution_type === 'percentage';
    }

    public function employeeUsesFixedAmount(): bool
    {
        return $this->employee_contribution_type === 'fixed_amount';
    }

    public function employerUsesPercentage(): bool
    {
        return $this->employer_contribution_type === 'percentage';
    }

    public function employerUsesFixedAmount(): bool
    {
        return $this->employer_contribution_type === 'fixed_amount';
    }
}