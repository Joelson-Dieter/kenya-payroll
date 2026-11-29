<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class P10FringeBenefit extends Model
{
    protected $fillable = [
        'p10_return_revision_id',
        'statutory_return_item_id',
        'employee_pin',
        'employee_name',
        'loan_account_number',
        'loan_amount',
        'outstanding_loan_amount',
        'interest_charged',
        'employee_interest_rate',
        'prescribed_market_interest_rate',
        'prescribed_market_interest',
        'fringe_benefit_amount',
        'fringe_benefit_tax_rate',
        'fringe_benefit_tax',
        'validation_status',
        'validation_errors',
        'source_snapshot',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'loan_amount' => 'decimal:2',
            'outstanding_loan_amount' => 'decimal:2',
            'interest_charged' => 'decimal:2',

            'employee_interest_rate' => 'decimal:4',
            'prescribed_market_interest_rate' => 'decimal:4',
            'prescribed_market_interest' => 'decimal:2',

            'fringe_benefit_amount' => 'decimal:2',
            'fringe_benefit_tax_rate' => 'decimal:4',
            'fringe_benefit_tax' => 'decimal:2',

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
