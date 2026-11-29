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
    protected array $effectiveStatuses = [
        'processed',
        'approved',
        'posted',
        'completed',
    ];

    /**
     * Generate the deduction report from processed payroll snapshots.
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
                'deduction_columns' => [],
                'filters' => $filters,
            ];
        }

        $query = PayrollRunItem::query();

        $this->applyRunFilter($query, $payrollRun);
        $this->applyFilters($query, $filters);

        $items = $query->get();

        $rows = $items
            ->map(fn (PayrollRunItem $item) => $this->formatRow($item))
            ->filter(function (array $row) {
                return $row['total_deductions'] != 0
                    || $row['overtime'] != 0
                    || $row['net_salary'] != 0
                    || !empty($row['employee_number'])
                    || !empty($row['employee_name']);
            })
            ->values();

        $rows = $this->filterRows($rows, $filters);

        $deductionColumns = $this->buildDeductionColumns($rows);

        return [
            'period' => $period,
            'payroll_run' => $payrollRun,
            'rows' => $rows,
            'totals' => $this->calculateTotals($rows),
            'deduction_columns' => $deductionColumns,
            'filters' => $filters,
        ];
    }

    /**
     * Restrict items to the selected payroll run.
     */
    protected function applyRunFilter(
        Builder $query,
        PayrollRun $payrollRun
    ): void {
        if (Schema::hasColumn('payroll_run_items', 'payroll_run_id')) {
            $query->where('payroll_run_id', $payrollRun->id);

            return;
        }

        if (Schema::hasColumn('payroll_run_items', 'run_id')) {
            $query->where('run_id', $payrollRun->id);
        }
    }

    /**
     * Apply database-level filters.
     */
    protected function applyFilters(
        Builder $query,
        array $filters
    ): void {
        $filterColumns = [
            'employee_id',
            'employee_assignment_id',
            'department_id',
            'position_id',
            'employment_status',
        ];

        foreach ($filterColumns as $column) {
            if (
                !empty($filters[$column])
                && Schema::hasColumn('payroll_run_items', $column)
            ) {
                $query->where($column, $filters[$column]);
            }
        }
    }

    /**
     * Apply filters requiring resolved employee or snapshot information.
     */
    protected function filterRows(
        Collection $rows,
        array $filters
    ): Collection {
        foreach (['department_id', 'position_id'] as $filter) {
            if (empty($filters[$filter])) {
                continue;
            }

            $value = (string) $filters[$filter];

            $rows = $rows->filter(
                fn (array $row) =>
                    (string) ($row[$filter] ?? '') === $value
            );
        }

        if (!empty($filters['employment_status'])) {
            $status = Str::lower(trim(
                (string) $filters['employment_status']
            ));

            $rows = $rows->filter(
                fn (array $row) =>
                    Str::lower(trim(
                        (string) ($row['employment_status'] ?? '')
                    )) === $status
            );
        }

        return $rows->values();
    }

    /**
     * Format one processed payroll item.
     */
    protected function formatRow(PayrollRunItem $item): array
    {
        $employee = $this->resolveEmployee($item);

        $metadata = $this->decodeSnapshot(
            $this->safeAttribute($item, 'metadata')
        );

        $deductionsSnapshot = $this->decodeSnapshot(
            $this->safeAttribute($item, 'deductions_snapshot')
        );

        $earningsSnapshot = $this->decodeSnapshot(
            $this->safeAttribute($item, 'earnings_snapshot')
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
            data_get($metadata, 'employee_number'),
            data_get($metadata, 'staff_number'),
            data_get($metadata, 'employee_no'),
            $employee?->employee_number,
            $employee?->staff_number,
            $employee?->employee_no,
        ]);

        $employeeName = $this->resolveEmployeeName(
            $item,
            $employee,
            $metadata
        );

        $department = $this->resolveDepartment(
            $item,
            $employee,
            $metadata
        );

        $position = $this->resolvePosition(
            $item,
            $employee,
            $metadata
        );

        $employmentStatus = $this->firstString([
            $this->value($item, ['employment_status']),
            data_get($metadata, 'employment_status'),
            data_get($metadata, 'employee_status'),
            $employee?->employment_status,
            $employee?->status,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Statutory Deductions
        |--------------------------------------------------------------------------
        */

        $paye = $this->numericAttribute($item, 'paye');
        $nssf = $this->numericAttribute($item, 'nssf');
        $shif = $this->numericAttribute($item, 'shif');

        $housingLevy = $this->numericAttribute(
            $item,
            'housing_levy'
        );

        $pension = $this->numericAttribute(
            $item,
            'pension_deductions'
        );

        $helb = $this->resolveSnapshotAmount(
            $item,
            [
                'helb',
                'helb_deduction',
                'helb_repayment',
                'helb_amount',
            ],
            $deductionsSnapshot,
            $metadata,
            [
                'helb',
                'helb_deduction',
                'helb_repayment',
                'helb_loan',
                'helb_amount',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Named Configured Deductions
        |--------------------------------------------------------------------------
        |
        | Each configured deduction is extracted separately.
        | For example:
        |
        | SACCO           => SACCO Contribution
        | SACCO_LOAN      => SACCO Loan Repayment
        | WELFARE         => Welfare
        | STAFF_LOAN      => Staff Loan Repayment
        |
        | These are not combined into one SACCO or Other amount.
        |
        */

        $deductionLines = $this->extractNamedDeductions(
            $deductionsSnapshot
        );

        $deductionAmounts = [];

        foreach ($deductionLines as $line) {
            $key = $line['key'];

            $deductionAmounts[$key] = round(
                ($deductionAmounts[$key] ?? 0) + $line['amount'],
                2
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Legacy Deduction Fields
        |--------------------------------------------------------------------------
        |
        | Retained for compatibility with existing payroll records.
        | They are not used to rename or merge snapshot deductions.
        |
        */

        $loanDeductions = $this->numericAttribute(
            $item,
            'loan_deductions'
        );

        $advanceDeductions = $this->numericAttribute(
            $item,
            'advance_deductions'
        );

        $otherStoredDeductions = $this->numericAttribute(
            $item,
            'other_deductions'
        );

        /*
        |--------------------------------------------------------------------------
        | SACCO Compatibility Value
        |--------------------------------------------------------------------------
        |
        | This compatibility field represents SACCO Contribution only.
        | SACCO Loan Repayment remains a separate named deduction.
        |
        */

        $sacco = 0.0;

        foreach ($deductionLines as $line) {
            $normalized = $this->normalizeIdentity(
                $line['code'] . ' ' . $line['label']
            );

            if (
                str_contains($normalized, 'sacco')
                && !str_contains($normalized, 'loan')
                && !str_contains($normalized, 'repayment')
            ) {
                $sacco += $line['amount'];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Total Deductions
        |--------------------------------------------------------------------------
        |
        | The posted payroll total remains authoritative.
        | We do not reconstruct a posted total from report categories.
        |
        */

        $storedTotalDeductions = $this->numericAttribute(
            $item,
            'total_deductions'
        );

        if ($storedTotalDeductions > 0) {
            $totalDeductions = $storedTotalDeductions;
        } else {
            $totalDeductions = round(
                $paye
                + $nssf
                + $shif
                + $housingLevy
                + $helb
                + $pension
                + array_sum($deductionAmounts)
                + $loanDeductions
                + $advanceDeductions
                + $otherStoredDeductions,
                2
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Net Salary
        |--------------------------------------------------------------------------
        */

        $netSalary = $this->numericAttribute($item, 'net_pay');

        if ($netSalary <= 0) {
            $netSalary = $this->firstNumeric([
                data_get($metadata, 'net_salary'),
                data_get($metadata, 'net_pay'),
                data_get($metadata, 'net'),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Overtime
        |--------------------------------------------------------------------------
        */

        $overtime = $this->resolveSnapshotAmount(
            $item,
            [
                'overtime',
                'overtime_amount',
                'overtime_pay',
                'overtime_earnings',
                'overtime_total',
            ],
            $earningsSnapshot,
            $metadata,
            [
                'overtime',
                'overtime_amount',
                'overtime_pay',
                'overtime_earnings',
                'overtime_total',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Department / Position IDs
        |--------------------------------------------------------------------------
        */

        $departmentId = $this->firstString([
            $this->value($item, ['department_id']),
            data_get($metadata, 'department_id'),
            data_get($metadata, 'department.id'),
            $employee?->department_id,
        ]);

        $positionId = $this->firstString([
            $this->value($item, ['position_id']),
            data_get($metadata, 'position_id'),
            data_get($metadata, 'position.id'),
            $employee?->position_id,
        ]);

        return [
            'id' => $item->id,

            'employee_id' => $employee?->id
                ?? $this->value($item, ['employee_id']),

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
            'housing_levy' => round($housingLevy, 2),
            'helb' => round($helb, 2),
            'pension' => round($pension, 2),

            'sacco' => round($sacco, 2),

            'loan_deductions' => round($loanDeductions, 2),
            'advance_deductions' => round($advanceDeductions, 2),

            // Kept as the original stored value. No SACCO subtraction.
            'other_deductions' => round($otherStoredDeductions, 2),

            // Dynamic configured deduction data.
            'deduction_lines' => $deductionLines,
            'deduction_amounts' => $deductionAmounts,

            'total_deductions' => round($totalDeductions, 2),
            'net_salary' => round($netSalary, 2),
            'overtime' => round($overtime, 2),
        ];
    }

    /**
     * Extract configured deductions from a deductions snapshot.
     */
    protected function extractNamedDeductions(array $snapshot): array
    {
        $collected = [];

        $this->walkDeductionSnapshot(
            $snapshot,
            $collected
        );

        $result = [];

        foreach ($collected as $key => $line) {
            if ($line['amount'] <= 0) {
                continue;
            }

            $result[] = [
                'key' => $key,
                'code' => $line['code'],
                'label' => $line['label'],
                'amount' => round($line['amount'], 2),
            ];
        }

        return $result;
    }

    /**
     * Recursively inspect the snapshot for individual deduction entries.
     */
    protected function walkDeductionSnapshot(
        array $data,
        array &$collected,
        string $parentKey = ''
    ): void {
        foreach ($data as $key => $entry) {
            $keyText = is_string($key) ? $key : '';

            if (!is_array($entry)) {
                /*
                 * Support direct keyed amounts, for example:
                 * ['WELFARE' => 200]
                 */
                if ($keyText !== '') {
                    $amount = $this->extractNumericValue($entry);

                    if (
                        $amount !== null
                        && $amount > 0
                        && !$this->isStatutoryDeduction($keyText)
                    ) {
                        $this->addNamedDeduction(
                            $collected,
                            $keyText,
                            $keyText,
                            $amount
                        );
                    }
                }

                continue;
            }

            $identity = $this->resolveSnapshotIdentity(
                $entry,
                $keyText,
                $parentKey
            );

            $amount = $this->extractSnapshotEntryAmount($entry);

            $type = Str::lower(trim((string) (
                $entry['type']
                ?? $entry['component_type']
                ?? $entry['kind']
                ?? ''
            )));

            $isEarning = in_array($type, [
                'earning',
                'earnings',
                'allowance',
                'income',
                'benefit',
            ], true);

            $isDeduction = in_array($type, [
                'deduction',
                'deductions',
                'statutory_deduction',
            ], true);

            if (
                $amount !== null
                && $amount > 0
                && !$isEarning
                && $identity['label'] !== ''
                && !$this->isStatutoryDeduction(
                    $identity['code'] . ' ' . $identity['label']
                )
            ) {
                /*
                 * A snapshot explicitly marked as an earning must
                 * never appear in the deduction report.
                 */
                if ($isDeduction || $type === '') {
                    $this->addNamedDeduction(
                        $collected,
                        $identity['code'],
                        $identity['label'],
                        $amount
                    );

                    // Do not recurse into an already captured entry.
                    continue;
                }
            }

            $this->walkDeductionSnapshot(
                $entry,
                $collected,
                $keyText !== '' ? $keyText : $parentKey
            );
        }
    }

    /**
     * Resolve the code and display label of a snapshot entry.
     */
    protected function resolveSnapshotIdentity(
        array $entry,
        string $key = '',
        string $parentKey = ''
    ): array {
        $code = $this->firstString([
            $entry['code'] ?? null,
            $entry['component_code'] ?? null,
            $entry['deduction_code'] ?? null,
            $entry['salary_component_code'] ?? null,
            $entry['slug'] ?? null,
            $key,
        ]);

        $label = $this->firstString([
            $entry['label'] ?? null,
            $entry['component_name'] ?? null,
            $entry['deduction_name'] ?? null,
            $entry['salary_component_name'] ?? null,
            $entry['name'] ?? null,
            $entry['description'] ?? null,
            $entry['title'] ?? null,
            $key,
            $parentKey,
        ]);

        return [
            'code' => $code !== '' ? $code : $label,
            'label' => $label,
        ];
    }

    /**
     * Add an amount to a named deduction bucket.
     */
    protected function addNamedDeduction(
        array &$collected,
        string $code,
        string $label,
        float $amount
    ): void {
        $code = trim($code);
        $label = trim($label);

        if ($label === '') {
            $label = $code;
        }

        if ($code === '') {
            $code = $label;
        }

        if ($label === '') {
            return;
        }

        $key = Str::slug($code);

        if ($key === '') {
            $key = Str::slug($label);
        }

        if ($key === '') {
            return;
        }

        if (!isset($collected[$key])) {
            $collected[$key] = [
                'code' => $code,
                'label' => $label,
                'amount' => 0.0,
            ];
        }

        $collected[$key]['amount'] += $amount;
    }

    /**
     * Identify statutory deductions so they are not duplicated
     * in the dynamic configured deduction columns.
     */
    protected function isStatutoryDeduction(string $identity): bool
    {
        $normalized = $this->normalizeIdentity($identity);

        $statutoryAliases = [
            'paye',
            'payasyouearn',
            'nssf',
            'shif',
            'sha',
            'nhif',
            'housinglevy',
            'affordablehousinglevy',
            'helb',
            'helbrepayment',
            'pension',
            'pensiondeduction',
            'employee pension',
        ];

        foreach ($statutoryAliases as $alias) {
            $alias = $this->normalizeIdentity($alias);

            if ($normalized === $alias) {
                return true;
            }
        }

        return false;
    }

    /**
     * Normalize a code or label for comparison.
     */
    protected function normalizeIdentity(string $value): string
    {
        return preg_replace(
            '/[^a-z0-9]/',
            '',
            Str::lower($value)
        ) ?? '';
    }

    /**
     * Build dynamic deduction columns for the report.
     */
    protected function buildDeductionColumns(Collection $rows): array
    {
        $columns = [];

        foreach ($rows as $row) {
            foreach (($row['deduction_lines'] ?? []) as $line) {
                $key = $line['key'];

                if (!isset($columns[$key])) {
                    $columns[$key] = [
                        'key' => $key,
                        'code' => $line['code'],
                        'label' => $line['label'],
                        'total' => 0.0,
                    ];
                }

                $columns[$key]['total'] += (float) $line['amount'];
            }
        }

        foreach ($columns as &$column) {
            $column['total'] = round($column['total'], 2);
        }

        unset($column);

        return array_values($columns);
    }

    /**
     * Resolve a deduction or earnings amount from known locations.
     */
    protected function resolveSnapshotAmount(
        PayrollRunItem $item,
        array $columnCandidates,
        array $primarySnapshot,
        array $metadata,
        array $snapshotCandidates
    ): float {
        $explicitZero = null;

        foreach ($columnCandidates as $column) {
            if (!Schema::hasColumn('payroll_run_items', $column)) {
                continue;
            }

            $value = $this->extractNumericValue(
                $item->getAttribute($column)
            );

            if ($value === null) {
                continue;
            }

            if ($value > 0) {
                return $value;
            }

            if ($value == 0) {
                $explicitZero = 0.0;
            }
        }

        $value = $this->findSnapshotAmount(
            $primarySnapshot,
            $snapshotCandidates
        );

        if ($value !== null && $value > 0) {
            return $value;
        }

        if ($value !== null && $value == 0) {
            $explicitZero = 0.0;
        }

        $value = $this->findSnapshotAmount(
            $metadata,
            $snapshotCandidates
        );

        if ($value !== null && $value > 0) {
            return $value;
        }

        if ($value !== null && $value == 0) {
            $explicitZero = 0.0;
        }

        return $explicitZero ?? 0.0;
    }

    /**
     * Find a snapshot amount using supported aliases.
     */
    protected function findSnapshotAmount(
        array $snapshot,
        array $candidates
    ): ?float {
        foreach ($candidates as $candidate) {
            $value = data_get($snapshot, $candidate);

            $numeric = $this->extractSnapshotEntryAmount($value);

            if ($numeric !== null && $numeric > 0) {
                return $numeric;
            }
        }

        return $this->searchSnapshotRecursively(
            $snapshot,
            $candidates
        );
    }

    /**
     * Recursively search a snapshot for a matching amount.
     */
    protected function searchSnapshotRecursively(
        array $data,
        array $candidates,
        string $parentKey = ''
    ): ?float {
        foreach ($data as $key => $entry) {
            $keyText = is_string($key) ? $key : '';

            $identityValues = [
                $keyText,
                $parentKey,
            ];

            if (is_array($entry)) {
                foreach ([
                    'code',
                    'slug',
                    'name',
                    'component',
                    'component_code',
                    'component_name',
                    'salary_component_code',
                    'salary_component_name',
                    'deduction_code',
                    'deduction_name',
                    'label',
                    'key',
                ] as $field) {
                    if (
                        isset($entry[$field])
                        && is_scalar($entry[$field])
                    ) {
                        $identityValues[] = (string) $entry[$field];
                    }
                }
            }

            $identity = $this->normalizeIdentity(
                implode(' ', $identityValues)
            );

            foreach ($candidates as $candidate) {
                $normalizedCandidate = $this->normalizeIdentity(
                    $candidate
                );

                if (
                    $normalizedCandidate !== ''
                    && (
                        $identity === $normalizedCandidate
                        || str_contains(
                            $identity,
                            $normalizedCandidate
                        )
                    )
                ) {
                    $amount = $this->extractSnapshotEntryAmount(
                        $entry
                    );

                    if ($amount !== null && $amount > 0) {
                        return $amount;
                    }
                }
            }

            if (is_array($entry)) {
                $nested = $this->searchSnapshotRecursively(
                    $entry,
                    $candidates,
                    $keyText
                );

                if ($nested !== null && $nested > 0) {
                    return $nested;
                }
            }
        }

        return null;
    }

    /**
     * Extract an amount from a snapshot entry.
     */
    protected function extractSnapshotEntryAmount($value): ?float
    {
        $numeric = $this->extractNumericValue($value);

        if ($numeric !== null) {
            return $numeric;
        }

        if (!is_array($value)) {
            return null;
        }

        foreach ([
            'amount',
            'value',
            'total',
            'employee_amount',
            'deduction_amount',
            'employee_deduction',
            'deducted_amount',
            'calculated_amount',
            'contribution_amount',
            'repayment_amount',
            'pay_amount',
        ] as $key) {
            if (!array_key_exists($key, $value)) {
                continue;
            }

            $numeric = $this->extractNumericValue($value[$key]);

            if ($numeric !== null) {
                return $numeric;
            }
        }

        return null;
    }

    /**
     * Resolve employee relationship.
     */
    protected function resolveEmployee(PayrollRunItem $item)
    {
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
            Schema::hasColumn('payroll_run_items', 'employee_id')
            && $item->employee_id
            && method_exists($item, 'employee')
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
        if (
            method_exists($item, 'department')
            && $item->relationLoaded('department')
            && $item->department
        ) {
            return $this->modelLabel($item->department);
        }

        if (
            method_exists($item, 'department')
            && $item->department()->exists()
        ) {
            return $this->modelLabel(
                $item->department()->first()
            );
        }

        if ($employee) {
            if (
                method_exists($employee, 'department')
                && $employee->relationLoaded('department')
                && $employee->department
            ) {
                return $this->modelLabel($employee->department);
            }

            if (
                method_exists($employee, 'department')
                && $employee->department()->exists()
            ) {
                return $this->modelLabel(
                    $employee->department()->first()
                );
            }
        }

        return $this->firstString([
            data_get($metadata, 'department_name'),
            data_get($metadata, 'department.name'),
            data_get($metadata, 'department.title'),
            data_get($metadata, 'department'),
            $this->value($item, ['department_name']),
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
        if (
            method_exists($item, 'position')
            && $item->relationLoaded('position')
            && $item->position
        ) {
            return $this->modelLabel($item->position);
        }

        if (
            method_exists($item, 'position')
            && $item->position()->exists()
        ) {
            return $this->modelLabel(
                $item->position()->first()
            );
        }

        if ($employee) {
            if (
                method_exists($employee, 'position')
                && $employee->relationLoaded('position')
                && $employee->position
            ) {
                return $this->modelLabel($employee->position);
            }

            if (
                method_exists($employee, 'position')
                && $employee->position()->exists()
            ) {
                return $this->modelLabel(
                    $employee->position()->first()
                );
            }
        }

        return $this->firstString([
            data_get($metadata, 'position_name'),
            data_get($metadata, 'position_title'),
            data_get($metadata, 'position.title'),
            data_get($metadata, 'position.position_name'),
            data_get($metadata, 'position.job_title'),
            data_get($metadata, 'position.code'),
            data_get($metadata, 'position'),
            $this->value($item, [
                'position_name',
                'position_title',
            ]),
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
            data_get($metadata, 'employee_name'),
            data_get($metadata, 'name'),
            data_get($metadata, 'full_name'),
        ]);

        if ($snapshotName !== '') {
            return $snapshotName;
        }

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

            if ($parts) {
                return implode(' ', $parts);
            }
        }

        $parts = array_filter([
            $this->value($item, ['first_name']),
            $this->value($item, ['middle_name']),
            $this->value($item, ['last_name']),
        ]);

        return $parts
            ? implode(' ', $parts)
            : '—';
    }

    /**
     * Safely retrieve a numeric database attribute.
     */
    protected function numericAttribute(
        PayrollRunItem $item,
        string $attribute
    ): float {
        if (!Schema::hasColumn('payroll_run_items', $attribute)) {
            return 0.0;
        }

        return $this->extractNumericValue(
            $item->getAttribute($attribute)
        ) ?? 0.0;
    }

    /**
     * Safely retrieve a database attribute.
     */
    protected function safeAttribute(
        PayrollRunItem $item,
        string $attribute
    ) {
        if (!Schema::hasColumn('payroll_run_items', $attribute)) {
            return null;
        }

        return $item->getAttribute($attribute);
    }

    /**
     * Calculate report totals.
     */
    protected function calculateTotals(Collection $rows): array
    {
        $employeeCount = $rows
            ->filter(function (array $row) {
                return !empty($row['employee_id'])
                    || !empty($row['employee_number'])
                    || !empty($row['employee_name']);
            })
            ->count();

        $totalDeductions = $rows->sum('total_deductions');
        $netSalary = $rows->sum('net_salary');

        $deductionsByComponent = [];

        foreach ($rows as $row) {
            foreach (($row['deduction_amounts'] ?? []) as $key => $amount) {
                $deductionsByComponent[$key] =
                    ($deductionsByComponent[$key] ?? 0)
                    + (float) $amount;
            }
        }

        foreach ($deductionsByComponent as &$amount) {
            $amount = round($amount, 2);
        }

        unset($amount);

        return [
            'employee_count' => $employeeCount,

            'paye' => round($rows->sum('paye'), 2),
            'nssf' => round($rows->sum('nssf'), 2),
            'shif' => round($rows->sum('shif'), 2),

            'housing_levy' => round(
                $rows->sum('housing_levy'),
                2
            ),

            'helb' => round($rows->sum('helb'), 2),
            'pension' => round($rows->sum('pension'), 2),

            'sacco' => round($rows->sum('sacco'), 2),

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

            'deductions_by_component' => $deductionsByComponent,

            'total_deductions' => round($totalDeductions, 2),
            'net_salary' => round($netSalary, 2),

            'overtime' => round($rows->sum('overtime'), 2),

            'average_deductions' => $employeeCount > 0
                ? round($totalDeductions / $employeeCount, 2)
                : 0.0,

            'average_net_salary' => $employeeCount > 0
                ? round($netSalary / $employeeCount, 2)
                : 0.0,
        ];
    }

    /**
     * Decode JSON or array snapshots safely.
     */
    protected function decodeSnapshot($value): array
    {
        if ($value instanceof Collection) {
            return $value->toArray();
        }

        if (is_array($value)) {
            return $value;
        }

        if (is_object($value)) {
            return (array) $value;
        }

        if (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);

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
                && is_scalar($value)
                && trim((string) $value) !== ''
            ) {
                return trim((string) $value);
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
            $numeric = $this->extractNumericValue($value);

            if ($numeric !== null) {
                return $numeric;
            }
        }

        return $default;
    }

    /**
     * Extract a numeric value safely.
     */
    protected function extractNumericValue($value): ?float
    {
        if (
            $value === null
            || $value === ''
            || is_array($value)
            || is_object($value)
        ) {
            return null;
        }

        if (is_numeric($value)) {
            return round((float) $value, 2);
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
                return round((float) $clean, 2);
            }
        }

        return null;
    }

    /**
     * Safely retrieve a model value.
     */
    protected function value($model, array $attributes)
    {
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
    protected function modelLabel($model): string
    {
        if (!$model) {
            return '—';
        }

        $label = $this->firstString([
            $model->name ?? null,
            $model->title ?? null,
            $model->department_name ?? null,
            $model->position_name ?? null,
            $model->job_title ?? null,
            $model->code ?? null,
        ]);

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
            'deduction_columns' => [],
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
            'sacco' => 0.0,
            'loan_deductions' => 0.0,
            'advance_deductions' => 0.0,
            'other_deductions' => 0.0,
            'deductions_by_component' => [],
            'total_deductions' => 0.0,
            'net_salary' => 0.0,
            'overtime' => 0.0,
            'average_deductions' => 0.0,
            'average_net_salary' => 0.0,
        ];
    }
}
