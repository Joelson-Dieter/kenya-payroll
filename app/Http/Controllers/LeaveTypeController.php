<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\LeaveType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeaveTypeController extends Controller
{
    /**
     * Display leave types available to the authenticated user.
     */
    public function index(Request $request): View
    {
        $this->authorizePermission('leave-types.view');

        $user = $request->user();

        $query = LeaveType::query()
            ->with('company')
            ->withCount(['entitlements', 'applications']);

        if (! $user->isSuperAdmin()) {
            $this->ensureCompanyIsConfigured();

            $query->where('company_id', $user->company_id);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('paid')) {
            if ($request->input('paid') === 'paid') {
                $query->where('is_paid', true);
            } elseif ($request->input('paid') === 'unpaid') {
                $query->where('is_paid', false);
            }
        }

        $leaveTypes = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('leave-types.index', compact('leaveTypes'));
    }

    /**
     * Show the create form.
     */
    public function create(Request $request): View
    {
        $this->authorizePermission('leave-types.create');

        $companies = collect();

        if ($request->user()->isSuperAdmin()) {
            $companies = Company::query()
                ->orderBy('name')
                ->get();
        } else {
            $this->ensureCompanyIsConfigured();
        }

        return view('leave-types.create', compact('companies'));
    }

    /**
     * Store a new leave type.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizePermission('leave-types.create');

        $user = $request->user();
        $companyId = $this->resolveCompanyId($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => [
                'required',
                'string',
                'max:40',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('leave_types', 'code')
                    ->where(fn ($query) => $query->where(
                        'company_id',
                        $companyId
                    )),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'default_entitlement_days' => [
                'nullable',
                'numeric',
                'min:0',
                'max:366',
            ],
            'is_paid' => ['required', 'boolean'],
            'requires_documentation' => ['required', 'boolean'],
            'carry_forward_allowed' => ['required', 'boolean'],
            'max_carry_forward_days' => [
                'nullable',
                'numeric',
                'min:0',
                'max:366',
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        if (! $validated['carry_forward_allowed']) {
            $validated['max_carry_forward_days'] = null;
        }

        $validated['company_id'] = $companyId;
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['name'] = trim($validated['name']);
        $validated['created_by'] = $user->id;

        LeaveType::create($validated);

        return redirect()
            ->route('leave.types.index')
            ->with('success', 'Leave type created successfully.');
    }

    /**
     * Display a leave type.
     */
    public function show(
        Request $request,
        LeaveType $leaveType
    ): View {
        $this->authorizePermission('leave-types.view');
        $this->ensureLeaveTypeAccess($request, $leaveType);

        $leaveType->load('company');

        $leaveType->loadCount([
            'entitlements',
            'applications',
        ]);

        return view('leave-types.show', compact('leaveType'));
    }

    /**
     * Show the edit form.
     */
    public function edit(
        Request $request,
        LeaveType $leaveType
    ): View {
        $this->authorizePermission('leave-types.update');
        $this->ensureLeaveTypeAccess($request, $leaveType);

        $companies = collect();

        if ($request->user()->isSuperAdmin()) {
            $companies = Company::query()
                ->orderBy('name')
                ->get();
        }

        return view(
            'leave-types.edit',
            compact('leaveType', 'companies')
        );
    }

    /**
     * Update a leave type.
     */
    public function update(
        Request $request,
        LeaveType $leaveType
    ): RedirectResponse {
        $this->authorizePermission('leave-types.update');
        $this->ensureLeaveTypeAccess($request, $leaveType);

        $companyId = $this->resolveCompanyId($request, $leaveType);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => [
                'required',
                'string',
                'max:40',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('leave_types', 'code')
                    ->where(fn ($query) => $query->where(
                        'company_id',
                        $companyId
                    ))
                    ->ignore($leaveType->id),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'default_entitlement_days' => [
                'nullable',
                'numeric',
                'min:0',
                'max:366',
            ],
            'is_paid' => ['required', 'boolean'],
            'requires_documentation' => ['required', 'boolean'],
            'carry_forward_allowed' => ['required', 'boolean'],
            'max_carry_forward_days' => [
                'nullable',
                'numeric',
                'min:0',
                'max:366',
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        if (! $validated['carry_forward_allowed']) {
            $validated['max_carry_forward_days'] = null;
        }

        $validated['company_id'] = $companyId;
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['name'] = trim($validated['name']);

        $leaveType->update($validated);

        return redirect()
            ->route('leave.types.index')
            ->with('success', 'Leave type updated successfully.');
    }

    /**
     * Delete an unused leave type.
     *
     * Leave types referenced by entitlements or applications are preserved.
     */
    public function destroy(
        Request $request,
        LeaveType $leaveType
    ): RedirectResponse {
        $this->authorizePermission('leave-types.delete');
        $this->ensureLeaveTypeAccess($request, $leaveType);

        if (
            $leaveType->entitlements()->exists()
            || $leaveType->applications()->exists()
        ) {
            return redirect()
                ->route('leave.types.index')
                ->with(
                    'error',
                    'This leave type is already in use. Deactivate it instead of deleting it.'
                );
        }

        $leaveType->delete();

        return redirect()
            ->route('leave.types.index')
            ->with('success', 'Leave type deleted successfully.');
    }

    /**
     * Check a specific permission without bypassing role authorization.
     */
    private function authorizePermission(string $permission): void
    {
        $user = request()->user();

        abort_unless(
            $user && $user->hasPermission($permission),
            403,
            'You are not authorized to perform this leave management action.'
        );
    }

    /**
     * Resolve the company assigned to this operation.
     *
     * Super administrators can select a company, including a null company
     * for trial/global records. Other users are restricted to their account.
     */
    private function resolveCompanyId(
        Request $request,
        ?LeaveType $leaveType = null
    ): ?int {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            $companyId = $request->input(
                'company_id',
                $leaveType?->company_id
            );

            if ($companyId === null || $companyId === '') {
                return null;
            }

            $request->validate([
                'company_id' => [
                    'required',
                    'integer',
                    Rule::exists('companies', 'id'),
                ],
            ]);

            return (int) $companyId;
        }

        $this->ensureCompanyIsConfigured();

        if (
            $leaveType
            && (int) $leaveType->company_id !== (int) $user->company_id
        ) {
            abort(403, 'You cannot manage another company’s leave types.');
        }

        return (int) $user->company_id;
    }

    /**
     * Ensure the current user has a company assignment.
     */
    private function ensureCompanyIsConfigured(): void
    {
        $user = request()->user();

        abort_unless(
            $user && $user->company_id,
            403,
            'Your account must be assigned to a company before managing leave types.'
        );
    }

    /**
     * Prevent access to a leave type belonging to another company.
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
            'You are not authorized to access this company’s leave type.'
        );
    }
}