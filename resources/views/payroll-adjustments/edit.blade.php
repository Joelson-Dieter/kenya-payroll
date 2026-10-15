<x-app-layout title="Edit {{ $payrollAdjustment->name }}">
    <div class="kp-adjustment-page">
        <style>
            .kp-adjustment-page {
                --kp-primary: #0d4154;
                --kp-primary-dark: #092f3d;
                --kp-primary-soft: #eaf3f6;
                --kp-border: #dce5e9;
                --kp-text: #1f2933;
                --kp-muted: #6b7780;
                --kp-danger: #b42318;

                width: 100%;
                max-width: none;
                min-width: 0;
                margin: 0;
                padding: 4px 0 24px;
                color: var(--kp-text);
                font-size: 16px;
            }

            .kp-adjustment-page *,
            .kp-adjustment-page *::before,
            .kp-adjustment-page *::after {
                box-sizing: border-box;
            }

            /*
            |--------------------------------------------------------------------------
            | Full-width page layout
            |--------------------------------------------------------------------------
            */

            .kp-adjustment-page .kp-page-header {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 14px;
                margin-bottom: 18px;
                width: 100%;
            }

            .kp-header-left {
                flex: 1 1 400px;
                min-width: 0;
            }

            .kp-breadcrumb {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 7px;
                margin-bottom: 7px;
                color: var(--kp-muted);
                font-size: 13px;
            }

            .kp-breadcrumb a {
                color: var(--kp-primary);
                font-weight: 700;
                text-decoration: none;
            }

            .kp-breadcrumb a:hover {
                text-decoration: underline;
            }

            .kp-breadcrumb strong {
                overflow-wrap: anywhere;
            }

            .kp-page-title {
                margin: 0;
                color: var(--kp-primary-dark);
                font-size: 25px;
                font-weight: 800;
                line-height: 1.25;
                letter-spacing: -.02em;
            }

            .kp-page-subtitle {
                margin: 6px 0 0;
                color: var(--kp-muted);
                font-size: 14px;
                line-height: 1.6;
            }

            .kp-header-actions {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 9px;
                flex-shrink: 0;
            }

            /*
            |--------------------------------------------------------------------------
            | Buttons
            |--------------------------------------------------------------------------
            */

            .kp-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                min-height: 40px;
                padding: 10px 15px;
                border: 1px solid transparent;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 750;
                line-height: 1.2;
                text-decoration: none;
                white-space: nowrap;
                cursor: pointer;
                transition: background .18s ease, border-color .18s ease;
            }

            .kp-btn-primary {
                background: var(--kp-primary);
                color: #fff;
                box-shadow: 0 3px 8px rgba(13, 65, 84, .12);
            }

            .kp-btn-primary:hover {
                background: var(--kp-primary-dark);
                color: #fff;
            }

            .kp-btn-secondary {
                background: #fff;
                color: var(--kp-primary);
                border-color: #cfdbe0;
            }

            .kp-btn-secondary:hover {
                background: #f3f7f8;
                border-color: #b9cbd2;
            }

            /*
            |--------------------------------------------------------------------------
            | Alerts
            |--------------------------------------------------------------------------
            */

            .kp-alert {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                width: 100%;
                padding: 12px 14px;
                margin-bottom: 14px;
                border: 1px solid;
                border-radius: 9px;
                font-size: 14px;
                line-height: 1.55;
            }

            .kp-alert-success {
                color: #116344;
                background: #effaf5;
                border-color: #b9e4d0;
            }

            .kp-alert-error {
                color: #9d2118;
                background: #fff4f3;
                border-color: #efc5c1;
            }

            .kp-error-list {
                margin: 5px 0 0;
                padding-left: 20px;
            }

            /*
            |--------------------------------------------------------------------------
            | Single-column form layout
            |--------------------------------------------------------------------------
            */

            .kp-adjustment-page .kp-layout {
                display: block;
                width: 100%;
                max-width: none;
                min-width: 0;
                margin: 0;
            }

            .kp-adjustment-page .kp-layout > main {
                display: block;
                width: 100%;
                min-width: 0;
                max-width: none;
            }

            .kp-adjustment-page .kp-sidebar {
                display: none !important;
            }

            .kp-adjustment-page form {
                width: 100%;
                max-width: none;
                min-width: 0;
                margin: 0;
            }

            .kp-card {
                position: relative;
                width: 100%;
                min-width: 0;
                margin: 0 0 16px;
                overflow: hidden;
                background: #fff;
                border: 1px solid var(--kp-border);
                border-radius: 11px;
                box-shadow: 0 4px 13px rgba(20, 48, 58, .045);
            }

            .kp-card-accent::before {
                content: "";
                position: absolute;
                top: 0;
                left: 16px;
                right: 16px;
                height: 3px;
                border-radius: 0 0 5px 5px;
                background: linear-gradient(90deg, var(--kp-primary), #4e8190);
            }

            .kp-card-header {
                padding: 17px 20px 13px;
                border-bottom: 1px solid #edf1f3;
            }

            .kp-card-title {
                margin: 0;
                color: var(--kp-primary-dark);
                font-size: 17px;
                font-weight: 800;
            }

            .kp-card-description {
                margin: 4px 0 0;
                color: var(--kp-muted);
                font-size: 13px;
                line-height: 1.55;
            }

            .kp-card-body {
                padding: 20px;
            }

            /*
            |--------------------------------------------------------------------------
            | Form fields
            |--------------------------------------------------------------------------
            */

            .kp-form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 17px 20px;
                width: 100%;
            }

            .kp-form-grid.three {
                grid-template-columns: repeat(3, minmax(0, 1fr));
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
                color: #33424b;
                font-size: 13px;
                font-weight: 750;
            }

            .kp-required {
                color: var(--kp-danger);
            }

            .kp-input,
            .kp-select,
            .kp-textarea {
                display: block;
                width: 100%;
                max-width: 100%;
                border: 1px solid #cfd9de;
                border-radius: 8px;
                background: #fff;
                color: #17242b;
                font-family: inherit;
                font-size: 15px;
                line-height: 1.4;
                outline: none;
                transition: border-color .18s ease, box-shadow .18s ease;
            }

            .kp-input,
            .kp-select {
                min-height: 43px;
                padding: 9px 11px;
            }

            .kp-textarea {
                min-height: 110px;
                padding: 11px;
                resize: vertical;
            }

            .kp-input:focus,
            .kp-select:focus,
            .kp-textarea:focus {
                border-color: var(--kp-primary);
                box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
            }

            .kp-input.is-invalid,
            .kp-select.is-invalid,
            .kp-textarea.is-invalid {
                border-color: #d6453d;
            }

            .kp-help {
                margin-top: 5px;
                color: var(--kp-muted);
                font-size: 12px;
                line-height: 1.5;
            }

            .kp-field-error {
                margin-top: 5px;
                color: var(--kp-danger);
                font-size: 12px;
                font-weight: 600;
            }

            .kp-section-divider {
                margin: 22px 0 18px;
                padding-bottom: 8px;
                border-bottom: 1px solid #edf1f3;
                color: var(--kp-primary-dark);
                font-size: 14px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: .04em;
            }

            /*
            |--------------------------------------------------------------------------
            | Payroll treatment options
            |--------------------------------------------------------------------------
            */

            .kp-toggle-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .kp-toggle {
                display: flex;
                align-items: flex-start;
                gap: 11px;
                min-width: 0;
                padding: 13px;
                border: 1px solid #e0e7ea;
                border-radius: 9px;
                background: #fbfcfd;
                cursor: pointer;
                transition: background .18s ease, border-color .18s ease;
            }

            .kp-toggle:hover {
                border-color: #bfd0d6;
                background: #f5f9fa;
            }

            .kp-toggle input[type="checkbox"] {
                width: 17px;
                height: 17px;
                margin: 2px 0 0;
                accent-color: var(--kp-primary);
                flex-shrink: 0;
            }

            .kp-toggle-title {
                display: block;
                color: #27363e;
                font-size: 13px;
                font-weight: 750;
            }

            .kp-toggle-description {
                display: block;
                margin-top: 3px;
                color: var(--kp-muted);
                font-size: 12px;
                line-height: 1.5;
            }

            /*
            |--------------------------------------------------------------------------
            | Information panels
            |--------------------------------------------------------------------------
            */

            .kp-info-box {
                padding: 13px;
                margin-top: 16px;
                border: 1px solid #cfe0e6;
                border-radius: 9px;
                background: #f3f8fa;
                color: #315663;
                font-size: 13px;
                line-height: 1.6;
            }

            /*
            |--------------------------------------------------------------------------
            | Form actions
            |--------------------------------------------------------------------------
            */

            .kp-actions {
                display: flex;
                align-items: center;
                justify-content: flex-end;
                flex-wrap: wrap;
                gap: 10px;
            }

            @media (min-width: 1400px) {
                .kp-card-header {
                    padding-left: 24px;
                    padding-right: 24px;
                }

                .kp-card-body {
                    padding: 23px 24px;
                }

                .kp-form-grid {
                    column-gap: 24px;
                }
            }

            @media (max-width: 900px) {
                .kp-form-grid.three {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .kp-header-actions {
                    padding-top: 0;
                }
            }

            @media (max-width: 640px) {
                .kp-adjustment-page {
                    padding: 4px 0 20px;
                }

                .kp-page-title {
                    font-size: 22px;
                }

                .kp-page-header {
                    flex-direction: column;
                    gap: 12px;
                }

                .kp-header-left {
                    flex-basis: auto;
                    width: 100%;
                }

                .kp-header-actions {
                    width: 100%;
                }

                .kp-header-actions .kp-btn {
                    flex: 1;
                    padding-left: 9px;
                    padding-right: 9px;
                }

                .kp-form-grid,
                .kp-form-grid.three,
                .kp-toggle-grid {
                    grid-template-columns: minmax(0, 1fr);
                }

                .kp-field-full {
                    grid-column: auto;
                }

                .kp-card-header {
                    padding: 16px;
                }

                .kp-card-body {
                    padding: 16px;
                }

                .kp-actions {
                    flex-direction: column-reverse;
                    align-items: stretch;
                }

                .kp-actions .kp-btn {
                    width: 100%;
                }
            }
        </style>

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div class="kp-header-left">
                <div class="kp-breadcrumb">
                    <a href="{{ route('payroll-adjustments.index') }}">
                        Payroll Adjustments
                    </a>
                    <span>›</span>
                    <span>Edit</span>
                    <span>›</span>
                    <strong>{{ $payrollAdjustment->name }}</strong>
                </div>

                <h1 class="kp-page-title">Edit Payroll Adjustment</h1>

                <p class="kp-page-subtitle">
                    Update the configuration for
                    <strong>{{ $payrollAdjustment->name }}</strong>.
                    Changes will affect future payroll calculations where applicable.
                </p>
            </div>

            <div class="kp-header-actions">
                <a
                    href="{{ route('payroll-adjustments.show', $payrollAdjustment) }}"
                    class="kp-btn kp-btn-secondary"
                >
                    ← View Details
                </a>

                <a
                    href="{{ route('payroll-adjustments.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    Cancel
                </a>
            </div>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="kp-alert kp-alert-success" role="status">
                <span>✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- General Error Message --}}
        @if (session('error'))
            <div class="kp-alert kp-alert-error" role="alert">
                <span>!</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="kp-alert kp-alert-error" role="alert">
                <span>!</span>
                <div>
                    <strong>Please correct the following errors:</strong>
                    <ul class="kp-error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('payroll-adjustments.update', $payrollAdjustment) }}"
        >
            @csrf
            @method('PUT')

            <div class="kp-layout">
                <main>
                    {{-- Basic Information --}}
                    <section class="kp-card kp-card-accent">
                        <div class="kp-card-header">
                            <h2 class="kp-card-title">Basic Information</h2>
                            <p class="kp-card-description">
                                Define the identity and classification of this payroll adjustment.
                            </p>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-form-grid">
                                <div class="kp-field">
                                    <label class="kp-label" for="name">
                                        Adjustment Name
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="kp-input @error('name') is-invalid @enderror"
                                        value="{{ old('name', $payrollAdjustment->name) }}"
                                        maxlength="255"
                                        required
                                        autofocus
                                    >

                                    @error('name')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="code">
                                        Adjustment Code
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="code"
                                        name="code"
                                        class="kp-input @error('code') is-invalid @enderror"
                                        value="{{ old('code', $payrollAdjustment->code) }}"
                                        maxlength="50"
                                        required
                                        style="text-transform: uppercase;"
                                    >

                                    <div class="kp-help">
                                        Use a short unique code, for example HOUSING, MEAL or LOAN.
                                    </div>

                                    @error('code')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="adjustment_type">
                                        Adjustment Type
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="adjustment_type"
                                        name="adjustment_type"
                                        class="kp-select @error('adjustment_type') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">Select type</option>

                                        <option
                                            value="allowance"
                                            @selected(old('adjustment_type', $payrollAdjustment->adjustment_type) === 'allowance')
                                        >
                                            Allowance
                                        </option>

                                        <option
                                            value="benefit"
                                            @selected(old('adjustment_type', $payrollAdjustment->adjustment_type) === 'benefit')
                                        >
                                            Benefit
                                        </option>

                                        <option
                                            value="deduction"
                                            @selected(old('adjustment_type', $payrollAdjustment->adjustment_type) === 'deduction')
                                        >
                                            Deduction
                                        </option>
                                    </select>

                                    @error('adjustment_type')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="status">
                                        Status
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="status"
                                        name="status"
                                        class="kp-select @error('status') is-invalid @enderror"
                                        required
                                    >
                                        <option
                                            value="active"
                                            @selected(old('status', $payrollAdjustment->status) === 'active')
                                        >
                                            Active
                                        </option>

                                        <option
                                            value="inactive"
                                            @selected(old('status', $payrollAdjustment->status) === 'inactive')
                                        >
                                            Inactive
                                        </option>
                                    </select>

                                    @error('status')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field kp-field-full">
                                    <label class="kp-label" for="description">
                                        Description
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        class="kp-textarea @error('description') is-invalid @enderror"
                                        maxlength="5000"
                                        placeholder="Describe what this adjustment represents and when it should be applied..."
                                    >{{ old('description', $payrollAdjustment->description) }}</textarea>

                                    @error('description')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Calculation Configuration --}}
                    <section class="kp-card kp-card-accent">
                        <div class="kp-card-header">
                            <h2 class="kp-card-title">Calculation Configuration</h2>
                            <p class="kp-card-description">
                                Configure how the adjustment amount is calculated during payroll processing.
                            </p>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-form-grid three">
                                <div class="kp-field">
                                    <label class="kp-label" for="calculation_type">
                                        Calculation Type
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="calculation_type"
                                        name="calculation_type"
                                        class="kp-select @error('calculation_type') is-invalid @enderror"
                                        required
                                    >
                                        <option
                                            value="fixed"
                                            @selected(old('calculation_type', $payrollAdjustment->calculation_type) === 'fixed')
                                        >
                                            Fixed Amount
                                        </option>

                                        <option
                                            value="percentage"
                                            @selected(old('calculation_type', $payrollAdjustment->calculation_type) === 'percentage')
                                        >
                                            Percentage
                                        </option>

                                        <option
                                            value="percentage_of_basic"
                                            @selected(old('calculation_type', $payrollAdjustment->calculation_type) === 'percentage_of_basic')
                                        >
                                            Percentage of Basic Salary
                                        </option>
                                    </select>

                                    @error('calculation_type')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="default_value">
                                        Default Value
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="default_value"
                                        name="default_value"
                                        class="kp-input @error('default_value') is-invalid @enderror"
                                        value="{{ old('default_value', $payrollAdjustment->default_value) }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        required
                                    >

                                    <div class="kp-help">
                                        Enter an amount or percentage depending on the calculation type.
                                    </div>

                                    @error('default_value')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="sort_order">
                                        Display / Calculation Order
                                    </label>

                                    <input
                                        type="number"
                                        id="sort_order"
                                        name="sort_order"
                                        class="kp-input @error('sort_order') is-invalid @enderror"
                                        value="{{ old('sort_order', $payrollAdjustment->sort_order) }}"
                                        min="0"
                                        max="4294967295"
                                        step="1"
                                    >

                                    <div class="kp-help">
                                        Lower numbers appear earlier.
                                    </div>

                                    @error('sort_order')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="minimum_value">
                                        Minimum Value
                                    </label>

                                    <input
                                        type="number"
                                        id="minimum_value"
                                        name="minimum_value"
                                        class="kp-input @error('minimum_value') is-invalid @enderror"
                                        value="{{ old('minimum_value', $payrollAdjustment->minimum_value) }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                    >

                                    <div class="kp-help">
                                        Optional lower limit for calculated amounts.
                                    </div>

                                    @error('minimum_value')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="maximum_value">
                                        Maximum Value
                                    </label>

                                    <input
                                        type="number"
                                        id="maximum_value"
                                        name="maximum_value"
                                        class="kp-input @error('maximum_value') is-invalid @enderror"
                                        value="{{ old('maximum_value', $payrollAdjustment->maximum_value) }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                    >

                                    <div class="kp-help">
                                        Optional upper limit for calculated amounts.
                                    </div>

                                    @error('maximum_value')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="kp-info-box">
                                <strong>Calculation note:</strong>
                                Fixed adjustments use the default value directly.
                                Percentage adjustments are calculated against the payroll base,
                                while percentage-of-basic adjustments use the employee's basic salary.
                            </div>
                        </div>
                    </section>

                    {{-- Payroll Treatment --}}
                    <section class="kp-card kp-card-accent">
                        <div class="kp-card-header">
                            <h2 class="kp-card-title">Payroll Treatment</h2>
                            <p class="kp-card-description">
                                Define how this adjustment should be treated for tax, pension and statutory processing.
                            </p>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-toggle-grid">
                                <label class="kp-toggle">
                                    <input type="hidden" name="taxable" value="0">

                                    <input
                                        type="checkbox"
                                        name="taxable"
                                        value="1"
                                        @checked(old('taxable', $payrollAdjustment->taxable))
                                    >

                                    <span>
                                        <span class="kp-toggle-title">Taxable</span>
                                        <span class="kp-toggle-description">
                                            Include this adjustment in taxable payroll calculations where applicable.
                                        </span>
                                    </span>
                                </label>

                                <label class="kp-toggle">
                                    <input type="hidden" name="pensionable" value="0">

                                    <input
                                        type="checkbox"
                                        name="pensionable"
                                        value="1"
                                        @checked(old('pensionable', $payrollAdjustment->pensionable))
                                    >

                                    <span>
                                        <span class="kp-toggle-title">Pensionable</span>
                                        <span class="kp-toggle-description">
                                            Treat this adjustment as pensionable when calculating pension contributions.
                                        </span>
                                    </span>
                                </label>

                                <label class="kp-toggle">
                                    <input type="hidden" name="statutory" value="0">

                                    <input
                                        type="checkbox"
                                        name="statutory"
                                        value="1"
                                        @checked(old('statutory', $payrollAdjustment->statutory))
                                    >

                                    <span>
                                        <span class="kp-toggle-title">Statutory</span>
                                        <span class="kp-toggle-description">
                                            Mark this as a statutory payroll item requiring special payroll treatment.
                                        </span>
                                    </span>
                                </label>

                                <label class="kp-toggle">
                                    <input type="hidden" name="recurring" value="0">

                                    <input
                                        type="checkbox"
                                        name="recurring"
                                        value="1"
                                        @checked(old('recurring', $payrollAdjustment->recurring))
                                    >

                                    <span>
                                        <span class="kp-toggle-title">Recurring</span>
                                        <span class="kp-toggle-description">
                                            Apply automatically to employees assigned to this adjustment.
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </section>

                    {{-- Effective Period --}}
                    <section class="kp-card kp-card-accent">
                        <div class="kp-card-header">
                            <h2 class="kp-card-title">Effective Period</h2>
                            <p class="kp-card-description">
                                Control when this adjustment is available for payroll use.
                            </p>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-form-grid">
                                <div class="kp-field">
                                    <label class="kp-label" for="effective_from">
                                        Effective From
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_from"
                                        name="effective_from"
                                        class="kp-input @error('effective_from') is-invalid @enderror"
                                        value="{{ old('effective_from', optional($payrollAdjustment->effective_from)->format('Y-m-d')) }}"
                                    >

                                    <div class="kp-help">
                                        Leave blank if no specific start date is required.
                                    </div>

                                    @error('effective_from')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label class="kp-label" for="effective_to">
                                        Effective To
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_to"
                                        name="effective_to"
                                        class="kp-input @error('effective_to') is-invalid @enderror"
                                        value="{{ old('effective_to', optional($payrollAdjustment->effective_to)->format('Y-m-d')) }}"
                                    >

                                    <div class="kp-help">
                                        Leave blank for an open-ended adjustment.
                                    </div>

                                    @error('effective_to')
                                        <div class="kp-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Save Changes --}}
                    <section class="kp-card">
                        <div class="kp-card-body">
                            <div class="kp-actions">
                                <a
                                    href="{{ route('payroll-adjustments.show', $payrollAdjustment) }}"
                                    class="kp-btn kp-btn-secondary"
                                >
                                    Cancel
                                </a>

                                <button type="submit" class="kp-btn kp-btn-primary">
                                    {{ $payrollAdjustment->statutory
                                        ? 'Save Statutory Changes'
                                        : 'Save Changes' }}
                                </button>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </form>
    </div>
</x-app-layout>