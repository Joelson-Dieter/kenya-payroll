<x-app-layout title="Enroll Employee in Pension Scheme" pageTitle="Enroll Employee in Pension Scheme">

    <div class="kp-pension-enrollment-create">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div>
                <div class="kp-eyebrow">PAYROLL / PENSION</div>

                <h1>Enroll Employee in Pension Scheme</h1>

                <p>
                    Assign an employee to a pension or provident fund scheme
                    and configure their contribution rules.
                </p>
            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('employee-pension-enrollments.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>

                    <span>Back to Enrollments</span>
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
            action="{{ route('employee-pension-enrollments.store') }}"
            id="employeePensionEnrollmentForm"
        >
            @csrf

            <div class="kp-form-layout">

                {{-- ========================================================
                     MAIN COLUMN
                ========================================================= --}}
                <div class="kp-main-column">


                    {{-- ----------------------------------------------------
                         ENROLLMENT INFORMATION
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="7" r="4"/>
                                        <path d="M5 21a7 7 0 0 1 14 0"/>
                                        <path d="M17 4h3v3"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Enrollment Information</h2>

                                    <p>
                                        Select the employee and pension scheme
                                        for this enrollment.
                                    </p>
                                </div>

                            </div>

                            <span class="kp-required-note">
                                * Required
                            </span>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            {{-- Employee --}}
                            <div class="kp-field">

                                <label for="employee_id">
                                    Employee <span>*</span>
                                </label>

                                <select
                                    id="employee_id"
                                    name="employee_id"
                                    required
                                >
                                    <option value="">
                                        Select employee
                                    </option>

                                    @foreach($employees as $employee)

                                        @php
                                            $employeeName = trim(
                                                ($employee->first_name ?? '') . ' ' .
                                                ($employee->middle_name ?? '') . ' ' .
                                                ($employee->last_name ?? '')
                                            );

                                            if ($employeeName === '') {
                                                $employeeName =
                                                    $employee->name ??
                                                    $employee->full_name ??
                                                    'Employee #' . $employee->id;
                                            }
                                        @endphp

                                        <option
                                            value="{{ $employee->id }}"
                                            @selected((string) old('employee_id') === (string) $employee->id)
                                        >
                                            {{ $employeeName }}
                                            @if(!empty($employee->employee_number))
                                                — {{ $employee->employee_number }}
                                            @endif
                                        </option>

                                    @endforeach

                                </select>

                                <small class="kp-help">
                                    Select the employee who will be enrolled
                                    in this pension scheme.
                                </small>

                                @error('employee_id')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Pension Scheme --}}
                            <div class="kp-field">

                                <label for="pension_scheme_id">
                                    Pension Scheme <span>*</span>
                                </label>

                                <select
                                    id="pension_scheme_id"
                                    name="pension_scheme_id"
                                    required
                                >
                                    <option value="">
                                        Select pension scheme
                                    </option>

                                    @foreach($schemes as $scheme)

                                        <option
                                            value="{{ $scheme->id }}"
                                            data-basis="{{ $scheme->contribution_basis }}"
                                            data-employee-type="{{ $scheme->employee_contribution_type }}"
                                            data-employee-rate="{{ $scheme->employee_contribution_rate }}"
                                            data-employee-fixed="{{ $scheme->employee_fixed_amount }}"
                                            data-employer-type="{{ $scheme->employer_contribution_type }}"
                                            data-employer-rate="{{ $scheme->employer_contribution_rate }}"
                                            data-employer-fixed="{{ $scheme->employer_fixed_amount }}"
                                            @selected((string) old('pension_scheme_id') === (string) $scheme->id)
                                        >
                                            {{ $scheme->name }}

                                            @if(!empty($scheme->provider_name))
                                                — {{ $scheme->provider_name }}
                                            @endif

                                        </option>

                                    @endforeach

                                </select>

                                <small class="kp-help">
                                    Select an active pension or provident fund
                                    scheme configured in the payroll system.
                                </small>

                                @error('pension_scheme_id')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Membership Number --}}
                            <div class="kp-field">

                                <label for="membership_number">
                                    Membership Number
                                </label>

                                <input
                                    type="text"
                                    id="membership_number"
                                    name="membership_number"
                                    value="{{ old('membership_number') }}"
                                    maxlength="100"
                                    placeholder="e.g. PEN-001245"
                                >

                                <small class="kp-help">
                                    Enter the employee's membership or account
                                    number issued by the pension provider.
                                </small>

                                @error('membership_number')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Join Date --}}
                            <div class="kp-field">

                                <label for="join_date">
                                    Join Date <span>*</span>
                                </label>

                                <input
                                    type="date"
                                    id="join_date"
                                    name="join_date"
                                    value="{{ old('join_date', now()->format('Y-m-d')) }}"
                                    required
                                >

                                <small class="kp-help">
                                    Date from which the employee becomes a member
                                    of the selected scheme.
                                </small>

                                @error('join_date')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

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
                                        Configure the employee's contribution
                                        under the selected pension scheme.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            {{-- Contribution Type --}}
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

                                <small class="kp-help">
                                    Choose whether the employee contribution is
                                    calculated as a percentage or fixed amount.
                                </small>

                                @error('employee_contribution_type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Employee Rate --}}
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


                            {{-- Employee Fixed Amount --}}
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
                                    Fixed amount deducted from the employee's
                                    payroll each applicable period.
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
                                        payable for this employee.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            {{-- Contribution Type --}}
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

                                <small class="kp-help">
                                    Choose how the employer contribution is
                                    calculated.
                                </small>

                                @error('employer_contribution_type')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Employer Rate --}}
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


                            {{-- Employer Fixed Amount --}}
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
                                    Fixed amount contributed by the employer
                                    for each applicable payroll period.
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
                                        Control the employee's enrollment status
                                        and record additional information.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            {{-- Status --}}
                            <div class="kp-field">

                                <label for="is_active">
                                    Enrollment Status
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
                                    Active enrollments are included when payroll
                                    calculates pension contributions.
                                </small>

                                @error('is_active')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Notes --}}
                            <div class="kp-field kp-field-full">

                                <label for="notes">
                                    Additional Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Add internal notes about this employee's pension enrollment..."
                                >{{ old('notes') }}</textarea>

                                <div class="kp-character-note">
                                    <span id="notesCount">0</span> / 5000 characters
                                </div>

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
                            href="{{ route('employee-pension-enrollments.index') }}"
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

                            <span>Create Enrollment</span>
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
                                <circle cx="12" cy="7" r="4"/>
                                <path d="M5 21a7 7 0 0 1 14 0"/>
                            </svg>
                        </div>

                        <h3 id="previewEmployee">
                            Employee Enrollment
                        </h3>

                        <div
                            class="kp-preview-type"
                            id="previewScheme"
                        >
                            PENSION SCHEME
                        </div>

                        <div class="kp-preview-details">

                            <div>
                                <span>Scheme</span>

                                <strong id="previewSchemeName">
                                    Not selected
                                </strong>
                            </div>

                            <div>
                                <span>Basis</span>

                                <strong id="previewBasis">
                                    Pensionable Salary
                                </strong>
                            </div>

                            <div>
                                <span>Employee</span>

                                <strong id="previewEmployeeContribution">
                                    5%
                                </strong>
                            </div>

                            <div>
                                <span>Employer</span>

                                <strong id="previewEmployerContribution">
                                    5%
                                </strong>
                            </div>

                            <div>
                                <span>Join Date</span>

                                <strong id="previewJoinDate">
                                    Not set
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


                    {{-- Enrollment Guidelines --}}
                    <div class="kp-side-card">

                        <div class="kp-side-title">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v8M12 5h.01"/>
                            </svg>

                            Enrollment Guidelines

                        </div>


                        <ul class="kp-guidelines">

                            <li>
                                <span>01</span>
                                Select the correct employee from the payroll register.
                            </li>

                            <li>
                                <span>02</span>
                                Select an active pension or provident scheme.
                            </li>

                            <li>
                                <span>03</span>
                                Use the membership number issued by the provider.
                            </li>

                            <li>
                                <span>04</span>
                                Confirm the employee and employer contribution rules.
                            </li>

                            <li>
                                <span>05</span>
                                Keep historical enrollments inactive instead of deleting them.
                            </li>

                        </ul>

                    </div>


                    {{-- Scheme Configuration --}}
                    <div class="kp-side-card kp-payroll-card">

                        <div class="kp-side-title">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 5h16v14H4z"/>
                                <path d="M8 9h8M8 13h5"/>
                            </svg>

                            Scheme Configuration

                        </div>

                        <p>
                            Selecting a pension scheme can provide its configured
                            contribution rules. You can review or adjust the
                            employee-specific contribution settings before saving.
                        </p>


                        <div class="kp-config-list">

                            <div class="kp-config-item">
                                <span>Contribution basis</span>
                                <strong id="configBasis">
                                    Not selected
                                </strong>
                            </div>

                            <div class="kp-config-item">
                                <span>Employee rule</span>
                                <strong id="configEmployee">
                                    Not selected
                                </strong>
                            </div>

                            <div class="kp-config-item">
                                <span>Employer rule</span>
                                <strong id="configEmployer">
                                    Not selected
                                </strong>
                            </div>

                        </div>

                    </div>


                    {{-- Payroll Flow --}}
                    <div class="kp-side-card">

                        <div class="kp-side-title">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 12h16"/>
                                <path d="m14 6 6 6-6 6"/>
                            </svg>

                            Payroll Flow

                        </div>


                        <div class="kp-flow">

                            <div class="kp-flow-item kp-flow-current">
                                <span>1</span>
                                Employee
                            </div>

                            <div class="kp-flow-line"></div>

                            <div class="kp-flow-item">
                                <span>2</span>
                                Enrollment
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

                            Enrollment Quality

                        </div>


                        <div class="kp-quality-item">
                            <span>Employee</span>
                            <strong id="qualityEmployee">Required</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Pension scheme</span>
                            <strong id="qualityScheme">Required</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Membership number</span>
                            <strong id="qualityMembership">Optional</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Join date</span>
                            <strong id="qualityJoinDate">Complete</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Contribution rules</span>
                            <strong id="qualityContribution">Complete</strong>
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

        .kp-pension-enrollment-create {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: #18313b;
            font-size: 16px;
        }

        .kp-pension-enrollment-create *,
        .kp-pension-enrollment-create *::before,
        .kp-pension-enrollment-create *::after {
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


        /* Percentage */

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


        /* Conditional fields */

        .kp-hidden-field {
            display: none;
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


        /* Scheme configuration */

        .kp-payroll-card {
            background: #f5f9fa;
        }

        .kp-payroll-card p {
            margin: 0 0 15px;
            color: #657a82;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-config-list {
            display: grid;
            gap: 8px;
        }

        .kp-config-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 0;
            border-top: 1px solid #e2ecef;
        }

        .kp-config-item:first-child {
            border-top: 0;
        }

        .kp-config-item span {
            color: #74878e;
            font-size: 13px;
        }

        .kp-config-item strong {
            max-width: 145px;
            color: #0d4154;
            font-size: 12px;
            text-align: right;
            word-break: break-word;
        }


        /* Flow */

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

            .kp-pension-enrollment-create {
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
         LIVE PREVIEW / CONTRIBUTION LOGIC
    ================================================================= --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const employeeSelect =
                document.getElementById('employee_id');

            const schemeSelect =
                document.getElementById('pension_scheme_id');

            const membershipNumber =
                document.getElementById('membership_number');

            const joinDate =
                document.getElementById('join_date');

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

            const statusSelect =
                document.getElementById('is_active');

            const notes =
                document.getElementById('notes');


            const employeeRateField =
                document.getElementById('employeeRateField');

            const employeeFixedField =
                document.getElementById('employeeFixedField');

            const employerRateField =
                document.getElementById('employerRateField');

            const employerFixedField =
                document.getElementById('employerFixedField');


            const previewEmployee =
                document.getElementById('previewEmployee');

            const previewScheme =
                document.getElementById('previewScheme');

            const previewSchemeName =
                document.getElementById('previewSchemeName');

            const previewBasis =
                document.getElementById('previewBasis');

            const previewEmployeeContribution =
                document.getElementById('previewEmployeeContribution');

            const previewEmployerContribution =
                document.getElementById('previewEmployerContribution');

            const previewJoinDate =
                document.getElementById('previewJoinDate');

            const previewStatus =
                document.getElementById('previewStatus');


            const configBasis =
                document.getElementById('configBasis');

            const configEmployee =
                document.getElementById('configEmployee');

            const configEmployer =
                document.getElementById('configEmployer');


            const qualityEmployee =
                document.getElementById('qualityEmployee');

            const qualityScheme =
                document.getElementById('qualityScheme');

            const qualityMembership =
                document.getElementById('qualityMembership');

            const qualityJoinDate =
                document.getElementById('qualityJoinDate');

            const qualityContribution =
                document.getElementById('qualityContribution');


            const notesCount =
                document.getElementById('notesCount');


            function formatMoney(value) {

                const number =
                    parseFloat(value);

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


            function formatContribution(
                type,
                rate,
                fixed
            ) {

                if (type === 'fixed_amount') {

                    return fixed !== ''
                        ? formatMoney(fixed)
                        : 'Fixed amount';

                }

                return rate !== ''
                    ? rate + '%'
                    : 'Percentage';

            }


            function getEmployeeName() {

                if (!employeeSelect.value) {
                    return 'Employee Enrollment';
                }

                const option =
                    employeeSelect.options[
                        employeeSelect.selectedIndex
                    ];

                if (!option) {
                    return 'Employee Enrollment';
                }

                return option.text
                    .replace(/\s+—\s+.*/, '')
                    .trim() || 'Employee Enrollment';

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


            function updateFromScheme() {

                const option =
                    schemeSelect.options[
                        schemeSelect.selectedIndex
                    ];

                if (
                    !option ||
                    !schemeSelect.value
                ) {

                    configBasis.textContent =
                        'Not selected';

                    configEmployee.textContent =
                        'Not selected';

                    configEmployer.textContent =
                        'Not selected';

                    updatePreview();

                    return;

                }


                const basis =
                    option.dataset.basis || '';

                const schemeEmployeeType =
                    option.dataset.employeeType || '';

                const schemeEmployeeRate =
                    option.dataset.employeeRate || '';

                const schemeEmployeeFixed =
                    option.dataset.employeeFixed || '';

                const schemeEmployerType =
                    option.dataset.employerType || '';

                const schemeEmployerRate =
                    option.dataset.employerRate || '';

                const schemeEmployerFixed =
                    option.dataset.employerFixed || '';


                configBasis.textContent =
                    formatBasis(basis);


                configEmployee.textContent =
                    formatContribution(
                        schemeEmployeeType,
                        schemeEmployeeRate,
                        schemeEmployeeFixed
                    );


                configEmployer.textContent =
                    formatContribution(
                        schemeEmployerType,
                        schemeEmployerRate,
                        schemeEmployerFixed
                    );


                /*
                 * Only apply the scheme's configured values when the
                 * corresponding field has not already been intentionally
                 * changed by the user.
                 */
                if (!employeeRate.dataset.userChanged &&
                    !employeeFixed.dataset.userChanged) {

                    if (schemeEmployeeType) {

                        employeeType.value =
                            schemeEmployeeType;

                    }

                    if (schemeEmployeeType === 'percentage') {

                        if (schemeEmployeeRate !== '') {
                            employeeRate.value =
                                schemeEmployeeRate;
                        }

                    } else if (
                        schemeEmployeeType === 'fixed_amount'
                    ) {

                        if (schemeEmployeeFixed !== '') {
                            employeeFixed.value =
                                schemeEmployeeFixed;
                        }

                    }

                }


                if (!employerRate.dataset.userChanged &&
                    !employerFixed.dataset.userChanged) {

                    if (schemeEmployerType) {

                        employerType.value =
                            schemeEmployerType;

                    }

                    if (schemeEmployerType === 'percentage') {

                        if (schemeEmployerRate !== '') {
                            employerRate.value =
                                schemeEmployerRate;
                        }

                    } else if (
                        schemeEmployerType === 'fixed_amount'
                    ) {

                        if (schemeEmployerFixed !== '') {
                            employerFixed.value =
                                schemeEmployerFixed;
                        }

                    }

                }


                updateEmployeeFields();
                updateEmployerFields();
                updatePreview();

            }


            function formatBasis(value) {

                const labels = {
                    pensionable_salary: 'Pensionable Salary',
                    basic_salary: 'Basic Salary',
                    gross_salary: 'Gross Salary'
                };

                return labels[value] ||
                    value ||
                    'Not selected';

            }


            function updatePreview() {

                previewEmployee.textContent =
                    getEmployeeName();


                if (schemeSelect.value) {

                    const option =
                        schemeSelect.options[
                            schemeSelect.selectedIndex
                        ];

                    const schemeName =
                        option
                            ? option.text.trim()
                            : 'Pension Scheme';

                    previewSchemeName.textContent =
                        schemeName;

                    previewScheme.textContent =
                        'PENSION SCHEME';

                } else {

                    previewSchemeName.textContent =
                        'Not selected';

                    previewScheme.textContent =
                        'PENSION SCHEME';

                }


                const selectedScheme =
                    schemeSelect.options[
                        schemeSelect.selectedIndex
                    ];


                const basis =
                    selectedScheme?.dataset.basis || '';

                previewBasis.textContent =
                    formatBasis(basis);


                previewEmployeeContribution.textContent =
                    formatContribution(
                        employeeType.value,
                        employeeRate.value,
                        employeeFixed.value
                    );


                previewEmployerContribution.textContent =
                    formatContribution(
                        employerType.value,
                        employerRate.value,
                        employerFixed.value
                    );


                previewJoinDate.textContent =
                    joinDate.value ||
                    'Not set';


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


                qualityEmployee.textContent =
                    employeeSelect.value
                        ? 'Complete'
                        : 'Required';

                qualityEmployee.style.color =
                    employeeSelect.value
                        ? '#20845f'
                        : '#a4434b';


                qualityScheme.textContent =
                    schemeSelect.value
                        ? 'Complete'
                        : 'Required';

                qualityScheme.style.color =
                    schemeSelect.value
                        ? '#20845f'
                        : '#a4434b';


                qualityMembership.textContent =
                    membershipNumber.value.trim()
                        ? 'Complete'
                        : 'Optional';

                qualityMembership.style.color =
                    membershipNumber.value.trim()
                        ? '#20845f'
                        : '#0d4154';


                qualityJoinDate.textContent =
                    joinDate.value
                        ? 'Complete'
                        : 'Required';

                qualityJoinDate.style.color =
                    joinDate.value
                        ? '#20845f'
                        : '#a4434b';


                qualityContribution.textContent =
                    employeeType.value &&
                    employerType.value
                        ? 'Complete'
                        : 'Required';

                qualityContribution.style.color =
                    employeeType.value &&
                    employerType.value
                        ? '#20845f'
                        : '#a4434b';

            }


            function updateNotesCount() {

                notesCount.textContent =
                    notes.value.length;

            }


            /*
             * Mark manually edited contribution fields so that changing
             * the scheme later does not unexpectedly overwrite the user's
             * custom contribution configuration.
             */

            employeeRate.addEventListener(
                'input',
                function () {
                    employeeRate.dataset.userChanged = '1';
                    updatePreview();
                }
            );


            employeeFixed.addEventListener(
                'input',
                function () {
                    employeeFixed.dataset.userChanged = '1';
                    updatePreview();
                }
            );


            employerRate.addEventListener(
                'input',
                function () {
                    employerRate.dataset.userChanged = '1';
                    updatePreview();
                }
            );


            employerFixed.addEventListener(
                'input',
                function () {
                    employerFixed.dataset.userChanged = '1';
                    updatePreview();
                }
            );


            employeeSelect.addEventListener(
                'change',
                updatePreview
            );


            schemeSelect.addEventListener(
                'change',
                function () {

                    /*
                     * Reset these markers when a completely new scheme
                     * is selected so the new scheme can populate its
                     * configured defaults.
                     */
                    delete employeeRate.dataset.userChanged;
                    delete employeeFixed.dataset.userChanged;

                    delete employerRate.dataset.userChanged;
                    delete employerFixed.dataset.userChanged;

                    updateFromScheme();

                }
            );


            employeeType.addEventListener(
                'change',
                function () {
                    updateEmployeeFields();
                }
            );


            employerType.addEventListener(
                'change',
                function () {
                    updateEmployerFields();
                }
            );


            joinDate.addEventListener(
                'change',
                updatePreview
            );


            membershipNumber.addEventListener(
                'input',
                updatePreview
            );


            statusSelect.addEventListener(
                'change',
                updatePreview
            );


            notes.addEventListener(
                'input',
                updateNotesCount
            );


            /*
             * Initial state.
             */
            updateEmployeeFields();
            updateEmployerFields();

            if (schemeSelect.value) {
                updateFromScheme();
            }

            updatePreview();
            updateNotesCount();

        });

    </script>

</x-app-layout>