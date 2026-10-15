<x-app-layout title="PAYE Tax Band Details">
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

    .ptb-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .ptb-detail-item {
        min-width: 0;
        padding: 13px 14px;
        border: 1px solid var(--kp-border-soft);
        border-radius: 9px;
        background: #fbfcfd;
    }

    .ptb-detail-label {
        margin: 0 0 5px;
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .ptb-detail-value {
        margin: 0;
        color: var(--kp-text);
        font-size: 16px;
        font-weight: 800;
        line-height: 1.4;
        word-break: break-word;
    }

    .ptb-detail-value.large {
        color: var(--kp-primary-dark);
        font-size: 20px;
    }

    .ptb-detail-value.rate {
        color: var(--kp-primary);
        font-size: 22px;
    }

    .ptb-detail-full {
        grid-column: 1 / -1;
    }

    .ptb-range-box {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 12px;
        padding: 16px;
        border: 1px solid #cfe0e6;
        border-radius: 10px;
        background: var(--kp-primary-soft);
    }

    .ptb-range-item small {
        display: block;
        margin-bottom: 4px;
        color: var(--kp-muted);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .ptb-range-item strong {
        display: block;
        color: var(--kp-primary-dark);
        font-size: 19px;
        font-weight: 800;
    }

    .ptb-range-arrow {
        color: var(--kp-primary);
    }

    .ptb-range-arrow svg {
        width: 22px;
        height: 22px;
    }

    .ptb-status-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 15px;
        border: 1px solid #cbe3d5;
        border-radius: 10px;
        background: var(--kp-success-soft);
    }

    .ptb-status-banner.inactive {
        border-color: #ead8b0;
        background: var(--kp-warning-soft);
    }

    .ptb-status-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ptb-status-dot {
        width: 11px;
        height: 11px;
        flex: 0 0 11px;
        border-radius: 50%;
        background: var(--kp-success);
        box-shadow: 0 0 0 4px rgba(22, 115, 74, 0.10);
    }

    .ptb-status-banner.inactive .ptb-status-dot {
        background: var(--kp-warning);
        box-shadow: 0 0 0 4px rgba(154, 103, 0, 0.10);
    }

    .ptb-status-text strong {
        display: block;
        color: var(--kp-success);
        font-size: 15px;
        font-weight: 800;
    }

    .ptb-status-banner.inactive .ptb-status-text strong {
        color: var(--kp-warning);
    }

    .ptb-status-text span {
        display: block;
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .ptb-status-badge {
        padding: 5px 10px;
        border-radius: 6px;
        color: var(--kp-success);
        background: #dff2e7;
        font-size: 12px;
        font-weight: 800;
    }

    .ptb-status-banner.inactive .ptb-status-badge {
        color: var(--kp-warning);
        background: #f9edcd;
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

    .ptb-note {
        margin-top: 11px;
        padding: 10px 11px;
        border: 1px solid var(--kp-border-soft);
        border-radius: 8px;
        background: #f8fafb;
        color: var(--kp-muted);
        font-size: 12px;
        line-height: 1.45;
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

        .ptb-header-actions {
            width: 100%;
        }

        .ptb-header-actions .ptb-btn {
            flex: 1 1 auto;
        }

        .ptb-detail-grid {
            grid-template-columns: 1fr;
        }

        .ptb-detail-full {
            grid-column: auto;
        }

        .ptb-range-box {
            grid-template-columns: 1fr;
        }

        .ptb-range-arrow {
            display: none;
        }

        .ptb-status-banner {
            align-items: flex-start;
            flex-direction: column;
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
                <span>View Tax Band</span>
            </div>

            <div class="ptb-title-row">
                <div class="ptb-title-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v18"/>
                        <path d="M17 7.5c0-1.4-1.7-2.5-5-2.5S7 6.1 7 7.5s1.7 2.5 5 2.5 5 1.1 5 2.5-1.7 2.5-5 2.5-5-1.1-5-2.5"/>
                        <path d="M7 16.5c0 1.4 1.7 2.5 5 2.5s5-1.1 5-2.5"/>
                    </svg>
                </div>

                <div>
                    <p class="ptb-eyebrow">STATUTORY DEDUCTIONS</p>
                    <h1 class="ptb-title">{{ $payeTaxBand->name }}</h1>
                    <p class="ptb-description">
                        View the configured PAYE taxable-income range, statutory rate, effective period and activation status.
                    </p>
                </div>
            </div>

        </div>

        <div class="ptb-header-actions">

            <a href="{{ route('paye-tax-bands.index') }}" class="ptb-btn ptb-btn-secondary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>
                </svg>
                Back
            </a>

            <a href="{{ route('paye-tax-bands.edit', $payeTaxBand) }}" class="ptb-btn ptb-btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4 11.5-11.5z"/>
                </svg>
                Edit Tax Band
            </a>

        </div>
    </div>

    <div class="ptb-layout">

        {{-- Main Content --}}
        <div class="ptb-main">

            {{-- Status --}}
            <section class="ptb-card">
                <div class="ptb-card-body">

                    <div class="ptb-status-banner {{ $payeTaxBand->is_active ? '' : 'inactive' }}">

                        <div class="ptb-status-left">
                            <span class="ptb-status-dot"></span>

                            <div class="ptb-status-text">
                                <strong>
                                    {{ $payeTaxBand->is_active ? 'Active PAYE Tax Band' : 'Inactive PAYE Tax Band' }}
                                </strong>

                                <span>
                                    {{ $payeTaxBand->is_active
                                        ? 'This band is available for applicable payroll calculations.'
                                        : 'This band is currently excluded from active PAYE calculations.' }}
                                </span>
                            </div>
                        </div>

                        <span class="ptb-status-badge">
                            {{ $payeTaxBand->is_active ? 'ACTIVE' : 'INACTIVE' }}
                        </span>

                    </div>

                </div>
            </section>

            {{-- Tax Band Details --}}
            <section class="ptb-card">

                <div class="ptb-card-header">
                    <p class="ptb-card-kicker">TAX BAND</p>
                    <h2 class="ptb-card-title">Tax Band Details</h2>
                    <p class="ptb-card-description">
                        Core taxable-income thresholds and PAYE calculation settings.
                    </p>
                </div>

                <div class="ptb-card-body">

                    <div class="ptb-detail-grid">

                        <div class="ptb-detail-item ptb-detail-full">
                            <p class="ptb-detail-label">Band Name</p>
                            <p class="ptb-detail-value large">
                                {{ $payeTaxBand->name }}
                            </p>
                        </div>

                        <div class="ptb-detail-item">
                            <p class="ptb-detail-label">Minimum Taxable Amount</p>
                            <p class="ptb-detail-value">
                                KSh {{ number_format((float) $payeTaxBand->minimum_amount, 2) }}
                            </p>
                        </div>

                        <div class="ptb-detail-item">
                            <p class="ptb-detail-label">Maximum Taxable Amount</p>
                            <p class="ptb-detail-value">
                                @if (is_null($payeTaxBand->maximum_amount))
                                    No Upper Limit
                                @else
                                    KSh {{ number_format((float) $payeTaxBand->maximum_amount, 2) }}
                                @endif
                            </p>
                        </div>

                        <div class="ptb-detail-item">
                            <p class="ptb-detail-label">PAYE Tax Rate</p>
                            <p class="ptb-detail-value rate">
                                {{ number_format((float) $payeTaxBand->tax_rate, 2) }}%
                            </p>
                        </div>

                        <div class="ptb-detail-item">
                            <p class="ptb-detail-label">Calculation Order</p>
                            <p class="ptb-detail-value">
                                #{{ $payeTaxBand->sort_order }}
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            {{-- Income Range --}}
            <section class="ptb-card">

                <div class="ptb-card-header">
                    <p class="ptb-card-kicker">TAXABLE RANGE</p>
                    <h2 class="ptb-card-title">Income Range</h2>
                    <p class="ptb-card-description">
                        The taxable-income boundaries configured for this PAYE band.
                    </p>
                </div>

                <div class="ptb-card-body">

                    <div class="ptb-range-box">

                        <div class="ptb-range-item">
                            <small>Minimum</small>
                            <strong>
                                KSh {{ number_format((float) $payeTaxBand->minimum_amount, 2) }}
                            </strong>
                        </div>

                        <div class="ptb-range-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M5 12h14"/>
                                <path d="M13 6l6 6-6 6"/>
                            </svg>
                        </div>

                        <div class="ptb-range-item">
                            <small>Maximum</small>
                            <strong>
                                @if (is_null($payeTaxBand->maximum_amount))
                                    No Upper Limit
                                @else
                                    KSh {{ number_format((float) $payeTaxBand->maximum_amount, 2) }}
                                @endif
                            </strong>
                        </div>

                    </div>

                    <div class="ptb-note">
                        PAYE is calculated progressively across applicable tax bands. The calculation order determines the sequence in which bands are evaluated.
                    </div>

                </div>
            </section>

            {{-- Effective Period --}}
            <section class="ptb-card">

                <div class="ptb-card-header">
                    <p class="ptb-card-kicker">EFFECTIVE PERIOD</p>
                    <h2 class="ptb-card-title">PAYE Configuration Dates</h2>
                    <p class="ptb-card-description">
                        The period during which this statutory configuration applies.
                    </p>
                </div>

                <div class="ptb-card-body">

                    <div class="ptb-detail-grid">

                        <div class="ptb-detail-item">
                            <p class="ptb-detail-label">Effective From</p>
                            <p class="ptb-detail-value">
                                {{ $payeTaxBand->effective_from?->format('d M Y') ?? '—' }}
                            </p>
                        </div>

                        <div class="ptb-detail-item">
                            <p class="ptb-detail-label">Effective To</p>
                            <p class="ptb-detail-value">
                                {{ $payeTaxBand->effective_to?->format('d M Y') ?? 'No End Date' }}
                            </p>
                        </div>

                    </div>

                    <div class="ptb-note">
                        Historical PAYE configurations should normally be retained so that previous payroll periods can continue to reference the correct statutory rates.
                    </div>

                </div>
            </section>

        </div>

        {{-- Sidebar --}}
        <aside class="ptb-sidebar">

            {{-- Summary --}}
            <div class="ptb-sidebar-card">

                <div class="ptb-sidebar-header">
                    <p class="ptb-sidebar-kicker">BAND SUMMARY</p>
                    <h3 class="ptb-sidebar-title">Configuration</h3>
                </div>

                <div class="ptb-sidebar-body">

                    <div class="ptb-summary-list">

                        <div class="ptb-summary-row">
                            <span class="ptb-summary-label">Status</span>
                            <span class="ptb-summary-value">
                                {{ $payeTaxBand->is_active ? 'Active' : 'Inactive' }}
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

                        <div class="ptb-summary-row">
                            <span class="ptb-summary-label">Effective To</span>
                            <span class="ptb-summary-value">
                                {{ $payeTaxBand->effective_to?->format('d M Y') ?? 'Open Ended' }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Workflow --}}
            <div class="ptb-sidebar-card">

                <div class="ptb-sidebar-header">
                    <p class="ptb-sidebar-kicker">PAYROLL CALCULATION</p>
                    <h3 class="ptb-sidebar-title">How It Is Used</h3>
                </div>

                <div class="ptb-sidebar-body">

                    <div class="ptb-workflow">

                        <div class="ptb-workflow-item">
                            <div class="ptb-workflow-number">1</div>
                            <div class="ptb-workflow-content">
                                <strong>Payroll date is checked</strong>
                                <span>The system determines which PAYE configuration is effective.</span>
                            </div>
                        </div>

                        <div class="ptb-workflow-item">
                            <div class="ptb-workflow-number">2</div>
                            <div class="ptb-workflow-content">
                                <strong>Taxable income is evaluated</strong>
                                <span>The employee's taxable income is processed against the applicable bands.</span>
                            </div>
                        </div>

                        <div class="ptb-workflow-item">
                            <div class="ptb-workflow-number">3</div>
                            <div class="ptb-workflow-content">
                                <strong>PAYE is calculated progressively</strong>
                                <span>The applicable rate is applied to income falling within this band.</span>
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

                    <p class="ptb-note">
                        Reference bands effective from 1 July 2023. Always verify statutory changes before updating payroll configuration.
                    </p>

                </div>

            </div>

            {{-- Actions --}}
            <div class="ptb-actions-card">

                <h3 class="ptb-actions-title">Tax Band Actions</h3>

                <p class="ptb-actions-text">
                    Update the configuration when statutory thresholds or rates change. Preserve historical configurations where required.
                </p>

                <div class="ptb-action-buttons">

                    <a href="{{ route('paye-tax-bands.edit', $payeTaxBand) }}" class="ptb-btn ptb-btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4 11.5-11.5z"/>
                        </svg>
                        Edit Tax Band
                    </a>

                    @if ($payeTaxBand->is_active)
                        <form
                            method="POST"
                            action="{{ route('paye-tax-bands.deactivate', $payeTaxBand) }}"
                            onsubmit="return confirm('Are you sure you want to deactivate this PAYE tax band?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="ptb-btn ptb-btn-danger">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8 12h8"/>
                                </svg>
                                Deactivate Band
                            </button>
                        </form>
                    @else
                        <form
                            method="POST"
                            action="{{ route('paye-tax-bands.activate', $payeTaxBand) }}"
                            onsubmit="return confirm('Are you sure you want to activate this PAYE tax band?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="ptb-btn ptb-btn-primary">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8 12l2.5 2.5L16 9"/>
                                </svg>
                                Activate Band
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('paye-tax-bands.index') }}" class="ptb-btn ptb-btn-secondary">
                        Back to PAYE Bands
                    </a>

                </div>

            </div>

        </aside>

    </div>

</div>

</x-app-layout>
