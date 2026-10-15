<x-app-layout title="Employee Payroll History">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b6b84;

            --kp-border: #d8e3e7;
            --kp-border-dark: #c4d3d8;

            --kp-text: #17313b;
            --kp-muted: #6b7f87;

            --kp-success: #18794e;
            --kp-success-soft: #eaf7f0;

            --kp-warning: #a86400;
            --kp-warning-soft: #fff5df;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;

            --kp-info: #175cd3;
            --kp-info-soft: #eef4ff;

            --kp-purple: #6941c6;
            --kp-purple-soft: #f4f0ff;

            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;

            --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.08);
            --kp-shadow-lg: 0 14px 34px rgba(13, 65, 84, 0.11);
        }

        .kp-history-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 18px 20px 34px;
            color: var(--kp-text);
            font-size: 16px;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================ */

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;

            margin-bottom: 18px;
            padding: 17px 20px;

            border: 1px solid var(--kp-border);
            border-left: 4px solid var(--kp-primary);
            border-radius: 14px;

            background: #fff;
            color: var(--kp-text);

            box-shadow: var(--kp-shadow);
        }

        .kp-header-content {
            min-width: 0;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;

            margin-bottom: 8px;

            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .kp-breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 700;
        }

        .kp-breadcrumb a:hover {
            color: var(--kp-primary-dark);
            text-decoration: underline;
        }

        .kp-breadcrumb i {
            color: #9aabb1;
            font-size: 10px;
        }

        .kp-eyebrow {
            margin-bottom: 4px;

            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 850;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;

            color: var(--kp-primary-dark);
            font-size: 27px;
            line-height: 1.15;
            font-weight: 850;
            letter-spacing: -0.02em;
        }

        .kp-page-description {
            max-width: 850px;
            margin: 7px 0 0;

            color: var(--kp-muted);
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        /* ================================================================
           BUTTONS
        ================================================================ */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 42px;
            padding: 9px 14px;

            border: 1px solid transparent;
            border-radius: 10px;

            font-size: 15px;
            font-weight: 750;

            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;

            transition:
                background 0.18s ease,
                border-color 0.18s ease,
                color 0.18s ease,
                transform 0.18s ease,
                box-shadow 0.18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-outline {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border-dark);
        }

        .kp-btn-outline:hover {
            color: var(--kp-primary-dark);
            border-color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border-dark);
            box-shadow: none;
        }

        .kp-btn-light:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: var(--kp-primary);
        }

        /* ================================================================
           INFORMATION STRIP
        ================================================================ */

        .kp-info-strip {
            display: flex;
            align-items: flex-start;
            gap: 10px;

            margin-bottom: 18px;
            padding: 12px 14px;

            border: 1px solid #cfe0e6;
            border-radius: 12px;

            background: #f0f7f9;
            color: #315966;

            font-size: 14px;
            line-height: 1.5;
        }

        .kp-info-strip i {
            margin-top: 2px;
            color: var(--kp-primary);
        }

        /* ================================================================
           SEARCH CARD
        ================================================================ */

        .kp-search-card {
            margin-bottom: 18px;
            padding: 16px;

            border: 1px solid var(--kp-border);
            border-radius: 15px;

            background: #fff;
            box-shadow: var(--kp-shadow);
        }

        .kp-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;

            margin-bottom: 13px;
        }

        .kp-section-heading-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-section-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 35px;
            height: 35px;

            border-radius: 9px;

            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-section-title {
            margin: 0;

            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 850;
        }

        .kp-section-subtitle {
            margin: 2px 0 0;

            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns: 1.8fr 1.2fr 1fr auto;
            gap: 10px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;

            color: #36535e;
            font-size: 13px;
            font-weight: 750;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            min-height: 42px;

            padding: 9px 11px;

            border: 1px solid var(--kp-border-dark);
            border-radius: 9px;

            background: #fff;
            color: var(--kp-text);

            font-size: 15px;
            outline: none;

            transition:
                border-color 0.15s ease,
                box-shadow 0.15s ease;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.1);
        }

        .kp-filter-actions {
            display: flex;
            gap: 8px;
        }

        /* ================================================================
           RESULTS
        ================================================================ */

        .kp-results-card {
            overflow: hidden;

            border: 1px solid var(--kp-border);
            border-radius: 15px;

            background: #fff;
            box-shadow: var(--kp-shadow-lg);
        }

        .kp-results-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            padding: 15px 17px;

            border-bottom: 1px solid var(--kp-border);

            background: linear-gradient(
                180deg,
                #fff,
                #f9fbfc
            );
        }

        .kp-results-count {
            margin-top: 3px;

            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-readonly-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            padding: 6px 10px;

            border-radius: 999px;

            color: var(--kp-primary);
            background: var(--kp-primary-soft);

            font-size: 13px;
            font-weight: 800;
        }

        /* ================================================================
           TABLE
        ================================================================ */

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 1450px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 11px 12px;

            border-bottom: 1px solid var(--kp-border);

            background: #f6f9fa;
            color: #536a73;

            font-size: 11px;
            font-weight: 850;
            letter-spacing: 0.045em;

            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 12px;

            border-bottom: 1px solid #edf2f4;

            color: var(--kp-text);

            font-size: 14px;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background 0.15s ease;
        }

        .kp-table tbody tr:hover {
            background: #f8fbfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* ================================================================
           EMPLOYEE / PERIOD
        ================================================================ */

        .kp-employee-name {
            color: var(--kp-primary-dark);
            font-size: 14px;
            font-weight: 850;
        }

        .kp-employee-number {
            margin-top: 2px;

            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .kp-period-name {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 750;
        }

        .kp-period-code {
            margin-top: 2px;

            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-date {
            color: var(--kp-muted);
            font-size: 13px;
            white-space: nowrap;
        }

        /* ================================================================
           MONEY COLORS
        ================================================================ */

        .kp-money {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .kp-basic {
            color: var(--kp-primary);
            font-weight: 750;
        }

        .kp-gross {
            color: var(--kp-primary-dark);
            font-weight: 850;
        }

        .kp-deduction {
            color: var(--kp-danger);
            font-weight: 700;
        }

        .kp-net {
            color: var(--kp-success);
            font-weight: 850;
        }

        .kp-employer {
            color: var(--kp-purple);
            font-weight: 750;
        }

        /* ================================================================
           STATUS
        ================================================================ */

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 5px 8px;

            border-radius: 999px;

            font-size: 11px;
            font-weight: 850;
            white-space: nowrap;
        }

        .kp-status-calculated {
            color: var(--kp-info);
            background: var(--kp-info-soft);
        }

        .kp-status-reviewed {
            color: var(--kp-purple);
            background: var(--kp-purple-soft);
        }

        .kp-status-approved {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .kp-status-posted {
            color: #0b6b4f;
            background: #e6f6f0;
        }

        .kp-status-excluded {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        /* ================================================================
           RUN LINK / ACTION
        ================================================================ */

        .kp-run-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            color: var(--kp-primary);

            font-size: 13px;
            font-weight: 800;

            text-decoration: none;
        }

        .kp-run-link:hover {
            color: var(--kp-primary-dark);
            text-decoration: underline;
        }

        .kp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 34px;
            height: 34px;

            border: 1px solid var(--kp-border);
            border-radius: 8px;

            color: var(--kp-primary);
            background: #fff;

            text-decoration: none;

            transition: all 0.16s ease;
        }

        .kp-action:hover {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            transform: translateY(-1px);
        }

        /* ================================================================
           PAGINATION
        ================================================================ */

        .kp-pagination {
            padding: 13px 16px;
            border-top: 1px solid var(--kp-border);
        }

        /* ================================================================
           EMPTY STATE
        ================================================================ */

        .kp-empty {
            padding: 58px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 58px;
            height: 58px;
            margin-bottom: 13px;

            border-radius: 15px;

            color: var(--kp-primary);
            background: var(--kp-primary-soft);

            font-size: 23px;
        }

        .kp-empty h3 {
            margin: 0;

            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 850;
        }

        .kp-empty p {
            max-width: 590px;
            margin: 7px auto 0;

            color: var(--kp-muted);

            font-size: 14px;
            line-height: 1.55;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1100px) {
            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 850px) {
            .kp-history-page {
                padding: 13px 12px 28px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 560px) {
            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

            .kp-page-title {
                font-size: 23px;
            }

            .kp-page-description {
                font-size: 14px;
            }

            .kp-results-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="kp-history-page">

        {{-- ============================================================
             PAGE HEADER
        ============================================================= --}}
        <div class="kp-page-header">

            <div class="kp-header-content">

                <div class="kp-breadcrumb">
                    <a href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                    <i class="fa-solid fa-chevron-right"></i>

                    <span>Payroll</span>

                    <i class="fa-solid fa-chevron-right"></i>

                    <a href="{{ route('payroll-history.index') }}">
                        Payroll History
                    </a>

                    <i class="fa-solid fa-chevron-right"></i>

                    <span>Employee History</span>
                </div>

                <div class="kp-eyebrow">
                    Employee Payroll Records
                </div>

                <h1 class="kp-page-title">
                    Employee Payroll History
                </h1>

                <p class="kp-page-description">
                    Search historical payroll records by employee, payroll period and payroll item status.
                    Values are preserved from the original payroll calculations.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('payroll-history.index') }}"
                    class="kp-btn kp-btn-light"
                >
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Payroll History
                </a>

                <a
                    href="{{ route('payroll-runs.index') }}"
                    class="kp-btn kp-btn-light"
                >
                    <i class="fa-solid fa-calculator"></i>
                    Payroll Runs
                </a>

            </div>

        </div>

        {{-- ============================================================
             INFORMATION
        ============================================================= --}}
        <div class="kp-info-strip">

            <i class="fa-solid fa-circle-info"></i>

            <div>
                <strong>Historical snapshot data.</strong>
                Employee payroll values shown here come from
                <strong>PayrollRunItem</strong> snapshots. Changes to an employee's current salary,
                allowances or profile do not rewrite previously processed payroll records.
            </div>

        </div>

        {{-- ============================================================
             SEARCH
        ============================================================= --}}
        <div class="kp-search-card">

            <div class="kp-section-heading">

                <div class="kp-section-heading-left">

                    <div class="kp-section-icon">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>

                    <div>
                        <h2 class="kp-section-title">
                            Search Employee Payroll
                        </h2>

                        <p class="kp-section-subtitle">
                            Search using an employee name or employee number.
                        </p>
                    </div>

                </div>

            </div>

            <form
                method="GET"
                action="{{ route('payroll-history.employee-history') }}"
            >
                <div class="kp-filter-grid">

                    {{-- Employee --}}
                    <div class="kp-field">

                        <label for="search">
                            Employee
                        </label>

                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            class="kp-input"
                            placeholder="Employee name or employee number..."
                        >

                    </div>

                    {{-- Payroll Period --}}
                    <div class="kp-field">

                        <label for="payroll_period_id">
                            Payroll Period
                        </label>

                        <select
                            id="payroll_period_id"
                            name="payroll_period_id"
                            class="kp-select"
                        >
                            <option value="">
                                All payroll periods
                            </option>

                            @foreach ($payrollPeriods as $period)

                                <option
                                    value="{{ $period->id }}"
                                    @selected(
                                        (string) ($filters['payroll_period_id'] ?? '') ===
                                        (string) $period->id
                                    )
                                >
                                    {{ $period->name }}

                                    @if ($period->code)
                                        — {{ $period->code }}
                                    @endif
                                </option>

                            @endforeach
                        </select>

                    </div>

                    {{-- Status --}}
                    <div class="kp-field">

                        <label for="status">
                            Item Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="kp-select"
                        >
                            <option value="">
                                All statuses
                            </option>

                            @foreach ($itemStatuses as $itemStatus)

                                <option
                                    value="{{ $itemStatus }}"
                                    @selected(
                                        ($filters['status'] ?? '') === $itemStatus
                                    )
                                >
                                    {{ ucwords(str_replace('_', ' ', $itemStatus)) }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Actions --}}
                    <div class="kp-filter-actions">

                        <button
                            type="submit"
                            class="kp-btn kp-btn-primary"
                        >
                            <i class="fa-solid fa-magnifying-glass"></i>
                            Search
                        </button>

                        <a
                            href="{{ route('payroll-history.employee-history') }}"
                            class="kp-btn kp-btn-outline"
                            title="Clear filters"
                        >
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>

                    </div>

                </div>
            </form>

        </div>

        {{-- ============================================================
             RESULTS
        ============================================================= --}}
        <div class="kp-results-card">

            <div class="kp-results-header">

                <div>

                    <div class="kp-section-title">
                        Employee Payroll Records
                    </div>

                    <div class="kp-results-count">
                        Showing
                        <strong>{{ $employeeHistory->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $employeeHistory->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $employeeHistory->total() }}</strong>
                        historical employee records
                    </div>

                </div>

                <div class="kp-readonly-badge">
                    <i class="fa-solid fa-lock"></i>
                    Read Only
                </div>

            </div>

            @if ($employeeHistory->count())

                <div class="kp-table-wrap">

                    <table class="kp-table">

                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Payroll Period</th>
                                <th>Run</th>
                                <th>Basic Salary</th>
                                <th>Gross Pay</th>
                                <th>PAYE</th>
                                <th>NSSF</th>
                                <th>SHIF</th>
                                <th>Housing Levy</th>
                                <th>Other Deductions</th>
                                <th>Net Pay</th>
                                <th>Employer Contributions</th>
                                <th>Status</th>
                                <th>View</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($employeeHistory as $item)

                                @php
                                    $itemStatus = strtolower((string) $item->status);

                                    $itemStatusClass = match ($itemStatus) {
                                        'calculated' => 'kp-status-calculated',
                                        'reviewed' => 'kp-status-reviewed',
                                        'approved' => 'kp-status-approved',
                                        'posted' => 'kp-status-posted',
                                        'excluded' => 'kp-status-excluded',
                                        default => 'kp-status-calculated',
                                    };

                                    $otherDeductions =
                                        (float) ($item->loan_deductions ?? 0) +
                                        (float) ($item->advance_deductions ?? 0) +
                                        (float) ($item->pension_deductions ?? 0) +
                                        (float) ($item->other_deductions ?? 0);

                                    $payrollRun = $item->payrollRun;
                                    $period = $payrollRun?->payrollPeriod;
                                @endphp

                                <tr>

                                    {{-- Employee --}}
                                    <td>

                                        <div class="kp-employee-name">
                                            {{ $item->employee_name }}
                                        </div>

                                        <div class="kp-employee-number">
                                            {{ $item->employee_number ?: 'No employee number' }}
                                        </div>

                                    </td>

                                    {{-- Payroll Period --}}
                                    <td>

                                        @if ($period)

                                            <div class="kp-period-name">
                                                {{ $period->name }}
                                            </div>

                                            @if ($period->code)

                                                <div class="kp-period-code">
                                                    {{ $period->code }}
                                                </div>

                                            @endif

                                            @if ($period->start_date && $period->end_date)

                                                <div class="kp-date">
                                                    {{ $period->start_date->format('d M Y') }}
                                                    —
                                                    {{ $period->end_date->format('d M Y') }}
                                                </div>

                                            @endif

                                        @else

                                            <span class="kp-period-code">
                                                Period unavailable
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Payroll Run --}}
                                    <td>

                                        @if ($payrollRun)

                                            <a
                                                href="{{ route('payroll-history.show', $payrollRun) }}"
                                                class="kp-run-link"
                                            >
                                                {{ $payrollRun->run_number }}

                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>

                                        @else

                                            <span class="kp-period-code">
                                                —
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Basic Salary --}}
                                    <td>

                                        <span class="kp-money kp-basic">
                                            KSh
                                            {{ number_format((float) ($item->basic_salary ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- Gross --}}
                                    <td>

                                        <span class="kp-money kp-gross">
                                            KSh
                                            {{ number_format((float) ($item->gross_pay ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- PAYE --}}
                                    <td>

                                        <span class="kp-money kp-deduction">
                                            KSh
                                            {{ number_format((float) ($item->paye ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- NSSF --}}
                                    <td>

                                        <span class="kp-money kp-deduction">
                                            KSh
                                            {{ number_format((float) ($item->nssf ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- SHIF --}}
                                    <td>

                                        <span class="kp-money kp-deduction">
                                            KSh
                                            {{ number_format((float) ($item->shif ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- Housing Levy --}}
                                    <td>

                                        <span class="kp-money kp-deduction">
                                            KSh
                                            {{ number_format((float) ($item->housing_levy ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- Other Deductions --}}
                                    <td>

                                        <span class="kp-money kp-deduction">
                                            KSh
                                            {{ number_format($otherDeductions, 2) }}
                                        </span>

                                    </td>

                                    {{-- Net Pay --}}
                                    <td>

                                        <span class="kp-money kp-net">
                                            KSh
                                            {{ number_format((float) ($item->net_pay ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- Employer Contributions --}}
                                    <td>

                                        <span class="kp-money kp-employer">
                                            KSh
                                            {{ number_format((float) ($item->total_employer_contributions ?? 0), 2) }}
                                        </span>

                                    </td>

                                    {{-- Status --}}
                                    <td>

                                        <span class="kp-status {{ $itemStatusClass }}">

                                            {{ ucwords(str_replace('_', ' ', $itemStatus)) }}

                                        </span>

                                    </td>

                                    {{-- View --}}
                                    <td>

                                        @if ($item->employee_number)

                                            <a
                                                href="{{ route('payroll-history.employee', ['employeeNumber' => $item->employee_number]) }}"
                                                class="kp-action"
                                                title="View employee payroll history"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                        @else

                                            <span class="kp-period-code">
                                                —
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="kp-pagination">
                    {{ $employeeHistory->links() }}
                </div>

            @else

                {{-- ====================================================
                     EMPTY STATE
                ===================================================== --}}
                <div class="kp-empty">

                    <div class="kp-empty-icon">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>

                    <h3>
                        No Employee Payroll History Found
                    </h3>

                    <p>
                        No historical employee payroll records match the selected criteria.
                        Try another employee name, employee number, payroll period or status.
                    </p>

                    <div style="margin-top: 17px;">

                        <a
                            href="{{ route('payroll-history.index') }}"
                            class="kp-btn kp-btn-primary"
                        >
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            View Payroll History
                        </a>

                    </div>

                </div>

            @endif

        </div>

    </div>
</x-app-layout>