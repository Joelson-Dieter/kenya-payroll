<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class NssfRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'effective_from',
        'effective_to',
        'lower_earnings_limit',
        'upper_earnings_limit',
        'employee_rate',
        'employer_rate',
        'employee_max_contribution',
        'employer_max_contribution',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',

            'lower_earnings_limit' => 'decimal:2',
            'upper_earnings_limit' => 'decimal:2',

            'employee_rate' => 'decimal:4',
            'employer_rate' => 'decimal:4',

            'employee_max_contribution' => 'decimal:2',
            'employer_max_contribution' => 'decimal:2',

            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Only active NSSF configurations.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Find configurations effective on a particular date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        $date = $date
            ? Carbon::parse($date)->toDateString()
            : now()->toDateString();

        return $query
            ->whereDate('effective_from', '<=', $date)
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $date);
            });
    }

    /**
     * Active configurations effective on a particular date.
     */
    public function scopeApplicableOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        return $query
            ->active()
            ->effectiveOn($date);
    }

    /**
     * Order configurations from newest to oldest.
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id');
    }

    /**
     * Order configurations from oldest to newest.
     */
    public function scopeOldestFirst(Builder $query): Builder
    {
        return $query
            ->orderBy('effective_from')
            ->orderBy('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function isInactive(): bool
    {
        return ! $this->isActive();
    }

    /**
     * Determine whether this configuration is effective on a date.
     */
    public function isEffectiveOn(Carbon|string|null $date = null): bool
    {
        $date = $date
            ? Carbon::parse($date)
            : now();

        if ($date->lt($this->effective_from)) {
            return false;
        }

        if (
            $this->effective_to !== null &&
            $date->gt($this->effective_to)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether this configuration can currently
     * be used for payroll calculations.
     */
    public function isApplicableOn(Carbon|string|null $date = null): bool
    {
        return $this->isActive() && $this->isEffectiveOn($date);
    }

    /*
    |--------------------------------------------------------------------------
    | Contribution Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Convert the employee rate from percentage to decimal.
     *
     * Example:
     * 6.00 => 0.06
     */
    public function getEmployeeRateDecimalAttribute(): float
    {
        return (float) $this->employee_rate / 100;
    }

    /**
     * Convert the employer rate from percentage to decimal.
     *
     * Example:
     * 6.00 => 0.06
     */
    public function getEmployerRateDecimalAttribute(): float
    {
        return (float) $this->employer_rate / 100;
    }

    /**
     * Calculate the employee contribution for pensionable earnings.
     */
    public function calculateEmployeeContribution(
        float|int|string $pensionableEarnings
    ): float {
        $earnings = max(0, (float) $pensionableEarnings);

        if ($this->upper_earnings_limit !== null) {
            $earnings = min(
                $earnings,
                (float) $this->upper_earnings_limit
            );
        }

        if (
            $this->lower_earnings_limit !== null &&
            $earnings < (float) $this->lower_earnings_limit
        ) {
            $earnings = (float) $this->lower_earnings_limit;
        }

        $contribution = $earnings * $this->employee_rate_decimal;

        if ($this->employee_max_contribution !== null) {
            $contribution = min(
                $contribution,
                (float) $this->employee_max_contribution
            );
        }

        return round($contribution, 2);
    }

    /**
     * Calculate the employer contribution for pensionable earnings.
     */
    public function calculateEmployerContribution(
        float|int|string $pensionableEarnings
    ): float {
        $earnings = max(0, (float) $pensionableEarnings);

        if ($this->upper_earnings_limit !== null) {
            $earnings = min(
                $earnings,
                (float) $this->upper_earnings_limit
            );
        }

        if (
            $this->lower_earnings_limit !== null &&
            $earnings < (float) $this->lower_earnings_limit
        ) {
            $earnings = (float) $this->lower_earnings_limit;
        }

        $contribution = $earnings * $this->employer_rate_decimal;

        if ($this->employer_max_contribution !== null) {
            $contribution = min(
                $contribution,
                (float) $this->employer_max_contribution
            );
        }

        return round($contribution, 2);
    }

    /**
     * Calculate both employee and employer contributions.
     */
    public function calculateContributions(
        float|int|string $pensionableEarnings
    ): array {
        $earnings = max(0, (float) $pensionableEarnings);

        $employeeContribution = $this->calculateEmployeeContribution($earnings);
        $employerContribution = $this->calculateEmployerContribution($earnings);

        return [
            'pensionable_earnings' => round($earnings, 2),
            'employee_rate' => (float) $this->employee_rate,
            'employer_rate' => (float) $this->employer_rate,
            'employee_contribution' => $employeeContribution,
            'employer_contribution' => $employerContribution,
            'total_contribution' => round(
                $employeeContribution + $employerContribution,
                2
            ),
            'currency' => 'KES',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Query Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get the NSSF configuration applicable on a date.
     */
    public static function applicableFor(
        Carbon|string|null $date = null
    ): ?self {
        return static::query()
            ->applicableOn($date)
            ->latestFirst()
            ->first();
    }

    /**
     * Return all active configurations applicable on a date.
     */
    public static function applicableRates(
        Carbon|string|null $date = null
    ) {
        return static::query()
            ->applicableOn($date)
            ->latestFirst()
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        return $this->isActive()
            ? 'Active'
            : 'Inactive';
    }

    public function getFormattedEmployeeRateAttribute(): string
    {
        return number_format(
            (float) $this->employee_rate,
            2
        ) . '%';
    }

    public function getFormattedEmployerRateAttribute(): string
    {
        return number_format(
            (float) $this->employer_rate,
            2
        ) . '%';
    }

    public function getFormattedLowerEarningsLimitAttribute(): string
    {
        return 'KSh ' . number_format(
            (float) $this->lower_earnings_limit,
            2
        );
    }

    public function getFormattedUpperEarningsLimitAttribute(): string
    {
        return 'KSh ' . number_format(
            (float) $this->upper_earnings_limit,
            2
        );
    }

    public function getFormattedEmployeeMaximumAttribute(): string
    {
        if ($this->employee_max_contribution === null) {
            return 'No limit';
        }

        return 'KSh ' . number_format(
            (float) $this->employee_max_contribution,
            2
        );
    }

    public function getFormattedEmployerMaximumAttribute(): string
    {
        if ($this->employer_max_contribution === null) {
            return 'No limit';
        }

        return 'KSh ' . number_format(
            (float) $this->employer_max_contribution,
            2
        );
    }
}