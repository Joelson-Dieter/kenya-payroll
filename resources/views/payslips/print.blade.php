<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip - {{ $payslip->payslip_number ?? 'Payroll Record' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        @page {
            size: A4 portrait;
            margin: 11mm 12mm;
        }

        * {
            box-sizing: border-box;
            
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #eef2f4;
            color: #253640;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
        }

        body {
            padding: 20px 0;
        }

        .toolbar {
            width: 186mm;
            max-width: 96%;
            margin: 0 auto 14px;
            padding: 10px 14px;
            background: #ffffff;
            border: 1px solid #dce5e9;
        }

        .toolbar table {
            width: 100%;
            border-collapse: collapse;
        }

        .toolbar td {
            vertical-align: middle;
        }

        .toolbar-note {
            color: #526873;
            font-size: 11px;
        }

        .toolbar-note strong {
            color: #0d4154;
        }

        .toolbar-button {
            display: inline-block;
            margin-left: 5px;
            padding: 7px 11px;
            border: 1px solid #d5e0e4;
            color: #0d4154;
            text-decoration: none;
            font-size: 10px;
            font-weight: bold;
        }

        .toolbar-button.primary {
            border-color: #0d4154;
            background: #0d4154;
            color: #ffffff;
        }

        .payslip {
            width: 186mm;
            max-width: 96%;
            margin: 0 auto;
            padding: 0;
            background: #ffffff;
        }

        table {
            border-spacing: 0;
        }

        .document-header {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            border-bottom: 3px solid #0d4154;
        }

        .document-header > tbody > tr > td {
            padding: 0 0 12px;
            vertical-align: top;
        }

        .company-block {
            width: 62%;
            padding-right: 14px !important;
        }

        .document-label {
            width: 38%;
            text-align: right;
        }

        .brand-table {
            margin-bottom: 10px;
            border-collapse: collapse;
        }

        .brand-mark {
            width: 32px;
            height: 32px;
            background: #0d4154;
            color: #ffffff;
            text-align: center;
            vertical-align: middle;
            font-size: 19px;
            font-weight: bold;
        }

        .brand-copy {
            padding-left: 8px;
            vertical-align: middle;
        }

        .brand-name {
            margin: 0;
            color: #0d4154;
            font-size: 13px;
            font-weight: bold;
        }

        .brand-caption {
            margin-top: 2px;
            color: #71838c;
            font-size: 8px;
        }

        .company-name {
            margin: 0 0 4px;
            color: #172f39;
            font-size: 13px;
            font-weight: bold;
        }

        .company-details {
            color: #61737d;
            font-size: 8px;
            line-height: 1.55;
        }

        .eyebrow {
            margin: 3px 0 4px;
            color: #6a7e87;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        .document-title {
            margin: 0;
            color: #0d4154;
            font-size: 25px;
            line-height: 1.2;
            font-weight: bold;
        }

        .payslip-number {
            margin-top: 5px;
            color: #526873;
            font-size: 9px;
        }

        .status {
            display: inline-block;
            margin-top: 7px;
            padding: 3px 8px;
            border: 1px solid #c8e4d4;
            background: #eef8f1;
            color: #236943;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status.cancelled,
        .status.void,
        .status.reversed {
            border-color: #f0caca;
            background: #fff1f1;
            color: #a62d2d;
        }

        .summary-table {
            width: 100%;
            margin-top: 12px;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .summary-table td {
            width: 33.333%;
            padding: 9px 10px;
            border: 1px solid #dce6ea;
            background: #f4f7f8;
            vertical-align: top;
        }

        .summary-table td + td {
            border-left: 0;
        }

        .summary-label,
        .field-label {
            display: block;
            margin-bottom: 3px;
            color: #6c7e87;
            font-size: 8px;
            font-weight: normal;
        }

        .summary-value {
            display: block;
            color: #173d4b;
            font-size: 10px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        .section {
            margin-top: 15px;
        }

        .section-heading {
            margin: 0 0 7px;
            padding-bottom: 5px;
            border-bottom: 1px solid #d8e3e7;
            color: #0d4154;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .section-caption {
            float: right;
            color: #83929a;
            font-size: 7px;
            font-weight: normal;
            text-transform: none;
        }

        .employee-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .employee-table td {
            width: 50%;
            padding: 7px 9px;
            border: 1px solid #e1e8eb;
            vertical-align: top;
        }

        .employee-table tr + tr td {
            border-top: 0;
        }

        .employee-table td + td {
            border-left: 0;
        }

        .field-value {
            display: block;
            color: #263e48;
            font-size: 10px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        .financial-layout {
            width: 100%;
            margin-top: 15px;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .financial-column {
            width: 50%;
            padding: 0 7px 0 0;
            vertical-align: top;
        }

        .financial-column.right {
            padding: 0 0 0 7px;
        }

        .financial-column .section-heading {
            min-height: 18px;
            margin-bottom: 6px;
        }

        .financial-table {
            width: 100%;
            table-layout: fixed;
            border: 1px solid #d8e4e8;
            border-collapse: collapse;
        }

        .financial-table th {
            padding: 7px 5px;
            background: #0d4154;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-align: left;
            vertical-align: middle;
        }

        .financial-table th.description,
        .financial-table td.description {
            width: 62%;
            text-align: left;
        }

        .financial-table th.amount,
        .financial-table td.amount {
            width: 38%;
            text-align: right;
        }

        .financial-table td {
            padding: 6px 5px;
            border-bottom: 1px solid #e9eff2;
            color: #243746;
            font-size: 8px;
            line-height: 1.35;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .financial-table tr.alternate td {
            background: #f6f9fb;
        }

        .financial-table td.amount {
            white-space: nowrap;
            font-size: 8px;
        }

        .financial-table .total-row td {
            padding-top: 8px;
            padding-bottom: 8px;
            border-top: 2px solid #c5dce4;
            border-bottom: 0;
            background: #eaf3f6;
            color: #0d4154;
            font-weight: bold;
        }

        .financial-table .empty-row td {
            padding: 10px 5px;
            color: #647783;
            font-style: italic;
        }

        .net-pay-panel {
            width: 100%;
            margin-top: 14px;
            border-collapse: collapse;
            background: #0d4154;
            color: #ffffff;
        }

        .net-pay-panel td {
            padding: 12px;
            background: #0d4154;
            color: #ffffff;
            vertical-align: middle;
        }

        .net-pay-copy {
            width: 58%;
        }

        .net-pay-amount-cell {
            width: 42%;
            text-align: right;
        }

        .net-pay-label {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .net-pay-caption {
            margin-top: 4px;
            color: #d5e8ee;
            font-size: 8px;
        }

        .net-pay-amount {
            font-size: 16px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        .payment-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .payment-table td {
            width: 50%;
            padding: 7px 8px 7px 0;
            border-bottom: 1px solid #edf1f3;
            vertical-align: top;
        }

        .employer-cost {
            margin-top: 13px;
            padding: 10px;
            border: 1px solid #d8e4e8;
            background: #fbfcfd;
        }

        .employer-cost-heading {
            margin-bottom: 4px;
            color: #0d4154;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .employer-cost-note {
            margin-bottom: 8px;
            color: #647783;
            font-size: 8px;
        }

        .employer-cost-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .employer-cost-table td {
            width: 33.333%;
            padding: 6px 5px 6px 0;
            border-bottom: 1px solid #e9eff2;
            vertical-align: top;
        }

        .cost-label {
            display: block;
            margin-bottom: 3px;
            color: #647783;
            font-size: 8px;
            overflow-wrap: break-word;
        }

        .cost-value {
            display: block;
            color: #243746;
            font-size: 9px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        .footer {
            width: 100%;
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #d8e4e8;
            color: #647783;
            font-size: 7px;
            line-height: 1.5;
            border-collapse: collapse;
        }

        .footer td {
            padding-top: 7px;
            vertical-align: bottom;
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
            margin-top: 5px;
            color: #0d4154;
            font-size: 7px;
            font-weight: bold;
        }

        .keep-together {
            page-break-inside: avoid;
        }

        .no-print {
            display: block;
        }

        @media screen {
            .payslip {
                padding: 13mm;
                border: 1px solid #e0e7ea;
                background: #ffffff;
            }
        }

        @media print {
            html, body {
                margin: 0;
                padding: 0;
                background: #ffffff;
            }

            .no-print {
                display: none !important;
            }

            .payslip {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
            }

            .financial-table thead {
                display: table-header-group;
            }

            .financial-table tr,
            .summary-table,
            .document-header,
            .net-pay-panel,
            .employer-cost,
            .footer {
                page-break-inside: avoid;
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
    | This view displays existing payroll figures. It does not calculate
    | statutory rates or change the saved payroll results.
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
        ?: 'â€”';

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
            return 'â€”';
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
    /*
     * Only show the aggregate Other Deductions row when no detailed
     * deduction components are available. Otherwise, the aggregate
     * would duplicate lines such as HELB and SACCO Contribution.
     */
    $hasDetailedOtherDeductionLines = false;

    foreach ($deductions as $row) {
        $label = mb_strtolower(trim((string) ($row['label'] ?? '')));

        if ($label === '') {
            continue;
        }

        if (!in_array($label, [
            'paye',
            'nssf',
            'shif',
            'housing levy',
            'loan deductions',
            'advance deductions',
            'pension',
            'unpaid leave',
            'other deductions',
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
    <table>
        <tr>
            <td class="toolbar-note">
                <strong>Dieterai Payroll</strong> &middot; Compact A4 payslip
            </td>
            <td style="text-align:right;">
                @if (\Illuminate\Support\Facades\Route::has('payslips.show'))
                    <a href="{{ route('payslips.show', $payslip) }}" class="toolbar-button">
                        Back
                    </a>
                @endif
                <a href="#" class="toolbar-button primary" onclick="window.print(); return false;">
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
                <table class="brand-table">
                    <tr>
                        <td class="brand-mark">D</td>
                        <td class="brand-copy">
                            <p class="brand-name">Dieterai Payroll</p>
                            <div class="brand-caption">Payroll Management</div>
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

            <td class="document-label">
                <div class="eyebrow">Confidential payroll document</div>
                <h1 class="document-title">PAYSLIP</h1>

                <div class="payslip-number">
                    Ref: {{ $payslip->payslip_number ?? 'â€”' }}
                </div>

                <span class="status {{ $statusClass }}">
                    {{ ucfirst($status) }}
                </span>
            </td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-label">Payroll period</span>
                <span class="summary-value">{{ $periodName }}</span>
            </td>
            <td>
                <span class="summary-label">Period covered</span>
                <span class="summary-value">
                    @if ($periodStart || $periodEnd)
                        {{ $formatDate($periodStart) }} - {{ $formatDate($periodEnd) }}
                    @else
                        {{ $periodName }}
                    @endif
                </span>
            </td>
            <td>
                <span class="summary-label">Payment date</span>
                <span class="summary-value">{{ $formatDate($payDate) }}</span>
            </td>
        </tr>
    </table>

    <section class="section">
        <h3 class="section-heading">
            Employee information
            <span class="section-caption">Confidential employee record</span>
        </h3>

        <table class="employee-table">
            <tr>
                <td>
                    <span class="field-label">Employee name</span>
                    <span class="field-value">{{ $employeeName }}</span>
                </td>
                <td>
                    <span class="field-label">Employee number</span>
                    <span class="field-value">{{ $employeeNumber }}</span>
                </td>
            </tr>

            @if ($department || $jobTitle)
                <tr>
                    <td>
                        @if ($department)
                            <span class="field-label">Department</span>
                            <span class="field-value">{{ $department }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($jobTitle)
                            <span class="field-label">Job title</span>
                            <span class="field-value">{{ $jobTitle }}</span>
                        @endif
                    </td>
                </tr>
            @endif

            @if ($nationalId || $kraPin)
                <tr>
                    <td>
                        @if ($nationalId)
                            <span class="field-label">National ID</span>
                            <span class="field-value">{{ $nationalId }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($kraPin)
                            <span class="field-label">Employee KRA PIN</span>
                            <span class="field-value">{{ $kraPin }}</span>
                        @endif
                    </td>
                </tr>
            @endif

            @if ($nssfNumber || $shifNumber)
                <tr>
                    <td>
                        @if ($nssfNumber)
                            <span class="field-label">NSSF number</span>
                            <span class="field-value">{{ $nssfNumber }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($shifNumber)
                            <span class="field-label">SHIF number</span>
                            <span class="field-value">{{ $shifNumber }}</span>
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
                            <th class="description">Description</th>
                            <th class="amount">Amount ({{ $currency }})</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($earnings as $index => $earning)
                            <tr class="{{ $index % 2 === 1 ? 'alternate' : '' }}">
                                <td class="description">{{ $earning['label'] }}</td>
                                <td class="amount">{{ number_format($earning['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="2">No earnings recorded.</td>
                            </tr>
                        @endforelse

                        <tr class="total-row">
                            <td class="description">Gross Pay</td>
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
                            <th class="description">Description</th>
                            <th class="amount">Amount ({{ $currency }})</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deductions as $index => $deduction)
                            <tr class="{{ $index % 2 === 1 ? 'alternate' : '' }}">
                                <td class="description">{{ $deduction['label'] }}</td>
                                <td class="amount">{{ number_format($deduction['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="2">No deductions recorded.</td>
                            </tr>
                        @endforelse

                        <tr class="total-row">
                            <td class="description">Total Deductions</td>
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
                <div class="net-pay-label">Net pay</div>
                <div class="net-pay-caption">
                    Take-home pay after recorded employee deductions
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

            <table class="payment-table">
                <tr>
                    <td>
                        @if ($paymentMethod)
                            <span class="field-label">Payment method</span>
                            <span class="field-value">{{ $paymentMethod }}</span>
                        @endif
                    </td>
                    <td>
                        @if ($paymentReference)
                            <span class="field-label">Payment reference</span>
                            <span class="field-value">{{ $paymentReference }}</span>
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
                These are employer-side costs and are not additional deductions from the employee's net pay.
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
                If you notice a discrepancy, contact your payroll administrator.

                <div class="confidential-note">
                    CONFIDENTIAL - For the named employee and authorised payroll personnel only.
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
