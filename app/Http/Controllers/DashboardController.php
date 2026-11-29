<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Company;
use App\Models\Employee;
use App\Models\EmployeeSalaryStructure;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use App\Models\SalaryStructure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Display the Dieterai Payroll dashboard.
     *
     * Dashboard calculations are kept in the controller rather than
     * embedded in the Blade view.
     */
    public function index(): View
    {
        $today = now()->toDateString();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Company context
        |--------------------------------------------------------------------------
        |
        | Prefer the authenticated user's company. Fall back to an active
        | company for accounts that do not have a company assigned.
        |
        */

        $company = null;

        if ($user && !empty($user->company_id)) {
            $company = Company::query()
                ->whereKey($user->company_id)
                ->where('is_active', true)
                ->first();
        }

        if (!$company) {
            $company = Company::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->first();
        }

        $companyId = $company?->id;

        /*
        |--------------------------------------------------------------------------
        | Company-scoped query helpers
        |--------------------------------------------------------------------------
        |
        | Apply company_id filtering only to tables that actually have the
        | column. This supports installations with different existing schemas.
        |
        */

        $scopeCompany = function (
            Builder $query,
            string $table
        ) use ($companyId): Builder {
            if (
                $companyId !== null
                && Schema::hasColumn($table, 'company_id')
            ) {
                $query->where($table . '.company_id', $companyId);
            }

            return $query;
        };

        /*
        |--------------------------------------------------------------------------
        | Employee records
        |--------------------------------------------------------------------------
        |
        | This dashboard has no company selector, and existing employee records
        | may not yet have company_id assigned. Count the employee records
        | available in the system instead of hiding unassigned employees behind
        | the default company scope. Payroll runs and payroll totals remain
        | company-scoped below.
        |
        */

        $employeeQuery = Employee::query();

        $employeeIds = (clone $employeeQuery)
            ->select('id')
            ->pluck('id');

        /*
        |--------------------------------------------------------------------------
        | Workforce and salary structures
        |--------------------------------------------------------------------------
        */

        $totalEmployees = (clone $employeeQuery)->count();

        $activeEmployees = (clone $employeeQuery)
            ->where('status', 'active')
            ->count();

        $inactiveEmployees = max(
            $totalEmployees - $activeEmployees,
            0
        );

        $salaryStructureQuery = $scopeCompany(
            SalaryStructure::query(),
            (new SalaryStructure())->getTable()
        );

        $totalSalaryStructures = (clone $salaryStructureQuery)->count();

        $activeSalaryStructures = (clone $salaryStructureQuery)
            ->where('status', 'active')
            ->count();

        $assignmentQuery = EmployeeSalaryStructure::query()
            ->whereIn('employee_id', $employeeIds)
            ->where('status', 'active')
            ->whereDate('effective_from', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $today);
            });

        if (
            $companyId !== null
            && Schema::hasColumn(
                (new EmployeeSalaryStructure())->getTable(),
                'company_id'
            )
        ) {
            $assignmentQuery->where('company_id', $companyId);
        }

        $assignedEmployees = (clone $assignmentQuery)
            ->distinct()
            ->count('employee_id');

        $employeesWithoutSalaryStructure = max(
            $activeEmployees - $assignedEmployees,
            0
        );

        /*
        |--------------------------------------------------------------------------
        | Asset management dashboard
        |--------------------------------------------------------------------------
        |
        | Asset figures are strictly scoped to the authenticated user's
        | company. Unlike the payroll company context above, this section
        | never falls back to another active company.
        |
        */

        $assetCompanyId = $user?->company_id;

        $assetRecords = $assetCompanyId
            ? Asset::query()
                ->where('company_id', $assetCompanyId)
                ->get([
                    'id',
                    'current_value',
                    'total_quantity',
                    'available_quantity',
                    'assigned_quantity',
                    'maintenance_quantity',
                    'damaged_quantity',
                    'disposed_quantity',
                ])
            : collect();

        $totalAssetRecords = $assetRecords->count();

        $totalAssetQuantity = (int) $assetRecords->sum(
            fn ($asset) => (int) $asset->total_quantity
        );

        $availableAssetQuantity = (int) $assetRecords->sum(
            fn ($asset) => (int) $asset->available_quantity
        );

        $assignedAssetQuantity = (int) $assetRecords->sum(
            fn ($asset) => (int) $asset->assigned_quantity
        );

        $maintenanceAssetQuantity = (int) $assetRecords->sum(
            fn ($asset) => (int) $asset->maintenance_quantity
        );

        $damagedAssetQuantity = (int) $assetRecords->sum(
            fn ($asset) => (int) $asset->damaged_quantity
        );

        $disposedAssetQuantity = (int) $assetRecords->sum(
            fn ($asset) => (int) $asset->disposed_quantity
        );

        $totalAssetCurrentValue = (float) $assetRecords->sum(
            fn ($asset) => (float) $asset->total_current_value
        );

        $assetsRoute = Route::has('assets.index')
            ? route('assets.index')
            : null;

        /*
        |--------------------------------------------------------------------------
        | Payroll runs and periods
        |--------------------------------------------------------------------------
        */

        $periodTable = (new PayrollPeriod())->getTable();
        $runTable = (new PayrollRun())->getTable();

        $periodQuery = $scopeCompany(
            PayrollPeriod::query(),
            $periodTable
        );

        $periodIds = (clone $periodQuery)
            ->select('id')
            ->pluck('id');

        $runQuery = PayrollRun::query()
            ->with('payrollPeriod')
            ->orderByDesc('id');

        if (
            $companyId !== null
            && Schema::hasColumn($runTable, 'company_id')
        ) {
            $runQuery->where('company_id', $companyId);
        } elseif (
            $companyId !== null
            && Schema::hasColumn($periodTable, 'company_id')
        ) {
            // Use the linked company periods when runs lack company_id.
            $runQuery->whereIn('payroll_period_id', $periodIds);
        }

        $allRuns = $runQuery->get();

        $payrollRunCount = $allRuns->count();

        // Runs are newest first, so the first run for each period is latest.
        $runsByPeriod = $allRuns
            ->filter(fn ($run) => !empty($run->payroll_period_id))
            ->unique('payroll_period_id')
            ->values();

        $availablePeriods = $runsByPeriod
            ->filter(fn ($run) => $run->payrollPeriod !== null)
            ->sortByDesc(function ($run) {
                $date = $run->payrollPeriod?->start_date;

                return $date
                    ? Carbon::parse($date)->timestamp
                    : 0;
            })
            ->values();

        $requestedPeriodId = request()->query('period_id');

        $selectedRun = null;

        if ($requestedPeriodId !== null && $requestedPeriodId !== '') {
            $selectedRun = $runsByPeriod->first(
                fn ($run) =>
                    (string) $run->payroll_period_id
                    === (string) $requestedPeriodId
            );
        }

        // A missing or invalid selection falls back to the latest saved run.
        if (!$selectedRun) {
            $selectedRun = $allRuns->first();
        }

        $latestPayrollRun = $selectedRun;

        $currentPeriod = $latestPayrollRun?->payrollPeriod;

        /*
        |--------------------------------------------------------------------------
        | Payroll-run item snapshots
        |--------------------------------------------------------------------------
        |
        | Fetch the items for the selected run and year-to-date runs together.
        | The snapshot values are used rather than recalculating past payroll.
        |
        */

        $dashboardYear = $currentPeriod?->start_date
            ? (int) Carbon::parse($currentPeriod->start_date)->format('Y')
            : (int) now()->year;

        $yearRuns = $runsByPeriod
            ->filter(function ($run) use ($dashboardYear) {
                $date = $run->payrollPeriod?->start_date;

                return $date
                    && (int) Carbon::parse($date)->format('Y')
                        === $dashboardYear;
            })
            ->values();

        $itemRunIds = collect([$latestPayrollRun?->id])
            ->merge($yearRuns->pluck('id'))
            ->filter()
            ->unique()
            ->values();

        $itemsByRun = $itemRunIds->isEmpty()
            ? collect()
            : PayrollRunItem::query()
                ->whereIn('payroll_run_id', $itemRunIds)
                ->get()
                ->groupBy('payroll_run_id');

        $latestPayrollItems = $latestPayrollRun
            ? $itemsByRun->get($latestPayrollRun->id, collect())
            : collect();

        /*
        |--------------------------------------------------------------------------
        | Selected payroll totals
        |--------------------------------------------------------------------------
        */

        $grossPayroll = (float) $latestPayrollItems->sum('gross_pay');

        $totalDeductions = (float) $latestPayrollItems
            ->sum('total_deductions');

        $netPayroll = (float) $latestPayrollItems->sum('net_pay');

        $employerContributions = (float) $latestPayrollItems
            ->sum('total_employer_contributions');

        if ($employerContributions <= 0 && $latestPayrollRun) {
            $employerContributions = (float) (
                $latestPayrollRun->employer_contributions ?? 0
            );
        }

        if ($employerContributions <= 0) {
            $employerContributions = (float) $latestPayrollItems
                ->sum('employer_contributions');
        }

        $employerCost = (float) $latestPayrollItems
            ->sum('total_payroll_cost');

        if ($employerCost <= 0 && $grossPayroll > 0) {
            $employerCost = $grossPayroll + $employerContributions;
        }

        $payrollStatus = strtolower(
            (string) ($latestPayrollRun?->status ?? '')
        );

        $payrollStatusLabel = $latestPayrollRun
            ? ucwords(str_replace(['_', '-'], ' ', $payrollStatus))
            : 'No payroll run';

        $currentPeriodLabel = $currentPeriod?->name
            ?? $currentPeriod?->period_name
            ?? $currentPeriod?->label
            ?? ($currentPeriod?->start_date
                ? Carbon::parse($currentPeriod->start_date)->format('F Y')
                : ($latestPayrollRun
                    ? 'Payroll run #' . $latestPayrollRun->id
                    : 'No payroll period'));

        /*
        |--------------------------------------------------------------------------
        | Deduction breakdown
        |--------------------------------------------------------------------------
        */

        $sumPayrollAttribute = function (
            $items,
            array $attributes
        ): float {
            foreach ($attributes as $attribute) {
                $value = (float) $items->sum(
                    fn ($item) => (float) (
                        $item->getAttribute($attribute) ?? 0
                    )
                );

                if ($value > 0) {
                    return $value;
                }
            }

            return 0.0;
        };

        $payeDeductions = $sumPayrollAttribute(
            $latestPayrollItems,
            ['paye', 'paye_amount', 'paye_deduction']
        );

        $nssfDeductions = $sumPayrollAttribute(
            $latestPayrollItems,
            [
                'nssf',
                'nssf_employee',
                'nssf_employee_contribution',
                'nssf_deduction',
            ]
        );

        $shifDeductions = $sumPayrollAttribute(
            $latestPayrollItems,
            ['shif', 'shif_amount', 'shif_deduction']
        );

        $housingLevyDeductions = $sumPayrollAttribute(
            $latestPayrollItems,
            [
                'housing_levy',
                'housing_levy_amount',
                'housing_levy_employee',
                'housing_levy_deduction',
            ]
        );

        $helbDeductions = $sumPayrollAttribute(
            $latestPayrollItems,
            [
                'helb',
                'helb_amount',
                'helb_deduction',
                'helb_repayment',
            ]
        );

        $pensionDeductions = $sumPayrollAttribute(
            $latestPayrollItems,
            [
                'pension',
                'pension_amount',
                'employee_pension',
                'employee_pension_contribution',
                'pension_deduction',
            ]
        );

        $identifiedDeductions = $payeDeductions
            + $nssfDeductions
            + $shifDeductions
            + $housingLevyDeductions
            + $helbDeductions
            + $pensionDeductions;

        $otherDeductions = max(
            $totalDeductions - $identifiedDeductions,
            0
        );

        $deductionBreakdown = [
            [
                'key' => 'paye',
                'label' => 'PAYE',
                'amount' => $payeDeductions,
                'class' => 'paye',
                'color' => '#0d4154',
            ],
            [
                'key' => 'nssf',
                'label' => 'NSSF',
                'amount' => $nssfDeductions,
                'class' => 'nssf',
                'color' => '#24758d',
            ],
            [
                'key' => 'shif',
                'label' => 'SHIF',
                'amount' => $shifDeductions,
                'class' => 'shif',
                'color' => '#2f8f83',
            ],
            [
                'key' => 'housing',
                'label' => 'Housing Levy',
                'amount' => $housingLevyDeductions,
                'class' => 'housing',
                'color' => '#b17b18',
            ],
            [
                'key' => 'helb',
                'label' => 'HELB',
                'amount' => $helbDeductions,
                'class' => 'helb',
                'color' => '#8a5a9f',
            ],
            [
                'key' => 'pension',
                'label' => 'Pension',
                'amount' => $pensionDeductions,
                'class' => 'pension',
                'color' => '#4d7091',
            ],
            [
                'key' => 'other',
                'label' => 'Other Deductions',
                'amount' => $otherDeductions,
                'class' => 'other',
                'color' => '#8b989d',
            ],
        ];

        $deductionChartData = collect($deductionBreakdown)
            ->filter(fn ($item) => (float) $item['amount'] > 0)
            ->values();

        $deductionChartTotal = (float) $deductionChartData->sum('amount');

        if ($deductionChartTotal <= 0 && $totalDeductions > 0) {
            $deductionChartData = collect([[
                'key' => 'other',
                'label' => 'Other Deductions',
                'amount' => $totalDeductions,
                'class' => 'other',
                'color' => '#8b989d',
            ]]);

            $deductionChartTotal = $totalDeductions;
        }

        $donutRadius = 82;
        $donutCircumference = 2 * pi() * $donutRadius;
        $donutOffset = 0;
        $donutSegments = [];

        foreach ($deductionChartData as $deduction) {
            $amount = (float) $deduction['amount'];

            if ($amount <= 0 || $deductionChartTotal <= 0) {
                continue;
            }

            $percentage = ($amount / $deductionChartTotal) * 100;
            $dashLength = ($percentage / 100) * $donutCircumference;

            $donutSegments[] = [
                'key' => $deduction['key'],
                'label' => $deduction['label'],
                'amount' => $amount,
                'class' => $deduction['class'],
                'color' => $deduction['color'],
                'percentage' => $percentage,
                'dasharray' => max($dashLength - 2, 0)
                    . ' ' . $donutCircumference,
                'dashoffset' => -$donutOffset,
            ];

            $donutOffset += $dashLength;
        }

        /*
        |--------------------------------------------------------------------------
        | Year-to-date totals and monthly chart
        |--------------------------------------------------------------------------
        */

        $ytdGross = 0.0;
        $ytdDeductions = 0.0;
        $ytdNet = 0.0;
        $ytdEmployerContributions = 0.0;
        $ytdEmployerCost = 0.0;

        $monthlyPayroll = collect();

        for ($month = 1; $month <= 12; $month++) {
            $monthlyPayroll->put($month, [
                'month' => $month,
                'label' => Carbon::create(
                    $dashboardYear,
                    $month,
                    1
                )->format('M'),
                'gross' => 0.0,
                'net' => 0.0,
            ]);
        }

        foreach ($yearRuns as $yearRun) {
            $date = $yearRun->payrollPeriod?->start_date;

            if (!$date) {
                continue;
            }

            $month = (int) Carbon::parse($date)->format('n');

            $items = $itemsByRun->get($yearRun->id, collect());

            $runGross = (float) $items->sum('gross_pay');
            $runDeductions = (float) $items->sum('total_deductions');
            $runNet = (float) $items->sum('net_pay');

            $ytdGross += $runGross;
            $ytdDeductions += $runDeductions;
            $ytdNet += $runNet;

            $runEmployerContributions = (float) $items
                ->sum('total_employer_contributions');

            if ($runEmployerContributions <= 0) {
                $runEmployerContributions = (float) (
                    $yearRun->employer_contributions ?? 0
                );
            }

            if ($runEmployerContributions <= 0) {
                $runEmployerContributions = (float) $items
                    ->sum('employer_contributions');
            }

            $ytdEmployerContributions += $runEmployerContributions;

            $runEmployerCost = (float) $items->sum('total_payroll_cost');

            if ($runEmployerCost <= 0) {
                $runEmployerCost = $runGross + $runEmployerContributions;
            }

            $ytdEmployerCost += $runEmployerCost;

            $monthData = $monthlyPayroll->get($month);

            $monthData['gross'] += $runGross;
            $monthData['net'] += $runNet;

            $monthlyPayroll->put($month, $monthData);
        }

        $monthlyPayroll = $monthlyPayroll->values();

        $chartMax = max(
            (float) $monthlyPayroll->max('gross'),
            1
        );

        /*
        |--------------------------------------------------------------------------
        | Company setup readiness
        |--------------------------------------------------------------------------
        */

        $companyChecks = [
            filled($company?->name),
            filled($company?->kra_pin),
            filled($company?->nssf_employer_number),
            filled($company?->sha_employer_number),
            filled($company?->nita_employer_number),
            filled($company?->email) || filled($company?->phone),
            filled($company?->payroll_frequency),
            filled($company?->payslip_prefix),
        ];

        $companyCompleted = collect($companyChecks)
            ->filter()
            ->count();

        $companySetupTotal = count($companyChecks);

        $companySetupPercentage = $companySetupTotal > 0
            ? (int) round(
                ($companyCompleted / $companySetupTotal) * 100
            )
            : 0;

        $attentionCount = 0;

        if ($companySetupPercentage < 100) {
            $attentionCount++;
        }

        if ($activeEmployees <= 0) {
            $attentionCount++;
        }

        if ($employeesWithoutSalaryStructure > 0) {
            $attentionCount++;
        }

        if ($payrollRunCount === 0) {
            $attentionCount++;
        }

        /*
        |--------------------------------------------------------------------------
        | Payroll workflow
        |--------------------------------------------------------------------------
        */

        $workflowMap = [
            'draft' => 1,
            'processing' => 2,
            'calculated' => 2,
            'processed' => 2,
            'reviewed' => 3,
            'review' => 3,
            'approved' => 4,
            'approval' => 4,
            'posted' => 5,
            'completed' => 5,
            'complete' => 5,
            'paid' => 5,
            'closed' => 5,
        ];

        $currentWorkflowStep = !$latestPayrollRun
            ? 1
            : ($workflowMap[$payrollStatus] ?? 2);

        $workflowSteps = [
            1 => [
                'title' => 'Payroll Period',
                'description' => 'Define the period to process.',
            ],
            2 => [
                'title' => 'Processing',
                'description' => 'Calculate salaries and deductions.',
            ],
            3 => [
                'title' => 'Review',
                'description' => 'Validate payroll calculations.',
            ],
            4 => [
                'title' => 'Approval',
                'description' => 'Approve payroll for posting.',
            ],
            5 => [
                'title' => 'Posted',
                'description' => 'Finalize payroll and payslips.',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Optional dashboard routes
        |--------------------------------------------------------------------------
        |
        | Resolve routes only when registered. Missing optional routes will
        | display the appropriate unavailable state in the dashboard.
        |
        */

        $routeOrNull = function (array $names): ?string {
            foreach ($names as $name) {
                if (Route::has($name)) {
                    return route($name);
                }
            }

            return null;
        };

        $companyRoute = $routeOrNull([
            'companies.index',
            'companies.show',
            'companies.edit',
        ]);

        $employeeRoute = $routeOrNull([
            'employees.index',
        ]);

        $salaryStructureRoute = $routeOrNull([
            'salary-structures.index',
        ]);

        $payrollPeriodRoute = $routeOrNull([
            'payroll-periods.index',
        ]);

        $payrollRunRoute = $routeOrNull([
            'payroll-runs.index',
        ]);

        $payslipRoute = $routeOrNull([
            'payslips.index',
        ]);

        $statutoryReturnsRoute = $routeOrNull([
            'statutory-returns.index',
        ]);

        $payrollRegisterRoute = $routeOrNull([
            'reports.payroll-register.index',
            'reports.payroll-register',
        ]);

        $salaryReportRoute = $routeOrNull([
            'reports.salary.index',
            'reports.salary-report.index',
            'reports.salary',
        ]);

        $deductionReportRoute = $routeOrNull([
            'reports.deductions.index',
            'reports.deduction.index',
            'reports.deductions',
        ]);

        $employerCostRoute = $routeOrNull([
            'reports.employer-cost.index',
            'reports.employer-cost',
        ]);

        $statutoryReportRoute = $routeOrNull([
            'reports.statutory.index',
            'reports.statutory',
        ]);

        $payrollHistoryRoute = $routeOrNull([
            'reports.payroll-history.index',
            'reports.payroll-history',
        ]);

        $statutoryModules = [
            [
                'name' => 'PAYE',
                'route' => $routeOrNull(['paye-tax-bands.index']),
                'description' => 'Income tax bands and relief calculations.',
            ],
            [
                'name' => 'NSSF',
                'route' => $routeOrNull(['nssf-rates.index']),
                'description' => 'Social security contribution configuration.',
            ],
            [
                'name' => 'SHIF',
                'route' => $routeOrNull([
                    'shif.index',
                    'shif-rates.index',
                ]),
                'description' => 'Social health insurance deductions.',
            ],
            [
                'name' => 'Housing Levy',
                'route' => $routeOrNull([
                    'housing-levies.index',
                    'housing-levy.index',
                ]),
                'description' => 'Affordable housing levy configuration.',
            ],
            [
                'name' => 'NITA',
                'route' => $routeOrNull(['nita-rates.index']),
                'description' => 'Training levy configuration.',
            ],
            [
                'name' => 'Pension',
                'route' => $routeOrNull(['pension-schemes.index']),
                'description' => 'Employee and employer pension schemes.',
            ],
            [
                'name' => 'HELB',
                'route' => $routeOrNull(['helb-deductions.index']),
                'description' => 'HELB repayment and deduction records.',
            ],
        ];

        $money = fn ($amount) =>
            'KSh ' . number_format((float) $amount, 2);

        /*
        |--------------------------------------------------------------------------
        | Render dashboard
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(
            'company',

            // Asset management dashboard figures.
            'totalAssetRecords',
            'totalAssetQuantity',
            'availableAssetQuantity',
            'assignedAssetQuantity',
            'maintenanceAssetQuantity',
            'damagedAssetQuantity',
            'disposedAssetQuantity',
            'totalAssetCurrentValue',
            'assetsRoute',

            // Workforce and salary structures.
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',
            'totalSalaryStructures',
            'activeSalaryStructures',
            'assignedEmployees',
            'employeesWithoutSalaryStructure',

            // Payroll runs and periods.
            'allRuns',
            'payrollRunCount',
            'runsByPeriod',
            'availablePeriods',
            'latestPayrollRun',
            'latestPayrollItems',

            // Payroll totals.
            'grossPayroll',
            'totalDeductions',
            'netPayroll',
            'employerContributions',
            'employerCost',
            'payrollStatus',
            'payrollStatusLabel',
            'currentPeriod',
            'currentPeriodLabel',

            // Deduction figures and chart.
            'payeDeductions',
            'nssfDeductions',
            'shifDeductions',
            'housingLevyDeductions',
            'helbDeductions',
            'pensionDeductions',
            'otherDeductions',
            'deductionBreakdown',
            'deductionChartData',
            'deductionChartTotal',
            'donutRadius',
            'donutCircumference',
            'donutSegments',

            // Year-to-date and monthly payroll.
            'dashboardYear',
            'yearRuns',
            'ytdGross',
            'ytdDeductions',
            'ytdNet',
            'ytdEmployerContributions',
            'ytdEmployerCost',
            'monthlyPayroll',
            'chartMax',

            // Company setup.
            'companyChecks',
            'companyCompleted',
            'companySetupTotal',
            'companySetupPercentage',
            'attentionCount',

            // Payroll workflow.
            'currentWorkflowStep',
            'workflowSteps',

            // Dashboard routes.
            'companyRoute',
            'employeeRoute',
            'salaryStructureRoute',
            'payrollPeriodRoute',
            'payrollRunRoute',
            'payslipRoute',
            'statutoryReturnsRoute',
            'payrollRegisterRoute',
            'salaryReportRoute',
            'deductionReportRoute',
            'employerCostRoute',
            'statutoryReportRoute',
            'payrollHistoryRoute',
            'statutoryModules',

            // Currency formatter.
            'money'
        ));
    }
}
