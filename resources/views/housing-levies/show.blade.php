<x-app-layout title="Housing Levy Rate Details">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #243746;
            --kp-muted: #6b7c86;
            --kp-success: #177245;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #a52a2a;
            --kp-danger-soft: #fceeee;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, .08);
            --kp-shadow-hover: 0 12px 30px rgba(13, 65, 84, .13);
        }

        .kp-housing-show-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 30px;
            font-size: 16px;
            color: var(--kp-text);
        }

        .kp-housing-show-page *,
        .kp-housing-show-page *::before,
        .kp-housing-show-page *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .kp-breadcrumb a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #aab8be;
        }

        .kp-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 4px;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-eyebrow i {
            font-size: 13px;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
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
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 14px;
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
            background: linear-gradient(135deg, var(--kp-primary), var(--kp-primary-dark));
            border-color: var(--kp-primary);
            box-shadow: 0 5px 14px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            box-shadow: 0 8px 18px rgba(13, 65, 84, .22);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #b9d0d8;
        }

        .kp-btn-danger {
            color: var(--kp-danger);
            background: #fff;
            border-color: #e9caca;
        }

        .kp-btn-danger:hover {
            background: var(--kp-danger-soft);
        }

        .kp-show-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, 360px);
            gap: 14px;
            width: 100%;
            align-items: start;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 14px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #2b7187,
                var(--kp-primary)
            );
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 17px 12px;
            border-bottom: 1px solid #edf2f4;
        }

        .kp-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .kp-card-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d4e5ea;
        }

        .kp-card-icon i {
            font-size: 15px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-card-body {
            padding: 17px;
        }

        .kp-status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-active {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #cce9d9;
        }

        .kp-status-inactive {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border: 1px solid #eccaca;
        }

        .kp-status-pending {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
            border: 1px solid #f0dfae;
        }

        .kp-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kp-detail-item {
            min-width: 0;
            padding: 13px 14px;
            border: 1px solid #e5edef;
            border-radius: 9px;
            background: #fbfdfe;
        }

        .kp-detail-item.full {
            grid-column: 1 / -1;
        }

        .kp-detail-label {
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .045em;
        }

        .kp-detail-value {
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
            word-break: break-word;
        }

        .kp-detail-value.primary {
            color: var(--kp-primary);
        }

        .kp-detail-value.muted {
            color: var(--kp-muted);
            font-weight: 500;
        }

        .kp-rate-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kp-rate-box {
            position: relative;
            padding: 16px;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            background: linear-gradient(145deg, #ffffff, #f7fbfc);
            box-shadow: 0 4px 12px rgba(13, 65, 84, .05);
        }

        .kp-rate-box.employee {
            border-left: 4px solid var(--kp-primary);
        }

        .kp-rate-box.employer {
            border-left: 4px solid #2b7187;
        }

        .kp-rate-label {
            margin-bottom: 7px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .kp-rate-value {
            color: var(--kp-primary-dark);
            font-size: 27px;
            font-weight: 800;
            line-height: 1.1;
        }

        .kp-rate-note {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-money-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kp-money-box {
            padding: 14px;
            border: 1px solid #e5edef;
            border-radius: 9px;
            background: #fbfdfe;
        }

        .kp-money-label {
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .kp-money-value {
            color: var(--kp-primary-dark);
            font-size: 19px;
            font-weight: 800;
        }

        .kp-notes {
            margin: 0;
            padding: 14px;
            min-height: 80px;
            color: var(--kp-text);
            background: #fbfdfe;
            border: 1px solid #e5edef;
            border-radius: 9px;
            font-size: 15px;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        .kp-empty {
            color: var(--kp-muted);
            font-style: italic;
        }

        .kp-summary-card {
            position: sticky;
            top: 12px;
        }

        .kp-summary-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 14px;
            border-bottom: 1px solid #edf2f4;
        }

        .kp-summary-avatar {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            color: #fff;
            background: linear-gradient(135deg, var(--kp-primary), var(--kp-primary-dark));
            font-size: 17px;
            font-weight: 800;
            box-shadow: 0 7px 16px rgba(13, 65, 84, .18);
        }

        .kp-summary-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kp-summary-caption {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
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
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #edf2f4;
        }

        .kp-summary-row:last-child {
            border-bottom: 0;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-summary-value {
            color: var(--kp-text);
            font-size: 13px;
            font-weight: 800;
            text-align: right;
        }

        .kp-info-box {
            margin-top: 14px;
            padding: 12px 13px;
            border-radius: 9px;
            border: 1px solid #d7e8ed;
            background: var(--kp-primary-soft);
            color: #355a66;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-info-box strong {
            display: block;
            margin-bottom: 4px;
            color: var(--kp-primary-dark);
        }

        .kp-action-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 17px;
            margin-bottom: 0;
        }

        .kp-action-copy {
            min-width: 0;
        }

        .kp-action-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-action-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        @media (max-width: 1050px) {
            .kp-show-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                position: static;
            }

            .kp-side-column {
                order: 2;
            }
        }

        @media (max-width: 700px) {
            .kp-housing-show-page {
                padding: 8px 9px 25px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-page-title {
                font-size: 22px;
            }

            .kp-detail-grid,
            .kp-rate-grid,
            .kp-money-grid {
                grid-template-columns: 1fr;
            }

            .kp-detail-item.full {
                grid-column: auto;
            }

            .kp-action-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-action-buttons {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-action-buttons .kp-btn {
                flex: 1 1 auto;
            }
        }
    </style>

    @php
        $isActive = isset($housingLevy->is_active)
            ? (bool) $housingLevy->is_active
            : (
                method_exists($housingLevy, 'isActive')
                    ? (bool) $housingLevy->isActive()
                    : true
            );

        $statusLabel = $isActive ? 'Active' : 'Inactive';

        $effectiveFrom = $housingLevy->effective_from
            ? \Carbon\Carbon::parse($housingLevy->effective_from)->format('d M Y')
            : 'Not specified';

        $effectiveTo = $housingLevy->effective_to
            ? \Carbon\Carbon::parse($housingLevy->effective_to)->format('d M Y')
            : 'Open ended';

        $employeeRate = is_numeric($housingLevy->employee_rate)
            ? number_format((float) $housingLevy->employee_rate, 2)
            : '0.00';

        $employerRate = is_numeric($housingLevy->employer_rate)
            ? number_format((float) $housingLevy->employer_rate, 2)
            : '0.00';

        $minimumContribution = isset($housingLevy->minimum_contribution)
            && $housingLevy->minimum_contribution !== null
            ? 'KES ' . number_format((float) $housingLevy->minimum_contribution, 2)
            : 'Not specified';

        $maximumContribution = isset($housingLevy->maximum_contribution)
            && $housingLevy->maximum_contribution !== null
            ? 'KES ' . number_format((float) $housingLevy->maximum_contribution, 2)
            : 'Not specified';

        $createdAt = $housingLevy->created_at
            ? $housingLevy->created_at->format('d M Y, H:i')
            : 'Not available';

        $updatedAt = $housingLevy->updated_at
            ? $housingLevy->updated_at->format('d M Y, H:i')
            : 'Not available';

        $initials = collect(preg_split('/\s+/', trim($housingLevy->name ?? 'Housing Levy')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');

        $initials = $initials ?: 'HL';
    @endphp

    <div class="kp-housing-show-page">

        {{-- Header --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Payroll</span>
                    <span class="kp-breadcrumb-separator">/</span>
                    <a href="{{ route('housing-levies.index') }}">Housing Levy</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Details</span>
                </div>

                <div class="kp-eyebrow">
                    <i class="fa-solid fa-house-chimney"></i>
                    Payroll Configuration
                </div>

                <h1 class="kp-page-title">
                    Housing Levy Rate Details
                </h1>

                <p class="kp-page-subtitle">
                    Review the contribution rates, effective period and configuration limits for this Housing Levy setup.
                </p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('housing-levies.index') }}" class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Housing Levy
                </a>

                <a href="{{ route('housing-levies.edit', $housingLevy) }}" class="kp-btn kp-btn-primary">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit Rate
                </a>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="kp-show-grid">

            {{-- Main Column --}}
            <div class="kp-main-column">

                {{-- Configuration Details --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-title-wrap">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Configuration Details</h2>
                                <p class="kp-card-subtitle">
                                    General information for this Housing Levy rate.
                                </p>
                            </div>
                        </div>

                        @if($isActive)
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

                    <div class="kp-card-body">
                        <div class="kp-detail-grid">

                            <div class="kp-detail-item full">
                                <div class="kp-detail-label">Configuration Name</div>
                                <div class="kp-detail-value primary">
                                    {{ $housingLevy->name }}
                                </div>
                            </div>

                            <div class="kp-detail-item">
                                <div class="kp-detail-label">Effective From</div>
                                <div class="kp-detail-value">
                                    {{ $effectiveFrom }}
                                </div>
                            </div>

                            <div class="kp-detail-item">
                                <div class="kp-detail-label">Effective To</div>
                                <div class="kp-detail-value">
                                    {{ $effectiveTo }}
                                </div>
                            </div>

                            <div class="kp-detail-item">
                                <div class="kp-detail-label">Created</div>
                                <div class="kp-detail-value muted">
                                    {{ $createdAt }}
                                </div>
                            </div>

                            <div class="kp-detail-item">
                                <div class="kp-detail-label">Last Updated</div>
                                <div class="kp-detail-value muted">
                                    {{ $updatedAt }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Contribution Rates --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-title-wrap">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-percent"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Contribution Rates</h2>
                                <p class="kp-card-subtitle">
                                    Employee and employer Housing Levy percentages.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-rate-grid">

                            <div class="kp-rate-box employee">
                                <div class="kp-rate-label">
                                    Employee Rate
                                </div>

                                <div class="kp-rate-value">
                                    {{ $employeeRate }}%
                                </div>

                                <div class="kp-rate-note">
                                    Deducted from the employee's applicable payroll base.
                                </div>
                            </div>

                            <div class="kp-rate-box employer">
                                <div class="kp-rate-label">
                                    Employer Rate
                                </div>

                                <div class="kp-rate-value">
                                    {{ $employerRate }}%
                                </div>

                                <div class="kp-rate-note">
                                    Employer contribution calculated during payroll processing.
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Contribution Limits --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-title-wrap">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Contribution Limits</h2>
                                <p class="kp-card-subtitle">
                                    Optional minimum and maximum contribution controls.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-money-grid">

                            <div class="kp-money-box">
                                <div class="kp-money-label">
                                    Minimum Contribution
                                </div>

                                <div class="kp-money-value">
                                    {{ $minimumContribution }}
                                </div>
                            </div>

                            <div class="kp-money-box">
                                <div class="kp-money-label">
                                    Maximum Contribution
                                </div>

                                <div class="kp-money-value">
                                    {{ $maximumContribution }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div class="kp-card-title-wrap">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-note-sticky"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Notes</h2>
                                <p class="kp-card-subtitle">
                                    Additional information attached to this configuration.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        @if(filled($housingLevy->notes ?? null))
                            <div class="kp-notes">{{ $housingLevy->notes }}</div>
                        @else
                            <div class="kp-notes kp-empty">
                                No additional notes have been added to this Housing Levy configuration.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="kp-card kp-action-card">
                    <div class="kp-action-copy">
                        <h3 class="kp-action-title">Manage this configuration</h3>
                        <p class="kp-action-description">
                            Update the rates or return to the Housing Levy configuration list.
                        </p>
                    </div>

                    <div class="kp-action-buttons">
                        <a href="{{ route('housing-levies.index') }}" class="kp-btn kp-btn-secondary">
                            <i class="fa-solid fa-list"></i>
                            View All Rates
                        </a>

                        <a href="{{ route('housing-levies.edit', $housingLevy) }}" class="kp-btn kp-btn-primary">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Edit Rate
                        </a>
                    </div>
                </div>

            </div>

            {{-- Sidebar / Summary --}}
            <div class="kp-side-column">

                <div class="kp-card kp-summary-card">
                    <div class="kp-card-header">
                        <div class="kp-card-title-wrap">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-house-chimney"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Rate Summary</h2>
                                <p class="kp-card-subtitle">Configuration overview</p>
                            </div>
                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-summary-profile">
                            <div class="kp-summary-avatar">
                                {{ $initials }}
                            </div>

                            <div>
                                <h3 class="kp-summary-name">
                                    {{ $housingLevy->name }}
                                </h3>

                                <p class="kp-summary-caption">
                                    Housing Levy configuration
                                </p>
                            </div>
                        </div>

                        <div class="kp-summary-list">

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Status</span>

                                <span class="kp-summary-value">
                                    @if($isActive)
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

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Employee Rate</span>
                                <span class="kp-summary-value">
                                    {{ $employeeRate }}%
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Employer Rate</span>
                                <span class="kp-summary-value">
                                    {{ $employerRate }}%
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Effective From</span>
                                <span class="kp-summary-value">
                                    {{ $effectiveFrom }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Effective To</span>
                                <span class="kp-summary-value">
                                    {{ $effectiveTo }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Minimum</span>
                                <span class="kp-summary-value">
                                    {{ $minimumContribution }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Maximum</span>
                                <span class="kp-summary-value">
                                    {{ $maximumContribution }}
                                </span>
                            </div>

                        </div>

                        <div class="kp-info-box">
                            <strong>
                                <i class="fa-solid fa-circle-info"></i>
                                Payroll Processing
                            </strong>

                            This configuration is used by the payroll calculation service when determining
                            employee and employer Housing Levy contributions for an applicable payroll period.
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>