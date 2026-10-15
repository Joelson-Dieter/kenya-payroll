<x-app-layout title="Salary Report">

    <div class="kp-salary-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div>
                <div class="kp-breadcrumb">
                    <span>Reports</span>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Salary Report</span>
                </div>

                <div class="kp-heading-row">

                    <div class="kp-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M7 8h10"/>
                            <path d="M7 12h4"/>
                            <path d="M7 16h3"/>
                            <path d="M15 12h2"/>
                            <path d="M15 16h2"/>
                        </svg>
                    </div>

                    <div>
                        <h1>Salary Report</h1>
                        <p>
                            Review employee salaries, allowances, deductions,
                            net pay and total employer payroll cost.
                        </p>
                    </div>

                </div>
            </div>

            @if($report)
                <a
                    href="{{ route('reports.salary.print', request()->query()) }}"
                    target="_blank"
                    class="kp-primary-button"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M6 9V3h12v6"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <path d="M6 14h12v7H6z"/>
                    </svg>
                    <span>Print Report</span>
                </a>
            @endif

        </div>


        {{-- ================================================================
             FILTER / REPORT CARD
        ================================================================= --}}
        <div class="kp-report-card">

            <div class="kp-card-top-line"></div>

            <div class="kp-report-header">

                <div>
                    <h2>Salary Report</h2>
                    <p>
                        Select a payroll period and optionally narrow the report
                        by department, employee, position or employment status.
                    </p>
                </div>

                @if($report)
                    <div class="kp-result-count">
                        {{ number_format($report['summary']['employee_count'] ?? count($report['rows'] ?? [])) }}
                        {{ (($report['summary']['employee_count'] ?? count($report['rows'] ?? [])) === 1) ? 'employee' : 'employees' }}
                    </div>
                @endif

            </div>


            {{-- ============================================================
                 FILTER PANEL
            ================================================================= --}}
            <form
                method="GET"
                action="{{ route('reports.salary.index') }}"
                class="kp-filter-panel"
            >

                {{-- Payroll Period --}}
                <div class="kp-filter-group kp-filter-period">

                    <label for="payroll_period_id">
                        Payroll Period
                        <span class="kp-required">*</span>
                    </label>

                    <select
                        id="payroll_period_id"
                        name="payroll_period_id"
                        required
                    >
                        <option value="">Select payroll period</option>

                        @foreach($periods as $period)
                            <option
                                value="{{ $period->id }}"
                                @selected((string) request('payroll_period_id') === (string) $period->id)
                            >
                                {{ $period->name ?? ('Payroll Period #' . $period->id) }}

                                @if(isset($period->start_date) && isset($period->end_date))
                                    —
                                    {{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}
                                    to
                                    {{ \Carbon\Carbon::parse($period->end_date)->format('d M Y') }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                </div>


                {{-- Department --}}
                <div class="kp-filter-group">

                    <label for="department_id">Department</label>

                    <select
                        id="department_id"
                        name="department_id"
                    >
                        <option value="">All departments</option>

                        @foreach($departments as $department)
                            <option
                                value="{{ $department->id }}"
                                @selected((string) request('department_id') === (string) $department->id)
                            >
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                </div>


                {{-- Employee --}}
                <div class="kp-filter-group">

                    <label for="employee_id">Employee</label>

                    <select
                        id="employee_id"
                        name="employee_id"
                    >
                        <option value="">All employees</option>

                        @foreach($employees as $employee)

                            @php
                                $employeeName = trim(
                                    ($employee->first_name ?? '') . ' ' .
                                    ($employee->middle_name ?? '') . ' ' .
                                    ($employee->last_name ?? '')
                                );

                                if ($employeeName === '') {
                                    $employeeName =
                                        $employee->full_name ??
                                        $employee->name ??
                                        ('Employee #' . $employee->id);
                                }

                                $employeeNumber =
                                    $employee->employee_number ??
                                    $employee->staff_number ??
                                    $employee->payroll_number ??
                                    null;
                            @endphp

                            <option
                                value="{{ $employee->id }}"
                                @selected((string) request('employee_id') === (string) $employee->id)
                            >
                                {{ $employeeNumber ? $employeeNumber . ' — ' : '' }}{{ $employeeName }}
                            </option>

                        @endforeach
                    </select>

                </div>


                {{-- Position --}}
                <div class="kp-filter-group">

                    <label for="position_id">Position</label>

                    <select
                        id="position_id"
                        name="position_id"
                    >
                        <option value="">All positions</option>

                        @foreach($positions as $position)

                            @php
                                $positionLabel =
                                    $position->title ??
                                    $position->position_name ??
                                    $position->position_title ??
                                    $position->description ??
                                    $position->code ??
                                    ('Position #' . $position->id);
                            @endphp

                            <option
                                value="{{ $position->id }}"
                                @selected((string) request('position_id') === (string) $position->id)
                            >
                                {{ $positionLabel }}
                            </option>

                        @endforeach
                    </select>

                </div>


                {{-- Employment Status --}}
                <div class="kp-filter-group">

                    <label for="employment_status">Employment Status</label>

                    <select
                        id="employment_status"
                        name="employment_status"
                    >
                        <option value="">All statuses</option>

                        <option
                            value="active"
                            @selected(request('employment_status') === 'active')
                        >
                            Active
                        </option>

                        <option
                            value="inactive"
                            @selected(request('employment_status') === 'inactive')
                        >
                            Inactive
                        </option>

                        <option
                            value="on_leave"
                            @selected(request('employment_status') === 'on_leave')
                        >
                            On Leave
                        </option>

                        <option
                            value="terminated"
                            @selected(request('employment_status') === 'terminated')
                        >
                            Terminated
                        </option>
                    </select>

                </div>


                {{-- Filter Actions --}}
                <div class="kp-filter-actions">

                    <button type="submit" class="kp-filter-button">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M3 5h18"/>
                            <path d="M6 12h12"/>
                            <path d="M10 19h4"/>
                        </svg>

                        Filter Report

                    </button>

                    @if(request()->hasAny([
                        'payroll_period_id',
                        'department_id',
                        'employee_id',
                        'position_id',
                        'employment_status'
                    ]))

                        <a
                            href="{{ route('reports.salary.index') }}"
                            class="kp-clear-button"
                        >
                            Clear
                        </a>

                    @endif

                </div>

            </form>


            {{-- ============================================================
                 REPORT CONTENT
            ================================================================= --}}
            @if($report)

                @php
                    $summary = $report['summary'] ?? [];

                    $employeeCount =
                        $summary['employee_count']
                        ?? count($report['rows'] ?? []);

                    $basicSalary =
                        $summary['total_basic_salary']
                        ?? $summary['basic_salary']
                        ?? 0;

                    $grossSalary =
                        $summary['total_gross_salary']
                        ?? $summary['gross_salary']
                        ?? 0;

                    $deductions =
                        $summary['total_employee_deductions']
                        ?? $summary['employee_deductions']
                        ?? 0;

                    $netSalary =
                        $summary['total_net_salary']
                        ?? $summary['net_salary']
                        ?? 0;

                    $employerCost =
                        $summary['total_employer_cost']
                        ?? $summary['employer_cost']
                        ?? 0;

                    $averageBasic =
                        $summary['average_basic_salary']
                        ?? ($employeeCount > 0 ? $basicSalary / $employeeCount : 0);

                    $averageGross =
                        $summary['average_gross_salary']
                        ?? ($employeeCount > 0 ? $grossSalary / $employeeCount : 0);
                @endphp


                {{-- ========================================================
                     SUMMARY STATISTICS
                ========================================================= --}}
                <div class="kp-stats-grid">

                    {{-- Employees --}}
                    <div class="kp-stat-card">

                        <div class="kp-stat-accent"></div>

                        <div class="kp-stat-content">

                            <div>
                                <span class="kp-stat-label">
                                    Employees
                                </span>

                                <strong>
                                    {{ number_format($employeeCount) }}
                                </strong>
                            </div>

                            <div class="kp-stat-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="9" cy="8" r="3"/>
                                    <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
                                    <path d="M16 11c2.8 0 5 2.2 5 5"/>
                                    <path d="M15 5.2a3 3 0 0 1 0 5.6"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Basic Salary --}}
                    <div class="kp-stat-card kp-stat-basic">

                        <div class="kp-stat-accent"></div>

                        <div class="kp-stat-content">

                            <div>
                                <span class="kp-stat-label">
                                    Total Basic Salary
                                </span>

                                <strong>
                                    KSh {{ number_format($basicSalary, 2) }}
                                </strong>
                            </div>

                            <div class="kp-stat-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="M7 12h.01"/>
                                    <path d="M11 12h6"/>
                                    <path d="M7 16h.01"/>
                                    <path d="M11 16h3"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Gross --}}
                    <div class="kp-stat-card kp-stat-gross">

                        <div class="kp-stat-accent"></div>

                        <div class="kp-stat-content">

                            <div>
                                <span class="kp-stat-label">
                                    Total Gross Salary
                                </span>

                                <strong>
                                    KSh {{ number_format($grossSalary, 2) }}
                                </strong>
                            </div>

                            <div class="kp-stat-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M4 19V5"/>
                                    <path d="M4 19h16"/>
                                    <path d="m7 15 4-4 3 3 5-6"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Deductions --}}
                    <div class="kp-stat-card kp-stat-deductions">

                        <div class="kp-stat-accent"></div>

                        <div class="kp-stat-content">

                            <div>
                                <span class="kp-stat-label">
                                    Employee Deductions
                                </span>

                                <strong>
                                    KSh {{ number_format($deductions, 2) }}
                                </strong>
                            </div>

                            <div class="kp-stat-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8 12h8"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Net --}}
                    <div class="kp-stat-card kp-stat-net">

                        <div class="kp-stat-accent"></div>

                        <div class="kp-stat-content">

                            <div>
                                <span class="kp-stat-label">
                                    Total Net Salary
                                </span>

                                <strong>
                                    KSh {{ number_format($netSalary, 2) }}
                                </strong>
                            </div>

                            <div class="kp-stat-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M4 7h16"/>
                                    <path d="M4 12h16"/>
                                    <path d="M4 17h16"/>
                                    <path d="M8 7v10"/>
                                </svg>

                            </div>

                        </div>

                    </div>


                    {{-- Employer Cost --}}
                    <div class="kp-stat-card kp-stat-cost">

                        <div class="kp-stat-accent"></div>

                        <div class="kp-stat-content">

                            <div>
                                <span class="kp-stat-label">
                                    Total Employer Cost
                                </span>

                                <strong>
                                    KSh {{ number_format($employerCost, 2) }}
                                </strong>
                            </div>

                            <div class="kp-stat-icon">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M3 21h18"/>
                                    <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                    <path d="M9 8h6"/>
                                    <path d="M9 12h6"/>
                                    <path d="M9 16h4"/>
                                </svg>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ========================================================
                     SALARY DIRECTORY
                ========================================================= --}}
                <div class="kp-directory-card">

                    <div class="kp-card-top-line"></div>


                    {{-- Directory Header --}}
                    <div class="kp-directory-header">

                        <div>
                            <h2>Employee Salary Details</h2>

                            <p>
                                Salary, allowances, deductions and employer
                                cost for the selected payroll period.
                            </p>
                        </div>

                        <div class="kp-header-actions">

                            <div class="kp-result-count">
                                {{ number_format($employeeCount) }}
                                {{ $employeeCount === 1 ? 'employee' : 'employees' }}
                            </div>

                            <a
                                href="{{ route('reports.salary.print', request()->query()) }}"
                                target="_blank"
                                class="kp-print-button"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M6 9V3h12v6"/>
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                    <path d="M6 14h12v7H6z"/>
                                </svg>
                                Print
                            </a>

                        </div>

                    </div>


                    {{-- Table --}}
                    <div class="kp-table-wrapper">

                        @if(count($report['rows'] ?? []))

                            <table class="kp-table">

                                <thead>
                                    <tr>

                                        <th>#</th>

                                        <th>Employee</th>

                                        <th>Department</th>

                                        <th>Position</th>

                                        <th class="kp-number-column">
                                            Basic Salary
                                        </th>

                                        <th class="kp-number-column">
                                            Housing
                                        </th>

                                        <th class="kp-number-column">
                                            Transport
                                        </th>

                                        <th class="kp-number-column">
                                            Other Allowances
                                        </th>

                                        <th class="kp-number-column">
                                            Gross Salary
                                        </th>

                                        <th class="kp-number-column">
                                            Deductions
                                        </th>

                                        <th class="kp-number-column">
                                            Net Salary
                                        </th>

                                        <th class="kp-number-column">
                                            Employer Contributions
                                        </th>

                                        <th class="kp-number-column">
                                            Employer Cost
                                        </th>

                                    </tr>
                                </thead>


                                <tbody>

                                    @foreach($report['rows'] as $index => $row)

                                        @php
                                            $employee =
                                                $row['employee']
                                                ?? $row['employee_name']
                                                ?? 'Employee';

                                            $employeeNumber =
                                                $row['employee_number']
                                                ?? $row['staff_number']
                                                ?? null;

                                            $department =
                                                $row['department']
                                                ?? '—';

                                            $position =
                                                $row['position']
                                                ?? '—';

                                            $basic =
                                                $row['basic_salary']
                                                ?? 0;

                                            $housing =
                                                $row['housing_allowance']
                                                ?? 0;

                                            $transport =
                                                $row['transport_allowance']
                                                ?? 0;

                                            $otherAllowances =
                                                $row['other_allowances']
                                                ?? 0;

                                            $gross =
                                                $row['gross_salary']
                                                ?? 0;

                                            $employeeDeductions =
                                                $row['employee_deductions']
                                                ?? $row['deductions']
                                                ?? 0;

                                            $net =
                                                $row['net_salary']
                                                ?? 0;

                                            $employerContributions =
                                                $row['employer_contributions']
                                                ?? 0;

                                            $totalEmployerCost =
                                                $row['total_employer_cost']
                                                ?? $row['employer_cost']
                                                ?? ($gross + $employerContributions);
                                        @endphp

                                        <tr>

                                            {{-- # --}}
                                            <td class="kp-row-number">
                                                {{ $index + 1 }}
                                            </td>


                                            {{-- Employee --}}
                                            <td>

                                                <div class="kp-employee-cell">

                                                    <div class="kp-employee-avatar">
                                                        {{ strtoupper(substr(trim($employee), 0, 1)) }}
                                                    </div>

                                                    <div class="kp-employee-details">

                                                        <strong>
                                                            {{ $employee }}
                                                        </strong>

                                                        @if($employeeNumber)
                                                            <span>
                                                                {{ $employeeNumber }}
                                                            </span>
                                                        @else
                                                            <span>
                                                                Payroll employee
                                                            </span>
                                                        @endif

                                                    </div>

                                                </div>

                                            </td>


                                            {{-- Department --}}
                                            <td>
                                                @if($department !== '—')
                                                    <span class="kp-info-value">
                                                        {{ $department }}
                                                    </span>
                                                @else
                                                    <span class="kp-muted">
                                                        Not assigned
                                                    </span>
                                                @endif
                                            </td>


                                            {{-- Position --}}
                                            <td>
                                                @if($position !== '—')
                                                    <span class="kp-info-value">
                                                        {{ $position }}
                                                    </span>
                                                @else
                                                    <span class="kp-muted">
                                                        Not assigned
                                                    </span>
                                                @endif
                                            </td>


                                            {{-- Basic --}}
                                            <td class="kp-number">
                                                KSh {{ number_format((float) $basic, 2) }}
                                            </td>


                                            {{-- Housing --}}
                                            <td class="kp-number">
                                                KSh {{ number_format((float) $housing, 2) }}
                                            </td>


                                            {{-- Transport --}}
                                            <td class="kp-number">
                                                KSh {{ number_format((float) $transport, 2) }}
                                            </td>


                                            {{-- Other Allowances --}}
                                            <td class="kp-number">
                                                KSh {{ number_format((float) $otherAllowances, 2) }}
                                            </td>


                                            {{-- Gross --}}
                                            <td class="kp-number kp-strong-number">
                                                KSh {{ number_format((float) $gross, 2) }}
                                            </td>


                                            {{-- Deductions --}}
                                            <td class="kp-number kp-deduction-number">
                                                KSh {{ number_format((float) $employeeDeductions, 2) }}
                                            </td>


                                            {{-- Net --}}
                                            <td class="kp-number kp-net-number">
                                                KSh {{ number_format((float) $net, 2) }}
                                            </td>


                                            {{-- Employer Contributions --}}
                                            <td class="kp-number">
                                                KSh {{ number_format((float) $employerContributions, 2) }}
                                            </td>


                                            {{-- Employer Cost --}}
                                            <td class="kp-number kp-cost-number">
                                                KSh {{ number_format((float) $totalEmployerCost, 2) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>


                                {{-- Grand Totals --}}
                                <tfoot>

                                    <tr>

                                        <th colspan="4">
                                            Grand Total
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) $basicSalary, 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) ($summary['total_housing_allowance'] ?? $summary['housing_allowance'] ?? 0), 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) ($summary['total_transport_allowance'] ?? $summary['transport_allowance'] ?? 0), 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) ($summary['total_other_allowances'] ?? $summary['other_allowances'] ?? 0), 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) $grossSalary, 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) $deductions, 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) $netSalary, 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) ($summary['total_employer_contributions'] ?? $summary['employer_contributions'] ?? 0), 2) }}
                                        </th>

                                        <th class="kp-number">
                                            KSh {{ number_format((float) $employerCost, 2) }}
                                        </th>

                                    </tr>

                                </tfoot>

                            </table>

                        @else

                            <div class="kp-empty-state">

                                <div class="kp-empty-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                                        <path d="M7 8h10"/>
                                        <path d="M7 12h5"/>
                                        <path d="M7 16h3"/>
                                    </svg>
                                </div>

                                <h3>
                                    No salary records found
                                </h3>

                                <p>
                                    No processed payroll records match the selected
                                    payroll period and filters. Try another payroll
                                    period or adjust your filters.
                                </p>

                                <a
                                    href="{{ route('reports.salary.index') }}"
                                    class="kp-secondary-button"
                                >
                                    Clear Filters
                                </a>

                            </div>

                        @endif

                    </div>


                    {{-- ====================================================
                         REPORT FOOTER / AVERAGES
                    ===================================================== --}}
                    @if(count($report['rows'] ?? []))

                        <div class="kp-report-footer">

                            <div class="kp-footer-stat">
                                <span>Average Basic Salary</span>
                                <strong>
                                    KSh {{ number_format((float) $averageBasic, 2) }}
                                </strong>
                            </div>

                            <div class="kp-footer-stat">
                                <span>Average Gross Salary</span>
                                <strong>
                                    KSh {{ number_format((float) $averageGross, 2) }}
                                </strong>
                            </div>

                            <div class="kp-footer-stat">
                                <span>Total Net Salary</span>
                                <strong>
                                    KSh {{ number_format((float) $netSalary, 2) }}
                                </strong>
                            </div>

                            <div class="kp-footer-stat kp-footer-highlight">
                                <span>Total Employer Cost</span>
                                <strong>
                                    KSh {{ number_format((float) $employerCost, 2) }}
                                </strong>
                            </div>

                        </div>

                    @endif

                </div>

            @else

                {{-- ========================================================
                     INITIAL EMPTY STATE
                ========================================================= --}}
                <div class="kp-initial-state">

                    <div class="kp-initial-icon">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M7 8h10"/>
                            <path d="M7 12h4"/>
                            <path d="M7 16h3"/>
                            <path d="M15 12h2"/>
                            <path d="M15 16h2"/>
                        </svg>

                    </div>

                    <h3>
                        Generate Salary Report
                    </h3>

                    <p>
                        Select a payroll period above to view employee salary
                        details, allowances, deductions, net pay and employer cost.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- ================================================================
         PAGE STYLES
    ================================================================= --}}
    <style>
        .kp-salary-page {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dce6ea;
            --kp-text: #18323b;
            --kp-muted: #6b7d84;
            --kp-success: #18794e;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #ffffff;
            --kp-background: #f5f8f9;

            width: 100%;
            max-width: none;
            padding: 18px 20px 32px;
            color: var(--kp-text);
            font-size: 16px;
            box-sizing: border-box;
        }

        .kp-salary-page *,
        .kp-salary-page *::before,
        .kp-salary-page *::after {
            box-sizing: border-box;
        }


        /* ================================================================
           HEADER
        ================================================================= */

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-breadcrumb-separator {
            color: #a8b6bb;
        }

        .kp-heading-row {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .kp-heading-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e7ed;
            border-radius: 11px;
        }

        .kp-heading-icon svg {
            width: 23px;
            height: 23px;
            stroke-width: 1.7;
        }

        .kp-heading-row h1 {
            margin: 0;
            color: #102c35;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -0.02em;
        }

        .kp-heading-row p {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.45;
        }


        /* ================================================================
           BUTTONS
        ================================================================= */

        .kp-primary-button,
        .kp-secondary-button,
        .kp-filter-button,
        .kp-clear-button,
        .kp-print-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition:
                background-color .18s ease,
                border-color .18s ease,
                color .18s ease,
                transform .18s ease,
                box-shadow .18s ease;
        }

        .kp-primary-button {
            color: #fff;
            background: var(--kp-primary);
            border: 1px solid var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, .14);
        }

        .kp-primary-button:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .kp-primary-button svg,
        .kp-secondary-button svg,
        .kp-filter-button svg,
        .kp-print-button svg {
            width: 17px;
            height: 17px;
            stroke-width: 2;
        }


        .kp-print-button {
            min-height: 36px;
            padding: 0 12px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #cfe2e8;
            font-size: 13px;
        }

        .kp-print-button:hover {
            background: #deedf1;
            border-color: #b8d1d9;
        }


        .kp-secondary-button {
            color: #526970;
            background: #fff;
            border: 1px solid #ccdadd;
        }

        .kp-secondary-button:hover {
            color: var(--kp-primary);
            border-color: #9eb8c1;
            background: #f9fbfc;
        }


        /* ================================================================
           REPORT CARD
        ================================================================= */

        .kp-report-card,
        .kp-directory-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow:
                0 3px 7px rgba(17, 40, 48, .05),
                5px 5px 0 rgba(13, 65, 84, .035);
        }

        .kp-card-top-line {
            width: 100%;
            height: 4px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #17647e,
                var(--kp-primary)
            );
        }

        .kp-report-header,
        .kp-directory-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 19px 21px 16px;
        }

        .kp-report-header h2,
        .kp-directory-header h2 {
            margin: 0;
            color: #17313a;
            font-size: 19px;
            line-height: 1.3;
            font-weight: 750;
        }

        .kp-report-header p,
        .kp-directory-header p {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-result-count {
            padding: 7px 11px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d6e7ec;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }


        /* ================================================================
           FILTERS
        ================================================================= */

        .kp-filter-panel {
            display: grid;
            grid-template-columns:
                minmax(210px, 1.25fr)
                minmax(150px, 1fr)
                minmax(180px, 1.2fr)
                minmax(150px, 1fr)
                minmax(150px, 1fr)
                auto;

            align-items: end;
            gap: 12px;
            margin: 0 20px 18px;
            padding: 15px;
            background: #f7fafb;
            border: 1px solid #e1eaed;
            border-radius: 9px;
        }

        .kp-filter-group label {
            display: block;
            margin-bottom: 6px;
            color: #405861;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-filter-panel input,
        .kp-filter-panel select {
            width: 100%;
            height: 41px;
            padding: 0 11px;
            color: #243b43;
            background: #fff;
            border: 1px solid #cedde2;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            transition:
                border-color .18s ease,
                box-shadow .18s ease;
        }

        .kp-filter-panel input:focus,
        .kp-filter-panel select:focus {
            border-color: #5f8d9d;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kp-filter-button {
            color: #fff;
            background: var(--kp-primary);
            border: 1px solid var(--kp-primary);
        }

        .kp-filter-button:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-clear-button {
            color: #526970;
            background: #fff;
            border: 1px solid #ccdadd;
        }

        .kp-clear-button:hover {
            color: var(--kp-primary);
            border-color: #9eb8c1;
            background: #f9fbfc;
        }


        /* ================================================================
           STATISTICS
        ================================================================= */

        .kp-stats-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 14px;
            margin: 0 20px 20px;
        }

        .kp-stat-card {
            position: relative;
            min-width: 0;
            min-height: 116px;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow:
                0 2px 4px rgba(17, 40, 48, .04),
                4px 4px 0 rgba(13, 65, 84, .045);
        }

        .kp-stat-accent {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--kp-primary);
        }

        .kp-stat-basic .kp-stat-accent {
            background: #3c7184;
        }

        .kp-stat-gross .kp-stat-accent {
            background: #17647e;
        }

        .kp-stat-deductions .kp-stat-accent {
            background: #a56e00;
        }

        .kp-stat-net .kp-stat-accent {
            background: #25845b;
        }

        .kp-stat-cost .kp-stat-accent {
            background: #5f657f;
        }

        .kp-stat-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 116px;
            padding: 20px;
        }

        .kp-stat-label {
            display: block;
            margin-bottom: 7px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 650;
            line-height: 1.25;
        }

        .kp-stat-content strong {
            display: block;
            overflow: hidden;
            color: #102d36;
            font-size: 20px;
            line-height: 1.15;
            font-weight: 760;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-stat-card:first-child .kp-stat-content strong {
            font-size: 28px;
        }

        .kp-stat-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .kp-stat-icon svg {
            width: 21px;
            height: 21px;
            stroke-width: 1.7;
        }


        /* ================================================================
           TABLE
        ================================================================= */

        .kp-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-top: 1px solid #e6edef;
        }

        .kp-table {
            width: 100%;
            min-width: 1540px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 13px;
            color: #60737b;
            background: #f8fafb;
            border-bottom: 1px solid #dfe8eb;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .045em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 13px 13px;
            border-bottom: 1px solid #e8eef0;
            color: #344c55;
            font-size: 13px;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background-color .16s ease;
        }

        .kp-table tbody tr:hover {
            background: #fbfcfd;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-table tfoot th {
            padding: 14px 13px;
            color: #183740;
            background: #f1f6f8;
            border-top: 2px solid #d4e2e6;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-row-number {
            width: 38px;
            color: #82939a !important;
            font-size: 12px !important;
            font-weight: 700;
            text-align: center;
        }

        .kp-number-column {
            text-align: right !important;
        }

        .kp-number {
            color: #344c55 !important;
            font-size: 13px !important;
            font-variant-numeric: tabular-nums;
            text-align: right;
            white-space: nowrap;
        }

        .kp-strong-number {
            color: #193e49 !important;
            font-weight: 750;
        }

        .kp-deduction-number {
            color: #8b5e00 !important;
        }

        .kp-net-number {
            color: #176746 !important;
            font-weight: 800;
        }

        .kp-cost-number {
            color: #39445c !important;
            font-weight: 750;
        }


        /* ================================================================
           EMPLOYEE CELL
        ================================================================= */

        .kp-employee-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 190px;
        }

        .kp-employee-avatar {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 800;
        }

        .kp-employee-details {
            min-width: 0;
        }

        .kp-employee-details strong {
            display: block;
            overflow: hidden;
            color: #173942;
            font-size: 14px;
            font-weight: 750;
            line-height: 1.3;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-employee-details span {
            display: block;
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 11px;
            line-height: 1.3;
        }

        .kp-info-value {
            color: #405760;
            font-size: 13px;
            line-height: 1.35;
        }

        .kp-muted {
            color: #8a999e !important;
            font-style: italic;
        }


        /* ================================================================
           FOOTER STATISTICS
        ================================================================= */

        .kp-report-footer {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            border-top: 1px solid #dfe8eb;
            background: #f8fafb;
        }

        .kp-footer-stat {
            padding: 15px 20px;
            border-right: 1px solid #dfe8eb;
        }

        .kp-footer-stat:last-child {
            border-right: 0;
        }

        .kp-footer-stat span {
            display: block;
            margin-bottom: 5px;
            color: #71838a;
            font-size: 12px;
            font-weight: 650;
        }

        .kp-footer-stat strong {
            display: block;
            color: #233f48;
            font-size: 15px;
            font-weight: 800;
        }

        .kp-footer-highlight {
            background: #f1f6f8;
        }

        .kp-footer-highlight strong {
            color: var(--kp-primary);
        }


        /* ================================================================
           EMPTY STATES
        ================================================================= */

        .kp-empty-state,
        .kp-initial-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 330px;
            padding: 35px 20px;
            text-align: center;
        }

        .kp-initial-state {
            min-height: 310px;
            border-top: 1px solid #e6edef;
        }

        .kp-empty-icon,
        .kp-initial-icon {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 14px;
        }

        .kp-empty-icon svg,
        .kp-initial-icon svg {
            width: 29px;
            height: 29px;
            stroke-width: 1.5;
        }

        .kp-empty-state h3,
        .kp-initial-state h3 {
            margin: 0;
            color: #263f47;
            font-size: 18px;
            font-weight: 750;
        }

        .kp-empty-state p,
        .kp-initial-state p {
            max-width: 520px;
            margin: 7px auto 18px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }


        /* ================================================================
           RESPONSIVE
        ================================================================= */

        @media (max-width: 1450px) {

            .kp-stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-filter-panel {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
            }

            .kp-filter-actions {
                justify-content: flex-start;
            }
        }


        @media (max-width: 1000px) {

            .kp-filter-panel {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: span 2;
            }

            .kp-report-footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-footer-stat:nth-child(2) {
                border-right: 0;
            }

            .kp-footer-stat:nth-child(-n+2) {
                border-bottom: 1px solid #dfe8eb;
            }
        }


        @media (max-width: 800px) {

            .kp-salary-page {
                padding: 15px 14px 28px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-primary-button {
                width: 100%;
            }

            .kp-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                margin-left: 14px;
                margin-right: 14px;
            }

            .kp-report-header,
            .kp-directory-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: space-between;
            }

            .kp-filter-panel {
                grid-template-columns: 1fr;
                margin-left: 14px;
                margin-right: 14px;
            }

            .kp-filter-actions {
                grid-column: auto;
                width: 100%;
            }

            .kp-filter-button,
            .kp-clear-button {
                flex: 1;
            }
        }


        @media (max-width: 520px) {

            .kp-heading-row {
                align-items: flex-start;
            }

            .kp-heading-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .kp-heading-row h1 {
                font-size: 22px;
            }

            .kp-heading-row p {
                font-size: 14px;
            }

            .kp-stats-grid {
                grid-template-columns: 1fr;
            }

            .kp-report-header,
            .kp-directory-header {
                padding: 17px 15px 14px;
            }

            .kp-filter-panel {
                margin-left: 12px;
                margin-right: 12px;
                padding: 12px;
            }

            .kp-report-footer {
                grid-template-columns: 1fr;
            }

            .kp-footer-stat {
                border-right: 0 !important;
                border-bottom: 1px solid #dfe8eb;
            }

            .kp-footer-stat:last-child {
                border-bottom: 0;
            }
        }
    </style>

</x-app-layout>