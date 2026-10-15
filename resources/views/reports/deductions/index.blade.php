<x-app-layout title="Deduction Reports">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #dce6ea;
            --kp-text: #18323b;
            --kp-muted: #6b7d84;

            --kp-success: #16794c;
            --kp-success-soft: #eaf7f0;

            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;

            --kp-white: #ffffff;
            --kp-background: #f6f9fa;

            --kp-shadow: 0 5px 18px rgba(13, 65, 84, .07);
            --kp-shadow-hover: 0 10px 26px rgba(13, 65, 84, .12);
        }

        .kp-deductions-page {
            width: 100%;
            max-width: 100%;
            padding: 18px 20px 32px;
            box-sizing: border-box;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-deductions-page *,
        .kp-deductions-page *::before,
        .kp-deductions-page *::after {
            box-sizing: border-box;
        }

        /* ------------------------------------------------------------------
           Page Header
        ------------------------------------------------------------------ */

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        .kp-page-heading {
            min-width: 0;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 7px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-breadcrumb span:last-child {
            color: var(--kp-primary);
        }

        .kp-heading-row {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .kp-heading-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-heading-icon svg {
            width: 22px;
            height: 22px;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 24px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-description {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .kp-btn {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition:
                background .18s ease,
                border-color .18s ease,
                color .18s ease,
                transform .18s ease,
                box-shadow .18s ease;
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: var(--kp-white);
            box-shadow: 0 4px 10px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: var(--kp-white);
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(13, 65, 84, .2);
        }

        /* ------------------------------------------------------------------
           Statistics
        ------------------------------------------------------------------ */

        .kp-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .kp-stat-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 15px 16px;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            background: var(--kp-white);
            box-shadow: var(--kp-shadow);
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

        .kp-stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .kp-stat-label {
            margin: 0 0 6px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .045em;
        }

        .kp-stat-value {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            line-height: 1.15;
            font-weight: 800;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .kp-stat-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-stat-icon svg {
            width: 18px;
            height: 18px;
        }

        .kp-stat-note {
            margin-top: 7px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        /* ------------------------------------------------------------------
           Main Card
        ------------------------------------------------------------------ */

        .kp-report-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            background: var(--kp-white);
            box-shadow: var(--kp-shadow);
        }

        .kp-report-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #2d7187,
                #8db7c3
            );
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 17px 18px 14px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-card-heading {
            min-width: 0;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-result-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 5px 10px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #fbfcfd;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* ------------------------------------------------------------------
           Filters
        ------------------------------------------------------------------ */

        .kp-filter-area {
            padding: 15px 18px;
            border-bottom: 1px solid var(--kp-border);
            background: #fbfcfd;
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns: 1.25fr repeat(4, minmax(150px, 1fr));
            gap: 11px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin: 0 0 6px;
            color: var(--kp-text);
            font-size: 12px;
            font-weight: 800;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 40px;
            padding: 8px 11px;
            border: 1px solid #cbd9de;
            border-radius: 7px;
            background: var(--kp-white);
            color: var(--kp-text);
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition:
                border-color .18s ease,
                box-shadow .18s ease;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            grid-column: 1 / -1;
            padding-top: 2px;
        }

        .kp-filter-submit {
            min-height: 39px;
            padding: 8px 15px;
            border: 0;
            border-radius: 7px;
            background: var(--kp-primary);
            color: var(--kp-white);
            font-family: inherit;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: background .18s ease, transform .18s ease;
        }

        .kp-filter-submit:hover {
            background: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .kp-filter-reset {
            min-height: 39px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: var(--kp-white);
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .kp-filter-reset:hover {
            border-color: #b7cbd2;
            background: #f7fafb;
        }

        /* ------------------------------------------------------------------
           Report Information
        ------------------------------------------------------------------ */

        .kp-report-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 18px;
            border-bottom: 1px solid var(--kp-border);
            background: var(--kp-primary-soft);
        }

        .kp-period-info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 18px;
        }

        .kp-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-meta-item strong {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-filter-badge {
            display: inline-flex;
            align-items: center;
            min-height: 27px;
            padding: 4px 9px;
            border: 1px solid #c9dce2;
            border-radius: 6px;
            background: var(--kp-white);
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
        }

        /* ------------------------------------------------------------------
           Table
        ------------------------------------------------------------------ */

        .kp-table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .kp-table {
            width: 100%;
            min-width: 1180px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13.5px;
        }

        .kp-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 11px 10px;
            border-bottom: 1px solid #cbd9de;
            background: #f4f8f9;
            color: var(--kp-primary-dark);
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .035em;
            white-space: nowrap;
        }

        .kp-table thead th.amount {
            text-align: right;
        }

        .kp-table tbody td {
            padding: 11px 10px;
            border-bottom: 1px solid #edf1f3;
            color: var(--kp-text);
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table tbody tr:hover td {
            background: #fbfdfe;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-number {
            width: 42px;
            color: var(--kp-muted) !important;
            text-align: center;
        }

        .kp-employee-cell {
            min-width: 180px;
        }

        .kp-employee-name {
            display: block;
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-employee-number {
            display: block;
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 11.5px;
        }

        .kp-department,
        .kp-position {
            color: #465d65;
        }

        .kp-amount {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .kp-zero {
            color: #9aa8ad;
        }

        .kp-total-cell {
            color: var(--kp-primary-dark) !important;
            font-weight: 800;
        }

        .kp-net-cell {
            color: var(--kp-success) !important;
            font-weight: 800;
        }

        /* ------------------------------------------------------------------
           Grand Total
        ------------------------------------------------------------------ */

        .kp-grand-total {
            border-top: 2px solid var(--kp-primary);
            background: #f4f8f9;
        }

        .kp-grand-total td {
            padding: 12px 10px !important;
            border-bottom: 0 !important;
            color: var(--kp-primary-dark) !important;
            font-weight: 800 !important;
        }

        /* ------------------------------------------------------------------
           Empty State
        ------------------------------------------------------------------ */

        .kp-empty-state {
            padding: 54px 20px 58px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 54px;
            height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 13px;
            border-radius: 13px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 560px;
            margin: 6px auto 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        /* ------------------------------------------------------------------
           Error Messages
        ------------------------------------------------------------------ */

        .kp-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 12px;
            font-weight: 600;
        }

        /* ------------------------------------------------------------------
           Responsive
        ------------------------------------------------------------------ */

        @media (max-width: 1250px) {
            .kp-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 1100px) {
            .kp-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {
            .kp-deductions-page {
                padding: 14px 12px 26px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-report-meta {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-period-info {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 520px) {
            .kp-stats-grid {
                grid-template-columns: 1fr;
            }

            .kp-page-title {
                font-size: 21px;
            }

            .kp-heading-icon {
                width: 38px;
                height: 38px;
                flex-basis: 38px;
            }

            .kp-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-result-count {
                width: 100%;
            }

            .kp-filter-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-filter-submit,
            .kp-filter-reset {
                width: 100%;
            }
        }
    </style>

    @php
        $hasReport = !is_null($report);

        $totals = $hasReport
            ? data_get($report, 'totals', [])
            : [];

        $rows = $hasReport
            ? collect(data_get($report, 'rows', []))
            : collect();

        $period = $hasReport
            ? data_get($report, 'period')
            : null;

        $payrollRun = $hasReport
            ? data_get($report, 'payroll_run')
            : null;

        $selectedDeductionType = request('deduction_type');

        $selectedDeductionLabel = $selectedDeductionType
            ? ($deductionTypes[$selectedDeductionType] ?? null)
            : null;

        $formatMoney = function ($value) {
            return 'KSh ' . number_format((float) ($value ?? 0), 2);
        };

        $periodLabel = function ($period) {
            if (!$period) {
                return '—';
            }

            $name = data_get($period, 'name');

            if ($name) {
                return $name;
            }

            $start = data_get($period, 'start_date');
            $end = data_get($period, 'end_date');

            if ($start && $end) {
                try {
                    return \Carbon\Carbon::parse($start)->format('d M Y')
                        . ' – '
                        . \Carbon\Carbon::parse($end)->format('d M Y');
                } catch (\Throwable $e) {
                    return $start . ' – ' . $end;
                }
            }

            return 'Payroll Period #' . data_get($period, 'id', '—');
        };
    @endphp

    <div class="kp-deductions-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div class="kp-page-heading">

                <div class="kp-breadcrumb">
                    <span>Reports</span>
                    <span>›</span>
                    <span>Deduction Report</span>
                </div>

                <div class="kp-heading-row">

                    <div class="kp-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h5"/>
                            <path d="M8 16h3"/>
                            <path d="M16 11v6"/>
                            <path d="M13 14l3 3 3-3"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="kp-page-title">
                            Deduction Report
                        </h1>

                        <p class="kp-page-description">
                            Review employee deductions, statutory contributions,
                            loan repayments and net salary for a selected payroll period.
                        </p>
                    </div>

                </div>

            </div>

            @if ($hasReport)
                <div class="kp-header-actions">

                    <a
                        href="{{ route('reports.deductions.print', request()->only([
                            'payroll_period_id',
                            'department_id',
                            'employee_id',
                            'position_id',
                            'employment_status',
                            'deduction_type',
                        ])) }}"
                        target="_blank"
                        class="kp-btn kp-btn-primary"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9V3h12v6"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 14h12v7H6z"/>
                            <path d="M18 12h.01"/>
                        </svg>

                        Print Report
                    </a>

                </div>
            @endif

        </div>

        {{-- ================================================================
             SUMMARY CARDS
        ================================================================= --}}
        @if ($hasReport)

            <div class="kp-stats-grid">

                {{-- Employees --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">Employees</p>

                            <p class="kp-stat-value">
                                {{ number_format((int) data_get($totals, 'employee_count', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                Employees included in report
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- Total Deductions --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">Total Deductions</p>

                            <p class="kp-stat-value">
                                {{ $formatMoney(data_get($totals, 'total_deductions', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                All employee deductions
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v20"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7"/>
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- PAYE --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">PAYE</p>

                            <p class="kp-stat-value">
                                {{ $formatMoney(data_get($totals, 'paye', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                Income tax deducted
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                <path d="M7 8h10"/>
                                <path d="M7 12h3"/>
                                <path d="M14 12h3"/>
                                <path d="M7 16h3"/>
                                <path d="M14 16h3"/>
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- NSSF --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">NSSF</p>

                            <p class="kp-stat-value">
                                {{ $formatMoney(data_get($totals, 'nssf', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                Employee NSSF deductions
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19V5"/>
                                <path d="M4 19h16"/>
                                <path d="M8 16v-5"/>
                                <path d="M12 16V8"/>
                                <path d="M16 16v-8"/>
                                <path d="M20 16V4"/>
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- SHIF --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">SHIF</p>

                            <p class="kp-stat-value">
                                {{ $formatMoney(data_get($totals, 'shif', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                Employee SHIF deductions
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 21s8-4.35 8-10V5l-8-3-8 3v6c0 5.65 8 10 8 10z"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- Housing Levy --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">Housing Levy</p>

                            <p class="kp-stat-value">
                                {{ $formatMoney(data_get($totals, 'housing_levy', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                Employee housing levy
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 11.5 12 4l9 7.5"/>
                                <path d="M5 10v9h14v-9"/>
                                <path d="M9 19v-5h6v5"/>
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- HELB --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">HELB</p>

                            <p class="kp-stat-value">
                                {{ $formatMoney(data_get($totals, 'helb', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                Loan repayments
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="M7 15h4"/>
                                <path d="M7 9h10"/>
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- Pension --}}
                <div class="kp-stat-card">
                    <div class="kp-stat-top">

                        <div>
                            <p class="kp-stat-label">Pension</p>

                            <p class="kp-stat-value">
                                {{ $formatMoney(data_get($totals, 'pension', 0)) }}
                            </p>

                            <div class="kp-stat-note">
                                Employee pension deductions
                            </div>
                        </div>

                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v20"/>
                                <path d="M17 5.5A5 5 0 0 0 12 3a5 5 0 0 0 0 10h0a5 5 0 0 1 0 10 5 5 0 0 1-5-2.5"/>
                            </svg>
                        </div>

                    </div>
                </div>

            </div>

        @endif

        {{-- ================================================================
             MAIN REPORT CARD
        ================================================================= --}}
        <div class="kp-report-card">

            {{-- Card Header --}}
            <div class="kp-card-header">

                <div class="kp-card-heading">
                    <h2 class="kp-card-title">
                        Deduction Report
                    </h2>

                    <p class="kp-card-subtitle">
                        Select a payroll period and optional filters to review deductions.
                    </p>
                </div>

                @if ($hasReport)
                    <div class="kp-result-count">
                        {{ number_format($rows->count()) }}
                        {{ $rows->count() === 1 ? 'employee' : 'employees' }}
                    </div>
                @endif

            </div>

            {{-- ============================================================
                 FILTER FORM
            ============================================================= --}}
            <div class="kp-filter-area">

                <form
                    method="GET"
                    action="{{ route('reports.deductions.index') }}"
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
                                class="kp-select"
                                required
                            >
                                <option value="">
                                    Select payroll period
                                </option>

                                @foreach ($periods as $periodOption)
                                    <option
                                        value="{{ $periodOption->id }}"
                                        @selected((string) request('payroll_period_id') === (string) $periodOption->id)
                                    >
                                        {{ $periodLabel($periodOption) }}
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

                                @foreach ($departments as $department)
                                    <option
                                        value="{{ $department->id }}"
                                        @selected((string) request('department_id') === (string) $department->id)
                                    >
                                        {{ $department->name
                                            ?? $department->title
                                            ?? $department->code
                                            ?? 'Department #' . $department->id }}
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

                                @foreach ($employees as $employee)
                                    @php
                                        $employeeName =
                                            $employee->full_name
                                            ?? $employee->name
                                            ?? trim(
                                                ($employee->first_name ?? '')
                                                . ' '
                                                . ($employee->middle_name ?? '')
                                                . ' '
                                                . ($employee->last_name ?? '')
                                            );

                                        $employeeName = trim($employeeName)
                                            ?: 'Employee #' . $employee->id;

                                        $employeeNumber =
                                            $employee->employee_number
                                            ?? $employee->staff_number
                                            ?? $employee->employee_no;
                                    @endphp

                                    <option
                                        value="{{ $employee->id }}"
                                        @selected((string) request('employee_id') === (string) $employee->id)
                                    >
                                        {{ $employeeNumber
                                            ? $employeeNumber . ' — '
                                            : '' }}{{ $employeeName }}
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

                                @foreach ($positions as $position)
                                    @php
                                        $positionLabel =
                                            $position->title
                                            ?? $position->position_name
                                            ?? $position->job_title
                                            ?? $position->code
                                            ?? 'Position #' . $position->id;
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

                        {{-- Deduction Type --}}
                        <div class="kp-field">

                            <label for="deduction_type">
                                Deduction Type
                            </label>

                            <select
                                id="deduction_type"
                                name="deduction_type"
                                class="kp-select"
                            >
                                <option value="">
                                    All Deductions
                                </option>

                                @foreach ($deductionTypes as $key => $label)
                                    <option
                                        value="{{ $key }}"
                                        @selected((string) request('deduction_type') === (string) $key)
                                    >
                                        {{ $label }}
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
                                    value="terminated"
                                    @selected(request('employment_status') === 'terminated')
                                >
                                    Terminated
                                </option>

                                <option
                                    value="on_leave"
                                    @selected(request('employment_status') === 'on_leave')
                                >
                                    On Leave
                                </option>
                            </select>

                        </div>

                        {{-- Actions --}}
                        <div class="kp-filter-actions">

                            <button
                                type="submit"
                                class="kp-filter-submit"
                            >
                                Generate Report
                            </button>

                            <a
                                href="{{ route('reports.deductions.index') }}"
                                class="kp-filter-reset"
                            >
                                Reset Filters
                            </a>

                        </div>

                    </div>

                </form>

            </div>

            {{-- ============================================================
                 REPORT META
            ============================================================= --}}
            @if ($hasReport && $period)

                <div class="kp-report-meta">

                    <div class="kp-period-info">

                        <div class="kp-meta-item">
                            <span>Period:</span>
                            <strong>
                                {{ $periodLabel($period) }}
                            </strong>
                        </div>

                        @if (data_get($period, 'start_date') && data_get($period, 'end_date'))
                            <div class="kp-meta-item">
                                <span>Dates:</span>
                                <strong>
                                    {{ \Carbon\Carbon::parse(data_get($period, 'start_date'))->format('d M Y') }}
                                    –
                                    {{ \Carbon\Carbon::parse(data_get($period, 'end_date'))->format('d M Y') }}
                                </strong>
                            </div>
                        @endif

                        @if ($payrollRun)
                            <div class="kp-meta-item">
                                <span>Run:</span>
                                <strong>
                                    #{{ data_get($payrollRun, 'id', '—') }}
                                </strong>
                            </div>
                        @endif

                    </div>

                    @if ($selectedDeductionLabel)
                        <div class="kp-filter-badge">
                            Showing: {{ $selectedDeductionLabel }}
                        </div>
                    @endif

                </div>

            @endif

            {{-- ============================================================
                 REPORT TABLE
            ============================================================= --}}
            @if ($hasReport)

                @if ($rows->isNotEmpty())

                    <div class="kp-table-wrapper">

                        <table class="kp-table">

                            <thead>
                                <tr>
                                    <th class="kp-number">#</th>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Position</th>
                                    <th class="amount">PAYE</th>
                                    <th class="amount">NSSF</th>
                                    <th class="amount">SHIF</th>
                                    <th class="amount">Housing Levy</th>
                                    <th class="amount">HELB</th>
                                    <th class="amount">Pension</th>
                                    <th class="amount">Other</th>
                                    <th class="amount">Total Deductions</th>
                                    <th class="amount">Net Salary</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($rows as $index => $row)

                                    <tr>

                                        <td class="kp-number">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="kp-employee-cell">

                                            <span class="kp-employee-name">
                                                {{ data_get($row, 'employee_name', '—') }}
                                            </span>

                                            @if (data_get($row, 'employee_number'))
                                                <span class="kp-employee-number">
                                                    {{ data_get($row, 'employee_number') }}
                                                </span>
                                            @endif

                                        </td>

                                        <td class="kp-department">
                                            {{ data_get($row, 'department', '—') }}
                                        </td>

                                        <td class="kp-position">
                                            {{ data_get($row, 'position', '—') }}
                                        </td>

                                        <td class="kp-amount {{ (float) data_get($row, 'paye', 0) == 0 ? 'kp-zero' : '' }}">
                                            {{ number_format((float) data_get($row, 'paye', 0), 2) }}
                                        </td>

                                        <td class="kp-amount {{ (float) data_get($row, 'nssf', 0) == 0 ? 'kp-zero' : '' }}">
                                            {{ number_format((float) data_get($row, 'nssf', 0), 2) }}
                                        </td>

                                        <td class="kp-amount {{ (float) data_get($row, 'shif', 0) == 0 ? 'kp-zero' : '' }}">
                                            {{ number_format((float) data_get($row, 'shif', 0), 2) }}
                                        </td>

                                        <td class="kp-amount {{ (float) data_get($row, 'housing_levy', 0) == 0 ? 'kp-zero' : '' }}">
                                            {{ number_format((float) data_get($row, 'housing_levy', 0), 2) }}
                                        </td>

                                        <td class="kp-amount {{ (float) data_get($row, 'helb', 0) == 0 ? 'kp-zero' : '' }}">
                                            {{ number_format((float) data_get($row, 'helb', 0), 2) }}
                                        </td>

                                        <td class="kp-amount {{ (float) data_get($row, 'pension', 0) == 0 ? 'kp-zero' : '' }}">
                                            {{ number_format((float) data_get($row, 'pension', 0), 2) }}
                                        </td>

                                        <td class="kp-amount {{ (float) data_get($row, 'other_deductions', 0) == 0 ? 'kp-zero' : '' }}">
                                            {{ number_format((float) data_get($row, 'other_deductions', 0), 2) }}
                                        </td>

                                        <td class="kp-amount kp-total-cell">
                                            {{ number_format((float) data_get($row, 'total_deductions', 0), 2) }}
                                        </td>

                                        <td class="kp-amount kp-net-cell">
                                            {{ number_format((float) data_get($row, 'net_salary', 0), 2) }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                            <tfoot>

                                <tr class="kp-grand-total">

                                    <td colspan="4">
                                        GRAND TOTAL
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'paye', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'nssf', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'shif', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'housing_levy', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'helb', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'pension', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'other_deductions', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'total_deductions', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'net_salary', 0), 2) }}
                                    </td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>

                @else

                    <div class="kp-empty-state">

                        <div class="kp-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                                <path d="M8.5 11h5"/>
                            </svg>
                        </div>

                        <h3 class="kp-empty-title">
                            No deduction records found
                        </h3>

                        <p class="kp-empty-text">
                            No processed payroll records match the selected
                            payroll period and filters. Try another period or
                            remove some filters.
                        </p>

                    </div>

                @endif

            @else

                <div class="kp-empty-state">

                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h5"/>
                            <path d="M8 16h3"/>
                        </svg>
                    </div>

                    <h3 class="kp-empty-title">
                        Select a payroll period
                    </h3>

                    <p class="kp-empty-text">
                        Select a payroll period above to generate a detailed
                        deduction report covering PAYE, NSSF, SHIF, Housing
                        Levy, HELB, Pension and other employee deductions.
                    </p>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>