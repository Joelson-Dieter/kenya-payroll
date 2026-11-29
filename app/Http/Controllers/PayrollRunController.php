<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePayrollRunRequest;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Services\Payroll\PayrollApprovalService;
use App\Services\Payroll\PayrollProcessingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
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
    | Company Isolation
    |--------------------------------------------------------------------------
    */

    protected function companyId(): int
    {
        $companyId = auth()->user()?->company_id;

        if (! $companyId) {
            abort(403, 'Your account is not linked to a company.');
        }

        return (int) $companyId;
    }

    protected function ensureRunBelongsToCompany(
        PayrollRun $payrollRun
    ): void {
        if ((int) $payrollRun->company_id !== $this->companyId()) {
            abort(404, 'Payroll run not found.');
        }
    }

    protected function findCompanyRun(int $runId): PayrollRun
    {
        return PayrollRun::query()
            ->where('company_id', $this->companyId())
            ->findOrFail($runId);
    }

    protected function findCompanyPeriod(int $periodId): PayrollPeriod
    {
        return PayrollPeriod::query()
            ->where('company_id', $this->companyId())
            ->findOrFail($periodId);
    }

    /**
     * Ensure a period is eligible for a new payroll run.
     */
    protected function ensurePeriodCanStartRun(
        PayrollPeriod $period
    ): void {
        if ($period->isClosed()) {
            abort(422, 'This payroll period is closed and cannot be processed.');
        }

        if ($period->isPaid()) {
            abort(422, 'This payroll period has already been paid.');
        }

        if ($period->isApproved()) {
            abort(422, 'This payroll period has already been approved.');
        }

        if ($period->isProcessing()) {
            abort(422, 'This payroll period is already being processed.');
        }

        if ($period->isProcessed()) {
            abort(
                422,
                'This payroll period has already been processed. Review or recalculate the existing payroll run instead.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $companyId = $this->companyId();

        $stats = [
            'total' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->count(),

            'draft' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_DRAFT)
                ->count(),

            'processing' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_PROCESSING)
                ->count(),

            'processed' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_PROCESSED)
                ->count(),

            'reviewed' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_REVIEWED)
                ->count(),

            'approved' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_APPROVED)
                ->count(),

            'posted' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_POSTED)
                ->count(),

            'cancelled' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_CANCELLED)
                ->count(),

            'gross_pay' => (float) PayrollRun::query()
                ->where('company_id', $companyId)
                ->sum('gross_pay'),

            'net_pay' => (float) PayrollRun::query()
                ->where('company_id', $companyId)
                ->sum('net_pay'),

            'total_deductions' => (float) PayrollRun::query()
                ->where('company_id', $companyId)
                ->sum('total_deductions'),
        ];

        $query = PayrollRun::query()
            ->where('company_id', $companyId)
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
            $search = trim($request->string('search')->toString());

            $query->where(function ($searchQuery) use (
                $search,
                $companyId
            ) {
                $searchQuery
                    ->where('run_number', 'like', "%{$search}%")
                    ->orWhereHas(
                        'payrollPeriod',
                        function ($periodQuery) use (
                            $search,
                            $companyId
                        ) {
                            $periodQuery
                                ->where('company_id', $companyId)
                                ->where(function ($nestedQuery) use ($search) {
                                    $nestedQuery
                                        ->where('name', 'like', "%{$search}%")
                                        ->orWhere('code', 'like', "%{$search}%");
                                });
                        }
                    );
            });
        }

        if ($request->filled('from')) {
            $query->whereHas(
                'payrollPeriod',
                function ($periodQuery) use ($request, $companyId) {
                    $periodQuery
                        ->where('company_id', $companyId)
                        ->whereDate(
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
                function ($periodQuery) use ($request, $companyId) {
                    $periodQuery
                        ->where('company_id', $companyId)
                        ->whereDate(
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
            ->where('company_id', $companyId)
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

    public function approvals(Request $request): View
    {
        $companyId = $this->companyId();

        $statuses = [
            PayrollRun::STATUS_PROCESSED,
            PayrollRun::STATUS_REVIEWED,
            PayrollRun::STATUS_APPROVED,
        ];

        $filterStatuses = [
            ...$statuses,
            PayrollRun::STATUS_POSTED,
        ];

        $stats = [
            'processed' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_PROCESSED)
                ->count(),

            'reviewed' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_REVIEWED)
                ->count(),

            'approved' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_APPROVED)
                ->count(),

            'posted' => PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('status', PayrollRun::STATUS_POSTED)
                ->count(),
        ];

        $query = PayrollRun::query()
            ->where('company_id', $companyId)
            ->with('payrollPeriod')
            ->latest('id');

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function ($searchQuery) use (
                $search,
                $companyId
            ) {
                $searchQuery
                    ->where('run_number', 'like', "%{$search}%")
                    ->orWhereHas(
                        'payrollPeriod',
                        function ($periodQuery) use (
                            $search,
                            $companyId
                        ) {
                            $periodQuery
                                ->where('company_id', $companyId)
                                ->where(function ($nestedQuery) use ($search) {
                                    $nestedQuery
                                        ->where('name', 'like', "%{$search}%")
                                        ->orWhere('code', 'like', "%{$search}%");
                                });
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
                $query->whereIn('status', $statuses);
            }
        } else {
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
            ->where('company_id', $this->companyId())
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

    public function store(
        StorePayrollRunRequest $request
    ): RedirectResponse {
        $companyId = $this->companyId();

        /*
         * StorePayrollRunRequest validates the selected period
         * against the authenticated user's company.
         */
        $validated = $request->validated();

        /*
         * Validate the optional run number separately because
         * the FormRequest currently validates the period and notes.
         */
        $runNumberData = $request->validate([
            'run_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('payroll_runs', 'run_number')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    }),
            ],
        ]);

        $validated = array_merge($validated, $runNumberData);

        try {
            $payrollRun = DB::transaction(function () use (
                $validated,
                $companyId
            ) {
                /*
                 * Lock the period to prevent two concurrent requests
                 * from creating a run for the same period.
                 */
                $period = PayrollPeriod::query()
                    ->where('company_id', $companyId)
                    ->whereKey($validated['payroll_period_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->ensurePeriodCanStartRun($period);

                $runNumber = $validated['run_number']
                    ?? $this->generateRunNumber($period);

                return PayrollRun::query()->create([
                    'company_id' => $companyId,
                    'payroll_period_id' => $period->id,
                    'run_number' => $runNumber,
                    'status' => PayrollRun::STATUS_DRAFT,
                    'notes' => $validated['notes'] ?? null,
                    'created_by' => auth()->id(),
                ]);
            });
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_period_id' => $exception->getMessage(),
                ]);
        }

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
        $this->ensureRunBelongsToCompany($payrollRun);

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
        $this->ensureRunBelongsToCompany($payrollRun);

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
            ->where('company_id', $this->companyId())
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
        $this->ensureRunBelongsToCompany($payrollRun);

        if (
            ! $payrollRun->canProcess()
            && ! $payrollRun->canRecalculate()
        ) {
            return back()->withErrors([
                'payroll_run' =>
                    'This payroll run cannot be updated in its current status.',
            ]);
        }

        $companyId = $this->companyId();

        $validated = $request->validate([
            'payroll_period_id' => [
                'required',
                'integer',
                Rule::exists('payroll_periods', 'id')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    }),
            ],

            'run_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('payroll_runs', 'run_number')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    })
                    ->ignore($payrollRun->id),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        try {
            DB::transaction(function () use (
                $validated,
                $payrollRun,
                $companyId
            ) {
                $lockedRun = PayrollRun::query()
                    ->where('company_id', $companyId)
                    ->whereKey($payrollRun->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    ! $lockedRun->canProcess()
                    && ! $lockedRun->canRecalculate()
                ) {
                    abort(
                        422,
                        'This payroll run can no longer be updated.'
                    );
                }

                $period = PayrollPeriod::query()
                    ->where('company_id', $companyId)
                    ->whereKey($validated['payroll_period_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($period->isClosed()) {
                    abort(422, 'The selected payroll period is closed.');
                }

                if ($period->isPaid()) {
                    abort(422, 'The selected payroll period has already been paid.');
                }

                if ($period->isApproved()) {
                    abort(422, 'The selected payroll period has already been approved.');
                }

                /*
                 * If this is a different period, it must not already
                 * be processing or processed.
                 *
                 * The existing period may already be processed when
                 * editing a run that is eligible for recalculation.
                 */
                $samePeriod = (int) $lockedRun->payroll_period_id
                    === (int) $period->id;

                if (! $samePeriod) {
                    if ($period->isProcessing()) {
                        abort(422, 'The selected payroll period is already being processed.');
                    }

                    if ($period->isProcessed()) {
                        abort(422, 'The selected payroll period has already been processed.');
                    }
                }

                $lockedRun->update([
                    'payroll_period_id' => $period->id,
                    'run_number' => $validated['run_number'],
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'payroll_run' => $exception->getMessage(),
                ]);
        }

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
        $this->ensureRunBelongsToCompany($payrollRun);

        if (
            ! $payrollRun->canProcess()
            && ! $payrollRun->canRecalculate()
        ) {
            return back()->withErrors([
                'payroll_run' =>
                    'This payroll run cannot be deleted in its current status.',
            ]);
        }

        DB::transaction(function () use ($payrollRun) {
            $lockedRun = PayrollRun::query()
                ->where('company_id', $this->companyId())
                ->whereKey($payrollRun->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                ! $lockedRun->canProcess()
                && ! $lockedRun->canRecalculate()
            ) {
                abort(
                    422,
                    'This payroll run can no longer be deleted.'
                );
            }

            $lockedRun->payrollRunItems()->delete();
            $lockedRun->delete();
        });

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
        $this->ensureRunBelongsToCompany($payrollRun);

        try {
            $this->payrollProcessingService->process($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with(
                    'success',
                    'Payroll run processed successfully. Statutory deductions have been calculated.'
                );
        } catch (\Throwable $exception) {
            report($exception);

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
        $this->ensureRunBelongsToCompany($payrollRun);

        try {
            $this->payrollProcessingService->process($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with(
                    'success',
                    'Payroll run recalculated successfully. Statutory deductions have been refreshed.'
                );
        } catch (\Throwable $exception) {
            report($exception);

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
        $this->ensureRunBelongsToCompany($payrollRun);

        try {
            $this->payrollApprovalService->review($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with(
                    'success',
                    'Payroll run marked as reviewed successfully.'
                );
        } catch (\Throwable $exception) {
            report($exception);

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
        $this->ensureRunBelongsToCompany($payrollRun);

        try {
            $this->payrollApprovalService->approve($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with('success', 'Payroll run approved successfully.');
        } catch (\Throwable $exception) {
            report($exception);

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
        $this->ensureRunBelongsToCompany($payrollRun);

        try {
            $this->payrollApprovalService->post($payrollRun);

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with('success', 'Payroll run posted successfully.');
        } catch (\Throwable $exception) {
            report($exception);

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
        $this->ensureRunBelongsToCompany($payrollRun);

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
            report($exception);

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
        $this->ensureRunBelongsToCompany($payrollRun);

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
            report($exception);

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
     * Generate a unique payroll run number within the company.
     */
    protected function generateRunNumber(PayrollPeriod $period): string
    {
        $periodCode = $period->code
            ?: Carbon::parse($period->start_date)->format('Ym');

        $base = 'PAY-' . $periodCode;

        $companyId = $this->companyId();

        $count = PayrollRun::query()
            ->where('company_id', $companyId)
            ->where('run_number', 'like', $base . '-%')
            ->count();

        do {
            $count++;

            $runNumber = $base . '-' . str_pad(
                (string) $count,
                3,
                '0',
                STR_PAD_LEFT
            );

            $exists = PayrollRun::query()
                ->where('company_id', $companyId)
                ->where('run_number', $runNumber)
                ->exists();
        } while ($exists);

        return $runNumber;
    }
}
