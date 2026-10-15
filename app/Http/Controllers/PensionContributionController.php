<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeePensionEnrollment;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PensionContribution;
use App\Models\PensionScheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PensionContributionController extends Controller
{
    /**
     * Display a listing of pension contributions.
     */
    public function index(Request $request): View
    {
        $query = PensionContribution::query()
            ->with([
                'employee',
                'pensionScheme',
                'employeePensionEnrollment',
                'payrollPeriod',
                'payrollRun',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {

                $q->where('status', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('pensionScheme', function ($schemeQuery) use ($search) {
                        $schemeQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('employeePensionEnrollment', function ($enrollmentQuery) use ($search) {
                        $enrollmentQuery->where(
                            'membership_number',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Contribution Date Filters
        |--------------------------------------------------------------------------
        */

        if ($request->filled('date_from')) {
            $query->whereDate(
                'contribution_date',
                '>=',
                $request->input('date_from')
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'contribution_date',
                '<=',
                $request->input('date_to')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Payroll Period Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('payroll_period_id')) {
            $query->where(
                'payroll_period_id',
                $request->input('payroll_period_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pension Scheme Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('pension_scheme_id')) {
            $query->where(
                'pension_scheme_id',
                $request->input('pension_scheme_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $contributions = $query
            ->latest('contribution_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Filter Data
        |--------------------------------------------------------------------------
        */

        $schemes = PensionScheme::query()
            ->orderBy('name')
            ->get();

        $payrollPeriods = PayrollPeriod::query()
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Summary Statistics
        |--------------------------------------------------------------------------
        */

        $summaryQuery = PensionContribution::query();

        if ($request->filled('status')) {
            $summaryQuery->where(
                'status',
                $request->input('status')
            );
        }

        if ($request->filled('date_from')) {
            $summaryQuery->whereDate(
                'contribution_date',
                '>=',
                $request->input('date_from')
            );
        }

        if ($request->filled('date_to')) {
            $summaryQuery->whereDate(
                'contribution_date',
                '<=',
                $request->input('date_to')
            );
        }

        if ($request->filled('payroll_period_id')) {
            $summaryQuery->where(
                'payroll_period_id',
                $request->input('payroll_period_id')
            );
        }

        if ($request->filled('pension_scheme_id')) {
            $summaryQuery->where(
                'pension_scheme_id',
                $request->input('pension_scheme_id')
            );
        }

        $summary = [
            'count' => (clone $summaryQuery)->count(),

            'employee_total' => (clone $summaryQuery)
                ->sum('employee_contribution'),

            'employer_total' => (clone $summaryQuery)
                ->sum('employer_contribution'),

            'total' => (clone $summaryQuery)
                ->sum('total_contribution'),
        ];

        return view(
            'pension-contributions.index',
            compact(
                'contributions',
                'schemes',
                'payrollPeriods',
                'summary'
            )
        );
    }


    /**
     * Show the form for creating a new pension contribution.
     */
    public function create(): View
    {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $schemes = PensionScheme::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $enrollments = EmployeePensionEnrollment::query()
            ->with([
                'employee',
                'pensionScheme',
            ])
            ->where('is_active', true)
            ->orderBy('id', 'desc')
            ->get();

        $payrollPeriods = PayrollPeriod::query()
            ->latest()
            ->get();

        $payrollRuns = PayrollRun::query()
            ->latest()
            ->get();

        return view(
            'pension-contributions.create',
            compact(
                'employees',
                'schemes',
                'enrollments',
                'payrollPeriods',
                'payrollRuns'
            )
        );
    }


    /**
     * Store a newly created pension contribution.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'pension_scheme_id' => [
                'required',
                'integer',
                'exists:pension_schemes,id',
            ],

            'employee_pension_enrollment_id' => [
                'nullable',
                'integer',
                'exists:employee_pension_enrollments,id',
            ],

            'payroll_period_id' => [
                'nullable',
                'integer',
                'exists:payroll_periods,id',
            ],

            'payroll_run_id' => [
                'nullable',
                'integer',
                'exists:payroll_runs,id',
            ],

            'pensionable_earnings' => [
                'required',
                'numeric',
                'min:0',
            ],

            'employee_contribution_type' => [
                'required',
                'in:percentage,fixed',
            ],

            'employee_contribution_rate' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employee_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employer_contribution_type' => [
                'required',
                'in:percentage,fixed',
            ],

            'employer_contribution_rate' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employer_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employee_contribution' => [
                'required',
                'numeric',
                'min:0',
            ],

            'employer_contribution' => [
                'required',
                'numeric',
                'min:0',
            ],

            'total_contribution' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'tax_deductible_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'non_deductible_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'status' => [
                'required',
                'in:calculated,posted,remitted,reversed',
            ],

            'contribution_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Normalize Contribution Configuration
        |--------------------------------------------------------------------------
        */

        if ($validated['employee_contribution_type'] === 'percentage') {
            $validated['employee_fixed_amount'] = 0;
        } else {
            $validated['employee_contribution_rate'] = 0;
        }

        if ($validated['employer_contribution_type'] === 'percentage') {
            $validated['employer_fixed_amount'] = 0;
        } else {
            $validated['employer_contribution_rate'] = 0;
        }

        /*
        |--------------------------------------------------------------------------
        | Calculate Total
        |--------------------------------------------------------------------------
        */

        $employeeContribution = round(
            (float) $validated['employee_contribution'],
            2
        );

        $employerContribution = round(
            (float) $validated['employer_contribution'],
            2
        );

        $validated['employee_contribution'] =
            $employeeContribution;

        $validated['employer_contribution'] =
            $employerContribution;

        $validated['total_contribution'] = round(
            $employeeContribution + $employerContribution,
            2
        );

        /*
        |--------------------------------------------------------------------------
        | Default Tax Amounts
        |--------------------------------------------------------------------------
        */

        $validated['tax_deductible_amount'] =
            round(
                (float) ($validated['tax_deductible_amount'] ?? 0),
                2
            );

        $validated['non_deductible_amount'] =
            round(
                (float) ($validated['non_deductible_amount'] ?? 0),
                2
            );

        /*
        |--------------------------------------------------------------------------
        | Create Contribution
        |--------------------------------------------------------------------------
        */

        $contribution = PensionContribution::create(
            $validated
        );

        return redirect()
            ->route(
                'pension-contributions.show',
                $contribution
            )
            ->with(
                'success',
                'Pension contribution recorded successfully.'
            );
    }


    /**
     * Display the specified pension contribution.
     */
    public function show(
        PensionContribution $pensionContribution
    ): View {
        $pensionContribution->load([
            'employee',
            'pensionScheme',
            'employeePensionEnrollment',
            'payrollPeriod',
            'payrollRun',
        ]);

        return view(
            'pension-contributions.show',
            compact('pensionContribution')
        );
    }


    /**
     * Show the form for editing the specified contribution.
     */
    public function edit(
        PensionContribution $pensionContribution
    ): View {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $schemes = PensionScheme::query()
            ->orderBy('name')
            ->get();

        $enrollments = EmployeePensionEnrollment::query()
            ->with([
                'employee',
                'pensionScheme',
            ])
            ->orderBy('id', 'desc')
            ->get();

        $payrollPeriods = PayrollPeriod::query()
            ->latest()
            ->get();

        $payrollRuns = PayrollRun::query()
            ->latest()
            ->get();

        $pensionContribution->load([
            'employee',
            'pensionScheme',
            'employeePensionEnrollment',
            'payrollPeriod',
            'payrollRun',
        ]);

        return view(
            'pension-contributions.edit',
            compact(
                'pensionContribution',
                'employees',
                'schemes',
                'enrollments',
                'payrollPeriods',
                'payrollRuns'
            )
        );
    }


    /**
     * Update the specified pension contribution.
     */
    public function update(
        Request $request,
        PensionContribution $pensionContribution
    ): RedirectResponse {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'pension_scheme_id' => [
                'required',
                'integer',
                'exists:pension_schemes,id',
            ],

            'employee_pension_enrollment_id' => [
                'nullable',
                'integer',
                'exists:employee_pension_enrollments,id',
            ],

            'payroll_period_id' => [
                'nullable',
                'integer',
                'exists:payroll_periods,id',
            ],

            'payroll_run_id' => [
                'nullable',
                'integer',
                'exists:payroll_runs,id',
            ],

            'pensionable_earnings' => [
                'required',
                'numeric',
                'min:0',
            ],

            'employee_contribution_type' => [
                'required',
                'in:percentage,fixed',
            ],

            'employee_contribution_rate' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employee_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employer_contribution_type' => [
                'required',
                'in:percentage,fixed',
            ],

            'employer_contribution_rate' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employer_fixed_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'employee_contribution' => [
                'required',
                'numeric',
                'min:0',
            ],

            'employer_contribution' => [
                'required',
                'numeric',
                'min:0',
            ],

            'total_contribution' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'tax_deductible_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'non_deductible_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'status' => [
                'required',
                'in:calculated,posted,remitted,reversed',
            ],

            'contribution_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Editing Posted/Remitted Contributions
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $pensionContribution->status,
                ['posted', 'remitted', 'reversed'],
                true
            )
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Posted, remitted or reversed pension contributions cannot be edited.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Normalize Contribution Configuration
        |--------------------------------------------------------------------------
        */

        if ($validated['employee_contribution_type'] === 'percentage') {
            $validated['employee_fixed_amount'] = 0;
        } else {
            $validated['employee_contribution_rate'] = 0;
        }

        if ($validated['employer_contribution_type'] === 'percentage') {
            $validated['employer_fixed_amount'] = 0;
        } else {
            $validated['employer_contribution_rate'] = 0;
        }

        /*
        |--------------------------------------------------------------------------
        | Recalculate Total
        |--------------------------------------------------------------------------
        */

        $employeeContribution = round(
            (float) $validated['employee_contribution'],
            2
        );

        $employerContribution = round(
            (float) $validated['employer_contribution'],
            2
        );

        $validated['employee_contribution'] =
            $employeeContribution;

        $validated['employer_contribution'] =
            $employerContribution;

        $validated['total_contribution'] = round(
            $employeeContribution + $employerContribution,
            2
        );

        $validated['tax_deductible_amount'] =
            round(
                (float) ($validated['tax_deductible_amount'] ?? 0),
                2
            );

        $validated['non_deductible_amount'] =
            round(
                (float) ($validated['non_deductible_amount'] ?? 0),
                2
            );

        $pensionContribution->update(
            $validated
        );

        return redirect()
            ->route(
                'pension-contributions.show',
                $pensionContribution
            )
            ->with(
                'success',
                'Pension contribution updated successfully.'
            );
    }


    /**
     * Remove the specified contribution.
     */
    public function destroy(
        PensionContribution $pensionContribution
    ): RedirectResponse {
        if (
            in_array(
                $pensionContribution->status,
                ['posted', 'remitted'],
                true
            )
        ) {
            return back()->with(
                'error',
                'Posted or remitted pension contributions cannot be deleted.'
            );
        }

        if ($pensionContribution->status === 'reversed') {
            return back()->with(
                'error',
                'A reversed pension contribution cannot be deleted.'
            );
        }

        $pensionContribution->delete();

        return redirect()
            ->route('pension-contributions.index')
            ->with(
                'success',
                'Pension contribution deleted successfully.'
            );
    }
}