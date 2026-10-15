<?php

namespace App\Services\Reports;

use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EmployerCostReportService
{
    /**
     * Generate the Employer Cost Report from saved payroll calculations.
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
            ->with('employee')
            ->where('payroll_run_id', $run->id);

        $this->applyFilters($query, $filters);

        $rows = $query->get()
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
     * Resolve the latest effective payroll run for the period.
     */
    protected function resolvePayrollRun(
        PayrollPeriod $period
    ): ?PayrollRun {
        $query = PayrollRun::query()
            ->where('payroll_period_id', $period->id)
            ->whereIn('status', [
                'processed',
                'approved',
                'posted',
                'completed',
            ]);

        if (Schema::hasColumn('payroll_runs', 'processed_at')) {
            $query->orderByDesc('processed_at');
        }

        if (Schema::hasColumn('payroll_runs', 'approved_at')) {
            $query->orderByDesc('approved_at');
        }

        return $query->orderByDesc('id')->first();
    }

    /**
     * Apply the selected report filters.
     */
    protected function applyFilters(
        Builder $query,
        array $filters
    ): void {
        if (!empty($filters['employee_id'])) {
            $query->where(
                'employee_id',
                $filters['employee_id']
            );
        }

        if (!empty($filters['department_id'])) {
            $departmentId = $filters['department_id'];

            if (Schema::hasColumn('payroll_run_items', 'department_id')) {
                $query->where('department_id', $departmentId);
            } elseif (
                method_exists(Employee::class, 'department')
            ) {
                $query->whereHas(
                    'employee.department',
                    fn (Builder $q) => $q->whereKey($departmentId)
                );
            } elseif (
                method_exists(Employee::class, 'employeeAssignment')
                && Schema::hasColumn(
                    'employee_assignments',
                    'department_id'
                )
            ) {
                $query->whereHas(
                    'employee.employeeAssignment',
                    fn (Builder $q) => $q->where(
                        'department_id',
                        $departmentId
                    )
                );
            }
        }

        if (!empty($filters['position_id'])) {
            $positionId = $filters['position_id'];

            if (Schema::hasColumn('payroll_run_items', 'position_id')) {
                $query->where('position_id', $positionId);
            } elseif (
                method_exists(Employee::class, 'employeeAssignment')
                && Schema::hasColumn(
                    'employee_assignments',
                    'position_id'
                )
            ) {
                $query->whereHas(
                    'employee.employeeAssignment',
                    fn (Builder $q) => $q->where(
                        'position_id',
                        $positionId
                    )
                );
            }
        }

        if (!empty($filters['employment_status'])) {
            $status = $filters['employment_status'];

            if (Schema::hasColumn(
                'payroll_run_items',
                'employment_status'
            )) {
                $query->where('employment_status', $status);
            } elseif (
                Schema::hasColumn(
                    'employees',
                    'employment_status'
                )
            ) {
                $query->whereHas(
                    'employee',
                    fn (Builder $q) => $q->where(
                        'employment_status',
                        $status
                    )
                );
            }
        }
    }

    /**
     * Format one payroll item using the actual payroll database fields.
     */
    protected function formatRow(PayrollRunItem $item): array
    {
        $employee = $item->employee;

        $employeeName = trim((string) (
            $item->employee_name
            ?: $this->employeeName($employee)
        ));

        $employeeNumber = trim((string) (
            $item->employee_number
            ?: $this->employeeNumber($employee)
        ));

        $basicSalary = $this->money($item->basic_salary);
        $housingAllowance = $this->money($item->housing_allowance);
        $transportAllowance = $this->money($item->transport_allowance);
        $otherAllowances = $this->money($item->other_allowances);

        // The database column is gross_pay, not gross_salary.
        $grossSalary = $this->money($item->gross_pay);

        $employerNssf = $this->money($item->employer_nssf);
        $employerHousingLevy = $this->money(
            $item->employer_housing_levy
        );
        $employerPension = $this->money($item->employer_pension);

        $otherEmployerContributions = $this->money(
            $item->other_employer_contributions
        );

        /*
         * The supplied payroll_run_items schema does not contain dedicated
         * employer_shif or employer_nita columns. Do not substitute employee
         * SHIF deductions or assume an employer NITA amount.
         */
        $metadata = $this->metadata($item);

        $employerShif = $this->money(
            $metadata['employer_shif']
                ?? $metadata['employer_shif_contribution']
                ?? 0
        );

        $employerNita = $this->money(
            $metadata['employer_nita']
                ?? $metadata['employer_nita_contribution']
                ?? 0
        );

        /*
         * Use the saved total when available. Otherwise, calculate it from
         * the separately recorded employer contribution fields.
         */
        $totalEmployerContributions = $this->money(
            $item->total_employer_contributions
        );

        if ($totalEmployerContributions <= 0) {
            $totalEmployerContributions = $this->money(
                $employerNssf
                + $employerHousingLevy
                + $employerPension
                + $otherEmployerContributions
            );
        }

        $netSalary = $this->money($item->net_pay);

        /*
         * Prefer the payroll engine's saved employment cost. If it is zero,
         * fall back to gross pay plus employer contributions.
         */
        $totalEmployerCost = $this->money(
            $item->total_employment_cost
        );

        if ($totalEmployerCost <= 0) {
            $totalEmployerCost = $this->money(
                $grossSalary + $totalEmployerContributions
            );
        }

        return [
            'employee_id' => $item->employee_id,
            'employee_number' => $employeeNumber,
            'employee_name' => $employeeName,

            'department' => $this->departmentName($employee),
            'position' => $this->positionName($employee),

            'basic_salary' => $basicSalary,
            'housing_allowance' => $housingAllowance,
            'transport_allowance' => $transportAllowance,
            'other_allowances' => $otherAllowances,
            'gross_salary' => $grossSalary,

            'employer_nssf' => $employerNssf,
            'employer_shif' => $employerShif,
            'employer_housing_levy' => $employerHousingLevy,
            'employer_nita' => $employerNita,
            'employer_pension' => $employerPension,
            'other_employer_contributions' => $otherEmployerContributions,

            'total_employer_contributions' => $totalEmployerContributions,
            'net_salary' => $netSalary,
            'total_employer_cost' => $totalEmployerCost,
        ];
    }

    /**
     * Calculate summary totals from the exact rows shown in the report.
     */
    protected function calculateTotals(Collection $rows): array
    {
        $employeeCount = $rows->count();

        $fields = [
            'basic_salary',
            'housing_allowance',
            'transport_allowance',
            'other_allowances',
            'gross_salary',
            'employer_nssf',
            'employer_shif',
            'employer_housing_levy',
            'employer_nita',
            'employer_pension',
            'other_employer_contributions',
            'total_employer_contributions',
            'net_salary',
            'total_employer_cost',
        ];

        $totals = [
            'employee_count' => $employeeCount,
        ];

        foreach ($fields as $field) {
            $totals[$field] = $this->money(
                $rows->sum($field)
            );
        }

        $totals['average_basic_salary'] = $employeeCount > 0
            ? $this->money(
                $totals['basic_salary'] / $employeeCount
            )
            : 0;

        $totals['average_gross_salary'] = $employeeCount > 0
            ? $this->money(
                $totals['gross_salary'] / $employeeCount
            )
            : 0;

        $totals['average_employer_contributions'] = $employeeCount > 0
            ? $this->money(
                $totals['total_employer_contributions'] / $employeeCount
            )
            : 0;

        $totals['average_employer_cost'] = $employeeCount > 0
            ? $this->money(
                $totals['total_employer_cost'] / $employeeCount
            )
            : 0;

        $totals['average_net_salary'] = $employeeCount > 0
            ? $this->money(
                $totals['net_salary'] / $employeeCount
            )
            : 0;

        return $totals;
    }

    /**
     * Resolve the employee's name.
     */
    protected function employeeName($employee): string
    {
        if (!$employee) {
            return '';
        }

        foreach (['full_name', 'name'] as $field) {
            if (
                isset($employee->{$field})
                && trim((string) $employee->{$field}) !== ''
            ) {
                return trim((string) $employee->{$field});
            }
        }

        $parts = [];

        foreach (['first_name', 'middle_name', 'last_name'] as $field) {
            if (
                isset($employee->{$field})
                && trim((string) $employee->{$field}) !== ''
            ) {
                $parts[] = trim((string) $employee->{$field});
            }
        }

        return implode(' ', $parts);
    }

    /**
     * Resolve the employee number.
     */
    protected function employeeNumber($employee): string
    {
        if (!$employee) {
            return '';
        }

        foreach ([
            'employee_number',
            'staff_number',
            'staff_no',
            'payroll_number',
            'employee_no',
        ] as $field) {
            if (
                isset($employee->{$field})
                && trim((string) $employee->{$field}) !== ''
            ) {
                return trim((string) $employee->{$field});
            }
        }

        return '';
    }

    /**
     * Resolve the employee's department name.
     */
    protected function departmentName($employee): string
    {
        if (!$employee) {
            return '—';
        }

        try {
            if (method_exists($employee, 'department')) {
                $department = $employee->department;

                if ($department) {
                    foreach ([
                        'name',
                        'title',
                        'department_name',
                    ] as $field) {
                        if (
                            isset($department->{$field})
                            && trim((string) $department->{$field}) !== ''
                        ) {
                            return trim((string) $department->{$field});
                        }
                    }
                }
            }

            if (method_exists($employee, 'employeeAssignment')) {
                $assignment = $employee->employeeAssignment;

                if ($assignment && method_exists($assignment, 'department')) {
                    $department = $assignment->department;

                    if ($department) {
                        foreach ([
                            'name',
                            'title',
                            'department_name',
                        ] as $field) {
                            if (
                                isset($department->{$field})
                                && trim((string) $department->{$field}) !== ''
                            ) {
                                return trim((string) $department->{$field});
                            }
                        }
                    }
                }
            }
        } catch (\Throwable) {
            // Keep the report usable if an optional relation is unavailable.
        }

        return '—';
    }

    /**
     * Resolve the employee's position title.
     */
    protected function positionName($employee): string
    {
        if (!$employee) {
            return '—';
        }

        try {
            if (method_exists($employee, 'position')) {
                $position = $employee->position;

                if ($position) {
                    foreach ([
                        'title',
                        'position_name',
                        'job_title',
                        'name',
                        'code',
                    ] as $field) {
                        if (
                            isset($position->{$field})
                            && trim((string) $position->{$field}) !== ''
                        ) {
                            return trim((string) $position->{$field});
                        }
                    }
                }
            }

            if (method_exists($employee, 'employeeAssignment')) {
                $assignment = $employee->employeeAssignment;

                if ($assignment && method_exists($assignment, 'position')) {
                    $position = $assignment->position;

                    if ($position) {
                        foreach ([
                            'title',
                            'position_name',
                            'job_title',
                            'name',
                            'code',
                        ] as $field) {
                            if (
                                isset($position->{$field})
                                && trim((string) $position->{$field}) !== ''
                            ) {
                                return trim((string) $position->{$field});
                            }
                        }
                    }
                }
            }
        } catch (\Throwable) {
            // Keep the report usable if an optional relation is unavailable.
        }

        return '—';
    }

    /**
     * Decode optional metadata if the model has a metadata attribute.
     */
    protected function metadata(PayrollRunItem $item): array
    {
        foreach (['metadata', 'meta', 'snapshot', 'payroll_snapshot'] as $field) {
            $value = $item->getAttribute($field);

            if (is_array($value)) {
                return $value;
            }

            if (is_string($value) && trim($value) !== '') {
                $decoded = json_decode($value, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }
            }

            if ($value instanceof Collection) {
                return $value->toArray();
            }

            if (is_object($value)) {
                return (array) $value;
            }
        }

        return [];
    }

    /**
     * Convert a value to a two-decimal monetary amount.
     */
    protected function money($value): float
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return 0.0;
        }

        return round((float) $value, 2);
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
     * Empty totals structure.
     */
    protected function emptyTotals(): array
    {
        return [
            'employee_count' => 0,
            'basic_salary' => 0,
            'housing_allowance' => 0,
            'transport_allowance' => 0,
            'other_allowances' => 0,
            'gross_salary' => 0,
            'employer_nssf' => 0,
            'employer_shif' => 0,
            'employer_housing_levy' => 0,
            'employer_nita' => 0,
            'employer_pension' => 0,
            'other_employer_contributions' => 0,
            'total_employer_contributions' => 0,
            'net_salary' => 0,
            'total_employer_cost' => 0,
            'average_basic_salary' => 0,
            'average_gross_salary' => 0,
            'average_employer_contributions' => 0,
            'average_employer_cost' => 0,
            'average_net_salary' => 0,
        ];
    }
}
