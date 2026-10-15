<x-app-layout title="Create Payroll Period">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d7e3e7;
            --kp-border-dark: #c4d4d9;
            --kp-text: #17313b;
            --kp-muted: #6b7d84;
            --kp-white: #ffffff;

            --kp-success: #16835b;
            --kp-success-soft: #e8f7f0;

            --kp-danger: #c53d3d;
            --kp-danger-soft: #fdecec;

            --kp-warning: #b7791f;
            --kp-warning-soft: #fff7e5;

            --kp-shadow:
                0 1px 2px rgba(9, 47, 61, .06),
                0 8px 24px rgba(9, 47, 61, .07);
        }

        .kp-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 18px 18px 32px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page *,
        .kp-page input,
        .kp-page select,
        .kp-page textarea,
        .kp-page button {
            font-size: 16px;
        }

        /* Header */
        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        .kp-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--kp-muted);
            font-size: 14px !important;
            font-weight: 600;
        }

        .kp-breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
        }

        .kp-breadcrumb a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb .current {
            color: var(--kp-primary);
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px !important;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            line-height: 1.5;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        /* Buttons */
        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 700;
            line-height: 1;
            transition:
                background-color .18s ease,
                border-color .18s ease,
                color .18s ease,
                box-shadow .18s ease,
                transform .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 10px rgba(13, 65, 84, .16);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            color: var(--kp-primary-dark);
            background: #f8fbfc;
            border-color: var(--kp-border-dark);
        }

        .kp-btn svg {
            width: 18px;
            height: 18px;
        }

        /* Alerts */
        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 16px;
            border: 1px solid;
            border-radius: 9px;
            line-height: 1.45;
        }

        .kp-alert-error {
            color: #a32f2f;
            background: var(--kp-danger-soft);
            border-color: #f0c7c7;
        }

        .kp-alert-icon {
            width: 20px;
            height: 20px;
            flex: 0 0 auto;
        }

        /* Main layout */
        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 16px;
            align-items: start;
        }

        .kp-card {
            position: relative;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #28759a,
                var(--kp-primary)
            );
        }

        .kp-card-header {
            padding: 17px 18px 14px;
            border-bottom: 1px solid #e5edef;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px !important;
            font-weight: 750;
        }

        .kp-card-description {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px !important;
            line-height: 1.5;
        }

        .kp-card-body {
            padding: 18px;
        }

        /* Form */
        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px 15px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field-full {
            grid-column: 1 / -1;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: #405861;
            font-size: 14px !important;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input,
        .kp-select,
        .kp-textarea {
            display: block;
            width: 100%;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbdbe0;
            border-radius: 7px;
            outline: none;
            transition:
                border-color .18s ease,
                box-shadow .18s ease,
                background-color .18s ease;
        }

        .kp-input,
        .kp-select {
            height: 43px;
            padding: 0 12px;
        }

        .kp-textarea {
            min-height: 115px;
            padding: 11px 12px;
            resize: vertical;
            line-height: 1.5;
        }

        .kp-input::placeholder,
        .kp-textarea::placeholder {
            color: #94a5ab;
        }

        .kp-input:focus,
        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input.is-invalid,
        .kp-select.is-invalid,
        .kp-textarea.is-invalid {
            border-color: #d76b6b;
            background: #fffafa;
        }

        .kp-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 13px !important;
            line-height: 1.4;
        }

        .kp-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px !important;
            line-height: 1.4;
        }

        /* Input with prefix */
        .kp-input-group {
            display: flex;
            width: 100%;
        }

        .kp-input-prefix {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 53px;
            padding: 0 11px;
            color: #536b74;
            background: #f4f8f9;
            border: 1px solid #cbdbe0;
            border-right: 0;
            border-radius: 7px 0 0 7px;
            font-weight: 700;
        }

        .kp-input-group .kp-input {
            border-radius: 0 7px 7px 0;
        }

        /* Side card */
        .kp-side-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #f9fcfd 0%, #eef6f8 100%);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow);
        }

        .kp-side-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-side-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 16px 17px;
            border-bottom: 1px solid #dbe8eb;
        }

        .kp-side-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #d3e4e8;
            border-radius: 9px;
        }

        .kp-side-icon svg {
            width: 20px;
            height: 20px;
        }

        .kp-side-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px !important;
            font-weight: 750;
        }

        .kp-side-body {
            padding: 16px 17px 18px;
        }

        .kp-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 0;
            border-bottom: 1px solid #dce8eb;
        }

        .kp-info-item:first-child {
            padding-top: 0;
        }

        .kp-info-item:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .kp-info-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 27px;
            height: 27px;
            flex: 0 0 27px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #d1e2e7;
            border-radius: 50%;
            font-size: 13px !important;
            font-weight: 800;
        }

        .kp-info-content {
            min-width: 0;
        }

        .kp-info-title {
            margin-bottom: 2px;
            color: var(--kp-primary-dark);
            font-weight: 750;
        }

        .kp-info-text {
            color: var(--kp-muted);
            font-size: 14px !important;
            line-height: 1.45;
        }

        .kp-status-guide {
            margin-top: 16px;
            padding: 13px;
            background: #fff;
            border: 1px solid #d6e5e9;
            border-radius: 8px;
        }

        .kp-status-guide-title {
            margin-bottom: 9px;
            color: var(--kp-primary-dark);
            font-size: 14px !important;
            font-weight: 750;
        }

        .kp-status-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 7px;
            color: #526970;
            font-size: 14px !important;
        }

        .kp-status-dot {
            width: 8px;
            height: 8px;
            flex: 0 0 8px;
            border-radius: 50%;
        }

        .kp-dot-open {
            background: #28759a;
        }

        .kp-dot-processing {
            background: #b7791f;
        }

        .kp-dot-processed {
            background: #607d8b;
        }

        .kp-dot-approved {
            background: #28715a;
        }

        .kp-dot-paid {
            background: #16835b;
        }

        .kp-dot-closed {
            background: #6b7d84;
        }

        /* Form footer */
        .kp-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e5edef;
        }

        /* Responsive */
        @media (max-width: 1050px) {
            .kp-form-layout {
                grid-template-columns: 1fr;
            }

            .kp-side-card {
                order: 2;
            }
        }

        @media (max-width: 760px) {
            .kp-page {
                padding: 14px 10px 25px;
            }

            .kp-page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-form-grid {
                grid-template-columns: 1fr;
            }

            .kp-field-full {
                grid-column: auto;
            }

            .kp-card-body {
                padding: 15px;
            }

            .kp-form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .kp-form-footer .kp-btn {
                width: 100%;
            }
        }
    </style>

    <div class="kp-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('payroll-periods.index') }}">
                        Payroll Periods
                    </a>
                    <span>/</span>
                    <span class="current">Create</span>
                </div>

                <h1 class="kp-page-title">
                    Create Payroll Period
                </h1>

                <p class="kp-page-subtitle">
                    Set up a new payroll period for employee payroll processing.
                </p>
            </div>

            <div class="kp-header-actions">
                <a
                    href="{{ route('payroll-periods.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"></path>
                        <path d="m12 19-7-7 7-7"></path>
                    </svg>
                    Back to Periods
                </a>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="kp-alert kp-alert-error">
                <svg class="kp-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="m9 9 6 6"></path>
                    <path d="m15 9-6 6"></path>
                </svg>

                <div>
                    <strong>Please correct the following:</strong>

                    <div style="margin-top: 4px;">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('payroll-periods.store') }}"
        >
            @csrf

            <div class="kp-form-layout">

                {{-- Main Form --}}
                <div class="kp-card">

                    <div class="kp-card-header">
                        <h2 class="kp-card-title">
                            Payroll Period Details
                        </h2>

                        <p class="kp-card-description">
                            Enter the dates and identification details for this payroll period.
                        </p>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-form-grid">

                            {{-- Period Name --}}
                            <div class="kp-field kp-field-full">
                                <label for="name" class="kp-label">
                                    Payroll Period Name
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="kp-input @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="e.g. October 2026 Payroll"
                                    maxlength="255"
                                    required
                                    autofocus
                                >

                                <div class="kp-help">
                                    Use a clear name that employees and payroll administrators
                                    can easily identify.
                                </div>

                                @error('name')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Period Code --}}
                            <div class="kp-field">
                                <label for="code" class="kp-label">
                                    Period Code
                                    <span class="kp-required">*</span>
                                </label>

                                <div class="kp-input-group">
                                    <div class="kp-input-prefix">PR</div>

                                    <input
                                        type="text"
                                        name="code"
                                        id="code"
                                        class="kp-input @error('code') is-invalid @enderror"
                                        value="{{ old('code') }}"
                                        placeholder="2026-10"
                                        maxlength="100"
                                        required
                                        style="text-transform: uppercase;"
                                    >
                                </div>

                                <div class="kp-help">
                                    Must be unique. Example: 2026-10.
                                </div>

                                @error('code')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="kp-field">
                                <label for="status" class="kp-label">
                                    Initial Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="kp-select @error('status') is-invalid @enderror"
                                >
                                    @foreach($statuses as $value => $label)
                                        <option
                                            value="{{ $value }}"
                                            @selected(old('status', 'open') === $value)
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="kp-help">
                                    New payroll periods normally begin as Open.
                                </div>

                                @error('status')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Start Date --}}
                            <div class="kp-field">
                                <label for="start_date" class="kp-label">
                                    Start Date
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="start_date"
                                    id="start_date"
                                    class="kp-input @error('start_date') is-invalid @enderror"
                                    value="{{ old('start_date') }}"
                                    required
                                >

                                <div class="kp-help">
                                    The first date covered by this payroll period.
                                </div>

                                @error('start_date')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- End Date --}}
                            <div class="kp-field">
                                <label for="end_date" class="kp-label">
                                    End Date
                                    <span class="kp-required">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="end_date"
                                    id="end_date"
                                    class="kp-input @error('end_date') is-invalid @enderror"
                                    value="{{ old('end_date') }}"
                                    required
                                >

                                <div class="kp-help">
                                    The final date covered by this payroll period.
                                </div>

                                @error('end_date')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Pay Date --}}
                            <div class="kp-field">
                                <label for="pay_date" class="kp-label">
                                    Pay Date
                                </label>

                                <input
                                    type="date"
                                    name="pay_date"
                                    id="pay_date"
                                    class="kp-input @error('pay_date') is-invalid @enderror"
                                    value="{{ old('pay_date') }}"
                                >

                                <div class="kp-help">
                                    The date employees are expected to receive payment.
                                </div>

                                @error('pay_date')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Notes --}}
                            <div class="kp-field kp-field-full">
                                <label for="notes" class="kp-label">
                                    Notes
                                </label>

                                <textarea
                                    name="notes"
                                    id="notes"
                                    class="kp-textarea @error('notes') is-invalid @enderror"
                                    maxlength="5000"
                                    placeholder="Add any useful notes about this payroll period..."
                                >{{ old('notes') }}</textarea>

                                <div class="kp-help">
                                    Optional notes for payroll administrators and auditors.
                                </div>

                                @error('notes')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- Form Footer --}}
                        <div class="kp-form-footer">

                            <a
                                href="{{ route('payroll-periods.index') }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14"></path>
                                    <path d="M5 12h14"></path>
                                </svg>

                                Create Payroll Period
                            </button>

                        </div>

                    </div>
                </div>

                {{-- Information Panel --}}
                <aside class="kp-side-card">

                    <div class="kp-side-header">

                        <div class="kp-side-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                                <path d="M16 2v4"></path>
                                <path d="M8 2v4"></path>
                                <path d="M3 10h18"></path>
                                <path d="M8 14h2"></path>
                                <path d="M14 14h2"></path>
                            </svg>
                        </div>

                        <h2 class="kp-side-title">
                            Period Setup Guide
                        </h2>

                    </div>

                    <div class="kp-side-body">

                        <div class="kp-info-item">
                            <div class="kp-info-number">1</div>

                            <div class="kp-info-content">
                                <div class="kp-info-title">
                                    Define the period
                                </div>

                                <div class="kp-info-text">
                                    Enter the period name, unique code, start date and end date.
                                </div>
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-number">2</div>

                            <div class="kp-info-content">
                                <div class="kp-info-title">
                                    Set the pay date
                                </div>

                                <div class="kp-info-text">
                                    The pay date should normally be on or after the final day
                                    of the payroll period.
                                </div>
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-number">3</div>

                            <div class="kp-info-content">
                                <div class="kp-info-title">
                                    Process payroll
                                </div>

                                <div class="kp-info-text">
                                    Once employees and payroll data are ready, the period can
                                    move through the payroll processing workflow.
                                </div>
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-number">4</div>

                            <div class="kp-info-content">
                                <div class="kp-info-title">
                                    Close the period
                                </div>

                                <div class="kp-info-text">
                                    After payment, the period can be closed and permanently
                                    locked for payroll history.
                                </div>
                            </div>
                        </div>

                        <div class="kp-status-guide">

                            <div class="kp-status-guide-title">
                                Payroll Workflow
                            </div>

                            <div class="kp-status-row">
                                <span class="kp-status-dot kp-dot-open"></span>
                                Open
                            </div>

                            <div class="kp-status-row">
                                <span class="kp-status-dot kp-dot-processing"></span>
                                Processing
                            </div>

                            <div class="kp-status-row">
                                <span class="kp-status-dot kp-dot-processed"></span>
                                Processed
                            </div>

                            <div class="kp-status-row">
                                <span class="kp-status-dot kp-dot-approved"></span>
                                Approved
                            </div>

                            <div class="kp-status-row">
                                <span class="kp-status-dot kp-dot-paid"></span>
                                Paid
                            </div>

                            <div class="kp-status-row">
                                <span class="kp-status-dot kp-dot-closed"></span>
                                Closed
                            </div>

                        </div>

                    </div>
                </aside>

            </div>

        </form>

    </div>

</x-app-layout>