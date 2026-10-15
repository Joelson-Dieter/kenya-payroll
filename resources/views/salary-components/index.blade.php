<x-app-layout title="Salary Components">

    <div class="kp-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <span>Payroll</span>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Salary Components</span>
                </div>

                <h1 class="kp-page-title">Salary Components</h1>

                <p class="kp-page-subtitle">
                    Configure earnings, deductions, employer contributions and
                    statutory payroll components.
                </p>
            </div>

            <div class="kp-page-actions">
                <a
                    href="{{ route('salary-components.create') }}"
                    class="kp-btn kp-btn-primary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 5v14M5 12h14"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        />
                    </svg>

                    <span>New Component</span>
                </a>
            </div>
        </div>


        {{-- ================================================================
             FLASH MESSAGES
        ================================================================= --}}
        @if (session('success'))
            <div class="kp-alert kp-alert-success">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M20 6 9 17l-5-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-alert-content">
                    {{ session('success') }}
                </div>

                <button
                    type="button"
                    class="kp-alert-close"
                    onclick="this.parentElement.remove()"
                    aria-label="Close"
                >
                    ×
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="kp-alert kp-alert-danger">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 9v4M12 17h.01M10.3 3.7 2.4 17a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3l-7.9-13.3a2 2 0 0 0-3.4 0Z"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-alert-content">
                    {{ session('error') }}
                </div>

                <button
                    type="button"
                    class="kp-alert-close"
                    onclick="this.parentElement.remove()"
                    aria-label="Close"
                >
                    ×
                </button>
            </div>
        @endif


        {{-- ================================================================
             STATISTICS
        ================================================================= --}}
        <div class="kp-stat-grid">

            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M4 6h16M4 12h16M4 18h16"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Total Components</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['total'] ?? 0) }}
                    </div>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon kp-stat-icon-success">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M20 6 9 17l-5-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Active</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['active'] ?? 0) }}
                    </div>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon kp-stat-icon-warning">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 8v4l2.5 2.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Inactive</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['inactive'] ?? 0) }}
                    </div>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon kp-stat-icon-earning">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Earnings</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['earnings'] ?? 0) }}
                    </div>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon kp-stat-icon-danger">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M6 8h12M8 8V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M9 12v5M15 12v5M5 8l1 12h12l1-12"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Deductions</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['deductions'] ?? 0) }}
                    </div>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon kp-stat-icon-employer">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M4 21h16M6 21V7h12v14M9 10h1M14 10h1M9 14h1M14 14h1M9 18h1M14 18h1"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Employer Contributions</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['employer'] ?? 0) }}
                    </div>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon kp-stat-icon-statutory">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M12 3 4 7v2h16V7l-8-4ZM5 21h14M7 9v9M12 9v9M17 9v9M3 21h18"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Statutory</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['statutory'] ?? 0) }}
                    </div>
                </div>
            </div>


            <div class="kp-stat-card">
                <div class="kp-stat-accent"></div>

                <div class="kp-stat-icon kp-stat-icon-taxable">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M7 3h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2ZM8 7h8M8 11h8M8 15h5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <div class="kp-stat-label">Taxable</div>
                    <div class="kp-stat-value">
                        {{ number_format($stats['taxable'] ?? 0) }}
                    </div>
                </div>
            </div>

        </div>


        {{-- ================================================================
             FILTERS
        ================================================================= --}}
        <div class="kp-card kp-filter-card">

            <div class="kp-card-heading">
                <div>
                    <div class="kp-card-title">Component Directory</div>
                    <div class="kp-card-description">
                        Search and filter configured payroll components.
                    </div>
                </div>

                @if (request()->hasAny([
                    'search',
                    'type',
                    'calculation_type',
                    'status',
                    'statutory',
                    'taxable',
                    'pensionable',
                    'recurring',
                ]))
                    <a
                        href="{{ route('salary-components.index') }}"
                        class="kp-btn kp-btn-light kp-btn-sm"
                    >
                        Clear Filters
                    </a>
                @endif
            </div>

            <form
                method="GET"
                action="{{ route('salary-components.index') }}"
                class="kp-filter-form"
            >

                <div class="kp-field">
                    <label for="search">Search</label>

                    <div class="kp-input-icon-wrap">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle
                                cx="11"
                                cy="11"
                                r="7"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            />
                            <path
                                d="m20 20-4-4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            />
                        </svg>

                        <input
                            id="search"
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Name, code or description..."
                        >
                    </div>
                </div>


                <div class="kp-field">
                    <label for="type">Type</label>

                    <select id="type" name="type">
                        <option value="">All Types</option>
                        <option
                            value="earning"
                            @selected(request('type') === 'earning')
                        >
                            Earning
                        </option>
                        <option
                            value="deduction"
                            @selected(request('type') === 'deduction')
                        >
                            Deduction
                        </option>
                        <option
                            value="employer"
                            @selected(request('type') === 'employer')
                        >
                            Employer Contribution
                        </option>
                    </select>
                </div>


                <div class="kp-field">
                    <label for="calculation_type">Calculation</label>

                    <select
                        id="calculation_type"
                        name="calculation_type"
                    >
                        <option value="">All Calculations</option>

                        <option
                            value="fixed"
                            @selected(request('calculation_type') === 'fixed')
                        >
                            Fixed Amount
                        </option>

                        <option
                            value="percentage"
                            @selected(request('calculation_type') === 'percentage')
                        >
                            Percentage
                        </option>

                        <option
                            value="percentage_of_basic"
                            @selected(request('calculation_type') === 'percentage_of_basic')
                        >
                            Percentage of Basic
                        </option>
                    </select>
                </div>


                <div class="kp-field">
                    <label for="status">Status</label>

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


                <div class="kp-field">
                    <label for="statutory">Statutory</label>

                    <select id="statutory" name="statutory">
                        <option value="">All</option>

                        <option
                            value="1"
                            @selected(request('statutory') === '1')
                        >
                            Yes
                        </option>

                        <option
                            value="0"
                            @selected(request('statutory') === '0')
                        >
                            No
                        </option>
                    </select>
                </div>


                <div class="kp-field">
                    <label for="taxable">Taxable</label>

                    <select id="taxable" name="taxable">
                        <option value="">All</option>

                        <option
                            value="1"
                            @selected(request('taxable') === '1')
                        >
                            Yes
                        </option>

                        <option
                            value="0"
                            @selected(request('taxable') === '0')
                        >
                            No
                        </option>
                    </select>
                </div>


                <div class="kp-field">
                    <label for="pensionable">Pensionable</label>

                    <select id="pensionable" name="pensionable">
                        <option value="">All</option>

                        <option
                            value="1"
                            @selected(request('pensionable') === '1')
                        >
                            Yes
                        </option>

                        <option
                            value="0"
                            @selected(request('pensionable') === '0')
                        >
                            No
                        </option>
                    </select>
                </div>


                <div class="kp-field">
                    <label for="recurring">Recurring</label>

                    <select id="recurring" name="recurring">
                        <option value="">All</option>

                        <option
                            value="1"
                            @selected(request('recurring') === '1')
                        >
                            Yes
                        </option>

                        <option
                            value="0"
                            @selected(request('recurring') === '0')
                        >
                            No
                        </option>
                    </select>
                </div>


                <div class="kp-filter-actions">
                    <button
                        type="submit"
                        class="kp-btn kp-btn-primary"
                    >
                        Apply Filters
                    </button>
                </div>

            </form>
        </div>


        {{-- ================================================================
             COMPONENT TABLE
        ================================================================= --}}
        <div class="kp-card kp-table-card">

            <div class="kp-card-heading kp-table-heading">
                <div>
                    <div class="kp-card-title">Salary Components</div>

                    <div class="kp-card-description">
                        {{ $salaryComponents->total() }}
                        {{ \Illuminate\Support\Str::plural('component', $salaryComponents->total()) }}
                        configured
                    </div>
                </div>
            </div>


            @if ($salaryComponents->count())

                <div class="kp-table-wrap">
                    <table class="kp-table">

                        <thead>
                            <tr>
                                <th>Component</th>
                                <th>Type</th>
                                <th>Calculation</th>
                                <th>Default Value</th>
                                <th>Payroll Flags</th>
                                <th>Structures</th>
                                <th>Status</th>
                                <th class="kp-text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($salaryComponents as $component)

                                @php
                                    $type = $component->type;
                                    $calculationType = $component->calculation_type;
                                @endphp

                                <tr>

                                    {{-- Component --}}
                                    <td>
                                        <div class="kp-component-cell">

                                            <div class="kp-component-icon">
                                                @if ($type === 'earning')
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path
                                                            d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                        />
                                                    </svg>
                                                @elseif ($type === 'deduction')
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path
                                                            d="M5 12h14"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                        />
                                                    </svg>
                                                @else
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path
                                                            d="M4 21h16M6 21V7h12v14M9 10h1M14 10h1M9 14h1M14 14h1"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="2"
                                                            stroke-linecap="round"
                                                        />
                                                    </svg>
                                                @endif
                                            </div>

                                            <div>
                                                <div class="kp-component-name">
                                                    {{ $component->name }}
                                                </div>

                                                <div class="kp-component-meta">
                                                    <span class="kp-code">
                                                        {{ $component->code }}
                                                    </span>

                                                    @if ($component->description)
                                                        <span class="kp-dot">•</span>

                                                        <span>
                                                            {{ \Illuminate\Support\Str::limit($component->description, 55) }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                        </div>
                                    </td>


                                    {{-- Type --}}
                                    <td>
                                        @if ($type === 'earning')
                                            <span class="kp-badge kp-badge-earning">
                                                Earning
                                            </span>
                                        @elseif ($type === 'deduction')
                                            <span class="kp-badge kp-badge-deduction">
                                                Deduction
                                            </span>
                                        @else
                                            <span class="kp-badge kp-badge-employer">
                                                Employer
                                            </span>
                                        @endif
                                    </td>


                                    {{-- Calculation --}}
                                    <td>
                                        <div class="kp-calculation">
                                            @if ($calculationType === 'fixed')
                                                <span class="kp-calculation-main">
                                                    Fixed
                                                </span>

                                                <span class="kp-calculation-sub">
                                                    Amount
                                                </span>
                                            @elseif ($calculationType === 'percentage')
                                                <span class="kp-calculation-main">
                                                    Percentage
                                                </span>

                                                <span class="kp-calculation-sub">
                                                    Based on configured base
                                                </span>
                                            @else
                                                <span class="kp-calculation-main">
                                                    Percentage
                                                </span>

                                                <span class="kp-calculation-sub">
                                                    Of Basic Salary
                                                </span>
                                            @endif
                                        </div>
                                    </td>


                                    {{-- Default Value --}}
                                    <td>
                                        <div class="kp-value-main">
                                            {{ number_format((float) $component->default_value, 2) }}
                                        </div>

                                        @if ($calculationType !== 'fixed')
                                            <div class="kp-value-sub">
                                                %
                                            </div>
                                        @else
                                            <div class="kp-value-sub">
                                                KES
                                            </div>
                                        @endif

                                        @if (
                                            $component->minimum_value !== null ||
                                            $component->maximum_value !== null
                                        )
                                            <div class="kp-limit-text">

                                                @if ($component->minimum_value !== null)
                                                    Min:
                                                    {{ number_format((float) $component->minimum_value, 2) }}
                                                @endif

                                                @if (
                                                    $component->minimum_value !== null &&
                                                    $component->maximum_value !== null
                                                )
                                                    ·
                                                @endif

                                                @if ($component->maximum_value !== null)
                                                    Max:
                                                    {{ number_format((float) $component->maximum_value, 2) }}
                                                @endif

                                            </div>
                                        @endif
                                    </td>


                                    {{-- Payroll Flags --}}
                                    <td>
                                        <div class="kp-flags">

                                            @if ($component->taxable)
                                                <span class="kp-mini-badge kp-mini-badge-tax">
                                                    Taxable
                                                </span>
                                            @endif

                                            @if ($component->pensionable)
                                                <span class="kp-mini-badge kp-mini-badge-pension">
                                                    Pensionable
                                                </span>
                                            @endif

                                            @if ($component->statutory)
                                                <span class="kp-mini-badge kp-mini-badge-statutory">
                                                    Statutory
                                                </span>
                                            @endif

                                            @if ($component->recurring)
                                                <span class="kp-mini-badge kp-mini-badge-recurring">
                                                    Recurring
                                                </span>
                                            @else
                                                <span class="kp-mini-badge kp-mini-badge-oneoff">
                                                    One-off
                                                </span>
                                            @endif

                                        </div>
                                    </td>


                                    {{-- Structures --}}
                                    <td>
                                        <div class="kp-structure-count">
                                            <strong>
                                                {{ number_format($component->salary_structures_count ?? 0) }}
                                            </strong>

                                            <span>
                                                {{ \Illuminate\Support\Str::plural('structure', $component->salary_structures_count ?? 0) }}
                                            </span>
                                        </div>
                                    </td>


                                    {{-- Status --}}
                                    <td>
                                        @if ($component->status === 'active')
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


                                    {{-- Actions --}}
                                    <td class="kp-text-right">

                                        <div class="kp-actions">

                                            <a
                                                href="{{ route('salary-components.show', $component) }}"
                                                class="kp-action-btn kp-action-view"
                                                title="View component"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path
                                                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    />

                                                    <circle
                                                        cx="12"
                                                        cy="12"
                                                        r="2.5"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                    />
                                                </svg>
                                            </a>


                                            <a
                                                href="{{ route('salary-components.edit', $component) }}"
                                                class="kp-action-btn kp-action-edit"
                                                title="Edit component"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path
                                                        d="M12 20h9"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                    />

                                                    <path
                                                        d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4L16.5 3.5Z"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                            </a>


                                            @if ($component->status === 'active')

                                                <form
                                                    method="POST"
                                                    action="{{ route('salary-components.deactivate', $component) }}"
                                                    class="kp-inline-form"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action-btn kp-action-warning"
                                                        title="Deactivate component"
                                                        onclick="return confirm('Deactivate this salary component? Existing salary structures will retain their configuration.')"
                                                    >
                                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                                            <path
                                                                d="M6 6l12 12M18 6 6 18"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                stroke-width="2"
                                                                stroke-linecap="round"
                                                            />
                                                        </svg>
                                                    </button>
                                                </form>

                                            @else

                                                <form
                                                    method="POST"
                                                    action="{{ route('salary-components.activate', $component) }}"
                                                    class="kp-inline-form"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="kp-action-btn kp-action-success"
                                                        title="Activate component"
                                                        onclick="return confirm('Activate this salary component?')"
                                                    >
                                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                                            <path
                                                                d="M20 6 9 17l-5-5"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                stroke-width="2"
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                            />
                                                        </svg>
                                                    </button>
                                                </form>

                                            @endif


                                            @if (($component->structure_components_count ?? 0) === 0)

                                                <form
                                                    method="POST"
                                                    action="{{ route('salary-components.destroy', $component) }}"
                                                    class="kp-inline-form"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="kp-action-btn kp-action-danger"
                                                        title="Delete component"
                                                        onclick="return confirm('Delete this salary component permanently? This action cannot be undone.')"
                                                    >
                                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                                            <path
                                                                d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                stroke-width="2"
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                            />
                                                        </svg>
                                                    </button>
                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>


                {{-- Pagination --}}
                @if ($salaryComponents->hasPages())

                    <div class="kp-pagination">
                        <div class="kp-pagination-info">
                            Showing
                            <strong>{{ $salaryComponents->firstItem() }}</strong>
                            to
                            <strong>{{ $salaryComponents->lastItem() }}</strong>
                            of
                            <strong>{{ $salaryComponents->total() }}</strong>
                            components
                        </div>

                        <div>
                            {{ $salaryComponents->links() }}
                        </div>
                    </div>

                @endif

            @else

                {{-- ========================================================
                     EMPTY STATE
                ========================================================= --}}
                <div class="kp-empty-state">

                    <div class="kp-empty-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M4 6h16M4 12h16M4 18h10"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>

                    <h3>No salary components found</h3>

                    <p>
                        @if (
                            request()->hasAny([
                                'search',
                                'type',
                                'calculation_type',
                                'status',
                                'statutory',
                                'taxable',
                                'pensionable',
                                'recurring',
                            ])
                        )
                            Try adjusting your filters or search criteria.
                        @else
                            Create your first salary component to begin
                            configuring payroll calculations.
                        @endif
                    </p>

                    @if (
                        request()->hasAny([
                            'search',
                            'type',
                            'calculation_type',
                            'status',
                            'statutory',
                            'taxable',
                            'pensionable',
                            'recurring',
                        ])
                    )
                        <a
                            href="{{ route('salary-components.index') }}"
                            class="kp-btn kp-btn-light"
                        >
                            Clear Filters
                        </a>
                    @else
                        <a
                            href="{{ route('salary-components.create') }}"
                            class="kp-btn kp-btn-primary"
                        >
                            Add Salary Component
                        </a>
                    @endif

                </div>

            @endif

        </div>

    </div>


    {{-- ====================================================================
         PAGE STYLES
    ===================================================================== --}}
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #083544;
            --kp-primary-light: #e8f1f4;
            --kp-border: #dce5e8;
            --kp-text: #18343d;
            --kp-muted: #6b7d84;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-success: #16734b;
            --kp-warning: #a46300;
            --kp-danger: #b42318;
        }

        .kp-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 18px 20px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 16px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-breadcrumb-separator {
            color: #a4b2b7;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-page-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition:
                background .15s ease,
                border-color .15s ease,
                transform .15s ease,
                box-shadow .15s ease;
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 3px 8px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            background: var(--kp-primary-light);
            border-color: #bfd0d6;
        }

        .kp-btn-sm {
            min-height: 35px;
            padding: 7px 11px;
            font-size: 13px;
        }

        .kp-alert {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            padding: 11px 13px;
            border: 1px solid;
            border-radius: 8px;
            font-size: 14px;
        }

        .kp-alert-success {
            color: #145c3d;
            background: #edf8f3;
            border-color: #bde4d1;
        }

        .kp-alert-danger {
            color: #8c1d16;
            background: #fff1f0;
            border-color: #efc4c1;
        }

        .kp-alert-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 28px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .7);
        }

        .kp-alert-icon svg {
            width: 16px;
            height: 16px;
        }

        .kp-alert-content {
            flex: 1;
        }

        .kp-alert-close {
            border: 0;
            background: transparent;
            color: currentColor;
            font-size: 21px;
            line-height: 1;
            cursor: pointer;
            opacity: .65;
        }

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 11px;
            margin-bottom: 14px;
        }

        .kp-stat-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            min-height: 82px;
            overflow: hidden;
            padding: 13px 14px 13px 16px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            box-shadow:
                0 2px 5px rgba(20, 46, 55, .05),
                3px 3px 0 rgba(13, 65, 84, .045);
        }

        .kp-stat-accent {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            color: var(--kp-primary);
            background: var(--kp-primary-light);
            border-radius: 8px;
        }

        .kp-stat-icon svg {
            width: 19px;
            height: 19px;
        }

        .kp-stat-icon-success {
            color: var(--kp-success);
            background: #eaf7f1;
        }

        .kp-stat-icon-warning {
            color: var(--kp-warning);
            background: #fff6e7;
        }

        .kp-stat-icon-earning {
            color: #24647a;
            background: #eaf4f7;
        }

        .kp-stat-icon-danger {
            color: var(--kp-danger);
            background: #fff0ef;
        }

        .kp-stat-icon-employer {
            color: #5d4d8d;
            background: #f1eff8;
        }

        .kp-stat-icon-statutory {
            color: #755b16;
            background: #fbf6df;
        }

        .kp-stat-icon-taxable {
            color: #426b52;
            background: #edf5ef;
        }

        .kp-stat-content {
            min-width: 0;
        }

        .kp-stat-label {
            margin-bottom: 3px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .035em;
        }

        .kp-stat-value {
            color: var(--kp-primary);
            font-size: 22px;
            line-height: 1;
            font-weight: 800;
        }

        .kp-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            box-shadow:
                0 2px 6px rgba(20, 46, 55, .045),
                4px 4px 0 rgba(13, 65, 84, .035);
        }

        .kp-filter-card {
            margin-bottom: 14px;
            padding: 14px;
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 13px;
        }

        .kp-card-title {
            color: var(--kp-primary);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-card-description {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-filter-form {
            display: grid;
            grid-template-columns:
                minmax(190px, 1.5fr)
                minmax(145px, 1fr)
                minmax(165px, 1.1fr)
                minmax(130px, .85fr)
                minmax(120px, .8fr)
                minmax(120px, .8fr)
                minmax(120px, .8fr)
                auto;
            align-items: end;
            gap: 10px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 5px;
            color: #48616a;
            font-size: 12px;
            font-weight: 700;
        }

        .kp-field input,
        .kp-field select {
            width: 100%;
            height: 38px;
            padding: 7px 10px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbd8dc;
            border-radius: 6px;
            outline: none;
            font: inherit;
            font-size: 14px;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .kp-field input:focus,
        .kp-field select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input-icon-wrap {
            position: relative;
        }

        .kp-input-icon-wrap svg {
            position: absolute;
            top: 50%;
            left: 10px;
            width: 16px;
            height: 16px;
            color: #82949a;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .kp-input-icon-wrap input {
            padding-left: 33px;
        }

        .kp-filter-actions {
            display: flex;
            justify-content: flex-end;
        }

        .kp-filter-actions .kp-btn {
            width: 100%;
        }

        .kp-table-card {
            overflow: hidden;
        }

        .kp-table-heading {
            margin: 0;
            padding: 14px 15px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 1150px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 10px 12px;
            color: #64777e;
            background: #f8fafb;
            border-bottom: 1px solid var(--kp-border);
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .045em;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 11px 12px;
            border-bottom: 1px solid #edf1f2;
            vertical-align: middle;
            font-size: 14px;
        }

        .kp-table tbody tr {
            transition: background .12s ease;
        }

        .kp-table tbody tr:hover {
            background: #fbfcfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-text-right {
            text-align: right !important;
        }

        .kp-component-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 230px;
        }

        .kp-component-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 35px;
            width: 35px;
            height: 35px;
            color: var(--kp-primary);
            background: var(--kp-primary-light);
            border: 1px solid #d4e3e7;
            border-radius: 7px;
        }

        .kp-component-icon svg {
            width: 17px;
            height: 17px;
        }

        .kp-component-name {
            color: #193a44;
            font-weight: 750;
            line-height: 1.25;
        }

        .kp-component-meta {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 3px;
            color: #84949a;
            font-size: 11px;
        }

        .kp-code {
            color: var(--kp-primary);
            font-weight: 800;
            letter-spacing: .03em;
        }

        .kp-dot {
            color: #aab6ba;
        }

        .kp-badge {
            display: inline-flex;
            align-items: center;
            min-height: 25px;
            padding: 4px 8px;
            border: 1px solid;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-badge-earning {
            color: #176247;
            background: #edf8f3;
            border-color: #c5e6d6;
        }

        .kp-badge-deduction {
            color: #8b3028;
            background: #fff1ef;
            border-color: #efcbc7;
        }

        .kp-badge-employer {
            color: #55477f;
            background: #f2f0fa;
            border-color: #dcd6ee;
        }

        .kp-calculation {
            line-height: 1.25;
        }

        .kp-calculation-main {
            display: block;
            color: #314f58;
            font-weight: 700;
        }

        .kp-calculation-sub {
            display: block;
            margin-top: 2px;
            color: #8a999e;
            font-size: 11px;
        }

        .kp-value-main {
            display: inline;
            color: #173f4d;
            font-weight: 800;
        }

        .kp-value-sub {
            display: inline;
            margin-left: 3px;
            color: #8a999e;
            font-size: 11px;
            font-weight: 700;
        }

        .kp-limit-text {
            margin-top: 3px;
            color: #89989d;
            font-size: 10px;
            white-space: nowrap;
        }

        .kp-flags {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            max-width: 190px;
        }

        .kp-mini-badge {
            display: inline-flex;
            align-items: center;
            min-height: 20px;
            padding: 2px 6px;
            border: 1px solid;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-mini-badge-tax {
            color: #77520b;
            background: #fff8df;
            border-color: #ead89b;
        }

        .kp-mini-badge-pension {
            color: #345e75;
            background: #edf5f8;
            border-color: #cadde4;
        }

        .kp-mini-badge-statutory {
            color: #6b4b17;
            background: #faf3df;
            border-color: #e7d8ac;
        }

        .kp-mini-badge-recurring {
            color: #256044;
            background: #edf8f2;
            border-color: #c9e5d6;
        }

        .kp-mini-badge-oneoff {
            color: #666;
            background: #f5f6f6;
            border-color: #dfe3e4;
        }

        .kp-structure-count {
            line-height: 1.2;
        }

        .kp-structure-count strong {
            display: inline-block;
            color: var(--kp-primary);
            font-size: 15px;
        }

        .kp-structure-count span {
            display: block;
            margin-top: 2px;
            color: #8a999e;
            font-size: 10px;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 25px;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-active {
            color: #176247;
            background: #edf8f3;
        }

        .kp-status-inactive {
            color: #7b6260;
            background: #f5f1f0;
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }

        .kp-inline-form {
            display: inline-flex;
            margin: 0;
        }

        .kp-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            padding: 0;
            color: #63777f;
            background: #fff;
            border: 1px solid #d8e1e4;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition:
                color .15s ease,
                background .15s ease,
                border-color .15s ease,
                transform .15s ease;
        }

        .kp-action-btn:hover {
            transform: translateY(-1px);
        }

        .kp-action-btn svg {
            width: 15px;
            height: 15px;
        }

        .kp-action-view:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-light);
            border-color: #bfd4da;
        }

        .kp-action-edit:hover {
            color: #765718;
            background: #fff8e6;
            border-color: #ead9a9;
        }

        .kp-action-warning:hover {
            color: var(--kp-warning);
            background: #fff6e7;
            border-color: #ecd39e;
        }

        .kp-action-success:hover {
            color: var(--kp-success);
            background: #edf8f3;
            border-color: #c5e4d3;
        }

        .kp-action-danger:hover {
            color: var(--kp-danger);
            background: #fff0ef;
            border-color: #efc8c4;
        }

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 15px;
            border-top: 1px solid var(--kp-border);
        }

        .kp-pagination-info {
            color: #74868d;
            font-size: 12px;
        }

        .kp-pagination-info strong {
            color: #425c65;
        }

        .kp-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 290px;
            padding: 30px;
            text-align: center;
        }

        .kp-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            margin-bottom: 12px;
            color: var(--kp-primary);
            background: var(--kp-primary-light);
            border: 1px solid #d2e1e5;
            border-radius: 12px;
        }

        .kp-empty-icon svg {
            width: 25px;
            height: 25px;
        }

        .kp-empty-state h3 {
            margin: 0;
            color: var(--kp-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .kp-empty-state p {
            max-width: 460px;
            margin: 6px 0 15px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.55;
        }


        /* ================================================================
           RESPONSIVE
        ================================================================= */

        @media (max-width: 1450px) {
            .kp-stat-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .kp-filter-form {
                grid-template-columns:
                    repeat(4, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: span 1;
            }
        }

        @media (max-width: 1050px) {
            .kp-stat-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kp-filter-form {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .kp-page {
                padding: 14px 12px 22px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-page-actions,
            .kp-page-actions .kp-btn {
                width: 100%;
            }

            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-form {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-card-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .kp-stat-grid {
                grid-template-columns: 1fr;
            }

            .kp-page-title {
                font-size: 22px;
            }

            .kp-stat-card {
                min-height: 74px;
            }
        }
    </style>

</x-app-layout>