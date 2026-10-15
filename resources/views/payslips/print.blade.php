{{-- resources/views/payslips/print.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $payslip->payslip_number ?? 'Payroll Record' }}</title>

    <style>
        :root {
            --primary: #0d4154;
            --primary-dark: #092f3d;
            --accent: #1b718e;
            --soft: #eaf3f6;
            --border: #d8e4e8;
            --text: #243746;
            --muted: #647783;
            --light: #f6f9fb;
            --white: #ffffff;
            --danger: #a52d35;
        }

        * {
            box-sizing: border-box;
        }

        html {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: var(--text);
            -webkit-text-size-adjust: 100%;
        }

        body {
            margin: 0;
            padding: 24px;
            background: #edf2f5;
            line-height: 1.45;
        }

        button,
        a {
            font: inherit;
        }

        .toolbar {
            max-width: 1000px;
            margin: 0 auto 18px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .toolbar-note {
            color: var(--muted);
            font-size: 12px;
        }

        .toolbar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .toolbar-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 9px 15px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--white);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar-button.primary {
            color: var(--white);
            background: var(--primary);
            border-color: var(--primary);
        }

        .payslip {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(20, 48, 60, .08);
            overflow-wrap: anywhere;
        }

        /* Document header */

        .document-header {
            display: table;
            width: 100%;
            table-layout: fixed;
            padding-bottom: 19px;
            border-bottom: 3px solid var(--primary);
        }

        .company-block,
        .document-label {
            display: table-cell;
            vertical-align: top;
        }

        .company-block {
            width: 62%;
            padding-right: 18px;
        }

        .brand-line {
            display: table;
            margin-bottom: 12px;
        }

        .brand-mark {
            display: table-cell;
            width: 39px;
            height: 39px;
            vertical-align: middle;
            text-align: center;
            background: var(--primary);
            color: var(--white);
            border-radius: 8px;
            font-size: 18px;
            font-weight: 800;
        }

        .brand-copy {
            display: table-cell;
            padding-left: 10px;
            vertical-align: middle;
        }

        .brand-name {
            margin: 0;
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .brand-caption {
            margin-top: 2px;
            color: var(--muted);
            font-size: 10px;
        }

        .company-name {
            margin: 0 0 5px;
            color: var(--primary);
            font-size: 22px;
            line-height: 1.25;
            font-weight: 800;
            overflow-wrap: break-word;
        }

        .company-details {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.65;
            overflow-wrap: break-word;
        }

        .document-label {
            width: 38%;
            text-align: right;
            overflow-wrap: break-word;
        }

        .eyebrow {
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .document-label h1 {
            margin: 0 0 7px;
            color: var(--primary);
            font-size: 31px;
            line-height: 1.1;
            letter-spacing: 1px;
        }

        .payslip-number {
            margin-bottom: 9px;
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border: 1px solid #d5e7ec;
            border-radius: 20px;
            background: var(--soft);
            color: var(--primary);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .status.cancelled,
        .status.void,
        .status.reversed {
            border-color: #f2d1d4;
            background: #fbeaec;
            color: var(--danger);
        }

        /* Payroll overview */

        .summary-strip {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin: 17px 0;
            border-spacing: 5px 0;
        }

        .summary-item {
            display: table-cell;
            width: 33.333%;
            padding: 12px;
            vertical-align: top;
            border: 1px solid var(--border);
            border-top: 3px solid var(--accent);
            border-radius: 5px;
            background: var(--light);
            overflow-wrap: break-word;
        }

        .summary-label {
            display: block;
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .summary-value {
            display: block;
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: break-word;
        }

        /* Sections */

        .section {
            margin-top: 19px;
        }

        .section-heading {
            margin: 0 0 9px;
            padding-bottom: 7px;
            border-bottom: 1px solid var(--border);
            color: var(--primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .section-caption {
            float: right;
            color: var(--muted);
            font-size: 9px;
            font-weight: 400;
            letter-spacing: 0;
            text-transform: none;
        }

        /* Employee information */

        .employee-grid,
        .payment-grid {
            width: 100%;
            font-size: 0;
        }

        .employee-field,
        .payment-field {
            display: inline-block;
            width: 50%;
            padding: 7px 8px 7px 0;
            vertical-align: top;
            font-size: 13px;
            overflow-wrap: break-word;
        }

        .field-label {
            display: block;
            margin-bottom: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .field-value {
            display: block;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: break-word;
        }

        /* Earnings and deductions */

        .tables-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
            border-spacing: 0;
        }

        .table-column {
            display: table-cell;
            width: 50%;
            padding: 0 5px;
            vertical-align: top;
        }

        .financial-table {
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            border: 1px solid var(--border);
            font-size: 11px;
        }

        .financial-table th {
            padding: 9px 7px;
            background: var(--primary);
            color: var(--white);
            font-size: 9px;
            font-weight: 800;
            text-align: left;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        .financial-table th:first-child,
        .financial-table td:first-child {
            width: 62%;
            text-align: left;
        }

        .financial-table th:last-child,
        .financial-table td:last-child {
            width: 38%;
            text-align: right;
        }

        .financial-table td {
            padding: 8px 7px;
            border-bottom: 1px solid #e9eff2;
            vertical-align: top;
            line-height: 1.35;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .financial-table tbody tr:nth-child(even) td {
            background: #f8fafb;
        }

        .financial-table .amount {
            white-space: nowrap;
            overflow-wrap: normal;
            word-wrap: normal;
            font-size: 10px;
            font-variant-numeric: tabular-nums;
        }

        .financial-table .total-row td {
            background: var(--soft) !important;
            border-top: 2px solid #c5dce4;
            border-bottom: 0;
            color: var(--primary);
            font-weight: 800;
        }

        .financial-table .empty-row td {
            padding: 13px 7px;
            color: var(--muted);
            font-style: italic;
        }

        /* Net pay */

        .net-pay-panel {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-top: 17px;
            padding: 17px 19px;
            border-radius: 7px;
            background: var(--primary);
            color: var(--white);
        }

        .net-pay-copy,
        .net-pay-amount-cell {
            display: table-cell;
            vertical-align: middle;
        }

        .net-pay-label {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .net-pay-caption {
            margin-top: 5px;
            color: #d5e8ee;
            font-size: 10px;
        }

        .net-pay-amount-cell {
            width: 55%;
            padding-left: 8px;
            text-align: right;
        }

        .net-pay-amount {
            font-size: 25px;
            font-weight: 800;
            line-height: 1.2;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        /* Payment information */

        .payment-field {
            border-bottom: 1px solid #edf1f3;
        }

        /* Employer contributions */

        .employer-cost {
            margin-top: 17px;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fbfcfd;
        }

        .employer-cost-heading {
            margin-bottom: 10px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        .employer-cost-note {
            margin: -4px 0 9px;
            color: var(--muted);
            font-size: 10px;
        }

        .employer-cost-table {
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .employer-cost-table td {
            width: 33.333%;
            padding: 7px 7px 7px 0;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .cost-label {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.35;
            overflow-wrap: break-word;
        }

        .cost-value {
            display: block;
            color: var(--text);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* Footer */

        .footer {
            display: table;
            width: 100%;
            table-layout: fixed;
            margin-top: 21px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 9px;
            line-height: 1.55;
        }

        .footer-note,
        .footer-generated {
            display: table-cell;
            vertical-align: bottom;
            overflow-wrap: break-word;
        }

        .footer-note {
            width: 68%;
            padding-right: 12px;
        }

        .footer-generated {
            width: 32%;
            text-align: right;
        }

        .confidential-note {
            margin-top: 7px;
            color: var(--primary);
            font-size: 9px;
            font-weight: 700;
        }

        /* Small-screen browser view */

        @media screen and (max-width: 650px) {
            body {
                padding: 8px;
            }

            .payslip {
                padding: 16px;
                border-radius: 7px;
            }

            .toolbar {
                align-items: flex-start;
            }

            .toolbar-actions {
                width: 100%;
            }

            .toolbar-button {
                flex: 1;
            }

            .document-header,
            .company-block,
            .document-label {
                display: block;
                width: 100%;
            }

            .company-block {
                padding-right: 0;
            }

            .document-label {
                margin-top: 20px;
                text-align: left;
            }

            .document-label h1 {
                font-size: 27px;
            }

            .summary-strip,
            .summary-item {
                display: block;
                width: 100%;
            }

            .summary-item {
                margin-bottom: 7px;
            }

            .tables-grid,
            .table-column {
                display: block;
                width: 100%;
            }

            .table-column {
                padding: 0;
            }

            .table-column + .table-column {
                margin-top: 18px;
            }

            .employee-field,
            .payment-field {
                width: 100%;
            }

            .net-pay-panel,
            .net-pay-copy,
            .net-pay-amount-cell {
                display: block;
                width: 100%;
            }

            .net-pay-amount-cell {
                margin-top: 10px;
                padding-left: 0;
                text-align: left;
            }

            .net-pay-amount {
                font-size: 23px;
            }

            .employer-cost-table,
            .employer-cost-table tbody,
            .employer-cost-table tr,
            .employer-cost-table td {
                display: block;
                width: 100%;
            }

            .employer-cost-table td {
                padding: 6px 0;
            }

            .footer,
            .footer-note,
            .footer-generated {
                display: block;
                width: 100%;
                text-align: left;
            }

            .footer-generated {
                margin-top: 10px;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | A4 print and DomPDF layout
        |--------------------------------------------------------------------------
        | The 12mm page margin protects content from printer/PDF edge clipping.
        | Inner padding is kept small so the payslip remains compact.
        */

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            html,
            body {
                width: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                color: var(--text);
                font-size: 10px;
                line-height: 1.3;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print,
            .toolbar {
                display: none !important;
            }

            .payslip {
                display: block;
                width: 100% !important;
                max-width: 100% !important;
                min-height: 0 !important;
                margin: 0 auto !important;
                padding: 2mm 1mm !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                overflow: visible !important;
                box-sizing: border-box !important;
            }

            .document-header {
                padding-bottom: 8px;
            }

            .company-block {
                padding-right: 10px;
            }

            .brand-line {
                margin-bottom: 7px;
            }

            .brand-mark {
                width: 30px;
                height: 30px;
                font-size: 14px;
            }

            .brand-copy {
                padding-left: 7px;
            }

            .brand-name {
                font-size: 11px;
            }

            .brand-caption {
                font-size: 8px;
            }

            .company-name {
                font-size: 16px;
            }

            .company-details {
                font-size: 8px;
                line-height: 1.4;
            }

            .eyebrow {
                font-size: 8px;
                letter-spacing: .6px;
            }

            .document-label h1 {
                font-size: 23px;
            }

            .payslip-number {
                margin-bottom: 5px;
                font-size: 9px;
            }

            .status {
                padding: 3px 7px;
                font-size: 8px;
            }

            .summary-strip {
                margin: 9px 0;
                border-spacing: 4px 0;
            }

            .summary-item {
                padding: 7px;
            }

            .summary-label {
                margin-bottom: 3px;
                font-size: 7px;
            }

            .summary-value {
                font-size: 9px;
            }

            .section {
                margin-top: 9px;
            }

            .section-heading {
                margin-bottom: 4px;
                padding-bottom: 4px;
                font-size: 9px;
            }

            .section-caption {
                font-size: 7px;
            }

            .employee-field,
            .payment-field {
                padding: 3px 6px 3px 0;
            }

            .field-label {
                margin-bottom: 2px;
                font-size: 8px;
            }

            .field-value {
                font-size: 9px;
            }

            .tables-grid {
                width: 100%;
                border-spacing: 0;
            }

            .table-column {
                width: 50%;
                padding: 0 3px;
            }

            .financial-table {
                width: 100%;
                font-size: 9px;
            }

            .financial-table th {
                padding: 5px 5px;
                font-size: 7px;
            }

            .financial-table td {
                padding: 4px 5px;
                font-size: 8px;
                line-height: 1.2;
            }

            .financial-table .amount {
                font-size: 8px;
            }

            .financial-table .empty-row td {
                padding: 7px 5px;
            }

            .net-pay-panel {
                margin-top: 9px;
                padding: 9px 11px;
            }

            .net-pay-label {
                font-size: 11px;
            }

            .net-pay-caption {
                margin-top: 3px;
                font-size: 8px;
            }

            .net-pay-amount-cell {
                padding-left: 5px;
            }

            .net-pay-amount {
                font-size: 19px;
            }

            .employer-cost {
                margin-top: 9px;
                padding: 7px 9px;
            }

            .employer-cost-heading {
                margin-bottom: 5px;
                font-size: 8px;
            }

            .employer-cost-note {
                margin-bottom: 5px;
                font-size: 7px;
            }

            .employer-cost-table td {
                padding: 3px 5px 3px 0;
            }

            .cost-label {
                margin-bottom: 2px;
                font-size: 7px;
            }

            .cost-value {
                font-size: 8px;
            }

            .footer {
                margin-top: 9px;
                padding-top: 6px;
                font-size: 7px;
                line-height: 1.4;
            }

            .footer-note {
                padding-right: 8px;
            }

            .confidential-note {
                margin-top: 4px;
                font-size: 7px;
            }

            /*
             * Prevent common layout blocks from splitting across pages.
             * The layout remains compact, but page margins are not removed.
             */
            .document-header,
            .summary-strip,
            .employee-grid,
            .net-pay-panel,
            .employer-cost,
            .footer {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .financial-table tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            table {
                max-width: 100%;
            }

            th,
            td {
                overflow-wrap: break-word;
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
    | Prepare payslip data
    |--------------------------------------------------------------------------
    | Use stored payslip/run-item amounts wherever available.
    | This view does not recalculate statutory payroll rates.
    */

    $employee = $payslip->employee ?? null;
    $payrollRun = $payslip->payrollRun ?? null;
    $payrollPeriod = $payrollRun?->payrollPeriod ?? $payslip->payrollPeriod ?? null;
    $runItem = $payslip->payrollRunItem ?? null;
    $company = $payslip->company ?? null;

    $metadata = $payslip->metadata ?? [];

    if (is_string($metadata)) {
        $decodedMetadata = json_decode($metadata, true);
        $metadata = is_array($decodedMetadata) ? $decodedMetadata : [];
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

    $companyName = data_get($metadata, 'company_name')
        ?: data_get($company, 'name')
        ?: data_get($payslip, 'company_name')
        ?: config('app.name', 'Dieterai Payroll');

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
            // Fall back to the stored snapshot.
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
        data_get(
            $payslip,
            'other_employer_contributions',
            data_get($runItem, 'other_employer_contributions', 0)
        )
    );

    $totalEmployerContributions = $amount(
        data_get(
            $payslip,
            'total_employer_contributions',
            data_get($runItem, 'total_employer_contributions', 0)
        )
    );

    $totalEmploymentCost = $amount(
        data_get(
            $payslip,
            'total_employment_cost',
            data_get($runItem, 'total_employment_cost', 0)
        )
    );

    /*
     * Add Basic Salary only when the earnings list does not already
     * contain a matching Basic Salary row.
     */
    if ($basicSalary > 0) {
        $hasBasic = false;

        foreach ($earnings as $row) {
            if (
                str_contains(strtolower($row['label']), 'basic')
                && abs($row['amount'] - $basicSalary) < 0.01
            ) {
                $hasBasic = true;
                break;
            }
        }

        if (!$hasBasic) {
            array_unshift($earnings, [
                'label' => 'Basic Salary',
                'amount' => $basicSalary,
            ]);
        }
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

    /*
     * Add statutory rows only if they are absent from the snapshot.
     */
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
    $ensureDeductionRow('Other Deductions', $otherDeductions);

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
        $employerNssf
        + $employerHousingLevy
        + $employerShif
        + $employerPension
        + $otherEmployerContributions;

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

    if ($employerNssf > 0) {
        $employerCostRows[] = ['Employer NSSF', $employerNssf];
    }

    if ($employerHousingLevy > 0) {
        $employerCostRows[] = ['Employer Housing Levy', $employerHousingLevy];
    }

    if ($employerShif > 0) {
        $employerCostRows[] = ['Employer SHIF', $employerShif];
    }

    if ($employerPension > 0) {
        $employerCostRows[] = ['Employer Pension', $employerPension];
    }

    if ($otherEmployerContributions > 0) {
        $employerCostRows[] = ['Other Employer Contributions', $otherEmployerContributions];
    }

    if ($totalEmployerContributions > 0) {
        $employerCostRows[] = ['Total Employer Contributions', $totalEmployerContributions];
    }

    if ($totalEmploymentCost > 0) {
        $employerCostRows[] = ['Total Employment Cost', $totalEmploymentCost];
    }

    $employerCostChunks = array_chunk($employerCostRows, 3);
@endphp

<div class="toolbar no-print">
    <div class="toolbar-note">
        <strong>Dieterai Payroll</strong> · A4 print-ready payslip
    </div>

    <div class="toolbar-actions">
        @if (\Illuminate\Support\Facades\Route::has('payslips.show'))
            <a href="{{ route('payslips.show', $payslip) }}" class="toolbar-button">
                Back to Payslip
            </a>
        @endif

        <button
            type="button"
            class="toolbar-button primary"
            onclick="window.print()"
        >
            Print / Save PDF
        </button>
    </div>
</div>

<main class="payslip">
    <header class="document-header">
        <div class="company-block">
            <div class="brand-line">
                <div class="brand-mark">D</div>

                <div class="brand-copy">
                    <p class="brand-name">Dieterai Payroll</p>
                    <div class="brand-caption">Payroll Management</div>
                </div>
            </div>

            <h2 class="company-name">{{ $companyName }}</h2>

            <div class="company-details">
                @if ($companyAddress)
                    <div>{{ $companyAddress }}</div>
                @endif

                @if ($companyPhone)
                    <span>{{ $companyPhone }}</span>
                @endif

                @if ($companyPhone && $companyEmail)
                    <span> · </span>
                @endif

                @if ($companyEmail)
                    <span>{{ $companyEmail }}</span>
                @endif

                @if ($companyPin)
                    <div>KRA PIN: {{ $companyPin }}</div>
                @endif
            </div>
        </div>

        <div class="document-label">
            <div class="eyebrow">Confidential payroll document</div>
            <h1>PAYSLIP</h1>

            <div class="payslip-number">
                Ref: {{ $payslip->payslip_number ?? '—' }}
            </div>

            <span class="status {{ $statusClass }}">
                {{ ucfirst($status) }}
            </span>
        </div>
    </header>

    <section class="summary-strip">
        <div class="summary-item">
            <span class="summary-label">Payroll period</span>
            <span class="summary-value">{{ $periodName }}</span>
        </div>

        <div class="summary-item">
            <span class="summary-label">Period covered</span>
            <span class="summary-value">
                @if ($periodStart || $periodEnd)
                    {{ $formatDate($periodStart) }} – {{ $formatDate($periodEnd) }}
                @else
                    {{ $periodName }}
                @endif
            </span>
        </div>

        <div class="summary-item">
            <span class="summary-label">Payment date</span>
            <span class="summary-value">{{ $formatDate($payDate) }}</span>
        </div>
    </section>

    <section class="section">
        <h3 class="section-heading">
            Employee information
            <span class="section-caption">Confidential employee record</span>
        </h3>

        <div class="employee-grid">
            <div class="employee-field">
                <span class="field-label">Employee name</span>
                <span class="field-value">{{ $employeeName }}</span>
            </div>

            <div class="employee-field">
                <span class="field-label">Employee number</span>
                <span class="field-value">{{ $employeeNumber }}</span>
            </div>

            @if ($department)
                <div class="employee-field">
                    <span class="field-label">Department</span>
                    <span class="field-value">{{ $department }}</span>
                </div>
            @endif

            @if ($jobTitle)
                <div class="employee-field">
                    <span class="field-label">Job title</span>
                    <span class="field-value">{{ $jobTitle }}</span>
                </div>
            @endif

            @if ($nationalId)
                <div class="employee-field">
                    <span class="field-label">National ID</span>
                    <span class="field-value">{{ $nationalId }}</span>
                </div>
            @endif

            @if ($kraPin)
                <div class="employee-field">
                    <span class="field-label">Employee KRA PIN</span>
                    <span class="field-value">{{ $kraPin }}</span>
                </div>
            @endif

            @if ($nssfNumber)
                <div class="employee-field">
                    <span class="field-label">NSSF number</span>
                    <span class="field-value">{{ $nssfNumber }}</span>
                </div>
            @endif

            @if ($shifNumber)
                <div class="employee-field">
                    <span class="field-label">SHIF number</span>
                    <span class="field-value">{{ $shifNumber }}</span>
                </div>
            @endif
        </div>
    </section>

    <section class="section">
        <table class="tables-grid">
            <tbody>
                <tr>
                    <td class="table-column">
                        <h3 class="section-heading">Earnings</h3>

                        <table class="financial-table">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Amount ({{ $currency }})</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($earnings as $earning)
                                    <tr>
                                        <td>{{ $earning['label'] }}</td>
                                        <td class="amount">
                                            {{ number_format($earning['amount'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="2">No earnings recorded.</td>
                                    </tr>
                                @endforelse

                                <tr class="total-row">
                                    <td>Gross Pay</td>
                                    <td class="amount">
                                        {{ number_format($earningsTotal, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>

                    <td class="table-column">
                        <h3 class="section-heading">Deductions</h3>

                        <table class="financial-table">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Amount ({{ $currency }})</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($deductions as $deduction)
                                    <tr>
                                        <td>{{ $deduction['label'] }}</td>
                                        <td class="amount">
                                            {{ number_format($deduction['amount'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="2">No deductions recorded.</td>
                                    </tr>
                                @endforelse

                                <tr class="total-row">
                                    <td>Total Deductions</td>
                                    <td class="amount">
                                        {{ number_format($totalDeductions, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="net-pay-panel">
        <div class="net-pay-copy">
            <div class="net-pay-label">Net pay</div>
            <div class="net-pay-caption">
                Take-home pay after recorded employee deductions
            </div>
        </div>

        <div class="net-pay-amount-cell">
            <div class="net-pay-amount">{{ $formatMoney($netPay) }}</div>
        </div>
    </section>

    @if ($paymentMethod || $paymentReference)
        <section class="section">
            <h3 class="section-heading">Payment information</h3>

            <div class="payment-grid">
                @if ($paymentMethod)
                    <div class="payment-field">
                        <span class="field-label">Payment method</span>
                        <span class="field-value">{{ $paymentMethod }}</span>
                    </div>
                @endif

                @if ($paymentReference)
                    <div class="payment-field">
                        <span class="field-label">Payment reference</span>
                        <span class="field-value">{{ $paymentReference }}</span>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if (count($employerCostRows) > 0)
        <section class="employer-cost">
            <div class="employer-cost-heading">
                Employer contributions and employment cost
            </div>

            <div class="employer-cost-note">
                These are employer-side costs and are not additional deductions from the employee's net pay.
            </div>

            <table class="employer-cost-table">
                <tbody>
                    @foreach ($employerCostChunks as $costRow)
                        <tr>
                            @foreach ($costRow as $cost)
                                <td>
                                    <span class="cost-label">{{ $cost[0] }}</span>
                                    <span class="cost-value">
                                        {{ $formatMoney($cost[1]) }}
                                    </span>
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

    <footer class="footer">
        <div class="footer-note">
            This payslip is a confidential payroll record generated for
            {{ $companyName }}. Please retain it for your personal records.
            If you notice a discrepancy, contact your payroll administrator.

            <div class="confidential-note">
                CONFIDENTIAL · For the named employee and authorised payroll personnel only.
            </div>
        </div>

        <div class="footer-generated">
            @if ($issuedBy)
                <div>Issued by: {{ $issuedBy }}</div>
            @endif

            @if ($issuedAt)
                <div>Record date: {{ $formatDate($issuedAt) }}</div>
            @endif

            <div>Printed: {{ now()->format('d M Y, H:i') }}</div>
        </div>
    </footer>
</main>

</body>
</html>