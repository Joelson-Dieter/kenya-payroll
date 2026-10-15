<x-app-layout title="Employer Cost Report">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #d9e5e9;
            --kp-border-dark: #c7d8dd;

            --kp-text: #18323b;
            --kp-muted: #6b7d84;

            --kp-success: #16794c;
            --kp-success-soft: #eaf7f0;

            --kp-warning: #a66a00;
            --kp-warning-soft: #fff6df;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;

            --kp-white: #ffffff;
            --kp-background: #f5f8f9;
            --kp-surface: #fbfcfd;

            --kp-shadow-sm: 0 2px 7px rgba(18, 45, 55, .045);
            --kp-shadow-md: 0 5px 18px rgba(18, 45, 55, .065);
        }

        .kp-employer-cost-page {
            width: 100%;
            padding: 16px 18px 30px;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.45;
            box-sizing: border-box;
        }

        .kp-employer-cost-page *,
        .kp-employer-cost-page *::before,
        .kp-employer-cost-page *::after {
            box-sizing: border-box;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================ */

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 16px;
        }

        .kp-page-heading {
            min-width: 0;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .kp-breadcrumb .active {
            color: var(--kp-primary);
        }

        .kp-heading-row {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .kp-heading-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #d2e4e9;
            border-radius: 11px;
            color: var(--kp-primary);
            background: linear-gradient(145deg, #eef7f9, #e6f1f4);
            box-shadow: var(--kp-shadow-sm);
        }

        .kp-heading-icon svg {
            width: 22px;
            height: 22px;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.18;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .kp-page-description {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        /* ================================================================
           BUTTONS
        ================================================================ */

        .kp-btn {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            text-decoration: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 750;
            line-height: 1;
            cursor: pointer;
            transition:
                background .15s ease,
                border-color .15s ease,
                color .15s ease,
                box-shadow .15s ease,
                transform .15s ease;
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: var(--kp-white);
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 11px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            color: var(--kp-white);
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: var(--kp-white);
            border-color: var(--kp-border-dark);
        }

        .kp-btn-secondary:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: #b8cfd6;
        }

        /* ================================================================
           STATISTICS
        ================================================================ */

        .kp-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 11px;
            margin-bottom: 15px;
        }

        .kp-stat-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 15px 16px 14px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow-sm);
            transition:
                transform .15s ease,
                box-shadow .15s ease,
                border-color .15s ease;
        }

        .kp-stat-card:hover {
            transform: translateY(-1px);
            border-color: #cbdce1;
            box-shadow: var(--kp-shadow-md);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--kp-primary);
        }

        .kp-stat-card.success::before {
            background: var(--kp-success);
        }

        .kp-stat-card.warning::before {
            background: var(--kp-warning);
        }

        .kp-stat-card.dark::before {
            background: var(--kp-primary-dark);
        }

        .kp-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .kp-stat-label {
            min-width: 0;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.3;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .025em;
        }

        .kp-stat-icon {
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #d6e7eb;
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-stat-card.success .kp-stat-icon {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border-color: #d5eadf;
        }

        .kp-stat-card.warning .kp-stat-icon {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
            border-color: #efdfb7;
        }

        .kp-stat-card.dark .kp-stat-icon {
            color: var(--kp-primary-dark);
            background: #edf1f3;
            border-color: #dce4e7;
        }

        .kp-stat-icon svg {
            width: 17px;
            height: 17px;
        }

        .kp-stat-value {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            line-height: 1.2;
            font-weight: 850;
            letter-spacing: -.015em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-variant-numeric: tabular-nums;
        }

        .kp-stat-card.success .kp-stat-value {
            color: var(--kp-success);
        }

        .kp-stat-subtitle {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.35;
        }

        /* ================================================================
           MAIN REPORT CARD
        ================================================================ */

        .kp-report-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow-md);
        }

        .kp-report-card::before {
            content: "";
            display: block;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #286c82,
                var(--kp-primary)
            );
        }

        .kp-report-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(
                180deg,
                #ffffff 0%,
                #fbfcfd 100%
            );
        }

        .kp-report-heading {
            min-width: 0;
        }

        .kp-report-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            line-height: 1.3;
            font-weight: 800;
        }

        .kp-report-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-result-count {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 29px;
            padding: 0 10px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d2e3e8;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }

        /* ================================================================
           FILTER PANEL
        ================================================================ */

        .kp-filter-panel {
            margin: 13px 16px 15px;
            padding: 13px;
            background: linear-gradient(
                145deg,
                #f8fafb 0%,
                #f3f7f8 100%
            );
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
        }

        .kp-filter-heading {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 11px;
            color: var(--kp-primary-dark);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .025em;
        }

        .kp-filter-heading svg {
            width: 16px;
            height: 16px;
            color: var(--kp-primary);
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns:
                minmax(180px, 1.25fr)
                minmax(150px, 1fr)
                minmax(170px, 1.1fr)
                minmax(150px, 1fr)
                minmax(150px, 1fr)
                minmax(175px, 1.1fr);
            gap: 9px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-text);
            font-size: 12px;
            line-height: 1.25;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-field select {
            width: 100%;
            height: 39px;
            padding: 0 10px;
            color: var(--kp-text);
            background: var(--kp-white);
            border: 1px solid #cbdbe0;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            line-height: 1;
            transition:
                border-color .15s ease,
                box-shadow .15s ease,
                background .15s ease;
        }

        .kp-field select:hover {
            border-color: #b9cdd3;
        }

        .kp-field select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
        }

        .kp-filter-actions .kp-btn {
            flex: 1 1 0;
            min-width: 0;
        }

        /* ================================================================
           ALERT
        ================================================================ */

        .kp-alert {
            margin: 0 16px 14px;
            padding: 10px 12px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border: 1px solid #efcac6;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-alert svg {
            width: 17px;
            height: 17px;
            flex: 0 0 17px;
            margin-top: 1px;
        }

        /* ================================================================
           TABLE
        ================================================================ */

        .kp-table-section {
            padding: 0 16px 16px;
        }

        .kp-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            background: var(--kp-white);
            box-shadow: 0 1px 3px rgba(20,45,55,.025);
        }

        .kp-report-table {
            width: 100%;
            min-width: 1700px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        .kp-report-table th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 9px 9px;
            color: #49636c;
            background: #f1f6f8;
            border-bottom: 1px solid var(--kp-border);
            text-align: left;
            font-size: 10.5px;
            line-height: 1.25;
            font-weight: 850;
            text-transform: uppercase;
            letter-spacing: .025em;
            white-space: nowrap;
        }

        .kp-report-table th.amount,
        .kp-report-table td.amount {
            text-align: right;
        }

        .kp-report-table th.center,
        .kp-report-table td.center {
            text-align: center;
        }

        .kp-report-table td {
            padding: 9px;
            color: var(--kp-text);
            background: var(--kp-white);
            border-bottom: 1px solid #edf2f4;
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-report-table tbody tr:hover td {
            background: #f9fbfc;
        }

        .kp-report-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-employee-name {
            color: var(--kp-primary-dark);
            font-weight: 750;
        }

        .kp-employee-number {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 11px;
            line-height: 1.25;
        }

        .kp-amount {
            font-variant-numeric: tabular-nums;
        }

        .kp-total-column {
            color: var(--kp-primary-dark) !important;
            font-weight: 800;
        }

        .kp-employer-cost-column {
            color: var(--kp-success) !important;
            font-weight: 850;
        }

        .kp-grand-total td {
            color: var(--kp-primary-dark);
            background: #eef5f7 !important;
            border-top: 2px solid #c7dce2;
            border-bottom: 0;
            font-weight: 800;
        }

        .kp-grand-total .kp-employer-cost-column {
            color: var(--kp-success) !important;
        }

        /* ================================================================
           EMPTY STATE
        ================================================================ */

        .kp-empty-state {
            padding: 42px 20px 45px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #d4e5e9;
            border-radius: 14px;
            color: var(--kp-primary);
            background: linear-gradient(
                145deg,
                #eef7f9,
                #e7f2f5
            );
            box-shadow: var(--kp-shadow-sm);
        }

        .kp-empty-icon svg {
            width: 27px;
            height: 27px;
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            line-height: 1.3;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 560px;
            margin: 5px auto 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.55;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1380px) {
            .kp-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: span 3;
            }
        }

        @media (max-width: 1000px) {
            .kp-employer-cost-page {
                padding: 15px 14px 28px;
            }

            .kp-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }

            .kp-page-header {
                align-items: flex-start;
            }
        }

        @media (max-width: 720px) {
            .kp-page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }
        }

        @media (max-width: 520px) {
            .kp-employer-cost-page {
                padding: 12px 10px 22px;
            }

            .kp-page-title {
                font-size: 21px;
            }

            .kp-page-description {
                font-size: 12px;
            }

            .kp-heading-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .kp-heading-icon svg {
                width: 20px;
                height: 20px;
            }

            .kp-stats-grid {
                grid-template-columns: 1fr;
            }

            .kp-report-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-result-count {
                align-self: flex-start;
            }

            .kp-filter-panel {
                margin-left: 10px;
                margin-right: 10px;
                padding: 11px;
            }

            .kp-table-section {
                padding-left: 10px;
                padding-right: 10px;
            }

            .kp-alert {
                margin-left: 10px;
                margin-right: 10px;
            }

            .kp-filter-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-filter-actions .kp-btn {
                width: 100%;
            }
        }
    </style>

    @php
        $money = function ($value) {
            return 'KSh ' . number_format((float) ($value ?? 0), 2);
        };

        $totals = $report['totals'] ?? [];

        $rows = $report['rows'] ?? collect();

        if (!($rows instanceof \Illuminate\Support\Collection)) {
            $rows = collect($rows);
        }

        $period = $report['period'] ?? null;
        $payrollRun = $report['payroll_run'] ?? null;

        $selectedPeriodId = request('payroll_period_id');
        $selectedDepartmentId = request('department_id');
        $selectedEmployeeId = request('employee_id');
        $selectedPositionId = request('position_id');
        $selectedEmploymentStatus = request('employment_status');

        $positionLabel = function ($position) {
            return $position->title
                ?? $position->position_name
                ?? $position->job_title
                ?? $position->code
                ?? '—';
        };

        $employeeLabel = function ($employee) {
            if (!empty($employee->full_name)) {
                return $employee->full_name;
            }

            if (!empty($employee->name)) {
                return $employee->name;
            }

            return trim(implode(' ', array_filter([
                $employee->first_name ?? null,
                $employee->middle_name ?? null,
                $employee->last_name ?? null,
            ]))) ?: 'Unknown Employee';
        };

        $departmentLabel = function ($department) {
            return $department->name
                ?? $department->title
                ?? $department->department_name
                ?? $department->code
                ?? '—';
        };

        $periodLabel = function ($item) {
            $name = $item->name
                ?? $item->period_name
                ?? $item->title
                ?? null;

            if ($name) {
                return $name;
            }

            $start = $item->start_date
                ?? $item->period_start
                ?? null;

            $end = $item->end_date
                ?? $item->period_end
                ?? null;

            if ($start && $end) {
                try {
                    return \Carbon\Carbon::parse($start)->format('d M Y')
                        . ' – '
                        . \Carbon\Carbon::parse($end)->format('d M Y');
                } catch (\Throwable $e) {
                    //
                }
            }

            return 'Payroll Period #' . $item->id;
        };

        $periodDates = '';

        if ($period) {
            $startDate = $period->start_date
                ?? $period->period_start
                ?? null;

            $endDate = $period->end_date
                ?? $period->period_end
                ?? null;

            if ($startDate && $endDate) {
                try {
                    $periodDates =
                        \Carbon\Carbon::parse($startDate)->format('d M Y')
                        . ' – '
                        . \Carbon\Carbon::parse($endDate)->format('d M Y');
                } catch (\Throwable $e) {
                    $periodDates = '';
                }
            }
        }
    @endphp

    <div class="kp-employer-cost-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================ --}}
        <div class="kp-page-header">

            <div class="kp-page-heading">

                <div class="kp-breadcrumb">
                    <span>Reports</span>
                    <span aria-hidden="true">/</span>
                    <span class="active">Employer Cost Report</span>
                </div>

                <div class="kp-heading-row">

                    <div class="kp-heading-icon">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M7 9h10M7 13h4M7 17h7"></path>
                            <path d="M16 13h2v4h-2z"></path>
                        </svg>
                    </div>

                    <div>
                        <h1 class="kp-page-title">
                            Employer Cost Report
                        </h1>

                        <p class="kp-page-description">
                            Review total employment cost by employee, including salary,
                            employer contributions and total employer cost.
                        </p>
                    </div>

                </div>

            </div>

            @if($report)
                <div class="kp-header-actions">
                    <a
                        href="{{ route('reports.employer-cost.print', request()->only([
                            'payroll_period_id',
                            'department_id',
                            'employee_id',
                            'position_id',
                            'employment_status',
                        ])) }}"
                        target="_blank"
                        class="kp-btn kp-btn-primary"
                    >
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>

                        Print Report
                    </a>
                </div>
            @endif

        </div>

        {{-- ================================================================
             SUMMARY CARDS
        ================================================================ --}}
        @if($report)

            <div class="kp-stats-grid">

                {{-- Employees --}}
                <div class="kp-stat-card">

                    <div class="kp-stat-top">
                        <span class="kp-stat-label">Employees</span>

                        <span class="kp-stat-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                    </div>

                    <p class="kp-stat-value">
                        {{ number_format((int) ($totals['employee_count'] ?? 0)) }}
                    </p>

                    <div class="kp-stat-subtitle">
                        Employees included in report
                    </div>

                </div>

                {{-- Basic Salary --}}
                <div class="kp-stat-card">

                    <div class="kp-stat-top">
                        <span class="kp-stat-label">Basic Salary</span>

                        <span class="kp-stat-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M15 8.5c-.8-.6-1.8-1-3-1-1.7 0-3 .9-3 2.1 0 1.3 1.1 1.8 3 2.2 1.9.4 3 .9 3 2.2 0 1.2-1.3 2.1-3 2.1-1.2 0-2.2-.4-3-1"></path>
                                <path d="M12 6.5v11"></path>
                            </svg>
                        </span>
                    </div>

                    <p class="kp-stat-value">
                        {{ $money($totals['basic_salary'] ?? 0) }}
                    </p>

                    <div class="kp-stat-subtitle">
                        Total basic salary
                    </div>

                </div>

                {{-- Gross Salary --}}
                <div class="kp-stat-card">

                    <div class="kp-stat-top">
                        <span class="kp-stat-label">Gross Salary</span>

                        <span class="kp-stat-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <path d="M7 9h10M7 13h6M7 16h4"></path>
                            </svg>
                        </span>
                    </div>

                    <p class="kp-stat-value">
                        {{ $money($totals['gross_salary'] ?? 0) }}
                    </p>

                    <div class="kp-stat-subtitle">
                        Total gross payroll
                    </div>

                </div>

                {{-- Employer Contributions --}}
                <div class="kp-stat-card warning">

                    <div class="kp-stat-top">
                        <span class="kp-stat-label">Employer Contributions</span>

                        <span class="kp-stat-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M12 3v18"></path>
                                <path d="M17 7.5c0-1.4-1.8-2.5-4-2.5S9 6.1 9 7.5 10.8 10 13 10s4 1.1 4 2.5S15.2 15 13 15s-4-1.1-4-2.5"></path>
                            </svg>
                        </span>
                    </div>

                    <p class="kp-stat-value">
                        {{ $money($totals['total_employer_contributions'] ?? 0) }}
                    </p>

                    <div class="kp-stat-subtitle">
                        Statutory and other employer costs
                    </div>

                </div>

                {{-- Net Salary --}}
                <div class="kp-stat-card">

                    <div class="kp-stat-top">
                        <span class="kp-stat-label">Net Salary</span>

                        <span class="kp-stat-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M20 7H5a2 2 0 0 1-2-2"></path>
                                <path d="M5 5h13a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V6"></path>
                                <circle cx="16" cy="13" r="1.5"></circle>
                            </svg>
                        </span>
                    </div>

                    <p class="kp-stat-value">
                        {{ $money($totals['net_salary'] ?? 0) }}
                    </p>

                    <div class="kp-stat-subtitle">
                        Total employee net pay
                    </div>

                </div>

                {{-- Total Employer Cost --}}
                <div class="kp-stat-card success">

                    <div class="kp-stat-top">
                        <span class="kp-stat-label">Total Employer Cost</span>

                        <span class="kp-stat-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M12 2v20"></path>
                                <path d="M17 5.5C16.2 4.6 14.7 4 13 4c-2.8 0-5 1.4-5 3.2 0 1.9 1.7 2.7 5 3.4 3.3.7 5 1.6 5 3.5 0 1.9-2.2 3.3-5 3.3-1.7 0-3.2-.6-4-1.5"></path>
                            </svg>
                        </span>
                    </div>

                    <p class="kp-stat-value">
                        {{ $money($totals['total_employer_cost'] ?? 0) }}
                    </p>

                    <div class="kp-stat-subtitle">
                        Gross salary + employer contributions
                    </div>

                </div>

            </div>

        @endif

        {{-- ================================================================
             REPORT CARD
        ================================================================ --}}
        <div class="kp-report-card">

            <div class="kp-report-card-header">

                <div class="kp-report-heading">

                    <h2 class="kp-report-title">
                        Employer Cost Report
                    </h2>

                    <p class="kp-report-subtitle">

                        @if($period)

                            {{ $periodLabel($period) }}

                            @if($periodDates)
                                · {{ $periodDates }}
                            @endif

                        @else

                            Select a payroll period to generate the report.

                        @endif

                    </p>

                </div>

                @if($report)

                    <span class="kp-result-count">
                        {{ number_format($rows->count()) }}
                        {{ $rows->count() === 1 ? 'employee' : 'employees' }}
                    </span>

                @endif

            </div>

            {{-- ============================================================
                 FILTER PANEL
            ============================================================= --}}
            <div class="kp-filter-panel">

                <div class="kp-filter-heading">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M4 5h16"></path>
                        <path d="M7 12h10"></path>
                        <path d="M10 19h4"></path>
                    </svg>

                    Report Filters

                </div>

                <form
                    method="GET"
                    action="{{ route('reports.employer-cost.index') }}"
                >

                    <div class="kp-filter-grid">

                        {{-- Payroll Period --}}
                        <div class="kp-field">

                            <label for="payroll_period_id">
                                Payroll Period
                                <span class="kp-required">*</span>
                            </label>

                            <select
                                id="payroll_period_id"
                                name="payroll_period_id"
                                required
                            >
                                <option value="">
                                    Select payroll period
                                </option>

                                @foreach($periods as $item)

                                    <option
                                        value="{{ $item->id }}"
                                        @selected((string) $selectedPeriodId === (string) $item->id)
                                    >
                                        {{ $periodLabel($item) }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Department --}}
                        <div class="kp-field">

                            <label for="department_id">
                                Department
                            </label>

                            <select
                                id="department_id"
                                name="department_id"
                            >
                                <option value="">
                                    All Departments
                                </option>

                                @foreach($departments as $department)

                                    <option
                                        value="{{ $department->id }}"
                                        @selected((string) $selectedDepartmentId === (string) $department->id)
                                    >
                                        {{ $departmentLabel($department) }}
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
                            >
                                <option value="">
                                    All Employees
                                </option>

                                @foreach($employees as $employee)

                                    <option
                                        value="{{ $employee->id }}"
                                        @selected((string) $selectedEmployeeId === (string) $employee->id)
                                    >
                                        {{ $employeeLabel($employee) }}

                                        @if(!empty($employee->employee_number))
                                            — {{ $employee->employee_number }}
                                        @elseif(!empty($employee->staff_number))
                                            — {{ $employee->staff_number }}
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
                            >
                                <option value="">
                                    All Positions
                                </option>

                                @foreach($positions as $position)

                                    <option
                                        value="{{ $position->id }}"
                                        @selected((string) $selectedPositionId === (string) $position->id)
                                    >
                                        {{ $positionLabel($position) }}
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
                                    value="terminated"
                                    @selected($selectedEmploymentStatus === 'terminated')
                                >
                                    Terminated
                                </option>

                                <option
                                    value="on_leave"
                                    @selected($selectedEmploymentStatus === 'on_leave')
                                >
                                    On Leave
                                </option>

                            </select>

                        </div>

                        {{-- Actions --}}
                        <div class="kp-filter-actions">

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-4-4"></path>
                                </svg>

                                Generate
                            </button>

                            <a
                                href="{{ route('reports.employer-cost.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

            </div>

            {{-- ============================================================
                 VALIDATION ERRORS
            ============================================================= --}}
            @if($errors->any())

                <div class="kp-alert">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>

                    <div>
                        {{ $errors->first() }}
                    </div>

                </div>

            @endif

            {{-- ============================================================
                 REPORT TABLE
            ============================================================= --}}
            @if($report)

                @if($rows->isNotEmpty())

                    <div class="kp-table-section">

                        <div class="kp-table-wrapper">

                            <table class="kp-report-table">

                                <thead>
                                    <tr>
                                        <th class="center">#</th>
                                        <th>Employee</th>
                                        <th>Department</th>
                                        <th>Position</th>
                                        <th class="amount">Basic Salary</th>
                                        <th class="amount">Housing</th>
                                        <th class="amount">Transport</th>
                                        <th class="amount">Other Allowances</th>
                                        <th class="amount">Gross Salary</th>
                                        <th class="amount">Employer NSSF</th>
                                        <th class="amount">Employer SHIF</th>
                                        <th class="amount">Housing Levy</th>
                                        <th class="amount">Employer NITA</th>
                                        <th class="amount">Employer Pension</th>
                                        <th class="amount">Other Contributions</th>
                                        <th class="amount">Employer Contributions</th>
                                        <th class="amount">Net Salary</th>
                                        <th class="amount">Total Employer Cost</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($rows as $index => $row)

                                        <tr>

                                            <td class="center">
                                                {{ $index + 1 }}
                                            </td>

                                            <td>

                                                <div class="kp-employee-name">
                                                    {{ $row['employee_name'] ?? 'Unknown Employee' }}
                                                </div>

                                                @if(!empty($row['employee_number']) && $row['employee_number'] !== '—')

                                                    <div class="kp-employee-number">
                                                        {{ $row['employee_number'] }}
                                                    </div>

                                                @endif

                                            </td>

                                            <td>
                                                {{ $row['department'] ?? '—' }}
                                            </td>

                                            <td>
                                                {{ $row['position'] ?? '—' }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['basic_salary'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['housing_allowance'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['transport_allowance'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['other_allowances'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount kp-total-column">
                                                {{ $money($row['gross_salary'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['employer_nssf'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['employer_shif'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['employer_housing_levy'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['employer_nita'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['employer_pension'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['other_employer_contributions'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount kp-total-column">
                                                {{ $money($row['total_employer_contributions'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount">
                                                {{ $money($row['net_salary'] ?? 0) }}
                                            </td>

                                            <td class="amount kp-amount kp-employer-cost-column">
                                                {{ $money($row['total_employer_cost'] ?? 0) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                    {{-- Grand Total --}}
                                    <tr class="kp-grand-total">

                                        <td colspan="4">
                                            GRAND TOTAL
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['basic_salary'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['housing_allowance'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['transport_allowance'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['other_allowances'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['gross_salary'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['employer_nssf'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['employer_shif'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['employer_housing_levy'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['employer_nita'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['employer_pension'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['other_employer_contributions'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['total_employer_contributions'] ?? 0) }}
                                        </td>

                                        <td class="amount">
                                            {{ $money($totals['net_salary'] ?? 0) }}
                                        </td>

                                        <td class="amount kp-employer-cost-column">
                                            {{ $money($totals['total_employer_cost'] ?? 0) }}
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                @else

                    <div class="kp-empty-state">

                        <div class="kp-empty-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                <path d="M7 9h10M7 13h5M7 17h8"></path>
                            </svg>
                        </div>

                        <h3 class="kp-empty-title">
                            No Payroll Data Found
                        </h3>

                        <p class="kp-empty-text">
                            There are no processed payroll records matching the selected
                            payroll period and filters.
                        </p>

                    </div>

                @endif

            @else

                <div class="kp-empty-state">

                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M4 19V5"></path>
                            <path d="M4 19h16"></path>
                            <path d="m7 15 4-5 3 3 5-7"></path>
                        </svg>
                    </div>

                    <h3 class="kp-empty-title">
                        Generate Employer Cost Report
                    </h3>

                    <p class="kp-empty-text">
                        Select a payroll period and apply any optional filters above
                        to review the total cost incurred by the employer.
                    </p>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>