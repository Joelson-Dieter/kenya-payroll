<?php

namespace App\Services\Payroll;

use App\Models\Employee;
use App\Models\NitaRate;
use App\Models\PayrollRun;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class NitaCalculationService
{
    /**
     * Calculate NITA for a payroll run.
     *
     * NITA is an employer-paid statutory levy and is NOT deducted
     * from employee salaries.
     *
     * Calculation:
     * Eligible employees × applicable NITA levy amount
     *
     * @return array{
     *     payroll_run_id: int,
     *     payroll_month: string,
     *     eligible_employee_count: int,
     *     levy_amount_per_employee: float,
     *     total_nita: float,
     *     employee_deduction: float,
     *     employer_liability: float,
     *     rate_id: int
     * }
     */
    public function calculate(PayrollRun $payrollRun): array
    {
        $payrollDate = $this->getPayrollDate($payrollRun);

        $nitaRate = $this->getApplicableRate($payrollDate);

        $employees = $this->getEligibleEmployees($payrollRun);

        $employeeCount = $employees->count();

        $levyAmount = round((float) $nitaRate->levy_amount, 2);

        $totalNita = round($employeeCount * $levyAmount, 2);

        return [
            'payroll_run_id' => $payrollRun->getKey(),
            'payroll_month' => $payrollDate->format('Y-m'),
            'eligible_employee_count' => $employeeCount,
            'levy_amount_per_employee' => $levyAmount,
            'total_nita' => $totalNita,

            // NITA is never deducted from employees.
            'employee_deduction' => 0.00,

            // Entire NITA amount is the employer's liability.
            'employer_liability' => $totalNita,

            'rate_id' => $nitaRate->getKey(),
        ];
    }

    /**
     * Get the NITA amount for a payroll run.
     */
    public function getAmount(PayrollRun $payrollRun): float
    {
        return $this->calculate($payrollRun)['total_nita'];
    }

    /**
     * Get the number of employees eligible for NITA.
     */
    public function getEligibleEmployeeCount(PayrollRun $payrollRun): int
    {
        return $this->getEligibleEmployees($payrollRun)->count();
    }

    /**
     * Get the applicable NITA rate for a payroll date.
     */
    public function getApplicableRate(Carbon $payrollDate): NitaRate
    {
        $rate = NitaRate::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $payrollDate->toDateString())
            ->where(function ($query) use ($payrollDate) {
                $query
                    ->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $payrollDate->toDateString());
            })
            ->orderByDesc('effective_from')
            ->first();

        if (!$rate) {
            throw ValidationException::withMessages([
                'nita' => 'No active NITA rate is configured for the payroll date.',
            ]);
        }

        return $rate;
    }

    /**
     * Determine the payroll date used to select the NITA rate.
     */
    protected function getPayrollDate(PayrollRun $payrollRun): Carbon
    {
        $date = $payrollRun->payroll_date
            ?? $payrollRun->payment_date
            ?? $payrollRun->period_end
            ?? $payrollRun->period_start;

        if (!$date) {
            throw ValidationException::withMessages([
                'payroll_run' => 'The payroll run does not have a valid payroll date.',
            ]);
        }

        return Carbon::parse($date);
    }

    /**
     * Get employees who are eligible for NITA for this payroll run.
     *
     * NITA is based on the number of employees covered by the payroll,
     * not on employee salary or a percentage of earnings.
     *
     * Where PayrollRun has a payrollRunItems relationship, use the
     * employees represented in that run. This ensures NITA is calculated
     * from the actual payroll being processed.
     *
     * @return Collection<int, Employee>
     */
    protected function getEligibleEmployees(PayrollRun $payrollRun): Collection
    {
        if (method_exists($payrollRun, 'payrollRunItems')) {
            $employees = $payrollRun->payrollRunItems()
                ->with('employee')
                ->get()
                ->pluck('employee')
                ->filter()
                ->unique(fn (Employee $employee) => $employee->getKey())
                ->values();

            if ($employees->isNotEmpty()) {
                return $employees;
            }
        }

        /*
         * Fallback for payroll runs where payroll items have not yet
         * been loaded or the relationship is not available.
         *
         * Only active employees are considered.
         */
        return Employee::query()
            ->where(function ($query) {
                $query
                    ->whereNull('employment_status')
                    ->orWhereIn('employment_status', [
                        'active',
                        'Active',
                    ]);
            })
            ->get();
    }
}