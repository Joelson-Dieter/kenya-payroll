<x-app-layout title="Payroll Period Details">
    @php
        /*
        |--------------------------------------------------------------------------
        | Payroll Period Data
        |--------------------------------------------------------------------------
        */

        $status = strtolower((string) ($payrollPeriod->status ?? 'open'));

        $statusMap = [
            'open'       => ['label' => 'Open', 'class' => 'kp-open'],
            'processing' => ['label' => 'Processing', 'class' => 'kp-processing'],
            'processed'  => ['label' => 'Processed', 'class' => 'kp-processed'],
            'approved'   => ['label' => 'Approved', 'class' => 'kp-approved'],
            'paid'       => ['label' => 'Paid', 'class' => 'kp-paid'],
            'closed'     => ['label' => 'Closed', 'class' => 'kp-closed'],
        ];

        $statusLabel = $statusMap[$status]['label']
            ?? ucfirst(str_replace('_', ' ', $status));

        $statusClass = $statusMap[$status]['class'] ?? 'kp-default';

        /*
         * Find an existing non-cancelled payroll run.
         * Never create a payroll run from the details page.
         */
        $payrollRun = $payrollRun ?? null;

        if (!$payrollRun && isset($payrollPeriod->id)) {
            $payrollRun = \App\Models\PayrollRun::query()
                ->where('payroll_period_id', $payrollPeriod->id)
                ->where(function ($query) {
                    $query->whereNull('status')
                        ->orWhereRaw('LOWER(status) != ?', ['cancelled']);
                })
                ->latest('id')
                ->first();
        }

        $runStatus = strtolower((string) ($payrollRun->status ?? ''));
        $runIsPosted = $payrollRun && $runStatus === 'posted';

        $summary = is_array($summary ?? null) ? $summary : [];

        if ($payrollRun) {
            $summary['employees'] = $summary['employees']
                ?? $payrollRun->total_employees
                ?? 0;

            $summary['gross_pay'] = $summary['gross_pay']
                ?? $payrollRun->total_gross_pay
                ?? 0;

            $summary['deductions'] = $summary['deductions']
                ?? $payrollRun->total_deductions
                ?? 0;

            $summary['net_pay'] = $summary['net_pay']
                ?? $payrollRun->total_net_pay
                ?? 0;
        }

        $summary = array_merge([
            'employees' => 0,
            'gross_pay' => 0,
            'deductions' => 0,
            'net_pay' => 0,
        ], $summary);

        $startDate = $payrollPeriod->start_date
            ? \Illuminate\Support\Carbon::parse($payrollPeriod->start_date)
            : null;

        $endDate = $payrollPeriod->end_date
            ? \Illuminate\Support\Carbon::parse($payrollPeriod->end_date)
            : null;

        $payDate = $payrollPeriod->pay_date
            ? \Illuminate\Support\Carbon::parse($payrollPeriod->pay_date)
            : null;

        $createdDate = $payrollPeriod->created_at
            ? \Illuminate\Support\Carbon::parse($payrollPeriod->created_at)
            : null;

        $updatedDate = $payrollPeriod->updated_at
            ? \Illuminate\Support\Carbon::parse($payrollPeriod->updated_at)
            : null;

        $durationDays = ($startDate && $endDate)
            ? (int) $startDate->diffInDays($endDate) + 1
            : 0;

        $workflow = [
            'open' => [
                'label' => 'Open',
                'description' => 'The period is ready for payroll processing, unless an existing posted run requires recovery.',
            ],
            'processing' => [
                'label' => 'Processing',
                'description' => 'Payroll is being processed or requires attention.',
            ],
            'processed' => [
                'label' => 'Processed',
                'description' => 'Payroll calculations have been completed.',
            ],
            'approved' => [
                'label' => 'Approved',
                'description' => 'Payroll has been approved and is awaiting payment confirmation.',
            ],
            'paid' => [
                'label' => 'Paid',
                'description' => 'Employee payments have been confirmed.',
            ],
            'closed' => [
                'label' => 'Closed',
                'description' => 'The payroll period has been closed.',
            ],
        ];

        $workflowKeys = array_keys($workflow);
        $currentIndex = array_search($status, $workflowKeys, true);

        if ($currentIndex === false) {
            $currentIndex = 0;
        }

        /*
         * Do not allow editing of paid, closed or posted payroll periods.
         */
        $canEditPeriod = !in_array($status, ['closed', 'paid'], true)
            && !$runIsPosted;

        $money = fn ($value) => 'KSh ' . number_format((float) $value, 2);
    @endphp

    <style>
        .kp-period-page {
            --kp-primary: #0d4154;
            --kp-dark: #092f3d;
            --kp-soft: #eaf3f6;
            --kp-border: #dbe5e9;
            --kp-text: #17313b;
            --kp-muted: #6b7d84;
            --kp-green: #16835b;
            --kp-green-soft: #eaf8f1;
            --kp-red-soft: #fff0f0;
            --kp-amber: #a96d17;
            --kp-amber-soft: #fff7e8;
            --kp-blue: #28759a;
            --kp-blue-soft: #edf7fc;
            --kp-shadow: 0 2px 9px rgba(9, 47, 61, .04);

            width: 100%;
            max-width: none;
            min-width: 0;
            margin: -20px 0 0;
            padding: 0 14px 22px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-period-page *,
        .kp-period-page *::before,
        .kp-period-page *::after {
            box-sizing: border-box;
        }

        .kp-period-page button,
        .kp-period-page input,
        .kp-period-page select {
            font: inherit;
        }

        .kp-period-page a {
            text-decoration: none;
        }

        .kp-period-header,
        .kp-period-hero,
        .kp-period-card {
            min-width: 0;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow);
        }

        .kp-period-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin: 0 0 12px;
            padding: 13px 16px;
        }

        .kp-period-heading {
            flex: 1 1 260px;
            min-width: 0;
        }

        .kp-period-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 4px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-period-breadcrumb a {
            color: var(--kp-primary);
            font-weight: 700;
        }

        .kp-period-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .kp-period-subtitle {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-period-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 7px;
        }

        .kp-period-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 750;
            line-height: 1.4;
            text-align: center;
            transition: background .15s ease, border-color .15s ease;
        }

        .kp-period-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-period-btn-primary:hover {
            color: #fff;
            background: var(--kp-dark);
        }

        .kp-period-btn-success {
            color: #fff;
            background: var(--kp-green);
            border-color: var(--kp-green);
        }

        .kp-period-btn-success:hover {
            color: #fff;
            background: #116c4a;
        }

        .kp-period-btn-warning {
            color: #fff;
            background: var(--kp-amber);
            border-color: var(--kp-amber);
        }

        .kp-period-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: #cbd9de;
        }

        .kp-period-btn-secondary:hover {
            background: var(--kp-soft);
        }

        .kp-period-btn-large {
            min-height: 41px;
            padding: 9px 14px;
        }

        .kp-period-alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 10px;
            padding: 10px 13px;
            border: 1px solid;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        .kp-period-alert-success {
            color: #126443;
            background: var(--kp-green-soft);
            border-color: #c5e9d7;
        }

        .kp-period-alert-error {
            color: #9e3030;
            background: var(--kp-red-soft);
            border-color: #f0cccc;
        }

        .kp-period-alert-info {
            color: #205b78;
            background: var(--kp-blue-soft);
            border-color: #d0e7f0;
        }

        .kp-period-alert-warning {
            color: #805817;
            background: var(--kp-amber-soft);
            border-color: #efdfbd;
        }

        .kp-period-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
            padding: 15px 18px;
            background: linear-gradient(120deg, #fff, #f3f9fa);
        }

        .kp-period-code {
            display: inline-block;
            margin-bottom: 5px;
            padding: 4px 8px;
            color: var(--kp-primary);
            background: var(--kp-soft);
            border: 1px solid #d5e6eb;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-period-hero-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 22px;
            font-weight: 800;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .kp-period-hero-text {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-period-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-period-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-open {
            color: var(--kp-blue);
            background: var(--kp-blue-soft);
        }

        .kp-processing {
            color: var(--kp-amber);
            background: var(--kp-amber-soft);
        }

        .kp-processed,
        .kp-approved,
        .kp-paid {
            color: var(--kp-green);
            background: var(--kp-green-soft);
        }

        .kp-closed,
        .kp-default {
            color: #59666c;
            background: #edf1f3;
        }

        .kp-period-run-banner {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
            padding: 12px 14px;
            border: 1px solid #d6e6eb;
            border-radius: 9px;
            background: #f5fafb;
        }

        .kp-period-run-banner.posted {
            border-color: #c5e9d7;
            background: #f0faf4;
        }

        .kp-period-run-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            color: var(--kp-primary);
            background: #e4f0f4;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-period-run-banner.posted .kp-period-run-icon {
            color: var(--kp-green);
            background: #dcf3e6;
        }

        .kp-period-run-content {
            flex: 1;
            min-width: 0;
        }

        .kp-period-run-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-period-run-text {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .kp-period-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 13px;
        }

        .kp-period-stat {
            min-width: 0;
            padding: 13px;
            border: 1px solid;
            border-radius: 10px;
        }

        .kp-period-stat.employees {
            color: #526578;
            background: #f3f6f9;
            border-color: #e0e7ed;
        }

        .kp-period-stat.gross {
            color: #247a9c;
            background: #eef8fc;
            border-color: #d6eaf3;
        }

        .kp-period-stat.deductions {
            color: #a96d17;
            background: #fff8eb;
            border-color: #f0e3c9;
        }

        .kp-period-stat.net {
            color: #16835b;
            background: #eef9f3;
            border-color: #d5ecdf;
        }

        .kp-period-stat-label {
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-period-stat-value {
            color: inherit;
            font-size: clamp(16px, 1.45vw, 22px);
            font-weight: 850;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .kp-period-stat-meta {
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .kp-period-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(260px, .85fr);
            align-items: start;
            gap: 13px;
        }

        .kp-period-stack {
            display: grid;
            gap: 13px;
            min-width: 0;
        }

        .kp-period-card {
            overflow: hidden;
        }

        .kp-period-card::before {
            display: block;
            height: 3px;
            content: "";
            background: linear-gradient(90deg, #bcdce5, #edf5f7);
        }

        .kp-period-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding: 12px 15px;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-period-card-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-period-card-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-period-card-body {
            padding: 14px;
        }

        .kp-period-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
        }

        .kp-period-detail {
            min-width: 0;
            padding: 10px 11px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-period-detail:nth-child(odd) {
            border-right: 1px solid var(--kp-border);
        }

        .kp-period-detail:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        .kp-period-detail-label {
            margin-bottom: 4px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .kp-period-detail-value {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .kp-period-panel {
            padding: 14px;
            border: 1px solid #d8e7ec;
            border-radius: 9px;
            background: linear-gradient(135deg, #f2f8fa, #fbfdfe);
        }

        .kp-period-panel.warning {
            background: #fff9ed;
            border-color: #efdfbd;
        }

        .kp-period-panel.posted {
            background: #eff9f3;
            border-color: #c8e7d5;
        }

        .kp-period-panel-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.45;
        }

        .kp-period-panel.warning .kp-period-panel-title {
            color: #8a5d16;
        }

        .kp-period-panel-text {
            margin: 6px 0 12px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .kp-period-panel.warning .kp-period-panel-text {
            color: #735a31;
        }

        .kp-period-panel form {
            margin: 0;
        }

        .kp-period-panel-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .kp-period-note {
            padding: 12px;
            color: var(--kp-text);
            background: #f3f8fa;
            border: 1px solid #d7e7ec;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .kp-period-note-title {
            margin-bottom: 4px;
            color: var(--kp-primary);
            font-weight: 800;
        }

        .kp-period-workflow {
            display: grid;
        }

        .kp-period-workflow-item {
            position: relative;
            display: flex;
            gap: 10px;
            padding-bottom: 17px;
        }

        .kp-period-workflow-item:last-child {
            padding-bottom: 0;
        }

        .kp-period-marker {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 29px;
            width: 29px;
            height: 29px;
            border: 1px solid var(--kp-border);
            border-radius: 50%;
            color: var(--kp-muted);
            background: #f2f5f6;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-period-workflow-item:not(:last-child) .kp-period-marker::after {
            position: absolute;
            top: 28px;
            left: 13px;
            width: 1px;
            height: 24px;
            background: var(--kp-border);
            content: "";
        }

        .kp-period-workflow-item.current .kp-period-marker {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-period-workflow-item.complete .kp-period-marker {
            color: #fff;
            background: var(--kp-green);
            border-color: var(--kp-green);
        }

        .kp-period-workflow-content {
            min-width: 0;
            padding-top: 2px;
        }

        .kp-period-workflow-title {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-period-workflow-description {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-period-tag {
            display: inline-block;
            margin-left: 4px;
            padding: 2px 6px;
            border-radius: 20px;
            color: var(--kp-primary);
            background: var(--kp-soft);
            font-size: 11px;
            font-weight: 800;
        }

        .kp-period-linked-run {
            display: grid;
            gap: 9px;
        }

        .kp-period-linked-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #edf1f3;
            font-size: 13px;
        }

        .kp-period-linked-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .kp-period-linked-label {
            color: var(--kp-muted);
        }

        .kp-period-linked-value {
            color: var(--kp-text);
            font-weight: 750;
            text-align: right;
            overflow-wrap: anywhere;
        }

        @media (max-width: 1100px) {
            .kp-period-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-period-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .kp-period-page {
                margin-top: -24px;
                padding: 0 8px 18px;
            }

            .kp-period-header {
                align-items: stretch;
                padding: 12px;
            }

            .kp-period-header-actions {
                justify-content: flex-start;
            }

            .kp-period-header-actions > a {
                flex: 1 1 auto;
            }

            .kp-period-hero {
                padding: 13px;
            }

            .kp-period-title,
            .kp-period-hero-title {
                font-size: 21px;
            }

            .kp-period-card-header,
            .kp-period-card-body {
                padding: 12px;
            }

            .kp-period-details {
                grid-template-columns: 1fr;
            }

            .kp-period-detail:nth-child(odd) {
                border-right: 0;
            }

            .kp-period-detail:nth-last-child(-n+2) {
                border-bottom: 1px solid var(--kp-border);
            }

            .kp-period-detail:last-child {
                border-bottom: 0;
            }

            .kp-period-panel-actions {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-period-panel-actions > a,
            .kp-period-panel-actions > form,
            .kp-period-panel-actions > form .kp-period-btn,
            .kp-period-panel > form,
            .kp-period-panel > form .kp-period-btn {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .kp-period-stats {
                grid-template-columns: 1fr;
            }

            .kp-period-stat {
                padding: 12px;
            }

            .kp-period-header-actions > a {
                flex: 1 1 100%;
                width: 100%;
            }
        }
    </style>

    <div class="kp-period-page">

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="kp-period-alert kp-period-alert-success" role="status">
                <strong>✓</strong>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="kp-period-alert kp-period-alert-error" role="alert">
                <strong>!</strong>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if (session('info'))
            <div class="kp-period-alert kp-period-alert-info" role="status">
                <strong>i</strong>
                <div>{{ session('info') }}</div>
            </div>
        @endif

        @if (session('warning'))
            <div class="kp-period-alert kp-period-alert-warning" role="status">
                <strong>!</strong>
                <div>{{ session('warning') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="kp-period-alert kp-period-alert-error" role="alert">
                <strong>!</strong>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Page header --}}
        <header class="kp-period-header">
            <div class="kp-period-heading">
                <div class="kp-period-breadcrumb">
                    <a href="{{ route('payroll-periods.index') }}">Payroll Periods</a>
                    <span>/</span>
                    <span>{{ $payrollPeriod->name }}</span>
                </div>

                <h1 class="kp-period-title">{{ $payrollPeriod->name }}</h1>

                <p class="kp-period-subtitle">
                    Review period details, payroll figures and processing progress.
                </p>
            </div>

            <div class="kp-period-header-actions">
                <a href="{{ route('payroll-periods.index') }}"
                   class="kp-period-btn kp-period-btn-secondary">
                    ← Back to Periods
                </a>

                @if ($canEditPeriod)
                    <a href="{{ route('payroll-periods.edit', $payrollPeriod) }}"
                       class="kp-period-btn kp-period-btn-secondary">
                        Edit Period
                    </a>
                @endif
            </div>
        </header>

        {{-- Posted-run notices: specific recovery case comes first --}}
        @if ($runIsPosted && $status === 'open')
            <div class="kp-period-alert kp-period-alert-warning" role="status">
                <strong>!</strong>
                <div>
                    <strong>Posted payroll needs payment confirmation.</strong>
                    This period is still Open even though its payroll run is already Posted.
                    Do not process or post it again. Review the saved run and confirm payment
                    only after employee payments have actually been completed.
                </div>
            </div>
        @elseif ($runIsPosted && !in_array($status, ['approved', 'paid', 'closed'], true))
            <div class="kp-period-alert kp-period-alert-success" role="status">
                <strong>✓</strong>
                <div>
                    <strong>Posted payroll is protected.</strong>
                    Its saved figures are preserved. Review the existing run instead of
                    starting another processing attempt.
                </div>
            </div>
        @endif

        {{-- Period overview --}}
        <section class="kp-period-hero">
            <div>
                <div class="kp-period-code">
                    {{ $payrollPeriod->code ?? 'Payroll Period' }}
                </div>

                <h2 class="kp-period-hero-title">{{ $payrollPeriod->name }}</h2>

                <p class="kp-period-hero-text">
                    Covers {{ $startDate?->format('d M Y') ?? '—' }}
                    to {{ $endDate?->format('d M Y') ?? '—' }}

                    @if ($payDate)
                        · Pay date: {{ $payDate->format('d M Y') }}
                    @endif
                </p>
            </div>

            <span class="kp-period-status {{ $statusClass }}">
                <span class="kp-period-dot"></span>
                {{ $statusLabel }}
            </span>
        </section>

        {{-- Payroll summary --}}
        <section class="kp-period-stats">
            <div class="kp-period-stat employees">
                <div class="kp-period-stat-label">Employees</div>
                <div class="kp-period-stat-value">
                    {{ number_format((float) $summary['employees']) }}
                </div>
                <div class="kp-period-stat-meta">Employees included in payroll</div>
            </div>

            <div class="kp-period-stat gross">
                <div class="kp-period-stat-label">Gross Pay</div>
                <div class="kp-period-stat-value">
                    {{ $money($summary['gross_pay']) }}
                </div>
                <div class="kp-period-stat-meta">Earnings before deductions</div>
            </div>

            <div class="kp-period-stat deductions">
                <div class="kp-period-stat-label">Deductions</div>
                <div class="kp-period-stat-value">
                    {{ $money($summary['deductions']) }}
                </div>
                <div class="kp-period-stat-meta">Total employee deductions</div>
            </div>

            <div class="kp-period-stat net">
                <div class="kp-period-stat-label">Net Pay</div>
                <div class="kp-period-stat-value">
                    {{ $money($summary['net_pay']) }}
                </div>
                <div class="kp-period-stat-meta">Net amount payable to employees</div>
            </div>
        </section>

        <div class="kp-period-grid">

            {{-- Main column --}}
            <div class="kp-period-stack">

                {{-- Period details --}}
                <section class="kp-period-card">
                    <div class="kp-period-card-header">
                        <div>
                            <h2 class="kp-period-card-title">Period Details</h2>
                            <p class="kp-period-card-subtitle">
                                Key dates and information for this payroll period.
                            </p>
                        </div>
                    </div>

                    <div class="kp-period-card-body">
                        <div class="kp-period-details">
                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">Period Name</div>
                                <div class="kp-period-detail-value">
                                    {{ $payrollPeriod->name }}
                                </div>
                            </div>

                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">Period Code</div>
                                <div class="kp-period-detail-value">
                                    {{ $payrollPeriod->code ?? '—' }}
                                </div>
                            </div>

                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">Start Date</div>
                                <div class="kp-period-detail-value">
                                    {{ $startDate?->format('d M Y') ?? '—' }}
                                </div>
                            </div>

                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">End Date</div>
                                <div class="kp-period-detail-value">
                                    {{ $endDate?->format('d M Y') ?? '—' }}
                                </div>
                            </div>

                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">Pay Date</div>
                                <div class="kp-period-detail-value">
                                    {{ $payDate?->format('d M Y') ?? '—' }}
                                </div>
                            </div>

                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">Period Duration</div>
                                <div class="kp-period-detail-value">
                                    {{ $durationDays > 0 ? $durationDays . ' days' : '—' }}
                                </div>
                            </div>

                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">Created</div>
                                <div class="kp-period-detail-value">
                                    {{ $createdDate?->format('d M Y, H:i') ?? '—' }}
                                </div>
                            </div>

                            <div class="kp-period-detail">
                                <div class="kp-period-detail-label">Last Updated</div>
                                <div class="kp-period-detail-value">
                                    {{ $updatedDate?->format('d M Y, H:i') ?? '—' }}
                                </div>
                            </div>
                        </div>

                        @if ($payrollPeriod->notes)
                            <div class="kp-period-note" style="margin-top: 11px;">
                                <div class="kp-period-note-title">Period Notes</div>
                                {{ $payrollPeriod->notes }}
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Payroll actions: only one primary action for the current state --}}
                <section class="kp-period-card">
                    <div class="kp-period-card-header">
                        <div>
                            <h2 class="kp-period-card-title">Payroll Actions</h2>
                            <p class="kp-period-card-subtitle">
                                Available action for the current period status.
                            </p>
                        </div>
                    </div>

                    <div class="kp-period-card-body">

                        {{-- Recovery: period Open but run already Posted --}}
                        @if ($runIsPosted && $status === 'open')
                            <div class="kp-period-panel warning">
                                <h3 class="kp-period-panel-title">
                                    Posted payroll — payment confirmation required
                                </h3>

                                <p class="kp-period-panel-text">
                                    This payroll run is already posted, but the period is still
                                    Open. Do not process or post it again. Review the saved payroll
                                    run first. If employee payments have actually been completed,
                                    confirm payment below to move the period to Paid.
                                </p>

                                <div class="kp-period-panel-actions">
                                    <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                       class="kp-period-btn kp-period-btn-secondary">
                                        Review Posted Payroll →
                                    </a>

                                    <form method="POST"
                                          action="{{ route('payroll-periods.mark-paid', $payrollPeriod) }}"
                                          onsubmit="return confirm('Have the employees actually been paid? Confirm only if payment has been completed.');">
                                        @csrf

                                        <button type="submit"
                                                class="kp-period-btn kp-period-btn-success kp-period-btn-large">
                                            Confirm Payment &amp; Mark Paid
                                        </button>
                                    </form>
                                </div>
                            </div>

                        {{-- Posted payroll in an unexpected intermediate state --}}
                        @elseif ($runIsPosted && !in_array($status, ['approved', 'paid', 'closed'], true))
                            <div class="kp-period-panel posted">
                                <h3 class="kp-period-panel-title">
                                    Payroll has already been posted
                                </h3>

                                <p class="kp-period-panel-text">
                                    This run is finalized. Its saved figures must not be
                                    recalculated or posted again. Review the existing run and
                                    resolve the period status before continuing.
                                </p>

                                <div class="kp-period-panel-actions">
                                    <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                       class="kp-period-btn kp-period-btn-primary kp-period-btn-large">
                                        Open Posted Payroll →
                                    </a>
                                </div>
                            </div>

                        {{-- Open period with a non-posted run --}}
                        @elseif ($status === 'open' && $payrollRun)
                            <div class="kp-period-panel warning">
                                <h3 class="kp-period-panel-title">
                                    Existing payroll run found
                                </h3>

                                <p class="kp-period-panel-text">
                                    A run already exists for this period. Inspect its status
                                    before deciding whether further processing is needed.
                                    This page will not automatically create another run.
                                </p>

                                <div class="kp-period-panel-actions">
                                    <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                       class="kp-period-btn kp-period-btn-primary">
                                        Open Existing Run →
                                    </a>
                                </div>
                            </div>

                        {{-- Open period without a run --}}
                        @elseif ($status === 'open')
                            <div class="kp-period-panel">
                                <h3 class="kp-period-panel-title">
                                    Ready to process payroll
                                </h3>

                                <p class="kp-period-panel-text">
                                    Start processing to calculate employee earnings, statutory
                                    deductions, other deductions and net pay.
                                </p>

                                <form method="POST"
                                      action="{{ route('payroll-periods.process', $payrollPeriod) }}"
                                      onsubmit="return confirm('Start processing this payroll period?');">
                                    @csrf

                                    <button type="submit"
                                            class="kp-period-btn kp-period-btn-primary kp-period-btn-large">
                                        Start Payroll Processing →
                                    </button>
                                </form>
                            </div>

                        {{-- Processing --}}
                        @elseif ($status === 'processing')
                            <div class="kp-period-panel warning">
                                <h3 class="kp-period-panel-title">
                                    Processing needs attention
                                </h3>

                                <p class="kp-period-panel-text">
                                    Inspect the existing payroll run and investigate any processing
                                    issue before attempting recovery.
                                </p>

                                @if ($payrollRun)
                                    <div class="kp-period-panel-actions">
                                        <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                           class="kp-period-btn kp-period-btn-primary">
                                            Inspect Payroll Run →
                                        </a>
                                    </div>
                                @else
                                    <p class="kp-period-panel-text">
                                        No associated run was found. Review the processing error
                                        and controller logs before retrying.
                                    </p>

                                    <div class="kp-period-panel-actions">
                                        <a href="{{ route('payroll-periods.show', $payrollPeriod) }}"
                                           class="kp-period-btn kp-period-btn-secondary">
                                            Refresh Period
                                        </a>
                                    </div>

                                    <form method="POST"
                                          action="{{ route('payroll-periods.reopen', $payrollPeriod) }}"
                                          style="margin-top: 10px;"
                                          onsubmit="return confirm('Reopen this period? First verify that no payroll run is still processing.');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="kp-period-btn kp-period-btn-warning">
                                            Reopen Period
                                        </button>
                                    </form>
                                @endif
                            </div>

                        {{-- Processed --}}
                        @elseif ($status === 'processed')
                            <div class="kp-period-panel">
                                <h3 class="kp-period-panel-title">
                                    Payroll is ready for review
                                </h3>

                                <p class="kp-period-panel-text">
                                    Verify employee earnings, statutory deductions and net pay
                                    before approving this payroll.
                                </p>

                                <div class="kp-period-panel-actions">
                                    @if ($payrollRun)
                                        <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                           class="kp-period-btn kp-period-btn-secondary">
                                            Review Payroll Run
                                        </a>
                                    @endif

                                    <form method="POST"
                                          action="{{ route('payroll-periods.approve', $payrollPeriod) }}"
                                          onsubmit="return confirm('Approve this processed payroll?');">
                                        @csrf

                                        <button type="submit"
                                                class="kp-period-btn kp-period-btn-success">
                                            Approve Payroll
                                        </button>
                                    </form>
                                </div>
                            </div>

                        {{-- Approved --}}
                        @elseif ($status === 'approved')
                            <div class="kp-period-panel">
                                <h3 class="kp-period-panel-title">
                                    Payroll has been approved
                                </h3>

                                <p class="kp-period-panel-text">
                                    Mark this period as paid only after confirming that employee
                                    payments have actually been completed.
                                </p>

                                @if ($payrollRun)
                                    <div class="kp-period-panel-actions" style="margin-bottom: 10px;">
                                        <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                           class="kp-period-btn kp-period-btn-secondary">
                                            Review Payroll Run
                                        </a>
                                    </div>
                                @endif

                                <form method="POST"
                                      action="{{ route('payroll-periods.mark-paid', $payrollPeriod) }}"
                                      onsubmit="return confirm('Confirm that employee payments have actually been completed?');">
                                    @csrf

                                    <button type="submit"
                                            class="kp-period-btn kp-period-btn-success kp-period-btn-large">
                                        Mark Payroll as Paid
                                    </button>
                                </form>
                            </div>

                        {{-- Paid --}}
                        @elseif ($status === 'paid')
                            <div class="kp-period-panel">
                                <h3 class="kp-period-panel-title">
                                    Payments completed
                                </h3>

                                <p class="kp-period-panel-text">
                                    Close the period after verifying the final payroll records
                                    and employee payment details.
                                </p>

                                <form method="POST"
                                      action="{{ route('payroll-periods.close', $payrollPeriod) }}"
                                      onsubmit="return confirm('Close this payroll period? Ensure the payment and payroll records have been checked.');">
                                    @csrf

                                    <button type="submit"
                                            class="kp-period-btn kp-period-btn-primary kp-period-btn-large">
                                        Close Payroll Period
                                    </button>
                                </form>
                            </div>

                        {{-- Closed --}}
                        @elseif ($status === 'closed')
                            <div class="kp-period-panel {{ $runIsPosted ? 'posted' : 'warning' }}">
                                <h3 class="kp-period-panel-title">
                                    Payroll period is closed
                                </h3>

                                @if ($runIsPosted)
                                    <p class="kp-period-panel-text">
                                        This period is closed and its payroll run is posted.
                                        The saved payroll should remain protected. Do not reopen
                                        it from this page.
                                    </p>

                                    <div class="kp-period-panel-actions">
                                        <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                           class="kp-period-btn kp-period-btn-primary">
                                            Review Posted Payroll →
                                        </a>
                                    </div>
                                @else
                                    <p class="kp-period-panel-text">
                                        Reopen only when a controlled correction is necessary.
                                        Check the associated payroll run before making changes.
                                    </p>

                                    <form method="POST"
                                          action="{{ route('payroll-periods.reopen', $payrollPeriod) }}"
                                          onsubmit="return confirm('Reopen this payroll period for correction?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="kp-period-btn kp-period-btn-warning kp-period-btn-large">
                                            Reopen Payroll Period
                                        </button>
                                    </form>
                                @endif
                            </div>

                        {{-- Unknown status --}}
                        @else
                            <div class="kp-period-alert kp-period-alert-error">
                                <strong>!</strong>
                                <div>
                                    Unknown period status:
                                    <strong>{{ $statusLabel }}</strong>.
                                    Verify the saved status before continuing.
                                </div>
                            </div>
                        @endif

                    </div>
                </section>
            </div>

            {{-- Sidebar: workflow and reference information --}}
            <aside class="kp-period-stack">

                {{-- Workflow --}}
                <section class="kp-period-card">
                    <div class="kp-period-card-header">
                        <div>
                            <h2 class="kp-period-card-title">Payroll Workflow</h2>
                            <p class="kp-period-card-subtitle">
                                Progress through the period lifecycle.
                            </p>
                        </div>
                    </div>

                    <div class="kp-period-card-body">
                        <div class="kp-period-workflow">
                            @foreach ($workflow as $key => $step)
                                @php
                                    $stepIndex = array_search($key, $workflowKeys, true);
                                    $isCurrent = $key === $status;
                                    $isComplete = $stepIndex < $currentIndex;
                                @endphp

                                <div class="kp-period-workflow-item {{ $isCurrent ? 'current' : '' }} {{ $isComplete ? 'complete' : '' }}">
                                    <div class="kp-period-marker">
                                        {{ $isComplete ? '✓' : $stepIndex + 1 }}
                                    </div>

                                    <div class="kp-period-workflow-content">
                                        <div class="kp-period-workflow-title">
                                            {{ $step['label'] }}

                                            @if ($isCurrent)
                                                <span class="kp-period-tag">Current</span>
                                            @elseif ($isComplete)
                                                <span class="kp-period-tag">Complete</span>
                                            @endif
                                        </div>

                                        <div class="kp-period-workflow-description">
                                            {{ $step['description'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- Linked payroll run --}}
                <section class="kp-period-card">
                    <div class="kp-period-card-header">
                        <div>
                            <h2 class="kp-period-card-title">Linked Payroll Run</h2>
                            <p class="kp-period-card-subtitle">
                                Run associated with this period.
                            </p>
                        </div>
                    </div>

                    <div class="kp-period-card-body">
                        @if ($payrollRun)
                            <div class="kp-period-linked-run">
                                <div class="kp-period-linked-row">
                                    <span class="kp-period-linked-label">Run Number</span>
                                    <span class="kp-period-linked-value">
                                        {{ $payrollRun->run_number ?? ('PR-' . $payrollRun->id) }}
                                    </span>
                                </div>

                                <div class="kp-period-linked-row">
                                    <span class="kp-period-linked-label">Run Status</span>
                                    <span class="kp-period-linked-value">
                                        {{ ucfirst(str_replace('_', ' ', $runStatus ?: 'Unknown')) }}
                                    </span>
                                </div>

                                <div class="kp-period-linked-row">
                                    <span class="kp-period-linked-label">Period Status</span>
                                    <span class="kp-period-linked-value">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                            </div>

                            @if ($runIsPosted)
                                <div class="kp-period-note" style="margin-top: 11px;">
                                    <div class="kp-period-note-title">Finalized Run</div>
                                    This payroll run has been posted. Review the saved figures
                                    rather than recalculating or posting the run again.
                                </div>
                            @endif

                            <div class="kp-period-panel-actions" style="margin-top: 11px;">
                                <a href="{{ route('payroll-runs.show', $payrollRun) }}"
                                   class="kp-period-btn kp-period-btn-secondary">
                                    View Payroll Run →
                                </a>
                            </div>
                        @else
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">No Associated Run</div>
                                No non-cancelled payroll run was found for this period.
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Next-step guidance --}}
                <section class="kp-period-card">
                    <div class="kp-period-card-header">
                        <div>
                            <h2 class="kp-period-card-title">Next Step</h2>
                            <p class="kp-period-card-subtitle">
                                Guidance for the current stage.
                            </p>
                        </div>
                    </div>

                    <div class="kp-period-card-body">

                        @if ($status === 'open' && $runIsPosted)
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Confirm Payment</div>
                                Review the posted run first. If employee payments have
                                actually been completed, use Confirm Payment &amp; Mark Paid
                                in Payroll Actions. Do not process this run again.
                            </div>

                        @elseif ($status === 'approved')
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Confirm Payment</div>
                                Mark this period as paid only after employee payments
                                have actually been completed.
                            </div>

                        @elseif ($status === 'paid')
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Close Period</div>
                                Check the final payroll and payment records before closing.
                            </div>

                        @elseif ($status === 'closed')
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Period Closed</div>
                                The period is finalized. If its payroll run is posted,
                                keep the run protected and do not reopen it from this page.
                            </div>

                        @elseif ($runIsPosted)
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Review Posted Payroll</div>
                                Inspect the saved payroll run. Do not recalculate or post
                                the same run again.
                            </div>

                        @elseif ($status === 'open' && $payrollRun)
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Inspect Existing Run</div>
                                Review the existing run before attempting further processing.
                                Avoid creating a second run for the same period.
                            </div>

                        @elseif ($status === 'open')
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Process Payroll</div>
                                Start processing to calculate employee earnings, statutory
                                deductions and net pay.
                            </div>

                        @elseif ($status === 'processing')
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Check Processing</div>
                                Inspect the associated run and investigate processing issues
                                before attempting recovery.
                            </div>

                        @elseif ($status === 'processed')
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Review and Approve</div>
                                Verify payroll figures and approve only after completing
                                your review.
                            </div>

                        @else
                            <div class="kp-period-note">
                                <div class="kp-period-note-title">Review Required</div>
                                Check the period status and payroll run before proceeding.
                            </div>
                        @endif

                    </div>
                </section>

            </aside>
        </div>
    </div>
</x-app-layout>