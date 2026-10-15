@php
    $report = $report ?? [];

    $period = $report['period'] ?? null;
    $run = $report['run'] ?? null;
    $rows = $report['rows'] ?? collect();

    if (is_array($rows)) {
        $rows = collect($rows);
    } elseif (!$rows instanceof \Illuminate\Support\Collection) {
        $rows = collect($rows);
    }

    $totals = $report['totals'] ?? [];

    $company = null;

    try {
        $company = \App\Models\Company::query()->first();
    } catch (\Throwable $e) {
        $company = null;
    }

    $money = static function ($value) {
        return 'KES ' . number_format((float) ($value ?? 0), 2);
    };

    $companyName = data_get($company, 'name')
        ?? data_get($company, 'company_name')
        ?? config('app.name', 'Kenya Payroll');

    $companyAddress = data_get($company, 'address')
        ?? data_get($company, 'physical_address');

    $companyPhone = data_get($company, 'phone')
        ?? data_get($company, 'phone_number');

    $companyEmail = data_get($company, 'email')
        ?? data_get($company, 'email_address');

    $companyLogo = data_get($company, 'logo_url')
        ?? data_get($company, 'logo')
        ?? data_get($company, 'logo_path');

    $companyLogoUrl = '';

    if (is_string($companyLogo) && trim($companyLogo) !== '') {
        $companyLogo = trim($companyLogo);

        $companyLogoUrl = \Illuminate\Support\Str::startsWith(
            $companyLogo,
            ['http://', 'https://', 'data:', '/']
        )
            ? $companyLogo
            : asset('storage/' . ltrim($companyLogo, '/'));
    }

    $periodName = data_get($period, 'name')
        ?? data_get($period, 'period_name')
        ?? (
            data_get($period, 'start_date')
                ? \Carbon\Carbon::parse($period->start_date)->format('d M Y')
                    . ' - '
                    . \Carbon\Carbon::parse($period->end_date)->format('d M Y')
                : 'Payroll Period'
        );

    $startDate = data_get($period, 'start_date')
        ? \Carbon\Carbon::parse($period->start_date)->format('d M Y')
        : '—';

    $endDate = data_get($period, 'end_date')
        ? \Carbon\Carbon::parse($period->end_date)->format('d M Y')
        : '—';

    $generatedAt = now()->format('d M Y H:i');

    $departmentName = 'All Departments';
    $employeeName = 'All Employees';
    $positionName = 'All Positions';
    $employmentStatusName = 'All Statuses';

    if (request('department_id')) {
        try {
            $departmentName = \App\Models\Department::find(
                request('department_id')
            )?->name ?? 'Selected Department';
        } catch (\Throwable $e) {
            $departmentName = 'Selected Department';
        }
    }

    if (request('employee_id')) {
        try {
            $employee = \App\Models\Employee::find(request('employee_id'));

            if ($employee) {
                $employeeName = data_get($employee, 'full_name')
                    ?? data_get($employee, 'name')
                    ?? trim(
                        data_get($employee, 'first_name', '') . ' ' .
                        data_get($employee, 'middle_name', '') . ' ' .
                        data_get($employee, 'last_name', '')
                    );

                $employeeName = $employeeName ?: 'Selected Employee';
            }
        } catch (\Throwable $e) {
            $employeeName = 'Selected Employee';
        }
    }

    if (request('position_id')) {
        try {
            $positionName = \App\Models\Position::find(
                request('position_id')
            )?->name ?? 'Selected Position';
        } catch (\Throwable $e) {
            $positionName = 'Selected Position';
        }
    }

    if (request('employment_status')) {
        $employmentStatusName = ucwords(
            str_replace('_', ' ', request('employment_status'))
        );
    }

    $totalValue = static function ($keys, $default = 0) use ($totals) {
        foreach ((array) $keys as $key) {
            $value = data_get($totals, $key);

            if ($value !== null) {
                return (float) $value;
            }
        }

        return (float) $default;
    };

    $rowValue = static function ($row, $keys, $default = 0) {
        foreach ((array) $keys as $key) {
            $value = data_get($row, $key);

            if ($value !== null) {
                return (float) $value;
            }
        }

        return (float) $default;
    };

    $sumRows = static function ($keys) use ($rows, $rowValue) {
        return $rows->sum(
            fn ($row) => $rowValue($row, $keys)
        );
    };

    $basicTotal = $totalValue(
        ['basic_salary'],
        $sumRows(['basic_salary', 'basic'])
    );

    $housingTotal = $totalValue(
        ['housing_allowance'],
        $sumRows(['housing_allowance'])
    );

    $transportTotal = $totalValue(
        ['transport_allowance'],
        $sumRows(['transport_allowance'])
    );

    $otherAllowancesTotal = $totalValue(
        ['other_allowances'],
        $sumRows(['other_allowances'])
    );

    $grossTotal = $totalValue(
        ['gross_salary', 'gross_pay'],
        $sumRows(['gross_salary', 'gross_pay', 'gross'])
    );

    $deductionsTotal = $totalValue(
        ['employee_deductions', 'total_deductions'],
        $sumRows(['employee_deductions', 'total_deductions', 'deductions'])
    );

    $netTotal = $totalValue(
        ['net_salary', 'net_pay'],
        $sumRows(['net_salary', 'net_pay', 'net'])
    );

    $contributionsTotal = $totalValue(
        ['employer_contributions', 'total_employer_contributions'],
        $sumRows(['employer_contributions', 'total_employer_contributions'])
    );

    $employerCostTotal = $totalValue(
        ['total_employer_cost', 'total_employment_cost'],
        $sumRows(['total_employer_cost', 'total_employment_cost'])
    );

    $employeeCount = (int) $totalValue(
        ['employee_count'],
        $rows->count()
    );

    $averageBasic = $totalValue(
        ['average_basic_salary'],
        $employeeCount > 0 ? $basicTotal / $employeeCount : 0
    );

    $averageGross = $totalValue(
        ['average_gross_salary'],
        $employeeCount > 0 ? $grossTotal / $employeeCount : 0
    );

    $averageNet = $totalValue(
        ['average_net_salary'],
        $employeeCount > 0 ? $netTotal / $employeeCount : 0
    );

    $averageEmployerCost = $totalValue(
        ['average_employer_cost'],
        $employeeCount > 0 ? $employerCostTotal / $employeeCount : 0
    );

    $printQuery = array_filter([
        'payroll_period_id' => request('payroll_period_id'),
        'department_id' => request('department_id'),
        'employee_id' => request('employee_id'),
        'position_id' => request('position_id'),
        'employment_status' => request('employment_status'),
    ], fn ($value) => $value !== null && $value !== '');
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Salary Report - {{ $periodName }}</title>

    <style>
        :root {
            --primary: #0d4154;
            --primary-dark: #092f3d;
            --primary-soft: #eaf3f6;
            --border: #d7e2e6;
            --text: #18323b;
            --muted: #667980;
            --soft: #f5f8f9;
            --success: #16794c;
            --warning: #986300;
            --danger: #b42318;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            color: var(--text);
            background: #f1f5f7;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            line-height: 1.35;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            padding: 16px;
        }

        .print-page {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        .screen-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            padding: 10px 12px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 7px;
        }

        .screen-controls-left {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .screen-controls-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 34px;
            padding: 7px 12px;
            border: 1px solid #b9cbd1;
            border-radius: 5px;
            background: #fff;
            color: var(--primary);
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--primary-soft);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        .btn svg {
            width: 15px;
            height: 15px;
        }

        .report-document {
            padding: 18px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .company-header {
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr) 210px;
            align-items: center;
            gap: 14px;
            padding-bottom: 13px;
            border-bottom: 3px solid var(--primary);
        }

        .company-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 62px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 5px;
            background: var(--soft);
            color: var(--primary);
            font-size: 17px;
            font-weight: 800;
        }

        .company-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .company-name {
            margin: 0;
            color: var(--primary);
            font-size: 20px;
            font-weight: 800;
            line-height: 1.2;
        }

        .company-details {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .document-meta {
            padding: 10px;
            text-align: right;
            background: var(--primary-soft);
            border: 1px solid #c9dce2;
            border-radius: 5px;
        }

        .document-title {
            margin: 0;
            color: var(--primary);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .document-label {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        .report-info {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr 1fr;
            gap: 8px;
            margin: 12px 0 10px;
        }

        .info-box {
            min-width: 0;
            padding: 9px 10px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 5px;
        }

        .info-label,
        .summary-label {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            line-height: 1.25;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        .info-value {
            display: block;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .filter-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 12px;
            padding: 9px 10px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 5px;
        }

        .filter-item {
            min-width: 0;
            color: var(--muted);
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .filter-item strong {
            color: var(--text);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 9px;
            margin-bottom: 16px;
        }

        .summary-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 11px 12px;
            background: #fff;
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 5px;
        }

        .summary-card.success {
            border-left-color: var(--success);
        }

        .summary-card.warning {
            border-left-color: var(--warning);
        }

        .summary-card.danger {
            border-left-color: var(--danger);
        }

        .summary-value {
            display: block;
            color: var(--primary);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.25;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .summary-card.success .summary-value {
            color: var(--success);
        }

        .summary-card.warning .summary-value {
            color: var(--warning);
        }

        .summary-card.danger .summary-value {
            color: var(--danger);
        }

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
            padding-bottom: 7px;
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            margin: 0;
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
        }

        .section-subtitle {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 11px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 5px;
        }

        table {
            width: 100%;
            min-width: 1200px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            display: table-header-group;
        }

        tfoot {
            display: table-footer-group;
        }

        th {
            padding: 7px 6px;
            color: #fff;
            background: var(--primary);
            border: 1px solid #0a3443;
            font-size: 9px;
            font-weight: 800;
            line-height: 1.25;
            text-align: left;
            text-transform: uppercase;
            vertical-align: middle;
        }

        td {
            padding: 6px;
            color: var(--text);
            background: #fff;
            border: 1px solid var(--border);
            font-size: 10px;
            line-height: 1.3;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        tbody tr:nth-child(even) td {
            background: #f8fafb;
        }

        .col-no {
            width: 30px;
            text-align: center;
        }

        .col-employee {
            width: 140px;
        }

        .col-department,
        .col-position {
            width: 95px;
        }

        .col-money {
            width: 95px;
        }

        .col-contribution {
            width: 120px;
        }

        .col-cost {
            width: 115px;
        }

        .employee-name {
            display: block;
            color: var(--text);
            font-size: 10px;
            font-weight: 700;
        }

        .employee-number {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 9px;
        }

        .money {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .gross {
            color: var(--primary);
            font-weight: 700;
        }

        .net {
            color: var(--success);
            font-weight: 700;
        }

        .cost {
            color: var(--warning);
            font-weight: 700;
        }

        tfoot td {
            padding: 8px 6px;
            color: var(--primary);
            background: var(--primary-soft) !important;
            border-top: 2px solid var(--primary);
            font-weight: 800;
        }

        .no-records {
            padding: 22px 16px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 5px;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
            font-weight: 600;
        }

        .report-footer-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 9px;
            margin-top: 12px;
        }

        .footer-stat {
            min-width: 0;
            padding: 10px;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 5px;
        }

        .footer-stat-label {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
        }

        .footer-stat-value {
            display: block;
            margin-top: 4px;
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .signature-area {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .signature-box {
            height: 28px;
            border-bottom: 1px solid #758991;
        }

        .signature-label {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            text-align: center;
        }

        .document-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
        }

        @media screen and (max-width: 1000px) {
            .company-header {
                grid-template-columns: 70px minmax(0, 1fr);
            }

            .document-meta {
                grid-column: 1 / -1;
                text-align: left;
            }

            .report-info,
            .filter-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media screen and (max-width: 650px) {
            body {
                padding: 8px;
            }

            .report-document {
                padding: 10px;
            }

            .screen-controls {
                align-items: stretch;
                flex-direction: column;
            }

            .screen-controls-right {
                width: 100%;
            }

            .btn {
                flex: 1;
            }

            .company-header,
            .report-info,
            .filter-summary,
            .summary-grid,
            .report-footer-summary,
            .signature-area {
                grid-template-columns: 1fr;
            }

            .document-bottom {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        @media print {
            html,
            body {
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff;
                font-size: 13px;
            }

            .screen-controls {
                display: none !important;
            }

            .print-page,
            .report-document {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .company-header,
            .report-info,
            .filter-summary,
            .summary-grid,
            .section-heading,
            .report-footer-summary,
            .signature-area {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .table-container {
                overflow: visible;
                border: 0;
                border-radius: 0;
            }

            table {
                width: 100%;
                min-width: 0;
                table-layout: fixed;
            }

            th {
                padding: 5px 4px;
                font-size: 8px;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            td {
                padding: 4px;
                font-size: 9px;
            }

            .employee-name {
                font-size: 9px;
            }

            .employee-number {
                font-size: 8px;
            }

            .summary-card {
                padding: 8px 9px;
            }

            .summary-value {
                font-size: 13px;
            }

            .summary-label {
                font-size: 9px;
            }

            .footer-stat-value {
                font-size: 11px;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            a {
                color: inherit;
                text-decoration: none;
            }
        }
    </style>
</head>

<body>
<div class="print-page">

    <div class="screen-controls">
        <div class="screen-controls-left">
            Salary Report · {{ $periodName }}
        </div>

        <div class="screen-controls-right">
            <a
                href="{{ route('reports.salary.index', $printQuery) }}"
                class="btn"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 18l-6-6 6-6"/>
                </svg>
                Back to Report
            </a>

            <button
                type="button"
                class="btn btn-primary"
                onclick="window.print()"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5h-2M6 14h12v6H6z"/>
                </svg>
                Print Report
            </button>
        </div>
    </div>

    <div class="report-document">

        <header class="company-header">
            <div class="company-logo">
                @if($companyLogoUrl)
                    <img src="{{ $companyLogoUrl }}" alt="{{ $companyName }}">
                @else
                    {{ strtoupper(substr($companyName, 0, 3)) }}
                @endif
            </div>

            <div>
                <h1 class="company-name">{{ $companyName }}</h1>

                <div class="company-details">
                    @if($companyAddress)
                        <span>{{ $companyAddress }}</span>
                    @endif

                    @if($companyPhone)
                        <span>Tel: {{ $companyPhone }}</span>
                    @endif

                    @if($companyEmail)
                        <span>{{ $companyEmail }}</span>
                    @endif
                </div>
            </div>

            <div class="document-meta">
                <h2 class="document-title">Salary Report</h2>
                <div class="document-label">Generated {{ $generatedAt }}</div>
            </div>
        </header>

        <section class="report-info">
            <div class="info-box">
                <span class="info-label">Payroll Period</span>
                <span class="info-value">{{ $periodName }}</span>
            </div>

            <div class="info-box">
                <span class="info-label">Start Date</span>
                <span class="info-value">{{ $startDate }}</span>
            </div>

            <div class="info-box">
                <span class="info-label">End Date</span>
                <span class="info-value">{{ $endDate }}</span>
            </div>

            <div class="info-box">
                <span class="info-label">Payroll Run</span>
                <span class="info-value">
                    {{ data_get($run, 'id') ? '#' . data_get($run, 'id') : '—' }}
                </span>
            </div>
        </section>

        <section class="filter-summary">
            <div class="filter-item">
                <strong>Department:</strong> {{ $departmentName }}
            </div>

            <div class="filter-item">
                <strong>Employee:</strong> {{ $employeeName }}
            </div>

            <div class="filter-item">
                <strong>Position:</strong> {{ $positionName }}
            </div>

            <div class="filter-item">
                <strong>Employment Status:</strong> {{ $employmentStatusName }}
            </div>
        </section>

        <section class="summary-grid">
            <div class="summary-card">
                <span class="summary-label">Employees</span>
                <span class="summary-value">
                    {{ number_format($employeeCount) }}
                </span>
            </div>

            <div class="summary-card">
                <span class="summary-label">Basic Salary</span>
                <span class="summary-value">{{ $money($basicTotal) }}</span>
            </div>

            <div class="summary-card">
                <span class="summary-label">Gross Salary</span>
                <span class="summary-value">{{ $money($grossTotal) }}</span>
            </div>

            <div class="summary-card danger">
                <span class="summary-label">Employee Deductions</span>
                <span class="summary-value">{{ $money($deductionsTotal) }}</span>
            </div>

            <div class="summary-card success">
                <span class="summary-label">Net Salary</span>
                <span class="summary-value">{{ $money($netTotal) }}</span>
            </div>

            <div class="summary-card warning">
                <span class="summary-label">Employer Cost</span>
                <span class="summary-value">{{ $money($employerCostTotal) }}</span>
            </div>
        </section>

        <section>
            <div class="section-heading">
                <div>
                    <h2 class="section-title">Employee Salary Details</h2>
                    <p class="section-subtitle">
                        Salary, allowances, employee deductions and employer contributions.
                    </p>
                </div>
            </div>

            @if($rows->isEmpty())
                <div class="no-records">
                    No salary records were found for the selected payroll period and filters.
                </div>
            @else
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th class="col-no">#</th>
                                <th class="col-employee">Employee</th>
                                <th class="col-department">Department</th>
                                <th class="col-position">Position</th>
                                <th class="col-money" style="text-align:right;">Basic Salary</th>
                                <th class="col-money" style="text-align:right;">Housing</th>
                                <th class="col-money" style="text-align:right;">Transport</th>
                                <th class="col-money" style="text-align:right;">Other Allow.</th>
                                <th class="col-money" style="text-align:right;">Gross Salary</th>
                                <th class="col-money" style="text-align:right;">Deductions</th>
                                <th class="col-money" style="text-align:right;">Net Salary</th>
                                <th class="col-contribution" style="text-align:right;">Employer Contributions</th>
                                <th class="col-cost" style="text-align:right;">Employer Cost</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($rows as $index => $row)
                                @php
                                    $name = data_get($row, 'employee_name', 'Unknown Employee');
                                    $number = data_get($row, 'employee_number', '');
                                @endphp

                                <tr>
                                    <td class="col-no">{{ $index + 1 }}</td>

                                    <td>
                                        <span class="employee-name">{{ $name }}</span>
                                        @if($number)
                                            <span class="employee-number">{{ $number }}</span>
                                        @endif
                                    </td>

                                    <td>{{ data_get($row, 'department', '—') }}</td>
                                    <td>{{ data_get($row, 'position', '—') }}</td>

                                    <td class="money">
                                        {{ $money($rowValue($row, ['basic_salary', 'basic'])) }}
                                    </td>

                                    <td class="money">
                                        {{ $money($rowValue($row, ['housing_allowance'])) }}
                                    </td>

                                    <td class="money">
                                        {{ $money($rowValue($row, ['transport_allowance'])) }}
                                    </td>

                                    <td class="money">
                                        {{ $money($rowValue($row, ['other_allowances'])) }}
                                    </td>

                                    <td class="money gross">
                                        {{ $money($rowValue($row, ['gross_salary', 'gross_pay', 'gross'])) }}
                                    </td>

                                    <td class="money">
                                        {{ $money($rowValue($row, ['employee_deductions', 'total_deductions', 'deductions'])) }}
                                    </td>

                                    <td class="money net">
                                        {{ $money($rowValue($row, ['net_salary', 'net_pay', 'net'])) }}
                                    </td>

                                    <td class="money">
                                        {{ $money($rowValue($row, ['employer_contributions', 'total_employer_contributions'])) }}
                                    </td>

                                    <td class="money cost">
                                        {{ $money($rowValue($row, ['total_employer_cost', 'total_employment_cost'])) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="4">GRAND TOTAL</td>
                                <td class="money">{{ $money($basicTotal) }}</td>
                                <td class="money">{{ $money($housingTotal) }}</td>
                                <td class="money">{{ $money($transportTotal) }}</td>
                                <td class="money">{{ $money($otherAllowancesTotal) }}</td>
                                <td class="money">{{ $money($grossTotal) }}</td>
                                <td class="money">{{ $money($deductionsTotal) }}</td>
                                <td class="money">{{ $money($netTotal) }}</td>
                                <td class="money">{{ $money($contributionsTotal) }}</td>
                                <td class="money">{{ $money($employerCostTotal) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <section class="report-footer-summary">
                    <div class="footer-stat">
                        <span class="footer-stat-label">Average Basic Salary</span>
                        <span class="footer-stat-value">{{ $money($averageBasic) }}</span>
                    </div>

                    <div class="footer-stat">
                        <span class="footer-stat-label">Average Gross Salary</span>
                        <span class="footer-stat-value">{{ $money($averageGross) }}</span>
                    </div>

                    <div class="footer-stat">
                        <span class="footer-stat-label">Average Net Salary</span>
                        <span class="footer-stat-value">{{ $money($averageNet) }}</span>
                    </div>

                    <div class="footer-stat">
                        <span class="footer-stat-label">Average Employer Cost</span>
                        <span class="footer-stat-value">{{ $money($averageEmployerCost) }}</span>
                    </div>
                </section>
            @endif
        </section>

        <section class="signature-area">
            <div>
                <div class="signature-box"></div>
                <div class="signature-label">Prepared By / Date</div>
            </div>

            <div>
                <div class="signature-box"></div>
                <div class="signature-label">Checked By / Date</div>
            </div>

            <div>
                <div class="signature-box"></div>
                <div class="signature-label">Approved By / Date</div>
            </div>
        </section>

        <footer class="document-bottom">
            <span>Salary Report · {{ $companyName }}</span>
            <span>Payroll Period: {{ $periodName }}</span>
            <span>Generated: {{ $generatedAt }}</span>
        </footer>

    </div>
</div>
</body>
</html>