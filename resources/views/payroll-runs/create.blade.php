<x-app-layout title="Start Payroll Processing">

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

        * {
            box-sizing: border-box;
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
            max-width: 850px;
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
            white-space: nowrap;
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

        /* Main layout */

        .kp-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 16px;
            align-items: start;
        }

        /* Cards */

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

        .kp-card-header-inner {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .kp-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d2e4e9;
            border-radius: 9px;
        }

        .kp-card-icon svg {
            width: 20px;
            height: 20px;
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

        .kp-alert strong {
            font-weight: 750;
        }

        .kp-alert-list {
            margin: 5px 0 0;
            padding-left: 18px;
        }

        .kp-alert-list li {
            margin-bottom: 2px;
        }

        /* Form */

        .kp-field {
            min-width: 0;
            margin-bottom: 18px;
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

        .kp-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px !important;
            line-height: 1.4;
        }

        .kp-select,
        .kp-textarea {
            display: block;
            width: 100%;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid #cbdbe0;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            transition:
                border-color .18s ease,
                box-shadow .18s ease,
                background-color .18s ease;
        }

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

        .kp-select:focus,
        .kp-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-error {
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 13px !important;
            line-height: 1.4;
        }

        /* Period preview */

        .kp-preview {
            display: none;
            margin-top: 3px;
            margin-bottom: 18px;
            padding: 15px;
            background: #f9fcfd;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
        }

        .kp-preview.active {
            display: block;
        }

        .kp-preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 11px;
        }

        .kp-preview-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 14px !important;
            font-weight: 750;
        }

        .kp-preview-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #cce8da;
            border-radius: 6px;
            font-size: 12px !important;
            font-weight: 750;
        }

        .kp-preview-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--kp-success);
        }

        .kp-preview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 9px;
        }

        .kp-preview-item {
            padding: 10px 11px;
            background: #fff;
            border: 1px solid #e1eaed;
            border-radius: 8px;
        }

        .kp-preview-label {
            color: var(--kp-muted);
            font-size: 12px !important;
            font-weight: 650;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .kp-preview-value {
            margin-top: 3px;
            color: var(--kp-primary-dark);
            font-size: 14px !important;
            font-weight: 700;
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

        /* Side card */

        .kp-side-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                145deg,
                #f9fcfd 0%,
                #eef6f8 100%
            );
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

        /* Workflow */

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

        /* Information box */

        .kp-info-box {
            margin-top: 16px;
            padding: 13px;
            background: #fff;
            border: 1px solid #d6e5e9;
            border-radius: 8px;
        }

        .kp-info-box-title {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: var(--kp-primary-dark);
            font-size: 14px !important;
            font-weight: 750;
        }

        .kp-info-box-title svg {
            width: 17px;
            height: 17px;
        }

        .kp-info-box-text {
            color: var(--kp-muted);
            font-size: 13px !important;
            line-height: 1.5;
        }

        /* Empty state */

        .kp-empty {
            padding: 30px 18px;
            text-align: center;
            background: #fbfdfe;
            border: 1px dashed var(--kp-border-dark);
            border-radius: 9px;
        }

        .kp-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            margin: 0 auto 10px;
            color: var(--kp-warning);
            background: var(--kp-warning-soft);
            border: 1px solid #f0dfb3;
            border-radius: 10px;
        }

        .kp-empty-icon svg {
            width: 23px;
            height: 23px;
        }

        .kp-empty-title {
            color: var(--kp-primary-dark);
            font-weight: 750;
        }

        .kp-empty-text {
            max-width: 430px;
            margin: 5px auto 14px;
            color: var(--kp-muted);
            font-size: 14px !important;
            line-height: 1.5;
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

            .kp-preview-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

        @media (max-width: 480px) {
            .kp-preview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="kp-page">

        {{-- Page Header --}}
        <div class="kp-page-header">

            <div>
                <div class="kp-breadcrumb">

                    <a href="{{ route('payroll-runs.index') }}">
                        Payroll Runs
                    </a>

                    <span>/</span>

                    <span class="current">
                        Start Processing
                    </span>

                </div>

                <h1 class="kp-page-title">
                    Start Payroll Processing
                </h1>

                <p class="kp-page-subtitle">
                    Select an open payroll period to create a payroll run and begin calculating
                    employee salaries, statutory deductions, allowances and other payroll items.
                </p>
            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('payroll-runs.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">
                        <path d="M19 12H5"></path>
                        <path d="m12 19-7-7 7-7"></path>
                    </svg>

                    Back to Payroll Runs
                </a>

            </div>

        </div>

        {{-- Main Layout --}}
        <div class="kp-form-layout">

            {{-- Main Form Card --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-card-header-inner">

                        <div class="kp-card-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                                <path d="M8 2v4"></path>
                                <path d="M16 2v4"></path>
                                <path d="M3 10h18"></path>
                                <path d="M8 14h2"></path>
                                <path d="M14 14h2"></path>
                                <path d="M8 18h2"></path>
                            </svg>
                        </div>

                        <div>

                            <h2 class="kp-card-title">
                                Select Payroll Period
                            </h2>

                            <p class="kp-card-description">
                                Choose the open payroll period you want to process.
                            </p>

                        </div>

                    </div>

                </div>

                <div class="kp-card-body">

                    {{-- Validation Errors --}}
                    @if($errors->any())

                        <div class="kp-alert kp-alert-error">

                            <svg class="kp-alert-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>

                            <div>

                                <strong>
                                    Please correct the following:
                                </strong>

                                <ul class="kp-alert-list">

                                    @foreach($errors->all() as $error)
                                        <li>
                                            {{ $error }}
                                        </li>
                                    @endforeach

                                </ul>

                            </div>

                        </div>

                    @endif

                    @if($payrollPeriods->count())

                        <form
                            method="POST"
                            action="{{ route('payroll-runs.store') }}"
                            id="payrollRunForm"
                        >

                            @csrf

                            {{-- Payroll Period --}}
                            <div class="kp-field">

                                <label
                                    for="payroll_period_id"
                                    class="kp-label"
                                >
                                    Payroll Period
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    name="payroll_period_id"
                                    id="payroll_period_id"
                                    class="kp-select @error('payroll_period_id') is-invalid @enderror"
                                    required
                                >

                                    <option value="">
                                        -- Select payroll period --
                                    </option>

                                    @foreach($payrollPeriods as $period)

                                        @php
                                            $startDate = \Illuminate\Support\Carbon::parse($period->start_date);
                                            $endDate = \Illuminate\Support\Carbon::parse($period->end_date);
                                            $payDate = $period->pay_date
                                                ? \Illuminate\Support\Carbon::parse($period->pay_date)
                                                : null;
                                        @endphp

                                        <option
                                            value="{{ $period->id }}"
                                            data-name="{{ $period->name }}"
                                            data-code="{{ $period->code }}"
                                            data-start="{{ $startDate->format('d M Y') }}"
                                            data-end="{{ $endDate->format('d M Y') }}"
                                            data-pay-date="{{ $payDate?->format('d M Y') ?? 'Not specified' }}"
                                            data-status="{{ $period->status_label ?? ucfirst($period->status) }}"
                                            @selected(old('payroll_period_id') == $period->id)
                                        >
                                            {{ $period->name }}

                                            @if($period->code)
                                                — {{ $period->code }}
                                            @endif
                                        </option>

                                    @endforeach

                                </select>

                                <div class="kp-help">
                                    Only payroll periods that are currently open for processing
                                    are displayed.
                                </div>

                                @error('payroll_period_id')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Selected Period Preview --}}
                            <div
                                id="periodPreview"
                                class="kp-preview"
                            >

                                <div class="kp-preview-header">

                                    <h3 class="kp-preview-title">
                                        Selected Payroll Period
                                    </h3>

                                    <div class="kp-preview-badge">

                                        <span class="kp-preview-dot"></span>

                                        Ready for Processing

                                    </div>

                                </div>

                                <div class="kp-preview-grid">

                                    <div class="kp-preview-item">

                                        <div class="kp-preview-label">
                                            Period
                                        </div>

                                        <div
                                            class="kp-preview-value"
                                            id="previewName"
                                        >
                                            —
                                        </div>

                                    </div>

                                    <div class="kp-preview-item">

                                        <div class="kp-preview-label">
                                            Code
                                        </div>

                                        <div
                                            class="kp-preview-value"
                                            id="previewCode"
                                        >
                                            —
                                        </div>

                                    </div>

                                    <div class="kp-preview-item">

                                        <div class="kp-preview-label">
                                            Start Date
                                        </div>

                                        <div
                                            class="kp-preview-value"
                                            id="previewStart"
                                        >
                                            —
                                        </div>

                                    </div>

                                    <div class="kp-preview-item">

                                        <div class="kp-preview-label">
                                            End Date
                                        </div>

                                        <div
                                            class="kp-preview-value"
                                            id="previewEnd"
                                        >
                                            —
                                        </div>

                                    </div>

                                    <div class="kp-preview-item">

                                        <div class="kp-preview-label">
                                            Pay Date
                                        </div>

                                        <div
                                            class="kp-preview-value"
                                            id="previewPayDate"
                                        >
                                            —
                                        </div>

                                    </div>

                                    <div class="kp-preview-item">

                                        <div class="kp-preview-label">
                                            Status
                                        </div>

                                        <div
                                            class="kp-preview-value"
                                            id="previewStatus"
                                        >
                                            —
                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- Processing Notes --}}
                            <div class="kp-field">

                                <label
                                    for="notes"
                                    class="kp-label"
                                >
                                    Processing Notes
                                </label>

                                <textarea
                                    name="notes"
                                    id="notes"
                                    class="kp-textarea @error('notes') is-invalid @enderror"
                                    maxlength="5000"
                                    placeholder="Add any internal notes about this payroll run..."
                                >{{ old('notes') }}</textarea>

                                <div class="kp-help">
                                    Optional notes that will remain attached to this payroll run
                                    for administrators and audit purposes.
                                </div>

                                @error('notes')
                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Form Footer --}}
                            <div class="kp-form-footer">

                                <a
                                    href="{{ route('payroll-runs.index') }}"
                                    class="kp-btn kp-btn-secondary"
                                >
                                    Cancel
                                </a>

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-primary"
                                    id="startPayrollButton"
                                >

                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2">
                                        <polygon points="5 3 19 12 5 21 5 3"></polygon>
                                    </svg>

                                    Create Payroll Run

                                </button>

                            </div>

                        </form>

                    @else

                        {{-- No Open Periods --}}
                        <div class="kp-empty">

                            <div class="kp-empty-icon">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>

                            </div>

                            <div class="kp-empty-title">
                                No Open Payroll Periods
                            </div>

                            <div class="kp-empty-text">
                                There are currently no payroll periods available for processing.
                                Create or reopen a payroll period before starting payroll.
                            </div>

                            <a
                                href="{{ route('payroll-periods.create') }}"
                                class="kp-btn kp-btn-primary"
                            >

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path d="M12 5v14"></path>
                                    <path d="M5 12h14"></path>
                                </svg>

                                Create Payroll Period

                            </a>

                        </div>

                    @endif

                </div>

            </div>

            {{-- Information Panel --}}
            <aside class="kp-side-card">

                <div class="kp-side-header">

                    <div class="kp-side-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path d="M12 3v18"></path>
                            <path d="M5 8h14"></path>
                            <path d="M5 16h14"></path>
                            <circle cx="12" cy="8" r="2"></circle>
                            <circle cx="12" cy="16" r="2"></circle>
                        </svg>

                    </div>

                    <h2 class="kp-side-title">
                        Payroll Processing Guide
                    </h2>

                </div>

                <div class="kp-side-body">

                    <div class="kp-info-item">

                        <div class="kp-info-number">
                            1
                        </div>

                        <div class="kp-info-content">

                            <div class="kp-info-title">
                                Select the period
                            </div>

                            <div class="kp-info-text">
                                Choose an open payroll period that is ready for processing.
                            </div>

                        </div>

                    </div>

                    <div class="kp-info-item">

                        <div class="kp-info-number">
                            2
                        </div>

                        <div class="kp-info-content">

                            <div class="kp-info-title">
                                Create the payroll run
                            </div>

                            <div class="kp-info-text">
                                The system creates a payroll run linked to the selected
                                payroll period.
                            </div>

                        </div>

                    </div>

                    <div class="kp-info-item">

                        <div class="kp-info-number">
                            3
                        </div>

                        <div class="kp-info-content">

                            <div class="kp-info-title">
                                Calculate payroll
                            </div>

                            <div class="kp-info-text">
                                Employee earnings, deductions, statutory contributions and
                                other payroll items are calculated.
                            </div>

                        </div>

                    </div>

                    <div class="kp-info-item">

                        <div class="kp-info-number">
                            4
                        </div>

                        <div class="kp-info-content">

                            <div class="kp-info-title">
                                Review the results
                            </div>

                            <div class="kp-info-text">
                                Review employee payroll details, totals and deductions before
                                the payroll is approved.
                            </div>

                        </div>

                    </div>

                    <div class="kp-info-item">

                        <div class="kp-info-number">
                            5
                        </div>

                        <div class="kp-info-content">

                            <div class="kp-info-title">
                                Approve and post
                            </div>

                            <div class="kp-info-text">
                                Approved payroll can proceed to posting, payslips, reports
                                and payment processing.
                            </div>

                        </div>

                    </div>

                    <div class="kp-info-box">

                        <div class="kp-info-box-title">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>

                            Before starting payroll
                        </div>

                        <div class="kp-info-box-text">
                            Ensure employee assignments, salary structures, payroll adjustments,
                            statutory information and employment status are up to date before
                            processing the selected period.
                        </div>

                    </div>

                </div>

            </aside>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const periodSelect = document.getElementById('payroll_period_id');
            const preview = document.getElementById('periodPreview');

            if (!periodSelect || !preview) {
                return;
            }

            const previewName = document.getElementById('previewName');
            const previewCode = document.getElementById('previewCode');
            const previewStart = document.getElementById('previewStart');
            const previewEnd = document.getElementById('previewEnd');
            const previewPayDate = document.getElementById('previewPayDate');
            const previewStatus = document.getElementById('previewStatus');

            function updatePreview() {

                const selectedOption =
                    periodSelect.options[periodSelect.selectedIndex];

                if (!selectedOption || !selectedOption.value) {

                    preview.classList.remove('active');

                    previewName.textContent = '—';
                    previewCode.textContent = '—';
                    previewStart.textContent = '—';
                    previewEnd.textContent = '—';
                    previewPayDate.textContent = '—';
                    previewStatus.textContent = '—';

                    return;
                }

                previewName.textContent =
                    selectedOption.dataset.name || '—';

                previewCode.textContent =
                    selectedOption.dataset.code || '—';

                previewStart.textContent =
                    selectedOption.dataset.start || '—';

                previewEnd.textContent =
                    selectedOption.dataset.end || '—';

                previewPayDate.textContent =
                    selectedOption.dataset.payDate || 'Not specified';

                previewStatus.textContent =
                    selectedOption.dataset.status || 'Open';

                preview.classList.add('active');
            }

            periodSelect.addEventListener(
                'change',
                updatePreview
            );

            updatePreview();

        });
    </script>

</x-app-layout>