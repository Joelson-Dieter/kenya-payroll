<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Position;
use App\Services\Reports\SalaryReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SalaryReportController extends Controller
{
    public function __construct(
        protected SalaryReportService $reportService
    ) {
    }

    /**
     * Display the Salary Report.
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Payroll Periods
        |--------------------------------------------------------------------------
        */
        $periods = PayrollPeriod::query()
            ->when(
                Schema::hasColumn('payroll_periods', 'start_date'),
                function ($query) {
                    $query
                        ->orderByDesc('start_date')
                        ->orderByDesc('id');
                },
                function ($query) {
                    $query->orderByDesc('id');
                }
            )
            ->get();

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

        /*
         * Prefer first_name / last_name when available.
         */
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
        | Determine the available descriptive field before ordering.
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
        }

        return view('reports.salary.index', [
            'periods' => $periods,
            'departments' => $departments,
            'employees' => $employees,
            'positions' => $positions,
            'report' => $report,
        ]);
    }

    /**
     * Print the Salary Report.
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
        ]);

        /*
        |--------------------------------------------------------------------------
        | Generate Printable Report
        |--------------------------------------------------------------------------
        */
        $report = $this->reportService->generate(
            $validated
        );

        return view('reports.salary.print', [
            'report' => $report,
        ]);
    }
}