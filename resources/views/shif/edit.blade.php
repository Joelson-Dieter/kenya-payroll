<x-app-layout title="Edit SHIF Rate">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e3e8;
            --kp-text: #17313b;
            --kp-muted: #6d7f87;
            --kp-success: #1f7a4d;
            --kp-success-soft: #eaf7f0;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff1f0;
            --kp-warning: #a15c00;
            --kp-warning-soft: #fff7e8;
            --kp-white: #ffffff;
            --kp-shadow: 0 10px 30px rgba(13, 65, 84, 0.08);
            --kp-shadow-lg: 0 16px 40px rgba(13, 65, 84, 0.12);
            --kp-radius: 16px;
        }

        .kp-shif-edit-page {
            font-size: 16px;
            color: var(--kp-text);
        }

        .kp-shif-edit-page,
        .kp-shif-edit-page * {
            box-sizing: border-box;
        }

        .kp-container {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 20px 22px 35px;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #aab8be;
        }

        .kp-page-header {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
            padding: 22px 24px;
            background:
                linear-gradient(135deg, rgba(13, 65, 84, 0.98), rgba(9, 47, 61, 0.98));
            border-radius: var(--kp-radius);
            color: white;
            box-shadow: var(--kp-shadow-lg);
        }

        .kp-page-header::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(
                135deg,
                transparent,
                rgba(255, 255, 255, 0.08)
            );
            pointer-events: none;
        }

        .kp-page-header::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.18);
        }

        .kp-header-content {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: rgba(255, 255, 255, 0.72);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            font-size: 27px;
            line-height: 1.2;
            font-weight: 800;
            color: white;
        }

        .kp-page-description {
            margin: 7px 0 0;
            max-width: 760px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 15px;
            line-height: 1.55;
        }

        .kp-header-actions {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition:
                transform 0.15s ease,
                box-shadow 0.15s ease,
                background 0.15s ease,
                border-color 0.15s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            background: var(--kp-primary);
            color: white;
            box-shadow: 0 6px 16px rgba(13, 65, 84, 0.18);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            color: white;
        }

        .kp-btn-secondary {
            background: white;
            border-color: #d5e1e6;
            color: var(--kp-text);
        }

        .kp-btn-secondary:hover {
            border-color: var(--kp-primary);
            color: var(--kp-primary);
        }

        .kp-btn-danger {
            background: var(--kp-danger-soft);
            border-color: #f0c7c3;
            color: var(--kp-danger);
        }

        .kp-btn-danger:hover {
            background: #ffe5e2;
        }

        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 20px;
            align-items: start;
        }

        .kp-form-main {
            min-width: 0;
        }

        .kp-form-sidebar {
            min-width: 0;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            box-shadow: var(--kp-shadow);
        }

        .kp-card + .kp-card {
            margin-top: 18px;
        }

        .kp-card::before {
            content: "";
            display: block;
            height: 4px;
            width: 100%;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                rgba(13, 65, 84, 0.25)
            );
        }

        .kp-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px 20px 14px;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kp-card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border-radius: 11px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .kp-card-body {
            padding: 20px;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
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
            font-size: 15px;
            font-weight: 750;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            width: 100%;
            border: 1px solid #cfdde2;
            border-radius: 10px;
            background: white;
            color: var(--kp-text);
            font-size: 16px;
            outline: none;
            transition:
                border-color 0.15s ease,
                box-shadow 0.15s ease;
        }

        .kp-input,
        .kp-select {
            min-height: 45px;
            padding: 10px 12px;
        }

        .kp-textarea {
            min-height: 120px;
            padding: 11px 12px;
            resize: vertical;
            line-height: 1.5;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.10);
        }

        .kp-input::placeholder,
        .kp-textarea::placeholder {
            color: #9aaab0;
        }

        .kp-help {
            margin-top: 6px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 13px;
            font-weight: 600;
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 18px;
            padding: 13px 15px;
            border: 1px solid #f0c7c3;
            border-radius: 11px;
            background: var(--kp-danger-soft);
            color: #8f1d15;
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-alert i {
            margin-top: 2px;
        }

        .kp-toggle-card {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 15px;
            border: 1px solid #d9e5e9;
            border-radius: 11px;
            background: #fbfdfe;
        }

        .kp-toggle {
            position: relative;
            width: 20px;
            height: 20px;
            margin-top: 1px;
            flex: 0 0 20px;
            accent-color: var(--kp-primary);
        }

        .kp-toggle-content {
            min-width: 0;
        }

        .kp-toggle-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-toggle-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-sidebar-card {
            position: sticky;
            top: 20px;
        }

        .kp-info-list {
            display: grid;
            gap: 13px;
        }

        .kp-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .kp-info-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 13px;
        }

        .kp-info-title {
            margin: 0;
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-info-text {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-current-rate {
            margin-top: 18px;
            padding: 15px;
            border: 1px solid #cfe0e6;
            border-radius: 12px;
            background: linear-gradient(
                135deg,
                #f5fafc,
                #edf5f7
            );
        }

        .kp-current-rate-label {
            margin-bottom: 4px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .kp-current-rate-value {
            color: var(--kp-primary);
            font-size: 25px;
            font-weight: 850;
        }

        .kp-current-rate-meta {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 18px;
            padding: 17px 20px;
            border-top: 1px solid #edf1f3;
            background: #fbfcfd;
        }

        .kp-footer-note {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-footer-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 1050px) {
            .kp-form-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-sidebar-card {
                position: static;
            }
        }

        @media (max-width: 760px) {
            .kp-container {
                padding: 15px 14px 30px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 19px;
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

            .kp-card-body {
                padding: 16px;
            }

            .kp-form-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-footer-actions {
                width: 100%;
                flex-direction: column-reverse;
            }

            .kp-footer-actions .kp-btn {
                width: 100%;
            }
        }
    </style>

    <div class="kp-shif-edit-page">
        <div class="kp-container">

            <div class="kp-breadcrumbs">
                <a href="{{ route('shif.index') }}">
                    SHIF
                </a>

                <span class="kp-breadcrumb-separator">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>

                <a href="{{ route('shif.show', $shifRate) }}">
                    {{ $shifRate->name }}
                </a>

                <span class="kp-breadcrumb-separator">
                    <i class="fa-solid fa-chevron-right"></i>
                </span>

                <span>Edit</span>
            </div>

            <div class="kp-page-header">
                <div class="kp-header-content">
                    <div class="kp-eyebrow">
                        Statutory Deductions
                    </div>

                    <h1 class="kp-page-title">
                        Edit SHIF Rate
                    </h1>

                    <p class="kp-page-description">
                        Update the SHIF contribution configuration, effective dates,
                        limits and activation status.
                    </p>
                </div>

                <div class="kp-header-actions">
                    <a href="{{ route('shif.show', $shifRate) }}"
                       class="kp-btn kp-btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Rate
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div class="kp-alert">
                    <i class="fa-solid fa-circle-exclamation"></i>

                    <div>
                        <strong>Please correct the following errors:</strong>

                        <ul style="margin: 5px 0 0 18px; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('shif.update', $shifRate) }}">

                @csrf
                @method('PUT')

                <div class="kp-form-layout">

                    <div class="kp-form-main">

                        {{-- Configuration --}}
                        <div class="kp-card">

                            <div class="kp-card-header">
                                <div class="kp-card-title-wrap">
                                    <div class="kp-card-icon">
                                        <i class="fa-solid fa-sliders"></i>
                                    </div>

                                    <div>
                                        <h2 class="kp-card-title">
                                            SHIF Configuration
                                        </h2>

                                        <p class="kp-card-subtitle">
                                            Define the contribution structure used during payroll processing.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="kp-card-body">

                                <div class="kp-form-grid">

                                    {{-- Name --}}
                                    <div class="kp-form-group kp-form-group-full">
                                        <label for="name" class="kp-label">
                                            Rate Name
                                            <span class="kp-required">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            id="name"
                                            name="name"
                                            class="kp-input"
                                            value="{{ old('name', $shifRate->name) }}"
                                            placeholder="e.g. SHIF Standard Rate"
                                            required
                                        >

                                        @error('name')
                                            <div class="kp-error">{{ $message }}</div>
                                        @enderror

                                        <div class="kp-help">
                                            Use a clear name that identifies this SHIF configuration.
                                        </div>
                                    </div>

                                    {{-- Employee Rate --}}
                                    <div class="kp-form-group">
                                        <label for="employee_rate" class="kp-label">
                                            Employee Rate (%)
                                            <span class="kp-required">*</span>
                                        </label>

                                        <input
                                            type="number"
                                            id="employee_rate"
                                            name="employee_rate"
                                            class="kp-input"
                                            value="{{ old('employee_rate', $shifRate->employee_rate) }}"
                                            min="0"
                                            max="100"
                                            step="0.01"
                                            placeholder="e.g. 2.75"
                                            required
                                        >

                                        @error('employee_rate')
                                            <div class="kp-error">{{ $message }}</div>
                                        @enderror

                                        <div class="kp-help">
                                            Percentage of the applicable payroll amount deducted from the employee.
                                        </div>
                                    </div>

                                    {{-- Minimum --}}
                                    <div class="kp-form-group">
                                        <label for="minimum_contribution" class="kp-label">
                                            Minimum Contribution
                                        </label>

                                        <input
                                            type="number"
                                            id="minimum_contribution"
                                            name="minimum_contribution"
                                            class="kp-input"
                                            value="{{ old('minimum_contribution', $shifRate->minimum_contribution) }}"
                                            min="0"
                                            step="0.01"
                                            placeholder="e.g. 300"
                                        >

                                        @error('minimum_contribution')
                                            <div class="kp-error">{{ $message }}</div>
                                        @enderror

                                        <div class="kp-help">
                                            Minimum SHIF amount payable for an employee where applicable.
                                        </div>
                                    </div>

                                    {{-- Maximum --}}
                                    <div class="kp-form-group">
                                        <label for="maximum_contribution" class="kp-label">
                                            Maximum Contribution
                                        </label>

                                        <input
                                            type="number"
                                            id="maximum_contribution"
                                            name="maximum_contribution"
                                            class="kp-input"
                                            value="{{ old('maximum_contribution', $shifRate->maximum_contribution) }}"
                                            min="0"
                                            step="0.01"
                                            placeholder="Leave blank if unlimited"
                                        >

                                        @error('maximum_contribution')
                                            <div class="kp-error">{{ $message }}</div>
                                        @enderror

                                        <div class="kp-help">
                                            Maximum employee contribution. Leave blank if no upper limit applies.
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                        {{-- Effective Period --}}
                        <div class="kp-card">

                            <div class="kp-card-header">
                                <div class="kp-card-title-wrap">
                                    <div class="kp-card-icon">
                                        <i class="fa-regular fa-calendar-days"></i>
                                    </div>

                                    <div>
                                        <h2 class="kp-card-title">
                                            Effective Period
                                        </h2>

                                        <p class="kp-card-subtitle">
                                            Control when this SHIF configuration applies to payroll.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="kp-card-body">

                                <div class="kp-form-grid">

                                    {{-- Effective From --}}
                                    <div class="kp-form-group">
                                        <label for="effective_from" class="kp-label">
                                            Effective From
                                            <span class="kp-required">*</span>
                                        </label>

                                        <input
                                            type="date"
                                            id="effective_from"
                                            name="effective_from"
                                            class="kp-input"
                                            value="{{ old(
                                                'effective_from',
                                                optional($shifRate->effective_from)->format('Y-m-d')
                                            ) }}"
                                            required
                                        >

                                        @error('effective_from')
                                            <div class="kp-error">{{ $message }}</div>
                                        @enderror

                                        <div class="kp-help">
                                            The first date on which this configuration becomes applicable.
                                        </div>
                                    </div>

                                    {{-- Effective To --}}
                                    <div class="kp-form-group">
                                        <label for="effective_to" class="kp-label">
                                            Effective To
                                        </label>

                                        <input
                                            type="date"
                                            id="effective_to"
                                            name="effective_to"
                                            class="kp-input"
                                            value="{{ old(
                                                'effective_to',
                                                optional($shifRate->effective_to)->format('Y-m-d')
                                            ) }}"
                                        >

                                        @error('effective_to')
                                            <div class="kp-error">{{ $message }}</div>
                                        @enderror

                                        <div class="kp-help">
                                            Leave blank when the configuration has no planned end date.
                                        </div>
                                    </div>

                                    {{-- Active --}}
                                    <div class="kp-form-group kp-form-group-full">

                                        <div class="kp-toggle-card">

                                            <input
                                                type="checkbox"
                                                id="is_active"
                                                name="is_active"
                                                value="1"
                                                class="kp-toggle"
                                                {{ old('is_active', $shifRate->is_active) ? 'checked' : '' }}
                                            >

                                            <div class="kp-toggle-content">

                                                <label for="is_active" class="kp-toggle-title">
                                                    Make this SHIF rate active
                                                </label>

                                                <p class="kp-toggle-description">
                                                    Activating this rate will make it the current active
                                                    SHIF configuration. Other active SHIF rates will be
                                                    deactivated by the controller.
                                                </p>

                                            </div>

                                        </div>

                                        @error('is_active')
                                            <div class="kp-error">{{ $message }}</div>
                                        @enderror

                                    </div>

                                </div>

                            </div>
                        </div>

                        {{-- Notes --}}
                        <div class="kp-card">

                            <div class="kp-card-header">
                                <div class="kp-card-title-wrap">
                                    <div class="kp-card-icon">
                                        <i class="fa-regular fa-note-sticky"></i>
                                    </div>

                                    <div>
                                        <h2 class="kp-card-title">
                                            Notes
                                        </h2>

                                        <p class="kp-card-subtitle">
                                            Add internal notes about this statutory configuration.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="kp-card-body">

                                <div class="kp-form-group">
                                    <label for="notes" class="kp-label">
                                        Configuration Notes
                                    </label>

                                    <textarea
                                        id="notes"
                                        name="notes"
                                        class="kp-textarea"
                                        placeholder="Add any relevant notes, references or implementation details..."
                                    >{{ old('notes', $shifRate->notes) }}</textarea>

                                    @error('notes')
                                        <div class="kp-error">{{ $message }}</div>
                                    @enderror

                                    <div class="kp-help">
                                        These notes are for payroll administrators and do not affect the calculation.
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="kp-card">

                            <div class="kp-form-footer">

                                <div class="kp-footer-note">
                                    <i class="fa-solid fa-shield-halved"></i>

                                    <span>
                                        Changes will affect future payroll calculations according to the effective date.
                                    </span>
                                </div>

                                <div class="kp-footer-actions">

                                    <a href="{{ route('shif.show', $shifRate) }}"
                                       class="kp-btn kp-btn-secondary">
                                        Cancel
                                    </a>

                                    <button type="submit"
                                            class="kp-btn kp-btn-primary">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                        Update SHIF Rate
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Sidebar --}}
                    <aside class="kp-form-sidebar">

                        <div class="kp-card kp-sidebar-card">

                            <div class="kp-card-header">
                                <div class="kp-card-title-wrap">
                                    <div class="kp-card-icon">
                                        <i class="fa-solid fa-circle-info"></i>
                                    </div>

                                    <div>
                                        <h2 class="kp-card-title">
                                            SHIF Configuration
                                        </h2>

                                        <p class="kp-card-subtitle">
                                            Important information
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="kp-card-body">

                                <div class="kp-info-list">

                                    <div class="kp-info-item">
                                        <div class="kp-info-icon">
                                            <i class="fa-solid fa-percent"></i>
                                        </div>

                                        <div>
                                            <p class="kp-info-title">
                                                Employee Rate
                                            </p>

                                            <p class="kp-info-text">
                                                This percentage is used by payroll processing
                                                to determine the employee's SHIF deduction.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="kp-info-item">
                                        <div class="kp-info-icon">
                                            <i class="fa-solid fa-calendar-check"></i>
                                        </div>

                                        <div>
                                            <p class="kp-info-title">
                                                Effective Date
                                            </p>

                                            <p class="kp-info-text">
                                                Payroll uses the SHIF configuration applicable
                                                to the payroll period date.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="kp-info-item">
                                        <div class="kp-info-icon">
                                            <i class="fa-solid fa-arrow-down-wide-short"></i>
                                        </div>

                                        <div>
                                            <p class="kp-info-title">
                                                Contribution Limits
                                            </p>

                                            <p class="kp-info-text">
                                                Minimum and maximum amounts can be used to
                                                constrain the calculated employee contribution.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="kp-info-item">
                                        <div class="kp-info-icon">
                                            <i class="fa-solid fa-toggle-on"></i>
                                        </div>

                                        <div>
                                            <p class="kp-info-title">
                                                Active Status
                                            </p>

                                            <p class="kp-info-text">
                                                Only the applicable active configuration should
                                                be used for normal payroll processing.
                                            </p>
                                        </div>
                                    </div>

                                </div>

                                <div class="kp-current-rate">

                                    <div class="kp-current-rate-label">
                                        Current Employee Rate
                                    </div>

                                    <div class="kp-current-rate-value">
                                        {{ number_format((float) $shifRate->employee_rate, 2) }}%
                                    </div>

                                    <div class="kp-current-rate-meta">
                                        {{ $shifRate->name }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </aside>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>