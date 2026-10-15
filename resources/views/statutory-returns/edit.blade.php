<x-app-layout title="Edit Statutory Return">
<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-border: #d9e5e9;
        --kp-text: #17313b;
        --kp-muted: #6b7f87;
        --kp-success: #16794c;
        --kp-success-soft: #e8f6ef;
        --kp-danger: #b42318;
        --kp-danger-soft: #fff0ee;
        --kp-white: #ffffff;
        --kp-shadow: 0 4px 16px rgba(13, 65, 84, .07);
        --kp-radius: 12px;
    }

    .kp-page {
        width: 100%;
        max-width: none;
        padding: 18px 20px 30px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .kp-page * {
        box-sizing: border-box;
    }

    .kp-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .kp-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 25px;
        line-height: 1.2;
        font-weight: 700;
    }

    .kp-subtitle {
        margin: 5px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 13px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .kp-btn-primary {
        color: #fff;
        background: var(--kp-primary);
        border-color: var(--kp-primary);
    }

    .kp-btn-primary:hover {
        background: var(--kp-primary-dark);
        border-color: var(--kp-primary-dark);
    }

    .kp-btn-light {
        color: var(--kp-primary);
        background: #fff;
        border-color: var(--kp-border);
    }

    .kp-btn-light:hover {
        background: var(--kp-primary-soft);
    }

    .kp-alert {
        margin-bottom: 15px;
        padding: 11px 13px;
        border-radius: 9px;
        font-size: 14px;
        border: 1px solid transparent;
    }

    .kp-alert-danger {
        color: #8e1c14;
        background: var(--kp-danger-soft);
        border-color: #f0c1bc;
    }

    .kp-alert-success {
        color: #125b3a;
        background: var(--kp-success-soft);
        border-color: #bce4cf;
    }

    .kp-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 15px;
        align-items: start;
    }

    .kp-card {
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: var(--kp-radius);
        box-shadow: var(--kp-shadow);
        overflow: hidden;
        margin-bottom: 15px;
    }

    .kp-card:last-child {
        margin-bottom: 0;
    }

    .kp-card-header {
        padding: 14px 16px;
        border-bottom: 1px solid var(--kp-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .kp-card-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 16px;
        font-weight: 700;
    }

    .kp-card-subtitle {
        margin: 3px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-card-body {
        padding: 16px;
    }

    .kp-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .kp-field {
        min-width: 0;
    }

    .kp-field-full {
        grid-column: 1 / -1;
    }

    .kp-label {
        display: block;
        margin-bottom: 5px;
        color: var(--kp-text);
        font-size: 13px;
        font-weight: 600;
    }

    .kp-required {
        color: var(--kp-danger);
    }

    .kp-input,
    .kp-select,
    .kp-textarea {
        width: 100%;
        border: 1px solid var(--kp-border);
        border-radius: 8px;
        background: #fff;
        color: var(--kp-text);
        font-size: 14px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .kp-input,
    .kp-select {
        height: 40px;
        padding: 8px 10px;
    }

    .kp-textarea {
        min-height: 120px;
        padding: 10px;
        resize: vertical;
        line-height: 1.5;
    }

    .kp-input:focus,
    .kp-select:focus,
    .kp-textarea:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
    }

    .kp-help {
        margin-top: 5px;
        color: var(--kp-muted);
        font-size: 12px;
        line-height: 1.4;
    }

    .kp-error {
        margin-top: 5px;
        color: var(--kp-danger);
        font-size: 12px;
    }

    .kp-readonly {
        background: #f5f8f9;
        cursor: not-allowed;
    }

    .kp-summary {
        display: grid;
        gap: 9px;
    }

    .kp-summary-item {
        padding: 11px 12px;
        border: 1px solid var(--kp-border);
        border-radius: 9px;
        background: #fbfdfe;
    }

    .kp-summary-label {
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .kp-summary-value {
        margin-top: 4px;
        color: var(--kp-primary-dark);
        font-size: 14px;
        font-weight: 700;
        word-break: break-word;
    }

    .kp-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px;
        line-height: 1;
        font-weight: 700;
    }

    .kp-status-draft {
        color: #59666b;
        background: #eef2f3;
    }

    .kp-status-generated {
        color: #1769aa;
        background: #eaf4fc;
    }

    .kp-status-reviewed {
        color: #725400;
        background: #fff6d8;
    }

    .kp-status-submitted {
        color: #155f92;
        background: #e7f2fb;
    }

    .kp-status-paid,
    .kp-status-filed {
        color: #12643f;
        background: var(--kp-success-soft);
    }

    .kp-status-rejected,
    .kp-status-cancelled {
        color: #a51f17;
        background: var(--kp-danger-soft);
    }

    .kp-money-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .kp-money-card {
        padding: 12px;
        border: 1px solid var(--kp-border);
        border-radius: 9px;
        background: #fbfdfe;
    }

    .kp-money-label {
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .kp-money-value {
        margin-top: 5px;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 700;
    }

    .kp-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 13px 16px;
        border-top: 1px solid var(--kp-border);
        background: #fbfdfe;
    }

    .kp-notice {
        padding: 11px 12px;
        border-radius: 9px;
        border: 1px solid var(--kp-border);
        background: var(--kp-primary-soft);
        color: var(--kp-primary-dark);
        font-size: 13px;
        line-height: 1.5;
    }

    @media (max-width: 1000px) {
        .kp-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .kp-page {
            padding: 14px 12px 25px;
        }

        .kp-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kp-actions {
            width: 100%;
        }

        .kp-actions .kp-btn {
            flex: 1;
        }

        .kp-form-grid,
        .kp-money-grid {
            grid-template-columns: 1fr;
        }

        .kp-field-full {
            grid-column: auto;
        }

        .kp-form-footer {
            flex-direction: column;
        }

        .kp-form-footer .kp-btn {
            width: 100%;
        }
    }
</style>

@php
    $returnLabels = [
        'paye' => 'PAYE',
        'nssf' => 'NSSF',
        'shif' => 'SHIF',
        'housing_levy' => 'Housing Levy',
        'nita' => 'NITA',
        'pension' => 'Pension',
        'helb' => 'HELB',
    ];

    $returnAuthorities = [
        'paye' => 'KRA',
        'nssf' => 'NSSF',
        'shif' => 'SHA',
        'housing_levy' => 'KRA',
        'nita' => 'NITA',
        'pension' => 'Pension Scheme',
        'helb' => 'HELB',
    ];

    $statusLabels = [
        'draft' => 'Draft',
        'generated' => 'Generated',
        'reviewed' => 'Reviewed',
        'submitted' => 'Submitted',
        'paid' => 'Paid',
        'filed' => 'Filed',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
    ];

    $statusClasses = [
        'draft' => 'kp-status-draft',
        'generated' => 'kp-status-generated',
        'reviewed' => 'kp-status-reviewed',
        'submitted' => 'kp-status-submitted',
        'paid' => 'kp-status-paid',
        'filed' => 'kp-status-filed',
        'rejected' => 'kp-status-rejected',
        'cancelled' => 'kp-status-cancelled',
    ];

    $status = $statutoryReturn->status;
    $type = $statutoryReturn->return_type;

    $isLocked = in_array(
        $status,
        ['submitted', 'paid', 'filed', 'cancelled'],
        true
    );

    $employeeAmount = (float) ($statutoryReturn->employee_amount ?? 0);
    $employerAmount = (float) ($statutoryReturn->employer_amount ?? 0);
    $totalAmount = (float) (
        $statutoryReturn->total_amount
        ?? ($employeeAmount + $employerAmount)
    );

    $period = $statutoryReturn->payrollPeriod;
    $run = $statutoryReturn->payrollRun;
@endphp

<div class="kp-page">

    {{-- Header --}}
    <div class="kp-header">

        <div>
            <h1 class="kp-title">
                Edit Statutory Return
            </h1>

            <p class="kp-subtitle">
                Update return references, due date and notes before the return is finalized.
            </p>
        </div>

        <div class="kp-actions">

            <a
                href="{{ route('statutory-returns.show', $statutoryReturn) }}"
                class="kp-btn kp-btn-light"
            >
                ← Back to Return
            </a>

        </div>

    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="kp-alert kp-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="kp-alert kp-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="kp-alert kp-alert-danger">

            <strong>Please correct the following:</strong>

            <ul style="margin:6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    @if ($isLocked)

        <div class="kp-alert kp-alert-danger">
            This statutory return is
            <strong>
                {{ $statusLabels[$status] ?? ucwords(str_replace('_', ' ', $status)) }}
            </strong>
            and can no longer be edited.
            Use the workflow actions on the return details page instead.
        </div>

    @else

        <div class="kp-layout">

            {{-- Main Form --}}
            <div>

                <form
                    method="POST"
                    action="{{ route('statutory-returns.update', $statutoryReturn) }}"
                >

                    @csrf
                    @method('PUT')

                    {{-- Return Information --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div>
                                <h2 class="kp-card-title">
                                    Return Information
                                </h2>

                                <p class="kp-card-subtitle">
                                    Core statutory return information generated from payroll.
                                </p>
                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                {{-- Return Type --}}
                                <div class="kp-field">

                                    <label class="kp-label">
                                        Return Type
                                    </label>

                                    <input
                                        type="text"
                                        class="kp-input kp-readonly"
                                        value="{{ $returnLabels[$type] ?? ucwords(str_replace('_', ' ', $type)) }}"
                                        readonly
                                    >

                                    <div class="kp-help">
                                        Return type is determined when the statutory return is generated.
                                    </div>

                                </div>

                                {{-- Authority --}}
                                <div class="kp-field">

                                    <label class="kp-label">
                                        Authority
                                    </label>

                                    <input
                                        type="text"
                                        class="kp-input kp-readonly"
                                        value="{{ $returnAuthorities[$type] ?? ($statutoryReturn->authority ?? '') }}"
                                        readonly
                                    >

                                </div>

                                {{-- Payroll Period --}}
                                <div class="kp-field">

                                    <label class="kp-label">
                                        Payroll Period
                                    </label>

                                    <input
                                        type="text"
                                        class="kp-input kp-readonly"
                                        value="{{ $period
                                            ? ($period->name ?? (
                                                optional($period->start_date)->format('d M Y')
                                                . ' - ' .
                                                optional($period->end_date)->format('d M Y')
                                            ))
                                            : '—' }}"
                                        readonly
                                    >

                                </div>

                                {{-- Payroll Run --}}
                                <div class="kp-field">

                                    <label class="kp-label">
                                        Payroll Run
                                    </label>

                                    <input
                                        type="text"
                                        class="kp-input kp-readonly"
                                        value="{{ $run ? 'Run #' . $run->id : '—' }}"
                                        readonly
                                    >

                                </div>

                                {{-- Period Start --}}
                                <div class="kp-field">

                                    <label class="kp-label">
                                        Period Start
                                    </label>

                                    <input
                                        type="text"
                                        class="kp-input kp-readonly"
                                        value="{{ $statutoryReturn->period_start
                                            ? \Carbon\Carbon::parse($statutoryReturn->period_start)->format('d M Y')
                                            : '—' }}"
                                        readonly
                                    >

                                </div>

                                {{-- Period End --}}
                                <div class="kp-field">

                                    <label class="kp-label">
                                        Period End
                                    </label>

                                    <input
                                        type="text"
                                        class="kp-input kp-readonly"
                                        value="{{ $statutoryReturn->period_end
                                            ? \Carbon\Carbon::parse($statutoryReturn->period_end)->format('d M Y')
                                            : '—' }}"
                                        readonly
                                    >

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Editable Details --}}
                    <div class="kp-card">

                        <div class="kp-card-header">

                            <div>
                                <h2 class="kp-card-title">
                                    Editable Details
                                </h2>

                                <p class="kp-card-subtitle">
                                    Update the administrative details of this statutory return.
                                </p>
                            </div>

                        </div>

                        <div class="kp-card-body">

                            <div class="kp-form-grid">

                                {{-- Return Number --}}
                                <div class="kp-field">

                                    <label
                                        for="return_number"
                                        class="kp-label"
                                    >
                                        Return Number
                                    </label>

                                    <input
                                        type="text"
                                        id="return_number"
                                        name="return_number"
                                        class="kp-input @error('return_number') is-invalid @enderror"
                                        value="{{ old('return_number', $statutoryReturn->return_number) }}"
                                        maxlength="100"
                                        placeholder="Enter return number"
                                    >

                                    @error('return_number')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="kp-help">
                                        Enter the reference or return number issued by the relevant authority.
                                    </div>

                                </div>

                                {{-- Due Date --}}
                                <div class="kp-field">

                                    <label
                                        for="due_date"
                                        class="kp-label"
                                    >
                                        Due Date
                                        <span class="kp-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        id="due_date"
                                        name="due_date"
                                        class="kp-input @error('due_date') is-invalid @enderror"
                                        value="{{ old(
                                            'due_date',
                                            $statutoryReturn->due_date
                                                ? \Carbon\Carbon::parse($statutoryReturn->due_date)->format('Y-m-d')
                                                : ''
                                        ) }}"
                                        required
                                    >

                                    @error('due_date')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="kp-help">
                                        The deadline by which this statutory obligation should be settled.
                                    </div>

                                </div>

                                {{-- Submission Reference --}}
                                <div class="kp-field">

                                    <label
                                        for="submission_reference"
                                        class="kp-label"
                                    >
                                        Submission Reference
                                    </label>

                                    <input
                                        type="text"
                                        id="submission_reference"
                                        name="submission_reference"
                                        class="kp-input @error('submission_reference') is-invalid @enderror"
                                        value="{{ old('submission_reference', $statutoryReturn->submission_reference) }}"
                                        maxlength="150"
                                        placeholder="e.g. KRA / NSSF / SHA submission reference"
                                    >

                                    @error('submission_reference')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Payment Reference --}}
                                <div class="kp-field">

                                    <label
                                        for="payment_reference"
                                        class="kp-label"
                                    >
                                        Payment Reference
                                    </label>

                                    <input
                                        type="text"
                                        id="payment_reference"
                                        name="payment_reference"
                                        class="kp-input @error('payment_reference') is-invalid @enderror"
                                        value="{{ old('payment_reference', $statutoryReturn->payment_reference) }}"
                                        maxlength="150"
                                        placeholder="Enter payment reference if already paid"
                                    >

                                    @error('payment_reference')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                {{-- Notes --}}
                                <div class="kp-field kp-field-full">

                                    <label
                                        for="notes"
                                        class="kp-label"
                                    >
                                        Notes
                                    </label>

                                    <textarea
                                        id="notes"
                                        name="notes"
                                        class="kp-textarea @error('notes') is-invalid @enderror"
                                        maxlength="5000"
                                        placeholder="Add any relevant notes about this statutory return..."
                                    >{{ old('notes', $statutoryReturn->notes) }}</textarea>

                                    @error('notes')
                                        <div class="kp-error">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        <div class="kp-form-footer">

                            <a
                                href="{{ route('statutory-returns.show', $statutoryReturn) }}"
                                class="kp-btn kp-btn-light"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="kp-btn kp-btn-primary"
                            >
                                Save Changes
                            </button>

                        </div>

                    </div>

                </form>

            </div>

            {{-- Sidebar --}}
            <aside>

                {{-- Current Status --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div>
                            <h2 class="kp-card-title">
                                Current Status
                            </h2>

                            <p class="kp-card-subtitle">
                                Workflow state of this return.
                            </p>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div style="margin-bottom:12px;">
                            <span class="kp-status {{ $statusClasses[$status] ?? 'kp-status-draft' }}">
                                {{ $statusLabels[$status] ?? ucwords(str_replace('_', ' ', $status)) }}
                            </span>
                        </div>

                        <div class="kp-notice">
                            Editing is available only before the return is submitted, paid,
                            filed or cancelled.
                        </div>

                    </div>

                </div>

                {{-- Liability Summary --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div>
                            <h2 class="kp-card-title">
                                Liability Summary
                            </h2>

                            <p class="kp-card-subtitle">
                                Amounts generated from the payroll run.
                            </p>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-money-grid" style="grid-template-columns:1fr;">

                            <div class="kp-money-card">
                                <div class="kp-money-label">
                                    Employee Amount
                                </div>

                                <div class="kp-money-value">
                                    KSh {{ number_format($employeeAmount, 2) }}
                                </div>
                            </div>

                            <div class="kp-money-card">
                                <div class="kp-money-label">
                                    Employer Amount
                                </div>

                                <div class="kp-money-value">
                                    KSh {{ number_format($employerAmount, 2) }}
                                </div>
                            </div>

                            <div class="kp-money-card">
                                <div class="kp-money-label">
                                    Total Liability
                                </div>

                                <div class="kp-money-value">
                                    KSh {{ number_format($totalAmount, 2) }}
                                </div>
                            </div>

                        </div>

                        <div class="kp-help" style="margin-top:10px;">
                            Liability amounts are generated from payroll and cannot be
                            manually changed from this form.
                        </div>

                    </div>

                </div>

                {{-- Return Reference --}}
                <div class="kp-card">

                    <div class="kp-card-header">

                        <div>
                            <h2 class="kp-card-title">
                                Return Reference
                            </h2>
                        </div>

                    </div>

                    <div class="kp-card-body">

                        <div class="kp-summary">

                            <div class="kp-summary-item">
                                <div class="kp-summary-label">
                                    Return ID
                                </div>

                                <div class="kp-summary-value">
                                    #{{ $statutoryReturn->id }}
                                </div>
                            </div>

                            <div class="kp-summary-item">
                                <div class="kp-summary-label">
                                    Return Type
                                </div>

                                <div class="kp-summary-value">
                                    {{ $returnLabels[$type] ?? ucwords(str_replace('_', ' ', $type)) }}
                                </div>
                            </div>

                            <div class="kp-summary-item">
                                <div class="kp-summary-label">
                                    Authority
                                </div>

                                <div class="kp-summary-value">
                                    {{ $returnAuthorities[$type] ?? ($statutoryReturn->authority ?? '—') }}
                                </div>
                            </div>

                            @if ($statutoryReturn->created_at)
                                <div class="kp-summary-item">
                                    <div class="kp-summary-label">
                                        Generated
                                    </div>

                                    <div class="kp-summary-value">
                                        {{ $statutoryReturn->created_at->format('d M Y H:i') }}
                                    </div>
                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            </aside>

        </div>

    @endif

</div>

</x-app-layout>
