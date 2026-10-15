<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\Position;
use App\Services\Reports\PayrollHistoryReportService;
use Illuminate\Http\Request;

class PayrollHistoryReportController extends Controller
{
    public function __construct(
        protected PayrollHistoryReportService $reportService
    ) {
    }

    /**
     * Display the payroll / statutory history report.
     */
    public function index(Request $request)
    {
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

        $report = null;

        if ($request->filled('payroll_period_id')) {
            $report = $this->reportService->generate(
                $request->only([
                    'payroll_period_id',
                    'department_id',
                    'position_id',
                    'employee_id',
                    'status',
                    'statutory_type',
                ])
            );
        }

        return view('reports.payroll-history.index', [
            'periods' => $periods,
            'departments' => $departments,
            'positions' => $positions,
            'employees' => $employees,
            'report' => $report,
        ]);
    }

    /**
     * Print the payroll / statutory history report.
     */
    public function print(Request $request)
    {
        $request->validate([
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

            'position_id' => [
                'nullable',
                'integer',
                'exists:positions,id',
            ],

            'employee_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],

            'status' => [
                'nullable',
                'string',
                'max:50',
            ],

            'statutory_type' => [
                'nullable',
                'string',
                'max:50',
            ],
        ]);

        $report = $this->reportService->generate(
            $request->only([
                'payroll_period_id',
                'department_id',
                'position_id',
                'employee_id',
                'status',
                'statutory_type',
            ])
        );

        return view('reports.payroll-history.print', [
            'report' => $report,
        ]);
    }

    /**
     * Export the report.
     *
     * This method is intentionally kept separate from the report
     * generation logic so CSV/Excel/PDF export can be added without
     * changing the reporting service.
     */
    public function export(Request $request)
    {
        $request->validate([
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

            'position_id' => [
                'nullable',
                'integer',
                'exists:positions,id',
            ],

            'employee_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],

            'status' => [
                'nullable',
                'string',
                'max:50',
            ],

            'statutory_type' => [
                'nullable',
                'string',
                'max:50',
            ],
        ]);

        $report = $this->reportService->generate(
            $request->only([
                'payroll_period_id',
                'department_id',
                'position_id',
                'employee_id',
                'status',
                'statutory_type',
            ])
        );

        /*
        |--------------------------------------------------------------------------
        | Export Placeholder
        |--------------------------------------------------------------------------
        |
        | We will connect this to the final Excel/CSV export implementation
        | after the report screen and print view are completed.
        |
        */

        return view('reports.payroll-history.export', [
            'report' => $report,
        ]);
    }
}