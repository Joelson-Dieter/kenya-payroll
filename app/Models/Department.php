<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'company_id',
        'name',
        'code',
        'description',
        'department_head_id',
        'status',
        'notes',
    ];

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'company_id' => 'integer',
            'department_head_id' => 'integer',
        ];
    }

    /**
     * Default attribute values.
     */
    protected $attributes = [
        'status' => 'active',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * The company that owns the department.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Department head.
     *
     * This relationship will be connected to Employee once
     * the Employees module has been created.
     *
     * For now, department_head_id is intentionally stored as
     * an unsigned bigint without a foreign key.
     */
    public function departmentHead(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'department_head_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Only active departments.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Only inactive departments.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Departments belonging to a specific company.
     */
    public function scopeForCompany(
        Builder $query,
        int $companyId
    ): Builder {
        return $query->where('company_id', $companyId);
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the department is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Determine whether the department is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * Return a consistently formatted department code.
     */
    public function getFormattedCodeAttribute(): string
    {
        return strtoupper(trim($this->code));
    }

    /**
     * Return the department's display label.
     *
     * Example:
     * Human Resources (HR)
     */
    public function getDisplayNameAttribute(): string
    {
        $code = $this->formatted_code;

        return $code
            ? "{$this->name} ({$code})"
            : $this->name;
    }

    /**
     * Return a readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->isActive()
            ? 'Active'
            : 'Inactive';
    }
}