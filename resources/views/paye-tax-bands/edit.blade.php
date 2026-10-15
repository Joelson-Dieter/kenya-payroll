<x-app-layout title="Edit PAYE Tax Band">
<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-accent: #1f6b83;
        --kp-border: #d7e3e7;
        --kp-border-soft: #e7eef1;
        --kp-text: #17313b;
        --kp-muted: #667b84;
        --kp-white: #ffffff;
        --kp-success: #16734a;
        --kp-success-soft: #eaf7f0;
        --kp-warning: #9a6700;
        --kp-warning-soft: #fff8e6;
        --kp-danger: #b42318;
        --kp-danger-soft: #fff0ef;
        --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.08);
        --kp-shadow-sm: 0 4px 14px rgba(13, 65, 84, 0.07);
    }

    .ptb-page {
        width: 100%;
        padding: 12px 16px 30px;
        font-size: 16px;
        color: var(--kp-text);
    }

    .ptb-page *,
    .ptb-page *::before,
    .ptb-page *::after {
        box-sizing: border-box;
    }

    .ptb-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 16px;
    }

    .ptb-header-left {
        min-width: 0;
    }

    .ptb-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .ptb-breadcrumb a {
        color: var(--kp-primary);
        text-decoration: none;
    }

    .ptb-breadcrumb a:hover {
        text-decoration: underline;
    }

    .ptb-breadcrumb-separator {
        color: #9aacb3;
    }

    .ptb-title-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ptb-title-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--kp-white);
        background: linear-gradient(145deg, var(--kp-primary), var(--kp-accent));
        box-shadow: 0 7px 18px rgba(13, 65, 84, 0.18);
    }

    .ptb-title-icon svg {
        width: 23px;
        height: 23px;
    }

    .ptb-eyebrow {
        margin: 0 0 3px;
        color: var(--kp-primary);
        font-size: 11px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: 0.11em;
        text-transform: uppercase;
    }

    .ptb-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 24px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .ptb-description {
        margin: 5px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.5;
    }

    .ptb-header-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        padding-top: 30px;
    }

    .ptb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
    }

    .ptb-btn svg {
        width: 17px;
        height: 17px;
    }

    .ptb-btn-secondary {
        color: var(--kp-primary);
        background: var(--kp-white);
        border-color: var(--kp-border);
        box-shadow: var(--kp-shadow-sm);
    }

    .ptb-btn-secondary:hover {
        color: var(--kp-primary-dark);
        border-color: #b9ccd2;
        background: #f8fbfc;
    }

    .ptb-btn-primary {
        color: var(--kp-white);
        background: linear-gradient(135deg, var(--kp-primary), var(--kp-accent));
        border-color: var(--kp-primary);
        box-shadow: 0 7px 16px rgba(13, 65, 84, 0.18);
    }

    .ptb-btn-primary:hover {
        background: linear-gradient(135deg, var(--kp-primary-dark), var(--kp-primary));
        transform: translateY(-1px);
        box-shadow: 0 9px 19px rgba(13, 65, 84, 0.22);
    }

    .ptb-btn-danger {
        color: var(--kp-danger);
        background: var(--kp-white);
        border-color: #efc8c4;
    }

    .ptb-btn-danger:hover {
        background: var(--kp-danger-soft);
    }

    .ptb-errors {
        margin-bottom: 16px;
        padding: 13px 15px;
        border: 1px solid #f0c7c3;
        border-left: 4px solid var(--kp-danger);
        border-radius: 10px;
        background: var(--kp-danger-soft);
    }

    .ptb-errors-title {
        margin: 0 0 6px;
        color: var(--kp-danger);
        font-size: 15px;
        font-weight: 800;
    }

    .ptb-errors ul {
        margin: 0;
        padding-left: 20px;
        color: #7f211a;
        font-size: 14px;
        line-height: 1.55;
    }

    .ptb-info-banner {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border: 1px solid #cfe0e6;
        border-left: 4px solid var(--kp-primary);
        border-radius: 10px;
        background: var(--kp-primary-soft);
    }

    .ptb-info-icon {
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--kp-primary);
    }

    .ptb-info-icon svg {
        width: 19px;
        height: 19px;
    }

    .ptb-info-title {
        margin: 0 0 2px;
        color: var(--kp-primary-dark);
        font-size: 15px;
        font-weight: 800;
    }

    .ptb-info-text {
        margin: 0;
        color: #48616a;
        font-size: 14px;
        line-height: 1.5;
    }

    .ptb-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 16px;
        align-items: start;
    }

    .ptb-main {
        min-width: 0;
    }

    .ptb-sidebar {
        position: sticky;
        top: 15px;
        min-width: 0;
    }

    .ptb-card {
        position: relative;
        overflow: hidden;
        margin-bottom: 16px;
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        background: var(--kp-white);
        box-shadow: var(--kp-shadow-sm);
    }

    .ptb-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--kp-primary), var(--kp-accent));
    }

    .ptb-card::after {
        content: "";
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(13, 65, 84, 0.16), transparent);
    }

    .ptb-card-header {
        padding: 17px 18px 12px;
        border-bottom: 1px solid var(--kp-border-soft);
    }

    .ptb-card-kicker {
        margin: 0 0 3px;
        color: var(--kp-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .ptb-card-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 18px;
        font-weight: 800;
        line-height: 1.3;
    }

    .ptb-card-description {
        margin: 4px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.45;
    }

    .ptb-card-body {
        padding: 17px 18px 19px;
    }

    .ptb-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .ptb-field {
        min-width: 0;
    }

    .ptb-field-full {
        grid-column: 1 / -1;
    }

    .ptb-label {
        display: block;
        margin-bottom: 6px;
        color: var(--kp-text);
        font-size: 15px;
        font-weight: 700;
    }

    .ptb-required {
        color: var(--kp-danger);
    }

    .ptb-input {
        width: 100%;
        min-height: 43px;
        padding: 9px 12px;
        color: var(--kp-text);
        background: #fff;
        border: 1px solid #cbdbe0;
        border-radius: 8px;
        outline: none;
        font-family: inherit;
        font-size: 15px;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .ptb-input:focus {
        border-color: var(--kp-accent);
        box-shadow: 0 0 0 3px rgba(31, 107, 131, 0.11);
    }

    .ptb-input::placeholder {
        color: #9aaab0;
    }

    .ptb-input-error {
        border-color: #d97970;
    }

    .ptb-help {
        margin: 5px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.4;
    }

    .ptb-error-text {
        margin: 5px 0 0;
        color: var(--kp-danger);
        font-size: 13px;
        font-weight: 600;
    }

    .ptb-money-wrap,
    .ptb-percent-wrap {
        position: relative;
    }

    .ptb-prefix,
    .ptb-suffix {
        position: absolute;
        top: 1px;
        bottom: 1px;
        display: flex;
        align-items: center;
        color: #61767e;
        background: #f6f9fa;
        font-size: 14px;
        font-weight: 700;
        pointer-events: none;
    }

    .ptb-prefix {
        left: 1px;
        padding: 0 11px;
        border-right: 1px solid #d7e3e7;
        border-radius: 7px 0 0 7px;
    }

    .ptb-suffix {
        right: 1px;
        padding: 0 11px;
        border-left: 1px solid #d7e3e7;
        border-radius: 0 7px 7px 0;
    }

    .ptb-money-wrap .ptb-input {
        padding-left: 57px;
    }

    .ptb-percent-wrap .ptb-input {
        padding-right: 45px;
    }

    .ptb-status-box {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px 14px;
        border: 1px solid var(--kp-border);
        border-radius: 9px;
        background: #fbfcfd;
    }

    .ptb-checkbox {
        width: 19px;
        height: 19px;
        margin-top: 2px;
        flex: 0 0 19px;
        accent-color: var(--kp-primary);
        cursor: pointer;
    }

    .ptb-status-label {
        margin: 0;
        color: var(--kp-text);
        font-size: 15px;
        font-weight: 800;
    }

    .ptb-status-help {
        display: block;
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.45;
    }

    .ptb-sidebar-card {
        position: relative;
        overflow: hidden;
        margin-bottom: 16px;
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        background: var(--kp-white);
        box-shadow: var(--kp-shadow-sm);
    }

    .ptb-sidebar-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--kp-primary);
    }

    .ptb-sidebar-header {
        padding: 15px 16px 11px;
        border-bottom: 1px solid var(--kp-border-soft);
    }

    .ptb-sidebar-kicker {
        margin: 0 0 3px;
        color: var(--kp-primary);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .ptb-sidebar-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .ptb-sidebar-body {
        padding: 14px 16px 16px;
    }

    .ptb-sidebar-note {
        margin: 0;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .ptb-summary-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .ptb-summary-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 9px;
        border-bottom: 1px solid var(--kp-border-soft);
    }

    .ptb-summary-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .ptb-summary-label {
        color: var(--kp-muted);
        font-size: 13px;
    }

    .ptb-summary-value {
        color: var(--kp-text);
        font-size: 13px;
        font-weight: 800;
        text-align: right;
    }

    .ptb-status-mini {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 8px;
        border-radius: 6px;
        color: var(--kp-success);
        background: var(--kp-success-soft);
        font-size: 12px;
        font-weight: 800;
    }

    .ptb-status-mini.inactive {
        color: var(--kp-warning);
        background: var(--kp-warning-soft);
    }

    .ptb-status-mini-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .ptb-workflow {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .ptb-workflow-item {
        position: relative;
        display: flex;
        gap: 10px;
        padding-bottom: 15px;
    }

    .ptb-workflow-item:last-child {
        padding-bottom: 0;
    }

    .ptb-workflow-item:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 13px;
        top: 27px;
        bottom: 2px;
        width: 1px;
        background: #d8e4e8;
    }

    .ptb-workflow-number {
        position: relative;
        z-index: 1;
        width: 27px;
        height: 27px;
        flex: 0 0 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        border: 1px solid #cfe0e6;
        font-size: 12px;
        font-weight: 800;
    }

    .ptb-workflow-content strong {
        display: block;
        margin: 2px 0 2px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
    }

    .ptb-workflow-content span {
        display: block;
        color: var(--kp-muted);
        font-size: 12px;
        line-height: 1.4;
    }

    .ptb-reference-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ptb-reference-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 10px;
        border: 1px solid var(--kp-border-soft);
        border-radius: 8px;
        background: #fbfcfd;
    }

    .ptb-reference-range {
        color: var(--kp-text);
        font-size: 13px;
        font-weight: 700;
    }

    .ptb-reference-rate {
        flex: 0 0 auto;
        padding: 3px 7px;
        border-radius: 5px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        font-size: 12px;
        font-weight: 800;
    }

    .ptb-actions-card {
        position: sticky;
        bottom: 15px;
        padding: 14px;
        border: 1px solid #c9dbe1;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.97);
        box-shadow: 0 10px 28px rgba(13, 65, 84, 0.12);
        backdrop-filter: blur(8px);
    }

    .ptb-actions-title {
        margin: 0 0 4px;
        color: var(--kp-primary-dark);
        font-size: 15px;
        font-weight: 800;
    }

    .ptb-actions-text {
        margin: 0 0 12px;
        color: var(--kp-muted);
        font-size: 12px;
        line-height: 1.45;
    }

    .ptb-action-buttons {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .ptb-action-buttons .ptb-btn {
        width: 100%;
    }

    .ptb-date-note {
        display: flex;
        gap: 7px;
        align-items: flex-start;
        margin-top: 9px;
        padding: 9px 10px;
        border: 1px solid #e0e8eb;
        border-radius: 8px;
        background: #f8fafb;
        color: var(--kp-muted);
        font-size: 12px;
        line-height: 1.45;
    }

    .ptb-date-note svg {
        width: 15px;
        height: 15px;
        flex: 0 0 15px;
        margin-top: 1px;
        color: var(--kp-primary);
    }

    @media (max-width: 1000px) {
        .ptb-layout {
            grid-template-columns: minmax(0, 1fr) 280px;
        }
    }

    @media (max-width: 850px) {
        .ptb-layout {
            grid-template-columns: 1fr;
        }

        .ptb-sidebar {
            position: static;
        }

        .ptb-actions-card {
            position: static;
        }

        .ptb-header {
            flex-direction: column;
        }

        .ptb-header-actions {
            padding-top: 0;
            justify-content: flex-start;
        }
    }

    @media (max-width: 650px) {
        .ptb-page {
            padding: 10px 10px 24px;
        }

        .ptb-title {
            font-size: 21px;
        }

        .ptb-form-grid {
            grid-template-columns: 1fr;
        }

        .ptb-field-full {
            grid-column: auto;
        }

        .ptb-header-actions {
            width: 100%;
        }

        .ptb-header-actions .ptb-btn {
            flex: 1 1 auto;
        }

        .ptb-card-header,
        .ptb-card-body {
            padding-left: 14px;
            padding-right: 14px;
        }
    }
</style>

<div class="ptb-page">

    {{-- Page Header --}}
    <div class="ptb-header">
        <div class="ptb-header-left">

            <div class="ptb-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="ptb-breadcrumb-separator">/</span>
                <span>Statutory Deductions</span>
                <span class="ptb-breadcrumb-separator">/</span>
                <a href="{{ route('paye-tax-bands.index') }}">PAYE Tax Bands</a>
                <span class="ptb-breadcrumb-separator">/</span>
                <span>Edit Tax Band</span>
            </div>

            <div class="ptb-title-row">
                <div class="ptb-title-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v18"/>
                        <path d="M17 7.5c0-1.4-1.7-2.5-5-2.5S7 6.1 7 7.5s1.7 2.5 5 2.5 5 1.1 5 2.5-1.7 2.5-5 2.5-5-1.1-5-2.5"/>
                        <path d="M7 16.5c0 1.4 1.7 2.5 5 2.5s5 1.1 5 2.5"/>
                    </svg>
                </div>

                <div>
                    <p class="ptb-eyebrow">STATUTORY DEDUCTIONS</p>
                    <h1 class="ptb-title">Edit PAYE Tax Band</h1>
                    <p class="ptb-description">
                        Update the taxable-income range, PAYE rate, calculation order and effective period for this tax band.
                    </p>
                </div>
            </div>

        </div>

        <div class="ptb-header-actions">

            <a href="{{ route('paye-tax-bands.show', $payeTaxBand) }}" class="ptb-btn ptb-btn-secondary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                    <circle cx="12" cy="12" r="2.5"/>
                </svg>
                View Band
            </a>

            <a href="{{ route('paye-tax-bands.index') }}" class="ptb-btn ptb-btn-secondary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>
                </svg>
                Back to PAYE Bands
            </a>

        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="ptb-errors">
            <p class="ptb-errors-title">Please correct the following errors:</p>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Information Banner --}}
    <div class="ptb-info-banner">
        <div class="ptb-info-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 10v6"/>
                <path d="M12 7h.01"/>
            </svg>
        </div>

        <div>
            <p class="ptb-info-title">Updating statutory configuration</p>
            <p class="ptb-info-text">
                Changes to a PAYE band can affect future payroll calculations. Preserve historical configurations and use effective dates when implementing statutory changes.
            </p>
        </div>
    </div>

    <form
        method="POST"
        action="{{ route('paye-tax-bands.update', $payeTaxBand) }}"
        id="payeTaxBandForm"
    >
        @csrf
        @method('PUT')

        <div class="ptb-layout">

            {{-- Main Content --}}
            <div class="ptb-main">

                {{-- Tax Band Details --}}
                <section class="ptb-card">

                    <div class="ptb-card-header">
                        <p class="ptb-card-kicker">TAX BAND</p>
                        <h2 class="ptb-card-title">Tax Band Details</h2>
                        <p class="ptb-card-description">
                            Update the taxable-income range and PAYE rate for this band.
                        </p>
                    </div>

                    <div class="ptb-card-body">

                        <div class="ptb-form-grid">

                            {{-- Band Name --}}
                            <div class="ptb-field ptb-field-full">
                                <label for="name" class="ptb-label">
                                    Band Name <span class="ptb-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $payeTaxBand->name) }}"
                                    class="ptb-input @error('name') ptb-input-error @enderror"
                                    maxlength="255"
                                    required
                                >

                                <p class="ptb-help">
                                    Use a clear name that identifies the taxable income range.
                                </p>

                                @error('name')
                                    <p class="ptb-error-text">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Minimum --}}
                            <div class="ptb-field">
                                <label for="minimum_amount" class="ptb-label">
                                    Minimum Taxable Amount <span class="ptb-required">*</span>
                                </label>

                                <div class="ptb-money-wrap">
                                    <span class="ptb-prefix">KSh</span>

                                    <input
                                        type="number"
                                        id="minimum_amount"
                                        name="minimum_amount"
                                        value="{{ old('minimum_amount', $payeTaxBand->minimum_amount) }}"
                                        class="ptb-input @error('minimum_amount') ptb-input-error @enderror"
                                        min="0"
                                        step="0.01"
                                        required
                                    >
                                </div>

                                <p class="ptb-help">
                                    The lower taxable-income boundary for this band.
                                </p>

                                @error('minimum_amount')
                                    <p class="ptb-error-text">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Maximum --}}
                            <div class="ptb-field">
                                <label for="maximum_amount" class="ptb-label">
                                    Maximum Taxable Amount
                                </label>

                                <div class="ptb-money-wrap">
                                    <span class="ptb-prefix">KSh</span>

                                    <input
                                        type="number"
                                        id="maximum_amount"
                                        name="maximum_amount"
                                        value="{{ old('maximum_amount', $payeTaxBand->maximum_amount) }}"
                                        class="ptb-input @error('maximum_amount') ptb-input-error @enderror"
                                        min="0"
                                        step="0.01"
                                        placeholder="Leave blank for no upper limit"
                                    >
                                </div>

                                <p class="ptb-help">
                                    Leave blank when this is the highest band with no upper limit.
                                </p>

                                @error('maximum_amount')
                                    <p class="ptb-error-text">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Tax Rate --}}
                            <div class="ptb-field">
                                <label for="tax_rate" class="ptb-label">
                                    PAYE Tax Rate <span class="ptb-required">*</span>
                                </label>

                                <div class="ptb-percent-wrap">
                                    <input
                                        type="number"
                                        id="tax_rate"
                                        name="tax_rate"
                                        value="{{ old('tax_rate', $payeTaxBand->tax_rate) }}"
                                        class="ptb-input @error('tax_rate') ptb-input-error @enderror"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        required
                                    >

                                    <span class="ptb-suffix">%</span>
                                </div>

                                <p class="ptb-help">
                                    Statutory PAYE percentage applied to taxable income within this band.
                                </p>

                                @error('tax_rate')
                                    <p class="ptb-error-text">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Calculation Order --}}
                            <div class="ptb-field">
                                <label for="sort_order" class="ptb-label">
                                    Calculation Order <span class="ptb-required">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="sort_order"
                                    name="sort_order"
                                    value="{{ old('sort_order', $payeTaxBand->sort_order) }}"
                                    class="ptb-input @error('sort_order') ptb-input-error @enderror"
                                    min="1"
                                    step="1"
                                    required
                                >

                                <p class="ptb-help">
                                    Determines the order in which PAYE bands are evaluated.
                                </p>

                                @error('sort_order')
                                    <p class="ptb-error-text">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                    </div>
                </section>

                {{-- Effective Period --}}
                <section class="ptb-card">

                    <div class="ptb-card-header">
                        <p class="ptb-card-kicker">EFFECTIVE PERIOD</p>
                        <h2 class="ptb-card-title">PAYE Configuration Dates</h2>
                        <p class="ptb-card-description">
                            Define when this statutory configuration applies.
                        </p>
                    </div>

                    <div class="ptb-card-body">

                        <div class="ptb-form-grid">

                            {{-- Effective From --}}
                            <div class="ptb-field">
                                <label for="effective_from" class="ptb-label">
                                    Effective From <span class="ptb-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="effective_from"
                                    name="effective_from"
                                    value="{{ old('effective_from', $payeTaxBand->effective_from?->format('Y-m-d')) }}"
                                    class="ptb-input @error('effective_from') ptb-input-error @enderror"
                                    required
                                >

                                <p class="ptb-help">
                                    Date from which this PAYE band becomes applicable.
                                </p>

                                @error('effective_from')
                                    <p class="ptb-error-text">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Effective To --}}
                            <div class="ptb-field">
                                <label for="effective_to" class="ptb-label">
                                    Effective To
                                </label>

                                <input
                                    type="date"
                                    id="effective_to"
                                    name="effective_to"
                                    value="{{ old('effective_to', $payeTaxBand->effective_to?->format('Y-m-d')) }}"
                                    class="ptb-input @error('effective_to') ptb-input-error @enderror"
                                >

                                <p class="ptb-help">
                                    Leave blank if this configuration remains effective indefinitely.
                                </p>

                                @error('effective_to')
                                    <p class="ptb-error-text">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="ptb-field ptb-field-full">
                                <div class="ptb-date-note">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4l2.5 2.5"/>
                                    </svg>

                                    <span>
                                        If a statutory change replaces this configuration, retain this record for historical payroll calculations and create the replacement configuration with the appropriate effective date.
                                    </span>
                                </div>
                            </div>

                        </div>

                    </div>
                </section>

                {{-- Status --}}
                <section class="ptb-card">

                    <div class="ptb-card-header">
                        <p class="ptb-card-kicker">STATUS</p>
                        <h2 class="ptb-card-title">Activation</h2>
                        <p class="ptb-card-description">
                            Control whether this band is available to the PAYE calculation engine.
                        </p>
                    </div>

                    <div class="ptb-card-body">

                        <label class="ptb-status-box" for="is_active">

                            <input
                                type="checkbox"
                                id="is_active"
                                name="is_active"
                                value="1"
                                class="ptb-checkbox"
                                {{ old('is_active', $payeTaxBand->is_active) ? 'checked' : '' }}
                            >

                            <span>
                                <span class="ptb-status-label">
                                    Keep this PAYE tax band active
                                </span>

                                <span class="ptb-status-help">
                                    Active bands can be used by payroll calculations when the payroll date falls within their effective period.
                                    Deactivate outdated bands rather than deleting them to preserve statutory history.
                                </span>
                            </span>

                        </label>

                        @error('is_active')
                            <p class="ptb-error-text">{{ $message }}</p>
                        @enderror

                    </div>
                </section>

            </div>

            {{-- Sidebar --}}
            <aside class="ptb-sidebar">

                {{-- Current Status --}}
                <div class="ptb-sidebar-card">

                    <div class="ptb-sidebar-header">
                        <p class="ptb-sidebar-kicker">CURRENT STATUS</p>
                        <h3 class="ptb-sidebar-title">Band Status</h3>
                    </div>

                    <div class="ptb-sidebar-body">

                        <div class="ptb-summary-list">

                            <div class="ptb-summary-row">
                                <span class="ptb-summary-label">Status</span>

                                <span class="ptb-summary-value">
                                    <span class="ptb-status-mini {{ $payeTaxBand->is_active ? '' : 'inactive' }}">
                                        <span class="ptb-status-mini-dot"></span>
                                        {{ $payeTaxBand->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </span>
                            </div>

                            <div class="ptb-summary-row">
                                <span class="ptb-summary-label">Tax Rate</span>

                                <span class="ptb-summary-value">
                                    {{ number_format((float) $payeTaxBand->tax_rate, 2) }}%
                                </span>
                            </div>

                            <div class="ptb-summary-row">
                                <span class="ptb-summary-label">Calculation Order</span>

                                <span class="ptb-summary-value">
                                    #{{ $payeTaxBand->sort_order }}
                                </span>
                            </div>

                            <div class="ptb-summary-row">
                                <span class="ptb-summary-label">Effective From</span>

                                <span class="ptb-summary-value">
                                    {{ $payeTaxBand->effective_from?->format('d M Y') ?? '—' }}
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Workflow --}}
                <div class="ptb-sidebar-card">

                    <div class="ptb-sidebar-header">
                        <p class="ptb-sidebar-kicker">PAYROLL CALCULATION</p>
                        <h3 class="ptb-sidebar-title">What Happens Next?</h3>
                    </div>

                    <div class="ptb-sidebar-body">

                        <div class="ptb-workflow">

                            <div class="ptb-workflow-item">
                                <div class="ptb-workflow-number">1</div>

                                <div class="ptb-workflow-content">
                                    <strong>Changes are saved</strong>
                                    <span>The updated statutory configuration is stored.</span>
                                </div>
                            </div>

                            <div class="ptb-workflow-item">
                                <div class="ptb-workflow-number">2</div>

                                <div class="ptb-workflow-content">
                                    <strong>Effective dates are checked</strong>
                                    <span>The payroll date determines whether this band applies.</span>
                                </div>
                            </div>

                            <div class="ptb-workflow-item">
                                <div class="ptb-workflow-number">3</div>

                                <div class="ptb-workflow-content">
                                    <strong>PAYE uses the configuration</strong>
                                    <span>The applicable taxable income is processed progressively.</span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Current Reference --}}
                <div class="ptb-sidebar-card">

                    <div class="ptb-sidebar-header">
                        <p class="ptb-sidebar-kicker">CURRENT REFERENCE</p>
                        <h3 class="ptb-sidebar-title">Kenya PAYE Bands</h3>
                    </div>

                    <div class="ptb-sidebar-body">

                        <div class="ptb-reference-list">

                            <div class="ptb-reference-row">
                                <span class="ptb-reference-range">First KSh 24,000</span>
                                <span class="ptb-reference-rate">10%</span>
                            </div>

                            <div class="ptb-reference-row">
                                <span class="ptb-reference-range">Next KSh 8,333</span>
                                <span class="ptb-reference-rate">25%</span>
                            </div>

                            <div class="ptb-reference-row">
                                <span class="ptb-reference-range">Next KSh 467,667</span>
                                <span class="ptb-reference-rate">30%</span>
                            </div>

                            <div class="ptb-reference-row">
                                <span class="ptb-reference-range">Next KSh 300,000</span>
                                <span class="ptb-reference-rate">32.5%</span>
                            </div>

                            <div class="ptb-reference-row">
                                <span class="ptb-reference-range">Above KSh 800,000</span>
                                <span class="ptb-reference-rate">35%</span>
                            </div>

                        </div>

                        <p class="ptb-help" style="margin-top: 10px;">
                            Reference bands effective from 1 July 2023. Verify statutory changes before updating payroll configuration.
                        </p>

                    </div>

                </div>

                {{-- Actions --}}
                <div class="ptb-actions-card">

                    <h3 class="ptb-actions-title">Save Changes</h3>

                    <p class="ptb-actions-text">
                        Review the revised band details, effective period and activation status before saving.
                    </p>

                    <div class="ptb-action-buttons">

                        <button type="submit" class="ptb-btn ptb-btn-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M5 12.5l4 4L19 7"/>
                            </svg>
                            Update PAYE Tax Band
                        </button>

                        <a
                            href="{{ route('paye-tax-bands.show', $payeTaxBand) }}"
                            class="ptb-btn ptb-btn-secondary"
                        >
                            Cancel Changes
                        </a>

                    </div>

                </div>

            </aside>

        </div>
    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('payeTaxBandForm');
        const minimumAmount = document.getElementById('minimum_amount');
        const maximumAmount = document.getElementById('maximum_amount');
        const effectiveFrom = document.getElementById('effective_from');
        const effectiveTo = document.getElementById('effective_to');

        function validateAmounts() {
            if (!minimumAmount || !maximumAmount) {
                return true;
            }

            const minimum = parseFloat(minimumAmount.value);
            const maximum = parseFloat(maximumAmount.value);

            if (
                maximumAmount.value !== '' &&
                !Number.isNaN(minimum) &&
                !Number.isNaN(maximum) &&
                maximum < minimum
            ) {
                maximumAmount.setCustomValidity(
                    'Maximum taxable amount cannot be lower than the minimum taxable amount.'
                );

                return false;
            }

            maximumAmount.setCustomValidity('');

            return true;
        }

        function validateDates() {
            if (!effectiveFrom || !effectiveTo) {
                return true;
            }

            if (
                effectiveFrom.value &&
                effectiveTo.value &&
                effectiveTo.value < effectiveFrom.value
            ) {
                effectiveTo.setCustomValidity(
                    'Effective To cannot be earlier than Effective From.'
                );

                return false;
            }

            effectiveTo.setCustomValidity('');

            return true;
        }

        if (minimumAmount) {
            minimumAmount.addEventListener('input', validateAmounts);
        }

        if (maximumAmount) {
            maximumAmount.addEventListener('input', validateAmounts);
        }

        if (effectiveFrom) {
            effectiveFrom.addEventListener('change', function () {
                if (effectiveTo) {
                    effectiveTo.min = effectiveFrom.value || '';
                }

                validateDates();
            });
        }

        if (effectiveTo) {
            effectiveTo.addEventListener('change', validateDates);
        }

        if (effectiveFrom && effectiveTo && effectiveFrom.value) {
            effectiveTo.min = effectiveFrom.value;
        }

        if (form) {
            form.addEventListener('submit', function (event) {
                const amountsValid = validateAmounts();
                const datesValid = validateDates();

                if (!amountsValid || !datesValid) {
                    event.preventDefault();

                    if (!amountsValid && maximumAmount) {
                        maximumAmount.focus();
                    } else if (!datesValid && effectiveTo) {
                        effectiveTo.focus();
                    }
                }
            });
        }
    });
</script>

</x-app-layout>
