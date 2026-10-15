<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Position;
use App\Services\Reports\PayrollRegisterReportService;
use Illuminate\Http\Request;

class PayrollRegisterReportController extends Controller
{
    /**
     * Payroll Register report service.
     */
    public function __construct(
        protected PayrollRegisterReportService $reportService
    ) {
    }

    /**
     * Display the Payroll Register report page.
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Filter Data
        |--------------------------------------------------------------------------
        */

        $periods = PayrollPeriod::query()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        $departments = Department::query()
            ->orderBy('name')
            ->get();

        $positions = Position::query()
            ->orderBy('title')
            ->get();

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Generate Report
        |--------------------------------------------------------------------------
        |
        | Only generate the report when a payroll period has been selected.
        |
        */

        $report = null;

        if ($request->filled('payroll_period_id')) {
            $report = $this->reportService->generate(
                $request->only([
                    'payroll_period_id',
                    'department_id',
                    'position_id',
                    'employee_id',
                    'status',
                ])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Payroll Register View
        |--------------------------------------------------------------------------
        */

        return view('reports.payroll-register.index', [
            'periods' => $periods,
            'departments' => $departments,
            'positions' => $positions,
            'employees' => $employees,
            'report' => $report,
        ]);
    }

    /**
     * Generate the dedicated printable Payroll Register.
     */
    public function print(Request $request)
    {
        $request->validate([
            'payroll_period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],
        ]);

        $report = $this->reportService->generate(
            $request->only([
                'payroll_period_id',
                'department_id',
                'position_id',
                'employee_id',
                'status',
            ])
        );

        return view('reports.payroll-register.print', [
            'report' => $report,
        ]);
    }
}