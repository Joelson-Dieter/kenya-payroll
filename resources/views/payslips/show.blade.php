<x-app-layout title="Payslip Details">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-border-soft: #e8eff2;
            --kp-text: #17313b;
            --kp-muted: #6d7f86;
            --kp-bg: #f5f8f9;
            --kp-success: #18794e;
            --kp-warning: #9a6700;
            --kp-danger: #b42318;
            --kp-shadow: 0 5px 18px rgba(13, 65, 84, .07);
        }

        .kp-page,
        .kp-page * {
            box-sizing: border-box;
        }

        /* PAGE SPACING: keep a clear gap below the application header */
        .kp-page {
            min-height: calc(100vh - 70px);
            margin-top: 0;
            padding: 0;
            background:
                radial-gradient(circle at 95% 0%, rgba(27,113,142,.06), transparent 27%),
                linear-gradient(180deg, #f8fbfc 0%, var(--kp-bg) 100%);
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-container {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 24px 22px 36px;
        }

        /* PAGE HEADER */
        .kp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 20px;
            padding: 19px 22px;
            border: 1px solid #d5e4e9;
            border-left: 5px solid var(--kp-primary);
            border-radius: 13px;
            background: linear-gradient(115deg, #ffffff 0%, #f0f7f9 100%);
            box-shadow: var(--kp-shadow);
        }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: var(--kp-accent);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .kp-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 24px;
            line-height: 1.3;
            font-weight: 800;
        }

        .kp-subtitle {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .kp-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s ease, transform .2s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: #fff;
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: #fff;
        }

        .kp-btn-light {
            background: #fff;
            border-color: var(--kp-border);
            color: var(--kp-primary);
        }

        .kp-btn-light:hover {
            background: var(--kp-primary-soft);
        }

        /* GENERAL CARDS */
        .kp-card {
            overflow: hidden;
            margin-bottom: 17px;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            background: #fff;
            box-shadow: var(--kp-shadow);
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 19px;
            border-bottom: 1px solid var(--kp-border-soft);
            background: linear-gradient(110deg, #f0f6f8 0%, #fff 85%);
        }

        .kp-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-card-title i {
            color: var(--kp-accent);
        }

        .kp-card-body {
            padding: 19px;
        }

        /* EMPLOYEE IDENTITY */
        .kp-identity-card {
            border-top: 4px solid var(--kp-primary);
        }

        .kp-identity {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 18px;
            align-items: start;
        }

        .kp-person {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .kp-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 56px;
            width: 56px;
            height: 56px;
            border: 1px solid #c7dfe7;
            border-radius: 14px;
            background: linear-gradient(145deg, #eaf5f8, #cfe6ee);
            color: var(--kp-primary);
            font-size: 19px;
            font-weight: 800;
        }

        .kp-person-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px 18px;
            margin-top: 7px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-meta strong {
            color: var(--kp-text);
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .kp-status:before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-issued {
            color: #18794e;
            background: #e4f6eb;
        }

        .kp-status-draft,
        .kp-status-generated {
            color: #946200;
            background: #fff3cd;
        }

        .kp-status-cancelled {
            color: #b42318;
            background: #ffebe8;
        }

        .kp-status-default {
            color: #53666e;
            background: #eef2f4;
        }

        /* FOUR DISTINCTLY COLOURED SUMMARY CARDS */
        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .kp-summary {
            position: relative;
            overflow: hidden;
            min-width: 0;
            min-height: 112px;
            padding: 17px 17px 16px;
            border: 1px solid var(--summary-border);
            border-top: 4px solid var(--summary-color);
            border-radius: 12px;
            background: var(--summary-bg);
            box-shadow: 0 4px 13px rgba(20, 50, 60, .045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .kp-summary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(20, 50, 60, .09);
        }

        .kp-summary:after {
            position: absolute;
            right: -17px;
            bottom: -27px;
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: var(--summary-decoration);
            content: "";
            pointer-events: none;
        }

        .kp-summary-basic {
            --summary-color: #2868bd;
            --summary-bg: #eff6ff;
            --summary-border: #d3e5ff;
            --summary-decoration: rgba(40,104,189,.08);
        }

        .kp-summary-gross {
            --summary-color: #087f8c;
            --summary-bg: #eafafa;
            --summary-border: #c8eceb;
            --summary-decoration: rgba(8,127,140,.08);
        }

        .kp-summary-deductions {
            --summary-color: #c56b19;
            --summary-bg: #fff6e9;
            --summary-border: #f5dfbd;
            --summary-decoration: rgba(197,107,25,.09);
        }

        .kp-summary-net {
            --summary-color: #18804d;
            --summary-bg: #eaf8ef;
            --summary-border: #c8e9d4;
            --summary-decoration: rgba(24,128,77,.09);
        }

        .kp-summary-label {
            position: relative;
            z-index: 1;
            color: var(--summary-color);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .055em;
            text-transform: uppercase;
        }

        .kp-summary-value {
            position: relative;
            z-index: 1;
            margin-top: 10px;
            color: var(--summary-color);
            font-size: 22px;
            font-weight: 800;
            line-height: 1.35;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        /* EMPLOYMENT DETAILS */
        .kp-details-card {
            border-top: 4px solid #7755b7;
        }

        .kp-details-card .kp-card-header {
            background: linear-gradient(110deg, #f5f0ff 0%, #fff 90%);
        }

        .kp-details-card .kp-card-title i {
            color: #7755b7;
        }

        .kp-details-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            column-gap: 24px;
        }

        .kp-detail {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            min-width: 0;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        .kp-detail-label {
            color: var(--kp-muted);
            flex-shrink: 0;
        }

        .kp-detail-value {
            color: var(--kp-text);
            font-weight: 700;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .kp-detail:nth-last-child(-n+3) {
            border-bottom: 0;
        }

        /* EARNINGS AND DEDUCTIONS */
        .kp-columns {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
            align-items: start;
        }

        .kp-earnings-card {
            border-top: 4px solid #16805d;
        }

        .kp-earnings-card .kp-card-header {
            background: linear-gradient(110deg, #e9f8f0 0%, #fff 90%);
        }

        .kp-earnings-card .kp-card-title i {
            color: #16805d;
        }

        .kp-deductions-card {
            border-top: 4px solid #d15a51;
        }

        .kp-deductions-card .kp-card-header {
            background: linear-gradient(110deg, #fff0ee 0%, #fff 90%);
        }

        .kp-deductions-card .kp-card-title i {
            color: #c0443c;
        }

        .kp-table-wrap {
            overflow-x: auto;
            width: 100%;
        }

        .kp-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 17px;
            border-bottom: 1px solid var(--kp-border);
            background: #f8fafb;
            color: #526870;
            font-size: 12px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .kp-table td {
            padding: 12px 17px;
            border-bottom: 1px solid #edf2f4;
            color: var(--kp-text);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-table tbody tr:not(.kp-total-row):hover td {
            background: #fafcfd;
        }

        .kp-table tr:last-child td {
            border-bottom: 0;
        }

        .kp-table .amount {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            font-weight: 700;
        }

        .kp-earnings-card .kp-table th:last-child {
            color: #16805d;
        }

        .kp-deductions-card .kp-table th:last-child {
            color: #c0443c;
        }

        .kp-total-row td {
            background: #f3f7f9;
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-earnings-card .kp-total-row td {
            background: #eaf8f0;
        }

        .kp-deductions-card .kp-total-row td {
            background: #fff3f1;
        }

        .kp-money-positive {
            color: #16804f !important;
        }

        .kp-empty-row {
            padding: 20px !important;
            color: var(--kp-muted) !important;
            text-align: center;
        }

        /* EMPLOYER CONTRIBUTIONS */
        .kp-employer-card {
            border-top: 4px solid #b47a13;
        }

        .kp-employer-card .kp-card-header {
            background: linear-gradient(110deg, #fff6e5 0%, #fff 90%);
        }

        .kp-employer-card .kp-card-title i {
            color: #b47a13;
        }

        .kp-employer-card .kp-table th:last-child {
            color: #946200;
        }

        .kp-employer-card .kp-total-row td {
            background: #fff7e8;
        }

        .kp-note {
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .kp-footer-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin: 2px 0 0;
            padding: 13px 15px;
            border: 1px solid #dbe8ed;
            border-radius: 10px;
            background: #f0f7f9;
        }

        .kp-footer-note i {
            margin-top: 3px;
            color: var(--kp-accent);
        }

        /* RESPONSIVE LAYOUT */
        @media (max-width: 1100px) {
            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-detail:nth-last-child(-n+3) {
                border-bottom: 1px solid #edf0f5;
            }

            .kp-detail:last-child {
                border-bottom: 0;
            }
        }

        @media (max-width: 760px) {
            .kp-container {
                padding: 17px 12px 25px;
            }

            .kp-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
                padding: 17px;
                margin-bottom: 15px;
            }

            .kp-title {
                font-size: 22px;
            }

            .kp-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-actions .kp-btn {
                flex: 1;
            }

            .kp-identity {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .kp-summary-grid {
                gap: 10px;
            }

            .kp-summary {
                min-height: 105px;
                padding: 14px;
            }

            .kp-summary-value {
                font-size: 19px;
            }

            .kp-details-grid,
            .kp-columns {
                grid-template-columns: 1fr;
            }

            .kp-detail:nth-last-child(-n+3) {
                border-bottom: 1px solid #edf0f5;
            }

            .kp-detail:last-child {
                border-bottom: 0;
            }

            .kp-card-body {
                padding: 15px;
            }

            .kp-card-header {
                padding: 14px 15px;
            }

            .kp-table th,
            .kp-table td {
                padding: 11px 12px;
            }
        }

        @media (max-width: 420px) {
            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary {
                min-height: auto;
            }

            .kp-person {
                align-items: flex-start;
            }

            .kp-person-name {
                font-size: 18px;
            }

            .kp-meta {
                flex-direction: column;
                gap: 5px;
            }

            .kp-actions {
                flex-direction: column;
            }

            .kp-actions .kp-btn {
                width: 100%;
                flex: auto;
            }
        }

        /* PRINT */
        @media print {
            .kp-page {
                margin: 0;
                background: #fff;
            }

            .kp-container {
                max-width: none;
                padding: 0;
            }

            .kp-header {
                padding: 10px 0;
                border: 0;
                border-bottom: 2px solid #333;
                box-shadow: none;
                background: #fff;
            }

            .kp-actions {
                display: none !important;
            }

            .kp-card,
            .kp-summary {
                box-shadow: none;
                break-inside: avoid;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .kp-card {
                margin-bottom: 10px;
            }

            .kp-summary-grid {
                gap: 8px;
            }

            .kp-summary {
                padding: 10px;
            }

            .kp-columns {
                gap: 10px;
            }

            .kp-card-header,
            .kp-table th,
            .kp-total-row td {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .kp-footer-note {
                box-shadow: none;
            }
        }
    </style>

    @php
        // Resolve details from the individual stored payslip.
        $employeeName = data_get($payslip, 'employee_name')
            ?: trim(
                (string) data_get($payslip, 'employee.first_name', '') . ' ' .
                (string) data_get($payslip, 'employee.last_name', '')
            )
            ?: data_get($payslip, 'employee.name')
            ?: 'Employee';

        $employeeNumber = data_get($payslip, 'employee_number')
            ?: data_get($payslip, 'employee.employee_number')
            ?: '—';

        $department = data_get($payslip, 'department')
            ?: data_get($payslip, 'employee.department.name')
            ?: '—';

        $jobTitle = data_get($payslip, 'job_title')
            ?: data_get($payslip, 'employee.position.name')
            ?: data_get($payslip, 'employee.position')
            ?: '—';

        $currency = strtoupper((string) (data_get($payslip, 'currency') ?: 'KES'));

        $formatMoney = function ($amount, $currencyCode = 'KES') {
            $code = strtoupper((string) ($currencyCode ?: 'KES'));
            $prefix = $code === 'KES' ? 'KSh' : $code;

            return $prefix . ' ' . number_format((float) ($amount ?? 0), 2);
        };

        $formatDate = function ($value, $format = 'd M Y') {
            return $value
                ? \Illuminate\Support\Carbon::parse($value)->format($format)
                : '—';
        };

        $initials = collect(preg_split('/\s+/', trim($employeeName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        $status = strtolower((string) (data_get($payslip, 'status') ?: 'unknown'));

        $statusClass = match ($status) {
            'issued' => 'kp-status-issued',
            'draft' => 'kp-status-draft',
            'generated' => 'kp-status-generated',
            'cancelled' => 'kp-status-cancelled',
            default => 'kp-status-default',
        };

        $statusLabel = method_exists($payslip, 'formattedStatus')
            ? $payslip->formattedStatus()
            : ucfirst(str_replace('_', ' ', $status));

        $earnings = data_get($payslip, 'earnings', []);
        $deductions = data_get($payslip, 'deductions', []);

        if (is_string($earnings)) {
            $earnings = json_decode($earnings, true) ?: [];
        }

        if (is_string($deductions)) {
            $deductions = json_decode($deductions, true) ?: [];
        }

        $earnings = is_array($earnings) ? $earnings : [];
        $deductions = is_array($deductions) ? $deductions : [];

        $periodStart = data_get($payslip, 'pay_period_start')
            ?: data_get($payslip, 'period_start');

        $periodEnd = data_get($payslip, 'pay_period_end')
            ?: data_get($payslip, 'period_end');

        $periodName = data_get($payslip, 'payroll_period_name')
            ?: data_get($payslip, 'payrollPeriod.name')
            ?: data_get($payslip, 'payrollRun.payrollPeriod.name')
            ?: 'Payroll Period';

        $grossPay = (float) data_get($payslip, 'gross_pay', 0);
        $totalDeductions = (float) data_get($payslip, 'total_deductions', 0);
        $netPay = (float) data_get($payslip, 'net_pay', 0);
        $basicSalary = (float) data_get($payslip, 'basic_salary', 0);

        $deductionFields = [
            'paye',
            'nssf',
            'shif',
            'housing_levy',
            'pension_deductions',
            'loan_deductions',
            'advance_deductions',
            'other_deductions',
            'unpaid_leave_deduction',
        ];

        $hasRecordedDeductions = count(array_filter(
            $deductionFields,
            fn ($field) => (float) data_get($payslip, $field, 0) != 0
        )) > 0;
    @endphp

    <div class="kp-page">
        <div class="kp-container">

            {{-- PAGE HEADER --}}
            <header class="kp-header">
                <div>
                    <div class="kp-eyebrow">Dieterai Payroll · Payslip Record</div>
                    <h1 class="kp-title">Payslip Details</h1>
                    <p class="kp-subtitle">
                        Review recorded earnings, statutory deductions, net pay and employer contributions.
                    </p>
                </div>

                <div class="kp-actions">
                    <a href="{{ route('payslips.index') }}" class="kp-btn kp-btn-light">
                        <i class="fa-solid fa-arrow-left"></i>
                        All Payslips
                    </a>

                    <a href="{{ route('payslips.print', $payslip) }}"
                       target="_blank"
                       rel="noopener"
                       class="kp-btn kp-btn-primary">
                        <i class="fa-solid fa-print"></i>
                        Print Payslip
                    </a>
                </div>
            </header>

            {{-- EMPLOYEE IDENTITY --}}
            <section class="kp-card kp-identity-card">
                <div class="kp-card-body">
                    <div class="kp-identity">
                        <div class="kp-person">
                            <div class="kp-avatar">{{ $initials ?: 'E' }}</div>

                            <div>
                                <h2 class="kp-person-name">{{ $employeeName }}</h2>

                                <div class="kp-meta">
                                    <span>Employee No: <strong>{{ $employeeNumber }}</strong></span>
                                    <span>Department: <strong>{{ $department }}</strong></span>
                                    <span>Job Title: <strong>{{ $jobTitle }}</strong></span>
                                </div>

                                <div class="kp-meta">
                                    <span>
                                        Payslip No:
                                        <strong>{{ data_get($payslip, 'payslip_number') ?: '—' }}</strong>
                                    </span>

                                    <span>
                                        Pay Date:
                                        <strong>{{ $formatDate(data_get($payslip, 'pay_date')) }}</strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <span class="kp-status {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- COLOURED SUMMARY CARDS --}}
            <section class="kp-summary-grid" aria-label="Payslip totals">

                <div class="kp-summary kp-summary-basic">
                    <div class="kp-summary-label">
                        <i class="fa-solid fa-wallet"></i> Basic Salary
                    </div>
                    <div class="kp-summary-value">{{ $formatMoney($basicSalary, $currency) }}</div>
                </div>

                <div class="kp-summary kp-summary-gross">
                    <div class="kp-summary-label">
                        <i class="fa-solid fa-chart-line"></i> Gross Pay
                    </div>
                    <div class="kp-summary-value">{{ $formatMoney($grossPay, $currency) }}</div>
                </div>

                <div class="kp-summary kp-summary-deductions">
                    <div class="kp-summary-label">
                        <i class="fa-solid fa-minus-circle"></i> Total Deductions
                    </div>
                    <div class="kp-summary-value">{{ $formatMoney($totalDeductions, $currency) }}</div>
                </div>

                <div class="kp-summary kp-summary-net">
                    <div class="kp-summary-label">
                        <i class="fa-solid fa-circle-check"></i> Net Pay
                    </div>
                    <div class="kp-summary-value">{{ $formatMoney($netPay, $currency) }}</div>
                </div>

            </section>

            {{-- PAYROLL AND EMPLOYMENT DETAILS --}}
            <section class="kp-card kp-details-card">
                <div class="kp-card-header">
                    <h2 class="kp-card-title">
                        <i class="fa-solid fa-id-card"></i>
                        Payroll and Employment Details
                    </h2>
                </div>

                <div class="kp-card-body">
                    <div class="kp-details-grid">

                        <div class="kp-detail">
                            <span class="kp-detail-label">Payroll Period</span>
                            <span class="kp-detail-value">{{ $periodName }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">Period Start</span>
                            <span class="kp-detail-value">{{ $formatDate($periodStart) }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">Period End</span>
                            <span class="kp-detail-value">{{ $formatDate($periodEnd) }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">Employment Type</span>
                            <span class="kp-detail-value">
                                {{ ucfirst(str_replace('_', ' ', (string) (data_get($payslip, 'employment_type') ?: '—'))) }}
                            </span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">National ID</span>
                            <span class="kp-detail-value">{{ data_get($payslip, 'national_id') ?: '—' }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">KRA PIN</span>
                            <span class="kp-detail-value">{{ data_get($payslip, 'kra_pin') ?: '—' }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">NSSF Number</span>
                            <span class="kp-detail-value">{{ data_get($payslip, 'nssf_number') ?: '—' }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">SHIF Number</span>
                            <span class="kp-detail-value">{{ data_get($payslip, 'shif_number') ?: '—' }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">Payment Method</span>
                            <span class="kp-detail-value">
                                {{ ucfirst(str_replace('_', ' ', (string) (data_get($payslip, 'payment_method') ?: '—'))) }}
                            </span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">Payment Reference</span>
                            <span class="kp-detail-value">{{ data_get($payslip, 'payment_reference') ?: '—' }}</span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">Days Worked</span>
                            <span class="kp-detail-value">
                                {{ data_get($payslip, 'days_worked') !== null ? number_format((float) data_get($payslip, 'days_worked'), 2) : '—' }}
                            </span>
                        </div>

                        <div class="kp-detail">
                            <span class="kp-detail-label">Days Absent</span>
                            <span class="kp-detail-value">
                                {{ data_get($payslip, 'days_absent') !== null ? number_format((float) data_get($payslip, 'days_absent'), 2) : '—' }}
                            </span>
                        </div>

                    </div>
                </div>
            </section>

            {{-- EARNINGS AND DEDUCTIONS --}}
            <div class="kp-columns">

                {{-- EARNINGS --}}
                <section class="kp-card kp-earnings-card">
                    <div class="kp-card-header">
                        <h2 class="kp-card-title">
                            <i class="fa-solid fa-circle-plus"></i>
                            Earnings
                        </h2>
                    </div>

                    <div class="kp-table-wrap">
                        <table class="kp-table">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th style="text-align:right;">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($earnings as $earning)
                                    <tr>
                                        <td>
                                            {{ data_get($earning, 'label') ?: data_get($earning, 'name') ?: 'Earning' }}
                                        </td>
                                        <td class="amount">
                                            {{ $formatMoney(data_get($earning, 'amount', 0), $currency) }}
                                        </td>
                                    </tr>
                                @empty
                                    @if ($basicSalary != 0)
                                        <tr>
                                            <td>Basic Salary</td>
                                            <td class="amount">{{ $formatMoney($basicSalary, $currency) }}</td>
                                        </tr>
                                    @endif

                                    @foreach ([
                                        ['Housing Allowance', 'housing_allowance'],
                                        ['Transport Allowance', 'transport_allowance'],
                                        ['Other Allowances', 'other_allowances'],
                                        ['Overtime Pay', 'overtime_pay'],
                                        ['Bonus', 'bonus'],
                                        ['Commission', 'commission'],
                                    ] as [$label, $field])
                                        @if ((float) data_get($payslip, $field, 0) != 0)
                                            <tr>
                                                <td>{{ $label }}</td>
                                                <td class="amount">
                                                    {{ $formatMoney(data_get($payslip, $field), $currency) }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach

                                    @if ($basicSalary == 0 && $grossPay == 0)
                                        <tr>
                                            <td colspan="2" class="kp-empty-row">No earnings were recorded.</td>
                                        </tr>
                                    @endif
                                @endforelse

                                <tr class="kp-total-row">
                                    <td>Gross Pay</td>
                                    <td class="amount">{{ $formatMoney($grossPay, $currency) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- EMPLOYEE DEDUCTIONS --}}
                <section class="kp-card kp-deductions-card">
                    <div class="kp-card-header">
                        <h2 class="kp-card-title">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                            Employee Deductions
                        </h2>
                    </div>

                    <div class="kp-table-wrap">
                        <table class="kp-table">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th style="text-align:right;">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($deductions as $deduction)
                                    <tr>
                                        <td>
                                            {{ data_get($deduction, 'label') ?: data_get($deduction, 'name') ?: 'Deduction' }}
                                        </td>
                                        <td class="amount">
                                            {{ $formatMoney(data_get($deduction, 'amount', 0), $currency) }}
                                        </td>
                                    </tr>
                                @empty
                                    @foreach ([
                                        ['PAYE', 'paye'],
                                        ['NSSF', 'nssf'],
                                        ['SHIF', 'shif'],
                                        ['Housing Levy', 'housing_levy'],
                                        ['Pension', 'pension_deductions'],
                                        ['Loan Deductions', 'loan_deductions'],
                                        ['Advance Deductions', 'advance_deductions'],
                                        ['Other Deductions', 'other_deductions'],
                                        ['Unpaid Leave', 'unpaid_leave_deduction'],
                                    ] as [$label, $field])
                                        @if ((float) data_get($payslip, $field, 0) != 0)
                                            <tr>
                                                <td>{{ $label }}</td>
                                                <td class="amount">
                                                    {{ $formatMoney(data_get($payslip, $field), $currency) }}
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach

                                    @unless ($hasRecordedDeductions)
                                        <tr>
                                            <td colspan="2" class="kp-empty-row">No deductions were recorded.</td>
                                        </tr>
                                    @endunless
                                @endforelse

                                <tr class="kp-total-row">
                                    <td>Total Deductions</td>
                                    <td class="amount">{{ $formatMoney($totalDeductions, $currency) }}</td>
                                </tr>

                                <tr class="kp-total-row">
                                    <td>Net Pay</td>
                                    <td class="amount kp-money-positive">{{ $formatMoney($netPay, $currency) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

            {{-- EMPLOYER CONTRIBUTIONS --}}
            <section class="kp-card kp-employer-card">
                <div class="kp-card-header">
                    <h2 class="kp-card-title">
                        <i class="fa-solid fa-building"></i>
                        Employer Contributions and Payroll Cost
                    </h2>
                </div>

                <div class="kp-table-wrap">
                    <table class="kp-table">
                        <thead>
                            <tr>
                                <th>Contribution / Cost</th>
                                <th style="text-align:right;">Amount</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Employer NSSF</td>
                                <td class="amount">
                                    {{ $formatMoney(data_get($payslip, 'employer_nssf', 0), $currency) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Employer Housing Levy</td>
                                <td class="amount">
                                    {{ $formatMoney(data_get($payslip, 'employer_housing_levy', 0), $currency) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Employer Pension</td>
                                <td class="amount">
                                    {{ $formatMoney(data_get($payslip, 'employer_pension', 0), $currency) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Other Employer Contributions</td>
                                <td class="amount">
                                    {{ $formatMoney(data_get($payslip, 'other_employer_contributions', 0), $currency) }}
                                </td>
                            </tr>

                            <tr class="kp-total-row">
                                <td>Total Employer Contributions</td>
                                <td class="amount">
                                    {{ $formatMoney(data_get($payslip, 'total_employer_contributions', 0), $currency) }}
                                </td>
                            </tr>

                            <tr class="kp-total-row">
                                <td>Total Employment Cost</td>
                                <td class="amount">
                                    {{ $formatMoney(
                                        data_get($payslip, 'total_employment_cost', data_get($payslip, 'total_payroll_cost', 0)),
                                        $currency
                                    ) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if (data_get($payslip, 'notes'))
                    <div class="kp-card-body">
                        <strong>Notes</strong>
                        <p class="kp-note" style="margin:6px 0 0;">
                            {{ data_get($payslip, 'notes') }}
                        </p>
                    </div>
                @endif
            </section>

            <p class="kp-note kp-footer-note">
                <i class="fa-solid fa-circle-info"></i>
                <span>
                    This payslip reflects the stored payroll record. Historical amounts should not be altered by changes to current employee salary settings.
                </span>
            </p>

        </div>
    </div>
</x-app-layout>