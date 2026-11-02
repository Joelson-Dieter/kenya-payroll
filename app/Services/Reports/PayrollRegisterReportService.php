<?php

namespace App\Services\Reports;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PayrollRegisterReportService
{
    /**
     * Build the payroll register report from processed payroll snapshots.
     */
    public function generate(array $filters = []): array
    {
        $payrollPeriodId = $filters['payroll_period_id'] ?? null;
        $departmentId = $filters['department_id'] ?? null;
        $employeeId = $filters['employee_id'] ?? null;
        $status = $filters['status'] ?? null;

        $period = null;

        if ($payrollPeriodId) {
            $period = PayrollPeriod::query()
                ->with('payrollRuns')
                ->findOrFail($payrollPeriodId);
        }

        $runs = $this->getPayrollRuns($payrollPeriodId);

        $items = PayrollRunItem::query()
            ->with([
                'payrollRun.payrollPeriod',
                'employee',
                'employeeAssignment.employee.department',
                'employeeAssignment.department',
            ])
            ->whereIn('payroll_run_id', $runs->pluck('id'))
            ->when(
                $departmentId,
                fn (Builder $query) => $query->whereHas(
                    'employeeAssignment',
                    fn (Builder $assignmentQuery) => $assignmentQuery
                        ->where('department_id', $departmentId)
                )
            )
            ->when(
                $employeeId,
                fn (Builder $query) => $query->where(
                    function (Builder $employeeQuery) use ($employeeId) {
                        $employeeQuery
                            ->where('employee_id', $employeeId)
                            ->orWhereHas(
                                'employeeAssignment',
                                fn (Builder $assignmentQuery) => $assignmentQuery
                                    ->where('employee_id', $employeeId)
                            );
                    }
                )
            )
            ->when(
                $status,
                fn (Builder $query) => $query->where('status', $status)
            )
            ->orderBy('employee_number')
            ->orderBy('employee_name')
            ->get();

        $rows = $items->map(
            fn (PayrollRunItem $item) => $this->formatRow($item)
        );

        return [
            'period' => $period,
            'runs' => $runs,
            'rows' => $rows,
            'totals' => $this->calculateTotals($rows),
            'filters' => [
                'payroll_period_id' => $payrollPeriodId,
                'department_id' => $departmentId,
                'employee_id' => $employeeId,
                'status' => $status,
            ],
        ];
    }

    /**
     * Get payroll runs eligible for reporting.
     */
    protected function getPayrollRuns(?int $payrollPeriodId): Collection
    {
        return PayrollRun::query()
            ->when(
                $payrollPeriodId,
                fn (Builder $query) => $query->where(
                    'payroll_period_id',
                    $payrollPeriodId
                )
            )
            ->whereIn('status', [
                'processed',
                'approved',
                'posted',
                'completed',
            ])
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Convert a PayrollRunItem snapshot into a report row.
     */
    protected function formatRow(PayrollRunItem $item): array
    {
        $earnings = $this->decodeJson($item->earnings ?? null);
        $deductions = $this->decodeJson($item->deductions ?? null);
        $metadata = $this->decodeJson($item->metadata ?? null);

        $department = $this->resolveDepartment($item);

        $welfareContribution = $this->money(
            $this->findNamedAmount(
                $deductions,
                [
                    'welfare contribution',
                    'welfare deduction',
                    'welfare',
                ]
            )
            ?? $this->findNamedAmount(
                $metadata,
                [
                    'welfare contribution',
                    'welfare deduction',
                    'welfare',
                ]
            )
            ?? 0
        );

        $otherDeductions = $this->money(
            $item->other_deductions
            ?? $this->jsonAmount($deductions, [
                'other',
                'other_deductions',
            ])
        );

        /*
         * If welfare is already included in the stored Other Deductions
         * total, subtract it from that display category to prevent it
         * being counted twice in the register.
         */
        $otherDeductions = max(
            0,
            $this->money($otherDeductions - $welfareContribution)
        );

        return [
            'id' => $item->id,

            'employee_id' => $item->employee_id,

            'employee_number' => $item->employee_number
                ?? $item->employee?->employee_number
                ?? '—',

            'employee_name' => $item->employee_name
                ?? $item->employee?->full_name
                ?? trim(
                    ($item->employee?->first_name ?? '') . ' ' .
                    ($item->employee?->last_name ?? '')
                )
                ?: '—',

            'department_id' => $department['id'],
            'department_name' => $department['name'],

            'days_worked' => $item->days_worked
                ?? $item->workdays
                ?? $item->days
                ?? null,

            'basic_salary' => $this->money($item->basic_salary),

            'allowances' => $this->money(
                $item->allowances
                ?? $this->jsonAmount($earnings, [
                    'allowances',
                    'allowance',
                ])
            ),

            'overtime' => $this->money(
                $item->overtime
                ?? $this->jsonAmount($earnings, ['overtime'])
            ),

            'bonus' => $this->money(
                $item->bonus
                ?? $this->jsonAmount($earnings, ['bonus'])
            ),

            'commission' => $this->money(
                $item->commission
                ?? $this->jsonAmount($earnings, ['commission'])
            ),

            'gross_pay' => $this->money($item->gross_pay),
            'taxable_pay' => $this->money($item->taxable_pay),

            'paye' => $this->money(
                $item->paye
                ?? $this->jsonAmount($deductions, ['paye'])
            ),

            'nssf' => $this->money(
                $item->nssf
                ?? $this->jsonAmount($deductions, ['nssf'])
                ?? $this->jsonAmount($metadata, ['nssf'])
            ),

            'shif' => $this->money(
                $item->shif
                ?? $this->jsonAmount($deductions, ['shif'])
                ?? $this->jsonAmount($metadata, ['shif'])
            ),

            'housing_levy' => $this->money(
                $item->housing_levy
                ?? $this->jsonAmount($deductions, [
                    'housing_levy',
                    'housing levy',
                ])
                ?? $this->jsonAmount($metadata, ['housing_levy'])
            ),

            'nita' => $this->money(
                $item->nita
                ?? $this->jsonAmount($metadata, [
                    'nita',
                    'nita_levy',
                ])
            ),

            'pension' => $this->money(
                $item->pension_deductions
                ?? $item->pension
                ?? $this->jsonAmount($deductions, [
                    'pension',
                    'pension_deductions',
                ])
                ?? $this->jsonAmount($metadata, [
                    'pension',
                    'pension_deductions',
                ])
            ),

            'helb' => $this->money(
                $item->helb
                ?? $item->helb_deduction
                ?? $this->jsonAmount($deductions, [
                    'helb',
                    'helb_deduction',
                ])
                ?? $this->jsonAmount($metadata, [
                    'helb',
                    'helb_deduction',
                ])
            ),

            'loan' => $this->money(
                $item->loan
                ?? $item->loan_deduction
                ?? $this->jsonAmount($deductions, [
                    'loan',
                    'loan_deduction',
                ])
            ),

            'advance' => $this->money(
                $item->advance
                ?? $item->advance_deduction
                ?? $this->jsonAmount($deductions, [
                    'advance',
                    'advance_deduction',
                ])
            ),

            'welfare_contribution' => $welfareContribution,

            'other_deductions' => $otherDeductions,

            'total_deductions' => $this->money(
                $item->total_deductions
            ),

            'net_pay' => $this->money($item->net_pay),

            'employer_nssf' => $this->money(
                $item->employer_nssf
                ?? $this->jsonAmount($metadata, ['employer_nssf'])
            ),

            'employer_housing_levy' => $this->money(
                $item->employer_housing_levy
                ?? $this->jsonAmount($metadata, [
                    'employer_housing_levy',
                ])
            ),

            'employer_pension' => $this->money(
                $item->employer_pension
                ?? $this->jsonAmount($metadata, [
                    'employer_pension',
                ])
            ),

            'employer_nita' => $this->money(
                $item->employer_nita
                ?? $this->jsonAmount($metadata, [
                    'employer_nita',
                ])
            ),

            'employer_contributions' => $this->money(
                $item->employer_contributions
            ),

            'total_payroll_cost' => $this->money(
                $item->total_payroll_cost
            ),

            'currency' => $item->currency ?? 'KES',
            'status' => $item->status,
            'notes' => $item->notes,
        ];
    }

    /**
     * Calculate register totals from the displayed rows.
     */
    protected function calculateTotals(Collection $rows): array
    {
        $sum = function (string $field) use ($rows): float {
            return round(
                $rows->sum(
                    fn (array $row) => (float) ($row[$field] ?? 0)
                ),
                2
            );
        };

        return [
            'employee_count' => $rows->count(),

            'basic_salary' => $sum('basic_salary'),
            'allowances' => $sum('allowances'),
            'overtime' => $sum('overtime'),
            'bonus' => $sum('bonus'),
            'commission' => $sum('commission'),

            'gross_pay' => $sum('gross_pay'),
            'taxable_pay' => $sum('taxable_pay'),

            'paye' => $sum('paye'),
            'nssf' => $sum('nssf'),
            'shif' => $sum('shif'),
            'housing_levy' => $sum('housing_levy'),
            'nita' => $sum('nita'),
            'pension' => $sum('pension'),
            'helb' => $sum('helb'),
            'loan' => $sum('loan'),
            'advance' => $sum('advance'),
            'welfare_contribution' => $sum('welfare_contribution'),
            'other_deductions' => $sum('other_deductions'),

            'total_deductions' => $sum('total_deductions'),
            'net_pay' => $sum('net_pay'),

            'employer_nssf' => $sum('employer_nssf'),
            'employer_housing_levy' => $sum('employer_housing_levy'),
            'employer_pension' => $sum('employer_pension'),
            'employer_nita' => $sum('employer_nita'),
            'employer_contributions' => $sum('employer_contributions'),

            'total_payroll_cost' => $sum('total_payroll_cost'),
        ];
    }

    /**
     * Find an amount by matching a deduction name in a JSON snapshot.
     */
    protected function findNamedAmount(
        array $data,
        array $names
    ): ?float {
        foreach ($data as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $line = (array) $value;

                $label = mb_strtolower(trim((string) (
                    $line['label']
                    ?? $line['name']
                    ?? $line['component_name']
                    ?? $line['description']
                    ?? $key
                )));

                $amount = $line['amount']
                    ?? $line['value']
                    ?? $line['total']
                    ?? $line['calculated_amount']
                    ?? null;
            } else {
                $label = mb_strtolower(trim((string) $key));
                $amount = $value;
            }

            if (
                in_array($label, $names, true)
                && is_numeric($amount)
            ) {
                return $this->money($amount);
            }
        }

        return null;
    }

    /**
     * Resolve department information.
     */
    protected function resolveDepartment(PayrollRunItem $item): array
    {
        $department = $item->employeeAssignment?->department
            ?? $item->employeeAssignment?->employee?->department
            ?? $item->employee?->department;

        return [
            'id' => $department?->id,
            'name' => $department?->name ?? '—',
        ];
    }

    /**
     * Decode JSON values stored by PayrollRunItem.
     */
    protected function decodeJson(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_object($value)) {
            return (array) $value;
        }

        if (!is_string($value) || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Get a numeric amount from a JSON array.
     */
    protected function jsonAmount(array $data, array $keys): float
    {
        foreach ($keys as $key) {
            if (!array_key_exists($key, $data)) {
                continue;
            }

            $value = $data[$key];

            if (is_array($value)) {
                $value = $value['amount']
                    ?? $value['value']
                    ?? 0;
            }

            if (is_numeric($value)) {
                return (float) $value;
            }
        }

        return 0.0;
    }

    /**
     * Normalize monetary values.
     */
    protected function money(mixed $value): float
    {
        return round((float) ($value ?? 0), 2);
    }
}
