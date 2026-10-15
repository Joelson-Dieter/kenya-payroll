<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class EmployeeAssignment extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_ACTIVE = 'active';

    public const STATUS_ENDED = 'ended';

    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'employee_id',
        'department_id',
        'position_id',
        'employment_type',
        'work_location',
        'supervisor_id',
        'basic_salary',
        'salary_frequency',
        'effective_from',
        'effective_to',
        'status',
        'reason',
        'notes',
        'created_by',
        'updated_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'employee_id' => 'integer',
            'department_id' => 'integer',
            'position_id' => 'integer',
            'supervisor_id' => 'integer',
            'basic_salary' => 'decimal:2',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id'
        );
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(
            Department::class,
            'department_id'
        );
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(
            Position::class,
            'position_id'
        );
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'supervisor_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    public function payrollAdjustments(): HasMany
    {
        return $this->hasMany(
            EmployeePayrollAdjustment::class,
            'employee_assignment_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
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

    public function scopeActive(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            self::STATUS_ACTIVE
        );
    }

    public function scopeEnded(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            self::STATUS_ENDED
        );
    }

    public function scopeEffectiveOn(
        Builder $query,
        Carbon|string $date
    ): Builder {
        $date = $date instanceof Carbon
            ? $date->toDateString()
            : Carbon::parse($date)->toDateString();

        return $query
            ->whereDate('effective_from', '<=', $date)
            ->where(function (Builder $query) use ($date) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $date);
            });
    }

    public function scopeCurrent(
        Builder $query
    ): Builder {
        return $query
            ->active()
            ->effectiveOn(now());
    }

    public function scopeUpcoming(
        Builder $query
    ): Builder {
        return $query
            ->whereDate(
                'effective_from',
                '>',
                now()->toDateString()
            )
            ->orderBy('effective_from');
    }

    public function scopeHistory(
        Builder $query
    ): Builder {
        return $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id');
    }

    public function scopeOrdered(
        Builder $query
    ): Builder {
        return $query
            ->orderByDesc('effective_from')
            ->orderByDesc('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isEnded(): bool
    {
        return $this->status === self::STATUS_ENDED;
    }

    public function isCurrent(): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        return $this->isEffectiveOn(
            now()->toDateString()
        );
    }

    public function isUpcoming(): bool
    {
        return $this->effective_from !== null
            && $this->effective_from->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->effective_to !== null
            && $this->effective_to->isBefore(
                now()->startOfDay()
            );
    }

    public function isEffectiveOn(
        Carbon|string $date
    ): bool {
        $date = $date instanceof Carbon
            ? $date->copy()->startOfDay()
            : Carbon::parse($date)->startOfDay();

        $from = $this->effective_from
            ? $this->effective_from->copy()->startOfDay()
            : null;

        $to = $this->effective_to
            ? $this->effective_to->copy()->endOfDay()
            : null;

        if ($from !== null && $date->lt($from)) {
            return false;
        }

        if ($to !== null && $date->gt($to)) {
            return false;
        }

        return true;
    }

    public function overlaps(
        Carbon|string $effectiveFrom,
        Carbon|string|null $effectiveTo = null
    ): bool {
        $effectiveFrom = $effectiveFrom instanceof Carbon
            ? $effectiveFrom->copy()->startOfDay()
            : Carbon::parse($effectiveFrom)->startOfDay();

        $effectiveTo = $effectiveTo
            ? (
                $effectiveTo instanceof Carbon
                    ? $effectiveTo->copy()->endOfDay()
                    : Carbon::parse($effectiveTo)->endOfDay()
            )
            : null;

        $thisFrom = $this->effective_from
            ? $this->effective_from->copy()->startOfDay()
            : null;

        $thisTo = $this->effective_to
            ? $this->effective_to->copy()->endOfDay()
            : null;

        if ($thisFrom === null) {
            return false;
        }

        if (
            $effectiveTo !== null
            && $thisFrom->gt($effectiveTo)
        ) {
            return false;
        }

        if (
            $thisTo !== null
            && $effectiveFrom->gt($thisTo)
        ) {
            return false;
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Display Accessors
    |--------------------------------------------------------------------------
    */

    public function getEmployeeNameAttribute(): string
    {
        if (! $this->employee) {
            return '—';
        }

        return trim(
            collect([
                $this->employee->first_name ?? null,
                $this->employee->middle_name ?? null,
                $this->employee->last_name ?? null,
            ])
                ->filter()
                ->implode(' ')
        ) ?: 'Employee #' . $this->employee_id;
    }

    public function getDepartmentNameAttribute(): string
    {
        return $this->department?->name ?? '—';
    }

    public function getPositionNameAttribute(): string
    {
        return $this->position?->name ?? '—';
    }

    public function getSupervisorNameAttribute(): string
    {
        if (! $this->supervisor) {
            return '—';
        }

        return trim(
            collect([
                $this->supervisor->first_name ?? null,
                $this->supervisor->middle_name ?? null,
                $this->supervisor->last_name ?? null,
            ])
                ->filter()
                ->implode(' ')
        ) ?: 'Employee #' . $this->supervisor_id;
    }

    public function getBasicSalaryFormattedAttribute(): string
    {
        if ($this->basic_salary === null) {
            return '—';
        }

        return number_format(
            (float) $this->basic_salary,
            2
        );
    }

    public function getEffectiveFromFormattedAttribute(): string
    {
        return $this->effective_from
            ? $this->effective_from->format('d M Y')
            : '—';
    }

    public function getEffectiveToFormattedAttribute(): string
    {
        return $this->effective_to
            ? $this->effective_to->format('d M Y')
            : 'Open-ended';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_ENDED => 'Ended',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    (string) $this->status
                )
            ),
        };
    }
}
