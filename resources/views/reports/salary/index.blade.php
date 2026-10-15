<x-app-layout title="Salary Report">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #d9e5e9;
            --kp-border-dark: #c5d7dd;

            --kp-text: #17313b;
            --kp-muted: #6b7f87;

            --kp-success: #16794c;
            --kp-success-soft: #eaf7f0;

            --kp-warning: #a86b00;
            --kp-warning-soft: #fff7e6;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;

            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;

            --kp-shadow:
                0 8px 24px rgba(13, 65, 84, 0.07);

            --kp-shadow-sm:
                0 4px 14px rgba(13, 65, 84, 0.055);
        }

        /* ================================================================
           PAGE
        ================================================================= */

        .kp-salary-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 10px 14px 32px;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-salary-page *,
        .kp-salary-page *::before,
        .kp-salary-page *::after {
            box-sizing: border-box;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================= */

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 16px;
        }

        .kp-page-title-wrap {
            min-width: 0;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.025em;
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.45;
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
        ================================================================= */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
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

        .kp-btn svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 13px rgba(13, 65, 84, 0.15);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: var(--kp-border-dark);
        }

        /* ================================================================
           COMMON CARD
        ================================================================= */

        .kp-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow);
            overflow: hidden;
        }

        .kp-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 15px 18px;
            background: linear-gradient(
                90deg,
                #ffffff 0%,
                #f8fbfc 100%
            );
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-card-head-left {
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
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-card-icon svg {
            width: 20px;
            height: 20px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 17px;
            font-weight: 800;
            line-height: 1.25;
        }

        .kp-card-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.4;
        }

        /* ================================================================
           FILTER CARD
        ================================================================= */

        .kp-filter-card {
            margin-bottom: 16px;
        }

        .kp-filter-body {
            padding: 17px 18px 18px;
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns:
                minmax(220px, 1.35fr)
                minmax(180px, 1fr)
                minmax(210px, 1.15fr)
                minmax(180px, 1fr)
                minmax(180px, 1fr);
            gap: 14px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin: 0 0 6px;
            color: #34515b;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
        }

        .kp-field label .required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 44px;
            padding: 8px 12px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbdbe0;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 16px;
            line-height: 1.3;
            transition:
                border-color .18s ease,
                box-shadow .18s ease,
                background .18s ease;
        }

        .kp-input:hover,
        .kp-select:hover {
            border-color: #b8ccd3;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow:
                0 0 0 3px rgba(13, 65, 84, 0.09);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #edf2f4;
        }

        .kp-filter-note {
            margin-right: auto;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.4;
        }

        .kp-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 16px;
            line-height: 1.35;
        }

        /* ================================================================
           SUMMARY CARDS
        ================================================================= */

        .kp-summary-grid {
            display: grid;
            grid-template-columns:
                repeat(6, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .kp-summary-card {
            position: relative;
            min-width: 0;
            padding: 16px 17px 15px;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow-sm);
        }

        .kp-summary-card::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-summary-card.success {
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #fbfefc 100%
            );
        }

        .kp-summary-card.success::before {
            background: var(--kp-success);
        }

        .kp-summary-card.warning {
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #fffdf8 100%
            );
        }

        .kp-summary-card.warning::before {
            background: var(--kp-warning);
        }

        .kp-summary-card.danger {
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #fffafa 100%
            );
        }

        .kp-summary-card.danger::before {
            background: var(--kp-danger);
        }

        .kp-summary-label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
        }

        .kp-summary-value {
            display: block;
            min-width: 0;
            color: var(--kp-primary);
            font-size: 20px;
            font-weight: 800;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-variant-numeric: tabular-nums;
        }

        .kp-summary-card.success .kp-summary-value {
            color: var(--kp-success);
        }

        .kp-summary-card.warning .kp-summary-value {
            color: var(--kp-warning);
        }

        .kp-summary-card.danger .kp-summary-value {
            color: var(--kp-danger);
        }

        .kp-summary-meta {
            display: block;
            margin-top: 6px;
            color: #82949b;
            font-size: 16px;
            line-height: 1.35;
        }

        /* ================================================================
           REPORT CARD
        ================================================================= */

        .kp-report-card {
            margin-bottom: 16px;
        }

        .kp-report-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 15px 18px;
            background: linear-gradient(
                90deg,
                #ffffff 0%,
                #f8fbfc 100%
            );
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-report-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 18px;
            font-weight: 800;
            line-height: 1.25;
        }

        .kp-report-meta {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.4;
        }

        .kp-report-body {
            padding: 0;
        }

        /* ================================================================
           TABLE
        ================================================================= */

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .kp-table {
            width: 100%;
            min-width: 1700px;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.35;
        }

        .kp-table th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 13px 11px;
            color: #36535d;
            background: #f2f7f8;
            border-bottom: 1px solid var(--kp-border);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.25;
            text-transform: uppercase;
            letter-spacing: .02em;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 12px 11px;
            color: #29434d;
            background: #fff;
            border-bottom: 1px solid #e9eff1;
            font-size: 16px;
            line-height: 1.4;
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table tbody tr:hover td {
            background: #f9fcfd;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-table th:first-child,
        .kp-table td:first-child {
            padding-left: 18px;
        }

        .kp-table th:last-child,
        .kp-table td:last-child {
            padding-right: 18px;
        }

        .kp-table .text-right {
            text-align: right;
        }

        .kp-table .text-center {
            text-align: center;
        }

        /* ================================================================
           EMPLOYEE
        ================================================================= */

        .kp-employee {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 220px;
        }

        .kp-avatar {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-employee-info {
            min-width: 0;
        }

        .kp-employee-name {
            display: block;
            max-width: 270px;
            overflow: hidden;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 750;
            line-height: 1.35;
            text-overflow: ellipsis;
        }

        .kp-employee-number {
            display: block;
            margin-top: 2px;
            color: #82949b;
            font-size: 16px;
            line-height: 1.3;
        }

        /* ================================================================
           MONEY
        ================================================================= */

        .kp-money {
            font-variant-numeric: tabular-nums;
            text-align: right;
        }

        .kp-gross {
            color: var(--kp-primary);
            font-weight: 800;
        }

        .kp-net {
            color: var(--kp-success);
            font-weight: 800;
        }

        .kp-cost {
            color: var(--kp-warning);
            font-weight: 800;
        }

        /* ================================================================
           TABLE FOOTER
        ================================================================= */

        .kp-table tfoot td {
            padding: 14px 11px;
            color: var(--kp-primary);
            background: #eaf3f6;
            border-top: 2px solid #bfd2d9;
            border-bottom: 0;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.35;
            white-space: nowrap;
        }

        .kp-table tfoot td:first-child {
            padding-left: 18px;
        }

        .kp-table tfoot td:last-child {
            padding-right: 18px;
        }

        /* ================================================================
           FOOTER SUMMARY
        ================================================================= */

        .kp-footer-summary {
            display: grid;
            grid-template-columns:
                repeat(5, minmax(0, 1fr));
            gap: 10px;
            padding: 14px 18px 16px;
            background: #fbfcfd;
            border-top: 1px solid var(--kp-border);
        }

        .kp-footer-stat {
            min-width: 0;
            padding: 12px 13px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
        }

        .kp-footer-stat-label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 16px;
            font-weight: 650;
            line-height: 1.3;
        }

        .kp-footer-stat-value {
            display: block;
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
            font-variant-numeric: tabular-nums;
        }

        .kp-footer-summary > span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 10px 12px;
            color: var(--kp-muted);
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            font-size: 16px;
            line-height: 1.35;
            text-align: center;
        }

        .kp-footer-summary strong {
            margin-left: 4px;
            color: var(--kp-text);
            font-weight: 800;
        }

        /* ================================================================
           EMPTY STATE
        ================================================================= */

        .kp-empty-state {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 280px;
            padding: 38px 24px;
            text-align: center;
            color: var(--kp-muted);
        }

        .kp-empty-inner {
            width: 100%;
            max-width: 540px;
        }

        .kp-empty-icon {
            width: 64px;
            height: 64px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 13px;
            border-radius: 14px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-empty-icon svg {
            width: 31px;
            height: 31px;
        }

        .kp-empty-title {
            margin: 0 0 6px;
            color: var(--kp-text);
            font-size: 19px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kp-empty-text {
            margin: 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.55;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================= */

        @media (max-width: 1500px) {
            .kp-filter-grid {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
            }

            .kp-summary-grid {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
            }

            .kp-footer-summary {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1000px) {
            .kp-salary-page {
                padding: 10px 10px 26px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-filter-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .kp-summary-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .kp-footer-summary {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 680px) {
            .kp-page-title {
                font-size: 22px;
            }

            .kp-page-subtitle {
                font-size: 16px;
            }

            .kp-filter-grid,
            .kp-summary-grid,
            .kp-footer-summary {
                grid-template-columns: 1fr;
            }

            .kp-card-head,
            .kp-report-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-filter-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-filter-note {
                margin-right: 0;
            }

            .kp-filter-actions .kp-btn {
                width: 100%;
            }

            .kp-summary-value {
                font-size: 19px;
            }
        }

        /* ================================================================
           PRINT
        ================================================================= */

        @media print {

            .kp-salary-page {
                padding: 0;
            }

            .kp-page-header {
                margin-bottom: 10px;
            }

            .kp-header-actions,
            .kp-filter-card {
                display: none !important;
            }

            .kp-summary-grid {
                grid-template-columns:
                    repeat(3, minmax(0, 1fr));
                gap: 7px;
                margin-bottom: 10px;
            }

            .kp-summary-card {
                padding: 9px;
                box-shadow: none;
            }

            .kp-summary-label,
            .kp-summary-meta {
                font-size: 16px;
            }

            .kp-summary-value {
                font-size: 17px;
            }

            .kp-report-card {
                border: 1px solid #bccbd0;
                box-shadow: none;
            }

            .kp-report-head {
                padding: 10px 12px;
            }

            .kp-table-wrap {
                overflow: visible;
            }

            .kp-table {
                min-width: 0;
                font-size: 16px;
            }

            .kp-table th,
            .kp-table td,
            .kp-table tfoot td {
                font-size: 16px;
            }

            .kp-table th {
                position: static;
                padding: 7px 5px;
            }

            .kp-table td {
                padding: 6px 5px;
            }

            .kp-table th:first-child,
            .kp-table td:first-child {
                padding-left: 6px;
            }

            .kp-table th:last-child,
            .kp-table td:last-child {
                padding-right: 6px;
            }

            .kp-avatar {
                display: none;
            }

            .kp-employee {
                min-width: 0;
            }

            .kp-employee-name {
                max-width: none;
            }

            .kp-footer-summary {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
                padding: 7px;
                gap: 6px;
            }

            .kp-footer-summary > span {
                min-height: auto;
                padding: 7px;
                font-size: 16px;
            }

            .kp-footer-stat-label,
            .kp-footer-stat-value {
                font-size: 16px;
            }

            @page {
                size: A4 landscape;
                margin: 7mm;
            }
        }
    </style>

    @php
        $hasReport = is_array($report ?? null) && !empty($report['period']);

        $totals = $report['totals'] ?? [
            'employee_count' => 0,
            'basic_salary' => 0,
            'housing_allowance' => 0,
            'transport_allowance' => 0,
            'other_allowances' => 0,
            'gross_salary' => 0,
            'employee_deductions' => 0,
            'net_salary' => 0,
            'employer_contributions' => 0,
            'total_employer_cost' => 0,
            'average_basic_salary' => 0,
            'average_gross_salary' => 0,
            'average_net_salary' => 0,
            'average_employer_cost' => 0,
        ];

        $rows = $report['rows'] ?? collect();

        $formatMoney = function ($value) {
            return 'KES ' . number_format((float) ($value ?? 0), 2);
        };

        $initials = function ($name) {
            $name = trim((string) $name);

            if ($name === '') {
                return '—';
            }

            $parts = preg_split('/\s+/', $name);

            if (count($parts) === 1) {
                return strtoupper(substr($parts[0], 0, 2));
            }

            return strtoupper(
                substr($parts[0], 0, 1)
                . substr($parts[count($parts) - 1], 0, 1)
            );
        };

        $selectedPeriod = request('payroll_period_id');
        $selectedDepartment = request('department_id');
        $selectedEmployee = request('employee_id');
        $selectedPosition = request('position_id');
        $selectedEmploymentStatus = request('employment_status');

        $periodLabel = null;

        if ($hasReport) {
            $period = $report['period'];

            $periodLabel =
                ($period->name ?? null)
                ?: (
                    ($period->start_date ?? null)
                    ? \Carbon\Carbon::parse($period->start_date)->format('d M Y')
                    . ' - '
                    . \Carbon\Carbon::parse($period->end_date)->format('d M Y')
                    : 'Selected Payroll Period'
                );
        }

        $printQuery = array_filter([
            'payroll_period_id' => $selectedPeriod,
            'department_id' => $selectedDepartment,
            'employee_id' => $selectedEmployee,
            'position_id' => $selectedPosition,
            'employment_status' => $selectedEmploymentStatus,
        ], fn ($value) => $value !== null && $value !== '');
    @endphp

    <div class="kp-salary-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}

        <div class="kp-page-header">

            <div class="kp-page-title-wrap">

                <h1 class="kp-page-title">
                    Salary Report
                </h1>

                <p class="kp-page-subtitle">
                    Management view of employee salaries, allowances,
                    deductions and total employment cost.
                </p>

            </div>

            @if($hasReport)

                <div class="kp-header-actions">

                    <a
                        href="{{ route('reports.salary.print', $printQuery) }}"
                        target="_blank"
                        rel="noopener"
                        class="kp-btn kp-btn-primary"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5h-2M6 14h12v6H6z"
                            />
                        </svg>

                        Print Report
                    </a>

                </div>

            @endif

        </div>

        {{-- ================================================================
             FILTER CARD
        ================================================================= --}}

        <div class="kp-card kp-filter-card">

            <div class="kp-card-head">

                <div class="kp-card-head-left">

                    <span class="kp-card-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 6h16M7 12h10M10 18h4"
                            />
                        </svg>

                    </span>

                    <div>

                        <h2 class="kp-card-title">
                            Report Filters
                        </h2>

                        <p class="kp-card-description">
                            Select the payroll period and optional employee criteria.
                        </p>

                    </div>

                </div>

            </div>

            <div class="kp-filter-body">

                <form
                    method="GET"
                    action="{{ route('reports.salary.index') }}"
                >

                    <div class="kp-filter-grid">

                        {{-- Payroll Period --}}

                        <div class="kp-field">

                            <label for="payroll_period_id">
                                Payroll Period
                                <span class="required">*</span>
                            </label>

                            <select
                                id="payroll_period_id"
                                name="payroll_period_id"
                                class="kp-select"
                                required
                            >

                                <option value="">
                                    Select payroll period
                                </option>

                                @foreach($periods as $period)

                                    @php
                                        $periodText =
                                            ($period->name ?? null)
                                            ?: (
                                                ($period->start_date ?? null)
                                                ? \Carbon\Carbon::parse($period->start_date)->format('d M Y')
                                                . ' - '
                                                . \Carbon\Carbon::parse($period->end_date)->format('d M Y')
                                                : 'Payroll Period #' . $period->id
                                            );
                                    @endphp

                                    <option
                                        value="{{ $period->id }}"
                                        @selected((string) $selectedPeriod === (string) $period->id)
                                    >
                                        {{ $periodText }}
                                    </option>

                                @endforeach

                            </select>

                            @error('payroll_period_id')

                                <div class="kp-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        {{-- Department --}}

                        <div class="kp-field">

                            <label for="department_id">
                                Department
                            </label>

                            <select
                                id="department_id"
                                name="department_id"
                                class="kp-select"
                            >

                                <option value="">
                                    All Departments
                                </option>

                                @foreach($departments as $department)

                                    <option
                                        value="{{ $department->id }}"
                                        @selected((string) $selectedDepartment === (string) $department->id)
                                    >
                                        {{ $department->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Employee --}}

                        <div class="kp-field">

                            <label for="employee_id">
                                Employee
                            </label>

                            <select
                                id="employee_id"
                                name="employee_id"
                                class="kp-select"
                            >

                                <option value="">
                                    All Employees
                                </option>

                                @foreach($employees as $employee)

                                    @php
                                        $employeeName =
                                            ($employee->full_name ?? null)
                                            ?: ($employee->name ?? null)
                                            ?: trim(
                                                ($employee->first_name ?? '')
                                                . ' '
                                                . ($employee->middle_name ?? '')
                                                . ' '
                                                . ($employee->last_name ?? '')
                                            );

                                        $employeeNumber =
                                            $employee->employee_number
                                            ?? $employee->employee_no
                                            ?? $employee->staff_number
                                            ?? null;
                                    @endphp

                                    <option
                                        value="{{ $employee->id }}"
                                        @selected((string) $selectedEmployee === (string) $employee->id)
                                    >
                                        {{ $employeeName ?: 'Employee #' . $employee->id }}

                                        @if($employeeNumber)
                                            — {{ $employeeNumber }}
                                        @endif
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Position --}}

                        <div class="kp-field">

                            <label for="position_id">
                                Position
                            </label>

                            <select
                                id="position_id"
                                name="position_id"
                                class="kp-select"
                            >

                                <option value="">
                                    All Positions
                                </option>

                                @foreach($positions as $position)

                                    <option
                                        value="{{ $position->id }}"
                                        @selected((string) $selectedPosition === (string) $position->id)
                                    >
                                        {{ $position->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Employment Status --}}

                        <div class="kp-field">

                            <label for="employment_status">
                                Employment Status
                            </label>

                            <select
                                id="employment_status"
                                name="employment_status"
                                class="kp-select"
                            >

                                <option value="">
                                    All Statuses
                                </option>

                                <option
                                    value="active"
                                    @selected($selectedEmploymentStatus === 'active')
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    @selected($selectedEmploymentStatus === 'inactive')
                                >
                                    Inactive
                                </option>

                                <option
                                    value="on_leave"
                                    @selected($selectedEmploymentStatus === 'on_leave')
                                >
                                    On Leave
                                </option>

                                <option
                                    value="terminated"
                                    @selected($selectedEmploymentStatus === 'terminated')
                                >
                                    Terminated
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="kp-filter-actions">

                        <span class="kp-filter-note">
                            Payroll figures are taken from the processed payroll snapshot.
                        </span>

                        <a
                            href="{{ route('reports.salary.index') }}"
                            class="kp-btn kp-btn-light"
                        >
                            Reset
                        </a>

                        <button
                            type="submit"
                            class="kp-btn kp-btn-primary"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <circle
                                    cx="11"
                                    cy="11"
                                    r="7"
                                />

                                <path
                                    stroke-linecap="round"
                                    d="m20 20-4-4"
                                />
                            </svg>

                            Generate Report

                        </button>

                    </div>

                </form>

            </div>

        </div>

        {{-- ================================================================
             NO REPORT SELECTED
        ================================================================= --}}

        @if(!$hasReport)

            <div class="kp-card kp-report-card">

                <div class="kp-empty-state">

                    <div class="kp-empty-inner">

                        <span class="kp-empty-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 3h9l3 3v15H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M14 3v4h4M8 11h8M8 15h8M8 19h5"
                                />
                            </svg>

                        </span>

                        <h2 class="kp-empty-title">
                            Select a Payroll Period
                        </h2>

                        <p class="kp-empty-text">
                            Choose a payroll period above to view employee salary
                            information, salary totals and employer cost.
                        </p>

                    </div>

                </div>

            </div>

        @else

            {{-- ============================================================
                 SUMMARY CARDS
            ============================================================= --}}

            <div class="kp-summary-grid">

                <div class="kp-summary-card">

                    <span class="kp-summary-label">
                        Employees
                    </span>

                    <span class="kp-summary-value">
                        {{ number_format((int) ($totals['employee_count'] ?? 0)) }}
                    </span>

                    <span class="kp-summary-meta">
                        Employees in report
                    </span>

                </div>

                <div class="kp-summary-card">

                    <span class="kp-summary-label">
                        Basic Salary
                    </span>

                    <span class="kp-summary-value">
                        {{ $formatMoney($totals['basic_salary'] ?? 0) }}
                    </span>

                    <span class="kp-summary-meta">
                        Total basic pay
                    </span>

                </div>

                <div class="kp-summary-card">

                    <span class="kp-summary-label">
                        Gross Salary
                    </span>

                    <span class="kp-summary-value">
                        {{ $formatMoney($totals['gross_salary'] ?? 0) }}
                    </span>

                    <span class="kp-summary-meta">
                        Total gross earnings
                    </span>

                </div>

                <div class="kp-summary-card danger">

                    <span class="kp-summary-label">
                        Deductions
                    </span>

                    <span class="kp-summary-value">
                        {{ $formatMoney($totals['employee_deductions'] ?? 0) }}
                    </span>

                    <span class="kp-summary-meta">
                        Employee deductions
                    </span>

                </div>

                <div class="kp-summary-card success">

                    <span class="kp-summary-label">
                        Net Salary
                    </span>

                    <span class="kp-summary-value">
                        {{ $formatMoney($totals['net_salary'] ?? 0) }}
                    </span>

                    <span class="kp-summary-meta">
                        Total net pay
                    </span>

                </div>

                <div class="kp-summary-card warning">

                    <span class="kp-summary-label">
                        Employer Cost
                    </span>

                    <span class="kp-summary-value">
                        {{ $formatMoney($totals['total_employer_cost'] ?? 0) }}
                    </span>

                    <span class="kp-summary-meta">
                        Gross + employer contributions
                    </span>

                </div>

            </div>

            {{-- ============================================================
                 REPORT TABLE
            ============================================================= --}}

            <div class="kp-card kp-report-card">

                <div class="kp-report-head">

                    <div>

                        <h2 class="kp-report-title">
                            Employee Salary Details
                        </h2>

                        <p class="kp-report-meta">

                            {{ $periodLabel }}

                            @if(!empty($report['run']))
                                · Payroll Run #{{ $report['run']->id }}
                            @endif

                            · {{ number_format($totals['employee_count'] ?? 0) }}
                            employee(s)

                        </p>

                    </div>

                    <div class="kp-header-actions">

                        <a
                            href="{{ route('reports.salary.print', $printQuery) }}"
                            target="_blank"
                            rel="noopener"
                            class="kp-btn kp-btn-light"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5h-2M6 14h12v6H6z"
                                />
                            </svg>

                            Print

                        </a>

                    </div>

                </div>

                <div class="kp-report-body">

                    @if($rows->isEmpty())

                        <div class="kp-empty-state">

                            <div class="kp-empty-inner">

                                <span class="kp-empty-icon">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        aria-hidden="true"
                                    >
                                        <circle
                                            cx="12"
                                            cy="8"
                                            r="3"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 20a7 7 0 0 1 14 0"
                                        />
                                    </svg>

                                </span>

                                <h2 class="kp-empty-title">
                                    No Salary Records Found
                                </h2>

                                <p class="kp-empty-text">
                                    No payroll records match the selected filters.
                                    Try another department, employee, position or
                                    employment status.
                                </p>

                            </div>

                        </div>

                    @else

                        <div class="kp-table-wrap">

                            <table class="kp-table">

                                <thead>

                                    <tr>

                                        <th>
                                            #
                                        </th>

                                        <th>
                                            Employee
                                        </th>

                                        <th>
                                            Department
                                        </th>

                                        <th>
                                            Position
                                        </th>

                                        <th class="text-right">
                                            Basic Salary
                                        </th>

                                        <th class="text-right">
                                            Housing
                                        </th>

                                        <th class="text-right">
                                            Transport
                                        </th>

                                        <th class="text-right">
                                            Other Allowances
                                        </th>

                                        <th class="text-right">
                                            Gross Salary
                                        </th>

                                        <th class="text-right">
                                            Deductions
                                        </th>

                                        <th class="text-right">
                                            Net Salary
                                        </th>

                                        <th class="text-right">
                                            Employer Contributions
                                        </th>

                                        <th class="text-right">
                                            Employer Cost
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($rows as $index => $row)

                                        @php
                                            $employeeName =
                                                $row['employee_name']
                                                ?? 'Unknown Employee';

                                            $employeeNumber =
                                                $row['employee_number']
                                                ?? '';
                                        @endphp

                                        <tr>

                                            <td>
                                                {{ $index + 1 }}
                                            </td>

                                            <td>

                                                <div class="kp-employee">

                                                    <span class="kp-avatar">
                                                        {{ $initials($employeeName) }}
                                                    </span>

                                                    <span class="kp-employee-info">

                                                        <span class="kp-employee-name">
                                                            {{ $employeeName }}
                                                        </span>

                                                        @if($employeeNumber)

                                                            <span class="kp-employee-number">
                                                                {{ $employeeNumber }}
                                                            </span>

                                                        @endif

                                                    </span>

                                                </div>

                                            </td>

                                            <td>
                                                {{ $row['department'] ?? '—' }}
                                            </td>

                                            <td>
                                                {{ $row['position'] ?? '—' }}
                                            </td>

                                            <td class="text-right kp-money">
                                                {{ $formatMoney($row['basic_salary'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money">
                                                {{ $formatMoney($row['housing_allowance'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money">
                                                {{ $formatMoney($row['transport_allowance'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money">
                                                {{ $formatMoney($row['other_allowances'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money kp-gross">
                                                {{ $formatMoney($row['gross_salary'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money">
                                                {{ $formatMoney($row['employee_deductions'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money kp-net">
                                                {{ $formatMoney($row['net_salary'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money">
                                                {{ $formatMoney($row['employer_contributions'] ?? 0) }}
                                            </td>

                                            <td class="text-right kp-money kp-cost">
                                                {{ $formatMoney($row['total_employer_cost'] ?? 0) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                                <tfoot>

                                    <tr>

                                        <td colspan="4">
                                            GRAND TOTAL
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['basic_salary'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['housing_allowance'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['transport_allowance'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['other_allowances'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['gross_salary'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['employee_deductions'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['net_salary'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['employer_contributions'] ?? 0) }}
                                        </td>

                                        <td class="text-right">
                                            {{ $formatMoney($totals['total_employer_cost'] ?? 0) }}
                                        </td>

                                    </tr>

                                </tfoot>

                            </table>

                        </div>

                        {{-- =================================================
                             REPORT FOOTER SUMMARY
                        ================================================== --}}

                        <div class="kp-footer-summary">

                            <span>
                                <strong>
                                    {{ number_format($totals['employee_count'] ?? 0) }}
                                </strong>
                                employee(s)
                            </span>

                            <span>
                                Average Basic:
                                <strong>
                                    {{ $formatMoney($totals['average_basic_salary'] ?? 0) }}
                                </strong>
                            </span>

                            <span>
                                Average Gross:
                                <strong>
                                    {{ $formatMoney($totals['average_gross_salary'] ?? 0) }}
                                </strong>
                            </span>

                            <span>
                                Average Net:
                                <strong>
                                    {{ $formatMoney($totals['average_net_salary'] ?? 0) }}
                                </strong>
                            </span>

                            <span>
                                Average Employer Cost:
                                <strong>
                                    {{ $formatMoney($totals['average_employer_cost'] ?? 0) }}
                                </strong>
                            </span>

                        </div>

                    @endif

                </div>

            </div>

        @endif

    </div>

</x-app-layout>