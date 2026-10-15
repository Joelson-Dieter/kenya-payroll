<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class EmployeePayrollReportController extends Controller
{
    /**
     * Display the employee payroll report.
     */
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);

        $periods = PayrollPeriod::query()
            ->orderByDesc('id')
            ->get();

        $departments = class_exists(Department::class)
            ? Department::query()->orderBy('name')->get()
            : collect();

        $employees = Employee::query()
            ->orderBy('id')
            ->get();

        $report = $this->generateReport($filters);

        return view('reports.employee-payroll.index', [
            'periods' => $periods,
            'departments' => $departments,
            'employees' => $employees,
            'report' => $report,
            'filters' => $filters,
        ]);
    }

    /**
     * Display a print-friendly employee payroll report.
     */
    public function print(Request $request): View
    {
        $filters = $this->validatedFilters($request);

        $report = $this->generateReport($filters);

        return view('reports.employee-payroll.print', [
            'report' => $report,
            'filters' => $filters,
        ]);
    }

    /**
     * Validate report filters.
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'payroll_period_id' => [
                'nullable',
                'integer',
                'exists:payroll_periods,id',
            ],
            'employee_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],
            'department_id' => [
                'nullable',
                'integer',
            ],
        ]);
    }

    /**
     * Generate the employee payroll report using saved payroll-run items.
     */
    private function generateReport(array $filters): array
    {
        $emptyTotals = [
            'employee_count' => 0,
            'basic_salary' => 0,
            'allowances' => 0,
            'gross_pay' => 0,
            'taxable_pay' => 0,
            'paye' => 0,
            'relief' => 0,
            'nssf' => 0,
            'shif' => 0,
            'housing_levy' => 0,
            'pension' => 0,
            'loan_deductions' => 0,
            'advance_deductions' => 0,
            'other_deductions' => 0,
            'total_deductions' => 0,
            'net_pay' => 0,
        ];

        $emptyReport = [
            'period' => null,
            'payroll_run' => null,
            'rows' => collect(),
            'totals' => $emptyTotals,
        ];

        if (empty($filters['payroll_period_id'])) {
            return $emptyReport;
        }

        $period = PayrollPeriod::find($filters['payroll_period_id']);

        if (!$period) {
            return $emptyReport;
        }

        $runQuery = PayrollRun::query()
            ->where('payroll_period_id', $period->id);

        if (Schema::hasColumn('payroll_runs', 'status')) {
            $runQuery->whereIn('status', [
                'processed',
                'approved',
                'posted',
                'completed',
            ]);
        }

        if (Schema::hasColumn('payroll_runs', 'processed_at')) {
            $runQuery->orderByDesc('processed_at');
        }

        if (Schema::hasColumn('payroll_runs', 'approved_at')) {
            $runQuery->orderByDesc('approved_at');
        }

        $run = $runQuery->orderByDesc('id')->first();

        if (!$run) {
            return array_merge($emptyReport, [
                'period' => $period,
            ]);
        }

        $itemsQuery = PayrollRunItem::query()
            ->where('payroll_run_id', $run->id);

        if (Schema::hasColumn('payroll_run_items', 'status')) {
            $itemsQuery->whereNotIn('status', ['excluded']);
        }

        if (!empty($filters['employee_id'])) {
            $itemsQuery->where('employee_id', $filters['employee_id']);
        }

        $items = $itemsQuery->with('employee')->get();

        $rows = $items
            ->filter(function ($item) use ($filters) {
                if (empty($filters['department_id'])) {
                    return true;
                }

                $employee = $item->employee;

                if (!$employee) {
                    return false;
                }

                $departmentId = $this->readValue(
                    $employee,
                    ['department_id']
                );

                return (string) $departmentId ===
                    (string) $filters['department_id'];
            })
            ->map(function ($item) {
                $employee = $item->employee;

                $basicSalary = $this->amount($item, [
                    'basic_salary',
                ]);

                $grossPay = $this->amount($item, [
                    'gross_pay',
                    'gross_salary',
                ]);

                $paye = $this->amount($item, [
                    'paye',
                    'pay_as_you_earn',
                ]);

                $relief = $this->amount($item, [
                    'relief',
                    'personal_relief',
                ]);

                $nssf = $this->amount($item, [
                    'nssf',
                    'employee_nssf',
                ]);

                $shif = $this->amount($item, [
                    'shif',
                    'employee_shif',
                ]);

                $housingLevy = $this->amount($item, [
                    'housing_levy',
                    'employee_housing_levy',
                ]);

                $pension = $this->amount($item, [
                    'pension',
                    'pension_deduction',
                    'employee_pension',
                ]);

                $loans = $this->amount($item, [
                    'loan_deductions',
                    'loan_deduction',
                    'loan_amount',
                ]);

                $advances = $this->amount($item, [
                    'advance_deductions',
                    'advance_deduction',
                    'salary_advance',
                ]);

                $otherDeductions = $this->amount($item, [
                    'other_deductions',
                    'other_deduction',
                ]);

                $totalDeductions = $this->amount($item, [
                    'total_deductions',
                    'deductions_total',
                ]);

                /*
                 * If a total-deductions column is unavailable or zero,
                 * calculate the known deductions from the saved item.
                 */
                if ($totalDeductions == 0.0) {
                    $totalDeductions =
                        $paye
                        + $nssf
                        + $shif
                        + $housingLevy
                        + $pension
                        + $loans
                        + $advances
                        + $otherDeductions;
                }

                $netPay = $this->amount($item, [
                    'net_pay',
                    'net_salary',
                ]);

                $taxablePay = $this->amount($item, [
                    'taxable_pay',
                    'taxable_salary',
                ]);

                $allowances = $this->amount($item, [
                    'allowances',
                    'total_allowances',
                    'allowance_total',
                ]);

                /*
                 * Derive allowances only when the saved item has no
                 * allowance total. This is a fallback, not a full
                 * component-by-component earnings reconstruction.
                 */
                if ($allowances == 0.0 && $grossPay > $basicSalary) {
                    $allowances = $grossPay - $basicSalary;
                }

                return [
                    'employee_id' => $employee?->id
                        ?? $item->employee_id,

                    'employee_number' => $this->readValue(
                        $employee,
                        [
                            'employee_number',
                            'staff_number',
                            'employee_no',
                            'payroll_number',
                        ]
                    ) ?? $this->readValue($item, [
                        'employee_number',
                        'staff_number',
                    ], '—'),

                    'employee_name' => $this->employeeName(
                        $employee,
                        $item
                    ),

                    'department' => $this->readValue(
                        $employee,
                        ['department_name'],
                        '—'
                    ) ?? '—',

                    'basic_salary' => $basicSalary,
                    'allowances' => $allowances,
                    'gross_pay' => $grossPay,
                    'taxable_pay' => $taxablePay,
                    'paye' => $paye,
                    'relief' => $relief,
                    'nssf' => $nssf,
                    'shif' => $shif,
                    'housing_levy' => $housingLevy,
                    'pension' => $pension,
                    'loan_deductions' => $loans,
                    'advance_deductions' => $advances,
                    'other_deductions' => $otherDeductions,
                    'total_deductions' => $totalDeductions,
                    'net_pay' => $netPay,
                ];
            })
            ->values();

        $totals = $emptyTotals;
        $totals['employee_count'] = $rows->count();

        foreach ([
            'basic_salary',
            'allowances',
            'gross_pay',
            'taxable_pay',
            'paye',
            'relief',
            'nssf',
            'shif',
            'housing_levy',
            'pension',
            'loan_deductions',
            'advance_deductions',
            'other_deductions',
            'total_deductions',
            'net_pay',
        ] as $field) {
            $totals[$field] = round(
                (float) $rows->sum($field),
                2
            );
        }

        return [
            'period' => $period,
            'payroll_run' => $run,
            'rows' => $rows,
            'totals' => $totals,
        ];
    }

    /**
     * Resolve employee name using the available employee fields.
     */
    private function employeeName($employee, PayrollRunItem $item): string
    {
        if ($employee) {
            $fullName = trim((string) $this->readValue(
                $employee,
                ['name', 'full_name', 'employee_name'],
                ''
            ));

            if ($fullName !== '') {
                return $fullName;
            }

            $parts = array_filter([
                $this->readValue($employee, ['first_name'], ''),
                $this->readValue($employee, ['middle_name'], ''),
                $this->readValue($employee, ['last_name'], ''),
            ]);

            if ($parts !== []) {
                return implode(' ', $parts);
            }
        }

        return (string) $this->readValue(
            $item,
            ['employee_name', 'name'],
            'Employee #' . ($item->employee_id ?? '—')
        );
    }

    /**
     * Safely read an attribute from a model or array of attributes.
     */
    private function readValue(
        $source,
        array $keys,
        $default = null
    ) {
        if (!$source) {
            return $default;
        }

        foreach ($keys as $key) {
            if (is_array($source) && array_key_exists($key, $source)) {
                if ($source[$key] !== null && $source[$key] !== '') {
                    return $source[$key];
                }
            }

            if (is_object($source)) {
                $attributes = method_exists($source, 'getAttributes')
                    ? $source->getAttributes()
                    : [];

                if (
                    array_key_exists($key, $attributes)
                    && $attributes[$key] !== null
                    && $attributes[$key] !== ''
                ) {
                    return $attributes[$key];
                }
            }
        }

        return $default;
    }

    /**
     * Read the first available numeric amount.
     */
    private function amount($source, array $keys): float
    {
        $value = $this->readValue($source, $keys, 0);

        return is_numeric($value)
            ? round((float) $value, 2)
            : 0.0;
    }
}