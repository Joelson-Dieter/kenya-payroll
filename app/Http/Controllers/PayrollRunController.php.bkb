<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Services\Payroll\PayrollApprovalService;
use App\Services\Payroll\PayrollProcessingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollRunController extends Controller
{
    protected PayrollProcessingService $payrollProcessingService;

    protected PayrollApprovalService $payrollApprovalService;

    public function __construct(
        PayrollProcessingService $payrollProcessingService,
        PayrollApprovalService $payrollApprovalService
    ) {
        $this->payrollProcessingService = $payrollProcessingService;
        $this->payrollApprovalService = $payrollApprovalService;
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    /**
     * Display payroll runs and calculate summary statistics.
     */
    public function index(Request $request): View
    {
        $stats = [
            'total' => PayrollRun::query()->count(),

            'draft' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_DRAFT)
                ->count(),

            'processing' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_PROCESSING)
                ->count(),

            'processed' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_PROCESSED)
                ->count(),

            'reviewed' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_REVIEWED)
                ->count(),

            'approved' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_APPROVED)
                ->count(),

            'posted' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_POSTED)
                ->count(),

            'cancelled' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_CANCELLED)
                ->count(),

            'gross_pay' => (float) PayrollRun::query()
                ->sum('gross_pay'),

            'net_pay' => (float) PayrollRun::query()
                ->sum('net_pay'),

            'total_deductions' => (float) PayrollRun::query()
                ->sum('total_deductions'),
        ];

        $query = PayrollRun::query()
            ->with('payrollPeriod')
            ->latest('id');

        if ($request->filled('payroll_period_id')) {
            $query->where(
                'payroll_period_id',
                $request->integer('payroll_period_id')
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->string('status')->toString()
            );
        }

        if ($request->filled('search')) {
            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery
                    ->where('run_number', 'like', "%{$search}%")
                    ->orWhereHas(
                        'payrollPeriod',
                        function ($periodQuery) use ($search) {
                            $periodQuery
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        }
                    );
            });
        }

        if ($request->filled('from')) {
            $query->whereHas(
                'payrollPeriod',
                function ($periodQuery) use ($request) {
                    $periodQuery->whereDate(
                        'start_date',
                        '>=',
                        $request->input('from')
                    );
                }
            );
        }

        if ($request->filled('to')) {
            $query->whereHas(
                'payrollPeriod',
                function ($periodQuery) use ($request) {
                    $periodQuery->whereDate(
                        'start_date',
                        '<=',
                        $request->input('to')
                    );
                }
            );
        }

        $payrollRuns = $query
            ->paginate(15)
            ->withQueryString();

        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('start_date')
            ->get();

        $statuses = [
            PayrollRun::STATUS_DRAFT,
            PayrollRun::STATUS_PROCESSING,
            PayrollRun::STATUS_PROCESSED,
            PayrollRun::STATUS_REVIEWED,
            PayrollRun::STATUS_APPROVED,
            PayrollRun::STATUS_POSTED,
            PayrollRun::STATUS_CANCELLED,
        ];

        return view(
            'payroll-runs.index',
            compact(
                'payrollRuns',
                'payrollPeriods',
                'statuses',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Approval Queue
    |--------------------------------------------------------------------------
    */

    /**
     * Display payrolls awaiting workflow action.
     *
     * Posted payrolls are excluded from the default queue but can
     * be viewed using the Posted status filter.
     */
    public function approvals(Request $request): View
    {
        // These statuses appear in the default approval queue.
        $statuses = [
            PayrollRun::STATUS_PROCESSED,
            PayrollRun::STATUS_REVIEWED,
            PayrollRun::STATUS_APPROVED,
        ];

        // Posted is available as a filter but is not a pending action.
        $filterStatuses = [
            ...$statuses,
            PayrollRun::STATUS_POSTED,
        ];

        // Statistics are independent of the selected filters.
        $stats = [
            'processed' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_PROCESSED)
                ->count(),

            'reviewed' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_REVIEWED)
                ->count(),

            'approved' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_APPROVED)
                ->count(),

            'posted' => PayrollRun::query()
                ->where('status', PayrollRun::STATUS_POSTED)
                ->count(),
        ];

        $query = PayrollRun::query()
            ->with('payrollPeriod')
            ->latest('id');

        if ($request->filled('search')) {
            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(function ($searchQuery) use ($search) {
                $searchQuery
                    ->where('run_number', 'like', "%{$search}%")
                    ->orWhereHas(
                        'payrollPeriod',
                        function ($periodQuery) use ($search) {
                            $periodQuery
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        }
                    );
            });
        }

        if ($request->filled('status')) {
            $selectedStatus = $request
                ->string('status')
                ->toString();

            if (in_array($selectedStatus, $filterStatuses, true)) {
                $query->where('status', $selectedStatus);
            } else {
                // Ignore invalid status values and use the default queue.
                $query->whereIn('status', $statuses);
            }
        } else {
            // Exclude posted payrolls from the default approval queue.
            $query->whereIn('status', $statuses);
        }

        $payrollRuns = $query
            ->paginate(15)
            ->withQueryString();

        return view(
            'payroll-approvals.index',
            compact(
                'payrollRuns',
                'stats',
                'statuses',
                'filterStatuses'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('start_date')
            ->get();

        return view(
            'payroll-runs.create',
            compact('payrollPeriods')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payroll_period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],
            'run_number' => [
                'nullable',
                'string',
                'max:100',
                'unique:payroll_runs,run_number',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $period = PayrollPeriod::query()->findOrFail(
            $validated['payroll_period_id']
        );

        if ($period->isClosed()) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_period_id' =>
                        'The payroll period is closed and cannot be used for a new payroll run.',
                ]);
        }

        if ($period->isPaid()) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_period_id' =>
                        'The payroll period has already been paid.',
                ]);
        }

        if ($period->isApproved()) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_period_id' =>
                        'The payroll period has already been approved.',
                ]);
        }

        $runNumber = $validated['run_number']
            ?? $this->generateRunNumber($period);

        $payrollRun = PayrollRun::query()->create([
            'payroll_period_id' => $period->id,
            'run_number' => $runNumber,
            'status' => PayrollRun::STATUS_DRAFT,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('payroll-runs.show', $payrollRun)
            ->with('success', 'Payroll run created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show
    |--------------------------------------------------------------------------
    */

    public function show(PayrollRun $payrollRun): View
    {
        $payrollRun->load([
            'payrollPeriod',
            'payrollRunItems' => function ($query) {
                $query->orderBy('employee_number');
            },
            'createdBy',
            'reviewedBy',
            'approvedBy',
            'postedBy',
            'cancelledBy',
        ]);

        $payrollPeriod = $payrollRun->payrollPeriod;

        $items = $payrollRun->payrollRunItems;

        $itemStats = [
            'total' => $items->count(),

            'payable' => $items
                ->where('is_payable', true)
                ->count(),

            'excluded' => $items
                ->where('status', 'excluded')
                ->count(),

            'calculated' => $items
                ->whereIn('status', [
                    'calculated',
                    'reviewed',
                    'approved',
                    'posted',
                ])
                ->count(),

            'pending' => $items
                ->where('status', 'pending')
                ->count(),

            'reviewed' => $items
                ->where('status', 'reviewed')
                ->count(),

            'approved' => $items
                ->where('status', 'approved')
                ->count(),

            'posted' => $items
                ->where('status', 'posted')
                ->count(),
        ];

        return view(
            'payroll-runs.show',
            compact(
                'payrollRun',
                'payrollPeriod',
                'items',
                'itemStats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(PayrollRun $payrollRun): View
    {
        $payrollRun->load('payrollPeriod');

        if (
            ! $payrollRun->canProcess()
            && ! $payrollRun->canRecalculate()
        ) {
            abort(
                403,
                'This payroll run cannot be edited in its current status.'
            );
        }

        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('start_date')
            ->get();

        return view(
            'payroll-runs.edit',
            compact('payrollRun', 'payrollPeriods')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        PayrollRun $payrollRun
    ): RedirectResponse {
        if (
            ! $payrollRun->canProcess()
            && ! $payrollRun->canRecalculate()
        ) {
            return back()->withErrors([
                'payroll_run' =>
                    'This payroll run cannot be updated in its current status.',
            ]);
        }

        $validated = $request->validate([
            'payroll_period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],
            'run_number' => [
                'required',
                'string',
                'max:100',
                'unique:payroll_runs,run_number,' . $payrollRun->id,
            ],
            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $period = PayrollPeriod::query()->findOrFail(
            $validated['payroll_period_id']
        );

        if ($period->isClosed()) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_period_id' =>
                        'The selected payroll period is closed.',
                ]);
        }

        if ($period->isPaid()) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_period_id' =>
                        'The selected payroll period has already been paid.',
                ]);
        }

        if ($period->isApproved()) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_period_id' =>
                        'The selected payroll period has already been approved.',
                ]);
        }

        $payrollRun->update([
            'payroll_period_id' => $period->id,
            'run_number' => $validated['run_number'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('payroll-runs.show', $payrollRun)
            ->with('success', 'Payroll run updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */

    public function destroy(PayrollRun $payrollRun): RedirectResponse
    {
        if (
            ! $payrollRun->canProcess()
            && ! $payrollRun->canRecalculate()
        ) {
            return back()->withErrors([
                'payroll_run' =>
                    'This payroll run cannot be deleted in its current status.',
            ]);
        }

        $payrollRun->payrollRunItems()->delete();

        $payrollRun->delete();

        return redirect()
            ->route('payroll-runs.index')
            ->with('success', 'Payroll run deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Process
    |--------------------------------------------------------------------------
    */

    public function process(PayrollRun $payrollRun): RedirectResponse
    {
        try {
            $this->payrollProcessingService->process($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with(
                    'success',
                    'Payroll run processed successfully. Statutory deductions have been calculated.'
                );
        } catch (\Throwable $exception) {
            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Recalculate
    |--------------------------------------------------------------------------
    */

    public function recalculate(PayrollRun $payrollRun): RedirectResponse
    {
        try {
            $this->payrollProcessingService->process($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with(
                    'success',
                    'Payroll run recalculated successfully. Statutory deductions have been refreshed.'
                );
        } catch (\Throwable $exception) {
            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Review
    |--------------------------------------------------------------------------
    */

    public function review(PayrollRun $payrollRun): RedirectResponse
    {
        try {
            $this->payrollApprovalService->review($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with(
                    'success',
                    'Payroll run marked as reviewed successfully.'
                );
        } catch (\Throwable $exception) {
            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Approve
    |--------------------------------------------------------------------------
    */

    public function approve(PayrollRun $payrollRun): RedirectResponse
    {
        try {
            $this->payrollApprovalService->approve($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with('success', 'Payroll run approved successfully.');
        } catch (\Throwable $exception) {
            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Post
    |--------------------------------------------------------------------------
    */

    public function post(PayrollRun $payrollRun): RedirectResponse
    {
        try {
            $this->payrollApprovalService->post($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with('success', 'Payroll run posted successfully.');
        } catch (\Throwable $exception) {
            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel
    |--------------------------------------------------------------------------
    */

    public function cancel(
        Request $request,
        PayrollRun $payrollRun
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        try {
            $this->payrollApprovalService->cancel(
                $payrollRun,
                $validated['reason']
            );

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with('success', 'Payroll run cancelled successfully.');
        } catch (\Throwable $exception) {
            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Reopen
    |--------------------------------------------------------------------------
    */

    public function reopen(
        Request $request,
        PayrollRun $payrollRun
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        try {
            $this->payrollApprovalService->reopen(
                $payrollRun,
                $validated['reason']
            );

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with('success', 'Payroll run reopened successfully.');
        } catch (\Throwable $exception) {
            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Generate a unique payroll run number.
     */
    protected function generateRunNumber(PayrollPeriod $period): string
    {
        $periodCode = $period->code
            ?? Carbon::parse($period->start_date)->format('Ym');

        $base = 'PAY-' . $periodCode;

        $count = PayrollRun::query()
            ->where('run_number', 'like', $base . '-%')
            ->count();

        return $base . '-' . str_pad(
            (string) ($count + 1),
            3,
            '0',
            STR_PAD_LEFT
        );
    }
}