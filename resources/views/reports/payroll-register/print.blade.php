<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

<title>Payroll Register</title>

<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-border: #cfdadd;
        --kp-text: #17313b;
        --kp-muted: #667b83;
        --kp-light: #f3f7f8;
        --kp-white: #ffffff;
    }

    * {
        box-sizing: border-box;
    }

    html,
    body {
        margin: 0;
        padding: 0;
        background: #fff;
        color: var(--kp-text);
        font-family: Arial, Helvetica, sans-serif;
        font-size: 9px;
        line-height: 1.35;
    }

    .report-page {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
    }

    /* -------------------------------------------------------------
     * Report Header
     * ------------------------------------------------------------- */

    .report-header {
        display: table;
        width: 100%;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--kp-primary);
    }

    .company-block,
    .report-block {
        display: table-cell;
        vertical-align: top;
    }

    .company-block {
        width: 60%;
    }

    .report-block {
        width: 40%;
        text-align: right;
    }

    .company-name {
        margin: 0;
        color: var(--kp-primary);
        font-size: 17px;
        line-height: 1.2;
        font-weight: 800;
        text-transform: uppercase;
    }

    .company-details {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 8px;
    }

    .report-title {
        margin: 0;
        color: var(--kp-text);
        font-size: 16px;
        line-height: 1.2;
        font-weight: 800;
        text-transform: uppercase;
    }

    .report-subtitle {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 8px;
    }

    .report-period {
        margin-top: 5px;
        color: var(--kp-primary);
        font-size: 10px;
        font-weight: 800;
    }

    /* -------------------------------------------------------------
     * Report Information
     * ------------------------------------------------------------- */

    .report-info {
        width: 100%;
        margin-bottom: 9px;
        border-collapse: collapse;
    }

    .report-info td {
        padding: 4px 6px;
        border: 1px solid var(--kp-border);
        font-size: 8px;
    }

    .report-info .label {
        width: 12%;
        background: var(--kp-light);
        color: var(--kp-muted);
        font-weight: 700;
    }

    .report-info .value {
        width: 21%;
        font-weight: 700;
    }

    /* -------------------------------------------------------------
     * Summary
     * ------------------------------------------------------------- */

    .summary-table {
        width: 100%;
        margin-bottom: 10px;
        border-collapse: separate;
        border-spacing: 4px 0;
    }

    .summary-table td {
        width: 25%;
        padding: 6px 8px;
        border: 1px solid var(--kp-border);
        background: #fff;
        vertical-align: middle;
    }

    .summary-label {
        display: block;
        margin-bottom: 2px;
        color: var(--kp-muted);
        font-size: 7px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .summary-value {
        display: block;
        color: var(--kp-primary);
        font-size: 11px;
        font-weight: 800;
    }

    /* -------------------------------------------------------------
     * Register Table
     * ------------------------------------------------------------- */

    .register-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: auto;
    }

    .register-table thead {
        display: table-header-group;
    }

    .register-table tfoot {
        display: table-footer-group;
    }

    .register-table th {
        padding: 5px 3px;
        border: 1px solid var(--kp-border);
        background: var(--kp-primary);
        color: #fff;
        font-size: 6.5px;
        line-height: 1.2;
        font-weight: 800;
        text-align: right;
        text-transform: uppercase;
        vertical-align: middle;
    }

    .register-table th:first-child {
        text-align: center;
        width: 22px;
    }

    .register-table th:nth-child(2) {
        text-align: left;
    }

    .register-table th:nth-child(3) {
        text-align: left;
    }

    .register-table th:nth-child(4) {
        text-align: left;
    }

    .register-table td {
        padding: 4px 3px;
        border: 1px solid var(--kp-border);
        color: var(--kp-text);
        font-size: 7px;
        line-height: 1.2;
        text-align: right;
        vertical-align: middle;
        white-space: nowrap;
    }

    .register-table td:first-child {
        text-align: center;
    }

    .register-table td:nth-child(2),
    .register-table td:nth-child(3),
    .register-table td:nth-child(4) {
        text-align: left;
    }

    .register-table tbody tr:nth-child(even) td {
        background: #fafcfc;
    }

    .employee-name {
        font-weight: 700;
    }

    .employee-number {
        color: var(--kp-muted);
    }

    .total-row td {
        padding-top: 6px;
        padding-bottom: 6px;
        background: var(--kp-primary) !important;
        border-color: var(--kp-primary);
        color: #fff;
        font-weight: 800;
    }

    .total-label {
        text-align: left !important;
    }

    /* -------------------------------------------------------------
     * Footer
     * ------------------------------------------------------------- */

    .report-footer {
        margin-top: 12px;
        padding-top: 7px;
        border-top: 1px solid var(--kp-border);
    }

    .footer-table {
        width: 100%;
        border-collapse: collapse;
    }

    .footer-table td {
        width: 33.333%;
        padding: 5px 8px;
        color: var(--kp-muted);
        font-size: 7px;
        vertical-align: top;
    }

    .signature-line {
        width: 85%;
        margin-top: 22px;
        border-bottom: 1px solid #7a8b91;
    }

    .signature-label {
        margin-top: 4px;
    }

    .generated {
        text-align: right;
    }

    /* -------------------------------------------------------------
     * Empty State
     * ------------------------------------------------------------- */

    .empty-state {
        padding: 30px;
        border: 1px solid var(--kp-border);
        text-align: center;
    }

    .empty-state h2 {
        margin: 0 0 5px;
        color: var(--kp-text);
        font-size: 13px;
    }

    .empty-state p {
        margin: 0;
        color: var(--kp-muted);
        font-size: 9px;
    }

    /* -------------------------------------------------------------
     * Screen-only controls
     * ------------------------------------------------------------- */

    .screen-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        margin-bottom: 12px;
    }

    .screen-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 0 14px;
        border: 1px solid var(--kp-primary);
        border-radius: 6px;
        background: var(--kp-primary);
        color: #fff;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .screen-button.secondary {
        border-color: var(--kp-border);
        background: #fff;
        color: var(--kp-primary);
    }

    /* -------------------------------------------------------------
     * Print Rules
     * ------------------------------------------------------------- */

    @page {
        size: A4 landscape;
        margin: 8mm;
    }

    @media print {
        html,
        body {
            width: 100%;
            margin: 0;
            padding: 0;
            font-size: 8px;
        }

        .screen-actions {
            display: none !important;
        }

        .report-page {
            width: 100%;
        }

        .register-table {
            width: 100%;
        }

        .register-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .register-table thead {
            display: table-header-group;
        }

        .register-table tfoot {
            display: table-footer-group;
        }

        .report-header {
            margin-bottom: 7px;
        }

        .report-info {
            margin-bottom: 7px;
        }

        .summary-table {
            margin-bottom: 7px;
        }

        .report-footer {
            margin-top: 8px;
        }
    }
</style>
```

</head>

<body>

```
@php
    $period = $report['period'] ?? null;
    $rows = $report['rows'] ?? collect();
    $totals = $report['totals'] ?? [];

    $formatMoney = function ($amount) {
        return number_format((float) ($amount ?? 0), 2);
    };

    $periodName = $period?->name
        ?? ($period ? 'Payroll Period #' . $period->id : 'Payroll Period');

    $periodDates = '';

    if (
        $period &&
        !empty($period->start_date) &&
        !empty($period->end_date)
    ) {
        $periodDates =
            \Carbon\Carbon::parse($period->start_date)->format('d M Y')
            . ' – ' .
            \Carbon\Carbon::parse($period->end_date)->format('d M Y');
    }

    $departmentId = $report['filters']['department_id'] ?? null;
    $employeeId = $report['filters']['employee_id'] ?? null;
    $status = $report['filters']['status'] ?? null;

    $department = null;

    if ($departmentId) {
        $department = \App\Models\Department::find($departmentId);
    }

    $employee = null;

    if ($employeeId) {
        $employee = \App\Models\Employee::find($employeeId);
    }

    $employeeName = $employee
        ? (
            $employee->full_name
            ?? trim(
                ($employee->first_name ?? '') . ' ' .
                ($employee->last_name ?? '')
            )
        )
        : null;

    $generatedAt = now()->format('d M Y H:i');

    $company = null;

    if (class_exists(\App\Models\Company::class)) {
        $company = \App\Models\Company::query()->first();
    }

    $companyName = $company?->name
        ?? config('app.name', 'Kenya Payroll');

    $companyAddress = $company?->address
        ?? $company?->physical_address
        ?? '';

    $companyPhone = $company?->phone
        ?? $company?->telephone
        ?? '';

    $companyEmail = $company?->email ?? '';

    $companyDetails = collect([
        $companyAddress,
        $companyPhone,
        $companyEmail,
    ])->filter()->implode(' • ');
@endphp

<div class="report-page">

    {{-- Screen-only actions --}}
    <div class="screen-actions">
        <a
            href="{{ route('reports.payroll-register.index', request()->query()) }}"
            class="screen-button secondary"
        >
            ← Back to Report
        </a>

        <button
            type="button"
            class="screen-button"
            onclick="window.print()"
        >
            🖨 Print Report
        </button>
    </div>

    {{-- Company / Report Header --}}
    <div class="report-header">

        <div class="company-block">
            <h1 class="company-name">
                {{ $companyName }}
            </h1>

            @if($companyDetails)
                <div class="company-details">
                    {{ $companyDetails }}
                </div>
            @endif
        </div>

        <div class="report-block">
            <h2 class="report-title">
                Payroll Register
            </h2>

            <div class="report-subtitle">
                Employee Payroll Register
            </div>

            <div class="report-period">
                {{ $periodName }}
            </div>

            @if($periodDates)
                <div class="report-subtitle">
                    {{ $periodDates }}
                </div>
            @endif
        </div>

    </div>

    {{-- Report Information --}}
    <table class="report-info">
        <tbody>
            <tr>
                <td class="label">Period</td>
                <td class="value">{{ $periodName }}</td>

                <td class="label">Employees</td>
                <td class="value">
                    {{ number_format($totals['employee_count'] ?? $rows->count()) }}
                </td>

                <td class="label">Status</td>
                <td class="value">
                    {{ $status ? ucfirst($status) : 'All Processed Payroll' }}
                </td>
            </tr>

            <tr>
                <td class="label">Department</td>
                <td class="value">
                    {{ $department?->name ?? 'All Departments' }}
                </td>

                <td class="label">Employee</td>
                <td class="value">
                    {{ $employeeName ?? 'All Employees' }}
                </td>

                <td class="label">Generated</td>
                <td class="value">
                    {{ $generatedAt }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Summary --}}
    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-label">
                    Basic Salary
                </span>

                <span class="summary-value">
                    KSh {{ $formatMoney($totals['basic_salary'] ?? 0) }}
                </span>
            </td>

            <td>
                <span class="summary-label">
                    Gross Pay
                </span>

                <span class="summary-value">
                    KSh {{ $formatMoney($totals['gross_pay'] ?? 0) }}
                </span>
            </td>

            <td>
                <span class="summary-label">
                    Total Deductions
                </span>

                <span class="summary-value">
                    KSh {{ $formatMoney($totals['total_deductions'] ?? 0) }}
                </span>
            </td>

            <td>
                <span class="summary-label">
                    Net Pay
                </span>

                <span class="summary-value">
                    KSh {{ $formatMoney($totals['net_pay'] ?? 0) }}
                </span>
            </td>
        </tr>
    </table>

    {{-- Payroll Register --}}
    @if($rows->isNotEmpty())

        <table class="register-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Employee No.</th>
                    <th>Employee Name</th>
                    <th>Department</th>
                    <th>Basic</th>
                    <th>Allowances</th>
                    <th>Overtime</th>
                    <th>Bonus</th>
                    <th>Gross Pay</th>
                    <th>PAYE</th>
                    <th>NSSF</th>
                    <th>SHIF</th>
                    <th>Housing Levy</th>
                    <th>NITA</th>
                    <th>Pension</th>
                    <th>HELB</th>
                    <th>Other</th>
                    <th>Total Ded.</th>
                    <th>Net Pay</th>
                </tr>
            </thead>

            <tbody>

                @foreach($rows as $index => $row)

                    <tr>
                        <td>
                            {{ $index + 1 }}
                        </td>

                        <td class="employee-number">
                            {{ $row['employee_number'] ?? '—' }}
                        </td>

                        <td class="employee-name">
                            {{ $row['employee_name'] ?? '—' }}
                        </td>

                        <td>
                            {{ $row['department_name'] ?? '—' }}
                        </td>

                        <td>
                            {{ $formatMoney($row['basic_salary'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['allowances'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['overtime'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['bonus'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['gross_pay'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['paye'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['nssf'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['shif'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['housing_levy'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['nita'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['pension'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['helb'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney(
                                ($row['loan'] ?? 0)
                                + ($row['advance'] ?? 0)
                                + ($row['other_deductions'] ?? 0)
                            ) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['total_deductions'] ?? 0) }}
                        </td>

                        <td>
                            {{ $formatMoney($row['net_pay'] ?? 0) }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

            <tfoot>
                <tr class="total-row">

                    <td></td>

                    <td colspan="3" class="total-label">
                        GRAND TOTAL
                    </td>

                    <td>
                        {{ $formatMoney($totals['basic_salary'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['allowances'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['overtime'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['bonus'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['gross_pay'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['paye'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['nssf'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['shif'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['housing_levy'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['nita'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['pension'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['helb'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney(
                            ($totals['loan'] ?? 0)
                            + ($totals['advance'] ?? 0)
                            + ($totals['other_deductions'] ?? 0)
                        ) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['total_deductions'] ?? 0) }}
                    </td>

                    <td>
                        {{ $formatMoney($totals['net_pay'] ?? 0) }}
                    </td>

                </tr>
            </tfoot>

        </table>

    @else

        <div class="empty-state">
            <h2>No Payroll Records Found</h2>

            <p>
                There are no processed payroll records matching the
                selected filters.
            </p>
        </div>

    @endif

    {{-- Footer / Signatures --}}
    <div class="report-footer">

        <table class="footer-table">
            <tr>
                <td>
                    <div class="signature-line"></div>
                    <div class="signature-label">
                        Prepared By
                    </div>
                </td>

                <td>
                    <div class="signature-line"></div>
                    <div class="signature-label">
                        Checked By
                    </div>
                </td>

                <td class="generated">
                    <div>
                        Payroll Register
                    </div>

                    <div>
                        Generated:
                        {{ $generatedAt }}
                    </div>

                    <div style="margin-top: 3px;">
                        KES / Kenya Payroll
                    </div>
                </td>
            </tr>
        </table>

    </div>

</div>

</body>
</html>
