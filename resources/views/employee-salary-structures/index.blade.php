<x-app-layout title="Employee Salary Structures">
<div class="eps-page">

    {{-- ================================================================
         PAGE HEADER
    ================================================================= --}}
    <div class="eps-header">
        <div class="eps-header-left">
            <div class="eps-breadcrumb">
                <span>Payroll</span>
                <span class="eps-breadcrumb-separator">/</span>
                <span>Employee Salary Structures</span>
            </div>

            <div class="eps-title-row">
                <div class="eps-title-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>

                <div>
                    <h1>Employee Salary Structures</h1>
                    <p>
                        Assign salary structures to employees and maintain
                        their salary history.
                    </p>
                </div>
            </div>
        </div>

        <div class="eps-header-actions">
            <a
                href="{{ route('employee-salary-structures.create') }}"
                class="eps-btn eps-btn-primary"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Assign Salary Structure
            </a>
        </div>
    </div>

    {{-- ================================================================
         FLASH MESSAGES
    ================================================================= --}}
    @if(session('success'))
        <div class="eps-alert eps-alert-success">
            <div class="eps-alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>

            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="eps-alert eps-alert-error">
            <div class="eps-alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>

            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if(session('info'))
        <div class="eps-alert eps-alert-info">
            <div class="eps-alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>

            <div>{{ session('info') }}</div>
        </div>
    @endif

    {{-- ================================================================
         VALIDATION ERRORS
    ================================================================= --}}
    @if($errors->any())
        <div class="eps-alert eps-alert-error">
            <div class="eps-alert-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>

            <div>
                <strong>Please correct the following:</strong>

                <ul class="eps-error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ================================================================
         STATISTICS
    ================================================================= --}}
    <div class="eps-stats">

        <div class="eps-stat-card eps-stat-primary">
            <div class="eps-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>

            <div class="eps-stat-content">
                <span class="eps-stat-label">Total Assignments</span>
                <strong>{{ number_format($stats['total'] ?? 0) }}</strong>
            </div>
        </div>

        <div class="eps-stat-card eps-stat-current">
            <div class="eps-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>

            <div class="eps-stat-content">
                <span class="eps-stat-label">Current</span>
                <strong>{{ number_format($stats['current'] ?? 0) }}</strong>
            </div>
        </div>

        <div class="eps-stat-card eps-stat-active">
            <div class="eps-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>

            <div class="eps-stat-content">
                <span class="eps-stat-label">Active</span>
                <strong>{{ number_format($stats['active'] ?? 0) }}</strong>
            </div>
        </div>

        <div class="eps-stat-card eps-stat-upcoming">
            <div class="eps-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                    <polyline points="12 14 12 17 14 18"/>
                </svg>
            </div>

            <div class="eps-stat-content">
                <span class="eps-stat-label">Upcoming</span>
                <strong>{{ number_format($stats['upcoming'] ?? 0) }}</strong>
            </div>
        </div>

        <div class="eps-stat-card eps-stat-expired">
            <div class="eps-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            </div>

            <div class="eps-stat-content">
                <span class="eps-stat-label">Expired</span>
                <strong>{{ number_format($stats['expired'] ?? 0) }}</strong>
            </div>
        </div>

        <div class="eps-stat-card eps-stat-inactive">
            <div class="eps-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
            </div>

            <div class="eps-stat-content">
                <span class="eps-stat-label">Inactive</span>
                <strong>{{ number_format($stats['inactive'] ?? 0) }}</strong>
            </div>
        </div>

    </div>

    {{-- ================================================================
         FILTER CARD
    ================================================================= --}}
    <div class="eps-card eps-filter-card">

        <div class="eps-card-heading">
            <div>
                <span class="eps-section-kicker">ASSIGNMENTS</span>
                <h2>Find Salary Assignments</h2>
            </div>

            <div class="eps-filter-badge">
                {{ number_format($assignments->total()) }}
                result{{ $assignments->total() == 1 ? '' : 's' }}
            </div>
        </div>

        <form
            method="GET"
            action="{{ route('employee-salary-structures.index') }}"
            class="eps-filter-form"
        >

            {{-- Search --}}
            <div class="eps-field eps-search-field">
                <label for="search">Search</label>

                <div class="eps-input-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/>
                        <line x1="20" y1="20" x2="16.65" y2="16.65"/>
                    </svg>

                    <input
                        id="search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Employee name, number or structure..."
                    >
                </div>
            </div>

            {{-- Employee --}}
            <div class="eps-field">
                <label for="employee_id">Employee</label>

                <select id="employee_id" name="employee_id">
                    <option value="">All Employees</option>

                    @foreach($employees as $employee)
                        @php
                            $employeeName = trim(collect([
                                $employee->first_name ?? null,
                                $employee->middle_name ?? null,
                                $employee->last_name ?? null,
                            ])->filter()->implode(' '));

                            $employeeName = $employeeName
                                ?: ($employee->full_name ?? $employee->name ?? 'Employee #' . $employee->id);
                        @endphp

                        <option
                            value="{{ $employee->id }}"
                            @selected((string) request('employee_id') === (string) $employee->id)
                        >
                            {{ $employeeName }}
                            @if($employee->employee_number)
                                — {{ $employee->employee_number }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Salary Structure --}}
            <div class="eps-field">
                <label for="salary_structure_id">Salary Structure</label>

                <select id="salary_structure_id" name="salary_structure_id">
                    <option value="">All Structures</option>

                    @foreach($salaryStructures as $structure)
                        <option
                            value="{{ $structure->id }}"
                            @selected((string) request('salary_structure_id') === (string) $structure->id)
                        >
                            {{ $structure->name }}
                            @if($structure->code)
                                — {{ $structure->code }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="eps-field">
                <label for="status">Assignment Status</label>

                <select id="status" name="status">
                    <option value="">All Statuses</option>

                    <option
                        value="active"
                        @selected(request('status') === 'active')
                    >
                        Active
                    </option>

                    <option
                        value="inactive"
                        @selected(request('status') === 'inactive')
                    >
                        Inactive
                    </option>
                </select>
            </div>

            {{-- Effective Period --}}
            <div class="eps-field">
                <label for="period">Effective Period</label>

                <select id="period" name="period">
                    <option value="">All Periods</option>

                    <option
                        value="current"
                        @selected(request('period') === 'current')
                    >
                        Current
                    </option>

                    <option
                        value="upcoming"
                        @selected(request('period') === 'upcoming')
                    >
                        Upcoming
                    </option>

                    <option
                        value="expired"
                        @selected(request('period') === 'expired')
                    >
                        Expired
                    </option>
                </select>
            </div>

            {{-- Filter Buttons --}}
            <div class="eps-filter-actions">

                <button
                    type="submit"
                    class="eps-btn eps-btn-primary"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/>
                        <line x1="20" y1="20" x2="16.65" y2="16.65"/>
                    </svg>
                    Filter
                </button>

                @if(request()->hasAny([
                    'search',
                    'employee_id',
                    'salary_structure_id',
                    'status',
                    'period',
                ]))
                    <a
                        href="{{ route('employee-salary-structures.index') }}"
                        class="eps-btn eps-btn-light"
                    >
                        Clear
                    </a>
                @endif

            </div>

        </form>
    </div>

    {{-- ================================================================
         ASSIGNMENTS TABLE
    ================================================================= --}}
    <div class="eps-card eps-table-card">

        <div class="eps-table-header">
            <div>
                <span class="eps-section-kicker">SALARY MANAGEMENT</span>

                <h2>Employee Salary Assignments</h2>

                <p>
                    Manage current salary structures and historical assignments.
                </p>
            </div>

            <a
                href="{{ route('employee-salary-structures.create') }}"
                class="eps-btn eps-btn-outline"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                New Assignment
            </a>
        </div>

        @if($assignments->count())

            <div class="eps-table-wrap">
                <table class="eps-table">

                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Salary Structure</th>
                            <th>Basic Salary</th>
                            <th>Effective Period</th>
                            <th>Status</th>
                            <th class="eps-actions-heading">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($assignments as $assignment)

                            @php
                                $employee = $assignment->employee;

                                $employeeName = trim(collect([
                                    $employee?->first_name ?? null,
                                    $employee?->middle_name ?? null,
                                    $employee?->last_name ?? null,
                                ])->filter()->implode(' '));

                                $employeeName = $employeeName
                                    ?: ($employee?->full_name ?? $employee?->name ?? 'Employee');

                                $structure = $assignment->salaryStructure;

                                $statusClass = match($assignment->status_label) {
                                    'Current' => 'current',
                                    'Upcoming' => 'upcoming',
                                    'Expired' => 'expired',
                                    'Active' => 'active',
                                    'Inactive' => 'inactive',
                                    default => 'default',
                                };
                            @endphp

                            <tr>

                                {{-- Employee --}}
                                <td>
                                    <div class="eps-employee">

                                        <div class="eps-avatar">
                                            {{ strtoupper(substr($employeeName, 0, 1)) }}
                                        </div>

                                        <div class="eps-employee-info">

                                            <a
                                                href="{{ route('employee-salary-structures.show', $assignment) }}"
                                                class="eps-employee-name"
                                            >
                                                {{ $employeeName }}
                                            </a>

                                            @if($employee?->employee_number)
                                                <span class="eps-meta">
                                                    {{ $employee->employee_number }}
                                                </span>
                                            @endif

                                        </div>

                                    </div>
                                </td>

                                {{-- Salary Structure --}}
                                <td>

                                    @if($structure)

                                        <div class="eps-structure">

                                            <a
                                                href="{{ route('employee-salary-structures.show', $assignment) }}"
                                                class="eps-structure-name"
                                            >
                                                {{ $structure->name }}
                                            </a>

                                            @if($structure->code)
                                                <span class="eps-code">
                                                    {{ $structure->code }}
                                                </span>
                                            @endif

                                        </div>

                                    @else

                                        <span class="eps-muted">
                                            Structure unavailable
                                        </span>

                                    @endif

                                </td>

                                {{-- Basic Salary --}}
                                <td>

                                    <div class="eps-salary">

                                        <strong>
                                            KSh {{ number_format($assignment->effective_basic_salary, 2) }}
                                        </strong>

                                        @if($assignment->hasBasicSalaryOverride())

                                            <span class="eps-override">
                                                Override
                                            </span>

                                        @else

                                            <span class="eps-meta">
                                                Employee salary
                                            </span>

                                        @endif

                                    </div>

                                </td>

                                {{-- Effective Period --}}
                                <td>

                                    <div class="eps-period">

                                        <div class="eps-period-row">
                                            <span class="eps-period-label">
                                                From
                                            </span>

                                            <strong>
                                                {{ $assignment->effective_from?->format('d M Y') ?? '—' }}
                                            </strong>
                                        </div>

                                        <div class="eps-period-row">
                                            <span class="eps-period-label">
                                                To
                                            </span>

                                            <strong>
                                                {{ $assignment->effective_to?->format('d M Y') ?? 'Open-ended' }}
                                            </strong>
                                        </div>

                                    </div>

                                </td>

                                {{-- Status --}}
                                <td>

                                    <span class="eps-status eps-status-{{ $statusClass }}">
                                        <span class="eps-status-dot"></span>
                                        {{ $assignment->status_label }}
                                    </span>

                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="eps-actions">

                                        {{-- View --}}
                                        <a
                                            href="{{ route('employee-salary-structures.show', $assignment) }}"
                                            class="eps-action eps-action-view"
                                            title="View assignment"
                                            aria-label="View assignment"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </a>

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('employee-salary-structures.edit', $assignment) }}"
                                            class="eps-action eps-action-edit"
                                            title="Edit assignment"
                                            aria-label="Edit assignment"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                            </svg>
                                        </a>

                                        {{-- Activate / Deactivate --}}
                                        @if($assignment->isActive())

                                            <form
                                                method="POST"
                                                action="{{ route('employee-salary-structures.deactivate', $assignment) }}"
                                                class="eps-inline-form"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="eps-action eps-action-warning"
                                                    title="Deactivate"
                                                    aria-label="Deactivate assignment"
                                                    onclick="return confirm('Deactivate this salary structure assignment?')"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none"
                                                         stroke="currentColor" stroke-width="1.8"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="10"/>
                                                        <line x1="8" y1="12" x2="16" y2="12"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        @else

                                            <form
                                                method="POST"
                                                action="{{ route('employee-salary-structures.activate', $assignment) }}"
                                                class="eps-inline-form"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="eps-action eps-action-success"
                                                    title="Activate"
                                                    aria-label="Activate assignment"
                                                    onclick="return confirm('Activate this salary structure assignment?')"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none"
                                                         stroke="currentColor" stroke-width="1.8"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">
                                                        <polyline points="20 6 9 17 4 12"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        @endif

                                        {{-- Employee Salary History --}}
                                        @if($employee)
                                            <a
                                                href="{{ route('employee-salary-structures.employee-history', $employee) }}"
                                                class="eps-action eps-action-history"
                                                title="Salary history"
                                                aria-label="View employee salary history"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.8"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <path d="M3 12a9 9 0 1 0 3-6.7"/>
                                                    <polyline points="3 4 3 10 9 10"/>
                                                    <line x1="12" y1="7" x2="12" y2="12"/>
                                                    <line x1="12" y1="12" x2="15.5" y2="14"/>
                                                </svg>
                                            </a>
                                        @endif

                                        {{-- Delete --}}
                                        <form
                                            method="POST"
                                            action="{{ route('employee-salary-structures.destroy', $assignment) }}"
                                            class="eps-inline-form"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="eps-action eps-action-delete"
                                                title="Delete"
                                                aria-label="Delete assignment"
                                                onclick="return confirm('Delete this salary structure assignment? This action cannot be undone.')"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.8"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"/>
                                                    <path d="M19 6l-1 14H6L5 6"/>
                                                    <path d="M10 11v6"/>
                                                    <path d="M14 11v6"/>
                                                    <path d="M9 6V4h6v2"/>
                                                </svg>
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

            {{-- ========================================================
                 PAGINATION
            ========================================================= --}}
            @if($assignments->hasPages())

                <div class="eps-pagination">

                    <div class="eps-pagination-info">
                        Showing
                        <strong>{{ $assignments->firstItem() }}</strong>
                        to
                        <strong>{{ $assignments->lastItem() }}</strong>
                        of
                        <strong>{{ $assignments->total() }}</strong>
                        assignments
                    </div>

                    <div class="eps-pagination-links">
                        {{ $assignments->links() }}
                    </div>

                </div>

            @endif

        @else

            {{-- ========================================================
                 EMPTY STATE
            ========================================================= --}}
            <div class="eps-empty">

                <div class="eps-empty-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.6" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M19 8v6"/>
                        <path d="M22 11h-6"/>
                    </svg>
                </div>

                <h3>No salary assignments found</h3>

                @if(request()->hasAny([
                    'search',
                    'employee_id',
                    'salary_structure_id',
                    'status',
                    'period',
                ]))

                    <p>
                        No employee salary assignments match your current filters.
                        Try changing the filters or clear them to see all assignments.
                    </p>

                    <a
                        href="{{ route('employee-salary-structures.index') }}"
                        class="eps-btn eps-btn-light"
                    >
                        Clear Filters
                    </a>

                @else

                    <p>
                        No employee salary structures have been assigned yet.
                        Create the first assignment to begin managing employee salaries.
                    </p>

                    <a
                        href="{{ route('employee-salary-structures.create') }}"
                        class="eps-btn eps-btn-primary"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Assign Salary Structure
                    </a>

                @endif

            </div>

        @endif

    </div>

</div>

{{-- ================================================================
     STYLES
================================================================= --}}
<style>

    :root {
        --eps-primary: #0d4154;
        --eps-primary-dark: #092f3d;
        --eps-primary-soft: #eaf3f6;
        --eps-text: #18252b;
        --eps-muted: #68777d;
        --eps-border: #dce5e8;
        --eps-bg: #f5f8f9;
        --eps-white: #ffffff;

        --eps-success: #19734b;
        --eps-success-bg: #eaf7f0;

        --eps-warning: #9a6500;
        --eps-warning-bg: #fff7df;

        --eps-danger: #b42318;
        --eps-danger-bg: #fff0ee;

        --eps-info: #16677d;
        --eps-info-bg: #eaf6fa;

        --eps-shadow: 0 7px 20px rgba(13, 65, 84, 0.07);
    }

    * {
        box-sizing: border-box;
    }

    .eps-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 12px 16px 28px;
        color: var(--eps-text);
        font-size: 16px;
    }

    /* ================================================================
       HEADER
    ================================================================= */

    .eps-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px;
    }

    .eps-header-left {
        min-width: 0;
    }

    .eps-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--eps-muted);
        font-size: 13px;
        margin-bottom: 8px;
    }

    .eps-breadcrumb-separator {
        color: #aab7bc;
    }

    .eps-title-row {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .eps-title-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: grid;
        place-items: center;
        color: var(--eps-white);
        background: var(--eps-primary);
        border-radius: 11px;
        box-shadow: 0 5px 0 var(--eps-primary-dark);
    }

    .eps-title-icon svg {
        width: 25px;
        height: 25px;
    }

    .eps-title-row h1 {
        margin: 0;
        font-size: 25px;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -0.3px;
    }

    .eps-title-row p {
        margin: 4px 0 0;
        color: var(--eps-muted);
        font-size: 15px;
    }

    .eps-header-actions {
        flex-shrink: 0;
    }

    /* ================================================================
       BUTTONS
    ================================================================= */

    .eps-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid transparent;
        text-decoration: none;
        font-size: 14px;
        font-weight: 650;
        cursor: pointer;
        transition: all .16s ease;
        white-space: nowrap;
    }

    .eps-btn svg {
        width: 17px;
        height: 17px;
    }

    .eps-btn-primary {
        color: var(--eps-white);
        background: var(--eps-primary);
        border-color: var(--eps-primary);
        box-shadow: 0 3px 0 var(--eps-primary-dark);
    }

    .eps-btn-primary:hover {
        color: var(--eps-white);
        background: var(--eps-primary-dark);
        transform: translateY(-1px);
    }

    .eps-btn-light {
        color: var(--eps-text);
        background: var(--eps-white);
        border-color: var(--eps-border);
    }

    .eps-btn-light:hover {
        border-color: #b9cbd1;
        background: #f8fafb;
    }

    .eps-btn-outline {
        color: var(--eps-primary);
        background: var(--eps-white);
        border-color: #b9cbd1;
    }

    .eps-btn-outline:hover {
        color: var(--eps-white);
        background: var(--eps-primary);
        border-color: var(--eps-primary);
    }

    /* ================================================================
       ALERTS
    ================================================================= */

    .eps-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 12px 14px;
        margin-bottom: 16px;
        border-radius: 9px;
        border: 1px solid;
        font-size: 14px;
    }

    .eps-alert-icon {
        display: grid;
        place-items: center;
        flex: 0 0 22px;
    }

    .eps-alert-icon svg {
        width: 20px;
        height: 20px;
    }

    .eps-alert-success {
        color: #145c3b;
        background: var(--eps-success-bg);
        border-color: #bfe5d0;
    }

    .eps-alert-error {
        color: #8f1d15;
        background: var(--eps-danger-bg);
        border-color: #f1c4bf;
    }

    .eps-alert-info {
        color: #155d70;
        background: var(--eps-info-bg);
        border-color: #c3e0e8;
    }

    .eps-error-list {
        margin: 6px 0 0;
        padding-left: 18px;
    }

    .eps-error-list li + li {
        margin-top: 3px;
    }

    /* ================================================================
       STATISTICS
    ================================================================= */

    .eps-stats {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 11px;
        margin-bottom: 16px;
    }

    .eps-stat-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
        padding: 14px;
        background: var(--eps-white);
        border: 1px solid var(--eps-border);
        border-radius: 10px;
        box-shadow: var(--eps-shadow);
        overflow: hidden;
    }

    .eps-stat-card::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: var(--eps-primary);
    }

    .eps-stat-current::after {
        background: #198754;
    }

    .eps-stat-upcoming::after {
        background: #2f80a0;
    }

    .eps-stat-expired::after {
        background: #c94c3b;
    }

    .eps-stat-inactive::after {
        background: #8a969b;
    }

    .eps-stat-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: grid;
        place-items: center;
        color: var(--eps-primary);
        background: var(--eps-primary-soft);
        border-radius: 9px;
    }

    .eps-stat-icon svg {
        width: 20px;
        height: 20px;
    }

    .eps-stat-content {
        min-width: 0;
    }

    .eps-stat-label {
        display: block;
        color: var(--eps-muted);
        font-size: 12px;
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .eps-stat-content strong {
        display: block;
        font-size: 20px;
        line-height: 1.1;
        color: var(--eps-text);
    }

    /* ================================================================
       CARDS
    ================================================================= */

    .eps-card {
        position: relative;
        background: var(--eps-white);
        border: 1px solid var(--eps-border);
        border-radius: 11px;
        box-shadow: var(--eps-shadow);
        overflow: hidden;
        margin-bottom: 16px;
    }

    .eps-card::after {
        content: "";
        position: absolute;
        left: 10px;
        right: 10px;
        bottom: -4px;
        height: 7px;
        background: var(--eps-primary);
        border-radius: 0 0 7px 7px;
        opacity: .13;
    }

    /* ================================================================
       FILTERS
    ================================================================= */

    .eps-filter-card {
        padding: 17px;
    }

    .eps-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 14px;
    }

    .eps-section-kicker {
        display: block;
        color: var(--eps-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .9px;
        margin-bottom: 3px;
    }

    .eps-card-heading h2,
    .eps-table-header h2 {
        margin: 0;
        font-size: 18px;
        line-height: 1.3;
        font-weight: 720;
    }

    .eps-filter-badge {
        color: var(--eps-primary);
        background: var(--eps-primary-soft);
        border: 1px solid #d1e4ea;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 13px;
        font-weight: 650;
        white-space: nowrap;
    }

    .eps-filter-form {
        display: grid;
        grid-template-columns:
            minmax(240px, 1.5fr)
            repeat(4, minmax(145px, 1fr))
            auto;
        align-items: end;
        gap: 10px;
    }

    .eps-field label {
        display: block;
        margin-bottom: 6px;
        color: #415158;
        font-size: 13px;
        font-weight: 650;
    }

    .eps-field input,
    .eps-field select {
        width: 100%;
        min-height: 40px;
        padding: 8px 11px;
        color: var(--eps-text);
        background: var(--eps-white);
        border: 1px solid #cbd9de;
        border-radius: 7px;
        outline: none;
        font-size: 14px;
        transition:
            border-color .15s ease,
            box-shadow .15s ease;
    }

    .eps-field input:focus,
    .eps-field select:focus {
        border-color: var(--eps-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
    }

    .eps-input-icon {
        position: relative;
    }

    .eps-input-icon svg {
        position: absolute;
        left: 11px;
        top: 50%;
        width: 17px;
        height: 17px;
        color: var(--eps-muted);
        transform: translateY(-50%);
        pointer-events: none;
    }

    .eps-input-icon input {
        padding-left: 36px;
    }

    .eps-filter-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    /* ================================================================
       TABLE
    ================================================================= */

    .eps-table-card {
        padding-bottom: 8px;
    }

    .eps-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px;
        border-bottom: 1px solid var(--eps-border);
    }

    .eps-table-header p {
        margin: 4px 0 0;
        color: var(--eps-muted);
        font-size: 13px;
    }

    .eps-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .eps-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
    }

    .eps-table th {
        padding: 11px 14px;
        color: #536269;
        background: #f7f9fa;
        border-bottom: 1px solid var(--eps-border);
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .eps-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #edf1f2;
        vertical-align: middle;
        font-size: 14px;
    }

    .eps-table tbody tr {
        transition: background .12s ease;
    }

    .eps-table tbody tr:hover {
        background: #fbfcfc;
    }

    .eps-table tbody tr:last-child td {
        border-bottom: 0;
    }

    /* ================================================================
       EMPLOYEE
    ================================================================= */

    .eps-employee {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 190px;
    }

    .eps-avatar {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: grid;
        place-items: center;
        color: var(--eps-primary);
        background: var(--eps-primary-soft);
        border: 1px solid #d3e5ea;
        border-radius: 50%;
        font-size: 14px;
        font-weight: 800;
    }

    .eps-employee-info {
        min-width: 0;
    }

    .eps-employee-name,
    .eps-structure-name {
        display: block;
        color: var(--eps-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .eps-employee-name:hover,
    .eps-structure-name:hover {
        color: var(--eps-primary-dark);
        text-decoration: underline;
    }

    .eps-meta {
        display: block;
        margin-top: 2px;
        color: var(--eps-muted);
        font-size: 12px;
    }

    /* ================================================================
       STRUCTURE
    ================================================================= */

    .eps-structure {
        min-width: 170px;
    }

    .eps-code {
        display: inline-block;
        margin-top: 4px;
        padding: 2px 7px;
        color: #536269;
        background: #f1f4f5;
        border: 1px solid #e1e7e9;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .3px;
    }

    .eps-muted {
        color: var(--eps-muted);
    }

    /* ================================================================
       SALARY
    ================================================================= */

    .eps-salary strong {
        display: block;
        color: var(--eps-text);
        white-space: nowrap;
        font-size: 14px;
    }

    .eps-override {
        display: inline-block;
        margin-top: 4px;
        padding: 2px 6px;
        color: #755400;
        background: #fff5d6;
        border: 1px solid #ead69b;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    /* ================================================================
       PERIOD
    ================================================================= */

    .eps-period {
        min-width: 150px;
    }

    .eps-period-row {
        display: flex;
        align-items: baseline;
        gap: 7px;
        line-height: 1.45;
    }

    .eps-period-row + .eps-period-row {
        margin-top: 2px;
    }

    .eps-period-label {
        width: 29px;
        flex: 0 0 29px;
        color: var(--eps-muted);
        font-size: 11px;
        text-transform: uppercase;
    }

    .eps-period-row strong {
        color: var(--eps-text);
        font-size: 13px;
        font-weight: 650;
    }

    /* ================================================================
       STATUS
    ================================================================= */

    .eps-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 20px;
        border: 1px solid;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .eps-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .eps-status-current,
    .eps-status-active {
        color: #176b45;
        background: var(--eps-success-bg);
        border-color: #bfe4cf;
    }

    .eps-status-upcoming {
        color: #17647a;
        background: var(--eps-info-bg);
        border-color: #c4e1e9;
    }

    .eps-status-expired {
        color: #9b3429;
        background: var(--eps-danger-bg);
        border-color: #edc5c0;
    }

    .eps-status-inactive {
        color: #667277;
        background: #f0f3f4;
        border-color: #d9e0e2;
    }

    .eps-status-default {
        color: #56636a;
        background: #f3f5f6;
        border-color: #dfe5e7;
    }

    /* ================================================================
       ACTIONS
    ================================================================= */

    .eps-actions-heading {
        text-align: right !important;
    }

    .eps-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 5px;
        min-width: 180px;
    }

    .eps-inline-form {
        display: inline-flex;
        margin: 0;
    }

    .eps-action {
        width: 33px;
        height: 33px;
        display: inline-grid;
        place-items: center;
        padding: 0;
        border: 1px solid;
        border-radius: 7px;
        background: var(--eps-white);
        cursor: pointer;
        transition: all .15s ease;
        text-decoration: none;
    }

    .eps-action svg {
        width: 16px;
        height: 16px;
    }

    .eps-action-view {
        color: var(--eps-primary);
        border-color: #cbdde2;
    }

    .eps-action-view:hover {
        color: var(--eps-white);
        background: var(--eps-primary);
        border-color: var(--eps-primary);
    }

    .eps-action-edit {
        color: #4b6570;
        border-color: #d2dde0;
    }

    .eps-action-edit:hover {
        color: var(--eps-white);
        background: #4b6570;
        border-color: #4b6570;
    }

    .eps-action-history {
        color: #16677d;
        border-color: #c4dfe7;
    }

    .eps-action-history:hover {
        color: var(--eps-white);
        background: #16677d;
        border-color: #16677d;
    }

    .eps-action-warning {
        color: var(--eps-warning);
        border-color: #ead69d;
    }

    .eps-action-warning:hover {
        color: var(--eps-white);
        background: var(--eps-warning);
        border-color: var(--eps-warning);
    }

    .eps-action-success {
        color: var(--eps-success);
        border-color: #bfe4cf;
    }

    .eps-action-success:hover {
        color: var(--eps-white);
        background: var(--eps-success);
        border-color: var(--eps-success);
    }

    .eps-action-delete {
        color: var(--eps-danger);
        border-color: #eccbc7;
    }

    .eps-action-delete:hover {
        color: var(--eps-white);
        background: var(--eps-danger);
        border-color: var(--eps-danger);
    }

    /* ================================================================
       PAGINATION
    ================================================================= */

    .eps-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 17px 8px;
    }

    .eps-pagination-info {
        color: var(--eps-muted);
        font-size: 13px;
    }

    .eps-pagination-info strong {
        color: var(--eps-text);
    }

    .eps-pagination-links {
        min-width: 0;
    }

    .eps-pagination-links nav {
        display: flex;
    }

    .eps-pagination-links svg {
        width: 16px;
        height: 16px;
    }

    /* ================================================================
       EMPTY STATE
    ================================================================= */

    .eps-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 330px;
        padding: 40px 20px;
        text-align: center;
    }

    .eps-empty-icon {
        width: 66px;
        height: 66px;
        display: grid;
        place-items: center;
        margin-bottom: 14px;
        color: var(--eps-primary);
        background: var(--eps-primary-soft);
        border: 1px solid #d4e5ea;
        border-radius: 50%;
    }

    .eps-empty-icon svg {
        width: 31px;
        height: 31px;
    }

    .eps-empty h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 720;
    }

    .eps-empty p {
        max-width: 540px;
        margin: 7px 0 17px;
        color: var(--eps-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    /* ================================================================
       RESPONSIVE
    ================================================================= */

    @media (max-width: 1450px) {

        .eps-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .eps-filter-form {
            grid-template-columns: repeat(3, minmax(180px, 1fr));
        }

        .eps-search-field {
            grid-column: span 2;
        }

    }

    @media (max-width: 900px) {

        .eps-page {
            padding: 10px 12px 24px;
        }

        .eps-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .eps-header-actions {
            width: 100%;
        }

        .eps-header-actions .eps-btn {
            width: 100%;
        }

        .eps-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .eps-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .eps-search-field {
            grid-column: span 2;
        }

        .eps-filter-actions {
            grid-column: span 2;
        }

    }

    @media (max-width: 600px) {

        .eps-title-row {
            align-items: flex-start;
        }

        .eps-title-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .eps-title-row h1 {
            font-size: 21px;
        }

        .eps-stats {
            grid-template-columns: 1fr;
        }

        .eps-filter-form {
            grid-template-columns: 1fr;
        }

        .eps-search-field,
        .eps-filter-actions {
            grid-column: auto;
        }

        .eps-filter-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .eps-filter-actions .eps-btn {
            width: 100%;
        }

        .eps-table-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .eps-pagination {
            align-items: flex-start;
            flex-direction: column;
        }

    }

</style>

</x-app-layout>
