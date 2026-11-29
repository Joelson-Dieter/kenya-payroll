<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Employee Payroll Report</title>

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-border: #dbe3ea;
            --kp-muted: #64748b;
            --kp-text: #172033;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            background: #f1f5f9;
            color: var(--kp-text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-print-container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 25px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
        }

        .kp-toolbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 20px;
            margin-bottom: 18px;
            border-bottom: 3px solid var(--kp-primary);
        }

        .kp-company-name {
            margin: 0 0 6px;
            color: var(--kp-primary);
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .kp-company-details {
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .kp-report-title-block {
            text-align: right;
            flex-shrink: 0;
        }

        .kp-report-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 21px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .kp-report-subtitle {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-period-panel {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .kp-period-item {
            padding: 12px 14px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #f8fafc;
        }

        .kp-period-label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .kp-period-value {
            color: #172033;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 22px;
        }

        .kp-summary-card {
            padding: 13px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #fff;
            break-inside: avoid;
        }

        .kp-summary-card.blue {
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .kp-summary-card.green {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        .kp-summary-card.orange {
            background: #fff7ed;
            border-color: #fed7aa;
        }

        .kp-summary-card.purple {
            background: #f5f3ff;
            border-color: #ddd6fe;
        }

        .kp-summary-label {
            color: #475569;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .kp-summary-value {
            margin-top: 7px;
            color: #172033;
            font-size: 17px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-section-title {
            margin: 0 0 12px;
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        thead {
            display: table-header-group;
        }

        tfoot {
            display: table-row-group;
        }

        tr {
            break-inside: avoid;
        }

        th {
            padding: 10px 8px;
            background: var(--kp-primary);
            border: 1px solid var(--kp-primary);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .1px;
            vertical-align: middle;
        }

        td {
            padding: 9px 8px;
            border: 1px solid var(--kp-border);
            color: #334155;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .kp-number {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .kp-employee-name {
            min-width: 125px;
            color: #172033;
            font-weight: 700;
        }

        .kp-employee-number {
            display: block;
            margin-top: 3px;
            color: #64748b;
            font-size: 13px;
            font-weight: 400;
        }

        .kp-net {
            color: #047857;
            font-weight: 800;
        }

        .kp-total-row td {
            background: #eaf0f5 !important;
            border-top: 2px solid var(--kp-primary);
            color: #172033;
            font-weight: 800;
        }

        .kp-notice {
            margin-top: 16px;
            padding: 12px 14px;
            border: 1px solid var(--kp-border);
            border-radius: 6px;
            color: #475569;
            font-size: 13px;
        }

        .kp-signatures {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px;
            margin-top: 40px;
            page-break-inside: avoid;
        }

        .kp-signature {
            padding-top: 8px;
            border-top: 1px solid #64748b;
            color: #475569;
            font-size: 13px;
            text-align: center;
        }

        .kp-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid var(--kp-border);
            color: #64748b;
            font-size: 13px;
        }

        .kp-empty-state {
            padding: 30px 15px;
            border: 1px dashed #cbd5e1;
            border-radius: 7px;
            color: #64748b;
            text-align: center;
            font-size: 13px;
        }

        @page {
            size: landscape;
            margin: 8mm;
        }

        @media print {
            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
                background: #fff;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .kp-no-print {
                display: none !important;
            }

            .kp-print-container {
                max-width: none;
                margin: 0;
                padding: 0;
                border: none;
                border-radius: 0;
            }

            .kp-report-header {
                padding-bottom: 12px;
                margin-bottom: 12px;
            }

            .kp-company-name {
                font-size: 21px;
            }

            .kp-company-details {
                font-size: 13px;
            }

            .kp-report-title {
                font-size: 19px;
            }

            .kp-report-subtitle {
                font-size: 13px;
            }

            .kp-period-panel {
                gap: 7px;
                margin-bottom: 12px;
            }

            .kp-period-item {
                padding: 8px 10px;
            }

            .kp-period-label,
            .kp-period-value {
                font-size: 13px;
            }

            .kp-summary-grid {
                gap: 7px;
                margin-bottom: 14px;
            }

            .kp-summary-card {
                padding: 9px;
            }

            .kp-summary-label {
                font-size: 13px;
            }

            .kp-summary-value {
                font-size: 15px;
            }

            .kp-section-title {
                font-size: 15px;
            }

            th {
                padding: 8px 5px;
                font-size: 13px;
            }

            td {
                padding: 7px 5px;
                font-size: 13px;
            }

            .kp-employee-name,
            .kp-employee-number {
                font-size: 13px;
                min-width: 0;
            }

            .kp-notice,
            .kp-signature,
            .kp-footer {
                font-size: 13px;
            }

            .kp-footer {
                margin-top: 15px;
            }

            a {
                color: inherit;
                text-decoration: none;
            }
        }

        @media screen and (max-width: 900px) {
            body {
                padding: 10px;
            }

            .kp-print-container {
                padding: 14px;
            }

            .kp-report-header {
                flex-direction: column;
            }

            .kp-report-title-block {
                text-align: left;
            }

            .kp-period-panel {
                grid-template-columns: 1fr;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-table-wrap {
                overflow-x: auto;
            }

            table {
                min-width: 1200px;
            }
        }

        @media screen and (max-width: 480px) {
            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-signatures {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .kp-footer {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
@php
    $period = $report['period'] ?? null;
    $payrollRun = $report['payroll_run'] ?? null;
    $rows = $report['rows'] ?? collect();
    $totals = $report['totals'] ?? [];

    $money = fn ($value) => 'KES ' . number_format((float) ($value ?? 0), 2);

    $periodLabel = function ($item) {
        if (!$item) {
            return 'Not selected';
        }

        $name = data_get($item, 'name')
            ?? data_get($item, 'period_name')
            ?? data_get($item, 'title');

        if ($name) {
            return $name;
        }

        $start = data_get($item, 'start_date');
        $end = data_get($item, 'end_date');

        if ($start && $end) {
            try {
                return \Illuminate\Support\Carbon::parse($start)->format('d M Y')
                    . ' - '
                    . \Illuminate\Support\Carbon::parse($end)->format('d M Y');
            } catch (\Throwable $e) {
                // Fall through to the period identifier.
            }
        }

        return 'Payroll Period #' . data_get($item, 'id', 'N/A');
    };

    $companyName = config('app.name', 'Dieterai Payroll');
    $companyAddress = null;
    $companyEmail = null;
    $companyPhone = null;

    if (class_exists(\App\Models\Company::class)) {
        try {
            $company = \App\Models\Company::query()->first();

            if ($company) {
                $companyName = data_get($company, 'name')
                    ?? data_get($company, 'company_name')
                    ?? $companyName;

                $companyAddress = data_get($company, 'address');
                $companyEmail = data_get($company, 'email');
                $companyPhone = data_get($company, 'phone')
                    ?? data_get($company, 'phone_number');
            }
        } catch (\Throwable $e) {
            // Company information is optional.
        }
    }

    $runReference = $payrollRun
        ? (data_get($payrollRun, 'reference')
            ?? data_get($payrollRun, 'run_number')
            ?? data_get($payrollRun, 'id'))
        : null;
@endphp

<div class="kp-print-container">

    <div class="kp-toolbar kp-no-print">
        <a href="{{ route('reports.employee-payroll.index', request()->query()) }}"
           class="kp-btn">
            Back to Report
        </a>

        <button type="button"
                class="kp-btn kp-btn-primary"
                onclick="window.print()">
            Print Report
        </button>
    </div>

    <header class="kp-report-header">
        <div>
            <h1 class="kp-company-name">{{ $companyName }}</h1>

            <div class="kp-company-details">
                @if($companyAddress)
                    <div>{{ $companyAddress }}</div>
                @endif

                @if($companyPhone)
                    <div>Tel: {{ $companyPhone }}</div>
                @endif

                @if($companyEmail)
                    <div>Email: {{ $companyEmail }}</div>
                @endif
            </div>
        </div>

        <div class="kp-report-title-block">
            <h2 class="kp-report-title">Employee Payroll Report</h2>

            <div class="kp-report-subtitle">
                Earnings, deductions and employee net pay
            </div>

            <div class="kp-report-subtitle">
                Generated on {{ now()->format('d M Y, H:i') }}
            </div>
        </div>
    </header>

    <section class="kp-period-panel">
        <div class="kp-period-item">
            <span class="kp-period-label">Payroll Period</span>
            <span class="kp-period-value">{{ $periodLabel($period) }}</span>
        </div>

        <div class="kp-period-item">
            <span class="kp-period-label">Payroll Run Reference</span>
            <span class="kp-period-value">
                {{ $runReference ? '#' . $runReference : 'Not available' }}
            </span>
        </div>

        <div class="kp-period-item">
            <span class="kp-period-label">Employees Listed</span>
            <span class="kp-period-value">
                {{ number_format((int) ($totals['employee_count'] ?? $rows->count())) }}
            </span>
        </div>
    </section>

    <section class="kp-summary-grid">
        <div class="kp-summary-card blue">
            <div class="kp-summary-label">Basic Salary</div>
            <div class="kp-summary-value">
                {{ $money($totals['basic_salary'] ?? 0) }}
            </div>
        </div>

        <div class="kp-summary-card green">
            <div class="kp-summary-label">Total Gross Pay</div>
            <div class="kp-summary-value">
                {{ $money($totals['gross_pay'] ?? 0) }}
            </div>
        </div>

        <div class="kp-summary-card orange">
            <div class="kp-summary-label">Total Deductions</div>
            <div class="kp-summary-value">
                {{ $money($totals['total_deductions'] ?? 0) }}
            </div>
        </div>

        <div class="kp-summary-card purple">
            <div class="kp-summary-label">Total Net Pay</div>
            <div class="kp-summary-value">
                {{ $money($totals['net_pay'] ?? 0) }}
            </div>
        </div>
    </section>

    <section>
        <h3 class="kp-section-title">Employee Payroll Details</h3>

        @if($rows->isNotEmpty())
            <div class="kp-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee Name / Number</th>
                            <th class="kp-number">Basic Salary</th>
                            <th class="kp-number">Allowances</th>
                            <th class="kp-number">Gross Pay</th>
                            <th class="kp-number">PAYE</th>
                            <th class="kp-number">NSSF</th>
                            <th class="kp-number">SHIF</th>
                            <th class="kp-number">Housing Levy</th>
                            <th class="kp-number">Pension</th>
                            <th class="kp-number">Other Deductions</th>
                            <th class="kp-number">Total Deductions</th>
                            <th class="kp-number">Net Pay</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="kp-employee-name">
                                        {{ $row['employee_name'] ?? '—' }}
                                    </div>

                                    <span class="kp-employee-number">
                                        {{ $row['employee_number'] ?? '—' }}

                                        @if(!empty($row['department']) && $row['department'] !== '—')
                                            | {{ $row['department'] }}
                                        @endif
                                    </span>
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['basic_salary'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['allowances'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number">
                                    <strong>{{ number_format((float) ($row['gross_pay'] ?? 0), 2) }}</strong>
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['paye'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['nssf'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['shif'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['housing_levy'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['pension'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number">
                                    {{ number_format(
                                        (float) ($row['loan_deductions'] ?? 0)
                                        + (float) ($row['advance_deductions'] ?? 0)
                                        + (float) ($row['other_deductions'] ?? 0),
                                        2
                                    ) }}
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) ($row['total_deductions'] ?? 0), 2) }}
                                </td>

                                <td class="kp-number kp-net">
                                    {{ number_format((float) ($row['net_pay'] ?? 0), 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr class="kp-total-row">
                            <td colspan="2">TOTAL</td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['basic_salary'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['allowances'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['gross_pay'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['paye'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['nssf'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['shif'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['housing_levy'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['pension'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format(
                                    (float) ($totals['loan_deductions'] ?? 0)
                                    + (float) ($totals['advance_deductions'] ?? 0)
                                    + (float) ($totals['other_deductions'] ?? 0),
                                    2
                                ) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['total_deductions'] ?? 0), 2) }}
                            </td>

                            <td class="kp-number">
                                {{ number_format((float) ($totals['net_pay'] ?? 0), 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="kp-empty-state">
                No employee payroll records were found for this report.
                Please return to the report page and select a payroll period with a completed payroll run.
            </div>
        @endif
    </section>

    <div class="kp-notice">
        <strong>Confidential:</strong>
        This report contains confidential employee payroll information.
        It is intended for authorised payroll, finance and management personnel only.
    </div>

    <div class="kp-signatures">
        <div class="kp-signature">Prepared By</div>
        <div class="kp-signature">Checked By</div>
        <div class="kp-signature">Approved By</div>
    </div>

    <footer class="kp-footer">
        <span>{{ $companyName }} — Employee Payroll Report</span>
        <span>Generated {{ now()->format('d M Y, H:i') }}</span>
    </footer>

</div>
</body>
</html>