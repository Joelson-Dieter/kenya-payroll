<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Position;
use App\Services\Reports\EmployerCostReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EmployerCostReportController extends Controller
{
    /**
     * Display the Employer Cost Report.
     */
    public function index(
        Request $request,
        EmployerCostReportService $reportService
    ) {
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
        } elseif (Schema::hasColumn('payroll_periods', 'period_start')) {
            $periodQuery
                ->orderByDesc('period_start')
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
        } elseif (Schema::hasColumn('departments', 'department_name')) {
            $departmentQuery->orderBy('department_name');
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
        } elseif (Schema::hasColumn('employees', 'staff_number')) {
            $employeeQuery->orderBy('staff_number');
        } else {
            $employeeQuery->orderBy('id');
        }

        $employees = $employeeQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Positions
        |--------------------------------------------------------------------------
        |
        | Do not assume a `name` column exists. The Position module currently
        | uses a different naming convention.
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
        | Report
        |--------------------------------------------------------------------------
        */
        $report = null;

        if ($request->filled('payroll_period_id')) {
            $report = $reportService->generate(
                $request->only([
                    'payroll_period_id',
                    'department_id',
                    'employee_id',
                    'position_id',
                    'employment_status',
                ])
            );
        }

        return view('reports.employer-cost.index', [
            'periods' => $periods,
            'departments' => $departments,
            'employees' => $employees,
            'positions' => $positions,
            'report' => $report,
        ]);
    }

    /**
     * Print the Employer Cost Report.
     */
    public function print(
        Request $request,
        EmployerCostReportService $reportService
    ) {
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

        $report = $reportService->generate($validated);

        /*
        |--------------------------------------------------------------------------
        | Filter Reference Data
        |--------------------------------------------------------------------------
        |
        | Passing these to the print view allows it to display readable
        | department, employee and position names when filters are active.
        |
        */
        $departmentQuery = Department::query();

        if (Schema::hasColumn('departments', 'name')) {
            $departmentQuery->orderBy('name');
        } elseif (Schema::hasColumn('departments', 'title')) {
            $departmentQuery->orderBy('title');
        } elseif (Schema::hasColumn('departments', 'department_name')) {
            $departmentQuery->orderBy('department_name');
        } else {
            $departmentQuery->orderBy('id');
        }

        $departments = $departmentQuery->get();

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

        return view('reports.employer-cost.print', [
            'report' => $report,
            'departments' => $departments,
            'employees' => $employees,
            'positions' => $positions,
        ]);
    }
}