<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payroll History Report</title>

    <style>
        :root {
            --primary: #0d4154;
            --primary-soft: #eaf3f6;
            --border: #d8e4e8;
            --text: #243746;
            --muted: #647786;
            --success: #18794e;
            --danger: #b42318;
            --background: #f3f6f8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            line-height: 1.5;
        }

        .report {
            max-width: 1500px;
            margin: 0 auto;
            padding: 28px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
        }

        .button {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: #fff;
            color: var(--primary);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .button-primary {
            border-color: var(--primary);
            background: var(--primary);
            color: #fff;
        }

        .report-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            padding-bottom: 22px;
            border-bottom: 2px solid var(--primary);
        }

        .company-name {
            margin: 0 0 5px;
            color: var(--primary);
            font-size: 24px;
            font-weight: 800;
        }

        .report-title {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
        }

        .subtitle {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .report-meta {
            min-width: 220px;
            text-align: right;
            font-size: 13px;
        }

        .report-meta p {
            margin: 3px 0;
        }

        .section {
            margin-top: 25px;
        }

        .section-title {
            margin: 0 0 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border);
            color: var(--primary);
            font-size: 17px;
            font-weight: 800;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .summary-card {
            padding: 15px;
            border: 1px solid var(--border);
            border-top: 4px solid var(--primary);
            border-radius: 8px;
            background: #fff;
        }

        .summary-card:nth-child(4n + 2) {
            border-top-color: #237a9b;
            background: #f0f8fb;
        }

        .summary-card:nth-child(4n + 3) {
            border-top-color: #27815c;
            background: #f0f8f3;
        }

        .summary-card:nth-child(4n + 4) {
            border-top-color: #b7791f;
            background: #fff9ed;
        }

        .summary-label {
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .summary-value {
            color: var(--primary);
            font-size: 21px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        thead {
            display: table-header-group;
        }

        th {
            padding: 10px 8px;
            background: var(--primary);
            color: #fff;
            text-align: left;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 9px 8px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background: #f7fafb;
        }

        .number {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .employee-name {
            min-width: 145px;
            font-weight: 700;
        }

        .muted {
            color: var(--muted);
        }

        .empty {
            padding: 20px;
            border: 1px dashed var(--border);
            border-radius: 8px;
            color: var(--muted);
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        .positive {
            color: var(--success);
        }

        .negative {
            color: var(--danger);
        }

        @media (max-width: 900px) {
            body {
                padding: 10px;
            }

            .report {
                padding: 15px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .report-header {
                flex-direction: column;
            }

            .report-meta {
                text-align: left;
            }
        }

        @page {
            size: landscape;
            margin: 12mm;
        }

        @media print {
            body {
                padding: 0;
                background: #fff;
                font-size: 11px;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .report {
                max-width: none;
                padding: 0;
                border: none;
                border-radius: 0;
            }

            .toolbar {
                display: none !important;
            }

            .summary-card,
            tr {
                break-inside: avoid;
            }

            .section {
                break-inside: auto;
            }

            .table-wrap {
                overflow: visible;
            }

            table {
                font-size: 9px;
            }

            th,
            td {
                padding: 6px 5px;
            }

            .summary-value {
                font-size: 16px;
            }

            a {
                color: inherit;
                text-decoration: none;
            }
        }
    </style>
</head>

<body>
@php
    /*
    |--------------------------------------------------------------------------
    | Accept either a nested report array or individually passed report data
    |--------------------------------------------------------------------------
    */

    $reportData = isset($report) && is_array($report) ? $report : [];

    $reportPeriod = $reportData['period'] ?? ($period ?? null);

    $reportItems = $reportData['items'] ?? ($items ?? collect());

    $reportSummary = $reportData['summary'] ?? ($summary ?? []);

    $statutorySummary = $reportData['statutory_summary']
        ?? ($statutory_summary ?? []);

    $employerSummary = $reportData['employer_summary']
        ?? ($employer_summary ?? []);

    $departmentSummary = $reportData['department_summary']
        ?? ($department_summary ?? collect());

    $positionSummary = $reportData['position_summary']
        ?? ($position_summary ?? collect());

    $reportFilters = $reportData['filters'] ?? ($filters ?? []);

    $generatedAt = $reportData['generated_at']
        ?? ($generated_at ?? now());

    $reportItems = $reportItems instanceof \Illuminate\Support\Collection
        ? $reportItems
        : collect($reportItems);

    $departmentSummary = $departmentSummary instanceof \Illuminate\Support\Collection
        ? $departmentSummary
        : collect($departmentSummary);

    $positionSummary = $positionSummary instanceof \Illuminate\Support\Collection
        ? $positionSummary
        : collect($positionSummary);

    $money = fn ($value) => 'KSh ' . number_format((float) ($value ?? 0), 2);

    $field = fn ($item, $key, $default = null) => data_get($item, $key, $default);

    $periodLabel = $reportPeriod
        ? (
            data_get($reportPeriod, 'name')
            ?? data_get($reportPeriod, 'period_name')
            ?? (
                data_get($reportPeriod, 'start_date')
                    ? \Illuminate\Support\Carbon::parse(
                        data_get($reportPeriod, 'start_date')
                    )->format('d M Y')
                    : 'Selected payroll period'
            )
        )
        : 'Selected payroll period';

    $companyName = config('app.name', 'Kenya Payroll');

    $employeeCount = $reportSummary['employees'] ?? $reportItems->count();
@endphp

<div class="report">

    <div class="toolbar">
        <a
            href="{{ route('reports.payroll-history.index', request()->query()) }}"
            class="button"
        >
            &larr; Back to Payroll History
        </a>

        <button
            type="button"
            class="button button-primary"
            onclick="window.print()"
        >
            Print / Save as PDF
        </button>
    </div>

    <header class="report-header">
        <div>
            <h1 class="company-name">{{ $companyName }}</h1>

            <h2 class="report-title">Payroll History Report</h2>

            <p class="subtitle">
                Historical payroll, employee deductions and employer contributions
            </p>
        </div>

        <div class="report-meta">
            <p>
                <strong>Payroll period:</strong>
                {{ $periodLabel }}
            </p>

            @if($reportPeriod && data_get($reportPeriod, 'start_date'))
                <p>
                    <strong>Start:</strong>
                    {{ \Illuminate\Support\Carbon::parse(
                        data_get($reportPeriod, 'start_date')
                    )->format('d M Y') }}
                </p>
            @endif

            @if($reportPeriod && data_get($reportPeriod, 'end_date'))
                <p>
                    <strong>End:</strong>
                    {{ \Illuminate\Support\Carbon::parse(
                        data_get($reportPeriod, 'end_date')
                    )->format('d M Y') }}
                </p>
            @endif

            <p>
                <strong>Generated:</strong>
                {{ $generatedAt instanceof \DateTimeInterface
                    ? $generatedAt->format('d M Y, H:i')
                    : $generatedAt }}
            </p>

            <p>
                <strong>Employees:</strong>
                {{ number_format($employeeCount) }}
            </p>
        </div>
    </header>

    <section class="section">
        <h3 class="section-title">Payroll Summary</h3>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">Employees</div>
                <div class="summary-value">
                    {{ number_format($employeeCount) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Basic Salary</div>
                <div class="summary-value">
                    {{ $money($reportSummary['basic_salary'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Gross Pay</div>
                <div class="summary-value">
                    {{ $money($reportSummary['gross_pay'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Taxable Pay</div>
                <div class="summary-value">
                    {{ $money($reportSummary['taxable_pay'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Total Deductions</div>
                <div class="summary-value">
                    {{ $money($reportSummary['total_deductions'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Net Pay</div>
                <div class="summary-value">
                    {{ $money($reportSummary['net_pay'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Total Payroll Cost</div>
                <div class="summary-value">
                    {{ $money($reportSummary['total_payroll_cost'] ?? 0) }}
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h3 class="section-title">Statutory Deductions</h3>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">PAYE</div>
                <div class="summary-value">
                    {{ $money($statutorySummary['paye'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">NSSF</div>
                <div class="summary-value">
                    {{ $money($statutorySummary['nssf'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">SHIF</div>
                <div class="summary-value">
                    {{ $money($statutorySummary['shif'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Housing Levy</div>
                <div class="summary-value">
                    {{ $money($statutorySummary['housing_levy'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Pension</div>
                <div class="summary-value">
                    {{ $money($statutorySummary['pension'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Total Statutory Deductions</div>
                <div class="summary-value">
                    {{ $money($statutorySummary['total'] ?? 0) }}
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h3 class="section-title">Employer Contributions</h3>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">Employer NSSF</div>
                <div class="summary-value">
                    {{ $money($employerSummary['employer_nssf'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Employer Housing Levy</div>
                <div class="summary-value">
                    {{ $money($employerSummary['employer_housing_levy'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Other Employer Contributions</div>
                <div class="summary-value">
                    {{ $money($employerSummary['other_employer_contributions'] ?? 0) }}
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-label">Total Employer Contributions</div>
                <div class="summary-value">
                    {{ $money($employerSummary['total'] ?? 0) }}
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <h3 class="section-title">Employee Payroll Details</h3>

        @if($reportItems->isNotEmpty())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th class="number">Basic Salary</th>
                            <th class="number">Gross Pay</th>
                            <th class="number">PAYE</th>
                            <th class="number">NSSF</th>
                            <th class="number">SHIF</th>
                            <th class="number">Housing Levy</th>
                            <th class="number">Pension</th>
                            <th class="number">Deductions</th>
                            <th class="number">Net Pay</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($reportItems as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="employee-name">
                                    {{ $field($item, 'employee_name')
                                        ?? trim(
                                            ($field($item, 'employee.first_name', '') ?? '')
                                            . ' '
                                            . ($field($item, 'employee.last_name', '') ?? '')
                                        )
                                        ?: 'Unknown Employee' }}

                                    @if($field($item, 'employee_number'))
                                        <br>
                                        <span class="muted">
                                            {{ $field($item, 'employee_number') }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $field($item, 'department_name') ?? 'Unassigned' }}
                                </td>

                                <td>
                                    {{ $field($item, 'position_title') ?? 'Unassigned' }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'basic_salary')) }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'gross_pay')) }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'paye')) }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'nssf')) }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'shif')) }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'housing_levy')) }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'pension_deductions')) }}
                                </td>

                                <td class="number">
                                    {{ $money($field($item, 'total_deductions')) }}
                                </td>

                                <td class="number">
                                    <strong>
                                        {{ $money($field($item, 'net_pay')) }}
                                    </strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4">TOTAL</th>

                            <th class="number">
                                {{ $money($reportSummary['basic_salary'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($reportSummary['gross_pay'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($statutorySummary['paye'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($statutorySummary['nssf'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($statutorySummary['shif'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($statutorySummary['housing_levy'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($statutorySummary['pension'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($reportSummary['total_deductions'] ?? 0) }}
                            </th>

                            <th class="number">
                                {{ $money($reportSummary['net_pay'] ?? 0) }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="empty">
                No employee payroll records were found for the selected filters.
            </div>
        @endif
    </section>

    <section class="section">
        <h3 class="section-title">Department Summary</h3>

        @if($departmentSummary->isNotEmpty())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th class="number">Employees</th>
                            <th class="number">Gross Pay</th>
                            <th class="number">PAYE</th>
                            <th class="number">NSSF</th>
                            <th class="number">SHIF</th>
                            <th class="number">Housing Levy</th>
                            <th class="number">Pension</th>
                            <th class="number">Deductions</th>
                            <th class="number">Net Pay</th>
                            <th class="number">Payroll Cost</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($departmentSummary as $department)
                            <tr>
                                <td>
                                    {{ data_get($department, 'department_name', 'Unassigned') }}
                                </td>
                                <td class="number">
                                    {{ number_format(data_get($department, 'employees', 0)) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'gross_pay')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'paye')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'nssf')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'shif')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'housing_levy')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'pension')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'total_deductions')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'net_pay')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($department, 'payroll_cost')) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">
                No department summary is available for these records.
            </div>
        @endif
    </section>

    <section class="section">
        <h3 class="section-title">Position Summary</h3>

        @if($positionSummary->isNotEmpty())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Position</th>
                            <th class="number">Employees</th>
                            <th class="number">Gross Pay</th>
                            <th class="number">PAYE</th>
                            <th class="number">NSSF</th>
                            <th class="number">SHIF</th>
                            <th class="number">Housing Levy</th>
                            <th class="number">Pension</th>
                            <th class="number">Deductions</th>
                            <th class="number">Net Pay</th>
                            <th class="number">Payroll Cost</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($positionSummary as $position)
                            <tr>
                                <td>
                                    {{ data_get($position, 'position_title', 'Unassigned') }}
                                </td>
                                <td class="number">
                                    {{ number_format(data_get($position, 'employees', 0)) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'gross_pay')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'paye')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'nssf')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'shif')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'housing_levy')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'pension')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'total_deductions')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'net_pay')) }}
                                </td>
                                <td class="number">
                                    {{ $money(data_get($position, 'payroll_cost')) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">
                No position summary is available for these records.
            </div>
        @endif
    </section>

    <footer class="footer">
        <p>
            This report reflects the historical values recorded against the
            selected payroll run. Statutory figures are not recalculated using
            current rates.
        </p>

        <p>
            {{ $companyName }} &mdash; Payroll History Report
        </p>
    </footer>

</div>
</body>
</html>