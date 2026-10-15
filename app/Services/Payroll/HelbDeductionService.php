<?php

namespace App\Services\Payroll;

use App\Models\Employee;
use App\Models\HelbDeduction;
use App\Models\PayrollRunItem;
use Illuminate\Validation\ValidationException;

class HelbDeductionService
{
    /**
     * Calculate the HELB deduction for an employee.
     *
     * HELB is an employee-specific payroll deduction.
     * The configured repayment amount is stored in the employee's
     * HelbDeduction record.
     *
     * The calculated amount will never exceed the outstanding
     * HELB loan balance when a balance is available.
     */
    public function calculate(
        Employee $employee,
        ?PayrollRunItem $payrollRunItem = null
    ): float {
        $helb = $this->getDeduction($employee);

        /*
        |--------------------------------------------------------------------------
        | No HELB configuration
        |--------------------------------------------------------------------------
        */

        if (! $helb) {
            return 0.00;
        }

        /*
        |--------------------------------------------------------------------------
        | HELB must be active
        |--------------------------------------------------------------------------
        */

        if (! $helb->isActive()) {
            return 0.00;
        }

        /*
        |--------------------------------------------------------------------------
        | Check HELB effective period
        |--------------------------------------------------------------------------
        */

        $payrollDate = $this->getPayrollDate($payrollRunItem);

        if (
            $payrollDate !== null &&
            ! $helb->isEffective($payrollDate)
        ) {
            return 0.00;
        }

        /*
        |--------------------------------------------------------------------------
        | Get configured repayment amount
        |--------------------------------------------------------------------------
        */

        $amount = $helb->getDeductionAmountValue();

        if ($amount <= 0) {
            return 0.00;
        }

        /*
        |--------------------------------------------------------------------------
        | Respect outstanding loan balance
        |--------------------------------------------------------------------------
        |
        | If the balance is available, the final deduction cannot exceed
        | the amount still owed.
        |
        */

        if ($helb->outstanding_balance !== null) {
            $balance = $helb->getOutstandingBalanceValue();

            if ($balance <= 0) {
                return 0.00;
            }

            $amount = min($amount, $balance);
        }

        return $this->validateAmount($amount);
    }

    /**
     * Validate a HELB deduction amount.
     *
     * HELB deductions cannot be negative.
     */
    public function validateAmount(float $amount): float
    {
        if ($amount < 0) {
            throw ValidationException::withMessages([
                'helb_deduction' => 'HELB deduction cannot be negative.',
            ]);
        }

        return round($amount, 2);
    }

    /**
     * Determine whether an employee has an active HELB deduction.
     *
     * An active deduction must also have an outstanding balance.
     */
    public function hasActiveDeduction(Employee $employee): bool
    {
        $helb = $this->getDeduction($employee);

        if (! $helb) {
            return false;
        }

        return $helb->isActive()
            && $helb->hasOutstandingBalance();
    }

    /**
     * Determine whether an employee has a HELB deduction
     * that is effective on a particular date.
     */
    public function hasEffectiveDeduction(
        Employee $employee,
        $date
    ): bool {
        $helb = $this->getDeduction($employee);

        if (! $helb) {
            return false;
        }

        if (! $helb->isActive()) {
            return false;
        }

        if (! $helb->hasOutstandingBalance()) {
            return false;
        }

        return $helb->isEffective($date);
    }

    /**
     * Get the HELB deduction record for an employee.
     */
    public function getDeduction(
        Employee $employee
    ): ?HelbDeduction {
        if (! method_exists($employee, 'helbDeduction')) {
            return null;
        }

        $helb = $employee->helbDeduction;

        return $helb instanceof HelbDeduction
            ? $helb
            : null;
    }

    /**
     * Get the configured HELB repayment amount.
     */
    public function getConfiguredAmount(
        Employee $employee
    ): float {
        $helb = $this->getDeduction($employee);

        if (! $helb) {
            return 0.00;
        }

        return $this->validateAmount(
            $helb->getDeductionAmountValue()
        );
    }

    /**
     * Get the outstanding HELB balance.
     */
    public function getOutstandingBalance(
        Employee $employee
    ): float {
        $helb = $this->getDeduction($employee);

        if (! $helb) {
            return 0.00;
        }

        return round(
            max(0, $helb->getOutstandingBalanceValue()),
            2
        );
    }

    /**
     * Get the payroll date used to determine HELB effectiveness.
     */
    protected function getPayrollDate(
        ?PayrollRunItem $payrollRunItem
    ) {
        if (! $payrollRunItem) {
            return null;
        }

        $payrollRun = $payrollRunItem->payrollRun;

        if (! $payrollRun) {
            return null;
        }

        $period = $payrollRun->payrollPeriod;

        if (! $period) {
            return null;
        }

        return $period->end_date;
    }
}
