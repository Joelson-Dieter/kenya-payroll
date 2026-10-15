<x-app-layout title="Employee Payroll History">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-primary-light: #f4f9fa;

            --kp-border: #d8e4e8;
            --kp-border-dark: #c6d7dc;

            --kp-text: #17313b;
            --kp-muted: #647984;

            --kp-white: #ffffff;

            --kp-success: #177245;
            --kp-success-soft: #eaf7f0;

            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;

            --kp-danger: #a33131;
            --kp-danger-soft: #fdf0f0;

            --kp-info: #17617b;
            --kp-info-soft: #eaf5f9;

            --kp-purple: #6941c6;
            --kp-purple-soft: #f4f0ff;

            --kp-blue: #175cd3;
            --kp-blue-soft: #eef4ff;

            --kp-shadow: 0 10px 28px rgba(13, 65, 84, .08);
            --kp-shadow-soft: 0 5px 16px rgba(13, 65, 84, .06);
        }

        /* ================================================================
           PAGE
        ================================================================ */

        .kp-employee-history-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0 10px 32px;

            color: var(--kp-text);
            font-size: 16px;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================ */

        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;

            margin-bottom: 20px;
            padding: 18px 20px;

            border: 1px solid var(--kp-border);
            border-left: 4px solid var(--kp-primary);
            border-radius: 14px;

            background: #fff;
            box-shadow: var(--kp-shadow);
        }

        .kp-header-main {
            min-width: 0;
        }

        .kp-breadcrumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;

            margin-bottom: 8px;

            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
        }

        .kp-breadcrumbs a:hover {
            color: var(--kp-primary-dark);
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #9aabb1;
        }

        .kp-eyebrow {
            margin-bottom: 4px;

            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;

            color: var(--kp-primary-dark);
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-subtitle {
            max-width: 850px;
            margin: 7px 0 0;

            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;

            flex-wrap: wrap;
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
            padding: 9px 15px;

            border: 1px solid transparent;
            border-radius: 10px;

            font-size: 14px;
            font-weight: 750;
            line-height: 1;

            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;

            transition:
                background .18s ease,
                border-color .18s ease,
                color .18s ease,
                box-shadow .18s ease,
                transform .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 14px rgba(13, 65, 84, .15);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            box-shadow: 0 7px 17px rgba(13, 65, 84, .2);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border-dark);
        }

        .kp-btn-secondary:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-light);
            border-color: var(--kp-primary);
        }

        /* ================================================================
           GENERAL CARDS
        ================================================================ */

        .kp-card {
            overflow: hidden;

            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 15px;

            box-shadow: var(--kp-shadow-soft);
        }

        .kp-card + .kp-card {
            margin-top: 18px;
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            padding: 15px 18px;

            border-bottom: 1px solid var(--kp-border);

            background: linear-gradient(
                180deg,
                #fff,
                #fbfdfe
            );
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 11px;

            min-width: 0;
        }

        .kp-card-icon {
            width: 38px;
            height: 38px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 10px;

            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d4e7ec;
        }

        .kp-card-title {
            margin: 0;

            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-description {
            margin: 2px 0 0;

            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-card-body {
            padding: 18px;
        }

        /* ================================================================
           EMPLOYEE BANNER
        ================================================================ */

        .kp-employee-banner {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) repeat(3, minmax(150px, .75fr));
            gap: 12px;

            padding: 17px;

            border: 1px solid #cfe0e5;
            border-radius: 13px;

            background:
                linear-gradient(
                    135deg,
                    rgba(13, 65, 84, .06),
                    rgba(234, 243, 246, .45)
                ),
                #fff;
        }

        .kp-employee-identity {
            display: flex;
            align-items: center;
            gap: 13px;

            min-width: 0;
        }

        .kp-avatar {
            width: 52px;
            height: 52px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 14px;

            color: #fff;
            background: var(--kp-primary);

            box-shadow: 0 7px 16px rgba(13, 65, 84, .16);

            font-size: 19px;
            font-weight: 800;
        }

        .kp-employee-name {
            margin: 0;

            color: var(--kp-primary-dark);
            font-size: 19px;
            line-height: 1.25;
            font-weight: 800;
        }

        .kp-employee-number {
            margin-top: 4px;

            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 650;
        }

        .kp-meta-box {
            min-width: 0;

            padding: 10px 12px;

            border: 1px solid rgba(13, 65, 84, .12);
            border-radius: 10px;

            background: rgba(255, 255, 255, .72);
        }

        .kp-meta-label {
            display: block;

            margin-bottom: 4px;

            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;

            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .kp-meta-value {
            display: block;

            color: var(--kp-text);
            font-size: 15px;
            font-weight: 800;

            overflow-wrap: anywhere;
        }

        /* ================================================================
           SUMMARY CARDS
        ================================================================ */

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;

            margin-top: 14px;
        }

        .kp-summary-card {
            position: relative;

            min-width: 0;

            padding: 15px 15px 14px;

            border: 1px solid var(--kp-border);
            border-left-width: 4px;
            border-radius: 12px;

            background: #fff;

            box-shadow: 0 4px 12px rgba(13, 65, 84, .045);

            overflow: hidden;
        }

        .kp-summary-card::after {
            content: "";

            position: absolute;

            width: 70px;
            height: 70px;

            right: -30px;
            bottom: -35px;

            border-radius: 50%;

            opacity: .35;
        }

        .kp-summary-label {
            display: flex;
            align-items: center;
            gap: 7px;

            font-size: 12px;
            font-weight: 750;

            text-transform: uppercase;
            letter-spacing: .035em;
        }

        .kp-summary-label i {
            font-size: 13px;
        }

        .kp-summary-value {
            margin-top: 7px;

            font-size: 20px;
            line-height: 1.2;
            font-weight: 850;

            font-variant-numeric: tabular-nums;
        }

        .kp-summary-note {
            margin-top: 4px;

            font-size: 12px;
        }

        /* Gross */

        .kp-summary-card-gross {
            border-left-color: var(--kp-primary);
            background:
                linear-gradient(145deg, #fff, var(--kp-primary-light));
        }

        .kp-summary-card-gross .kp-summary-label,
        .kp-summary-card-gross .kp-summary-value {
            color: var(--kp-primary);
        }

        .kp-summary-card-gross .kp-summary-note {
            color: var(--kp-muted);
        }

        .kp-summary-card-gross::after {
            background: var(--kp-primary-soft);
        }

        /* Deductions */

        .kp-summary-card-deductions {
            border-left-color: var(--kp-danger);
            background:
                linear-gradient(145deg, #fff, var(--kp-danger-soft));
        }

        .kp-summary-card-deductions .kp-summary-label,
        .kp-summary-card-deductions .kp-summary-value {
            color: var(--kp-danger);
        }

        .kp-summary-card-deductions .kp-summary-note {
            color: #8c6666;
        }

        .kp-summary-card-deductions::after {
            background: #f4cccc;
        }

        /* Net Pay */

        .kp-summary-card-net {
            border-left-color: var(--kp-success);
            background:
                linear-gradient(145deg, #fff, var(--kp-success-soft));
        }

        .kp-summary-card-net .kp-summary-label,
        .kp-summary-card-net .kp-summary-value {
            color: var(--kp-success);
        }

        .kp-summary-card-net .kp-summary-note {
            color: #587565;
        }

        .kp-summary-card-net::after {
            background: #cdebd9;
        }

        /* Employer Cost */

        .kp-summary-card-employer {
            border-left-color: var(--kp-purple);
            background:
                linear-gradient(145deg, #fff, var(--kp-purple-soft));
        }

        .kp-summary-card-employer .kp-summary-label,
        .kp-summary-card-employer .kp-summary-value {
            color: var(--kp-purple);
        }

        .kp-summary-card-employer .kp-summary-note {
            color: #706583;
        }

        .kp-summary-card-employer::after {
            background: #e0d5fa;
        }

        /* Employer Contributions */

        .kp-summary-card-contributions {
            border-left-color: var(--kp-info);
            background:
                linear-gradient(145deg, #fff, var(--kp-info-soft));
        }

        .kp-summary-card-contributions .kp-summary-label,
        .kp-summary-card-contributions .kp-summary-value {
            color: var(--kp-info);
        }

        .kp-summary-card-contributions .kp-summary-note {
            color: #5f727a;
        }

        .kp-summary-card-contributions::after {
            background: #d3e9f1;
        }

        /* ================================================================
           FILTERS
        ================================================================ */

        .kp-filter-grid {
            display: grid;
            grid-template-columns:
                minmax(240px, 1.5fr)
                minmax(190px, 1fr)
                minmax(170px, .8fr)
                auto;

            gap: 11px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-label {
            display: block;

            margin-bottom: 6px;

            color: var(--kp-text);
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

            outline: none;

            color: var(--kp-text);
            background: var(--kp-white);

            font-size: 14px;

            transition: .18s ease;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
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
            min-width: 1320px;

            border-collapse: separate;
            border-spacing: 0;
        }

        .kp-table th {
            padding: 11px 12px;

            border-bottom: 1px solid var(--kp-border-dark);

            background: #f6fafb;
            color: #4e646d;

            font-size: 11px;
            font-weight: 850;
            letter-spacing: .045em;

            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 13px 12px;

            border-bottom: 1px solid #e8eff1;

            color: var(--kp-text);

            font-size: 14px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table tbody tr {
            transition: background .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #fbfdfe;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-period {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-period-code {
            margin-top: 3px;

            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-run-number {
            display: inline-flex;
            align-items: center;

            padding: 5px 8px;

            border-radius: 7px;

            background: var(--kp-primary-soft);
            color: var(--kp-primary);

            font-size: 12px;
            font-weight: 800;

            text-decoration: none;
        }

        .kp-run-number:hover {
            color: var(--kp-primary-dark);
            background: #dcecf1;
        }

        /* ================================================================
           MONEY COLORS
        ================================================================ */

        .kp-money {
            font-variant-numeric: tabular-nums;
            font-weight: 700;
            white-space: nowrap;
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

        .kp-employment-cost {
            color: var(--kp-info);
            font-weight: 800;
        }

        /* ================================================================
           STATUS
        ================================================================ */

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            min-height: 27px;
            padding: 5px 9px;

            border-radius: 999px;

            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-success {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #ccebd9;
        }

        .kp-status-warning {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
            border: 1px solid #f1dfac;
        }

        .kp-status-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border: 1px solid #f0cccc;
        }

        .kp-status-info {
            color: var(--kp-info);
            background: var(--kp-info-soft);
            border: 1px solid #cfe4eb;
        }

        .kp-status-neutral {
            color: #596b73;
            background: #f1f4f5;
            border: 1px solid #dce4e7;
        }

        /* ================================================================
           ACTION
        ================================================================ */

        .kp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 34px;
            height: 34px;

            border: 1px solid var(--kp-border-dark);
            border-radius: 8px;

            color: var(--kp-primary);
            background: #fff;

            text-decoration: none;

            transition: .18s ease;
        }

        .kp-action:hover {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            transform: translateY(-1px);
        }

        .kp-action-disabled {
            opacity: .45;
            cursor: default;
        }

        /* ================================================================
           EMPTY
        ================================================================ */

        .kp-empty {
            padding: 42px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 56px;
            height: 56px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 12px;

            border-radius: 15px;

            color: var(--kp-primary);
            background: var(--kp-primary-soft);

            font-size: 21px;
        }

        .kp-empty-title {
            margin: 0;

            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 540px;
            margin: 6px auto 0;

            color: var(--kp-muted);

            font-size: 14px;
            line-height: 1.55;
        }

        /* ================================================================
           PAGINATION
        ================================================================ */

        .kp-pagination {
            padding: 15px 18px;

            border-top: 1px solid var(--kp-border);

            background: #fbfdfe;
        }

        /* ================================================================
           NOTE
        ================================================================ */

        .kp-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            padding: 13px 14px;

            border: 1px solid #cfe4eb;
            border-radius: 10px;

            color: #245567;
            background: var(--kp-info-soft);

            font-size: 13px;
            line-height: 1.55;
        }

        .kp-note i {
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1250px) {

            .kp-employee-banner {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-employee-identity {
                grid-column: 1 / -1;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

        @media (max-width: 800px) {

            .kp-employee-history-page {
                padding-left: 6px;
                padding-right: 6px;
            }

            .kp-page-header {
                flex-direction: column;
                padding: 17px;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-employee-banner {
                grid-template-columns: 1fr;
            }

            .kp-employee-identity {
                grid-column: auto;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                width: 100%;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

        }

        @media (max-width: 520px) {

            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-page-title {
                font-size: 22px;
            }

            .kp-card-body,
            .kp-card-header {
                padding: 14px;
            }

        }
    </style>

    @php
        /*
        |--------------------------------------------------------------------------
        | Historical Employee Information
        |--------------------------------------------------------------------------
        */

        $firstItem = $employeeHistory->first();

        $historicalEmployeeName =
            $firstItem?->employee_name ?? 'Employee';

        $historicalEmployeeNumber =
            $firstItem?->employee_number ?? request('employeeNumber');

        /*
        |--------------------------------------------------------------------------
        | Summary Totals
        |--------------------------------------------------------------------------
        */

        $totalGross =
            (float) $employeeHistory->sum('gross_pay');

        $totalDeductions =
            (float) $employeeHistory->sum('total_deductions');

        $totalNet =
            (float) $employeeHistory->sum('net_pay');

        $totalEmployerContributions =
            (float) $employeeHistory->sum('total_employer_contributions');

        $totalEmploymentCost =
            (float) $employeeHistory->sum('total_employment_cost');

        /*
        |--------------------------------------------------------------------------
        | Status Labels
        |--------------------------------------------------------------------------
        */

        $statusLabels = [
            'pending' => 'Pending',
            'calculated' => 'Calculated',
            'reviewed' => 'Reviewed',
            'approved' => 'Approved',
            'posted' => 'Posted',
            'excluded' => 'Excluded',
        ];
    @endphp

    <div class="kp-employee-history-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================ --}}
        <div class="kp-page-header">

            <div class="kp-header-main">

                <div class="kp-breadcrumbs">

                    <a href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                    <span class="kp-breadcrumb-separator">/</span>

                    <span>Payroll</span>

                    <span class="kp-breadcrumb-separator">/</span>

                    <a href="{{ route('payroll-history.index') }}">
                        Payroll History
                    </a>

                    <span class="kp-breadcrumb-separator">/</span>

                    <span>Employee History</span>

                </div>

                <div class="kp-eyebrow">
                    Payroll History
                </div>

                <h1 class="kp-page-title">
                    Employee Payroll History
                </h1>

                <p class="kp-page-subtitle">
                    Review the employee's historical payroll results across completed payroll runs.
                    Historical values are preserved from each payroll run snapshot.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('payroll-history.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Payroll History
                </a>

                <a
                    href="{{ route('payroll-history.employee-history') }}"
                    class="kp-btn kp-btn-primary"
                >
                    <i class="fa-solid fa-users"></i>
                    All Employee History
                </a>

            </div>

        </div>

        {{-- ================================================================
             EMPLOYEE IDENTITY + SUMMARY
        ================================================================ --}}
        <div class="kp-card">

            <div class="kp-card-body">

                <div class="kp-employee-banner">

                    <div class="kp-employee-identity">

                        <div class="kp-avatar">
                            {{ strtoupper(substr($historicalEmployeeName, 0, 1)) }}
                        </div>

                        <div>

                            <h2 class="kp-employee-name">
                                {{ $historicalEmployeeName }}
                            </h2>

                            <div class="kp-employee-number">
                                Employee No:
                                <strong>
                                    {{ $historicalEmployeeNumber ?: '—' }}
                                </strong>
                            </div>

                        </div>

                    </div>

                    <div class="kp-meta-box">

                        <span class="kp-meta-label">
                            Payroll Runs
                        </span>

                        <span class="kp-meta-value">
                            {{ number_format($employeeHistory->total()) }}
                        </span>

                    </div>

                    <div class="kp-meta-box">

                        <span class="kp-meta-label">
                            Current Page
                        </span>

                        <span class="kp-meta-value">
                            {{ number_format($employeeHistory->count()) }}
                        </span>

                    </div>

                    <div class="kp-meta-box">

                        <span class="kp-meta-label">
                            History Status
                        </span>

                        <span class="kp-meta-value">
                            Read Only
                        </span>

                    </div>

                </div>

                {{-- ========================================================
                     COLOR SUMMARY CARDS
                ========================================================= --}}
                <div class="kp-summary-grid">

                    {{-- Gross --}}
                    <div class="kp-summary-card kp-summary-card-gross">

                        <div class="kp-summary-label">
                            <i class="fa-solid fa-money-bill-trend-up"></i>
                            Gross Pay
                        </div>

                        <div class="kp-summary-value">
                            KSh {{ number_format($totalGross, 2) }}
                        </div>

                        <div class="kp-summary-note">
                            Current result set
                        </div>

                    </div>

                    {{-- Deductions --}}
                    <div class="kp-summary-card kp-summary-card-deductions">

                        <div class="kp-summary-label">
                            <i class="fa-solid fa-arrow-down-wide-short"></i>
                            Deductions
                        </div>

                        <div class="kp-summary-value">
                            KSh {{ number_format($totalDeductions, 2) }}
                        </div>

                        <div class="kp-summary-note">
                            Total deductions shown
                        </div>

                    </div>

                    {{-- Net Pay --}}
                    <div class="kp-summary-card kp-summary-card-net">

                        <div class="kp-summary-label">
                            <i class="fa-solid fa-wallet"></i>
                            Net Pay
                        </div>

                        <div class="kp-summary-value">
                            KSh {{ number_format($totalNet, 2) }}
                        </div>

                        <div class="kp-summary-note">
                            Historical take-home
                        </div>

                    </div>

                    {{-- Employer Cost --}}
                    <div class="kp-summary-card kp-summary-card-employer">

                        <div class="kp-summary-label">
                            <i class="fa-solid fa-building"></i>
                            Employer Cost
                        </div>

                        <div class="kp-summary-value">
                            KSh {{ number_format($totalEmploymentCost, 2) }}
                        </div>

                        <div class="kp-summary-note">
                            Gross + employer costs
                        </div>

                    </div>

                    {{-- Employer Contributions --}}
                    <div class="kp-summary-card kp-summary-card-contributions">

                        <div class="kp-summary-label">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                            Employer Contributions
                        </div>

                        <div class="kp-summary-value">
                            KSh {{ number_format($totalEmployerContributions, 2) }}
                        </div>

                        <div class="kp-summary-note">
                            Employer statutory costs
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================================
             HISTORICAL SNAPSHOT NOTICE
        ================================================================ --}}
        <div class="kp-card">

            <div class="kp-card-body">

                <div class="kp-note">

                    <i class="fa-solid fa-circle-info"></i>

                    <div>

                        <strong>Historical payroll snapshot:</strong>

                        the figures below come from the employee's
                        <strong>PayrollRunItem</strong>
                        records saved when each payroll run was calculated.

                        This protects historical payroll records from changes made later
                        to the employee's current salary, allowances, deductions or profile.

                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================================
             FILTERS
        ================================================================ --}}
        <div class="kp-card">

            <div class="kp-card-header">

                <div class="kp-card-heading">

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-filter"></i>
                    </div>

                    <div>

                        <h2 class="kp-card-title">
                            Filter History
                        </h2>

                        <p class="kp-card-description">
                            Narrow the employee's payroll records by period or payroll status.
                        </p>

                    </div>

                </div>

            </div>

            <div class="kp-card-body">

                <form
                    method="GET"
                    action="{{ route('payroll-history.employee', ['employeeNumber' => $historicalEmployeeNumber]) }}"
                >

                    <div class="kp-filter-grid">

                        {{-- Search --}}
                        <div class="kp-field">

                            <label
                                for="search"
                                class="kp-label"
                            >
                                Search
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="search"
                                class="kp-input"
                                value="{{ $filters['search'] ?? request('search') }}"
                                placeholder="Search run number or period..."
                            >

                        </div>

                        {{-- Payroll Period --}}
                        <div class="kp-field">

                            <label
                                for="payroll_period_id"
                                class="kp-label"
                            >
                                Payroll Period
                            </label>

                            <select
                                name="payroll_period_id"
                                id="payroll_period_id"
                                class="kp-select"
                            >

                                <option value="">
                                    All Payroll Periods
                                </option>

                                @foreach ($payrollPeriods as $period)

                                    <option
                                        value="{{ $period->id }}"
                                        @selected(
                                            (string) ($filters['payroll_period_id'] ?? request('payroll_period_id')) ===
                                            (string) $period->id
                                        )
                                    >
                                        {{ $period->name }}

                                        @if (!empty($period->code))
                                            — {{ $period->code }}
                                        @endif
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Status --}}
                        <div class="kp-field">

                            <label
                                for="status"
                                class="kp-label"
                            >
                                Payroll Status
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="kp-select"
                            >

                                <option value="">
                                    All Statuses
                                </option>

                                @foreach ($itemStatuses as $status)

                                    <option
                                        value="{{ $status }}"
                                        @selected(
                                            (string) ($filters['status'] ?? request('status')) ===
                                            (string) $status
                                        )
                                    >
                                        {{ $statusLabels[$status] ?? \Illuminate\Support\Str::headline($status) }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Filter Actions --}}
                        <div class="kp-filter-actions">

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                <i class="fa-solid fa-magnifying-glass"></i>
                                Apply
                            </button>

                            <a
                                href="{{ route('payroll-history.employee', ['employeeNumber' => $historicalEmployeeNumber]) }}"
                                class="kp-btn kp-btn-secondary"
                                title="Clear filters"
                            >
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        {{-- ================================================================
             PAYROLL RESULTS
        ================================================================ --}}
        <div class="kp-card">

            <div class="kp-card-header">

                <div class="kp-card-heading">

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>

                    <div>

                        <h2 class="kp-card-title">
                            Payroll Results
                        </h2>

                        <p class="kp-card-description">
                            Historical earnings, deductions, net pay and employer costs.
                        </p>

                    </div>

                </div>

            </div>

            @if ($employeeHistory->count())

                <div class="kp-table-wrap">

                    <table class="kp-table">

                        <thead>

                            <tr>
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
                                <th>Total Employment Cost</th>
                                <th>Status</th>
                                <th>View</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($employeeHistory as $item)

                                @php
                                    $payrollRun = $item->payrollRun;
                                    $period = $payrollRun?->payrollPeriod;

                                    $status = strtolower((string) $item->status);

                                    $statusClass = match ($status) {
                                        'posted' => 'kp-status-success',
                                        'approved', 'reviewed' => 'kp-status-info',
                                        'calculated' => 'kp-status-warning',
                                        'excluded' => 'kp-status-danger',
                                        default => 'kp-status-neutral',
                                    };

                                    $otherDeductions =
                                        (float) ($item->loan_deductions ?? 0) +
                                        (float) ($item->advance_deductions ?? 0) +
                                        (float) ($item->pension_deductions ?? 0) +
                                        (float) ($item->other_deductions ?? 0);
                                @endphp

                                <tr>

                                    {{-- Period --}}
                                    <td>

                                        <div class="kp-period">
                                            {{ $period?->name ?? '—' }}
                                        </div>

                                        @if ($period?->code)

                                            <div class="kp-period-code">
                                                {{ $period->code }}
                                            </div>

                                        @endif

                                    </td>

                                    {{-- Run --}}
                                    <td>

                                        @if ($payrollRun)

                                            <a
                                                href="{{ route('payroll-history.show', $payrollRun) }}"
                                                class="kp-run-number"
                                            >
                                                {{ $payrollRun->run_number }}
                                            </a>

                                        @else

                                            —

                                        @endif

                                    </td>

                                    {{-- Basic Salary --}}
                                    <td class="kp-money kp-basic">
                                        KSh
                                        {{ number_format((float) ($item->basic_salary ?? 0), 2) }}
                                    </td>

                                    {{-- Gross --}}
                                    <td class="kp-money kp-gross">
                                        KSh
                                        {{ number_format((float) ($item->gross_pay ?? 0), 2) }}
                                    </td>

                                    {{-- PAYE --}}
                                    <td class="kp-money kp-deduction">
                                        KSh
                                        {{ number_format((float) ($item->paye ?? 0), 2) }}
                                    </td>

                                    {{-- NSSF --}}
                                    <td class="kp-money kp-deduction">
                                        KSh
                                        {{ number_format((float) ($item->nssf ?? 0), 2) }}
                                    </td>

                                    {{-- SHIF --}}
                                    <td class="kp-money kp-deduction">
                                        KSh
                                        {{ number_format((float) ($item->shif ?? 0), 2) }}
                                    </td>

                                    {{-- Housing Levy --}}
                                    <td class="kp-money kp-deduction">
                                        KSh
                                        {{ number_format((float) ($item->housing_levy ?? 0), 2) }}
                                    </td>

                                    {{-- Other Deductions --}}
                                    <td class="kp-money kp-deduction">
                                        KSh
                                        {{ number_format($otherDeductions, 2) }}
                                    </td>

                                    {{-- Net Pay --}}
                                    <td class="kp-money kp-net">
                                        KSh
                                        {{ number_format((float) ($item->net_pay ?? 0), 2) }}
                                    </td>

                                    {{-- Employer Contributions --}}
                                    <td class="kp-money kp-employer">
                                        KSh
                                        {{ number_format((float) ($item->total_employer_contributions ?? 0), 2) }}
                                    </td>

                                    {{-- Total Employment Cost --}}
                                    <td class="kp-money kp-employment-cost">
                                        KSh
                                        {{ number_format((float) ($item->total_employment_cost ?? 0), 2) }}
                                    </td>

                                    {{-- Status --}}
                                    <td>

                                        <span class="kp-status {{ $statusClass }}">

                                            <i
                                                class="fa-solid fa-circle"
                                                style="font-size: 7px;"
                                            ></i>

                                            {{ $statusLabels[$status] ?? \Illuminate\Support\Str::headline($status) }}

                                        </span>

                                    </td>

                                    {{-- View --}}
                                    <td>

                                        @if ($payrollRun)

                                            <a
                                                href="{{ route('payroll-history.show', $payrollRun) }}"
                                                class="kp-action"
                                                title="View payroll run"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                        @else

                                            <span class="kp-action kp-action-disabled">
                                                <i class="fa-solid fa-minus"></i>
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="kp-pagination">
                    {{ $employeeHistory->withQueryString()->links() }}
                </div>

            @else

                {{-- ========================================================
                     EMPTY STATE
                ========================================================= --}}
                <div class="kp-empty">

                    <div class="kp-empty-icon">
                        <i class="fa-solid fa-file-circle-question"></i>
                    </div>

                    <h3 class="kp-empty-title">
                        No payroll history found
                    </h3>

                    <p class="kp-empty-text">
                        No historical payroll records were found for this employee using the
                        selected filters. Try clearing the filters or reviewing another payroll
                        period.
                    </p>

                    <div style="margin-top: 16px;">

                        <a
                            href="{{ route('payroll-history.employee', ['employeeNumber' => $historicalEmployeeNumber]) }}"
                            class="kp-btn kp-btn-secondary"
                        >
                            <i class="fa-solid fa-rotate-left"></i>
                            Clear Filters
                        </a>

                    </div>

                </div>

            @endif

        </div>

        {{-- ================================================================
             HISTORICAL RECORD PROTECTION
        ================================================================ --}}
        <div class="kp-card">

            <div class="kp-card-header">

                <div class="kp-card-heading">

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>

                        <h2 class="kp-card-title">
                            Historical Record Protection
                        </h2>

                        <p class="kp-card-description">
                            Payroll history is intentionally read-only.
                        </p>

                    </div>

                </div>

            </div>

            <div class="kp-card-body">

                <div class="kp-note">

                    <i class="fa-solid fa-lock"></i>

                    <div>
                        Historical payroll records cannot be edited from this screen.
                        Payroll calculations are controlled through the Payroll Runs workflow:
                        <strong>
                            Draft → Processing → Processed → Reviewed → Approved → Posted
                        </strong>.

                        Once payroll is posted, the historical payroll snapshot remains available
                        for review, reporting and future payslip generation.
                    </div>

                </div>

            </div>

        </div>

    </div>
</x-app-layout>