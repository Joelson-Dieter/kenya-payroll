<x-app-layout title="{{ $payrollAdjustment->name }}">
    <div class="kp-adjustment-show-page">

        {{-- ============================================================
            PAGE HEADER
        ============================================================= --}}
        <div class="kp-page-header">

            <div class="kp-header-copy">

                <div class="kp-breadcrumb">
                    <a href="{{ route('payroll-adjustments.index') }}">
                        Payroll Adjustments
                    </a>

                    <span>/</span>

                    <strong>{{ $payrollAdjustment->name }}</strong>
                </div>

                <div class="kp-title-row">

                    <div class="kp-title-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="M12 5v14"/>
                        </svg>
                    </div>

                    <div class="kp-title-content">

                        <div class="kp-title-meta">

                            <span class="kp-code">
                                {{ $payrollAdjustment->code }}
                            </span>

                            <span class="kp-type-badge {{ $payrollAdjustment->type_badge_class }}">
                                {{ $payrollAdjustment->type_label }}
                            </span>

                            @if($payrollAdjustment->isActive())
                                <span class="kp-status-badge kp-status-active">
                                    <span class="kp-status-dot"></span>
                                    Active
                                </span>
                            @else
                                <span class="kp-status-badge kp-status-inactive">
                                    <span class="kp-status-dot"></span>
                                    Inactive
                                </span>
                            @endif

                        </div>

                        <h1>{{ $payrollAdjustment->name }}</h1>

                        <p>
                            Payroll adjustment definition, calculation rules
                            and statutory treatment.
                        </p>

                    </div>

                </div>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('payroll-adjustments.index') }}"
                    class="kp-secondary-button"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>

                    Back
                </a>

                <a
                    href="{{ route('payroll-adjustments.edit', $payrollAdjustment) }}"
                    class="kp-primary-button"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                    </svg>

                    Edit Adjustment
                </a>

            </div>

        </div>

        {{-- ============================================================
            FLASH MESSAGES
        ============================================================= --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">

                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                </div>

                <div class="kp-alert-content">
                    <strong>Success</strong>
                    <p>{{ session('success') }}</p>
                </div>

            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">

                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5M12 17h.01"/>
                    </svg>
                </div>

                <div class="kp-alert-content">
                    <strong>Action could not be completed</strong>
                    <p>{{ session('error') }}</p>
                </div>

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

                <div class="kp-alert-content">
                    <strong>Information</strong>
                    <p>{{ session('info') }}</p>
                </div>

            </div>
        @endif

        {{-- ============================================================
            MAIN LAYOUT
        ============================================================= --}}
        <div class="kp-show-layout">

            {{-- ========================================================
                MAIN COLUMN
            ========================================================= --}}
            <main class="kp-main-column">

                {{-- ====================================================
                    OVERVIEW
                ===================================================== --}}
                <section class="kp-card">

                    <div class="kp-card-topline"></div>

                    <div class="kp-card-header">

                        <div class="kp-section-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 5h16v14H4z"/>
                                <path d="M8 9h8M8 13h6M8 17h4"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                ADJUSTMENT DEFINITION
                            </span>

                            <h2>Overview</h2>

                            <p>
                                Core information about this payroll adjustment.
                            </p>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-overview-grid">

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">
                                    Adjustment Name
                                </span>

                                <strong>
                                    {{ $payrollAdjustment->name }}
                                </strong>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">
                                    Adjustment Code
                                </span>

                                <strong class="kp-monospace">
                                    {{ $payrollAdjustment->code }}
                                </strong>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">
                                    Adjustment Type
                                </span>

                                <strong>
                                    {{ $payrollAdjustment->type_label }}
                                </strong>
                            </div>

                            <div class="kp-detail-item">
                                <span class="kp-detail-label">
                                    Status
                                </span>

                                <strong>
                                    @if($payrollAdjustment->isActive())
                                        <span class="kp-inline-status active">
                                            <span class="kp-inline-dot"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="kp-inline-status inactive">
                                            <span class="kp-inline-dot"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </strong>
                            </div>

                            <div class="kp-detail-item kp-detail-wide">

                                <span class="kp-detail-label">
                                    Description
                                </span>

                                @if($payrollAdjustment->description)
                                    <p class="kp-description">
                                        {{ $payrollAdjustment->description }}
                                    </p>
                                @else
                                    <p class="kp-empty-text">
                                        No description has been provided.
                                    </p>
                                @endif

                            </div>

                        </div>

                    </div>

                </section>

                {{-- ====================================================
                    CALCULATION CONFIGURATION
                ===================================================== --}}
                <section class="kp-card">

                    <div class="kp-card-topline kp-topline-calculation"></div>

                    <div class="kp-card-header">

                        <div class="kp-section-icon kp-icon-calculation">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 3h12v18H6z"/>
                                <path d="M9 7h6"/>
                                <path d="M9 11h2M13 11h2"/>
                                <path d="M9 15h2M13 15h2"/>
                                <path d="M9 19h6"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                PAYROLL CALCULATION
                            </span>

                            <h2>Calculation Configuration</h2>

                            <p>
                                Values and rules used when calculating this
                                adjustment during payroll processing.
                            </p>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-calculation-summary">

                            <div class="kp-calculation-main">

                                <span>Default Value</span>

                                <strong>
                                    {{ $payrollAdjustment->formatted_default_value }}
                                </strong>

                                <small>
                                    Default amount or percentage
                                </small>

                            </div>

                            <div class="kp-calculation-method">

                                <span>Calculation Method</span>

                                <strong>
                                    {{ $payrollAdjustment->calculation_type_label }}
                                </strong>

                                @if($payrollAdjustment->isFixed())
                                    <small>
                                        A fixed monetary value is applied.
                                    </small>
                                @elseif($payrollAdjustment->isPercentage())
                                    <small>
                                        Percentage is applied against the
                                        payroll calculation base.
                                    </small>
                                @else
                                    <small>
                                        Percentage is calculated from basic
                                        salary.
                                    </small>
                                @endif

                            </div>

                        </div>

                        <div class="kp-rule-grid">

                            <div class="kp-rule-item">
                                <span>Minimum Value</span>

                                <strong>
                                    @if($payrollAdjustment->minimum_value !== null)
                                        {{ $payrollAdjustment->formatted_minimum_value }}
                                    @else
                                        No minimum
                                    @endif
                                </strong>
                            </div>

                            <div class="kp-rule-item">
                                <span>Maximum Value</span>

                                <strong>
                                    @if($payrollAdjustment->maximum_value !== null)
                                        {{ $payrollAdjustment->formatted_maximum_value }}
                                    @else
                                        No maximum
                                    @endif
                                </strong>
                            </div>

                            <div class="kp-rule-item">
                                <span>Recurring</span>

                                <strong>
                                    {{ $payrollAdjustment->recurring ? 'Yes' : 'No' }}
                                </strong>
                            </div>

                            <div class="kp-rule-item">
                                <span>Display Order</span>

                                <strong>
                                    {{ number_format($payrollAdjustment->sort_order) }}
                                </strong>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- ====================================================
                    TAX & STATUTORY TREATMENT
                ===================================================== --}}
                <section class="kp-card">

                    <div class="kp-card-topline kp-topline-treatment"></div>

                    <div class="kp-card-header">

                        <div class="kp-section-icon kp-icon-treatment">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16"/>
                                <circle cx="8" cy="6" r="2"/>
                                <circle cx="15" cy="12" r="2"/>
                                <circle cx="10" cy="18" r="2"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                PAYROLL TREATMENT
                            </span>

                            <h2>Tax &amp; Statutory Treatment</h2>

                            <p>
                                Payroll treatment flags configured for this
                                adjustment.
                            </p>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-treatment-grid">

                            <div class="kp-treatment-item">

                                <div class="kp-treatment-icon {{ $payrollAdjustment->taxable ? 'is-positive' : 'is-negative' }}">
                                    @if($payrollAdjustment->taxable)
                                        <svg viewBox="0 0 24 24">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24">
                                            <path d="M6 6l12 12M18 6 6 18"/>
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <span>Taxable</span>

                                    <strong>
                                        {{ $payrollAdjustment->taxable ? 'Yes' : 'No' }}
                                    </strong>
                                </div>

                            </div>

                            <div class="kp-treatment-item">

                                <div class="kp-treatment-icon {{ $payrollAdjustment->pensionable ? 'is-positive' : 'is-negative' }}">
                                    @if($payrollAdjustment->pensionable)
                                        <svg viewBox="0 0 24 24">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24">
                                            <path d="M6 6l12 12M18 6 6 18"/>
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <span>Pensionable</span>

                                    <strong>
                                        {{ $payrollAdjustment->pensionable ? 'Yes' : 'No' }}
                                    </strong>
                                </div>

                            </div>

                            <div class="kp-treatment-item">

                                <div class="kp-treatment-icon {{ $payrollAdjustment->statutory ? 'is-positive' : 'is-negative' }}">
                                    @if($payrollAdjustment->statutory)
                                        <svg viewBox="0 0 24 24">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24">
                                            <path d="M6 6l12 12M18 6 6 18"/>
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <span>Statutory</span>

                                    <strong>
                                        {{ $payrollAdjustment->statutory ? 'Yes' : 'No' }}
                                    </strong>
                                </div>

                            </div>

                            <div class="kp-treatment-item">

                                <div class="kp-treatment-icon {{ $payrollAdjustment->recurring ? 'is-positive' : 'is-negative' }}">
                                    @if($payrollAdjustment->recurring)
                                        <svg viewBox="0 0 24 24">
                                            <path d="m5 12 4 4L19 6"/>
                                        </svg>
                                    @else
                                        <svg viewBox="0 0 24 24">
                                            <path d="M6 6l12 12M18 6 6 18"/>
                                        </svg>
                                    @endif
                                </div>

                                <div>
                                    <span>Recurring</span>

                                    <strong>
                                        {{ $payrollAdjustment->recurring ? 'Yes' : 'No' }}
                                    </strong>
                                </div>

                            </div>

                        </div>

                    </div>

                </section>

                {{-- ====================================================
                    EFFECTIVE PERIOD
                ===================================================== --}}
                <section class="kp-card">

                    <div class="kp-card-topline kp-topline-period"></div>

                    <div class="kp-card-header">

                        <div class="kp-section-icon kp-icon-period">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path d="M8 2v4M16 2v4M3 9h18"/>
                                <path d="M8 13h3M13 13h3M8 17h3"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                EFFECTIVE PERIOD
                            </span>

                            <h2>Validity Period</h2>

                            <p>
                                The period during which this adjustment
                                definition is considered effective.
                            </p>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-period-grid">

                            <div class="kp-period-item">
                                <span>Effective From</span>

                                <strong>
                                    {{ $payrollAdjustment->formatted_effective_from ?? 'Not specified' }}
                                </strong>
                            </div>

                            <div class="kp-period-arrow">
                                →
                            </div>

                            <div class="kp-period-item">
                                <span>Effective To</span>

                                <strong>
                                    {{ $payrollAdjustment->formatted_effective_to ?? 'Open ended' }}
                                </strong>
                            </div>

                        </div>

                        <div class="kp-period-status">

                            @if($payrollAdjustment->isUpcoming())

                                <span class="kp-period-badge upcoming">
                                    Upcoming
                                </span>

                                <span>
                                    This adjustment is scheduled to become
                                    effective in the future.
                                </span>

                            @elseif($payrollAdjustment->isExpired())

                                <span class="kp-period-badge expired">
                                    Expired
                                </span>

                                <span>
                                    The effective period for this adjustment
                                    has ended.
                                </span>

                            @elseif($payrollAdjustment->isEffective())

                                <span class="kp-period-badge current">
                                    Currently Effective
                                </span>

                                <span>
                                    This adjustment is currently within its
                                    effective period.
                                </span>

                            @else

                                <span class="kp-period-badge open">
                                    Open
                                </span>

                                <span>
                                    No effective period restrictions are
                                    currently configured.
                                </span>

                            @endif

                        </div>

                    </div>

                </section>

                {{-- ====================================================
                    RECORD INFORMATION
                ===================================================== --}}
                <section class="kp-card kp-record-card">

                    <div class="kp-card-header">

                        <div class="kp-section-icon kp-icon-record">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        </div>

                        <div>
                            <span class="kp-section-label">
                                RECORD INFORMATION
                            </span>

                            <h2>System Record</h2>

                            <p>
                                Audit information for this payroll definition.
                            </p>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-record-grid">

                            <div>
                                <span>Record ID</span>

                                <strong class="kp-record-id">
                                    #{{ $payrollAdjustment->id }}
                                </strong>
                            </div>

                            <div>
                                <span>Created</span>

                                <strong>
                                    {{ $payrollAdjustment->created_at?->format('d M Y, H:i') ?? '—' }}
                                </strong>
                            </div>

                            <div>
                                <span>Last Updated</span>

                                <strong>
                                    {{ $payrollAdjustment->updated_at?->format('d M Y, H:i') ?? '—' }}
                                </strong>
                            </div>

                        </div>

                    </div>

                </section>

            </main>

            {{-- ========================================================
                SIDEBAR
            ========================================================= --}}
            <aside class="kp-side-column">

                {{-- ====================================================
                    QUICK SUMMARY
                ===================================================== --}}
                <div class="kp-summary-card">

                    <div class="kp-summary-header">

                        <div class="kp-summary-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 5h16v14H4z"/>
                                <path d="M8 9h8M8 13h6M8 17h4"/>
                            </svg>
                        </div>

                        <div>
                            <span>QUICK SUMMARY</span>
                            <h3>Payroll Definition</h3>
                        </div>

                    </div>

                    <div class="kp-summary-body">

                        <div class="kp-summary-value">

                            <span>Default Value</span>

                            <strong>
                                {{ $payrollAdjustment->formatted_default_value }}
                            </strong>

                            <small>
                                {{ $payrollAdjustment->calculation_type_label }}
                            </small>

                        </div>

                        <div class="kp-summary-row">
                            <span>Type</span>

                            <strong>
                                {{ $payrollAdjustment->type_label }}
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Taxable</span>

                            <strong class="{{ $payrollAdjustment->taxable ? 'kp-value-positive' : 'kp-value-muted' }}">
                                {{ $payrollAdjustment->taxable ? 'Yes' : 'No' }}
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Pensionable</span>

                            <strong class="{{ $payrollAdjustment->pensionable ? 'kp-value-positive' : 'kp-value-muted' }}">
                                {{ $payrollAdjustment->pensionable ? 'Yes' : 'No' }}
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Statutory</span>

                            <strong class="{{ $payrollAdjustment->statutory ? 'kp-value-positive' : 'kp-value-muted' }}">
                                {{ $payrollAdjustment->statutory ? 'Yes' : 'No' }}
                            </strong>
                        </div>

                        <div class="kp-summary-row">
                            <span>Recurring</span>

                            <strong class="{{ $payrollAdjustment->recurring ? 'kp-value-positive' : 'kp-value-muted' }}">
                                {{ $payrollAdjustment->recurring ? 'Yes' : 'No' }}
                            </strong>
                        </div>

                    </div>

                </div>

                {{-- ====================================================
                    ACTIONS
                ===================================================== --}}
                <div class="kp-action-card">

                    <div class="kp-action-header">
                        <span>ACTIONS</span>
                        <h3>Manage Adjustment</h3>
                    </div>

                    <a
                        href="{{ route('payroll-adjustments.edit', $payrollAdjustment) }}"
                        class="kp-action-button kp-action-edit"
                    >
                        <span class="kp-action-button-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                            </svg>
                        </span>

                        <span class="kp-action-copy">
                            <strong>Edit Adjustment</strong>
                            <small>Modify this definition</small>
                        </span>

                        <span class="kp-action-arrow">→</span>
                    </a>

                    @if($payrollAdjustment->isActive())

                        <form
                            method="POST"
                            action="{{ route('payroll-adjustments.deactivate', $payrollAdjustment) }}"
                            onsubmit="return confirm('Are you sure you want to deactivate this payroll adjustment?');"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="kp-action-button kp-action-deactivate"
                            >
                                <span class="kp-action-button-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M6 12h12"/>
                                    </svg>
                                </span>

                                <span class="kp-action-copy">
                                    <strong>Deactivate</strong>
                                    <small>Stop future use</small>
                                </span>

                                <span class="kp-action-arrow">→</span>
                            </button>

                        </form>

                    @else

                        <form
                            method="POST"
                            action="{{ route('payroll-adjustments.activate', $payrollAdjustment) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="kp-action-button kp-action-activate"
                            >
                                <span class="kp-action-button-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                </span>

                                <span class="kp-action-copy">
                                    <strong>Activate</strong>
                                    <small>Make available for payroll</small>
                                </span>

                                <span class="kp-action-arrow">→</span>
                            </button>

                        </form>

                    @endif

                    <a
                        href="{{ route('payroll-adjustments.index') }}"
                        class="kp-action-back"
                    >
                        <span>←</span>
                        Return to all adjustments
                    </a>

                </div>

                {{-- ====================================================
                    SAFETY NOTE
                ===================================================== --}}
                <div class="kp-note-card">

                    <div class="kp-note-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 10v6M12 7h.01"/>
                        </svg>
                    </div>

                    <h3>Payroll history protection</h3>

                    <p>
                        Payroll adjustment definitions should normally be
                        deactivated rather than deleted once they have been
                        used by payroll records.
                    </p>

                    @if($payrollAdjustment->statutory)

                        <div class="kp-note-highlight">

                            <div class="kp-note-highlight-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3 4 7v5c0 5 3.4 8 8 9 4.6-1 8-4 8-9V7l-8-4Z"/>
                                    <path d="m8.5 12 2.2 2.2 4.8-5"/>
                                </svg>
                            </div>

                            <div>
                                <strong>Statutory adjustment</strong>

                                <span>
                                    This definition is protected from
                                    permanent deletion.
                                </span>
                            </div>

                        </div>

                    @endif

                </div>

            </aside>

        </div>

    </div>

    <style>
        .kp-adjustment-show-page {
            --kp-theme: #0d4154;
            --kp-theme-dark: #083344;
            --kp-theme-mid: #175b70;
            --kp-theme-light: #edf6f8;

            --kp-border: #d9e5e9;
            --kp-border-dark: #c7d7dc;

            --kp-text: #18343f;
            --kp-muted: #70848c;

            width: 100%;
            max-width: none;
            margin: 0;
            padding: 10px 16px 36px;

            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-adjustment-show-page *,
        .kp-adjustment-show-page *::before,
        .kp-adjustment-show-page *::after {
            box-sizing: border-box;
        }

        /* ============================================================
           HEADER
        ============================================================= */

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 22px;
            margin-bottom: 20px;
        }

        .kp-header-copy {
            min-width: 0;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;

            margin-bottom: 9px;

            color: #7b8e95;
            font-size: 13px;
        }

        .kp-breadcrumb a {
            color: var(--kp-theme);
            font-weight: 800;
            text-decoration: none;
        }

        .kp-breadcrumb a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb strong {
            max-width: 430px;
            overflow: hidden;

            color: #536a73;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-title-row {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .kp-title-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 50px;
            height: 50px;
            flex: 0 0 50px;

            border: 1px solid #c7dce3;
            border-radius: 13px;

            color: #fff;

            background:
                linear-gradient(
                    145deg,
                    var(--kp-theme),
                    var(--kp-theme-mid)
                );

            box-shadow:
                0 3px 0 rgba(13,65,84,.14),
                0 9px 20px rgba(13,65,84,.14);
        }

        .kp-title-icon svg {
            width: 24px;
            height: 24px;

            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-title-content {
            min-width: 0;
        }

        .kp-title-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;

            margin-bottom: 3px;
        }

        .kp-code {
            display: inline-flex;
            align-items: center;

            min-height: 24px;
            padding: 0 8px;

            border: 1px solid #d3e0e4;
            border-radius: 6px;

            color: #4c6570;
            background: #f7fafb;

            font-family:
                ui-monospace,
                SFMono-Regular,
                Menlo,
                Monaco,
                Consolas,
                monospace;

            font-size: 12px;
            font-weight: 800;
        }

        .kp-type-badge,
        .kp-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            min-height: 24px;
            padding: 0 9px;

            border-radius: 999px;

            font-size: 11px;
            font-weight: 900;
        }

        .kp-type-badge {
            color: var(--kp-theme);
            background: #e8f3f6;
        }

        .kp-status-active {
            color: #21694d;
            background: #eaf7f0;
        }

        .kp-status-inactive {
            color: #795d2d;
            background: #fbf3df;
        }

        .kp-status-dot,
        .kp-inline-dot {
            width: 6px;
            height: 6px;

            border-radius: 50%;
            background: currentColor;
        }

        .kp-page-header h1 {
            margin: 0;

            color: var(--kp-theme-dark);

            font-size: 27px;
            line-height: 1.18;
            font-weight: 850;
            letter-spacing: -.4px;
        }

        .kp-page-header p {
            margin: 5px 0 0;

            color: #6d8088;
            font-size: 16px;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;

            flex-shrink: 0;
        }

        /* ============================================================
           BUTTONS
        ============================================================= */

        .kp-secondary-button,
        .kp-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 43px;
            padding: 0 15px;

            border-radius: 8px;

            font-size: 16px;
            font-weight: 750;

            text-decoration: none;
            cursor: pointer;

            transition:
                transform .15s ease,
                box-shadow .15s ease,
                background .15s ease,
                border-color .15s ease;
        }

        .kp-secondary-button {
            color: var(--kp-theme);
            background: #fff;
            border: 1px solid var(--kp-border-dark);
        }

        .kp-secondary-button:hover {
            background: var(--kp-theme-light);
            border-color: #a9c4cd;
        }

        .kp-primary-button {
            color: #fff;

            background:
                linear-gradient(
                    145deg,
                    var(--kp-theme),
                    var(--kp-theme-mid)
                );

            border: 1px solid var(--kp-theme);

            box-shadow:
                0 3px 0 rgba(8,51,68,.15),
                0 7px 15px rgba(13,65,84,.12);
        }

        .kp-primary-button:hover {
            transform: translateY(-1px);

            background:
                linear-gradient(
                    145deg,
                    var(--kp-theme-dark),
                    var(--kp-theme)
                );

            box-shadow:
                0 4px 0 rgba(8,51,68,.14),
                0 10px 18px rgba(13,65,84,.14);
        }

        .kp-secondary-button svg,
        .kp-primary-button svg {
            width: 17px;
            height: 17px;

            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ============================================================
           ALERTS
        ============================================================= */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            margin-bottom: 17px;
            padding: 13px 15px;

            border-radius: 10px;

            box-shadow:
                0 2px 0 rgba(0,0,0,.025),
                0 5px 14px rgba(25,55,65,.035);
        }

        .kp-alert-success {
            border: 1px solid #c6e5d4;
            color: #276447;
            background: #f0faf4;
        }

        .kp-alert-error {
            border: 1px solid #efcaca;
            color: #852e2e;
            background: #fff3f3;
        }

        .kp-alert-info {
            border: 1px solid #cbdfe8;
            color: #2e6172;
            background: #f0f8fb;
        }

        .kp-alert-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 32px;
            height: 32px;
            flex: 0 0 32px;

            border-radius: 8px;

            background: rgba(255,255,255,.72);
        }

        .kp-alert-icon svg {
            width: 17px;
            height: 17px;

            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-alert-content {
            min-width: 0;
        }

        .kp-alert strong {
            display: block;
            font-size: 15px;
            font-weight: 850;
        }

        .kp-alert p {
            margin: 1px 0 0;
            font-size: 14px;
        }

        /* ============================================================
           MAIN LAYOUT
        ============================================================= */

        .kp-show-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column {
            display: flex;
            flex-direction: column;
            gap: 18px;

            min-width: 0;
        }

        .kp-side-column {
            position: sticky;
            top: 16px;

            display: flex;
            flex-direction: column;
            gap: 15px;

            min-width: 0;
        }

        /* ============================================================
           CARDS
        ============================================================= */

        .kp-card,
        .kp-summary-card,
        .kp-action-card,
        .kp-note-card {
            position: relative;
            overflow: hidden;

            border: 1px solid var(--kp-border);
            border-radius: 13px;

            background: #fff;

            box-shadow:
                0 2px 0 rgba(13,65,84,.04),
                0 7px 20px rgba(29,55,64,.055);
        }

        .kp-card::after,
        .kp-summary-card::after,
        .kp-action-card::after,
        .kp-note-card::after {
            content: "";

            position: absolute;
            left: 7px;
            right: 7px;
            bottom: -4px;

            height: 4px;

            border-radius: 0 0 10px 10px;

            background: var(--kp-theme);
            opacity: .11;
        }

        .kp-card-topline {
            height: 4px;

            background:
                linear-gradient(
                    90deg,
                    var(--kp-theme),
                    #2b7b91,
                    var(--kp-theme)
                );
        }

        .kp-topline-calculation {
            background:
                linear-gradient(
                    90deg,
                    #0d4154,
                    #337f91,
                    #0d4154
                );
        }

        .kp-topline-treatment {
            background:
                linear-gradient(
                    90deg,
                    #0d4154,
                    #45877b,
                    #0d4154
                );
        }

        .kp-topline-period {
            background:
                linear-gradient(
                    90deg,
                    #0d4154,
                    #637d91,
                    #0d4154
                );
        }

        .kp-card-header {
            display: flex;
            align-items: flex-start;
            gap: 13px;

            padding: 19px 20px 15px;

            border-bottom: 1px solid #edf1f3;
        }

        .kp-section-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 41px;
            height: 41px;
            flex: 0 0 41px;

            border: 1px solid #c9dde4;
            border-radius: 10px;

            color: var(--kp-theme);
            background: var(--kp-theme-light);
        }

        .kp-section-icon svg {
            width: 20px;
            height: 20px;

            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-icon-calculation {
            color: #176077;
            background: #edf7fa;
        }

        .kp-icon-treatment {
            color: #276c61;
            background: #eef8f5;
        }

        .kp-icon-period {
            color: #4b6679;
            background: #f1f5f7;
        }

        .kp-icon-record {
            color: #536d77;
            background: #f2f6f7;
        }

        .kp-section-label {
            display: block;

            margin-bottom: 2px;

            color: var(--kp-theme);

            font-size: 11px;
            font-weight: 900;
            letter-spacing: .75px;
        }

        .kp-card-header h2 {
            margin: 0;

            color: var(--kp-theme-dark);

            font-size: 20px;
            line-height: 1.3;
            font-weight: 850;
        }

        .kp-card-header p {
            margin: 4px 0 0;

            color: #6d8088;
            font-size: 15px;
        }

        .kp-card-body {
            padding: 20px;
        }

        /* ============================================================
           OVERVIEW
        ============================================================= */

        .kp-overview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-detail-item {
            min-width: 0;

            padding: 14px 16px;

            border-right: 1px solid #e7edef;
            border-bottom: 1px solid #e7edef;
        }

        .kp-detail-item:nth-child(2n) {
            border-right: 0;
        }

        .kp-detail-item:nth-last-child(-n + 2) {
            border-bottom: 0;
        }

        .kp-detail-wide {
            grid-column: 1 / -1;
            border-right: 0;
        }

        .kp-detail-label {
            display: block;

            margin-bottom: 4px;

            color: #809198;

            font-size: 13px;
            font-weight: 750;
        }

        .kp-detail-item strong {
            color: #304b56;
            font-size: 16px;
            font-weight: 850;
        }

        .kp-monospace {
            font-family:
                ui-monospace,
                SFMono-Regular,
                Menlo,
                Monaco,
                Consolas,
                monospace;

            letter-spacing: .3px;
        }

        .kp-inline-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            min-height: 25px;
            padding: 0 9px;

            border-radius: 999px;

            font-size: 13px;
            font-weight: 850;
        }

        .kp-inline-status.active {
            color: #21694d;
            background: #eaf7f0;
        }

        .kp-inline-status.inactive {
            color: #795d2d;
            background: #fbf3df;
        }

        .kp-description {
            margin: 0;

            color: #556e78;
            font-size: 15px;
            line-height: 1.65;
        }

        .kp-empty-text {
            margin: 0;

            color: #9aa8ad;
            font-size: 14px;
            font-style: italic;
        }

        /* ============================================================
           CALCULATION
        ============================================================= */

        .kp-calculation-summary {
            display: grid;
            grid-template-columns: 1fr 1fr;

            overflow: hidden;

            margin-bottom: 17px;

            border: 1px solid #d9e5e9;
            border-radius: 10px;

            background: #f8fbfc;
        }

        .kp-calculation-main,
        .kp-calculation-method {
            padding: 18px;
        }

        .kp-calculation-main {
            border-right: 1px solid #d9e5e9;
        }

        .kp-calculation-summary span {
            display: block;

            color: #788c94;

            font-size: 13px;
            font-weight: 750;
        }

        .kp-calculation-main strong {
            display: block;

            margin-top: 4px;

            color: var(--kp-theme-dark);

            font-size: 25px;
            line-height: 1.2;
            font-weight: 900;
            letter-spacing: -.35px;
        }

        .kp-calculation-method strong {
            display: block;

            margin-top: 5px;

            color: #304b56;

            font-size: 17px;
            font-weight: 850;
        }

        .kp-calculation-summary small {
            display: block;

            margin-top: 4px;

            color: #83959b;
            font-size: 13px;
        }

        .kp-rule-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));

            overflow: hidden;

            border: 1px solid #e0e8eb;
            border-radius: 9px;
        }

        .kp-rule-item {
            padding: 14px;

            border-right: 1px solid #e0e8eb;

            background: #fff;
        }

        .kp-rule-item:last-child {
            border-right: 0;
        }

        .kp-rule-item span {
            display: block;

            color: #809198;

            font-size: 12px;
            font-weight: 750;
        }

        .kp-rule-item strong {
            display: block;

            margin-top: 3px;

            color: #3a5660;

            font-size: 15px;
            font-weight: 850;
        }

        /* ============================================================
           TREATMENT
        ============================================================= */

        .kp-treatment-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .kp-treatment-item {
            display: flex;
            align-items: center;
            gap: 11px;

            min-height: 78px;
            padding: 12px 13px;

            border: 1px solid #d9e3e6;
            border-radius: 10px;

            background:
                linear-gradient(
                    145deg,
                    #ffffff,
                    #fbfcfd
                );

            transition:
                border-color .15s ease,
                box-shadow .15s ease,
                transform .15s ease;
        }

        .kp-treatment-item:hover {
            transform: translateY(-1px);

            border-color: #c8dce2;

            box-shadow:
                0 5px 13px rgba(13,65,84,.05);
        }

        .kp-treatment-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 36px;
            height: 36px;
            flex: 0 0 36px;

            border-radius: 9px;
        }

        .kp-treatment-icon.is-positive {
            color: #33725e;
            background: #eaf7f0;
        }

        .kp-treatment-icon.is-negative {
            color: #8b6b5d;
            background: #f8f1ed;
        }

        .kp-treatment-icon svg {
            width: 17px;
            height: 17px;

            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-treatment-item span {
            display: block;

            color: #809198;

            font-size: 13px;
            font-weight: 750;
        }

        .kp-treatment-item strong {
            display: block;

            margin-top: 2px;

            color: #304b56;

            font-size: 15px;
            font-weight: 850;
        }

        /* ============================================================
           PERIOD
        ============================================================= */

        .kp-period-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 15px;
        }

        .kp-period-item {
            padding: 15px;

            border: 1px solid #dce6e9;
            border-radius: 10px;

            background: #fafcfd;
        }

        .kp-period-item span {
            display: block;

            color: #82939a;

            font-size: 13px;
            font-weight: 750;
        }

        .kp-period-item strong {
            display: block;

            margin-top: 3px;

            color: #38545f;

            font-size: 16px;
            font-weight: 850;
        }

        .kp-period-arrow {
            color: #8ca1a9;

            font-size: 22px;
            font-weight: 750;
        }

        .kp-period-status {
            display: flex;
            align-items: center;
            gap: 9px;

            margin-top: 14px;

            color: #71858d;

            font-size: 13px;
        }

        .kp-period-badge {
            display: inline-flex;
            align-items: center;

            min-height: 25px;
            padding: 0 9px;

            border-radius: 999px;

            font-size: 12px;
            font-weight: 850;
            white-space: nowrap;
        }

        .kp-period-badge.current {
            color: #21694d;
            background: #eaf7f0;
        }

        .kp-period-badge.upcoming {
            color: #456a87;
            background: #edf5fa;
        }

        .kp-period-badge.expired {
            color: #8a4b4b;
            background: #fbeeee;
        }

        .kp-period-badge.open {
            color: #526e79;
            background: #eef3f5;
        }

        /* ============================================================
           RECORD
        ============================================================= */

        .kp-record-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .kp-record-grid > div {
            padding: 13px;

            border: 1px solid #e1e8eb;
            border-radius: 9px;

            background: #fafcfd;
        }

        .kp-record-grid span {
            display: block;

            color: #89999f;

            font-size: 12px;
            font-weight: 750;
        }

        .kp-record-grid strong {
            display: block;

            margin-top: 3px;

            color: #405a64;

            font-size: 14px;
            font-weight: 850;
        }

        .kp-record-id {
            color: var(--kp-theme) !important;
        }

        /* ============================================================
           SIDEBAR SUMMARY
        ============================================================= */

        .kp-summary-header {
            display: flex;
            align-items: center;
            gap: 11px;

            padding: 17px;

            border-bottom: 1px solid #e8eef0;
        }

        .kp-summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 40px;
            height: 40px;
            flex: 0 0 40px;

            border: 1px solid #c9dde4;
            border-radius: 10px;

            color: var(--kp-theme);
            background: var(--kp-theme-light);
        }

        .kp-summary-icon svg {
            width: 19px;
            height: 19px;

            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-summary-header span,
        .kp-action-header span {
            display: block;

            color: var(--kp-theme);

            font-size: 10px;
            font-weight: 900;
            letter-spacing: .7px;
        }

        .kp-summary-header h3,
        .kp-action-header h3 {
            margin: 1px 0 0;

            color: var(--kp-theme-dark);

            font-size: 17px;
            font-weight: 850;
        }

        .kp-summary-body {
            padding: 7px 17px 12px;
        }

        .kp-summary-value {
            padding: 13px 0 16px;

            text-align: center;

            border-bottom: 1px solid #e5edef;
        }

        .kp-summary-value span {
            display: block;

            color: #7d9097;

            font-size: 13px;
            font-weight: 750;
        }

        .kp-summary-value strong {
            display: block;

            margin-top: 2px;

            color: var(--kp-theme-dark);

            font-size: 25px;
            line-height: 1.2;
            font-weight: 900;
        }

        .kp-summary-value small {
            color: #83959b;
            font-size: 12px;
        }

        .kp-summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;

            padding: 9px 0;

            border-bottom: 1px dashed #e1e8eb;
        }

        .kp-summary-row:last-child {
            border-bottom: 0;
        }

        .kp-summary-row span {
            color: #788c94;
            font-size: 14px;
        }

        .kp-summary-row strong {
            color: #3a5660;

            font-size: 14px;
            font-weight: 850;
            text-align: right;
        }

        .kp-value-positive {
            color: #277052 !important;
        }

        .kp-value-muted {
            color: #71838a !important;
        }

        /* ============================================================
           ACTION CARD
        ============================================================= */

        .kp-action-card {
            padding: 16px;
        }

        .kp-action-header {
            padding-bottom: 12px;

            border-bottom: 1px solid #e8eef0;
        }

        .kp-action-button {
            display: flex;
            align-items: center;

            width: 100%;

            gap: 10px;
            margin-top: 9px;
            padding: 11px;

            border: 1px solid #d8e3e7;
            border-radius: 10px;

            color: inherit;
            background: #fbfcfd;

            font-family: inherit;
            text-align: left;
            text-decoration: none;

            cursor: pointer;

            transition:
                transform .15s ease,
                border-color .15s ease,
                box-shadow .15s ease,
                background .15s ease;
        }

        .kp-action-button:hover {
            transform: translateY(-1px);

            border-color: #c5d9df;

            background: #fff;

            box-shadow:
                0 5px 13px rgba(13,65,84,.07);
        }

        .kp-action-button-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 36px;
            height: 36px;
            flex: 0 0 36px;

            border-radius: 9px;
        }

        .kp-action-button-icon svg {
            width: 17px;
            height: 17px;

            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-action-copy {
            min-width: 0;
            flex: 1;
        }

        .kp-action-edit {
            color: #315c6c;
        }

        .kp-action-edit .kp-action-button-icon {
            background: #eaf4f7;
        }

        .kp-action-deactivate {
            color: #7b5b2d;
        }

        .kp-action-deactivate .kp-action-button-icon {
            background: #fbf2df;
        }

        .kp-action-activate {
            color: #28694f;
        }

        .kp-action-activate .kp-action-button-icon {
            background: #eaf7f0;
        }

        .kp-action-button strong {
            display: block;

            font-size: 14px;
            font-weight: 850;
        }

        .kp-action-button small {
            display: block;

            margin-top: 1px;

            color: #84959b;

            font-size: 12px;
        }

        .kp-action-arrow {
            color: #a1afb4;

            font-size: 17px;
            font-weight: 700;

            transition: transform .15s ease;
        }

        .kp-action-button:hover .kp-action-arrow {
            transform: translateX(2px);
        }

        .kp-action-back {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;

            margin-top: 13px;

            color: var(--kp-theme);

            font-size: 13px;
            font-weight: 750;

            text-align: center;
            text-decoration: none;
        }

        .kp-action-back:hover {
            text-decoration: underline;
        }

        /* ============================================================
           NOTE CARD
        ============================================================= */

        .kp-note-card {
            padding: 17px;

            background:
                linear-gradient(
                    145deg,
                    #f9fcfd,
                    #f1f7f9
                );
        }

        .kp-note-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 38px;
            height: 38px;

            margin-bottom: 10px;

            border: 1px solid #c9dde4;
            border-radius: 10px;

            color: var(--kp-theme);
            background: #fff;
        }

        .kp-note-icon svg {
            width: 18px;
            height: 18px;

            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-note-card h3 {
            margin: 0;

            color: var(--kp-theme-dark);

            font-size: 16px;
            font-weight: 850;
        }

        .kp-note-card p {
            margin: 6px 0 0;

            color: #6f838b;

            font-size: 13px;
            line-height: 1.6;
        }

        .kp-note-highlight {
            display: flex;
            align-items: flex-start;
            gap: 9px;

            margin-top: 12px;
            padding: 11px;

            border: 1px solid #e3d6ae;
            border-radius: 8px;

            background: #fffaf0;
        }

        .kp-note-highlight-icon {
            display: flex;
            align-items: center;
            justify-content: center;

            width: 29px;
            height: 29px;
            flex: 0 0 29px;

            border-radius: 7px;

            color: #765c2f;
            background: #f8edcf;
        }

        .kp-note-highlight-icon svg {
            width: 16px;
            height: 16px;

            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-note-highlight > div:last-child {
            min-width: 0;
        }

        .kp-note-highlight strong {
            display: block;

            color: #765c2f;

            font-size: 13px;
            font-weight: 850;
        }

        .kp-note-highlight span {
            display: block;

            margin-top: 1px;

            color: #8c7a59;

            font-size: 12px;
            line-height: 1.45;
        }

        /* ============================================================
           RESPONSIVE
        ============================================================= */

        @media (max-width: 1180px) {

            .kp-show-layout {
                grid-template-columns: minmax(0, 1fr) 315px;
            }

            .kp-rule-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-rule-item:nth-child(2) {
                border-right: 0;
            }

            .kp-rule-item:nth-child(-n + 2) {
                border-bottom: 1px solid #e0e8eb;
            }

            .kp-rule-item:nth-child(3) {
                border-right: 1px solid #e0e8eb;
            }

            .kp-rule-item:nth-child(4) {
                border-right: 0;
            }
        }

        @media (max-width: 960px) {

            .kp-show-layout {
                grid-template-columns: 1fr;
            }

            .kp-side-column {
                position: static;

                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));

                align-items: start;
            }

            .kp-note-card {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 760px) {

            .kp-adjustment-show-page {
                padding: 10px 10px 28px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-secondary-button,
            .kp-primary-button {
                flex: 1;
            }

            .kp-overview-grid,
            .kp-calculation-summary,
            .kp-treatment-grid,
            .kp-record-grid {
                grid-template-columns: 1fr;
            }

            .kp-detail-item,
            .kp-detail-item:nth-child(2n),
            .kp-detail-item:nth-last-child(-n + 2) {
                border-right: 0;
                border-bottom: 1px solid #e7edef;
            }

            .kp-detail-item:last-child {
                border-bottom: 0;
            }

            .kp-detail-wide {
                grid-column: auto;
            }

            .kp-calculation-main {
                border-right: 0;
                border-bottom: 1px solid #d9e5e9;
            }

            .kp-rule-grid {
                grid-template-columns: 1fr;
            }

            .kp-rule-item,
            .kp-rule-item:nth-child(3) {
                border-right: 0;
                border-bottom: 1px solid #e0e8eb;
            }

            .kp-rule-item:last-child {
                border-bottom: 0;
            }

            .kp-period-grid {
                grid-template-columns: 1fr;
            }

            .kp-period-arrow {
                display: none;
            }

            .kp-period-status {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-side-column {
                display: flex;
            }

            .kp-card-header,
            .kp-card-body {
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        @media (max-width: 500px) {

            .kp-title-row {
                align-items: flex-start;
            }

            .kp-title-icon {
                width: 43px;
                height: 43px;
                flex-basis: 43px;
            }

            .kp-page-header h1 {
                font-size: 23px;
            }

            .kp-header-actions {
                flex-direction: column;
            }

            .kp-secondary-button,
            .kp-primary-button {
                width: 100%;
            }

            .kp-title-meta {
                margin-bottom: 5px;
            }

            .kp-card-header h2 {
                font-size: 18px;
            }

            .kp-card-header {
                gap: 10px;
            }

            .kp-section-icon {
                width: 37px;
                height: 37px;
                flex-basis: 37px;
            }
        }
    </style>
</x-app-layout>