<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Position;
use App\Services\Reports\DeductionReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DeductionReportController extends Controller
{
    public function __construct(
        protected DeductionReportService $reportService
    ) {
    }

    /**
     * Display the Deduction Report.
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Payroll Periods
        |--------------------------------------------------------------------------
        */
        $periodQuery = PayrollPeriod::query();

        if (Schema::hasColumn('payroll_periods', 'start_date')) {
            $periodQuery
                ->orderByDesc('start_date')
                ->orderByDesc('id');
        } else {
            $periodQuery->orderByDesc('id');
        }

        $periods = $periodQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Departments
        |--------------------------------------------------------------------------
        */
        $departmentQuery = Department::query();

        if (Schema::hasColumn('departments', 'name')) {
            $departmentQuery->orderBy('name');
        } elseif (Schema::hasColumn('departments', 'title')) {
            $departmentQuery->orderBy('title');
        } elseif (Schema::hasColumn('departments', 'code')) {
            $departmentQuery->orderBy('code');
        } else {
            $departmentQuery->orderBy('id');
        }

        $departments = $departmentQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */
        $employeeQuery = Employee::query();

        if (Schema::hasColumn('employees', 'first_name')) {
            $employeeQuery->orderBy('first_name');

            if (Schema::hasColumn('employees', 'last_name')) {
                $employeeQuery->orderBy('last_name');
            }
        } elseif (Schema::hasColumn('employees', 'name')) {
            $employeeQuery->orderBy('name');
        } elseif (Schema::hasColumn('employees', 'employee_number')) {
            $employeeQuery->orderBy('employee_number');
        } else {
            $employeeQuery->orderBy('id');
        }

        $employees = $employeeQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Positions
        |--------------------------------------------------------------------------
        |
        | The Position table in this project does not use a "name" column.
        |
        */
        $positionQuery = Position::query();

        if (Schema::hasColumn('positions', 'title')) {
            $positionQuery->orderBy('title');
        } elseif (Schema::hasColumn('positions', 'position_name')) {
            $positionQuery->orderBy('position_name');
        } elseif (Schema::hasColumn('positions', 'job_title')) {
            $positionQuery->orderBy('job_title');
        } elseif (Schema::hasColumn('positions', 'code')) {
            $positionQuery->orderBy('code');
        } else {
            $positionQuery->orderBy('id');
        }

        $positions = $positionQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Deduction Types
        |--------------------------------------------------------------------------
        |
        | These are the standard deduction categories currently supported by
        | the Kenya Payroll system.
        |
        */
        $deductionTypes = [
            'paye' => 'PAYE',
            'nssf' => 'NSSF',
            'shif' => 'SHIF',
            'housing_levy' => 'Housing Levy',
            'helb' => 'HELB',
            'pension' => 'Pension',
            'other_deductions' => 'Other Deductions',
        ];

        /*
        |--------------------------------------------------------------------------
        | Generate Report
        |--------------------------------------------------------------------------
        */
        $report = null;

        if ($request->filled('payroll_period_id')) {
            $report = $this->reportService->generate(
                $request->only([
                    'payroll_period_id',
                    'department_id',
                    'employee_id',
                    'position_id',
                    'employment_status',
                ])
            );

            /*
            |--------------------------------------------------------------------------
            | Deduction Type Filter
            |--------------------------------------------------------------------------
            |
            | Deduction type is a report-level filter because the underlying
            | deductions are stored in the payroll snapshot.
            |
            */
            $deductionType = $request->input('deduction_type');

            if (
                $deductionType
                && isset($deductionTypes[$deductionType])
                && $report
            ) {
                $rows = collect($report['rows'] ?? [])
                    ->filter(function (array $row) use ($deductionType) {
                        return (float) ($row[$deductionType] ?? 0) > 0;
                    })
                    ->values();

                $report['rows'] = $rows;

                /*
                 * Recalculate report totals after applying the deduction
                 * category filter.
                 */
                $report['totals'] = $this->recalculateTotals($rows);

                $report['filters']['deduction_type'] = $deductionType;
            }
        }

        return view('reports.deductions.index', [
            'periods' => $periods,
            'departments' => $departments,
            'employees' => $employees,
            'positions' => $positions,
            'deductionTypes' => $deductionTypes,
            'report' => $report,
        ]);
    }

    /**
     * Print the Deduction Report.
     */
    public function print(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Filters
        |--------------------------------------------------------------------------
        */
        $validated = $request->validate([
            'payroll_period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],

            'department_id' => [
                'nullable',
                'integer',
                'exists:departments,id',
            ],

            'employee_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],

            'position_id' => [
                'nullable',
                'integer',
                'exists:positions,id',
            ],

            'employment_status' => [
                'nullable',
                'string',
                'max:50',
            ],

            'deduction_type' => [
                'nullable',
                'string',
                'in:paye,nssf,shif,housing_levy,helb,pension,other_deductions',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Generate Report
        |--------------------------------------------------------------------------
        */
        $report = $this->reportService->generate(
            collect($validated)
                ->except('deduction_type')
                ->toArray()
        );

        /*
        |--------------------------------------------------------------------------
        | Apply Deduction Type Filter
        |--------------------------------------------------------------------------
        */
        $deductionType = $validated['deduction_type'] ?? null;

        if (
            $deductionType
            && $report
        ) {
            $rows = collect($report['rows'] ?? [])
                ->filter(function (array $row) use ($deductionType) {
                    return (float) ($row[$deductionType] ?? 0) > 0;
                })
                ->values();

            $report['rows'] = $rows;

            $report['totals'] = $this->recalculateTotals($rows);

            $report['filters']['deduction_type'] = $deductionType;
        }

        return view('reports.deductions.print', [
            'report' => $report,
        ]);
    }

    /**
     * Recalculate totals after a report-level deduction type filter.
     */
    protected function recalculateTotals($rows): array
    {
        $rows = collect($rows);

        $employeeCount = $rows
            ->filter(function (array $row) {
                return !empty($row['employee_id'])
                    || !empty($row['employee_number'])
                    || !empty($row['employee_name']);
            })
            ->count();

        $paye = $rows->sum('paye');
        $nssf = $rows->sum('nssf');
        $shif = $rows->sum('shif');
        $housingLevy = $rows->sum('housing_levy');
        $helb = $rows->sum('helb');
        $pension = $rows->sum('pension');
        $otherDeductions = $rows->sum('other_deductions');
        $totalDeductions = $rows->sum('total_deductions');
        $netSalary = $rows->sum('net_salary');

        return [
            'employee_count' => $employeeCount,

            'paye' => round($paye, 2),

            'nssf' => round($nssf, 2),

            'shif' => round($shif, 2),

            'housing_levy' => round($housingLevy, 2),

            'helb' => round($helb, 2),

            'pension' => round($pension, 2),

            'other_deductions' => round($otherDeductions, 2),

            'total_deductions' => round($totalDeductions, 2),

            'net_salary' => round($netSalary, 2),

            'average_deductions' => $employeeCount > 0
                ? round($totalDeductions / $employeeCount, 2)
                : 0.0,

            'average_net_salary' => $employeeCount > 0
                ? round($netSalary / $employeeCount, 2)
                : 0.0,
        ];
    }
}
