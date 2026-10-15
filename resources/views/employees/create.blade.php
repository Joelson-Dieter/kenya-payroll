<x-app-layout title="Add Employee">

    <style>
        .kp-employee-form-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 30px;
            font-size: 16px;
            color: #243746;
        }

        .kp-form-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 14px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: #71808c;
            font-size: 14px;
            font-weight: 500;
        }

        .kp-breadcrumb a {
            color: #71808c;
            text-decoration: none;
        }

        .kp-breadcrumb a:hover {
            color: #0d4154;
        }

        .kp-breadcrumb span:last-child {
            color: #0d4154;
            font-weight: 700;
        }

        .kp-form-title {
            margin: 0;
            color: #0d4154;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-form-subtitle {
            margin: 5px 0 0;
            color: #6b7a86;
            font-size: 15px;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all .16s ease;
        }

        .kp-btn-secondary {
            border: 1px solid #ccd9df;
            background: #fff;
            color: #50636d;
        }

        .kp-btn-secondary:hover {
            border-color: #9eb1ba;
            background: #f6f8f9;
            color: #0d4154;
        }

        .kp-btn-primary {
            border: 1px solid #0d4154;
            background: #0d4154;
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .14);
        }

        .kp-btn-primary:hover {
            border-color: #092f3e;
            background: #092f3e;
            color: #fff;
            transform: translateY(-1px);
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
            border: 1px solid #edcccc;
            border-radius: 8px;
            background: #fff5f5;
            color: #9c3434;
            font-size: 14px;
        }

        .kp-alert strong {
            display: block;
            margin-bottom: 4px;
        }

        .kp-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, 360px);
            gap: 14px;
            align-items: start;
        }

        .kp-main-column {
            min-width: 0;
        }

        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 14px;
            border: 1px solid #dce5e9;
            border-radius: 10px;
            background: #fff;
            box-shadow:
                0 4px 13px rgba(18, 45, 57, .065),
                4px 4px 0 rgba(13, 65, 84, .025);
        }

        .kp-card::before {
            content: "";
            display: block;
            height: 3px;
            background: linear-gradient(
                90deg,
                #0d4154,
                #2d7186,
                #0d4154
            );
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px 12px;
            border-bottom: 1px solid #e6ecef;
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kp-card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #edf5f7;
            color: #0d4154;
        }

        .kp-card-title {
            color: #0d4154;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-card-description {
            margin-top: 2px;
            color: #788791;
            font-size: 13px;
        }

        .kp-card-body {
            padding: 16px;
        }

        .kp-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field.full {
            grid-column: 1 / -1;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #40545f;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-required {
            color: #b23b3b;
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            border: 1px solid #ccd9df;
            border-radius: 7px;
            background: #fff;
            color: #263944;
            font: inherit;
            font-size: 14px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .kp-input,
        .kp-select {
            height: 41px;
            padding: 0 11px;
        }

        .kp-textarea {
            min-height: 95px;
            padding: 10px 11px;
            resize: vertical;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input.is-invalid,
        .kp-select.is-invalid,
        .kp-textarea.is-invalid {
            border-color: #c85b5b;
            background: #fffafa;
        }

        .kp-help {
            margin-top: 5px;
            color: #7c8b94;
            font-size: 12px;
            line-height: 1.45;
        }

        .kp-error {
            margin-top: 5px;
            color: #a33a3a;
            font-size: 12px;
            font-weight: 600;
        }

        .kp-check-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .kp-check {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px;
            border: 1px solid #dce5e9;
            border-radius: 8px;
            background: #fafcfc;
            cursor: pointer;
        }

        .kp-check:hover {
            border-color: #b9ccd4;
            background: #f7fafb;
        }

        .kp-check input {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            accent-color: #0d4154;
        }

        .kp-check-title {
            color: #334b57;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-check-text {
            margin-top: 2px;
            color: #7b8992;
            font-size: 12px;
            line-height: 1.4;
        }

        .kp-radio-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .kp-radio {
            position: relative;
        }

        .kp-radio input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .kp-radio label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 7px 9px;
            border: 1px solid #ccd9df;
            border-radius: 7px;
            background: #fff;
            color: #52646e;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
        }

        .kp-radio input:checked + label {
            border-color: #0d4154;
            background: #edf5f7;
            color: #0d4154;
            box-shadow: inset 0 0 0 1px #0d4154;
        }

        .kp-summary-card {
            position: sticky;
            top: 12px;
        }

        .kp-summary {
            padding: 16px;
        }

        .kp-summary-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border: 1px solid #c7d9df;
            border-radius: 14px;
            background: #edf5f7;
            color: #0d4154;
            font-size: 20px;
            font-weight: 800;
        }

        .kp-summary-name {
            margin-bottom: 3px;
            color: #173b4a;
            font-size: 17px;
            font-weight: 800;
            text-align: center;
        }

        .kp-summary-number {
            color: #788791;
            font-size: 13px;
            text-align: center;
        }

        .kp-summary-divider {
            height: 1px;
            margin: 15px 0;
            background: #e4ebee;
        }

        .kp-summary-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-summary-row:last-child {
            border-bottom: 0;
        }

        .kp-summary-label {
            color: #7a8992;
            font-size: 13px;
        }

        .kp-summary-value {
            color: #344b56;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
        }

        .kp-info-box {
            padding: 12px;
            border: 1px solid #d5e4e9;
            border-radius: 8px;
            background: #f3f8fa;
            color: #506771;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding: 14px 16px;
            border-top: 1px solid #e5ecef;
            background: #fafcfc;
        }

        @media (max-width: 1050px) {
            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                position: static;
            }
        }

        @media (max-width: 700px) {
            .kp-employee-form-page {
                padding: 7px 8px 20px;
            }

            .kp-form-header {
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-fields,
            .kp-check-grid {
                grid-template-columns: 1fr;
            }

            .kp-field.full {
                grid-column: auto;
            }

            .kp-radio-grid {
                grid-template-columns: 1fr;
            }

            .kp-form-footer {
                flex-direction: column-reverse;
            }

            .kp-form-footer .kp-btn {
                width: 100%;
            }
        }
    </style>

    <div class="kp-employee-form-page">

        {{-- ================================================================
             HEADER
        ================================================================= --}}
        <div class="kp-form-header">

            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('employees.index') }}">Employees</a>
                    <span>/</span>
                    <span>Add Employee</span>
                </div>

                <h1 class="kp-form-title">Add Employee</h1>

                <p class="kp-form-subtitle">
                    Create a complete employee record for payroll processing.
                </p>
            </div>

            <div class="kp-header-actions">
                <a
                    href="{{ route('employees.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>
                    Back to Employees
                </a>
            </div>

        </div>

        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}
        @if ($errors->any())
            <div class="kp-alert">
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

        <form
            method="POST"
            action="{{ route('employees.store') }}"
        >
            @csrf

            <div class="kp-form-grid">

                {{-- ========================================================
                     MAIN COLUMN
                ========================================================= --}}
                <div class="kp-main-column">

                    {{-- ====================================================
                         PERSONAL INFORMATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Personal Information
                                    </div>

                                    <div class="kp-card-description">
                                        Basic identification and personal details.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="first_name">
                                        First Name <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="first_name"
                                        name="first_name"
                                        value="{{ old('first_name') }}"
                                        class="kp-input @error('first_name') is-invalid @enderror"
                                        required
                                        autofocus
                                    >

                                    @error('first_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="middle_name">
                                        Middle Name
                                    </label>

                                    <input
                                        type="text"
                                        id="middle_name"
                                        name="middle_name"
                                        value="{{ old('middle_name') }}"
                                        class="kp-input @error('middle_name') is-invalid @enderror"
                                    >

                                    @error('middle_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="last_name">
                                        Last Name <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="last_name"
                                        name="last_name"
                                        value="{{ old('last_name') }}"
                                        class="kp-input @error('last_name') is-invalid @enderror"
                                        required
                                    >

                                    @error('last_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="other_name">
                                        Other Name
                                    </label>

                                    <input
                                        type="text"
                                        id="other_name"
                                        name="other_name"
                                        value="{{ old('other_name') }}"
                                        class="kp-input @error('other_name') is-invalid @enderror"
                                    >

                                    @error('other_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="gender">Gender</label>

                                    <select
                                        id="gender"
                                        name="gender"
                                        class="kp-select @error('gender') is-invalid @enderror"
                                    >
                                        <option value="">Select gender</option>
                                        <option value="male" @selected(old('gender') === 'male')>
                                            Male
                                        </option>
                                        <option value="female" @selected(old('gender') === 'female')>
                                            Female
                                        </option>
                                        <option value="other" @selected(old('gender') === 'other')>
                                            Other
                                        </option>
                                    </select>

                                    @error('gender')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="date_of_birth">Date of Birth</label>

                                    <input
                                        type="date"
                                        id="date_of_birth"
                                        name="date_of_birth"
                                        value="{{ old('date_of_birth') }}"
                                        class="kp-input @error('date_of_birth') is-invalid @enderror"
                                    >

                                    @error('date_of_birth')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="national_id">National ID</label>

                                    <input
                                        type="text"
                                        id="national_id"
                                        name="national_id"
                                        value="{{ old('national_id') }}"
                                        class="kp-input @error('national_id') is-invalid @enderror"
                                        placeholder="e.g. 12345678"
                                    >

                                    @error('national_id')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="passport_number">
                                        Passport Number
                                    </label>

                                    <input
                                        type="text"
                                        id="passport_number"
                                        name="passport_number"
                                        value="{{ old('passport_number') }}"
                                        class="kp-input @error('passport_number') is-invalid @enderror"
                                    >

                                    @error('passport_number')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         CONTACT INFORMATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                                            19.79 19.79 0 0 1-8.63-3.07
                                            19.5 19.5 0 0 1-6-6
                                            19.79 19.79 0 0 1-3.07-8.67
                                            A2 2 0 0 1 4.11 2h3
                                            a2 2 0 0 1 2 1.72
                                            12.84 12.84 0 0 0 .7 2.81
                                            2 2 0 0 1-.45 2.11L8.09 9.91
                                            a16 16 0 0 0 6 6l1.27-1.27
                                            a2 2 0 0 1 2.11-.45
                                            12.84 12.84 0 0 0 2.81.7
                                            A2 2 0 0 1 22 16.92z">
                                        </path>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Contact Information
                                    </div>

                                    <div class="kp-card-description">
                                        Employee contact and residential details.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="phone">Phone Number</label>

                                    <input
                                        type="text"
                                        id="phone"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        class="kp-input @error('phone') is-invalid @enderror"
                                        placeholder="e.g. 0712345678"
                                    >

                                    @error('phone')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="alternative_phone">
                                        Alternative Phone
                                    </label>

                                    <input
                                        type="text"
                                        id="alternative_phone"
                                        name="alternative_phone"
                                        value="{{ old('alternative_phone') }}"
                                        class="kp-input @error('alternative_phone') is-invalid @enderror"
                                    >

                                    @error('alternative_phone')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="email">Email Address</label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="kp-input @error('email') is-invalid @enderror"
                                        placeholder="employee@example.com"
                                    >

                                    @error('email')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="city">City / Town</label>

                                    <input
                                        type="text"
                                        id="city"
                                        name="city"
                                        value="{{ old('city') }}"
                                        class="kp-input @error('city') is-invalid @enderror"
                                        placeholder="e.g. Nairobi"
                                    >

                                    @error('city')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="county">County</label>

                                    <input
                                        type="text"
                                        id="county"
                                        name="county"
                                        value="{{ old('county') }}"
                                        class="kp-input @error('county') is-invalid @enderror"
                                    >

                                    @error('county')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field full">
                                    <label for="physical_address">
                                        Physical Address
                                    </label>

                                    <textarea
                                        id="physical_address"
                                        name="physical_address"
                                        class="kp-textarea @error('physical_address') is-invalid @enderror"
                                        placeholder="Physical address or residential location..."
                                    >{{ old('physical_address') }}</textarea>

                                    @error('physical_address')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         EMPLOYMENT INFORMATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <rect x="3" y="7" width="18" height="13"
                                              rx="2"></rect>
                                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <path d="M3 12h18"></path>
                                        <path d="M10 12v2h4v-2"></path>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Employment Information
                                    </div>

                                    <div class="kp-card-description">
                                        Employment dates, position, department and work arrangement.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="employee_number">
                                        Employee Number <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="employee_number"
                                        name="employee_number"
                                        value="{{ old('employee_number', $nextEmployeeNumber) }}"
                                        class="kp-input @error('employee_number') is-invalid @enderror"
                                        required
                                    >

                                    <div class="kp-help">
                                        You may change the automatically generated number if your organization uses a different numbering scheme.
                                    </div>

                                    @error('employee_number')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="employment_date">
                                        Employment Date <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="employment_date"
                                        name="employment_date"
                                        value="{{ old('employment_date') }}"
                                        class="kp-input @error('employment_date') is-invalid @enderror"
                                        required
                                    >

                                    @error('employment_date')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="employment_type">
                                        Employment Type <span class="kp-required">*</span>
                                    </label>

                                    <select
                                        id="employment_type"
                                        name="employment_type"
                                        class="kp-select @error('employment_type') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">Select type</option>

                                        @foreach ([
                                            'permanent' => 'Permanent',
                                            'contract' => 'Contract',
                                            'casual' => 'Casual',
                                            'part_time' => 'Part Time',
                                            'intern' => 'Intern',
                                            'apprentice' => 'Apprentice',
                                            'temporary' => 'Temporary',
                                        ] as $value => $label)
                                            <option
                                                value="{{ $value }}"
                                                @selected(old('employment_type', 'permanent') === $value)
                                            >
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('employment_type')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="department">Department</label>

                                    <input
                                        type="text"
                                        id="department"
                                        name="department"
                                        value="{{ old('department') }}"
                                        list="department-options"
                                        class="kp-input @error('department') is-invalid @enderror"
                                        placeholder="e.g. Finance"
                                    >

                                    <datalist id="department-options">
                                        @foreach ($departments as $department)
                                            <option value="{{ $department }}">
                                        @endforeach
                                    </datalist>

                                    @error('department')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="job_title">Job Title / Position</label>

                                    <input
                                        type="text"
                                        id="job_title"
                                        name="job_title"
                                        value="{{ old('job_title') }}"
                                        class="kp-input @error('job_title') is-invalid @enderror"
                                        placeholder="e.g. Accountant"
                                    >

                                    @error('job_title')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="work_location">Work Location</label>

                                    <input
                                        type="text"
                                        id="work_location"
                                        name="work_location"
                                        value="{{ old('work_location') }}"
                                        class="kp-input @error('work_location') is-invalid @enderror"
                                        placeholder="e.g. Head Office"
                                    >

                                    @error('work_location')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="supervisor">Supervisor / Manager</label>

                                    <input
                                        type="text"
                                        id="supervisor"
                                        name="supervisor"
                                        value="{{ old('supervisor') }}"
                                        class="kp-input @error('supervisor') is-invalid @enderror"
                                    >

                                    @error('supervisor')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="probation_end_date">
                                        Probation End Date
                                    </label>

                                    <input
                                        type="date"
                                        id="probation_end_date"
                                        name="probation_end_date"
                                        value="{{ old('probation_end_date') }}"
                                        class="kp-input @error('probation_end_date') is-invalid @enderror"
                                    >

                                    @error('probation_end_date')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="confirmation_date">
                                        Confirmation Date
                                    </label>

                                    <input
                                        type="date"
                                        id="confirmation_date"
                                        name="confirmation_date"
                                        value="{{ old('confirmation_date') }}"
                                        class="kp-input @error('confirmation_date') is-invalid @enderror"
                                    >

                                    @error('confirmation_date')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         PAYROLL INFORMATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                        <path d="M7 15h2"></path>
                                        <path d="M15 9h2"></path>
                                        <path d="M7 9h5"></path>
                                        <path d="M7 12h7"></path>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Payroll Information
                                    </div>

                                    <div class="kp-card-description">
                                        Basic salary, pay frequency and overtime eligibility.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="basic_salary">
                                        Basic Salary (KES) <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="basic_salary"
                                        name="basic_salary"
                                        value="{{ old('basic_salary', '0.00') }}"
                                        class="kp-input @error('basic_salary') is-invalid @enderror"
                                        min="0"
                                        step="0.01"
                                        required
                                    >

                                    @error('basic_salary')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label>
                                        Pay Frequency <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-radio-grid">

                                        @foreach ([
                                            'monthly' => 'Monthly',
                                            'weekly' => 'Weekly',
                                            'bi_weekly' => 'Bi-Weekly',
                                            'daily' => 'Daily',
                                        ] as $value => $label)

                                            <div class="kp-radio">
                                                <input
                                                    type="radio"
                                                    id="pay_frequency_{{ $value }}"
                                                    name="pay_frequency"
                                                    value="{{ $value }}"
                                                    @checked(old('pay_frequency', 'monthly') === $value)
                                                >

                                                <label for="pay_frequency_{{ $value }}">
                                                    {{ $label }}
                                                </label>
                                            </div>

                                        @endforeach

                                    </div>

                                    @error('pay_frequency')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field full">

                                    <div class="kp-check-grid">

                                        <label class="kp-check">
                                            <input
                                                type="checkbox"
                                                name="overtime_eligible"
                                                value="1"
                                                @checked(old('overtime_eligible', true))
                                            >

                                            <span>
                                                <span class="kp-check-title">
                                                    Overtime Eligible
                                                </span>

                                                <span class="kp-check-text">
                                                    Allow this employee to be included in overtime calculations.
                                                </span>
                                            </span>
                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         STATUTORY INFORMATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"></path>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Kenyan Statutory & Tax Information
                                    </div>

                                    <div class="kp-card-description">
                                        KRA, NSSF, SHA, PAYE and pension details.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="kra_pin">KRA PIN</label>

                                    <input
                                        type="text"
                                        id="kra_pin"
                                        name="kra_pin"
                                        value="{{ old('kra_pin') }}"
                                        class="kp-input @error('kra_pin') is-invalid @enderror"
                                        placeholder="e.g. A123456789Z"
                                    >

                                    @error('kra_pin')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="nssf_number">NSSF Number</label>

                                    <input
                                        type="text"
                                        id="nssf_number"
                                        name="nssf_number"
                                        value="{{ old('nssf_number') }}"
                                        class="kp-input @error('nssf_number') is-invalid @enderror"
                                    >

                                    @error('nssf_number')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="sha_number">SHA Number</label>

                                    <input
                                        type="text"
                                        id="sha_number"
                                        name="sha_number"
                                        value="{{ old('sha_number') }}"
                                        class="kp-input @error('sha_number') is-invalid @enderror"
                                    >

                                    @error('sha_number')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field full">

                                    <div class="kp-check-grid">

                                        <label class="kp-check">
                                            <input
                                                type="checkbox"
                                                name="paye_applicable"
                                                value="1"
                                                @checked(old('paye_applicable', true))
                                            >

                                            <span>
                                                <span class="kp-check-title">
                                                    PAYE Applicable
                                                </span>

                                                <span class="kp-check-text">
                                                    Include this employee in PAYE calculations.
                                                </span>
                                            </span>
                                        </label>

                                        <label class="kp-check">
                                            <input
                                                type="checkbox"
                                                name="tax_relief_applicable"
                                                value="1"
                                                @checked(old('tax_relief_applicable', true))
                                            >

                                            <span>
                                                <span class="kp-check-title">
                                                    Tax Relief Applicable
                                                </span>

                                                <span class="kp-check-text">
                                                    Apply applicable employee tax relief during payroll processing.
                                                </span>
                                            </span>
                                        </label>

                                        <label class="kp-check">
                                            <input
                                                type="checkbox"
                                                id="pension_applicable"
                                                name="pension_applicable"
                                                value="1"
                                                @checked(old('pension_applicable', false))
                                            >

                                            <span>
                                                <span class="kp-check-title">
                                                    Pension Applicable
                                                </span>

                                                <span class="kp-check-text">
                                                    Enable employee and employer pension contributions.
                                                </span>
                                            </span>
                                        </label>

                                    </div>

                                </div>

                                <div class="kp-field">
                                    <label for="employee_pension_rate">
                                        Employee Pension Rate (%)
                                    </label>

                                    <input
                                        type="number"
                                        id="employee_pension_rate"
                                        name="employee_pension_rate"
                                        value="{{ old('employee_pension_rate', '0') }}"
                                        class="kp-input @error('employee_pension_rate') is-invalid @enderror"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                    >

                                    @error('employee_pension_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="employer_pension_rate">
                                        Employer Pension Rate (%)
                                    </label>

                                    <input
                                        type="number"
                                        id="employer_pension_rate"
                                        name="employer_pension_rate"
                                        value="{{ old('employer_pension_rate', '0') }}"
                                        class="kp-input @error('employer_pension_rate') is-invalid @enderror"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                    >

                                    @error('employer_pension_rate')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         PAYMENT INFORMATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <rect x="2" y="5" width="20" height="14"
                                              rx="2"></rect>
                                        <path d="M2 10h20"></path>
                                        <path d="M6 15h3"></path>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Salary Payment Details
                                    </div>

                                    <div class="kp-card-description">
                                        Select how the employee receives salary.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field full">
                                    <label>
                                        Payment Method <span class="kp-required">*</span>
                                    </label>

                                    <div class="kp-radio-grid">

                                        @foreach ([
                                            'bank' => 'Bank',
                                            'mpesa' => 'M-Pesa',
                                            'cash' => 'Cash',
                                        ] as $value => $label)

                                            <div class="kp-radio">
                                                <input
                                                    type="radio"
                                                    id="payment_method_{{ $value }}"
                                                    name="payment_method"
                                                    value="{{ $value }}"
                                                    @checked(old('payment_method', 'bank') === $value)
                                                >

                                                <label for="payment_method_{{ $value }}">
                                                    {{ $label }}
                                                </label>
                                            </div>

                                        @endforeach

                                    </div>

                                    @error('payment_method')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="bank_name">Bank Name</label>

                                    <input
                                        type="text"
                                        id="bank_name"
                                        name="bank_name"
                                        value="{{ old('bank_name') }}"
                                        class="kp-input @error('bank_name') is-invalid @enderror"
                                        placeholder="e.g. KCB"
                                    >

                                    @error('bank_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="bank_branch">Bank Branch</label>

                                    <input
                                        type="text"
                                        id="bank_branch"
                                        name="bank_branch"
                                        value="{{ old('bank_branch') }}"
                                        class="kp-input @error('bank_branch') is-invalid @enderror"
                                    >

                                    @error('bank_branch')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="bank_account_name">
                                        Bank Account Name
                                    </label>

                                    <input
                                        type="text"
                                        id="bank_account_name"
                                        name="bank_account_name"
                                        value="{{ old('bank_account_name') }}"
                                        class="kp-input @error('bank_account_name') is-invalid @enderror"
                                    >

                                    @error('bank_account_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="bank_account_number">
                                        Bank Account Number
                                    </label>

                                    <input
                                        type="text"
                                        id="bank_account_number"
                                        name="bank_account_number"
                                        value="{{ old('bank_account_number') }}"
                                        class="kp-input @error('bank_account_number') is-invalid @enderror"
                                    >

                                    @error('bank_account_number')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="mpesa_phone">M-Pesa Phone</label>

                                    <input
                                        type="text"
                                        id="mpesa_phone"
                                        name="mpesa_phone"
                                        value="{{ old('mpesa_phone') }}"
                                        class="kp-input @error('mpesa_phone') is-invalid @enderror"
                                        placeholder="e.g. 0712345678"
                                    >

                                    @error('mpesa_phone')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         NEXT OF KIN
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M3 21v-2a6 6 0 0 1 12 0v2"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        <path d="M21 21v-2a6 6 0 0 0-3-5.19"></path>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Next of Kin
                                    </div>

                                    <div class="kp-card-description">
                                        Emergency and next-of-kin contact details.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field">
                                    <label for="next_of_kin_name">
                                        Full Name
                                    </label>

                                    <input
                                        type="text"
                                        id="next_of_kin_name"
                                        name="next_of_kin_name"
                                        value="{{ old('next_of_kin_name') }}"
                                        class="kp-input @error('next_of_kin_name') is-invalid @enderror"
                                    >

                                    @error('next_of_kin_name')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="next_of_kin_relationship">
                                        Relationship
                                    </label>

                                    <input
                                        type="text"
                                        id="next_of_kin_relationship"
                                        name="next_of_kin_relationship"
                                        value="{{ old('next_of_kin_relationship') }}"
                                        class="kp-input @error('next_of_kin_relationship') is-invalid @enderror"
                                        placeholder="e.g. Spouse"
                                    >

                                    @error('next_of_kin_relationship')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="next_of_kin_phone">
                                        Phone Number
                                    </label>

                                    <input
                                        type="text"
                                        id="next_of_kin_phone"
                                        name="next_of_kin_phone"
                                        value="{{ old('next_of_kin_phone') }}"
                                        class="kp-input @error('next_of_kin_phone') is-invalid @enderror"
                                    >

                                    @error('next_of_kin_phone')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="kp-field">
                                    <label for="next_of_kin_address">
                                        Address
                                    </label>

                                    <textarea
                                        id="next_of_kin_address"
                                        name="next_of_kin_address"
                                        class="kp-textarea @error('next_of_kin_address') is-invalid @enderror"
                                    >{{ old('next_of_kin_address') }}</textarea>

                                    @error('next_of_kin_address')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ====================================================
                         ADDITIONAL INFORMATION
                    ===================================================== --}}
                    <div class="kp-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16
                                                 a2 2 0 0 0 2 2h12
                                                 a2 2 0 0 0 2-2V8Z"></path>
                                        <path d="M14 2v6h6"></path>
                                        <path d="M8 13h8"></path>
                                        <path d="M8 17h6"></path>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Additional Information
                                    </div>

                                    <div class="kp-card-description">
                                        Internal notes or other useful employee information.
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-card-body">

                            <div class="kp-fields">

                                <div class="kp-field full">
                                    <label for="notes">Notes</label>

                                    <textarea
                                        id="notes"
                                        name="notes"
                                        class="kp-textarea @error('notes') is-invalid @enderror"
                                        placeholder="Add any relevant internal notes..."
                                    >{{ old('notes') }}</textarea>

                                    @error('notes')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                        <div class="kp-form-footer">

                            <a
                                href="{{ route('employees.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                <svg width="16" height="16"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5
                                             a2 2 0 0 1 2-2h11l5 5v11
                                             a2 2 0 0 1-2 2Z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Save Employee
                            </button>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     SIDE SUMMARY
                ========================================================= --}}
                <div class="kp-side-column">

                    <div class="kp-card kp-summary-card">

                        <div class="kp-card-header">
                            <div class="kp-card-heading">

                                <div class="kp-card-icon">
                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8
                                                 a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>

                                <div>
                                    <div class="kp-card-title">
                                        Employee Setup
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="kp-summary">

                            <div class="kp-summary-avatar" id="employeeInitials">
                                {{ strtoupper(
                                    substr(old('first_name', 'E'), 0, 1)
                                    . substr(old('last_name', 'M'), 0, 1)
                                ) }}
                            </div>

                            <div class="kp-summary-name" id="employeeName">
                                {{ trim(old('first_name', '') . ' ' . old('last_name', '')) ?: 'New Employee' }}
                            </div>

                            <div class="kp-summary-number">
                                {{ old('employee_number', $nextEmployeeNumber) }}
                            </div>

                            <div class="kp-summary-divider"></div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Employment</span>
                                <span class="kp-summary-value" id="summaryEmployment">
                                    {{ ucfirst(str_replace('_', ' ', old('employment_type', 'permanent'))) }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Pay Frequency</span>
                                <span class="kp-summary-value" id="summaryFrequency">
                                    {{ ucfirst(str_replace('_', ' ', old('pay_frequency', 'monthly'))) }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Basic Salary</span>
                                <span class="kp-summary-value" id="summarySalary">
                                    KES {{ number_format((float) old('basic_salary', 0), 2) }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">PAYE</span>
                                <span class="kp-summary-value">
                                    {{ old('paye_applicable', true) ? 'Applicable' : 'Not Applicable' }}
                                </span>
                            </div>

                            <div class="kp-summary-row">
                                <span class="kp-summary-label">Status</span>
                                <span class="kp-summary-value">
                                    Active
                                </span>
                            </div>

                            <div class="kp-summary-divider"></div>

                            <div class="kp-info-box">
                                Employee records form the foundation for payroll processing. Make sure statutory numbers, salary and payment details are accurate before saving.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const firstName = document.getElementById('first_name');
            const lastName = document.getElementById('last_name');
            const employeeName = document.getElementById('employeeName');
            const employeeInitials = document.getElementById('employeeInitials');

            const employmentType = document.getElementById('employment_type');
            const summaryEmployment = document.getElementById('summaryEmployment');

            const basicSalary = document.getElementById('basic_salary');
            const summarySalary = document.getElementById('summarySalary');

            const employeeNumber = document.getElementById('employee_number');

            const summaryFrequency = document.getElementById('summaryFrequency');

            function updateName() {
                const first = firstName?.value.trim() || '';
                const last = lastName?.value.trim() || '';

                const name = `${first} ${last}`.trim();

                employeeName.textContent = name || 'New Employee';

                const firstInitial = first.charAt(0).toUpperCase();
                const lastInitial = last.charAt(0).toUpperCase();

                employeeInitials.textContent =
                    `${firstInitial || 'E'}${lastInitial || 'M'}`;
            }

            function updateEmployment() {
                if (!employmentType || !summaryEmployment) {
                    return;
                }

                const label =
                    employmentType.options[
                        employmentType.selectedIndex
                    ]?.text || 'Permanent';

                summaryEmployment.textContent = label;
            }

            function updateSalary() {
                if (!basicSalary || !summarySalary) {
                    return;
                }

                const value = parseFloat(basicSalary.value || 0);

                summarySalary.textContent =
                    'KES ' +
                    value.toLocaleString('en-KE', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
            }

            function updateFrequency() {
                const selected = document.querySelector(
                    'input[name="pay_frequency"]:checked'
                );

                if (!selected || !summaryFrequency) {
                    return;
                }

                const labels = {
                    monthly: 'Monthly',
                    weekly: 'Weekly',
                    bi_weekly: 'Bi-Weekly',
                    daily: 'Daily'
                };

                summaryFrequency.textContent =
                    labels[selected.value] || selected.value;
            }

            function updateEmployeeNumber() {
                if (!employeeNumber) {
                    return;
                }

                const summaryNumber =
                    document.querySelector('.kp-summary-number');

                if (summaryNumber) {
                    summaryNumber.textContent =
                        employeeNumber.value || 'Employee Number';
                }
            }

            firstName?.addEventListener('input', updateName);
            lastName?.addEventListener('input', updateName);

            employmentType?.addEventListener(
                'change',
                updateEmployment
            );

            basicSalary?.addEventListener(
                'input',
                updateSalary
            );

            employeeNumber?.addEventListener(
                'input',
                updateEmployeeNumber
            );

            document
                .querySelectorAll('input[name="pay_frequency"]')
                .forEach(function (radio) {
                    radio.addEventListener(
                        'change',
                        updateFrequency
                    );
                });

            updateName();
            updateEmployment();
            updateSalary();
            updateFrequency();
            updateEmployeeNumber();
        });
    </script>

</x-app-layout>