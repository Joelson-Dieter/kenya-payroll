<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>P9A Tax Deduction Card - {{ $year ?? now()->year }}</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #222;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #0d4154;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .header h1 {
            color: #0d4154;
            font-size: 17px;
            margin: 0 0 4px;
        }

        .header h2 {
            font-size: 11px;
            margin: 0 0 4px;
        }

        .header p {
            margin: 2px 0;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .details td {
            border: 1px solid #999;
            padding: 5px;
            width: 50%;
        }

        .details strong {
            color: #0d4154;
        }

        .notice {
            border: 1px solid #b7791f;
            padding: 6px;
            margin-bottom: 10px;
            font-size: 8px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #777;
            padding: 4px 2px;
            text-align: right;
            overflow-wrap: break-word;
            vertical-align: middle;
        }

        .report-table thead th {
            background: #0d4154;
            color: #fff;
            text-align: center;
            font-weight: bold;
            font-size: 7px;
        }

        .report-table th:first-child,
        .report-table td:first-child {
            text-align: left;
            width: 8%;
        }

        .report-table tbody tr:nth-child(even) {
            background: #f3f6f7;
        }

        .report-table .total-row {
            background: #e4ecef;
            font-weight: bold;
        }

        .money {
            white-space: nowrap;
        }

        .section-title {
            color: #0d4154;
            font-size: 11px;
            margin: 12px 0 5px;
        }

        .warnings {
            margin-top: 10px;
            border: 1px solid #999;
            padding: 6px 8px;
        }

        .warnings h3 {
            margin: 0 0 4px;
            font-size: 10px;
        }

        .warnings ul {
            margin: 4px 0 0;
            padding-left: 16px;
        }

        .warnings li {
            margin-bottom: 3px;
        }

        .footer {
            margin-top: 12px;
            padding-top: 5px;
            border-top: 1px solid #999;
            font-size: 8px;
            color: #555;
        }

        .no-data {
            text-align: center !important;
            padding: 12px !important;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>
    @php
        $year = (int) ($year ?? now()->year);

        $employee = $report['employee'] ?? null;
        $months = $report['months'] ?? [];
        $totals = $report['totals'] ?? [];
        $warnings = $report['warnings'] ?? [];

        $companyName = $company->trading_name ?: $company->name;

        $employeeName = $employee
            ? trim(implode(' ', array_filter([
                $employee->first_name ?? '',
                $employee->middle_name ?? '',
                $employee->last_name ?? '',
                $employee->other_name ?? '',
            ])))
            : 'Not provided';

        if ($employeeName === '') {
            $employeeName = $employee->full_name ?? 'Not provided';
        }

        $money = static function ($value) {
            return number_format((float) ($value ?? 0), 2);
        };

        /*
         * Convert the report service's month value to a display label.
         * Supports 1-12, "January", "Jan", and date strings.
         */
        $formatMonth = static function ($value, $year) {
            if ($value === null || $value === '') {
                return 'Unknown';
            }

            try {
                if (is_numeric($value)) {
                    $monthNumber = (int) $value;

                    if ($monthNumber < 1 || $monthNumber > 12) {
                        return 'Unknown';
                    }

                    return \Carbon\Carbon::createFromDate(
                        (int) $year,
                        $monthNumber,
                        1
                    )->format('M');
                }

                $text = trim((string) $value);

                if (preg_match('/^\d{4}-\d{2}$/', $text)) {
                    return \Carbon\Carbon::createFromFormat(
                        '!Y-m',
                        $text
                    )->format('M');
                }

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $text)) {
                    return \Carbon\Carbon::parse($text)->format('M');
                }

                /*
                 * Month names such as January or Jan are parsed
                 * against a safe, known day and year.
                 */
                foreach (['!F Y', '!M Y', '!F', '!M'] as $format) {
                    try {
                        $dateText = in_array($format, ['!F Y', '!M Y'], true)
                            ? $text
                            : $text;

                        $date = \Carbon\Carbon::createFromFormat(
                            $format,
                            $dateText
                        );

                        if ($date !== false) {
                            return $date->format('M');
                        }
                    } catch (\Throwable $exception) {
                        // Try the next supported format.
                    }
                }

                return \Carbon\Carbon::parse($text)->format('M');
            } catch (\Throwable $exception) {
                return 'Unknown';
            }
        };

        $columns = [
            'A' => 'Basic salary and cash allowances',
            'B' => 'Non-cash benefits',
            'C' => 'Value of quarters',
            'D' => 'Total gross pay',
            'E1' => '30% of pensionable pay',
            'E2' => 'Eligible retirement contributions',
            'E3' => 'Applicable deduction limit',
            'E' => 'Allowable retirement deduction',
            'F' => 'Affordable Housing Levy',
            'G' => 'SHIF contribution',
            'H' => 'Post-retirement medical fund',
            'I' => 'Owner-occupied interest',
            'J' => 'Total deductions',
            'K' => 'Chargeable pay',
            'L' => 'Tax charged',
            'M' => 'Personal relief',
            'N' => 'Insurance relief',
            'O' => 'PAYE tax payable',
        ];
    @endphp

    <div class="header">
        <h1>{{ $companyName }}</h1>
        <h2>P9A — TAX DEDUCTION CARD</h2>
        <p>Tax year: <strong>{{ $year }}</strong></p>
        <p>
            Employer KRA PIN:
            <strong>{{ $company->kra_pin ?: 'Not provided' }}</strong>
        </p>
    </div>

    <table class="details">
        <tr>
            <td>
                <strong>Employee name:</strong>
                {{ $employeeName }}
            </td>
            <td>
                <strong>Employee number:</strong>
                {{ $employee->employee_number ?? 'Not provided' }}
            </td>
        </tr>
        <tr>
            <td>
                <strong>Employee KRA PIN:</strong>
                {{ $employee->kra_pin ?? 'Not provided' }}
            </td>
            <td>
                <strong>Tax year:</strong>
                {{ $year }}
            </td>
        </tr>
    </table>

    @if (!empty($warnings))
        <div class="notice">
            <strong>Verification required:</strong>
            This report contains unresolved items. Review the warnings below
            before treating this report as a final tax certificate.
        </div>
    @endif

    <h3 class="section-title">Monthly tax deduction summary (KSh)</h3>

    <table class="report-table">
        <thead>
            <tr>
                <th>Month</th>

                @foreach ($columns as $key => $label)
                    <th>{{ $key }}</th>
                @endforeach
            </tr>

            <tr>
                <th>Field descriptions</th>

                @foreach ($columns as $key => $label)
                    <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse ($months as $month)
                <tr>
                    <td>
                        {{ $formatMonth($month['month'] ?? null, $year) }}
                    </td>

                    @foreach ($columns as $key => $label)
                        <td class="money">
                            {{ $money($month[$key] ?? 0) }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) + 1 }}" class="no-data">
                        No eligible posted payroll records were found
                        for this employee and year.
                    </td>
                </tr>
            @endforelse

            @if (!empty($totals))
                <tr class="total-row">
                    <td>ANNUAL TOTAL</td>

                    @foreach ($columns as $key => $label)
                        <td class="money">
                            {{ $money($totals[$key] ?? 0) }}
                        </td>
                    @endforeach
                </tr>
            @endif
        </tbody>
    </table>

    @if (!empty($warnings))
        <div class="warnings">
            <h3>Items requiring review</h3>

            <ul>
                @foreach ($warnings as $warning)
                    <li>
                        {{ is_array($warning)
                            ? implode(' — ', $warning)
                            : $warning }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="footer">
        <strong>Important:</strong>
        This is a payroll-generated report. Verify the applicable KRA tax
        rules, employee deductions, benefits, reliefs and annual totals before
        issuing it as an official P9A. Generating this PDF does not submit a
        return to iTax.

        <br><br>

        Generated on {{ now()->format('d M Y H:i') }}.
    </div>
</body>
</html>