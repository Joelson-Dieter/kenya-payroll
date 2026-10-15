<x-app-layout title="HELB Deductions">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;

            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;

            --kp-success: #16794c;
            --kp-success-soft: #e9f7ef;

            --kp-warning: #a96500;
            --kp-warning-soft: #fff5df;

            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;

            --kp-info: #155eef;
            --kp-info-soft: #edf4ff;

            --kp-purple: #7a3eb1;
            --kp-purple-soft: #f4edfb;

            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;

            --kp-shadow: 0 7px 22px rgba(13, 65, 84, 0.075);
        }

        * {
            box-sizing: border-box;
        }

        .kp-helb-page {
            width: 100%;
            max-width: 100%;
            padding: 7px 10px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        /* ==============================================================
           PAGE HEADER
        ============================================================== */

        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 16px;
            padding: 3px 0 14px 14px;
            border-left: 4px solid var(--kp-primary);
        }

        .kp-header-main {
            min-width: 0;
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

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #9aabb1;
            font-size: 11px;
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

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-page-description {
            max-width: 850px;
            margin: 6px 0 0;
            color: var(--kp-muted);
            line-height: 1.45;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-shrink: 0;
            padding-top: 27px;
        }

        /* ==============================================================
           BUTTONS
        ============================================================== */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition:
                background .18s ease,
                border-color .18s ease,
                color .18s ease,
                transform .18s ease,
                box-shadow .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 14px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #bfd3da;
        }

        /* ==============================================================
           ALERTS
        ============================================================== */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
            padding: 11px 13px;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.4;
        }

        .kp-alert-success {
            color: #12613d;
            background: var(--kp-success-soft);
            border: 1px solid #c9ead7;
        }

        .kp-alert-error {
            color: #9d2018;
            background: var(--kp-danger-soft);
            border: 1px solid #f0c9c5;
        }

        .kp-alert i {
            margin-top: 2px;
        }

        .kp-alert strong {
            font-weight: 800;
        }

        .kp-error-list {
            margin: 5px 0 0 18px;
            padding: 0;
        }

        /* ==============================================================
           SUMMARY CARDS
        ============================================================== */

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 15px;
        }

        .kp-summary-card {
            position: relative;
            overflow: hidden;
            min-height: 112px;
            padding: 15px 16px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow);
        }

        .kp-summary-card::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-summary-card.success::before {
            background: var(--kp-success);
        }

        .kp-summary-card.warning::before {
            background: var(--kp-warning);
        }

        .kp-summary-card.info::before {
            background: var(--kp-purple);
        }

        .kp-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-summary-icon {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .kp-summary-card.success .kp-summary-icon {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .kp-summary-card.warning .kp-summary-icon {
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
        }

        .kp-summary-card.info .kp-summary-icon {
            color: var(--kp-purple);
            background: var(--kp-purple-soft);
        }

        .kp-summary-value {
            margin-top: 9px;
            color: var(--kp-primary-dark);
            font-size: 22px;
            font-weight: 800;
            line-height: 1.15;
        }

        .kp-summary-card.success .kp-summary-value {
            color: var(--kp-success);
        }

        .kp-summary-card.warning .kp-summary-value {
            color: var(--kp-warning);
        }

        .kp-summary-card.info .kp-summary-value {
            color: var(--kp-purple);
        }

        .kp-summary-meta {
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        /* ==============================================================
           COMMON CARDS
        ============================================================== */

        .kp-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow);
        }

        /* ==============================================================
           FILTERS
        ============================================================== */

        .kp-filter-card {
            margin-bottom: 15px;
            padding: 14px;
        }

        .kp-filter-heading {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 11px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-filter-heading i {
            color: var(--kp-primary);
        }

        .kp-filter-form {
            display: grid;
            grid-template-columns:
                minmax(250px, 1.6fr)
                minmax(145px, .7fr)
                minmax(180px, .9fr)
                minmax(145px, .7fr)
                auto;
            align-items: end;
            gap: 10px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 40px;
            padding: 8px 11px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .kp-input::placeholder {
            color: #8a9ba1;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-filter-actions {
            display: flex;
            gap: 7px;
        }

        .kp-filter-actions .kp-btn {
            height: 40px;
        }

        /* ==============================================================
           TABLE
        ============================================================== */

        .kp-table-card {
            overflow: hidden;
        }

        .kp-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 15px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-table-header-main {
            min-width: 0;
        }

        .kp-table-heading {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-table-subheading {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-record-count {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 1120px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 10px 12px;
            color: #50666e;
            background: #f7fafb;
            border-bottom: 1px solid var(--kp-border);
            font-size: 13px;
            font-weight: 800;
            text-align: left;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 12px;
            border-bottom: 1px solid #edf2f4;
            vertical-align: middle;
            font-size: 15px;
        }

        .kp-table tbody tr {
            transition: background .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #fbfdfe;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-text-right {
            text-align: right !important;
        }

        /* ==============================================================
           EMPLOYEE
        ============================================================== */

        .kp-employee {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 205px;
        }

        .kp-avatar {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e7ec;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-employee-name {
            color: var(--kp-primary-dark);
            font-weight: 800;
            line-height: 1.25;
        }

        .kp-employee-number {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        /* ==============================================================
           DATA DISPLAY
        ============================================================== */

        .kp-reference {
            color: var(--kp-primary);
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-muted {
            color: var(--kp-muted);
        }

        .kp-money {
            color: var(--kp-primary-dark);
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-outstanding {
            color: var(--kp-warning);
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-date {
            color: var(--kp-text);
            white-space: nowrap;
        }

        /* ==============================================================
           BADGES
        ============================================================== */

        .kp-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-badge-active {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .kp-badge-inactive {
            color: #5f6c72;
            background: #eef1f2;
        }

        .kp-badge-completed {
            color: var(--kp-info);
            background: var(--kp-info-soft);
        }

        .kp-badge-cancelled {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        .kp-recurring,
        .kp-one-time {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-recurring {
            color: var(--kp-success);
        }

        .kp-one-time {
            color: var(--kp-muted);
        }

        /* ==============================================================
           ACTIONS
        ============================================================== */

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
            white-space: nowrap;
        }

        .kp-action-btn {
            min-height: 33px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 9px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: .15s ease;
        }

        .kp-action-btn:hover {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-dropdown {
            position: relative;
        }

        .kp-dropdown summary {
            list-style: none;
        }

        .kp-dropdown summary::-webkit-details-marker {
            display: none;
        }

        .kp-dropdown[open] .kp-action-btn {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-dropdown-menu {
            position: absolute;
            z-index: 40;
            top: calc(100% + 6px);
            right: 0;
            min-width: 195px;
            padding: 6px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            box-shadow: 0 12px 28px rgba(13, 65, 84, .14);
        }

        .kp-dropdown-menu form {
            margin: 0;
        }

        .kp-dropdown-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 10px;
            color: var(--kp-text);
            background: transparent;
            border: 0;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
        }

        .kp-dropdown-item:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-dropdown-item.danger {
            color: var(--kp-danger);
        }

        .kp-dropdown-item.danger:hover {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        /* ==============================================================
           PAGINATION
        ============================================================== */

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 15px;
            border-top: 1px solid var(--kp-border);
        }

        .kp-pagination-info {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-pagination-info strong {
            color: var(--kp-text);
        }

        .kp-pagination-links {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .kp-pagination-links a,
        .kp-pagination-links span {
            min-width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 8px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .kp-pagination-links a:hover {
            background: var(--kp-primary-soft);
            border-color: #c1d5dc;
        }

        .kp-pagination-links span[aria-current="page"] {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        /* ==============================================================
           EMPTY STATE
        ============================================================== */

        .kp-empty {
            padding: 45px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 54px;
            height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 11px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e7ec;
            border-radius: 14px;
            font-size: 21px;
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 510px;
            margin: 6px auto 16px;
            color: var(--kp-muted);
            line-height: 1.5;
        }

        .kp-empty-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        /* ==============================================================
           RESPONSIVE
        ============================================================== */

        @media (max-width: 1250px) {
            .kp-filter-form {
                grid-template-columns:
                    minmax(220px, 1.4fr)
                    repeat(3, minmax(140px, .8fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 1100px) {
            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 760px) {
            .kp-helb-page {
                padding: 6px 7px 22px;
            }

            .kp-page-header {
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                padding-top: 0;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-summary-grid {
                grid-template-columns: 1fr;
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

            .kp-table-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-pagination-links {
                width: 100%;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .kp-action-btn {
                padding-left: 8px;
                padding-right: 8px;
            }
        }

        @media (max-width: 500px) {
            .kp-header-actions {
                flex-direction: column;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
                flex: none;
            }

            .kp-empty-actions {
                flex-direction: column;
            }

            .kp-empty-actions .kp-btn {
                width: 100%;
            }
        }
    </style>

    <div class="kp-helb-page">

        {{-- ==========================================================
             PAGE HEADER
        =========================================================== --}}
        <div class="kp-page-header">

            <div class="kp-header-main">

                <div class="kp-breadcrumbs">

                    <a href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                    <span class="kp-breadcrumb-separator">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>

                    <span>HELB Deductions</span>

                </div>

                <div class="kp-eyebrow">
                    <i class="fa-solid fa-graduation-cap"></i>
                    Payroll Deductions
                </div>

                <h1 class="kp-page-title">
                    HELB Deductions
                </h1>

                <p class="kp-page-description">
                    Manage employee HELB loan deductions, repayment schedules,
                    outstanding balances and deduction status.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('helb-deductions.assignment') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-user-check"></i>
                    Assign HELB
                </a>

                <a
                    href="{{ route('helb-deductions.create') }}"
                    class="kp-btn kp-btn-primary"
                >
                    <i class="fa-solid fa-plus"></i>
                    Add HELB Deduction
                </a>

            </div>

        </div>

        {{-- ==========================================================
             FLASH MESSAGES
        =========================================================== --}}
        @if (session('success'))

            <div class="kp-alert kp-alert-success">

                <i class="fa-solid fa-circle-check"></i>

                <div>
                    <strong>Success:</strong>
                    {{ session('success') }}
                </div>

            </div>

        @endif

        @if (session('error'))

            <div class="kp-alert kp-alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <div>
                    <strong>Error:</strong>
                    {{ session('error') }}
                </div>

            </div>

        @endif

        {{-- ==========================================================
             VALIDATION ERRORS
        =========================================================== --}}
        @if ($errors->any())

            <div class="kp-alert kp-alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <div>

                    <strong>Please check the following:</strong>

                    <ul class="kp-error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            </div>

        @endif

        {{-- ==========================================================
             SUMMARY CARDS
        =========================================================== --}}
        <div class="kp-summary-grid">

            {{-- Total --}}
            <div class="kp-summary-card">

                <div class="kp-summary-top">

                    <span class="kp-summary-label">
                        Total HELB Records
                    </span>

                    <span class="kp-summary-icon">
                        <i class="fa-solid fa-file-invoice"></i>
                    </span>

                </div>

                <div class="kp-summary-value">
                    {{ number_format($totalRecords) }}
                </div>

                <div class="kp-summary-meta">
                    All registered HELB deductions
                </div>

            </div>

            {{-- Active --}}
            <div class="kp-summary-card success">

                <div class="kp-summary-top">

                    <span class="kp-summary-label">
                        Active Deductions
                    </span>

                    <span class="kp-summary-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>

                </div>

                <div class="kp-summary-value">
                    {{ number_format($activeRecords) }}
                </div>

                <div class="kp-summary-meta">
                    Currently participating in payroll
                </div>

            </div>

            {{-- Monthly Deduction --}}
            <div class="kp-summary-card warning">

                <div class="kp-summary-top">

                    <span class="kp-summary-label">
                        Monthly Deductions
                    </span>

                    <span class="kp-summary-icon">
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </span>

                </div>

                <div class="kp-summary-value">
                    KSh {{ number_format($totalMonthlyDeduction, 2) }}
                </div>

                <div class="kp-summary-meta">
                    Active recurring deductions
                </div>

            </div>

            {{-- Outstanding --}}
            <div class="kp-summary-card info">

                <div class="kp-summary-top">

                    <span class="kp-summary-label">
                        Outstanding Balance
                    </span>

                    <span class="kp-summary-icon">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </span>

                </div>

                <div class="kp-summary-value">
                    KSh {{ number_format($totalOutstandingBalance, 2) }}
                </div>

                <div class="kp-summary-meta">
                    Active HELB loan balances
                </div>

            </div>

        </div>

        {{-- ==========================================================
             FILTERS
        =========================================================== --}}
        <div class="kp-card kp-filter-card">

            <div class="kp-filter-heading">
                <i class="fa-solid fa-sliders"></i>
                Filter HELB Records
            </div>

            <form
                method="GET"
                action="{{ route('helb-deductions.index') }}"
                class="kp-filter-form"
            >

                {{-- Search --}}
                <div class="kp-field">

                    <label for="search">
                        Search
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        class="kp-input"
                        placeholder="Employee, number, account or loan reference..."
                    >

                </div>

                {{-- Status --}}
                <div class="kp-field">

                    <label for="status">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="kp-select"
                    >

                        <option value="">
                            All statuses
                        </option>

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

                        <option
                            value="completed"
                            @selected(request('status') === 'completed')
                        >
                            Completed
                        </option>

                        <option
                            value="cancelled"
                            @selected(request('status') === 'cancelled')
                        >
                            Cancelled
                        </option>

                    </select>

                </div>

                {{-- Employee --}}
                <div class="kp-field">

                    <label for="employee_id">
                        Employee
                    </label>

                    <select
                        id="employee_id"
                        name="employee_id"
                        class="kp-select"
                    >

                        <option value="">
                            All employees
                        </option>

                        @foreach ($employees as $employee)

                            @php
                                $employeeName = trim(
                                    ($employee->first_name ?? '') . ' ' .
                                    ($employee->middle_name ?? '') . ' ' .
                                    ($employee->last_name ?? '')
                                );
                            @endphp

                            <option
                                value="{{ $employee->id }}"
                                @selected(
                                    (string) request('employee_id') ===
                                    (string) $employee->id
                                )
                            >

                                {{ $employeeName ?: 'Employee #' . $employee->id }}

                                @if ($employee->employee_number)
                                    — {{ $employee->employee_number }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Type --}}
                <div class="kp-field">

                    <label for="is_recurring">
                        Deduction Type
                    </label>

                    <select
                        id="is_recurring"
                        name="is_recurring"
                        class="kp-select"
                    >

                        <option value="">
                            All types
                        </option>

                        <option
                            value="1"
                            @selected(request('is_recurring') === '1')
                        >
                            Recurring
                        </option>

                        <option
                            value="0"
                            @selected(request('is_recurring') === '0')
                        >
                            One-time
                        </option>

                    </select>

                </div>

                {{-- Actions --}}
                <div class="kp-filter-actions">

                    <button
                        type="submit"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-filter"></i>
                        Filter
                    </button>

                    <a
                        href="{{ route('helb-deductions.index') }}"
                        class="kp-btn kp-btn-secondary"
                    >
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>

                </div>

            </form>

        </div>

        {{-- ==========================================================
             RECORDS TABLE
        =========================================================== --}}
        <div class="kp-card kp-table-card">

            <div class="kp-table-header">

                <div class="kp-table-header-main">

                    <h2 class="kp-table-heading">
                        HELB Deduction Records
                    </h2>

                    <p class="kp-table-subheading">
                        Employee loan deductions configured in the payroll system.
                    </p>

                </div>

                <span class="kp-record-count">

                    <i class="fa-solid fa-list"></i>

                    {{ number_format($helbDeductions->total()) }}

                    {{ \Illuminate\Support\Str::plural(
                        'record',
                        $helbDeductions->total()
                    ) }}

                </span>

            </div>

            @if ($helbDeductions->count())

                <div class="kp-table-wrapper">

                    <table class="kp-table">

                        <thead>

                            <tr>

                                <th>Employee</th>
                                <th>HELB Account</th>
                                <th>Loan Reference</th>
                                <th>Deduction</th>
                                <th>Outstanding</th>
                                <th>Start Date</th>
                                <th>Type</th>
                                <th>Status</th>

                                <th class="kp-text-right">
                                    Actions
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($helbDeductions as $helbDeduction)

                                @php

                                    $employee = $helbDeduction->employee;

                                    $employeeName = $employee
                                        ? trim(
                                            ($employee->first_name ?? '') . ' ' .
                                            ($employee->middle_name ?? '') . ' ' .
                                            ($employee->last_name ?? '')
                                        )
                                        : 'Unknown Employee';

                                    $initials = collect(
                                        preg_split('/\s+/', $employeeName)
                                    )
                                        ->filter()
                                        ->take(2)
                                        ->map(
                                            fn ($name) => strtoupper(
                                                substr($name, 0, 1)
                                            )
                                        )
                                        ->implode('');

                                    $statusClass = match ($helbDeduction->status) {
                                        'active' => 'kp-badge-active',
                                        'inactive' => 'kp-badge-inactive',
                                        'completed' => 'kp-badge-completed',
                                        'cancelled' => 'kp-badge-cancelled',
                                        default => 'kp-badge-inactive',
                                    };

                                    $statusIcon = match ($helbDeduction->status) {
                                        'active' => 'fa-circle-check',
                                        'inactive' => 'fa-circle-pause',
                                        'completed' => 'fa-check-double',
                                        'cancelled' => 'fa-circle-xmark',
                                        default => 'fa-circle-question',
                                    };

                                @endphp

                                <tr>

                                    {{-- Employee --}}
                                    <td>

                                        <div class="kp-employee">

                                            <div class="kp-avatar">
                                                {{ $initials ?: '?' }}
                                            </div>

                                            <div>

                                                <div class="kp-employee-name">
                                                    {{ $employeeName }}
                                                </div>

                                                @if ($employee?->employee_number)

                                                    <div class="kp-employee-number">
                                                        {{ $employee->employee_number }}
                                                    </div>

                                                @endif

                                            </div>

                                        </div>

                                    </td>

                                    {{-- HELB Account --}}
                                    <td>

                                        @if ($helbDeduction->helb_account_number)

                                            <span class="kp-reference">
                                                {{ $helbDeduction->helb_account_number }}
                                            </span>

                                        @else

                                            <span class="kp-muted">
                                                Not provided
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Loan Reference --}}
                                    <td>

                                        @if ($helbDeduction->loan_reference)

                                            <span class="kp-reference">
                                                {{ $helbDeduction->loan_reference }}
                                            </span>

                                        @else

                                            <span class="kp-muted">
                                                —
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Deduction --}}
                                    <td>

                                        <span class="kp-money">
                                            KSh
                                            {{ number_format(
                                                (float) $helbDeduction->deduction_amount,
                                                2
                                            ) }}
                                        </span>

                                    </td>

                                    {{-- Outstanding --}}
                                    <td>

                                        @if (
                                            (float) ($helbDeduction->outstanding_balance ?? 0) > 0
                                        )

                                            <span class="kp-outstanding">
                                                KSh
                                                {{ number_format(
                                                    (float) $helbDeduction->outstanding_balance,
                                                    2
                                                ) }}
                                            </span>

                                        @else

                                            <span class="kp-muted">
                                                KSh 0.00
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Start Date --}}
                                    <td>

                                        <span class="kp-date">
                                            {{ $helbDeduction->start_date?->format('d M Y') ?? '—' }}
                                        </span>

                                    </td>

                                    {{-- Type --}}
                                    <td>

                                        @if ($helbDeduction->is_recurring)

                                            <span class="kp-recurring">
                                                <i class="fa-solid fa-arrows-rotate"></i>
                                                Recurring
                                            </span>

                                        @else

                                            <span class="kp-one-time">
                                                <i class="fa-solid fa-circle-dot"></i>
                                                One-time
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Status --}}
                                    <td>

                                        <span class="kp-badge {{ $statusClass }}">

                                            <i class="fa-solid {{ $statusIcon }}"></i>

                                            {{ ucfirst($helbDeduction->status) }}

                                        </span>

                                    </td>

                                    {{-- Actions --}}
                                    <td>

                                        <div class="kp-actions">

                                            {{-- View --}}
                                            <a
                                                href="{{ route(
                                                    'helb-deductions.show',
                                                    $helbDeduction
                                                ) }}"
                                                class="kp-action-btn"
                                                title="View HELB deduction"
                                                aria-label="View HELB deduction"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                                View
                                            </a>

                                            {{-- Edit --}}
                                            <a
                                                href="{{ route(
                                                    'helb-deductions.edit',
                                                    $helbDeduction
                                                ) }}"
                                                class="kp-action-btn"
                                                title="Edit HELB deduction"
                                                aria-label="Edit HELB deduction"
                                            >
                                                <i class="fa-solid fa-pen"></i>
                                                Edit
                                            </a>

                                            {{-- More --}}
                                            <details class="kp-dropdown">

                                                <summary
                                                    class="kp-action-btn"
                                                    title="More HELB actions"
                                                    aria-label="More HELB actions"
                                                >
                                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                                    More
                                                </summary>

                                                <div class="kp-dropdown-menu">

                                                    {{-- Activate --}}
                                                    @if ($helbDeduction->status !== 'active')

                                                        <form
                                                            method="POST"
                                                            action="{{ route(
                                                                'helb-deductions.activate',
                                                                $helbDeduction
                                                            ) }}"
                                                        >

                                                            @csrf

                                                            <button
                                                                type="submit"
                                                                class="kp-dropdown-item"
                                                            >
                                                                <i class="fa-solid fa-circle-check"></i>
                                                                Activate
                                                            </button>

                                                        </form>

                                                    @endif

                                                    {{-- Deactivate --}}
                                                    @if ($helbDeduction->status === 'active')

                                                        <form
                                                            method="POST"
                                                            action="{{ route(
                                                                'helb-deductions.deactivate',
                                                                $helbDeduction
                                                            ) }}"
                                                        >

                                                            @csrf

                                                            <button
                                                                type="submit"
                                                                class="kp-dropdown-item"
                                                            >
                                                                <i class="fa-solid fa-circle-pause"></i>
                                                                Deactivate
                                                            </button>

                                                        </form>

                                                    @endif

                                                    {{-- Complete --}}
                                                    @if (
                                                        $helbDeduction->status !== 'completed' &&
                                                        (float) ($helbDeduction->outstanding_balance ?? 0) > 0
                                                    )

                                                        <form
                                                            method="POST"
                                                            action="{{ route(
                                                                'helb-deductions.complete',
                                                                $helbDeduction
                                                            ) }}"
                                                            onsubmit="return confirm(
                                                                'Mark this HELB deduction as completed? This will set the outstanding balance to zero.'
                                                            )"
                                                        >

                                                            @csrf

                                                            <button
                                                                type="submit"
                                                                class="kp-dropdown-item"
                                                            >
                                                                <i class="fa-solid fa-check-double"></i>
                                                                Mark Completed
                                                            </button>

                                                        </form>

                                                    @endif

                                                    {{-- Delete --}}
                                                    <form
                                                        method="POST"
                                                        action="{{ route(
                                                            'helb-deductions.destroy',
                                                            $helbDeduction
                                                        ) }}"
                                                        onsubmit="return confirm(
                                                            'Are you sure you want to delete this HELB deduction record? This action cannot be undone.'
                                                        )"
                                                    >

                                                        @csrf
                                                        @method('DELETE')

                                                        <button
                                                            type="submit"
                                                            class="kp-dropdown-item danger"
                                                        >
                                                            <i class="fa-solid fa-trash"></i>
                                                            Delete
                                                        </button>

                                                    </form>

                                                </div>

                                            </details>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- ==================================================
                     PAGINATION
                =================================================== --}}
                @if ($helbDeductions->hasPages())

                    <div class="kp-pagination">

                        <div class="kp-pagination-info">

                            Showing
                            <strong>
                                {{ $helbDeductions->firstItem() }}
                            </strong>

                            to

                            <strong>
                                {{ $helbDeductions->lastItem() }}
                            </strong>

                            of

                            <strong>
                                {{ $helbDeductions->total() }}
                            </strong>

                            records

                        </div>

                        <div class="kp-pagination-links">

                            {{-- Previous --}}
                            @if ($helbDeductions->onFirstPage())

                                <span aria-disabled="true">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </span>

                            @else

                                <a
                                    href="{{ $helbDeductions->previousPageUrl() }}"
                                    aria-label="Previous page"
                                    title="Previous page"
                                >
                                    <i class="fa-solid fa-chevron-left"></i>
                                </a>

                            @endif

                            {{-- Page Numbers --}}
                            @foreach (
                                $helbDeductions->getUrlRange(
                                    max(1, $helbDeductions->currentPage() - 2),
                                    min(
                                        $helbDeductions->lastPage(),
                                        $helbDeductions->currentPage() + 2
                                    )
                                ) as $page => $url
                            )

                                @if ($page == $helbDeductions->currentPage())

                                    <span aria-current="page">
                                        {{ $page }}
                                    </span>

                                @else

                                    <a
                                        href="{{ $url }}"
                                        aria-label="Go to page {{ $page }}"
                                    >
                                        {{ $page }}
                                    </a>

                                @endif

                            @endforeach

                            {{-- Next --}}
                            @if ($helbDeductions->hasMorePages())

                                <a
                                    href="{{ $helbDeductions->nextPageUrl() }}"
                                    aria-label="Next page"
                                    title="Next page"
                                >
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>

                            @else

                                <span aria-disabled="true">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </span>

                            @endif

                        </div>

                    </div>

                @endif

            @else

                {{-- ==================================================
                     EMPTY STATE
                =================================================== --}}
                <div class="kp-empty">

                    <div class="kp-empty-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>

                    <h3 class="kp-empty-title">
                        No HELB deductions found
                    </h3>

                    <p class="kp-empty-text">
                        There are no HELB deduction records matching your
                        current filters. Create a HELB deduction to begin
                        tracking employee loan repayments through payroll.
                    </p>

                    <div class="kp-empty-actions">

                        <a
                            href="{{ route('helb-deductions.assignment') }}"
                            class="kp-btn kp-btn-secondary"
                        >
                            <i class="fa-solid fa-user-check"></i>
                            Assign HELB
                        </a>

                        <a
                            href="{{ route('helb-deductions.create') }}"
                            class="kp-btn kp-btn-primary"
                        >
                            <i class="fa-solid fa-plus"></i>
                            Add HELB Deduction
                        </a>

                    </div>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>