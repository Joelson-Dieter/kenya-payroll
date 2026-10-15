<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MpesaSalaryPayment extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Payment Statuses
    |--------------------------------------------------------------------------
    */

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SUCCESSFUL = 'successful';

    public const STATUS_FAILED = 'failed';

    public const STATUS_REVERSED = 'reversed';

    /*
    |--------------------------------------------------------------------------
    | Fee Payers
    |--------------------------------------------------------------------------
    */

    public const FEE_PAYER_EMPLOYER = 'employer';

    public const FEE_PAYER_EMPLOYEE = 'employee';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'payroll_run_id',
        'payroll_run_item_id',
        'payslip_id',
        'employee_id',

        'employee_number',
        'employee_name',
        'phone_number',

        'net_pay',
        'fee_amount',
        'fee_payer',
        'transfer_amount',

        'status',
        'transaction_reference',

        'initiated_at',
        'paid_at',
        'failed_at',
        'reversed_at',

        'failure_reason',
        'notes',

        'created_by',
        'updated_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'net_pay' => 'decimal:2',
            'fee_amount' => 'decimal:2',
            'transfer_amount' => 'decimal:2',

            'initiated_at' => 'datetime',
            'paid_at' => 'datetime',
            'failed_at' => 'datetime',
            'reversed_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Payroll run associated with this payment.
     */
    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(
            PayrollRun::class,
            'payroll_run_id'
        );
    }

    /**
     * Payroll run item containing the saved salary calculation.
     */
    public function payrollRunItem(): BelongsTo
    {
        return $this->belongsTo(
            PayrollRunItem::class,
            'payroll_run_item_id'
        );
    }

    /**
     * Payslip associated with this payment, if available.
     */
    public function payslip(): BelongsTo
    {
        return $this->belongsTo(
            Payslip::class,
            'payslip_id'
        );
    }

    /**
     * Employee receiving the salary payment.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id'
        );
    }

    /**
     * User who created the payment record.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    /**
     * User who last updated the payment record.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Filter payments by status.
     */
    public function scopeStatus(
        Builder $query,
        string $status
    ): Builder {
        return $query->where('status', $status);
    }

    /**
     * Filter payments belonging to a payroll run.
     */
    public function scopeForPayrollRun(
        Builder $query,
        int $payrollRunId
    ): Builder {
        return $query->where(
            'payroll_run_id',
            $payrollRunId
        );
    }

    /**
     * Filter payments belonging to an employee.
     */
    public function scopeForEmployee(
        Builder $query,
        int $employeeId
    ): Builder {
        return $query->where(
            'employee_id',
            $employeeId
        );
    }

    /**
     * Filter successful payments.
     */
    public function scopeSuccessful(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_SUCCESSFUL
        );
    }

    /**
     * Filter payments awaiting completion.
     */
    public function scopeOutstanding(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_PENDING,
            self::STATUS_PROCESSING,
        ]);
    }

    /**
     * Search by employee, phone or transaction reference.
     */
    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        $search = trim((string) $search);

        if ($search === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search) {
            $query
                ->where('employee_name', 'like', "%{$search}%")
                ->orWhere('employee_number', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%")
                ->orWhere(
                    'transaction_reference',
                    'like',
                    "%{$search}%"
                );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Display Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * Human-readable payment status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_SUCCESSFUL => 'Successful',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_REVERSED => 'Reversed',
            default => ucfirst(
                str_replace('_', ' ', (string) $this->status)
            ),
        };
    }

    /**
     * Human-readable fee payer.
     */
    public function getFeePayerLabelAttribute(): string
    {
        return match ($this->fee_payer) {
            self::FEE_PAYER_EMPLOYER => 'Employer',
            self::FEE_PAYER_EMPLOYEE => 'Employee',
            default => ucfirst(
                str_replace('_', ' ', (string) $this->fee_payer)
            ),
        };
    }

    /**
     * Format the original net salary.
     */
    public function getFormattedNetPayAttribute(): string
    {
        return 'KES ' . number_format(
            (float) $this->net_pay,
            2
        );
    }

    /**
     * Format the M-Pesa fee.
     */
    public function getFormattedFeeAmountAttribute(): string
    {
        return 'KES ' . number_format(
            (float) $this->fee_amount,
            2
        );
    }

    /**
     * Format the intended transfer amount.
     */
    public function getFormattedTransferAmountAttribute(): string
    {
        return 'KES ' . number_format(
            (float) $this->transfer_amount,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Payment Helpers
    |--------------------------------------------------------------------------
    */

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isProcessing(): bool
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    public function isSuccessful(): bool
    {
        return $this->status === self::STATUS_SUCCESSFUL;
    }

    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    public function isReversed(): bool
    {
        return $this->status === self::STATUS_REVERSED;
    }

    /**
     * Determine whether the payment can be initiated or retried.
     *
     * Reversed and successful payments are deliberately excluded
     * to help prevent duplicate salary transfers.
     */
    public function canInitiate(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_FAILED,
        ], true);
    }

    /**
     * Determine whether the payment can be marked successful.
     */
    public function canMarkSuccessful(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_PROCESSING,
        ], true);
    }

    /**
     * Determine whether the payment can be marked failed.
     */
    public function canMarkFailed(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_PROCESSING,
        ], true);
    }

    /**
     * Determine whether the payment can be reversed.
     */
    public function canReverse(): bool
    {
        return $this->status === self::STATUS_SUCCESSFUL;
    }

    /*
    |--------------------------------------------------------------------------
    | Amount Calculations
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate the intended employee receipt after any
     * employee-borne fee.
     *
     * This is a calculation helper only. It does not update
     * the saved net salary or statutory deduction records.
     */
    public function calculateTransferAmount(): float
    {
        $netPay = (float) $this->net_pay;
        $fee = (float) $this->fee_amount;

        if ($this->fee_payer === self::FEE_PAYER_EMPLOYEE) {
            return round(max(0, $netPay - $fee), 2);
        }

        return round($netPay, 2);
    }

    /**
     * Calculate the employer's cost for this payment.
     *
     * Employer-borne fees increase employer cost.
     * Employee-borne fees do not increase it.
     */
    public function calculateEmployerCost(): float
    {
        $netPay = (float) $this->net_pay;
        $fee = (float) $this->fee_amount;

        if ($this->fee_payer === self::FEE_PAYER_EMPLOYER) {
            return round($netPay + $fee, 2);
        }

        return round($netPay, 2);
    }
}