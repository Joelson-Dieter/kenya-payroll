
<x-app-layout title="Statutory Return" pageTitle="Statutory Return">

    @php
        $type = $statutoryReturn->return_type;
        $status = $statutoryReturn->status;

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

        $employeeAmount = (float) ($statutoryReturn->employee_amount ?? 0);
        $employerAmount = (float) ($statutoryReturn->employer_amount ?? 0);

        $totalAmount = (float) (
            $statutoryReturn->total_amount
            ?? ($employeeAmount + $employerAmount)
        );

        $paidAmount = (float) ($statutoryReturn->paid_amount ?? 0);
        $outstandingAmount = max(0, $totalAmount - $paidAmount);

        $period = $statutoryReturn->payrollPeriod;
        $run = $statutoryReturn->payrollRun;

        $dueDate = $statutoryReturn->due_date
            ? \Carbon\Carbon::parse($statutoryReturn->due_date)
            : null;

        $submittedAt = $statutoryReturn->submitted_at
            ? \Carbon\Carbon::parse($statutoryReturn->submitted_at)
            : null;

        $paidAt = $statutoryReturn->paid_at
            ? \Carbon\Carbon::parse($statutoryReturn->paid_at)
            : null;

        $isFinalized = in_array(
            $status,
            ['submitted', 'paid', 'filed', 'cancelled'],
            true
        );

        $timelineStatuses = [
            'draft',
            'generated',
            'reviewed',
            'submitted',
            'paid',
            'filed',
        ];

        $currentTimelineIndex = array_search($status, $timelineStatuses, true);

        if ($currentTimelineIndex === false) {
            $currentTimelineIndex = -1;
        }

        $returnLabel = $returnLabels[$type]
            ?? ucwords(str_replace('_', ' ', $type));

        $statusLabel = $statusLabels[$status]
            ?? ucwords(str_replace('_', ' ', $status));
    @endphp

    <div class="kp-statutory-return-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div class="kp-page-heading">
                <div class="kp-eyebrow">PAYROLL COMPLIANCE</div>

                <h1>{{ $returnLabel }} Statutory Return</h1>

                <p>
                    View statutory liability, payroll source, workflow status
                    and payment details.
                </p>
            </div>

            <div class="kp-page-actions">
                <a href="{{ route('statutory-returns.index') }}"
                   class="kp-btn kp-btn-light">
                    <span>←</span><span>Back</span>
                </a>

                <a href="{{ route('statutory-returns.print', $statutoryReturn) }}"
                   class="kp-btn kp-btn-light"
                   target="_blank"
                   rel="noopener">
                    <span>🖨</span><span>Print</span>
                </a>

                <a href="{{ route('statutory-returns.export-csv', $statutoryReturn) }}"
                   class="kp-btn kp-btn-light">
                    <span>↓</span><span>Export CSV</span>
                </a>

                @if (! $isFinalized)
                    <a href="{{ route('statutory-returns.edit', $statutoryReturn) }}"
                       class="kp-btn kp-btn-primary">
                        <span>✎</span><span>Edit Return</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- FLASH MESSAGES --}}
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
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MAIN CONTENT --}}
        <div class="kp-content-grid">

            {{-- MAIN COLUMN --}}
            <div class="kp-main-column">

                {{-- RETURN HERO --}}
                <div class="kp-card kp-hero-card">
                    <div class="kp-hero">
                        <div class="kp-hero-content">
                            <div class="kp-eyebrow kp-eyebrow-light">
                                STATUTORY OBLIGATION
                            </div>

                            <h2>{{ $returnLabel }}</h2>

                            @if ($statutoryReturn->return_number)
                                <div class="kp-hero-number">
                                    Return No:
                                    <strong>{{ $statutoryReturn->return_number }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="kp-hero-status">{{ $statusLabel }}</div>
                    </div>

                    <div class="kp-stat-grid">
                        <div class="kp-stat-card">
                            <div class="kp-stat-label">Employee Amount</div>
                            <div class="kp-stat-value">
                                KSh {{ number_format($employeeAmount, 2) }}
                            </div>
                        </div>

                        <div class="kp-stat-card">
                            <div class="kp-stat-label">Employer Amount</div>
                            <div class="kp-stat-value">
                                KSh {{ number_format($employerAmount, 2) }}
                            </div>
                        </div>

                        <div class="kp-stat-card">
                            <div class="kp-stat-label">Total Liability</div>
                            <div class="kp-stat-value">
                                KSh {{ number_format($totalAmount, 2) }}
                            </div>
                        </div>
                    </div>

                    <div class="kp-total-row">
                        <div>
                            <div class="kp-total-label">Outstanding Balance</div>
                            <div class="kp-total-meta">
                                Paid: KSh {{ number_format($paidAmount, 2) }}
                            </div>
                        </div>

                        <div class="kp-total-value">
                            KSh {{ number_format($outstandingAmount, 2) }}
                        </div>
                    </div>
                </div>

                {{-- RETURN DETAILS --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h2>Return Details</h2>
                            <p>Core statutory return information.</p>
                        </div>
                    </div>

                    <div class="kp-info-grid">
                        <div class="kp-info-item">
                            <div class="kp-info-label">Return Type</div>
                            <div class="kp-info-value">{{ $returnLabel }}</div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Authority</div>
                            <div class="kp-info-value">
                                {{ $returnAuthorities[$type] ?? ($statutoryReturn->authority ?? '—') }}
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Return Number</div>
                            <div class="kp-info-value">
                                {{ $statutoryReturn->return_number ?: 'Not assigned' }}
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Current Status</div>
                            <div class="kp-info-value">
                                <span class="kp-status {{ $statusClasses[$status] ?? 'kp-status-draft' }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Period Start</div>
                            <div class="kp-info-value">
                                {{ $statutoryReturn->period_start
                                    ? \Carbon\Carbon::parse($statutoryReturn->period_start)->format('d M Y')
                                    : '—' }}
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Period End</div>
                            <div class="kp-info-value">
                                {{ $statutoryReturn->period_end
                                    ? \Carbon\Carbon::parse($statutoryReturn->period_end)->format('d M Y')
                                    : '—' }}
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Due Date</div>
                            <div class="kp-info-value">
                                @if ($dueDate)
                                    <span class="{{ $dueDate->isPast() && ! in_array($status, ['paid', 'filed', 'cancelled'], true) ? 'kp-overdue' : '' }}">
                                        {{ $dueDate->format('d M Y') }}
                                    </span>
                                @else
                                    Not set
                                @endif
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Created</div>
                            <div class="kp-info-value">
                                {{ $statutoryReturn->created_at
                                    ? $statutoryReturn->created_at->format('d M Y H:i')
                                    : '—' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAYROLL SOURCE --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h2>Payroll Source</h2>
                            <p>Payroll period and run from which this return was generated.</p>
                        </div>
                    </div>

                    <div class="kp-info-grid">
                        <div class="kp-info-item">
                            <div class="kp-info-label">Payroll Period</div>
                            <div class="kp-info-value">
                                @if ($period)
                                    {{ $period->name
                                        ?? (
                                            optional($period->start_date)->format('d M Y')
                                            . ' - ' .
                                            optional($period->end_date)->format('d M Y')
                                        ) }}
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Payroll Run</div>
                            <div class="kp-info-value">
                                {{ $run ? 'Run #' . $run->id : '—' }}
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Period Start</div>
                            <div class="kp-info-value">
                                {{ $statutoryReturn->period_start
                                    ? \Carbon\Carbon::parse($statutoryReturn->period_start)->format('d M Y')
                                    : ($period?->start_date?->format('d M Y') ?? '—') }}
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <div class="kp-info-label">Period End</div>
                            <div class="kp-info-value">
                                {{ $statutoryReturn->period_end
                                    ? \Carbon\Carbon::parse($statutoryReturn->period_end)->format('d M Y')
                                    : ($period?->end_date?->format('d M Y') ?? '—') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SUBMISSION AND PAYMENT --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h2>Submission &amp; Payment</h2>
                            <p>References and dates recorded during statutory processing.</p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-reference-grid">
                            <div class="kp-reference">
                                <div class="kp-reference-label">Submission Reference</div>
                                <div class="kp-reference-value">
                                    {{ $statutoryReturn->submission_reference ?: 'Not submitted' }}
                                </div>
                            </div>

                            <div class="kp-reference">
                                <div class="kp-reference-label">Submitted At</div>
                                <div class="kp-reference-value">
                                    {{ $submittedAt ? $submittedAt->format('d M Y H:i') : 'Not submitted' }}
                                </div>
                            </div>

                            <div class="kp-reference">
                                <div class="kp-reference-label">Payment Reference</div>
                                <div class="kp-reference-value">
                                    {{ $statutoryReturn->payment_reference ?: 'Not paid' }}
                                </div>
                            </div>

                            <div class="kp-reference">
                                <div class="kp-reference-label">Paid At</div>
                                <div class="kp-reference-value">
                                    {{ $paidAt ? $paidAt->format('d M Y H:i') : 'Not paid' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DOCUMENTS --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h2>Documents &amp; Export</h2>
                            <p>Print a formal copy or export return information to CSV.</p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-action-group">
                            <a href="{{ route('statutory-returns.print', $statutoryReturn) }}"
                               class="kp-btn kp-btn-primary"
                               target="_blank"
                               rel="noopener">
                                🖨 Print Return
                            </a>

                            <a href="{{ route('statutory-returns.export-csv', $statutoryReturn) }}"
                               class="kp-btn kp-btn-light">
                                ↓ Export CSV
                            </a>
                        </div>

                        <div class="kp-export-note">
                            The CSV export contains return identification, payroll period,
                            statutory liability, submission, payment and outstanding balance.
                        </div>
                    </div>
                </div>

                {{-- NOTES --}}
                @if ($statutoryReturn->notes)
                    <div class="kp-card">
                        <div class="kp-card-header">
                            <div><h2>Notes</h2></div>
                        </div>

                        <div class="kp-card-body">
                            <div class="kp-notes">{{ $statutoryReturn->notes }}</div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- SIDEBAR --}}
            <aside class="kp-side-column">

                {{-- WORKFLOW --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h2>Workflow</h2>
                            <p>Available actions for this return.</p>
                        </div>
                    </div>

                    <div class="kp-workflow">

                        @if (in_array($status, ['generated', 'reviewed'], true))
                            <button
                                type="button"
                                class="kp-btn kp-btn-primary kp-btn-full"
                                onclick="openSubmissionForm()">
                                Submit Return
                            </button>
                        @endif

                        @if ($status === 'submitted')
                            <button
                                type="button"
                                class="kp-btn kp-btn-success kp-btn-full"
                                onclick="openPaymentForm()">
                                Record Payment
                            </button>
                        @endif

                        @if ($status === 'paid')
                            <form method="POST"
                                  action="{{ route('statutory-returns.file', $statutoryReturn) }}">
                                @csrf
                                <button type="submit"
                                        class="kp-btn kp-btn-success kp-btn-full"
                                        onclick="return confirm('Mark this statutory return as filed?')">
                                    Mark as Filed
                                </button>
                            </form>
                        @endif

                        @if (in_array($status, ['draft', 'generated'], true))
                            <form method="POST"
                                  action="{{ route('statutory-returns.review', $statutoryReturn) }}">
                                @csrf
                                <button type="submit"
                                        class="kp-btn kp-btn-light kp-btn-full"
                                        onclick="return confirm('Mark this return as reviewed?')">
                                    Mark as Reviewed
                                </button>
                            </form>
                        @endif

                        @if (in_array($status, ['generated', 'reviewed', 'rejected'], true))
                            <form method="POST"
                                  action="{{ route('statutory-returns.regenerate', $statutoryReturn) }}">
                                @csrf
                                <button type="submit"
                                        class="kp-btn kp-btn-light kp-btn-full"
                                        onclick="return confirm('Regenerate this return from the payroll run?')">
                                    Regenerate
                                </button>
                            </form>
                        @endif

                        @if (! in_array($status, ['paid', 'filed', 'cancelled'], true))
                            <form method="POST"
                                  action="{{ route('statutory-returns.cancel', $statutoryReturn) }}">
                                @csrf
                                <button type="submit"
                                        class="kp-btn kp-btn-danger kp-btn-full"
                                        onclick="return confirm('Cancel this statutory return? This action should only be used when the return is no longer valid.')">
                                    Cancel Return
                                </button>
                            </form>
                        @endif

                        @if (in_array($status, ['paid', 'filed', 'cancelled'], true))
                            <div class="kp-empty">
                                No further workflow actions are available.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- QUICK ACTIONS --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h2>Quick Actions</h2>
                            <p>Documents and data.</p>
                        </div>
                    </div>

                    <div class="kp-workflow">
                        <a href="{{ route('statutory-returns.print', $statutoryReturn) }}"
                           class="kp-btn kp-btn-primary kp-btn-full"
                           target="_blank"
                           rel="noopener">
                            🖨 Print Return
                        </a>

                        <a href="{{ route('statutory-returns.export-csv', $statutoryReturn) }}"
                           class="kp-btn kp-btn-light kp-btn-full">
                            ↓ Export CSV
                        </a>
                    </div>
                </div>

                {{-- STATUS TIMELINE --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h2>Status Timeline</h2>
                            <p>Return processing lifecycle.</p>
                        </div>
                    </div>

                    <div class="kp-timeline">
                        @foreach ($timelineStatuses as $index => $timelineStatus)
                            @php
                                $isCompleted = $currentTimelineIndex >= $index;
                                $isCurrent = $status === $timelineStatus;

                                $timelineDate = match ($timelineStatus) {
                                    'draft' => $statutoryReturn->created_at,
                                    'generated' => $statutoryReturn->created_at,
                                    'reviewed' => $statutoryReturn->updated_at,
                                    'submitted' => $submittedAt,
                                    'paid' => $paidAt,
                                    'filed' => $statutoryReturn->updated_at,
                                    default => null,
                                };
                            @endphp

                            <div class="kp-timeline-item {{ $isCompleted ? 'completed' : '' }} {{ $isCurrent ? 'active' : '' }}">
                                <div class="kp-timeline-dot"></div>

                                <div class="kp-timeline-content">
                                    <div class="kp-timeline-title">
                                        {{ $statusLabels[$timelineStatus] ?? ucwords(str_replace('_', ' ', $timelineStatus)) }}
                                    </div>

                                    <div class="kp-timeline-date">
                                        {{ $timelineDate
                                            ? \Carbon\Carbon::parse($timelineDate)->format('d M Y H:i')
                                            : 'Pending' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if ($status === 'rejected')
                            <div class="kp-timeline-item active">
                                <div class="kp-timeline-dot"></div>
                                <div class="kp-timeline-content">
                                    <div class="kp-timeline-title">Rejected</div>
                                    <div class="kp-timeline-date">
                                        Return requires correction or review.
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($status === 'cancelled')
                            <div class="kp-timeline-item active">
                                <div class="kp-timeline-dot"></div>
                                <div class="kp-timeline-content">
                                    <div class="kp-timeline-title">Cancelled</div>
                                    <div class="kp-timeline-date">
                                        Return is no longer active.
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- PAYMENT SUMMARY --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <div><h2>Payment Summary</h2></div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-reference">
                            <div class="kp-reference-label">Total Liability</div>
                            <div class="kp-reference-value">
                                KSh {{ number_format($totalAmount, 2) }}
                            </div>
                        </div>

                        <div class="kp-reference">
                            <div class="kp-reference-label">Paid Amount</div>
                            <div class="kp-reference-value kp-success-text">
                                KSh {{ number_format($paidAmount, 2) }}
                            </div>
                        </div>

                        <div class="kp-reference">
                            <div class="kp-reference-label">Outstanding</div>
                            <div class="kp-reference-value {{ $outstandingAmount > 0 ? 'kp-danger-text' : 'kp-success-text' }}">
                                KSh {{ number_format($outstandingAmount, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    {{-- SUBMISSION REFERENCE MODAL --}}
    <div id="submissionModal"
         class="kp-modal"
         aria-hidden="true">

        <div class="kp-modal-dialog"
             role="dialog"
             aria-modal="true"
             aria-labelledby="submissionModalTitle">

            <div class="kp-card-header">
                <div>
                    <h2 id="submissionModalTitle">Submit Statutory Return</h2>
                    <p>Record the authority acknowledgement reference.</p>
                </div>

                <button type="button"
                        class="kp-btn kp-btn-light kp-btn-sm"
                        onclick="closeSubmissionForm()"
                        aria-label="Close">
                    ×
                </button>
            </div>

            <form method="POST"
                  action="{{ route('statutory-returns.submit', $statutoryReturn) }}"
                  id="submissionForm">
                @csrf

                <div class="kp-card-body">
                    <div class="kp-submission-notice">
                        <strong>Before you continue</strong>
                        <p>
                            Submit this return through the relevant authority's
                            official system first. Enter the actual acknowledgement
                            or submission reference issued by that authority.
                        </p>
                        <p>
                            This form records the reference in your payroll system;
                            it does not submit the return to the authority.
                        </p>
                    </div>

                    <div class="kp-form-group kp-form-group-last">
                        <label for="submission_reference" class="kp-label">
                            Submission Reference <span class="kp-required">*</span>
                        </label>

                        <input
                            id="submission_reference"
                            type="text"
                            name="submission_reference"
                            class="kp-input"
                            maxlength="150"
                            value="{{ old('submission_reference') }}"
                            placeholder="Enter the authority acknowledgement reference"
                            autocomplete="off"
                            required>

                        <div class="kp-help">
                            Required. Use the real reference provided by
                            {{ $returnAuthorities[$type] ?? 'the relevant authority' }}.
                            Do not enter an invented or temporary reference.
                        </div>
                    </div>
                </div>

                <div class="kp-modal-footer">
                    <button type="button"
                            class="kp-btn kp-btn-light"
                            onclick="closeSubmissionForm()">
                        Cancel
                    </button>

                    <button type="submit"
                            class="kp-btn kp-btn-primary">
                        Confirm Submission
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- PAYMENT MODAL --}}
    <div id="paymentModal"
         class="kp-modal"
         aria-hidden="true">

        <div class="kp-modal-dialog"
             role="dialog"
             aria-modal="true"
             aria-labelledby="paymentModalTitle">

            <div class="kp-card-header">
                <div>
                    <h2 id="paymentModalTitle">Record Payment</h2>
                    <p>Record payment made for this statutory return.</p>
                </div>

                <button type="button"
                        class="kp-btn kp-btn-light kp-btn-sm"
                        onclick="closePaymentForm()"
                        aria-label="Close">
                    ×
                </button>
            </div>

            <form method="POST"
                  action="{{ route('statutory-returns.payment', $statutoryReturn) }}">
                @csrf

                <div class="kp-card-body">
                    <div class="kp-form-group">
                        <label for="paid_amount" class="kp-label">Paid Amount</label>

                        <input
                            id="paid_amount"
                            type="number"
                            name="paid_amount"
                            class="kp-input"
                            step="0.01"
                            min="0.01"
                            max="{{ number_format($outstandingAmount, 2, '.', '') }}"
                            value="{{ number_format($outstandingAmount, 2, '.', '') }}"
                            required>

                        <div class="kp-help">
                            Outstanding: KSh {{ number_format($outstandingAmount, 2) }}
                        </div>
                    </div>

                    <div class="kp-form-group">
                        <label for="payment_reference" class="kp-label">
                            Payment Reference
                        </label>

                        <input
                            id="payment_reference"
                            type="text"
                            name="payment_reference"
                            class="kp-input"
                            maxlength="150"
                            placeholder="e.g. Bank, M-Pesa or payment confirmation reference"
                            required>
                    </div>

                    <div class="kp-form-group kp-form-group-last">
                        <label for="paid_at" class="kp-label">Payment Date</label>

                        <input
                            id="paid_at"
                            type="datetime-local"
                            name="paid_at"
                            class="kp-input"
                            value="{{ now()->format('Y-m-d\TH:i') }}"
                            required>
                    </div>
                </div>

                <div class="kp-modal-footer">
                    <button type="button"
                            class="kp-btn kp-btn-light"
                            onclick="closePaymentForm()">
                        Cancel
                    </button>

                    <button type="submit" class="kp-btn kp-btn-success">
                        Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dbe5e8;
            --kp-text: #17252d;
            --kp-muted: #6b7d84;
            --kp-success: #16794c;
            --kp-success-soft: #e8f6ef;
            --kp-warning: #a46b00;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-info: #1769aa;
            --kp-info-soft: #edf6ff;
            --kp-white: #fff;
            --kp-shadow: 0 3px 12px rgba(13, 65, 84, .06);
            --kp-radius: 10px;
        }

        .kp-statutory-return-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-statutory-return-page *,
        .kp-modal *,
        .kp-modal *::before,
        .kp-modal *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .kp-page-heading {
            min-width: 0;
            flex: 1 1 auto;
        }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: var(--kp-primary);
            font-size: 16px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: .02em;
            text-transform: uppercase;
        }

        .kp-eyebrow-light {
            margin-bottom: 6px;
            color: rgba(255,255,255,.78);
            font-size: 13px;
        }

        .kp-page-heading h1 {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 30px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-heading p {
            margin: 7px 0 0;
            max-width: 850px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-page-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 16px;
            line-height: 1.2;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background .18s ease, border-color .18s ease,
                color .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-light:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
            border-color: #c9dbe0;
        }

        .kp-btn-success {
            color: #fff;
            background: var(--kp-success);
            border-color: var(--kp-success);
        }

        .kp-btn-success:hover {
            color: #fff;
            background: #11663f;
            border-color: #11663f;
        }

        .kp-btn-danger {
            color: #fff;
            background: var(--kp-danger);
            border-color: var(--kp-danger);
        }

        .kp-btn-danger:hover {
            color: #fff;
            background: #951c13;
            border-color: #951c13;
        }

        .kp-btn-sm {
            min-height: 34px;
            padding: 6px 10px;
            font-size: 14px;
        }

        .kp-btn-full {
            width: 100%;
        }

        .kp-alert {
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-alert-success {
            color: #125b3a;
            background: var(--kp-success-soft);
            border-color: #bce4cf;
        }

        .kp-alert-danger {
            color: #8e1c14;
            background: var(--kp-danger-soft);
            border-color: #f0c1bc;
        }

        .kp-alert ul {
            margin: 6px 0 0 20px;
            padding: 0;
        }

        .kp-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 16px;
            align-items: start;
            width: 100%;
        }

        .kp-main-column,
        .kp-side-column {
            min-width: 0;
        }

        .kp-card {
            width: 100%;
            margin-bottom: 15px;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            box-shadow: var(--kp-shadow);
        }

        .kp-card:last-child {
            margin-bottom: 0;
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--kp-border);
            background: #fff;
        }

        .kp-card-header h2 {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            line-height: 1.25;
            font-weight: 800;
        }

        .kp-card-header p {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.4;
        }

        .kp-card-body {
            padding: 16px;
        }

        .kp-hero {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            padding: 20px;
            color: #fff;
            background: linear-gradient(135deg, var(--kp-primary), var(--kp-primary-dark));
        }

        .kp-hero-content {
            min-width: 0;
        }

        .kp-hero h2 {
            margin: 0;
            color: #fff;
            font-size: 28px;
            line-height: 1.15;
            font-weight: 800;
        }

        .kp-hero-number {
            margin-top: 7px;
            color: rgba(255,255,255,.84);
            font-size: 14px;
        }

        .kp-hero-status {
            flex: 0 0 auto;
            padding: 7px 11px;
            border: 1px solid rgba(255,255,255,.24);
            border-radius: 999px;
            color: #fff;
            background: rgba(255,255,255,.13);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            padding: 15px 16px 16px;
        }

        .kp-stat-card {
            min-width: 0;
            padding: 14px;
            background: #fbfdfe;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
        }

        .kp-stat-label {
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 700;
        }

        .kp-stat-value {
            margin-top: 6px;
            color: var(--kp-primary-dark);
            font-size: 21px;
            line-height: 1.2;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-total-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 16px;
            border-top: 1px solid var(--kp-border);
            background: var(--kp-primary-soft);
        }

        .kp-total-label {
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-total-meta {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-total-value {
            color: var(--kp-primary-dark);
            font-size: 24px;
            line-height: 1.2;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .kp-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-info-item {
            min-width: 0;
            padding: 13px 15px;
            border-bottom: 1px solid #edf2f4;
        }

        .kp-info-item:nth-child(odd) {
            border-right: 1px solid #edf2f4;
        }

        .kp-info-label {
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.3;
            font-weight: 700;
        }

        .kp-info-value {
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.4;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .kp-overdue {
            color: var(--kp-danger);
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 13px;
            line-height: 1;
            font-weight: 800;
        }

        .kp-status-draft {
            color: #59666b;
            background: #eef2f3;
        }

        .kp-status-generated {
            color: var(--kp-info);
            background: var(--kp-info-soft);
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

        .kp-reference-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .kp-reference {
            min-width: 0;
            margin-bottom: 10px;
            padding: 12px;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            background: #fbfdfe;
        }

        .kp-reference:last-child {
            margin-bottom: 0;
        }

        .kp-reference-label {
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .kp-reference-value {
            margin-top: 4px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            line-height: 1.4;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-success-text {
            color: var(--kp-success);
        }

        .kp-danger-text {
            color: var(--kp-danger);
        }

        .kp-action-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kp-export-note {
            margin-top: 9px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-notes {
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .kp-workflow {
            display: grid;
            gap: 8px;
            padding: 15px 16px 16px;
        }

        .kp-workflow form {
            margin: 0;
        }

        .kp-empty {
            padding: 5px 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
            text-align: center;
        }

        .kp-timeline {
            padding: 16px;
        }

        .kp-timeline-item {
            position: relative;
            display: flex;
            gap: 11px;
            padding-bottom: 18px;
        }

        .kp-timeline-item:last-child {
            padding-bottom: 0;
        }

        .kp-timeline-item:not(:last-child)::before {
            content: '';
            position: absolute;
            top: 16px;
            bottom: 0;
            left: 7px;
            width: 1px;
            background: var(--kp-border);
        }

        .kp-timeline-dot {
            position: relative;
            z-index: 1;
            width: 15px;
            height: 15px;
            flex: 0 0 15px;
            margin-top: 1px;
            border: 3px solid #fff;
            border-radius: 50%;
            background: #dce7ea;
            box-shadow: 0 0 0 1px var(--kp-border);
        }

        .kp-timeline-item.active .kp-timeline-dot {
            background: var(--kp-primary);
            box-shadow: 0 0 0 1px var(--kp-primary);
        }

        .kp-timeline-item.completed .kp-timeline-dot {
            background: var(--kp-success);
            box-shadow: 0 0 0 1px var(--kp-success);
        }

        .kp-timeline-content {
            min-width: 0;
        }

        .kp-timeline-title {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
        }

        .kp-timeline-date {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        /* MODALS */
        .kp-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            padding: 20px;
            overflow-y: auto;
            background: rgba(9, 47, 61, .48);
        }

        .kp-modal.is-open {
            display: block;
        }

        .kp-modal-dialog {
            width: 100%;
            max-width: 500px;
            margin: 8vh auto 30px;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 18px 50px rgba(0, 0, 0, .18);
        }

        .kp-form-group {
            margin-bottom: 13px;
        }

        .kp-form-group-last {
            margin-bottom: 0;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 700;
        }

        .kp-required {
            color: var(--kp-danger);
        }

        .kp-input {
            width: 100%;
            min-height: 42px;
            padding: 8px 11px;
            border: 1px solid var(--kp-border);
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: var(--kp-text);
            font-size: 16px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kp-input:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-submission-notice {
            margin-bottom: 16px;
            padding: 12px 13px;
            border: 1px solid #cbdfe7;
            border-radius: 8px;
            background: #f2f8fa;
            color: var(--kp-primary-dark);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-submission-notice p {
            margin: 7px 0 0;
        }

        .kp-modal-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding: 13px 16px;
            border-top: 1px solid var(--kp-border);
        }

        @media (max-width: 1100px) {
            .kp-content-grid {
                grid-template-columns: minmax(0, 1fr) 300px;
            }

            .kp-stat-value {
                font-size: 18px;
            }
        }

        @media (max-width: 900px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-page-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .kp-content-grid {
                grid-template-columns: 1fr;
            }

            .kp-side-column {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }

            .kp-side-column .kp-card {
                margin-bottom: 0;
            }
        }

        @media (max-width: 700px) {
            .kp-statutory-return-page {
                padding: 8px 10px 28px;
            }

            .kp-page-heading h1 {
                font-size: 26px;
            }

            .kp-stat-grid,
            .kp-info-grid,
            .kp-reference-grid,
            .kp-side-column {
                grid-template-columns: 1fr;
            }

            .kp-info-item:nth-child(odd) {
                border-right: 0;
            }

            .kp-hero {
                flex-direction: column;
            }

            .kp-hero-status {
                align-self: flex-start;
            }

            .kp-total-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-action-group {
                width: 100%;
            }

            .kp-action-group .kp-btn {
                flex: 1 1 auto;
            }
        }

        @media (max-width: 480px) {
            .kp-page-actions .kp-btn {
                width: 100%;
                flex: 1 1 100%;
            }

            .kp-card-header,
            .kp-card-body {
                padding-left: 13px;
                padding-right: 13px;
            }

            .kp-modal {
                padding: 10px;
            }

            .kp-modal-dialog {
                margin-top: 4vh;
            }

            .kp-modal-footer {
                flex-wrap: wrap;
            }

            .kp-modal-footer .kp-btn {
                flex: 1 1 auto;
            }
        }
    </style>

    <script>
        function openModal(modalId, focusId = null) {
            const modal = document.getElementById(modalId);

            if (!modal) {
                return;
            }

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            if (focusId) {
                window.setTimeout(() => {
                    document.getElementById(focusId)?.focus();
                }, 50);
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);

            if (!modal) {
                return;
            }

            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');

            if (!document.querySelector('.kp-modal.is-open')) {
                document.body.style.overflow = '';
            }
        }

        function openSubmissionForm() {
            openModal('submissionModal', 'submission_reference');
        }

        function closeSubmissionForm() {
            closeModal('submissionModal');
        }

        function openPaymentForm() {
            openModal('paymentModal', 'paid_amount');
        }

        function closePaymentForm() {
            closeModal('paymentModal');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSubmissionForm();
                closePaymentForm();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            ['submissionModal', 'paymentModal'].forEach(function (modalId) {
                const modal = document.getElementById(modalId);

                if (!modal) {
                    return;
                }

                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        closeModal(modalId);
                    }
                });
            });
        });
    </script>

</x-app-layout>
