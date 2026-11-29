<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollPeriod extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_OPEN = 'open';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_PROCESSED = 'processed';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_PAID = 'paid';

    public const STATUS_CLOSED = 'closed';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'company_id',
        'name',
        'code',
        'start_date',
        'end_date',
        'pay_date',
        'status',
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
            'start_date' => 'date',
            'end_date' => 'date',
            'pay_date' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Status Options
    |--------------------------------------------------------------------------
    */

    public static function statuses(): array
    {
        return [
            self::STATUS_OPEN => 'Open',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_PROCESSED => 'Processed',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_PAID => 'Paid',
            self::STATUS_CLOSED => 'Closed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Status Label
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        return self::statuses()[$this->status]
            ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    /*
    |--------------------------------------------------------------------------
    | Status Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }

    public function scopeProcessed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PROCESSED);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CLOSED);
    }

    /**
     * All payroll periods that have not been permanently closed.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_CLOSED);
    }

    /**
     * Find payroll periods containing a specific date.
     */
    public function scopeContainingDate(
        Builder $query,
        Carbon|string $date
    ): Builder {
        $date = $date instanceof Carbon
            ? $date->copy()->startOfDay()
            : Carbon::parse($date)->startOfDay();

        return $query
            ->whereDate('start_date', '<=', $date->toDateString())
            ->whereDate('end_date', '>=', $date->toDateString());
    }

    /**
     * Find payroll periods that overlap a supplied date range.
     *
     * Inclusive range logic is used:
     *
     * Existing: 01 Sep - 30 Sep
     * New:      30 Sep - 31 Oct
     *
     * These periods overlap because 30 Sep belongs to both ranges.
     */
    public function scopeOverlapping(
        Builder $query,
        Carbon|string $startDate,
        Carbon|string $endDate
    ): Builder {
        $startDate = $startDate instanceof Carbon
            ? $startDate->copy()->startOfDay()
            : Carbon::parse($startDate)->startOfDay();

        $endDate = $endDate instanceof Carbon
            ? $endDate->copy()->startOfDay()
            : Carbon::parse($endDate)->startOfDay();

        return $query
            ->whereDate('start_date', '<=', $endDate->toDateString())
            ->whereDate('end_date', '>=', $startDate->toDateString());
    }

    /*
    |--------------------------------------------------------------------------
    | Status Checks
    |--------------------------------------------------------------------------
    */

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function isProcessing(): bool
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    public function isProcessed(): bool
    {
        return $this->status === self::STATUS_PROCESSED;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    public function isActive(): bool
    {
        return ! $this->isClosed();
    }

    /*
    |--------------------------------------------------------------------------
    | Editability
    |--------------------------------------------------------------------------
    |
    | A payroll period may only be edited while it is Open.
    |
    */

    public function isEditable(): bool
    {
        return $this->isOpen();
    }

    /*
    |--------------------------------------------------------------------------
    | Deletability
    |--------------------------------------------------------------------------
    |
    | A payroll period may only be deleted while it is Open.
    |
    */

    public function isDeletable(): bool
    {
        return $this->isOpen();
    }

    /*
    |--------------------------------------------------------------------------
    | Workflow Methods
    |--------------------------------------------------------------------------
    */

    public function open(): bool
    {
        return $this->update([
            'status' => self::STATUS_OPEN,
        ]);
    }

    public function startProcessing(): bool
    {
        return $this->update([
            'status' => self::STATUS_PROCESSING,
        ]);
    }

    public function markProcessed(): bool
    {
        return $this->update([
            'status' => self::STATUS_PROCESSED,
        ]);
    }

    public function approve(): bool
    {
        return $this->update([
            'status' => self::STATUS_APPROVED,
        ]);
    }

    public function markPaid(): bool
    {
        return $this->update([
            'status' => self::STATUS_PAID,
        ]);
    }

    public function close(): bool
    {
        return $this->update([
            'status' => self::STATUS_CLOSED,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Period Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Return the inclusive number of calendar days in the payroll period.
     *
     * Examples:
     *
     * 01 Sep 2026 - 30 Sep 2026 = 30 days
     * 01 Oct 2026 - 31 Oct 2026 = 31 days
     * 01 Feb 2026 - 28 Feb 2026 = 28 days
     * 01 Feb 2028 - 29 Feb 2028 = 29 days
     */
    public function days(): int
    {
        if (! $this->start_date || ! $this->end_date) {
            return 0;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Allow Blade and other application code to use:
     *
     * $payrollPeriod->days
     */
    public function getDaysAttribute(): int
    {
        return $this->days();
    }

    /**
     * Human-friendly payroll period date range.
     */
    public function getDisplayPeriodAttribute(): string
    {
        if (! $this->start_date || ! $this->end_date) {
            return '';
        }

        return $this->start_date->format('d M Y')
            . ' - '
            . $this->end_date->format('d M Y');
    }

    /**
     * Formatted pay date.
     */
    public function getFormattedPayDateAttribute(): ?string
    {
        return $this->pay_date?->format('d M Y');
    }

    /**
     * Return the payroll period duration with correct singular/plural text.
     *
     * Example:
     * 30 days
     * 1 day
     */
    public function getDurationLabelAttribute(): string
    {
        $days = $this->days();

        return $days . ' ' . ($days === 1 ? 'day' : 'days');
    }

    /**
     * Return a compact period label.
     *
     * Example:
     * Sep 2026
     */
    public function getMonthLabelAttribute(): string
    {
        if (! $this->start_date) {
            return '';
        }

        return $this->start_date->format('M Y');
    }

    /**
     * Determine whether the payroll period dates are valid.
     */
    public function hasValidDateRange(): bool
    {
        if (! $this->start_date || ! $this->end_date) {
            return false;
        }

        return $this->start_date->lte($this->end_date);
    }

    /*
    |--------------------------------------------------------------------------
    | Static Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get the most recently created/latest payroll period.
     */
    public static function latestPeriod(): ?self
    {
        return static::query()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Get the payroll period containing today's date.
     */
    public static function currentPeriod(): ?self
    {
        return static::query()
            ->containingDate(now())
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Get the latest currently open payroll period.
     */
    public static function currentOpenPeriod(): ?self
    {
        return static::query()
            ->open()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->first();
    }
    public function company(): BelongsTo
    {
    return $this->belongsTo(Company::class);
    }
}