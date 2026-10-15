<x-app-layout title="SHIF Rate Details">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b6a83;
            --kp-text: #17313b;
            --kp-muted: #6b7d85;
            --kp-border: #d9e5e9;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
            --kp-success: #15803d;
            --kp-success-bg: #ecfdf3;
            --kp-warning: #b45309;
            --kp-warning-bg: #fff7ed;
            --kp-danger: #b91c1c;
            --kp-danger-bg: #fef2f2;
            --kp-shadow: 0 10px 30px rgba(13, 65, 84, 0.08);
            --kp-shadow-soft: 0 4px 16px rgba(13, 65, 84, 0.06);
        }

        .kp-shif-show-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 8px 0 30px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page-header {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 24px;
            margin-bottom: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #ffffff 0%, #f1f7f9 100%);
            border: 1px solid var(--kp-border);
            border-radius: 16px;
            box-shadow: var(--kp-shadow);
        }

        .kp-page-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 7px;
            height: 100%;
            background: linear-gradient(
                180deg,
                var(--kp-primary),
                var(--kp-accent)
            );
        }

        .kp-header-left {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .kp-header-icon {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background: linear-gradient(
                135deg,
                var(--kp-primary),
                var(--kp-accent)
            );
            border-radius: 14px;
            box-shadow: 0 8px 18px rgba(13, 65, 84, 0.20);
            font-size: 20px;
        }

        .kp-eyebrow {
            margin: 0 0 3px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 24px;
            line-height: 1.25;
            font-weight: 800;
        }

        .kp-page-description {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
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
            min-height: 42px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn-primary {
            color: #ffffff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, 0.16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #ffffff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bdd0d7;
        }

        .kp-btn-danger {
            color: var(--kp-danger);
            background: #ffffff;
            border-color: #fecaca;
        }

        .kp-btn-danger:hover {
            background: var(--kp-danger-bg);
        }

        .kp-btn-success {
            color: var(--kp-success);
            background: #ffffff;
            border-color: #bbf7d0;
        }

        .kp-btn-success:hover {
            background: var(--kp-success-bg);
        }

        .kp-btn-sm {
            min-height: 38px;
            padding: 7px 12px;
            font-size: 15px;
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 18px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-alert-success {
            color: #166534;
            background: var(--kp-success-bg);
            border-color: #bbf7d0;
        }

        .kp-alert-error {
            color: #991b1b;
            background: var(--kp-danger-bg);
            border-color: #fecaca;
        }

        .kp-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-card,
        .kp-sidebar-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 15px;
            box-shadow: var(--kp-shadow);
            overflow: hidden;
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 20px;
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #f7fafb 100%
            );
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-card-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background: var(--kp-primary);
            border-radius: 9px;
            font-size: 15px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-active {
            color: #166534;
            background: var(--kp-success-bg);
            border: 1px solid #bbf7d0;
        }

        .kp-status-inactive {
            color: #92400e;
            background: var(--kp-warning-bg);
            border: 1px solid #fed7aa;
        }

        .kp-content {
            padding: 21px;
        }

        .kp-highlight {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 19px 20px;
            margin-bottom: 18px;
            overflow: hidden;
            background: linear-gradient(
                135deg,
                var(--kp-primary),
                var(--kp-accent)
            );
            border-radius: 13px;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(13, 65, 84, 0.14);
        }

        .kp-highlight::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 130px;
            right: -35px;
            top: -55px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 50%;
        }

        .kp-highlight-label {
            margin: 0 0 4px;
            color: rgba(255,255,255,.76);
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .kp-highlight-name {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
        }

        .kp-highlight-rate {
            position: relative;
            z-index: 1;
            font-size: 31px;
            font-weight: 900;
            white-space: nowrap;
        }

        .kp-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .kp-detail-card {
            padding: 16px;
            background: #fbfcfd;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
        }

        .kp-detail-label {
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-detail-value {
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
            line-height: 1.4;
        }

        .kp-detail-value.money {
            font-variant-numeric: tabular-nums;
        }

        .kp-detail-value.normal {
            font-weight: 600;
        }

        .kp-notes {
            margin-top: 14px;
            padding: 16px;
            background: #f8fbfc;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
        }

        .kp-notes-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 8px;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-notes-content {
            margin: 0;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .kp-sidebar-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 17px;
            color: #ffffff;
            background: linear-gradient(
                135deg,
                var(--kp-primary),
                var(--kp-accent)
            );
        }

        .kp-sidebar-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.20);
            border-radius: 9px;
        }

        .kp-sidebar-title {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-sidebar-body {
            padding: 18px;
        }

        .kp-info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 0;
        }

        .kp-info-item + .kp-info-item {
            border-top: 1px solid #edf2f4;
        }

        .kp-info-icon {
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 8px;
            font-size: 13px;
        }

        .kp-info-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-info-text {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-warning {
            margin-top: 15px;
            padding: 13px;
            color: #92400e;
            background: var(--kp-warning-bg);
            border: 1px solid #fed7aa;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-warning strong {
            display: block;
            margin-bottom: 3px;
            color: #78350f;
        }

        .kp-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--kp-border);
        }

        .kp-meta-item {
            padding: 10px;
            background: #f8fafb;
            border-radius: 8px;
        }

        .kp-meta-label {
            margin-bottom: 3px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-meta-value {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-bottom-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        @media (max-width: 1050px) {
            .kp-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-card {
                order: 2;
            }
        }

        @media (max-width: 700px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: stretch;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-grid {
                grid-template-columns: 1fr;
            }

            .kp-highlight {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-highlight-rate {
                font-size: 27px;
            }

            .kp-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-bottom-actions {
                flex-direction: column;
            }

            .kp-bottom-actions .kp-btn {
                width: 100%;
            }

            .kp-content {
                padding: 16px;
            }
        }
    </style>

    <div class="kp-shif-show-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div class="kp-header-left">
                <div class="kp-header-icon">
                    <i class="fa-solid fa-hospital-user"></i>
                </div>

                <div>
                    <div class="kp-eyebrow">Statutory Deductions</div>

                    <h1 class="kp-page-title">
                        SHIF Rate Details
                    </h1>

                    <p class="kp-page-description">
                        View the complete configuration and effective period for this SHIF rate.
                    </p>
                </div>
            </div>

            <div class="kp-header-actions">
                <a
                    href="{{ route('shif.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to SHIF
                </a>

                <a
                    href="{{ route('shif.edit', $shifRate) }}"
                    class="kp-btn kp-btn-primary"
                >
                    <i class="fa-solid fa-pen"></i>
                    Edit Rate
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="kp-layout">

            {{-- Main Details --}}
            <div class="kp-main-card">

                <div class="kp-card-header">
                    <div class="kp-card-heading">
                        <div class="kp-card-icon">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>

                        <div>
                            <h2 class="kp-card-title">
                                Rate Configuration
                            </h2>

                            <p class="kp-card-subtitle">
                                Statutory SHIF contribution settings
                            </p>
                        </div>
                    </div>

                    @if($shifRate->is_active)
                        <span class="kp-status kp-status-active">
                            <i class="fa-solid fa-circle-check"></i>
                            Active
                        </span>
                    @else
                        <span class="kp-status kp-status-inactive">
                            <i class="fa-solid fa-circle-pause"></i>
                            Inactive
                        </span>
                    @endif
                </div>

                <div class="kp-content">

                    {{-- Highlight --}}
                    <div class="kp-highlight">
                        <div>
                            <p class="kp-highlight-label">
                                SHIF Configuration
                            </p>

                            <h2 class="kp-highlight-name">
                                {{ $shifRate->name }}
                            </h2>
                        </div>

                        <div class="kp-highlight-rate">
                            {{ number_format((float) $shifRate->employee_rate, 2) }}%
                        </div>
                    </div>

                    {{-- Details --}}
                    <div class="kp-grid">

                        {{-- Employee Rate --}}
                        <div class="kp-detail-card">
                            <div class="kp-detail-label">
                                Employee Rate
                            </div>

                            <div class="kp-detail-value">
                                {{ number_format((float) $shifRate->employee_rate, 2) }}%
                            </div>
                        </div>

                        {{-- Minimum Contribution --}}
                        <div class="kp-detail-card">
                            <div class="kp-detail-label">
                                Minimum Contribution
                            </div>

                            <div class="kp-detail-value money">
                                KSh
                                {{ number_format((float) ($shifRate->minimum_contribution ?? 0), 2) }}
                            </div>
                        </div>

                        {{-- Maximum Contribution --}}
                        <div class="kp-detail-card">
                            <div class="kp-detail-label">
                                Maximum Contribution
                            </div>

                            <div class="kp-detail-value money">
                                @if(!is_null($shifRate->maximum_contribution))
                                    KSh
                                    {{ number_format((float) $shifRate->maximum_contribution, 2) }}
                                @else
                                    No Limit
                                @endif
                            </div>
                        </div>

                        {{-- Effective From --}}
                        <div class="kp-detail-card">
                            <div class="kp-detail-label">
                                Effective From
                            </div>

                            <div class="kp-detail-value">
                                {{ optional($shifRate->effective_from)->format('d M Y') ?? '—' }}
                            </div>
                        </div>

                        {{-- Effective To --}}
                        <div class="kp-detail-card">
                            <div class="kp-detail-label">
                                Effective To
                            </div>

                            <div class="kp-detail-value normal">
                                @if($shifRate->effective_to)
                                    {{ $shifRate->effective_to->format('d M Y') }}
                                @else
                                    Ongoing
                                @endif
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="kp-detail-card">
                            <div class="kp-detail-label">
                                Configuration Status
                            </div>

                            <div class="kp-detail-value">
                                @if($shifRate->is_active)
                                    Active
                                @else
                                    Inactive
                                @endif
                            </div>
                        </div>

                    </div>

                    {{-- Notes --}}
                    @if($shifRate->notes)
                        <div class="kp-notes">
                            <h3 class="kp-notes-title">
                                <i class="fa-solid fa-note-sticky"></i>
                                Notes
                            </h3>

                            <p class="kp-notes-content">{{ $shifRate->notes }}</p>
                        </div>
                    @endif

                    {{-- Metadata --}}
                    <div class="kp-meta">

                        <div class="kp-meta-item">
                            <div class="kp-meta-label">
                                Created
                            </div>

                            <div class="kp-meta-value">
                                {{ optional($shifRate->created_at)->format('d M Y, H:i') ?? '—' }}
                            </div>
                        </div>

                        <div class="kp-meta-item">
                            <div class="kp-meta-label">
                                Last Updated
                            </div>

                            <div class="kp-meta-value">
                                {{ optional($shifRate->updated_at)->format('d M Y, H:i') ?? '—' }}
                            </div>
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="kp-bottom-actions">

                        @if($shifRate->is_active)

                            <form
                                method="POST"
                                action="{{ route('shif.deactivate', $shifRate) }}"
                                style="display:inline;"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-danger"
                                    onclick="return confirm('Deactivate this SHIF rate?')"
                                >
                                    <i class="fa-solid fa-toggle-off"></i>
                                    Deactivate
                                </button>
                            </form>

                        @else

                            <form
                                method="POST"
                                action="{{ route('shif.activate', $shifRate) }}"
                                style="display:inline;"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-success"
                                    onclick="return confirm('Activate this SHIF rate? Any other active SHIF rate will be deactivated.')"
                                >
                                    <i class="fa-solid fa-toggle-on"></i>
                                    Activate
                                </button>
                            </form>

                        @endif

                        <form
                            method="POST"
                            action="{{ route('shif.destroy', $shifRate) }}"
                            style="display:inline;"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="kp-btn kp-btn-danger"
                                onclick="return confirm('Delete this SHIF rate? This action cannot be undone.')"
                            >
                                <i class="fa-solid fa-trash"></i>
                                Delete
                            </button>
                        </form>

                    </div>

                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="kp-sidebar-card">

                <div class="kp-sidebar-header">
                    <div class="kp-sidebar-icon">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>

                    <h2 class="kp-sidebar-title">
                        SHIF Information
                    </h2>
                </div>

                <div class="kp-sidebar-body">

                    <div class="kp-info-item">
                        <div class="kp-info-icon">
                            <i class="fa-solid fa-calculator"></i>
                        </div>

                        <div>
                            <h3 class="kp-info-title">
                                Payroll Calculation
                            </h3>

                            <p class="kp-info-text">
                                This rate is used by the SHIF calculation service when processing payroll
                                for an applicable payroll period.
                            </p>
                        </div>
                    </div>

                    <div class="kp-info-item">
                        <div class="kp-info-icon">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>

                        <div>
                            <h3 class="kp-info-title">
                                Effective Period
                            </h3>

                            <p class="kp-info-text">
                                The payroll engine uses the rate applicable to the relevant payroll period
                                date.
                            </p>
                        </div>
                    </div>

                    <div class="kp-info-item">
                        <div class="kp-info-icon">
                            <i class="fa-solid fa-percent"></i>
                        </div>

                        <div>
                            <h3 class="kp-info-title">
                                Employee Deduction
                            </h3>

                            <p class="kp-info-text">
                                The employee rate determines the statutory SHIF deduction included in
                                the employee's payroll deductions.
                            </p>
                        </div>
                    </div>

                    <div class="kp-info-item">
                        <div class="kp-info-icon">
                            <i class="fa-solid fa-toggle-on"></i>
                        </div>

                        <div>
                            <h3 class="kp-info-title">
                                Status
                            </h3>

                            <p class="kp-info-text">
                                Only an active and applicable SHIF configuration should be used for
                                current payroll processing.
                            </p>
                        </div>
                    </div>

                    @if($shifRate->is_active)
                        <div class="kp-warning">
                            <strong>
                                <i class="fa-solid fa-circle-check"></i>
                                Currently Active
                            </strong>

                            This SHIF configuration is currently active and available to the payroll
                            calculation service.
                        </div>
                    @else
                        <div class="kp-warning">
                            <strong>
                                <i class="fa-solid fa-circle-pause"></i>
                                Currently Inactive
                            </strong>

                            This configuration will not be treated as the current active SHIF rate.
                        </div>
                    @endif

                </div>

            </aside>

        </div>

    </div>
</x-app-layout>