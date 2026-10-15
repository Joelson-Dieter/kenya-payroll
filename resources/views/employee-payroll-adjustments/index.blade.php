<x-app-layout title="Employee Payroll Adjustments">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6b7d84;
            --kp-success: #19734a;
            --kp-success-bg: #eaf7f0;
            --kp-warning: #9a6900;
            --kp-warning-bg: #fff7df;
            --kp-danger: #a52c38;
            --kp-danger-bg: #fff0f1;
            --kp-shadow: 0 10px 28px rgba(13, 65, 84, 0.08);
        }
        
    .epa-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 14px 18px 30px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .epa-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 16px;
    }

    .epa-header-left {
        min-width: 0;
    }

    .epa-breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--kp-muted);
        font-size: 13px;
        margin-bottom: 5px;
    }

    .epa-breadcrumb span:last-child {
        color: var(--kp-primary);
        font-weight: 700;
    }

    .epa-title {
        margin: 0;
        font-size: 25px;
        line-height: 1.2;
        font-weight: 800;
        color: var(--kp-primary);
        letter-spacing: -0.3px;
    }

    .epa-subtitle {
        margin: 5px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .epa-header-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
    }

    .epa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 15px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
        white-space: nowrap;
    }

    .epa-btn-primary {
        color: #fff;
        background: var(--kp-primary);
        box-shadow: 0 5px 14px rgba(13, 65, 84, .18);
    }

    .epa-btn-primary:hover {
        background: var(--kp-primary-dark);
        transform: translateY(-1px);
    }

    .epa-btn-secondary {
        color: var(--kp-primary);
        background: #fff;
        border-color: var(--kp-border);
    }

    .epa-btn-secondary:hover {
        background: var(--kp-primary-soft);
    }

    .epa-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 15px;
    }

    .epa-stat {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        padding: 14px 16px;
        box-shadow: var(--kp-shadow);
    }

    .epa-stat::after {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        width: 4px;
        height: 100%;
        background: var(--kp-primary);
    }

    .epa-stat-label {
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .epa-stat-value {
        margin-top: 4px;
        color: var(--kp-primary);
        font-size: 24px;
        line-height: 1.1;
        font-weight: 800;
    }

    .epa-stat-note {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 12px;
    }

    .epa-card {
        position: relative;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        box-shadow: var(--kp-shadow);
        margin-bottom: 15px;
    }

    .epa-card::before {
        content: "";
        position: absolute;
        top: 5px;
        left: 5px;
        right: -5px;
        bottom: -5px;
        border: 1px solid rgba(13, 65, 84, .07);
        border-radius: 10px;
        z-index: -1;
    }

    .epa-filter-card {
        padding: 15px;
    }

    .epa-filter-grid {
        display: grid;
        grid-template-columns: minmax(210px, 1.8fr) minmax(180px, 1fr) minmax(180px, 1fr) minmax(130px, .7fr) auto;
        gap: 10px;
        align-items: end;
    }

    .epa-field {
        min-width: 0;
    }

    .epa-label {
        display: block;
        margin-bottom: 5px;
        color: var(--kp-text);
        font-size: 13px;
        font-weight: 700;
    }

    .epa-input,
    .epa-select {
        width: 100%;
        height: 40px;
        padding: 8px 11px;
        border: 1px solid #cbdbe0;
        border-radius: 7px;
        background: #fff;
        color: var(--kp-text);
        font-size: 14px;
        outline: none;
    }

    .epa-input:focus,
    .epa-select:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
    }

    .epa-filter-actions {
        display: flex;
        gap: 8px;
    }

    .epa-filter-actions .epa-btn {
        height: 40px;
    }

    .epa-table-card {
        overflow: hidden;
    }

    .epa-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--kp-border);
        background: linear-gradient(90deg, #fff, #f8fbfc);
    }

    .epa-table-title {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: var(--kp-primary);
    }

    .epa-table-count {
        color: var(--kp-muted);
        font-size: 13px;
    }

    .epa-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .epa-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .epa-table th {
        padding: 11px 14px;
        background: #f4f8f9;
        border-bottom: 1px solid var(--kp-border);
        color: #506870;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
        text-align: left;
        white-space: nowrap;
    }

    .epa-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #e9f0f2;
        vertical-align: middle;
        font-size: 14px;
    }

    .epa-table tbody tr:hover {
        background: #fbfdfe;
    }

    .epa-employee {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 190px;
    }

    .epa-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        border-radius: 50%;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 800;
    }

    .epa-employee-name {
        color: var(--kp-text);
        font-weight: 800;
        line-height: 1.25;
    }

    .epa-employee-number {
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 12px;
    }

    .epa-adjustment-name {
        color: var(--kp-text);
        font-weight: 800;
    }

    .epa-adjustment-code {
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 12px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    .epa-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .epa-badge-active {
        color: var(--kp-success);
        background: var(--kp-success-bg);
    }

    .epa-badge-inactive {
        color: var(--kp-danger);
        background: var(--kp-danger-bg);
    }

    .epa-badge-recurring {
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
    }

    .epa-badge-oneoff {
        color: var(--kp-warning);
        background: var(--kp-warning-bg);
    }

    .epa-type {
        color: var(--kp-text);
        font-weight: 700;
    }

    .epa-value {
        color: var(--kp-primary);
        font-weight: 800;
        white-space: nowrap;
    }

    .epa-date {
        color: var(--kp-text);
        font-size: 13px;
        white-space: nowrap;
    }

    .epa-date-muted {
        color: var(--kp-muted);
    }

    .epa-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 5px;
        white-space: nowrap;
    }

    .epa-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid var(--kp-border);
        border-radius: 7px;
        background: #fff;
        color: var(--kp-primary);
        text-decoration: none;
        cursor: pointer;
        transition: .16s ease;
    }

    .epa-action:hover {
        background: var(--kp-primary-soft);
        border-color: #b9d0d8;
    }

    .epa-action-danger {
        color: var(--kp-danger);
    }

    .epa-action-danger:hover {
        background: var(--kp-danger-bg);
    }

    .epa-empty {
        padding: 50px 20px;
        text-align: center;
    }

    .epa-empty-icon {
        width: 50px;
        height: 50px;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
    }

    .epa-empty-title {
        margin: 0;
        color: var(--kp-text);
        font-size: 17px;
        font-weight: 800;
    }

    .epa-empty-text {
        max-width: 480px;
        margin: 5px auto 15px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .epa-pagination {
        padding: 12px 15px;
        border-top: 1px solid var(--kp-border);
    }

    .epa-flash {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 14px;
        padding: 11px 13px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .epa-flash-success {
        color: var(--kp-success);
        background: var(--kp-success-bg);
        border: 1px solid #ccebd9;
    }

    .epa-flash-error {
        color: var(--kp-danger);
        background: var(--kp-danger-bg);
        border: 1px solid #f2cfd3;
    }

    .epa-flash-info {
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        border: 1px solid #cbdfe5;
    }

    @media (max-width: 1250px) {
        .epa-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .epa-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .epa-filter-actions {
            justify-content: flex-end;
        }
    }

    @media (max-width: 760px) {
        .epa-page {
            padding: 12px 10px 25px;
        }

        .epa-header {
            flex-direction: column;
        }

        .epa-header-actions {
            width: 100%;
        }

        .epa-header-actions .epa-btn {
            flex: 1;
        }

        .epa-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .epa-filter-grid {
            grid-template-columns: 1fr;
        }

        .epa-filter-actions {
            justify-content: stretch;
        }

        .epa-filter-actions .epa-btn {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .epa-stats {
            grid-template-columns: 1fr;
        }

        .epa-title {
            font-size: 22px;
        }
    }
</style>

<div class="epa-page">

    {{-- ================================================================
         PAGE HEADER
    ================================================================= --}}
    <div class="epa-header">
        <div class="epa-header-left">
            <div class="epa-breadcrumb">
                <span>Payroll</span>
                <span>/</span>
                <span>Employee Adjustments</span>
            </div>

            <h1 class="epa-title">
                Employee Payroll Adjustments
            </h1>

            <p class="epa-subtitle">
                Assign allowances, benefits and deductions to individual employees and manage their effective periods.
            </p>
        </div>

        <div class="epa-header-actions">
            <a
                href="{{ route('employee-payroll-adjustments.create') }}"
                class="epa-btn epa-btn-primary"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="M12 5v14"></path>
                    <path d="M5 12h14"></path>
                </svg>
                Assign Adjustment
            </a>
        </div>
    </div>

    {{-- ================================================================
         FLASH MESSAGES
    ================================================================= --}}
    @if(session('success'))
        <div class="epa-flash epa-flash-success">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 6 9 17l-5-5"></path>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="epa-flash epa-flash-error">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="m9 9 6 6"></path>
                <path d="m15 9-6 6"></path>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="epa-flash epa-flash-info">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 10v6"></path>
                <path d="M12 7h.01"></path>
            </svg>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    {{-- ================================================================
         STATISTICS
    ================================================================= --}}
    <div class="epa-stats">
        <div class="epa-stat">
            <div class="epa-stat-label">Total Assignments</div>
            <div class="epa-stat-value">{{ number_format($stats['total']) }}</div>
            <div class="epa-stat-note">All employee assignments</div>
        </div>

        <div class="epa-stat">
            <div class="epa-stat-label">Active</div>
            <div class="epa-stat-value">{{ number_format($stats['active']) }}</div>
            <div class="epa-stat-note">Currently enabled</div>
        </div>

        <div class="epa-stat">
            <div class="epa-stat-label">Inactive</div>
            <div class="epa-stat-value">{{ number_format($stats['inactive']) }}</div>
            <div class="epa-stat-note">Historical or disabled</div>
        </div>

        <div class="epa-stat">
            <div class="epa-stat-label">Recurring</div>
            <div class="epa-stat-value">{{ number_format($stats['recurring']) }}</div>
            <div class="epa-stat-note">Regular payroll items</div>
        </div>

        <div class="epa-stat">
            <div class="epa-stat-label">Current</div>
            <div class="epa-stat-value">{{ number_format($stats['current']) }}</div>
            <div class="epa-stat-note">Effective today</div>
        </div>
    </div>

    {{-- ================================================================
         FILTERS
    ================================================================= --}}
    <div class="epa-card epa-filter-card">
        <form
            method="GET"
            action="{{ route('employee-payroll-adjustments.index') }}"
        >
            <div class="epa-filter-grid">

                <div class="epa-field">
                    <label class="epa-label" for="search">Search</label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="epa-input"
                        placeholder="Employee, number, adjustment..."
                    >
                </div>

                <div class="epa-field">
                    <label class="epa-label" for="employee_id">
                        Employee
                    </label>

                    <select
                        id="employee_id"
                        name="employee_id"
                        class="epa-select"
                    >
                        <option value="">All employees</option>

                        @foreach($employees as $employee)
                            @php
                                $employeeName = trim(
                                    collect([
                                        $employee->first_name ?? null,
                                        $employee->middle_name ?? null,
                                        $employee->last_name ?? null,
                                    ])->filter()->implode(' ')
                                );
                            @endphp

                            <option
                                value="{{ $employee->id }}"
                                @selected((string) $employeeId === (string) $employee->id)
                            >
                                {{ $employeeName ?: 'Employee #' . $employee->id }}
                                @if(!empty($employee->employee_number))
                                    — {{ $employee->employee_number }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="epa-field">
                    <label class="epa-label" for="payroll_adjustment_id">
                        Payroll Adjustment
                    </label>

                    <select
                        id="payroll_adjustment_id"
                        name="payroll_adjustment_id"
                        class="epa-select"
                    >
                        <option value="">All adjustments</option>

                        @foreach($payrollAdjustments as $adjustment)
                            <option
                                value="{{ $adjustment->id }}"
                                @selected((string) $adjustmentId === (string) $adjustment->id)
                            >
                                {{ $adjustment->name }}
                                ({{ $adjustment->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="epa-field">
                    <label class="epa-label" for="status">Status</label>

                    <select
                        id="status"
                        name="status"
                        class="epa-select"
                    >
                        <option value="">All statuses</option>
                        <option value="active" @selected($status === 'active')>
                            Active
                        </option>
                        <option value="inactive" @selected($status === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="epa-filter-actions">
                    <button
                        type="submit"
                        class="epa-btn epa-btn-primary"
                    >
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                        Filter
                    </button>

                    @if(
                        $search !== '' ||
                        filled($employeeId) ||
                        filled($adjustmentId) ||
                        filled($status) ||
                        ($recurring !== null && $recurring !== '')
                    )
                        <a
                            href="{{ route('employee-payroll-adjustments.index') }}"
                            class="epa-btn epa-btn-secondary"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <div style="margin-top: 10px;">
                <label
                    style="display:flex;align-items:center;gap:7px;color:var(--kp-muted);font-size:13px;cursor:pointer;"
                >
                    <input
                        type="checkbox"
                        name="recurring"
                        value="1"
                        @checked($recurring === '1' || $recurring === 1 || $recurring === true)
                    >
                    Show recurring assignments only
                </label>
            </div>
        </form>
    </div>

    {{-- ================================================================
         DIRECTORY TABLE
    ================================================================= --}}
    <div class="epa-card epa-table-card">

        <div class="epa-table-header">
            <div>
                <h2 class="epa-table-title">
                    Assignment Directory
                </h2>

                <div class="epa-table-count">
                    {{ $assignments->total() }}
                    {{ Str::plural('assignment', $assignments->total()) }}
                    found
                </div>
            </div>
        </div>

        @if($assignments->count())
            <div class="epa-table-wrap">
                <table class="epa-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Adjustment</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Effective Period</th>
                            <th>Frequency</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($assignments as $assignment)
                            @php
                                $employee = $assignment->employee;
                                $adjustment = $assignment->payrollAdjustment;

                                $employeeName = $assignment->employee_name;

                                $initials = collect(
                                    preg_split('/\s+/', trim($employeeName))
                                )
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                    ->implode('');

                                $calculationType = $assignment->calculation_type;

                                if ($calculationType === 'fixed') {
                                    $displayValue = $assignment->formatted_amount;
                                } else {
                                    $displayValue = $assignment->formatted_rate;
                                }
                            @endphp

                            <tr>
                                <td>
                                    <div class="epa-employee">
                                        <div class="epa-avatar">
                                            {{ $initials ?: 'E' }}
                                        </div>

                                        <div>
                                            <div class="epa-employee-name">
                                                {{ $employeeName }}
                                            </div>

                                            @if(!empty($employee?->employee_number))
                                                <div class="epa-employee-number">
                                                    {{ $employee->employee_number }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="epa-adjustment-name">
                                        {{ $assignment->adjustment_name }}
                                    </div>

                                    @if($assignment->adjustment_code)
                                        <div class="epa-adjustment-code">
                                            {{ $assignment->adjustment_code }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="epa-type">
                                        {{ $assignment->adjustment_type_label }}
                                    </div>

                                    <div style="margin-top:3px;color:var(--kp-muted);font-size:12px;">
                                        {{ $assignment->calculation_type_label }}
                                    </div>
                                </td>

                                <td>
                                    <span class="epa-value">
                                        {{ $displayValue }}
                                    </span>
                                </td>

                                <td>
                                    <div class="epa-date">
                                        {{ $assignment->formatted_effective_from }}
                                    </div>

                                    <div class="epa-date epa-date-muted">
                                        @if($assignment->effective_to)
                                            to {{ $assignment->formatted_effective_to }}
                                        @else
                                            No end date
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    @if($assignment->recurring)
                                        <span class="epa-badge epa-badge-recurring">
                                            Recurring
                                        </span>
                                    @else
                                        <span class="epa-badge epa-badge-oneoff">
                                            One-off
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($assignment->is_active)
                                        <span class="epa-badge epa-badge-active">
                                            Active
                                        </span>
                                    @else
                                        <span class="epa-badge epa-badge-inactive">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="epa-actions">

                                        <a
                                            href="{{ route('employee-payroll-adjustments.show', $assignment) }}"
                                            class="epa-action"
                                            title="View"
                                            aria-label="View assignment"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <a
                                            href="{{ route('employee-payroll-adjustments.edit', $assignment) }}"
                                            class="epa-action"
                                            title="Edit"
                                            aria-label="Edit assignment"
                                        >
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                            </svg>
                                        </a>

                                        @if($assignment->is_active)
                                            <form
                                                method="POST"
                                                action="{{ route('employee-payroll-adjustments.deactivate', $assignment) }}"
                                                onsubmit="return confirm('Deactivate this employee payroll adjustment?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="epa-action epa-action-danger"
                                                    title="Deactivate"
                                                    aria-label="Deactivate assignment"
                                                >
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <circle cx="12" cy="12" r="9"></circle>
                                                        <path d="M8 12h8"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @else
                                            <form
                                                method="POST"
                                                action="{{ route('employee-payroll-adjustments.activate', $assignment) }}"
                                                onsubmit="return confirm('Activate this employee payroll adjustment?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="epa-action"
                                                    title="Activate"
                                                    aria-label="Activate assignment"
                                                >
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M5 12l4 4L19 6"></path>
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

            <div class="epa-pagination">
                {{ $assignments->links() }}
            </div>
        @else
            <div class="epa-empty">
                <div class="epa-empty-icon">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 12h6"></path>
                        <path d="M12 9v6"></path>
                        <rect x="4" y="4" width="16" height="16" rx="3"></rect>
                    </svg>
                </div>

                <h3 class="epa-empty-title">
                    No employee payroll adjustments found
                </h3>

                <p class="epa-empty-text">
                    No assignments match your current filters. Start by assigning an allowance, benefit, or deduction to an employee.
                </p>

                <a
                    href="{{ route('employee-payroll-adjustments.create') }}"
                    class="epa-btn epa-btn-primary"
                >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>
                    Assign Adjustment
                </a>
            </div>
        @endif
    </div>
</div>

</x-app-layout>
