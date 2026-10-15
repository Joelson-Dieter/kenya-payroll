<x-app-layout title="Employee Pension Enrollments">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-success: #15803d;
            --kp-success-soft: #ecfdf3;
            --kp-danger: #b42318;
            --kp-danger-soft: #fef3f2;
            --kp-warning: #a15c00;
            --kp-warning-soft: #fff7e6;
            --kp-shadow: 0 12px 30px rgba(13, 65, 84, .08);
            --kp-shadow-soft: 0 5px 18px rgba(13, 65, 84, .06);
        }

        .kp-pension-enrollments-page {
            width: 100%;
            max-width: none;
            padding: 18px 20px 34px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-pension-enrollments-page *,
        .kp-pension-enrollments-page input,
        .kp-pension-enrollments-page select,
        .kp-pension-enrollments-page button {
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .kp-header-left {
            min-width: 0;
        }

        .kp-breadcrumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 8px;
            color: var(--kp-muted);
            font-size: 14px !important;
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
            color: #9aabb1;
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

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 27px !important;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-subtitle {
            margin: 6px 0 0;
            max-width: 780px;
            color: var(--kp-muted);
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            padding-top: 27px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            box-shadow: 0 7px 16px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
        }

        .kp-btn-danger {
            color: #fff;
            background: var(--kp-danger);
        }

        .kp-btn-danger:hover {
            background: #8f1d14;
        }

        .kp-btn-success {
            color: #fff;
            background: var(--kp-success);
        }

        .kp-btn-success:hover {
            background: #11632f;
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 17px;
            padding: 13px 15px;
            border: 1px solid;
            border-radius: 10px;
            line-height: 1.45;
        }

        .kp-alert-success {
            color: #126534;
            background: var(--kp-success-soft);
            border-color: #b7ebc9;
        }

        .kp-alert-danger {
            color: #9c2017;
            background: var(--kp-danger-soft);
            border-color: #f2c3bf;
        }

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 17px;
        }

        .kp-stat-card {
            position: relative;
            overflow: hidden;
            padding: 16px 17px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow-soft);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--kp-primary);
        }

        .kp-stat-label {
            color: var(--kp-muted);
            font-size: 13px !important;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .kp-stat-value {
            margin-top: 5px;
            color: var(--kp-primary-dark);
            font-size: 25px !important;
            font-weight: 800;
            line-height: 1.1;
        }

        .kp-stat-note {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px !important;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow-soft);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--kp-primary);
        }

        .kp-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 20px;
            border-bottom: 1px solid #e7eef0;
        }

        .kp-card-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 800;
        }

        .kp-card-title i {
            color: var(--kp-primary);
        }

        .kp-card-description {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px !important;
            line-height: 1.45;
        }

        .kp-card-body {
            padding: 18px 20px 20px;
        }

        .kp-filters {
            display: grid;
            grid-template-columns: minmax(250px, 1fr) 220px auto;
            gap: 10px;
            align-items: end;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #29434d;
            font-size: 14px !important;
            font-weight: 700;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            min-height: 43px;
            padding: 9px 12px;
            border: 1px solid #cbd9de;
            border-radius: 9px;
            background: #fff;
            color: var(--kp-text);
            outline: none;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 11px;
            border-bottom: 1px solid #dce7ea;
            background: #f6f9fa;
            color: #526a73;
            text-align: left;
            font-size: 13px !important;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .035em;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 13px 11px;
            border-bottom: 1px solid #edf2f3;
            color: var(--kp-text);
            vertical-align: middle;
        }

        .kp-table tbody tr:hover {
            background: #fbfdfe;
        }

        .kp-employee-name {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-secondary-text {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px !important;
        }

        .kp-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px !important;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-badge-active {
            color: #126534;
            background: var(--kp-success-soft);
        }

        .kp-badge-inactive {
            color: #8f241b;
            background: var(--kp-danger-soft);
        }

        .kp-badge-neutral {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .kp-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            color: var(--kp-primary);
            background: #fff;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .kp-icon-btn:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd1d7;
            transform: translateY(-1px);
        }

        .kp-icon-btn-danger {
            color: var(--kp-danger);
        }

        .kp-icon-btn-danger:hover {
            background: var(--kp-danger-soft);
            border-color: #edc2be;
        }

        .kp-empty {
            padding: 45px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin-bottom: 12px;
            border-radius: 50%;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            font-size: 23px !important;
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 520px;
            margin: 7px auto 16px;
            color: var(--kp-muted);
            line-height: 1.5;
        }

        .kp-pagination {
            padding-top: 17px;
        }

        .kp-pagination nav {
            display: flex;
            justify-content: center;
        }

        @media (max-width: 1100px) {
            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filters {
                grid-template-columns: 1fr 1fr;
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 760px) {
            .kp-pension-enrollments-page {
                padding: 14px 12px 25px;
            }

            .kp-page-header {
                flex-direction: column;
            }

            .kp-header-actions {
                padding-top: 0;
                justify-content: flex-start;
            }

            .kp-stat-grid {
                grid-template-columns: 1fr;
            }

            .kp-filters {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-card-header,
            .kp-card-body {
                padding-left: 15px;
                padding-right: 15px;
            }
        }
    </style>

    @php
        $totalEnrollments = $enrollments->total();

        $activeEnrollments = $enrollments->getCollection()
            ->where('is_active', true)
            ->count();

        $inactiveEnrollments = $enrollments->getCollection()
            ->where('is_active', false)
            ->count();

        $filteredScheme = request('scheme_id');
    @endphp

    <div class="kp-pension-enrollments-page">

        {{-- Header --}}
        <div class="kp-page-header">

            <div class="kp-header-left">

                <div class="kp-breadcrumbs">
                    <a href="{{ route('pension-schemes.index') }}">
                        Pension Schemes
                    </a>

                    <span class="kp-breadcrumb-separator">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>

                    <span>Employee Enrollments</span>
                </div>

                <div class="kp-eyebrow">
                    <i class="fa-solid fa-users"></i>
                    PENSION ADMINISTRATION
                </div>

                <h1 class="kp-page-title">
                    Employee Pension Enrollments
                </h1>

                <p class="kp-page-subtitle">
                    Manage employees enrolled in pension and provident fund schemes,
                    including membership details, contribution structures and enrollment status.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('pension-schemes.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-building-columns"></i>
                    Pension Schemes
                </a>

                <a
                    href="{{ route('employee-pension-enrollments.create') }}"
                    class="kp-btn kp-btn-primary"
                >
                    <i class="fa-solid fa-user-plus"></i>
                    Enroll Employee
                </a>

            </div>

        </div>

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Summary --}}
        <div class="kp-stat-grid">

            <div class="kp-stat-card">
                <div class="kp-stat-label">
                    Search Results
                </div>

                <div class="kp-stat-value">
                    {{ number_format($totalEnrollments) }}
                </div>

                <div class="kp-stat-note">
                    Enrollment records found
                </div>
            </div>

            <div class="kp-stat-card">
                <div class="kp-stat-label">
                    Active
                </div>

                <div class="kp-stat-value">
                    {{ number_format($activeEnrollments) }}
                </div>

                <div class="kp-stat-note">
                    Active records on this page
                </div>
            </div>

            <div class="kp-stat-card">
                <div class="kp-stat-label">
                    Inactive
                </div>

                <div class="kp-stat-value">
                    {{ number_format($inactiveEnrollments) }}
                </div>

                <div class="kp-stat-note">
                    Inactive records on this page
                </div>
            </div>

            <div class="kp-stat-card">
                <div class="kp-stat-label">
                    Schemes
                </div>

                <div class="kp-stat-value">
                    {{ number_format($schemes->count()) }}
                </div>

                <div class="kp-stat-note">
                    Available pension schemes
                </div>
            </div>

        </div>

        {{-- Filters --}}
        <div class="kp-card" style="margin-bottom: 17px;">

            <div class="kp-card-header">

                <div>
                    <h2 class="kp-card-title">
                        <i class="fa-solid fa-filter"></i>
                        Search & Filter
                    </h2>

                    <p class="kp-card-description">
                        Search employees by name, employee number or membership number.
                    </p>
                </div>

            </div>

            <div class="kp-card-body">

                <form
                    method="GET"
                    action="{{ route('employee-pension-enrollments.index') }}"
                >

                    <div class="kp-filters">

                        <div class="kp-field">

                            <label for="search">
                                Search
                            </label>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                class="kp-input"
                                value="{{ request('search') }}"
                                placeholder="Employee name, number or membership number..."
                            >

                        </div>

                        <div class="kp-field">

                            <label for="scheme_id">
                                Pension Scheme
                            </label>

                            <select
                                id="scheme_id"
                                name="scheme_id"
                                class="kp-select"
                            >
                                <option value="">
                                    All Schemes
                                </option>

                                @foreach($schemes as $scheme)
                                    <option
                                        value="{{ $scheme->id }}"
                                        @selected((string) request('scheme_id') === (string) $scheme->id)
                                    >
                                        {{ $scheme->name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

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
                                    All Statuses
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
                            </select>

                        </div>

                        <div class="kp-filter-actions" style="display:flex; gap:8px;">

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                <i class="fa-solid fa-magnifying-glass"></i>
                                Search
                            </button>

                            <a
                                href="{{ route('employee-pension-enrollments.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                <i class="fa-solid fa-rotate-left"></i>
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        {{-- Enrollments --}}
        <div class="kp-card">

            <div class="kp-card-header">

                <div>
                    <h2 class="kp-card-title">
                        <i class="fa-solid fa-people-group"></i>
                        Enrollment Register
                    </h2>

                    <p class="kp-card-description">
                        Employee pension and provident fund enrollment records.
                    </p>
                </div>

                <a
                    href="{{ route('employee-pension-enrollments.create') }}"
                    class="kp-btn kp-btn-primary"
                >
                    <i class="fa-solid fa-plus"></i>
                    New Enrollment
                </a>

            </div>

            <div class="kp-card-body">

                @if($enrollments->count())

                    <div class="kp-table-wrap">

                        <table class="kp-table">

                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Scheme</th>
                                    <th>Membership No.</th>
                                    <th>Employee Contribution</th>
                                    <th>Employer Contribution</th>
                                    <th>Joined</th>
                                    <th>Status</th>
                                    <th style="text-align:right;">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($enrollments as $enrollment)

                                    @php
                                        $employee = $enrollment->employee;
                                        $scheme = $enrollment->pensionScheme;

                                        $employeeName = null;

                                        if ($employee) {
                                            $employeeName =
                                                $employee->full_name
                                                ?? $employee->name
                                                ?? trim(
                                                    ($employee->first_name ?? '') . ' ' .
                                                    ($employee->last_name ?? '')
                                                );
                                        }

                                        $employeeName = $employeeName
                                            ?: ('Employee #' . ($enrollment->employee_id ?? $enrollment->id));

                                        $employeeNumber =
                                            $employee->employee_number
                                            ?? $employee->staff_number
                                            ?? null;

                                        $employeeType =
                                            $enrollment->employee_contribution_type
                                            ?? 'percentage';

                                        $employerType =
                                            $enrollment->employer_contribution_type
                                            ?? 'percentage';

                                        $employeeContribution =
                                            $employeeType === 'fixed'
                                                ? 'KSh ' . number_format(
                                                    (float) ($enrollment->employee_fixed_amount ?? 0),
                                                    2
                                                )
                                                : number_format(
                                                    (float) ($enrollment->employee_contribution_rate ?? 0),
                                                    4
                                                ) . '%';

                                        $employerContribution =
                                            $employerType === 'fixed'
                                                ? 'KSh ' . number_format(
                                                    (float) ($enrollment->employer_fixed_amount ?? 0),
                                                    2
                                                )
                                                : number_format(
                                                    (float) ($enrollment->employer_contribution_rate ?? 0),
                                                    4
                                                ) . '%';
                                    @endphp

                                    <tr>

                                        {{-- Employee --}}
                                        <td>

                                            <div class="kp-employee-name">
                                                {{ $employeeName }}
                                            </div>

                                            @if($employeeNumber)
                                                <div class="kp-secondary-text">
                                                    {{ $employeeNumber }}
                                                </div>
                                            @endif

                                        </td>

                                        {{-- Scheme --}}
                                        <td>

                                            <div class="kp-employee-name">
                                                {{ $scheme?->name ?? '—' }}
                                            </div>

                                            @if($scheme?->scheme_type)
                                                <div class="kp-secondary-text">
                                                    {{ ucwords(str_replace('_', ' ', $scheme->scheme_type)) }}
                                                </div>
                                            @endif

                                        </td>

                                        {{-- Membership --}}
                                        <td>
                                            @if($enrollment->membership_number)
                                                <span class="kp-badge kp-badge-neutral">
                                                    <i class="fa-solid fa-id-card"></i>
                                                    {{ $enrollment->membership_number }}
                                                </span>
                                            @else
                                                <span class="kp-secondary-text">
                                                    Not assigned
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Employee Contribution --}}
                                        <td>
                                            <strong>
                                                {{ $employeeContribution }}
                                            </strong>

                                            <div class="kp-secondary-text">
                                                Employee
                                            </div>
                                        </td>

                                        {{-- Employer Contribution --}}
                                        <td>
                                            <strong>
                                                {{ $employerContribution }}
                                            </strong>

                                            <div class="kp-secondary-text">
                                                Employer
                                            </div>
                                        </td>

                                        {{-- Joined --}}
                                        <td>
                                            @if($enrollment->join_date ?? $enrollment->joined_date ?? null)
                                                {{ \Illuminate\Support\Carbon::parse(
                                                    $enrollment->join_date ?? $enrollment->joined_date
                                                )->format('d M Y') }}
                                            @else
                                                —
                                            @endif
                                        </td>

                                        {{-- Status --}}
                                        <td>

                                            @if($enrollment->is_active)
                                                <span class="kp-badge kp-badge-active">
                                                    <i class="fa-solid fa-circle-check"></i>
                                                    Active
                                                </span>
                                            @else
                                                <span class="kp-badge kp-badge-inactive">
                                                    <i class="fa-solid fa-circle-xmark"></i>
                                                    Inactive
                                                </span>
                                            @endif

                                        </td>

                                        {{-- Actions --}}
                                        <td>

                                            <div class="kp-actions">

                                                <a
                                                    href="{{ route('employee-pension-enrollments.show', $enrollment) }}"
                                                    class="kp-icon-btn"
                                                    title="View enrollment"
                                                >
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>

                                                <a
                                                    href="{{ route('employee-pension-enrollments.edit', $enrollment) }}"
                                                    class="kp-icon-btn"
                                                    title="Edit enrollment"
                                                >
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                @if($enrollment->is_active)

                                                    <form
                                                        method="POST"
                                                        action="{{ route('employee-pension-enrollments.deactivate', $enrollment) }}"
                                                        style="display:inline;"
                                                        onsubmit="return confirm('Deactivate this employee pension enrollment?');"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <button
                                                            type="submit"
                                                            class="kp-icon-btn kp-icon-btn-danger"
                                                            title="Deactivate enrollment"
                                                        >
                                                            <i class="fa-solid fa-user-minus"></i>
                                                        </button>
                                                    </form>

                                                @else

                                                    <form
                                                        method="POST"
                                                        action="{{ route('employee-pension-enrollments.activate', $enrollment) }}"
                                                        style="display:inline;"
                                                        onsubmit="return confirm('Activate this employee pension enrollment?');"
                                                    >
                                                        @csrf
                                                        @method('PATCH')

                                                        <button
                                                            type="submit"
                                                            class="kp-icon-btn"
                                                            title="Activate enrollment"
                                                        >
                                                            <i class="fa-solid fa-user-check"></i>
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

                    @if($enrollments->hasPages())
                        <div class="kp-pagination">
                            {{ $enrollments->withQueryString()->links() }}
                        </div>
                    @endif

                @else

                    <div class="kp-empty">

                        <div class="kp-empty-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <h3 class="kp-empty-title">
                            No pension enrollments found
                        </h3>

                        <p class="kp-empty-text">
                            There are no employee pension enrollments matching your current
                            search and filter criteria.
                        </p>

                        @if(request()->hasAny(['search', 'scheme_id', 'status']))

                            <a
                                href="{{ route('employee-pension-enrollments.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                <i class="fa-solid fa-rotate-left"></i>
                                Clear Filters
                            </a>

                        @else

                            <a
                                href="{{ route('employee-pension-enrollments.create') }}"
                                class="kp-btn kp-btn-primary"
                            >
                                <i class="fa-solid fa-user-plus"></i>
                                Enroll First Employee
                            </a>

                        @endif

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>