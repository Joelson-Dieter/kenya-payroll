
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Pesa Payments Report - Dieterai Payroll</title>

    <style>
        :root {
            --primary: #0d4154;
            --border: #d8e3e8;
            --muted: #5e707a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            background: #fff;
            color: #243640;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
        }

        .report { width: 100%; max-width: 1500px; margin: auto; }

        .header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 3px solid var(--primary);
        }

        .brand {
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
        }

        h1 {
            margin: 10px 0 5px;
            color: var(--primary);
            font-size: 23px;
        }

        .muted { color: var(--muted); font-size: 13px; }

        .print-button {
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            background: var(--primary);
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin: 20px 0;
        }

        .summary-card {
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .summary-label { color: var(--muted); font-size: 13px; }
        .summary-value {
            margin-top: 7px;
            color: var(--primary);
            font-size: 19px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .table-wrap { width: 100%; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        thead { display: table-header-group; }

        th {
            padding: 10px 7px;
            background: #edf4f6;
            color: var(--primary);
            text-align: left;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: .03em;
        }

        td {
            padding: 9px 7px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        tr { page-break-inside: avoid; }

        .amount { text-align: right; white-space: nowrap; }
        .status { font-weight: 700; text-transform: capitalize; }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
        }

        @page { size: landscape; margin: 12mm; }

        @media print {
            body { padding: 0; }
            .print-button { display: none; }
            .summary-card { break-inside: avoid; }
            .report { max-width: none; }
        }

        @media screen and (max-width: 900px) {
            body { padding: 12px; }
            .summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .table-wrap { overflow-x: auto; }
            table { min-width: 1050px; }
        }
    </style>
</head>
<body>
    @php
        $money = fn ($amount) => 'KES ' . number_format((float) $amount, 2);
    @endphp

    <main class="report">
        <header class="header">
            <div>
                <div class="brand">Dieterai Payroll</div>
                <h1>M-Pesa Salary Payments Report</h1>
                <div class="muted">
                    Generated on {{ now()->format('d M Y, H:i') }}
                </div>
                <div class="muted">
                    @if(request('payroll_run_id'))
                        Payroll Run: #{{ request('payroll_run_id') }}
                    @else
                        Payroll Run: All runs
                    @endif
                    · Status: {{ request('status') ? ucfirst(request('status')) : 'All statuses' }}
                    @if(request('search'))
                        · Search: {{ request('search') }}
                    @endif
                </div>
            </div>

            <button type="button" class="print-button" onclick="window.print()">
                Print Report
            </button>
        </header>

        <section class="summary">
            <div class="summary-card">
                <div class="summary-label">Matching Records</div>
                <div class="summary-value">{{ number_format($summary['count']) }}</div>
                <div class="muted">Net pay: {{ $money($summary['net_pay']) }}</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Successfully Paid</div>
                <div class="summary-value">{{ $money($summary['successful_amount']) }}</div>
                <div class="muted">{{ number_format($summary['successful_count']) }} records</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Pending / Processing</div>
                <div class="summary-value">{{ $money($summary['pending_amount']) }}</div>
                <div class="muted">{{ number_format($summary['pending_count']) }} records</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Failed / Reversed</div>
                <div class="summary-value">
                    {{ $money($summary['failed_amount'] + $summary['reversed_amount']) }}
                </div>
                <div class="muted">
                    Failed: {{ number_format($summary['failed_count']) }} ·
                    Reversed: {{ number_format($summary['reversed_count']) }}
                </div>
            </div>
        </section>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Employee No.</th>
                        <th>Run</th>
                        <th>Phone</th>
                        <th class="amount">Net Salary</th>
                        <th class="amount">Fee</th>
                        <th class="amount">Transfer Amount</th>
                        <th>Status</th>
                        <th>Transaction Reference</th>
                        <th>Paid At</th>
                        <th>Failure / Reversal Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->employee_name }}</td>
                            <td>{{ $payment->employee_number }}</td>
                            <td>#{{ $payment->payroll_run_id }}</td>
                            <td>{{ $payment->phone_number }}</td>
                            <td class="amount">{{ $money($payment->net_pay) }}</td>
                            <td class="amount">{{ $money($payment->fee_amount) }}</td>
                            <td class="amount">{{ $money($payment->transfer_amount) }}</td>
                            <td class="status">{{ $payment->status }}</td>
                            <td>{{ $payment->transaction_reference ?: '—' }}</td>
                            <td>{{ $payment->paid_at?->format('d M Y H:i') ?? '—' }}</td>
                            <td>{{ $payment->failure_reason ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="text-align:center;padding:25px;">
                                No M-Pesa payment records match the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($payments->isNotEmpty())
                    <tfoot>
                        <tr>
                            <th colspan="4">TOTALS</th>
                            <th class="amount">{{ $money($summary['net_pay']) }}</th>
                            <th class="amount">{{ $money($summary['fees']) }}</th>
                            <th class="amount">{{ $money($summary['transfer_amount']) }}</th>
                            <th colspan="4"></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <footer class="footer">
            This report reflects payment records saved in Dieterai Payroll. A recorded status does not, by itself, independently verify a transaction with Safaricom.
        </footer>
    </main>
</body>
</html>
