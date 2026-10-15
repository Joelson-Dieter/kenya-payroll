<x-app-layout title="SHIF">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-light: #eaf3f6;
            --kp-accent: #1b6a83;
            --kp-text: #17313b;
            --kp-muted: #6b7d85;
            --kp-border: #d9e5e9;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-success: #15803d;
            --kp-success-bg: #ecfdf3;
            --kp-warning: #b45309;
            --kp-warning-bg: #fff7ed;
            --kp-danger: #b91c1c;
            --kp-danger-bg: #fef2f2;
            --kp-shadow: 0 10px 30px rgba(13, 65, 84, 0.08);
            --kp-shadow-soft: 0 4px 16px rgba(13, 65, 84, 0.06);
        }

        .kp-shif-page {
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

        .kp-header-content {
            min-width: 0;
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

        .kp-header-action {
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
            background: var(--kp-primary-light);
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
            min-height: 36px;
            padding: 7px 11px;
            font-size: 14px;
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

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .kp-summary-card {
            position: relative;
            overflow: hidden;
            padding: 18px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            box-shadow: var(--kp-shadow-soft);
        }

        .kp-summary-card::after {
            content: "";
            position: absolute;
            right: -25px;
            bottom: -35px;
            width: 100px;
            height: 100px;
            background: var(--kp-primary-light);
            border-radius: 50%;
            opacity: .75;
        }

        .kp-summary-top {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .kp-summary-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-light);
            border-radius: 10px;
        }

        .kp-summary-value {
            position: relative;
            z-index: 1;
            margin-top: 10px;
            color: var(--kp-primary-dark);
            font-size: 24px;
            font-weight: 800;
        }

        .kp-summary-subtitle {
            position: relative;
            z-index: 1;
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-main-card {
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 15px;
            box-shadow: var(--kp-shadow);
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

        .kp-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-card-title-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background: var(--kp-primary);
            border-radius: 9px;
            font-size: 14px;
        }

        .kp-card-description {
            margin: 3px 0 0 44px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-filter-bar {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px 20px;
            background: #fbfcfd;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-filter-group {
            min-width: 180px;
        }

        .kp-filter-label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-select {
            width: 100%;
            min-height: 40px;
            padding: 7px 11px;
            color: var(--kp-text);
            background: #ffffff;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            outline: none;
            font-size: 16px;
        }

        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.08);
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 16px;
            color: #52666f;
            background: #f7fafb;
            border-bottom: 1px solid var(--kp-border);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .025em;
            text-align: left;
            white-space: nowrap;
            text-transform: uppercase;
        }

        .kp-table td {
            padding: 14px 16px;
            color: var(--kp-text);
            border-bottom: 1px solid #edf2f4;
            font-size: 16px;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #f8fbfc;
        }

        .kp-rate-name {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-effective-date {
            color: var(--kp-text);
            font-weight: 600;
        }

        .kp-muted {
            color: var(--kp-muted);
        }

        .kp-percentage {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-money {
            color: var(--kp-primary-dark);
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 13px;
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

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            flex-wrap: wrap;
        }

        .kp-empty {
            padding: 55px 25px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-light);
            border-radius: 15px;
            font-size: 22px;
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 520px;
            margin: 7px auto 16px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-pagination {
            padding: 15px 20px;
            border-top: 1px solid var(--kp-border);
        }

        .kp-active-rate {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: 8px;
            padding: 4px 9px;
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border: 1px solid #bbf7d0;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-mobile-actions {
            display: none;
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
                padding: 18px;
            }

            .kp-header-action {
                width: 100%;
            }

            .kp-header-action .kp-btn {
                width: 100%;
            }

            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-bar {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-filter-group {
                width: 100%;
            }

            .kp-filter-bar .kp-btn {
                width: 100%;
            }

            .kp-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-mobile-actions {
                display: block;
            }

            .kp-desktop-actions {
                display: none;
            }
        }
    </style>

    <div class="kp-shif-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div class="kp-header-left">
                <div class="kp-header-icon">
                    <i class="fa-solid fa-hospital-user"></i>
                </div>

                <div class="kp-header-content">
                    <div class="kp-eyebrow">Statutory Deductions</div>

                    <h1 class="kp-page-title">
                        SHIF
                    </h1>

                    <p class="kp-page-description">
                        Manage Social Health Insurance Fund contribution rates and effective dates.
                    </p>
                </div>
            </div>

            <div class="kp-header-action">
                <a href="{{ route('shif.create') }}" class="kp-btn kp-btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Add SHIF Rate
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <i class="fa-solid fa-circle-check"></i>

                <div>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>

                <div>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{-- Summary Cards --}}
        <div class="kp-summary-grid">

            {{-- Active Rate --}}
            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <div class="kp-summary-label">
                        Active Rate
                    </div>

                    <div class="kp-summary-icon">
                        <i class="fa-solid fa-percent"></i>
                    </div>
                </div>

                @if($activeRate)
                    <div class="kp-summary-value">
                        {{ number_format((float) $activeRate->rate, 2) }}%
                    </div>

                    <div class="kp-summary-subtitle">
                        {{ $activeRate->name ?? 'Current SHIF rate' }}
                    </div>
                @else
                    <div class="kp-summary-value">
                        —
                    </div>

                    <div class="kp-summary-subtitle">
                        No active rate configured
                    </div>
                @endif
            </div>

            {{-- Total Configurations --}}
            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <div class="kp-summary-label">
                        Configured Rates
                    </div>

                    <div class="kp-summary-icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                </div>

                <div class="kp-summary-value">
                    {{ $shifRates->total() }}
                </div>

                <div class="kp-summary-subtitle">
                    SHIF rate configurations
                </div>
            </div>

            {{-- Current Status --}}
            <div class="kp-summary-card">
                <div class="kp-summary-top">
                    <div class="kp-summary-label">
                        Configuration Status
                    </div>

                    <div class="kp-summary-icon">
                        <i class="fa-solid fa-shield-heart"></i>
                    </div>
                </div>

                @if($activeRate)
                    <div class="kp-summary-value" style="font-size: 20px;">
                        Active
                    </div>

                    <div class="kp-summary-subtitle">
                        Payroll calculations can use SHIF configuration
                    </div>
                @else
                    <div class="kp-summary-value" style="font-size: 20px;">
                        Not Ready
                    </div>

                    <div class="kp-summary-subtitle">
                        Add and activate a SHIF rate before processing payroll
                    </div>
                @endif
            </div>

        </div>

        {{-- Main Card --}}
        <div class="kp-main-card">

            <div class="kp-card-header">
                <div>
                    <h2 class="kp-card-title">
                        <span class="kp-card-title-icon">
                            <i class="fa-solid fa-sliders"></i>
                        </span>

                        SHIF Rate Configuration
                    </h2>

                    <p class="kp-card-description">
                        Maintain statutory SHIF rates used by payroll calculations.
                    </p>
                </div>

                @if($activeRate)
                    <div class="kp-active-rate">
                        <i class="fa-solid fa-circle-check"></i>
                        Active configuration
                    </div>
                @endif
            </div>

            {{-- Filters --}}
            <form
                method="GET"
                action="{{ route('shif.index') }}"
                class="kp-filter-bar"
            >
                <div class="kp-filter-group">
                    <label for="status" class="kp-filter-label">
                        Status
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="kp-select"
                    >
                        <option value="">All statuses</option>

                        <option
                            value="active"
                            @selected(request('status') === 'active')
                        >
                            Active
                        </option>

                        <option
                            value="inactive"
                            @selected(request('status') === 'inactive')
                        >
                            Inactive
                        </option>
                    </select>
                </div>

                <button type="submit" class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-filter"></i>
                    Filter
                </button>

                @if(request()->filled('status'))
                    <a
                        href="{{ route('shif.index') }}"
                        class="kp-btn kp-btn-secondary"
                    >
                        <i class="fa-solid fa-rotate-left"></i>
                        Clear
                    </a>
                @endif
            </form>

            @if($shifRates->count())

                {{-- Desktop Table --}}
                <div class="kp-table-wrap">
                    <table class="kp-table">
                        <thead>
                            <tr>
                                <th>SHIF Rate</th>
                                <th>Rate</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($shifRates as $shifRate)
                                <tr>

                                    {{-- Name --}}
                                    <td>
                                        <div class="kp-rate-name">
                                            {{ $shifRate->name }}
                                        </div>

                                        @if($activeRate && $activeRate->id === $shifRate->id)
                                            <span class="kp-active-rate">
                                                <i class="fa-solid fa-check"></i>
                                                Current
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Rate --}}
                                    <td>
                                        <span class="kp-percentage">
                                            {{ number_format((float) $shifRate->rate, 2) }}%
                                        </span>
                                    </td>

                                    {{-- Effective From --}}
                                    <td>
                                        <span class="kp-effective-date">
                                            {{ optional($shifRate->effective_from)->format('d M Y') ?? '—' }}
                                        </span>
                                    </td>

                                    {{-- Effective To --}}
                                    <td>
                                        @if($shifRate->effective_to)
                                            <span class="kp-effective-date">
                                                {{ $shifRate->effective_to->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="kp-muted">
                                                Ongoing
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td>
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
                                    </td>

                                    {{-- Notes --}}
                                    <td>
                                        @if($shifRate->notes)
                                            <span
                                                title="{{ $shifRate->notes }}"
                                                style="
                                                    display:inline-block;
                                                    max-width:240px;
                                                    overflow:hidden;
                                                    text-overflow:ellipsis;
                                                    white-space:nowrap;
                                                "
                                            >
                                                {{ $shifRate->notes }}
                                            </span>
                                        @else
                                            <span class="kp-muted">—</span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="kp-actions">

                                            <a
                                                href="{{ route('shif.show', $shifRate) }}"
                                                class="kp-btn kp-btn-secondary kp-btn-sm"
                                                title="View SHIF rate"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                                View
                                            </a>

                                            <a
                                                href="{{ route('shif.edit', $shifRate) }}"
                                                class="kp-btn kp-btn-secondary kp-btn-sm"
                                                title="Edit SHIF rate"
                                            >
                                                <i class="fa-solid fa-pen"></i>
                                                Edit
                                            </a>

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
                                                        class="kp-btn kp-btn-danger kp-btn-sm"
                                                        onclick="return confirm('Deactivate this SHIF rate?')"
                                                        title="Deactivate SHIF rate"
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
                                                        class="kp-btn kp-btn-success kp-btn-sm"
                                                        onclick="return confirm('Activate this SHIF rate? Any other active SHIF rate will be deactivated.')"
                                                        title="Activate SHIF rate"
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
                                                    class="kp-btn kp-btn-danger kp-btn-sm"
                                                    onclick="return confirm('Delete this SHIF rate? This action cannot be undone.')"
                                                    title="Delete SHIF rate"
                                                >
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($shifRates->hasPages())
                    <div class="kp-pagination">
                        {{ $shifRates->links() }}
                    </div>
                @endif

            @else

                {{-- Empty State --}}
                <div class="kp-empty">
                    <div class="kp-empty-icon">
                        <i class="fa-solid fa-hospital-user"></i>
                    </div>

                    <h3 class="kp-empty-title">
                        No SHIF rates configured
                    </h3>

                    <p class="kp-empty-text">
                        Add the applicable SHIF contribution rate before processing
                        payroll. Payroll processing will use the configured effective
                        rate automatically.
                    </p>

                    <a
                        href="{{ route('shif.create') }}"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-plus"></i>
                        Add SHIF Rate
                    </a>
                </div>

            @endif

        </div>

    </div>
</x-app-layout>