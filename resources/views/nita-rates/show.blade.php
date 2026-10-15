<x-app-layout title="View NITA Rate">
<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-border: #d9e5e9;
        --kp-text: #17313b;
        --kp-muted: #6b7f87;
        --kp-success: #1f7a52;
        --kp-success-soft: #eaf7f0;
        --kp-warning: #9a6a00;
        --kp-warning-soft: #fff8e6;
        --kp-danger: #b42318;
        --kp-danger-soft: #fff1f0;
        --kp-white: #ffffff;
        --kp-shadow: 0 10px 28px rgba(13, 65, 84, 0.08);
    }

    .bf-nita-show-page {
        width: 100%;
        max-width: 100%;
        padding: 18px 20px 32px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .bf-page-header {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 20px 22px;
        margin-bottom: 18px;
        background: linear-gradient(
            135deg,
            #ffffff 0%,
            #f7fafb 58%,
            #f1f7f9 100%
        );
        border: 1px solid var(--kp-border);
        border-radius: 16px;
        box-shadow: var(--kp-shadow);
    }

    .bf-page-header::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 5px;
        background: var(--kp-primary);
    }

    .bf-header-left {
        min-width: 0;
    }

    .bf-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 8px;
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
        color: #9aabb1;
    }

    .bf-eyebrow {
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

    .bf-page-title {
        margin: 0;
        font-size: 25px;
        line-height: 1.2;
        font-weight: 800;
        color: var(--kp-text);
    }

    .bf-page-description {
        margin: 7px 0 0;
        max-width: 780px;
        color: var(--kp-muted);
        line-height: 1.55;
    }

    .bf-header-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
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
        transition: all .18s ease;
        white-space: nowrap;
    }

    .bf-btn-secondary {
        color: var(--kp-primary);
        background: #ffffff;
        border-color: var(--kp-border);
    }

    .bf-btn-secondary:hover {
        background: var(--kp-primary-soft);
        border-color: #c5d9df;
    }

    .bf-btn-primary {
        color: #ffffff;
        background: var(--kp-primary);
        border-color: var(--kp-primary);
        box-shadow: 0 6px 16px rgba(13, 65, 84, .16);
    }

    .bf-btn-primary:hover {
        background: var(--kp-primary-dark);
        border-color: var(--kp-primary-dark);
        transform: translateY(-1px);
    }

    .bf-btn-danger {
        color: var(--kp-danger);
        background: #ffffff;
        border-color: #efc9c5;
    }

    .bf-btn-danger:hover {
        background: var(--kp-danger-soft);
        border-color: #e5aaa4;
    }

    .bf-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 18px;
        align-items: start;
    }

    .bf-card {
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 15px;
        box-shadow: 0 8px 24px rgba(13, 65, 84, 0.06);
        overflow: hidden;
    }

    .bf-card + .bf-card {
        margin-top: 18px;
    }

    .bf-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 18px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfc 100%);
        border-bottom: 1px solid var(--kp-border);
    }

    .bf-card-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        border: 1px solid #d6e7ec;
    }

    .bf-card-heading {
        min-width: 0;
    }

    .bf-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: var(--kp-text);
    }

    .bf-card-subtitle {
        margin: 2px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-card-body {
        padding: 18px;
    }

    .bf-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .bf-detail-item {
        padding: 15px 16px;
        background: #ffffff;
        border-bottom: 1px solid var(--kp-border);
    }

    .bf-detail-item:nth-child(odd) {
        border-right: 1px solid var(--kp-border);
    }

    .bf-detail-item:nth-last-child(-n+2) {
        border-bottom: 0;
    }

    .bf-detail-label {
        margin-bottom: 5px;
        color: var(--kp-muted);
        font-size: 14px;
        font-weight: 700;
    }

    .bf-detail-value {
        color: var(--kp-text);
        font-size: 16px;
        font-weight: 750;
    }

    .bf-detail-value.amount {
        color: var(--kp-primary);
        font-size: 23px;
        font-weight: 900;
    }

    .bf-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 800;
    }

    .bf-status.active {
        color: var(--kp-success);
        background: var(--kp-success-soft);
        border: 1px solid #c9e7d7;
    }

    .bf-status.inactive {
        color: var(--kp-danger);
        background: var(--kp-danger-soft);
        border: 1px solid #efceca;
    }

    .bf-status i {
        font-size: 9px;
    }

    .bf-notes {
        padding: 15px 16px;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        background: #fbfdfe;
        color: #536d77;
        line-height: 1.6;
        white-space: pre-line;
    }

    .bf-info-box {
        display: flex;
        gap: 11px;
        padding: 14px;
        border: 1px solid #cfe1e7;
        border-radius: 11px;
        background: var(--kp-primary-soft);
    }

    .bf-info-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 9px;
        color: var(--kp-primary);
        background: #ffffff;
        border: 1px solid #d4e5ea;
    }

    .bf-info-content strong {
        display: block;
        margin-bottom: 3px;
        font-size: 15px;
    }

    .bf-info-content p {
        margin: 0;
        color: #536d77;
        font-size: 14px;
        line-height: 1.5;
    }

    .bf-sidebar {
        position: sticky;
        top: 18px;
    }

    .bf-rate-display {
        padding: 21px 18px;
        text-align: center;
        background: linear-gradient(
            135deg,
            #f4fafc 0%,
            #ffffff 100%
        );
        border-bottom: 1px solid var(--kp-border);
    }

    .bf-rate-label {
        color: var(--kp-muted);
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .bf-rate-value {
        margin-top: 5px;
        color: var(--kp-primary);
        font-size: 32px;
        line-height: 1.15;
        font-weight: 900;
    }

    .bf-rate-caption {
        margin-top: 5px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-sidebar-body {
        padding: 18px;
    }

    .bf-sidebar-title {
        margin: 0 0 13px;
        font-size: 16px;
        font-weight: 800;
    }

    .bf-list {
        display: grid;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .bf-list-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #536d77;
        font-size: 14px;
        line-height: 1.5;
    }

    .bf-list-icon {
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 7px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        font-size: 11px;
    }

    .bf-warning-box {
        margin-top: 18px;
        padding: 14px;
        border: 1px solid #eadcae;
        border-radius: 11px;
        background: var(--kp-warning-soft);
    }

    .bf-warning-box strong {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--kp-warning);
        font-size: 15px;
    }

    .bf-warning-box p {
        margin: 6px 0 0;
        color: #715f2d;
        font-size: 14px;
        line-height: 1.5;
    }

    .bf-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .bf-meta-item {
        padding: 12px 13px;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        background: #fbfdfe;
    }

    .bf-meta-label {
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .bf-meta-value {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 700;
    }

    .bf-action-card {
        margin-top: 18px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
        border: 1px solid var(--kp-border);
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(13, 65, 84, 0.06);
    }

    .bf-action-note {
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.45;
    }

    .bf-action-note strong {
        color: var(--kp-text);
    }

    .bf-action-buttons {
        display: flex;
        gap: 9px;
        flex-shrink: 0;
    }

    @media (max-width: 1000px) {
        .bf-main-grid {
            grid-template-columns: 1fr;
        }

        .bf-sidebar {
            position: static;
        }
    }

    @media (max-width: 720px) {
        .bf-nita-show-page {
            padding: 14px 12px 25px;
        }

        .bf-page-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 17px;
        }

        .bf-header-actions {
            width: 100%;
            flex-wrap: wrap;
        }

        .bf-header-actions .bf-btn {
            flex: 1;
        }

        .bf-details-grid,
        .bf-meta-grid {
            grid-template-columns: 1fr;
        }

        .bf-detail-item:nth-child(odd) {
            border-right: 0;
        }

        .bf-detail-item:nth-last-child(-n+2) {
            border-bottom: 1px solid var(--kp-border);
        }

        .bf-detail-item:last-child {
            border-bottom: 0;
        }

        .bf-action-card {
            align-items: stretch;
            flex-direction: column;
        }

        .bf-action-buttons {
            flex-direction: column;
        }

        .bf-action-buttons .bf-btn {
            width: 100%;
        }
    }
</style>

<div class="bf-nita-show-page">

    {{-- Page Header --}}
    <div class="bf-page-header">
        <div class="bf-header-left">

            <div class="bf-breadcrumbs">
                <a href="{{ route('nita-rates.index') }}">
                    NITA Rates
                </a>

                <span class="bf-breadcrumb-separator">/</span>

                <span>View Rate</span>
            </div>

            <div class="bf-eyebrow">
                <i class="fa-solid fa-landmark"></i>
                Statutory Compliance
            </div>

            <h1 class="bf-page-title">
                {{ $nitaRate->name }}
            </h1>

            <p class="bf-page-description">
                Review the configured NITA Industrial Training Levy rate,
                effective period and payroll treatment.
            </p>

        </div>

        <div class="bf-header-actions">

            <a
                href="{{ route('nita-rates.index') }}"
                class="bf-btn bf-btn-secondary"
            >
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <a
                href="{{ route('nita-rates.edit', $nitaRate) }}"
                class="bf-btn bf-btn-primary"
            >
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Rate
            </a>

        </div>
    </div>

    <div class="bf-main-grid">

        {{-- Main Content --}}
        <div>

            {{-- Rate Details --}}
            <div class="bf-card">

                <div class="bf-card-header">
                    <div class="bf-card-icon">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>

                    <div class="bf-card-heading">
                        <h2 class="bf-card-title">
                            Rate Details
                        </h2>

                        <p class="bf-card-subtitle">
                            Statutory levy configuration.
                        </p>
                    </div>
                </div>

                <div class="bf-card-body">

                    <div class="bf-details-grid">

                        <div class="bf-detail-item">
                            <div class="bf-detail-label">
                                Rate Name
                            </div>

                            <div class="bf-detail-value">
                                {{ $nitaRate->name }}
                            </div>
                        </div>

                        <div class="bf-detail-item">
                            <div class="bf-detail-label">
                                Status
                            </div>

                            <div class="bf-detail-value">
                                @if ($nitaRate->is_active)
                                    <span class="bf-status active">
                                        <i class="fa-solid fa-circle"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="bf-status inactive">
                                        <i class="fa-solid fa-circle"></i>
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="bf-detail-item">
                            <div class="bf-detail-label">
                                Levy Amount
                            </div>

                            <div class="bf-detail-value amount">
                                KSh {{ number_format((float) $nitaRate->levy_amount, 2) }}
                            </div>
                        </div>

                        <div class="bf-detail-item">
                            <div class="bf-detail-label">
                                Frequency
                            </div>

                            <div class="bf-detail-value">
                                Per employee / month
                            </div>
                        </div>

                        <div class="bf-detail-item">
                            <div class="bf-detail-label">
                                Effective From
                            </div>

                            <div class="bf-detail-value">
                                {{ $nitaRate->effective_from
                                    ? \Illuminate\Support\Carbon::parse($nitaRate->effective_from)->format('d M Y')
                                    : '—' }}
                            </div>
                        </div>

                        <div class="bf-detail-item">
                            <div class="bf-detail-label">
                                Effective To
                            </div>

                            <div class="bf-detail-value">
                                {{ $nitaRate->effective_to
                                    ? \Illuminate\Support\Carbon::parse($nitaRate->effective_to)->format('d M Y')
                                    : 'Present' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Payroll Treatment --}}
            <div class="bf-card">

                <div class="bf-card-header">
                    <div class="bf-card-icon">
                        <i class="fa-solid fa-calculator"></i>
                    </div>

                    <div class="bf-card-heading">
                        <h2 class="bf-card-title">
                            Payroll Treatment
                        </h2>

                        <p class="bf-card-subtitle">
                            How this NITA rate is handled during payroll processing.
                        </p>
                    </div>
                </div>

                <div class="bf-card-body">

                    <div class="bf-info-box">

                        <div class="bf-info-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>

                        <div class="bf-info-content">

                            <strong>
                                Employer-paid statutory levy
                            </strong>

                            <p>
                                NITA is calculated as a flat levy per eligible employee
                                per month. It is an employer liability and is not deducted
                                from employee gross pay, net pay or statutory deductions.
                            </p>

                        </div>

                    </div>

                    <div style="height: 14px;"></div>

                    <div class="bf-meta-grid">

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Levy Type
                            </div>

                            <div class="bf-meta-value">
                                Flat employer levy
                            </div>
                        </div>

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Employee Deduction
                            </div>

                            <div class="bf-meta-value">
                                No
                            </div>
                        </div>

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Current Rate
                            </div>

                            <div class="bf-meta-value">
                                KSh {{ number_format((float) $nitaRate->levy_amount, 2) }}
                            </div>
                        </div>

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Liability
                            </div>

                            <div class="bf-meta-value">
                                Employer
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Notes --}}
            <div class="bf-card">

                <div class="bf-card-header">
                    <div class="bf-card-icon">
                        <i class="fa-solid fa-note-sticky"></i>
                    </div>

                    <div class="bf-card-heading">
                        <h2 class="bf-card-title">
                            Notes
                        </h2>

                        <p class="bf-card-subtitle">
                            Additional information recorded against this rate.
                        </p>
                    </div>
                </div>

                <div class="bf-card-body">

                    <div class="bf-notes">
                        {{ $nitaRate->notes ?: 'No additional notes have been recorded for this NITA rate.' }}
                    </div>

                </div>
            </div>

            {{-- Record Information --}}
            <div class="bf-card">

                <div class="bf-card-header">
                    <div class="bf-card-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>

                    <div class="bf-card-heading">
                        <h2 class="bf-card-title">
                            Record Information
                        </h2>

                        <p class="bf-card-subtitle">
                            System audit information for this configuration.
                        </p>
                    </div>
                </div>

                <div class="bf-card-body">

                    <div class="bf-meta-grid">

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Rate ID
                            </div>

                            <div class="bf-meta-value">
                                #{{ $nitaRate->id }}
                            </div>
                        </div>

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Created
                            </div>

                            <div class="bf-meta-value">
                                {{ $nitaRate->created_at?->format('d M Y, H:i') ?? '—' }}
                            </div>
                        </div>

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Last Updated
                            </div>

                            <div class="bf-meta-value">
                                {{ $nitaRate->updated_at?->format('d M Y, H:i') ?? '—' }}
                            </div>
                        </div>

                        <div class="bf-meta-item">
                            <div class="bf-meta-label">
                                Configuration Status
                            </div>

                            <div class="bf-meta-value">
                                {{ $nitaRate->is_active ? 'Available for use' : 'Not currently active' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Bottom Actions --}}
            <div class="bf-action-card">

                <div class="bf-action-note">
                    <strong>
                        Need to change this configuration?
                    </strong>
                    Use Edit Rate to update the levy amount or effective dates.
                </div>

                <div class="bf-action-buttons">

                    <a
                        href="{{ route('nita-rates.index') }}"
                        class="bf-btn bf-btn-secondary"
                    >
                        <i class="fa-solid fa-list"></i>
                        All NITA Rates
                    </a>

                    <a
                        href="{{ route('nita-rates.edit', $nitaRate) }}"
                        class="bf-btn bf-btn-primary"
                    >
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit Rate
                    </a>

                </div>

            </div>

        </div>

        {{-- Sidebar --}}
        <aside class="bf-sidebar">

            {{-- Rate Summary --}}
            <div class="bf-card">

                <div class="bf-rate-display">

                    <div class="bf-rate-label">
                        Levy Rate
                    </div>

                    <div class="bf-rate-value">
                        KSh {{ number_format((float) $nitaRate->levy_amount, 2) }}
                    </div>

                    <div class="bf-rate-caption">
                        per employee / month
                    </div>

                </div>

                <div class="bf-sidebar-body">

                    <h3 class="bf-sidebar-title">
                        Configuration Summary
                    </h3>

                    <ul class="bf-list">

                        <li class="bf-list-item">
                            <span class="bf-list-icon">
                                <i class="fa-solid fa-money-bill"></i>
                            </span>

                            <span>
                                Flat levy of
                                <strong>
                                    KSh {{ number_format((float) $nitaRate->levy_amount, 2) }}
                                </strong>
                                for each eligible employee per month.
                            </span>
                        </li>

                        <li class="bf-list-item">
                            <span class="bf-list-icon">
                                <i class="fa-solid fa-building"></i>
                            </span>

                            <span>
                                Liability is borne by the employer.
                            </span>
                        </li>

                        <li class="bf-list-item">
                            <span class="bf-list-icon">
                                <i class="fa-solid fa-user-slash"></i>
                            </span>

                            <span>
                                The amount is not deducted from employee salaries.
                            </span>
                        </li>

                        <li class="bf-list-item">
                            <span class="bf-list-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </span>

                            <span>
                                Applies according to the effective dates configured above.
                            </span>
                        </li>

                    </ul>

                    <div class="bf-warning-box">

                        <strong>
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            Statutory treatment
                        </strong>

                        <p>
                            NITA should remain outside employee deductions when payroll
                            net pay is calculated.
                        </p>

                    </div>

                </div>

            </div>

        </aside>

    </div>

</div>

</x-app-layout>
