<x-app-layout title="Create Pension Scheme" pageTitle="Create Pension Scheme">

    <div class="kp-pension-create">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div>
                <div class="kp-eyebrow">PAYROLL / PENSION</div>

                <h1>Create Pension Scheme</h1>

                <p>
                    Configure a pension or provident fund scheme, contribution
                    rules, deductible limits and effective dates.
                </p>
            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('pension-schemes.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>

                    <span>Back to Pension Schemes</span>
                </a>

            </div>

        </div>


        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}
        @if($errors->any())

            <div class="kp-alert kp-alert-error">

                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5M12 16h.01"/>
                    </svg>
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


        {{-- ================================================================
             FORM
        ================================================================= --}}
        <form
            method="POST"
            action="{{ route('pension-schemes.store') }}"
            id="pensionSchemeForm"
        >
            @csrf

            <div class="kp-form-layout">

                {{-- ========================================================
                     MAIN FORM
                ========================================================= --}}
                <div class="kp-main-column">

                    {{-- ----------------------------------------------------
                         SCHEME INFORMATION
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M4 21h16"/>
                                        <path d="M5 21V7l7-4 7 4v14"/>
                                        <path d="M9 21v-4h6v4"/>
                                        <path d="M8 10h.01M12 10h.01M16 10h.01"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Scheme Information</h2>

                                    <p>
                                        Define the pension scheme identity,
                                        provider and registration details.
                                    </p>
                                </div>

                            </div>

                            <span class="kp-required-note">
                                * Required
                            </span>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="name">
                                    Scheme Name <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    maxlength="255"
                                    placeholder="e.g. Standard Pension Scheme"
                                    required
                                >

                                <small class="kp-help">
                                    Enter the official name used to identify
                                    the scheme within payroll.
                                </small>

                                @error('name')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="scheme_type">
                                    Scheme Type <span>*</span>
                                </label>

                                <select
                                    id="scheme_type"
                                    name="scheme_type"
                                    required
                                >
                                    <option value="">
                                        Select scheme type
                                    </option>

                                    <option
                                        value="pension"
                                        @selected(old('scheme_type') === 'pension')
                                    >
                                        Pension
                                    </option>

                                    <option
                                        value="provident"
                                        @selected(old('scheme_type') === 'provident')
                                    >
                                        Provident Fund
                                    </option>

                                    <option
                                        value="individual_retirement"
                                        @selected(old('scheme_type') === 'individual_retirement')
                                    >
                                        Individual Retirement
                                    </option>

                                    <option
                                        value="other"
                                        @selected(old('scheme_type') === 'other')
                                    >
                                        Other
                                    </option>

                                </select>

                                @error('scheme_type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="provider_name">
                                    Provider Name
                                </label>

                                <input
                                    type="text"
                                    id="provider_name"
                                    name="provider_name"
                                    value="{{ old('provider_name') }}"
                                    maxlength="255"
                                    placeholder="e.g. Insurance / Pension Provider"
                                >

                                <small class="kp-help">
                                    Optional name of the pension administrator,
                                    insurer or fund provider.
                                </small>

                                @error('provider_name')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="registration_number">
                                    Registration Number
                                </label>

                                <input
                                    type="text"
                                    id="registration_number"
                                    name="registration_number"
                                    value="{{ old('registration_number') }}"
                                    maxlength="100"
                                    placeholder="e.g. Scheme registration number"
                                >

                                <small class="kp-help">
                                    Optional regulatory or scheme registration
                                    reference.
                                </small>

                                @error('registration_number')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field kp-field-full">

                                <label for="description">
                                    Scheme Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Describe the purpose, membership rules or other relevant information about this scheme..."
                                >{{ old('description') }}</textarea>

                                <div class="kp-character-note">
                                    <span id="descriptionCount">0</span> / 5000 characters
                                </div>

                                @error('description')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                         CONTRIBUTION BASIS
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M4 6h16"/>
                                        <path d="M4 12h16"/>
                                        <path d="M4 18h16"/>
                                        <circle cx="8" cy="6" r="1.5"/>
                                        <circle cx="14" cy="12" r="1.5"/>
                                        <circle cx="10" cy="18" r="1.5"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Contribution Basis</h2>

                                    <p>
                                        Select the payroll amount from which
                                        pension contributions will be calculated.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="contribution_basis">
                                    Contribution Basis <span>*</span>
                                </label>

                                <select
                                    id="contribution_basis"
                                    name="contribution_basis"
                                    required
                                >
                                    <option value="">
                                        Select contribution basis
                                    </option>

                                    <option
                                        value="pensionable_salary"
                                        @selected(old('contribution_basis', 'pensionable_salary') === 'pensionable_salary')
                                    >
                                        Pensionable Salary
                                    </option>

                                    <option
                                        value="basic_salary"
                                        @selected(old('contribution_basis') === 'basic_salary')
                                    >
                                        Basic Salary
                                    </option>

                                    <option
                                        value="gross_salary"
                                        @selected(old('contribution_basis') === 'gross_salary')
                                    >
                                        Gross Salary
                                    </option>

                                </select>

                                <small class="kp-help">
                                    This determines the salary amount used when
                                    calculating employee and employer contributions.
                                </small>

                                @error('contribution_basis')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-basis-note">

                                <div class="kp-note-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v8"/>
                                        <path d="M12 5h.01"/>
                                    </svg>
                                </div>

                                <div>
                                    <strong>Payroll calculation basis</strong>

                                    <p>
                                        The selected basis will be used by the
                                        payroll processing engine when calculating
                                        pension deductions and employer costs.
                                    </p>
                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                         EMPLOYEE CONTRIBUTION
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="8" r="3"/>
                                        <path d="M5 21a7 7 0 0 1 14 0"/>
                                        <path d="M16 5h4v4"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Employee Contribution</h2>

                                    <p>
                                        Configure how the employee contribution
                                        is calculated from payroll.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="employee_contribution_type">
                                    Contribution Type <span>*</span>
                                </label>

                                <select
                                    id="employee_contribution_type"
                                    name="employee_contribution_type"
                                    required
                                >
                                    <option
                                        value="percentage"
                                        @selected(old('employee_contribution_type', 'percentage') === 'percentage')
                                    >
                                        Percentage
                                    </option>

                                    <option
                                        value="fixed_amount"
                                        @selected(old('employee_contribution_type') === 'fixed_amount')
                                    >
                                        Fixed Amount
                                    </option>

                                </select>

                                @error('employee_contribution_type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div
                                class="kp-field"
                                id="employeeRateField"
                            >

                                <label for="employee_contribution_rate">
                                    Employee Rate (%)
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        type="number"
                                        id="employee_contribution_rate"
                                        name="employee_contribution_rate"
                                        value="{{ old('employee_contribution_rate', '5.0000') }}"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                        placeholder="5.0000"
                                    >

                                    <span>%</span>
                                </div>

                                <small class="kp-help">
                                    Percentage of the selected contribution basis.
                                </small>

                                @error('employee_contribution_rate')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div
                                class="kp-field kp-field-full kp-hidden-field"
                                id="employeeFixedField"
                            >

                                <label for="employee_fixed_amount">
                                    Employee Fixed Amount
                                </label>

                                <div class="kp-money-input">
                                    <span>KSh</span>

                                    <input
                                        type="number"
                                        id="employee_fixed_amount"
                                        name="employee_fixed_amount"
                                        value="{{ old('employee_fixed_amount', '0') }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        placeholder="0.00"
                                    >
                                </div>

                                <small class="kp-help">
                                    Used when the employee contribution type is
                                    fixed amount.
                                </small>

                                @error('employee_fixed_amount')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                         EMPLOYER CONTRIBUTION
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="10" cy="7" r="3"/>
                                        <path d="M16 11h4M18 9v4"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Employer Contribution</h2>

                                    <p>
                                        Configure the employer contribution
                                        payable under this scheme.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="employer_contribution_type">
                                    Contribution Type <span>*</span>
                                </label>

                                <select
                                    id="employer_contribution_type"
                                    name="employer_contribution_type"
                                    required
                                >
                                    <option
                                        value="percentage"
                                        @selected(old('employer_contribution_type', 'percentage') === 'percentage')
                                    >
                                        Percentage
                                    </option>

                                    <option
                                        value="fixed_amount"
                                        @selected(old('employer_contribution_type') === 'fixed_amount')
                                    >
                                        Fixed Amount
                                    </option>

                                </select>

                                @error('employer_contribution_type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div
                                class="kp-field"
                                id="employerRateField"
                            >

                                <label for="employer_contribution_rate">
                                    Employer Rate (%)
                                </label>

                                <div class="kp-input-suffix">
                                    <input
                                        type="number"
                                        id="employer_contribution_rate"
                                        name="employer_contribution_rate"
                                        value="{{ old('employer_contribution_rate', '5.0000') }}"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                        placeholder="5.0000"
                                    >

                                    <span>%</span>
                                </div>

                                <small class="kp-help">
                                    Percentage of the selected contribution basis.
                                </small>

                                @error('employer_contribution_rate')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div
                                class="kp-field kp-field-full kp-hidden-field"
                                id="employerFixedField"
                            >

                                <label for="employer_fixed_amount">
                                    Employer Fixed Amount
                                </label>

                                <div class="kp-money-input">
                                    <span>KSh</span>

                                    <input
                                        type="number"
                                        id="employer_fixed_amount"
                                        name="employer_fixed_amount"
                                        value="{{ old('employer_fixed_amount', '0') }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        placeholder="0.00"
                                    >
                                </div>

                                <small class="kp-help">
                                    Used when the employer contribution type is
                                    fixed amount.
                                </small>

                                @error('employer_fixed_amount')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                         LIMITS & EFFECTIVE DATES
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path d="M16 3v4M8 3v4M3 10h18"/>
                                        <path d="M8 14h3M13 14h3M8 18h3"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Limits &amp; Effective Dates</h2>

                                    <p>
                                        Define applicable tax limits, contribution
                                        ceilings and scheme validity dates.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="tax_deductible_monthly_limit">
                                    Tax Deductible Monthly Limit
                                </label>

                                <div class="kp-money-input">
                                    <span>KSh</span>

                                    <input
                                        type="number"
                                        id="tax_deductible_monthly_limit"
                                        name="tax_deductible_monthly_limit"
                                        value="{{ old('tax_deductible_monthly_limit', '30000') }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        placeholder="30000.00"
                                    >
                                </div>

                                <small class="kp-help">
                                    Maximum monthly amount configured as
                                    tax-deductible for this scheme.
                                </small>

                                @error('tax_deductible_monthly_limit')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="maximum_monthly_contribution">
                                    Maximum Monthly Contribution
                                </label>

                                <div class="kp-money-input">
                                    <span>KSh</span>

                                    <input
                                        type="number"
                                        id="maximum_monthly_contribution"
                                        name="maximum_monthly_contribution"
                                        value="{{ old('maximum_monthly_contribution') }}"
                                        min="0"
                                        max="999999999999.99"
                                        step="0.01"
                                        placeholder="No maximum"
                                    >
                                </div>

                                <small class="kp-help">
                                    Optional ceiling for the total monthly
                                    contribution.
                                </small>

                                @error('maximum_monthly_contribution')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="effective_from">
                                    Effective From <span>*</span>
                                </label>

                                <input
                                    type="date"
                                    id="effective_from"
                                    name="effective_from"
                                    value="{{ old('effective_from', now()->startOfYear()->format('Y-m-d')) }}"
                                    required
                                >

                                <small class="kp-help">
                                    Date from which the scheme configuration
                                    becomes effective.
                                </small>

                                @error('effective_from')
                                    <div class="kp-field-error">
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
                                >

                                <small class="kp-help">
                                    Leave blank when the scheme remains effective
                                    indefinitely.
                                </small>

                                @error('effective_to')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        <div class="kp-limit-note">

                            <div class="kp-note-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v8"/>
                                    <path d="M9.5 10.5c0-1 1-2 2.5-2s2.5 1 2.5 2-1 2-2.5 2-2.5 1-2.5 2 1 2 2.5 2 2.5-1 2.5-2"/>
                                </svg>
                            </div>

                            <div>
                                <strong>Payroll tax configuration</strong>

                                <p>
                                    Tax-deductible limits are stored as scheme
                                    configuration. Payroll processing will apply
                                    the configured scheme rules when calculating
                                    employee pension deductions.
                                </p>
                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                         STATUS & NOTES
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M20 7 10 17l-5-5"/>
                                        <path d="M20 12v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h9"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Status &amp; Notes</h2>

                                    <p>
                                        Control whether the scheme is currently
                                        available for payroll enrollment.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="is_active">
                                    Scheme Status
                                </label>

                                <select
                                    id="is_active"
                                    name="is_active"
                                >
                                    <option
                                        value="1"
                                        @selected(old('is_active', '1') == '1')
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="0"
                                        @selected(old('is_active') === '0')
                                    >
                                        Inactive
                                    </option>
                                </select>

                                <small class="kp-help">
                                    Active schemes can be assigned to employees
                                    through pension enrollment.
                                </small>

                                @error('is_active')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field kp-field-full">

                                <label for="description">
                                    Additional Notes
                                </label>

                                <textarea
                                    id="schemeNotes"
                                    name="notes"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Add internal notes about the scheme configuration..."
                                >{{ old('notes') }}</textarea>

                                <small class="kp-help">
                                    Optional internal notes for payroll
                                    administrators.
                                </small>

                                @error('notes')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                         FORM ACTIONS
                    ----------------------------------------------------- --}}
                    <div class="kp-form-actions">

                        <a
                            href="{{ route('pension-schemes.index') }}"
                            class="kp-btn kp-btn-secondary"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="kp-btn kp-btn-primary"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                                <path d="M17 21v-8H7v8M7 3v5h8"/>
                            </svg>

                            <span>Create Pension Scheme</span>
                        </button>

                    </div>

                </div>


                {{-- ========================================================
                     SIDEBAR
                ========================================================= --}}
                <aside class="kp-sidebar-column">

                    {{-- Live Preview --}}
                    <div class="kp-side-card kp-preview-card">

                        <div class="kp-side-label">
                            LIVE PREVIEW
                        </div>

                        <div class="kp-preview-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 21h16"/>
                                <path d="M5 21V7l7-4 7 4v14"/>
                                <path d="M9 21v-4h6v4"/>
                                <path d="M8 10h.01M12 10h.01M16 10h.01"/>
                            </svg>
                        </div>

                        <h3 id="previewName">
                            Pension Scheme
                        </h3>

                        <div
                            class="kp-preview-type"
                            id="previewType"
                        >
                            PENSION
                        </div>

                        <div class="kp-preview-details">

                            <div>
                                <span>Basis</span>
                                <strong id="previewBasis">
                                    Pensionable Salary
                                </strong>
                            </div>

                            <div>
                                <span>Employee</span>
                                <strong id="previewEmployee">
                                    5%
                                </strong>
                            </div>

                            <div>
                                <span>Employer</span>
                                <strong id="previewEmployer">
                                    5%
                                </strong>
                            </div>

                            <div>
                                <span>Tax Limit</span>
                                <strong id="previewTaxLimit">
                                    KSh 30,000
                                </strong>
                            </div>

                        </div>

                        <div
                            class="kp-preview-status kp-preview-active"
                            id="previewStatus"
                        >
                            <span></span>
                            Active
                        </div>

                    </div>


                    {{-- Scheme Guidelines --}}
                    <div class="kp-side-card">

                        <div class="kp-side-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v8M12 5h.01"/>
                            </svg>

                            Scheme Guidelines
                        </div>

                        <ul class="kp-guidelines">

                            <li>
                                <span>01</span>
                                Use a clear official scheme name.
                            </li>

                            <li>
                                <span>02</span>
                                Select the correct contribution basis.
                            </li>

                            <li>
                                <span>03</span>
                                Configure employee and employer rules separately.
                            </li>

                            <li>
                                <span>04</span>
                                Set the applicable deductible limit where required.
                            </li>

                            <li>
                                <span>05</span>
                                Keep historical schemes inactive rather than deleting them.
                            </li>

                        </ul>

                    </div>


                    {{-- Payroll Integration --}}
                    <div class="kp-side-card kp-payroll-card">

                        <div class="kp-side-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 5h16v14H4z"/>
                                <path d="M8 9h8M8 13h5"/>
                            </svg>

                            Payroll Integration
                        </div>

                        <p>
                            Pension schemes provide the rules used by payroll
                            when calculating employee deductions and employer
                            contributions.
                        </p>

                        <div class="kp-flow">

                            <div class="kp-flow-item kp-flow-current">
                                <span>1</span>
                                Scheme
                            </div>

                            <div class="kp-flow-line"></div>

                            <div class="kp-flow-item">
                                <span>2</span>
                                Employee
                            </div>

                            <div class="kp-flow-line"></div>

                            <div class="kp-flow-item">
                                <span>3</span>
                                Contribution
                            </div>

                            <div class="kp-flow-line"></div>

                            <div class="kp-flow-item">
                                <span>4</span>
                                Payroll
                            </div>

                        </div>

                    </div>


                    {{-- Configuration Quality --}}
                    <div class="kp-side-card kp-quality-card">

                        <div class="kp-side-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>

                            Configuration Quality
                        </div>

                        <div class="kp-quality-item">
                            <span>Scheme name</span>
                            <strong id="qualityName">Required</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Scheme type</span>
                            <strong id="qualityType">Required</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Contribution basis</span>
                            <strong id="qualityBasis">Complete</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Employee contribution</span>
                            <strong id="qualityEmployee">Complete</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Employer contribution</span>
                            <strong id="qualityEmployer">Complete</strong>
                        </div>

                    </div>

                </aside>

            </div>

        </form>

    </div>


    {{-- ================================================================
         PAGE STYLES
    ================================================================= --}}
    <style>
        .kp-pension-create {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: #18313b;
            font-size: 16px;
        }

        .kp-pension-create *,
        .kp-pension-create *::before,
        .kp-pension-create *::after {
            box-sizing: border-box;
        }


        /* Header */
        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 20px;
        }

        .kp-eyebrow {
            color: #0d4154;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .kp-page-header h1 {
            margin: 4px 0 5px;
            color: #102f3a;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-page-header p {
            margin: 0;
            color: #687b84;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }


        /* Buttons */
        .kp-btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
            box-shadow: 0 4px 0 rgba(13, 65, 84, .12);
        }

        .kp-btn-primary:hover {
            background: #092f3e;
            border-color: #092f3e;
            transform: translateY(-1px);
        }

        .kp-btn-secondary {
            color: #0d4154;
            background: #fff;
            border-color: #cbd9de;
        }

        .kp-btn-secondary:hover {
            background: #f4f8f9;
            border-color: #0d4154;
        }


        /* Alert */
        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 17px;
            padding: 13px 15px;
            border: 1px solid;
            border-radius: 9px;
        }

        .kp-alert-error {
            color: #8b2930;
            background: #fff3f3;
            border-color: #efc6c9;
        }

        .kp-alert-icon {
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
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

        .kp-alert strong {
            display: block;
            margin-bottom: 4px;
            font-size: 15px;
        }

        .kp-alert ul {
            margin: 4px 0 0 18px;
            padding: 0;
            font-size: 14px;
        }


        /* Main layout */
        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column {
            min-width: 0;
        }

        .kp-sidebar-column {
            display: grid;
            gap: 16px;
            min-width: 0;
        }


        /* Cards */
        .kp-card,
        .kp-side-card {
            position: relative;
            background: #fff;
            border: 1px solid #dce7eb;
            border-radius: 11px;
            box-shadow:
                0 4px 0 rgba(13, 65, 84, .045),
                0 10px 28px rgba(19, 53, 64, .055);
        }

        .kp-card {
            margin-bottom: 17px;
            padding: 20px;
        }

        .kp-card::before,
        .kp-side-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 18px;
            right: 18px;
            height: 3px;
            background: #0d4154;
            border-radius: 0 0 4px 4px;
        }

        .kp-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 19px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e7eef0;
        }

        .kp-card-heading {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .kp-card-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d7e6ea;
            border-radius: 8px;
        }

        .kp-card-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-card-heading h2 {
            margin: 0 0 3px;
            color: #1d3d47;
            font-size: 18px;
            font-weight: 800;
        }

        .kp-card-heading p {
            margin: 0;
            color: #75868d;
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-required-note {
            color: #7a8a91;
            font-size: 13px;
            white-space: nowrap;
        }


        /* Form */
        .kp-form-grid {
            display: grid;
            gap: 15px;
        }

        .kp-two-columns {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-field-full {
            grid-column: 1 / -1;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #3e5660;
            font-size: 16px;
            font-weight: 700;
        }

        .kp-field label span {
            color: #a4434b;
        }

        .kp-field input,
        .kp-field select,
        .kp-field textarea {
            width: 100%;
            color: #203e48;
            background: #fff;
            border: 1px solid #ccdbe0;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 16px;
            transition:
                border-color .18s ease,
                box-shadow .18s ease;
        }

        .kp-field input,
        .kp-field select {
            height: 44px;
            padding: 8px 11px;
        }

        .kp-field textarea {
            min-height: 110px;
            padding: 10px 11px;
            line-height: 1.5;
            resize: vertical;
        }

        .kp-field input:focus,
        .kp-field select:focus,
        .kp-field textarea:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-field input::placeholder,
        .kp-field textarea::placeholder {
            color: #9aa8ad;
        }

        .kp-help {
            display: block;
            margin-top: 5px;
            color: #819198;
            font-size: 13px;
            line-height: 1.4;
        }

        .kp-field-error {
            margin-top: 5px;
            color: #a13f48;
            font-size: 13px;
            font-weight: 600;
        }

        .kp-character-note {
            margin-top: 4px;
            color: #87969c;
            font-size: 12px;
            text-align: right;
        }


        /* Percentage input */
        .kp-input-suffix {
            position: relative;
        }

        .kp-input-suffix input {
            padding-right: 45px;
        }

        .kp-input-suffix span {
            position: absolute;
            top: 50%;
            right: 12px;
            color: #667b83;
            font-size: 14px;
            font-weight: 800;
            transform: translateY(-50%);
            pointer-events: none;
        }


        /* Money */
        .kp-money-input {
            position: relative;
        }

        .kp-money-input span {
            position: absolute;
            top: 50%;
            left: 10px;
            color: #667b83;
            font-size: 13px;
            font-weight: 700;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .kp-money-input input {
            padding-left: 43px;
        }


        /* Hidden conditional field */
        .kp-hidden-field {
            display: none;
        }


        /* Notes */
        .kp-basis-note,
        .kp-limit-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 13px;
            background: #f3f8f9;
            border: 1px solid #d8e7ea;
            border-radius: 8px;
        }

        .kp-basis-note {
            align-self: end;
            min-height: 82px;
        }

        .kp-limit-note {
            margin-top: 17px;
        }

        .kp-note-icon {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #fff;
            border: 1px solid #d7e5e9;
            border-radius: 6px;
        }

        .kp-note-icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-basis-note strong,
        .kp-limit-note strong {
            display: block;
            margin-bottom: 2px;
            color: #294852;
            font-size: 14px;
        }

        .kp-basis-note p,
        .kp-limit-note p {
            margin: 0;
            color: #6c8088;
            font-size: 13px;
            line-height: 1.5;
        }


        /* Actions */
        .kp-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            padding: 2px 0 4px;
        }


        /* Sidebar */
        .kp-side-card {
            padding: 18px;
        }

        .kp-side-label {
            margin-bottom: 13px;
            color: #0d4154;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .13em;
        }

        .kp-preview-card {
            overflow: hidden;
        }

        .kp-preview-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin-bottom: 11px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d6e6ea;
            border-radius: 11px;
        }

        .kp-preview-icon svg {
            width: 25px;
            height: 25px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-preview-card h3 {
            margin: 0 0 6px;
            color: #1c3c47;
            font-size: 19px;
            font-weight: 800;
            word-break: break-word;
        }

        .kp-preview-type {
            display: inline-flex;
            padding: 4px 7px;
            color: #0d4154;
            background: #f1f6f7;
            border: 1px solid #d9e6e9;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .06em;
        }

        .kp-preview-details {
            display: grid;
            gap: 10px;
            margin-top: 17px;
            padding-top: 14px;
            border-top: 1px solid #e7eef0;
        }

        .kp-preview-details div {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .kp-preview-details span {
            color: #819097;
            font-size: 13px;
        }

        .kp-preview-details strong {
            max-width: 175px;
            color: #39545e;
            font-size: 13px;
            text-align: right;
            word-break: break-word;
        }

        .kp-preview-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 15px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 750;
        }

        .kp-preview-status span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .kp-preview-active {
            color: #176344;
            background: #edf8f3;
            border: 1px solid #c9e8d9;
        }

        .kp-preview-active span {
            background: #20845f;
        }

        .kp-preview-inactive {
            color: #88434a;
            background: #fbf1f2;
            border: 1px solid #eed2d5;
        }

        .kp-preview-inactive span {
            background: #a95b61;
        }


        /* Sidebar title */
        .kp-side-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: #294852;
            font-size: 15px;
            font-weight: 800;
        }

        .kp-side-title svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: #0d4154;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


        /* Guidelines */
        .kp-guidelines {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .kp-guidelines li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #647981;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-guidelines li span {
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #edf5f7;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 800;
        }


        /* Payroll integration */
        .kp-payroll-card {
            background: #f5f9fa;
        }

        .kp-payroll-card p {
            margin: 0 0 15px;
            color: #657a82;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-flow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 3px;
        }

        .kp-flow-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            color: #72858c;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
        }

        .kp-flow-item span {
            width: 25px;
            height: 25px;
            display: grid;
            place-items: center;
            color: #6c7f86;
            background: #fff;
            border: 1px solid #d5e1e5;
            border-radius: 50%;
            font-size: 11px;
        }

        .kp-flow-current {
            color: #0d4154;
        }

        .kp-flow-current span {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
        }

        .kp-flow-line {
            height: 1px;
            flex: 1;
            background: #d5e1e5;
            margin-bottom: 15px;
        }


        /* Quality */
        .kp-quality-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 0;
            border-top: 1px solid #edf1f2;
        }

        .kp-quality-item:first-of-type {
            border-top: 0;
        }

        .kp-quality-item span {
            color: #74868d;
            font-size: 13px;
        }

        .kp-quality-item strong {
            color: #0d4154;
            font-size: 12px;
        }


        /* Responsive */
        @media (max-width: 1150px) {

            .kp-form-layout {
                grid-template-columns:
                    minmax(0, 1fr)
                    290px;
            }

        }

        @media (max-width: 950px) {

            .kp-form-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-column {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .kp-preview-card {
                grid-column: span 2;
            }

        }

        @media (max-width: 720px) {

            .kp-pension-create {
                padding: 8px 10px 30px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions,
            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-two-columns {
                grid-template-columns: 1fr;
            }

            .kp-field-full {
                grid-column: auto;
            }

            .kp-basis-note {
                align-self: auto;
            }

            .kp-sidebar-column {
                grid-template-columns: 1fr;
            }

            .kp-preview-card {
                grid-column: auto;
            }

            .kp-form-actions {
                justify-content: stretch;
            }

            .kp-form-actions .kp-btn {
                flex: 1;
            }

        }

        @media (max-width: 500px) {

            .kp-card {
                padding: 15px;
            }

            .kp-card-header {
                flex-direction: column;
                gap: 9px;
            }

            .kp-form-actions {
                flex-direction: column-reverse;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }

        }
    </style>


    {{-- ================================================================
         LIVE PREVIEW / CONTRIBUTION TYPE LOGIC
    ================================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const nameInput =
                document.getElementById('name');

            const schemeType =
                document.getElementById('scheme_type');

            const contributionBasis =
                document.getElementById('contribution_basis');

            const employeeType =
                document.getElementById('employee_contribution_type');

            const employeeRate =
                document.getElementById('employee_contribution_rate');

            const employeeFixed =
                document.getElementById('employee_fixed_amount');

            const employerType =
                document.getElementById('employer_contribution_type');

            const employerRate =
                document.getElementById('employer_contribution_rate');

            const employerFixed =
                document.getElementById('employer_fixed_amount');

            const taxLimit =
                document.getElementById('tax_deductible_monthly_limit');

            const statusSelect =
                document.getElementById('is_active');

            const description =
                document.getElementById('description');

            const employeeRateField =
                document.getElementById('employeeRateField');

            const employeeFixedField =
                document.getElementById('employeeFixedField');

            const employerRateField =
                document.getElementById('employerRateField');

            const employerFixedField =
                document.getElementById('employerFixedField');


            const previewName =
                document.getElementById('previewName');

            const previewType =
                document.getElementById('previewType');

            const previewBasis =
                document.getElementById('previewBasis');

            const previewEmployee =
                document.getElementById('previewEmployee');

            const previewEmployer =
                document.getElementById('previewEmployer');

            const previewTaxLimit =
                document.getElementById('previewTaxLimit');

            const previewStatus =
                document.getElementById('previewStatus');


            const qualityName =
                document.getElementById('qualityName');

            const qualityType =
                document.getElementById('qualityType');

            const qualityBasis =
                document.getElementById('qualityBasis');

            const qualityEmployee =
                document.getElementById('qualityEmployee');

            const qualityEmployer =
                document.getElementById('qualityEmployer');


            const descriptionCount =
                document.getElementById('descriptionCount');


            function formatMoney(value) {

                const number = parseFloat(value);

                if (!Number.isFinite(number)) {
                    return 'Not set';
                }

                return 'KSh ' + number.toLocaleString(
                    'en-KE',
                    {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 2
                    }
                );
            }


            function updateEmployeeFields() {

                const isPercentage =
                    employeeType.value === 'percentage';

                employeeRateField.style.display =
                    isPercentage ? '' : 'none';

                employeeFixedField.style.display =
                    isPercentage ? 'none' : 'block';

                employeeRate.disabled =
                    !isPercentage;

                employeeFixed.disabled =
                    isPercentage;

                updatePreview();
            }


            function updateEmployerFields() {

                const isPercentage =
                    employerType.value === 'percentage';

                employerRateField.style.display =
                    isPercentage ? '' : 'none';

                employerFixedField.style.display =
                    isPercentage ? 'none' : 'block';

                employerRate.disabled =
                    !isPercentage;

                employerFixed.disabled =
                    isPercentage;

                updatePreview();
            }


            function getSelectedText(select) {

                if (!select.value) {
                    return 'Not selected';
                }

                const option =
                    select.options[select.selectedIndex];

                return option
                    ? option.text.trim()
                    : 'Not selected';
            }


            function getContributionLabel(
                type,
                rate,
                fixed
            ) {

                if (type === 'fixed_amount') {

                    return fixed
                        ? formatMoney(fixed)
                        : 'Fixed amount';

                }

                return rate
                    ? rate + '%'
                    : 'Percentage';

            }


            function updatePreview() {

                previewName.textContent =
                    nameInput.value.trim() ||
                    'Pension Scheme';


                previewType.textContent =
                    schemeType.value
                        ? getSelectedText(schemeType).toUpperCase()
                        : 'PENSION';


                previewBasis.textContent =
                    contributionBasis.value
                        ? getSelectedText(contributionBasis)
                        : 'Pensionable Salary';


                previewEmployee.textContent =
                    getContributionLabel(
                        employeeType.value,
                        employeeRate.value,
                        employeeFixed.value
                    );


                previewEmployer.textContent =
                    getContributionLabel(
                        employerType.value,
                        employerRate.value,
                        employerFixed.value
                    );


                previewTaxLimit.textContent =
                    taxLimit.value
                        ? formatMoney(taxLimit.value)
                        : 'Not set';


                if (statusSelect.value === '1') {

                    previewStatus.className =
                        'kp-preview-status kp-preview-active';

                    previewStatus.innerHTML =
                        '<span></span>Active';

                } else {

                    previewStatus.className =
                        'kp-preview-status kp-preview-inactive';

                    previewStatus.innerHTML =
                        '<span></span>Inactive';

                }


                qualityName.textContent =
                    nameInput.value.trim()
                        ? 'Complete'
                        : 'Required';

                qualityName.style.color =
                    nameInput.value.trim()
                        ? '#20845f'
                        : '#a4434b';


                qualityType.textContent =
                    schemeType.value
                        ? 'Complete'
                        : 'Required';

                qualityType.style.color =
                    schemeType.value
                        ? '#20845f'
                        : '#a4434b';


                qualityBasis.textContent =
                    contributionBasis.value
                        ? 'Complete'
                        : 'Required';

                qualityBasis.style.color =
                    contributionBasis.value
                        ? '#20845f'
                        : '#a4434b';


                qualityEmployee.textContent =
                    employeeType.value
                        ? 'Complete'
                        : 'Required';

                qualityEmployee.style.color =
                    employeeType.value
                        ? '#20845f'
                        : '#a4434b';


                qualityEmployer.textContent =
                    employerType.value
                        ? 'Complete'
                        : 'Required';

                qualityEmployer.style.color =
                    employerType.value
                        ? '#20845f'
                        : '#a4434b';

            }


            function updateDescriptionCount() {

                descriptionCount.textContent =
                    description.value.length;

            }


            nameInput.addEventListener(
                'input',
                updatePreview
            );

            schemeType.addEventListener(
                'change',
                updatePreview
            );

            contributionBasis.addEventListener(
                'change',
                updatePreview
            );

            employeeType.addEventListener(
                'change',
                updateEmployeeFields
            );

            employeeRate.addEventListener(
                'input',
                updatePreview
            );

            employeeFixed.addEventListener(
                'input',
                updatePreview
            );

            employerType.addEventListener(
                'change',
                updateEmployerFields
            );

            employerRate.addEventListener(
                'input',
                updatePreview
            );

            employerFixed.addEventListener(
                'input',
                updatePreview
            );

            taxLimit.addEventListener(
                'input',
                updatePreview
            );

            statusSelect.addEventListener(
                'change',
                updatePreview
            );

            description.addEventListener(
                'input',
                updateDescriptionCount
            );


            updateEmployeeFields();
            updateEmployerFields();
            updatePreview();
            updateDescriptionCount();

        });
    </script>

</x-app-layout>