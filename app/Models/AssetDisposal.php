<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetDisposal extends Model
{
    protected $fillable = [
        'company_id',
        'asset_id',
        'quantity',
        'disposal_date',
        'disposal_method',
        'reason',
        'unit_value_at_disposal',
        'total_value_at_disposal',
        'proceeds',
        'status',
        'approved_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'disposal_date' => 'date',
            'quantity' => 'integer',
            'unit_value_at_disposal' => 'decimal:2',
            'total_value_at_disposal' => 'decimal:2',
            'proceeds' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
