
<x-app-layout title="Payroll Run M-Pesa Payments">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-border-soft: #edf2f4;
            --kp-text: #243746;
            --kp-muted: #667985;
            --kp-success: #18794e;
            --kp-success-soft: #eaf7ef;
            --kp-warning: #946200;
            --kp-warning-soft: #fff6df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-info: #175cd3;
            --kp-info-soft: #eff6ff;
            --kp-shadow: 0 5px 18px rgba(13, 65, 84, .055);
        }

        .mpesa-detail,
        .mpesa-detail * {
            box-sizing: border-box;
            font-size: 16px;
        }

        .mpesa-detail {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 18px 20px 30px;
            color: var(--kp-text);
        }

        .mpesa-detail h1,
        .mpesa-detail h2,
        .mpesa-detail h3,
        .mpesa-detail p {
            margin: 0;
        }

        .mpesa-detail button,
        .mpesa-detail input,
        .mpesa-detail select,
        .mpesa-detail textarea {
            font: inherit;
        }

        .mpesa-detail .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 18px;
        }

        .mpesa-detail .eyebrow {
            margin-bottom: 5px;
            color: var(--kp-accent);
            font-weight: 700;
        }

        .mpesa-detail .page-title {
            color: var(--kp-primary-dark);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.35;
            letter-spacing: -.35px;
        }

        .mpesa-detail .page-description {
            margin-top: 6px;
            color: var(--kp-muted);
            line-height: 1.6;
        }

        .mpesa-detail .heading-actions,
        .mpesa-detail .action-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .mpesa-detail .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            min-height: 41px;
            padding: 9px 13px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-weight: 700;
            line-height: 1.4;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease;
        }

        .mpesa-detail .btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .mpesa-detail .btn-primary:hover {
            background: var(--kp-primary-dark);
        }

        .mpesa-detail .btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .mpesa-detail .btn-secondary:hover {
            background: var(--kp-primary-soft);
        }

        .mpesa-detail .btn-success {
            color: #fff;
            background: var(--kp-success);
            border-color: var(--kp-success);
        }

        .mpesa-detail .btn-danger {
            color: var(--kp-danger);
            background: #fff;
            border-color: #edc8c4;
        }

        .mpesa-detail .btn-small {
            min-height: 36px;
            padding: 7px 10px;
        }

        .mpesa-detail .notice,
        .mpesa-detail .flash {
            padding: 13px 15px;
            margin-bottom: 16px;
            border-radius: 10px;
            line-height: 1.6;
        }

        .mpesa-detail .notice {
            color: #385969;
            background: #f0f7fa;
            border: 1px solid #cfe2e9;
        }

        .mpesa-detail .flash-success {
            color: #17663f;
            background: #edf9f1;
            border: 1px solid #bce5ca;
        }

        .mpesa-detail .flash-error {
            color: #9f241c;
            background: #fff2f0;
            border: 1px solid #f3c7c2;
        }

        .mpesa-detail .validation-list {
            margin: 7px 0 0;
            padding-left: 22px;
        }

        /* Light payroll-run banner */
        .mpesa-detail .run-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 19px;
            margin-bottom: 19px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            box-shadow: var(--kp-shadow);
        }

        .mpesa-detail .run-banner .eyebrow {
            color: var(--kp-accent);
        }

        .mpesa-detail .run-banner .page-title {
            color: var(--kp-primary-dark);
        }

        .mpesa-detail .run-banner .page-description {
            color: var(--kp-muted);
        }

        .mpesa-detail .run-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 22px;
            margin-top: 12px;
        }

        .mpesa-detail .run-meta-item {
            color: var(--kp-muted);
            line-height: 1.6;
        }

        .mpesa-detail .run-meta-item strong {
            display: block;
            color: var(--kp-primary-dark);
        }

        .mpesa-detail .run-status {
            display: inline-flex;
            align-items: center;
            padding: 6px 11px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid var(--kp-border);
            border-radius: 999px;
            font-weight: 700;
        }

        .mpesa-detail .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }

        .mpesa-detail .stat-card {
            position: relative;
            overflow: hidden;
            padding: 16px;
            background: linear-gradient(145deg, #fff, #f9fbfc);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow);
        }

        .mpesa-detail .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--kp-primary);
        }

        .mpesa-detail .stat-card.success::before {
            background: var(--kp-success);
        }

        .mpesa-detail .stat-card.warning::before {
            background: #d69e19;
        }

        .mpesa-detail .stat-card.danger::before {
            background: var(--kp-danger);
        }

        .mpesa-detail .stat-label {
            color: var(--kp-muted);
            font-weight: 600;
            line-height: 1.5;
        }

        .mpesa-detail .stat-value {
            margin-top: 7px;
            color: var(--kp-primary-dark);
            font-size: 23px;
            font-weight: 800;
            line-height: 1.4;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .mpesa-detail .stat-footnote {
            margin-top: 4px;
            color: var(--kp-muted);
            line-height: 1.5;
        }

        .mpesa-detail .panel {
            margin-bottom: 21px;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow);
        }

        .mpesa-detail .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            padding: 17px 19px;
            background: linear-gradient(120deg, #f8fbfc, #fff);
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .mpesa-detail .panel-body {
            padding: 18px 19px;
        }

        .mpesa-detail .section-title {
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .mpesa-detail .section-description {
            margin-top: 5px;
            color: var(--kp-muted);
            line-height: 1.6;
        }

        .mpesa-detail .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 999px;
            font-weight: 700;
            line-height: 1.4;
            white-space: nowrap;
        }

        .mpesa-detail .badge-pending {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
        }

        .mpesa-detail .badge-processing {
            color: var(--kp-info);
            background: var(--kp-info-soft);
        }

        .mpesa-detail .badge-successful {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .mpesa-detail .badge-failed,
        .mpesa-detail .badge-reversed {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        .mpesa-detail .badge-neutral {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .mpesa-detail .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .mpesa-detail table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .mpesa-detail thead th {
            padding: 12px 13px;
            color: #526875;
            background: #f6f9fa;
            border-bottom: 1px solid var(--kp-border);
            font-weight: 700;
            white-space: nowrap;
        }

        .mpesa-detail tbody td {
            padding: 13px;
            border-bottom: 1px solid var(--kp-border-soft);
            vertical-align: top;
            line-height: 1.55;
        }

        .mpesa-detail tbody tr:last-child td {
            border-bottom: 0;
        }

        .mpesa-detail tbody tr:hover td {
            background: #fbfdfe;
        }

        .mpesa-detail .primary-text {
            display: block;
            color: var(--kp-primary-dark);
            font-weight: 700;
        }

        .mpesa-detail .secondary-text {
            display: block;
            margin-top: 3px;
            color: var(--kp-muted);
            overflow-wrap: anywhere;
        }

        .mpesa-detail .money {
            font-weight: 700;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .mpesa-detail .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .mpesa-detail .field label {
            color: var(--kp-text);
            font-weight: 700;
        }

        .mpesa-detail .control {
            width: 100%;
            min-height: 42px;
            padding: 9px 11px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbd9df;
            border-radius: 8px;
            outline: none;
        }

        .mpesa-detail .control:focus {
            border-color: var(--kp-accent);
            box-shadow: 0 0 0 3px rgba(27, 113, 142, .12);
        }

        .mpesa-detail .field-help {
            color: var(--kp-muted);
            line-height: 1.5;
        }

        .mpesa-detail .payment-card {
            min-width: 0;
            padding: 16px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
        }

        .mpesa-detail .payment-card + .payment-card {
            margin-top: 12px;
        }

        .mpesa-detail .payment-card-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 15px;
        }

        .mpesa-detail .payment-fields {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .mpesa-detail .payment-actions {
            display: flex;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 13px;
        }

        .mpesa-detail .action-form {
            display: flex;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 8px;
        }

        .mpesa-detail .action-form .field {
            min-width: 210px;
            flex: 1 1 210px;
        }

        .mpesa-detail .action-form .field-wide {
            min-width: 260px;
            flex: 2 1 260px;
        }

        .mpesa-detail .payment-divider {
            margin: 16px 0;
            border: 0;
            border-top: 1px solid var(--kp-border-soft);
        }

        .mpesa-detail .payment-card .details-title {
            margin-bottom: 10px;
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .mpesa-detail .empty-state {
            padding: 32px 18px;
            text-align: center;
        }

        .mpesa-detail .empty-title {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .mpesa-detail .empty-description {
            max-width: 650px;
            margin: 7px auto 15px;
            color: var(--kp-muted);
            line-height: 1.65;
        }

        .mpesa-detail .list-clean {
            margin: 9px 0 0;
            padding-left: 22px;
            color: var(--kp-muted);
            line-height: 1.75;
        }

        .mpesa-detail .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .mpesa-detail .info-item {
            padding: 13px;
            background: #f8fbfc;
            border: 1px solid var(--kp-border-soft);
            border-radius: 9px;
        }

        .mpesa-detail .info-label {
            color: var(--kp-muted);
            margin-bottom: 5px;
        }

        .mpesa-detail .info-value {
            color: var(--kp-primary-dark);
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .mpesa-detail .small-note {
            margin-top: 10px;
            color: var(--kp-muted);
            line-height: 1.6;
        }

        @media (max-width: 1200px) {
            .mpesa-detail .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .mpesa-detail .payment-fields {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .mpesa-detail .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .mpesa-detail {
                padding: 14px 12px 24px;
            }

            .mpesa-detail .page-title {
                font-size: 22px;
            }

            .mpesa-detail .heading-actions,
            .mpesa-detail .heading-actions .btn {
                width: 100%;
            }

            .mpesa-detail .run-banner,
            .mpesa-detail .panel-header,
            .mpesa-detail .panel-body {
                padding: 14px;
            }

            .mpesa-detail .stats-grid {
                gap: 9px;
            }

            .mpesa-detail .stat-card {
                padding: 12px;
            }

            .mpesa-detail .stat-value {
                font-size: 20px;
            }

            .mpesa-detail .payment-fields,
            .mpesa-detail .info-grid {
                grid-template-columns: 1fr;
            }

            .mpesa-detail .payment-actions,
            .mpesa-detail .payment-actions .btn,
            .mpesa-detail .action-form,
            .mpesa-detail .action-form .btn {
                width: 100%;
            }

            .mpesa-detail .action-form .field,
            .mpesa-detail .action-form .field-wide {
                min-width: 100%;
            }
        }
    </style>

    @php
        $money = fn ($amount) => 'KES ' . number_format((float) ($amount ?? 0), 2);

        $statusLabels = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'successful' => 'Successful',
            'failed' => 'Failed',
            'reversed' => 'Reversed',
        ];

        $statusClasses = [
            'pending' => 'badge-pending',
            'processing' => 'badge-processing',
            'successful' => 'badge-successful',
            'failed' => 'badge-failed',
            'reversed' => 'badge-reversed',
        ];

        $runPeriod = $payrollRun->payrollPeriod;

        $periodLabel = function ($period) {
            if (! $period) {
                return 'Not linked';
            }

            foreach (['name', 'period_name', 'title', 'label'] as $field) {
                if (filled(data_get($period, $field))) {
                    return data_get($period, $field);
                }
            }

            $start = data_get($period, 'start_date')
                ?? data_get($period, 'period_start')
                ?? data_get($period, 'start');

            $end = data_get($period, 'end_date')
                ?? data_get($period, 'period_end')
                ?? data_get($period, 'end');

            if ($start && $end) {
                try {
                    return \Illuminate\Support\Carbon::parse($start)->format('d M Y')
                        . ' – ' .
                        \Illuminate\Support\Carbon::parse($end)->format('d M Y');
                } catch (\Throwable $e) {
                    // Fall back to the period identifier.
                }
            }

            return 'Payroll period #' . $period->id;
        };

        $itemCount = $items->count();

        $eligibleItems = $items->filter(function ($item) {
            return $item->isPayable()
                && in_array($item->status, [
                    \App\Models\PayrollRunItem::STATUS_APPROVED,
                    \App\Models\PayrollRunItem::STATUS_POSTED,
                ], true)
                && $item->employee
                && $item->employee->payment_method === 'mpesa'
                && trim((string) ($item->employee->mpesa_phone ?: $item->employee->phone)) !== ''
                && (float) $item->net_pay > 0;
        })->count();

        $paymentCount = $payments->count();
        $totalNetPay = (float) $payments->sum('net_pay');
        $totalTransfer = (float) $payments->sum('transfer_amount');
        $totalFees = (float) $payments->sum('fee_amount');

        $successfulCount = $payments->where('status', 'successful')->count();
        $pendingCount = $payments->where('status', 'pending')->count();
        $processingCount = $payments->where('status', 'processing')->count();
        $failedCount = $payments->where('status', 'failed')->count();
        $reversedCount = $payments->where('status', 'reversed')->count();

        $successfulAmount = (float) $payments
            ->where('status', 'successful')
            ->sum('transfer_amount');

        $successfulFees = (float) $payments
            ->where('status', 'successful')
            ->sum('fee_amount');

        $runCanPrepare = in_array($payrollRun->status, [
            \App\Models\PayrollRun::STATUS_APPROVED,
            \App\Models\PayrollRun::STATUS_POSTED,
        ], true);

        $hasPayments = $payments->isNotEmpty();
    @endphp

    <div class="mpesa-detail">

        {{-- Page heading --}}
        <div class="page-heading">
            <div>
                <div class="eyebrow">PAYROLL MANAGEMENT / M-PESA PAYMENTS</div>
                <h1 class="page-title">Manage Salary Payments</h1>
                <p class="page-description">
                    Review employee payment details and record transfer outcomes for this payroll run.
                </p>
            </div>

            <div class="heading-actions">
                <a href="{{ route('mpesa-payments.index') }}" class="btn btn-secondary">
                    &larr; All M-Pesa payments
                </a>
            </div>
        </div>

        {{-- Feedback messages --}}
        @if (session('success'))
            <div class="flash flash-success" role="status">
                <strong>Success:</strong> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="flash flash-error" role="alert">
                <strong>Error:</strong> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error" role="alert">
                <strong>Please correct the following issues:</strong>
                <ul class="validation-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Payroll run banner --}}
        <section class="run-banner">
            <div>
                <div class="eyebrow">PAYROLL RUN #{{ $payrollRun->id }}</div>
                <h1 class="page-title">Salary Payment Details</h1>
                <p class="page-description">
                    {{ $periodLabel($runPeriod) }}
                </p>

                <div class="run-meta">
                    <div class="run-meta-item">
                        <strong>Payroll run status</strong>
                        {{ ucfirst(str_replace('_', ' ', $payrollRun->status)) }}
                    </div>

                    <div class="run-meta-item">
                        <strong>Payroll items</strong>
                        {{ number_format($itemCount) }}
                    </div>

                    <div class="run-meta-item">
                        <strong>Payment records</strong>
                        {{ number_format($paymentCount) }}
                    </div>

                    <div class="run-meta-item">
                        <strong>Created on</strong>
                        {{ $payrollRun->created_at?->format('d M Y') ?? '—' }}
                    </div>
                </div>
            </div>

            <div class="heading-actions">
                <span class="run-status">
                    {{ ucfirst(str_replace('_', ' ', $payrollRun->status)) }}
                </span>

                @if ($runCanPrepare)
                    <form method="POST"
                          action="{{ route('mpesa-payments.prepare', $payrollRun) }}"
                          onsubmit="return confirm('Prepare payment records for eligible employees in Payroll Run #{{ $payrollRun->id }}? Existing records will be skipped. This action does not send money.');">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            Prepare eligible payments
                        </button>
                    </form>
                @endif
            </div>
        </section>

        <div class="notice">
            <strong>Important:</strong>
            Preparation creates local payment records only. Before marking a payment successful, confirm the transfer against the M-Pesa transaction record and enter the actual transaction reference.
        </div>

        {{-- Statistics --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Payment records</div>
                <div class="stat-value">{{ number_format($paymentCount) }}</div>
                <div class="stat-footnote">Recorded for this payroll run</div>
            </div>

            <div class="stat-card success">
                <div class="stat-label">Successful payments</div>
                <div class="stat-value">{{ number_format($successfulCount) }}</div>
                <div class="stat-footnote">{{ $money($successfulAmount) }} transferred</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-label">Pending / processing</div>
                <div class="stat-value">{{ number_format($pendingCount + $processingCount) }}</div>
                <div class="stat-footnote">
                    {{ $pendingCount }} pending · {{ $processingCount }} processing
                </div>
            </div>

            <div class="stat-card danger">
                <div class="stat-label">Failed / reversed</div>
                <div class="stat-value">{{ number_format($failedCount + $reversedCount) }}</div>
                <div class="stat-footnote">
                    {{ $failedCount }} failed · {{ $reversedCount }} reversed
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Recorded net salaries</div>
                <div class="stat-value">{{ $money($totalNetPay) }}</div>
                <div class="stat-footnote">Net pay copied from payroll items</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Transfer amounts</div>
                <div class="stat-value">{{ $money($totalTransfer) }}</div>
                <div class="stat-footnote">Across all payment records</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Recorded fees</div>
                <div class="stat-value">{{ $money($totalFees) }}</div>
                <div class="stat-footnote">Fees recorded on all payment records</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Eligible payroll items</div>
                <div class="stat-value">{{ number_format($eligibleItems) }}</div>
                <div class="stat-footnote">Based on current employee and item details</div>
            </div>
        </div>

        {{-- Employee payment register --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Employee payment register</h2>
                    <p class="section-description">
                        Each payment is linked to one payroll item. Use the actions below to manage the payment record and capture its outcome.
                    </p>
                </div>

                <span class="badge badge-neutral">
                    {{ number_format($paymentCount) }} records
                </span>
            </div>

            @if ($hasPayments)
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Phone number</th>
                                <th>Net salary</th>
                                <th>Fee</th>
                                <th>Transfer amount</th>
                                <th>Status</th>
                                <th>Transaction reference</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($payments as $payment)
                                @php
                                    $label = $statusLabels[$payment->status]
                                        ?? ucfirst(str_replace('_', ' ', $payment->status ?? 'unknown'));

                                    $badgeClass = $statusClasses[$payment->status]
                                        ?? 'badge-neutral';
                                @endphp

                                <tr>
                                    <td>
                                        <span class="primary-text">{{ $payment->employee_name }}</span>
                                        <span class="secondary-text">
                                            {{ $payment->employee_number ?: 'No employee number' }}
                                        </span>
                                    </td>

                                    <td>{{ $payment->phone_number }}</td>

                                    <td class="money">{{ $money($payment->net_pay) }}</td>

                                    <td>
                                        <span class="money">{{ $money($payment->fee_amount) }}</span>
                                        <span class="secondary-text">
                                            {{ ucfirst($payment->fee_payer) }} pays
                                        </span>
                                    </td>

                                    <td class="money">{{ $money($payment->transfer_amount) }}</td>

                                    <td>
                                        <span class="badge {{ $badgeClass }}">{{ $label }}</span>

                                        @if ($payment->paid_at)
                                            <span class="secondary-text">
                                                {{ $payment->paid_at->format('d M Y, H:i') }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($payment->transaction_reference)
                                            <span class="primary-text">
                                                {{ $payment->transaction_reference }}
                                            </span>
                                        @else
                                            <span class="secondary-text">Not recorded</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <h3 class="empty-title">No payment records have been prepared</h3>

                    <p class="empty-description">
                        @if ($runCanPrepare)
                            Select “Prepare eligible payments” above to create records for employees who meet the payment requirements.
                            Existing records are not duplicated.
                        @else
                            This payroll run is not approved or posted. Approve or post it before preparing M-Pesa payments.
                        @endif
                    </p>

                    @if ($runCanPrepare)
                        <form method="POST"
                              action="{{ route('mpesa-payments.prepare', $payrollRun) }}"
                              onsubmit="return confirm('Prepare payment records for eligible employees? No money will be sent.');">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                Prepare eligible payments
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </section>

        {{-- Detailed payment management --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Manage individual payments</h2>
                    <p class="section-description">
                        Edit pending or failed payment details, then record processing, success, failure or reversal as appropriate.
                    </p>
                </div>
            </div>

            <div class="panel-body">
                @if ($hasPayments)
                    @foreach ($payments as $payment)
                        @php
                            $paymentStatus = $payment->status;

                            $paymentLabel = $statusLabels[$paymentStatus]
                                ?? ucfirst(str_replace('_', ' ', $paymentStatus ?? 'unknown'));

                            $paymentBadge = $statusClasses[$paymentStatus]
                                ?? 'badge-neutral';

                            $canEdit = in_array($paymentStatus, ['pending', 'failed'], true);
                            $canProcess = in_array($paymentStatus, ['pending', 'failed'], true);
                            $canSucceed = in_array($paymentStatus, ['pending', 'processing'], true);
                            $canFail = in_array($paymentStatus, ['pending', 'processing'], true);
                            $canReverse = $paymentStatus === 'successful';
                        @endphp

                        <article class="payment-card">
                            <div class="payment-card-heading">
                                <div>
                                    <span class="primary-text">{{ $payment->employee_name }}</span>
                                    <span class="secondary-text">
                                        {{ $payment->employee_number ?: 'No employee number' }}
                                        · Payment #{{ $payment->id }}
                                    </span>
                                </div>

                                <span class="badge {{ $paymentBadge }}">
                                    {{ $paymentLabel }}
                                </span>
                            </div>

                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-label">Net salary</div>
                                    <div class="info-value">{{ $money($payment->net_pay) }}</div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">M-Pesa fee</div>
                                    <div class="info-value">{{ $money($payment->fee_amount) }}</div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Employee transfer</div>
                                    <div class="info-value">{{ $money($payment->transfer_amount) }}</div>
                                </div>
                            </div>

                            {{-- Edit payment details --}}
                            @if ($canEdit)
                                <hr class="payment-divider">

                                <div class="details-title">Edit payment details</div>

                                <p class="section-description">
                                    Check the employee's phone number and confirm the fee arrangement before processing.
                                </p>

                                <form method="POST"
                                      action="{{ route('mpesa-payments.update', $payment) }}"
                                      style="margin-top: 13px;">
                                    @csrf
                                    @method('PATCH')

                                    <div class="payment-fields">
                                        <div class="field">
                                            <label for="phone-{{ $payment->id }}">M-Pesa phone number</label>
                                            <input id="phone-{{ $payment->id }}"
                                                   class="control"
                                                   type="text"
                                                   name="phone_number"
                                                   value="{{ old('phone_number', $payment->phone_number) }}"
                                                   placeholder="e.g. 0712345678"
                                                   maxlength="30"
                                                   required>
                                            <span class="field-help">Confirm the number belongs to the employee.</span>
                                        </div>

                                        <div class="field">
                                            <label for="fee-{{ $payment->id }}">Transaction fee (KES)</label>
                                            <input id="fee-{{ $payment->id }}"
                                                   class="control"
                                                   type="number"
                                                   name="fee_amount"
                                                   value="{{ old('fee_amount', $payment->fee_amount) }}"
                                                   min="0"
                                                   max="100000"
                                                   step="0.01"
                                                   required>
                                            <span class="field-help">Enter the actual or agreed fee.</span>
                                        </div>

                                        <div class="field">
                                            <label for="fee-payer-{{ $payment->id }}">Who pays the fee?</label>
                                            <select id="fee-payer-{{ $payment->id }}"
                                                    class="control"
                                                    name="fee_payer"
                                                    required>
                                                <option value="employer"
                                                    @selected(old('fee_payer', $payment->fee_payer) === 'employer')>
                                                    Employer pays
                                                </option>

                                                <option value="employee"
                                                    @selected(old('fee_payer', $payment->fee_payer) === 'employee')>
                                                    Employee pays
                                                </option>
                                            </select>
                                            <span class="field-help">Employee-borne fees reduce the transfer amount.</span>
                                        </div>

                                        <div class="field">
                                            <label for="notes-{{ $payment->id }}">Notes (optional)</label>
                                            <input id="notes-{{ $payment->id }}"
                                                   class="control"
                                                   type="text"
                                                   name="notes"
                                                   value="{{ old('notes', $payment->notes) }}"
                                                   maxlength="2000"
                                                   placeholder="Add payment notes">
                                            <span class="field-help">Keep useful reconciliation details.</span>
                                        </div>
                                    </div>

                                    <div class="payment-actions">
                                        <button type="submit" class="btn btn-primary">
                                            Save payment details
                                        </button>
                                    </div>
                                </form>
                            @endif

                            <hr class="payment-divider">

                            <div class="details-title">Record payment outcome</div>

                            {{-- Mark processing --}}
                            @if ($canProcess)
                                <form method="POST"
                                      action="{{ route('mpesa-payments.processing', $payment) }}"
                                      class="payment-actions"
                                      onsubmit="return confirm('Mark this payment as processing? Confirm that the payment is being handled before continuing.');">
                                    @csrf

                                    <button type="submit" class="btn btn-secondary">
                                        Mark as processing
                                    </button>
                                </form>
                            @endif

                            {{-- Record successful payment --}}
                            @if ($canSucceed)
                                <form method="POST"
                                      action="{{ route('mpesa-payments.successful', $payment) }}"
                                      class="action-form"
                                      style="margin-top: 12px;"
                                      onsubmit="return confirm('Confirm that KES {{ number_format((float) $payment->transfer_amount, 2) }} was successfully transferred to {{ $payment->employee_name }}. Only continue with a verified M-Pesa transaction reference.');">
                                    @csrf

                                    <div class="field field-wide">
                                        <label for="reference-{{ $payment->id }}">M-Pesa transaction reference</label>
                                        <input id="reference-{{ $payment->id }}"
                                               class="control"
                                               type="text"
                                               name="transaction_reference"
                                               value="{{ old('transaction_reference') }}"
                                               maxlength="100"
                                               placeholder="Enter the actual M-Pesa reference"
                                               required>
                                        <span class="field-help">Required. Use the reference shown in the M-Pesa confirmation.</span>
                                    </div>

                                    <div class="field">
                                        <label for="paid-at-{{ $payment->id }}">Payment date and time (optional)</label>
                                        <input id="paid-at-{{ $payment->id }}"
                                               class="control"
                                               type="datetime-local"
                                               name="paid_at"
                                               value="{{ old('paid_at') }}">
                                        <span class="field-help">Leave blank to record the current time.</span>
                                    </div>

                                    <button type="submit" class="btn btn-success">
                                        Record successful payment
                                    </button>
                                </form>
                            @endif

                            {{-- Record failed payment --}}
                            @if ($canFail)
                                <form method="POST"
                                      action="{{ route('mpesa-payments.failed', $payment) }}"
                                      class="action-form"
                                      style="margin-top: 12px;"
                                      onsubmit="return confirm('Mark this payment as failed? Provide the actual failure reason.');">
                                    @csrf

                                    <div class="field field-wide">
                                        <label for="failure-{{ $payment->id }}">Failure reason</label>
                                        <input id="failure-{{ $payment->id }}"
                                               class="control"
                                               type="text"
                                               name="failure_reason"
                                               value="{{ old('failure_reason') }}"
                                               maxlength="2000"
                                               placeholder="Explain why the transfer failed"
                                               required>
                                    </div>

                                    <button type="submit" class="btn btn-danger">
                                        Record failed payment
                                    </button>
                                </form>
                            @endif

                            {{-- Record reversal --}}
                            @if ($canReverse)
                                <form method="POST"
                                      action="{{ route('mpesa-payments.reverse', $payment) }}"
                                      class="action-form"
                                      style="margin-top: 12px;"
                                      onsubmit="return confirm('Mark this payment as reversed? Verify that the reversal actually occurred before continuing.');">
                                    @csrf

                                    <div class="field field-wide">
                                        <label for="reversal-{{ $payment->id }}">Reason for reversal</label>
                                        <input id="reversal-{{ $payment->id }}"
                                               class="control"
                                               type="text"
                                               name="reversal_reason"
                                               value="{{ old('reversal_reason') }}"
                                               maxlength="2000"
                                               placeholder="Explain the confirmed reversal"
                                               required>
                                    </div>

                                    <button type="submit" class="btn btn-danger">
                                        Record reversal
                                    </button>
                                </form>
                            @endif

                            @if (! $canEdit && ! $canProcess && ! $canSucceed && ! $canFail && ! $canReverse)
                                <p class="small-note">
                                    No status-changing action is available for this payment in its current state.
                                </p>
                            @endif

                            {{-- Transaction and audit details --}}
                            <hr class="payment-divider">

                            <div class="details-title">Payment history details</div>

                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-label">Initiated at</div>
                                    <div class="info-value">
                                        {{ $payment->initiated_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Paid at</div>
                                    <div class="info-value">
                                        {{ $payment->paid_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Failed at</div>
                                    <div class="info-value">
                                        {{ $payment->failed_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                                    </div>
                                </div>

                                @if ($payment->reversed_at)
                                    <div class="info-item">
                                        <div class="info-label">Reversed at</div>
                                        <div class="info-value">
                                            {{ $payment->reversed_at->format('d M Y, H:i') }}
                                        </div>
                                    </div>
                                @endif

                                @if ($payment->failure_reason)
                                    <div class="info-item">
                                        <div class="info-label">Failure reason</div>
                                        <div class="info-value">{{ $payment->failure_reason }}</div>
                                    </div>
                                @endif

                                @if ($payment->notes)
                                    <div class="info-item">
                                        <div class="info-label">Notes</div>
                                        <div class="info-value" style="white-space: pre-line;">{{ $payment->notes }}</div>
                                    </div>
                                @endif
                            </div>

                            @if ($payment->payslip)
                                <p class="small-note">
                                    Linked payslip: #{{ $payment->payslip->id }}

                                    @if ($payment->payslip->payment_reference)
                                        · Payslip payment reference: {{ $payment->payslip->payment_reference }}
                                    @endif
                                </p>
                            @endif
                        </article>
                    @endforeach
                @else
                    <div class="empty-state">
                        <h3 class="empty-title">There are no payment records to manage</h3>
                        <p class="empty-description">
                            Prepare eligible payments to create employee payment records. The system will skip employees who do not meet the eligibility requirements.
                        </p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Eligibility guide --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Payment eligibility and status guide</h2>
                    <p class="section-description">
                        Use this checklist when investigating skipped payments or outstanding transactions.
                    </p>
                </div>
            </div>

            <div class="panel-body">
                <h3 class="section-title" style="font-size: 16px;">
                    For a payment to be prepared
                </h3>

                <ul class="list-clean">
                    <li>The payroll run must be approved or posted.</li>
                    <li>The payroll item must be approved or posted and marked payable.</li>
                    <li>The employee's payment method must be M-Pesa.</li>
                    <li>The employee must have a phone number recorded in the M-Pesa phone field or general phone field.</li>
                    <li>The saved net salary must be greater than zero.</li>
                    <li>A payment record must not already exist for that payroll item.</li>
                </ul>

                <hr class="payment-divider">

                <h3 class="section-title" style="font-size: 16px;">
                    What each status means
                </h3>

                <ul class="list-clean">
                    <li><strong>Pending:</strong> A payment record exists but processing has not been recorded.</li>
                    <li><strong>Processing:</strong> The payment has been marked as being handled; this does not confirm a successful transfer.</li>
                    <li><strong>Successful:</strong> The payment is recorded as successful with a transaction reference.</li>
                    <li><strong>Failed:</strong> The transfer is recorded as failed with a reason; eligible failed records can be edited and retried.</li>
                    <li><strong>Reversed:</strong> A previously successful payment has been marked as reversed. Verify the reversal against the M-Pesa statement.</li>
                </ul>

                <p class="small-note">
                    <strong>Reconciliation reminder:</strong>
                    This page records payment information locally. It does not initiate a Safaricom transfer or independently verify a transaction. The transaction reference, fee and payment outcome should be checked against the actual M-Pesa records.
                </p>
            </div>
        </section>
    </div>
</x-app-layout>
