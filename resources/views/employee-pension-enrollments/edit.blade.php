<x-app-layout title="Edit Employee Pension Enrollment" pageTitle="Edit Employee Pension Enrollment">
<div class="kp-pension-create">

    {{-- ================================================================
         PAGE HEADER
    ================================================================= --}}
    <div class="kp-page-header">

        <div>
            <div class="kp-eyebrow">PAYROLL / PENSION</div>

            <h1>Edit Employee Pension Enrollment</h1>

            <p>
                Update the employee's pension scheme membership,
                contribution rules, joining date and enrollment status.
            </p>
        </div>

        <div class="kp-header-actions">

            <a
                href="{{ route('employee-pension-enrollments.show', $employeePensionEnrollment) }}"
                class="kp-btn kp-btn-secondary"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19 12H5"/>
                    <path d="m12 19-7-7 7-7"/>
                </svg>

                <span>Back to Enrollment</span>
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
        action="{{ route('employee-pension-enrollments.update', $employeePensionEnrollment) }}"
        id="employeePensionEnrollmentForm"
    >
        @csrf
        @method('PUT')

        <div class="kp-form-layout">

            {{-- ========================================================
                 MAIN FORM
            ========================================================= --}}
            <div class="kp-main-column">

                {{-- ----------------------------------------------------
                     EMPLOYEE & SCHEME
                ----------------------------------------------------- --}}
                <section class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="7" r="3"/>
                                    <path d="M3 21a6 6 0 0 1 12 0"/>
                                    <path d="M16 11a3 3 0 1 0 0-6"/>
                                    <path d="M16 14a5 5 0 0 1 5 5v2"/>
                                </svg>
                            </div>

                            <div>
                                <h2>Employee &amp; Scheme</h2>

                                <p>
                                    Select the employee and pension scheme
                                    associated with this enrollment.
                                </p>
                            </div>

                        </div>

                        <span class="kp-required-note">
                            * Required
                        </span>

                    </div>


                    <div class="kp-form-grid kp-two-columns">

                        {{-- Employee --}}
                        <div class="kp-field kp-field-full">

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

                                        if (!$employeeName) {
                                            $employeeName =
                                                $employee->name
                                                ?? $employee->full_name
                                                ?? 'Employee #' . $employee->id;
                                        }
                                    @endphp

                                    <option
                                        value="{{ $employee->id }}"
                                        @selected(
                                            old(
                                                'employee_id',
                                                $employeePensionEnrollment->employee_id
                                            ) == $employee->id
                                        )
                                    >
                                        {{ $employeeName }}
                                        @if($employee->employee_number ?? false)
                                            — {{ $employee->employee_number }}
                                        @endif
                                    </option>

                                @endforeach

                            </select>

                            <small class="kp-help">
                                The employee who will be enrolled in the
                                selected pension or provident fund scheme.
                            </small>

                            @error('employee_id')
                                <div class="kp-field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Scheme --}}
                        <div class="kp-field kp-field-full">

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
                                        data-scheme-type="{{ $scheme->scheme_type }}"
                                        data-basis="{{ $scheme->contribution_basis }}"
                                        data-employee-type="{{ $scheme->employee_contribution_type }}"
                                        data-employee-rate="{{ $scheme->employee_contribution_rate }}"
                                        data-employee-fixed="{{ $scheme->employee_fixed_amount }}"
                                        data-employer-type="{{ $scheme->employer_contribution_type }}"
                                        data-employer-rate="{{ $scheme->employer_contribution_rate }}"
                                        data-employer-fixed="{{ $scheme->employer_fixed_amount }}"
                                        data-tax-limit="{{ $scheme->tax_deductible_monthly_limit }}"
                                        @selected(
                                            old(
                                                'pension_scheme_id',
                                                $employeePensionEnrollment->pension_scheme_id
                                            ) == $scheme->id
                                        )
                                    >
                                        {{ $scheme->name }}
                                        @if($scheme->provider_name)
                                            — {{ $scheme->provider_name }}
                                        @endif
                                    </option>

                                @endforeach

                            </select>

                            <small class="kp-help">
                                Select the pension scheme under which this
                                employee is enrolled.
                            </small>

                            @error('pension_scheme_id')
                                <div class="kp-field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </section>


                {{-- ----------------------------------------------------
                     MEMBERSHIP DETAILS
                ----------------------------------------------------- --}}
                <section class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6 3h12v18H6z"/>
                                    <path d="M9 7h6M9 11h6M9 15h4"/>
                                </svg>
                            </div>

                            <div>
                                <h2>Membership Details</h2>

                                <p>
                                    Maintain the employee's scheme
                                    membership reference and joining date.
                                </p>
                            </div>

                        </div>

                    </div>


                    <div class="kp-form-grid kp-two-columns">

                        <div class="kp-field">

                            <label for="membership_number">
                                Membership Number
                            </label>

                            <input
                                type="text"
                                id="membership_number"
                                name="membership_number"
                                value="{{ old('membership_number', $employeePensionEnrollment->membership_number) }}"
                                maxlength="100"
                                placeholder="e.g. PEN-000123"
                            >

                            <small class="kp-help">
                                The employee's membership number issued by
                                the pension administrator.
                            </small>

                            @error('membership_number')
                                <div class="kp-field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="kp-field">

                            <label for="join_date">
                                Join Date <span>*</span>
                            </label>

                            <input
                                type="date"
                                id="join_date"
                                name="join_date"
                                value="{{ old(
                                    'join_date',
                                    optional(
                                        $employeePensionEnrollment->join_date
                                            ?? $employeePensionEnrollment->joined_date
                                    )->format('Y-m-d')
                                ) }}"
                                required
                            >

                            <small class="kp-help">
                                Date on which the employee joined the
                                pension scheme.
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
                                    Configure the employee contribution
                                    applicable to this individual enrollment.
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
                                    @selected(
                                        old(
                                            'employee_contribution_type',
                                            $employeePensionEnrollment->employee_contribution_type ?? 'percentage'
                                        ) === 'percentage'
                                    )
                                >
                                    Percentage
                                </option>

                                <option
                                    value="fixed_amount"
                                    @selected(
                                        old(
                                            'employee_contribution_type',
                                            $employeePensionEnrollment->employee_contribution_type
                                        ) === 'fixed_amount'
                                    )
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
                                    value="{{ old(
                                        'employee_contribution_rate',
                                        $employeePensionEnrollment->employee_contribution_rate ?? '0.0000'
                                    ) }}"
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
                                    value="{{ old(
                                        'employee_fixed_amount',
                                        $employeePensionEnrollment->employee_fixed_amount ?? '0'
                                    ) }}"
                                    min="0"
                                    max="999999999999.99"
                                    step="0.01"
                                    placeholder="0.00"
                                >

                            </div>

                            <small class="kp-help">
                                Fixed amount deducted from the employee
                                when this contribution type is selected.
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
                                    payable for this employee under the scheme.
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
                                    @selected(
                                        old(
                                            'employer_contribution_type',
                                            $employeePensionEnrollment->employer_contribution_type ?? 'percentage'
                                        ) === 'percentage'
                                    )
                                >
                                    Percentage
                                </option>

                                <option
                                    value="fixed_amount"
                                    @selected(
                                        old(
                                            'employer_contribution_type',
                                            $employeePensionEnrollment->employer_contribution_type
                                        ) === 'fixed_amount'
                                    )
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
                                    value="{{ old(
                                        'employer_contribution_rate',
                                        $employeePensionEnrollment->employer_contribution_rate ?? '0.0000'
                                    ) }}"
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
                                    value="{{ old(
                                        'employer_fixed_amount',
                                        $employeePensionEnrollment->employer_fixed_amount ?? '0'
                                    ) }}"
                                    min="0"
                                    max="999999999999.99"
                                    step="0.01"
                                    placeholder="0.00"
                                >

                            </div>

                            <small class="kp-help">
                                Fixed amount contributed by the employer
                                under this enrollment.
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
                                    Control the enrollment status and keep
                                    relevant administrator notes.
                                </p>
                            </div>

                        </div>

                    </div>


                    <div class="kp-form-grid kp-two-columns">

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
                                    @selected(
                                        old(
                                            'is_active',
                                            $employeePensionEnrollment->is_active ? '1' : '0'
                                        ) == '1'
                                    )
                                >
                                    Active
                                </option>

                                <option
                                    value="0"
                                    @selected(
                                        old(
                                            'is_active',
                                            $employeePensionEnrollment->is_active ? '1' : '0'
                                        ) == '0'
                                    )
                                >
                                    Inactive
                                </option>
                            </select>

                            <small class="kp-help">
                                Only active enrollments should normally be
                                included in pension payroll calculations.
                            </small>

                            @error('is_active')
                                <div class="kp-field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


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
                            >{{ old('notes', $employeePensionEnrollment->notes ?? '') }}</textarea>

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
                        href="{{ route('employee-pension-enrollments.show', $employeePensionEnrollment) }}"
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

                        <span>Update Enrollment</span>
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
                            <circle cx="12" cy="8" r="3"/>
                            <path d="M5 21a7 7 0 0 1 14 0"/>
                        </svg>
                    </div>

                    <h3 id="previewEmployee">
                        Employee Pension Enrollment
                    </h3>

                    <div
                        class="kp-preview-type"
                        id="previewScheme"
                    >
                        PENSION SCHEME
                    </div>

                    <div class="kp-preview-details">

                        <div>
                            <span>Membership</span>

                            <strong id="previewMembership">
                                Not assigned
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
                            Select the correct employee before saving.
                        </li>

                        <li>
                            <span>02</span>
                            Use the membership number issued by the scheme.
                        </li>

                        <li>
                            <span>03</span>
                            Confirm the employee and employer contribution rules.
                        </li>

                        <li>
                            <span>04</span>
                            Use the actual scheme joining date.
                        </li>

                        <li>
                            <span>05</span>
                            Deactivate historical enrollments instead of deleting them.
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
                        Selecting a pension scheme loads its configured
                        contribution structure. You can override the
                        individual enrollment values where permitted.
                    </p>

                    <div class="kp-flow">

                        <div class="kp-flow-item kp-flow-current">
                            <span>1</span>
                            Employee
                        </div>

                        <div class="kp-flow-line"></div>

                        <div class="kp-flow-item">
                            <span>2</span>
                            Scheme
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

                        <strong id="qualityEmployee">
                            Complete
                        </strong>

                    </div>


                    <div class="kp-quality-item">

                        <span>Pension scheme</span>

                        <strong id="qualityScheme">
                            Complete
                        </strong>

                    </div>


                    <div class="kp-quality-item">

                        <span>Membership</span>

                        <strong id="qualityMembership">
                            Optional
                        </strong>

                    </div>


                    <div class="kp-quality-item">

                        <span>Join date</span>

                        <strong id="qualityJoinDate">
                            Complete
                        </strong>

                    </div>


                    <div class="kp-quality-item">

                        <span>Contributions</span>

                        <strong id="qualityContributions">
                            Complete
                        </strong>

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


    /* Layout */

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


    /* Payroll card */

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

        const membershipInput =
            document.getElementById('membership_number');

        const joinDateInput =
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

        const previewMembership =
            document.getElementById('previewMembership');

        const previewBasis =
            document.getElementById('previewBasis');

        const previewEmployeeContribution =
            document.getElementById('previewEmployeeContribution');

        const previewEmployerContribution =
            document.getElementById('previewEmployerContribution');

        const previewStatus =
            document.getElementById('previewStatus');


        const qualityEmployee =
            document.getElementById('qualityEmployee');

        const qualityScheme =
            document.getElementById('qualityScheme');

        const qualityMembership =
            document.getElementById('qualityMembership');

        const qualityJoinDate =
            document.getElementById('qualityJoinDate');

        const qualityContributions =
            document.getElementById('qualityContributions');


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


        function updateEmployeeFields() {

            const isPercentage =
                employeeType.value === 'percentage';

            employeeRateField.style.display =
                isPercentage ? '' : 'block';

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
                isPercentage ? '' : 'block';

            employerFixedField.style.display =
                isPercentage ? 'none' : 'block';

            employerRate.disabled =
                !isPercentage;

            employerFixed.disabled =
                isPercentage;

            updatePreview();

        }


        function getEmployeeName() {

            if (!employeeSelect.value) {
                return 'Employee Pension Enrollment';
            }

            return getSelectedText(employeeSelect);

        }


        function updatePreview() {

            previewEmployee.textContent =
                getEmployeeName();


            previewScheme.textContent =
                schemeSelect.value
                    ? getSelectedText(schemeSelect).toUpperCase()
                    : 'PENSION SCHEME';


            previewMembership.textContent =
                membershipInput.value.trim()
                    || 'Not assigned';


            const selectedScheme =
                schemeSelect.options[
                    schemeSelect.selectedIndex
                ];


            if (
                selectedScheme &&
                selectedScheme.value
            ) {

                const basis =
                    selectedScheme.dataset.basis;

                const employeeSchemeType =
                    selectedScheme.dataset.employeeType;

                const employeeSchemeRate =
                    selectedScheme.dataset.employeeRate;

                const employeeSchemeFixed =
                    selectedScheme.dataset.employeeFixed;

                const employerSchemeType =
                    selectedScheme.dataset.employerType;

                const employerSchemeRate =
                    selectedScheme.dataset.employerRate;

                const employerSchemeFixed =
                    selectedScheme.dataset.employerFixed;


                const basisLabels = {
                    pensionable_salary: 'Pensionable Salary',
                    basic_salary: 'Basic Salary',
                    gross_salary: 'Gross Salary'
                };


                previewBasis.textContent =
                    basisLabels[basis]
                    || basis
                    || 'Not specified';


                /*
                 * The enrollment values take precedence over the
                 * scheme defaults once explicitly configured.
                 */
            } else {

                previewBasis.textContent =
                    'Pensionable Salary';

            }


            previewEmployeeContribution.textContent =
                getContributionLabel(
                    employeeType.value,
                    employeeRate.value,
                    employeeFixed.value
                );


            previewEmployerContribution.textContent =
                getContributionLabel(
                    employerType.value,
                    employerRate.value,
                    employerFixed.value
                );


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
                membershipInput.value.trim()
                    ? 'Complete'
                    : 'Optional';

            qualityMembership.style.color =
                membershipInput.value.trim()
                    ? '#20845f'
                    : '#0d4154';


            qualityJoinDate.textContent =
                joinDateInput.value
                    ? 'Complete'
                    : 'Required';

            qualityJoinDate.style.color =
                joinDateInput.value
                    ? '#20845f'
                    : '#a4434b';


            qualityContributions.textContent =
                employeeType.value &&
                employerType.value
                    ? 'Complete'
                    : 'Review';

            qualityContributions.style.color =
                employeeType.value &&
                employerType.value
                    ? '#20845f'
                    : '#a4434b';

        }


        /*
         * When a scheme is selected, only populate contribution
         * settings if the user has not already changed them during
         * the current edit session.
         */
        let employeeContributionManuallyChanged = false;
        let employerContributionManuallyChanged = false;


        function loadSchemeDefaults() {

            const option =
                schemeSelect.options[
                    schemeSelect.selectedIndex
                ];

            if (!option || !option.value) {
                updatePreview();
                return;
            }


            if (!employeeContributionManuallyChanged) {

                if (option.dataset.employeeType) {

                    employeeType.value =
                        option.dataset.employeeType;

                }

                if (
                    option.dataset.employeeRate !== undefined &&
                    option.dataset.employeeRate !== ''
                ) {

                    employeeRate.value =
                        option.dataset.employeeRate;

                }

                if (
                    option.dataset.employeeFixed !== undefined &&
                    option.dataset.employeeFixed !== ''
                ) {

                    employeeFixed.value =
                        option.dataset.employeeFixed;

                }

            }


            if (!employerContributionManuallyChanged) {

                if (option.dataset.employerType) {

                    employerType.value =
                        option.dataset.employerType;

                }

                if (
                    option.dataset.employerRate !== undefined &&
                    option.dataset.employerRate !== ''
                ) {

                    employerRate.value =
                        option.dataset.employerRate;

                }

                if (
                    option.dataset.employerFixed !== undefined &&
                    option.dataset.employerFixed !== ''
                ) {

                    employerFixed.value =
                        option.dataset.employerFixed;

                }

            }


            updateEmployeeFields();
            updateEmployerFields();
            updatePreview();

        }


        employeeSelect.addEventListener(
            'change',
            updatePreview
        );


        schemeSelect.addEventListener(
            'change',
            loadSchemeDefaults
        );


        membershipInput.addEventListener(
            'input',
            updatePreview
        );


        joinDateInput.addEventListener(
            'change',
            updatePreview
        );


        employeeType.addEventListener(
            'change',
            function () {

                employeeContributionManuallyChanged = true;

                updateEmployeeFields();

            }
        );


        employeeRate.addEventListener(
            'input',
            function () {

                employeeContributionManuallyChanged = true;

                updatePreview();

            }
        );


        employeeFixed.addEventListener(
            'input',
            function () {

                employeeContributionManuallyChanged = true;

                updatePreview();

            }
        );


        employerType.addEventListener(
            'change',
            function () {

                employerContributionManuallyChanged = true;

                updateEmployerFields();

            }
        );


        employerRate.addEventListener(
            'input',
            function () {

                employerContributionManuallyChanged = true;

                updatePreview();

            }
        );


        employerFixed.addEventListener(
            'input',
            function () {

                employerContributionManuallyChanged = true;

                updatePreview();

            }
        );


        statusSelect.addEventListener(
            'change',
            updatePreview
        );


        /*
         * Existing enrollment values must remain intact on initial
         * page load. Therefore we do not call loadSchemeDefaults()
         * automatically.
         */
        updateEmployeeFields();
        updateEmployerFields();
        updatePreview();

    });

</script>

</x-app-layout>
