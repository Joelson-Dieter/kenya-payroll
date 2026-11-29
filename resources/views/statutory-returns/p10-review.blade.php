<x-app-layout title="P10 Return Review" pageTitle="P10 Return Review">

    @php
        $statusLabels = [
            'draft' => 'Draft',
            'review_required' => 'Review Required',
            'valid' => 'Valid',
            'reviewed' => 'Reviewed',
            'submitted' => 'Submitted',
            'filed' => 'Filed',
            'superseded' => 'Superseded',
        ];

        $revisionStatus = $revision->status ?? 'draft';

        $revisionStatusLabel = $statusLabels[$revisionStatus]
            ?? ucwords(str_replace('_', ' ', $revisionStatus));

        $periodStart = $revision->period_start
            ? \Carbon\Carbon::parse($revision->period_start)->format('d M Y')
            : 'Not available';

        $periodEnd = $revision->period_end
            ? \Carbon\Carbon::parse($revision->period_end)->format('d M Y')
            : 'Not available';

        $money = fn ($value) => 'KSh ' . number_format((float) $value, 2);

        $formatValue = fn ($value) => $value === null || $value === ''
            ? 'Not confirmed'
            : ucwords(str_replace('_', ' ', (string) $value));

        $isFinalized = in_array(
            $statutoryReturn->status,
            ['submitted', 'paid', 'filed', 'cancelled'],
            true
        ) || in_array(
            $revision->status,
            ['submitted', 'filed', 'cancelled', 'superseded'],
            true
        );

        $canShowExport = !$isFinalized && $totalEmployees > 0;
    @endphp

    <div class="kp-p10-review">

        {{-- HEADER --}}
        <div class="p10-header">
            <div>
                <div class="p10-eyebrow">PAYROLL COMPLIANCE / KRA / PAYE</div>

                <h1>P10 Return Review</h1>

                <p>
                    Review employee tax information, payroll figures and
                    outstanding validation requirements before filing.
                </p>
            </div>

            <div class="p10-header-actions">
                <a href="{{ route('statutory-returns.index') }}"
                   class="p10-btn p10-btn-light">
                    <span>←</span> All Returns
                </a>

                <a href="{{ route('statutory-returns.show', $statutoryReturn) }}"
                   class="p10-btn p10-btn-light">
                    Return Details
                </a>

                @if($canShowExport)
                    <a href="{{ route('statutory-returns.p10-export-csv', [
                        $statutoryReturn,
                        'revision_id' => $revision->id
                    ]) }}"
                       class="p10-btn p10-btn-download">
                        <span>↓</span> Download KRA P10 CSV
                    </a>
                @endif

                <button type="button"
                        onclick="window.print()"
                        class="p10-btn p10-btn-light">
                    Print Review
                </button>
            </div>
        </div>

        {{-- EXPORT STATUS --}}
        @if($canShowExport && ($employeesRequiringReview > 0 || $totalWarnings > 0))
            <div class="p10-notice">
                <strong>CSV export is available for validation.</strong>
                Some employee records still require attention. You can open
                the download action, but the system will prevent the CSV from
                being generated until all required employee checks are complete.
            </div>
        @elseif($canShowExport)
            <div class="p10-notice p10-notice-success">
                <strong>Employee validation summary:</strong>
                No employees are currently counted as requiring review.
                The export controller will perform the final checks before
                generating the CSV.
            </div>
        @elseif($isFinalized)
            <div class="p10-notice">
                <strong>Export unavailable.</strong>
                This return or revision has been finalized.
            </div>
        @else
            <div class="p10-notice">
                <strong>No employee records.</strong>
                There are no employee details available to export.
            </div>
        @endif

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="p10-flash p10-flash-success">
                <strong>Success:</strong> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p10-flash p10-flash-error">
                <strong>Notice:</strong> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p10-flash p10-flash-error">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($isFinalized)
            <div class="p10-notice">
                <strong>Read-only return.</strong>
                This return or revision has been finalized. Employee review
                information can no longer be edited here.
            </div>
        @endif

        {{-- WORKFLOW NAVIGATION --}}
        <div class="p10-navigation">
            <div class="p10-nav-step p10-nav-active">
                <span class="p10-nav-number">1</span>
                <span>Return Overview</span>
            </div>

            <div class="p10-nav-line"></div>

            <div class="p10-nav-step p10-nav-active">
                <span class="p10-nav-number">2</span>
                <span>Employee Review</span>
            </div>

            <div class="p10-nav-line"></div>

            <div class="p10-nav-step">
                <span class="p10-nav-number">3</span>
                <span>Validation</span>
            </div>

            <div class="p10-nav-line"></div>

            <div class="p10-nav-step">
                <span class="p10-nav-number">4</span>
                <span>Filing</span>
            </div>
        </div>

        {{-- RETURN INFORMATION --}}
        <section class="p10-panel">
            <div class="p10-panel-heading">
                <div>
                    <h2>Return Information</h2>
                    <p>Employer, period and revision details.</p>
                </div>

                <span class="p10-status">
                    {{ $revisionStatusLabel }}
                </span>
            </div>

            <div class="p10-info-grid">
                <div class="p10-info-item">
                    <label>Return Number</label>
                    <strong>{{ $statutoryReturn->return_number ?: 'Not assigned' }}</strong>
                </div>

                <div class="p10-info-item">
                    <label>Employer PIN</label>
                    <strong>{{ $revision->employer_pin ?: 'Missing employer PIN' }}</strong>
                </div>

                <div class="p10-info-item">
                    <label>Return Type</label>
                    <strong>{{ ucfirst($revision->return_type) }}</strong>
                </div>

                <div class="p10-info-item">
                    <label>Revision</label>
                    <strong>
                        {{ $revision->revision_number }}
                        ({{ ucfirst($revision->return_type) }})
                    </strong>
                </div>

                <div class="p10-info-item">
                    <label>Period Start</label>
                    <strong>{{ $periodStart }}</strong>
                </div>

                <div class="p10-info-item">
                    <label>Period End</label>
                    <strong>{{ $periodEnd }}</strong>
                </div>

                <div class="p10-info-item">
                    <label>Payroll Run</label>
                    <strong>#{{ $statutoryReturn->payroll_run_id ?: 'N/A' }}</strong>
                </div>

                <div class="p10-info-item">
                    <label>Submission Status</label>
                    <strong>{{ ucfirst($statutoryReturn->status) }}</strong>
                </div>
            </div>
        </section>

        {{-- REVIEW SUMMARY --}}
        <section class="p10-summary-grid">

            <div class="p10-summary-card">
                <div class="p10-summary-label">Employees</div>
                <div class="p10-summary-value">
                    {{ number_format($totalEmployees) }}
                </div>
                <div class="p10-summary-foot">Included in this P10 return</div>
            </div>

            <div class="p10-summary-card">
                <div class="p10-summary-label">Gross Pay</div>
                <div class="p10-summary-value p10-money">
                    {{ $money($totals['gross']) }}
                </div>
                <div class="p10-summary-foot">Total employee gross pay</div>
            </div>

            <div class="p10-summary-card">
                <div class="p10-summary-label">Taxable Pay</div>
                <div class="p10-summary-value p10-money">
                    {{ $money($totals['taxable']) }}
                </div>
                <div class="p10-summary-foot">Taxable payroll snapshot</div>
            </div>

            <div class="p10-summary-card p10-summary-highlight">
                <div class="p10-summary-label">PAYE Tax</div>
                <div class="p10-summary-value p10-money">
                    {{ $money($totals['paye']) }}
                </div>
                <div class="p10-summary-foot">PAYE recorded in posted payroll</div>
            </div>

        </section>

        {{-- CONTRIBUTION SUMMARY --}}
        <section class="p10-panel">
            <div class="p10-panel-heading">
                <div>
                    <h2>Other Payroll Figures</h2>
                    <p>Values carried forward from the posted payroll records.</p>
                </div>
            </div>

            <div class="p10-contribution-grid">
                <div>
                    <label>SHIF</label>
                    <strong>{{ $money($totals['shif']) }}</strong>
                </div>

                <div>
                    <label>NSSF</label>
                    <strong>{{ $money($totals['nssf']) }}</strong>
                </div>

                <div>
                    <label>Affordable Housing Levy</label>
                    <strong>{{ $money($totals['housing_levy']) }}</strong>
                </div>
            </div>
        </section>

        {{-- VALIDATION OVERVIEW --}}
        <section class="p10-panel">
            <div class="p10-panel-heading">
                <div>
                    <h2>Validation Overview</h2>
                    <p>Employee information that needs attention before filing.</p>
                </div>
            </div>

            <div class="p10-validation-grid">

                <div class="p10-validation-card">
                    <span class="p10-validation-number">
                        {{ $employeesValid }}
                    </span>
                    <span>Valid employee records</span>
                </div>

                <div class="p10-validation-card p10-warning-card">
                    <span class="p10-validation-number">
                        {{ $employeesRequiringReview }}
                    </span>
                    <span>Employees requiring review</span>
                </div>

                <div class="p10-validation-card p10-warning-card">
                    <span class="p10-validation-number">
                        {{ $totalWarnings }}
                    </span>
                    <span>Total validation warnings</span>
                </div>

            </div>

            @if($employeesRequiringReview > 0)
                <div class="p10-notice">
                    <strong>Review required.</strong>
                    Some employee information has not been captured or confirmed.
                    These records should be checked before the return is approved
                    for filing.
                </div>
            @else
                <div class="p10-notice p10-notice-success">
                    All employee records currently have a valid validation status.
                    Please still verify the information before filing.
                </div>
            @endif
        </section>

        {{-- EMPLOYEE DETAILS --}}
        <section class="p10-panel">
            <div class="p10-panel-heading p10-employee-heading">
                <div>
                    <h2>Employee P10 Details</h2>
                    <p>
                        Review each employee's identification, tax classification
                        and payroll figures. Use the review link to open an
                        individual employee record.
                    </p>
                </div>

                <span class="p10-record-count">
                    {{ $totalEmployees }} Employees
                </span>
            </div>

            <div class="p10-table-wrap">
                <table class="p10-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>PIN</th>
                            <th>Resident Status</th>
                            <th class="text-right">Gross Pay</th>
                            <th class="text-right">Taxable Pay</th>
                            <th class="text-right">PAYE</th>
                            <th>Validation</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($employeeDetails as $employee)
                            @php
                                $errors = $employee->validation_errors ?? [];

                                if (! is_array($errors)) {
                                    $errors = [];
                                }

                                $employeeStatus = $employee->validation_status ?? 'pending';

                                $employeeStatusLabel = $statusLabels[$employeeStatus]
                                    ?? ucwords(str_replace('_', ' ', $employeeStatus));
                            @endphp

                            <tr>
                                <td>
                                    <div class="p10-employee-name">
                                        {{ $employee->employee_name }}
                                    </div>

                                    <div class="p10-employee-meta">
                                        {{ $employee->statutoryReturnItem?->employee_number ?? 'Employee' }}
                                    </div>

                                    @if(!$isFinalized)
                                        <div class="p10-employee-action">
                                            <a href="{{ route('statutory-returns.p10-employee.edit', [$statutoryReturn, $employee]) }}">
                                                Review employee
                                            </a>
                                        </div>
                                    @else
                                        <div class="p10-employee-readonly">
                                            Read-only
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $employee->employee_pin ?: 'Not captured' }}
                                </td>

                                <td>
                                    {{ $formatValue($employee->resident_status) }}
                                </td>

                                <td class="text-right">
                                    {{ $money($employee->total_gross_pay) }}
                                </td>

                                <td class="text-right">
                                    {{ $money($employee->taxable_pay) }}
                                </td>

                                <td class="text-right p10-paye">
                                    {{ $money($employee->paye_tax) }}
                                </td>

                                <td>
                                    <span class="p10-row-status {{ $employeeStatus === 'valid' ? 'p10-row-valid' : 'p10-row-warning' }}">
                                        {{ $employeeStatusLabel }}
                                    </span>

                                    @if(count($errors))
                                        <div class="p10-warning-count">
                                            {{ count($errors) }} warning(s)
                                        </div>
                                    @endif
                                </td>
                            </tr>

                            @if(count($errors))
                                <tr class="p10-warning-row">
                                    <td colspan="7">
                                        <div class="p10-warning-list">
                                            <strong>
                                                Review notes — {{ $employee->employee_name }}
                                            </strong>

                                            <ul>
                                                @foreach($errors as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endif

                        @empty
                            <tr>
                                <td colspan="7" class="p10-empty">
                                    No employee details were found for this revision.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($totalEmployees > 0)
                        <tfoot>
                            <tr>
                                <th colspan="3">TOTAL</th>
                                <th class="text-right">{{ $money($totals['gross']) }}</th>
                                <th class="text-right">{{ $money($totals['taxable']) }}</th>
                                <th class="text-right">{{ $money($totals['paye']) }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </section>

        {{-- ADDITIONAL RETURN SECTIONS --}}
        <section class="p10-panel">
            <div class="p10-panel-heading">
                <div>
                    <h2>Additional P10 Information</h2>
                    <p>Other payment and benefit records associated with this revision.</p>
                </div>
            </div>

            <div class="p10-additional-grid">
                <div class="p10-additional-item">
                    <span>Lump-sum payments</span>
                    <strong>{{ $revision->lumpSumPayments->count() }}</strong>
                    <small>Separate records requiring verification</small>
                </div>

                <div class="p10-additional-item">
                    <span>Fringe benefits</span>
                    <strong>{{ $revision->fringeBenefits->count() }}</strong>
                    <small>Separate records requiring verification</small>
                </div>
            </div>

            <div class="p10-notice">
                Payroll figures do not automatically establish whether an employee
                received additional non-cash benefits, lump-sum payments or other
                taxable items. Confirm these separately where applicable.
            </div>
        </section>

        {{-- FOOTER NAVIGATION --}}
        <div class="p10-footer-actions">
            <a href="{{ route('statutory-returns.show', $statutoryReturn) }}"
               class="p10-btn p10-btn-light">
                ← Back to Return Details
            </a>

            <a href="{{ route('statutory-returns.index') }}"
               class="p10-btn p10-btn-primary">
                All Statutory Returns
            </a>
        </div>

        <div class="p10-disclaimer">
            <strong>Important:</strong>
            This page is a payroll-based review of the P10 information.
            It is not confirmation of successful KRA filing. Verify all
            classifications, benefits, deductions and applicable KRA requirements
            before submitting the return.
        </div>

    </div>

    <style>
        .kp-p10-review {
            --p10-primary: #0d4154;
            --p10-primary-dark: #092f3d;
            --p10-border: #dce4e8;
            --p10-muted: #64748b;
            --p10-text: #243746;
            --p10-background: #f5f8fa;
            color: var(--p10-text);
            font-size: 16px;
            width: 100%;
            padding: 4px 0 28px;
        }

        .kp-p10-review * {
            box-sizing: border-box;
        }

        .kp-p10-review .p10-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .kp-p10-review .p10-eyebrow {
            color: var(--p10-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            margin-bottom: 7px;
        }

        .kp-p10-review h1 {
            color: var(--p10-primary);
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
            margin: 0 0 7px;
        }

        .kp-p10-review .p10-header p,
        .kp-p10-review .p10-panel-heading p {
            color: var(--p10-muted);
            font-size: 16px;
            margin: 0;
        }

        .kp-p10-review .p10-header-actions,
        .kp-p10-review .p10-footer-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .kp-p10-review .p10-btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: .2s ease;
        }

        .kp-p10-review .p10-btn-primary {
            color: #fff;
            background: var(--p10-primary);
            border-color: var(--p10-primary);
        }

        .kp-p10-review .p10-btn-primary:hover {
            background: var(--p10-primary-dark);
        }

        .kp-p10-review .p10-btn-download {
            color: #fff;
            background: #167044;
            border-color: #167044;
        }

        .kp-p10-review .p10-btn-download:hover {
            background: #105b37;
            border-color: #105b37;
        }

        .kp-p10-review .p10-btn-light {
            color: var(--p10-primary);
            background: #fff;
            border-color: var(--p10-border);
        }

        .kp-p10-review .p10-btn-light:hover {
            background: #f0f5f7;
        }

        .kp-p10-review .p10-flash {
            padding: 14px 16px;
            border-radius: 7px;
            margin-bottom: 17px;
            font-size: 15px;
            line-height: 1.6;
        }

        .kp-p10-review .p10-flash-success {
            color: #24613c;
            background: #f0f8f3;
            border: 1px solid #c9e4d2;
        }

        .kp-p10-review .p10-flash-error {
            color: #9b2929;
            background: #fff4f3;
            border: 1px solid #f0ceca;
        }

        .kp-p10-review .p10-flash ul {
            margin: 7px 0 0 20px;
            padding: 0;
        }

        .kp-p10-review .p10-navigation {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            margin-bottom: 18px;
            background: #fff;
            border: 1px solid var(--p10-border);
            border-radius: 9px;
            overflow-x: auto;
        }

        .kp-p10-review .p10-nav-step {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #8996a2;
            white-space: nowrap;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-p10-review .p10-nav-number {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #edf1f4;
            color: #64748b;
        }

        .kp-p10-review .p10-nav-active {
            color: var(--p10-primary);
        }

        .kp-p10-review .p10-nav-active .p10-nav-number {
            background: var(--p10-primary);
            color: #fff;
        }

        .kp-p10-review .p10-nav-line {
            height: 1px;
            min-width: 25px;
            flex: 1;
            background: var(--p10-border);
        }

        .kp-p10-review .p10-panel {
            background: #fff;
            border: 1px solid var(--p10-border);
            border-radius: 9px;
            padding: 21px;
            margin-bottom: 18px;
            min-width: 0;
        }

        .kp-p10-review .p10-panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .kp-p10-review .p10-panel-heading h2 {
            color: var(--p10-primary);
            font-size: 19px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .kp-p10-review .p10-status,
        .kp-p10-review .p10-record-count {
            padding: 7px 12px;
            background: #edf3f5;
            color: var(--p10-primary);
            border-radius: 20px;
            font-size: 14px;
            font-weight: 800;
        }

        .kp-p10-review .p10-info-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px 22px;
        }

        .kp-p10-review .p10-info-item label,
        .kp-p10-review .p10-contribution-grid label {
            display: block;
            color: var(--p10-muted);
            font-size: 14px;
            margin-bottom: 6px;
        }

        .kp-p10-review .p10-info-item strong {
            display: block;
            color: var(--p10-text);
            font-size: 16px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .kp-p10-review .p10-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 18px;
        }

        .kp-p10-review .p10-summary-card {
            padding: 19px;
            background: #fff;
            border: 1px solid var(--p10-border);
            border-radius: 9px;
            min-width: 0;
        }

        .kp-p10-review .p10-summary-highlight {
            border-top: 4px solid var(--p10-primary);
        }

        .kp-p10-review .p10-summary-label {
            color: var(--p10-muted);
            font-size: 15px;
            font-weight: 650;
        }

        .kp-p10-review .p10-summary-value {
            color: var(--p10-primary);
            font-size: 25px;
            font-weight: 850;
            margin: 10px 0 5px;
            overflow-wrap: anywhere;
        }

        .kp-p10-review .p10-summary-value.p10-money {
            font-size: 21px;
        }

        .kp-p10-review .p10-summary-foot {
            color: var(--p10-muted);
            font-size: 13px;
        }

        .kp-p10-review .p10-contribution-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .kp-p10-review .p10-contribution-grid > div {
            padding: 15px;
            background: var(--p10-background);
            border: 1px solid var(--p10-border);
            border-radius: 7px;
        }

        .kp-p10-review .p10-contribution-grid strong {
            color: var(--p10-primary);
            font-size: 19px;
            font-weight: 800;
        }

        .kp-p10-review .p10-validation-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 17px;
        }

        .kp-p10-review .p10-validation-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 17px;
            background: #f1f6f7;
            border: 1px solid var(--p10-border);
            border-radius: 8px;
            font-size: 15px;
        }

        .kp-p10-review .p10-validation-number {
            color: var(--p10-primary);
            font-size: 27px;
            font-weight: 850;
        }

        .kp-p10-review .p10-warning-card {
            background: #fffaf0;
            border-color: #f2dfb7;
        }

        .kp-p10-review .p10-warning-card .p10-validation-number {
            color: #a7650a;
        }

        .kp-p10-review .p10-notice {
            padding: 14px 16px;
            border: 1px solid #efd9aa;
            border-left: 4px solid #c58a25;
            background: #fffaf0;
            border-radius: 6px;
            color: #704d17;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 17px;
        }

        .kp-p10-review .p10-notice-success {
            background: #f0f8f3;
            border-color: #c9e4d2;
            border-left-color: #27834e;
            color: #24613c;
        }

        .kp-p10-review .p10-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--p10-border);
            border-radius: 7px;
        }

        .kp-p10-review .p10-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
            font-size: 15px;
        }

        .kp-p10-review .p10-table thead th {
            padding: 14px 12px;
            background: var(--p10-primary);
            color: #fff;
            font-size: 14px;
            font-weight: 750;
            text-align: left;
            white-space: nowrap;
        }

        .kp-p10-review .p10-table tbody td {
            padding: 13px 12px;
            border-bottom: 1px solid #e8edf0;
            vertical-align: top;
        }

        .kp-p10-review .p10-table tbody tr:hover {
            background: #fafcfd;
        }

        .kp-p10-review .p10-table tfoot th {
            padding: 15px 12px;
            background: #edf3f5;
            color: var(--p10-primary);
            border-top: 2px solid var(--p10-primary);
            font-weight: 850;
            text-align: left;
        }

        .kp-p10-review .p10-table tfoot .text-right,
        .kp-p10-review .p10-table .text-right {
            text-align: right;
            white-space: nowrap;
        }

        .kp-p10-review .p10-employee-name {
            color: var(--p10-text);
            font-weight: 800;
        }

        .kp-p10-review .p10-employee-meta {
            color: var(--p10-muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .kp-p10-review .p10-employee-action {
            margin-top: 7px;
        }

        .kp-p10-review .p10-employee-action a {
            color: var(--p10-primary);
            font-size: 13px;
            font-weight: 750;
            text-decoration: underline;
        }

        .kp-p10-review .p10-employee-action a:hover {
            color: var(--p10-primary-dark);
        }

        .kp-p10-review .p10-employee-readonly {
            color: var(--p10-muted);
            font-size: 12px;
            margin-top: 7px;
        }

        .kp-p10-review .p10-paye {
            color: var(--p10-primary);
            font-weight: 850;
        }

        .kp-p10-review .p10-row-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-p10-review .p10-row-valid {
            background: #e9f6ee;
            color: #247344;
        }

        .kp-p10-review .p10-row-warning {
            background: #fff3dc;
            color: #95600e;
        }

        .kp-p10-review .p10-warning-count {
            color: #95600e;
            font-size: 13px;
            margin-top: 5px;
        }

        .kp-p10-review .p10-warning-row td {
            background: #fffaf1;
        }

        .kp-p10-review .p10-warning-list {
            color: #78551d;
            line-height: 1.7;
            font-size: 14px;
        }

        .kp-p10-review .p10-warning-list ul {
            margin: 7px 0 0 20px;
            padding: 0;
            list-style: disc;
        }

        .kp-p10-review .p10-empty {
            padding: 30px !important;
            color: var(--p10-muted);
            text-align: center;
        }

        .kp-p10-review .p10-additional-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 17px;
        }

        .kp-p10-review .p10-additional-item {
            padding: 16px;
            background: var(--p10-background);
            border: 1px solid var(--p10-border);
            border-radius: 7px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .kp-p10-review .p10-additional-item span {
            color: var(--p10-muted);
            font-size: 15px;
        }

        .kp-p10-review .p10-additional-item strong {
            color: var(--p10-primary);
            font-size: 24px;
        }

        .kp-p10-review .p10-additional-item small {
            color: var(--p10-muted);
            font-size: 13px;
        }

        .kp-p10-review .p10-footer-actions {
            justify-content: space-between;
            padding: 5px 0 18px;
        }

        .kp-p10-review .p10-disclaimer {
            color: var(--p10-muted);
            font-size: 14px;
            line-height: 1.7;
            padding: 14px 0;
            border-top: 1px solid var(--p10-border);
        }

        @media (max-width: 1000px) {
            .kp-p10-review .p10-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-p10-review .p10-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .kp-p10-review .p10-header {
                display: block;
            }

            .kp-p10-review .p10-header-actions {
                margin-top: 16px;
            }

            .kp-p10-review .p10-info-grid,
            .kp-p10-review .p10-summary-grid,
            .kp-p10-review .p10-contribution-grid,
            .kp-p10-review .p10-validation-grid,
            .kp-p10-review .p10-additional-grid {
                grid-template-columns: 1fr;
            }

            .kp-p10-review .p10-panel {
                padding: 15px;
            }

            .kp-p10-review h1 {
                font-size: 24px;
            }

            .kp-p10-review .p10-footer-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kp-p10-review .p10-footer-actions .p10-btn {
                width: 100%;
            }
        }

        @media print {
            body {
                background: #fff !important;
            }

            .kp-p10-review {
                padding: 0;
            }

            .kp-p10-review .p10-header-actions,
            .kp-p10-review .p10-footer-actions,
            .kp-p10-review .p10-navigation,
            .kp-p10-review .p10-employee-action {
                display: none !important;
            }

            .kp-p10-review .p10-panel,
            .kp-p10-review .p10-summary-card {
                break-inside: avoid;
                box-shadow: none;
            }

            .kp-p10-review .p10-table {
                min-width: 0;
                font-size: 10px;
            }

            .kp-p10-review .p10-table thead th,
            .kp-p10-review .p10-table tbody td,
            .kp-p10-review .p10-table tfoot th {
                padding: 6px;
            }
        }
    </style>

</x-app-layout>
