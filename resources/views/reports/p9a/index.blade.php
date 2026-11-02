<x-app-layout>
    <div class="kp-p9a-page">
        <style>
            .kp-p9a-page {
                color: #24343a;
                font-size: 16px;
                width: 100%;
            }

            .kp-p9a-page * {
                box-sizing: border-box;
            }

            .kp-p9a-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                flex-wrap: wrap;
                margin-bottom: 18px;
            }

            .kp-p9a-title {
                margin: 0;
                color: #32515c;
                font-size: 23px;
                font-weight: 700;
            }

            .kp-p9a-subtitle {
                margin-top: 5px;
                color: #65777d;
                font-size: 14px;
            }

            .kp-p9a-panel {
                background: #fff;
                border: 1px solid #dce4e7;
                border-radius: 7px;
                padding: 18px;
                margin-bottom: 18px;
            }

            .kp-p9a-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 14px;
                align-items: end;
            }

            .kp-p9a-field label {
                display: block;
                font-weight: 600;
                font-size: 14px;
                margin-bottom: 6px;
                color: #344d55;
            }

            .kp-p9a-field input,
            .kp-p9a-field select {
                width: 100%;
                min-height: 42px;
                padding: 9px 11px;
                border: 1px solid #cbd6da;
                border-radius: 5px;
                background: #fff;
                color: #24343a;
                font-size: 16px;
            }

            .kp-p9a-btn {
                display: inline-flex;
                justify-content: center;
                align-items: center;
                gap: 7px;
                min-height: 42px;
                padding: 9px 15px;
                border: 1px solid #32515c;
                border-radius: 5px;
                background: #32515c;
                color: #fff;
                font-size: 15px;
                font-weight: 600;
                text-decoration: none;
                cursor: pointer;
                font-family: inherit;
            }

            .kp-p9a-btn:hover {
                background: #243f48;
                color: #fff;
            }

            .kp-p9a-btn-secondary {
                background: #fff;
                color: #32515c;
            }

            .kp-p9a-btn-secondary:hover {
                background: #f1f5f6;
                color: #243f48;
            }

            .kp-p9a-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 9px;
                margin-top: 15px;
            }

            .kp-p9a-company {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
            }

            .kp-p9a-stat {
                border: 1px solid #dce4e7;
                border-radius: 6px;
                padding: 13px;
                background: #fafcfc;
            }

            .kp-p9a-stat-label {
                font-size: 13px;
                color: #667980;
                margin-bottom: 5px;
            }

            .kp-p9a-stat-value {
                color: #32515c;
                font-weight: 700;
                font-size: 20px;
                overflow-wrap: anywhere;
            }

            .kp-p9a-section-title {
                color: #32515c;
                font-size: 18px;
                font-weight: 700;
                margin: 0 0 14px;
            }

            .kp-p9a-warning {
                border: 1px solid #e8d29a;
                background: #fff9e9;
                color: #6d5010;
                border-radius: 5px;
                padding: 12px 14px;
                margin-bottom: 10px;
                font-size: 14px;
            }

            .kp-p9a-success {
                border: 1px solid #a7c9b7;
                background: #eff8f2;
                color: #245b3d;
                border-radius: 5px;
                padding: 12px 14px;
                margin-bottom: 14px;
            }

            .kp-p9a-status {
                display: inline-block;
                border-radius: 4px;
                padding: 5px 9px;
                font-size: 13px;
                font-weight: 700;
                background: #fff0d3;
                color: #805b10;
            }

            .kp-p9a-table-wrap {
                width: 100%;
                overflow-x: auto;
                border: 1px solid #dce4e7;
                border-radius: 6px;
            }

            .kp-p9a-table {
                width: 100%;
                border-collapse: collapse;
                min-width: 1450px;
                font-size: 13px;
            }

            .kp-p9a-table th,
            .kp-p9a-table td {
                padding: 10px 9px;
                text-align: right;
                white-space: nowrap;
                border-bottom: 1px solid #e5eaec;
            }

            .kp-p9a-table thead th {
                background: #32515c;
                color: #fff;
                font-weight: 700;
            }

            .kp-p9a-table th:first-child,
            .kp-p9a-table td:first-child {
                text-align: left;
                position: sticky;
                left: 0;
            }

            .kp-p9a-table tbody td:first-child {
                background: #fff;
            }

            .kp-p9a-table tbody tr:nth-child(even) td {
                background: #f7f9fa;
            }

            .kp-p9a-table tbody tr:nth-child(even) td:first-child {
                background: #f7f9fa;
            }

            .kp-p9a-table .kp-p9a-total td {
                background: #eaf0f2 !important;
                color: #24434d;
                font-weight: 700;
                border-top: 2px solid #32515c;
            }

            .kp-p9a-muted {
                color: #667980;
                font-size: 14px;
            }

            .kp-p9a-empty {
                padding: 30px 18px;
                text-align: center;
                color: #667980;
            }

            .kp-p9a-key {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }

            .kp-p9a-key div {
                padding: 11px;
                border: 1px solid #e0e7e9;
                border-radius: 5px;
                font-size: 14px;
            }

            .kp-p9a-export-description {
                margin: 0 0 15px;
                color: #667980;
                font-size: 14px;
                line-height: 1.6;
            }

            .kp-p9a-export-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                align-items: center;
                margin-top: 15px;
            }

            @media (max-width: 1000px) {
                .kp-p9a-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .kp-p9a-company,
                .kp-p9a-key {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 600px) {
                .kp-p9a-grid {
                    grid-template-columns: 1fr;
                }

                .kp-p9a-panel {
                    padding: 13px;
                }

                .kp-p9a-title {
                    font-size: 21px;
                }
            }
        </style>

        <div class="kp-p9a-header">
            <div>
                <h1 class="kp-p9a-title">P9A — Annual Tax Deduction Card</h1>
                <div class="kp-p9a-subtitle">
                    Annual PAYE report based on posted payroll records.
                </div>
            </div>

            <a href="{{ route('reports.p9a.exports.index') }}"
               class="kp-p9a-btn kp-p9a-btn-secondary">
                Export History
            </a>
        </div>

        @if ($errors->any())
            <div class="kp-p9a-panel" role="alert">
                @foreach ($errors->all() as $error)
                    <div class="kp-p9a-warning">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="kp-p9a-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- Individual P9A report filters --}}
        <div class="kp-p9a-panel">
            <h2 class="kp-p9a-section-title">Individual P9A Report</h2>

            <form method="GET" action="{{ route('reports.p9a.index') }}">
                <div class="kp-p9a-grid">
                    @if ($isSuperAdmin)
                        <div class="kp-p9a-field">
                            <label for="company_id">Company</label>
                            <select id="company_id" name="company_id" required>
                                @foreach ($companies as $companyOption)
                                    <option
                                        value="{{ $companyOption->id }}"
                                        @selected((int) request('company_id', $company->id) === (int) $companyOption->id)
                                    >
                                        {{ $companyOption->trading_name ?: $companyOption->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="kp-p9a-field">
                        <label for="employee_id">Employee</label>
                        <select id="employee_id" name="employee_id">
                            <option value="">Select an employee</option>

                            @foreach ($employees as $employeeOption)
                                <option
                                    value="{{ $employeeOption->id }}"
                                    @selected((string) $employeeId === (string) $employeeOption->id)
                                >
                                    {{ $employeeOption->employee_number }}
                                    — {{ $employeeOption->first_name }}
                                    {{ $employeeOption->middle_name }}
                                    {{ $employeeOption->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kp-p9a-field">
                        <label for="year">Tax year</label>
                        <select id="year" name="year" required>
                            @for ($taxYear = now()->year; $taxYear >= 2000; $taxYear--)
                                <option
                                    value="{{ $taxYear }}"
                                    @selected((int) $year === $taxYear)
                                >
                                    {{ $taxYear }}
                                </option>
                            @endfor

                            @if ((int) $year > now()->year)
                                <option value="{{ $year }}" selected>
                                    {{ $year }}
                                </option>
                            @endif
                        </select>
                    </div>

                    <div class="kp-p9a-field">
                        <button type="submit" class="kp-p9a-btn" style="width:100%">
                            Generate Report
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Bulk P9A export form --}}
        <div class="kp-p9a-panel">
            <h2 class="kp-p9a-section-title">Bulk P9A and Employer Reports</h2>

            <p class="kp-p9a-export-description">
                Generate annual P9A documents for employees in the selected company.
                Bulk exports run through the background queue. You can monitor
                progress and download completed files from Export History.
            </p>

            <form method="POST" action="{{ route('reports.p9a.exports.store') }}">
                @csrf

                <div class="kp-p9a-grid">
                    @if ($isSuperAdmin)
                        <div class="kp-p9a-field">
                            <label for="bulk_company_id">Company</label>
                            <select id="bulk_company_id" name="company_id" required>
                                @foreach ($companies as $companyOption)
                                    <option
                                        value="{{ $companyOption->id }}"
                                        @selected((int) old('company_id', request('company_id', $company->id)) === (int) $companyOption->id)
                                    >
                                        {{ $companyOption->trading_name ?: $companyOption->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="kp-p9a-field">
                        <label for="bulk_year">Tax year</label>
                        <select id="bulk_year" name="year" required>
                            @for ($taxYear = now()->year; $taxYear >= 2000; $taxYear--)
                                <option
                                    value="{{ $taxYear }}"
                                    @selected((int) old('year', $year) === $taxYear)
                                >
                                    {{ $taxYear }}
                                </option>
                            @endfor

                            @if ((int) old('year', $year) > now()->year)
                                <option
                                    value="{{ old('year', $year) }}"
                                    selected
                                >
                                    {{ old('year', $year) }}
                                </option>
                            @endif
                        </select>
                    </div>

                    <div class="kp-p9a-field">
                        <label for="export_type">Export format</label>
                        <select id="export_type" name="export_type" required>
                            <option value="p9a_zip" @selected(old('export_type') === 'p9a_zip')>
                                Individual P9A PDFs — ZIP
                            </option>
                            <option value="p9a_combined" @selected(old('export_type') === 'p9a_combined')>
                                All P9A forms — Combined PDF
                            </option>
                            <option value="employer_annual_csv" @selected(old('export_type') === 'employer_annual_csv')>
                                Employer Annual Report — CSV
                            </option>
                            <option value="employer_annual_pdf" @selected(old('export_type') === 'employer_annual_pdf')>
                                Employer Annual Summary — PDF
                            </option>
                        </select>
                    </div>

                    <div class="kp-p9a-field">
                        <button type="submit" class="kp-p9a-btn" style="width:100%">
                            Queue Bulk Export
                        </button>
                    </div>
                </div>
            </form>

            <div class="kp-p9a-export-actions">
                <a href="{{ route('reports.p9a.exports.index') }}"
                   class="kp-p9a-btn kp-p9a-btn-secondary">
                    View Export History
                </a>
            </div>

            <div class="kp-p9a-warning" style="margin-top:15px;margin-bottom:0;">
                <strong>Review required:</strong>
                Generated reports are provisional. Verify posted payroll,
                missing months, taxable benefits, deductions, reliefs and
                applicable tax rules before issuing or using figures for
                statutory reporting.
            </div>
        </div>

        @if ($report)
            <div class="kp-p9a-panel">
                <h2 class="kp-p9a-section-title">Employer and Employee Details</h2>

                <div class="kp-p9a-company">
                    <div class="kp-p9a-stat">
                        <div class="kp-p9a-stat-label">Employer</div>
                        <div class="kp-p9a-stat-value">
                            {{ $company->trading_name ?: $company->name }}
                        </div>
                        <div class="kp-p9a-muted">
                            KRA PIN: {{ $company->kra_pin ?: 'Not recorded' }}
                        </div>
                    </div>

                    <div class="kp-p9a-stat">
                        <div class="kp-p9a-stat-label">Employee</div>
                        <div class="kp-p9a-stat-value">
                            {{ trim($report['employee']->first_name . ' ' . $report['employee']->middle_name . ' ' . $report['employee']->last_name) }}
                        </div>
                        <div class="kp-p9a-muted">
                            Employee no.: {{ $report['employee']->employee_number ?: 'Not recorded' }}
                        </div>
                    </div>

                    <div class="kp-p9a-stat">
                        <div class="kp-p9a-stat-label">Tax Year</div>
                        <div class="kp-p9a-stat-value">{{ $report['year'] }}</div>
                        <div class="kp-p9a-muted">
                            Employee KRA PIN:
                            {{ $report['employee']->kra_pin ?: 'Not recorded' }}
                        </div>
                    </div>
                </div>

                <div class="kp-p9a-actions">
                    <a
                        href="{{ route('reports.p9a.print', [
                            'company_id' => $company->id,
                            'employee_id' => $report['employee']->id,
                            'year' => $report['year'],
                        ]) }}"
                        class="kp-p9a-btn"
                    >
                        Download P9A PDF
                    </a>

                    <button
                        type="button"
                        class="kp-p9a-btn kp-p9a-btn-secondary"
                        onclick="window.print()"
                    >
                        Print Preview
                    </button>
                </div>
            </div>

            <div class="kp-p9a-panel">
                <h2 class="kp-p9a-section-title">Report Status</h2>

                @if ($report['complete'])
                    <span class="kp-p9a-status">Checks Passed</span>
                    <p class="kp-p9a-muted">
                        The service reported no outstanding completeness warnings.
                        Verify the figures and supporting records before issuing.
                    </p>
                @else
                    <span class="kp-p9a-status">Provisional — Review Required</span>
                    <p class="kp-p9a-muted">
                        Do not issue this report as a verified annual tax certificate
                        until the missing data and warnings have been resolved.
                    </p>
                @endif

                <div style="margin-top:14px">
                    @forelse ($report['warnings'] as $warning)
                        <div class="kp-p9a-warning">{{ $warning }}</div>
                    @empty
                        <div class="kp-p9a-muted">No service warnings were returned.</div>
                    @endforelse
                </div>
            </div>

            <div class="kp-p9a-panel">
                <h2 class="kp-p9a-section-title">Annual Summary</h2>

                <div class="kp-p9a-company">
                    <div class="kp-p9a-stat">
                        <div class="kp-p9a-stat-label">Gross Pay (D)</div>
                        <div class="kp-p9a-stat-value">
                            {{ number_format($report['totals']['D'], 2) }}
                        </div>
                    </div>

                    <div class="kp-p9a-stat">
                        <div class="kp-p9a-stat-label">Chargeable Pay (K)</div>
                        <div class="kp-p9a-stat-value">
                            {{ number_format($report['totals']['K'], 2) }}
                        </div>
                    </div>

                    <div class="kp-p9a-stat">
                        <div class="kp-p9a-stat-label">PAYE Deducted (O)</div>
                        <div class="kp-p9a-stat-value">
                            {{ number_format($report['totals']['O'], 2) }}
                        </div>
                    </div>
                </div>

                <p class="kp-p9a-muted" style="margin-top:12px">
                    Posted payroll months found:
                    {{ $report['totals']['months_with_posted_payroll'] }} of 12.
                    Amounts are in KSh.
                </p>
            </div>

            <div class="kp-p9a-panel">
                <h2 class="kp-p9a-section-title">Monthly P9A Figures</h2>

                <div class="kp-p9a-muted" style="margin-bottom:12px">
                    The table shows recorded or provisional amounts. A displayed zero
                    for an unavailable field does not establish that no taxable benefit
                    or eligible deduction existed.
                </div>

                <div class="kp-p9a-table-wrap">
                    <table class="kp-p9a-table">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>A — Basic Pay</th>
                                <th>B — Non-cash Benefits</th>
                                <th>C — Value of Quarters</th>
                                <th>D — Gross Pay</th>
                                <th>E1</th>
                                <th>E2</th>
                                <th>E3</th>
                                <th>E — Pension Deduction</th>
                                <th>F — AHL</th>
                                <th>G — SHIF</th>
                                <th>H — PRMF</th>
                                <th>I — Mortgage Interest</th>
                                <th>J — Total Deductions</th>
                                <th>K — Chargeable Pay</th>
                                <th>L — Tax Charged</th>
                                <th>M — Personal Relief</th>
                                <th>N — Insurance Relief</th>
                                <th>O — PAYE</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($report['months'] as $month)
                                <tr>
                                    <td>
                                        {{ $month['month'] }}
                                        @if (! $month['has_posted_payroll'])
                                            <span title="No eligible posted payroll found">*</span>
                                        @endif
                                    </td>

                                    @foreach ([
                                        'A', 'B', 'C', 'D',
                                        'E1', 'E2', 'E3', 'E',
                                        'F', 'G', 'H', 'I', 'J',
                                        'K', 'L', 'M', 'N', 'O'
                                    ] as $field)
                                        <td>{{ number_format($month[$field], 2) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach

                            <tr class="kp-p9a-total">
                                <td>ANNUAL TOTAL</td>

                                @foreach ([
                                    'A', 'B', 'C', 'D',
                                    'E1', 'E2', 'E3', 'E',
                                    'F', 'G', 'H', 'I', 'J',
                                    'K', 'L', 'M', 'N', 'O'
                                ] as $field)
                                    <td>{{ number_format($report['totals'][$field], 2) }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="kp-p9a-muted" style="margin-top:10px">
                    * No eligible posted payroll snapshot was found for that month.
                    Confirm the employee's payroll history before finalizing the card.
                </p>
            </div>

            <div class="kp-p9a-panel">
                <h2 class="kp-p9a-section-title">Field Guide</h2>

                <div class="kp-p9a-key">
                    <div>
                        <strong>A–D:</strong>
                        Basic pay, non-cash benefits, quarters and gross pay.
                    </div>
                    <div>
                        <strong>E–J:</strong>
                        Retirement deductions and other applicable deductions.
                    </div>
                    <div>
                        <strong>K–O:</strong>
                        Chargeable pay, tax, reliefs and PAYE deducted.
                    </div>
                </div>

                <p class="kp-p9a-muted" style="margin-top:12px">
                    This is an internal payroll report preview, not confirmation of
                    submission to KRA iTax. Reconcile the report with the applicable
                    tax-year KRA P9A instructions and supporting employee records.
                </p>
            </div>
        @else
            <div class="kp-p9a-panel">
                <div class="kp-p9a-empty">
                    <strong>Select an employee and tax year to generate a P9A report.</strong>
                    <p style="margin-top:8px">
                        Only eligible posted payroll records are considered.
                    </p>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
