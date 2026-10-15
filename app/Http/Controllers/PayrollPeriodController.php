<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePayrollPeriodRequest;
use App\Http\Requests\UpdatePayrollPeriodRequest;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Services\Payroll\PayrollApprovalService;
use App\Services\Payroll\PayrollProcessingService;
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
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $query = PayrollPeriod::query();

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

        $statistics = [
            'total' => PayrollPeriod::count(),

            'open' => PayrollPeriod::where(
                'status',
                PayrollPeriod::STATUS_OPEN
            )->count(),

            'processing' => PayrollPeriod::where(
                'status',
                PayrollPeriod::STATUS_PROCESSING
            )->count(),

            'processed' => PayrollPeriod::where(
                'status',
                PayrollPeriod::STATUS_PROCESSED
            )->count(),

            'approved' => PayrollPeriod::where(
                'status',
                PayrollPeriod::STATUS_APPROVED
            )->count(),

            'paid' => PayrollPeriod::where(
                'status',
                PayrollPeriod::STATUS_PAID
            )->count(),

            'closed' => PayrollPeriod::where(
                'status',
                PayrollPeriod::STATUS_CLOSED
            )->count(),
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
        $data = $request->validated();

        $data['status'] = PayrollPeriod::STATUS_OPEN;

        if (empty($data['code'])) {
            $startDate = $data['start_date'] ?? now()->toDateString();

            $baseCode = 'PAY-' . date(
                'Y-m',
                strtotime($startDate)
            );

            $data['code'] = $this->generateUniqueCode($baseCode);
        } else {
            $data['code'] = strtoupper(trim($data['code']));
        }

        if (PayrollPeriod::where('code', $data['code'])->exists()) {
            $data['code'] = $this->generateUniqueCode($data['code']);
        }

        $payrollPeriod = PayrollPeriod::create($data);

        return redirect()
            ->route('payroll-periods.show', $payrollPeriod)
            ->with('success', 'Payroll period created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show
    |--------------------------------------------------------------------------
    */

    public function show(PayrollPeriod $payrollPeriod): View
    {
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
        if (! $payrollPeriod->isEditable()) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with('error', 'Only open payroll periods can be edited.');
        }

        $data = $request->validated();

        if (empty($data['code'])) {
            $data['code'] = $payrollPeriod->code;
        } else {
            $data['code'] = strtoupper(trim($data['code']));
        }

        $duplicateCode = PayrollPeriod::where('code', $data['code'])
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

        unset($data['status']);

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
        if (! $payrollPeriod->isDeletable()) {
            return redirect()
                ->route('payroll-periods.show', $payrollPeriod)
                ->with(
                    'error',
                    'Only open payroll periods that have not been processed can be deleted.'
                );
        }

        $hasPayrollRuns = PayrollRun::where(
            'payroll_period_id',
            $payrollPeriod->id
        )->exists();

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
        try {
            $result = DB::transaction(function () use (
                $payrollPeriod
            ): array {
                $lockedPeriod = PayrollPeriod::whereKey(
                    $payrollPeriod->id
                )->lockForUpdate()->firstOrFail();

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
        try {
            DB::transaction(function () use ($payrollPeriod) {
                $period = PayrollPeriod::whereKey(
                    $payrollPeriod->id
                )->lockForUpdate()->firstOrFail();

                if (
                    $period->status !== PayrollPeriod::STATUS_PROCESSING
                ) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only periods currently being processed can be marked as processed.',
                    ]);
                }

                $run = PayrollRun::where(
                    'payroll_period_id',
                    $period->id
                )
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
        try {
            $payrollRun = DB::transaction(function () use (
                $payrollPeriod
            ): PayrollRun {
                $period = PayrollPeriod::whereKey(
                    $payrollPeriod->id
                )->lockForUpdate()->firstOrFail();

                if (
                    $period->status !== PayrollPeriod::STATUS_PROCESSED
                ) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only processed payroll periods can be approved.',
                    ]);
                }

                $run = PayrollRun::where(
                    'payroll_period_id',
                    $period->id
                )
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
    |
    | Normal workflow:
    | Approved period + posted payroll run -> Paid.
    |
    | Recovery workflow:
    | Open period + already-posted payroll run -> Paid.
    |
    | The recovery case handles a period whose status was not synchronized
    | with an already-posted run. It never recalculates or reposts payroll.
    | Use it only after verifying that employee payments were completed.
    |
    */

    public function markPaid(
        PayrollPeriod $payrollPeriod
    ): RedirectResponse {
        try {
            $recoveredOpenPeriod = DB::transaction(function () use (
                $payrollPeriod
            ): bool {
                $period = PayrollPeriod::whereKey(
                    $payrollPeriod->id
                )->lockForUpdate()->firstOrFail();

                // The run must already be posted. This action never posts it.
                $run = PayrollRun::where(
                    'payroll_period_id',
                    $period->id
                )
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

                // Recovery does not alter the payroll run or its figures.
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
        try {
            DB::transaction(function () use ($payrollPeriod) {
                $period = PayrollPeriod::whereKey(
                    $payrollPeriod->id
                )->lockForUpdate()->firstOrFail();

                if ($period->status !== PayrollPeriod::STATUS_PAID) {
                    throw ValidationException::withMessages([
                        'payroll_period' =>
                            'Only paid payroll periods can be closed.',
                    ]);
                }

                $run = PayrollRun::where(
                    'payroll_period_id',
                    $period->id
                )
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
        try {
            DB::transaction(function () use ($payrollPeriod) {
                $period = PayrollPeriod::whereKey(
                    $payrollPeriod->id
                )->lockForUpdate()->firstOrFail();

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

                $postedRunExists = PayrollRun::where(
                    'payroll_period_id',
                    $period->id
                )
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

    private function findActiveRun(
        PayrollPeriod $payrollPeriod
    ): ?PayrollRun {
        return PayrollRun::where(
            'payroll_period_id',
            $payrollPeriod->id
        )
            ->where('status', '!=', PayrollRun::STATUS_CANCELLED)
            ->latest('id')
            ->first();
    }

    private function findActiveRunForUpdate(
        PayrollPeriod $payrollPeriod
    ): ?PayrollRun {
        return PayrollRun::where(
            'payroll_period_id',
            $payrollPeriod->id
        )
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

    private function generateUniqueCode(string $baseCode): string
    {
        $baseCode = strtoupper(trim($baseCode));

        if (! PayrollPeriod::where('code', $baseCode)->exists()) {
            return $baseCode;
        }

        $counter = 2;

        do {
            $candidate = $baseCode . '-' . $counter;

            $exists = PayrollPeriod::where(
                'code',
                $candidate
            )->exists();

            $counter++;
        } while ($exists);

        return $candidate;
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