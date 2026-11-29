<x-app-layout>
    <style>
        .ea-create-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 6px 16px 24px;
            color: #243943;
            font-size: 16px;
            line-height: 1.5;
            box-sizing: border-box;
        }

        .ea-create-page *,
        .ea-create-page *::before,
        .ea-create-page *::after {
            box-sizing: border-box;
        }

        .ea-create-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 0 0 16px;
        }

        .ea-create-title {
            margin: 0;
            color: #0d4154;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.35;
        }

        .ea-create-subtitle {
            margin: 4px 0 0;
            color: #667780;
            font-size: 16px;
            line-height: 1.5;
        }

        .ea-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.4;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease;
            white-space: nowrap;
        }

        .ea-btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
        }

        .ea-btn-primary:hover {
            color: #fff;
            background: #092f3e;
            border-color: #092f3e;
        }

        .ea-btn-secondary {
            color: #243943;
            background: #fff;
            border-color: #ccd6da;
        }

        .ea-btn-secondary:hover {
            background: #f2f6f7;
            border-color: #0d4154;
        }

        .ea-btn:focus-visible {
            outline: 2px solid #0d4154;
            outline-offset: 2px;
        }

        .ea-form-card {
            width: 100%;
            background: #fff;
            border: 1px solid #dce5e8;
            border-radius: 7px;
            overflow: hidden;
        }

        .ea-card-heading {
            padding: 13px 18px;
            border-bottom: 1px solid #e5ebed;
            background: #f8fafb;
        }

        .ea-card-heading h2 {
            margin: 0;
            color: #0d4154;
            font-size: 18px;
            font-weight: 700;
        }

        .ea-card-heading p {
            margin: 3px 0 0;
            color: #667780;
            font-size: 16px;
        }

        .ea-form-body {
            padding: 18px;
        }

        .ea-section-title {
            margin: 0 0 15px;
            padding-bottom: 8px;
            color: #0d4154;
            font-size: 16px;
            font-weight: 700;
            border-bottom: 1px solid #e5ebed;
        }

        .ea-section-spaced {
            margin-top: 5px;
        }

        .ea-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 20px;
            row-gap: 0;
        }

        .ea-field {
            min-width: 0;
            margin-bottom: 15px;
        }

        .ea-field label {
            display: block;
            margin-bottom: 5px;
            color: #304750;
            font-size: 16px;
            font-weight: 600;
        }

        .ea-required {
            color: #a12b22;
        }

        .ea-field input,
        .ea-field select,
        .ea-field textarea {
            display: block;
            width: 100%;
            min-height: 42px;
            padding: 9px 11px;
            border: 1px solid #cbd6da;
            border-radius: 6px;
            background: #fff;
            color: #243943;
            font-family: inherit;
            font-size: 16px;
            line-height: 1.4;
        }

        .ea-field textarea {
            min-height: 90px;
            resize: vertical;
        }

        .ea-field input::placeholder,
        .ea-field textarea::placeholder {
            color: #87959b;
            opacity: 1;
        }

        .ea-field input:focus,
        .ea-field select:focus,
        .ea-field textarea:focus {
            outline: none;
            border-color: #0d4154;
            box-shadow: 0 0 0 2px rgba(13, 65, 84, .12);
        }

        .ea-field input:disabled,
        .ea-field select:disabled,
        .ea-field textarea:disabled {
            background: #f3f5f6;
            cursor: not-allowed;
        }

        .ea-help {
            display: block;
            margin-top: 4px;
            color: #6b7b82;
            font-size: 16px;
            line-height: 1.4;
        }

        .ea-help-error {
            color: #922b21;
        }

        .ea-error {
            margin-bottom: 14px;
            padding: 11px 14px;
            color: #922b21;
            background: #fff4f2;
            border: 1px solid #f0c9c4;
            border-radius: 6px;
            font-size: 16px;
        }

        .ea-error ul {
            margin: 5px 0 0;
            padding-left: 22px;
        }

        .ea-form-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 15px;
            margin-top: 3px;
            border-top: 1px solid #e5ebed;
        }

        @media (max-width: 700px) {
            .ea-create-page {
                padding: 6px 10px 18px;
            }

            .ea-create-header {
                align-items: flex-start;
            }

            .ea-create-title {
                font-size: 22px;
            }

            .ea-create-header > a {
                width: 100%;
            }

            .ea-form-body {
                padding: 13px;
            }

            .ea-card-heading {
                padding: 12px 13px;
            }

            .ea-grid {
                grid-template-columns: minmax(0, 1fr);
                column-gap: 0;
            }

            .ea-form-footer {
                display: grid;
                grid-template-columns: 1fr;
            }

            .ea-form-footer .ea-btn {
                width: 100%;
            }
        }
    </style>

    @php
        /*
         * Normalize the employee collection safely.
         * The controller is responsible for company-scoped filtering.
         */
        $employeeOptions = collect($employees ?? []);

        $departmentOptions = collect($departments ?? []);
        $positionOptions = collect($positions ?? []);
        $supervisorOptions = collect($supervisors ?? []);
    @endphp

    <div class="ea-create-page">

        {{-- Page header --}}
        <div class="ea-create-header">
            <div>
                <h1 class="ea-create-title">
                    Create Employee Assignment
                </h1>

                <p class="ea-create-subtitle">
                    Assign an employee to a department and position,
                    and record their salary and effective dates.
                </p>
            </div>

            <a href="{{ route('employee-assignments.index') }}"
               class="ea-btn ea-btn-secondary">
                <span aria-hidden="true">&larr;</span>
                Back to Assignments
            </a>
        </div>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="ea-error" role="alert">
                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="ea-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Assignment form --}}
        <div class="ea-form-card">

            <div class="ea-card-heading">
                <h2>Assignment Details</h2>

                <p>
                    Complete the details below.
                    Fields marked with
                    <span class="ea-required">*</span>
                    are required.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('employee-assignments.store') }}">

                @csrf

                <div class="ea-form-body">

                    {{-- Employee information --}}
                    <h3 class="ea-section-title">
                        Employee Information
                    </h3>

                    <div class="ea-field">
                        <label for="employee_id">
                            Select Employee
                            <span class="ea-required">*</span>
                        </label>

                        <select id="employee_id"
                                name="employee_id"
                                required>

                            <option value="">
                                -- Select an employee --
                            </option>

                            @forelse ($employeeOptions as $employee)
                                @php
                                    $employeeName = trim(
                                        ($employee->first_name ?? '') . ' ' .
                                        ($employee->middle_name ?? '') . ' ' .
                                        ($employee->last_name ?? '')
                                    );

                                    $employeeNumber = $employee->employee_number
                                        ?? '';

                                    $employeeStatus = $employee->status
                                        ?? 'Unknown';
                                @endphp

                                <option
                                    value="{{ $employee->id }}"
                                    @selected(
                                        (string) old('employee_id')
                                        === (string) $employee->id
                                    )
                                >
                                    {{ $employeeNumber ? $employeeNumber . ' - ' : '' }}
                                    {{ $employeeName }}
                                    ({{ ucfirst(str_replace('_', ' ', $employeeStatus)) }})
                                </option>
                            @empty
                                <option value="" disabled>
                                    No employees found
                                </option>
                            @endforelse
                        </select>

                        @if ($employeeOptions->isEmpty())
                            <span class="ea-help ea-help-error">
                                No employees were returned for this company.
                                Check that the employees are linked to the
                                correct company in the employee records.
                            </span>
                        @else
                            <span class="ea-help">
                                {{ $employeeOptions->count() }}
                                employee(s) available.
                                Select the employee whose assignment
                                you want to record.
                            </span>
                        @endif
                    </div>

                    <div class="ea-grid">

                        {{-- Department --}}
                        <div class="ea-field">
                            <label for="department_id">
                                Department
                            </label>

                            <select id="department_id"
                                    name="department_id">

                                <option value="">
                                    -- Select department --
                                </option>

                                @foreach ($departmentOptions as $department)
                                    <option
                                        value="{{ $department->id }}"
                                        @selected(
                                            (string) old('department_id')
                                            === (string) $department->id
                                        )
                                    >
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Position --}}
                        <div class="ea-field">
                            <label for="position_id">
                                Position
                            </label>

                            <select id="position_id"
                                    name="position_id">

                                <option value="">
                                    -- Select position --
                                </option>

                                @foreach ($positionOptions as $position)
                                    <option
                                        value="{{ $position->id }}"
                                        @selected(
                                            (string) old('position_id')
                                            === (string) $position->id
                                        )
                                    >
                                        {{ $position->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Supervisor --}}
                        <div class="ea-field">
                            <label for="supervisor_id">
                                Supervisor
                            </label>

                            <select id="supervisor_id"
                                    name="supervisor_id">

                                <option value="">
                                    -- No supervisor selected --
                                </option>

                                @foreach ($supervisorOptions as $supervisor)
                                    @php
                                        $supervisorName = trim(
                                            ($supervisor->first_name ?? '') . ' ' .
                                            ($supervisor->middle_name ?? '') . ' ' .
                                            ($supervisor->last_name ?? '')
                                        );
                                    @endphp

                                    <option
                                        value="{{ $supervisor->id }}"
                                        @selected(
                                            (string) old('supervisor_id')
                                            === (string) $supervisor->id
                                        )
                                    >
                                        {{ $supervisorName }}
                                        {{ $supervisor->employee_number
                                            ? '(' . $supervisor->employee_number . ')'
                                            : ''
                                        }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Employment type --}}
                        <div class="ea-field">
                            <label for="employment_type">
                                Employment Type
                            </label>

                            <select id="employment_type"
                                    name="employment_type">

                                <option value="">
                                    -- Select employment type --
                                </option>

                                @foreach ([
                                    'permanent' => 'Permanent',
                                    'contract' => 'Contract',
                                    'temporary' => 'Temporary',
                                    'casual' => 'Casual',
                                    'part_time' => 'Part-time',
                                    'intern' => 'Intern',
                                    'apprentice' => 'Apprentice',
                                ] as $value => $label)

                                    <option
                                        value="{{ $value }}"
                                        @selected(old('employment_type') === $value)
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Work location --}}
                        <div class="ea-field">
                            <label for="work_location">
                                Work Location
                            </label>

                            <input
                                id="work_location"
                                type="text"
                                name="work_location"
                                value="{{ old('work_location') }}"
                                maxlength="255"
                                placeholder="e.g. Nairobi office"
                            >
                        </div>

                        {{-- Salary frequency --}}
                        <div class="ea-field">
                            <label for="salary_frequency">
                                Salary Frequency
                                <span class="ea-required">*</span>
                            </label>

                            <select id="salary_frequency"
                                    name="salary_frequency"
                                    required>

                                @foreach ([
                                    'monthly' => 'Monthly',
                                    'weekly' => 'Weekly',
                                    'bi_weekly' => 'Bi-weekly',
                                    'daily' => 'Daily',
                                ] as $value => $label)

                                    <option
                                        value="{{ $value }}"
                                        @selected(
                                            old('salary_frequency', 'monthly')
                                            === $value
                                        )
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    {{-- Salary and dates --}}
                    <h3 class="ea-section-title ea-section-spaced">
                        Salary and Effective Dates
                    </h3>

                    <div class="ea-grid">

                        {{-- Basic salary --}}
                        <div class="ea-field">
                            <label for="basic_salary">
                                Basic Salary (KES)
                            </label>

                            <input
                                id="basic_salary"
                                type="number"
                                name="basic_salary"
                                value="{{ old('basic_salary') }}"
                                min="0"
                                max="9999999999999.99"
                                step="0.01"
                                placeholder="e.g. 45000.00"
                            >

                            <span class="ea-help">
                                Enter the basic salary applicable
                                to this assignment.
                            </span>
                        </div>

                        {{-- Effective from --}}
                        <div class="ea-field">
                            <label for="effective_from">
                                Effective From
                                <span class="ea-required">*</span>
                            </label>

                            <input
                                id="effective_from"
                                type="date"
                                name="effective_from"
                                value="{{ old('effective_from', now()->toDateString()) }}"
                                required
                            >
                        </div>

                        {{-- Effective to --}}
                        <div class="ea-field">
                            <label for="effective_to">
                                Effective To
                            </label>

                            <input
                                id="effective_to"
                                type="date"
                                name="effective_to"
                                value="{{ old('effective_to') }}"
                            >

                            <span class="ea-help">
                                Leave blank if the assignment
                                has no planned end date.
                            </span>
                        </div>

                        {{-- Reason --}}
                        <div class="ea-field">
                            <label for="reason">
                                Reason for Assignment
                            </label>

                            <input
                                id="reason"
                                type="text"
                                name="reason"
                                value="{{ old('reason') }}"
                                maxlength="255"
                                placeholder="e.g. Initial appointment"
                            >
                        </div>

                    </div>

                    {{-- Additional notes --}}
                    <div class="ea-field">
                        <label for="notes">
                            Additional Notes
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            maxlength="10000"
                            placeholder="Add any relevant assignment details..."
                        >{{ old('notes') }}</textarea>
                    </div>

                    {{-- Form actions --}}
                    <div class="ea-form-footer">

                        <a href="{{ route('employee-assignments.index') }}"
                           class="ea-btn ea-btn-secondary">
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="ea-btn ea-btn-primary"
                            @disabled($employeeOptions->isEmpty())
                        >
                            Create Assignment
                        </button>

                    </div>

                </div>
            </form>
        </div>
    </div>
</x-app-layout>