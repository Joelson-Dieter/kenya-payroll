<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LeaveApplicationController extends Controller
{
    public function __construct(
        private readonly LeaveBalanceService $leaveBalanceService
    ) {
    }

    /**
     * List leave applications visible to the current user.
     */
    public function index(Request $request): View
    {
        $this->authorizePermission('leave-applications.view');

        $query = $this->accessibleApplications($request)
            ->with(['employee', 'leaveType', 'creator', 'reviewer'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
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

            $year = $request->integer('year');

            $query->whereBetween('start_date', [
                "{$year}-01-01",
                "{$year}-12-31",
            ]);
        }

        if ($request->input('payroll_review') === 'pending') {
            $query->where(
                'payroll_review_status',
                LeaveApplication::PAYROLL_PENDING
            );
        }

        $applications = $query->paginate(15)->withQueryString();

        return view('leave-applications.index', compact('applications'));
    }

    /**
     * Display the application form.
     */
    public function create(Request $request): View
    {
        $this->authorizePermission('leave-applications.create');

        $employees = $this->accessibleEmployees($request)
            ->orderBy('first_name')
            ->get();

        $leaveTypes = $this->accessibleLeaveTypes($request)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('leave-applications.create', compact(
            'employees',
            'leaveTypes'
        ));
    }

    /**
     * Submit a leave application on behalf of an employee.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizePermission('leave-applications.create');

        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],
            'requested_days' => [
                'required',
                'numeric',
                'gt:0',
                'max:366',
            ],
            'reason' => ['required', 'string', 'max:5000'],
            'handover_notes' => ['nullable', 'string', 'max:5000'],
            'is_unpaid' => ['sometimes', 'boolean'],
        ]);

        $employee = Employee::query()->findOrFail(
            $validated['employee_id']
        );

        $leaveType = LeaveType::query()->findOrFail(
            $validated['leave_type_id']
        );

        $this->ensureEmployeeAccess($request, $employee);
        $this->ensureLeaveTypeAccess($request, $leaveType);
        $this->ensureCompatibleCompany($employee, $leaveType);

        if (! $leaveType->is_active) {
            throw ValidationException::withMessages([
                'leave_type_id' => 'This leave type is inactive and cannot be used for new applications.',
            ]);
        }

        $start = \Illuminate\Support\Carbon::parse(
            $validated['start_date']
        );

        $end = \Illuminate\Support\Carbon::parse(
            $validated['end_date']
        );

        if ($start->year !== $end->year) {
            throw ValidationException::withMessages([
                'end_date' => 'For now, a leave application must fall within one calendar year.',
            ]);
        }

        if ($start->lt(now()->startOfDay())) {
            throw ValidationException::withMessages([
                'start_date' => 'Leave applications cannot start in the past.',
            ]);
        }

        $year = (int) $start->year;

        $isUnpaid = array_key_exists('is_unpaid', $validated)
            ? (bool) $validated['is_unpaid']
            : ! $leaveType->is_paid;

        /*
         * Do not allow HR users to override the paid/unpaid
         * classification configured for the leave type.
         */
        if ($isUnpaid === $leaveType->is_paid) {
            throw ValidationException::withMessages([
                'is_unpaid' => $leaveType->is_paid
                    ? 'This leave type is configured as paid leave.'
                    : 'This leave type is configured as unpaid leave.',
            ]);
        }

        $companyId = $this->resolveCompatibleCompanyId(
            $employee,
            $leaveType
        );

        $this->ensureNoOverlappingApplication(
            $employee,
            $start->toDateString(),
            $end->toDateString()
        );

        $balance = $this->leaveBalanceService->calculate(
            $employee,
            $leaveType,
            $year
        );

        if (
            ! $isUnpaid
            && (float) $validated['requested_days']
                > $balance['remaining_days']
        ) {
            throw ValidationException::withMessages([
                'requested_days' => sprintf(
                    'The employee has %.2f days remaining for this leave type in %d.',
                    $balance['remaining_days'],
                    $year
                ),
            ]);
        }

        if (
            $leaveType->requires_documentation
            && ! $request->hasFile('attachment')
        ) {
            throw ValidationException::withMessages([
                'attachment' => 'An attachment is required for this leave type.',
            ]);
        }

        $request->validate([
            'attachment' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store(
                'leave-attachments',
                'local'
            )
            : null;

        $application = DB::transaction(function () use (
            $validated,
            $employee,
            $leaveType,
            $companyId,
            $isUnpaid,
            $attachmentPath,
            $request
        ) {
            return LeaveApplication::create([
                'company_id' => $companyId,
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'requested_days' => $validated['requested_days'],
                'is_unpaid' => $isUnpaid,
                'reason' => $validated['reason'],
                'handover_notes' => $validated['handover_notes'] ?? null,
                'attachment_path' => $attachmentPath,
                'status' => LeaveApplication::STATUS_PENDING,
                'created_by' => $request->user()->id,
                'payroll_review_status' => LeaveApplication::PAYROLL_NOT_REQUIRED,
            ]);
        });

        return redirect()
            ->route('leave.applications.show', $application)
            ->with(
                'success',
                'Leave application submitted successfully for review.'
            );
    }

    /**
     * Display one application.
     */
    public function show(
        Request $request,
        LeaveApplication $leaveApplication
    ): View {
        $this->authorizePermission('leave-applications.view');
        $this->ensureApplicationAccess($request, $leaveApplication);

        $leaveApplication->load([
            'employee',
            'leaveType',
            'creator',
            'reviewer',
            'payrollReviewer',
        ]);

        return view(
            'leave-applications.show',
            compact('leaveApplication')
        );
    }

    /**
     * Update an application while it is still pending.
     */
    public function update(
        Request $request,
        LeaveApplication $leaveApplication
    ): RedirectResponse {
        $this->authorizePermission('leave-applications.update');
        $this->ensureApplicationAccess($request, $leaveApplication);

        if (! $leaveApplication->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Only pending leave applications can be edited.',
            ]);
        }

        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],
            'requested_days' => [
                'required',
                'numeric',
                'gt:0',
                'max:366',
            ],
            'reason' => ['required', 'string', 'max:5000'],
            'handover_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $start = \Illuminate\Support\Carbon::parse(
            $validated['start_date']
        );

        $end = \Illuminate\Support\Carbon::parse(
            $validated['end_date']
        );

        if ($start->year !== $end->year) {
            throw ValidationException::withMessages([
                'end_date' => 'A leave application must fall within one calendar year.',
            ]);
        }

        if ($start->lt(now()->startOfDay())) {
            throw ValidationException::withMessages([
                'start_date' => 'Leave applications cannot start in the past.',
            ]);
        }

        $this->ensureNoOverlappingApplication(
            $leaveApplication->employee,
            $start->toDateString(),
            $end->toDateString(),
            $leaveApplication->id
        );

        $balance = $this->leaveBalanceService->calculate(
            $leaveApplication->employee,
            $leaveApplication->leaveType,
            (int) $start->year
        );

        if (
            ! $leaveApplication->is_unpaid
            && (float) $validated['requested_days']
                > $balance['remaining_days']
                    + (float) $leaveApplication->requested_days
        ) {
            throw ValidationException::withMessages([
                'requested_days' => sprintf(
                    'The employee has %.2f days remaining for this leave type in %d.',
                    $balance['remaining_days']
                        + (float) $leaveApplication->requested_days,
                    $start->year
                ),
            ]);
        }

        $leaveApplication->update($validated);

        return redirect()
            ->route('leave.applications.show', $leaveApplication)
            ->with(
                'success',
                'Pending leave application updated successfully.'
            );
    }

    /**
     * Display the edit form for a pending leave application.
     */
    public function edit(
        Request $request,
        LeaveApplication $leaveApplication
    ): View {
        $this->authorizePermission('leave-applications.update');
        $this->ensureApplicationAccess($request, $leaveApplication);

        if (! $leaveApplication->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Only pending leave applications can be edited.',
            ]);
        }

        $leaveApplication->load(['employee', 'leaveType']);

        return view(
            'leave-applications.edit',
            compact('leaveApplication')
        );
    }

    /**
     * Approve a pending application.
     */
    public function approve(
        Request $request,
        LeaveApplication $leaveApplication
    ): RedirectResponse {
        $this->authorizePermission('leave-applications.approve');
        $this->ensureApplicationAccess($request, $leaveApplication);

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use (
            $request,
            $leaveApplication,
            $validated
        ) {
            $application = LeaveApplication::query()
                ->whereKey($leaveApplication->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $application->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Only pending leave applications can be approved.',
                ]);
            }

            $application->status = LeaveApplication::STATUS_APPROVED;
            $application->reviewed_by = $request->user()->id;
            $application->reviewed_at = now();
            $application->review_notes = $validated['review_notes'] ?? null;

            $application->payroll_review_status = $application->is_unpaid
                ? LeaveApplication::PAYROLL_PENDING
                : LeaveApplication::PAYROLL_NOT_REQUIRED;

            $application->save();
        });

        return redirect()
            ->route('leave.applications.show', $leaveApplication)
            ->with(
                'success',
                $leaveApplication->is_unpaid
                    ? 'Leave approved and flagged for payroll review. No salary deduction was made.'
                    : 'Leave application approved successfully.'
            );
    }

    /**
     * Reject a pending application.
     */
    public function reject(
        Request $request,
        LeaveApplication $leaveApplication
    ): RedirectResponse {
        $this->authorizePermission('leave-applications.reject');
        $this->ensureApplicationAccess($request, $leaveApplication);

        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'max:5000'],
        ]);

        if (! $leaveApplication->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Only pending leave applications can be rejected.',
            ]);
        }

        $leaveApplication->update([
            'status' => LeaveApplication::STATUS_REJECTED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'],
            'payroll_review_status' => LeaveApplication::PAYROLL_NOT_REQUIRED,
        ]);

        return redirect()
            ->route('leave.applications.show', $leaveApplication)
            ->with('success', 'Leave application rejected.');
    }

    /**
     * Cancel a pending or approved application.
     *
     * This action does not modify payroll records.
     */
    public function cancel(
        Request $request,
        LeaveApplication $leaveApplication
    ): RedirectResponse {
        $this->authorizePermission('leave-applications.cancel');
        $this->ensureApplicationAccess($request, $leaveApplication);

        if (! in_array($leaveApplication->status, [
            LeaveApplication::STATUS_PENDING,
            LeaveApplication::STATUS_APPROVED,
        ], true)) {
            throw ValidationException::withMessages([
                'status' => 'Only pending or approved applications can be cancelled.',
            ]);
        }

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $leaveApplication->update([
            'status' => LeaveApplication::STATUS_CANCELLED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'] ?? null,
            'payroll_review_status' => LeaveApplication::PAYROLL_NOT_REQUIRED,
        ]);

        return redirect()
            ->route('leave.applications.show', $leaveApplication)
            ->with(
                'success',
                'Leave application cancelled. Please verify any related payroll separately.'
            );
    }

    /**
     * Display approved unpaid leave awaiting payroll review.
     */
    public function payrollReviewIndex(Request $request): View
    {
        $this->authorizePermission('leave-applications.payroll-review.view');

        $applications = $this->accessibleApplications($request)
            ->with(['employee', 'leaveType', 'reviewer'])
            ->where('status', LeaveApplication::STATUS_APPROVED)
            ->where('is_unpaid', true)
            ->where(
                'payroll_review_status',
                LeaveApplication::PAYROLL_PENDING
            )
            ->orderBy('start_date')
            ->paginate(15)
            ->withQueryString();

        return view(
            'leave-applications.payroll-review',
            compact('applications')
        );
    }

    /**
     * Record payroll review without applying an automatic deduction.
     */
    public function payrollReview(
        Request $request,
        LeaveApplication $leaveApplication
    ): RedirectResponse {
        $this->authorizePermission('leave-applications.payroll-review');
        $this->ensureApplicationAccess($request, $leaveApplication);

        $validated = $request->validate([
            'payroll_review_notes' => ['required', 'string', 'max:5000'],
        ]);

        if (
            ! $leaveApplication->isApproved()
            || ! $leaveApplication->is_unpaid
            || $leaveApplication->payroll_review_status
                !== LeaveApplication::PAYROLL_PENDING
        ) {
            throw ValidationException::withMessages([
                'payroll_review_status' => 'This application is not awaiting payroll review.',
            ]);
        }

        $leaveApplication->update([
            'payroll_review_status' => LeaveApplication::PAYROLL_REVIEWED,
            'payroll_reviewed_by' => $request->user()->id,
            'payroll_reviewed_at' => now(),
            'payroll_review_notes' => $validated['payroll_review_notes'],
        ]);

        return redirect()
            ->route('leave.applications.show', $leaveApplication)
            ->with(
                'success',
                'Payroll review recorded. No salary deduction was applied automatically.'
            );
    }

    private function accessibleApplications(Request $request): Builder
    {
        $query = LeaveApplication::query();

        if (! $request->user()->isSuperAdmin()) {
            $this->ensureCompanyIsConfigured();

            $query->where('company_id', $request->user()->company_id);
        }

        return $query;
    }

    private function accessibleEmployees(Request $request): Builder
    {
        $query = Employee::query();

        if (! $request->user()->isSuperAdmin()) {
            $this->ensureCompanyIsConfigured();

            $query->where('company_id', $request->user()->company_id);
        }

        return $query;
    }

    private function accessibleLeaveTypes(Request $request): Builder
    {
        $query = LeaveType::query();

        if (! $request->user()->isSuperAdmin()) {
            $this->ensureCompanyIsConfigured();

            $query->where('company_id', $request->user()->company_id);
        }

        return $query;
    }

    private function authorizePermission(string $permission): void
    {
        $user = request()->user();

        abort_unless(
            $user && $user->hasPermission($permission),
            403,
            'You are not authorized to perform this leave application action.'
        );
    }

    private function ensureCompanyIsConfigured(): void
    {
        abort_unless(
            request()->user()?->company_id,
            403,
            'Your account must be assigned to a company before managing leave applications.'
        );
    }

    private function ensureEmployeeAccess(
        Request $request,
        Employee $employee
    ): void {
        if ($request->user()->isSuperAdmin()) {
            return;
        }

        $this->ensureCompanyIsConfigured();

        abort_unless(
            $employee->company_id !== null
                && (int) $employee->company_id
                    === (int) $request->user()->company_id,
            403,
            'You are not authorized to access this employee.'
        );
    }

    private function ensureLeaveTypeAccess(
        Request $request,
        LeaveType $leaveType
    ): void {
        if ($request->user()->isSuperAdmin()) {
            return;
        }

        $this->ensureCompanyIsConfigured();

        abort_unless(
            $leaveType->company_id !== null
                && (int) $leaveType->company_id
                    === (int) $request->user()->company_id,
            403,
            'You are not authorized to access this leave type.'
        );
    }

    private function ensureApplicationAccess(
        Request $request,
        LeaveApplication $leaveApplication
    ): void {
        if ($request->user()->isSuperAdmin()) {
            return;
        }

        $this->ensureCompanyIsConfigured();

        abort_unless(
            $leaveApplication->company_id !== null
                && (int) $leaveApplication->company_id
                    === (int) $request->user()->company_id,
            403,
            'You are not authorized to access this leave application.'
        );
    }

    private function ensureCompatibleCompany(
        Employee $employee,
        LeaveType $leaveType
    ): void {
        if (
            $employee->company_id !== null
            && $leaveType->company_id !== null
            && (int) $employee->company_id
                !== (int) $leaveType->company_id
        ) {
            throw ValidationException::withMessages([
                'leave_type_id' => 'The employee and leave type must belong to the same company.',
            ]);
        }
    }

    private function resolveCompatibleCompanyId(
        Employee $employee,
        LeaveType $leaveType
    ): ?int {
        $this->ensureCompatibleCompany($employee, $leaveType);

        return $employee->company_id ?? $leaveType->company_id;
    }

    private function ensureNoOverlappingApplication(
        Employee $employee,
        string $startDate,
        string $endDate,
        ?int $ignoreId = null
    ): void {
        $overlap = LeaveApplication::query()
            ->where('employee_id', $employee->id)
            ->whereIn('status', [
                LeaveApplication::STATUS_PENDING,
                LeaveApplication::STATUS_APPROVED,
            ])
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->when(
                $ignoreId,
                fn (Builder $query) => $query->whereKeyNot($ignoreId)
            )
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_date' => 'This employee already has a pending or approved leave application that overlaps these dates.',
            ]);
        }
    }
}