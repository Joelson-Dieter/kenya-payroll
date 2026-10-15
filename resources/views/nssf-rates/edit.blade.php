<x-app-layout title="Edit NSSF Rate">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1f6b83;
            --kp-border: #d7e3e7;
            --kp-border-soft: #e7eef1;
            --kp-text: #17313b;
            --kp-muted: #647b84;
            --kp-success: #18794e;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #a66300;
            --kp-warning-soft: #fff6e5;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.07);
            --kp-shadow-sm: 0 3px 12px rgba(13, 65, 84, 0.06);
        }

        .kp-nssf-edit-page {
            font-size: 16px;
            color: var(--kp-text);
            max-width: 100%;
            margin: 0 auto;
        }

        .kp-nssf-edit-page * {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 8px;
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
            color: #9aadb4;
        }

        .kp-eyebrow {
            margin: 0 0 5px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-page-description {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .14);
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
            border-color: #bfd2d9;
        }

        .kp-btn-danger {
            background: #fff;
            color: var(--kp-danger);
            border-color: #edc7c2;
        }

        .kp-btn-danger:hover {
            background: var(--kp-danger-soft);
            border-color: #dfaaa4;
        }

        .kp-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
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
            gap: 12px;
            padding: 15px 17px;
            border-bottom: 1px solid var(--kp-border-soft);
            background: linear-gradient(180deg, #fff 0%, #fbfdfe 100%);
        }

        .kp-card-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-card-body {
            padding: 17px;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field.full {
            grid-column: 1 / -1;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 750;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-help {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 12.5px;
            line-height: 1.45;
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            border: 1px solid #cbdbe0;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.4;
            outline: none;
            transition: border-color .16s ease, box-shadow .16s ease;
        }

        .kp-input,
        .kp-select {
            min-height: 42px;
            padding: 9px 11px;
        }

        .kp-textarea {
            min-height: 120px;
            padding: 10px 11px;
            resize: vertical;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input.is-invalid,
        .kp-select.is-invalid,
        .kp-textarea.is-invalid {
            border-color: var(--kp-danger);
        }

        .kp-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 13px;
            line-height: 1.4;
        }

        .kp-section-note {
            padding: 11px 13px;
            margin-bottom: 15px;
            border-left: 4px solid var(--kp-primary);
            border-radius: 7px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary-dark);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-rate-preview {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 15px;
        }

        .kp-preview-box {
            padding: 13px;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            background: #fbfdfe;
        }

        .kp-preview-label {
            margin: 0 0 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-preview-value {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 20px;
            font-weight: 850;
        }

        .kp-switch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 14px;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            background: #fbfdfe;
        }

        .kp-switch-copy {
            min-width: 0;
        }

        .kp-switch-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-switch-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-switch {
            position: relative;
            display: inline-flex;
            width: 48px;
            height: 27px;
            flex: 0 0 48px;
        }

        .kp-switch input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .kp-slider {
            position: absolute;
            inset: 0;
            border-radius: 999px;
            background: #b7c7cc;
            cursor: pointer;
            transition: .18s ease;
        }

        .kp-slider::before {
            content: "";
            position: absolute;
            width: 21px;
            height: 21px;
            left: 3px;
            top: 3px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,.16);
            transition: .18s ease;
        }

        .kp-switch input:checked + .kp-slider {
            background: var(--kp-primary);
        }

        .kp-switch input:checked + .kp-slider::before {
            transform: translateX(21px);
        }

        .kp-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            padding-top: 3px;
        }

        .kp-side-card {
            position: sticky;
            top: 18px;
        }

        .kp-guide-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .kp-guide-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .kp-guide-icon {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 12px;
        }

        .kp-guide-item strong {
            display: block;
            margin-bottom: 2px;
            color: var(--kp-primary-dark);
            font-size: 14px;
        }

        .kp-guide-item span {
            display: block;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-summary {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .kp-summary-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .kp-summary-row:first-child {
            padding-top: 0;
        }

        .kp-summary-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-summary-value {
            color: var(--kp-primary-dark);
            font-size: 14px;
            font-weight: 800;
            text-align: right;
        }

        .kp-alert {
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid #efc7c3;
            border-radius: 9px;
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            font-size: 14px;
        }

        .kp-alert ul {
            margin: 5px 0 0 20px;
        }

        .kp-alert li {
            margin-bottom: 2px;
        }

        @media (max-width: 1050px) {
            .kp-grid {
                grid-template-columns: 1fr;
            }

            .kp-side-card {
                position: static;
            }
        }

        @media (max-width: 720px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-form-grid,
            .kp-rate-preview {
                grid-template-columns: 1fr;
            }

            .kp-field.full {
                grid-column: auto;
            }

            .kp-card-body {
                padding: 14px;
            }

            .kp-form-actions {
                justify-content: stretch;
                flex-direction: column-reverse;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }

            .kp-page-title {
                font-size: 22px;
            }
        }
    </style>

    <div class="kp-nssf-edit-page">

        @if($errors->any())
            <div class="kp-alert">
                <strong>
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Please correct the following errors:
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumbs">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <a href="{{ route('nssf-rates.index') }}">Statutory Deductions</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <a href="{{ route('nssf-rates.index') }}">NSSF Rates</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Edit</span>
                </div>

                <p class="kp-eyebrow">STATUTORY DEDUCTIONS</p>
                <h1 class="kp-page-title">Edit NSSF Rate</h1>
                <p class="kp-page-description">
                    Update the NSSF contribution configuration while preserving its effective-dated payroll history.
                </p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('nssf-rates.show', $nssfRate) }}" class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-eye"></i>
                    View Rate
                </a>

                <a href="{{ route('nssf-rates.index') }}" class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to NSSF Rates
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('nssf-rates.update', $nssfRate) }}">
            @csrf
            @method('PUT')

            <div class="kp-grid">

                <div class="kp-main-column">

                    {{-- Configuration --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Configuration Details</h2>
                                <p class="kp-card-subtitle">
                                    Identify this NSSF rate and define when it applies.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-section-note">
                                <i class="fa-solid fa-circle-info"></i>
                                Changes to effective dates can affect which NSSF configuration is selected during
                                payroll processing. Keep historical configurations intact when they have already been
                                used by payroll.
                            </div>

                            <div class="kp-form-grid">

                                <div class="kp-field full">
                                    <label for="name" class="kp-label">
                                        Configuration Name <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $nssfRate->name) }}"
                                        class="kp-input @error('name') is-invalid @enderror"
                                        maxlength="255"
                                        required
                                    >

                                    @error('name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Use a clear name such as “NSSF 2026” to distinguish this configuration from
                                        previous statutory periods.
                                    </p>
                                </div>

                                <div class="kp-field">
                                    <label for="effective_from" class="kp-label">
                                        Effective From <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_from"
                                        name="effective_from"
                                        value="{{ old('effective_from', $nssfRate->effective_from?->format('Y-m-d')) }}"
                                        class="kp-input @error('effective_from') is-invalid @enderror"
                                        required
                                    >

                                    @error('effective_from')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="effective_to" class="kp-label">
                                        Effective To
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_to"
                                        name="effective_to"
                                        value="{{ old('effective_to', $nssfRate->effective_to?->format('Y-m-d')) }}"
                                        class="kp-input @error('effective_to') is-invalid @enderror"
                                    >

                                    @error('effective_to')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Leave blank for an open-ended configuration.
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Earnings Limits --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Pensionable Earnings Limits</h2>
                                <p class="kp-card-subtitle">
                                    Define the earnings range used when calculating NSSF.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field">
                                    <label for="lower_earnings_limit" class="kp-label">
                                        Lower Earnings Limit <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="lower_earnings_limit"
                                        name="lower_earnings_limit"
                                        value="{{ old('lower_earnings_limit', $nssfRate->lower_earnings_limit) }}"
                                        class="kp-input @error('lower_earnings_limit') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        required
                                    >

                                    @error('lower_earnings_limit')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Minimum pensionable earnings threshold for this configuration.
                                    </p>
                                </div>

                                <div class="kp-field">
                                    <label for="upper_earnings_limit" class="kp-label">
                                        Upper Earnings Limit <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="upper_earnings_limit"
                                        name="upper_earnings_limit"
                                        value="{{ old('upper_earnings_limit', $nssfRate->upper_earnings_limit) }}"
                                        class="kp-input @error('upper_earnings_limit') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        required
                                    >

                                    @error('upper_earnings_limit')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Maximum pensionable earnings covered by this configuration.
                                    </p>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Contribution Rates --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-percent"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Contribution Rates</h2>
                                <p class="kp-card-subtitle">
                                    Employee and employer contribution percentages.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field">
                                    <label for="employee_rate" class="kp-label">
                                        Employee Rate (%) <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="employee_rate"
                                        name="employee_rate"
                                        value="{{ old('employee_rate', $nssfRate->employee_rate) }}"
                                        class="kp-input @error('employee_rate') is-invalid @enderror"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                        required
                                    >

                                    @error('employee_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Percentage of applicable pensionable earnings contributed by the employee.
                                    </p>
                                </div>

                                <div class="kp-field">
                                    <label for="employer_rate" class="kp-label">
                                        Employer Rate (%) <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="employer_rate"
                                        name="employer_rate"
                                        value="{{ old('employer_rate', $nssfRate->employer_rate) }}"
                                        class="kp-input @error('employer_rate') is-invalid @enderror"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                        required
                                    >

                                    @error('employer_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Percentage contributed by the employer and included in payroll cost.
                                    </p>
                                </div>

                            </div>

                            <div class="kp-rate-preview">
                                <div class="kp-preview-box">
                                    <p class="kp-preview-label">Employee Rate</p>
                                    <p class="kp-preview-value" id="employeeRatePreview">
                                        {{ number_format((float) old('employee_rate', $nssfRate->employee_rate), 2) }}%
                                    </p>
                                </div>

                                <div class="kp-preview-box">
                                    <p class="kp-preview-label">Employer Rate</p>
                                    <p class="kp-preview-value" id="employerRatePreview">
                                        {{ number_format((float) old('employer_rate', $nssfRate->employer_rate), 2) }}%
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Maximum Contributions --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-coins"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Maximum Contributions</h2>
                                <p class="kp-card-subtitle">
                                    Optional ceilings for employee and employer contributions.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field">
                                    <label for="employee_max_contribution" class="kp-label">
                                        Maximum Employee Contribution
                                    </label>

                                    <input
                                        type="number"
                                        id="employee_max_contribution"
                                        name="employee_max_contribution"
                                        value="{{ old('employee_max_contribution', $nssfRate->employee_max_contribution) }}"
                                        class="kp-input @error('employee_max_contribution') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                    >

                                    @error('employee_max_contribution')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Leave blank when no explicit maximum contribution is configured.
                                    </p>
                                </div>

                                <div class="kp-field">
                                    <label for="employer_max_contribution" class="kp-label">
                                        Maximum Employer Contribution
                                    </label>

                                    <input
                                        type="number"
                                        id="employer_max_contribution"
                                        name="employer_max_contribution"
                                        value="{{ old('employer_max_contribution', $nssfRate->employer_max_contribution) }}"
                                        class="kp-input @error('employer_max_contribution') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                    >

                                    @error('employer_max_contribution')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Leave blank when no explicit employer maximum is configured.
                                    </p>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Status & Notes --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Status & Notes</h2>
                                <p class="kp-card-subtitle">
                                    Control availability and record configuration notes.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field full">

                                    <div class="kp-switch-row">
                                        <div class="kp-switch-copy">
                                            <p class="kp-switch-title">Active Configuration</p>
                                            <p class="kp-switch-description">
                                                Active configurations are available for selection during payroll
                                                processing when their effective period matches the payroll date.
                                            </p>
                                        </div>

                                        <label class="kp-switch">
                                            <input
                                                type="hidden"
                                                name="is_active"
                                                value="0"
                                            >

                                            <input
                                                type="checkbox"
                                                name="is_active"
                                                value="1"
                                                {{ old('is_active', $nssfRate->is_active) ? 'checked' : '' }}
                                            >

                                            <span class="kp-slider"></span>
                                        </label>
                                    </div>

                                    @error('is_active')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                <div class="kp-field full">
                                    <label for="notes" class="kp-label">
                                        Notes
                                    </label>

                                    <textarea
                                        id="notes"
                                        name="notes"
                                        class="kp-textarea @error('notes') is-invalid @enderror"
                                        maxlength="5000"
                                        placeholder="Add any notes about this NSSF configuration..."
                                    >{{ old('notes', $nssfRate->notes) }}</textarea>

                                    @error('notes')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <p class="kp-help">
                                        Record useful information about the statutory period, source, or configuration
                                        decisions.
                                    </p>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="kp-card">
                        <div class="kp-card-body">

                            <div class="kp-form-actions">

                                <a href="{{ route('nssf-rates.show', $nssfRate) }}"
                                   class="kp-btn kp-btn-secondary">
                                    <i class="fa-solid fa-xmark"></i>
                                    Cancel
                                </a>

                                <button type="submit" class="kp-btn kp-btn-primary">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Update NSSF Rate
                                </button>

                            </div>

                        </div>
                    </div>

                </div>

                {{-- Sidebar --}}
                <aside class="kp-side-column">

                    <div class="kp-card kp-side-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Current Configuration</h2>
                                <p class="kp-card-subtitle">Existing values before saving changes.</p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-summary">

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">Configuration</span>
                                    <span class="kp-summary-value">
                                        {{ $nssfRate->name }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">Employee rate</span>
                                    <span class="kp-summary-value">
                                        {{ number_format((float) $nssfRate->employee_rate, 2) }}%
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">Employer rate</span>
                                    <span class="kp-summary-value">
                                        {{ number_format((float) $nssfRate->employer_rate, 2) }}%
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">Lower limit</span>
                                    <span class="kp-summary-value">
                                        KSh {{ number_format((float) $nssfRate->lower_earnings_limit, 2) }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">Upper limit</span>
                                    <span class="kp-summary-value">
                                        KSh {{ number_format((float) $nssfRate->upper_earnings_limit, 2) }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">Status</span>
                                    <span class="kp-summary-value">
                                        {{ $nssfRate->isActive() ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">Editing Guidance</h2>
                                <p class="kp-card-subtitle">Keep statutory configurations reliable.</p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <ul class="kp-guide-list">

                                <li class="kp-guide-item">
                                    <span class="kp-guide-icon">
                                        <i class="fa-solid fa-calendar"></i>
                                    </span>

                                    <div>
                                        <strong>Effective dates</strong>
                                        <span>
                                            Make sure the effective period does not unintentionally overlap another
                                            applicable configuration.
                                        </span>
                                    </div>
                                </li>

                                <li class="kp-guide-item">
                                    <span class="kp-guide-icon">
                                        <i class="fa-solid fa-percent"></i>
                                    </span>

                                    <div>
                                        <strong>Contribution rates</strong>
                                        <span>
                                            Enter rates as percentages, for example 6 for a 6% contribution.
                                        </span>
                                    </div>
                                </li>

                                <li class="kp-guide-item">
                                    <span class="kp-guide-icon">
                                        <i class="fa-solid fa-coins"></i>
                                    </span>

                                    <div>
                                        <strong>Maximum contributions</strong>
                                        <span>
                                            Configure ceilings only where the statutory rule requires an explicit
                                            maximum.
                                        </span>
                                    </div>
                                </li>

                                <li class="kp-guide-item">
                                    <span class="kp-guide-icon">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </span>

                                    <div>
                                        <strong>Payroll history</strong>
                                        <span>
                                            Avoid changing historical configurations that were already used for
                                            completed payroll periods unless the correction is intentional.
                                        </span>
                                    </div>
                                </li>

                            </ul>

                        </div>
                    </div>

                    <div class="kp-card">
                        <div class="kp-card-body">

                            <div class="kp-section-note" style="margin-bottom:0;">
                                <strong>
                                    <i class="fa-solid fa-circle-check"></i>
                                    Before saving
                                </strong>
                                <br>
                                Confirm the effective dates, earnings limits, employee rate, employer rate and
                                contribution ceilings before updating this configuration.
                            </div>

                        </div>
                    </div>

                </aside>

            </div>
        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const employeeRate = document.getElementById('employee_rate');
            const employerRate = document.getElementById('employer_rate');

            const employeePreview = document.getElementById('employeeRatePreview');
            const employerPreview = document.getElementById('employerRatePreview');

            function formatRate(value) {
                const number = parseFloat(value);

                if (Number.isNaN(number)) {
                    return '0.00%';
                }

                return number.toFixed(2) + '%';
            }

            function updatePreview() {
                if (employeeRate && employeePreview) {
                    employeePreview.textContent = formatRate(employeeRate.value);
                }

                if (employerRate && employerPreview) {
                    employerPreview.textContent = formatRate(employerRate.value);
                }
            }

            employeeRate?.addEventListener('input', updatePreview);
            employerRate?.addEventListener('input', updatePreview);

            updatePreview();
        });
    </script>

</x-app-layout>
