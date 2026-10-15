<x-app-layout title="Add PAYE Tax Band">

<div class="ptb-page">
{{-- ================================================================
     PAGE HEADER
================================================================= --}}
<div class="ptb-header">

    <div>
        <div class="ptb-breadcrumb">
            <a href="{{ route('paye-tax-bands.index') }}">
                PAYE Tax Bands
            </a>

            <span>/</span>

            <strong>Add Tax Band</strong>
        </div>

        <div class="ptb-title-row">

            <div class="ptb-title-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M12 3v18"/>
                    <path d="M17 7.5c0-1.7-2.2-3-5-3s-5 1.3-5 3 2.2 3 5 3 5 1.3 5 3-2.2 3-5 3-5-1.3-5-3"/>
                </svg>
            </div>

            <div>
                <h1>Add PAYE Tax Band</h1>

                <p>
                    Configure a PAYE taxable-income band, its statutory
                    tax rate and the period in which the configuration applies.
                </p>
            </div>

        </div>
    </div>

    <a
        href="{{ route('paye-tax-bands.index') }}"
        class="ptb-btn ptb-btn-light"
    >
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>

        Back to PAYE Bands
    </a>

</div>


{{-- ================================================================
     VALIDATION ERRORS
================================================================= --}}
@if($errors->any())

    <div class="ptb-alert ptb-alert-error">

        <div class="ptb-alert-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>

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


{{-- ================================================================
     INFORMATION BANNER
================================================================= --}}
<div class="ptb-info-banner">

    <div class="ptb-info-icon">
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
        </svg>
    </div>

    <div>

        <strong>PAYE bands are progressive</strong>

        <p>
            PAYE is calculated progressively across the applicable
            taxable-income bands. Keep active bands properly ordered,
            avoid overlapping ranges and use effective dates when
            introducing new statutory configurations.
        </p>

    </div>

</div>


{{-- ================================================================
     FORM
================================================================= --}}
<form
    method="POST"
    action="{{ route('paye-tax-bands.store') }}"
    id="payeTaxBandForm"
>

    @csrf

    <div class="ptb-layout">

        {{-- ========================================================
             MAIN FORM
        ========================================================= --}}
        <div class="ptb-main">

            {{-- ====================================================
                 TAX BAND DETAILS
            ===================================================== --}}
            <div class="ptb-card">

                <div class="ptb-card-header">

                    <div class="ptb-card-heading">

                        <span class="ptb-section-number">
                            01
                        </span>

                        <div>

                            <span class="ptb-section-kicker">
                                PAYE CONFIGURATION
                            </span>

                            <h2>Tax Band Details</h2>

                            <p>
                                Define the taxable income range and
                                statutory PAYE rate.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="ptb-card-body">

                    <div class="ptb-grid ptb-grid-2">

                        {{-- Tax Band Name --}}
                        <div class="ptb-field ptb-field-full">

                            <label for="name">

                                Tax Band Name

                                <span class="ptb-required">*</span>

                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="e.g. First KSh 24,000"
                                maxlength="255"
                                required
                                autofocus
                            >

                            <span class="ptb-help">
                                Use a clear description that identifies
                                this tax band.
                            </span>

                            @error('name')
                                <span class="ptb-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        {{-- Minimum --}}
                        <div class="ptb-field">

                            <label for="minimum_amount">

                                Minimum Taxable Amount

                                <span class="ptb-required">*</span>

                            </label>

                            <div class="ptb-money-input">

                                <span>KSh</span>

                                <input
                                    type="number"
                                    id="minimum_amount"
                                    name="minimum_amount"
                                    value="{{ old('minimum_amount', '0.00') }}"
                                    min="0"
                                    step="0.01"
                                    placeholder="0.00"
                                    required
                                >

                            </div>

                            <span class="ptb-help">
                                Lower taxable-income boundary for this band.
                            </span>

                            @error('minimum_amount')
                                <span class="ptb-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        {{-- Maximum --}}
                        <div class="ptb-field">

                            <label for="maximum_amount">
                                Maximum Taxable Amount
                            </label>

                            <div class="ptb-money-input">

                                <span>KSh</span>

                                <input
                                    type="number"
                                    id="maximum_amount"
                                    name="maximum_amount"
                                    value="{{ old('maximum_amount') }}"
                                    min="0"
                                    step="0.01"
                                    placeholder="No upper limit"
                                >

                            </div>

                            <span class="ptb-help">
                                Leave blank when this is an open-ended band.
                            </span>

                            @error('maximum_amount')
                                <span class="ptb-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        {{-- Tax Rate --}}
                        <div class="ptb-field">

                            <label for="tax_rate">

                                PAYE Tax Rate

                                <span class="ptb-required">*</span>

                            </label>

                            <div class="ptb-percent-input">

                                <input
                                    type="number"
                                    id="tax_rate"
                                    name="tax_rate"
                                    value="{{ old('tax_rate') }}"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    placeholder="10.00"
                                    required
                                >

                                <span>%</span>

                            </div>

                            <span class="ptb-help">
                                Statutory percentage applied to taxable
                                income in this band.
                            </span>

                            @error('tax_rate')
                                <span class="ptb-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        {{-- Calculation Order --}}
                        <div class="ptb-field">

                            <label for="sort_order">

                                Calculation Order

                                <span class="ptb-required">*</span>

                            </label>

                            <input
                                type="number"
                                id="sort_order"
                                name="sort_order"
                                value="{{ old('sort_order', 1) }}"
                                min="1"
                                step="1"
                                required
                            >

                            <span class="ptb-help">
                                Determines the order in which PAYE bands
                                are evaluated.
                            </span>

                            @error('sort_order')
                                <span class="ptb-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>


                    {{-- BAND PREVIEW --}}
                    <div class="ptb-band-preview">

                        <div class="ptb-band-preview-icon">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M4 19V5"/>
                                <path d="M4 19h16"/>
                                <path d="M7 15l3-4 3 2 5-7"/>
                            </svg>

                        </div>

                        <div class="ptb-band-preview-content">

                            <span>
                                BAND PREVIEW
                            </span>

                            <strong id="bandPreview">
                                KSh 0.00+
                            </strong>

                            <small id="ratePreview">
                                PAYE rate: 0.00%
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ====================================================
                 EFFECTIVE PERIOD
            ===================================================== --}}
            <div class="ptb-card">

                <div class="ptb-card-header">

                    <div class="ptb-card-heading">

                        <span class="ptb-section-number">
                            02
                        </span>

                        <div>

                            <span class="ptb-section-kicker">
                                EFFECTIVE PERIOD
                            </span>

                            <h2>Statutory Configuration Dates</h2>

                            <p>
                                Define when this PAYE tax band becomes
                                applicable.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="ptb-card-body">

                    <div class="ptb-grid ptb-grid-2">

                        {{-- Effective From --}}
                        <div class="ptb-field">

                            <label for="effective_from">

                                Effective From

                                <span class="ptb-required">*</span>

                            </label>

                            <input
                                type="date"
                                id="effective_from"
                                name="effective_from"
                                value="{{ old('effective_from', now()->format('Y-m-d')) }}"
                                required
                            >

                            <span class="ptb-help">
                                Date from which this PAYE band becomes applicable.
                            </span>

                            @error('effective_from')
                                <span class="ptb-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        {{-- Effective To --}}
                        <div class="ptb-field">

                            <label for="effective_to">
                                Effective To
                            </label>

                            <input
                                type="date"
                                id="effective_to"
                                name="effective_to"
                                value="{{ old('effective_to') }}"
                            >

                            <span class="ptb-help">
                                Leave blank when the configuration has no
                                planned end date.
                            </span>

                            @error('effective_to')
                                <span class="ptb-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>


                    <div class="ptb-date-note">

                        <div class="ptb-date-note-icon">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18"
                                      rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>

                        </div>

                        <div>

                            <strong>
                                Preserve historical PAYE configurations
                            </strong>

                            <p>
                                When statutory rates change, create a new
                                effective configuration rather than changing
                                historical records used by previous payrolls.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ====================================================
                 STATUS
            ===================================================== --}}
            <div class="ptb-card">

                <div class="ptb-card-header">

                    <div class="ptb-card-heading">

                        <span class="ptb-section-number">
                            03
                        </span>

                        <div>

                            <span class="ptb-section-kicker">
                                AVAILABILITY
                            </span>

                            <h2>Band Status</h2>

                            <p>
                                Control whether this PAYE band can be used
                                by the payroll calculation engine.
                            </p>

                        </div>

                    </div>

                </div>


                <div class="ptb-card-body">

                    <input
                        type="hidden"
                        name="is_active"
                        value="0"
                    >

                    <label class="ptb-active-option">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', true))
                        >

                        <span class="ptb-checkbox-ui"></span>

                        <span class="ptb-active-content">

                            <strong>
                                Activate this PAYE tax band
                            </strong>

                            <small>
                                Active bands can be selected by the PAYE
                                calculation engine when the payroll date
                                falls within their effective period.
                            </small>

                        </span>

                    </label>

                    @error('is_active')
                        <span class="ptb-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>


            {{-- ====================================================
                 MOBILE / MAIN ACTIONS
            ===================================================== --}}
            <div class="ptb-main-actions">

                <a
                    href="{{ route('paye-tax-bands.index') }}"
                    class="ptb-btn ptb-btn-light"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="ptb-btn ptb-btn-primary"
                >

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>

                    Save PAYE Tax Band

                </button>

            </div>

        </div>


        {{-- ========================================================
             SIDEBAR
        ========================================================= --}}
        <aside class="ptb-sidebar">

            {{-- ====================================================
                 LIVE SUMMARY
            ===================================================== --}}
            <div class="ptb-card ptb-sidebar-card">

                <div class="ptb-sidebar-heading">

                    <span class="ptb-section-kicker">
                        CONFIGURATION
                    </span>

                    <h2>Band Summary</h2>

                </div>


                <div class="ptb-summary">

                    <div class="ptb-summary-row">

                        <span>
                            Band
                        </span>

                        <strong id="summaryName">
                            New PAYE Band
                        </strong>

                    </div>


                    <div class="ptb-summary-row">

                        <span>
                            Taxable Range
                        </span>

                        <strong id="summaryRange">
                            KSh 0.00+
                        </strong>

                    </div>


                    <div class="ptb-summary-row">

                        <span>
                            PAYE Rate
                        </span>

                        <strong id="summaryRate">
                            0.00%
                        </strong>

                    </div>


                    <div class="ptb-summary-row">

                        <span>
                            Calculation Order
                        </span>

                        <strong id="summaryOrder">
                            1
                        </strong>

                    </div>


                    <div class="ptb-summary-row">

                        <span>
                            Effective From
                        </span>

                        <strong id="summaryEffectiveFrom">
                            Not set
                        </strong>

                    </div>


                    <div class="ptb-summary-row">

                        <span>
                            Status
                        </span>

                        <strong>
                            <span
                                class="ptb-status ptb-status-active"
                                id="summaryStatus"
                            >
                                Active
                            </span>
                        </strong>

                    </div>

                </div>

            </div>


            {{-- ====================================================
                 GUIDANCE
            ===================================================== --}}
            <div class="ptb-card ptb-sidebar-card">

                <div class="ptb-sidebar-heading">

                    <span class="ptb-section-kicker">
                        GUIDANCE
                    </span>

                    <h2>PAYE Configuration Guidance</h2>

                </div>


                <div class="ptb-guidance">

                    <div class="ptb-guidance-item">

                        <div class="ptb-guidance-icon">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M4 6h16"/>
                                <path d="M4 12h16"/>
                                <path d="M4 18h16"/>
                            </svg>

                        </div>

                        <div>

                            <strong>
                                Progressive Bands
                            </strong>

                            <p>
                                PAYE is calculated progressively across
                                the applicable taxable-income bands.
                            </p>

                        </div>

                    </div>


                    <div class="ptb-guidance-item">

                        <div class="ptb-guidance-icon">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="17"
                                      rx="2"/>
                                <path d="M8 2v4"/>
                                <path d="M16 2v4"/>
                                <path d="M3 10h18"/>
                            </svg>

                        </div>

                        <div>

                            <strong>
                                Effective Dates
                            </strong>

                            <p>
                                Use effective dates to introduce new
                                statutory configurations without changing
                                historical records.
                            </p>

                        </div>

                    </div>


                    <div class="ptb-guidance-item">

                        <div class="ptb-guidance-icon">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>

                        </div>

                        <div>

                            <strong>
                                Preserve History
                            </strong>

                            <p>
                                Deactivate outdated bands instead of
                                deleting them from the system.
                            </p>

                        </div>

                    </div>


                    <div class="ptb-guidance-item">

                        <div class="ptb-guidance-icon">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 11v5"/>
                                <path d="M12 8h.01"/>
                            </svg>

                        </div>

                        <div>

                            <strong>
                                Personal Relief
                            </strong>

                            <p>
                                Personal relief is configured separately
                                from PAYE tax bands.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ====================================================
                 CURRENT KENYA BANDS
            ===================================================== --}}
            <div class="ptb-card ptb-sidebar-card">

                <div class="ptb-sidebar-heading">

                    <span class="ptb-section-kicker">
                        REFERENCE
                    </span>

                    <h2>Current Kenya PAYE Bands</h2>

                </div>


                <div class="ptb-reference-list">

                    <div class="ptb-reference-item">

                        <div>

                            <strong>
                                First KSh 24,000
                            </strong>

                            <small>
                                First taxable-income band
                            </small>

                        </div>

                        <span>
                            10%
                        </span>

                    </div>


                    <div class="ptb-reference-item">

                        <div>

                            <strong>
                                Next KSh 8,333
                            </strong>

                            <small>
                                Second taxable-income band
                            </small>

                        </div>

                        <span>
                            25%
                        </span>

                    </div>


                    <div class="ptb-reference-item">

                        <div>

                            <strong>
                                Next KSh 467,667
                            </strong>

                            <small>
                                Third taxable-income band
                            </small>

                        </div>

                        <span>
                            30%
                        </span>

                    </div>


                    <div class="ptb-reference-item">

                        <div>

                            <strong>
                                Next KSh 300,000
                            </strong>

                            <small>
                                Fourth taxable-income band
                            </small>

                        </div>

                        <span>
                            32.5%
                        </span>

                    </div>


                    <div class="ptb-reference-item">

                        <div>

                            <strong>
                                Above KSh 800,000
                            </strong>

                            <small>
                                Open-ended taxable-income band
                            </small>

                        </div>

                        <span>
                            35%
                        </span>

                    </div>

                </div>

            </div>


            {{-- ====================================================
                 ACTIONS
            ===================================================== --}}
            <div class="ptb-action-card">

                <button
                    type="submit"
                    class="ptb-btn ptb-btn-primary ptb-submit"
                >

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>

                    Save PAYE Tax Band

                </button>


                <a
                    href="{{ route('paye-tax-bands.index') }}"
                    class="ptb-btn ptb-btn-light ptb-submit"
                >
                    Cancel
                </a>

            </div>

        </aside>

    </div>

</form>

</div>

{{-- ================================================================
STYLES
================================================================= --}}

<style>

    :root {
        --ptb-primary: #0d4154;
        --ptb-primary-dark: #092f3d;
        --ptb-primary-deep: #062734;
        --ptb-primary-soft: #eaf3f6;
        --ptb-primary-soft-2: #f3f8fa;

        --ptb-text: #18252b;
        --ptb-muted: #68777d;
        --ptb-border: #d8e3e7;
        --ptb-border-dark: #c6d5da;
        --ptb-white: #ffffff;

        --ptb-danger: #b42318;
        --ptb-danger-bg: #fff0ee;

        --ptb-success: #176b45;
        --ptb-success-bg: #e9f6ef;

        --ptb-shadow:
            0 8px 22px rgba(13, 65, 84, .075),
            0 2px 5px rgba(13, 65, 84, .035);

        --ptb-shadow-hover:
            0 12px 28px rgba(13, 65, 84, .11),
            0 3px 7px rgba(13, 65, 84, .045);
    }


    /* ================================================================
       BASE
    ================================================================= */

    .ptb-page,
    .ptb-page * {
        box-sizing: border-box;
    }

    .ptb-page {
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 12px 16px 30px;
        color: var(--ptb-text);
        font-size: 16px;
        line-height: 1.45;
    }


    /* ================================================================
       HEADER
    ================================================================= */

    .ptb-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 17px;
    }

    .ptb-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 8px;
        color: var(--ptb-muted);
        font-size: 13px;
    }

    .ptb-breadcrumb a {
        color: var(--ptb-primary);
        text-decoration: none;
        font-weight: 700;
    }

    .ptb-breadcrumb a:hover {
        text-decoration: underline;
    }

    .ptb-breadcrumb strong {
        color: #59686e;
        font-weight: 650;
    }

    .ptb-title-row {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .ptb-title-icon {
        position: relative;
        width: 49px;
        height: 49px;
        flex: 0 0 49px;
        display: grid;
        place-items: center;
        color: var(--ptb-white);
        background:
            linear-gradient(
                145deg,
                #125b72 0%,
                var(--ptb-primary) 60%,
                var(--ptb-primary-dark) 100%
            );
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 12px;
        box-shadow:
            0 5px 0 var(--ptb-primary-deep),
            0 9px 18px rgba(13, 65, 84, .14);
    }

    .ptb-title-icon::after {
        content: "";
        position: absolute;
        top: 6px;
        left: 7px;
        width: 17px;
        height: 4px;
        border-radius: 99px;
        background: rgba(255,255,255,.22);
    }

    .ptb-title-icon svg {
        width: 25px;
        height: 25px;
    }

    .ptb-title-row h1 {
        margin: 0;
        font-size: 25px;
        line-height: 1.2;
        font-weight: 780;
        letter-spacing: -.35px;
    }

    .ptb-title-row p {
        margin: 4px 0 0;
        color: var(--ptb-muted);
        font-size: 15px;
    }


    /* ================================================================
       BUTTONS
    ================================================================= */

    .ptb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 14px;
        border: 1px solid transparent;
        border-radius: 8px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 680;
        cursor: pointer;
        transition:
            transform .16s ease,
            box-shadow .16s ease,
            background .16s ease,
            border-color .16s ease,
            color .16s ease;
    }

    .ptb-btn svg {
        width: 17px;
        height: 17px;
    }

    .ptb-btn-primary {
        color: var(--ptb-white);
        background:
            linear-gradient(
                145deg,
                #115a71,
                var(--ptb-primary)
            );
        border-color: var(--ptb-primary);
        box-shadow:
            0 4px 0 var(--ptb-primary-dark),
            0 8px 14px rgba(13, 65, 84, .13);
    }

    .ptb-btn-primary:hover {
        color: var(--ptb-white);
        background: var(--ptb-primary-dark);
        transform: translateY(-1px);
        box-shadow:
            0 5px 0 var(--ptb-primary-deep),
            0 10px 18px rgba(13, 65, 84, .16);
    }

    .ptb-btn-primary:active {
        transform: translateY(2px);
        box-shadow: 0 2px 0 var(--ptb-primary-deep);
    }

    .ptb-btn-light {
        color: var(--ptb-text);
        background: var(--ptb-white);
        border-color: var(--ptb-border-dark);
        box-shadow: 0 2px 5px rgba(13, 65, 84, .035);
    }

    .ptb-btn-light:hover {
        color: var(--ptb-primary);
        border-color: #a9c0c8;
        background: #f8fafb;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(13, 65, 84, .07);
    }


    /* ================================================================
       ALERT
    ================================================================= */

    .ptb-alert {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 15px;
        padding: 13px 15px;
        border: 1px solid;
        border-radius: 10px;
        font-size: 16px;
        box-shadow: 0 3px 9px rgba(13,65,84,.04);
    }

    .ptb-alert-icon {
        display: grid;
        place-items: center;
        flex: 0 0 22px;
        margin-top: 1px;
    }

    .ptb-alert-icon svg {
        width: 20px;
        height: 20px;
    }

    .ptb-alert-error {
        color: #8d2118;
        background: var(--ptb-danger-bg);
        border-color: #efc4bf;
    }

    .ptb-alert strong {
        display: block;
        margin-bottom: 4px;
    }

    .ptb-alert ul {
        margin: 4px 0 0;
        padding-left: 19px;
    }

    .ptb-alert li + li {
        margin-top: 2px;
    }


    /* ================================================================
       INFORMATION BANNER
    ================================================================= */

    .ptb-info-banner {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
        padding: 14px 16px;
        color: #16576a;
        background:
            linear-gradient(
                135deg,
                #edf7f9 0%,
                #e8f2f5 100%
            );
        border: 1px solid #c8dde4;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(13,65,84,.045);
        overflow: hidden;
    }

    .ptb-info-banner::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--ptb-primary);
    }

    .ptb-info-icon {
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
    }

    .ptb-info-icon svg {
        width: 21px;
        height: 21px;
    }

    .ptb-info-banner strong {
        display: block;
        margin-bottom: 2px;
        font-size: 16px;
        font-weight: 750;
    }

    .ptb-info-banner p {
        margin: 0;
        font-size: 15px;
        line-height: 1.5;
    }


    /* ================================================================
       LAYOUT
    ================================================================= */

    .ptb-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        align-items: start;
        gap: 16px;
    }

    .ptb-main {
        min-width: 0;
    }

    .ptb-sidebar {
        min-width: 0;
        position: sticky;
        top: 15px;
    }


    /* ================================================================
       CARDS
    ================================================================= */

    .ptb-card {
        position: relative;
        margin-bottom: 17px;
        overflow: hidden;
        background: var(--ptb-white);
        border: 1px solid var(--ptb-border);
        border-radius: 12px;
        box-shadow: var(--ptb-shadow);
        transition:
            box-shadow .18s ease,
            transform .18s ease;
    }

    .ptb-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background:
            linear-gradient(
                90deg,
                var(--ptb-primary),
                #276c80,
                var(--ptb-primary)
            );
    }

    .ptb-card::after {
        content: "";
        position: absolute;
        left: 9px;
        right: 9px;
        bottom: -5px;
        height: 8px;
        background: var(--ptb-primary);
        border-radius: 0 0 8px 8px;
        opacity: .12;
        pointer-events: none;
    }

    .ptb-card:hover {
        box-shadow: var(--ptb-shadow-hover);
    }

    .ptb-card-header {
        position: relative;
        padding: 17px 18px 16px;
        border-bottom: 1px solid #e9eff1;
        background:
            linear-gradient(
                180deg,
                #fcfdfd 0%,
                #f8fafb 100%
            );
    }

    .ptb-card-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .ptb-section-number {
        position: relative;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        color: var(--ptb-white);
        background:
            linear-gradient(
                145deg,
                #155d73,
                var(--ptb-primary)
            );
        border: 1px solid var(--ptb-primary);
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        box-shadow:
            0 3px 0 var(--ptb-primary-dark),
            0 5px 9px rgba(13,65,84,.10);
    }

    .ptb-section-number::after {
        content: "";
        position: absolute;
        top: 4px;
        left: 5px;
        width: 10px;
        height: 2px;
        border-radius: 99px;
        background: rgba(255,255,255,.28);
    }

    .ptb-section-kicker {
        display: block;
        margin-bottom: 3px;
        color: var(--ptb-primary);
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 1px;
        line-height: 1.2;
    }

    .ptb-card-heading h2 {
        margin: 0;
        font-size: 18px;
        line-height: 1.3;
        font-weight: 750;
    }

    .ptb-card-heading p {
        margin: 4px 0 0;
        color: var(--ptb-muted);
        font-size: 15px;
        line-height: 1.5;
    }

    .ptb-card-body {
        padding: 18px;
    }


    /* ================================================================
       FORM
    ================================================================= */

    .ptb-grid {
        display: grid;
        gap: 15px;
    }

    .ptb-grid-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ptb-field {
        min-width: 0;
    }

    .ptb-field-full {
        grid-column: 1 / -1;
    }

    .ptb-field label {
        display: block;
        margin-bottom: 6px;
        color: #405057;
        font-size: 16px;
        font-weight: 680;
    }

    .ptb-required {
        color: var(--ptb-danger);
    }

    .ptb-field input {
        width: 100%;
        min-height: 44px;
        padding: 9px 11px;
        color: var(--ptb-text);
        background: var(--ptb-white);
        border: 1px solid #cbd9de;
        border-radius: 8px;
        outline: none;
        font-family: inherit;
        font-size: 16px;
        transition:
            border-color .15s ease,
            box-shadow .15s ease,
            background .15s ease;
    }

    .ptb-field input:hover {
        border-color: #aebfc5;
    }

    .ptb-field input:focus {
        border-color: var(--ptb-primary);
        background: #fcfeff;
        box-shadow:
            0 0 0 3px rgba(13,65,84,.09),
            0 3px 7px rgba(13,65,84,.04);
    }

    .ptb-field input::placeholder {
        color: #9aa7ac;
    }

    .ptb-help {
        display: block;
        margin-top: 5px;
        color: var(--ptb-muted);
        font-size: 13px;
        line-height: 1.45;
    }

    .ptb-error {
        display: block;
        margin-top: 5px;
        color: var(--ptb-danger);
        font-size: 13px;
        line-height: 1.4;
        font-weight: 600;
    }


    /* ================================================================
       MONEY INPUT
    ================================================================= */

    .ptb-money-input {
        display: flex;
        align-items: stretch;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(13,65,84,.035);
    }

    .ptb-money-input > span {
        display: flex;
        align-items: center;
        padding: 0 12px;
        color: var(--ptb-primary);
        background:
            linear-gradient(
                180deg,
                #edf6f8,
                #e5f0f3
            );
        border: 1px solid #cbdde2;
        border-right: 0;
        border-radius: 8px 0 0 8px;
        font-size: 15px;
        font-weight: 800;
    }

    .ptb-money-input input {
        border-radius: 0 8px 8px 0;
        box-shadow: none;
    }


    /* ================================================================
       PERCENT INPUT
    ================================================================= */

    .ptb-percent-input {
        display: flex;
        align-items: stretch;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(13,65,84,.035);
    }

    .ptb-percent-input input {
        border-radius: 8px 0 0 8px;
        box-shadow: none;
    }

    .ptb-percent-input > span {
        display: flex;
        align-items: center;
        padding: 0 13px;
        color: var(--ptb-primary);
        background:
            linear-gradient(
                180deg,
                #edf6f8,
                #e5f0f3
            );
        border: 1px solid #cbdde2;
        border-left: 0;
        border-radius: 0 8px 8px 0;
        font-size: 15px;
        font-weight: 800;
    }


    /* ================================================================
       BAND PREVIEW
    ================================================================= */

    .ptb-band-preview {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 17px;
        padding: 13px 14px;
        color: #16576a;
        background:
            linear-gradient(
                135deg,
                #f1f8fa,
                #eaf3f6
            );
        border: 1px solid #c8dde4;
        border-left: 4px solid var(--ptb-primary);
        border-radius: 9px;
    }

    .ptb-band-preview-icon {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        color: var(--ptb-primary);
        background: #fff;
        border: 1px solid #d1e1e6;
        border-radius: 8px;
    }

    .ptb-band-preview-icon svg {
        width: 19px;
        height: 19px;
    }

    .ptb-band-preview-content {
        min-width: 0;
    }

    .ptb-band-preview-content > span {
        display: block;
        margin-bottom: 1px;
        color: var(--ptb-primary);
        font-size: 10px;
        font-weight: 850;
        letter-spacing: 1px;
    }

    .ptb-band-preview-content strong {
        display: block;
        color: var(--ptb-primary-dark);
        font-size: 17px;
        line-height: 1.25;
        font-weight: 800;
    }

    .ptb-band-preview-content small {
        display: block;
        margin-top: 2px;
        color: var(--ptb-muted);
        font-size: 13px;
    }


    /* ================================================================
       DATE NOTE
    ================================================================= */

    .ptb-date-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 16px;
        padding: 12px 13px;
        background:
            linear-gradient(
                135deg,
                #f8fafb,
                #f3f7f8
            );
        border: 1px solid #dce6e9;
        border-left: 4px solid #6b96a3;
        border-radius: 9px;
    }

    .ptb-date-note-icon {
        display: grid;
        place-items: center;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        color: var(--ptb-primary);
        background: var(--ptb-primary-soft);
        border: 1px solid #d2e3e8;
        border-radius: 7px;
    }

    .ptb-date-note-icon svg {
        width: 17px;
        height: 17px;
    }

    .ptb-date-note strong {
        display: block;
        color: #33434a;
        font-size: 15px;
        font-weight: 720;
    }

    .ptb-date-note p {
        margin: 2px 0 0;
        color: var(--ptb-muted);
        font-size: 13px;
        line-height: 1.45;
    }


    /* ================================================================
       ACTIVE CHECKBOX
    ================================================================= */

    .ptb-active-option {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px;
        background: #fbfcfc;
        border: 1px solid #d9e3e6;
        border-radius: 9px;
        cursor: pointer;
        transition:
            border-color .15s ease,
            background .15s ease,
            box-shadow .15s ease;
    }

    .ptb-active-option:hover {
        border-color: #abc1c8;
        background: #f7fafb;
        box-shadow: 0 3px 9px rgba(13,65,84,.045);
    }

    .ptb-active-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .ptb-checkbox-ui {
        width: 21px;
        height: 21px;
        flex: 0 0 21px;
        margin-top: 1px;
        border: 2px solid #b9c7cb;
        border-radius: 6px;
        background: #fff;
        transition: all .15s ease;
    }

    .ptb-active-option input:checked + .ptb-checkbox-ui {
        position: relative;
        border-color: var(--ptb-primary);
        background: var(--ptb-primary);
    }

    .ptb-active-option input:checked + .ptb-checkbox-ui::after {
        content: "";
        position: absolute;
        left: 5px;
        top: 2px;
        width: 6px;
        height: 10px;
        border: solid #fff;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
    }

    .ptb-active-option:has(input:checked) {
        border-color: #9dbac3;
        background: var(--ptb-primary-soft-2);
        box-shadow: 0 3px 9px rgba(13,65,84,.05);
    }

    .ptb-active-content strong {
        display: block;
        color: var(--ptb-text);
        font-size: 15px;
        font-weight: 720;
    }

    .ptb-active-content small {
        display: block;
        margin-top: 2px;
        color: var(--ptb-muted);
        font-size: 13px;
        line-height: 1.45;
    }


    /* ================================================================
       SIDEBAR
    ================================================================= */

    .ptb-sidebar-card {
        padding: 17px;
    }

    .ptb-sidebar .ptb-card {
        margin-bottom: 15px;
    }

    .ptb-sidebar-heading {
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid #e8eef0;
    }

    .ptb-sidebar-heading h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 750;
        line-height: 1.3;
    }


    /* ================================================================
       SUMMARY
    ================================================================= */

    .ptb-summary {
        display: grid;
        gap: 11px;
    }

    .ptb-summary-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #edf1f2;
    }

    .ptb-summary-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .ptb-summary-row > span {
        color: var(--ptb-muted);
        font-size: 13px;
    }

    .ptb-summary-row > strong {
        max-width: 60%;
        color: var(--ptb-text);
        font-size: 14px;
        font-weight: 720;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .ptb-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .ptb-status-active {
        color: var(--ptb-success);
        background: var(--ptb-success-bg);
    }

    .ptb-status-inactive {
        color: #6f7b80;
        background: #eef1f2;
    }


    /* ================================================================
       GUIDANCE
    ================================================================= */

    .ptb-guidance {
        display: grid;
        gap: 14px;
    }

    .ptb-guidance-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .ptb-guidance-icon {
        display: grid;
        place-items: center;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        color: var(--ptb-primary);
        background: var(--ptb-primary-soft);
        border: 1px solid #d2e3e8;
        border-radius: 8px;
    }

    .ptb-guidance-icon svg {
        width: 16px;
        height: 16px;
    }

    .ptb-guidance-item strong {
        display: block;
        color: #35454b;
        font-size: 14px;
        font-weight: 720;
    }

    .ptb-guidance-item p {
        margin: 2px 0 0;
        color: var(--ptb-muted);
        font-size: 13px;
        line-height: 1.45;
    }


    /* ================================================================
       REFERENCE
    ================================================================= */

    .ptb-reference-list {
        display: grid;
        gap: 8px;
    }

    .ptb-reference-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px;
        background: #fbfcfc;
        border: 1px solid #e1e9eb;
        border-radius: 8px;
    }

    .ptb-reference-item strong {
        display: block;
        color: #35454b;
        font-size: 13px;
        font-weight: 720;
    }

    .ptb-reference-item small {
        display: block;
        margin-top: 2px;
        color: var(--ptb-muted);
        font-size: 11px;
        line-height: 1.3;
    }

    .ptb-reference-item > span {
        flex: 0 0 auto;
        color: var(--ptb-primary);
        font-size: 14px;
        font-weight: 850;
    }


    /* ================================================================
       ACTION CARD
    ================================================================= */

    .ptb-action-card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 9px;
        padding: 15px;
        background:
            linear-gradient(
                145deg,
                #ffffff 0%,
                #f7fafb 100%
            );
        border: 1px solid var(--ptb-border);
        border-radius: 12px;
        box-shadow: var(--ptb-shadow);
        overflow: hidden;
    }

    .ptb-action-card::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 4px;
        background:
            linear-gradient(
                90deg,
                var(--ptb-primary),
                #2a7084,
                var(--ptb-primary)
            );
    }

    .ptb-action-card::after {
        content: "";
        position: absolute;
        left: 9px;
        right: 9px;
        bottom: -5px;
        height: 8px;
        border-radius: 0 0 8px 8px;
        background: var(--ptb-primary);
        opacity: .12;
    }

    .ptb-submit {
        position: relative;
        z-index: 1;
        width: 100%;
    }

    .ptb-main-actions {
        display: none;
    }


    /* ================================================================
       RESPONSIVE
    ================================================================= */

    @media (max-width: 1100px) {

        .ptb-layout {
            grid-template-columns: minmax(0, 1fr) 285px;
        }

    }


    @media (max-width: 850px) {

        .ptb-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .ptb-header > .ptb-btn {
            width: 100%;
        }

        .ptb-layout {
            grid-template-columns: 1fr;
        }

        .ptb-sidebar {
            position: static;
        }

        .ptb-grid-2 {
            grid-template-columns: 1fr;
        }

        .ptb-main-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            margin-bottom: 17px;
        }

    }


    @media (max-width: 600px) {

        .ptb-page {
            padding: 10px 12px 24px;
        }

        .ptb-title-row {
            align-items: flex-start;
        }

        .ptb-title-icon {
            width: 43px;
            height: 43px;
            flex-basis: 43px;
            border-radius: 10px;
        }

        .ptb-title-row h1 {
            font-size: 22px;
        }

        .ptb-title-row p {
            font-size: 14px;
        }

        .ptb-card-header,
        .ptb-card-body {
            padding: 14px;
        }

        .ptb-card-heading {
            gap: 10px;
        }

        .ptb-section-number {
            width: 31px;
            height: 31px;
            flex-basis: 31px;
        }

        .ptb-card-heading h2 {
            font-size: 17px;
        }

        .ptb-info-banner {
            align-items: flex-start;
        }

        .ptb-main-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .ptb-main-actions .ptb-btn {
            width: 100%;
        }

        .ptb-summary-row {
            gap: 8px;
        }

        .ptb-summary-row > strong {
            max-width: 55%;
        }

    }

</style>

{{-- ================================================================
JAVASCRIPT
================================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const nameInput =
        document.getElementById('name');

    const minimumInput =
        document.getElementById('minimum_amount');

    const maximumInput =
        document.getElementById('maximum_amount');

    const rateInput =
        document.getElementById('tax_rate');

    const orderInput =
        document.getElementById('sort_order');

    const effectiveFromInput =
        document.getElementById('effective_from');

    const effectiveToInput =
        document.getElementById('effective_to');

    const activeInput =
        document.querySelector('input[name="is_active"][type="checkbox"]');


    const bandPreview =
        document.getElementById('bandPreview');

    const ratePreview =
        document.getElementById('ratePreview');

    const summaryName =
        document.getElementById('summaryName');

    const summaryRange =
        document.getElementById('summaryRange');

    const summaryRate =
        document.getElementById('summaryRate');

    const summaryOrder =
        document.getElementById('summaryOrder');

    const summaryEffectiveFrom =
        document.getElementById('summaryEffectiveFrom');

    const summaryStatus =
        document.getElementById('summaryStatus');


    function formatMoney(value) {

        const number = parseFloat(value);

        if (isNaN(number)) {
            return '0.00';
        }

        return new Intl.NumberFormat('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(number);

    }


    function getRange() {

        const minimum =
            parseFloat(minimumInput.value);

        const maximumValue =
            maximumInput.value.trim();


        if (isNaN(minimum)) {
            return 'KSh 0.00+';
        }


        if (maximumValue === '') {

            return 'KSh ' +
                formatMoney(minimum) +
                '+';

        }


        const maximum =
            parseFloat(maximumValue);


        if (isNaN(maximum)) {

            return 'KSh ' +
                formatMoney(minimum) +
                '+';

        }


        return 'KSh ' +
            formatMoney(minimum) +
            ' – KSh ' +
            formatMoney(maximum);

    }


    function updateName() {

        const value =
            nameInput.value.trim();

        summaryName.textContent =
            value || 'New PAYE Band';

    }


    function updateRange() {

        const range =
            getRange();

        bandPreview.textContent =
            range;

        summaryRange.textContent =
            range;

    }


    function updateRate() {

        const rate =
            parseFloat(rateInput.value);

        const formatted =
            isNaN(rate)
                ? '0.00%'
                : formatMoney(rate) + '%';


        ratePreview.textContent =
            'PAYE rate: ' + formatted;

        summaryRate.textContent =
            formatted;

    }


    function updateOrder() {

        summaryOrder.textContent =
            orderInput.value.trim() || 'Not set';

    }


    function updateEffectiveFrom() {

        const value =
            effectiveFromInput.value;


        if (!value) {

            summaryEffectiveFrom.textContent =
                'Not set';

            return;
        }


        const date =
            new Date(value + 'T00:00:00');


        if (isNaN(date.getTime())) {

            summaryEffectiveFrom.textContent =
                value;

            return;
        }


        summaryEffectiveFrom.textContent =
            date.toLocaleDateString(
                'en-KE',
                {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }
            );

    }


    function updateStatus() {

        if (activeInput.checked) {

            summaryStatus.textContent =
                'Active';

            summaryStatus.classList.remove(
                'ptb-status-inactive'
            );

            summaryStatus.classList.add(
                'ptb-status-active'
            );

        } else {

            summaryStatus.textContent =
                'Inactive';

            summaryStatus.classList.remove(
                'ptb-status-active'
            );

            summaryStatus.classList.add(
                'ptb-status-inactive'
            );

        }

    }


    function syncEffectiveDates() {

        if (!effectiveFromInput || !effectiveToInput) {
            return;
        }


        effectiveToInput.min =
            effectiveFromInput.value || '';


        if (
            effectiveFromInput.value &&
            effectiveToInput.value &&
            effectiveToInput.value <
            effectiveFromInput.value
        ) {

            effectiveToInput.setCustomValidity(
                'Effective To cannot be earlier than Effective From.'
            );

        } else {

            effectiveToInput.setCustomValidity('');

        }

    }


    nameInput.addEventListener(
        'input',
        updateName
    );

    minimumInput.addEventListener(
        'input',
        updateRange
    );

    maximumInput.addEventListener(
        'input',
        updateRange
    );

    rateInput.addEventListener(
        'input',
        updateRate
    );

    orderInput.addEventListener(
        'input',
        updateOrder
    );

    effectiveFromInput.addEventListener(
        'change',
        function () {
            updateEffectiveFrom();
            syncEffectiveDates();
        }
    );

    effectiveToInput.addEventListener(
        'change',
        syncEffectiveDates
    );

    activeInput.addEventListener(
        'change',
        updateStatus
    );


    document
        .getElementById('payeTaxBandForm')
        .addEventListener('submit', function (event) {

            syncEffectiveDates();


            if (
                effectiveFromInput.value &&
                effectiveToInput.value &&
                effectiveToInput.value <
                effectiveFromInput.value
            ) {

                event.preventDefault();

                effectiveToInput.setCustomValidity(
                    'Effective To cannot be earlier than Effective From.'
                );

                effectiveToInput.reportValidity();

                return;
            }


            effectiveToInput.setCustomValidity('');

        });


    updateName();
    updateRange();
    updateRate();
    updateOrder();
    updateEffectiveFrom();
    updateStatus();
    syncEffectiveDates();

});

</script>

</x-app-layout>
