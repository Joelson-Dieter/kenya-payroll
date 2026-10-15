<x-app-layout title="Assign Payroll Adjustment">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-light: #14566c;
            --kp-primary-soft: #edf5f7;
            
        --kp-border: #d7e4e8;
        --kp-border-dark: #c5d6dc;

        --kp-text: #18323c;
        --kp-muted: #6b7f87;
        --kp-muted-dark: #526970;

        --kp-success: #177149;
        --kp-success-bg: #eaf7f0;

        --kp-danger: #a62d39;
        --kp-danger-bg: #fff0f2;

        --kp-warning: #986900;
        --kp-warning-bg: #fff7df;

        --kp-white: #ffffff;
        --kp-page: #f6f9fa;

        --kp-shadow:
            0 12px 30px rgba(13, 65, 84, 0.08);

        --kp-shadow-hover:
            0 16px 36px rgba(13, 65, 84, 0.11);
    }

    * {
        box-sizing: border-box;
    }

    .epa-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 12px 18px 32px;
        color: var(--kp-text);
        font-size: 16px;
    }

    /* =========================================================
       PAGE HEADER
    ========================================================= */

    .epa-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 17px;
    }

    .epa-header-content {
        min-width: 0;
    }

    .epa-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 6px;
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .epa-breadcrumb-current {
        color: var(--kp-primary);
        font-weight: 800;
    }

    .epa-title {
        margin: 0;
        color: var(--kp-primary);
        font-size: 26px;
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -0.45px;
    }

    .epa-subtitle {
        max-width: 850px;
        margin: 5px 0 0;
        color: var(--kp-muted);
        font-size: 15px;
        line-height: 1.5;
    }

    .epa-header-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
    }

    /* =========================================================
       BUTTONS
    ========================================================= */

    .epa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition:
            background .18s ease,
            border-color .18s ease,
            box-shadow .18s ease,
            transform .18s ease;
    }

    .epa-btn-primary {
        color: #fff;
        background: var(--kp-primary);
        border-color: var(--kp-primary);
        box-shadow: 0 6px 15px rgba(13, 65, 84, .18);
    }

    .epa-btn-primary:hover {
        color: #fff;
        background: var(--kp-primary-dark);
        border-color: var(--kp-primary-dark);
        box-shadow: 0 8px 18px rgba(13, 65, 84, .22);
        transform: translateY(-1px);
    }

    .epa-btn-secondary {
        color: var(--kp-primary);
        background: #fff;
        border-color: var(--kp-border-dark);
    }

    .epa-btn-secondary:hover {
        color: var(--kp-primary-dark);
        background: var(--kp-primary-soft);
        border-color: #b9d0d8;
    }

    /* =========================================================
       LAYOUT
    ========================================================= */

    .epa-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 335px;
        gap: 17px;
        align-items: start;
    }

    /* =========================================================
       POLISHED CARDS
    ========================================================= */

    .epa-card {
        position: relative;
        isolation: isolate;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        box-shadow: var(--kp-shadow);
    }

    /*
     * Decorative layered edge.
     */
    .epa-card::before {
        content: "";
        position: absolute;
        z-index: -2;
        top: 5px;
        left: 5px;
        right: -5px;
        bottom: -5px;
        border: 1px solid rgba(13, 65, 84, .065);
        border-radius: 11px;
        background: #f9fbfc;
    }

    .epa-card::after {
        content: "";
        position: absolute;
        z-index: -3;
        top: 9px;
        left: 9px;
        right: -9px;
        bottom: -9px;
        border: 1px solid rgba(13, 65, 84, .035);
        border-radius: 12px;
        background: transparent;
    }

    .epa-card-header {
        position: relative;
        padding: 17px 19px 15px;
        border-bottom: 1px solid var(--kp-border);
        border-radius: 11px 11px 0 0;
        background:
            linear-gradient(
                135deg,
                #ffffff 0%,
                #fbfdfe 55%,
                #f5fafb 100%
            );
    }

    .epa-card-header::before {
        content: "";
        position: absolute;
        left: 19px;
        right: 19px;
        bottom: -1px;
        height: 2px;
        background: linear-gradient(
            90deg,
            var(--kp-primary),
            rgba(13, 65, 84, .15)
        );
        border-radius: 2px;
    }

    .epa-card-heading {
        display: flex;
        align-items: flex-start;
        gap: 11px;
    }

    .epa-card-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        color: #fff;
        background: var(--kp-primary);
        border-radius: 8px;
        box-shadow: 0 5px 12px rgba(13, 65, 84, .17);
    }

    .epa-card-title {
        margin: 0;
        color: var(--kp-primary);
        font-size: 17px;
        line-height: 1.3;
        font-weight: 850;
    }

    .epa-card-description {
        margin: 3px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .epa-card-body {
        padding: 19px;
    }

    /* =========================================================
       FORM
    ========================================================= */

    .epa-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px 16px;
    }

    .epa-field {
        min-width: 0;
    }

    .epa-field-full {
        grid-column: 1 / -1;
    }

    .epa-section-divider {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 3px 0 -2px;
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .epa-section-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: var(--kp-border);
    }

    .epa-label {
        display: block;
        margin-bottom: 7px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
    }

    .epa-required {
        color: var(--kp-danger);
    }

    .epa-input,
    .epa-select,
    .epa-textarea {
        width: 100%;
        border: 1px solid #c8d9df;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--kp-text);
        font-family: inherit;
        font-size: 16px;
        transition:
            border-color .18s ease,
            box-shadow .18s ease,
            background .18s ease;
    }

    .epa-input,
    .epa-select {
        height: 44px;
        padding: 9px 12px;
    }

    .epa-textarea {
        min-height: 112px;
        padding: 11px 12px;
        resize: vertical;
        line-height: 1.5;
    }

    .epa-input:hover,
    .epa-select:hover,
    .epa-textarea:hover {
        border-color: #aec7cf;
    }

    .epa-input:focus,
    .epa-select:focus,
    .epa-textarea:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
    }

    .epa-input.is-error,
    .epa-select.is-error,
    .epa-textarea.is-error {
        border-color: var(--kp-danger);
    }

    .epa-input:disabled,
    .epa-select:disabled {
        background: #f1f5f6;
        color: #87999f;
        cursor: not-allowed;
    }

    .epa-help {
        margin-top: 6px;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.45;
    }

    .epa-error {
        margin-top: 6px;
        color: var(--kp-danger);
        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;
    }

    /* =========================================================
       ASSIGNMENT PREVIEW
    ========================================================= */

    .epa-assignment-select-wrap {
        position: relative;
    }

    .epa-assignment-empty {
        margin-top: 8px;
        padding: 10px 12px;
        border: 1px dashed #c7d9df;
        border-radius: 8px;
        color: var(--kp-muted);
        background: #fbfdfe;
        font-size: 13px;
        line-height: 1.5;
    }

    .epa-assignment-preview {
        display: none;
        position: relative;
        margin-top: 11px;
        padding: 13px;
        border: 1px solid #c9dde3;
        border-radius: 9px;
        background:
            linear-gradient(
                135deg,
                #f7fbfc,
                #edf6f8
            );
    }

    .epa-assignment-preview::before {
        content: "";
        position: absolute;
        left: 0;
        top: 10px;
        bottom: 10px;
        width: 3px;
        border-radius: 0 3px 3px 0;
        background: var(--kp-primary);
    }

    .epa-assignment-preview.is-visible {
        display: block;
    }

    .epa-assignment-preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        padding-left: 4px;
    }

    .epa-assignment-preview-title {
        color: var(--kp-primary);
        font-size: 14px;
        font-weight: 850;
    }

    .epa-assignment-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .epa-assignment-item {
        padding: 9px 10px;
        border: 1px solid #dce8ec;
        border-radius: 7px;
        background: rgba(255,255,255,.82);
    }

    .epa-assignment-label {
        color: var(--kp-muted);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .epa-assignment-value {
        margin-top: 3px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.35;
        word-break: break-word;
    }

    /* =========================================================
       MASTER ADJUSTMENT PREVIEW
    ========================================================= */

    .epa-master-preview {
        display: none;
        position: relative;
        margin-top: 11px;
        padding: 13px;
        border: 1px solid var(--kp-border);
        border-radius: 9px;
        background: #fbfdfe;
    }

    .epa-master-preview.is-visible {
        display: block;
    }

    .epa-preview-name {
        color: var(--kp-primary);
        font-size: 15px;
        font-weight: 850;
    }

    .epa-preview-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-top: 10px;
    }

    .epa-preview-item {
        padding: 9px 10px;
        border: 1px solid #e1ebee;
        border-radius: 7px;
        background: #f5f9fa;
    }

    .epa-preview-label {
        color: var(--kp-muted);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .25px;
    }

    .epa-preview-value {
        margin-top: 3px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 850;
    }

    /* =========================================================
       VALUE BOX
    ========================================================= */

    .epa-value-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .epa-value-panel {
        padding: 13px;
        border: 1px solid var(--kp-border);
        border-radius: 9px;
        background: #fbfdfe;
    }

    .epa-value-panel .epa-label {
        margin-bottom: 6px;
        color: var(--kp-muted-dark);
        font-size: 13px;
    }

    .epa-rule-box {
        position: relative;
        margin-top: 15px;
        padding: 13px 14px 13px 16px;
        overflow: hidden;
        border: 1px solid #cbdfe5;
        border-radius: 9px;
        background: var(--kp-primary-soft);
    }

    .epa-rule-box::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--kp-primary);
    }

    .epa-rule-title {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--kp-primary);
        font-size: 14px;
        font-weight: 850;
    }

    .epa-rule-text {
        margin: 5px 0 0;
        color: #526b73;
        font-size: 13px;
        line-height: 1.55;
    }

    /* =========================================================
       CHECKBOX
    ========================================================= */

    .epa-check-card {
        padding: 13px 14px;
        border: 1px solid var(--kp-border);
        border-radius: 9px;
        background: #fbfdfe;
    }

    .epa-check-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .epa-check-row input {
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        margin: 2px 0 0;
        accent-color: var(--kp-primary);
        cursor: pointer;
    }

    .epa-check-label {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
        cursor: pointer;
    }

    .epa-check-help {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 400;
        line-height: 1.45;
    }

    /* =========================================================
       BADGES
    ========================================================= */

    .epa-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 25px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 850;
        line-height: 1;
        white-space: nowrap;
    }

    .epa-badge-active {
        color: var(--kp-success);
        background: var(--kp-success-bg);
        border: 1px solid #c8e8d7;
    }

    .epa-badge-warning {
        color: var(--kp-warning);
        background: var(--kp-warning-bg);
        border: 1px solid #eedca5;
    }

    /* =========================================================
       ERROR ALERT
    ========================================================= */

    .epa-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 17px;
        padding: 13px 15px;
        border: 1px solid #efcbd0;
        border-left: 4px solid var(--kp-danger);
        border-radius: 9px;
        color: var(--kp-danger);
        background: var(--kp-danger-bg);
        font-size: 14px;
        line-height: 1.5;
    }

    .epa-alert strong {
        font-weight: 850;
    }

    /* =========================================================
       FORM FOOTER
    ========================================================= */

    .epa-form-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        padding: 15px 19px;
        border-top: 1px solid var(--kp-border);
        border-radius: 0 0 11px 11px;
        background: linear-gradient(
            180deg,
            #fbfdfe,
            #f6f9fa
        );
    }

    /* =========================================================
       SIDEBAR
    ========================================================= */

    .epa-sidebar-card {
        overflow: visible;
    }

    .epa-side-section {
        position: relative;
        padding: 16px;
        border-bottom: 1px solid var(--kp-border);
    }

    .epa-side-section:first-child {
        border-radius: 11px 11px 0 0;
    }

    .epa-side-section:last-child {
        border-bottom: 0;
        border-radius: 0 0 11px 11px;
    }

    .epa-side-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 10px;
        color: var(--kp-primary);
        font-size: 15px;
        font-weight: 850;
    }

    .epa-side-title::before {
        content: "";
        width: 4px;
        height: 17px;
        flex: 0 0 4px;
        border-radius: 4px;
        background: var(--kp-primary);
    }

    .epa-side-list {
        display: grid;
        gap: 9px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .epa-side-list li {
        position: relative;
        padding-left: 18px;
        color: var(--kp-muted-dark);
        font-size: 13px;
        line-height: 1.55;
    }

    .epa-side-list li::before {
        content: "";
        position: absolute;
        left: 1px;
        top: 8px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .07);
    }

    .epa-side-highlight {
        padding: 13px;
        border: 1px solid #cbdfe5;
        border-radius: 9px;
        background: var(--kp-primary-soft);
    }

    .epa-side-highlight-title {
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 850;
    }

    .epa-side-highlight-text {
        margin: 5px 0 0;
        color: var(--kp-muted-dark);
        font-size: 13px;
        line-height: 1.5;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {
        .epa-layout {
            grid-template-columns: minmax(0, 1fr) 300px;
        }

        .epa-preview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 950px) {
        .epa-layout {
            grid-template-columns: 1fr;
        }

        .epa-sidebar-card {
            order: 2;
        }
    }

    @media (max-width: 700px) {
        .epa-page {
            padding: 10px 10px 25px;
        }

        .epa-header {
            align-items: stretch;
            flex-direction: column;
            gap: 12px;
        }

        .epa-title {
            font-size: 23px;
        }

        .epa-header-actions {
            width: 100%;
        }

        .epa-header-actions .epa-btn {
            width: 100%;
        }

        .epa-card-header,
        .epa-card-body {
            padding: 15px;
        }

        .epa-form-grid,
        .epa-value-grid,
        .epa-assignment-grid,
        .epa-preview-grid {
            grid-template-columns: 1fr;
        }

        .epa-field-full {
            grid-column: auto;
        }

        .epa-form-footer {
            flex-direction: column-reverse;
            align-items: stretch;
            padding: 13px 15px;
        }

        .epa-form-footer .epa-btn {
            width: 100%;
        }

        .epa-card::before {
            right: -3px;
            bottom: -3px;
        }

        .epa-card::after {
            right: -5px;
            bottom: -5px;
        }
    }
</style>

<div class="epa-page">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}
    <div class="epa-header">
        <div class="epa-header-content">
            <div class="epa-breadcrumb">
                <span>Payroll</span>
                <span>/</span>
                <span>Employee Adjustments</span>
                <span>/</span>
                <span class="epa-breadcrumb-current">Assign</span>
            </div>

            <h1 class="epa-title">
                Assign Payroll Adjustment
            </h1>

            <p class="epa-subtitle">
                Assign an existing payroll adjustment to an employee and connect it to the employee assignment that applies to the adjustment period.
            </p>
        </div>

        <div class="epa-header-actions">
            <a
                href="{{ route('employee-payroll-adjustments.index') }}"
                class="epa-btn epa-btn-secondary"
            >
                <svg
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="m15 18-6-6 6-6"></path>
                </svg>

                Back to Assignments
            </a>
        </div>
    </div>

    {{-- =========================================================
         VALIDATION ERRORS
    ========================================================== --}}
    @if($errors->any())
        <div class="epa-alert">
            <svg
                width="19"
                height="19"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                style="flex:0 0 auto;margin-top:1px;"
            >
                <circle cx="12" cy="12" r="9"></circle>
                <path d="m9 9 6 6"></path>
                <path d="m15 9-6 6"></path>
            </svg>

            <div>
                <strong>Please correct the following:</strong>

                <ul style="margin:5px 0 0 18px;padding:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="epa-layout">

        {{-- =====================================================
             MAIN FORM
        ====================================================== --}}
        <div class="epa-card">

            <div class="epa-card-header">
                <div class="epa-card-heading">

                    <span class="epa-card-icon">
                        <svg
                            width="18"
                            height="18"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M19 8v6"></path>
                            <path d="M22 11h-6"></path>
                        </svg>
                    </span>

                    <div>
                        <h2 class="epa-card-title">
                            Assignment Details
                        </h2>

                        <p class="epa-card-description">
                            Select the employee, applicable assignment and master payroll adjustment.
                        </p>
                    </div>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('employee-payroll-adjustments.store') }}"
                id="employeePayrollAdjustmentForm"
            >
                @csrf

                <div class="epa-card-body">

                    <div class="epa-form-grid">

                        {{-- =================================================
                             EMPLOYEE
                        ================================================== --}}
                        <div class="epa-field">
                            <label
                                for="employee_id"
                                class="epa-label"
                            >
                                Employee <span class="epa-required">*</span>
                            </label>

                            <select
                                id="employee_id"
                                name="employee_id"
                                class="epa-select @error('employee_id') is-error @enderror"
                                required
                            >
                                <option value="">
                                    Select employee
                                </option>

                                @foreach($employees as $employee)
                                    @php
                                        $employeeName = trim(
                                            collect([
                                                $employee->first_name ?? null,
                                                $employee->middle_name ?? null,
                                                $employee->last_name ?? null,
                                            ])->filter()->implode(' ')
                                        );
                                    @endphp

                                    <option
                                        value="{{ $employee->id }}"
                                        @selected((string) old('employee_id') === (string) $employee->id)
                                    >
                                        {{ $employeeName ?: 'Employee #' . $employee->id }}

                                        @if(!empty($employee->employee_number))
                                            — {{ $employee->employee_number }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            <div class="epa-help">
                                Select the employee first. Their available assignment history will then appear below.
                            </div>

                            @error('employee_id')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- =================================================
                             EMPLOYEE ASSIGNMENT
                        ================================================== --}}
                        <div class="epa-field">
                            <label
                                for="employee_assignment_id"
                                class="epa-label"
                            >
                                Employee Assignment <span class="epa-required">*</span>
                            </label>

                            <div class="epa-assignment-select-wrap">
                                <select
                                    id="employee_assignment_id"
                                    name="employee_assignment_id"
                                    class="epa-select @error('employee_assignment_id') is-error @enderror"
                                    required
                                    disabled
                                >
                                    <option value="">
                                        Select employee first
                                    </option>

                                    @foreach($employeeAssignments as $assignment)
                                        @php
                                            $assignmentEmployeeId = (int) $assignment->employee_id;

                                            $departmentName = optional($assignment->department)->name
                                                ?: 'No department';

                                            $positionName = optional($assignment->position)->name
                                                ?: 'No position';

                                            $workLocation = $assignment->work_location
                                                ?: 'Not specified';

                                            $effectiveFrom = $assignment->effective_from
                                                ? $assignment->effective_from->format('d M Y')
                                                : '—';

                                            $effectiveTo = $assignment->effective_to
                                                ? $assignment->effective_to->format('d M Y')
                                                : 'Open-ended';

                                            $statusLabel = ucfirst($assignment->status);
                                        @endphp

                                        <option
                                            value="{{ $assignment->id }}"
                                            data-employee-id="{{ $assignmentEmployeeId }}"
                                            data-department="{{ $departmentName }}"
                                            data-position="{{ $positionName }}"
                                            data-work-location="{{ $workLocation }}"
                                            data-employment-type="{{ $assignment->employment_type ?: 'Not specified' }}"
                                            data-effective-from="{{ $effectiveFrom }}"
                                            data-effective-to="{{ $effectiveTo }}"
                                            data-status="{{ $statusLabel }}"
                                            @selected((string) old('employee_assignment_id') === (string) $assignment->id)
                                        >
                                            {{ $departmentName }} — {{ $positionName }}
                                            | {{ $effectiveFrom }} → {{ $effectiveTo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div
                                id="assignmentEmptyMessage"
                                class="epa-assignment-empty"
                            >
                                Select an employee to load their assignment history.
                            </div>

                            <div
                                id="assignmentPreview"
                                class="epa-assignment-preview"
                            >
                                <div class="epa-assignment-preview-header">
                                    <div class="epa-assignment-preview-title">
                                        Selected Assignment
                                    </div>

                                    <span
                                        id="assignmentPreviewStatus"
                                        class="epa-badge epa-badge-active"
                                    >
                                        Active
                                    </span>
                                </div>

                                <div class="epa-assignment-grid">

                                    <div class="epa-assignment-item">
                                        <div class="epa-assignment-label">
                                            Department
                                        </div>

                                        <div
                                            class="epa-assignment-value"
                                            id="assignmentPreviewDepartment"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-assignment-item">
                                        <div class="epa-assignment-label">
                                            Position
                                        </div>

                                        <div
                                            class="epa-assignment-value"
                                            id="assignmentPreviewPosition"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-assignment-item">
                                        <div class="epa-assignment-label">
                                            Work Location
                                        </div>

                                        <div
                                            class="epa-assignment-value"
                                            id="assignmentPreviewLocation"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-assignment-item">
                                        <div class="epa-assignment-label">
                                            Employment Type
                                        </div>

                                        <div
                                            class="epa-assignment-value"
                                            id="assignmentPreviewEmploymentType"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-assignment-item">
                                        <div class="epa-assignment-label">
                                            Effective From
                                        </div>

                                        <div
                                            class="epa-assignment-value"
                                            id="assignmentPreviewFrom"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-assignment-item">
                                        <div class="epa-assignment-label">
                                            Effective To
                                        </div>

                                        <div
                                            class="epa-assignment-value"
                                            id="assignmentPreviewTo"
                                        >
                                            —
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="epa-help">
                                The adjustment period must fall within the effective period of the selected employee assignment.
                            </div>

                            @error('employee_assignment_id')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- =================================================
                             PAYROLL ADJUSTMENT
                        ================================================== --}}
                        <div class="epa-field epa-field-full">
                            <label
                                for="payroll_adjustment_id"
                                class="epa-label"
                            >
                                Payroll Adjustment <span class="epa-required">*</span>
                            </label>

                            <select
                                id="payroll_adjustment_id"
                                name="payroll_adjustment_id"
                                class="epa-select @error('payroll_adjustment_id') is-error @enderror"
                                required
                            >
                                <option value="">
                                    Select payroll adjustment
                                </option>

                                @foreach($payrollAdjustments as $adjustment)
                                    <option
                                        value="{{ $adjustment->id }}"
                                        data-type="{{ $adjustment->adjustment_type }}"
                                        data-calculation="{{ $adjustment->calculation_type }}"
                                        data-default="{{ $adjustment->default_value }}"
                                        data-minimum="{{ $adjustment->minimum_value }}"
                                        data-maximum="{{ $adjustment->maximum_value }}"
                                        data-taxable="{{ $adjustment->taxable ? 'Yes' : 'No' }}"
                                        data-pensionable="{{ $adjustment->pensionable ? 'Yes' : 'No' }}"
                                        data-statutory="{{ $adjustment->statutory ? 'Yes' : 'No' }}"
                                        data-recurring="{{ $adjustment->recurring ? 'Yes' : 'No' }}"
                                        @selected((string) old('payroll_adjustment_id') === (string) $adjustment->id)
                                    >
                                        {{ $adjustment->name }}
                                        ({{ $adjustment->code }})
                                    </option>
                                @endforeach
                            </select>

                            @error('payroll_adjustment_id')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror

                            <div
                                class="epa-master-preview"
                                id="masterPreview"
                            >
                                <div
                                    class="epa-preview-name"
                                    id="previewName"
                                >
                                    Payroll Adjustment
                                </div>

                                <div class="epa-preview-grid">

                                    <div class="epa-preview-item">
                                        <div class="epa-preview-label">
                                            Type
                                        </div>

                                        <div
                                            class="epa-preview-value"
                                            id="previewType"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-preview-item">
                                        <div class="epa-preview-label">
                                            Calculation
                                        </div>

                                        <div
                                            class="epa-preview-value"
                                            id="previewCalculation"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-preview-item">
                                        <div class="epa-preview-label">
                                            Default
                                        </div>

                                        <div
                                            class="epa-preview-value"
                                            id="previewDefault"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-preview-item">
                                        <div class="epa-preview-label">
                                            Taxable
                                        </div>

                                        <div
                                            class="epa-preview-value"
                                            id="previewTaxable"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-preview-item">
                                        <div class="epa-preview-label">
                                            Pensionable
                                        </div>

                                        <div
                                            class="epa-preview-value"
                                            id="previewPensionable"
                                        >
                                            —
                                        </div>
                                    </div>

                                    <div class="epa-preview-item">
                                        <div class="epa-preview-label">
                                            Statutory
                                        </div>

                                        <div
                                            class="epa-preview-value"
                                            id="previewStatutory"
                                        >
                                            —
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- =================================================
                             PERIOD SECTION
                        ================================================== --}}
                        <div class="epa-section-divider">
                            Adjustment Period
                        </div>

                        {{-- Effective From --}}
                        <div class="epa-field">
                            <label
                                for="effective_from"
                                class="epa-label"
                            >
                                Effective From <span class="epa-required">*</span>
                            </label>

                            <input
                                type="date"
                                id="effective_from"
                                name="effective_from"
                                value="{{ old('effective_from', now()->format('Y-m-d')) }}"
                                class="epa-input @error('effective_from') is-error @enderror"
                                required
                            >

                            <div class="epa-help">
                                The date from which this employee-specific adjustment applies.
                            </div>

                            @error('effective_from')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Effective To --}}
                        <div class="epa-field">
                            <label
                                for="effective_to"
                                class="epa-label"
                            >
                                Effective To
                            </label>

                            <input
                                type="date"
                                id="effective_to"
                                name="effective_to"
                                value="{{ old('effective_to') }}"
                                class="epa-input @error('effective_to') is-error @enderror"
                            >

                            <div class="epa-help">
                                Leave blank when the adjustment has no planned end date.
                            </div>

                            @error('effective_to')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- =================================================
                             VALUE SECTION
                        ================================================== --}}
                        <div class="epa-section-divider">
                            Employee-Specific Value
                        </div>

                        <div class="epa-field epa-field-full">

                            <div class="epa-value-grid">

                                {{-- Amount --}}
                                <div
                                    id="amountField"
                                    class="epa-value-panel"
                                >
                                    <label
                                        for="amount"
                                        class="epa-label"
                                    >
                                        Amount
                                    </label>

                                    <input
                                        type="number"
                                        id="amount"
                                        name="amount"
                                        value="{{ old('amount') }}"
                                        min="0"
                                        step="0.01"
                                        class="epa-input @error('amount') is-error @enderror"
                                        placeholder="e.g. 5000.00"
                                    >

                                    <div class="epa-help">
                                        Used for fixed adjustments. Leave blank to use the master default.
                                    </div>

                                    @error('amount')
                                        <div class="epa-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Rate --}}
                                <div
                                    id="rateField"
                                    class="epa-value-panel"
                                >
                                    <label
                                        for="rate"
                                        class="epa-label"
                                    >
                                        Rate (%)
                                    </label>

                                    <input
                                        type="number"
                                        id="rate"
                                        name="rate"
                                        value="{{ old('rate') }}"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                        class="epa-input @error('rate') is-error @enderror"
                                        placeholder="e.g. 10.0000"
                                    >

                                    <div class="epa-help">
                                        Used for percentage adjustments. Leave blank to use the master default.
                                    </div>

                                    @error('rate')
                                        <div class="epa-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="epa-rule-box">
                                <div class="epa-rule-title">
                                    <svg
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 10v6"></path>
                                        <path d="M12 7h.01"></path>
                                    </svg>

                                    Master configuration remains authoritative
                                </div>

                                <p class="epa-rule-text">
                                    Taxability, pensionability, statutory treatment, adjustment type and calculation type come from the master payroll adjustment. This employee record only provides an optional employee-specific amount or rate.
                                </p>
                            </div>
                        </div>

                        {{-- =================================================
                             FREQUENCY
                        ================================================== --}}
                        <div class="epa-field">
                            <label class="epa-label">
                                Frequency
                            </label>

                            <div class="epa-check-card">
                                <div class="epa-check-row">
                                    <input
                                        type="checkbox"
                                        id="recurring"
                                        name="recurring"
                                        value="1"
                                        @checked(old('recurring', true))
                                    >

                                    <label
                                        for="recurring"
                                        class="epa-check-label"
                                    >
                                        Recurring payroll adjustment

                                        <div class="epa-check-help">
                                            Applies repeatedly in payroll periods until the effective end date.
                                        </div>
                                    </label>
                                </div>
                            </div>

                            @error('recurring')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- =================================================
                             STATUS
                        ================================================== --}}
                        <div class="epa-field">
                            <label
                                for="status"
                                class="epa-label"
                            >
                                Status <span class="epa-required">*</span>
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="epa-select @error('status') is-error @enderror"
                                required
                            >
                                <option
                                    value="active"
                                    @selected(old('status', 'active') === 'active')
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    @selected(old('status') === 'inactive')
                                >
                                    Inactive
                                </option>
                            </select>

                            <div class="epa-help">
                                Inactive records remain available for historical reference and are excluded from active payroll processing.
                            </div>

                            @error('status')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- =================================================
                             NOTES
                        ================================================== --}}
                        <div class="epa-field epa-field-full">
                            <label
                                for="notes"
                                class="epa-label"
                            >
                                Notes
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                class="epa-textarea @error('notes') is-error @enderror"
                                placeholder="Add the reason, approval reference, employee-specific instructions, or any other useful payroll notes..."
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="epa-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- =====================================================
                     FORM ACTIONS
                ====================================================== --}}
                <div class="epa-form-footer">

                    <a
                        href="{{ route('employee-payroll-adjustments.index') }}"
                        class="epa-btn epa-btn-secondary"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="epa-btn epa-btn-primary"
                    >
                        <svg
                            width="16"
                            height="16"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>

                        Save Assignment
                    </button>

                </div>
            </form>
        </div>

        {{-- =========================================================
             SIDEBAR
        ========================================================== --}}
        <aside class="epa-card epa-sidebar-card">

            {{-- Assignment Rules --}}
            <div class="epa-side-section">

                <h3 class="epa-side-title">
                    Assignment Rules
                </h3>

                <ul class="epa-side-list">
                    <li>
                        Select an employee before selecting their assignment.
                    </li>

                    <li>
                        The selected assignment provides the historical department, position and work context.
                    </li>

                    <li>
                        The adjustment dates must fall within the assignment's effective period.
                    </li>

                    <li>
                        Fixed adjustments use an amount.
                    </li>

                    <li>
                        Percentage adjustments use a rate.
                    </li>

                    <li>
                        Active adjustments for the same employee and master adjustment cannot overlap.
                    </li>
                </ul>
            </div>

            {{-- Assignment History --}}
            <div class="epa-side-section">

                <h3 class="epa-side-title">
                    Assignment History
                </h3>

                <ul class="epa-side-list">
                    <li>
                        Employee assignments preserve historical employment changes.
                    </li>

                    <li>
                        A payroll adjustment is connected to the assignment applicable when it was created.
                    </li>

                    <li>
                        Historical payroll records therefore retain their organizational context even after an employee changes department or position.
                    </li>
                </ul>
            </div>

            {{-- Payroll Treatment --}}
            <div class="epa-side-section">

                <h3 class="epa-side-title">
                    Payroll Treatment
                </h3>

                <ul class="epa-side-list">
                    <li>
                        Taxable status comes from the master adjustment.
                    </li>

                    <li>
                        Pensionable status comes from the master adjustment.
                    </li>

                    <li>
                        Statutory status comes from the master adjustment.
                    </li>

                    <li>
                        The payroll engine will use these settings during payroll calculation.
                    </li>
                </ul>
            </div>

            {{-- Safe Assignment --}}
            <div class="epa-side-section">

                <div class="epa-side-highlight">

                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="epa-badge epa-badge-active">
                            Payroll-safe
                        </span>

                        <span class="epa-side-highlight-title">
                            Assignment linked
                        </span>
                    </div>

                    <p class="epa-side-highlight-text">
                        Employee payroll adjustments remain separate from master payroll adjustment definitions while retaining a direct link to the relevant employee assignment history.
                    </p>

                </div>

            </div>

        </aside>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        /*
         * =========================================================
         * ELEMENT REFERENCES
         * =========================================================
         */

        const employeeSelect =
            document.getElementById('employee_id');

        const assignmentSelect =
            document.getElementById('employee_assignment_id');

        const assignmentEmptyMessage =
            document.getElementById('assignmentEmptyMessage');

        const assignmentPreview =
            document.getElementById('assignmentPreview');

        const assignmentPreviewDepartment =
            document.getElementById('assignmentPreviewDepartment');

        const assignmentPreviewPosition =
            document.getElementById('assignmentPreviewPosition');

        const assignmentPreviewLocation =
            document.getElementById('assignmentPreviewLocation');

        const assignmentPreviewEmploymentType =
            document.getElementById('assignmentPreviewEmploymentType');

        const assignmentPreviewFrom =
            document.getElementById('assignmentPreviewFrom');

        const assignmentPreviewTo =
            document.getElementById('assignmentPreviewTo');

        const assignmentPreviewStatus =
            document.getElementById('assignmentPreviewStatus');

        const adjustmentSelect =
            document.getElementById('payroll_adjustment_id');

        const amountField =
            document.getElementById('amountField');

        const rateField =
            document.getElementById('rateField');

        const amountInput =
            document.getElementById('amount');

        const rateInput =
            document.getElementById('rate');

        const masterPreview =
            document.getElementById('masterPreview');

        const previewName =
            document.getElementById('previewName');

        const previewType =
            document.getElementById('previewType');

        const previewCalculation =
            document.getElementById('previewCalculation');

        const previewDefault =
            document.getElementById('previewDefault');

        const previewTaxable =
            document.getElementById('previewTaxable');

        const previewPensionable =
            document.getElementById('previewPensionable');

        const previewStatutory =
            document.getElementById('previewStatutory');


        /*
         * =========================================================
         * STORE ASSIGNMENT OPTIONS
         * =========================================================
         */

        const assignmentOptions = Array.from(
            assignmentSelect.querySelectorAll(
                'option[data-employee-id]'
            )
        ).map(function (option) {

            return {
                value: option.value,
                text: option.textContent.trim(),
                employeeId: option.dataset.employeeId,

                department:
                    option.dataset.department ||
                    'No department',

                position:
                    option.dataset.position ||
                    'No position',

                workLocation:
                    option.dataset.workLocation ||
                    'Not specified',

                employmentType:
                    option.dataset.employmentType ||
                    'Not specified',

                effectiveFrom:
                    option.dataset.effectiveFrom ||
                    '—',

                effectiveTo:
                    option.dataset.effectiveTo ||
                    'Open-ended',

                status:
                    option.dataset.status ||
                    '—'
            };
        });

        const oldAssignmentId =
            @json(old('employee_assignment_id'));


        /*
         * =========================================================
         * HELPER
         * =========================================================
         */

        function displayValue(value) {
            return value || '—';
        }


        function titleCase(value) {

            if (!value) {
                return '—';
            }

            return value
                .replace(/_/g, ' ')
                .replace(/\b\w/g, function (letter) {
                    return letter.toUpperCase();
                });
        }


        /*
         * =========================================================
         * RESET ASSIGNMENT PREVIEW
         * =========================================================
         */

        function resetAssignmentPreview() {

            assignmentPreview.classList.remove(
                'is-visible'
            );

            assignmentPreviewDepartment.textContent = '—';
            assignmentPreviewPosition.textContent = '—';
            assignmentPreviewLocation.textContent = '—';
            assignmentPreviewEmploymentType.textContent = '—';
            assignmentPreviewFrom.textContent = '—';
            assignmentPreviewTo.textContent = '—';

            assignmentPreviewStatus.textContent = '—';

            assignmentPreviewStatus.className =
                'epa-badge epa-badge-warning';
        }


        /*
         * =========================================================
         * SHOW SELECTED ASSIGNMENT
         * =========================================================
         */

        function updateAssignmentPreview() {

            const selectedOption =
                assignmentSelect.options[
                    assignmentSelect.selectedIndex
                ];

            if (
                !selectedOption ||
                !selectedOption.value ||
                selectedOption.disabled
            ) {
                resetAssignmentPreview();
                return;
            }

            assignmentPreviewDepartment.textContent =
                displayValue(
                    selectedOption.dataset.department
                );

            assignmentPreviewPosition.textContent =
                displayValue(
                    selectedOption.dataset.position
                );

            assignmentPreviewLocation.textContent =
                displayValue(
                    selectedOption.dataset.workLocation
                );

            assignmentPreviewEmploymentType.textContent =
                displayValue(
                    selectedOption.dataset.employmentType
                );

            assignmentPreviewFrom.textContent =
                displayValue(
                    selectedOption.dataset.effectiveFrom
                );

            assignmentPreviewTo.textContent =
                displayValue(
                    selectedOption.dataset.effectiveTo
                );

            const status =
                selectedOption.dataset.status ||
                'Unknown';

            assignmentPreviewStatus.textContent =
                status;

            if (
                status.toLowerCase() === 'active'
            ) {
                assignmentPreviewStatus.className =
                    'epa-badge epa-badge-active';
            } else {
                assignmentPreviewStatus.className =
                    'epa-badge epa-badge-warning';
            }

            assignmentPreview.classList.add(
                'is-visible'
            );
        }


        /*
         * =========================================================
         * FILTER ASSIGNMENTS BY EMPLOYEE
         * =========================================================
         */

        function updateEmployeeAssignments() {

            const employeeId =
                employeeSelect.value;

            assignmentSelect.innerHTML = '';

            if (!employeeId) {

                assignmentSelect.disabled = true;

                const placeholder =
                    document.createElement('option');

                placeholder.value = '';
                placeholder.textContent =
                    'Select employee first';

                assignmentSelect.appendChild(
                    placeholder
                );

                assignmentEmptyMessage.style.display =
                    'block';

                assignmentEmptyMessage.textContent =
                    'Select an employee to load their assignment history.';

                resetAssignmentPreview();

                return;
            }

            const matchingAssignments =
                assignmentOptions.filter(
                    function (assignment) {

                        return String(
                            assignment.employeeId
                        ) === String(employeeId);
                    }
                );

            const placeholder =
                document.createElement('option');

            placeholder.value = '';

            if (matchingAssignments.length > 0) {

                placeholder.textContent =
                    'Select employee assignment';

            } else {

                placeholder.textContent =
                    'No assignments available';
            }

            assignmentSelect.appendChild(
                placeholder
            );


            /*
             * Rebuild matching assignment options.
             */

            matchingAssignments.forEach(
                function (assignment) {

                    const option =
                        document.createElement('option');

                    option.value =
                        assignment.value;

                    option.textContent =
                        assignment.text;

                    option.dataset.department =
                        assignment.department;

                    option.dataset.position =
                        assignment.position;

                    option.dataset.workLocation =
                        assignment.workLocation;

                    option.dataset.employmentType =
                        assignment.employmentType;

                    option.dataset.effectiveFrom =
                        assignment.effectiveFrom;

                    option.dataset.effectiveTo =
                        assignment.effectiveTo;

                    option.dataset.status =
                        assignment.status;

                    assignmentSelect.appendChild(
                        option
                    );
                }
            );


            assignmentSelect.disabled =
                matchingAssignments.length === 0;


            /*
             * Empty-state messaging.
             */

            if (matchingAssignments.length === 0) {

                assignmentEmptyMessage.style.display =
                    'block';

                assignmentEmptyMessage.textContent =
                    'This employee does not have an assignment history record. Create an employee assignment before assigning a payroll adjustment.';

            } else {

                assignmentEmptyMessage.style.display =
                    'none';


                /*
                 * Restore assignment after validation.
                 */

                if (oldAssignmentId) {

                    const matchingOldAssignment =
                        matchingAssignments.find(
                            function (assignment) {

                                return String(
                                    assignment.value
                                ) === String(
                                    oldAssignmentId
                                );
                            }
                        );

                    if (matchingOldAssignment) {

                        assignmentSelect.value =
                            matchingOldAssignment.value;
                    }
                }
            }

            updateAssignmentPreview();
        }


        /*
         * =========================================================
         * MASTER PAYROLL ADJUSTMENT
         * =========================================================
         */

        function updateAdjustmentFields() {

            const option =
                adjustmentSelect.options[
                    adjustmentSelect.selectedIndex
                ];

            if (!option || !option.value) {

                amountField.style.display = '';
                rateField.style.display = '';

                amountInput.disabled = false;
                rateInput.disabled = false;

                masterPreview.classList.remove(
                    'is-visible'
                );

                return;
            }

            const calculation =
                option.dataset.calculation || '';

            const type =
                option.dataset.type || '';

            const defaultValue =
                option.dataset.default || '0';


            /*
             * Fixed adjustment.
             */

            if (calculation === 'fixed') {

                amountField.style.display =
                    '';

                rateField.style.display =
                    'none';

                rateInput.value =
                    '';

                rateInput.disabled =
                    true;

                amountInput.disabled =
                    false;

            } else {

                /*
                 * Percentage adjustment.
                 */

                amountField.style.display =
                    'none';

                rateField.style.display =
                    '';

                amountInput.value =
                    '';

                amountInput.disabled =
                    true;

                rateInput.disabled =
                    false;
            }


            /*
             * Master configuration preview.
             */

            previewName.textContent =
                option.textContent.trim();

            previewType.textContent =
                titleCase(type);

            previewCalculation.textContent =
                titleCase(calculation);

            const numericDefault =
                Number(defaultValue);

            if (Number.isNaN(numericDefault)) {

                previewDefault.textContent =
                    '—';

            } else {

                previewDefault.textContent =
                    calculation === 'fixed'
                        ? numericDefault.toFixed(2)
                        : numericDefault.toFixed(4) + '%';
            }

            previewTaxable.textContent =
                option.dataset.taxable || 'No';

            previewPensionable.textContent =
                option.dataset.pensionable || 'No';

            previewStatutory.textContent =
                option.dataset.statutory || 'No';

            masterPreview.classList.add(
                'is-visible'
            );
        }


        /*
         * =========================================================
         * DATE LIMIT HELPER
         *
         * Server-side validation remains authoritative.
         * =========================================================
         */

        function updateAssignmentDateLimits() {

            const selectedOption =
                assignmentSelect.options[
                    assignmentSelect.selectedIndex
                ];

            if (
                !selectedOption ||
                !selectedOption.value
            ) {

                return;
            }

            /*
             * Assignment dates displayed to the user are formatted
             * server-side. We intentionally do not try to convert
             * those display values back into ISO dates here.
             *
             * The Form Requests remain authoritative for all
             * date validation.
             */
        }


        /*
         * =========================================================
         * EVENTS
         * =========================================================
         */

        employeeSelect.addEventListener(
            'change',
            function () {

                updateEmployeeAssignments();
            }
        );


        assignmentSelect.addEventListener(
            'change',
            function () {

                updateAssignmentPreview();
                updateAssignmentDateLimits();
            }
        );


        adjustmentSelect.addEventListener(
            'change',
            updateAdjustmentFields
        );


        /*
         * =========================================================
         * INITIALISE
         * =========================================================
         */

        updateEmployeeAssignments();

        updateAdjustmentFields();

        updateAssignmentPreview();


        /*
         * Restore assignment after validation if possible.
         */

        if (
            employeeSelect.value &&
            oldAssignmentId
        ) {

            const assignmentExists =
                Array.from(
                    assignmentSelect.options
                ).some(
                    function (option) {

                        return String(
                            option.value
                        ) === String(
                            oldAssignmentId
                        );
                    }
                );

            if (assignmentExists) {

                assignmentSelect.value =
                    oldAssignmentId;

                updateAssignmentPreview();
            }
        }
    });
</script>

</x-app-layout>
