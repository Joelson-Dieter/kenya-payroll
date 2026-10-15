<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>
        {{ $statutoryReturn->return_type_label ?? ucwords(str_replace('_', ' ', $statutoryReturn->return_type)) }}
        - Statutory Return
    </title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 12mm;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            color: #172f38;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            line-height: 1.45;
        }

        body {
            padding: 20px;
        }

        .document {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
        }

        .top-bar {
            height: 7px;
            background: #0d4154;
            margin-bottom: 22px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 30px;
            padding-bottom: 18px;
            border-bottom: 2px solid #0d4154;
        }

        .company-name {
            margin: 0;
            color: #0d4154;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .company-details {
            margin-top: 7px;
            color: #647981;
            font-size: 12px;
            line-height: 1.6;
        }

        .document-heading {
            min-width: 260px;
            text-align: right;
        }

        .document-heading h1 {
            margin: 0;
            color: #0d4154;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .document-heading .return-number {
            margin-top: 6px;
            color: #63777f;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            margin-top: 9px;
            padding: 5px 12px;
            border-radius: 20px;
            color: #ffffff;
            background: #0d4154;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .status-draft {
            background: #64748b;
        }

        .status-generated {
            background: #2563eb;
        }

        .status-reviewed {
            background: #7c3aed;
        }

        .status-submitted {
            background: #0369a1;
        }

        .status-paid {
            background: #15803d;
        }

        .status-filed {
            background: #166534;
        }

        .status-rejected {
            background: #b91c1c;
        }

        .status-cancelled {
            background: #475569;
        }

        .section {
            margin-top: 22px;
        }

        .section-title {
            margin: 0 0 9px;
            padding: 8px 10px;
            background: #edf5f7;
            border-left: 4px solid #0d4154;
            color: #0d4154;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .2px;
        }

        .details-table,
        .amount-table,
        .audit-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table td,
        .audit-table td {
            padding: 8px 9px;
            border: 1px solid #dbe5e8;
            vertical-align: top;
        }

        .details-table .label,
        .audit-table .label {
            width: 22%;
            background: #f7fafb;
            color: #60747c;
            font-weight: 700;
        }

        .details-table .value,
        .audit-table .value {
            width: 28%;
            color: #203942;
            font-weight: 600;
        }

        .amount-table th {
            padding: 9px 10px;
            background: #0d4154;
            color: #ffffff;
            border: 1px solid #0d4154;
            text-align: left;
            font-size: 12px;
        }

        .amount-table td {
            padding: 10px;
            border: 1px solid #dbe5e8;
        }

        .amount-table .amount {
            text-align: right;
            font-variant-numeric: tabular-nums;
            font-weight: 700;
        }

        .amount-table .total-row td {
            background: #edf5f7;
            color: #0d4154;
            font-weight: 800;
            border-top: 2px solid #0d4154;
        }

        .summary-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
            border-spacing: 8px 0;
            margin-left: -8px;
            margin-right: -8px;
            width: calc(100% + 16px);
        }

        .summary-card {
            display: table-cell;
            width: 25%;
            padding: 12px;
            border: 1px solid #dbe5e8;
            background: #f8fafb;
            vertical-align: top;
        }

        .summary-card .label {
            color: #71848b;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .summary-card .amount {
            margin-top: 5px;
            color: #0d4154;
            font-size: 16px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .summary-card .subtext {
            margin-top: 3px;
            color: #71848b;
            font-size: 10px;
        }

        .note-box {
            padding: 11px 13px;
            border: 1px solid #dbe5e8;
            background: #fafcfc;
            color: #435960;
            white-space: pre-line;
        }

        .footer {
            margin-top: 30px;
            padding-top: 13px;
            border-top: 1px solid #dbe5e8;
            display: flex;
            justify-content: space-between;
            gap: 20px;
            color: #74868d;
            font-size: 10px;
        }

        .print-controls {
            position: fixed;
            top: 18px;
            right: 18px;
            display: flex;
            gap: 8px;
            z-index: 100;
        }

        .print-button {
            border: 0;
            border-radius: 6px;
            padding: 9px 14px;
            background: #0d4154;
            color: #ffffff;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .print-button.secondary {
            background: #64748b;
        }

        .muted {
            color: #75878d;
        }

        @media print {
            body {
                padding: 0;
            }

            .document {
                max-width: none;
            }

            .print-controls {
                display: none !important;
            }

            .section {
                break-inside: avoid;
            }

            .section-title,
            .amount-table th {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .status {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        @media screen and (max-width: 700px) {
            body {
                padding: 10px;
            }

            .header {
                display: block;
            }

            .document-heading {
                margin-top: 15px;
                text-align: left;
            }

            .summary-grid {
                display: block;
                width: 100%;
                margin: 0;
            }

            .summary-card {
                display: block;
                width: 100%;
                margin-bottom: 8px;
            }

            .details-table,
            .amount-table,
            .audit-table {
                font-size: 12px;
            }

            .print-controls {
                position: static;
                margin-bottom: 15px;
            }
        }
    </style>
</head>

@php
    $returnTypeLabels = [
        'paye' => 'PAYE',
        'nssf' => 'NSSF',
        'shif' => 'SHIF',
        'housing_levy' => 'Housing Levy',
        'nita' => 'NITA',
        'pension' => 'Pension',
        'helb' => 'HELB',
    ];

    $authorities = [
        'paye' => 'Kenya Revenue Authority (KRA)',
        'nssf' => 'National Social Security Fund (NSSF)',
        'shif' => 'Social Health Authority (SHA)',
        'housing_levy' => 'Kenya Revenue Authority (KRA)',
        'nita' => 'National Industrial Training Authority (NITA)',
        'pension' => 'Pension Scheme / Trustee',
        'helb' => 'Higher Education Loans Board (HELB)',
    ];

    $statusLabels = [
        'draft' => 'Draft',
        'generated' => 'Generated',
        'reviewed' => 'Reviewed',
        'submitted' => 'Submitted',
        'paid' => 'Paid',
        'filed' => 'Filed',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
    ];

    $statusClass = 'status-' . ($statutoryReturn->status ?? 'draft');

    $returnType = $returnTypeLabels[$statutoryReturn->return_type]
        ?? ucwords(str_replace('_', ' ', $statutoryReturn->return_type));

    $authority = $authorities[$statutoryReturn->return_type]
        ?? ($statutoryReturn->authority ?: 'Statutory Authority');

    $status = $statusLabels[$statutoryReturn->status]
        ?? ucwords(str_replace('_', ' ', $statutoryReturn->status));

    $currency = $statutoryReturn->currency
        ?? optional($statutoryReturn->payrollRun)->currency
        ?? 'KES';

    $employeeAmount = (float) ($statutoryReturn->employee_amount ?? 0);
    $employerAmount = (float) ($statutoryReturn->employer_amount ?? 0);
    $totalAmount = (float) ($statutoryReturn->total_amount ?? 0);
    $paidAmount = (float) ($statutoryReturn->paid_amount ?? 0);

    $outstandingAmount = max(
        0,
        $totalAmount - $paidAmount
    );

    $period = $statutoryReturn->payrollPeriod;
    $payrollRun = $statutoryReturn->payrollRun;

    $company = $company
        ?? optional($payrollRun)->company
        ?? optional($period)->company
        ?? null;
@endphp

<body>

<div class="print-controls">
    <button type="button" class="print-button" onclick="window.print()">
        Print Return
    </button>

    <button
        type="button"
        class="print-button secondary"
        onclick="window.close()"
    >
        Close
    </button>
</div>

<div class="document">

    <div class="top-bar"></div>

    {{-- ================================================================
         HEADER
    ================================================================= --}}
    <div class="header">

        <div>
            <h2 class="company-name">
                {{ $company->name ?? config('app.name', 'Kenya Payroll') }}
            </h2>

            <div class="company-details">
                @if(!empty($company?->address))
                    {{ $company->address }}<br>
                @endif

                @if(!empty($company?->phone))
                    Tel: {{ $company->phone }}
                @endif

                @if(!empty($company?->email))
                    @if(!empty($company?->phone)) &nbsp; | &nbsp; @endif
                    Email: {{ $company->email }}
                @endif

                @if(!empty($company?->kra_pin))
                    <br>KRA PIN: {{ $company->kra_pin }}
                @endif
            </div>
        </div>

        <div class="document-heading">

            <h1>{{ $returnType }} Return</h1>

            <div class="return-number">
                Return No:
                <strong>
                    {{ $statutoryReturn->return_number ?: 'Not Assigned' }}
                </strong>
            </div>

            <div class="status {{ $statusClass }}">
                {{ $status }}
            </div>

        </div>

    </div>

    {{-- ================================================================
         RETURN DETAILS
    ================================================================= --}}
    <div class="section">

        <h3 class="section-title">
            Return Details
        </h3>

        <table class="details-table">
            <tr>
                <td class="label">Return Type</td>
                <td class="value">{{ $returnType }}</td>

                <td class="label">Authority</td>
                <td class="value">{{ $authority }}</td>
            </tr>

            <tr>
                <td class="label">Payroll Period</td>
                <td class="value">
                    {{ $period?->name ?? '—' }}
                </td>

                <td class="label">Payroll Run</td>
                <td class="value">
                    {{ $payrollRun?->run_number
                        ?? $payrollRun?->reference
                        ?? ('Run #' . ($payrollRun?->id ?? '—')) }}
                </td>
            </tr>

            <tr>
                <td class="label">Period Start</td>
                <td class="value">
                    {{ optional($statutoryReturn->period_start)->format('d M Y') ?? '—' }}
                </td>

                <td class="label">Period End</td>
                <td class="value">
                    {{ optional($statutoryReturn->period_end)->format('d M Y') ?? '—' }}
                </td>
            </tr>

            <tr>
                <td class="label">Due Date</td>
                <td class="value">
                    {{ optional($statutoryReturn->due_date)->format('d M Y') ?? '—' }}
                </td>

                <td class="label">Generated</td>
                <td class="value">
                    {{ optional($statutoryReturn->created_at)->format('d M Y H:i') ?? '—' }}
                </td>
            </tr>
        </table>

    </div>

    {{-- ================================================================
         FINANCIAL SUMMARY
    ================================================================= --}}
    <div class="section">

        <h3 class="section-title">
            Financial Summary
        </h3>

        <div class="summary-grid">

            <div class="summary-card">
                <div class="label">
                    Employee Amount
                </div>

                <div class="amount">
                    {{ $currency }}
                    {{ number_format($employeeAmount, 2) }}
                </div>

                <div class="subtext">
                    Employee statutory contribution
                </div>
            </div>

            <div class="summary-card">
                <div class="label">
                    Employer Amount
                </div>

                <div class="amount">
                    {{ $currency }}
                    {{ number_format($employerAmount, 2) }}
                </div>

                <div class="subtext">
                    Employer statutory contribution
                </div>
            </div>

            <div class="summary-card">
                <div class="label">
                    Total Liability
                </div>

                <div class="amount">
                    {{ $currency }}
                    {{ number_format($totalAmount, 2) }}
                </div>

                <div class="subtext">
                    Total amount payable
                </div>
            </div>

            <div class="summary-card">
                <div class="label">
                    Outstanding
                </div>

                <div class="amount">
                    {{ $currency }}
                    {{ number_format($outstandingAmount, 2) }}
                </div>

                <div class="subtext">
                    Balance remaining
                </div>
            </div>

        </div>

    </div>

    {{-- ================================================================
         CONTRIBUTION BREAKDOWN
    ================================================================= --}}
    <div class="section">

        <h3 class="section-title">
            Contribution Breakdown
        </h3>

        <table class="amount-table">

            <thead>
                <tr>
                    <th>Description</th>
                    <th style="width: 22%; text-align: right;">
                        Amount
                    </th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>
                        Employee statutory contribution
                    </td>

                    <td class="amount">
                        {{ $currency }}
                        {{ number_format($employeeAmount, 2) }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Employer statutory contribution
                    </td>

                    <td class="amount">
                        {{ $currency }}
                        {{ number_format($employerAmount, 2) }}
                    </td>
                </tr>

                <tr class="total-row">
                    <td>
                        Total statutory liability
                    </td>

                    <td class="amount">
                        {{ $currency }}
                        {{ number_format($totalAmount, 2) }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Amount paid
                    </td>

                    <td class="amount">
                        {{ $currency }}
                        {{ number_format($paidAmount, 2) }}
                    </td>
                </tr>

                <tr class="total-row">
                    <td>
                        Outstanding balance
                    </td>

                    <td class="amount">
                        {{ $currency }}
                        {{ number_format($outstandingAmount, 2) }}
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    {{-- ================================================================
         SUBMISSION DETAILS
    ================================================================= --}}
    <div class="section">

        <h3 class="section-title">
            Submission Details
        </h3>

        <table class="audit-table">

            <tr>
                <td class="label">Submission Reference</td>
                <td class="value">
                    {{ $statutoryReturn->submission_reference ?: '—' }}
                </td>

                <td class="label">Submitted At</td>
                <td class="value">
                    {{ optional($statutoryReturn->submitted_at)->format('d M Y H:i') ?? '—' }}
                </td>
            </tr>

            <tr>
                <td class="label">Payment Reference</td>
                <td class="value">
                    {{ $statutoryReturn->payment_reference ?: '—' }}
                </td>

                <td class="label">Paid At</td>
                <td class="value">
                    {{ optional($statutoryReturn->paid_at)->format('d M Y H:i') ?? '—' }}
                </td>
            </tr>

            <tr>
                <td class="label">Paid Amount</td>
                <td class="value">
                    {{ $currency }}
                    {{ number_format($paidAmount, 2) }}
                </td>

                <td class="label">Current Status</td>
                <td class="value">
                    {{ $status }}
                </td>
            </tr>

        </table>

    </div>

    {{-- ================================================================
         NOTES
    ================================================================= --}}
    @if(!empty($statutoryReturn->notes))

        <div class="section">

            <h3 class="section-title">
                Notes
            </h3>

            <div class="note-box">
                {{ $statutoryReturn->notes }}
            </div>

        </div>

    @endif

    {{-- ================================================================
         DECLARATION
    ================================================================= --}}
    <div class="section">

        <h3 class="section-title">
            Record Declaration
        </h3>

        <div class="note-box">
            This document is a payroll statutory return record generated
            from the Kenya Payroll system. The amounts shown above are
            based on the payroll run associated with this statutory return.
            The document should be retained together with the relevant
            statutory submission and payment evidence.
        </div>

    </div>

    {{-- ================================================================
         FOOTER
    ================================================================= --}}
    <div class="footer">

        <div>
            Generated by {{ config('app.name', 'Kenya Payroll') }}
        </div>

        <div>
            Printed:
            {{ now()->format('d M Y H:i') }}
        </div>

    </div>

</div>

</body>
</html>