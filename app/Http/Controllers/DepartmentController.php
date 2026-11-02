<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Display departments.
     */
    public function index(Request $request): View
    {
        $this->ensureAdministrator();

        $query = Department::query()
            ->with(['company', 'departmentHead']);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('trading_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->integer('company_id'));
        }

        if (
            $request->filled('status')
            && in_array($request->status, ['active', 'inactive'], true)
        ) {
            $query->where('status', $request->status);
        }

        // Company administrators only see their own departments.
        if (auth()->user()->isCompanyAdmin()) {
            $query->where('company_id', auth()->user()->company_id);
        }

        $departments = $query
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $companies = $this->availableCompanies();

        $totalDepartments = (clone $query)->count();

        $activeDepartments = (clone $query)
            ->where('status', 'active')
            ->count();

        $inactiveDepartments = (clone $query)
            ->where('status', 'inactive')
            ->count();

        $companyCount = (clone $query)
            ->distinct('company_id')
            ->count('company_id');

        return view('departments.index', compact(
            'departments',
            'companies',
            'totalDepartments',
            'activeDepartments',
            'inactiveDepartments',
            'companyCount',
        ));
    }

    /**
     * Show department creation form.
     */
    public function create(): View
    {
        $this->ensureAdministrator();

        $companies = $this->availableCompanies();

        $companyId = old(
            'company_id',
            auth()->user()->isCompanyAdmin()
                ? auth()->user()->company_id
                : null
        );

        // Load employees for all companies the administrator
        // is permitted to manage. The Blade form filters them.
        $employees = $this->eligibleEmployeesForCompanies(
            $companies->pluck('id')->all()
        );

        return view('departments.create', compact(
            'companies',
            'employees',
            'companyId',
        ));
    }

    /**
     * Store department.
     */
    public function store(
        StoreDepartmentRequest $request
    ): RedirectResponse {
        $this->ensureAdministrator();

        $validated = $request->validated();

        $companyId = (int) $validated['company_id'];

        $this->ensureCompanyAccess($companyId);

        $this->validateDepartmentHead(
            $validated['department_head_id'] ?? null,
            $companyId
        );

        $department = DB::transaction(function () use ($validated) {
            return Department::create($validated);
        });

        return redirect()
            ->route('departments.show', $department)
            ->with('success', 'Department created successfully.');
    }

    /**
     * Display department.
     */
    public function show(Department $department): View
    {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $department->company_id
        );

        $department->load([
            'company',
            'departmentHead',
        ]);

        return view('departments.show', compact('department'));
    }

    /**
     * Show edit form.
     */
    public function edit(Department $department): View
    {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $department->company_id
        );

        $department->load([
            'company',
            'departmentHead',
        ]);

        $companies = $this->availableCompanies();

        $companyId = old(
            'company_id',
            $department->company_id
        );

        $employees = $this->eligibleEmployees(
            (int) $companyId
        );

        // Preserve an existing department head even if inactive.
        if ($department->departmentHead) {
            $employees = $employees
                ->push($department->departmentHead)
                ->unique('id')
                ->sortBy('first_name')
                ->values();
        }

        return view('departments.edit', compact(
            'department',
            'companies',
            'employees',
        ));
    }

    /**
     * Update department.
     */
    public function update(
        UpdateDepartmentRequest $request,
        Department $department
    ): RedirectResponse {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $department->company_id
        );

        $validated = $request->validated();

        $companyId = (int) $validated['company_id'];

        $this->ensureCompanyAccess($companyId);

        $this->validateDepartmentHead(
            $validated['department_head_id'] ?? null,
            $companyId
        );

        DB::transaction(function () use ($department, $validated) {
            $department->update($validated);
        });

        return redirect()
            ->route('departments.show', $department)
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Delete department.
     */
    public function destroy(
        Department $department
    ): RedirectResponse {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $department->company_id
        );

        DB::transaction(function () use ($department) {
            $department->delete();
        });

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department removed successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Company Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Return companies accessible to the current administrator.
     */
    protected function availableCompanies()
    {
        $query = Company::query()->active();

        if (auth()->user()->isCompanyAdmin()) {
            $query->where(
                'id',
                auth()->user()->company_id
            );
        }

        return $query
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get active employees belonging to one company.
     */
    protected function eligibleEmployees(int $companyId)
    {
        $this->ensureCompanyAccess($companyId);

        return Employee::query()
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get([
                'id',
                'company_id',
                'employee_number',
                'first_name',
                'middle_name',
                'last_name',
                'status',
            ]);
    }

    /**
     * Get active employees belonging to accessible companies.
     */
    protected function eligibleEmployeesForCompanies(array $companyIds)
    {
        if (empty($companyIds)) {
            return collect();
        }

        return Employee::query()
            ->whereIn('company_id', $companyIds)
            ->where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get([
                'id',
                'company_id',
                'employee_number',
                'first_name',
                'middle_name',
                'last_name',
                'status',
            ]);
    }

    /**
     * Validate department head.
     */
    protected function validateDepartmentHead(
        mixed $employeeId,
        int $companyId
    ): void {
        if (blank($employeeId)) {
            return;
        }

        $employeeExists = Employee::query()
            ->whereKey($employeeId)
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->exists();

        if (! $employeeExists) {
            throw ValidationException::withMessages([
                'department_head_id' =>
                    'Please select an active employee belonging to this company.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Security Helpers
    |--------------------------------------------------------------------------
    */

    protected function ensureAdministrator(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isAdministrator(),
            403,
            'You are not authorized to manage departments.'
        );
    }

    protected function ensureCompanyAccess(int $companyId): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        if ($user->isSuperAdmin()) {
            return;
        }

        if (
            $user->isCompanyAdmin()
            && $user->company_id
            && (int) $user->company_id === $companyId
        ) {
            return;
        }

        abort(
            403,
            'You are not authorized to manage departments for this company.'
        );
    }
}
