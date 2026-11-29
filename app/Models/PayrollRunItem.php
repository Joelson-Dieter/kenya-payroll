<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollRunItem extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_CALCULATED = 'calculated';

    public const STATUS_REVIEWED = 'reviewed';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_POSTED = 'posted';

    public const STATUS_EXCLUDED = 'excluded';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $guarded = [];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            /*
             * Attendance.
             */
            'days_in_period' => 'integer',
            'days_worked' => 'integer',
            'days_absent' => 'integer',

            /*
             * Earnings.
             */
            'basic_salary' => 'decimal:2',
            'housing_allowance' => 'decimal:2',
            'transport_allowance' => 'decimal:2',
            'other_allowances' => 'decimal:2',
            'overtime_pay' => 'decimal:2',
            'bonus' => 'decimal:2',
            'commission' => 'decimal:2',
            'gross_pay' => 'decimal:2',
            'taxable_pay' => 'decimal:2',
            'non_taxable_pay' => 'decimal:2',

            /*
             * Employee statutory deductions.
             */
            'paye' => 'decimal:2',
            'personal_relief' => 'decimal:2',
            'insurance_relief' => 'decimal:2',
            'other_reliefs' => 'decimal:2',

            'nssf' => 'decimal:2',
            'shif' => 'decimal:2',
            'housing_levy' => 'decimal:2',

            /*
             * Other employee deductions.
             */
            'pension_deductions' => 'decimal:2',
            'loan_deductions' => 'decimal:2',
            'advance_deductions' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'unpaid_leave_deduction' => 'decimal:2',

            /*
             * Detailed deduction lines.
             *
             * deductions is retained for compatibility with existing
             * payroll records and older payslip implementations.
             *
             * deductions_snapshot stores the detailed payroll deduction
             * breakdown used by the newer payroll snapshot structure.
             */
            'deductions' => 'array',
            'deductions_snapshot' => 'array',

            /*
             * Payroll totals.
             */
            'total_deductions' => 'decimal:2',
            'net_pay' => 'decimal:2',

            /*
             * Employer contributions.
             */
            'employer_nssf' => 'decimal:2',
            'employer_housing_levy' => 'decimal:2',
            'employer_pension' => 'decimal:2',
            'other_employer_contributions' => 'decimal:2',
            'total_employer_contributions' => 'decimal:2',
            'total_employment_cost' => 'decimal:2',

            /*
             * Payroll status.
             */
            'is_payable' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Status Options
    |--------------------------------------------------------------------------
    */

    public static function statusOptions(): array
    {
        return [
            self::STATUS_CALCULATED => 'Calculated',
            self::STATUS_REVIEWED => 'Reviewed',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_POSTED => 'Posted',
            self::STATUS_EXCLUDED => 'Excluded',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Historical Statuses
    |--------------------------------------------------------------------------
    */

    public static function historicalStatuses(): array
    {
        return [
            self::STATUS_CALCULATED,
            self::STATUS_REVIEWED,
            self::STATUS_APPROVED,
            self::STATUS_POSTED,
            self::STATUS_EXCLUDED,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isCalculated(): bool
    {
        return $this->status === self::STATUS_CALCULATED;
    }

    public function isReviewed(): bool
    {
        return $this->status === self::STATUS_REVIEWED;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isPosted(): bool
    {
        return $this->status === self::STATUS_POSTED;
    }

    public function isExcluded(): bool
    {
        return $this->status === self::STATUS_EXCLUDED;
    }

    public function isPayable(): bool
    {
        return (bool) $this->is_payable
            && !$this->isExcluded();
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeCalculated(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_CALCULATED
        );
    }

    public function scopeReviewed(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_REVIEWED
        );
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_APPROVED
        );
    }

    public function scopePosted(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_POSTED
        );
    }

    public function scopeExcluded(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_EXCLUDED
        );
    }

    public function scopePayable(Builder $query): Builder
    {
        return $query
            ->where('is_payable', true)
            ->where('status', '!=', self::STATUS_EXCLUDED);
    }

    public function scopeHistorical(Builder $query): Builder
    {
        return $query->whereIn(
            'status',
            self::historicalStatuses()
        );
    }
}
