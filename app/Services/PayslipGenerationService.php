<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Employee;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\Payslip;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayslipGenerationService
{
    /**
     * Generate or regenerate payslips for all payable items in a posted run.
     */
    public function generateForPayrollRun(PayrollRun $payrollRun): Collection
    {
        $this->validatePayrollRun($payrollRun);

        return DB::transaction(function () use ($payrollRun) {
            $payrollRun->loadMissing('payrollPeriod');

            $items = PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('is_payable', true)
                ->whereNotNull('employee_id')
                ->orderBy('employee_number')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'payroll_run' =>
                        'No payable payroll items were found for this payroll run.',
                ]);
            }

            $payslips = collect();

            foreach ($items as $item) {
                $payslip = $this->generateForPayrollItem(
                    $payrollRun,
                    $item
                );

                if ($payslip) {
                    $payslips->push($payslip);
                }
            }

            if ($payslips->isEmpty()) {
                throw ValidationException::withMessages([
                    'payroll_run' =>
                        'No payslips could be generated for this payroll run.',
                ]);
            }

            return $payslips;
        });
    }

    /**
     * Generate or update a payslip for one payroll item.
     */
    public function generateForPayrollItem(
        PayrollRun $payrollRun,
        PayrollRunItem $item
    ): ?Payslip {
        if ((int) $item->payroll_run_id !== (int) $payrollRun->id) {
            throw ValidationException::withMessages([
                'payroll_item' =>
                    'The payroll item does not belong to the selected payroll run.',
            ]);
        }

        if (! (bool) $item->is_payable || ! $item->employee_id) {
            return null;
        }

        $payrollRun->loadMissing('payrollPeriod');

        if (! $payrollRun->payrollPeriod) {
            throw ValidationException::withMessages([
                'payroll_period' =>
                    'The payroll run is not linked to a payroll period.',
            ]);
        }

        $employee = Employee::query()->find($item->employee_id);

        if (! $employee) {
            throw ValidationException::withMessages([
                'employee' =>
                    'The employee associated with payroll item '
                    . $item->id
                    . ' could not be found.',
            ]);
        }

        $payslip = Payslip::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->where('payroll_run_item_id', $item->id)
            ->first();

        if (! $payslip) {
            $payslip = Payslip::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('employee_id', $employee->id)
                ->first();
        }

        if ($payslip && $payslip->isLocked()) {
            return $payslip->fresh();
        }

        $payload = $this->buildPayslipData(
            $payrollRun,
            $item,
            $employee,
            $payslip
        );

        if (! $payslip) {
            $payslip = new Payslip();
        }

        $payslip->forceFill($payload);
        $payslip->save();

        return $payslip->fresh();
    }

    /**
     * Build a consistent payslip snapshot from the posted payroll item.
     */
    protected function buildPayslipData(
        PayrollRun $payrollRun,
        PayrollRunItem $item,
        Employee $employee,
        ?Payslip $existingPayslip = null
    ): array {
        $period = $payrollRun->payrollPeriod;

        if (! $period) {
            throw ValidationException::withMessages([
                'payroll_period' =>
                    'The payroll run is not linked to a payroll period.',
            ]);
        }

        $earnings = $this->buildEarnings($item);
        $deductions = $this->buildDeductions($item);

        $grossPay = $this->money(
            $item->gross_pay ?? $this->sumLines($earnings)
        );

        $totalDeductions = $this->money(
            $deductions
                ? $this->sumLines($deductions)
                : ($item->total_deductions ?? 0)
        );

        $netPay = $this->money($grossPay - $totalDeductions);

        $employerNssf = $this->money($item->employer_nssf);
        $employerHousingLevy = $this->money($item->employer_housing_levy);
        $employerPension = $this->money($item->employer_pension);
        $otherEmployerContributions = $this->money(
            $item->other_employer_contributions
        );

        $calculatedEmployerContributions = $this->money(
            $employerNssf
            + $employerHousingLevy
            + $employerPension
            + $otherEmployerContributions
        );

        $storedEmployerContributions = $this->money(
            $item->total_employer_contributions
        );

        $totalEmployerContributions = $storedEmployerContributions > 0
            ? $storedEmployerContributions
            : $calculatedEmployerContributions;

        $totalPayrollCost = $this->money(
            $grossPay + $totalEmployerContributions
        );

        $employeeName = $this->employeeName($employee, $item);

        $department = $this->employeeDetail(
            $employee,
            $item,
            'department'
        );

        $jobTitle = $this->employeeDetail(
            $employee,
            $item,
            'job_title'
        );

        $metadata = $this->arrayValue($item->metadata);

        $paymentMethod = $this->firstNonEmpty([
            $this->value($item, 'payment_method'),
            $metadata['payment_method'] ?? null,
            $this->value($employee, 'payment_method'),
        ]);

        $paymentReference = $this->firstNonEmpty([
            $this->value($item, 'payment_reference'),
            $metadata['payment_reference'] ?? null,
        ]);

        /*
         * Keep the existing payroll item values and expose the deduction
         * lines, including Welfare Contribution, in the payslip snapshot.
         */
        $welfareContribution = $this->findDeductionAmount(
            $deductions,
            ['welfare contribution', 'welfare', 'welfare deduction']
        );

        return [
            'payroll_run_id' => $payrollRun->id,
            'payroll_run_item_id' => $item->id,
            'payroll_period_id' => $period->id,
            'employee_id' => $employee->id,

            'payslip_number' => $this->generatePayslipNumber(
                $payrollRun,
                $employee,
                $existingPayslip
            ),

            'employee_number' => $this->firstNonEmpty([
                $this->value($employee, 'employee_number'),
                $this->value($item, 'employee_number'),
            ]),

            'employee_name' => $employeeName,
            'employment_type' => $this->firstNonEmpty([
                $this->value($item, 'employment_type'),
                $this->value($employee, 'employment_type'),
            ]),

            'department' => $department,
            'job_title' => $jobTitle,

            'national_id' => $this->firstNonEmpty([
                $this->value($employee, 'national_id'),
                $this->value($employee, 'id_number'),
            ]),

            'kra_pin' => $this->value($employee, 'kra_pin'),
            'nssf_number' => $this->value($employee, 'nssf_number'),
            'shif_number' => $this->firstNonEmpty([
                $this->value($employee, 'shif_number'),
                $this->value($employee, 'sha_number'),
            ]),

            'period_start' => $period->start_date,
            'period_end' => $period->end_date,
            'pay_date' => $period->pay_date ?? $period->end_date,

            'days_in_period' => $this->money($item->days_in_period ?? 0),
            'days_worked' => $this->money($item->days_worked ?? 0),
            'days_absent' => $this->money($item->days_absent ?? 0),

            'basic_salary' => $this->money($item->basic_salary),
            'housing_allowance' => $this->money($item->housing_allowance),
            'transport_allowance' => $this->money($item->transport_allowance),
            'other_allowances' => $this->money($item->other_allowances),
            'overtime_pay' => $this->money($item->overtime_pay),
            'bonus' => $this->money($item->bonus),
            'commission' => $this->money($item->commission),
            'gross_pay' => $grossPay,

            'earnings' => $earnings,

            'taxable_pay' => $this->money($item->taxable_pay),
            'paye' => $this->money($item->paye),
            'personal_relief' => $this->money($item->personal_relief),
            'insurance_relief' => $this->money($item->insurance_relief),
            'other_reliefs' => $this->money($item->other_reliefs),

            'nssf' => $this->money($item->nssf),
            'shif' => $this->money($item->shif),
            'housing_levy' => $this->money($item->housing_levy),
            'loan_deductions' => $this->money($item->loan_deductions),
            'advance_deductions' => $this->money($item->advance_deductions),
            'pension_deductions' => $this->money($item->pension_deductions),
            'other_deductions' => $this->money($item->other_deductions),
            'unpaid_leave_deduction' => $this->money(
                $item->unpaid_leave_deduction
            ),

            /*
             * Welfare is represented in the deductions array rather than
             * writing to a new database column that may not exist.
             */
            'deductions' => $deductions,
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,

            'employer_nssf' => $employerNssf,
            'employer_housing_levy' => $employerHousingLevy,
            'employer_pension' => $employerPension,
            'other_employer_contributions' => $otherEmployerContributions,
            'total_employer_contributions' => $totalEmployerContributions,
            'total_payroll_cost' => $totalPayrollCost,

            'payment_method' => $paymentMethod,
            'payment_reference' => $paymentReference,

            'status' => Payslip::STATUS_GENERATED,
        ];
    }

    /**
     * Build earnings without adding gross pay as an earning line.
     */
    protected function buildEarnings(PayrollRunItem $item): array
    {
        $lines = [];

        $scalarLines = [
            'Basic Salary' => 'basic_salary',
            'Housing Allowance' => 'housing_allowance',
            'Transport Allowance' => 'transport_allowance',
            'Other Allowances' => 'other_allowances',
            'Overtime Pay' => 'overtime_pay',
            'Bonus' => 'bonus',
            'Commission' => 'commission',
        ];

        foreach ($scalarLines as $label => $field) {
            $amount = $this->money($item->getAttribute($field));

            if ($amount > 0) {
                $lines[] = [
                    'label' => $label,
                    'amount' => $amount,
                ];
            }
        }

        foreach ($this->arrayValue($item->earnings) as $line) {
            $normalized = $this->normalizeLine($line);

            if (! $normalized || $this->isGrossPayLabel($normalized['label'])) {
                continue;
            }

            $lines[] = $normalized;
        }

        return $this->uniqueLines($lines);
    }

    /**
     * Build deductions from payroll fields and salary adjustment snapshots.
     */
    protected function buildDeductions(PayrollRunItem $item): array
    {
        $lines = [];

        $scalarLines = [
            'PAYE' => 'paye',
            'NSSF' => 'nssf',
            'SHIF' => 'shif',
            'Housing Levy' => 'housing_levy',
            'Loan Deductions' => 'loan_deductions',
            'Advance Deductions' => 'advance_deductions',
            'Pension' => 'pension_deductions',
            'Other Deductions' => 'other_deductions',
            'Unpaid Leave' => 'unpaid_leave_deduction',
        ];

        foreach ($scalarLines as $label => $field) {
            $amount = $this->money($item->getAttribute($field));

            if ($amount <= 0) {
                continue;
            }

            /*
             * If a detailed adjustment line already exists, do not also
             * display its amount under the generic Other Deductions label.
             */
            if (
                $field === 'other_deductions'
                && $this->hasDetailedOtherDeductionLines($item)
            ) {
                continue;
            }

            $lines[] = [
                'label' => $label,
                'amount' => $amount,
            ];
        }

        foreach ($this->arrayValue($item->deductions) as $line) {
            $normalized = $this->normalizeLine($line);

            if (!$normalized) {
                continue;
            }

            $lines[] = $normalized;
        }

        return $this->uniqueLines($lines);
    }

    /**
     * Check whether the payroll item already contains detailed deduction
     * lines, such as Welfare Contribution, in its JSON snapshot.
     */
    protected function hasDetailedOtherDeductionLines(
        PayrollRunItem $item
    ): bool {
        foreach ($this->arrayValue($item->deductions) as $line) {
            $normalized = $this->normalizeLine($line);

            if (!$normalized) {
                continue;
            }

            if (!in_array(
                mb_strtolower($normalized['label']),
                [
                    'paye',
                    'nssf',
                    'shif',
                    'housing levy',
                    'loan deductions',
                    'advance deductions',
                    'pension',
                    'unpaid leave',
                ],
                true
            )) {
                return true;
            }
        }

        return false;
    }

    /**
     * Find a deduction by its displayed label.
     */
    protected function findDeductionAmount(
        array $deductions,
        array $labels
    ): float {
        foreach ($deductions as $line) {
            $label = mb_strtolower(trim((string) ($line['label'] ?? '')));

            if (in_array($label, $labels, true)) {
                return $this->money($line['amount'] ?? 0);
            }
        }

        return 0.00;
    }

    /**
     * Normalize common JSON line formats to label and amount.
     */
    protected function normalizeLine(mixed $line): ?array
    {
        if (is_object($line)) {
            $line = (array) $line;
        }

        if (!is_array($line)) {
            return null;
        }

        $label = $this->firstNonEmpty([
            $line['label'] ?? null,
            $line['name'] ?? null,
            $line['component_name'] ?? null,
            $line['description'] ?? null,
            $line['title'] ?? null,
        ]);

        $amount = $line['amount']
            ?? $line['value']
            ?? $line['total']
            ?? $line['calculated_amount']
            ?? null;

        if ($label === null || !is_numeric($amount)) {
            return null;
        }

        $amount = $this->money($amount);

        if ($amount <= 0) {
            return null;
        }

        return [
            'label' => trim($label),
            'amount' => $amount,
        ];
    }

    /**
     * Remove exact duplicate component lines.
     */
    protected function uniqueLines(array $lines): array
    {
        $unique = [];
        $seen = [];

        foreach ($lines as $line) {
            $normalized = $this->normalizeLine($line);

            if (!$normalized) {
                continue;
            }

            $key = mb_strtolower(trim($normalized['label']))
                . '|'
                . number_format($normalized['amount'], 2, '.', '');

            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $unique[] = $normalized;
        }

        return $unique;
    }

    protected function isGrossPayLabel(string $label): bool
    {
        return in_array(mb_strtolower(trim($label)), [
            'gross',
            'gross pay',
            'total gross',
            'gross salary',
        ], true);
    }

    protected function sumLines(array $lines): float
    {
        return $this->money(array_sum(array_map(
            fn (array $line) => (float) $line['amount'],
            $lines
        )));
    }

    protected function employeeName(
        Employee $employee,
        PayrollRunItem $item
    ): string {
        $name = trim(implode(' ', array_filter([
            $this->value($employee, 'first_name'),
            $this->value($employee, 'middle_name'),
            $this->value($employee, 'last_name'),
            $this->value($employee, 'other_name'),
        ])));

        return $name !== ''
            ? $name
            : (string) $this->firstNonEmpty([
                $this->value($employee, 'employee_name'),
                $this->value($item, 'employee_name'),
                $this->value($employee, 'employee_number'),
                $this->value($item, 'employee_number'),
                $employee->id,
            ]);
    }

    protected function employeeDetail(
        Employee $employee,
        PayrollRunItem $item,
        string $field
    ): ?string {
        $value = $this->firstNonEmpty([
            $this->value($item, $field),
            $this->value($employee, $field),
        ]);

        if ($value !== null) {
            return $this->detailLabel($value);
        }

        if ($field === 'department' && method_exists($employee, 'department')) {
            $department = $employee->department;

            if ($department) {
                return $this->firstNonEmpty([
                    $this->value($department, 'name'),
                    $this->value($department, 'department_name'),
                ]);
            }
        }

        if ($field === 'job_title') {
            foreach (['position', 'jobTitle'] as $relation) {
                if (method_exists($employee, $relation)) {
                    $related = $employee->{$relation};

                    if ($related) {
                        $label = $this->firstNonEmpty([
                            $this->value($related, 'title'),
                            $this->value($related, 'name'),
                            $this->value($related, 'job_title'),
                        ]);

                        if ($label !== null) {
                            return $label;
                        }
                    }
                }
            }
        }

        return null;
    }

    protected function detailLabel(mixed $value): ?string
    {
        if (is_object($value)) {
            return $this->firstNonEmpty([
                $this->value($value, 'name'),
                $this->value($value, 'title'),
                $this->value($value, 'department_name'),
                $this->value($value, 'job_title'),
            ]);
        }

        if (is_array($value)) {
            return $this->firstNonEmpty([
                $value['name'] ?? null,
                $value['title'] ?? null,
                $value['department_name'] ?? null,
                $value['job_title'] ?? null,
            ]);
        }

        $string = trim((string) $value);

        return $string !== '' ? $string : null;
    }

    protected function generatePayslipNumber(
        PayrollRun $payrollRun,
        Employee $employee,
        ?Payslip $existingPayslip = null
    ): string {
        $existing = $existingPayslip;

        if (!$existing) {
            $existing = Payslip::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('employee_id', $employee->id)
                ->first();
        }

        if ($existing && $existing->payslip_number) {
            return (string) $existing->payslip_number;
        }

        $company = null;

        if (method_exists($payrollRun, 'company')) {
            $company = $payrollRun->company;
        }

        if (!$company) {
            $company = Company::query()
                ->where('is_active', true)
                ->latest('id')
                ->first();
        }

        $prefix = strtoupper(trim((string) (
            $company?->payslip_prefix ?? 'PS'
        )));

        if ($prefix === '') {
            $prefix = 'PS';
        }

        $runNumber = preg_replace(
            '/[^A-Za-z0-9-]/',
            '',
            (string) $payrollRun->run_number
        );

        if (!$runNumber) {
            $runNumber = str_pad(
                (string) $payrollRun->id,
                6,
                '0',
                STR_PAD_LEFT
            );
        }

        $employeeNumber = preg_replace(
            '/[^A-Za-z0-9-]/',
            '',
            (string) ($employee->employee_number ?? $employee->id)
        );

        if (!$employeeNumber) {
            $employeeNumber = str_pad(
                (string) $employee->id,
                6,
                '0',
                STR_PAD_LEFT
            );
        }

        return $prefix . '-' . $runNumber . '-' . $employeeNumber;
    }

    protected function validatePayrollRun(PayrollRun $payrollRun): void
    {
        $payrollRun->loadMissing('payrollPeriod');

        if (!$payrollRun->payrollPeriod) {
            throw ValidationException::withMessages([
                'payroll_run' =>
                    'The payroll run is not linked to a payroll period.',
            ]);
        }

        if ($payrollRun->status !== PayrollRun::STATUS_POSTED) {
            throw ValidationException::withMessages([
                'payroll_run' =>
                    'Payslips can only be generated after the payroll run has been posted.',
            ]);
        }

        $hasItems = PayrollRunItem::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->exists();

        if (!$hasItems) {
            throw ValidationException::withMessages([
                'payroll_run' =>
                    'The posted payroll run does not contain any payroll items.',
            ]);
        }
    }

    protected function value(mixed $model, string $key): mixed
    {
        if (is_object($model) && method_exists($model, 'getAttribute')) {
            return $model->getAttribute($key);
        }

        if (is_array($model)) {
            return $model[$key] ?? null;
        }

        return null;
    }

    protected function arrayValue(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_object($value)) {
            return (array) $value;
        }

        if (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    protected function firstNonEmpty(array $values): ?string
    {
        foreach ($values as $value) {
            if ($value === null || is_array($value) || is_object($value)) {
                continue;
            }

            $value = trim((string) $value);

            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    protected function money(mixed $amount): float
    {
        return round((float) ($amount ?? 0), 2);
    }
}
