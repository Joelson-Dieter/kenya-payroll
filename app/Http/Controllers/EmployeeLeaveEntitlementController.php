<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeLeaveEntitlement;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmployeeLeaveEntitlementController extends Controller
{
    public function __construct(
        private readonly LeaveBalanceService $leaveBalanceService
    ) {
    }

    /**
     * List employee leave entitlements.
     */
    public function index(Request $request): View
    {
        $this->authorizePermission('leave-entitlements.view');

        $user = $request->user();

        $query = EmployeeLeaveEntitlement::query()
            ->with(['employee', 'leaveType'])
            ->orderByDesc('entitlement_year')
            ->orderBy('employee_id');

        if (! $user->isSuperAdmin()) {
            $this->ensureCompanyIsConfigured();

            $query->where('company_id', $user->company_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->integer('employee_id'));
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->integer('leave_type_id'));
        }

        if ($request->filled('year')) {
            $request->validate([
                'year' => ['integer', 'min:2000', 'max:2200'],
            ]);

            $query->where('entitlement_year', $request->integer('year'));
        }

        $entitlements = $query->paginate(15)->withQueryString();

        $employees = $this->accessibleEmployees($request)
            ->orderBy('first_name')
            ->get();

        $leaveTypes = $this->accessibleLeaveTypes($request)
            ->orderBy('name')
            ->get();

        return view('leave-entitlements.index', compact(
            'entitlements',
            'employees',
            'leaveTypes'
        ));
    }

    /**
     * Display the form for assigning an entitlement.
     */
    public function create(Request $request): View
    {
        $this->authorizePermission('leave-entitlements.create');

        $employees = $this->accessibleEmployees($request)
            ->orderBy('first_name')
            ->get();

        $leaveTypes = $this->accessibleLeaveTypes($request)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('leave-entitlements.create', compact(
            'employees',
            'leaveTypes'
        ));
    }

    /**
     * Store or update the entitlement for an employee, leave type and year.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizePermission('leave-entitlements.create');

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id'),
            ],
            'leave_type_id' => [
                'required',
                'integer',
                Rule::exists('leave_types', 'id'),
            ],
            'entitlement_year' => [
                'required',
                'integer',
                'min:2000',
                'max:2200',
            ],
            'entitled_days' => [
                'required',
                'numeric',
                'min:0',
                'max:366',
            ],
            'carry_forward_days' => [
                'nullable',
                'numeric',
                'min:0',
                'max:366',
            ],
            'adjustment_days' => [
                'nullable',
                'numeric',
                'between:-366,366',
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $employee = Employee::query()->findOrFail(
            $validated['employee_id']
        );

        $leaveType = LeaveType::query()->findOrFail(
            $validated['leave_type_id']
        );

        $this->ensureEmployeeAccess($request, $employee);
        $this->ensureLeaveTypeAccess($request, $leaveType);

        if (
            $employee->company_id !== null
            && $leaveType->company_id !== null
            && (int) $employee->company_id !== (int) $leaveType->company_id
        ) {
            throw ValidationException::withMessages([
                'leave_type_id' => 'The selected leave type belongs to a different company.',
            ]);
        }

        $carryForward = (float) ($validated['carry_forward_days'] ?? 0);

        if (! $leaveType->carry_forward_allowed && $carryForward > 0) {
            throw ValidationException::withMessages([
                'carry_forward_days' => 'Carry-forward days are not allowed for this leave type.',
            ]);
        }

        if (
            $leaveType->max_carry_forward_days !== null
            && $carryForward > (float) $leaveType->max_carry_forward_days
        ) {
            throw ValidationException::withMessages([
                'carry_forward_days' => 'The carry-forward amount exceeds the limit for this leave type.',
            ]);
        }

        $companyId = $this->resolveCompatibleCompanyId(
            $employee,
            $leaveType
        );

        $existing = EmployeeLeaveEntitlement::query()
            ->where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveType->id)
            ->where('entitlement_year', $validated['entitlement_year'])
            ->first();

        $data = [
            'company_id' => $companyId,
            'entitled_days' => $validated['entitled_days'],
            'carry_forward_days' => $carryForward,
            'adjustment_days' => $validated['adjustment_days'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ];

        if ($existing) {
            $this->authorizePermission('leave-entitlements.update');

            $this->ensureEntitlementAccess($request, $existing);

            $data['updated_by'] = $request->user()->id;

            $existing->update($data);

            return redirect()
                ->route('leave.entitlements.index')
                ->with(
                    'success',
                    'Employee leave entitlement updated successfully.'
                );
        }

        $data += [
            'employee_id' => $employee->id,
            'leave_type_id' => $leaveType->id,
            'entitlement_year' => $validated['entitlement_year'],
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ];

        EmployeeLeaveEntitlement::create($data);

        return redirect()
            ->route('leave.entitlements.index')
            ->with(
                'success',
                'Employee leave entitlement created successfully.'
            );
    }

    /**
     * Show an entitlement and its calculated balance.
     */
    public function show(
        Request $request,
        EmployeeLeaveEntitlement $entitlement
    ): View {
        $this->authorizePermission('leave-entitlements.view');
        $this->ensureEntitlementAccess($request, $entitlement);

        $entitlement->load(['employee', 'leaveType']);

        $balance = $this->leaveBalanceService->calculate(
            $entitlement->employee,
            $entitlement->leaveType,
            (int) $entitlement->entitlement_year
        );

        return view('leave-entitlements.show', compact(
            'entitlement',
            'balance'
        ));
    }

    /**
     * Display the edit form.
     */
    public function edit(
        Request $request,
        EmployeeLeaveEntitlement $entitlement
    ): View {
        $this->authorizePermission('leave-entitlements.update');
        $this->ensureEntitlementAccess($request, $entitlement);

        $entitlement->load(['employee', 'leaveType']);

        $employees = $this->accessibleEmployees($request)
            ->orderBy('first_name')
            ->get();

        $leaveTypes = $this->accessibleLeaveTypes($request)
            ->orderBy('name')
            ->get();

        return view('leave-entitlements.edit', compact(
            'entitlement',
            'employees',
            'leaveTypes'
        ));
    }

    /**
     * Update an existing entitlement.
     */
    public function update(
        Request $request,
        EmployeeLeaveEntitlement $entitlement
    ): RedirectResponse {
        $this->authorizePermission('leave-entitlements.update');
        $this->ensureEntitlementAccess($request, $entitlement);

        $validated = $request->validate([
            'entitled_days' => [
                'required',
                'numeric',
                'min:0',
                'max:366',
            ],
            'carry_forward_days' => [
                'nullable',
                'numeric',
                'min:0',
                'max:366',
            ],
            'adjustment_days' => [
                'nullable',
                'numeric',
                'between:-366,366',
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $leaveType = $entitlement->leaveType;

        $carryForward = (float) ($validated['carry_forward_days'] ?? 0);

        if (! $leaveType->carry_forward_allowed && $carryForward > 0) {
            throw ValidationException::withMessages([
                'carry_forward_days' => 'Carry-forward days are not allowed for this leave type.',
            ]);
        }

        if (
            $leaveType->max_carry_forward_days !== null
            && $carryForward > (float) $leaveType->max_carry_forward_days
        ) {
            throw ValidationException::withMessages([
                'carry_forward_days' => 'The carry-forward amount exceeds the limit for this leave type.',
            ]);
        }

        $entitlement->update([
            'entitled_days' => $validated['entitled_days'],
            'carry_forward_days' => $carryForward,
            'adjustment_days' => $validated['adjustment_days'] ?? 0,
            'notes' => $validated['notes'] ?? null,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('leave.entitlements.index')
            ->with(
                'success',
                'Employee leave entitlement updated successfully.'
            );
    }

    /**
     * Show a balance summary for one employee, leave type and year.
     */
    public function balance(Request $request): View
    {
        $this->authorizePermission('leave-entitlements.view');

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id'),
            ],
            'leave_type_id' => [
                'required',
                'integer',
                Rule::exists('leave_types', 'id'),
            ],
            'year' => ['required', 'integer', 'min:2000', 'max:2200'],
        ]);

        $employee = Employee::query()->findOrFail(
            $validated['employee_id']
        );

        $leaveType = LeaveType::query()->findOrFail(
            $validated['leave_type_id']
        );

        $this->ensureEmployeeAccess($request, $employee);
        $this->ensureLeaveTypeAccess($request, $leaveType);

        $balance = $this->leaveBalanceService->calculate(
            $employee,
            $leaveType,
            (int) $validated['year']
        );

        return view('leave-entitlements.balance', compact(
            'employee',
            'leaveType',
            'balance'
        ));
    }

    /**
     * Check permissions without bypassing existing role authorization.
     */
    private function authorizePermission(string $permission): void
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $hasPermission = $user && (
            (method_exists($user, 'hasPermission') && $user->hasPermission($permission))
            || (method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo($permission))
            || (method_exists($user, 'can') && $user->can($permission))
        );

        abort_unless(
            $hasPermission,
            403,
            'You are not authorized to manage employee leave entitlements.'
        );
    }

    /**
     * Ensure the current user has a company assignment.
     */
    private function ensureCompanyIsConfigured(): void
    {
        abort_unless(
            \Illuminate\Support\Facades\Auth::user()?->company_id,
            403,
            'Your account must be assigned to a company before managing leave entitlements.'
        );
    }

    /**
     * Return employees accessible to the current user.
     */
    private function accessibleEmployees(Request $request)
    {
        $query = Employee::query();

        if (! $request->user()->isSuperAdmin()) {
            $this->ensureCompanyIsConfigured();

            $query->where('company_id', $request->user()->company_id);
        }

        return $query;
    }

    /**
     * Return leave types accessible to the current user.
     */
    private function accessibleLeaveTypes(Request $request)
    {
        $query = LeaveType::query();

        if (! $request->user()->isSuperAdmin()) {
            $this->ensureCompanyIsConfigured();

            $query->where('company_id', $request->user()->company_id);
        }

        return $query;
    }

    /**
     * Prevent access to employees belonging to another company.
     */
    private function ensureEmployeeAccess(
        Request $request,
        Employee $employee
    ): void {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            return;
        }

        $this->ensureCompanyIsConfigured();

        abort_unless(
            $employee->company_id !== null
            && (int) $employee->company_id === (int) $user->company_id,
            403,
            'You are not authorized to access this employee.'
        );
    }

    /**
     * Prevent access to leave types belonging to another company.
     */
    private function ensureLeaveTypeAccess(
        Request $request,
        LeaveType $leaveType
    ): void {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            return;
        }

        $this->ensureCompanyIsConfigured();

        abort_unless(
            $leaveType->company_id !== null
            && (int) $leaveType->company_id === (int) $user->company_id,
            403,
            'You are not authorized to access this leave type.'
        );
    }

    /**
     * Prevent access to entitlements belonging to another company.
     */
    private function ensureEntitlementAccess(
        Request $request,
        EmployeeLeaveEntitlement $entitlement
    ): void {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            return;
        }

        $this->ensureCompanyIsConfigured();

        abort_unless(
            $entitlement->company_id !== null
            && (int) $entitlement->company_id === (int) $user->company_id,
            403,
            'You are not authorized to access this leave entitlement.'
        );
    }

    /**
     * Resolve a compatible company for the employee and leave type.
     */
    private function resolveCompatibleCompanyId(
        Employee $employee,
        LeaveType $leaveType
    ): ?int {
        if (
            $employee->company_id !== null
            && $leaveType->company_id !== null
            && (int) $employee->company_id !== (int) $leaveType->company_id
        ) {
            throw ValidationException::withMessages([
                'leave_type_id' => 'The employee and leave type must belong to the same company.',
            ]);
        }

        return $employee->company_id ?? $leaveType->company_id;
    }
}