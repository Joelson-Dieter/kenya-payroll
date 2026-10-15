<x-app-layout title="Add Housing Levy Rate">

    <style>
        .kp-housing-form-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 30px;
            font-size: 16px;
            color: #243746;
        }

        .kp-form-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 14px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: #71808c;
            font-size: 14px;
            font-weight: 500;
        }

        .kp-breadcrumb a {
            color: #71808c;
            text-decoration: none;
        }

        .kp-breadcrumb a:hover {
            color: #0d4154;
        }

        .kp-breadcrumb span:last-child {
            color: #0d4154;
            font-weight: 700;
        }

        .kp-form-title {
            margin: 0;
            color: #0d4154;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-form-subtitle {
            margin: 5px 0 0;
            color: #6b7a86;
            font-size: 15px;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all .16s ease;
        }

        .kp-btn-secondary {
            border: 1px solid #ccd9df;
            background: #fff;
            color: #50636d;
        }

        .kp-btn-secondary:hover {
            border-color: #9eb1ba;
            background: #f6f8f9;
            color: #0d4154;
        }

        .kp-btn-primary {
            border: 1px solid #0d4154;
            background: #0d4154;
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .14);
        }

        .kp-btn-primary:hover {
            border-color: #092f3e;
            background: #092f3e;
            color: #fff;
            transform: translateY(-1px);
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
            border: 1px solid #edcccc;
            border-radius: 8px;
            background: #fff5f5;
            color: #9c3434;
            font-size: 14px;
        }

        .kp-alert strong {
            display: block;
            margin-bottom: 4px;
        }

        .kp-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, 360px);
            gap: 14px;
            align-items: start;
        }

        .kp-main-column {
            min-width: 0;
        }

        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 14px;
            border: 1px solid #dce5e9;
            border-radius: 10px;
            background: #fff;
            box-shadow:
                0 4px 13px rgba(18, 45, 57, .065),
                4px 4px 0 rgba(13, 65, 84, .025);
        }

        .kp-card::before {
            content: "";
            display: block;
            height: 3px;
            background: linear-gradient(
                90deg,
                #0d4154,
                #2d7186,
                #0d4154
            );
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px 12px;
            border-bottom: 1px solid #e6ecef;
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #edf5f7;
            color: #0d4154;
        }

        .kp-card-title {
            color: #0d4154;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-description {
            margin-top: 2px;
            color: #788791;
            font-size: 13px;
        }

        .kp-card-body {
            padding: 16px;
        }

        .kp-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field.full {
            grid-column: 1 / -1;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #40545f;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-required {
            color: #b23b3b;
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            border: 1px solid #ccd9df;
            border-radius: 7px;
            background: #fff;
            color: #263944;
            font: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .kp-input,
        .kp-select {
            height: 41px;
            padding: 0 11px;
        }

        .kp-textarea {
            min-height: 95px;
            padding: 10px 11px;
            resize: vertical;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input.is-invalid,
        .kp-select.is-invalid,
        .kp-textarea.is-invalid {
            border-color: #c85b5b;
            background: #fffafa;
        }

        .kp-help {
            margin-top: 5px;
            color: #7c8b94;
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-error {
            margin-top: 5px;
            color: #a33a3a;
            font-size: 12px;
            font-weight: 600;
        }

        .kp-rate-wrapper {
            position: relative;
        }

        .kp-rate-wrapper .kp-input {
            padding-right: 35px;
        }

        .kp-rate-symbol {
            position: absolute;
            top: 0;
            right: 11px;
            display: flex;
            align-items: center;
            height: 41px;
            color: #71808c;
            font-size: 14px;
            font-weight: 700;
            pointer-events: none;
        }

        .kp-currency-wrapper {
            position: relative;
        }

        .kp-currency-prefix {
            position: absolute;
            top: 0;
            left: 11px;
            display: flex;
            align-items: center;
            height: 41px;
            color: #71808c;
            font-size: 13px;
            font-weight: 700;
            pointer-events: none;
        }

        .kp-currency-wrapper .kp-input {
            padding-left: 50px;
        }

        .kp-check-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .kp-check {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px;
            border: 1px solid #dce5e9;
            border-radius: 8px;
            background: #fafcfc;
            cursor: pointer;
        }

        .kp-check:hover {
            border-color: #b9ccd4;
            background: #f7fafb;
        }

        .kp-check input {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            accent-color: #0d4154;
        }

        .kp-check-title {
            color: #334b57;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-check-text {
            display: block;
            margin-top: 2px;
            color: #7b8992;
            font-size: 12px;
            line-height: 1.4;
        }

        .kp-radio-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .kp-radio {
            position: relative;
        }

        .kp-radio input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-radio label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 7px 9px;
            border: 1px solid #ccd9df;
            border-radius: 7px;
            background: #fff;
            color: #52646e;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
        }

        .kp-radio input:checked + label {
            border-color: #0d4154;
            background: #edf5f7;
            color: #0d4154;
            box-shadow: inset 0 0 0 1px #0d4154;
        }

        .kp-summary-card {
            position: sticky;
            top: 12px;
        }

        .kp-summary {
            padding: 16px;
        }

        .kp-summary-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border: 1px solid #c7d9df;
            border-radius: 14px;
            background: #edf5f7;
            color: #0d4154;
            font-size: 20px;
            font-weight: 800;
        }

        .kp-summary-name {
            margin-bottom: 3px;
            color: #173b4a;
            font-size: 17px;
            font-weight: 800;
            text-align: center;
        }

        .kp-summary-number {
            color: #788791;
            font-size: 13px;
            text-align: center;
        }

        .kp-summary-divider {
            height: 1px;
            margin: 15px 0;
            background: #e4ebee;
        }

        .kp-summary-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-summary-row:last-child {
            border-bottom: 0;
        }

        .kp-summary-label {
            color: #7a8992;
            font-size: 13px;
        }

        .kp-summary-value {
            color: #344b56;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
        }

        .kp-info-box {
            padding: 12px;
            border: 1px solid #d5e4e9;
            border-radius: 8px;
            background: #f3f8fa;
            color: #506771;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-info-box.warning {
            border-color: #ead9b7;
            background: #fffaf0;
            color: #80652f;
        }

        .kp-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding: 14px 16px;
            border-top: 1px solid #e5ecef;
            background: #fafcfc;
        }

        @media (max-width: 1050px) {
            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                position: static;
            }
        }

        @media (max-width: 700px) {
            .kp-housing-form-page {
                padding: 7px 8px 20px;
            }

            .kp-form-header {
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-fields,
            .kp-check-grid,
            .kp-radio-grid {
                grid-template-columns: 1fr;
            }

            .kp-field.full {
                grid-column: auto;
            }

            .kp-form-footer {
                flex-direction: column-reverse;
            }

            .kp-form-footer .kp-btn {
                width: 100%;
            }
        }
    </style>

    <div class="kp-housing-form-page">

        {{-- ================================================================
             HEADER
        ================================================================= --}}
        <div class="kp-form-header">

            <div>

                <div class="kp-breadcrumb">
                    <a href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                    <span>/</span>

                    <a href="{{ route('housing-levies.index') }}">
                        Housing Levy
                    </a>

                    <span>/</span>

                    <span>Add Rate</span>
                </div>

                <h1 class="kp-form-title">
                    Add Housing Levy Rate
                </h1>

                <p class="kp-form-subtitle">
                    Create an effective-dated Housing Levy configuration for payroll processing.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('housing-levies.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg width="16" height="16"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>

                    Back to Housing Levy
                </a>

            </div>

        </div>


        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}
        @if ($errors->any())

            <div class="kp-alert">

                <div>

                    <strong>
                        Please correct the following errors:
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            </div>

        @endif


        <form
            method="POST"
            action="{{ route('housing-levies.store') }}"
        >

            @csrf

            <div class="kp-form-grid">

                {{-- ========================================================
                     MAIN COLUMN
                ========================================================= --}}

                <div class="kp-main-column">

                    {{-- ====================================================
                         CONFIGURATION DETAILS
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M12 3v18"></path>
                                        <path d="M5 8h14"></path>
                                        <path d="M5 16h14"></path>
                                        <circle cx="12" cy="12" r="9"></circle>
                                    </svg>
                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Configuration Details
                                    </div>

                                    <div class="kp-card-description">
                                        Define the name and effective period for this statutory rate.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field full">

                                    <label for="name">
                                        Configuration Name
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        class="kp-input @error('name') is-invalid @enderror"
                                        placeholder="e.g. Housing Levy 2026"
                                        required
                                        autofocus
                                    >

                                    <div class="kp-help">
                                        Give the configuration a clear name that identifies the applicable statutory rate.
                                    </div>

                                    @error('name')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <div class="kp-field">

                                    <label for="effective_from">
                                        Effective From
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_from"
                                        name="effective_from"
                                        value="{{ old('effective_from', now()->format('Y-m-d')) }}"
                                        class="kp-input @error('effective_from') is-invalid @enderror"
                                        required
                                    >

                                    <div class="kp-help">
                                        Date from which this Housing Levy configuration becomes applicable.
                                    </div>

                                    @error('effective_from')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <div class="kp-field">

                                    <label for="effective_to">
                                        Effective To
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_to"
                                        name="effective_to"
                                        value="{{ old('effective_to') }}"
                                        class="kp-input @error('effective_to') is-invalid @enderror"
                                    >

                                    <div class="kp-help">
                                        Leave blank if this rate remains effective until replaced.
                                    </div>

                                    @error('effective_to')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                         CONTRIBUTION RATES
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M19 5 5 19"></path>
                                        <circle cx="7" cy="7" r="2"></circle>
                                        <circle cx="17" cy="17" r="2"></circle>
                                    </svg>
                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Contribution Rates
                                    </div>

                                    <div class="kp-card-description">
                                        Configure employee and employer Housing Levy rates.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">

                                    <label for="employee_rate">
                                        Employee Rate
                                        <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-rate-wrapper">

                                        <input
                                            type="number"
                                            id="employee_rate"
                                            name="employee_rate"
                                            value="{{ old('employee_rate') }}"
                                            class="kp-input @error('employee_rate') is-invalid @enderror"
                                            placeholder="1.50"
                                            min="0"
                                            max="100"
                                            step="0.0001"
                                            required
                                        >

                                        <span class="kp-rate-symbol">
                                            %
                                        </span>

                                    </div>

                                    <div class="kp-help">
                                        Percentage contributed by the employee based on the applicable payroll calculation base.
                                    </div>

                                    @error('employee_rate')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <div class="kp-field">

                                    <label for="employer_rate">
                                        Employer Rate
                                        <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-rate-wrapper">

                                        <input
                                            type="number"
                                            id="employer_rate"
                                            name="employer_rate"
                                            value="{{ old('employer_rate') }}"
                                            class="kp-input @error('employer_rate') is-invalid @enderror"
                                            placeholder="1.50"
                                            min="0"
                                            max="100"
                                            step="0.0001"
                                            required
                                        >

                                        <span class="kp-rate-symbol">
                                            %
                                        </span>

                                    </div>

                                    <div class="kp-help">
                                        Percentage contributed by the employer based on the applicable payroll calculation base.
                                    </div>

                                    @error('employer_rate')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                         CONTRIBUTION LIMITS
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M4 20h16"></path>
                                        <path d="M4 4h16"></path>
                                        <path d="M7 4v16"></path>
                                        <path d="M17 4v16"></path>
                                    </svg>
                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Contribution Limits
                                    </div>

                                    <div class="kp-card-description">
                                        Optional minimum and maximum contribution controls.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">

                                    <label for="minimum_contribution">
                                        Minimum Contribution
                                    </label>

                                    <div class="kp-currency-wrapper">

                                        <span class="kp-currency-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            id="minimum_contribution"
                                            name="minimum_contribution"
                                            value="{{ old('minimum_contribution') }}"
                                            class="kp-input @error('minimum_contribution') is-invalid @enderror"
                                            placeholder="0.00"
                                            min="0"
                                            step="0.01"
                                        >

                                    </div>

                                    <div class="kp-help">
                                        Leave blank where no minimum contribution applies.
                                    </div>

                                    @error('minimum_contribution')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <div class="kp-field">

                                    <label for="maximum_contribution">
                                        Maximum Contribution
                                    </label>

                                    <div class="kp-currency-wrapper">

                                        <span class="kp-currency-prefix">
                                            KSh
                                        </span>

                                        <input
                                            type="number"
                                            id="maximum_contribution"
                                            name="maximum_contribution"
                                            value="{{ old('maximum_contribution') }}"
                                            class="kp-input @error('maximum_contribution') is-invalid @enderror"
                                            placeholder="0.00"
                                            min="0"
                                            step="0.01"
                                        >

                                    </div>

                                    <div class="kp-help">
                                        Leave blank where no maximum contribution applies.
                                    </div>

                                    @error('maximum_contribution')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                         STATUS & ACTIVATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M12 3v18"></path>
                                        <path d="M3 12h18"></path>
                                        <circle cx="12" cy="12" r="9"></circle>
                                    </svg>
                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Configuration Status
                                    </div>

                                    <div class="kp-card-description">
                                        Control whether the rate is available for payroll calculations.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-check-grid">

                                <label class="kp-check">

                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        @checked(old('is_active', true))
                                    >

                                    <span>

                                        <span class="kp-check-title">
                                            Active Configuration
                                        </span>

                                        <span class="kp-check-text">
                                            Make this Housing Levy configuration available to the payroll calculation service when its effective date applies.
                                        </span>

                                    </span>

                                </label>

                            </div>

                            @error('is_active')
                                <div class="kp-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- ====================================================
                         NOTES
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16
                                                 a2 2 0 0 0 2 2h12
                                                 a2 2 0 0 0 2-2V8Z"></path>
                                        <path d="M14 2v6h6"></path>
                                        <path d="M8 13h8"></path>
                                        <path d="M8 17h6"></path>
                                    </svg>
                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Notes
                                    </div>

                                    <div class="kp-card-description">
                                        Add internal notes or statutory reference information.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field full">

                                    <label for="notes">
                                        Configuration Notes
                                    </label>

                                    <textarea
                                        id="notes"
                                        name="notes"
                                        class="kp-textarea @error('notes') is-invalid @enderror"
                                        placeholder="Add any relevant notes about this Housing Levy configuration..."
                                    >{{ old('notes') }}</textarea>

                                    @error('notes')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             FORM FOOTER
                        ================================================== --}}
                        <div class="kp-form-footer">

                            <a
                                href="{{ route('housing-levies.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                <svg width="16" height="16"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5
                                             a2 2 0 0 1 2-2h11l5 5v11
                                             a2 2 0 0 1-2 2Z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>

                                Save Housing Levy Rate
                            </button>

                        </div>

                    </div>

                </div>


                {{-- ========================================================
                     RIGHT SIDE SUMMARY
                ========================================================= --}}

                <div class="kp-side-column">

                    <div class="kp-card kp-summary-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M3 10h18"></path>
                                        <path d="M5 10v9"></path>
                                        <path d="M19 10v9"></path>
                                        <path d="M4 19h16"></path>
                                        <path d="M12 3 3 10h18l-9-7Z"></path>
                                    </svg>
                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Housing Levy Setup
                                    </div>

                                    <div class="kp-card-description">
                                        Configuration summary
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-summary">

                            <div class="kp-summary-avatar">
                                <svg width="25" height="25"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M3 21h18"></path>
                                    <path d="M5 21V9l7-6 7 6v12"></path>
                                    <path d="M9 21v-6h6v6"></path>
                                    <path d="M9 10h.01"></path>
                                    <path d="M15 10h.01"></path>
                                </svg>
                            </div>

                            <div class="kp-summary-name">
                                Housing Levy
                            </div>

                            <div class="kp-summary-number">
                                Statutory Payroll Deduction
                            </div>


                            <div class="kp-summary-divider"></div>


                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Employee Rate
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryEmployeeRate"
                                >
                                    {{ old('employee_rate') !== null && old('employee_rate') !== ''
                                        ? number_format((float) old('employee_rate'), 4) . '%'
                                        : 'Not set' }}
                                </span>

                            </div>


                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Employer Rate
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryEmployerRate"
                                >
                                    {{ old('employer_rate') !== null && old('employer_rate') !== ''
                                        ? number_format((float) old('employer_rate'), 4) . '%'
                                        : 'Not set' }}
                                </span>

                            </div>


                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Effective From
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryEffectiveFrom"
                                >
                                    {{ old('effective_from', now()->format('Y-m-d')) }}
                                </span>

                            </div>


                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Effective To
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryEffectiveTo"
                                >
                                    {{ old('effective_to') ?: 'Open ended' }}
                                </span>

                            </div>


                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Minimum
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryMinimum"
                                >
                                    {{ old('minimum_contribution') !== null && old('minimum_contribution') !== ''
                                        ? 'KSh ' . number_format((float) old('minimum_contribution'), 2)
                                        : 'None' }}
                                </span>

                            </div>


                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Maximum
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryMaximum"
                                >
                                    {{ old('maximum_contribution') !== null && old('maximum_contribution') !== ''
                                        ? 'KSh ' . number_format((float) old('maximum_contribution'), 2)
                                        : 'None' }}
                                </span>

                            </div>


                            <div class="kp-summary-row">

                                <span class="kp-summary-label">
                                    Status
                                </span>

                                <span
                                    class="kp-summary-value"
                                    id="summaryStatus"
                                >
                                    {{ old('is_active', true) ? 'Active' : 'Inactive' }}
                                </span>

                            </div>


                            <div class="kp-summary-divider"></div>


                            <div class="kp-info-box">

                                <strong style="display:block; margin-bottom:4px; color:#0d4154;">
                                    Payroll Processing
                                </strong>

                                The Housing Levy calculation service will use the applicable
                                active configuration based on the payroll period and effective dates.

                            </div>


                            <div style="height:10px;"></div>


                            <div class="kp-info-box warning">

                                <strong style="display:block; margin-bottom:4px;">
                                    Important
                                </strong>

                                Keep historical statutory configurations instead of editing
                                old rates when a new statutory rate becomes effective.

                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                         WORKFLOW CARD
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 7v5l3 2"></path>
                                    </svg>
                                </div>

                                <div>

                                    <div class="kp-card-title">
                                        Configuration Workflow
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-summary">

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">
                                    01
                                </span>

                                <span class="kp-summary-value">
                                    Create Rate
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">
                                    02
                                </span>

                                <span class="kp-summary-value">
                                    Activate
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">
                                    03
                                </span>

                                <span class="kp-summary-value">
                                    Payroll Uses Rate
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">
                                    04
                                </span>

                                <span class="kp-summary-value">
                                    Historical Record
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const employeeRate =
                document.getElementById('employee_rate');

            const employerRate =
                document.getElementById('employer_rate');

            const effectiveFrom =
                document.getElementById('effective_from');

            const effectiveTo =
                document.getElementById('effective_to');

            const minimumContribution =
                document.getElementById('minimum_contribution');

            const maximumContribution =
                document.getElementById('maximum_contribution');

            const activeCheckbox =
                document.querySelector('input[name="is_active"]');


            const summaryEmployeeRate =
                document.getElementById('summaryEmployeeRate');

            const summaryEmployerRate =
                document.getElementById('summaryEmployerRate');

            const summaryEffectiveFrom =
                document.getElementById('summaryEffectiveFrom');

            const summaryEffectiveTo =
                document.getElementById('summaryEffectiveTo');

            const summaryMinimum =
                document.getElementById('summaryMinimum');

            const summaryMaximum =
                document.getElementById('summaryMaximum');

            const summaryStatus =
                document.getElementById('summaryStatus');


            function formatRate(value) {

                if (
                    value === null ||
                    value === undefined ||
                    value === ''
                ) {
                    return 'Not set';
                }

                const number = parseFloat(value);

                if (Number.isNaN(number)) {
                    return 'Not set';
                }

                return number.toFixed(4) + '%';
            }


            function formatMoney(value) {

                if (
                    value === null ||
                    value === undefined ||
                    value === ''
                ) {
                    return 'None';
                }

                const number = parseFloat(value);

                if (Number.isNaN(number)) {
                    return 'None';
                }

                return 'KSh ' + number.toLocaleString('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }


            function updateSummary() {

                if (summaryEmployeeRate) {
                    summaryEmployeeRate.textContent =
                        formatRate(employeeRate?.value);
                }

                if (summaryEmployerRate) {
                    summaryEmployerRate.textContent =
                        formatRate(employerRate?.value);
                }

                if (summaryEffectiveFrom) {
                    summaryEffectiveFrom.textContent =
                        effectiveFrom?.value || 'Not set';
                }

                if (summaryEffectiveTo) {
                    summaryEffectiveTo.textContent =
                        effectiveTo?.value || 'Open ended';
                }

                if (summaryMinimum) {
                    summaryMinimum.textContent =
                        formatMoney(minimumContribution?.value);
                }

                if (summaryMaximum) {
                    summaryMaximum.textContent =
                        formatMoney(maximumContribution?.value);
                }

                if (summaryStatus) {
                    summaryStatus.textContent =
                        activeCheckbox?.checked
                            ? 'Active'
                            : 'Inactive';
                }
            }


            employeeRate?.addEventListener(
                'input',
                updateSummary
            );

            employerRate?.addEventListener(
                'input',
                updateSummary
            );

            effectiveFrom?.addEventListener(
                'change',
                updateSummary
            );

            effectiveTo?.addEventListener(
                'change',
                updateSummary
            );

            minimumContribution?.addEventListener(
                'input',
                updateSummary
            );

            maximumContribution?.addEventListener(
                'input',
                updateSummary
            );

            activeCheckbox?.addEventListener(
                'change',
                updateSummary
            );


            updateSummary();

        });
    </script>

</x-app-layout>