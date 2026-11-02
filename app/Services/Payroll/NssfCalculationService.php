<?php

namespace App\Services\Payroll;

use App\Models\NssfRate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class NssfCalculationService
{
    /**
     * Calculate employee and employer NSSF contributions.
     *
     * The applicable configuration is selected using its active status
     * and effective dates.
     *
     * @param float|int|string $pensionableEarnings
     * @param Carbon|string|null $payrollDate
     * @return array<string, mixed>
     */
    public function calculate(
        float|int|string $pensionableEarnings,
        Carbon|string|null $payrollDate = null
    ): array {
        $date = $this->resolveDate($payrollDate);
        $earnings = $this->normalizeEarnings($pensionableEarnings);
        $rate = $this->getApplicableRate($date);

        $calculation = $rate->calculateContributions($earnings);

        return array_merge($calculation, [
            'nssf_rate_id' => $rate->id,
            'nssf_rate_name' => $rate->name,
            'effective_from' => $rate->effective_from?->toDateString(),
            'effective_to' => $rate->effective_to?->toDateString(),

            'lower_earnings_limit' => $this->nullableFloat(
                $rate->lower_earnings_limit
            ),

            'upper_earnings_limit' => $this->nullableFloat(
                $rate->upper_earnings_limit
            ),

            'employee_max_contribution' => $this->nullableFloat(
                $rate->employee_max_contribution
            ),

            'employer_max_contribution' => $this->nullableFloat(
                $rate->employer_max_contribution
            ),

            'calculation_date' => $date->toDateString(),
        ]);
    }

    /**
     * Calculate only the employee contribution.
     *
     * @param float|int|string $pensionableEarnings
     * @param Carbon|string|null $payrollDate
     */
    public function calculateEmployeeContribution(
        float|int|string $pensionableEarnings,
        Carbon|string|null $payrollDate = null
    ): float {
        $date = $this->resolveDate($payrollDate);
        $earnings = $this->normalizeEarnings($pensionableEarnings);
        $rate = $this->getApplicableRate($date);

        return (float) $rate->calculateEmployeeContribution($earnings);
    }

    /**
     * Calculate only the employer contribution.
     *
     * @param float|int|string $pensionableEarnings
     * @param Carbon|string|null $payrollDate
     */
    public function calculateEmployerContribution(
        float|int|string $pensionableEarnings,
        Carbon|string|null $payrollDate = null
    ): float {
        $date = $this->resolveDate($payrollDate);
        $earnings = $this->normalizeEarnings($pensionableEarnings);
        $rate = $this->getApplicableRate($date);

        return (float) $rate->calculateEmployerContribution($earnings);
    }

    /**
     * Calculate using an explicitly selected NSSF rate configuration.
     *
     * @param NssfRate $rate
     * @param float|int|string $pensionableEarnings
     * @return array<string, mixed>
     */
    public function calculateUsingRate(
        NssfRate $rate,
        float|int|string $pensionableEarnings
    ): array {
        $earnings = $this->normalizeEarnings($pensionableEarnings);

        if (! $rate->isActive()) {
            throw new InvalidArgumentException(
                'Cannot calculate NSSF using an inactive rate configuration.'
            );
        }

        $calculation = $rate->calculateContributions($earnings);

        return array_merge($calculation, [
            'nssf_rate_id' => $rate->id,
            'nssf_rate_name' => $rate->name,
            'effective_from' => $rate->effective_from?->toDateString(),
            'effective_to' => $rate->effective_to?->toDateString(),

            'lower_earnings_limit' => $this->nullableFloat(
                $rate->lower_earnings_limit
            ),

            'upper_earnings_limit' => $this->nullableFloat(
                $rate->upper_earnings_limit
            ),

            'employee_max_contribution' => $this->nullableFloat(
                $rate->employee_max_contribution
            ),

            'employer_max_contribution' => $this->nullableFloat(
                $rate->employer_max_contribution
            ),
        ]);
    }

    /**
     * Find the active NSSF rate applicable on a payroll date.
     *
     * @throws ModelNotFoundException
     */
    public function getApplicableRate(
        Carbon|string|null $payrollDate = null
    ): NssfRate {
        $date = $this->resolveDate($payrollDate);

        $rate = NssfRate::query()
            ->applicableOn($date)
            ->latestFirst()
            ->first();

        if ($rate === null) {
            throw new ModelNotFoundException(
                'No active NSSF rate configuration was found for payroll date '
                . $date->toDateString()
                . '. Check the effective dates and active status in nssf_rates, '
                . 'and run the NSSF rate seeder if the table is empty.'
            );
        }

        return $rate;
    }

    /**
     * Determine whether an applicable rate exists.
     */
    public function hasApplicableRate(
        Carbon|string|null $payrollDate = null
    ): bool {
        $date = $this->resolveDate($payrollDate);

        return NssfRate::query()
            ->applicableOn($date)
            ->exists();
    }

    /**
     * Find an applicable rate without throwing an exception.
     */
    public function findApplicableRate(
        Carbon|string|null $payrollDate = null
    ): ?NssfRate {
        $date = $this->resolveDate($payrollDate);

        return NssfRate::query()
            ->applicableOn($date)
            ->latestFirst()
            ->first();
    }

    /**
     * Return a concise NSSF calculation summary.
     *
     * @param float|int|string $pensionableEarnings
     * @param Carbon|string|null $payrollDate
     * @return array<string, mixed>
     */
    public function summary(
        float|int|string $pensionableEarnings,
        Carbon|string|null $payrollDate = null
    ): array {
        $calculation = $this->calculate(
            $pensionableEarnings,
            $payrollDate
        );

        return [
            'pensionable_earnings' => $calculation['pensionable_earnings'],
            'employee_contribution' => $calculation['employee_contribution'],
            'employer_contribution' => $calculation['employer_contribution'],
            'total_contribution' => $calculation['total_contribution'],
            'employee_rate' => $calculation['employee_rate'],
            'employer_rate' => $calculation['employer_rate'],
            'nssf_rate_id' => $calculation['nssf_rate_id'],
            'nssf_rate_name' => $calculation['nssf_rate_name'],
            'calculation_date' => $calculation['calculation_date'],
        ];
    }

    /**
     * Resolve the date used for the calculation.
     */
    protected function resolveDate(
        Carbon|string|null $date
    ): Carbon {
        if ($date instanceof Carbon) {
            return $date->copy()->startOfDay();
        }

        if ($date !== null) {
            return Carbon::parse($date)->startOfDay();
        }

        return now()->startOfDay();
    }

    /**
     * Validate and normalize pensionable earnings.
     */
    protected function normalizeEarnings(
        float|int|string $pensionableEarnings
    ): float {
        if (! is_numeric($pensionableEarnings)) {
            throw new InvalidArgumentException(
                'Pensionable earnings must be numeric.'
            );
        }

        $earnings = (float) $pensionableEarnings;

        if (! is_finite($earnings)) {
            throw new InvalidArgumentException(
                'Pensionable earnings must be a finite numeric value.'
            );
        }

        if ($earnings < 0) {
            throw new InvalidArgumentException(
                'Pensionable earnings cannot be negative.'
            );
        }

        return round($earnings, 2);
    }

    /**
     * Convert a nullable numeric value to float.
     */
    protected function nullableFloat(
        float|int|string|null $value
    ): ?float {
        return $value === null ? null : (float) $value;
    }
}
