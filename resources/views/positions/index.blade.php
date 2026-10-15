<x-app-layout title="Positions" pageTitle="Positions">

    <div class="kp-positions-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-eyebrow">HUMAN RESOURCES</div>

                <h1>Positions</h1>

                <p>
                    Define job positions, employment categories, salary ranges
                    and organizational assignments for your workforce.
                </p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('positions.create') }}" class="kp-btn kp-btn-primary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>

                    <span>Add Position</span>
                </a>
            </div>
        </div>


        {{-- ================================================================
             FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>

                <div>
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </div>

                <div>
                    <strong>Action Required</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 9v4M12 17h.01"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>

                <div>
                    <strong>Please review the following:</strong>

                    <ul>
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
        <div class="kp-stat-grid">

            <div class="kp-stat-card">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="15" rx="2"/>
                        <path d="M8 5V3h8v2M8 10h8M8 14h5"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Total Positions</span>
                    <strong>{{ number_format($totalPositions ?? $positions->total()) }}</strong>
                    <small>All defined positions</small>
                </div>
            </div>


            <div class="kp-stat-card kp-stat-active">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Active Positions</span>
                    <strong>{{ number_format($activePositions ?? 0) }}</strong>
                    <small>Available for workforce assignment</small>
                </div>
            </div>


            <div class="kp-stat-card kp-stat-inactive">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Inactive Positions</span>
                    <strong>{{ number_format($inactivePositions ?? 0) }}</strong>
                    <small>Currently unavailable</small>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4M8 10h.01M12 10h.01M16 10h.01"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Companies</span>
                    <strong>{{ number_format($companyCount ?? 0) }}</strong>
                    <small>Companies with positions</small>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16"/>
                        <path d="M8 7h8M8 11h8M8 15h5"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Departments</span>
                    <strong>{{ number_format($departmentCount ?? 0) }}</strong>
                    <small>Departments using positions</small>
                </div>
            </div>

        </div>


        {{-- ================================================================
             FILTERS
        ================================================================= --}}
        <div class="kp-filter-card">

            <div class="kp-filter-header">
                <div>
                    <div class="kp-section-label">POSITION DIRECTORY</div>

                    <h2>Search &amp; Filter Positions</h2>

                    <p>
                        Narrow the directory by company, department,
                        employment category or status.
                    </p>
                </div>

                @if(request()->hasAny([
                    'search',
                    'company_id',
                    'department_id',
                    'employment_category',
                    'status'
                ]))
                    <a href="{{ route('positions.index') }}" class="kp-clear-link">
                        Clear filters
                    </a>
                @endif
            </div>


            <form method="GET" action="{{ route('positions.index') }}">

                <div class="kp-filter-grid">

                    <div class="kp-field kp-search-field">
                        <label for="search">Search</label>

                        <div class="kp-input-wrap">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                            </svg>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search title, code or job level..."
                            >
                        </div>
                    </div>


                    <div class="kp-field">
                        <label for="company_id">Company</label>

                        <select id="company_id" name="company_id">
                            <option value="">All companies</option>

                            @foreach($companies as $company)
                                <option
                                    value="{{ $company->id }}"
                                    @selected((string) request('company_id') === (string) $company->id)
                                >
                                    {{ $company->trading_name ?: $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="kp-field">
                        <label for="department_id">Department</label>

                        <select id="department_id" name="department_id">
                            <option value="">All departments</option>

                            @foreach($departments as $department)
                                <option
                                    value="{{ $department->id }}"
                                    data-company="{{ $department->company_id }}"
                                    @selected((string) request('department_id') === (string) $department->id)
                                >
                                    {{ $department->name }}
                                    @if($department->code)
                                        — {{ strtoupper($department->code) }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="kp-field">
                        <label for="employment_category">Employment Category</label>

                        <select
                            id="employment_category"
                            name="employment_category"
                        >
                            <option value="">All categories</option>

                            <option value="permanent"
                                @selected(request('employment_category') === 'permanent')>
                                Permanent
                            </option>

                            <option value="contract"
                                @selected(request('employment_category') === 'contract')>
                                Contract
                            </option>

                            <option value="temporary"
                                @selected(request('employment_category') === 'temporary')>
                                Temporary
                            </option>

                            <option value="casual"
                                @selected(request('employment_category') === 'casual')>
                                Casual
                            </option>

                            <option value="intern"
                                @selected(request('employment_category') === 'intern')>
                                Intern
                            </option>

                            <option value="part_time"
                                @selected(request('employment_category') === 'part_time')>
                                Part-time
                            </option>
                        </select>
                    </div>


                    <div class="kp-field">
                        <label for="status">Status</label>

                        <select id="status" name="status">
                            <option value="">All statuses</option>

                            <option value="active"
                                @selected(request('status') === 'active')>
                                Active
                            </option>

                            <option value="inactive"
                                @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>


                    <div class="kp-filter-submit">
                        <button type="submit" class="kp-btn kp-btn-primary">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                            </svg>

                            <span>Apply Filters</span>
                        </button>
                    </div>

                </div>

            </form>
        </div>


        {{-- ================================================================
             DIRECTORY
        ================================================================= --}}
        <div class="kp-directory-card">

            <div class="kp-directory-header">

                <div>
                    <div class="kp-section-label">HUMAN RESOURCES</div>

                    <h2>Position Directory</h2>

                    <p>
                        Manage organizational positions and their employment
                        and salary reference details.
                    </p>
                </div>

                <div class="kp-result-count">
                    {{ number_format($positions->total()) }}
                    {{ Str::plural('position', $positions->total()) }}
                </div>

            </div>


            @if($positions->count())

                <div class="kp-table-wrap">

                    <table class="kp-table">

                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Code</th>
                                <th>Company</th>
                                <th>Department</th>
                                <th>Job Level</th>
                                <th>Employment Type</th>
                                <th>Salary Range</th>
                                <th>Status</th>
                                <th class="kp-actions-heading">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($positions as $position)

                                <tr>

                                    <td>
                                        <div class="kp-position-cell">

                                            <div class="kp-position-icon">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <rect x="3" y="5" width="18" height="15" rx="2"/>
                                                    <path d="M8 5V3h8v2M8 10h8M8 14h5"/>
                                                </svg>
                                            </div>

                                            <div class="kp-position-info">
                                                <a
                                                    href="{{ route('positions.show', $position) }}"
                                                    class="kp-primary-link"
                                                >
                                                    {{ $position->title }}
                                                </a>

                                                @if($position->description)
                                                    <span>
                                                        {{ \Illuminate\Support\Str::limit($position->description, 75) }}
                                                    </span>
                                                @else
                                                    <span>No description provided</span>
                                                @endif
                                            </div>

                                        </div>
                                    </td>


                                    <td>
                                        <span class="kp-code">
                                            {{ $position->formatted_code }}
                                        </span>
                                    </td>


                                    <td>
                                        <div class="kp-company-cell">

                                            <strong>
                                                {{ $position->company?->display_name
                                                    ?? $position->company?->trading_name
                                                    ?? $position->company?->name
                                                    ?? 'No company assigned' }}
                                            </strong>

                                            @if($position->company?->trading_name && $position->company?->name)
                                                <span>
                                                    {{ $position->company->name }}
                                                </span>
                                            @endif

                                        </div>
                                    </td>


                                    <td>
                                        @if($position->department)

                                            <div class="kp-department-cell">

                                                <strong>
                                                    {{ $position->department->name }}
                                                </strong>

                                                @if($position->department->code)
                                                    <span>
                                                        {{ strtoupper($position->department->code) }}
                                                    </span>
                                                @endif

                                            </div>

                                        @else

                                            <span class="kp-muted">
                                                Not assigned
                                            </span>

                                        @endif
                                    </td>


                                    <td>
                                        @if($position->job_level)
                                            <span class="kp-level-badge">
                                                {{ $position->job_level }}
                                            </span>
                                        @else
                                            <span class="kp-muted">Not specified</span>
                                        @endif
                                    </td>


                                    <td>
                                        <span class="kp-category-badge">
                                            {{ $position->employment_category_label }}
                                        </span>
                                    </td>


                                    <td>
                                        <div class="kp-salary-cell">

                                            @if($position->hasSalaryRange())
                                                <strong>
                                                    {{ $position->salary_range }}
                                                </strong>

                                                <span>Reference range</span>
                                            @else
                                                <span class="kp-muted">
                                                    Not specified
                                                </span>
                                            @endif

                                        </div>
                                    </td>


                                    <td>
                                        @if($position->isActive())

                                            <span class="kp-status kp-status-active">
                                                <span class="kp-status-dot"></span>
                                                Active
                                            </span>

                                        @else

                                            <span class="kp-status kp-status-inactive">
                                                <span class="kp-status-dot"></span>
                                                Inactive
                                            </span>

                                        @endif
                                    </td>


                                    <td>

                                        <div class="kp-actions">

                                            <a
                                                href="{{ route('positions.show', $position) }}"
                                                class="kp-action kp-action-view"
                                                title="View Position"
                                                aria-label="View {{ $position->title }}"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                                    <circle cx="12" cy="12" r="2.5"/>
                                                </svg>
                                            </a>


                                            <a
                                                href="{{ route('positions.edit', $position) }}"
                                                class="kp-action kp-action-edit"
                                                title="Edit Position"
                                                aria-label="Edit {{ $position->title }}"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                                </svg>
                                            </a>


                                            @if($position->isInactive())

                                                <form
                                                    method="POST"
                                                    action="{{ route('positions.destroy', $position) }}"
                                                    onsubmit="return confirm('Are you sure you want to remove this inactive position? This action will move the position to the deleted records.');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="kp-action kp-action-delete"
                                                        title="Delete Position"
                                                        aria-label="Delete {{ $position->title }}"
                                                    >
                                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                                            <path d="M3 6h18"/>
                                                            <path d="M8 6V4h8v2M19 6l-1 14H6L5 6"/>
                                                            <path d="M10 11v5M14 11v5"/>
                                                        </svg>
                                                    </button>
                                                </form>

                                            @else

                                                <span
                                                    class="kp-action kp-action-disabled"
                                                    title="Deactivate the position before deleting"
                                                    aria-label="Delete unavailable"
                                                >
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M3 6h18"/>
                                                        <path d="M8 6V4h8v2M19 6l-1 14H6L5 6"/>
                                                        <path d="M10 11v5M14 11v5"/>
                                                    </svg>
                                                </span>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                @if($positions->hasPages())

                    <div class="kp-pagination">

                        <div class="kp-pagination-summary">
                            Showing
                            <strong>{{ $positions->firstItem() }}</strong>
                            to
                            <strong>{{ $positions->lastItem() }}</strong>
                            of
                            <strong>{{ $positions->total() }}</strong>
                            positions
                        </div>

                        <div>
                            {{ $positions->links() }}
                        </div>

                    </div>

                @endif

            @else

                <div class="kp-empty-state">

                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="15" rx="2"/>
                            <path d="M8 5V3h8v2M8 10h8M8 14h5"/>
                        </svg>
                    </div>

                    <h3>
                        @if(request()->hasAny([
                            'search',
                            'company_id',
                            'department_id',
                            'employment_category',
                            'status'
                        ]))
                            No positions match your filters
                        @else
                            No positions have been created yet
                        @endif
                    </h3>

                    <p>
                        @if(request()->hasAny([
                            'search',
                            'company_id',
                            'department_id',
                            'employment_category',
                            'status'
                        ]))
                            Try adjusting your search criteria or clear the
                            filters to view all positions.
                        @else
                            Create your first position to start building the
                            organization's workforce structure.
                        @endif
                    </p>

                    <div class="kp-empty-actions">

                        @if(request()->hasAny([
                            'search',
                            'company_id',
                            'department_id',
                            'employment_category',
                            'status'
                        ]))
                            <a
                                href="{{ route('positions.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Clear Filters
                            </a>
                        @endif

                        <a
                            href="{{ route('positions.create') }}"
                            class="kp-btn kp-btn-primary"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>

                            <span>Add Position</span>
                        </a>

                    </div>

                </div>

            @endif

        </div>


        {{-- ================================================================
             INFORMATION PANEL
        ================================================================= --}}
        <div class="kp-info-panel">

            <div class="kp-info-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 10v6M12 7h.01"/>
                </svg>
            </div>

            <div>
                <strong>Position &amp; Payroll Integration</strong>

                <p>
                    Positions define the organization's job structure and may
                    include a reference salary range. Actual employee salaries
                    will be managed through the Salary Structures module,
                    allowing the payroll engine to calculate earnings,
                    deductions and statutory obligations accurately.
                </p>
            </div>

        </div>

    </div>


    {{-- ================================================================
         PAGE STYLES
    ================================================================= --}}
    <style>
        .kp-positions-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: #18313b;
            font-size: 16px;
        }

        .kp-positions-page *,
        .kp-positions-page *::before,
        .kp-positions-page *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 20px;
        }

        .kp-eyebrow,
        .kp-section-label {
            color: #0d4154;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .kp-page-header h1 {
            margin: 4px 0 5px;
            color: #102f3a;
            font-size: 30px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-page-header p {
            max-width: 800px;
            margin: 0;
            color: #687b84;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .kp-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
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
            width: 18px;
            height: 18px;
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
            border-color: #0d4154;
            background: #f5f9fa;
        }


        /* Alerts */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
            padding: 14px 16px;
            border: 1px solid;
            border-radius: 9px;
            font-size: 16px;
        }

        .kp-alert-success {
            color: #175f42;
            background: #effaf5;
            border-color: #bce8d2;
        }

        .kp-alert-error {
            color: #8b2930;
            background: #fff3f3;
            border-color: #f0c4c7;
        }

        .kp-alert-icon {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .kp-alert-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-alert strong {
            display: block;
            margin-bottom: 3px;
            font-size: 16px;
        }

        .kp-alert span,
        .kp-alert li {
            font-size: 16px;
        }

        .kp-alert ul {
            margin: 5px 0 0 18px;
            padding: 0;
        }


        /* Statistics */

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .kp-stat-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 17px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #dce7eb;
            border-radius: 10px;
            box-shadow:
                0 4px 0 rgba(13, 65, 84, .045),
                0 9px 24px rgba(19, 53, 64, .055);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #0d4154;
        }

        .kp-stat-active::before {
            background: #20845f;
        }

        .kp-stat-inactive::before {
            background: #a95b61;
        }

        .kp-stat-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #edf5f7;
            border-radius: 9px;
        }

        .kp-stat-active .kp-stat-icon {
            color: #20845f;
            background: #edf8f3;
        }

        .kp-stat-inactive .kp-stat-icon {
            color: #a95b61;
            background: #fbf0f1;
        }

        .kp-stat-icon svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-stat-content {
            min-width: 0;
        }

        .kp-stat-content span {
            display: block;
            margin-bottom: 2px;
            color: #71838b;
            font-size: 15px;
            font-weight: 600;
        }

        .kp-stat-content strong {
            display: block;
            color: #173640;
            font-size: 25px;
            line-height: 1.1;
            font-weight: 800;
        }

        .kp-stat-content small {
            display: block;
            margin-top: 3px;
            color: #8b9aa0;
            font-size: 14px;
        }


        /* Filter / Directory cards */

        .kp-filter-card,
        .kp-directory-card {
            position: relative;
            background: #fff;
            border: 1px solid #dce7eb;
            border-radius: 11px;
            box-shadow:
                0 4px 0 rgba(13, 65, 84, .045),
                0 10px 28px rgba(19, 53, 64, .055);
        }

        .kp-filter-card {
            margin-bottom: 18px;
            padding: 19px;
        }

        .kp-filter-card::before,
        .kp-directory-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 18px;
            right: 18px;
            height: 3px;
            background: #0d4154;
            border-radius: 0 0 4px 4px;
        }

        .kp-filter-header,
        .kp-directory-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 15px;
        }

        .kp-filter-header h2,
        .kp-directory-header h2 {
            margin: 3px 0 3px;
            color: #183640;
            font-size: 20px;
            font-weight: 800;
        }

        .kp-filter-header p,
        .kp-directory-header p {
            margin: 0;
            color: #74858c;
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-clear-link {
            color: #0d4154;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .kp-clear-link:hover {
            text-decoration: underline;
        }


        /* Filters */

        .kp-filter-grid {
            display: grid;
            grid-template-columns:
                minmax(220px, 1.5fr)
                repeat(4, minmax(150px, 1fr))
                auto;
            gap: 11px;
            align-items: end;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #405861;
            font-size: 16px;
            font-weight: 700;
        }

        .kp-field input,
        .kp-field select {
            width: 100%;
            height: 44px;
            padding: 8px 11px;
            color: #203e48;
            background: #fff;
            border: 1px solid #ccdbe0;
            border-radius: 7px;
            outline: none;
            font: inherit;
            font-size: 16px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kp-field input:focus,
        .kp-field select:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input-wrap {
            position: relative;
        }

        .kp-input-wrap svg {
            position: absolute;
            top: 50%;
            left: 11px;
            width: 18px;
            height: 18px;
            color: #809198;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .kp-input-wrap input {
            padding-left: 38px;
        }

        .kp-filter-submit {
            display: flex;
        }

        .kp-filter-submit .kp-btn {
            width: 100%;
        }


        /* Directory */

        .kp-directory-card {
            overflow: hidden;
        }

        .kp-directory-header {
            margin: 0;
            padding: 20px 20px 17px;
            border-bottom: 1px solid #e6edef;
        }

        .kp-result-count {
            flex-shrink: 0;
            padding: 8px 11px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d6e5e9;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 1250px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 13px;
            color: #587079;
            background: #f6f9fa;
            border-bottom: 1px solid #dce7eb;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .045em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 14px 13px;
            color: #294650;
            border-bottom: 1px solid #e8eef0;
            vertical-align: middle;
            font-size: 16px;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-table tbody tr {
            transition: background .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #fbfdfe;
        }


        /* Position cell */

        .kp-position-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 230px;
        }

        .kp-position-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d8e6ea;
            border-radius: 8px;
        }

        .kp-position-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-position-info {
            min-width: 0;
        }

        .kp-primary-link {
            display: block;
            overflow: hidden;
            color: #163d4a;
            font-size: 16px;
            font-weight: 800;
            text-decoration: none;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-primary-link:hover {
            color: #0d4154;
            text-decoration: underline;
        }

        .kp-position-info span {
            display: block;
            max-width: 270px;
            margin-top: 3px;
            overflow: hidden;
            color: #809097;
            font-size: 14px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-code {
            display: inline-flex;
            padding: 6px 8px;
            color: #0d4154;
            background: #f0f6f8;
            border: 1px solid #d8e6ea;
            border-radius: 5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .02em;
            white-space: nowrap;
        }


        /* Company / Department */

        .kp-company-cell strong,
        .kp-department-cell strong {
            display: block;
            color: #294650;
            font-size: 16px;
            font-weight: 750;
        }

        .kp-company-cell span,
        .kp-department-cell span {
            display: block;
            margin-top: 3px;
            color: #8a999f;
            font-size: 14px;
        }

        .kp-muted {
            color: #89979d;
            font-size: 15px;
        }


        /* Badges */

        .kp-level-badge,
        .kp-category-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 9px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-level-badge {
            color: #355b69;
            background: #f0f5f7;
            border: 1px solid #d9e5e9;
        }

        .kp-category-badge {
            color: #4b5e66;
            background: #f5f7f8;
            border: 1px solid #e0e7e9;
        }


        /* Salary */

        .kp-salary-cell strong {
            display: block;
            color: #284852;
            font-size: 15px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-salary-cell span {
            display: block;
            margin-top: 3px;
            color: #8a999f;
            font-size: 14px;
        }


        /* Status */

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-status-dot {
            width: 8px;
            height: 8px;
            display: inline-block;
            border-radius: 50%;
        }

        .kp-status-active {
            color: #176344;
            background: #edf8f3;
            border: 1px solid #c9e8d9;
        }

        .kp-status-active .kp-status-dot {
            background: #20845f;
        }

        .kp-status-inactive {
            color: #88434a;
            background: #fbf1f2;
            border: 1px solid #eed2d5;
        }

        .kp-status-inactive .kp-status-dot {
            background: #a95b61;
        }


        /* Actions */

        .kp-actions-heading {
            text-align: right !important;
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }

        .kp-actions form {
            margin: 0;
        }

        .kp-action {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 1px solid #d9e4e8;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition: .16s ease;
        }

        .kp-action svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-action-view {
            color: #0d4154;
            background: #f2f7f8;
        }

        .kp-action-view:hover {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
        }

        .kp-action-edit {
            color: #536d76;
            background: #f7f9fa;
        }

        .kp-action-edit:hover {
            color: #fff;
            background: #536d76;
            border-color: #536d76;
        }

        .kp-action-delete {
            color: #9a4d54;
            background: #fff7f7;
        }

        .kp-action-delete:hover {
            color: #fff;
            background: #9a4d54;
            border-color: #9a4d54;
        }

        .kp-action-disabled {
            color: #b4c0c4;
            background: #f7f9fa;
            border-color: #e7edef;
            cursor: not-allowed;
        }


        /* Empty State */

        .kp-empty-state {
            padding: 55px 25px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d7e6ea;
            border-radius: 12px;
        }

        .kp-empty-icon svg {
            width: 29px;
            height: 29px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-empty-state h3 {
            margin: 0 0 7px;
            color: #24434d;
            font-size: 20px;
            font-weight: 800;
        }

        .kp-empty-state p {
            max-width: 540px;
            margin: 0 auto 18px;
            color: #788990;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-empty-actions {
            display: flex;
            justify-content: center;
            gap: 9px;
            flex-wrap: wrap;
        }


        /* Pagination */

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 18px;
            border-top: 1px solid #e6edef;
        }

        .kp-pagination-summary {
            color: #71838b;
            font-size: 15px;
        }

        .kp-pagination-summary strong {
            color: #3c5963;
        }


        /* Information */

        .kp-info-panel {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-top: 18px;
            padding: 16px 17px;
            background: #f2f7f8;
            border: 1px solid #d6e4e8;
            border-left: 4px solid #0d4154;
            border-radius: 9px;
        }

        .kp-info-icon {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #fff;
            border: 1px solid #d7e5e9;
            border-radius: 7px;
        }

        .kp-info-icon svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-info-panel strong {
            display: block;
            margin-bottom: 3px;
            color: #244651;
            font-size: 16px;
        }

        .kp-info-panel p {
            margin: 0;
            color: #667c84;
            font-size: 16px;
            line-height: 1.55;
        }


        /* Responsive */

        @media (max-width: 1450px) {

            .kp-stat-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-search-field {
                grid-column: span 2;
            }

            .kp-filter-submit {
                align-self: end;
            }
        }


        @media (max-width: 900px) {

            .kp-positions-page {
                padding: 8px 10px 30px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-search-field {
                grid-column: span 2;
            }

            .kp-filter-submit {
                grid-column: span 2;
            }
        }


        @media (max-width: 640px) {

            .kp-page-header h1 {
                font-size: 26px;
            }

            .kp-header-actions,
            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-stat-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-search-field,
            .kp-filter-submit {
                grid-column: auto;
            }

            .kp-filter-header,
            .kp-directory-header,
            .kp-pagination {
                flex-direction: column;
                align-items: flex-start;
            }

            .kp-directory-header {
                gap: 10px;
            }

            .kp-result-count {
                align-self: flex-start;
            }

            .kp-info-panel {
                padding: 13px;
            }
        }
    </style>


    {{-- ================================================================
         DEPARTMENT FILTERING
    ================================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const companySelect = document.getElementById('company_id');
            const departmentSelect = document.getElementById('department_id');

            if (!companySelect || !departmentSelect) {
                return;
            }

            const options = Array.from(
                departmentSelect.querySelectorAll('option[data-company]')
            );

            const selectedDepartment = @json(request('department_id'));

            function filterDepartments() {

                const companyId = companySelect.value;

                options.forEach(function (option) {

                    const belongsToCompany =
                        !companyId ||
                        option.dataset.company === companyId;

                    option.hidden = !belongsToCompany;

                    if (!belongsToCompany && option.selected) {
                        option.selected = false;
                        departmentSelect.value = '';
                    }
                });
            }

            filterDepartments();

            if (selectedDepartment) {
                departmentSelect.value = selectedDepartment;
            }

            companySelect.addEventListener('change', function () {
                filterDepartments();
            });

        });
    </script>

</x-app-layout>