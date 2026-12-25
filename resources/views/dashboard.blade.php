<x-app-layout title="Dashboard" pageTitle="Dashboard">

    @php
        $hour = now('Africa/Nairobi')->hour;

        $greeting = match (true) {
            $hour >= 5 && $hour < 12 => 'Goods morning',
            $hour >= 12 && $hour < 17 => 'Goods afternoon',
            $hour >= 17 && $hour < 21 => 'Good evening',
            default => 'Good night',
        };
    @endphp

    <div class="kp-dashboard">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-eyebrow">PAYROLL CONTROL CENTRE</div>
                <h1>{{ $greeting }}, {{ auth()->user()->name ?? 'there' }}</h1>
                <p>Monitor your workforce, payroll, statutory obligations and salary operations from one place.</p>
            </div>

            <div class="kp-header-date">
                <span class="kp-date-icon">◷</span>
                <div>
                    <strong>{{ now('Africa/Nairobi')->format('l, d F Y') }}</strong>
                    <small>{{ $currentPeriodLabel }}</small>
                </div>
            </div>
        </div>

        {{-- COMPANY READINESS --}}
        <section class="kp-command-card">
            <div class="kp-command-main">
                <div class="kp-command-icon">⌂</div>
                <div>
                    <div class="kp-command-label">PAYROLL MANAGEMENT</div>
                    <h2>{{ $company?->name ?? 'Company setup required' }}</h2>
                    <p>
                        {{ $company
                            ? 'Your payroll environment is connected and ready for workforce and payroll management.'
                            : 'Create your company profile before processing payroll.' }}
                    </p>
                </div>
            </div>

            <div class="kp-command-side">
                <div class="kp-readiness">
                    <span>Company setup</span>
                    <strong>{{ $companySetupPercentage }}%</strong>
                </div>
                <div class="kp-progress">
                    <span style="width: {{ $companySetupPercentage }}%;"></span>
                </div>
                @if($companyRoute)
                    <a href="{{ $companyRoute }}" class="kp-command-link">
                        Manage company <span>→</span>
                    </a>
                @endif
            </div>
        </section>

        {{-- PAYROLL PERIOD SELECTOR --}}
        <section class="kp-period-toolbar">
            <div>
                <span class="kp-panel-eyebrow">PAYROLL PERIOD</span>
                <h2>Dashboard figures</h2>
                <p>Select a period to review its saved payroll run and snapshot totals.</p>
            </div>

            <form method="GET" action="{{ url()->current() }}" class="kp-period-form">
                <label for="dashboard-period">Select month / period</label>

                <select id="dashboard-period" name="period_id" onchange="this.form.submit()">
                    @if($availablePeriods->isEmpty())
                        <option value="">No payroll periods with runs</option>
                    @else
                        @foreach($availablePeriods as $periodRun)
                            @php
                                $optionPeriod = $periodRun->payrollPeriod;

                                $optionLabel = $optionPeriod?->name
                                    ?? $optionPeriod?->period_name
                                    ?? $optionPeriod?->label
                                    ?? ($optionPeriod?->start_date
                                        ? \Illuminate\Support\Carbon::parse($optionPeriod->start_date)->format('F Y')
                                        : 'Payroll run #' . $periodRun->id);
                            @endphp

                            <option
                                value="{{ $periodRun->payroll_period_id }}"
                                @selected(
                                    (string) ($latestPayrollRun?->payroll_period_id ?? '')
                                    === (string) $periodRun->payroll_period_id
                                )
                            >
                                {{ $optionLabel }} —
                                {{ ucwords(str_replace(['_', '-'], ' ', (string) $periodRun->status)) }}
                            </option>
                        @endforeach
                    @endif
                </select>

                <noscript>
                    <button type="submit" class="kp-outline-btn">Apply</button>
                </noscript>
            </form>
        </section>

        {{-- OVERVIEW --}}
        <div class="kp-section-heading">
            <div>
                <span>OVERVIEW</span>
                <h2>Payroll at a glance</h2>
            </div>
            <small>
                {{ $latestPayrollRun
                    ? 'Selected run: ' . $payrollStatusLabel
                    : 'No payroll run has been processed yet' }}
            </small>
        </div>

        <section class="kp-metrics-grid">
            <div class="kp-metric-card workforce">
                <div class="kp-metric-top">
                    <div class="kp-metric-icon employees">♙</div>
                    <span class="kp-metric-badge">Workforce</span>
                </div>
                <div class="kp-metric-value kp-value-employees">
                    {{ number_format($activeEmployees) }}
                </div>
                <div class="kp-metric-title">Active Employees</div>
                <div class="kp-metric-foot">
                    {{ number_format($totalEmployees) }}
                    total employee{{ $totalEmployees === 1 ? ' record' : ' records' }}
                </div>
            </div>

            <div class="kp-metric-card gross">
                <div class="kp-metric-top">
                    <div class="kp-metric-icon gross">KSh</div>
                    <span class="kp-metric-badge">Gross</span>
                </div>
                <div class="kp-metric-value kp-value-gross">{{ $money($grossPayroll) }}</div>
                <div class="kp-metric-title">Gross Payroll</div>
                <div class="kp-metric-foot">
                    {{ $latestPayrollRun ? $payrollStatusLabel : 'Awaiting first payroll run' }}
                </div>
            </div>

            <div class="kp-metric-card deductions">
                <div class="kp-metric-top">
                    <div class="kp-metric-icon deductions">−</div>
                    <span class="kp-metric-badge">Statutory</span>
                </div>
                <div class="kp-metric-value kp-value-deductions">{{ $money($totalDeductions) }}</div>
                <div class="kp-metric-title">Total Deductions</div>
                <div class="kp-metric-foot">PAYE, NSSF, SHIF and other deductions</div>
            </div>

            <div class="kp-metric-card net">
                <div class="kp-metric-top">
                    <div class="kp-metric-icon net">✓</div>
                    <span class="kp-metric-badge">Net Pay</span>
                </div>
                <div class="kp-metric-value kp-value-net">{{ $money($netPayroll) }}</div>
                <div class="kp-metric-title">Net Salaries</div>
                <div class="kp-metric-foot">Amount payable to employees</div>
            </div>
        </section>

        {{-- EMPLOYER COST --}}
        <section class="kp-payroll-summary-grid">
            <div class="kp-payroll-summary-card employer-contributions">
                <div class="kp-summary-icon">EC</div>
                <div class="kp-summary-content">
                    <span>Employer Contributions</span>
                    <strong>{{ $money($employerContributions) }}</strong>
                    <small>Employer statutory contributions</small>
                </div>
            </div>

            <div class="kp-payroll-summary-card employer-cost">
                <div class="kp-summary-icon">TC</div>
                <div class="kp-summary-content">
                    <span>Employer Cost</span>
                    <strong>{{ $money($employerCost) }}</strong>
                    <small>Gross payroll plus employer contributions</small>
                </div>
            </div>
        </section>

        {{-- YEAR-TO-DATE --}}
        <section class="kp-ytd-panel kp-panel">
            <div class="kp-panel-header">
                <div>
                    <span class="kp-panel-eyebrow">YEAR-TO-DATE · {{ $dashboardYear }}</span>
                    <h2>Annual payroll totals</h2>
                    <p>Totals from saved payroll-run snapshots, with one run per payroll period.</p>
                </div>
                @if($payrollHistoryRoute)
                    <a href="{{ $payrollHistoryRoute }}" class="kp-outline-btn">Payroll history</a>
                @endif
            </div>

            <div class="kp-ytd-grid">
                <div>
                    <span>Gross payroll</span>
                    <strong>{{ $money($ytdGross) }}</strong>
                </div>
                <div>
                    <span>Total deductions</span>
                    <strong>{{ $money($ytdDeductions) }}</strong>
                </div>
                <div>
                    <span>Net salaries</span>
                    <strong>{{ $money($ytdNet) }}</strong>
                </div>
                <div>
                    <span>Employer contributions</span>
                    <strong>{{ $money($ytdEmployerContributions) }}</strong>
                </div>
                <div>
                    <span>Total employer cost</span>
                    <strong>{{ $money($ytdEmployerCost) }}</strong>
                </div>
            </div>
        </section>

        {{-- MONTHLY HISTORY --}}
        <section class="kp-panel kp-history-panel">
            <div class="kp-panel-header">
                <div>
                    <span class="kp-panel-eyebrow">MONTHLY PAYROLL HISTORY</span>
                    <h2>Gross payroll by month</h2>
                    <p>Calendar-year view for {{ $dashboardYear }}. Each payroll period is counted once.</p>
                </div>

                <div class="kp-chart-legend">
                    <span><i class="gross-dot"></i> Gross payroll</span>
                    <span><i class="net-dot"></i> Net salaries</span>
                </div>
            </div>

            <div
                class="kp-month-chart"
                role="img"
                aria-label="Monthly gross payroll and net salary chart for {{ $dashboardYear }}"
            >
                @foreach($monthlyPayroll as $monthData)
                    @php
                        $grossHeight = min(100, ((float) $monthData['gross'] / $chartMax) * 100);
                        $netHeight = min(100, ((float) $monthData['net'] / $chartMax) * 100);
                    @endphp

                    <div class="kp-month-column">
                        <div class="kp-month-bars">
                            <div
                                class="kp-month-bar gross-bar"
                                style="height: {{ $grossHeight }}%;"
                                title="Gross: {{ $money($monthData['gross']) }}"
                            ></div>
                            <div
                                class="kp-month-bar net-bar"
                                style="height: {{ $netHeight }}%;"
                                title="Net: {{ $money($monthData['net']) }}"
                            ></div>
                        </div>
                        <span>{{ $monthData['label'] }}</span>
                    </div>
                @endforeach
            </div>

            @if($yearRuns->isEmpty())
                <p class="kp-chart-empty">
                    No payroll runs are linked to periods in {{ $dashboardYear }} yet.
                </p>
            @endif
        </section>

        {{-- DEDUCTION BREAKDOWN --}}
        <section class="kp-deduction-panel">
            <div class="kp-deduction-header">
                <div class="kp-deduction-heading">
                    <div class="kp-deduction-main-icon">%</div>
                    <div>
                        <span class="kp-panel-eyebrow">STATUTORY / EMPLOYEE DEDUCTIONS</span>
                        <h2>Deduction breakdown</h2>
                        <p>Distribution of employee deductions for the selected payroll run.</p>
                    </div>
                </div>

                <div class="kp-deduction-total">
                    <span>Total deductions</span>
                    <strong>{{ $money($totalDeductions) }}</strong>
                    <small>{{ $latestPayrollRun ? $payrollStatusLabel : 'No payroll processed' }}</small>
                </div>
            </div>

            @if(!$latestPayrollRun || $totalDeductions <= 0)
                <div class="kp-deduction-empty">
                    <div class="kp-deduction-empty-icon">%</div>
                    <div>
                        <strong>No deduction data available</strong>
                        <p>
                            Process a payroll run to see PAYE, NSSF, SHIF, Housing Levy,
                            HELB and other employee deductions.
                        </p>
                    </div>
                </div>
            @else
                <div class="kp-deduction-content">
                    <div class="kp-donut-area">
                        <div class="kp-donut-wrapper">
                            <svg
                                class="kp-donut-svg"
                                viewBox="0 0 220 220"
                                role="img"
                                aria-label="Employee deduction distribution"
                            >
                                <circle
                                    cx="110"
                                    cy="110"
                                    r="{{ $donutRadius }}"
                                    class="kp-donut-track"
                                />

                                @foreach($donutSegments as $segment)
                                    <circle
                                        cx="110"
                                        cy="110"
                                        r="{{ $donutRadius }}"
                                        class="kp-donut-segment"
                                        fill="none"
                                        stroke="{{ $segment['color'] }}"
                                        stroke-dasharray="{{ $segment['dasharray'] }}"
                                        stroke-dashoffset="{{ $segment['dashoffset'] }}"
                                    />
                                @endforeach
                            </svg>

                            <div class="kp-donut-inner">
                                <strong>{{ $money($totalDeductions) }}</strong>
                                <span>Employee deductions</span>
                            </div>
                        </div>
                    </div>

                    <div class="kp-deduction-list">
                        @foreach($deductionBreakdown as $deduction)
                            @php
                                $amount = (float) $deduction['amount'];
                                $percentage = $deductionChartTotal > 0
                                    ? ($amount / $deductionChartTotal) * 100
                                    : 0;
                            @endphp

                            <div class="kp-deduction-row">
                                <div class="kp-deduction-label">
                                    <span class="kp-deduction-dot {{ $deduction['class'] }}"></span>
                                    <div>
                                        <strong>{{ $deduction['label'] }}</strong>
                                        <small>{{ number_format($percentage, 1) }}%</small>
                                    </div>
                                </div>

                                <strong class="kp-deduction-amount {{ $deduction['class'] }}">
                                    {{ $money($amount) }}
                                </strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- PAYROLL WORKFLOW --}}
        <section class="kp-panel kp-workflow-panel">
            <div class="kp-panel-header">
                <div>
                    <span class="kp-panel-eyebrow">PAYROLL WORKFLOW</span>
                    <h2>{{ $payrollStatusLabel }}</h2>
                    <p>
                        {{ $latestPayrollRun
                            ? 'The selected payroll run status is reflected below.'
                            : 'Start by defining a payroll period and processing employee salaries.' }}
                    </p>
                </div>

                @if($payrollRunRoute && $latestPayrollRun)
                    <a href="{{ $payrollRunRoute }}" class="kp-outline-btn">View payroll runs</a>
                @elseif($payrollPeriodRoute)
                    <a href="{{ $payrollPeriodRoute }}" class="kp-outline-btn">Start payroll</a>
                @endif
            </div>

            <div class="kp-workflow">
                @foreach($workflowSteps as $number => $step)
                    @php
                        $workflowClass = $number < $currentWorkflowStep
                            ? 'completed'
                            : ($number === $currentWorkflowStep ? 'active' : '');
                    @endphp

                    <div class="kp-workflow-step {{ $workflowClass }}">
                        <div class="kp-workflow-number">
                            {{ $number < $currentWorkflowStep ? '✓' : $number }}
                        </div>
                        <div class="kp-workflow-content">
                            <strong>{{ $step['title'] }}</strong>
                            <span>{{ $step['description'] }}</span>
                        </div>
                    </div>

                    @if(!$loop->last)
                        <div class="kp-workflow-line"></div>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- ATTENTION REQUIRED AND QUICK ACTIONS --}}
        <div class="kp-dashboard-grid">
            <section class="kp-panel">
                <div class="kp-panel-header">
                    <div>
                        <span class="kp-panel-eyebrow">MANAGEMENT CONTROL</span>
                        <h2>Attention required</h2>
                    </div>
                    <span class="kp-attention-count">{{ $attentionCount }}</span>
                </div>

                <div class="kp-attention-list">
                    <div class="kp-attention-row">
                        <div class="kp-attention-icon {{ $companySetupPercentage === 100 ? 'success' : 'warning' }}">
                            {{ $companySetupPercentage === 100 ? '✓' : '!' }}
                        </div>
                        <div class="kp-attention-content">
                            <strong>Company profile</strong>
                            <span>
                                {{ $companySetupPercentage === 100
                                    ? 'Company setup is complete.'
                                    : 'Some company payroll details are incomplete.' }}
                            </span>
                        </div>
                        @if($companyRoute)
                            <a href="{{ $companyRoute }}" aria-label="Manage company profile">→</a>
                        @endif
                    </div>

                    <div class="kp-attention-row">
                        <div class="kp-attention-icon {{ $activeEmployees > 0 ? 'success' : 'warning' }}">
                            {{ $activeEmployees > 0 ? '✓' : '!' }}
                        </div>
                        <div class="kp-attention-content">
                            <strong>Employee records</strong>
                            <span>
                                {{ $activeEmployees > 0
                                    ? number_format($activeEmployees) . ' active employee(s) available for payroll.'
                                    : 'Add active employees before processing payroll.' }}
                            </span>
                        </div>
                        @if($employeeRoute)
                            <a href="{{ $employeeRoute }}" aria-label="Manage employees">→</a>
                        @endif
                    </div>

                    <div class="kp-attention-row">
                        <div class="kp-attention-icon {{ $employeesWithoutSalaryStructure === 0 && $activeSalaryStructures > 0 ? 'success' : 'warning' }}">
                            {{ $employeesWithoutSalaryStructure === 0 && $activeSalaryStructures > 0 ? '✓' : '!' }}
                        </div>
                        <div class="kp-attention-content">
                            <strong>Salary structures</strong>
                            <span>
                                @if($employeesWithoutSalaryStructure > 0)
                                    {{ number_format($employeesWithoutSalaryStructure) }}
                                    active employee(s) have no active salary structure.
                                @elseif($activeSalaryStructures > 0)
                                    Salary structures are available for payroll.
                                @else
                                    Create a salary structure before payroll processing.
                                @endif
                            </span>
                        </div>
                        @if($salaryStructureRoute)
                            <a href="{{ $salaryStructureRoute }}" aria-label="Manage salary structures">→</a>
                        @endif
                    </div>

                    <div class="kp-attention-row">
                        <div class="kp-attention-icon {{ $payrollRunCount > 0 ? 'success' : 'warning' }}">
                            {{ $payrollRunCount > 0 ? '✓' : '!' }}
                        </div>
                        <div class="kp-attention-content">
                            <strong>Payroll processing</strong>
                            <span>
                                {{ $payrollRunCount > 0
                                    ? 'Selected payroll is ' . $payrollStatusLabel . '.'
                                    : 'No payroll run has been created yet.' }}
                            </span>
                        </div>
                        @if($payrollRunRoute)
                            <a href="{{ $payrollRunRoute }}" aria-label="View payroll runs">→</a>
                        @elseif($payrollPeriodRoute)
                            <a href="{{ $payrollPeriodRoute }}" aria-label="Manage payroll periods">→</a>
                        @endif
                    </div>
                </div>
            </section>

            <section class="kp-panel">
                <div class="kp-panel-header">
                    <div>
                        <span class="kp-panel-eyebrow">QUICK ACTIONS</span>
                        <h2>Get things done</h2>
                    </div>
                </div>

                <div class="kp-quick-actions">
                    @if($employeeRoute)
                        <a href="{{ $employeeRoute }}" class="kp-action-card employees">
                            <span class="kp-action-icon">♙</span>
                            <span>
                                <strong>Employees</strong>
                                <small>Manage employee records</small>
                            </span>
                            <b>→</b>
                        </a>
                    @endif

                    @if($salaryStructureRoute)
                        <a href="{{ $salaryStructureRoute }}" class="kp-action-card salary">
                            <span class="kp-action-icon">$</span>
                            <span>
                                <strong>Salary Structures</strong>
                                <small>Manage salary structures</small>
                            </span>
                            <b>→</b>
                        </a>
                    @endif

                    @if($payrollPeriodRoute)
                        <a href="{{ $payrollPeriodRoute }}" class="kp-action-card period">
                            <span class="kp-action-icon">◷</span>
                            <span>
                                <strong>Payroll Periods</strong>
                                <small>Open or manage payroll periods</small>
                            </span>
                            <b>→</b>
                        </a>
                    @endif

                    @if($payslipRoute)
                        <a href="{{ $payslipRoute }}" class="kp-action-card payslips">
                            <span class="kp-action-icon">▤</span>
                            <span>
                                <strong>Payslips</strong>
                                <small>View employee payslips</small>
                            </span>
                            <b>→</b>
                        </a>
                    @endif
                </div>
            </section>
        </div>

        {{-- ASSET MANAGEMENT OVERVIEW --}}
        @if($assetsRoute)
            <section class="kp-panel kp-assets-panel">
                <div class="kp-panel-header">
                    <div>
                        <span class="kp-panel-eyebrow">ASSET MANAGEMENT</span>
                        <h2>Company asset register</h2>
                        <p>
                            Monitor company assets, their availability, allocation,
                            maintenance and current value.
                        </p>
                    </div>

                    <a href="{{ $assetsRoute }}" class="kp-outline-btn">
                        Open asset register
                    </a>
                </div>

                <div class="kp-assets-summary">
                    <div class="kp-assets-value-card">
                        <div class="kp-assets-value-icon">KSh</div>
                        <div>
                            <span>Total current asset value</span>
                            <strong>{{ $money($totalAssetCurrentValue) }}</strong>
                            <small>
                                {{ number_format($totalAssetRecords) }}
                                registered asset record(s)
                            </small>
                        </div>
                    </div>

                    <div class="kp-assets-quantity-card">
                        <span>Total asset quantity</span>
                        <strong>{{ number_format($totalAssetQuantity) }}</strong>
                        <small>Units recorded in the asset register</small>
                    </div>
                </div>

                <div class="kp-assets-grid">
                    <div class="kp-asset-stat available">
                        <div class="kp-asset-stat-top">
                            <span class="kp-asset-stat-icon">✓</span>
                            <span>Available</span>
                        </div>
                        <strong>{{ number_format($availableAssetQuantity) }}</strong>
                        <small>Units available for assignment</small>
                    </div>

                    <div class="kp-asset-stat assigned">
                        <div class="kp-asset-stat-top">
                            <span class="kp-asset-stat-icon">↗</span>
                            <span>Assigned</span>
                        </div>
                        <strong>{{ number_format($assignedAssetQuantity) }}</strong>
                        <small>Units assigned to employees</small>
                    </div>

                    <div class="kp-asset-stat maintenance">
                        <div class="kp-asset-stat-top">
                            <span class="kp-asset-stat-icon">⚙</span>
                            <span>Maintenance</span>
                        </div>
                        <strong>{{ number_format($maintenanceAssetQuantity) }}</strong>
                        <small>Units undergoing maintenance</small>
                    </div>

                    <div class="kp-asset-stat damaged">
                        <div class="kp-asset-stat-top">
                            <span class="kp-asset-stat-icon">!</span>
                            <span>Damaged</span>
                        </div>
                        <strong>{{ number_format($damagedAssetQuantity) }}</strong>
                        <small>Units recorded as damaged</small>
                    </div>

                    <div class="kp-asset-stat disposed">
                        <div class="kp-asset-stat-top">
                            <span class="kp-asset-stat-icon">−</span>
                            <span>Disposed</span>
                        </div>
                        <strong>{{ number_format($disposedAssetQuantity) }}</strong>
                        <small>Units recorded as disposed</small>
                    </div>
                </div>

                <div class="kp-assets-footer">
                    <span>
                        <strong>{{ number_format($totalAssetRecords) }}</strong>
                        asset record(s) registered
                    </span>
                    <a href="{{ $assetsRoute }}">Manage company assets <span>→</span></a>
                </div>
            </section>
        @endif

        {{-- STATUTORY MODULES --}}
        <section class="kp-panel">
            <div class="kp-panel-header">
                <div>
                    <span class="kp-panel-eyebrow">STATUTORY COMMAND CENTRE</span>
                    <h2>Kenya payroll compliance</h2>
                    <p>Manage statutory deductions and payroll obligations from one central location.</p>
                </div>
                @if($statutoryReturnsRoute)
                    <a href="{{ $statutoryReturnsRoute }}" class="kp-outline-btn">Statutory returns</a>
                @endif
            </div>

            <div class="kp-statutory-grid">
                @foreach($statutoryModules as $module)
                    <div class="kp-statutory-card">
                        <div class="kp-statutory-top">
                            <div class="kp-statutory-icon">
                                {{ strtoupper(substr($module['name'], 0, 1)) }}
                            </div>
                            <span class="kp-configured {{ $module['route'] ? '' : 'muted' }}">
                                {{ $module['route'] ? 'Available' : 'Setup' }}
                            </span>
                        </div>
                        <h3>{{ $module['name'] }}</h3>
                        <p>{{ $module['description'] }}</p>

                        @if($module['route'])
                            <a href="{{ $module['route'] }}">Manage <span>→</span></a>
                        @else
                            <span class="kp-no-route">Module route unavailable</span>
                        @endif
                    </div>
                @endforeach

                <div class="kp-statutory-card kp-statutory-card-highlight">
                    <div class="kp-statutory-top">
                        <div class="kp-statutory-icon">R</div>
                        <span class="kp-configured">Reporting</span>
                    </div>
                    <h3>Statutory Returns</h3>
                    <p>Prepare and manage statutory return information generated from payroll.</p>
                    @if($statutoryReturnsRoute)
                        <a href="{{ $statutoryReturnsRoute }}">Generate returns <span>→</span></a>
                    @else
                        <span class="kp-no-route">Returns module is being configured</span>
                    @endif
                </div>
            </div>
        </section>

        {{-- REPORTS --}}
        <section class="kp-panel">
            <div class="kp-panel-header">
                <div>
                    <span class="kp-panel-eyebrow">MANAGEMENT REPORTING</span>
                    <h2>Payroll intelligence</h2>
                    <p>Turn payroll transactions into useful management information.</p>
                </div>
                @if($payrollHistoryRoute)
                    <a href="{{ $payrollHistoryRoute }}" class="kp-outline-btn">Payroll history</a>
                @endif
            </div>

            <div class="kp-report-grid">
                <div class="kp-report-card payroll-register">
                    <div class="kp-report-icon">PR</div>
                    <div class="kp-report-content">
                        <strong>Payroll Register</strong>
                        <span>Employee-by-employee payroll breakdown.</span>
                        @if($payrollRegisterRoute)
                            <a href="{{ $payrollRegisterRoute }}">Open report →</a>
                        @else
                            <small>Available after payroll processing</small>
                        @endif
                    </div>
                </div>

                <div class="kp-report-card salary-report">
                    <div class="kp-report-icon">SR</div>
                    <div class="kp-report-content">
                        <strong>Salary Report</strong>
                        <span>Review employee salary structures and changes.</span>
                        @if($salaryReportRoute)
                            <a href="{{ $salaryReportRoute }}">Open report →</a>
                        @else
                            <small>Salary reporting module</small>
                        @endif
                    </div>
                </div>

                <div class="kp-report-card deduction-report">
                    <div class="kp-report-icon">DR</div>
                    <div class="kp-report-content">
                        <strong>Deduction Report</strong>
                        <span>Analyse employee and statutory deductions.</span>
                        @if($deductionReportRoute)
                            <a href="{{ $deductionReportRoute }}">Open report →</a>
                        @else
                            <small>Deduction reporting module</small>
                        @endif
                    </div>
                </div>

                <div class="kp-report-card employer-report">
                    <div class="kp-report-icon">EC</div>
                    <div class="kp-report-content">
                        <strong>Employer Cost</strong>
                        <span>Understand the complete cost of employment.</span>
                        @if($employerCostRoute)
                            <a href="{{ $employerCostRoute }}">Open report →</a>
                        @else
                            <small>Employer cost reporting module</small>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- MANAGEMENT INSIGHTS --}}
        <section class="kp-panel kp-intelligence-panel">
            <div class="kp-panel-header">
                <div>
                    <span class="kp-panel-eyebrow">MANAGEMENT INTELLIGENCE</span>
                    <h2>What the payroll is telling you</h2>
                </div>
            </div>

            <div class="kp-intelligence-grid">
                <div class="kp-insight-card workforce">
                    <div class="kp-insight-number">{{ number_format($activeEmployees) }}</div>
                    <div>
                        <strong>Active workforce</strong>
                        <p>
                            There are {{ number_format($activeEmployees) }} active employee(s)
                            currently available for payroll.
                        </p>
                    </div>
                </div>

                <div class="kp-insight-card attention">
                    <div class="kp-insight-number">{{ number_format($employeesWithoutSalaryStructure) }}</div>
                    <div>
                        <strong>Salary setup attention</strong>
                        <p>
                            {{ $employeesWithoutSalaryStructure > 0
                                ? 'Some active employees need an active salary structure.'
                                : 'All active employees have an active salary structure.' }}
                        </p>
                    </div>
                </div>

                <div class="kp-insight-card gross">
                    <div class="kp-insight-number kp-money-number">{{ $money($grossPayroll) }}</div>
                    <div>
                        <strong>Selected gross payroll</strong>
                        <p>
                            {{ $latestPayrollRun
                                ? 'Selected run is ' . $payrollStatusLabel . '.'
                                : 'No payroll has been processed yet.' }}
                        </p>
                    </div>
                </div>

                <div class="kp-insight-card employer">
                    <div class="kp-insight-number kp-money-number">{{ $money($employerCost) }}</div>
                    <div>
                        <strong>Employer payroll cost</strong>
                        <p>Includes gross payroll and employer contributions from the selected run.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        <div class="kp-dashboard-footer">
            <div>
                <strong>Payroll control centre</strong>
                <span>
                    {{ number_format($activeEmployees) }} active employee(s) ·
                    {{ number_format($totalSalaryStructures) }} salary structure(s)
                </span>
            </div>

            <div class="kp-footer-status">
                <span class="kp-status-dot {{ $company ? 'online' : 'warning' }}"></span>
                {{ $company ? 'Payroll environment active' : 'Company setup required' }}
            </div>
        </div>
    </div>

    <style>
        :root {
            --kp-primary:#0d4154;
            --kp-primary-dark:#092f3d;
            --kp-primary-soft:#edf5f7;
            --kp-primary-border:#c9dfe6;
            --kp-border:#dce7eb;
            --kp-border-soft:#e9f0f2;
            --kp-text:#18343e;
            --kp-muted:#6b7e86;
            --kp-light:#f8fafb;
            --kp-success:#18794e;
            --kp-success-soft:#eaf7f0;
            --kp-success-border:#cfe7d9;
            --kp-warning:#a96a00;
            --kp-warning-soft:#fff6df;
            --kp-warning-border:#efdfb8;
            --kp-danger:#b5473f;
            --kp-info:#17617b;
            --kp-info-soft:#eaf5f9;
            --kp-info-border:#cde2ea;
            --kp-purple:#7047a3;
            --kp-purple-soft:#f3edfa;
            --kp-purple-border:#dfd2ee;
            --kp-shadow:0 5px 22px rgba(13,65,84,.055);
            --kp-shadow-hover:0 10px 28px rgba(13,65,84,.09);
            --kp-radius:14px;
        }

        .kp-dashboard {
            width:100%;
            max-width:none;
            margin:0;
            padding:8px 12px 30px;
            color:var(--kp-text);
            font-size:16px;
            line-height:1.55;
        }

        .kp-dashboard *,
        .kp-dashboard *::before,
        .kp-dashboard *::after { box-sizing:border-box; }

        .kp-page-header,
        .kp-command-card,
        .kp-section-heading,
        .kp-panel-header,
        .kp-deduction-header,
        .kp-dashboard-footer {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
        }

        .kp-page-header {
            padding:0 0 13px 13px;
            margin-bottom:17px;
            border-left:4px solid var(--kp-primary);
        }

        .kp-eyebrow,
        .kp-panel-eyebrow,
        .kp-section-heading>div>span {
            display:block;
            margin-bottom:5px;
            color:var(--kp-primary);
            font-size:16px;
            font-weight:800;
            letter-spacing:.07em;
            text-transform:uppercase;
        }

        .kp-page-header h1 {
            margin:0;
            color:var(--kp-primary-dark);
            font-size:27px;
            line-height:1.2;
            font-weight:800;
        }

        .kp-page-header p,
        .kp-command-main p,
        .kp-panel-header p,
        .kp-deduction-header p {
            margin:5px 0 0;
            color:var(--kp-muted);
            font-size:16px;
        }

        .kp-header-date {
            display:flex;
            align-items:center;
            gap:11px;
            flex-shrink:0;
            padding:10px 14px;
            background:#fff;
            border:1px solid var(--kp-border);
            border-radius:12px;
            box-shadow:var(--kp-shadow);
        }

        .kp-header-date>div { display:flex; flex-direction:column; }
        .kp-header-date strong,
        .kp-header-date small { font-size:16px; }
        .kp-header-date strong { color:var(--kp-text); }
        .kp-header-date small { color:var(--kp-muted); }

        .kp-date-icon,
        .kp-command-icon,
        .kp-metric-icon,
        .kp-summary-icon,
        .kp-deduction-main-icon,
        .kp-deduction-empty-icon,
        .kp-action-icon,
        .kp-statutory-icon,
        .kp-report-icon {
            display:grid;
            place-items:center;
            border-radius:11px;
            font-weight:800;
        }

        .kp-date-icon {
            width:37px;
            height:37px;
            color:var(--kp-primary);
            background:var(--kp-primary-soft);
            border:1px solid var(--kp-primary-border);
            font-size:19px;
        }

        .kp-command-card,
        .kp-panel,
        .kp-metric-card,
        .kp-payroll-summary-card,
        .kp-deduction-panel {
            background:#fff;
            border:1px solid var(--kp-border);
            border-radius:var(--kp-radius);
            box-shadow:var(--kp-shadow);
        }

        .kp-command-card {
            padding:18px 21px;
            margin-bottom:21px;
            border-left:4px solid var(--kp-primary);
        }

        .kp-command-main {
            display:flex;
            align-items:center;
            gap:15px;
            min-width:0;
        }

        .kp-command-icon {
            width:49px;
            height:49px;
            flex:0 0 49px;
            color:var(--kp-primary);
            background:var(--kp-primary-soft);
            border:1px solid var(--kp-primary-border);
            font-size:24px;
        }

        .kp-command-label {
            color:var(--kp-primary);
            font-weight:800;
            letter-spacing:.07em;
        }

        .kp-command-main h2 {
            margin:0;
            color:var(--kp-primary-dark);
            font-size:20px;
            font-weight:800;
        }

        .kp-command-side { width:235px; flex-shrink:0; }
        .kp-readiness { display:flex; justify-content:space-between; margin-bottom:7px; }
        .kp-readiness span { color:var(--kp-muted); }
        .kp-readiness strong { color:var(--kp-primary); }

        .kp-progress {
            height:7px;
            overflow:hidden;
            background:#e8eff1;
            border-radius:999px;
        }

        .kp-progress span {
            display:block;
            height:100%;
            background:var(--kp-primary);
            border-radius:inherit;
        }

        .kp-command-link,
        .kp-statutory-card a,
        .kp-report-content a {
            display:flex;
            justify-content:space-between;
            margin-top:8px;
            color:var(--kp-primary);
            font-weight:750;
            text-decoration:none;
        }

        .kp-period-toolbar {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            padding:15px 18px;
            margin-bottom:20px;
            background:#f8fbfc;
            border:1px solid var(--kp-border);
            border-radius:13px;
        }

        .kp-period-toolbar h2 {
            margin:0;
            color:var(--kp-primary-dark);
            font-size:20px;
            font-weight:800;
        }

        .kp-period-toolbar p { margin:3px 0 0; color:var(--kp-muted); }

        .kp-period-form {
            display:flex;
            align-items:center;
            gap:10px;
            flex-wrap:wrap;
        }

        .kp-period-form label { font-weight:700; color:var(--kp-text); }

        .kp-period-form select {
            min-width:250px;
            max-width:100%;
            padding:10px 35px 10px 12px;
            color:var(--kp-text);
            background:#fff;
            border:1px solid #cbdbe0;
            border-radius:9px;
            font:inherit;
        }

        .kp-section-heading { align-items:end; margin-bottom:11px; }
        .kp-section-heading h2 { margin:2px 0 0; color:var(--kp-primary-dark); font-size:20px; font-weight:800; }
        .kp-section-heading small { color:var(--kp-muted); }

        .kp-metrics-grid {
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:13px;
            margin-bottom:13px;
        }

        .kp-metric-card {
            min-width:0;
            padding:17px;
            border-left:4px solid var(--kp-primary);
            transition:transform .18s,box-shadow .18s;
        }

        .kp-metric-card:hover,
        .kp-payroll-summary-card:hover {
            transform:translateY(-2px);
            box-shadow:var(--kp-shadow-hover);
        }

        .kp-metric-card.deductions { border-left-color:var(--kp-warning); }
        .kp-metric-card.net { border-left-color:var(--kp-success); }

        .kp-metric-top { display:flex; align-items:center; justify-content:space-between; gap:10px; }

        .kp-metric-icon {
            width:40px;
            height:40px;
            color:var(--kp-primary);
            background:var(--kp-primary-soft);
            border:1px solid var(--kp-primary-border);
        }

        .kp-metric-icon.deductions {
            color:var(--kp-warning);
            background:var(--kp-warning-soft);
            border-color:var(--kp-warning-border);
            font-size:25px;
        }

        .kp-metric-icon.net { color:var(--kp-success); background:var(--kp-success-soft); }

        .kp-metric-badge {
            padding:5px 9px;
            color:var(--kp-muted);
            background:var(--kp-light);
            border:1px solid var(--kp-border-soft);
            border-radius:999px;
            font-weight:700;
        }

        .kp-metric-value {
            margin-top:14px;
            font-size:23px;
            line-height:1.2;
            font-weight:850;
            letter-spacing:-.02em;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .kp-value-employees,
        .kp-value-gross { color:var(--kp-primary); }
        .kp-value-deductions { color:var(--kp-warning); }
        .kp-value-net { color:var(--kp-success); }

        .kp-metric-title { margin-top:5px; font-weight:750; }
        .kp-metric-foot { margin-top:7px; color:var(--kp-muted); font-size:16px; }

        .kp-payroll-summary-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:13px;
            margin-bottom:20px;
        }

        .kp-payroll-summary-card {
            display:flex;
            align-items:center;
            gap:13px;
            padding:15px 17px;
            border-left:4px solid var(--kp-info);
            transition:.18s;
        }

        .kp-payroll-summary-card.employer-cost { border-left-color:var(--kp-purple); }

        .kp-summary-icon {
            width:43px;
            height:43px;
            flex:0 0 43px;
            color:var(--kp-info);
            background:var(--kp-info-soft);
            border:1px solid var(--kp-info-border);
        }

        .employer-cost .kp-summary-icon {
            color:var(--kp-purple);
            background:var(--kp-purple-soft);
            border-color:var(--kp-purple-border);
        }

        .kp-summary-content { display:flex; flex:1; min-width:0; flex-direction:column; }
        .kp-summary-content>span,
        .kp-summary-content small { color:var(--kp-muted); }
        .kp-summary-content strong { font-size:21px; font-weight:850; color:var(--kp-info); }
        .employer-cost .kp-summary-content strong { color:var(--kp-purple); }

        .kp-panel { padding:19px; margin-bottom:20px; }
        .kp-panel-header { align-items:flex-start; margin-bottom:17px; }
        .kp-panel-header h2,
        .kp-deduction-header h2 { margin:0; color:var(--kp-primary-dark); font-size:19px; font-weight:800; }

        .kp-outline-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-height:40px;
            padding:8px 13px;
            color:var(--kp-primary);
            background:#fff;
            border:1px solid var(--kp-border);
            border-radius:9px;
            font-weight:750;
            text-decoration:none;
            white-space:nowrap;
        }

        .kp-outline-btn:hover { background:var(--kp-primary-soft); border-color:var(--kp-primary-border); }

        .kp-ytd-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:10px; }

        .kp-ytd-grid>div {
            display:flex;
            min-width:0;
            flex-direction:column;
            padding:14px;
            background:#f8fbfc;
            border:1px solid var(--kp-border-soft);
            border-radius:10px;
        }

        .kp-ytd-grid span { color:var(--kp-muted); font-size:16px; }
        .kp-ytd-grid strong { margin-top:5px; color:var(--kp-primary); font-size:18px; font-weight:850; overflow-wrap:anywhere; }

        .kp-chart-legend { display:flex; gap:14px; flex-wrap:wrap; color:var(--kp-muted); }
        .kp-chart-legend span { display:flex; align-items:center; gap:6px; }
        .kp-chart-legend i { width:10px; height:10px; border-radius:3px; }
        .gross-dot { background:var(--kp-primary); }
        .net-dot { background:#2f8f83; }

        .kp-month-chart {
            display:grid;
            grid-template-columns:repeat(12,minmax(0,1fr));
            gap:9px;
            align-items:end;
            min-height:210px;
            padding:14px 8px 0;
            border-bottom:1px solid var(--kp-border);
        }

        .kp-month-column {
            display:flex;
            min-width:0;
            height:190px;
            align-items:center;
            justify-content:flex-end;
            flex-direction:column;
            gap:8px;
        }

        .kp-month-bars {
            display:flex;
            align-items:flex-end;
            justify-content:center;
            gap:3px;
            width:100%;
            height:165px;
            border-bottom:1px solid #e7eef0;
        }

        .kp-month-bar { width:min(35%,20px); min-height:0; border-radius:4px 4px 0 0; transition:height .2s; }
        .gross-bar { background:var(--kp-primary); }
        .net-bar { background:#2f8f83; }
        .kp-month-column>span { color:var(--kp-muted); font-size:16px; }
        .kp-chart-empty { margin:12px 0 0; color:var(--kp-muted); }

        .kp-deduction-panel {
            margin-bottom:20px;
            overflow:hidden;
            border-left:4px solid var(--kp-warning);
        }

        .kp-deduction-header { padding:17px 20px; border-bottom:1px solid var(--kp-border-soft); }
        .kp-deduction-heading { display:flex; align-items:center; gap:13px; }

        .kp-deduction-main-icon {
            width:45px;
            height:45px;
            flex:0 0 45px;
            color:var(--kp-warning);
            background:var(--kp-warning-soft);
            border:1px solid var(--kp-warning-border);
            font-size:21px;
        }

        .kp-deduction-total { display:flex; min-width:190px; flex-direction:column; align-items:flex-end; }
        .kp-deduction-total span,
        .kp-deduction-total small { color:var(--kp-muted); }
        .kp-deduction-total strong { color:var(--kp-warning); font-size:21px; font-weight:850; }

        .kp-deduction-content {
            display:grid;
            grid-template-columns:minmax(190px,.72fr) minmax(0,1.28fr);
            align-items:center;
            gap:18px;
            padding:12px 18px;
        }

        .kp-donut-area { display:flex; align-items:center; justify-content:center; min-height:0; align-self:stretch; }
        .kp-donut-wrapper { position:relative; width:190px; height:190px; max-width:100%; flex:0 1 190px; }
        .kp-donut-svg { display:block; width:100%; height:100%; transform:rotate(-90deg); }
        .kp-donut-track { fill:none; stroke:#edf2f4; stroke-width:30; }
        .kp-donut-segment { fill:none; stroke-width:30; stroke-linecap:butt; }

        .kp-donut-inner {
            position:absolute;
            top:50%;
            left:50%;
            display:flex;
            width:116px;
            height:116px;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            transform:translate(-50%,-50%);
            background:#fff;
            border-radius:50%;
            text-align:center;
        }

        .kp-donut-inner strong { max-width:108px; color:var(--kp-primary-dark); font-size:16px; line-height:1.25; overflow-wrap:anywhere; }
        .kp-donut-inner span { max-width:100px; margin-top:3px; color:var(--kp-muted); font-size:13px; }

        .kp-deduction-list { display:flex; min-width:0; flex-direction:column; border:1px solid var(--kp-border-soft); border-radius:10px; overflow:hidden; }
        .kp-deduction-row { display:flex; align-items:center; justify-content:space-between; gap:10px; min-height:36px; padding:5px 10px; border-bottom:1px solid var(--kp-border-soft); }
        .kp-deduction-row:last-child { border-bottom:0; }
        .kp-deduction-label { display:flex; align-items:center; gap:8px; min-width:0; }
        .kp-deduction-label>div { display:flex; align-items:baseline; gap:7px; min-width:0; }
        .kp-deduction-label strong { font-size:14px; }
        .kp-deduction-label small { color:var(--kp-muted); font-size:13px; white-space:nowrap; }

        .kp-deduction-dot { width:9px; height:9px; flex:0 0 9px; border-radius:50%; }
        .kp-deduction-dot.paye { background:#0d4154; }
        .kp-deduction-dot.nssf { background:#24758d; }
        .kp-deduction-dot.shif { background:#2f8f83; }
        .kp-deduction-dot.housing { background:#b17b18; }
        .kp-deduction-dot.helb { background:#8a5a9f; }
        .kp-deduction-dot.pension { background:#4d7091; }
        .kp-deduction-dot.other { background:#8b989d; }

        .kp-deduction-amount { font-variant-numeric:tabular-nums; font-size:14px; white-space:nowrap; }
        .kp-deduction-amount.paye { color:#0d4154; }
        .kp-deduction-amount.nssf { color:#24758d; }
        .kp-deduction-amount.shif { color:#247d72; }
        .kp-deduction-amount.housing { color:#9a6900; }
        .kp-deduction-amount.helb { color:#7c4b91; }
        .kp-deduction-amount.pension { color:#456985; }
        .kp-deduction-amount.other { color:#6f7d82; }

        .kp-deduction-empty { display:flex; align-items:center; gap:13px; padding:25px; background:#fbfdfe; }
        .kp-deduction-empty-icon { width:44px; height:44px; flex:0 0 44px; color:var(--kp-warning); background:var(--kp-warning-soft); font-size:20px; }
        .kp-deduction-empty p { margin:3px 0 0; color:var(--kp-muted); }

        .kp-workflow { display:flex; align-items:center; width:100%; }
        .kp-workflow-step { display:flex; align-items:center; gap:10px; min-width:0; flex:1; }
        .kp-workflow-number { display:grid; width:36px; height:36px; flex:0 0 36px; place-items:center; color:var(--kp-muted); background:#f6f9fa; border:1px solid var(--kp-border); border-radius:50%; font-weight:800; }
        .kp-workflow-content { display:flex; min-width:0; flex-direction:column; }
        .kp-workflow-content strong { font-size:16px; }
        .kp-workflow-content span { overflow:hidden; color:var(--kp-muted); font-size:16px; text-overflow:ellipsis; white-space:nowrap; }
        .kp-workflow-step.active .kp-workflow-number { color:var(--kp-primary); background:var(--kp-primary-soft); border-color:var(--kp-primary-border); }
        .kp-workflow-step.active strong { color:var(--kp-primary); }
        .kp-workflow-step.completed .kp-workflow-number { color:var(--kp-success); background:var(--kp-success-soft); border-color:var(--kp-success-border); }
        .kp-workflow-step.completed strong { color:var(--kp-success); }
        .kp-workflow-line { height:1px; min-width:20px; margin:0 8px; background:var(--kp-border); }

        .kp-dashboard-grid { display:grid; grid-template-columns:1.15fr .85fr; gap:20px; }
        .kp-dashboard-grid .kp-panel { min-width:0; }

        .kp-attention-count { display:grid; width:32px; height:32px; place-items:center; color:var(--kp-warning); background:var(--kp-warning-soft); border:1px solid var(--kp-warning-border); border-radius:50%; font-weight:800; }
        .kp-attention-list { display:flex; flex-direction:column; }
        .kp-attention-row { display:flex; align-items:center; gap:11px; padding:12px 0; border-bottom:1px solid var(--kp-border-soft); }
        .kp-attention-row:first-child { padding-top:0; }
        .kp-attention-row:last-child { padding-bottom:0; border-bottom:0; }
        .kp-attention-icon { display:grid; width:34px; height:34px; flex:0 0 34px; place-items:center; border-radius:9px; font-weight:900; }
        .kp-attention-icon.success { color:var(--kp-success); background:var(--kp-success-soft); }
        .kp-attention-icon.warning { color:var(--kp-warning); background:var(--kp-warning-soft); }
        .kp-attention-content { display:flex; min-width:0; flex:1; flex-direction:column; }
        .kp-attention-content span { color:var(--kp-muted); font-size:16px; line-height:1.45; }
        .kp-attention-row>a { color:var(--kp-primary); font-size:21px; font-weight:800; text-decoration:none; }

        .kp-quick-actions { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .kp-action-card { display:flex; align-items:center; gap:10px; min-width:0; padding:12px; background:#fbfcfd; border:1px solid var(--kp-border); border-left:3px solid var(--kp-primary); border-radius:11px; text-decoration:none; transition:.18s; }
        .kp-action-card:hover { background:#fff; transform:translateY(-1px); }
        .kp-action-icon { width:36px; height:36px; flex:0 0 36px; color:var(--kp-primary); background:var(--kp-primary-soft); }
        .kp-action-card>span:nth-child(2) { display:flex; min-width:0; flex:1; flex-direction:column; }
        .kp-action-card small { overflow:hidden; color:var(--kp-muted); font-size:16px; text-overflow:ellipsis; white-space:nowrap; }
        .kp-action-card b { color:var(--kp-primary); }

        /* ASSET MANAGEMENT */
        .kp-assets-panel {
            border-left:4px solid var(--kp-primary);
        }

        .kp-assets-summary {
            display:grid;
            grid-template-columns:1.4fr .6fr;
            gap:12px;
            margin-bottom:13px;
        }

        .kp-assets-value-card,
        .kp-assets-quantity-card {
            display:flex;
            align-items:center;
            gap:13px;
            min-width:0;
            padding:16px;
            background:#f8fbfc;
            border:1px solid var(--kp-border-soft);
            border-radius:11px;
        }

        .kp-assets-value-icon {
            display:grid;
            width:46px;
            height:46px;
            flex:0 0 46px;
            place-items:center;
            color:var(--kp-primary);
            background:var(--kp-primary-soft);
            border:1px solid var(--kp-primary-border);
            border-radius:11px;
            font-size:14px;
            font-weight:850;
        }

        .kp-assets-value-card>div:last-child,
        .kp-assets-quantity-card {
            display:flex;
            flex-direction:column;
        }

        .kp-assets-value-card span,
        .kp-assets-quantity-card span {
            color:var(--kp-muted);
            font-size:16px;
        }

        .kp-assets-value-card strong,
        .kp-assets-quantity-card strong {
            color:var(--kp-primary);
            font-size:22px;
            font-weight:850;
            line-height:1.3;
            overflow-wrap:anywhere;
        }

        .kp-assets-value-card small,
        .kp-assets-quantity-card small {
            color:var(--kp-muted);
            font-size:14px;
        }

        .kp-assets-grid {
            display:grid;
            grid-template-columns:repeat(5,minmax(0,1fr));
            gap:10px;
        }

        .kp-asset-stat {
            min-width:0;
            padding:13px;
            background:#fbfcfd;
            border:1px solid var(--kp-border);
            border-top:3px solid var(--kp-primary);
            border-radius:10px;
        }

        .kp-asset-stat-top {
            display:flex;
            align-items:center;
            gap:8px;
            color:var(--kp-muted);
            font-weight:700;
        }

        .kp-asset-stat-icon {
            display:grid;
            width:29px;
            height:29px;
            flex:0 0 29px;
            place-items:center;
            color:var(--kp-primary);
            background:var(--kp-primary-soft);
            border-radius:8px;
            font-weight:850;
        }

        .kp-asset-stat>strong {
            display:block;
            margin-top:10px;
            color:var(--kp-primary-dark);
            font-size:24px;
            line-height:1.2;
            font-weight:850;
        }

        .kp-asset-stat>small {
            display:block;
            margin-top:5px;
            color:var(--kp-muted);
            font-size:14px;
            line-height:1.4;
        }

        .kp-asset-stat.available { border-top-color:var(--kp-success); }
        .kp-asset-stat.available .kp-asset-stat-icon { color:var(--kp-success); background:var(--kp-success-soft); }

        .kp-asset-stat.assigned { border-top-color:var(--kp-info); }
        .kp-asset-stat.assigned .kp-asset-stat-icon { color:var(--kp-info); background:var(--kp-info-soft); }

        .kp-asset-stat.maintenance { border-top-color:var(--kp-warning); }
        .kp-asset-stat.maintenance .kp-asset-stat-icon { color:var(--kp-warning); background:var(--kp-warning-soft); }

        .kp-asset-stat.damaged { border-top-color:var(--kp-danger); }
        .kp-asset-stat.damaged .kp-asset-stat-icon { color:var(--kp-danger); background:#fff0ee; }

        .kp-asset-stat.disposed { border-top-color:#7b858a; }
        .kp-asset-stat.disposed .kp-asset-stat-icon { color:#68777d; background:#eef1f2; }

        .kp-assets-footer {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin-top:14px;
            padding-top:13px;
            border-top:1px solid var(--kp-border-soft);
            color:var(--kp-muted);
        }

        .kp-assets-footer strong { color:var(--kp-primary); }

        .kp-assets-footer a {
            color:var(--kp-primary);
            font-weight:750;
            text-decoration:none;
        }

        .kp-assets-footer a:hover,
        .kp-command-link:hover,
        .kp-statutory-card a:hover,
        .kp-report-content a:hover {
            text-decoration:underline;
        }

        .kp-statutory-grid,
        .kp-report-grid,
        .kp-intelligence-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }

        .kp-statutory-card,
        .kp-report-card,
        .kp-insight-card { min-width:0; padding:14px; background:#fbfcfd; border:1px solid var(--kp-border); border-left:3px solid var(--kp-primary); border-radius:12px; }

        .kp-statutory-top { display:flex; align-items:center; justify-content:space-between; gap:8px; }
        .kp-statutory-icon,
        .kp-report-icon { width:37px; height:37px; color:var(--kp-primary); background:var(--kp-primary-soft); border:1px solid var(--kp-primary-border); }
        .kp-configured { padding:5px 8px; color:var(--kp-success); background:var(--kp-success-soft); border:1px solid var(--kp-success-border); border-radius:999px; font-size:16px; font-weight:700; }
        .kp-configured.muted { color:var(--kp-warning); background:var(--kp-warning-soft); border-color:var(--kp-warning-border); }
        .kp-statutory-card h3 { margin:11px 0 4px; font-size:16px; font-weight:800; }
        .kp-statutory-card p { min-height:48px; margin:0; color:var(--kp-muted); font-size:16px; line-height:1.5; }
        .kp-no-route { display:inline-flex; margin-top:10px; color:var(--kp-muted); font-size:16px; }

        .kp-report-card { display:flex; align-items:flex-start; gap:11px; }
        .kp-report-icon { width:39px; height:39px; flex:0 0 39px; }
        .kp-report-content { display:flex; min-width:0; flex:1; flex-direction:column; }
        .kp-report-content span { margin-top:2px; color:var(--kp-muted); font-size:16px; line-height:1.45; }

        .kp-insight-card { display:flex; align-items:flex-start; gap:12px; }
        .kp-insight-number { flex:0 0 auto; color:var(--kp-primary); font-size:22px; line-height:1.1; font-weight:850; }
        .kp-money-number { max-width:145px; font-size:18px; overflow-wrap:anywhere; }
        .kp-insight-card p { margin:3px 0 0; color:var(--kp-muted); font-size:16px; line-height:1.5; }

        .kp-dashboard-footer { padding:13px 4px 0; color:var(--kp-muted); }
        .kp-dashboard-footer>div:first-child { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
        .kp-dashboard-footer strong { color:var(--kp-text); }
        .kp-footer-status { display:flex; align-items:center; gap:7px; }
        .kp-status-dot { width:9px; height:9px; background:var(--kp-muted); border-radius:50%; }
        .kp-status-dot.online { background:var(--kp-success); box-shadow:0 0 0 4px var(--kp-success-soft); }
        .kp-status-dot.warning { background:var(--kp-warning); box-shadow:0 0 0 4px var(--kp-warning-soft); }

        @media(max-width:1250px) {
            .kp-metrics-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .kp-statutory-grid,
            .kp-report-grid,
            .kp-intelligence-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .kp-ytd-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
            .kp-assets-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
        }

        @media(max-width:1000px) {
            .kp-dashboard-grid { grid-template-columns:1fr; }
            .kp-command-card { align-items:flex-start; flex-direction:column; }
            .kp-command-side { width:100%; }
        }

        @media(max-width:760px) {
            .kp-dashboard { padding:6px 8px 24px; }
            .kp-page-header,
            .kp-period-toolbar { align-items:flex-start; flex-direction:column; }
            .kp-header-date { width:100%; }
            .kp-period-form { width:100%; align-items:flex-start; flex-direction:column; }
            .kp-period-form select { width:100%; min-width:0; }
            .kp-payroll-summary-grid { grid-template-columns:1fr; }
            .kp-deduction-content { grid-template-columns:minmax(0,1fr); gap:12px; padding:12px; }
            .kp-donut-area { min-height:0; }
            .kp-donut-wrapper { width:165px; height:165px; flex-basis:165px; }
            .kp-donut-inner { width:102px; height:102px; }
            .kp-deduction-header { align-items:flex-start; flex-direction:column; }
            .kp-deduction-total { width:100%; align-items:flex-start; }
            .kp-workflow { align-items:flex-start; flex-direction:column; }
            .kp-workflow-step { width:100%; }
            .kp-workflow-line { width:1px; height:14px; min-width:1px; margin:0 0 0 17px; }
            .kp-quick-actions { grid-template-columns:1fr; }
            .kp-dashboard-footer { align-items:flex-start; flex-direction:column; }
            .kp-ytd-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .kp-month-chart { gap:3px; padding-left:0; padding-right:0; }
            .kp-month-column>span { font-size:12px; }
            .kp-month-bars { gap:2px; }
            .kp-assets-summary { grid-template-columns:1fr; }
            .kp-assets-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }

        @media(max-width:600px) {
            .kp-metrics-grid,
            .kp-statutory-grid,
            .kp-report-grid,
            .kp-intelligence-grid { grid-template-columns:1fr; }
            .kp-page-header h1 { font-size:23px; }
            .kp-command-card,
            .kp-panel { padding:16px; }
            .kp-section-heading,
            .kp-panel-header { align-items:flex-start; flex-direction:column; }
            .kp-section-heading small { display:none; }
            .kp-deduction-header { padding:15px 16px; }
            .kp-deduction-content { padding:10px; }
            .kp-donut-wrapper { width:155px; height:155px; flex-basis:155px; }
            .kp-donut-inner { width:96px; height:96px; }
            .kp-deduction-row { align-items:center; flex-direction:row; gap:8px; padding:7px 9px; }
            .kp-deduction-amount { padding-left:0; font-size:13px; }
            .kp-ytd-grid { grid-template-columns:1fr; }
            .kp-month-chart { gap:2px; }
            .kp-month-column>span { font-size:11px; }
            .kp-assets-grid { grid-template-columns:1fr; }
            .kp-assets-footer { align-items:flex-start; flex-direction:column; }
        }

        @media(prefers-reduced-motion:reduce) {
            .kp-dashboard * { scroll-behavior:auto!important; transition:none!important; }
        }
    </style>

</x-app-layout>
