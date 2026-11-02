<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Employee;
use App\Services\Reports\P9AReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class P9AReportController extends Controller
{
    public function __construct(
        protected P9AReportService $reportService
    ) {
    }

    /**
     * Display the P9A selection page and annual report.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user, 401);

        $isSuperAdmin = $user->isSuperAdmin();

        $companyId = $isSuperAdmin
            ? (int) ($request->input('company_id') ?: $user->company_id)
            : (int) $user->company_id;

        abort_if(
            $companyId < 1,
            403,
            'Your account is not assigned to a company.'
        );

        $company = Company::query()->findOrFail($companyId);

        if (! $isSuperAdmin) {
            abort_unless(
                (int) $company->id === (int) $user->company_id,
                403
            );
        }

        $request->validate([
            'year' => [
                'nullable',
                'integer',
                'min:2000',
                'max:' . (now()->year + 1),
            ],
            'employee_id' => [
                'nullable',
                'integer',
                Rule::exists('employees', 'id')
                    ->where('company_id', $company->id),
            ],
        ]);

        $employees = Employee::query()
            ->where('company_id', $company->id)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get([
                'id',
                'employee_number',
                'first_name',
                'middle_name',
                'last_name',
                'kra_pin',
            ]);

        $companies = $isSuperAdmin
            ? Company::query()
                ->orderBy('name')
                ->get(['id', 'name', 'trading_name'])
            : collect();

        $year = (int) $request->input('year', now()->year);
        $employeeId = $request->input('employee_id');

        $report = null;

        if ($request->filled('employee_id')) {
            $report = $this->reportService->generate(
                (int) $employeeId,
                $year,
                (int) $company->id
            );
        }

        return view('reports.p9a.index', [
            'company' => $company,
            'companies' => $companies,
            'employees' => $employees,
            'year' => $year,
            'employeeId' => $employeeId,
            'report' => $report,
            'isSuperAdmin' => $isSuperAdmin,
        ]);
    }

    /**
     * Download the selected employee's P9A as a PDF.
     */
    public function print(Request $request)
    {
        $user = $request->user();

        abort_unless($user, 401);

        $isSuperAdmin = $user->isSuperAdmin();

        $companyId = $isSuperAdmin
            ? (int) $request->input('company_id', $user->company_id)
            : (int) $user->company_id;

        abort_if(
            $companyId < 1,
            403,
            'Your account is not assigned to a company.'
        );

        $company = Company::query()->findOrFail($companyId);

        if (! $isSuperAdmin) {
            abort_unless(
                (int) $company->id === (int) $user->company_id,
                403
            );
        }

        $validated = $request->validate([
            'year' => [
                'required',
                'integer',
                'min:2000',
                'max:' . (now()->year + 1),
            ],
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')
                    ->where('company_id', $company->id),
            ],
        ]);

        $year = (int) $validated['year'];
        $employeeId = (int) $validated['employee_id'];

        // Generate the report only for the selected employee
        // within the authorized company.
        $report = $this->reportService->generate(
            $employeeId,
            $year,
            (int) $company->id
        );

        $pdf = app('dompdf.wrapper');

        $pdf->loadView('reports.p9a.print', [
            'company' => $company,
            'report' => $report,
            'year' => $year,
            'employeeId' => $employeeId,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            'P9A-' . $year . '-Employee-' . $employeeId . '.pdf'
        );
    }
}