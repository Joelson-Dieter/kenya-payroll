<?php

namespace App\Services\Payroll;

use App\Models\Employee;
use App\Models\EmployeePensionEnrollment;
use App\Models\PensionContribution;
use App\Models\PensionScheme;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PensionService
{
    /**
     * Default monthly tax-deductible pension contribution limit.
     */
    public const DEFAULT_TAX_DEDUCTIBLE_LIMIT = 30000.00;

    /*
    |--------------------------------------------------------------------------
    | Pension Calculation
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate pension contribution for an employee.
     *
     * This method does not persist anything. It only calculates the
     * employee and employer pension amounts from the employee's
     * active enrollment and pension scheme.
     */
    public function calculate(
        Employee $employee,
        float $pensionableEarnings,
        ?PayrollPeriod $period = null,
        ?PayrollRun $payrollRun = null,
        ?PayrollRunItem $payrollRunItem = null
    ): array {
        $pensionableEarnings = $this->validateAmount(
            $pensionableEarnings,
            'pensionable_earnings'
        );

        $effectiveDate = $this->getEffectiveDate(
            $period,
            $payrollRun,
            $payrollRunItem
        );

        $enrollment = $this->getActiveEnrollment(
            $employee,
            $effectiveDate
        );

        if (! $enrollment) {
            return $this->emptyCalculation(
                $employee,
                $pensionableEarnings,
                $effectiveDate
            );
        }

        $scheme = $this->getScheme($enrollment);

        if (! $scheme) {
            throw ValidationException::withMessages([
                'pension_scheme' =>
                    'The employee has a pension enrollment without a valid pension scheme.',
            ]);
        }

        if (
            $effectiveDate !== null
            && ! $this->schemeIsEffective(
                $scheme,
                $effectiveDate
            )
        ) {
            return $this->emptyCalculation(
                $employee,
                $pensionableEarnings,
                $effectiveDate
            );
        }

        $basis = $this->getContributionBasis(
            $enrollment,
            $scheme
        );

        $basisAmount = $this->calculateBasisAmount(
            $pensionableEarnings,
            $basis
        );

        $employeeContributionType =
            $this->getEmployeeContributionType(
                $enrollment,
                $scheme
            );

        $employeeContributionRate =
            $this->getEmployeeContributionRate(
                $enrollment,
                $scheme
            );

        $employeeFixedAmount =
            $this->getEmployeeFixedAmount(
                $enrollment,
                $scheme
            );

        $employerContributionType =
            $this->getEmployerContributionType(
                $enrollment,
                $scheme
            );

        $employerContributionRate =
            $this->getEmployerContributionRate(
                $enrollment,
                $scheme
            );

        $employerFixedAmount =
            $this->getEmployerFixedAmount(
                $enrollment,
                $scheme
            );

        $employeeContribution =
            $this->calculateContributionAmount(
                $basisAmount,
                $employeeContributionType,
                $employeeContributionRate,
                $employeeFixedAmount
            );

        $employerContribution =
            $this->calculateContributionAmount(
                $basisAmount,
                $employerContributionType,
                $employerContributionRate,
                $employerFixedAmount
            );

        $maximumContribution =
            $this->getMaximumContribution(
                $enrollment,
                $scheme
            );

        $employeeContribution = $this->applyMaximum(
            $employeeContribution,
            $maximumContribution
        );

        $employerContribution = $this->applyMaximum(
            $employerContribution,
            $maximumContribution
        );

        $taxDeductibleLimit =
            $this->getTaxDeductibleLimit($scheme);

        $taxDeductibleAmount = round(
            min(
                $employeeContribution,
                $taxDeductibleLimit
            ),
            2
        );

        $nonDeductibleAmount = round(
            max(
                0,
                $employeeContribution - $taxDeductibleAmount
            ),
            2
        );

        $totalContribution = round(
            $employeeContribution
            + $employerContribution,
            2
        );

        return [
            'employee_id' => $employee->id,

            'pension_scheme_id' =>
                $scheme->id,

            'employee_pension_enrollment_id' =>
                $enrollment->id,

            'pensionable_earnings' =>
                round($pensionableEarnings, 2),

            'contribution_basis' =>
                $basis,

            'employee_contribution_type' =>
                $employeeContributionType,

            'employee_contribution_rate' =>
                $employeeContributionRate ?? 0.00,

            'employee_fixed_amount' =>
                $employeeFixedAmount ?? 0.00,

            /*
             * These aliases are retained for PayrollProcessingService
             * and other calculation consumers.
             */
            'employee_amount' =>
                round($employeeContribution, 2),

            'employee_contribution' =>
                round($employeeContribution, 2),

            'employer_contribution_type' =>
                $employerContributionType,

            'employer_contribution_rate' =>
                $employerContributionRate ?? 0.00,

            'employer_fixed_amount' =>
                $employerFixedAmount ?? 0.00,

            'employer_amount' =>
                round($employerContribution, 2),

            'employer_contribution' =>
                round($employerContribution, 2),

            'total_amount' =>
                $totalContribution,

            'total_contribution' =>
                $totalContribution,

            'tax_deductible_amount' =>
                $taxDeductibleAmount,

            'non_deductible_amount' =>
                $nonDeductibleAmount,

            'tax_deductible_limit' =>
                round($taxDeductibleLimit, 2),

            'effective_date' =>
                $effectiveDate
                    ? Carbon::parse($effectiveDate)->toDateString()
                    : null,

            'maximum_contribution' =>
                $maximumContribution !== null
                    ? round($maximumContribution, 2)
                    : null,

            'scheme' =>
                $scheme,

            'enrollment' =>
                $enrollment,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Contribution Persistence
    |--------------------------------------------------------------------------
    */

    /**
     * Create a pension contribution snapshot for a payroll run.
     *
     * Existing contribution records for the same employee and payroll
     * run are returned instead of creating duplicates.
     */
    public function createContribution(
        Employee $employee,
        PayrollPeriod $period,
        PayrollRun $payrollRun,
        float $pensionableEarnings,
        ?PayrollRunItem $payrollRunItem = null
    ): ?PensionContribution {
        $calculation = $this->calculate(
            $employee,
            $pensionableEarnings,
            $period,
            $payrollRun,
            $payrollRunItem
        );

        if (
            $calculation['employee_amount'] <= 0
            && $calculation['employer_amount'] <= 0
        ) {
            return null;
        }

        return DB::transaction(
            function () use (
                $employee,
                $period,
                $payrollRun,
                $calculation
            ) {
                $existing = PensionContribution::query()
                    ->where(
                        'employee_id',
                        $employee->id
                    )
                    ->where(
                        'payroll_run_id',
                        $payrollRun->id
                    )
                    ->where(
                        'pension_scheme_id',
                        $calculation['pension_scheme_id']
                    )
                    ->where(
                        'employee_pension_enrollment_id',
                        $calculation[
                            'employee_pension_enrollment_id'
                        ]
                    )
                    ->first();

                if ($existing) {
                    return $existing;
                }

                return PensionContribution::create([
                    'employee_id' =>
                        $employee->id,

                    'pension_scheme_id' =>
                        $calculation[
                            'pension_scheme_id'
                        ],

                    'employee_pension_enrollment_id' =>
                        $calculation[
                            'employee_pension_enrollment_id'
                        ],

                    'payroll_period_id' =>
                        $period->id,

                    'payroll_run_id' =>
                        $payrollRun->id,

                    'pensionable_earnings' =>
                        $calculation[
                            'pensionable_earnings'
                        ],

                    'employee_contribution_type' =>
                        $calculation[
                            'employee_contribution_type'
                        ],

                    'employee_contribution_rate' =>
                        $calculation[
                            'employee_contribution_rate'
                        ],

                    'employer_contribution_type' =>
                        $calculation[
                            'employer_contribution_type'
                        ],

                    'employer_contribution_rate' =>
                        $calculation[
                            'employer_contribution_rate'
                        ],

                    'employee_contribution' =>
                        $calculation[
                            'employee_contribution'
                        ],

                    'employer_contribution' =>
                        $calculation[
                            'employer_contribution'
                        ],

                    'total_contribution' =>
                        $calculation[
                            'total_contribution'
                        ],

                    'tax_deductible_amount' =>
                        $calculation[
                            'tax_deductible_amount'
                        ],

                    'non_deductible_amount' =>
                        $calculation[
                            'non_deductible_amount'
                        ],

                    'status' =>
                        PensionContribution::STATUS_CALCULATED,

                    'contribution_date' =>
                        $calculation['effective_date']
                            ?? $period->end_date,

                    'notes' =>
                        $this->buildContributionNotes(
                            $calculation
                        ),
                ]);
            }
        );
    }

    /**
     * Calculate pension contributions for all payable employees
     * in a payroll run without persisting them.
     */
    public function calculateForPayrollRun(
        PayrollRun $payrollRun
    ): array {
        $period = $payrollRun->payrollPeriod;

        if (! $period) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The payroll run is not linked to a payroll period.',
            ]);
        }

        $items = PayrollRunItem::query()
            ->where(
                'payroll_run_id',
                $payrollRun->id
            )
            ->payable()
            ->get();

        $results = [];

        foreach ($items as $item) {
            if (! $item->employee_id) {
                continue;
            }

            $employee = $item->employee;

            if (! $employee) {
                continue;
            }

            $pensionableEarnings =
                $this->getPensionableEarningsFromPayrollItem(
                    $item
                );

            $results[] = $this->calculate(
                $employee,
                $pensionableEarnings,
                $period,
                $payrollRun,
                $item
            );
        }

        return $results;
    }

    /**
     * Persist pension contributions for all payable employees
     * in a payroll run.
     */
    public function createForPayrollRun(
        PayrollRun $payrollRun
    ): array {
        $period = $payrollRun->payrollPeriod;

        if (! $period) {
            throw ValidationException::withMessages([
                'payroll_run_id' =>
                    'The payroll run is not linked to a payroll period.',
            ]);
        }

        $items = PayrollRunItem::query()
            ->where(
                'payroll_run_id',
                $payrollRun->id
            )
            ->payable()
            ->get();

        $contributions = [];

        DB::transaction(
            function () use (
                $items,
                $period,
                $payrollRun,
                &$contributions
            ) {
                foreach ($items as $item) {
                    if (! $item->employee_id) {
                        continue;
                    }

                    $employee = $item->employee;

                    if (! $employee) {
                        continue;
                    }

                    $pensionableEarnings =
                        $this->getPensionableEarningsFromPayrollItem(
                            $item
                        );

                    $contribution =
                        $this->createContribution(
                            $employee,
                            $period,
                            $payrollRun,
                            $pensionableEarnings,
                            $item
                        );

                    if ($contribution) {
                        $contributions[] =
                            $contribution;
                    }
                }
            }
        );

        return $contributions;
    }

    /*
    |--------------------------------------------------------------------------
    | Enrollment & Scheme
    |--------------------------------------------------------------------------
    */

    /**
     * Get the active pension enrollment for an employee.
     */
    public function getActiveEnrollment(
        Employee $employee,
        $date = null
    ): ?EmployeePensionEnrollment {
        $query = EmployeePensionEnrollment::query()
            ->where(
                'employee_id',
                $employee->id
            )
            ->active();

        if ($date !== null) {
            $date = Carbon::parse($date);

            $query->where(
                function (Builder $query) use ($date) {
                    $query
                        ->whereNull(
                            'enrollment_date'
                        )
                        ->orWhereDate(
                            'enrollment_date',
                            '<=',
                            $date->toDateString()
                        );
                }
            );

            $query->where(
                function (Builder $query) use ($date) {
                    $query
                        ->whereNull('exit_date')
                        ->orWhereDate(
                            'exit_date',
                            '>=',
                            $date->toDateString()
                        );
                }
            );
        }

        return $query
            ->with('pensionScheme')
            ->latest('enrollment_date')
            ->latest('id')
            ->first();
    }

    /**
     * Get the pension scheme from an enrollment.
     */
    public function getScheme(
        EmployeePensionEnrollment $enrollment
    ): ?PensionScheme {
        return $enrollment->pensionScheme;
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Item Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Determine pensionable earnings from a payroll run item.
     *
     * A specifically configured pensionable amount in metadata takes
     * precedence. Otherwise basic salary is used.
     */
    public function getPensionableEarningsFromPayrollItem(
        PayrollRunItem $item
    ): float {
        $metadata = is_array($item->metadata)
            ? $item->metadata
            : [];

        $configuredAmount = data_get(
            $metadata,
            'pension.pensionable_earnings'
        );

        if ($configuredAmount === null) {
            $configuredAmount = data_get(
                $metadata,
                'pensionable_earnings'
            );
        }

        if (
            $configuredAmount !== null
            && is_numeric($configuredAmount)
        ) {
            return $this->validateAmount(
                (float) $configuredAmount,
                'pensionable_earnings'
            );
        }

        return $this->validateAmount(
            (float) $item->basic_salary,
            'pensionable_earnings'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Run Totals
    |--------------------------------------------------------------------------
    */

    /**
     * Get total employee pension contributions.
     */
    public function getEmployeeTotal(
        PayrollRun $payrollRun
    ): float {
        return round(
            (float) PensionContribution::query()
                ->where(
                    'payroll_run_id',
                    $payrollRun->id
                )
                ->where(
                    'status',
                    '!=',
                    PensionContribution::STATUS_REVERSED
                )
                ->sum('employee_contribution'),
            2
        );
    }

    /**
     * Get total employer pension contributions.
     */
    public function getEmployerTotal(
        PayrollRun $payrollRun
    ): float {
        return round(
            (float) PensionContribution::query()
                ->where(
                    'payroll_run_id',
                    $payrollRun->id
                )
                ->where(
                    'status',
                    '!=',
                    PensionContribution::STATUS_REVERSED
                )
                ->sum('employer_contribution'),
            2
        );
    }

    /**
     * Get total pension contributions.
     */
    public function getTotal(
        PayrollRun $payrollRun
    ): float {
        return round(
            $this->getEmployeeTotal($payrollRun)
            + $this->getEmployerTotal($payrollRun),
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Contribution Basis
    |--------------------------------------------------------------------------
    */

    /**
     * Determine the contribution basis.
     */
    protected function getContributionBasis(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): string {
        $basis =
            $enrollment->contribution_basis
            ?? $scheme->contribution_basis
            ?? 'pensionable_salary';

        return strtolower(
            trim((string) $basis)
        );
    }

    /**
     * Calculate the contribution basis amount.
     *
     * The service receives the pensionable earnings amount from payroll.
     * The configured basis is retained in the calculation snapshot.
     */
    protected function calculateBasisAmount(
        float $pensionableEarnings,
        string $basis
    ): float {
        return round(
            max(0, $pensionableEarnings),
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Contribution Calculation
    |--------------------------------------------------------------------------
    */

    /**
     * Calculate percentage or fixed contribution.
     */
    protected function calculateContributionAmount(
        float $basisAmount,
        ?string $type,
        ?float $rate,
        ?float $fixedAmount
    ): float {
        $type = strtolower(
            trim(
                (string) (
                    $type ?? 'percentage'
                )
            )
        );

        if (
            in_array(
                $type,
                [
                    'fixed',
                    'fixed_amount',
                    'amount',
                ],
                true
            )
        ) {
            return round(
                max(
                    0,
                    $fixedAmount ?? 0
                ),
                2
            );
        }

        $rate = max(
            0,
            $rate ?? 0
        );

        return round(
            $basisAmount * ($rate / 100),
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Configuration
    |--------------------------------------------------------------------------
    */

    protected function getEmployeeContributionType(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): ?string {
        return $enrollment->employee_contribution_type
            ?? $scheme->employee_contribution_type
            ?? 'percentage';
    }

    protected function getEmployeeContributionRate(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): ?float {
        $value =
            $enrollment->employee_contribution_rate
            ?? $scheme->employee_contribution_rate;

        if ($value === null) {
            return null;
        }

        return $this->validateAmount(
            (float) $value,
            'employee_contribution_rate'
        );
    }

    protected function getEmployeeFixedAmount(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): ?float {
        $value =
            $enrollment->employee_fixed_amount
            ?? $scheme->employee_fixed_amount;

        if ($value === null) {
            return null;
        }

        return $this->validateAmount(
            (float) $value,
            'employee_fixed_amount'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Employer Configuration
    |--------------------------------------------------------------------------
    */

    protected function getEmployerContributionType(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): ?string {
        return $enrollment->employer_contribution_type
            ?? $scheme->employer_contribution_type
            ?? 'percentage';
    }

    protected function getEmployerContributionRate(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): ?float {
        $value =
            $enrollment->employer_contribution_rate
            ?? $scheme->employer_contribution_rate;

        if ($value === null) {
            return null;
        }

        return $this->validateAmount(
            (float) $value,
            'employer_contribution_rate'
        );
    }

    protected function getEmployerFixedAmount(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): ?float {
        $value =
            $enrollment->employer_fixed_amount
            ?? $scheme->employer_fixed_amount;

        if ($value === null) {
            return null;
        }

        return $this->validateAmount(
            (float) $value,
            'employer_fixed_amount'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Limits
    |--------------------------------------------------------------------------
    */

    /**
     * Get the maximum contribution allowed by the scheme.
     */
    protected function getMaximumContribution(
        EmployeePensionEnrollment $enrollment,
        PensionScheme $scheme
    ): ?float {
        $value = $scheme->maximum_contribution ?? null;

        if ($value === null) {
            return null;
        }

        return $this->validateAmount(
            (float) $value,
            'maximum_contribution'
        );
    }

    /**
     * Get the tax-deductible employee pension limit.
     */
    protected function getTaxDeductibleLimit(
        PensionScheme $scheme
    ): float {
        $limit =
            $scheme->tax_deductible_monthly_limit
            ?? null;

        if (
            $limit === null
            || $limit === ''
        ) {
            $limit =
                self::DEFAULT_TAX_DEDUCTIBLE_LIMIT;
        }

        return $this->validateAmount(
            (float) $limit,
            'tax_deductible_monthly_limit'
        );
    }

    /**
     * Apply an optional maximum contribution.
     */
    protected function applyMaximum(
        float $amount,
        ?float $maximum
    ): float {
        if ($maximum === null) {
            return round(
                max(0, $amount),
                2
            );
        }

        return round(
            min(
                max(0, $amount),
                max(0, $maximum)
            ),
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Effectiveness
    |--------------------------------------------------------------------------
    */

    /**
     * Determine whether a pension scheme is effective on a date.
     */
    protected function schemeIsEffective(
        PensionScheme $scheme,
        $date
    ): bool {
        if (
            method_exists(
                $scheme,
                'isEffectiveOn'
            )
        ) {
            return $scheme->isEffectiveOn($date);
        }

        $date = Carbon::parse($date);

        if (
            $scheme->effective_from !== null
            && Carbon::parse(
                $scheme->effective_from
            )->gt($date)
        ) {
            return false;
        }

        if (
            $scheme->effective_to !== null
            && Carbon::parse(
                $scheme->effective_to
            )->lt($date)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Resolve the effective payroll date.
     */
    protected function getEffectiveDate(
        ?PayrollPeriod $period,
        ?PayrollRun $payrollRun,
        ?PayrollRunItem $payrollRunItem
    ): ?Carbon {
        if (
            $period
            && $period->end_date
        ) {
            return Carbon::parse(
                $period->end_date
            );
        }

        if (
            $payrollRun
            && $payrollRun->payrollPeriod
            && $payrollRun
                ->payrollPeriod
                ->end_date
        ) {
            return Carbon::parse(
                $payrollRun
                    ->payrollPeriod
                    ->end_date
            );
        }

        if (
            $payrollRunItem
            && $payrollRunItem->payrollRun
            && $payrollRunItem
                ->payrollRun
                ->payrollPeriod
            && $payrollRunItem
                ->payrollRun
                ->payrollPeriod
                ->end_date
        ) {
            return Carbon::parse(
                $payrollRunItem
                    ->payrollRun
                    ->payrollPeriod
                    ->end_date
            );
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Empty Calculation
    |--------------------------------------------------------------------------
    */

    protected function emptyCalculation(
        Employee $employee,
        float $pensionableEarnings,
        ?Carbon $effectiveDate = null
    ): array {
        return [
            'employee_id' =>
                $employee->id,

            'pension_scheme_id' =>
                null,

            'employee_pension_enrollment_id' =>
                null,

            'pensionable_earnings' =>
                round(
                    $pensionableEarnings,
                    2
                ),

            'contribution_basis' =>
                null,

            'employee_contribution_type' =>
                null,

            'employee_contribution_rate' =>
                0.00,

            'employee_fixed_amount' =>
                0.00,

            'employee_amount' =>
                0.00,

            'employee_contribution' =>
                0.00,

            'employer_contribution_type' =>
                null,

            'employer_contribution_rate' =>
                0.00,

            'employer_fixed_amount' =>
                0.00,

            'employer_amount' =>
                0.00,

            'employer_contribution' =>
                0.00,

            'total_amount' =>
                0.00,

            'total_contribution' =>
                0.00,

            'tax_deductible_amount' =>
                0.00,

            'non_deductible_amount' =>
                0.00,

            'tax_deductible_limit' =>
                self::DEFAULT_TAX_DEDUCTIBLE_LIMIT,

            'maximum_contribution' =>
                null,

            'effective_date' =>
                $effectiveDate
                    ? $effectiveDate->toDateString()
                    : null,

            'scheme' =>
                null,

            'enrollment' =>
                null,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Notes
    |--------------------------------------------------------------------------
    */

    /**
     * Build a readable contribution snapshot note.
     */
    protected function buildContributionNotes(
        array $calculation
    ): string {
        $basis =
            $calculation['contribution_basis']
            ?? 'pensionable_salary';

        $employee =
            number_format(
                (float) (
                    $calculation[
                        'employee_amount'
                    ] ?? 0
                ),
                2,
                '.',
                ','
            );

        $employer =
            number_format(
                (float) (
                    $calculation[
                        'employer_amount'
                    ] ?? 0
                ),
                2,
                '.',
                ','
            );

        $deductible =
            number_format(
                (float) (
                    $calculation[
                        'tax_deductible_amount'
                    ] ?? 0
                ),
                2,
                '.',
                ','
            );

        return sprintf(
            'Pension contribution calculated from payroll processing. Basis: %s. Employee: %s. Employer: %s. Tax deductible: %s.',
            $basis,
            $employee,
            $employer,
            $deductible
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    /**
     * Validate a numeric amount.
     */
    protected function validateAmount(
        mixed $amount,
        string $field
    ): float {
        if (
            $amount === null
            || $amount === ''
        ) {
            return 0.00;
        }

        if (! is_numeric($amount)) {
            throw ValidationException::withMessages([
                $field =>
                    'The value must be a valid numeric amount.',
            ]);
        }

        $amount = (float) $amount;

        if ($amount < 0) {
            throw ValidationException::withMessages([
                $field =>
                    'The value cannot be negative.',
            ]);
        }

        return round(
            $amount,
            2
        );
    }
}