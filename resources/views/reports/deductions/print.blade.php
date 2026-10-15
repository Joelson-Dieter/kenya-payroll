<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Deduction Report</title>

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #d7e2e6;
            --kp-border-dark: #bfd0d6;

            --kp-text: #18323b;
            --kp-muted: #667980;

            --kp-background: #f4f7f8;
            --kp-white: #ffffff;

            --kp-success: #16794c;
            --kp-success-soft: #edf8f2;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff1f0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            color: var(--kp-text);
            background: var(--kp-background);

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            font-size: 16px;
            line-height: 1.45;

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            min-width: 320px;
        }

        /* ================================================================
           PAGE
        ================================================================ */

        .kp-print-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 18px;
        }

        /* ================================================================
           TOOLBAR
        ================================================================ */

        .kp-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;

            width: 100%;
            margin-bottom: 14px;
        }

        .kp-toolbar-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kp-toolbar-title {
            color: var(--kp-muted);
            font-size: 16px;
            font-weight: 600;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 42px;
            padding: 8px 15px;

            border: 1px solid var(--kp-border);
            border-radius: 8px;

            background: var(--kp-white);
            color: var(--kp-text);

            font-family: inherit;
            font-size: 16px;
            font-weight: 700;

            text-decoration: none;
            cursor: pointer;

            transition:
                background .15s ease,
                border-color .15s ease,
                transform .15s ease;
        }

        .kp-btn:hover {
            border-color: var(--kp-border-dark);
            background: #f8fafb;
        }

        .kp-btn-primary {
            border-color: var(--kp-primary);
            background: var(--kp-primary);
            color: var(--kp-white);
        }

        .kp-btn-primary:hover {
            border-color: var(--kp-primary-dark);
            background: var(--kp-primary-dark);
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
            flex: 0 0 17px;
        }

        /* ================================================================
           REPORT CONTAINER
        ================================================================ */

        .kp-report {
            position: relative;

            width: 100%;
            max-width: 100%;

            padding: 20px;

            border: 1px solid var(--kp-border);
            border-radius: 10px;

            background: var(--kp-white);

            box-shadow:
                0 3px 14px rgba(9, 47, 61, .06);

            overflow: hidden;
        }

        .kp-report::before {
            content: "";

            position: absolute;
            top: 0;
            left: 0;
            right: 0;

            height: 5px;

            background:
                linear-gradient(
                    90deg,
                    var(--kp-primary),
                    #2e7187,
                    #8eb5c0
                );
        }

        /* ================================================================
           COMPANY HEADER
        ================================================================ */

        .kp-company-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;

            gap: 30px;

            padding: 6px 0 18px;

            border-bottom: 2px solid var(--kp-primary);
        }

        .kp-company-left {
            display: flex;
            align-items: flex-start;

            gap: 14px;

            min-width: 0;
            flex: 1;
        }

        .kp-company-logo {
            width: 66px;
            height: 66px;

            flex: 0 0 66px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            border: 1px solid var(--kp-border);
            border-radius: 9px;

            background: #f7fafb;
        }

        .kp-company-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .kp-company-logo-placeholder {
            color: var(--kp-primary);

            font-size: 22px;
            font-weight: 900;
            letter-spacing: -.03em;
        }

        .kp-company-name {
            margin: 0;

            color: var(--kp-primary-dark);

            font-size: 24px;
            line-height: 1.2;
            font-weight: 800;

            letter-spacing: -.02em;
        }

        .kp-company-trading-name {
            margin-top: 2px;

            color: var(--kp-primary);

            font-size: 16px;
            font-weight: 700;
        }

        .kp-company-details {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 18px;

            margin-top: 7px;

            color: var(--kp-muted);

            font-size: 16px;
            line-height: 1.45;
        }

        .kp-company-detail {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .kp-company-detail strong {
            color: var(--kp-text);
            font-weight: 700;
        }

        .kp-report-heading {
            flex: 0 0 auto;
            min-width: 245px;

            text-align: right;
        }

        .kp-report-heading .kp-report-kicker {
            margin-bottom: 3px;

            color: var(--kp-muted);

            font-size: 16px;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .kp-report-heading h1 {
            margin: 0;

            color: var(--kp-primary);

            font-size: 27px;
            line-height: 1.15;
            font-weight: 900;

            text-transform: uppercase;
            letter-spacing: -.02em;
        }

        .kp-report-heading p {
            margin: 5px 0 0;

            color: var(--kp-muted);

            font-size: 16px;
        }

        /* ================================================================
           INFORMATION GRID
        ================================================================ */

        .kp-info-grid {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 9px;

            margin-top: 14px;
        }

        .kp-info-box {
            min-width: 0;

            padding: 11px 13px;

            border: 1px solid var(--kp-border);
            border-radius: 7px;

            background: #fbfcfd;
        }

        .kp-info-label {
            margin-bottom: 4px;

            color: var(--kp-muted);

            font-size: 13px;
            line-height: 1.2;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: .045em;
        }

        .kp-info-value {
            color: var(--kp-primary-dark);

            font-size: 16px;
            line-height: 1.3;
            font-weight: 800;
        }

        /* ================================================================
           FILTERS
        ================================================================ */

        .kp-filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;

            gap: 7px;

            margin-top: 10px;
        }

        .kp-filter-label {
            color: var(--kp-muted);

            font-size: 16px;
            font-weight: 800;
        }

        .kp-filter-badge {
            display: inline-flex;
            align-items: center;

            min-height: 29px;
            padding: 4px 9px;

            border: 1px solid #cadbe0;
            border-radius: 6px;

            background: var(--kp-primary-soft);
            color: var(--kp-primary-dark);

            font-size: 14px;
            line-height: 1.2;
            font-weight: 700;
        }

        /* ================================================================
           SUMMARY
        ================================================================ */

        .kp-summary-grid {
            display: grid;

            grid-template-columns:
                repeat(8, minmax(0, 1fr));

            gap: 8px;

            margin-top: 15px;
        }

        .kp-summary-card {
            min-width: 0;

            padding: 11px 10px;

            border: 1px solid var(--kp-border);
            border-radius: 7px;

            background: #fbfcfd;
        }

        .kp-summary-card-primary {
            background: var(--kp-primary-soft);
            border-color: #c6dce2;
        }

        .kp-summary-card-success {
            background: var(--kp-success-soft);
            border-color: #cce5d8;
        }

        .kp-summary-label {
            min-height: 30px;

            margin: 0 0 4px;

            color: var(--kp-muted);

            font-size: 12px;
            line-height: 1.25;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: .025em;
        }

        .kp-summary-value {
            margin: 0;

            color: var(--kp-primary-dark);

            font-size: 16px;
            line-height: 1.2;
            font-weight: 900;

            white-space: nowrap;

            font-variant-numeric: tabular-nums;
        }

        .kp-summary-card-success .kp-summary-value {
            color: var(--kp-success);
        }

        /* ================================================================
           TABLE SECTION
        ================================================================ */

        .kp-table-section {
            margin-top: 18px;
        }

        .kp-section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;

            gap: 15px;

            margin-bottom: 8px;
        }

        .kp-section-title {
            margin: 0;

            color: var(--kp-primary-dark);

            font-size: 18px;
            line-height: 1.25;
            font-weight: 900;
        }

        .kp-section-description {
            margin: 2px 0 0;

            color: var(--kp-muted);

            font-size: 14px;
        }

        .kp-table-wrapper {
            width: 100%;
            overflow: visible;
        }

        .kp-table {
            width: 100%;

            border-collapse: collapse;

            table-layout: auto;

            font-size: 14px;
        }

        .kp-table thead {
            display: table-header-group;
        }

        .kp-table tfoot {
            display: table-footer-group;
        }

        .kp-table th {
            padding: 8px 6px;

            border: 1px solid #c5d5da;

            background: #edf4f6;
            color: var(--kp-primary-dark);

            font-size: 12px;
            line-height: 1.2;
            font-weight: 900;

            text-align: left;
            text-transform: uppercase;

            vertical-align: middle;

            white-space: nowrap;
        }

        .kp-table th.amount {
            text-align: right;
        }

        .kp-table td {
            padding: 7px 6px;

            border: 1px solid #dce5e8;

            color: var(--kp-text);

            font-size: 14px;
            line-height: 1.3;

            vertical-align: middle;
        }

        .kp-table tbody tr:nth-child(even) td {
            background: #fbfcfd;
        }

        .kp-table tbody tr:hover td {
            background: #f5f9fa;
        }

        .kp-table td.amount {
            text-align: right;

            font-variant-numeric: tabular-nums;

            white-space: nowrap;
        }

        .kp-table td.number {
            width: 34px;

            text-align: center;

            color: var(--kp-muted);

            font-weight: 700;
        }

        .kp-employee-name {
            display: block;

            color: var(--kp-primary-dark);

            font-size: 14px;
            font-weight: 800;
        }

        .kp-employee-number {
            display: block;

            margin-top: 2px;

            color: var(--kp-muted);

            font-size: 12px;
            line-height: 1.2;
        }

        .kp-total {
            color: var(--kp-primary-dark) !important;
            font-weight: 900 !important;
        }

        .kp-net {
            color: var(--kp-success) !important;
            font-weight: 900 !important;
        }

        .kp-grand-total td {
            padding-top: 9px;
            padding-bottom: 9px;

            border-top: 2px solid var(--kp-primary);

            background: #e8f1f3 !important;

            color: var(--kp-primary-dark);

            font-weight: 900;
        }

        .kp-grand-total td.amount {
            font-variant-numeric: tabular-nums;
        }

        /* ================================================================
           EMPTY STATE
        ================================================================ */

        .kp-empty-state {
            padding: 35px 20px;

            border: 1px solid var(--kp-border);
            border-radius: 8px;

            background: #fbfcfd;

            text-align: center;
        }

        .kp-empty-icon {
            width: 44px;
            height: 44px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 9px;

            border-radius: 50%;

            background: var(--kp-primary-soft);
            color: var(--kp-primary);

            font-size: 20px;
            font-weight: 900;
        }

        .kp-empty-title {
            margin: 0;

            color: var(--kp-primary-dark);

            font-size: 16px;
            font-weight: 800;
        }

        .kp-empty-text {
            margin: 4px 0 0;

            color: var(--kp-muted);

            font-size: 16px;
        }

        /* ================================================================
           AVERAGES
        ================================================================ */

        .kp-average-row {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 9px;

            margin-top: 12px;
        }

        .kp-average-box {
            padding: 11px 13px;

            border: 1px solid var(--kp-border);
            border-radius: 7px;

            background: #fbfcfd;
        }

        .kp-average-label {
            margin: 0 0 4px;

            color: var(--kp-muted);

            font-size: 13px;
            line-height: 1.2;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: .035em;
        }

        .kp-average-value {
            margin: 0;

            color: var(--kp-primary-dark);

            font-size: 17px;
            line-height: 1.2;
            font-weight: 900;

            font-variant-numeric: tabular-nums;
        }

        /* ================================================================
           FOOTER
        ================================================================ */

        .kp-report-footer {
            margin-top: 25px;

            padding-top: 16px;

            border-top: 1px solid var(--kp-border);
        }

        .kp-signature-grid {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 35px;
        }

        .kp-signature {
            min-height: 58px;

            padding-top: 28px;

            border-bottom: 1px solid #71838a;
        }

        .kp-signature-label {
            margin-top: 6px;

            color: var(--kp-muted);

            font-size: 14px;
            font-weight: 800;
        }

        .kp-generated {
            display: flex;
            justify-content: space-between;

            gap: 20px;

            margin-top: 14px;

            color: var(--kp-muted);

            font-size: 13px;
        }

        .kp-generated strong {
            color: var(--kp-text);
        }

        /* ================================================================
           SCREEN RESPONSIVE
        ================================================================ */

        @media (max-width: 1200px) {

            .kp-summary-grid {
                grid-template-columns:
                    repeat(4, minmax(0, 1fr));
            }

            .kp-info-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 800px) {

            .kp-print-page {
                padding: 10px;
            }

            .kp-report {
                padding: 14px;
            }

            .kp-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-toolbar-left {
                width: 100%;
            }

            .kp-btn {
                flex: 1;
            }

            .kp-company-header {
                flex-direction: column;
            }

            .kp-report-heading {
                width: 100%;
                min-width: 0;

                text-align: left;
            }

            .kp-info-grid,
            .kp-summary-grid,
            .kp-average-row,
            .kp-signature-grid {
                grid-template-columns: 1fr;
            }

            .kp-table-wrapper {
                overflow-x: auto;
            }

            .kp-table {
                min-width: 1100px;
            }

            .kp-generated {
                flex-direction: column;
                gap: 4px;
            }
        }

        @media (max-width: 520px) {

            .kp-company-left {
                flex-direction: column;
            }

            .kp-company-name {
                font-size: 21px;
            }

            .kp-report-heading h1 {
                font-size: 23px;
            }
        }

        /* ================================================================
           PRINT
        ================================================================ */

        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        @media print {

            html,
            body {
                margin: 0;
                padding: 0;

                background: #fff;

                font-size: 16px;
            }

            .kp-print-page {
                width: 100%;
                max-width: none;

                margin: 0;
                padding: 0;
            }

            .kp-toolbar {
                display: none !important;
            }

            .kp-report {
                width: 100%;
                max-width: none;

                padding: 0;

                border: 0;
                border-radius: 0;

                background: #fff;

                box-shadow: none;

                overflow: visible;
            }

            .kp-report::before {
                display: none;
            }

            .kp-company-header {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .kp-info-grid,
            .kp-summary-grid,
            .kp-filters {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .kp-table-section {
                page-break-before: auto;
            }

            .kp-table {
                width: 100%;
                font-size: 14px;
            }

            .kp-table th {
                font-size: 11px;
                padding: 7px 5px;
            }

            .kp-table td {
                font-size: 13px;
                padding: 6px 5px;
            }

            .kp-table tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .kp-table thead {
                display: table-header-group;
            }

            .kp-table tfoot {
                display: table-footer-group;
            }

            .kp-grand-total td {
                background: #e8f1f3 !important;
            }

            .kp-report-footer {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .kp-signature-grid {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            a {
                color: inherit;
                text-decoration: none;
            }
        }
    </style>
</head>

@php
    $report = $report ?? [];

    $period = data_get($report, 'period');
    $payrollRun = data_get($report, 'payroll_run');
    $rows = collect(data_get($report, 'rows', []));
    $totals = data_get($report, 'totals', []);
    $filters = data_get($report, 'filters', []);

    /*
    |--------------------------------------------------------------------------
    | Formatting
    |--------------------------------------------------------------------------
    */

    $formatMoney = function ($value) {
        return 'KSh ' . number_format(
            (float) ($value ?? 0),
            2
        );
    };

    /*
    |--------------------------------------------------------------------------
    | Payroll Period
    |--------------------------------------------------------------------------
    */

    $periodLabel = function ($period) {
        if (!$period) {
            return '—';
        }

        $name = data_get($period, 'name');

        if ($name) {
            return $name;
        }

        $start = data_get($period, 'start_date');
        $end = data_get($period, 'end_date');

        if ($start && $end) {
            try {
                return \Carbon\Carbon::parse($start)->format('d M Y')
                    . ' – '
                    . \Carbon\Carbon::parse($end)->format('d M Y');
            } catch (\Throwable $e) {
                return $start . ' – ' . $end;
            }
        }

        return 'Payroll Period #' . data_get(
            $period,
            'id',
            '—'
        );
    };

    /*
    |--------------------------------------------------------------------------
    | Company
    |--------------------------------------------------------------------------
    */

    $company = data_get($period, 'company');

    if (!$company && $payrollRun) {
        $company = data_get($payrollRun, 'company');
    }

    $companyName =
        data_get($company, 'trading_name')
        ?: data_get($company, 'name')
        ?: data_get($company, 'company_name')
        ?: 'Kenya Payroll';

    $companyTradingName =
        data_get($company, 'trading_name')
        && data_get($company, 'trading_name') !== $companyName
            ? data_get($company, 'trading_name')
            : null;

    $companyAddress =
        data_get($company, 'physical_address')
        ?: data_get($company, 'address')
        ?: data_get($company, 'location');

    $companyCity =
        data_get($company, 'city');

    $companyCounty =
        data_get($company, 'county');

    $companyPhone =
        data_get($company, 'phone')
        ?: data_get($company, 'phone_number')
        ?: data_get($company, 'telephone');

    $companyEmail =
        data_get($company, 'email')
        ?: data_get($company, 'email_address');

    $companyKraPin =
        data_get($company, 'kra_pin');

    $companyLogo =
        data_get($company, 'logo')
        ?: data_get($company, 'logo_path')
        ?: data_get($company, 'logo_url');

    /*
    |--------------------------------------------------------------------------
    | Deduction Labels
    |--------------------------------------------------------------------------
    */

    $deductionTypeLabels = [
        'paye' => 'PAYE',
        'nssf' => 'NSSF',
        'shif' => 'SHIF',
        'housing_levy' => 'Housing Levy',
        'helb' => 'HELB',
        'pension' => 'Pension',
        'other_deductions' => 'Other Deductions',
    ];

    $selectedDeductionType =
        data_get($filters, 'deduction_type')
        ?? request('deduction_type');

    $selectedDeductionLabel =
        $deductionTypeLabels[$selectedDeductionType] ?? null;

    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    $departmentId =
        data_get($filters, 'department_id')
        ?? request('department_id');

    $employeeId =
        data_get($filters, 'employee_id')
        ?? request('employee_id');

    $positionId =
        data_get($filters, 'position_id')
        ?? request('position_id');

    $employmentStatus =
        data_get($filters, 'employment_status')
        ?? request('employment_status');

    /*
    |--------------------------------------------------------------------------
    | Department Label
    |--------------------------------------------------------------------------
    */

    $departmentLabel = 'All Departments';

    if ($departmentId) {

        $departmentLabel =
            'Department #' . $departmentId;

        if (isset($departments)) {

            $department = collect($departments)->firstWhere(
                'id',
                $departmentId
            );

            if ($department) {

                $departmentLabel =
                    data_get($department, 'name')
                    ?? data_get($department, 'title')
                    ?? data_get($department, 'code')
                    ?? $departmentLabel;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Employee Label
    |--------------------------------------------------------------------------
    */

    $employeeLabel = 'All Employees';

    if ($employeeId) {

        $employeeLabel =
            'Employee #' . $employeeId;

        if (isset($employees)) {

            $employee = collect($employees)->firstWhere(
                'id',
                $employeeId
            );

            if ($employee) {

                $employeeName =
                    data_get($employee, 'full_name')
                    ?? data_get($employee, 'name');

                if (!$employeeName) {

                    $employeeName = trim(
                        (data_get($employee, 'first_name') ?? '')
                        . ' '
                        . (data_get($employee, 'middle_name') ?? '')
                        . ' '
                        . (data_get($employee, 'last_name') ?? '')
                    );
                }

                $employeeNumber =
                    data_get($employee, 'employee_number')
                    ?? data_get($employee, 'staff_number')
                    ?? data_get($employee, 'employee_no');

                $employeeLabel =
                    ($employeeNumber
                        ? $employeeNumber . ' — '
                        : '')
                    . ($employeeName ?: $employeeLabel);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Position Label
    |--------------------------------------------------------------------------
    */

    $positionLabel = 'All Positions';

    if ($positionId) {

        $positionLabel =
            'Position #' . $positionId;

        if (isset($positions)) {

            $position = collect($positions)->firstWhere(
                'id',
                $positionId
            );

            if ($position) {

                $positionLabel =
                    data_get($position, 'title')
                    ?? data_get($position, 'position_name')
                    ?? data_get($position, 'job_title')
                    ?? data_get($position, 'code')
                    ?? $positionLabel;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Employment Status Label
    |--------------------------------------------------------------------------
    */

    $statusLabel = 'All Statuses';

    if ($employmentStatus) {

        $statusLabel = ucwords(
            str_replace(
                ['_', '-'],
                ' ',
                $employmentStatus
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Report Dates
    |--------------------------------------------------------------------------
    */

    $startDate = data_get($period, 'start_date');
    $endDate = data_get($period, 'end_date');

    $periodDates = '—';

    if ($startDate && $endDate) {
        try {
            $periodDates =
                \Carbon\Carbon::parse($startDate)->format('d M Y')
                . ' – '
                . \Carbon\Carbon::parse($endDate)->format('d M Y');
        } catch (\Throwable $e) {
            $periodDates =
                $startDate . ' – ' . $endDate;
        }
    }
@endphp

<body>

<div class="kp-print-page">

    {{-- ================================================================
         SCREEN TOOLBAR
    ================================================================= --}}

    <div class="kp-toolbar">

        <div class="kp-toolbar-left">

            <a
                href="{{ url()->previous() }}"
                class="kp-btn"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="m15 18-6-6 6-6"/>
                </svg>

                Back
            </a>

            <button
                type="button"
                class="kp-btn kp-btn-primary"
                onclick="window.print()"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5h-2"/>
                    <rect
                        x="6"
                        y="14"
                        width="12"
                        height="8"
                    />
                </svg>

                Print Report
            </button>

        </div>

        <div class="kp-toolbar-title">
            Deduction Report
        </div>

    </div>


    {{-- ================================================================
         REPORT
    ================================================================= --}}

    <div class="kp-report">

        {{-- ============================================================
             COMPANY HEADER
        ============================================================= --}}

        <div class="kp-company-header">

            <div class="kp-company-left">

                <div class="kp-company-logo">

                    @if ($companyLogo)

                        <img
                            src="{{ $companyLogo }}"
                            alt="{{ $companyName }}"
                        >

                    @else

                        <div class="kp-company-logo-placeholder">
                            KP
                        </div>

                    @endif

                </div>

                <div>

                    <h2 class="kp-company-name">
                        {{ $companyName }}
                    </h2>

                    @if ($companyTradingName)

                        <div class="kp-company-trading-name">
                            {{ $companyTradingName }}
                        </div>

                    @endif

                    <div class="kp-company-details">

                        @if ($companyAddress)

                            <span class="kp-company-detail">
                                {{ $companyAddress }}
                            </span>

                        @endif

                        @if ($companyCity)

                            <span class="kp-company-detail">
                                {{ $companyCity }}
                            </span>

                        @endif

                        @if ($companyCounty)

                            <span class="kp-company-detail">
                                {{ $companyCounty }}
                            </span>

                        @endif

                        @if ($companyPhone)

                            <span class="kp-company-detail">
                                Tel:
                                <strong>{{ $companyPhone }}</strong>
                            </span>

                        @endif

                        @if ($companyEmail)

                            <span class="kp-company-detail">
                                {{ $companyEmail }}
                            </span>

                        @endif

                        @if ($companyKraPin)

                            <span class="kp-company-detail">
                                KRA PIN:
                                <strong>{{ $companyKraPin }}</strong>
                            </span>

                        @endif

                    </div>

                </div>

            </div>


            <div class="kp-report-heading">

                <div class="kp-report-kicker">
                    Payroll Management Report
                </div>

                <h1>
                    Deduction Report
                </h1>

                <p>
                    Employee Deduction &amp; Net Salary Analysis
                </p>

            </div>

        </div>


        {{-- ============================================================
             REPORT INFORMATION
        ============================================================= --}}

        <div class="kp-info-grid">

            <div class="kp-info-box">

                <div class="kp-info-label">
                    Payroll Period
                </div>

                <div class="kp-info-value">
                    {{ $periodLabel($period) }}
                </div>

            </div>


            <div class="kp-info-box">

                <div class="kp-info-label">
                    Period Dates
                </div>

                <div class="kp-info-value">
                    {{ $periodDates }}
                </div>

            </div>


            <div class="kp-info-box">

                <div class="kp-info-label">
                    Payroll Run
                </div>

                <div class="kp-info-value">

                    @if ($payrollRun)

                        #{{ data_get($payrollRun, 'id', '—') }}

                    @else

                        —

                    @endif

                </div>

            </div>


            <div class="kp-info-box">

                <div class="kp-info-label">
                    Employees
                </div>

                <div class="kp-info-value">
                    {{ number_format((int) data_get($totals, 'employee_count', 0)) }}
                </div>

            </div>

        </div>


        {{-- ============================================================
             ACTIVE FILTERS
        ============================================================= --}}

        <div class="kp-filters">

            <span class="kp-filter-label">
                Filters:
            </span>

            @if ($selectedDeductionLabel)

                <span class="kp-filter-badge">
                    Deduction: {{ $selectedDeductionLabel }}
                </span>

            @endif

            <span class="kp-filter-badge">
                {{ $departmentLabel }}
            </span>

            <span class="kp-filter-badge">
                {{ $employeeLabel }}
            </span>

            <span class="kp-filter-badge">
                {{ $positionLabel }}
            </span>

            <span class="kp-filter-badge">
                {{ $statusLabel }}
            </span>

        </div>


        {{-- ============================================================
             SUMMARY CARDS
        ============================================================= --}}

        <div class="kp-summary-grid">

            <div class="kp-summary-card kp-summary-card-primary">

                <p class="kp-summary-label">
                    Total Deductions
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'total_deductions', 0)) }}
                </p>

            </div>


            <div class="kp-summary-card">

                <p class="kp-summary-label">
                    PAYE
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'paye', 0)) }}
                </p>

            </div>


            <div class="kp-summary-card">

                <p class="kp-summary-label">
                    NSSF
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'nssf', 0)) }}
                </p>

            </div>


            <div class="kp-summary-card">

                <p class="kp-summary-label">
                    SHIF
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'shif', 0)) }}
                </p>

            </div>


            <div class="kp-summary-card">

                <p class="kp-summary-label">
                    Housing Levy
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'housing_levy', 0)) }}
                </p>

            </div>


            <div class="kp-summary-card">

                <p class="kp-summary-label">
                    HELB
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'helb', 0)) }}
                </p>

            </div>


            <div class="kp-summary-card">

                <p class="kp-summary-label">
                    Pension
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'pension', 0)) }}
                </p>

            </div>


            <div class="kp-summary-card kp-summary-card-success">

                <p class="kp-summary-label">
                    Net Salary
                </p>

                <p class="kp-summary-value">
                    {{ $formatMoney(data_get($totals, 'net_salary', 0)) }}
                </p>

            </div>

        </div>


        {{-- ============================================================
             DETAILED TABLE
        ============================================================= --}}

        <div class="kp-table-section">

            <div class="kp-section-header">

                <div>

                    <h3 class="kp-section-title">
                        Employee Deduction Details
                    </h3>

                    <p class="kp-section-description">
                        Detailed employee-level statutory and payroll deductions.
                    </p>

                </div>

            </div>


            @if ($rows->isNotEmpty())

                <div class="kp-table-wrapper">

                    <table class="kp-table">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>
                                    Employee
                                </th>

                                <th>
                                    Department
                                </th>

                                <th>
                                    Position
                                </th>

                                <th class="amount">
                                    PAYE
                                </th>

                                <th class="amount">
                                    NSSF
                                </th>

                                <th class="amount">
                                    SHIF
                                </th>

                                <th class="amount">
                                    Housing Levy
                                </th>

                                <th class="amount">
                                    HELB
                                </th>

                                <th class="amount">
                                    Pension
                                </th>

                                <th class="amount">
                                    Other
                                </th>

                                <th class="amount">
                                    Total Deductions
                                </th>

                                <th class="amount">
                                    Net Salary
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach ($rows as $index => $row)

                                <tr>

                                    <td class="number">
                                        {{ $index + 1 }}
                                    </td>


                                    <td>

                                        <span class="kp-employee-name">
                                            {{ data_get($row, 'employee_name', '—') }}
                                        </span>

                                        @if (data_get($row, 'employee_number'))

                                            <span class="kp-employee-number">
                                                {{ data_get($row, 'employee_number') }}
                                            </span>

                                        @endif

                                    </td>


                                    <td>
                                        {{ data_get($row, 'department', '—') }}
                                    </td>


                                    <td>
                                        {{ data_get($row, 'position', '—') }}
                                    </td>


                                    <td class="amount">
                                        {{ number_format((float) data_get($row, 'paye', 0), 2) }}
                                    </td>


                                    <td class="amount">
                                        {{ number_format((float) data_get($row, 'nssf', 0), 2) }}
                                    </td>


                                    <td class="amount">
                                        {{ number_format((float) data_get($row, 'shif', 0), 2) }}
                                    </td>


                                    <td class="amount">
                                        {{ number_format((float) data_get($row, 'housing_levy', 0), 2) }}
                                    </td>


                                    <td class="amount">
                                        {{ number_format((float) data_get($row, 'helb', 0), 2) }}
                                    </td>


                                    <td class="amount">
                                        {{ number_format((float) data_get($row, 'pension', 0), 2) }}
                                    </td>


                                    <td class="amount">
                                        {{ number_format((float) data_get($row, 'other_deductions', 0), 2) }}
                                    </td>


                                    <td class="amount kp-total">
                                        {{ number_format((float) data_get($row, 'total_deductions', 0), 2) }}
                                    </td>


                                    <td class="amount kp-net">
                                        {{ number_format((float) data_get($row, 'net_salary', 0), 2) }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>


                        <tfoot>

                            <tr class="kp-grand-total">

                                <td colspan="4">
                                    GRAND TOTAL
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'paye', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'nssf', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'shif', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'housing_levy', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'helb', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'pension', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'other_deductions', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'total_deductions', 0), 2) }}
                                </td>


                                <td class="amount">
                                    {{ number_format((float) data_get($totals, 'net_salary', 0), 2) }}
                                </td>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            @else

                <div class="kp-empty-state">

                    <div class="kp-empty-icon">
                        !
                    </div>

                    <p class="kp-empty-title">
                        No deduction records found
                    </p>

                    <p class="kp-empty-text">
                        No deduction records were found for the selected
                        payroll period and filters.
                    </p>

                </div>

            @endif

        </div>


        {{-- ============================================================
             AVERAGES
        ============================================================= --}}

        <div class="kp-average-row">

            <div class="kp-average-box">

                <p class="kp-average-label">
                    Average Deduction Per Employee
                </p>

                <p class="kp-average-value">
                    {{ $formatMoney(data_get($totals, 'average_deductions', 0)) }}
                </p>

            </div>


            <div class="kp-average-box">

                <p class="kp-average-label">
                    Average Net Salary
                </p>

                <p class="kp-average-value">
                    {{ $formatMoney(data_get($totals, 'average_net_salary', 0)) }}
                </p>

            </div>


            <div class="kp-average-box">

                <p class="kp-average-label">
                    Report Employees
                </p>

                <p class="kp-average-value">
                    {{ number_format((int) data_get($totals, 'employee_count', 0)) }}
                </p>

            </div>

        </div>


        {{-- ============================================================
             FOOTER / SIGNATURES
        ============================================================= --}}

        <div class="kp-report-footer">

            <div class="kp-signature-grid">

                <div>

                    <div class="kp-signature"></div>

                    <div class="kp-signature-label">
                        Prepared By
                    </div>

                </div>


                <div>

                    <div class="kp-signature"></div>

                    <div class="kp-signature-label">
                        Checked By
                    </div>

                </div>


                <div>

                    <div class="kp-signature"></div>

                    <div class="kp-signature-label">
                        Approved By
                    </div>

                </div>

            </div>


            <div class="kp-generated">

                <span>
                    Deduction Report
                    @if ($period)
                        · {{ $periodLabel($period) }}
                    @endif
                </span>

                <span>
                    Generated on
                    <strong>
                        {{ now()->format('d M Y, H:i') }}
                    </strong>
                </span>

            </div>

        </div>

    </div>

</div>

</body>
</html>