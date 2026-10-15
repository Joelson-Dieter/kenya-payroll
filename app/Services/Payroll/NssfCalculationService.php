<?php

namespace App\Services\Payroll;

use App\Models\NssfRate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class NssfCalculationService
{
    /**
     * Calculate NSSF contributions using the applicable rate
     * for the supplied payroll date.
     *
     * The NSSF rate is selected from the configured
     * NssfRate records based on:
     *
     * - active status
     * - effective_from
     * - effective_to
     * - newest applicable configuration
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

        return array_merge(
            $calculation,
            [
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
            ]
        );
    }

    /**
     * Calculate only the employee NSSF contribution.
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

        return $rate->calculateEmployeeContribution($earnings);
    }

    /**
     * Calculate only the employer NSSF contribution.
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

        return $rate->calculateEmployerContribution($earnings);
    }

    /**
     * Calculate NSSF using a specific NSSF rate configuration.
     *
     * This is useful when payroll processing has already resolved
     * the exact statutory configuration that should be used.
     *
     * @param NssfRate $rate
     * @param float|int|string $pensionableEarnings
     */
    public function calculateUsingRate(
        NssfRate $rate,
        float|int|string $pensionableEarnings
    ): array {
        $earnings = $this->normalizeEarnings($pensionableEarnings);

        if (! $rate->isActive()) {
            throw new InvalidArgumentException(
                'The selected NSSF rate configuration is inactive.'
            );
        }

        $calculation = $rate->calculateContributions($earnings);

        return array_merge(
            $calculation,
            [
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
            ]
        );
    }

    /**
     * Resolve the NSSF configuration applicable on a date.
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

        if (! $rate) {
            throw (new ModelNotFoundException())->setModel(
                NssfRate::class,
                []
            );
        }

        return $rate;
    }

    /**
     * Check whether an applicable NSSF configuration exists
     * for the supplied date.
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
     * Return the applicable rate without throwing an exception.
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
     * Return a concise calculation summary.
     *
     * Useful for payroll processing, payslips and reports.
     *
     * @param float|int|string $pensionableEarnings
     * @param Carbon|string|null $payrollDate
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

            'employee_contribution' => $calculation[
                'employee_contribution'
            ],

            'employer_contribution' => $calculation[
                'employer_contribution'
            ],

            'total_contribution' => $calculation[
                'total_contribution'
            ],

            'employee_rate' => $calculation['employee_rate'],
            'employer_rate' => $calculation['employer_rate'],

            'nssf_rate_id' => $calculation['nssf_rate_id'],
            'nssf_rate_name' => $calculation['nssf_rate_name'],

            'calculation_date' => $calculation['calculation_date'],
        ];
    }

    /**
     * Resolve a calculation date.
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
     * Normalize pensionable earnings.
     *
     * Negative pensionable earnings are never allowed.
     */
    protected function normalizeEarnings(
        float|int|string $pensionableEarnings
    ): float {
        if (! is_numeric($pensionableEarnings)) {
            throw new InvalidArgumentException(
                'Pensionable earnings must be a numeric value.'
            );
        }

        $earnings = (float) $pensionableEarnings;

        if (! is_finite($earnings)) {
            throw new InvalidArgumentException(
                'Pensionable earnings must be a finite numeric value.'
            );
        }

        return round(max(0, $earnings), 2);
    }

    /**
     * Convert a nullable numeric value to float.
     */
    protected function nullableFloat(
        float|int|string|null $value
    ): ?float {
        if ($value === null) {
            return null;
        }

        return (float) $value;
    }
}