<x-app-layout title="Edit Housing Levy Rate">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #243746;
            --kp-muted: #6b7c86;
            --kp-success: #177245;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #a52a2a;
            --kp-danger-soft: #fceeee;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, .08);
            --kp-shadow-hover: 0 12px 30px rgba(13, 65, 84, .13);
        }

        .kp-housing-edit-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 30px;
            font-size: 16px;
            color: var(--kp-text);
        }

        .kp-housing-edit-page *,
        .kp-housing-edit-page *::before,
        .kp-housing-edit-page *::after {
            box-sizing: border-box;
        }

        .kp-form-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .kp-breadcrumb a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #aab8be;
        }

        .kp-form-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 4px;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-form-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-form-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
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
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--kp-primary), var(--kp-primary-dark));
            border-color: var(--kp-primary);
            box-shadow: 0 5px 14px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            box-shadow: 0 8px 18px rgba(13, 65, 84, .22);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #b9d0d8;
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
            padding: 12px 14px;
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border: 1px solid #eccaca;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-alert-icon {
            flex: 0 0 auto;
            margin-top: 2px;
        }

        .kp-alert ul {
            margin: 5px 0 0;
            padding-left: 18px;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, 360px);
            gap: 14px;
            width: 100%;
            align-items: start;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 14px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #2b7187,
                var(--kp-primary)
            );
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px 17px 12px;
            border-bottom: 1px solid #edf2f4;
        }

        .kp-card-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d4e5ea;
        }

        .kp-card-icon i {
            font-size: 15px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-card-body {
            padding: 17px;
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

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-text);
            font-size: 13px;
            font-weight: 800;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            border: 1px solid #cfdde2;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            font-size: 15px;
            outline: none;
            transition: .18s ease;
        }

        .kp-input,
        .kp-select {
            min-height: 42px;
            padding: 9px 11px;
        }

        .kp-textarea {
            min-height: 115px;
            padding: 10px 11px;
            resize: vertical;
            line-height: 1.5;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input.is-error,
        .kp-select.is-error,
        .kp-textarea.is-error {
            border-color: #d66b6b;
        }

        .kp-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 12px;
            font-weight: 600;
        }

        .kp-input-group {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        .kp-input-prefix {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 55px;
            padding: 0 10px;
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border: 1px solid #cfdde2;
            border-right: 0;
            border-radius: 8px 0 0 8px;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-input-group .kp-input {
            border-radius: 0 8px 8px 0;
        }

        .kp-summary-card {
            position: sticky;
            top: 12px;
        }

        .kp-summary-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 14px;
            border-bottom: 1px solid #edf2f4;
        }

        .kp-summary-avatar {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            color: #fff;
            background: linear-gradient(135deg, var(--kp-primary), var(--kp-primary-dark));
            font-size: 17px;
            font-weight: 800;
            box-shadow: 0 7px 16px rgba(13, 65, 84, .18);
        }

        .kp-summary-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
            word-break: break-word;
        }

        .kp-summary-caption {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-summary-list {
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
            border-bottom: 1px solid #edf2f4;
        }

        .kp-summary-row:last-child {
            border-bottom: 0;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-summary-value {
            color: var(--kp-text);
            font-size: 13px;
            font-weight: 800;
            text-align: right;
        }

        .kp-summary-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #cce9d9;
            font-size: 11px;
            font-weight: 800;
        }

        .kp-info-box {
            margin-top: 14px;
            padding: 12px 13px;
            border-radius: 9px;
            border: 1px solid #d7e8ed;
            background: var(--kp-primary-soft);
            color: #355a66;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-info-box strong {
            display: block;
            margin-bottom: 4px;
            color: var(--kp-primary-dark);
        }

        .kp-form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 17px;
        }

        .kp-footer-note {
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-footer-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        @media (max-width: 1050px) {
            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                position: static;
            }

            .kp-side-column {
                order: 2;
            }
        }

        @media (max-width: 700px) {
            .kp-housing-edit-page {
                padding: 8px 9px 25px;
            }

            .kp-form-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-form-title {
                font-size: 22px;
            }

            .kp-fields {
                grid-template-columns: 1fr;
            }

            .kp-field.full {
                grid-column: auto;
            }

            .kp-form-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-footer-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-footer-actions .kp-btn {
                flex: 1 1 auto;
            }
        }
    </style>

    @php
        $isActive = isset($housingLevy->is_active)
            ? (bool) $housingLevy->is_active
            : true;

        $effectiveFromValue = old(
            'effective_from',
            $housingLevy->effective_from
                ? \Carbon\Carbon::parse($housingLevy->effective_from)->format('Y-m-d')
                : ''
        );

        $effectiveToValue = old(
            'effective_to',
            $housingLevy->effective_to
                ? \Carbon\Carbon::parse($housingLevy->effective_to)->format('Y-m-d')
                : ''
        );

        $employeeRateValue = old(
            'employee_rate',
            $housingLevy->employee_rate
        );

        $employerRateValue = old(
            'employer_rate',
            $housingLevy->employer_rate
        );

        $minimumValue = old(
            'minimum_contribution',
            $housingLevy->minimum_contribution
        );

        $maximumValue = old(
            'maximum_contribution',
            $housingLevy->maximum_contribution
        );

        $initialName = old(
            'name',
            $housingLevy->name
        );

        $initials = collect(
            preg_split('/\s+/', trim($initialName ?: 'Housing Levy'))
        )
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');

        $initials = $initials ?: 'HL';
    @endphp

    <div class="kp-housing-edit-page">

        {{-- Page Header --}}
        <div class="kp-form-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Payroll</span>
                    <span class="kp-breadcrumb-separator">/</span>
                    <a href="{{ route('housing-levies.index') }}">Housing Levy</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Edit Rate</span>
                </div>

                <div class="kp-form-eyebrow">
                    <i class="fa-solid fa-house-chimney"></i>
                    Payroll Configuration
                </div>

                <h1 class="kp-form-title">
                    Edit Housing Levy Rate
                </h1>

                <p class="kp-form-subtitle">
                    Update the contribution rates, effective period and limits for this Housing Levy configuration.
                </p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('housing-levies.show', $housingLevy) }}"
                   class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-eye"></i>
                    View Rate
                </a>

                <a href="{{ route('housing-levies.index') }}"
                   class="kp-btn kp-btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Housing Levy
                </a>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="kp-alert">
                <div class="kp-alert-icon">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>

                <div>
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST"
              action="{{ route('housing-levies.update', $housingLevy) }}"
              id="housingLevyForm">

            @csrf
            @method('PUT')

            <div class="kp-form-grid">

                {{-- Main Column --}}
                <div class="kp-main-column">

                    {{-- Configuration Details --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">
                                    Configuration Details
                                </h2>

                                <p class="kp-card-subtitle">
                                    Identify this Housing Levy configuration and define its applicable period.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-fields">

                                <div class="kp-field full">
                                    <label for="name" class="kp-label">
                                        Configuration Name
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="kp-input @error('name') is-error @enderror"
                                        value="{{ $initialName }}"
                                        placeholder="e.g. Housing Levy 2026"
                                        required
                                        maxlength="255"
                                    >

                                    <div class="kp-help">
                                        Use a clear name that identifies the applicable Housing Levy configuration.
                                    </div>

                                    @error('name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="effective_from" class="kp-label">
                                        Effective From
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_from"
                                        name="effective_from"
                                        class="kp-input @error('effective_from') is-error @enderror"
                                        value="{{ $effectiveFromValue }}"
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
                                        class="kp-input @error('effective_to') is-error @enderror"
                                        value="{{ $effectiveToValue }}"
                                    >

                                    <div class="kp-help">
                                        Leave blank if this configuration has no planned end date.
                                    </div>

                                    @error('effective_to')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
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
                                <h2 class="kp-card-title">
                                    Contribution Rates
                                </h2>

                                <p class="kp-card-subtitle">
                                    Define the employee and employer Housing Levy percentages.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="employee_rate" class="kp-label">
                                        Employee Rate
                                        <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-input-group">
                                        <span class="kp-input-prefix">%</span>

                                        <input
                                            type="number"
                                            id="employee_rate"
                                            name="employee_rate"
                                            class="kp-input @error('employee_rate') is-error @enderror"
                                            value="{{ $employeeRateValue }}"
                                            placeholder="0.00"
                                            step="0.01"
                                            min="0"
                                            max="100"
                                            required
                                        >
                                    </div>

                                    <div class="kp-help">
                                        Percentage applied to the employee's applicable payroll base.
                                    </div>

                                    @error('employee_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="employer_rate" class="kp-label">
                                        Employer Rate
                                        <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-input-group">
                                        <span class="kp-input-prefix">%</span>

                                        <input
                                            type="number"
                                            id="employer_rate"
                                            name="employer_rate"
                                            class="kp-input @error('employer_rate') is-error @enderror"
                                            value="{{ $employerRateValue }}"
                                            placeholder="0.00"
                                            step="0.01"
                                            min="0"
                                            max="100"
                                            required
                                        >
                                    </div>

                                    <div class="kp-help">
                                        Percentage contributed by the employer during payroll processing.
                                    </div>

                                    @error('employer_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Contribution Limits --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">
                                    Contribution Limits
                                </h2>

                                <p class="kp-card-subtitle">
                                    Configure optional minimum and maximum contribution limits.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="minimum_contribution" class="kp-label">
                                        Minimum Contribution
                                    </label>

                                    <div class="kp-input-group">
                                        <span class="kp-input-prefix">KES</span>

                                        <input
                                            type="number"
                                            id="minimum_contribution"
                                            name="minimum_contribution"
                                            class="kp-input @error('minimum_contribution') is-error @enderror"
                                            value="{{ $minimumValue }}"
                                            placeholder="0.00"
                                            step="0.01"
                                            min="0"
                                        >
                                    </div>

                                    <div class="kp-help">
                                        Optional minimum contribution amount.
                                    </div>

                                    @error('minimum_contribution')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="maximum_contribution" class="kp-label">
                                        Maximum Contribution
                                    </label>

                                    <div class="kp-input-group">
                                        <span class="kp-input-prefix">KES</span>

                                        <input
                                            type="number"
                                            id="maximum_contribution"
                                            name="maximum_contribution"
                                            class="kp-input @error('maximum_contribution') is-error @enderror"
                                            value="{{ $maximumValue }}"
                                            placeholder="0.00"
                                            step="0.01"
                                            min="0"
                                        >
                                    </div>

                                    <div class="kp-help">
                                        Optional maximum contribution amount.
                                    </div>

                                    @error('maximum_contribution')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-note-sticky"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">
                                    Notes
                                </h2>

                                <p class="kp-card-subtitle">
                                    Add any useful administrative notes about this configuration.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-field">
                                <label for="notes" class="kp-label">
                                    Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    class="kp-textarea @error('notes') is-error @enderror"
                                    placeholder="Enter any additional notes..."
                                    maxlength="5000"
                                >{{ old('notes', $housingLevy->notes) }}</textarea>

                                @error('notes')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="kp-card kp-form-footer">
                        <div class="kp-footer-note">
                            <i class="fa-solid fa-circle-info"></i>
                            Changes will apply according to the effective period configured above.
                        </div>

                        <div class="kp-footer-actions">
                            <a href="{{ route('housing-levies.show', $housingLevy) }}"
                               class="kp-btn kp-btn-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="kp-btn kp-btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Update Housing Levy Rate
                            </button>
                        </div>
                    </div>

                </div>

                {{-- Summary Column --}}
                <div class="kp-side-column">

                    <div class="kp-card kp-summary-card">

                        <div class="kp-card-header">
                            <div class="kp-card-icon">
                                <i class="fa-solid fa-house-chimney"></i>
                            </div>

                            <div>
                                <h2 class="kp-card-title">
                                    Rate Summary
                                </h2>

                                <p class="kp-card-subtitle">
                                    Live configuration preview
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-summary-profile">
                                <div class="kp-summary-avatar" id="summaryInitials">
                                    {{ $initials }}
                                </div>

                                <div>
                                    <h3 class="kp-summary-name" id="summaryName">
                                        {{ $initialName ?: 'Housing Levy Rate' }}
                                    </h3>

                                    <p class="kp-summary-caption">
                                        Housing Levy configuration
                                    </p>
                                </div>
                            </div>

                            <div class="kp-summary-list">

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">
                                        Current Status
                                    </span>

                                    <span class="kp-summary-value">
                                        @if($isActive)
                                            <span class="kp-summary-status">
                                                <i class="fa-solid fa-circle-check"></i>
                                                Active
                                            </span>
                                        @else
                                            <span class="kp-summary-status"
                                                  style="color:#a52a2a;background:#fceeee;border-color:#eccaca;">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                Inactive
                                            </span>
                                        @endif
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">
                                        Employee Rate
                                    </span>

                                    <span class="kp-summary-value"
                                          id="summaryEmployeeRate">
                                        {{ $employeeRateValue !== '' && $employeeRateValue !== null
                                            ? number_format((float) $employeeRateValue, 2) . '%'
                                            : '0.00%' }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">
                                        Employer Rate
                                    </span>

                                    <span class="kp-summary-value"
                                          id="summaryEmployerRate">
                                        {{ $employerRateValue !== '' && $employerRateValue !== null
                                            ? number_format((float) $employerRateValue, 2) . '%'
                                            : '0.00%' }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">
                                        Effective From
                                    </span>

                                    <span class="kp-summary-value"
                                          id="summaryEffectiveFrom">
                                        {{ $effectiveFromValue
                                            ? \Carbon\Carbon::parse($effectiveFromValue)->format('d M Y')
                                            : 'Not set' }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">
                                        Effective To
                                    </span>

                                    <span class="kp-summary-value"
                                          id="summaryEffectiveTo">
                                        {{ $effectiveToValue
                                            ? \Carbon\Carbon::parse($effectiveToValue)->format('d M Y')
                                            : 'Open ended' }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">
                                        Minimum
                                    </span>

                                    <span class="kp-summary-value"
                                          id="summaryMinimum">
                                        {{ $minimumValue !== null && $minimumValue !== ''
                                            ? 'KES ' . number_format((float) $minimumValue, 2)
                                            : 'Not set' }}
                                    </span>
                                </div>

                                <div class="kp-summary-row">
                                    <span class="kp-summary-label">
                                        Maximum
                                    </span>

                                    <span class="kp-summary-value"
                                          id="summaryMaximum">
                                        {{ $maximumValue !== null && $maximumValue !== ''
                                            ? 'KES ' . number_format((float) $maximumValue, 2)
                                            : 'Not set' }}
                                    </span>
                                </div>

                            </div>

                            <div class="kp-info-box">
                                <strong>
                                    <i class="fa-solid fa-circle-info"></i>
                                    Important
                                </strong>

                                This configuration is used by the payroll calculation service.
                                Ensure the rates and effective dates are correct before saving.
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nameInput = document.getElementById('name');
            const employeeRateInput = document.getElementById('employee_rate');
            const employerRateInput = document.getElementById('employer_rate');
            const effectiveFromInput = document.getElementById('effective_from');
            const effectiveToInput = document.getElementById('effective_to');
            const minimumInput = document.getElementById('minimum_contribution');
            const maximumInput = document.getElementById('maximum_contribution');

            const summaryName = document.getElementById('summaryName');
            const summaryInitials = document.getElementById('summaryInitials');
            const summaryEmployeeRate = document.getElementById('summaryEmployeeRate');
            const summaryEmployerRate = document.getElementById('summaryEmployerRate');
            const summaryEffectiveFrom = document.getElementById('summaryEffectiveFrom');
            const summaryEffectiveTo = document.getElementById('summaryEffectiveTo');
            const summaryMinimum = document.getElementById('summaryMinimum');
            const summaryMaximum = document.getElementById('summaryMaximum');

            function formatDate(value, emptyText = 'Not set') {
                if (!value) {
                    return emptyText;
                }

                const date = new Date(value + 'T00:00:00');

                if (Number.isNaN(date.getTime())) {
                    return emptyText;
                }

                return date.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }

            function formatNumber(value) {
                if (value === '' || value === null || typeof value === 'undefined') {
                    return '0.00';
                }

                const number = Number(value);

                if (Number.isNaN(number)) {
                    return '0.00';
                }

                return number.toFixed(2);
            }

            function formatMoney(value) {
                if (value === '' || value === null || typeof value === 'undefined') {
                    return 'Not set';
                }

                const number = Number(value);

                if (Number.isNaN(number)) {
                    return 'Not set';
                }

                return 'KES ' + number.toLocaleString('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function updateInitials(value) {
                const cleanName = value.trim();

                if (!cleanName) {
                    summaryInitials.textContent = 'HL';
                    return;
                }

                const parts = cleanName
                    .split(/\s+/)
                    .filter(Boolean)
                    .slice(0, 2);

                const initials = parts
                    .map(part => part.charAt(0).toUpperCase())
                    .join('');

                summaryInitials.textContent = initials || 'HL';
            }

            function updateSummary() {
                const name = nameInput.value.trim();

                summaryName.textContent = name || 'Housing Levy Rate';

                updateInitials(name);

                summaryEmployeeRate.textContent =
                    formatNumber(employeeRateInput.value) + '%';

                summaryEmployerRate.textContent =
                    formatNumber(employerRateInput.value) + '%';

                summaryEffectiveFrom.textContent =
                    formatDate(effectiveFromInput.value, 'Not set');

                summaryEffectiveTo.textContent =
                    formatDate(effectiveToInput.value, 'Open ended');

                summaryMinimum.textContent =
                    formatMoney(minimumInput.value);

                summaryMaximum.textContent =
                    formatMoney(maximumInput.value);
            }

            [
                nameInput,
                employeeRateInput,
                employerRateInput,
                effectiveFromInput,
                effectiveToInput,
                minimumInput,
                maximumInput
            ].forEach(function (input) {
                if (!input) {
                    return;
                }

                input.addEventListener('input', updateSummary);
                input.addEventListener('change', updateSummary);
            });

            updateSummary();
        });
    </script>
</x-app-layout>