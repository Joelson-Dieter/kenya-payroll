<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetLocation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'name',
        'code',
        'location_type',
        'address',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Company
    |--------------------------------------------------------------------------
    */

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Assets and location stock
    |--------------------------------------------------------------------------
    */

    /**
     * Assets whose legacy/default location is this location.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(
            Asset::class,
            'asset_location_id'
        );
    }

    /**
     * Stock balances for assets held at this location.
     */
    public function assetStocks(): HasMany
    {
        return $this->hasMany(
            AssetLocationStock::class,
            'asset_location_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Movement history
    |--------------------------------------------------------------------------
    */

    public function movementsFrom(): HasMany
    {
        return $this->hasMany(
            AssetMovement::class,
            'from_location_id'
        );
    }

    public function movementsTo(): HasMany
    {
        return $this->hasMany(
            AssetMovement::class,
            'to_location_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Location stock totals
    |--------------------------------------------------------------------------
    */

    /**
     * Total quantity of all assets recorded at this location.
     */
    public function getTotalAssetQuantityAttribute(): int
    {
        return (int) $this->assetStocks()
            ->sum('quantity');
    }
}
