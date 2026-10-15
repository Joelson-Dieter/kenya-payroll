<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Position extends Model
{
    use HasFactory, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'company_id',
        'department_id',
        'title',
        'code',
        'description',
        'job_level',
        'employment_category',
        'minimum_salary',
        'maximum_salary',
        'is_active',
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
            'company_id' => 'integer',
            'department_id' => 'integer',
            'minimum_salary' => 'decimal:2',
            'maximum_salary' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Default Attributes
    |--------------------------------------------------------------------------
    */

    protected $attributes = [
        'employment_category' => 'permanent',
        'is_active' => true,
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Company that owns this position.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Department to which this position belongs.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Return only active positions.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Return only inactive positions.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     * Filter positions belonging to a company.
     */
    public function scopeForCompany(
        Builder $query,
        int $companyId
    ): Builder {
        return $query->where('company_id', $companyId);
    }

    /**
     * Filter positions belonging to a department.
     */
    public function scopeForDepartment(
        Builder $query,
        int $departmentId
    ): Builder {
        return $query->where('department_id', $departmentId);
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the position is active.
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Determine whether the position is inactive.
     */
    public function isInactive(): bool
    {
        return $this->is_active === false;
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get a formatted position code.
     */
    public function getFormattedCodeAttribute(): string
    {
        return $this->code
            ? strtoupper($this->code)
            : 'NO CODE';
    }

    /**
     * Get a human-readable employment category.
     */
    public function getEmploymentCategoryLabelAttribute(): string
    {
        return match ($this->employment_category) {
            'permanent' => 'Permanent',
            'contract' => 'Contract',
            'temporary' => 'Temporary',
            'casual' => 'Casual',
            'intern' => 'Intern',
            'part_time' => 'Part-time',
            default => ucwords(
                str_replace('_', ' ', $this->employment_category ?? '')
            ),
        };
    }

    /**
     * Get a formatted salary range.
     */
    public function getSalaryRangeAttribute(): string
    {
        $minimum = $this->minimum_salary;
        $maximum = $this->maximum_salary;

        if ($minimum !== null && $maximum !== null) {
            return 'KSh ' .
                number_format((float) $minimum, 2) .
                ' – KSh ' .
                number_format((float) $maximum, 2);
        }

        if ($minimum !== null) {
            return 'From KSh ' .
                number_format((float) $minimum, 2);
        }

        if ($maximum !== null) {
            return 'Up to KSh ' .
                number_format((float) $maximum, 2);
        }

        return 'Not specified';
    }

    /**
     * Get the position's display name including its code.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->code) {
            return $this->title . ' (' . strtoupper($this->code) . ')';
        }

        return $this->title;
    }

    /**
     * Get the company display name safely.
     */
    public function getCompanyNameAttribute(): string
    {
        return $this->company?->display_name
            ?? $this->company?->trading_name
            ?? $this->company?->name
            ?? 'No company assigned';
    }

    /**
     * Get the department display name safely.
     */
    public function getDepartmentNameAttribute(): string
    {
        return $this->department?->name ?? 'No department assigned';
    }

    /*
    |--------------------------------------------------------------------------
    | Validation / Business Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the configured salary range is valid.
     */
    public function hasValidSalaryRange(): bool
    {
        if (
            $this->minimum_salary === null ||
            $this->maximum_salary === null
        ) {
            return true;
        }

        return (float) $this->minimum_salary <=
            (float) $this->maximum_salary;
    }

    /**
     * Determine whether this position has a defined salary range.
     */
    public function hasSalaryRange(): bool
    {
        return $this->minimum_salary !== null
            || $this->maximum_salary !== null;
    }
}