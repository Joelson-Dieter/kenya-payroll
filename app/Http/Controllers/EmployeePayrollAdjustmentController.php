<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeePayrollAdjustmentRequest;
use App\Http\Requests\UpdateEmployeePayrollAdjustmentRequest;
use App\Models\Employee;
use App\Models\EmployeeAssignment;
use App\Models\EmployeePayrollAdjustment;
use App\Models\PayrollAdjustment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeePayrollAdjustmentController extends Controller
{
    /**
     * Display employee payroll adjustment assignments.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));
        $employeeId = $request->input('employee_id');
        $adjustmentId = $request->input('payroll_adjustment_id');
        $status = $request->input('status');
        $recurring = $request->input('recurring');
        $assignmentId = $request->input('employee_assignment_id');

        $assignments = EmployeePayrollAdjustment::query()
            ->with([
                'employee',
                'payrollAdjustment',
                'employeeAssignment.department',
                'employeeAssignment.position',
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query
                        ->whereHas('employee', function ($employeeQuery) use ($search): void {
                            $employeeQuery
                                ->where('first_name', 'like', "%{$search}%")
                                ->orWhere('middle_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('employee_number', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->orWhereHas('payrollAdjustment', function ($adjustmentQuery) use ($search): void {
                            $adjustmentQuery
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        })
                        ->orWhereHas('employeeAssignment', function ($assignmentQuery) use ($search): void {
                            $assignmentQuery
                                ->where('work_location', 'like', "%{$search}%")
                                ->orWhere('employment_type', 'like', "%{$search}%")
                                ->orWhere('reason', 'like', "%{$search}%");
                        });
                });
            })
            ->when(
                filled($employeeId),
                fn ($query) => $query->where('employee_id', $employeeId)
            )
            ->when(
                filled($adjustmentId),
                fn ($query) => $query->where('payroll_adjustment_id', $adjustmentId)
            )
            ->when(
                filled($assignmentId),
                fn ($query) => $query->where('employee_assignment_id', $assignmentId)
            )
            ->when(
                filled($status),
                fn ($query) => $query->where('status', $status)
            )
            ->when(
                $recurring !== null && $recurring !== '',
                fn ($query) => $query->where('recurring', (bool) $recurring)
            )
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $payrollAdjustments = PayrollAdjustment::query()
            ->active()
            ->ordered()
            ->get();

        $employeeAssignments = EmployeeAssignment::query()
            ->with([
                'employee',
                'department',
                'position',
            ])
            ->where('status', EmployeeAssignment::STATUS_ACTIVE)
            ->ordered()
            ->get();

        $stats = [
            'total' => EmployeePayrollAdjustment::query()->count(),

            'active' => EmployeePayrollAdjustment::query()
                ->where(
                    'status',
                    EmployeePayrollAdjustment::STATUS_ACTIVE
                )
                ->count(),

            'inactive' => EmployeePayrollAdjustment::query()
                ->where(
                    'status',
                    EmployeePayrollAdjustment::STATUS_INACTIVE
                )
                ->count(),

            'recurring' => EmployeePayrollAdjustment::query()
                ->where('recurring', true)
                ->count(),

            'one_off' => EmployeePayrollAdjustment::query()
                ->where('recurring', false)
                ->count(),

            'current' => EmployeePayrollAdjustment::query()
                ->current()
                ->count(),
        ];

        return view(
            'employee-payroll-adjustments.index',
            compact(
                'assignments',
                'employees',
                'payrollAdjustments',
                'employeeAssignments',
                'stats',
                'search',
                'employeeId',
                'adjustmentId',
                'assignmentId',
                'status',
                'recurring'
            )
        );
    }

    /**
     * Show the form for creating a new employee payroll adjustment.
     */
    public function create(): View
    {
        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $payrollAdjustments = PayrollAdjustment::query()
            ->active()
            ->available()
            ->ordered()
            ->get();

        $employeeAssignments = EmployeeAssignment::query()
            ->with([
                'employee',
                'department',
                'position',
            ])
            ->where('status', EmployeeAssignment::STATUS_ACTIVE)
            ->ordered()
            ->get();

        return view(
            'employee-payroll-adjustments.create',
            compact(
                'employees',
                'payrollAdjustments',
                'employeeAssignments'
            )
        );
    }

    /**
     * Store a newly created employee payroll adjustment.
     */
    public function store(
        StoreEmployeePayrollAdjustmentRequest $request
    ): RedirectResponse {
        $data = $request->validatedForStorage();

        /*
         * Ensure the selected assignment actually belongs to the
         * selected employee. This prevents an adjustment from being
         * accidentally linked to another employee's assignment.
         */
        $employeeAssignment = EmployeeAssignment::query()
            ->whereKey($data['employee_assignment_id'] ?? null)
            ->where('employee_id', $data['employee_id'] ?? null)
            ->first();

        if (! $employeeAssignment) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'employee_assignment_id' =>
                        'The selected employee assignment does not belong to the selected employee.',
                ]);
        }

        $assignment = DB::transaction(function () use (
            $data
        ): EmployeePayrollAdjustment {
            return EmployeePayrollAdjustment::query()->create($data);
        });

        return redirect()
            ->route(
                'employee-payroll-adjustments.show',
                $assignment
            )
            ->with(
                'success',
                'Employee payroll adjustment assigned successfully.'
            );
    }

    /**
     * Display a specific employee payroll adjustment.
     */
    public function show(
        EmployeePayrollAdjustment $employeePayrollAdjustment
    ): View {
        $employeePayrollAdjustment->load([
            'employee',
            'payrollAdjustment',
            'employeeAssignment.department',
            'employeeAssignment.position',
            'employeeAssignment.supervisor',
        ]);

        /*
         * Show related historical adjustments for the same employee
         * and payroll adjustment definition.
         *
         * Assignment information is included so the history can show
         * which employee assignment each adjustment belonged to.
         */
        $history = EmployeePayrollAdjustment::query()
            ->with([
                'employee',
                'payrollAdjustment',
                'employeeAssignment.department',
                'employeeAssignment.position',
            ])
            ->where(
                'employee_id',
                $employeePayrollAdjustment->employee_id
            )
            ->where(
                'payroll_adjustment_id',
                $employeePayrollAdjustment->payroll_adjustment_id
            )
            ->whereKeyNot(
                $employeePayrollAdjustment->getKey()
            )
            ->ordered()
            ->get();

        return view(
            'employee-payroll-adjustments.show',
            compact(
                'employeePayrollAdjustment',
                'history'
            )
        );
    }

    /**
     * Show the form for editing an employee payroll adjustment.
     */
    public function edit(
        EmployeePayrollAdjustment $employeePayrollAdjustment
    ): View {
        $employeePayrollAdjustment->load([
            'employee',
            'payrollAdjustment',
            'employeeAssignment.department',
            'employeeAssignment.position',
        ]);

        $employees = Employee::query()
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        /*
         * Include the currently assigned adjustment even if it has
         * subsequently become inactive, so the existing record can
         * still be edited safely.
         */
        $payrollAdjustments = PayrollAdjustment::query()
            ->where(function ($query) use (
                $employeePayrollAdjustment
            ): void {
                $query
                    ->where(
                        'status',
                        PayrollAdjustment::STATUS_ACTIVE
                    )
                    ->orWhereKey(
                        $employeePayrollAdjustment->payroll_adjustment_id
                    );
            })
            ->ordered()
            ->get();

        /*
         * Load assignments belonging to the current employee.
         *
         * The current assignment is included even if it has since
         * ended, allowing historical records to remain editable.
         */
        $employeeAssignments = EmployeeAssignment::query()
            ->with([
                'employee',
                'department',
                'position',
            ])
            ->where(
                'employee_id',
                $employeePayrollAdjustment->employee_id
            )
            ->where(function ($query) use (
                $employeePayrollAdjustment
            ): void {
                $query
                    ->where(
                        'status',
                        EmployeeAssignment::STATUS_ACTIVE
                    )
                    ->orWhereKey(
                        $employeePayrollAdjustment->employee_assignment_id
                    );
            })
            ->ordered()
            ->get();

        return view(
            'employee-payroll-adjustments.edit',
            compact(
                'employeePayrollAdjustment',
                'employees',
                'payrollAdjustments',
                'employeeAssignments'
            )
        );
    }

    /**
     * Update an employee payroll adjustment.
     */
    public function update(
        UpdateEmployeePayrollAdjustmentRequest $request,
        EmployeePayrollAdjustment $employeePayrollAdjustment
    ): RedirectResponse {
        $data = $request->validatedForStorage();

        /*
         * Ensure the selected assignment belongs to the selected
         * employee before saving the update.
         */
        $employeeAssignment = EmployeeAssignment::query()
            ->whereKey($data['employee_assignment_id'] ?? null)
            ->where('employee_id', $data['employee_id'] ?? null)
            ->first();

        if (! $employeeAssignment) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'employee_assignment_id' =>
                        'The selected employee assignment does not belong to the selected employee.',
                ]);
        }

        DB::transaction(function () use (
            $employeePayrollAdjustment,
            $data
        ): void {
            $employeePayrollAdjustment->update($data);
        });

        return redirect()
            ->route(
                'employee-payroll-adjustments.show',
                $employeePayrollAdjustment
            )
            ->with(
                'success',
                'Employee payroll adjustment updated successfully.'
            );
    }

    /**
     * Deactivate an employee payroll adjustment instead of
     * permanently deleting it.
     *
     * Payroll assignments may be relevant to payroll history, so
     * hard deletion is intentionally avoided.
     */
    public function destroy(
        EmployeePayrollAdjustment $employeePayrollAdjustment
    ): RedirectResponse {
        if ($employeePayrollAdjustment->isInactive()) {
            return redirect()
                ->back()
                ->with(
                    'info',
                    'The employee payroll adjustment is already inactive.'
                );
        }

        $employeePayrollAdjustment->deactivate();

        return redirect()
            ->route(
                'employee-payroll-adjustments.index'
            )
            ->with(
                'success',
                'Employee payroll adjustment deactivated successfully.'
            );
    }

    /**
     * Activate an employee payroll adjustment.
     */
    public function activate(
        EmployeePayrollAdjustment $employeePayrollAdjustment
    ): RedirectResponse {
        /*
         * Before activating, check for another active overlapping
         * adjustment for the same employee and payroll adjustment.
         */
        $overlap = EmployeePayrollAdjustment::query()
            ->where(
                'employee_id',
                $employeePayrollAdjustment->employee_id
            )
            ->where(
                'payroll_adjustment_id',
                $employeePayrollAdjustment->payroll_adjustment_id
            )
            ->where(
                'status',
                EmployeePayrollAdjustment::STATUS_ACTIVE
            )
            ->whereKeyNot(
                $employeePayrollAdjustment->getKey()
            )
            ->whereDate(
                'effective_from',
                '<=',
                $employeePayrollAdjustment->effective_to?->toDateString()
                    ?? '9999-12-31'
            )
            ->where(function ($query) use (
                $employeePayrollAdjustment
            ): void {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $employeePayrollAdjustment
                            ->effective_from
                            ->toDateString()
                    );
            })
            ->exists();

        if ($overlap) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'This employee payroll adjustment cannot be activated because another active adjustment for the same employee and payroll adjustment overlaps its effective period.'
                );
        }

        /*
         * If the adjustment has an employee assignment, make sure
         * that assignment belongs to the same employee.
         */
        if ($employeePayrollAdjustment->employee_assignment_id) {
            $assignment = EmployeeAssignment::query()
                ->whereKey(
                    $employeePayrollAdjustment->employee_assignment_id
                )
                ->where(
                    'employee_id',
                    $employeePayrollAdjustment->employee_id
                )
                ->first();

            if (! $assignment) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'This employee payroll adjustment cannot be activated because its employee assignment is invalid.'
                    );
            }
        }

        $adjustment = $employeePayrollAdjustment->payrollAdjustment;

        if (! $adjustment || ! $adjustment->isActive()) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'This employee payroll adjustment cannot be activated because its master payroll adjustment is inactive.'
                );
        }

        if (
            ! $adjustment->isAvailable(
                $employeePayrollAdjustment->effective_from
            )
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'This employee payroll adjustment cannot be activated because the master payroll adjustment is not available for its effective date.'
                );
        }

        $employeePayrollAdjustment->activate();

        return redirect()
            ->back()
            ->with(
                'success',
                'Employee payroll adjustment activated successfully.'
            );
    }

    /**
     * Deactivate an employee payroll adjustment.
     */
    public function deactivate(
        EmployeePayrollAdjustment $employeePayrollAdjustment
    ): RedirectResponse {
        if ($employeePayrollAdjustment->isInactive()) {
            return redirect()
                ->back()
                ->with(
                    'info',
                    'The employee payroll adjustment is already inactive.'
                );
        }

        $employeePayrollAdjustment->deactivate();

        return redirect()
            ->back()
            ->with(
                'success',
                'Employee payroll adjustment deactivated successfully.'
            );
    }

    /**
     * Display payroll adjustment history for a particular employee.
     */
    public function employeeHistory(
        Employee $employee
    ): View {
        $assignments = EmployeePayrollAdjustment::query()
            ->with([
                'payrollAdjustment',
                'employeeAssignment.department',
                'employeeAssignment.position',
            ])
            ->where(
                'employee_id',
                $employee->id
            )
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view(
            'employee-payroll-adjustments.employee-history',
            compact(
                'employee',
                'assignments'
            )
        );
    }

    /**
     * Display assignment history for a particular payroll adjustment.
     */
    public function adjustmentHistory(
        PayrollAdjustment $payrollAdjustment
    ): View {
        $assignments = EmployeePayrollAdjustment::query()
            ->with([
                'employee',
                'employeeAssignment.department',
                'employeeAssignment.position',
            ])
            ->where(
                'payroll_adjustment_id',
                $payrollAdjustment->id
            )
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view(
            'employee-payroll-adjustments.adjustment-history',
            compact(
                'payrollAdjustment',
                'assignments'
            )
        );
    }
}
