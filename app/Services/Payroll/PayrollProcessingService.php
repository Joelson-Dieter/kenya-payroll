<?php

namespace App\Services\Payroll;

use App\Models\Employee;
use App\Models\EmployeePayrollAdjustment;
use App\Models\EmployeeSalaryStructure;
use App\Models\NitaRate;
use App\Models\PensionContribution;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollProcessingService
{
    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    */

    protected const MAX_INSURANCE_RELIEF = 5000.00;

    protected const INSURANCE_RELIEF_RATE = 0.15;

    protected const MAX_PENSION_DEDUCTION = 30000.00;

    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    public function __construct(
        protected PayeCalculationService $payeCalculationService,
        protected NssfCalculationService $nssfCalculationService,
        protected ShifCalculationService $shifCalculationService,
        protected HousingLevyCalculationService $housingLevyCalculationService,
        protected HelbDeductionService $helbDeductionService,
        protected PensionService $pensionService,
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | Process Payroll Run
    |--------------------------------------------------------------------------
    */

    public function process(PayrollRun $payrollRun): PayrollRun
    {
        $this->validateRunForProcessing($payrollRun);

        return DB::transaction(function () use ($payrollRun) {
            $payrollRun->refresh();
            $payrollRun->load('payrollPeriod');

            $period = $payrollRun->payrollPeriod;

            $payrollRun->update([
                'status' => PayrollRun::STATUS_PROCESSING,
                'processing_started_at' => now(),
                'error_message' => null,
            ]);

            /*
             * Remove previously calculated/reviewed items.
             *
             * Posted and excluded records are protected.
             */
            PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->whereIn('status', [
                    'pending',
                    PayrollRunItem::STATUS_CALCULATED,
                    PayrollRunItem::STATUS_REVIEWED,
                ])
                ->delete();

            /*
             * Remove pension contributions that have not yet been posted.
             *
             * The pension_contributions table does not contain posted_at.
             */
            PensionContribution::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where(function ($query) {
                    $query
                        ->whereNull('status')
                        ->orWhere('status', '!=', 'posted');
                })
                ->delete();

            $employees = $this->eligibleEmployees($period);

            /*
             * NITA is an employer liability maintained separately.
             * It is excluded from employer contributions and total
             * employment cost to prevent double counting.
             */
            $nitaRate = $this->applicableNitaRate($period);

            $nitaPerEmployee = $nitaRate
                ? $this->money($nitaRate->levy_amount)
                : 0.00;

            $totals = [
                'employee_count' => 0,
                'gross_pay' => 0.00,
                'total_deductions' => 0.00,
                'net_pay' => 0.00,
                'employer_contributions' => 0.00,
                'nita_levy' => 0.00,
                'total_payroll_cost' => 0.00,
            ];

            foreach ($employees as $employee) {
                $result = $this->calculateEmployee(
                    $employee,
                    $payrollRun,
                    $nitaPerEmployee
                );

                if (! $result['is_payable']) {
                    continue;
                }

                $totals['employee_count']++;
                $totals['gross_pay'] += $result['gross_pay'];
                $totals['total_deductions'] += $result['total_deductions'];
                $totals['net_pay'] += $result['net_pay'];

                $totals['employer_contributions'] +=
                    $result['total_employer_contributions'];

                $totals['nita_levy'] += $result['nita_levy'];

                $totals['total_payroll_cost'] +=
                    $result['total_employment_cost'];
            }

            $payrollRun->update([
                'status' => PayrollRun::STATUS_PROCESSED,
                'processed_at' => now(),
                'employee_count' => $totals['employee_count'],
                'gross_pay' => $this->money($totals['gross_pay']),
                'total_deductions' => $this->money(
                    $totals['total_deductions']
                ),
                'net_pay' => $this->money($totals['net_pay']),
                'employer_contributions' => $this->money(
                    $totals['employer_contributions']
                ),
                'nita_levy' => $this->money($totals['nita_levy']),
                'total_payroll_cost' => $this->money(
                    $totals['total_payroll_cost']
                ),
                'error_message' => null,
            ]);

            return $payrollRun->fresh(['payrollPeriod']);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate Employee
    |--------------------------------------------------------------------------
    */

    protected function calculateEmployee(
        Employee $employee,
        PayrollRun $payrollRun,
        float $nitaPerEmployee = 0.00
    ): array {
        $period = $payrollRun->payrollPeriod;

        $basicSalary = $this->employeeBasicSalary($employee, $period);

        $daysInPeriod = $this->periodDays($period);

        $daysWorked = $this->calculateDaysWorked($employee, $period);

        $daysAbsent = max(0, $daysInPeriod - $daysWorked);

        $adjustments = $this->employeeAdjustments($employee, $period);

        $adjustmentTotals = $this->calculateAdjustments(
            $adjustments,
            $basicSalary
        );

        /*
         * Earnings.
         */
        $housingAllowance = $adjustmentTotals['housing_allowance'];
        $transportAllowance = $adjustmentTotals['transport_allowance'];
        $otherAllowances = $adjustmentTotals['other_allowances'];
        $overtimePay = $adjustmentTotals['overtime_pay'];
        $bonus = $adjustmentTotals['bonus'];
        $commission = $adjustmentTotals['commission'];

        $grossPay = $this->money(
            $basicSalary
            + $housingAllowance
            + $transportAllowance
            + $otherAllowances
            + $overtimePay
            + $bonus
            + $commission
        );

        /*
         * NSSF.
         */
        $nssf = $this->calculateNssf(
            $employee,
            $grossPay,
            $period
        );

        $employeeNssf = $this->money($nssf['employee']);
        $employerNssf = $this->money($nssf['employer']);

        /*
         * SHIF.
         */
        $shif = $this->calculateShif(
            $employee,
            $grossPay,
            $period
        );

        /*
         * Housing Levy.
         */
        $housingLevy = $this->calculateHousingLevy(
            $employee,
            $grossPay,
            $period
        );

        $employeeHousingLevy = $this->money($housingLevy['employee']);
        $employerHousingLevy = $this->money($housingLevy['employer']);

        /*
         * Pension.
         */
        $pensionResult = $this->calculatePension(
            $employee,
            $grossPay,
            $period,
            $payrollRun
        );

        $employeePension = $this->money(
            $pensionResult['employee_contribution'] ?? 0
        );

        $employerPension = $this->money(
            $pensionResult['employer_contribution'] ?? 0
        );

        $taxDeductiblePension = $this->money(
            $pensionResult['tax_deductible_amount']
            ?? min($employeePension, self::MAX_PENSION_DEDUCTION)
        );

        /*
         * HELB and other employee deductions.
         *
         * Employee payroll adjustments of type "deduction" are calculated
         * separately and included in other_deductions and the detailed
         * deduction snapshot saved on the payroll item.
         */
        $helb = $this->calculateHelb($employee);

        $loanDeductions = 0.00;
        $advanceDeductions = 0.00;

        $deductionLines = $adjustmentTotals['deduction_lines'] ?? [];

        if ($helb > 0) {
            $deductionLines[] = [
                'label' => 'HELB',
                'amount' => $this->money($helb),
            ];
        }

        if ($loanDeductions > 0) {
            $deductionLines[] = [
                'label' => 'Loan Deductions',
                'amount' => $this->money($loanDeductions),
            ];
        }

        if ($advanceDeductions > 0) {
            $deductionLines[] = [
                'label' => 'Advance Deductions',
                'amount' => $this->money($advanceDeductions),
            ];
        }

        $adjustmentDeductions = $this->money(
            $adjustmentTotals['adjustment_deductions_total'] ?? 0
        );

        $otherDeductions = $this->money(
            $helb
            + $loanDeductions
            + $advanceDeductions
            + $adjustmentDeductions
        );

        /*
         * Unpaid leave.
         */
        $unpaidLeaveDeduction = $this->calculateUnpaidLeaveDeduction(
            $employee,
            $period,
            $basicSalary,
            $daysWorked,
            $daysInPeriod
        );

        /*
        |--------------------------------------------------------------------------
        | Taxable Pay — PAYE Calculation
        |--------------------------------------------------------------------------
        |
        | The calculation deducts employee NSSF, SHIF, employee Housing
        | Levy and qualifying pension contributions before applying PAYE.
        *
        * Adjustment deductions such as SACCO are not subtracted from
        * taxable pay here. They are accounted for in the net-pay
        * calculation below.
        */

        $deductibleNssfAndPension = min(
            $this->money(
                $employeeNssf + $taxDeductiblePension
            ),
            self::MAX_PENSION_DEDUCTION
        );

        $taxablePay = max(
            0,
            $this->money(
                $grossPay
                - $deductibleNssfAndPension
                - $shif
                - $employeeHousingLevy
                - $unpaidLeaveDeduction
            )
        );

        /*
         * Reliefs.
         */
        $personalRelief = $this->personalRelief(
            $employee,
            $period
        );

        $insuranceRelief = $this->insuranceRelief($employee);

        $pensionRelief = 0.00;
        $otherReliefs = 0.00;

        /*
         * PAYE.
         */
        $paye = $this->calculatePaye(
            $employee,
            $taxablePay,
            $personalRelief,
            $insuranceRelief,
            $pensionRelief,
            $period
        );

        /*
         * Total employee deductions.
         *
         * Each deduction is included once. Other adjustment deductions
         * are already included in $otherDeductions.
         */
        $totalDeductions = $this->money(
            $paye
            + $employeeNssf
            + $shif
            + $employeeHousingLevy
            + $employeePension
            + $otherDeductions
            + $unpaidLeaveDeduction
        );

        $netPay = $this->money(
            max(0, $grossPay - $totalDeductions)
        );

        /*
         * Employer contributions.
         *
         * NITA is stored separately and excluded from this total.
         */
        $otherEmployerContributions = 0.00;

        $totalEmployerContributions = $this->money(
            $employerNssf
            + $employerHousingLevy
            + $employerPension
            + $otherEmployerContributions
        );

        $totalEmploymentCost = $this->money(
            $grossPay + $totalEmployerContributions
        );

        $isPayable = $netPay > 0;

        /*
         * Calculation notes.
         */
        $calculationNotes = [];

        if ($daysWorked < $daysInPeriod) {
            $calculationNotes[] =
                'Employee worked fewer than the full payroll period.';
        }

        if ($unpaidLeaveDeduction > 0) {
            $calculationNotes[] = 'Unpaid leave deduction applied.';
        }

        if ($employeePension > 0) {
            $calculationNotes[] = 'Employee pension contribution applied.';
        }

        if ($helb > 0) {
            $calculationNotes[] = 'HELB deduction applied.';
        }

        if ($adjustmentDeductions > 0) {
            $calculationNotes[] =
                'Employee payroll adjustment deductions applied.';
        }

        if ($shif > 0) {
            $calculationNotes[] = 'SHIF contribution applied.';
        }

        if ($nitaPerEmployee > 0) {
            $calculationNotes[] =
                'NITA employer levy applied separately.';
        }

        /*
         * Create/update payroll item.
         */
        PayrollRunItem::updateOrCreate(
            [
                'payroll_run_id' => $payrollRun->id,
                'employee_id' => $employee->id,
            ],
            [
                'employee_number' => $employee->employee_number,
                'employee_name' => $this->employeeName($employee),

                'days_in_period' => $daysInPeriod,
                'days_worked' => $daysWorked,
                'days_absent' => $daysAbsent,

                'basic_salary' => $basicSalary,
                'housing_allowance' => $housingAllowance,
                'transport_allowance' => $transportAllowance,
                'other_allowances' => $otherAllowances,
                'overtime_pay' => $overtimePay,
                'bonus' => $bonus,
                'commission' => $commission,
                'gross_pay' => $grossPay,

                'taxable_pay' => $taxablePay,
                'non_taxable_pay' => 0.00,

                'paye' => $paye,
                'nssf' => $employeeNssf,
                'shif' => $shif,
                'housing_levy' => $employeeHousingLevy,

                'loan_deductions' => $loanDeductions,
                'advance_deductions' => $advanceDeductions,
                'pension_deductions' => $employeePension,
                'other_deductions' => $otherDeductions,

                /*
                 * Detailed named deductions for payslip generation.
                 * This requires the deductions JSON column migration.
                 */
                'deductions' => array_values($deductionLines),

                'unpaid_leave_deduction' => $unpaidLeaveDeduction,

                'total_deductions' => $totalDeductions,
                'net_pay' => $netPay,

                'employer_nssf' => $employerNssf,
                'employer_housing_levy' => $employerHousingLevy,
                'employer_pension' => $employerPension,
                'other_employer_contributions' =>
                    $otherEmployerContributions,
                'total_employer_contributions' =>
                    $totalEmployerContributions,
                'total_employment_cost' => $totalEmploymentCost,

                'personal_relief' => $personalRelief,
                'insurance_relief' => $insuranceRelief,
                'other_reliefs' => $otherReliefs,

                'status' => PayrollRunItem::STATUS_CALCULATED,
                'is_payable' => $isPayable,
                'notes' => implode(' ', $calculationNotes),
                'calculation_notes' => implode(' ', $calculationNotes),
            ]
        );

        /*
         * Store pension contribution separately.
         */
        if ($employeePension > 0 || $employerPension > 0) {
            $this->storePensionContribution(
                $employee,
                $payrollRun,
                $pensionResult,
                $grossPay
            );
        }

        return [
            'is_payable' => $isPayable,
            'gross_pay' => $grossPay,
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,
            'employer_nssf' => $employerNssf,
            'employer_housing_levy' => $employerHousingLevy,
            'employer_pension' => $employerPension,
            'nita_levy' => $nitaPerEmployee,
            'total_employer_contributions' => $totalEmployerContributions,
            'total_employment_cost' => $totalEmploymentCost,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | NSSF
    |--------------------------------------------------------------------------
    */

    protected function calculateNssf(
        Employee $employee,
        float $grossPay,
        PayrollPeriod $period
    ): array {
        try {
            $result = $this->nssfCalculationService->calculate(
                $grossPay,
                $period->end_date
            );

            if (! is_array($result)) {
                $amount = $this->money($result);

                return [
                    'employee' => $amount,
                    'employer' => $amount,
                ];
            }

            return [
                'employee' => $this->money(
                    $result['employee']
                    ?? $result['employee_contribution']
                    ?? 0
                ),
                'employer' => $this->money(
                    $result['employer']
                    ?? $result['employer_contribution']
                    ?? 0
                ),
            ];
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'nssf' => 'NSSF calculation failed for '
                    . $this->employeeName($employee)
                    . ': '
                    . $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHIF
    |--------------------------------------------------------------------------
    */

    protected function calculateShif(
        Employee $employee,
        float $grossPay,
        PayrollPeriod $period
    ): float {
        try {
            $result = $this->shifCalculationService->calculateForPeriod(
                $grossPay,
                $period
            );

            if (is_array($result)) {
                return $this->money(
                    $result['contribution']
                    ?? $result['employee']
                    ?? $result['employee_contribution']
                    ?? $result['amount']
                    ?? $result['shif']
                    ?? $result['shif_contribution']
                    ?? 0
                );
            }

            return $this->money($result);
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'shif' => 'SHIF calculation failed for '
                    . $this->employeeName($employee)
                    . ': '
                    . $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Housing Levy
    |--------------------------------------------------------------------------
    */

    protected function calculateHousingLevy(
        Employee $employee,
        float $grossPay,
        PayrollPeriod $period
    ): array {
        try {
            $result = $this->housingLevyCalculationService->calculate(
                $grossPay,
                $period->end_date
            );

            if (! is_array($result)) {
                $employeeAmount = $this->money($result);

                return [
                    'employee' => $employeeAmount,
                    'employer' => $employeeAmount,
                ];
            }

            return [
                'employee' => $this->money(
                    $result['employee']
                    ?? $result['employee_contribution']
                    ?? $result['amount']
                    ?? 0
                ),
                'employer' => $this->money(
                    $result['employer']
                    ?? $result['employer_contribution']
                    ?? 0
                ),
            ];
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'housing_levy' => 'Housing Levy calculation failed for '
                    . $this->employeeName($employee)
                    . ': '
                    . $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | NITA
    |--------------------------------------------------------------------------
    */

    protected function applicableNitaRate(
        PayrollPeriod $period
    ): ?NitaRate {
        return NitaRate::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $period->end_date)
            ->where(function ($query) use ($period) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $period->end_date
                    );
            })
            ->orderByDesc('effective_from')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | Pension
    |--------------------------------------------------------------------------
    */

    protected function calculatePension(
        Employee $employee,
        float $grossPay,
        PayrollPeriod $period,
        PayrollRun $payrollRun
    ): array {
        try {
            $result = $this->pensionService->calculate(
                $employee,
                $grossPay,
                $period,
                $payrollRun
            );

            if (! is_array($result)) {
                $amount = $this->money($result);

                return [
                    'employee_contribution' => $amount,
                    'employer_contribution' => 0.00,
                    'pensionable_earnings' => $grossPay,
                    'employee_contribution_type' => null,
                    'employee_contribution_rate' => null,
                    'employer_contribution_type' => null,
                    'employer_contribution_rate' => null,
                    'tax_deductible_amount' => min(
                        $amount,
                        self::MAX_PENSION_DEDUCTION
                    ),
                    'non_deductible_amount' => max(
                        0,
                        $amount - self::MAX_PENSION_DEDUCTION
                    ),
                    'pension_scheme_id' => null,
                    'employee_pension_enrollment_id' => null,
                ];
            }

            return [
                'employee_contribution' => $this->money(
                    $result['employee_contribution']
                    ?? $result['employee_amount']
                    ?? 0
                ),
                'employer_contribution' => $this->money(
                    $result['employer_contribution']
                    ?? $result['employer_amount']
                    ?? 0
                ),
                'pensionable_earnings' => $this->money(
                    $result['pensionable_earnings']
                    ?? $result['pensionable_salary']
                    ?? $grossPay
                ),
                'employee_contribution_type' =>
                    $result['employee_contribution_type'] ?? null,
                'employee_contribution_rate' =>
                    $result['employee_contribution_rate'] ?? null,
                'employer_contribution_type' =>
                    $result['employer_contribution_type'] ?? null,
                'employer_contribution_rate' =>
                    $result['employer_contribution_rate'] ?? null,
                'tax_deductible_amount' => $this->money(
                    $result['tax_deductible_amount']
                    ?? min(
                        (float) (
                            $result['employee_contribution']
                            ?? $result['employee_amount']
                            ?? 0
                        ),
                        self::MAX_PENSION_DEDUCTION
                    )
                ),
                'non_deductible_amount' => $this->money(
                    $result['non_deductible_amount'] ?? 0
                ),
                'pension_scheme_id' =>
                    $result['pension_scheme_id']
                    ?? $result['scheme_id']
                    ?? null,
                'employee_pension_enrollment_id' =>
                    $result['employee_pension_enrollment_id']
                    ?? $result['enrollment_id']
                    ?? null,
                'scheme' => $result['scheme'] ?? null,
                'enrollment' => $result['enrollment'] ?? null,
            ];
        } catch (\Throwable $e) {
            $message = strtolower($e->getMessage());

            if (
                str_contains($message, 'not enrolled')
                || str_contains($message, 'no active pension')
                || str_contains($message, 'pension enrollment')
            ) {
                return [
                    'employee_contribution' => 0.00,
                    'employer_contribution' => 0.00,
                    'pensionable_earnings' => $grossPay,
                    'employee_contribution_type' => null,
                    'employee_contribution_rate' => null,
                    'employer_contribution_type' => null,
                    'employer_contribution_rate' => null,
                    'tax_deductible_amount' => 0.00,
                    'non_deductible_amount' => 0.00,
                    'pension_scheme_id' => null,
                    'employee_pension_enrollment_id' => null,
                ];
            }

            throw ValidationException::withMessages([
                'pension' => 'Pension calculation failed for '
                    . $this->employeeName($employee)
                    . ': '
                    . $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELB
    |--------------------------------------------------------------------------
    */

    protected function calculateHelb(Employee $employee): float
    {
        try {
            $result = $this->helbDeductionService->calculate(
                $employee,
                null
            );

            if (is_array($result)) {
                return $this->money(
                    $result['amount']
                    ?? $result['deduction']
                    ?? $result['helb']
                    ?? 0
                );
            }

            return $this->money($result);
        } catch (\Throwable $e) {
            $message = strtolower($e->getMessage());

            if (
                str_contains($message, 'not configured')
                || str_contains($message, 'not found')
                || str_contains($message, 'no helb')
                || str_contains($message, 'not enrolled')
                || str_contains($message, 'no active')
            ) {
                return 0.00;
            }

            throw ValidationException::withMessages([
                'helb' => 'HELB calculation failed for '
                    . $this->employeeName($employee)
                    . ': '
                    . $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PAYE
    |--------------------------------------------------------------------------
    */

    protected function calculatePaye(
        Employee $employee,
        float $taxablePay,
        float $personalRelief,
        float $insuranceRelief,
        float $pensionRelief,
        PayrollPeriod $period
    ): float {
        $payeApplicable = $employee->getAttribute('paye_applicable');

        if (
            $payeApplicable !== null
            && in_array(
                strtolower((string) $payeApplicable),
                ['0', 'false', 'no', 'off'],
                true
            )
        ) {
            return 0.00;
        }

        try {
            $result = $this->payeCalculationService->calculate(
                $taxablePay,
                $period->end_date,
                $personalRelief
            );

            if (is_array($result)) {
                $paye = (float) (
                    $result['paye']
                    ?? $result['tax']
                    ?? $result['amount']
                    ?? 0
                );
            } else {
                $paye = (float) $result;
            }

            $paye -= $insuranceRelief;
            $paye -= $pensionRelief;

            return $this->money(max(0, $paye));
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'paye' => 'PAYE calculation failed for '
                    . $this->employeeName($employee)
                    . ': '
                    . $e->getMessage(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Personal Relief
    |--------------------------------------------------------------------------
    */

    protected function personalRelief(
        Employee $employee,
        PayrollPeriod $period
    ): float {
        $taxReliefApplicable = $employee->getAttribute(
            'tax_relief_applicable'
        );

        if (
            $taxReliefApplicable !== null
            && in_array(
                strtolower((string) $taxReliefApplicable),
                ['0', 'false', 'no', 'off'],
                true
            )
        ) {
            return 0.00;
        }

        if (method_exists($this->payeCalculationService, 'getPersonalRelief')) {
            return $this->money(
                $this->payeCalculationService->getPersonalRelief(
                    $period->end_date
                )
            );
        }

        return 2400.00;
    }

    /*
    |--------------------------------------------------------------------------
    | Insurance Relief
    |--------------------------------------------------------------------------
    */

    protected function insuranceRelief(Employee $employee): float
    {
        $premium = $employee->getAttribute('insurance_premium');

        if ($premium === null) {
            $premium = $employee->getAttribute('insurance_premiums');
        }

        if ($premium === null || (float) $premium <= 0) {
            return 0.00;
        }

        return $this->money(
            min(
                (float) $premium * self::INSURANCE_RELIEF_RATE,
                self::MAX_INSURANCE_RELIEF
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Unpaid Leave
    |--------------------------------------------------------------------------
    */

    protected function calculateUnpaidLeaveDeduction(
        Employee $employee,
        PayrollPeriod $period,
        float $basicSalary,
        int $daysWorked,
        int $daysInPeriod
    ): float {
        /*
         * Joining or leaving during a payroll period affects days worked
         * but is not treated as unpaid leave. A dedicated leave module
         * can later provide actual unpaid leave days.
         */
        return 0.00;
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Eligibility
    |--------------------------------------------------------------------------
    */

    protected function eligibleEmployees(
        PayrollPeriod $period
    ): Collection {
        return Employee::query()
            ->where('status', 'active')
            ->where(function ($query) use ($period) {
                $query
                    ->whereNull('employment_date')
                    ->orWhereDate(
                        'employment_date',
                        '<=',
                        $period->end_date
                    );
            })
            ->where(function ($query) use ($period) {
                $query
                    ->whereNull('exit_date')
                    ->orWhereDate(
                        'exit_date',
                        '>=',
                        $period->start_date
                    );
            })
            ->orderBy('employee_number')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Basic Salary
    |--------------------------------------------------------------------------
    */

    protected function employeeBasicSalary(
        Employee $employee,
        PayrollPeriod $period
    ): float {
        $assignment = EmployeeSalaryStructure::query()
            ->where('employee_id', $employee->id)
            ->where('status', 'active')
            ->where(function ($query) use ($period) {
                $query
                    ->whereNull('effective_from')
                    ->orWhereDate(
                        'effective_from',
                        '<=',
                        $period->end_date
                    );
            })
            ->where(function ($query) use ($period) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $period->start_date
                    );
            })
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->first();

        if ($assignment) {
            $salary = $assignment->getAttribute('basic_salary');

            if ($salary !== null) {
                return $this->money($salary);
            }

            $assignedEmployee = $assignment->employee;

            if ($assignedEmployee) {
                $salary = $assignedEmployee->getAttribute('basic_salary');

                if ($salary !== null) {
                    return $this->money($salary);
                }
            }
        }

        return $this->money($employee->getAttribute('basic_salary'));
    }

    /*
    |--------------------------------------------------------------------------
    | Days Worked
    |--------------------------------------------------------------------------
    */

    protected function calculateDaysWorked(
        Employee $employee,
        PayrollPeriod $period
    ): int {
        $start = Carbon::parse($period->start_date);
        $end = Carbon::parse($period->end_date);

        $employmentDate = $employee->getAttribute('employment_date');

        if ($employmentDate) {
            $employmentDate = Carbon::parse($employmentDate);

            if ($employmentDate->greaterThan($start)) {
                $start = $employmentDate;
            }
        }

        $exitDate = $employee->getAttribute('exit_date');

        if ($exitDate) {
            $exitDate = Carbon::parse($exitDate);

            if ($exitDate->lessThan($end)) {
                $end = $exitDate;
            }
        }

        if ($end->lessThan($start)) {
            return 0;
        }

        return (int) $start->diffInDays($end) + 1;
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Period Days
    |--------------------------------------------------------------------------
    */

    protected function periodDays(PayrollPeriod $period): int
    {
        return (int) Carbon::parse($period->start_date)
            ->diffInDays(Carbon::parse($period->end_date)) + 1;
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Adjustments
    |--------------------------------------------------------------------------
    */

    protected function employeeAdjustments(
        Employee $employee,
        PayrollPeriod $period
    ): Collection {
        return EmployeePayrollAdjustment::query()
            ->with('payrollAdjustment')
            ->where('employee_id', $employee->id)
            ->where('status', 'active')
            ->where(function ($query) use ($period) {
                $query
                    ->whereNull('effective_from')
                    ->orWhereDate(
                        'effective_from',
                        '<=',
                        $period->end_date
                    );
            })
            ->where(function ($query) use ($period) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $period->start_date
                    );
            })
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate Adjustments
    |--------------------------------------------------------------------------
    */

    protected function calculateAdjustments(
        Collection $adjustments,
        float $basicSalary
    ): array {
        $totals = [
            'housing_allowance' => 0.00,
            'transport_allowance' => 0.00,
            'other_allowances' => 0.00,
            'overtime_pay' => 0.00,
            'bonus' => 0.00,
            'commission' => 0.00,
            'adjustment_deductions_total' => 0.00,
            'deduction_lines' => [],
        ];

        foreach ($adjustments as $adjustment) {
            $master = $adjustment->payrollAdjustment;

            if (! $master) {
                continue;
            }

            $adjustmentType = strtolower(
                (string) ($master->adjustment_type ?? '')
            );

            if (! in_array(
                $adjustmentType,
                ['allowance', 'benefit', 'deduction'],
                true
            )) {
                continue;
            }

            $calculationType = strtolower(
                (string) ($master->calculation_type ?? 'fixed')
            );

            $employeeAmount = $adjustment->getAttribute('amount');
            $employeeRate = $adjustment->getAttribute('rate');
            $defaultValue = $master->getAttribute('default_value');

            if (in_array(
                $calculationType,
                ['percentage', 'percentage_of_basic'],
                true
            )) {
                $rate = $employeeRate !== null
                    ? (float) $employeeRate
                    : (float) $defaultValue;

                $amount = $basicSalary * ($rate / 100);
            } else {
                $amount = $employeeAmount !== null
                    ? (float) $employeeAmount
                    : (float) $defaultValue;
            }

            $minimum = $master->getAttribute('minimum_value');

            if ($minimum !== null) {
                $amount = max($amount, (float) $minimum);
            }

            $maximum = $master->getAttribute('maximum_value');

            if ($maximum !== null) {
                $amount = min($amount, (float) $maximum);
            }

            $amount = $this->money($amount);

            if ($amount <= 0) {
                continue;
            }

            $name = trim((string) $master->getAttribute('name'));
            $code = trim((string) $master->getAttribute('code'));

            $label = $name !== ''
                ? $name
                : ($code !== '' ? $code : 'Payroll Adjustment');

            /*
             * Keep deductions separate from gross earnings.
             */
            if ($adjustmentType === 'deduction') {
                $totals['adjustment_deductions_total'] += $amount;

                $totals['deduction_lines'][] = [
                    'label' => $label,
                    'amount' => $amount,
                ];

                continue;
            }

            /*
             * Preserve the existing earning classification.
             */
            $identifier = strtolower(
                implode(' ', array_filter([
                    $code,
                    $name,
                    $adjustmentType,
                ]))
            );

            if (str_contains($identifier, 'housing')) {
                $totals['housing_allowance'] += $amount;
                continue;
            }

            if (
                str_contains($identifier, 'transport')
                || str_contains($identifier, 'travel')
            ) {
                $totals['transport_allowance'] += $amount;
                continue;
            }

            if (str_contains($identifier, 'overtime')) {
                $totals['overtime_pay'] += $amount;
                continue;
            }

            if (str_contains($identifier, 'bonus')) {
                $totals['bonus'] += $amount;
                continue;
            }

            if (str_contains($identifier, 'commission')) {
                $totals['commission'] += $amount;
                continue;
            }

            $totals['other_allowances'] += $amount;
        }

        foreach ([
            'housing_allowance',
            'transport_allowance',
            'other_allowances',
            'overtime_pay',
            'bonus',
            'commission',
            'adjustment_deductions_total',
        ] as $key) {
            $totals[$key] = $this->money($totals[$key]);
        }

        return $totals;
    }

    /*
    |--------------------------------------------------------------------------
    | Store Pension Contribution
    |--------------------------------------------------------------------------
    */

    protected function storePensionContribution(
        Employee $employee,
        PayrollRun $payrollRun,
        array $pensionResult,
        float $grossPay
    ): void {
        $employeeContribution = $this->money(
            $pensionResult['employee_contribution'] ?? 0
        );

        $employerContribution = $this->money(
            $pensionResult['employer_contribution'] ?? 0
        );

        $pensionableEarnings = $this->money(
            $pensionResult['pensionable_earnings'] ?? $grossPay
        );

        if ($employeeContribution <= 0 && $employerContribution <= 0) {
            return;
        }

        $enrollmentId = $pensionResult[
            'employee_pension_enrollment_id'
        ] ?? null;

        $schemeId = $pensionResult['pension_scheme_id'] ?? null;

        if (! $enrollmentId) {
            $enrollment = \App\Models\EmployeePensionEnrollment::query()
                ->where('employee_id', $employee->id)
                ->where('status', 'active')
                ->orderByDesc('id')
                ->first();

            if (! $enrollment) {
                return;
            }

            $enrollmentId = $enrollment->id;

            if (! $schemeId) {
                $schemeId = $enrollment->pension_scheme_id;
            }
        }

        $employeeContributionType = $pensionResult[
            'employee_contribution_type'
        ] ?? 'percentage';

        $employeeContributionRate = $pensionResult[
            'employee_contribution_rate'
        ] ?? null;

        $employerContributionType = $pensionResult[
            'employer_contribution_type'
        ] ?? 'percentage';

        $employerContributionRate = $pensionResult[
            'employer_contribution_rate'
        ] ?? null;

        $taxDeductibleAmount = $this->money(
            $pensionResult['tax_deductible_amount']
            ?? min($employeeContribution, self::MAX_PENSION_DEDUCTION)
        );

        $nonDeductibleAmount = $this->money(
            $pensionResult['non_deductible_amount']
            ?? max(0, $employeeContribution - $taxDeductibleAmount)
        );

        PensionContribution::updateOrCreate(
            [
                'payroll_run_id' => $payrollRun->id,
                'employee_id' => $employee->id,
            ],
            [
                'employee_pension_enrollment_id' => $enrollmentId,
                'pension_scheme_id' => $schemeId,
                'payroll_period_id' => $payrollRun->payroll_period_id,
                'pensionable_earnings' => $pensionableEarnings,
                'employee_contribution_type' => $employeeContributionType,
                'employee_contribution_rate' => $employeeContributionRate,
                'employer_contribution_type' => $employerContributionType,
                'employer_contribution_rate' => $employerContributionRate,
                'employee_contribution' => $employeeContribution,
                'employer_contribution' => $employerContribution,
                'total_contribution' => $this->money(
                    $employeeContribution + $employerContribution
                ),
                'tax_deductible_amount' => $taxDeductibleAmount,
                'non_deductible_amount' => $nonDeductibleAmount,
                'status' => 'calculated',
                'contribution_date' => Carbon::parse(
                    $payrollRun->payrollPeriod->end_date
                )->toDateString(),
                'notes' => 'Generated during payroll processing.',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    protected function validateRunForProcessing(
        PayrollRun $payrollRun
    ): void {
        $payrollRun->loadMissing('payrollPeriod');

        if (! $payrollRun->payrollPeriod) {
            throw ValidationException::withMessages([
                'payroll_run' =>
                    'The payroll run is not linked to a payroll period.',
            ]);
        }

        if (
            in_array(
                $payrollRun->status,
                [
                    PayrollRun::STATUS_APPROVED,
                    PayrollRun::STATUS_POSTED,
                    PayrollRun::STATUS_CANCELLED,
                ],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'payroll_run' =>
                    'This payroll run cannot be processed because it is already '
                    . $payrollRun->status
                    . '.',
            ]);
        }

        $period = $payrollRun->payrollPeriod;

        if (
            in_array(
                $period->status,
                [
                    PayrollPeriod::STATUS_APPROVED,
                    PayrollPeriod::STATUS_PAID,
                    PayrollPeriod::STATUS_CLOSED,
                ],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'payroll_period' =>
                    'The payroll period cannot be processed because it is '
                    . $period->status
                    . '.',
            ]);
        }

        if (! $period->start_date || ! $period->end_date) {
            throw ValidationException::withMessages([
                'payroll_period' =>
                    'The payroll period must have a start date and end date.',
            ]);
        }

        if (
            Carbon::parse($period->end_date)->lessThan(
                Carbon::parse($period->start_date)
            )
        ) {
            throw ValidationException::withMessages([
                'payroll_period' =>
                    'The payroll period end date cannot be before the start date.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Name
    |--------------------------------------------------------------------------
    */

    protected function employeeName(Employee $employee): string
    {
        $name = trim(
            implode(' ', array_filter([
                $employee->first_name,
                $employee->middle_name,
                $employee->last_name,
                $employee->other_name,
            ]))
        );

        return $name !== ''
            ? $name
            : (string) $employee->employee_number;
    }

    /*
    |--------------------------------------------------------------------------
    | Money
    |--------------------------------------------------------------------------
    */

    protected function money(
        float|int|string|null $amount
    ): float {
        return round((float) $amount, 2);
    }
}
