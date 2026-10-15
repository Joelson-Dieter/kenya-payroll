<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Payroll History Report
        @if(!empty($report['period']))
            - {{ $report['period']->name }}
        @endif
    </title>

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #cfdde2;
            --kp-border-soft: #e5edef;

            --kp-text: #18323b;
            --kp-muted: #657980;

            --kp-success: #16794c;
            --kp-warning: #9a6500;

            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            color: var(--kp-text);
            background: #fff;
            font-family:
                Arial,
                Helvetica,
                sans-serif;
            font-size: 16px;
        }

        body {
            padding: 16px;
        }

        .kp-print-page {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
        }

        /*
        |--------------------------------------------------------------------------
        | Header
        |--------------------------------------------------------------------------
        */

        .kp-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--kp-primary);
        }

        .kp-company {
            min-width: 0;
        }

        .kp-company-name {
            margin: 0;
            color: var(--kp-primary);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.2;
        }

        .kp-company-meta {
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-report-heading {
            text-align: right;
        }

        .kp-report-heading h1 {
            margin: 0;
            color: var(--kp-primary);
            font-size: 22px;
            font-weight: 800;
            line-height: 1.25;
        }

        .kp-report-heading p {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        /*
        |--------------------------------------------------------------------------
        | Period Information
        |--------------------------------------------------------------------------
        */

        .kp-period-bar {
            display: grid;
            grid-template-columns:
                minmax(180px, 1.2fr)
                repeat(3, minmax(140px, 1fr));
            gap: 0;
            margin: 14px 0;
            border: 1px solid var(--kp-border);
            border-radius: 6px;
            overflow: hidden;
        }

        .kp-period-item {
            padding: 9px 12px;
            border-right: 1px solid var(--kp-border);
        }

        .kp-period-item:last-child {
            border-right: 0;
        }

        .kp-period-label {
            color: var(--kp-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .kp-period-value {
            margin-top: 3px;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
        }

        /*
        |--------------------------------------------------------------------------
        | Summary
        |--------------------------------------------------------------------------
        */

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 14px;
        }

        .kp-summary-card {
            padding: 9px 10px;
            border: 1px solid var(--kp-border);
            border-radius: 6px;
            background: #fff;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .025em;
        }

        .kp-summary-value {
            margin-top: 4px;
            color: var(--kp-primary);
            font-size: 15px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-summary-success .kp-summary-value {
            color: var(--kp-success);
        }

        .kp-summary-warning .kp-summary-value {
            color: var(--kp-warning);
        }

        /*
        |--------------------------------------------------------------------------
        | Section
        |--------------------------------------------------------------------------
        */

        .kp-section {
            margin-top: 14px;
        }

        .kp-section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
            padding-bottom: 5px;
            border-bottom: 1px solid var(--kp-primary);
        }

        .kp-section-title h2 {
            margin: 0;
            color: var(--kp-primary);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-section-title span {
            color: var(--kp-muted);
            font-size: 11px;
        }

        /*
        |--------------------------------------------------------------------------
        | Tables
        |--------------------------------------------------------------------------
        */

        .kp-table-wrap {
            width: 100%;
            overflow: visible;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .kp-table {
            font-size: 10px;
        }

        .kp-table th {
            padding: 6px 5px;
            background: var(--kp-primary);
            color: #fff;
            border: 1px solid var(--kp-primary);
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .02em;
            text-align: left;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 5px;
            border: 1px solid var(--kp-border-soft);
            color: var(--kp-text);
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table tbody tr:nth-child(even) td {
            background: #f8fafb;
        }

        .kp-table tfoot td {
            padding: 6px 5px;
            background: var(--kp-primary-soft);
            border: 1px solid var(--kp-border);
            color: var(--kp-primary);
            font-weight: 800;
        }

        .kp-money {
            text-align: right !important;
            font-variant-numeric: tabular-nums;
        }

        .kp-employee {
            font-weight: 800;
        }

        .kp-employee-number {
            display: block;
            margin-top: 1px;
            color: var(--kp-muted);
            font-size: 8px;
            font-weight: 400;
        }

        .kp-net {
            color: var(--kp-success) !important;
            font-weight: 800;
        }

        .kp-statutory {
            color: var(--kp-warning);
        }

        /*
        |--------------------------------------------------------------------------
        | Two-column Summary
        |--------------------------------------------------------------------------
        */

        .kp-two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .kp-summary-table {
            font-size: 11px;
        }

        .kp-summary-table th {
            padding: 6px 7px;
            background: #f1f6f8;
            color: var(--kp-primary);
            border: 1px solid var(--kp-border);
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .kp-summary-table td {
            padding: 6px 7px;
            border: 1px solid var(--kp-border-soft);
        }

        .kp-summary-table tr:last-child td {
            font-weight: 800;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        /*
        |--------------------------------------------------------------------------
        | Filters
        |--------------------------------------------------------------------------
        */

        .kp-filter-box {
            margin: 10px 0 12px;
            padding: 7px 9px;
            border: 1px solid var(--kp-border);
            border-radius: 5px;
            background: #fafcfc;
            color: var(--kp-muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .kp-filter-box strong {
            color: var(--kp-text);
        }

        /*
        |--------------------------------------------------------------------------
        | Footer
        |--------------------------------------------------------------------------
        */

        .kp-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid var(--kp-border);
            color: var(--kp-muted);
            font-size: 9px;
        }

        /*
        |--------------------------------------------------------------------------
        | Print Controls
        |--------------------------------------------------------------------------
        */

        .kp-print-actions {
            position: fixed;
            top: 14px;
            right: 14px;
            display: flex;
            gap: 7px;
            z-index: 100;
        }

        .kp-print-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 12px;
            border: 1px solid var(--kp-border);
            border-radius: 6px;
            background: #fff;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(13, 65, 84, .10);
        }

        .kp-print-btn.primary {
            border-color: var(--kp-primary);
            background: var(--kp-primary);
            color: #fff;
        }

        /*
        |--------------------------------------------------------------------------
        | Empty State
        |--------------------------------------------------------------------------
        */

        .kp-empty {
            padding: 30px 15px;
            border: 1px solid var(--kp-border);
            text-align: center;
            color: var(--kp-muted);
            font-size: 14px;
        }

        /*
        |--------------------------------------------------------------------------
        | Print
        |--------------------------------------------------------------------------
        */

        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        @media print {
            html,
            body {
                padding: 0;
                background: #fff;
            }

            .kp-print-actions {
                display: none !important;
            }

            .kp-print-page {
                width: 100%;
            }

            .kp-header {
                padding-bottom: 9px;
            }

            .kp-section {
                break-inside: avoid;
            }

            .kp-summary-card,
            .kp-period-item,
            .kp-filter-box {
                break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }

            .kp-table {
                page-break-inside: auto;
            }

            a {
                color: inherit;
                text-decoration: none;
            }
        }

        @media screen {
            .kp-print-page {
                max-width: 1500px;
            }
        }
    </style>
</head>

<body>

@php
    $summary = $report['summary'] ?? [];
    $statutory = $report['statutory_summary'] ?? [];
    $employer = $report['employer_summary'] ?? [];

    $items = $report['items'] ?? collect();
    $departmentSummary = $report['department_summary'] ?? collect();

    $period = $report['period'] ?? null;

    $money = function ($value) {
        return number_format((float) ($value ?? 0), 2);
    };

    $employeeName = function ($item) {
        return $item->employee_name
            ?? trim(
                ($item->employee?->first_name ?? '')
                . ' '
                . ($item->employee?->last_name ?? '')
            )
            ?: 'Unknown Employee';
    };

    $departmentName = function ($item) {
        return $item->department_name
            ?? $item->department?->name
            ?? 'Unassigned';
    };

    $positionName = function ($item) {
        return $item->position_title
            ?? $item->position?->title
            ?? 'Unassigned';
    };

    $selectedStatus = request('status');
    $selectedStatutoryType = request('statutory_type');

    $selectedDepartmentId = request('department_id');
    $selectedPositionId = request('position_id');
    $selectedEmployeeId = request('employee_id');
@endphp

<div class="kp-print-actions">
    <button
        type="button"
        class="kp-print-btn"
        onclick="window.history.back()"
    >
        Back
    </button>

    <button
        type="button"
        class="kp-print-btn primary"
        onclick="window.print()"
    >
        Print Report
    </button>
</div>

<div class="kp-print-page">

    {{-- ================================================================
         REPORT HEADER
    ================================================================= --}}
    <header class="kp-header">

        <div class="kp-company">
            <h1 class="kp-company-name">
                Kenya Payroll
            </h1>

            <div class="kp-company-meta">
                Payroll &amp; Statutory Reporting
            </div>
        </div>

        <div class="kp-report-heading">
            <h1>
                Payroll History Report
            </h1>

            <p>
                Generated:
                {{ ($report['generated_at'] ?? now())->format('d M Y H:i') }}
            </p>
        </div>

    </header>

    {{-- ================================================================
         PERIOD INFORMATION
    ================================================================= --}}
    @if($period)

        <div class="kp-period-bar">

            <div class="kp-period-item">
                <div class="kp-period-label">
                    Payroll Period
                </div>

                <div class="kp-period-value">
                    {{ $period->name }}
                </div>
            </div>

            <div class="kp-period-item">
                <div class="kp-period-label">
                    Start Date
                </div>

                <div class="kp-period-value">
                    {{ $period->start_date?->format('d M Y') ?? '—' }}
                </div>
            </div>

            <div class="kp-period-item">
                <div class="kp-period-label">
                    End Date
                </div>

                <div class="kp-period-value">
                    {{ $period->end_date?->format('d M Y') ?? '—' }}
                </div>
            </div>

            <div class="kp-period-item">
                <div class="kp-period-label">
                    Pay Date
                </div>

                <div class="kp-period-value">
                    {{ $period->pay_date?->format('d M Y') ?? '—' }}
                </div>
            </div>

        </div>

    @endif

    {{-- ================================================================
         FILTER SUMMARY
    ================================================================= --}}
    @if(
        $selectedDepartmentId ||
        $selectedPositionId ||
        $selectedEmployeeId ||
        $selectedStatus ||
        $selectedStatutoryType
    )

        <div class="kp-filter-box">

            <strong>Report filters:</strong>

            @if($selectedDepartmentId)
                Department ID: {{ $selectedDepartmentId }}
            @endif

            @if($selectedPositionId)
                &nbsp;|&nbsp;
                Position ID: {{ $selectedPositionId }}
            @endif

            @if($selectedEmployeeId)
                &nbsp;|&nbsp;
                Employee ID: {{ $selectedEmployeeId }}
            @endif

            @if($selectedStatus)
                &nbsp;|&nbsp;
                Status:
                {{ ucwords(str_replace('_', ' ', $selectedStatus)) }}
            @endif

            @if($selectedStatutoryType)
                &nbsp;|&nbsp;
                Statutory:
                {{ ucwords(str_replace('_', ' ', $selectedStatutoryType)) }}
            @endif

        </div>

    @endif

    {{-- ================================================================
         SUMMARY CARDS
    ================================================================= --}}
    <section>

        <div class="kp-summary-grid">

            <div class="kp-summary-card">
                <div class="kp-summary-label">
                    Employees
                </div>

                <div class="kp-summary-value">
                    {{ number_format((int) ($summary['employees'] ?? 0)) }}
                </div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-label">
                    Gross Pay
                </div>

                <div class="kp-summary-value">
                    KES {{ $money($summary['gross_pay'] ?? 0) }}
                </div>
            </div>

            <div class="kp-summary-card kp-summary-warning">
                <div class="kp-summary-label">
                    Statutory Deductions
                </div>

                <div class="kp-summary-value">
                    KES {{ $money($statutory['total'] ?? 0) }}
                </div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-label">
                    Total Deductions
                </div>

                <div class="kp-summary-value">
                    KES {{ $money($summary['total_deductions'] ?? 0) }}
                </div>
            </div>

            <div class="kp-summary-card kp-summary-success">
                <div class="kp-summary-label">
                    Net Pay
                </div>

                <div class="kp-summary-value">
                    KES {{ $money($summary['net_pay'] ?? 0) }}
                </div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-label">
                    Total Payroll Cost
                </div>

                <div class="kp-summary-value">
                    KES {{ $money($summary['total_payroll_cost'] ?? 0) }}
                </div>
            </div>

        </div>

    </section>

    {{-- ================================================================
         STATUTORY + EMPLOYER SUMMARY
    ================================================================= --}}
    <section class="kp-section">

        <div class="kp-two-column">

            <div>
                <div class="kp-section-title">
                    <h2>
                        Employee Statutory Deductions
                    </h2>
                </div>

                <table class="kp-summary-table">

                    <thead>
                        <tr>
                            <th>Statutory Item</th>
                            <th style="text-align:right;">
                                Amount (KES)
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>PAYE</td>
                            <td class="kp-money">
                                {{ $money($statutory['paye'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>NSSF</td>
                            <td class="kp-money">
                                {{ $money($statutory['nssf'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>SHIF</td>
                            <td class="kp-money">
                                {{ $money($statutory['shif'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Housing Levy</td>
                            <td class="kp-money">
                                {{ $money($statutory['housing_levy'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Pension</td>
                            <td class="kp-money">
                                {{ $money($statutory['pension'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Total Statutory Deductions</td>
                            <td class="kp-money">
                                {{ $money($statutory['total'] ?? 0) }}
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

            <div>
                <div class="kp-section-title">
                    <h2>
                        Employer Statutory Contributions
                    </h2>
                </div>

                <table class="kp-summary-table">

                    <thead>
                        <tr>
                            <th>Contribution</th>
                            <th style="text-align:right;">
                                Amount (KES)
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Employer NSSF</td>
                            <td class="kp-money">
                                {{ $money($employer['employer_nssf'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Employer Housing Levy</td>
                            <td class="kp-money">
                                {{ $money($employer['employer_housing_levy'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Other Employer Contributions</td>
                            <td class="kp-money">
                                {{ $money($employer['other_employer_contributions'] ?? 0) }}
                            </td>
                        </tr>

                        <tr>
                            <td>Total Employer Contributions</td>
                            <td class="kp-money">
                                {{ $money($employer['total'] ?? 0) }}
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>

    </section>

    {{-- ================================================================
         EMPLOYEE PAYROLL HISTORY
    ================================================================= --}}
    <section class="kp-section">

        <div class="kp-section-title">

            <h2>
                Employee Payroll History
            </h2>

            <span>
                {{ number_format($items->count()) }} employee record(s)
            </span>

        </div>

        @if($items->isEmpty())

            <div class="kp-empty">
                No payroll records were found for the selected criteria.
            </div>

        @else

            <div class="kp-table-wrap">

                <table class="kp-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th class="kp-money">Gross Pay</th>
                            <th class="kp-money">PAYE</th>
                            <th class="kp-money">NSSF</th>
                            <th class="kp-money">SHIF</th>
                            <th class="kp-money">Housing Levy</th>
                            <th class="kp-money">Pension</th>
                            <th class="kp-money">Deductions</th>
                            <th class="kp-money">Net Pay</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($items as $index => $item)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <span class="kp-employee">
                                        {{ $employeeName($item) }}
                                    </span>

                                    @if($item->employee_number)
                                        <span class="kp-employee-number">
                                            {{ $item->employee_number }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $departmentName($item) }}
                                </td>

                                <td>
                                    {{ $positionName($item) }}
                                </td>

                                <td>
                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $item->payrollRun?->status ?? 'unknown'
                                        )
                                    ) }}
                                </td>

                                <td class="kp-money">
                                    {{ $money($item->gross_pay) }}
                                </td>

                                <td class="kp-money kp-statutory">
                                    {{ $money($item->paye) }}
                                </td>

                                <td class="kp-money kp-statutory">
                                    {{ $money($item->nssf) }}
                                </td>

                                <td class="kp-money kp-statutory">
                                    {{ $money($item->shif) }}
                                </td>

                                <td class="kp-money kp-statutory">
                                    {{ $money($item->housing_levy) }}
                                </td>

                                <td class="kp-money kp-statutory">
                                    {{ $money($item->pension_deductions) }}
                                </td>

                                <td class="kp-money">
                                    {{ $money($item->total_deductions) }}
                                </td>

                                <td class="kp-money kp-net">
                                    {{ $money($item->net_pay) }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr>
                            <td colspan="5">
                                TOTAL
                            </td>

                            <td class="kp-money">
                                {{ $money($summary['gross_pay'] ?? 0) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($statutory['paye'] ?? 0) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($statutory['nssf'] ?? 0) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($statutory['shif'] ?? 0) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($statutory['housing_levy'] ?? 0) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($statutory['pension'] ?? 0) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($summary['total_deductions'] ?? 0) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($summary['net_pay'] ?? 0) }}
                            </td>
                        </tr>

                    </tfoot>

                </table>

            </div>

        @endif

    </section>

    {{-- ================================================================
         DEPARTMENT SUMMARY
    ================================================================= --}}
    @if($departmentSummary->isNotEmpty())

        <section class="kp-section">

            <div class="kp-section-title">
                <h2>
                    Department Summary
                </h2>

                <span>
                    Payroll and statutory totals
                </span>
            </div>

            <table class="kp-table">

                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Employees</th>
                        <th class="kp-money">Gross Pay</th>
                        <th class="kp-money">PAYE</th>
                        <th class="kp-money">NSSF</th>
                        <th class="kp-money">SHIF</th>
                        <th class="kp-money">Housing Levy</th>
                        <th class="kp-money">Pension</th>
                        <th class="kp-money">Net Pay</th>
                        <th class="kp-money">Payroll Cost</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($departmentSummary as $department)

                        <tr>

                            <td>
                                <strong>
                                    {{ $department['department_name'] }}
                                </strong>
                            </td>

                            <td>
                                {{ number_format($department['employees']) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($department['gross_pay']) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($department['paye']) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($department['nssf']) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($department['shif']) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($department['housing_levy']) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($department['pension']) }}
                            </td>

                            <td class="kp-money kp-net">
                                {{ $money($department['net_pay']) }}
                            </td>

                            <td class="kp-money">
                                {{ $money($department['payroll_cost']) }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </section>

    @endif

    {{-- ================================================================
         FOOTER
    ================================================================= --}}
    <footer class="kp-footer">

        <div>
            Payroll History Report
        </div>

        <div>
            Generated {{ now()->format('d M Y H:i:s') }}
        </div>

        <div>
            Kenya Payroll
        </div>

    </footer>

</div>

</body>
</html>