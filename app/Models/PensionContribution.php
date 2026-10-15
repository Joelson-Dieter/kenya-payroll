<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class PensionContribution extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_CALCULATED = 'calculated';

    public const STATUS_POSTED = 'posted';

    public const STATUS_REMITTED = 'remitted';

    public const STATUS_REVERSED = 'reversed';

    public const STATUSES = [
        self::STATUS_CALCULATED,
        self::STATUS_POSTED,
        self::STATUS_REMITTED,
        self::STATUS_REVERSED,
    ];

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'employee_id',
        'pension_scheme_id',
        'employee_pension_enrollment_id',
        'payroll_period_id',
        'payroll_run_id',

        'pensionable_earnings',

        'employee_contribution_type',
        'employee_contribution_rate',

        'employer_contribution_type',
        'employer_contribution_rate',

        'employee_contribution',
        'employer_contribution',

        'total_contribution',

        'tax_deductible_amount',
        'non_deductible_amount',

        'status',
        'contribution_date',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'pensionable_earnings' => 'decimal:2',

        'employee_contribution_rate' => 'decimal:4',
        'employer_contribution_rate' => 'decimal:4',

        'employee_contribution' => 'decimal:2',
        'employer_contribution' => 'decimal:2',
        'total_contribution' => 'decimal:2',

        'tax_deductible_amount' => 'decimal:2',
        'non_deductible_amount' => 'decimal:2',

        'contribution_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function pensionScheme(): BelongsTo
    {
        return $this->belongsTo(
            PensionScheme::class,
            'pension_scheme_id'
        );
    }

    public function employeePensionEnrollment(): BelongsTo
    {
        return $this->belongsTo(
            EmployeePensionEnrollment::class,
            'employee_pension_enrollment_id'
        );
    }

    public function payrollPeriod(): BelongsTo
    {
        return $this->belongsTo(
            PayrollPeriod::class,
            'payroll_period_id'
        );
    }

    public function payrollRun(): BelongsTo
    {
        return $this->belongsTo(
            PayrollRun::class,
            'payroll_run_id'
        );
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

    public function scopePosted(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_POSTED
        );
    }

    public function scopeRemitted(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_REMITTED
        );
    }

    public function scopeReversed(Builder $query): Builder
    {
        return $query->where(
            'status',
            self::STATUS_REVERSED
        );
    }

    /**
     * Contributions that have reached a final payroll/statutory state.
     */
    public function scopeFinalized(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_POSTED,
            self::STATUS_REMITTED,
        ]);
    }

    /**
     * Contributions that can still participate in normal processing.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_CALCULATED,
            self::STATUS_POSTED,
            self::STATUS_REMITTED,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Calculation Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate employee + employer contribution.
     */
    public function calculateTotal(): float
    {
        return round(
            (float) $this->employee_contribution
            + (float) $this->employer_contribution,
            2
        );
    }

    /**
     * Synchronize the stored total contribution.
     */
    public function syncTotal(): self
    {
        $this->total_contribution = $this->calculateTotal();

        return $this;
    }

    /**
     * Get employee contribution as a float.
     */
    public function getEmployeeContributionAmount(): float
    {
        return round(
            max(0, (float) $this->employee_contribution),
            2
        );
    }

    /**
     * Get employer contribution as a float.
     */
    public function getEmployerContributionAmount(): float
    {
        return round(
            max(0, (float) $this->employer_contribution),
            2
        );
    }

    /**
     * Get total contribution as a float.
     */
    public function getTotalContributionAmount(): float
    {
        return round(
            max(0, (float) $this->total_contribution),
            2
        );
    }

    /**
     * Get pensionable earnings as a float.
     */
    public function getPensionableEarningsAmount(): float
    {
        return round(
            max(0, (float) $this->pensionable_earnings),
            2
        );
    }

    /**
     * Get tax-deductible pension amount.
     */
    public function getTaxDeductibleAmount(): float
    {
        return round(
            max(0, (float) $this->tax_deductible_amount),
            2
        );
    }

    /**
     * Get non-deductible pension amount.
     */
    public function getNonDeductibleAmount(): float
    {
        return round(
            max(0, (float) $this->non_deductible_amount),
            2
        );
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

    public function isPosted(): bool
    {
        return $this->status === self::STATUS_POSTED;
    }

    public function isRemitted(): bool
    {
        return $this->status === self::STATUS_REMITTED;
    }

    public function isReversed(): bool
    {
        return $this->status === self::STATUS_REVERSED;
    }

    /**
     * Determine whether the contribution has been finalized
     * and should not be recalculated normally.
     */
    public function isFinalized(): bool
    {
        return in_array($this->status, [
            self::STATUS_POSTED,
            self::STATUS_REMITTED,
        ], true);
    }

    /**
     * Determine whether the contribution is available
     * for normal payroll processing.
     */
    public function isActive(): bool
    {
        return in_array($this->status, [
            self::STATUS_CALCULATED,
            self::STATUS_POSTED,
            self::STATUS_REMITTED,
        ], true);
    }

    /**
     * Determine whether the contribution has a monetary value.
     */
    public function hasContribution(): bool
    {
        return $this->getTotalContributionAmount() > 0;
    }

    /**
     * Determine whether the employee has a pension deduction.
     */
    public function hasEmployeeContribution(): bool
    {
        return $this->getEmployeeContributionAmount() > 0;
    }

    /**
     * Determine whether the employer has a pension contribution.
     */
    public function hasEmployerContribution(): bool
    {
        return $this->getEmployerContributionAmount() > 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Status Transitions
    |--------------------------------------------------------------------------
    */

    /**
     * Mark the contribution as posted.
     */
    public function markAsPosted(): bool
    {
        $this->status = self::STATUS_POSTED;

        return $this->save();
    }

    /**
     * Mark the contribution as remitted.
     */
    public function markAsRemitted(): bool
    {
        $this->status = self::STATUS_REMITTED;

        return $this->save();
    }

    /**
     * Mark the contribution as reversed.
     */
    public function markAsReversed(): bool
    {
        $this->status = self::STATUS_REVERSED;

        return $this->save();
    }
}