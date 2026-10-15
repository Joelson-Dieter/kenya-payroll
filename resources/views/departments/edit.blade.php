<x-app-layout title="Edit Department" pageTitle="Edit Department">

<div class="kp-department-form-page">

    {{-- ============================================================
        PAGE HEADER
    ============================================================= --}}
    <div class="kp-page-header">

        <div class="kp-page-heading">

            <div class="kp-eyebrow">
                HUMAN RESOURCES / DEPARTMENTS
            </div>

            <h1>Edit Department</h1>

            <p>
                Update the department's organizational details, company,
                operational status and internal administrative notes.
            </p>

        </div>

        <div class="kp-page-actions">

            <a href="{{ route('departments.show', $department) }}"
               class="kp-btn kp-btn-secondary">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19 12H5"/>
                    <path d="m12 19-7-7 7-7"/>
                </svg>

                <span>Back to Department</span>

            </a>

        </div>

    </div>


    {{-- ============================================================
        VALIDATION ERRORS
    ============================================================= --}}
    @if ($errors->any())

        <div class="kp-alert kp-alert-error">

            <div class="kp-alert-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 8v4M12 16h.01"/>
                    <circle cx="12" cy="12" r="9"/>
                </svg>
            </div>

            <div>

                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        </div>

    @endif


    {{-- ============================================================
        UPDATE FORM
    ============================================================= --}}
    <form
        method="POST"
        action="{{ route('departments.update', $department) }}"
        class="kp-form"
    >

        @csrf
        @method('PUT')

        <div class="kp-form-layout">

            {{-- ====================================================
                MAIN FORM
            ===================================================== --}}
            <div class="kp-main-column">

                {{-- Department Information --}}
                <div class="kp-panel">

                    <div class="kp-panel-header">

                        <div>

                            <div class="kp-panel-title">
                                Department Information
                            </div>

                            <div class="kp-panel-subtitle">
                                Edit the department's identification and
                                organizational details.
                            </div>

                        </div>

                        <div class="kp-section-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 20V7l8-4 8 4v13"/>
                                <path d="M8 20v-5h8v5"/>
                                <path d="M9 9h.01M15 9h.01"/>
                                <path d="M9 12h.01M15 12h.01"/>
                            </svg>
                        </div>

                    </div>

                    <div class="kp-panel-body">

                        <div class="kp-form-grid">

                            {{-- Company --}}
                            <div class="kp-field kp-field-full">

                                <label for="company_id">
                                    Company
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="company_id"
                                    name="company_id"
                                    required
                                >

                                    <option value="">
                                        Select company
                                    </option>

                                    @foreach ($companies as $company)

                                        <option
                                            value="{{ $company->id }}"
                                            @selected(
                                                (string) old(
                                                    'company_id',
                                                    $department->company_id
                                                ) === (string) $company->id
                                            )
                                        >
                                            {{ $company->trading_name ?: $company->name }}
                                        </option>

                                    @endforeach

                                </select>

                                <div class="kp-field-help">
                                    Select the company that owns this department.
                                </div>

                                @error('company_id')
                                    <div class="kp-field-error">{{ $message }}</div>
                                @enderror

                            </div>


                            {{-- Department Name --}}
                            <div class="kp-field">

                                <label for="name">
                                    Department Name
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $department->name) }}"
                                    placeholder="e.g. Human Resources"
                                    maxlength="150"
                                    required
                                    autofocus
                                >

                                <div class="kp-field-help">
                                    Use the official name recognized by the company.
                                </div>

                                @error('name')
                                    <div class="kp-field-error">{{ $message }}</div>
                                @enderror

                            </div>


                            {{-- Department Code --}}
                            <div class="kp-field">

                                <label for="code">
                                    Department Code
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="code"
                                    name="code"
                                    value="{{ old('code', $department->code) }}"
                                    placeholder="e.g. HR"
                                    maxlength="30"
                                    required
                                >

                                <div class="kp-field-help">
                                    Keep the code short and unique within the company.
                                </div>

                                @error('code')
                                    <div class="kp-field-error">{{ $message }}</div>
                                @enderror

                            </div>


                            {{-- Description --}}
                            <div class="kp-field kp-field-full">

                                <label for="description">
                                    Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    maxlength="2000"
                                    placeholder="Describe the department's main responsibilities..."
                                >{{ old('description', $department->description) }}</textarea>

                                <div class="kp-field-help">
                                    Optional. Describe the department's responsibilities.
                                </div>

                                @error('description')
                                    <div class="kp-field-error">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Department Management --}}
                <div class="kp-panel">

                    <div class="kp-panel-header">

                        <div>

                            <div class="kp-panel-title">
                                Department Management
                            </div>

                            <div class="kp-panel-subtitle">
                                Manage the department's status, head and internal notes.
                            </div>

                        </div>

                        <div class="kp-section-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3v18"/>
                                <path d="M3 12h18"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </div>

                    </div>

                    <div class="kp-panel-body">

                        <div class="kp-form-grid">

                            {{-- Department Head --}}
                            <div class="kp-field">

                                <label for="department_head_id">
                                    Department Head
                                </label>

                                <select
                                    id="department_head_id"
                                    name="department_head_id"
                                >

                                    <option value="">
                                        Not assigned
                                    </option>

                                </select>

                                <div class="kp-field-help">
                                    The department head selector can be connected
                                    to employee records when the controller supplies
                                    the eligible employees.
                                </div>

                                @error('department_head_id')
                                    <div class="kp-field-error">{{ $message }}</div>
                                @enderror

                            </div>


                            {{-- Status --}}
                            <div class="kp-field">

                                <label for="status">
                                    Status
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    required
                                >

                                    <option
                                        value="active"
                                        @selected(
                                            old('status', $department->status) === 'active'
                                        )
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="inactive"
                                        @selected(
                                            old('status', $department->status) === 'inactive'
                                        )
                                    >
                                        Inactive
                                    </option>

                                </select>

                                <div class="kp-field-help">
                                    Inactive departments can be retained for historical
                                    records while preventing new active assignments,
                                    subject to your application's rules.
                                </div>

                                @error('status')
                                    <div class="kp-field-error">{{ $message }}</div>
                                @enderror

                            </div>


                            {{-- Internal Notes --}}
                            <div class="kp-field kp-field-full">

                                <label for="notes">
                                    Internal Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="4"
                                    maxlength="2000"
                                    placeholder="Add internal administrative notes..."
                                >{{ old('notes', $department->notes) }}</textarea>

                                <div class="kp-field-help">
                                    Optional administrative notes for HR staff.
                                </div>

                                @error('notes')
                                    <div class="kp-field-error">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Record Information --}}
                <div class="kp-record-card">

                    <div class="kp-record-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="4" y="5" width="16" height="15" rx="2"/>
                            <path d="M8 3v4M16 3v4M4 10h16"/>
                        </svg>
                    </div>

                    <div class="kp-record-content">

                        <strong>Department Record</strong>

                        <p>
                            This form updates the existing department.
                            It does not create a duplicate record.
                        </p>

                        <div class="kp-record-meta">

                            <span>
                                <strong>Created:</strong>
                                {{ $department->created_at?->format('d M Y, h:i A') ?? 'Not available' }}
                            </span>

                            <span>
                                <strong>Last updated:</strong>
                                {{ $department->updated_at?->format('d M Y, h:i A') ?? 'Not available' }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Form Actions --}}
                <div class="kp-form-actions">

                    <a
                        href="{{ route('departments.show', $department) }}"
                        class="kp-btn kp-btn-secondary"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="kp-btn kp-btn-primary"
                    >

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12.5 9.5 17 19 7"/>
                        </svg>

                        Update Department

                    </button>

                </div>

            </div>


            {{-- ====================================================
                SIDEBAR
            ===================================================== --}}
            <aside class="kp-side-column">

                {{-- Department Preview --}}
                <div class="kp-preview-card">

                    <div class="kp-preview-top">

                        <div class="kp-preview-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 20V7l8-4 8 4v13"/>
                                <path d="M8 20v-5h8v5"/>
                                <path d="M9 9h.01M15 9h.01"/>
                                <path d="M9 12h.01M15 12h.01"/>
                            </svg>
                        </div>

                        <span>Department Preview</span>

                    </div>

                    <div class="kp-preview-body">

                        <div
                            class="kp-preview-company"
                            id="preview-company"
                        >
                            {{ $department->company?->trading_name
                                ?: $department->company?->name
                                ?: 'Company not assigned' }}
                        </div>

                        <div class="kp-preview-name" id="preview-name">
                            {{ $department->name ?: 'Department Name' }}
                        </div>

                        <div class="kp-preview-code" id="preview-code">
                            {{ $department->code ?: 'DEPT' }}
                        </div>

                        <div class="kp-preview-status">

                            <span
                                class="kp-preview-status-dot"
                                id="preview-status-dot"
                            ></span>

                            <span id="preview-status">
                                {{ ucfirst($department->status ?? 'active') }}
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Editing Guidelines --}}
                <div class="kp-side-card">

                    <div class="kp-side-card-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 10v6M12 7h.01"/>
                        </svg>

                        Editing Guidelines
                    </div>

                    <ul class="kp-guidelines">

                        <li>
                            <strong>Check the name.</strong>
                            Ensure the department name is correct and recognizable.
                        </li>

                        <li>
                            <strong>Keep the code consistent.</strong>
                            Changing a code may affect how staff identify the department.
                        </li>

                        <li>
                            <strong>Confirm the company.</strong>
                            Make sure the department belongs to the correct company.
                        </li>

                        <li>
                            <strong>Preserve history.</strong>
                            Prefer deactivating departments over deleting historical records.
                        </li>

                    </ul>

                </div>


                {{-- Payroll Integration --}}
                <div class="kp-side-card kp-security-card">

                    <div class="kp-side-card-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 3 5 6v5c0 4.5 2.9 8.1 7 10 4.1-1.9 7-5.5 7-10V6l-7-3Z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>

                        Payroll Integration
                    </div>

                    <p>
                        Department information can be used for employee assignments,
                        payroll filtering, payroll reports and employer-cost analysis.
                        Review the department and its company before saving changes.
                    </p>

                </div>

            </aside>

        </div>

    </form>

</div>


{{-- ================================================================
    PAGE STYLES
================================================================= --}}
<style>

    .kp-department-form-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 8px 14px 38px;
        color: #17252d;
        font-size: 16px;
    }

    .kp-department-form-page *,
    .kp-department-form-page *::before,
    .kp-department-form-page *::after {
        box-sizing: border-box;
    }

    .kp-page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 22px;
    }

    .kp-page-heading {
        min-width: 0;
    }

    .kp-eyebrow {
        margin-bottom: 5px;
        color: #0d4154;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .kp-page-heading h1 {
        margin: 0;
        color: #102f3a;
        font-size: 30px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .kp-page-heading p {
        max-width: 780px;
        margin: 7px 0 0;
        color: #657780;
        font-size: 16px;
        line-height: 1.55;
    }

    .kp-page-actions {
        flex-shrink: 0;
    }

    .kp-btn {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid transparent;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 16px;
        font-weight: 750;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: transform .15s ease, box-shadow .15s ease,
                    background .15s ease, border-color .15s ease;
    }

    .kp-btn:hover {
        transform: translateY(-1px);
    }

    .kp-btn svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-btn-primary {
        color: #fff;
        background: #0d4154;
        box-shadow: 0 5px 14px rgba(13, 65, 84, .17);
    }

    .kp-btn-primary:hover {
        background: #0a3444;
        box-shadow: 0 7px 18px rgba(13, 65, 84, .22);
    }

    .kp-btn-secondary {
        color: #0d4154;
        background: #fff;
        border-color: #cfdde2;
    }

    .kp-btn-secondary:hover {
        background: #f4f8f9;
        border-color: #9fb6bf;
    }

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
        padding: 13px 15px;
        border: 1px solid;
        border-radius: 9px;
        font-size: 16px;
    }

    .kp-alert-error {
        color: #8b2d2d;
        background: #fff5f5;
        border-color: #efc1c1;
    }

    .kp-alert-icon {
        flex: 0 0 auto;
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
    }

    .kp-alert-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-alert strong {
        display: block;
        margin-bottom: 3px;
        font-size: 16px;
    }

    .kp-alert ul {
        margin: 5px 0 0;
        padding-left: 19px;
    }

    .kp-alert li {
        margin: 2px 0;
        font-size: 16px;
    }

    .kp-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        align-items: start;
        gap: 18px;
    }

    .kp-main-column,
    .kp-side-column {
        min-width: 0;
    }

    .kp-side-column {
        display: grid;
        gap: 15px;
    }

    .kp-panel,
    .kp-preview-card,
    .kp-side-card,
    .kp-record-card {
        position: relative;
        background: #fff;
        border: 1px solid #dbe5e8;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(19, 42, 52, .045),
                    5px 5px 0 rgba(13, 65, 84, .035);
    }

    .kp-panel {
        margin-bottom: 18px;
        overflow: hidden;
    }

    .kp-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 17px 19px;
        border-bottom: 1px solid #e8eef0;
    }

    .kp-panel-title {
        color: #173c49;
        font-size: 16px;
        font-weight: 800;
    }

    .kp-panel-subtitle {
        margin-top: 3px;
        color: #7a8a91;
        font-size: 16px;
        line-height: 1.45;
    }

    .kp-section-icon {
        flex: 0 0 auto;
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        color: #0d4154;
        background: #edf5f7;
        border: 1px solid #d6e6ea;
        border-radius: 8px;
    }

    .kp-section-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-panel-body {
        padding: 19px;
    }

    .kp-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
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
        color: #334f59;
        font-size: 16px;
        font-weight: 750;
    }

    .kp-required {
        color: #a13d47;
    }

    .kp-field input,
    .kp-field select,
    .kp-field textarea {
        width: 100%;
        border: 1px solid #ccd9dd;
        border-radius: 7px;
        outline: none;
        color: #263f48;
        background: #fff;
        font-family: inherit;
        font-size: 16px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .kp-field input,
    .kp-field select {
        min-height: 44px;
        padding: 9px 12px;
    }

    .kp-field textarea {
        min-height: 105px;
        padding: 10px 12px;
        resize: vertical;
        line-height: 1.5;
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

    .kp-field-help {
        margin-top: 6px;
        color: #819097;
        font-size: 16px;
        line-height: 1.45;
    }

    .kp-field-error {
        margin-top: 6px;
        color: #a13d47;
        font-size: 16px;
        font-weight: 600;
    }

    .kp-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 0 0;
    }

    .kp-preview-card {
        overflow: hidden;
    }

    .kp-preview-top {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 16px;
        color: #294b57;
        background: #f5f9fa;
        border-bottom: 1px solid #dfeaec;
        font-size: 16px;
        font-weight: 800;
    }

    .kp-preview-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        color: #0d4154;
        background: #e8f2f4;
        border-radius: 8px;
    }

    .kp-preview-icon svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-preview-body {
        padding: 19px 17px;
    }

    .kp-preview-company {
        margin-bottom: 6px;
        color: #819097;
        font-size: 16px;
        overflow-wrap: anywhere;
    }

    .kp-preview-name {
        color: #153d4b;
        font-size: 20px;
        line-height: 1.3;
        font-weight: 800;
        word-break: break-word;
    }

    .kp-preview-code {
        display: inline-flex;
        margin-top: 9px;
        padding: 5px 9px;
        color: #0d4154;
        background: #edf5f7;
        border: 1px solid #d6e6ea;
        border-radius: 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 16px;
        font-weight: 800;
    }

    .kp-preview-status {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 17px;
        color: #26714e;
        font-size: 16px;
        font-weight: 700;
    }

    .kp-preview-status.inactive {
        color: #9a5660;
    }

    .kp-preview-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2c9865;
    }

    .kp-preview-status-dot.inactive {
        background: #a66a73;
    }

    .kp-side-card {
        padding: 17px;
    }

    .kp-side-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: #294b57;
        font-size: 16px;
        font-weight: 800;
    }

    .kp-side-card-title svg {
        width: 18px;
        height: 18px;
        flex: 0 0 auto;
        fill: none;
        stroke: #0d4154;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-guidelines {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .kp-guidelines li {
        position: relative;
        padding: 0 0 11px 18px;
        color: #687b82;
        font-size: 16px;
        line-height: 1.5;
    }

    .kp-guidelines li:last-child {
        padding-bottom: 0;
    }

    .kp-guidelines li::before {
        content: "";
        position: absolute;
        top: 9px;
        left: 2px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #0d4154;
    }

    .kp-guidelines strong {
        color: #405b64;
    }

    .kp-security-card {
        color: #62767d;
        background: #f5f9fa;
    }

    .kp-security-card p {
        margin: 0;
        font-size: 16px;
        line-height: 1.6;
    }

    .kp-record-card {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 5px;
        padding: 16px;
        background: #f8fbfc;
    }

    .kp-record-icon {
        flex: 0 0 auto;
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        color: #0d4154;
        background: #eaf3f6;
        border: 1px solid #d6e6ea;
        border-radius: 8px;
    }

    .kp-record-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-record-content {
        min-width: 0;
    }

    .kp-record-content > strong {
        display: block;
        color: #294b57;
        font-size: 16px;
        font-weight: 800;
    }

    .kp-record-content p {
        margin: 4px 0 10px;
        color: #71838a;
        font-size: 16px;
        line-height: 1.5;
    }

    .kp-record-meta {
        display: grid;
        gap: 5px;
        color: #71838a;
        font-size: 14px;
        line-height: 1.5;
    }

    .kp-record-meta strong {
        color: #405b64;
    }

    @media (max-width: 1050px) {
        .kp-form-layout {
            grid-template-columns: minmax(0, 1fr) 270px;
        }
    }

    @media (max-width: 850px) {
        .kp-form-layout {
            grid-template-columns: 1fr;
        }

        .kp-side-column {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 680px) {
        .kp-department-form-page {
            padding: 6px 10px 28px;
        }

        .kp-page-header {
            align-items: stretch;
            flex-direction: column;
            gap: 14px;
        }

        .kp-page-heading h1 {
            font-size: 26px;
        }

        .kp-page-actions,
        .kp-page-actions .kp-btn {
            width: 100%;
        }

        .kp-form-grid {
            grid-template-columns: 1fr;
        }

        .kp-field-full {
            grid-column: auto;
        }

        .kp-side-column {
            grid-template-columns: 1fr;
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


{{-- ================================================================
    LIVE PREVIEW
================================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const nameInput = document.getElementById('name');
    const codeInput = document.getElementById('code');
    const statusInput = document.getElementById('status');
    const companyInput = document.getElementById('company_id');

    const previewName = document.getElementById('preview-name');
    const previewCode = document.getElementById('preview-code');
    const previewStatus = document.getElementById('preview-status');
    const previewStatusDot = document.getElementById('preview-status-dot');
    const previewCompany = document.getElementById('preview-company');

    function updatePreview() {

        const name = nameInput?.value.trim();
        const code = codeInput?.value.trim().toUpperCase();
        const status = statusInput?.value || 'active';

        if (previewName) {
            previewName.textContent = name || 'Department Name';
        }

        if (previewCode) {
            previewCode.textContent = code || 'DEPT';
        }

        if (previewStatus) {
            previewStatus.textContent =
                status === 'inactive' ? 'Inactive' : 'Active';
        }

        if (previewStatusDot) {
            previewStatusDot.classList.toggle(
                'inactive',
                status === 'inactive'
            );
        }

        if (previewStatus) {
            previewStatus.parentElement?.classList.toggle(
                'inactive',
                status === 'inactive'
            );
        }

        if (previewCompany && companyInput) {
            const selectedOption =
                companyInput.options[companyInput.selectedIndex];

            previewCompany.textContent =
                selectedOption && selectedOption.value
                    ? selectedOption.text.trim()
                    : 'Company not assigned';
        }
    }

    nameInput?.addEventListener('input', updatePreview);

    codeInput?.addEventListener('input', function () {
        this.value = this.value.toUpperCase();
        updatePreview();
    });

    statusInput?.addEventListener('change', updatePreview);
    companyInput?.addEventListener('change', updatePreview);

    updatePreview();

});
</script>

</x-app-layout>