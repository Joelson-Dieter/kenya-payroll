<x-app-layout title="Payroll Runs">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e4e8;
            --kp-border-dark: #c6d7dc;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-success: #18794e;
            --kp-success-soft: #e8f6ef;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-info: #175cd3;
            --kp-info-soft: #edf4ff;
            --kp-purple: #6941c6;
            --kp-purple-soft: #f3efff;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.08);
            --kp-shadow-soft: 0 3px 12px rgba(13, 65, 84, 0.06);
        }

        .payroll-page {
            width: 100%;
            max-width: none;
            padding: 0 10px 30px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .page-heading {
            min-width: 0;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--kp-muted);
            font-size: 14px;
            margin-bottom: 7px;
        }

        .breadcrumb span:last-child {
            color: var(--kp-primary);
            font-weight: 600;
        }

        .page-title {
            margin: 0;
            font-size: 25px;
            line-height: 1.25;
            font-weight: 750;
            letter-spacing: -0.02em;
            color: var(--kp-primary-dark);
        }

        .page-description {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 15px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 15px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 10px rgba(13, 65, 84, .16);
        }

        .btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border-dark);
        }

        .btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #a9c1c9;
        }

        .btn-danger {
            color: var(--kp-danger);
            background: #fff;
            border-color: #efc2bd;
        }

        .btn-danger:hover {
            background: var(--kp-danger-soft);
        }

        .icon {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
        }

        /* Summary cards */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 14px;
        }

        .summary-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow-soft);
            padding: 16px 17px;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .summary-card::after {
            content: "";
            position: absolute;
            width: 75px;
            height: 75px;
            right: -32px;
            bottom: -35px;
            border-radius: 50%;
            background: var(--kp-primary-soft);
            opacity: .85;
        }

        .summary-card.warning::before {
            background: #d69200;
        }

        .summary-card.warning::after {
            background: var(--kp-warning-soft);
        }

        .summary-card.success::before {
            background: var(--kp-success);
        }

        .summary-card.success::after {
            background: var(--kp-success-soft);
        }

        .summary-card.info::before {
            background: var(--kp-info);
        }

        .summary-card.info::after {
            background: var(--kp-info-soft);
        }

        .summary-label {
            position: relative;
            z-index: 1;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .summary-value {
            position: relative;
            z-index: 1;
            margin-top: 6px;
            color: var(--kp-primary-dark);
            font-size: 25px;
            font-weight: 750;
            line-height: 1.15;
        }

        .summary-meta {
            position: relative;
            z-index: 1;
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        /* Financial summary */

        .financial-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 14px;
        }

        .financial-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            padding: 15px 17px;
            box-shadow: var(--kp-shadow-soft);
        }

        .financial-card::after {
            content: "";
            position: absolute;
            left: 8px;
            right: 8px;
            bottom: -4px;
            height: 4px;
            border-radius: 0 0 8px 8px;
            background: #edf3f5;
            z-index: -1;
        }

        .financial-label {
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: .035em;
        }

        .financial-value {
            margin-top: 5px;
            color: var(--kp-primary-dark);
            font-size: 21px;
            font-weight: 750;
        }

        /* Filters */

        .filter-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow);
            padding: 17px;
            margin-bottom: 15px;
        }

        .filter-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 13px;
            bottom: 13px;
            width: 3px;
            border-radius: 0 4px 4px 0;
            background: linear-gradient(
                to bottom,
                var(--kp-primary),
                #6c9aa9
            );
        }

        .filter-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 750;
            margin-bottom: 12px;
            padding-left: 4px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(170px, 1fr) minmax(170px, 1fr) minmax(145px, .8fr) auto;
            gap: 10px;
            align-items: end;
        }

        .field {
            min-width: 0;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #405962;
            font-size: 13px;
            font-weight: 650;
        }

        .input,
        .select {
            width: 100%;
            height: 42px;
            border: 1px solid var(--kp-border-dark);
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            padding: 0 12px;
            font-size: 15px;
            outline: none;
            transition: .15s ease;
        }

        .input:focus,
        .select:focus {
            border-color: #6f9eac;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        /* Main table */

        .table-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow);
            overflow: hidden;
        }

        .table-card::after {
            content: "";
            position: absolute;
            left: 9px;
            right: 9px;
            bottom: -5px;
            height: 5px;
            border-radius: 0 0 10px 10px;
            background: #edf3f5;
            z-index: -1;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 17px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(180deg, #fff, #fbfdfe);
        }

        .table-heading {
            min-width: 0;
        }

        .table-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 750;
        }

        .table-subtitle {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .payroll-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .payroll-table th {
            padding: 11px 13px;
            background: #f5f9fa;
            color: #536a73;
            border-bottom: 1px solid var(--kp-border);
            font-size: 12px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .035em;
            text-align: left;
            white-space: nowrap;
        }

        .payroll-table td {
            padding: 13px;
            color: var(--kp-text);
            border-bottom: 1px solid #e9eff1;
            font-size: 14px;
            vertical-align: middle;
        }

        .payroll-table tbody tr {
            transition: background .15s ease;
        }

        .payroll-table tbody tr:hover {
            background: #f8fbfc;
        }

        .payroll-table tbody tr:last-child td {
            border-bottom: none;
        }

        .run-number {
            color: var(--kp-primary);
            font-weight: 750;
            text-decoration: none;
        }

        .run-number:hover {
            color: var(--kp-primary-dark);
            text-decoration: underline;
        }

        .period-name {
            color: var(--kp-text);
            font-weight: 650;
        }

        .period-date {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .money {
            color: var(--kp-primary-dark);
            font-weight: 650;
            white-space: nowrap;
        }

        .employee-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--kp-text);
            white-space: nowrap;
        }

        /* Status badges */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 27px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 12px;
            line-height: 1;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-draft {
            color: #536a73;
            background: #eef3f5;
        }

        .status-processing {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
        }

        .status-processed {
            color: var(--kp-info);
            background: var(--kp-info-soft);
        }

        .status-reviewed {
            color: var(--kp-purple);
            background: var(--kp-purple-soft);
        }

        .status-approved,
        .status-posted {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .status-cancelled {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 33px;
            height: 33px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #fff;
            color: var(--kp-primary);
            text-decoration: none;
            transition: .15s ease;
        }

        .action-link:hover {
            background: var(--kp-primary-soft);
            border-color: #b5cbd2;
            transform: translateY(-1px);
        }

        .action-form {
            display: inline-flex;
            margin: 0;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 33px;
            height: 33px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #fff;
            color: var(--kp-primary);
            cursor: pointer;
            transition: .15s ease;
        }

        .action-button:hover {
            background: var(--kp-primary-soft);
            border-color: #b5cbd2;
            transform: translateY(-1px);
        }

        .action-button.danger {
            color: var(--kp-danger);
        }

        .action-button.danger:hover {
            background: var(--kp-danger-soft);
            border-color: #efc2bd;
        }

        /* Empty state */

        .empty-state {
            padding: 52px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            border-radius: 13px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 750;
        }

        .empty-text {
            max-width: 470px;
            margin: 6px auto 17px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        /* Pagination */

        .pagination-wrapper {
            padding: 13px 17px;
            border-top: 1px solid var(--kp-border);
            background: #fbfdfe;
        }

        /* Responsive */

        @media (max-width: 1200px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .financial-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 800px) {
            .payroll-page {
                padding: 0 7px 25px;
            }

            .page-header {
                flex-direction: column;
                gap: 13px;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }

            .financial-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                width: 100%;
            }

            .filter-actions .btn {
                flex: 1;
            }

            .page-title {
                font-size: 22px;
            }
        }
    </style>

    @php
        $statusLabels = [
            'draft' => 'Draft',
            'processing' => 'Processing',
            'processed' => 'Processed',
            'reviewed' => 'Reviewed',
            'approved' => 'Approved',
            'posted' => 'Posted',
            'cancelled' => 'Cancelled',
        ];

        $statusClasses = [
            'draft' => 'status-draft',
            'processing' => 'status-processing',
            'processed' => 'status-processed',
            'reviewed' => 'status-reviewed',
            'approved' => 'status-approved',
            'posted' => 'status-posted',
            'cancelled' => 'status-cancelled',
        ];

        $currentStatus = request('status');
        $currentPeriod = request('payroll_period_id');
    @endphp

    <div class="payroll-page">

        {{-- Page Header --}}
        <div class="page-header">
            <div class="page-heading">
                <div class="breadcrumb">
                    <span>Payroll</span>
                    <span>/</span>
                    <span>Payroll Runs</span>
                </div>

                <h1 class="page-title">Payroll Runs</h1>

                <p class="page-description">
                    Process, review, approve and post employee payroll for each payroll period.
                </p>
            </div>

            <div class="header-actions">
                <a href="{{ route('payroll-periods.index') }}" class="btn btn-secondary">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    Payroll Periods
                </a>

                <a href="{{ route('payroll-runs.create') }}" class="btn btn-primary">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    New Payroll Run
                </a>
            </div>
        </div>

        {{-- Summary --}}
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-label">Total Runs</div>
                <div class="summary-value">{{ number_format($stats['total'] ?? $payrollRuns->total()) }}</div>
                <div class="summary-meta">All payroll runs</div>
            </div>

            <div class="summary-card warning">
                <div class="summary-label">In Progress</div>
                <div class="summary-value">
                    {{ number_format(($stats['draft'] ?? 0) + ($stats['processing'] ?? 0)) }}
                </div>
                <div class="summary-meta">
                    {{ number_format($stats['draft'] ?? 0) }} draft ·
                    {{ number_format($stats['processing'] ?? 0) }} processing
                </div>
            </div>

            <div class="summary-card success">
                <div class="summary-label">Approved</div>
                <div class="summary-value">
                    {{ number_format($stats['approved'] ?? 0) }}
                </div>
                <div class="summary-meta">
                    {{ number_format($stats['posted'] ?? 0) }} already posted
                </div>
            </div>

            <div class="summary-card info">
                <div class="summary-label">Processed</div>
                <div class="summary-value">
                    {{ number_format($stats['processed'] ?? 0) }}
                </div>
                <div class="summary-meta">
                    Ready for payroll review
                </div>
            </div>

        </div>

        {{-- Financial Summary --}}
        <div class="financial-grid">

            <div class="financial-card">
                <div class="financial-label">Total Gross Pay</div>
                <div class="financial-value">
                    KES {{ number_format((float) ($stats['gross_pay'] ?? 0), 2) }}
                </div>
            </div>

            <div class="financial-card">
                <div class="financial-label">Total Net Pay</div>
                <div class="financial-value">
                    KES {{ number_format((float) ($stats['net_pay'] ?? 0), 2) }}
                </div>
            </div>

            <div class="financial-card">
                <div class="financial-label">Total Deductions</div>
                <div class="financial-value">
                    KES {{ number_format((float) ($stats['total_deductions'] ?? 0), 2) }}
                </div>
            </div>

        </div>

        {{-- Filters --}}
        <div class="filter-card">
            <div class="filter-title">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 6h16M7 12h10M10 18h4"/>
                </svg>
                Filter Payroll Runs
            </div>

            <form method="GET" action="{{ route('payroll-runs.index') }}">
                <div class="filter-grid">

                    <div class="field">
                        <label for="search">Search</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="input"
                            value="{{ request('search') }}"
                            placeholder="Run number or period name..."
                        >
                    </div>

                    <div class="field">
                        <label for="payroll_period_id">Payroll Period</label>
                        <select name="payroll_period_id" id="payroll_period_id" class="select">
                            <option value="">All periods</option>

                            @foreach($payrollPeriods as $period)
                                <option
                                    value="{{ $period->id }}"
                                    @selected((string) $currentPeriod === (string) $period->id)
                                >
                                    {{ $period->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="select">
                            <option value="">All statuses</option>

                            @foreach($statuses as $status)
                                <option
                                    value="{{ $status }}"
                                    @selected($currentStatus === $status)
                                >
                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="from">From Date</label>
                        <input
                            type="date"
                            name="from"
                            id="from"
                            class="input"
                            value="{{ request('from') }}"
                        >
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                            </svg>
                            Filter
                        </button>

                        @if(request()->hasAny(['search', 'status', 'payroll_period_id', 'from', 'to']))
                            <a href="{{ route('payroll-runs.index') }}" class="btn btn-secondary">
                                Clear
                            </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>

        {{-- Payroll Runs Table --}}
        <div class="table-card">

            <div class="table-header">
                <div class="table-heading">
                    <h2 class="table-title">Payroll Run Register</h2>
                    <div class="table-subtitle">
                        Showing {{ $payrollRuns->firstItem() ?? 0 }}
                        to {{ $payrollRuns->lastItem() ?? 0 }}
                        of {{ $payrollRuns->total() }} payroll runs
                    </div>
                </div>

                @if($payrollRuns->total() > 0)
                    <div style="font-size:13px;color:var(--kp-muted);">
                        {{ number_format($payrollRuns->total()) }} record(s)
                    </div>
                @endif
            </div>

            @if($payrollRuns->count())

                <div class="table-wrapper">
                    <table class="payroll-table">
                        <thead>
                            <tr>
                                <th>Payroll Run</th>
                                <th>Payroll Period</th>
                                <th>Employees</th>
                                <th>Gross Pay</th>
                                <th>Deductions</th>
                                <th>Net Pay</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($payrollRuns as $payrollRun)

                                @php
                                    $status = $payrollRun->status;
                                    $statusClass = $statusClasses[$status] ?? 'status-draft';
                                    $statusLabel = $statusLabels[$status] ?? ($payrollRun->status_label ?? ucfirst($status));
                                @endphp

                                <tr>

                                    {{-- Run --}}
                                    <td>
                                        <a
                                            href="{{ route('payroll-runs.show', $payrollRun) }}"
                                            class="run-number"
                                        >
                                            {{ $payrollRun->run_number }}
                                        </a>

                                        <div class="period-date">
                                            Created {{ optional($payrollRun->created_at)->format('d M Y, H:i') }}
                                        </div>
                                    </td>

                                    {{-- Period --}}
                                    <td>
                                        @if($payrollRun->payrollPeriod)
                                            <div class="period-name">
                                                {{ $payrollRun->payrollPeriod->name }}
                                            </div>

                                            <div class="period-date">
                                                {{ optional($payrollRun->payrollPeriod->start_date)->format('d M Y') }}
                                                –
                                                {{ optional($payrollRun->payrollPeriod->end_date)->format('d M Y') }}
                                            </div>
                                        @else
                                            <span style="color:var(--kp-muted);">—</span>
                                        @endif
                                    </td>

                                    {{-- Employees --}}
                                    <td>
                                        <span class="employee-count">
                                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                                <circle cx="9" cy="7" r="4"/>
                                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                            </svg>

                                            {{ number_format($payrollRun->employee_count ?? 0) }}
                                        </span>

                                        @if(isset($payrollRun->payable_items_count))
                                            <div class="period-date">
                                                {{ number_format($payrollRun->payable_items_count) }} payable
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Gross --}}
                                    <td>
                                        <span class="money">
                                            KES {{ number_format((float) $payrollRun->gross_pay, 2) }}
                                        </span>
                                    </td>

                                    {{-- Deductions --}}
                                    <td>
                                        <span class="money">
                                            KES {{ number_format((float) $payrollRun->total_deductions, 2) }}
                                        </span>
                                    </td>

                                    {{-- Net --}}
                                    <td>
                                        <span class="money">
                                            KES {{ number_format((float) $payrollRun->net_pay, 2) }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="status-badge {{ $statusClass }}">
                                            <span class="status-dot"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="actions">

                                            <a
                                                href="{{ route('payroll-runs.show', $payrollRun) }}"
                                                class="action-link"
                                                title="View payroll run"
                                            >
                                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                            </a>

                                            @if($payrollRun->isDraft())
                                                <a
                                                    href="{{ route('payroll-runs.edit', $payrollRun) }}"
                                                    class="action-link"
                                                    title="Edit payroll run"
                                                >
                                                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M12 20h9"/>
                                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                    </svg>
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('payroll-runs.process', $payrollRun) }}"
                                                    class="action-form"
                                                    onsubmit="return confirm('Process this payroll run now? This will calculate payroll for eligible employees.');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="action-button"
                                                        title="Process payroll"
                                                    >
                                                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <polygon points="5 3 19 12 5 21 5 3"/>
                                                        </svg>
                                                    </button>
                                                </form>

                                                <form
                                                    method="POST"
                                                    action="{{ route('payroll-runs.destroy', $payrollRun) }}"
                                                    class="action-form"
                                                    onsubmit="return confirm('Delete this draft payroll run? This action cannot be undone.');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="action-button danger"
                                                        title="Delete payroll run"
                                                    >
                                                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M3 6h18"/>
                                                            <path d="M8 6V4h8v2"/>
                                                            <path d="M19 6l-1 15H6L5 6"/>
                                                            <path d="M10 11v6M14 11v6"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @elseif($payrollRun->canRecalculate())
                                                <form
                                                    method="POST"
                                                    action="{{ route('payroll-runs.recalculate', $payrollRun) }}"
                                                    class="action-form"
                                                    onsubmit="return confirm('Recalculate this payroll run? Existing unposted calculated items will be recalculated.');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="action-button"
                                                        title="Recalculate payroll"
                                                    >
                                                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M20 11a8.1 8.1 0 0 0-15.5-2M4 4v5h5"/>
                                                            <path d="M4 13a8.1 8.1 0 0 0 15.5 2M20 20v-5h-5"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($payrollRuns->hasPages())
                    <div class="pagination-wrapper">
                        {{ $payrollRuns->withQueryString()->links() }}
                    </div>
                @endif

            @else

                <div class="empty-state">

                    <div class="empty-icon">
                        <svg class="icon" style="width:26px;height:26px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path d="M8 9h8M8 13h5M8 17h3"/>
                        </svg>
                    </div>

                    <h3 class="empty-title">No payroll runs found</h3>

                    <p class="empty-text">
                        @if(request()->hasAny(['search', 'status', 'payroll_period_id', 'from', 'to']))
                            No payroll runs match your current filters. Try adjusting the filters or clear them to view all runs.
                        @else
                            Create a payroll run for an open payroll period to begin processing employee salaries.
                        @endif
                    </p>

                    @if(request()->hasAny(['search', 'status', 'payroll_period_id', 'from', 'to']))
                        <a href="{{ route('payroll-runs.index') }}" class="btn btn-secondary">
                            Clear Filters
                        </a>
                    @else
                        <a href="{{ route('payroll-runs.create') }}" class="btn btn-primary">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>
                            Create Payroll Run
                        </a>
                    @endif

                </div>

            @endif

        </div>

    </div>
</x-app-layout>