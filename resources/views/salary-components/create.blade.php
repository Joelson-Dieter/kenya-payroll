<x-app-layout title="Create Salary Component">

    <div class="kp-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('salary-components.index') }}">
                        Salary Components
                    </a>

                    <span class="kp-breadcrumb-separator">/</span>

                    <span>Create</span>
                </div>

                <h1 class="kp-page-title">Create Salary Component</h1>

                <p class="kp-page-subtitle">
                    Define an earning, deduction, or employer contribution
                    that can be used in salary structures and payroll.
                </p>
            </div>

            <div class="kp-page-actions">
                <a
                    href="{{ route('salary-components.index') }}"
                    class="kp-btn kp-btn-light"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M19 12H5M12 19l-7-7 7-7"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                    <span>Back to Components</span>
                </a>
            </div>
        </div>


        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}
        @if ($errors->any())
            <div class="kp-alert kp-alert-danger">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 9v4M12 17h.01M10.3 3.7 2.4 17a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.7a2 2 0 0 0-3.4 0Z"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-alert-content">
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif


        {{-- ================================================================
             MAIN FORM
        ================================================================= --}}
        <form
            method="POST"
            action="{{ route('salary-components.store') }}"
            id="salaryComponentForm"
        >
            @csrf

            <div class="kp-form-layout">

                {{-- ========================================================
                     MAIN COLUMN
                ========================================================= --}}
                <div class="kp-main-column">

                    {{-- ====================================================
                         BASIC INFORMATION
                    ===================================================== --}}
                    <div class="kp-card kp-form-card">

                        <div class="kp-card-header">
                            <div class="kp-section-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5ZM8 7h8M8 11h8M8 15h5"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </div>

                            <div>
                                <div class="kp-card-title">
                                    Basic Information
                                </div>

                                <div class="kp-card-description">
                                    Identify the salary component and define
                                    its payroll category.
                                </div>
                            </div>
                        </div>


                        <div class="kp-form-grid">

                            {{-- Name --}}
                            <div class="kp-field kp-field-span-2">
                                <label for="name">
                                    Component Name
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    id="name"
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    maxlength="255"
                                    required
                                    autofocus
                                    placeholder="e.g. House Allowance"
                                >

                                @error('name')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-help-text">
                                    Use a clear payroll name that employees
                                    and administrators will understand.
                                </div>
                            </div>


                            {{-- Code --}}
                            <div class="kp-field">
                                <label for="code">
                                    Component Code
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    id="code"
                                    type="text"
                                    name="code"
                                    value="{{ old('code') }}"
                                    maxlength="50"
                                    required
                                    placeholder="e.g. HOUSE"
                                >

                                @error('code')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-help-text">
                                    Unique internal code used by payroll
                                    calculations and reports.
                                </div>
                            </div>


                            {{-- Type --}}
                            <div class="kp-field">
                                <label for="type">
                                    Component Type
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="type"
                                    name="type"
                                    required
                                >
                                    <option value="">
                                        Select type
                                    </option>

                                    <option
                                        value="earning"
                                        @selected(old('type') === 'earning')
                                    >
                                        Earning
                                    </option>

                                    <option
                                        value="deduction"
                                        @selected(old('type') === 'deduction')
                                    >
                                        Deduction
                                    </option>

                                    <option
                                        value="employer"
                                        @selected(old('type') === 'employer')
                                    >
                                        Employer Contribution
                                    </option>
                                </select>

                                @error('type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-help-text">
                                    Determines where the component appears in
                                    payroll.
                                </div>
                            </div>


                            {{-- Description --}}
                            <div class="kp-field kp-field-span-2">
                                <label for="description">
                                    Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Describe how this component is used..."
                                >{{ old('description') }}</textarea>

                                @error('description')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                         CALCULATION
                    ===================================================== --}}
                    <div class="kp-card kp-form-card">

                        <div class="kp-card-header">
                            <div class="kp-section-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M6 3h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2ZM8 7h8M8 11h2M14 11h2M8 15h2M14 15h2M8 19h8"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </div>

                            <div>
                                <div class="kp-card-title">
                                    Calculation Settings
                                </div>

                                <div class="kp-card-description">
                                    Configure how the default value is
                                    interpreted during payroll calculation.
                                </div>
                            </div>
                        </div>


                        <div class="kp-form-grid">

                            {{-- Calculation Type --}}
                            <div class="kp-field">
                                <label for="calculation_type">
                                    Calculation Type
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="calculation_type"
                                    name="calculation_type"
                                    required
                                    onchange="updateValueHint()"
                                >
                                    <option value="">
                                        Select calculation
                                    </option>

                                    <option
                                        value="fixed"
                                        @selected(old('calculation_type') === 'fixed')
                                    >
                                        Fixed Amount
                                    </option>

                                    <option
                                        value="percentage"
                                        @selected(old('calculation_type') === 'percentage')
                                    >
                                        Percentage
                                    </option>

                                    <option
                                        value="percentage_of_basic"
                                        @selected(old('calculation_type') === 'percentage_of_basic')
                                    >
                                        Percentage of Basic Salary
                                    </option>
                                </select>

                                @error('calculation_type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>


                            {{-- Default Value --}}
                            <div class="kp-field">
                                <label for="default_value">
                                    Default Value
                                    <span class="kp-required">*</span>
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        id="default_value"
                                        type="number"
                                        name="default_value"
                                        value="{{ old('default_value', '0.00') }}"
                                        min="0"
                                        step="0.01"
                                        required
                                        placeholder="0.00"
                                    >

                                    <span id="valueSuffix">
                                        KES
                                    </span>
                                </div>

                                @error('default_value')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div
                                    id="valueHint"
                                    class="kp-help-text"
                                >
                                    Fixed amount in Kenya Shillings.
                                </div>
                            </div>


                            {{-- Minimum --}}
                            <div class="kp-field">
                                <label for="minimum_value">
                                    Minimum Value
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        id="minimum_value"
                                        type="number"
                                        name="minimum_value"
                                        value="{{ old('minimum_value') }}"
                                        min="0"
                                        step="0.01"
                                        placeholder="Optional"
                                    >

                                    <span id="minimumSuffix">
                                        KES
                                    </span>
                                </div>

                                @error('minimum_value')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-help-text">
                                    Optional lower limit for calculated
                                    amounts.
                                </div>
                            </div>


                            {{-- Maximum --}}
                            <div class="kp-field">
                                <label for="maximum_value">
                                    Maximum Value
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        id="maximum_value"
                                        type="number"
                                        name="maximum_value"
                                        value="{{ old('maximum_value') }}"
                                        min="0"
                                        step="0.01"
                                        placeholder="Optional"
                                    >

                                    <span id="maximumSuffix">
                                        KES
                                    </span>
                                </div>

                                @error('maximum_value')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-help-text">
                                    Optional upper limit for calculated
                                    amounts.
                                </div>
                            </div>


                            {{-- Sort Order --}}
                            <div class="kp-field">
                                <label for="sort_order">
                                    Display Order
                                </label>

                                <input
                                    id="sort_order"
                                    type="number"
                                    name="sort_order"
                                    value="{{ old('sort_order', 0) }}"
                                    min="0"
                                    step="1"
                                    placeholder="0"
                                >

                                @error('sort_order')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-help-text">
                                    Lower numbers appear earlier in salary
                                    component lists.
                                </div>
                            </div>

                        </div>


                        {{-- Calculation explanation --}}
                        <div class="kp-calculation-info">

                            <div class="kp-calculation-info-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    />

                                    <path
                                        d="M12 10v6M12 7h.01"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </div>

                            <div>
                                <strong>Calculation examples</strong>

                                <ul>
                                    <li>
                                        <strong>Fixed:</strong>
                                        KES 15,000 means KES 15,000 is used
                                        directly.
                                    </li>

                                    <li>
                                        <strong>Percentage:</strong>
                                        10% is calculated against the payroll
                                        base determined by the salary
                                        structure.
                                    </li>

                                    <li>
                                        <strong>Percentage of Basic:</strong>
                                        15% is calculated directly from the
                                        employee's basic salary.
                                    </li>
                                </ul>
                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                         PAYROLL FLAGS
                    ===================================================== --}}
                    <div class="kp-card kp-form-card">

                        <div class="kp-card-header">
                            <div class="kp-section-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M5 21V4m0 0c4-3 6 3 10 0s5 0 5 0v10s-1-3-5 0-6-3-10 0"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </div>

                            <div>
                                <div class="kp-card-title">
                                    Payroll Treatment
                                </div>

                                <div class="kp-card-description">
                                    Define how this component should be treated
                                    for tax, pension and statutory payroll
                                    calculations.
                                </div>
                            </div>
                        </div>


                        <div class="kp-option-grid">

                            {{-- Taxable --}}
                            <label class="kp-option-card">

                                <input
                                    type="checkbox"
                                    name="taxable"
                                    value="1"
                                    @checked(old('taxable'))
                                >

                                <span class="kp-option-check">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="m5 12 4 4L19 6"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>

                                <span class="kp-option-content">
                                    <span class="kp-option-title">
                                        Taxable
                                    </span>

                                    <span class="kp-option-description">
                                        Include this component when determining
                                        taxable pay for PAYE.
                                    </span>
                                </span>

                            </label>


                            {{-- Pensionable --}}
                            <label class="kp-option-card">

                                <input
                                    type="checkbox"
                                    name="pensionable"
                                    value="1"
                                    @checked(old('pensionable'))
                                >

                                <span class="kp-option-check">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="m5 12 4 4L19 6"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>

                                <span class="kp-option-content">
                                    <span class="kp-option-title">
                                        Pensionable
                                    </span>

                                    <span class="kp-option-description">
                                        Include this component in pensionable
                                        earnings where applicable.
                                    </span>
                                </span>

                            </label>


                            {{-- Statutory --}}
                            <label class="kp-option-card">

                                <input
                                    type="checkbox"
                                    name="statutory"
                                    value="1"
                                    @checked(old('statutory'))
                                >

                                <span class="kp-option-check">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="m5 12 4 4L19 6"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>

                                <span class="kp-option-content">
                                    <span class="kp-option-title">
                                        Statutory
                                    </span>

                                    <span class="kp-option-description">
                                        Mark this as a government or legally
                                        required payroll component.
                                    </span>
                                </span>

                            </label>


                            {{-- Recurring --}}
                            <label class="kp-option-card">

                                <input
                                    type="checkbox"
                                    name="recurring"
                                    value="1"
                                    @checked(old('recurring', true))
                                >

                                <span class="kp-option-check">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="m5 12 4 4L19 6"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>

                                <span class="kp-option-content">
                                    <span class="kp-option-title">
                                        Recurring
                                    </span>

                                    <span class="kp-option-description">
                                        Automatically include this component
                                        whenever the employee's salary is
                                        processed.
                                    </span>
                                </span>

                            </label>

                        </div>

                    </div>

                </div>


                {{-- ========================================================
                     SIDEBAR
                ========================================================= --}}
                <aside class="kp-sidebar-column">

                    {{-- Status --}}
                    <div class="kp-card kp-sidebar-card">

                        <div class="kp-sidebar-heading">
                            Component Status
                        </div>

                        <div class="kp-status-options">

                            <label class="kp-status-option">

                                <input
                                    type="radio"
                                    name="status"
                                    value="active"
                                    @checked(old('status', 'active') === 'active')
                                >

                                <span class="kp-radio"></span>

                                <span>
                                    <strong>Active</strong>
                                    <small>
                                        Available for salary structures and
                                        payroll.
                                    </small>
                                </span>

                            </label>


                            <label class="kp-status-option">

                                <input
                                    type="radio"
                                    name="status"
                                    value="inactive"
                                    @checked(old('status') === 'inactive')
                                >

                                <span class="kp-radio"></span>

                                <span>
                                    <strong>Inactive</strong>
                                    <small>
                                        Retained for historical purposes but
                                        unavailable for new assignments.
                                    </small>
                                </span>

                            </label>

                        </div>

                    </div>


                    {{-- Guidelines --}}
                    <div class="kp-card kp-sidebar-card">

                        <div class="kp-sidebar-heading">
                            Configuration Guide
                        </div>

                        <div class="kp-guide-list">

                            <div class="kp-guide-item">
                                <div class="kp-guide-number">1</div>

                                <div>
                                    <strong>Name & Code</strong>

                                    <p>
                                        Use consistent names and unique short
                                        codes such as BASIC, HOUSE or NSSF.
                                    </p>
                                </div>
                            </div>


                            <div class="kp-guide-item">
                                <div class="kp-guide-number">2</div>

                                <div>
                                    <strong>Calculation</strong>

                                    <p>
                                        Choose whether the component is fixed
                                        or calculated using a percentage.
                                    </p>
                                </div>
                            </div>


                            <div class="kp-guide-item">
                                <div class="kp-guide-number">3</div>

                                <div>
                                    <strong>Payroll Treatment</strong>

                                    <p>
                                        Mark taxable, pensionable and statutory
                                        treatment correctly.
                                    </p>
                                </div>
                            </div>


                            <div class="kp-guide-item">
                                <div class="kp-guide-number">4</div>

                                <div>
                                    <strong>Salary Structures</strong>

                                    <p>
                                        After creation, the component can be
                                        assigned to one or more salary
                                        structures.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>


                    {{-- Important --}}
                    <div class="kp-card kp-notice-card">

                        <div class="kp-notice-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />

                                <path
                                    d="M12 10v6M12 7h.01"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong>Payroll configuration</strong>

                            <p>
                                Kenyan statutory rules such as PAYE, NSSF and
                                SHA should be calculated by the payroll engine
                                using the applicable rates and rules for the
                                payroll period.
                            </p>
                        </div>

                    </div>

                </aside>

            </div>


            {{-- ================================================================
                 FORM ACTIONS
            ================================================================= --}}
            <div class="kp-form-actions">

                <a
                    href="{{ route('salary-components.index') }}"
                    class="kp-btn kp-btn-light"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="kp-btn kp-btn-primary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M5 4h11l3 3v13H5V4ZM8 4v5h8V4M8 20v-6h8v6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linejoin="round"
                        />
                    </svg>

                    <span>Create Salary Component</span>
                </button>

            </div>

        </form>

    </div>


    {{-- ====================================================================
         STYLES
    ===================================================================== --}}
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #083544;
            --kp-primary-light: #e8f1f4;
            --kp-border: #dce5e8;
            --kp-text: #18343d;
            --kp-muted: #6b7d84;
            --kp-white: #ffffff;
            --kp-success: #16734b;
            --kp-danger: #b42318;
        }

        .kp-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 18px 20px 30px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 16px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
        }

        .kp-breadcrumb a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #a4b2b7;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-page-actions {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition:
                background .15s ease,
                border-color .15s ease,
                box-shadow .15s ease,
                transform .15s ease;
        }

        .kp-btn svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 3px 8px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            background: var(--kp-primary-light);
            border-color: #bfd0d6;
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
            padding: 12px 14px;
            border: 1px solid #efc4c1;
            border-radius: 8px;
            color: #8c1d16;
            background: #fff1f0;
            font-size: 16px;
        }

        .kp-alert-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 29px;
            width: 29px;
            height: 29px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .8);
        }

        .kp-alert-icon svg {
            width: 17px;
            height: 17px;
        }

        .kp-alert-content {
            flex: 1;
        }

        .kp-alert-content strong {
            font-weight: 800;
        }

        .kp-alert-content ul {
            margin: 5px 0 0;
            padding-left: 20px;
        }

        .kp-alert-content li {
            margin-bottom: 2px;
        }

        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 15px;
            align-items: start;
        }

        .kp-main-column {
            display: flex;
            flex-direction: column;
            gap: 15px;
            min-width: 0;
        }

        .kp-sidebar-column {
            display: flex;
            flex-direction: column;
            gap: 15px;
            min-width: 0;
        }

        .kp-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            box-shadow:
                0 2px 6px rgba(20, 46, 55, .045),
                4px 4px 0 rgba(13, 65, 84, .035);
        }

        .kp-form-card {
            padding: 17px;
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 17px;
            padding-bottom: 13px;
            border-bottom: 1px solid #edf1f2;
        }

        .kp-section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 39px;
            width: 39px;
            height: 39px;
            color: var(--kp-primary);
            background: var(--kp-primary-light);
            border: 1px solid #d2e1e5;
            border-radius: 8px;
        }

        .kp-section-icon svg {
            width: 19px;
            height: 19px;
        }

        .kp-card-title {
            color: var(--kp-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-description {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.4;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field-span-2 {
            grid-column: span 2;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #38535d;
            font-size: 16px;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-field input,
        .kp-field select,
        .kp-field textarea {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 10px 11px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbd8dc;
            border-radius: 6px;
            outline: none;
            font-family: inherit;
            font-size: 16px;
            line-height: 1.4;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .kp-field input,
        .kp-field select {
            height: 43px;
        }

        .kp-field textarea {
            min-height: 105px;
            resize: vertical;
        }

        .kp-field input:focus,
        .kp-field select:focus,
        .kp-field textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-field input::placeholder,
        .kp-field textarea::placeholder {
            color: #9aa8ad;
        }

        .kp-help-text {
            margin-top: 5px;
            color: #7b8c92;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-field-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-input-suffix {
            position: relative;
        }

        .kp-input-suffix input {
            padding-right: 58px;
        }

        .kp-input-suffix span {
            position: absolute;
            top: 1px;
            right: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 51px;
            height: 41px;
            color: #687d85;
            background: #f4f7f8;
            border-left: 1px solid #d5e0e3;
            border-radius: 0 5px 5px 0;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-calculation-info {
            display: flex;
            gap: 11px;
            margin-top: 17px;
            padding: 12px 13px;
            color: #365560;
            background: #f3f8fa;
            border: 1px solid #d7e7eb;
            border-radius: 7px;
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-calculation-info-icon {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            flex: 0 0 23px;
            color: var(--kp-primary);
        }

        .kp-calculation-info-icon svg {
            width: 19px;
            height: 19px;
        }

        .kp-calculation-info strong {
            color: var(--kp-primary);
        }

        .kp-calculation-info ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .kp-calculation-info li {
            margin-bottom: 3px;
        }

        .kp-option-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .kp-option-card {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px;
            border: 1px solid #d8e2e5;
            border-radius: 8px;
            background: #fbfcfc;
            cursor: pointer;
            transition:
                border-color .15s ease,
                background .15s ease,
                box-shadow .15s ease;
        }

        .kp-option-card:hover {
            background: #f7fafb;
            border-color: #b8cdd3;
        }

        .kp-option-card input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        .kp-option-check {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 21px;
            width: 21px;
            height: 21px;
            margin-top: 1px;
            color: transparent;
            background: #fff;
            border: 1px solid #bac9ce;
            border-radius: 5px;
            transition:
                background .15s ease,
                border-color .15s ease;
        }

        .kp-option-check svg {
            width: 14px;
            height: 14px;
        }

        .kp-option-card:has(input:checked) {
            background: #f0f7f9;
            border-color: #a7c5ce;
            box-shadow: inset 3px 0 0 var(--kp-primary);
        }

        .kp-option-card:has(input:checked) .kp-option-check {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-option-content {
            display: block;
        }

        .kp-option-title {
            display: block;
            color: #24444e;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-option-description {
            display: block;
            margin-top: 3px;
            color: #7b8d93;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-sidebar-card {
            padding: 15px;
        }

        .kp-sidebar-heading {
            margin-bottom: 12px;
            padding-bottom: 9px;
            color: var(--kp-primary);
            border-bottom: 1px solid #edf1f2;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-status-options {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .kp-status-option {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 10px;
            border: 1px solid #dce5e8;
            border-radius: 7px;
            cursor: pointer;
        }

        .kp-status-option:hover {
            background: #fafcfc;
        }

        .kp-status-option input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .kp-radio {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 19px;
            width: 19px;
            height: 19px;
            margin-top: 1px;
            border: 2px solid #aebfc4;
            border-radius: 50%;
        }

        .kp-status-option input:checked + .kp-radio {
            border-color: var(--kp-primary);
        }

        .kp-status-option input:checked + .kp-radio::after {
            width: 9px;
            height: 9px;
            content: "";
            background: var(--kp-primary);
            border-radius: 50%;
        }

        .kp-status-option strong {
            display: block;
            color: #284953;
            font-size: 16px;
        }

        .kp-status-option small {
            display: block;
            margin-top: 3px;
            color: #7b8c92;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-guide-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .kp-guide-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .kp-guide-number {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 25px;
            width: 25px;
            height: 25px;
            color: #fff;
            background: var(--kp-primary);
            border-radius: 50%;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-guide-item strong {
            display: block;
            color: #2b4b55;
            font-size: 15px;
        }

        .kp-guide-item p {
            margin: 2px 0 0;
            color: #7b8d93;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-notice-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px;
            color: #526970;
            background: #f7fafb;
        }

        .kp-notice-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 26px;
            color: var(--kp-primary);
        }

        .kp-notice-icon svg {
            width: 19px;
            height: 19px;
        }

        .kp-notice-card strong {
            display: block;
            color: var(--kp-primary);
            font-size: 15px;
        }

        .kp-notice-card p {
            margin: 4px 0 0;
            color: #71848b;
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 9px;
            margin-top: 15px;
            padding: 13px 0 0;
            border-top: 1px solid var(--kp-border);
        }


        /* ================================================================
           RESPONSIVE
        ================================================================= */

        @media (max-width: 1150px) {
            .kp-form-layout {
                grid-template-columns: minmax(0, 1fr) 275px;
            }

            .kp-option-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .kp-form-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-column {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
            }

            .kp-notice-card {
                grid-column: span 2;
            }
        }

        @media (max-width: 700px) {
            .kp-page {
                padding: 14px 12px 25px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-page-actions,
            .kp-page-actions .kp-btn {
                width: 100%;
            }

            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-field-span-2 {
                grid-column: auto;
            }

            .kp-sidebar-column {
                display: flex;
            }

            .kp-notice-card {
                grid-column: auto;
            }

            .kp-form-actions {
                justify-content: stretch;
                flex-direction: column-reverse;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }
        }
    </style>


    {{-- ====================================================================
         CALCULATION TYPE HELPER
    ===================================================================== --}}
    <script>
        function updateValueHint() {
            const calculationType = document.getElementById('calculation_type');
            const suffix = document.getElementById('valueSuffix');
            const minimumSuffix = document.getElementById('minimumSuffix');
            const maximumSuffix = document.getElementById('maximumSuffix');
            const hint = document.getElementById('valueHint');

            if (!calculationType) {
                return;
            }

            const value = calculationType.value;

            if (value === 'percentage' || value === 'percentage_of_basic') {
                suffix.textContent = '%';
                minimumSuffix.textContent = '%';
                maximumSuffix.textContent = '%';

                if (value === 'percentage_of_basic') {
                    hint.textContent =
                        'Percentage applied directly to the employee\\'s basic salary.';
                } else {
                    hint.textContent =
                        'Percentage applied against the payroll calculation base.';
                }
            } else {
                suffix.textContent = 'KES';
                minimumSuffix.textContent = 'KES';
                maximumSuffix.textContent = 'KES';

                hint.textContent =
                    'Fixed amount in Kenya Shillings.';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateValueHint();
        });
    </script>

</x-app-layout>