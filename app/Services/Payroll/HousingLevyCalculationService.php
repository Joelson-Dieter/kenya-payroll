<?php

namespace App\Services\Payroll;

use App\Models\HousingLevyRate;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class HousingLevyCalculationService
{
    /**
     * Calculate Housing Levy contributions for an employee.
     *
     * @param float|int $applicableAmount
     * @param Carbon|string $date
     * @return array{
     *     employee: float,
     *     employer: float,
     *     employee_rate: float,
     *     employer_rate: float,
     *     minimum_contribution: float|null,
     *     maximum_contribution: float|null,
     *     rate_id: int,
     *     rate_name: string,
     *     effective_from: string,
     *     effective_to: string|null
     * }
     */
    public function calculate(
        float|int $applicableAmount,
        Carbon|string $date
    ): array {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        $applicableAmount = max(0, (float) $applicableAmount);

        $rate = HousingLevyRate::applicableFor($date);

        if (! $rate) {
            throw ValidationException::withMessages([
                'housing_levy' => sprintf(
                    'No applicable Housing Levy rate has been configured for %s.',
                    $date->format('d M Y')
                ),
            ]);
        }

        $contributions = $rate->calculateContributions(
            $applicableAmount
        );

        return [
            'employee' => $contributions['employee'],
            'employer' => $contributions['employer'],

            'employee_rate' => (float) $rate->employee_rate,
            'employer_rate' => (float) $rate->employer_rate,

            'minimum_contribution' => $rate->minimum_contribution !== null
                ? (float) $rate->minimum_contribution
                : null,

            'maximum_contribution' => $rate->maximum_contribution !== null
                ? (float) $rate->maximum_contribution
                : null,

            'rate_id' => $rate->id,
            'rate_name' => $rate->name,

            'effective_from' => $rate->effective_from->toDateString(),

            'effective_to' => $rate->effective_to?->toDateString(),
        ];
    }

    /**
     * Calculate only the employee Housing Levy contribution.
     */
    public function calculateEmployee(
        float|int $applicableAmount,
        Carbon|string $date
    ): float {
        return $this->calculate(
            $applicableAmount,
            $date
        )['employee'];
    }

    /**
     * Calculate only the employer Housing Levy contribution.
     */
    public function calculateEmployer(
        float|int $applicableAmount,
        Carbon|string $date
    ): float {
        return $this->calculate(
            $applicableAmount,
            $date
        )['employer'];
    }

    /**
     * Determine whether an applicable Housing Levy rate exists.
     */
    public function hasApplicableRate(
        Carbon|string $date
    ): bool {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return HousingLevyRate::query()
            ->applicableOn($date)
            ->exists();
    }

    /**
     * Get the applicable Housing Levy rate.
     */
    public function getApplicableRate(
        Carbon|string $date
    ): ?HousingLevyRate {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        return HousingLevyRate::applicableFor($date);
    }

    /**
     * Validate that a Housing Levy rate exists for the payroll date.
     */
    public function validateRate(
        Carbon|string $date
    ): HousingLevyRate {
        $date = $date instanceof Carbon
            ? $date
            : Carbon::parse($date);

        $rate = $this->getApplicableRate($date);

        if (! $rate) {
            throw ValidationException::withMessages([
                'housing_levy' => sprintf(
                    'Payroll cannot be processed because no active Housing Levy rate applies on %s.',
                    $date->format('d M Y')
                ),
            ]);
        }

        return $rate;
    }
}