<x-app-layout title="Employee Payroll Adjustment">

    <style>
        .epa-show-page {
            --epa-primary: #0d4154;
            --epa-primary-dark: #093342;
            --epa-primary-soft: #eaf3f6;
            --epa-border: #d9e4e8;
            --epa-text: #1f2937;
            --epa-muted: #64748b;
            --epa-success: #166534;
            --epa-success-bg: #dcfce7;
            --epa-danger: #991b1b;
            --epa-danger-bg: #fee2e2;
            --epa-warning: #92400e;
            --epa-warning-bg: #fef3c7;
            --epa-radius: 14px;

            font-size: 16px;
            color: var(--epa-text);
        }

        .epa-show-page *,
        .epa-show-page *::before,
        .epa-show-page *::after {
            box-sizing: border-box;
        }

        .epa-container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 16px 18px 30px;
        }

        .epa-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .epa-header-left {
            min-width: 0;
        }

        .epa-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 5px;
            color: var(--epa-muted);
            font-size: 14px;
        }

        .epa-breadcrumb a {
            color: var(--epa-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .epa-breadcrumb a:hover {
            text-decoration: underline;
        }

        .epa-page-title {
            margin: 0;
            color: var(--epa-primary);
            font-size: 24px;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .epa-page-subtitle {
            margin: 4px 0 0;
            color: var(--epa-muted);
            font-size: 15px;
        }

        .epa-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
        }

        .epa-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all .18s ease;
            white-space: nowrap;
        }

        .epa-btn-primary {
            color: #fff;
            background: var(--epa-primary);
            border-color: var(--epa-primary);
        }

        .epa-btn-primary:hover {
            background: var(--epa-primary-dark);
            border-color: var(--epa-primary-dark);
        }

        .epa-btn-secondary {
            color: var(--epa-primary);
            background: #fff;
            border-color: var(--epa-border);
        }

        .epa-btn-secondary:hover {
            background: var(--epa-primary-soft);
            border-color: #b9cfd7;
        }

        .epa-btn-danger {
            color: var(--epa-danger);
            background: #fff;
            border-color: #fecaca;
        }

        .epa-btn-danger:hover {
            background: var(--epa-danger-bg);
        }

        .epa-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, .75fr);
            gap: 16px;
            align-items: start;
        }

        .epa-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--epa-border);
            border-radius: var(--epa-radius);
            box-shadow: 0 3px 12px rgba(13, 65, 84, .07);
            overflow: hidden;
        }

        .epa-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--epa-primary), #3d7c91);
        }

        .epa-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 17px;
            border-bottom: 1px solid var(--epa-border);
        }

        .epa-card-title {
            margin: 0;
            color: var(--epa-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .epa-card-subtitle {
            margin: 2px 0 0;
            color: var(--epa-muted);
            font-size: 14px;
        }

        .epa-card-body {
            padding: 17px;
        }

        .epa-employee-banner {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            margin-bottom: 16px;
            border: 1px solid #cfe0e6;
            border-radius: 12px;
            background: linear-gradient(135deg, #f3f9fb 0%, #fff 72%);
        }

        .epa-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 52px;
            width: 52px;
            height: 52px;
            border-radius: 12px;
            color: #fff;
            background: var(--epa-primary);
            font-size: 18px;
            font-weight: 800;
            box-shadow: 0 5px 12px rgba(13, 65, 84, .18);
        }

        .epa-employee-name {
            margin: 0;
            color: #172b34;
            font-size: 19px;
            font-weight: 800;
        }

        .epa-employee-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 12px;
            margin-top: 3px;
            color: var(--epa-muted);
            font-size: 14px;
        }

        .epa-employee-meta strong {
            color: #475569;
        }

        .epa-section-label {
            margin: 19px 0 9px;
            padding-bottom: 7px;
            color: var(--epa-primary);
            border-bottom: 1px solid var(--epa-border);
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .epa-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border: 1px solid var(--epa-border);
            border-radius: 10px;
            overflow: hidden;
        }

        .epa-info-item {
            min-width: 0;
            padding: 12px 13px;
            background: #fff;
            border-right: 1px solid var(--epa-border);
            border-bottom: 1px solid var(--epa-border);
        }

        .epa-info-item:nth-child(2n) {
            border-right: 0;
        }

        .epa-info-item:nth-last-child(-n + 2) {
            border-bottom: 0;
        }

        .epa-info-label {
            margin-bottom: 4px;
            color: var(--epa-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .epa-info-value {
            color: #172b34;
            font-size: 16px;
            font-weight: 700;
            word-break: break-word;
        }

        .epa-info-value.muted {
            color: #94a3b8;
            font-weight: 500;
        }

        .epa-value-highlight {
            color: var(--epa-primary);
            font-size: 21px;
            font-weight: 850;
        }

        .epa-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 27px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            line-height: 1;
        }

        .epa-badge-active {
            color: var(--epa-success);
            background: var(--epa-success-bg);
        }

        .epa-badge-inactive {
            color: var(--epa-danger);
            background: var(--epa-danger-bg);
        }

        .epa-badge-allowance {
            color: #075985;
            background: #e0f2fe;
        }

        .epa-badge-benefit {
            color: #6b21a8;
            background: #f3e8ff;
        }

        .epa-badge-deduction {
            color: #9f1239;
            background: #ffe4e6;
        }

        .epa-badge-neutral {
            color: #475569;
            background: #f1f5f9;
        }

        .epa-master-box {
            padding: 14px;
            border: 1px solid #cfe0e6;
            border-radius: 11px;
            background: #f7fbfc;
        }

        .epa-master-title {
            margin: 0 0 4px;
            color: var(--epa-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .epa-master-code {
            color: var(--epa-muted);
            font-size: 14px;
            font-weight: 600;
        }

        .epa-master-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            margin-top: 12px;
        }

        .epa-master-item {
            padding: 9px 10px;
            border: 1px solid var(--epa-border);
            border-radius: 8px;
            background: #fff;
        }

        .epa-master-item-label {
            color: var(--epa-muted);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .epa-master-item-value {
            color: #263842;
            font-size: 14px;
            font-weight: 750;
        }

        .epa-note-box {
            padding: 12px 13px;
            border-left: 4px solid var(--epa-primary);
            border-radius: 7px;
            background: var(--epa-primary-soft);
            color: #334e5a;
            font-size: 15px;
            line-height: 1.55;
            white-space: pre-line;
        }

        .epa-sidebar-card {
            margin-bottom: 16px;
        }

        .epa-sidebar-card:last-child {
            margin-bottom: 0;
        }

        .epa-status-panel {
            padding: 15px;
            background: linear-gradient(135deg, #f5fafb, #fff);
        }

        .epa-status-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 13px;
        }

        .epa-status-title {
            color: var(--epa-primary);
            font-size: 16px;
            font-weight: 800;
        }

        .epa-status-details {
            display: grid;
            gap: 9px;
        }

        .epa-detail-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dashed var(--epa-border);
            font-size: 14px;
        }

        .epa-detail-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .epa-detail-label {
            color: var(--epa-muted);
            font-weight: 600;
        }

        .epa-detail-value {
            color: #263842;
            text-align: right;
            font-weight: 750;
        }

        .epa-rule-list {
            display: grid;
            gap: 9px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .epa-rule-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #475569;
            font-size: 14px;
            line-height: 1.45;
        }

        .epa-rule-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 20px;
            width: 20px;
            height: 20px;
            margin-top: 1px;
            border-radius: 50%;
            color: var(--epa-primary);
            background: var(--epa-primary-soft);
            font-size: 12px;
            font-weight: 900;
        }

        .epa-history-card {
            margin-top: 16px;
        }

        .epa-history-table-wrap {
            overflow-x: auto;
        }

        .epa-history-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        .epa-history-table th {
            padding: 10px 12px;
            color: #475569;
            background: #f7fafb;
            border-bottom: 1px solid var(--epa-border);
            font-size: 13px;
            font-weight: 800;
            text-align: left;
            white-space: nowrap;
        }

        .epa-history-table td {
            padding: 11px 12px;
            border-bottom: 1px solid #e8eef1;
            color: #334155;
            font-size: 14px;
            vertical-align: middle;
        }

        .epa-history-table tbody tr:hover {
            background: #f9fcfd;
        }

        .epa-history-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .epa-table-link {
            color: var(--epa-primary);
            font-weight: 750;
            text-decoration: none;
        }

        .epa-table-link:hover {
            text-decoration: underline;
        }

        .epa-action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }

        .epa-inline-form {
            display: inline;
            margin: 0;
        }

        .epa-empty-history {
            padding: 28px 18px;
            color: var(--epa-muted);
            text-align: center;
            font-size: 15px;
        }

        .epa-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            color: #166534;
            background: #f0fdf4;
            font-size: 15px;
        }

        .epa-alert-error {
            border-color: #fecaca;
            color: #991b1b;
            background: #fef2f2;
        }

        @media (max-width: 1050px) {
            .epa-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .epa-container {
                padding: 12px 12px 24px;
            }

            .epa-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .epa-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .epa-btn {
                font-size: 15px;
            }

            .epa-info-grid,
            .epa-master-grid {
                grid-template-columns: 1fr;
            }

            .epa-info-item {
                border-right: 0;
            }

            .epa-info-item:nth-last-child(-n + 2) {
                border-bottom: 1px solid var(--epa-border);
            }

            .epa-info-item:last-child {
                border-bottom: 0;
            }

            .epa-card-body,
            .epa-card-header {
                padding: 14px;
            }

            .epa-employee-banner {
                align-items: flex-start;
            }
        }
    </style>

    @php
        $employee = $employeePayrollAdjustment->employee;
        $adjustment = $employeePayrollAdjustment->payrollAdjustment;

        $employeeName = $employeePayrollAdjustment->employee_name;
        $employeeNumber = $employee?->employee_number;

        $initials = collect(explode(' ', trim($employeeName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $adjustmentType = $employeePayrollAdjustment->adjustment_type_label;
        $adjustmentTypeClass = match ($employeePayrollAdjustment->adjustment_type) {
            \App\Models\PayrollAdjustment::TYPE_ALLOWANCE => 'epa-badge-allowance',
            \App\Models\PayrollAdjustment::TYPE_BENEFIT => 'epa-badge-benefit',
            \App\Models\PayrollAdjustment::TYPE_DEDUCTION => 'epa-badge-deduction',
            default => 'epa-badge-neutral',
        };

        $statusClass = $employeePayrollAdjustment->is_active
            ? 'epa-badge-active'
            : 'epa-badge-inactive';

        $history = $relatedHistory ?? collect();
    @endphp

    <div class="epa-show-page">
        <div class="epa-container">

            @if(session('success'))
                <div class="epa-alert">
                    <span>✓</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="epa-alert epa-alert-error">
                    <span>!</span>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            {{-- Page Header --}}
            <div class="epa-page-header">
                <div class="epa-header-left">
                    <div class="epa-breadcrumb">
                        <a href="{{ route('employee-payroll-adjustments.index') }}">
                            Employee Payroll Adjustments
                        </a>
                        <span>/</span>
                        <span>Assignment Details</span>
                    </div>

                    <h1 class="epa-page-title">Payroll Adjustment Assignment</h1>

                    <p class="epa-page-subtitle">
                        Review the employee-specific assignment, effective period and inherited adjustment rules.
                    </p>
                </div>

                <div class="epa-header-actions">
                    <a
                        href="{{ route('employee-payroll-adjustments.index') }}"
                        class="epa-btn epa-btn-secondary"
                    >
                        ← Back
                    </a>

                    <a
                        href="{{ route('employee-payroll-adjustments.edit', $employeePayrollAdjustment) }}"
                        class="epa-btn epa-btn-primary"
                    >
                        ✎ Edit Assignment
                    </a>

                    @if($employeePayrollAdjustment->is_active)
                        <form
                            method="POST"
                            action="{{ route('employee-payroll-adjustments.deactivate', $employeePayrollAdjustment) }}"
                            class="epa-inline-form"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="epa-btn epa-btn-danger"
                                onclick="return confirm('Deactivate this payroll adjustment assignment?')"
                            >
                                Deactivate
                            </button>
                        </form>
                    @else
                        <form
                            method="POST"
                            action="{{ route('employee-payroll-adjustments.activate', $employeePayrollAdjustment) }}"
                            class="epa-inline-form"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="epa-btn epa-btn-primary"
                            >
                                Activate
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="epa-layout">

                {{-- Main Details --}}
                <div>

                    <div class="epa-card">
                        <div class="epa-card-body">

                            <div class="epa-employee-banner">
                                <div class="epa-avatar">
                                    {{ $initials ?: 'EM' }}
                                </div>

                                <div>
                                    <h2 class="epa-employee-name">
                                        {{ $employeeName }}
                                    </h2>

                                    <div class="epa-employee-meta">
                                        @if($employeeNumber)
                                            <span>
                                                Employee No:
                                                <strong>{{ $employeeNumber }}</strong>
                                            </span>
                                        @endif

                                        @if($employee?->email)
                                            <span>{{ $employee->email }}</span>
                                        @endif

                                        @if($employee?->phone)
                                            <span>{{ $employee->phone }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="epa-section-label">
                                Assignment Details
                            </div>

                            <div class="epa-info-grid">

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Payroll Adjustment</div>
                                    <div class="epa-info-value">
                                        {{ $employeePayrollAdjustment->adjustment_name }}
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Adjustment Code</div>
                                    <div class="epa-info-value">
                                        {{ $employeePayrollAdjustment->adjustment_code ?: '—' }}
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Adjustment Type</div>
                                    <div class="epa-info-value">
                                        <span class="epa-badge {{ $adjustmentTypeClass }}">
                                            {{ $adjustmentType }}
                                        </span>
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Calculation Type</div>
                                    <div class="epa-info-value">
                                        {{ $employeePayrollAdjustment->calculation_type_label }}
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Effective Value</div>
                                    <div class="epa-info-value epa-value-highlight">
                                        @if($employeePayrollAdjustment->calculation_type === \App\Models\PayrollAdjustment::CALCULATION_FIXED)
                                            {{ $employeePayrollAdjustment->formatted_amount }}
                                        @else
                                            {{ $employeePayrollAdjustment->formatted_rate }}
                                        @endif
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Frequency</div>
                                    <div class="epa-info-value">
                                        @if($employeePayrollAdjustment->recurring)
                                            Recurring
                                        @else
                                            One-off
                                        @endif
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Effective From</div>
                                    <div class="epa-info-value">
                                        {{ $employeePayrollAdjustment->formatted_effective_from }}
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Effective To</div>
                                    <div class="epa-info-value {{ !$employeePayrollAdjustment->effective_to ? 'muted' : '' }}">
                                        {{ $employeePayrollAdjustment->formatted_effective_to }}
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Status</div>
                                    <div class="epa-info-value">
                                        <span class="epa-badge {{ $statusClass }}">
                                            {{ $employeePayrollAdjustment->status_label }}
                                        </span>
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Assignment ID</div>
                                    <div class="epa-info-value">
                                        #{{ $employeePayrollAdjustment->id }}
                                    </div>
                                </div>

                            </div>

                            {{-- Master Adjustment --}}
                            <div class="epa-section-label">
                                Master Adjustment Configuration
                            </div>

                            @if($adjustment)
                                <div class="epa-master-box">

                                    <div class="epa-master-title">
                                        {{ $adjustment->name }}
                                    </div>

                                    <div class="epa-master-code">
                                        Code: {{ $adjustment->code }}
                                    </div>

                                    <div class="epa-master-grid">

                                        <div class="epa-master-item">
                                            <div class="epa-master-item-label">Master Default</div>
                                            <div class="epa-master-item-value">
                                                {{ $adjustment->formattedDefaultValue }}
                                            </div>
                                        </div>

                                        <div class="epa-master-item">
                                            <div class="epa-master-item-label">Calculation</div>
                                            <div class="epa-master-item-value">
                                                {{ $adjustment->calculationTypeLabel }}
                                            </div>
                                        </div>

                                        <div class="epa-master-item">
                                            <div class="epa-master-item-label">Taxable</div>
                                            <div class="epa-master-item-value">
                                                {{ $adjustment->taxable ? 'Yes' : 'No' }}
                                            </div>
                                        </div>

                                        <div class="epa-master-item">
                                            <div class="epa-master-item-label">Pensionable</div>
                                            <div class="epa-master-item-value">
                                                {{ $adjustment->pensionable ? 'Yes' : 'No' }}
                                            </div>
                                        </div>

                                        <div class="epa-master-item">
                                            <div class="epa-master-item-label">Statutory</div>
                                            <div class="epa-master-item-value">
                                                {{ $adjustment->statutory ? 'Yes' : 'No' }}
                                            </div>
                                        </div>

                                        <div class="epa-master-item">
                                            <div class="epa-master-item-label">Recurring Master</div>
                                            <div class="epa-master-item-value">
                                                {{ $adjustment->recurring ? 'Yes' : 'No' }}
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @else
                                <div class="epa-note-box">
                                    The master payroll adjustment associated with this assignment is no longer available.
                                </div>
                            @endif

                            {{-- Notes --}}
                            @if($employeePayrollAdjustment->notes)
                                <div class="epa-section-label">
                                    Notes
                                </div>

                                <div class="epa-note-box">
                                    {{ $employeePayrollAdjustment->notes }}
                                </div>
                            @endif

                            {{-- Audit --}}
                            <div class="epa-section-label">
                                Record Information
                            </div>

                            <div class="epa-info-grid">

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Created</div>
                                    <div class="epa-info-value">
                                        {{ $employeePayrollAdjustment->created_at?->format('d M Y, H:i') ?? '—' }}
                                    </div>
                                </div>

                                <div class="epa-info-item">
                                    <div class="epa-info-label">Last Updated</div>
                                    <div class="epa-info-value">
                                        {{ $employeePayrollAdjustment->updated_at?->format('d M Y, H:i') ?? '—' }}
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Related History --}}
                    <div class="epa-card epa-history-card">
                        <div class="epa-card-header">
                            <div>
                                <h2 class="epa-card-title">Assignment History</h2>
                                <p class="epa-card-subtitle">
                                    Other assignments for this employee and payroll adjustment.
                                </p>
                            </div>

                            <a
                                href="{{ route('employees.payroll-adjustments', $employee) }}"
                                class="epa-btn epa-btn-secondary"
                            >
                                Employee History
                            </a>
                        </div>

                        @if($history->count())
                            <div class="epa-history-table-wrap">
                                <table class="epa-history-table">
                                    <thead>
                                        <tr>
                                            <th>Effective Period</th>
                                            <th>Value</th>
                                            <th>Frequency</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($history as $item)
                                            <tr>
                                                <td>
                                                    <strong>
                                                        {{ $item->formatted_effective_from }}
                                                    </strong>

                                                    <br>

                                                    <span style="color:#64748b;">
                                                        {{ $item->formatted_effective_to }}
                                                    </span>
                                                </td>

                                                <td>
                                                    @if($item->calculation_type === \App\Models\PayrollAdjustment::CALCULATION_FIXED)
                                                        {{ $item->formatted_amount }}
                                                    @else
                                                        {{ $item->formatted_rate }}
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $item->recurring ? 'Recurring' : 'One-off' }}
                                                </td>

                                                <td>
                                                    <span class="epa-badge {{ $item->is_active ? 'epa-badge-active' : 'epa-badge-inactive' }}">
                                                        {{ $item->status_label }}
                                                    </span>
                                                </td>

                                                <td>
                                                    {{ $item->created_at?->format('d M Y') ?? '—' }}
                                                </td>

                                                <td>
                                                    <a
                                                        href="{{ route('employee-payroll-adjustments.show', $item) }}"
                                                        class="epa-table-link"
                                                    >
                                                        View
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="epa-empty-history">
                                No previous assignment records were found for this employee and adjustment.
                            </div>
                        @endif
                    </div>

                </div>

                {{-- Sidebar --}}
                <div>

                    <div class="epa-card epa-sidebar-card">
                        <div class="epa-card-header">
                            <div>
                                <h2 class="epa-card-title">Assignment Status</h2>
                                <p class="epa-card-subtitle">Current assignment state</p>
                            </div>
                        </div>

                        <div class="epa-status-panel">

                            <div class="epa-status-main">
                                <span class="epa-status-title">
                                    {{ $employeePayrollAdjustment->is_current ? 'Current Assignment' : 'Assignment Record' }}
                                </span>

                                <span class="epa-badge {{ $statusClass }}">
                                    {{ $employeePayrollAdjustment->status_label }}
                                </span>
                            </div>

                            <div class="epa-status-details">

                                <div class="epa-detail-row">
                                    <span class="epa-detail-label">Effective now</span>
                                    <span class="epa-detail-value">
                                        {{ $employeePayrollAdjustment->is_effective ? 'Yes' : 'No' }}
                                    </span>
                                </div>

                                <div class="epa-detail-row">
                                    <span class="epa-detail-label">Recurring</span>
                                    <span class="epa-detail-value">
                                        {{ $employeePayrollAdjustment->recurring ? 'Yes' : 'No' }}
                                    </span>
                                </div>

                                <div class="epa-detail-row">
                                    <span class="epa-detail-label">Custom value</span>
                                    <span class="epa-detail-value">
                                        {{ $employeePayrollAdjustment->has_custom_value ? 'Yes' : 'No' }}
                                    </span>
                                </div>

                                @if($employeePayrollAdjustment->is_upcoming)
                                    <div class="epa-detail-row">
                                        <span class="epa-detail-label">Schedule</span>
                                        <span class="epa-detail-value" style="color:#92400e;">
                                            Upcoming
                                        </span>
                                    </div>
                                @elseif($employeePayrollAdjustment->is_expired)
                                    <div class="epa-detail-row">
                                        <span class="epa-detail-label">Schedule</span>
                                        <span class="epa-detail-value" style="color:#991b1b;">
                                            Expired
                                        </span>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    <div class="epa-card epa-sidebar-card">
                        <div class="epa-card-header">
                            <div>
                                <h2 class="epa-card-title">Payroll Rules</h2>
                                <p class="epa-card-subtitle">Inherited from master adjustment</p>
                            </div>
                        </div>

                        <div class="epa-card-body">
                            <ul class="epa-rule-list">

                                <li>
                                    <span class="epa-rule-icon">✓</span>
                                    <span>
                                        Tax treatment is inherited from the master payroll adjustment.
                                    </span>
                                </li>

                                <li>
                                    <span class="epa-rule-icon">✓</span>
                                    <span>
                                        Pension treatment is inherited from the master adjustment.
                                    </span>
                                </li>

                                <li>
                                    <span class="epa-rule-icon">✓</span>
                                    <span>
                                        Statutory classification is controlled by the master adjustment.
                                    </span>
                                </li>

                                <li>
                                    <span class="epa-rule-icon">✓</span>
                                    <span>
                                        The employee assignment may override the master amount or rate.
                                    </span>
                                </li>

                                <li>
                                    <span class="epa-rule-icon">✓</span>
                                    <span>
                                        Assignments for the same employee and adjustment cannot have overlapping active periods.
                                    </span>
                                </li>

                            </ul>
                        </div>
                    </div>

                    <div class="epa-card epa-sidebar-card">
                        <div class="epa-card-header">
                            <div>
                                <h2 class="epa-card-title">Quick Actions</h2>
                                <p class="epa-card-subtitle">Manage related records</p>
                            </div>
                        </div>

                        <div class="epa-card-body">

                            <div class="epa-action-row" style="margin-top:0;">
                                <a
                                    href="{{ route('employees.payroll-adjustments', $employee) }}"
                                    class="epa-btn epa-btn-secondary"
                                >
                                    View Employee Adjustments
                                </a>

                                @if($adjustment)
                                    <a
                                        href="{{ route('payroll-adjustments.employees', $adjustment) }}"
                                        class="epa-btn epa-btn-secondary"
                                    >
                                        View All Assigned Employees
                                    </a>
                                @endif
                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
