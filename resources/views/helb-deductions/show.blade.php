<x-app-layout title="HELB Deduction Details">

    <style>
        .kp-helb-show-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 30px;
            font-size: 16px;
            color: #243746;
        }

        .kp-show-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 14px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: #71808c;
            font-size: 14px;
            font-weight: 500;
        }

        .kp-breadcrumb a {
            color: #71808c;
            text-decoration: none;
        }

        .kp-breadcrumb a:hover {
            color: #0d4154;
        }

        .kp-breadcrumb span:last-child {
            color: #0d4154;
            font-weight: 700;
        }

        .kp-show-title {
            margin: 0;
            color: #0d4154;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-show-subtitle {
            margin: 5px 0 0;
            color: #6b7a86;
            font-size: 15px;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all .16s ease;
        }

        .kp-btn-secondary {
            border: 1px solid #ccd9df;
            background: #fff;
            color: #50636d;
        }

        .kp-btn-secondary:hover {
            border-color: #9eb1ba;
            background: #f6f8f9;
            color: #0d4154;
        }

        .kp-btn-primary {
            border: 1px solid #0d4154;
            background: #0d4154;
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .14);
        }

        .kp-btn-primary:hover {
            border-color: #092f3e;
            background: #092f3e;
            color: #fff;
            transform: translateY(-1px);
        }

        .kp-btn-danger {
            border: 1px solid #e1bfc0;
            background: #fff;
            color: #a33a3a;
        }

        .kp-btn-danger:hover {
            border-color: #c98585;
            background: #fff6f6;
            color: #8d2929;
        }

        .kp-show-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, 360px);
            gap: 14px;
            align-items: start;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 14px;
            border: 1px solid #dce5e9;
            border-radius: 10px;
            background: #fff;
            box-shadow:
                0 4px 13px rgba(18, 45, 57, .065),
                4px 4px 0 rgba(13, 65, 84, .025);
        }

        .kp-card::before {
            content: "";
            display: block;
            height: 3px;
            background: linear-gradient(
                90deg,
                #0d4154,
                #2d7186,
                #0d4154
            );
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px 12px;
            border-bottom: 1px solid #e6ecef;
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #edf5f7;
            color: #0d4154;
            flex-shrink: 0;
        }

        .kp-card-title {
            color: #0d4154;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-description {
            margin-top: 2px;
            color: #788791;
            font-size: 13px;
        }

        .kp-card-body {
            padding: 16px;
        }

        .kp-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0;
        }

        .kp-detail-item {
            min-width: 0;
            padding: 11px 13px;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-detail-item:nth-child(odd) {
            border-right: 1px solid #edf1f3;
        }

        .kp-detail-item:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        .kp-detail-label {
            margin-bottom: 4px;
            color: #7b8992;
            font-size: 12px;
            font-weight: 600;
        }

        .kp-detail-value {
            color: #304853;
            font-size: 14px;
            font-weight: 700;
            word-break: break-word;
        }

        .kp-detail-value.muted {
            color: #89969d;
            font-weight: 500;
        }

        .kp-detail-value.money {
            color: #0d4154;
            font-size: 16px;
        }

        .kp-full {
            grid-column: 1 / -1;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .kp-status-active {
            background: #e9f6ee;
            color: #257044;
        }

        .kp-status-inactive {
            background: #f0f2f4;
            color: #65737c;
        }

        .kp-status-completed {
            background: #eaf2f8;
            color: #255a78;
        }

        .kp-status-cancelled {
            background: #fff0f0;
            color: #a33a3a;
        }

        .kp-status-default {
            background: #edf5f7;
            color: #0d4154;
        }

        .kp-employee-banner {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            border: 1px solid #d8e5e9;
            border-radius: 9px;
            background: #f6fafb;
        }

        .kp-employee-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: #edf5f7;
            border: 1px solid #c9dce2;
            color: #0d4154;
            font-size: 17px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .kp-employee-name {
            color: #173b4a;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-employee-number {
            margin-top: 3px;
            color: #788791;
            font-size: 13px;
        }

        .kp-financial-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .kp-financial-box {
            padding: 14px;
            border: 1px solid #dce5e9;
            border-radius: 9px;
            background: #fafcfc;
        }

        .kp-financial-label {
            color: #7b8992;
            font-size: 12px;
            font-weight: 600;
        }

        .kp-financial-value {
            margin-top: 5px;
            color: #0d4154;
            font-size: 19px;
            font-weight: 800;
        }

        .kp-financial-value.balance {
            color: #8a5a22;
        }

        .kp-financial-value.paid {
            color: #257044;
        }

        .kp-progress {
            margin-top: 15px;
        }

        .kp-progress-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 7px;
        }

        .kp-progress-label {
            color: #667781;
            font-size: 12px;
            font-weight: 700;
        }

        .kp-progress-value {
            color: #0d4154;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-progress-track {
            height: 8px;
            overflow: hidden;
            border-radius: 999px;
            background: #e8eef0;
        }

        .kp-progress-bar {
            height: 100%;
            border-radius: 999px;
            background: #0d4154;
            transition: width .2s ease;
        }

        .kp-summary-card {
            position: sticky;
            top: 12px;
        }

        .kp-summary {
            padding: 16px;
        }

        .kp-summary-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border: 1px solid #c7d9df;
            border-radius: 14px;
            background: #edf5f7;
            color: #0d4154;
            font-size: 20px;
            font-weight: 800;
        }

        .kp-summary-name {
            margin-bottom: 3px;
            color: #173b4a;
            font-size: 17px;
            font-weight: 800;
            text-align: center;
        }

        .kp-summary-number {
            color: #788791;
            font-size: 13px;
            text-align: center;
        }

        .kp-summary-divider {
            height: 1px;
            margin: 15px 0;
            background: #e4ebee;
        }

        .kp-summary-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-summary-row:last-child {
            border-bottom: 0;
        }

        .kp-summary-label {
            color: #7a8992;
            font-size: 13px;
        }

        .kp-summary-value {
            color: #344b56;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
        }

        .kp-info-box {
            padding: 12px;
            border: 1px solid #d5e4e9;
            border-radius: 8px;
            background: #f3f8fa;
            color: #506771;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-warning-box {
            padding: 12px;
            border: 1px solid #ead9b7;
            border-radius: 8px;
            background: #fffaf0;
            color: #765b2d;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-notes {
            white-space: pre-line;
            color: #50616b;
            font-size: 14px;
            line-height: 1.6;
        }

        .kp-empty {
            color: #89969d;
            font-size: 14px;
            font-style: italic;
        }

        .kp-action-stack {
            display: grid;
            gap: 8px;
        }

        .kp-action-stack .kp-btn {
            width: 100%;
        }

        .kp-delete-form {
            margin: 0;
        }

        @media (max-width: 1050px) {
            .kp-show-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                position: static;
            }
        }

        @media (max-width: 800px) {
            .kp-financial-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .kp-helb-show-page {
                padding: 7px 8px 20px;
            }

            .kp-show-header {
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-detail-grid {
                grid-template-columns: 1fr;
            }

            .kp-detail-item:nth-child(odd) {
                border-right: 0;
            }

            .kp-detail-item:nth-last-child(-n+2) {
                border-bottom: 1px solid #edf1f3;
            }

            .kp-detail-item:last-child {
                border-bottom: 0;
            }

            .kp-employee-banner {
                align-items: flex-start;
            }
        }
    </style>

    @php
        $employee = $helbDeduction->employee;

        $employeeName = $employee
            ? trim(
                ($employee->first_name ?? '') . ' ' .
                ($employee->middle_name ?? '') . ' ' .
                ($employee->last_name ?? '')
            )
            : 'Unknown Employee';

        $employeeNumber = $employee
            ? ($employee->employee_number ?? $employee->staff_number ?? null)
            : null;

        $employeeWords = preg_split('/\s+/', trim($employeeName));

        $initials =
            strtoupper(
                substr($employeeWords[0] ?? 'H', 0, 1) .
                substr(
                    $employeeWords[count($employeeWords) - 1] ?? 'E',
                    0,
                    1
                )
            );

        $status = strtolower($helbDeduction->status ?? 'active');

        $statusClass = match ($status) {
            'active' => 'kp-status-active',
            'inactive' => 'kp-status-inactive',
            'completed' => 'kp-status-completed',
            'cancelled' => 'kp-status-cancelled',
            default => 'kp-status-default',
        };

        $originalLoan = (float) ($helbDeduction->original_loan_amount ?? 0);
        $outstandingBalance = (float) ($helbDeduction->outstanding_balance ?? 0);
        $deductionAmount = (float) ($helbDeduction->deduction_amount ?? 0);

        $paidAmount = max(
            0,
            $originalLoan - $outstandingBalance
        );

        $repaymentPercentage = $originalLoan > 0
            ? min(
                100,
                max(
                    0,
                    ($paidAmount / $originalLoan) * 100
                )
            )
            : 0;

        $startDate = $helbDeduction->start_date
            ? \Illuminate\Support\Carbon::parse($helbDeduction->start_date)
                ->format('d M Y')
            : '—';

        $endDate = $helbDeduction->end_date
            ? \Illuminate\Support\Carbon::parse($helbDeduction->end_date)
                ->format('d M Y')
            : 'No end date';

        $createdAt = $helbDeduction->created_at
            ? $helbDeduction->created_at->format('d M Y, H:i')
            : '—';

        $updatedAt = $helbDeduction->updated_at
            ? $helbDeduction->updated_at->format('d M Y, H:i')
            : '—';
    @endphp

    <div class="kp-helb-show-page">

        {{-- ================================================================
             HEADER
        ================================================================= --}}
        <div class="kp-show-header">

            <div>

                <div class="kp-breadcrumb">

                    <a href="{{ route('helb-deductions.index') }}">
                        HELB Deductions
                    </a>

                    <span>/</span>

                    <span>
                        Details
                    </span>

                </div>

                <h1 class="kp-show-title">
                    HELB Deduction Details
                </h1>

                <p class="kp-show-subtitle">
                    Review the employee's HELB loan deduction configuration and repayment information.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('helb-deductions.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg width="16" height="16"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>

                    Back
                </a>

                <a
                    href="{{ route('helb-deductions.edit', $helbDeduction) }}"
                    class="kp-btn kp-btn-primary"
                >
                    <svg width="16" height="16"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1
                                 1-4Z"></path>
                    </svg>

                    Edit
                </a>

            </div>

        </div>

        <div class="kp-show-grid">

            {{-- ============================================================
                 MAIN COLUMN
            ============================================================= --}}
            <div class="kp-main-column">

                {{-- ========================================================
                     EMPLOYEE
                ========================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">

                                <svg width="18" height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8
                                             a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>

                            </div>

                            <div>

                                <div class="kp-card-title">
                                    Employee
                                </div>

                                <div class="kp-card-description">
                                    Employee assigned to this HELB deduction.
                                </div>

                            </div>

                        </div>

                        <span class="kp-status {{ $statusClass }}">
                            {{ str_replace('_', ' ', $status) }}
                        </span>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-employee-banner">

                            <div class="kp-employee-avatar">
                                {{ $initials }}
                            </div>

                            <div>

                                <div class="kp-employee-name">
                                    {{ $employeeName }}
                                </div>

                                <div class="kp-employee-number">
                                    Employee Number:
                                    {{ $employeeNumber ?: 'Not available' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     FINANCIAL SUMMARY
                ============================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">

                                <svg width="18" height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 7v10"></path>
                                    <path d="M15 9.5c-.6-.9-1.6-1.5-3-1.5
                                             -1.7 0-3 1-3 2.3
                                             0 3.2 6 1.4 6 4.2
                                             0 1.3-1.3 2.5-3 2.5
                                             -1.4 0-2.5-.5-3.2-1.5"></path>
                                </svg>

                            </div>

                            <div>

                                <div class="kp-card-title">
                                    Financial Summary
                                </div>

                                <div class="kp-card-description">
                                    Loan value, outstanding balance and payroll deduction.
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-financial-grid">

                            <div class="kp-financial-box">

                                <div class="kp-financial-label">
                                    Original Loan
                                </div>

                                <div class="kp-financial-value">
                                    KES {{ number_format($originalLoan, 2) }}
                                </div>

                            </div>

                            <div class="kp-financial-box">

                                <div class="kp-financial-label">
                                    Outstanding Balance
                                </div>

                                <div class="kp-financial-value balance">
                                    KES {{ number_format($outstandingBalance, 2) }}
                                </div>

                            </div>

                            <div class="kp-financial-box">

                                <div class="kp-financial-label">
                                    Payroll Deduction
                                </div>

                                <div class="kp-financial-value">
                                    KES {{ number_format($deductionAmount, 2) }}
                                </div>

                            </div>

                        </div>

                        @if ($originalLoan > 0)

                            <div class="kp-progress">

                                <div class="kp-progress-header">

                                    <span class="kp-progress-label">
                                        Loan Repayment Progress
                                    </span>

                                    <span class="kp-progress-value">
                                        {{ number_format($repaymentPercentage, 1) }}%
                                    </span>

                                </div>

                                <div class="kp-progress-track">

                                    <div
                                        class="kp-progress-bar"
                                        style="width: {{ $repaymentPercentage }}%;"
                                    ></div>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>

                {{-- ========================================================
                     HELB ACCOUNT INFORMATION
                ============================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">

                                <svg width="18" height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="16"
                                          rx="2"></rect>
                                    <path d="M7 8h10"></path>
                                    <path d="M7 12h4"></path>
                                    <path d="M7 16h7"></path>
                                </svg>

                            </div>

                            <div>

                                <div class="kp-card-title">
                                    HELB Account Information
                                </div>

                                <div class="kp-card-description">
                                    Identification and repayment setup.
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-detail-grid">

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    HELB Account Number
                                </div>

                                <div class="kp-detail-value">
                                    {{ $helbDeduction->helb_account_number ?: 'Not provided' }}
                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Loan Reference
                                </div>

                                <div class="kp-detail-value">
                                    {{ $helbDeduction->loan_reference ?: 'Not provided' }}
                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Start Date
                                </div>

                                <div class="kp-detail-value">
                                    {{ $startDate }}
                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    End Date
                                </div>

                                <div class="kp-detail-value">
                                    {{ $endDate }}
                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Status
                                </div>

                                <div class="kp-detail-value">

                                    <span class="kp-status {{ $statusClass }}">
                                        {{ str_replace('_', ' ', $status) }}
                                    </span>

                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Deduction Type
                                </div>

                                <div class="kp-detail-value">
                                    {{ $helbDeduction->is_recurring ? 'Recurring' : 'One-Time' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     NOTES
                ============================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">

                                <svg width="18" height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16
                                             a2 2 0 0 0 2 2h12
                                             a2 2 0 0 0 2-2V8Z"></path>
                                    <path d="M14 2v6h6"></path>
                                    <path d="M8 13h8"></path>
                                    <path d="M8 17h6"></path>
                                </svg>

                            </div>

                            <div>

                                <div class="kp-card-title">
                                    Notes
                                </div>

                                <div class="kp-card-description">
                                    Internal notes attached to this HELB deduction.
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        @if ($helbDeduction->notes)

                            <div class="kp-notes">
                                {{ $helbDeduction->notes }}
                            </div>

                        @else

                            <div class="kp-empty">
                                No notes have been added to this HELB deduction.
                            </div>

                        @endif

                    </div>

                </div>

                {{-- ========================================================
                     RECORD INFORMATION
                ============================================================= --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">

                                <svg width="18" height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 7v5l3 2"></path>
                                </svg>

                            </div>

                            <div>

                                <div class="kp-card-title">
                                    Record Information
                                </div>

                                <div class="kp-card-description">
                                    Audit information for this HELB deduction record.
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-detail-grid">

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Record ID
                                </div>

                                <div class="kp-detail-value">
                                    #{{ $helbDeduction->id }}
                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Created
                                </div>

                                <div class="kp-detail-value">
                                    {{ $createdAt }}
                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Last Updated
                                </div>

                                <div class="kp-detail-value">
                                    {{ $updatedAt }}
                                </div>

                            </div>

                            <div class="kp-detail-item">

                                <div class="kp-detail-label">
                                    Payroll Status
                                </div>

                                <div class="kp-detail-value">
                                    {{ $helbDeduction->is_recurring ? 'Available for recurring payroll processing' : 'One-time deduction configuration' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- ============================================================
                 SIDE COLUMN
            ============================================================= --}}
            <div class="kp-side-column">

                <div class="kp-card kp-summary-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">

                                <svg width="18" height="18"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8
                                             a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>

                            </div>

                            <div>

                                <div class="kp-card-title">
                                    HELB Overview
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="kp-summary">

                        <div class="kp-summary-avatar">
                            {{ $initials }}
                        </div>

                        <div class="kp-summary-name">
                            {{ $employeeName }}
                        </div>

                        <div class="kp-summary-number">
                            {{ $employeeNumber ?: 'Employee Number Not Available' }}
                        </div>

                        <div class="kp-summary-divider"></div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Loan Balance
                            </span>

                            <span class="kp-summary-value">
                                KES {{ number_format($outstandingBalance, 2) }}
                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Monthly Deduction
                            </span>

                            <span class="kp-summary-value">
                                KES {{ number_format($deductionAmount, 2) }}
                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Status
                            </span>

                            <span class="kp-summary-value">

                                <span class="kp-status {{ $statusClass }}">
                                    {{ str_replace('_', ' ', $status) }}
                                </span>

                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Deduction
                            </span>

                            <span class="kp-summary-value">
                                {{ $helbDeduction->is_recurring ? 'Recurring' : 'One-Time' }}
                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Start Date
                            </span>

                            <span class="kp-summary-value">
                                {{ $startDate }}
                            </span>

                        </div>

                        <div class="kp-summary-divider"></div>

                        <div class="kp-info-box">

                            <strong>Payroll Integration</strong><br>

                            This HELB record is configured for payroll processing. The actual payroll deduction should only affect an employee's pay when the payroll processing workflow applies it.

                        </div>

                        <div style="height: 10px;"></div>

                        <div class="kp-action-stack">

                            <a
                                href="{{ route('helb-deductions.edit', $helbDeduction) }}"
                                class="kp-btn kp-btn-primary"
                            >

                                <svg width="16" height="16"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1
                                             1-4Z"></path>
                                </svg>

                                Edit HELB Deduction

                            </a>

                            <form
                                method="POST"
                                action="{{ route('helb-deductions.destroy', $helbDeduction) }}"
                                class="kp-delete-form"
                                onsubmit="return confirm('Are you sure you want to delete this HELB deduction? This action cannot be undone.');"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-danger"
                                >

                                    <svg width="16" height="16"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7
                                                 a2 2 0 0 1-2-2V6"></path>
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4
                                                 a2 2 0 0 1 2 2v2"></path>
                                    </svg>

                                    Delete HELB Deduction

                                </button>

                            </form>

                        </div>

                        <div style="height: 10px;"></div>

                        <div class="kp-warning-box">

                            <strong>Important</strong><br>

                            Deleting this configuration should only be done when it is no longer required and has not been used by payroll records that need to remain auditable.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>