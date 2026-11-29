<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class P10EmployeeDetail extends Model
{
    protected $fillable = [
        'p10_return_revision_id',
        'statutory_return_item_id',
        'employee_pin',
        'employee_name',
        'resident_status',
        'employee_type',
        'is_person_with_disability',
        'exemption_certificate_number',
        'total_cash_pay',
        'car_benefit',
        'meals_benefit',
        'other_non_cash_benefits',
        'housing_type',
        'housing_benefit',
        'other_benefits',
        'total_gross_pay',
        'shif_contribution',
        'nssf_contribution',
        'other_pension_contribution',
        'post_retirement_medical_fund',
        'mortgage_interest',
        'affordable_housing_levy',
        'taxable_pay',
        'monthly_personal_relief',
        'insurance_relief',
        'paye_tax',
        'self_assessed_paye_tax',
        'validation_status',
        'validation_errors',
        'source_snapshot',
        'notes',
        'review_confirmations',
        'reviewed_at',
        'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'is_person_with_disability' => 'boolean',

            'total_cash_pay' => 'decimal:2',
            'car_benefit' => 'decimal:2',
            'meals_benefit' => 'decimal:2',
            'other_non_cash_benefits' => 'decimal:2',
            'housing_benefit' => 'decimal:2',
            'other_benefits' => 'decimal:2',
            'total_gross_pay' => 'decimal:2',
            'shif_contribution' => 'decimal:2',
            'nssf_contribution' => 'decimal:2',
            'other_pension_contribution' => 'decimal:2',
            'post_retirement_medical_fund' => 'decimal:2',
            'mortgage_interest' => 'decimal:2',
            'affordable_housing_levy' => 'decimal:2',
            'taxable_pay' => 'decimal:2',
            'monthly_personal_relief' => 'decimal:2',
            'insurance_relief' => 'decimal:2',
            'paye_tax' => 'decimal:2',
            'self_assessed_paye_tax' => 'decimal:2',

            'validation_errors' => 'array',
            'source_snapshot' => 'array',
            'review_confirmations' => 'array',

            'reviewed_at' => 'datetime',
        ];
    }

    public function revision(): BelongsTo
    {
        return $this->belongsTo(
            P10ReturnRevision::class,
            'p10_return_revision_id'
        );
    }

    public function statutoryReturnItem(): BelongsTo
    {
        return $this->belongsTo(
            StatutoryReturnItem::class,
            'statutory_return_item_id'
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }
}