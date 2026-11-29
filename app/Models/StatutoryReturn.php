<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatutoryReturn extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'company_id',
        'payroll_period_id',
        'payroll_run_id',
        'return_type',
        'return_number',
        'authority',
        'period_start',
        'period_end',
        'due_date',
        'status',
        'employee_amount',
        'employer_amount',
        'total_amount',
        'submitted_at',
        'submission_reference',
        'paid_at',
        'payment_reference',
        'paid_amount',
        'notes',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'due_date' => 'date',
            'submitted_at' => 'date',
            'paid_at' => 'date',

            'employee_amount' => 'decimal:2',
            'employer_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',

            'metadata' => 'array',
        ];
    }

    /**
     * The company that owns this statutory return.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * The payroll period associated with this return.
     */
    public function payrollPeriod(): BelongsTo
    {
        return $this->belongsTo(PayrollPeriod::class);
    }

    /**
     * The payroll run used to generate this return.
     */
    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class);
    }

    /**
     * Scope returns by statutory type.
     */
    public function scopeType($query, string $type)
    {
        return $query->where('return_type', $type);
    }

    /**
     * Scope returns by workflow status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope returns belonging to a company.
     */
    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Determine whether the return has been submitted.
     */
    public function isSubmitted(): bool
    {
        return $this->status === 'submitted'
            || $this->submitted_at !== null;
    }

    /**
     * Determine whether the return has been paid.
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid'
            || $this->paid_at !== null;
    }

    /**
     * Determine whether the return has been filed.
     */
    public function isFiled(): bool
    {
        return $this->status === 'filed';
    }

    /**
     * Determine whether the return has been cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Determine whether the return has been rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Determine whether the return is overdue.
     */
    public function isOverdue(): bool
    {
        if ($this->isFiled() || $this->isCancelled()) {
            return false;
        }

        return $this->due_date !== null
            && $this->due_date->isPast();
    }

    /**
     * Determine the outstanding amount.
     */
    public function getOutstandingAmountAttribute(): float
    {
        return max(
            0,
            (float) $this->total_amount - (float) $this->paid_amount
        );
    }

    /**
     * Get a human-readable statutory return type.
     */
    public function getReturnTypeLabelAttribute(): string
    {
        return match ($this->return_type) {
            'paye' => 'PAYE',
            'nssf' => 'NSSF',
            'shif' => 'SHIF',
            'housing_levy' => 'Housing Levy',
            'nita' => 'NITA',
            'pension' => 'Pension',
            'helb' => 'HELB',
            default => ucwords(str_replace('_', ' ', $this->return_type)),
        };
    }

    /**
     * Get a human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'generated' => 'Generated',
            'reviewed' => 'Reviewed',
            'submitted' => 'Submitted',
            'paid' => 'Paid',
            'filed' => 'Filed',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
            default => ucwords(str_replace('_', ' ', $this->status)),
        };
    }
    public function p10Revisions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
    return $this->hasMany(P10ReturnRevision::class);
    }
}