<x-app-layout title="Salary Calculator" pageTitle="Salary Calculator">

    <style>
        .kp-salary-calculator {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dce5e9;
            --kp-text: #243746;
            --kp-muted: #647785;
            --kp-surface: #ffffff;
            --kp-page: #f5f8fa;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-salary-calculator * {
            box-sizing: border-box;
        }

        .kp-salary-calculator .kp-sc-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            flex-wrap: wrap;
            margin: 0 0 22px;
        }

        .kp-salary-calculator .kp-sc-eyebrow {
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .kp-salary-calculator .kp-sc-title {
            margin: 0;
            font-size: 27px;
            line-height: 1.25;
            font-weight: 800;
            color: var(--kp-primary-dark);
        }

        .kp-salary-calculator .kp-sc-subtitle {
            margin: 8px 0 0;
            color: var(--kp-muted);
            line-height: 1.6;
            max-width: 760px;
        }

        .kp-salary-calculator .kp-sc-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 999px;
            background: #e6f5ec;
            color: #17643a;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-salary-calculator .kp-sc-panel {
            background: var(--kp-surface);
            border: 1px solid var(--kp-border);
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(13, 65, 84, .055);
            margin-bottom: 22px;
        }

        .kp-salary-calculator .kp-sc-panel-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 0 18px;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-salary-calculator .kp-sc-heading-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 11px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 19px;
        }

        .kp-salary-calculator .kp-sc-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .kp-salary-calculator .kp-sc-field {
            min-width: 0;
        }

        .kp-salary-calculator .kp-sc-field label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #344957;
            font-size: 14px;
        }

        .kp-salary-calculator .kp-sc-field input {
            width: 100%;
            min-height: 46px;
            border: 1px solid #cbd8df;
            border-radius: 9px;
            padding: 10px 12px;
            background: #fff;
            color: var(--kp-text);
            font-size: 16px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .kp-salary-calculator .kp-sc-field input:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-salary-calculator .kp-sc-help {
            display: block;
            margin-top: 7px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .kp-salary-calculator .kp-sc-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .kp-salary-calculator .kp-sc-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            min-height: 45px;
            padding: 11px 19px;
            border: 1px solid transparent;
            border-radius: 9px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 750;
            cursor: pointer;
        }

        .kp-salary-calculator .kp-sc-button-primary {
            background: var(--kp-primary);
            color: #fff;
        }

        .kp-salary-calculator .kp-sc-button-primary:hover {
            background: var(--kp-primary-dark);
        }

        .kp-salary-calculator .kp-sc-button-secondary {
            background: #fff;
            border-color: var(--kp-border);
            color: var(--kp-primary);
        }

        .kp-salary-calculator .kp-sc-alert {
            border: 1px solid #f0caca;
            background: #fff1f1;
            color: #9d2424;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .kp-salary-calculator .kp-sc-alert ul {
            padding-left: 20px;
            margin: 5px 0 0;
        }

        .kp-salary-calculator .kp-sc-results-heading {
            margin: 0 0 16px;
            color: var(--kp-primary-dark);
            font-size: 21px;
            font-weight: 800;
        }

        .kp-salary-calculator .kp-sc-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .kp-salary-calculator .kp-sc-summary-card {
            border-radius: 12px;
            padding: 18px;
            border: 1px solid transparent;
            min-width: 0;
        }

        .kp-salary-calculator .kp-sc-summary-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
            opacity: .88;
        }

        .kp-salary-calculator .kp-sc-summary-value {
            font-size: clamp(19px, 2vw, 25px);
            font-weight: 850;
            letter-spacing: -.4px;
            overflow-wrap: anywhere;
        }

        .kp-salary-calculator .kp-sc-card-gross {
            background: #eaf3f6;
            border-color: #d0e4eb;
            color: #0d4154;
        }

        .kp-salary-calculator .kp-sc-card-net {
            background: #e8f7ed;
            border-color: #ccebd6;
            color: #17643a;
        }

        .kp-salary-calculator .kp-sc-card-deductions {
            background: #fff1e8;
            border-color: #f4ddcc;
            color: #91451e;
        }

        .kp-salary-calculator .kp-sc-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-salary-calculator .kp-sc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        .kp-salary-calculator .kp-sc-table th,
        .kp-salary-calculator .kp-sc-table td {
            padding: 13px 12px;
            border-bottom: 1px solid #e7edf0;
            text-align: left;
        }

        .kp-salary-calculator .kp-sc-table th {
            background: #f4f8fa;
            color: #425867;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .kp-salary-calculator .kp-sc-table td:last-child,
        .kp-salary-calculator .kp-sc-table th:last-child {
            text-align: right;
            white-space: nowrap;
        }

        .kp-salary-calculator .kp-sc-table .kp-sc-total-row td {
            background: #f1f7f9;
            color: var(--kp-primary-dark);
            font-weight: 850;
            border-top: 2px solid #cbdde4;
        }

        .kp-salary-calculator .kp-sc-table .kp-sc-net-row td {
            background: #e8f7ed;
            color: #17643a;
            font-weight: 850;
            font-size: 17px;
        }

        .kp-salary-calculator .kp-sc-rate-note {
            background: #f6f9fb;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 18px;
            color: #526775;
            font-size: 13px;
            line-height: 1.65;
        }

        .kp-salary-calculator .kp-sc-section-title {
            margin: 22px 0 10px;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-salary-calculator .kp-sc-disclaimer {
            font-size: 12px;
            color: var(--kp-muted);
            line-height: 1.65;
            margin-top: 16px;
        }

        @media (max-width: 760px) {
            .kp-salary-calculator .kp-sc-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-salary-calculator .kp-sc-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-salary-calculator .kp-sc-panel {
                padding: 16px;
            }

            .kp-salary-calculator .kp-sc-title {
                font-size: 23px;
            }

            .kp-salary-calculator .kp-sc-actions {
                justify-content: stretch;
            }

            .kp-salary-calculator .kp-sc-actions .kp-sc-button {
                flex: 1 1 100%;
            }
        }
    </style>

    <div class="kp-salary-calculator">

        <div class="kp-sc-header">
            <div>
                <div class="kp-sc-eyebrow">PAYROLL TOOLS</div>
                <h1 class="kp-sc-title">Gross Salary Calculator</h1>
                <p class="kp-sc-subtitle">
                    Estimate Kenya statutory deductions and take-home pay
                    using the rates configured in Dieterai Payroll for
                    the selected month.
                </p>
            </div>

            <div class="kp-sc-badge">
                <span aria-hidden="true">●</span>
                Standalone estimate
            </div>
        </div>

        @if ($errors->any())
            <div class="kp-sc-alert" role="alert">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="kp-sc-panel">
            <h2 class="kp-sc-panel-heading">
                <span class="kp-sc-heading-icon" aria-hidden="true">₭</span>
                Enter salary details
            </h2>

            <form
                method="POST"
                action="{{ route('salary-calculator.calculate') }}"
            >
                @csrf

                <div class="kp-sc-form-grid">
                    <div class="kp-sc-field">
                        <label for="payroll_month">Payroll month</label>
                        <input
                            type="month"
                            id="payroll_month"
                            name="payroll_month"
                            value="{{ old('payroll_month', $defaults['payroll_month']) }}"
                            max="{{ now()->format('Y-m') }}"
                            required
                        >
                        <span class="kp-sc-help">
                            Statutory rates are resolved using the selected
                            month's final day.
                        </span>
                    </div>

                    <div class="kp-sc-field">
                        <label for="gross_salary">Gross monthly salary (KSh)</label>
                        <input
                            type="number"
                            id="gross_salary"
                            name="gross_salary"
                            min="0"
                            max="999999999"
                            step="0.01"
                            value="{{ old('gross_salary', $defaults['gross_salary']) }}"
                            placeholder="e.g. 85000"
                            required
                        >
                        <span class="kp-sc-help">
                            Enter gross monthly earnings before employee
                            deductions.
                        </span>
                    </div>

                    <div class="kp-sc-field">
                        <label for="pension_contribution">
                            Employee pension contribution (KSh)
                        </label>
                        <input
                            type="number"
                            id="pension_contribution"
                            name="pension_contribution"
                            min="0"
                            max="999999999"
                            step="0.01"
                            value="{{ old('pension_contribution', $defaults['pension_contribution']) }}"
                        >
                        <span class="kp-sc-help">
                            Optional. Enter the monthly employee contribution.
                            The estimator applies its combined tax-deduction limit.
                        </span>
                    </div>

                    <div class="kp-sc-field">
                        <label for="mortgage_interest">
                            Eligible mortgage interest (KSh)
                        </label>
                        <input
                            type="number"
                            id="mortgage_interest"
                            name="mortgage_interest"
                            min="0"
                            max="999999999"
                            step="0.01"
                            value="{{ old('mortgage_interest', $defaults['mortgage_interest']) }}"
                        >
                        <span class="kp-sc-help">
                            Optional. This is treated as a possible taxable-income
                            deduction, not a cash deduction from net salary.
                        </span>
                    </div>
                </div>

                <div class="kp-sc-actions">
                    <a
                        href="{{ route('salary-calculator.index') }}"
                        class="kp-sc-button kp-sc-button-secondary"
                    >
                        Reset
                    </a>

                    <button
                        type="submit"
                        class="kp-sc-button kp-sc-button-primary"
                    >
                        Calculate salary
                        <span aria-hidden="true">→</span>
                    </button>
                </div>
            </form>
        </section>

        @if ($result)
            <section class="kp-sc-panel" aria-live="polite">
                <h2 class="kp-sc-results-heading">
                    Salary breakdown —
                    {{ \Carbon\Carbon::createFromFormat('!Y-m', $result['payroll_month'])->format('F Y') }}
                </h2>

                <div class="kp-sc-summary-grid">
                    <div class="kp-sc-summary-card kp-sc-card-gross">
                        <div class="kp-sc-summary-label">Gross salary</div>
                        <div class="kp-sc-summary-value">
                            KSh {{ number_format($result['gross_salary'], 2) }}
                        </div>
                    </div>

                    <div class="kp-sc-summary-card kp-sc-card-deductions">
                        <div class="kp-sc-summary-label">Total employee deductions</div>
                        <div class="kp-sc-summary-value">
                            KSh {{ number_format($result['total_deductions'], 2) }}
                        </div>
                    </div>

                    <div class="kp-sc-summary-card kp-sc-card-net">
                        <div class="kp-sc-summary-label">Estimated net salary</div>
                        <div class="kp-sc-summary-value">
                            KSh {{ number_format($result['net_salary'], 2) }}
                        </div>
                    </div>
                </div>

                <h3 class="kp-sc-section-title">Employee deductions</h3>

                <div class="kp-sc-table-wrap">
                    <table class="kp-sc-table">
                        <thead>
                            <tr>
                                <th scope="col">Description</th>
                                <th scope="col">Amount (KSh)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Gross monthly salary</td>
                                <td>{{ number_format($result['gross_salary'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>
                                    PAYE
                                    <span class="kp-sc-help">
                                        After personal relief
                                    </span>
                                </td>
                                <td>{{ number_format($result['paye'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>
                                    NSSF
                                    <span class="kp-sc-help">
                                        {{ $result['nssf_rate_name'] }}
                                    </span>
                                </td>
                                <td>{{ number_format($result['nssf'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>
                                    SHIF
                                    <span class="kp-sc-help">
                                        {{ $result['shif_rate_name'] }}
                                    </span>
                                </td>
                                <td>{{ number_format($result['shif'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>
                                    Employee Housing Levy
                                    <span class="kp-sc-help">
                                        {{ $result['housing_rate_name'] }}
                                    </span>
                                </td>
                                <td>{{ number_format($result['housing_levy'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Employee pension contribution</td>
                                <td>{{ number_format($result['pension'], 2) }}</td>
                            </tr>
                            <tr class="kp-sc-total-row">
                                <td>Total employee deductions</td>
                                <td>{{ number_format($result['total_deductions'], 2) }}</td>
                            </tr>
                            <tr class="kp-sc-net-row">
                                <td>Estimated net salary</td>
                                <td>{{ number_format($result['net_salary'], 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3 class="kp-sc-section-title">Tax calculation details</h3>

                <div class="kp-sc-table-wrap">
                    <table class="kp-sc-table">
                        <tbody>
                            <tr>
                                <td>Gross salary</td>
                                <td>{{ number_format($result['gross_salary'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Allowable combined NSSF and pension deduction</td>
                                <td>{{ number_format($result['allowable_nssf_pension'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>SHIF deduction used in taxable-pay calculation</td>
                                <td>{{ number_format($result['shif'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Housing Levy used in taxable-pay calculation</td>
                                <td>{{ number_format($result['housing_levy'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Mortgage interest entered</td>
                                <td>{{ number_format($result['mortgage_interest_entered'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Mortgage interest allowed in this estimate</td>
                                <td>{{ number_format($result['mortgage_interest_allowed'], 2) }}</td>
                            </tr>
                            <tr class="kp-sc-total-row">
                                <td>Estimated taxable income</td>
                                <td>{{ number_format($result['taxable_income'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Tax before personal relief</td>
                                <td>{{ number_format($result['gross_tax'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Personal relief applied</td>
                                <td>{{ number_format($result['personal_relief'], 2) }}</td>
                            </tr>
                            <tr class="kp-sc-total-row">
                                <td>PAYE payable</td>
                                <td>{{ number_format($result['paye'], 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3 class="kp-sc-section-title">Employer contributions (not deducted from net pay)</h3>

                <div class="kp-sc-table-wrap">
                    <table class="kp-sc-table">
                        <tbody>
                            <tr>
                                <td>Employer NSSF</td>
                                <td>{{ number_format($result['nssf_employer'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Employer Housing Levy</td>
                                <td>{{ number_format($result['housing_levy_employer'], 2) }}</td>
                            </tr>
                            <tr class="kp-sc-total-row">
                                <td>Total employer contributions shown</td>
                                <td>{{ number_format($result['employer_contributions'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>Total employment cost (gross plus employer contributions shown)</td>
                                <td>{{ number_format($result['total_employment_cost'], 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="kp-sc-rate-note">
                    <strong>Calculation date:</strong>
                    {{ $result['calculation_date'] }}.
                    The NSSF, SHIF, Housing Levy and PAYE configuration names
                    above identify the records used for this estimate.
                    The calculator does not save a payroll transaction.
                </div>

                <p class="kp-sc-disclaimer">
                    This is an estimate, not a processed payslip or tax filing.
                    Actual results may differ because of pension scheme eligibility,
                    other taxable benefits, insurance relief, additional deductions,
                    individual mortgage eligibility, or changes to statutory rules.
                    Verify the applicable tax treatment before using this estimate
                    to determine an employee's actual pay.
                </p>
            </section>
        @endif

    </div>

</x-app-layout>
