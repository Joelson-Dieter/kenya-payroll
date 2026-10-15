<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSalaryStructure;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\SalaryStructure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /**
     * Main payroll management dashboard.
     */
    public function index(): View
    {
        $totalEmployees = Employee::query()->count();

        $activeEmployees = Employee::query()
            ->where('status', 'active')
            ->count();

        $inactiveEmployees = max(0, $totalEmployees - $activeEmployees);

        $newEmployeesThisMonth = Employee::query()
            ->whereDate('employment_date', '>=', now()->startOfMonth()->toDateString())
            ->whereDate('employment_date', '<=', now()->endOfMonth()->toDateString())
            ->count();

        $departmentsCount = Department::query()->count();

        $salaryStructuresCount = SalaryStructure::query()->count();

        $activeSalaryStructuresCount = SalaryStructure::query()
            ->where('status', 'active')
            ->count();

        $salaryAssignmentsCount = EmployeeSalaryStructure::query()->count();

        $activeSalaryAssignmentsCount = EmployeeSalaryStructure::query()
            ->where('status', 'active')
            ->whereDate('effective_from', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', now()->toDateString());
            })
            ->count();

        $activeAssignedEmployeeIds = EmployeeSalaryStructure::query()
            ->where('status', 'active')
            ->whereDate('effective_from', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', now()->toDateString());
            })
            ->pluck('employee_id');

        $employeesWithoutSalaryStructure = Employee::query()
            ->where('status', 'active')
            ->when(
                $activeAssignedEmployeeIds->isNotEmpty(),
                fn ($query) => $query->whereNotIn(
                    'id',
                    $activeAssignedEmployeeIds
                )
            )
            ->count();

        $configuredBasicSalary = (float) Employee::query()
            ->where('status', 'active')
            ->sum('basic_salary');

        $payrollPeriodsCount = PayrollPeriod::query()->count();

        $currentPayrollPeriod = PayrollPeriod::query()
            ->latest('id')
            ->first();

        $payrollRunsCount = PayrollRun::query()->count();

        $latestPayrollRun = PayrollRun::query()
            ->latest('id')
            ->first();

        $payrollStatus = $latestPayrollRun?->status;

        $payrollStatusLabel = $this->statusLabel(
            $payrollStatus,
            'Not Started'
        );

        $payrollSnapshot = $this->buildPayrollSnapshot($latestPayrollRun);

        $workflow = $this->buildWorkflow($latestPayrollRun);

        $statutory = [
            'paye' => (float) ($payrollSnapshot['paye'] ?? 0),
            'nssf' => (float) ($payrollSnapshot['nssf'] ?? 0),
            'shif' => (float) ($payrollSnapshot['shif'] ?? 0),
            'housing_levy' => (float) ($payrollSnapshot['housing_levy'] ?? 0),
            'pension' => (float) ($payrollSnapshot['pension_deductions'] ?? 0),
            'other_deductions' => (float) ($payrollSnapshot['other_deductions'] ?? 0),
            'employer_nssf' => (float) ($payrollSnapshot['employer_nssf'] ?? 0),
            'employer_housing_levy' => (float) ($payrollSnapshot['employer_housing_levy'] ?? 0),
        ];

        $statutoryReturnsCount = 0;
        $pendingStatutoryReturns = 0;

        if (class_exists(\App\Models\StatutoryReturn::class)) {
            try {
                $statutoryReturnsCount = \App\Models\StatutoryReturn::query()->count();

                $pendingStatutoryReturns = \App\Models\StatutoryReturn::query()
                    ->whereIn('status', [
                        'draft',
                        'pending',
                        'generated',
                        'unsubmitted',
                    ])
                    ->count();
            } catch (\Throwable) {
                $statutoryReturnsCount = 0;
                $pendingStatutoryReturns = 0;
            }
        }

        $recentEmployees = Employee::query()
            ->latest('id')
            ->limit(5)
            ->get();

        $recentSalaryAssignments = EmployeeSalaryStructure::query()
            ->with(['employee', 'salaryStructure'])
            ->latest('id')
            ->limit(5)
            ->get();

        $attentionItems = collect();

        if ($totalEmployees === 0) {
            $attentionItems->push([
                'type' => 'danger',
                'title' => 'No employees',
                'message' => 'Add your first employee before running payroll.',
                'action' => 'employees.index',
                'action_label' => 'View Employees',
            ]);
        }

        if ($employeesWithoutSalaryStructure > 0) {
            $attentionItems->push([
                'type' => 'warning',
                'title' => $employeesWithoutSalaryStructure === 1
                    ? '1 employee needs a salary structure'
                    : "{$employeesWithoutSalaryStructure} employees need salary structures",
                'message' => 'Assign an active salary structure before processing payroll.',
                'action' => 'employee-salary-structures.index',
                'action_label' => 'Manage Assignments',
            ]);
        }

        if ($salaryStructuresCount === 0 && $activeEmployees > 0) {
            $attentionItems->push([
                'type' => 'warning',
                'title' => 'No salary structures configured',
                'message' => 'Create a salary structure before assigning employees.',
                'action' => 'salary-structures.index',
                'action_label' => 'Create Structure',
            ]);
        }

        if ($payrollRunsCount === 0 && $activeEmployees > 0) {
            $attentionItems->push([
                'type' => 'info',
                'title' => 'Payroll has not been processed',
                'message' => 'Once employees have salary structures, create a payroll period and process payroll.',
                'action' => 'payroll-periods.index',
                'action_label' => 'Payroll Periods',
            ]);
        }

        if ($pendingStatutoryReturns > 0) {
            $attentionItems->push([
                'type' => 'warning',
                'title' => "{$pendingStatutoryReturns} statutory return(s) pending",
                'message' => 'Review and submit outstanding statutory returns.',
                'action' => 'statutory-returns.index',
                'action_label' => 'View Returns',
            ]);
        }

        $insights = collect();

        if ($activeEmployees > 0) {
            $insights->push([
                'icon' => 'people',
                'title' => 'Workforce',
                'message' => $activeEmployees === 1
                    ? '1 active employee is currently on the payroll.'
                    : "{$activeEmployees} active employees are currently on the payroll.",
                'type' => 'primary',
            ]);
        }

        if ($employeesWithoutSalaryStructure > 0) {
            $insights->push([
                'icon' => 'structure',
                'title' => 'Salary configuration',
                'message' => $employeesWithoutSalaryStructure === 1
                    ? '1 active employee still needs a salary structure assignment.'
                    : "{$employeesWithoutSalaryStructure} active employees still need salary structure assignments.",
                'type' => 'warning',
            ]);
        } else {
            $insights->push([
                'icon' => 'check',
                'title' => 'Salary configuration',
                'message' => 'All active employees have an active salary structure.',
                'type' => 'success',
            ]);
        }

        if ($payrollRunsCount === 0) {
            $insights->push([
                'icon' => 'payroll',
                'title' => 'Payroll',
                'message' => 'No payroll has been processed yet. Your first payroll run will populate the payroll dashboard.',
                'type' => 'info',
            ]);
        } else {
            $insights->push([
                'icon' => 'payroll',
                'title' => 'Latest payroll',
                'message' => "Latest payroll is {$payrollStatusLabel}.",
                'type' => 'primary',
            ]);
        }

        if ($configuredBasicSalary > 0) {
            $insights->push([
                'icon' => 'money',
                'title' => 'Configured salaries',
                'message' => 'Active employees currently have '
                    . $this->money($configuredBasicSalary)
                    . ' in configured basic monthly salaries.',
                'type' => 'success',
            ]);
        }

        $reports = [
            [
                'title' => 'Payroll Register',
                'description' => 'Employee-by-employee payroll totals and statutory deductions.',
                'route' => 'reports.payroll-register.index',
                'icon' => 'register',
            ],
            [
                'title' => 'Salary Report',
                'description' => 'Review employee salary and earnings information.',
                'route' => 'reports.salary.index',
                'icon' => 'salary',
            ],
            [
                'title' => 'Deduction Report',
                'description' => 'Analyse PAYE, NSSF, SHIF, Housing Levy and other deductions.',
                'route' => 'reports.deductions.index',
                'icon' => 'deduction',
            ],
            [
                'title' => 'Employer Cost',
                'description' => 'Understand total payroll cost including employer contributions.',
                'route' => 'reports.employer-cost.index',
                'icon' => 'cost',
            ],
            [
                'title' => 'Statutory Reports',
                'description' => 'Review statutory obligations and contribution summaries.',
                'route' => 'reports.statutory.index',
                'icon' => 'statutory',
            ],
            [
                'title' => 'Payroll History',
                'description' => 'Review historical payroll runs and posted payroll.',
                'route' => 'reports.payroll-history.index',
                'icon' => 'history',
            ],
        ];

        $setupItems = [
            [
                'label' => 'Company setup',
                'complete' => $this->hasModelData(\App\Models\Company::class),
                'route' => 'companies.index',
            ],
            [
                'label' => 'Employees',
                'complete' => $activeEmployees > 0,
                'route' => 'employees.index',
            ],
            [
                'label' => 'Salary structures',
                'complete' => $activeSalaryStructuresCount > 0,
                'route' => 'salary-structures.index',
            ],
            [
                'label' => 'Salary assignments',
                'complete' => $activeEmployees > 0
                    && $employeesWithoutSalaryStructure === 0,
                'route' => 'employee-salary-structures.index',
            ],
            [
                'label' => 'Payroll period',
                'complete' => $payrollPeriodsCount > 0,
                'route' => 'payroll-periods.index',
            ],
            [
                'label' => 'Payroll run',
                'complete' => $payrollRunsCount > 0,
                'route' => 'payroll-runs.index',
            ],
        ];

        $completedSetupItems = collect($setupItems)
            ->where('complete', true)
            ->count();

        $setupProgress = count($setupItems) > 0
            ? round(($completedSetupItems / count($setupItems)) * 100)
            : 0;

        return view('dashboard', [
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'inactiveEmployees' => $inactiveEmployees,
            'newEmployeesThisMonth' => $newEmployeesThisMonth,
            'departmentsCount' => $departmentsCount,

            'salaryStructuresCount' => $salaryStructuresCount,
            'activeSalaryStructuresCount' => $activeSalaryStructuresCount,
            'salaryAssignmentsCount' => $salaryAssignmentsCount,
            'activeSalaryAssignmentsCount' => $activeSalaryAssignmentsCount,
            'employeesWithoutSalaryStructure' => $employeesWithoutSalaryStructure,
            'configuredBasicSalary' => $configuredBasicSalary,

            'payrollPeriodsCount' => $payrollPeriodsCount,
            'currentPayrollPeriod' => $currentPayrollPeriod,

            'payrollRunsCount' => $payrollRunsCount,
            'latestPayrollRun' => $latestPayrollRun,
            'payrollStatus' => $payrollStatus,
            'payrollStatusLabel' => $payrollStatusLabel,
            'payrollSnapshot' => $payrollSnapshot,
            'workflow' => $workflow,

            'statutory' => $statutory,
            'statutoryReturnsCount' => $statutoryReturnsCount,
            'pendingStatutoryReturns' => $pendingStatutoryReturns,

            'recentEmployees' => $recentEmployees,
            'recentSalaryAssignments' => $recentSalaryAssignments,

            'attentionItems' => $attentionItems,
            'insights' => $insights,
            'reports' => $reports,

            'setupItems' => $setupItems,
            'completedSetupItems' => $completedSetupItems,
            'setupProgress' => $setupProgress,
        ]);
    }

    /**
     * Build the latest payroll snapshot from saved payroll items.
     */
    private function buildPayrollSnapshot(?PayrollRun $payrollRun): array
    {
        $empty = [
            'employees' => 0,
            'basic_salary' => 0,
            'gross_pay' => 0,
            'paye' => 0,
            'nssf' => 0,
            'shif' => 0,
            'housing_levy' => 0,
            'pension_deductions' => 0,
            'other_deductions' => 0,
            'loan_deductions' => 0,
            'advance_deductions' => 0,
            'total_deductions' => 0,
            'net_pay' => 0,
            'employer_nssf' => 0,
            'employer_housing_levy' => 0,
            'other_employer_contributions' => 0,
            'employer_contributions' => 0,
            'total_payroll_cost' => 0,
        ];

        if (!$payrollRun) {
            return $empty;
        }

        $items = PayrollRunItem::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->get();

        if ($items->isEmpty()) {
            return $empty;
        }

        $employerNssf = (float) $items->sum('employer_nssf');
        $employerHousingLevy = (float) $items->sum('employer_housing_levy');
        $otherEmployerContributions = (float) $items->sum(
            'other_employer_contributions'
        );

        $storedEmployerTotal = (float) $items->sum('employer_contributions');

        /*
         * Prefer the sum of individual employer contribution columns.
         * This allows the dashboard to work when those columns contain
         * amounts but the aggregate employer_contributions column is zero.
         *
         * Fall back to the stored aggregate for older records where only
         * that total was saved. Do not add both totals together, because
         * that could count the same contributions twice.
         */
        $calculatedEmployerTotal = $employerNssf
            + $employerHousingLevy
            + $otherEmployerContributions;

        $employerContributions = $calculatedEmployerTotal > 0
            ? $calculatedEmployerTotal
            : $storedEmployerTotal;

        $storedPayrollCost = (float) $items->sum('total_payroll_cost');

        $grossPay = (float) $items->sum('gross_pay');

        return [
            'employees' => $items->count(),
            'basic_salary' => (float) $items->sum('basic_salary'),
            'gross_pay' => $grossPay,
            'paye' => (float) $items->sum('paye'),
            'nssf' => (float) $items->sum('nssf'),
            'shif' => (float) $items->sum('shif'),
            'housing_levy' => (float) $items->sum('housing_levy'),
            'pension_deductions' => (float) $items->sum('pension_deductions'),
            'other_deductions' => (float) $items->sum('other_deductions'),
            'loan_deductions' => (float) $items->sum('loan_deductions'),
            'advance_deductions' => (float) $items->sum('advance_deductions'),
            'total_deductions' => (float) $items->sum('total_deductions'),
            'net_pay' => (float) $items->sum('net_pay'),

            'employer_nssf' => $employerNssf,
            'employer_housing_levy' => $employerHousingLevy,
            'other_employer_contributions' => $otherEmployerContributions,
            'employer_contributions' => $employerContributions,

            'total_payroll_cost' => $storedPayrollCost > 0
                ? $storedPayrollCost
                : $grossPay + $employerContributions,
        ];
    }

    /**
     * Build visual payroll workflow.
     */
    private function buildWorkflow(?PayrollRun $payrollRun): array
    {
        $status = strtolower((string) ($payrollRun?->status ?? ''));

        $steps = [
            ['key' => 'draft', 'label' => 'Draft'],
            ['key' => 'processing', 'label' => 'Processing'],
            ['key' => 'reviewed', 'label' => 'Reviewed'],
            ['key' => 'approved', 'label' => 'Approved'],
            ['key' => 'posted', 'label' => 'Posted'],
        ];

        $rank = [
            'draft' => 1,
            'processing' => 2,
            'processed' => 2,
            'reviewed' => 3,
            'review' => 3,
            'approved' => 4,
            'posted' => 5,
            'paid' => 5,
            'closed' => 5,
        ];

        $currentRank = $rank[$status] ?? 0;

        return collect($steps)
            ->map(function (array $step, int $index) use ($currentRank) {
                $stepRank = $index + 1;
                $step['complete'] = $currentRank >= $stepRank;
                $step['current'] = $currentRank === $stepRank;

                return $step;
            })
            ->all();
    }

    /**
     * Convert a database status into a human-readable label.
     */
    private function statusLabel(
        mixed $status,
        string $fallback = 'Unknown'
    ): string {
        if (blank($status)) {
            return $fallback;
        }

        return match (strtolower((string) $status)) {
            'draft' => 'Draft',
            'processing' => 'Processing',
            'processed' => 'Processed',
            'review' => 'Under Review',
            'reviewed' => 'Reviewed',
            'approved' => 'Approved',
            'posted' => 'Posted',
            'paid' => 'Paid',
            'closed' => 'Closed',
            'cancelled', 'cancel' => 'Cancelled',
            default => ucfirst(str_replace(['_', '-'], ' ', (string) $status)),
        };
    }

    /**
     * Check whether a model exists and contains records.
     */
    private function hasModelData(string $model): bool
    {
        if (!class_exists($model)) {
            return false;
        }

        try {
            return $model::query()->exists();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Format a KSh amount for management messages.
     */
    private function money(float $amount): string
    {
        return 'KSh ' . number_format($amount, 2);
    }
}