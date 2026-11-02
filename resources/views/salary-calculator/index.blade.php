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
            font-family: inherit;
            font-size: 16px;
            line-height: 1.55;
            width: 100%;
            min-width: 0;
        }

        .kp-salary-calculator *,
        .kp-salary-calculator *::before,
        .kp-salary-calculator *::after {
            box-sizing: border-box;
        }

        .kp-salary-calculator .kp-sc-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin: 0 0 22px;
            padding: 20px 22px;
            border: 1px solid #d5e5eb;
            border-radius: 16px;
            background:
                radial-gradient(circle at 95% 10%, rgba(70, 160, 181, .14), transparent 35%),
                linear-gradient(135deg, #ffffff 0%, #f0f7fa 100%);
            box-shadow: 0 5px 18px rgba(13, 65, 84, .06);
        }

        .kp-salary-calculator .kp-sc-header-content {
            min-width: 0;
            flex: 1 1 420px;
        }

        .kp-salary-calculator .kp-sc-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .kp-salary-calculator .kp-sc-eyebrow::before {
            content: "";
            width: 25px;
            height: 3px;
            border-radius: 99px;
            background: #1b91a8;
        }

        .kp-salary-calculator .kp-sc-title {
            margin: 0;
            font-size: 28px;
            line-height: 1.3;
            font-weight: 850;
            letter-spacing: -.6px;
            color: var(--kp-primary-dark);
        }

        .kp-salary-calculator .kp-sc-subtitle {
            margin: 9px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.7;
            max-width: 800px;
        }

        .kp-salary-calculator .kp-sc-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 15px;
            border: 1px solid #c7e9d4;
            border-radius: 12px;
            background: linear-gradient(135deg, #f0fbf4, #e2f5e9);
            color: #17643a;
            font-size: 16px;
            font-weight: 750;
            white-space: nowrap;
            box-shadow: 0 3px 8px rgba(23, 100, 58, .05);
        }

        .kp-salary-calculator .kp-sc-badge-dot {
            width: 9px;
            height: 9px;
            display: inline-block;
            flex-shrink: 0;
            border-radius: 50%;
            background: #259b58;
            box-shadow: 0 0 0 4px rgba(37, 155, 88, .12);
        }

        /* Main panels */

        .kp-salary-calculator .kp-sc-panel {
            position: relative;
            min-width: 0;
            background: var(--kp-surface);
            border: 1px solid var(--kp-border);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow:
                0 3px 8px rgba(13, 65, 84, .035),
                0 10px 28px rgba(13, 65, 84, .045);
            overflow: hidden;
        }

        .kp-salary-calculator .kp-sc-panel::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0d4154, #2a91a6, #a7dce3);
        }

        .kp-salary-calculator .kp-sc-panel-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 0 0 22px;
            padding-bottom: 17px;
            border-bottom: 1px solid #e8eef1;
            color: var(--kp-primary-dark);
            font-size: 20px;
            line-height: 1.4;
            font-weight: 800;
        }

        .kp-salary-calculator .kp-sc-heading-icon {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #cde2e9;
            border-radius: 13px;
            background: linear-gradient(145deg, #edf7fa, #dceef3);
            color: var(--kp-primary);
            font-size: 23px;
            box-shadow: 0 3px 7px rgba(13, 65, 84, .06);
        }

        /* Form */

        .kp-salary-calculator .kp-sc-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .kp-salary-calculator .kp-sc-field {
            min-width: 0;
        }

        .kp-salary-calculator .kp-sc-field label {
            display: block;
            margin-bottom: 9px;
            color: #344957;
            font-size: 16px;
            font-weight: 750;
            line-height: 1.45;
        }

        .kp-salary-calculator .kp-sc-field input {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 49px;
            border: 1px solid #cbd8df;
            border-radius: 10px;
            padding: 11px 14px;
            background: linear-gradient(180deg, #ffffff, #fbfdfe);
            color: var(--kp-text);
            font-family: inherit;
            font-size: 16px;
            line-height: 1.5;
            outline: none;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .kp-salary-calculator .kp-sc-field input:hover {
            border-color: #9fbac5;
        }

        .kp-salary-calculator .kp-sc-field input:focus {
            border-color: var(--kp-primary);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(13, 65, 84, .10);
        }

        .kp-salary-calculator .kp-sc-help {
            display: block;
            margin-top: 7px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.55;
        }

        /* Buttons */

        .kp-salary-calculator .kp-sc-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
            padding-top: 19px;
            border-top: 1px solid #e8eef1;
        }

        .kp-salary-calculator .kp-sc-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            min-height: 48px;
            padding: 12px 21px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-family: inherit;
            font-size: 16px;
            line-height: 1.4;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition:
                transform .18s ease,
                background .18s ease,
                border-color .18s ease,
                box-shadow .18s ease;
        }

        .kp-salary-calculator .kp-sc-button:hover {
            transform: translateY(-1px);
        }

        .kp-salary-calculator .kp-sc-button:focus-visible {
            outline: 3px solid rgba(42, 145, 166, .4);
            outline-offset: 3px;
        }

        .kp-salary-calculator .kp-sc-button-primary {
            background: linear-gradient(135deg, #0d4154, #125a70);
            color: #ffffff;
            box-shadow: 0 5px 12px rgba(13, 65, 84, .17);
        }

        .kp-salary-calculator .kp-sc-button-primary:hover {
            background: linear-gradient(135deg, #092f3d, #0d4154);
            box-shadow: 0 7px 16px rgba(13, 65, 84, .23);
        }

        .kp-salary-calculator .kp-sc-button-secondary {
            background: #ffffff;
            border-color: #cbdbe2;
            color: var(--kp-primary);
        }

        .kp-salary-calculator .kp-sc-button-secondary:hover {
            background: #f0f7fa;
            border-color: #8eafbd;
        }

        /* Validation */

        .kp-salary-calculator .kp-sc-alert {
            border: 1px solid #efc6c6;
            border-left: 5px solid #c24141;
            background: linear-gradient(135deg, #fff7f7, #fff0f0);
            color: #922d2d;
            padding: 17px 19px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 16px;
            box-shadow: 0 3px 9px rgba(146, 45, 45, .045);
        }

        .kp-salary-calculator .kp-sc-alert ul {
            padding-left: 23px;
            margin: 8px 0 0;
        }

        .kp-salary-calculator .kp-sc-alert li {
            margin: 4px 0;
        }

        /* Results heading */

        .kp-salary-calculator .kp-sc-results-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0 0 20px;
            padding-bottom: 17px;
            border-bottom: 1px solid #e8eef1;
            color: var(--kp-primary-dark);
            font-size: 21px;
            line-height: 1.45;
            font-weight: 850;
        }

        .kp-salary-calculator .kp-sc-results-heading::before {
            content: "";
            display: inline-block;
            width: 5px;
            height: 29px;
            flex-shrink: 0;
            border-radius: 99px;
            background: linear-gradient(180deg, #16849a, #0d4154);
        }

        /* Summary cards */

        .kp-salary-calculator .kp-sc-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 27px;
        }

        .kp-salary-calculator .kp-sc-summary-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
            min-width: 0;
            min-height: 145px;
            padding: 21px;
            border: 1px solid transparent;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 14px rgba(26, 49, 60, .055);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .kp-salary-calculator .kp-sc-summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 20px rgba(26, 49, 60, .10);
        }

        .kp-salary-calculator .kp-sc-summary-card::after {
            content: "";
            position: absolute;
            right: -25px;
            top: -34px;
            width: 110px;
            height: 110px;
            border: 19px solid currentColor;
            border-radius: 50%;
            opacity: .055;
            pointer-events: none;
        }

        .kp-salary-calculator .kp-sc-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kp-salary-calculator .kp-sc-summary-label {
            position: relative;
            z-index: 1;
            margin: 0;
            font-size: 16px;
            font-weight: 750;
            line-height: 1.5;
        }

        .kp-salary-calculator .kp-sc-summary-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 11px;
            background: rgba(255, 255, 255, .65);
            border: 1px solid rgba(255, 255, 255, .8);
            font-size: 21px;
        }

        .kp-salary-calculator .kp-sc-summary-value {
            position: relative;
            z-index: 1;
            font-size: clamp(20px, 2vw, 27px);
            line-height: 1.35;
            font-weight: 850;
            letter-spacing: -.45px;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .kp-salary-calculator .kp-sc-card-gross {
            background: linear-gradient(135deg, #edf7fb 0%, #dceef5 100%);
            border-color: #c5e0e9;
            color: #0d4154;
        }

        .kp-salary-calculator .kp-sc-card-net {
            background: linear-gradient(135deg, #effbf3 0%, #d9f3e2 100%);
            border-color: #c3e7ce;
            color: #17643a;
        }

        .kp-salary-calculator .kp-sc-card-deductions {
            background: linear-gradient(135deg, #fff8ee 0%, #ffead9 100%);
            border-color: #f1d8c0;
            color: #91451e;
        }

        /* Breakdown sections */

        .kp-salary-calculator .kp-sc-section {
            margin-top: 26px;
            padding: 19px;
            border: 1px solid #e0e9ed;
            border-radius: 13px;
            background: linear-gradient(180deg, #ffffff, #fcfdfe);
        }

        .kp-salary-calculator .kp-sc-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 16px;
            color: var(--kp-primary-dark);
            font-size: 18px;
            line-height: 1.5;
            font-weight: 800;
        }

        .kp-salary-calculator .kp-sc-section-title::before {
            content: "";
            width: 5px;
            height: 23px;
            flex-shrink: 0;
            border-radius: 99px;
            background: #20849a;
        }

        .kp-salary-calculator .kp-sc-section-employer .kp-sc-section-title::before {
            background: #8a6ac2;
        }

        /* Tables */

        .kp-salary-calculator .kp-sc-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e0e8ec;
            border-radius: 11px;
            background: #ffffff;
        }

        .kp-salary-calculator .kp-sc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-salary-calculator .kp-sc-table th,
        .kp-salary-calculator .kp-sc-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #e7edf0;
            text-align: left;
            vertical-align: middle;
        }

        .kp-salary-calculator .kp-sc-table th {
            background: linear-gradient(180deg, #f2f7f9, #eaf2f5);
            color: #344f5d;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-salary-calculator .kp-sc-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-salary-calculator .kp-sc-table tbody tr:not(.kp-sc-total-row):not(.kp-sc-net-row):hover td {
            background-color: #f8fbfc;
        }

        .kp-salary-calculator .kp-sc-table td:last-child,
        .kp-salary-calculator .kp-sc-table th:last-child {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .kp-salary-calculator .kp-sc-table .kp-sc-help {
            font-size: 16px;
            font-weight: 400;
            line-height: 1.5;
        }

        .kp-salary-calculator .kp-sc-table .kp-sc-total-row td {
            background: #edf5f8;
            color: var(--kp-primary-dark);
            font-weight: 850;
            border-top: 2px solid #cbdde4;
        }

        .kp-salary-calculator .kp-sc-table .kp-sc-net-row td {
            background: linear-gradient(90deg, #e5f7eb, #f0fbf3);
            color: #17643a;
            font-weight: 850;
            font-size: 17px;
            border-top: 1px solid #c5e7d0;
        }

        /* Notes and disclaimer */

        .kp-salary-calculator .kp-sc-rate-note {
            position: relative;
            background: linear-gradient(135deg, #f2f8fb, #eaf3f7);
            border: 1px solid #d5e5ec;
            border-left: 5px solid #287c94;
            border-radius: 11px;
            padding: 17px 19px;
            margin-top: 22px;
            color: #405b69;
            font-size: 16px;
            line-height: 1.75;
        }

        .kp-salary-calculator .kp-sc-disclaimer {
            padding: 15px 17px;
            border: 1px dashed #d7e0e5;
            border-radius: 10px;
            background: #fafcfd;
            font-size: 16px;
            color: var(--kp-muted);
            line-height: 1.75;
            margin: 17px 0 0;
        }

        /* Responsive */

        @media (max-width: 900px) {
            .kp-salary-calculator .kp-sc-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-salary-calculator .kp-sc-summary-card:last-child {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 640px) {
            .kp-salary-calculator .kp-sc-header {
                align-items: flex-start;
                padding: 17px;
                gap: 15px;
            }

            .kp-salary-calculator .kp-sc-header-content {
                flex-basis: 100%;
            }

            .kp-salary-calculator .kp-sc-title {
                font-size: 24px;
            }

            .kp-salary-calculator .kp-sc-badge {
                white-space: normal;
            }

            .kp-salary-calculator .kp-sc-panel {
                padding: 17px 14px;
                border-radius: 13px;
            }

            .kp-salary-calculator .kp-sc-form-grid,
            .kp-salary-calculator .kp-sc-summary-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .kp-salary-calculator .kp-sc-summary-card:last-child {
                grid-column: auto;
            }

            .kp-salary-calculator .kp-sc-summary-card {
                min-height: 125px;
                padding: 18px;
            }

            .kp-salary-calculator .kp-sc-actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .kp-salary-calculator .kp-sc-actions .kp-sc-button {
                width: 100%;
            }

            .kp-salary-calculator .kp-sc-section {
                padding: 13px 10px;
            }

            .kp-salary-calculator .kp-sc-table th,
            .kp-salary-calculator .kp-sc-table td {
                padding: 12px 10px;
            }

            .kp-salary-calculator .kp-sc-table {
                min-width: 440px;
            }

            .kp-salary-calculator .kp-sc-results-heading {
                font-size: 19px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .kp-salary-calculator *,
            .kp-salary-calculator *::before,
            .kp-salary-calculator *::after {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

    <div class="kp-salary-calculator">

        {{-- PAGE HEADER --}}
        <div class="kp-sc-header">
            <div class="kp-sc-header-content">
                <div class="kp-sc-eyebrow">PAYROLL TOOLS</div>

                <h1 class="kp-sc-title">Gross Salary Calculator</h1>

                <p class="kp-sc-subtitle">
                    Estimate Kenya statutory deductions and take-home pay
                    using the rates configured in Dieterai Payroll for
                    the selected month.
                </p>
            </div>

            <div class="kp-sc-badge">
                <span class="kp-sc-badge-dot" aria-hidden="true"></span>
                Standalone estimate
            </div>
        </div>

        {{-- VALIDATION ERRORS --}}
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

        {{-- SALARY INPUT FORM --}}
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

        {{-- CALCULATION RESULTS --}}
        @if ($result)
            <section class="kp-sc-panel" aria-live="polite">

                <h2 class="kp-sc-results-heading">
                    Salary breakdown —
                    {{ \Carbon\Carbon::createFromFormat('!Y-m', $result['payroll_month'])->format('F Y') }}
                </h2>

                {{-- SUMMARY CARDS --}}
                <div class="kp-sc-summary-grid">

                    <div class="kp-sc-summary-card kp-sc-card-gross">
                        <div class="kp-sc-summary-top">
                            <div class="kp-sc-summary-label">Gross salary</div>
                            <span class="kp-sc-summary-icon" aria-hidden="true">↗</span>
                        </div>

                        <div class="kp-sc-summary-value">
                            KSh {{ number_format($result['gross_salary'], 2) }}
                        </div>
                    </div>

                    <div class="kp-sc-summary-card kp-sc-card-deductions">
                        <div class="kp-sc-summary-top">
                            <div class="kp-sc-summary-label">Total employee deductions</div>
                            <span class="kp-sc-summary-icon" aria-hidden="true">−</span>
                        </div>

                        <div class="kp-sc-summary-value">
                            KSh {{ number_format($result['total_deductions'], 2) }}
                        </div>
                    </div>

                    <div class="kp-sc-summary-card kp-sc-card-net">
                        <div class="kp-sc-summary-top">
                            <div class="kp-sc-summary-label">Estimated net salary</div>
                            <span class="kp-sc-summary-icon" aria-hidden="true">✓</span>
                        </div>

                        <div class="kp-sc-summary-value">
                            KSh {{ number_format($result['net_salary'], 2) }}
                        </div>
                    </div>

                </div>

                {{-- EMPLOYEE DEDUCTIONS --}}
                <div class="kp-sc-section">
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
                                        <span class="kp-sc-help">After personal relief</span>
                                    </td>
                                    <td>{{ number_format($result['paye'], 2) }}</td>
                                </tr>

                                <tr>
                                    <td>
                                        NSSF
                                        <span class="kp-sc-help">{{ $result['nssf_rate_name'] }}</span>
                                    </td>
                                    <td>{{ number_format($result['nssf'], 2) }}</td>
                                </tr>

                                <tr>
                                    <td>
                                        SHIF
                                        <span class="kp-sc-help">{{ $result['shif_rate_name'] }}</span>
                                    </td>
                                    <td>{{ number_format($result['shif'], 2) }}</td>
                                </tr>

                                <tr>
                                    <td>
                                        Employee Housing Levy
                                        <span class="kp-sc-help">{{ $result['housing_rate_name'] }}</span>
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
                </div>

                {{-- TAX CALCULATION DETAILS --}}
                <div class="kp-sc-section">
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
                </div>

                {{-- EMPLOYER CONTRIBUTIONS --}}
                <div class="kp-sc-section kp-sc-section-employer">
                    <h3 class="kp-sc-section-title">
                        Employer contributions (not deducted from net pay)
                    </h3>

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
                                    <td>
                                        Total employment cost (gross plus employer contributions shown)
                                    </td>
                                    <td>{{ number_format($result['total_employment_cost'], 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- CALCULATION NOTES --}}
                <div class="kp-sc-rate-note">
                    <strong>Calculation date:</strong>
                    {{ $result['calculation_date'] }}.

                    The NSSF, SHIF, Housing Levy and PAYE configuration names
                    above identify the records used for this estimate.
                    The calculator does not save a payroll transaction.
                </div>

                <p class="kp-sc-disclaimer">
                    <strong>Important:</strong>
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
