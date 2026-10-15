<x-app-layout title="Payroll History Report">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #d8e4e8;
            --kp-border-soft: #e8eff2;

            --kp-text: #18323b;
            --kp-muted: #6b7d84;

            --kp-success: #16794c;
            --kp-success-soft: #eaf7f0;

            --kp-warning: #a56a00;
            --kp-warning-soft: #fff7e5;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;

            --kp-info: #1769aa;
            --kp-info-soft: #edf6ff;

            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;

            --kp-shadow:
                0 4px 16px rgba(13, 65, 84, 0.07);

            --kp-radius: 12px;
        }

        .kp-history-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 32px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-history-page * {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .kp-page-heading {
            min-width: 0;
        }

        .kp-page-heading h1 {
            margin: 0;
            color: var(--kp-primary);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        .kp-page-heading p {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.45;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition:
                background .15s ease,
                border-color .15s ease,
                color .15s ease,
                transform .15s ease;
            white-space: nowrap;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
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
            color: var(--kp-primary);
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd1d7;
        }

        .kp-btn-success {
            background: var(--kp-success);
            color: #fff;
        }

        .kp-btn-success:hover {
            background: #11623d;
            color: #fff;
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
            flex: 0 0 auto;
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Card
        |--------------------------------------------------------------------------
        */

        .kp-filter-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            box-shadow: var(--kp-shadow);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 16px;
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #f8fbfc 100%
            );
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .kp-card-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .kp-card-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            flex: 0 0 auto;
        }

        .kp-card-icon svg {
            width: 18px;
            height: 18px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-filter-body {
            padding: 15px 16px 16px;
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns:
                minmax(190px, 1.25fr)
                minmax(150px, .9fr)
                minmax(150px, .9fr)
                minmax(190px, 1.1fr)
                minmax(150px, .8fr)
                minmax(160px, .9fr)
                auto;
            gap: 11px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 40px;
            padding: 0 11px;
            border: 1px solid #cddbe0;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            font-size: 15px;
            outline: none;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-filter-actions {
            display: flex;
            align-items: end;
            gap: 8px;
            height: 40px;
        }

        /*
        |--------------------------------------------------------------------------
        | Active Filters
        |--------------------------------------------------------------------------
        */

        .kp-active-filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--kp-border-soft);
        }

        .kp-filter-label {
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
            margin-right: 2px;
        }

        .kp-filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 999px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 700;
        }

        /*
        |--------------------------------------------------------------------------
        | Summary Cards
        |--------------------------------------------------------------------------
        */

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .kp-summary-card {
            position: relative;
            overflow: hidden;
            min-width: 0;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            box-shadow: var(--kp-shadow);
            padding: 14px;
        }

        .kp-summary-card::after {
            content: "";
            position: absolute;
            width: 72px;
            height: 72px;
            right: -27px;
            top: -27px;
            border-radius: 50%;
            background: var(--kp-primary-soft);
            opacity: .75;
        }

        .kp-summary-label {
            position: relative;
            z-index: 1;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
            line-height: 1.35;
        }

        .kp-summary-value {
            position: relative;
            z-index: 1;
            margin-top: 6px;
            color: var(--kp-primary);
            font-size: 20px;
            font-weight: 800;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .kp-summary-meta {
            position: relative;
            z-index: 1;
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-summary-success .kp-summary-value {
            color: var(--kp-success);
        }

        .kp-summary-success::after {
            background: var(--kp-success-soft);
        }

        .kp-summary-warning .kp-summary-value {
            color: var(--kp-warning);
        }

        .kp-summary-warning::after {
            background: var(--kp-warning-soft);
        }

        .kp-summary-danger .kp-summary-value {
            color: var(--kp-danger);
        }

        .kp-summary-danger::after {
            background: var(--kp-danger-soft);
        }

        .kp-summary-info .kp-summary-value {
            color: var(--kp-info);
        }

        .kp-summary-info::after {
            background: var(--kp-info-soft);
        }

        /*
        |--------------------------------------------------------------------------
        | Report Cards
        |--------------------------------------------------------------------------
        */

        .kp-report-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(300px, .9fr);
            gap: 16px;
            align-items: start;
        }

        .kp-card {
            min-width: 0;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            box-shadow: var(--kp-shadow);
            overflow: hidden;
        }

        .kp-card-body {
            padding: 15px 16px;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1120px;
            font-size: 14px;
        }

        .kp-table th {
            padding: 10px 10px;
            background: #f6f9fa;
            color: #536a72;
            border-bottom: 1px solid var(--kp-border);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .035em;
            white-space: nowrap;
            text-align: left;
        }

        .kp-table td {
            padding: 10px;
            border-bottom: 1px solid var(--kp-border-soft);
            color: var(--kp-text);
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table tbody tr:hover {
            background: #f9fbfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-employee {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 210px;
        }

        .kp-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            flex: 0 0 auto;
        }

        .kp-employee-name {
            color: var(--kp-text);
            font-weight: 800;
        }

        .kp-employee-number {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-money {
            text-align: right !important;
            font-variant-numeric: tabular-nums;
        }

        .kp-net {
            color: var(--kp-success) !important;
            font-weight: 800;
        }

        .kp-statutory {
            color: var(--kp-warning) !important;
        }

        .kp-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-badge-success {
            background: var(--kp-success-soft);
            color: var(--kp-success);
        }

        .kp-badge-warning {
            background: var(--kp-warning-soft);
            color: var(--kp-warning);
        }

        .kp-badge-danger {
            background: var(--kp-danger-soft);
            color: var(--kp-danger);
        }

        .kp-badge-neutral {
            background: #f1f4f5;
            color: #60737a;
        }

        /*
        |--------------------------------------------------------------------------
        | Statutory Breakdown
        |--------------------------------------------------------------------------
        */

        .kp-statutory-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .kp-statutory-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .kp-statutory-row:last-child {
            border-bottom: 0;
        }

        .kp-statutory-name {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-statutory-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--kp-primary);
            flex: 0 0 auto;
        }

        .kp-statutory-amount {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .kp-statutory-total {
            margin-top: 8px;
            padding-top: 13px;
            border-top: 2px solid var(--kp-primary);
        }

        .kp-statutory-total .kp-statutory-name,
        .kp-statutory-total .kp-statutory-amount {
            color: var(--kp-primary);
            font-weight: 800;
        }

        /*
        |--------------------------------------------------------------------------
        | Grouped Tables
        |--------------------------------------------------------------------------
        */

        .kp-group-card {
            margin-top: 16px;
        }

        .kp-mini-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            min-width: 760px;
        }

        .kp-mini-table th {
            padding: 9px 10px;
            background: #f6f9fa;
            border-bottom: 1px solid var(--kp-border);
            color: #536a72;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .03em;
            text-align: left;
            white-space: nowrap;
        }

        .kp-mini-table td {
            padding: 9px 10px;
            border-bottom: 1px solid var(--kp-border-soft);
            white-space: nowrap;
        }

        .kp-mini-table tbody tr:last-child td {
            border-bottom: 0;
        }

        /*
        |--------------------------------------------------------------------------
        | Empty State
        |--------------------------------------------------------------------------
        */

        .kp-empty {
            padding: 50px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .kp-empty h3 {
            margin: 0;
            color: var(--kp-text);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-empty p {
            max-width: 520px;
            margin: 6px auto 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        /*
        |--------------------------------------------------------------------------
        | Responsive
        |--------------------------------------------------------------------------
        */

        @media (max-width: 1500px) {
            .kp-filter-grid {
                grid-template-columns:
                    repeat(4, minmax(150px, 1fr));
            }

            .kp-filter-actions {
                grid-column: span 4;
                justify-content: flex-end;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1100px) {
            .kp-report-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: span 2;
            }
        }

        @media (max-width: 700px) {
            .kp-history-page {
                padding: 8px 8px 24px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
                width: 100%;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-card-header {
                align-items: flex-start;
            }
        }

        @media (max-width: 450px) {
            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                padding: 13px;
            }
        }
    </style>

    @php
        $reportSummary = $report['summary'] ?? null;
        $statutorySummary = $report['statutory_summary'] ?? null;
        $employerSummary = $report['employer_summary'] ?? null;

        $items = $report['items'] ?? collect();
        $departmentSummary = $report['department_summary'] ?? collect();
        $positionSummary = $report['position_summary'] ?? collect();

        $selectedPeriodId = request('payroll_period_id');
        $selectedDepartmentId = request('department_id');
        $selectedPositionId = request('position_id');
        $selectedEmployeeId = request('employee_id');
        $selectedStatus = request('status');
        $selectedStatutoryType = request('statutory_type');

        $money = function ($value) {
            return number_format((float) ($value ?? 0), 2);
        };

        $employeeInitials = function ($item) {
            $name = trim(
                $item->employee_name
                ?? trim(
                    ($item->employee?->first_name ?? '')
                    . ' '
                    . ($item->employee?->last_name ?? '')
                )
            );

            if (!$name) {
                return 'NA';
            }

            $parts = preg_split('/\s+/', $name);

            if (count($parts) === 1) {
                return strtoupper(substr($parts[0], 0, 2));
            }

            return strtoupper(
                substr($parts[0], 0, 1)
                . substr(end($parts), 0, 1)
            );
        };

        $employeeName = function ($item) {
            return $item->employee_name
                ?? trim(
                    ($item->employee?->first_name ?? '')
                    . ' '
                    . ($item->employee?->last_name ?? '')
                )
                ?: 'Unknown Employee';
        };

        $statusClass = function ($status) {
            return match (strtolower((string) $status)) {
                'posted', 'approved', 'processed', 'completed'
                    => 'kp-badge-success',

                'draft', 'pending', 'processing'
                    => 'kp-badge-warning',

                'cancelled', 'failed', 'rejected'
                    => 'kp-badge-danger',

                default => 'kp-badge-neutral',
            };
        };

        $statusLabel = function ($status) {
            return ucwords(str_replace('_', ' ', (string) $status));
        };
    @endphp

    <div class="kp-history-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">
            <div class="kp-page-heading">
                <h1>Payroll History Report</h1>
                <p>
                    Review historical payroll, statutory deductions and
                    employer payroll costs from processed payroll runs.
                </p>
            </div>

            @if($report)
                <div class="kp-header-actions">
                    <a
                        href="{{ route('reports.payroll-history.print', request()->query()) }}"
                        target="_blank"
                        class="kp-btn kp-btn-light"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9V2h12v7"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 14h12v8H6z"/>
                        </svg>
                        Print
                    </a>

                    <a
                        href="{{ route('reports.payroll-history.export', request()->query()) }}"
                        class="kp-btn kp-btn-primary"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 3v12"/>
                            <path d="m7 10 5 5 5-5"/>
                            <path d="M5 21h14"/>
                        </svg>
                        Export
                    </a>
                </div>
            @endif
        </div>

        {{-- ================================================================
             FILTERS
        ================================================================= --}}
        <div class="kp-filter-card">

            <div class="kp-card-header">
                <div class="kp-card-header-left">
                    <div class="kp-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 5h16"/>
                            <path d="M7 12h10"/>
                            <path d="M10 19h4"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="kp-card-title">Report Filters</h2>
                        <p class="kp-card-subtitle">
                            Select the payroll period and narrow the report
                            using the available filters.
                        </p>
                    </div>
                </div>
            </div>

            <div class="kp-filter-body">

                <form
                    method="GET"
                    action="{{ route('reports.payroll-history.index') }}"
                >
                    <div class="kp-filter-grid">

                        {{-- Payroll Period --}}
                        <div class="kp-field">
                            <label for="payroll_period_id">
                                Payroll Period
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
                                    <option
                                        value="{{ $period->id }}"
                                        @selected((string) $selectedPeriodId === (string) $period->id)
                                    >
                                        {{ $period->name }}
                                        @if($period->start_date && $period->end_date)
                                            — {{ $period->start_date->format('d M Y') }}
                                            to {{ $period->end_date->format('d M Y') }}
                                        @endif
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
                                class="kp-select"
                            >
                                <option value="">
                                    All Departments
                                </option>

                                @foreach($departments as $department)
                                    <option
                                        value="{{ $department->id }}"
                                        @selected((string) $selectedDepartmentId === (string) $department->id)
                                    >
                                        {{ $department->name }}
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
                                        @selected((string) $selectedPositionId === (string) $position->id)
                                    >
                                        {{ $position->title }}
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
                                    <option
                                        value="{{ $employee->id }}"
                                        @selected((string) $selectedEmployeeId === (string) $employee->id)
                                    >
                                        {{ trim($employee->first_name . ' ' . $employee->last_name) }}
                                        @if(!empty($employee->employee_number))
                                            — {{ $employee->employee_number }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Payroll Status --}}
                        <div class="kp-field">
                            <label for="status">
                                Payroll Status
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="kp-select"
                            >
                                <option value="">
                                    All Statuses
                                </option>

                                <option
                                    value="draft"
                                    @selected($selectedStatus === 'draft')
                                >
                                    Draft
                                </option>

                                <option
                                    value="processed"
                                    @selected($selectedStatus === 'processed')
                                >
                                    Processed
                                </option>

                                <option
                                    value="approved"
                                    @selected($selectedStatus === 'approved')
                                >
                                    Approved
                                </option>

                                <option
                                    value="posted"
                                    @selected($selectedStatus === 'posted')
                                >
                                    Posted
                                </option>

                                <option
                                    value="cancelled"
                                    @selected($selectedStatus === 'cancelled')
                                >
                                    Cancelled
                                </option>
                            </select>
                        </div>

                        {{-- Statutory Type --}}
                        <div class="kp-field">
                            <label for="statutory_type">
                                Statutory Type
                            </label>

                            <select
                                id="statutory_type"
                                name="statutory_type"
                                class="kp-select"
                            >
                                <option value="">
                                    All Statutory Items
                                </option>

                                <option
                                    value="paye"
                                    @selected($selectedStatutoryType === 'paye')
                                >
                                    PAYE
                                </option>

                                <option
                                    value="nssf"
                                    @selected($selectedStatutoryType === 'nssf')
                                >
                                    NSSF
                                </option>

                                <option
                                    value="shif"
                                    @selected($selectedStatutoryType === 'shif')
                                >
                                    SHIF
                                </option>

                                <option
                                    value="housing_levy"
                                    @selected($selectedStatutoryType === 'housing_levy')
                                >
                                    Housing Levy
                                </option>

                                <option
                                    value="pension"
                                    @selected($selectedStatutoryType === 'pension')
                                >
                                    Pension
                                </option>

                                <option
                                    value="employer_nssf"
                                    @selected($selectedStatutoryType === 'employer_nssf')
                                >
                                    Employer NSSF
                                </option>

                                <option
                                    value="employer_housing_levy"
                                    @selected($selectedStatutoryType === 'employer_housing_levy')
                                >
                                    Employer Housing Levy
                                </option>

                                <option
                                    value="other_deductions"
                                    @selected($selectedStatutoryType === 'other_deductions')
                                >
                                    Other Deductions
                                </option>

                                <option
                                    value="loan_deductions"
                                    @selected($selectedStatutoryType === 'loan_deductions')
                                >
                                    Loan Deductions
                                </option>

                                <option
                                    value="advance_deductions"
                                    @selected($selectedStatutoryType === 'advance_deductions')
                                >
                                    Advance Deductions
                                </option>
                            </select>
                        </div>

                        {{-- Actions --}}
                        <div class="kp-filter-actions">

                            <a
                                href="{{ route('reports.payroll-history.index') }}"
                                class="kp-btn kp-btn-light"
                            >
                                Reset
                            </a>

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path d="m20 20-4-4"/>
                                </svg>
                                Generate
                            </button>

                        </div>

                    </div>

                    @if(
                        $selectedPeriodId ||
                        $selectedDepartmentId ||
                        $selectedPositionId ||
                        $selectedEmployeeId ||
                        $selectedStatus ||
                        $selectedStatutoryType
                    )
                        <div class="kp-active-filters">
                            <span class="kp-filter-label">
                                Active filters:
                            </span>

                            @if($selectedPeriodId)
                                @php
                                    $activePeriod = $periods->firstWhere('id', $selectedPeriodId);
                                @endphp

                                @if($activePeriod)
                                    <span class="kp-filter-chip">
                                        Period: {{ $activePeriod->name }}
                                    </span>
                                @endif
                            @endif

                            @if($selectedDepartmentId)
                                @php
                                    $activeDepartment = $departments->firstWhere('id', $selectedDepartmentId);
                                @endphp

                                @if($activeDepartment)
                                    <span class="kp-filter-chip">
                                        Department: {{ $activeDepartment->name }}
                                    </span>
                                @endif
                            @endif

                            @if($selectedPositionId)
                                @php
                                    $activePosition = $positions->firstWhere('id', $selectedPositionId);
                                @endphp

                                @if($activePosition)
                                    <span class="kp-filter-chip">
                                        Position: {{ $activePosition->title }}
                                    </span>
                                @endif
                            @endif

                            @if($selectedEmployeeId)
                                @php
                                    $activeEmployee = $employees->firstWhere('id', $selectedEmployeeId);
                                @endphp

                                @if($activeEmployee)
                                    <span class="kp-filter-chip">
                                        Employee:
                                        {{ trim($activeEmployee->first_name . ' ' . $activeEmployee->last_name) }}
                                    </span>
                                @endif
                            @endif

                            @if($selectedStatus)
                                <span class="kp-filter-chip">
                                    Status: {{ $statusLabel($selectedStatus) }}
                                </span>
                            @endif

                            @if($selectedStatutoryType)
                                <span class="kp-filter-chip">
                                    Statutory:
                                    {{ ucwords(str_replace('_', ' ', $selectedStatutoryType)) }}
                                </span>
                            @endif
                        </div>
                    @endif

                </form>

            </div>
        </div>

        {{-- ================================================================
             NO REPORT GENERATED
        ================================================================= --}}
        @if(!$report)

            <div class="kp-card">
                <div class="kp-empty">

                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 19V5"/>
                            <path d="M4 19h16"/>
                            <path d="m7 15 3-4 3 2 5-7"/>
                        </svg>
                    </div>

                    <h3>
                        Generate a Payroll History Report
                    </h3>

                    <p>
                        Select a payroll period above, optionally apply
                        employee, department, position, status or statutory
                        filters, then click Generate to view the historical
                        payroll results.
                    </p>

                </div>
            </div>

        @else

            {{-- ============================================================
                 REPORT SUMMARY
            ============================================================= --}}
            <div class="kp-summary-grid">

                <div class="kp-summary-card kp-summary-info">
                    <div class="kp-summary-label">
                        Employees
                    </div>

                    <div class="kp-summary-value">
                        {{ number_format((int) ($reportSummary['employees'] ?? 0)) }}
                    </div>

                    <div class="kp-summary-meta">
                        Employees in report
                    </div>
                </div>

                <div class="kp-summary-card">
                    <div class="kp-summary-label">
                        Gross Pay
                    </div>

                    <div class="kp-summary-value">
                        KES {{ $money($reportSummary['gross_pay'] ?? 0) }}
                    </div>

                    <div class="kp-summary-meta">
                        Historical gross payroll
                    </div>
                </div>

                <div class="kp-summary-card kp-summary-warning">
                    <div class="kp-summary-label">
                        Statutory Deductions
                    </div>

                    <div class="kp-summary-value">
                        KES {{ $money($statutorySummary['total'] ?? 0) }}
                    </div>

                    <div class="kp-summary-meta">
                        PAYE + NSSF + SHIF + Levy + Pension
                    </div>
                </div>

                <div class="kp-summary-card kp-summary-danger">
                    <div class="kp-summary-label">
                        Total Deductions
                    </div>

                    <div class="kp-summary-value">
                        KES {{ $money($reportSummary['total_deductions'] ?? 0) }}
                    </div>

                    <div class="kp-summary-meta">
                        All employee deductions
                    </div>
                </div>

                <div class="kp-summary-card kp-summary-success">
                    <div class="kp-summary-label">
                        Net Pay
                    </div>

                    <div class="kp-summary-value">
                        KES {{ $money($reportSummary['net_pay'] ?? 0) }}
                    </div>

                    <div class="kp-summary-meta">
                        Employee take-home pay
                    </div>
                </div>

                <div class="kp-summary-card">
                    <div class="kp-summary-label">
                        Payroll Cost
                    </div>

                    <div class="kp-summary-value">
                        KES {{ $money($reportSummary['total_payroll_cost'] ?? 0) }}
                    </div>

                    <div class="kp-summary-meta">
                        Employer total payroll cost
                    </div>
                </div>

            </div>

            {{-- ============================================================
                 MAIN REPORT
            ============================================================= --}}
            <div class="kp-report-grid">

                {{-- Employee History --}}
                <div class="kp-card">

                    <div class="kp-card-header">
                        <div class="kp-card-header-left">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="kp-card-title">
                                    Payroll History
                                </h2>

                                <p class="kp-card-subtitle">
                                    Historical employee payroll and statutory
                                    deductions.
                                </p>
                            </div>

                        </div>

                        <span class="kp-badge kp-badge-neutral">
                            {{ number_format($items->count()) }} records
                        </span>
                    </div>

                    @if($items->isEmpty())

                        <div class="kp-empty">
                            <div class="kp-empty-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16v16H4z"/>
                                    <path d="M8 9h8"/>
                                    <path d="M8 13h6"/>
                                </svg>
                            </div>

                            <h3>No payroll records found</h3>

                            <p>
                                No payroll history matches the selected
                                filters.
                            </p>
                        </div>

                    @else

                        <div class="kp-table-wrap">
                            <table class="kp-table">

                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Department</th>
                                        <th>Position</th>
                                        <th>Status</th>
                                        <th class="kp-money">Gross Pay</th>
                                        <th class="kp-money">PAYE</th>
                                        <th class="kp-money">NSSF</th>
                                        <th class="kp-money">SHIF</th>
                                        <th class="kp-money">Housing Levy</th>
                                        <th class="kp-money">Pension</th>
                                        <th class="kp-money">Deductions</th>
                                        <th class="kp-money">Net Pay</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($items as $item)

                                        @php
                                            $name = $employeeName($item);

                                            $departmentName =
                                                $item->department_name
                                                ?? $item->department?->name
                                                ?? '—';

                                            $positionName =
                                                $item->position_title
                                                ?? $item->position?->title
                                                ?? '—';
                                        @endphp

                                        <tr>

                                            <td>
                                                <div class="kp-employee">

                                                    <div class="kp-avatar">
                                                        {{ $employeeInitials($item) }}
                                                    </div>

                                                    <div>
                                                        <div class="kp-employee-name">
                                                            {{ $name }}
                                                        </div>

                                                        <div class="kp-employee-number">
                                                            {{ $item->employee_number ?? 'No employee number' }}
                                                        </div>
                                                    </div>

                                                </div>
                                            </td>

                                            <td>
                                                {{ $departmentName }}
                                            </td>

                                            <td>
                                                {{ $positionName }}
                                            </td>

                                            <td>
                                                <span class="kp-badge {{ $statusClass($item->payrollRun?->status) }}">
                                                    {{ $statusLabel($item->payrollRun?->status ?? 'unknown') }}
                                                </span>
                                            </td>

                                            <td class="kp-money">
                                                KES {{ $money($item->gross_pay) }}
                                            </td>

                                            <td class="kp-money kp-statutory">
                                                KES {{ $money($item->paye) }}
                                            </td>

                                            <td class="kp-money kp-statutory">
                                                KES {{ $money($item->nssf) }}
                                            </td>

                                            <td class="kp-money kp-statutory">
                                                KES {{ $money($item->shif) }}
                                            </td>

                                            <td class="kp-money kp-statutory">
                                                KES {{ $money($item->housing_levy) }}
                                            </td>

                                            <td class="kp-money kp-statutory">
                                                KES {{ $money($item->pension_deductions) }}
                                            </td>

                                            <td class="kp-money">
                                                KES {{ $money($item->total_deductions) }}
                                            </td>

                                            <td class="kp-money kp-net">
                                                KES {{ $money($item->net_pay) }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>
                        </div>

                    @endif

                </div>

                {{-- Statutory Breakdown --}}
                <div class="kp-card">

                    <div class="kp-card-header">
                        <div class="kp-card-header-left">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2v20"/>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="kp-card-title">
                                    Statutory Breakdown
                                </h2>

                                <p class="kp-card-subtitle">
                                    Employee statutory deductions.
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-statutory-list">

                            <div class="kp-statutory-row">
                                <div class="kp-statutory-name">
                                    <span class="kp-statutory-dot"></span>
                                    PAYE
                                </div>

                                <div class="kp-statutory-amount">
                                    KES {{ $money($statutorySummary['paye'] ?? 0) }}
                                </div>
                            </div>

                            <div class="kp-statutory-row">
                                <div class="kp-statutory-name">
                                    <span class="kp-statutory-dot"></span>
                                    NSSF
                                </div>

                                <div class="kp-statutory-amount">
                                    KES {{ $money($statutorySummary['nssf'] ?? 0) }}
                                </div>
                            </div>

                            <div class="kp-statutory-row">
                                <div class="kp-statutory-name">
                                    <span class="kp-statutory-dot"></span>
                                    SHIF
                                </div>

                                <div class="kp-statutory-amount">
                                    KES {{ $money($statutorySummary['shif'] ?? 0) }}
                                </div>
                            </div>

                            <div class="kp-statutory-row">
                                <div class="kp-statutory-name">
                                    <span class="kp-statutory-dot"></span>
                                    Housing Levy
                                </div>

                                <div class="kp-statutory-amount">
                                    KES {{ $money($statutorySummary['housing_levy'] ?? 0) }}
                                </div>
                            </div>

                            <div class="kp-statutory-row">
                                <div class="kp-statutory-name">
                                    <span class="kp-statutory-dot"></span>
                                    Pension
                                </div>

                                <div class="kp-statutory-amount">
                                    KES {{ $money($statutorySummary['pension'] ?? 0) }}
                                </div>
                            </div>

                            <div class="kp-statutory-row kp-statutory-total">
                                <div class="kp-statutory-name">
                                    Total Statutory
                                </div>

                                <div class="kp-statutory-amount">
                                    KES {{ $money($statutorySummary['total'] ?? 0) }}
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            {{-- ============================================================
                 EMPLOYER COST
            ============================================================= --}}
            <div class="kp-group-card">
                <div class="kp-card">

                    <div class="kp-card-header">
                        <div class="kp-card-header-left">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <path d="M7 8h10"/>
                                    <path d="M7 12h10"/>
                                    <path d="M7 16h6"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="kp-card-title">
                                    Employer Statutory Cost
                                </h2>

                                <p class="kp-card-subtitle">
                                    Employer-side statutory contributions
                                    recorded in the historical payroll.
                                </p>
                            </div>

                        </div>

                        <span class="kp-badge kp-badge-success">
                            KES {{ $money($employerSummary['total'] ?? 0) }}
                        </span>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-table-wrap">

                            <table class="kp-mini-table">

                                <thead>
                                    <tr>
                                        <th>Contribution</th>
                                        <th class="kp-money">Amount</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td>Employer NSSF</td>
                                        <td class="kp-money">
                                            KES {{ $money($employerSummary['employer_nssf'] ?? 0) }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Employer Housing Levy</td>
                                        <td class="kp-money">
                                            KES {{ $money($employerSummary['employer_housing_levy'] ?? 0) }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Other Employer Contributions</td>
                                        <td class="kp-money">
                                            KES {{ $money($employerSummary['other_employer_contributions'] ?? 0) }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <strong>Total Employer Contributions</strong>
                                        </td>

                                        <td class="kp-money">
                                            <strong>
                                                KES {{ $money($employerSummary['total'] ?? 0) }}
                                            </strong>
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>
                </div>
            </div>

            {{-- ============================================================
                 DEPARTMENT SUMMARY
            ============================================================= --}}
            @if($departmentSummary->isNotEmpty())

                <div class="kp-group-card">
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-header-left">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 21h18"/>
                                        <path d="M5 21V5l7-3v19"/>
                                        <path d="M19 21V9l-7-3"/>
                                        <path d="M8 7h1"/>
                                        <path d="M8 11h1"/>
                                        <path d="M8 15h1"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="kp-card-title">
                                        Department Summary
                                    </h2>

                                    <p class="kp-card-subtitle">
                                        Payroll and statutory totals grouped
                                        by department.
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-table-wrap">

                                <table class="kp-mini-table">

                                    <thead>
                                        <tr>
                                            <th>Department</th>
                                            <th>Employees</th>
                                            <th class="kp-money">Gross Pay</th>
                                            <th class="kp-money">PAYE</th>
                                            <th class="kp-money">NSSF</th>
                                            <th class="kp-money">SHIF</th>
                                            <th class="kp-money">Housing Levy</th>
                                            <th class="kp-money">Pension</th>
                                            <th class="kp-money">Net Pay</th>
                                            <th class="kp-money">Payroll Cost</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($departmentSummary as $department)

                                            <tr>
                                                <td>
                                                    <strong>
                                                        {{ $department['department_name'] }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ number_format($department['employees']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($department['gross_pay']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($department['paye']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($department['nssf']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($department['shif']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($department['housing_levy']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($department['pension']) }}
                                                </td>

                                                <td class="kp-money kp-net">
                                                    KES {{ $money($department['net_pay']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($department['payroll_cost']) }}
                                                </td>
                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>
                    </div>
                </div>

            @endif

            {{-- ============================================================
                 POSITION SUMMARY
            ============================================================= --}}
            @if($positionSummary->isNotEmpty())

                <div class="kp-group-card">
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-header-left">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 2 3 7l9 5 9-5-9-5Z"/>
                                        <path d="m3 12 9 5 9-5"/>
                                        <path d="m3 17 9 5 9-5"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="kp-card-title">
                                        Position Summary
                                    </h2>

                                    <p class="kp-card-subtitle">
                                        Payroll and statutory totals grouped
                                        by position.
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-table-wrap">

                                <table class="kp-mini-table">

                                    <thead>
                                        <tr>
                                            <th>Position</th>
                                            <th>Employees</th>
                                            <th class="kp-money">Gross Pay</th>
                                            <th class="kp-money">PAYE</th>
                                            <th class="kp-money">NSSF</th>
                                            <th class="kp-money">SHIF</th>
                                            <th class="kp-money">Housing Levy</th>
                                            <th class="kp-money">Pension</th>
                                            <th class="kp-money">Net Pay</th>
                                            <th class="kp-money">Payroll Cost</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($positionSummary as $position)

                                            <tr>
                                                <td>
                                                    <strong>
                                                        {{ $position['position_title'] }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{ number_format($position['employees']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($position['gross_pay']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($position['paye']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($position['nssf']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($position['shif']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($position['housing_levy']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($position['pension']) }}
                                                </td>

                                                <td class="kp-money kp-net">
                                                    KES {{ $money($position['net_pay']) }}
                                                </td>

                                                <td class="kp-money">
                                                    KES {{ $money($position['payroll_cost']) }}
                                                </td>
                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>
                    </div>
                </div>

            @endif

        @endif

    </div>

</x-app-layout>