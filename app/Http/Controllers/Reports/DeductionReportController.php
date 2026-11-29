<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Position;
use App\Services\Reports\DeductionReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DeductionReportController extends Controller
{
    protected DeductionReportService $reportService;

    public function __construct(DeductionReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display the deduction report.
     */
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);

        $periods = PayrollPeriod::query()
            ->orderByDesc('id')
            ->get();

        $departments = Department::query()
            ->orderBy('name')
            ->get();

        $employees = Employee::query()
            ->orderBy('first_name')
            ->get();

        $positions = Position::query()
            ->orderBy('title')
            ->get();

        $report = $this->reportService->generate($filters);

        $report = $this->normalizeReport($report);

        $rows = $this->applyReportFilters(
            $report['rows'],
            $filters
        );

        $report['rows'] = $rows;
        $report['totals'] = $this->recalculateTotals($rows);
        $report['deduction_columns'] = $this->buildDeductionColumns($rows);

        $deductionTypes = $this->buildDeductionTypes(
            $report['deduction_columns']
        );

        return view('reports.deductions.index', [
            'periods' => $periods,
            'departments' => $departments,
            'employees' => $employees,
            'positions' => $positions,
            'deductionTypes' => $deductionTypes,
            'report' => $report,
            'rows' => $report['rows'],
            'totals' => $report['totals'],
            'deductionColumns' => $report['deduction_columns'],
            'filters' => $filters,
        ]);
    }

    /**
     * Display the printable deduction report.
     */
    public function print(Request $request): View
    {
        $filters = $this->validatedFilters($request);

        $report = $this->reportService->generate($filters);

        $report = $this->normalizeReport($report);

        $rows = $this->applyReportFilters(
            $report['rows'],
            $filters
        );

        $report['rows'] = $rows;
        $report['totals'] = $this->recalculateTotals($rows);
        $report['deduction_columns'] = $this->buildDeductionColumns($rows);

        $deductionTypes = $this->buildDeductionTypes(
            $report['deduction_columns']
        );

        return view('reports.deductions.print', [
            'report' => $report,
            'rows' => $report['rows'],
            'totals' => $report['totals'],
            'deductionTypes' => $deductionTypes,
            'deductionColumns' => $report['deduction_columns'],
            'filters' => $filters,
        ]);
    }

    /**
     * Read only the supported report filters.
     */
    protected function validatedFilters(Request $request): array
    {
        return $request->only([
            'payroll_period_id',
            'department_id',
            'employee_id',
            'position_id',
            'employment_status',
            'deduction_type',
        ]);
    }

    /**
     * Normalize the report without changing actual deduction amounts.
     *
     * In particular, SACCO is never subtracted from other deductions.
     */
    protected function normalizeReport(?array $report): array
    {
        $report = $report ?? [];

        $rows = $report['rows'] ?? collect();

        if (!$rows instanceof Collection) {
            $rows = collect($rows);
        }

        $rows = $rows->map(function ($row) {
            $row = (array) $row;

            $row['paye'] = $this->firstNumericValue([
                $row['paye'] ?? null,
            ]);

            $row['nssf'] = $this->firstNumericValue([
                $row['nssf'] ?? null,
            ]);

            $row['shif'] = $this->firstNumericValue([
                $row['shif'] ?? null,
            ]);

            $row['housing_levy'] = $this->firstNumericValue([
                $row['housing_levy'] ?? null,
            ]);

            $row['helb'] = $this->firstNumericValue([
                $row['helb'] ?? null,
            ]);

            $row['pension'] = $this->firstNumericValue([
                $row['pension'] ?? null,
            ]);

            $row['sacco'] = $this->firstNumericValue([
                $row['sacco'] ?? null,
            ]);

            $row['loan_deductions'] = $this->firstNumericValue([
                $row['loan_deductions'] ?? null,
            ]);

            $row['advance_deductions'] = $this->firstNumericValue([
                $row['advance_deductions'] ?? null,
            ]);

            /*
             * Do not subtract SACCO from this field.
             * It remains the original stored value.
             */
            $row['other_deductions'] = $this->firstNumericValue([
                $row['other_deductions'] ?? null,
            ]);

            $row['total_deductions'] = $this->firstNumericValue([
                $row['total_deductions'] ?? null,
            ]);

            $row['net_salary'] = $this->firstNumericValue([
                $row['net_salary'] ?? null,
            ]);

            $row['overtime'] = $this->firstNumericValue([
                $row['overtime'] ?? null,
            ]);

            $row['deduction_lines'] = is_array(
                $row['deduction_lines'] ?? null
            ) ? $row['deduction_lines'] : [];

            $row['deduction_amounts'] = is_array(
                $row['deduction_amounts'] ?? null
            ) ? $row['deduction_amounts'] : [];

            return $row;
        })->values();

        $report['rows'] = $rows;

        $report['deduction_columns'] = is_array(
            $report['deduction_columns'] ?? null
        ) ? $report['deduction_columns'] : [];

        $report['totals'] = $this->recalculateTotals($rows);

        return $report;
    }

    /**
     * Apply the selected deduction type filter.
     *
     * A dynamic deduction type is matched using its actual snapshot key.
     * The employee's full posted deduction total remains unchanged.
     */
    protected function applyReportFilters(
        Collection $rows,
        array $filters
    ): Collection {
        $deductionType = trim(
            (string) ($filters['deduction_type'] ?? '')
        );

        if ($deductionType === '') {
            return $rows->values();
        }

        return $rows->filter(function (array $row) use ($deductionType) {
            /*
             * Standard statutory and legacy deduction fields.
             */
            $standardFields = [
                'paye',
                'nssf',
                'shif',
                'housing_levy',
                'helb',
                'pension',
                'sacco',
                'loan_deductions',
                'advance_deductions',
                'other_deductions',
            ];

            if (in_array($deductionType, $standardFields, true)) {
                return (float) ($row[$deductionType] ?? 0) > 0;
            }

            /*
             * Dynamic configured deductions.
             */
            $amounts = $row['deduction_amounts'] ?? [];

            if (
                array_key_exists($deductionType, $amounts)
                && (float) $amounts[$deductionType] > 0
            ) {
                return true;
            }

            foreach (($row['deduction_lines'] ?? []) as $line) {
                $key = (string) ($line['key'] ?? '');
                $code = (string) ($line['code'] ?? '');
                $label = (string) ($line['label'] ?? '');
                $amount = (float) ($line['amount'] ?? 0);

                if (
                    $amount > 0
                    && (
                        $key === $deductionType
                        || $code === $deductionType
                        || $label === $deductionType
                    )
                ) {
                    return true;
                }
            }

            return false;
        })->values();
    }

    /**
     * Build the dynamic deduction column definitions.
     */
    protected function buildDeductionColumns(Collection $rows): array
    {
        $columns = [];

        foreach ($rows as $row) {
            foreach (($row['deduction_lines'] ?? []) as $line) {
                $key = (string) ($line['key'] ?? '');

                if ($key === '') {
                    continue;
                }

                if (!isset($columns[$key])) {
                    $columns[$key] = [
                        'key' => $key,
                        'code' => $line['code'] ?? $key,
                        'label' => $line['label'] ?? $key,
                        'total' => 0.0,
                    ];
                }

                $columns[$key]['total'] += (float) (
                    $line['amount'] ?? 0
                );
            }
        }

        foreach ($columns as &$column) {
            $column['total'] = round($column['total'], 2);
        }

        unset($column);

        return array_values($columns);
    }

    /**
     * Build the deduction type filter options.
     */
    protected function buildDeductionTypes(array $deductionColumns): array
    {
        $types = [
            'paye' => 'PAYE',
            'nssf' => 'NSSF',
            'shif' => 'SHIF',
            'housing_levy' => 'Housing Levy',
            'helb' => 'HELB',
            'pension' => 'Pension',
        ];

        foreach ($deductionColumns as $column) {
            $key = (string) ($column['key'] ?? '');

            if ($key === '') {
                continue;
            }

            $types[$key] = (string) (
                $column['label'] ?? $key
            );
        }

        return $types;
    }

    /**
     * Safely get the first numeric value.
     */
    protected function firstNumericValue(
        array $values,
        float $default = 0.0
    ): float {
        foreach ($values as $value) {
            if (
                $value !== null
                && $value !== ''
                && is_numeric($value)
            ) {
                return round((float) $value, 2);
            }

            if (is_string($value)) {
                $clean = str_replace(
                    [',', 'KSh', 'KES', ' '],
                    '',
                    $value
                );

                if (is_numeric($clean)) {
                    return round((float) $clean, 2);
                }
            }
        }

        return $default;
    }

    /**
     * Recalculate report totals from the displayed employee rows.
     *
     * Posted total deductions and net salary are preserved as supplied
     * by the service. Dynamic deduction totals are calculated separately.
     */
    protected function recalculateTotals(Collection $rows): array
    {
        $employeeCount = $rows
            ->filter(function (array $row) {
                return !empty($row['employee_id'])
                    || !empty($row['employee_number'])
                    || !empty($row['employee_name']);
            })
            ->count();

        $totalDeductions = round(
            $rows->sum('total_deductions'),
            2
        );

        $netSalary = round(
            $rows->sum('net_salary'),
            2
        );

        $deductionsByComponent = [];

        foreach ($rows as $row) {
            foreach (($row['deduction_amounts'] ?? []) as $key => $amount) {
                $deductionsByComponent[$key] =
                    ($deductionsByComponent[$key] ?? 0)
                    + (float) $amount;
            }
        }

        foreach ($deductionsByComponent as &$amount) {
            $amount = round($amount, 2);
        }

        unset($amount);

        return [
            'employee_count' => $employeeCount,

            'paye' => round($rows->sum('paye'), 2),
            'nssf' => round($rows->sum('nssf'), 2),
            'shif' => round($rows->sum('shif'), 2),

            'housing_levy' => round(
                $rows->sum('housing_levy'),
                2
            ),

            'helb' => round($rows->sum('helb'), 2),
            'pension' => round($rows->sum('pension'), 2),

            'sacco' => round($rows->sum('sacco'), 2),

            'loan_deductions' => round(
                $rows->sum('loan_deductions'),
                2
            ),

            'advance_deductions' => round(
                $rows->sum('advance_deductions'),
                2
            ),

            'other_deductions' => round(
                $rows->sum('other_deductions'),
                2
            ),

            'deductions_by_component' => $deductionsByComponent,

            'total_deductions' => $totalDeductions,

            'net_salary' => $netSalary,

            'overtime' => round($rows->sum('overtime'), 2),

            'average_deductions' => $employeeCount > 0
                ? round($totalDeductions / $employeeCount, 2)
                : 0.0,

            'average_net_salary' => $employeeCount > 0
                ? round($netSalary / $employeeCount, 2)
                : 0.0,
        ];
    }
}
