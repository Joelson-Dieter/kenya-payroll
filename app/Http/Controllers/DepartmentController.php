<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index(Request $request): View
    {
        $this->ensureAdministrator();

        $query = Department::query()
            ->with('company');

        /*
         * Search departments by name, code, description
         * or company.
         */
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

        /*
         * Company filter.
         */
        if ($request->filled('company_id')) {
            $query->where(
                'company_id',
                $request->integer('company_id')
            );
        }

        /*
         * Status filter.
         */
        if ($request->filled('status')) {
            if (in_array($request->status, ['active', 'inactive'], true)) {
                $query->where('status', $request->status);
            }
        }

        $departments = $query
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        /*
         * Companies available for filtering.
         */
        $companies = Company::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);

        /*
         * Dashboard statistics.
         */
        $totalDepartments = Department::count();

        $activeDepartments = Department::active()->count();

        $inactiveDepartments = Department::inactive()->count();

        $companyCount = Department::query()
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
     * Show the form for creating a new department.
     */
    public function create(): View
    {
        $this->ensureAdministrator();

        $companies = Company::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);

        return view('departments.create', compact('companies'));
    }

    /**
     * Store a newly created department.
     */
    public function store(
        StoreDepartmentRequest $request
    ): RedirectResponse {
        $this->ensureAdministrator();

        $validated = $request->validated();

        /*
         * Prevent a company administrator from creating
         * a department under another company.
         */
        $this->ensureCompanyAccess(
            (int) $validated['company_id']
        );

        $department = DB::transaction(function () use ($validated) {
            return Department::create($validated);
        });

        return redirect()
            ->route('departments.show', $department)
            ->with(
                'success',
                'Department created successfully.'
            );
    }

    /**
     * Display the specified department.
     */
    public function show(Department $department): View
    {
        $this->ensureAdministrator();

        $department->load('company');

        $this->ensureCompanyAccess(
            (int) $department->company_id
        );

        return view('departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(Department $department): View
    {
        $this->ensureAdministrator();

        $department->load('company');

        $this->ensureCompanyAccess(
            (int) $department->company_id
        );

        $companies = Company::query()
            ->active()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'trading_name',
            ]);

        return view(
            'departments.edit',
            compact('department', 'companies')
        );
    }

    /**
     * Update the specified department.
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

        /*
         * Also validate access to the new company if the
         * department is being moved.
         */
        $this->ensureCompanyAccess(
            (int) $validated['company_id']
        );

        DB::transaction(function () use ($department, $validated) {
            $department->update($validated);
        });

        return redirect()
            ->route('departments.show', $department)
            ->with(
                'success',
                'Department updated successfully.'
            );
    }

    /**
     * Remove the specified department.
     */
    public function destroy(
        Department $department
    ): RedirectResponse {
        $this->ensureAdministrator();

        $this->ensureCompanyAccess(
            (int) $department->company_id
        );

        /*
         * Departments should not be casually deleted once
         * employees/payroll records are attached.
         *
         * For now soft deletion is used. Before deletion
         * becomes available in production, we will add
         * dependency checks when Employees and Payroll are built.
         */
        DB::transaction(function () use ($department) {
            $department->delete();
        });

        return redirect()
            ->route('departments.index')
            ->with(
                'success',
                'Department removed successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Security Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Ensure the current user has administrator privileges.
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

    /**
     * Ensure the current administrator can access a company.
     *
     * Super Administrators can manage every company.
     * Company Administrators can only manage their own company.
     */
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