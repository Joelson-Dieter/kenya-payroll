<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayslipEmailDelivery extends Model
{
    public const STATUS_QUEUED = 'queued';

    public const STATUS_SENDING = 'sending';

    public const STATUS_SENT = 'sent';

    public const STATUS_FAILED = 'failed';

    public const STATUS_SKIPPED = 'skipped';

    protected $fillable = [
        'payslip_id',
        'requested_by',
        'batch_id',
        'recipient_email',
        'status',
        'attempts',
        'queued_at',
        'started_at',
        'sent_at',
        'failed_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'payslip_id' => 'integer',
            'requested_by' => 'integer',
            'attempts' => 'integer',
            'queued_at' => 'datetime',
            'started_at' => 'datetime',
            'sent_at' => 'datetime',
            'failed_at' => 'datetime',
        ];
    }

    /**
     * Payslip associated with this email delivery.
     */
    public function payslip(): BelongsTo
    {
        return $this->belongsTo(Payslip::class);
    }

    /**
     * User who requested the email delivery.
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * Scope deliveries to a specific batch.
     */
    public function scopeForBatch(
        Builder $query,
        string $batchId
    ): Builder {
        return $query->where('batch_id', $batchId);
    }

    /**
     * Scope to deliveries waiting to be processed.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_QUEUED
        );
    }

    /**
     * Determine whether the delivery was sent successfully.
     */
    public function isSent(): bool
    {
        return $this->status === self::STATUS_SENT;
    }

    /**
     * Determine whether the delivery may be retried.
     */
    public function canBeRetried(): bool
    {
        return in_array($this->status, [
            self::STATUS_FAILED,
            self::STATUS_SKIPPED,
        ], true);
    }
}