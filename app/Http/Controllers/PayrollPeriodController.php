<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePayrollPeriodRequest;
use App\Http\Requests\UpdatePayrollPeriodRequest;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Services\Payroll\PayrollApprovalService;
use App\Services\Payroll\PayrollProcessingService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PayrollPeriodController extends Controller
{
    public function __construct(
        protected PayrollProcessingService $payrollProcessingService,
        protected PayrollApprovalService $payrollApprovalService
    ) {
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

    protected function ensurePeriodBelongsToCompany(
        PayrollPeriod $payrollPeriod
    ): void {
        if ((int) $payrollPeriod->company_id !== $this->companyId()) {
            abort(404, 'Payroll period not found.');
        }
    }

    protected function findCompanyPeriod(int $periodId): PayrollPeriod
    {
        return PayrollPeriod::query()
            ->where('company_id', $this->companyId())
            ->findOrFail($periodId);
    }

    protected function lockedCompanyPeriod(int $periodId): PayrollPeriod
    {
        return PayrollPeriod::query()
            ->where('company_id', $this->companyId())
            ->whereKey($periodId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $companyId = $this->companyId();

        $query = PayrollPeriod::query()
            ->where('company_id', $companyId);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate(
                'start_date',
                '>=',
                $request->input('start_date')
            );
        }

        if ($request->filled('end_date')) {
            $query->whereDate(
                'end_date',
                '<=',
                $request->input('end_date')
            );
        }

        $payrollPeriods = $query
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $statisticsQuery = fn () => PayrollPeriod::query()
            ->where('company_id', $companyId);

        $statistics = [
            'total' => $statisticsQuery()->count(),

            'open' => $statisticsQuery()
                ->where('status', PayrollPeriod::STATUS_OPEN)
                ->count(),

            'processing' => $statisticsQuery()
                ->where('status', PayrollPeriod::STATUS_PROCESSING)
                ->count(),

            'processed' => $statisticsQuery()
                ->where('status', PayrollPeriod::STATUS_PROCESSED)
                ->count(),

            'approved' => $statisticsQuery()
                ->where('status', PayrollPeriod::STATUS_APPROVED)
                ->count(),

            'paid' => $statisticsQuery()
                ->where('status', PayrollPeriod::STATUS_PAID)
                ->count(),

            'closed' => $statisticsQuery()
                ->where('status', PayrollPeriod::STATUS_CLOSED)
                ->count(),
        ];

        $statuses = PayrollPeriod::statuses();

        return view(
            'payroll-periods.index',
            compact('payrollPeriods', 'statistics', 'statuses')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        $this->companyId();

        $statuses = PayrollPeriod::statuses();

        return view(
            'payroll-periods.create',
            compact('statuses')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(
        StorePayrollPeriodRequest $request
    ): RedirectResponse {
        $companyId = $this->companyId();

        $data = $request->validated();

        $data['company_id'] = $companyId;
        $data['status'] = PayrollPeriod::STATUS_OPEN;

        $startDate = $data['start_date'] ?? null;
        $endDate = $data['end_date'] ?? null;

        if (! $startDate || ! $endDate) {
            throw ValidationException::withMessages([
                'start_date' => 'A valid payroll period start and end date are required.',
            ]);
        }

        if (strtotime($endDate) < strtotime($startDate)) {
            throw ValidationException::withMessages([
                'end_date' => 'The payroll period end date cannot be before its start date.',
            ]);
        }

        /*
         * Normalize the supplied code.
         * If no code is supplied, generate one from the start month.
         */
        $code = ! empty($data['code'])
            ? strtoupper(trim((string) $data['code']))
            : 'PAY-' . date('Y-m', strtotime($startDate));

        if ($code === '') {
            throw ValidationException::withMessages([
                'code' => 'A valid payroll period code is required.',
            ]);
        }

        $data['code'] = $code;

        try {
            $payrollPeriod = DB::transaction(function () use (
                $companyId,
                $data,
                $startDate,
                $endDate,
                $code
            ): PayrollPeriod {

                /*
                 * Prevent duplicate codes within this company.
                 *
                 * Do not automatically append -2 or -3.
                 * A duplicate monthly period must be rejected.
                 */
                $duplicateCode = PayrollPeriod::query()
                    ->where('company_id', $companyId)
                    ->where('code', $code)
                    ->lockForUpdate()
                    ->exists();

                if ($duplicateCode) {
                    throw ValidationException::withMessages([
                        'code' =>
                            'A payroll period with this code already exists in your company. Open the existing period instead of creating another one.',
                    ]);
                }

                /*
                 * Prevent overlapping payroll periods.
                 *
                 * Example:
                 * Existing: 01 May - 31 May
                 * New:      15 May - 15 June
                 *
                 * This must be rejected.
                 */
                $overlappingPeriod = PayrollPeriod::query()
                    ->where('company_id', $companyId)
                    ->whereDate('start_date', '<=', $endDate)
                    ->whereDate('end_date', '>=', $startDate)
                    ->lockForUpdate()
                    ->exists();

                if ($overlappingPeriod) {
                    throw ValidationException::withMessages([
                        'start_date' =>
                            'These dates overlap an existing payroll period in your company. Open the existing period or choose a different date range.',
                    ]);
                }

                return PayrollPeriod::create($data);
            });

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('success', 'Payroll period created successfully.');

        } catch (ValidationException $e) {
            throw $e;

        } catch (QueryException $e) {
            report($e);

            /*
             * This also protects against a database unique-index
             * collision, including the old global code index.
             */
            if ($this->isUniqueConstraintViolation($e)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'This payroll period code is already registered. Please open the existing period or use a valid unused code.'
                    );
            }

            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Show
    |--------------------------------------------------------------------------
    */

    public function show(PayrollPeriod $payrollPeriod): View
    {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        $summary = [
            'employees' => 0,
            'gross_pay' => 0.00,
            'deductions' => 0.00,
            'net_pay' => 0.00,
        ];

        $payrollRun = $this->findActiveRun($payrollPeriod);

        if ($payrollRun) {
            $items = $payrollRun->payrollRunItems()->get();

            $summary = [
                'employees' => (int) (
                    $payrollRun->employee_count ?? $items->count()
                ),

                'gross_pay' => (float) (
                    $payrollRun->gross_pay ?? $items->sum('gross_pay')
                ),

                'deductions' => (float) (
                    $payrollRun->total_deductions
                    ?? $items->sum('total_deductions')
                ),

                'net_pay' => (float) (
                    $payrollRun->net_pay ?? $items->sum('net_pay')
                ),
            ];

            if (
                $summary['employees'] === 0
                && $items->isNotEmpty()
            ) {
                $summary['employees'] = $items->count();
            }
        }

        return view(
            'payroll-periods.show',
            compact('payrollPeriod', 'summary', 'payrollRun')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */

    public function edit(PayrollPeriod $payrollPeriod): View
    {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        if (! $payrollPeriod->isEditable()) {
            abort(403, 'Only open payroll periods can be edited.');
        }

        $statuses = PayrollPeriod::statuses();

        return view(
            'payroll-periods.edit',
            compact('payrollPeriod', 'statuses')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        UpdatePayrollPeriodRequest $request,
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        if (! $payrollPeriod->isEditable()) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', 'Only open payroll periods can be edited.');
        }

        $companyId = $this->companyId();
        $data = $request->validated();

        if (empty($data['code'])) {
            $data['code'] = $payrollPeriod->code;
        } else {
            $data['code'] = strtoupper(trim($data['code']));
        }

        $duplicateCode = PayrollPeriod::query()
            ->where('company_id', $companyId)
            ->where('code', $data['code'])
            ->where('id', '!=', $payrollPeriod->id)
            ->exists();

        if ($duplicateCode) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'This payroll period code is already in use. Please use a different code.'
                );
        }

        /*
         * Check for overlapping dates, excluding this period.
         */
        if (! empty($data['start_date']) && ! empty($data['end_date'])) {
            if (
                strtotime($data['end_date'])
                < strtotime($data['start_date'])
            ) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'The payroll period end date cannot be before its start date.'
                    );
            }

            $overlappingPeriod = PayrollPeriod::query()
                ->where('company_id', $companyId)
                ->where('id', '!=', $payrollPeriod->id)
                ->whereDate('start_date', '<=', $data['end_date'])
                ->whereDate('end_date', '>=', $data['start_date'])
                ->exists();

            if ($overlappingPeriod) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with(
                        'error',
                        'These dates overlap another payroll period in your company.'
                    );
            }
        }

        unset($data['status'], $data['company_id']);

        $payrollPeriod->update($data);

        return redirect()
            ->route('payroll-periods.show', $payrollPeriod)
            ->with('success', 'Payroll period updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */

    public function destroy(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        if (! $payrollPeriod->isDeletable()) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'Only open payroll periods that have not been processed can be deleted.'
                );
        }

        $hasPayrollRuns = PayrollRun::query()
            ->where('company_id', $this->companyId())
            ->where('payroll_period_id', $payrollPeriod->id)
            ->exists();

        if ($hasPayrollRuns) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'This payroll period cannot be deleted because a payroll run already exists.'
                );
        }

        $payrollPeriod->delete();

        return redirect()
            ->route('payroll-periods.index')
            ->with('success', 'Payroll period deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Process Payroll
    |--------------------------------------------------------------------------
    */

    public function process(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        try {
            $result = DB::transaction(function () use (
                $payrollPeriod
            ): array {
                $lockedPeriod = $this->lockedCompanyPeriod(
                    $payrollPeriod->id
                );

                $existingRun = $this->findActiveRunForUpdate(
                    $lockedPeriod
                );

                if ($existingRun) {
                    return [
                        'run' => $existingRun,
                        'created' => false,
                        'message' => $this->existingRunMessage(
                            $existingRun
                        ),
                    ];
                }

                if (
                    $lockedPeriod->status
                    !== PayrollPeriod::STATUS_OPEN
                ) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only an open payroll period without an existing payroll run can be processed.',
                    ]);
                }

                $payrollRun = PayrollRun::create([
                    'company_id' => $this->companyId(),

                    'payroll_period_id' => $lockedPeriod->id,

                    'run_number' => PayrollRun::generateRunNumber(
                        $lockedPeriod
                    ),

                    'status' => PayrollRun::STATUS_DRAFT,

                    'employee_count' => 0,
                    'gross_pay' => 0.00,
                    'total_deductions' => 0.00,
                    'net_pay' => 0.00,
                    'employer_contributions' => 0.00,
                    'nita_levy' => 0.00,
                    'total_payroll_cost' => 0.00,

                    'created_by' => auth()->id(),

                    'notes' =>
                        'Payroll run created from payroll period processing.',

                    'error_message' => null,
                ]);

                $lockedPeriod->update([
                    'status' => PayrollPeriod::STATUS_PROCESSING,
                ]);

                $processedRun = $this->payrollProcessingService
                    ->process($payrollRun);

                if (
                    ! $processedRun
                    || $processedRun->status
                        !== PayrollRun::STATUS_PROCESSED
                ) {
                    throw ValidationException::withMessages([
                        'payroll_run' =>
                            'Payroll processing did not complete successfully. Check the payroll run and resolve any calculation errors.',
                    ]);
                }

                $lockedPeriod->update([
                    'status' => PayrollPeriod::STATUS_PROCESSED,
                ]);

                return [
                    'run' => $processedRun,
                    'created' => true,
                    'message' => null,
                ];
            });

            $payrollPeriod->refresh();

            $payrollRun = $result['run'];

            if (! $result['created']) {
                return redirect()
                    ->route('payroll-periods.show', $payrollPeriod)
                    ->with('info', $result['message'])
                    ->with(
                        'payroll_run_url',
                        route('payroll-runs.show', $payrollRun)
                    );
            }

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'success',
                    'Payroll calculations completed successfully for '
                    . (int) $payrollRun->employee_count
                    . ' employee(s). Open the payroll run to review the results.'
                )
                ->with(
                    'payroll_run_url',
                    route('payroll-runs.show', $payrollRun)
                );
        } catch (ValidationException $e) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', $this->validationExceptionMessage($e));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'Payroll processing failed. Check storage/logs/laravel.log for technical details.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Mark Processed
    |--------------------------------------------------------------------------
    */

    public function markProcessed(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        try {
            DB::transaction(function () use ($payrollPeriod) {
                $period = $this->lockedCompanyPeriod(
                    $payrollPeriod->id
                );

                if (
                    $period->status !== PayrollPeriod::STATUS_PROCESSING
                ) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only periods currently being processed can be marked as processed.',
                    ]);
                }

                $run = $this->companyRunsForPeriod($period)
                    ->where('status', PayrollRun::STATUS_PROCESSED)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if (! $run) {
                    throw ValidationException::withMessages([
                        'payroll_run' =>
                            'No successfully processed payroll run exists for this period.',
                    ]);
                }

                $period->update([
                    'status' => PayrollPeriod::STATUS_PROCESSED,
                ]);
            });

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'success',
                    'Payroll period marked as processed. Review the payroll run before approval.'
                );
        } catch (ValidationException $e) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', $this->validationExceptionMessage($e));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'The period could not be marked as processed. Check the application log.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Approve Payroll
    |--------------------------------------------------------------------------
    */

    public function approve(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        try {
            $payrollRun = DB::transaction(function () use (
                $payrollPeriod
            ): PayrollRun {
                $period = $this->lockedCompanyPeriod(
                    $payrollPeriod->id
                );

                if (
                    $period->status !== PayrollPeriod::STATUS_PROCESSED
                ) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only processed payroll periods can be approved.',
                    ]);
                }

                $run = $this->companyRunsForPeriod($period)
                    ->where('status', PayrollRun::STATUS_REVIEWED)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if (! $run) {
                    throw ValidationException::withMessages([
                        'payroll_run' =>
                            'Review the payroll run first. The run must have Reviewed status before approval.',
                    ]);
                }

                $this->payrollApprovalService->approve(
                    $run,
                    auth()->id()
                );

                $run->refresh();

                if ($run->status !== PayrollRun::STATUS_APPROVED) {
                    throw ValidationException::withMessages([
                        'payroll_run' =>
                            'The approval service did not place the payroll run into Approved status.',
                    ]);
                }

                $period->update([
                    'status' => PayrollPeriod::STATUS_APPROVED,
                ]);

                return $run;
            });

            $payrollPeriod->refresh();

            return redirect()
                ->route('payroll-runs.show', $payrollRun)
                ->with(
                    'success',
                    'Payroll approved successfully. Post the approved payroll run before recording payment.'
                );
        } catch (ValidationException $e) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', $this->validationExceptionMessage($e));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'Payroll approval failed. Check the payroll run and application log.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Mark Paid
    |--------------------------------------------------------------------------
    */

    public function markPaid(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        try {
            $recoveredOpenPeriod = DB::transaction(function () use (
                $payrollPeriod
            ): bool {
                $period = $this->lockedCompanyPeriod(
                    $payrollPeriod->id
                );

                $run = $this->companyRunsForPeriod($period)
                    ->where('status', PayrollRun::STATUS_POSTED)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if (! $run || ! $run->posted_at) {
                    throw ValidationException::withMessages([
                        'payroll_run' =>
                            'A successfully posted payroll run with a posting timestamp is required before this period can be marked as paid.',
                    ]);
                }

                $isApproved = $period->status
                    === PayrollPeriod::STATUS_APPROVED;

                $isOpenWithPostedRun = $period->status
                    === PayrollPeriod::STATUS_OPEN;

                if (! $isApproved && ! $isOpenWithPostedRun) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only an approved period, or an open period with an already-posted payroll run, can be marked as paid.',
                    ]);
                }

                $period->update([
                    'status' => PayrollPeriod::STATUS_PAID,
                ]);

                return $isOpenWithPostedRun;
            });

            $message = $recoveredOpenPeriod
                ? 'The posted payroll period has been moved from Open to Paid. Confirm that employee payments were completed and retain the payment records before closing the period.'
                : 'The payroll period is marked as paid. Ensure actual employee payments were completed and retain the payment records before closing the period.';

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('success', $message);
        } catch (ValidationException $e) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', $this->validationExceptionMessage($e));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'The period could not be marked as paid. Check the application log.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Close Payroll Period
    |--------------------------------------------------------------------------
    */

    public function close(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        try {
            DB::transaction(function () use ($payrollPeriod) {
                $period = $this->lockedCompanyPeriod(
                    $payrollPeriod->id
                );

                if ($period->status !== PayrollPeriod::STATUS_PAID) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only paid payroll periods can be closed.',
                    ]);
                }

                $run = $this->companyRunsForPeriod($period)
                    ->where('status', PayrollRun::STATUS_POSTED)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if (! $run || ! $run->posted_at) {
                    throw ValidationException::withMessages([
                        'payroll_run' =>
                            'This period cannot be closed without a successfully posted payroll run.',
                    ]);
                }

                $period->update([
                    'status' => PayrollPeriod::STATUS_CLOSED,
                ]);
            });

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'success',
                    'Payroll period closed successfully and is now locked.'
                );
        } catch (ValidationException $e) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', $this->validationExceptionMessage($e));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'The payroll period could not be closed. Check the application log.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Reopen Payroll Period
    |--------------------------------------------------------------------------
    */

    public function reopen(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        $this->ensurePeriodBelongsToCompany($payrollPeriod);

        try {
            DB::transaction(function () use ($payrollPeriod) {
                $period = $this->lockedCompanyPeriod(
                    $payrollPeriod->id
                );

                if ($period->status === PayrollPeriod::STATUS_PAID) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'A paid payroll period cannot be reopened.',
                    ]);
                }

                $allowedStatuses = [
                    PayrollPeriod::STATUS_CLOSED,
                    PayrollPeriod::STATUS_APPROVED,
                    PayrollPeriod::STATUS_PROCESSED,
                    PayrollPeriod::STATUS_PROCESSING,
                ];

                if (! in_array($period->status, $allowedStatuses, true)) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'This payroll period cannot be reopened from its current status.',
                    ]);
                }

                $postedRunExists = $this->companyRunsForPeriod($period)
                    ->where('status', PayrollRun::STATUS_POSTED)
                    ->lockForUpdate()
                    ->exists();

                if ($postedRunExists) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'This period has a posted payroll run. Posted payroll cannot be reopened through the standard workflow; use a controlled correction or reversal process.',
                    ]);
                }

                $period->update([
                    'status' => PayrollPeriod::STATUS_OPEN,
                ]);
            });

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'success',
                    'Payroll period reopened successfully. Verify the payroll data before processing it again.'
                );
        } catch (ValidationException $e) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', $this->validationExceptionMessage($e));
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'The payroll period could not be reopened. Check the application log.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function companyRunsForPeriod(
        PayrollPeriod $payrollPeriod
    ) {
        return PayrollRun::query()
            ->where('company_id', $this->companyId())
            ->where('payroll_period_id', $payrollPeriod->id);
    }

    private function findActiveRun(
        PayrollPeriod $payrollPeriod
    ): ?PayrollRun {
        return $this->companyRunsForPeriod($payrollPeriod)
            ->where('status', '!=', PayrollRun::STATUS_CANCELLED)
            ->latest('id')
            ->first();
    }

    private function findActiveRunForUpdate(
        PayrollPeriod $payrollPeriod
    ): ?PayrollRun {
        return $this->companyRunsForPeriod($payrollPeriod)
            ->where('status', '!=', PayrollRun::STATUS_CANCELLED)
            ->latest('id')
            ->lockForUpdate()
            ->first();
    }

    private function existingRunMessage(
        PayrollRun $payrollRun
    ): string {
        if ($payrollRun->status === PayrollRun::STATUS_POSTED) {
            return 'Payroll run '
                . $payrollRun->run_number
                . ' has already been posted. It has been preserved and will not be recalculated. Use the payroll run page to review its posted details.';
        }

        return 'Payroll run '
            . $payrollRun->run_number
            . ' already exists with status '
            . $payrollRun->status
            . '. No duplicate run was created. Open the existing run to continue the appropriate workflow step.';
    }

    /**
     * Identify MySQL duplicate-key errors.
     */
    private function isUniqueConstraintViolation(
        QueryException $exception
    ): bool {
        return (int) ($exception->errorInfo[1] ?? 0) === 1062;
    }

    private function validationExceptionMessage(
        ValidationException $exception
    ): string {
        $flattened = [];

        foreach ($exception->errors() as $fieldMessages) {
            foreach ($fieldMessages as $message) {
                $flattened[] = $message;
            }
        }

        if (empty($flattened)) {
            return 'The payroll workflow could not be completed.';
        }

        return implode(' ', $flattened);
    }
}
