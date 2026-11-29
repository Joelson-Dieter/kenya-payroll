<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMaintenance extends Model
{
    protected $table = 'asset_maintenance';

    protected $fillable = [
        'company_id',
        'asset_id',
        'quantity',
        'maintenance_type',
        'issue_description',
        'service_provider',
        'start_date',
        'expected_completion_date',
        'completed_at',
        'maintenance_cost',
        'status',
        'condition_before',
        'condition_after',
        'recorded_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'expected_completion_date' => 'date',
            'completed_at' => 'date',
            'maintenance_cost' => 'decimal:2',
            'quantity' => 'integer',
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

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
