<x-app-layout title="Employee Payroll Report">

    <style>
        .kp-employee-report {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-muted: #64748b;
            --kp-border: #e2e8f0;
            --kp-bg: #f8fafc;
            color: #1e293b;
            font-size: 16px;
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 12px 16px 28px;
            box-sizing: border-box;
        }

        .kp-employee-report * {
            box-sizing: border-box;
        }

        .kp-report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .kp-report-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .kp-report-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            color: var(--kp-primary);
            flex-shrink: 0;
        }

        .kp-report-icon svg {
            width: 25px;
            height: 25px;
        }

        .kp-report-title {
            margin: 0;
            color: #0f172a;
            font-size: 24px;
            line-height: 1.3;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .kp-report-subtitle {
            color: var(--kp-muted);
            font-size: 14px;
            margin: 5px 0 0;
        }

        .kp-report-actions {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 9px;
            flex-wrap: wrap;
        }

        .kp-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 15px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: .15s ease;
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: #fff;
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: #fff;
        }

        .kp-btn-light {
            background: #fff;
            color: #334155;
            border-color: #cbd5e1;
        }

        .kp-btn-light:hover {
            background: #f1f5f9;
        }

        .kp-report-alert {
            border: 1px solid #fde68a;
            background: #fffbeb;
            color: #92400e;
            border-radius: 11px;
            padding: 13px 15px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .kp-report-alert strong {
            display: block;
            margin-bottom: 3px;
        }

        .kp-filter-card {
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            padding: 18px;
            margin-bottom: 20px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
        }

        .kp-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .kp-section-heading h2 {
            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
            margin: 0;
        }

        .kp-section-heading p {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns: minmax(200px, 1.4fr) repeat(2, minmax(180px, 1fr)) auto;
            gap: 13px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            font-size: 13px;
            color: #475569;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .kp-field select,
        .kp-field input {
            width: 100%;
            min-width: 0;
            height: 43px;
            padding: 9px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            font-size: 14px;
            outline: none;
        }

        .kp-field select:focus,
        .kp-field input:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-filter-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .kp-summary-card {
            position: relative;
            overflow: hidden;
            min-width: 0;
            min-height: 125px;
            padding: 17px;
            border-radius: 12px;
            border: 1px solid transparent;
        }

        .kp-summary-card::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            right: -28px;
            bottom: -35px;
            background: currentColor;
            opacity: .055;
        }

        .kp-card-blue {
            background: #eff6ff;
            color: #1d4ed8;
            border-color: #dbeafe;
        }

        .kp-card-green {
            background: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .kp-card-purple {
            background: #f5f3ff;
            color: #6d28d9;
            border-color: #ddd6fe;
        }

        .kp-card-orange {
            background: #fff7ed;
            color: #c2410c;
            border-color: #fed7aa;
        }

        .kp-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 13px;
        }

        .kp-summary-label {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
        }

        .kp-summary-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .8);
            flex-shrink: 0;
        }

        .kp-summary-icon svg {
            width: 19px;
            height: 19px;
        }

        .kp-summary-value {
            color: #0f172a;
            font-size: clamp(19px, 2vw, 25px);
            font-weight: 800;
            letter-spacing: -.5px;
            overflow-wrap: anywhere;
            line-height: 1.25;
        }

        .kp-summary-foot {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }

        .kp-table-card {
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
        }

        .kp-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 17px 18px;
            border-bottom: 1px solid var(--kp-border);
            flex-wrap: wrap;
        }

        .kp-table-header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .kp-table-header p {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--kp-muted);
        }

        .kp-table-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .kp-payroll-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
            white-space: nowrap;
        }

        .kp-payroll-table thead th {
            padding: 12px 13px;
            text-align: left;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .45px;
            font-weight: 800;
        }

        .kp-payroll-table thead th.kp-number,
        .kp-payroll-table tbody td.kp-number,
        .kp-payroll-table tfoot td.kp-number {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .kp-payroll-table tbody td {
            padding: 13px;
            border-bottom: 1px solid #eef2f7;
            color: #334155;
            vertical-align: middle;
        }

        .kp-payroll-table tbody tr:hover {
            background: #f8fafc;
        }

        .kp-payroll-table tbody tr:last-child td {
            border-bottom: none;
        }

        .kp-employee-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 200px;
        }

        .kp-employee-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e0f2fe;
            color: #075985;
            font-size: 12px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .kp-employee-name {
            color: #0f172a;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-employee-number {
            color: #64748b;
            font-size: 11px;
            margin-top: 3px;
        }

        .kp-money {
            font-variant-numeric: tabular-nums;
        }

        .kp-positive {
            color: #047857 !important;
            font-weight: 800;
        }

        .kp-deduction {
            color: #b91c1c !important;
        }

        .kp-net-pill {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 7px;
            background: #ecfdf5;
            color: #047857;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .kp-payroll-table tfoot td {
            padding: 14px 13px;
            background: #f1f5f9;
            border-top: 1px solid #cbd5e1;
            color: #0f172a;
            font-weight: 800;
        }

        .kp-empty-state {
            text-align: center;
            padding: 48px 20px;
        }

        .kp-empty-icon {
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            border-radius: 16px;
            background: #f1f5f9;
            color: #64748b;
        }

        .kp-empty-icon svg {
            width: 28px;
            height: 28px;
        }

        .kp-empty-state h3 {
            margin: 0 0 7px;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .kp-empty-state p {
            margin: 0;
            font-size: 14px;
            color: #64748b;
        }

        .kp-report-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 18px;
            border-top: 1px solid var(--kp-border);
            color: #64748b;
            font-size: 12px;
        }

        @media (max-width: 1150px) {
            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .kp-employee-report {
                padding: 10px 8px 22px;
            }

            .kp-report-title {
                font-size: 21px;
            }

            .kp-report-header {
                align-items: flex-start;
            }

            .kp-report-actions {
                width: 100%;
            }

            .kp-report-actions .kp-btn {
                flex: 1;
            }

            .kp-filter-card {
                padding: 14px;
            }

            .kp-filter-grid,
            .kp-summary-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-filter-actions {
                width: 100%;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

            .kp-summary-card {
                min-height: 110px;
            }
        }

        @media print {
            @page {
                size: landscape;
                margin: 10mm;
            }

            .kp-employee-report {
                padding: 0;
                font-size: 11px;
            }

            .kp-no-print,
            .kp-filter-card {
                display: none !important;
            }

            .kp-report-header {
                margin-bottom: 12px;
            }

            .kp-report-title {
                font-size: 20px;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
                margin-bottom: 12px;
            }

            .kp-summary-card {
                min-height: auto;
                padding: 10px;
                break-inside: avoid;
            }

            .kp-summary-value {
                font-size: 17px;
            }

            .kp-table-card {
                box-shadow: none;
                overflow: visible;
            }

            .kp-table-scroll {
                overflow: visible;
            }

            .kp-payroll-table {
                white-space: normal;
                font-size: 9px;
            }

            .kp-payroll-table thead th,
            .kp-payroll-table tbody td,
            .kp-payroll-table tfoot td {
                padding: 6px 5px;
            }

            .kp-payroll-table thead {
                display: table-header-group;
            }

            .kp-payroll-table tr {
                break-inside: avoid;
            }

            .kp-employee-avatar {
                display: none;
            }

            .kp-employee-cell {
                min-width: 0;
            }

            .kp-net-pill {
                padding: 0;
                background: transparent;
            }

            .kp-report-footer {
                padding: 8px 0;
            }
        }
    </style>

    @php
        $period = $report['period'] ?? null;
        $payrollRun = $report['payroll_run'] ?? null;
        $rows = $report['rows'] ?? collect();
        $totals = $report['totals'] ?? [];

        $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

        $periodLabel = function ($item) {
            if (!$item) {
                return 'No period selected';
            }

            $name = data_get($item, 'name')
                ?? data_get($item, 'period_name')
                ?? data_get($item, 'title');

            $start = data_get($item, 'start_date');
            $end = data_get($item, 'end_date');

            if ($name) {
                return $name;
            }

            if ($start && $end) {
                try {
                    return \Illuminate\Support\Carbon::parse($start)->format('d M Y')
                        . ' - '
                        . \Illuminate\Support\Carbon::parse($end)->format('d M Y');
                } catch (\Throwable $e) {
                    return 'Payroll Period #' . $item->id;
                }
            }

            return 'Payroll Period #' . $item->id;
        };

        $initials = function ($name) {
            $parts = preg_split('/\s+/', trim((string) $name));
            $letters = '';

            foreach (array_slice($parts ?: [], 0, 2) as $part) {
                $letters .= mb_substr($part, 0, 1);
            }

            return mb_strtoupper($letters ?: 'EM');
        };

        $selectedPeriodId = (string) old(
            'payroll_period_id',
            request('payroll_period_id', '')
        );

        $selectedEmployeeId = (string) old(
            'employee_id',
            request('employee_id', '')
        );

        $selectedDepartmentId = (string) old(
            'department_id',
            request('department_id', '')
        );
    @endphp

    <div class="kp-employee-report">

        {{-- Page Header --}}
        <div class="kp-report-header">
            <div class="kp-report-heading">
                <div class="kp-report-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                        <path d="M8 9h8M8 13h3M8 16h8"></path>
                        <path d="M16 12l1.5 1.5L20 11"></path>
                    </svg>
                </div>

                <div>
                    <h1 class="kp-report-title">Employee Payroll Report</h1>
                    <p class="kp-report-subtitle">
                        Review employee earnings, statutory deductions and net pay.
                    </p>
                </div>
            </div>

            <div class="kp-report-actions kp-no-print">
                <button type="button" class="kp-btn kp-btn-light"
                        onclick="window.print()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9V3h12v6"></path>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <path d="M6 14h12v7H6z"></path>
                    </svg>
                    Print
                </button>

                @if($period)
                    <a class="kp-btn kp-btn-primary"
                       href="{{ route('reports.employee-payroll.print', request()->query()) }}"
                       target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 3h7v7"></path>
                            <path d="M10 14 21 3"></path>
                            <path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"></path>
                        </svg>
                        Print Report
                    </a>
                @endif
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="kp-report-alert">
                <strong>Please review your filters.</strong>
                <ul style="margin: 5px 0 0 18px; padding: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Filters --}}
        <div class="kp-filter-card kp-no-print">
            <div class="kp-section-heading">
                <div>
                    <h2>Report Filters</h2>
                    <p>Select a payroll period and optionally narrow the results.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('reports.employee-payroll.index') }}">
                <div class="kp-filter-grid">

                    <div class="kp-field">
                        <label for="payroll_period_id">Payroll Period <span style="color:#dc2626">*</span></label>
                        <select id="payroll_period_id" name="payroll_period_id" required>
                            <option value="">Select payroll period</option>
                            @foreach($periods as $item)
                                <option value="{{ $item->id }}"
                                    @selected($selectedPeriodId === (string) $item->id)>
                                    {{ $periodLabel($item) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kp-field">
                        <label for="employee_id">Employee</label>
                        <select id="employee_id" name="employee_id">
                            <option value="">All employees</option>
                            @foreach($employees as $employee)
                                @php
                                    $employeeLabel = data_get($employee, 'name')
                                        ?? trim(
                                            (data_get($employee, 'first_name', '') . ' ' .
                                            data_get($employee, 'last_name', ''))
                                        );

                                    $employeeNumber = data_get($employee, 'employee_number')
                                        ?? data_get($employee, 'staff_number')
                                        ?? data_get($employee, 'employee_no');
                                @endphp
                                <option value="{{ $employee->id }}"
                                    @selected($selectedEmployeeId === (string) $employee->id)>
                                    {{ $employeeLabel ?: 'Employee #' . $employee->id }}
                                    @if($employeeNumber)
                                        — {{ $employeeNumber }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kp-field">
                        <label for="department_id">Department</label>
                        <select id="department_id" name="department_id">
                            <option value="">All departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}"
                                    @selected($selectedDepartmentId === (string) $department->id)>
                                    {{ $department->name ?? ('Department #' . $department->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kp-filter-actions">
                        <button type="submit" class="kp-btn kp-btn-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m16 16 4 4"></path>
                            </svg>
                            Generate
                        </button>

                        <a href="{{ route('reports.employee-payroll.index') }}"
                           class="kp-btn kp-btn-light">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- Report state --}}
        @if(!$period)
            <div class="kp-report-alert">
                <strong>Select a payroll period to begin.</strong>
                Choose a payroll period above and click Generate to view the saved employee payroll results.
            </div>
        @elseif(!$payrollRun)
            <div class="kp-report-alert">
                <strong>No completed payroll run found for this period.</strong>
                The selected period does not have a payroll run in a reportable status. Process or approve payroll before generating this report.
            </div>
        @endif

        {{-- Summary Cards --}}
        <div class="kp-summary-grid">

            <div class="kp-summary-card kp-card-blue">
                <div class="kp-summary-top">
                    <div class="kp-summary-label">Employees Listed</div>
                    <div class="kp-summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="8" r="3.5"></circle>
                            <path d="M2.5 20v-1.5A5.5 5.5 0 0 1 8 13h2a5.5 5.5 0 0 1 5.5 5.5V20"></path>
                            <path d="M16 4.8a3.5 3.5 0 0 1 0 6.5M18 14a5 5 0 0 1 3.5 4.5V20"></path>
                        </svg>
                    </div>
                </div>
                <div class="kp-summary-value">
                    {{ number_format((int) ($totals['employee_count'] ?? $rows->count())) }}
                </div>
                <div class="kp-summary-foot">Employees included in this report</div>
            </div>

            <div class="kp-summary-card kp-card-green">
                <div class="kp-summary-top">
                    <div class="kp-summary-label">Total Gross Pay</div>
                    <div class="kp-summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="M7 9h.01M17 15h.01M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="kp-summary-value">{{ $money($totals['gross_pay'] ?? 0) }}</div>
                <div class="kp-summary-foot">Total earnings before deductions</div>
            </div>

            <div class="kp-summary-card kp-card-orange">
                <div class="kp-summary-top">
                    <div class="kp-summary-label">Total Deductions</div>
                    <div class="kp-summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M7 12h10"></path>
                        </svg>
                    </div>
                </div>
                <div class="kp-summary-value">{{ $money($totals['total_deductions'] ?? 0) }}</div>
                <div class="kp-summary-foot">Statutory and other deductions</div>
            </div>

            <div class="kp-summary-card kp-card-purple">
                <div class="kp-summary-top">
                    <div class="kp-summary-label">Total Net Pay</div>
                    <div class="kp-summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M17 6H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                </div>
                <div class="kp-summary-value">{{ $money($totals['net_pay'] ?? 0) }}</div>
                <div class="kp-summary-foot">Net amount payable to employees</div>
            </div>

        </div>

        {{-- Payroll Table --}}
        <div class="kp-table-card">

            <div class="kp-table-header">
                <div>
                    <h2>Employee Payroll Details</h2>
                    <p>
                        @if($period)
                            Period: <strong>{{ $periodLabel($period) }}</strong>
                        @else
                            Select a period to view employee payroll details.
                        @endif
                    </p>
                </div>

                <div class="kp-table-badge">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M4 5h16M4 10h16M4 15h10M4 20h10"></path>
                    </svg>
                    {{ number_format($rows->count()) }} record(s)
                </div>
            </div>

            @if($rows->isNotEmpty())
                <div class="kp-table-scroll">
                    <table class="kp-payroll-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th class="kp-number">Basic Salary</th>
                                <th class="kp-number">Allowances</th>
                                <th class="kp-number">Gross Pay</th>
                                <th class="kp-number">PAYE</th>
                                <th class="kp-number">NSSF</th>
                                <th class="kp-number">SHIF</th>
                                <th class="kp-number">Housing Levy</th>
                                <th class="kp-number">Pension</th>
                                <th class="kp-number">Other Deductions</th>
                                <th class="kp-number">Total Deductions</th>
                                <th class="kp-number">Net Pay</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($rows as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="kp-employee-cell">
                                            <div class="kp-employee-avatar">
                                                {{ $initials($row['employee_name'] ?? 'Employee') }}
                                            </div>
                                            <div>
                                                <div class="kp-employee-name">
                                                    {{ $row['employee_name'] ?? '—' }}
                                                </div>
                                                <div class="kp-employee-number">
                                                    {{ $row['employee_number'] ?? '—' }}
                                                    @if(!empty($row['department']) && $row['department'] !== '—')
                                                        · {{ $row['department'] }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="kp-number kp-money">{{ number_format((float) ($row['basic_salary'] ?? 0), 2) }}</td>
                                    <td class="kp-number kp-money">{{ number_format((float) ($row['allowances'] ?? 0), 2) }}</td>
                                    <td class="kp-number kp-money"><strong>{{ number_format((float) ($row['gross_pay'] ?? 0), 2) }}</strong></td>
                                    <td class="kp-number kp-money kp-deduction">{{ number_format((float) ($row['paye'] ?? 0), 2) }}</td>
                                    <td class="kp-number kp-money kp-deduction">{{ number_format((float) ($row['nssf'] ?? 0), 2) }}</td>
                                    <td class="kp-number kp-money kp-deduction">{{ number_format((float) ($row['shif'] ?? 0), 2) }}</td>
                                    <td class="kp-number kp-money kp-deduction">{{ number_format((float) ($row['housing_levy'] ?? 0), 2) }}</td>
                                    <td class="kp-number kp-money kp-deduction">{{ number_format((float) ($row['pension'] ?? 0), 2) }}</td>
                                    <td class="kp-number kp-money kp-deduction">
                                        {{ number_format(
                                            (float) ($row['loan_deductions'] ?? 0)
                                            + (float) ($row['advance_deductions'] ?? 0)
                                            + (float) ($row['other_deductions'] ?? 0),
                                            2
                                        ) }}
                                    </td>
                                    <td class="kp-number kp-money kp-deduction">
                                        {{ number_format((float) ($row['total_deductions'] ?? 0), 2) }}
                                    </td>
                                    <td class="kp-number">
                                        <span class="kp-net-pill">
                                            {{ number_format((float) ($row['net_pay'] ?? 0), 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2">TOTAL</td>
                                <td class="kp-number">{{ number_format((float) ($totals['basic_salary'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['allowances'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['gross_pay'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['paye'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['nssf'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['shif'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['housing_levy'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['pension'] ?? 0), 2) }}</td>
                                <td class="kp-number">
                                    {{ number_format(
                                        (float) ($totals['loan_deductions'] ?? 0)
                                        + (float) ($totals['advance_deductions'] ?? 0)
                                        + (float) ($totals['other_deductions'] ?? 0),
                                        2
                                    ) }}
                                </td>
                                <td class="kp-number">{{ number_format((float) ($totals['total_deductions'] ?? 0), 2) }}</td>
                                <td class="kp-number">{{ number_format((float) ($totals['net_pay'] ?? 0), 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="kp-empty-state">
                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M8 9h8M8 13h5"></path>
                        </svg>
                    </div>
                    <h3>No employee payroll records found</h3>
                    <p>
                        Select a payroll period with a completed payroll run, or adjust the employee and department filters.
                    </p>
                </div>
            @endif

            <div class="kp-report-footer">
                <span>
                    @if($period)
                        Payroll period: {{ $periodLabel($period) }}
                    @else
                        Employee Payroll Report
                    @endif
                </span>

                <span>
                    Generated: {{ now()->format('d M Y, H:i') }}
                </span>
            </div>

        </div>

    </div>

</x-app-layout>