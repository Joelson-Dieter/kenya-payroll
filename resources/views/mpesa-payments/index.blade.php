
<x-app-layout title="M-Pesa Salary Payments">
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
            --kp-surface: #ffffff;
            --kp-page: #f5f8fa;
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

        .mpesa-page,
        .mpesa-page * {
            box-sizing: border-box;
            font-size: 16px;
        }

        .mpesa-page {
            width: 100%;
            max-width: 1800px;
            margin: 0 auto;
            padding: 18px 20px 30px;
            color: var(--kp-text);
        }

        .mpesa-page h1,
        .mpesa-page h2,
        .mpesa-page h3,
        .mpesa-page p {
            margin: 0;
        }

        .mpesa-page button,
        .mpesa-page input,
        .mpesa-page select {
            font: inherit;
        }

        .mpesa-page .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 18px;
        }

        .mpesa-page .heading-copy {
            min-width: 0;
        }

        .mpesa-page .eyebrow {
            color: var(--kp-accent);
            font-weight: 700;
            margin-bottom: 5px;
        }

        .mpesa-page .page-title {
            color: var(--kp-primary-dark);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.35;
            letter-spacing: -.4px;
        }

        .mpesa-page .page-description {
            color: var(--kp-muted);
            margin-top: 6px;
            line-height: 1.6;
        }

        .mpesa-page .heading-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .mpesa-page .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            line-height: 1.4;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease, transform .18s ease;
        }

        .mpesa-page .btn:hover {
            transform: translateY(-1px);
        }

        .mpesa-page .btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .mpesa-page .btn-primary:hover {
            background: var(--kp-primary-dark);
        }

        .mpesa-page .btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .mpesa-page .btn-secondary:hover {
            background: var(--kp-primary-soft);
        }

        .mpesa-page .btn-small {
            min-height: 36px;
            padding: 7px 11px;
        }

        .mpesa-page .notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 16px;
            margin-bottom: 18px;
            background: #f0f7fa;
            border: 1px solid #cfe2e9;
            border-radius: 12px;
            line-height: 1.6;
        }

        .mpesa-page .notice-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #d7e8ee;
            border-radius: 9px;
            font-weight: 800;
        }

        .mpesa-page .notice strong {
            display: block;
            color: var(--kp-primary-dark);
            margin-bottom: 3px;
        }

        .mpesa-page .notice p {
            color: #526975;
        }

        .mpesa-page .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 13px;
        }

        .mpesa-page .section-title {
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .mpesa-page .section-description {
            color: var(--kp-muted);
            margin-top: 4px;
            line-height: 1.5;
        }

        .mpesa-page .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 23px;
        }

        .mpesa-page .stat-card {
            position: relative;
            overflow: hidden;
            min-width: 0;
            padding: 17px;
            background: linear-gradient(145deg, #fff 0%, #f9fbfc 100%);
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow);
        }

        .mpesa-page .stat-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--kp-primary);
        }

        .mpesa-page .stat-card.stat-success::after {
            background: var(--kp-success);
        }

        .mpesa-page .stat-card.stat-warning::after {
            background: #d69e19;
        }

        .mpesa-page .stat-card.stat-danger::after {
            background: var(--kp-danger);
        }

        .mpesa-page .stat-label {
            color: var(--kp-muted);
            font-weight: 600;
            line-height: 1.5;
        }

        .mpesa-page .stat-value {
            color: var(--kp-primary-dark);
            font-size: 25px;
            font-weight: 800;
            line-height: 1.35;
            margin-top: 8px;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .mpesa-page .stat-footnote {
            color: var(--kp-muted);
            margin-top: 5px;
            line-height: 1.5;
        }

        .mpesa-page .panel {
            min-width: 0;
            margin-bottom: 22px;
            overflow: hidden;
            background: var(--kp-surface);
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow);
        }

        .mpesa-page .panel-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 19px;
            background: linear-gradient(120deg, #f8fbfc 0%, #fff 100%);
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .mpesa-page .panel-body {
            padding: 18px 19px;
        }

        .mpesa-page .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .mpesa-page table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .mpesa-page thead th {
            padding: 13px 15px;
            color: #526875;
            background: #f6f9fa;
            border-bottom: 1px solid var(--kp-border);
            font-weight: 700;
            white-space: nowrap;
        }

        .mpesa-page tbody td {
            padding: 14px 15px;
            color: var(--kp-text);
            border-bottom: 1px solid var(--kp-border-soft);
            vertical-align: middle;
            line-height: 1.55;
        }

        .mpesa-page tbody tr:last-child td {
            border-bottom: 0;
        }

        .mpesa-page tbody tr:hover td {
            background: #fbfdfe;
        }

        .mpesa-page .primary-text {
            display: block;
            color: var(--kp-primary-dark);
            font-weight: 700;
        }

        .mpesa-page .secondary-text {
            display: block;
            color: var(--kp-muted);
            margin-top: 3px;
        }

        .mpesa-page .money {
            white-space: nowrap;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .mpesa-page .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 999px;
            font-weight: 700;
            white-space: nowrap;
            line-height: 1.4;
        }

        .mpesa-page .badge-pending {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
        }

        .mpesa-page .badge-processing {
            color: var(--kp-info);
            background: var(--kp-info-soft);
        }

        .mpesa-page .badge-successful {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .mpesa-page .badge-failed,
        .mpesa-page .badge-reversed {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        .mpesa-page .action-cell {
            white-space: nowrap;
        }

        .mpesa-page .filter-form {
            display: flex;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mpesa-page .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 190px;
        }

        .mpesa-page .field label {
            color: var(--kp-text);
            font-weight: 700;
        }

        .mpesa-page .control {
            width: 100%;
            min-height: 42px;
            padding: 9px 11px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbd9df;
            border-radius: 8px;
            outline: none;
        }

        .mpesa-page .control:focus {
            border-color: var(--kp-accent);
            box-shadow: 0 0 0 3px rgba(27, 113, 142, .12);
        }

        .mpesa-page .empty-state {
            padding: 34px 18px;
            text-align: center;
        }

        .mpesa-page .empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 14px;
            font-size: 22px;
            font-weight: 800;
        }

        .mpesa-page .empty-title {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .mpesa-page .empty-description {
            max-width: 580px;
            margin: 7px auto 16px;
            color: var(--kp-muted);
            line-height: 1.65;
        }

        .mpesa-page .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 18px;
            border-top: 1px solid var(--kp-border-soft);
        }

        .mpesa-page .pagination-note {
            color: var(--kp-muted);
        }

        .mpesa-page .pagination-wrap nav {
            max-width: 100%;
        }

        .mpesa-page .pagination-wrap nav > div {
            flex-wrap: wrap;
            gap: 6px;
        }

        .mpesa-page .workflow-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .mpesa-page .workflow-step {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px;
            background: #fbfdfe;
            border: 1px solid var(--kp-border-soft);
            border-radius: 10px;
        }

        .mpesa-page .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 30px;
            width: 30px;
            height: 30px;
            color: #fff;
            background: var(--kp-primary);
            border-radius: 9px;
            font-weight: 800;
        }

        .mpesa-page .step-title {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .mpesa-page .step-description {
            color: var(--kp-muted);
            margin-top: 4px;
            line-height: 1.55;
        }

        .mpesa-page .flash {
            padding: 13px 15px;
            margin-bottom: 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            line-height: 1.55;
        }

        .mpesa-page .flash-success {
            color: #17663f;
            background: #edf9f1;
            border-color: #bce5ca;
        }

        .mpesa-page .flash-error {
            color: #9f241c;
            background: #fff2f0;
            border-color: #f3c7c2;
        }

        .mpesa-page .validation-list {
            margin: 8px 0 0;
            padding-left: 22px;
        }

        @media (max-width: 1100px) {
            .mpesa-page .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .mpesa-page .workflow-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .mpesa-page {
                padding: 14px 12px 24px;
            }

            .mpesa-page .page-title {
                font-size: 22px;
            }

            .mpesa-page .page-heading {
                align-items: stretch;
            }

            .mpesa-page .heading-actions {
                width: 100%;
            }

            .mpesa-page .heading-actions .btn {
                flex: 1;
            }

            .mpesa-page .stats-grid {
                gap: 9px;
            }

            .mpesa-page .stat-card {
                padding: 13px;
            }

            .mpesa-page .stat-value {
                font-size: 21px;
            }

            .mpesa-page .panel-header,
            .mpesa-page .panel-body {
                padding: 14px;
            }

            .mpesa-page .filter-form,
            .mpesa-page .field {
                width: 100%;
                min-width: 0;
            }

            .mpesa-page .filter-form .btn {
                flex: 1;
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

        $periodLabel = function ($run) {
            $period = $run->payrollPeriod;

            if (! $period) {
                return 'Payroll period #' . ($run->payroll_period_id ?? '—');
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
                    // Use the payroll period identifier below if dates are not parseable.
                }
            }

            return 'Payroll period #' . $period->id;
        };
    @endphp

    <div class="mpesa-page">

        {{-- Page heading --}}
        <div class="page-heading">
            <div class="heading-copy">
                <div class="eyebrow">PAYROLL MANAGEMENT / PAYMENTS</div>
                <h1 class="page-title">M-Pesa Salary Payments</h1>
                <p class="page-description">
                    Prepare salary payment records, track transfer progress and reconcile payments against M-Pesa transaction references.
                </p>
            </div>

            <div class="heading-actions">
                <a href="{{ route('mpesa-payments.index') }}" class="btn btn-secondary">
                    <span aria-hidden="true">↻</span>
                    Refresh records
                </a>
            </div>
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="flash flash-success" role="status">
                <strong>Completed successfully.</strong>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="flash flash-error" role="alert">
                <strong>Action could not be completed.</strong>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error" role="alert">
                <strong>Please review the following:</strong>
                <ul class="validation-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Important process information --}}
        <div class="notice">
            <div class="notice-icon" aria-hidden="true">i</div>
            <div>
                <strong>Before preparing salary payments</strong>
                <p>
                    Only approved or posted payroll runs are eligible. Employees must have M-Pesa selected as their payment method,
                    a valid phone number, and a positive net salary. Preparation creates payment records from the approved payroll figures;
                    it does not send money to Safaricom.
                </p>
            </div>
        </div>

        {{-- Summary cards --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">All payment records</div>
                <div class="stat-value">{{ number_format($statistics['total'] ?? 0) }}</div>
                <div class="stat-footnote">Prepared payment records across payroll runs</div>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-label">Pending payments</div>
                <div class="stat-value">{{ number_format($statistics['pending'] ?? 0) }}</div>
                <div class="stat-footnote">Awaiting processing or confirmation</div>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-label">Successfully paid</div>
                <div class="stat-value">{{ number_format($statistics['successful'] ?? 0) }}</div>
                <div class="stat-footnote">
                    {{ $money($statistics['successful_amount'] ?? 0) }} transferred successfully
                </div>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-label">Failed payments</div>
                <div class="stat-value">{{ number_format($statistics['failed'] ?? 0) }}</div>
                <div class="stat-footnote">Review the failure reason before retrying</div>
            </div>
        </div>

        {{-- Additional summary --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Processing</div>
                <div class="stat-value">{{ number_format($statistics['processing'] ?? 0) }}</div>
                <div class="stat-footnote">Marked as being processed</div>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-label">Reversed</div>
                <div class="stat-value">{{ number_format($statistics['reversed'] ?? 0) }}</div>
                <div class="stat-footnote">Previously successful payments marked reversed</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Recorded M-Pesa fees</div>
                <div class="stat-value">{{ $money($statistics['fees'] ?? 0) }}</div>
                <div class="stat-footnote">Fees on successful payment records</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Approved payroll runs</div>
                <div class="stat-value">{{ number_format($runs->total()) }}</div>
                <div class="stat-footnote">Available on this page: {{ $runs->count() }}</div>
            </div>
        </div>

        {{-- Payroll runs ready for preparation --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Payroll runs ready for payment</h2>
                    <p class="section-description">
                        Open a payroll run to inspect employees and payment records, or prepare eligible payments.
                    </p>
                </div>
                <span class="badge badge-processing">{{ number_format($runs->total()) }} runs</span>
            </div>

            @if ($runs->isNotEmpty())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Payroll run</th>
                                <th>Payroll period</th>
                                <th>Run status</th>
                                <th>Payroll items</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($runs as $run)
                                <tr>
                                    <td>
                                        <span class="primary-text">
                                            Payroll Run #{{ $run->id }}
                                        </span>
                                        <span class="secondary-text">
                                            Created {{ $run->created_at?->format('d M Y') ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="primary-text">{{ $periodLabel($run) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $run->status === 'posted' ? 'badge-successful' : 'badge-processing' }}">
                                            {{ ucfirst($run->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ number_format($run->payroll_run_items_count ?? 0) }}
                                        <span class="secondary-text">Payroll items</span>
                                    </td>
                                    <td class="action-cell">
                                        <div class="heading-actions">
                                            <a href="{{ route('mpesa-payments.show', $run) }}"
                                               class="btn btn-secondary btn-small">
                                                View payments
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('mpesa-payments.prepare', $run) }}"
                                                  onsubmit="return confirm('Prepare M-Pesa payment records for eligible employees in Payroll Run #{{ $run->id }}? Existing payment records will not be duplicated. No money will be sent by this action.');">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-small">
                                                    Prepare payments
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    <span class="pagination-note">
                        Showing {{ $runs->firstItem() ?? 0 }}–{{ $runs->lastItem() ?? 0 }}
                        of {{ $runs->total() }} payroll runs
                    </span>
                    {{ $runs->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">✓</div>
                    <h3 class="empty-title">No eligible payroll runs found</h3>
                    <p class="empty-description">
                        There are currently no approved or posted payroll runs available here.
                        Complete payroll processing and approval before preparing salary payments.
                    </p>
                    <a href="{{ route('mpesa-payments.index') }}" class="btn btn-secondary">
                        Refresh payroll runs
                    </a>
                </div>
            @endif
        </section>

        {{-- Payment register --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Payment register</h2>
                    <p class="section-description">
                        Review individual employee payments, amounts, transaction references and current statuses.
                    </p>
                </div>
                <span class="badge badge-processing">
                    {{ number_format($payments->total()) }} records
                </span>
            </div>

            <div class="panel-body">
                <form method="GET"
                      action="{{ route('mpesa-payments.index') }}"
                      class="filter-form">
                    <div class="field">
                        <label for="payment-status">Filter by payment status</label>
                        <select id="payment-status" name="status" class="control">
                            <option value="">All payment statuses</option>
                            @foreach ($statusLabels as $value => $label)
                                <option value="{{ $value }}" @selected(($status ?? '') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Apply filter
                    </button>

                    @if (! empty($status))
                        <a href="{{ route('mpesa-payments.index') }}" class="btn btn-secondary">
                            Clear filter
                        </a>
                    @endif
                </form>
            </div>

            @if ($payments->isNotEmpty())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Phone number</th>
                                <th>Payroll run</th>
                                <th>Net salary</th>
                                <th>M-Pesa fee</th>
                                <th>Transfer amount</th>
                                <th>Status</th>
                                <th>Transaction reference</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                @php
                                    $paymentStatus = $payment->status;
                                    $paymentStatusLabel = $statusLabels[$paymentStatus]
                                        ?? ucfirst(str_replace('_', ' ', $paymentStatus ?? 'unknown'));

                                    $paymentStatusClass = $statusClasses[$paymentStatus]
                                        ?? 'badge-pending';
                                @endphp

                                <tr>
                                    <td>
                                        <span class="primary-text">{{ $payment->employee_name }}</span>
                                        <span class="secondary-text">
                                            {{ $payment->employee_number ?: 'No employee number' }}
                                        </span>
                                    </td>
                                    <td>{{ $payment->phone_number }}</td>
                                    <td>
                                        <a href="{{ route('mpesa-payments.show', $payment->payroll_run_id) }}"
                                           class="primary-text"
                                           style="color: var(--kp-accent); text-decoration: none;">
                                            Run #{{ $payment->payroll_run_id }}
                                        </a>
                                        <span class="secondary-text">
                                            {{ $payment->created_at?->format('d M Y') ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="money">{{ $money($payment->net_pay) }}</td>
                                    <td class="money">{{ $money($payment->fee_amount) }}</td>
                                    <td class="money">{{ $money($payment->transfer_amount) }}</td>
                                    <td>
                                        <span class="badge {{ $paymentStatusClass }}">
                                            {{ $paymentStatusLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($payment->transaction_reference)
                                            <span class="primary-text">
                                                {{ $payment->transaction_reference }}
                                            </span>
                                            @if ($payment->paid_at)
                                                <span class="secondary-text">
                                                    Paid {{ $payment->paid_at->format('d M Y, H:i') }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="secondary-text">Not recorded</span>
                                        @endif
                                    </td>
                                    <td class="action-cell">
                                        <a href="{{ route('mpesa-payments.show', $payment->payroll_run_id) }}"
                                           class="btn btn-secondary btn-small">
                                            Manage
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    <span class="pagination-note">
                        Showing {{ $payments->firstItem() ?? 0 }}–{{ $payments->lastItem() ?? 0 }}
                        of {{ $payments->total() }} payment records
                    </span>
                    {{ $payments->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">KES</div>
                    <h3 class="empty-title">
                        {{ ! empty($status) ? 'No payments match this filter' : 'No payment records yet' }}
                    </h3>
                    <p class="empty-description">
                        @if (! empty($status))
                            No payment records currently have the selected status. Clear the filter to see all records.
                        @else
                            Payment records appear here after you prepare payments from an eligible payroll run.
                            Preparation skips employees who do not meet the payment requirements and does not duplicate existing records.
                        @endif
                    </p>
                    @if (! empty($status))
                        <a href="{{ route('mpesa-payments.index') }}" class="btn btn-secondary">
                            Show all payments
                        </a>
                    @endif
                </div>
            @endif
        </section>

        {{-- Simple workflow guide --}}
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">How to use M-Pesa payments</h2>
                    <p class="section-description">
                        Follow these steps to keep salary payments traceable and correctly recorded.
                    </p>
                </div>
            </div>

            <div class="panel-body">
                <div class="workflow-grid">
                    <div class="workflow-step">
                        <div class="step-number">1</div>
                        <div>
                            <div class="step-title">Prepare payments</div>
                            <p class="step-description">
                                Choose an approved or posted payroll run. Eligible employees' saved net salaries are copied into payment records.
                            </p>
                        </div>
                    </div>

                    <div class="workflow-step">
                        <div class="step-number">2</div>
                        <div>
                            <div class="step-title">Review and process</div>
                            <p class="step-description">
                                Open the run to check phone numbers, fees and transfer amounts. Record processing and payment outcomes accurately.
                            </p>
                        </div>
                    </div>

                    <div class="workflow-step">
                        <div class="step-number">3</div>
                        <div>
                            <div class="step-title">Confirm and reconcile</div>
                            <p class="step-description">
                                Record the actual M-Pesa transaction reference for successful transfers. Verify failed or reversed payments against your records.
                            </p>
                        </div>
                    </div>
                </div>

                <p class="section-description" style="margin-top: 15px;">
                    <strong>Important:</strong> This module currently records payment activity manually.
                    It does not initiate Safaricom B2C transfers or verify transactions directly with M-Pesa.
                    Confirm each transaction against the appropriate M-Pesa record before marking it successful.
                </p>
            </div>
        </section>
    </div>
</x-app-layout>
