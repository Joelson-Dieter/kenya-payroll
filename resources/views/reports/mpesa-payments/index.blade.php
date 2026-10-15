```blade
<x-app-layout title="M-Pesa Payments Report">
    @php
        $money = fn ($amount) => 'KES ' . number_format((float) $amount, 2);

        $statusClasses = [
            'successful' => 'mp-status-successful',
            'pending' => 'mp-status-pending',
            'processing' => 'mp-status-processing',
            'failed' => 'mp-status-failed',
            'reversed' => 'mp-status-reversed',
        ];
    @endphp

    <style>
        :root {
            --mp-primary: #0d4154;
            --mp-primary-dark: #092f3d;
            --mp-soft: #eaf3f6;
            --mp-border: #dce6ea;
            --mp-muted: #647782;
            --mp-bg: #f5f8fa;

            --mp-teal: #087e8b;
            --mp-green: #198754;
            --mp-amber: #b77900;
            --mp-red: #c0392b;
            --mp-blue: #2864c5;
            --mp-purple: #7651b5;
        }

        .mp-report {
            width: 100%;
            padding: 20px;
            color: #243640;
            font-size: 16px;
        }

        .mp-report * {
            box-sizing: border-box;
        }

        .mp-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }

        .mp-heading h1 {
            margin: 0;
            color: var(--mp-primary);
            font-size: 25px;
            font-weight: 750;
            letter-spacing: -.4px;
        }

        .mp-heading p {
            margin: 6px 0 0;
            color: var(--mp-muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .mp-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .mp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 41px;
            padding: 10px 15px;
            border: 1px solid var(--mp-border);
            border-radius: 9px;
            background: #fff;
            color: var(--mp-primary);
            font-size: 15px;
            font-weight: 650;
            text-decoration: none;
            cursor: pointer;
            transition: background .18s ease, box-shadow .18s ease,
                        transform .18s ease;
        }

        .mp-btn:hover {
            background: #f4f9fb;
            box-shadow: 0 3px 9px rgba(13, 65, 84, .08);
            transform: translateY(-1px);
        }

        .mp-btn-primary {
            border-color: var(--mp-primary);
            background: var(--mp-primary);
            color: #fff;
        }

        .mp-btn-primary:hover {
            border-color: var(--mp-primary-dark);
            background: var(--mp-primary-dark);
            color: #fff;
        }

        /* Summary cards */

        .mp-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .mp-stat {
            --stat-color: var(--mp-primary);
            --stat-soft: #eaf3f6;

            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 19px 19px 17px;
            border: 1px solid var(--mp-border);
            border-top: 3px solid var(--stat-color);
            border-radius: 14px;
            background: linear-gradient(145deg, #fff 0%, var(--stat-soft) 180%);
            box-shadow: 0 4px 14px rgba(13, 65, 84, .055);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .mp-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(13, 65, 84, .10);
        }

        .mp-stat::after {
            position: absolute;
            right: -23px;
            bottom: -35px;
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: var(--stat-color);
            content: "";
            opacity: .055;
            pointer-events: none;
        }

        .mp-stat-net {
            --stat-color: #087e8b;
            --stat-soft: #e5f6f7;
        }

        .mp-stat-success {
            --stat-color: #198754;
            --stat-soft: #e7f7ed;
        }

        .mp-stat-pending {
            --stat-color: #b77900;
            --stat-soft: #fff5dc;
        }

        .mp-stat-failed {
            --stat-color: #c0392b;
            --stat-soft: #fff0ed;
        }

        .mp-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .mp-stat-label {
            color: #506570;
            font-size: 14px;
            font-weight: 650;
            line-height: 1.45;
        }

        .mp-stat-icon {
            display: inline-flex;
            flex: 0 0 39px;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            border: 1px solid color-mix(in srgb, var(--stat-color) 15%, white);
            border-radius: 11px;
            background: var(--stat-soft);
            color: var(--stat-color);
            font-size: 20px;
            font-weight: 800;
        }

        .mp-stat-value {
            position: relative;
            z-index: 1;
            margin-top: 2px;
            color: var(--stat-color);
            font-size: clamp(19px, 1.65vw, 25px);
            font-weight: 800;
            line-height: 1.35;
            letter-spacing: -.5px;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .mp-stat-note {
            position: relative;
            z-index: 1;
            margin-top: 8px;
            color: var(--mp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .mp-stat-note strong {
            color: var(--stat-color);
            font-weight: 750;
        }

        /* Panels */

        .mp-panel {
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid var(--mp-border);
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 4px 14px rgba(13, 65, 84, .045);
        }

        .mp-panel-title {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 19px;
            border-bottom: 1px solid var(--mp-border);
            background: linear-gradient(100deg, #f8fbfc, #fff);
            color: var(--mp-primary);
            font-size: 16px;
            font-weight: 750;
        }

        .mp-panel-title::before {
            width: 4px;
            height: 20px;
            border-radius: 5px;
            background: var(--mp-primary);
            content: "";
        }

        /* Filters */

        .mp-filters {
            display: grid;
            grid-template-columns:
                minmax(160px, 1fr)
                minmax(150px, .8fr)
                minmax(210px, 1.4fr)
                auto auto;
            align-items: end;
            gap: 12px;
            padding: 19px;
        }

        .mp-field {
            min-width: 0;
        }

        .mp-field label {
            display: block;
            margin-bottom: 7px;
            color: #425762;
            font-size: 14px;
            font-weight: 650;
        }

        .mp-field input,
        .mp-field select {
            width: 100%;
            min-height: 43px;
            padding: 9px 11px;
            border: 1px solid #cfdde2;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #243640;
            font-size: 15px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .mp-field input:focus,
        .mp-field select:focus {
            border-color: #39849a;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        /* Table */

        .mp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .mp-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            white-space: nowrap;
        }

        .mp-table th {
            padding: 14px;
            border-bottom: 1px solid var(--mp-border);
            background: #f1f7f9;
            color: #45606c;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .035em;
            text-align: left;
            text-transform: uppercase;
        }

        .mp-table td {
            padding: 14px;
            border-top: 1px solid #edf1f3;
            color: #354a54;
            vertical-align: middle;
        }

        .mp-table tbody tr {
            transition: background .15s ease;
        }

        .mp-table tbody tr:hover {
            background: #f8fbfc;
        }

        .mp-employee {
            color: #213b47;
            font-weight: 750;
        }

        .mp-subtext {
            margin-top: 4px;
            color: var(--mp-muted);
            font-size: 12px;
            line-height: 1.5;
            white-space: normal;
        }

        .mp-amount {
            color: #087e8b !important;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .mp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .mp-status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .mp-status-successful {
            border-color: #c8ead6;
            background: #e6f6ed;
            color: #17663c;
        }

        .mp-status-pending {
            border-color: #f2dfab;
            background: #fff4d6;
            color: #855d00;
        }

        .mp-status-processing {
            border-color: #cddfff;
            background: #e7f1ff;
            color: #2457a7;
        }

        .mp-status-failed {
            border-color: #f3cece;
            background: #fdeaea;
            color: #a22d2d;
        }

        .mp-status-reversed {
            border-color: #dfd2f5;
            background: #eee8fa;
            color: #6541a5;
        }

        .mp-empty {
            padding: 42px 18px !important;
            color: var(--mp-muted) !important;
            text-align: center;
            white-space: normal;
        }

        .mp-empty strong {
            display: block;
            margin-bottom: 5px;
            color: var(--mp-primary);
            font-size: 15px;
        }

        .mp-pagination {
            padding: 16px 18px;
            border-top: 1px solid var(--mp-border);
            background: #fbfdfe;
        }

        .mp-pagination nav {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        @media (max-width: 1200px) {
            .mp-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .mp-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .mp-report {
                padding: 12px;
            }

            .mp-stats,
            .mp-filters {
                grid-template-columns: 1fr;
            }

            .mp-heading h1 {
                font-size: 22px;
            }

            .mp-actions,
            .mp-actions .mp-btn {
                width: 100%;
            }

            .mp-stat {
                padding: 17px;
            }

            .mp-stat-value {
                font-size: 23px;
            }

            .mp-panel-title {
                padding: 14px;
            }

            .mp-filters {
                padding: 14px;
            }
        }

        @media print {
            .mp-report {
                padding: 0;
            }

            .mp-actions,
            .mp-filters,
            .mp-pagination {
                display: none !important;
            }

            .mp-stats {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 8px;
            }

            .mp-stat,
            .mp-panel {
                box-shadow: none;
                break-inside: avoid;
            }

            .mp-stat {
                padding: 12px;
            }

            .mp-stat-value {
                font-size: 16px;
            }

            .mp-table {
                font-size: 10px;
            }

            .mp-table th,
            .mp-table td {
                padding: 7px;
            }
        }
    </style>

    <div class="mp-report">
        <div class="mp-heading">
            <div>
                <h1>M-Pesa Payments Report</h1>
                <p>Review recorded salary transfers, transaction references and payment exceptions.</p>
            </div>

            <div class="mp-actions">
                <a href="{{ route('reports.mpesa-payments.print', request()->query()) }}"
                   target="_blank"
                   rel="noopener"
                   class="mp-btn mp-btn-primary">
                    <span aria-hidden="true">▤</span>
                    Print Report
                </a>
            </div>
        </div>

        <div class="mp-stats">
            <div class="mp-stat mp-stat-net">
                <div class="mp-stat-top">
                    <div class="mp-stat-label">Salary Net Pay</div>
                    <div class="mp-stat-icon" aria-hidden="true">KSh</div>
                </div>
                <div class="mp-stat-value">{{ $money($summary['net_pay']) }}</div>
                <div class="mp-stat-note">
                    <strong>{{ number_format($summary['count']) }}</strong>
                    matching payment records
                </div>
            </div>

            <div class="mp-stat mp-stat-success">
                <div class="mp-stat-top">
                    <div class="mp-stat-label">Successfully Paid</div>
                    <div class="mp-stat-icon" aria-hidden="true">✓</div>
                </div>
                <div class="mp-stat-value">{{ $money($summary['successful_amount']) }}</div>
                <div class="mp-stat-note">
                    <strong>{{ number_format($summary['successful_count']) }}</strong>
                    successful records
                </div>
            </div>

            <div class="mp-stat mp-stat-pending">
                <div class="mp-stat-top">
                    <div class="mp-stat-label">Pending / Processing</div>
                    <div class="mp-stat-icon" aria-hidden="true">◷</div>
                </div>
                <div class="mp-stat-value">{{ $money($summary['pending_amount']) }}</div>
                <div class="mp-stat-note">
                    <strong>{{ number_format($summary['pending_count']) }}</strong>
                    outstanding records
                </div>
            </div>

            <div class="mp-stat mp-stat-failed">
                <div class="mp-stat-top">
                    <div class="mp-stat-label">Failed / Reversed</div>
                    <div class="mp-stat-icon" aria-hidden="true">!</div>
                </div>
                <div class="mp-stat-value">
                    {{ $money($summary['failed_amount'] + $summary['reversed_amount']) }}
                </div>
                <div class="mp-stat-note">
                    <strong>{{ number_format($summary['failed_count']) }}</strong> failed
                    <span aria-hidden="true">·</span>
                    <strong>{{ number_format($summary['reversed_count']) }}</strong> reversed
                </div>
            </div>
        </div>

        <div class="mp-panel">
            <div class="mp-panel-title">Report Filters</div>

            <form method="GET"
                  action="{{ route('reports.mpesa-payments.index') }}"
                  class="mp-filters">

                <div class="mp-field">
                    <label for="payroll_run_id">Payroll Run</label>
                    <select name="payroll_run_id" id="payroll_run_id">
                        <option value="">All payroll runs</option>
                        @foreach($payrollRuns as $run)
                            <option value="{{ $run->id }}"
                                @selected((string) request('payroll_run_id') === (string) $run->id)>
                                Run #{{ $run->id }}
                                @if($run->status)
                                    — {{ ucfirst($run->status) }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mp-field">
                    <label for="status">Payment Status</label>
                    <select name="status" id="status">
                        <option value="">All statuses</option>
                        @foreach(['pending', 'processing', 'successful', 'failed', 'reversed'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mp-field">
                    <label for="search">Search payments</label>
                    <input type="search"
                           id="search"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Employee, number, phone or reference">
                </div>

                <button type="submit" class="mp-btn mp-btn-primary">
                    Apply Filters
                </button>

                <a href="{{ route('reports.mpesa-payments.index') }}" class="mp-btn">
                    Reset
                </a>
            </form>
        </div>

        <div class="mp-panel">
            <div class="mp-panel-title">Payment Details</div>

            <div class="mp-table-wrap">
                <table class="mp-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Payroll Run</th>
                            <th>M-Pesa Phone</th>
                            <th>Net Salary</th>
                            <th>Fee</th>
                            <th>Transfer Amount</th>
                            <th>Status</th>
                            <th>Transaction Reference</th>
                            <th>Paid / Created</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>
                                    <div class="mp-employee">{{ $payment->employee_name }}</div>
                                    <div class="mp-subtext">{{ $payment->employee_number }}</div>
                                </td>

                                <td>#{{ $payment->payroll_run_id }}</td>

                                <td>{{ $payment->phone_number }}</td>

                                <td>{{ $money($payment->net_pay) }}</td>

                                <td>
                                    {{ $money($payment->fee_amount) }}
                                    <div class="mp-subtext">
                                        {{ ucfirst($payment->fee_payer) }} pays
                                    </div>
                                </td>

                                <td class="mp-amount">
                                    {{ $money($payment->transfer_amount) }}
                                </td>

                                <td>
                                    <span class="mp-status {{ $statusClasses[$payment->status] ?? '' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $payment->transaction_reference ?: '—' }}

                                    @if($payment->failure_reason)
                                        <div class="mp-subtext">
                                            {{ $payment->failure_reason }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $payment->paid_at?->format('d M Y, H:i') ?? '—' }}
                                    <div class="mp-subtext">
                                        Created {{ $payment->created_at?->format('d M Y') ?? '—' }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="mp-empty">
                                    <strong>No M-Pesa payment records found.</strong>
                                    <div class="mp-subtext">
                                        Try changing the filters or prepare payments from an eligible payroll run.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="mp-pagination">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>