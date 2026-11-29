<?php

namespace App\Services\Reports;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SalaryReportService
{
    public function generate(array $filters = []): array
    {
        $periodId = $filters['payroll_period_id'] ?? null;

        if (!$periodId) {
            return $this->emptyReport($filters);
        }

        $period = PayrollPeriod::query()->findOrFail($periodId);

        $run = PayrollRun::query()
            ->where('payroll_period_id', $period->id)
            ->whereIn('status', ['processed', 'approved', 'posted', 'completed'])
            ->orderByDesc('id')
            ->first();

        if (!$run) {
            return [
                'period' => $period,
                'run' => null,
                'rows' => collect(),
                'earning_columns' => [],
                'deduction_columns' => [],
                'totals' => $this->emptyTotals(),
                'filters' => $filters,
            ];
        }

        $query = PayrollRunItem::query()
            ->where('payroll_run_id', $run->id);

        $this->applyFilters($query, $filters);

        $rows = $query->get()
            ->map(fn (PayrollRunItem $item) => $this->formatRow($item))
            ->filter(fn (array $row) =>
                !empty($row['employee_id'])
                || !empty($row['employee_number'])
                || !empty($row['employee_name'])
            )
            ->values();

        $earningColumns = $this->buildComponentColumns($rows, 'earning_lines');
        $deductionColumns = $this->buildComponentColumns($rows, 'deduction_lines');

        return [
            'period' => $period,
            'run' => $run,
            'rows' => $rows,
            'earning_columns' => $earningColumns,
            'deduction_columns' => $deductionColumns,
            'totals' => $this->calculateTotals($rows),
            'filters' => $filters,
        ];
    }

    protected function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['employee_id'])) {
            $employeeId = (int) $filters['employee_id'];

            if ($this->hasRelation('employee')) {
                $query->whereHas('employee', fn (Builder $q) =>
                    $q->whereKey($employeeId)
                );
            } elseif ($this->hasRelation('employeeAssignment')) {
                $query->whereHas('employeeAssignment', function (Builder $q) use ($employeeId) {
                    if ($this->columnExists('employee_assignments', 'employee_id')) {
                        $q->where('employee_id', $employeeId);
                    }
                });
            } elseif ($this->columnExists('payroll_run_items', 'employee_id')) {
                $query->where('employee_id', $employeeId);
            }
        }

        if (!empty($filters['department_id'])) {
            $departmentId = (int) $filters['department_id'];

            if (
                $this->hasRelation('employeeAssignment')
                && $this->columnExists('employee_assignments', 'department_id')
            ) {
                $query->whereHas('employeeAssignment', fn (Builder $q) =>
                    $q->where('department_id', $departmentId)
                );
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'department_id')
            ) {
                $query->whereHas('employee', fn (Builder $q) =>
                    $q->where('department_id', $departmentId)
                );
            } elseif ($this->columnExists('payroll_run_items', 'department_id')) {
                $query->where('department_id', $departmentId);
            }
        }

        if (!empty($filters['position_id'])) {
            $positionId = (int) $filters['position_id'];

            if (
                $this->hasRelation('employeeAssignment')
                && $this->columnExists('employee_assignments', 'position_id')
            ) {
                $query->whereHas('employeeAssignment', fn (Builder $q) =>
                    $q->where('position_id', $positionId)
                );
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'position_id')
            ) {
                $query->whereHas('employee', fn (Builder $q) =>
                    $q->where('position_id', $positionId)
                );
            } elseif ($this->columnExists('payroll_run_items', 'position_id')) {
                $query->where('position_id', $positionId);
            }
        }

        if (!empty($filters['employment_status'])) {
            $status = trim((string) $filters['employment_status']);

            if (
                $this->hasRelation('employeeAssignment')
                && $this->columnExists('employee_assignments', 'employment_status')
            ) {
                $query->whereHas('employeeAssignment', fn (Builder $q) =>
                    $q->where('employment_status', $status)
                );
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'employment_status')
            ) {
                $query->whereHas('employee', fn (Builder $q) =>
                    $q->where('employment_status', $status)
                );
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'status')
            ) {
                $query->whereHas('employee', fn (Builder $q) =>
                    $q->where('status', $status)
                );
            } elseif ($this->columnExists('payroll_run_items', 'employment_status')) {
                $query->where('employment_status', $status);
            }
        }
    }

    protected function formatRow(PayrollRunItem $item): array
    {
        $employee = $this->resolveEmployee($item);
        $assignment = $this->resolveAssignment($item);

        $metadata = $this->getArray($item, [
            'metadata',
            'snapshot',
            'payroll_data',
            'details',
        ]);

        /*
         * Prefer the saved payroll snapshots.
         * These contain the actual components used when payroll was processed.
         */
        $earnings = $this->getArray($item, [
            'earnings_snapshot',
            'earnings',
            'earning_breakdown',
            'earnings_breakdown',
            'salary_components',
        ]);

        $deductions = $this->getArray($item, [
            'deductions_snapshot',
            'deductions',
            'deduction_breakdown',
            'deductions_breakdown',
            'statutory_deductions',
        ]);

        $earningLines = $this->normalizeComponents($earnings, 'earning');
        $allDeductionLines = $this->normalizeComponents($deductions, 'deduction');

        $statutoryDeductions = [];
        $deductionLines = [];

        foreach ($allDeductionLines as $line) {
            if ($this->isEmployerComponent($line)) {
                continue;
            }

            $statutoryKey = $this->statutoryKey(
                $line['code'] ?? '',
                $line['label'] ?? ''
            );

            if ($statutoryKey !== null) {
                $statutoryDeductions[$statutoryKey] =
                    ($statutoryDeductions[$statutoryKey] ?? 0)
                    + $line['amount'];

                continue;
            }

            $deductionLines[] = $line;
        }

        $basicSalary = $this->firstPositiveNumeric(
            $item,
            ['basic_salary', 'basic', 'basic_pay'],
            $metadata,
            ['basic_salary', 'basic', 'basic_pay']
        );

        $housingAllowance = $this->findComponentAmount(
            $earningLines,
            ['housing allowance', 'house allowance', 'housing', 'house']
        );

        if ($housingAllowance <= 0) {
            $housingAllowance = $this->firstPositiveNumeric(
                $item,
                ['housing_allowance', 'house_allowance'],
                $metadata,
                ['housing_allowance', 'house_allowance']
            );
        }

        $transportAllowance = $this->findComponentAmount(
            $earningLines,
            ['transport allowance', 'transport', 'travel allowance', 'travel']
        );

        if ($transportAllowance <= 0) {
            $transportAllowance = $this->firstPositiveNumeric(
                $item,
                ['transport_allowance', 'travel_allowance'],
                $metadata,
                ['transport_allowance', 'travel_allowance']
            );
        }

        $totalEarnings = $this->sumComponents($earningLines);

        $grossSalary = $this->firstPositiveNumeric(
            $item,
            ['gross_salary', 'gross_pay', 'gross'],
            $metadata,
            ['gross_salary', 'gross_pay', 'gross']
        );

        if ($grossSalary <= 0 && $totalEarnings > 0) {
            $grossSalary = $totalEarnings;
        }

        if ($grossSalary <= 0) {
            $grossSalary = $basicSalary
                + $housingAllowance
                + $transportAllowance;
        }

        $otherAllowances = $this->firstPositiveNumeric(
            $item,
            ['other_allowances', 'other_allowance'],
            $metadata,
            ['other_allowances', 'other_allowance']
        );

        if ($otherAllowances <= 0 && $totalEarnings > 0) {
            $otherAllowances = max(
                0,
                $totalEarnings
                    - $basicSalary
                    - $housingAllowance
                    - $transportAllowance
            );
        }

        $employeeDeductions = $this->firstPositiveNumeric(
            $item,
            [
                'total_deductions',
                'employee_deductions',
                'deductions_total',
                'total_employee_deductions',
            ],
            $metadata,
            [
                'total_deductions',
                'employee_deductions',
                'deductions_total',
                'total_employee_deductions',
            ]
        );

        if ($employeeDeductions <= 0) {
            $employeeDeductions =
                $this->sumComponents($deductionLines)
                + array_sum($statutoryDeductions);
        }

        $netSalary = $this->firstPositiveNumeric(
            $item,
            ['net_salary', 'net_pay', 'net'],
            $metadata,
            ['net_salary', 'net_pay', 'net']
        );

        if ($netSalary <= 0 && $grossSalary > 0) {
            $netSalary = max(0, $grossSalary - $employeeDeductions);
        }

        /*
         * Employer contributions are not employee deductions.
         */
        $detailedEmployerContributions =
            $this->number($this->value($item, 'employer_nssf'))
            + $this->number($this->value($item, 'employer_housing_levy'))
            + $this->number($this->value($item, 'other_employer_contributions'));

        if ($detailedEmployerContributions > 0) {
            $employerContributions = $detailedEmployerContributions;
        } else {
            $employerContributions = $this->firstPositiveNumeric(
                $item,
                [
                    'total_employer_contributions',
                    'employer_contributions',
                    'employer_contribution',
                ],
                $metadata,
                [
                    'total_employer_contributions',
                    'employer_contributions',
                    'employer_contribution',
                ]
            );

            if ($employerContributions <= 0) {
                $employerContributions = $this->sumEmployerContributions(
                    $allDeductionLines,
                    $metadata
                );
            }
        }

        $totalEmployerCost = $this->firstPositiveNumeric(
            $item,
            [
                'total_employment_cost',
                'total_employer_cost',
                'employer_cost',
                'total_cost',
            ],
            $metadata,
            [
                'total_employment_cost',
                'total_employer_cost',
                'employer_cost',
                'total_cost',
            ]
        );

        $calculatedEmployerCost = $grossSalary + $employerContributions;

        if (
            $totalEmployerCost <= 0
            || (
                $employerContributions > 0
                && $totalEmployerCost < $calculatedEmployerCost
            )
        ) {
            $totalEmployerCost = $calculatedEmployerCost;
        }

        /*
         * Resolve statutory values from stored item columns first.
         * Snapshot values are fallback values only.
         */
        $statutoryDeductions['paye'] = $this->firstPositiveNumeric(
            $item,
            ['paye', 'payee'],
            $metadata,
            ['paye', 'payee']
        ) ?: ($statutoryDeductions['paye'] ?? 0);

        $statutoryDeductions['nssf'] = $this->firstPositiveNumeric(
            $item,
            ['nssf'],
            $metadata,
            ['nssf']
        ) ?: ($statutoryDeductions['nssf'] ?? 0);

        $statutoryDeductions['shif'] = $this->firstPositiveNumeric(
            $item,
            ['shif', 'sha'],
            $metadata,
            ['shif', 'sha']
        ) ?: ($statutoryDeductions['shif'] ?? 0);

        $statutoryDeductions['housing_levy'] = $this->firstPositiveNumeric(
            $item,
            ['housing_levy', 'employee_housing_levy'],
            $metadata,
            ['housing_levy', 'employee_housing_levy']
        ) ?: ($statutoryDeductions['housing_levy'] ?? 0);

        $statutoryDeductions = array_map(
            fn ($amount) => $this->money($amount),
            $statutoryDeductions
        );

        return [
            'id' => $item->id,

            'employee_id' => $employee?->id
                ?? $this->value($item, 'employee_id'),

            'employee_number' => $this->resolveEmployeeNumber(
                $item,
                $employee,
                $metadata
            ),

            'employee_name' => $this->resolveEmployeeName(
                $item,
                $employee,
                $metadata
            ),

            'department' => $this->resolveDepartment(
                $item,
                $employee,
                $assignment,
                $metadata
            ),

            'department_id' => $this->resolveDepartmentId(
                $item,
                $employee,
                $assignment,
                $metadata
            ),

            'position' => $this->resolvePosition(
                $item,
                $employee,
                $assignment,
                $metadata
            ),

            'position_id' => $this->resolvePositionId(
                $item,
                $employee,
                $assignment,
                $metadata
            ),

            'employment_status' => $this->resolveEmploymentStatus(
                $item,
                $employee,
                $assignment,
                $metadata
            ),

            'basic_salary' => $this->money($basicSalary),
            'housing_allowance' => $this->money($housingAllowance),
            'transport_allowance' => $this->money($transportAllowance),
            'other_allowances' => $this->money($otherAllowances),
            'gross_salary' => $this->money($grossSalary),

            'earning_lines' => $earningLines,
            'deduction_lines' => $deductionLines,
            'statutory_deductions' => $statutoryDeductions,

            'paye' => $statutoryDeductions['paye'] ?? 0,
            'nssf' => $statutoryDeductions['nssf'] ?? 0,
            'shif' => $statutoryDeductions['shif'] ?? 0,
            'housing_levy' => $statutoryDeductions['housing_levy'] ?? 0,

            'employee_deductions' => $this->money($employeeDeductions),
            'net_salary' => $this->money($netSalary),
            'employer_contributions' => $this->money($employerContributions),
            'total_employer_cost' => $this->money($totalEmployerCost),
        ];
    }

    /**
     * Normalize component snapshots into consistent line items.
     */
    protected function normalizeComponents(array $components, string $defaultType): array
    {
        $lines = [];

        foreach ($components as $key => $component) {
            if (is_numeric($component)) {
                $label = is_string($key) ? $key : '';
                $amount = $this->number($component);
                $code = is_string($key) ? Str::upper($key) : '';
                $type = $defaultType;
            } elseif (is_array($component)) {
                $label = (string) (
                    $component['label']
                    ?? $component['name']
                    ?? $component['component_name']
                    ?? $component['deduction_name']
                    ?? $component['adjustment_name']
                    ?? $component['title']
                    ?? $component['description']
                    ?? $component['code']
                    ?? (is_string($key) ? $key : '')
                );

                $amount = $this->number(
                    $component['amount']
                    ?? $component['employee_amount']
                    ?? $component['deduction_amount']
                    ?? $component['value']
                    ?? $component['total']
                    ?? 0
                );

                $code = (string) ($component['code'] ?? '');
                $type = Str::lower((string) (
                    $component['type']
                    ?? $component['category']
                    ?? $defaultType
                ));
            } else {
                continue;
            }

            $label = trim($label);

            if ($label === '' || $amount <= 0) {
                continue;
            }

            if (
                $type !== ''
                && !Str::contains($type, $defaultType)
                && !in_array($type, ['earning', 'deduction'], true)
            ) {
                continue;
            }

            $lines[] = [
                'code' => trim($code),
                'key' => $this->componentKey($label),
                'label' => $label,
                'amount' => $this->money($amount),
                'type' => $type ?: $defaultType,
            ];
        }

        return $lines;
    }

    protected function componentKey(string $label): string
    {
        return Str::lower(
            trim(preg_replace('/\s+/', ' ', $label))
        );
    }

    /**
     * Build consistent columns across all employees in the report.
     */
    protected function buildComponentColumns(Collection $rows, string $field): array
    {
        $columns = [];

        foreach ($rows as $row) {
            foreach (($row[$field] ?? []) as $line) {
                $key = $line['key'] ?? $this->componentKey($line['label'] ?? '');

                if ($key === '') {
                    continue;
                }

                if (!isset($columns[$key])) {
                    $columns[$key] = [
                        'key' => $key,
                        'label' => $line['label'],
                    ];
                }
            }
        }

        uasort($columns, fn ($a, $b) =>
            strcasecmp($a['label'], $b['label'])
        );

        return array_values($columns);
    }

    protected function statutoryKey(string $code, string $label): ?string
    {
        $value = Str::lower(trim($code . ' ' . $label));
        $value = preg_replace('/[_\-]+/', ' ', $value);

        if (
            Str::contains($value, 'paye')
            || Str::contains($value, 'pay as you earn')
            || Str::contains($value, 'payee')
        ) {
            return 'paye';
        }

        if (
            preg_match('/\bnssf\b/', $value)
            || Str::contains($value, 'national social security')
        ) {
            return 'nssf';
        }

        if (
            preg_match('/\bshif\b/', $value)
            || preg_match('/\bsha\b/', $value)
            || Str::contains($value, 'social health insurance')
        ) {
            return 'shif';
        }

        if (
            Str::contains($value, 'housing levy')
            || Str::contains($value, 'affordable housing')
        ) {
            return 'housing_levy';
        }

        return null;
    }

    protected function isEmployerComponent(array $line): bool
    {
        $type = Str::lower((string) ($line['type'] ?? ''));
        $label = Str::lower((string) ($line['label'] ?? ''));

        return Str::contains($type, 'employer')
            || Str::contains($label, 'employer contribution')
            || Str::contains($label, 'employer nssf')
            || Str::contains($label, 'employer housing');
    }

    protected function findComponentAmount(array $lines, array $names): float
    {
        foreach ($lines as $line) {
            if ($this->matchesComponentName(
                (string) ($line['label'] ?? ''),
                $names
            )) {
                return $this->number($line['amount'] ?? 0);
            }
        }

        return 0;
    }

    protected function matchesComponentName(string $name, array $names): bool
    {
        $name = Str::lower(trim($name));

        foreach ($names as $componentName) {
            $componentName = Str::lower(trim((string) $componentName));

            if ($name === $componentName || Str::contains($name, $componentName)) {
                return true;
            }
        }

        return false;
    }

    protected function sumComponents(array $components): float
    {
        return array_sum(array_map(
            fn ($component) => $this->number($component['amount'] ?? 0),
            $components
        ));
    }

    protected function calculateTotals(Collection $rows): array
    {
        $count = $rows->count();

        $basic = $rows->sum('basic_salary');
        $housing = $rows->sum('housing_allowance');
        $transport = $rows->sum('transport_allowance');
        $other = $rows->sum('other_allowances');
        $gross = $rows->sum('gross_salary');
        $deductions = $rows->sum('employee_deductions');
        $net = $rows->sum('net_salary');
        $employerContributions = $rows->sum('employer_contributions');
        $employerCost = $rows->sum('total_employer_cost');

        $componentTotals = function (string $field) use ($rows) {
            $totals = [];

            foreach ($rows as $row) {
                foreach (($row[$field] ?? []) as $line) {
                    $key = $line['key'] ?? '';

                    if ($key === '') {
                        continue;
                    }

                    $totals[$key] = ($totals[$key] ?? 0)
                        + $this->number($line['amount'] ?? 0);
                }
            }

            return array_map(
                fn ($amount) => $this->money($amount),
                $totals
            );
        };

        $statutoryTotals = [
            'paye' => $rows->sum('paye'),
            'nssf' => $rows->sum('nssf'),
            'shif' => $rows->sum('shif'),
            'housing_levy' => $rows->sum('housing_levy'),
        ];

        return [
            'employee_count' => $count,
            'basic_salary' => $this->money($basic),
            'housing_allowance' => $this->money($housing),
            'transport_allowance' => $this->money($transport),
            'other_allowances' => $this->money($other),
            'gross_salary' => $this->money($gross),
            'employee_deductions' => $this->money($deductions),
            'net_salary' => $this->money($net),
            'employer_contributions' => $this->money($employerContributions),
            'total_employer_cost' => $this->money($employerCost),

            'paye' => $this->money($statutoryTotals['paye']),
            'nssf' => $this->money($statutoryTotals['nssf']),
            'shif' => $this->money($statutoryTotals['shif']),
            'housing_levy' => $this->money($statutoryTotals['housing_levy']),

            'earning_component_totals' => $componentTotals('earning_lines'),
            'deduction_component_totals' => $componentTotals('deduction_lines'),

            'average_basic_salary' => $count > 0 ? $this->money($basic / $count) : 0,
            'average_gross_salary' => $count > 0 ? $this->money($gross / $count) : 0,
            'average_net_salary' => $count > 0 ? $this->money($net / $count) : 0,
            'average_employer_cost' => $count > 0 ? $this->money($employerCost / $count) : 0,
        ];
    }

    protected function resolveEmployee(PayrollRunItem $item)
    {
        if ($item->relationLoaded('employee')) {
            return $item->employee;
        }

        if ($this->hasRelation('employee')) {
            try {
                return $item->employee;
            } catch (\Throwable) {
                // Try assignment fallback.
            }
        }

        if ($item->relationLoaded('employeeAssignment')) {
            return $item->employeeAssignment?->employee;
        }

        if ($this->hasRelation('employeeAssignment')) {
            try {
                return $item->employeeAssignment?->employee;
            } catch (\Throwable) {
                // Continue.
            }
        }

        return null;
    }

    protected function resolveAssignment(PayrollRunItem $item)
    {
        if ($item->relationLoaded('employeeAssignment')) {
            return $item->employeeAssignment;
        }

        if ($this->hasRelation('employeeAssignment')) {
            try {
                return $item->employeeAssignment;
            } catch (\Throwable) {
                // Continue.
            }
        }

        return null;
    }

    protected function resolveEmployeeNumber(
        PayrollRunItem $item,
        $employee,
        array $metadata
    ): string {
        $value = $this->firstString(
            $item,
            ['employee_number', 'employee_no', 'staff_number', 'staff_no'],
            $metadata,
            ['employee_number', 'employee_no', 'staff_number', 'staff_no']
        );

        if ($value !== '') {
            return $value;
        }

        return trim((string) (
            $employee?->employee_number
            ?? $employee?->employee_no
            ?? $employee?->staff_number
            ?? ''
        ));
    }

    protected function resolveEmployeeName(
        PayrollRunItem $item,
        $employee,
        array $metadata
    ): string {
        $value = $this->firstString(
            $item,
            ['employee_name', 'staff_name'],
            $metadata,
            ['employee_name', 'staff_name']
        );

        if ($value !== '') {
            return $value;
        }

        if (!$employee) {
            $fallback = $this->firstString($item, ['name'], $metadata, ['name']);

            return $fallback !== '' ? $fallback : 'Unknown Employee';
        }

        foreach (['full_name', 'name'] as $attribute) {
            $value = $this->value($employee, $attribute);

            if ($value !== null && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        $name = trim(implode(' ', array_filter([
            $employee->first_name ?? null,
            $employee->middle_name ?? null,
            $employee->last_name ?? null,
        ])));

        return $name !== '' ? $name : 'Unknown Employee';
    }

    protected function resolveDepartment(
        PayrollRunItem $item,
        $employee,
        $assignment,
        array $metadata
    ): string {
        $value = $this->firstString(
            $item,
            ['department_name'],
            $metadata,
            ['department_name']
        );

        if ($value !== '') {
            return $value;
        }

        $departmentValue = $this->value($item, 'department');

        if (
            $departmentValue !== null
            && !is_object($departmentValue)
            && !is_array($departmentValue)
            && trim((string) $departmentValue) !== ''
        ) {
            return trim((string) $departmentValue);
        }

        foreach ([$assignment, $employee] as $model) {
            if (!$model) {
                continue;
            }

            try {
                if (
                    $model->relationLoaded('department')
                    || method_exists($model, 'department')
                ) {
                    return $this->resolveRelatedName($model->department ?? null);
                }
            } catch (\Throwable) {
                // Continue.
            }
        }

        return '—';
    }

    protected function resolveDepartmentId(
        PayrollRunItem $item,
        $employee,
        $assignment,
        array $metadata
    ): ?int {
        $value = $this->firstPositiveNumeric(
            $item,
            ['department_id'],
            $metadata,
            ['department_id']
        );

        if ($value > 0) {
            return (int) $value;
        }

        return $assignment?->department_id
            ? (int) $assignment->department_id
            : ($employee?->department_id ? (int) $employee->department_id : null);
    }

    protected function resolvePosition(
        PayrollRunItem $item,
        $employee,
        $assignment,
        array $metadata
    ): string {
        $value = $this->firstString(
            $item,
            ['position_name', 'job_title'],
            $metadata,
            ['position_name', 'job_title']
        );

        if ($value !== '') {
            return $value;
        }

        $positionValue = $this->value($item, 'position');

        if (
            $positionValue !== null
            && !is_object($positionValue)
            && !is_array($positionValue)
            && trim((string) $positionValue) !== ''
        ) {
            return trim((string) $positionValue);
        }

        foreach ([$assignment, $employee] as $model) {
            if (!$model) {
                continue;
            }

            try {
                if (
                    $model->relationLoaded('position')
                    || method_exists($model, 'position')
                ) {
                    return $this->resolveRelatedName($model->position ?? null);
                }
            } catch (\Throwable) {
                // Continue.
            }
        }

        return '—';
    }

    protected function resolvePositionId(
        PayrollRunItem $item,
        $employee,
        $assignment,
        array $metadata
    ): ?int {
        $value = $this->firstPositiveNumeric(
            $item,
            ['position_id'],
            $metadata,
            ['position_id']
        );

        if ($value > 0) {
            return (int) $value;
        }

        return $assignment?->position_id
            ? (int) $assignment->position_id
            : ($employee?->position_id ? (int) $employee->position_id : null);
    }

    protected function resolveEmploymentStatus(
        PayrollRunItem $item,
        $employee,
        $assignment,
        array $metadata
    ): string {
        $value = $this->firstString(
            $item,
            ['employment_status'],
            $metadata,
            ['employment_status']
        );

        if ($value !== '') {
            return $value;
        }

        foreach ([$assignment, $employee] as $model) {
            if (!$model) {
                continue;
            }

            foreach (['employment_status', 'status'] as $attribute) {
                $value = $this->value($model, $attribute);

                if ($value !== null && trim((string) $value) !== '') {
                    return trim((string) $value);
                }
            }
        }

        return '—';
    }

    protected function resolveRelatedName($model): string
    {
        if (!$model) {
            return '—';
        }

        foreach ([
            'name',
            'title',
            'position_name',
            'job_title',
            'department_name',
        ] as $attribute) {
            $value = $this->value($model, $attribute);

            if ($value !== null && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return '—';
    }

    protected function sumEmployerContributions(
        array $deductions,
        array $metadata
    ): float {
        $total = 0;

        foreach ($deductions as $deduction) {
            if (!is_array($deduction)) {
                continue;
            }

            $type = Str::lower((string) (
                $deduction['type'] ?? $deduction['category'] ?? ''
            ));

            $name = Str::lower((string) (
                $deduction['name']
                ?? $deduction['component_name']
                ?? $deduction['label']
                ?? ''
            ));

            if (
                Str::contains($type, 'employer')
                || Str::contains($name, 'employer')
                || filter_var($deduction['employer'] ?? false, FILTER_VALIDATE_BOOLEAN)
            ) {
                $total += $this->number(
                    $deduction['amount']
                    ?? $deduction['value']
                    ?? $deduction['total']
                    ?? 0
                );
            }
        }

        if ($total > 0) {
            return $total;
        }

        foreach ([
            'total_employer_contributions',
            'employer_contributions',
            'employer_contribution',
        ] as $key) {
            if (
                array_key_exists($key, $metadata)
                && $this->number($metadata[$key]) > 0
            ) {
                return $this->number($metadata[$key]);
            }
        }

        return 0;
    }

    protected function getArray(PayrollRunItem $item, array $keys): array
    {
        foreach ($keys as $key) {
            $value = $this->value($item, $key);

            if (is_array($value)) {
                if ($value !== []) {
                    return $value;
                }

                continue;
            }

            if ($value instanceof Collection) {
                $array = $value->toArray();

                if ($array !== []) {
                    return $array;
                }

                continue;
            }

            if (is_object($value)) {
                $array = (array) $value;

                if ($array !== []) {
                    return $array;
                }
            }

            if (is_string($value) && trim($value) !== '') {
                $decoded = json_decode($value, true);

                if (is_array($decoded) && $decoded !== []) {
                    return $decoded;
                }
            }
        }

        return [];
    }

    protected function value($model, string $key)
    {
        if (!$model) {
            return null;
        }

        try {
            return $model->{$key};
        } catch (\Throwable) {
            return null;
        }
    }

    protected function firstPositiveNumeric(
        $model,
        array $modelKeys,
        array $metadata = [],
        array $metadataKeys = []
    ): float {
        foreach ($modelKeys as $key) {
            $value = $this->value($model, $key);

            if (
                $value !== null
                && $value !== ''
                && is_numeric($value)
                && (float) $value > 0
            ) {
                return $this->number($value);
            }
        }

        foreach ($metadataKeys as $key) {
            if (
                array_key_exists($key, $metadata)
                && is_numeric($metadata[$key])
                && (float) $metadata[$key] > 0
            ) {
                return $this->number($metadata[$key]);
            }
        }

        return 0;
    }

    protected function firstString(
        $model,
        array $modelKeys,
        array $metadata = [],
        array $metadataKeys = []
    ): string {
        foreach ($modelKeys as $key) {
            $value = $this->value($model, $key);

            if ($value !== null && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        foreach ($metadataKeys as $key) {
            if (
                array_key_exists($key, $metadata)
                && trim((string) $metadata[$key]) !== ''
            ) {
                return trim((string) $metadata[$key]);
            }
        }

        return '';
    }

    protected function hasRelation(string $relation): bool
    {
        return method_exists(PayrollRunItem::class, $relation);
    }

    protected function columnExists(string $table, string $column): bool
    {
        try {
            return Schema::hasColumn($table, $column);
        } catch (\Throwable) {
            return false;
        }
    }

    protected function money($value): float
    {
        return round($this->number($value), 2);
    }

    protected function number($value): float
    {
        if ($value === null || $value === '') {
            return 0;
        }

        if (is_string($value)) {
            $value = str_replace(',', '', trim($value));
        }

        return is_numeric($value) ? (float) $value : 0;
    }

    protected function emptyReport(array $filters = []): array
    {
        return [
            'period' => null,
            'run' => null,
            'rows' => collect(),
            'earning_columns' => [],
            'deduction_columns' => [],
            'totals' => $this->emptyTotals(),
            'filters' => $filters,
        ];
    }

    protected function emptyTotals(): array
    {
        return [
            'employee_count' => 0,
            'basic_salary' => 0,
            'housing_allowance' => 0,
            'transport_allowance' => 0,
            'other_allowances' => 0,
            'gross_salary' => 0,
            'employee_deductions' => 0,
            'net_salary' => 0,
            'employer_contributions' => 0,
            'total_employer_cost' => 0,
            'paye' => 0,
            'nssf' => 0,
            'shif' => 0,
            'housing_levy' => 0,
            'earning_component_totals' => [],
            'deduction_component_totals' => [],
            'average_basic_salary' => 0,
            'average_gross_salary' => 0,
            'average_net_salary' => 0,
            'average_employer_cost' => 0,
        ];
    }
}
