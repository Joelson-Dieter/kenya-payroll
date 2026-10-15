<x-app-layout title="Edit Pension Contribution">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-success: #198754;
            --kp-warning: #b7791f;
            --kp-danger: #c0392b;
            --kp-shadow: 0 10px 28px rgba(13, 65, 84, .08);
            --kp-radius: 14px;
        }

    .bf-pension-edit-page {
        font-size: 16px;
        color: var(--kp-text);
        background: var(--kp-bg);
        min-height: calc(100vh - 80px);
        padding: 18px 20px 32px;
    }

    .bf-container {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
    }

    .bf-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: var(--kp-muted);
        font-size: 14px;
        margin-bottom: 14px;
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
        color: #a9b8bd;
    }

    .bf-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: var(--kp-radius);
        padding: 18px 20px;
        margin-bottom: 18px;
        box-shadow: var(--kp-shadow);
        position: relative;
        overflow: hidden;
    }

    .bf-page-header::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 5px;
        background: var(--kp-primary);
    }

    .bf-header-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .bf-header-icon {
        width: 50px;
        height: 50px;
        flex: 0 0 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 21px;
    }

    .bf-eyebrow {
        color: var(--kp-primary);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .bf-page-title {
        margin: 0;
        font-size: 24px;
        line-height: 1.25;
        font-weight: 800;
        color: var(--kp-primary-dark);
    }

    .bf-page-description {
        margin: 4px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-header-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .bf-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 15px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
    }

    .bf-btn-primary {
        background: var(--kp-primary);
        color: #fff;
        box-shadow: 0 5px 14px rgba(13, 65, 84, .18);
    }

    .bf-btn-primary:hover {
        background: var(--kp-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .bf-btn-secondary {
        background: #fff;
        color: var(--kp-primary);
        border-color: var(--kp-border);
    }

    .bf-btn-secondary:hover {
        background: var(--kp-primary-soft);
        color: var(--kp-primary-dark);
    }

    .bf-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 18px;
        align-items: start;
    }

    .bf-form-main {
        min-width: 0;
    }

    .bf-form-sidebar {
        min-width: 0;
    }

    .bf-card {
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: var(--kp-radius);
        box-shadow: var(--kp-shadow);
        overflow: hidden;
        margin-bottom: 18px;
    }

    .bf-card:last-child {
        margin-bottom: 0;
    }

    .bf-card-header {
        padding: 15px 18px;
        border-bottom: 1px solid var(--kp-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: linear-gradient(to right, #fff, #fbfdfe);
    }

    .bf-card-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bf-card-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 15px;
    }

    .bf-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: var(--kp-primary-dark);
    }

    .bf-card-subtitle {
        margin: 2px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .bf-card-body {
        padding: 18px;
    }

    .bf-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .bf-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .bf-field {
        min-width: 0;
    }

    .bf-field-full {
        grid-column: 1 / -1;
    }

    .bf-label {
        display: block;
        margin-bottom: 7px;
        color: #29434c;
        font-size: 14px;
        font-weight: 750;
    }

    .bf-required {
        color: var(--kp-danger);
    }

    .bf-input,
    .bf-select,
    .bf-textarea {
        width: 100%;
        border: 1px solid #cbd9de;
        border-radius: 9px;
        background: #fff;
        color: var(--kp-text);
        font-size: 16px;
        padding: 10px 12px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
        box-sizing: border-box;
    }

    .bf-input,
    .bf-select {
        min-height: 44px;
    }

    .bf-textarea {
        min-height: 105px;
        resize: vertical;
    }

    .bf-input:focus,
    .bf-select:focus,
    .bf-textarea:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
    }

    .bf-input[readonly] {
        background: #f6f9fa;
    }

    .bf-help {
        color: var(--kp-muted);
        font-size: 13px;
        margin-top: 5px;
        line-height: 1.45;
    }

    .bf-error {
        color: var(--kp-danger);
        font-size: 13px;
        margin-top: 5px;
    }

    .bf-alert {
        border-radius: 10px;
        padding: 11px 13px;
        margin-bottom: 16px;
        font-size: 14px;
    }

    .bf-alert-danger {
        background: #fdf0ef;
        border: 1px solid #f2c9c5;
        color: #8d2c23;
    }

    .bf-section-divider {
        border: 0;
        border-top: 1px solid var(--kp-border);
        margin: 18px 0;
    }

    .bf-input-group {
        display: flex;
        align-items: stretch;
    }

    .bf-input-group .bf-input {
        border-radius: 9px 0 0 9px;
    }

    .bf-input-prefix,
    .bf-input-suffix {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 12px;
        min-width: 44px;
        background: #f1f6f8;
        border: 1px solid #cbd9de;
        color: var(--kp-primary);
        font-weight: 750;
        font-size: 14px;
    }

    .bf-input-prefix {
        border-right: 0;
        border-radius: 9px 0 0 9px;
    }

    .bf-input-suffix {
        border-left: 0;
        border-radius: 0 9px 9px 0;
    }

    .bf-input-group .bf-input.with-prefix {
        border-radius: 0 9px 9px 0;
    }

    .bf-input-group .bf-input.with-suffix {
        border-radius: 9px 0 0 9px;
    }

    .bf-rate-wrapper {
        position: relative;
    }

    .bf-rate-wrapper .bf-input {
        padding-right: 42px;
    }

    .bf-rate-suffix {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--kp-muted);
        font-weight: 700;
        pointer-events: none;
    }

    .bf-radio-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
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
        min-height: 44px;
        padding: 9px 11px;
        border: 1px solid #cbd9de;
        border-radius: 9px;
        background: #fff;
        cursor: pointer;
        font-size: 14px;
        font-weight: 650;
        transition: .18s ease;
    }

    .bf-radio-label::before {
        content: "";
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid #aebfc5;
        box-sizing: border-box;
        flex: 0 0 16px;
    }

    .bf-radio-option input:checked + .bf-radio-label {
        border-color: var(--kp-primary);
        background: var(--kp-primary-soft);
        color: var(--kp-primary-dark);
    }

    .bf-radio-option input:checked + .bf-radio-label::before {
        border: 5px solid var(--kp-primary);
    }

    .bf-contribution-preview {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .bf-preview-card {
        border: 1px solid var(--kp-border);
        background: #f8fbfc;
        border-radius: 10px;
        padding: 13px;
    }

    .bf-preview-label {
        color: var(--kp-muted);
        font-size: 13px;
        margin-bottom: 4px;
    }

    .bf-preview-value {
        color: var(--kp-primary-dark);
        font-size: 19px;
        font-weight: 800;
    }

    .bf-status-select {
        font-weight: 700;
    }

    .bf-sidebar-card {
        position: sticky;
        top: 18px;
    }

    .bf-workflow {
        padding: 18px;
    }

    .bf-workflow-step {
        position: relative;
        display: flex;
        gap: 12px;
        padding-bottom: 20px;
    }

    .bf-workflow-step:last-child {
        padding-bottom: 0;
    }

    .bf-workflow-step:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 11px;
        top: 24px;
        bottom: 2px;
        width: 2px;
        background: #dbe5e8;
    }

    .bf-step-dot {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #edf3f5;
        border: 2px solid #c8d6da;
        color: var(--kp-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 24px;
        font-size: 11px;
        z-index: 1;
    }

    .bf-workflow-step.active .bf-step-dot {
        background: var(--kp-primary);
        border-color: var(--kp-primary);
        color: #fff;
    }

    .bf-step-title {
        font-size: 14px;
        font-weight: 800;
        color: var(--kp-primary-dark);
    }

    .bf-step-text {
        font-size: 13px;
        color: var(--kp-muted);
        margin-top: 2px;
        line-height: 1.4;
    }

    .bf-sidebar-note {
        margin: 0 18px 18px;
        padding: 12px;
        border-radius: 10px;
        background: var(--kp-primary-soft);
        color: #315762;
        font-size: 13px;
        line-height: 1.5;
    }

    .bf-sidebar-note strong {
        color: var(--kp-primary-dark);
    }

    .bf-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        padding: 15px 18px;
        border-top: 1px solid var(--kp-border);
        background: #fbfdfe;
    }

    .bf-summary-list {
        display: grid;
        gap: 0;
    }

    .bf-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 10px 0;
        border-bottom: 1px solid #edf2f4;
    }

    .bf-summary-row:last-child {
        border-bottom: 0;
    }

    .bf-summary-label {
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-summary-value {
        text-align: right;
        color: var(--kp-primary-dark);
        font-size: 14px;
        font-weight: 750;
    }

    @media (max-width: 1050px) {
        .bf-form-layout {
            grid-template-columns: 1fr;
        }

        .bf-sidebar-card {
            position: static;
        }
    }

    @media (max-width: 760px) {
        .bf-pension-edit-page {
            padding: 14px 12px 25px;
        }

        .bf-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .bf-header-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .bf-grid,
        .bf-grid-3,
        .bf-contribution-preview,
        .bf-radio-grid {
            grid-template-columns: 1fr;
        }

        .bf-field-full {
            grid-column: auto;
        }

        .bf-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .bf-actions .bf-btn {
            width: 100%;
        }
    }
</style>

@php
    $employee = $contribution->employee;
    $scheme = $contribution->pensionScheme;
    $enrollment = $contribution->employeePensionEnrollment;
    $period = $contribution->payrollPeriod;
    $run = $contribution->payrollRun;

    $employeeName = trim(
        ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')
    );

    $employeeName = $employeeName !== ''
        ? $employeeName
        : ($employee->employee_number ?? 'Employee');

    $periodLabel = '—';

    if ($period) {
        $periodLabel = $period->name
            ?? $period->period_name
            ?? (
                ($period->year ?? null) && ($period->month ?? null)
                    ? $period->year . ' - ' . str_pad($period->month, 2, '0', STR_PAD_LEFT)
                    : ($period->id ?? '—')
            );
    }

    $runLabel = $run
        ? ($run->run_number ?? $run->reference ?? $run->id)
        : '—';

    $status = strtolower((string) ($contribution->status ?? 'calculated'));

    $employeeType = $contribution->employee_contribution_type
        ?? 'percentage';

    $employerType = $contribution->employer_contribution_type
        ?? 'percentage';

    $currency = 'KES';

    $currentEmployeeRate = old(
        'employee_contribution_rate',
        $contribution->employee_contribution_rate ?? 0
    );

    $currentEmployerRate = old(
        'employer_contribution_rate',
        $contribution->employer_contribution_rate ?? 0
    );
@endphp

<div class="bf-pension-edit-page">
    <div class="bf-container">

        <div class="bf-breadcrumbs">
            <a href="{{ route('employee-pension-enrollments.index') }}">
                Pension Enrollments
            </a>

            <span class="bf-breadcrumb-separator">/</span>

            <a href="{{ route('pension-contributions.index') }}">
                Pension Contributions
            </a>

            <span class="bf-breadcrumb-separator">/</span>

            <span>Edit Contribution</span>
        </div>

        <div class="bf-page-header">
            <div class="bf-header-left">
                <div class="bf-header-icon">
                    <i class="fa-solid fa-money-check-dollar"></i>
                </div>

                <div>
                    <div class="bf-eyebrow">PENSION</div>

                    <h1 class="bf-page-title">
                        Edit Pension Contribution
                    </h1>

                    <p class="bf-page-description">
                        Update the contribution record and payroll allocation details.
                    </p>
                </div>
            </div>

            <div class="bf-header-actions">
                <a
                    href="{{ route('pension-contributions.show', $contribution) }}"
                    class="bf-btn bf-btn-secondary"
                >
                    <i class="fa-solid fa-eye"></i>
                    View Contribution
                </a>

                <a
                    href="{{ route('pension-contributions.index') }}"
                    class="bf-btn bf-btn-secondary"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Contributions
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="bf-alert bf-alert-danger">
                <strong>Please correct the following:</strong>

                <ul style="margin: 7px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('pension-contributions.update', $contribution) }}"
            id="pensionContributionEditForm"
        >
            @csrf
            @method('PUT')

            <div class="bf-form-layout">

                <div class="bf-form-main">

                    {{-- Contribution Details --}}
                    <div class="bf-card">
                        <div class="bf-card-header">
                            <div class="bf-card-title-wrap">
                                <div class="bf-card-icon">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>

                                <div>
                                    <h2 class="bf-card-title">
                                        Contribution Details
                                    </h2>

                                    <p class="bf-card-subtitle">
                                        Employee, scheme and contribution period.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bf-card-body">
                            <div class="bf-grid">

                                <div class="bf-field">
                                    <label class="bf-label" for="employee_id">
                                        Employee <span class="bf-required">*</span>
                                    </label>

                                    <select
                                        name="employee_id"
                                        id="employee_id"
                                        class="bf-select"
                                        required
                                    >
                                        <option value="">Select employee</option>

                                        @foreach ($employees ?? [] as $employeeOption)
                                            @php
                                                $employeeOptionName = trim(
                                                    ($employeeOption->first_name ?? '') . ' ' .
                                                    ($employeeOption->last_name ?? '')
                                                );

                                                $employeeOptionName = $employeeOptionName !== ''
                                                    ? $employeeOptionName
                                                    : ($employeeOption->employee_number ?? 'Employee');
                                            @endphp

                                            <option
                                                value="{{ $employeeOption->id }}"
                                                @selected(
                                                    old(
                                                        'employee_id',
                                                        $contribution->employee_id
                                                    ) == $employeeOption->id
                                                )
                                            >
                                                {{ $employeeOptionName }}
                                                @if ($employeeOption->employee_number)
                                                    — {{ $employeeOption->employee_number }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('employee_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="pension_scheme_id">
                                        Pension Scheme <span class="bf-required">*</span>
                                    </label>

                                    <select
                                        name="pension_scheme_id"
                                        id="pension_scheme_id"
                                        class="bf-select"
                                        required
                                    >
                                        <option value="">Select pension scheme</option>

                                        @foreach ($schemes ?? [] as $schemeOption)
                                            <option
                                                value="{{ $schemeOption->id }}"
                                                data-employee-type="{{ $schemeOption->employee_contribution_type ?? 'percentage' }}"
                                                data-employee-rate="{{ $schemeOption->employee_contribution_rate ?? 0 }}"
                                                data-employer-type="{{ $schemeOption->employer_contribution_type ?? 'percentage' }}"
                                                data-employer-rate="{{ $schemeOption->employer_contribution_rate ?? 0 }}"
                                                @selected(
                                                    old(
                                                        'pension_scheme_id',
                                                        $contribution->pension_scheme_id
                                                    ) == $schemeOption->id
                                                )
                                            >
                                                {{ $schemeOption->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('pension_scheme_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="employee_pension_enrollment_id">
                                        Employee Pension Enrollment
                                    </label>

                                    <select
                                        name="employee_pension_enrollment_id"
                                        id="employee_pension_enrollment_id"
                                        class="bf-select"
                                    >
                                        <option value="">Select enrollment</option>

                                        @foreach ($enrollments ?? [] as $enrollmentOption)
                                            @php
                                                $enrollmentEmployee = $enrollmentOption->employee;
                                                $enrollmentEmployeeName = trim(
                                                    ($enrollmentEmployee->first_name ?? '') . ' ' .
                                                    ($enrollmentEmployee->last_name ?? '')
                                                );

                                                $enrollmentEmployeeName = $enrollmentEmployeeName !== ''
                                                    ? $enrollmentEmployeeName
                                                    : ($enrollmentEmployee->employee_number ?? 'Employee');
                                            @endphp

                                            <option
                                                value="{{ $enrollmentOption->id }}"
                                                data-employee-id="{{ $enrollmentOption->employee_id }}"
                                                data-scheme-id="{{ $enrollmentOption->pension_scheme_id }}"
                                                @selected(
                                                    old(
                                                        'employee_pension_enrollment_id',
                                                        $contribution->employee_pension_enrollment_id
                                                    ) == $enrollmentOption->id
                                                )
                                            >
                                                {{ $enrollmentEmployeeName }}
                                                —
                                                {{ $enrollmentOption->membership_number ?? 'No membership number' }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="bf-help">
                                        Link this contribution to the employee's pension enrollment where applicable.
                                    </div>

                                    @error('employee_pension_enrollment_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="contribution_date">
                                        Contribution Date <span class="bf-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        name="contribution_date"
                                        id="contribution_date"
                                        class="bf-input"
                                        value="{{ old('contribution_date', optional($contribution->contribution_date)->format('Y-m-d')) }}"
                                        required
                                    >

                                    @error('contribution_date')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="payroll_period_id">
                                        Payroll Period
                                    </label>

                                    <select
                                        name="payroll_period_id"
                                        id="payroll_period_id"
                                        class="bf-select"
                                    >
                                        <option value="">Select payroll period</option>

                                        @foreach ($payrollPeriods ?? [] as $payrollPeriod)
                                            @php
                                                $optionPeriodLabel = $payrollPeriod->name
                                                    ?? $payrollPeriod->period_name
                                                    ?? (
                                                        ($payrollPeriod->year ?? null) &&
                                                        ($payrollPeriod->month ?? null)
                                                            ? $payrollPeriod->year . ' - ' .
                                                              str_pad($payrollPeriod->month, 2, '0', STR_PAD_LEFT)
                                                            : ($payrollPeriod->id ?? 'Period')
                                                    );
                                            @endphp

                                            <option
                                                value="{{ $payrollPeriod->id }}"
                                                @selected(
                                                    old(
                                                        'payroll_period_id',
                                                        $contribution->payroll_period_id
                                                    ) == $payrollPeriod->id
                                                )
                                            >
                                                {{ $optionPeriodLabel }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('payroll_period_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="payroll_run_id">
                                        Payroll Run
                                    </label>

                                    <select
                                        name="payroll_run_id"
                                        id="payroll_run_id"
                                        class="bf-select"
                                    >
                                        <option value="">Select payroll run</option>

                                        @foreach ($payrollRuns ?? [] as $payrollRun)
                                            <option
                                                value="{{ $payrollRun->id }}"
                                                @selected(
                                                    old(
                                                        'payroll_run_id',
                                                        $contribution->payroll_run_id
                                                    ) == $payrollRun->id
                                                )
                                            >
                                                {{ $payrollRun->run_number ?? $payrollRun->reference ?? $payrollRun->id }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('payroll_run_id')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Earnings --}}
                    <div class="bf-card">
                        <div class="bf-card-header">
                            <div class="bf-card-title-wrap">
                                <div class="bf-card-icon">
                                    <i class="fa-solid fa-coins"></i>
                                </div>

                                <div>
                                    <h2 class="bf-card-title">
                                        Pensionable Earnings
                                    </h2>

                                    <p class="bf-card-subtitle">
                                        Earnings used as the basis for calculating contributions.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bf-card-body">
                            <div class="bf-field" style="max-width: 520px;">
                                <label class="bf-label" for="pensionable_earnings">
                                    Pensionable Earnings ({{ $currency }})
                                    <span class="bf-required">*</span>
                                </label>

                                <div class="bf-input-group">
                                    <span class="bf-input-prefix">KSh</span>

                                    <input
                                        type="number"
                                        name="pensionable_earnings"
                                        id="pensionable_earnings"
                                        class="bf-input with-prefix"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('pensionable_earnings', $contribution->pensionable_earnings) }}"
                                        required
                                    >
                                </div>

                                @error('pensionable_earnings')
                                    <div class="bf-error">{{ $message }}</div>
                                @enderror

                                <div class="bf-help">
                                    Enter the pensionable amount on which the employee and employer contributions are based.
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Employee Contribution --}}
                    <div class="bf-card">
                        <div class="bf-card-header">
                            <div class="bf-card-title-wrap">
                                <div class="bf-card-icon">
                                    <i class="fa-solid fa-user-minus"></i>
                                </div>

                                <div>
                                    <h2 class="bf-card-title">
                                        Employee Contribution
                                    </h2>

                                    <p class="bf-card-subtitle">
                                        Employee-side pension contribution configuration.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bf-card-body">
                            <div class="bf-grid">

                                <div class="bf-field bf-field-full">
                                    <label class="bf-label">
                                        Contribution Type <span class="bf-required">*</span>
                                    </label>

                                    <div class="bf-radio-grid">
                                        <div class="bf-radio-option">
                                            <input
                                                type="radio"
                                                name="employee_contribution_type"
                                                id="employee_type_percentage"
                                                value="percentage"
                                                @checked(
                                                    old(
                                                        'employee_contribution_type',
                                                        $employeeType
                                                    ) === 'percentage'
                                                )
                                            >

                                            <label
                                                for="employee_type_percentage"
                                                class="bf-radio-label"
                                            >
                                                <span>Percentage</span>
                                            </label>
                                        </div>

                                        <div class="bf-radio-option">
                                            <input
                                                type="radio"
                                                name="employee_contribution_type"
                                                id="employee_type_fixed"
                                                value="fixed"
                                                @checked(
                                                    old(
                                                        'employee_contribution_type',
                                                        $employeeType
                                                    ) === 'fixed'
                                                )
                                            >

                                            <label
                                                for="employee_type_fixed"
                                                class="bf-radio-label"
                                            >
                                                <span>Fixed Amount</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="bf-field" id="employeeRateField">
                                    <label class="bf-label" for="employee_contribution_rate">
                                        Employee Rate
                                    </label>

                                    <div class="bf-rate-wrapper">
                                        <input
                                            type="number"
                                            name="employee_contribution_rate"
                                            id="employee_contribution_rate"
                                            class="bf-input"
                                            min="0"
                                            step="0.0001"
                                            value="{{ $currentEmployeeRate }}"
                                        >

                                        <span class="bf-rate-suffix">%</span>
                                    </div>

                                    @error('employee_contribution_rate')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div
                                    class="bf-field"
                                    id="employeeFixedField"
                                    style="display:none;"
                                >
                                    <label class="bf-label" for="employee_fixed_amount">
                                        Employee Fixed Amount
                                    </label>

                                    <div class="bf-input-group">
                                        <span class="bf-input-prefix">KSh</span>

                                        <input
                                            type="number"
                                            name="employee_fixed_amount"
                                            id="employee_fixed_amount"
                                            class="bf-input with-prefix"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('employee_fixed_amount', 0) }}"
                                        >
                                    </div>

                                    @error('employee_fixed_amount')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="employee_contribution">
                                        Employee Contribution (KSh)
                                    </label>

                                    <div class="bf-input-group">
                                        <span class="bf-input-prefix">KSh</span>

                                        <input
                                            type="number"
                                            name="employee_contribution"
                                            id="employee_contribution"
                                            class="bf-input with-prefix"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('employee_contribution', $contribution->employee_contribution) }}"
                                        >
                                    </div>

                                    @error('employee_contribution')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Employer Contribution --}}
                    <div class="bf-card">
                        <div class="bf-card-header">
                            <div class="bf-card-title-wrap">
                                <div class="bf-card-icon">
                                    <i class="fa-solid fa-building"></i>
                                </div>

                                <div>
                                    <h2 class="bf-card-title">
                                        Employer Contribution
                                    </h2>

                                    <p class="bf-card-subtitle">
                                        Employer-side pension contribution configuration.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bf-card-body">
                            <div class="bf-grid">

                                <div class="bf-field bf-field-full">
                                    <label class="bf-label">
                                        Contribution Type <span class="bf-required">*</span>
                                    </label>

                                    <div class="bf-radio-grid">
                                        <div class="bf-radio-option">
                                            <input
                                                type="radio"
                                                name="employer_contribution_type"
                                                id="employer_type_percentage"
                                                value="percentage"
                                                @checked(
                                                    old(
                                                        'employer_contribution_type',
                                                        $employerType
                                                    ) === 'percentage'
                                                )
                                            >

                                            <label
                                                for="employer_type_percentage"
                                                class="bf-radio-label"
                                            >
                                                <span>Percentage</span>
                                            </label>
                                        </div>

                                        <div class="bf-radio-option">
                                            <input
                                                type="radio"
                                                name="employer_contribution_type"
                                                id="employer_type_fixed"
                                                value="fixed"
                                                @checked(
                                                    old(
                                                        'employer_contribution_type',
                                                        $employerType
                                                    ) === 'fixed'
                                                )
                                            >

                                            <label
                                                for="employer_type_fixed"
                                                class="bf-radio-label"
                                            >
                                                <span>Fixed Amount</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="bf-field" id="employerRateField">
                                    <label class="bf-label" for="employer_contribution_rate">
                                        Employer Rate
                                    </label>

                                    <div class="bf-rate-wrapper">
                                        <input
                                            type="number"
                                            name="employer_contribution_rate"
                                            id="employer_contribution_rate"
                                            class="bf-input"
                                            min="0"
                                            step="0.0001"
                                            value="{{ $currentEmployerRate }}"
                                        >

                                        <span class="bf-rate-suffix">%</span>
                                    </div>

                                    @error('employer_contribution_rate')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div
                                    class="bf-field"
                                    id="employerFixedField"
                                    style="display:none;"
                                >
                                    <label class="bf-label" for="employer_fixed_amount">
                                        Employer Fixed Amount
                                    </label>

                                    <div class="bf-input-group">
                                        <span class="bf-input-prefix">KSh</span>

                                        <input
                                            type="number"
                                            name="employer_fixed_amount"
                                            id="employer_fixed_amount"
                                            class="bf-input with-prefix"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('employer_fixed_amount', 0) }}"
                                        >
                                    </div>

                                    @error('employer_fixed_amount')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="employer_contribution">
                                        Employer Contribution (KSh)
                                    </label>

                                    <div class="bf-input-group">
                                        <span class="bf-input-prefix">KSh</span>

                                        <input
                                            type="number"
                                            name="employer_contribution"
                                            id="employer_contribution"
                                            class="bf-input with-prefix"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('employer_contribution', $contribution->employer_contribution) }}"
                                        >
                                    </div>

                                    @error('employer_contribution')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Tax & Total --}}
                    <div class="bf-card">
                        <div class="bf-card-header">
                            <div class="bf-card-title-wrap">
                                <div class="bf-card-icon">
                                    <i class="fa-solid fa-calculator"></i>
                                </div>

                                <div>
                                    <h2 class="bf-card-title">
                                        Tax & Contribution Summary
                                    </h2>

                                    <p class="bf-card-subtitle">
                                        Deductibility and final contribution values.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bf-card-body">

                            <div class="bf-grid-3">

                                <div class="bf-field">
                                    <label class="bf-label" for="tax_deductible_amount">
                                        Tax Deductible Amount
                                    </label>

                                    <div class="bf-input-group">
                                        <span class="bf-input-prefix">KSh</span>

                                        <input
                                            type="number"
                                            name="tax_deductible_amount"
                                            id="tax_deductible_amount"
                                            class="bf-input with-prefix"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('tax_deductible_amount', $contribution->tax_deductible_amount) }}"
                                        >
                                    </div>

                                    @error('tax_deductible_amount')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="non_deductible_amount">
                                        Non-Deductible Amount
                                    </label>

                                    <div class="bf-input-group">
                                        <span class="bf-input-prefix">KSh</span>

                                        <input
                                            type="number"
                                            name="non_deductible_amount"
                                            id="non_deductible_amount"
                                            class="bf-input with-prefix"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('non_deductible_amount', $contribution->non_deductible_amount) }}"
                                        >
                                    </div>

                                    @error('non_deductible_amount')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field">
                                    <label class="bf-label" for="total_contribution">
                                        Total Contribution
                                    </label>

                                    <div class="bf-input-group">
                                        <span class="bf-input-prefix">KSh</span>

                                        <input
                                            type="number"
                                            name="total_contribution"
                                            id="total_contribution"
                                            class="bf-input with-prefix"
                                            min="0"
                                            step="0.01"
                                            value="{{ old('total_contribution', $contribution->total_contribution) }}"
                                        >
                                    </div>

                                    @error('total_contribution')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="bf-contribution-preview">

                                <div class="bf-preview-card">
                                    <div class="bf-preview-label">
                                        Employee Share
                                    </div>

                                    <div class="bf-preview-value">
                                        KSh
                                        <span id="previewEmployee">
                                            {{ number_format((float) $contribution->employee_contribution, 2) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="bf-preview-card">
                                    <div class="bf-preview-label">
                                        Employer Share
                                    </div>

                                    <div class="bf-preview-value">
                                        KSh
                                        <span id="previewEmployer">
                                            {{ number_format((float) $contribution->employer_contribution, 2) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="bf-preview-card">
                                    <div class="bf-preview-label">
                                        Total Contribution
                                    </div>

                                    <div class="bf-preview-value">
                                        KSh
                                        <span id="previewTotal">
                                            {{ number_format((float) $contribution->total_contribution, 2) }}
                                        </span>
                                    </div>
                                </div>

                            </div>

                            <div class="bf-help" style="margin-top: 12px;">
                                Contribution amounts are recalculated from the pensionable earnings and configured rates while editing. You can still review and adjust the final values before saving.
                            </div>
                        </div>
                    </div>

                    {{-- Status & Notes --}}
                    <div class="bf-card">
                        <div class="bf-card-header">
                            <div class="bf-card-title-wrap">
                                <div class="bf-card-icon">
                                    <i class="fa-solid fa-clipboard-check"></i>
                                </div>

                                <div>
                                    <h2 class="bf-card-title">
                                        Status & Notes
                                    </h2>

                                    <p class="bf-card-subtitle">
                                        Record the current processing state and supporting notes.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bf-card-body">
                            <div class="bf-grid">

                                <div class="bf-field">
                                    <label class="bf-label" for="status">
                                        Status <span class="bf-required">*</span>
                                    </label>

                                    <select
                                        name="status"
                                        id="status"
                                        class="bf-select bf-status-select"
                                        required
                                    >
                                        @foreach ([
                                            'calculated' => 'Calculated',
                                            'posted' => 'Posted',
                                            'remitted' => 'Remitted',
                                            'reversed' => 'Reversed',
                                        ] as $statusValue => $statusLabel)
                                            <option
                                                value="{{ $statusValue }}"
                                                @selected(
                                                    old('status', $status) === $statusValue
                                                )
                                            >
                                                {{ $statusLabel }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('status')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="bf-field bf-field-full">
                                    <label class="bf-label" for="notes">
                                        Notes
                                    </label>

                                    <textarea
                                        name="notes"
                                        id="notes"
                                        class="bf-textarea"
                                        placeholder="Add any relevant contribution or payroll notes..."
                                    >{{ old('notes', $contribution->notes) }}</textarea>

                                    @error('notes')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <div class="bf-actions">
                            <a
                                href="{{ route('pension-contributions.show', $contribution) }}"
                                class="bf-btn bf-btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="bf-btn bf-btn-primary"
                            >
                                <i class="fa-solid fa-floppy-disk"></i>
                                Update Pension Contribution
                            </button>
                        </div>
                    </div>

                </div>

                {{-- Sidebar --}}
                <aside class="bf-form-sidebar">

                    <div class="bf-card bf-sidebar-card">

                        <div class="bf-card-header">
                            <div class="bf-card-title-wrap">
                                <div class="bf-card-icon">
                                    <i class="fa-solid fa-route"></i>
                                </div>

                                <div>
                                    <h2 class="bf-card-title">
                                        Contribution Workflow
                                    </h2>

                                    <p class="bf-card-subtitle">
                                        Processing lifecycle
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bf-workflow">

                            <div class="bf-workflow-step {{ $status === 'calculated' ? 'active' : '' }}">
                                <div class="bf-step-dot">
                                    <i class="fa-solid fa-calculator"></i>
                                </div>

                                <div>
                                    <div class="bf-step-title">Calculated</div>
                                    <div class="bf-step-text">
                                        Contribution values calculated for payroll.
                                    </div>
                                </div>
                            </div>

                            <div class="bf-workflow-step {{ $status === 'posted' ? 'active' : '' }}">
                                <div class="bf-step-dot">
                                    <i class="fa-solid fa-check"></i>
                                </div>

                                <div>
                                    <div class="bf-step-title">Posted</div>
                                    <div class="bf-step-text">
                                        Contribution posted to the payroll records.
                                    </div>
                                </div>
                            </div>

                            <div class="bf-workflow-step {{ $status === 'remitted' ? 'active' : '' }}">
                                <div class="bf-step-dot">
                                    <i class="fa-solid fa-paper-plane"></i>
                                </div>

                                <div>
                                    <div class="bf-step-title">Remitted</div>
                                    <div class="bf-step-text">
                                        Contribution has been submitted to the scheme.
                                    </div>
                                </div>
                            </div>

                            <div class="bf-workflow-step {{ $status === 'reversed' ? 'active' : '' }}">
                                <div class="bf-step-dot">
                                    <i class="fa-solid fa-rotate-left"></i>
                                </div>

                                <div>
                                    <div class="bf-step-title">Reversed</div>
                                    <div class="bf-step-text">
                                        Contribution has been reversed.
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="bf-sidebar-note">
                            <strong>Current status:</strong>
                            {{ ucfirst($status) }}.

                            Changing the status should follow the payroll processing controls established by your application.
                        </div>

                        <div class="bf-card-body" style="padding-top: 0;">
                            <div class="bf-summary-list">

                                <div class="bf-summary-row">
                                    <span class="bf-summary-label">
                                        Employee
                                    </span>

                                    <span class="bf-summary-value">
                                        {{ $employeeName }}
                                    </span>
                                </div>

                                <div class="bf-summary-row">
                                    <span class="bf-summary-label">
                                        Employee No.
                                    </span>

                                    <span class="bf-summary-value">
                                        {{ $employee->employee_number ?? '—' }}
                                    </span>
                                </div>

                                <div class="bf-summary-row">
                                    <span class="bf-summary-label">
                                        Scheme
                                    </span>

                                    <span class="bf-summary-value">
                                        {{ $scheme->name ?? '—' }}
                                    </span>
                                </div>

                                <div class="bf-summary-row">
                                    <span class="bf-summary-label">
                                        Membership No.
                                    </span>

                                    <span class="bf-summary-value">
                                        {{ $enrollment->membership_number ?? '—' }}
                                    </span>
                                </div>

                                <div class="bf-summary-row">
                                    <span class="bf-summary-label">
                                        Payroll Period
                                    </span>

                                    <span class="bf-summary-value">
                                        {{ $periodLabel }}
                                    </span>
                                </div>

                                <div class="bf-summary-row">
                                    <span class="bf-summary-label">
                                        Payroll Run
                                    </span>

                                    <span class="bf-summary-value">
                                        {{ $runLabel }}
                                    </span>
                                </div>

                            </div>
                        </div>

                    </div>

                </aside>

            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('pensionContributionEditForm');

        if (!form) {
            return;
        }

        const employeeTypeInputs = document.querySelectorAll(
            'input[name="employee_contribution_type"]'
        );

        const employerTypeInputs = document.querySelectorAll(
            'input[name="employer_contribution_type"]'
        );

        const employeeRateField = document.getElementById('employeeRateField');
        const employeeFixedField = document.getElementById('employeeFixedField');

        const employerRateField = document.getElementById('employerRateField');
        const employerFixedField = document.getElementById('employerFixedField');

        const employeeRate = document.getElementById('employee_contribution_rate');
        const employeeFixed = document.getElementById('employee_fixed_amount');

        const employerRate = document.getElementById('employer_contribution_rate');
        const employerFixed = document.getElementById('employer_fixed_amount');

        const pensionableEarnings = document.getElementById('pensionable_earnings');

        const employeeContribution =
            document.getElementById('employee_contribution');

        const employerContribution =
            document.getElementById('employer_contribution');

        const totalContribution =
            document.getElementById('total_contribution');

        const previewEmployee =
            document.getElementById('previewEmployee');

        const previewEmployer =
            document.getElementById('previewEmployer');

        const previewTotal =
            document.getElementById('previewTotal');

        const schemeSelect =
            document.getElementById('pension_scheme_id');

        const enrollmentSelect =
            document.getElementById('employee_pension_enrollment_id');

        function getSelectedValue(inputs) {
            const selected = Array.from(inputs).find(input => input.checked);
            return selected ? selected.value : 'percentage';
        }

        function updateEmployeeType() {
            const type = getSelectedValue(employeeTypeInputs);

            if (type === 'fixed') {
                employeeRateField.style.display = 'none';
                employeeFixedField.style.display = '';
            } else {
                employeeRateField.style.display = '';
                employeeFixedField.style.display = 'none';
            }

            calculateContributions();
        }

        function updateEmployerType() {
            const type = getSelectedValue(employerTypeInputs);

            if (type === 'fixed') {
                employerRateField.style.display = 'none';
                employerFixedField.style.display = '';
            } else {
                employerRateField.style.display = '';
                employerFixedField.style.display = 'none';
            }

            calculateContributions();
        }

        function calculateContributions() {
            const earnings =
                parseFloat(pensionableEarnings.value) || 0;

            let employeeAmount = 0;
            let employerAmount = 0;

            const employeeType =
                getSelectedValue(employeeTypeInputs);

            const employerType =
                getSelectedValue(employerTypeInputs);

            if (employeeType === 'fixed') {
                employeeAmount =
                    parseFloat(employeeFixed.value) || 0;
            } else {
                const rate =
                    parseFloat(employeeRate.value) || 0;

                employeeAmount =
                    earnings * (rate / 100);
            }

            if (employerType === 'fixed') {
                employerAmount =
                    parseFloat(employerFixed.value) || 0;
            } else {
                const rate =
                    parseFloat(employerRate.value) || 0;

                employerAmount =
                    earnings * (rate / 100);
            }

            const total =
                employeeAmount + employerAmount;

            employeeContribution.value =
                employeeAmount.toFixed(2);

            employerContribution.value =
                employerAmount.toFixed(2);

            totalContribution.value =
                total.toFixed(2);

            previewEmployee.textContent =
                employeeAmount.toLocaleString(
                    'en-KE',
                    {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }
                );

            previewEmployer.textContent =
                employerAmount.toLocaleString(
                    'en-KE',
                    {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }
                );

            previewTotal.textContent =
                total.toLocaleString(
                    'en-KE',
                    {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }
                );
        }

        function applySchemeConfiguration() {
            const option =
                schemeSelect.options[schemeSelect.selectedIndex];

            if (!option || !option.value) {
                return;
            }

            const employeeConfiguredType =
                option.dataset.employeeType;

            const employeeConfiguredRate =
                option.dataset.employeeRate;

            const employerConfiguredType =
                option.dataset.employerType;

            const employerConfiguredRate =
                option.dataset.employerRate;

            if (employeeConfiguredType) {
                const employeeRadio =
                    document.querySelector(
                        'input[name="employee_contribution_type"][value="' +
                        employeeConfiguredType +
                        '"]'
                    );

                if (employeeRadio) {
                    employeeRadio.checked = true;
                }
            }

            if (employeeConfiguredRate !== undefined) {
                employeeRate.value =
                    employeeConfiguredRate;
            }

            if (employerConfiguredType) {
                const employerRadio =
                    document.querySelector(
                        'input[name="employer_contribution_type"][value="' +
                        employerConfiguredType +
                        '"]'
                    );

                if (employerRadio) {
                    employerRadio.checked = true;
                }
            }

            if (employerConfiguredRate !== undefined) {
                employerRate.value =
                    employerConfiguredRate;
            }

            updateEmployeeType();
            updateEmployerType();
        }

        function filterEnrollments() {
            const employeeId =
                document.getElementById('employee_id').value;

            const schemeId =
                schemeSelect.value;

            Array.from(enrollmentSelect.options).forEach(option => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const matchesEmployee =
                    !employeeId ||
                    option.dataset.employeeId === employeeId;

                const matchesScheme =
                    !schemeId ||
                    option.dataset.schemeId === schemeId;

                option.hidden =
                    !(matchesEmployee && matchesScheme);
            });

            const selected =
                enrollmentSelect.options[
                    enrollmentSelect.selectedIndex
                ];

            if (
                selected &&
                selected.value &&
                selected.hidden
            ) {
                enrollmentSelect.value = '';
            }
        }

        employeeTypeInputs.forEach(input => {
            input.addEventListener(
                'change',
                updateEmployeeType
            );
        });

        employerTypeInputs.forEach(input => {
            input.addEventListener(
                'change',
                updateEmployerType
            );
        });

        [
            pensionableEarnings,
            employeeRate,
            employeeFixed,
            employerRate,
            employerFixed
        ].forEach(input => {
            if (input) {
                input.addEventListener(
                    'input',
                    calculateContributions
                );
            }
        });

        document
            .getElementById('employee_id')
            .addEventListener(
                'change',
                function () {
                    filterEnrollments();
                }
            );

        schemeSelect.addEventListener(
            'change',
            function () {
                filterEnrollments();
            }
        );

        enrollmentSelect.addEventListener(
            'change',
            function () {
                const option =
                    enrollmentSelect.options[
                        enrollmentSelect.selectedIndex
                    ];

                if (!option || !option.value) {
                    return;
                }

                const employeeId =
                    option.dataset.employeeId;

                const schemeId =
                    option.dataset.schemeId;

                if (employeeId) {
                    document.getElementById(
                        'employee_id'
                    ).value = employeeId;
                }

                if (schemeId) {
                    schemeSelect.value = schemeId;
                }

                filterEnrollments();
            }
        );

        /*
         * Keep the existing contribution configuration on first load.
         * Scheme configuration is intentionally not applied automatically,
         * because this is an edit screen and existing values should not
         * unexpectedly be overwritten simply by opening the page.
         */
        updateEmployeeType();
        updateEmployerType();
        filterEnrollments();
        calculateContributions();
    });
</script>

</x-app-layout>
