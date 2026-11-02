<?php

namespace App\Services\Reports;

use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\PayeTaxBand;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class P9AReportService
{
    /**
     * Generate a provisional annual P9A report from posted payroll.
     *
     * This service never changes payroll records. Missing information,
     * duplicate monthly runs and unsupported tax inputs are flagged.
     * A report is not marked complete unless the required checks pass.
     */
    public function generate(
        int $employeeId,
        int $year,
        int $companyId
    ): array {
        if ($year < 2000 || $year > (int) now()->format('Y') + 1) {
            throw ValidationException::withMessages([
                'year' => 'Select a valid tax year.',
            ]);
        }

        $employee = Employee::query()
            ->where('company_id', $companyId)
            ->findOrFail($employeeId);

        $months = collect(range(1, 12))->map(
            fn (int $month) => $this->emptyMonth($year, $month)
        );

        /*
         * Only payroll periods overlapping the selected tax year.
         * Employee/company scope is enforced through the employee.
         */
        $periods = PayrollPeriod::query()
            ->whereDate('start_date', '<=', "{$year}-12-31")
            ->whereDate('end_date', '>=', "{$year}-01-01")
            ->get()
            ->keyBy('id');

        $runs = PayrollRun::query()
            ->where('status', PayrollRun::STATUS_POSTED)
            ->whereIn('payroll_period_id', $periods->keys())
            ->with([
                'payrollPeriod',
                'payrollRunItems' => fn ($query) => $query
                    ->where('employee_id', $employee->id)
                    ->where('status', PayrollRunItem::STATUS_POSTED)
                    ->where('is_payable', true),
            ])
            ->orderBy('id')
            ->get();

        $warnings = [];
        $seenMonths = [];
        $processedRunIds = [];

        foreach ($runs as $run) {
            $period = $run->payrollPeriod;

            if (
                ! $period
                || ! $period->start_date
                || ! $period->end_date
            ) {
                $warnings[] = sprintf(
                    'Payroll run %s has missing or invalid period dates.',
                    $run->run_number
                );

                continue;
            }

            $item = $run->payrollRunItems->first();

            if (! $item) {
                continue;
            }

            $periodStart = Carbon::parse($period->start_date);
            $periodEnd = Carbon::parse($period->end_date);

            /*
             * Do not guess how to allocate a payroll period that
             * crosses calendar months.
             */
            if ($periodStart->format('Y-m') !== $periodEnd->format('Y-m')) {
                $warnings[] = sprintf(
                    'Payroll run %s spans multiple calendar months and requires manual allocation.',
                    $run->run_number
                );

                continue;
            }

            if ((int) $periodStart->format('Y') !== $year) {
                continue;
            }

            $monthNumber = (int) $periodStart->format('n');
            $monthName = Carbon::create(
                $year,
                $monthNumber,
                1
            )->format('F');

            /*
             * Do not silently overwrite a month containing another
             * posted run. The first run is retained for display, but
             * the warning prevents the report being considered final.
             */
            if (isset($seenMonths[$monthNumber])) {
                $warnings[] = sprintf(
                    '%s has multiple posted payroll runs. This report currently displays the first eligible run only. Reconcile supplementary or duplicate runs before issuing a P9A.',
                    $monthName
                );

                continue;
            }

            $seenMonths[$monthNumber] = true;
            $processedRunIds[] = $run->id;

            $months[$monthNumber - 1] = $this->buildMonth(
                $year,
                $monthNumber,
                $item,
                $period,
                $warnings
            );

            /*
             * Flag partial-month periods. Confirm that the snapshot
             * contains the employee's complete taxable pay for the
             * calendar month before issuing the annual card.
             */
            $calendarMonthStart = Carbon::create(
                $year,
                $monthNumber,
                1
            )->startOfDay();

            $calendarMonthEnd = $calendarMonthStart->copy()->endOfMonth();

            if (
                $periodStart->startOfDay()->gt($calendarMonthStart)
                || $periodEnd->endOfDay()->lt($calendarMonthEnd)
            ) {
                $warnings[] = sprintf(
                    '%s payroll period covers only part of the calendar month. Confirm that all taxable pay for the month is included.',
                    $monthName
                );
            }
        }

        $totals = $this->totals($months);

        $missingMonths = $months
            ->filter(fn (array $month) => ! $month['has_posted_payroll'])
            ->pluck('month')
            ->values()
            ->all();

        if ($missingMonths !== []) {
            $warnings[] = 'No eligible posted payroll snapshot was found for: '
                . implode(', ', $missingMonths)
                . '. Confirm whether no pay was earned or payroll records are missing.';
        }

        /*
         * Dedicated, verified monthly inputs for these fields are not
         * currently established by the snapshot mapping in this service.
         */
        $warnings[] = 'Benefits in kind, value of quarters, PRMF and owner-occupied interest have not been independently verified. Confirm applicable values or document why they do not apply before issuing a final P9A.';

        $warnings = array_values(array_unique($warnings));

        return [
            'year' => $year,
            'company_id' => $companyId,
            'employee' => $employee,
            'months' => $months,
            'totals' => $totals,
            'missing_months' => $missingMonths,
            'warnings' => $warnings,
            'complete' => $missingMonths === []
                && $warnings === [],
            'run_ids' => $processedRunIds,
        ];
    }

    /**
     * Create a month with a consistent set of report fields.
     */
    protected function emptyMonth(int $year, int $month): array
    {
        return [
            'month_number' => $month,
            'month' => Carbon::create($year, $month, 1)->format('F'),
            'has_posted_payroll' => false,
            'period_start' => null,
            'period_end' => null,
            'run_number' => null,

            'A' => 0.00,
            'B' => 0.00,
            'C' => 0.00,
            'D' => 0.00,
            'E1' => 0.00,
            'E2' => 0.00,
            'E3' => 0.00,
            'E' => 0.00,
            'F' => 0.00,
            'G' => 0.00,
            'H' => 0.00,
            'I' => 0.00,
            'J' => 0.00,
            'K' => 0.00,
            'L' => 0.00,
            'M' => 0.00,
            'N' => 0.00,
            'O' => 0.00,
        ];
    }

    /**
     * Build one month's figures using the saved payroll snapshot.
     */
    protected function buildMonth(
        int $year,
        int $month,
        PayrollRunItem $item,
        PayrollPeriod $period,
        array &$warnings
    ): array {
        $row = $this->emptyMonth($year, $month);

        $date = Carbon::create($year, $month, 1);

        $row['has_posted_payroll'] = true;
        $row['period_start'] = Carbon::parse(
            $period->start_date
        )->toDateString();

        $row['period_end'] = Carbon::parse(
            $period->end_date
        )->toDateString();

        $row['run_number'] = $item->payrollRun?->run_number;

        $basic = $this->money($item->basic_salary);
        $gross = $this->money($item->gross_pay);
        $nssf = $this->money($item->nssf);
        $pension = $this->money($item->pension_deductions);
        $housingLevy = $this->money($item->housing_levy);
        $shif = $this->money($item->shif);

        /*
         * A = basic salary.
         * D = saved gross pay.
         *
         * B and C are not inferred from generic allowance fields.
         * They remain provisional until benefits and quarters are
         * explicitly verified.
         */
        $row['A'] = $basic;
        $row['B'] = 0.00;
        $row['C'] = 0.00;
        $row['D'] = $gross;

        /*
         * E1 = 30% of basic/pensionable pay for this provisional
         * mapping. E2 includes the recorded NSSF and pension amounts.
         * E3 is the applicable provisional statutory ceiling.
         *
         * Confirm that each contribution qualifies under the relevant
         * tax-year rules before treating column E as final.
         */
        $pensionCap = $date->lt(Carbon::create(2024, 12, 1))
            ? 20000.00
            : 30000.00;

        $row['E1'] = round($basic * 0.30, 2);
        $row['E2'] = $this->money($nssf + $pension);
        $row['E3'] = $pensionCap;

        $row['E'] = min(
            $row['E1'],
            $row['E2'],
            $row['E3']
        );

        /*
         * F = Affordable Housing Levy.
         * G = SHIF.
         *
         * The amounts come from the posted payroll snapshot.
         * Applicability and tax-year treatment still require review.
         */
        $row['F'] = $date->gte(Carbon::create(2024, 12, 1))
            ? $housingLevy
            : 0.00;

        $row['G'] = $date->gte(Carbon::create(2024, 12, 1))
            ? $shif
            : 0.00;

        /*
         * H = PRMF.
         * I = owner-occupied interest.
         *
         * These are not independently verified by the current
         * payroll snapshot mapping and are therefore left at zero.
         */
        $row['H'] = 0.00;
        $row['I'] = 0.00;

        /*
         * Provisional total of the deductions represented in E through I.
         * This is capped at gross pay to prevent negative chargeable pay.
         */
        $row['J'] = min(
            $gross,
            round(
                $row['E']
                + $row['F']
                + $row['G']
                + $row['H']
                + $row['I'],
                2
            )
        );

        $row['K'] = max(
            0.00,
            round($gross - $row['J'], 2)
        );

        /*
         * L = tax before relief, calculated using configured tax bands
         * effective on the selected month's date.
         */
        $row['L'] = $this->taxCharged($row['K'], $date);

        $row['M'] = $this->money($item->personal_relief);
        $row['N'] = $this->money($item->insurance_relief);

        /*
         * O = PAYE recorded in the posted payroll snapshot.
         * Keep the saved figure rather than replacing it with an estimate.
         */
        $row['O'] = $this->money($item->paye);

        /*
         * Compare the P9A chargeable pay with the payroll snapshot's
         * saved taxable pay. Do not compare gross pay directly with
         * taxable pay because qualifying deductions can explain the gap.
         */
        $savedTaxablePay = $this->money($item->taxable_pay);

        if (abs($row['K'] - $savedTaxablePay) > 0.01) {
            $warnings[] = sprintf(
                '%s: calculated chargeable pay differs from saved taxable pay. Review the deduction mapping, taxable allowances, benefits and applicable exemptions.',
                $row['month']
            );
        }

        /*
         * Diagnostic comparison only. It does not replace the actual
         * PAYE stored in the posted payroll snapshot.
         */
        $provisionalPaye = max(
            0.00,
            round($row['L'] - $row['M'] - $row['N'], 2)
        );

        if (abs($row['O'] - $provisionalPaye) > 1.00) {
            $warnings[] = sprintf(
                '%s: saved PAYE differs from the provisional P9A calculation. Reconcile the applicable tax bands, qualifying deductions and reliefs before issuing the card.',
                $row['month']
            );
        }

        return $row;
    }

    /**
     * Calculate tax using the bands effective on the given date.
     */
    protected function taxCharged(
        float $chargeablePay,
        Carbon $date
    ): float {
        $bands = PayeTaxBand::query()
            ->effectiveOn($date)
            ->orderBy('sort_order')
            ->get();

        if ($bands->isEmpty()) {
            throw ValidationException::withMessages([
                'year' => sprintf(
                    'No PAYE tax bands are configured for %s. Configure the correct effective tax bands before generating this P9A.',
                    $date->format('F Y')
                ),
            ]);
        }

        if ($chargeablePay <= 0) {
            return 0.00;
        }

        return round(
            $bands->sum(
                fn (PayeTaxBand $band) => $band->calculateTax(
                    $chargeablePay
                )
            ),
            2
        );
    }

    /**
     * Sum the 12 monthly rows.
     */
    protected function totals(Collection $months): array
    {
        $fields = [
            'A', 'B', 'C', 'D',
            'E1', 'E2', 'E3', 'E',
            'F', 'G', 'H', 'I', 'J',
            'K', 'L', 'M', 'N', 'O',
        ];

        $totals = [];

        foreach ($fields as $field) {
            $totals[$field] = round(
                $months->sum(
                    fn (array $month) => (float) $month[$field]
                ),
                2
            );
        }

        $totals['months_with_posted_payroll'] = $months
            ->where('has_posted_payroll', true)
            ->count();

        return $totals;
    }

    /**
     * Convert nullable database values to two-decimal amounts.
     */
    protected function money(mixed $value): float
    {
        return round((float) ($value ?? 0), 2);
    }
}