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
    /**
     * Generate the Salary Report from the selected processed payroll run.
     */
    public function generate(array $filters = []): array
    {
        $periodId = $filters['payroll_period_id'] ?? null;

        if (!$periodId) {
            return $this->emptyReport($filters);
        }

        $period = PayrollPeriod::query()->findOrFail($periodId);

        $run = PayrollRun::query()
            ->where('payroll_period_id', $period->id)
            ->whereIn('status', [
                'processed',
                'approved',
                'posted',
                'completed',
            ])
            ->orderByDesc('id')
            ->first();

        if (!$run) {
            return [
                'period' => $period,
                'run' => null,
                'rows' => collect(),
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

        return [
            'period' => $period,
            'run' => $run,
            'rows' => $rows,
            'totals' => $this->calculateTotals($rows),
            'filters' => $filters,
        ];
    }

    /**
     * Apply report filters.
     */
    protected function applyFilters(
        Builder $query,
        array $filters
    ): void {
        if (!empty($filters['employee_id'])) {
            $employeeId = (int) $filters['employee_id'];

            if ($this->hasRelation('employee')) {
                $query->whereHas('employee', function (Builder $q) use ($employeeId) {
                    $q->whereKey($employeeId);
                });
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
                $query->whereHas('employeeAssignment', function (Builder $q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'department_id')
            ) {
                $query->whereHas('employee', function (Builder $q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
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
                $query->whereHas('employeeAssignment', function (Builder $q) use ($positionId) {
                    $q->where('position_id', $positionId);
                });
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'position_id')
            ) {
                $query->whereHas('employee', function (Builder $q) use ($positionId) {
                    $q->where('position_id', $positionId);
                });
            } elseif ($this->columnExists('payroll_run_items', 'position_id')) {
                $query->where('position_id', $positionId);
            }
        }

        if (!empty($filters['employment_status'])) {
            $employmentStatus = trim((string) $filters['employment_status']);

            if (
                $this->hasRelation('employeeAssignment')
                && $this->columnExists('employee_assignments', 'employment_status')
            ) {
                $query->whereHas('employeeAssignment', function (Builder $q) use ($employmentStatus) {
                    $q->where('employment_status', $employmentStatus);
                });
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'employment_status')
            ) {
                $query->whereHas('employee', function (Builder $q) use ($employmentStatus) {
                    $q->where('employment_status', $employmentStatus);
                });
            } elseif (
                $this->hasRelation('employee')
                && $this->columnExists('employees', 'status')
            ) {
                $query->whereHas('employee', function (Builder $q) use ($employmentStatus) {
                    $q->where('status', $employmentStatus);
                });
            } elseif ($this->columnExists('payroll_run_items', 'employment_status')) {
                $query->where('employment_status', $employmentStatus);
            }
        }
    }

    /**
     * Convert a payroll item into a report row.
     */
    protected function formatRow(PayrollRunItem $item): array
    {
        $employee = $this->resolveEmployee($item);
        $assignment = $this->resolveAssignment($item);

        $earnings = $this->getArray($item, [
            'earnings',
            'earning_breakdown',
            'earnings_breakdown',
            'salary_components',
        ]);

        $deductions = $this->getArray($item, [
            'deductions',
            'deduction_breakdown',
            'deductions_breakdown',
            'statutory_deductions',
        ]);

        $metadata = $this->getArray($item, [
            'metadata',
            'snapshot',
            'payroll_data',
            'details',
        ]);

        $basicSalary = $this->firstPositiveNumeric(
            $item,
            ['basic_salary', 'basic', 'basic_pay'],
            $metadata,
            ['basic_salary', 'basic', 'basic_pay']
        );

        $housingAllowance = $this->findComponentAmount(
            $earnings,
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
            $earnings,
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

        $totalEarnings = $this->sumEarnings($earnings);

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
            $employeeDeductions = $this->sumDeductions($deductions);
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
         * EMPLOYER CONTRIBUTIONS
         *
         * Prefer detailed amounts, matching DashboardController.
         * Do not add the aggregate total to the detailed amounts.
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
                    $deductions,
                    $metadata
                );
            }
        }

        /*
         * TOTAL EMPLOYER COST
         *
         * The payroll calculation excludes NITA:
         * gross salary + employer contributions.
         */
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

        /*
         * If a stored cost exists but is less than gross plus the
         * identified employer contributions, use the consistent formula.
         *
         * This also corrects legacy snapshots that stored gross salary
         * alone while employer contribution columns contain amounts.
         */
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
            'employee_deductions' => $this->money($employeeDeductions),
            'net_salary' => $this->money($netSalary),
            'employer_contributions' => $this->money($employerContributions),
            'total_employer_cost' => $this->money($totalEmployerCost),
        ];
    }

    /**
     * Calculate report totals.
     */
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

            'average_basic_salary' => $count > 0
                ? $this->money($basic / $count)
                : 0,

            'average_gross_salary' => $count > 0
                ? $this->money($gross / $count)
                : 0,

            'average_net_salary' => $count > 0
                ? $this->money($net / $count)
                : 0,

            'average_employer_cost' => $count > 0
                ? $this->money($employerCost / $count)
                : 0,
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
                // Continue to assignment fallback.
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
            $fallbackName = $this->firstString(
                $item,
                ['name'],
                $metadata,
                ['name']
            );

            return $fallbackName !== '' ? $fallbackName : 'Unknown Employee';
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

        if ($assignment?->department_id) {
            return (int) $assignment->department_id;
        }

        if ($employee?->department_id) {
            return (int) $employee->department_id;
        }

        return null;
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

        if ($assignment?->position_id) {
            return (int) $assignment->position_id;
        }

        if ($employee?->position_id) {
            return (int) $employee->position_id;
        }

        return null;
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

        if ($assignment) {
            $value = $this->value($assignment, 'employment_status');

            if ($value !== null && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        if ($employee) {
            foreach (['employment_status', 'status'] as $attribute) {
                $value = $this->value($employee, $attribute);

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

    protected function findComponentAmount(
        array $earnings,
        array $componentNames
    ): float {
        foreach ($earnings as $key => $earning) {
            $name = '';
            $amount = null;

            if (is_array($earning)) {
                $name = (string) (
                    $earning['name']
                    ?? $earning['component_name']
                    ?? $earning['label']
                    ?? $earning['description']
                    ?? $key
                );

                $amount = $earning['amount']
                    ?? $earning['value']
                    ?? $earning['total']
                    ?? $earning['gross']
                    ?? null;
            } elseif (is_numeric($earning)) {
                $name = (string) $key;
                $amount = $earning;
            }

            if ($this->matchesComponentName($name, $componentNames)) {
                return $this->number($amount);
            }
        }

        return 0;
    }

    protected function matchesComponentName(
        string $name,
        array $componentNames
    ): bool {
        $name = Str::lower(trim($name));

        foreach ($componentNames as $componentName) {
            $componentName = Str::lower(trim((string) $componentName));

            if (
                $name === $componentName
                || Str::contains($name, $componentName)
            ) {
                return true;
            }
        }

        return false;
    }

    protected function sumEarnings(array $earnings): float
    {
        $total = 0;

        foreach ($earnings as $earning) {
            if (is_array($earning)) {
                $total += $this->number(
                    $earning['amount']
                    ?? $earning['value']
                    ?? $earning['total']
                    ?? $earning['gross']
                    ?? 0
                );
            } elseif (is_numeric($earning)) {
                $total += (float) $earning;
            }
        }

        return $total;
    }

    /**
     * Sum employee deductions, excluding employer contributions.
     */
    protected function sumDeductions(array $deductions): float
    {
        $total = 0;

        foreach ($deductions as $key => $deduction) {
            if (is_array($deduction)) {
                $type = Str::lower((string) (
                    $deduction['type'] ?? $deduction['category'] ?? ''
                ));

                $name = Str::lower((string) (
                    $deduction['name']
                    ?? $deduction['component_name']
                    ?? $deduction['label']
                    ?? $key
                ));

                $isEmployer = filter_var(
                    $deduction['employer'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                );

                if (
                    $isEmployer
                    || Str::contains($type, 'employer')
                    || Str::contains($name, 'employer')
                ) {
                    continue;
                }

                $total += $this->number(
                    $deduction['amount']
                    ?? $deduction['value']
                    ?? $deduction['total']
                    ?? 0
                );
            } elseif (is_numeric($deduction)) {
                $total += (float) $deduction;
            }
        }

        return $total;
    }

    /**
     * Sum employer contributions from a legacy deduction snapshot.
     */
    protected function sumEmployerContributions(
        array $deductions,
        array $metadata
    ): float {
        $total = 0;

        foreach ($deductions as $key => $deduction) {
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
                ?? $key
            ));

            $isEmployer = filter_var(
                $deduction['employer'] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );

            if (
                $isEmployer
                || Str::contains($type, 'employer')
                || Str::contains($name, 'employer')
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

    protected function getArray(
        PayrollRunItem $item,
        array $keys
    ): array {
        foreach ($keys as $key) {
            $value = $this->value($item, $key);

            if (is_array($value)) {
                return $value;
            }

            if ($value instanceof Collection) {
                return $value->toArray();
            }

            if (is_object($value)) {
                return (array) $value;
            }

            if (is_string($value) && trim($value) !== '') {
                $decoded = json_decode($value, true);

                if (is_array($decoded)) {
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

    /**
     * Return the first positive numeric value from the model or metadata.
     * Zero-valued default database columns must not block a useful fallback.
     */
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

    protected function columnExists(
        string $table,
        string $column
    ): bool {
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
            'average_basic_salary' => 0,
            'average_gross_salary' => 0,
            'average_net_salary' => 0,
            'average_employer_cost' => 0,
        ];
    }
}
