<x-app-layout title="Edit Payroll Run">

```
<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-border: #d8e4e8;
        --kp-border-dark: #c5d5da;
        --kp-text: #17313b;
        --kp-muted: #6b7f87;
        --kp-bg: #f5f8f9;
        --kp-white: #ffffff;

        --kp-success: #16734a;
        --kp-success-soft: #eaf7f0;

        --kp-warning: #9a6700;
        --kp-warning-soft: #fff7df;

        --kp-danger: #b42318;
        --kp-danger-soft: #fff0ee;

        --kp-info: #1769aa;
        --kp-info-soft: #eaf4ff;

        --kp-shadow: 0 8px 22px rgba(13, 65, 84, 0.08);
        --kp-shadow-soft: 0 4px 12px rgba(13, 65, 84, 0.06);
    }

    .kp-page {
        width: 100%;
        max-width: none;
        padding: 18px 18px 32px;
        color: var(--kp-text);
        font-size: 16px;
        line-height: 1.5;
    }

    .kp-page * {
        box-sizing: border-box;
    }

    .kp-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
    }

    .kp-header-left {
        min-width: 0;
    }

    .kp-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 6px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-breadcrumb a {
        color: var(--kp-primary);
        text-decoration: none;
        font-weight: 700;
    }

    .kp-breadcrumb a:hover {
        text-decoration: underline;
    }

    .kp-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 25px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .kp-subtitle {
        margin: 5px 0 0;
        color: var(--kp-muted);
        font-size: 15px;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        flex-shrink: 0;
    }

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 9px 14px;
        border-radius: 9px;
        border: 1px solid transparent;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
    }

    .kp-btn-primary {
        background: var(--kp-primary);
        color: #fff;
        border-color: var(--kp-primary);
        box-shadow: 0 3px 8px rgba(13, 65, 84, 0.18);
    }

    .kp-btn-primary:hover {
        background: var(--kp-primary-dark);
        border-color: var(--kp-primary-dark);
        transform: translateY(-1px);
    }

    .kp-btn-secondary {
        background: #fff;
        color: var(--kp-primary);
        border-color: var(--kp-border-dark);
    }

    .kp-btn-secondary:hover {
        background: var(--kp-primary-soft);
        border-color: var(--kp-primary);
    }

    .kp-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        transform: none;
    }

    .kp-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 18px;
        align-items: start;
    }

    .kp-main,
    .kp-sidebar {
        min-width: 0;
    }

    .kp-card {
        position: relative;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        box-shadow: var(--kp-shadow-soft);
        overflow: hidden;
    }

    .kp-card::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -4px;
        height: 4px;
        background: linear-gradient(
            90deg,
            var(--kp-primary),
            #2e7186,
            var(--kp-primary)
        );
        opacity: 0.85;
    }

    .kp-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--kp-border);
        background: linear-gradient(
            180deg,
            #ffffff 0%,
            #fbfdfe 100%
        );
    }

    .kp-card-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-card-description {
        margin: 2px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-card-body {
        padding: 18px;
    }

    .kp-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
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
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
    }

    .kp-required {
        color: var(--kp-danger);
    }

    .kp-input,
    .kp-select,
    .kp-textarea {
        display: block;
        width: 100%;
        border: 1px solid var(--kp-border-dark);
        border-radius: 8px;
        background: #fff;
        color: var(--kp-text);
        font-size: 16px;
        line-height: 1.45;
        outline: none;
        transition:
            border-color 0.18s ease,
            box-shadow 0.18s ease,
            background 0.18s ease;
    }

    .kp-input,
    .kp-select {
        min-height: 44px;
        padding: 9px 12px;
    }

    .kp-textarea {
        min-height: 130px;
        padding: 10px 12px;
        resize: vertical;
    }

    .kp-input:focus,
    .kp-select:focus,
    .kp-textarea:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.11);
    }

    .kp-input:disabled,
    .kp-select:disabled,
    .kp-textarea:disabled,
    .kp-input[readonly] {
        background: #f1f4f5;
        color: #73838a;
        cursor: not-allowed;
    }

    .kp-input-group {
        position: relative;
    }

    .kp-input-prefix {
        position: absolute;
        top: 1px;
        left: 1px;
        bottom: 1px;
        display: flex;
        align-items: center;
        padding: 0 11px;
        border-radius: 7px 0 0 7px;
        background: var(--kp-primary-soft);
        border-right: 1px solid var(--kp-border);
        color: var(--kp-primary-dark);
        font-size: 14px;
        font-weight: 800;
        pointer-events: none;
    }

    .kp-input-with-prefix {
        padding-left: 58px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
    }

    .kp-help {
        margin-top: 5px;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.45;
    }

    .kp-error {
        margin-top: 5px;
        color: var(--kp-danger);
        font-size: 13px;
        font-weight: 600;
    }

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 14px;
        margin-bottom: 17px;
        border-radius: 9px;
        font-size: 14px;
        line-height: 1.5;
    }

    .kp-alert-warning {
        border: 1px solid #efdca7;
        background: var(--kp-warning-soft);
        color: #705200;
    }

    .kp-alert-danger {
        border: 1px solid #efc9c4;
        background: var(--kp-danger-soft);
        color: #8e2018;
    }

    .kp-alert-info {
        border: 1px solid #cfe2f2;
        background: var(--kp-info-soft);
        color: #245b7e;
    }

    .kp-alert-icon {
        flex: 0 0 auto;
        font-weight: 900;
    }

    /* STATUS */
    .kp-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        border: 1px solid transparent;
        font-size: 13px;
        font-weight: 800;
        line-height: 1;
        white-space: nowrap;
    }

    .kp-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .kp-status-draft {
        color: #5e6b71;
        background: #eef1f2;
        border-color: #dce2e4;
    }

    .kp-status-processing {
        color: var(--kp-info);
        background: var(--kp-info-soft);
        border-color: #cfe4f6;
    }

    .kp-status-processed {
        color: #6652a0;
        background: #f1edfb;
        border-color: #ded5f4;
    }

    .kp-status-reviewed {
        color: #176b73;
        background: #e8f5f6;
        border-color: #cce5e7;
    }

    .kp-status-approved {
        color: #146c5d;
        background: #e7f6f2;
        border-color: #c7e9e1;
    }

    .kp-status-posted {
        color: var(--kp-success);
        background: var(--kp-success-soft);
        border-color: #c8ead8;
    }

    .kp-status-cancelled {
        color: var(--kp-danger);
        background: var(--kp-danger-soft);
        border-color: #efc9c4;
    }

    .kp-status-preview {
        margin-top: 9px;
    }

    /* PERIOD PREVIEW */
    .kp-period-preview {
        display: none;
        margin-top: 12px;
        padding: 14px;
        border: 1px solid #c8dce2;
        border-radius: 9px;
        background: var(--kp-primary-soft);
    }

    .kp-period-preview.visible {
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
        color: var(--kp-primary-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .kp-preview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
    }

    .kp-preview-item {
        min-width: 0;
        padding: 10px;
        border: 1px solid rgba(13, 65, 84, 0.13);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.72);
    }

    .kp-preview-label {
        color: var(--kp-muted);
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .kp-preview-value {
        margin-top: 4px;
        color: var(--kp-text);
        font-size: 13px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    /* FORM FOOTER */
    .kp-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--kp-border);
    }

    .kp-form-footer-left,
    .kp-form-footer-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .kp-footer-note {
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.45;
    }

    /* SIDEBAR */
    .kp-sidebar-card {
        position: relative;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        box-shadow: var(--kp-shadow-soft);
        overflow: hidden;
    }

    .kp-sidebar-card::before {
        content: "";
        display: block;
        height: 5px;
        background: linear-gradient(
            90deg,
            var(--kp-primary-dark),
            var(--kp-primary),
            #2e7186
        );
    }

    .kp-sidebar-card + .kp-sidebar-card {
        margin-top: 18px;
    }

    .kp-sidebar-body {
        padding: 16px;
    }

    .kp-sidebar-title {
        margin: 0 0 12px;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-sidebar-text {
        margin: 0;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.55;
    }

    /* SUMMARY */
    .kp-period-summary {
        display: grid;
        gap: 10px;
    }

    .kp-summary-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px dashed var(--kp-border);
    }

    .kp-summary-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .kp-summary-label {
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .kp-summary-value {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* GUIDE */
    .kp-guide-list {
        display: grid;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .kp-guide-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding-bottom: 10px;
        border-bottom: 1px dashed var(--kp-border);
    }

    .kp-guide-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .kp-guide-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        flex: 0 0 24px;
        border-radius: 7px;
        background: var(--kp-primary-soft);
        border: 1px solid #cfe0e5;
        color: var(--kp-primary-dark);
        font-size: 12px;
        font-weight: 800;
    }

    .kp-guide-content {
        min-width: 0;
    }

    .kp-guide-title {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 800;
    }

    .kp-guide-text {
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.4;
    }

    /* WORKFLOW */
    .kp-workflow {
        display: grid;
        gap: 8px;
    }

    .kp-workflow-item {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 10px;
        border: 1px solid var(--kp-border);
        border-radius: 8px;
        background: #fbfdfe;
    }

    .kp-workflow-item.current {
        background: var(--kp-primary-soft);
        border-color: #c7dce3;
    }

    .kp-workflow-dot {
        width: 9px;
        height: 9px;
        flex: 0 0 9px;
        border-radius: 50%;
        background: var(--kp-border-dark);
    }

    .kp-workflow-item.current .kp-workflow-dot {
        background: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.1);
    }

    .kp-workflow-label {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 700;
    }

    .kp-workflow-current {
        margin-left: auto;
        color: var(--kp-primary);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
    }

    @media (max-width: 1050px) {
        .kp-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .kp-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .kp-sidebar-card + .kp-sidebar-card {
            margin-top: 0;
        }
    }

    @media (max-width: 800px) {
        .kp-page {
            padding: 14px 12px 28px;
        }

        .kp-header {
            flex-direction: column;
        }

        .kp-header-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .kp-form-grid {
            grid-template-columns: 1fr;
        }

        .kp-field-full {
            grid-column: auto;
        }

        .kp-sidebar {
            grid-template-columns: 1fr;
        }

        .kp-form-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .kp-form-footer-left,
        .kp-form-footer-right {
            width: 100%;
        }

        .kp-form-footer-right .kp-btn,
        .kp-form-footer-left .kp-btn {
            flex: 1;
        }

        .kp-preview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .kp-title {
            font-size: 22px;
        }

        .kp-header-actions .kp-btn {
            flex: 1 1 auto;
        }

        .kp-card-body {
            padding: 14px;
        }

        .kp-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kp-preview-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $currentPeriodId = old(
        'payroll_period_id',
        $payrollRun->payroll_period_id
    );

    $statusLabels = [
        'draft' => 'Draft',
        'processing' => 'Processing',
        'processed' => 'Processed',
        'reviewed' => 'Reviewed',
        'approved' => 'Approved',
        'posted' => 'Posted',
        'cancelled' => 'Cancelled',
    ];

    $runStatus = $payrollRun->status ?? 'draft';

    $displayRunStatus =
        $statusLabels[$runStatus] ?? ucfirst($runStatus);

    $periods = $payrollPeriods ?? collect();

    $isEditable = $runStatus === 'draft';
@endphp

<div class="kp-page">

    {{-- HEADER --}}
    <div class="kp-header">

        <div class="kp-header-left">

            <div class="kp-breadcrumb">

                <a href="{{ route('payroll-runs.index') }}">
                    Payroll Runs
                </a>

                <span>/</span>

                <a href="{{ route('payroll-runs.show', $payrollRun) }}">
                    {{ $payrollRun->run_number }}
                </a>

                <span>/</span>

                <span>Edit</span>

            </div>

            <h1 class="kp-title">
                Edit Payroll Run
            </h1>

            <p class="kp-subtitle">
                Update the payroll period or internal notes for
                <strong>{{ $payrollRun->run_number }}</strong>
                before payroll calculation begins.
            </p>

        </div>

        <div class="kp-header-actions">

            <a
                href="{{ route('payroll-runs.show', $payrollRun) }}"
                class="kp-btn kp-btn-secondary"
            >
                ← Back to Run
            </a>

        </div>

    </div>

    {{-- STATUS WARNING --}}
    @if (!$isEditable)

        <div class="kp-alert kp-alert-warning">

            <span class="kp-alert-icon">
                !
            </span>

            <div>
                <strong>This payroll run is {{ $displayRunStatus }}.</strong>

                Payroll run details should only be changed while the run is in
                <strong>Draft</strong> status. Processing, review, approval and
                posting stages are protected to preserve payroll integrity.
            </div>

        </div>

    @endif

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())

        <div class="kp-alert kp-alert-danger">

            <span class="kp-alert-icon">
                !
            </span>

            <div>

                <strong>
                    Please correct the following errors:
                </strong>

                <ul style="margin: 6px 0 0 18px; padding: 0;">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif

    <div class="kp-layout">

        {{-- MAIN --}}
        <main class="kp-main">

            <section class="kp-card">

                <div class="kp-card-header">

                    <div>

                        <h2 class="kp-card-title">
                            Payroll Run Details
                        </h2>

                        <p class="kp-card-description">
                            Update the setup information for this payroll run.
                        </p>

                    </div>

                    <span class="kp-status kp-status-{{ $runStatus }}">

                        <span class="kp-status-dot"></span>

                        {{ $displayRunStatus }}

                    </span>

                </div>

                <div class="kp-card-body">

                    <form
                        method="POST"
                        action="{{ route('payroll-runs.update', $payrollRun) }}"
                        id="payrollRunForm"
                    >

                        @csrf
                        @method('PUT')

                        <div class="kp-form-grid">

                            {{-- PAYROLL PERIOD --}}
                            <div class="kp-field kp-field-full">

                                <label
                                    for="payroll_period_id"
                                    class="kp-label"
                                >
                                    Payroll Period
                                    <span class="kp-required">*</span>
                                </label>

                                <select
                                    id="payroll_period_id"
                                    name="payroll_period_id"
                                    class="kp-select"
                                    required
                                    {{ !$isEditable ? 'disabled' : '' }}
                                >

                                    <option value="">
                                        Select payroll period
                                    </option>

                                    @forelse ($periods as $period)

                                        <option
                                            value="{{ $period->id }}"
                                            data-name="{{ $period->name }}"
                                            data-code="{{ $period->code }}"
                                            data-start="{{ $period->start_date?->format('d M Y') }}"
                                            data-end="{{ $period->end_date?->format('d M Y') }}"
                                            data-pay-date="{{ $period->pay_date?->format('d M Y') }}"
                                            data-status="{{ ucfirst($period->status) }}"
                                            @selected(
                                                (string) $currentPeriodId ===
                                                (string) $period->id
                                            )
                                        >
                                            {{ $period->name }}
                                            — {{ $period->code }}
                                        </option>

                                    @empty

                                        <option
                                            value=""
                                            disabled
                                        >
                                            No payroll periods available
                                        </option>

                                    @endforelse

                                </select>

                                @if (!$isEditable)

                                    <input
                                        type="hidden"
                                        name="payroll_period_id"
                                        value="{{ $currentPeriodId }}"
                                    >

                                @endif

                                @error('payroll_period_id')

                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                                <div class="kp-help">
                                    Only a draft payroll run should have its payroll
                                    period changed. The selected period must be valid
                                    for payroll processing.
                                </div>

                                {{-- PERIOD PREVIEW --}}
                                <div
                                    id="periodPreview"
                                    class="kp-period-preview"
                                    aria-live="polite"
                                >

                                    <div class="kp-preview-header">

                                        <div class="kp-preview-title">
                                            Selected Payroll Period
                                        </div>

                                        <span
                                            id="previewStatus"
                                            class="kp-status kp-status-draft"
                                        >
                                        </span>

                                    </div>

                                    <div class="kp-preview-grid">

                                        <div class="kp-preview-item">

                                            <div class="kp-preview-label">
                                                Period
                                            </div>

                                            <div
                                                id="previewName"
                                                class="kp-preview-value"
                                            >
                                                —
                                            </div>

                                        </div>

                                        <div class="kp-preview-item">

                                            <div class="kp-preview-label">
                                                Code
                                            </div>

                                            <div
                                                id="previewCode"
                                                class="kp-preview-value"
                                            >
                                                —
                                            </div>

                                        </div>

                                        <div class="kp-preview-item">

                                            <div class="kp-preview-label">
                                                Start
                                            </div>

                                            <div
                                                id="previewStart"
                                                class="kp-preview-value"
                                            >
                                                —
                                            </div>

                                        </div>

                                        <div class="kp-preview-item">

                                            <div class="kp-preview-label">
                                                End
                                            </div>

                                            <div
                                                id="previewEnd"
                                                class="kp-preview-value"
                                            >
                                                —
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- NOTES --}}
                            <div class="kp-field kp-field-full">

                                <label
                                    for="notes"
                                    class="kp-label"
                                >
                                    Internal Notes
                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    class="kp-textarea"
                                    maxlength="5000"
                                    placeholder="Enter any internal notes about this payroll run..."
                                    {{ !$isEditable ? 'readonly' : '' }}
                                >{{ old('notes', $payrollRun->notes) }}</textarea>

                                @error('notes')

                                    <div class="kp-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                                <div class="kp-help">
                                    Use this field for internal payroll processing
                                    notes, exceptional circumstances, instructions,
                                    or audit reference.
                                </div>

                            </div>

                        </div>

                        {{-- FOOTER --}}
                        <div class="kp-form-footer">

                            <div class="kp-form-footer-left">

                                <a
                                    href="{{ route('payroll-runs.show', $payrollRun) }}"
                                    class="kp-btn kp-btn-secondary"
                                >
                                    Cancel
                                </a>

                                <span class="kp-footer-note">
                                    @if ($isEditable)
                                        Changes are allowed while this run is in Draft.
                                    @else
                                        This payroll run is protected because processing has started.
                                    @endif
                                </span>

                            </div>

                            <div class="kp-form-footer-right">

                                @if ($isEditable)

                                    <button
                                        type="submit"
                                        class="kp-btn kp-btn-primary"
                                        id="savePayrollRunButton"
                                    >
                                        Save Changes
                                    </button>

                                @endif

                            </div>

                        </div>

                    </form>

                </div>

            </section>

        </main>

        {{-- SIDEBAR --}}
        <aside class="kp-sidebar">

            {{-- RUN SUMMARY --}}
            <section class="kp-sidebar-card">

                <div class="kp-sidebar-body">

                    <h2 class="kp-sidebar-title">
                        Current Payroll Run
                    </h2>

                    <div class="kp-period-summary">

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Run Number
                            </span>

                            <span class="kp-summary-value">
                                {{ $payrollRun->run_number }}
                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Status
                            </span>

                            <span class="kp-summary-value">

                                <span class="kp-status kp-status-{{ $runStatus }}">

                                    <span class="kp-status-dot"></span>

                                    {{ $displayRunStatus }}

                                </span>

                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Employees
                            </span>

                            <span class="kp-summary-value">
                                {{ number_format($payrollRun->employee_count ?? 0) }}
                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Gross Pay
                            </span>

                            <span class="kp-summary-value">
                                KES
                                {{ number_format(
                                    (float) ($payrollRun->gross_pay ?? 0),
                                    2
                                ) }}
                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Deductions
                            </span>

                            <span class="kp-summary-value">
                                KES
                                {{ number_format(
                                    (float) ($payrollRun->total_deductions ?? 0),
                                    2
                                ) }}
                            </span>

                        </div>

                        <div class="kp-summary-row">

                            <span class="kp-summary-label">
                                Net Pay
                            </span>

                            <span class="kp-summary-value">
                                KES
                                {{ number_format(
                                    (float) ($payrollRun->net_pay ?? 0),
                                    2
                                ) }}
                            </span>

                        </div>

                    </div>

                </div>

            </section>

            {{-- EDITING GUIDE --}}
            <section class="kp-sidebar-card">

                <div class="kp-sidebar-body">

                    <h2 class="kp-sidebar-title">
                        Editing Guide
                    </h2>

                    <ul class="kp-guide-list">

                        <li class="kp-guide-item">

                            <span class="kp-guide-number">
                                1
                            </span>

                            <div class="kp-guide-content">

                                <div class="kp-guide-title">
                                    Payroll Period
                                </div>

                                <div class="kp-guide-text">
                                    Confirm that the payroll run is linked to the correct
                                    payroll period before calculation.
                                </div>

                            </div>

                        </li>

                        <li class="kp-guide-item">

                            <span class="kp-guide-number">
                                2
                            </span>

                            <div class="kp-guide-content">

                                <div class="kp-guide-title">
                                    Internal Notes
                                </div>

                                <div class="kp-guide-text">
                                    Record exceptional instructions or information useful
                                    during payroll review.
                                </div>

                            </div>

                        </li>

                        <li class="kp-guide-item">

                            <span class="kp-guide-number">
                                3
                            </span>

                            <div class="kp-guide-content">

                                <div class="kp-guide-title">
                                    Recalculation
                                </div>

                                <div class="kp-guide-text">
                                    Changing the period does not automatically recalculate
                                    employee payroll.
                                </div>

                            </div>

                        </li>

                        <li class="kp-guide-item">

                            <span class="kp-guide-number">
                                4
                            </span>

                            <div class="kp-guide-content">

                                <div class="kp-guide-title">
                                    Review
                                </div>

                                <div class="kp-guide-text">
                                    Review employee earnings, allowances and statutory
                                    deductions after calculation.
                                </div>

                            </div>

                        </li>

                        <li class="kp-guide-item">

                            <span class="kp-guide-number">
                                5
                            </span>

                            <div class="kp-guide-content">

                                <div class="kp-guide-title">
                                    Approval
                                </div>

                                <div class="kp-guide-text">
                                    Approved payroll runs should not be edited because
                                    they form part of the payroll audit trail.
                                </div>

                            </div>

                        </li>

                    </ul>

                </div>

            </section>

            {{-- WORKFLOW --}}
            <section class="kp-sidebar-card">

                <div class="kp-sidebar-body">

                    <h2 class="kp-sidebar-title">
                        Payroll Workflow
                    </h2>

                    <div class="kp-workflow">

                        @php
                            $workflow = [
                                'draft' => 'Draft',
                                'processing' => 'Processing',
                                'processed' => 'Processed',
                                'reviewed' => 'Reviewed',
                                'approved' => 'Approved',
                                'posted' => 'Posted',
                            ];
                        @endphp

                        @foreach ($workflow as $workflowStatus => $workflowLabel)

                            <div
                                class="kp-workflow-item
                                    {{ $runStatus === $workflowStatus ? 'current' : '' }}"
                            >

                                <span class="kp-workflow-dot"></span>

                                <span class="kp-workflow-label">
                                    {{ $workflowLabel }}
                                </span>

                                @if ($runStatus === $workflowStatus)

                                    <span class="kp-workflow-current">
                                        Current
                                    </span>

                                @endif

                            </div>

                        @endforeach

                    </div>

                </div>

            </section>

            {{-- IMPORTANT NOTICE --}}
            <section class="kp-sidebar-card">

                <div class="kp-sidebar-body">

                    <h2 class="kp-sidebar-title">
                        Important
                    </h2>

                    <p class="kp-sidebar-text">

                        Editing this record only changes the payroll run setup.
                        It does not itself calculate salaries, statutory deductions,
                        allowances, pension contributions, or other payroll items.

                        <br><br>

                        After changing the payroll period, use
                        <strong>Calculate Payroll</strong> or
                        <strong>Recalculate</strong>
                        from the payroll run where appropriate.

                    </p>

                </div>

            </section>

            {{-- PROTECTION NOTICE --}}
            @if (!$isEditable)

                <section class="kp-sidebar-card">

                    <div class="kp-sidebar-body">

                        <h2 class="kp-sidebar-title">
                            Protected Run
                        </h2>

                        <p class="kp-sidebar-text">

                            This payroll run has already moved beyond the Draft stage.
                            Editing is therefore disabled to protect calculated payroll
                            values, approvals and the payroll audit trail.

                        </p>

                    </div>

                </section>

            @endif

        </aside>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const select =
            document.getElementById('payroll_period_id');

        const preview =
            document.getElementById('periodPreview');

        const previewName =
            document.getElementById('previewName');

        const previewCode =
            document.getElementById('previewCode');

        const previewStart =
            document.getElementById('previewStart');

        const previewEnd =
            document.getElementById('previewEnd');

        const previewStatus =
            document.getElementById('previewStatus');

        const form =
            document.getElementById('payrollRunForm');

        const saveButton =
            document.getElementById('savePayrollRunButton');

        function updatePreview() {

            if (!select || !preview) {
                return;
            }

            const option =
                select.options[select.selectedIndex];

            if (!option || !option.value) {

                preview.classList.remove('visible');

                return;
            }

            if (previewName) {
                previewName.textContent =
                    option.dataset.name || '—';
            }

            if (previewCode) {
                previewCode.textContent =
                    option.dataset.code || '—';
            }

            if (previewStart) {
                previewStart.textContent =
                    option.dataset.start || '—';
            }

            if (previewEnd) {
                previewEnd.textContent =
                    option.dataset.end || '—';
            }

            const status =
                option.dataset.status || 'Open';

            if (previewStatus) {

                previewStatus.textContent =
                    status;

                previewStatus.className =
                    'kp-status';

                const normalizedStatus =
                    status.toLowerCase();

                if (normalizedStatus === 'open') {

                    previewStatus.classList.add(
                        'kp-status-processing'
                    );

                } else if (
                    normalizedStatus === 'processing'
                ) {

                    previewStatus.classList.add(
                        'kp-status-processing'
                    );

                } else if (
                    normalizedStatus === 'processed'
                ) {

                    previewStatus.classList.add(
                        'kp-status-processed'
                    );

                } else if (
                    normalizedStatus === 'approved'
                ) {

                    previewStatus.classList.add(
                        'kp-status-approved'
                    );

                } else {

                    previewStatus.classList.add(
                        'kp-status-draft'
                    );
                }
            }

            preview.classList.add('visible');
        }

        if (select) {

            select.addEventListener(
                'change',
                updatePreview
            );

            updatePreview();
        }

        /*
         * Prevent accidental double submission.
         */
        if (form && saveButton) {

            form.addEventListener('submit', function () {

                saveButton.disabled = true;

                saveButton.textContent =
                    'Saving Changes...';

            });
        }

    });
</script>

</x-app-layout>
