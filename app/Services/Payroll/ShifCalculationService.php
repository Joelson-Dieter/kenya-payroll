<?php

namespace App\Services\Payroll;

use App\Models\PayrollPeriod;
use App\Models\ShifRate;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class ShifCalculationService
{
    /**
     * Calculate SHIF for a payroll period.
     *
     * The payroll period's end date is used as the statutory
     * calculation date. This ensures the rate applicable to
     * that payroll period is selected from the database.
     *
     * @param float|int|string $earnings
     * @param PayrollPeriod $period
     * @return array
     */
    public function calculateForPeriod(
        float|int|string $earnings,
        PayrollPeriod $period
    ): array {
        $calculationDate = $this->periodCalculationDate($period);

        return $this->calculate(
            earnings: $earnings,
            date: $calculationDate
        );
    }

    /**
     * Calculate SHIF using the rate applicable on a date.
     *
     * @param float|int|string $earnings
     * @param Carbon|string|null $date
     * @return array
     */
    public function calculate(
        float|int|string $earnings,
        Carbon|string|null $date = null
    ): array {
        $calculationDate = $date
            ? Carbon::parse($date)
            : now();

        $earnings = (float) $earnings;

        if ($earnings < 0) {
            throw ValidationException::withMessages([
                'shif' => 'SHIF earnings cannot be negative.',
            ]);
        }

        $rate = $this->getApplicableRate($calculationDate);

        $calculation = $rate->calculate($earnings);

        return [
            /*
             * Earnings used for the calculation.
             */
            'earnings' => (float) ($calculation['earnings'] ?? $earnings),

            /*
             * Employee SHIF rate.
             */
            'employee_rate' => (float) (
                $calculation['employee_rate'] ?? $rate->employee_rate ?? 0
            ),

            /*
             * Configured minimum contribution.
             */
            'minimum_contribution' => (float) (
                $calculation['minimum_contribution']
                ?? $rate->minimum_contribution
                ?? 0
            ),

            /*
             * Configured maximum contribution.
             */
            'maximum_contribution' => (
                $calculation['maximum_contribution']
                ?? $rate->maximum_contribution
            ) !== null
                ? (float) (
                    $calculation['maximum_contribution']
                    ?? $rate->maximum_contribution
                )
                : null,

            /*
             * Actual employee SHIF contribution.
             *
             * IMPORTANT:
             * This is the key consumed by PayrollProcessingService.
             */
            'contribution' => (float) (
                $calculation['contribution'] ?? 0
            ),

            /*
             * Currency configured by the SHIF rate.
             */
            'currency' => $calculation['currency']
                ?? $rate->currency
                ?? 'KES',

            /*
             * Rate configuration snapshot.
             *
             * These values are returned with the calculation so
             * historical payroll calculations can remain auditable
             * even after future SHIF rate configurations are added.
             */
            'rate_id' => $rate->id,

            'rate_name' => $rate->name,

            'effective_from' => $rate->effective_from?->toDateString(),

            'effective_to' => $rate->effective_to?->toDateString(),

            /*
             * Actual date used for this calculation.
             */
            'calculation_date' => $calculationDate->toDateString(),

            /*
             * Identifies that the calculation came from the
             * database-configured SHIF rate.
             */
            'calculation_method' => 'database_configured_shif_rate',
        ];
    }

    /**
     * Get the SHIF rate applicable to a particular date.
     *
     * @param Carbon|string|null $date
     * @return ShifRate
     *
     * @throws ValidationException
     */
    public function getApplicableRate(
        Carbon|string|null $date = null
    ): ShifRate {
        $calculationDate = $date
            ? Carbon::parse($date)
            : now();

        $rate = ShifRate::applicableFor($calculationDate);

        if (! $rate) {
            throw ValidationException::withMessages([
                'shif' => sprintf(
                    'No active SHIF rate configuration is available for %s. Please configure an applicable SHIF rate before processing payroll.',
                    $calculationDate->format('d M Y')
                ),
            ]);
        }

        return $rate;
    }

    /**
     * Determine the date used for SHIF calculations.
     *
     * Payroll periods are calculated using the period end date.
     *
     * Fallback order:
     *
     * 1. Payroll period end date
     * 2. Payroll period pay date
     * 3. Payroll period start date
     * 4. Current date
     *
     * @param PayrollPeriod $period
     * @return Carbon
     */
    protected function periodCalculationDate(
        PayrollPeriod $period
    ): Carbon {
        if (! empty($period->end_date)) {
            return Carbon::parse($period->end_date);
        }

        if (! empty($period->pay_date)) {
            return Carbon::parse($period->pay_date);
        }

        if (! empty($period->start_date)) {
            return Carbon::parse($period->start_date);
        }

        return now();
    }
}