<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class ShifRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'effective_from',
        'effective_to',
        'employee_rate',
        'minimum_contribution',
        'maximum_contribution',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'employee_rate' => 'decimal:2',
            'minimum_contribution' => 'decimal:2',
            'maximum_contribution' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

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

    public function scopeApplicableOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        return $query
            ->active()
            ->effectiveOn($date);
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id');
    }

    public function scopeOldestFirst(Builder $query): Builder
    {
        return $query
            ->orderBy('effective_from')
            ->orderBy('id');
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function isInactive(): bool
    {
        return ! $this->isActive();
    }

    public function isEffectiveOn(
        Carbon|string|null $date = null
    ): bool {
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

    public function isApplicableOn(
        Carbon|string|null $date = null
    ): bool {
        return $this->isActive()
            && $this->isEffectiveOn($date);
    }

    public function getEmployeeRateDecimalAttribute(): float
    {
        return (float) $this->employee_rate / 100;
    }

    /**
     * Calculate employee SHIF contribution.
     *
     * Zero earnings must always produce zero SHIF.
     * Minimum and maximum limits apply only to positive earnings.
     */
    public function calculateContribution(
        float|int|string $earnings
    ): float {
        $earnings = max(0, (float) $earnings);

        if ($earnings <= 0) {
            return 0.00;
        }

        $contribution = $earnings * $this->employee_rate_decimal;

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

    public function calculate(
        float|int|string $earnings
    ): array {
        $earnings = max(0, (float) $earnings);

        $contribution = $this->calculateContribution($earnings);

        return [
            'earnings' => round($earnings, 2),
            'employee_rate' => (float) $this->employee_rate,
            'minimum_contribution' => $this->minimum_contribution !== null
                ? (float) $this->minimum_contribution
                : null,
            'maximum_contribution' => $this->maximum_contribution !== null
                ? (float) $this->maximum_contribution
                : null,
            'contribution' => $contribution,
            'currency' => 'KES',
        ];
    }

    public static function applicableFor(
        Carbon|string|null $date = null
    ): ?self {
        return static::query()
            ->applicableOn($date)
            ->latestFirst()
            ->first();
    }

    public static function applicableRates(
        Carbon|string|null $date = null
    ) {
        return static::query()
            ->applicableOn($date)
            ->latestFirst()
            ->get();
    }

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

    public function getFormattedMinimumContributionAttribute(): string
    {
        if ($this->minimum_contribution === null) {
            return 'No minimum';
        }

        return 'KSh ' . number_format(
            (float) $this->minimum_contribution,
            2
        );
    }

    public function getFormattedMaximumContributionAttribute(): string
    {
        if ($this->maximum_contribution === null) {
            return 'No maximum';
        }

        return 'KSh ' . number_format(
            (float) $this->maximum_contribution,
            2
        );
    }

    public function getEffectiveDateRangeAttribute(): string
    {
        $from = $this->effective_from
            ? $this->effective_from->format('d M Y')
            : 'N/A';

        $to = $this->effective_to
            ? $this->effective_to->format('d M Y')
            : 'Ongoing';

        return $from . ' - ' . $to;
    }
}
