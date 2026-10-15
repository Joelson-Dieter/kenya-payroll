<x-app-layout title="Create Payroll Adjustment">
    <div class="kp-adjustment-create-page">
    {{-- ================================================================
        PAGE HEADER
    ================================================================= --}}
    <div class="kp-page-header">
        <div class="kp-header-copy">
            <div class="kp-breadcrumb">
                <a href="{{ route('payroll-adjustments.index') }}">
                    Payroll Adjustments
                </a>
                <span>/</span>
                <strong>Create</strong>
            </div>

            <div class="kp-title-row">
                <div class="kp-title-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </div>

                <div>
                    <h1>Create Payroll Adjustment</h1>
                    <p>
                        Define an allowance, benefit or deduction that can
                        be used in employee payroll calculations.
                    </p>
                </div>
            </div>
        </div>

        <div class="kp-header-actions">
            <a
                href="{{ route('payroll-adjustments.index') }}"
                class="kp-secondary-button"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19 12H5"/>
                    <path d="m12 19-7-7 7-7"/>
                </svg>

                Back to Adjustments
            </a>
        </div>
    </div>

    {{-- ================================================================
        VALIDATION SUMMARY
    ================================================================= --}}
    @if($errors->any())
        <div class="kp-alert kp-alert-error">
            <div class="kp-alert-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v5M12 17h.01"/>
                </svg>
            </div>

            <div class="kp-alert-content">
                <strong>Please correct the following errors</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ================================================================
        FORM
    ================================================================= --}}
    <form
        method="POST"
        action="{{ route('payroll-adjustments.store') }}"
        class="kp-adjustment-form"
    >
        @csrf

        <div class="kp-form-layout">

            {{-- ========================================================
                LEFT / MAIN FORM
            ========================================================= --}}
            <div class="kp-main-column">

                {{-- ----------------------------------------------------
                    BASIC INFORMATION
                ----------------------------------------------------- --}}
                <section class="kp-form-card">

                    <div class="kp-card-topline"></div>

                    <div class="kp-card-header">
                        <div class="kp-section-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 5h16v14H4z"/>
                                <path d="M8 9h8M8 13h5"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                ADJUSTMENT DEFINITION
                            </span>

                            <h2>Basic Information</h2>

                            <p>
                                Identify the payroll adjustment and
                                determine whether it is an allowance,
                                benefit or deduction.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-form-grid kp-form-grid-2">

                            <div class="kp-field">
                                <label for="name">
                                    Adjustment Name
                                    <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. House Allowance"
                                    maxlength="255"
                                    required
                                    autofocus
                                >

                                @error('name')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-field-help">
                                    Use a clear name employees and payroll
                                    administrators will recognize.
                                </div>
                            </div>

                            <div class="kp-field">
                                <label for="code">
                                    Adjustment Code
                                    <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="code"
                                    name="code"
                                    value="{{ old('code') }}"
                                    placeholder="e.g. HOUSE"
                                    maxlength="50"
                                    required
                                    style="text-transform: uppercase;"
                                >

                                @error('code')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-field-help">
                                    Use a short unique code such as
                                    HOUSE, MEDICAL or LOAN.
                                </div>
                            </div>

                            <div class="kp-field">
                                <label for="adjustment_type">
                                    Adjustment Type
                                    <span>*</span>
                                </label>

                                <select
                                    id="adjustment_type"
                                    name="adjustment_type"
                                    required
                                >
                                    <option value="">
                                        Select adjustment type
                                    </option>

                                    <option
                                        value="allowance"
                                        @selected(old('adjustment_type') === 'allowance')
                                    >
                                        Allowance
                                    </option>

                                    <option
                                        value="benefit"
                                        @selected(old('adjustment_type') === 'benefit')
                                    >
                                        Benefit
                                    </option>

                                    <option
                                        value="deduction"
                                        @selected(old('adjustment_type') === 'deduction')
                                    >
                                        Deduction
                                    </option>
                                </select>

                                @error('adjustment_type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="kp-field">
                                <label for="status">
                                    Status
                                    <span>*</span>
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    required
                                >
                                    <option
                                        value="active"
                                        @selected(old('status', 'active') === 'active')
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="inactive"
                                        @selected(old('status') === 'inactive')
                                    >
                                        Inactive
                                    </option>
                                </select>

                                @error('status')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="kp-field kp-field-full">
                                <label for="description">
                                    Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Describe what this adjustment represents and when it should be applied..."
                                >{{ old('description') }}</textarea>

                                @error('description')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                {{-- ----------------------------------------------------
                    CALCULATION
                ----------------------------------------------------- --}}
                <section class="kp-form-card">

                    <div class="kp-card-topline kp-topline-calculation"></div>

                    <div class="kp-card-header">
                        <div class="kp-section-icon kp-icon-calculation">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 3h12v18H6z"/>
                                <path d="M9 7h6M9 11h2M13 11h2M9 15h2M13 15h2M9 19h6"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                PAYROLL CALCULATION
                            </span>

                            <h2>Calculation Rules</h2>

                            <p>
                                Define how the payroll engine should
                                calculate the adjustment amount.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-calculation-options">

                            <label class="kp-choice-card">
                                <input
                                    type="radio"
                                    name="calculation_type"
                                    value="fixed"
                                    @checked(old('calculation_type', 'fixed') === 'fixed')
                                >

                                <span class="kp-choice-content">
                                    <span class="kp-choice-icon">
                                        KES
                                    </span>

                                    <span>
                                        <strong>Fixed Amount</strong>
                                        <small>
                                            Use a specific monetary amount.
                                        </small>
                                    </span>
                                </span>
                            </label>

                            <label class="kp-choice-card">
                                <input
                                    type="radio"
                                    name="calculation_type"
                                    value="percentage"
                                    @checked(old('calculation_type') === 'percentage')
                                >

                                <span class="kp-choice-content">
                                    <span class="kp-choice-icon">
                                        %
                                    </span>

                                    <span>
                                        <strong>Percentage</strong>
                                        <small>
                                            Calculate against the supplied
                                            payroll calculation base.
                                        </small>
                                    </span>
                                </span>
                            </label>

                            <label class="kp-choice-card">
                                <input
                                    type="radio"
                                    name="calculation_type"
                                    value="percentage_of_basic"
                                    @checked(old('calculation_type') === 'percentage_of_basic')
                                >

                                <span class="kp-choice-content">
                                    <span class="kp-choice-icon">
                                        B%
                                    </span>

                                    <span>
                                        <strong>Percentage of Basic</strong>
                                        <small>
                                            Calculate directly from the
                                            employee's basic salary.
                                        </small>
                                    </span>
                                </span>
                            </label>

                        </div>

                        @error('calculation_type')
                            <div class="kp-field-error kp-calculation-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="kp-form-grid kp-form-grid-3 kp-calculation-fields">

                            <div class="kp-field">
                                <label for="default_value">
                                    Default Value
                                    <span>*</span>
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        type="number"
                                        id="default_value"
                                        name="default_value"
                                        value="{{ old('default_value', '0') }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        required
                                    >

                                    <span
                                        id="default-value-suffix"
                                        class="kp-input-suffix-label"
                                    >
                                        KES
                                    </span>
                                </div>

                                @error('default_value')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="kp-field">
                                <label for="minimum_value">
                                    Minimum Value
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        type="number"
                                        id="minimum_value"
                                        name="minimum_value"
                                        value="{{ old('minimum_value') }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        placeholder="Optional"
                                    >

                                    <span
                                        id="minimum-value-suffix"
                                        class="kp-input-suffix-label"
                                    >
                                        KES
                                    </span>
                                </div>

                                @error('minimum_value')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="kp-field">
                                <label for="maximum_value">
                                    Maximum Value
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        type="number"
                                        id="maximum_value"
                                        name="maximum_value"
                                        value="{{ old('maximum_value') }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        placeholder="Optional"
                                    >

                                    <span
                                        id="maximum-value-suffix"
                                        class="kp-input-suffix-label"
                                    >
                                        KES
                                    </span>
                                </div>

                                @error('maximum_value')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                        <div class="kp-calculation-note">
                            <div class="kp-note-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 10v6M12 7h.01"/>
                                </svg>
                            </div>

                            <div>
                                <strong>Calculation guidance</strong>

                                <p id="calculation-guidance">
                                    A fixed amount applies the configured
                                    monetary value directly.
                                </p>
                            </div>
                        </div>

                    </div>
                </section>

                {{-- ----------------------------------------------------
                    PAYROLL TREATMENT
                ----------------------------------------------------- --}}
                <section class="kp-form-card">

                    <div class="kp-card-topline kp-topline-treatment"></div>

                    <div class="kp-card-header">
                        <div class="kp-section-icon kp-icon-treatment">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16"/>
                                <circle cx="8" cy="6" r="2"/>
                                <circle cx="15" cy="12" r="2"/>
                                <circle cx="10" cy="18" r="2"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                PAYROLL TREATMENT
                            </span>

                            <h2>Tax &amp; Payroll Treatment</h2>

                            <p>
                                Configure how this adjustment should be
                                treated by future payroll calculations.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-treatment-grid">

                            <label class="kp-toggle-card">
                                <input
                                    type="checkbox"
                                    name="taxable"
                                    value="1"
                                    @checked(old('taxable', false))
                                >

                                <span class="kp-toggle-visual">
                                    <span class="kp-toggle-switch"></span>
                                </span>

                                <span class="kp-toggle-copy">
                                    <strong>Taxable</strong>
                                    <small>
                                        Include this adjustment when
                                        determining taxable pay.
                                    </small>
                                </span>
                            </label>

                            <label class="kp-toggle-card">
                                <input
                                    type="checkbox"
                                    name="pensionable"
                                    value="1"
                                    @checked(old('pensionable', false))
                                >

                                <span class="kp-toggle-visual">
                                    <span class="kp-toggle-switch"></span>
                                </span>

                                <span class="kp-toggle-copy">
                                    <strong>Pensionable</strong>
                                    <small>
                                        Treat this amount as pensionable
                                        where applicable.
                                    </small>
                                </span>
                            </label>

                            <label class="kp-toggle-card">
                                <input
                                    type="checkbox"
                                    name="statutory"
                                    value="1"
                                    @checked(old('statutory', false))
                                >

                                <span class="kp-toggle-visual">
                                    <span class="kp-toggle-switch"></span>
                                </span>

                                <span class="kp-toggle-copy">
                                    <strong>Statutory</strong>
                                    <small>
                                        Mark this as a statutory payroll
                                        definition.
                                    </small>
                                </span>
                            </label>

                            <label class="kp-toggle-card">
                                <input
                                    type="checkbox"
                                    name="recurring"
                                    value="1"
                                    @checked(old('recurring', true))
                                >

                                <span class="kp-toggle-visual">
                                    <span class="kp-toggle-switch"></span>
                                </span>

                                <span class="kp-toggle-copy">
                                    <strong>Recurring</strong>
                                    <small>
                                        Apply repeatedly rather than as a
                                        one-off adjustment.
                                    </small>
                                </span>
                            </label>

                        </div>

                        @foreach([
                            'taxable' => 'Taxable',
                            'pensionable' => 'Pensionable',
                            'statutory' => 'Statutory',
                            'recurring' => 'Recurring',
                        ] as $field => $label)
                            @error($field)
                                <div class="kp-field-error kp-toggle-error">
                                    {{ $message }}
                                </div>
                            @enderror
                        @endforeach

                    </div>
                </section>

                {{-- ----------------------------------------------------
                    EFFECTIVE PERIOD
                ----------------------------------------------------- --}}
                <section class="kp-form-card">

                    <div class="kp-card-topline kp-topline-period"></div>

                    <div class="kp-card-header">
                        <div class="kp-section-icon kp-icon-period">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path d="M8 2v4M16 2v4M3 9h18"/>
                                <path d="M8 13h3M13 13h3M8 17h3"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                EFFECTIVE PERIOD
                            </span>

                            <h2>Validity &amp; Ordering</h2>

                            <p>
                                Control when the adjustment becomes
                                available and how it is ordered.
                            </p>
                        </div>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-form-grid kp-form-grid-3">

                            <div class="kp-field">
                                <label for="effective_from">
                                    Effective From
                                </label>

                                <input
                                    type="date"
                                    id="effective_from"
                                    name="effective_from"
                                    value="{{ old('effective_from') }}"
                                >

                                @error('effective_from')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-field-help">
                                    Leave blank if no start date is required.
                                </div>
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
                                >

                                @error('effective_to')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-field-help">
                                    Leave blank for an open-ended adjustment.
                                </div>
                            </div>

                            <div class="kp-field">
                                <label for="sort_order">
                                    Display Order
                                </label>

                                <input
                                    type="number"
                                    id="sort_order"
                                    name="sort_order"
                                    value="{{ old('sort_order', 0) }}"
                                    min="0"
                                    max="4294967295"
                                    step="1"
                                >

                                @error('sort_order')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="kp-field-help">
                                    Lower numbers appear first.
                                </div>
                            </div>

                        </div>

                    </div>
                </section>

            </div>

            {{-- ========================================================
                RIGHT SIDEBAR
            ========================================================= --}}
            <aside class="kp-side-column">

                {{-- Summary --}}
                <div class="kp-summary-card">

                    <div class="kp-summary-header">
                        <div class="kp-summary-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 5h16v14H4z"/>
                                <path d="M8 9h8M8 13h6M8 17h4"/>
                            </svg>
                        </div>

                        <div>
                            <span>CONFIGURATION</span>
                            <h3>Adjustment Summary</h3>
                        </div>
                    </div>

                    <div class="kp-summary-body">

                        <div class="kp-summary-row">
                            <span>Type</span>
                            <strong id="summary-type">
                                Not selected
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Calculation</span>
                            <strong id="summary-calculation">
                                Fixed Amount
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Default</span>
                            <strong id="summary-value">
                                KES 0.00
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Taxable</span>
                            <strong id="summary-taxable">
                                No
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Recurring</span>
                            <strong id="summary-recurring">
                                Yes
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Status</span>
                            <strong id="summary-status">
                                Active
                            </strong>
                        </div>

                    </div>
                </div>

                {{-- Guidance --}}
                <div class="kp-guidance-card">

                    <div class="kp-guidance-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 18h6"/>
                            <path d="M10 22h4"/>
                            <path d="M8.5 14.5C7.5 13.6 7 12.3 7 11a5 5 0 0 1 10 0c0 1.3-.5 2.6-1.5 3.5-.7.6-1.1 1.4-1.2 2.5h-4.6c-.1-1.1-.5-1.9-1.2-2.5Z"/>
                        </svg>
                    </div>

                    <h3>Configuration guidance</h3>

                    <ul>
                        <li>
                            Use unique codes for every adjustment.
                        </li>
                        <li>
                            Use <strong>Percentage of Basic</strong> when
                            the calculation should follow basic salary.
                        </li>
                        <li>
                            Set minimum and maximum values when the amount
                            must be capped.
                        </li>
                        <li>
                            Deactivate old definitions instead of deleting
                            them once payroll history depends on them.
                        </li>
                        <li>
                            Statutory calculations will be handled by the
                            payroll calculation engine.
                        </li>
                    </ul>
                </div>

                {{-- Actions --}}
                <div class="kp-action-card">

                    <button
                        type="submit"
                        class="kp-save-button"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 4h12l3 3v13H5z"/>
                            <path d="M8 4v6h8V4"/>
                            <path d="M8 20v-6h8v6"/>
                        </svg>

                        Create Adjustment
                    </button>

                    <a
                        href="{{ route('payroll-adjustments.index') }}"
                        class="kp-cancel-button"
                    >
                        Cancel
                    </a>

                    <div class="kp-action-note">
                        You can edit this configuration later without
                        changing historical payroll records.
                    </div>
                </div>

            </aside>

        </div>
    </form>
</div>

<style>
    .kp-adjustment-create-page {
        --kp-theme: #0d4154;
        --kp-theme-dark: #083344;
        --kp-theme-mid: #175b70;
        --kp-theme-light: #edf6f8;
        --kp-border: #dce7eb;
        --kp-border-dark: #cbd9de;
        --kp-text: #18343f;
        --kp-muted: #6d8088;
        --kp-bg: #f4f7f8;

        width: 100%;
        max-width: none;
        margin: 0;
        padding: 12px 16px 34px;
        color: var(--kp-text);
        font-size: 16px;
        line-height: 1.5;
    }

    .kp-adjustment-create-page *,
    .kp-adjustment-create-page *::before,
    .kp-adjustment-create-page *::after {
        box-sizing: border-box;
    }

    /* ================================================================
       HEADER
    ================================================================= */

    .kp-page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 20px;
    }

    .kp-header-copy {
        min-width: 0;
    }

    .kp-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: #758990;
        font-size: 13px;
    }

    .kp-breadcrumb a {
        color: var(--kp-theme);
        font-weight: 700;
        text-decoration: none;
    }

    .kp-breadcrumb a:hover {
        text-decoration: underline;
    }

    .kp-breadcrumb strong {
        color: #566d76;
        font-weight: 700;
    }

    .kp-title-row {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .kp-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border: 1px solid #cbdfe5;
        border-radius: 12px;
        color: #fff;
        background: linear-gradient(
            145deg,
            var(--kp-theme),
            var(--kp-theme-mid)
        );
        box-shadow:
            0 3px 0 rgba(13, 65, 84, .12),
            0 8px 18px rgba(13, 65, 84, .13);
    }

    .kp-title-icon svg {
        width: 23px;
        height: 23px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
    }

    .kp-page-header h1 {
        margin: 0;
        color: var(--kp-theme-dark);
        font-size: 26px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.35px;
    }

    .kp-page-header p {
        margin: 5px 0 0;
        color: var(--kp-muted);
        font-size: 16px;
    }

    .kp-header-actions {
        flex-shrink: 0;
    }

    /* ================================================================
       BUTTONS
    ================================================================= */

    .kp-secondary-button,
    .kp-save-button,
    .kp-cancel-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition:
            transform .15s ease,
            box-shadow .15s ease,
            background .15s ease,
            border-color .15s ease;
    }

    .kp-secondary-button {
        color: var(--kp-theme);
        background: #fff;
        border: 1px solid var(--kp-border-dark);
        box-shadow: 0 2px 0 rgba(13,65,84,.03);
    }

    .kp-secondary-button:hover {
        color: var(--kp-theme-dark);
        background: var(--kp-theme-light);
        border-color: #aec8d1;
    }

    .kp-secondary-button svg,
    .kp-save-button svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* ================================================================
       ALERT
    ================================================================= */

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
        padding: 14px 16px;
        border: 1px solid #efcaca;
        border-radius: 10px;
        color: #852e2e;
        background: #fff3f3;
        box-shadow: 0 3px 0 rgba(133,46,46,.04);
    }

    .kp-alert-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 8px;
        background: rgba(255,255,255,.75);
    }

    .kp-alert-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-alert-content {
        min-width: 0;
    }

    .kp-alert-content strong {
        display: block;
        margin-bottom: 4px;
        font-size: 16px;
    }

    .kp-alert-content ul {
        margin: 0;
        padding-left: 19px;
        font-size: 14px;
    }

    .kp-alert-content li + li {
        margin-top: 3px;
    }

    /* ================================================================
       LAYOUT
    ================================================================= */

    .kp-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 18px;
        align-items: start;
    }

    .kp-main-column,
    .kp-side-column {
        min-width: 0;
    }

    .kp-main-column {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .kp-side-column {
        position: sticky;
        top: 16px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    /* ================================================================
       FORM CARDS
    ================================================================= */

    .kp-form-card,
    .kp-summary-card,
    .kp-guidance-card,
    .kp-action-card {
        position: relative;
        overflow: hidden;
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        background: #fff;
        box-shadow:
            0 3px 0 rgba(13,65,84,.045),
            0 9px 24px rgba(29,55,64,.065);
    }

    .kp-form-card::after,
    .kp-summary-card::after,
    .kp-guidance-card::after,
    .kp-action-card::after {
        content: "";
        position: absolute;
        left: 6px;
        right: 6px;
        bottom: -4px;
        height: 4px;
        border-radius: 0 0 9px 9px;
        background: var(--kp-theme);
        opacity: .11;
    }

    .kp-card-topline {
        height: 4px;
        background: linear-gradient(
            90deg,
            var(--kp-theme),
            #2b7b91,
            var(--kp-theme)
        );
    }

    .kp-topline-calculation {
        background: linear-gradient(
            90deg,
            #0d4154,
            #337f91,
            #0d4154
        );
    }

    .kp-topline-treatment {
        background: linear-gradient(
            90deg,
            #0d4154,
            #45877b,
            #0d4154
        );
    }

    .kp-topline-period {
        background: linear-gradient(
            90deg,
            #0d4154,
            #637d91,
            #0d4154
        );
    }

    .kp-card-header {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 20px 21px 16px;
        border-bottom: 1px solid #edf1f3;
    }

    .kp-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border: 1px solid #c9dde4;
        border-radius: 10px;
        color: var(--kp-theme);
        background: var(--kp-theme-light);
    }

    .kp-section-icon svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-icon-calculation {
        color: #176077;
        background: #edf7fa;
    }

    .kp-icon-treatment {
        color: #276c61;
        background: #eef8f5;
    }

    .kp-icon-period {
        color: #4b6679;
        background: #f1f5f7;
    }

    .kp-section-label {
        display: block;
        margin-bottom: 2px;
        color: var(--kp-theme);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .75px;
    }

    .kp-card-header h2 {
        margin: 0;
        color: var(--kp-theme-dark);
        font-size: 20px;
        line-height: 1.3;
        font-weight: 800;
    }

    .kp-card-header p {
        margin: 4px 0 0;
        color: var(--kp-muted);
        font-size: 15px;
        line-height: 1.45;
    }

    .kp-card-body {
        padding: 20px 21px 22px;
    }

    /* ================================================================
       FORM FIELDS
    ================================================================= */

    .kp-form-grid {
        display: grid;
        gap: 17px;
    }

    .kp-form-grid-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .kp-form-grid-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .kp-field {
        min-width: 0;
    }

    .kp-field-full {
        grid-column: 1 / -1;
    }

    .kp-field label {
        display: block;
        margin-bottom: 7px;
        color: #3f5963;
        font-size: 16px;
        font-weight: 700;
    }

    .kp-field label > span {
        color: #a33c3c;
    }

    .kp-field input,
    .kp-field select,
    .kp-field textarea {
        display: block;
        width: 100%;
        border: 1px solid #cbd9de;
        border-radius: 8px;
        outline: none;
        color: #233e48;
        background: #fff;
        font-family: inherit;
        font-size: 16px;
        transition:
            border-color .15s ease,
            box-shadow .15s ease,
            background .15s ease;
    }

    .kp-field input,
    .kp-field select {
        height: 44px;
        padding: 0 12px;
    }

    .kp-field textarea {
        min-height: 108px;
        padding: 11px 12px;
        resize: vertical;
        line-height: 1.5;
    }

    .kp-field input::placeholder,
    .kp-field textarea::placeholder {
        color: #a1afb4;
    }

    .kp-field input:focus,
    .kp-field select:focus,
    .kp-field textarea:focus {
        border-color: #6594a3;
        box-shadow: 0 0 0 3px rgba(13,65,84,.09);
    }

    .kp-field-help {
        margin-top: 5px;
        color: #84959c;
        font-size: 13px;
        line-height: 1.4;
    }

    .kp-field-error {
        margin-top: 5px;
        color: #a23838;
        font-size: 13px;
        font-weight: 600;
    }

    /* ================================================================
       CALCULATION CHOICES
    ================================================================= */

    .kp-calculation-options {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 11px;
        margin-bottom: 18px;
    }

    .kp-choice-card {
        position: relative;
        display: block;
        min-width: 0;
        cursor: pointer;
    }

    .kp-choice-card input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .kp-choice-content {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 76px;
        padding: 12px;
        border: 1px solid #d4e0e4;
        border-radius: 9px;
        background: #fbfcfd;
        transition:
            border-color .15s ease,
            background .15s ease,
            box-shadow .15s ease,
            transform .15s ease;
    }

    .kp-choice-card:hover .kp-choice-content {
        border-color: #aec8d1;
        background: #f8fbfc;
        transform: translateY(-1px);
    }

    .kp-choice-card input:checked + .kp-choice-content {
        border-color: #5c8e9e;
        background: #eef7f9;
        box-shadow:
            0 0 0 2px rgba(13,65,84,.07),
            0 4px 10px rgba(13,65,84,.06);
    }

    .kp-choice-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        border: 1px solid #c8dce2;
        border-radius: 9px;
        color: var(--kp-theme);
        background: #fff;
        font-size: 12px;
        font-weight: 900;
    }

    .kp-choice-content strong {
        display: block;
        color: #284550;
        font-size: 15px;
        line-height: 1.3;
    }

    .kp-choice-content small {
        display: block;
        margin-top: 3px;
        color: #819198;
        font-size: 12px;
        line-height: 1.35;
    }

    .kp-calculation-error {
        margin: -7px 0 13px;
    }

    .kp-calculation-fields {
        margin-top: 4px;
    }

    .kp-input-suffix {
        position: relative;
    }

    .kp-input-suffix input {
        padding-right: 58px;
    }

    .kp-input-suffix-label {
        position: absolute;
        top: 50%;
        right: 11px;
        color: #71848c;
        font-size: 13px;
        font-weight: 800;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .kp-calculation-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-top: 18px;
        padding: 12px 13px;
        border: 1px solid #d9e7eb;
        border-radius: 8px;
        background: #f6fafb;
    }

    .kp-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        border-radius: 7px;
        color: var(--kp-theme);
        background: #e5f1f4;
    }

    .kp-note-icon svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-calculation-note strong {
        display: block;
        color: #38545f;
        font-size: 14px;
    }

    .kp-calculation-note p {
        margin: 2px 0 0;
        color: #71858d;
        font-size: 13px;
        line-height: 1.45;
    }

    /* ================================================================
       TOGGLE CARDS
    ================================================================= */

    .kp-treatment-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    .kp-toggle-card {
        position: relative;
        display: grid;
        grid-template-columns: auto 1fr;
        grid-template-rows: auto auto;
        column-gap: 11px;
        align-items: start;
        min-height: 94px;
        padding: 14px;
        border: 1px solid #d5e1e5;
        border-radius: 9px;
        background: #fbfcfd;
        cursor: pointer;
        transition:
            border-color .15s ease,
            background .15s ease,
            box-shadow .15s ease;
    }

    .kp-toggle-card:hover {
        border-color: #b5cbd2;
        background: #f9fcfd;
    }

    .kp-toggle-card input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .kp-toggle-visual {
        grid-row: 1 / 3;
        display: flex;
        align-items: center;
        width: 43px;
        height: 24px;
        padding: 3px;
        border-radius: 999px;
        background: #c7d2d6;
        transition: background .15s ease;
    }

    .kp-toggle-switch {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,.15);
        transition: transform .15s ease;
    }

    .kp-toggle-card input:checked ~ .kp-toggle-visual {
        background: var(--kp-theme);
    }

    .kp-toggle-card input:checked ~ .kp-toggle-visual .kp-toggle-switch {
        transform: translateX(19px);
    }

    .kp-toggle-card:has(input:checked) {
        border-color: #9fbec8;
        background: #f2f9fa;
        box-shadow: 0 3px 10px rgba(13,65,84,.05);
    }

    .kp-toggle-copy strong {
        display: block;
        color: #304c57;
        font-size: 15px;
        font-weight: 800;
    }

    .kp-toggle-copy small {
        display: block;
        margin-top: 3px;
        color: #82939a;
        font-size: 13px;
        line-height: 1.4;
    }

    .kp-toggle-error {
        margin-top: 8px;
    }

    /* ================================================================
       SIDEBAR CARDS
    ================================================================= */

    .kp-summary-card {
        background:
            linear-gradient(#fff, #fff) padding-box,
            linear-gradient(145deg, #c7dce3, #eef4f6) border-box;
    }

    .kp-summary-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 17px 17px 14px;
        border-bottom: 1px solid #e8eef0;
    }

    .kp-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        border-radius: 9px;
        color: var(--kp-theme);
        background: var(--kp-theme-light);
    }

    .kp-summary-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-summary-header span {
        display: block;
        color: var(--kp-theme);
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .7px;
    }

    .kp-summary-header h3 {
        margin: 1px 0 0;
        color: var(--kp-theme-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-summary-body {
        padding: 7px 17px 12px;
    }

    .kp-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px dashed #e2e9ec;
    }

    .kp-summary-row:last-child {
        border-bottom: 0;
    }

    .kp-summary-row span {
        color: #758990;
        font-size: 14px;
    }

    .kp-summary-row strong {
        color: #304b56;
        font-size: 14px;
        font-weight: 800;
        text-align: right;
    }

    /* Guidance */

    .kp-guidance-card {
        padding: 17px;
        background:
            linear-gradient(145deg, #f9fcfd, #f1f7f9);
    }

    .kp-guidance-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        margin-bottom: 11px;
        border: 1px solid #c9dde4;
        border-radius: 9px;
        color: var(--kp-theme);
        background: #fff;
    }

    .kp-guidance-icon svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-guidance-card h3 {
        margin: 0;
        color: var(--kp-theme-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-guidance-card ul {
        margin: 11px 0 0;
        padding: 0 0 0 18px;
        color: #657b84;
        font-size: 14px;
        line-height: 1.55;
    }

    .kp-guidance-card li + li {
        margin-top: 7px;
    }

    .kp-guidance-card strong {
        color: #405d67;
    }

    /* Actions */

    .kp-action-card {
        padding: 15px;
    }

    .kp-save-button {
        width: 100%;
        min-height: 47px;
        color: #fff;
        background: linear-gradient(
            145deg,
            var(--kp-theme),
            var(--kp-theme-mid)
        );
        border: 1px solid var(--kp-theme);
        box-shadow:
            0 3px 0 rgba(8,51,68,.18),
            0 7px 14px rgba(13,65,84,.13);
    }

    .kp-save-button:hover {
        background: linear-gradient(
            145deg,
            var(--kp-theme-dark),
            var(--kp-theme)
        );
        transform: translateY(-1px);
        box-shadow:
            0 4px 0 rgba(8,51,68,.18),
            0 9px 18px rgba(13,65,84,.16);
    }

    .kp-cancel-button {
        width: 100%;
        margin-top: 8px;
        color: #526a74;
        background: #fff;
        border: 1px solid #d2dee2;
    }

    .kp-cancel-button:hover {
        color: var(--kp-theme);
        border-color: #aec6ce;
        background: #f7fafb;
    }

    .kp-action-note {
        margin-top: 11px;
        padding-top: 11px;
        border-top: 1px dashed #dce5e8;
        color: #8a9aa0;
        font-size: 12px;
        line-height: 1.45;
        text-align: center;
    }

    /* ================================================================
       RESPONSIVE
    ================================================================= */

    @media (max-width: 1250px) {
        .kp-form-layout {
            grid-template-columns: minmax(0, 1fr) 310px;
        }

        .kp-calculation-options {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 1050px) {
        .kp-form-layout {
            grid-template-columns: 1fr;
        }

        .kp-side-column {
            position: static;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .kp-action-card {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 760px) {
        .kp-adjustment-create-page {
            padding: 10px 10px 26px;
        }

        .kp-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kp-header-actions {
            width: 100%;
        }

        .kp-header-actions .kp-secondary-button {
            width: 100%;
        }

        .kp-page-header h1 {
            font-size: 23px;
        }

        .kp-page-header p {
            font-size: 15px;
        }

        .kp-form-grid-2,
        .kp-form-grid-3 {
            grid-template-columns: 1fr;
        }

        .kp-field-full {
            grid-column: auto;
        }

        .kp-treatment-grid {
            grid-template-columns: 1fr;
        }

        .kp-side-column {
            display: flex;
        }

        .kp-card-header,
        .kp-card-body {
            padding-left: 15px;
            padding-right: 15px;
        }
    }

    @media (max-width: 480px) {
        .kp-title-row {
            align-items: flex-start;
        }

        .kp-title-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .kp-title-icon svg {
            width: 20px;
            height: 20px;
        }

        .kp-card-header {
            gap: 10px;
        }

        .kp-section-icon {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
        }

        .kp-card-header h2 {
            font-size: 18px;
        }

        .kp-card-header p {
            font-size: 14px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calculationInputs = document.querySelectorAll(
            'input[name="calculation_type"]'
        );

        const defaultValue = document.getElementById(
            'default_value'
        );

        const minimumValue = document.getElementById(
            'minimum_value'
        );

        const maximumValue = document.getElementById(
            'maximum_value'
        );

        const defaultSuffix = document.getElementById(
            'default-value-suffix'
        );

        const minimumSuffix = document.getElementById(
            'minimum-value-suffix'
        );

        const maximumSuffix = document.getElementById(
            'maximum-value-suffix'
        );

        const guidance = document.getElementById(
            'calculation-guidance'
        );

        const summaryType = document.getElementById(
            'summary-type'
        );

        const summaryCalculation = document.getElementById(
            'summary-calculation'
        );

        const summaryValue = document.getElementById(
            'summary-value'
        );

        const summaryTaxable = document.getElementById(
            'summary-taxable'
        );

        const summaryRecurring = document.getElementById(
            'summary-recurring'
        );

        const summaryStatus = document.getElementById(
            'summary-status'
        );

        const adjustmentType = document.getElementById(
            'adjustment_type'
        );

        const taxable = document.querySelector(
            'input[name="taxable"]'
        );

        const recurring = document.querySelector(
            'input[name="recurring"]'
        );

        const status = document.getElementById(
            'status'
        );

        function updateCalculationUI() {
            const selected = document.querySelector(
                'input[name="calculation_type"]:checked'
            );

            const type = selected
                ? selected.value
                : 'fixed';

            const isPercentage =
                type === 'percentage' ||
                type === 'percentage_of_basic';

            const suffix = isPercentage
                ? '%'
                : 'KES';

            defaultSuffix.textContent = suffix;
            minimumSuffix.textContent = suffix;
            maximumSuffix.textContent = suffix;

            if (type === 'percentage') {
                guidance.textContent =
                    'The configured percentage will be applied against the payroll calculation base supplied by the payroll engine.';
            } else if (type === 'percentage_of_basic') {
                guidance.textContent =
                    'The configured percentage will be calculated directly from the employee\\'s basic salary.';
            } else {
                guidance.textContent =
                    'A fixed amount applies the configured monetary value directly.';
            }

            updateSummary();
        }

        function updateSummary() {
            const selectedCalculation = document.querySelector(
                'input[name="calculation_type"]:checked'
            );

            const calculation = selectedCalculation
                ? selectedCalculation.value
                : 'fixed';

            const calculationLabels = {
                fixed: 'Fixed Amount',
                percentage: 'Percentage',
                percentage_of_basic: 'Percentage of Basic'
            };

            const typeLabels = {
                allowance: 'Allowance',
                benefit: 'Benefit',
                deduction: 'Deduction'
            };

            const type = adjustmentType.value || '';

            summaryType.textContent =
                typeLabels[type] || 'Not selected';

            summaryCalculation.textContent =
                calculationLabels[calculation] || 'Fixed Amount';

            const numericValue = parseFloat(
                defaultValue.value || 0
            );

            if (
                calculation === 'percentage' ||
                calculation === 'percentage_of_basic'
            ) {
                summaryValue.textContent =
                    numericValue.toFixed(2) + '%';
            } else {
                summaryValue.textContent =
                    'KES ' + numericValue.toLocaleString(
                        'en-KE',
                        {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }
                    );
            }

            summaryTaxable.textContent =
                taxable.checked ? 'Yes' : 'No';

            summaryRecurring.textContent =
                recurring.checked ? 'Yes' : 'No';

            summaryStatus.textContent =
                status.value === 'inactive'
                    ? 'Inactive'
                    : 'Active';
        }

        calculationInputs.forEach(function (input) {
            input.addEventListener(
                'change',
                updateCalculationUI
            );
        });

        [
            defaultValue,
            adjustmentType,
            taxable,
            recurring,
            status
        ].forEach(function (element) {
            if (!element) {
                return;
            }

            element.addEventListener(
                'input',
                updateSummary
            );

            element.addEventListener(
                'change',
                updateSummary
            );
        });

        updateCalculationUI();
    });
</script>

</x-app-layout>
