<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeePensionEnrollmentRequest;
use App\Models\Employee;
use App\Models\EmployeePensionEnrollment;
use App\Models\PensionScheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeePensionEnrollmentController extends Controller
{
    /**
     * Display employee pension enrollments.
     */
    public function index(Request $request)
    {
        $query = EmployeePensionEnrollment::query()
            ->with([
                'employee',
                'pensionScheme',
            ]);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('membership_number', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('pensionScheme', function ($schemeQuery) use ($search) {
                        $schemeQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('scheme_id')) {
            $query->where('pension_scheme_id', $request->input('scheme_id'));
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            }

            if ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $enrollments = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $schemes = PensionScheme::query()
            ->orderBy('name')
            ->get();

        return view('employee-pension-enrollments.index', [
            'enrollments' => $enrollments,
            'schemes' => $schemes,
        ]);
    }

    /**
     * Show the form for creating an employee pension enrollment.
     */
    public function create()
{
$employees = Employee::query()
->orderBy('first_name')
->orderBy('last_name')
->get();

$schemes = PensionScheme::query()
    ->where('is_active', true)
    ->orderBy('name')
    ->get();

return view('employee-pension-enrollments.create', [
    'employees' => $employees,
    'schemes' => $schemes,
]);

}


    /**
     * Store a new employee pension enrollment.
     */
    public function store(
        StoreEmployeePensionEnrollmentRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Only one active enrollment for the same employee
         * and scheme should exist.
         */
        $existingActiveEnrollment = EmployeePensionEnrollment::query()
            ->where('employee_id', $data['employee_id'])
            ->where('pension_scheme_id', $data['pension_scheme_id'])
            ->where('is_active', true)
            ->exists();

        if ($existingActiveEnrollment) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'This employee already has an active enrollment in the selected pension scheme.'
                );
        }

        /*
         * If a percentage contribution type is selected,
         * clear the fixed amount.
         */
        if (
            ($data['employee_contribution_type'] ?? null)
            === 'percentage'
        ) {
            $data['employee_fixed_amount'] = null;
        }

        if (
            ($data['employee_contribution_type'] ?? null)
            === 'fixed_amount'
        ) {
            $data['employee_contribution_rate'] = null;
        }

        if (
            ($data['employer_contribution_type'] ?? null)
            === 'percentage'
        ) {
            $data['employer_fixed_amount'] = null;
        }

        if (
            ($data['employer_contribution_type'] ?? null)
            === 'fixed_amount'
        ) {
            $data['employer_contribution_rate'] = null;
        }

        EmployeePensionEnrollment::create($data);

        return redirect()
            ->route('employee-pension-enrollments.index')
            ->with(
                'success',
                'Employee pension enrollment created successfully.'
            );
    }

    /**
     * Display the specified enrollment.
     */
    public function show(
        EmployeePensionEnrollment $employeePensionEnrollment
    ): View {
        $employeePensionEnrollment->load([
            'employee',
            'pensionScheme',
            'contributions.payrollPeriod',
            'contributions.payrollRun',
        ]);

        $statistics = [
            'contributions' => $employeePensionEnrollment
                ->contributions()
                ->count(),

            'employee_total' => (float) $employeePensionEnrollment
                ->contributions()
                ->sum('employee_contribution'),

            'employer_total' => (float) $employeePensionEnrollment
                ->contributions()
                ->sum('employer_contribution'),

            'overall_total' => (float) $employeePensionEnrollment
                ->contributions()
                ->sum('total_contribution'),
        ];

        return view(
            'employee-pension-enrollments.show',
            compact(
                'employeePensionEnrollment',
                'statistics'
            )
        );
    }

    /**
     * Show the form for editing an enrollment.
     */
    public function edit(
        EmployeePensionEnrollment $employeePensionEnrollment
    ): View {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $pensionSchemes = PensionScheme::query()
            ->orderBy('name')
            ->get();

        return view(
            'employee-pension-enrollments.edit',
            compact(
                'employeePensionEnrollment',
                'employees',
                'pensionSchemes'
            )
        );
    }

    /**
     * Update an employee pension enrollment.
     */
    public function update(
        StoreEmployeePensionEnrollmentRequest $request,
        EmployeePensionEnrollment $employeePensionEnrollment
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Prevent duplicate active enrollments.
         */
        $duplicate = EmployeePensionEnrollment::query()
            ->where('employee_id', $data['employee_id'])
            ->where('pension_scheme_id', $data['pension_scheme_id'])
            ->where('is_active', true)
            ->where(
                'id',
                '!=',
                $employeePensionEnrollment->id
            )
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'This employee already has another active enrollment in the selected pension scheme.'
                );
        }

        if (
            ($data['employee_contribution_type'] ?? null)
            === 'percentage'
        ) {
            $data['employee_fixed_amount'] = null;
        }

        if (
            ($data['employee_contribution_type'] ?? null)
            === 'fixed_amount'
        ) {
            $data['employee_contribution_rate'] = null;
        }

        if (
            ($data['employer_contribution_type'] ?? null)
            === 'percentage'
        ) {
            $data['employer_fixed_amount'] = null;
        }

        if (
            ($data['employer_contribution_type'] ?? null)
            === 'fixed_amount'
        ) {
            $data['employer_contribution_rate'] = null;
        }

        $employeePensionEnrollment->update($data);

        return redirect()
            ->route(
                'employee-pension-enrollments.index'
            )
            ->with(
                'success',
                'Employee pension enrollment updated successfully.'
            );
    }

    /**
     * Deactivate an employee pension enrollment.
     */
    public function destroy(
        EmployeePensionEnrollment $employeePensionEnrollment
    ): RedirectResponse {
        /*
         * We preserve the enrollment because it may have
         * historical contribution records.
         */
        $employeePensionEnrollment->update([
            'is_active' => false,
            'exit_date' => $employeePensionEnrollment->exit_date
                ?? now()->toDateString(),
        ]);

        return redirect()
            ->route(
                'employee-pension-enrollments.index'
            )
            ->with(
                'success',
                'Employee pension enrollment deactivated successfully.'
            );
    }

    /**
     * Reactivate an employee pension enrollment.
     */
    public function activate(
        EmployeePensionEnrollment $employeePensionEnrollment
    ): RedirectResponse {
        $duplicate = EmployeePensionEnrollment::query()
            ->where('employee_id', $employeePensionEnrollment->employee_id)
            ->where(
                'pension_scheme_id',
                $employeePensionEnrollment->pension_scheme_id
            )
            ->where('is_active', true)
            ->where(
                'id',
                '!=',
                $employeePensionEnrollment->id
            )
            ->exists();

        if ($duplicate) {
            return back()->with(
                'error',
                'The employee already has another active enrollment in this pension scheme.'
            );
        }

        $employeePensionEnrollment->update([
            'is_active' => true,
            'exit_date' => null,
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Employee pension enrollment activated successfully.'
            );
    }
}