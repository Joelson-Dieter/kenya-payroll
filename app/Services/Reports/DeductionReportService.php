<?php

namespace App\Services\Reports;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DeductionReportService
{
    /*
    |--------------------------------------------------------------------------
    | Deduction Report Service
    |--------------------------------------------------------------------------
    |
    | This service generates a management-focused deduction report from the
    | processed payroll snapshots.
    |
    | The authoritative deduction values are the values stored on
    | PayrollRunItem. We do not recalculate statutory deductions here.
    |
    */

    /**
     * Payroll statuses that represent an effective payroll run.
     */
    protected array $effectiveStatuses = [
        'processed',
        'approved',
        'posted',
        'completed',
    ];

    /**
     * Generate the deduction report.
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

        /*
        |--------------------------------------------------------------------------
        | Find the effective payroll run
        |--------------------------------------------------------------------------
        */
        $payrollRun = PayrollRun::query()
            ->where('payroll_period_id', $period->id)
            ->whereIn('status', $this->effectiveStatuses)
            ->orderByDesc('id')
            ->first();

        if (!$payrollRun) {
            return [
                'period' => $period,
                'payroll_run' => null,
                'rows' => collect(),
                'totals' => $this->emptyTotals(),
                'filters' => $filters,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Payroll Run Items
        |--------------------------------------------------------------------------
        */
        $query = PayrollRunItem::query();

        $this->applyRunFilter($query, $payrollRun);

        $this->applyFilters($query, $filters);

        $items = $query->get();

        /*
        |--------------------------------------------------------------------------
        | Format Report Rows
        |--------------------------------------------------------------------------
        */
        $rows = $items
            ->map(function (PayrollRunItem $item) {
                return $this->formatRow($item);
            })
            ->filter(function (array $row) {
                /*
                 * Keep employees who have at least one deduction or
                 * meaningful employee/payroll information.
                 */
                return (
                    $row['total_deductions'] != 0
                    || $row['net_salary'] != 0
                    || !empty($row['employee_number'])
                    || !empty($row['employee_name'])
                );
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Apply Relationship / Snapshot Filters
        |--------------------------------------------------------------------------
        */
        $rows = $this->filterRows($rows, $filters);

        /*
        |--------------------------------------------------------------------------
        | Totals
        |--------------------------------------------------------------------------
        */
        $totals = $this->calculateTotals($rows);

        return [
            'period' => $period,
            'payroll_run' => $payrollRun,
            'rows' => $rows,
            'totals' => $totals,
            'filters' => $filters,
        ];
    }

    /**
     * Restrict PayrollRunItem records to the selected payroll run.
     */
    protected function applyRunFilter(
        Builder $query,
        PayrollRun $payrollRun
    ): void {
        if (Schema::hasColumn('payroll_run_items', 'payroll_run_id')) {
            $query->where(
                'payroll_run_id',
                $payrollRun->id
            );

            return;
        }

        /*
         * Fallback for projects where the run relationship uses
         * another conventional column.
         */
        if (Schema::hasColumn('payroll_run_items', 'run_id')) {
            $query->where(
                'run_id',
                $payrollRun->id
            );
        }
    }

    /**
     * Apply filters that can safely be applied at database level.
     */
    protected function applyFilters(
        Builder $query,
        array $filters
    ): void {
        /*
        |--------------------------------------------------------------------------
        | Employee
        |--------------------------------------------------------------------------
        */
        if (
            !empty($filters['employee_id'])
            && Schema::hasColumn(
                'payroll_run_items',
                'employee_id'
            )
        ) {
            $query->where(
                'employee_id',
                $filters['employee_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Employee Assignment
        |--------------------------------------------------------------------------
        */
        if (
            !empty($filters['employee_assignment_id'])
            && Schema::hasColumn(
                'payroll_run_items',
                'employee_assignment_id'
            )
        ) {
            $query->where(
                'employee_assignment_id',
                $filters['employee_assignment_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Department
        |--------------------------------------------------------------------------
        */
        if (
            !empty($filters['department_id'])
            && Schema::hasColumn(
                'payroll_run_items',
                'department_id'
            )
        ) {
            $query->where(
                'department_id',
                $filters['department_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Position
        |--------------------------------------------------------------------------
        */
        if (
            !empty($filters['position_id'])
            && Schema::hasColumn(
                'payroll_run_items',
                'position_id'
            )
        ) {
            $query->where(
                'position_id',
                $filters['position_id']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Employment Status
        |--------------------------------------------------------------------------
        */
        if (
            !empty($filters['employment_status'])
            && Schema::hasColumn(
                'payroll_run_items',
                'employment_status'
            )
        ) {
            $query->where(
                'employment_status',
                $filters['employment_status']
            );
        }
    }

    /**
     * Apply filters that may require employee/assignment relationships
     * or snapshot data.
     */
    protected function filterRows(
        Collection $rows,
        array $filters
    ): Collection {
        /*
        |--------------------------------------------------------------------------
        | Department
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['department_id'])) {
            $departmentId = (string) $filters['department_id'];

            $rows = $rows->filter(
                function (array $row) use ($departmentId) {
                    return (string) (
                        $row['department_id'] ?? ''
                    ) === $departmentId;
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Position
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['position_id'])) {
            $positionId = (string) $filters['position_id'];

            $rows = $rows->filter(
                function (array $row) use ($positionId) {
                    return (string) (
                        $row['position_id'] ?? ''
                    ) === $positionId;
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Employment Status
        |--------------------------------------------------------------------------
        */
        if (!empty($filters['employment_status'])) {
            $status = Str::lower(
                trim(
                    (string) $filters['employment_status']
                )
            );

            $rows = $rows->filter(
                function (array $row) use ($status) {
                    return Str::lower(
                        trim(
                            (string) (
                                $row['employment_status'] ?? ''
                            )
                        )
                    ) === $status;
                }
            );
        }

        return $rows->values();
    }

    /**
     * Format one PayrollRunItem into a report row.
     */
    protected function formatRow(
        PayrollRunItem $item
    ): array {
        /*
        |--------------------------------------------------------------------------
        | Resolve Employee
        |--------------------------------------------------------------------------
        */
        $employee = $this->resolveEmployee($item);

        /*
        |--------------------------------------------------------------------------
        | Metadata Snapshot
        |--------------------------------------------------------------------------
        |
        | PayrollRunItem currently stores the authoritative earnings and
        | deduction amounts as database columns. Metadata is only used as
        | supplementary/fallback information.
        |
        */
        $metadata = $this->decodeSnapshot(
            $this->safeAttribute(
                $item,
                'metadata'
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Employee Details
        |--------------------------------------------------------------------------
        */
        $employeeNumber = $this->firstString([
            $this->value($item, [
                'employee_number',
                'staff_number',
                'employee_no',
            ]),

            data_get(
                $metadata,
                'employee_number'
            ),

            data_get(
                $metadata,
                'staff_number'
            ),

            data_get(
                $metadata,
                'employee_no'
            ),

            $employee?->employee_number,
            $employee?->staff_number,
            $employee?->employee_no,
        ]);

        $employeeName = $this->resolveEmployeeName(
            $item,
            $employee,
            $metadata
        );

        /*
        |--------------------------------------------------------------------------
        | Department
        |--------------------------------------------------------------------------
        */
        $department = $this->resolveDepartment(
            $item,
            $employee,
            $metadata
        );

        /*
        |--------------------------------------------------------------------------
        | Position
        |--------------------------------------------------------------------------
        */
        $position = $this->resolvePosition(
            $item,
            $employee,
            $metadata
        );

        /*
        |--------------------------------------------------------------------------
        | Employment Status
        |--------------------------------------------------------------------------
        */
        $employmentStatus = $this->firstString([
            $this->value($item, [
                'employment_status',
            ]),

            data_get(
                $metadata,
                'employment_status'
            ),

            data_get(
                $metadata,
                'employee_status'
            ),

            $employee?->employment_status,
            $employee?->status,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Employee Deductions
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | Do not use $item->deductions here.
        |
        | PayrollRunItem::deductions() is an instance helper and not an
        | Eloquent relationship. Accessing $item->deductions causes Laravel
        | to treat it as a relationship and results in:
        |
        | "PayrollRunItem::deductions must return a relationship instance."
        |
        | The authoritative values are stored directly on PayrollRunItem.
        |
        */
        $paye = $this->numericAttribute(
            $item,
            'paye'
        );

        $nssf = $this->numericAttribute(
            $item,
            'nssf'
        );

        $shif = $this->numericAttribute(
            $item,
            'shif'
        );

        $housingLevy = $this->numericAttribute(
            $item,
            'housing_levy'
        );

        $loanDeductions = $this->numericAttribute(
            $item,
            'loan_deductions'
        );

        $advanceDeductions = $this->numericAttribute(
            $item,
            'advance_deductions'
        );

        $pension = $this->numericAttribute(
            $item,
            'pension_deductions'
        );

        $otherStoredDeductions = $this->numericAttribute(
            $item,
            'other_deductions'
        );

        /*
        |--------------------------------------------------------------------------
        | HELB
        |--------------------------------------------------------------------------
        |
        | There is no dedicated HELB column in the current PayrollRunItem
        | schema. Try metadata first, then fall back to common nested values.
        |
        */
        $helb = $this->resolveHelb(
            $metadata
        );

        /*
        |--------------------------------------------------------------------------
        | Total Deductions
        |--------------------------------------------------------------------------
        */
        $storedTotalDeductions = $this->numericAttribute(
            $item,
            'total_deductions'
        );

        /*
         * If the payroll snapshot has a valid stored total, use it as the
         * authoritative total.
         */
        if ($storedTotalDeductions > 0) {
            $totalDeductions = $storedTotalDeductions;
        } else {
            /*
             * Fallback calculation for legacy/incomplete payroll snapshots.
             */
            $totalDeductions = round(
                $paye
                + $nssf
                + $shif
                + $housingLevy
                + $loanDeductions
                + $advanceDeductions
                + $pension
                + $otherStoredDeductions
                + $helb,
                2
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Other Deductions
        |--------------------------------------------------------------------------
        |
        | We distinguish the known categories from the total. This ensures
        | the report does not double-count loans, advances or other stored
        | deductions.
        |
        */
        $knownDeductions = round(
            $paye
            + $nssf
            + $shif
            + $housingLevy
            + $helb
            + $pension
            + $loanDeductions
            + $advanceDeductions,
            2
        );

        /*
         * Prefer the explicitly stored other_deductions value when present.
         */
        $otherDeductions = $otherStoredDeductions;

        /*
         * If the stored total is greater than the known categories and the
         * explicit other-deductions column is empty, calculate the balance.
         */
        if (
            $otherDeductions <= 0
            && $storedTotalDeductions > $knownDeductions
        ) {
            $otherDeductions = round(
                $storedTotalDeductions - $knownDeductions,
                2
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Net Salary
        |--------------------------------------------------------------------------
        */
        $netSalary = $this->numericAttribute(
            $item,
            'net_pay'
        );

        if ($netSalary <= 0) {
            $netSalary = $this->firstNumeric([
                data_get(
                    $metadata,
                    'net_salary'
                ),

                data_get(
                    $metadata,
                    'net_pay'
                ),

                data_get(
                    $metadata,
                    'net'
                ),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Department / Position IDs
        |--------------------------------------------------------------------------
        */
        $departmentId = $this->firstString([
            $this->value($item, [
                'department_id',
            ]),

            data_get(
                $metadata,
                'department_id'
            ),

            data_get(
                $metadata,
                'department.id'
            ),

            $employee?->department_id,
        ]);

        $positionId = $this->firstString([
            $this->value($item, [
                'position_id',
            ]),

            data_get(
                $metadata,
                'position_id'
            ),

            data_get(
                $metadata,
                'position.id'
            ),

            $employee?->position_id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Return Row
        |--------------------------------------------------------------------------
        */
        return [
            'id' => $item->id,

            'employee_id' => $employee?->id
                ?? $this->value(
                    $item,
                    ['employee_id']
                ),

            'employee_number' => $employeeNumber,

            'employee_name' => $employeeName,

            'department_id' => $departmentId,

            'department' => $department,

            'position_id' => $positionId,

            'position' => $position,

            'employment_status' => $employmentStatus,

            'paye' => round($paye, 2),

            'nssf' => round($nssf, 2),

            'shif' => round($shif, 2),

            'housing_levy' => round(
                $housingLevy,
                2
            ),

            'helb' => round(
                $helb,
                2
            ),

            'pension' => round(
                $pension,
                2
            ),

            'loan_deductions' => round(
                $loanDeductions,
                2
            ),

            'advance_deductions' => round(
                $advanceDeductions,
                2
            ),

            'other_deductions' => round(
                $otherDeductions,
                2
            ),

            'total_deductions' => round(
                $totalDeductions,
                2
            ),

            'net_salary' => round(
                $netSalary,
                2
            ),
        ];
    }

    /**
     * Resolve the employee associated with a payroll item.
     */
    protected function resolveEmployee(
        PayrollRunItem $item
    ) {
        if (
            method_exists($item, 'employee')
            && $item->relationLoaded('employee')
        ) {
            return $item->employee;
        }

        if (
            method_exists($item, 'employee')
            && $item->employee()->exists()
        ) {
            return $item->employee()->first();
        }

        if (
            Schema::hasColumn(
                'payroll_run_items',
                'employee_id'
            )
            && $item->employee_id
        ) {
            return $item->employee()->first();
        }

        return null;
    }

    /**
     * Resolve department label.
     */
    protected function resolveDepartment(
        PayrollRunItem $item,
        $employee,
        array $metadata
    ): string {
        /*
        |--------------------------------------------------------------------------
        | Direct relationship
        |--------------------------------------------------------------------------
        */
        if (
            method_exists($item, 'department')
            && $item->relationLoaded('department')
            && $item->department
        ) {
            return $this->modelLabel(
                $item->department,
                'department'
            );
        }

        if (
            method_exists($item, 'department')
            && $item->department()->exists()
        ) {
            return $this->modelLabel(
                $item->department()->first(),
                'department'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Employee relationship
        |--------------------------------------------------------------------------
        */
        if ($employee) {
            if (
                method_exists($employee, 'department')
                && $employee->relationLoaded('department')
                && $employee->department
            ) {
                return $this->modelLabel(
                    $employee->department,
                    'department'
                );
            }

            if (
                method_exists($employee, 'department')
                && $employee->department()->exists()
            ) {
                return $this->modelLabel(
                    $employee->department()->first(),
                    'department'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Snapshot fallback
        |--------------------------------------------------------------------------
        */
        return $this->firstString([
            data_get(
                $metadata,
                'department_name'
            ),

            data_get(
                $metadata,
                'department.name'
            ),

            data_get(
                $metadata,
                'department.title'
            ),

            data_get(
                $metadata,
                'department'
            ),

            $this->value(
                $item,
                ['department_name']
            ),
        ], '—');
    }

    /**
     * Resolve position label.
     */
    protected function resolvePosition(
        PayrollRunItem $item,
        $employee,
        array $metadata
    ): string {
        /*
        |--------------------------------------------------------------------------
        | Direct relationship
        |--------------------------------------------------------------------------
        */
        if (
            method_exists($item, 'position')
            && $item->relationLoaded('position')
            && $item->position
        ) {
            return $this->modelLabel(
                $item->position,
                'position'
            );
        }

        if (
            method_exists($item, 'position')
            && $item->position()->exists()
        ) {
            return $this->modelLabel(
                $item->position()->first(),
                'position'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Employee relationship
        |--------------------------------------------------------------------------
        */
        if ($employee) {
            if (
                method_exists($employee, 'position')
                && $employee->relationLoaded('position')
                && $employee->position
            ) {
                return $this->modelLabel(
                    $employee->position,
                    'position'
                );
            }

            if (
                method_exists($employee, 'position')
                && $employee->position()->exists()
            ) {
                return $this->modelLabel(
                    $employee->position()->first(),
                    'position'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Snapshot fallback
        |--------------------------------------------------------------------------
        */
        return $this->firstString([
            data_get(
                $metadata,
                'position_name'
            ),

            data_get(
                $metadata,
                'position_title'
            ),

            data_get(
                $metadata,
                'position.title'
            ),

            data_get(
                $metadata,
                'position.position_name'
            ),

            data_get(
                $metadata,
                'position.job_title'
            ),

            data_get(
                $metadata,
                'position.code'
            ),

            data_get(
                $metadata,
                'position'
            ),

            $this->value(
                $item,
                [
                    'position_name',
                    'position_title',
                ]
            ),
        ], '—');
    }

    /**
     * Resolve employee name.
     */
    protected function resolveEmployeeName(
        PayrollRunItem $item,
        $employee,
        array $metadata
    ): string {
        $snapshotName = $this->firstString([
            data_get(
                $metadata,
                'employee_name'
            ),

            data_get(
                $metadata,
                'name'
            ),

            data_get(
                $metadata,
                'full_name'
            ),
        ]);

        if ($snapshotName !== '') {
            return $snapshotName;
        }

        /*
        |--------------------------------------------------------------------------
        | Employee Model
        |--------------------------------------------------------------------------
        */
        if ($employee) {
            $fullName = $this->firstString([
                $employee->full_name ?? null,
                $employee->name ?? null,
            ]);

            if ($fullName !== '') {
                return $fullName;
            }

            $parts = array_filter([
                $employee->first_name ?? null,
                $employee->middle_name ?? null,
                $employee->last_name ?? null,
            ]);

            if (!empty($parts)) {
                return implode(
                    ' ',
                    $parts
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Payroll Snapshot
        |--------------------------------------------------------------------------
        */
        $parts = array_filter([
            $this->value(
                $item,
                ['first_name']
            ),

            $this->value(
                $item,
                ['middle_name']
            ),

            $this->value(
                $item,
                ['last_name']
            ),
        ]);

        if (!empty($parts)) {
            return implode(
                ' ',
                $parts
            );
        }

        return '—';
    }

    /**
     * Resolve HELB from available metadata.
     *
     * The current PayrollRunItem schema does not have a dedicated HELB
     * column, so HELB is intentionally treated as optional.
     */
    protected function resolveHelb(
        array $metadata
    ): float {
        $keys = [
            'helb',
            'helb_deduction',
            'helb_repayment',
            'helb_loan',
            'helb_amount',
        ];

        foreach ($keys as $key) {
            $value = data_get(
                $metadata,
                $key
            );

            $numeric = $this->extractNumericValue(
                $value
            );

            if ($numeric !== null) {
                return $numeric;
            }

            if (is_array($value)) {
                $nested = $this->firstNumeric([
                    data_get(
                        $value,
                        'amount'
                    ),

                    data_get(
                        $value,
                        'value'
                    ),

                    data_get(
                        $value,
                        'total'
                    ),

                    data_get(
                        $value,
                        'employee_amount'
                    ),
                ]);

                if ($nested > 0) {
                    return $nested;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Nested deduction metadata
        |--------------------------------------------------------------------------
        */
        foreach ([
            'deductions',
            'items',
            'details',
            'components',
        ] as $containerKey) {
            $collection = data_get(
                $metadata,
                $containerKey
            );

            if (!is_array($collection)) {
                continue;
            }

            foreach (
                $collection as $key => $deduction
            ) {
                $name = '';

                if (is_array($deduction)) {
                    $name = $this->firstString([
                        $deduction['code'] ?? null,
                        $deduction['slug'] ?? null,
                        $deduction['name'] ?? null,
                        $deduction['type'] ?? null,
                        $deduction['component'] ?? null,
                    ]);
                }

                $haystack = Str::lower(
                    (string) $key . ' ' . $name
                );

                if (
                    Str::contains(
                        $haystack,
                        'helb'
                    )
                ) {
                    if (is_array($deduction)) {
                        return $this->firstNumeric([
                            $deduction['amount'] ?? null,
                            $deduction['value'] ?? null,
                            $deduction['total'] ?? null,
                            $deduction['employee_amount'] ?? null,
                        ]);
                    }

                    $numeric = $this->extractNumericValue(
                        $deduction
                    );

                    if ($numeric !== null) {
                        return $numeric;
                    }
                }
            }
        }

        return 0.0;
    }

    /**
     * Safely retrieve a numeric attribute from PayrollRunItem.
     */
    protected function numericAttribute(
        PayrollRunItem $item,
        string $attribute
    ): float {
        if (!Schema::hasColumn(
            'payroll_run_items',
            $attribute
        )) {
            return 0.0;
        }

        return $this->extractNumericValue(
            $item->getAttribute($attribute)
        ) ?? 0.0;
    }

    /**
     * Safely retrieve an attribute without accidentally triggering
     * a relationship method.
     */
    protected function safeAttribute(
        PayrollRunItem $item,
        string $attribute
    ) {
        if (!Schema::hasColumn(
            'payroll_run_items',
            $attribute
        )) {
            return null;
        }

        return $item->getAttribute($attribute);
    }

    /**
     * Calculate report totals.
     */
    protected function calculateTotals(
        Collection $rows
    ): array {
        $employeeCount = $rows
            ->filter(function (array $row) {
                return !empty($row['employee_id'])
                    || !empty($row['employee_number'])
                    || !empty($row['employee_name']);
            })
            ->count();

        $totalDeductions = $rows->sum(
            'total_deductions'
        );

        $netSalary = $rows->sum(
            'net_salary'
        );

        return [
            'employee_count' => $employeeCount,

            'paye' => round(
                $rows->sum('paye'),
                2
            ),

            'nssf' => round(
                $rows->sum('nssf'),
                2
            ),

            'shif' => round(
                $rows->sum('shif'),
                2
            ),

            'housing_levy' => round(
                $rows->sum('housing_levy'),
                2
            ),

            'helb' => round(
                $rows->sum('helb'),
                2
            ),

            'pension' => round(
                $rows->sum('pension'),
                2
            ),

            'loan_deductions' => round(
                $rows->sum('loan_deductions'),
                2
            ),

            'advance_deductions' => round(
                $rows->sum('advance_deductions'),
                2
            ),

            'other_deductions' => round(
                $rows->sum('other_deductions'),
                2
            ),

            'total_deductions' => round(
                $totalDeductions,
                2
            ),

            'net_salary' => round(
                $netSalary,
                2
            ),

            'average_deductions' => $employeeCount > 0
                ? round(
                    $totalDeductions / $employeeCount,
                    2
                )
                : 0.0,

            'average_net_salary' => $employeeCount > 0
                ? round(
                    $netSalary / $employeeCount,
                    2
                )
                : 0.0,
        ];
    }

    /**
     * Decode JSON/array snapshots safely.
     */
    protected function decodeSnapshot(
        $value
    ): array {
        if ($value instanceof Collection) {
            return $value->toArray();
        }

        if (is_array($value)) {
            return $value;
        }

        if (is_object($value)) {
            return (array) $value;
        }

        if (
            is_string($value)
            && trim($value) !== ''
        ) {
            $decoded = json_decode(
                $value,
                true
            );

            return is_array($decoded)
                ? $decoded
                : [];
        }

        return [];
    }

    /**
     * Return the first non-empty string.
     */
    protected function firstString(
        array $values,
        string $default = ''
    ): string {
        foreach ($values as $value) {
            if (
                $value !== null
                && trim((string) $value) !== ''
            ) {
                return trim(
                    (string) $value
                );
            }
        }

        return $default;
    }

    /**
     * Return the first numeric value.
     */
    protected function firstNumeric(
        array $values,
        float $default = 0.0
    ): float {
        foreach ($values as $value) {
            $numeric = $this->extractNumericValue(
                $value
            );

            if ($numeric !== null) {
                return $numeric;
            }
        }

        return $default;
    }

    /**
     * Safely extract a numeric value.
     */
    protected function extractNumericValue(
        $value
    ): ?float {
        if (
            $value === null
            || $value === ''
            || is_array($value)
            || is_object($value)
        ) {
            return null;
        }

        if (is_numeric($value)) {
            return round(
                (float) $value,
                2
            );
        }

        if (is_string($value)) {
            $clean = str_replace(
                [
                    ',',
                    'KSh',
                    'KES',
                    ' ',
                ],
                '',
                $value
            );

            if (is_numeric($clean)) {
                return round(
                    (float) $clean,
                    2
                );
            }
        }

        return null;
    }

    /**
     * Safely retrieve a model value.
     */
    protected function value(
        $model,
        array $attributes
    ) {
        foreach ($attributes as $attribute) {
            if (
                is_object($model)
                && isset($model->{$attribute})
            ) {
                return $model->{$attribute};
            }
        }

        return null;
    }

    /**
     * Generate a readable model label.
     */
    protected function modelLabel(
        $model,
        string $type = ''
    ): string {
        if (!$model) {
            return '—';
        }

        $values = [
            $model->name ?? null,
            $model->title ?? null,
            $model->department_name ?? null,
            $model->position_name ?? null,
            $model->job_title ?? null,
            $model->code ?? null,
        ];

        $label = $this->firstString(
            $values
        );

        return $label !== ''
            ? $label
            : '—';
    }

    /**
     * Empty report structure.
     */
    protected function emptyReport(): array
    {
        return [
            'period' => null,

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

            'paye' => 0.0,

            'nssf' => 0.0,

            'shif' => 0.0,

            'housing_levy' => 0.0,

            'helb' => 0.0,

            'pension' => 0.0,

            'loan_deductions' => 0.0,

            'advance_deductions' => 0.0,

            'other_deductions' => 0.0,

            'total_deductions' => 0.0,

            'net_salary' => 0.0,

            'average_deductions' => 0.0,

            'average_net_salary' => 0.0,
        ];
    }
}