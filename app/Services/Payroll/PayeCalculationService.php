<?php

namespace App\Services\Payroll;

use App\Models\PayeTaxBand;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class PayeCalculationService
{
    /**
     * Kenya PAYE personal relief.
     *
     * This is kept here as a configurable default so the service can
     * calculate PAYE even before a dedicated payroll settings module
     * is introduced.
     */
    protected float $personalRelief = 2400.00;

    /**
     * Calculate PAYE using the active PAYE tax bands.
     *
     * The calculation is progressive:
     * - Income is allocated across each applicable tax band.
     * - Each portion is taxed at that band's rate.
     * - Personal relief is deducted from the calculated tax.
     * - PAYE cannot fall below zero.
     *
     * @param  float|int|string  $taxableIncome
     * @param  Carbon|string|null  $date
     * @param  float|int|string|null  $personalRelief
     * @return array<string, mixed>
     */
    public function calculate(
        float|int|string $taxableIncome,
        Carbon|string|null $date = null,
        float|int|string|null $personalRelief = null
    ): array {
        $taxableIncome = $this->normaliseAmount($taxableIncome);

        if ($taxableIncome < 0) {
            throw new InvalidArgumentException('Taxable income cannot be negative.');
        }

        $calculationDate = $this->resolveDate($date);

        $relief = $personalRelief !== null
            ? $this->normaliseAmount($personalRelief)
            : $this->getPersonalRelief();

        if ($relief < 0) {
            throw new InvalidArgumentException('Personal relief cannot be negative.');
        }

        $bands = $this->getApplicableBands($calculationDate);

        $breakdown = [];
        $remainingIncome = $taxableIncome;
        $grossTax = 0.00;

        foreach ($bands as $band) {
            if ($remainingIncome <= 0) {
                break;
            }

            $minimum = $this->normaliseAmount($band->minimum_amount);

            $maximum = $band->maximum_amount !== null
                ? $this->normaliseAmount($band->maximum_amount)
                : null;

            /*
             * Ignore bands that end before the taxable income starts.
             */
            if ($maximum !== null && $taxableIncome <= $minimum) {
                continue;
            }

            /*
             * Determine how much of the taxable income falls within
             * this specific band.
             */
            if ($maximum === null) {
                $bandWidth = null;
            } else {
                $bandWidth = max(0, $maximum - $minimum);
            }

            if ($taxableIncome <= $minimum) {
                continue;
            }

            $incomeAboveMinimum = $taxableIncome - $minimum;

            if ($bandWidth === null) {
                $taxableInBand = min(
                    $remainingIncome,
                    max(0, $incomeAboveMinimum)
                );
            } else {
                $taxableInBand = min(
                    $remainingIncome,
                    $bandWidth
                );
            }

            if ($taxableInBand <= 0) {
                continue;
            }

            $taxRate = $this->normaliseRate($band->tax_rate);

            $taxForBand = round(
                $taxableInBand * ($taxRate / 100),
                2
            );

            $grossTax += $taxForBand;
            $remainingIncome -= $taxableInBand;

            $breakdown[] = [
                'id' => $band->id,
                'name' => $band->name,
                'minimum_amount' => round($minimum, 2),
                'maximum_amount' => $maximum !== null
                    ? round($maximum, 2)
                    : null,
                'tax_rate' => $taxRate,
                'taxable_amount' => round($taxableInBand, 2),
                'tax_amount' => $taxForBand,
                'sort_order' => $band->sort_order,
            ];
        }

        $grossTax = round($grossTax, 2);

        /*
         * Personal relief cannot create a negative PAYE liability.
         */
        $reliefApplied = min($grossTax, $relief);

        $paye = max(
            0,
            round($grossTax - $reliefApplied, 2)
        );

        return [
            'taxable_income' => round($taxableIncome, 2),

            'gross_tax' => $grossTax,

            'personal_relief' => round($relief, 2),

            'personal_relief_applied' => round($reliefApplied, 2),

            'paye' => $paye,

            'net_tax_after_relief' => $paye,

            'calculation_date' => $calculationDate->toDateString(),

            'currency' => 'KES',

            'tax_bands' => $breakdown,

            'bands_count' => count($breakdown),

            'calculation_method' => 'progressive',

            'is_taxable' => $taxableIncome > 0,
        ];
    }

    /**
     * Calculate PAYE and return only the final PAYE amount.
     *
     * Useful when payroll processing only needs the deduction amount.
     */
    public function calculatePaye(
        float|int|string $taxableIncome,
        Carbon|string|null $date = null,
        float|int|string|null $personalRelief = null
    ): float {
        return $this->calculate(
            $taxableIncome,
            $date,
            $personalRelief
        )['paye'];
    }

    /**
     * Calculate the gross tax before personal relief.
     */
    public function calculateGrossTax(
        float|int|string $taxableIncome,
        Carbon|string|null $date = null
    ): float {
        return $this->calculate(
            $taxableIncome,
            $date,
            0
        )['gross_tax'];
    }

    /**
     * Calculate the tax for a single band.
     */
    public function calculateBandTax(
        float|int|string $taxableAmount,
        float|int|string $taxRate
    ): float {
        $taxableAmount = $this->normaliseAmount($taxableAmount);
        $taxRate = $this->normaliseRate($taxRate);

        if ($taxableAmount < 0) {
            throw new InvalidArgumentException(
                'Taxable amount cannot be negative.'
            );
        }

        if ($taxRate < 0 || $taxRate > 100) {
            throw new InvalidArgumentException(
                'Tax rate must be between 0 and 100 percent.'
            );
        }

        return round(
            $taxableAmount * ($taxRate / 100),
            2
        );
    }

    /**
     * Return all active PAYE bands applicable on a given date.
     */
    public function getApplicableBands(
        Carbon|string|null $date = null
    ): Collection {
        $date = $this->resolveDate($date);

        return PayeTaxBand::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $date->toDateString())
            ->where(function ($query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $date->toDateString()
                    );
            })
            ->orderBy('sort_order')
            ->orderBy('minimum_amount')
            ->get();
    }

    /**
     * Get the configured personal relief.
     */
    public function getPersonalRelief(): float
    {
        return round($this->personalRelief, 2);
    }

    /**
     * Set personal relief at runtime.
     *
     * This allows a payroll settings module to supply the current
     * statutory relief without changing this service.
     */
    public function setPersonalRelief(
        float|int|string $personalRelief
    ): static {
        $personalRelief = $this->normaliseAmount($personalRelief);

        if ($personalRelief < 0) {
            throw new InvalidArgumentException(
                'Personal relief cannot be negative.'
            );
        }

        $this->personalRelief = $personalRelief;

        return $this;
    }

    /**
     * Validate that the configured PAYE bands are usable.
     *
     * This is useful during payroll setup/testing and prevents
     * calculations from silently using overlapping or invalid bands.
     */
    public function validateBands(
        Carbon|string|null $date = null
    ): array {
        $bands = $this->getApplicableBands($date);

        $errors = [];
        $previousMaximum = null;

        foreach ($bands as $index => $band) {
            $minimum = $this->normaliseAmount($band->minimum_amount);

            $maximum = $band->maximum_amount !== null
                ? $this->normaliseAmount($band->maximum_amount)
                : null;

            $rate = $this->normaliseRate($band->tax_rate);

            if ($minimum < 0) {
                $errors[] = "Band {$band->name} has a negative minimum amount.";
            }

            if ($maximum !== null && $maximum <= $minimum) {
                $errors[] = "Band {$band->name} has an invalid maximum amount.";
            }

            if ($rate < 0 || $rate > 100) {
                $errors[] = "Band {$band->name} has an invalid tax rate.";
            }

            if (
                $previousMaximum !== null &&
                $minimum < $previousMaximum
            ) {
                $errors[] = "Band {$band->name} overlaps the previous PAYE band.";
            }

            if (
                $previousMaximum === null &&
                $index > 0
            ) {
                $errors[] = "Band {$band->name} follows an open-ended PAYE band.";
            }

            $previousMaximum = $maximum;
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'bands_count' => $bands->count(),
            'effective_date' => $this->resolveDate($date)->toDateString(),
        ];
    }

    /**
     * Determine whether PAYE bands exist for a given date.
     */
    public function hasApplicableBands(
        Carbon|string|null $date = null
    ): bool {
        return $this->getApplicableBands($date)->isNotEmpty();
    }

    /**
     * Resolve the calculation date.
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
     * Normalise a monetary amount.
     */
    protected function normaliseAmount(
        float|int|string|null $amount
    ): float {
        if ($amount === null || $amount === '') {
            return 0.00;
        }

        if (!is_numeric($amount)) {
            throw new InvalidArgumentException(
                'Amount must be a valid numeric value.'
            );
        }

        return round((float) $amount, 2);
    }

    /**
     * Normalise a percentage rate.
     */
    protected function normaliseRate(
        float|int|string|null $rate
    ): float {
        if ($rate === null || $rate === '') {
            return 0.00;
        }

        if (!is_numeric($rate)) {
            throw new InvalidArgumentException(
                'Tax rate must be a valid numeric value.'
            );
        }

        return round((float) $rate, 4);
    }
}