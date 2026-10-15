<x-app-layout title="Payroll History - {{ $payrollRun->run_number }}">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-border: #e1e9ed;
            --kp-bg: #f7f9fb;
            --kp-success: #16805d;
            --kp-warning: #b7791f;
            --kp-danger: #c2413a;
            --kp-info: #2873c8;
            --kp-purple: #7652bd;
            --kp-teal: #168a91;
            --kp-shadow: 0 5px 18px rgba(25, 55, 70, .055);
        }

        .kp-history-show-page,
        .kp-history-show-page * {
            box-sizing: border-box;
        }

        .kp-history-show-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 16px 18px 32px;
            color: var(--kp-text);
            font-size: 16px;
        }

        /* Header: clean white background, no heavy color block */
        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 16px;
            padding: 17px 20px;
            border: 1px solid var(--kp-border);
            border-radius: 16px;
            background: #fff;
            box-shadow: var(--kp-shadow);
        }

        .kp-header-content { min-width: 0; }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 9px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-breadcrumb a {
            color: var(--kp-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .kp-breadcrumb a:hover { text-decoration: underline; }
        .kp-breadcrumb i { color: #a7b4ba; font-size: 10px; }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: var(--kp-teal);
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 26px;
            font-weight: 850;
            line-height: 1.2;
            letter-spacing: -.025em;
            overflow-wrap: anywhere;
        }

        .kp-page-description {
            max-width: 850px;
            margin: 7px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.55;
        }

        .kp-page-description strong { color: var(--kp-text); }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 41px;
            padding: 9px 14px;
            border: 1px solid #d6e1e6;
            border-radius: 11px;
            background: #fff;
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            transition: background .18s ease, border-color .18s ease, transform .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
            background: #f0f7f9;
            border-color: #a9c2cb;
        }

        /* Status pills */
        .kp-status,
        .kp-item-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 850;
            white-space: nowrap;
        }

        .kp-status-processed,
        .kp-item-status-calculated { color: #245fb4; background: #edf4ff; }

        .kp-status-reviewed,
        .kp-item-status-reviewed { color: #6941a5; background: #f4efff; }

        .kp-status-approved,
        .kp-item-status-approved { color: #18794e; background: #eaf7f0; }

        .kp-status-posted,
        .kp-item-status-posted { color: #08766a; background: #e6f7f3; }

        .kp-status-cancelled,
        .kp-item-status-excluded { color: #b42318; background: #fff0ee; }

        /* Informational notice */
        .kp-info-strip {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 17px;
            padding: 13px 15px;
            border: 1px solid #d9e8ed;
            border-radius: 13px;
            background: #f5fafb;
            color: #496772;
            font-size: 14px;
            line-height: 1.55;
        }

        .kp-info-strip > i {
            margin-top: 3px;
            color: var(--kp-teal);
        }

        .kp-info-strip strong { color: var(--kp-primary-dark); }

        /* Summary cards */
        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 18px;
        }

        .kp-summary-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 16px;
            border: 1px solid var(--card-border, var(--kp-border));
            border-radius: 16px;
            background: var(--card-bg, #fff);
            box-shadow: var(--kp-shadow);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .kp-summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 24px rgba(25, 55, 70, .09);
        }

        .kp-summary-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--card-color, var(--kp-primary));
        }

        .kp-summary-card.employees {
            --card-color: #2873c8;
            --card-bg: #f4f8ff;
            --card-border: #dce8fa;
        }

        .kp-summary-card.gross {
            --card-color: #0d7188;
            --card-bg: #f0fafc;
            --card-border: #d5edf1;
        }

        .kp-summary-card.warning {
            --card-color: #c08424;
            --card-bg: #fffaf0;
            --card-border: #f2e6c9;
        }

        .kp-summary-card.success {
            --card-color: #16805d;
            --card-bg: #f0fbf5;
            --card-border: #d5efdf;
        }

        .kp-summary-card.info {
            --card-color: #7652bd;
            --card-bg: #f8f5ff;
            --card-border: #e7def9;
        }

        .kp-summary-card.cost {
            --card-color: #c05a36;
            --card-bg: #fff6f1;
            --card-border: #f3dfd4;
        }

        .kp-summary-label {
            color: #61757e;
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .055em;
            text-transform: uppercase;
        }

        .kp-summary-value {
            margin-top: 9px;
            color: var(--card-color, var(--kp-primary));
            font-size: 20px;
            font-weight: 850;
            line-height: 1.25;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .kp-summary-note {
            margin-top: 5px;
            color: #7b8b92;
            font-size: 12px;
            line-height: 1.4;
        }

        /* Main two-column layout */
        .kp-two-column {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(300px, .8fr);
            gap: 17px;
            align-items: start;
        }

        .kp-card {
            min-width: 0;
            overflow: hidden;
            margin-bottom: 17px;
            border: 1px solid var(--kp-border);
            border-radius: 16px;
            background: #fff;
            box-shadow: var(--kp-shadow);
        }

        .kp-card:last-child { margin-bottom: 0; }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid #edf1f3;
            background: #fff;
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .kp-section-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border: 1px solid #dceaf0;
            border-radius: 12px;
            background: #f0f7fa;
            color: var(--kp-primary);
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 850;
        }

        .kp-card-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-card-body { padding: 15px 16px; }

        /* Run details */
        .kp-run-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-detail {
            min-width: 0;
            padding: 12px;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-detail:nth-child(odd) { border-right: 1px solid #edf1f3; }
        .kp-detail:nth-last-child(-n+2) { border-bottom: 0; }

        .kp-detail-label {
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .kp-detail-value {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .kp-detail-value.muted { color: var(--kp-muted); }

        /* Employee table */
        .kp-table-wrap { width: 100%; overflow-x: auto; }

        .kp-table {
            width: 100%;
            min-width: 1450px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .kp-table th {
            padding: 11px;
            border-bottom: 1px solid #e4ebef;
            background: #f6f9fa;
            color: #5e737d;
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .035em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 12px 11px;
            border-bottom: 1px solid #edf1f3;
            color: var(--kp-text);
            font-size: 13px;
            vertical-align: middle;
        }

        .kp-table tbody tr { transition: background .15s ease; }
        .kp-table tbody tr:hover { background: #f8fbfc; }
        .kp-table tbody tr:last-child td { border-bottom: 0; }

        .kp-employee-name {
            margin-bottom: 3px;
            color: var(--kp-primary-dark);
            font-size: 13px;
            font-weight: 850;
        }

        .kp-employee-number { color: var(--kp-muted); font-size: 11px; }
        .kp-money { white-space: nowrap; font-variant-numeric: tabular-nums; }
        .kp-gross { color: #0d7188; font-weight: 800; }
        .kp-deduction { color: #bd5149; font-weight: 750; }
        .kp-net { color: #16805d; font-weight: 850; }
        .kp-employer { color: #7652bd; font-weight: 800; }
        .kp-item-count { color: var(--kp-muted); font-size: 12px; white-space: nowrap; }

        .kp-pagination {
            padding: 13px 16px;
            border-top: 1px solid #edf1f3;
        }

        /* Financial and statistics lists */
        .kp-financial-list { display: flex; flex-direction: column; }

        .kp-financial-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-financial-row:last-child { border-bottom: 0; }

        .kp-financial-label {
            color: #687d86;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-financial-value {
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 850;
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .kp-financial-value.gross { color: #0d7188; }
        .kp-financial-value.deductions { color: #b7791f; }
        .kp-financial-value.net { color: #16805d; }
        .kp-financial-value.employer { color: #7652bd; }

        .kp-financial-row.total {
            margin-top: 5px;
            padding: 14px 12px;
            border: 1px solid #f0dfd3;
            border-radius: 12px;
            background: #fff7f1;
        }

        .kp-financial-row.total .kp-financial-label {
            color: #884a30;
            font-weight: 850;
        }

        .kp-financial-row.total .kp-financial-value {
            color: #bd5b32;
            font-size: 15px;
        }

        /* Audit trail */
        .kp-audit-list { display: flex; flex-direction: column; }

        .kp-audit-item {
            position: relative;
            display: grid;
            grid-template-columns: 36px minmax(0, 1fr);
            gap: 11px;
            padding: 12px 0;
        }

        .kp-audit-item:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 46px;
            bottom: -2px;
            left: 17px;
            width: 1px;
            background: #dce6ea;
        }

        .kp-audit-icon {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border: 1px solid #dce8ed;
            border-radius: 12px;
            background: #f5f9fb;
            color: var(--kp-primary);
            font-size: 13px;
        }

        .kp-audit-title {
            color: var(--kp-primary-dark);
            font-size: 13px;
            font-weight: 850;
        }

        .kp-audit-meta {
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.55;
        }

        /* Notices and empty states */
        .kp-protection {
            padding: 14px;
            border: 1px solid #d7e8ec;
            border-radius: 13px;
            background: #f4fafb;
        }

        .kp-protection-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            color: var(--kp-primary-dark);
            font-size: 13px;
            font-weight: 850;
        }

        .kp-protection-title i { color: var(--kp-teal); }

        .kp-protection p {
            margin: 0;
            color: #526d76;
            font-size: 12px;
            line-height: 1.65;
        }

        .kp-notes,
        .kp-error {
            padding: 14px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.65;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .kp-notes {
            border: 1px solid #e1e9ed;
            background: #f8fafb;
            color: var(--kp-text);
        }

        .kp-error {
            border: 1px solid #f0cbc7;
            background: #fff3f1;
            color: #8d3028;
        }

        .kp-empty { padding: 42px 20px; text-align: center; }

        .kp-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            margin-bottom: 12px;
            border: 1px solid #dceaf0;
            border-radius: 16px;
            background: #f0f7fa;
            color: var(--kp-primary);
            font-size: 21px;
        }

        .kp-empty h3 {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 850;
        }

        .kp-empty p {
            max-width: 520px;
            margin: 7px auto 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 1450px) {
            .kp-summary-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .kp-two-column { grid-template-columns: minmax(0, 1fr); }
        }

        @media (max-width: 850px) {
            .kp-history-show-page { padding: 12px 10px 25px; }
            .kp-page-header { align-items: flex-start; flex-direction: column; padding: 15px; }
            .kp-header-actions { width: 100%; justify-content: flex-start; flex-wrap: wrap; }
        }

        @media (max-width: 560px) {
            .kp-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .kp-summary-card { padding: 14px 12px; }
            .kp-summary-value { font-size: 17px; }
            .kp-page-title { font-size: 22px; }
            .kp-run-details { grid-template-columns: 1fr; }
            .kp-detail:nth-child(odd) { border-right: 0; }
            .kp-detail:nth-last-child(2) { border-bottom: 1px solid #edf1f3; }
            .kp-header-actions { align-items: stretch; flex-direction: column; }
            .kp-header-actions .kp-btn,
            .kp-header-actions .kp-status { width: 100%; }
            .kp-card-header { align-items: flex-start; }
        }

        @media (max-width: 370px) {
            .kp-summary-grid { grid-template-columns: 1fr; }
        }
    </style>

    @php
        $status = strtolower((string) $payrollRun->status);

        $statusClass = match ($status) {
            'processed' => 'kp-status-processed',
            'reviewed' => 'kp-status-reviewed',
            'approved' => 'kp-status-approved',
            'posted' => 'kp-status-posted',
            'cancelled' => 'kp-status-cancelled',
            default => 'kp-status-processed',
        };

        $statusIcon = match ($status) {
            'processed' => 'fa-calculator',
            'reviewed' => 'fa-magnifying-glass',
            'approved' => 'fa-circle-check',
            'posted' => 'fa-lock',
            'cancelled' => 'fa-ban',
            default => 'fa-clock',
        };
    @endphp

    <div class="kp-history-show-page">

        <header class="kp-page-header">
            <div class="kp-header-content">
                <div class="kp-breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <span>Payroll</span>
                    <i class="fa-solid fa-chevron-right"></i>
                    <a href="{{ route('payroll-history.index') }}">Payroll History</a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <span>{{ $payrollRun->run_number }}</span>
                </div>

                <div class="kp-eyebrow">Historical Payroll Record</div>

                <h1 class="kp-page-title">{{ $payrollRun->run_number }}</h1>

                <p class="kp-page-description">
                    Historical payroll calculation for
                    <strong>{{ $payrollRun->payrollPeriod?->name ?? 'Payroll Period' }}</strong>.
                    This record is preserved as a read-only payroll snapshot.
                </p>
            </div>

            <div class="kp-header-actions">
                <span class="kp-status {{ $statusClass }}">
                    <i class="fa-solid {{ $statusIcon }}"></i>
                    {{ ucwords(str_replace('_', ' ', $status)) }}
                </span>

                <a href="{{ route('payroll-history.index') }}" class="kp-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                    Payroll History
                </a>
            </div>
        </header>

        <div class="kp-info-strip">
            <i class="fa-solid fa-lock"></i>
            <div>
                <strong>Read-only historical record.</strong>
                The values displayed below are the payroll snapshots retained from this payroll run.
                Historical payroll should not be modified from this section. Any new calculation
                must be performed through Payroll Runs.
            </div>
        </div>

        <section class="kp-summary-grid">
            <div class="kp-summary-card employees">
                <div class="kp-summary-label">Employees</div>
                <div class="kp-summary-value">
                    {{ number_format((int) ($payrollRun->employee_count ?? 0)) }}
                </div>
                <div class="kp-summary-note">Employees in run</div>
            </div>

            <div class="kp-summary-card gross">
                <div class="kp-summary-label">Gross Pay</div>
                <div class="kp-summary-value">
                    KSh {{ number_format((float) ($payrollRun->gross_pay ?? 0), 2) }}
                </div>
                <div class="kp-summary-note">Total earnings</div>
            </div>

            <div class="kp-summary-card warning">
                <div class="kp-summary-label">Deductions</div>
                <div class="kp-summary-value">
                    KSh {{ number_format((float) ($payrollRun->total_deductions ?? 0), 2) }}
                </div>
                <div class="kp-summary-note">Employee deductions</div>
            </div>

            <div class="kp-summary-card success">
                <div class="kp-summary-label">Net Pay</div>
                <div class="kp-summary-value">
                    KSh {{ number_format((float) ($payrollRun->net_pay ?? 0), 2) }}
                </div>
                <div class="kp-summary-note">Employee take-home</div>
            </div>

            <div class="kp-summary-card info">
                <div class="kp-summary-label">Employer Cost</div>
                <div class="kp-summary-value">
                    KSh {{ number_format((float) ($payrollRun->employer_contributions ?? 0), 2) }}
                </div>
                <div class="kp-summary-note">Employer contributions</div>
            </div>

            <div class="kp-summary-card cost">
                <div class="kp-summary-label">Payroll Cost</div>
                <div class="kp-summary-value">
                    KSh {{ number_format((float) ($payrollRun->total_payroll_cost ?? 0), 2) }}
                </div>
                <div class="kp-summary-note">Gross + employer cost</div>
            </div>
        </section>

        <div class="kp-two-column">
            <main>
                {{-- Payroll Run Details --}}
                <section class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-section-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Payroll Run Details</h2>
                                <p class="kp-card-subtitle">Historical information about this payroll calculation.</p>
                            </div>
                        </div>

                        <span class="kp-status {{ $statusClass }}">
                            <i class="fa-solid {{ $statusIcon }}"></i>
                            {{ ucwords(str_replace('_', ' ', $status)) }}
                        </span>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-run-details">
                            <div class="kp-detail">
                                <div class="kp-detail-label">Run Number</div>
                                <div class="kp-detail-value">{{ $payrollRun->run_number }}</div>
                            </div>

                            <div class="kp-detail">
                                <div class="kp-detail-label">Payroll Period</div>
                                <div class="kp-detail-value">{{ $payrollRun->payrollPeriod?->name ?? '—' }}</div>
                            </div>

                            <div class="kp-detail">
                                <div class="kp-detail-label">Period Code</div>
                                <div class="kp-detail-value">{{ $payrollRun->payrollPeriod?->code ?? '—' }}</div>
                            </div>

                            <div class="kp-detail">
                                <div class="kp-detail-label">Period Dates</div>
                                <div class="kp-detail-value">
                                    @if ($payrollRun->payrollPeriod)
                                        {{ $payrollRun->payrollPeriod->start_date?->format('d M Y') ?? '—' }}
                                        —
                                        {{ $payrollRun->payrollPeriod->end_date?->format('d M Y') ?? '—' }}
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>

                            <div class="kp-detail">
                                <div class="kp-detail-label">Pay Date</div>
                                <div class="kp-detail-value">
                                    {{ $payrollRun->payrollPeriod?->pay_date?->format('d M Y') ?? '—' }}
                                </div>
                            </div>

                            <div class="kp-detail">
                                <div class="kp-detail-label">Created</div>
                                <div class="kp-detail-value">{{ $payrollRun->created_at?->format('d M Y H:i') ?? '—' }}</div>
                            </div>

                            <div class="kp-detail">
                                <div class="kp-detail-label">Created By</div>
                                <div class="kp-detail-value">{{ $payrollRun->createdBy?->name ?? 'System' }}</div>
                            </div>

                            <div class="kp-detail">
                                <div class="kp-detail-label">Processed</div>
                                <div class="kp-detail-value">{{ $payrollRun->processed_at?->format('d M Y H:i') ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Employee Payroll Snapshots --}}
                <section class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-section-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Employee Payroll Snapshots</h2>
                                <p class="kp-card-subtitle">Individual employee values preserved from this payroll run.</p>
                            </div>
                        </div>

                        <span class="kp-item-count">
                            {{ number_format($payrollRunItems->total()) }} records
                        </span>
                    </div>

                    @if ($payrollRunItems->count())
                        <div class="kp-table-wrap">
                            <table class="kp-table">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payrollRunItems as $item)
                                        @php
                                            $itemStatus = strtolower((string) $item->status);

                                            $itemStatusClass = match ($itemStatus) {
                                                'calculated' => 'kp-item-status-calculated',
                                                'reviewed' => 'kp-item-status-reviewed',
                                                'approved' => 'kp-item-status-approved',
                                                'posted' => 'kp-item-status-posted',
                                                'excluded' => 'kp-item-status-excluded',
                                                default => 'kp-item-status-calculated',
                                            };

                                            $otherDeductions =
                                                (float) ($item->loan_deductions ?? 0) +
                                                (float) ($item->advance_deductions ?? 0) +
                                                (float) ($item->pension_deductions ?? 0) +
                                                (float) ($item->other_deductions ?? 0);
                                        @endphp

                                        <tr>
                                            <td>
                                                <div class="kp-employee-name">{{ $item->employee_name }}</div>
                                                <div class="kp-employee-number">
                                                    {{ $item->employee_number ?: 'No employee number' }}
                                                </div>
                                            </td>

                                            <td><span class="kp-money">KSh {{ number_format((float) ($item->basic_salary ?? 0), 2) }}</span></td>
                                            <td><span class="kp-money kp-gross">KSh {{ number_format((float) ($item->gross_pay ?? 0), 2) }}</span></td>
                                            <td><span class="kp-money kp-deduction">KSh {{ number_format((float) ($item->paye ?? 0), 2) }}</span></td>
                                            <td><span class="kp-money kp-deduction">KSh {{ number_format((float) ($item->nssf ?? 0), 2) }}</span></td>
                                            <td><span class="kp-money kp-deduction">KSh {{ number_format((float) ($item->shif ?? 0), 2) }}</span></td>
                                            <td><span class="kp-money kp-deduction">KSh {{ number_format((float) ($item->housing_levy ?? 0), 2) }}</span></td>
                                            <td><span class="kp-money kp-deduction">KSh {{ number_format($otherDeductions, 2) }}</span></td>
                                            <td><span class="kp-money kp-net">KSh {{ number_format((float) ($item->net_pay ?? 0), 2) }}</span></td>
                                            <td><span class="kp-money kp-employer">KSh {{ number_format((float) ($item->total_employer_contributions ?? 0), 2) }}</span></td>
                                            <td>
                                                <span class="kp-item-status {{ $itemStatusClass }}">
                                                    {{ ucwords(str_replace('_', ' ', $itemStatus)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="kp-pagination">
                            {{ $payrollRunItems->links() }}
                        </div>
                    @else
                        <div class="kp-empty">
                            <div class="kp-empty-icon">
                                <i class="fa-solid fa-users-slash"></i>
                            </div>
                            <h3>No Employee Snapshots</h3>
                            <p>No employee payroll items were recorded for this historical payroll run.</p>
                        </div>
                    @endif
                </section>

                {{-- Notes --}}
                @if ($payrollRun->notes)
                    <section class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-heading">
                                <div class="kp-section-icon"><i class="fa-solid fa-note-sticky"></i></div>
                                <div>
                                    <h2 class="kp-card-title">Run Notes</h2>
                                    <p class="kp-card-subtitle">Notes retained with the historical payroll run.</p>
                                </div>
                            </div>
                        </div>
                        <div class="kp-card-body">
                            <div class="kp-notes">{{ $payrollRun->notes }}</div>
                        </div>
                    </section>
                @endif

                {{-- Processing Error --}}
                @if ($payrollRun->error_message)
                    <section class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-heading">
                                <div class="kp-section-icon" style="color:#b42318;background:#fff0ee;border-color:#f2d0cc;">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                                <div>
                                    <h2 class="kp-card-title">Processing Error</h2>
                                    <p class="kp-card-subtitle">Error information retained with this historical record.</p>
                                </div>
                            </div>
                        </div>
                        <div class="kp-card-body">
                            <div class="kp-error">{{ $payrollRun->error_message }}</div>
                        </div>
                    </section>
                @endif
            </main>

            <aside>
                {{-- Financial Breakdown --}}
                <section class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-section-icon"><i class="fa-solid fa-chart-column"></i></div>
                            <div>
                                <h2 class="kp-card-title">Financial Breakdown</h2>
                                <p class="kp-card-subtitle">Historical run totals.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-financial-list">
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Gross Pay</span>
                                <span class="kp-financial-value gross">KSh {{ number_format((float) ($payrollRun->gross_pay ?? 0), 2) }}</span>
                            </div>
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Total Deductions</span>
                                <span class="kp-financial-value deductions">KSh {{ number_format((float) ($payrollRun->total_deductions ?? 0), 2) }}</span>
                            </div>
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Net Pay</span>
                                <span class="kp-financial-value net">KSh {{ number_format((float) ($payrollRun->net_pay ?? 0), 2) }}</span>
                            </div>
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Employer Contributions</span>
                                <span class="kp-financial-value employer">KSh {{ number_format((float) ($payrollRun->employer_contributions ?? 0), 2) }}</span>
                            </div>
                            <div class="kp-financial-row total">
                                <span class="kp-financial-label">Total Payroll Cost</span>
                                <span class="kp-financial-value">KSh {{ number_format((float) ($payrollRun->total_payroll_cost ?? 0), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Record Statistics --}}
                <section class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-section-icon"><i class="fa-solid fa-list-check"></i></div>
                            <div>
                                <h2 class="kp-card-title">Record Statistics</h2>
                                <p class="kp-card-subtitle">Employee item status summary.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-financial-list">
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Total Items</span>
                                <span class="kp-financial-value">{{ number_format((int) ($itemStats['total'] ?? 0)) }}</span>
                            </div>
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Payable Employees</span>
                                <span class="kp-financial-value net">{{ number_format((int) ($itemStats['payable'] ?? 0)) }}</span>
                            </div>
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Excluded</span>
                                <span class="kp-financial-value" style="color:#c2413a;">{{ number_format((int) ($itemStats['excluded'] ?? 0)) }}</span>
                            </div>
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Gross From Items</span>
                                <span class="kp-financial-value gross">KSh {{ number_format((float) ($itemStats['gross_pay'] ?? 0), 2) }}</span>
                            </div>
                            <div class="kp-financial-row">
                                <span class="kp-financial-label">Net From Items</span>
                                <span class="kp-financial-value net">KSh {{ number_format((float) ($itemStats['net_pay'] ?? 0), 2) }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Audit Trail --}}
                <section class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-section-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <div>
                                <h2 class="kp-card-title">Audit Trail</h2>
                                <p class="kp-card-subtitle">Payroll workflow history.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-audit-list">
                            <div class="kp-audit-item">
                                <div class="kp-audit-icon"><i class="fa-solid fa-plus"></i></div>
                                <div>
                                    <div class="kp-audit-title">Payroll Run Created</div>
                                    <div class="kp-audit-meta">
                                        {{ $payrollRun->created_at?->format('d M Y H:i') ?? '—' }}<br>
                                        By {{ $payrollRun->createdBy?->name ?? 'System' }}
                                    </div>
                                </div>
                            </div>

                            @if ($payrollRun->processed_at)
                                <div class="kp-audit-item">
                                    <div class="kp-audit-icon"><i class="fa-solid fa-calculator"></i></div>
                                    <div>
                                        <div class="kp-audit-title">Payroll Processed</div>
                                        <div class="kp-audit-meta">{{ $payrollRun->processed_at->format('d M Y H:i') }}</div>
                                    </div>
                                </div>
                            @endif

                            @if ($payrollRun->reviewed_at)
                                <div class="kp-audit-item">
                                    <div class="kp-audit-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                                    <div>
                                        <div class="kp-audit-title">Payroll Reviewed</div>
                                        <div class="kp-audit-meta">
                                            {{ $payrollRun->reviewed_at->format('d M Y H:i') }}<br>
                                            By {{ $payrollRun->reviewedBy?->name ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($payrollRun->approved_at)
                                <div class="kp-audit-item">
                                    <div class="kp-audit-icon"><i class="fa-solid fa-circle-check"></i></div>
                                    <div>
                                        <div class="kp-audit-title">Payroll Approved</div>
                                        <div class="kp-audit-meta">
                                            {{ $payrollRun->approved_at->format('d M Y H:i') }}<br>
                                            By {{ $payrollRun->approvedBy?->name ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($payrollRun->posted_at)
                                <div class="kp-audit-item">
                                    <div class="kp-audit-icon"><i class="fa-solid fa-lock"></i></div>
                                    <div>
                                        <div class="kp-audit-title">Payroll Posted</div>
                                        <div class="kp-audit-meta">
                                            {{ $payrollRun->posted_at->format('d M Y H:i') }}<br>
                                            By {{ $payrollRun->postedBy?->name ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($payrollRun->cancelled_at)
                                <div class="kp-audit-item">
                                    <div class="kp-audit-icon" style="color:#b42318;">
                                        <i class="fa-solid fa-ban"></i>
                                    </div>
                                    <div>
                                        <div class="kp-audit-title">Payroll Cancelled</div>
                                        <div class="kp-audit-meta">
                                            {{ $payrollRun->cancelled_at->format('d M Y H:i') }}<br>
                                            By {{ $payrollRun->cancelledBy?->name ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                {{-- Historical protection --}}
                <section class="kp-card">
                    <div class="kp-card-body">
                        <div class="kp-protection">
                            <div class="kp-protection-title">
                                <i class="fa-solid fa-lock"></i>
                                Historical Record Protection
                            </div>
                            <p>
                                This payroll run is part of the permanent payroll history.
                                Employee values are retained from the payroll calculation snapshot,
                                rather than being recalculated from current employee records.
                            </p>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>