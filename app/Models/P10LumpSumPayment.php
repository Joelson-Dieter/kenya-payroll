<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class P10LumpSumPayment extends Model
{
    protected $fillable = [
        'p10_return_revision_id',
        'statutory_return_item_id',
        'payment_type',
        'payment_description',
        'lump_sum_option',
        'employee_pin',
        'employee_name',
        'contract_term_years',
        'remaining_term_years',
        'payment_amount',
        'current_annual_remuneration',
        'spread_years',
        'spread_amount_per_year',
        'relevant_year',
        'relevant_month',
        'arrears_amount',
        'taxable_pay_for_arrears_period',
        'tax_deducted',
        'paye_payable',
        'self_assessed_paye',
        'validation_status',
        'validation_errors',
        'source_snapshot',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'contract_term_years' => 'integer',
            'remaining_term_years' => 'integer',
            'spread_years' => 'integer',
            'relevant_year' => 'integer',
            'relevant_month' => 'integer',

            'payment_amount' => 'decimal:2',
            'current_annual_remuneration' => 'decimal:2',
            'spread_amount_per_year' => 'decimal:2',
            'arrears_amount' => 'decimal:2',
            'taxable_pay_for_arrears_period' => 'decimal:2',
            'tax_deducted' => 'decimal:2',
            'paye_payable' => 'decimal:2',
            'self_assessed_paye' => 'decimal:2',

            'validation_errors' => 'array',
            'source_snapshot' => 'array',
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
}
