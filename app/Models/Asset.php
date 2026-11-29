<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'asset_category_id',
        'asset_location_id',
        'asset_tag',
        'asset_name',
        'tracking_type',
        'manufacturer',
        'model',
        'serial_number',
        'purchase_date',
        'purchase_cost',
        'supplier',
        'invoice_number',
        'warranty_expiry',
        'current_value',
        'valuation_date',
        'condition',
        'status',
        'total_quantity',
        'available_quantity',
        'assigned_quantity',
        'maintenance_quantity',
        'damaged_quantity',
        'disposed_quantity',
        'description',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_expiry' => 'date',
            'valuation_date' => 'date',

            'purchase_cost' => 'decimal:2',
            'current_value' => 'decimal:2',

            'total_quantity' => 'integer',
            'available_quantity' => 'integer',
            'assigned_quantity' => 'integer',
            'maintenance_quantity' => 'integer',
            'damaged_quantity' => 'integer',
            'disposed_quantity' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Company and classification
    |--------------------------------------------------------------------------
    */

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            AssetCategory::class,
            'asset_category_id'
        );
    }

    /**
     * Legacy/default location reference.
     *
     * For assets split across multiple locations, locationStocks()
     * should be used to determine the actual location balances.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(
            AssetLocation::class,
            'asset_location_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Location stock management
    |--------------------------------------------------------------------------
    */

    /**
     * Quantity of this asset held at each location.
     *
     * This relationship is the authoritative source for location-level
     * stock balances.
     */
    public function locationStocks(): HasMany
    {
        return $this->hasMany(AssetLocationStock::class);
    }

    /**
     * Location stock records with a positive quantity.
     */
    public function getLocationsWithStockAttribute()
    {
        return $this->locationStocks
            ->filter(fn ($stock) => (int) $stock->quantity > 0);
    }

    /**
     * Total quantity distributed across recorded locations.
     */
    public function getTotalLocationQuantityAttribute(): int
    {
        return (int) $this->locationStocks()
            ->sum('quantity');
    }

    /**
     * Number of locations currently holding this asset.
     */
    public function getLocationCountAttribute(): int
    {
        return $this->locationStocks()
            ->where('quantity', '>', 0)
            ->count();
    }

    /**
     * Human-readable location summary.
     */
    public function getLocationSummaryAttribute(): string
    {
        $stocks = $this->locationStocks()
            ->with('location')
            ->where('quantity', '>', 0)
            ->get();

        if ($stocks->isEmpty()) {
            return 'Not assigned';
        }

        if ($stocks->count() === 1) {
            return $stocks->first()->location?->name
                ?? 'Location unavailable';
        }

        return 'Multiple locations';
    }

    /*
    |--------------------------------------------------------------------------
    | Asset operations
    |--------------------------------------------------------------------------
    */

    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class);
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(AssetTransfer::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(AssetMaintenance::class);
    }

    public function disposals(): HasMany
    {
        return $this->hasMany(AssetDisposal::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(AssetMovement::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Asset valuation
    |--------------------------------------------------------------------------
    */

    /**
     * Total original acquisition value.
     */
    public function getTotalPurchaseValueAttribute(): float
    {
        return (float) $this->purchase_cost
            * (int) $this->total_quantity;
    }

    /**
     * Current value of assets not yet disposed.
     */
    public function getTotalCurrentValueAttribute(): float
    {
        $remainingQuantity = max(
            0,
            (int) $this->total_quantity
                - (int) $this->disposed_quantity
        );

        return (float) $this->current_value
            * $remainingQuantity;
    }

    public function getAvailableValueAttribute(): float
    {
        return (float) $this->current_value
            * (int) $this->available_quantity;
    }

    public function getAssignedValueAttribute(): float
    {
        return (float) $this->current_value
            * (int) $this->assigned_quantity;
    }
}
