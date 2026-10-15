<x-app-layout title="Edit Pension Scheme">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-success: #15803d;
            --kp-success-soft: #ecfdf3;
            --kp-danger: #b42318;
            --kp-danger-soft: #fef3f2;
            --kp-warning: #a15c00;
            --kp-warning-soft: #fff7e6;
            --kp-shadow: 0 12px 30px rgba(13, 65, 84, .08);
            --kp-shadow-soft: 0 5px 18px rgba(13, 65, 84, .06);
        }

        .kp-pension-edit-page {
            width: 100%;
            max-width: none;
            padding: 18px 20px 34px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-pension-edit-page *,
        .kp-pension-edit-page input,
        .kp-pension-edit-page select,
        .kp-pension-edit-page textarea,
        .kp-pension-edit-page button {
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .kp-header-left {
            min-width: 0;
        }

        .kp-breadcrumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 8px;
            color: var(--kp-muted);
            font-size: 14px !important;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #9aabb1;
        }

        .kp-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: var(--kp-primary);
            font-size: 13px !important;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-eyebrow i {
            font-size: 12px !important;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 27px !important;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-subtitle {
            margin: 6px 0 0;
            max-width: 760px;
            color: var(--kp-muted);
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            padding-top: 27px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            box-shadow: 0 7px 16px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bfd1d7;
        }

        .kp-btn-danger {
            color: #fff;
            background: var(--kp-danger);
        }

        .kp-btn-danger:hover {
            background: #8f1d14;
        }

        .kp-btn-warning {
            color: #fff;
            background: #a15c00;
        }

        .kp-btn-warning:hover {
            background: #824900;
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 17px;
            padding: 13px 15px;
            border: 1px solid;
            border-radius: 10px;
            line-height: 1.45;
        }

        .kp-alert-success {
            color: #126534;
            background: var(--kp-success-soft);
            border-color: #b7ebc9;
        }

        .kp-alert-danger {
            color: #9c2017;
            background: var(--kp-danger-soft);
            border-color: #f2c3bf;
        }

        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 18px;
            align-items: start;
        }

        .kp-form-main {
            min-width: 0;
        }

        .kp-form-sidebar {
            min-width: 0;
            display: grid;
            gap: 15px;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: var(--kp-shadow-soft);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--kp-primary);
        }

        .kp-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 20px;
            border-bottom: 1px solid #e7eef0;
        }

        .kp-card-title-wrap {
            min-width: 0;
        }

        .kp-card-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 800;
        }

        .kp-card-title i {
            color: var(--kp-primary);
            font-size: 16px !important;
        }

        .kp-card-description {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px !important;
            line-height: 1.45;
        }

        .kp-card-body {
            padding: 19px 20px 20px;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .kp-form-grid-three {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field-full {
            grid-column: 1 / -1;
        }

        .kp-label {
            display: block;
            margin-bottom: 7px;
            color: #29434d;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            border: 1px solid #cbd9de;
            border-radius: 9px;
            background: #fff;
            color: var(--kp-text);
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kp-input,
        .kp-select {
            min-height: 44px;
            padding: 9px 12px;
        }

        .kp-textarea {
            min-height: 115px;
            padding: 11px 12px;
            resize: vertical;
            line-height: 1.5;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-input::placeholder,
        .kp-textarea::placeholder {
            color: #98a8ae;
        }

        .kp-help {
            margin-top: 6px;
            color: var(--kp-muted);
            font-size: 13px !important;
            line-height: 1.45;
        }

        .kp-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 13px !important;
            font-weight: 600;
        }

        .kp-section-divider {
            height: 1px;
            margin: 20px 0;
            background: #e5edef;
        }

        .kp-toggle-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 14px;
            border: 1px solid #d9e5e9;
            border-radius: 10px;
            background: #f9fbfc;
        }

        .kp-toggle-info strong {
            display: block;
            margin-bottom: 3px;
            color: var(--kp-primary-dark);
        }

        .kp-toggle-info span {
            display: block;
            color: var(--kp-muted);
            font-size: 13px !important;
            line-height: 1.4;
        }

        .kp-switch {
            position: relative;
            width: 48px;
            height: 27px;
            flex: 0 0 auto;
        }

        .kp-switch input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-switch-slider {
            position: absolute;
            inset: 0;
            cursor: pointer;
            border-radius: 999px;
            background: #b9c8cd;
            transition: .2s ease;
        }

        .kp-switch-slider::before {
            content: "";
            position: absolute;
            width: 21px;
            height: 21px;
            left: 3px;
            top: 3px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .16);
            transition: .2s ease;
        }

        .kp-switch input:checked + .kp-switch-slider {
            background: var(--kp-primary);
        }

        .kp-switch input:checked + .kp-switch-slider::before {
            transform: translateX(21px);
        }

        .kp-sidebar-card {
            padding: 17px;
        }

        .kp-sidebar-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 13px;
            color: var(--kp-primary-dark);
            font-size: 17px !important;
            font-weight: 800;
        }

        .kp-sidebar-title i {
            color: var(--kp-primary);
        }

        .kp-scheme-summary {
            padding: 13px;
            border: 1px solid #dbe7ea;
            border-radius: 10px;
            background: #f8fbfc;
        }

        .kp-scheme-name {
            margin: 0 0 5px;
            color: var(--kp-primary-dark);
            font-size: 17px !important;
            font-weight: 800;
        }

        .kp-scheme-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .kp-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 8px;
            border-radius: 999px;
            font-size: 12px !important;
            font-weight: 800;
        }

        .kp-badge-active {
            color: #126534;
            background: var(--kp-success-soft);
        }

        .kp-badge-inactive {
            color: #8f241b;
            background: var(--kp-danger-soft);
        }

        .kp-badge-neutral {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-info-list {
            display: grid;
            gap: 10px;
            margin: 0;
        }

        .kp-info-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 9px;
            border-bottom: 1px solid #edf2f3;
        }

        .kp-info-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .kp-info-label {
            color: var(--kp-muted);
            font-size: 14px !important;
        }

        .kp-info-value {
            color: var(--kp-primary-dark);
            text-align: right;
            font-weight: 700;
            font-size: 14px !important;
        }

        .kp-notice {
            padding: 12px 13px;
            border: 1px solid #cfe0e5;
            border-radius: 9px;
            color: #36545f;
            background: var(--kp-primary-soft);
            line-height: 1.45;
            font-size: 14px !important;
        }

        .kp-notice i {
            margin-right: 5px;
            color: var(--kp-primary);
        }

        .kp-danger-notice {
            border-color: #f0c6c2;
            color: #8f241b;
            background: var(--kp-danger-soft);
        }

        .kp-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 18px;
            padding: 15px 0 0;
            border-top: 1px solid #e3ebed;
        }

        .kp-small-text {
            color: var(--kp-muted);
            font-size: 13px !important;
        }

        @media (max-width: 1100px) {
            .kp-form-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-form-sidebar {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .kp-pension-edit-page {
                padding: 14px 12px 25px;
            }

            .kp-page-header {
                flex-direction: column;
            }

            .kp-header-actions {
                padding-top: 0;
                justify-content: flex-start;
            }

            .kp-form-grid,
            .kp-form-grid-three,
            .kp-form-sidebar {
                grid-template-columns: 1fr;
            }

            .kp-card-header,
            .kp-card-body {
                padding-left: 16px;
                padding-right: 16px;
            }

            .kp-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }
        }
    </style>

    @php
        $employeeType = $pensionScheme->employee_contribution_type ?? 'percentage';
        $employerType = $pensionScheme->employer_contribution_type ?? 'percentage';

        $employeeRate = $pensionScheme->employee_contribution_rate ?? 0;
        $employeeFixed = $pensionScheme->employee_fixed_amount ?? 0;

        $employerRate = $pensionScheme->employer_contribution_rate ?? 0;
        $employerFixed = $pensionScheme->employer_fixed_amount ?? 0;
    @endphp

    <div class="kp-pension-edit-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div class="kp-header-left">

                <div class="kp-breadcrumbs">
                    <a href="{{ route('pension-schemes.index') }}">
                        Pension Schemes
                    </a>

                    <span class="kp-breadcrumb-separator">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>

                    <a href="{{ route('pension-schemes.show', $pensionScheme) }}">
                        {{ $pensionScheme->name }}
                    </a>

                    <span class="kp-breadcrumb-separator">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>

                    <span>Edit</span>
                </div>

                <div class="kp-eyebrow">
                    <i class="fa-solid fa-pen-to-square"></i>
                    PENSION ADMINISTRATION
                </div>

                <h1 class="kp-page-title">
                    Edit Pension Scheme
                </h1>

                <p class="kp-page-subtitle">
                    Update the contribution structure, effective dates, tax settings and
                    administrative details for this pension scheme.
                </p>

            </div>

            <div class="kp-header-actions">
                <a
                    href="{{ route('pension-schemes.show', $pensionScheme) }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Scheme
                </a>
            </div>
        </div>

        {{-- Success --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- Errors --}}
        @if($errors->any())
            <div class="kp-alert kp-alert-danger">
                <i class="fa-solid fa-circle-exclamation"></i>

                <div>
                    <strong>Please correct the following errors:</strong>

                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('pension-schemes.update', $pensionScheme) }}"
        >
            @csrf
            @method('PUT')

            <div class="kp-form-layout">

                {{-- Main Form --}}
                <div class="kp-form-main">

                    {{-- Basic Details --}}
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div class="kp-card-title-wrap">
                                <h2 class="kp-card-title">
                                    <i class="fa-solid fa-building-columns"></i>
                                    Scheme Details
                                </h2>

                                <p class="kp-card-description">
                                    Basic identification and registration information for the pension scheme.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field">
                                    <label for="name" class="kp-label">
                                        Scheme Name
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="kp-input"
                                        value="{{ old('name', $pensionScheme->name) }}"
                                        placeholder="e.g. Standard Pension Scheme"
                                        required
                                    >

                                    @error('name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="scheme_type" class="kp-label">
                                        Scheme Type
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="scheme_type"
                                        name="scheme_type"
                                        class="kp-select"
                                        required
                                    >
                                        @foreach([
                                            'pension' => 'Pension',
                                            'provident' => 'Provident Fund',
                                            'other' => 'Other'
                                        ] as $value => $label)
                                            <option
                                                value="{{ $value }}"
                                                @selected(old('scheme_type', $pensionScheme->scheme_type) === $value)
                                            >
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('scheme_type')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="provider_name" class="kp-label">
                                        Provider / Administrator
                                    </label>

                                    <input
                                        type="text"
                                        id="provider_name"
                                        name="provider_name"
                                        class="kp-input"
                                        value="{{ old('provider_name', $pensionScheme->provider_name) }}"
                                        placeholder="e.g. Pension administrator name"
                                    >

                                    @error('provider_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="registration_number" class="kp-label">
                                        Registration Number
                                    </label>

                                    <input
                                        type="text"
                                        id="registration_number"
                                        name="registration_number"
                                        class="kp-input"
                                        value="{{ old('registration_number', $pensionScheme->registration_number) }}"
                                        placeholder="Scheme registration number"
                                    >

                                    @error('registration_number')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field kp-field-full">
                                    <label for="description" class="kp-label">
                                        Description
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        class="kp-textarea"
                                        placeholder="Describe the scheme, provider arrangement or any relevant administrative notes..."
                                    >{{ old('description', $pensionScheme->description) }}</textarea>

                                    @error('description')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Contribution Basis --}}
                    <div class="kp-card" style="margin-top: 17px;">
                        <div class="kp-card-header">
                            <div class="kp-card-title-wrap">
                                <h2 class="kp-card-title">
                                    <i class="fa-solid fa-scale-balanced"></i>
                                    Contribution Basis
                                </h2>

                                <p class="kp-card-description">
                                    Define the salary basis used when calculating scheme contributions.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field">
                                    <label for="contribution_basis" class="kp-label">
                                        Contribution Basis
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="contribution_basis"
                                        name="contribution_basis"
                                        class="kp-select"
                                        required
                                    >
                                        @foreach([
                                            'pensionable_salary' => 'Pensionable Salary',
                                            'basic_salary' => 'Basic Salary',
                                            'gross_salary' => 'Gross Salary'
                                        ] as $value => $label)
                                            <option
                                                value="{{ $value }}"
                                                @selected(old('contribution_basis', $pensionScheme->contribution_basis) === $value)
                                            >
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="kp-help">
                                        The selected basis is used by payroll calculations when determining contributions.
                                    </div>

                                    @error('contribution_basis')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="maximum_monthly_contribution" class="kp-label">
                                        Maximum Monthly Contribution
                                    </label>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="maximum_monthly_contribution"
                                        name="maximum_monthly_contribution"
                                        class="kp-input"
                                        value="{{ old('maximum_monthly_contribution', $pensionScheme->maximum_monthly_contribution) }}"
                                        placeholder="Leave blank if unlimited"
                                    >

                                    <div class="kp-help">
                                        Leave blank where the scheme has no maximum monthly contribution.
                                    </div>

                                    @error('maximum_monthly_contribution')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Employee Contribution --}}
                    <div class="kp-card" style="margin-top: 17px;">
                        <div class="kp-card-header">
                            <div class="kp-card-title-wrap">
                                <h2 class="kp-card-title">
                                    <i class="fa-solid fa-user"></i>
                                    Employee Contribution
                                </h2>

                                <p class="kp-card-description">
                                    Configure the employee's contribution method and amount.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field">
                                    <label for="employee_contribution_type" class="kp-label">
                                        Contribution Type
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="employee_contribution_type"
                                        name="employee_contribution_type"
                                        class="kp-select"
                                        required
                                    >
                                        <option
                                            value="percentage"
                                            @selected(old('employee_contribution_type', $employeeType) === 'percentage')
                                        >
                                            Percentage
                                        </option>

                                        <option
                                            value="fixed"
                                            @selected(old('employee_contribution_type', $employeeType) === 'fixed')
                                        >
                                            Fixed Amount
                                        </option>
                                    </select>

                                    @error('employee_contribution_type')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div
                                    class="kp-field"
                                    id="employee-rate-field"
                                >
                                    <label for="employee_contribution_rate" class="kp-label">
                                        Employee Rate (%)
                                    </label>

                                    <input
                                        type="number"
                                        step="0.0001"
                                        min="0"
                                        id="employee_contribution_rate"
                                        name="employee_contribution_rate"
                                        class="kp-input"
                                        value="{{ old('employee_contribution_rate', $employeeRate) }}"
                                        placeholder="e.g. 5"
                                    >

                                    @error('employee_contribution_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div
                                    class="kp-field"
                                    id="employee-fixed-field"
                                >
                                    <label for="employee_fixed_amount" class="kp-label">
                                        Employee Fixed Amount (KSh)
                                    </label>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="employee_fixed_amount"
                                        name="employee_fixed_amount"
                                        class="kp-input"
                                        value="{{ old('employee_fixed_amount', $employeeFixed) }}"
                                        placeholder="e.g. 2500"
                                    >

                                    @error('employee_fixed_amount')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Employer Contribution --}}
                    <div class="kp-card" style="margin-top: 17px;">
                        <div class="kp-card-header">
                            <div class="kp-card-title-wrap">
                                <h2 class="kp-card-title">
                                    <i class="fa-solid fa-users"></i>
                                    Employer Contribution
                                </h2>

                                <p class="kp-card-description">
                                    Configure the employer's contribution method and amount.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                <div class="kp-field">
                                    <label for="employer_contribution_type" class="kp-label">
                                        Contribution Type
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="employer_contribution_type"
                                        name="employer_contribution_type"
                                        class="kp-select"
                                        required
                                    >
                                        <option
                                            value="percentage"
                                            @selected(old('employer_contribution_type', $employerType) === 'percentage')
                                        >
                                            Percentage
                                        </option>

                                        <option
                                            value="fixed"
                                            @selected(old('employer_contribution_type', $employerType) === 'fixed')
                                        >
                                            Fixed Amount
                                        </option>
                                    </select>

                                    @error('employer_contribution_type')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div
                                    class="kp-field"
                                    id="employer-rate-field"
                                >
                                    <label for="employer_contribution_rate" class="kp-label">
                                        Employer Rate (%)
                                    </label>

                                    <input
                                        type="number"
                                        step="0.0001"
                                        min="0"
                                        id="employer_contribution_rate"
                                        name="employer_contribution_rate"
                                        class="kp-input"
                                        value="{{ old('employer_contribution_rate', $employerRate) }}"
                                        placeholder="e.g. 5"
                                    >

                                    @error('employer_contribution_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div
                                    class="kp-field"
                                    id="employer-fixed-field"
                                >
                                    <label for="employer_fixed_amount" class="kp-label">
                                        Employer Fixed Amount (KSh)
                                    </label>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="employer_fixed_amount"
                                        name="employer_fixed_amount"
                                        class="kp-input"
                                        value="{{ old('employer_fixed_amount', $employerFixed) }}"
                                        placeholder="e.g. 2500"
                                    >

                                    @error('employer_fixed_amount')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Tax and Effective Dates --}}
                    <div class="kp-card" style="margin-top: 17px;">
                        <div class="kp-card-header">
                            <div class="kp-card-title-wrap">
                                <h2 class="kp-card-title">
                                    <i class="fa-solid fa-calendar-check"></i>
                                    Tax & Effective Dates
                                </h2>

                                <p class="kp-card-description">
                                    Define the applicable tax-deductible limit and period during which this scheme configuration applies.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid-three">

                                <div class="kp-field">
                                    <label for="tax_deductible_monthly_limit" class="kp-label">
                                        Tax Deductible Monthly Limit (KSh)
                                    </label>

                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="tax_deductible_monthly_limit"
                                        name="tax_deductible_monthly_limit"
                                        class="kp-input"
                                        value="{{ old('tax_deductible_monthly_limit', $pensionScheme->tax_deductible_monthly_limit) }}"
                                        placeholder="e.g. 30000"
                                    >

                                    @error('tax_deductible_monthly_limit')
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
                                        class="kp-input"
                                        value="{{ old('effective_from', $pensionScheme->effective_from ? \Illuminate\Support\Carbon::parse($pensionScheme->effective_from)->format('Y-m-d') : '') }}"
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
                                        class="kp-input"
                                        value="{{ old('effective_to', $pensionScheme->effective_to ? \Illuminate\Support\Carbon::parse($pensionScheme->effective_to)->format('Y-m-d') : '') }}"
                                    >

                                    <div class="kp-help">
                                        Leave blank when the scheme remains open-ended.
                                    </div>

                                    @error('effective_to')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="kp-card" style="margin-top: 17px;">
                        <div class="kp-card-header">
                            <div class="kp-card-title-wrap">
                                <h2 class="kp-card-title">
                                    <i class="fa-solid fa-toggle-on"></i>
                                    Scheme Status
                                </h2>

                                <p class="kp-card-description">
                                    Control whether this pension scheme is available for new payroll enrollments.
                                </p>
                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-toggle-card">

                                <div class="kp-toggle-info">
                                    <strong>Active Scheme</strong>

                                    <span>
                                        Active schemes can be selected when enrolling employees into pension schemes.
                                    </span>
                                </div>

                                <label class="kp-switch">
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        @checked(old('is_active', $pensionScheme->is_active))
                                    >

                                    <span class="kp-switch-slider"></span>
                                </label>

                            </div>

                            @error('is_active')
                                <div class="kp-error">{{ $message }}</div>
                            @enderror

                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="kp-form-actions">

                        <a
                            href="{{ route('pension-schemes.show', $pensionScheme) }}"
                            class="kp-btn kp-btn-secondary"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="kp-btn kp-btn-primary"
                        >
                            <i class="fa-solid fa-floppy-disk"></i>
                            Update Pension Scheme
                        </button>

                    </div>

                </div>

                {{-- Sidebar --}}
                <aside class="kp-form-sidebar">

                    {{-- Current Scheme --}}
                    <div class="kp-card">
                        <div class="kp-sidebar-card">

                            <h3 class="kp-sidebar-title">
                                <i class="fa-solid fa-circle-info"></i>
                                Current Scheme
                            </h3>

                            <div class="kp-scheme-summary">

                                <h4 class="kp-scheme-name">
                                    {{ $pensionScheme->name }}
                                </h4>

                                <div class="kp-scheme-meta">

                                    <span class="kp-badge kp-badge-neutral">
                                        <i class="fa-solid fa-layer-group"></i>

                                        {{ ucwords(str_replace('_', ' ', $pensionScheme->scheme_type ?? 'pension')) }}
                                    </span>

                                    @if($pensionScheme->is_active)
                                        <span class="kp-badge kp-badge-active">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="kp-badge kp-badge-inactive">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            Inactive
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Contribution Summary --}}
                    <div class="kp-card">
                        <div class="kp-sidebar-card">

                            <h3 class="kp-sidebar-title">
                                <i class="fa-solid fa-percent"></i>
                                Contribution Structure
                            </h3>

                            <div class="kp-info-list">

                                <div class="kp-info-row">
                                    <span class="kp-info-label">
                                        Employee
                                    </span>

                                    <span class="kp-info-value">
                                        @if($employeeType === 'fixed')
                                            KSh {{ number_format((float) $employeeFixed, 2) }}
                                        @else
                                            {{ number_format((float) $employeeRate, 4) }}%
                                        @endif
                                    </span>
                                </div>

                                <div class="kp-info-row">
                                    <span class="kp-info-label">
                                        Employer
                                    </span>

                                    <span class="kp-info-value">
                                        @if($employerType === 'fixed')
                                            KSh {{ number_format((float) $employerFixed, 2) }}
                                        @else
                                            {{ number_format((float) $employerRate, 4) }}%
                                        @endif
                                    </span>
                                </div>

                                <div class="kp-info-row">
                                    <span class="kp-info-label">
                                        Basis
                                    </span>

                                    <span class="kp-info-value">
                                        {{ ucwords(str_replace('_', ' ', $pensionScheme->contribution_basis ?? 'Pensionable Salary')) }}
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Tax Summary --}}
                    <div class="kp-card">
                        <div class="kp-sidebar-card">

                            <h3 class="kp-sidebar-title">
                                <i class="fa-solid fa-receipt"></i>
                                Tax Configuration
                            </h3>

                            <div class="kp-info-list">

                                <div class="kp-info-row">
                                    <span class="kp-info-label">
                                        Deductible Limit
                                    </span>

                                    <span class="kp-info-value">
                                        @if(!is_null($pensionScheme->tax_deductible_monthly_limit))
                                            KSh {{ number_format((float) $pensionScheme->tax_deductible_monthly_limit, 2) }}
                                        @else
                                            Not Set
                                        @endif
                                    </span>
                                </div>

                                <div class="kp-info-row">
                                    <span class="kp-info-label">
                                        Maximum Contribution
                                    </span>

                                    <span class="kp-info-value">
                                        @if(!is_null($pensionScheme->maximum_monthly_contribution))
                                            KSh {{ number_format((float) $pensionScheme->maximum_monthly_contribution, 2) }}
                                        @else
                                            Unlimited
                                        @endif
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Effective Period --}}
                    <div class="kp-card">
                        <div class="kp-sidebar-card">

                            <h3 class="kp-sidebar-title">
                                <i class="fa-solid fa-calendar-days"></i>
                                Effective Period
                            </h3>

                            <div class="kp-info-list">

                                <div class="kp-info-row">
                                    <span class="kp-info-label">
                                        From
                                    </span>

                                    <span class="kp-info-value">
                                        @if($pensionScheme->effective_from)
                                            {{ \Illuminate\Support\Carbon::parse($pensionScheme->effective_from)->format('d M Y') }}
                                        @else
                                            Not Set
                                        @endif
                                    </span>
                                </div>

                                <div class="kp-info-row">
                                    <span class="kp-info-label">
                                        To
                                    </span>

                                    <span class="kp-info-value">
                                        @if($pensionScheme->effective_to)
                                            {{ \Illuminate\Support\Carbon::parse($pensionScheme->effective_to)->format('d M Y') }}
                                        @else
                                            Open-ended
                                        @endif
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Important Notice --}}
                    <div class="kp-card">
                        <div class="kp-sidebar-card">

                            <div class="kp-notice">
                                <i class="fa-solid fa-circle-info"></i>

                                Updating this scheme changes the configuration used for future
                                payroll processing. Existing posted payroll contributions should
                                not be recalculated automatically.
                            </div>

                        </div>
                    </div>

                </aside>

            </div>

        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const employeeType = document.getElementById('employee_contribution_type');
            const employerType = document.getElementById('employer_contribution_type');

            const employeeRateField = document.getElementById('employee-rate-field');
            const employeeFixedField = document.getElementById('employee-fixed-field');

            const employerRateField = document.getElementById('employer-rate-field');
            const employerFixedField = document.getElementById('employer-fixed-field');

            const employeeRateInput = document.getElementById('employee_contribution_rate');
            const employeeFixedInput = document.getElementById('employee_fixed_amount');

            const employerRateInput = document.getElementById('employer_contribution_rate');
            const employerFixedInput = document.getElementById('employer_fixed_amount');

            function updateEmployeeFields() {
                if (!employeeType) {
                    return;
                }

                const isFixed = employeeType.value === 'fixed';

                if (employeeRateField) {
                    employeeRateField.style.display = isFixed ? 'none' : '';
                }

                if (employeeFixedField) {
                    employeeFixedField.style.display = isFixed ? '' : 'none';
                }

                if (employeeRateInput) {
                    employeeRateInput.disabled = isFixed;
                }

                if (employeeFixedInput) {
                    employeeFixedInput.disabled = !isFixed;
                }
            }

            function updateEmployerFields() {
                if (!employerType) {
                    return;
                }

                const isFixed = employerType.value === 'fixed';

                if (employerRateField) {
                    employerRateField.style.display = isFixed ? 'none' : '';
                }

                if (employerFixedField) {
                    employerFixedField.style.display = isFixed ? '' : 'none';
                }

                if (employerRateInput) {
                    employerRateInput.disabled = isFixed;
                }

                if (employerFixedInput) {
                    employerFixedInput.disabled = !isFixed;
                }
            }

            employeeType?.addEventListener('change', updateEmployeeFields);
            employerType?.addEventListener('change', updateEmployerFields);

            updateEmployeeFields();
            updateEmployerFields();
        });
    </script>

</x-app-layout>