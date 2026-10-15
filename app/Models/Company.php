<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'trading_name',
        'registration_number',
        'business_type',
        'kra_pin',
        'nssf_employer_number',
        'sha_employer_number',
        'nita_employer_number',
        'email',
        'phone',
        'alternative_phone',
        'website',
        'physical_address',
        'postal_address',
        'city',
        'county',
        'country',
        'payroll_frequency',
        'currency',
        'payroll_start_day',
        'financial_year_start',
        'payslip_prefix',
        'payslip_footer',
        'bank_name',
        'bank_branch',
        'bank_account_name',
        'bank_account_number',
        'bank_code',
        'branch_code',
        'mpesa_paybill',
        'mpesa_till',
        'logo_path',
        'primary_color',
        'is_active',
    ];

    /**
     * Get the attribute casting definitions.
     */
    protected function casts(): array
    {
        return [
            'payroll_start_day' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Default attribute values.
     */
    protected $attributes = [
        'country' => 'Kenya',
        'payroll_frequency' => 'monthly',
        'currency' => 'KES',
        'payroll_start_day' => 1,
        'financial_year_start' => '01-01',
        'payslip_prefix' => 'PS',
        'primary_color' => '#0d4154',
        'is_active' => true,
    ];

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Scope to active companies.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to inactive companies.
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the company is active.
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * Get the company display name.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->trading_name ?: $this->name;
    }

    /**
     * Get a human-readable currency symbol.
     */
    public function getCurrencyLabelAttribute(): string
    {
        return match ($this->currency) {
            'KES' => 'KSh',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => $this->currency,
        };
    }

    /**
     * Get the uppercase payslip prefix.
     */
    public function getPayslipPrefixAttribute($value): string
    {
        return strtoupper($value ?: 'PS');
    }

    /**
     * Get the company's theme color.
     */
    public function getThemeColorAttribute(): string
    {
        return $this->primary_color ?: '#0d4154';
    }
}