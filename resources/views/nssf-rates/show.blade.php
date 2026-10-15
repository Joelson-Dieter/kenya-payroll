<x-app-layout title="NSSF Rate Details">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1f6b83;
            --kp-border: #d7e3e7;
            --kp-border-soft: #e7eef1;
            --kp-text: #17313b;
            --kp-muted: #647b84;
            --kp-success: #18794e;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #a66300;
            --kp-warning-soft: #fff6e5;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.07);
            --kp-shadow-sm: 0 3px 12px rgba(13, 65, 84, 0.06);
        }

        .kp-nssf-show-page {
            font-size: 16px;
            color: var(--kp-text);
            max-width: 100%;
            margin: 0 auto;
        }

        .kp-nssf-show-page * {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 8px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #9aadb4;
        }

        .kp-eyebrow {
            margin: 0 0 5px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-page-description {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .14);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .kp-btn-secondary {
            background: #fff;
            color: var(--kp-primary);
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd2d9;
        }

        .kp-btn-success {
            background: var(--kp-success);
            color: #fff;
        }

        .kp-btn-success:hover {
            background: #12623f;
            color: #fff;
        }

        .kp-btn-warning {
            background: var(--kp-warning);
            color: #fff;
        }

        .kp-btn-warning:hover {
            background: #875300;
            color: #fff;
        }

        .kp-btn-danger {
            background: #fff;
            color: var(--kp-danger);
            border-color: #edc7c2;
        }

        .kp-btn-danger:hover {
            background: var(--kp-danger-soft);
            border-color: #dfaaa4;
        }

        .kp-status-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 17px;
            margin-bottom: 18px;
            border: 1px solid var(--kp-border);
            border-left: 4px solid var(--kp-primary);
            border-radius: 11px;
            background: #fff;
            box-shadow: var(--kp-shadow-sm);
        }

        .kp-status-main {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .kp-status-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-status-title {
            margin: 0;
            font-weight: 800;
            color: var(--kp-primary-dark);
        }

        .kp-status-text {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-active {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .kp-status-inactive {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        .kp-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow);
            overflow: hidden;
            margin-bottom: 18px;
        }

        .kp-card:last-child {
            margin-bottom: 0;
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 17px;
            border-bottom: 1px solid var(--kp-border-soft);
            background: linear-gradient(180deg, #fff 0%, #fbfdfe 100%);
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-card-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-card-body {
            padding: 17px;
        }

        .kp-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border-top: 1px solid var(--kp-border-soft);
            border-left: 1px solid var(--kp-border-soft);
        }

        .kp-detail-item {
            padding: 13px 14px;
            border-right: 1px solid var(--kp-border-soft);
            border-bottom: 1px solid var(--kp-border-soft);
            min-width: 0;
        }

        .kp-detail-label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-detail-value {
            display: block;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 750;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .kp-detail-value.primary {
            color: var(--kp-primary);
        }

        .kp-detail-value.muted {
            color: var(--kp-muted);
            font-weight: 600;
        }

        .kp-rate-cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .kp-rate-card {
            padding: 17px;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            background: linear-gradient(145deg, #fff 0%, #f8fbfc 100%);
        }

        .kp-rate-card.employee {
            border-top: 3px solid var(--kp-primary);
        }

        .kp-rate-card.employer {
            border-top: 3px solid var(--kp-accent);
        }

        .kp-rate-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 750;
        }

        .kp-rate-value {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 29px;
            line-height: 1;
            font-weight: 850;
        }

        .kp-rate-note {
            margin: 8px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-limit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .kp-limit-box {
            padding: 15px;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            background: #fbfdfe;
        }

        .kp-limit-box-label {
            margin: 0 0 6px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-limit-box-value {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            font-weight: 800;
        }

        .kp-limit-box small {
            display: block;
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-note-box {
            padding: 14px 15px;
            border: 1px solid var(--kp-border);
            border-left: 4px solid var(--kp-accent);
            border-radius: 9px;
            background: #fbfdfe;
            color: var(--kp-text);
            line-height: 1.6;
            white-space: pre-line;
        }

        .kp-side-card {
            position: sticky;
            top: 18px;
        }

        .kp-summary-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .kp-summary-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .kp-summary-row:first-child {
            padding-top: 0;
        }

        .kp-summary-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-summary-value {
            color: var(--kp-primary-dark);
            font-size: 14px;
            font-weight: 800;
            text-align: right;
        }

        .kp-action-stack {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .kp-action-stack .kp-btn {
            width: 100%;
        }

        .kp-help-box {
            padding: 13px 14px;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary-dark);
            font-size: 14px;
            line-height: 1.55;
        }

        .kp-help-box strong {
            display: block;
            margin-bottom: 4px;
        }

        .kp-alert {
            padding: 12px 14px;
            margin-bottom: 18px;
            border-radius: 9px;
            font-size: 14px;
            border: 1px solid transparent;
        }

        .kp-alert-success {
            color: #12623f;
            background: var(--kp-success-soft);
            border-color: #c9ead8;
        }

        .kp-alert-error {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border-color: #efc7c3;
        }

        .kp-meta-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-top: 13px;
            margin-top: 15px;
            border-top: 1px solid var(--kp-border-soft);
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-empty {
            color: var(--kp-muted);
            font-style: italic;
        }

        @media (max-width: 1050px) {
            .kp-grid {
                grid-template-columns: 1fr;
            }

            .kp-side-card {
                position: static;
            }
        }

        @media (max-width: 720px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-status-strip {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-detail-grid,
            .kp-rate-cards,
            .kp-limit-grid {
                grid-template-columns: 1fr;
            }

            .kp-card-body {
                padding: 14px;
            }

            .kp-page-title {
                font-size: 22px;
            }
        }
    </style>

    <div class="kp-nssf-show-page">

        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumbs">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <a href="{{ route('nssf-rates.index') }}">Statutory Deductions</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <a href="{{ route('nssf-rates.index') }}">NSSF Rates</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Details</span>
                </div>

                <p class="kp-eyebrow">STATUTORY DEDUCTIONS</p>
                <h1 class="kp-page-title">{{ $nssfRate->name }}</h1>
                <p class="kp-page-description">
                    Review the NSSF contribution configuration, earnings limits, rates and maximum contributions.
                </p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('nssf-rates.index') }}" class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to NSSF Rates
                </a>

                <a href="{{ route('nssf-rates.edit', $nssfRate) }}" class="kp-btn kp-btn-primary">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit Rate
                </a>
            </div>
        </div>

        <div class="kp-status-strip">
            <div class="kp-status-main">
                <div class="kp-status-icon">
                    <i class="fa-solid fa-landmark"></i>
                </div>

                <div>
                    <p class="kp-status-title">NSSF Contribution Configuration</p>
                    <p class="kp-status-text">
                        Effective from {{ $nssfRate->effective_from?->format('d M Y') ?? 'Not specified' }}.
                    </p>
                </div>
            </div>

            @if($nssfRate->isActive())
                <span class="kp-status-badge kp-status-active">
                    <i class="fa-solid fa-circle-check"></i>
                    Active
                </span>
            @else
                <span class="kp-status-badge kp-status-inactive">
                    <i class="fa-solid fa-circle-xmark"></i>
                    Inactive
                </span>
            @endif
        </div>

        <div class="kp-grid">

            <div class="kp-main-column">

                {{-- Configuration Details --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Configuration Details</h2>
                                <p class="kp-card-subtitle">Basic identification and effective period.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-detail-grid">

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">Configuration Name</span>
                                <span class="kp-detail-value primary">
                                    {{ $nssfRate->name }}
                                </span>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">Status</span>
                                <span class="kp-detail-value">
                                    @if($nssfRate->isActive())
                                        <span class="kp-status-badge kp-status-active">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="kp-status-badge kp-status-inactive">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </span>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">Effective From</span>
                                <span class="kp-detail-value">
                                    {{ $nssfRate->effective_from?->format('d M Y') ?? '—' }}
                                </span>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">Effective To</span>
                                <span class="kp-detail-value {{ !$nssfRate->effective_to ? 'muted' : '' }}">
                                    {{ $nssfRate->effective_to?->format('d M Y') ?? 'Open-ended' }}
                                </span>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">Created</span>
                                <span class="kp-detail-value">
                                    {{ $nssfRate->created_at?->format('d M Y, H:i') ?? '—' }}
                                </span>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">Last Updated</span>
                                <span class="kp-detail-value">
                                    {{ $nssfRate->updated_at?->format('d M Y, H:i') ?? '—' }}
                                </span>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Earnings Limits --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Pensionable Earnings Limits</h2>
                                <p class="kp-card-subtitle">Earnings range used by this NSSF configuration.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-limit-grid">

                            <div class="kp-limit-box">
                                <p class="kp-limit-box-label">Lower Earnings Limit</p>
                                <p class="kp-limit-box-value">
                                    KSh {{ number_format((float) $nssfRate->lower_earnings_limit, 2) }}
                                </p>
                                <small>Minimum earnings threshold used for this rate.</small>
                            </div>

                            <div class="kp-limit-box">
                                <p class="kp-limit-box-label">Upper Earnings Limit</p>
                                <p class="kp-limit-box-value">
                                    KSh {{ number_format((float) $nssfRate->upper_earnings_limit, 2) }}
                                </p>
                                <small>Maximum earnings limit covered by this configuration.</small>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Contribution Rates --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-percent"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Contribution Rates</h2>
                                <p class="kp-card-subtitle">Employee and employer NSSF contribution percentages.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-rate-cards">

                            <div class="kp-rate-card employee">
                                <div class="kp-rate-label">
                                    <i class="fa-solid fa-user"></i>
                                    Employee Contribution
                                </div>

                                <p class="kp-rate-value">
                                    {{ number_format((float) $nssfRate->employee_rate, 2) }}%
                                </p>

                                <p class="kp-rate-note">
                                    Amount deducted from the employee's payroll subject to the configured limits.
                                </p>
                            </div>

                            <div class="kp-rate-card employer">
                                <div class="kp-rate-label">
                                    <i class="fa-solid fa-building"></i>
                                    Employer Contribution
                                </div>

                                <p class="kp-rate-value">
                                    {{ number_format((float) $nssfRate->employer_rate, 2) }}%
                                </p>

                                <p class="kp-rate-note">
                                    Employer contribution recorded as an additional payroll cost.
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Maximum Contributions --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-coins"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Maximum Contributions</h2>
                                <p class="kp-card-subtitle">Configured contribution ceilings.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-limit-grid">

                            <div class="kp-limit-box">
                                <p class="kp-limit-box-label">Maximum Employee Contribution</p>

                                @if(!is_null($nssfRate->employee_max_contribution))
                                    <p class="kp-limit-box-value">
                                        KSh {{ number_format((float) $nssfRate->employee_max_contribution, 2) }}
                                    </p>
                                    <small>Maximum amount deducted from an employee.</small>
                                @else
                                    <p class="kp-limit-box-value">No limit</p>
                                    <small>No explicit employee contribution ceiling configured.</small>
                                @endif
                            </div>

                            <div class="kp-limit-box">
                                <p class="kp-limit-box-label">Maximum Employer Contribution</p>

                                @if(!is_null($nssfRate->employer_max_contribution))
                                    <p class="kp-limit-box-value">
                                        KSh {{ number_format((float) $nssfRate->employer_max_contribution, 2) }}
                                    </p>
                                    <small>Maximum employer contribution recorded.</small>
                                @else
                                    <p class="kp-limit-box-value">No limit</p>
                                    <small>No explicit employer contribution ceiling configured.</small>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-note-sticky"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Notes</h2>
                                <p class="kp-card-subtitle">Additional information attached to this configuration.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        @if(filled($nssfRate->notes))
                            <div class="kp-note-box">
                                {{ $nssfRate->notes }}
                            </div>
                        @else
                            <span class="kp-empty">No notes have been added to this NSSF configuration.</span>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Sidebar --}}
            <aside class="kp-side-column">

                <div class="kp-card kp-side-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Rate Summary</h2>
                                <p class="kp-card-subtitle">Configuration at a glance.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-summary-list">

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Employee rate</span>
                                <span class="kp-summary-value">
                                    {{ number_format((float) $nssfRate->employee_rate, 2) }}%
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Employer rate</span>
                                <span class="kp-summary-value">
                                    {{ number_format((float) $nssfRate->employer_rate, 2) }}%
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Lower limit</span>
                                <span class="kp-summary-value">
                                    KSh {{ number_format((float) $nssfRate->lower_earnings_limit, 2) }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Upper limit</span>
                                <span class="kp-summary-value">
                                    KSh {{ number_format((float) $nssfRate->upper_earnings_limit, 2) }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Employee maximum</span>
                                <span class="kp-summary-value">
                                    @if(!is_null($nssfRate->employee_max_contribution))
                                        KSh {{ number_format((float) $nssfRate->employee_max_contribution, 2) }}
                                    @else
                                        No limit
                                    @endif
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Employer maximum</span>
                                <span class="kp-summary-value">
                                    @if(!is_null($nssfRate->employer_max_contribution))
                                        KSh {{ number_format((float) $nssfRate->employer_max_contribution, 2) }}
                                    @else
                                        No limit
                                    @endif
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Effective period</span>
                                <span class="kp-summary-value">
                                    {{ $nssfRate->effective_from?->format('d M Y') ?? '—' }}
                                    <br>
                                    <span style="font-weight:600;color:var(--kp-muted);">
                                        to {{ $nssfRate->effective_to?->format('d M Y') ?? 'Open-ended' }}
                                    </span>
                                </span>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-heading">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <div>
                                <h2 class="kp-card-title">Actions</h2>
                                <p class="kp-card-subtitle">Manage this configuration.</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-action-stack">

                            <a href="{{ route('nssf-rates.edit', $nssfRate) }}"
                               class="kp-btn kp-btn-primary">
                                <i class="fa-solid fa-pen-to-square"></i>
                                Edit Configuration
                            </a>

                            @if($nssfRate->isActive())
                                <form method="POST"
                                      action="{{ route('nssf-rates.deactivate', $nssfRate) }}"
                                      onsubmit="return confirm('Deactivate this NSSF rate configuration?');">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="kp-btn kp-btn-warning">
                                        <i class="fa-solid fa-toggle-off"></i>
                                        Deactivate
                                    </button>
                                </form>
                            @else
                                <form method="POST"
                                      action="{{ route('nssf-rates.activate', $nssfRate) }}"
                                      onsubmit="return confirm('Activate this NSSF rate configuration?');">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="kp-btn kp-btn-success">
                                        <i class="fa-solid fa-toggle-on"></i>
                                        Activate
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('nssf-rates.destroy', $nssfRate) }}"
                                      onsubmit="return confirm('Delete this inactive NSSF rate configuration permanently? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="kp-btn kp-btn-danger">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete Configuration
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('nssf-rates.index') }}"
                               class="kp-btn kp-btn-secondary">
                                <i class="fa-solid fa-list"></i>
                                All NSSF Rates
                            </a>

                        </div>
                    </div>
                </div>

                <div class="kp-card">
                    <div class="kp-card-body">

                        <div class="kp-help-box">
                            <strong>
                                <i class="fa-solid fa-shield-halved"></i>
                                Payroll Safety
                            </strong>

                            Only the applicable active NSSF configuration should be used when payroll is calculated.
                            Historical configurations should be retained so previous payroll periods can continue to
                            reference the correct effective rates.
                        </div>

                        <div class="kp-meta-footer">
                            <span>Rate ID</span>
                            <strong>#{{ $nssfRate->id }}</strong>
                        </div>

                    </div>
                </div>

            </aside>

        </div>
    </div>

</x-app-layout>