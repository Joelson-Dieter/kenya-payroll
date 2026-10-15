@php
    /*
    |--------------------------------------------------------------------------
    | Employer Cost Report - Print View
    |--------------------------------------------------------------------------
    */

    $company = $company ?? null;
    $period = $period ?? data_get($report ?? [], 'period');
    $payrollRun = $payrollRun ?? data_get($report ?? [], 'payroll_run');
    $report = $report ?? [];

    $departments = $departments ?? collect();
    $employees = $employees ?? collect();
    $positions = $positions ?? collect();

    /*
    |--------------------------------------------------------------------------
    | Report Data
    |--------------------------------------------------------------------------
    | The report service returns rows and totals inside the report array.
    */

    $totals = data_get($report, 'totals', []);

    $rows = data_get($report, 'rows', []);

    if ($rows instanceof \Illuminate\Support\Collection) {
        $rows = $rows->all();
    } elseif ($rows instanceof \Traversable) {
        $rows = iterator_to_array($rows);
    } elseif (!is_array($rows)) {
        $rows = [];
    }

    /*
    |--------------------------------------------------------------------------
    | Company Details
    |--------------------------------------------------------------------------
    */

    $companyName = data_get($company, 'name')
        ?? data_get($company, 'company_name')
        ?? config('app.name', 'Kenya Payroll');

    $companyAddress = data_get($company, 'address')
        ?? data_get($company, 'physical_address');

    $companyPhone = data_get($company, 'phone')
        ?? data_get($company, 'phone_number');

    $companyEmail = data_get($company, 'email')
        ?? data_get($company, 'email_address');

    $companyPin = data_get($company, 'kra_pin')
        ?? data_get($company, 'pin');

    $companyLogo = data_get($company, 'logo')
        ?? data_get($company, 'logo_path')
        ?? data_get($company, 'company_logo');

    $companyLogoUrl = '';

    if (is_string($companyLogo) && trim($companyLogo) !== '') {
        $companyLogo = trim($companyLogo);

        if (\Illuminate\Support\Str::startsWith(
            $companyLogo,
            ['http://', 'https://', 'data:', '/']
        )) {
            $companyLogoUrl = $companyLogo;
        } else {
            $companyLogoUrl = asset('storage/' . ltrim($companyLogo, '/'));
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Payroll Period
    |--------------------------------------------------------------------------
    */

    $periodName = data_get($period, 'name')
        ?? data_get($period, 'period_name')
        ?? 'Payroll Period';

    $periodStart = data_get($period, 'start_date')
        ?? data_get($period, 'period_start')
        ?? data_get($period, 'from_date');

    $periodEnd = data_get($period, 'end_date')
        ?? data_get($period, 'period_end')
        ?? data_get($period, 'to_date');

    /*
    |--------------------------------------------------------------------------
    | Summary Totals
    |--------------------------------------------------------------------------
    | Read summary values from report.totals, not report itself.
    */

    $grossPay = (float) (
        data_get($totals, 'gross_salary')
        ?? data_get($totals, 'gross_pay')
        ?? data_get($totals, 'total_gross')
        ?? 0
    );

    $totalDeductions = (float) (
        data_get($totals, 'total_deductions')
        ?? data_get($totals, 'deductions')
        ?? 0
    );

    $netPay = (float) (
        data_get($totals, 'net_salary')
        ?? data_get($totals, 'net_pay')
        ?? data_get($totals, 'total_net')
        ?? 0
    );

    $employerContributions = (float) (
        data_get($totals, 'total_employer_contributions')
        ?? data_get($totals, 'employer_contributions')
        ?? 0
    );

    $employerCost = (float) (
        data_get($totals, 'total_employer_cost')
        ?? data_get($totals, 'total_employment_cost')
        ?? $grossPay + $employerContributions
    );

    $payrollCost = (float) (
        data_get($totals, 'total_payroll_cost')
        ?? data_get($totals, 'payroll_cost')
        ?? $employerCost
    );

    $totalBasicSalary = (float) data_get($totals, 'basic_salary', 0);

    /*
    |--------------------------------------------------------------------------
    | Formatting Helpers
    |--------------------------------------------------------------------------
    */

    $currency = data_get($company, 'currency') ?? 'KES';

    $formatMoney = static function ($value) use ($currency) {
        return $currency . ' ' . number_format((float) $value, 2, '.', ',');
    };

    $formatDate = static function ($value) {
        if (empty($value)) {
            return '—';
        }

        try {
            return \Carbon\Carbon::parse($value)->format('d M Y');
        } catch (\Throwable $exception) {
            return (string) $value;
        }
    };

    /*
    |--------------------------------------------------------------------------
    | Selected Filters
    |--------------------------------------------------------------------------
    */

    $filters = data_get($report, 'filters', []);

    $selectedDepartment = data_get($report, 'department_name')
        ?? data_get($filters, 'department_name')
        ?? data_get($filters, 'department')
        ?? 'All Departments';

    $selectedEmployee = data_get($report, 'employee_name')
        ?? data_get($filters, 'employee_name')
        ?? data_get($filters, 'employee')
        ?? 'All Employees';

    $selectedPosition = data_get($report, 'position_name')
        ?? data_get($filters, 'position_name')
        ?? data_get($filters, 'position')
        ?? 'All Positions';

    $employmentStatus = data_get($report, 'employment_status')
        ?? data_get($filters, 'employment_status')
        ?? 'All Statuses';

    $employeeCount = count($rows);

    /*
    |--------------------------------------------------------------------------
    | Row Helpers
    |--------------------------------------------------------------------------
    */

    $getRowValue = static function ($row, array $keys, $default = 0) {
        foreach ($keys as $key) {
            $value = data_get($row, $key);

            if ($value !== null) {
                return $value;
            }
        }

        return $default;
    };

    $getRowMoney = static function ($row, array $keys) use ($getRowValue) {
        return (float) $getRowValue($row, $keys, 0);
    };

    $sumRows = static function (array $keys) use ($rows, $getRowMoney) {
        $sum = 0;

        foreach ($rows as $row) {
            $sum += $getRowMoney($row, $keys);
        }

        return $sum;
    };

    /*
    |--------------------------------------------------------------------------
    | Fallback Totals
    |--------------------------------------------------------------------------
    | If a summary total is absent, calculate it from the returned rows.
    */

    if ($totalBasicSalary == 0 && $employeeCount > 0) {
        $totalBasicSalary = $sumRows(['basic_salary', 'basic']);
    }

    if ($grossPay == 0 && $employeeCount > 0) {
        $grossPay = $sumRows(['gross_salary', 'gross_pay', 'gross']);
    }

    if ($totalDeductions == 0 && $employeeCount > 0) {
        $totalDeductions = $sumRows(['total_deductions', 'deductions']);
    }

    if ($netPay == 0 && $employeeCount > 0) {
        $netPay = $sumRows(['net_salary', 'net_pay', 'net']);
    }

    if ($employerContributions == 0 && $employeeCount > 0) {
        $employerContributions = $sumRows([
            'total_employer_contributions',
            'employer_contributions',
        ]);
    }

    if ($employerCost == 0 && $employeeCount > 0) {
        $employerCost = $sumRows([
            'total_employer_cost',
            'total_employment_cost',
        ]);

        if ($employerCost == 0) {
            $employerCost = $grossPay + $employerContributions;
        }
    }

    if ($payrollCost == 0) {
        $payrollCost = $employerCost;
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employer Cost Report - {{ $periodName }}</title>

    <style>
        :root {
            --primary: #0d4154;
            --primary-light: #eaf3f6;
            --text: #17212b;
            --muted: #64748b;
            --border: #d9e1e7;
            --gross: #087f8c;
            --deductions: #d97706;
            --net: #15803d;
            --employer: #7c3aed;
            --contributions: #2563eb;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #fff;
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            line-height: 1.45;
        }

        body {
            padding: 18px;
        }

        .print-page {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding: 0 0 18px 14px;
            border-left: 5px solid var(--primary);
            border-bottom: 1px solid var(--border);
            margin-bottom: 18px;
        }

        .company-section {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            min-width: 0;
        }

        .company-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px;
            flex-shrink: 0;
        }

        .company-name {
            margin: 0;
            color: var(--primary);
            font-size: 22px;
            line-height: 1.2;
        }

        .company-details {
            margin-top: 4px;
            color: var(--muted);
            font-size: 13px;
        }

        .report-title {
            margin: 10px 0 2px;
            font-size: 20px;
            color: var(--text);
        }

        .report-description {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .report-meta {
            min-width: 250px;
            font-size: 13px;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 4px 0;
            border-bottom: 1px solid #eef2f5;
        }

        .meta-label {
            color: var(--muted);
        }

        .meta-value {
            font-weight: 700;
            text-align: right;
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }

        .filter-card {
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
        }

        .filter-label {
            display: block;
            margin-bottom: 3px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .filter-value {
            font-size: 14px;
            font-weight: 600;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 18px;
        }

        .summary-card {
            min-width: 0;
            min-height: 88px;
            padding: 12px;
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 7px;
        }

        .summary-card.gross {
            border-left-color: var(--gross);
        }

        .summary-card.deductions {
            border-left-color: var(--deductions);
        }

        .summary-card.net {
            border-left-color: var(--net);
        }

        .summary-card.employer {
            border-left-color: var(--employer);
        }

        .summary-card.contributions {
            border-left-color: var(--contributions);
        }

        .summary-label {
            display: block;
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .summary-value {
            display: block;
            font-size: 16px;
            font-weight: 800;
            white-space: nowrap;
        }

        .gross .summary-value,
        .amount-gross,
        .total-gross {
            color: var(--gross);
        }

        .deductions .summary-value,
        .amount-deductions,
        .total-deductions {
            color: var(--deductions);
        }

        .net .summary-value,
        .amount-net,
        .total-net {
            color: var(--net);
        }

        .employer .summary-value,
        .amount-employer,
        .total-employer {
            color: var(--employer);
        }

        .contributions .summary-value,
        .amount-contributions,
        .total-contributions {
            color: var(--contributions);
        }

        .section {
            margin-bottom: 18px;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 0 0 8px;
            padding: 8px 10px;
            background: var(--primary-light);
            border-left: 4px solid var(--primary);
            color: var(--primary);
            font-size: 15px;
            font-weight: 700;
        }

        .section-subtitle {
            font-size: 12px;
            font-weight: 400;
        }

        .table-wrapper {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 7px 8px;
            border: 1px solid var(--border);
            vertical-align: middle;
        }

        th {
            background: #f1f5f7;
            color: #334155;
            font-size: 10px;
            text-transform: uppercase;
            text-align: left;
        }

        td {
            font-size: 12px;
        }

        tbody tr:nth-child(even) td {
            background: #fafcfd;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .employee-name {
            font-weight: 700;
        }

        .employee-number {
            color: var(--muted);
            font-size: 10px;
        }

        .amount-gross,
        .amount-deductions,
        .amount-net,
        .amount-employer,
        .amount-contributions {
            font-weight: 700;
        }

        .total-row td {
            background: #eef4f6 !important;
            border-top: 2px solid var(--primary);
            font-weight: 800;
        }

        .empty-state {
            padding: 24px;
            text-align: center;
            border: 1px solid var(--border);
            background: #fafcfd;
            color: var(--muted);
        }

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
        }

        .footer strong {
            color: var(--text);
        }

        @media screen and (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media screen and (max-width: 700px) {
            body {
                padding: 10px;
            }

            .report-header {
                flex-direction: column;
            }

            .report-meta {
                width: 100%;
            }

            .filters,
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .table-wrapper {
                overflow-x: auto;
            }

            table {
                min-width: 1050px;
            }
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            html,
            body {
                padding: 0 !important;
                margin: 0 !important;
                font-size: 10px;
            }

            .print-page {
                max-width: none;
                width: 100%;
            }

            .report-header {
                margin-bottom: 10px;
                padding-bottom: 10px;
            }

            .company-logo {
                width: 55px;
                height: 55px;
            }

            .company-name {
                font-size: 17px;
            }

            .report-title {
                font-size: 15px;
            }

            .filters {
                gap: 6px;
                margin-bottom: 10px;
            }

            .filter-card {
                padding: 6px 8px;
            }

            .summary-grid {
                gap: 6px;
                margin-bottom: 10px;
            }

            .summary-card {
                min-height: 60px;
                padding: 7px;
            }

            .summary-label {
                font-size: 8px;
                margin-bottom: 4px;
            }

            .summary-value {
                font-size: 11px;
            }

            .section {
                margin-bottom: 10px;
            }

            .section-title {
                padding: 5px 7px;
                font-size: 10px;
            }

            th,
            td {
                padding: 4px 5px;
            }

            th {
                font-size: 8px;
            }

            td {
                font-size: 9px;
            }

            .footer {
                margin-top: 12px;
                font-size: 8px;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
<div class="print-page">

    <header class="report-header">
        <div class="company-section">
            @if (!empty($companyLogoUrl))
                <img
                    src="{{ $companyLogoUrl }}"
                    alt="{{ $companyName }}"
                    class="company-logo"
                >
            @endif

            <div>
                <h1 class="company-name">{{ $companyName }}</h1>

                @if($companyAddress || $companyPhone || $companyEmail || $companyPin)
                    <div class="company-details">
                        @if($companyAddress)
                            <div>{{ $companyAddress }}</div>
                        @endif

                        @if($companyPhone)
                            <span>{{ $companyPhone }}</span>
                        @endif

                        @if($companyPhone && $companyEmail)
                            <span> &bull; </span>
                        @endif

                        @if($companyEmail)
                            <span>{{ $companyEmail }}</span>
                        @endif

                        @if($companyPin)
                            <div>KRA PIN: {{ $companyPin }}</div>
                        @endif
                    </div>
                @endif

                <h2 class="report-title">Employer Cost Report</h2>
                <p class="report-description">
                    Employer payroll cost summary for the selected payroll period.
                </p>
            </div>
        </div>

        <div class="report-meta">
            <div class="meta-row">
                <span class="meta-label">Payroll Period</span>
                <span class="meta-value">{{ $periodName }}</span>
            </div>

            <div class="meta-row">
                <span class="meta-label">Period Start</span>
                <span class="meta-value">{{ $formatDate($periodStart) }}</span>
            </div>

            <div class="meta-row">
                <span class="meta-label">Period End</span>
                <span class="meta-value">{{ $formatDate($periodEnd) }}</span>
            </div>

            @if($payrollRun)
                <div class="meta-row">
                    <span class="meta-label">Payroll Run</span>
                    <span class="meta-value">#{{ data_get($payrollRun, 'id', '—') }}</span>
                </div>
            @endif

            <div class="meta-row">
                <span class="meta-label">Generated</span>
                <span class="meta-value">{{ now()->format('d M Y H:i') }}</span>
            </div>
        </div>
    </header>

    <section class="filters">
        <div class="filter-card">
            <span class="filter-label">Department</span>
            <span class="filter-value">{{ $selectedDepartment }}</span>
        </div>

        <div class="filter-card">
            <span class="filter-label">Employee</span>
            <span class="filter-value">{{ $selectedEmployee }}</span>
        </div>

        <div class="filter-card">
            <span class="filter-label">Position</span>
            <span class="filter-value">{{ $selectedPosition }}</span>
        </div>

        <div class="filter-card">
            <span class="filter-label">Employment Status</span>
            <span class="filter-value">{{ $employmentStatus }}</span>
        </div>
    </section>

    <section class="summary-grid">
        <div class="summary-card gross">
            <span class="summary-label">Gross Pay</span>
            <span class="summary-value">{{ $formatMoney($grossPay) }}</span>
        </div>

        <div class="summary-card deductions">
            <span class="summary-label">Deductions</span>
            <span class="summary-value">{{ $formatMoney($totalDeductions) }}</span>
        </div>

        <div class="summary-card net">
            <span class="summary-label">Net Pay</span>
            <span class="summary-value">{{ $formatMoney($netPay) }}</span>
        </div>

        <div class="summary-card employer">
            <span class="summary-label">Employer Cost</span>
            <span class="summary-value">{{ $formatMoney($employerCost) }}</span>
        </div>

        <div class="summary-card contributions">
            <span class="summary-label">Employer Contributions</span>
            <span class="summary-value">{{ $formatMoney($employerContributions) }}</span>
        </div>

        <div class="summary-card contributions">
            <span class="summary-label">Payroll Cost</span>
            <span class="summary-value">{{ $formatMoney($payrollCost) }}</span>
        </div>
    </section>

    <section class="section">
        <div class="section-title">
            <span>Employee Employer Cost Details</span>
            <span class="section-subtitle">
                {{ $employeeCount }} employee{{ $employeeCount === 1 ? '' : 's' }}
            </span>
        </div>

        @if($employeeCount > 0)
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th class="text-right">Basic Salary</th>
                            <th class="text-right">Gross Pay</th>
                            <th class="text-right">Deductions</th>
                            <th class="text-right">Net Pay</th>
                            <th class="text-right">Employer Contributions</th>
                            <th class="text-right">Employer Cost</th>
                            <th class="text-right">Payroll Cost</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($rows as $index => $row)
                            @php
                                $employee = data_get($row, 'employee');

                                $employeeName = data_get($row, 'employee_name')
                                    ?? data_get($row, 'name')
                                    ?? trim(
                                        data_get($employee, 'first_name', '') . ' ' .
                                        data_get($employee, 'middle_name', '') . ' ' .
                                        data_get($employee, 'last_name', '')
                                    );

                                $employeeName = trim((string) $employeeName)
                                    ?: 'Unknown Employee';

                                $employeeNumber = data_get($row, 'employee_number')
                                    ?? data_get($row, 'staff_number')
                                    ?? data_get($row, 'payroll_number')
                                    ?? data_get($employee, 'employee_number')
                                    ?? data_get($employee, 'employee_code');

                                $departmentName = data_get($row, 'department')
                                    ?? data_get($row, 'department_name')
                                    ?? data_get($row, 'assignment.department.name')
                                    ?? '—';

                                $positionName = data_get($row, 'position')
                                    ?? data_get($row, 'position_name')
                                    ?? data_get($row, 'assignment.position.title')
                                    ?? data_get($row, 'assignment.position.name')
                                    ?? '—';

                                $basicSalary = $getRowMoney(
                                    $row,
                                    ['basic_salary', 'basic']
                                );

                                $rowGross = $getRowMoney(
                                    $row,
                                    ['gross_salary', 'gross_pay', 'gross']
                                );

                                $rowDeductions = $getRowMoney(
                                    $row,
                                    ['total_deductions', 'deductions']
                                );

                                $rowNet = $getRowMoney(
                                    $row,
                                    ['net_salary', 'net_pay', 'net']
                                );

                                $rowContributions = $getRowMoney(
                                    $row,
                                    ['total_employer_contributions', 'employer_contributions']
                                );

                                $rowEmployerCost = $getRowMoney(
                                    $row,
                                    ['total_employer_cost', 'total_employment_cost']
                                );

                                if ($rowEmployerCost == 0) {
                                    $rowEmployerCost = $rowGross + $rowContributions;
                                }

                                $rowPayrollCost = $getRowMoney(
                                    $row,
                                    ['total_payroll_cost', 'payroll_cost']
                                );

                                if ($rowPayrollCost == 0) {
                                    $rowPayrollCost = $rowEmployerCost;
                                }
                            @endphp

                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>

                                <td>
                                    <div class="employee-name">{{ $employeeName }}</div>

                                    @if($employeeNumber)
                                        <div class="employee-number">{{ $employeeNumber }}</div>
                                    @endif
                                </td>

                                <td>{{ $departmentName }}</td>
                                <td>{{ $positionName }}</td>

                                <td class="text-right">
                                    {{ $formatMoney($basicSalary) }}
                                </td>

                                <td class="text-right amount-gross">
                                    {{ $formatMoney($rowGross) }}
                                </td>

                                <td class="text-right amount-deductions">
                                    {{ $formatMoney($rowDeductions) }}
                                </td>

                                <td class="text-right amount-net">
                                    {{ $formatMoney($rowNet) }}
                                </td>

                                <td class="text-right amount-contributions">
                                    {{ $formatMoney($rowContributions) }}
                                </td>

                                <td class="text-right amount-employer">
                                    {{ $formatMoney($rowEmployerCost) }}
                                </td>

                                <td class="text-right amount-contributions">
                                    {{ $formatMoney($rowPayrollCost) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr class="total-row">
                            <td colspan="4" class="text-right">TOTAL</td>

                            <td class="text-right">
                                {{ $formatMoney($totalBasicSalary) }}
                            </td>

                            <td class="text-right total-gross">
                                {{ $formatMoney($grossPay) }}
                            </td>

                            <td class="text-right total-deductions">
                                {{ $formatMoney($totalDeductions) }}
                            </td>

                            <td class="text-right total-net">
                                {{ $formatMoney($netPay) }}
                            </td>

                            <td class="text-right total-contributions">
                                {{ $formatMoney($employerContributions) }}
                            </td>

                            <td class="text-right total-employer">
                                {{ $formatMoney($employerCost) }}
                            </td>

                            <td class="text-right total-contributions">
                                {{ $formatMoney($payrollCost) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="empty-state">
                No employee payroll cost records were found for the selected criteria.
            </div>
        @endif
    </section>

    <footer class="footer">
        <div>
            <strong>{{ $companyName }}</strong><br>
            Employer Cost Report
        </div>

        <div style="text-align: right;">
            Period: <strong>{{ $periodName }}</strong><br>
            Generated: <strong>{{ now()->format('d M Y H:i') }}</strong>
        </div>
    </footer>

</div>
</body>
</html>