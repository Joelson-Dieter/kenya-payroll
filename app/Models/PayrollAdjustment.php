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

    /**
     * Allowance / benefit / deduction types.
     */
    public const TYPE_ALLOWANCE = 'allowance';

    public const TYPE_BENEFIT = 'benefit';

    public const TYPE_DEDUCTION = 'deduction';

    /**
     * Calculation types.
     */
    public const CALCULATION_FIXED = 'fixed';

    public const CALCULATION_PERCENTAGE = 'percentage';

    public const CALCULATION_PERCENTAGE_OF_BASIC = 'percentage_of_basic';

    /**
     * Statuses.
     */
    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    /**
     * Mass assignable attributes.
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

    /**
     * Attribute casting.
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

    /**
     * Employee assigned to this payroll adjustment.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Employee assignment associated with this payroll adjustment.
     *
     * This connects the adjustment to a specific assignment/history
     * record for the employee.
     */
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

    /**
     * Only active adjustments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Only inactive adjustments.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    /**
     * Allowances only.
     */
    public function scopeAllowances(Builder $query): Builder
    {
        return $query->where(
            'adjustment_type',
            self::TYPE_ALLOWANCE
        );
    }

    /**
     * Benefits only.
     */
    public function scopeBenefits(Builder $query): Builder
    {
        return $query->where(
            'adjustment_type',
            self::TYPE_BENEFIT
        );
    }

    /**
     * Deductions only.
     */
    public function scopeDeductions(Builder $query): Builder
    {
        return $query->where(
            'adjustment_type',
            self::TYPE_DEDUCTION
        );
    }

    /**
     * Taxable adjustments.
     */
    public function scopeTaxable(Builder $query): Builder
    {
        return $query->where('taxable', true);
    }

    /**
     * Non-taxable adjustments.
     */
    public function scopeNonTaxable(Builder $query): Builder
    {
        return $query->where('taxable', false);
    }

    /**
     * Pensionable adjustments.
     */
    public function scopePensionable(Builder $query): Builder
    {
        return $query->where('pensionable', true);
    }

    /**
     * Non-pensionable adjustments.
     */
    public function scopeNonPensionable(Builder $query): Builder
    {
        return $query->where('pensionable', false);
    }

    /**
     * Statutory adjustments.
     */
    public function scopeStatutory(Builder $query): Builder
    {
        return $query->where('statutory', true);
    }

    /**
     * Non-statutory adjustments.
     */
    public function scopeNonStatutory(Builder $query): Builder
    {
        return $query->where('statutory', false);
    }

    /**
     * Recurring adjustments.
     */
    public function scopeRecurring(Builder $query): Builder
    {
        return $query->where('recurring', true);
    }

    /**
     * One-off adjustments.
     */
    public function scopeOneOff(Builder $query): Builder
    {
        return $query->where('recurring', false);
    }

    /**
     * Fixed-value adjustments.
     */
    public function scopeFixed(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_FIXED
        );
    }

    /**
     * Percentage adjustments.
     */
    public function scopePercentage(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_PERCENTAGE
        );
    }

    /**
     * Percentage-of-basic adjustments.
     */
    public function scopePercentageOfBasic(Builder $query): Builder
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_PERCENTAGE_OF_BASIC
        );
    }

    /**
     * Search by name, code or description.
     */
    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        if (!$search) {
            return $query;
        }

        $search = trim($search);

        if ($search === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search) {
            $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /**
     * Find adjustments that are effective on a particular date.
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
     * Adjustments currently available for payroll use.
     */
    public function scopeAvailable(
        Builder $query,
        Carbon|string|null $date = null
    ): Builder {
        return $query
            ->active()
            ->effectiveOn($date);
    }

    /**
     * Order adjustments for payroll/display purposes.
     */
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
     * $baseAmount is used for generic percentage calculations.
     * $basicSalary is used specifically for percentage_of_basic.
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

            default =>
                $value,
        };

        return $this->applyLimits($amount);
    }

    /**
     * Apply minimum and maximum limits.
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
    | Status / Effective-Date Helpers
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

    /**
     * Determine whether this configuration is effective today.
     */
    public function isEffective(): bool
    {
        return $this->isEffectiveOn(now());
    }

    /**
     * Determine whether this configuration is effective on a date.
     */
    public function isEffectiveOn(
        Carbon|string|null $date = null
    ): bool {
        $date = $date
            ? Carbon::parse($date)
            : now();

        $date = $date->startOfDay();

        if (
            $this->effective_from &&
            $this->effective_from->startOfDay()->gt($date)
        ) {
            return false;
        }

        if (
            $this->effective_to &&
            $this->effective_to->startOfDay()->lt($date)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the adjustment is available for payroll
     * on a particular date.
     */
    public function isAvailable(
        Carbon|string|null $date = null
    ): bool {
        return $this->isActive()
            && $this->isEffectiveOn($date);
    }

    public function isExpired(): bool
    {
        if (!$this->effective_to) {
            return false;
        }

        return $this->effective_to
            ->startOfDay()
            ->lt(now()->startOfDay());
    }

    public function isUpcoming(): bool
    {
        if (!$this->effective_from) {
            return false;
        }

        return $this->effective_from
            ->startOfDay()
            ->gt(now()->startOfDay());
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
        if ($this->minimum_value === null) {
            return null;
        }

        return number_format(
            (float) $this->minimum_value,
            2
        );
    }

    public function getFormattedMaximumValueAttribute(): ?string
    {
        if ($this->maximum_value === null) {
            return null;
        }

        return number_format(
            (float) $this->maximum_value,
            2
        );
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
    | State Changes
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