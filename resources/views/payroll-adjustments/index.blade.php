<x-app-layout title="Payroll Adjustments">
    <div class="kp-payroll-adjustments-page">
    {{-- ================================================================
        PAGE HEADER
    ================================================================= --}}
    <div class="kp-page-header">
        <div>
            <div class="kp-breadcrumb">
                <span>Payroll</span>
                <span class="kp-breadcrumb-separator">/</span>
                <span>Allowances &amp; Benefits</span>
            </div>

            <h1>Allowances, Benefits &amp; Deductions</h1>

            <p>
                Configure recurring and one-off payroll adjustments used
                throughout the payroll calculation process.
            </p>
        </div>

        <div class="kp-header-actions">
            <a
                href="{{ route('payroll-adjustments.create') }}"
                class="kp-primary-button"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>

                <span>Add Adjustment</span>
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
                    <path d="M5 12.5 9.5 17 19 7.5"/>
                </svg>
            </div>

            <div>
                <strong>Success</strong>
                <span>{{ session('success') }}</span>
            </div>

            <button
                type="button"
                class="kp-alert-close"
                onclick="this.closest('.kp-alert').remove()"
                aria-label="Close"
            >
                &times;
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="kp-alert kp-alert-error">
            <div class="kp-alert-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 8v5M12 17h.01"/>
                    <circle cx="12" cy="12" r="9"/>
                </svg>
            </div>

            <div>
                <strong>Action blocked</strong>
                <span>{{ session('error') }}</span>
            </div>

            <button
                type="button"
                class="kp-alert-close"
                onclick="this.closest('.kp-alert').remove()"
                aria-label="Close"
            >
                &times;
            </button>
        </div>
    @endif

    @if(session('info'))
        <div class="kp-alert kp-alert-info">
            <div class="kp-alert-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 10v6M12 7h.01"/>
                </svg>
            </div>

            <div>
                <strong>Information</strong>
                <span>{{ session('info') }}</span>
            </div>

            <button
                type="button"
                class="kp-alert-close"
                onclick="this.closest('.kp-alert').remove()"
                aria-label="Close"
            >
                &times;
            </button>
        </div>
    @endif

    {{-- ================================================================
        STATISTICS
    ================================================================= --}}
    <div class="kp-stats-grid">

        <div class="kp-stat-card">
            <div class="kp-stat-accent"></div>

            <div class="kp-stat-content">
                <div class="kp-stat-label">Total Adjustments</div>
                <div class="kp-stat-value">
                    {{ number_format($stats['total']) }}
                </div>
                <div class="kp-stat-note">
                    All configured payroll adjustments
                </div>
            </div>

            <div class="kp-stat-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                    <path d="M7 8h10M7 12h10M7 16h6"/>
                </svg>
            </div>
        </div>

        <div class="kp-stat-card kp-stat-active">
            <div class="kp-stat-accent"></div>

            <div class="kp-stat-content">
                <div class="kp-stat-label">Active</div>
                <div class="kp-stat-value">
                    {{ number_format($stats['active']) }}
                </div>
                <div class="kp-stat-note">
                    Currently available for payroll
                </div>
            </div>

            <div class="kp-stat-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12.5 9.5 17 19 7.5"/>
                </svg>
            </div>
        </div>

        <div class="kp-stat-card kp-stat-allowance">
            <div class="kp-stat-accent"></div>

            <div class="kp-stat-content">
                <div class="kp-stat-label">Allowances</div>
                <div class="kp-stat-value">
                    {{ number_format($stats['allowances']) }}
                </div>
                <div class="kp-stat-note">
                    Employee earning additions
                </div>
            </div>

            <div class="kp-stat-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3v18M17 7.5c0-1.9-2.2-3-5-3s-5 1.1-5 3 2.2 3 5 3 5 1.1 5 3-2.2 3-5 3-5-1.1-5-3"/>
                </svg>
            </div>
        </div>

        <div class="kp-stat-card kp-stat-benefit">
            <div class="kp-stat-accent"></div>

            <div class="kp-stat-content">
                <div class="kp-stat-label">Benefits</div>
                <div class="kp-stat-value">
                    {{ number_format($stats['benefits']) }}
                </div>
                <div class="kp-stat-note">
                    Employee benefit definitions
                </div>
            </div>

            <div class="kp-stat-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7"/>
                    <path d="M2 7h20v5H2z"/>
                    <path d="M12 7v14M7 7a2.5 2.5 0 1 1 0-5c2.5 0 5 5 5 5M17 7a2.5 2.5 0 1 0 0-5c-2.5 0-5 5-5 5"/>
                </svg>
            </div>
        </div>

        <div class="kp-stat-card kp-stat-deduction">
            <div class="kp-stat-accent"></div>

            <div class="kp-stat-content">
                <div class="kp-stat-label">Deductions</div>
                <div class="kp-stat-value">
                    {{ number_format($stats['deductions']) }}
                </div>
                <div class="kp-stat-note">
                    Employee payroll deductions
                </div>
            </div>

            <div class="kp-stat-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="M8 8l-4 4 4 4"/>
                </svg>
            </div>
        </div>

        <div class="kp-stat-card">
            <div class="kp-stat-accent"></div>

            <div class="kp-stat-content">
                <div class="kp-stat-label">Taxable</div>
                <div class="kp-stat-value">
                    {{ number_format($stats['taxable']) }}
                </div>
                <div class="kp-stat-note">
                    Included in taxable pay
                </div>
            </div>

            <div class="kp-stat-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 19 19 4"/>
                    <circle cx="7" cy="7" r="2"/>
                    <circle cx="17" cy="17" r="2"/>
                </svg>
            </div>
        </div>

        <div class="kp-stat-card">
            <div class="kp-stat-accent"></div>

            <div class="kp-stat-content">
                <div class="kp-stat-label">Statutory</div>
                <div class="kp-stat-value">
                    {{ number_format($stats['statutory']) }}
                </div>
                <div class="kp-stat-note">
                    Statutory payroll definitions
                </div>
            </div>

            <div class="kp-stat-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3 20 7v5c0 4.5-3.2 7.7-8 9-4.8-1.3-8-4.5-8-9V7l8-4Z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- ================================================================
        DIRECTORY CARD
    ================================================================= --}}
    <div class="kp-directory-card">

        <div class="kp-card-heading">
            <div>
                <div class="kp-card-eyebrow">PAYROLL CONFIGURATION</div>

                <h2>Adjustment Directory</h2>

                <p>
                    Manage the master definitions used for allowances,
                    benefits and deductions.
                </p>
            </div>

            <div class="kp-record-count">
                {{ $adjustments->total() }}
                {{ \Illuminate\Support\Str::plural('record', $adjustments->total()) }}
            </div>
        </div>

        {{-- ============================================================
            FILTERS
        ============================================================= --}}
        <form
            method="GET"
            action="{{ route('payroll-adjustments.index') }}"
            class="kp-filter-panel"
        >
            <div class="kp-filter-grid">

                <div class="kp-field kp-field-search">
                    <label for="search">Search</label>

                    <div class="kp-input-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16.5 16.5 4 4"/>
                        </svg>

                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search name, code or description..."
                        >
                    </div>
                </div>

                <div class="kp-field">
                    <label for="adjustment_type">Type</label>

                    <select
                        id="adjustment_type"
                        name="adjustment_type"
                    >
                        <option value="">All Types</option>

                        <option
                            value="allowance"
                            @selected(request('adjustment_type') === 'allowance')
                        >
                            Allowance
                        </option>

                        <option
                            value="benefit"
                            @selected(request('adjustment_type') === 'benefit')
                        >
                            Benefit
                        </option>

                        <option
                            value="deduction"
                            @selected(request('adjustment_type') === 'deduction')
                        >
                            Deduction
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

                    <select
                        id="status"
                        name="status"
                    >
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
                    <label for="taxable">Tax Treatment</label>

                    <select
                        id="taxable"
                        name="taxable"
                    >
                        <option value="">All</option>

                        <option
                            value="1"
                            @selected(request('taxable') === '1')
                        >
                            Taxable
                        </option>

                        <option
                            value="0"
                            @selected(request('taxable') === '0')
                        >
                            Non-taxable
                        </option>
                    </select>
                </div>

                <div class="kp-field">
                    <label for="statutory">Statutory</label>

                    <select
                        id="statutory"
                        name="statutory"
                    >
                        <option value="">All</option>

                        <option
                            value="1"
                            @selected(request('statutory') === '1')
                        >
                            Statutory
                        </option>

                        <option
                            value="0"
                            @selected(request('statutory') === '0')
                        >
                            Non-statutory
                        </option>
                    </select>
                </div>

                <div class="kp-field">
                    <label for="recurring">Frequency</label>

                    <select
                        id="recurring"
                        name="recurring"
                    >
                        <option value="">All</option>

                        <option
                            value="1"
                            @selected(request('recurring') === '1')
                        >
                            Recurring
                        </option>

                        <option
                            value="0"
                            @selected(request('recurring') === '0')
                        >
                            One-off
                        </option>
                    </select>
                </div>

                <div class="kp-filter-actions">
                    <button
                        type="submit"
                        class="kp-filter-button"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 5h18M6 12h12M10 19h4"/>
                        </svg>

                        Filter
                    </button>

                    @if(request()->hasAny([
                        'search',
                        'adjustment_type',
                        'calculation_type',
                        'status',
                        'taxable',
                        'statutory',
                        'recurring',
                        'effective_from',
                        'effective_to',
                    ]))
                        <a
                            href="{{ route('payroll-adjustments.index') }}"
                            class="kp-clear-button"
                        >
                            Clear
                        </a>
                    @endif
                </div>

            </div>
        </form>

        {{-- ============================================================
            TABLE
        ============================================================= --}}
        <div class="kp-table-wrap">
            <table class="kp-data-table">
                <thead>
                    <tr>
                        <th>Adjustment</th>
                        <th>Type</th>
                        <th>Calculation</th>
                        <th>Default Value</th>
                        <th>Payroll Treatment</th>
                        <th>Effective Period</th>
                        <th>Status</th>
                        <th class="kp-actions-column">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($adjustments as $adjustment)
                        <tr>

                            {{-- Adjustment --}}
                            <td>
                                <div class="kp-adjustment-cell">
                                    <div class="kp-adjustment-icon">
                                        @if($adjustment->isDeduction())
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M5 12h14"/>
                                                <path d="m8 8-4 4 4 4"/>
                                            </svg>
                                        @elseif($adjustment->isBenefit())
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7"/>
                                                <path d="M2 7h20v5H2z"/>
                                                <path d="M12 7v14"/>
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 3v18M17 7.5c0-1.9-2.2-3-5-3s-5 1.1-5 3 2.2 3 5 3 5 1.1 5 3-2.2 3-5 3-5-1.1-5-3"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <div>
                                        <a
                                            href="{{ route('payroll-adjustments.show', $adjustment) }}"
                                            class="kp-record-name"
                                        >
                                            {{ $adjustment->name }}
                                        </a>

                                        <div class="kp-record-meta">
                                            <span>{{ $adjustment->code }}</span>

                                            @if($adjustment->description)
                                                <span class="kp-meta-dot">•</span>
                                                <span>
                                                    {{ \Illuminate\Support\Str::limit($adjustment->description, 55) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Type --}}
                            <td>
                                <span class="kp-type-badge {{ $adjustment->type_badge_class }}">
                                    {{ $adjustment->type_label }}
                                </span>
                            </td>

                            {{-- Calculation --}}
                            <td>
                                <div class="kp-calculation">
                                    <strong>
                                        {{ $adjustment->calculation_type_label }}
                                    </strong>

                                    @if(
                                        $adjustment->isPercentage() ||
                                        $adjustment->isPercentageOfBasic()
                                    )
                                        <span>
                                            {{ $adjustment->formatted_default_value }}
                                        </span>
                                    @else
                                        <span>
                                            KES {{ $adjustment->formatted_default_value }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Default Value --}}
                            <td>
                                @if(
                                    $adjustment->isPercentage() ||
                                    $adjustment->isPercentageOfBasic()
                                )
                                    <span class="kp-value-main">
                                        {{ $adjustment->formatted_default_value }}
                                    </span>
                                @else
                                    <span class="kp-value-main">
                                        KES {{ $adjustment->formatted_default_value }}
                                    </span>
                                @endif

                                @if(
                                    $adjustment->minimum_value !== null ||
                                    $adjustment->maximum_value !== null
                                )
                                    <div class="kp-value-range">
                                        @if($adjustment->minimum_value !== null)
                                            Min:
                                            {{ $adjustment->isPercentage() || $adjustment->isPercentageOfBasic() ? $adjustment->formatted_minimum_value : 'KES ' . $adjustment->formatted_minimum_value }}
                                        @endif

                                        @if(
                                            $adjustment->minimum_value !== null &&
                                            $adjustment->maximum_value !== null
                                        )
                                            ·
                                        @endif

                                        @if($adjustment->maximum_value !== null)
                                            Max:
                                            {{ $adjustment->isPercentage() || $adjustment->isPercentageOfBasic() ? $adjustment->formatted_maximum_value : 'KES ' . $adjustment->formatted_maximum_value }}
                                        @endif
                                    </div>
                                @endif
                            </td>

                            {{-- Payroll Treatment --}}
                            <td>
                                <div class="kp-treatment-list">

                                    <span
                                        class="kp-treatment {{ $adjustment->taxable ? 'is-positive' : 'is-neutral' }}"
                                    >
                                        <span class="kp-treatment-dot"></span>
                                        {{ $adjustment->taxable ? 'Taxable' : 'Non-taxable' }}
                                    </span>

                                    <span
                                        class="kp-treatment {{ $adjustment->pensionable ? 'is-positive' : 'is-neutral' }}"
                                    >
                                        <span class="kp-treatment-dot"></span>
                                        {{ $adjustment->pensionable ? 'Pensionable' : 'Non-pensionable' }}
                                    </span>

                                    @if($adjustment->statutory)
                                        <span class="kp-treatment is-statutory">
                                            <span class="kp-treatment-dot"></span>
                                            Statutory
                                        </span>
                                    @endif

                                    <span class="kp-treatment is-frequency">
                                        <span class="kp-treatment-dot"></span>
                                        {{ $adjustment->recurring ? 'Recurring' : 'One-off' }}
                                    </span>

                                </div>
                            </td>

                            {{-- Effective Period --}}
                            <td>
                                <div class="kp-effective-period">
                                    @if($adjustment->effective_from)
                                        <span>
                                            {{ $adjustment->formatted_effective_from }}
                                        </span>
                                    @else
                                        <span class="kp-muted">
                                            No start date
                                        </span>
                                    @endif

                                    <span class="kp-period-arrow">→</span>

                                    @if($adjustment->effective_to)
                                        <span>
                                            {{ $adjustment->formatted_effective_to }}
                                        </span>
                                    @else
                                        <span class="kp-muted">
                                            Open-ended
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($adjustment->isActive())
                                    @if($adjustment->isExpired())
                                        <span class="kp-status-badge kp-status-expired">
                                            Expired
                                        </span>
                                    @elseif($adjustment->isUpcoming())
                                        <span class="kp-status-badge kp-status-upcoming">
                                            Upcoming
                                        </span>
                                    @else
                                        <span class="kp-status-badge kp-status-active">
                                            Active
                                        </span>
                                    @endif
                                @else
                                    <span class="kp-status-badge kp-status-inactive">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="kp-row-actions">

                                    <a
                                        href="{{ route('payroll-adjustments.show', $adjustment) }}"
                                        class="kp-action-button kp-action-view"
                                        title="View"
                                    >
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                            <circle cx="12" cy="12" r="2.5"/>
                                        </svg>
                                    </a>

                                    <a
                                        href="{{ route('payroll-adjustments.edit', $adjustment) }}"
                                        class="kp-action-button kp-action-edit"
                                        title="Edit"
                                    >
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M4 20h4L19 9a2.1 2.1 0 0 0-4-4L4 16v4Z"/>
                                            <path d="m13.5 6.5 4 4"/>
                                        </svg>
                                    </a>

                                    @if($adjustment->isActive())
                                        <form
                                            method="POST"
                                            action="{{ route('payroll-adjustments.deactivate', $adjustment) }}"
                                            class="kp-inline-form"
                                            onsubmit="return confirm('Deactivate this payroll adjustment?');"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="kp-action-button kp-action-disable"
                                                title="Deactivate"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path d="M9 9l6 6M15 9l-6 6"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('payroll-adjustments.activate', $adjustment) }}"
                                            class="kp-inline-form"
                                            onsubmit="return confirm('Activate this payroll adjustment?');"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="kp-action-button kp-action-enable"
                                                title="Activate"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M5 12.5 9.5 17 19 7.5"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="kp-empty-state">
                                    <div class="kp-empty-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                                            <path d="M7 8h10M7 12h7M7 16h4"/>
                                        </svg>
                                    </div>

                                    <h3>No payroll adjustments found</h3>

                                    <p>
                                        No allowances, benefits or deductions
                                        match your current filters.
                                    </p>

                                    <div class="kp-empty-actions">
                                        @if(request()->hasAny([
                                            'search',
                                            'adjustment_type',
                                            'calculation_type',
                                            'status',
                                            'taxable',
                                            'statutory',
                                            'recurring',
                                            'effective_from',
                                            'effective_to',
                                        ]))
                                            <a
                                                href="{{ route('payroll-adjustments.index') }}"
                                                class="kp-secondary-button"
                                            >
                                                Clear Filters
                                            </a>
                                        @endif

                                        <a
                                            href="{{ route('payroll-adjustments.create') }}"
                                            class="kp-primary-button"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 5v14M5 12h14"/>
                                            </svg>

                                            Add Adjustment
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ============================================================
            PAGINATION
        ============================================================= --}}
        @if($adjustments->hasPages())
            <div class="kp-pagination">
                <div class="kp-pagination-summary">
                    Showing
                    <strong>{{ $adjustments->firstItem() }}</strong>
                    to
                    <strong>{{ $adjustments->lastItem() }}</strong>
                    of
                    <strong>{{ $adjustments->total() }}</strong>
                    adjustments
                </div>

                <div class="kp-pagination-links">
                    {{ $adjustments->onEachSide(1)->links() }}
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    .kp-payroll-adjustments-page {
        --kp-theme: #0d4154;
        --kp-theme-dark: #083344;
        --kp-theme-light: #eaf4f7;
        --kp-border: #dce5e9;
        --kp-text: #18313b;
        --kp-muted: #6b7d85;
        --kp-bg: #f5f8f9;

        width: 100%;
        max-width: none;
        margin: 0;
        padding: 12px 16px 30px;
        color: var(--kp-text);
        font-size: 16px;
        box-sizing: border-box;
    }

    .kp-payroll-adjustments-page *,
    .kp-payroll-adjustments-page *::before,
    .kp-payroll-adjustments-page *::after {
        box-sizing: border-box;
    }

    .kp-page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 18px;
    }

    .kp-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .kp-breadcrumb-separator {
        color: #a8b6bc;
    }

    .kp-page-header h1 {
        margin: 0;
        color: var(--kp-theme-dark);
        font-size: 26px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -0.4px;
    }

    .kp-page-header p {
        margin: 6px 0 0;
        color: var(--kp-muted);
        font-size: 15px;
        line-height: 1.5;
    }

    .kp-header-actions {
        flex-shrink: 0;
    }

    .kp-primary-button,
    .kp-secondary-button,
    .kp-filter-button,
    .kp-clear-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 15px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition:
            transform .15s ease,
            box-shadow .15s ease,
            background .15s ease;
    }

    .kp-primary-button {
        color: #fff;
        background: var(--kp-theme);
        border: 1px solid var(--kp-theme);
        box-shadow: 0 5px 12px rgba(13, 65, 84, .16);
    }

    .kp-primary-button:hover {
        color: #fff;
        background: var(--kp-theme-dark);
        transform: translateY(-1px);
        box-shadow: 0 7px 15px rgba(13, 65, 84, .21);
    }

    .kp-secondary-button {
        color: var(--kp-theme);
        background: #fff;
        border: 1px solid var(--kp-border);
    }

    .kp-secondary-button:hover {
        background: var(--kp-theme-light);
        border-color: #bcd0d7;
    }

    .kp-primary-button svg,
    .kp-filter-button svg,
    .kp-secondary-button svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Alerts */

    .kp-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        padding: 12px 14px;
        border: 1px solid;
        border-radius: 9px;
        font-size: 14px;
    }

    .kp-alert > div:nth-child(2) {
        display: flex;
        flex-direction: column;
        gap: 2px;
        flex: 1;
    }

    .kp-alert strong {
        font-size: 14px;
    }

    .kp-alert span {
        line-height: 1.4;
    }

    .kp-alert-success {
        color: #155e3b;
        background: #edf9f2;
        border-color: #bfe8cf;
    }

    .kp-alert-error {
        color: #8b2c2c;
        background: #fff2f2;
        border-color: #f0c5c5;
    }

    .kp-alert-info {
        color: #15536b;
        background: #edf7fb;
        border-color: #c2dfe9;
    }

    .kp-alert-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 7px;
        background: rgba(255,255,255,.7);
    }

    .kp-alert-icon svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-alert-close {
        width: 30px;
        height: 30px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: inherit;
        font-size: 21px;
        cursor: pointer;
    }

    /* Statistics */

    .kp-stats-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .kp-stat-card {
        position: relative;
        min-width: 0;
        min-height: 116px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        overflow: hidden;
        padding: 17px 15px 17px 17px;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        box-shadow:
            0 3px 0 rgba(13, 65, 84, .04),
            0 7px 17px rgba(25, 54, 64, .06);
    }

    .kp-stat-card::after {
        content: "";
        position: absolute;
        left: 5px;
        right: 5px;
        bottom: -4px;
        height: 4px;
        border-radius: 0 0 8px 8px;
        background: var(--kp-theme);
        opacity: .12;
    }

    .kp-stat-accent {
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--kp-theme);
    }

    .kp-stat-content {
        min-width: 0;
    }

    .kp-stat-label {
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .45px;
        text-transform: uppercase;
    }

    .kp-stat-value {
        margin-top: 4px;
        color: var(--kp-theme-dark);
        font-size: 25px;
        line-height: 1;
        font-weight: 800;
    }

    .kp-stat-note {
        margin-top: 7px;
        color: #809099;
        font-size: 12px;
        line-height: 1.3;
    }

    .kp-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 10px;
        color: var(--kp-theme);
        background: var(--kp-theme-light);
    }

    .kp-stat-icon svg {
        width: 21px;
        height: 21px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Main directory */

    .kp-directory-card {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        box-shadow:
            0 3px 0 rgba(13, 65, 84, .045),
            0 9px 24px rgba(25, 54, 64, .07);
    }

    .kp-directory-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(
            90deg,
            var(--kp-theme),
            #28778d,
            var(--kp-theme)
        );
    }

    .kp-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 21px 20px 17px;
    }

    .kp-card-eyebrow {
        margin-bottom: 4px;
        color: var(--kp-theme);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .kp-card-heading h2 {
        margin: 0;
        color: var(--kp-theme-dark);
        font-size: 20px;
        font-weight: 800;
    }

    .kp-card-heading p {
        margin: 4px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-record-count {
        flex-shrink: 0;
        padding: 7px 11px;
        border: 1px solid #cfe0e6;
        border-radius: 999px;
        color: var(--kp-theme);
        background: var(--kp-theme-light);
        font-size: 13px;
        font-weight: 800;
    }

    /* Filters */

    .kp-filter-panel {
        margin: 0 20px 18px;
        padding: 15px;
        border: 1px solid #e1e9ec;
        border-radius: 9px;
        background: #f7fafb;
    }

    .kp-filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.7fr) repeat(6, minmax(130px, 1fr)) auto;
        gap: 11px;
        align-items: end;
    }

    .kp-field {
        min-width: 0;
    }

    .kp-field label {
        display: block;
        margin-bottom: 6px;
        color: #536a74;
        font-size: 12px;
        font-weight: 800;
    }

    .kp-field input,
    .kp-field select {
        width: 100%;
        height: 40px;
        padding: 0 11px;
        border: 1px solid #ccd9de;
        border-radius: 7px;
        outline: none;
        color: #203b45;
        background: #fff;
        font: inherit;
        font-size: 13px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .kp-field input:focus,
    .kp-field select:focus {
        border-color: #5d92a3;
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
    }

    .kp-input-icon {
        position: relative;
    }

    .kp-input-icon svg {
        position: absolute;
        top: 50%;
        left: 11px;
        width: 16px;
        height: 16px;
        transform: translateY(-50%);
        color: #78909a;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        pointer-events: none;
    }

    .kp-input-icon input {
        padding-left: 34px;
    }

    .kp-filter-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .kp-filter-button {
        min-height: 40px;
        color: #fff;
        background: var(--kp-theme);
        border: 1px solid var(--kp-theme);
    }

    .kp-filter-button:hover {
        background: var(--kp-theme-dark);
    }

    .kp-clear-button {
        min-height: 40px;
        color: #5b7079;
        background: #fff;
        border: 1px solid #ccd9de;
    }

    .kp-clear-button:hover {
        color: var(--kp-theme);
        border-color: #aac3cc;
        background: #f5fafb;
    }

    /* Table */

    .kp-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-top: 1px solid #e7edef;
    }

    .kp-data-table {
        width: 100%;
        min-width: 1280px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .kp-data-table th {
        padding: 12px 14px;
        color: #607780;
        background: #f7fafb;
        border-bottom: 1px solid #dfe8eb;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .kp-data-table td {
        padding: 14px;
        vertical-align: middle;
        border-bottom: 1px solid #e8eef0;
        color: #304a54;
        font-size: 13px;
    }

    .kp-data-table tbody tr {
        transition: background .15s ease;
    }

    .kp-data-table tbody tr:hover {
        background: #fbfdfe;
    }

    .kp-data-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .kp-actions-column {
        width: 118px;
        text-align: right !important;
    }

    .kp-adjustment-cell {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 240px;
    }

    .kp-adjustment-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        border: 1px solid #cfe0e6;
        border-radius: 9px;
        color: var(--kp-theme);
        background: var(--kp-theme-light);
    }

    .kp-adjustment-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-record-name {
        display: block;
        color: var(--kp-theme-dark);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.35;
        text-decoration: none;
    }

    .kp-record-name:hover {
        color: var(--kp-theme);
        text-decoration: underline;
    }

    .kp-record-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 4px;
        color: #809099;
        font-size: 11px;
    }

    .kp-meta-dot {
        color: #aab8bd;
    }

    .kp-type-badge,
    .kp-status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 27px;
        padding: 0 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .kp-type-badge {
        border: 1px solid #cfe0e6;
        color: var(--kp-theme);
        background: #f0f7f9;
    }

    .kp-calculation {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .kp-calculation strong {
        color: #304a54;
        font-size: 12px;
    }

    .kp-calculation span {
        color: #82929a;
        font-size: 11px;
    }

    .kp-value-main {
        display: block;
        color: #213f4b;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .kp-value-range {
        margin-top: 4px;
        color: #87969c;
        font-size: 10px;
        line-height: 1.4;
        white-space: nowrap;
    }

    .kp-treatment-list {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .kp-treatment {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        color: #7b8c94;
        font-size: 11px;
        white-space: nowrap;
    }

    .kp-treatment-dot {
        width: 5px;
        height: 5px;
        flex: 0 0 5px;
        border-radius: 50%;
        background: #aab8bd;
    }

    .kp-treatment.is-positive {
        color: #2c6c52;
    }

    .kp-treatment.is-positive .kp-treatment-dot {
        background: #4d9977;
    }

    .kp-treatment.is-statutory {
        color: #8a641f;
    }

    .kp-treatment.is-statutory .kp-treatment-dot {
        background: #c18a28;
    }

    .kp-treatment.is-frequency {
        color: var(--kp-theme);
    }

    .kp-treatment.is-frequency .kp-treatment-dot {
        background: #4d8b9f;
    }

    .kp-effective-period {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #526b75;
        font-size: 11px;
        white-space: nowrap;
    }

    .kp-period-arrow {
        color: #9babb1;
    }

    .kp-muted {
        color: #a1adb1;
    }

    .kp-status-active {
        color: #17633f;
        background: #eaf7ef;
        border: 1px solid #c8e8d5;
    }

    .kp-status-inactive {
        color: #68777d;
        background: #f0f3f4;
        border: 1px solid #d9e0e3;
    }

    .kp-status-expired {
        color: #8a3e3e;
        background: #fff0f0;
        border: 1px solid #efcece;
    }

    .kp-status-upcoming {
        color: #725719;
        background: #fff8df;
        border: 1px solid #eedfa9;
    }

    .kp-row-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 5px;
    }

    .kp-inline-form {
        display: inline-flex;
        margin: 0;
    }

    .kp-action-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: 1px solid #d6e0e4;
        border-radius: 7px;
        background: #fff;
        cursor: pointer;
        text-decoration: none;
        transition:
            color .15s ease,
            background .15s ease,
            border-color .15s ease,
            transform .15s ease;
    }

    .kp-action-button:hover {
        transform: translateY(-1px);
    }

    .kp-action-button svg {
        width: 16px;
        height: 16px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .kp-action-view {
        color: #416b7a;
    }

    .kp-action-view:hover {
        color: var(--kp-theme);
        border-color: #aac7d0;
        background: #f0f7f9;
    }

    .kp-action-edit {
        color: #6b637e;
    }

    .kp-action-edit:hover {
        color: #574b6e;
        border-color: #cfc7dc;
        background: #f7f4fa;
    }

    .kp-action-disable {
        color: #a05151;
    }

    .kp-action-disable:hover {
        color: #873838;
        border-color: #e4bbbb;
        background: #fff4f4;
    }

    .kp-action-enable {
        color: #287052;
    }

    .kp-action-enable:hover {
        color: #1c5c41;
        border-color: #b7ddc9;
        background: #f0faf4;
    }

    /* Empty state */

    .kp-empty-state {
        padding: 58px 25px;
        text-align: center;
    }

    .kp-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        margin: 0 auto 15px;
        border: 1px solid #cfe0e6;
        border-radius: 13px;
        color: var(--kp-theme);
        background: var(--kp-theme-light);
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
        margin: 0;
        color: var(--kp-theme-dark);
        font-size: 18px;
        font-weight: 800;
    }

    .kp-empty-state p {
        max-width: 520px;
        margin: 7px auto 18px;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.5;
    }

    .kp-empty-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    /* Pagination */

    .kp-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 15px 20px;
        border-top: 1px solid #e7edef;
        background: #fbfcfd;
    }

    .kp-pagination-summary {
        color: #73868e;
        font-size: 12px;
    }

    .kp-pagination-summary strong {
        color: #415c67;
    }

    .kp-pagination-links {
        min-width: 0;
    }

    .kp-pagination-links nav {
        display: flex;
        align-items: center;
    }

    .kp-pagination-links svg {
        width: 16px;
        height: 16px;
    }

    /* Responsive */

    @media (max-width: 1500px) {
        .kp-stats-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .kp-filter-grid {
            grid-template-columns:
                minmax(220px, 1.5fr)
                repeat(3, minmax(130px, 1fr))
                auto;
        }
    }

    @media (max-width: 1050px) {
        .kp-stats-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .kp-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .kp-field-search {
            grid-column: span 2;
        }

        .kp-filter-actions {
            grid-column: 1 / -1;
            justify-content: flex-end;
        }
    }

    @media (max-width: 760px) {
        .kp-payroll-adjustments-page {
            padding: 10px 10px 24px;
        }

        .kp-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kp-header-actions {
            width: 100%;
        }

        .kp-header-actions .kp-primary-button {
            width: 100%;
        }

        .kp-page-header h1 {
            font-size: 22px;
        }

        .kp-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-filter-grid {
            grid-template-columns: 1fr;
        }

        .kp-field-search {
            grid-column: auto;
        }

        .kp-filter-actions {
            grid-column: auto;
            justify-content: stretch;
        }

        .kp-filter-actions > * {
            flex: 1;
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
        .kp-stats-grid {
            grid-template-columns: 1fr;
        }

        .kp-empty-actions {
            flex-direction: column;
        }

        .kp-empty-actions > * {
            width: 100%;
        }
    }


    /* ================================================================
       DIRECTORY FILTER LAYOUT — compact, aligned and responsive
    ================================================================ */
    .kp-payroll-adjustments-page .kp-directory-card {
        isolation: isolate;
    }

    .kp-payroll-adjustments-page .kp-card-heading {
        padding: 23px 22px 18px;
        border-bottom: 1px solid #edf1f3;
    }

    .kp-payroll-adjustments-page .kp-card-heading h2 {
        letter-spacing: -.25px;
    }

    .kp-payroll-adjustments-page .kp-filter-panel {
        margin: 18px 22px 20px;
        padding: 18px;
        border: 1px solid #dfe8eb;
        border-radius: 11px;
        background: linear-gradient(180deg, #fbfdfe 0%, #f5f9fa 100%);
        box-shadow: 0 2px 7px rgba(16, 55, 68, .035);
    }

    .kp-payroll-adjustments-page .kp-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        align-items: end;
        gap: 14px 13px;
        width: 100%;
    }

    .kp-payroll-adjustments-page .kp-field,
    .kp-payroll-adjustments-page .kp-field-search {
        min-width: 0;
        grid-column: auto;
    }

    .kp-payroll-adjustments-page .kp-field-search {
        grid-column: span 2;
    }

    .kp-payroll-adjustments-page .kp-field label {
        margin-bottom: 7px;
        color: #405b66;
        font-size: 12px;
        font-weight: 750;
        letter-spacing: .15px;
    }

    .kp-payroll-adjustments-page .kp-field input,
    .kp-payroll-adjustments-page .kp-field select {
        display: block;
        width: 100%;
        min-width: 0;
        height: 42px;
        border: 1px solid #cfdbdf;
        border-radius: 8px;
        color: #243f49;
        background-color: #fff;
        font-size: 13px;
        box-shadow: 0 1px 2px rgba(17, 52, 64, .025);
    }

    .kp-payroll-adjustments-page .kp-field input:hover,
    .kp-payroll-adjustments-page .kp-field select:hover {
        border-color: #aabfc7;
    }

    .kp-payroll-adjustments-page .kp-field input:focus,
    .kp-payroll-adjustments-page .kp-field select:focus {
        border-color: #478092;
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
    }

    .kp-payroll-adjustments-page .kp-filter-actions {
        grid-column: 1 / -1;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        width: 100%;
        margin: 3px 0 0;
        padding-top: 13px;
        border-top: 1px solid #e3ebee;
    }

    .kp-payroll-adjustments-page .kp-filter-button,
    .kp-payroll-adjustments-page .kp-clear-button {
        position: static;
        flex: 0 0 auto;
        min-width: 108px;
        width: auto;
        min-height: 40px;
        margin: 0;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1;
        white-space: nowrap;
    }

    .kp-payroll-adjustments-page .kp-filter-button {
        color: #fff;
        background: #0d4154;
        border: 1px solid #0d4154;
        box-shadow: 0 3px 7px rgba(13, 65, 84, .13);
    }

    .kp-payroll-adjustments-page .kp-filter-button:hover {
        color: #fff;
        background: #083344;
        border-color: #083344;
        box-shadow: 0 5px 10px rgba(13, 65, 84, .17);
        transform: translateY(-1px);
    }

    .kp-payroll-adjustments-page .kp-clear-button {
        color: #4c626c;
        background: #fff;
        border: 1px solid #cbd9de;
    }

    .kp-payroll-adjustments-page .kp-clear-button:hover {
        color: #0d4154;
        background: #edf5f7;
        border-color: #a9c4cd;
    }

    .kp-payroll-adjustments-page .kp-record-count {
        padding: 8px 12px;
        border-color: #c9dfe6;
        background: #edf6f8;
        white-space: nowrap;
    }

    .kp-payroll-adjustments-page .kp-table-wrap {
        border-top: 1px solid #e4ecef;
    }

    .kp-payroll-adjustments-page .kp-data-table th {
        padding-top: 13px;
        padding-bottom: 13px;
        color: #526c76;
        background: #f4f8f9;
    }

    .kp-payroll-adjustments-page .kp-data-table tbody tr:nth-child(even) {
        background: #fcfdfd;
    }

    .kp-payroll-adjustments-page .kp-data-table tbody tr:hover {
        background: #f1f8fa;
    }

    /* Distinct but restrained colors for the summary cards */
    .kp-payroll-adjustments-page .kp-stat-card:nth-child(1) {
        --stat-color: #0d7186;
        --stat-tint: #e8f6f8;
        --stat-border: #c5e7ec;
    }

    .kp-payroll-adjustments-page .kp-stat-card:nth-child(2) {
        --stat-color: #238258;
        --stat-tint: #eaf7ef;
        --stat-border: #c9e8d5;
    }

    .kp-payroll-adjustments-page .kp-stat-card:nth-child(3) {
        --stat-color: #2563a6;
        --stat-tint: #edf4ff;
        --stat-border: #d1e1f8;
    }

    .kp-payroll-adjustments-page .kp-stat-card:nth-child(4) {
        --stat-color: #8051a5;
        --stat-tint: #f5effb;
        --stat-border: #e4d5f1;
    }

    .kp-payroll-adjustments-page .kp-stat-card:nth-child(5) {
        --stat-color: #c14f4f;
        --stat-tint: #fff0f0;
        --stat-border: #f2d0d0;
    }

    .kp-payroll-adjustments-page .kp-stat-card:nth-child(6) {
        --stat-color: #b7791f;
        --stat-tint: #fff7e8;
        --stat-border: #f0dfb9;
    }

    .kp-payroll-adjustments-page .kp-stat-card:nth-child(7) {
        --stat-color: #5265a8;
        --stat-tint: #eff1ff;
        --stat-border: #d8dcf8;
    }

    .kp-payroll-adjustments-page .kp-stat-card .kp-stat-accent {
        background: var(--stat-color, #0d4154);
    }

    .kp-payroll-adjustments-page .kp-stat-card .kp-stat-value {
        color: var(--stat-color, #0d4154);
    }

    .kp-payroll-adjustments-page .kp-stat-card .kp-stat-icon {
        color: var(--stat-color, #0d4154);
        background: var(--stat-tint, #eaf4f7);
        border: 1px solid var(--stat-border, #dce5e9);
    }

    .kp-payroll-adjustments-page .kp-stat-card::after {
        background: var(--stat-color, #0d4154);
        opacity: .18;
    }

    @media (max-width: 1250px) {
        .kp-payroll-adjustments-page .kp-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .kp-payroll-adjustments-page .kp-field-search {
            grid-column: span 2;
        }
    }

    @media (max-width: 760px) {
        .kp-payroll-adjustments-page .kp-card-heading {
            padding: 19px 15px 15px;
        }

        .kp-payroll-adjustments-page .kp-filter-panel {
            margin: 14px 12px 16px;
            padding: 13px;
        }

        .kp-payroll-adjustments-page .kp-filter-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        .kp-payroll-adjustments-page .kp-field-search {
            grid-column: 1;
        }

        .kp-payroll-adjustments-page .kp-filter-actions {
            grid-column: 1;
            justify-content: flex-start;
        }

        .kp-payroll-adjustments-page .kp-filter-actions > * {
            flex: 0 0 auto;
            width: auto;
        }
    }

</style>

</x-app-layout>
