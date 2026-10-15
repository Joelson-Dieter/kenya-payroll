<x-app-layout title="Edit Payroll Period">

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

        .kp-btn-warning {
            color: #8a5a08;
            background: var(--kp-warning-soft);
            border-color: #efd89f;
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

        .kp-alert-warning {
            color: #805a12;
            background: var(--kp-warning-soft);
            border-color: #efd89f;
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

        .kp-input:disabled,
        .kp-select:disabled,
        .kp-textarea:disabled {
            color: #6f7f84;
            background: #f3f6f7;
            cursor: not-allowed;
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

        /* Current period */
        .kp-current-period {
            margin-bottom: 16px;
            padding: 13px;
            background: #fff;
            border: 1px solid #d6e5e9;
            border-radius: 8px;
        }

        .kp-current-label {
            margin-bottom: 4px;
            color: var(--kp-muted);
            font-size: 13px !important;
            font-weight: 700;
        }

        .kp-current-name {
            color: var(--kp-primary-dark);
            font-size: 16px !important;
            font-weight: 750;
            line-height: 1.35;
        }

        .kp-current-code {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px !important;
        }

        /* Status */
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

    @php
        $currentStatus = old('status', $payrollPeriod->status);

        $statusLabels = [
            'open' => 'Open',
            'processing' => 'Processing',
            'processed' => 'Processed',
            'approved' => 'Approved',
            'paid' => 'Paid',
            'closed' => 'Closed',
        ];

        $startDate = old(
            'start_date',
            optional($payrollPeriod->start_date)->format('Y-m-d')
        );

        $endDate = old(
            'end_date',
            optional($payrollPeriod->end_date)->format('Y-m-d')
        );

        $payDate = old(
            'pay_date',
            optional($payrollPeriod->pay_date)->format('Y-m-d')
        );

        $isProcessedStage =
            $payrollPeriod->isProcessed() ||
            $payrollPeriod->isApproved() ||
            $payrollPeriod->isPaid();

        $isClosed = $payrollPeriod->isClosed();

        $datesLocked = $isProcessedStage || $isClosed;
    @endphp

    <div class="kp-page">

        {{-- Page Header --}}
        <div class="kp-page-header">

            <div>

                <div class="kp-breadcrumb">

                    <a href="{{ route('payroll-periods.index') }}">
                        Payroll Periods
                    </a>

                    <span>/</span>

                    <a href="{{ route('payroll-periods.show', $payrollPeriod) }}">
                        {{ $payrollPeriod->name }}
                    </a>

                    <span>/</span>

                    <span class="current">
                        Edit
                    </span>

                </div>

                <h1 class="kp-page-title">
                    Edit Payroll Period
                </h1>

                <p class="kp-page-subtitle">
                    Update the payroll period details and maintain accurate payroll processing dates.
                </p>

            </div>

            <div class="kp-header-actions">

                <a
                    href="{{ route('payroll-periods.show', $payrollPeriod) }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"></path>
                        <path d="m12 19-7-7 7-7"></path>
                    </svg>

                    Back to Period
                </a>

            </div>

        </div>

        {{-- Processing Warning --}}
        @if($isProcessedStage && !$isClosed)

            <div class="kp-alert kp-alert-warning">

                <svg
                    class="kp-alert-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M10.3 3.6 2.1 18a2 2 0 0 0 1.7 3h16.4a2 2 0 0 0 1.7-3L13.7 3.6a2 2 0 0 0-3.4 0Z"></path>
                    <path d="M12 9v4"></path>
                    <path d="M12 17h.01"></path>
                </svg>

                <div>

                    <strong>
                        This payroll period has progressed in the payroll workflow.
                    </strong>

                    <div style="margin-top: 4px;">
                        Some period dates may be protected because payroll processing
                        has already taken place.
                    </div>

                </div>

            </div>

        @endif

        {{-- Closed Warning --}}
        @if($isClosed)

            <div class="kp-alert kp-alert-error">

                <svg
                    class="kp-alert-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 8v4"></path>
                    <path d="M12 16h.01"></path>
                </svg>

                <div>

                    <strong>
                        This payroll period is closed.
                    </strong>

                    <div style="margin-top: 4px;">
                        Closed payroll periods are locked and should not be modified.
                    </div>

                </div>

            </div>

        @endif

        {{-- Validation Errors --}}
        @if($errors->any())

            <div class="kp-alert kp-alert-error">

                <svg
                    class="kp-alert-icon"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="m9 9 6 6"></path>
                    <path d="m15 9-6 6"></path>
                </svg>

                <div>

                    <strong>
                        Please correct the following:
                    </strong>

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
            action="{{ route('payroll-periods.update', $payrollPeriod) }}"
        >

            @csrf
            @method('PUT')

            <div class="kp-form-layout">

                {{-- Main Form --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <h2 class="kp-card-title">
                            Payroll Period Details
                        </h2>

                        <p class="kp-card-description">
                            Update the identification, dates, status and notes for this payroll period.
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
                                    value="{{ old('name', $payrollPeriod->name) }}"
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

                                    <div class="kp-input-prefix">
                                        PR
                                    </div>

                                    <input
                                        type="text"
                                        name="code"
                                        id="code"
                                        class="kp-input @error('code') is-invalid @enderror"
                                        value="{{ old('code', $payrollPeriod->code) }}"
                                        placeholder="2026-10"
                                        maxlength="100"
                                        required
                                        style="text-transform: uppercase;"
                                    >

                                </div>

                                <div class="kp-help">
                                    The period code should uniquely identify this payroll period.
                                </div>

                                @error('code')
                                    <div class="kp-error">{{ $message }}</div>
                                @enderror

                            </div>

                            {{-- Status --}}
                            <div class="kp-field">

                                <label for="status" class="kp-label">
                                    Payroll Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="kp-select @error('status') is-invalid @enderror"
                                    @disabled($isClosed)
                                >

                                    @foreach($statusLabels as $value => $label)

                                        <option
                                            value="{{ $value }}"
                                            @selected($currentStatus === $value)
                                        >
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                                @if($isClosed)

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="{{ $currentStatus }}"
                                    >

                                @endif

                                <div class="kp-help">
                                    The status controls where this payroll period is within
                                    the payroll workflow.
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
                                    value="{{ $startDate }}"
                                    required
                                    @disabled($datesLocked)
                                >

                                @if($datesLocked)

                                    <input
                                        type="hidden"
                                        name="start_date"
                                        value="{{ $startDate }}"
                                    >

                                @endif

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
                                    value="{{ $endDate }}"
                                    required
                                    @disabled($datesLocked)
                                >

                                @if($datesLocked)

                                    <input
                                        type="hidden"
                                        name="end_date"
                                        value="{{ $endDate }}"
                                    >

                                @endif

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
                                    value="{{ $payDate }}"
                                    @disabled($datesLocked)
                                >

                                @if($datesLocked)

                                    <input
                                        type="hidden"
                                        name="pay_date"
                                        value="{{ $payDate }}"
                                    >

                                @endif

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
                                >{{ old('notes', $payrollPeriod->notes) }}</textarea>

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
                                href="{{ route('payroll-periods.show', $payrollPeriod) }}"
                                class="kp-btn kp-btn-secondary"
                            >
                                Cancel
                            </a>

                            @if(!$isClosed)

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-primary"
                                >

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"></path>
                                        <path d="M17 21v-8H7v8"></path>
                                        <path d="M7 3v5h8"></path>
                                    </svg>

                                    Save Changes

                                </button>

                            @endif

                        </div>

                    </div>

                </div>

                {{-- Information Panel --}}
                <aside class="kp-side-card">

                    <div class="kp-side-header">

                        <div class="kp-side-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                                <path d="M16 2v4"></path>
                                <path d="M8 2v4"></path>
                                <path d="M3 10h18"></path>
                                <path d="M8 14h2"></path>
                                <path d="M14 14h2"></path>
                            </svg>

                        </div>

                        <h2 class="kp-side-title">
                            Payroll Period Information
                        </h2>

                    </div>

                    <div class="kp-side-body">

                        {{-- Current Period --}}
                        <div class="kp-current-period">

                            <div class="kp-current-label">
                                CURRENT PERIOD
                            </div>

                            <div class="kp-current-name">
                                {{ $payrollPeriod->name }}
                            </div>

                            <div class="kp-current-code">
                                Code: {{ $payrollPeriod->code }}
                            </div>

                        </div>

                        {{-- Editing Guide --}}
                        <div class="kp-info-item">

                            <div class="kp-info-number">
                                1
                            </div>

                            <div class="kp-info-content">

                                <div class="kp-info-title">
                                    Update identification
                                </div>

                                <div class="kp-info-text">
                                    Keep the payroll period name and code clear and unique
                                    for reporting and audit purposes.
                                </div>

                            </div>

                        </div>

                        <div class="kp-info-item">

                            <div class="kp-info-number">
                                2
                            </div>

                            <div class="kp-info-content">

                                <div class="kp-info-title">
                                    Review dates
                                </div>

                                <div class="kp-info-text">
                                    Ensure the payroll start, end and pay dates correctly
                                    represent the payroll cycle.
                                </div>

                            </div>

                        </div>

                        <div class="kp-info-item">

                            <div class="kp-info-number">
                                3
                            </div>

                            <div class="kp-info-content">

                                <div class="kp-info-title">
                                    Check the status
                                </div>

                                <div class="kp-info-text">
                                    Only move the payroll period forward when the required
                                    processing and approval steps have been completed.
                                </div>

                            </div>

                        </div>

                        <div class="kp-info-item">

                            <div class="kp-info-number">
                                4
                            </div>

                            <div class="kp-info-content">

                                <div class="kp-info-title">
                                    Save changes
                                </div>

                                <div class="kp-info-text">
                                    Review the information carefully before saving changes
                                    to the payroll period.
                                </div>

                            </div>

                        </div>

                        {{-- Payroll Workflow --}}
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