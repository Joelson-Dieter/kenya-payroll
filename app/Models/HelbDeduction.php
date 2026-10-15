<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class HelbDeduction extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Table
    |--------------------------------------------------------------------------
    */

    protected $table = 'helb_deductions';


    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'employee_id',
        'helb_account_number',
        'loan_reference',
        'deduction_amount',
        'original_loan_amount',
        'outstanding_balance',
        'start_date',
        'end_date',
        'status',
        'is_recurring',
        'notes',
    ];


    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'deduction_amount' => 'decimal:2',
            'original_loan_amount' => 'decimal:2',
            'outstanding_balance' => 'decimal:2',

            'start_date' => 'date',
            'end_date' => 'date',

            'is_recurring' => 'boolean',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Employee attached to this HELB deduction.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope active HELB deductions.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }


    /**
     * Scope inactive HELB deductions.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }


    /**
     * Scope deductions that are effective on a given date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        $date = $date
            ? Carbon::parse($date)->toDateString()
            : now()->toDateString();

        return $query
            ->whereDate('start_date', '<=', $date)
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $date);
            });
    }


    /**
     * Scope recurring deductions.
     */
    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where('is_recurring', true);
    }


    /**
     * Scope non-recurring deductions.
     */
    public function scopeNonRecurring(Builder $query): Builder
    {
        return $query->where('is_recurring', false);
    }


    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the deduction is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }


    /**
     * Determine whether the deduction is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }


    /**
     * Determine whether the deduction is currently effective.
     */
    public function isEffective(?Carbon $date = null): bool
    {
        $date = $date ?? now();

        if ($this->start_date && $date->lt($this->start_date)) {
            return false;
        }

        if ($this->end_date && $date->gt($this->end_date)) {
            return false;
        }

        return true;
    }


    /**
     * Determine whether the loan has an outstanding balance.
     */
    public function hasOutstandingBalance(): bool
    {
        if ($this->outstanding_balance === null) {
            return false;
        }

        return (float) $this->outstanding_balance > 0;
    }


    /**
     * Determine whether the deduction is recurring.
     */
    public function isRecurring(): bool
    {
        return (bool) $this->is_recurring;
    }


    /*
    |--------------------------------------------------------------------------
    | Loan Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Return the outstanding balance as a numeric value.
     */
    public function getOutstandingBalanceValue(): float
    {
        return (float) ($this->outstanding_balance ?? 0);
    }


    /**
     * Return the deduction amount as a numeric value.
     */
    public function getDeductionAmountValue(): float
    {
        return (float) ($this->deduction_amount ?? 0);
    }


    /**
     * Apply a deduction against the outstanding balance.
     *
     * The balance will never be reduced below zero.
     */
    public function applyDeduction(
        float $amount
    ): float {
        $balance = $this->getOutstandingBalanceValue();

        if ($amount <= 0 || $balance <= 0) {
            return $balance;
        }

        $newBalance = max(0, $balance - $amount);

        $this->outstanding_balance = $newBalance;

        return $newBalance;
    }


    /**
     * Determine whether the loan has been fully repaid.
     */
    public function isFullyPaid(): bool
    {
        return $this->outstanding_balance !== null
            && (float) $this->outstanding_balance <= 0;
    }


    /*
    |--------------------------------------------------------------------------
    | Model Boot
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::saving(function (HelbDeduction $deduction) {
            /*
            |--------------------------------------------------------------------------
            | Normalize status
            |--------------------------------------------------------------------------
            */

            if (empty($deduction->status)) {
                $deduction->status = 'active';
            }

            /*
            |--------------------------------------------------------------------------
            | Prevent Negative Financial Values
            |--------------------------------------------------------------------------
            */

            if (
                $deduction->deduction_amount !== null
                && (float) $deduction->deduction_amount < 0
            ) {
                $deduction->deduction_amount = 0;
            }

            if (
                $deduction->original_loan_amount !== null
                && (float) $deduction->original_loan_amount < 0
            ) {
                $deduction->original_loan_amount = 0;
            }

            if (
                $deduction->outstanding_balance !== null
                && (float) $deduction->outstanding_balance < 0
            ) {
                $deduction->outstanding_balance = 0;
            }
        });
    }
}