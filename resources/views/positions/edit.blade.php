{{-- resources/views/positions/edit.blade.php --}}

<x-app-layout title="Edit Position" pageTitle="Edit Position">

    <div class="kp-position-page">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div class="kp-header-copy">
                <div class="kp-eyebrow">HUMAN RESOURCES</div>

                <h1>Edit Position</h1>

                <p>
                    Update the position title, organizational assignment,
                    employment category and salary guidance.
                </p>
            </div>

            <div class="kp-header-actions">

                <a href="{{ route('positions.index') }}" class="kp-btn kp-btn-light">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                    Positions
                </a>

                <a href="{{ route('positions.show', $position) }}" class="kp-btn kp-btn-secondary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    View Position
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
                        <path d="M12 9v4"></path>
                        <path d="M12 17h.01"></path>
                        <circle cx="12" cy="12" r="9"></circle>
                    </svg>
                </div>

                <div>
                    <strong>Please correct the following:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            </div>

        @endif


        {{-- ================================================================
            SUCCESS MESSAGE
        ================================================================= --}}
        @if(session('success'))

            <div class="kp-alert kp-alert-success">

                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 6L9 17l-5-5"></path>
                    </svg>
                </div>

                <div>
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
                </div>

            </div>

        @endif


        {{-- ================================================================
            FORM
        ================================================================= --}}
        <form
            method="POST"
            action="{{ route('positions.update', $position) }}"
            id="position-edit-form"
        >

            @csrf
            @method('PUT')


            <div class="kp-form-layout">

                {{-- ========================================================
                    MAIN FORM
                ========================================================= --}}
                <div class="kp-main-column">


                    {{-- ====================================================
                        POSITION INFORMATION
                    ===================================================== --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div>
                                <div class="kp-section-label">
                                    POSITION INFORMATION
                                </div>

                                <h2>Position Details</h2>

                                <p>
                                    Update the core information for this
                                    organizational position.
                                </p>
                            </div>

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20 7h-4V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2Z"></path>
                                    <path d="M8 7V5h8v2"></path>
                                </svg>
                            </div>

                        </div>


                        <div class="kp-card-body">

                            <div class="kp-form-grid kp-form-grid-2">


                                {{-- COMPANY --}}
                                <div class="kp-field">

                                    <label for="company_id">
                                        Company
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="company_id"
                                        name="company_id"
                                        required
                                        class="kp-input @error('company_id') kp-input-error @enderror"
                                    >
                                        <option value="">
                                            Select company
                                        </option>

                                        @foreach($companies as $company)

                                            <option
                                                value="{{ $company->id }}"
                                                {{ (string) old('company_id', $position->company_id) === (string) $company->id ? 'selected' : '' }}
                                            >
                                                {{ $company->display_name ?? $company->trading_name ?? $company->name }}
                                            </option>

                                        @endforeach
                                    </select>

                                    @error('company_id')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="kp-help">
                                        Select the company that owns this position.
                                    </div>

                                </div>


                                {{-- DEPARTMENT --}}
                                <div class="kp-field">

                                    <label for="department_id">
                                        Department
                                    </label>

                                    <select
                                        id="department_id"
                                        name="department_id"
                                        class="kp-input @error('department_id') kp-input-error @enderror"
                                    >

                                        <option value="">
                                            No department
                                        </option>

                                        @foreach($departments as $department)

                                            <option
                                                value="{{ $department->id }}"
                                                data-company="{{ $department->company_id }}"
                                                {{ (string) old('department_id', $position->department_id) === (string) $department->id ? 'selected' : '' }}
                                            >
                                                {{ $department->name }}
                                                @if($department->code)
                                                    — {{ strtoupper($department->code) }}
                                                @endif
                                            </option>

                                        @endforeach

                                    </select>

                                    @error('department_id')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="kp-help">
                                        Departments are filtered according to the selected company.
                                    </div>

                                </div>


                                {{-- POSITION TITLE --}}
                                <div class="kp-field">

                                    <label for="title">
                                        Position Title
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="title"
                                        name="title"
                                        value="{{ old('title', $position->title) }}"
                                        maxlength="255"
                                        required
                                        autocomplete="off"
                                        class="kp-input @error('title') kp-input-error @enderror"
                                        placeholder="e.g. Finance Manager"
                                    >

                                    @error('title')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- CODE --}}
                                <div class="kp-field">

                                    <label for="code">
                                        Position Code
                                    </label>

                                    <input
                                        type="text"
                                        id="code"
                                        name="code"
                                        value="{{ old('code', $position->code) }}"
                                        maxlength="50"
                                        autocomplete="off"
                                        class="kp-input kp-uppercase @error('code') kp-input-error @enderror"
                                        placeholder="e.g. FIN-MGR"
                                    >

                                    @error('code')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="kp-help">
                                        Use letters, numbers, hyphens or underscores.
                                    </div>

                                </div>


                                {{-- JOB LEVEL --}}
                                <div class="kp-field">

                                    <label for="job_level">
                                        Job Level
                                    </label>

                                    <input
                                        type="text"
                                        id="job_level"
                                        name="job_level"
                                        value="{{ old('job_level', $position->job_level) }}"
                                        maxlength="100"
                                        autocomplete="off"
                                        class="kp-input @error('job_level') kp-input-error @enderror"
                                        placeholder="e.g. Management, Senior, Junior"
                                    >

                                    @error('job_level')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- EMPLOYMENT CATEGORY --}}
                                <div class="kp-field">

                                    <label for="employment_category">
                                        Employment Category
                                        <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="employment_category"
                                        name="employment_category"
                                        required
                                        class="kp-input @error('employment_category') kp-input-error @enderror"
                                    >

                                        @php
                                            $selectedCategory = old(
                                                'employment_category',
                                                $position->employment_category
                                            );
                                        @endphp

                                        <option
                                            value="permanent"
                                            {{ $selectedCategory === 'permanent' ? 'selected' : '' }}
                                        >
                                            Permanent
                                        </option>

                                        <option
                                            value="contract"
                                            {{ $selectedCategory === 'contract' ? 'selected' : '' }}
                                        >
                                            Contract
                                        </option>

                                        <option
                                            value="temporary"
                                            {{ $selectedCategory === 'temporary' ? 'selected' : '' }}
                                        >
                                            Temporary
                                        </option>

                                        <option
                                            value="casual"
                                            {{ $selectedCategory === 'casual' ? 'selected' : '' }}
                                        >
                                            Casual
                                        </option>

                                        <option
                                            value="intern"
                                            {{ $selectedCategory === 'intern' ? 'selected' : '' }}
                                        >
                                            Intern
                                        </option>

                                        <option
                                            value="part_time"
                                            {{ $selectedCategory === 'part_time' ? 'selected' : '' }}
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


                                {{-- DESCRIPTION --}}
                                <div class="kp-field kp-field-full">

                                    <label for="description">
                                        Position Description
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="5"
                                        maxlength="5000"
                                        class="kp-input kp-textarea @error('description') kp-input-error @enderror"
                                        placeholder="Describe the responsibilities, purpose and scope of this position..."
                                    >{{ old('description', $position->description) }}</textarea>

                                    @error('description')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ====================================================
                        SALARY
                    ===================================================== --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div>
                                <div class="kp-section-label">
                                    COMPENSATION
                                </div>

                                <h2>Salary Guidance</h2>

                                <p>
                                    Configure the expected salary range for this position.
                                </p>
                            </div>

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2v20"></path>
                                    <path d="M17 5H9.5a3.5 3.5 0 000 7H14.5a3.5 3.5 0 010 7H7"></path>
                                </svg>
                            </div>

                        </div>


                        <div class="kp-card-body">

                            <div class="kp-form-grid kp-form-grid-2">


                                {{-- MINIMUM --}}
                                <div class="kp-field">

                                    <label for="minimum_salary">
                                        Minimum Salary
                                    </label>

                                    <div class="kp-input-prefix">
                                        <span>KSh</span>

                                        <input
                                            type="number"
                                            id="minimum_salary"
                                            name="minimum_salary"
                                            value="{{ old('minimum_salary', $position->minimum_salary) }}"
                                            min="0"
                                            max="999999999999.99"
                                            step="0.01"
                                            class="kp-input @error('minimum_salary') kp-input-error @enderror"
                                            placeholder="0.00"
                                        >
                                    </div>

                                    @error('minimum_salary')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- MAXIMUM --}}
                                <div class="kp-field">

                                    <label for="maximum_salary">
                                        Maximum Salary
                                    </label>

                                    <div class="kp-input-prefix">
                                        <span>KSh</span>

                                        <input
                                            type="number"
                                            id="maximum_salary"
                                            name="maximum_salary"
                                            value="{{ old('maximum_salary', $position->maximum_salary) }}"
                                            min="0"
                                            max="999999999999.99"
                                            step="0.01"
                                            class="kp-input @error('maximum_salary') kp-input-error @enderror"
                                            placeholder="0.00"
                                        >
                                    </div>

                                    @error('maximum_salary')
                                        <div class="kp-field-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- SALARY RANGE PREVIEW --}}
                                <div class="kp-field kp-field-full">

                                    <div class="kp-range-preview">

                                        <div class="kp-range-preview-icon">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 2v20"></path>
                                                <path d="M17 5H9.5a3.5 3.5 0 000 7H14.5a3.5 3.5 0 010 7H7"></path>
                                            </svg>
                                        </div>

                                        <div>
                                            <span>Salary Range Preview</span>

                                            <strong id="salary-preview">
                                                {{ $position->salary_range }}
                                            </strong>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ====================================================
                        STATUS & NOTES
                    ===================================================== --}}
                    <section class="kp-card">

                        <div class="kp-card-header">

                            <div>
                                <div class="kp-section-label">
                                    ADMINISTRATION
                                </div>

                                <h2>Status & Notes</h2>

                                <p>
                                    Control whether this position is available
                                    for future employee assignments.
                                </p>
                            </div>

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2v20"></path>
                                    <path d="M17 5H9.5a3.5 3.5 0 000 7H14.5a3.5 3.5 0 010 7H7"></path>
                                </svg>
                            </div>

                        </div>


                        <div class="kp-card-body">

                            <div class="kp-status-control">

                                <div class="kp-status-copy">

                                    <strong>Position Status</strong>

                                    <span>
                                        Active positions can be assigned to employees.
                                        Inactive positions are retained for historical records.
                                    </span>

                                </div>


                                <label class="kp-switch">

                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', $position->is_active) ? 'checked' : '' }}
                                    >

                                    <span class="kp-switch-slider"></span>

                                    <span class="kp-switch-label">
                                        Active
                                    </span>

                                </label>

                            </div>


                            <div class="kp-field kp-field-full kp-notes-field">

                                <label for="notes">
                                    Internal Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="5"
                                    maxlength="5000"
                                    class="kp-input kp-textarea @error('notes') kp-input-error @enderror"
                                    placeholder="Add internal notes about this position..."
                                >{{ old('notes', $position->notes) }}</textarea>

                                @error('notes')
                                    <div class="kp-field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </section>

                </div>


                {{-- ========================================================
                    SIDEBAR
                ========================================================= --}}
                <aside class="kp-side-column">


                    {{-- ====================================================
                        LIVE PREVIEW
                    ===================================================== --}}
                    <section class="kp-side-card">

                        <div class="kp-side-card-header">
                            <div>
                                <div class="kp-section-label">
                                    LIVE PREVIEW
                                </div>

                                <h3>Position</h3>
                            </div>

                            <div class="kp-preview-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20 7h-4V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2Z"></path>
                                    <path d="M8 7V5h8v2"></path>
                                </svg>
                            </div>
                        </div>


                        <div class="kp-position-preview">

                            <div class="kp-preview-code" id="preview-code">
                                {{ $position->formatted_code }}
                            </div>

                            <h4 id="preview-title">
                                {{ $position->title }}
                            </h4>

                            <div class="kp-preview-meta">

                                <span id="preview-category">
                                    {{ $position->employment_category_label }}
                                </span>

                                <span id="preview-level">
                                    {{ $position->job_level ?: 'No job level' }}
                                </span>

                            </div>


                            <div class="kp-preview-status">

                                <span
                                    class="{{ $position->isActive() ? 'kp-preview-active' : 'kp-preview-inactive' }}"
                                    id="preview-status"
                                >
                                    <span class="kp-preview-dot"></span>

                                    {{ $position->isActive() ? 'Active' : 'Inactive' }}
                                </span>

                            </div>

                        </div>

                    </section>


                    {{-- ====================================================
                        CURRENT RECORD
                    ===================================================== --}}
                    <section class="kp-side-card">

                        <div class="kp-side-card-header">

                            <div>
                                <div class="kp-section-label">
                                    CURRENT RECORD
                                </div>

                                <h3>Position Details</h3>
                            </div>

                        </div>


                        <div class="kp-side-list">

                            <div class="kp-side-row">
                                <span>Position ID</span>
                                <strong>#{{ $position->id }}</strong>
                            </div>

                            <div class="kp-side-row">
                                <span>Current Status</span>

                                <strong class="{{ $position->isActive() ? 'kp-text-active' : 'kp-text-inactive' }}">
                                    {{ $position->isActive() ? 'Active' : 'Inactive' }}
                                </strong>
                            </div>

                            <div class="kp-side-row">
                                <span>Created</span>

                                <strong>
                                    {{ $position->created_at?->format('d M Y') ?? '—' }}
                                </strong>
                            </div>

                            <div class="kp-side-row">
                                <span>Updated</span>

                                <strong>
                                    {{ $position->updated_at?->format('d M Y') ?? '—' }}
                                </strong>
                            </div>

                        </div>

                    </section>


                    {{-- ====================================================
                        POSITION GUIDELINES
                    ===================================================== --}}
                    <section class="kp-side-card kp-guidance-card">

                        <div class="kp-side-card-header">

                            <div>
                                <div class="kp-section-label">
                                    GUIDELINES
                                </div>

                                <h3>Position Management</h3>
                            </div>

                        </div>


                        <div class="kp-guidance-list">

                            <div class="kp-guidance-item">

                                <span class="kp-guidance-number">1</span>

                                <div>
                                    <strong>Use clear titles</strong>

                                    <p>
                                        Use standardized position names that
                                        employees and payroll administrators
                                        can easily understand.
                                    </p>
                                </div>

                            </div>


                            <div class="kp-guidance-item">

                                <span class="kp-guidance-number">2</span>

                                <div>
                                    <strong>Keep codes consistent</strong>

                                    <p>
                                        Position codes should follow a consistent
                                        internal naming convention.
                                    </p>
                                </div>

                            </div>


                            <div class="kp-guidance-item">

                                <span class="kp-guidance-number">3</span>

                                <div>
                                    <strong>Use salary ranges carefully</strong>

                                    <p>
                                        Salary ranges can support salary structures
                                        and employee compensation configuration.
                                    </p>
                                </div>

                            </div>


                            <div class="kp-guidance-item">

                                <span class="kp-guidance-number">4</span>

                                <div>
                                    <strong>Deactivate instead of deleting</strong>

                                    <p>
                                        Retain historical positions by marking
                                        them inactive when they are no longer used.
                                    </p>
                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ====================================================
                        PAYROLL INTEGRATION
                    ===================================================== --}}
                    <section class="kp-side-card kp-payroll-card">

                        <div class="kp-payroll-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2v20"></path>
                                <path d="M17 5H9.5a3.5 3.5 0 000 7H14.5a3.5 3.5 0 010 7H7"></path>
                            </svg>
                        </div>

                        <div>
                            <strong>Payroll Integration</strong>

                            <p>
                                Positions will be available for employee
                                assignments when the Employees module is active.
                                Salary structures can later use positions as
                                part of payroll configuration.
                            </p>
                        </div>

                    </section>


                    {{-- ====================================================
                        WARNING
                    ===================================================== --}}
                    <section class="kp-side-card kp-warning-card">

                        <div class="kp-warning-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 9v4"></path>
                                <path d="M12 17h.01"></path>
                                <path d="M10.3 3.6L2.6 17a2 2 0 001.7 3h15.4a2 2 0 001.7-3L13.7 3.6a2 2 0 00-3.4 0Z"></path>
                            </svg>
                        </div>

                        <div>
                            <strong>Before changing the company</strong>

                            <p>
                                Changing the company may also require changing
                                the department so that the position remains
                                correctly assigned to the organization.
                            </p>
                        </div>

                    </section>

                </aside>

            </div>


            {{-- ============================================================
                FORM ACTIONS
            ============================================================= --}}
            <div class="kp-form-actions">

                <a
                    href="{{ route('positions.show', $position) }}"
                    class="kp-btn kp-btn-light"
                >
                    Cancel
                </a>

                <div class="kp-action-right">

                    <button
                        type="submit"
                        class="kp-btn kp-btn-primary"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2Z"></path>
                            <path d="M17 21v-8H7v8"></path>
                            <path d="M7 3v5h8"></path>
                        </svg>

                        Save Changes
                    </button>

                </div>

            </div>

        </form>

    </div>


    {{-- ====================================================================
        STYLES
    ===================================================================== --}}
    <style>

        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #083344;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e2e6;
            --kp-border-light: #e8eef1;
            --kp-text: #18323d;
            --kp-muted: #61737b;
            --kp-success: #176b48;
            --kp-success-bg: #eaf7f0;
            --kp-danger: #a33a3a;
            --kp-danger-bg: #fff0f0;
            --kp-warning: #8a6518;
            --kp-warning-bg: #fff8e7;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
        }


        * {
            box-sizing: border-box;
        }


        .kp-position-page {
            width: 100%;
            max-width: none;
            padding: 8px 14px 40px;
            color: var(--kp-text);
            font-size: 16px;
        }


        /* ================================================================
           PAGE HEADER
        ================================================================ */

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .kp-header-copy {
            min-width: 0;
        }

        .kp-eyebrow,
        .kp-section-label {
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .08em;
            line-height: 1.3;
            text-transform: uppercase;
        }

        .kp-header-copy h1 {
            margin: 4px 0 5px;
            color: var(--kp-primary-dark);
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-header-copy p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }


        /* ================================================================
           BUTTONS
        ================================================================ */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: .18s ease;
        }

        .kp-btn svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex: 0 0 auto;
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            background: var(--kp-primary-soft);
            border-color: #b9ccd3;
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #c9dce2;
        }

        .kp-btn-secondary:hover {
            background: #dcecf0;
            border-color: #b4cdd5;
        }


        /* ================================================================
           ALERTS
        ================================================================ */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
            padding: 14px 16px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-alert-icon {
            width: 24px;
            height: 24px;
            flex: 0 0 24px;
        }

        .kp-alert-icon svg {
            width: 22px;
            height: 22px;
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

        .kp-alert span {
            font-size: 16px;
        }

        .kp-alert ul {
            margin: 6px 0 0 20px;
            padding: 0;
            font-size: 16px;
        }

        .kp-alert li {
            margin-bottom: 3px;
        }

        .kp-alert-success {
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-color: #c5e5d5;
        }

        .kp-alert-error {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #eccaca;
        }


        /* ================================================================
           FORM LAYOUT
        ================================================================ */

        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }

        .kp-side-column {
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-width: 0;
        }


        /* ================================================================
           CARDS
        ================================================================ */

        .kp-card,
        .kp-side-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow:
                0 3px 0 rgba(13, 65, 84, .04),
                0 9px 24px rgba(20, 50, 60, .05);
        }

        .kp-card::before,
        .kp-side-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--kp-primary);
        }

        .kp-card-header,
        .kp-side-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 21px;
            border-bottom: 1px solid var(--kp-border-light);
        }

        .kp-card-header h2,
        .kp-side-card-header h3 {
            margin: 4px 0 5px;
            color: var(--kp-primary-dark);
            font-weight: 800;
        }

        .kp-card-header h2 {
            font-size: 20px;
            line-height: 1.3;
        }

        .kp-side-card-header h3 {
            font-size: 18px;
            line-height: 1.35;
        }

        .kp-card-header p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .kp-card-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-card-body {
            padding: 21px;
        }


        /* ================================================================
           FORM GRID
        ================================================================ */

        .kp-form-grid {
            display: grid;
            gap: 18px;
        }

        .kp-form-grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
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
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 10px 13px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 16px;
            line-height: 1.4;
            transition: .18s ease;
        }

        .kp-input::placeholder {
            color: #8a9ba2;
            opacity: 1;
        }

        .kp-input:hover {
            border-color: #aebfc6;
        }

        .kp-input:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        select.kp-input {
            cursor: pointer;
        }

        .kp-textarea {
            min-height: 125px;
            resize: vertical;
        }

        .kp-uppercase {
            text-transform: uppercase;
        }

        .kp-input-error {
            border-color: #d68f8f;
            background: #fffafa;
        }

        .kp-field-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 16px;
            line-height: 1.4;
        }

        .kp-help {
            margin-top: 6px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.45;
        }


        /* ================================================================
           INPUT PREFIX
        ================================================================ */

        .kp-input-prefix {
            display: flex;
            align-items: stretch;
        }

        .kp-input-prefix > span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 58px;
            padding: 0 11px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #cbd9de;
            border-right: 0;
            border-radius: 8px 0 0 8px;
            font-size: 16px;
            font-weight: 700;
        }

        .kp-input-prefix .kp-input {
            border-radius: 0 8px 8px 0;
        }


        /* ================================================================
           SALARY PREVIEW
        ================================================================ */

        .kp-range-preview {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: var(--kp-bg);
            border: 1px solid var(--kp-border);
            border-radius: 9px;
        }

        .kp-range-preview-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 8px;
        }

        .kp-range-preview-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-range-preview span {
            display: block;
            margin-bottom: 3px;
            color: var(--kp-muted);
            font-size: 16px;
        }

        .kp-range-preview strong {
            display: block;
            color: var(--kp-primary-dark);
            font-size: 16px;
            line-height: 1.4;
        }


        /* ================================================================
           STATUS CONTROL
        ================================================================ */

        .kp-status-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 16px;
            background: var(--kp-bg);
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .kp-status-copy {
            min-width: 0;
        }

        .kp-status-copy strong {
            display: block;
            margin-bottom: 4px;
            color: var(--kp-primary-dark);
            font-size: 16px;
        }

        .kp-status-copy span {
            display: block;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-switch {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            flex: 0 0 auto;
            cursor: pointer;
        }

        .kp-switch input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-switch-slider {
            position: relative;
            width: 48px;
            height: 26px;
            background: #c7d2d7;
            border-radius: 999px;
            transition: .2s ease;
        }

        .kp-switch-slider::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0,0,0,.16);
            transition: .2s ease;
        }

        .kp-switch input:checked + .kp-switch-slider {
            background: var(--kp-primary);
        }

        .kp-switch input:checked + .kp-switch-slider::after {
            transform: translateX(22px);
        }

        .kp-switch-label {
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 700;
        }

        .kp-notes-field {
            margin-top: 2px;
        }


        /* ================================================================
           SIDE CARDS
        ================================================================ */

        .kp-side-card-header {
            padding: 17px 18px;
        }

        .kp-preview-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 8px;
        }

        .kp-preview-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


        /* ================================================================
           POSITION PREVIEW
        ================================================================ */

        .kp-position-preview {
            padding: 19px;
        }

        .kp-preview-code {
            display: inline-flex;
            align-items: center;
            min-height: 31px;
            padding: 5px 10px;
            margin-bottom: 10px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 6px;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .04em;
        }

        .kp-position-preview h4 {
            margin: 0 0 9px;
            color: var(--kp-primary-dark);
            font-size: 20px;
            line-height: 1.35;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-preview-meta {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .kp-preview-meta span {
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.4;
        }

        .kp-preview-status {
            margin-top: 15px;
            padding-top: 13px;
            border-top: 1px solid var(--kp-border-light);
        }

        .kp-preview-active,
        .kp-preview-inactive {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 16px;
            font-weight: 700;
        }

        .kp-preview-active {
            color: var(--kp-success);
        }

        .kp-preview-inactive {
            color: var(--kp-danger);
        }

        .kp-preview-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }


        /* ================================================================
           SIDE LIST
        ================================================================ */

        .kp-side-list {
            padding: 5px 18px 14px;
        }

        .kp-side-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 13px 0;
            border-bottom: 1px solid var(--kp-border-light);
        }

        .kp-side-row:last-child {
            border-bottom: 0;
        }

        .kp-side-row span {
            color: var(--kp-muted);
            font-size: 16px;
        }

        .kp-side-row strong {
            color: var(--kp-text);
            font-size: 16px;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .kp-text-active {
            color: var(--kp-success) !important;
        }

        .kp-text-inactive {
            color: var(--kp-danger) !important;
        }


        /* ================================================================
           GUIDANCE
        ================================================================ */

        .kp-guidance-list {
            padding: 5px 18px 18px;
        }

        .kp-guidance-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 0;
            border-bottom: 1px solid var(--kp-border-light);
        }

        .kp-guidance-item:last-child {
            border-bottom: 0;
        }

        .kp-guidance-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            color: #fff;
            background: var(--kp-primary);
            border-radius: 50%;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-guidance-item strong {
            display: block;
            margin-bottom: 4px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-guidance-item p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }


        /* ================================================================
           PAYROLL CARD
        ================================================================ */

        .kp-payroll-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 18px;
            background: linear-gradient(
                135deg,
                #f5fafb 0%,
                #edf6f8 100%
            );
        }

        .kp-payroll-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #cbdde2;
            border-radius: 8px;
        }

        .kp-payroll-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-payroll-card strong {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-primary-dark);
            font-size: 16px;
        }

        .kp-payroll-card p {
            margin: 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }


        /* ================================================================
           WARNING
        ================================================================ */

        .kp-warning-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 18px;
            background: var(--kp-warning-bg);
            border-color: #eadcae;
        }

        .kp-warning-card::before {
            background: #b58a28;
        }

        .kp-warning-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            color: var(--kp-warning);
            background: #fff;
            border: 1px solid #e8d79c;
            border-radius: 8px;
        }

        .kp-warning-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-warning-card strong {
            display: block;
            margin-bottom: 5px;
            color: #765516;
            font-size: 16px;
        }

        .kp-warning-card p {
            margin: 0;
            color: #826d3c;
            font-size: 16px;
            line-height: 1.5;
        }


        /* ================================================================
           FORM ACTIONS
        ================================================================ */

        .kp-form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
            padding: 16px 0 0;
            border-top: 1px solid var(--kp-border);
        }

        .kp-action-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }


        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1120px) {

            .kp-form-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-side-column {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
            }

        }


        @media (max-width: 780px) {

            .kp-position-page {
                padding: 8px 10px 30px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-header-copy h1 {
                font-size: 25px;
            }

            .kp-form-grid-2 {
                grid-template-columns: 1fr;
            }

            .kp-field-full {
                grid-column: auto;
            }

            .kp-side-column {
                grid-template-columns: 1fr;
            }

            .kp-status-control {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-form-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-action-right {
                width: 100%;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }

            .kp-action-right .kp-btn {
                width: 100%;
            }

        }


        @media (max-width: 520px) {

            .kp-card-header {
                padding: 17px;
            }

            .kp-card-body {
                padding: 17px;
            }

            .kp-side-card-header {
                padding: 16px;
            }

            .kp-position-preview,
            .kp-side-list,
            .kp-guidance-list {
                padding-left: 16px;
                padding-right: 16px;
            }

            .kp-header-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-input-prefix > span {
                min-width: 54px;
            }

        }

    </style>


    {{-- ====================================================================
        JAVASCRIPT
    ===================================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const companySelect = document.getElementById('company_id');
            const departmentSelect = document.getElementById('department_id');

            const titleInput = document.getElementById('title');
            const codeInput = document.getElementById('code');
            const levelInput = document.getElementById('job_level');
            const categorySelect = document.getElementById('employment_category');

            const minimumSalary = document.getElementById('minimum_salary');
            const maximumSalary = document.getElementById('maximum_salary');

            const activeCheckbox = document.querySelector(
                'input[name="is_active"]'
            );

            const previewTitle = document.getElementById('preview-title');
            const previewCode = document.getElementById('preview-code');
            const previewLevel = document.getElementById('preview-level');
            const previewCategory = document.getElementById('preview-category');
            const previewStatus = document.getElementById('preview-status');
            const salaryPreview = document.getElementById('salary-preview');


            /* ============================================================
               DEPARTMENT FILTERING
            ============================================================ */

            function filterDepartments() {

                if (!companySelect || !departmentSelect) {
                    return;
                }

                const companyId = companySelect.value;
                const currentDepartment = departmentSelect.value;

                Array.from(departmentSelect.options).forEach(function (option) {

                    if (!option.value) {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const belongsToCompany =
                        option.dataset.company === companyId;

                    option.hidden = !belongsToCompany;
                    option.disabled = !belongsToCompany;

                });

                if (
                    currentDepartment &&
                    departmentSelect.selectedOptions.length &&
                    departmentSelect.selectedOptions[0].disabled
                ) {
                    departmentSelect.value = '';
                }
            }


            /* ============================================================
               POSITION PREVIEW
            ============================================================ */

            function updatePreview() {

                if (titleInput && previewTitle) {

                    previewTitle.textContent =
                        titleInput.value.trim() || 'Position Title';

                }


                if (codeInput && previewCode) {

                    previewCode.textContent =
                        codeInput.value.trim().toUpperCase() || 'NO CODE';

                }


                if (levelInput && previewLevel) {

                    previewLevel.textContent =
                        levelInput.value.trim() || 'No job level';

                }


                if (categorySelect && previewCategory) {

                    const selectedOption =
                        categorySelect.options[
                            categorySelect.selectedIndex
                        ];

                    previewCategory.textContent =
                        selectedOption
                            ? selectedOption.text
                            : 'Employment category';

                }


                if (activeCheckbox && previewStatus) {

                    const active = activeCheckbox.checked;

                    previewStatus.classList.toggle(
                        'kp-preview-active',
                        active
                    );

                    previewStatus.classList.toggle(
                        'kp-preview-inactive',
                        !active
                    );

                    previewStatus.innerHTML =
                        '<span class="kp-preview-dot"></span>' +
                        (active ? 'Active' : 'Inactive');

                }


                updateSalaryPreview();
            }


            /* ============================================================
               SALARY PREVIEW
            ============================================================ */

            function updateSalaryPreview() {

                if (!salaryPreview) {
                    return;
                }

                const minimum =
                    minimumSalary?.value
                        ? parseFloat(minimumSalary.value)
                        : null;

                const maximum =
                    maximumSalary?.value
                        ? parseFloat(maximumSalary.value)
                        : null;


                const formatter = new Intl.NumberFormat(
                    'en-KE',
                    {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }
                );


                if (minimum !== null && maximum !== null) {

                    salaryPreview.textContent =
                        'KSh ' +
                        formatter.format(minimum) +
                        ' – KSh ' +
                        formatter.format(maximum);

                    return;
                }


                if (minimum !== null) {

                    salaryPreview.textContent =
                        'From KSh ' +
                        formatter.format(minimum);

                    return;
                }


                if (maximum !== null) {

                    salaryPreview.textContent =
                        'Up to KSh ' +
                        formatter.format(maximum);

                    return;
                }


                salaryPreview.textContent =
                    'Not specified';
            }


            /* ============================================================
               EVENT LISTENERS
            ============================================================ */

            if (companySelect) {
                companySelect.addEventListener(
                    'change',
                    filterDepartments
                );
            }

            [
                titleInput,
                codeInput,
                levelInput,
                categorySelect,
                minimumSalary,
                maximumSalary,
                activeCheckbox
            ].forEach(function (element) {

                if (!element) {
                    return;
                }

                element.addEventListener(
                    'input',
                    updatePreview
                );

                element.addEventListener(
                    'change',
                    updatePreview
                );

            });


            /* ============================================================
               INITIAL STATE
            ============================================================ */

            filterDepartments();
            updatePreview();

        });
    </script>

</x-app-layout>