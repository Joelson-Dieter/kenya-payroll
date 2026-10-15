<x-app-layout title="Assign Salary Structure">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e4e8;
            --kp-text: #18323b;
            --kp-muted: #6b7d84;
            --kp-success: #18794e;
            --kp-success-soft: #eaf7ef;
            --kp-warning: #a56a00;
            --kp-warning-soft: #fff7e6;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ef;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, .07);
        }

        .kp-assignment-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 12px 28px;
            font-size: 16px;
            color: var(--kp-text);
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 14px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            font-size: 13px;
            color: var(--kp-muted);
        }

        .kp-breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .kp-page-title {
            margin: 0;
            font-size: 25px;
            line-height: 1.2;
            font-weight: 750;
            color: var(--kp-primary-dark);
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            font-size: 14px;
            line-height: 1.5;
            color: var(--kp-muted);
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            border-radius: 7px;
            border: 1px solid transparent;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .18s ease;
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(13, 65, 84, .15);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: #fff;
        }

        .kp-btn-secondary {
            background: #fff;
            color: var(--kp-primary);
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
            border-radius: 8px;
            border: 1px solid;
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-alert-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border-color: #f3c5c0;
        }

        .kp-alert-success {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border-color: #b9e3c8;
        }

        .kp-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .kp-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 14px;
            align-items: start;
        }

        .kp-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: var(--kp-shadow);
            overflow: hidden;
        }

        .kp-card-header {
            padding: 15px 18px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(180deg, #fff 0%, #fbfdfe 100%);
        }

        .kp-card-title {
            margin: 0;
            font-size: 17px;
            line-height: 1.35;
            font-weight: 750;
            color: var(--kp-primary-dark);
        }

        .kp-card-description {
            margin: 4px 0 0;
            font-size: 13px;
            line-height: 1.5;
            color: var(--kp-muted);
        }

        .kp-card-body {
            padding: 18px;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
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
            font-size: 14px;
            font-weight: 700;
            color: var(--kp-text);
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #cbd9de;
            border-radius: 7px;
            background: #fff;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.4;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kp-input,
        .kp-select {
            min-height: 43px;
            padding: 9px 11px;
        }

        .kp-textarea {
            min-height: 105px;
            padding: 10px 11px;
            resize: vertical;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input.is-invalid,
        .kp-select.is-invalid,
        .kp-textarea.is-invalid {
            border-color: #d92d20;
        }

        .kp-help {
            margin-top: 5px;
            font-size: 12px;
            line-height: 1.45;
            color: var(--kp-muted);
        }

        .kp-error {
            margin-top: 5px;
            font-size: 13px;
            color: var(--kp-danger);
        }

        .kp-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding-top: 18px;
            margin-top: 18px;
            border-top: 1px solid var(--kp-border);
        }

        .kp-summary-card {
            position: sticky;
            top: 12px;
        }

        .kp-summary-header {
            padding: 15px 16px;
            color: #fff;
            background: linear-gradient(135deg, var(--kp-primary-dark), var(--kp-primary));
        }

        .kp-summary-eyebrow {
            margin-bottom: 4px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            opacity: .78;
        }

        .kp-summary-title {
            margin: 0;
            font-size: 18px;
            font-weight: 750;
        }

        .kp-summary-body {
            padding: 15px 16px;
        }

        .kp-summary-item {
            padding: 11px 0;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-summary-item:first-child {
            padding-top: 0;
        }

        .kp-summary-item:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .kp-summary-label {
            margin-bottom: 3px;
            font-size: 12px;
            color: var(--kp-muted);
        }

        .kp-summary-value {
            font-size: 15px;
            line-height: 1.4;
            font-weight: 700;
            color: var(--kp-text);
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 750;
            color: var(--kp-success);
            background: var(--kp-success-soft);
        }

        .kp-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-info-box {
            margin-top: 14px;
            padding: 12px;
            border: 1px solid #cfe1e6;
            border-radius: 8px;
            background: var(--kp-primary-soft);
        }

        .kp-info-box strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14px;
            color: var(--kp-primary-dark);
        }

        .kp-info-box p {
            margin: 0;
            font-size: 13px;
            line-height: 1.55;
            color: #4f6870;
        }

        .kp-current-assignment {
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid #b9e3c8;
            border-radius: 8px;
            background: var(--kp-success-soft);
        }

        .kp-current-assignment-title {
            margin-bottom: 3px;
            font-size: 13px;
            font-weight: 800;
            color: var(--kp-success);
        }

        .kp-current-assignment-text {
            font-size: 13px;
            line-height: 1.5;
            color: #426151;
        }

        @media (max-width: 900px) {
            .kp-layout {
                grid-template-columns: 1fr;
            }

            .kp-summary-card {
                position: static;
            }
        }

        @media (max-width: 680px) {
            .kp-assignment-page {
                padding: 7px 8px 22px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-field-full {
                grid-column: auto;
            }

            .kp-card-body {
                padding: 14px;
            }

            .kp-form-actions {
                flex-direction: column-reverse;
            }

            .kp-form-actions .kp-btn {
                width: 100%;
            }
        }
    </style>

    @php
        $selectedEmployee = null;

        if (!empty($selectedEmployeeId)) {
            $selectedEmployee = $employees->firstWhere('id', (int) $selectedEmployeeId);
        }

        if (!$selectedEmployee && old('employee_id')) {
            $selectedEmployee = $employees->firstWhere('id', (int) old('employee_id'));
        }

        $selectedStructure = null;

        if (old('salary_structure_id')) {
            $selectedStructure = $salaryStructures->firstWhere(
                'id',
                (int) old('salary_structure_id')
            );
        }

        $defaultEffectiveFrom = old(
            'effective_from',
            now()->format('Y-m-d')
        );
    @endphp

    <div class="kp-assignment-page">

        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('employees.index') }}">Employees</a>
                    <span>/</span>
                    @if($selectedEmployee)
                        <a href="{{ route('employees.show', $selectedEmployee) }}">
                            {{ trim(($selectedEmployee->first_name ?? '') . ' ' . ($selectedEmployee->last_name ?? '')) }}
                        </a>
                        <span>/</span>
                    @endif
                    <span>Salary Structure</span>
                </div>

                <h1 class="kp-page-title">Assign Salary Structure</h1>

                <p class="kp-page-subtitle">
                    Assign an active salary structure to an employee with an effective date for payroll processing.
                </p>
            </div>

            <div class="kp-header-actions">
                <a
                    href="{{ route('employee-salary-structures.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    Back to Assignments
                </a>

                @if($selectedEmployee)
                    <a
                        href="{{ route('employees.show', $selectedEmployee) }}"
                        class="kp-btn kp-btn-secondary"
                    >
                        Employee Details
                    </a>
                @endif
            </div>
        </div>

        @if(session('error'))
            <div class="kp-alert kp-alert-danger">
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="kp-alert kp-alert-danger">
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

        <div class="kp-layout">

            <main class="kp-card">

                <div class="kp-card-header">
                    <h2 class="kp-card-title">Salary Assignment Details</h2>
                    <p class="kp-card-description">
                        Select the employee, salary structure and dates that will govern the assignment.
                    </p>
                </div>

                <div class="kp-card-body">

                    @if($currentAssignment)
                        <div class="kp-current-assignment">
                            <div class="kp-current-assignment-title">
                                Current Active Assignment
                            </div>

                            <div class="kp-current-assignment-text">
                                {{ $currentAssignment->salaryStructure?->name ?? 'Current salary structure' }}
                                is currently assigned to this employee.
                                A new assignment will become effective according to the date you specify.
                            </div>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('employee-salary-structures.store') }}"
                    >
                        @csrf

                        <div class="kp-form-grid">

                            <div class="kp-field kp-field-full">
                                <label for="employee_id" class="kp-label">
                                    Employee <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="employee_id"
                                    name="employee_id"
                                    class="kp-select @error('employee_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Select employee</option>

                                    @foreach($employees as $employee)
                                        @php
                                            $employeeName = trim(
                                                implode(' ', array_filter([
                                                    $employee->first_name ?? null,
                                                    $employee->middle_name ?? null,
                                                    $employee->last_name ?? null,
                                                ]))
                                            );

                                            $employeeLabel = $employeeName ?: 'Unnamed Employee';

                                            if ($employee->employee_number) {
                                                $employeeLabel .= ' — ' . $employee->employee_number;
                                            }
                                        @endphp

                                        <option
                                            value="{{ $employee->id }}"
                                            @selected(
                                                (string) old('employee_id', $selectedEmployeeId)
                                                === (string) $employee->id
                                            )
                                        >
                                            {{ $employeeLabel }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="kp-help">
                                    The employee whose salary structure will be used during payroll processing.
                                </div>

                                @error('employee_id')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-field kp-field-full">
                                <label for="salary_structure_id" class="kp-label">
                                    Salary Structure <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="salary_structure_id"
                                    name="salary_structure_id"
                                    class="kp-select @error('salary_structure_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Select active salary structure</option>

                                    @forelse($salaryStructures as $structure)
                                        <option
                                            value="{{ $structure->id }}"
                                            @selected(
                                                (string) old('salary_structure_id')
                                                === (string) $structure->id
                                            )
                                        >
                                            {{ $structure->name }}
                                            @if($structure->code)
                                                — {{ $structure->code }}
                                            @endif
                                        </option>
                                    @empty
                                        <option value="" disabled>
                                            No active salary structures available
                                        </option>
                                    @endforelse
                                </select>

                                <div class="kp-help">
                                    Only active salary structures can be assigned to employees.
                                </div>

                                @error('salary_structure_id')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-field">
                                <label for="effective_from" class="kp-label">
                                    Effective From <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    id="effective_from"
                                    name="effective_from"
                                    value="{{ $defaultEffectiveFrom }}"
                                    class="kp-input @error('effective_from') is-invalid @enderror"
                                    required
                                >

                                <div class="kp-help">
                                    The date from which this salary structure applies.
                                </div>

                                @error('effective_from')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-field">
                                <label for="effective_to" class="kp-label">
                                    Effective To
                                </label>

                                <input
                                    type="date"
                                    id="effective_to"
                                    name="effective_to"
                                    value="{{ old('effective_to') }}"
                                    class="kp-input @error('effective_to') is-invalid @enderror"
                                >

                                <div class="kp-help">
                                    Leave blank for an open-ended assignment.
                                </div>

                                @error('effective_to')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-field">
                                <label for="basic_salary" class="kp-label">
                                    Basic Salary
                                </label>

                                <input
                                    type="number"
                                    id="basic_salary"
                                    name="basic_salary"
                                    value="{{ old('basic_salary') }}"
                                    min="0"
                                    step="0.01"
                                    class="kp-input @error('basic_salary') is-invalid @enderror"
                                    placeholder="0.00"
                                >

                                <div class="kp-help">
                                    Optional assignment-specific basic salary override.
                                </div>

                                @error('basic_salary')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-field">
                                <label for="status" class="kp-label">
                                    Status
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    class="kp-select @error('status') is-invalid @enderror"
                                >
                                    <option
                                        value="active"
                                        @selected(old('status', 'active') === 'active')
                                    >
                                        Active
                                    </option>

                                    <option
                                        value="inactive"
                                        @selected(old('status') === 'inactive')
                                    >
                                        Inactive
                                    </option>
                                </select>

                                <div class="kp-help">
                                    New assignments normally remain active for payroll processing.
                                </div>

                                @error('status')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kp-field kp-field-full">
                                <label for="notes" class="kp-label">
                                    Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    class="kp-textarea @error('notes') is-invalid @enderror"
                                    maxlength="5000"
                                    placeholder="Optional notes about this salary assignment..."
                                >{{ old('notes') }}</textarea>

                                @error('notes')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="kp-form-actions">
                            <a
                                href="{{ $selectedEmployee
                                    ? route('employees.show', $selectedEmployee)
                                    : route('employee-salary-structures.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                Assign Salary Structure
                            </button>
                        </div>

                    </form>

                </div>

            </main>

            <aside class="kp-card kp-summary-card">

                <div class="kp-summary-header">
                    <div class="kp-summary-eyebrow">Payroll Setup</div>
                    <h2 class="kp-summary-title">Assignment Summary</h2>
                </div>

                <div class="kp-summary-body">

                    <div class="kp-summary-item">
                        <div class="kp-summary-label">Employee</div>

                        <div class="kp-summary-value">
                            @if($selectedEmployee)
                                {{ trim(implode(' ', array_filter([
                                    $selectedEmployee->first_name ?? null,
                                    $selectedEmployee->middle_name ?? null,
                                    $selectedEmployee->last_name ?? null,
                                ]))) ?: 'Unnamed Employee' }}
                            @else
                                Select an employee
                            @endif
                        </div>
                    </div>

                    <div class="kp-summary-item">
                        <div class="kp-summary-label">Salary Structure</div>

                        <div class="kp-summary-value">
                            {{ $selectedStructure?->name ?? 'Select a structure' }}
                        </div>
                    </div>

                    <div class="kp-summary-item">
                        <div class="kp-summary-label">Assignment Status</div>

                        <span class="kp-status">
                            <span class="kp-status-dot"></span>
                            Active by default
                        </span>
                    </div>

                    <div class="kp-info-box">
                        <strong>Payroll impact</strong>

                        <p>
                            The active assignment determines which salary structure is used
                            when the employee is included in a payroll period. Historical
                            assignments remain available for audit and payroll history.
                        </p>
                    </div>

                </div>

            </aside>

        </div>

    </div>

</x-app-layout>
