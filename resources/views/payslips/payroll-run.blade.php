<x-app-layout title="Payroll Run Payslips">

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

            --kp-success: #18794e;

            --kp-success-soft: #eaf7f0;

            --kp-warning: #9a6700;

            --kp-warning-soft: #fff7df;

            --kp-danger: #b42318;

            --kp-danger-soft: #fff0ee;

            --kp-shadow: 0 5px 18px rgba(13, 65, 84, .055);

        }

        .kp-page {

            min-height: calc(100vh - 70px);

            background: #f5f8f9;

            color: var(--kp-text);

            font-size: 16px;

        }

        .kp-container {

            width: 100%;

            max-width: 1800px;

            margin: 0 auto;

            padding: 16px 16px 30px;

        }

        /* Clean, light header */

        .kp-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 18px;

            margin-bottom: 16px;

            padding: 19px 21px;

            border: 1px solid var(--kp-border);

            border-radius: 12px;

            background: #fff;

            color: var(--kp-text);

            box-shadow: var(--kp-shadow);

        }

        .kp-header-content {

            flex: 1;

            min-width: 220px;

        }

        .kp-eyebrow {

            margin-bottom: 5px;

            color: var(--kp-accent);

            font-size: 12px;

            font-weight: 800;

            letter-spacing: .08em;

        }

        .kp-title {

            margin: 0;

            color: var(--kp-primary);

            font-size: 24px;

            line-height: 1.3;

            font-weight: 800;

        }

        .kp-subtitle {

            margin: 6px 0 0;

            max-width: 800px;

            color: var(--kp-muted);

            font-size: 14px;

            line-height: 1.6;

        }

        .kp-header-actions {

            display: flex;

            align-items: center;

            justify-content: flex-end;

            flex-wrap: wrap;

            gap: 8px;

        }

        .kp-header-actions form,

        .kp-issue-panel form {

            display: inline-flex;

            margin: 0;

        }

        .kp-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            min-height: 39px;

            padding: 9px 13px;

            border: 1px solid transparent;

            border-radius: 8px;

            font-size: 13px;

            font-weight: 700;

            line-height: 1.3;

            text-align: center;

            text-decoration: none;

            cursor: pointer;

            transition: background .18s ease, border-color .18s ease, transform .18s ease;

            white-space: nowrap;

        }

        .kp-btn:hover {

            transform: translateY(-1px);

        }

        .kp-btn-light {

            color: var(--kp-primary);

            background: #fff;

            border-color: var(--kp-border);

        }

        .kp-btn-light:hover {

            color: var(--kp-primary-dark);

            background: var(--kp-primary-soft);

            border-color: #b9d0d9;

        }

        .kp-btn-primary {

            color: #fff;

            background: var(--kp-primary);

            border-color: var(--kp-primary);

        }

        .kp-btn-primary:hover {

            color: #fff;

            background: var(--kp-primary-dark);

        }

        .kp-btn-success {

            color: #fff;

            background: #18794e;

            border-color: #18794e;

        }

        .kp-btn-success:hover {

            color: #fff;

            background: #12613f;

        }

        .kp-btn-issue {

            min-height: 42px;

            padding: 10px 15px;

            color: #fff;

            background: #198754;

            border-color: #198754;

            font-size: 14px;

            font-weight: 800;

        }

        .kp-btn-issue:hover {

            color: #fff;

            background: #12613f;

        }

        .kp-btn:focus-visible,

        .kp-action:focus-visible {

            outline: 3px solid #7bb9ce;

            outline-offset: 2px;

        }

        /* Issuance panel */

        .kp-issue-panel {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 16px;

            margin-bottom: 16px;

            padding: 15px 17px;

            border: 1px solid #b7dfc9;

            border-left: 4px solid #198754;

            border-radius: 10px;

            background: #f4fbf6;

        }

        .kp-issue-panel-info {

            display: flex;

            align-items: flex-start;

            gap: 11px;

            min-width: 0;

        }

        .kp-issue-icon {

            display: flex;

            align-items: center;

            justify-content: center;

            width: 40px;

            height: 40px;

            flex: 0 0 40px;

            border-radius: 9px;

            background: #e0f3e7;

            color: #18794e;

            font-size: 16px;

        }

        .kp-issue-heading {

            margin: 0;

            color: #166534;

            font-size: 15px;

            font-weight: 800;

        }

        .kp-issue-description {

            margin-top: 4px;

            color: #456b54;

            font-size: 13px;

            line-height: 1.55;

        }

        .kp-issue-unavailable {

            display: flex;

            align-items: flex-start;

            gap: 10px;

            margin-bottom: 16px;

            padding: 12px 15px;

            border: 1px solid #e7d8a9;

            border-radius: 9px;

            background: #fffaf0;

            color: #795b16;

            font-size: 13px;

            line-height: 1.55;

        }

        /* Payroll run summary */

        .kp-run-card {

            position: relative;

            display: flex;

            align-items: center;

            gap: 14px;

            margin-bottom: 16px;

            padding: 16px 18px;

            border: 1px solid var(--kp-border);

            border-radius: 11px;

            background: #fff;

            box-shadow: var(--kp-shadow);

        }

        .kp-run-icon {

            display: flex;

            align-items: center;

            justify-content: center;

            width: 48px;

            height: 48px;

            flex: 0 0 48px;

            border-radius: 10px;

            color: var(--kp-primary);

            background: var(--kp-primary-soft);

            font-size: 19px;

        }

        .kp-run-main {

            min-width: 0;

            flex: 1;

        }

        .kp-run-number {

            margin: 0;

            color: var(--kp-primary);

            font-size: 19px;

            font-weight: 800;

        }

        .kp-run-meta {

            display: flex;

            flex-wrap: wrap;

            gap: 6px 17px;

            margin-top: 6px;

            color: var(--kp-muted);

            font-size: 13px;

        }

        .kp-run-meta span {

            display: inline-flex;

            align-items: center;

            gap: 6px;

        }

        .kp-status {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 6px 9px;

            border-radius: 20px;

            font-size: 11px;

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

        .kp-status-posted,

        .kp-status-issued {

            color: var(--kp-success);

            background: var(--kp-success-soft);

        }

        .kp-status-draft,

        .kp-status-generated {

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

        /* Statistic cards */

        .kp-stat-grid {

            display: grid;

            grid-template-columns: repeat(4, minmax(0, 1fr));

            gap: 12px;

            margin-bottom: 17px;

        }

        .kp-stat {

            min-width: 0;

            padding: 15px 16px;

            border: 1px solid var(--kp-border);

            border-top: 3px solid var(--kp-primary);

            border-radius: 10px;

            background: #fff;

            box-shadow: var(--kp-shadow);

        }

        .kp-stat-label {

            color: var(--kp-muted);

            font-size: 11px;

            font-weight: 800;

            text-transform: uppercase;

            letter-spacing: .045em;

        }

        .kp-stat-value {

            margin-top: 7px;

            color: var(--kp-primary);

            font-size: 22px;

            line-height: 1.35;

            font-weight: 800;

            overflow-wrap: anywhere;

        }

        .kp-stat-note {

            margin-top: 4px;

            color: var(--kp-muted);

            font-size: 12px;

            line-height: 1.5;

        }

        .kp-stat-issued { border-top-color: #198754; }

        .kp-stat-pending { border-top-color: #d49a16; }

        .kp-stat-total { border-top-color: #1b718e; }

        .kp-stat-money { border-top-color: #7655ad; }

        /* Payslip table card */

        .kp-card {

            overflow: hidden;

            border: 1px solid var(--kp-border);

            border-radius: 11px;

            background: #fff;

            box-shadow: var(--kp-shadow);

        }

        .kp-card-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            flex-wrap: wrap;

            gap: 10px;

            padding: 14px 17px;

            border-bottom: 1px solid var(--kp-border-soft);

            background: #fff;

        }

        .kp-card-title {

            display: flex;

            align-items: center;

            gap: 9px;

            margin: 0;

            color: var(--kp-text);

            font-size: 16px;

            font-weight: 800;

        }

        .kp-card-title-icon {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            width: 31px;

            height: 31px;

            border-radius: 8px;

            background: var(--kp-primary-soft);

            color: var(--kp-primary);

        }

        .kp-card-body { padding: 15px 17px; }

        .kp-notice {

            display: flex;

            align-items: flex-start;

            gap: 10px;

            padding: 11px 12px;

            border: 1px solid #cfe1e7;

            border-radius: 8px;

            background: #f3f9fb;

            color: #315866;

            font-size: 13px;

            line-height: 1.6;

        }

        .kp-notice i {

            margin-top: 3px;

            color: var(--kp-primary);

        }

        .kp-table-wrap { overflow-x: auto; }

        .kp-table {

            width: 100%;

            min-width: 1020px;

            border-collapse: collapse;

        }

        .kp-table th {

            padding: 11px 12px;

            border-bottom: 1px solid var(--kp-border);

            background: #f7fafb;

            color: #526870;

            font-size: 11px;

            font-weight: 800;

            text-align: left;

            text-transform: uppercase;

            letter-spacing: .035em;

            white-space: nowrap;

        }

        .kp-table td {

            padding: 11px 12px;

            border-bottom: 1px solid #edf2f4;

            color: var(--kp-text);

            font-size: 13px;

            vertical-align: middle;

        }

        .kp-table tbody tr:hover { background: #f8fbfc; }

        .kp-table tbody tr:last-child td { border-bottom: 0; }

        .kp-employee {

            display: flex;

            align-items: center;

            gap: 9px;

        }

        .kp-avatar {

            display: flex;

            align-items: center;

            justify-content: center;

            width: 34px;

            height: 34px;

            flex: 0 0 34px;

            border-radius: 8px;

            background: var(--kp-primary-soft);

            color: var(--kp-primary);

            font-size: 11px;

            font-weight: 800;

        }

        .kp-employee-name {

            color: var(--kp-text);

            font-weight: 800;

        }

        .kp-employee-number {

            margin-top: 2px;

            color: var(--kp-muted);

            font-size: 11px;

        }

        .kp-number {

            color: var(--kp-primary);

            font-weight: 800;

            text-decoration: none;

        }

        .kp-number:hover { text-decoration: underline; }

        .kp-money {

            font-weight: 700;

            white-space: nowrap;

        }

        .kp-net { color: var(--kp-primary); }

        .kp-date {

            color: var(--kp-muted);

            font-size: 12px;

            white-space: nowrap;

        }

        .kp-actions {

            display: flex;

            align-items: center;

            justify-content: flex-end;

            flex-wrap: wrap;

            gap: 5px;

            min-width: 245px;

        }

        .kp-action {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

            min-height: 31px;

            padding: 6px 9px;

            border: 1px solid var(--kp-border);

            border-radius: 7px;

            background: #fff;

            color: var(--kp-primary);

            font-size: 11px;

            font-weight: 700;

            text-decoration: none;

            white-space: nowrap;

            transition: background .16s ease, border-color .16s ease;

        }

        .kp-action:hover {

            border-color: var(--kp-primary);

            background: var(--kp-primary-soft);

            color: var(--kp-primary);

        }

        .kp-helper {

            color: var(--kp-muted);

            font-size: 12px;

        }

        .kp-pagination {

            padding: 13px 17px;

            border-top: 1px solid var(--kp-border-soft);

        }

        .kp-empty {

            padding: 40px 20px;

            text-align: center;

        }

        .kp-empty-icon {

            display: flex;

            align-items: center;

            justify-content: center;

            width: 56px;

            height: 56px;

            margin: 0 auto 12px;

            border-radius: 12px;

            background: var(--kp-primary-soft);

            color: var(--kp-primary);

            font-size: 22px;

        }

        .kp-empty-title {

            margin: 0;

            color: var(--kp-text);

            font-size: 17px;

            font-weight: 800;

        }

        .kp-empty-text {

            max-width: 600px;

            margin: 7px auto 0;

            color: var(--kp-muted);

            font-size: 13px;

            line-height: 1.6;

        }

        .kp-flash {

            margin-bottom: 13px;

            padding: 11px 14px;

            border: 1px solid;

            border-radius: 8px;

            font-size: 13px;

        }

        .kp-flash-success {

            color: #166534;

            background: #f0fdf4;

            border-color: #bbf7d0;

        }

        .kp-flash-error {

            color: #991b1b;

            background: #fef2f2;

            border-color: #fecaca;

        }

        .kp-flash-info {

            color: #155e75;

            background: #ecfeff;

            border-color: #a5f3fc;

        }

        @media (max-width: 1050px) {

            .kp-stat-grid {

                grid-template-columns: repeat(2, minmax(0, 1fr));

            }

            .kp-header-actions {

                justify-content: flex-start;

            }

        }

        @media (max-width: 650px) {

            .kp-container { padding: 12px 10px 22px; }

            .kp-header { padding: 15px; }

            .kp-title { font-size: 21px; }

            .kp-header-actions {

                align-items: stretch;

                flex-direction: column;

                width: 100%;

            }

            .kp-header-actions form,

            .kp-header-actions .kp-btn,

            .kp-header-actions form .kp-btn {

                width: 100%;

            }

            .kp-issue-panel {

                align-items: stretch;

                flex-direction: column;

            }

            .kp-issue-panel form,

            .kp-issue-panel .kp-btn {

                width: 100%;

            }

            .kp-run-card {

                align-items: flex-start;

                flex-wrap: wrap;

            }

            .kp-run-meta {

                flex-direction: column;

                gap: 5px;

            }

            .kp-stat-grid { gap: 9px; }

            .kp-stat { padding: 12px; }

            .kp-stat-value { font-size: 18px; }

            .kp-card-header {

                align-items: flex-start;

                flex-direction: column;

            }

            .kp-actions {

                justify-content: flex-start;

            }

        }

    </style>

    @php

        $runNumber = data_get($payrollRun, 'run_number')

            ?: data_get($payrollRun, 'payroll_run_number')

            ?: 'Payroll Run';

        $periodName = data_get($payrollRun, 'payrollPeriod.name')

            ?: data_get($payrollRun, 'payroll_period_name')

            ?: 'Payroll Period';

        $periodCode = data_get($payrollRun, 'payrollPeriod.code')

            ?: data_get($payrollRun, 'payroll_period_code');

        $payDate = data_get($payrollRun, 'pay_date')

            ?: data_get($payrollRun, 'payrollPeriod.pay_date');

        $formattedPayDate = $payDate

            ? \Illuminate\Support\Carbon::parse($payDate)->format('d M Y')

            : '—';

        $status = data_get($payrollRun, 'status', 'unknown');

        // Normalize the stored status before deciding whether issuance is available.
        $isPosted = strtolower(trim((string) $status)) === 'posted';

        $statusLabel = $isPosted

            ? 'Posted'

            : ucfirst(str_replace('_', ' ', $status));

        $statusClass = $isPosted

            ? 'kp-status-posted'

            : 'kp-status-default';

        $totalPayslips = (int) ($summary['total'] ?? $payslips->total());

        $issuedCount = (int) ($summary['issued'] ?? 0);

        $draftCount = (int) ($summary['draft'] ?? 0);

        $generatedCount = (int) ($summary['generated'] ?? 0);

        $cancelledCount = (int) ($summary['cancelled'] ?? 0);

        $notYetIssuedCount = (int) (
            $summary['not_yet_issued']
            ?? ($draftCount + $generatedCount)
        );

        // Recount pending payslips from the loaded page as a fallback if the summary is stale.
        $pendingOnPage = $payslips->getCollection()
            ->filter(fn ($payslip) => in_array(
                strtolower(trim((string) $payslip->status)),
                ['draft', 'generated'],
                true
            ))
            ->count();

        $notYetIssuedCount = max($notYetIssuedCount, $pendingOnPage);

        $issuedNetPay = (float) ($summary['net_pay'] ?? 0);

        $currency = $payslips->getCollection()->first()?->currency ?? 'KES';

        $formatMoney = function ($amount, $currencyCode = 'KES') {

            $prefix = strtoupper($currencyCode) === 'KES'

                ? 'KSh'

                : strtoupper($currencyCode);

            return $prefix . ' ' . number_format((float) ($amount ?? 0), 2);

        };

        $statusBadgeClass = function ($payslipStatus) {

            return match ($payslipStatus) {

                'issued' => 'kp-status-issued',

                'draft' => 'kp-status-draft',

                'generated' => 'kp-status-generated',

                'cancelled' => 'kp-status-cancelled',

                default => 'kp-status-default',

            };

        };

        // Show the issue action for a posted run with payslips not yet issued.
        // The controller still validates which individual payslips are eligible.
        $canIssuePayslips = $isPosted
            && $totalPayslips > 0
            && ($notYetIssuedCount > 0 || $totalPayslips > ($issuedCount + $cancelledCount));

    @endphp

    <div class="kp-page">

        <div class="kp-container">

            @if (session('success'))

                <div class="kp-flash kp-flash-success" role="status">

                    <i class="fa-solid fa-circle-check"></i>

                    {{ session('success') }}

                </div>

            @endif

            @if (session('error'))

                <div class="kp-flash kp-flash-error" role="alert">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    {{ session('error') }}

                </div>

            @endif

            @if (session('info'))

                <div class="kp-flash kp-flash-info" role="status">

                    <i class="fa-solid fa-circle-info"></i>

                    {{ session('info') }}

                </div>

            @endif

            @if ($errors->any())

                <div class="kp-flash kp-flash-error" role="alert">

                    @foreach ($errors->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif

            <header class="kp-header">

                <div class="kp-header-content">

                    <div class="kp-eyebrow">PAYROLL / PAYSLIPS</div>

                    <h1 class="kp-title">Payroll Run Payslips</h1>

                    <p class="kp-subtitle">

                        Review, generate, issue and print payslips for this payroll run.

                        Issuing a payslip records its status; it does not record salary payment.

                    </p>

                </div>

                <div class="kp-header-actions">

                    <a href="{{ route('payslips.index') }}" class="kp-btn kp-btn-light">

                        <i class="fa-solid fa-arrow-left"></i>

                        All Payslips

                    </a>

                    @if ($isPosted)

                        <form

                            method="POST"

                            action="{{ route('payslips.generate.payroll-run', $payrollRun) }}"

                            onsubmit="return confirm('Generate or retrieve payslips for eligible employees in this posted payroll run?');"

                        >

                            @csrf

                            <button type="submit" class="kp-btn kp-btn-primary">

                                <i class="fa-solid fa-file-circle-plus"></i>

                                Generate All Payslips

                            </button>

                        </form>

                    @endif

                    @if ($canIssuePayslips)

                        <form

                            method="POST"

                            action="{{ route('payslips.issue.payroll-run', $payrollRun) }}"

                            onsubmit="return confirm('Issue {{ $notYetIssuedCount }} eligible payslip(s) for {{ $runNumber }}? This does not record salary payments.');"

                        >

                            @csrf

                            <button type="submit" class="kp-btn kp-btn-issue">

                                <i class="fa-solid fa-paper-plane"></i>

                                Issue Payslips ({{ number_format($notYetIssuedCount) }})

                            </button>

                        </form>

                    @endif

                </div>

            </header>

            @if ($canIssuePayslips)

                <div class="kp-issue-panel">

                    <div class="kp-issue-panel-info">

                        <div class="kp-issue-icon">

                            <i class="fa-solid fa-paper-plane"></i>

                        </div>

                        <div>

                            <h2 class="kp-issue-heading">

                                {{ number_format($notYetIssuedCount) }} payslip(s) ready for issuance

                            </h2>

                            <div class="kp-issue-description">

                                This payroll run is posted. Issue the eligible payslips to record

                                their issue date and issuing user. This action does not pay employees.

                            </div>

                        </div>

                    </div>

                    <form

                        method="POST"

                        action="{{ route('payslips.issue.payroll-run', $payrollRun) }}"

                        onsubmit="return confirm('Issue {{ $notYetIssuedCount }} eligible payslip(s) for {{ $runNumber }}? This does not record salary payments.');"

                    >

                        @csrf

                        <button type="submit" class="kp-btn kp-btn-issue">

                            <i class="fa-solid fa-paper-plane"></i>

                            Issue Payslips ({{ number_format($notYetIssuedCount) }})

                        </button>

                    </form>

                </div>

            @elseif (!$isPosted)

                <div class="kp-issue-unavailable">

                    <i class="fa-solid fa-lock"></i>

                    <div>

                        <strong>Payslip issuance is unavailable.</strong>

                        The payroll run status is <strong>{{ $statusLabel }}</strong>.

                        Payslips can only be issued after the payroll run is posted.

                    </div>

                </div>

            @else

                <div class="kp-issue-unavailable">

                    <i class="fa-solid fa-circle-info"></i>

                    <div>

                        <strong>No payslips are awaiting issuance.</strong>

                        There are no draft or generated payslips for this run.

                        Check the status column below if you expected pending payslips.

                    </div>

                </div>

            @endif

            <section class="kp-run-card">

                <div class="kp-run-icon">

                    <i class="fa-solid fa-money-check-dollar"></i>

                </div>

                <div class="kp-run-main">

                    <h2 class="kp-run-number">{{ $runNumber }}</h2>

                    <div class="kp-run-meta">

                        <span>

                            <i class="fa-solid fa-calendar-days"></i>

                            {{ $periodName }}

                        </span>

                        @if ($periodCode)

                            <span>

                                <i class="fa-solid fa-hashtag"></i>

                                {{ $periodCode }}

                            </span>

                        @endif

                        <span>

                            <i class="fa-solid fa-calendar-check"></i>

                            Pay Date: {{ $formattedPayDate }}

                        </span>

                    </div>

                </div>

                <span class="kp-status {{ $statusClass }}">

                    {{ $statusLabel }}

                </span>

            </section>

            <section class="kp-stat-grid">

                <div class="kp-stat kp-stat-total">

                    <div class="kp-stat-label">Total Payslips</div>

                    <div class="kp-stat-value">{{ number_format($totalPayslips) }}</div>

                    <div class="kp-stat-note">All payslips in this payroll run</div>

                </div>

                <div class="kp-stat kp-stat-issued">

                    <div class="kp-stat-label">Issued</div>

                    <div class="kp-stat-value">{{ number_format($issuedCount) }}</div>

                    <div class="kp-stat-note">Officially issued payslip documents</div>

                </div>

                <div class="kp-stat kp-stat-pending">

                    <div class="kp-stat-label">Awaiting Issuance</div>

                    <div class="kp-stat-value">{{ number_format($notYetIssuedCount) }}</div>

                    <div class="kp-stat-note">

                        {{ $draftCount }} draft · {{ $generatedCount }} generated

                    </div>

                </div>

                <div class="kp-stat kp-stat-money">

                    <div class="kp-stat-label">Issued Net Pay</div>

                    <div class="kp-stat-value">{{ $formatMoney($issuedNetPay, $currency) }}</div>

                    <div class="kp-stat-note">

                        Net pay on issued payslips; not proof of payment

                    </div>

                </div>

            </section>

            <section class="kp-card">

                <div class="kp-card-header">

                    <h2 class="kp-card-title">

                        <span class="kp-card-title-icon">

                            <i class="fa-solid fa-file-invoice-dollar"></i>

                        </span>

                        Employee Payslips

                    </h2>

                    <span class="kp-helper">

                        {{ number_format($totalPayslips) }}

                        record{{ $totalPayslips === 1 ? '' : 's' }}

                        · {{ number_format($cancelledCount) }} cancelled

                    </span>

                </div>

                <div class="kp-card-body">

                    <div class="kp-notice">

                        <i class="fa-solid fa-circle-info"></i>

                        <div>

                            <strong>Important:</strong>

                            Payslips preserve the historical employee and financial values from

                            payroll processing. Issuing a payslip records its issuer and issue time.

                            It does not transfer money or confirm that an employee has been paid.

                        </div>

                    </div>

                </div>

                @if ($payslips->count())

                    <div class="kp-table-wrap">

                        <table class="kp-table">

                            <thead>

                                <tr>

                                    <th>Employee</th>

                                    <th>Payslip No.</th>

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

                                        $firstName = data_get($payslip, 'employee.first_name', '');

                                        $lastName = data_get($payslip, 'employee.last_name', '');

                                        $employeeName = trim($firstName . ' ' . $lastName);

                                        if ($employeeName === '') {

                                            $employeeName = data_get($payslip, 'employee_name')

                                                ?: data_get($payslip, 'employee.name')

                                                ?: 'Employee';

                                        }

                                        $employeeNumber = data_get($payslip, 'employee_number')

                                            ?: data_get($payslip, 'employee.employee_number')

                                            ?: '—';

                                        $initials = collect(

                                            preg_split('/\s+/', trim($employeeName))

                                        )

                                            ->filter()

                                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))

                                            ->take(2)

                                            ->implode('');

                                        $payslipPayDate = data_get($payslip, 'pay_date');

                                        $formattedPayslipDate = $payslipPayDate

                                            ? \Illuminate\Support\Carbon::parse($payslipPayDate)->format('d M Y')

                                            : '—';

                                        $payslipCurrency = $payslip->currency ?: 'KES';

                                        $grossPay = (float) ($payslip->gross_pay ?? 0);

                                        $totalDeductions = (float) ($payslip->total_deductions ?? 0);

                                        $netPay = (float) ($payslip->net_pay ?? 0);

                                        $payslipStatusLabel = ucfirst(

                                            str_replace('_', ' ', $payslip->status ?? 'unknown')

                                        );

                                    @endphp

                                    <tr>

                                        <td>

                                            <div class="kp-employee">

                                                <div class="kp-avatar">{{ $initials ?: 'E' }}</div>

                                                <div>

                                                    <div class="kp-employee-name">{{ $employeeName }}</div>

                                                    <div class="kp-employee-number">{{ $employeeNumber }}</div>

                                                </div>

                                            </div>

                                        </td>

                                        <td>

                                            <a href="{{ route('payslips.show', $payslip) }}" class="kp-number">

                                                {{ $payslip->payslip_number ?: 'N/A' }}

                                            </a>

                                        </td>

                                        <td>

                                            <span class="kp-date">{{ $formattedPayslipDate }}</span>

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

                                            <span class="kp-status {{ $statusBadgeClass($payslip->status) }}">

                                                {{ $payslipStatusLabel }}

                                            </span>

                                        </td>

                                        <td>

                                            <div class="kp-actions">

                                                <a

                                                    href="{{ route('payslips.show', $payslip) }}"

                                                    class="kp-action"

                                                    title="View payslip"

                                                >

                                                    <i class="fa-solid fa-eye"></i>

                                                    View

                                                </a>

                                                <a

                                                    href="{{ route('payslips.print', $payslip) }}"

                                                    class="kp-action"

                                                    target="_blank"

                                                    rel="noopener"

                                                    title="Print payslip"

                                                >

                                                    <i class="fa-solid fa-print"></i>

                                                    Print

                                                </a>

                                                @if ($payslip->employee)

                                                    <a

                                                        href="{{ route('payslips.employee', $payslip->employee) }}"

                                                        class="kp-action"

                                                        title="Employee payslip history"

                                                    >

                                                        <i class="fa-solid fa-clock-rotate-left"></i>

                                                        History

                                                    </a>

                                                @endif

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

                    <div class="kp-empty">

                        <div class="kp-empty-icon">

                            <i class="fa-solid fa-file-circle-xmark"></i>

                        </div>

                        <h3 class="kp-empty-title">No Payslips Generated Yet</h3>

                        <p class="kp-empty-text">

                            This payroll run has no payslip records yet.

                            Generate payslips after confirming that the payroll run is posted.

                        </p>

                        @if ($isPosted)

                            <div style="margin-top:16px;">

                                <form

                                    method="POST"

                                    action="{{ route('payslips.generate.payroll-run', $payrollRun) }}"

                                    onsubmit="return confirm('Generate payslips for eligible employees in this posted payroll run?');"

                                >

                                    @csrf

                                    <button type="submit" class="kp-btn kp-btn-primary">

                                        <i class="fa-solid fa-file-circle-plus"></i>

                                        Generate All Payslips

                                    </button>

                                </form>

                            </div>

                        @endif

                    </div>

                @endif

            </section>

        </div>

    </div>

</x-app-layout>
