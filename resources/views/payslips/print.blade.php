<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip - {{ $payslip->payslip_number ?? 'Payroll Record' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --brand: #0d4154;
            --brand-dark: #092f3e;
            --brand-light: #eaf1f4;
            --text: #253640;
            --muted: #71818a;
            --border: #dce5e9;
            --surface: #f6f9fa;
            --success: #24734b;
            --danger: #a52f35;
        }

        @page {
            size: A4 portrait;
            margin: 6mm;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #edf2f4;
            color: var(--text);
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
        }

        body {
            padding: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .toolbar {
            width: 198mm;
            max-width: 96%;
            margin: 0 auto 15px;
            padding: 12px 16px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 6px;
        }

        .toolbar td {
            vertical-align: middle;
        }

        .toolbar-title {
            color: var(--brand);
            font-weight: bold;
            font-size: 12px;
        }

        .toolbar-subtitle {
            margin-top: 2px;
            color: var(--muted);
            font-size: 9px;
        }

        .toolbar-button {
            display: inline-block;
            margin-left: 5px;
            padding: 8px 13px;
            border: 1px solid var(--border);
            border-radius: 4px;
            color: var(--brand);
            text-decoration: none;
            font-size: 10px;
            font-weight: bold;
        }

        .toolbar-button.primary {
            border-color: var(--brand);
            background: var(--brand);
            color: #fff;
        }

        .payslip {
            width: 198mm;
            max-width: 96%;
            margin: auto;
            padding: 10mm;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 5px;
        }

        /* HEADER */

        .document-header {
            border-bottom: 3px solid var(--brand);
        }

        .document-header td {
            padding-bottom: 12px;
            vertical-align: top;
        }

        .company-block {
            width: 65%;
            padding-right: 12px;
        }

        .document-block {
            width: 35%;
            text-align: right;
        }

        .brand-mark {
            display: inline-block;
            width: 31px;
            height: 31px;
            line-height: 31px;
            background: var(--brand);
            color: #fff;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            border-radius: 4px;
        }

        .brand-name {
            padding-left: 8px;
            color: var(--brand);
            font-size: 13px;
            font-weight: bold;
            vertical-align: middle;
        }

        .brand-caption {
            padding-left: 8px;
            color: var(--muted);
            font-size: 7.5px;
            vertical-align: middle;
        }

        .company-name {
            margin: 9px 0 3px;
            color: #1d3039;
            font-size: 14px;
            font-weight: bold;
        }

        .company-details {
            color: var(--muted);
            font-size: 8px;
            line-height: 1.4;
        }

        .document-eyebrow {
            margin-top: 2px;
            color: var(--muted);
            font-size: 7px;
            font-weight: bold;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .document-title {
            margin: 4px 0 2px;
            color: var(--brand);
            font-size: 24px;
            line-height: 1.05;
            font-weight: bold;
        }

        .document-reference {
            color: var(--muted);
            font-size: 8px;
        }

        .status {
            display: inline-block;
            margin-top: 5px;
            padding: 3px 7px;
            border-radius: 3px;
            background: #eaf5ee;
            color: var(--success);
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status.cancelled,
        .status.void,
        .status.reversed {
            background: #fff0f0;
            color: var(--danger);
        }

        /* PAYROLL PERIOD */

        .period-panel {
            margin-top: 10px;
            background: var(--brand-light);
            border: 1px solid #dce8ed;
            border-radius: 4px;
        }

        .period-panel td {
            width: 33.333%;
            padding: 7px 9px;
            vertical-align: top;
            border-right: 1px solid #d5e2e7;
        }

        .period-panel td:last-child {
            border-right: 0;
        }

        .label {
            display: block;
            margin-bottom: 2px;
            color: var(--muted);
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .value {
            display: block;
            color: var(--brand-dark);
            font-size: 9px;
            font-weight: bold;
        }

        /* SECTION HEADINGS */

        .section {
            margin-top: 11px;
        }

        .section-heading {
            margin: 0 0 5px;
            padding-bottom: 4px;
            border-bottom: 1px solid var(--border);
            color: var(--brand);
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .section-caption {
            float: right;
            color: var(--muted);
            font-size: 7px;
            font-weight: normal;
            letter-spacing: 0;
            text-transform: none;
        }

        /* EMPLOYEE DETAILS */

        .employee-panel {
            border: 1px solid var(--border);
            border-radius: 4px;
        }

        .employee-panel td {
            width: 50%;
            padding: 6px 8px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }

        .employee-panel tr:last-child td {
            border-bottom: 0;
        }

        .employee-panel td + td {
            border-left: 1px solid var(--border);
        }

        .employee-value {
            color: #263c46;
            font-size: 9px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        /* FINANCIAL TABLES */

        .financial-layout {
            margin-top: 11px;
            table-layout: fixed;
        }

        .financial-column {
            width: 50%;
            padding-right: 5px;
            vertical-align: top;
        }

        .financial-column.right {
            padding-right: 0;
            padding-left: 5px;
        }

        .financial-table {
            border: 1px solid var(--border);
            border-radius: 4px;
            table-layout: fixed;
        }

        .financial-table th {
            padding: 6px 6px;
            background: var(--brand);
            color: #fff;
            font-size: 7px;
            font-weight: bold;
            text-align: left;
        }

        .financial-table th:last-child {
            text-align: right;
        }

        .financial-table td {
            padding: 5px 6px;
            border-bottom: 1px solid #edf1f3;
            color: #33454e;
            font-size: 7.5px;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .financial-table tr.alternate td {
            background: #f7f9fa;
        }

        .financial-table td.amount {
            text-align: right;
            white-space: nowrap;
            font-weight: bold;
        }

        .financial-table .total-row td {
            padding: 6px;
            border-top: 2px solid #c7d8df;
            border-bottom: 0;
            background: var(--brand-light);
            color: var(--brand);
            font-weight: bold;
            font-size: 8px;
        }

        .financial-table .empty-row td {
            padding: 8px 6px;
            color: var(--muted);
            font-style: italic;
        }

        /* NET PAY */

        .net-pay-panel {
            margin-top: 11px;
            background: var(--brand);
            border-radius: 5px;
        }

        .net-pay-panel td {
            padding: 10px 13px;
            color: #fff;
            vertical-align: middle;
        }

        .net-pay-copy {
            width: 60%;
        }

        .net-pay-amount-cell {
            width: 40%;
            text-align: right;
        }

        .net-pay-label {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .net-pay-caption {
            margin-top: 2px;
            color: #d9e8ed;
            font-size: 7px;
        }

        .net-pay-amount {
            font-size: 17px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        /* PAYMENT DETAILS */

        .payment-panel {
            border: 1px solid var(--border);
            border-radius: 4px;
        }

        .payment-panel td {
            width: 50%;
            padding: 7px 8px;
            vertical-align: top;
        }

        .payment-panel td + td {
            border-left: 1px solid var(--border);
        }

        /* EMPLOYER COST */

        .employer-cost {
            margin-top: 10px;
            padding: 8px;
            background: #f8fafb;
            border: 1px solid var(--border);
            border-radius: 4px;
        }

        .employer-cost-heading {
            margin-bottom: 3px;
            color: var(--brand);
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .employer-cost-note {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 7px;
        }

        .employer-cost-table td {
            width: 33.333%;
            padding: 4px;
            border-bottom: 1px solid #e5ecef;
            vertical-align: top;
        }

        .cost-label {
            display: block;
            margin-bottom: 2px;
            color: var(--muted);
            font-size: 7px;
        }

        .cost-value {
            display: block;
            color: #243b46;
            font-size: 8px;
            font-weight: bold;
        }

        /* FOOTER */

        .footer {
            margin-top: 12px;
            padding-top: 7px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 7px;
            line-height: 1.35;
        }

        .footer td {
            vertical-align: bottom;
        }

        .footer-note {
            width: 68%;
            padding-right: 10px;
        }

        .footer-generated {
            width: 32%;
            text-align: right;
        }

        .confidential-note {
            margin-top: 4px;
            color: var(--brand);
            font-size: 6.5px;
            font-weight: bold;
        }

        .keep-together {
            page-break-inside: avoid;
        }

        @media screen {
            .payslip {
                box-shadow: 0 8px 28px rgba(13, 65, 84, .08);
            }
        }

        /* ONE-PAGE A4 PRINT LAYOUT */

        @media print {
            html, body {
                width: 100%;
                padding: 0 !important;
                margin: 0 !important;
                background: #fff !important;
                font-size: 8px !important;
                line-height: 1.2 !important;
            }

            .no-print {
                display: none !important;
            }

            .payslip {
                width: 100% !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            .document-header td {
                padding-bottom: 7px !important;
            }

            .brand-mark {
                width: 25px !important;
                height: 25px !important;
                line-height: 25px !important;
                font-size: 15px !important;
            }

            .brand-name {
                font-size: 10px !important;
            }

            .brand-caption,
            .company-details {
                font-size: 6.5px !important;
            }

            .company-name {
                margin: 5px 0 2px !important;
                font-size: 10px !important;
            }

            .document-eyebrow {
                font-size: 6px !important;
            }

            .document-title {
                margin: 2px 0 !important;
                font-size: 19px !important;
            }

            .document-reference {
                font-size: 6.5px !important;
            }

            .status {
                margin-top: 3px !important;
                padding: 2px 5px !important;
                font-size: 6px !important;
            }

            .period-panel {
                margin-top: 6px !important;
            }

            .period-panel td {
                padding: 4px 6px !important;
            }

            .label {
                margin-bottom: 1px !important;
                font-size: 6px !important;
            }

            .value {
                font-size: 7.5px !important;
            }

            .section {
                margin-top: 7px !important;
            }

            .section-heading {
                margin-bottom: 3px !important;
                padding-bottom: 3px !important;
                font-size: 7.5px !important;
            }

            .section-caption {
                font-size: 6px !important;
            }

            .employee-panel td {
                padding: 3px 6px !important;
            }

            .employee-value {
                font-size: 7.5px !important;
            }

            .financial-layout {
                margin-top: 7px !important;
            }

            .financial-column {
                padding-right: 4px !important;
            }

            .financial-column.right {
                padding-right: 0 !important;
                padding-left: 4px !important;
            }

            .financial-table th {
                padding: 4px 5px !important;
                font-size: 6.5px !important;
            }

            .financial-table td {
                padding: 3px 5px !important;
                font-size: 6.5px !important;
                line-height: 1.15 !important;
            }

            .financial-table .total-row td {
                padding: 4px 5px !important;
                font-size: 7px !important;
            }

            .financial-table .empty-row td {
                padding: 5px !important;
            }

            .net-pay-panel {
                margin-top: 7px !important;
            }

            .net-pay-panel td {
                padding: 7px 10px !important;
            }

            .net-pay-label {
                font-size: 10px !important;
            }

            .net-pay-caption {
                margin-top: 1px !important;
                font-size: 6px !important;
            }

            .net-pay-amount {
                font-size: 14px !important;
            }

            .payment-panel td {
                padding: 4px 6px !important;
            }

            .employer-cost {
                margin-top: 7px !important;
                padding: 6px !important;
            }

            .employer-cost-heading {
                font-size: 7px !important;
            }

            .employer-cost-note {
                margin-bottom: 3px !important;
                font-size: 6px !important;
            }

            .employer-cost-table td {
                padding: 3px !important;
            }

            .cost-label {
                font-size: 6px !important;
            }

            .cost-value {
                font-size: 7px !important;
            }

            .footer {
                margin-top: 7px !important;
                padding-top: 5px !important;
                font-size: 6px !important;
                line-height: 1.2 !important;
            }

            .confidential-note {
                margin-top: 3px !important;
                font-size: 5.5px !important;
            }

            .financial-table thead {
                display: table-header-group;
            }

            .financial-table tr,
            .period-panel,
            .employee-panel,
            .net-pay-panel,
            .employer-cost,
            .footer {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | Payslip data preparation
    |--------------------------------------------------------------------------
    | All financial values are read from existing payroll records.
    | This view does not recalculate payroll or statutory deductions.
    */

    $employee = $payslip->employee ?? null;
    $payrollRun = $payslip->payrollRun ?? null;
    $payrollPeriod = $payrollRun?->payrollPeriod ?? $payslip->payrollPeriod ?? null;
    $runItem = $payslip->payrollRunItem ?? null;
    $company = $payslip->company ?? null;

    $metadata = $payslip->metadata ?? [];

    if (is_string($metadata)) {
        $decoded = json_decode($metadata, true);
        $metadata = is_array($decoded) ? $decoded : [];
    }

    if (!is_array($metadata)) {
        $metadata = [];
    }

    $employeeName = data_get($metadata, 'employee_name')
        ?: data_get($payslip, 'employee_name')
        ?: data_get($employee, 'full_name')
        ?: trim(
            (string) data_get($employee, 'first_name', '') . ' ' .
            (string) data_get($employee, 'middle_name', '') . ' ' .
            (string) data_get($employee, 'last_name', '')
        );

    $employeeName = trim((string) $employeeName) ?: 'Employee';

    $employeeNumber = data_get($metadata, 'employee_number')
        ?: data_get($payslip, 'employee_number')
        ?: data_get($employee, 'employee_number')
        ?: data_get($employee, 'employee_no')
        ?: '—';

    $companyName = 'Drugnet Medical Centre';

    $companyAddress = data_get($metadata, 'company_address')
        ?: data_get($company, 'address')
        ?: data_get($company, 'postal_address');

    $companyPhone = data_get($metadata, 'company_phone')
        ?: data_get($company, 'phone');

    $companyEmail = data_get($metadata, 'company_email')
        ?: data_get($company, 'email');

    $companyPin = data_get($metadata, 'company_kra_pin')
        ?: data_get($company, 'kra_pin');

    $periodName = data_get($metadata, 'payroll_period')
        ?: data_get($payrollPeriod, 'name')
        ?: data_get($payrollPeriod, 'code')
        ?: 'Payroll Period';

    $periodStart = data_get($metadata, 'period_start')
        ?: data_get($payslip, 'period_start')
        ?: data_get($payrollPeriod, 'start_date');

    $periodEnd = data_get($metadata, 'period_end')
        ?: data_get($payslip, 'period_end')
        ?: data_get($payrollPeriod, 'end_date');

    $payDate = data_get($metadata, 'payment_date')
        ?: data_get($metadata, 'pay_date')
        ?: data_get($payslip, 'payment_date')
        ?: data_get($payslip, 'pay_date')
        ?: data_get($payrollRun, 'payment_date');

    $status = strtolower((string) ($payslip->status ?? 'issued'));

    $statusClass = in_array($status, ['cancelled', 'void', 'reversed'], true)
        ? $status
        : '';

    $formatDate = function ($value) {
        if (blank($value)) {
            return '—';
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)->format('d M Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    };

    $currency = data_get($metadata, 'currency')
        ?: data_get($company, 'currency')
        ?: 'KES';

    $formatMoney = function ($value) use ($currency) {
        return $currency . ' ' . number_format((float) ($value ?? 0), 2);
    };

    $amount = function ($value) {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_string($value)) {
            $clean = str_replace([',', ' '], '', $value);

            return is_numeric($clean) ? (float) $clean : 0.0;
        }

        return 0.0;
    };

    $toRows = function ($source) {
        if ($source instanceof \Illuminate\Support\Collection) {
            $source = $source->all();
        } elseif ($source instanceof \Illuminate\Contracts\Support\Arrayable) {
            $source = $source->toArray();
        } elseif (is_string($source)) {
            $decoded = json_decode($source, true);
            $source = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($source)) {
            return [];
        }

        $rows = [];

        foreach ($source as $key => $item) {
            if (is_object($item)) {
                $item = method_exists($item, 'toArray')
                    ? $item->toArray()
                    : (array) $item;
            }

            if (!is_array($item)) {
                if (is_numeric($item)) {
                    $rows[] = [
                        'label' => is_string($key)
                            ? str_replace('_', ' ', $key)
                            : 'Item',
                        'amount' => (float) $item,
                    ];
                }

                continue;
            }

            $label = $item['label']
                ?? $item['name']
                ?? $item['component_name']
                ?? $item['description']
                ?? $item['title']
                ?? (is_string($key) ? str_replace('_', ' ', $key) : 'Item');

            $value = $item['amount']
                ?? $item['total']
                ?? $item['value']
                ?? $item['calculated_amount']
                ?? $item['employee_amount']
                ?? 0;

            $rows[] = [
                'label' => trim((string) $label) ?: 'Item',
                'amount' => is_numeric($value) ? (float) $value : 0.0,
            ];
        }

        return $rows;
    };

    $readRows = function ($method, $field) use ($payslip, $toRows) {
        try {
            if (method_exists($payslip, $method)) {
                $result = $toRows($payslip->{$method}());

                if (count($result) > 0) {
                    return $result;
                }
            }
        } catch (\Throwable $e) {
            // Use saved snapshot.
        }

        return $toRows(data_get($payslip, $field));
    };

    $earnings = $readRows('earningsList', 'earnings');
    $deductions = $readRows('deductionsList', 'deductions');

    $basicSalary = $amount(
        data_get($payslip, 'basic_salary', data_get($runItem, 'basic_salary', 0))
    );

    $grossPay = $amount(
        data_get($payslip, 'gross_pay', data_get($runItem, 'gross_pay', 0))
    );

    $paye = $amount(data_get($payslip, 'paye', data_get($runItem, 'paye', 0)));
    $nssf = $amount(data_get($payslip, 'nssf', data_get($runItem, 'nssf', 0)));
    $shif = $amount(data_get($payslip, 'shif', data_get($runItem, 'shif', 0)));

    $housingLevy = $amount(
        data_get($payslip, 'housing_levy', data_get($runItem, 'housing_levy', 0))
    );

    $otherDeductions = $amount(
        data_get($payslip, 'other_deductions', data_get($runItem, 'other_deductions', 0))
    );

    $totalDeductions = $amount(
        data_get($payslip, 'total_deductions', data_get($runItem, 'total_deductions', 0))
    );

    $netPay = $amount(
        data_get($payslip, 'net_pay', data_get($runItem, 'net_pay', 0))
    );

    $employerNssf = $amount(
        data_get($payslip, 'employer_nssf', data_get($runItem, 'employer_nssf', 0))
    );

    $employerHousingLevy = $amount(
        data_get($payslip, 'employer_housing_levy', data_get($runItem, 'employer_housing_levy', 0))
    );

    $employerShif = $amount(
        data_get($payslip, 'employer_shif', data_get($runItem, 'employer_shif', 0))
    );

    $employerPension = $amount(
        data_get($payslip, 'employer_pension', data_get($runItem, 'employer_pension', 0))
    );

    $otherEmployerContributions = $amount(
        data_get($payslip, 'other_employer_contributions',
            data_get($runItem, 'other_employer_contributions', 0))
    );

    $totalEmployerContributions = $amount(
        data_get($payslip, 'total_employer_contributions',
            data_get($runItem, 'total_employer_contributions', 0))
    );

    $totalEmploymentCost = $amount(
        data_get($payslip, 'total_employment_cost',
            data_get($runItem, 'total_employment_cost', 0))
    );

    $hasEarningLabel = function ($needle) use (&$earnings) {
        foreach ($earnings as $row) {
            if (str_contains(mb_strtolower((string) ($row['label'] ?? '')), mb_strtolower($needle))) {
                return true;
            }
        }

        return false;
    };

    if ($basicSalary > 0 && !$hasEarningLabel('basic')) {
        array_unshift($earnings, [
            'label' => 'Basic Salary',
            'amount' => $basicSalary,
        ]);
    }

    $overtimeAmount = 0.0;

    foreach ([
        'overtime_amount',
        'overtime_pay',
        'overtime',
        'overtime_earnings',
        'total_overtime',
    ] as $overtimeField) {
        $candidate = $amount(
            data_get($payslip, $overtimeField, data_get($runItem, $overtimeField, 0))
        );

        if ($candidate > 0) {
            $overtimeAmount = $candidate;
            break;
        }
    }

    if ($overtimeAmount > 0 && !$hasEarningLabel('overtime')) {
        $earnings[] = [
            'label' => 'Overtime',
            'amount' => $overtimeAmount,
        ];
    }

    $deduplicateRows = function ($rows) {
        $seen = [];
        $result = [];

        foreach ($rows as $row) {
            $label = trim((string) ($row['label'] ?? 'Item'));
            $value = (float) ($row['amount'] ?? 0);

            $key = mb_strtolower($label) . '|' . number_format($value, 2, '.', '');

            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;

            $result[] = [
                'label' => $label,
                'amount' => $value,
            ];
        }

        return $result;
    };

    $earnings = $deduplicateRows($earnings);
    $deductions = $deduplicateRows($deductions);

    $ensureDeductionRow = function ($label, $value) use (&$deductions) {
        if ($value <= 0) {
            return;
        }

        foreach ($deductions as $row) {
            if (str_contains(strtolower($row['label']), strtolower($label))) {
                return;
            }
        }

        $deductions[] = [
            'label' => $label,
            'amount' => $value,
        ];
    };

    $ensureDeductionRow('PAYE', $paye);
    $ensureDeductionRow('NSSF', $nssf);
    $ensureDeductionRow('SHIF', $shif);
    $ensureDeductionRow('Housing Levy', $housingLevy);

    $hasDetailedOtherDeductionLines = false;

    foreach ($deductions as $row) {
        $label = mb_strtolower(trim((string) ($row['label'] ?? '')));

        if ($label !== '' && !in_array($label, [
            'paye', 'nssf', 'shif', 'housing levy',
            'loan deductions', 'advance deductions',
            'pension', 'unpaid leave', 'other deductions',
        ], true)) {
            $hasDetailedOtherDeductionLines = true;
            break;
        }
    }

    if (!$hasDetailedOtherDeductionLines) {
        $ensureDeductionRow('Other Deductions', $otherDeductions);
    }

    if (count($deductions) === 0 && $totalDeductions > 0) {
        $deductions[] = [
            'label' => 'Total Deductions',
            'amount' => $totalDeductions,
        ];
    }

    if (count($earnings) === 0 && $grossPay > 0) {
        $earnings[] = [
            'label' => 'Gross Earnings',
            'amount' => $grossPay,
        ];
    }

    $earningsTotal = $grossPay > 0
        ? $grossPay
        : array_sum(array_column($earnings, 'amount'));

    if ($totalDeductions <= 0 && count($deductions) > 0) {
        $totalDeductions = array_sum(array_column($deductions, 'amount'));
    }

    if ($netPay == 0 && ($earningsTotal > 0 || $totalDeductions > 0)) {
        $netPay = $earningsTotal - $totalDeductions;
    }

    $calculatedEmployerContributions =
        $employerNssf + $employerHousingLevy + $employerShif
        + $employerPension + $otherEmployerContributions;

    if ($totalEmployerContributions <= 0) {
        $totalEmployerContributions = $calculatedEmployerContributions;
    }

    if ($totalEmploymentCost <= 0) {
        $totalEmploymentCost = $earningsTotal + $totalEmployerContributions;
    }

    $department = data_get($metadata, 'department')
        ?: data_get($employee, 'department.name')
        ?: data_get($runItem, 'department_name');

    $jobTitle = data_get($metadata, 'job_title')
        ?: data_get($metadata, 'position')
        ?: data_get($employee, 'position.name')
        ?: data_get($employee, 'job_title');

    $nationalId = data_get($metadata, 'national_id')
        ?: data_get($employee, 'national_id')
        ?: data_get($employee, 'id_number');

    $kraPin = data_get($metadata, 'kra_pin')
        ?: data_get($employee, 'kra_pin');

    $nssfNumber = data_get($metadata, 'nssf_number')
        ?: data_get($employee, 'nssf_number');

    $shifNumber = data_get($metadata, 'shif_number')
        ?: data_get($employee, 'shif_number');

    $paymentMethod = data_get($metadata, 'payment_method')
        ?: data_get($payslip, 'payment_method')
        ?: data_get($runItem, 'payment_method');

    $paymentReference = data_get($metadata, 'payment_reference')
        ?: data_get($payslip, 'payment_reference')
        ?: data_get($runItem, 'payment_reference');

    $issuedBy = data_get($payslip, 'issuedBy.name')
        ?: data_get($metadata, 'issued_by');

    $issuedAt = data_get($payslip, 'issued_at')
        ?: data_get($payslip, 'created_at');

    $employerCostRows = [];

    foreach ([
        ['Employer NSSF', $employerNssf],
        ['Employer Housing Levy', $employerHousingLevy],
        ['Employer SHIF', $employerShif],
        ['Employer Pension', $employerPension],
        ['Other Employer Contributions', $otherEmployerContributions],
        ['Total Employer Contributions', $totalEmployerContributions],
        ['Total Employment Cost', $totalEmploymentCost],
    ] as [$label, $value]) {
        if ($value > 0) {
            $employerCostRows[] = [$label, $value];
        }
    }

    $employerCostChunks = array_chunk($employerCostRows, 3);
@endphp

<div class="toolbar no-print">
    <table>
        <tr>
            <td>
                <div class="toolbar-title">Drugnet Medical Centre</div>
                <div class="toolbar-subtitle">Professional payslip document</div>
            </td>
            <td style="text-align:right;">
                @if (\Illuminate\Support\Facades\Route::has('payslips.show'))
                    <a href="{{ route('payslips.show', $payslip) }}" class="toolbar-button">
                        Back
                    </a>
                @endif

                <a href="#" class="toolbar-button primary"
                   onclick="window.print(); return false;">
                    Print / Save PDF
                </a>
            </td>
        </tr>
    </table>
</div>

<main class="payslip">

    <table class="document-header">
        <tr>
            <td class="company-block">
                <table style="width:auto;">
                    <tr>
                        <td>
                            <span class="brand-mark">D</span>
                        </td>
                        <td>
                            <span class="brand-name">Drugnet Medical Centre</span><br>
                            <span class="brand-caption">Employee Payroll Statement</span>
                        </td>
                    </tr>
                </table>

                <h2 class="company-name">{{ $companyName }}</h2>

                <div class="company-details">
                    @if ($companyAddress)
                        {{ $companyAddress }}<br>
                    @endif

                    @if ($companyPhone)
                        {{ $companyPhone }}
                    @endif

                    @if ($companyPhone && $companyEmail)
                        &nbsp;|&nbsp;
                    @endif

                    @if ($companyEmail)
                        {{ $companyEmail }}
                    @endif

                    @if ($companyPin)
                        <br>KRA PIN: {{ $companyPin }}
                    @endif
                </div>
            </td>

            <td class="document-block">
                <div class="document-eyebrow">Confidential document</div>
                <h1 class="document-title">PAYSLIP</h1>

                <div class="document-reference">
                    Reference: {{ $payslip->payslip_number ?? '—' }}
                </div>

                <span class="status {{ $statusClass }}">
                    {{ ucfirst($status) }}
                </span>
            </td>
        </tr>
    </table>

    <table class="period-panel">
        <tr>
            <td>
                <span class="label">Payroll period</span>
                <span class="value">{{ $periodName }}</span>
            </td>

            <td>
                <span class="label">Period covered</span>
                <span class="value">
                    @if ($periodStart || $periodEnd)
                        {{ $formatDate($periodStart) }} – {{ $formatDate($periodEnd) }}
                    @else
                        {{ $periodName }}
                    @endif
                </span>
            </td>

            <td>
                <span class="label">Payment date</span>
                <span class="value">{{ $formatDate($payDate) }}</span>
            </td>
        </tr>
    </table>

    <section class="section">
        <h3 class="section-heading">
            Employee information
            <span class="section-caption">Employee payroll record</span>
        </h3>

        <table class="employee-panel">
            <tr>
                <td>
                    <span class="label">Employee name</span>
                    <span class="employee-value">{{ $employeeName }}</span>
                </td>

                <td>
                    <span class="label">Employee number</span>
                    <span class="employee-value">{{ $employeeNumber }}</span>
                </td>
            </tr>

            @if ($department || $jobTitle)
                <tr>
                    <td>
                        @if ($department)
                            <span class="label">Department</span>
                            <span class="employee-value">{{ $department }}</span>
                        @endif
                    </td>

                    <td>
                        @if ($jobTitle)
                            <span class="label">Job title</span>
                            <span class="employee-value">{{ $jobTitle }}</span>
                        @endif
                    </td>
                </tr>
            @endif

            @if ($nationalId || $kraPin)
                <tr>
                    <td>
                        @if ($nationalId)
                            <span class="label">National ID</span>
                            <span class="employee-value">{{ $nationalId }}</span>
                        @endif
                    </td>

                    <td>
                        @if ($kraPin)
                            <span class="label">Employee KRA PIN</span>
                            <span class="employee-value">{{ $kraPin }}</span>
                        @endif
                    </td>
                </tr>
            @endif

            @if ($nssfNumber || $shifNumber)
                <tr>
                    <td>
                        @if ($nssfNumber)
                            <span class="label">NSSF number</span>
                            <span class="employee-value">{{ $nssfNumber }}</span>
                        @endif
                    </td>

                    <td>
                        @if ($shifNumber)
                            <span class="label">SHIF number</span>
                            <span class="employee-value">{{ $shifNumber }}</span>
                        @endif
                    </td>
                </tr>
            @endif
        </table>
    </section>

    <table class="financial-layout">
        <tr>
            <td class="financial-column">
                <h3 class="section-heading">Earnings</h3>

                <table class="financial-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th style="text-align:right;">Amount ({{ $currency }})</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($earnings as $index => $earning)
                            <tr class="{{ $index % 2 ? 'alternate' : '' }}">
                                <td>{{ $earning['label'] }}</td>
                                <td class="amount">{{ number_format($earning['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="2">No earnings recorded.</td>
                            </tr>
                        @endforelse

                        <tr class="total-row">
                            <td>Total Earnings (Gross Pay)</td>
                            <td class="amount">{{ number_format($earningsTotal, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>

            <td class="financial-column right">
                <h3 class="section-heading">Deductions</h3>

                <table class="financial-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th style="text-align:right;">Amount ({{ $currency }})</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($deductions as $index => $deduction)
                            <tr class="{{ $index % 2 ? 'alternate' : '' }}">
                                <td>{{ $deduction['label'] }}</td>
                                <td class="amount">{{ number_format($deduction['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="2">No deductions recorded.</td>
                            </tr>
                        @endforelse

                        <tr class="total-row">
                            <td>Total deductions</td>
                            <td class="amount">{{ number_format($totalDeductions, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <table class="net-pay-panel keep-together">
        <tr>
            <td class="net-pay-copy">
                <div class="net-pay-label">Net salary payable</div>
                <div class="net-pay-caption">
                    Take-home pay after employee deductions
                </div>
            </td>

            <td class="net-pay-amount-cell">
                <div class="net-pay-amount">{{ $formatMoney($netPay) }}</div>
            </td>
        </tr>
    </table>

    @if ($paymentMethod || $paymentReference)
        <section class="section">
            <h3 class="section-heading">Payment information</h3>

            <table class="payment-panel">
                <tr>
                    <td>
                        @if ($paymentMethod)
                            <span class="label">Payment method</span>
                            <span class="employee-value">{{ $paymentMethod }}</span>
                        @endif
                    </td>

                    <td>
                        @if ($paymentReference)
                            <span class="label">Payment reference</span>
                            <span class="employee-value">{{ $paymentReference }}</span>
                        @endif
                    </td>
                </tr>
            </table>
        </section>
    @endif

    @if (count($employerCostRows) > 0)
        <section class="employer-cost keep-together">
            <div class="employer-cost-heading">
                Employer contributions and employment cost
            </div>

            <div class="employer-cost-note">
                Employer-side costs are not deductions from the employee's net salary.
            </div>

            <table class="employer-cost-table">
                <tbody>
                    @foreach ($employerCostChunks as $costRow)
                        <tr>
                            @foreach ($costRow as $cost)
                                <td>
                                    <span class="cost-label">{{ $cost[0] }}</span>
                                    <span class="cost-value">{{ $formatMoney($cost[1]) }}</span>
                                </td>
                            @endforeach

                            @for ($i = count($costRow); $i < 3; $i++)
                                <td></td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif

    <table class="footer keep-together">
        <tr>
            <td class="footer-note">
                This payslip is a confidential payroll record generated for
                {{ $companyName }}. Please retain it for your personal records.
                For any discrepancy, contact your payroll administrator.

                <div class="confidential-note">
                    CONFIDENTIAL — For the named employee and authorised payroll personnel only.
                </div>
            </td>

            <td class="footer-generated">
                @if ($issuedBy)
                    <div>Issued by: {{ $issuedBy }}</div>
                @endif

                @if ($issuedAt)
                    <div>Record date: {{ $formatDate($issuedAt) }}</div>
                @endif

                <div>Printed: {{ now()->format('d M Y, H:i') }}</div>
            </td>
        </tr>
    </table>

</main>
</body>
</html>