<x-app-layout title="Edit Employee">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #083444;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d7e3e7;
            --kp-text: #18323c;
            --kp-muted: #6b7c84;
            --kp-danger: #b42318;
            --kp-danger-bg: #fff0ee;
            --kp-success: #18794e;
            --kp-success-bg: #eaf7f0;
        }

        .employee-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0 12px 32px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            padding: 14px 0 18px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 700;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.25;
            font-weight: 800;
        }

        .page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .btn-secondary:hover {
            background: var(--kp-primary-soft);
        }

        .form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            gap: 18px;
            align-items: start;
        }

        .main-column,
        .side-column {
            display: grid;
            gap: 18px;
        }

        .card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: 0 5px 17px rgba(13, 65, 84, .055);
        }

        .card::after {
            content: "";
            position: absolute;
            left: 9px;
            right: 9px;
            bottom: -4px;
            height: 4px;
            border-radius: 0 0 8px 8px;
            background: #edf4f6;
            z-index: -1;
        }

        .card-header {
            padding: 14px 17px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(180deg, #fff, #fbfdfe);
        }

        .card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .card-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .card-body {
            padding: 17px;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #294852;
            font-size: 14px;
            font-weight: 700;
        }

        .required {
            color: var(--kp-danger);
        }

        .input,
        .select,
        .textarea {
            width: 100%;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            font-size: 15px;
            outline: none;
            transition: .18s ease;
            box-sizing: border-box;
        }

        .input,
        .select {
            height: 42px;
            padding: 8px 11px;
        }

        .textarea {
            min-height: 105px;
            padding: 10px 11px;
            resize: vertical;
        }

        .input:focus,
        .select:focus,
        .textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 12px;
        }

        .checkbox-row {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            min-height: 42px;
            padding: 10px 12px;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            background: #fbfdfe;
        }

        .checkbox-row input {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            accent-color: var(--kp-primary);
        }

        .checkbox-copy strong {
            display: block;
            color: var(--kp-text);
            font-size: 14px;
        }

        .checkbox-copy span {
            display: block;
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .summary-card {
            position: sticky;
            top: 15px;
        }

        .summary-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            margin-bottom: 12px;
            border-bottom: 1px solid var(--kp-border);
        }

        .avatar {
            width: 56px;
            height: 56px;
            flex: 0 0 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #c9dce2;
            font-size: 19px;
            font-weight: 800;
        }

        .summary-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
            line-height: 1.3;
        }

        .summary-number {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .summary-list {
            display: grid;
            gap: 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #edf2f4;
        }

        .summary-row:last-child {
            border-bottom: 0;
        }

        .summary-label {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .summary-value {
            color: var(--kp-text);
            font-size: 13px;
            font-weight: 750;
            text-align: right;
            word-break: break-word;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 999px;
            color: var(--kp-success);
            background: var(--kp-success-bg);
            font-size: 12px;
            font-weight: 750;
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            padding: 15px 17px;
            border-top: 1px solid var(--kp-border);
            background: #fbfdfe;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 9px;
            border: 1px solid;
            font-size: 14px;
        }

        .alert-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #f0c9c5;
        }

        .alert-danger strong {
            display: block;
            margin-bottom: 5px;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 19px;
        }

        .section-divider {
            grid-column: 1 / -1;
            height: 1px;
            margin: 2px 0;
            background: #edf2f4;
        }

        .salary-highlight {
            padding: 13px;
            border: 1px solid #c9dce2;
            border-radius: 9px;
            background: var(--kp-primary-soft);
        }

        .salary-highlight-label {
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .salary-highlight-value {
            margin-top: 3px;
            color: var(--kp-primary-dark);
            font-size: 22px;
            font-weight: 850;
        }

        @media (max-width: 1050px) {
            .form-layout {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
            }
        }

        @media (max-width: 720px) {
            .employee-page {
                padding-left: 8px;
                padding-right: 8px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .field-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .card-body {
                padding: 13px;
            }

            .card-header,
            .form-actions {
                padding-left: 13px;
                padding-right: 13px;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>

    @php
        $fullName = trim(collect([
            $employee->first_name ?? null,
            $employee->middle_name ?? null,
            $employee->last_name ?? null,
        ])->filter()->implode(' '));

        if (! $fullName) {
            $fullName = $employee->name ?? 'Employee';
        }

        $initials = collect([
            $employee->first_name ?? null,
            $employee->last_name ?? null,
        ])->filter()->map(
            fn ($name) => mb_strtoupper(mb_substr($name, 0, 1))
        )->implode('');

        if (! $initials) {
            $initials = mb_strtoupper(mb_substr($fullName, 0, 2));
        }

        $employmentType = $employee->employment_type
            ? ucwords(str_replace('_', ' ', $employee->employment_type))
            : '—';

        $payFrequency = $employee->pay_frequency
            ? ucwords(str_replace('_', ' ', $employee->pay_frequency))
            : 'Monthly';

        $formatMoney = function ($amount) {
            return $amount !== null && $amount !== ''
                ? 'KES ' . number_format((float) $amount, 2)
                : 'KES 0.00';
        };
    @endphp

    <div class="employee-page">

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('employees.index') }}">Employees</a>
                    <span>/</span>
                    <a href="{{ route('employees.show', $employee) }}">
                        {{ $fullName }}
                    </a>
                    <span>/</span>
                    <span>Edit</span>
                </div>

                <h1 class="page-title">Edit Employee</h1>

                <p class="page-subtitle">
                    Update employee details, payroll settings and statutory information.
                </p>
            </div>

            <div class="header-actions">
                <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">
                    View Employee
                </a>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    Back to Employees
                </a>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('employees.update', $employee) }}">
            @csrf
            @method('PUT')

            <div class="form-layout">

                <div class="main-column">

                    {{-- Personal Information --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Personal Information</h2>
                            <p class="card-description">
                                Basic employee identification and personal information.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field-grid">

                                <div class="field">
                                    <label for="first_name">
                                        First Name <span class="required">*</span>
                                    </label>

                                    <input
                                        id="first_name"
                                        name="first_name"
                                        type="text"
                                        class="input"
                                        value="{{ old('first_name', $employee->first_name) }}"
                                        required
                                    >

                                    @error('first_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="middle_name">Middle Name</label>

                                    <input
                                        id="middle_name"
                                        name="middle_name"
                                        type="text"
                                        class="input"
                                        value="{{ old('middle_name', $employee->middle_name) }}"
                                    >

                                    @error('middle_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="last_name">
                                        Last Name <span class="required">*</span>
                                    </label>

                                    <input
                                        id="last_name"
                                        name="last_name"
                                        type="text"
                                        class="input"
                                        value="{{ old('last_name', $employee->last_name) }}"
                                        required
                                    >

                                    @error('last_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="other_name">Other Name</label>

                                    <input
                                        id="other_name"
                                        name="other_name"
                                        type="text"
                                        class="input"
                                        value="{{ old('other_name', $employee->other_name) }}"
                                    >

                                    @error('other_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="gender">Gender</label>

                                    <select id="gender" name="gender" class="select">
                                        <option value="">Select gender</option>
                                        <option value="male" @selected(old('gender', $employee->gender) === 'male')>
                                            Male
                                        </option>
                                        <option value="female" @selected(old('gender', $employee->gender) === 'female')>
                                            Female
                                        </option>
                                        <option value="other" @selected(old('gender', $employee->gender) === 'other')>
                                            Other
                                        </option>
                                    </select>

                                    @error('gender')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="date_of_birth">Date of Birth</label>

                                    <input
                                        id="date_of_birth"
                                        name="date_of_birth"
                                        type="date"
                                        class="input"
                                        value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}"
                                    >

                                    @error('date_of_birth')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="national_id">National ID</label>

                                    <input
                                        id="national_id"
                                        name="national_id"
                                        type="text"
                                        class="input"
                                        value="{{ old('national_id', $employee->national_id) }}"
                                    >

                                    @error('national_id')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="passport_number">Passport Number</label>

                                    <input
                                        id="passport_number"
                                        name="passport_number"
                                        type="text"
                                        class="input"
                                        value="{{ old('passport_number', $employee->passport_number) }}"
                                    >

                                    @error('passport_number')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Contact Information --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Contact Information</h2>
                            <p class="card-description">
                                Employee communication and physical location details.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field-grid">

                                <div class="field">
                                    <label for="phone">Phone Number</label>

                                    <input
                                        id="phone"
                                        name="phone"
                                        type="text"
                                        class="input"
                                        value="{{ old('phone', $employee->phone) }}"
                                        autocomplete="tel"
                                    >

                                    @error('phone')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="alternative_phone">Alternative Phone</label>

                                    <input
                                        id="alternative_phone"
                                        name="alternative_phone"
                                        type="text"
                                        class="input"
                                        value="{{ old('alternative_phone', $employee->alternative_phone) }}"
                                    >

                                    @error('alternative_phone')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="email">Email Address</label>

                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        class="input"
                                        value="{{ old('email', $employee->email) }}"
                                        autocomplete="email"
                                    >

                                    @error('email')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="county">County</label>

                                    <input
                                        id="county"
                                        name="county"
                                        type="text"
                                        class="input"
                                        value="{{ old('county', $employee->county) }}"
                                    >

                                    @error('county')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="city">City / Town</label>

                                    <input
                                        id="city"
                                        name="city"
                                        type="text"
                                        class="input"
                                        value="{{ old('city', $employee->city) }}"
                                    >

                                    @error('city')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="physical_address">Physical Address</label>

                                    <input
                                        id="physical_address"
                                        name="physical_address"
                                        type="text"
                                        class="input"
                                        value="{{ old('physical_address', $employee->physical_address) }}"
                                    >

                                    @error('physical_address')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Employment Information --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Employment Information</h2>
                            <p class="card-description">
                                Employment classification, position and work arrangement.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field-grid">

                                <div class="field">
                                    <label for="employee_number">
                                        Employee Number <span class="required">*</span>
                                    </label>

                                    <input
                                        id="employee_number"
                                        name="employee_number"
                                        type="text"
                                        class="input"
                                        value="{{ old('employee_number', $employee->employee_number) }}"
                                        required
                                    >

                                    @error('employee_number')
                                        <div class="error">{{ $message }}</div>
                                    @enderror

                                    <div class="help">
                                        Employee number should remain unique.
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="employment_date">
                                        Employment Date <span class="required">*</span>
                                    </label>

                                    <input
                                        id="employment_date"
                                        name="employment_date"
                                        type="date"
                                        class="input"
                                        value="{{ old('employment_date', optional($employee->employment_date)->format('Y-m-d')) }}"
                                        required
                                    >

                                    @error('employment_date')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="employment_type">
                                        Employment Type <span class="required">*</span>
                                    </label>

                                    <select id="employment_type" name="employment_type" class="select" required>
                                        <option value="">Select employment type</option>

                                        @foreach([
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
                                                @selected(old('employment_type', $employee->employment_type) === $value)
                                            >
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('employment_type')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="department">Department</label>

                                    <input
                                        id="department"
                                        name="department"
                                        type="text"
                                        class="input"
                                        list="department-options"
                                        value="{{ old('department', $employee->department) }}"
                                    >

                                    @if(isset($departments) && count($departments))
                                        <datalist id="department-options">
                                            @foreach($departments as $department)
                                                <option value="{{ is_object($department) ? $department->name : $department }}"></option>
                                            @endforeach
                                        </datalist>
                                    @endif

                                    @error('department')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="job_title">Job Title</label>

                                    <input
                                        id="job_title"
                                        name="job_title"
                                        type="text"
                                        class="input"
                                        value="{{ old('job_title', $employee->job_title ?? $employee->position) }}"
                                    >

                                    @error('job_title')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="work_location">Work Location</label>

                                    <input
                                        id="work_location"
                                        name="work_location"
                                        type="text"
                                        class="input"
                                        value="{{ old('work_location', $employee->work_location) }}"
                                    >

                                    @error('work_location')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="supervisor">Supervisor</label>

                                    <input
                                        id="supervisor"
                                        name="supervisor"
                                        type="text"
                                        class="input"
                                        value="{{ old('supervisor', $employee->supervisor) }}"
                                    >

                                    @error('supervisor')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="probation_end_date">Probation End Date</label>

                                    <input
                                        id="probation_end_date"
                                        name="probation_end_date"
                                        type="date"
                                        class="input"
                                        value="{{ old('probation_end_date', optional($employee->probation_end_date)->format('Y-m-d')) }}"
                                    >

                                    @error('probation_end_date')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="confirmation_date">Confirmation Date</label>

                                    <input
                                        id="confirmation_date"
                                        name="confirmation_date"
                                        type="date"
                                        class="input"
                                        value="{{ old('confirmation_date', optional($employee->confirmation_date)->format('Y-m-d')) }}"
                                    >

                                    @error('confirmation_date')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Payroll --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Payroll Information</h2>
                            <p class="card-description">
                                Salary, pay frequency and overtime settings.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field-grid">

                                <div class="field">
                                    <label for="basic_salary">
                                        Basic Salary <span class="required">*</span>
                                    </label>

                                    <input
                                        id="basic_salary"
                                        name="basic_salary"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        class="input"
                                        value="{{ old('basic_salary', $employee->basic_salary) }}"
                                        required
                                    >

                                    @error('basic_salary')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="pay_frequency">Pay Frequency</label>

                                    <select id="pay_frequency" name="pay_frequency" class="select">
                                        @foreach([
                                            'monthly' => 'Monthly',
                                            'weekly' => 'Weekly',
                                            'bi_weekly' => 'Bi-Weekly',
                                            'daily' => 'Daily',
                                        ] as $value => $label)
                                            <option
                                                value="{{ $value }}"
                                                @selected(old('pay_frequency', $employee->pay_frequency ?: 'monthly') === $value)
                                            >
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('pay_frequency')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field full">
                                    <label class="checkbox-row" for="overtime_eligible">
                                        <input
                                            id="overtime_eligible"
                                            name="overtime_eligible"
                                            type="checkbox"
                                            value="1"
                                            @checked(old('overtime_eligible', $employee->overtime_eligible))
                                        >

                                        <span class="checkbox-copy">
                                            <strong>Employee is eligible for overtime</strong>
                                            <span>
                                                Enable this if overtime earnings should be processed for this employee.
                                            </span>
                                        </span>
                                    </label>

                                    @error('overtime_eligible')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Kenyan Statutory --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Kenyan Statutory & Tax Information</h2>
                            <p class="card-description">
                                KRA, NSSF, SHA and employee statutory payroll settings.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field-grid">

                                <div class="field">
                                    <label for="kra_pin">KRA PIN</label>

                                    <input
                                        id="kra_pin"
                                        name="kra_pin"
                                        type="text"
                                        class="input"
                                        value="{{ old('kra_pin', $employee->kra_pin) }}"
                                    >

                                    @error('kra_pin')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="nssf_number">NSSF Number</label>

                                    <input
                                        id="nssf_number"
                                        name="nssf_number"
                                        type="text"
                                        class="input"
                                        value="{{ old('nssf_number', $employee->nssf_number) }}"
                                    >

                                    @error('nssf_number')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="sha_number">SHA Number</label>

                                    <input
                                        id="sha_number"
                                        name="sha_number"
                                        type="text"
                                        class="input"
                                        value="{{ old('sha_number', $employee->sha_number) }}"
                                    >

                                    @error('sha_number')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label class="checkbox-row" for="paye_applicable">
                                        <input
                                            id="paye_applicable"
                                            name="paye_applicable"
                                            type="checkbox"
                                            value="1"
                                            @checked(old('paye_applicable', $employee->paye_applicable))
                                        >

                                        <span class="checkbox-copy">
                                            <strong>PAYE applicable</strong>
                                            <span>
                                                Include this employee in PAYE calculations.
                                            </span>
                                        </span>
                                    </label>

                                    @error('paye_applicable')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label class="checkbox-row" for="tax_relief_applicable">
                                        <input
                                            id="tax_relief_applicable"
                                            name="tax_relief_applicable"
                                            type="checkbox"
                                            value="1"
                                            @checked(old('tax_relief_applicable', $employee->tax_relief_applicable))
                                        >

                                        <span class="checkbox-copy">
                                            <strong>Tax relief applicable</strong>
                                            <span>
                                                Apply the employee's configured tax relief.
                                            </span>
                                        </span>
                                    </label>

                                    @error('tax_relief_applicable')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label class="checkbox-row" for="pension_applicable">
                                        <input
                                            id="pension_applicable"
                                            name="pension_applicable"
                                            type="checkbox"
                                            value="1"
                                            @checked(old('pension_applicable', $employee->pension_applicable))
                                        >

                                        <span class="checkbox-copy">
                                            <strong>Pension applicable</strong>
                                            <span>
                                                Enable employee and employer pension contributions.
                                            </span>
                                        </span>
                                    </label>

                                    @error('pension_applicable')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="employee_pension_rate">Employee Pension Rate (%)</label>

                                    <input
                                        id="employee_pension_rate"
                                        name="employee_pension_rate"
                                        type="number"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        class="input"
                                        value="{{ old('employee_pension_rate', $employee->employee_pension_rate) }}"
                                    >

                                    @error('employee_pension_rate')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="employer_pension_rate">Employer Pension Rate (%)</label>

                                    <input
                                        id="employer_pension_rate"
                                        name="employer_pension_rate"
                                        type="number"
                                        min="0"
                                        max="100"
                                        step="0.01"
                                        class="input"
                                        value="{{ old('employer_pension_rate', $employee->employer_pension_rate) }}"
                                    >

                                    @error('employer_pension_rate')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Salary Payment --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Salary Payment</h2>
                            <p class="card-description">
                                Bank, M-Pesa and salary payment details.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field-grid">

                                <div class="field">
                                    <label for="payment_method">Payment Method</label>

                                    <select id="payment_method" name="payment_method" class="select">
                                        <option value="">Select payment method</option>

                                        <option value="bank"
                                            @selected(old('payment_method', $employee->payment_method) === 'bank')>
                                            Bank
                                        </option>

                                        <option value="mpesa"
                                            @selected(old('payment_method', $employee->payment_method) === 'mpesa')>
                                            M-Pesa
                                        </option>

                                        <option value="cash"
                                            @selected(old('payment_method', $employee->payment_method) === 'cash')>
                                            Cash
                                        </option>
                                    </select>

                                    @error('payment_method')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="bank_name">Bank Name</label>

                                    <input
                                        id="bank_name"
                                        name="bank_name"
                                        type="text"
                                        class="input"
                                        value="{{ old('bank_name', $employee->bank_name) }}"
                                    >

                                    @error('bank_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="bank_branch">Bank Branch</label>

                                    <input
                                        id="bank_branch"
                                        name="bank_branch"
                                        type="text"
                                        class="input"
                                        value="{{ old('bank_branch', $employee->bank_branch) }}"
                                    >

                                    @error('bank_branch')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="bank_account_name">Bank Account Name</label>

                                    <input
                                        id="bank_account_name"
                                        name="bank_account_name"
                                        type="text"
                                        class="input"
                                        value="{{ old('bank_account_name', $employee->bank_account_name) }}"
                                    >

                                    @error('bank_account_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="bank_account_number">Bank Account Number</label>

                                    <input
                                        id="bank_account_number"
                                        name="bank_account_number"
                                        type="text"
                                        class="input"
                                        value="{{ old('bank_account_number', $employee->bank_account_number) }}"
                                    >

                                    @error('bank_account_number')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="mpesa_phone">M-Pesa Phone</label>

                                    <input
                                        id="mpesa_phone"
                                        name="mpesa_phone"
                                        type="text"
                                        class="input"
                                        value="{{ old('mpesa_phone', $employee->mpesa_phone) }}"
                                    >

                                    @error('mpesa_phone')
                                        <div class="error">{{ $message }}</div>
                                    @enderror

                                    <div class="help">
                                        Use the number that should receive salary through M-Pesa.
                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Next of Kin --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Next of Kin</h2>
                            <p class="card-description">
                                Emergency and beneficiary contact details.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field-grid">

                                <div class="field">
                                    <label for="next_of_kin_name">Full Name</label>

                                    <input
                                        id="next_of_kin_name"
                                        name="next_of_kin_name"
                                        type="text"
                                        class="input"
                                        value="{{ old('next_of_kin_name', $employee->next_of_kin_name) }}"
                                    >

                                    @error('next_of_kin_name')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="next_of_kin_relationship">Relationship</label>

                                    <input
                                        id="next_of_kin_relationship"
                                        name="next_of_kin_relationship"
                                        type="text"
                                        class="input"
                                        value="{{ old('next_of_kin_relationship', $employee->next_of_kin_relationship) }}"
                                    >

                                    @error('next_of_kin_relationship')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="next_of_kin_phone">Phone</label>

                                    <input
                                        id="next_of_kin_phone"
                                        name="next_of_kin_phone"
                                        type="text"
                                        class="input"
                                        value="{{ old('next_of_kin_phone', $employee->next_of_kin_phone) }}"
                                    >

                                    @error('next_of_kin_phone')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="field">
                                    <label for="next_of_kin_address">Address</label>

                                    <input
                                        id="next_of_kin_address"
                                        name="next_of_kin_address"
                                        type="text"
                                        class="input"
                                        value="{{ old('next_of_kin_address', $employee->next_of_kin_address) }}"
                                    >

                                    @error('next_of_kin_address')
                                        <div class="error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </section>

                    {{-- Notes --}}
                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Notes</h2>
                            <p class="card-description">
                                Add any additional information about this employee.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="field">
                                <label for="notes">Employee Notes</label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    class="textarea"
                                    placeholder="Enter additional employee notes..."
                                >{{ old('notes', $employee->notes) }}</textarea>

                                @error('notes')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-primary">
                                Save Changes
                            </button>
                        </div>
                    </section>

                </div>

                {{-- Right Summary --}}
                <aside class="side-column">

                    <section class="card summary-card">
                        <div class="card-header">
                            <h2 class="card-title">Employee Summary</h2>
                            <p class="card-description">
                                Current employee information.
                            </p>
                        </div>

                        <div class="card-body">

                            <div class="summary-profile">
                                <div class="avatar" id="summaryInitials">
                                    {{ $initials }}
                                </div>

                                <div>
                                    <h3 class="summary-name" id="summaryName">
                                        {{ $fullName }}
                                    </h3>

                                    <div class="summary-number">
                                        {{ $employee->employee_number ?: 'No employee number' }}
                                    </div>
                                </div>
                            </div>

                            <div class="summary-list">

                                <div class="summary-row">
                                    <span class="summary-label">Employment</span>

                                    <span class="summary-value" id="summaryEmploymentType">
                                        {{ $employmentType }}
                                    </span>
                                </div>

                                <div class="summary-row">
                                    <span class="summary-label">Department</span>

                                    <span class="summary-value" id="summaryDepartment">
                                        {{ $employee->department ?: '—' }}
                                    </span>
                                </div>

                                <div class="summary-row">
                                    <span class="summary-label">Job Title</span>

                                    <span class="summary-value" id="summaryJobTitle">
                                        {{ $employee->job_title ?? $employee->position ?? '—' }}
                                    </span>
                                </div>

                                <div class="summary-row">
                                    <span class="summary-label">Pay Frequency</span>

                                    <span class="summary-value" id="summaryPayFrequency">
                                        {{ $payFrequency }}
                                    </span>
                                </div>

                                <div class="summary-row">
                                    <span class="summary-label">Status</span>

                                    <span class="summary-value">
                                        <span class="status-badge">
                                            ● Active
                                        </span>
                                    </span>
                                </div>

                            </div>

                            <div class="salary-highlight" style="margin-top: 15px;">
                                <div class="salary-highlight-label">
                                    Basic Salary
                                </div>

                                <div class="salary-highlight-value" id="summarySalary">
                                    {{ $formatMoney($employee->basic_salary) }}
                                </div>
                            </div>

                        </div>
                    </section>

                    <section class="card">
                        <div class="card-header">
                            <h2 class="card-title">Update Guide</h2>
                        </div>

                        <div class="card-body">
                            <div class="help" style="margin-top: 0; font-size: 13px;">
                                Changes to salary, statutory settings and payment details
                                may affect future payroll calculations. Review the employee
                                information carefully before saving.
                            </div>
                        </div>
                    </section>

                </aside>

            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const firstName = document.getElementById('first_name');
            const middleName = document.getElementById('middle_name');
            const lastName = document.getElementById('last_name');
            const employeeNumber = document.getElementById('employee_number');
            const employmentType = document.getElementById('employment_type');
            const department = document.getElementById('department');
            const jobTitle = document.getElementById('job_title');
            const payFrequency = document.getElementById('pay_frequency');
            const basicSalary = document.getElementById('basic_salary');

            const summaryName = document.getElementById('summaryName');
            const summaryInitials = document.getElementById('summaryInitials');
            const summaryEmploymentType = document.getElementById('summaryEmploymentType');
            const summaryDepartment = document.getElementById('summaryDepartment');
            const summaryJobTitle = document.getElementById('summaryJobTitle');
            const summaryPayFrequency = document.getElementById('summaryPayFrequency');
            const summarySalary = document.getElementById('summarySalary');

            function titleCase(value) {
                if (!value) return '—';

                return value
                    .replace(/_/g, ' ')
                    .replace(/\b\w/g, char => char.toUpperCase());
            }

            function updateSummary() {
                const names = [
                    firstName?.value.trim(),
                    middleName?.value.trim(),
                    lastName?.value.trim()
                ].filter(Boolean);

                const name = names.join(' ') || 'Employee';

                if (summaryName) {
                    summaryName.textContent = name;
                }

                if (summaryInitials) {
                    const parts = [
                        firstName?.value.trim(),
                        lastName?.value.trim()
                    ].filter(Boolean);

                    let initials = parts
                        .map(part => part.charAt(0))
                        .join('')
                        .substring(0, 2)
                        .toUpperCase();

                    if (!initials) {
                        initials = name.substring(0, 2).toUpperCase();
                    }

                    summaryInitials.textContent = initials;
                }

                if (summaryEmploymentType) {
                    summaryEmploymentType.textContent =
                        titleCase(employmentType?.value || '');
                }

                if (summaryDepartment) {
                    summaryDepartment.textContent =
                        department?.value.trim() || '—';
                }

                if (summaryJobTitle) {
                    summaryJobTitle.textContent =
                        jobTitle?.value.trim() || '—';
                }

                if (summaryPayFrequency) {
                    summaryPayFrequency.textContent =
                        titleCase(payFrequency?.value || 'monthly');
                }

                if (summarySalary) {
                    const amount = parseFloat(basicSalary?.value || 0);

                    summarySalary.textContent =
                        'KES ' + amount.toLocaleString('en-KE', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                }
            }

            [
                firstName,
                middleName,
                lastName,
                employeeNumber,
                employmentType,
                department,
                jobTitle,
                payFrequency,
                basicSalary
            ].forEach(element => {
                if (!element) return;

                element.addEventListener('input', updateSummary);
                element.addEventListener('change', updateSummary);
            });

            updateSummary();
        });
    </script>
</x-app-layout>