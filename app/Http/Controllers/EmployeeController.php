<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display the employee directory.
     */
    public function index(Request $request): View
    {
        $query = Employee::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */
        $query->search($request->input('search'));

        /*
        |--------------------------------------------------------------------------
        | Filters
        |--------------------------------------------------------------------------
        */
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('employment_type')) {
            $query->where(
                'employment_type',
                $request->input('employment_type')
            );
        }

        if ($request->filled('pay_frequency')) {
            $query->where(
                'pay_frequency',
                $request->input('pay_frequency')
            );
        }

        if ($request->filled('department')) {
            $query->where(
                'department',
                $request->input('department')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */
        $allowedSorts = [
            'employee_number',
            'first_name',
            'last_name',
            'employment_date',
            'basic_salary',
            'status',
            'created_at',
        ];

        $sort = $request->input('sort', 'created_at');

        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        $direction = $request->input('direction', 'desc');

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $employees = $query
            ->orderBy($sort, $direction)
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Dashboard Statistics
        |--------------------------------------------------------------------------
        */
        $totalEmployees = Employee::count();

        $activeEmployees = Employee::active()->count();

        $inactiveEmployees = Employee::where(
            'status',
            'inactive'
        )->count();

        $suspendedEmployees = Employee::where(
            'status',
            'suspended'
        )->count();

        $terminatedEmployees = Employee::where(
            'status',
            'terminated'
        )->count();

        $resignedEmployees = Employee::where(
            'status',
            'resigned'
        )->count();

        $retiredEmployees = Employee::where(
            'status',
            'retired'
        )->count();

        $totalMonthlyBasicSalary = Employee::active()
            ->where('pay_frequency', 'monthly')
            ->sum('basic_salary');

        /*
        |--------------------------------------------------------------------------
        | Filter Options
        |--------------------------------------------------------------------------
        */
        $departments = Employee::query()
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('employees.index', compact(
            'employees',
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',
            'suspendedEmployees',
            'terminatedEmployees',
            'resignedEmployees',
            'retiredEmployees',
            'totalMonthlyBasicSalary',
            'departments'
        ));
    }

    /**
     * Show the employee creation form.
     */
    public function create(): View
    {
        $nextEmployeeNumber = $this->generateEmployeeNumber();

        $departments = Employee::query()
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('employees.create', compact(
            'nextEmployeeNumber',
            'departments'
        ));
    }

    /**
     * Store a newly created employee.
     */
    public function store(
        StoreEmployeeRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Set safe defaults
        |--------------------------------------------------------------------------
        */
        $data['status'] = $data['status'] ?? 'active';

        $data['overtime_eligible'] = $request->boolean(
            'overtime_eligible'
        );

        $data['paye_applicable'] = $request->boolean(
            'paye_applicable'
        );

        $data['tax_relief_applicable'] = $request->boolean(
            'tax_relief_applicable'
        );

        $data['pension_applicable'] = $request->boolean(
            'pension_applicable'
        );

        /*
        |--------------------------------------------------------------------------
        | Create employee
        |--------------------------------------------------------------------------
        */
        $employee = Employee::create($data);

        return redirect()
            ->route('employees.show', $employee)
            ->with(
                'success',
                'Employee created successfully.'
            );
    }

    /**
     * Display an employee profile.
     */
    public function show(Employee $employee): View
    {
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the employee edit form.
     */
    public function edit(Employee $employee): View
    {
        $departments = Employee::query()
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('employees.edit', compact(
            'employee',
            'departments'
        ));
    }

    /**
     * Update an employee.
     */
    public function update(
        UpdateEmployeeRequest $request,
        Employee $employee
    ): RedirectResponse {
        $data = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Boolean fields
        |--------------------------------------------------------------------------
        */
        $data['overtime_eligible'] = $request->boolean(
            'overtime_eligible'
        );

        $data['paye_applicable'] = $request->boolean(
            'paye_applicable'
        );

        $data['tax_relief_applicable'] = $request->boolean(
            'tax_relief_applicable'
        );

        $data['pension_applicable'] = $request->boolean(
            'pension_applicable'
        );

        /*
        |--------------------------------------------------------------------------
        | Update employee
        |--------------------------------------------------------------------------
        */
        $employee->update($data);

        return redirect()
            ->route('employees.show', $employee)
            ->with(
                'success',
                'Employee updated successfully.'
            );
    }

    /**
     * Activate an employee.
     */
    public function activate(Employee $employee): RedirectResponse
    {
        $employee->activate();

        return redirect()
            ->back()
            ->with(
                'success',
                "{$employee->full_name} has been activated."
            );
    }

    /**
     * Deactivate an employee.
     */
    public function deactivate(Employee $employee): RedirectResponse
    {
        $employee->deactivate();

        return redirect()
            ->back()
            ->with(
                'success',
                "{$employee->full_name} has been deactivated."
            );
    }

    /**
     * Suspend an employee.
     */
    public function suspend(Employee $employee): RedirectResponse
    {
        $employee->update([
            'status' => 'suspended',
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                "{$employee->full_name} has been suspended."
            );
    }

    /**
     * Mark an employee as resigned.
     */
    public function resign(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'exit_date' => [
                'required',
                'date',
            ],
            'exit_reason' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $employee->update([
            'status' => 'resigned',
            'exit_date' => $validated['exit_date'],
            'exit_reason' => $validated['exit_reason'] ?? null,
        ]);

        return redirect()
            ->route('employees.show', $employee)
            ->with(
                'success',
                "{$employee->full_name} has been marked as resigned."
            );
    }

    /**
     * Mark an employee as terminated.
     */
    public function terminate(
        Request $request,
        Employee $employee
    ): RedirectResponse {
        $validated = $request->validate([
            'exit_date' => [
                'required',
                'date',
            ],
            'exit_reason' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        $employee->terminate(
            $validated['exit_date'],
            $validated['exit_reason']
        );

        return redirect()
            ->route('employees.show', $employee)
            ->with(
                'success',
                "{$employee->full_name} has been terminated."
            );
    }

    /**
     * Mark an employee as retired.
     */
    public function retire(
        Request $request,
        Employee $employee
    ): RedirectResponse {
        $validated = $request->validate([
            'exit_date' => [
                'required',
                'date',
            ],
            'exit_reason' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $employee->update([
            'status' => 'retired',
            'exit_date' => $validated['exit_date'],
            'exit_reason' => $validated['exit_reason'] ?? null,
        ]);

        return redirect()
            ->route('employees.show', $employee)
            ->with(
                'success',
                "{$employee->full_name} has been marked as retired."
            );
    }

    /**
     * Restore an employee to active status.
     */
    public function restore(Employee $employee): RedirectResponse
    {
        $employee->activate();

        return redirect()
            ->route('employees.show', $employee)
            ->with(
                'success',
                "{$employee->full_name} has been restored to active status."
            );
    }

    /**
     * Remove an employee from the system.
     *
     * This is intentionally restricted to employees who have
     * never been processed through payroll.
     *
     * Once payroll modules are created, this method can be
     * further protected by checking payroll history.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent deletion of active employees
        |--------------------------------------------------------------------------
        */
        if ($employee->isActive()) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'Active employees cannot be deleted. Deactivate or exit the employee first.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Delete
        |--------------------------------------------------------------------------
        */
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with(
                'success',
                'Employee deleted successfully.'
            );
    }

    /**
     * Generate the next employee number.
     */
    protected function generateEmployeeNumber(): string
    {
        $latestEmployee = Employee::query()
            ->orderByDesc('id')
            ->first();

        if (! $latestEmployee) {
            return 'EMP-0001';
        }

        if (
            preg_match(
                '/(\d+)$/',
                $latestEmployee->employee_number,
                $matches
            )
        ) {
            $nextNumber = ((int) $matches[1]) + 1;

            return 'EMP-' . str_pad(
                $nextNumber,
                4,
                '0',
                STR_PAD_LEFT
            );
        }

        return 'EMP-' . str_pad(
            ((int) Employee::max('id')) + 1,
            4,
            '0',
            STR_PAD_LEFT
        );
    }
}