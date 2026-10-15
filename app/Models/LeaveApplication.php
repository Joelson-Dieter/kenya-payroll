<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveApplication extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    public const PAYROLL_NOT_REQUIRED = 'not_required';
    public const PAYROLL_PENDING = 'pending';
    public const PAYROLL_REVIEWED = 'reviewed';

    protected $fillable = [
        'company_id',
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'requested_days',
        'is_unpaid',
        'reason',
        'handover_notes',
        'attachment_path',
        'status',
        'created_by',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'payroll_review_status',
        'payroll_reviewed_by',
        'payroll_reviewed_at',
        'payroll_review_notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'requested_days' => 'decimal:2',
            'is_unpaid' => 'boolean',
            'reviewed_at' => 'datetime',
            'payroll_reviewed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function payrollReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payroll_reviewed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeAwaitingPayrollReview($query)
    {
        return $query
            ->where('status', self::STATUS_APPROVED)
            ->where('is_unpaid', true)
            ->where('payroll_review_status', self::PAYROLL_PENDING);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function requiresPayrollReview(): bool
    {
        return $this->is_unpaid
            && $this->status === self::STATUS_APPROVED
            && $this->payroll_review_status === self::PAYROLL_PENDING;
    }
}
