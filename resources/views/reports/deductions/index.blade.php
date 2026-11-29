<x-app-layout title="Deduction Reports">

    @php
        $hasReport = !is_null($report);

        $totals = $hasReport ? data_get($report, 'totals', []) : [];
        $rows = $hasReport ? collect(data_get($report, 'rows', [])) : collect();
        $period = $hasReport ? data_get($report, 'period') : null;
        $payrollRun = $hasReport ? data_get($report, 'payroll_run') : null;

        $formatMoney = fn ($value) => 'KSh ' . number_format((float) ($value ?? 0), 2);

        /*
         * Dynamic deduction columns are supplied by the controller.
         * Each column represents one configured deduction component.
         */
        $deductionColumns = collect($deductionColumns ?? data_get($report, 'deduction_columns', []))
            ->map(function ($column, $key) {
                if (is_string($column)) {
                    return [
                        'key' => (string) $key,
                        'label' => $column,
                    ];
                }

                return [
                    'key' => (string) data_get($column, 'key', $key),
                    'label' => (string) data_get($column, 'label', data_get($column, 'name', data_get($column, 'code', 'Deduction'))),
                ];
            })
            ->filter(fn ($column) => $column['key'] !== '')
            ->unique('key')
            ->values();

        /*
         * If the controller did not supply columns, discover them
         * from the employee deduction snapshots already in the report.
         */
        if ($deductionColumns->isEmpty()) {
            $discovered = [];

            foreach ($rows as $row) {
                $lines = data_get($row, 'deduction_lines', []);

                foreach ((array) $lines as $line) {
                    $key = data_get($line, 'key')
                        ?? data_get($line, 'code');

                    $label = data_get($line, 'label')
                        ?? data_get($line, 'name')
                        ?? $key;

                    if ($key && !isset($discovered[$key])) {
                        $discovered[$key] = [
                            'key' => (string) $key,
                            'label' => (string) $label,
                        ];
                    }
                }
            }

            $deductionColumns = collect(array_values($discovered));
        }

        /*
         * Read an employee's amount for a particular configured
         * deduction. Prefer the keyed amount map, then use the
         * individual deduction lines as a fallback.
         */
        $deductionAmount = function ($source, $key) {
            $amounts = data_get($source, 'deduction_amounts', []);

            if (is_array($amounts) && array_key_exists($key, $amounts)) {
                return (float) $amounts[$key];
            }

            if ($amounts instanceof \Illuminate\Support\Collection && $amounts->has($key)) {
                return (float) $amounts->get($key);
            }

            foreach ((array) data_get($source, 'deduction_lines', []) as $line) {
                $lineKey = (string) (
                    data_get($line, 'key')
                    ?? data_get($line, 'code')
                    ?? ''
                );

                if ($lineKey === (string) $key) {
                    return (float) data_get($line, 'amount', 0);
                }
            }

            return 0.0;
        };

        /*
         * Dynamic component totals are provided by the report service
         * under deductions_by_component.
         */
        $deductionTotal = function ($key) use ($totals, $deductionAmount, $rows) {
            $componentTotals = data_get($totals, 'deductions_by_component', []);

            if (is_array($componentTotals) && array_key_exists($key, $componentTotals)) {
                return (float) $componentTotals[$key];
            }

            if ($componentTotals instanceof \Illuminate\Support\Collection && $componentTotals->has($key)) {
                return (float) $componentTotals->get($key);
            }

            return $rows->sum(fn ($row) => $deductionAmount($row, $key));
        };

        $deductionTypes = (array) ($deductionTypes ?? []);

        $selectedDeductionType = request('deduction_type');

        $selectedDeductionLabel = $selectedDeductionType
            ? ($deductionTypes[$selectedDeductionType] ?? null)
            : null;

        $periodLabel = function ($period) {
            if (!$period) {
                return '—';
            }

            if ($name = data_get($period, 'name')) {
                return $name;
            }

            $start = data_get($period, 'start_date');
            $end = data_get($period, 'end_date');

            if ($start && $end) {
                try {
                    return \Carbon\Carbon::parse($start)->format('d M Y')
                        . ' – '
                        . \Carbon\Carbon::parse($end)->format('d M Y');
                } catch (\Throwable $e) {
                    return $start . ' – ' . $end;
                }
            }

            return 'Payroll Period #' . data_get($period, 'id', '—');
        };

        $statutoryColumns = [
            'paye' => 'PAYE',
            'nssf' => 'NSSF',
            'shif' => 'SHIF',
            'housing_levy' => 'Housing Levy',
            'helb' => 'HELB',
            'pension' => 'Pension',
        ];

        $employeeCount = (int) data_get($totals, 'employee_count', $rows->count());
    @endphp

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dce6ea;
            --kp-text: #18323b;
            --kp-muted: #6b7d84;
            --kp-success: #16794c;
            --kp-danger: #b42318;
            --kp-shadow: 0 5px 18px rgba(13, 65, 84, .06);
        }

        .kp-deductions-page,
        .kp-deductions-page * {
            box-sizing: border-box;
        }

        .kp-deductions-page {
            width: 100%;
            padding: 18px 20px 32px;
            color: var(--kp-text);
            font-family: inherit;
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-deductions-page button,
        .kp-deductions-page input,
        .kp-deductions-page select {
            font: inherit;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 20px;
        }

        .kp-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 600;
        }

        .kp-breadcrumb span:last-child {
            color: var(--kp-primary);
        }

        .kp-heading-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kp-heading-icon,
        .kp-stat-icon,
        .kp-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-heading-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
        }

        .kp-heading-icon svg {
            width: 24px;
            height: 24px;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-description {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
        }

        .kp-header-actions {
            display: flex;
            gap: 9px;
            flex-shrink: 0;
        }

        .kp-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .kp-btn svg {
            width: 19px;
            height: 19px;
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: white;
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: white;
        }

        .kp-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 18px;
        }

        .kp-stat-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 16px;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            background: white;
            box-shadow: var(--kp-shadow);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--kp-primary);
        }

        .kp-stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .kp-stat-label {
            margin: 0 0 7px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .035em;
        }

        .kp-stat-value {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            line-height: 1.35;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-stat-note {
            margin-top: 7px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-stat-icon {
            width: 39px;
            height: 39px;
            border-radius: 9px;
        }

        .kp-stat-icon svg {
            width: 21px;
            height: 21px;
        }

        .kp-report-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            background: white;
            box-shadow: var(--kp-shadow);
        }

        .kp-report-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--kp-primary);
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 19px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-result-count {
            display: inline-flex;
            align-items: center;
            min-height: 35px;
            padding: 6px 12px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #fbfcfd;
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-filter-area {
            padding: 19px;
            border-bottom: 1px solid var(--kp-border);
            background: #fbfcfd;
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 7px;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-select {
            width: 100%;
            min-width: 0;
            min-height: 44px;
            padding: 9px 12px;
            border: 1px solid #cbd9de;
            border-radius: 7px;
            background: white;
            color: var(--kp-text);
            font-family: inherit;
            font-size: 15px;
            outline: none;
        }

        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            grid-column: 1 / -1;
        }

        .kp-filter-submit,
        .kp-filter-reset {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 17px;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
        }

        .kp-filter-submit {
            border: 0;
            background: var(--kp-primary);
            color: white;
        }

        .kp-filter-submit:hover {
            background: var(--kp-primary-dark);
        }

        .kp-filter-reset {
            border: 1px solid var(--kp-border);
            background: white;
            color: var(--kp-text);
        }

        .kp-filter-reset:hover {
            background: #f7fafb;
        }

        .kp-report-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 15px 19px;
            border-bottom: 1px solid var(--kp-border);
            background: var(--kp-primary-soft);
        }

        .kp-period-info {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 22px;
        }

        .kp-meta-item {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-meta-item strong {
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-filter-badge {
            display: inline-flex;
            align-items: center;
            min-height: 33px;
            padding: 5px 11px;
            border: 1px solid #c9dce2;
            border-radius: 6px;
            background: white;
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .kp-table {
            width: 100%;
            min-width: 1650px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 14px;
        }

        .kp-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 13px 11px;
            border-bottom: 1px solid #cbd9de;
            background: #f4f8f9;
            color: var(--kp-primary-dark);
            font-size: 12px;
            line-height: 1.4;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .025em;
            white-space: nowrap;
        }

        .kp-table thead th.amount {
            text-align: right;
        }

        .kp-table tbody td {
            padding: 13px 11px;
            border-bottom: 1px solid #edf1f3;
            color: var(--kp-text);
            font-size: 14px;
            line-height: 1.45;
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table tbody tr:hover td {
            background: #fbfdfe;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-number {
            width: 48px;
            color: var(--kp-muted) !important;
            text-align: center;
        }

        .kp-employee-cell {
            min-width: 200px;
        }

        .kp-employee-name {
            display: block;
            color: var(--kp-primary-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-employee-number {
            display: block;
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-department,
        .kp-position {
            color: #465d65;
        }

        .kp-amount {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .kp-zero {
            color: #9aa8ad !important;
        }

        .kp-total-cell {
            color: var(--kp-primary-dark) !important;
            font-weight: 800;
        }

        .kp-net-cell {
            color: var(--kp-success) !important;
            font-weight: 800;
        }

        .kp-grand-total {
            border-top: 2px solid var(--kp-primary);
            background: #f4f8f9;
        }

        .kp-grand-total td {
            padding: 15px 11px !important;
            border-bottom: 0 !important;
            color: var(--kp-primary-dark) !important;
            font-size: 14px !important;
            font-weight: 800 !important;
        }

        .kp-empty-state {
            padding: 54px 20px 58px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 58px;
            height: 58px;
            margin-bottom: 14px;
            border-radius: 13px;
        }

        .kp-empty-icon svg {
            width: 27px;
            height: 27px;
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 600px;
            margin: 7px auto 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .kp-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 13px;
            font-weight: 600;
        }

        @media (max-width: 1250px) {
            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1000px) {
            .kp-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-page-header {
                align-items: flex-start;
            }
        }

        @media (max-width: 800px) {
            .kp-deductions-page {
                padding: 14px 12px 26px;
            }

            .kp-page-header {
                flex-direction: column;
            }

            .kp-header-actions,
            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-report-meta,
            .kp-period-info,
            .kp-card-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 520px) {
            .kp-stats-grid {
                grid-template-columns: 1fr;
            }

            .kp-page-title {
                font-size: 24px;
            }

            .kp-filter-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-filter-submit,
            .kp-filter-reset {
                width: 100%;
            }
        }
    </style>

    <div class="kp-deductions-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div class="kp-page-heading">
                <div class="kp-breadcrumb">
                    <span>Reports</span>
                    <span>›</span>
                    <span>Deduction Report</span>
                </div>

                <div class="kp-heading-row">
                    <div class="kp-heading-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h5"/>
                            <path d="M8 16h3"/>
                            <path d="M16 11v6"/>
                            <path d="M13 14l3 3 3-3"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="kp-page-title">Deduction Report</h1>
                        <p class="kp-page-description">
                            Review statutory deductions and every configured employee deduction separately.
                        </p>
                    </div>
                </div>
            </div>

            @if ($hasReport)
                <div class="kp-header-actions">
                    <a href="{{ route('reports.deductions.print', request()->only([
                        'payroll_period_id',
                        'department_id',
                        'employee_id',
                        'position_id',
                        'employment_status',
                        'deduction_type',
                    ])) }}"
                       target="_blank"
                       rel="noopener"
                       class="kp-btn kp-btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9V3h12v6"/>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                            <path d="M6 14h12v7H6z"/>
                            <path d="M18 12h.01"/>
                        </svg>
                        Print Report
                    </a>
                </div>
            @endif
        </div>

        {{-- SUMMARY CARDS --}}
        @if ($hasReport)
            <div class="kp-stats-grid">

                <div class="kp-stat-card">
                    <div class="kp-stat-top">
                        <div>
                            <p class="kp-stat-label">Employees</p>
                            <p class="kp-stat-value">{{ number_format($employeeCount) }}</p>
                            <div class="kp-stat-note">Employees included in report</div>
                        </div>
                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="kp-stat-card">
                    <div class="kp-stat-top">
                        <div>
                            <p class="kp-stat-label">Total Deductions</p>
                            <p class="kp-stat-value">{{ $formatMoney(data_get($totals, 'total_deductions', 0)) }}</p>
                            <div class="kp-stat-note">Posted employee deductions</div>
                        </div>
                        <div class="kp-stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 2v20"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                @foreach ($statutoryColumns as $key => $label)
                    <div class="kp-stat-card">
                        <div class="kp-stat-top">
                            <div>
                                <p class="kp-stat-label">{{ $label }}</p>
                                <p class="kp-stat-value">{{ $formatMoney(data_get($totals, $key, 0)) }}</p>
                                <div class="kp-stat-note">Employee {{ $label }} deductions</div>
                            </div>
                            <div class="kp-stat-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M4 19V5M4 19h16M8 16v-5M12 16V8M16 16v-8M20 16V4"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Individual configured deduction summaries --}}
                @foreach ($deductionColumns as $column)
                    <div class="kp-stat-card">
                        <div class="kp-stat-top">
                            <div>
                                <p class="kp-stat-label">{{ $column['label'] }}</p>
                                <p class="kp-stat-value">{{ $formatMoney($deductionTotal($column['key'])) }}</p>
                                <div class="kp-stat-note">Total {{ $column['label'] }}</div>
                            </div>
                            <div class="kp-stat-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <path d="M7 8h10M7 12h6M7 16h4"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        @endif

        {{-- MAIN REPORT CARD --}}
        <div class="kp-report-card">

            <div class="kp-card-header">
                <div>
                    <h2 class="kp-card-title">Deduction Report</h2>
                    <p class="kp-card-subtitle">
                        Select a payroll period and optional filters to review employee deductions.
                    </p>
                </div>

                @if ($hasReport)
                    <div class="kp-result-count">
                        {{ number_format($rows->count()) }}
                        {{ $rows->count() === 1 ? 'employee' : 'employees' }}
                    </div>
                @endif
            </div>

            {{-- FILTER FORM --}}
            <div class="kp-filter-area">
                <form method="GET" action="{{ route('reports.deductions.index') }}">
                    <div class="kp-filter-grid">

                        <div class="kp-field">
                            <label for="payroll_period_id">
                                Payroll Period <span class="kp-required">*</span>
                            </label>

                            <select id="payroll_period_id" name="payroll_period_id"
                                    class="kp-select" required>
                                <option value="">Select payroll period</option>

                                @foreach ($periods as $periodOption)
                                    <option value="{{ $periodOption->id }}"
                                        @selected((string) request('payroll_period_id') === (string) $periodOption->id)>
                                        {{ $periodLabel($periodOption) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('payroll_period_id')
                                <div class="kp-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="kp-field">
                            <label for="department_id">Department</label>
                            <select id="department_id" name="department_id" class="kp-select">
                                <option value="">All Departments</option>

                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}"
                                        @selected((string) request('department_id') === (string) $department->id)>
                                        {{ $department->name
                                            ?? $department->title
                                            ?? $department->code
                                            ?? 'Department #' . $department->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-field">
                            <label for="employee_id">Employee</label>
                            <select id="employee_id" name="employee_id" class="kp-select">
                                <option value="">All Employees</option>

                                @foreach ($employees as $employee)
                                    @php
                                        $employeeName = $employee->full_name
                                            ?? $employee->name
                                            ?? trim(
                                                ($employee->first_name ?? '') . ' ' .
                                                ($employee->middle_name ?? '') . ' ' .
                                                ($employee->last_name ?? '')
                                            );

                                        $employeeName = trim($employeeName)
                                            ?: 'Employee #' . $employee->id;

                                        $employeeNumber = $employee->employee_number
                                            ?? $employee->staff_number
                                            ?? $employee->employee_no;
                                    @endphp

                                    <option value="{{ $employee->id }}"
                                        @selected((string) request('employee_id') === (string) $employee->id)>
                                        {{ $employeeNumber ? $employeeNumber . ' — ' : '' }}{{ $employeeName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-field">
                            <label for="position_id">Position</label>
                            <select id="position_id" name="position_id" class="kp-select">
                                <option value="">All Positions</option>

                                @foreach ($positions as $position)
                                    <option value="{{ $position->id }}"
                                        @selected((string) request('position_id') === (string) $position->id)>
                                        {{ $position->title
                                            ?? $position->position_name
                                            ?? $position->job_title
                                            ?? $position->code
                                            ?? 'Position #' . $position->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-field">
                            <label for="deduction_type">Deduction Type</label>
                            <select id="deduction_type" name="deduction_type" class="kp-select">
                                <option value="">All Deductions</option>

                                @foreach ($deductionTypes as $key => $label)
                                    <option value="{{ $key }}"
                                        @selected((string) request('deduction_type') === (string) $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-field">
                            <label for="employment_status">Employment Status</label>
                            <select id="employment_status" name="employment_status" class="kp-select">
                                <option value="">All Statuses</option>
                                <option value="active" @selected(request('employment_status') === 'active')>Active</option>
                                <option value="inactive" @selected(request('employment_status') === 'inactive')>Inactive</option>
                                <option value="terminated" @selected(request('employment_status') === 'terminated')>Terminated</option>
                                <option value="on_leave" @selected(request('employment_status') === 'on_leave')>On Leave</option>
                            </select>
                        </div>

                        <div class="kp-filter-actions">
                            <button type="submit" class="kp-filter-submit">Generate Report</button>
                            <a href="{{ route('reports.deductions.index') }}" class="kp-filter-reset">
                                Reset Filters
                            </a>
                        </div>

                    </div>
                </form>
            </div>

            {{-- REPORT METADATA --}}
            @if ($hasReport && $period)
                <div class="kp-report-meta">
                    <div class="kp-period-info">
                        <div class="kp-meta-item">
                            <span>Period:</span>
                            <strong>{{ $periodLabel($period) }}</strong>
                        </div>

                        @if (data_get($period, 'start_date') && data_get($period, 'end_date'))
                            <div class="kp-meta-item">
                                <span>Dates:</span>
                                <strong>
                                    {{ \Carbon\Carbon::parse(data_get($period, 'start_date'))->format('d M Y') }}
                                    –
                                    {{ \Carbon\Carbon::parse(data_get($period, 'end_date'))->format('d M Y') }}
                                </strong>
                            </div>
                        @endif

                        @if ($payrollRun)
                            <div class="kp-meta-item">
                                <span>Run:</span>
                                <strong>#{{ data_get($payrollRun, 'id', '—') }}</strong>
                            </div>
                        @endif
                    </div>

                    @if ($selectedDeductionLabel)
                        <div class="kp-filter-badge">
                            Showing: {{ $selectedDeductionLabel }}
                        </div>
                    @endif
                </div>
            @endif

            {{-- REPORT TABLE --}}
            @if ($hasReport)

                @if ($rows->isNotEmpty())
                    <div class="kp-table-wrapper">
                        <table class="kp-table">

                            <thead>
                                <tr>
                                    <th class="kp-number">#</th>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Position</th>

                                    @foreach ($statutoryColumns as $label)
                                        <th class="amount">{{ $label }}</th>
                                    @endforeach

                                    @foreach ($deductionColumns as $column)
                                        <th class="amount">{{ $column['label'] }}</th>
                                    @endforeach

                                    <th class="amount">Total Deductions</th>
                                    <th class="amount">Net Salary</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($rows as $index => $row)
                                    <tr>
                                        <td class="kp-number">{{ $index + 1 }}</td>

                                        <td class="kp-employee-cell">
                                            <span class="kp-employee-name">
                                                {{ data_get($row, 'employee_name', '—') }}
                                            </span>

                                            @if (data_get($row, 'employee_number'))
                                                <span class="kp-employee-number">
                                                    {{ data_get($row, 'employee_number') }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="kp-department">
                                            {{ data_get($row, 'department', '—') }}
                                        </td>

                                        <td class="kp-position">
                                            {{ data_get($row, 'position', '—') }}
                                        </td>

                                        @foreach ($statutoryColumns as $key => $label)
                                            @php $amount = (float) data_get($row, $key, 0); @endphp
                                            <td class="kp-amount {{ $amount == 0 ? 'kp-zero' : '' }}">
                                                {{ number_format($amount, 2) }}
                                            </td>
                                        @endforeach

                                        @foreach ($deductionColumns as $column)
                                            @php
                                                $amount = $deductionAmount($row, $column['key']);
                                            @endphp
                                            <td class="kp-amount {{ $amount == 0 ? 'kp-zero' : '' }}">
                                                {{ number_format($amount, 2) }}
                                            </td>
                                        @endforeach

                                        <td class="kp-amount kp-total-cell">
                                            {{ number_format((float) data_get($row, 'total_deductions', 0), 2) }}
                                        </td>

                                        <td class="kp-amount kp-net-cell">
                                            {{ number_format((float) data_get($row, 'net_salary', 0), 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr class="kp-grand-total">
                                    <td colspan="4">GRAND TOTAL</td>

                                    @foreach ($statutoryColumns as $key => $label)
                                        <td class="kp-amount">
                                            {{ number_format((float) data_get($totals, $key, 0), 2) }}
                                        </td>
                                    @endforeach

                                    @foreach ($deductionColumns as $column)
                                        <td class="kp-amount">
                                            {{ number_format($deductionTotal($column['key']), 2) }}
                                        </td>
                                    @endforeach

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'total_deductions', 0), 2) }}
                                    </td>

                                    <td class="kp-amount">
                                        {{ number_format((float) data_get($totals, 'net_salary', 0), 2) }}
                                    </td>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                @else
                    <div class="kp-empty-state">
                        <div class="kp-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                                <path d="M8.5 11h5"/>
                            </svg>
                        </div>

                        <h3 class="kp-empty-title">No deduction records found</h3>

                        <p class="kp-empty-text">
                            No processed payroll records match the selected payroll period and filters.
                            Try another period or remove some filters.
                        </p>
                    </div>
                @endif

            @else
                <div class="kp-empty-state">
                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h5"/>
                            <path d="M8 16h3"/>
                        </svg>
                    </div>

                    <h3 class="kp-empty-title">Select a payroll period</h3>

                    <p class="kp-empty-text">
                        Select a payroll period above to generate a detailed deduction report
                        showing statutory deductions and each configured deduction separately.
                    </p>
                </div>
            @endif

        </div>
    </div>

</x-app-layout>
