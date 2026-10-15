<x-app-layout title="Add SHIF Rate">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b6a83;
            --kp-text: #17313b;
            --kp-muted: #6b7d85;
            --kp-border: #d9e5e9;
            --kp-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-success: #15803d;
            --kp-success-bg: #ecfdf3;
            --kp-danger: #b91c1c;
            --kp-danger-bg: #fef2f2;
            --kp-warning: #b45309;
            --kp-warning-bg: #fff7ed;
            --kp-shadow: 0 10px 30px rgba(13, 65, 84, 0.08);
            --kp-shadow-soft: 0 4px 16px rgba(13, 65, 84, 0.06);
        }

        .kp-shif-create-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 8px 0 30px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page-header {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 24px;
            margin-bottom: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #ffffff 0%, #f1f7f9 100%);
            border: 1px solid var(--kp-border);
            border-radius: 16px;
            box-shadow: var(--kp-shadow);
        }

        .kp-page-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 7px;
            height: 100%;
            background: linear-gradient(
                180deg,
                var(--kp-primary),
                var(--kp-accent)
            );
        }

        .kp-header-left {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .kp-header-icon {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background: linear-gradient(
                135deg,
                var(--kp-primary),
                var(--kp-accent)
            );
            border-radius: 14px;
            box-shadow: 0 8px 18px rgba(13, 65, 84, 0.20);
            font-size: 20px;
        }

        .kp-eyebrow {
            margin: 0 0 3px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 24px;
            line-height: 1.25;
            font-weight: 800;
        }

        .kp-page-description {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .kp-btn-primary {
            color: #ffffff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 5px 12px rgba(13, 65, 84, 0.16);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #ffffff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bdd0d7;
        }

        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-card,
        .kp-sidebar-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 15px;
            box-shadow: var(--kp-shadow);
        }

        .kp-main-card {
            overflow: hidden;
        }

        .kp-card-section {
            padding: 20px 22px;
        }

        .kp-card-section + .kp-card-section {
            border-top: 1px solid var(--kp-border);
        }

        .kp-section-heading {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 18px;
        }

        .kp-section-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            background: var(--kp-primary);
            border-radius: 10px;
            font-size: 15px;
        }

        .kp-section-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-section-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.45;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .kp-form-group {
            min-width: 0;
        }

        .kp-form-group-full {
            grid-column: 1 / -1;
        }

        .kp-label {
            display: block;
            margin-bottom: 7px;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-textarea {
            width: 100%;
            color: var(--kp-text);
            background: #ffffff;
            border: 1px solid #cbd9de;
            border-radius: 9px;
            outline: none;
            font-size: 16px;
            transition: .18s ease;
            box-sizing: border-box;
        }

        .kp-input {
            min-height: 44px;
            padding: 9px 12px;
        }

        .kp-textarea {
            min-height: 125px;
            padding: 10px 12px;
            resize: vertical;
            line-height: 1.5;
        }

        .kp-input:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.08);
        }

        .kp-input::placeholder,
        .kp-textarea::placeholder {
            color: #9aaab0;
        }

        .kp-help {
            margin-top: 6px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.4;
        }

        .kp-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 14px;
            font-weight: 600;
        }

        .kp-input-error {
            border-color: #ef4444;
            background: #fffafa;
        }

        .kp-money-input {
            position: relative;
        }

        .kp-money-prefix {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: var(--kp-muted);
            font-size: 16px;
            font-weight: 700;
            pointer-events: none;
        }

        .kp-money-input .kp-input {
            padding-left: 46px;
        }

        .kp-toggle-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 15px;
            background: #f8fbfc;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
        }

        .kp-toggle-content {
            min-width: 0;
        }

        .kp-toggle-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-toggle-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.4;
        }

        .kp-switch {
            position: relative;
            width: 50px;
            height: 28px;
            flex: 0 0 50px;
        }

        .kp-switch input {
            width: 0;
            height: 0;
            opacity: 0;
        }

        .kp-switch-slider {
            position: absolute;
            inset: 0;
            cursor: pointer;
            background: #cbd5d9;
            border-radius: 999px;
            transition: .2s ease;
        }

        .kp-switch-slider::before {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            left: 4px;
            top: 4px;
            background: #ffffff;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .15);
            transition: .2s ease;
        }

        .kp-switch input:checked + .kp-switch-slider {
            background: var(--kp-primary);
        }

        .kp-switch input:checked + .kp-switch-slider::before {
            transform: translateX(22px);
        }

        .kp-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 17px 22px;
            background: #f8fafb;
            border-top: 1px solid var(--kp-border);
        }

        .kp-sidebar-card {
            overflow: hidden;
        }

        .kp-sidebar-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 17px;
            color: #ffffff;
            background: linear-gradient(
                135deg,
                var(--kp-primary),
                var(--kp-accent)
            );
        }

        .kp-sidebar-header-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .20);
            border-radius: 9px;
        }

        .kp-sidebar-title {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-sidebar-body {
            padding: 18px;
        }

        .kp-info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 0;
        }

        .kp-info-item + .kp-info-item {
            border-top: 1px solid #edf2f4;
        }

        .kp-info-icon {
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 8px;
            font-size: 13px;
        }

        .kp-info-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-info-text {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-notice {
            margin-top: 15px;
            padding: 13px;
            color: #92400e;
            background: var(--kp-warning-bg);
            border: 1px solid #fed7aa;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-notice strong {
            display: block;
            margin-bottom: 3px;
            color: #78350f;
        }

        @media (max-width: 1050px) {
            .kp-form-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-card {
                order: 2;
            }
        }

        @media (max-width: 760px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-form-group-full {
                grid-column: auto;
            }

            .kp-card-section {
                padding: 17px;
            }

            .kp-form-footer {
                align-items: stretch;
                flex-direction: column-reverse;
                padding: 15px 17px;
            }

            .kp-form-footer .kp-btn {
                width: 100%;
            }
        }
    </style>

    <div class="kp-shif-create-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div class="kp-header-left">
                <div class="kp-header-icon">
                    <i class="fa-solid fa-hospital-user"></i>
                </div>

                <div>
                    <div class="kp-eyebrow">Statutory Deductions</div>

                    <h1 class="kp-page-title">
                        Add SHIF Rate
                    </h1>

                    <p class="kp-page-description">
                        Configure a SHIF contribution rate and its effective period.
                    </p>
                </div>
            </div>

            <div class="kp-header-actions">
                <a
                    href="{{ route('shif.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to SHIF
                </a>
            </div>
        </div>

        {{-- Validation Summary --}}
        @if($errors->any())
            <div
                style="
                    margin-bottom:18px;
                    padding:14px 16px;
                    color:#991b1b;
                    background:#fef2f2;
                    border:1px solid #fecaca;
                    border-radius:10px;
                    font-size:16px;
                "
            >
                <div style="display:flex;align-items:center;gap:9px;font-weight:800;margin-bottom:7px;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Please correct the following errors:
                </div>

                <ul style="margin:0;padding-left:27px;line-height:1.6;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('shif.store') }}"
        >
            @csrf

            <div class="kp-form-layout">

                {{-- Main Form --}}
                <div class="kp-main-card">

                    {{-- Rate Details --}}
                    <div class="kp-card-section">
                        <div class="kp-section-heading">
                            <div class="kp-section-icon">
                                <i class="fa-solid fa-percent"></i>
                            </div>

                            <div>
                                <h2 class="kp-section-title">
                                    Rate Details
                                </h2>

                                <p class="kp-section-description">
                                    Define the SHIF contribution percentage and statutory limits.
                                </p>
                            </div>
                        </div>

                        <div class="kp-form-grid">

                            {{-- Name --}}
                            <div class="kp-form-group kp-form-group-full">
                                <label for="name" class="kp-label">
                                    Rate Name
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name') }}"
                                    class="kp-input @error('name') kp-input-error @enderror"
                                    placeholder="e.g. SHIF 2026"
                                    maxlength="255"
                                    required
                                    autofocus
                                >

                                <div class="kp-help">
                                    Give this configuration a clear name for identification in payroll settings.
                                </div>

                                @error('name')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Employee Rate --}}
                            <div class="kp-form-group">
                                <label for="employee_rate" class="kp-label">
                                    Employee Rate
                                    <span class="kp-required">*</span>
                                </label>

                                <div class="kp-money-input">
                                    <span
                                        class="kp-money-prefix"
                                        style="font-size:14px;"
                                    >
                                        %
                                    </span>

                                    <input
                                        type="number"
                                        name="employee_rate"
                                        id="employee_rate"
                                        value="{{ old('employee_rate') }}"
                                        class="kp-input @error('employee_rate') kp-input-error @enderror"
                                        min="0"
                                        max="100"
                                        step="0.0001"
                                        placeholder="2.75"
                                        required
                                    >
                                </div>

                                <div class="kp-help">
                                    Percentage of the applicable payroll base deducted from the employee.
                                </div>

                                @error('employee_rate')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Minimum Contribution --}}
                            <div class="kp-form-group">
                                <label for="minimum_contribution" class="kp-label">
                                    Minimum Contribution
                                </label>

                                <div class="kp-money-input">
                                    <span class="kp-money-prefix">
                                        KSh
                                    </span>

                                    <input
                                        type="number"
                                        name="minimum_contribution"
                                        id="minimum_contribution"
                                        value="{{ old('minimum_contribution') }}"
                                        class="kp-input @error('minimum_contribution') kp-input-error @enderror"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                    >
                                </div>

                                <div class="kp-help">
                                    Minimum SHIF contribution, where applicable.
                                </div>

                                @error('minimum_contribution')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Maximum Contribution --}}
                            <div class="kp-form-group">
                                <label for="maximum_contribution" class="kp-label">
                                    Maximum Contribution
                                </label>

                                <div class="kp-money-input">
                                    <span class="kp-money-prefix">
                                        KSh
                                    </span>

                                    <input
                                        type="number"
                                        name="maximum_contribution"
                                        id="maximum_contribution"
                                        value="{{ old('maximum_contribution') }}"
                                        class="kp-input @error('maximum_contribution') kp-input-error @enderror"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                    >
                                </div>

                                <div class="kp-help">
                                    Maximum SHIF contribution, if a statutory cap applies.
                                </div>

                                @error('maximum_contribution')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Effective Period --}}
                    <div class="kp-card-section">
                        <div class="kp-section-heading">
                            <div class="kp-section-icon">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>

                            <div>
                                <h2 class="kp-section-title">
                                    Effective Period
                                </h2>

                                <p class="kp-section-description">
                                    Define when this SHIF configuration becomes applicable.
                                </p>
                            </div>
                        </div>

                        <div class="kp-form-grid">

                            {{-- Effective From --}}
                            <div class="kp-form-group">
                                <label for="effective_from" class="kp-label">
                                    Effective From
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="effective_from"
                                    id="effective_from"
                                    value="{{ old('effective_from') }}"
                                    class="kp-input @error('effective_from') kp-input-error @enderror"
                                    required
                                >

                                <div class="kp-help">
                                    Date from which this SHIF rate becomes applicable.
                                </div>

                                @error('effective_from')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Effective To --}}
                            <div class="kp-form-group">
                                <label for="effective_to" class="kp-label">
                                    Effective To
                                </label>

                                <input
                                    type="date"
                                    name="effective_to"
                                    id="effective_to"
                                    value="{{ old('effective_to') }}"
                                    class="kp-input @error('effective_to') kp-input-error @enderror"
                                >

                                <div class="kp-help">
                                    Leave blank if this rate remains effective indefinitely.
                                </div>

                                @error('effective_to')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Status & Notes --}}
                    <div class="kp-card-section">
                        <div class="kp-section-heading">
                            <div class="kp-section-icon">
                                <i class="fa-solid fa-sliders"></i>
                            </div>

                            <div>
                                <h2 class="kp-section-title">
                                    Configuration
                                </h2>

                                <p class="kp-section-description">
                                    Control the availability of this rate and keep internal notes.
                                </p>
                            </div>
                        </div>

                        <div class="kp-form-grid">

                            {{-- Active --}}
                            <div class="kp-form-group kp-form-group-full">
                                <div class="kp-toggle-card">
                                    <div class="kp-toggle-content">
                                        <h3 class="kp-toggle-title">
                                            Activate this SHIF rate
                                        </h3>

                                        <p class="kp-toggle-description">
                                            Active rates are available for payroll processing. Activating this
                                            rate will make it the current SHIF configuration.
                                        </p>
                                    </div>

                                    <label class="kp-switch">
                                        <input
                                            type="checkbox"
                                            name="is_active"
                                            value="1"
                                            @checked(old('is_active', true))
                                        >

                                        <span class="kp-switch-slider"></span>
                                    </label>
                                </div>

                                @error('is_active')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Notes --}}
                            <div class="kp-form-group kp-form-group-full">
                                <label for="notes" class="kp-label">
                                    Notes
                                </label>

                                <textarea
                                    name="notes"
                                    id="notes"
                                    class="kp-textarea @error('notes') kp-input-error @enderror"
                                    placeholder="Add any internal notes about this SHIF rate..."
                                    maxlength="2000"
                                >{{ old('notes') }}</textarea>

                                <div class="kp-help">
                                    Optional notes for payroll administrators and future reference.
                                </div>

                                @error('notes')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="kp-form-footer">
                        <a
                            href="{{ route('shif.index') }}"
                            class="kp-btn kp-btn-secondary"
                        >
                            <i class="fa-solid fa-xmark"></i>
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="kp-btn kp-btn-primary"
                        >
                            <i class="fa-solid fa-floppy-disk"></i>
                            Save SHIF Rate
                        </button>
                    </div>

                </div>

                {{-- Sidebar --}}
                <aside class="kp-sidebar-card">

                    <div class="kp-sidebar-header">
                        <div class="kp-sidebar-header-icon">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>

                        <h2 class="kp-sidebar-title">
                            SHIF Configuration
                        </h2>
                    </div>

                    <div class="kp-sidebar-body">

                        <div class="kp-info-item">
                            <div class="kp-info-icon">
                                <i class="fa-solid fa-percent"></i>
                            </div>

                            <div>
                                <h3 class="kp-info-title">
                                    Employee Rate
                                </h3>

                                <p class="kp-info-text">
                                    The configured percentage is used by the payroll calculation service
                                    when calculating employee SHIF deductions.
                                </p>
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-icon">
                                <i class="fa-solid fa-calendar-check"></i>
                            </div>

                            <div>
                                <h3 class="kp-info-title">
                                    Effective Dates
                                </h3>

                                <p class="kp-info-text">
                                    Payroll uses the SHIF configuration applicable to the payroll period date.
                                </p>
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-icon">
                                <i class="fa-solid fa-calculator"></i>
                            </div>

                            <div>
                                <h3 class="kp-info-title">
                                    Payroll Integration
                                </h3>

                                <p class="kp-info-text">
                                    SHIF is calculated automatically during payroll processing and included
                                    in employee deductions.
                                </p>
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-icon">
                                <i class="fa-solid fa-toggle-on"></i>
                            </div>

                            <div>
                                <h3 class="kp-info-title">
                                    Active Rate
                                </h3>

                                <p class="kp-info-text">
                                    Only the appropriate active configuration should be used for current
                                    payroll processing.
                                </p>
                            </div>
                        </div>

                        <div class="kp-notice">
                            <strong>
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                Configuration notice
                            </strong>

                            Review the effective date and contribution limits carefully before activating
                            a statutory SHIF rate.
                        </div>

                    </div>

                </aside>

            </div>
        </form>

    </div>
</x-app-layout>