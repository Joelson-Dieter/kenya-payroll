<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Employee extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        // Employee identification
        'employee_number',

        // Personal information
        'first_name',
        'middle_name',
        'last_name',
        'other_name',
        'gender',
        'date_of_birth',
        'national_id',
        'passport_number',

        // Contact information
        'phone',
        'alternative_phone',
        'email',
        'physical_address',
        'city',
        'county',

        // Employment information
        'employment_date',
        'probation_end_date',
        'confirmation_date',
        'employment_type',
        'department',
        'job_title',
        'work_location',
        'supervisor',

        // Payroll information
        'basic_salary',
        'pay_frequency',
        'overtime_eligible',

        // Kenyan statutory information
        'kra_pin',
        'nssf_number',
        'sha_number',

        // Tax / PAYE
        'paye_applicable',
        'tax_relief_applicable',

        // Pension
        'pension_applicable',
        'employee_pension_rate',
        'employer_pension_rate',

        // Payment information
        'payment_method',
        'bank_name',
        'bank_branch',
        'bank_account_name',
        'bank_account_number',
        'mpesa_phone',

        // Next of kin
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_phone',
        'next_of_kin_address',

        // Employment status
        'status',
        'exit_date',
        'exit_reason',

        // Additional information
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            // Dates
            'date_of_birth' => 'date',
            'employment_date' => 'date',
            'probation_end_date' => 'date',
            'confirmation_date' => 'date',
            'exit_date' => 'date',

            // Money
            'basic_salary' => 'decimal:2',

            // Boolean values
            'overtime_eligible' => 'boolean',
            'paye_applicable' => 'boolean',
            'tax_relief_applicable' => 'boolean',
            'pension_applicable' => 'boolean',

            // Pension rates
            'employee_pension_rate' => 'decimal:4',
            'employer_pension_rate' => 'decimal:4',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * All assignment/history records belonging to this employee.
     *
     * Records are kept historically rather than replacing the
     * employee's previous department, position or salary assignment.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(
            EmployeeAssignment::class,
            'employee_id'
        );
    }

    /**
     * All employee-specific payroll adjustments.
     */
    public function payrollAdjustments(): HasMany
    {
        return $this->hasMany(
            EmployeePayrollAdjustment::class,
            'employee_id'
        );
    }

    /**
     * All HELB deduction records belonging to this employee.
     *
     * HELB assignment is stored directly on the helb_deductions
     * table through the employee_id foreign key.
     */
    public function helbDeductions(): HasMany
    {
        return $this->hasMany(
            HelbDeduction::class,
            'employee_id'
        );
    }

    /**
     * Current active employee assignment.
     */
    public function currentAssignment(): ?EmployeeAssignment
    {
        return $this->assignments()
            ->active()
            ->whereDate(
                'effective_from',
                '<=',
                now()->toDateString()
            )
            ->where(function (Builder $query) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        now()->toDateString()
                    );
            })
            ->latest('effective_from')
            ->latest('id')
            ->first();
    }

    /**
     * Current employee payroll adjustments.
     */
    public function currentPayrollAdjustments()
    {
        return $this->payrollAdjustments()
            ->current()
            ->ordered();
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * Get the employee's full name.
     */
    public function getFullNameAttribute(): string
    {
        return collect([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])
            ->filter()
            ->implode(' ');
    }

    /**
     * Get the employee's display name.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->full_name;
    }

    /**
     * Get the employee's initials.
     */
    public function getInitialsAttribute(): string
    {
        return collect([
            $this->first_name,
            $this->last_name,
        ])
            ->filter()
            ->map(
                fn ($name) => mb_strtoupper(
                    mb_substr($name, 0, 1)
                )
            )
            ->implode('');
    }

    /**
     * Get the employee's full legal name including other name.
     */
    public function getFullLegalNameAttribute(): string
    {
        return collect([
            $this->first_name,
            $this->middle_name,
            $this->other_name,
            $this->last_name,
        ])
            ->filter()
            ->implode(' ');
    }

    /**
     * Get formatted basic salary.
     */
    public function getFormattedBasicSalaryAttribute(): string
    {
        return 'KES ' . number_format(
            (float) $this->basic_salary,
            2
        );
    }

    /**
     * Get formatted employment date.
     */
    public function getFormattedEmploymentDateAttribute(): ?string
    {
        return $this->employment_date?->format('d M Y');
    }

    /**
     * Get formatted date of birth.
     */
    public function getFormattedDateOfBirthAttribute(): ?string
    {
        return $this->date_of_birth?->format('d M Y');
    }

    /**
     * Get formatted exit date.
     */
    public function getFormattedExitDateAttribute(): ?string
    {
        return $this->exit_date?->format('d M Y');
    }

    /**
     * Get employment duration in years.
     */
    public function getEmploymentDurationYearsAttribute(): ?int
    {
        if (! $this->employment_date) {
            return null;
        }

        $endDate = $this->exit_date ?? now();

        return $this->employment_date->diffInYears($endDate);
    }

    /**
     * Get human-readable employment type.
     */
    public function getEmploymentTypeLabelAttribute(): string
    {
        return match ($this->employment_type) {
            'permanent' => 'Permanent',
            'contract' => 'Contract',
            'casual' => 'Casual',
            'part_time' => 'Part Time',
            'intern' => 'Intern',
            'apprentice' => 'Apprentice',
            'temporary' => 'Temporary',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    $this->employment_type ?? ''
                )
            ),
        };
    }

    /**
     * Get human-readable pay frequency.
     */
    public function getPayFrequencyLabelAttribute(): string
    {
        return match ($this->pay_frequency) {
            'monthly' => 'Monthly',
            'weekly' => 'Weekly',
            'bi_weekly' => 'Bi-Weekly',
            'daily' => 'Daily',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    $this->pay_frequency ?? ''
                )
            ),
        };
    }

    /**
     * Get human-readable payment method.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'bank' => 'Bank',
            'mpesa' => 'M-Pesa',
            'cash' => 'Cash',
            default => ucfirst(
                $this->payment_method ?? ''
            ),
        };
    }

    /**
     * Get human-readable status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            'suspended' => 'Suspended',
            'terminated' => 'Terminated',
            'resigned' => 'Resigned',
            'retired' => 'Retired',
            default => ucfirst($this->status ?? ''),
        };
    }

    /**
     * Get the current assignment display name.
     */
    public function getCurrentAssignmentNameAttribute(): ?string
    {
        $assignment = $this->currentAssignment();

        return $assignment?->display_name;
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope active employees.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope inactive employees.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope employees currently on payroll.
     */
    public function scopePayrollEligible(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope employees by employment type.
     */
    public function scopeEmploymentType(
        Builder $query,
        string $type
    ): Builder {
        return $query->where(
            'employment_type',
            $type
        );
    }

    /**
     * Scope employees by department.
     *
     * This uses the existing employee department field.
     * Assignment/history uses department_id separately.
     */
    public function scopeDepartment(
        Builder $query,
        string $department
    ): Builder {
        return $query->where(
            'department',
            $department
        );
    }

    /**
     * Scope employees by pay frequency.
     */
    public function scopePayFrequency(
        Builder $query,
        string $frequency
    ): Builder {
        return $query->where(
            'pay_frequency',
            $frequency
        );
    }

    /**
     * Search employees.
     */
    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        if (! $search) {
            return $query;
        }

        $search = trim($search);

        return $query->where(function (Builder $query) use ($search) {
            $query
                ->where(
                    'employee_number',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'first_name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'middle_name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'last_name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'other_name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'national_id',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'kra_pin',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'phone',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'email',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'department',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'job_title',
                    'like',
                    "%{$search}%"
                );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Business Logic Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether the employee is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Determine whether the employee is inactive.
     */
    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    /**
     * Determine whether the employee is eligible for payroll.
     */
    public function isPayrollEligible(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Determine whether PAYE applies to the employee.
     */
    public function isPayeApplicable(): bool
    {
        return $this->paye_applicable;
    }

    /**
     * Determine whether pension applies to the employee.
     */
    public function isPensionApplicable(): bool
    {
        return $this->pension_applicable;
    }

    /**
     * Determine whether the employee currently has an assignment.
     */
    public function hasCurrentAssignment(): bool
    {
        return $this->currentAssignment() !== null;
    }

    /**
     * Activate the employee.
     */
    public function activate(): bool
    {
        return $this->update([
            'status' => 'active',
            'exit_date' => null,
            'exit_reason' => null,
        ]);
    }

    /**
     * Deactivate the employee.
     */
    public function deactivate(): bool
    {
        return $this->update([
            'status' => 'inactive',
        ]);
    }

    /**
     * Terminate the employee.
     */
    public function terminate(
        ?Carbon $exitDate = null,
        ?string $reason = null
    ): bool {
        return $this->update([
            'status' => 'terminated',
            'exit_date' => $exitDate ?? now()->toDateString(),
            'exit_reason' => $reason,
        ]);
    }
}