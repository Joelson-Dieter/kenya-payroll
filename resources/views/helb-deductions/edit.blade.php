<x-app-layout title="Edit HELB Deduction">

    <style>
        .kp-helb-form-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 30px;
            font-size: 16px;
            color: #243746;
        }

        .kp-form-header {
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

        .kp-form-title {
            margin: 0;
            color: #0d4154;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-form-subtitle {
            margin: 5px 0 0;
            color: #6b7a86;
            font-size: 15px;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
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
            border: 0;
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

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
            border: 1px solid #edcccc;
            border-radius: 8px;
            background: #fff5f5;
            color: #9c3434;
            font-size: 14px;
        }

        .kp-alert strong {
            display: block;
            margin-bottom: 4px;
        }

        .kp-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .kp-form-grid {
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

        .kp-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field.full {
            grid-column: 1 / -1;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #40545f;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-required {
            color: #b23b3b;
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            border: 1px solid #ccd9df;
            border-radius: 7px;
            background: #fff;
            color: #263944;
            font: inherit;
            font-size: 14px;
            outline: none;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .kp-input,
        .kp-select {
            height: 41px;
            padding: 0 11px;
        }

        .kp-textarea {
            min-height: 105px;
            padding: 10px 11px;
            resize: vertical;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input.is-invalid,
        .kp-select.is-invalid,
        .kp-textarea.is-invalid {
            border-color: #c85b5b;
            background: #fffafa;
        }

        .kp-help {
            margin-top: 5px;
            color: #7c8b94;
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-error {
            margin-top: 5px;
            color: #a33a3a;
            font-size: 12px;
            font-weight: 600;
        }

        .kp-check {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px;
            border: 1px solid #dce5e9;
            border-radius: 8px;
            background: #fafcfc;
            cursor: pointer;
        }

        .kp-check:hover {
            border-color: #b9ccd4;
            background: #f7fafb;
        }

        .kp-check input {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            accent-color: #0d4154;
        }

        .kp-check-title {
            display: block;
            color: #334b57;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-check-text {
            display: block;
            margin-top: 2px;
            color: #7b8992;
            font-size: 12px;
            line-height: 1.4;
        }

        .kp-status-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }

        .kp-status-radio {
            position: relative;
        }

        .kp-status-radio input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-status-radio label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 7px 9px;
            border: 1px solid #ccd9df;
            border-radius: 7px;
            background: #fff;
            color: #52646e;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
            transition: all .15s ease;
        }

        .kp-status-radio input:checked + label {
            border-color: #0d4154;
            background: #edf5f7;
            color: #0d4154;
            box-shadow: inset 0 0 0 1px #0d4154;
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

        .kp-amount-value {
            color: #0d4154;
            font-size: 14px;
            font-weight: 800;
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
            border: 1px solid #eadbb8;
            border-radius: 8px;
            background: #fffaf0;
            color: #78633a;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding: 14px 16px;
            border-top: 1px solid #e5ecef;
            background: #fafcfc;
        }

        .kp-employee-option {
            color: #243746;
        }

        @media (max-width: 1050px) {
            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                position: static;
            }
        }

        @media (max-width: 800px) {
            .kp-status-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .kp-helb-form-page {
                padding: 7px 8px 20px;
            }

            .kp-form-header {
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-fields {
                grid-template-columns: 1fr;
            }

            .kp-field.full {
                grid-column: auto;
            }

            .kp-status-grid {
                grid-template-columns: 1fr;
            }

            .kp-form-footer {
                flex-direction: column-reverse;
            }

            .kp-form-footer .kp-btn {
                width: 100%;
            }
        }
    </style>

    <div class="kp-helb-form-page">

        {{-- ================================================================
             HEADER
        ================================================================= --}}
        <div class="kp-form-header">

            <div>

                <div class="kp-breadcrumb">
                    <a href="{{ route('helb-deductions.index') }}">
                        HELB Deductions
                    </a>

                    <span>/</span>

                    <span>Edit Deduction</span>
                </div>

                <h1 class="kp-form-title">
                    Edit HELB Deduction
                </h1>

                <p class="kp-form-subtitle">
                    Update the employee's HELB loan deduction and repayment details.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('helb-deductions.show', $helbDeduction) }}"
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

                    View Deduction
                </a>

                <a
                    href="{{ route('helb-deductions.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    All HELB Deductions
                </a>

            </div>

        </div>

        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}
        @if ($errors->any())

            <div class="kp-alert">

                <svg width="18" height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>

                <div>

                    <strong>
                        Please correct the following errors:
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            </div>

        @endif

        <form
            method="POST"
            action="{{ route('helb-deductions.update', $helbDeduction) }}"
        >

            @csrf
            @method('PUT')

            <div class="kp-form-grid">

                {{-- ========================================================
                     MAIN COLUMN
                ========================================================= --}}
                <div class="kp-main-column">

                    {{-- ====================================================
                         EMPLOYEE & LOAN INFORMATION
                    ===================================================== --}}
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
                                        Employee & Loan Information
                                    </div>

                                    <div class="kp-card-description">
                                        Identify the employee and HELB loan account being deducted.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field full">

                                    <label for="employee_id">
                                        Employee <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="employee_id"
                                        name="employee_id"
                                        class="kp-select @error('employee_id') is-invalid @enderror"
                                        required
                                    >

                                        <option value="">
                                            Select employee
                                        </option>

                                        @foreach ($employees as $employee)

                                            @php
                                                $employeeName = trim(
                                                    ($employee->first_name ?? '') . ' ' .
                                                    ($employee->middle_name ?? '') . ' ' .
                                                    ($employee->last_name ?? '')
                                                );

                                                $employeeLabel = $employeeName ?: 'Unnamed Employee';

                                                if (!empty($employee->employee_number)) {
                                                    $employeeLabel .= ' — ' . $employee->employee_number;
                                                }
                                            @endphp

                                            <option
                                                value="{{ $employee->id }}"
                                                @selected(
                                                    (string) old(
                                                        'employee_id',
                                                        $helbDeduction->employee_id
                                                    ) === (string) $employee->id
                                                )
                                            >
                                                {{ $employeeLabel }}
                                            </option>

                                        @endforeach

                                    </select>

                                    <div class="kp-help">
                                        Select the employee whose payroll should carry this HELB deduction.
                                    </div>

                                    @error('employee_id')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field">

                                    <label for="helb_account_number">
                                        HELB Account Number
                                    </label>

                                    <input
                                        type="text"
                                        id="helb_account_number"
                                        name="helb_account_number"
                                        value="{{ old('helb_account_number', $helbDeduction->helb_account_number) }}"
                                        class="kp-input @error('helb_account_number') is-invalid @enderror"
                                        placeholder="e.g. HELB123456"
                                    >

                                    @error('helb_account_number')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field">

                                    <label for="loan_reference">
                                        Loan Reference
                                    </label>

                                    <input
                                        type="text"
                                        id="loan_reference"
                                        name="loan_reference"
                                        value="{{ old('loan_reference', $helbDeduction->loan_reference) }}"
                                        class="kp-input @error('loan_reference') is-invalid @enderror"
                                        placeholder="e.g. LOAN-001"
                                    >

                                    @error('loan_reference')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         FINANCIAL DETAILS
                    ===================================================== --}}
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
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="M3 10h18"></path>
                                        <path d="M7 15h4"></path>
                                    </svg>

                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Financial Details
                                    </div>

                                    <div class="kp-card-description">
                                        Loan value, current balance and amount deducted from payroll.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">

                                    <label for="original_loan_amount">
                                        Original Loan Amount (KES)
                                    </label>

                                    <input
                                        type="number"
                                        id="original_loan_amount"
                                        name="original_loan_amount"
                                        value="{{ old('original_loan_amount', $helbDeduction->original_loan_amount) }}"
                                        class="kp-input @error('original_loan_amount') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                    >

                                    @error('original_loan_amount')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field">

                                    <label for="outstanding_balance">
                                        Outstanding Balance (KES)
                                    </label>

                                    <input
                                        type="number"
                                        id="outstanding_balance"
                                        name="outstanding_balance"
                                        value="{{ old('outstanding_balance', $helbDeduction->outstanding_balance) }}"
                                        class="kp-input @error('outstanding_balance') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                    >

                                    <div class="kp-help">
                                        Current unpaid HELB balance before future payroll deductions.
                                    </div>

                                    @error('outstanding_balance')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field">

                                    <label for="deduction_amount">
                                        Deduction Amount (KES)
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="deduction_amount"
                                        name="deduction_amount"
                                        value="{{ old('deduction_amount', $helbDeduction->deduction_amount) }}"
                                        class="kp-input @error('deduction_amount') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        required
                                        placeholder="0.00"
                                    >

                                    <div class="kp-help">
                                        Amount to be deducted from the employee's payroll when this deduction is effective.
                                    </div>

                                    @error('deduction_amount')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field">

                                    <label>
                                        Balance After This Deduction
                                    </label>

                                    <input
                                        type="text"
                                        id="balance_after_deduction"
                                        class="kp-input"
                                        value="KES 0.00"
                                        readonly
                                    >

                                    <div class="kp-help">
                                        Informational calculation only. Payroll processing will apply the actual deduction.
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         DEDUCTION PERIOD
                    ===================================================== --}}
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
                                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                        <path d="m8 14 2 2 5-5"></path>
                                    </svg>

                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Deduction Period
                                    </div>

                                    <div class="kp-card-description">
                                        Define when the HELB deduction becomes effective and when it ends.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">

                                    <label for="start_date">
                                        Start Date <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="start_date"
                                        name="start_date"
                                        value="{{ old(
                                            'start_date',
                                            optional($helbDeduction->start_date)->format('Y-m-d')
                                        ) }}"
                                        class="kp-input @error('start_date') is-invalid @enderror"
                                        required
                                    >

                                    @error('start_date')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field">

                                    <label for="end_date">
                                        End Date
                                    </label>

                                    <input
                                        type="date"
                                        id="end_date"
                                        name="end_date"
                                        value="{{ old(
                                            'end_date',
                                            optional($helbDeduction->end_date)->format('Y-m-d')
                                        ) }}"
                                        class="kp-input @error('end_date') is-invalid @enderror"
                                    >

                                    <div class="kp-help">
                                        Leave blank if the deduction has no scheduled end date.
                                    </div>

                                    @error('end_date')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field full">

                                    <label>
                                        Deduction Status
                                        <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-status-grid">

                                        @foreach ([
                                            'active' => 'Active',
                                            'inactive' => 'Inactive',
                                            'completed' => 'Completed',
                                            'cancelled' => 'Cancelled',
                                        ] as $value => $label)

                                            <div class="kp-status-radio">

                                                <input
                                                    type="radio"
                                                    id="status_{{ $value }}"
                                                    name="status"
                                                    value="{{ $value }}"
                                                    @checked(
                                                        old(
                                                            'status',
                                                            $helbDeduction->status ?: 'active'
                                                        ) === $value
                                                    )
                                                >

                                                <label for="status_{{ $value }}">
                                                    {{ $label }}
                                                </label>

                                            </div>

                                        @endforeach

                                    </div>

                                    @error('status')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field full">

                                    <label class="kp-check">

                                        <input
                                            type="checkbox"
                                            name="is_recurring"
                                            value="1"
                                            @checked(
                                                old(
                                                    'is_recurring',
                                                    $helbDeduction->is_recurring
                                                )
                                            )
                                        >

                                        <span>

                                            <span class="kp-check-title">
                                                Recurring Payroll Deduction
                                            </span>

                                            <span class="kp-check-text">
                                                Continue applying this deduction during eligible payroll periods until the loan is completed, cancelled or otherwise ended.
                                            </span>

                                        </span>

                                    </label>

                                    @error('is_recurring')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         NOTES
                    ===================================================== --}}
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
                                        Additional Information
                                    </div>

                                    <div class="kp-card-description">
                                        Keep internal notes relating to this HELB deduction.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field full">

                                    <label for="notes">
                                        Notes
                                    </label>

                                    <textarea
                                        id="notes"
                                        name="notes"
                                        class="kp-textarea @error('notes') is-invalid @enderror"
                                        placeholder="Add any relevant notes about the HELB loan or deduction..."
                                    >{{ old('notes', $helbDeduction->notes) }}</textarea>

                                    @error('notes')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        <div class="kp-form-footer">

                            <a
                                href="{{ route('helb-deductions.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >

                                <svg width="16" height="16"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5
                                             a2 2 0 0 1 2-2h11l5 5v11
                                             a2 2 0 0 1-2 2Z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>

                                Update HELB Deduction

                            </button>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     SIDE SUMMARY
                ========================================================= --}}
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
                                        HELB Deduction Summary
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-summary">

                            @php
                                $employee = $helbDeduction->employee;

                                $employeeName = $employee
                                    ? trim(
                                        ($employee->first_name ?? '') . ' ' .
                                        ($employee->middle_name ?? '') . ' ' .
                                        ($employee->last_name ?? '')
                                    )
                                    : 'Employee';

                                $employeeName = $employeeName ?: 'Employee';

                                $firstInitial =
                                    strtoupper(substr($employee->first_name ?? 'E', 0, 1));

                                $lastInitial =
                                    strtoupper(substr($employee->last_name ?? 'M', 0, 1));

                                $initials =
                                    ($firstInitial ?: 'E') .
                                    ($lastInitial ?: 'M');

                                $currentOutstanding =
                                    (float) old(
                                        'outstanding_balance',
                                        $helbDeduction->outstanding_balance ?? 0
                                    );

                                $currentDeduction =
                                    (float) old(
                                        'deduction_amount',
                                        $helbDeduction->deduction_amount ?? 0
                                    );
                            @endphp

                            <div
                                class="kp-summary-avatar"
                                id="summaryAvatar"
                            >
                                {{ $initials }}
                            </div>

                            <div
                                class="kp-summary-name"
                                id="summaryEmployeeName"
                            >
                                {{ $employeeName }}
                            </div>

                            <div
                                class="kp-summary-number"
                                id="summaryEmployeeNumber"
                            >
                                {{ $employee->employee_number ?? 'Employee Number' }}
                            </div>

                            <div class="kp-summary-divider"></div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    HELB Account
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryAccount"
                                >
                                    {{ old(
                                        'helb_account_number',
                                        $helbDeduction->helb_account_number
                                    ) ?: 'Not provided' }}
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Loan Reference
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryReference"
                                >
                                    {{ old(
                                        'loan_reference',
                                        $helbDeduction->loan_reference
                                    ) ?: 'Not provided' }}
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Original Loan
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryOriginal"
                                >
                                    KES {{ number_format(
                                        (float) old(
                                            'original_loan_amount',
                                            $helbDeduction->original_loan_amount ?? 0
                                        ),
                                        2
                                    ) }}
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Outstanding
                                </span>

                                <span
                                    class="kp-summary-value kp-amount-value"
                                    id="summaryOutstanding"
                                >
                                    KES {{ number_format($currentOutstanding, 2) }}
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Deduction / Period
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryDeduction"
                                >
                                    KES {{ number_format($currentDeduction, 2) }}
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Frequency
                                </span>

                                <span class="kp-summary-value">
                                    {{ old(
                                        'is_recurring',
                                        $helbDeduction->is_recurring
                                    ) ? 'Recurring' : 'One-off' }}
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Status
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryStatus"
                                >
                                    {{ ucfirst(
                                        old(
                                            'status',
                                            $helbDeduction->status ?: 'active'
                                        )
                                    ) }}
                                </span>

                            </div>

                            <div class="kp-summary-divider"></div>

                            <div class="kp-info-box">
                                Updating this record changes the HELB deduction configuration. The employee's payroll balance is only affected when payroll processing applies the deduction.
                            </div>

                            <div style="height: 10px;"></div>

                            <div class="kp-warning-box">
                                <strong>Important:</strong>
                                Make sure the outstanding balance and deduction amount are accurate before saving. Avoid changing historical values after payroll has already been processed unless the change is intentional.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const employeeSelect =
                document.getElementById('employee_id');

            const accountInput =
                document.getElementById('helb_account_number');

            const referenceInput =
                document.getElementById('loan_reference');

            const originalInput =
                document.getElementById('original_loan_amount');

            const outstandingInput =
                document.getElementById('outstanding_balance');

            const deductionInput =
                document.getElementById('deduction_amount');

            const balanceAfterInput =
                document.getElementById('balance_after_deduction');

            const summaryEmployeeName =
                document.getElementById('summaryEmployeeName');

            const summaryEmployeeNumber =
                document.getElementById('summaryEmployeeNumber');

            const summaryAvatar =
                document.getElementById('summaryAvatar');

            const summaryAccount =
                document.getElementById('summaryAccount');

            const summaryReference =
                document.getElementById('summaryReference');

            const summaryOriginal =
                document.getElementById('summaryOriginal');

            const summaryOutstanding =
                document.getElementById('summaryOutstanding');

            const summaryDeduction =
                document.getElementById('summaryDeduction');

            const summaryStatus =
                document.getElementById('summaryStatus');

            function formatKes(value) {
                const number = parseFloat(value || 0);

                return 'KES ' + number.toLocaleString('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function updateEmployeeSummary() {

                if (!employeeSelect) {
                    return;
                }

                const option =
                    employeeSelect.options[
                        employeeSelect.selectedIndex
                    ];

                if (!option || !option.value) {

                    if (summaryEmployeeName) {
                        summaryEmployeeName.textContent =
                            'Employee';
                    }

                    if (summaryEmployeeNumber) {
                        summaryEmployeeNumber.textContent =
                            'Employee Number';
                    }

                    if (summaryAvatar) {
                        summaryAvatar.textContent = 'EM';
                    }

                    return;
                }

                const text =
                    option.textContent.trim();

                /*
                 * Employee options are generated as:
                 * Name — Employee Number
                 */
                const parts =
                    text.split(' — ');

                const name =
                    parts[0]?.trim() || 'Employee';

                const number =
                    parts[1]?.trim() || 'Employee Number';

                if (summaryEmployeeName) {
                    summaryEmployeeName.textContent = name;
                }

                if (summaryEmployeeNumber) {
                    summaryEmployeeNumber.textContent = number;
                }

                const nameParts =
                    name.split(/\s+/).filter(Boolean);

                const firstInitial =
                    nameParts[0]?.charAt(0).toUpperCase() || 'E';

                const lastInitial =
                    nameParts.length > 1
                        ? nameParts[nameParts.length - 1]
                            .charAt(0)
                            .toUpperCase()
                        : 'M';

                if (summaryAvatar) {
                    summaryAvatar.textContent =
                        firstInitial + lastInitial;
                }
            }

            function updateFinancialSummary() {

                const original =
                    parseFloat(
                        originalInput?.value || 0
                    );

                const outstanding =
                    parseFloat(
                        outstandingInput?.value || 0
                    );

                const deduction =
                    parseFloat(
                        deductionInput?.value || 0
                    );

                const balanceAfter =
                    Math.max(
                        outstanding - deduction,
                        0
                    );

                if (balanceAfterInput) {
                    balanceAfterInput.value =
                        formatKes(balanceAfter);
                }

                if (summaryOriginal) {
                    summaryOriginal.textContent =
                        formatKes(original);
                }

                if (summaryOutstanding) {
                    summaryOutstanding.textContent =
                        formatKes(outstanding);
                }

                if (summaryDeduction) {
                    summaryDeduction.textContent =
                        formatKes(deduction);
                }
            }

            function updateTextSummary() {

                if (summaryAccount) {

                    summaryAccount.textContent =
                        accountInput?.value.trim() ||
                        'Not provided';
                }

                if (summaryReference) {

                    summaryReference.textContent =
                        referenceInput?.value.trim() ||
                        'Not provided';
                }
            }

            function updateStatusSummary() {

                const selected =
                    document.querySelector(
                        'input[name="status"]:checked'
                    );

                if (!selected || !summaryStatus) {
                    return;
                }

                const labels = {
                    active: 'Active',
                    inactive: 'Inactive',
                    completed: 'Completed',
                    cancelled: 'Cancelled'
                };

                summaryStatus.textContent =
                    labels[selected.value] ||
                    selected.value;
            }

            employeeSelect?.addEventListener(
                'change',
                updateEmployeeSummary
            );

            accountInput?.addEventListener(
                'input',
                updateTextSummary
            );

            referenceInput?.addEventListener(
                'input',
                updateTextSummary
            );

            originalInput?.addEventListener(
                'input',
                updateFinancialSummary
            );

            outstandingInput?.addEventListener(
                'input',
                updateFinancialSummary
            );

            deductionInput?.addEventListener(
                'input',
                updateFinancialSummary
            );

            document
                .querySelectorAll('input[name="status"]')
                .forEach(function (radio) {

                    radio.addEventListener(
                        'change',
                        updateStatusSummary
                    );

                });

            updateEmployeeSummary();
            updateFinancialSummary();
            updateTextSummary();
            updateStatusSummary();

        });
    </script>

</x-app-layout>