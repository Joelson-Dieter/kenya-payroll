<x-app-layout title="Employee Payslips">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-border-soft: #e8eff2;
            --kp-text: #17313b;
            --kp-muted: #6d7f86;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-success: #18794e;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-shadow: 0 8px 22px rgba(13, 65, 84, .055);
            --kp-shadow-hover: 0 12px 28px rgba(13, 65, 84, .09);
        }

        * {
            box-sizing: border-box;
        }

        .kp-page {
            min-height: calc(100vh - 70px);
            background:
                radial-gradient(circle at top right, rgba(27, 113, 142, .045), transparent 28%),
                linear-gradient(180deg, #f8fbfc 0%, var(--kp-bg) 100%);
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 18px 20px 36px;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================ */

        .kp-header {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
            padding: 20px 22px;
            border: 1px solid var(--kp-border);
            border-left: 4px solid var(--kp-primary);
            border-radius: 12px;
            background: #ffffff;
            color: var(--kp-text);
            box-shadow: var(--kp-shadow);
        }

        .kp-header::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 28%;
            height: 100%;
            background: linear-gradient(
                135deg,
                transparent,
                rgba(13, 65, 84, .025)
            );
            pointer-events: none;
        }

        .kp-header-content,
        .kp-header-actions {
            position: relative;
            z-index: 1;
        }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .kp-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 24px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-subtitle {
            margin: 7px 0 0;
            max-width: 800px;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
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
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all .18s ease;
            white-space: nowrap;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-light {
            background: #f5f8f9;
            border-color: var(--kp-border);
            color: var(--kp-primary);
        }

        .kp-btn-light:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd3da;
            color: var(--kp-primary-dark);
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .12);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: #fff;
        }

        .kp-btn-outline {
            background: #fff;
            border-color: var(--kp-border);
            color: var(--kp-primary);
        }

        .kp-btn-outline:hover {
            border-color: var(--kp-primary);
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        /* ================================================================
           EMPLOYEE CARD
        ================================================================ */

        .kp-employee-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 18px;
            padding: 18px 20px;
            border: 1px solid #d2e2e8;
            border-radius: 12px;
            background: linear-gradient(110deg, #ffffff 65%, #eef6f8 100%);
            box-shadow: var(--kp-shadow);
        }

        .kp-employee-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            flex: 0 0 56px;
            border-radius: 12px;
            background: linear-gradient(145deg, #eaf3f6, #d9eaf0);
            border: 1px solid #c9dfe6;
            color: var(--kp-primary);
            font-size: 20px;
            font-weight: 800;
        }

        .kp-employee-main {
            min-width: 0;
            flex: 1;
        }

        .kp-employee-name {
            margin: 0;
            color: var(--kp-text);
            font-size: 20px;
            font-weight: 800;
        }

        .kp-employee-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin-top: 6px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-employee-meta span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .kp-employee-meta i {
            color: var(--kp-primary);
        }

        /* ================================================================
           STATISTICS CARDS — DISTINCT COLOURS
        ================================================================ */

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .kp-stat {
            position: relative;
            overflow: hidden;
            padding: 18px;
            border: 1px solid var(--kp-border);
            border-top: 4px solid var(--kp-primary);
            border-radius: 12px;
            background: #fff;
            box-shadow: var(--kp-shadow);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .kp-stat:hover {
            transform: translateY(-3px);
            box-shadow: var(--kp-shadow-hover);
        }

        .kp-stat::after {
            content: "";
            position: absolute;
            right: -22px;
            bottom: -30px;
            width: 95px;
            height: 95px;
            border-radius: 50%;
            background: rgba(13, 65, 84, .055);
            pointer-events: none;
        }

        .kp-stat-label {
            position: relative;
            z-index: 1;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .kp-stat-value {
            position: relative;
            z-index: 1;
            margin-top: 8px;
            color: var(--kp-primary);
            font-size: 22px;
            font-weight: 800;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .kp-stat-note {
            position: relative;
            z-index: 1;
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        /* Total Payslips — blue */
        .kp-stat:nth-child(1) {
            background: linear-gradient(145deg, #ffffff 55%, #edf5ff 100%);
            border-color: #d6e5fa;
            border-top-color: #2563eb;
        }

        .kp-stat:nth-child(1) .kp-stat-value {
            color: #2563eb;
        }

        .kp-stat:nth-child(1)::after {
            background: rgba(37, 99, 235, .08);
        }

        /* Issued Payslips — green */
        .kp-stat:nth-child(2) {
            background: linear-gradient(145deg, #ffffff 55%, #eaf8f0 100%);
            border-color: #d1eadb;
            border-top-color: #16804a;
        }

        .kp-stat:nth-child(2) .kp-stat-value {
            color: #16804a;
        }

        .kp-stat:nth-child(2)::after {
            background: rgba(22, 128, 74, .08);
        }

        /* Net Pay — teal */
        .kp-stat:nth-child(3) {
            background: linear-gradient(145deg, #ffffff 55%, #e6f7f7 100%);
            border-color: #cbe9e9;
            border-top-color: #0f8b8d;
        }

        .kp-stat:nth-child(3) .kp-stat-value {
            color: #0f8b8d;
        }

        .kp-stat:nth-child(3)::after {
            background: rgba(15, 139, 141, .08);
        }

        /* Currency — purple */
        .kp-stat:nth-child(4) {
            background: linear-gradient(145deg, #ffffff 55%, #f3edff 100%);
            border-color: #e1d5fa;
            border-top-color: #7c3aed;
        }

        .kp-stat:nth-child(4) .kp-stat-value {
            color: #7c3aed;
        }

        .kp-stat:nth-child(4)::after {
            background: rgba(124, 58, 237, .08);
        }

        /* ================================================================
           GENERAL CARDS
        ================================================================ */

        .kp-card {
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            background: #fff;
            box-shadow: var(--kp-shadow);
            transition: box-shadow .2s ease;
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
            border-bottom: 1px solid var(--kp-border-soft);
            background: linear-gradient(110deg, #f0f6f8 0%, #ffffff 75%);
        }

        .kp-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            color: var(--kp-text);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-title-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid #d5e5ea;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-card-body {
            padding: 18px;
        }

        /* ================================================================
           FILTERS
        ================================================================ */

        .kp-filters {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) 190px 170px auto;
            gap: 12px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: #38515a;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            min-height: 42px;
            padding: 9px 11px;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            font-size: 15px;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-accent);
            box-shadow: 0 0 0 3px rgba(27, 113, 142, .09);
        }

        .kp-filter-actions {
            display: flex;
            gap: 8px;
            min-height: 42px;
        }

        .kp-filter-actions .kp-btn {
            min-height: 42px;
        }

        /* ================================================================
           PAYSLIP TABLE
        ================================================================ */

        .kp-table-wrap {
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 10px 13px;
            border-bottom: 1px solid var(--kp-border);
            background: #f8fafb;
            color: #526870;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.25;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .045em;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 10px 13px;
            border-bottom: 1px solid #edf2f4;
            color: var(--kp-text);
            font-size: 13px;
            line-height: 1.35;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #f8fbfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-number {
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }

        .kp-number:hover {
            text-decoration: underline;
        }

        .kp-period {
            color: var(--kp-text);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-date {
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-money {
            color: #475569;
            font-size: 13px;
            font-weight: 750;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .kp-net {
            color: #16804a;
            font-weight: 800;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-issued {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .kp-status-draft {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
        }

        .kp-status-cancelled {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        .kp-status-default {
            color: #53666e;
            background: #eef2f4;
        }

        /* ================================================================
           LABELED ACTION BUTTONS
        ================================================================ */

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            white-space: nowrap;
        }

        .kp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 32px;
            padding: 6px 9px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #fff;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 700;
            line-height: 1.1;
            text-decoration: none;
            transition: all .16s ease;
        }

        .kp-action:hover {
            border-color: var(--kp-primary);
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            transform: translateY(-1px);
        }

        .kp-action i {
            font-size: 11px;
        }

        /* ================================================================
           EMPTY STATE
        ================================================================ */

        .kp-empty {
            padding: 50px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            margin: 0 auto 13px;
            border-radius: 14px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 24px;
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 540px;
            margin: 7px auto 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .kp-pagination {
            padding: 15px 18px;
            border-top: 1px solid var(--kp-border-soft);
        }

        .kp-helper {
            color: var(--kp-muted);
            font-size: 14px;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1100px) {
            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 760px) {
            .kp-container {
                padding: 12px 12px 28px;
            }

            .kp-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-title {
                font-size: 21px;
            }

            .kp-stat-grid {
                grid-template-columns: 1fr;
            }

            .kp-filters {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
                flex-wrap: wrap;
            }

            .kp-employee-card {
                align-items: flex-start;
            }

            .kp-employee-meta {
                flex-direction: column;
                gap: 5px;
            }

            .kp-actions {
                justify-content: flex-start;
            }
        }

        /* ================================================================
           PRINT
        ================================================================ */

        @media print {
            .kp-page {
                background: #fff;
            }

            .kp-container {
                max-width: none;
                padding: 0;
            }

            .kp-header-actions,
            .kp-card:first-of-type,
            .kp-actions,
            .kp-pagination {
                display: none !important;
            }

            .kp-header {
                color: #000;
                background: #fff;
                border: 1px solid #ccc;
                border-left: 4px solid #000;
                box-shadow: none;
            }

            .kp-subtitle,
            .kp-eyebrow {
                color: #555;
            }

            .kp-card,
            .kp-stat,
            .kp-employee-card {
                box-shadow: none;
            }
        }
    </style>

    @php
        $employeeFirstName = data_get($employee, 'first_name', '');
        $employeeLastName = data_get($employee, 'last_name', '');
        $employeeName = trim($employeeFirstName . ' ' . $employeeLastName);

        if ($employeeName === '') {
            $employeeName = data_get($employee, 'name')
                ?: data_get($employee, 'full_name')
                ?: data_get($employee, 'employee_name')
                ?: 'Employee';
        }

        $employeeNumber = data_get($employee, 'employee_number')
            ?: data_get($employee, 'number')
            ?: '—';

        $department = data_get($employee, 'department.name')
            ?: data_get($employee, 'department')
            ?: '—';

        $jobTitle = data_get($employee, 'job_title')
            ?: data_get($employee, 'position')
            ?: data_get($employee, 'designation')
            ?: '—';

        $initials = collect(preg_split('/\s+/', trim($employeeName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        $statusFilter = request('status');
        $fromDate = request('from_date');
        $toDate = request('to_date');

        $totalPayslips = method_exists($payslips, 'total')
            ? $payslips->total()
            : $payslips->count();

        $issuedCount = $payslips->getCollection()
            ->filter(fn ($payslip) => $payslip->status === \App\Models\Payslip::STATUS_ISSUED)
            ->count();

        $netPayTotal = $payslips->getCollection()
            ->sum(fn ($payslip) => (float) ($payslip->net_pay ?? 0));

        $currency = $payslips->getCollection()->first()?->currency ?? 'KES';

        $formatMoney = function ($amount, $currencyCode = 'KES') {
            $amount = (float) ($amount ?? 0);
            $prefix = strtoupper($currencyCode) === 'KES'
                ? 'KSh'
                : strtoupper($currencyCode);

            return $prefix . ' ' . number_format($amount, 2);
        };

        $statusClass = function ($status) {
            return match ($status) {
                'issued' => 'kp-status-issued',
                'draft' => 'kp-status-draft',
                'cancelled' => 'kp-status-cancelled',
                default => 'kp-status-default',
            };
        };
    @endphp

    <div class="kp-page">
        <div class="kp-container">

            {{-- PAGE HEADER --}}
            <div class="kp-header">
                <div class="kp-header-content">
                    <div class="kp-eyebrow">PAYROLL • EMPLOYEE HISTORY</div>

                    <h1 class="kp-title">Employee Payslips</h1>

                    <p class="kp-subtitle">
                        View the complete historical payslip register for this employee.
                        Payslips are generated from posted payroll records and remain historical documents.
                    </p>
                </div>

                <div class="kp-header-actions">
                    <a href="{{ route('payslips.index') }}" class="kp-btn kp-btn-light">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>All Payslips</span>
                    </a>
                </div>
            </div>

            {{-- EMPLOYEE INFORMATION --}}
            <div class="kp-employee-card">
                <div class="kp-avatar">
                    {{ $initials ?: 'E' }}
                </div>

                <div class="kp-employee-main">
                    <h2 class="kp-employee-name">
                        {{ $employeeName }}
                    </h2>

                    <div class="kp-employee-meta">
                        <span>
                            <i class="fa-solid fa-id-badge"></i>
                            Employee No:
                            <strong>{{ $employeeNumber }}</strong>
                        </span>

                        <span>
                            <i class="fa-solid fa-building"></i>
                            {{ $department }}
                        </span>

                        <span>
                            <i class="fa-solid fa-briefcase"></i>
                            {{ $jobTitle }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- STATISTICS --}}
            <div class="kp-stat-grid">
                <div class="kp-stat">
                    <div class="kp-stat-label">Total Payslips</div>
                    <div class="kp-stat-value">
                        {{ number_format($totalPayslips) }}
                    </div>
                    <div class="kp-stat-note">
                        Historical records matching the current filters
                    </div>
                </div>

                <div class="kp-stat">
                    <div class="kp-stat-label">Issued on Page</div>
                    <div class="kp-stat-value">
                        {{ number_format($issuedCount) }}
                    </div>
                    <div class="kp-stat-note">
                        Officially issued payslips in this result page
                    </div>
                </div>

                <div class="kp-stat">
                    <div class="kp-stat-label">Net Pay on Page</div>
                    <div class="kp-stat-value">
                        {{ $formatMoney($netPayTotal, $currency) }}
                    </div>
                    <div class="kp-stat-note">
                        Combined net pay for displayed records
                    </div>
                </div>

                <div class="kp-stat">
                    <div class="kp-stat-label">Currency</div>
                    <div class="kp-stat-value">
                        {{ strtoupper($currency) }}
                    </div>
                    <div class="kp-stat-note">
                        As recorded on the payslip snapshots
                    </div>
                </div>
            </div>

            {{-- FILTER CARD --}}
            <div class="kp-card">
                <div class="kp-card-header">
                    <h2 class="kp-card-title">
                        <span class="kp-card-title-icon">
                            <i class="fa-solid fa-filter"></i>
                        </span>
                        Filter Payslip History
                    </h2>

                    <span class="kp-helper">
                        Narrow the employee's historical records
                    </span>
                </div>

                <div class="kp-card-body">
                    <form method="GET" action="{{ route('payslips.employee', $employee) }}">
                        <div class="kp-filters">
                            <div class="kp-field">
                                <label for="status" class="kp-label">Status</label>

                                <select id="status" name="status" class="kp-select">
                                    <option value="">All statuses</option>

                                    @foreach (\App\Models\Payslip::statusOptions() as $value => $label)
                                        <option
                                            value="{{ $value }}"
                                            @selected($statusFilter === $value)
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="kp-field">
                                <label for="from_date" class="kp-label">From Pay Date</label>
                                <input
                                    type="date"
                                    id="from_date"
                                    name="from_date"
                                    class="kp-input"
                                    value="{{ $fromDate }}"
                                >
                            </div>

                            <div class="kp-field">
                                <label for="to_date" class="kp-label">To Pay Date</label>
                                <input
                                    type="date"
                                    id="to_date"
                                    name="to_date"
                                    class="kp-input"
                                    value="{{ $toDate }}"
                                >
                            </div>

                            <div class="kp-filter-actions">
                                <button type="submit" class="kp-btn kp-btn-primary">
                                    <i class="fa-solid fa-filter"></i>
                                    <span>Apply Filters</span>
                                </button>

                                <a
                                    href="{{ route('payslips.employee', $employee) }}"
                                    class="kp-btn kp-btn-outline"
                                >
                                    <i class="fa-solid fa-rotate-left"></i>
                                    <span>Reset</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- PAYSLIP HISTORY --}}
            <div class="kp-card">
                <div class="kp-card-header">
                    <h2 class="kp-card-title">
                        <span class="kp-card-title-icon">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </span>
                        Payslip History
                    </h2>

                    <span class="kp-helper">
                        {{ number_format($totalPayslips) }}
                        record{{ $totalPayslips == 1 ? '' : 's' }}
                    </span>
                </div>

                @if ($payslips->count())
                    <div class="kp-table-wrap">
                        <table class="kp-table">
                            <thead>
                                <tr>
                                    <th>Payslip No.</th>
                                    <th>Payroll Period</th>
                                    <th>Pay Date</th>
                                    <th>Gross Pay</th>
                                    <th>Deductions</th>
                                    <th>Net Pay</th>
                                    <th>Status</th>
                                    <th style="text-align:right;">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($payslips as $payslip)
                                    @php
                                        $periodName = data_get($payslip, 'payroll_period_name')
                                            ?: data_get($payslip, 'payrollPeriod.name')
                                            ?: data_get($payslip, 'payrollRun.payrollPeriod.name')
                                            ?: 'Payroll Period';

                                        $payDate = data_get($payslip, 'pay_date');

                                        $formattedPayDate = $payDate
                                            ? \Illuminate\Support\Carbon::parse($payDate)->format('d M Y')
                                            : '—';

                                        $grossPay = (float) ($payslip->gross_pay ?? 0);
                                        $totalDeductions = (float) ($payslip->total_deductions ?? 0);
                                        $netPay = (float) ($payslip->net_pay ?? 0);

                                        $payslipCurrency = $payslip->currency ?: 'KES';

                                        $statusLabel = method_exists($payslip, 'formattedStatus')
                                            ? $payslip->formattedStatus()
                                            : ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $payslip->status ?? 'unknown'
                                                )
                                            );
                                    @endphp

                                    <tr>
                                        <td>
                                            <a
                                                href="{{ route('payslips.show', $payslip) }}"
                                                class="kp-number"
                                            >
                                                {{ $payslip->payslip_number }}
                                            </a>
                                        </td>

                                        <td>
                                            <div class="kp-period">
                                                {{ $periodName }}
                                            </div>

                                            @if ($payslip->pay_period_start && $payslip->pay_period_end)
                                                <div class="kp-date">
                                                    {{ \Illuminate\Support\Carbon::parse($payslip->pay_period_start)->format('d M Y') }}
                                                    –
                                                    {{ \Illuminate\Support\Carbon::parse($payslip->pay_period_end)->format('d M Y') }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="kp-date">
                                                {{ $formattedPayDate }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="kp-money">
                                                {{ $formatMoney($grossPay, $payslipCurrency) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="kp-money">
                                                {{ $formatMoney($totalDeductions, $payslipCurrency) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="kp-money kp-net">
                                                {{ $formatMoney($netPay, $payslipCurrency) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="kp-status {{ $statusClass($payslip->status) }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="kp-actions">
                                                <a
                                                    href="{{ route('payslips.show', $payslip) }}"
                                                    class="kp-action"
                                                    title="View payslip"
                                                    aria-label="View payslip"
                                                >
                                                    <i class="fa-solid fa-eye"></i>
                                                    <span>View</span>
                                                </a>

                                                <a
                                                    href="{{ route('payslips.print', $payslip) }}"
                                                    class="kp-action"
                                                    target="_blank"
                                                    rel="noopener"
                                                    title="Print payslip"
                                                    aria-label="Print payslip"
                                                >
                                                    <i class="fa-solid fa-print"></i>
                                                    <span>Print</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($payslips->hasPages())
                        <div class="kp-pagination">
                            {{ $payslips->withQueryString()->links() }}
                        </div>
                    @endif
                @else
                    {{-- EMPTY STATE --}}
                    <div class="kp-empty">
                        <div class="kp-empty-icon">
                            <i class="fa-solid fa-file-circle-xmark"></i>
                        </div>

                        <h3 class="kp-empty-title">No Payslips Found</h3>

                        <p class="kp-empty-text">
                            There are no payslip records for this employee matching the selected
                            filters. Payslips become available after payroll has been posted and
                            the corresponding payslips have been generated.
                        </p>

                        <div style="margin-top:16px;">
                            <a
                                href="{{ route('payslips.employee', $employee) }}"
                                class="kp-btn kp-btn-outline"
                            >
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Clear Filters</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>