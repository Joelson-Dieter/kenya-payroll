<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PayeTaxBand extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'paye_tax_bands';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'minimum_amount',
        'maximum_amount',
        'tax_rate',
        'sort_order',
        'effective_from',
        'effective_to',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'minimum_amount' => 'decimal:2',
            'maximum_amount' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'sort_order' => 'integer',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope: active tax bands.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: tax bands effective on a particular date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string $date
    ): Builder {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return $query
            ->where('effective_from', '<=', $date->toDateString())
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhere(
                        'effective_to',
                        '>=',
                        $date->toDateString()
                    );
            });
    }

    /**
     * Scope: tax bands ordered for calculation.
     */
    public function scopeForCalculation(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Determine whether this is an open-ended tax band.
     */
    public function isOpenEnded(): bool
    {
        return is_null($this->maximum_amount);
    }

    /**
     * Determine whether an amount falls within this tax band.
     *
     * The minimum amount is inclusive.
     * The maximum amount is also treated as inclusive for the
     * purposes of identifying the applicable band.
     */
    public function containsAmount(float|int|string $amount): bool
    {
        $amount = (float) $amount;

        $minimum = (float) $this->minimum_amount;

        if ($amount < $minimum) {
            return false;
        }

        if ($this->maximum_amount === null) {
            return true;
        }

        return $amount <= (float) $this->maximum_amount;
    }

    /**
     * Calculate tax attributable to this band for a given
     * taxable income amount.
     *
     * This method calculates only the tax falling within
     * this particular band.
     */
    public function calculateTax(float|int|string $taxableIncome): float
    {
        $taxableIncome = max(0, (float) $taxableIncome);

        $minimum = (float) $this->minimum_amount;

        if ($taxableIncome <= $minimum) {
            return 0.00;
        }

        if ($this->maximum_amount === null) {
            $amountInBand = $taxableIncome - $minimum;
        } else {
            $maximum = (float) $this->maximum_amount;

            $amountInBand = min(
                $taxableIncome,
                $maximum
            ) - $minimum;
        }

        if ($amountInBand <= 0) {
            return 0.00;
        }

        return round(
            $amountInBand * ((float) $this->tax_rate / 100),
            2
        );
    }

    /**
     * Return the rate as a decimal multiplier.
     *
     * Example:
     * 30% => 0.30
     */
    public function rateAsDecimal(): float
    {
        return (float) $this->tax_rate / 100;
    }

    /**
     * Return a formatted tax rate.
     */
    public function getFormattedRateAttribute(): string
    {
        $rate = (float) $this->tax_rate;

        return rtrim(
            rtrim(number_format($rate, 2, '.', ''), '0'),
            '.'
        ) . '%';
    }

    /**
     * Return a formatted minimum amount.
     */
    public function getFormattedMinimumAttribute(): string
    {
        return 'KSh ' . number_format(
            (float) $this->minimum_amount,
            2
        );
    }

    /**
     * Return a formatted maximum amount.
     */
    public function getFormattedMaximumAttribute(): string
    {
        if ($this->maximum_amount === null) {
            return 'Above';
        }

        return 'KSh ' . number_format(
            (float) $this->maximum_amount,
            2
        );
    }

    /**
     * Return the display range for this tax band.
     */
    public function getFormattedRangeAttribute(): string
    {
        $minimum = number_format(
            (float) $this->minimum_amount,
            2
        );

        if ($this->maximum_amount === null) {
            return 'Above KSh ' . $minimum;
        }

        $maximum = number_format(
            (float) $this->maximum_amount,
            2
        );

        return 'KSh ' . $minimum . ' - KSh ' . $maximum;
    }
}