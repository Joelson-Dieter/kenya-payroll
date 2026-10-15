<?php

namespace App\Services\Payroll;

use App\Models\StatutoryReturn;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StatutoryReturnWorkflowService
{
    /*
    |--------------------------------------------------------------------------
    | Statuses
    |--------------------------------------------------------------------------
    |
    | These values intentionally match the existing StatutoryReturn model.
    | They are kept here rather than relying on model constants that do not
    | currently exist in the model.
    |
    */

    public const STATUS_DRAFT = 'draft';
    public const STATUS_GENERATED = 'generated';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_PAID = 'paid';
    public const STATUS_FILED = 'filed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    /*
    |--------------------------------------------------------------------------
    | Review
    |--------------------------------------------------------------------------
    */

    /**
     * Move a generated return to reviewed status.
     */
    public function review(StatutoryReturn $statutoryReturn): StatutoryReturn
    {
        $this->ensureStatus(
            $statutoryReturn,
            [
                self::STATUS_GENERATED,
                self::STATUS_DRAFT,
            ],
            'Only draft or generated statutory returns can be reviewed.'
        );

        return DB::transaction(function () use ($statutoryReturn) {
            $statutoryReturn->update([
                'status' => self::STATUS_REVIEWED,
            ]);

            return $statutoryReturn->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Submission
    |--------------------------------------------------------------------------
    */

    /**
     * Submit a reviewed statutory return.
     *
     * @param string $submissionReference
     */
    public function submit(
        StatutoryReturn $statutoryReturn,
        string $submissionReference
    ): StatutoryReturn {
        $this->ensureStatus(
            $statutoryReturn,
            [self::STATUS_REVIEWED],
            'Only reviewed statutory returns can be submitted.'
        );

        $submissionReference = trim($submissionReference);

        if ($submissionReference === '') {
            throw ValidationException::withMessages([
                'submission_reference' => 'A submission reference is required.',
            ]);
        }

        return DB::transaction(function () use (
            $statutoryReturn,
            $submissionReference
        ) {
            $statutoryReturn->update([
                'status' => self::STATUS_SUBMITTED,
                'submitted_at' => now(),
                'submission_reference' => $submissionReference,
            ]);

            return $statutoryReturn->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Payment
    |--------------------------------------------------------------------------
    */

    /**
     * Record payment against a submitted statutory return.
     *
     * A return cannot be paid before it has been submitted.
     */
    public function recordPayment(
        StatutoryReturn $statutoryReturn,
        float $paidAmount,
        string $paymentReference,
        $paidAt = null
    ): StatutoryReturn {
        $this->ensureStatus(
            $statutoryReturn,
            [self::STATUS_SUBMITTED],
            'Only submitted statutory returns can receive payment.'
        );

        $paidAmount = round($paidAmount, 2);
        $paymentReference = trim($paymentReference);

        if ($paidAmount <= 0) {
            throw ValidationException::withMessages([
                'paid_amount' => 'The payment amount must be greater than zero.',
            ]);
        }

        if ($paymentReference === '') {
            throw ValidationException::withMessages([
                'payment_reference' => 'A payment reference is required.',
            ]);
        }

        $totalAmount = round(
            (float) $statutoryReturn->total_amount,
            2
        );

        if ($totalAmount <= 0) {
            throw ValidationException::withMessages([
                'paid_amount' => 'This statutory return has no outstanding liability.',
            ]);
        }

        $alreadyPaid = round(
            (float) ($statutoryReturn->paid_amount ?? 0),
            2
        );

        $outstanding = round(
            max(0, $totalAmount - $alreadyPaid),
            2
        );

        if ($outstanding <= 0) {
            throw ValidationException::withMessages([
                'paid_amount' => 'This statutory return has already been fully paid.',
            ]);
        }

        if ($paidAmount > $outstanding) {
            throw ValidationException::withMessages([
                'paid_amount' => sprintf(
                    'Payment cannot exceed the outstanding amount of KSh %s.',
                    number_format($outstanding, 2)
                ),
            ]);
        }

        /*
         * The current statutory_returns table stores one payment amount.
         * Therefore the workflow supports a single payment transaction.
         *
         * A full payment changes the return to "paid".
         * A partial payment remains "submitted" and records the amount paid.
         */
        $newPaidAmount = round(
            $alreadyPaid + $paidAmount,
            2
        );

        $fullyPaid = $newPaidAmount >= $totalAmount;

        return DB::transaction(function () use (
            $statutoryReturn,
            $paidAmount,
            $paymentReference,
            $paidAt,
            $newPaidAmount,
            $fullyPaid
        ) {
            $statutoryReturn->update([
                'status' => $fullyPaid
                    ? self::STATUS_PAID
                    : self::STATUS_SUBMITTED,

                'paid_amount' => $newPaidAmount,
                'paid_at' => $paidAt
                    ? $paidAt
                    : now(),
                'payment_reference' => $paymentReference,
            ]);

            return $statutoryReturn->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Filing
    |--------------------------------------------------------------------------
    */

    /**
     * Mark a fully paid return as filed.
     */
    public function file(StatutoryReturn $statutoryReturn): StatutoryReturn
    {
        $this->ensureStatus(
            $statutoryReturn,
            [self::STATUS_PAID],
            'Only fully paid statutory returns can be filed.'
        );

        $totalAmount = round(
            (float) $statutoryReturn->total_amount,
            2
        );

        $paidAmount = round(
            (float) ($statutoryReturn->paid_amount ?? 0),
            2
        );

        if ($paidAmount < $totalAmount) {
            throw ValidationException::withMessages([
                'paid_amount' => 'The statutory return must be fully paid before it can be filed.',
            ]);
        }

        return DB::transaction(function () use ($statutoryReturn) {
            $statutoryReturn->update([
                'status' => self::STATUS_FILED,
            ]);

            return $statutoryReturn->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Rejection
    |--------------------------------------------------------------------------
    */

    /**
     * Reject a return that requires correction.
     */
    public function reject(
        StatutoryReturn $statutoryReturn,
        ?string $reason = null
    ): StatutoryReturn {
        $this->ensureStatus(
            $statutoryReturn,
            [
                self::STATUS_GENERATED,
                self::STATUS_REVIEWED,
                self::STATUS_SUBMITTED,
            ],
            'This statutory return cannot be rejected in its current status.'
        );

        $reason = $reason !== null
            ? trim($reason)
            : null;

        if ($reason === '') {
            $reason = null;
        }

        return DB::transaction(function () use (
            $statutoryReturn,
            $reason
        ) {
            $metadata = is_array($statutoryReturn->metadata)
                ? $statutoryReturn->metadata
                : [];

            $metadata['workflow'] = array_merge(
                is_array($metadata['workflow'] ?? null)
                    ? $metadata['workflow']
                    : [],
                [
                    'rejected_at' => now()->toDateTimeString(),
                    'rejection_reason' => $reason,
                ]
            );

            $statutoryReturn->update([
                'status' => self::STATUS_REJECTED,
                'metadata' => $metadata,
                'notes' => $reason
                    ? $this->appendNote(
                        $statutoryReturn->notes,
                        'Rejected: ' . $reason
                    )
                    : $statutoryReturn->notes,
            ]);

            return $statutoryReturn->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Cancellation
    |--------------------------------------------------------------------------
    */

    /**
     * Cancel a return that has not been paid or filed.
     */
    public function cancel(
        StatutoryReturn $statutoryReturn,
        ?string $reason = null
    ): StatutoryReturn {
        $this->ensureStatus(
            $statutoryReturn,
            [
                self::STATUS_DRAFT,
                self::STATUS_GENERATED,
                self::STATUS_REVIEWED,
                self::STATUS_REJECTED,
            ],
            'This statutory return cannot be cancelled in its current status.'
        );

        $reason = $reason !== null
            ? trim($reason)
            : null;

        if ($reason === '') {
            $reason = null;
        }

        return DB::transaction(function () use (
            $statutoryReturn,
            $reason
        ) {
            $metadata = is_array($statutoryReturn->metadata)
                ? $statutoryReturn->metadata
                : [];

            $metadata['workflow'] = array_merge(
                is_array($metadata['workflow'] ?? null)
                    ? $metadata['workflow']
                    : [],
                [
                    'cancelled_at' => now()->toDateTimeString(),
                    'cancellation_reason' => $reason,
                ]
            );

            $statutoryReturn->update([
                'status' => self::STATUS_CANCELLED,
                'metadata' => $metadata,
                'notes' => $reason
                    ? $this->appendNote(
                        $statutoryReturn->notes,
                        'Cancelled: ' . $reason
                    )
                    : $statutoryReturn->notes,
            ]);

            return $statutoryReturn->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Resubmission / Regeneration
    |--------------------------------------------------------------------------
    */

    /**
     * Move a rejected return back to generated status.
     *
     * This does not recalculate the financial amounts. Regeneration should
     * be handled by StatutoryReturnService.
     */
    public function reopenRejected(
        StatutoryReturn $statutoryReturn
    ): StatutoryReturn {
        $this->ensureStatus(
            $statutoryReturn,
            [self::STATUS_REJECTED],
            'Only rejected statutory returns can be reopened.'
        );

        return DB::transaction(function () use ($statutoryReturn) {
            $statutoryReturn->update([
                'status' => self::STATUS_GENERATED,
            ]);

            return $statutoryReturn->fresh();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Workflow Checks
    |--------------------------------------------------------------------------
    */

    public function canReview(StatutoryReturn $statutoryReturn): bool
    {
        return in_array(
            $statutoryReturn->status,
            [
                self::STATUS_DRAFT,
                self::STATUS_GENERATED,
            ],
            true
        );
    }

    public function canSubmit(StatutoryReturn $statutoryReturn): bool
    {
        return $statutoryReturn->status === self::STATUS_REVIEWED;
    }

    public function canPay(StatutoryReturn $statutoryReturn): bool
    {
        return $statutoryReturn->status === self::STATUS_SUBMITTED
            && $this->getOutstandingAmount($statutoryReturn) > 0;
    }

    public function canFile(StatutoryReturn $statutoryReturn): bool
    {
        return $statutoryReturn->status === self::STATUS_PAID
            && $this->getOutstandingAmount($statutoryReturn) <= 0;
    }

    public function canReject(StatutoryReturn $statutoryReturn): bool
    {
        return in_array(
            $statutoryReturn->status,
            [
                self::STATUS_GENERATED,
                self::STATUS_REVIEWED,
                self::STATUS_SUBMITTED,
            ],
            true
        );
    }

    public function canCancel(StatutoryReturn $statutoryReturn): bool
    {
        return in_array(
            $statutoryReturn->status,
            [
                self::STATUS_DRAFT,
                self::STATUS_GENERATED,
                self::STATUS_REVIEWED,
                self::STATUS_REJECTED,
            ],
            true
        );
    }

    public function isFinalized(StatutoryReturn $statutoryReturn): bool
    {
        return in_array(
            $statutoryReturn->status,
            [
                self::STATUS_PAID,
                self::STATUS_FILED,
                self::STATUS_CANCELLED,
            ],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Amounts
    |--------------------------------------------------------------------------
    */

    public function getTotalAmount(
        StatutoryReturn $statutoryReturn
    ): float {
        return round(
            (float) $statutoryReturn->total_amount,
            2
        );
    }

    public function getPaidAmount(
        StatutoryReturn $statutoryReturn
    ): float {
        return round(
            (float) ($statutoryReturn->paid_amount ?? 0),
            2
        );
    }

    public function getOutstandingAmount(
        StatutoryReturn $statutoryReturn
    ): float {
        return round(
            max(
                0,
                $this->getTotalAmount($statutoryReturn)
                    - $this->getPaidAmount($statutoryReturn)
            ),
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Internal Validation
    |--------------------------------------------------------------------------
    */

    protected function ensureStatus(
        StatutoryReturn $statutoryReturn,
        array $allowedStatuses,
        string $message
    ): void {
        if (! in_array(
            $statutoryReturn->status,
            $allowedStatuses,
            true
        )) {
            throw ValidationException::withMessages([
                'status' => $message,
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Notes
    |--------------------------------------------------------------------------
    */

    protected function appendNote(
        ?string $existingNotes,
        string $newNote
    ): string {
        $existingNotes = trim((string) $existingNotes);
        $newNote = trim($newNote);

        if ($existingNotes === '') {
            return $newNote;
        }

        return $existingNotes . PHP_EOL . $newNote;
    }
}