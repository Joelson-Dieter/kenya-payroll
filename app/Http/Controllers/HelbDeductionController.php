<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHelbDeductionRequest;
use App\Http\Requests\UpdateHelbDeductionRequest;
use App\Models\Employee;
use App\Models\HelbDeduction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HelbDeductionController extends Controller
{
    /**
     * Display all HELB deduction records.
     */
    public function index(Request $request): View
    {
        $query = HelbDeduction::query()
            ->with('employee');

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($query) use ($search) {
                $query
                    ->where('helb_account_number', 'like', "%{$search}%")
                    ->orWhere('loan_reference', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery
                            ->where('employee_number', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filters
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->input('status')
            );
        }

        if (
            $request->has('is_recurring')
            && $request->input('is_recurring') !== ''
        ) {
            $query->where(
                'is_recurring',
                $request->boolean('is_recurring')
            );
        }

        if ($request->filled('employee_id')) {
            $query->where(
                'employee_id',
                (int) $request->input('employee_id')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Records
        |--------------------------------------------------------------------------
        */

        $helbDeductions = $query
            ->latest('start_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Summary
        |--------------------------------------------------------------------------
        */

        $totalRecords = HelbDeduction::query()
            ->count();

        $activeRecords = HelbDeduction::query()
            ->where('status', 'active')
            ->count();

        $totalMonthlyDeduction = HelbDeduction::query()
            ->where('status', 'active')
            ->where('is_recurring', true)
            ->sum('deduction_amount');

        $totalOutstandingBalance = HelbDeduction::query()
            ->where('status', 'active')
            ->sum('outstanding_balance');

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('helb-deductions.index', [
            'helbDeductions' => $helbDeductions,
            'employees' => $employees,
            'totalRecords' => $totalRecords,
            'activeRecords' => $activeRecords,
            'totalMonthlyDeduction' => $totalMonthlyDeduction,
            'totalOutstandingBalance' => $totalOutstandingBalance,
        ]);
    }

    /**
     * Display employee HELB assignments.
     */
    public function assignment(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | Employee Query
        |--------------------------------------------------------------------------
        */

        $employeesQuery = Employee::query()
            ->with([
                'helbDeductions' => function ($query) {
                    $query
                        ->latest('start_date')
                        ->latest('id');
                },
            ]);

        /*
        |--------------------------------------------------------------------------
        | Employee Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $employeesQuery->where(function ($query) use ($search) {
                $query
                    ->where('employee_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        $employees = $employeesQuery
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Selected Employee
        |--------------------------------------------------------------------------
        */

        $selectedEmployee = null;

        if ($request->filled('employee_id')) {
            $employeeId = (int) $request->input('employee_id');

            $selectedEmployee = Employee::query()
                ->with([
                    'helbDeductions' => function ($query) {
                        $query
                            ->latest('start_date')
                            ->latest('id');
                    },
                ])
                ->find($employeeId);
        }

        /*
        |--------------------------------------------------------------------------
        | HELB Deduction Records Available for Assignment
        |--------------------------------------------------------------------------
        */

        $helbDeductions = HelbDeduction::query()
            ->with('employee')
            ->latest('start_date')
            ->latest('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Assignment Summary
        |--------------------------------------------------------------------------
        */

        $totalEmployees = Employee::query()
            ->count();

        $employeesWithHelb = Employee::query()
            ->whereHas('helbDeductions', function ($query) {
                $query->where('status', 'active');
            })
            ->count();

        $activeHelbDeductions = HelbDeduction::query()
            ->where('status', 'active')
            ->count();

        $unassignedHelbDeductions = HelbDeduction::query()
            ->whereNull('employee_id')
            ->count();

        return view('helb-deductions.assignment', [
            'employees' => $employees,
            'selectedEmployee' => $selectedEmployee,
            'helbDeductions' => $helbDeductions,
            'totalEmployees' => $totalEmployees,
            'employeesWithHelb' => $employeesWithHelb,
            'activeHelbDeductions' => $activeHelbDeductions,
            'unassignedHelbDeductions' => $unassignedHelbDeductions,
        ]);
    }

    /**
     * Show the HELB deduction creation form.
     */
    public function create(): View
    {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('helb-deductions.create', [
            'employees' => $employees,
        ]);
    }

    /**
     * Store a new HELB deduction.
     */
    public function store(
        StoreHelbDeductionRequest $request
    ): RedirectResponse {
        $helbDeduction = HelbDeduction::create(
            $request->validated()
        );

        return redirect()
            ->route(
                'helb-deductions.show',
                $helbDeduction
            )
            ->with(
                'success',
                'HELB deduction record created successfully.'
            );
    }

    /**
     * Display a HELB deduction.
     */
    public function show(
        HelbDeduction $helbDeduction
    ): View {
        $helbDeduction->load('employee');

        return view('helb-deductions.show', [
            'helbDeduction' => $helbDeduction,
        ]);
    }

    /**
     * Show the HELB deduction edit form.
     */
    public function edit(
        HelbDeduction $helbDeduction
    ): View {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('helb-deductions.edit', [
            'helbDeduction' => $helbDeduction,
            'employees' => $employees,
        ]);
    }

    /**
     * Update a HELB deduction.
     */
    public function update(
        UpdateHelbDeductionRequest $request,
        HelbDeduction $helbDeduction
    ): RedirectResponse {
        $helbDeduction->update(
            $request->validated()
        );

        return redirect()
            ->route(
                'helb-deductions.show',
                $helbDeduction
            )
            ->with(
                'success',
                'HELB deduction record updated successfully.'
            );
    }

    /**
     * Delete a HELB deduction.
     */
    public function destroy(
        HelbDeduction $helbDeduction
    ): RedirectResponse {
        $helbDeduction->delete();

        return redirect()
            ->route('helb-deductions.index')
            ->with(
                'success',
                'HELB deduction record deleted successfully.'
            );
    }

    /**
     * Assign a HELB deduction to an employee.
     */
    public function assign(
        Request $request
    ): RedirectResponse {
        $validated = $request->validate([
            'helb_deduction_id' => [
                'required',
                'integer',
                'exists:helb_deductions,id',
            ],

            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $helbDeduction = HelbDeduction::query()
                ->lockForUpdate()
                ->findOrFail(
                    $validated['helb_deduction_id']
                );

            $employee = Employee::query()
                ->findOrFail(
                    $validated['employee_id']
                );

            $helbDeduction->update([
                'employee_id' => $employee->id,
            ]);
        });

        return redirect()
            ->route(
                'helb-deductions.assignment',
                [
                    'employee_id' => $validated['employee_id'],
                ]
            )
            ->with(
                'success',
                'HELB deduction assigned to the employee successfully.'
            );
    }

    /**
     * Deactivate a HELB deduction assignment.
     */
    public function unassign(
        HelbDeduction $helbDeduction
    ): RedirectResponse {
        $helbDeduction->update([
            'status' => 'inactive',
        ]);

        return back()->with(
            'success',
            'HELB deduction assignment has been deactivated.'
        );
    }

    /**
     * Activate a HELB deduction.
     */
    public function activate(
        HelbDeduction $helbDeduction
    ): RedirectResponse {
        $helbDeduction->update([
            'status' => 'active',
        ]);

        return back()->with(
            'success',
            'HELB deduction activated successfully.'
        );
    }

    /**
     * Deactivate a HELB deduction.
     */
    public function deactivate(
        HelbDeduction $helbDeduction
    ): RedirectResponse {
        $helbDeduction->update([
            'status' => 'inactive',
        ]);

        return back()->with(
            'success',
            'HELB deduction deactivated successfully.'
        );
    }

    /**
     * Mark a HELB deduction as completed.
     */
    public function complete(
        HelbDeduction $helbDeduction
    ): RedirectResponse {
        $helbDeduction->update([
            'status' => 'completed',
            'outstanding_balance' => 0,
        ]);

        return back()->with(
            'success',
            'HELB deduction marked as completed.'
        );
    }
}