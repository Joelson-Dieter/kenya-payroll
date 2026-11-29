<x-app-layout title="Housing Levy">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1f6b84;
            --kp-border: #d9e5e9;
            --kp-border-dark: #c5d6dc;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-success: #15803d;
            --kp-success-soft: #ecfdf3;
            --kp-warning: #b45309;
            --kp-warning-soft: #fff7ed;
            --kp-danger: #b91c1c;
            --kp-danger-soft: #fef2f2;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
            --kp-shadow: 0 10px 28px rgba(13, 65, 84, 0.08);
            --kp-shadow-hover: 0 14px 34px rgba(13, 65, 84, 0.13);
        }

        .kp-housing-page {
            font-size: 16px;
            color: var(--kp-text);
            max-width: 100%;
        }

        .kp-housing-page *,
        .kp-housing-page button,
        .kp-housing-page input,
        .kp-housing-page select {
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-header-left {
            min-width: 0;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 9px;
            color: var(--kp-muted);
            font-size: 14px !important;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px !important;
        }

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #9aabb2;
        }

        .kp-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: var(--kp-primary);
            font-size: 13px !important;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-eyebrow::before {
            content: "";
            width: 26px;
            height: 3px;
            border-radius: 999px;
            background: var(--kp-primary);
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 27px !important;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .kp-page-description {
            margin: 7px 0 0;
            max-width: 850px;
            color: var(--kp-muted);
            font-size: 16px !important;
            line-height: 1.55;
        }

        .kp-header-action {
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 16px !important;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .kp-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--kp-primary), var(--kp-accent));
            border-color: var(--kp-primary);
            box-shadow: 0 7px 16px rgba(13, 65, 84, 0.16);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: linear-gradient(135deg, var(--kp-primary-dark), var(--kp-primary));
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(13, 65, 84, 0.21);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border-dark);
        }

        .kp-btn-secondary:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: #b7ccd4;
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 18px;
            padding: 13px 15px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 16px !important;
            line-height: 1.5;
        }

        .kp-alert-success {
            color: #166534;
            background: var(--kp-success-soft);
            border-color: #bbf7d0;
        }

        .kp-alert-danger {
            color: #991b1b;
            background: var(--kp-danger-soft);
            border-color: #fecaca;
        }

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .kp-summary-card {
            position: relative;
            overflow: hidden;
            min-height: 108px;
            padding: 17px 18px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow);
        }

        .kp-summary-card::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-summary-card::after {
            content: "";
            position: absolute;
            right: -25px;
            bottom: -32px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--kp-primary-soft);
            opacity: .65;
        }

        .kp-summary-label {
            position: relative;
            z-index: 1;
            margin-bottom: 7px;
            color: var(--kp-muted);
            font-size: 14px !important;
            font-weight: 700;
        }

        .kp-summary-value {
            position: relative;
            z-index: 1;
            color: var(--kp-primary-dark);
            font-size: 25px !important;
            font-weight: 800;
            line-height: 1.1;
        }

        .kp-summary-subtext {
            position: relative;
            z-index: 1;
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px !important;
        }

        .kp-content-card {
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            box-shadow: var(--kp-shadow);
        }

        .kp-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 18px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(180deg, #ffffff 0%, #fbfdfe 100%);
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .kp-card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e7ec;
            border-radius: 10px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px !important;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 1180px;
            border-collapse: collapse;
        }

        .kp-table thead th {
            padding: 13px 15px;
            color: #526b75;
            background: #f7fafb;
            border-bottom: 1px solid var(--kp-border);
            font-size: 13px !important;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .035em;
            white-space: nowrap;
        }

        .kp-table tbody td {
            padding: 15px;
            color: var(--kp-text);
            border-bottom: 1px solid #edf2f4;
            font-size: 16px !important;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background .18s ease;
        }

        .kp-table tbody tr:hover {
            background: #fbfdfe;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-name {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-muted {
            color: var(--kp-muted);
        }

        .kp-date {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .kp-rate {
            color: var(--kp-primary-dark);
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-rate-secondary {
            color: var(--kp-muted);
            font-size: 14px !important;
            font-weight: 600;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 13px !important;
            font-weight: 800;
            line-height: 1;
            white-space: nowrap;
        }

        .kp-status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-active {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #bbf7d0;
        }

        .kp-status-inactive {
            color: #64748b;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            white-space: nowrap;
        }

        .kp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 76px;
            height: 36px;
            padding: 0 10px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            transition: all .18s ease;
            font-size: 14px !important;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
        }

        .kp-action i {
            font-size: 13px !important;
        }

        .kp-action:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: #b9d0d8;
            transform: translateY(-1px);
        }

        .kp-action-success {
            color: var(--kp-success);
        }

        .kp-action-success:hover {
            color: #166534;
            background: var(--kp-success-soft);
            border-color: #bbf7d0;
        }

        .kp-action-warning {
            color: var(--kp-warning);
        }

        .kp-action-warning:hover {
            color: #92400e;
            background: var(--kp-warning-soft);
            border-color: #fed7aa;
        }

        .kp-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            margin-bottom: 13px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e7ec;
            border-radius: 15px;
            font-size: 24px !important;
        }

        .kp-empty-title {
            margin: 0 0 5px;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 560px;
            margin: 0 auto 17px;
            color: var(--kp-muted);
            font-size: 16px !important;
            line-height: 1.55;
        }

        .kp-pagination {
            padding: 15px 18px;
            border-top: 1px solid var(--kp-border);
            background: #fbfdfe;
        }

        .kp-configuration-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 16px;
            padding: 13px 15px;
            color: #405a64;
            background: #f4f8fa;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            font-size: 14px !important;
            line-height: 1.5;
        }

        .kp-configuration-note i {
            margin-top: 3px;
            color: var(--kp-primary);
        }

        .kp-form-inline {
            display: inline;
        }

        @media (max-width: 1250px) {
            .kp-actions {
                justify-content: flex-start;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 1100px) {
            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-action,
            .kp-header-action .kp-btn {
                width: 100%;
            }

            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-page-title {
                font-size: 23px !important;
            }

            .kp-card-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-card-top .kp-btn {
                width: 100%;
            }

            .kp-action {
                min-width: 82px;
            }
        }
    </style>

    <div class="kp-housing-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div class="kp-header-left">
                <div class="kp-breadcrumbs">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Payroll</span>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Housing Levy</span>
                </div>

                <div class="kp-eyebrow">
                    STATUTORY DEDUCTIONS
                </div>

                <h1 class="kp-page-title">Housing Levy</h1>

                <p class="kp-page-description">
                    Configure and manage Housing Levy rates used during payroll processing.
                    Rates are effective-dated so historical payroll calculations remain tied
                    to the correct statutory configuration.
                </p>
            </div>

            <div class="kp-header-action">
                <a href="{{ route('housing-levies.create') }}" class="kp-btn kp-btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Add Housing Levy Rate
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="kp-alert kp-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="kp-alert kp-alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="kp-alert kp-alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <strong>Please review the following:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Summary --}}
        @php
            /*
             * Housing Levy payroll calculations use HousingLevyRate,
             * which stores its configurations in housing_levy_rates.
             * Do not query the old HousingLevy model/table here.
             */
            $housingLevyRateQuery = \App\Models\HousingLevyRate::query();

            $totalConfigurations = $housingLevies->total();

            $activeConfigurations = (clone $housingLevyRateQuery)
                ->where('is_active', true)
                ->count();

            $inactiveConfigurations = (clone $housingLevyRateQuery)
                ->where('is_active', false)
                ->count();

            $latestConfiguration = (clone $housingLevyRateQuery)
                ->orderByDesc('effective_from')
                ->orderByDesc('id')
                ->first();
        @endphp

        <div class="kp-summary-grid">
            <div class="kp-summary-card">
                <div class="kp-summary-label">Total Configurations</div>
                <div class="kp-summary-value">
                    {{ number_format($totalConfigurations) }}
                </div>
                <div class="kp-summary-subtext">
                    Housing Levy rate records
                </div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-label">Active Rates</div>
                <div class="kp-summary-value">
                    {{ number_format($activeConfigurations) }}
                </div>
                <div class="kp-summary-subtext">
                    Available for payroll calculations
                </div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-label">Inactive Rates</div>
                <div class="kp-summary-value">
                    {{ number_format($inactiveConfigurations) }}
                </div>
                <div class="kp-summary-subtext">
                    Retained for historical reference
                </div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-label">Latest Effective Date</div>
                <div class="kp-summary-value">
                    @if ($latestConfiguration?->effective_from)
                        {{ $latestConfiguration->effective_from->format('d M Y') }}
                    @else
                        —
                    @endif
                </div>
                <div class="kp-summary-subtext">
                    Most recent configuration
                </div>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="kp-content-card">

            <div class="kp-card-top">
                <div class="kp-card-heading">
                    <div class="kp-card-icon">
                        <i class="fa-solid fa-house-chimney"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Housing Levy Configurations
                        </h2>
                        <p class="kp-card-subtitle">
                            Employee and employer contribution rates
                        </p>
                    </div>
                </div>

                <a href="{{ route('housing-levies.create') }}" class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-plus"></i>
                    New Rate
                </a>
            </div>

            @if ($housingLevies->count())

                <div class="kp-table-wrap">
                    <table class="kp-table">
                        <thead>
                            <tr>
                                <th>Configuration</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Employee Rate</th>
                                <th>Employer Rate</th>
                                <th>Minimum</th>
                                <th>Maximum</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($housingLevies as $housingLevy)
                                <tr>
                                    <td>
                                        <div class="kp-name">
                                            {{ $housingLevy->name }}
                                        </div>

                                        @if ($housingLevy->notes)
                                            <div class="kp-rate-secondary">
                                                {{ \Illuminate\Support\Str::limit($housingLevy->notes, 55) }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="kp-date">
                                        {{ $housingLevy->effective_from
                                            ? $housingLevy->effective_from->format('d M Y')
                                            : '—' }}
                                    </td>

                                    <td class="kp-date">
                                        {{ $housingLevy->effective_to
                                            ? $housingLevy->effective_to->format('d M Y')
                                            : 'Open-ended' }}
                                    </td>

                                    <td>
                                        <div class="kp-rate">
                                            {{ number_format((float) $housingLevy->employee_rate, 4) }}%
                                        </div>
                                    </td>

                                    <td>
                                        <div class="kp-rate">
                                            {{ number_format((float) $housingLevy->employer_rate, 4) }}%
                                        </div>
                                    </td>

                                    <td>
                                        @if (!is_null($housingLevy->minimum_contribution))
                                            <span class="kp-rate">
                                                KSh {{ number_format((float) $housingLevy->minimum_contribution, 2) }}
                                            </span>
                                        @else
                                            <span class="kp-muted">No minimum</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if (!is_null($housingLevy->maximum_contribution))
                                            <span class="kp-rate">
                                                KSh {{ number_format((float) $housingLevy->maximum_contribution, 2) }}
                                            </span>
                                        @else
                                            <span class="kp-muted">No maximum</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($housingLevy->is_active)
                                            <span class="kp-status kp-status-active">
                                                Active
                                            </span>
                                        @else
                                            <span class="kp-status kp-status-inactive">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="kp-actions">

                                            {{-- View --}}
                                            <a
                                                href="{{ route('housing-levies.show', $housingLevy) }}"
                                                class="kp-action"
                                                title="View Housing Levy configuration"
                                                aria-label="View Housing Levy configuration"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                                <span>View</span>
                                            </a>

                                            {{-- Edit --}}
                                            <a
                                                href="{{ route('housing-levies.edit', $housingLevy) }}"
                                                class="kp-action"
                                                title="Edit Housing Levy configuration"
                                                aria-label="Edit Housing Levy configuration"
                                            >
                                                <i class="fa-solid fa-pen"></i>
                                                <span>Edit</span>
                                            </a>

                                            {{-- Activate / Deactivate --}}
                                            @if ($housingLevy->is_active)
                                                <form
                                                    action="{{ route('housing-levies.deactivate', $housingLevy) }}"
                                                    method="POST"
                                                    class="kp-form-inline"
                                                    onsubmit="return confirm('Are you sure you want to deactivate this Housing Levy configuration?');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action kp-action-warning"
                                                        title="Deactivate Housing Levy configuration"
                                                        aria-label="Deactivate Housing Levy configuration"
                                                    >
                                                        <i class="fa-solid fa-toggle-off"></i>
                                                        <span>Deactivate</span>
                                                    </button>
                                                </form>
                                            @else
                                                <form
                                                    action="{{ route('housing-levies.activate', $housingLevy) }}"
                                                    method="POST"
                                                    class="kp-form-inline"
                                                    onsubmit="return confirm('Activate this Housing Levy configuration?');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action kp-action-success"
                                                        title="Activate Housing Levy configuration"
                                                        aria-label="Activate Housing Levy configuration"
                                                    >
                                                        <i class="fa-solid fa-toggle-on"></i>
                                                        <span>Activate</span>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="kp-pagination">
                    {{ $housingLevies->links() }}
                </div>

            @else

                <div class="kp-empty">
                    <div class="kp-empty-icon">
                        <i class="fa-solid fa-house-chimney"></i>
                    </div>

                    <h3 class="kp-empty-title">
                        No Housing Levy configurations found
                    </h3>

                    <p class="kp-empty-text">
                        No Housing Levy rate has been configured yet. Add the applicable
                        statutory rate before processing payroll.
                    </p>

                    <a
                        href="{{ route('housing-levies.create') }}"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-plus"></i>
                        Add Housing Levy Rate
                    </a>
                </div>

            @endif
        </div>

        {{-- Configuration Note --}}
        <div class="kp-configuration-note">
            <i class="fa-solid fa-circle-info"></i>

            <div>
                <strong>Payroll configuration:</strong>
                Housing Levy rates are maintained separately from payroll processing.
                The applicable rate is selected using its effective date, allowing payroll
                calculations to use the correct configuration for the payroll period.
                Historical configurations should be retained for accurate payroll records.
            </div>
        </div>

    </div>
</x-app-layout>
