<x-app-layout title="Create Position" pageTitle="Create Position">

    <div class="kp-position-create">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div>
                <div class="kp-eyebrow">HUMAN RESOURCES / POSITIONS</div>

                <h1>Create Position</h1>

                <p>
                    Define a new organizational position, employment category
                    and reference salary range.
                </p>
            </div>

            <div class="kp-header-actions">

                <a href="{{ route('positions.index') }}" class="kp-btn kp-btn-secondary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>

                    <span>Back to Positions</span>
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
            action="{{ route('positions.store') }}"
            id="positionForm"
        >
            @csrf

            <div class="kp-form-layout">

                {{-- ========================================================
                     MAIN FORM
                ========================================================= --}}
                <div class="kp-main-column">

                    {{-- ----------------------------------------------------
                         ORGANIZATIONAL ASSIGNMENT
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M3 21h18"/>
                                        <path d="M5 21V7l7-4 7 4v14"/>
                                        <path d="M9 21v-4h6v4"/>
                                        <path d="M8 10h.01M12 10h.01M16 10h.01"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Organizational Assignment</h2>

                                    <p>
                                        Select the company and department where
                                        this position belongs.
                                    </p>
                                </div>

                            </div>

                            <span class="kp-required-note">
                                * Required
                            </span>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="company_id">
                                    Company <span>*</span>
                                </label>

                                <select
                                    id="company_id"
                                    name="company_id"
                                    required
                                >
                                    <option value="">
                                        Select company
                                    </option>

                                    @foreach($companies as $company)

                                        <option
                                            value="{{ $company->id }}"
                                            @selected((string) old('company_id') === (string) $company->id)
                                        >
                                            {{ $company->trading_name ?: $company->name }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('company_id')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="department_id">
                                    Department
                                </label>

                                <select
                                    id="department_id"
                                    name="department_id"
                                >
                                    <option value="">
                                        No department / General
                                    </option>

                                    @foreach($departments as $department)

                                        <option
                                            value="{{ $department->id }}"
                                            data-company="{{ $department->company_id }}"
                                            @selected((string) old('department_id') === (string) $department->id)
                                        >
                                            {{ $department->name }}
                                            @if($department->code)
                                                — {{ strtoupper($department->code) }}
                                            @endif
                                        </option>

                                    @endforeach

                                </select>

                                <small class="kp-help">
                                    Departments are filtered according to
                                    the selected company.
                                </small>

                                @error('department_id')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                         POSITION INFORMATION
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="15" rx="2"/>
                                        <path d="M8 5V3h8v2"/>
                                        <path d="M8 10h8M8 14h5"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Position Information</h2>

                                    <p>
                                        Define the position title and internal
                                        organizational identifiers.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field kp-field-wide">

                                <label for="title">
                                    Position Title <span>*</span>
                                </label>

                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}"
                                    maxlength="255"
                                    placeholder="e.g. Finance Manager"
                                    required
                                >

                                <small class="kp-help">
                                    Use the official job title used by the company.
                                </small>

                                @error('title')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="code">
                                    Position Code
                                </label>

                                <input
                                    type="text"
                                    id="code"
                                    name="code"
                                    value="{{ old('code') }}"
                                    maxlength="50"
                                    placeholder="e.g. FIN-MGR"
                                    style="text-transform: uppercase;"
                                >

                                <small class="kp-help">
                                    Optional internal code. Letters, numbers,
                                    hyphens and underscores are allowed.
                                </small>

                                @error('code')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label for="job_level">
                                    Job Level / Grade
                                </label>

                                <input
                                    type="text"
                                    id="job_level"
                                    name="job_level"
                                    value="{{ old('job_level') }}"
                                    maxlength="100"
                                    placeholder="e.g. Grade 6 / Management"
                                >

                                <small class="kp-help">
                                    Optional grade, level or organizational band.
                                </small>

                                @error('job_level')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field kp-field-full">

                                <label for="description">
                                    Position Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    maxlength="5000"
                                    placeholder="Describe the responsibilities, purpose and scope of this position..."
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
                         EMPLOYMENT & SALARY
                    ----------------------------------------------------- --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 1v22"/>
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Employment &amp; Salary Reference</h2>

                                    <p>
                                        Define the employment category and optional
                                        salary range for this position.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="employment_category">
                                    Employment Category <span>*</span>
                                </label>

                                <select
                                    id="employment_category"
                                    name="employment_category"
                                    required
                                >
                                    <option value="">
                                        Select category
                                    </option>

                                    <option
                                        value="permanent"
                                        @selected(old('employment_category', 'permanent') === 'permanent')
                                    >
                                        Permanent
                                    </option>

                                    <option
                                        value="contract"
                                        @selected(old('employment_category') === 'contract')
                                    >
                                        Contract
                                    </option>

                                    <option
                                        value="temporary"
                                        @selected(old('employment_category') === 'temporary')
                                    >
                                        Temporary
                                    </option>

                                    <option
                                        value="casual"
                                        @selected(old('employment_category') === 'casual')
                                    >
                                        Casual
                                    </option>

                                    <option
                                        value="intern"
                                        @selected(old('employment_category') === 'intern')
                                    >
                                        Intern
                                    </option>

                                    <option
                                        value="part_time"
                                        @selected(old('employment_category') === 'part_time')
                                    >
                                        Part-time
                                    </option>

                                </select>

                                @error('employment_category')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field">

                                <label>
                                    Salary Range
                                </label>

                                <div class="kp-salary-inputs">

                                    <div class="kp-money-input">
                                        <span>KSh</span>

                                        <input
                                            type="number"
                                            id="minimum_salary"
                                            name="minimum_salary"
                                            value="{{ old('minimum_salary') }}"
                                            min="0"
                                            max="999999999999.99"
                                            step="0.01"
                                            placeholder="Minimum"
                                        >
                                    </div>

                                    <span class="kp-range-separator">to</span>

                                    <div class="kp-money-input">
                                        <span>KSh</span>

                                        <input
                                            type="number"
                                            id="maximum_salary"
                                            name="maximum_salary"
                                            value="{{ old('maximum_salary') }}"
                                            min="0"
                                            max="999999999999.99"
                                            step="0.01"
                                            placeholder="Maximum"
                                        >
                                    </div>

                                </div>

                                <small class="kp-help">
                                    This is a reference range. Actual employee
                                    remuneration will be configured later.
                                </small>

                                @error('minimum_salary')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @error('maximum_salary')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        <div class="kp-salary-note">

                            <div class="kp-note-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v8M9.5 10.5c0-1 1-2 2.5-2s2.5 1 2.5 2-1 2-2.5 2-2.5 1-2.5 2 1 2 2.5 2 2.5-1 2.5-2"/>
                                </svg>
                            </div>

                            <div>
                                <strong>Salary structure integration</strong>

                                <p>
                                    The position's salary range is only a planning
                                    reference. The Salary Structures module will
                                    later allow basic salary, allowances, benefits,
                                    deductions and employee-specific pay rules
                                    to be configured.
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
                                        Control whether this position is currently
                                        available for use.
                                    </p>
                                </div>

                            </div>

                        </div>


                        <div class="kp-form-grid kp-two-columns">

                            <div class="kp-field">

                                <label for="is_active">
                                    Position Status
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
                                    Active positions are available for future
                                    employee assignments.
                                </small>

                                @error('is_active')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <div class="kp-field kp-field-full">

                                <label for="notes">
                                    Internal Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="4"
                                    maxlength="5000"
                                    placeholder="Add any internal notes about this position..."
                                >{{ old('notes') }}</textarea>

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
                            href="{{ route('positions.index') }}"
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

                            <span>Create Position</span>
                        </button>

                    </div>

                </div>


                {{-- ========================================================
                     SIDEBAR
                ========================================================= --}}
                <aside class="kp-sidebar-column">

                    {{-- Position Preview --}}
                    <div class="kp-side-card kp-preview-card">

                        <div class="kp-side-label">
                            LIVE PREVIEW
                        </div>

                        <div class="kp-preview-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="15" rx="2"/>
                                <path d="M8 5V3h8v2"/>
                                <path d="M8 10h8M8 14h5"/>
                            </svg>
                        </div>

                        <h3 id="previewTitle">
                            Position Title
                        </h3>

                        <div
                            class="kp-preview-code"
                            id="previewCode"
                        >
                            NO CODE
                        </div>

                        <div class="kp-preview-details">

                            <div>
                                <span>Company</span>
                                <strong id="previewCompany">
                                    Not selected
                                </strong>
                            </div>

                            <div>
                                <span>Department</span>
                                <strong id="previewDepartment">
                                    General
                                </strong>
                            </div>

                            <div>
                                <span>Employment</span>
                                <strong id="previewEmployment">
                                    Permanent
                                </strong>
                            </div>

                            <div>
                                <span>Job Level</span>
                                <strong id="previewLevel">
                                    Not specified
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


                    {{-- Position Guidelines --}}
                    <div class="kp-side-card">

                        <div class="kp-side-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v8M12 5h.01"/>
                            </svg>

                            Position Guidelines
                        </div>

                        <ul class="kp-guidelines">

                            <li>
                                <span>01</span>
                                Use a clear official job title.
                            </li>

                            <li>
                                <span>02</span>
                                Use a consistent internal code where applicable.
                            </li>

                            <li>
                                <span>03</span>
                                Assign the correct department and company.
                            </li>

                            <li>
                                <span>04</span>
                                Use salary ranges only as reference values.
                            </li>

                            <li>
                                <span>05</span>
                                Keep inactive positions for historical records.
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
                            Positions form part of the employee structure.
                            Once Employees and Salary Structures are built,
                            employees will be linked to positions and their
                            payroll records will inherit the appropriate
                            organizational context.
                        </p>

                        <div class="kp-flow">

                            <div class="kp-flow-item kp-flow-current">
                                <span>1</span>
                                Position
                            </div>

                            <div class="kp-flow-line"></div>

                            <div class="kp-flow-item">
                                <span>2</span>
                                Employee
                            </div>

                            <div class="kp-flow-line"></div>

                            <div class="kp-flow-item">
                                <span>3</span>
                                Salary
                            </div>

                            <div class="kp-flow-line"></div>

                            <div class="kp-flow-item">
                                <span>4</span>
                                Payroll
                            </div>

                        </div>

                    </div>


                    {{-- Data Quality --}}
                    <div class="kp-side-card kp-quality-card">

                        <div class="kp-side-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>

                            Data Quality
                        </div>

                        <div class="kp-quality-item">
                            <span>Company</span>
                            <strong id="qualityCompany">Required</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Position title</span>
                            <strong id="qualityTitle">Required</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Employment category</span>
                            <strong id="qualityEmployment">Required</strong>
                        </div>

                        <div class="kp-quality-item">
                            <span>Salary range</span>
                            <strong id="qualitySalary">Optional</strong>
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
        .kp-position-create {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: #18313b;
            font-size: 16px;
        }

        .kp-position-create *,
        .kp-position-create *::before,
        .kp-position-create *::after {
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


        /* Form grid */
        .kp-form-grid {
            display: grid;
            gap: 15px;
        }

        .kp-two-columns {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-field-wide {
            grid-column: span 1;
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
            transition: border-color .18s ease, box-shadow .18s ease;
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


        /* Salary */
        .kp-salary-inputs {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kp-money-input {
            position: relative;
            flex: 1;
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

        .kp-range-separator {
            color: #7d8e94;
            font-size: 14px;
        }

        .kp-salary-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 17px;
            padding: 12px 13px;
            background: #f3f8f9;
            border: 1px solid #d8e7ea;
            border-radius: 8px;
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

        .kp-salary-note strong {
            display: block;
            margin-bottom: 2px;
            color: #294852;
            font-size: 14px;
        }

        .kp-salary-note p {
            margin: 0;
            color: #6c8088;
            font-size: 13px;
            line-height: 1.5;
        }


        /* Form actions */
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

        .kp-preview-code {
            display: inline-flex;
            padding: 4px 7px;
            color: #0d4154;
            background: #f1f6f7;
            border: 1px solid #d9e6e9;
            border-radius: 5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            font-weight: 800;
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
            max-width: 170px;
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


        /* Side title */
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


        /* Payroll */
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
        .kp-quality-card {
            background: #fff;
        }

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
                grid-template-columns: minmax(0, 1fr) 290px;
            }
        }

        @media (max-width: 950px) {
            .kp-form-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-column {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-preview-card {
                grid-column: span 2;
            }
        }

        @media (max-width: 720px) {
            .kp-position-create {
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

            .kp-salary-inputs {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-range-separator {
                display: none;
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
         LIVE PREVIEW / DEPARTMENT FILTER
    ================================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const companySelect = document.getElementById('company_id');
            const departmentSelect = document.getElementById('department_id');
            const titleInput = document.getElementById('title');
            const codeInput = document.getElementById('code');
            const levelInput = document.getElementById('job_level');
            const employmentSelect = document.getElementById('employment_category');
            const statusSelect = document.getElementById('is_active');
            const minimumSalary = document.getElementById('minimum_salary');
            const maximumSalary = document.getElementById('maximum_salary');
            const description = document.getElementById('description');

            const previewTitle = document.getElementById('previewTitle');
            const previewCode = document.getElementById('previewCode');
            const previewCompany = document.getElementById('previewCompany');
            const previewDepartment = document.getElementById('previewDepartment');
            const previewEmployment = document.getElementById('previewEmployment');
            const previewLevel = document.getElementById('previewLevel');
            const previewStatus = document.getElementById('previewStatus');

            const qualityCompany = document.getElementById('qualityCompany');
            const qualityTitle = document.getElementById('qualityTitle');
            const qualityEmployment = document.getElementById('qualityEmployment');
            const qualitySalary = document.getElementById('qualitySalary');

            const descriptionCount = document.getElementById('descriptionCount');

            const departmentOptions = Array.from(
                departmentSelect.querySelectorAll('option[data-company]')
            );

            function filterDepartments() {
                const companyId = companySelect.value;

                departmentOptions.forEach(function (option) {

                    const belongsToCompany =
                        !companyId ||
                        option.dataset.company === companyId;

                    option.hidden = !belongsToCompany;

                    if (!belongsToCompany && option.selected) {
                        option.selected = false;
                    }
                });

                updatePreview();
            }


            function updatePreview() {

                const title =
                    titleInput.value.trim() || 'Position Title';

                const code =
                    codeInput.value.trim().toUpperCase() || 'NO CODE';

                const companyOption =
                    companySelect.options[companySelect.selectedIndex];

                const departmentOption =
                    departmentSelect.options[departmentSelect.selectedIndex];

                const employmentOption =
                    employmentSelect.options[
                        employmentSelect.selectedIndex
                    ];

                const level =
                    levelInput.value.trim() || 'Not specified';

                const company =
                    companySelect.value
                        ? companyOption.text.trim()
                        : 'Not selected';

                const department =
                    departmentSelect.value
                        ? departmentOption.text.trim()
                        : 'General';

                const employment =
                    employmentSelect.value
                        ? employmentOption.text.trim()
                        : 'Permanent';

                previewTitle.textContent = title;
                previewCode.textContent = code;
                previewCompany.textContent = company;
                previewDepartment.textContent = department;
                previewEmployment.textContent = employment;
                previewLevel.textContent = level;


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


                qualityCompany.textContent =
                    companySelect.value ? 'Complete' : 'Required';

                qualityCompany.style.color =
                    companySelect.value ? '#20845f' : '#a4434b';


                qualityTitle.textContent =
                    titleInput.value.trim() ? 'Complete' : 'Required';

                qualityTitle.style.color =
                    titleInput.value.trim()
                        ? '#20845f'
                        : '#a4434b';


                qualityEmployment.textContent =
                    employmentSelect.value ? 'Complete' : 'Required';

                qualityEmployment.style.color =
                    employmentSelect.value
                        ? '#20845f'
                        : '#a4434b';


                qualitySalary.textContent =
                    minimumSalary.value || maximumSalary.value
                        ? 'Provided'
                        : 'Optional';

                qualitySalary.style.color =
                    minimumSalary.value || maximumSalary.value
                        ? '#20845f'
                        : '#0d4154';
            }


            function updateDescriptionCount() {
                descriptionCount.textContent =
                    description.value.length;
            }


            companySelect.addEventListener(
                'change',
                filterDepartments
            );

            titleInput.addEventListener(
                'input',
                updatePreview
            );

            codeInput.addEventListener(
                'input',
                function () {
                    this.value =
                        this.value
                            .toUpperCase()
                            .replace(/\s+/g, '-');

                    updatePreview();
                }
            );

            levelInput.addEventListener(
                'input',
                updatePreview
            );

            departmentSelect.addEventListener(
                'change',
                updatePreview
            );

            employmentSelect.addEventListener(
                'change',
                updatePreview
            );

            statusSelect.addEventListener(
                'change',
                updatePreview
            );

            minimumSalary.addEventListener(
                'input',
                updatePreview
            );

            maximumSalary.addEventListener(
                'input',
                updatePreview
            );

            description.addEventListener(
                'input',
                updateDescriptionCount
            );


            filterDepartments();
            updatePreview();
            updateDescriptionCount();

        });
    </script>

</x-app-layout>