<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class NitaRate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'levy_amount',
        'effective_from',
        'effective_to',
        'is_active',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'levy_amount' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope active NITA rates.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope rates effective on a specific date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string $date
    ): Builder {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return $query
            ->whereDate(
                'effective_from',
                '<=',
                $date->toDateString()
            )
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $date->toDateString()
                    );
            });
    }

    /**
     * Scope rates applicable for payroll processing.
     */
    public function scopeApplicableOn(
        Builder $query,
        Carbon|string $date
    ): Builder {
        return $query
            ->active()
            ->effectiveOn($date);
    }

    /**
     * Scope rates ordered from newest to oldest.
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id');
    }

    /**
     * Scope rates ordered from oldest to newest.
     */
    public function scopeOldestFirst(Builder $query): Builder
    {
        return $query
            ->orderBy('effective_from')
            ->orderBy('id');
    }

    /**
     * Determine whether this rate is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Determine whether this rate is inactive.
     */
    public function isInactive(): bool
    {
        return ! $this->isActive();
    }

    /**
     * Determine whether this rate is effective on a specific date.
     */
    public function isEffectiveOn(Carbon|string $date): bool
    {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        if ($this->effective_from->greaterThan($date)) {
            return false;
        }

        if (
            $this->effective_to !== null &&
            $this->effective_to->lessThan($date)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether this rate is applicable for payroll.
     */
    public function isApplicableOn(Carbon|string $date): bool
    {
        return $this->isActive()
            && $this->isEffectiveOn($date);
    }

    /**
     * Calculate the NITA levy for one employee.
     *
     * NITA is an employer-paid statutory levy and is not
     * deducted from the employee's salary.
     */
    public function calculateContribution(): float
    {
        return round(
            (float) $this->levy_amount,
            2
        );
    }

    /**
     * Calculate the total NITA levy for a number of employees.
     */
    public function calculateTotalLevy(int $employeeCount): float
    {
        if ($employeeCount < 0) {
            $employeeCount = 0;
        }

        return round(
            (float) $this->levy_amount * $employeeCount,
            2
        );
    }

    /**
     * Get the applicable NITA rate for a specific date.
     */
    public static function applicableFor(
        Carbon|string $date
    ): ?self {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return static::query()
            ->applicableOn($date)
            ->latestFirst()
            ->first();
    }

    /**
     * Get all applicable NITA rates for a specific date.
     */
    public static function applicableRates(
        Carbon|string $date
    ) {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return static::query()
            ->applicableOn($date)
            ->latestFirst()
            ->get();
    }

    /**
     * Get the levy amount formatted.
     */
    public function getLevyAmountFormattedAttribute(): string
    {
        return number_format(
            (float) $this->levy_amount,
            2
        );
    }

    /**
     * Get the effective period as a readable string.
     */
    public function getEffectivePeriodAttribute(): string
    {
        $from = $this->effective_from?->format('d M Y');

        $to = $this->effective_to?->format('d M Y') ?? 'Present';

        return "{$from} - {$to}";
    }
}