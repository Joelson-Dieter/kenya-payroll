<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payslip extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Statuses
    |--------------------------------------------------------------------------
    */

    public const STATUS_DRAFT = 'draft';

    public const STATUS_GENERATED = 'generated';

    public const STATUS_ISSUED = 'issued';

    public const STATUS_CANCELLED = 'cancelled';

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'payroll_run_id',
        'payroll_run_item_id',
        'payroll_period_id',
        'employee_id',

        'payslip_number',
        'payroll_period_name',
        'payroll_period_code',
        'period_start',
        'period_end',
        'pay_period_start',
        'pay_period_end',
        'pay_date',

        'days_in_period',
        'days_worked',
        'days_absent',

        'employee_number',
        'employee_name',
        'employment_type',
        'department',
        'job_title',
        'national_id',
        'kra_pin',
        'nssf_number',
        'shif_number',

        'employer_name',
        'employer_address',
        'employer_phone',
        'employer_email',
        'employer_kra_pin',
        'employer_nssf_number',
        'employer_shif_number',

        'currency',

        'basic_salary',
        'housing_allowance',
        'transport_allowance',
        'other_allowances',
        'overtime_pay',
        'bonus',
        'commission',
        'gross_pay',
        'taxable_pay',
        'earnings',

        'paye',
        'personal_relief',
        'insurance_relief',
        'other_reliefs',
        'nssf',
        'shif',
        'housing_levy',

        'loan_deductions',
        'advance_deductions',
        'pension_deductions',
        'other_deductions',
        'unpaid_leave_deduction',
        'deductions',
        'total_deductions',

        'net_pay',

        'employer_nssf',
        'employer_housing_levy',
        'employer_pension',
        'other_employer_contributions',
        'total_employer_contributions',

        'total_employment_cost',
        'employer_contributions',
        'total_payroll_cost',

        'payment_method',
        'payment_reference',

        'status',

        'issued_at',
        'issued_by',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',

        'notes',
        'metadata',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'pay_period_start' => 'date',
            'pay_period_end' => 'date',
            'pay_date' => 'date',

            'days_in_period' => 'decimal:2',
            'days_worked' => 'decimal:2',
            'days_absent' => 'decimal:2',

            'basic_salary' => 'decimal:2',
            'housing_allowance' => 'decimal:2',
            'transport_allowance' => 'decimal:2',
            'other_allowances' => 'decimal:2',
            'overtime_pay' => 'decimal:2',
            'bonus' => 'decimal:2',
            'commission' => 'decimal:2',
            'gross_pay' => 'decimal:2',
            'taxable_pay' => 'decimal:2',

            'paye' => 'decimal:2',
            'personal_relief' => 'decimal:2',
            'insurance_relief' => 'decimal:2',
            'other_reliefs' => 'decimal:2',
            'nssf' => 'decimal:2',
            'shif' => 'decimal:2',
            'housing_levy' => 'decimal:2',

            'loan_deductions' => 'decimal:2',
            'advance_deductions' => 'decimal:2',
            'pension_deductions' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'unpaid_leave_deduction' => 'decimal:2',
            'total_deductions' => 'decimal:2',

            'net_pay' => 'decimal:2',

            'employer_nssf' => 'decimal:2',
            'employer_housing_levy' => 'decimal:2',
            'employer_pension' => 'decimal:2',
            'other_employer_contributions' => 'decimal:2',
            'total_employer_contributions' => 'decimal:2',

            'total_employment_cost' => 'decimal:2',
            'employer_contributions' => 'decimal:2',
            'total_payroll_cost' => 'decimal:2',

            'earnings' => 'array',
            'deductions' => 'array',
            'metadata' => 'array',

            'issued_at' => 'datetime',
            'cancelled_at' => 'datetime',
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

    public function payrollRunItem(): BelongsTo
    {
        return $this->belongsTo(PayrollRunItem::class);
    }

    public function payrollPeriod(): BelongsTo
    {
        return $this->belongsTo(PayrollPeriod::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    /**
     * Email delivery history for this payslip.
     */
    public function emailDeliveries(): HasMany
    {
        return $this->hasMany(
            PayslipEmailDelivery::class,
            'payslip_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Display Helpers
    |--------------------------------------------------------------------------
    */

    public function displayEmployeeName(): string
    {
        if (filled($this->employee_name)) {
            return trim($this->employee_name);
        }

        $employee = $this->employee;

        if ($employee) {
            $parts = array_filter([
                $employee->first_name ?? null,
                $employee->middle_name ?? null,
                $employee->last_name ?? null,
                $employee->other_name ?? null,
            ], fn ($value) => filled($value));

            if ($parts !== []) {
                return trim(implode(' ', $parts));
            }

            if (filled($employee->name ?? null)) {
                return trim((string) $employee->name);
            }
        }

        return $this->displayEmployeeNumber() !== 'N/A'
            ? $this->displayEmployeeNumber()
            : 'Employee';
    }

    public function displayEmployeeNumber(): string
    {
        return (string) (
            $this->employee_number
            ?: $this->employee?->employee_number
            ?: 'N/A'
        );
    }

    public function displayPeriod(): string
    {
        if (filled($this->payroll_period_name)) {
            return (string) $this->payroll_period_name;
        }

        $period = $this->payrollPeriod
            ?? $this->payrollRun?->payrollPeriod;

        if ($period && filled($period->name ?? null)) {
            return (string) $period->name;
        }

        $start = $this->period_start
            ?? $this->pay_period_start
            ?? $period?->start_date;

        $end = $this->period_end
            ?? $this->pay_period_end
            ?? $period?->end_date;

        if ($start && $end) {
            return $this->formatDate($start)
                . ' - '
                . $this->formatDate($end);
        }

        return 'Payroll Period';
    }

    public function displayPayslipNumber(): string
    {
        return (string) ($this->payslip_number ?: 'N/A');
    }

    public function displayPayDate(): ?string
    {
        return $this->pay_date
            ? $this->formatDate($this->pay_date)
            : null;
    }

    protected function formatDate(mixed $date): string
    {
        if ($date instanceof \DateTimeInterface) {
            return $date->format('d M Y');
        }

        return \Illuminate\Support\Carbon::parse($date)
            ->format('d M Y');
    }

    /*
    |--------------------------------------------------------------------------
    | Earnings
    |--------------------------------------------------------------------------
    */

    public function earningsList(): array
    {
        $stored = $this->earnings;

        if (is_array($stored) && $stored !== []) {
            return $this->normalizeBreakdown($stored);
        }

        $earnings = [];

        $this->addBreakdownItem(
            $earnings,
            'Basic Salary',
            $this->basic_salary,
            true
        );

        $this->addBreakdownItem(
            $earnings,
            'Housing Allowance',
            $this->housing_allowance
        );

        $this->addBreakdownItem(
            $earnings,
            'Transport Allowance',
            $this->transport_allowance
        );

        $this->addBreakdownItem(
            $earnings,
            'Other Allowances',
            $this->other_allowances
        );

        $this->addBreakdownItem(
            $earnings,
            'Overtime',
            $this->overtime_pay
        );

        $this->addBreakdownItem(
            $earnings,
            'Bonus',
            $this->bonus
        );

        $this->addBreakdownItem(
            $earnings,
            'Commission',
            $this->commission
        );

        return $this->normalizeBreakdown($earnings);
    }

    /*
    |--------------------------------------------------------------------------
    | Deductions
    |--------------------------------------------------------------------------
    */

    /**
     * Return the complete employee deduction breakdown.
     *
     * The detailed adjustment lines are taken from the payslip's
     * saved deductions first, then from the linked payroll run item.
     *
     * Statutory deductions and pension are read separately so they
     * are not lost when the snapshot only contains adjustment lines.
     */
    public function deductionsList(): array
    {
        $runItem = $this->payrollRunItem;

        /*
         * Prefer the breakdown saved on the payslip.
         *
         * If it is empty, use the payroll run item's detailed snapshot.
         */
        $stored = $this->deductions;

        if (! is_array($stored) || $stored === []) {
            $stored = $runItem?->deductions_snapshot;
        }

        if (! is_array($stored) || $stored === []) {
            $stored = $runItem?->deductions;
        }

        if (! is_array($stored)) {
            $stored = [];
        }

        $deductions = [];

        /*
         * Statutory deductions.
         */
        $this->addBreakdownItem(
            $deductions,
            'PAYE',
            $this->paye
        );

        $this->addBreakdownItem(
            $deductions,
            'NSSF',
            $this->nssf
        );

        $this->addBreakdownItem(
            $deductions,
            'SHIF',
            $this->shif
        );

        $this->addBreakdownItem(
            $deductions,
            'Housing Levy',
            $this->housing_levy
        );

        /*
         * Employee pension contribution.
         */
        $this->addBreakdownItem(
            $deductions,
            'Pension',
            $this->pension_deductions
        );

        /*
         * Separate loan and advance deductions.
         */
        $this->addBreakdownItem(
            $deductions,
            'Loan Deduction',
            $this->loan_deductions
        );

        $this->addBreakdownItem(
            $deductions,
            'Salary Advance',
            $this->advance_deductions
        );

        /*
         * Unpaid leave deduction.
         */
        $this->addBreakdownItem(
            $deductions,
            'Unpaid Leave',
            $this->unpaid_leave_deduction
        );

        /*
         * Detailed adjustment lines.
         *
         * This is where SACCO Contribution, SACCO Loan Repayment,
         * HELB and other configured employee deductions are displayed.
         */
        $detailedLines = $this->normalizeBreakdown($stored);

        foreach ($detailedLines as $line) {
            $deductions[] = $line;
        }

        /*
         * If no detailed adjustment lines exist, fall back to the
         * aggregate other_deductions field.
         *
         * Do not add this aggregate when detailed lines exist because
         * it already includes those same adjustment deductions.
         */
        if ($detailedLines === []) {
            $this->addBreakdownItem(
                $deductions,
                'Other Deductions',
                $this->other_deductions
            );
        }

        return $this->normalizeBreakdown($deductions);
    }

    /**
     * Normalize associative and list-based breakdown data.
     *
     * Exact duplicate labels and amounts are removed.
     * Items with the same label but different amounts are retained.
     */
    protected function normalizeBreakdown(array $items): array
    {
        $result = [];

        $seen = [];

        foreach ($items as $key => $item) {
            if (is_array($item)) {
                $label = $item['label']
                    ?? $item['name']
                    ?? $item['description']
                    ?? (is_string($key) ? $key : 'Item');

                $amount = $item['amount']
                    ?? $item['value']
                    ?? $item['total']
                    ?? $item['calculated_amount']
                    ?? $item['employee_amount']
                    ?? 0;
            } elseif (is_object($item)) {
                $label = $item->label
                    ?? $item->name
                    ?? $item->description
                    ?? (is_string($key) ? $key : 'Item');

                $amount = $item->amount
                    ?? $item->value
                    ?? $item->total
                    ?? $item->calculated_amount
                    ?? $item->employee_amount
                    ?? 0;
            } else {
                $label = is_string($key) ? $key : 'Item';

                $amount = $item;
            }

            $label = trim((string) $label);

            $label = $label !== '' ? $label : 'Item';

            $amount = round((float) $amount, 2);

            $identity = mb_strtolower($label)
                . '|'
                . number_format($amount, 2, '.', '');

            if (isset($seen[$identity])) {
                continue;
            }

            $seen[$identity] = true;

            $result[] = [
                'label' => $label,
                'amount' => $amount,
            ];
        }

        return $result;
    }

    protected function addBreakdownItem(
        array &$items,
        string $label,
        mixed $amount,
        bool $always = false
    ): void {
        $amount = round((float) $amount, 2);

        if ($always || $amount != 0.0) {
            $items[] = [
                'label' => $label,
                'amount' => $amount,
            ];
        }
    }

    protected function humanizeBreakdownLabel(string $label): string
    {
        return str($label)
            ->replace(['_', '-'], ' ')
            ->headline()
            ->toString();
    }

    /*
    |--------------------------------------------------------------------------
    | Earnings Totals
    |--------------------------------------------------------------------------
    */

    public function getTotalAdditionalEarningsAttribute(): float
    {
        return round(
            (float) $this->housing_allowance
            + (float) $this->transport_allowance
            + (float) $this->other_allowances
            + (float) $this->overtime_pay
            + (float) $this->bonus
            + (float) $this->commission,
            2
        );
    }

    public function earningsBreakdownTotal(): float
    {
        $total = 0.0;

        foreach ($this->earningsList() as $item) {
            if (mb_strtolower(trim($item['label'])) === 'gross pay') {
                continue;
            }

            $total += (float) $item['amount'];
        }

        return round($total, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | Deduction Totals
    |--------------------------------------------------------------------------
    */

    public function deductionsBreakdownTotal(): float
    {
        $total = 0.0;

        foreach ($this->deductionsList() as $item) {
            if (in_array(
                mb_strtolower(trim($item['label'])),
                ['total deductions', 'deductions total'],
                true
            )) {
                continue;
            }

            $total += (float) $item['amount'];
        }

        return round($total, 2);
    }

    /**
     * Calculate total deductions from the complete breakdown.
     *
     * If no breakdown is available, use the stored deduction columns.
     */
    public function calculatedTotalDeductions(): float
    {
        $breakdown = $this->deductionsList();

        if ($breakdown !== []) {
            return $this->deductionsBreakdownTotal();
        }

        return round(
            (float) $this->paye
            + (float) $this->nssf
            + (float) $this->shif
            + (float) $this->housing_levy
            + (float) $this->loan_deductions
            + (float) $this->advance_deductions
            + (float) $this->pension_deductions
            + (float) $this->other_deductions
            + (float) $this->unpaid_leave_deduction,
            2
        );
    }

    public function getTotalOtherDeductionsAttribute(): float
    {
        return round(
            (float) $this->loan_deductions
            + (float) $this->advance_deductions
            + (float) $this->pension_deductions
            + (float) $this->other_deductions
            + (float) $this->unpaid_leave_deduction,
            2
        );
    }

    public function getCalculatedDeductionsAttribute(): float
    {
        return $this->calculatedTotalDeductions();
    }

    /*
    |--------------------------------------------------------------------------
    | Net Pay
    |--------------------------------------------------------------------------
    */

    public function calculatedNetPay(): float
    {
        return round(
            (float) $this->gross_pay
            - $this->calculatedTotalDeductions(),
            2
        );
    }

    public function getCalculatedNetPayAttribute(): float
    {
        return $this->calculatedNetPay();
    }

    /*
    |--------------------------------------------------------------------------
    | Employer Contributions and Payroll Cost
    |--------------------------------------------------------------------------
    */

    public function calculatedEmployerContributions(): float
    {
        $calculated = round(
            (float) $this->employer_nssf
            + (float) $this->employer_housing_levy
            + (float) $this->employer_pension
            + (float) $this->other_employer_contributions,
            2
        );

        $stored = (float) (
            $this->attributes['total_employer_contributions'] ?? 0
        );

        return $stored > 0 ? round($stored, 2) : $calculated;
    }

    public function getTotalEmployerContributionsAttribute(): float
    {
        return $this->calculatedEmployerContributions();
    }

    public function getTotalEmployerCostAttribute(): float
    {
        $stored = (float) (
            $this->attributes['total_employment_cost'] ?? 0
        );

        if ($stored > 0) {
            return round($stored, 2);
        }

        return round(
            (float) $this->gross_pay
            + $this->calculatedEmployerContributions(),
            2
        );
    }

    public function totalEmployerCost(): float
    {
        return $this->getTotalEmployerCostAttribute();
    }

    public function getTotalPayrollCostAttribute(): float
    {
        $stored = (float) (
            $this->attributes['total_payroll_cost'] ?? 0
        );

        if ($stored > 0) {
            return round($stored, 2);
        }

        return $this->getTotalEmployerCostAttribute();
    }

    public function getTotalEmploymentCostAttribute(): float
    {
        $stored = (float) (
            $this->attributes['total_employment_cost'] ?? 0
        );

        if ($stored > 0) {
            return round($stored, 2);
        }

        return $this->getTotalEmployerCostAttribute();
    }

    public function getTotalReliefsAttribute(): float
    {
        return round(
            (float) $this->personal_relief
            + (float) $this->insurance_relief
            + (float) $this->other_reliefs,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Status Helpers
    |--------------------------------------------------------------------------
    */

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isGenerated(): bool
    {
        return $this->status === self::STATUS_GENERATED;
    }

    public function isIssued(): bool
    {
        return $this->status === self::STATUS_ISSUED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function isLocked(): bool
    {
        return $this->isIssued() || $this->isCancelled();
    }

    public function canBeEdited(): bool
    {
        return $this->isDraft() || $this->isGenerated();
    }

    public function canBeIssued(): bool
    {
        return $this->isDraft() || $this->isGenerated();
    }

    public function canBeCancelled(): bool
    {
        return $this->isIssued() || $this->isGenerated();
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeGenerated(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_GENERATED);
    }

    public function scopeIssued(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ISSUED);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeForPayrollRun(
        Builder $query,
        int $payrollRunId
    ): Builder {
        return $query->where('payroll_run_id', $payrollRunId);
    }

    public function scopeForPayrollPeriod(
        Builder $query,
        int $payrollPeriodId
    ): Builder {
        return $query->where('payroll_period_id', $payrollPeriodId);
    }

    /*
    |--------------------------------------------------------------------------
    | Status Options
    |--------------------------------------------------------------------------
    */

    public static function statusOptions(): array
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_GENERATED => 'Generated',
            self::STATUS_ISSUED => 'Issued',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }
}
