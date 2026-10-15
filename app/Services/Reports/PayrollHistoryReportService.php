<?php

namespace App\Services\Reports;

use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class PayrollHistoryReportService
{
    /**
     * Generate the payroll / statutory history report.
     *
     * Historical reports use values stored against payroll run items.
     * Current statutory configuration is never used to recalculate payroll.
     */
    public function generate(array $filters = []): array
    {
        $payrollPeriodId = $filters['payroll_period_id'] ?? null;
        $departmentId = $filters['department_id'] ?? null;
        $positionId = $filters['position_id'] ?? null;
        $employeeId = $filters['employee_id'] ?? null;
        $status = $filters['status'] ?? null;
        $statutoryType = $filters['statutory_type'] ?? null;

        if (!$payrollPeriodId) {
            throw ValidationException::withMessages([
                'payroll_period_id' => 'Please select a payroll period.',
            ]);
        }

        $payrollRuns = PayrollRun::query()
            ->with('payrollPeriod')
            ->where('payroll_period_id', $payrollPeriodId)
            ->when(
                $status,
                fn (Builder $query) => $query->where('status', $status)
            )
            ->orderByDesc('id')
            ->get();

        if ($payrollRuns->isEmpty()) {
            return $this->emptyReport($filters);
        }

        /*
        |--------------------------------------------------------------------------
        | Historical Payroll Items
        |--------------------------------------------------------------------------
        */

        $runIds = $payrollRuns->pluck('id');

        $items = PayrollRunItem::query()
            ->with([
                'employee',
                'payrollRun.payrollPeriod',
            ])
            ->whereIn('payroll_run_id', $runIds)
            ->when(
                $departmentId,
                fn (Builder $query) => $query->where(
                    'department_id',
                    $departmentId
                )
            )
            ->when(
                $positionId,
                fn (Builder $query) => $query->where(
                    'position_id',
                    $positionId
                )
            )
            ->when(
                $employeeId,
                fn (Builder $query) => $query->where(
                    'employee_id',
                    $employeeId
                )
            )
            ->orderBy('employee_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Select Final Payroll Run
        |--------------------------------------------------------------------------
        |
        | Use the latest run for the selected payroll period to prevent
        | duplicate employee totals when multiple runs exist.
        |
        */

        $items = $this->selectFinalRunItems($items, $payrollRuns);

        /*
        |--------------------------------------------------------------------------
        | Statutory Filter
        |--------------------------------------------------------------------------
        */

        if ($statutoryType) {
            $items = $items
                ->filter(
                    fn (PayrollRunItem $item) => $this->hasStatutoryValue(
                        $item,
                        $statutoryType
                    )
                )
                ->values();
        }

        /*
        |--------------------------------------------------------------------------
        | Report Summaries
        |--------------------------------------------------------------------------
        */

        $summary = $this->buildSummary($items);

        $statutorySummary = $this->buildStatutorySummary($items);

        $employerSummary = $this->buildEmployerSummary($items);

        $departmentSummary = $this->buildDepartmentSummary($items);

        $positionSummary = $this->buildPositionSummary($items);

        $period = $payrollRuns->first()?->payrollPeriod;

        return [
            'filters' => $filters,
            'period' => $period,
            'payroll_runs' => $payrollRuns,
            'items' => $items,
            'summary' => $summary,
            'statutory_summary' => $statutorySummary,
            'employer_summary' => $employerSummary,
            'department_summary' => $departmentSummary,
            'position_summary' => $positionSummary,
            'generated_at' => now(),
        ];
    }

    /**
     * Select the latest payroll run item for the selected period.
     */
    protected function selectFinalRunItems(
        Collection $items,
        Collection $payrollRuns
    ): Collection {
        $latestRunIds = $payrollRuns
            ->sortByDesc('id')
            ->groupBy('payroll_period_id')
            ->map(fn (Collection $runs) => $runs->first()->id);

        return $items
            ->filter(function (PayrollRunItem $item) use ($latestRunIds) {
                $periodId = $item->payrollRun?->payroll_period_id;

                if (!$periodId) {
                    return true;
                }

                return (int) $item->payroll_run_id === (int) (
                    $latestRunIds[$periodId] ?? $item->payroll_run_id
                );
            })
            ->values();
    }

    /**
     * Build the main payroll summary.
     */
    protected function buildSummary(Collection $items): array
    {
        return [
            'employees' => $items->count(),
            'basic_salary' => $this->sum($items, 'basic_salary'),
            'gross_pay' => $this->sum($items, 'gross_pay'),
            'taxable_pay' => $this->sum($items, 'taxable_pay'),
            'total_deductions' => $this->sum($items, 'total_deductions'),
            'net_pay' => $this->sum($items, 'net_pay'),

            // Do not rely exclusively on the stored total_payroll_cost.
            'total_payroll_cost' => $this->sumPayrollCost($items),
        ];
    }

    /**
     * Build the statutory deduction summary.
     */
    protected function buildStatutorySummary(Collection $items): array
    {
        $paye = $this->sum($items, 'paye');
        $nssf = $this->sum($items, 'nssf');
        $shif = $this->sum($items, 'shif');
        $housingLevy = $this->sum($items, 'housing_levy');
        $pension = $this->sum($items, 'pension_deductions');

        return [
            'paye' => $paye,
            'nssf' => $nssf,
            'shif' => $shif,
            'housing_levy' => $housingLevy,
            'pension' => $pension,
            'total' => round(
                $paye + $nssf + $shif + $housingLevy + $pension,
                2
            ),
        ];
    }

    /**
     * Build the employer contribution summary.
     */
    protected function buildEmployerSummary(Collection $items): array
    {
        $nssf = $this->sum($items, 'employer_nssf');

        $housingLevy = $this->sum(
            $items,
            'employer_housing_levy'
        );

        $other = $this->sum(
            $items,
            'other_employer_contributions'
        );

        /*
         * Some payroll implementations store the overall employer
         * contribution separately. Prefer that stored value when it is
         * available and positive; otherwise use the contribution breakdown.
         */
        $storedTotal = $this->sum(
            $items,
            'total_employer_contributions'
        );

        $total = $storedTotal > 0
            ? $storedTotal
            : round($nssf + $housingLevy + $other, 2);

        return [
            'employer_nssf' => $nssf,
            'employer_housing_levy' => $housingLevy,
            'other_employer_contributions' => $other,
            'total' => $total,
        ];
    }

    /**
     * Calculate the payroll cost for one employee's historical payroll item.
     *
     * Priority:
     * 1. Use the stored total payroll cost when it is positive.
     * 2. Otherwise use gross pay plus recorded employer contributions.
     *
     * The fallback does not recalculate employee deductions or statutory rates.
     */
    protected function payrollCostForItem(
        PayrollRunItem $item
    ): float {
        $storedCost = (float) ($item->total_payroll_cost ?? 0);

        if ($storedCost > 0) {
            return round($storedCost, 2);
        }

        $grossPay = (float) ($item->gross_pay ?? 0);

        $storedEmployerContributions = (float) (
            $item->total_employer_contributions ?? 0
        );

        if ($storedEmployerContributions > 0) {
            $employerContributions = $storedEmployerContributions;
        } else {
            $employerContributions =
                (float) ($item->employer_nssf ?? 0)
                + (float) ($item->employer_housing_levy ?? 0)
                + (float) ($item->other_employer_contributions ?? 0);
        }

        return round(
            $grossPay + $employerContributions,
            2
        );
    }

    /**
     * Sum the correctly resolved payroll cost for all items.
     */
    protected function sumPayrollCost(Collection $items): float
    {
        return round(
            $items->sum(
                fn (PayrollRunItem $item) => $this->payrollCostForItem(
                    $item
                )
            ),
            2
        );
    }

    /**
     * Build department-level summary.
     */
    protected function buildDepartmentSummary(Collection $items): Collection
    {
        return $items
            ->groupBy(
                fn (PayrollRunItem $item) => $item->department_id ?? 'unassigned'
            )
            ->map(function (Collection $departmentItems) {
                $first = $departmentItems->first();

                return [
                    'department_id' => $first?->department_id,
                    'department_name' => $this->departmentName($first),
                    'employees' => $departmentItems->count(),
                    'gross_pay' => $this->sum(
                        $departmentItems,
                        'gross_pay'
                    ),
                    'paye' => $this->sum($departmentItems, 'paye'),
                    'nssf' => $this->sum($departmentItems, 'nssf'),
                    'shif' => $this->sum($departmentItems, 'shif'),
                    'housing_levy' => $this->sum(
                        $departmentItems,
                        'housing_levy'
                    ),
                    'pension' => $this->sum(
                        $departmentItems,
                        'pension_deductions'
                    ),
                    'total_deductions' => $this->sum(
                        $departmentItems,
                        'total_deductions'
                    ),
                    'net_pay' => $this->sum(
                        $departmentItems,
                        'net_pay'
                    ),

                    // Use the same calculation as the main summary.
                    'payroll_cost' => $this->sumPayrollCost(
                        $departmentItems
                    ),
                ];
            })
            ->sortBy('department_name')
            ->values();
    }

    /**
     * Resolve department name without assuming a PayrollRunItem relationship.
     */
    protected function departmentName(?PayrollRunItem $item): string
    {
        if (!$item) {
            return 'Unassigned';
        }

        if (filled($item->department_name)) {
            return (string) $item->department_name;
        }

        $employee = $item->employee;

        if (!$employee) {
            return 'Unassigned';
        }

        if ($employee->relationLoaded('department')) {
            return $employee->department?->name ?? 'Unassigned';
        }

        return 'Unassigned';
    }

    /**
     * Build position-level summary.
     */
    protected function buildPositionSummary(Collection $items): Collection
    {
        return $items
            ->groupBy(
                fn (PayrollRunItem $item) => $item->position_id ?? 'unassigned'
            )
            ->map(function (Collection $positionItems) {
                $first = $positionItems->first();

                return [
                    'position_id' => $first?->position_id,
                    'position_title' => $this->positionTitle($first),
                    'employees' => $positionItems->count(),
                    'gross_pay' => $this->sum(
                        $positionItems,
                        'gross_pay'
                    ),
                    'paye' => $this->sum($positionItems, 'paye'),
                    'nssf' => $this->sum($positionItems, 'nssf'),
                    'shif' => $this->sum($positionItems, 'shif'),
                    'housing_levy' => $this->sum(
                        $positionItems,
                        'housing_levy'
                    ),
                    'pension' => $this->sum(
                        $positionItems,
                        'pension_deductions'
                    ),
                    'total_deductions' => $this->sum(
                        $positionItems,
                        'total_deductions'
                    ),
                    'net_pay' => $this->sum(
                        $positionItems,
                        'net_pay'
                    ),

                    // Use the same calculation as the main summary.
                    'payroll_cost' => $this->sumPayrollCost(
                        $positionItems
                    ),
                ];
            })
            ->sortBy('position_title')
            ->values();
    }

    /**
     * Resolve position title without assuming a PayrollRunItem relationship.
     */
    protected function positionTitle(?PayrollRunItem $item): string
    {
        if (!$item) {
            return 'Unassigned';
        }

        if (filled($item->position_title)) {
            return (string) $item->position_title;
        }

        $employee = $item->employee;

        if (!$employee) {
            return 'Unassigned';
        }

        if ($employee->relationLoaded('position')) {
            return $employee->position?->title ?? 'Unassigned';
        }

        return 'Unassigned';
    }

    /**
     * Determine whether an employee has a value for a statutory category.
     */
    protected function hasStatutoryValue(
        PayrollRunItem $item,
        string $type
    ): bool {
        return match ($type) {
            'paye' => (float) ($item->paye ?? 0) > 0,
            'nssf' => (float) ($item->nssf ?? 0) > 0,
            'shif' => (float) ($item->shif ?? 0) > 0,
            'housing_levy' => (float) ($item->housing_levy ?? 0) > 0,
            'pension' => (float) ($item->pension_deductions ?? 0) > 0,
            'employer_nssf' => (float) ($item->employer_nssf ?? 0) > 0,
            'employer_housing_levy' =>
                (float) ($item->employer_housing_levy ?? 0) > 0,
            'other_deductions' =>
                (float) ($item->other_deductions ?? 0) > 0,
            'loan_deductions' =>
                (float) ($item->loan_deductions ?? 0) > 0,
            'advance_deductions' =>
                (float) ($item->advance_deductions ?? 0) > 0,
            default => true,
        };
    }

    /**
     * Return an empty report structure.
     */
    protected function emptyReport(array $filters = []): array
    {
        return [
            'filters' => $filters,
            'period' => null,
            'payroll_runs' => collect(),
            'items' => collect(),

            'summary' => [
                'employees' => 0,
                'basic_salary' => 0,
                'gross_pay' => 0,
                'taxable_pay' => 0,
                'total_deductions' => 0,
                'net_pay' => 0,
                'total_payroll_cost' => 0,
            ],

            'statutory_summary' => [
                'paye' => 0,
                'nssf' => 0,
                'shif' => 0,
                'housing_levy' => 0,
                'pension' => 0,
                'total' => 0,
            ],

            'employer_summary' => [
                'employer_nssf' => 0,
                'employer_housing_levy' => 0,
                'other_employer_contributions' => 0,
                'total' => 0,
            ],

            'department_summary' => collect(),
            'position_summary' => collect(),
            'generated_at' => now(),
        ];
    }

    /**
     * Safely sum a numeric column.
     */
    protected function sum(Collection $items, string $column): float
    {
        return round(
            $items->sum(
                fn (PayrollRunItem $item) => (float) (
                    $item->{$column} ?? 0
                )
            ),
            2
        );
    }
}