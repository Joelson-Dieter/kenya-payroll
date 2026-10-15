<x-app-layout title="Add NSSF Rate">
<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-accent: #1f6b83;
        --kp-success: #177245;
        --kp-success-soft: #eaf7ef;
        --kp-warning: #9a6700;
        --kp-warning-soft: #fff7df;
        --kp-danger: #b42318;
        --kp-danger-soft: #fff0ee;
        --kp-text: #17313b;
        --kp-muted: #6b7d84;
        --kp-border: #d7e3e7;
        --kp-border-soft: #e7eef1;
        --kp-white: #ffffff;
        --kp-bg: #f5f8f9;
        --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.07);
        --kp-shadow-hover: 0 12px 30px rgba(13, 65, 84, 0.12);
    }

    .kp-nssf-create-page {
        width: 100%;
        max-width: 100%;
        padding: 18px 20px 28px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .kp-page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
    }

    .kp-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 7px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-breadcrumbs a {
        color: var(--kp-primary);
        text-decoration: none;
        font-weight: 700;
    }

    .kp-breadcrumbs .separator {
        color: #a6b5ba;
    }

    .kp-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 5px;
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .kp-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 27px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .kp-subtitle {
        margin: 6px 0 0;
        max-width: 800px;
        color: var(--kp-muted);
        font-size: 15px;
        line-height: 1.5;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
        padding-top: 25px;
    }

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 15px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
        white-space: nowrap;
    }

    .kp-btn:hover {
        transform: translateY(-1px);
    }

    .kp-btn-primary {
        color: #fff;
        background: var(--kp-primary);
        box-shadow: 0 5px 14px rgba(13, 65, 84, .18);
    }

    .kp-btn-primary:hover {
        color: #fff;
        background: var(--kp-primary-dark);
    }

    .kp-btn-light {
        color: var(--kp-primary);
        background: #fff;
        border-color: var(--kp-border);
    }

    .kp-btn-light:hover {
        background: var(--kp-primary-soft);
    }

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 12px 14px;
        border: 1px solid;
        border-radius: 9px;
        font-size: 15px;
        line-height: 1.45;
    }

    .kp-alert-error {
        color: #8f1d15;
        background: var(--kp-danger-soft);
        border-color: #f0c9c4;
    }

    .kp-alert-error ul {
        margin: 5px 0 0;
        padding-left: 18px;
    }

    .kp-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 16px;
        align-items: start;
    }

    .kp-form-main {
        min-width: 0;
    }

    .kp-card {
        margin-bottom: 16px;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 13px;
        box-shadow: var(--kp-shadow);
        overflow: hidden;
    }

    .kp-card:last-child {
        margin-bottom: 0;
    }

    .kp-card-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--kp-border-soft);
    }

    .kp-card-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        border-radius: 9px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
    }

    .kp-card-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-card-description {
        margin: 2px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-card-body {
        padding: 17px;
    }

    .kp-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .kp-form-group {
        min-width: 0;
    }

    .kp-form-group.full {
        grid-column: 1 / -1;
    }

    .kp-label {
        display: block;
        margin-bottom: 6px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 700;
    }

    .kp-required {
        color: var(--kp-danger);
    }

    .kp-input,
    .kp-select,
    .kp-textarea {
        width: 100%;
        color: var(--kp-text);
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 8px;
        outline: none;
        font-size: 15px;
        transition: .18s ease;
    }

    .kp-input,
    .kp-select {
        min-height: 43px;
        padding: 9px 12px;
    }

    .kp-textarea {
        min-height: 105px;
        padding: 10px 12px;
        resize: vertical;
    }

    .kp-input:focus,
    .kp-select:focus,
    .kp-textarea:focus {
        border-color: var(--kp-accent);
        box-shadow: 0 0 0 3px rgba(31, 107, 131, .10);
    }

    .kp-input.is-invalid,
    .kp-select.is-invalid,
    .kp-textarea.is-invalid {
        border-color: var(--kp-danger);
    }

    .kp-help {
        margin-top: 5px;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.4;
    }

    .kp-error {
        margin-top: 5px;
        color: var(--kp-danger);
        font-size: 13px;
        font-weight: 600;
    }

    .kp-status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 14px;
        background: #f8fafb;
        border: 1px solid var(--kp-border-soft);
        border-radius: 9px;
    }

    .kp-status-copy strong {
        display: block;
        color: var(--kp-primary-dark);
        font-size: 15px;
    }

    .kp-status-copy span {
        display: block;
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-switch {
        position: relative;
        width: 48px;
        height: 27px;
        flex: 0 0 48px;
    }

    .kp-switch input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .kp-switch-track {
        position: absolute;
        inset: 0;
        border-radius: 999px;
        background: #b9c6ca;
        cursor: pointer;
        transition: .2s ease;
    }

    .kp-switch-track::after {
        content: "";
        position: absolute;
        width: 21px;
        height: 21px;
        top: 3px;
        left: 3px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,.15);
        transition: .2s ease;
    }

    .kp-switch input:checked + .kp-switch-track {
        background: var(--kp-primary);
    }

    .kp-switch input:checked + .kp-switch-track::after {
        transform: translateX(21px);
    }

    .kp-sidebar-card {
        position: sticky;
        top: 18px;
        padding: 17px;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 13px;
        box-shadow: var(--kp-shadow);
    }

    .kp-sidebar-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 13px;
        color: var(--kp-primary-dark);
        font-size: 16px;
        font-weight: 800;
    }

    .kp-sidebar-heading i {
        color: var(--kp-primary);
    }

    .kp-info-item {
        padding: 11px 0;
        border-bottom: 1px solid var(--kp-border-soft);
    }

    .kp-info-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .kp-info-title {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
    }

    .kp-info-title i {
        color: var(--kp-primary);
        width: 15px;
    }

    .kp-info-text {
        margin: 4px 0 0 22px;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.45;
    }

    .kp-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 16px;
    }

    @media (max-width: 1050px) {
        .kp-form-layout {
            grid-template-columns: 1fr;
        }

        .kp-sidebar-card {
            position: static;
        }
    }

    @media (max-width: 720px) {
        .kp-nssf-create-page {
            padding: 14px 12px 24px;
        }

        .kp-page-header {
            flex-direction: column;
        }

        .kp-header-actions {
            padding-top: 0;
        }

        .kp-form-grid {
            grid-template-columns: 1fr;
        }

        .kp-form-group.full {
            grid-column: auto;
        }

        .kp-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .kp-form-actions .kp-btn {
            width: 100%;
        }

        .kp-title {
            font-size: 23px;
        }
    }
</style>

<div class="kp-nssf-create-page">

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="kp-alert kp-alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>

            <div>
                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="kp-page-header">
        <div>
            <div class="kp-breadcrumbs">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="separator">/</span>
                <span>Statutory Deductions</span>
                <span class="separator">/</span>
                <a href="{{ route('nssf-rates.index') }}">NSSF Rates</a>
                <span class="separator">/</span>
                <span>Add Rate</span>
            </div>

            <div class="kp-eyebrow">
                <i class="fa-solid fa-shield-halved"></i>
                STATUTORY DEDUCTIONS
            </div>

            <h1 class="kp-title">Add NSSF Rate</h1>

            <p class="kp-subtitle">
                Create an effective-dated NSSF configuration for employee
                and employer payroll contributions.
            </p>
        </div>

        <div class="kp-header-actions">
            <a
                href="{{ route('nssf-rates.index') }}"
                class="kp-btn kp-btn-light"
            >
                <i class="fa-solid fa-arrow-left"></i>
                Back to NSSF Rates
            </a>
        </div>
    </div>

    <form
        method="POST"
        action="{{ route('nssf-rates.store') }}"
    >
        @csrf

        <div class="kp-form-layout">

            <div class="kp-form-main">

                {{-- Configuration Details --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-icon">
                            <i class="fa-solid fa-sliders"></i>
                        </div>

                        <div>
                            <h2 class="kp-card-title">
                                Configuration Details
                            </h2>

                            <p class="kp-card-description">
                                Identify the NSSF statutory configuration
                                and define when it applies.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-form-grid">

                            <div class="kp-form-group full">
                                <label for="name" class="kp-label">
                                    Configuration Name
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="kp-input @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. NSSF 2026"
                                    maxlength="255"
                                    required
                                >

                                <div class="kp-help">
                                    Use a clear name that identifies the
                                    statutory period, such as NSSF 2026.
                                </div>

                                @error('name')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-form-group">
                                <label for="effective_from" class="kp-label">
                                    Effective From
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="effective_from"
                                    id="effective_from"
                                    class="kp-input @error('effective_from') is-invalid @enderror"
                                    value="{{ old('effective_from') }}"
                                    required
                                >

                                <div class="kp-help">
                                    First date on which this configuration
                                    applies.
                                </div>

                                @error('effective_from')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-form-group">
                                <label for="effective_to" class="kp-label">
                                    Effective To
                                </label>

                                <input
                                    type="date"
                                    name="effective_to"
                                    id="effective_to"
                                    class="kp-input @error('effective_to') is-invalid @enderror"
                                    value="{{ old('effective_to') }}"
                                >

                                <div class="kp-help">
                                    Leave blank if the configuration has
                                    no planned end date.
                                </div>

                                @error('effective_to')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Earnings Limits --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-icon">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>

                        <div>
                            <h2 class="kp-card-title">
                                Pensionable Earnings Limits
                            </h2>

                            <p class="kp-card-description">
                                Define the earnings range used when
                                calculating NSSF contributions.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-form-grid">

                            <div class="kp-form-group">
                                <label
                                    for="lower_earnings_limit"
                                    class="kp-label"
                                >
                                    Lower Earnings Limit
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="lower_earnings_limit"
                                    id="lower_earnings_limit"
                                    class="kp-input @error('lower_earnings_limit') is-invalid @enderror"
                                    value="{{ old('lower_earnings_limit') }}"
                                    min="0"
                                    step="0.01"
                                    placeholder="0.00"
                                    required
                                >

                                <div class="kp-help">
                                    Minimum pensionable earnings used
                                    by this configuration.
                                </div>

                                @error('lower_earnings_limit')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-form-group">
                                <label
                                    for="upper_earnings_limit"
                                    class="kp-label"
                                >
                                    Upper Earnings Limit
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="upper_earnings_limit"
                                    id="upper_earnings_limit"
                                    class="kp-input @error('upper_earnings_limit') is-invalid @enderror"
                                    value="{{ old('upper_earnings_limit') }}"
                                    min="0"
                                    step="0.01"
                                    placeholder="0.00"
                                    required
                                >

                                <div class="kp-help">
                                    Maximum pensionable earnings subject
                                    to this configuration.
                                </div>

                                @error('upper_earnings_limit')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Contribution Rates --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-icon">
                            <i class="fa-solid fa-percent"></i>
                        </div>

                        <div>
                            <h2 class="kp-card-title">
                                Contribution Rates
                            </h2>

                            <p class="kp-card-description">
                                Enter employee and employer rates as
                                percentages.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-form-grid">

                            <div class="kp-form-group">
                                <label
                                    for="employee_rate"
                                    class="kp-label"
                                >
                                    Employee Contribution Rate
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="employee_rate"
                                    id="employee_rate"
                                    class="kp-input @error('employee_rate') is-invalid @enderror"
                                    value="{{ old('employee_rate') }}"
                                    min="0"
                                    max="100"
                                    step="0.0001"
                                    placeholder="6.0000"
                                    required
                                >

                                <div class="kp-help">
                                    Enter the employee rate as a
                                    percentage, for example 6%.
                                </div>

                                @error('employee_rate')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-form-group">
                                <label
                                    for="employer_rate"
                                    class="kp-label"
                                >
                                    Employer Contribution Rate
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="employer_rate"
                                    id="employer_rate"
                                    class="kp-input @error('employer_rate') is-invalid @enderror"
                                    value="{{ old('employer_rate') }}"
                                    min="0"
                                    max="100"
                                    step="0.0001"
                                    placeholder="6.0000"
                                    required
                                >

                                <div class="kp-help">
                                    Enter the employer rate as a
                                    percentage, for example 6%.
                                </div>

                                @error('employer_rate')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Maximum Contributions --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-icon">
                            <i class="fa-solid fa-coins"></i>
                        </div>

                        <div>
                            <h2 class="kp-card-title">
                                Maximum Contributions
                            </h2>

                            <p class="kp-card-description">
                                Optional maximum employee and employer
                                contribution amounts.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-form-grid">

                            <div class="kp-form-group">
                                <label
                                    for="employee_max_contribution"
                                    class="kp-label"
                                >
                                    Employee Maximum Contribution
                                </label>

                                <input
                                    type="number"
                                    name="employee_max_contribution"
                                    id="employee_max_contribution"
                                    class="kp-input @error('employee_max_contribution') is-invalid @enderror"
                                    value="{{ old('employee_max_contribution') }}"
                                    min="0"
                                    step="0.01"
                                    placeholder="Optional"
                                >

                                <div class="kp-help">
                                    Leave blank if no explicit maximum
                                    contribution applies.
                                </div>

                                @error('employee_max_contribution')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-form-group">
                                <label
                                    for="employer_max_contribution"
                                    class="kp-label"
                                >
                                    Employer Maximum Contribution
                                </label>

                                <input
                                    type="number"
                                    name="employer_max_contribution"
                                    id="employer_max_contribution"
                                    class="kp-input @error('employer_max_contribution') is-invalid @enderror"
                                    value="{{ old('employer_max_contribution') }}"
                                    min="0"
                                    step="0.01"
                                    placeholder="Optional"
                                >

                                <div class="kp-help">
                                    Leave blank if no explicit maximum
                                    contribution applies.
                                </div>

                                @error('employer_max_contribution')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Status and Notes --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-icon">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>

                        <div>
                            <h2 class="kp-card-title">
                                Status & Notes
                            </h2>

                            <p class="kp-card-description">
                                Control whether the configuration can be
                                used by payroll calculations.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-status-box">
                            <div class="kp-status-copy">
                                <strong>Active Configuration</strong>

                                <span>
                                    Active configurations are available
                                    to the NSSF calculation service when
                                    their effective date applies.
                                </span>
                            </div>

                            <label class="kp-switch">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    @checked(old('is_active', true))
                                >

                                <span class="kp-switch-track"></span>
                            </label>
                        </div>

                        <div style="height:15px;"></div>

                        <div class="kp-form-group">
                            <label for="notes" class="kp-label">
                                Notes
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                class="kp-textarea @error('notes') is-invalid @enderror"
                                maxlength="5000"
                                placeholder="Add any administrative or statutory notes about this configuration..."
                            >{{ old('notes') }}</textarea>

                            <div class="kp-help">
                                Optional notes for administrators and
                                future reference.
                            </div>

                            @error('notes')
                                <div class="kp-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="kp-form-actions">
                    <a
                        href="{{ route('nssf-rates.index') }}"
                        class="kp-btn kp-btn-light"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save NSSF Rate
                    </button>
                </div>

            </div>

            {{-- Sidebar --}}
            <aside class="kp-sidebar-card">

                <div class="kp-sidebar-heading">
                    <i class="fa-solid fa-circle-info"></i>
                    NSSF Configuration Guide
                </div>

                <div class="kp-info-item">
                    <div class="kp-info-title">
                        <i class="fa-solid fa-calendar-days"></i>
                        Effective Dating
                    </div>

                    <div class="kp-info-text">
                        The payroll calculation service will select the
                        configuration applicable to the payroll period.
                    </div>
                </div>

                <div class="kp-info-item">
                    <div class="kp-info-title">
                        <i class="fa-solid fa-scale-balanced"></i>
                        Earnings Limits
                    </div>

                    <div class="kp-info-text">
                        Contributions are calculated against pensionable
                        earnings within the configured limits.
                    </div>
                </div>

                <div class="kp-info-item">
                    <div class="kp-info-title">
                        <i class="fa-solid fa-user"></i>
                        Employee Rate
                    </div>

                    <div class="kp-info-text">
                        This rate determines the amount deducted from the
                        employee's payroll.
                    </div>
                </div>

                <div class="kp-info-item">
                    <div class="kp-info-title">
                        <i class="fa-solid fa-building"></i>
                        Employer Rate
                    </div>

                    <div class="kp-info-text">
                        This contribution is paid by the employer and does
                        not reduce employee net pay.
                    </div>
                </div>

                <div class="kp-info-item">
                    <div class="kp-info-title">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        Historical Rates
                    </div>

                    <div class="kp-info-text">
                        Keep previous configurations for accurate
                        historical payroll calculations and audit trails.
                    </div>
                </div>

                <div class="kp-info-item">
                    <div class="kp-info-title">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Important
                    </div>

                    <div class="kp-info-text">
                        Verify statutory limits and rates before activating
                        a configuration for live payroll processing.
                    </div>
                </div>

            </aside>

        </div>
    </form>

</div>

</x-app-layout>
