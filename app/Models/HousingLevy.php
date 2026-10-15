<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class HousingLevy extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'effective_from',
        'effective_to',
        'employee_rate',
        'employer_rate',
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
            'employee_rate' => 'decimal:4',
            'employer_rate' => 'decimal:4',
            'minimum_contribution' => 'decimal:2',
            'maximum_contribution' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope to active Housing Levy configurations.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope configurations applicable on a specific date.
     */
    public function scopeApplicableOn(
        Builder $query,
        Carbon|string $date
    ): Builder {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return $query
            ->where('is_active', true)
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
     * Determine whether this configuration applies on a date.
     */
    public function appliesOn(Carbon|string $date): bool
    {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        if (! $this->is_active) {
            return false;
        }

        if (
            $this->effective_from &&
            $date->lt($this->effective_from)
        ) {
            return false;
        }

        if (
            $this->effective_to &&
            $date->gt($this->effective_to)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Get the employee rate as a percentage.
     */
    public function getEmployeeRatePercentage(): float
    {
        return (float) $this->employee_rate;
    }

    /**
     * Get the employer rate as a percentage.
     */
    public function getEmployerRatePercentage(): float
    {
        return (float) $this->employer_rate;
    }

    /**
     * Calculate employee contribution.
     */
    public function calculateEmployeeContribution(float $grossPay): float
    {
        $amount = max(
            0,
            $grossPay * ((float) $this->employee_rate / 100)
        );

        if (! is_null($this->minimum_contribution)) {
            $amount = max(
                $amount,
                (float) $this->minimum_contribution
            );
        }

        if (! is_null($this->maximum_contribution)) {
            $amount = min(
                $amount,
                (float) $this->maximum_contribution
            );
        }

        return round($amount, 2);
    }

    /**
     * Calculate employer contribution.
     */
    public function calculateEmployerContribution(float $grossPay): float
    {
        $amount = max(
            0,
            $grossPay * ((float) $this->employer_rate / 100)
        );

        if (! is_null($this->minimum_contribution)) {
            $amount = max(
                $amount,
                (float) $this->minimum_contribution
            );
        }

        if (! is_null($this->maximum_contribution)) {
            $amount = min(
                $amount,
                (float) $this->maximum_contribution
            );
        }

        return round($amount, 2);
    }

    /**
     * Return a human-readable effective period.
     */
    public function getEffectivePeriodAttribute(): string
    {
        $from = $this->effective_from
            ? $this->effective_from->format('d M Y')
            : 'N/A';

        $to = $this->effective_to
            ? $this->effective_to->format('d M Y')
            : 'Open-ended';

        return "{$from} - {$to}";
    }
}