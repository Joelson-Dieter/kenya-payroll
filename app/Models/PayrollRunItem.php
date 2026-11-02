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
            'basic_salary' => 'decimal:2',
            'gross_pay' => 'decimal:2',
            'taxable_pay' => 'decimal:2',

            'paye' => 'decimal:2',
            'personal_relief' => 'decimal:2',

            'nssf' => 'decimal:2',
            'shif' => 'decimal:2',
            'housing_levy' => 'decimal:2',

            'pension_deductions' => 'decimal:2',
            'loan_deductions' => 'decimal:2',
            'advance_deductions' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'deductions' => 'array',

            'total_deductions' => 'decimal:2',
            'net_pay' => 'decimal:2',

            'employer_nssf' => 'decimal:2',
            'employer_housing_levy' => 'decimal:2',
            'total_employer_contributions' => 'decimal:2',

            'total_employment_cost' => 'decimal:2',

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
    |
    | Used when displaying payroll history. These are the employee-item
    | statuses that belong to completed/historical payroll processing.
    |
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
        return (bool) $this->is_payable && !$this->isExcluded();
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeCalculated(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CALCULATED);
    }

    public function scopeReviewed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_REVIEWED);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePosted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_POSTED);
    }

    public function scopeExcluded(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_EXCLUDED);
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