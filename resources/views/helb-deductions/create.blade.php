<x-app-layout title="Add HELB Deduction">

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
            min-height: 95px;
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

        .kp-check-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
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

        .kp-radio-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }

        .kp-radio {
            position: relative;
        }

        .kp-radio input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-radio label {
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
        }

        .kp-radio input:checked + label {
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

        .kp-summary-value.highlight {
            color: #0d4154;
            font-size: 15px;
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

        .kp-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding: 14px 16px;
            border-top: 1px solid #e5ecef;
            background: #fafcfc;
        }

        .kp-status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 9px;
            border-radius: 999px;
            background: #edf5f7;
            color: #0d4154;
            font-size: 12px;
            font-weight: 800;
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
            .kp-radio-grid {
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

            .kp-fields,
            .kp-check-grid {
                grid-template-columns: 1fr;
            }

            .kp-field.full {
                grid-column: auto;
            }

            .kp-radio-grid {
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

                    <span>Add HELB Deduction</span>
                </div>

                <h1 class="kp-form-title">
                    Add HELB Deduction
                </h1>

                <p class="kp-form-subtitle">
                    Set up an employee's HELB loan deduction for payroll processing.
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

                    Back to HELB Deductions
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
            action="{{ route('helb-deductions.store') }}"
        >
            @csrf

            <div class="kp-form-grid">

                {{-- ========================================================
                     MAIN COLUMN
                ========================================================= --}}
                <div class="kp-main-column">

                    {{-- ====================================================
                         EMPLOYEE INFORMATION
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
                                        Employee Information
                                    </div>

                                    <div class="kp-card-description">
                                        Select the employee who will have the HELB deduction.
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

                                                $employeeNumber =
                                                    $employee->employee_number
                                                    ?? $employee->staff_number
                                                    ?? null;
                                            @endphp

                                            <option
                                                value="{{ $employee->id }}"
                                                @selected((string) old('employee_id') === (string) $employee->id)
                                            >
                                                {{ $employeeName ?: 'Employee #' . $employee->id }}
                                                @if ($employeeNumber)
                                                    — {{ $employeeNumber }}
                                                @endif
                                            </option>

                                        @endforeach

                                    </select>

                                    <div class="kp-help">
                                        HELB deductions are linked directly to an employee and can later be included in payroll processing.
                                    </div>

                                    @error('employee_id')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         HELB LOAN INFORMATION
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
                                        <rect x="3" y="4" width="18" height="16"
                                              rx="2"></rect>
                                        <path d="M7 8h10"></path>
                                        <path d="M7 12h4"></path>
                                        <path d="M7 16h7"></path>
                                    </svg>

                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        HELB Loan Information
                                    </div>

                                    <div class="kp-card-description">
                                        Record the HELB account and loan reference details.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">

                                    <label for="helb_account_number">
                                        HELB Account Number
                                    </label>

                                    <input
                                        type="text"
                                        id="helb_account_number"
                                        name="helb_account_number"
                                        value="{{ old('helb_account_number') }}"
                                        class="kp-input @error('helb_account_number') is-invalid @enderror"
                                        placeholder="e.g. HELB123456"
                                    >

                                    <div class="kp-help">
                                        Enter the employee's HELB account or identification number.
                                    </div>

                                    @error('helb_account_number')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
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
                                        value="{{ old('loan_reference') }}"
                                        class="kp-input @error('loan_reference') is-invalid @enderror"
                                        placeholder="e.g. LOAN-001"
                                    >

                                    <div class="kp-help">
                                        Internal or HELB loan reference used to identify the loan.
                                    </div>

                                    @error('loan_reference')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         FINANCIAL INFORMATION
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
                                        Financial Information
                                    </div>

                                    <div class="kp-card-description">
                                        Enter the loan amount, current balance and payroll deduction.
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
                                        value="{{ old('original_loan_amount', '0.00') }}"
                                        class="kp-input @error('original_loan_amount') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                    >

                                    @error('original_loan_amount')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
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
                                        value="{{ old('outstanding_balance', '0.00') }}"
                                        class="kp-input @error('outstanding_balance') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                    >

                                    <div class="kp-help">
                                        Current balance remaining on the HELB loan.
                                    </div>

                                    @error('outstanding_balance')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="kp-field full">

                                    <label for="deduction_amount">
                                        Payroll Deduction Amount (KES)
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="deduction_amount"
                                        name="deduction_amount"
                                        value="{{ old('deduction_amount', '0.00') }}"
                                        class="kp-input @error('deduction_amount') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        required
                                        placeholder="0.00"
                                    >

                                    <div class="kp-help">
                                        Amount to be deducted from the employee's payroll for each applicable payroll period.
                                    </div>

                                    @error('deduction_amount')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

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
                                        <rect x="3" y="4" width="18" height="17"
                                              rx="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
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
                                        value="{{ old('start_date', now()->format('Y-m-d')) }}"
                                        class="kp-input @error('start_date') is-invalid @enderror"
                                        required
                                    >

                                    <div class="kp-help">
                                        The deduction will be considered effective from this date.
                                    </div>

                                    @error('start_date')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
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
                                        value="{{ old('end_date') }}"
                                        class="kp-input @error('end_date') is-invalid @enderror"
                                    >

                                    <div class="kp-help">
                                        Leave blank if the deduction does not currently have a planned end date.
                                    </div>

                                    @error('end_date')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="kp-field full">

                                    <label>
                                        Deduction Status <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-radio-grid">

                                        @foreach ([
                                            'active' => 'Active',
                                            'inactive' => 'Inactive',
                                            'completed' => 'Completed',
                                            'cancelled' => 'Cancelled',
                                        ] as $value => $label)

                                            <div class="kp-radio">

                                                <input
                                                    type="radio"
                                                    id="status_{{ $value }}"
                                                    name="status"
                                                    value="{{ $value }}"
                                                    @checked(old('status', 'active') === $value)
                                                >

                                                <label for="status_{{ $value }}">
                                                    {{ $label }}
                                                </label>

                                            </div>

                                        @endforeach

                                    </div>

                                    @error('status')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         DEDUCTION SETTINGS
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
                                        <circle cx="12" cy="12" r="3"></circle>
                                        <path d="M19.4 15a1.7 1.7 0 0 0
                                                 .3 1.9l.1.1-1.8 1.8-.1-.1
                                                 a1.7 1.7 0 0 0-1.9-.3
                                                 1.7 1.7 0 0 0-1 1.6V20h-2.5
                                                 v-.1a1.7 1.7 0 0 0-1-1.6
                                                 1.7 1.7 0 0 0-1.9.3l-.1.1
                                                 -1.8-1.8.1-.1a1.7 1.7 0 0 0
                                                 .3-1.9 1.7 1.7 0 0 0-1.6-1H6
                                                 v-2.5h.1a1.7 1.7 0 0 0
                                                 1.6-1 1.7 1.7 0 0 0-.3-1.9
                                                 l-.1-.1 1.8-1.8.1.1a1.7 1.7
                                                 0 0 0 1.9.3 1.7 1.7 0 0 0
                                                 1-1.6V4h2.5v.1a1.7 1.7 0 0 0
                                                 1 1.6 1.7 1.7 0 0 0 1.9-.3
                                                 l.1-.1 1.8 1.8-.1.1a1.7 1.7
                                                 0 0 0-.3 1.9 1.7 1.7 0 0 0
                                                 1.6 1H20v2.5h-.1a1.7 1.7 0 0 0
                                                 -1.6 1Z"></path>
                                    </svg>

                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Deduction Settings
                                    </div>

                                    <div class="kp-card-description">
                                        Control whether this deduction repeats during payroll processing.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field full">

                                    <div class="kp-check-grid">

                                        <label class="kp-check">

                                            <input
                                                type="checkbox"
                                                id="is_recurring"
                                                name="is_recurring"
                                                value="1"
                                                @checked(old('is_recurring', true))
                                            >

                                            <span>

                                                <span class="kp-check-title">
                                                    Recurring Payroll Deduction
                                                </span>

                                                <span class="kp-check-text">
                                                    Automatically make this deduction available for applicable payroll periods while the HELB record remains active.
                                                </span>

                                            </span>

                                        </label>

                                    </div>

                                    @error('is_recurring')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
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
                                        Add internal notes relating to the employee's HELB deduction.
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
                                        placeholder="Add any relevant HELB notes, repayment instructions or internal comments..."
                                    >{{ old('notes') }}</textarea>

                                    @error('notes')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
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
                                    <polyline points="7 3 15 3 15 8"></polyline>
                                </svg>

                                Save HELB Deduction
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
                                        HELB Setup Summary
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-summary">

                            <div
                                class="kp-summary-avatar"
                                id="employeeInitials"
                            >
                                HE
                            </div>

                            <div
                                class="kp-summary-name"
                                id="employeeName"
                            >
                                Select Employee
                            </div>

                            <div
                                class="kp-summary-number"
                                id="employeeNumber"
                            >
                                HELB Deduction
                            </div>

                            <div class="kp-summary-divider"></div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Deduction
                                </span>

                                <span
                                    class="kp-summary-value highlight"
                                    id="summaryDeduction"
                                >
                                    KES 0.00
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
                                    KES 0.00
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Outstanding
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryOutstanding"
                                >
                                    KES 0.00
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Start Date
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryStartDate"
                                >
                                    {{ old('start_date', now()->format('Y-m-d')) }}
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
                                    Active
                                </span>

                            </div>

                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Frequency
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryRecurring"
                                >
                                    Recurring
                                </span>

                            </div>

                            <div class="kp-summary-divider"></div>

                            <div class="kp-info-box">

                                <strong>Payroll Impact</strong><br>

                                This record defines the HELB deduction to be considered during payroll processing. Saving the record does not by itself deduct money from an employee's salary.

                            </div>

                            <div style="height: 10px;"></div>

                            <div class="kp-warning-box">

                                <strong>Important</strong><br>

                                Ensure the employee, HELB account number, deduction amount and outstanding balance are accurate before saving.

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

            const employeeName =
                document.getElementById('employeeName');

            const employeeInitials =
                document.getElementById('employeeInitials');

            const deductionAmount =
                document.getElementById('deduction_amount');

            const originalLoanAmount =
                document.getElementById('original_loan_amount');

            const outstandingBalance =
                document.getElementById('outstanding_balance');

            const startDate =
                document.getElementById('start_date');

            const summaryDeduction =
                document.getElementById('summaryDeduction');

            const summaryOriginal =
                document.getElementById('summaryOriginal');

            const summaryOutstanding =
                document.getElementById('summaryOutstanding');

            const summaryStartDate =
                document.getElementById('summaryStartDate');

            const summaryStatus =
                document.getElementById('summaryStatus');

            const summaryRecurring =
                document.getElementById('summaryRecurring');

            const employeeNumber =
                document.getElementById('employeeNumber');

            const recurring =
                document.getElementById('is_recurring');

            function formatCurrency(value) {

                const amount = parseFloat(value || 0);

                return 'KES ' + amount.toLocaleString('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function updateEmployee() {

                if (!employeeSelect) {
                    return;
                }

                const option =
                    employeeSelect.options[
                        employeeSelect.selectedIndex
                    ];

                if (!option || !option.value) {

                    employeeName.textContent =
                        'Select Employee';

                    employeeInitials.textContent =
                        'HE';

                    employeeNumber.textContent =
                        'HELB Deduction';

                    return;
                }

                let text = option.text.trim();

                /*
                 * The option is formatted as:
                 *
                 * Employee Name — Employee Number
                 *
                 * Split the employee number from the display
                 * where possible.
                 */
                const parts = text.split('—');

                const name =
                    (parts[0] || '').trim();

                const number =
                    (parts[1] || '').trim();

                employeeName.textContent =
                    name || 'Selected Employee';

                employeeNumber.textContent =
                    number || 'Employee Selected';

                const words =
                    name
                        .split(/\s+/)
                        .filter(Boolean);

                const firstInitial =
                    words[0]?.charAt(0).toUpperCase() || 'H';

                const lastInitial =
                    words.length > 1
                        ? words[words.length - 1]
                            .charAt(0)
                            .toUpperCase()
                        : 'E';

                employeeInitials.textContent =
                    firstInitial + lastInitial;
            }

            function updateFinancialSummary() {

                summaryDeduction.textContent =
                    formatCurrency(
                        deductionAmount?.value
                    );

                summaryOriginal.textContent =
                    formatCurrency(
                        originalLoanAmount?.value
                    );

                summaryOutstanding.textContent =
                    formatCurrency(
                        outstandingBalance?.value
                    );
            }

            function updateStartDate() {

                summaryStartDate.textContent =
                    startDate?.value ||
                    'Not specified';
            }

            function updateStatus() {

                const selected =
                    document.querySelector(
                        'input[name="status"]:checked'
                    );

                if (!selected) {
                    summaryStatus.textContent =
                        'Active';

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

            function updateRecurring() {

                summaryRecurring.textContent =
                    recurring?.checked
                        ? 'Recurring'
                        : 'One-Time';
            }

            employeeSelect?.addEventListener(
                'change',
                updateEmployee
            );

            deductionAmount?.addEventListener(
                'input',
                updateFinancialSummary
            );

            originalLoanAmount?.addEventListener(
                'input',
                updateFinancialSummary
            );

            outstandingBalance?.addEventListener(
                'input',
                updateFinancialSummary
            );

            startDate?.addEventListener(
                'change',
                updateStartDate
            );

            document
                .querySelectorAll('input[name="status"]')
                .forEach(function (radio) {

                    radio.addEventListener(
                        'change',
                        updateStatus
                    );

                });

            recurring?.addEventListener(
                'change',
                updateRecurring
            );

            updateEmployee();
            updateFinancialSummary();
            updateStartDate();
            updateStatus();
            updateRecurring();

        });
    </script>

</x-app-layout>