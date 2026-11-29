<x-app-layout title="Statutory Returns" pageTitle="Statutory Returns">

    <div class="kp-statutory-returns-page">

        @php
            $returnsCollection = $statutoryReturns ?? $returns ?? collect();

            $returnTypes = $returnTypes ?? [
                'paye', 'nssf', 'shif', 'housing_levy', 'nita', 'pension', 'helb',
            ];

            $statuses = $statuses ?? [
                'draft', 'generated', 'reviewed', 'submitted',
                'paid', 'filed', 'rejected', 'cancelled',
            ];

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

            $totalReturns = method_exists($returnsCollection, 'total')
                ? $returnsCollection->total()
                : $returnsCollection->count();

            $totalLiability = $returnsCollection->sum(
                fn ($return) => (float) ($return->total_amount ?? 0)
            );

            $submittedCount = $returnsCollection->filter(
                fn ($return) => in_array(
                    $return->status,
                    ['submitted', 'paid', 'filed'],
                    true
                )
            )->count();

            $paidCount = $returnsCollection->filter(
                fn ($return) => in_array(
                    $return->status,
                    ['paid', 'filed'],
                    true
                )
            )->count();
        @endphp

        {{-- PAGE HEADER --}}
        <header class="kp-page-header">
            <div class="kp-page-heading">
                <div class="kp-eyebrow">COMPLIANCE & PAYROLL</div>
                <h1>Statutory Returns</h1>
                <p>
                    Manage payroll obligations, review liabilities, record
                    payments and track statutory filing status.
                </p>
            </div>

            <div class="kp-page-actions">
                <a href="{{ route('statutory-returns.create') }}"
                   class="kp-btn kp-btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M12 5v14"/>
                        <path d="M5 12h14"/>
                    </svg>
                    Generate Return
                </a>
            </div>
        </header>

        {{-- SUMMARY CARDS --}}
        <section class="kp-summary-grid" aria-label="Statutory return summary">

            <article class="kp-stat-card">
                <div class="kp-stat-icon kp-icon-neutral">
                    <svg width="22" height="22" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M6 3h9l4 4v14H6z"/>
                        <path d="M14 3v5h5"/>
                        <path d="M9 12h7"/>
                        <path d="M9 16h7"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <div class="kp-stat-label">Statutory Returns</div>
                    <div class="kp-stat-value kp-figure-primary">
                        {{ number_format($totalReturns) }}
                    </div>
                    <div class="kp-stat-note">Total matching records</div>
                </div>
            </article>

            <article class="kp-stat-card">
                <div class="kp-stat-icon kp-icon-neutral">
                    <svg width="22" height="22" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M3 10h18"/>
                        <path d="M7 15h4"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <div class="kp-stat-label">Total Liability</div>
                    <div class="kp-stat-value kp-figure-warning">
                        <span class="kp-currency">KSh</span>
                        {{ number_format($totalLiability, 2) }}
                    </div>
                    <div class="kp-stat-note">Liability in current results</div>
                </div>
            </article>

            <article class="kp-stat-card">
                <div class="kp-stat-icon kp-icon-neutral">
                    <svg width="22" height="22" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <div class="kp-stat-label">Submitted</div>
                    <div class="kp-stat-value kp-figure-info">
                        {{ number_format($submittedCount) }}
                    </div>
                    <div class="kp-stat-note">Submitted, paid or filed</div>
                </div>
            </article>

            <article class="kp-stat-card">
                <div class="kp-stat-icon kp-icon-neutral">
                    <svg width="22" height="22" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <div class="kp-stat-label">Paid or Filed</div>
                    <div class="kp-stat-value kp-figure-success">
                        {{ number_format($paidCount) }}
                    </div>
                    <div class="kp-stat-note">Completed payment or filing</div>
                </div>
            </article>

        </section>

        {{-- FILTERS --}}
        <section class="kp-card">
            <div class="kp-card-header">
                <div class="kp-section-heading">
                    <span class="kp-section-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M4 5h16"/>
                            <path d="M7 12h10"/>
                            <path d="M10 19h4"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="kp-card-title">Filter Returns</h2>
                        <p class="kp-card-description">
                            Find returns by statutory type, status or payroll period.
                        </p>
                    </div>
                </div>
            </div>

            <div class="kp-card-body">
                <form method="GET" action="{{ route('statutory-returns.index') }}">
                    <div class="kp-filter-grid">

                        <div class="kp-field">
                            <label for="return_type" class="kp-label">Return Type</label>
                            <select id="return_type" name="return_type" class="kp-select">
                                <option value="">All return types</option>
                                @foreach ($returnTypes as $type)
                                    <option value="{{ $type }}"
                                        @selected(request('return_type') === $type)>
                                        {{ $returnLabels[$type] ?? ucwords(str_replace('_', ' ', $type)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-field">
                            <label for="status" class="kp-label">Status</label>
                            <select id="status" name="status" class="kp-select">
                                <option value="">All statuses</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}"
                                        @selected(request('status') === $status)>
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-field">
                            <label for="payroll_period_id" class="kp-label">
                                Payroll Period
                            </label>
                            <select id="payroll_period_id"
                                    name="payroll_period_id"
                                    class="kp-select">
                                <option value="">All payroll periods</option>
                                @foreach (($payrollPeriods ?? []) as $period)
                                    <option value="{{ $period->id }}"
                                        @selected((string) request('payroll_period_id') === (string) $period->id)>
                                        {{ $period->name ?? (
                                            ($period->start_date ? \Illuminate\Support\Carbon::parse($period->start_date)->format('d M Y') : '—')
                                            . ' - ' .
                                            ($period->end_date ? \Illuminate\Support\Carbon::parse($period->end_date)->format('d M Y') : '—')
                                        ) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="kp-filter-actions">
                            <button type="submit" class="kp-btn kp-btn-primary">
                                <svg width="16" height="16" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     aria-hidden="true">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path d="m20 20-4-4"/>
                                </svg>
                                Apply Filters
                            </button>
                            <a href="{{ route('statutory-returns.index') }}"
                               class="kp-btn kp-btn-light">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </section>

        {{-- RETURNS REGISTER --}}
        <section class="kp-card">
            <div class="kp-card-header kp-register-header">
                <div class="kp-section-heading">
                    <span class="kp-section-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M5 4h14v16H5z"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h8"/>
                            <path d="M8 16h5"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="kp-card-title">Statutory Returns Register</h2>
                        <p class="kp-card-description">
                            Review obligations, deadlines, payments and filing status.
                        </p>
                    </div>
                </div>

                <div class="kp-toolbar-meta">
                    <span class="kp-count-badge">{{ number_format($totalReturns) }}</span>
                    <span class="kp-results-count">returns</span>
                </div>
            </div>

            @if ($returnsCollection->count())
                <div class="kp-table-wrap">
                    <table class="kp-table">
                        <thead>
                            <tr>
                                <th>Return</th>
                                <th>Type</th>
                                <th>Authority</th>
                                <th>Payroll Period</th>
                                <th>Due Date</th>
                                <th class="kp-number-heading">Employee</th>
                                <th class="kp-number-heading">Employer</th>
                                <th class="kp-number-heading">Total</th>
                                <th>Status</th>
                                <th class="kp-actions-heading">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($returnsCollection as $return)
                                @php
                                    $type = $return->return_type;

                                    $label = $returnLabels[$type]
                                        ?? ucwords(str_replace('_', ' ', $type));

                                    $authority = $returnAuthorities[$type]
                                        ?? ($return->authority ?? '—');

                                    $status = $return->status;

                                    $statusLabel = $statusLabels[$status] ?? ucfirst($status);

                                    $statusClass = $statusClasses[$status]
                                        ?? 'kp-status-generated';

                                    $period = $return->payrollPeriod;

                                    $totalAmount = (float) ($return->total_amount ?? 0);
                                    $paidAmount = (float) ($return->paid_amount ?? 0);

                                    $outstandingAmount = max(0, $totalAmount - $paidAmount);

                                    $isOverdue = $return->due_date
                                        && \Illuminate\Support\Carbon::parse($return->due_date)
                                            ->startOfDay()
                                            ->lt(now()->startOfDay())
                                        && !in_array(
                                            $status,
                                            ['paid', 'filed', 'cancelled'],
                                            true
                                        );

                                    /*
                                    |--------------------------------------------------------------------------
                                    | P10 Preparation Availability
                                    |--------------------------------------------------------------------------
                                    | Original P10 revisions are created from posted
                                    | payroll runs. Existing revisions are reviewed
                                    | rather than regenerated from this screen.
                                    */
                                    $hasP10Revision = $type === 'paye'
                                        && $return->p10Revisions()->exists();

                                    $linkedPayrollRun = $return->payrollRun;

                                    $canPrepareP10 = $type === 'paye'
                                        && !$hasP10Revision
                                        && $linkedPayrollRun
                                        && $linkedPayrollRun->status === 'posted';
                                @endphp

                                <tr>
                                    <td>
                                        <a href="{{ route('statutory-returns.show', $return) }}"
                                           class="kp-return-number">
                                            {{ $return->return_number ?: 'Return #' . $return->id }}
                                        </a>

                                        @if ($type === 'paye')
                                            <div class="kp-p10-action">
                                                @if ($hasP10Revision)
                                                    <a href="{{ route('statutory-returns.p10-review', [
                                                        'statutoryReturn' => $return->id
                                                    ]) }}"
                                                       class="kp-btn kp-btn-primary kp-btn-sm">
                                                        Review P10
                                                    </a>

                                                @elseif ($canPrepareP10)
                                                    <form method="POST"
                                                          action="{{ route('statutory-returns.prepare-p10', [
                                                              'statutoryReturn' => $return->id
                                                          ]) }}"
                                                          onsubmit="return confirm('Prepare the original P10 return using this posted payroll run?');">
                                                        @csrf

                                                        <button type="submit"
                                                                class="kp-btn kp-btn-primary kp-btn-sm">
                                                            Prepare P10
                                                        </button>
                                                    </form>

                                                @else
                                                    <span class="kp-p10-unavailable"
                                                          title="P10 preparation requires a linked posted payroll run.">
                                                        Payroll Not Posted
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="kp-muted">ID #{{ $return->id }}</div>
                                    </td>

                                    <td>
                                        <span class="kp-type">{{ $label }}</span>
                                    </td>

                                    <td>
                                        <span class="kp-authority">{{ $authority }}</span>
                                    </td>

                                    <td>
                                        @if ($period)
                                            <div class="kp-period">
                                                {{ $period->name ?? 'Payroll Period #' . $period->id }}
                                            </div>

                                            @if ($period->start_date && $period->end_date)
                                                <div class="kp-muted">
                                                    {{ \Illuminate\Support\Carbon::parse($period->start_date)->format('d M Y') }}
                                                    <span class="kp-date-separator">–</span>
                                                    {{ \Illuminate\Support\Carbon::parse($period->end_date)->format('d M Y') }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="kp-muted">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($return->due_date)
                                            <span class="{{ $isOverdue ? 'kp-due-overdue' : 'kp-due-date' }}">
                                                {{ \Illuminate\Support\Carbon::parse($return->due_date)->format('d M Y') }}
                                            </span>

                                            @if ($isOverdue)
                                                <div class="kp-overdue">Overdue</div>
                                            @endif
                                        @else
                                            <span class="kp-muted">—</span>
                                        @endif
                                    </td>

                                    <td class="kp-number-cell">
                                        <span class="kp-money">
                                            {{ number_format((float) ($return->employee_amount ?? 0), 2) }}
                                        </span>
                                    </td>

                                    <td class="kp-number-cell">
                                        <span class="kp-money">
                                            {{ number_format((float) ($return->employer_amount ?? 0), 2) }}
                                        </span>
                                    </td>

                                    <td class="kp-number-cell">
                                        <span class="kp-total-money">
                                            {{ number_format($totalAmount, 2) }}
                                        </span>

                                        @if ($paidAmount > 0 && $outstandingAmount > 0)
                                            <div class="kp-outstanding">
                                                {{ number_format($outstandingAmount, 2) }} outstanding
                                            </div>
                                        @elseif ($paidAmount > 0)
                                            <div class="kp-paid-text">Fully paid</div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="kp-status {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="kp-actions">
                                            <a href="{{ route('statutory-returns.show', $return) }}"
                                               class="kp-btn kp-btn-light kp-btn-sm">
                                                View
                                            </a>

                                            @if (!in_array($status, ['submitted', 'paid', 'filed', 'cancelled'], true))
                                                <a href="{{ route('statutory-returns.edit', $return) }}"
                                                   class="kp-btn kp-btn-light kp-btn-sm">
                                                    Edit
                                                </a>
                                            @endif

                                            <a href="{{ route('statutory-returns.print', $return) }}"
                                               class="kp-btn kp-btn-light kp-btn-sm"
                                               target="_blank"
                                               rel="noopener">
                                                Print
                                            </a>

                                            <a href="{{ route('statutory-returns.export-csv', $return) }}"
                                               class="kp-btn kp-btn-light kp-btn-sm">
                                                CSV
                                            </a>

                                            @if (in_array($status, ['generated', 'reviewed'], true)
                                                && $return->submission_reference)
                                                <button type="button"
                                                        class="kp-btn kp-btn-pay kp-btn-sm"
                                                        onclick="openPaymentModal(
                                                            {{ (int) $return->id }},
                                                            {{ \Illuminate\Support\Js::from($label) }},
                                                            {{ \Illuminate\Support\Js::from($outstandingAmount) }}
                                                        )">
                                                    Pay
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if (method_exists($returnsCollection, 'links'))
                    <div class="kp-pagination">
                        {{ $returnsCollection->withQueryString()->links() }}
                    </div>
                @endif
            @else
                <div class="kp-empty">
                    <div class="kp-empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.7"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M5 4h14v16H5z"/>
                            <path d="M8 8h8"/>
                            <path d="M8 12h5"/>
                        </svg>
                    </div>

                    <h3 class="kp-empty-title">No statutory returns found</h3>

                    <p class="kp-empty-text">
                        No returns match the selected filters. Generate a return
                        from a processed payroll run to begin the compliance workflow.
                    </p>

                    <a href="{{ route('statutory-returns.create') }}"
                       class="kp-btn kp-btn-primary">
                        <svg width="17" height="17" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M12 5v14"/>
                            <path d="M5 12h14"/>
                        </svg>
                        Generate First Return
                    </a>
                </div>
            @endif
        </section>

        {{-- SUPPORTED STATUTORY RETURNS --}}
        <section class="kp-card">
            <div class="kp-card-header">
                <div class="kp-section-heading">
                    <span class="kp-section-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M12 3 20 7v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="kp-card-title">Supported Statutory Returns</h2>
                        <p class="kp-card-description">
                            Statutory categories available in the payroll system.
                        </p>
                    </div>
                </div>
            </div>

            <div class="kp-card-body">
                <div class="kp-supported-grid">
                    @foreach ($returnTypes as $type)
                        @php
                            $label = $returnLabels[$type]
                                ?? ucwords(str_replace('_', ' ', $type));

                            $authority = $returnAuthorities[$type]
                                ?? 'Statutory Authority';
                        @endphp

                        <div class="kp-supported-item">
                            <div class="kp-supported-icon">
                                {{ strtoupper(substr($label, 0, 2)) }}
                            </div>

                            <div class="kp-supported-content">
                                <div class="kp-supported-name">{{ $label }}</div>
                                <div class="kp-supported-authority">{{ $authority }}</div>
                            </div>

                            <span class="kp-supported-check" aria-label="Supported">
                                <svg width="15" height="15" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2.2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

    </div>

    {{-- PAYMENT MODAL --}}
    <div id="paymentModal"
         class="kp-modal-backdrop"
         aria-hidden="true">

        <div class="kp-modal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="paymentModalTitle">

            <div class="kp-modal-header">
                <div class="kp-modal-heading">
                    <div>
                        <h3 id="paymentModalTitle" class="kp-modal-title">
                            Record Statutory Payment
                        </h3>
                        <p id="paymentModalSubtitle" class="kp-modal-subtitle">
                            Record payment against this statutory return.
                        </p>
                    </div>

                    <button type="button"
                            class="kp-close"
                            onclick="closePaymentModal()"
                            aria-label="Close payment dialog">
                        &times;
                    </button>
                </div>
            </div>

            <form id="paymentForm" method="POST" action="">
                @csrf

                <div class="kp-modal-body">
                    <div class="kp-field kp-modal-field">
                        <label for="paid_amount" class="kp-label">
                            Paid Amount (KSh)
                        </label>

                        <input type="number"
                               id="paid_amount"
                               name="paid_amount"
                               class="kp-input"
                               min="0.01"
                               step="0.01"
                               required>

                        <div id="paymentOutstanding" class="kp-field-help"></div>
                    </div>

                    <div class="kp-field kp-modal-field">
                        <label for="payment_reference" class="kp-label">
                            Payment Reference
                        </label>

                        <input type="text"
                               id="payment_reference"
                               name="payment_reference"
                               class="kp-input"
                               maxlength="150"
                               placeholder="Transaction or payment reference"
                               required>
                    </div>

                    <div class="kp-field">
                        <label for="paid_at" class="kp-label">Payment Date</label>

                        <input type="datetime-local"
                               id="paid_at"
                               name="paid_at"
                               class="kp-input"
                               required>
                    </div>
                </div>

                <div class="kp-modal-footer">
                    <button type="button"
                            class="kp-btn kp-btn-light"
                            onclick="closePaymentModal()">
                        Cancel
                    </button>

                    <button type="submit" class="kp-btn kp-btn-primary">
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
            --kp-primary-soft: #edf4f6;
            --kp-border: #dce6e9;
            --kp-text: #243640;
            --kp-muted: #71818a;
            --kp-success: #188452;
            --kp-success-soft: #edf8f1;
            --kp-warning: #b77912;
            --kp-warning-soft: #fff6e7;
            --kp-danger: #c03932;
            --kp-danger-soft: #fff0ef;
            --kp-info: #2875b8;
            --kp-info-soft: #eef6ff;
            --kp-shadow: 0 3px 12px rgba(18, 51, 63, .045);
            --kp-radius: 11px;
        }

        .kp-statutory-returns-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 6px 12px 28px;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-statutory-returns-page *,
        .kp-statutory-returns-page *::before,
        .kp-statutory-returns-page *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 17px;
        }

        .kp-page-heading {
            min-width: 0;
        }

        .kp-eyebrow {
            margin-bottom: 4px;
            color: var(--kp-primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .11em;
        }

        .kp-page-heading h1 {
            margin: 0;
            color: #183640;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.6px;
            line-height: 1.2;
        }

        .kp-page-heading p {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
        }

        .kp-page-actions {
            display: flex;
            flex-shrink: 0;
            justify-content: flex-end;
        }

        /* Buttons */
        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 8px 13px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background .16s ease, border-color .16s ease, box-shadow .16s ease;
        }

        .kp-btn:focus-visible,
        .kp-input:focus-visible,
        .kp-select:focus-visible,
        .kp-close:focus-visible {
            outline: 3px solid rgba(13, 65, 84, .2);
            outline-offset: 2px;
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 3px 7px rgba(13, 65, 84, .12);
        }

        .kp-btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-light {
            color: var(--kp-primary);
            background: #fff;
            border-color: #d7e2e6;
        }

        .kp-btn-light:hover {
            color: var(--kp-primary-dark);
            background: #f4f8f9;
            border-color: #bfcfd5;
        }

        .kp-btn-pay {
            color: #87570a;
            background: #fff7e8;
            border-color: #f0d9a9;
        }

        .kp-btn-pay:hover {
            background: #ffefcc;
            border-color: #e5c578;
        }

        .kp-btn-sm {
            min-height: 30px;
            padding: 5px 8px;
            border-radius: 6px;
            font-size: 12px;
        }

        /* P10 actions */
        .kp-p10-action {
            display: flex;
            align-items: center;
            margin-top: 7px;
        }

        .kp-p10-action form {
            display: inline-flex;
            margin: 0;
        }

        .kp-p10-unavailable {
            display: inline-flex;
            align-items: center;
            min-height: 30px;
            padding: 5px 8px;
            border: 1px solid #e6d7b8;
            border-radius: 6px;
            color: #80601f;
            background: #fff8e9;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        /* Summary cards */
        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .kp-stat-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            min-height: 112px;
            padding: 16px;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            background: #fff;
            box-shadow: var(--kp-shadow);
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kp-stat-card:hover {
            border-color: #c6d8de;
            box-shadow: 0 6px 18px rgba(18, 51, 63, .07);
        }

        .kp-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            border: 1px solid #e1eaed;
            border-radius: 10px;
            color: var(--kp-primary);
            background: #f6f9fa;
        }

        .kp-stat-content {
            min-width: 0;
            flex: 1;
        }

        .kp-stat-label {
            margin-bottom: 4px;
            color: #63747d;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-stat-value {
            overflow: hidden;
            font-size: clamp(20px, 1.7vw, 25px);
            font-weight: 800;
            letter-spacing: -.5px;
            line-height: 1.25;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-figure-primary { color: #176b88; }
        .kp-figure-warning { color: #b77912; }
        .kp-figure-info { color: #2875b8; }
        .kp-figure-success { color: #188452; }

        .kp-currency {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0;
        }

        .kp-stat-note {
            margin-top: 5px;
            color: #849199;
            font-size: 12px;
        }

        /* Cards */
        .kp-card {
            margin-bottom: 15px;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            background: #fff;
            box-shadow: var(--kp-shadow);
        }

        .kp-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 16px;
            border-bottom: 1px solid #e8eef0;
            background: #fff;
        }

        .kp-section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .kp-section-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border: 1px solid #dfe9ec;
            border-radius: 9px;
            color: var(--kp-primary);
            background: #f6f9fa;
        }

        .kp-card-title {
            margin: 0;
            color: #213943;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.35;
        }

        .kp-card-description {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .kp-card-body {
            padding: 15px 16px;
        }

        /* Filters */
        .kp-filter-grid {
            display: grid;
            grid-template-columns: minmax(150px, 1fr) minmax(150px, 1fr)
                minmax(190px, 1.2fr) auto;
            align-items: end;
            gap: 12px;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: #3e535d;
            font-size: 13px;
            font-weight: 750;
        }

        .kp-input,
        .kp-select {
            display: block;
            width: 100%;
            min-width: 0;
            height: 40px;
            padding: 7px 10px;
            border: 1px solid #d1dfe3;
            border-radius: 8px;
            outline: none;
            color: var(--kp-text);
            background: #fff;
            font-family: inherit;
            font-size: 14px;
            transition: border-color .16s ease, box-shadow .16s ease;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: #438093;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* Register table */
        .kp-register-header {
            min-height: 68px;
        }

        .kp-toolbar-meta {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
        }

        .kp-count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 27px;
            padding: 0 9px;
            border: 1px solid #dce7ea;
            border-radius: 7px;
            color: var(--kp-primary);
            background: #f4f8f9;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-results-count {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
            scrollbar-color: #c7d6db #f6f9fa;
            scrollbar-width: thin;
        }

        .kp-table {
            width: 100%;
            min-width: 1250px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
        }

        .kp-table th {
            padding: 12px 11px;
            border-bottom: 1px solid #dfe8eb;
            color: #61737c;
            background: #f7f9fa;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .045em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table th.kp-number-heading,
        .kp-table td.kp-number-cell {
            text-align: right;
        }

        .kp-table th.kp-actions-heading {
            text-align: right;
        }

        .kp-table td {
            padding: 12px 11px;
            border-bottom: 1px solid #edf1f3;
            vertical-align: middle;
        }

        .kp-table tbody tr {
            transition: background .14s ease;
        }

        .kp-table tbody tr:hover {
            background: #f9fbfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-return-number {
            color: #12617c;
            font-weight: 800;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .kp-return-number:hover {
            color: var(--kp-primary-dark);
            text-decoration: underline;
        }

        .kp-type {
            display: inline-flex;
            align-items: center;
            padding: 5px 8px;
            border: 1px solid #e0e9ec;
            border-radius: 6px;
            color: #355866;
            background: #f4f8f9;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-authority {
            color: #3d525c;
            font-weight: 700;
        }

        .kp-period {
            color: #354b55;
            font-weight: 700;
        }

        .kp-muted {
            color: #829099;
            font-size: 12px;
        }

        .kp-date-separator {
            padding: 0 2px;
            color: #a1adb3;
        }

        .kp-due-date,
        .kp-due-overdue {
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-due-date {
            color: #465d67;
        }

        .kp-due-overdue {
            color: var(--kp-danger);
        }

        .kp-money {
            color: #435963;
            font-weight: 650;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .kp-total-money {
            color: #176b88;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .kp-outstanding {
            margin-top: 3px;
            color: #b77912;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kp-overdue {
            margin-top: 3px;
            font-size: 11px;
            font-weight: 800;
        }

        .kp-paid-text {
            margin-top: 3px;
            color: var(--kp-success);
            font-size: 11px;
            font-weight: 800;
        }

        /* Status indicators */
        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status::before {
            content: "";
            width: 6px;
            height: 6px;
            flex: 0 0 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-draft,
        .kp-status-generated {
            color: #667781;
            background: #f2f5f6;
            border-color: #e6ecee;
        }

        .kp-status-reviewed {
            color: #246fa8;
            background: #eef6ff;
            border-color: #dbeafa;
        }

        .kp-status-submitted {
            color: #9b690c;
            background: #fff7e8;
            border-color: #f4e5c3;
        }

        .kp-status-paid,
        .kp-status-filed {
            color: #18794e;
            background: #edf8f1;
            border-color: #d9eee1;
        }

        .kp-status-rejected,
        .kp-status-cancelled {
            color: #b42318;
            background: #fff1f0;
            border-color: #f7ddda;
        }

        /* Row actions */
        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: nowrap;
            gap: 5px;
        }

        .kp-pagination {
            padding: 13px 16px;
            border-top: 1px solid #e8eef0;
            background: #fbfcfd;
        }

        /* Empty state */
        .kp-empty {
            padding: 48px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 13px;
            border: 1px solid #dce8eb;
            border-radius: 15px;
            color: var(--kp-primary);
            background: #f3f8f9;
        }

        .kp-empty-title {
            margin: 0 0 6px;
            color: #243e49;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 550px;
            margin: 0 auto 17px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        /* Supported return types */
        .kp-supported-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }

        .kp-supported-item {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 12px;
            border: 1px solid #e1e9ec;
            border-radius: 9px;
            background: #fff;
            transition: border-color .16s ease, background .16s ease;
        }

        .kp-supported-item:hover {
            border-color: #cbdde2;
            background: #fbfdfe;
        }

        .kp-supported-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border: 1px solid #e0e9ec;
            border-radius: 8px;
            color: var(--kp-primary);
            background: #f4f8f9;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-supported-content {
            min-width: 0;
            flex: 1;
        }

        .kp-supported-name {
            color: #314953;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kp-supported-authority {
            margin-top: 3px;
            color: #85929a;
            font-size: 12px;
        }

        .kp-supported-check {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 23px;
            height: 23px;
            flex: 0 0 23px;
            border-radius: 50%;
            color: #188452;
            background: #edf8f1;
        }

        /* Payment modal */
        .kp-modal-backdrop {
            position: fixed;
            z-index: 9999;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(8, 31, 40, .52);
            backdrop-filter: blur(3px);
        }

        .kp-modal-backdrop.active {
            display: flex;
        }

        .kp-modal {
            width: min(460px, 100%);
            max-height: calc(100vh - 36px);
            overflow-y: auto;
            border: 1px solid #dce6e9;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 22px 65px rgba(0, 0, 0, .2);
        }

        .kp-modal-header {
            padding: 16px 18px;
            border-bottom: 1px solid #e6edef;
        }

        .kp-modal-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .kp-modal-title {
            margin: 0;
            color: #203b46;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-modal-subtitle {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-modal-body {
            padding: 18px;
        }

        .kp-modal-field {
            margin-bottom: 14px;
        }

        .kp-field-help {
            margin-top: 6px;
            color: #9b690c;
            font-size: 12px;
            font-weight: 700;
        }

        .kp-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 13px 18px;
            border-top: 1px solid #e6edef;
            background: #fafcfc;
        }

        .kp-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            flex: 0 0 31px;
            border: 0;
            border-radius: 7px;
            color: #75848c;
            background: transparent;
            font-size: 24px;
            line-height: 1;
            cursor: pointer;
        }

        .kp-close:hover {
            color: var(--kp-primary);
            background: #f1f6f7;
        }

        /* Responsive layout */
        @media (max-width: 1250px) {
            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                align-self: end;
            }

            .kp-supported-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .kp-statutory-returns-page {
                padding: 5px 5px 22px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
            }

            .kp-page-heading h1 {
                font-size: 25px;
            }

            .kp-page-heading p {
                font-size: 14px;
            }

            .kp-page-actions,
            .kp-page-actions .kp-btn {
                width: 100%;
            }

            .kp-summary-grid {
                grid-template-columns: 1fr;
                gap: 9px;
            }

            .kp-stat-card {
                min-height: 98px;
                padding: 13px;
            }

            .kp-stat-value {
                font-size: 23px;
            }

            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                width: 100%;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

            .kp-card-header {
                align-items: flex-start;
            }

            .kp-register-header {
                flex-wrap: wrap;
            }

            .kp-supported-grid {
                grid-template-columns: 1fr;
            }

            .kp-card-body {
                padding: 12px;
            }

            .kp-modal-backdrop {
                padding: 10px;
            }
        }

        @media (max-width: 380px) {
            .kp-section-heading {
                align-items: flex-start;
                gap: 8px;
            }

            .kp-section-icon {
                width: 31px;
                height: 31px;
                flex-basis: 31px;
            }

            .kp-modal-footer {
                flex-direction: column-reverse;
            }

            .kp-modal-footer .kp-btn {
                width: 100%;
            }
        }
    </style>

    <script>
        (() => {
            const modal = document.getElementById('paymentModal');
            const form = document.getElementById('paymentForm');

            function formatKES(amount) {
                return Number(amount || 0).toLocaleString('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            window.openPaymentModal = function (returnId, returnLabel, outstandingAmount) {
                if (!modal || !form) {
                    return;
                }

                const amountInput = document.getElementById('paid_amount');
                const referenceInput = document.getElementById('payment_reference');
                const dateInput = document.getElementById('paid_at');
                const subtitle = document.getElementById('paymentModalSubtitle');
                const outstandingText = document.getElementById('paymentOutstanding');

                const amount = Math.max(0, Number(outstandingAmount || 0));

                form.action = "{{ url('/statutory-returns') }}/"
                    + encodeURIComponent(returnId)
                    + "/payment";

                subtitle.textContent = 'Record payment for ' + returnLabel + ' return.';
                amountInput.value = amount.toFixed(2);
                amountInput.max = amount > 0 ? amount.toFixed(2) : '';
                outstandingText.textContent = 'Outstanding balance: KSh ' + formatKES(amount);
                referenceInput.value = '';

                const now = new Date();

                const localDateTime = now.getFullYear()
                    + '-'
                    + String(now.getMonth() + 1).padStart(2, '0')
                    + '-'
                    + String(now.getDate()).padStart(2, '0')
                    + 'T'
                    + String(now.getHours()).padStart(2, '0')
                    + ':'
                    + String(now.getMinutes()).padStart(2, '0');

                dateInput.value = localDateTime;

                modal.classList.add('active');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';

                window.setTimeout(() => referenceInput.focus(), 50);
            };

            window.closePaymentModal = function () {
                if (!modal) {
                    return;
                }

                modal.classList.remove('active');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            };

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    window.closePaymentModal();
                }
            });

            modal?.addEventListener('click', function (event) {
                if (event.target === modal) {
                    window.closePaymentModal();
                }
            });
        })();
    </script>

</x-app-layout>