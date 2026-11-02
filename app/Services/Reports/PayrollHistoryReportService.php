<?php

namespace App\Services\Reports;

use App\Models\Department;
use App\Models\EmployeeAssignment;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\Position;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PayrollHistoryReportService
{
    /**
     * Generate the payroll history report.
     *
     * Supported filters:
     * - payroll_period_id
     * - department_id
     * - position_id
     * - employee_id
     * - status
     * - statutory_type
     */
    public function generate(array $filters = []): array
    {
        $filters = [
            'payroll_period_id' => $filters['payroll_period_id'] ?? null,
            'department_id' => $filters['department_id'] ?? null,
            'position_id' => $filters['position_id'] ?? null,
            'employee_id' => $filters['employee_id'] ?? null,
            'status' => $filters['status'] ?? null,
            'statutory_type' => $filters['statutory_type'] ?? null,
        ];

        if (empty($filters['payroll_period_id'])) {
            return $this->emptyReport($filters);
        }

        $period = PayrollPeriod::query()
            ->find($filters['payroll_period_id']);

        if (!$period) {
            return $this->emptyReport($filters);
        }

        /*
         * Company isolation:
         * The payroll period determines the company context.
         */
        $companyId = $period->company_id ?? null;

        $runsQuery = PayrollRun::query()
            ->with('payrollPeriod')
            ->where('payroll_period_id', $period->id);

        if ($filters['status']) {
            $runsQuery->where('status', $filters['status']);
        } else {
            // Cancelled runs are not used as the default historical result.
            $runsQuery->where('status', '!=', PayrollRun::STATUS_CANCELLED);
        }

        $payrollRuns = $runsQuery
            ->orderByDesc('id')
            ->get();

        if ($payrollRuns->isEmpty()) {
            return $this->emptyReport(
                $filters,
                $period,
                $payrollRuns
            );
        }

        /*
         * Prefer the most authoritative run for the period.
         *
         * A later draft must not replace an already posted run.
         * When the user explicitly filters by status, the latest run
         * matching that status is selected.
         */
        $selectedRun = $this->selectPreferredRun(
            $payrollRuns,
            $filters['status']
        );

        if (!$selectedRun) {
            return $this->emptyReport(
                $filters,
                $period,
                $payrollRuns
            );
        }

        $items = PayrollRunItem::query()
            ->with([
                'employee',
                'payrollRun.payrollPeriod',
            ])
            ->where('payroll_run_id', $selectedRun->id)
            ->orderBy('employee_name')
            ->get();

        if ($items->isEmpty()) {
            return $this->emptyReport(
                $filters,
                $period,
                $payrollRuns
            );
        }

        /*
         * Resolve department and position using:
         *
         * 1. Historical snapshot columns, if they exist.
         * 2. Employee assignment history effective at the payroll
         *    period's end date.
         *
         * We deliberately do not query department_id or position_id
         * directly from payroll_run_items because those columns are
         * not present in the inspected database schema.
         */
        $items = $this->attachHistoricalAssignments(
            $items,
            $period,
            $companyId
        );

        /*
         * Apply department and position filters after resolving
         * historical assignments.
         */
        if ($filters['department_id']) {
            $items = $items
                ->filter(
                    fn ($item) =>
                        (string) $item->department_id ===
                        (string) $filters['department_id']
                )
                ->values();
        }

        if ($filters['position_id']) {
            $items = $items
                ->filter(
                    fn ($item) =>
                        (string) $item->position_id ===
                        (string) $filters['position_id']
                )
                ->values();
        }

        if ($filters['employee_id']) {
            $items = $items
                ->filter(
                    fn ($item) =>
                        (string) $item->employee_id ===
                        (string) $filters['employee_id']
                )
                ->values();
        }

        if ($filters['statutory_type']) {
            $items = $items
                ->filter(
                    fn ($item) =>
                        $this->hasStatutoryValue(
                            $item,
                            $filters['statutory_type']
                        )
                )
                ->values();
        }

        if ($items->isEmpty()) {
            return $this->emptyReport(
                $filters,
                $period,
                $payrollRuns
            );
        }

        return [
            'filters' => $filters,

            'period' => $period,

            'payroll_runs' => $payrollRuns,

            'items' => $items,

            'summary' => $this->buildSummary($items),

            'statutory_summary' => $this->buildStatutorySummary(
                $items
            ),

            'employer_summary' => $this->buildEmployerSummary(
                $items
            ),

            'department_summary' => $this->buildDepartmentSummary(
                $items
            ),

            'position_summary' => $this->buildPositionSummary(
                $items
            ),

            'generated_at' => now(),
        ];
    }

    /**
     * Select the most appropriate payroll run.
     */
    protected function selectPreferredRun(
        Collection $payrollRuns,
        ?string $requestedStatus = null
    ): ?PayrollRun {
        if ($payrollRuns->isEmpty()) {
            return null;
        }

        if ($requestedStatus) {
            return $payrollRuns
                ->sortByDesc('id')
                ->first();
        }

        /*
         * Prefer posted payroll first.
         * If no posted run exists, use the most advanced available run.
         */
        $priority = [
            PayrollRun::STATUS_POSTED => 1,
            PayrollRun::STATUS_APPROVED => 2,
            PayrollRun::STATUS_REVIEWED => 3,
            PayrollRun::STATUS_PROCESSED => 4,
            PayrollRun::STATUS_PROCESSING => 5,
            PayrollRun::STATUS_DRAFT => 6,
        ];

        return $payrollRuns
            ->sort(function ($a, $b) use ($priority) {
                $aPriority = $priority[$a->status] ?? 99;
                $bPriority = $priority[$b->status] ?? 99;

                if ($aPriority === $bPriority) {
                    return $b->id <=> $a->id;
                }

                return $aPriority <=> $bPriority;
            })
            ->first();
    }

    /**
     * Attach historical department and position values to payroll items.
     */
    protected function attachHistoricalAssignments(
        Collection $items,
        PayrollPeriod $period,
        ?int $companyId
    ): Collection {
        $periodDate = $this->getPeriodReferenceDate($period);

        $itemTable = (new PayrollRunItem())->getTable();

        $hasDepartmentSnapshot = Schema::hasColumn(
            $itemTable,
            'department_id'
        );

        $hasPositionSnapshot = Schema::hasColumn(
            $itemTable,
            'position_id'
        );

        $hasDepartmentNameSnapshot = Schema::hasColumn(
            $itemTable,
            'department_name'
        );

        $hasPositionTitleSnapshot = Schema::hasColumn(
            $itemTable,
            'position_title'
        );

        $assignmentCache = [];
        $departmentCache = [];
        $positionCache = [];

        foreach ($items as $item) {
            $employee = $item->employee;

            $employeeCompanyId = $employee?->company_id
                ?? $companyId;

            $departmentId = $hasDepartmentSnapshot
                ? $item->getAttribute('department_id')
                : null;

            $positionId = $hasPositionSnapshot
                ? $item->getAttribute('position_id')
                : null;

            $departmentName = $hasDepartmentNameSnapshot
                ? $item->getAttribute('department_name')
                : null;

            $positionTitle = $hasPositionTitleSnapshot
                ? $item->getAttribute('position_title')
                : null;

            /*
             * Use assignment history where the payroll item does
             * not contain a historical snapshot.
             */
            if (
                (!$departmentId || !$positionId) &&
                $employee
            ) {
                $employeeId = $employee->id;

                if (!array_key_exists($employeeId, $assignmentCache)) {
                    $assignmentCache[$employeeId] =
                        $this->findAssignmentForPeriod(
                            $employeeId,
                            $periodDate,
                            $employeeCompanyId
                        );
                }

                $assignment = $assignmentCache[$employeeId];

                if ($assignment) {
                    if (!$departmentId) {
                        $departmentId =
                            $assignment->department_id ?? null;
                    }

                    if (!$positionId) {
                        $positionId =
                            $assignment->position_id ?? null;
                    }
                }
            }

            if ($departmentId && !$departmentName) {
                if (!array_key_exists($departmentId, $departmentCache)) {
                    $departmentCache[$departmentId] =
                        $this->findDepartmentName(
                            $departmentId,
                            $employeeCompanyId
                        );
                }

                $departmentName = $departmentCache[$departmentId];
            }

            if ($positionId && !$positionTitle) {
                if (!array_key_exists($positionId, $positionCache)) {
                    $positionCache[$positionId] =
                        $this->findPositionTitle(
                            $positionId,
                            $employeeCompanyId
                        );
                }

                $positionTitle = $positionCache[$positionId];
            }

            /*
             * Fall back to the employee's legacy text fields only
             * when no historical assignment value is available.
             */
            if (!$departmentName) {
                $departmentName = $employee?->department;
            }

            if (!$positionTitle) {
                $positionTitle = $employee?->job_title;
            }

            /*
             * Add report-only attributes to the model.
             * These do not require database columns.
             */
            $item->setAttribute(
                'department_id',
                $departmentId
            );

            $item->setAttribute(
                'position_id',
                $positionId
            );

            $item->setAttribute(
                'department_name',
                $departmentName ?: 'Unassigned'
            );

            $item->setAttribute(
                'position_title',
                $positionTitle ?: 'Unassigned'
            );
        }

        return $items;
    }

    /**
     * Find the assignment effective on the payroll period date.
     */
    protected function findAssignmentForPeriod(
        int $employeeId,
        ?string $periodDate,
        ?int $companyId
    ): ?object {
        $table = (new EmployeeAssignment())->getTable();

        if (!Schema::hasTable($table)) {
            return null;
        }

        $columns = Schema::getColumnListing($table);

        if (!in_array('employee_id', $columns, true)) {
            return null;
        }

        $query = DB::table($table)
            ->where('employee_id', $employeeId);

        if (
            $companyId &&
            in_array('company_id', $columns, true)
        ) {
            $query->where('company_id', $companyId);
        }

        if (
            $periodDate &&
            in_array('effective_from', $columns, true)
        ) {
            $query->whereDate(
                'effective_from',
                '<=',
                $periodDate
            );
        }

        if (
            $periodDate &&
            in_array('effective_to', $columns, true)
        ) {
            $query->where(function ($q) use ($periodDate) {
                $q->whereNull('effective_to')
                    ->orWhereDate(
                        'effective_to',
                        '>=',
                        $periodDate
                    );
            });
        }

        if (in_array('effective_from', $columns, true)) {
            $query->orderByDesc('effective_from');
        }

        if (in_array('id', $columns, true)) {
            $query->orderByDesc('id');
        }

        return $query->first();
    }

    /**
     * Resolve a department name within the company.
     */
    protected function findDepartmentName(
        int|string $departmentId,
        ?int $companyId
    ): ?string {
        $query = Department::query()
            ->whereKey($departmentId);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        return $query->value('name');
    }

    /**
     * Resolve a position title within the company.
     */
    protected function findPositionTitle(
        int|string $positionId,
        ?int $companyId
    ): ?string {
        $query = Position::query()
            ->whereKey($positionId);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        return $query->value('title');
    }

    /**
     * Get the date against which assignment history is evaluated.
     */
    protected function getPeriodReferenceDate(
        PayrollPeriod $period
    ): ?string {
        $possibleFields = [
            'end_date',
            'period_end',
            'to_date',
            'pay_date',
        ];

        foreach ($possibleFields as $field) {
            $value = $period->getAttribute($field);

            if ($value) {
                try {
                    return Carbon::parse($value)->toDateString();
                } catch (\Throwable $e) {
                    // Try the next available date field.
                }
            }
        }

        return null;
    }

    /**
     * Build the main payroll summary.
     */
    protected function buildSummary(Collection $items): array
    {
        return [
            'employees' => $items->count(),

            'basic_salary' => $this->sum(
                $items,
                'basic_salary'
            ),

            'gross_pay' => $this->sum(
                $items,
                'gross_pay'
            ),

            'taxable_pay' => $this->sum(
                $items,
                'taxable_pay'
            ),

            'total_deductions' => $this->sum(
                $items,
                'total_deductions'
            ),

            'net_pay' => $this->sum(
                $items,
                'net_pay'
            ),

            'total_payroll_cost' => $this->sumPayrollCost(
                $items
            ),
        ];
    }

    /**
     * Build statutory deductions summary.
     */
    protected function buildStatutorySummary(
        Collection $items
    ): array {
        $summary = [
            'paye' => $this->sum($items, 'paye'),

            'nssf' => $this->sum($items, 'nssf'),

            'shif' => $this->sum($items, 'shif'),

            'housing_levy' => $this->sum(
                $items,
                'housing_levy'
            ),

            'pension' => $this->sum(
                $items,
                'pension_deductions'
            ),
        ];

        $summary['total'] = array_sum($summary);

        return $summary;
    }

    /**
     * Build employer contributions summary.
     */
    protected function buildEmployerSummary(
        Collection $items
    ): array {
        $employerNssf = $this->sum(
            $items,
            'employer_nssf'
        );

        $employerHousingLevy = $this->sum(
            $items,
            'employer_housing_levy'
        );

        $otherEmployerContributions = $this->sum(
            $items,
            'other_employer_contributions'
        );

        $storedTotal = $this->sum(
            $items,
            'total_employer_contributions'
        );

        if ($storedTotal <= 0) {
            $storedTotal = $this->sum(
                $items,
                'employer_contributions'
            );
        }

        if ($storedTotal <= 0) {
            $storedTotal =
                $employerNssf +
                $employerHousingLevy +
                $otherEmployerContributions +
                $this->sum($items, 'employer_pension');
        }

        return [
            'employer_nssf' => $employerNssf,

            'employer_housing_levy' => $employerHousingLevy,

            'other_employer_contributions' =>
                $otherEmployerContributions,

            'total' => $storedTotal,
        ];
    }

    /**
     * Build department summary.
     */
    protected function buildDepartmentSummary(
        Collection $items
    ): Collection {
        return $this->buildGroupedSummary(
            $items,
            'department_id',
            'department_name',
            'department_id',
            'department_name'
        );
    }

    /**
     * Build position summary.
     */
    protected function buildPositionSummary(
        Collection $items
    ): Collection {
        return $this->buildGroupedSummary(
            $items,
            'position_id',
            'position_title',
            'position_id',
            'position_title'
        );
    }

    /**
     * Build a grouped department or position summary.
     */
    protected function buildGroupedSummary(
        Collection $items,
        string $groupColumn,
        string $nameColumn,
        string $idKey,
        string $nameKey
    ): Collection {
        return $items
            ->groupBy(function ($item) use ($groupColumn) {
                return $item->getAttribute($groupColumn)
                    ?? 'unassigned';
            })
            ->map(function (Collection $group, $id) use (
                $nameColumn,
                $idKey,
                $nameKey
            ) {
                $name = $group->first()
                    ->getAttribute($nameColumn);

                return [
                    $idKey => $id === 'unassigned'
                        ? null
                        : $id,

                    $nameKey => $name ?: 'Unassigned',

                    'employees' => $group->count(),

                    'basic_salary' => $this->sum(
                        $group,
                        'basic_salary'
                    ),

                    'gross_pay' => $this->sum(
                        $group,
                        'gross_pay'
                    ),

                    'paye' => $this->sum(
                        $group,
                        'paye'
                    ),

                    'nssf' => $this->sum(
                        $group,
                        'nssf'
                    ),

                    'shif' => $this->sum(
                        $group,
                        'shif'
                    ),

                    'housing_levy' => $this->sum(
                        $group,
                        'housing_levy'
                    ),

                    'pension' => $this->sum(
                        $group,
                        'pension_deductions'
                    ),

                    'total_deductions' => $this->sum(
                        $group,
                        'total_deductions'
                    ),

                    'net_pay' => $this->sum(
                        $group,
                        'net_pay'
                    ),

                    'payroll_cost' => $this->sumPayrollCost(
                        $group
                    ),
                ];
            })
            ->values();
    }

    /**
     * Calculate total payroll cost from the stored item snapshot.
     */
    protected function sumPayrollCost(
        Collection $items
    ): float {
        return $items->sum(function ($item) {
            $storedEmploymentCost = (float) (
                $item->total_employment_cost ?? 0
            );

            if ($storedEmploymentCost > 0) {
                return $storedEmploymentCost;
            }

            $storedEmployerTotal = (float) (
                $item->total_employer_contributions ?? 0
            );

            if ($storedEmployerTotal <= 0) {
                $storedEmployerTotal = (float) (
                    $item->employer_contributions ?? 0
                );
            }

            if ($storedEmployerTotal <= 0) {
                $storedEmployerTotal =
                    (float) ($item->employer_nssf ?? 0) +
                    (float) ($item->employer_housing_levy ?? 0) +
                    (float) ($item->employer_pension ?? 0) +
                    (float) ($item->other_employer_contributions ?? 0);
            }

            return (float) ($item->gross_pay ?? 0)
                + $storedEmployerTotal;
        });
    }

    /**
     * Determine whether an employee has a value for a statutory filter.
     */
    protected function hasStatutoryValue(
        PayrollRunItem $item,
        string $type
    ): bool {
        $columns = [
            'paye' => ['paye'],
            'nssf' => ['nssf'],
            'shif' => ['shif'],
            'housing_levy' => ['housing_levy'],
            'pension' => ['pension_deductions'],
            'employer_nssf' => ['employer_nssf'],
            'employer_housing_levy' => [
                'employer_housing_levy',
            ],
            'employer_contributions' => [
                'total_employer_contributions',
                'employer_contributions',
                'employer_nssf',
                'employer_housing_levy',
                'employer_pension',
                'other_employer_contributions',
            ],
            'loan' => ['loan_deductions'],
            'advance' => ['advance_deductions'],
            'other_deductions' => ['other_deductions'],
        ];

        if (!isset($columns[$type])) {
            return true;
        }

        foreach ($columns[$type] as $column) {
            if ((float) ($item->{$column} ?? 0) > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * Safely sum a numeric payroll item column.
     */
    protected function sum(
        Collection $items,
        string $column
    ): float {
        return (float) $items->sum(
            fn ($item) => (float) ($item->{$column} ?? 0)
        );
    }

    /**
     * Return an empty report using the established report contract.
     */
    protected function emptyReport(
        array $filters,
        ?PayrollPeriod $period = null,
        ?Collection $payrollRuns = null
    ): array {
        return [
            'filters' => $filters,

            'period' => $period,

            'payroll_runs' => $payrollRuns ?? collect(),

            'items' => collect(),

            'summary' => [
                'employees' => 0,
                'basic_salary' => 0,
                'gross_pay' => 0,
                'taxable_pay' => 0,
                'total_deductions' => 0,
                'net_pay' => 0,
                'total_payroll_cost' => 0,
            ],

            'statutory_summary' => [
                'paye' => 0,
                'nssf' => 0,
                'shif' => 0,
                'housing_levy' => 0,
                'pension' => 0,
                'total' => 0,
            ],

            'employer_summary' => [
                'employer_nssf' => 0,
                'employer_housing_levy' => 0,
                'other_employer_contributions' => 0,
                'total' => 0,
            ],

            'department_summary' => collect(),

            'position_summary' => collect(),

            'generated_at' => now(),
        ];
    }
}
