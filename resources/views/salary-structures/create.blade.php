<x-app-layout title="Create Salary Structure">

    <style>
        .kp-salary-create {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-primary-mid: #2f7184;
            --kp-border: #d9e5e9;
            --kp-border-soft: #e9f0f2;
            --kp-muted: #6b7b83;
            --kp-text: #20343c;
            --kp-danger: #c94b4b;
            --kp-danger-soft: #fbeeee;
            --kp-success: #16855b;
            --kp-success-soft: #eaf7f1;
            --kp-warning: #a56a13;
            --kp-warning-soft: #fff7e8;

            width: 100%;
            max-width: none;
            margin: 0;
            padding: 6px 8px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-salary-create *,
        .kp-salary-create *::before,
        .kp-salary-create *::after {
            box-sizing: border-box;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================= */

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 15px;
        }

        .kp-header-left {
            min-width: 0;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 4px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #a4b1b6;
        }

        .kp-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.35px;
        }

        .kp-description {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        /* ================================================================
           BUTTONS
        ================================================================= */

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 7px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition:
                background .15s ease,
                border-color .15s ease,
                color .15s ease,
                box-shadow .15s ease,
                transform .15s ease;
            white-space: nowrap;
        }

        .kp-btn:active {
            transform: translateY(1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 10px rgba(13, 65, 84, .13);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            box-shadow: 0 5px 14px rgba(13, 65, 84, .17);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: #bfd3da;
        }

        .kp-icon {
            width: 17px;
            height: 17px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 17px;
        }

        .kp-icon svg {
            width: 100%;
            height: 100%;
        }

        /* ================================================================
           ALERTS
        ================================================================= */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-alert-error {
            border: 1px solid #f0d2d2;
            background: var(--kp-danger-soft);
            color: #a83d3d;
        }

        .kp-alert-icon {
            width: 20px;
            height: 20px;
            flex: 0 0 20px;
            margin-top: 1px;
        }

        .kp-alert-content {
            min-width: 0;
        }

        .kp-alert-content strong {
            font-weight: 800;
        }

        .kp-alert ul {
            margin: 5px 0 0 18px;
            padding: 0;
        }

        /* ================================================================
           MAIN LAYOUT
        ================================================================= */

        .kp-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 14px;
            align-items: start;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        /* ================================================================
           CARDS
        ================================================================= */

        .kp-card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            box-shadow:
                0 2px 4px rgba(21, 52, 62, .035),
                0 8px 20px rgba(21, 52, 62, .045);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 13px;
            right: 13px;
            height: 3px;
            border-radius: 0 0 4px 4px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                var(--kp-primary-mid),
                var(--kp-primary)
            );
        }

        .kp-card + .kp-card {
            margin-top: 14px;
        }

        .kp-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px 13px;
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .kp-card-heading {
            min-width: 0;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            line-height: 1.3;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-card-body {
            padding: 18px;
        }

        /* ================================================================
           FORM
        ================================================================= */

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field-full {
            grid-column: 1 / -1;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: #425861;
            font-size: 14px;
            font-weight: 800;
        }

        .kp-required {
            color: var(--kp-danger);
            margin-left: 2px;
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            display: block;
            width: 100%;
            border: 1px solid #ccd9de;
            border-radius: 7px;
            background: #fff;
            color: var(--kp-text);
            font-family: inherit;
            font-size: 15px;
            outline: none;
            transition:
                border-color .15s ease,
                box-shadow .15s ease,
                background .15s ease;
        }

        .kp-input,
        .kp-select {
            height: 42px;
            padding: 0 11px;
        }

        .kp-textarea {
            min-height: 112px;
            padding: 10px 11px;
            resize: vertical;
            line-height: 1.5;
        }

        .kp-input:hover,
        .kp-select:hover,
        .kp-textarea:hover {
            border-color: #b8cbd1;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input::placeholder,
        .kp-textarea::placeholder {
            color: #9aa9af;
        }

        .kp-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .kp-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.35;
        }

        .kp-input-error,
        .kp-select-error,
        .kp-textarea-error {
            border-color: #d77a7a;
        }

        /* ================================================================
           STATUS
        ================================================================= */

        .kp-status-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .kp-status-option {
            position: relative;
            min-width: 0;
        }

        .kp-status-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-status-label {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 11px;
            border: 1px solid #ccd9de;
            border-radius: 7px;
            background: #fff;
            cursor: pointer;
            color: #52666e;
            font-size: 14px;
            font-weight: 700;
            transition: all .15s ease;
        }

        .kp-status-label:hover {
            border-color: #b8cbd1;
            background: #fafcfc;
        }

        .kp-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #a3b0b5;
            flex: 0 0 8px;
        }

        .kp-status-option input:checked + .kp-status-label {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #bcd2da;
            box-shadow: 0 0 0 2px rgba(13, 65, 84, .045);
        }

        .kp-status-option input:checked + .kp-status-label .kp-status-dot {
            background: var(--kp-primary);
        }

        /* ================================================================
           FORM ACTIONS
        ================================================================= */

        .kp-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--kp-border-soft);
        }

        /* ================================================================
           RIGHT PANEL — STRUCTURE FLOW
        ================================================================= */

        .kp-side-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 14px;
        }

        .kp-summary-box {
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #e0eaed;
            border-radius: 8px;
            background: #f9fbfc;
        }

        .kp-summary-label {
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.3;
        }

        .kp-summary-value {
            margin-top: 3px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-info-list {
            display: grid;
            gap: 8px;
        }

        .kp-info-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 10px 11px;
            border: 1px solid #e2ebee;
            border-radius: 8px;
            background: #fafcfc;
        }

        .kp-info-icon {
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 29px;
            border-radius: 7px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-info-icon svg {
            width: 16px;
            height: 16px;
        }

        .kp-info-content {
            min-width: 0;
        }

        .kp-info-title {
            color: var(--kp-primary-dark);
            font-size: 13px;
            line-height: 1.35;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .kp-info-text {
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-note {
            margin-top: 12px;
            padding: 11px 12px;
            border-radius: 8px;
            border: 1px solid #d3e4e9;
            background: var(--kp-primary-soft);
            color: #3e5c66;
            font-size: 12px;
            line-height: 1.5;
        }

        .kp-note strong {
            color: var(--kp-primary-dark);
        }

        /* ================================================================
           LIVE PREVIEW
        ================================================================= */

        .kp-preview {
            border: 1px solid #dfe9ec;
            border-radius: 8px;
            background: #fbfcfd;
        }

        .kp-preview-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-bottom: 1px solid #e7eef0;
        }

        .kp-preview-title {
            color: var(--kp-primary-dark);
            font-size: 13px;
            font-weight: 800;
        }

        .kp-preview-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 7px;
            border-radius: 999px;
            background: var(--kp-success-soft);
            color: var(--kp-success);
            font-size: 11px;
            font-weight: 800;
        }

        .kp-preview-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--kp-success);
        }

        .kp-preview-body {
            padding: 12px;
        }

        .kp-preview-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-preview-code {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .kp-preview-meta {
            display: grid;
            gap: 7px;
            margin-top: 11px;
        }

        .kp-preview-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 7px;
            border-bottom: 1px dashed #e1e9eb;
        }

        .kp-preview-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .kp-preview-label {
            color: var(--kp-muted);
            font-size: 12px;
        }

        .kp-preview-value {
            color: var(--kp-text);
            font-size: 12px;
            font-weight: 700;
            text-align: right;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================= */

        @media (max-width: 1050px) {
            .kp-layout {
                grid-template-columns: minmax(0, 1fr) 300px;
            }
        }

        @media (max-width: 900px) {
            .kp-layout {
                grid-template-columns: 1fr;
            }

            .kp-side-column {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
                align-items: start;
            }

            .kp-side-column .kp-card + .kp-card {
                margin-top: 0;
            }
        }

        @media (max-width: 700px) {
            .kp-salary-create {
                padding: 5px 6px 22px;
            }

            .kp-page-header {
                align-items: stretch;
                flex-direction: column;
                gap: 10px;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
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

            .kp-card-header,
            .kp-card-body {
                padding-left: 14px;
                padding-right: 14px;
            }

            .kp-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }
        }

        @media (max-width: 450px) {
            .kp-title {
                font-size: 22px;
            }

            .kp-description {
                font-size: 13px;
            }

            .kp-status-options {
                grid-template-columns: 1fr;
            }

            .kp-side-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="kp-salary-create">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}

        <div class="kp-page-header">

            <div class="kp-header-left">

                <div class="kp-breadcrumbs">
                    <a href="{{ route('dashboard') }}">Dashboard</a>

                    <span class="kp-breadcrumb-separator">/</span>

                    <a href="{{ route('salary-structures.index') }}">
                        Salary Structures
                    </a>

                    <span class="kp-breadcrumb-separator">/</span>

                    <span>Create</span>
                </div>

                <h1 class="kp-title">
                    Create Salary Structure
                </h1>

                <p class="kp-description">
                    Define a reusable salary framework that can later be assigned
                    to employees and used during payroll processing.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('salary-structures.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <span class="kp-icon">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M19 12H5"></path>
                            <path d="m12 19-7-7 7-7"></path>
                        </svg>
                    </span>

                    Back to Structures
                </a>

            </div>

        </div>

        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}

        @if($errors->any())

            <div class="kp-alert kp-alert-error">

                <div class="kp-alert-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 8v5"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>

                <div class="kp-alert-content">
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
             MAIN CONTENT
        ================================================================= --}}

        <div class="kp-layout">

            {{-- ============================================================
                 MAIN COLUMN
            ============================================================= --}}

            <div class="kp-main-column">

                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <h2 class="kp-card-title">
                                Structure Details
                            </h2>

                            <p class="kp-card-subtitle">
                                Enter the information used to identify and
                                manage this salary structure.
                            </p>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <form
                            method="POST"
                            action="{{ route('salary-structures.store') }}"
                            id="salaryStructureForm"
                        >

                            @csrf

                            <div class="kp-form-grid">

                                {{-- =================================================
                                     STRUCTURE NAME
                                ================================================== --}}

                                <div class="kp-field">

                                    <label
                                        for="name"
                                        class="kp-label"
                                    >
                                        Structure Name
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="kp-input @error('name') kp-input-error @enderror"
                                        value="{{ old('name') }}"
                                        placeholder="e.g. Standard Monthly Salary"
                                        maxlength="255"
                                        required
                                        autofocus
                                    >

                                    <div class="kp-help">
                                        Use a clear name that payroll administrators
                                        can easily recognize.
                                    </div>

                                    @error('name')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- =================================================
                                     STRUCTURE CODE
                                ================================================== --}}

                                <div class="kp-field">

                                    <label
                                        for="code"
                                        class="kp-label"
                                    >
                                        Structure Code
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="code"
                                        name="code"
                                        class="kp-input @error('code') kp-input-error @enderror"
                                        value="{{ old('code') }}"
                                        placeholder="e.g. STANDARD_MONTHLY"
                                        maxlength="50"
                                        required
                                        autocomplete="off"
                                    >

                                    <div class="kp-help">
                                        Unique code using letters, numbers,
                                        hyphens or underscores.
                                    </div>

                                    @error('code')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- =================================================
                                     EFFECTIVE DATE
                                ================================================== --}}

                                <div class="kp-field">

                                    <label
                                        for="effective_date"
                                        class="kp-label"
                                    >
                                        Effective Date
                                    </label>

                                    <input
                                        type="date"
                                        id="effective_date"
                                        name="effective_date"
                                        class="kp-input @error('effective_date') kp-input-error @enderror"
                                        value="{{ old('effective_date') }}"
                                    >

                                    <div class="kp-help">
                                        The date from which this structure
                                        is intended to apply.
                                    </div>

                                    @error('effective_date')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- =================================================
                                     STATUS
                                ================================================== --}}

                                <div class="kp-field">

                                    <label class="kp-label">
                                        Status
                                        <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-status-options">

                                        <div class="kp-status-option">

                                            <input
                                                type="radio"
                                                name="status"
                                                id="status_active"
                                                value="active"
                                                @checked(old('status', 'active') === 'active')
                                            >

                                            <label
                                                for="status_active"
                                                class="kp-status-label"
                                            >
                                                <span class="kp-status-dot"></span>
                                                Active
                                            </label>

                                        </div>

                                        <div class="kp-status-option">

                                            <input
                                                type="radio"
                                                name="status"
                                                id="status_inactive"
                                                value="inactive"
                                                @checked(old('status') === 'inactive')
                                            >

                                            <label
                                                for="status_inactive"
                                                class="kp-status-label"
                                            >
                                                <span class="kp-status-dot"></span>
                                                Inactive
                                            </label>

                                        </div>

                                    </div>

                                    <div class="kp-help">
                                        Active structures can be assigned to
                                        employees and used for payroll.
                                    </div>

                                    @error('status')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- =================================================
                                     DESCRIPTION
                                ================================================== --}}

                                <div class="kp-field kp-field-full">

                                    <label
                                        for="description"
                                        class="kp-label"
                                    >
                                        Description
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        class="kp-textarea @error('description') kp-textarea-error @enderror"
                                        placeholder="Describe who this salary structure is intended for, such as permanent staff, management, contract staff or a specific employee group."
                                    >{{ old('description') }}</textarea>

                                    <div class="kp-help">
                                        Optional. A useful description helps
                                        distinguish similar salary structures.
                                    </div>

                                    @error('description')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            {{-- =================================================
                                 FORM ACTIONS
                            ================================================== --}}

                            <div class="kp-form-actions">

                                <a
                                    href="{{ route('salary-structures.index') }}"
                                    class="kp-btn kp-btn-secondary"
                                >
                                    Cancel
                                </a>

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-primary"
                                >

                                    <span class="kp-icon">
                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <path d="M12 5v14"></path>
                                            <path d="M5 12h14"></path>
                                        </svg>
                                    </span>

                                    Create Salary Structure

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

            {{-- ============================================================
                 SIDE COLUMN
            ============================================================= --}}

            <div class="kp-side-column">

                {{-- ========================================================
                     LIVE PREVIEW
                ========================================================= --}}

                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <h2 class="kp-card-title">
                                Structure Preview
                            </h2>

                            <p class="kp-card-subtitle">
                                A quick view of how this structure will appear.
                            </p>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-preview">

                            <div class="kp-preview-head">

                                <div class="kp-preview-title">
                                    Salary Structure
                                </div>

                                <div class="kp-preview-status">
                                    <span class="kp-preview-status-dot"></span>
                                    <span id="previewStatus">Active</span>
                                </div>

                            </div>

                            <div class="kp-preview-body">

                                <p
                                    class="kp-preview-name"
                                    id="previewName"
                                >
                                    Standard Monthly Salary
                                </p>

                                <div
                                    class="kp-preview-code"
                                    id="previewCode"
                                >
                                    STRUCTURE CODE
                                </div>

                                <div class="kp-preview-meta">

                                    <div class="kp-preview-row">

                                        <span class="kp-preview-label">
                                            Effective date
                                        </span>

                                        <span
                                            class="kp-preview-value"
                                            id="previewDate"
                                        >
                                            Not specified
                                        </span>

                                    </div>

                                    <div class="kp-preview-row">

                                        <span class="kp-preview-label">
                                            Components
                                        </span>

                                        <span class="kp-preview-value">
                                            Configure after creation
                                        </span>

                                    </div>

                                    <div class="kp-preview-row">

                                        <span class="kp-preview-label">
                                            Employees
                                        </span>

                                        <span class="kp-preview-value">
                                            None assigned
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     STRUCTURE FLOW
                ========================================================= --}}

                <div class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <h2 class="kp-card-title">
                                What Happens Next?
                            </h2>

                            <p class="kp-card-subtitle">
                                Build the structure in a few controlled steps.
                            </p>

                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-info-list">

                            {{-- Component --}}

                            <div class="kp-info-item">

                                <div class="kp-info-icon">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect
                                            x="3"
                                            y="4"
                                            width="18"
                                            height="16"
                                            rx="2"
                                        ></rect>

                                        <path d="M8 8h8"></path>
                                        <path d="M8 12h8"></path>
                                        <path d="M8 16h5"></path>
                                    </svg>
                                </div>

                                <div class="kp-info-content">

                                    <div class="kp-info-title">
                                        1. Add Salary Components
                                    </div>

                                    <div class="kp-info-text">
                                        Add earnings, deductions and employer
                                        contributions to the structure.
                                    </div>

                                </div>

                            </div>

                            {{-- Calculation --}}

                            <div class="kp-info-item">

                                <div class="kp-info-icon">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M4 19h16"></path>
                                        <path d="M6 16V8"></path>
                                        <path d="M10 16V5"></path>
                                        <path d="M14 16v-4"></path>
                                        <path d="M18 16V9"></path>
                                    </svg>
                                </div>

                                <div class="kp-info-content">

                                    <div class="kp-info-title">
                                        2. Configure Calculations
                                    </div>

                                    <div class="kp-info-text">
                                        Components can use fixed amounts,
                                        percentages or percentages of basic salary.
                                    </div>

                                </div>

                            </div>

                            {{-- Assignment --}}

                            <div class="kp-info-item">

                                <div class="kp-info-icon">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <circle
                                            cx="9"
                                            cy="8"
                                            r="3"
                                        ></circle>

                                        <path d="M3 20c.6-3.2 2.6-5 6-5s5.4 1.8 6 5"></path>

                                        <path d="M16 11c2.8.2 4.4 1.8 5 4"></path>

                                        <path d="M16 5.5a2.5 2.5 0 0 1 0 5"></path>
                                    </svg>
                                </div>

                                <div class="kp-info-content">

                                    <div class="kp-info-title">
                                        3. Assign Employees
                                    </div>

                                    <div class="kp-info-text">
                                        Assign the completed structure to employees
                                        with an effective date and basic salary.
                                    </div>

                                </div>

                            </div>

                            {{-- Payroll --}}

                            <div class="kp-info-item">

                                <div class="kp-info-icon">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <rect
                                            x="3"
                                            y="5"
                                            width="18"
                                            height="14"
                                            rx="2"
                                        ></rect>

                                        <path d="M7 9h10"></path>
                                        <path d="M7 13h5"></path>
                                        <path d="M16 13h1"></path>
                                    </svg>
                                </div>

                                <div class="kp-info-content">

                                    <div class="kp-info-title">
                                        4. Process Payroll
                                    </div>

                                    <div class="kp-info-text">
                                        The configured structure becomes part of
                                        the payroll calculation and reporting flow.
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="kp-note">
                            <strong>Best practice:</strong>
                            Build reusable structures such as
                            <strong>Standard Monthly</strong>,
                            <strong>Management</strong> or
                            <strong>Contract Staff</strong> rather than creating
                            a separate structure for every employee.
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- ================================================================
         LIVE PREVIEW SCRIPT
    ================================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const nameInput = document.getElementById('name');
            const codeInput = document.getElementById('code');
            const dateInput = document.getElementById('effective_date');

            const activeStatus = document.getElementById('status_active');
            const inactiveStatus = document.getElementById('status_inactive');

            const previewName = document.getElementById('previewName');
            const previewCode = document.getElementById('previewCode');
            const previewDate = document.getElementById('previewDate');
            const previewStatus = document.getElementById('previewStatus');

            function updatePreview() {

                if (nameInput) {
                    const name = nameInput.value.trim();

                    previewName.textContent =
                        name !== ''
                            ? name
                            : 'Standard Monthly Salary';
                }

                if (codeInput) {
                    const code = codeInput.value.trim();

                    previewCode.textContent =
                        code !== ''
                            ? code.toUpperCase()
                            : 'STRUCTURE CODE';
                }

                if (dateInput) {
                    if (dateInput.value) {

                        const date = new Date(
                            dateInput.value + 'T00:00:00'
                        );

                        if (!Number.isNaN(date.getTime())) {
                            previewDate.textContent =
                                date.toLocaleDateString('en-GB', {
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric'
                                });
                        }

                    } else {
                        previewDate.textContent = 'Not specified';
                    }
                }

                if (previewStatus) {

                    if (inactiveStatus && inactiveStatus.checked) {
                        previewStatus.textContent = 'Inactive';
                    } else {
                        previewStatus.textContent = 'Active';
                    }

                }
            }

            if (nameInput) {
                nameInput.addEventListener('input', updatePreview);
            }

            if (codeInput) {
                codeInput.addEventListener('input', updatePreview);
            }

            if (dateInput) {
                dateInput.addEventListener('change', updatePreview);
            }

            if (activeStatus) {
                activeStatus.addEventListener('change', updatePreview);
            }

            if (inactiveStatus) {
                inactiveStatus.addEventListener('change', updatePreview);
            }

            updatePreview();

        });
    </script>

</x-app-layout>