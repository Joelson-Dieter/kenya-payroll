<?php

namespace App\Http\Controllers;

use App\Models\MpesaSalaryPayment;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\Payslip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MpesaSalaryPaymentController extends Controller
{
    /**
     * Display payroll runs and M-Pesa payment statistics.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $runs = PayrollRun::query()
            ->with('payrollPeriod')
            ->whereIn('status', [
                PayrollRun::STATUS_APPROVED,
                PayrollRun::STATUS_POSTED,
            ])
            ->withCount('payrollRunItems')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $paymentsQuery = MpesaSalaryPayment::query();

        if (in_array($status, [
            MpesaSalaryPayment::STATUS_PENDING,
            MpesaSalaryPayment::STATUS_PROCESSING,
            MpesaSalaryPayment::STATUS_SUCCESSFUL,
            MpesaSalaryPayment::STATUS_FAILED,
            MpesaSalaryPayment::STATUS_REVERSED,
        ], true)) {
            $paymentsQuery->where('status', $status);
        }

        $payments = $paymentsQuery
            ->with(['employee', 'payrollRun'])
            ->latest()
            ->paginate(15, ['*'], 'payments_page')
            ->withQueryString();

        $statistics = [
            'total' => MpesaSalaryPayment::count(),

            'pending' => MpesaSalaryPayment::where(
                'status',
                MpesaSalaryPayment::STATUS_PENDING
            )->count(),

            'processing' => MpesaSalaryPayment::where(
                'status',
                MpesaSalaryPayment::STATUS_PROCESSING
            )->count(),

            'successful' => MpesaSalaryPayment::where(
                'status',
                MpesaSalaryPayment::STATUS_SUCCESSFUL
            )->count(),

            'failed' => MpesaSalaryPayment::where(
                'status',
                MpesaSalaryPayment::STATUS_FAILED
            )->count(),

            'reversed' => MpesaSalaryPayment::where(
                'status',
                MpesaSalaryPayment::STATUS_REVERSED
            )->count(),

            'successful_amount' => (float) MpesaSalaryPayment::successful()
                ->sum('transfer_amount'),

            'fees' => (float) MpesaSalaryPayment::successful()
                ->sum('fee_amount'),
        ];

        return view('mpesa-payments.index', compact(
            'runs',
            'payments',
            'statistics',
            'status'
        ));
    }

    /**
     * Display the employee payment records for a payroll run.
     */
    public function show(PayrollRun $payrollRun): View
    {
        $payrollRun->load('payrollPeriod');

        $items = $payrollRun->payrollRunItems()
            ->with('employee')
            ->orderBy('employee_name')
            ->get();

        $payments = MpesaSalaryPayment::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->with(['employee', 'payslip', 'createdBy', 'updatedBy'])
            ->orderBy('employee_name')
            ->get()
            ->keyBy('payroll_run_item_id');

        $statistics = [
            'total' => $payments->count(),

            'pending' => $payments->where(
                'status',
                MpesaSalaryPayment::STATUS_PENDING
            )->count(),

            'processing' => $payments->where(
                'status',
                MpesaSalaryPayment::STATUS_PROCESSING
            )->count(),

            'successful' => $payments->where(
                'status',
                MpesaSalaryPayment::STATUS_SUCCESSFUL
            )->count(),

            'failed' => $payments->where(
                'status',
                MpesaSalaryPayment::STATUS_FAILED
            )->count(),

            'reversed' => $payments->where(
                'status',
                MpesaSalaryPayment::STATUS_REVERSED
            )->count(),

            'successful_amount' => (float) $payments
                ->where('status', MpesaSalaryPayment::STATUS_SUCCESSFUL)
                ->sum('transfer_amount'),

            'fees' => (float) $payments
                ->where('status', MpesaSalaryPayment::STATUS_SUCCESSFUL)
                ->sum('fee_amount'),
        ];

        return view('mpesa-payments.show', compact(
            'payrollRun',
            'items',
            'payments',
            'statistics'
        ));
    }

    /**
     * Prepare payment records for eligible employees in a payroll run.
     *
     * This records intended payments only. It does not send money
     * through Safaricom or confirm that a transfer has occurred.
     */
    public function prepare(PayrollRun $payrollRun): RedirectResponse
    {
        if (! in_array($payrollRun->status, [
            PayrollRun::STATUS_APPROVED,
            PayrollRun::STATUS_POSTED,
        ], true)) {
            throw ValidationException::withMessages([
                'payroll_run' => 'Only approved or posted payroll runs can be prepared for payment.',
            ]);
        }

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use (
            $payrollRun,
            &$created,
            &$skipped
        ) {
            $items = $payrollRun->payrollRunItems()
                ->with('employee')
                ->lockForUpdate()
                ->get();

            foreach ($items as $item) {
                if (! $item->isPayable()) {
                    $skipped++;
                    continue;
                }

                if (! in_array($item->status, [
                    PayrollRunItem::STATUS_APPROVED,
                    PayrollRunItem::STATUS_POSTED,
                ], true)) {
                    $skipped++;
                    continue;
                }

                $employee = $item->employee;

                if (! $employee || $employee->payment_method !== 'mpesa') {
                    $skipped++;
                    continue;
                }

                $phone = trim((string) (
                    $employee->mpesa_phone ?: $employee->phone
                ));

                if ($phone === '') {
                    $skipped++;
                    continue;
                }

                if ((float) $item->net_pay <= 0) {
                    $skipped++;
                    continue;
                }

                // Never overwrite an existing payment record.
                $existing = MpesaSalaryPayment::query()
                    ->where('payroll_run_item_id', $item->id)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    $skipped++;
                    continue;
                }

                $payslip = Payslip::query()
                    ->where('payroll_run_item_id', $item->id)
                    ->where('payroll_run_id', $payrollRun->id)
                    ->first();

                MpesaSalaryPayment::create([
                    'payroll_run_id' => $payrollRun->id,
                    'payroll_run_item_id' => $item->id,
                    'payslip_id' => $payslip?->id,
                    'employee_id' => $employee->id,

                    'employee_number' => $item->employee_number
                        ?: $employee->employee_number,

                    'employee_name' => $item->employee_name
                        ?: $employee->full_name,

                    'phone_number' => $phone,

                    'net_pay' => $item->net_pay,
                    'fee_amount' => 0,
                    'fee_payer' => MpesaSalaryPayment::FEE_PAYER_EMPLOYER,
                    'transfer_amount' => round(
                        (float) $item->net_pay,
                        2
                    ),

                    'status' => MpesaSalaryPayment::STATUS_PENDING,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                $created++;
            }
        });

        return redirect()
            ->route('mpesa-payments.show', $payrollRun)
            ->with(
                'success',
                "{$created} payment record(s) created. {$skipped} item(s) skipped because they were ineligible, incomplete, or already had a payment record."
            );
    }

    /**
     * Update the payment phone number and fee allocation.
     *
     * This action does not change the original payroll net salary.
     */
    public function update(
        Request $request,
        MpesaSalaryPayment $mpesaPayment
    ): RedirectResponse {
        $validated = $request->validate([
            'phone_number' => [
                'required',
                'string',
                'max:30',
                'regex:/^\+?[0-9][0-9\s()-]{7,25}$/',
            ],

            'fee_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:100000',
            ],

            'fee_payer' => [
                'required',
                'in:employer,employee',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use (
            $mpesaPayment,
            $validated
        ) {
            $payment = MpesaSalaryPayment::query()
                ->lockForUpdate()
                ->findOrFail($mpesaPayment->id);

            if (! in_array($payment->status, [
                MpesaSalaryPayment::STATUS_PENDING,
                MpesaSalaryPayment::STATUS_FAILED,
            ], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Only pending or failed payments can be edited.',
                ]);
            }

            $fee = round((float) $validated['fee_amount'], 2);
            $netPay = (float) $payment->net_pay;

            if (
                $validated['fee_payer'] === MpesaSalaryPayment::FEE_PAYER_EMPLOYEE
                && $fee > $netPay
            ) {
                throw ValidationException::withMessages([
                    'fee_amount' => 'An employee-borne fee cannot exceed the employee net salary.',
                ]);
            }

            $payment->phone_number = trim($validated['phone_number']);
            $payment->fee_amount = $fee;
            $payment->fee_payer = $validated['fee_payer'];
            $payment->transfer_amount = $payment->calculateTransferAmount();
            $payment->notes = $validated['notes'] ?? null;
            $payment->updated_by = auth()->id();
            $payment->save();
        });

        return redirect()
            ->route('mpesa-payments.show', $mpesaPayment->payroll_run_id)
            ->with('success', 'Payment details updated successfully.');
    }

    /**
     * Mark a payment as processing.
     *
     * Use this when an actual transfer process has been initiated.
     */
    public function markProcessing(
        MpesaSalaryPayment $mpesaPayment
    ): RedirectResponse {
        DB::transaction(function () use ($mpesaPayment) {
            $payment = MpesaSalaryPayment::query()
                ->lockForUpdate()
                ->findOrFail($mpesaPayment->id);

            if (! $payment->canInitiate()) {
                throw ValidationException::withMessages([
                    'status' => 'This payment cannot be initiated from its current status.',
                ]);
            }

            $payment->status = MpesaSalaryPayment::STATUS_PROCESSING;
            $payment->initiated_at = now();
            $payment->failed_at = null;
            $payment->failure_reason = null;
            $payment->updated_by = auth()->id();
            $payment->save();
        });

        return $this->backToRun(
            $mpesaPayment,
            'Payment marked as processing.'
        );
    }

    /**
     * Record a confirmed successful payment.
     *
     * A transaction reference is mandatory. This action records
     * a result supplied by the operator; it does not verify it
     * against Safaricom automatically.
     */
    public function markSuccessful(
        Request $request,
        MpesaSalaryPayment $mpesaPayment
    ): RedirectResponse {
        $validated = $request->validate([
            'transaction_reference' => [
                'required',
                'string',
                'max:100',
            ],

            'paid_at' => [
                'nullable',
                'date',
            ],
        ]);

        DB::transaction(function () use (
            $mpesaPayment,
            $validated
        ) {
            $payment = MpesaSalaryPayment::query()
                ->lockForUpdate()
                ->findOrFail($mpesaPayment->id);

            if (! $payment->canMarkSuccessful()) {
                throw ValidationException::withMessages([
                    'status' => 'Only pending or processing payments can be marked successful.',
                ]);
            }

            $reference = trim($validated['transaction_reference']);

            $referenceExists = MpesaSalaryPayment::query()
                ->where('transaction_reference', $reference)
                ->where('id', '!=', $payment->id)
                ->exists();

            if ($referenceExists) {
                throw ValidationException::withMessages([
                    'transaction_reference' => 'This transaction reference is already assigned to another payment.',
                ]);
            }

            $payment->transaction_reference = $reference;
            $payment->status = MpesaSalaryPayment::STATUS_SUCCESSFUL;
            $payment->paid_at = $validated['paid_at'] ?? now();
            $payment->failed_at = null;
            $payment->failure_reason = null;
            $payment->updated_by = auth()->id();
            $payment->save();

            // Keep the payslip payment fields synchronized where
            // the linked payslip still exists.
            if ($payment->payslip) {
                $payment->payslip->update([
                    'payment_method' => 'mpesa',
                    'payment_reference' => $reference,
                ]);
            }
        });

        return $this->backToRun(
            $mpesaPayment,
            'Successful payment recorded.'
        );
    }

    /**
     * Record a failed transfer.
     *
     * A failed transfer is not considered a completed payment.
     */
    public function markFailed(
        Request $request,
        MpesaSalaryPayment $mpesaPayment
    ): RedirectResponse {
        $validated = $request->validate([
            'failure_reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use (
            $mpesaPayment,
            $validated
        ) {
            $payment = MpesaSalaryPayment::query()
                ->lockForUpdate()
                ->findOrFail($mpesaPayment->id);

            if (! $payment->canMarkFailed()) {
                throw ValidationException::withMessages([
                    'status' => 'Only pending or processing payments can be marked failed.',
                ]);
            }

            $payment->status = MpesaSalaryPayment::STATUS_FAILED;
            $payment->failed_at = now();
            $payment->failure_reason = $validated['failure_reason'];
            $payment->updated_by = auth()->id();
            $payment->save();
        });

        return $this->backToRun(
            $mpesaPayment,
            'Payment marked as failed. Review the failure reason before retrying.'
        );
    }

    /**
     * Record a reversal of a previously successful payment.
     *
     * The original transaction reference is preserved for audit.
     */
    public function reverse(
        Request $request,
        MpesaSalaryPayment $mpesaPayment
    ): RedirectResponse {
        $validated = $request->validate([
            'reversal_reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use (
            $mpesaPayment,
            $validated
        ) {
            $payment = MpesaSalaryPayment::query()
                ->lockForUpdate()
                ->findOrFail($mpesaPayment->id);

            if (! $payment->canReverse()) {
                throw ValidationException::withMessages([
                    'status' => 'Only successful payments can be marked reversed.',
                ]);
            }

            $payment->status = MpesaSalaryPayment::STATUS_REVERSED;
            $payment->reversed_at = now();

            $payment->notes = trim(
                ($payment->notes ? $payment->notes . "\n" : '')
                . 'Reversal: '
                . $validated['reversal_reason']
            );

            $payment->updated_by = auth()->id();
            $payment->save();
        });

        return $this->backToRun(
            $mpesaPayment,
            'Payment marked as reversed. Verify the reversal against the M-Pesa statement.'
        );
    }

    /**
     * Return to the payroll run's payment screen.
     */
    private function backToRun(
        MpesaSalaryPayment $payment,
        string $message
    ): RedirectResponse {
        return redirect()
            ->route('mpesa-payments.show', $payment->payroll_run_id)
            ->with('success', $message);
    }
}