<x-app-layout title="Employees">

    <style>
        /* ================================================================
           DIETERAI PAYROLL — EMPLOYEES
           Professional compact 16px UI
        ================================================================= */

        .kp-employees-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 30px;
            color: #243746;
            font-size: 16px;
        }

        /* PAGE HEADER */

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 16px;
        }

        .kp-page-heading {
            min-width: 0;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: #71808c;
            font-size: 14px;
            font-weight: 600;
        }

        .kp-breadcrumb span:last-child {
            color: #0d4154;
            font-weight: 800;
        }

        .kp-page-title {
            margin: 0;
            color: #0d4154;
            font-size: 27px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: #6c7d86;
            font-size: 16px;
            line-height: 1.5;
        }

        /* HEADER ACTIONS */

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            flex-shrink: 0;
        }

        .kp-primary-btn,
        .kp-import-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 0 16px;
            border: 1px solid #0d4154;
            border-radius: 9px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: all .18s ease;
        }

        .kp-primary-btn {
            background: linear-gradient(135deg, #0d4154, #15566c);
            color: #fff;
            box-shadow: 0 6px 14px rgba(13, 65, 84, .16);
        }

        .kp-primary-btn:hover {
            background: linear-gradient(135deg, #092f3e, #0d4154);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(13, 65, 84, .22);
        }

        .kp-import-btn {
            border-color: #b8d0d9;
            background: linear-gradient(135deg, #f4f9fb, #eaf3f6);
            color: #0d4154;
            box-shadow: 0 4px 11px rgba(13, 65, 84, .07);
        }

        .kp-import-btn:hover {
            border-color: #0d4154;
            background: #e4f0f4;
            color: #092f3e;
            transform: translateY(-1px);
            box-shadow: 0 7px 15px rgba(13, 65, 84, .12);
        }

        .kp-primary-btn:focus-visible,
        .kp-import-btn:focus-visible {
            outline: 3px solid rgba(13, 65, 84, .25);
            outline-offset: 3px;
        }

        /* STATISTICS */

        .kp-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 15px;
        }

        .kp-stat-card {
            position: relative;
            overflow: hidden;
            min-height: 118px;
            padding: 18px 18px 17px 21px;
            border: 1px solid #dbe6ea;
            border-radius: 13px;
            background:
                radial-gradient(circle at 100% 0%, rgba(13, 65, 84, .07), transparent 42%),
                #fff;
            box-shadow: 0 7px 18px rgba(18, 45, 57, .065),
                        0 1px 2px rgba(18, 45, 57, .04);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .kp-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 24px rgba(18, 45, 57, .09),
                        0 2px 4px rgba(18, 45, 57, .04);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #0d4154;
        }

        .kp-stat-card::after {
            content: "";
            position: absolute;
            right: -26px;
            bottom: -35px;
            width: 95px;
            height: 95px;
            border-radius: 50%;
            background: rgba(13, 65, 84, .035);
        }

        .kp-stat-card.active::before {
            background: #23865b;
        }

        .kp-stat-card.active::after {
            background: rgba(35, 134, 91, .045);
        }

        .kp-stat-card.inactive::before {
            background: #87939b;
        }

        .kp-stat-card.inactive::after {
            background: rgba(135, 147, 155, .05);
        }

        .kp-stat-card.payroll::before {
            background: #6a7e88;
        }

        .kp-stat-label {
            position: relative;
            z-index: 1;
            margin-bottom: 8px;
            color: #687983;
            font-size: 15px;
            font-weight: 700;
        }

        .kp-stat-value {
            position: relative;
            z-index: 1;
            color: #0d4154;
            font-size: 27px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .kp-stat-card.active .kp-stat-value {
            color: #19744d;
        }

        .kp-stat-note {
            position: relative;
            z-index: 1;
            margin-top: 7px;
            color: #84929a;
            font-size: 14px;
        }

        .kp-stat-card.payroll .kp-stat-value {
            font-size: 22px;
        }

        /* ALERTS */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 15px;
            border: 1px solid #cce3d7;
            border-radius: 10px;
            background: linear-gradient(135deg, #f4fbf7, #eef9f4);
            color: #216044;
            font-size: 15px;
            box-shadow: 0 3px 10px rgba(33, 96, 68, .04);
        }

        .kp-alert.error {
            border-color: #edcccc;
            background: linear-gradient(135deg, #fff7f7, #fff1f1);
            color: #9c3434;
        }

        .kp-alert-icon {
            flex: 0 0 auto;
            margin-top: 1px;
        }

        /* FILTER CARD */

        .kp-filter-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 15px;
            padding: 18px;
            border: 1px solid #dbe6ea;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(18, 45, 57, .055),
                        0 1px 2px rgba(18, 45, 57, .03);
        }

        .kp-filter-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0d4154, #397c90, #0d4154);
        }

        .kp-filter-header {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 14px;
            color: #0d4154;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-filter-header-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            border-radius: 8px;
            background: #edf5f7;
            color: #0d4154;
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns: minmax(260px, 2fr) repeat(3, minmax(150px, 1fr)) auto;
            gap: 11px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #41535e;
            font-size: 15px;
            font-weight: 700;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #ccd9df;
            border-radius: 8px;
            background: #fff;
            color: #263944;
            font-family: inherit;
            font-size: 15px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .kp-input::placeholder {
            color: #9aa6ad;
        }

        .kp-input:hover,
        .kp-select:hover {
            border-color: #afc1c9;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-search-wrap {
            position: relative;
        }

        .kp-search-wrap svg {
            position: absolute;
            left: 12px;
            top: 50%;
            width: 18px;
            height: 18px;
            color: #7c8b94;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .kp-search-wrap .kp-input {
            padding-left: 39px;
        }

        .kp-filter-actions {
            display: flex;
            gap: 7px;
        }

        .kp-filter-btn,
        .kp-clear-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 15px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: all .15s ease;
        }

        .kp-filter-btn {
            border: 1px solid #0d4154;
            background: #0d4154;
            color: #fff;
        }

        .kp-filter-btn:hover {
            background: #092f3e;
            border-color: #092f3e;
        }

        .kp-clear-btn {
            border: 1px solid #ccd9df;
            background: #fff;
            color: #4e616c;
        }

        .kp-clear-btn:hover {
            border-color: #9eafb8;
            background: #f5f8f9;
            color: #0d4154;
        }

        /* TABLE CARD */

        .kp-table-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #dbe6ea;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 7px 20px rgba(18, 45, 57, .065),
                        0 1px 2px rgba(18, 45, 57, .03);
        }

        .kp-table-card::before {
            content: "";
            display: block;
            height: 4px;
            background: linear-gradient(90deg, #0d4154, #397c90, #0d4154);
        }

        .kp-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 17px;
            border-bottom: 1px solid #e3eaed;
            background: linear-gradient(180deg, #fff, #fbfcfd);
        }

        .kp-table-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-table-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #edf5f7;
            color: #0d4154;
        }

        .kp-table-title {
            color: #0d4154;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-table-count {
            margin-top: 2px;
            color: #71808c;
            font-size: 14px;
        }

        .kp-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 1080px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 13px;
            border-bottom: 1px solid #dce5e9;
            background: #f6f9fa;
            color: #51636d;
            font-size: 14px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .3px;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 14px 13px;
            border-bottom: 1px solid #edf1f3;
            color: #354852;
            font-size: 15px;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #f8fbfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* EMPLOYEE */

        .kp-employee {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 230px;
        }

        .kp-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            border: 1px solid #c7d9df;
            border-radius: 10px;
            background: linear-gradient(135deg, #edf5f7, #e5f0f3);
            color: #0d4154;
            font-size: 14px;
            font-weight: 800;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.7);
        }

        .kp-employee-name {
            color: #173b4a;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kp-employee-number {
            margin-top: 3px;
            color: #7b8992;
            font-size: 13px;
        }

        .kp-secondary {
            margin-top: 3px;
            color: #788791;
            font-size: 13px;
        }

        /* STATUS BADGES */

        .kp-badge {
            display: inline-flex;
            align-items: center;
            min-height: 27px;
            padding: 3px 9px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-badge.active {
            border-color: #bfe2d0;
            background: #edf9f3;
            color: #1e774d;
        }

        .kp-badge.inactive {
            border-color: #d8dee2;
            background: #f4f6f7;
            color: #68757d;
        }

        .kp-badge.suspended {
            border-color: #ead9a7;
            background: #fff9e9;
            color: #876718;
        }

        .kp-badge.terminated,
        .kp-badge.resigned {
            border-color: #efcccc;
            background: #fff3f3;
            color: #a43b3b;
        }

        .kp-badge.retired {
            border-color: #cddce4;
            background: #f1f6f8;
            color: #486673;
        }

        /* SALARY */

        .kp-salary {
            color: #173b4a;
            font-size: 15px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* ROW ACTIONS */

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
            white-space: nowrap;
        }

        .kp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid #d5e0e4;
            border-radius: 7px;
            background: #fff;
            color: #52656f;
            text-decoration: none;
            cursor: pointer;
            transition: all .15s ease;
        }

        .kp-action:hover {
            border-color: #9eb6c0;
            background: #f2f7f9;
            color: #0d4154;
            transform: translateY(-1px);
        }

        .kp-action.primary:hover {
            border-color: #0d4154;
            background: #0d4154;
            color: #fff;
        }

        .kp-action.danger:hover {
            border-color: #c85b5b;
            background: #fff3f3;
            color: #a43b3b;
        }

        .kp-action.success:hover {
            border-color: #3c936c;
            background: #effaf4;
            color: #28744f;
        }

        /* EMPTY STATE */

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
            border: 1px solid #d8e6ea;
            border-radius: 14px;
            background: linear-gradient(135deg, #edf5f7, #f6fafb);
            color: #0d4154;
            box-shadow: 0 5px 14px rgba(13,65,84,.06);
        }

        .kp-empty-title {
            margin-bottom: 5px;
            color: #274552;
            font-size: 18px;
            font-weight: 800;
        }

        .kp-empty-text {
            margin-bottom: 18px;
            color: #788791;
            font-size: 15px;
        }

        /* PAGINATION */

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 17px;
            border-top: 1px solid #e3eaed;
            background: #fbfcfd;
        }

        .kp-pagination-summary {
            color: #75838c;
            font-size: 14px;
        }

        .kp-pagination-links {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .kp-pagination-links a,
        .kp-pagination-links span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 33px;
            height: 33px;
            padding: 0 8px;
            border: 1px solid #d5e0e4;
            border-radius: 7px;
            color: #50646e;
            background: #fff;
            font-size: 14px;
            text-decoration: none;
        }

        .kp-pagination-links a:hover {
            border-color: #0d4154;
            color: #0d4154;
        }

        .kp-pagination-links span[aria-current="page"] {
            border-color: #0d4154;
            background: #0d4154;
            color: #fff;
        }

        .kp-pagination-links span[aria-disabled="true"] {
            opacity: .5;
        }

        /* RESPONSIVE */

        @media (max-width: 1280px) {
            .kp-filter-grid {
                grid-template-columns: minmax(240px, 2fr) repeat(2, minmax(150px, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-start;
            }
        }

        @media (max-width: 1200px) {
            .kp-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .kp-employees-page {
                padding: 7px 8px 20px;
            }

            .kp-page-header {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-header-actions > a {
                flex: 1 1 auto;
            }

            .kp-stats-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                width: 100%;
                grid-column: auto;
            }

            .kp-filter-btn,
            .kp-clear-btn {
                flex: 1;
            }

            .kp-table-header {
                align-items: flex-start;
            }

            .kp-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-pagination-links {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 420px) {
            .kp-header-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-header-actions > a {
                width: 100%;
            }
        }
    </style>

    <div class="kp-employees-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">

            <div class="kp-page-heading">
                <div class="kp-breadcrumb">
                    <span>Payroll</span>
                    <span>/</span>
                    <span>Employees</span>
                </div>

                <h1 class="kp-page-title">Employees</h1>

                <p class="kp-page-subtitle">
                    Manage employee records, employment details and payroll information.
                </p>
            </div>

            {{-- HEADER ACTIONS --}}
            <div class="kp-header-actions">

                <a
                    href="{{ route('employees.import.form') }}"
                    class="kp-import-btn"
                    title="Import multiple employees using an Excel or CSV file"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <path d="M14 2v6h6"></path>
                        <path d="M12 18v-6"></path>
                        <path d="m9 15 3 3 3-3"></path>
                    </svg>

                    Bulk Import
                </a>

                <a
                    href="{{ route('employees.create') }}"
                    class="kp-primary-btn"
                >
                    <svg width="17" height="17" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>

                    Add Employee
                </a>

            </div>

        </div>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="kp-alert">
                <span class="kp-alert-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                </span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="kp-alert error">
                <span class="kp-alert-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- STATISTICS --}}
        <div class="kp-stats-grid">

            <div class="kp-stat-card">
                <div class="kp-stat-label">Total Employees</div>
                <div class="kp-stat-value">{{ number_format($totalEmployees) }}</div>
                <div class="kp-stat-note">All employee records</div>
            </div>

            <div class="kp-stat-card active">
                <div class="kp-stat-label">Active Employees</div>
                <div class="kp-stat-value">{{ number_format($activeEmployees) }}</div>
                <div class="kp-stat-note">Currently employed</div>
            </div>

            <div class="kp-stat-card inactive">
                <div class="kp-stat-label">Inactive / Exited</div>
                <div class="kp-stat-value">
                    {{ number_format(
                        $inactiveEmployees
                        + $terminatedEmployees
                        + $resignedEmployees
                        + $retiredEmployees
                    ) }}
                </div>
                <div class="kp-stat-note">Former or inactive employees</div>
            </div>

            <div class="kp-stat-card payroll">
                <div class="kp-stat-label">Monthly Basic Payroll</div>
                <div class="kp-stat-value">
                    KES {{ number_format((float) $totalMonthlyBasicSalary, 2) }}
                </div>
                <div class="kp-stat-note">Active monthly employees</div>
            </div>

        </div>

        {{-- FILTERS --}}
        <div class="kp-filter-card">

            <div class="kp-filter-header">
                <span class="kp-filter-header-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h16"></path>
                        <path d="M7 12h10"></path>
                        <path d="M10 19h4"></path>
                    </svg>
                </span>
                Employee Filters
            </div>

            <form method="GET" action="{{ route('employees.index') }}">
                <div class="kp-filter-grid">

                    <div class="kp-field">
                        <label for="search">Search Employees</label>

                        <div class="kp-search-wrap">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ request('search') }}"
                                class="kp-input"
                                placeholder="Name, employee number, ID, KRA PIN..."
                            >
                        </div>
                    </div>

                    <div class="kp-field">
                        <label for="status">Status</label>

                        <select id="status" name="status" class="kp-select">
                            <option value="">All statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                            <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
                            <option value="terminated" @selected(request('status') === 'terminated')>Terminated</option>
                            <option value="resigned" @selected(request('status') === 'resigned')>Resigned</option>
                            <option value="retired" @selected(request('status') === 'retired')>Retired</option>
                        </select>
                    </div>

                    <div class="kp-field">
                        <label for="employment_type">Employment Type</label>

                        <select id="employment_type" name="employment_type" class="kp-select">
                            <option value="">All types</option>

                            @foreach ([
                                'permanent' => 'Permanent',
                                'contract' => 'Contract',
                                'casual' => 'Casual',
                                'part_time' => 'Part Time',
                                'intern' => 'Intern',
                                'apprentice' => 'Apprentice',
                                'temporary' => 'Temporary',
                            ] as $value => $label)
                                <option
                                    value="{{ $value }}"
                                    @selected(request('employment_type') === $value)
                                >
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kp-field">
                        <label for="department">Department</label>

                        <select id="department" name="department" class="kp-select">
                            <option value="">All departments</option>

                            @foreach ($departments as $department)
                                <option
                                    value="{{ $department }}"
                                    @selected(request('department') === $department)
                                >
                                    {{ $department }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kp-filter-actions">
                        <button type="submit" class="kp-filter-btn">
                            Filter
                        </button>

                        @if (request()->hasAny([
                            'search',
                            'status',
                            'employment_type',
                            'department',
                            'pay_frequency',
                        ]))
                            <a href="{{ route('employees.index') }}" class="kp-clear-btn">
                                Clear
                            </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>

        {{-- EMPLOYEE TABLE --}}
        <div class="kp-table-card">

            <div class="kp-table-header">
                <div class="kp-table-heading">

                    <span class="kp-table-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>

                    <div>
                        <div class="kp-table-title">Employee Directory</div>
                        <div class="kp-table-count">
                            Showing
                            {{ $employees->firstItem() ?? 0 }}
                            -
                            {{ $employees->lastItem() ?? 0 }}
                            of
                            {{ number_format($employees->total()) }}
                            employees
                        </div>
                    </div>

                </div>
            </div>

            @if ($employees->count())

                <div class="kp-table-scroll">
                    <table class="kp-table">

                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Department / Position</th>
                                <th>Contact</th>
                                <th>Employment</th>
                                <th>Basic Salary</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($employees as $employee)
                                <tr>

                                    {{-- EMPLOYEE --}}
                                    <td>
                                        <div class="kp-employee">

                                            <div class="kp-avatar">
                                                {{ $employee->initials }}
                                            </div>

                                            <div>
                                                <div class="kp-employee-name">
                                                    {{ $employee->full_name }}
                                                </div>

                                                <div class="kp-employee-number">
                                                    {{ $employee->employee_number }}
                                                </div>

                                                @if ($employee->kra_pin)
                                                    <div class="kp-secondary">
                                                        KRA: {{ $employee->kra_pin }}
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                    </td>

                                    {{-- DEPARTMENT / POSITION --}}
                                    <td>
                                        <strong>
                                            {{ $employee->job_title ?: 'No position assigned' }}
                                        </strong>

                                        @if ($employee->department)
                                            <div class="kp-secondary">
                                                {{ $employee->department }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- CONTACT --}}
                                    <td>
                                        @if ($employee->phone)
                                            <div>{{ $employee->phone }}</div>
                                        @endif

                                        @if ($employee->email)
                                            <div class="kp-secondary">
                                                {{ $employee->email }}
                                            </div>
                                        @endif

                                        @if (! $employee->phone && ! $employee->email)
                                            <span class="kp-secondary">No contact details</span>
                                        @endif
                                    </td>

                                    {{-- EMPLOYMENT --}}
                                    <td>
                                        <strong>{{ $employee->employment_type_label }}</strong>

                                        <div class="kp-secondary">
                                            Since {{ $employee->formatted_employment_date ?: '—' }}
                                        </div>
                                    </td>

                                    {{-- SALARY --}}
                                    <td>
                                        <div class="kp-salary">
                                            {{ $employee->formatted_basic_salary }}
                                        </div>

                                        <div class="kp-secondary">
                                            {{ $employee->pay_frequency_label }}
                                        </div>
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="kp-badge {{ $employee->status }}">
                                            {{ $employee->status_label }}
                                        </span>
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td>
                                        <div class="kp-actions">

                                            <a
                                                href="{{ route('employees.show', $employee) }}"
                                                class="kp-action primary"
                                                title="View employee"
                                                aria-label="View employee"
                                            >
                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor" stroke-width="2"
                                                     stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </a>

                                            <a
                                                href="{{ route('employees.edit', $employee) }}"
                                                class="kp-action"
                                                title="Edit employee"
                                                aria-label="Edit employee"
                                            >
                                                <svg width="16" height="16" viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor" stroke-width="2"
                                                     stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 20h9"></path>
                                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                                </svg>
                                            </a>

                                            @if ($employee->status !== 'active')

                                                <form
                                                    method="POST"
                                                    action="{{ route('employees.activate', $employee) }}"
                                                    onsubmit="return confirm('Activate this employee?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action success"
                                                        title="Activate employee"
                                                        aria-label="Activate employee"
                                                    >
                                                        <svg width="16" height="16" viewBox="0 0 24 24"
                                                             fill="none" stroke="currentColor" stroke-width="2"
                                                             stroke-linecap="round" stroke-linejoin="round">
                                                            <path d="M20 6 9 17l-5-5"></path>
                                                        </svg>
                                                    </button>
                                                </form>

                                            @else

                                                <form
                                                    method="POST"
                                                    action="{{ route('employees.deactivate', $employee) }}"
                                                    onsubmit="return confirm('Deactivate this employee?')"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action danger"
                                                        title="Deactivate employee"
                                                        aria-label="Deactivate employee"
                                                    >
                                                        <svg width="16" height="16" viewBox="0 0 24 24"
                                                             fill="none" stroke="currentColor" stroke-width="2"
                                                             stroke-linecap="round" stroke-linejoin="round">
                                                            <circle cx="12" cy="12" r="9"></circle>
                                                            <path d="M8 12h8"></path>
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

                {{-- PAGINATION --}}
                @if ($employees->hasPages())
                    <div class="kp-pagination">

                        <div class="kp-pagination-summary">
                            Page {{ $employees->currentPage() }}
                            of {{ $employees->lastPage() }}
                        </div>

                        <div class="kp-pagination-links">
                            {{ $employees->onEachSide(1)->links() }}
                        </div>

                    </div>
                @endif

            @else

                {{-- EMPTY STATE --}}
                <div class="kp-empty">

                    <div class="kp-empty-icon">
                        <svg width="27" height="27" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>

                    <div class="kp-empty-title">No employees found</div>

                    <div class="kp-empty-text">
                        @if (request()->hasAny([
                            'search',
                            'status',
                            'employment_type',
                            'department',
                            'pay_frequency',
                        ]))
                            No employees match your current filters.
                        @else
                            Start by adding your first employee or importing a prepared employee spreadsheet.
                        @endif
                    </div>

                    @if (request()->hasAny([
                        'search',
                        'status',
                        'employment_type',
                        'department',
                        'pay_frequency',
                    ]))

                        <a href="{{ route('employees.index') }}" class="kp-primary-btn">
                            Clear Filters
                        </a>

                    @else

                        <div class="kp-header-actions" style="justify-content: center;">
                            <a href="{{ route('employees.import.form') }}" class="kp-import-btn">
                                <svg width="17" height="17" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <path d="M14 2v6h6"></path>
                                    <path d="M12 18v-6"></path>
                                    <path d="m9 15 3 3 3-3"></path>
                                </svg>
                                Bulk Import
                            </a>

                            <a href="{{ route('employees.create') }}" class="kp-primary-btn">
                                <svg width="17" height="17" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2.2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 5v14"></path>
                                    <path d="M5 12h14"></path>
                                </svg>
                                Add Employee
                            </a>
                        </div>

                    @endif

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
