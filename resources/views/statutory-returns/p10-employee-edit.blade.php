<x-app-layout title="P10 Employee Review" pageTitle="P10 Employee Review">

    @php
        $money = fn ($value) => 'KSh ' . number_format((float) $value, 2);

        $pwdValue = old(
            'is_person_with_disability',
            $employee->getRawOriginal('is_person_with_disability')
        );

        $confirmations = old(
            'review_confirmations',
            $employee->review_confirmations ?? []
        );

        $validationErrors = $employee->validation_errors ?? [];

        if (! is_array($validationErrors)) {
            $validationErrors = [];
        }

        /*
         * The controller stores confirmation keys without the
         * "confirm_" prefix. Map form names to stored keys.
         */
        $confirmationKeys = [
            'confirm_identity' => 'identity',
            'confirm_benefits' => 'benefits',
            'confirm_deductions' => 'deductions',
            'confirm_self_assessed_paye' => 'self_assessed_paye',
        ];

        $isConfirmed = function ($key) use ($confirmations, $confirmationKeys) {
            $storedKey = $confirmationKeys[$key] ?? $key;

            return (bool) old(
                $key,
                $confirmations[$storedKey] ?? $confirmations[$key] ?? false
            );
        };

        $employeeType = old('employee_type', $employee->employee_type);
    @endphp

    <div class="p10-employee-page">

        <style>
            .p10-employee-page {
                color: #263b42;
                font-size: 16px;
                padding: 8px 0 30px;
            }

            .p10-edit-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 20px;
                flex-wrap: wrap;
                margin-bottom: 22px;
            }

            .p10-edit-header h1 {
                margin: 5px 0;
                font-size: 25px;
                font-weight: 750;
                color: #0d4154;
            }

            .p10-edit-header p {
                margin: 5px 0 0;
                color: #64747a;
            }

            .p10-edit-eyebrow {
                color: #0d4154;
                font-size: 12px;
                font-weight: 750;
                letter-spacing: .08em;
            }

            .p10-edit-card {
                background: #fff;
                border: 1px solid #dce5e8;
                border-radius: 10px;
                padding: 22px;
                margin-bottom: 18px;
            }

            .p10-edit-card h2 {
                color: #0d4154;
                font-size: 18px;
                font-weight: 750;
                margin: 0 0 5px;
            }

            .p10-edit-description {
                color: #718087;
                font-size: 14px;
                margin-bottom: 18px;
            }

            .p10-edit-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .p10-edit-field label {
                display: block;
                font-size: 14px;
                font-weight: 650;
                margin-bottom: 6px;
                color: #344c54;
            }

            .p10-edit-field input,
            .p10-edit-field select,
            .p10-edit-field textarea {
                width: 100%;
                min-height: 43px;
                border: 1px solid #cbd7db;
                border-radius: 6px;
                padding: 9px 11px;
                color: #243b43;
                background: #fff;
                font-size: 15px;
            }

            .p10-edit-field textarea {
                min-height: 100px;
                resize: vertical;
            }

            .p10-edit-field input:focus,
            .p10-edit-field select:focus,
            .p10-edit-field textarea:focus {
                outline: 2px solid #c5dce3;
                border-color: #0d4154;
            }

            .p10-edit-error {
                color: #b42318;
                font-size: 13px;
                margin-top: 5px;
            }

            .p10-edit-help {
                color: #77868b;
                font-size: 12px;
                margin-top: 5px;
            }

            .p10-edit-readonly {
                background: #f3f6f7 !important;
                color: #52636a !important;
            }

            .p10-edit-notice {
                border: 1px solid #e5d9b5;
                background: #fffaf0;
                color: #72551b;
                border-radius: 7px;
                padding: 13px 15px;
                margin-bottom: 18px;
                font-size: 14px;
            }

            .p10-edit-warning {
                border: 1px solid #f0c8c5;
                background: #fff5f4;
                color: #8f2922;
                border-radius: 7px;
                padding: 14px 16px;
                margin-bottom: 18px;
                font-size: 14px;
            }

            .p10-edit-warning ul {
                margin: 9px 0 0;
                padding-left: 20px;
            }

            .p10-edit-warning li {
                margin-bottom: 5px;
            }

            .p10-confirmation-list {
                display: grid;
                gap: 13px;
            }

            .p10-confirmation-item {
                display: flex;
                align-items: flex-start;
                gap: 11px;
                padding: 13px 14px;
                border: 1px solid #dce5e8;
                border-radius: 7px;
                background: #f9fbfc;
            }

            .p10-confirmation-item input {
                width: 17px;
                height: 17px;
                min-height: auto;
                margin-top: 3px;
                accent-color: #0d4154;
                flex-shrink: 0;
            }

            .p10-confirmation-item label {
                margin: 0;
                font-size: 14px;
                font-weight: 500;
                line-height: 1.55;
                cursor: pointer;
            }

            .p10-confirmation-item strong {
                display: block;
                color: #263b42;
                margin-bottom: 3px;
            }

            .p10-edit-actions {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
                margin-top: 20px;
            }

            .p10-edit-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 42px;
                border-radius: 6px;
                padding: 9px 17px;
                text-decoration: none;
                font-size: 14px;
                font-weight: 700;
                border: 1px solid transparent;
                cursor: pointer;
            }

            .p10-edit-btn-primary {
                color: #fff;
                background: #0d4154;
            }

            .p10-edit-btn-secondary {
                color: #0d4154;
                background: #fff;
                border-color: #cbd7db;
            }

            .p10-edit-btn:hover {
                opacity: .9;
            }

            @media (max-width: 700px) {
                .p10-edit-grid {
                    grid-template-columns: 1fr;
                }

                .p10-edit-card {
                    padding: 16px;
                }
            }
        </style>

        {{-- PAGE HEADER --}}
        <div class="p10-edit-header">
            <div>
                <div class="p10-edit-eyebrow">
                    PAYROLL COMPLIANCE / P10 / EMPLOYEE REVIEW
                </div>

                <h1>{{ $employee->employee_name }}</h1>

                <p>
                    Review and update this employee's P10 information.
                </p>
            </div>

            <a
                href="{{ route('statutory-returns.p10-review', $statutoryReturn) }}"
                class="p10-edit-btn p10-edit-btn-secondary"
            >
                Back to P10 Review
            </a>
        </div>

        {{-- IMPORTANT NOTICE --}}
        <div class="p10-edit-notice">
            <strong>Important:</strong>
            This review does not change the original posted payroll figures.
            Confirm employee information against supporting records before
            saving. Saving this form updates the employee review and its
            validation warnings; it does not submit the P10 return to KRA.
        </div>

        {{-- EXISTING WARNINGS --}}
        @if (count($validationErrors))
            <div class="p10-edit-warning">
                <strong>Outstanding review items</strong>

                <ul>
                    @foreach ($validationErrors as $warning)
                        <li>{{ $warning }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('statutory-returns.p10-employee.update', [$statutoryReturn, $employee]) }}"
        >
            @csrf
            @method('PUT')

            {{-- 1. EMPLOYEE IDENTIFICATION --}}
            <section class="p10-edit-card">
                <h2>1. Employee identification</h2>

                <p class="p10-edit-description">
                    Confirm the employee's identity and tax classification.
                </p>

                <div class="p10-edit-grid">

                    <div class="p10-edit-field">
                        <label>Employee name</label>

                        <input
                            type="text"
                            value="{{ $employee->employee_name }}"
                            readonly
                            class="p10-edit-readonly"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label>Employee number</label>

                        <input
                            type="text"
                            value="{{ $employee->statutoryReturnItem?->employee_number ?? 'Not available' }}"
                            readonly
                            class="p10-edit-readonly"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label for="employee_pin">KRA PIN</label>

                        <input
                            id="employee_pin"
                            name="employee_pin"
                            type="text"
                            maxlength="30"
                            value="{{ old('employee_pin', $employee->employee_pin) }}"
                        >

                        @error('employee_pin')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="resident_status">Resident status</label>

                        <select id="resident_status" name="resident_status">
                            <option value="">Not yet confirmed</option>

                            <option
                                value="resident"
                                @selected(old('resident_status', $employee->resident_status) === 'resident')
                            >
                                Resident
                            </option>

                            <option
                                value="non_resident"
                                @selected(old('resident_status', $employee->resident_status) === 'non_resident')
                            >
                                Non-resident
                            </option>
                        </select>

                        @error('resident_status')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- EMPLOYEE TYPE DROPDOWN --}}
                    <div class="p10-edit-field">
                        <label for="employee_type">
                            Type of employee
                        </label>

                        <select
                            id="employee_type"
                            name="employee_type"
                        >
                            <option value="">
                                Select employee type
                            </option>

                            <option
                                value="primary"
                                @selected($employeeType === 'primary')
                            >
                                Primary Employee
                            </option>

                            <option
                                value="secondary"
                                @selected($employeeType === 'secondary')
                            >
                                Secondary Employee
                            </option>
                        </select>

                        <div class="p10-edit-help">
                            Select the employee's correct classification
                            based on the employer's payroll records.
                        </div>

                        @error('employee_type')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- DISABILITY STATUS --}}
                    <div class="p10-edit-field">
                        <label for="is_person_with_disability">
                            Person with disability status
                        </label>

                        <select
                            id="is_person_with_disability"
                            name="is_person_with_disability"
                        >
                            <option
                                value=""
                                @selected($pwdValue === null || $pwdValue === '')
                            >
                                Not yet confirmed
                            </option>

                            <option
                                value="1"
                                @selected((string) $pwdValue === '1')
                            >
                                Yes
                            </option>

                            <option
                                value="0"
                                @selected((string) $pwdValue === '0')
                            >
                                No
                            </option>
                        </select>

                        @error('is_person_with_disability')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="exemption_certificate_number">
                            Exemption certificate number
                        </label>

                        <input
                            id="exemption_certificate_number"
                            name="exemption_certificate_number"
                            type="text"
                            maxlength="100"
                            value="{{ old('exemption_certificate_number', $employee->exemption_certificate_number) }}"
                        >

                        @error('exemption_certificate_number')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- 2. BENEFITS AND HOUSING --}}
            <section class="p10-edit-card">
                <h2>2. Benefits and housing information</h2>

                <p class="p10-edit-description">
                    Enter amounts only where supported by employer records.
                    Do not estimate missing benefits.
                </p>

                <div class="p10-edit-grid">

                    <div class="p10-edit-field">
                        <label for="car_benefit">Car benefit (KSh)</label>

                        <input
                            id="car_benefit"
                            name="car_benefit"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('car_benefit', $employee->car_benefit) }}"
                            required
                        >

                        @error('car_benefit')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="meals_benefit">Meals benefit (KSh)</label>

                        <input
                            id="meals_benefit"
                            name="meals_benefit"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('meals_benefit', $employee->meals_benefit) }}"
                            required
                        >

                        @error('meals_benefit')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="other_non_cash_benefits">
                            Other non-cash benefits (KSh)
                        </label>

                        <input
                            id="other_non_cash_benefits"
                            name="other_non_cash_benefits"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('other_non_cash_benefits', $employee->other_non_cash_benefits) }}"
                            required
                        >

                        @error('other_non_cash_benefits')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="housing_type">Housing type</label>

                        <input
                            id="housing_type"
                            name="housing_type"
                            type="text"
                            maxlength="50"
                            placeholder="Enter confirmed housing arrangement"
                            value="{{ old('housing_type', $employee->housing_type) }}"
                        >

                        @error('housing_type')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="housing_benefit">
                            Housing benefit (KSh)
                        </label>

                        <input
                            id="housing_benefit"
                            name="housing_benefit"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('housing_benefit', $employee->housing_benefit) }}"
                            required
                        >

                        @error('housing_benefit')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="other_benefits">Other benefits (KSh)</label>

                        <input
                            id="other_benefits"
                            name="other_benefits"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('other_benefits', $employee->other_benefits) }}"
                            required
                        >

                        @error('other_benefits')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- 3. ADDITIONAL DEDUCTIONS --}}
            <section class="p10-edit-card">
                <h2>3. Additional deductions and tax information</h2>

                <p class="p10-edit-description">
                    Complete these fields only when the supporting records
                    have been checked.
                </p>

                <div class="p10-edit-grid">

                    <div class="p10-edit-field">
                        <label for="other_pension_contribution">
                            Other pension contribution (KSh)
                        </label>

                        <input
                            id="other_pension_contribution"
                            name="other_pension_contribution"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('other_pension_contribution', $employee->other_pension_contribution) }}"
                            required
                        >

                        @error('other_pension_contribution')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="post_retirement_medical_fund">
                            Post-retirement medical fund (KSh)
                        </label>

                        <input
                            id="post_retirement_medical_fund"
                            name="post_retirement_medical_fund"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('post_retirement_medical_fund', $employee->post_retirement_medical_fund) }}"
                            required
                        >

                        @error('post_retirement_medical_fund')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="mortgage_interest">
                            Mortgage interest (KSh)
                        </label>

                        <input
                            id="mortgage_interest"
                            name="mortgage_interest"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('mortgage_interest', $employee->mortgage_interest) }}"
                            required
                        >

                        @error('mortgage_interest')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p10-edit-field">
                        <label for="self_assessed_paye_tax">
                            Self-assessed PAYE (KSh)
                        </label>

                        <input
                            id="self_assessed_paye_tax"
                            name="self_assessed_paye_tax"
                            type="number"
                            min="0"
                            step="0.01"
                            value="{{ old('self_assessed_paye_tax', $employee->self_assessed_paye_tax) }}"
                            required
                        >

                        @error('self_assessed_paye_tax')
                            <div class="p10-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- 4. ORIGINAL PAYROLL FIGURES --}}
            <section class="p10-edit-card">
                <h2>4. Original payroll figures</h2>

                <p class="p10-edit-description">
                    These figures are read-only and remain linked to the
                    posted payroll run.
                </p>

                <div class="p10-edit-grid">

                    <div class="p10-edit-field">
                        <label>Total cash pay</label>
                        <input
                            class="p10-edit-readonly"
                            readonly
                            value="{{ $money($employee->total_cash_pay) }}"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label>Total gross pay</label>
                        <input
                            class="p10-edit-readonly"
                            readonly
                            value="{{ $money($employee->total_gross_pay) }}"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label>Taxable pay</label>
                        <input
                            class="p10-edit-readonly"
                            readonly
                            value="{{ $money($employee->taxable_pay) }}"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label>PAYE tax</label>
                        <input
                            class="p10-edit-readonly"
                            readonly
                            value="{{ $money($employee->paye_tax) }}"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label>SHIF contribution</label>
                        <input
                            class="p10-edit-readonly"
                            readonly
                            value="{{ $money($employee->shif_contribution) }}"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label>NSSF contribution</label>
                        <input
                            class="p10-edit-readonly"
                            readonly
                            value="{{ $money($employee->nssf_contribution) }}"
                        >
                    </div>

                    <div class="p10-edit-field">
                        <label>Affordable Housing Levy</label>
                        <input
                            class="p10-edit-readonly"
                            readonly
                            value="{{ $money($employee->affordable_housing_levy) }}"
                        >
                    </div>

                </div>
            </section>

            {{-- 5. REVIEW CONFIRMATIONS --}}
            <section class="p10-edit-card">
                <h2>5. Review confirmations</h2>

                <p class="p10-edit-description">
                    Tick each item only after checking the relevant employer
                    records. These confirmations are used when rebuilding
                    this employee's validation warnings.
                </p>

                <div class="p10-confirmation-list">

                    <div class="p10-confirmation-item">
                        <input
                            type="checkbox"
                            id="confirm_identity"
                            name="confirm_identity"
                            value="1"
                            @checked($isConfirmed('confirm_identity'))
                        >

                        <label for="confirm_identity">
                            <strong>Employee identity and classification</strong>
                            I have checked the employee's KRA PIN, resident
                            status, employee classification and disability
                            status against the available records.
                        </label>
                    </div>

                    <div class="p10-confirmation-item">
                        <input
                            type="checkbox"
                            id="confirm_benefits"
                            name="confirm_benefits"
                            value="1"
                            @checked($isConfirmed('confirm_benefits'))
                        >

                        <label for="confirm_benefits">
                            <strong>Benefits and housing</strong>
                            I have checked whether car, meals, non-cash,
                            housing and other benefits apply, and entered
                            supported amounts.
                        </label>
                    </div>

                    <div class="p10-confirmation-item">
                        <input
                            type="checkbox"
                            id="confirm_deductions"
                            name="confirm_deductions"
                            value="1"
                            @checked($isConfirmed('confirm_deductions'))
                        >

                        <label for="confirm_deductions">
                            <strong>Additional deductions</strong>
                            I have checked pension, post-retirement medical
                            fund and mortgage interest information against
                            supporting records.
                        </label>
                    </div>

                    <div class="p10-confirmation-item">
                        <input
                            type="checkbox"
                            id="confirm_self_assessed_paye"
                            name="confirm_self_assessed_paye"
                            value="1"
                            @checked($isConfirmed('confirm_self_assessed_paye'))
                        >

                        <label for="confirm_self_assessed_paye">
                            <strong>Self-assessed PAYE</strong>
                            I have checked whether self-assessed PAYE applies
                            and entered the correct amount where applicable.
                        </label>
                    </div>

                </div>
            </section>

            {{-- 6. REVIEW NOTES --}}
            <section class="p10-edit-card">
                <h2>6. Review notes</h2>

                <p class="p10-edit-description">
                    Record the source or explanation for information entered.
                </p>

                <div class="p10-edit-field">
                    <label for="notes">Notes</label>

                    <textarea
                        id="notes"
                        name="notes"
                        maxlength="5000"
                        placeholder="Record supporting information or outstanding questions..."
                    >{{ old('notes', $employee->notes) }}</textarea>

                    @error('notes')
                        <div class="p10-edit-error">{{ $message }}</div>
                    @enderror
                </div>
            </section>

            {{-- FORM ACTIONS --}}
            <div class="p10-edit-actions">

                <a
                    href="{{ route('statutory-returns.p10-review', $statutoryReturn) }}"
                    class="p10-edit-btn p10-edit-btn-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="p10-edit-btn p10-edit-btn-primary"
                >
                    Save Employee Review
                </button>

            </div>

        </form>

    </div>

</x-app-layout>