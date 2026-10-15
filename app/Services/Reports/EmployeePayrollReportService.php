<?php

namespace App\Services\Reports;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EmployeePayrollReportService
{
    /**
     * Generate the Employee Payroll Report using saved payroll figures.
     */
    public function generate(array $filters = []): array
    {
        $periodId = $filters['payroll_period_id'] ?? null;

        if (!$periodId) {
            return $this->emptyReport();
        }

        $period = PayrollPeriod::query()->find($periodId);

        if (!$period) {
            return $this->emptyReport();
        }

        $run = $this->resolvePayrollRun($period);

        if (!$run) {
            return $this->emptyReport($period);
        }

        $query = PayrollRunItem::query()
            ->where('payroll_run_id', $run->id);

        $this->applyFilters($query, $filters);

        $items = $query->get();

        $rows = $items
            ->map(fn (PayrollRunItem $item) => $this->formatRow($item))
            ->filter(fn (array $row) => $row['employee_name'] !== '')
            ->values();

        return [
            'period' => $period,
            'payroll_run' => $run,
            'rows' => $rows,
            'totals' => $this->calculateTotals($rows),
            'filters' => $filters,
        ];
    }

    /**
     * Resolve the latest completed payroll run for the selected period.
     */
    protected function resolvePayrollRun(
        PayrollPeriod $period
    ): ?PayrollRun {
        $statuses = [
            'processed',
            'reviewed',
            'approved',
            'posted',
            'completed',
        ];

        $query = PayrollRun::query()
            ->where('payroll_period_id', $period->id)
            ->whereIn('status', $statuses);

        if (Schema::hasColumn('payroll_runs', 'processed_at')) {
            $query->orderByDesc('processed_at');
        }

        if (Schema::hasColumn('payroll_runs', 'approved_at')) {
            $query->orderByDesc('approved_at');
        }

        return $query->orderByDesc('id')->first();
    }

    /**
     * Apply employee, department, position and employment status filters.
     */
    protected function applyFilters(
        Builder $query,
        array $filters
    ): void {
        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['department_id'])) {
            $departmentId = $filters['department_id'];

            if (Schema::hasColumn('payroll_run_items', 'department_id')) {
                $query->where('department_id', $departmentId);
            } elseif (
                Schema::hasTable('employee_assignments')
                && Schema::hasColumn('employee_assignments', 'department_id')
                && method_exists(\App\Models\Employee::class, 'employeeAssignment')
            ) {
                $query->whereHas('employee.employeeAssignment', function (
                    Builder $assignmentQuery
                ) use ($departmentId) {
                    $assignmentQuery->where(
                        'department_id',
                        $departmentId
                    );
                });
            } elseif (
                method_exists(\App\Models\Employee::class, 'department')
            ) {
                $query->whereHas('employee.department', function (
                    Builder $departmentQuery
                ) use ($departmentId) {
                    $departmentQuery->whereKey($departmentId);
                });
            }
        }

        if (!empty($filters['position_id'])) {
            $positionId = $filters['position_id'];

            if (Schema::hasColumn('payroll_run_items', 'position_id')) {
                $query->where('position_id', $positionId);
            } elseif (
                Schema::hasTable('employee_assignments')
                && Schema::hasColumn('employee_assignments', 'position_id')
                && method_exists(\App\Models\Employee::class, 'employeeAssignment')
            ) {
                $query->whereHas('employee.employeeAssignment', function (
                    Builder $assignmentQuery
                ) use ($positionId) {
                    $assignmentQuery->where('position_id', $positionId);
                });
            }
        }

        if (!empty($filters['employment_status'])) {
            $status = $filters['employment_status'];

            if (
                Schema::hasColumn(
                    'payroll_run_items',
                    'employment_status'
                )
            ) {
                $query->where('employment_status', $status);
            } elseif (
                Schema::hasColumn('employees', 'employment_status')
            ) {
                $query->whereHas('employee', function (
                    Builder $employeeQuery
                ) use ($status) {
                    $employeeQuery->where('employment_status', $status);
                });
            }
        }
    }

    /**
     * Format one employee's saved payroll item.
     */
    protected function formatRow(PayrollRunItem $item): array
    {
        $employee = null;

        try {
            $employee = $item->employee;
        } catch (\Throwable) {
            // Use payroll item snapshots when the relationship is unavailable.
        }

        $snapshot = $this->toArray(
            $this->firstValue($item, [
                'metadata',
                'meta',
                'snapshot',
                'payroll_snapshot',
            ])
        );

        $earnings = $this->toArray(
            $this->firstValue($item, [
                'earnings',
                'earnings_snapshot',
                'earning_items',
                'earnings_json',
            ])
        );

        $deductions = $this->toArray(
            $this->firstValue($item, [
                'deductions',
                'deductions_snapshot',
                'deduction_items',
                'deductions_json',
            ])
        );

        $basic = $this->number($item, [
            'basic_salary',
            'basic_pay',
        ], $snapshot);

        $gross = $this->number($item, [
            'gross_pay',
            'gross_salary',
            'total_earnings',
        ], $snapshot);

        if ($gross <= 0 && $earnings) {
            $gross = $this->sumComponents($earnings);
        }

        $paye = $this->number($item, ['paye'], $snapshot);
        $nssf = $this->number($item, ['nssf'], $snapshot);
        $shif = $this->number($item, ['shif'], $snapshot);
        $housingLevy = $this->number($item, ['housing_levy'], $snapshot);

        $pension = $this->number($item, [
            'pension_deductions',
            'pension',
        ], $snapshot);

        $loans = $this->number($item, [
            'loan_deductions',
            'loans',
        ], $snapshot);

        $advances = $this->number($item, [
            'advance_deductions',
            'advances',
        ], $snapshot);

        $otherDeductions = $this->number($item, [
            'other_deductions',
        ], $snapshot);

        $totalDeductions = $this->number($item, [
            'total_deductions',
        ], $snapshot);

        if ($totalDeductions <= 0) {
            $totalDeductions =
                $paye
                + $nssf
                + $shif
                + $housingLevy
                + $pension
                + $loans
                + $advances
                + $otherDeductions;

            if ($totalDeductions <= 0 && $deductions) {
                $totalDeductions = $this->sumComponents($deductions);
            }
        }

        $net = $this->number($item, [
            'net_pay',
            'net_salary',
        ], $snapshot);

        if ($net <= 0 && $gross > 0) {
            $net = max(0, $gross - $totalDeductions);
        }

        $allowances = max(0, $gross - $basic);

        $employeeName = $this->employeeName($employee, $item, $snapshot);
        $employeeNumber = $this->employeeNumber(
            $employee,
            $item,
            $snapshot
        );

        return [
            'employee_id' => $item->employee_id ?? $employee?->id,
            'employee_number' => $employeeNumber,
            'employee_name' => $employeeName,
            'department' => $this->employeeText(
                $employee,
                $item,
                $snapshot,
                ['department_name', 'department']
            ),
            'position' => $this->employeeText(
                $employee,
                $item,
                $snapshot,
                ['position_name', 'job_title', 'position']
            ),
            'employment_status' => $this->employeeText(
                $employee,
                $item,
                $snapshot,
                ['employment_status', 'employee_status']
            ),
            'basic_salary' => $basic,
            'allowances' => $allowances,
            'gross_pay' => $gross,
            'paye' => $paye,
            'nssf' => $nssf,
            'shif' => $shif,
            'housing_levy' => $housingLevy,
            'pension_deductions' => $pension,
            'loan_deductions' => $loans,
            'advance_deductions' => $advances,
            'other_deductions' => $otherDeductions,
            'total_deductions' => $totalDeductions,
            'net_pay' => $net,
            'is_payable' => $item->is_payable ?? true,
            'status' => $item->status ?? '',
        ];
    }

    /**
     * Resolve the employee's display name.
     */
    protected function employeeName(
        $employee,
        PayrollRunItem $item,
        array $snapshot
    ): string {
        if ($employee) {
            foreach (['full_name', 'name'] as $field) {
                if (trim((string) ($employee->{$field} ?? '')) !== '') {
                    return trim((string) $employee->{$field});
                }
            }

            $parts = [];

            foreach (['first_name', 'middle_name', 'last_name'] as $field) {
                if (trim((string) ($employee->{$field} ?? '')) !== '') {
                    $parts[] = trim((string) $employee->{$field});
                }
            }

            if ($parts) {
                return implode(' ', $parts);
            }
        }

        return $this->textValue($item, [
            'employee_name',
            'name',
            'full_name',
        ], $snapshot);
    }

    /**
     * Resolve the employee number.
     */
    protected function employeeNumber(
        $employee,
        PayrollRunItem $item,
        array $snapshot
    ): string {
        foreach ([
            'employee_number',
            'staff_number',
            'staff_no',
            'payroll_number',
        ] as $field) {
            $value = $employee?->{$field}
                ?? $item->{$field}
                ?? $snapshot[$field]
                ?? null;

            if ($value !== null && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return '—';
    }

    /**
     * Resolve department, position or employment status text.
     */
    protected function employeeText(
        $employee,
        PayrollRunItem $item,
        array $snapshot,
        array $fields
    ): string {
        foreach ([$employee, $item] as $source) {
            if (!$source) {
                continue;
            }

            foreach ($fields as $field) {
                $value = $source->{$field} ?? null;

                if (is_string($value) && trim($value) !== '') {
                    return trim($value);
                }
            }
        }

        foreach ($fields as $field) {
            $value = $snapshot[$field] ?? null;

            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return '—';
    }

    /**
     * Return the first numeric value from a model or snapshot.
     */
    protected function number(
        $model,
        array $fields,
        array $snapshot = []
    ): float {
        foreach ($fields as $field) {
            $value = $model->{$field} ?? null;

            if ($value !== null && $value !== '' && is_numeric($value)) {
                return round((float) $value, 2);
            }
        }

        foreach ($fields as $field) {
            $value = $snapshot[$field] ?? null;

            if ($value !== null && $value !== '' && is_numeric($value)) {
                return round((float) $value, 2);
            }
        }

        return 0.0;
    }

    /**
     * Return the first non-empty model attribute.
     */
    protected function firstValue($model, array $fields)
    {
        foreach ($fields as $field) {
            $value = $model->{$field} ?? null;

            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * Return the first available string value.
     */
    protected function textValue(
        $model,
        array $fields,
        array $snapshot = []
    ): string {
        foreach ($fields as $field) {
            $value = $model->{$field} ?? null;

            if ($value !== null && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        foreach ($fields as $field) {
            $value = $snapshot[$field] ?? null;

            if (
                is_scalar($value)
                && trim((string) $value) !== ''
            ) {
                return trim((string) $value);
            }
        }

        return '';
    }

    /**
     * Convert JSON, objects or collections into arrays.
     */
    protected function toArray($value): array
    {
        if ($value instanceof Collection) {
            return $value->toArray();
        }

        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        if (is_object($value)) {
            return json_decode(json_encode($value), true) ?: [];
        }

        return [];
    }

    /**
     * Sum amounts from a component snapshot.
     */
    protected function sumComponents(array $components): float
    {
        $total = 0.0;

        foreach ($components as $component) {
            if (is_numeric($component)) {
                $total += (float) $component;
                continue;
            }

            if (is_array($component)) {
                foreach (['amount', 'value', 'total', 'amount_value'] as $key) {
                    if (
                        isset($component[$key])
                        && is_numeric($component[$key])
                    ) {
                        $total += (float) $component[$key];
                        break;
                    }
                }
            } elseif (is_object($component)) {
                foreach (['amount', 'value', 'total'] as $key) {
                    if (
                        isset($component->{$key})
                        && is_numeric($component->{$key})
                    ) {
                        $total += (float) $component->{$key};
                        break;
                    }
                }
            }
        }

        return round($total, 2);
    }

    /**
     * Calculate report totals and averages.
     */
    protected function calculateTotals(Collection $rows): array
    {
        $keys = [
            'basic_salary',
            'allowances',
            'gross_pay',
            'paye',
            'nssf',
            'shif',
            'housing_levy',
            'pension_deductions',
            'loan_deductions',
            'advance_deductions',
            'other_deductions',
            'total_deductions',
            'net_pay',
        ];

        $totals = [
            'employee_count' => $rows->count(),
        ];

        foreach ($keys as $key) {
            $totals[$key] = round((float) $rows->sum($key), 2);
        }

        $count = $totals['employee_count'];

        $totals['average_gross_pay'] = $count > 0
            ? round($totals['gross_pay'] / $count, 2)
            : 0;

        $totals['average_net_pay'] = $count > 0
            ? round($totals['net_pay'] / $count, 2)
            : 0;

        return $totals;
    }

    /**
     * Empty report structure.
     */
    protected function emptyReport(
        ?PayrollPeriod $period = null
    ): array {
        return [
            'period' => $period,
            'payroll_run' => null,
            'rows' => collect(),
            'totals' => $this->emptyTotals(),
            'filters' => [],
        ];
    }

    /**
     * Empty report totals.
     */
    protected function emptyTotals(): array
    {
        return [
            'employee_count' => 0,
            'basic_salary' => 0,
            'allowances' => 0,
            'gross_pay' => 0,
            'paye' => 0,
            'nssf' => 0,
            'shif' => 0,
            'housing_levy' => 0,
            'pension_deductions' => 0,
            'loan_deductions' => 0,
            'advance_deductions' => 0,
            'other_deductions' => 0,
            'total_deductions' => 0,
            'net_pay' => 0,
            'average_gross_pay' => 0,
            'average_net_pay' => 0,
        ];
    }
}