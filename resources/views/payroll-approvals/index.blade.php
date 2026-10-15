<x-app-layout title="Payroll Approval">
    <div class="kp-approval-page">
        <style>
            .kp-approval-page {
                --kp-primary: #0d4154;
                --kp-primary-dark: #082f3e;
                --kp-soft: #eaf3f6;
                --kp-border: #dce6ea;
                --kp-muted: #6b7f87;
                --kp-text: #243b44;
                --kp-success: #18794e;
                --kp-success-soft: #e7f6ee;
                --kp-info: #1769aa;
                --kp-info-soft: #e8f3fc;
                --kp-purple: #6941a5;
                --kp-purple-soft: #f1ebfc;
                --kp-teal: #087f8c;
                --kp-teal-soft: #e5f6f7;
                width: 100%;
                box-sizing: border-box;
                padding: 0 8px 28px;
                color: var(--kp-text);
                font-size: 16px;
            }

            .kp-approval-page *,
            .kp-approval-page *::before,
            .kp-approval-page *::after {
                box-sizing: border-box;
            }

            .kp-approval-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                flex-wrap: wrap;
                margin-bottom: 20px;
            }

            .kp-approval-breadcrumb {
                color: var(--kp-muted);
                font-size: 13px;
                margin-bottom: 7px;
            }

            .kp-approval-title {
                margin: 0;
                font-size: 26px;
                line-height: 1.25;
                font-weight: 800;
                color: var(--kp-primary-dark);
            }

            .kp-approval-description {
                margin: 7px 0 0;
                font-size: 14px;
                color: var(--kp-muted);
                line-height: 1.5;
                max-width: 720px;
            }

            .kp-approval-header-actions {
                display: flex;
                gap: 9px;
                flex-wrap: wrap;
            }

            .kp-approval-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                min-height: 40px;
                padding: 9px 14px;
                border-radius: 8px;
                border: 1px solid var(--kp-border);
                font-size: 14px;
                font-weight: 700;
                text-decoration: none;
                cursor: pointer;
                transition: background .15s ease, border-color .15s ease;
                white-space: nowrap;
            }

            .kp-approval-btn-primary {
                background: var(--kp-primary);
                border-color: var(--kp-primary);
                color: #fff;
            }

            .kp-approval-btn-primary:hover {
                background: var(--kp-primary-dark);
                border-color: var(--kp-primary-dark);
                color: #fff;
            }

            .kp-approval-btn-secondary {
                background: #fff;
                color: var(--kp-primary);
            }

            .kp-approval-btn-secondary:hover {
                background: var(--kp-soft);
            }

            .kp-approval-stats {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 14px;
                margin-bottom: 18px;
            }

            .kp-approval-stat {
                position: relative;
                min-width: 0;
                overflow: hidden;
                background: #fff;
                border: 1px solid var(--kp-border);
                border-radius: 12px;
                padding: 17px 18px;
                box-shadow: 0 3px 12px rgba(13, 65, 84, .045);
            }

            .kp-approval-stat::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                bottom: 0;
                width: 4px;
                background: var(--kp-primary);
            }

            .kp-approval-stat.reviewed::before {
                background: var(--kp-purple);
            }

            .kp-approval-stat.approved::before {
                background: var(--kp-success);
            }

            .kp-approval-stat.posted::before {
                background: var(--kp-teal);
            }

            .kp-approval-stat-label {
                color: var(--kp-muted);
                font-size: 12px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: .035em;
                line-height: 1.4;
            }

            .kp-approval-stat-value {
                color: var(--kp-primary-dark);
                font-size: 28px;
                font-weight: 800;
                margin-top: 7px;
                line-height: 1.2;
            }

            .kp-approval-stat-note {
                margin-top: 5px;
                color: var(--kp-muted);
                font-size: 13px;
                line-height: 1.45;
            }

            .kp-approval-filter,
            .kp-approval-table-card {
                background: #fff;
                border: 1px solid var(--kp-border);
                border-radius: 12px;
                box-shadow: 0 3px 14px rgba(13, 65, 84, .045);
                margin-bottom: 16px;
                overflow: hidden;
            }

            .kp-approval-filter {
                padding: 17px;
            }

            .kp-approval-section-title {
                font-size: 15px;
                font-weight: 800;
                color: var(--kp-primary-dark);
                margin: 0 0 13px;
            }

            .kp-approval-filter-grid {
                display: grid;
                grid-template-columns: minmax(200px, 1fr) minmax(180px, 230px) auto;
                gap: 12px;
                align-items: end;
            }

            .kp-approval-field {
                min-width: 0;
            }

            .kp-approval-field label {
                display: block;
                font-size: 13px;
                font-weight: 700;
                color: #405962;
                margin-bottom: 6px;
            }

            .kp-approval-input {
                display: block;
                width: 100%;
                min-width: 0;
                height: 42px;
                padding: 0 12px;
                border: 1px solid #cbd9df;
                border-radius: 8px;
                color: var(--kp-text);
                background: #fff;
                font-size: 14px;
                outline: none;
            }

            .kp-approval-input:focus {
                border-color: #6f9eac;
                box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
            }

            .kp-approval-filter-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .kp-approval-table-heading {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
                padding: 16px 18px;
                border-bottom: 1px solid var(--kp-border);
                background: #fbfdfe;
            }

            .kp-approval-table-title {
                margin: 0;
                color: var(--kp-primary-dark);
                font-size: 16px;
                font-weight: 800;
            }

            .kp-approval-table-subtitle {
                color: var(--kp-muted);
                font-size: 13px;
                margin-top: 4px;
            }

            .kp-approval-table-wrap {
                width: 100%;
                overflow-x: auto;
            }

            .kp-approval-table {
                width: 100%;
                min-width: 900px;
                border-collapse: collapse;
            }

            .kp-approval-table th {
                padding: 12px 14px;
                background: #f5f9fa;
                border-bottom: 1px solid var(--kp-border);
                text-align: left;
                color: #536a73;
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: .035em;
                font-weight: 800;
                white-space: nowrap;
            }

            .kp-approval-table td {
                padding: 14px;
                border-bottom: 1px solid #e9eff1;
                font-size: 14px;
                vertical-align: middle;
            }

            .kp-approval-table tbody tr:hover {
                background: #f8fbfc;
            }

            .kp-approval-table tbody tr:last-child td {
                border-bottom: 0;
            }

            .kp-approval-run-link {
                color: var(--kp-primary);
                font-weight: 800;
                text-decoration: none;
            }

            .kp-approval-run-link:hover {
                text-decoration: underline;
            }

            .kp-approval-muted {
                color: var(--kp-muted);
                font-size: 12px;
                margin-top: 4px;
            }

            .kp-approval-money {
                font-weight: 700;
                color: var(--kp-primary-dark);
                white-space: nowrap;
            }

            .kp-approval-status {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 10px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 800;
                white-space: nowrap;
            }

            .kp-approval-status::before {
                content: "";
                width: 6px;
                height: 6px;
                flex: 0 0 6px;
                border-radius: 50%;
                background: currentColor;
            }

            .kp-approval-status.processed {
                color: var(--kp-info);
                background: var(--kp-info-soft);
            }

            .kp-approval-status.reviewed {
                color: var(--kp-purple);
                background: var(--kp-purple-soft);
            }

            .kp-approval-status.approved {
                color: var(--kp-success);
                background: var(--kp-success-soft);
            }

            .kp-approval-status.posted {
                color: var(--kp-teal);
                background: var(--kp-teal-soft);
            }

            .kp-approval-empty {
                text-align: center;
                padding: 48px 20px;
            }

            .kp-approval-empty-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 52px;
                height: 52px;
                border-radius: 13px;
                background: var(--kp-soft);
                color: var(--kp-primary);
                font-size: 24px;
                margin-bottom: 12px;
            }

            .kp-approval-empty h3 {
                color: var(--kp-primary-dark);
                font-size: 17px;
                font-weight: 800;
                margin: 0;
            }

            .kp-approval-empty p {
                max-width: 500px;
                margin: 7px auto 17px;
                color: var(--kp-muted);
                font-size: 14px;
                line-height: 1.6;
            }

            .kp-approval-pagination {
                padding: 14px 17px;
                border-top: 1px solid var(--kp-border);
                background: #fbfdfe;
            }

            @media (max-width: 1100px) {
                .kp-approval-stats {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .kp-approval-filter-grid {
                    grid-template-columns: minmax(0, 1fr) minmax(180px, .7fr);
                }

                .kp-approval-filter-actions {
                    grid-column: 1 / -1;
                }
            }

            @media (max-width: 700px) {
                .kp-approval-page {
                    padding: 0 5px 24px;
                }

                .kp-approval-title {
                    font-size: 23px;
                }

                .kp-approval-stats {
                    grid-template-columns: 1fr;
                    gap: 10px;
                }

                .kp-approval-filter-grid {
                    grid-template-columns: 1fr;
                }

                .kp-approval-filter-actions {
                    grid-column: auto;
                }

                .kp-approval-filter-actions .kp-approval-btn {
                    flex: 1;
                }
            }

            @media (max-width: 500px) {
                .kp-approval-header-actions {
                    width: 100%;
                }

                .kp-approval-header-actions .kp-approval-btn {
                    flex: 1;
                }

                .kp-approval-stat {
                    padding: 15px 16px;
                }
            }
        </style>

        @php
            $statusLabels = [
                'processed' => 'Awaiting Review',
                'reviewed' => 'Awaiting Approval',
                'approved' => 'Awaiting Posting',
                'posted' => 'Posted',
            ];

            $selectedStatus = request('status', '');

            $isPostedView = $selectedStatus === 'posted';

            $isFiltered = request()->filled('search')
                || request()->filled('status');
        @endphp

        {{-- Header --}}
        <div class="kp-approval-header">
            <div>
                <div class="kp-approval-breadcrumb">
                    Payroll / Payroll Approval
                </div>

                <h1 class="kp-approval-title">Payroll Approval</h1>

                <p class="kp-approval-description">
                    Review processed payrolls, approve verified figures,
                    and track posted payroll runs from one place.
                </p>
            </div>

            <div class="kp-approval-header-actions">
                <a href="{{ route('payroll-runs.index') }}"
                   class="kp-approval-btn kp-approval-btn-secondary">
                    All Payroll Runs
                </a>

                <a href="{{ route('payroll-periods.index') }}"
                   class="kp-approval-btn kp-approval-btn-primary">
                    Payroll Periods
                </a>
            </div>
        </div>

        {{-- Summary cards --}}
        <div class="kp-approval-stats">
            <div class="kp-approval-stat">
                <div class="kp-approval-stat-label">Awaiting Review</div>

                <div class="kp-approval-stat-value">
                    {{ number_format($stats['processed'] ?? 0) }}
                </div>

                <div class="kp-approval-stat-note">
                    Processed runs requiring review
                </div>
            </div>

            <div class="kp-approval-stat reviewed">
                <div class="kp-approval-stat-label">Awaiting Approval</div>

                <div class="kp-approval-stat-value">
                    {{ number_format($stats['reviewed'] ?? 0) }}
                </div>

                <div class="kp-approval-stat-note">
                    Reviewed runs requiring authorization
                </div>
            </div>

            <div class="kp-approval-stat approved">
                <div class="kp-approval-stat-label">Awaiting Posting</div>

                <div class="kp-approval-stat-value">
                    {{ number_format($stats['approved'] ?? 0) }}
                </div>

                <div class="kp-approval-stat-note">
                    Approved runs ready for posting
                </div>
            </div>

            <div class="kp-approval-stat posted">
                <div class="kp-approval-stat-label">Posted Payrolls</div>

                <div class="kp-approval-stat-value">
                    {{ number_format($stats['posted'] ?? 0) }}
                </div>

                <div class="kp-approval-stat-note">
                    Completed payroll runs
                </div>
            </div>
        </div>

        {{-- Search and status filter --}}
        <div class="kp-approval-filter">
            <h2 class="kp-approval-section-title">Find a Payroll Run</h2>

            <form method="GET" action="{{ route('payroll-approvals.index') }}">
                <div class="kp-approval-filter-grid">
                    <div class="kp-approval-field">
                        <label for="approval-search">Search</label>

                        <input
                            id="approval-search"
                            class="kp-approval-input"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Run number or payroll period..."
                        >
                    </div>

                    <div class="kp-approval-field">
                        <label for="approval-status">Payroll Status</label>

                        <select
                            id="approval-status"
                            class="kp-approval-input"
                            name="status"
                        >
                            <option value="">Pending Approval Queue</option>

                            <option value="processed"
                                @selected($selectedStatus === 'processed')>
                                Awaiting Review
                            </option>

                            <option value="reviewed"
                                @selected($selectedStatus === 'reviewed')>
                                Awaiting Approval
                            </option>

                            <option value="approved"
                                @selected($selectedStatus === 'approved')>
                                Awaiting Posting
                            </option>

                            <option value="posted"
                                @selected($selectedStatus === 'posted')>
                                Posted Payrolls
                            </option>
                        </select>
                    </div>

                    <div class="kp-approval-filter-actions">
                        <button type="submit"
                                class="kp-approval-btn kp-approval-btn-primary">
                            Apply Filters
                        </button>

                        @if($isFiltered)
                            <a href="{{ route('payroll-approvals.index') }}"
                               class="kp-approval-btn kp-approval-btn-secondary">
                                Clear
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        {{-- Payroll table --}}
        <div class="kp-approval-table-card">
            <div class="kp-approval-table-heading">
                <div>
                    <h2 class="kp-approval-table-title">
                        {{ $isPostedView ? 'Posted Payrolls' : 'Approval Queue' }}
                    </h2>

                    <div class="kp-approval-table-subtitle">
                        Showing {{ $payrollRuns->firstItem() ?? 0 }}
                        to {{ $payrollRuns->lastItem() ?? 0 }}
                        of {{ $payrollRuns->total() }} payroll runs
                    </div>
                </div>

                <div class="kp-approval-table-subtitle">
                    @if($isPostedView)
                        Completed payroll runs
                    @elseif($selectedStatus === 'processed')
                        Payrolls awaiting review
                    @elseif($selectedStatus === 'reviewed')
                        Payrolls awaiting approval
                    @elseif($selectedStatus === 'approved')
                        Payrolls awaiting posting
                    @else
                        Processed · Reviewed · Approved
                    @endif
                </div>
            </div>

            @if($payrollRuns->count())
                <div class="kp-approval-table-wrap">
                    <table class="kp-approval-table">
                        <thead>
                            <tr>
                                <th>Payroll Run</th>
                                <th>Payroll Period</th>
                                <th>Gross Pay</th>
                                <th>Deductions</th>
                                <th>Net Pay</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($payrollRuns as $payrollRun)
                                @php
                                    $status = $payrollRun->status;

                                    $nextStage = match ($status) {
                                        'processed' => 'Review Run',
                                        'reviewed' => 'Approve Run',
                                        'approved' => 'Post Run',
                                        'posted' => 'View Posted Run',
                                        default => 'Open Run',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <a
                                            class="kp-approval-run-link"
                                            href="{{ route('payroll-runs.show', $payrollRun) }}"
                                        >
                                            {{ $payrollRun->run_number }}
                                        </a>

                                        <div class="kp-approval-muted">
                                            Created
                                            {{ optional($payrollRun->created_at)->format('d M Y') ?? '—' }}
                                        </div>
                                    </td>

                                    <td>
                                        @if($payrollRun->payrollPeriod)
                                            <strong>
                                                {{ $payrollRun->payrollPeriod->name }}
                                            </strong>

                                            @if($payrollRun->payrollPeriod->code)
                                                <div class="kp-approval-muted">
                                                    {{ $payrollRun->payrollPeriod->code }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="kp-approval-muted">
                                                Period unavailable
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="kp-approval-money">
                                            KES {{ number_format((float) $payrollRun->gross_pay, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kp-approval-money">
                                            KES {{ number_format((float) $payrollRun->total_deductions, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kp-approval-money">
                                            KES {{ number_format((float) $payrollRun->net_pay, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kp-approval-status {{ $status }}">
                                            {{ $statusLabels[$status] ?? ucfirst($status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('payroll-runs.show', $payrollRun) }}"
                                            class="kp-approval-btn {{ $status === 'posted' ? 'kp-approval-btn-secondary' : 'kp-approval-btn-primary' }}"
                                        >
                                            {{ $nextStage }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($payrollRuns->hasPages())
                    <div class="kp-approval-pagination">
                        {{ $payrollRuns->links() }}
                    </div>
                @endif
            @else
                <div class="kp-approval-empty">
                    <div class="kp-approval-empty-icon">
                        {{ $isPostedView ? '✓' : '↗' }}
                    </div>

                    <h3>
                        @if($isPostedView)
                            No posted payrolls found
                        @elseif($isFiltered)
                            No matching payroll runs found
                        @else
                            No payroll runs in the approval queue
                        @endif
                    </h3>

                    <p>
                        @if($isPostedView)
                            There are no posted payroll runs matching your search.
                            Posted payrolls will appear here once they have completed
                            the approval and posting workflow.
                        @elseif($isFiltered)
                            No payroll runs match the selected search or status.
                            Clear the filters to view the default approval queue.
                        @else
                            There are currently no processed, reviewed, or approved
                            payroll runs requiring action. You can view all payroll
                            runs or process a payroll run to begin the workflow.
                        @endif
                    </p>

                    @if($isFiltered)
                        <a
                            href="{{ route('payroll-approvals.index') }}"
                            class="kp-approval-btn kp-approval-btn-secondary"
                        >
                            Clear Filters
                        </a>
                    @else
                        <a
                            href="{{ route('payroll-runs.index') }}"
                            class="kp-approval-btn kp-approval-btn-primary"
                        >
                            View Payroll Runs
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>