<?php

namespace App\Services\Payroll;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollApprovalService
{
    /**
     * Relationships returned after a workflow transition.
     */
    protected const WORKFLOW_RELATIONS = [
        'payrollPeriod',
        'createdBy',
        'reviewedBy',
        'approvedBy',
        'postedBy',
        'cancelledBy',
    ];

    /**
     * Review a successfully processed payroll run.
     */
    public function review(
        PayrollRun $payrollRun,
        ?int $userId = null
    ): PayrollRun {
        return DB::transaction(function () use ($payrollRun, $userId) {
            $payrollRun = $this->lockRun($payrollRun);

            $this->validateReview($payrollRun);

            $payrollRun->loadMissing('payrollPeriod');

            $this->validatePeriodCanProgress($payrollRun);

            $stats = $this->itemStatistics($payrollRun);

            if ($stats['total'] === 0) {
                $this->fail(
                    'The payroll run does not contain any employee payroll results.'
                );
            }

            if ($stats['payable'] === 0) {
                $this->fail(
                    'The payroll run does not contain any payable employee payroll items.'
                );
            }

            if ($stats['pending'] > 0) {
                $this->fail(sprintf(
                    '%d payroll item(s) are still pending calculation. Complete payroll calculation before review.',
                    $stats['pending']
                ));
            }

            if ($stats['calculated'] !== $stats['payable']) {
                $this->fail(
                    'All payable payroll items must have a calculated status before the payroll run can be reviewed.'
                );
            }

            PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('is_payable', true)
                ->where(
                    'status',
                    PayrollRunItem::STATUS_CALCULATED
                )
                ->update([
                    'status' => PayrollRunItem::STATUS_REVIEWED,
                    'updated_at' => now(),
                ]);

            $payrollRun->forceFill([
                'status' => PayrollRun::STATUS_REVIEWED,
                'reviewed_at' => now(),
                'reviewed_by' => $userId ?? auth()->id(),
                'error_message' => null,
            ])->save();

            $this->syncPayrollPeriod(
                $payrollRun,
                PayrollPeriod::STATUS_PROCESSED
            );

            return $payrollRun->fresh(self::WORKFLOW_RELATIONS);
        });
    }

    /**
     * Approve a reviewed payroll run.
     */
    public function approve(
        PayrollRun $payrollRun,
        ?int $userId = null
    ): PayrollRun {
        return DB::transaction(function () use ($payrollRun, $userId) {
            $payrollRun = $this->lockRun($payrollRun);

            $this->validateApproval($payrollRun);

            $payrollRun->loadMissing('payrollPeriod');

            $this->validatePeriodCanProgress($payrollRun);

            $stats = $this->itemStatistics($payrollRun);

            if ($stats['total'] === 0) {
                $this->fail(
                    'The payroll run does not contain any employee payroll results.'
                );
            }

            if ($stats['payable'] === 0) {
                $this->fail(
                    'There are no payable employee payroll items to approve.'
                );
            }

            if ($stats['reviewed'] !== $stats['payable']) {
                $this->fail(
                    'All payable payroll items must be reviewed before the payroll can be approved.'
                );
            }

            $this->validateFinancialTotals($payrollRun);

            PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('is_payable', true)
                ->where(
                    'status',
                    PayrollRunItem::STATUS_REVIEWED
                )
                ->update([
                    'status' => PayrollRunItem::STATUS_APPROVED,
                    'updated_at' => now(),
                ]);

            $payrollRun->forceFill([
                'status' => PayrollRun::STATUS_APPROVED,
                'approved_at' => now(),
                'approved_by' => $userId ?? auth()->id(),
                'error_message' => null,
            ])->save();

            $this->syncPayrollPeriod(
                $payrollRun,
                PayrollPeriod::STATUS_APPROVED
            );

            return $payrollRun->fresh(self::WORKFLOW_RELATIONS);
        });
    }

    /**
     * Post an approved payroll run.
     *
     * Posting confirms the payroll results. It does not mean
     * that employees have received their payments.
     */
    public function post(
        PayrollRun $payrollRun,
        ?int $userId = null
    ): PayrollRun {
        return DB::transaction(function () use ($payrollRun, $userId) {
            $payrollRun = $this->lockRun($payrollRun);

            $this->validatePosting($payrollRun);

            $payrollRun->loadMissing('payrollPeriod');

            $this->validatePeriodCanProgress($payrollRun);

            $stats = $this->itemStatistics($payrollRun);

            if ($stats['total'] === 0) {
                $this->fail(
                    'The payroll run does not contain any employee payroll results.'
                );
            }

            if ($stats['payable'] === 0) {
                $this->fail(
                    'There are no payable employee payroll items to post.'
                );
            }

            if ($stats['approved'] !== $stats['payable']) {
                $this->fail(sprintf(
                    'All payable payroll items must be approved before posting. %d of %d payable item(s) are approved.',
                    $stats['approved'],
                    $stats['payable']
                ));
            }

            $this->validateFinancialTotals($payrollRun);

            PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('is_payable', true)
                ->where(
                    'status',
                    PayrollRunItem::STATUS_APPROVED
                )
                ->update([
                    'status' => PayrollRunItem::STATUS_POSTED,
                    'updated_at' => now(),
                ]);

            $payrollRun->forceFill([
                'status' => PayrollRun::STATUS_POSTED,
                'posted_at' => now(),
                'posted_by' => $userId ?? auth()->id(),
                'error_message' => null,
            ])->save();

            return $payrollRun->fresh(self::WORKFLOW_RELATIONS);
        });
    }

    /**
     * Reopen a processed, reviewed or approved payroll run.
     *
     * The second argument is the reason, preserving compatibility
     * with controllers that call reopen($run, $reason, $userId).
     *
     * Posted and cancelled runs cannot be reopened here.
     */
    public function reopen(
        PayrollRun $payrollRun,
        ?string $reason = null,
        ?int $userId = null
    ): PayrollRun {
        return DB::transaction(function () use (
            $payrollRun,
            $reason,
            $userId
        ) {
            $payrollRun = $this->lockRun($payrollRun);

            if (! in_array($payrollRun->status, [
                PayrollRun::STATUS_PROCESSED,
                PayrollRun::STATUS_REVIEWED,
                PayrollRun::STATUS_APPROVED,
            ], true)) {
                $this->fail(
                    'Only processed, reviewed or approved payroll runs can be reopened.'
                );
            }

            $payrollRun->loadMissing('payrollPeriod');

            if (! $payrollRun->payrollPeriod) {
                $this->fail(
                    'The payroll run is not linked to a valid payroll period.'
                );
            }

            $this->validatePeriodCanProgress($payrollRun);

            PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->whereIn('status', [
                    PayrollRunItem::STATUS_REVIEWED,
                    PayrollRunItem::STATUS_APPROVED,
                ])
                ->update([
                    'status' => PayrollRunItem::STATUS_CALCULATED,
                    'updated_at' => now(),
                ]);

            $payrollRun->forceFill([
                'status' => PayrollRun::STATUS_DRAFT,

                'reviewed_at' => null,
                'reviewed_by' => null,

                'approved_at' => null,
                'approved_by' => null,

                'posted_at' => null,
                'posted_by' => null,

                'error_message' => null,
            ])->save();

            $this->appendNote(
                $payrollRun,
                $reason,
                'Reopened'
            );

            $this->syncPayrollPeriod(
                $payrollRun,
                PayrollPeriod::STATUS_OPEN
            );

            return $payrollRun->fresh(self::WORKFLOW_RELATIONS);
        });
    }

    /**
     * Cancel a payroll run that has not been posted.
     */
    public function cancel(
        PayrollRun $payrollRun,
        ?string $reason = null,
        ?int $userId = null
    ): PayrollRun {
        return DB::transaction(function () use (
            $payrollRun,
            $reason,
            $userId
        ) {
            $payrollRun = $this->lockRun($payrollRun);

            if (! in_array($payrollRun->status, [
                PayrollRun::STATUS_DRAFT,
                PayrollRun::STATUS_PROCESSING,
                PayrollRun::STATUS_PROCESSED,
                PayrollRun::STATUS_REVIEWED,
                PayrollRun::STATUS_APPROVED,
            ], true)) {
                $this->fail(
                    'This payroll run cannot be cancelled from its current status.'
                );
            }

            $payrollRun->loadMissing('payrollPeriod');

            if ($payrollRun->payrollPeriod) {
                $this->validatePeriodCanProgress($payrollRun);
            }

            PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->update([
                    'status' => PayrollRunItem::STATUS_EXCLUDED,
                    'is_payable' => false,
                    'updated_at' => now(),
                ]);

            $payrollRun->forceFill([
                'status' => PayrollRun::STATUS_CANCELLED,
                'cancelled_at' => now(),
                'cancelled_by' => $userId ?? auth()->id(),
                'error_message' => null,
            ])->save();

            $this->appendNote(
                $payrollRun,
                $reason,
                'Cancelled'
            );

            if ($payrollRun->payrollPeriod) {
                $this->syncPayrollPeriod(
                    $payrollRun,
                    PayrollPeriod::STATUS_OPEN
                );
            }

            return $payrollRun->fresh(self::WORKFLOW_RELATIONS);
        });
    }

    /**
     * Validate readiness for review.
     */
    protected function validateReview(
        PayrollRun $payrollRun
    ): void {
        if ($payrollRun->status !== PayrollRun::STATUS_PROCESSED) {
            $this->fail(sprintf(
                'Only a processed payroll run can be reviewed. Current status: %s.',
                $this->statusLabel($payrollRun->status)
            ));
        }

        if (! $payrollRun->processed_at) {
            $this->fail(
                'The payroll run has not recorded a completed processing time.'
            );
        }
    }

    /**
     * Validate readiness for approval.
     */
    protected function validateApproval(
        PayrollRun $payrollRun
    ): void {
        if ($payrollRun->status !== PayrollRun::STATUS_REVIEWED) {
            $this->fail(sprintf(
                'Only a reviewed payroll run can be approved. Current status: %s.',
                $this->statusLabel($payrollRun->status)
            ));
        }

        if (
            ! $payrollRun->reviewed_at
            || ! $payrollRun->reviewed_by
        ) {
            $this->fail(
                'The payroll run does not have a valid review record.'
            );
        }
    }

    /**
     * Validate readiness for posting.
     */
    protected function validatePosting(
        PayrollRun $payrollRun
    ): void {
        if ($payrollRun->status !== PayrollRun::STATUS_APPROVED) {
            $this->fail(sprintf(
                'Only an approved payroll run can be posted. Current status: %s.',
                $this->statusLabel($payrollRun->status)
            ));
        }

        if (
            ! $payrollRun->approved_at
            || ! $payrollRun->approved_by
        ) {
            $this->fail(
                'The payroll run does not have a valid approval record.'
            );
        }

        if ($payrollRun->posted_at) {
            $this->fail(
                'This payroll run has already been posted.'
            );
        }
    }

    /**
     * Prevent workflow changes in a closed or paid period.
     */
    protected function validatePeriodCanProgress(
        PayrollRun $payrollRun
    ): void {
        $period = $payrollRun->payrollPeriod;

        if (! $period) {
            $this->fail(
                'The payroll run is not linked to a valid payroll period.'
            );
        }

        if ($period->status === PayrollPeriod::STATUS_CLOSED) {
            $this->fail(
                'The payroll period is closed. Reopen the payroll period before changing this payroll run.'
            );
        }

        if ($period->status === PayrollPeriod::STATUS_PAID) {
            $this->fail(
                'The payroll period has already been paid. This payroll run cannot be changed.'
            );
        }
    }

    /**
     * Validate payroll totals before approval or posting.
     *
     * This assumes run totals are calculated consistently by the
     * payroll processing service and include the same employees.
     */
    protected function validateFinancialTotals(
        PayrollRun $payrollRun
    ): void {
        $gross = $this->money($payrollRun->gross_pay);
        $deductions = $this->money($payrollRun->total_deductions);
        $net = $this->money($payrollRun->net_pay);

        $expectedNet = $this->money($gross - $deductions);

        if (abs($expectedNet - $net) > 0.02) {
            $this->fail(sprintf(
                'Payroll totals are inconsistent. Expected net pay is KES %s but the payroll run shows KES %s.',
                number_format($expectedNet, 2),
                number_format($net, 2)
            ));
        }

        $employerContributions = $this->money(
            $payrollRun->employer_contributions
        );

        $totalCost = $this->money(
            $payrollRun->total_payroll_cost
        );

        $expectedCost = $this->money(
            $gross + $employerContributions
        );

        if (abs($expectedCost - $totalCost) > 0.02) {
            $this->fail(sprintf(
                'Payroll employment cost is inconsistent. Expected KES %s but the payroll run shows KES %s.',
                number_format($expectedCost, 2),
                number_format($totalCost, 2)
            ));
        }
    }

    /**
     * Calculate payroll item counts used in workflow validation.
     */
    protected function itemStatistics(
        PayrollRun $payrollRun
    ): array {
        $items = PayrollRunItem::query()
            ->where('payroll_run_id', $payrollRun->id);

        return [
            'total' => (clone $items)->count(),

            'payable' => (clone $items)
                ->where('is_payable', true)
                ->count(),

            'pending' => (clone $items)
                ->where('is_payable', true)
                ->where('status', 'pending')
                ->count(),

            'calculated' => (clone $items)
                ->where('is_payable', true)
                ->where(
                    'status',
                    PayrollRunItem::STATUS_CALCULATED
                )
                ->count(),

            'reviewed' => (clone $items)
                ->where('is_payable', true)
                ->where(
                    'status',
                    PayrollRunItem::STATUS_REVIEWED
                )
                ->count(),

            'approved' => (clone $items)
                ->where('is_payable', true)
                ->where(
                    'status',
                    PayrollRunItem::STATUS_APPROVED
                )
                ->count(),

            'posted' => (clone $items)
                ->where('is_payable', true)
                ->where(
                    'status',
                    PayrollRunItem::STATUS_POSTED
                )
                ->count(),

            'excluded' => (clone $items)
                ->where(function ($query) {
                    $query
                        ->where('is_payable', false)
                        ->orWhere(
                            'status',
                            PayrollRunItem::STATUS_EXCLUDED
                        );
                })
                ->count(),
        ];
    }

    /**
     * Lock the payroll run while transitioning its workflow status.
     */
    protected function lockRun(
        PayrollRun $payrollRun
    ): PayrollRun {
        return PayrollRun::query()
            ->whereKey($payrollRun->getKey())
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * Synchronize the associated payroll period.
     *
     * Paid and closed periods are never automatically moved backwards.
     */
    protected function syncPayrollPeriod(
        PayrollRun $payrollRun,
        string $status
    ): void {
        if (! $payrollRun->payroll_period_id) {
            return;
        }

        $period = PayrollPeriod::query()
            ->whereKey($payrollRun->payroll_period_id)
            ->lockForUpdate()
            ->first();

        if (! $period) {
            return;
        }

        if (in_array($period->status, [
            PayrollPeriod::STATUS_PAID,
            PayrollPeriod::STATUS_CLOSED,
        ], true)) {
            return;
        }

        if (
            $period->status === PayrollPeriod::STATUS_APPROVED
            && $status !== PayrollPeriod::STATUS_APPROVED
        ) {
            return;
        }

        $period->status = $status;
        $period->save();
    }

    /**
     * Append a workflow reason to the existing notes field.
     */
    protected function appendNote(
        PayrollRun $payrollRun,
        ?string $reason,
        string $action
    ): void {
        $reason = trim((string) $reason);

        if ($reason === '') {
            return;
        }

        $existingNotes = trim((string) $payrollRun->notes);

        $note = $action . ': ' . $reason;

        $payrollRun->forceFill([
            'notes' => $existingNotes !== ''
                ? $existingNotes . PHP_EOL . $note
                : $note,
        ])->save();
    }

    /**
     * Throw a standard Laravel validation exception.
     */
    protected function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'payroll_run' => $message,
        ]);
    }

    /**
     * Format workflow status for validation messages.
     */
    protected function statusLabel(
        ?string $status
    ): string {
        return match ($status) {
            PayrollRun::STATUS_DRAFT => 'Draft',
            PayrollRun::STATUS_PROCESSING => 'Processing',
            PayrollRun::STATUS_PROCESSED => 'Processed',
            PayrollRun::STATUS_REVIEWED => 'Reviewed',
            PayrollRun::STATUS_APPROVED => 'Approved',
            PayrollRun::STATUS_POSTED => 'Posted',
            PayrollRun::STATUS_CANCELLED => 'Cancelled',
            default => ucfirst((string) $status),
        };
    }

    /**
     * Normalize monetary values for comparison.
     */
    protected function money(mixed $value): float
    {
        return round((float) $value, 2);
    }
}
