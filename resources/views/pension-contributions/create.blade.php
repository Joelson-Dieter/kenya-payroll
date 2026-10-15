<x-app-layout title="Record Pension Contribution">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6d8189;
            --kp-success: #16704a;
            --kp-success-soft: #eaf7f1;
            --kp-warning: #a36200;
            --kp-warning-soft: #fff5df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
            --kp-shadow: 0 12px 30px rgba(13, 65, 84, .08);
            --kp-shadow-sm: 0 5px 16px rgba(13, 65, 84, .06);
        }

        .bf-pension-contribution-create-page {
            font-size: 16px;
            color: var(--kp-text);
            padding: 20px 22px 32px;
            max-width: 100%;
        }

        .bf-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .bf-header-left {
            min-width: 0;
        }

        .bf-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 10px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .bf-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .bf-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .bf-breadcrumb-separator {
            color: #9aacb2;
        }

        .bf-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .bf-page-title {
            margin: 0;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
            color: var(--kp-primary-dark);
        }

        .bf-page-description {
            margin: 7px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            max-width: 760px;
            line-height: 1.55;
        }

        .bf-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
            padding-top: 34px;
        }

        .bf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .bf-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, .14);
        }

        .bf-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .bf-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .bf-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd1d8;
        }

        .bf-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 315px;
            gap: 18px;
            align-items: start;
        }

        .bf-main-column {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        .bf-sidebar {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }

        .bf-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            box-shadow: var(--kp-shadow-sm);
            overflow: hidden;
        }

        .bf-card-header {
            position: relative;
            padding: 15px 18px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(to bottom, #fff, #fbfcfc);
        }

        .bf-card-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--kp-primary);
        }

        .bf-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .bf-card-subtitle {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .bf-card-body {
            padding: 18px;
        }

        .bf-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .bf-form-group {
            min-width: 0;
        }

        .bf-form-group.full-width {
            grid-column: 1 / -1;
        }

        .bf-form-label {
            display: block;
            margin-bottom: 6px;
            color: #38535d;
            font-size: 14px;
            font-weight: 700;
        }

        .bf-required {
            color: var(--kp-danger);
        }

        .bf-form-control {
            width: 100%;
            height: 43px;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            padding: 8px 11px;
            font-size: 15px;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        textarea.bf-form-control {
            height: auto;
            min-height: 105px;
            resize: vertical;
            line-height: 1.5;
        }

        .bf-form-control:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .bf-form-control:disabled {
            background: #f2f5f6;
            color: #7b8d94;
            cursor: not-allowed;
        }

        .bf-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .bf-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 13px;
            font-weight: 600;
        }

        .bf-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.5;
        }

        .bf-alert i {
            margin-top: 2px;
        }

        .bf-alert-error {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border: 1px solid #f0c5c0;
        }

        .bf-alert-info {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #c9dce2;
        }

        .bf-section-divider {
            height: 1px;
            background: #edf2f4;
            margin: 18px 0;
        }

        .bf-radio-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 9px;
        }

        .bf-radio-option {
            position: relative;
        }

        .bf-radio-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .bf-radio-label {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 43px;
            padding: 9px 11px;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            color: #38535d;
            transition: .18s ease;
        }

        .bf-radio-label::before {
            content: "";
            width: 16px;
            height: 16px;
            border: 2px solid #a9bbc2;
            border-radius: 50%;
            background: #fff;
            flex: 0 0 auto;
        }

        .bf-radio-option input:checked + .bf-radio-label {
            border-color: var(--kp-primary);
            background: var(--kp-primary-soft);
            color: var(--kp-primary-dark);
        }

        .bf-radio-option input:checked + .bf-radio-label::before {
            border: 5px solid var(--kp-primary);
        }

        .bf-radio-label:hover {
            border-color: #a8c0c8;
            background: #fafcfc;
        }

        .bf-money-wrapper {
            position: relative;
        }

        .bf-money-prefix {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 700;
            pointer-events: none;
        }

        .bf-money-wrapper .bf-form-control {
            padding-left: 48px;
            text-align: right;
        }

        .bf-rate-wrapper {
            position: relative;
        }

        .bf-rate-suffix {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--kp-muted);
            font-weight: 700;
            pointer-events: none;
        }

        .bf-rate-wrapper .bf-form-control {
            padding-right: 35px;
            text-align: right;
        }

        .bf-contribution-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 11px;
            margin-top: 16px;
        }

        .bf-summary-box {
            padding: 13px;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            background: #f8fafb;
        }

        .bf-summary-box.total {
            background: var(--kp-primary-soft);
            border-color: #c5d9df;
        }

        .bf-summary-label {
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .bf-summary-value {
            margin-top: 5px;
            color: var(--kp-primary-dark);
            font-size: 19px;
            font-weight: 900;
        }

        .bf-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            padding: 15px 18px;
            border-top: 1px solid var(--kp-border);
            background: #fbfcfc;
        }

        .bf-sidebar-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            box-shadow: var(--kp-shadow-sm);
            overflow: hidden;
        }

        .bf-sidebar-header {
            padding: 14px 16px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(to bottom, #fff, #fbfcfc);
        }

        .bf-sidebar-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .bf-sidebar-body {
            padding: 15px 16px;
        }

        .bf-workflow {
            display: flex;
            flex-direction: column;
        }

        .bf-workflow-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding-bottom: 17px;
        }

        .bf-workflow-item:last-child {
            padding-bottom: 0;
        }

        .bf-workflow-item:not(:last-child)::after {
            content: "";
            position: absolute;
            left: 14px;
            top: 29px;
            bottom: 0;
            width: 1px;
            background: #d9e5e9;
        }

        .bf-workflow-dot {
            position: relative;
            z-index: 1;
            flex: 0 0 auto;
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #edf2f4;
            color: #71858d;
            font-size: 12px;
            font-weight: 800;
        }

        .bf-workflow-item.active .bf-workflow-dot {
            background: var(--kp-primary);
            color: #fff;
            box-shadow: 0 0 0 4px var(--kp-primary-soft);
        }

        .bf-workflow-name {
            margin-top: 2px;
            color: var(--kp-primary-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .bf-workflow-text {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .bf-info-list {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .bf-info-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #edf2f4;
        }

        .bf-info-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .bf-info-label {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-info-value {
            color: var(--kp-primary-dark);
            font-size: 13px;
            font-weight: 800;
            text-align: right;
        }

        .bf-notice {
            padding: 12px 13px;
            border-radius: 9px;
            background: var(--kp-warning-soft);
            border: 1px solid #f0d8a4;
            color: #75501a;
            font-size: 13px;
            line-height: 1.5;
        }

        .bf-hidden {
            display: none !important;
        }

        @media (max-width: 1100px) {
            .bf-form-layout {
                grid-template-columns: 1fr;
            }

            .bf-sidebar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .bf-pension-contribution-create-page {
                padding: 15px 12px 25px;
            }

            .bf-page-header {
                flex-direction: column;
            }

            .bf-header-actions {
                padding-top: 0;
                justify-content: flex-start;
            }

            .bf-form-grid,
            .bf-radio-grid,
            .bf-contribution-summary,
            .bf-sidebar {
                grid-template-columns: 1fr;
            }

            .bf-page-title {
                font-size: 23px;
            }

            .bf-form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .bf-form-footer .bf-btn {
                width: 100%;
            }
        }
    </style>

    @php
        $selectedEmployeeId = old('employee_id');
        $selectedSchemeId = old('pension_scheme_id');
        $selectedEnrollmentId = old('employee_pension_enrollment_id');

        $selectedEmployee = $selectedEmployeeId && isset($employees)
            ? $employees->firstWhere('id', $selectedEmployeeId)
            : null;

        $selectedScheme = $selectedSchemeId && isset($schemes)
            ? $schemes->firstWhere('id', $selectedSchemeId)
            : null;

        $employeeType = old('employee_contribution_type', 'percentage');
        $employerType = old('employer_contribution_type', 'percentage');

        $employeeRate = old('employee_contribution_rate', 5);
        $employerRate = old('employer_contribution_rate', 5);

        $employeeContribution = old('employee_contribution', 0);
        $employerContribution = old('employer_contribution', 0);
        $pensionableEarnings = old('pensionable_earnings', 0);
    @endphp

    <div class="bf-pension-contribution-create-page">

        {{-- Page Header --}}
        <div class="bf-page-header">

            <div class="bf-header-left">

                <div class="bf-breadcrumbs">

                    <a href="{{ route('employee-pension-enrollments.index') }}">
                        Pension Enrollments
                    </a>

                    <span class="bf-breadcrumb-separator">/</span>

                    <a href="{{ route('pension-contributions.index') }}">
                        Pension Contributions
                    </a>

                    <span class="bf-breadcrumb-separator">/</span>

                    <span>Record Contribution</span>

                </div>

                <div class="bf-eyebrow">
                    <i class="fa-solid fa-piggy-bank"></i>
                    PENSION
                </div>

                <h1 class="bf-page-title">
                    Record Pension Contribution
                </h1>

                <p class="bf-page-description">
                    Record a pension contribution against an employee, pension scheme and
                    payroll period. Contributions normally originate from payroll processing.
                </p>

            </div>

            <div class="bf-header-actions">

                <a href="{{ route('pension-contributions.index') }}"
                   class="bf-btn bf-btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Contributions
                </a>

            </div>

        </div>

        {{-- Validation Errors --}}
        @if($errors->any())

            <div class="bf-alert bf-alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <div>
                    <strong>Please correct the following errors:</strong>

                    <ul style="margin:5px 0 0 18px;padding:0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            </div>

        @endif

        <form
            method="POST"
            action="{{ route('pension-contributions.store') }}"
            id="pensionContributionForm"
        >
            @csrf

            <div class="bf-form-layout">

                {{-- =========================================================
                     MAIN COLUMN
                ========================================================== --}}
                <div class="bf-main-column">

                    {{-- Contribution Details --}}
                    <div class="bf-card">

                        <div class="bf-card-header">

                            <h2 class="bf-card-title">
                                Contribution Details
                            </h2>

                            <p class="bf-card-subtitle">
                                Select the employee, pension scheme and payroll period for this contribution.
                            </p>

                        </div>

                        <div class="bf-card-body">

                            <div class="bf-form-grid">

                                {{-- Employee --}}
                                <div class="bf-form-group">

                                    <label for="employee_id" class="bf-form-label">
                                        Employee <span class="bf-required">*</span>
                                    </label>

                                    <select
                                        name="employee_id"
                                        id="employee_id"
                                        class="bf-form-control @error('employee_id') border-danger @enderror"
                                        required
                                    >
                                        <option value="">Select employee</option>

                                        @foreach($employees ?? [] as $employee)

                                            @php
                                                $employeeName = trim(
                                                    ($employee->first_name ?? '') . ' ' .
                                                    ($employee->last_name ?? '')
                                                );
                                            @endphp

                                            <option
                                                value="{{ $employee->id }}"
                                                @selected((string) old('employee_id') === (string) $employee->id)
                                            >
                                                {{ $employeeName ?: 'Unnamed Employee' }}
                                                @if($employee->employee_number)
                                                    — {{ $employee->employee_number }}
                                                @endif
                                            </option>

                                        @endforeach

                                    </select>

                                    @error('employee_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Pension Scheme --}}
                                <div class="bf-form-group">

                                    <label for="pension_scheme_id" class="bf-form-label">
                                        Pension Scheme <span class="bf-required">*</span>
                                    </label>

                                    <select
                                        name="pension_scheme_id"
                                        id="pension_scheme_id"
                                        class="bf-form-control"
                                        required
                                    >
                                        <option value="">Select pension scheme</option>

                                        @foreach($schemes ?? [] as $scheme)

                                            <option
                                                value="{{ $scheme->id }}"
                                                @selected((string) old('pension_scheme_id') === (string) $scheme->id)
                                                data-employee-type="{{ $scheme->employee_contribution_type }}"
                                                data-employee-rate="{{ $scheme->employee_contribution_rate }}"
                                                data-employee-fixed="{{ $scheme->employee_fixed_amount }}"
                                                data-employer-type="{{ $scheme->employer_contribution_type }}"
                                                data-employer-rate="{{ $scheme->employer_contribution_rate }}"
                                                data-employer-fixed="{{ $scheme->employer_fixed_amount }}"
                                                data-tax-limit="{{ $scheme->tax_deductible_monthly_limit }}"
                                            >
                                                {{ $scheme->name }}
                                                @if($scheme->provider_name)
                                                    — {{ $scheme->provider_name }}
                                                @endif
                                            </option>

                                        @endforeach

                                    </select>

                                    <div class="bf-help">
                                        Selecting a scheme can populate its configured contribution structure.
                                    </div>

                                    @error('pension_scheme_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Enrollment --}}
                                <div class="bf-form-group">

                                    <label for="employee_pension_enrollment_id" class="bf-form-label">
                                        Pension Enrollment
                                    </label>

                                    <select
                                        name="employee_pension_enrollment_id"
                                        id="employee_pension_enrollment_id"
                                        class="bf-form-control"
                                    >
                                        <option value="">Select enrollment</option>

                                        @foreach($enrollments ?? [] as $enrollment)

                                            @php
                                                $enrollmentEmployee = $enrollment->employee;

                                                $enrollmentEmployeeName = $enrollmentEmployee
                                                    ? trim(
                                                        ($enrollmentEmployee->first_name ?? '') . ' ' .
                                                        ($enrollmentEmployee->last_name ?? '')
                                                    )
                                                    : 'Unknown Employee';

                                                $enrollmentSchemeName = $enrollment->pensionScheme->name ?? 'Pension Scheme';
                                            @endphp

                                            <option
                                                value="{{ $enrollment->id }}"
                                                @selected((string) old('employee_pension_enrollment_id') === (string) $enrollment->id)
                                                data-employee-id="{{ $enrollment->employee_id }}"
                                                data-scheme-id="{{ $enrollment->pension_scheme_id }}"
                                            >
                                                {{ $enrollmentEmployeeName }}
                                                — {{ $enrollmentSchemeName }}
                                                @if($enrollment->membership_number)
                                                    — {{ $enrollment->membership_number }}
                                                @endif
                                            </option>

                                        @endforeach

                                    </select>

                                    <div class="bf-help">
                                        Link the contribution to the employee's pension enrollment where available.
                                    </div>

                                    @error('employee_pension_enrollment_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Contribution Date --}}
                                <div class="bf-form-group">

                                    <label for="contribution_date" class="bf-form-label">
                                        Contribution Date <span class="bf-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        name="contribution_date"
                                        id="contribution_date"
                                        class="bf-form-control"
                                        value="{{ old('contribution_date', now()->toDateString()) }}"
                                        required
                                    >

                                    @error('contribution_date')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Payroll Period --}}
                                <div class="bf-form-group">

                                    <label for="payroll_period_id" class="bf-form-label">
                                        Payroll Period <span class="bf-required">*</span>
                                    </label>

                                    <select
                                        name="payroll_period_id"
                                        id="payroll_period_id"
                                        class="bf-form-control"
                                        required
                                    >
                                        <option value="">Select payroll period</option>

                                        @foreach($payrollPeriods ?? [] as $period)

                                            @php
                                                $periodLabel = $period->name
                                                    ?? $period->period_name
                                                    ?? (
                                                        isset($period->year, $period->month)
                                                            ? $period->year . '-' . str_pad($period->month, 2, '0', STR_PAD_LEFT)
                                                            : 'Payroll Period #' . $period->id
                                                    );
                                            @endphp

                                            <option
                                                value="{{ $period->id }}"
                                                @selected((string) old('payroll_period_id') === (string) $period->id)
                                            >
                                                {{ $periodLabel }}
                                            </option>

                                        @endforeach

                                    </select>

                                    @error('payroll_period_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Payroll Run --}}
                                <div class="bf-form-group">

                                    <label for="payroll_run_id" class="bf-form-label">
                                        Payroll Run
                                    </label>

                                    <select
                                        name="payroll_run_id"
                                        id="payroll_run_id"
                                        class="bf-form-control"
                                    >
                                        <option value="">Select payroll run</option>

                                        @foreach($payrollRuns ?? [] as $run)

                                            @php
                                                $runLabel = $run->name
                                                    ?? $run->reference
                                                    ?? ('Payroll Run #' . $run->id);
                                            @endphp

                                            <option
                                                value="{{ $run->id }}"
                                                @selected((string) old('payroll_run_id') === (string) $run->id)
                                            >
                                                {{ $runLabel }}
                                            </option>

                                        @endforeach

                                    </select>

                                    <div class="bf-help">
                                        Link the contribution to the payroll run that generated it.
                                    </div>

                                    @error('payroll_run_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Earnings & Contribution Structure --}}
                    <div class="bf-card">

                        <div class="bf-card-header">

                            <h2 class="bf-card-title">
                                Earnings & Contribution Structure
                            </h2>

                            <p class="bf-card-subtitle">
                                Enter the pensionable earnings and the employee and employer contribution rules.
                            </p>

                        </div>

                        <div class="bf-card-body">

                            <div class="bf-form-grid">

                                {{-- Pensionable Earnings --}}
                                <div class="bf-form-group full-width">

                                    <label for="pensionable_earnings" class="bf-form-label">
                                        Pensionable Earnings <span class="bf-required">*</span>
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="pensionable_earnings"
                                            id="pensionable_earnings"
                                            class="bf-form-control"
                                            value="{{ $pensionableEarnings }}"
                                            required
                                        >

                                    </div>

                                    <div class="bf-help">
                                        Earnings on which pension contributions are calculated.
                                    </div>

                                    @error('pensionable_earnings')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Employee Contribution --}}
                                <div class="bf-form-group">

                                    <label class="bf-form-label">
                                        Employee Contribution Type
                                    </label>

                                    <div class="bf-radio-grid">

                                        <div class="bf-radio-option">

                                            <input
                                                type="radio"
                                                name="employee_contribution_type"
                                                id="employee_percentage"
                                                value="percentage"
                                                @checked($employeeType === 'percentage')
                                            >

                                            <label
                                                for="employee_percentage"
                                                class="bf-radio-label"
                                            >
                                                Percentage
                                            </label>

                                        </div>

                                        <div class="bf-radio-option">

                                            <input
                                                type="radio"
                                                name="employee_contribution_type"
                                                id="employee_fixed"
                                                value="fixed"
                                                @checked($employeeType === 'fixed')
                                            >

                                            <label
                                                for="employee_fixed"
                                                class="bf-radio-label"
                                            >
                                                Fixed Amount
                                            </label>

                                        </div>

                                        <div class="bf-radio-option">

                                            <input
                                                type="radio"
                                                name="employee_contribution_type"
                                                id="employee_none"
                                                value="none"
                                                @checked($employeeType === 'none')
                                            >

                                            <label
                                                for="employee_none"
                                                class="bf-radio-label"
                                            >
                                                None
                                            </label>

                                        </div>

                                    </div>

                                    @error('employee_contribution_type')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Employer Contribution --}}
                                <div class="bf-form-group">

                                    <label class="bf-form-label">
                                        Employer Contribution Type
                                    </label>

                                    <div class="bf-radio-grid">

                                        <div class="bf-radio-option">

                                            <input
                                                type="radio"
                                                name="employer_contribution_type"
                                                id="employer_percentage"
                                                value="percentage"
                                                @checked($employerType === 'percentage')
                                            >

                                            <label
                                                for="employer_percentage"
                                                class="bf-radio-label"
                                            >
                                                Percentage
                                            </label>

                                        </div>

                                        <div class="bf-radio-option">

                                            <input
                                                type="radio"
                                                name="employer_contribution_type"
                                                id="employer_fixed"
                                                value="fixed"
                                                @checked($employerType === 'fixed')
                                            >

                                            <label
                                                for="employer_fixed"
                                                class="bf-radio-label"
                                            >
                                                Fixed Amount
                                            </label>

                                        </div>

                                        <div class="bf-radio-option">

                                            <input
                                                type="radio"
                                                name="employer_contribution_type"
                                                id="employer_none"
                                                value="none"
                                                @checked($employerType === 'none')
                                            >

                                            <label
                                                for="employer_none"
                                                class="bf-radio-label"
                                            >
                                                None
                                            </label>

                                        </div>

                                    </div>

                                    @error('employer_contribution_type')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Employee Rate --}}
                                <div
                                    class="bf-form-group"
                                    id="employeeRateGroup"
                                >

                                    <label for="employee_contribution_rate" class="bf-form-label">
                                        Employee Contribution Rate
                                    </label>

                                    <div class="bf-rate-wrapper">

                                        <input
                                            type="number"
                                            step="0.0001"
                                            min="0"
                                            name="employee_contribution_rate"
                                            id="employee_contribution_rate"
                                            class="bf-form-control"
                                            value="{{ $employeeRate }}"
                                        >

                                        <span class="bf-rate-suffix">
                                            %
                                        </span>

                                    </div>

                                    @error('employee_contribution_rate')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Employer Rate --}}
                                <div
                                    class="bf-form-group"
                                    id="employerRateGroup"
                                >

                                    <label for="employer_contribution_rate" class="bf-form-label">
                                        Employer Contribution Rate
                                    </label>

                                    <div class="bf-rate-wrapper">

                                        <input
                                            type="number"
                                            step="0.0001"
                                            min="0"
                                            name="employer_contribution_rate"
                                            id="employer_contribution_rate"
                                            class="bf-form-control"
                                            value="{{ $employerRate }}"
                                        >

                                    </div>

                                    <div class="bf-rate-wrapper">
                                        <span class="bf-rate-suffix">%</span>
                                    </div>

                                    @error('employer_contribution_rate')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Employee Fixed Amount --}}
                                <div
                                    class="bf-form-group bf-hidden"
                                    id="employeeFixedGroup"
                                >

                                    <label for="employee_fixed_amount" class="bf-form-label">
                                        Employee Fixed Amount
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="employee_fixed_amount"
                                            id="employee_fixed_amount"
                                            class="bf-form-control"
                                            value="{{ old('employee_fixed_amount', 0) }}"
                                        >

                                    </div>

                                </div>

                                {{-- Employer Fixed Amount --}}
                                <div
                                    class="bf-form-group bf-hidden"
                                    id="employerFixedGroup"
                                >

                                    <label for="employer_fixed_amount" class="bf-form-label">
                                        Employer Fixed Amount
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="employer_fixed_amount"
                                            id="employer_fixed_amount"
                                            class="bf-form-control"
                                            value="{{ old('employer_fixed_amount', 0) }}"
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Contribution Amounts --}}
                    <div class="bf-card">

                        <div class="bf-card-header">

                            <h2 class="bf-card-title">
                                Contribution Amounts
                            </h2>

                            <p class="bf-card-subtitle">
                                Record the calculated employee and employer contribution amounts.
                            </p>

                        </div>

                        <div class="bf-card-body">

                            <div class="bf-form-grid">

                                {{-- Employee Contribution --}}
                                <div class="bf-form-group">

                                    <label for="employee_contribution" class="bf-form-label">
                                        Employee Contribution <span class="bf-required">*</span>
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="employee_contribution"
                                            id="employee_contribution"
                                            class="bf-form-control"
                                            value="{{ $employeeContribution }}"
                                            required
                                        >

                                    </div>

                                    @error('employee_contribution')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Employer Contribution --}}
                                <div class="bf-form-group">

                                    <label for="employer_contribution" class="bf-form-label">
                                        Employer Contribution <span class="bf-required">*</span>
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="employer_contribution"
                                            id="employer_contribution"
                                            class="bf-form-control"
                                            value="{{ $employerContribution }}"
                                            required
                                        >

                                    </div>

                                    @error('employer_contribution')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Total --}}
                                <div class="bf-form-group">

                                    <label for="total_contribution" class="bf-form-label">
                                        Total Contribution <span class="bf-required">*</span>
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="total_contribution"
                                            id="total_contribution"
                                            class="bf-form-control"
                                            value="{{ old('total_contribution', (float)$employeeContribution + (float)$employerContribution) }}"
                                            required
                                        >

                                    </div>

                                    <div class="bf-help">
                                        Employee contribution plus employer contribution.
                                    </div>

                                    @error('total_contribution')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                            <div class="bf-contribution-summary">

                                <div class="bf-summary-box">

                                    <div class="bf-summary-label">
                                        Employee
                                    </div>

                                    <div class="bf-summary-value" id="summaryEmployee">
                                        KSh {{ number_format((float)$employeeContribution, 2) }}
                                    </div>

                                </div>

                                <div class="bf-summary-box">

                                    <div class="bf-summary-label">
                                        Employer
                                    </div>

                                    <div class="bf-summary-value" id="summaryEmployer">
                                        KSh {{ number_format((float)$employerContribution, 2) }}
                                    </div>

                                </div>

                                <div class="bf-summary-box total">

                                    <div class="bf-summary-label">
                                        Total
                                    </div>

                                    <div class="bf-summary-value" id="summaryTotal">
                                        KSh {{ number_format((float)$employeeContribution + (float)$employerContribution, 2) }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Tax Treatment --}}
                    <div class="bf-card">

                        <div class="bf-card-header">

                            <h2 class="bf-card-title">
                                Tax Treatment
                            </h2>

                            <p class="bf-card-subtitle">
                                Capture the portion of the employee contribution treated as tax deductible.
                            </p>

                        </div>

                        <div class="bf-card-body">

                            <div class="bf-form-grid">

                                <div class="bf-form-group">

                                    <label for="tax_deductible_amount" class="bf-form-label">
                                        Tax Deductible Amount
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="tax_deductible_amount"
                                            id="tax_deductible_amount"
                                            class="bf-form-control"
                                            value="{{ old('tax_deductible_amount', 0) }}"
                                        >

                                    </div>

                                    <div class="bf-help">
                                        Amount of the employee contribution eligible for tax deduction.
                                    </div>

                                    @error('tax_deductible_amount')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="bf-form-group">

                                    <label for="non_deductible_amount" class="bf-form-label">
                                        Non-Deductible Amount
                                    </label>

                                    <div class="bf-money-wrapper">

                                        <span class="bf-money-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="non_deductible_amount"
                                            id="non_deductible_amount"
                                            class="bf-form-control"
                                            value="{{ old('non_deductible_amount', 0) }}"
                                        >

                                    </div>

                                    <div class="bf-help">
                                        Portion of the employee contribution that is not tax deductible.
                                    </div>

                                    @error('non_deductible_amount')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Status & Notes --}}
                    <div class="bf-card">

                        <div class="bf-card-header">

                            <h2 class="bf-card-title">
                                Status & Notes
                            </h2>

                            <p class="bf-card-subtitle">
                                Set the current contribution status and add supporting information.
                            </p>

                        </div>

                        <div class="bf-card-body">

                            <div class="bf-form-grid">

                                {{-- Status --}}
                                <div class="bf-form-group">

                                    <label for="status" class="bf-form-label">
                                        Contribution Status <span class="bf-required">*</span>
                                    </label>

                                    <select
                                        name="status"
                                        id="status"
                                        class="bf-form-control"
                                        required
                                    >
                                        <option
                                            value="calculated"
                                            @selected(old('status', 'calculated') === 'calculated')
                                        >
                                            Calculated
                                        </option>

                                        <option
                                            value="posted"
                                            @selected(old('status') === 'posted')
                                        >
                                            Posted
                                        </option>

                                        <option
                                            value="remitted"
                                            @selected(old('status') === 'remitted')
                                        >
                                            Remitted
                                        </option>

                                        <option
                                            value="reversed"
                                            @selected(old('status') === 'reversed')
                                        >
                                            Reversed
                                        </option>
                                    </select>

                                    <div class="bf-help">
                                        New manually recorded contributions normally begin as Calculated.
                                    </div>

                                    @error('status')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Notes --}}
                                <div class="bf-form-group full-width">

                                    <label for="notes" class="bf-form-label">
                                        Notes
                                    </label>

                                    <textarea
                                        name="notes"
                                        id="notes"
                                        class="bf-form-control"
                                        placeholder="Add any relevant contribution notes..."
                                    >{{ old('notes') }}</textarea>

                                    @error('notes')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        <div class="bf-form-footer">

                            <a
                                href="{{ route('pension-contributions.index') }}"
                                class="bf-btn bf-btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="bf-btn bf-btn-primary"
                            >
                                <i class="fa-solid fa-floppy-disk"></i>
                                Save Contribution
                            </button>

                        </div>

                    </div>

                </div>

                {{-- =========================================================
                     SIDEBAR
                ========================================================== --}}
                <aside class="bf-sidebar">

                    {{-- Workflow --}}
                    <div class="bf-sidebar-card">

                        <div class="bf-sidebar-header">

                            <h2 class="bf-sidebar-title">
                                Contribution Workflow
                            </h2>

                        </div>

                        <div class="bf-sidebar-body">

                            <div class="bf-workflow">

                                <div class="bf-workflow-item active">

                                    <div class="bf-workflow-dot">
                                        1
                                    </div>

                                    <div>
                                        <div class="bf-workflow-name">
                                            Calculated
                                        </div>

                                        <div class="bf-workflow-text">
                                            Contribution amounts are calculated or recorded.
                                        </div>
                                    </div>

                                </div>

                                <div class="bf-workflow-item">

                                    <div class="bf-workflow-dot">
                                        2
                                    </div>

                                    <div>
                                        <div class="bf-workflow-name">
                                            Posted
                                        </div>

                                        <div class="bf-workflow-text">
                                            Contribution becomes part of the posted payroll records.
                                        </div>
                                    </div>

                                </div>

                                <div class="bf-workflow-item">

                                    <div class="bf-workflow-dot">
                                        3
                                    </div>

                                    <div>
                                        <div class="bf-workflow-name">
                                            Remitted
                                        </div>

                                        <div class="bf-workflow-text">
                                            Contribution has been submitted to the pension scheme.
                                        </div>
                                    </div>

                                </div>

                                <div class="bf-workflow-item">

                                    <div class="bf-workflow-dot">
                                        4
                                    </div>

                                    <div>
                                        <div class="bf-workflow-name">
                                            Reversed
                                        </div>

                                        <div class="bf-workflow-text">
                                            Contribution has been reversed and should no longer be treated as active.
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Contribution Information --}}
                    <div class="bf-sidebar-card">

                        <div class="bf-sidebar-header">

                            <h2 class="bf-sidebar-title">
                                Contribution Information
                            </h2>

                        </div>

                        <div class="bf-sidebar-body">

                            <div class="bf-info-list">

                                <div class="bf-info-row">

                                    <span class="bf-info-label">
                                        Currency
                                    </span>

                                    <span class="bf-info-value">
                                        KES
                                    </span>

                                </div>

                                <div class="bf-info-row">

                                    <span class="bf-info-label">
                                        Employee Share
                                    </span>

                                    <span class="bf-info-value">
                                        Employee deduction
                                    </span>

                                </div>

                                <div class="bf-info-row">

                                    <span class="bf-info-label">
                                        Employer Share
                                    </span>

                                    <span class="bf-info-value">
                                        Employer cost
                                    </span>

                                </div>

                                <div class="bf-info-row">

                                    <span class="bf-info-label">
                                        Tax Treatment
                                    </span>

                                    <span class="bf-info-value">
                                        Configurable
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Important Notice --}}
                    <div class="bf-sidebar-card">

                        <div class="bf-sidebar-header">

                            <h2 class="bf-sidebar-title">
                                Important
                            </h2>

                        </div>

                        <div class="bf-sidebar-body">

                            <div class="bf-notice">

                                <strong>
                                    Payroll integration
                                </strong>

                                <div style="margin-top:5px;">
                                    Pension contributions generated by payroll should normally
                                    carry the relevant payroll period and payroll run.
                                    Manual records should only be used where appropriate.
                                </div>

                            </div>

                        </div>

                    </div>

                </aside>

            </div>

        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const schemeSelect = document.getElementById('pension_scheme_id');

            const employeeRateGroup = document.getElementById('employeeRateGroup');
            const employeeFixedGroup = document.getElementById('employeeFixedGroup');

            const employerRateGroup = document.getElementById('employerRateGroup');
            const employerFixedGroup = document.getElementById('employerFixedGroup');

            const employeeRate = document.getElementById('employee_contribution_rate');
            const employeeFixed = document.getElementById('employee_fixed_amount');

            const employerRate = document.getElementById('employer_contribution_rate');
            const employerFixed = document.getElementById('employer_fixed_amount');

            const employeeContribution = document.getElementById('employee_contribution');
            const employerContribution = document.getElementById('employer_contribution');
            const totalContribution = document.getElementById('total_contribution');

            const pensionableEarnings = document.getElementById('pensionable_earnings');

            const summaryEmployee = document.getElementById('summaryEmployee');
            const summaryEmployer = document.getElementById('summaryEmployer');
            const summaryTotal = document.getElementById('summaryTotal');

            const employeeRadios = document.querySelectorAll(
                'input[name="employee_contribution_type"]'
            );

            const employerRadios = document.querySelectorAll(
                'input[name="employer_contribution_type"]'
            );

            const enrollmentSelect = document.getElementById(
                'employee_pension_enrollment_id'
            );

            function selectedValue(name) {
                const selected = document.querySelector(
                    'input[name="' + name + '"]:checked'
                );

                return selected ? selected.value : '';
            }

            function formatMoney(value) {
                const number = Number(value || 0);

                return new Intl.NumberFormat('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(number);
            }

            function updateEmployeeFields() {

                const type = selectedValue('employee_contribution_type');

                employeeRateGroup.classList.toggle(
                    'bf-hidden',
                    type !== 'percentage'
                );

                employeeFixedGroup.classList.toggle(
                    'bf-hidden',
                    type !== 'fixed'
                );

                employeeRate.disabled = type !== 'percentage';
                employeeFixed.disabled = type !== 'fixed';

                if (type === 'none') {
                    employeeRate.value = 0;
                    employeeFixed.value = 0;
                }
            }

            function updateEmployerFields() {

                const type = selectedValue('employer_contribution_type');

                employerRateGroup.classList.toggle(
                    'bf-hidden',
                    type !== 'percentage'
                );

                employerFixedGroup.classList.toggle(
                    'bf-hidden',
                    type !== 'fixed'
                );

                employerRate.disabled = type !== 'percentage';
                employerFixed.disabled = type !== 'fixed';

                if (type === 'none') {
                    employerRate.value = 0;
                    employerFixed.value = 0;
                }
            }

            function calculateContribution(type, rate, fixed, earnings) {

                if (type === 'percentage') {
                    return earnings * (Number(rate || 0) / 100);
                }

                if (type === 'fixed') {
                    return Number(fixed || 0);
                }

                return 0;
            }

            function updateAmounts() {

                const earnings = Number(pensionableEarnings.value || 0);

                const employeeType = selectedValue(
                    'employee_contribution_type'
                );

                const employerType = selectedValue(
                    'employer_contribution_type'
                );

                const calculatedEmployee = calculateContribution(
                    employeeType,
                    employeeRate.value,
                    employeeFixed.value,
                    earnings
                );

                const calculatedEmployer = calculateContribution(
                    employerType,
                    employerRate.value,
                    employerFixed.value,
                    earnings
                );

                const employeeManuallyChanged =
                    employeeContribution.dataset.manual === 'true';

                const employerManuallyChanged =
                    employerContribution.dataset.manual === 'true';

                if (!employeeManuallyChanged) {
                    employeeContribution.value =
                        calculatedEmployee.toFixed(2);
                }

                if (!employerManuallyChanged) {
                    employerContribution.value =
                        calculatedEmployer.toFixed(2);
                }

                const employeeAmount =
                    Number(employeeContribution.value || 0);

                const employerAmount =
                    Number(employerContribution.value || 0);

                const total =
                    employeeAmount + employerAmount;

                if (totalContribution.dataset.manual !== 'true') {
                    totalContribution.value = total.toFixed(2);
                }

                summaryEmployee.textContent =
                    'KSh ' + formatMoney(employeeAmount);

                summaryEmployer.textContent =
                    'KSh ' + formatMoney(employerAmount);

                summaryTotal.textContent =
                    'KSh ' + formatMoney(
                        Number(totalContribution.value || total)
                    );
            }

            function applySchemeDefaults() {

                if (!schemeSelect) {
                    return;
                }

                const option =
                    schemeSelect.options[schemeSelect.selectedIndex];

                if (!option || !option.value) {
                    return;
                }

                const employeeType =
                    option.dataset.employeeType || '';

                const employeeRateValue =
                    option.dataset.employeeRate || '';

                const employeeFixedValue =
                    option.dataset.employeeFixed || '';

                const employerType =
                    option.dataset.employerType || '';

                const employerRateValue =
                    option.dataset.employerRate || '';

                const employerFixedValue =
                    option.dataset.employerFixed || '';

                if (employeeType) {

                    const radio = document.querySelector(
                        'input[name="employee_contribution_type"][value="' +
                        employeeType +
                        '"]'
                    );

                    if (radio) {
                        radio.checked = true;
                    }

                }

                if (employeeRateValue !== '') {
                    employeeRate.value = employeeRateValue;
                }

                if (employeeFixedValue !== '') {
                    employeeFixed.value = employeeFixedValue;
                }

                if (employerType) {

                    const radio = document.querySelector(
                        'input[name="employer_contribution_type"][value="' +
                        employerType +
                        '"]'
                    );

                    if (radio) {
                        radio.checked = true;
                    }

                }

                if (employerRateValue !== '') {
                    employerRate.value = employerRateValue;
                }

                if (employerFixedValue !== '') {
                    employerFixed.value = employerFixedValue;
                }

                updateEmployeeFields();
                updateEmployerFields();

                employeeContribution.dataset.manual = 'false';
                employerContribution.dataset.manual = 'false';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            }

            employeeRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    employeeContribution.dataset.manual = 'false';
                    totalContribution.dataset.manual = 'false';

                    updateEmployeeFields();
                    updateAmounts();
                });
            });

            employerRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    employerContribution.dataset.manual = 'false';
                    totalContribution.dataset.manual = 'false';

                    updateEmployerFields();
                    updateAmounts();
                });
            });

            schemeSelect.addEventListener('change', function () {
                applySchemeDefaults();
            });

            pensionableEarnings.addEventListener('input', function () {
                employeeContribution.dataset.manual = 'false';
                employerContribution.dataset.manual = 'false';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            });

            employeeRate.addEventListener('input', function () {
                employeeContribution.dataset.manual = 'false';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            });

            employeeFixed.addEventListener('input', function () {
                employeeContribution.dataset.manual = 'false';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            });

            employerRate.addEventListener('input', function () {
                employerContribution.dataset.manual = 'false';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            });

            employerFixed.addEventListener('input', function () {
                employerContribution.dataset.manual = 'false';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            });

            employeeContribution.addEventListener('input', function () {
                this.dataset.manual = 'true';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            });

            employerContribution.addEventListener('input', function () {
                this.dataset.manual = 'true';
                totalContribution.dataset.manual = 'false';

                updateAmounts();
            });

            totalContribution.addEventListener('input', function () {
                this.dataset.manual = 'true';

                summaryTotal.textContent =
                    'KSh ' + formatMoney(this.value);
            });

            if (enrollmentSelect) {

                enrollmentSelect.addEventListener('change', function () {

                    const option =
                        this.options[this.selectedIndex];

                    if (!option || !option.value) {
                        return;
                    }

                    const employeeId =
                        option.dataset.employeeId;

                    const schemeId =
                        option.dataset.schemeId;

                    if (employeeId) {

                        const employeeOption =
                            document.querySelector(
                                '#employee_id option[value="' +
                                employeeId +
                                '"]'
                            );

                        if (employeeOption) {
                            document.getElementById(
                                'employee_id'
                            ).value = employeeId;
                        }
                    }

                    if (schemeId) {

                        const schemeOption =
                            document.querySelector(
                                '#pension_scheme_id option[value="' +
                                schemeId +
                                '"]'
                            );

                        if (schemeOption) {

                            schemeSelect.value = schemeId;

                            applySchemeDefaults();
                        }
                    }

                });

            }

            updateEmployeeFields();
            updateEmployerFields();

            updateAmounts();

        });
    </script>

</x-app-layout>