<x-app-layout title="Payroll Periods">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #d7e3e7;
            --kp-border-dark: #c4d4d9;

            --kp-text: #17313b;
            --kp-muted: #6b7d84;
            --kp-white: #ffffff;

            --kp-success: #16835b;
            --kp-success-soft: #e8f7f0;

            --kp-warning: #b7791f;
            --kp-warning-soft: #fff7e5;

            --kp-danger: #c53d3d;
            --kp-danger-soft: #fdecec;

            --kp-info: #28759a;
            --kp-info-soft: #eaf5fb;

            --kp-shadow:
                0 1px 2px rgba(9, 47, 61, .06),
                0 8px 24px rgba(9, 47, 61, .07);
        }

        .kp-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 18px 18px 32px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page *,
        .kp-page input,
        .kp-page select,
        .kp-page button,
        .kp-page a {
            box-sizing: border-box;
            font-size: 16px;
        }

        /* =========================================================
           PAGE HEADER
        ========================================================= */

        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        .kp-heading-area {
            min-width: 0;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 14px !important;
            font-weight: 600;
        }

        .kp-breadcrumb .current {
            color: var(--kp-primary);
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px !important;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px !important;
            line-height: 1.5;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        /* =========================================================
           BUTTONS
        ========================================================= */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 700;
            line-height: 1;
            transition:
                background-color .18s ease,
                border-color .18s ease,
                color .18s ease,
                box-shadow .18s ease,
                transform .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff !important;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 10px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            color: #fff !important;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary) !important;
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            color: var(--kp-primary-dark) !important;
            background: #f8fbfc;
            border-color: var(--kp-border-dark);
        }

        .kp-btn svg {
            width: 18px;
            height: 18px;
            flex: 0 0 auto;
        }

        /* =========================================================
           ALERTS
        ========================================================= */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 16px;
            border: 1px solid;
            border-radius: 9px;
            line-height: 1.45;
        }

        .kp-alert-success {
            color: #126344;
            background: var(--kp-success-soft);
            border-color: #bfe7d5;
        }

        .kp-alert-error {
            color: #a32f2f;
            background: var(--kp-danger-soft);
            border-color: #f0c7c7;
        }

        .kp-alert-icon {
            width: 20px;
            height: 20px;
            flex: 0 0 auto;
        }

        /* =========================================================
           STATISTICS
        ========================================================= */

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 17px;
        }

        .kp-stat-card {
            position: relative;
            min-height: 105px;
            overflow: hidden;
            padding: 15px 16px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: var(--kp-shadow);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--kp-primary);
        }

        .kp-stat-card::after {
            content: "";
            position: absolute;
            right: -20px;
            bottom: -30px;
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: var(--kp-primary-soft);
            opacity: .7;
        }

        .kp-stat-card.success::before {
            background: var(--kp-success);
        }

        .kp-stat-card.success::after {
            background: var(--kp-success-soft);
        }

        .kp-stat-card.warning::before {
            background: var(--kp-warning);
        }

        .kp-stat-card.warning::after {
            background: var(--kp-warning-soft);
        }

        .kp-stat-card.info::before {
            background: var(--kp-info);
        }

        .kp-stat-card.info::after {
            background: var(--kp-info-soft);
        }

        .kp-stat-label {
            position: relative;
            z-index: 1;
            margin-bottom: 7px;
            color: var(--kp-muted);
            font-size: 13px !important;
            font-weight: 700;
            letter-spacing: .045em;
            text-transform: uppercase;
        }

        .kp-stat-value {
            position: relative;
            z-index: 1;
            color: var(--kp-primary-dark);
            font-size: 26px !important;
            font-weight: 800;
            line-height: 1;
        }

        /* =========================================================
           MAIN CARD
        ========================================================= */

        .kp-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #28759a,
                var(--kp-primary)
            );
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 18px 14px;
            border-bottom: 1px solid #e5edef;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 750;
        }

        .kp-card-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px !important;
            line-height: 1.45;
        }

        /* =========================================================
           FILTERS
        ========================================================= */

        .kp-filter-area {
            padding: 14px 18px;
            background: #fbfcfd;
            border-bottom: 1px solid #e5edef;
        }

        .kp-filter-form {
            display: grid;
            grid-template-columns:
                minmax(220px, 1.8fr)
                minmax(150px, .8fr)
                minmax(145px, .7fr)
                minmax(145px, .7fr)
                auto;
            gap: 10px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: #405861;
            font-size: 13px !important;
            font-weight: 700;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbdbe0;
            border-radius: 7px;
            outline: none;
            transition:
                border-color .18s ease,
                box-shadow .18s ease;
        }

        .kp-input::placeholder {
            color: #94a5ab;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-filter-actions {
            display: flex;
            gap: 8px;
        }

        .kp-filter-actions .kp-btn {
            white-space: nowrap;
        }

        /* =========================================================
           TABLE
        ========================================================= */

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 15px;
            color: #5d727b;
            background: #f7fafb;
            border-bottom: 1px solid #dce7ea;
            font-size: 12px !important;
            font-weight: 800;
            letter-spacing: .045em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 14px 15px;
            color: var(--kp-text);
            border-bottom: 1px solid #edf2f3;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background-color .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #f9fbfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* =========================================================
           PERIOD IDENTITY
        ========================================================= */

        .kp-period-name {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .kp-period-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d2e5eb;
            border-radius: 8px;
        }

        .kp-period-icon svg {
            width: 19px;
            height: 19px;
        }

        .kp-period-main {
            min-width: 0;
        }

        .kp-period-title {
            color: var(--kp-primary-dark);
            font-weight: 750;
            line-height: 1.35;
        }

        .kp-period-code {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px !important;
            font-family:
                ui-monospace,
                SFMono-Regular,
                Menlo,
                Monaco,
                Consolas,
                monospace;
        }

        .kp-date-range {
            color: #314c56;
            white-space: nowrap;
        }

        .kp-date-sub {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px !important;
        }

        /* =========================================================
           DURATION
        ========================================================= */

        .kp-duration {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d2e5eb;
            border-radius: 7px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-duration-number {
            color: var(--kp-primary-dark);
            font-weight: 850;
        }

        .kp-duration-unit {
            color: var(--kp-muted);
            font-weight: 650;
        }

        /* =========================================================
           STATUS
        ========================================================= */

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 13px !important;
            font-weight: 750;
            line-height: 1;
            white-space: nowrap;
        }

        .kp-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-open {
            color: #17627b;
            background: var(--kp-info-soft);
            border-color: #c8e2ee;
        }

        .kp-status-processing {
            color: #916314;
            background: var(--kp-warning-soft);
            border-color: #efdba9;
        }

        .kp-status-processed {
            color: #3d5c72;
            background: #edf2f6;
            border-color: #d7e0e7;
        }

        .kp-status-approved {
            color: #28715a;
            background: #e9f6f0;
            border-color: #c8e7da;
        }

        .kp-status-paid {
            color: #166f4f;
            background: var(--kp-success-soft);
            border-color: #bee4d1;
        }

        .kp-status-closed {
            color: #5f6e75;
            background: #f0f2f3;
            border-color: #dfe4e6;
        }

        /* =========================================================
           ACTIONS
        ========================================================= */

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .kp-actions form {
            margin: 0;
        }

        .kp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            color: #506871;
            background: #fff;
            border: 1px solid #d7e3e7;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            transition:
                color .16s ease,
                background-color .16s ease,
                border-color .16s ease,
                transform .16s ease;
        }

        .kp-action:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #bdd7df;
            transform: translateY(-1px);
        }

        .kp-action svg {
            width: 17px;
            height: 17px;
        }

        .kp-action-danger:hover {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border-color: #efc8c8;
        }

        /* =========================================================
           EMPTY STATE
        ========================================================= */

        .kp-empty {
            padding: 48px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 13px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d1e4ea;
            border-radius: 12px;
        }

        .kp-empty-icon svg {
            width: 28px;
            height: 28px;
        }

        .kp-empty-title {
            margin: 0 0 5px;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 750;
        }

        .kp-empty-text {
            max-width: 520px;
            margin: 0 auto 16px;
            color: var(--kp-muted);
            line-height: 1.5;
        }

        /* =========================================================
           PAGINATION
        ========================================================= */

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 18px;
            border-top: 1px solid #e5edef;
        }

        .kp-pagination-info {
            color: var(--kp-muted);
            font-size: 14px !important;
        }

        .kp-pagination-info strong {
            color: var(--kp-text);
            font-size: 14px !important;
        }

        .kp-pagination-links {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .kp-pagination-links nav {
            display: flex;
            align-items: center;
        }

        .kp-pagination-links svg {
            width: 16px;
            height: 16px;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1400px) {
            .kp-stat-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-filter-form {
                grid-template-columns:
                    minmax(200px, 1.5fr)
                    minmax(145px, 1fr)
                    minmax(140px, 1fr)
                    minmax(140px, 1fr)
                    auto;
            }
        }

        @media (max-width: 1100px) {
            .kp-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 760px) {
            .kp-page {
                padding: 14px 10px 25px;
            }

            .kp-page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .kp-filter-form {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

            .kp-card-header {
                align-items: flex-start;
            }

            .kp-pagination {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-pagination-links {
                justify-content: center;
            }
        }

        @media (max-width: 450px) {
            .kp-stat-grid {
                grid-template-columns: 1fr;
            }

            .kp-page-title {
                font-size: 22px !important;
            }

            .kp-stat-value {
                font-size: 24px !important;
            }
        }
    </style>

    <div class="kp-page">

        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <div class="kp-page-header">

            <div class="kp-heading-area">

                <div class="kp-breadcrumb">
                    <span>Payroll</span>
                    <span>/</span>
                    <span class="current">Payroll Periods</span>
                </div>

                <h1 class="kp-page-title">
                    Payroll Periods
                </h1>

                <p class="kp-page-subtitle">
                    Create, manage, process and track your organization's payroll periods.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('payroll-periods.create') }}"
                    class="kp-btn kp-btn-primary"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>

                    <span>New Payroll Period</span>
                </a>

            </div>

        </div>

        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}

        @if(session('success'))

            <div class="kp-alert kp-alert-success">

                <svg
                    class="kp-alert-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M20 6 9 17l-5-5"></path>
                </svg>

                <div>
                    {{ session('success') }}
                </div>

            </div>

        @endif

        {{-- =====================================================
             ERROR MESSAGE
        ====================================================== --}}

        @if(session('error'))

            <div class="kp-alert kp-alert-error">

                <svg
                    class="kp-alert-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="m9 9 6 6"></path>
                    <path d="m15 9-6 6"></path>
                </svg>

                <div>
                    {{ session('error') }}
                </div>

            </div>

        @endif

        {{-- =====================================================
             VALIDATION ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="kp-alert kp-alert-error">

                <svg
                    class="kp-alert-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="m9 9 6 6"></path>
                    <path d="m15 9-6 6"></path>
                </svg>

                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>

            </div>

        @endif

        {{-- =====================================================
             STATISTICS
        ====================================================== --}}

        <div class="kp-stat-grid">

            <div class="kp-stat-card">

                <div class="kp-stat-label">
                    Total Periods
                </div>

                <div class="kp-stat-value">
                    {{ number_format($statistics['total'] ?? 0) }}
                </div>

            </div>

            <div class="kp-stat-card info">

                <div class="kp-stat-label">
                    Open
                </div>

                <div class="kp-stat-value">
                    {{ number_format($statistics['open'] ?? 0) }}
                </div>

            </div>

            <div class="kp-stat-card warning">

                <div class="kp-stat-label">
                    Processing
                </div>

                <div class="kp-stat-value">
                    {{ number_format($statistics['processing'] ?? 0) }}
                </div>

            </div>

            <div class="kp-stat-card">

                <div class="kp-stat-label">
                    Processed
                </div>

                <div class="kp-stat-value">
                    {{ number_format($statistics['processed'] ?? 0) }}
                </div>

            </div>

            <div class="kp-stat-card success">

                <div class="kp-stat-label">
                    Approved / Paid
                </div>

                <div class="kp-stat-value">
                    {{
                        number_format(
                            ($statistics['approved'] ?? 0)
                            + ($statistics['paid'] ?? 0)
                        )
                    }}
                </div>

            </div>

            <div class="kp-stat-card">

                <div class="kp-stat-label">
                    Closed
                </div>

                <div class="kp-stat-value">
                    {{ number_format($statistics['closed'] ?? 0) }}
                </div>

            </div>

        </div>

        {{-- =====================================================
             DIRECTORY CARD
        ====================================================== --}}

        <div class="kp-card">

            <div class="kp-card-header">

                <div>

                    <h2 class="kp-card-title">
                        Payroll Period Directory
                    </h2>

                    <p class="kp-card-description">
                        Review payroll periods and their current processing status.
                    </p>

                </div>

            </div>

            {{-- =================================================
                 FILTERS
            ================================================== --}}

            <div class="kp-filter-area">

                <form
                    method="GET"
                    action="{{ route('payroll-periods.index') }}"
                    class="kp-filter-form"
                >

                    <div class="kp-field">

                        <label
                            for="search"
                            class="kp-label"
                        >
                            Search
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="kp-input"
                            value="{{ request('search') }}"
                            placeholder="Search period name or code..."
                        >

                    </div>

                    <div class="kp-field">

                        <label
                            for="status"
                            class="kp-label"
                        >
                            Status
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="kp-select"
                        >

                            <option value="">
                                All statuses
                            </option>

                            @foreach($statuses as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(request('status') === $value)
                                >
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="kp-field">

                        <label
                            for="start_date"
                            class="kp-label"
                        >
                            From Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            id="start_date"
                            class="kp-input"
                            value="{{ request('start_date') }}"
                        >

                    </div>

                    <div class="kp-field">

                        <label
                            for="end_date"
                            class="kp-label"
                        >
                            To Date
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            id="end_date"
                            class="kp-input"
                            value="{{ request('end_date') }}"
                        >

                    </div>

                    <div class="kp-filter-actions">

                        <button
                            type="submit"
                            class="kp-btn kp-btn-primary"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>

                            <span>Filter</span>
                        </button>

                        @if(
                            request()->filled('search') ||
                            request()->filled('status') ||
                            request()->filled('start_date') ||
                            request()->filled('end_date')
                        )

                            <a
                                href="{{ route('payroll-periods.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Clear
                            </a>

                        @endif

                    </div>

                </form>

            </div>

            {{-- =================================================
                 RESULTS
            ================================================== --}}

            @if($payrollPeriods->count())

                <div class="kp-table-wrap">

                    <table class="kp-table">

                        <thead>

                            <tr>

                                <th>
                                    Payroll Period
                                </th>

                                <th>
                                    Period Dates
                                </th>

                                <th>
                                    Pay Date
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Duration
                                </th>

                                <th style="text-align:right;">
                                    Actions
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($payrollPeriods as $payrollPeriod)

                                @php
                                    /*
                                     * Calculate duration directly from the
                                     * actual database dates.
                                     *
                                     * The +1 makes the range inclusive:
                                     *
                                     * 01 Sep → 30 Sep = 30 days
                                     */
                                    $durationDays = 0;

                                    if (
                                        $payrollPeriod->start_date &&
                                        $payrollPeriod->end_date
                                    ) {
                                        $durationDays =
                                            $payrollPeriod->start_date
                                                ->copy()
                                                ->startOfDay()
                                                ->diffInDays(
                                                    $payrollPeriod->end_date
                                                        ->copy()
                                                        ->startOfDay()
                                                ) + 1;
                                    }

                                    $statusClass = match($payrollPeriod->status) {
                                        'open' => 'kp-status-open',
                                        'processing' => 'kp-status-processing',
                                        'processed' => 'kp-status-processed',
                                        'approved' => 'kp-status-approved',
                                        'paid' => 'kp-status-paid',
                                        'closed' => 'kp-status-closed',
                                        default => 'kp-status-closed',
                                    };
                                @endphp

                                <tr>

                                    {{-- =================================================
                                         PERIOD
                                    ================================================== --}}

                                    <td>

                                        <div class="kp-period-name">

                                            <div class="kp-period-icon">

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <rect
                                                        x="3"
                                                        y="4"
                                                        width="18"
                                                        height="17"
                                                        rx="2"
                                                    ></rect>

                                                    <path d="M16 2v4"></path>
                                                    <path d="M8 2v4"></path>
                                                    <path d="M3 10h18"></path>
                                                    <path d="M8 14h2"></path>
                                                    <path d="M14 14h2"></path>
                                                    <path d="M8 18h2"></path>
                                                </svg>

                                            </div>

                                            <div class="kp-period-main">

                                                <div class="kp-period-title">
                                                    {{ $payrollPeriod->name }}
                                                </div>

                                                <div class="kp-period-code">
                                                    {{ $payrollPeriod->code }}
                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    {{-- =================================================
                                         PERIOD DATES
                                    ================================================== --}}

                                    <td>

                                        <div class="kp-date-range">

                                            @if($payrollPeriod->start_date)

                                                {{ $payrollPeriod->start_date->format('d M Y') }}

                                            @else

                                                —

                                            @endif

                                            <span aria-hidden="true">
                                                —
                                            </span>

                                            @if($payrollPeriod->end_date)

                                                {{ $payrollPeriod->end_date->format('d M Y') }}

                                            @else

                                                —

                                            @endif

                                        </div>

                                        <div class="kp-date-sub">
                                            Payroll period
                                        </div>

                                    </td>

                                    {{-- =================================================
                                         PAY DATE
                                    ================================================== --}}

                                    <td>

                                        @if($payrollPeriod->pay_date)

                                            <div class="kp-date-range">
                                                {{ $payrollPeriod->pay_date->format('d M Y') }}
                                            </div>

                                            <div class="kp-date-sub">
                                                {{ $payrollPeriod->pay_date->format('l') }}
                                            </div>

                                        @else

                                            <span style="color:#8a9ba1;">
                                                Not set
                                            </span>

                                        @endif

                                    </td>

                                    {{-- =================================================
                                         STATUS
                                    ================================================== --}}

                                    <td>

                                        <span class="kp-status {{ $statusClass }}">

                                            <span class="kp-status-dot"></span>

                                            {{ $payrollPeriod->status_label }}

                                        </span>

                                    </td>

                                    {{-- =================================================
                                         DURATION
                                    ================================================== --}}

                                    <td>

                                        <span class="kp-duration">

                                            <span class="kp-duration-number">
                                                {{ $durationDays }}
                                            </span>

                                            <span class="kp-duration-unit">
                                                {{ $durationDays === 1 ? 'day' : 'days' }}
                                            </span>

                                        </span>

                                    </td>

                                    {{-- =================================================
                                         ACTIONS
                                    ================================================== --}}

                                    <td>

                                        <div class="kp-actions">

                                            {{-- View --}}
                                            <a
                                                href="{{ route('payroll-periods.show', $payrollPeriod) }}"
                                                class="kp-action"
                                                title="View payroll period"
                                                aria-label="View payroll period"
                                            >

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >
                                                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path>
                                                    <circle
                                                        cx="12"
                                                        cy="12"
                                                        r="2.5"
                                                    ></circle>
                                                </svg>

                                            </a>

                                            {{-- Edit --}}
                                            @if($payrollPeriod->isEditable())

                                                <a
                                                    href="{{ route('payroll-periods.edit', $payrollPeriod) }}"
                                                    class="kp-action"
                                                    title="Edit payroll period"
                                                    aria-label="Edit payroll period"
                                                >

                                                    <svg
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    >
                                                        <path d="M12 20h9"></path>
                                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                                    </svg>

                                                </a>

                                            @endif

                                            {{-- Delete --}}
                                            @if($payrollPeriod->isDeletable())

                                                <form
                                                    method="POST"
                                                    action="{{ route('payroll-periods.destroy', $payrollPeriod) }}"
                                                    onsubmit="return confirm('Delete this payroll period? This action cannot be undone.');"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="kp-action kp-action-danger"
                                                        title="Delete payroll period"
                                                        aria-label="Delete payroll period"
                                                    >

                                                        <svg
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                        >
                                                            <path d="M3 6h18"></path>
                                                            <path d="M8 6V4h8v2"></path>
                                                            <path d="M19 6l-1 15H6L5 6"></path>
                                                            <path d="M10 11v6"></path>
                                                            <path d="M14 11v6"></path>
                                                        </svg>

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

                {{-- =================================================
                     PAGINATION
                ================================================== --}}

                <div class="kp-pagination">

                    <div class="kp-pagination-info">

                        Showing

                        <strong>
                            {{ $payrollPeriods->firstItem() }}
                        </strong>

                        to

                        <strong>
                            {{ $payrollPeriods->lastItem() }}
                        </strong>

                        of

                        <strong>
                            {{ $payrollPeriods->total() }}
                        </strong>

                        payroll periods

                    </div>

                    @if($payrollPeriods->hasPages())

                        <div class="kp-pagination-links">

                            {{ $payrollPeriods->onEachSide(1)->links('pagination::simple-tailwind') }}

                        </div>

                    @endif

                </div>

            @else

                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="kp-empty">

                    <div class="kp-empty-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <rect
                                x="3"
                                y="4"
                                width="18"
                                height="17"
                                rx="2"
                            ></rect>

                            <path d="M16 2v4"></path>
                            <path d="M8 2v4"></path>
                            <path d="M3 10h18"></path>
                            <path d="M8 14h2"></path>
                            <path d="M14 14h2"></path>
                        </svg>

                    </div>

                    @if(
                        request()->filled('search') ||
                        request()->filled('status') ||
                        request()->filled('start_date') ||
                        request()->filled('end_date')
                    )

                        <h3 class="kp-empty-title">
                            No payroll periods found
                        </h3>

                        <p class="kp-empty-text">
                            No payroll periods match your current search or
                            filter criteria. Try adjusting your filters.
                        </p>

                        <a
                            href="{{ route('payroll-periods.index') }}"
                            class="kp-btn kp-btn-secondary"
                        >
                            Clear Filters
                        </a>

                    @else

                        <h3 class="kp-empty-title">
                            No payroll periods yet
                        </h3>

                        <p class="kp-empty-text">
                            Create your first payroll period to begin preparing
                            and processing employee payroll.
                        </p>

                        <a
                            href="{{ route('payroll-periods.create') }}"
                            class="kp-btn kp-btn-primary"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M12 5v14"></path>
                                <path d="M5 12h14"></path>
                            </svg>

                            Create Payroll Period

                        </a>

                    @endif

                </div>

            @endif

        </div>

    </div>

</x-app-layout>