<x-app-layout title="Edit NITA Rate">
<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-border: #d9e5e9;
        --kp-text: #17313b;
        --kp-muted: #6b7f87;
        --kp-white: #ffffff;
        --kp-success: #1f7a52;
        --kp-success-soft: #eaf7f0;
        --kp-warning: #9a6a00;
        --kp-warning-soft: #fff8e6;
        --kp-danger: #b42318;
        --kp-danger-soft: #fff1f0;
        --kp-shadow: 0 10px 28px rgba(13, 65, 84, 0.08);
    }

    .bf-nita-edit-page {
        width: 100%;
        max-width: 100%;
        padding: 18px 20px 32px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .bf-page-header {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 20px 22px;
        margin-bottom: 18px;
        background: linear-gradient(
            135deg,
            #ffffff 0%,
            #f7fafb 58%,
            #f1f7f9 100%
        );
        border: 1px solid var(--kp-border);
        border-radius: 16px;
        box-shadow: var(--kp-shadow);
    }

    .bf-page-header::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 5px;
        background: var(--kp-primary);
    }

    .bf-header-left {
        min-width: 0;
    }

    .bf-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 8px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-breadcrumbs a {
        color: var(--kp-primary);
        text-decoration: none;
        font-weight: 600;
    }

    .bf-breadcrumbs a:hover {
        text-decoration: underline;
    }

    .bf-breadcrumb-separator {
        color: #9aabb1;
    }

    .bf-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 5px;
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .bf-page-title {
        margin: 0;
        font-size: 25px;
        line-height: 1.2;
        font-weight: 800;
        color: var(--kp-text);
    }

    .bf-page-description {
        margin: 7px 0 0;
        max-width: 780px;
        color: var(--kp-muted);
        line-height: 1.55;
    }

    .bf-header-actions {
        flex-shrink: 0;
    }

    .bf-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 15px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .bf-btn-secondary {
        color: var(--kp-primary);
        background: #ffffff;
        border-color: var(--kp-border);
    }

    .bf-btn-secondary:hover {
        background: var(--kp-primary-soft);
        border-color: #c5d9df;
    }

    .bf-btn-primary {
        color: #ffffff;
        background: var(--kp-primary);
        border-color: var(--kp-primary);
        box-shadow: 0 6px 16px rgba(13, 65, 84, .16);
    }

    .bf-btn-primary:hover {
        background: var(--kp-primary-dark);
        border-color: var(--kp-primary-dark);
        transform: translateY(-1px);
    }

    .bf-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 18px;
        align-items: start;
    }

    .bf-card {
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 15px;
        box-shadow: 0 8px 24px rgba(13, 65, 84, 0.06);
        overflow: hidden;
    }

    .bf-card + .bf-card {
        margin-top: 18px;
    }

    .bf-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 18px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbfc 100%);
        border-bottom: 1px solid var(--kp-border);
    }

    .bf-card-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        border: 1px solid #d6e7ec;
    }

    .bf-card-heading {
        min-width: 0;
    }

    .bf-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: var(--kp-text);
    }

    .bf-card-subtitle {
        margin: 2px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-card-body {
        padding: 18px;
    }

    .bf-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .bf-form-group {
        min-width: 0;
    }

    .bf-form-group.full-width {
        grid-column: 1 / -1;
    }

    .bf-label {
        display: block;
        margin-bottom: 7px;
        color: var(--kp-text);
        font-size: 15px;
        font-weight: 700;
    }

    .bf-required {
        color: var(--kp-danger);
    }

    .bf-input,
    .bf-textarea {
        width: 100%;
        border: 1px solid #cbdbe0;
        border-radius: 9px;
        background: #ffffff;
        color: var(--kp-text);
        font-size: 16px;
        line-height: 1.45;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .bf-input {
        height: 44px;
        padding: 9px 12px;
    }

    .bf-textarea {
        min-height: 115px;
        padding: 10px 12px;
        resize: vertical;
    }

    .bf-input:focus,
    .bf-textarea:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
    }

    .bf-input::placeholder,
    .bf-textarea::placeholder {
        color: #9aabb1;
    }

    .bf-help {
        margin: 6px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.45;
    }

    .bf-error {
        margin-top: 6px;
        color: var(--kp-danger);
        font-size: 14px;
        font-weight: 600;
    }

    .bf-checkbox-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 14px;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        background: #fbfdfe;
    }

    .bf-checkbox {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: var(--kp-primary);
        flex-shrink: 0;
    }

    .bf-checkbox-content {
        min-width: 0;
    }

    .bf-checkbox-label {
        display: block;
        margin: 0;
        color: var(--kp-text);
        font-weight: 700;
        cursor: pointer;
    }

    .bf-checkbox-help {
        margin: 3px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.45;
    }

    .bf-info-box {
        display: flex;
        gap: 11px;
        padding: 14px;
        border: 1px solid #cfe1e7;
        border-radius: 11px;
        background: var(--kp-primary-soft);
        color: var(--kp-text);
    }

    .bf-info-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 9px;
        color: var(--kp-primary);
        background: #ffffff;
        border: 1px solid #d4e5ea;
    }

    .bf-info-content strong {
        display: block;
        margin-bottom: 3px;
        font-size: 15px;
    }

    .bf-info-content p {
        margin: 0;
        color: #536d77;
        font-size: 14px;
        line-height: 1.5;
    }

    .bf-sidebar-card {
        position: sticky;
        top: 18px;
    }

    .bf-rate-display {
        padding: 20px 18px;
        text-align: center;
        border-bottom: 1px solid var(--kp-border);
        background: linear-gradient(135deg, #f4fafc 0%, #ffffff 100%);
    }

    .bf-rate-label {
        color: var(--kp-muted);
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .bf-rate-value {
        margin-top: 4px;
        color: var(--kp-primary);
        font-size: 31px;
        line-height: 1.15;
        font-weight: 900;
    }

    .bf-rate-caption {
        margin-top: 5px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-sidebar-body {
        padding: 18px;
    }

    .bf-sidebar-title {
        margin: 0 0 13px;
        font-size: 16px;
        font-weight: 800;
        color: var(--kp-text);
    }

    .bf-summary-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #edf2f4;
    }

    .bf-summary-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .bf-summary-label {
        color: var(--kp-muted);
        font-size: 14px;
    }

    .bf-summary-value {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
        text-align: right;
    }

    .bf-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
    }

    .bf-status.active {
        color: var(--kp-success);
        background: var(--kp-success-soft);
        border: 1px solid #c9e7d7;
    }

    .bf-status.inactive {
        color: var(--kp-danger);
        background: var(--kp-danger-soft);
        border: 1px solid #efceca;
    }

    .bf-status i {
        font-size: 8px;
    }

    .bf-warning-box {
        margin-top: 18px;
        padding: 14px;
        border: 1px solid #eadcae;
        border-radius: 11px;
        background: var(--kp-warning-soft);
    }

    .bf-warning-box strong {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--kp-warning);
        font-size: 15px;
    }

    .bf-warning-box p {
        margin: 6px 0 0;
        color: #715f2d;
        font-size: 14px;
        line-height: 1.5;
    }

    .bf-form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 18px;
        border-top: 1px solid var(--kp-border);
        background: #fbfdfe;
    }

    .bf-action-left,
    .bf-action-right {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    @media (max-width: 1000px) {
        .bf-form-layout {
            grid-template-columns: 1fr;
        }

        .bf-sidebar-card {
            position: static;
        }
    }

    @media (max-width: 720px) {
        .bf-nita-edit-page {
            padding: 14px 12px 25px;
        }

        .bf-page-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 17px;
        }

        .bf-header-actions {
            width: 100%;
        }

        .bf-header-actions .bf-btn {
            width: 100%;
        }

        .bf-form-grid {
            grid-template-columns: 1fr;
        }

        .bf-form-group.full-width {
            grid-column: auto;
        }

        .bf-card-body {
            padding: 15px;
        }

        .bf-form-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .bf-action-left,
        .bf-action-right {
            width: 100%;
        }

        .bf-action-left .bf-btn,
        .bf-action-right .bf-btn {
            flex: 1;
        }
    }
</style>

<div class="bf-nita-edit-page">

    {{-- Page Header --}}
    <div class="bf-page-header">

        <div class="bf-header-left">

            <div class="bf-breadcrumbs">
                <a href="{{ route('nita-rates.index') }}">
                    NITA Rates
                </a>

                <span class="bf-breadcrumb-separator">/</span>

                <a href="{{ route('nita-rates.show', $nitaRate) }}">
                    {{ $nitaRate->name }}
                </a>

                <span class="bf-breadcrumb-separator">/</span>

                <span>Edit</span>
            </div>

            <div class="bf-eyebrow">
                <i class="fa-solid fa-landmark"></i>
                Statutory Compliance
            </div>

            <h1 class="bf-page-title">
                Edit NITA Rate
            </h1>

            <p class="bf-page-description">
                Update the NITA Industrial Training Levy configuration,
                effective dates and active status.
            </p>

        </div>

        <div class="bf-header-actions">

            <a
                href="{{ route('nita-rates.show', $nitaRate) }}"
                class="bf-btn bf-btn-secondary"
            >
                <i class="fa-solid fa-arrow-left"></i>
                Back to Rate
            </a>

        </div>

    </div>

    <form
        action="{{ route('nita-rates.update', $nitaRate) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="bf-form-layout">

            {{-- Main Form --}}
            <div>

                {{-- Rate Details --}}
                <div class="bf-card">

                    <div class="bf-card-header">

                        <div class="bf-card-icon">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>

                        <div class="bf-card-heading">
                            <h2 class="bf-card-title">
                                Rate Details
                            </h2>

                            <p class="bf-card-subtitle">
                                Update the statutory levy configuration.
                            </p>
                        </div>

                    </div>

                    <div class="bf-card-body">

                        <div class="bf-form-grid">

                            {{-- Name --}}
                            <div class="bf-form-group full-width">

                                <label for="name" class="bf-label">
                                    Rate Name
                                    <span class="bf-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="bf-input"
                                    value="{{ old('name', $nitaRate->name) }}"
                                    placeholder="e.g. NITA - Current Rate"
                                    required
                                >

                                <p class="bf-help">
                                    Use a clear name that identifies this NITA rate
                                    configuration.
                                </p>

                                @error('name')
                                    <div class="bf-error">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Levy Amount --}}
                            <div class="bf-form-group">

                                <label for="levy_amount" class="bf-label">
                                    Levy Amount per Employee
                                    <span class="bf-required">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="levy_amount"
                                    id="levy_amount"
                                    class="bf-input"
                                    value="{{ old('levy_amount', $nitaRate->levy_amount) }}"
                                    min="0"
                                    step="0.01"
                                    required
                                >

                                <p class="bf-help">
                                    Current statutory reference rate is KSh 50.00
                                    per employee per month.
                                </p>

                                @error('levy_amount')
                                    <div class="bf-error">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Effective From --}}
                            <div class="bf-form-group">

                                <label for="effective_from" class="bf-label">
                                    Effective From
                                    <span class="bf-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="effective_from"
                                    id="effective_from"
                                    class="bf-input"
                                    value="{{ old(
                                        'effective_from',
                                        $nitaRate->effective_from
                                            ? \Illuminate\Support\Carbon::parse($nitaRate->effective_from)->format('Y-m-d')
                                            : ''
                                    ) }}"
                                    required
                                >

                                <p class="bf-help">
                                    Date from which this rate becomes applicable.
                                </p>

                                @error('effective_from')
                                    <div class="bf-error">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Effective To --}}
                            <div class="bf-form-group">

                                <label for="effective_to" class="bf-label">
                                    Effective To
                                </label>

                                <input
                                    type="date"
                                    name="effective_to"
                                    id="effective_to"
                                    class="bf-input"
                                    value="{{ old(
                                        'effective_to',
                                        $nitaRate->effective_to
                                            ? \Illuminate\Support\Carbon::parse($nitaRate->effective_to)->format('Y-m-d')
                                            : ''
                                    ) }}"
                                >

                                <p class="bf-help">
                                    Leave blank when this is the current rate.
                                </p>

                                @error('effective_to')
                                    <div class="bf-error">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Status --}}
                            <div class="bf-form-group">

                                <label class="bf-label">
                                    Status
                                </label>

                                <div class="bf-checkbox-row">

                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        id="is_active"
                                        value="1"
                                        class="bf-checkbox"
                                        {{ old('is_active', $nitaRate->is_active) ? 'checked' : '' }}
                                    >

                                    <div class="bf-checkbox-content">

                                        <label
                                            for="is_active"
                                            class="bf-checkbox-label"
                                        >
                                            Set this rate as active
                                        </label>

                                        <p class="bf-checkbox-help">
                                            Active rates are available for statutory
                                            payroll calculations.
                                        </p>

                                    </div>

                                </div>

                                @error('is_active')
                                    <div class="bf-error">{{ $message }}</div>
                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Notes --}}
                <div class="bf-card">

                    <div class="bf-card-header">

                        <div class="bf-card-icon">
                            <i class="fa-solid fa-note-sticky"></i>
                        </div>

                        <div class="bf-card-heading">
                            <h2 class="bf-card-title">
                                Notes
                            </h2>

                            <p class="bf-card-subtitle">
                                Maintain supporting information for this rate.
                            </p>
                        </div>

                    </div>

                    <div class="bf-card-body">

                        <div class="bf-form-group">

                            <label for="notes" class="bf-label">
                                Notes
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                class="bf-textarea"
                                placeholder="Enter any relevant notes about this NITA rate..."
                            >{{ old('notes', $nitaRate->notes) }}</textarea>

                            <p class="bf-help">
                                Record the statutory basis or any internal notes
                                that will help administrators understand this rate.
                            </p>

                            @error('notes')
                                <div class="bf-error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>

                {{-- Compliance --}}
                <div class="bf-card">

                    <div class="bf-card-header">

                        <div class="bf-card-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <div class="bf-card-heading">
                            <h2 class="bf-card-title">
                                Payroll Treatment
                            </h2>

                            <p class="bf-card-subtitle">
                                Important treatment of the NITA levy.
                            </p>
                        </div>

                    </div>

                    <div class="bf-card-body">

                        <div class="bf-info-box">

                            <div class="bf-info-icon">
                                <i class="fa-solid fa-building"></i>
                            </div>

                            <div class="bf-info-content">

                                <strong>
                                    Employer-paid — not an employee deduction
                                </strong>

                                <p>
                                    NITA is a flat employer levy calculated per eligible
                                    employee per month. Changing this rate must not cause
                                    the amount to be deducted from employee salaries or
                                    reduce employee net pay.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Actions --}}
                <div class="bf-card">

                    <div class="bf-form-actions">

                        <div class="bf-action-left">

                            <a
                                href="{{ route('nita-rates.show', $nitaRate) }}"
                                class="bf-btn bf-btn-secondary"
                            >
                                <i class="fa-solid fa-xmark"></i>
                                Cancel
                            </a>

                        </div>

                        <div class="bf-action-right">

                            <button
                                type="submit"
                                class="bf-btn bf-btn-primary"
                            >
                                <i class="fa-solid fa-floppy-disk"></i>
                                Update NITA Rate
                            </button>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Sidebar --}}
            <aside class="bf-sidebar-card">

                <div class="bf-card">

                    <div class="bf-rate-display">

                        <div class="bf-rate-label">
                            Configured Levy
                        </div>

                        <div class="bf-rate-value">
                            KSh {{ number_format((float) $nitaRate->levy_amount, 2) }}
                        </div>

                        <div class="bf-rate-caption">
                            per employee / month
                        </div>

                    </div>

                    <div class="bf-sidebar-body">

                        <h3 class="bf-sidebar-title">
                            Current Configuration
                        </h3>

                        <div class="bf-summary-row">

                            <span class="bf-summary-label">
                                Rate ID
                            </span>

                            <span class="bf-summary-value">
                                #{{ $nitaRate->id }}
                            </span>

                        </div>

                        <div class="bf-summary-row">

                            <span class="bf-summary-label">
                                Status
                            </span>

                            <span class="bf-summary-value">

                                @if ($nitaRate->is_active)
                                    <span class="bf-status active">
                                        <i class="fa-solid fa-circle"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="bf-status inactive">
                                        <i class="fa-solid fa-circle"></i>
                                        Inactive
                                    </span>
                                @endif

                            </span>

                        </div>

                        <div class="bf-summary-row">

                            <span class="bf-summary-label">
                                Effective From
                            </span>

                            <span class="bf-summary-value">
                                {{ $nitaRate->effective_from
                                    ? \Illuminate\Support\Carbon::parse($nitaRate->effective_from)->format('d M Y')
                                    : '—' }}
                            </span>

                        </div>

                        <div class="bf-summary-row">

                            <span class="bf-summary-label">
                                Effective To
                            </span>

                            <span class="bf-summary-value">
                                {{ $nitaRate->effective_to
                                    ? \Illuminate\Support\Carbon::parse($nitaRate->effective_to)->format('d M Y')
                                    : 'Present' }}
                            </span>

                        </div>

                        <div class="bf-warning-box">

                            <strong>
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                Important
                            </strong>

                            <p>
                                NITA is paid by the employer and should never be
                                included as an employee payroll deduction.
                            </p>

                        </div>

                    </div>

                </div>

            </aside>

        </div>

    </form>

</div>

</x-app-layout>
