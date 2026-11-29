<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Get the authenticated user's company ID.
     *
     * Employees must always belong to a valid company.
     */
    protected function companyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_unless(
            $companyId !== null && (int) $companyId > 0,
            403,
            'Your user account is not associated with a company.'
        );

        return (int) $companyId;
    }

    /**
     * Ensure the employee belongs to the current company.
     */
    protected function ensureCompanyAccess(Employee $employee): void
    {
        abort_unless(
            (int) $employee->company_id === $this->companyId(),
            404
        );
    }

    /**
     * Display the employee directory.
     */
    public function index(Request $request): View
    {
        $companyId = $this->companyId();

        $query = Employee::query()
            ->where('company_id', $companyId);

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
        | Company-specific Dashboard Statistics
        |--------------------------------------------------------------------------
        */
        $totalEmployees = Employee::where('company_id', $companyId)
            ->count();

        $activeEmployees = Employee::where('company_id', $companyId)
            ->active()
            ->count();

        $inactiveEmployees = Employee::where('company_id', $companyId)
            ->where('status', 'inactive')
            ->count();

        $suspendedEmployees = Employee::where('company_id', $companyId)
            ->where('status', 'suspended')
            ->count();

        $terminatedEmployees = Employee::where('company_id', $companyId)
            ->where('status', 'terminated')
            ->count();

        $resignedEmployees = Employee::where('company_id', $companyId)
            ->where('status', 'resigned')
            ->count();

        $retiredEmployees = Employee::where('company_id', $companyId)
            ->where('status', 'retired')
            ->count();

        $totalMonthlyBasicSalary = Employee::where(
            'company_id',
            $companyId
        )
            ->active()
            ->where('pay_frequency', 'monthly')
            ->sum('basic_salary');

        /*
        |--------------------------------------------------------------------------
        | Company-specific Filter Options
        |--------------------------------------------------------------------------
        */
        $departments = Employee::where('company_id', $companyId)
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
        $companyId = $this->companyId();

        $nextEmployeeNumber = $this->generateEmployeeNumber();

        $departments = Employee::where('company_id', $companyId)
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
        $companyId = $this->companyId();

        $data = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Never trust company_id submitted by the browser
        |--------------------------------------------------------------------------
        */
        unset($data['company_id']);

        /*
        |--------------------------------------------------------------------------
        | Safe defaults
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
        | Create employee under authenticated company
        |--------------------------------------------------------------------------
        */
        $employee = new Employee();

        $employee->fill($data);

        // Explicit assignment bypasses mass-assignment omissions.
        $employee->company_id = $companyId;

        $employee->save();

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Display an employee profile.
     */
    public function show(Employee $employee): View
    {
        $this->ensureCompanyAccess($employee);

        return view('employees.show', compact('employee'));
    }

    /**
     * Show the employee edit form.
     */
    public function edit(Employee $employee): View
    {
        $this->ensureCompanyAccess($employee);

        $companyId = $this->companyId();

        $departments = Employee::where('company_id', $companyId)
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
        $this->ensureCompanyAccess($employee);

        $data = $request->validated();

        // Company ownership must never be changed through this form.
        unset($data['company_id']);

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

        $employee->update($data);

        return redirect()
            ->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Activate an employee.
     */
    public function activate(Employee $employee): RedirectResponse
    {
        $this->ensureCompanyAccess($employee);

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
        $this->ensureCompanyAccess($employee);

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
        $this->ensureCompanyAccess($employee);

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
    public function resign(
        Request $request,
        Employee $employee
    ): RedirectResponse {
        $this->ensureCompanyAccess($employee);

        $validated = $request->validate([
            'exit_date' => ['required', 'date'],
            'exit_reason' => ['nullable', 'string', 'max:500'],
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
        $this->ensureCompanyAccess($employee);

        $validated = $request->validate([
            'exit_date' => ['required', 'date'],
            'exit_reason' => ['required', 'string', 'max:500'],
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
        $this->ensureCompanyAccess($employee);

        $validated = $request->validate([
            'exit_date' => ['required', 'date'],
            'exit_reason' => ['nullable', 'string', 'max:500'],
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
        $this->ensureCompanyAccess($employee);

        $employee->activate();

        return redirect()
            ->route('employees.show', $employee)
            ->with(
                'success',
                "{$employee->full_name} has been restored to active status."
            );
    }

    /**
     * Delete an employee.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        $this->ensureCompanyAccess($employee);

        if ($employee->isActive()) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'Active employees cannot be deleted. Deactivate or exit the employee first.'
                );
        }

        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Generate the next employee number.
     *
     * Employee numbers remain globally sequential to avoid
     * generating duplicates if the database has a global unique index.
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
