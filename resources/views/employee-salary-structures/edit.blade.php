<x-app-layout title="Edit Salary Structure Assignment">

    @php
        $assignment = $employeeSalaryStructure;
        $employee = $assignment->employee;
        $currentStructure = $assignment->salaryStructure;

        $employeeName = trim(implode(' ', array_filter([
            $employee?->first_name,
            $employee?->middle_name,
            $employee?->last_name,
        ])));

        $employeeName = $employeeName !== ''
            ? $employeeName
            : ($employee?->name ?? 'Employee');

        $initials = collect(preg_split('/\s+/', $employeeName))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');

        $currentStatus = $assignment->status ?? 'active';

        $employeeNumber = $employee?->employee_number
            ?? $employee?->employee_no
            ?? '—';

        $departmentName = data_get($employee, 'department.name')
            ?? (is_string(data_get($employee, 'department'))
                ? data_get($employee, 'department')
                : '—');

        $positionName = data_get($employee, 'position.name')
            ?? data_get($employee, 'job_title')
            ?? '—';

        $effectiveBasicSalary = $assignment->effective_basic_salary ?? 0;

        $hasOverride = method_exists($assignment, 'hasBasicSalaryOverride')
            ? $assignment->hasBasicSalaryOverride()
            : data_get($assignment, 'basic_salary') !== null;

        $effectiveFrom = $assignment->effective_from
            ? $assignment->effective_from->format('d M Y')
            : '—';

        $effectiveTo = $assignment->effective_to
            ? $assignment->effective_to->format('d M Y')
            : 'Open-ended';
    @endphp

    <div class="kp-employee-salary-edit">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="page-header-left">

                <div class="breadcrumb">
                    <a href="{{ route('employee-salary-structures.index') }}">
                        Employee Management
                    </a>

                    <span>/</span>

                    <a href="{{ route('employee-salary-structures.index') }}">
                        Employee Salary Structures
                    </a>

                    <span>/</span>

                    <a href="{{ route('employee-salary-structures.show', $assignment) }}">
                        Assignment Details
                    </a>

                    <span>/</span>

                    <strong>Edit</strong>
                </div>

                <div class="title-row">

                    <div class="title-icon">
                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                            <path d="m15 5 3 3"/>
                        </svg>
                    </div>

                    <div>
                        <h1>Edit Salary Structure Assignment</h1>

                        <p>
                            Update the employee's salary structure, effective period,
                            basic salary and assignment status.
                        </p>
                    </div>

                </div>

            </div>

            <div class="page-actions">

                <a href="{{ route('employee-salary-structures.show', $assignment) }}"
                   class="btn btn-light">
                    <svg width="16"
                         height="16"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>

                    View Assignment
                </a>

                <a href="{{ route('employee-salary-structures.index') }}"
                   class="btn btn-primary">
                    All Assignments
                </a>

            </div>

        </div>

        {{-- ================================================================
             ALERTS
        ================================================================= --}}
        @if($errors->any())

            <div class="alert alert-danger">

                <div class="alert-title">
                    <svg width="17"
                         height="17"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>

                    Please correct the following:
                </div>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        @if(session('success'))

            <div class="alert alert-success">
                <svg width="17"
                     height="17"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>

                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger">
                <svg width="17"
                     height="17"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>

                {{ session('error') }}
            </div>

        @endif

        {{-- ================================================================
             SUMMARY
        ================================================================= --}}
        <div class="summary-grid">

            <div class="summary-card">

                <div class="summary-icon">
                    <svg width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Employee</span>
                    <strong>{{ $employeeName }}</strong>
                    <small>{{ $employeeNumber }}</small>
                </div>

            </div>

            <div class="summary-card">

                <div class="summary-icon">
                    <svg width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M8 8h8"/>
                        <path d="M8 12h8"/>
                        <path d="M8 16h5"/>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Salary Structure</span>
                    <strong>{{ $currentStructure?->name ?? 'Not available' }}</strong>
                    <small>{{ $currentStructure?->code ?? 'No structure code' }}</small>
                </div>

            </div>

            <div class="summary-card">

                <div class="summary-icon">
                    <svg width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Effective Period</span>
                    <strong>{{ $effectiveFrom }}</strong>
                    <small>To {{ $effectiveTo }}</small>
                </div>

            </div>

            <div class="summary-card">

                <div class="summary-icon">
                    <svg width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="12 7 12 12 15 14"/>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Assignment Status</span>

                    @if($currentStatus === 'active')
                        <strong class="status-text status-active">
                            Active
                        </strong>
                    @else
                        <strong class="status-text status-inactive">
                            Inactive
                        </strong>
                    @endif

                    <small>
                        {{ method_exists($assignment, 'isCurrent') && $assignment->isCurrent()
                            ? 'Currently applicable'
                            : 'Not currently applicable' }}
                    </small>
                </div>

            </div>

        </div>

        {{-- ================================================================
             FORM
        ================================================================= --}}
        <form method="POST"
              action="{{ route('employee-salary-structures.update', $assignment) }}"
              id="salaryAssignmentForm">

            @csrf
            @method('PUT')

            {{-- ============================================================
                 EMPLOYEE INFORMATION
            ============================================================= --}}
            <section class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">
                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Employee Information</h2>
                        <p>
                            The employee attached to this salary structure assignment.
                        </p>
                    </div>

                </div>

                <div class="details-grid">

                    <div class="detail-item">
                        <span>Employee Number</span>
                        <strong>{{ $employeeNumber }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Employee Name</span>
                        <strong>{{ $employeeName }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Department</span>
                        <strong>{{ $departmentName }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Position</span>
                        <strong>{{ $positionName }}</strong>
                    </div>

                    @if(data_get($employee, 'email'))
                        <div class="detail-item">
                            <span>Email</span>
                            <strong>{{ $employee->email }}</strong>
                        </div>
                    @endif

                    @if(data_get($employee, 'phone'))
                        <div class="detail-item">
                            <span>Phone</span>
                            <strong>{{ $employee->phone }}</strong>
                        </div>
                    @endif

                    <div class="detail-item full">

                        <span>Assignment Employee</span>

                        <div class="employee-lock">

                            <div class="employee-avatar">
                                {{ $initials ?: 'EM' }}
                            </div>

                            <div>
                                <strong>{{ $employeeName }}</strong>

                                <small>
                                    {{ $employeeNumber }}
                                    @if($positionName !== '—')
                                        · {{ $positionName }}
                                    @endif
                                </small>
                            </div>

                        </div>

                        <input type="hidden"
                               name="employee_id"
                               value="{{ $assignment->employee_id }}">

                    </div>

                    <div class="detail-item full">

                        <div class="info-box">

                            <strong>Employee cannot be changed</strong>

                            <p>
                                The employee is intentionally locked while editing this
                                assignment. If the assignment belongs to the wrong
                                employee, create the correct assignment and retire this
                                one rather than changing the employee history.
                            </p>

                        </div>

                    </div>

                </div>

            </section>

            {{-- ============================================================
                 SALARY STRUCTURE
            ============================================================= --}}
            <section class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">
                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h8"/>
                            <path d="M8 16h5"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Salary Structure</h2>
                        <p>
                            Select the salary structure whose configured components
                            will be used during payroll calculations.
                        </p>
                    </div>

                </div>

                <div class="form-section-body">

                    <div class="form-grid">

                        <div class="field full">

                            <label for="salary_structure_id">
                                Salary Structure
                                <span class="required">*</span>
                            </label>

                            <select name="salary_structure_id"
                                    id="salary_structure_id"
                                    class="form-control @error('salary_structure_id') is-invalid @enderror"
                                    required>

                                <option value="">
                                    Select salary structure
                                </option>

                                @forelse($salaryStructures as $structure)

                                    <option value="{{ $structure->id }}"
                                        @selected(old(
                                            'salary_structure_id',
                                            $assignment->salary_structure_id
                                        ) == $structure->id)>

                                        {{ $structure->name }}

                                        @if($structure->code)
                                            — {{ $structure->code }}
                                        @endif

                                    </option>

                                @empty

                                    <option value="" disabled>
                                        No salary structures available
                                    </option>

                                @endforelse

                            </select>

                            @error('salary_structure_id')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <div class="structure-preview">

                                <div class="preview-label">
                                    Current Structure
                                </div>

                                <strong>
                                    {{ $currentStructure?->name ?? 'Not available' }}
                                </strong>

                                @if($currentStructure?->code)
                                    <span>
                                        {{ $currentStructure->code }}
                                    </span>
                                @endif

                            </div>

                            <div class="field-help">
                                Changing the structure can change the employee's
                                earnings, deductions and employer contributions.
                            </div>

                        </div>

                    </div>

                </div>

            </section>

            {{-- ============================================================
                 EFFECTIVE PERIOD
            ============================================================= --}}
            <section class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">
                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Effective Period</h2>
                        <p>
                            Define when this salary structure applies to the employee.
                        </p>
                    </div>

                </div>

                <div class="form-section-body">

                    <div class="form-grid">

                        <div class="field">

                            <label for="effective_from">
                                Effective From
                                <span class="required">*</span>
                            </label>

                            <input type="date"
                                   name="effective_from"
                                   id="effective_from"
                                   class="form-control @error('effective_from') is-invalid @enderror"
                                   value="{{ old(
                                        'effective_from',
                                        $assignment->effective_from?->format('Y-m-d')
                                   ) }}"
                                   required>

                            @error('effective_from')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <div class="field-help">
                                The first date on which this assignment applies.
                            </div>

                        </div>

                        <div class="field">

                            <label for="effective_to">
                                Effective To
                            </label>

                            <input type="date"
                                   name="effective_to"
                                   id="effective_to"
                                   class="form-control @error('effective_to') is-invalid @enderror"
                                   value="{{ old(
                                        'effective_to',
                                        $assignment->effective_to?->format('Y-m-d')
                                   ) }}">

                            @error('effective_to')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <div class="field-help">
                                Leave blank if this assignment has no planned end date.
                            </div>

                        </div>

                    </div>

                    <div class="warning-box">

                        <strong>Important:</strong>

                        Do not create overlapping active salary assignments for the
                        same employee. When a new structure takes effect, the
                        previous assignment should normally end on the day before
                        the new one begins.

                    </div>

                </div>

            </section>

            {{-- ============================================================
                 BASIC SALARY
            ============================================================= --}}
            <section class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">
                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <line x1="2" y1="10" x2="22" y2="10"/>
                            <path d="M7 15h.01"/>
                            <path d="M11 15h6"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Basic Salary</h2>
                        <p>
                            Set an assignment-specific basic salary or use the employee's
                            default basic salary.
                        </p>
                    </div>

                </div>

                <div class="form-section-body">

                    <div class="form-grid">

                        <div class="field">

                            <label for="basic_salary">
                                Basic Salary Override
                            </label>

                            <input type="number"
                                   name="basic_salary"
                                   id="basic_salary"
                                   class="form-control @error('basic_salary') is-invalid @enderror"
                                   value="{{ old('basic_salary', $assignment->basic_salary) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="Leave blank to use employee salary">

                            @error('basic_salary')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <div class="field-help">
                                Leave blank to use the employee's configured basic
                                salary. Enter an amount only when this assignment
                                needs a different salary.
                            </div>

                        </div>

                        <div class="field">

                            <label>
                                Assignment Override
                            </label>

                            <label class="checkbox-card">

                                <input type="checkbox"
                                       id="clear_basic_salary"
                                       name="clear_basic_salary"
                                       value="1">

                                <span>
                                    <strong>Clear assignment override</strong>

                                    <small>
                                        Remove the assignment-specific basic salary
                                        and use the employee's default salary.
                                    </small>
                                </span>

                            </label>

                        </div>

                    </div>

                    <div class="salary-summary-grid">

                        <div class="salary-summary-item">
                            <span>Employee Default Basic</span>
                            <strong>
                                KES {{ number_format((float) ($employee?->basic_salary ?? 0), 2) }}
                            </strong>
                        </div>

                        <div class="salary-summary-item">
                            <span>Assignment Override</span>
                            <strong>
                                @if($hasOverride)
                                    KES {{ number_format((float) $assignment->basic_salary, 2) }}
                                @else
                                    None
                                @endif
                            </strong>
                        </div>

                        <div class="salary-summary-item">
                            <span>Effective Basic Salary</span>
                            <strong>
                                KES {{ number_format((float) $effectiveBasicSalary, 2) }}
                            </strong>
                        </div>

                    </div>

                </div>

            </section>

            {{-- ============================================================
                 STATUS & NOTES
            ============================================================= --}}
            <section class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">
                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <polyline points="12 7 12 12 15 14"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Status & Notes</h2>
                        <p>
                            Control whether the assignment is available to payroll
                            and record relevant administrative notes.
                        </p>
                    </div>

                </div>

                <div class="form-section-body">

                    <div class="form-grid">

                        <div class="field">

                            <label for="status">
                                Status
                                <span class="required">*</span>
                            </label>

                            <select name="status"
                                    id="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                    required>

                                <option value="active"
                                    @selected(old('status', $currentStatus) === 'active')}>
                                    Active
                                </option>

                                <option value="inactive"
                                    @selected(old('status', $currentStatus) === 'inactive')}>
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <div class="field-help">
                                Only active assignments should normally be used
                                during payroll processing.
                            </div>

                        </div>

                        <div class="field">

                            <label>Current Assignment</label>

                            <div class="current-status-box">

                                @if(method_exists($assignment, 'isCurrent') && $assignment->isCurrent())

                                    <span class="status-badge status-active">
                                        <span class="status-dot"></span>
                                        Current
                                    </span>

                                    <span>
                                        This assignment is currently applicable.
                                    </span>

                                @else

                                    <span class="status-badge status-inactive">
                                        <span class="status-dot"></span>
                                        Not Current
                                    </span>

                                    <span>
                                        This assignment is not currently applicable.
                                    </span>

                                @endif

                            </div>

                            <div class="field-help">
                                This is determined from the status and effective dates.
                            </div>

                        </div>

                        <div class="field full">

                            <label for="notes">
                                Notes
                            </label>

                            <textarea name="notes"
                                      id="notes"
                                      class="form-control textarea @error('notes') is-invalid @enderror"
                                      maxlength="5000"
                                      placeholder="Add any relevant notes about this salary assignment...">{{ old('notes', $assignment->notes) }}</textarea>

                            @error('notes')
                                <div class="field-error">{{ $message }}</div>
                            @enderror

                            <div class="field-help notes-help">
                                Examples: promotion, salary review, annual increment,
                                transfer, new contract or other payroll-related reason.
                            </div>

                        </div>

                    </div>

                </div>

            </section>

            {{-- ============================================================
                 ASSIGNMENT INFORMATION
            ============================================================= --}}
            <section class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">
                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Assignment Information</h2>
                        <p>
                            Review the current assignment before saving changes.
                        </p>
                    </div>

                </div>

                <div class="details-grid">

                    <div class="detail-item">
                        <span>Status</span>

                        <strong>
                            @if($currentStatus === 'active')
                                <span class="status-badge status-active">
                                    <span class="status-dot"></span>
                                    Active
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    <span class="status-dot"></span>
                                    Inactive
                                </span>
                            @endif
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Salary Structure</span>
                        <strong>
                            {{ $currentStructure?->name ?? '—' }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Effective From</span>
                        <strong>{{ $effectiveFrom }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Effective To</span>
                        <strong>{{ $effectiveTo }}</strong>
                    </div>

                    <div class="detail-item">
                        <span>Created</span>
                        <strong>
                            {{ $assignment->created_at?->format('d M Y H:i') ?? '—' }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span>Last Updated</span>
                        <strong>
                            {{ $assignment->updated_at?->format('d M Y H:i') ?? '—' }}
                        </strong>
                    </div>

                </div>

            </section>

            {{-- ============================================================
                 ASSIGNMENT RULE
            ============================================================= --}}
            <section class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">
                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Assignment Rule</h2>
                        <p>
                            Important payroll history and effective-date guidance.
                        </p>
                    </div>

                </div>

                <div class="form-section-body">

                    <div class="info-box">

                        <strong>Protect payroll history</strong>

                        <p>
                            An employee should not have two active salary structure
                            assignments covering the same date. When changing structures,
                            close the previous assignment before the new structure starts.
                        </p>

                        <p>
                            For historical salary changes, prefer ending the old
                            assignment and creating a new assignment rather than
                            rewriting an assignment that has already been used by payroll.
                        </p>

                    </div>

                </div>

            </section>

            {{-- ============================================================
                 FORM ACTIONS
            ============================================================= --}}
            <div class="bottom-actions">

                <a href="{{ route('employee-salary-structures.show', $assignment) }}"
                   class="btn btn-light">
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-primary"
                        id="submitButton">

                    <svg width="16"
                         height="16"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>

                    Save Changes
                </button>

            </div>

            <div class="footer-note">
                Updating this assignment does not automatically create a payroll
                transaction. Payroll will use the resulting assignment when the
                applicable payroll period is processed.
            </div>

        </form>

    </div>

    <style>
        .kp-employee-salary-edit {
            width: 100%;
            max-width: none;
            padding: 18px 20px 40px;
            font-size: 16px;
            color: #24343b;
            box-sizing: border-box;
        }

        .kp-employee-salary-edit *,
        .kp-employee-salary-edit *::before,
        .kp-employee-salary-edit *::after {
            box-sizing: border-box;
        }

        /* ================================================================
           PAGE HEADER
        ================================================================ */

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 18px;
        }

        .page-header-left {
            min-width: 0;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 8px;
            color: #7a8b92;
            font-size: 13px;
            line-height: 1.4;
        }

        .breadcrumb a {
            color: #0d4154;
            font-weight: 700;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .title-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .title-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            border-radius: 10px;
            color: #0d4154;
            background: #e9f2f5;
            border: 1px solid #d8e6ea;
        }

        .title-row h1 {
            margin: 0;
            color: #163944;
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.2px;
        }

        .title-row p {
            margin: 5px 0 0;
            color: #7b8b91;
            font-size: 15px;
            line-height: 1.45;
        }

        .page-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ================================================================
           BUTTONS
        ================================================================ */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 750;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        .btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
        }

        .btn-primary:hover {
            color: #fff;
            background: #0a3545;
            border-color: #0a3545;
        }

        .btn-light {
            color: #0d4154;
            background: #fff;
            border-color: #dbe5e8;
        }

        .btn-light:hover {
            color: #0d4154;
            background: #e9f2f5;
            border-color: #c9dce1;
        }

        /* ================================================================
           ALERTS
        ================================================================ */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 15px;
            padding: 12px 14px;
            border: 1px solid;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-title {
            display: flex;
            align-items: center;
            gap: 7px;
            font-weight: 750;
        }

        .alert ul {
            margin: 7px 0 0 20px;
            padding: 0;
        }

        .alert-danger {
            display: block;
            color: #a84848;
            background: #fff3f2;
            border-color: #efcccc;
        }

        .alert-success {
            color: #167252;
            background: #edf8f2;
            border-color: #c4e5d2;
        }

        /* ================================================================
           SUMMARY CARDS
        ================================================================ */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .summary-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 84px;
            padding: 13px 15px 13px 17px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 9px;
            box-shadow:
                0 2px 4px rgba(22, 57, 68, .035),
                0 8px 22px rgba(22, 57, 68, .045);
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #0d4154;
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border-radius: 9px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #dbe9ed;
        }

        .summary-content {
            min-width: 0;
        }

        .summary-content > span {
            display: block;
            margin-bottom: 3px;
            color: #829198;
            font-size: 12px;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        .summary-content strong {
            display: block;
            overflow: hidden;
            color: #183d49;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.3;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .summary-content small {
            display: block;
            margin-top: 2px;
            overflow: hidden;
            color: #7b8b91;
            font-size: 12px;
            line-height: 1.35;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .status-text.status-active {
            color: #16805b;
        }

        .status-text.status-inactive {
            color: #a84848;
        }

        /* ================================================================
           SECTION CARDS
        ================================================================ */

        .section-card {
            position: relative;
            overflow: hidden;
            margin-bottom: 15px;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 9px;
            box-shadow:
                0 2px 4px rgba(22, 57, 68, .035),
                0 8px 22px rgba(22, 57, 68, .045);
        }

        .section-card::after {
            content: "";
            position: absolute;
            left: 9px;
            right: 9px;
            bottom: -4px;
            height: 5px;
            border-radius: 0 0 8px 8px;
            background: linear-gradient(
                90deg,
                #0d4154,
                #3e788b
            );
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 15px 18px;
            background: linear-gradient(180deg, #fff, #fbfcfd);
            border-bottom: 1px solid #e4ecee;
        }

        .section-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border-radius: 8px;
            color: #0d4154;
            background: #e9f3f5;
            border: 1px solid #d9e7eb;
        }

        .section-heading h2 {
            margin: 0;
            color: #183d49;
            font-size: 17px;
            line-height: 1.3;
            font-weight: 800;
        }

        .section-heading p {
            margin: 3px 0 0;
            color: #7b8b91;
            font-size: 13px;
            line-height: 1.4;
        }

        .form-section-body {
            padding: 18px;
        }

        /* ================================================================
           DETAILS
        ================================================================ */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .detail-item {
            min-width: 0;
            padding: 14px 18px;
            border-right: 1px solid #edf1f2;
            border-bottom: 1px solid #edf1f2;
        }

        .detail-item:nth-child(4n) {
            border-right: 0;
        }

        .detail-item.full {
            grid-column: 1 / -1;
            border-right: 0;
        }

        .detail-item > span:first-child {
            display: block;
            margin-bottom: 5px;
            color: #829198;
            font-size: 12px;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .detail-item > strong {
            display: block;
            color: #243b44;
            font-size: 15px;
            font-weight: 750;
            line-height: 1.4;
            word-break: break-word;
        }

        /* ================================================================
           EMPLOYEE LOCK
        ================================================================ */

        .employee-lock {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 10px 12px;
            margin-top: 3px;
            background: #f8fafb;
            border: 1px solid #e1e9eb;
            border-radius: 8px;
        }

        .employee-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 9px;
            color: #fff;
            background: #0d4154;
            font-size: 15px;
            font-weight: 800;
        }

        .employee-lock strong {
            display: block;
            color: #183d49;
            font-size: 15px;
        }

        .employee-lock small {
            display: block;
            margin-top: 2px;
            color: #7b8b91;
            font-size: 12px;
        }

        /* ================================================================
           FORMS
        ================================================================ */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field > label {
            display: block;
            margin-bottom: 6px;
            color: #344950;
            font-size: 13px;
            font-weight: 750;
        }

        .required {
            color: #b42318;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 42px;
            padding: 9px 11px;
            border: 1px solid #cbd9de;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #24343b;
            font-family: inherit;
            font-size: 15px;
            line-height: 1.4;
            transition: .15s ease;
        }

        select.form-control {
            cursor: pointer;
        }

        .form-control:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .form-control.is-invalid {
            border-color: #b42318;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
            line-height: 1.5;
        }

        .field-error {
            margin-top: 5px;
            color: #b42318;
            font-size: 12px;
            font-weight: 650;
        }

        .field-help {
            margin-top: 5px;
            color: #7b8b91;
            font-size: 12px;
            line-height: 1.45;
        }

        /* ================================================================
           STRUCTURE PREVIEW
        ================================================================ */

        .structure-preview {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 9px;
            padding: 10px 12px;
            border: 1px solid #c8dbe1;
            border-radius: 8px;
            background: #eaf3f6;
            color: #365762;
            font-size: 13px;
        }

        .structure-preview .preview-label {
            color: #5f777f;
            font-size: 12px;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: .25px;
        }

        .structure-preview strong {
            color: #0d4154;
            font-size: 14px;
        }

        .structure-preview span {
            color: #6c8188;
            font-size: 12px;
            font-weight: 650;
        }

        /* ================================================================
           INFO / WARNING
        ================================================================ */

        .info-box {
            padding: 12px 14px;
            border-left: 4px solid #0d4154;
            border-radius: 0 8px 8px 0;
            background: #eaf3f6;
            color: #375762;
            font-size: 13px;
            line-height: 1.55;
        }

        .info-box strong {
            display: block;
            margin-bottom: 3px;
            color: #0d4154;
            font-size: 14px;
        }

        .info-box p {
            margin: 0 0 7px;
        }

        .info-box p:last-child {
            margin-bottom: 0;
        }

        .warning-box {
            margin-top: 15px;
            padding: 12px 14px;
            border-left: 4px solid #c58b00;
            border-radius: 0 8px 8px 0;
            background: #fff7df;
            color: #735200;
            font-size: 13px;
            line-height: 1.55;
        }

        .warning-box strong {
            color: #765300;
        }

        /* ================================================================
           CHECKBOX
        ================================================================ */

        .checkbox-card {
            display: flex !important;
            align-items: flex-start;
            gap: 10px;
            min-height: 42px;
            margin: 0 !important;
            padding: 11px 12px;
            border: 1px solid #dbe5e8;
            border-radius: 8px;
            background: #fafcfc;
            cursor: pointer;
        }

        .checkbox-card input {
            width: 17px;
            height: 17px;
            flex: 0 0 17px;
            margin: 1px 0 0;
            accent-color: #0d4154;
        }

        .checkbox-card span {
            display: block;
        }

        .checkbox-card strong {
            display: block;
            color: #344950;
            font-size: 13px;
            font-weight: 750;
        }

        .checkbox-card small {
            display: block;
            margin-top: 3px;
            color: #7b8b91;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.4;
        }

        /* ================================================================
           SALARY SUMMARY
        ================================================================ */

        .salary-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .salary-summary-item {
            padding: 12px 13px;
            border: 1px solid #e1e9eb;
            border-radius: 8px;
            background: #fafcfc;
        }

        .salary-summary-item span {
            display: block;
            margin-bottom: 4px;
            color: #829198;
            font-size: 12px;
            font-weight: 650;
        }

        .salary-summary-item strong {
            display: block;
            color: #0d4154;
            font-size: 15px;
            font-weight: 800;
        }

        /* ================================================================
           STATUS
        ================================================================ */

        .current-status-box {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 42px;
            padding: 8px 11px;
            border: 1px solid #e1e9eb;
            border-radius: 8px;
            background: #fafcfc;
            color: #7b8b91;
            font-size: 12px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            line-height: 1;
            white-space: nowrap;
        }

        .status-active {
            color: #167252;
            background: #edf8f2;
        }

        .status-inactive {
            color: #a84848;
            background: #fff1ef;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: currentColor;
        }

        /* ================================================================
           ACTIONS
        ================================================================ */

        .bottom-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 4px;
            padding: 15px 0 0;
        }

        .bottom-actions .btn {
            min-width: 135px;
        }

        .footer-note {
            margin-top: 9px;
            color: #7b8b91;
            font-size: 12px;
            line-height: 1.5;
            text-align: right;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1200px) {

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .detail-item:nth-child(4n) {
                border-right: 1px solid #edf1f2;
            }

            .detail-item:nth-child(2n) {
                border-right: 0;
            }

            .detail-item.full {
                grid-column: 1 / -1;
                border-right: 0;
            }

        }

        @media (max-width: 800px) {

            .kp-employee-salary-edit {
                padding: 14px 12px 30px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
            }

            .page-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .summary-grid,
            .form-grid,
            .salary-summary-grid {
                grid-template-columns: 1fr;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .detail-item,
            .detail-item:nth-child(2n),
            .detail-item:nth-child(4n) {
                border-right: 0;
            }

            .detail-item.full {
                grid-column: auto;
            }

            .section-heading {
                padding: 13px 14px;
            }

            .form-section-body {
                padding: 14px;
            }

            .title-row h1 {
                font-size: 22px;
            }

        }

        @media (max-width: 520px) {

            .page-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .page-actions .btn,
            .bottom-actions .btn {
                width: 100%;
            }

            .bottom-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .footer-note {
                text-align: left;
            }

            .title-row {
                align-items: flex-start;
            }

            .title-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .summary-card {
                min-height: 78px;
            }

        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('salaryAssignmentForm');
            const effectiveFrom = document.getElementById('effective_from');
            const effectiveTo = document.getElementById('effective_to');
            const basicSalary = document.getElementById('basic_salary');
            const clearBasicSalary = document.getElementById('clear_basic_salary');
            const submitButton = document.getElementById('submitButton');
            const notes = document.getElementById('notes');

            function validateDates() {

                if (!effectiveFrom || !effectiveTo) {
                    return true;
                }

                effectiveTo.setCustomValidity('');

                if (
                    effectiveFrom.value &&
                    effectiveTo.value &&
                    effectiveTo.value < effectiveFrom.value
                ) {
                    effectiveTo.setCustomValidity(
                        'Effective To must be on or after Effective From.'
                    );

                    return false;
                }

                return true;
            }

            if (effectiveFrom) {
                effectiveFrom.addEventListener('change', validateDates);
            }

            if (effectiveTo) {
                effectiveTo.addEventListener('change', validateDates);
            }

            if (clearBasicSalary && basicSalary) {

                clearBasicSalary.addEventListener('change', function () {

                    if (this.checked) {
                        basicSalary.value = '';
                        basicSalary.disabled = true;
                    } else {
                        basicSalary.disabled = false;
                    }

                });

            }

            if (form) {

                form.addEventListener('submit', function (event) {

                    if (!validateDates()) {
                        event.preventDefault();

                        if (effectiveTo) {
                            effectiveTo.focus();
                        }

                        return;
                    }

                    if (submitButton) {
                        submitButton.disabled = true;
                        submitButton.innerHTML = 'Saving...';
                    }

                });

            }

            if (notes) {

                const help = notes.parentElement.querySelector('.notes-help');

                if (help) {

                    const baseText =
                        'Examples: promotion, salary review, annual increment, transfer, new contract or other payroll-related reason.';

                    function updateCounter() {

                        help.innerHTML =
                            baseText +
                            '<br><span style="font-size:11px;">' +
                            notes.value.length +
                            ' / 5000 characters</span>';

                    }

                    notes.addEventListener('input', updateCounter);

                    updateCounter();
                }

            }

        });
    </script>

</x-app-layout>