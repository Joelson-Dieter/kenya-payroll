<x-app-layout title="Pension Contribution Details">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e3e7;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-success: #16734a;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-info: #145b8c;
            --kp-info-soft: #edf6fc;
            --kp-white: #ffffff;
            --kp-shadow: 0 10px 28px rgba(13, 65, 84, .08);
        }

        .kp-pension-show-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 18px 20px 34px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 14px;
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
            color: #9aaab0;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 22px;
            margin-bottom: 18px;
            border: 1px solid var(--kp-border);
            border-radius: 16px;
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #f7fbfc 100%
            );
            box-shadow: var(--kp-shadow);
            position: relative;
            overflow: hidden;
        }

        .kp-page-header::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: var(--kp-primary);
        }

        .kp-header-main {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            min-width: 0;
        }

        .kp-header-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 20px;
        }

        .kp-eyebrow {
            margin: 0 0 3px;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-page-subtitle {
            margin: 6px 0 0;
            color: var(--kp-muted);
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 14px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: #fff;
            box-shadow: 0 5px 13px rgba(13, 65, 84, .18);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .kp-btn-secondary {
            background: #fff;
            color: var(--kp-primary);
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd2d8;
        }

        .kp-status-strip {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 18px;
            align-items: center;
            margin-bottom: 18px;
            padding: 16px 18px;
            border: 1px solid var(--kp-border);
            border-radius: 14px;
            background: var(--kp-white);
            box-shadow: var(--kp-shadow);
        }

        .kp-status-copy {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kp-status-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-status-label {
            margin: 0;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .kp-status-description {
            margin: 3px 0 0;
            color: var(--kp-text);
            font-weight: 650;
        }

        .kp-status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 32px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .kp-status-calculated {
            color: var(--kp-info);
            background: var(--kp-info-soft);
        }

        .kp-status-posted {
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .kp-status-remitted {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-status-reversed {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
        }

        .kp-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column,
        .kp-sidebar {
            min-width: 0;
        }

        .kp-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 15px;
            box-shadow: var(--kp-shadow);
            overflow: hidden;
            margin-bottom: 18px;
        }

        .kp-card:last-child {
            margin-bottom: 0;
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 18px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(
                180deg,
                #ffffff 0%,
                #fbfdfe 100%
            );
        }

        .kp-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .kp-card-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 14px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-body {
            padding: 18px;
        }

        .kp-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0;
        }

        .kp-info-item {
            padding: 14px 16px;
            border-bottom: 1px solid #e9eff1;
        }

        .kp-info-item:nth-child(odd) {
            border-right: 1px solid #e9eff1;
        }

        .kp-info-item:nth-last-child(-n + 2) {
            border-bottom: 0;
        }

        .kp-info-label {
            margin: 0 0 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-info-value {
            margin: 0;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 750;
            word-break: break-word;
        }

        .kp-info-value a {
            color: var(--kp-primary);
            text-decoration: none;
        }

        .kp-info-value a:hover {
            text-decoration: underline;
        }

        .kp-money-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .kp-money-card {
            position: relative;
            padding: 16px;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            background: #fbfdfe;
            overflow: hidden;
        }

        .kp-money-card::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 3px;
            background: var(--kp-primary);
        }

        .kp-money-label {
            margin: 0 0 8px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-money-value {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 22px;
            line-height: 1.15;
            font-weight: 850;
        }

        .kp-money-note {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-contribution-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kp-contribution-table th,
        .kp-contribution-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e9eff1;
            text-align: left;
            vertical-align: middle;
        }

        .kp-contribution-table th {
            width: 55%;
            color: var(--kp-muted);
            background: #fbfdfe;
            font-size: 13px;
            font-weight: 750;
        }

        .kp-contribution-table td {
            color: var(--kp-text);
            font-weight: 700;
        }

        .kp-contribution-table tr:last-child th,
        .kp-contribution-table tr:last-child td {
            border-bottom: 0;
        }

        .kp-total-row th,
        .kp-total-row td {
            background: var(--kp-primary-soft);
            color: var(--kp-primary-dark);
            font-weight: 850;
            font-size: 17px;
        }

        .kp-rate {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .kp-rate-badge {
            display: inline-flex;
            padding: 4px 8px;
            border-radius: 6px;
            background: #f0f4f5;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
        }

        .kp-sidebar-card {
            padding: 18px;
        }

        .kp-sidebar-title {
            margin: 0 0 13px;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 850;
        }

        .kp-workflow {
            position: relative;
            display: grid;
            gap: 0;
        }

        .kp-workflow-step {
            position: relative;
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr);
            gap: 11px;
            min-height: 63px;
        }

        .kp-workflow-step:not(:last-child)::before {
            content: "";
            position: absolute;
            left: 16px;
            top: 32px;
            width: 2px;
            height: 43px;
            background: #dbe6e9;
        }

        .kp-workflow-dot {
            position: relative;
            z-index: 1;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 2px solid #d5e1e5;
            background: #fff;
            color: #82949b;
            font-size: 12px;
        }

        .kp-workflow-step.active .kp-workflow-dot {
            border-color: var(--kp-primary);
            background: var(--kp-primary);
            color: #fff;
        }

        .kp-workflow-step.complete .kp-workflow-dot {
            border-color: var(--kp-success);
            background: var(--kp-success);
            color: #fff;
        }

        .kp-workflow-content {
            padding-top: 2px;
        }

        .kp-workflow-name {
            margin: 0;
            color: var(--kp-text);
            font-weight: 800;
        }

        .kp-workflow-note {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-note-box {
            padding: 13px 14px;
            border: 1px solid #dce9ed;
            border-radius: 10px;
            background: #f8fbfc;
            color: var(--kp-text);
            line-height: 1.55;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .kp-amount-highlight {
            padding: 18px;
            border-radius: 13px;
            background: linear-gradient(
                135deg,
                var(--kp-primary) 0%,
                #155a70 100%
            );
            color: #fff;
            box-shadow: 0 10px 22px rgba(13, 65, 84, .16);
        }

        .kp-amount-highlight-label {
            margin: 0 0 6px;
            font-size: 13px;
            opacity: .82;
            font-weight: 700;
        }

        .kp-amount-highlight-value {
            margin: 0;
            font-size: 28px;
            line-height: 1.1;
            font-weight: 900;
        }

        .kp-amount-highlight-note {
            margin: 7px 0 0;
            font-size: 12px;
            opacity: .82;
        }

        .kp-alert {
            margin-bottom: 18px;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 650;
        }

        .kp-alert-success {
            border: 1px solid #c8e7d6;
            background: var(--kp-success-soft);
            color: #12613f;
        }

        .kp-alert-error {
            border: 1px solid #f0c9c4;
            background: var(--kp-danger-soft);
            color: #922018;
        }

        @media (max-width: 1050px) {
            .kp-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .kp-sidebar .kp-card {
                margin-bottom: 0;
            }
        }

        @media (max-width: 760px) {
            .kp-pension-show-page {
                padding: 14px 12px 28px;
            }

            .kp-page-header {
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-status-strip {
                grid-template-columns: 1fr;
            }

            .kp-money-grid,
            .kp-info-grid,
            .kp-sidebar {
                grid-template-columns: 1fr;
            }

            .kp-info-item:nth-child(odd) {
                border-right: 0;
            }

            .kp-info-item:nth-last-child(-n + 2) {
                border-bottom: 1px solid #e9eff1;
            }

            .kp-info-item:last-child {
                border-bottom: 0;
            }

            .kp-contribution-table th,
            .kp-contribution-table td {
                padding: 10px;
            }
        }
    </style>

    <div class="kp-pension-show-page">

        {{-- Breadcrumbs --}}
        <div class="kp-breadcrumbs">
            <a href="{{ route('employee-pension-enrollments.index') }}">
                Pension Enrollments
            </a>

            <span class="kp-breadcrumb-separator">
                <i class="fa-solid fa-chevron-right"></i>
            </span>

            <a href="{{ route('pension-contributions.index') }}">
                Pension Contributions
            </a>

            <span class="kp-breadcrumb-separator">
                <i class="fa-solid fa-chevron-right"></i>
            </span>

            <span>
                Contribution Details
            </span>
        </div>


        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif


        {{-- Page Header --}}
        <div class="kp-page-header">

            <div class="kp-header-main">

                <div class="kp-header-icon">
                    <i class="fa-solid fa-piggy-bank"></i>
                </div>

                <div>
                    <p class="kp-eyebrow">
                        Pension Administration
                    </p>

                    <h1 class="kp-page-title">
                        Pension Contribution Details
                    </h1>

                    <p class="kp-page-subtitle">
                        Review the employee and employer contribution,
                        payroll linkage, tax treatment and posting status.
                    </p>
                </div>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('pension-contributions.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Contributions
                </a>

                @if(
                    !in_array(
                        $pensionContribution->status,
                        ['posted', 'remitted', 'reversed'],
                        true
                    )
                )
                    <a
                        href="{{ route('pension-contributions.edit', $pensionContribution) }}"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-pen"></i>
                        Edit Contribution
                    </a>
                @endif

            </div>

        </div>


        {{-- Status --}}
        @php
            $status = strtolower(
                $pensionContribution->status ?? 'calculated'
            );

            $statusClass = match ($status) {
                'posted' => 'kp-status-posted',
                'remitted' => 'kp-status-remitted',
                'reversed' => 'kp-status-reversed',
                default => 'kp-status-calculated',
            };

            $statusIcon = match ($status) {
                'posted' => 'fa-circle-check',
                'remitted' => 'fa-paper-plane',
                'reversed' => 'fa-rotate-left',
                default => 'fa-calculator',
            };

            $employee = $pensionContribution->employee;
            $scheme = $pensionContribution->pensionScheme;
            $enrollment = $pensionContribution->employeePensionEnrollment;
            $period = $pensionContribution->payrollPeriod;
            $run = $pensionContribution->payrollRun;

            $employeeName = $employee
                ? trim(
                    ($employee->first_name ?? '') .
                    ' ' .
                    ($employee->last_name ?? '')
                )
                : '—';

            $periodLabel = '—';

            if ($period) {
                $periodLabel =
                    $period->name
                    ?? $period->period_name
                    ?? (
                        isset($period->year, $period->month)
                            ? $period->year . ' / ' . str_pad(
                                $period->month,
                                2,
                                '0',
                                STR_PAD_LEFT
                            )
                            : 'Payroll Period #' . $period->id
                    );
            }

            $runLabel = $run
                ? (
                    $run->run_number
                    ?? $run->reference
                    ?? $run->name
                    ?? 'Payroll Run #' . $run->id
                )
                : '—';

            $employeeContribution =
                (float) ($pensionContribution->employee_contribution ?? 0);

            $employerContribution =
                (float) ($pensionContribution->employer_contribution ?? 0);

            $totalContribution =
                (float) ($pensionContribution->total_contribution
                    ?? ($employeeContribution + $employerContribution));

            $pensionableEarnings =
                (float) ($pensionContribution->pensionable_earnings ?? 0);

            $taxDeductible =
                (float) ($pensionContribution->tax_deductible_amount ?? 0);

            $nonDeductible =
                (float) ($pensionContribution->non_deductible_amount ?? 0);

            $employeeRate =
                $pensionContribution->employee_contribution_rate;

            $employerRate =
                $pensionContribution->employer_contribution_rate;
        @endphp


        <div class="kp-status-strip">

            <div class="kp-status-copy">

                <div class="kp-status-icon">
                    <i class="fa-solid {{ $statusIcon }}"></i>
                </div>

                <div>
                    <p class="kp-status-label">
                        Contribution Status
                    </p>

                    <p class="kp-status-description">
                        This pension contribution is currently
                        {{ str_replace('_', ' ', $status) }}.
                    </p>
                </div>

            </div>

            <span class="kp-status-badge {{ $statusClass }}">
                <i class="fa-solid {{ $statusIcon }}"></i>
                {{ str_replace('_', ' ', $status) }}
            </span>

        </div>


        <div class="kp-layout">

            {{-- Main Column --}}
            <div class="kp-main-column">

                {{-- Employee & Scheme --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-title-wrap">

                            <div class="kp-card-icon">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>

                            <h2 class="kp-card-title">
                                Employee & Pension Scheme
                            </h2>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-info-grid">

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Employee
                                </p>

                                <p class="kp-info-value">
                                    {{ $employeeName }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Employee Number
                                </p>

                                <p class="kp-info-value">
                                    {{ $employee?->employee_number ?? '—' }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Pension Scheme
                                </p>

                                <p class="kp-info-value">
                                    {{ $scheme?->name ?? '—' }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Scheme Type
                                </p>

                                <p class="kp-info-value">
                                    {{ $scheme?->scheme_type
                                        ? ucwords(str_replace('_', ' ', $scheme->scheme_type))
                                        : '—' }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Membership Number
                                </p>

                                <p class="kp-info-value">
                                    {{ $enrollment?->membership_number ?? '—' }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Contribution Date
                                </p>

                                <p class="kp-info-value">
                                    {{ $pensionContribution->contribution_date?->format('d M Y') ?? '—' }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Payroll Linkage --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-title-wrap">

                            <div class="kp-card-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>

                            <h2 class="kp-card-title">
                                Payroll Linkage
                            </h2>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-info-grid">

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Payroll Period
                                </p>

                                <p class="kp-info-value">
                                    {{ $periodLabel }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Payroll Run
                                </p>

                                <p class="kp-info-value">
                                    {{ $runLabel }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Contribution ID
                                </p>

                                <p class="kp-info-value">
                                    #{{ $pensionContribution->id }}
                                </p>

                            </div>

                            <div class="kp-info-item">

                                <p class="kp-info-label">
                                    Created
                                </p>

                                <p class="kp-info-value">
                                    {{ $pensionContribution->created_at?->format('d M Y H:i') ?? '—' }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Contribution Summary --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-title-wrap">

                            <div class="kp-card-icon">
                                <i class="fa-solid fa-coins"></i>
                            </div>

                            <h2 class="kp-card-title">
                                Contribution Summary
                            </h2>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-money-grid">

                            <div class="kp-money-card">

                                <p class="kp-money-label">
                                    Pensionable Earnings
                                </p>

                                <p class="kp-money-value">
                                    KSh {{ number_format($pensionableEarnings, 2) }}
                                </p>

                                <p class="kp-money-note">
                                    Contribution basis
                                </p>

                            </div>

                            <div class="kp-money-card">

                                <p class="kp-money-label">
                                    Employee Contribution
                                </p>

                                <p class="kp-money-value">
                                    KSh {{ number_format($employeeContribution, 2) }}
                                </p>

                                <p class="kp-money-note">
                                    Employee share
                                </p>

                            </div>

                            <div class="kp-money-card">

                                <p class="kp-money-label">
                                    Employer Contribution
                                </p>

                                <p class="kp-money-value">
                                    KSh {{ number_format($employerContribution, 2) }}
                                </p>

                                <p class="kp-money-note">
                                    Employer share
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Contribution Structure --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-title-wrap">

                            <div class="kp-card-icon">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>

                            <h2 class="kp-card-title">
                                Contribution Structure
                            </h2>

                        </div>

                    </div>

                    <div class="kp-card-body" style="padding:0;">

                        <table class="kp-contribution-table">

                            <tbody>

                                <tr>

                                    <th>
                                        Employee contribution type
                                    </th>

                                    <td>
                                        {{ ucfirst(
                                            $pensionContribution->employee_contribution_type
                                                ?? '—'
                                        ) }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Employee contribution rate
                                    </th>

                                    <td>

                                        @if(
                                            $pensionContribution->employee_contribution_type
                                                === 'percentage'
                                        )

                                            <span class="kp-rate">
                                                {{ number_format(
                                                    (float) ($employeeRate ?? 0),
                                                    4
                                                ) }}%

                                                <span class="kp-rate-badge">
                                                    Percentage
                                                </span>
                                            </span>

                                        @else

                                            <span class="kp-rate">
                                                KSh {{ number_format(
                                                    (float) (
                                                        $pensionContribution->employee_fixed_amount
                                                        ?? 0
                                                    ),
                                                    2
                                                ) }}

                                                <span class="kp-rate-badge">
                                                    Fixed
                                                </span>
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Employer contribution type
                                    </th>

                                    <td>
                                        {{ ucfirst(
                                            $pensionContribution->employer_contribution_type
                                                ?? '—'
                                        ) }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Employer contribution rate
                                    </th>

                                    <td>

                                        @if(
                                            $pensionContribution->employer_contribution_type
                                                === 'percentage'
                                        )

                                            <span class="kp-rate">
                                                {{ number_format(
                                                    (float) ($employerRate ?? 0),
                                                    4
                                                ) }}%

                                                <span class="kp-rate-badge">
                                                    Percentage
                                                </span>
                                            </span>

                                        @else

                                            <span class="kp-rate">
                                                KSh {{ number_format(
                                                    (float) (
                                                        $pensionContribution->employer_fixed_amount
                                                        ?? 0
                                                    ),
                                                    2
                                                ) }}

                                                <span class="kp-rate-badge">
                                                    Fixed
                                                </span>
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Employee contribution
                                    </th>

                                    <td>
                                        KSh {{ number_format(
                                            $employeeContribution,
                                            2
                                        ) }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Employer contribution
                                    </th>

                                    <td>
                                        KSh {{ number_format(
                                            $employerContribution,
                                            2
                                        ) }}
                                    </td>

                                </tr>

                                <tr class="kp-total-row">

                                    <th>
                                        Total contribution
                                    </th>

                                    <td>
                                        KSh {{ number_format(
                                            $totalContribution,
                                            2
                                        ) }}
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- Tax Treatment --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-title-wrap">

                            <div class="kp-card-icon">
                                <i class="fa-solid fa-receipt"></i>
                            </div>

                            <h2 class="kp-card-title">
                                Tax Treatment
                            </h2>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-money-grid">

                            <div class="kp-money-card">

                                <p class="kp-money-label">
                                    Tax Deductible
                                </p>

                                <p class="kp-money-value">
                                    KSh {{ number_format(
                                        $taxDeductible,
                                        2
                                    ) }}
                                </p>

                                <p class="kp-money-note">
                                    Deductible contribution amount
                                </p>

                            </div>

                            <div class="kp-money-card">

                                <p class="kp-money-label">
                                    Non-Deductible
                                </p>

                                <p class="kp-money-value">
                                    KSh {{ number_format(
                                        $nonDeductible,
                                        2
                                    ) }}
                                </p>

                                <p class="kp-money-note">
                                    Amount outside deductible treatment
                                </p>

                            </div>

                            <div class="kp-money-card">

                                <p class="kp-money-label">
                                    Total Contribution
                                </p>

                                <p class="kp-money-value">
                                    KSh {{ number_format(
                                        $totalContribution,
                                        2
                                    ) }}
                                </p>

                                <p class="kp-money-note">
                                    Employee + employer
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Notes --}}
                @if(filled($pensionContribution->notes))

                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-title-wrap">

                                <div class="kp-card-icon">
                                    <i class="fa-solid fa-note-sticky"></i>
                                </div>

                                <h2 class="kp-card-title">
                                    Notes
                                </h2>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-note-box">
                                {{ $pensionContribution->notes }}
                            </div>

                        </div>

                    </div>

                @endif

            </div>


            {{-- Sidebar --}}
            <aside class="kp-sidebar">

                {{-- Total Amount --}}
                <div class="kp-card">

                    <div class="kp-sidebar-card">

                        <div class="kp-amount-highlight">

                            <p class="kp-amount-highlight-label">
                                Total Pension Contribution
                            </p>

                            <p class="kp-amount-highlight-value">
                                KSh {{ number_format(
                                    $totalContribution,
                                    2
                                ) }}
                            </p>

                            <p class="kp-amount-highlight-note">
                                Employee and employer combined
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Workflow --}}
                <div class="kp-card">

                    <div class="kp-sidebar-card">

                        <h3 class="kp-sidebar-title">
                            Contribution Workflow
                        </h3>

                        @php
                            $workflow = [
                                'calculated' => [
                                    'label' => 'Calculated',
                                    'icon' => 'fa-calculator',
                                    'note' => 'Contribution has been calculated.',
                                ],
                                'posted' => [
                                    'label' => 'Posted',
                                    'icon' => 'fa-circle-check',
                                    'note' => 'Contribution has been posted.',
                                ],
                                'remitted' => [
                                    'label' => 'Remitted',
                                    'icon' => 'fa-paper-plane',
                                    'note' => 'Contribution has been remitted.',
                                ],
                            ];

                            $workflowOrder = [
                                'calculated',
                                'posted',
                                'remitted',
                            ];

                            $currentIndex = array_search(
                                $status,
                                $workflowOrder,
                                true
                            );

                            $currentIndex =
                                $currentIndex === false
                                    ? 0
                                    : $currentIndex;
                        @endphp

                        <div class="kp-workflow">

                            @foreach($workflow as $key => $step)

                                @php
                                    $stepIndex = array_search(
                                        $key,
                                        $workflowOrder,
                                        true
                                    );

                                    $stepClass = '';

                                    if ($key === $status) {
                                        $stepClass = 'active';
                                    } elseif (
                                        $stepIndex !== false &&
                                        $stepIndex < $currentIndex
                                    ) {
                                        $stepClass = 'complete';
                                    }
                                @endphp

                                <div class="kp-workflow-step {{ $stepClass }}">

                                    <div class="kp-workflow-dot">
                                        @if($stepClass === 'complete')
                                            <i class="fa-solid fa-check"></i>
                                        @else
                                            <i class="fa-solid {{ $step['icon'] }}"></i>
                                        @endif
                                    </div>

                                    <div class="kp-workflow-content">

                                        <p class="kp-workflow-name">
                                            {{ $step['label'] }}
                                        </p>

                                        <p class="kp-workflow-note">
                                            {{ $step['note'] }}
                                        </p>

                                    </div>

                                </div>

                            @endforeach

                            @if($status === 'reversed')

                                <div class="kp-workflow-step active">

                                    <div class="kp-workflow-dot">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </div>

                                    <div class="kp-workflow-content">

                                        <p class="kp-workflow-name">
                                            Reversed
                                        </p>

                                        <p class="kp-workflow-note">
                                            This contribution has been reversed.
                                        </p>

                                    </div>

                                </div>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- Record Information --}}
                <div class="kp-card">

                    <div class="kp-sidebar-card">

                        <h3 class="kp-sidebar-title">
                            Record Information
                        </h3>

                        <div class="kp-info-item" style="padding: 10px 0; border-bottom: 1px solid #e9eff1;">

                            <p class="kp-info-label">
                                Contribution ID
                            </p>

                            <p class="kp-info-value">
                                #{{ $pensionContribution->id }}
                            </p>

                        </div>

                        <div class="kp-info-item" style="padding: 10px 0; border-bottom: 1px solid #e9eff1;">

                            <p class="kp-info-label">
                                Contribution Date
                            </p>

                            <p class="kp-info-value">
                                {{ $pensionContribution->contribution_date?->format('d M Y') ?? '—' }}
                            </p>

                        </div>

                        <div class="kp-info-item" style="padding: 10px 0; border-bottom: 1px solid #e9eff1;">

                            <p class="kp-info-label">
                                Created At
                            </p>

                            <p class="kp-info-value">
                                {{ $pensionContribution->created_at?->format('d M Y H:i') ?? '—' }}
                            </p>

                        </div>

                        <div class="kp-info-item" style="padding: 10px 0; border-bottom:0;">

                            <p class="kp-info-label">
                                Last Updated
                            </p>

                            <p class="kp-info-value">
                                {{ $pensionContribution->updated_at?->format('d M Y H:i') ?? '—' }}
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Actions --}}
                <div class="kp-card">

                    <div class="kp-sidebar-card">

                        <h3 class="kp-sidebar-title">
                            Actions
                        </h3>

                        <div style="display:grid; gap:9px;">

                            <a
                                href="{{ route('pension-contributions.index') }}"
                                class="kp-btn kp-btn-secondary"
                                style="width:100%;"
                            >
                                <i class="fa-solid fa-list"></i>
                                All Contributions
                            </a>

                            @if(
                                !in_array(
                                    $status,
                                    ['posted', 'remitted', 'reversed'],
                                    true
                                )
                            )

                                <a
                                    href="{{ route('pension-contributions.edit', $pensionContribution) }}"
                                    class="kp-btn kp-btn-primary"
                                    style="width:100%;"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                    Edit Contribution
                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            </aside>

        </div>

    </div>

</x-app-layout>