<x-app-layout title="Pension Contributions">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6d8189;
            --kp-success: #16704a;
            --kp-success-soft: #eaf7f1;
            --kp-warning: #a36200;
            --kp-warning-soft: #fff5df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-info: #155eef;
            --kp-info-soft: #edf4ff;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
            --kp-shadow: 0 12px 30px rgba(13, 65, 84, .08);
            --kp-shadow-sm: 0 5px 16px rgba(13, 65, 84, .06);
        }

        .bf-pension-contributions-page {
            font-size: 16px;
            color: var(--kp-text);
            padding: 20px 22px 32px;
            max-width: 100%;
        }

        .bf-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .bf-header-left {
            min-width: 0;
        }

        .bf-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 10px;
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
            color: #9aacb2;
        }

        .bf-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .bf-eyebrow i {
            font-size: 13px;
        }

        .bf-page-title {
            margin: 0;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
            color: var(--kp-primary-dark);
        }

        .bf-page-description {
            margin: 7px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            max-width: 760px;
            line-height: 1.55;
        }

        .bf-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
            padding-top: 34px;
        }

        .bf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .bf-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, .14);
        }

        .bf-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .bf-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .bf-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd1d8;
        }

        .bf-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .bf-summary-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            padding: 16px 17px;
            box-shadow: var(--kp-shadow-sm);
        }

        .bf-summary-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--kp-primary);
        }

        .bf-summary-label {
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .bf-summary-value {
            margin-top: 7px;
            font-size: 23px;
            line-height: 1.2;
            font-weight: 800;
            color: var(--kp-primary-dark);
        }

        .bf-summary-meta {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-summary-icon {
            position: absolute;
            right: 15px;
            top: 17px;
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .bf-filter-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            padding: 16px;
            margin-bottom: 18px;
            box-shadow: var(--kp-shadow-sm);
        }

        .bf-filter-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 13px;
        }

        .bf-filter-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .bf-filter-title i {
            color: var(--kp-primary);
        }

        .bf-filter-grid {
            display: grid;
            grid-template-columns: minmax(220px, 1.6fr) minmax(170px, 1fr) minmax(160px, .9fr) auto;
            gap: 11px;
            align-items: end;
        }

        .bf-form-group {
            min-width: 0;
        }

        .bf-form-label {
            display: block;
            margin-bottom: 6px;
            color: #38535d;
            font-size: 14px;
            font-weight: 700;
        }

        .bf-form-control {
            width: 100%;
            height: 42px;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            padding: 8px 11px;
            font-size: 15px;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .bf-form-control:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .bf-search-wrapper {
            position: relative;
        }

        .bf-search-wrapper i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #82969e;
            pointer-events: none;
        }

        .bf-search-wrapper .bf-form-control {
            padding-left: 36px;
        }

        .bf-filter-actions {
            display: flex;
            gap: 8px;
        }

        .bf-filter-actions .bf-btn {
            height: 42px;
        }

        .bf-table-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--kp-shadow);
        }

        .bf-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 18px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(to bottom, #fff, #fbfcfc);
        }

        .bf-table-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .bf-table-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .bf-record-count {
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 600;
        }

        .bf-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .bf-table {
            width: 100%;
            min-width: 1120px;
            border-collapse: collapse;
        }

        .bf-table th {
            padding: 12px 14px;
            background: #f6f9fa;
            border-bottom: 1px solid var(--kp-border);
            color: #526b74;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .045em;
            text-align: left;
            white-space: nowrap;
        }

        .bf-table td {
            padding: 13px 14px;
            border-bottom: 1px solid #edf2f4;
            color: var(--kp-text);
            font-size: 14px;
            vertical-align: middle;
        }

        .bf-table tbody tr {
            transition: background .15s ease;
        }

        .bf-table tbody tr:hover {
            background: #f9fbfc;
        }

        .bf-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .bf-employee {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 190px;
        }

        .bf-avatar {
            flex: 0 0 auto;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
        }

        .bf-employee-name {
            font-weight: 800;
            color: var(--kp-primary-dark);
            line-height: 1.3;
        }

        .bf-employee-number {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .bf-scheme-name {
            font-weight: 700;
            color: var(--kp-text);
        }

        .bf-period {
            font-weight: 700;
            color: var(--kp-primary-dark);
        }

        .bf-date {
            white-space: nowrap;
            color: #526b74;
        }

        .bf-money {
            white-space: nowrap;
            font-weight: 700;
            text-align: right;
        }

        .bf-total {
            color: var(--kp-primary-dark);
            font-weight: 900;
        }

        .bf-contribution-stack {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .bf-contribution-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            white-space: nowrap;
        }

        .bf-contribution-label {
            color: var(--kp-muted);
            font-size: 12px;
        }

        .bf-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .bf-status i {
            font-size: 7px;
        }

        .bf-status-calculated {
            background: var(--kp-info-soft);
            color: var(--kp-info);
        }

        .bf-status-posted {
            background: var(--kp-success-soft);
            color: var(--kp-success);
        }

        .bf-status-remitted {
            background: #eef8f1;
            color: #126b3d;
        }

        .bf-status-reversed {
            background: var(--kp-danger-soft);
            color: var(--kp-danger);
        }

        .bf-status-default {
            background: #eef2f4;
            color: #52656d;
        }

        .bf-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            white-space: nowrap;
        }

        .bf-action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--kp-border);
            background: #fff;
            color: var(--kp-primary);
            text-decoration: none;
            transition: .18s ease;
        }

        .bf-action-btn:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd1d8;
            transform: translateY(-1px);
        }

        .bf-empty {
            padding: 52px 20px;
            text-align: center;
        }

        .bf-empty-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 22px;
        }

        .bf-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .bf-empty-text {
            margin: 6px auto 0;
            max-width: 520px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .bf-pagination {
            padding: 14px 18px;
            border-top: 1px solid var(--kp-border);
            background: #fbfcfc;
        }

        .bf-pagination nav {
            font-size: 14px;
        }

        @media (max-width: 1200px) {
            .bf-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bf-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bf-filter-actions {
                grid-column: span 2;
            }
        }

        @media (max-width: 760px) {
            .bf-pension-contributions-page {
                padding: 15px 12px 25px;
            }

            .bf-page-header {
                flex-direction: column;
            }

            .bf-header-actions {
                padding-top: 0;
                justify-content: flex-start;
            }

            .bf-summary-grid,
            .bf-filter-grid {
                grid-template-columns: 1fr;
            }

            .bf-filter-actions {
                grid-column: auto;
            }

            .bf-page-title {
                font-size: 23px;
            }
        }
    </style>

    @php
        $contributionCollection = method_exists($contributions, 'getCollection')
            ? $contributions->getCollection()
            : collect($contributions);

        $totalEmployeeContribution = (float) $contributionCollection->sum('employee_contribution');
        $totalEmployerContribution = (float) $contributionCollection->sum('employer_contribution');
        $totalContributions = (float) $contributionCollection->sum('total_contribution');

        $calculatedCount = $contributionCollection->where('status', 'calculated')->count();
        $postedCount = $contributionCollection->where('status', 'posted')->count();
        $remittedCount = $contributionCollection->where('status', 'remitted')->count();
    @endphp

    <div class="bf-pension-contributions-page">

        {{-- Page Header --}}
        <div class="bf-page-header">

            <div class="bf-header-left">

                <div class="bf-breadcrumbs">
                    <a href="{{ route('employee-pension-enrollments.index') }}">
                        Pension Enrollments
                    </a>

                    <span class="bf-breadcrumb-separator">/</span>

                    <span>Pension Contributions</span>
                </div>

                <div class="bf-eyebrow">
                    <i class="fa-solid fa-piggy-bank"></i>
                    PENSION
                </div>

                <h1 class="bf-page-title">
                    Pension Contributions
                </h1>

                <p class="bf-page-description">
                    Review employee and employer pension contributions generated from payroll,
                    including pensionable earnings, tax treatment and remittance status.
                </p>

            </div>

            <div class="bf-header-actions">

                <a href="{{ route('employee-pension-enrollments.index') }}"
                   class="bf-btn bf-btn-secondary">
                    <i class="fa-solid fa-users"></i>
                    Enrollments
                </a>

            </div>

        </div>

        {{-- Summary Cards --}}
        <div class="bf-summary-grid">

            <div class="bf-summary-card">
                <div class="bf-summary-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <div class="bf-summary-label">
                    Contributions
                </div>

                <div class="bf-summary-value">
                    {{ number_format(method_exists($contributions, 'total') ? $contributions->total() : $contributionCollection->count()) }}
                </div>

                <div class="bf-summary-meta">
                    Records in the current result set
                </div>
            </div>

            <div class="bf-summary-card">
                <div class="bf-summary-icon">
                    <i class="fa-solid fa-user-minus"></i>
                </div>

                <div class="bf-summary-label">
                    Employee Share
                </div>

                <div class="bf-summary-value">
                    KSh {{ number_format($totalEmployeeContribution, 2) }}
                </div>

                <div class="bf-summary-meta">
                    Employee pension deductions
                </div>
            </div>

            <div class="bf-summary-card">
                <div class="bf-summary-icon">
                    <i class="fa-solid fa-building"></i>
                </div>

                <div class="bf-summary-label">
                    Employer Share
                </div>

                <div class="bf-summary-value">
                    KSh {{ number_format($totalEmployerContribution, 2) }}
                </div>

                <div class="bf-summary-meta">
                    Employer pension contributions
                </div>
            </div>

            <div class="bf-summary-card">
                <div class="bf-summary-icon">
                    <i class="fa-solid fa-coins"></i>
                </div>

                <div class="bf-summary-label">
                    Total Value
                </div>

                <div class="bf-summary-value">
                    KSh {{ number_format($totalContributions, 2) }}
                </div>

                <div class="bf-summary-meta">
                    Employee + employer contributions
                </div>
            </div>

        </div>

        {{-- Filters --}}
        <div class="bf-filter-card">

            <div class="bf-filter-header">
                <h2 class="bf-filter-title">
                    <i class="fa-solid fa-filter"></i>
                    Search & Filter Contributions
                </h2>
            </div>

            <form method="GET" action="{{ route('pension-contributions.index') }}">

                <div class="bf-filter-grid">

                    <div class="bf-form-group">
                        <label for="search" class="bf-form-label">
                            Search
                        </label>

                        <div class="bf-search-wrapper">
                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                class="bf-form-control"
                                value="{{ request('search') }}"
                                placeholder="Employee, number or scheme..."
                            >
                        </div>
                    </div>

                    <div class="bf-form-group">
                        <label for="status" class="bf-form-label">
                            Status
                        </label>

                        <select id="status" name="status" class="bf-form-control">
                            <option value="">All statuses</option>
                            <option value="calculated" @selected(request('status') === 'calculated')>
                                Calculated
                            </option>
                            <option value="posted" @selected(request('status') === 'posted')>
                                Posted
                            </option>
                            <option value="remitted" @selected(request('status') === 'remitted')>
                                Remitted
                            </option>
                            <option value="reversed" @selected(request('status') === 'reversed')>
                                Reversed
                            </option>
                        </select>
                    </div>

                    <div class="bf-form-group">
                        <label for="date" class="bf-form-label">
                            Contribution Date
                        </label>

                        <input
                            type="date"
                            id="date"
                            name="date"
                            class="bf-form-control"
                            value="{{ request('date') }}"
                        >
                    </div>

                    <div class="bf-filter-actions">

                        <button type="submit" class="bf-btn bf-btn-primary">
                            <i class="fa-solid fa-filter"></i>
                            Apply
                        </button>

                        @if(request()->hasAny(['search', 'status', 'date']))
                            <a href="{{ route('pension-contributions.index') }}"
                               class="bf-btn bf-btn-secondary">
                                <i class="fa-solid fa-rotate-left"></i>
                                Reset
                            </a>
                        @endif

                    </div>

                </div>

            </form>

        </div>

        {{-- Contribution Table --}}
        <div class="bf-table-card">

            <div class="bf-table-header">

                <div>
                    <h2 class="bf-table-title">
                        Contribution Records
                    </h2>

                    <p class="bf-table-subtitle">
                        Pension contributions recorded against payroll.
                    </p>
                </div>

                <div class="bf-record-count">
                    @if(method_exists($contributions, 'firstItem') && $contributions->total())
                        Showing {{ $contributions->firstItem() }}
                        –
                        {{ $contributions->lastItem() }}
                        of {{ $contributions->total() }}
                    @else
                        {{ $contributionCollection->count() }} records
                    @endif
                </div>

            </div>

            @if($contributionCollection->count())

                <div class="bf-table-wrapper">

                    <table class="bf-table">

                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Pension Scheme</th>
                                <th>Payroll Period</th>
                                <th>Pensionable Earnings</th>
                                <th>Employee</th>
                                <th>Employer</th>
                                <th>Total</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th style="text-align:right;">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($contributionCollection as $contribution)

                                @php
                                    $employee = $contribution->employee;
                                    $scheme = $contribution->pensionScheme;
                                    $period = $contribution->payrollPeriod;

                                    $employeeName = $employee
                                        ? trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''))
                                        : 'Unknown Employee';

                                    $employeeInitials = collect([
                                        $employee->first_name ?? null,
                                        $employee->last_name ?? null,
                                    ])
                                        ->filter()
                                        ->map(fn ($name) => strtoupper(substr($name, 0, 1)))
                                        ->join('');

                                    $periodName = $period->name
                                        ?? $period->period_name
                                        ?? ($period->year && $period->month
                                            ? $period->year . '-' . str_pad($period->month, 2, '0', STR_PAD_LEFT)
                                            : '—');

                                    $status = strtolower($contribution->status ?? 'unknown');

                                    $statusClass = match ($status) {
                                        'calculated' => 'bf-status-calculated',
                                        'posted' => 'bf-status-posted',
                                        'remitted' => 'bf-status-remitted',
                                        'reversed' => 'bf-status-reversed',
                                        default => 'bf-status-default',
                                    };
                                @endphp

                                <tr>

                                    {{-- Employee --}}
                                    <td>
                                        <div class="bf-employee">

                                            <div class="bf-avatar">
                                                {{ $employeeInitials ?: '?' }}
                                            </div>

                                            <div>
                                                <div class="bf-employee-name">
                                                    {{ $employeeName }}
                                                </div>

                                                <div class="bf-employee-number">
                                                    {{ $employee->employee_number ?? 'No employee number' }}
                                                </div>
                                            </div>

                                        </div>
                                    </td>

                                    {{-- Scheme --}}
                                    <td>
                                        <div class="bf-scheme-name">
                                            {{ $scheme->name ?? '—' }}
                                        </div>
                                    </td>

                                    {{-- Payroll Period --}}
                                    <td>
                                        <div class="bf-period">
                                            {{ $periodName }}
                                        </div>

                                        @if($contribution->payrollRun)
                                            <div style="margin-top:2px;color:var(--kp-muted);font-size:12px;">
                                                Payroll Run #{{ $contribution->payroll_run_id }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Pensionable Earnings --}}
                                    <td class="bf-money">
                                        KSh {{ number_format((float) $contribution->pensionable_earnings, 2) }}
                                    </td>

                                    {{-- Employee Contribution --}}
                                    <td>
                                        <div class="bf-contribution-stack">

                                            <div class="bf-money">
                                                KSh {{ number_format((float) $contribution->employee_contribution, 2) }}
                                            </div>

                                            @if($contribution->employee_contribution_type === 'percentage')
                                                <div style="color:var(--kp-muted);font-size:12px;">
                                                    {{ number_format((float) $contribution->employee_contribution_rate, 2) }}%
                                                </div>
                                            @else
                                                <div style="color:var(--kp-muted);font-size:12px;">
                                                    Fixed
                                                </div>
                                            @endif

                                        </div>
                                    </td>

                                    {{-- Employer Contribution --}}
                                    <td>
                                        <div class="bf-contribution-stack">

                                            <div class="bf-money">
                                                KSh {{ number_format((float) $contribution->employer_contribution, 2) }}
                                            </div>

                                            @if($contribution->employer_contribution_type === 'percentage')
                                                <div style="color:var(--kp-muted);font-size:12px;">
                                                    {{ number_format((float) $contribution->employer_contribution_rate, 2) }}%
                                                </div>
                                            @else
                                                <div style="color:var(--kp-muted);font-size:12px;">
                                                    Fixed
                                                </div>
                                            @endif

                                        </div>
                                    </td>

                                    {{-- Total --}}
                                    <td class="bf-money bf-total">
                                        KSh {{ number_format((float) $contribution->total_contribution, 2) }}
                                    </td>

                                    {{-- Date --}}
                                    <td class="bf-date">
                                        {{ $contribution->contribution_date?->format('d M Y') ?? '—' }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="bf-status {{ $statusClass }}">
                                            <i class="fa-solid fa-circle"></i>
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>

                                    {{-- Action --}}
                                    <td>
                                        <div class="bf-actions">

                                            @if(Route::has('pension-contributions.show'))
                                                <a
                                                    href="{{ route('pension-contributions.show', $contribution) }}"
                                                    class="bf-action-btn"
                                                    title="View Contribution"
                                                >
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                @if(method_exists($contributions, 'links'))
                    <div class="bf-pagination">
                        {{ $contributions->links() }}
                    </div>
                @endif

            @else

                <div class="bf-empty">

                    <div class="bf-empty-icon">
                        <i class="fa-solid fa-piggy-bank"></i>
                    </div>

                    <h3 class="bf-empty-title">
                        No pension contributions found
                    </h3>

                    <p class="bf-empty-text">
                        There are currently no pension contribution records matching your
                        search or filter criteria. Contributions will normally be generated
                        as part of payroll processing.
                    </p>

                    @if(request()->hasAny(['search', 'status', 'date']))
                        <div style="margin-top:16px;">
                            <a href="{{ route('pension-contributions.index') }}"
                               class="bf-btn bf-btn-secondary">
                                <i class="fa-solid fa-rotate-left"></i>
                                Clear Filters
                            </a>
                        </div>
                    @endif

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
