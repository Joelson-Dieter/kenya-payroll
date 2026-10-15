<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class HousingLevyRate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'employee_rate',
        'employer_rate',
        'minimum_contribution',
        'maximum_contribution',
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
            'employee_rate' => 'decimal:4',
            'employer_rate' => 'decimal:4',
            'minimum_contribution' => 'decimal:2',
            'maximum_contribution' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope active housing levy rates.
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
            ->whereDate('effective_from', '<=', $date->toDateString())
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
     * Determine whether this rate is effective on a date.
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
     * Calculate the employee housing levy contribution.
     *
     * The rate is expressed as a percentage.
     */
    public function calculateEmployeeContribution(
        float|int $applicableAmount
    ): float {
        $contribution = $applicableAmount
            * ((float) $this->employee_rate / 100);

        if ($this->minimum_contribution !== null) {
            $contribution = max(
                $contribution,
                (float) $this->minimum_contribution
            );
        }

        if ($this->maximum_contribution !== null) {
            $contribution = min(
                $contribution,
                (float) $this->maximum_contribution
            );
        }

        return round($contribution, 2);
    }

    /**
     * Calculate the employer housing levy contribution.
     */
    public function calculateEmployerContribution(
        float|int $applicableAmount
    ): float {
        $contribution = $applicableAmount
            * ((float) $this->employer_rate / 100);

        if ($this->maximum_contribution !== null) {
            $contribution = min(
                $contribution,
                (float) $this->maximum_contribution
            );
        }

        return round($contribution, 2);
    }

    /**
     * Calculate both employee and employer contributions.
     */
    public function calculateContributions(
        float|int $applicableAmount
    ): array {
        return [
            'employee' => $this->calculateEmployeeContribution(
                $applicableAmount
            ),
            'employer' => $this->calculateEmployerContribution(
                $applicableAmount
            ),
        ];
    }

    /**
     * Get the applicable rate for a specific date.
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
     * Get all applicable rates for a specific date.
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
     * Get the employee rate formatted as a percentage.
     */
    public function getEmployeeRateFormattedAttribute(): string
    {
        return number_format(
            (float) $this->employee_rate,
            2
        ) . '%';
    }

    /**
     * Get the employer rate formatted as a percentage.
     */
    public function getEmployerRateFormattedAttribute(): string
    {
        return number_format(
            (float) $this->employer_rate,
            2
        ) . '%';
    }

    /**
     * Get the minimum contribution formatted.
     */
    public function getMinimumContributionFormattedAttribute(): string
    {
        if ($this->minimum_contribution === null) {
            return 'No minimum';
        }

        return number_format(
            (float) $this->minimum_contribution,
            2
        );
    }

    /**
     * Get the maximum contribution formatted.
     */
    public function getMaximumContributionFormattedAttribute(): string
    {
        if ($this->maximum_contribution === null) {
            return 'No maximum';
        }

        return number_format(
            (float) $this->maximum_contribution,
            2
        );
    }
}