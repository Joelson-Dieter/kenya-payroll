<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class PayrollAdjustment extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Constants
    |--------------------------------------------------------------------------
    */

    public const TYPE_ALLOWANCE = 'allowance';
    public const TYPE_BENEFIT = 'benefit';
    public const TYPE_DEDUCTION = 'deduction';

    public const CALCULATION_FIXED = 'fixed';
    public const CALCULATION_PERCENTAGE = 'percentage';
    public const CALCULATION_PERCENTAGE_OF_BASIC = 'percentage_of_basic';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'employee_id',
        'employee_assignment_id',
        'name',
        'code',
        'adjustment_type',
        'description',
        'calculation_type',
        'default_value',
        'minimum_value',
        'maximum_value',
        'taxable',
        'pensionable',
        'statutory',
        'recurring',
        'sort_order',
        'status',
        'effective_from',
        'effective_to',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'default_value' => 'decimal:2',
            'minimum_value' => 'decimal:2',
            'maximum_value' => 'decimal:2',
            'taxable' => 'boolean',
            'pensionable' => 'boolean',
            'statutory' => 'boolean',
            'recurring' => 'boolean',
            'sort_order' => 'integer',
            'effective_from' => 'date',
            'effective_to' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(
            EmployeeAssignment::class,
            'employee_assignment_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    public function scopeAllowances(Builder $query): Builder
    {
        return $query->where(
            'adjustment_type',
            self::TYPE_ALLOWANCE
        );
    }

    public function scopeBenefits(Builder $query): Builder
    {
        return $query->where(
            'adjustment_type',
            self::TYPE_BENEFIT
        );
    }

    public function scopeDeductions(Builder $query): Builder
    {
        return $query->where(
            'adjustment_type',
            self::TYPE_DEDUCTION
        );
    }

    /**
     * Both allowances and benefits are earnings.
     */
    public function scopeEarnings(Builder $query): Builder
    {
        return $query->whereIn('adjustment_type', [
            self::TYPE_ALLOWANCE,
            self::TYPE_BENEFIT,
        ]);
    }

    public function scopeTaxable(Builder $query): Builder
    {
        return $query->where('taxable', true);
    }

    public function scopeNonTaxable(Builder $query): Builder
    {
        return $query->where('taxable', false);
    }

    public function scopePensionable(Builder $query): Builder
    {
        return $query->where('pensionable', true);
    }

    public function scopeNonPensionable(Builder $query): Builder
    {
        return $query->where('pensionable', false);
    }

    public function scopeStatutory(Builder $query): Builder
    {
        return $query->where('statutory', true);
    }

    public function scopeNonStatutory(Builder $query): Builder
    {
        return $query->where('statutory', false);
    }

    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where('recurring', true);
    }

    public function scopeOneOff(Builder $query): Builder
    {
        return $query->where('recurring', false);
    }

    public function scopeFixed(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_FIXED
        );
    }

    public function scopePercentage(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_PERCENTAGE
        );
    }

    public function scopePercentageOfBasic(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_PERCENTAGE_OF_BASIC
        );
    }

    public function scopeForEmployee(
        Builder $query,
        int $employeeId
    ): Builder {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        if (blank($search)) {
            return $query;
        }

        $search = trim($search);

        return $query->where(function (Builder $query) use ($search) {
            $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /**
     * Find adjustments effective on a given date.
     */
    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        $date = $date
            ? Carbon::parse($date)->toDateString()
            : now()->toDateString();

        return $query
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_from')
                    ->orWhereDate('effective_from', '<=', $date);
            })
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $date);
            });
    }

    /**
     * Active adjustments effective on a particular date.
     */
    public function scopeAvailable(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        return $query
            ->active()
            ->effectiveOn($date);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    /*
    |--------------------------------------------------------------------------
    | Type Helpers
    |--------------------------------------------------------------------------
    */

    public function isAllowance(): bool
    {
        return $this->adjustment_type === self::TYPE_ALLOWANCE;
    }

    public function isBenefit(): bool
    {
        return $this->adjustment_type === self::TYPE_BENEFIT;
    }

    public function isDeduction(): bool
    {
        return $this->adjustment_type === self::TYPE_DEDUCTION;
    }

    public function isEarning(): bool
    {
        return $this->isAllowance() || $this->isBenefit();
    }

    public function isTaxable(): bool
    {
        return (bool) $this->taxable;
    }

    public function isPensionable(): bool
    {
        return (bool) $this->pensionable;
    }

    public function isStatutory(): bool
    {
        return (bool) $this->statutory;
    }

    public function isRecurring(): bool
    {
        return (bool) $this->recurring;
    }

    /*
    |--------------------------------------------------------------------------
    | Calculation Helpers
    |--------------------------------------------------------------------------
    */

    public function isFixed(): bool
    {
        return $this->calculation_type === self::CALCULATION_FIXED;
    }

    public function isPercentage(): bool
    {
        return $this->calculation_type === self::CALCULATION_PERCENTAGE;
    }

    public function isPercentageOfBasic(): bool
    {
        return $this->calculation_type === self::CALCULATION_PERCENTAGE_OF_BASIC;
    }

    /**
     * Calculate the adjustment amount.
     *
     * Fixed:
     * Uses the employee's configured amount.
     *
     * Percentage:
     * Uses the supplied base amount.
     *
     * Percentage of basic:
     * Uses the employee's basic salary.
     */
    public function calculateAmount(
        float $baseAmount = 0,
        ?float $basicSalary = null
    ): float {
        $value = (float) ($this->default_value ?? 0);

        $basicSalary ??= $baseAmount;

        $amount = match ($this->calculation_type) {
            self::CALCULATION_PERCENTAGE =>
                $baseAmount * ($value / 100),

            self::CALCULATION_PERCENTAGE_OF_BASIC =>
                $basicSalary * ($value / 100),

            default => $value,
        };

        return $this->applyLimits($amount);
    }

    /**
     * Apply configured minimum and maximum limits.
     */
    public function applyLimits(float $amount): float
    {
        if ($this->minimum_value !== null) {
            $amount = max(
                $amount,
                (float) $this->minimum_value
            );
        }

        if ($this->maximum_value !== null) {
            $amount = min(
                $amount,
                (float) $this->maximum_value
            );
        }

        return round($amount, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | Status and Effective-Date Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function isEffective(): bool
    {
        return $this->isEffectiveOn(now());
    }

    /**
     * Check whether the adjustment is effective on a given date.
     */
    public function isEffectiveOn(
        Carbon|string|null $date = null
    ): bool {
        $date = $date
            ? Carbon::parse($date)->startOfDay()
            : now()->startOfDay();

        if (
            $this->effective_from !== null
            && $this->effective_from->copy()->startOfDay()->gt($date)
        ) {
            return false;
        }

        if (
            $this->effective_to !== null
            && $this->effective_to->copy()->startOfDay()->lt($date)
        ) {
            return false;
        }

        return true;
    }

    public function isAvailable(
        Carbon|string|null $date = null
    ): bool {
        return $this->isActive()
            && $this->isEffectiveOn($date);
    }

    public function isExpired(): bool
    {
        if ($this->effective_to === null) {
            return false;
        }

        return $this->effective_to
            ->copy()
            ->startOfDay()
            ->lt(now()->startOfDay());
    }

    public function isUpcoming(): bool
    {
        if ($this->effective_from === null) {
            return false;
        }

        return $this->effective_from
            ->copy()
            ->startOfDay()
            ->gt(now()->startOfDay());
    }

    /**
     * Determine whether this adjustment should be applied
     * automatically during a recurring payroll calculation.
     */
    public function shouldApplyAutomatically(
        Carbon|string|null $date = null
    ): bool {
        return $this->isRecurring()
            && $this->isAvailable($date);
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    public function getTypeLabelAttribute(): string
    {
        return match ($this->adjustment_type) {
            self::TYPE_ALLOWANCE => 'Allowance',
            self::TYPE_BENEFIT => 'Benefit',
            self::TYPE_DEDUCTION => 'Deduction',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    (string) $this->adjustment_type
                )
            ),
        };
    }

    public function getCalculationTypeLabelAttribute(): string
    {
        return match ($this->calculation_type) {
            self::CALCULATION_FIXED => 'Fixed Amount',
            self::CALCULATION_PERCENTAGE => 'Percentage',
            self::CALCULATION_PERCENTAGE_OF_BASIC =>
                'Percentage of Basic Salary',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    (string) $this->calculation_type
                )
            ),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->isUpcoming()) {
            return 'Upcoming';
        }

        if ($this->isExpired()) {
            return 'Expired';
        }

        return match ($this->status) {
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
            default => ucfirst((string) $this->status),
        };
    }

    public function getFormattedDefaultValueAttribute(): string
    {
        if ($this->isPercentage() || $this->isPercentageOfBasic()) {
            return number_format(
                (float) $this->default_value,
                2
            ) . '%';
        }

        return number_format(
            (float) $this->default_value,
            2
        );
    }

    public function getFormattedMinimumValueAttribute(): ?string
    {
        return $this->minimum_value === null
            ? null
            : number_format((float) $this->minimum_value, 2);
    }

    public function getFormattedMaximumValueAttribute(): ?string
    {
        return $this->maximum_value === null
            ? null
            : number_format((float) $this->maximum_value, 2);
    }

    public function getFormattedEffectiveFromAttribute(): ?string
    {
        return $this->effective_from?->format('d M Y');
    }

    public function getFormattedEffectiveToAttribute(): ?string
    {
        return $this->effective_to?->format('d M Y');
    }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} ({$this->code})";
    }

    public function getTypeBadgeClassAttribute(): string
    {
        return match ($this->adjustment_type) {
            self::TYPE_ALLOWANCE => 'allowance',
            self::TYPE_BENEFIT => 'benefit',
            self::TYPE_DEDUCTION => 'deduction',
            default => 'default',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Lifecycle Helpers
    |--------------------------------------------------------------------------
    */

    public function activate(): bool
    {
        return $this->update([
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    public function deactivate(): bool
    {
        return $this->update([
            'status' => self::STATUS_INACTIVE,
        ]);
    }
}
