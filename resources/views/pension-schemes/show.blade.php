<x-app-layout title="Pension Scheme Details" pageTitle="Pension Scheme Details">

    <div class="kp-pension-show">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div>

                <div class="kp-eyebrow">
                    PAYROLL / PENSION
                </div>

                <div class="kp-title-row">

                    <div>

                        <h1>
                            {{ $pensionScheme->name }}
                        </h1>

                        <p>
                            View scheme configuration, contribution rules,
                            enrollment activity and payroll integration details.
                        </p>

                    </div>

                    <div class="kp-status-badge {{ $pensionScheme->is_active ? 'kp-status-active' : 'kp-status-inactive' }}">

                        <span></span>

                        {{ $pensionScheme->is_active ? 'Active' : 'Inactive' }}

                    </div>

                </div>

            </div>


            <div class="kp-header-actions">

                <a
                    href="{{ route('pension-schemes.index') }}"
                    class="kp-btn kp-btn-secondary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>

                    <span>Back</span>
                </a>


                <a
                    href="{{ route('pension-schemes.edit', $pensionScheme) }}"
                    class="kp-btn kp-btn-primary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                    </svg>

                    <span>Edit Scheme</span>
                </a>

            </div>

        </div>


        {{-- ================================================================
             SUMMARY CARDS
        ================================================================= --}}
        <div class="kp-summary-grid">

            <div class="kp-summary-card">

                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 21h16"/>
                        <path d="M5 21V7l7-4 7 4v14"/>
                        <path d="M9 21v-4h6v4"/>
                    </svg>
                </div>

                <div>

                    <span>Scheme Type</span>

                    <strong>
                        {{ ucwords(str_replace('_', ' ', $pensionScheme->scheme_type)) }}
                    </strong>

                </div>

            </div>


            <div class="kp-summary-card">

                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="9" cy="7" r="3"/>
                        <path d="M3 21a6 6 0 0 1 12 0"/>
                        <path d="M16 11a3 3 0 1 0 0-6"/>
                        <path d="M16 13a6 6 0 0 1 5 5"/>
                    </svg>
                </div>

                <div>

                    <span>Enrolled Employees</span>

                    <strong>
                        {{ number_format($pensionScheme->employee_enrollments_count ?? $pensionScheme->employeeEnrollments()->count()) }}
                    </strong>

                </div>

            </div>


            <div class="kp-summary-card">

                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 1v22"/>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>

                <div>

                    <span>Employee Contribution</span>

                    <strong>

                        @if($pensionScheme->employee_contribution_type === 'fixed_amount')

                            KSh
                            {{ number_format((float) $pensionScheme->employee_fixed_amount, 2) }}

                        @else

                            {{ number_format((float) $pensionScheme->employee_contribution_rate, 2) }}%

                        @endif

                    </strong>

                </div>

            </div>


            <div class="kp-summary-card">

                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="10" cy="7" r="3"/>
                        <path d="M16 11h4M18 9v4"/>
                    </svg>
                </div>

                <div>

                    <span>Employer Contribution</span>

                    <strong>

                        @if($pensionScheme->employer_contribution_type === 'fixed_amount')

                            KSh
                            {{ number_format((float) $pensionScheme->employer_fixed_amount, 2) }}

                        @else

                            {{ number_format((float) $pensionScheme->employer_contribution_rate, 2) }}%

                        @endif

                    </strong>

                </div>

            </div>

        </div>


        {{-- ================================================================
             MAIN CONTENT
        ================================================================= --}}
        <div class="kp-content-layout">

            <main class="kp-main-column">


                {{-- ========================================================
                     SCHEME INFORMATION
                ========================================================= --}}
                <section class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M4 21h16"/>
                                    <path d="M5 21V7l7-4 7 4v14"/>
                                    <path d="M9 21v-4h6v4"/>
                                    <path d="M8 10h.01M12 10h.01M16 10h.01"/>
                                </svg>
                            </div>

                            <div>

                                <h2>Scheme Information</h2>

                                <p>
                                    Basic identity and registration information
                                    for this pension scheme.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="kp-detail-grid">

                        <div class="kp-detail-item">

                            <span>Scheme Name</span>

                            <strong>
                                {{ $pensionScheme->name }}
                            </strong>

                        </div>


                        <div class="kp-detail-item">

                            <span>Scheme Type</span>

                            <strong>
                                {{ ucwords(str_replace('_', ' ', $pensionScheme->scheme_type)) }}
                            </strong>

                        </div>


                        <div class="kp-detail-item">

                            <span>Provider</span>

                            <strong>
                                {{ $pensionScheme->provider_name ?: 'Not specified' }}
                            </strong>

                        </div>


                        <div class="kp-detail-item">

                            <span>Registration Number</span>

                            <strong>
                                {{ $pensionScheme->registration_number ?: 'Not specified' }}
                            </strong>

                        </div>


                        <div class="kp-detail-item">

                            <span>Contribution Basis</span>

                            <strong>
                                {{ ucwords(str_replace('_', ' ', $pensionScheme->contribution_basis)) }}
                            </strong>

                        </div>


                        <div class="kp-detail-item">

                            <span>Effective From</span>

                            <strong>
                                {{ $pensionScheme->effective_from
                                    ? \Illuminate\Support\Carbon::parse($pensionScheme->effective_from)->format('d M Y')
                                    : 'Not specified' }}
                            </strong>

                        </div>


                        <div class="kp-detail-item">

                            <span>Effective To</span>

                            <strong>
                                {{ $pensionScheme->effective_to
                                    ? \Illuminate\Support\Carbon::parse($pensionScheme->effective_to)->format('d M Y')
                                    : 'Open ended' }}
                            </strong>

                        </div>


                        <div class="kp-detail-item">

                            <span>Status</span>

                            <strong class="{{ $pensionScheme->is_active ? 'kp-value-active' : 'kp-value-inactive' }}">

                                {{ $pensionScheme->is_active ? 'Active' : 'Inactive' }}

                            </strong>

                        </div>

                    </div>


                    @if($pensionScheme->description)

                        <div class="kp-description-box">

                            <span>Description</span>

                            <p>
                                {{ $pensionScheme->description }}
                            </p>

                        </div>

                    @endif

                </section>


                {{-- ========================================================
                     EMPLOYEE CONTRIBUTION
                ========================================================= --}}
                <section class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="7" r="3"/>
                                    <path d="M3 21a6 6 0 0 1 12 0"/>
                                    <path d="M16 8h5M18.5 5.5v5"/>
                                </svg>
                            </div>

                            <div>

                                <h2>Employee Contribution</h2>

                                <p>
                                    The employee contribution configured for
                                    payroll processing.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="kp-contribution-panel">

                        <div class="kp-contribution-main">

                            <span class="kp-contribution-label">
                                Employee Contribution
                            </span>

                            <strong>

                                @if($pensionScheme->employee_contribution_type === 'fixed_amount')

                                    KSh
                                    {{ number_format((float) $pensionScheme->employee_fixed_amount, 2) }}

                                @else

                                    {{ number_format((float) $pensionScheme->employee_contribution_rate, 4) }}%

                                @endif

                            </strong>

                            <small>

                                {{ $pensionScheme->employee_contribution_type === 'fixed_amount'
                                    ? 'Fixed monthly contribution'
                                    : 'Percentage of ' . ucwords(str_replace('_', ' ', $pensionScheme->contribution_basis)) }}

                            </small>

                        </div>


                        <div class="kp-contribution-rule">

                            <span>Contribution Type</span>

                            <strong>
                                {{ $pensionScheme->employee_contribution_type === 'fixed_amount'
                                    ? 'Fixed Amount'
                                    : 'Percentage' }}
                            </strong>

                        </div>


                        @if($pensionScheme->employee_contribution_type === 'percentage')

                            <div class="kp-contribution-rule">

                                <span>Rate</span>

                                <strong>
                                    {{ number_format((float) $pensionScheme->employee_contribution_rate, 4) }}%
                                </strong>

                            </div>

                        @else

                            <div class="kp-contribution-rule">

                                <span>Fixed Amount</span>

                                <strong>
                                    KSh
                                    {{ number_format((float) $pensionScheme->employee_fixed_amount, 2) }}
                                </strong>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- ========================================================
                     EMPLOYER CONTRIBUTION
                ========================================================= --}}
                <section class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="10" cy="7" r="3"/>
                                    <path d="M16 11h4M18 9v4"/>
                                </svg>
                            </div>

                            <div>

                                <h2>Employer Contribution</h2>

                                <p>
                                    The employer contribution payable under
                                    this scheme.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="kp-contribution-panel">

                        <div class="kp-contribution-main">

                            <span class="kp-contribution-label">
                                Employer Contribution
                            </span>

                            <strong>

                                @if($pensionScheme->employer_contribution_type === 'fixed_amount')

                                    KSh
                                    {{ number_format((float) $pensionScheme->employer_fixed_amount, 2) }}

                                @else

                                    {{ number_format((float) $pensionScheme->employer_contribution_rate, 4) }}%

                                @endif

                            </strong>

                            <small>

                                {{ $pensionScheme->employer_contribution_type === 'fixed_amount'
                                    ? 'Fixed monthly employer contribution'
                                    : 'Percentage of ' . ucwords(str_replace('_', ' ', $pensionScheme->contribution_basis)) }}

                            </small>

                        </div>


                        <div class="kp-contribution-rule">

                            <span>Contribution Type</span>

                            <strong>
                                {{ $pensionScheme->employer_contribution_type === 'fixed_amount'
                                    ? 'Fixed Amount'
                                    : 'Percentage' }}
                            </strong>

                        </div>


                        @if($pensionScheme->employer_contribution_type === 'percentage')

                            <div class="kp-contribution-rule">

                                <span>Rate</span>

                                <strong>
                                    {{ number_format((float) $pensionScheme->employer_contribution_rate, 4) }}%
                                </strong>

                            </div>

                        @else

                            <div class="kp-contribution-rule">

                                <span>Fixed Amount</span>

                                <strong>
                                    KSh
                                    {{ number_format((float) $pensionScheme->employer_fixed_amount, 2) }}
                                </strong>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- ========================================================
                     TAX & LIMITS
                ========================================================= --}}
                <section class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 1v22"/>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                                </svg>
                            </div>

                            <div>

                                <h2>Tax &amp; Contribution Limits</h2>

                                <p>
                                    Limits configured for payroll and tax
                                    deduction calculations.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="kp-limit-grid">

                        <div class="kp-limit-card">

                            <span>
                                Tax Deductible Monthly Limit
                            </span>

                            <strong>

                                @if($pensionScheme->tax_deductible_monthly_limit !== null)

                                    KSh
                                    {{ number_format((float) $pensionScheme->tax_deductible_monthly_limit, 2) }}

                                @else

                                    No limit configured

                                @endif

                            </strong>

                        </div>


                        <div class="kp-limit-card">

                            <span>
                                Maximum Monthly Contribution
                            </span>

                            <strong>

                                @if($pensionScheme->maximum_monthly_contribution !== null)

                                    KSh
                                    {{ number_format((float) $pensionScheme->maximum_monthly_contribution, 2) }}

                                @else

                                    No maximum configured

                                @endif

                            </strong>

                        </div>

                    </div>

                </section>


                {{-- ========================================================
                     EMPLOYEE ENROLLMENTS
                ========================================================= --}}
                <section class="kp-card">

                    <div class="kp-card-header">

                        <div class="kp-card-heading">

                            <div class="kp-card-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="7" r="3"/>
                                    <path d="M3 21a6 6 0 0 1 12 0"/>
                                    <circle cx="17" cy="8" r="2"/>
                                    <path d="M16 14a5 5 0 0 1 5 5"/>
                                </svg>
                            </div>

                            <div>

                                <h2>Employee Enrollments</h2>

                                <p>
                                    Employees currently or previously enrolled
                                    under this scheme.
                                </p>

                            </div>

                        </div>


                        <a
                            href="{{ route('employee-pension-enrollments.create', ['pension_scheme_id' => $pensionScheme->id]) }}"
                            class="kp-small-btn"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>

                            Enroll Employee
                        </a>

                    </div>


                    @php
                        $enrollments = $pensionScheme->employeeEnrollments
                            ?? collect();
                    @endphp


                    @if($enrollments->count())

                        <div class="kp-table-wrap">

                            <table class="kp-table">

                                <thead>

                                    <tr>
                                        <th>Employee</th>
                                        <th>Membership No.</th>
                                        <th>Contribution</th>
                                        <th>Joined</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($enrollments->take(10) as $enrollment)

                                        <tr>

                                            <td>

                                                <div class="kp-employee-cell">

                                                    <div class="kp-avatar">
                                                        {{ strtoupper(substr($enrollment->employee->first_name ?? 'E', 0, 1)) }}
                                                    </div>

                                                    <div>

                                                        <strong>
                                                            {{ trim(
                                                                ($enrollment->employee->first_name ?? '') .
                                                                ' ' .
                                                                ($enrollment->employee->last_name ?? '')
                                                            ) ?: 'Employee' }}
                                                        </strong>

                                                        @if($enrollment->employee->employee_number ?? null)

                                                            <span>
                                                                {{ $enrollment->employee->employee_number }}
                                                            </span>

                                                        @endif

                                                    </div>

                                                </div>

                                            </td>


                                            <td>
                                                {{ $enrollment->membership_number ?: '—' }}
                                            </td>


                                            <td>

                                                @if($enrollment->contribution_type === 'fixed_amount')

                                                    KSh
                                                    {{ number_format((float) $enrollment->fixed_amount, 2) }}

                                                @else

                                                    {{ number_format((float) $enrollment->contribution_rate, 2) }}%

                                                @endif

                                            </td>


                                            <td>

                                                {{ $enrollment->join_date
                                                    ? \Illuminate\Support\Carbon::parse($enrollment->join_date)->format('d M Y')
                                                    : '—' }}

                                            </td>


                                            <td>

                                                <span class="kp-table-status {{ $enrollment->is_active ? 'active' : 'inactive' }}">

                                                    <span></span>

                                                    {{ $enrollment->is_active ? 'Active' : 'Inactive' }}

                                                </span>

                                            </td>


                                            <td class="kp-actions-cell">

                                                <a
                                                    href="{{ route('employee-pension-enrollments.show', $enrollment) }}"
                                                    class="kp-icon-btn"
                                                    title="View enrollment"
                                                >
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                                        <circle cx="12" cy="12" r="3"/>
                                                    </svg>
                                                </a>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                        @if($enrollments->count() > 10)

                            <div class="kp-table-footer">

                                Showing the first 10 enrollments.

                                <a href="{{ route('employee-pension-enrollments.index', ['scheme' => $pensionScheme->id]) }}">
                                    View all enrollments
                                </a>

                            </div>

                        @endif

                    @else

                        <div class="kp-empty-state">

                            <div class="kp-empty-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="7" r="3"/>
                                    <path d="M3 21a6 6 0 0 1 12 0"/>
                                </svg>
                            </div>

                            <h3>No Employees Enrolled</h3>

                            <p>
                                No employees have been enrolled in this pension
                                scheme yet.
                            </p>

                            <a
                                href="{{ route('employee-pension-enrollments.create', ['pension_scheme_id' => $pensionScheme->id]) }}"
                                class="kp-btn kp-btn-primary"
                            >
                                Enroll First Employee
                            </a>

                        </div>

                    @endif

                </section>

            </main>


            {{-- ============================================================
                 SIDEBAR
            ============================================================= --}}
            <aside class="kp-sidebar-column">


                {{-- Scheme Status --}}
                <div class="kp-side-card kp-status-card">

                    <div class="kp-side-label">
                        SCHEME STATUS
                    </div>

                    <div class="kp-large-status {{ $pensionScheme->is_active ? 'active' : 'inactive' }}">

                        <span></span>

                        <div>

                            <strong>
                                {{ $pensionScheme->is_active ? 'Active Scheme' : 'Inactive Scheme' }}
                            </strong>

                            <p>
                                {{ $pensionScheme->is_active
                                    ? 'Available for employee enrollment and payroll processing.'
                                    : 'Not available for new employee enrollment.' }}
                            </p>

                        </div>

                    </div>


                    <div class="kp-status-actions">

                        @if($pensionScheme->is_active)

                            <form
                                method="POST"
                                action="{{ route('pension-schemes.deactivate', $pensionScheme) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-danger"
                                    onclick="return confirm('Deactivate this pension scheme?')"
                                >
                                    Deactivate Scheme
                                </button>

                            </form>

                        @else

                            <form
                                method="POST"
                                action="{{ route('pension-schemes.activate', $pensionScheme) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="kp-btn kp-btn-success"
                                >
                                    Activate Scheme
                                </button>

                            </form>

                        @endif

                    </div>

                </div>


                {{-- Contribution Summary --}}
                <div class="kp-side-card">

                    <div class="kp-side-title">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 1v22"/>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>

                        Contribution Summary

                    </div>


                    <div class="kp-side-metric">

                        <span>Employee</span>

                        <strong>

                            @if($pensionScheme->employee_contribution_type === 'fixed_amount')

                                KSh
                                {{ number_format((float) $pensionScheme->employee_fixed_amount, 2) }}

                            @else

                                {{ number_format((float) $pensionScheme->employee_contribution_rate, 2) }}%

                            @endif

                        </strong>

                    </div>


                    <div class="kp-side-metric">

                        <span>Employer</span>

                        <strong>

                            @if($pensionScheme->employer_contribution_type === 'fixed_amount')

                                KSh
                                {{ number_format((float) $pensionScheme->employer_fixed_amount, 2) }}

                            @else

                                {{ number_format((float) $pensionScheme->employer_contribution_rate, 2) }}%

                            @endif

                        </strong>

                    </div>


                    @if(
                        $pensionScheme->employee_contribution_type === 'percentage' &&
                        $pensionScheme->employer_contribution_type === 'percentage'
                    )

                        <div class="kp-side-total">

                            <span>Total Rate</span>

                            <strong>
                                {{ number_format(
                                    (float) $pensionScheme->employee_contribution_rate +
                                    (float) $pensionScheme->employer_contribution_rate,
                                    2
                                ) }}%
                            </strong>

                        </div>

                    @endif

                </div>


                {{-- Payroll Integration --}}
                <div class="kp-side-card kp-payroll-card">

                    <div class="kp-side-title">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 5h16v14H4z"/>
                            <path d="M8 9h8M8 13h5"/>
                        </svg>

                        Payroll Integration

                    </div>


                    <p>
                        This scheme is used by payroll processing to calculate
                        employee pension deductions and employer contributions.
                    </p>


                    <div class="kp-flow">

                        <div class="kp-flow-item kp-flow-current">
                            <span>1</span>
                            Scheme
                        </div>

                        <div class="kp-flow-line"></div>

                        <div class="kp-flow-item">
                            <span>2</span>
                            Employee
                        </div>

                        <div class="kp-flow-line"></div>

                        <div class="kp-flow-item">
                            <span>3</span>
                            Contribution
                        </div>

                        <div class="kp-flow-line"></div>

                        <div class="kp-flow-item">
                            <span>4</span>
                            Payroll
                        </div>

                    </div>

                </div>


                {{-- Record Information --}}
                <div class="kp-side-card">

                    <div class="kp-side-title">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 8v8"/>
                            <path d="M12 5h.01"/>
                        </svg>

                        Record Information

                    </div>


                    <div class="kp-record-item">

                        <span>Created</span>

                        <strong>
                            {{ $pensionScheme->created_at?->format('d M Y, H:i') ?? '—' }}
                        </strong>

                    </div>


                    <div class="kp-record-item">

                        <span>Last Updated</span>

                        <strong>
                            {{ $pensionScheme->updated_at?->format('d M Y, H:i') ?? '—' }}
                        </strong>

                    </div>


                    <div class="kp-record-item">

                        <span>Scheme ID</span>

                        <strong>
                            #{{ $pensionScheme->id }}
                        </strong>

                    </div>

                </div>


                {{-- Danger Zone --}}
                <div class="kp-side-card kp-danger-card">

                    <div class="kp-side-title">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 6h18"/>
                            <path d="M8 6V4h8v2"/>
                            <path d="M19 6l-1 15H6L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                        </svg>

                        Scheme Management

                    </div>


                    <p>
                        Pension schemes with employee enrollments or payroll
                        contribution records should not be deleted.
                    </p>


                    <form
                        method="POST"
                        action="{{ route('pension-schemes.destroy', $pensionScheme) }}"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="kp-delete-btn"
                            onclick="return confirm('Delete this pension scheme? This action cannot be undone.')"
                        >
                            Delete Scheme
                        </button>

                    </form>

                </div>

            </aside>

        </div>

    </div>


    {{-- ================================================================
         PAGE STYLES
    ================================================================= --}}
    <style>
        .kp-pension-show {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 14px 36px;
            color: #18313b;
            font-size: 16px;
        }

        .kp-pension-show *,
        .kp-pension-show *::before,
        .kp-pension-show *::after {
            box-sizing: border-box;
        }


        /* Header */
        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 20px;
        }

        .kp-eyebrow {
            color: #0d4154;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .kp-title-row {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .kp-page-header h1 {
            margin: 4px 0 5px;
            color: #102f3a;
            font-size: 28px;
            line-height: 1.2;
            font-weight: 800;
        }

        .kp-page-header p {
            margin: 0;
            color: #687b84;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }


        /* Buttons */
        .kp-btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .kp-btn svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
            box-shadow: 0 4px 0 rgba(13, 65, 84, .12);
        }

        .kp-btn-primary:hover {
            background: #092f3e;
            border-color: #092f3e;
            transform: translateY(-1px);
        }

        .kp-btn-secondary {
            color: #0d4154;
            background: #fff;
            border-color: #cbd9de;
        }

        .kp-btn-secondary:hover {
            background: #f4f8f9;
            border-color: #0d4154;
        }

        .kp-btn-danger {
            width: 100%;
            color: #8b3c44;
            background: #fff;
            border-color: #e4c8cc;
        }

        .kp-btn-danger:hover {
            color: #fff;
            background: #a44a53;
            border-color: #a44a53;
        }

        .kp-btn-success {
            width: 100%;
            color: #fff;
            background: #1f7a59;
            border-color: #1f7a59;
        }


        /* Status */
        .kp-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-badge span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .kp-status-active {
            color: #176344;
            background: #edf8f3;
            border: 1px solid #c9e8d9;
        }

        .kp-status-active span {
            background: #20845f;
        }

        .kp-status-inactive {
            color: #88434a;
            background: #fbf1f2;
            border: 1px solid #eed2d5;
        }

        .kp-status-inactive span {
            background: #a95b61;
        }


        /* Summary */
        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 18px;
        }

        .kp-summary-card {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            padding: 15px;
            background: #fff;
            border: 1px solid #dce7eb;
            border-radius: 10px;
            box-shadow:
                0 4px 0 rgba(13, 65, 84, .04),
                0 8px 22px rgba(19, 53, 64, .045);
        }

        .kp-summary-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d7e6ea;
            border-radius: 8px;
        }

        .kp-summary-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-summary-card span {
            display: block;
            margin-bottom: 3px;
            color: #7b8d94;
            font-size: 12px;
        }

        .kp-summary-card strong {
            display: block;
            color: #24434d;
            font-size: 17px;
            font-weight: 800;
        }


        /* Content */
        .kp-content-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 315px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column,
        .kp-sidebar-column {
            min-width: 0;
        }

        .kp-sidebar-column {
            display: grid;
            gap: 16px;
        }


        /* Cards */
        .kp-card,
        .kp-side-card {
            position: relative;
            background: #fff;
            border: 1px solid #dce7eb;
            border-radius: 11px;
            box-shadow:
                0 4px 0 rgba(13, 65, 84, .045),
                0 10px 28px rgba(19, 53, 64, .055);
        }

        .kp-card {
            margin-bottom: 17px;
            padding: 20px;
        }

        .kp-card::before,
        .kp-side-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 18px;
            right: 18px;
            height: 3px;
            background: #0d4154;
            border-radius: 0 0 4px 4px;
        }

        .kp-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e7eef0;
        }

        .kp-card-heading {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .kp-card-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d7e6ea;
            border-radius: 8px;
        }

        .kp-card-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-card-heading h2 {
            margin: 0 0 3px;
            color: #1d3d47;
            font-size: 18px;
            font-weight: 800;
        }

        .kp-card-heading p {
            margin: 0;
            color: #75868d;
            font-size: 14px;
            line-height: 1.45;
        }


        /* Detail grid */
        .kp-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border-top: 1px solid #edf1f2;
            border-left: 1px solid #edf1f2;
        }

        .kp-detail-item {
            min-width: 0;
            padding: 13px 14px;
            border-right: 1px solid #edf1f2;
            border-bottom: 1px solid #edf1f2;
        }

        .kp-detail-item span {
            display: block;
            margin-bottom: 4px;
            color: #7c8d94;
            font-size: 12px;
        }

        .kp-detail-item strong {
            display: block;
            color: #294852;
            font-size: 15px;
            font-weight: 750;
            word-break: break-word;
        }

        .kp-value-active {
            color: #1f7a59 !important;
        }

        .kp-value-inactive {
            color: #a44b54 !important;
        }


        /* Description */
        .kp-description-box {
            margin-top: 15px;
            padding: 13px 14px;
            background: #f5f9fa;
            border: 1px solid #dce9ec;
            border-radius: 8px;
        }

        .kp-description-box span {
            display: block;
            margin-bottom: 5px;
            color: #687d85;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .kp-description-box p {
            margin: 0;
            color: #526a73;
            font-size: 14px;
            line-height: 1.6;
            white-space: pre-line;
        }


        /* Contributions */
        .kp-contribution-panel {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) repeat(2, minmax(150px, 1fr));
            gap: 0;
            overflow: hidden;
            background: #f5f9fa;
            border: 1px solid #dce9ec;
            border-radius: 9px;
        }

        .kp-contribution-main,
        .kp-contribution-rule {
            padding: 17px;
        }

        .kp-contribution-rule {
            border-left: 1px solid #dce9ec;
        }

        .kp-contribution-label {
            display: block;
            margin-bottom: 5px;
            color: #6f838b;
            font-size: 12px;
        }

        .kp-contribution-main strong {
            display: block;
            color: #0d4154;
            font-size: 24px;
            font-weight: 850;
        }

        .kp-contribution-main small {
            display: block;
            margin-top: 4px;
            color: #71858d;
            font-size: 12px;
        }

        .kp-contribution-rule span {
            display: block;
            margin-bottom: 6px;
            color: #7a8d94;
            font-size: 12px;
        }

        .kp-contribution-rule strong {
            color: #294852;
            font-size: 15px;
            font-weight: 800;
        }


        /* Limits */
        .kp-limit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kp-limit-card {
            padding: 15px;
            background: #f7fafb;
            border: 1px solid #dfeaec;
            border-radius: 8px;
        }

        .kp-limit-card span {
            display: block;
            margin-bottom: 6px;
            color: #7a8d94;
            font-size: 12px;
        }

        .kp-limit-card strong {
            color: #294852;
            font-size: 16px;
            font-weight: 800;
        }


        /* Small button */
        .kp-small-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d3e4e8;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
        }

        .kp-small-btn:hover {
            background: #e3f0f3;
        }

        .kp-small-btn svg {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
        }


        /* Table */
        .kp-table-wrap {
            overflow-x: auto;
            border: 1px solid #e2ebed;
            border-radius: 8px;
        }

        .kp-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .kp-table th {
            padding: 10px 12px;
            color: #71848c;
            background: #f6f9fa;
            border-bottom: 1px solid #dfe9eb;
            font-size: 11px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .05em;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 11px 12px;
            color: #526a73;
            border-bottom: 1px solid #edf1f2;
            font-size: 13px;
            vertical-align: middle;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-table tbody tr:hover {
            background: #fbfcfc;
        }

        .kp-employee-cell {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .kp-avatar {
            width: 31px;
            height: 31px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d6e5e9;
            border-radius: 50%;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-employee-cell strong {
            display: block;
            color: #294852;
            font-size: 13px;
        }

        .kp-employee-cell span {
            display: block;
            margin-top: 2px;
            color: #87969c;
            font-size: 11px;
        }

        .kp-table-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 7px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }

        .kp-table-status span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .kp-table-status.active {
            color: #176344;
            background: #edf8f3;
        }

        .kp-table-status.active span {
            background: #20845f;
        }

        .kp-table-status.inactive {
            color: #88434a;
            background: #fbf1f2;
        }

        .kp-table-status.inactive span {
            background: #a95b61;
        }

        .kp-actions-cell {
            width: 48px;
            text-align: right;
        }

        .kp-icon-btn {
            width: 30px;
            height: 30px;
            display: inline-grid;
            place-items: center;
            color: #0d4154;
            background: #f1f6f7;
            border: 1px solid #d9e6e9;
            border-radius: 6px;
        }

        .kp-icon-btn:hover {
            background: #e5f0f2;
        }

        .kp-icon-btn svg {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-table-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 10px;
            color: #829299;
            font-size: 12px;
        }

        .kp-table-footer a {
            color: #0d4154;
            font-weight: 750;
            text-decoration: none;
        }


        /* Empty */
        .kp-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 15px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin-bottom: 10px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d6e6ea;
            border-radius: 11px;
        }

        .kp-empty-icon svg {
            width: 24px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-empty-state h3 {
            margin: 0 0 4px;
            color: #294852;
            font-size: 17px;
            font-weight: 800;
        }

        .kp-empty-state p {
            margin: 0 0 15px;
            color: #7a8d94;
            font-size: 13px;
        }


        /* Sidebar */
        .kp-side-card {
            padding: 18px;
        }

        .kp-side-label {
            margin-bottom: 13px;
            color: #0d4154;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .13em;
        }

        .kp-large-status {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border-radius: 8px;
        }

        .kp-large-status > span {
            width: 9px;
            height: 9px;
            flex-shrink: 0;
            margin-top: 5px;
            border-radius: 50%;
        }

        .kp-large-status strong {
            display: block;
            margin-bottom: 3px;
            font-size: 14px;
            font-weight: 800;
        }

        .kp-large-status p {
            margin: 0;
            font-size: 12px;
            line-height: 1.5;
        }

        .kp-large-status.active {
            color: #176344;
            background: #edf8f3;
            border: 1px solid #c9e8d9;
        }

        .kp-large-status.active > span {
            background: #20845f;
        }

        .kp-large-status.inactive {
            color: #88434a;
            background: #fbf1f2;
            border: 1px solid #eed2d5;
        }

        .kp-large-status.inactive > span {
            background: #a95b61;
        }

        .kp-status-actions {
            margin-top: 12px;
        }

        .kp-status-actions form {
            margin: 0;
        }


        /* Side title */
        .kp-side-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: #294852;
            font-size: 15px;
            font-weight: 800;
        }

        .kp-side-title svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: #0d4154;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


        /* Side metrics */
        .kp-side-metric {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #edf1f2;
        }

        .kp-side-metric span {
            color: #7a8d94;
            font-size: 13px;
        }

        .kp-side-metric strong {
            color: #294852;
            font-size: 14px;
            font-weight: 800;
        }

        .kp-side-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 10px;
            padding: 10px;
            color: #0d4154;
            background: #edf5f7;
            border-radius: 7px;
        }

        .kp-side-total span {
            font-size: 13px;
            font-weight: 700;
        }

        .kp-side-total strong {
            font-size: 15px;
            font-weight: 850;
        }


        /* Payroll */
        .kp-payroll-card {
            background: #f5f9fa;
        }

        .kp-payroll-card p {
            margin: 0 0 15px;
            color: #657a82;
            font-size: 13px;
            line-height: 1.55;
        }

        .kp-flow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 3px;
        }

        .kp-flow-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            color: #72858c;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
        }

        .kp-flow-item span {
            width: 25px;
            height: 25px;
            display: grid;
            place-items: center;
            color: #6c7f86;
            background: #fff;
            border: 1px solid #d5e1e5;
            border-radius: 50%;
            font-size: 11px;
        }

        .kp-flow-current {
            color: #0d4154;
        }

        .kp-flow-current span {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
        }

        .kp-flow-line {
            height: 1px;
            flex: 1;
            background: #d5e1e5;
            margin-bottom: 15px;
        }


        /* Record info */
        .kp-record-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 0;
            border-top: 1px solid #edf1f2;
        }

        .kp-record-item:first-of-type {
            border-top: 0;
        }

        .kp-record-item span {
            color: #7b8d94;
            font-size: 12px;
        }

        .kp-record-item strong {
            max-width: 165px;
            color: #415c65;
            font-size: 12px;
            text-align: right;
            word-break: break-word;
        }


        /* Danger */
        .kp-danger-card {
            background: #fffafb;
            border-color: #ecdadd;
        }

        .kp-danger-card::before {
            background: #a44b54;
        }

        .kp-danger-card p {
            margin: 0 0 13px;
            color: #7c676b;
            font-size: 12px;
            line-height: 1.55;
        }

        .kp-delete-btn {
            width: 100%;
            min-height: 38px;
            color: #a44b54;
            background: #fff;
            border: 1px solid #e2c6ca;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 750;
            cursor: pointer;
        }

        .kp-delete-btn:hover {
            color: #fff;
            background: #a44b54;
            border-color: #a44b54;
        }


        /* Responsive */
        @media (max-width: 1150px) {

            .kp-content-layout {
                grid-template-columns:
                    minmax(0, 1fr)
                    285px;
            }

            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

        @media (max-width: 950px) {

            .kp-content-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-column {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .kp-status-card {
                grid-column: span 2;
            }

        }

        @media (max-width: 720px) {

            .kp-pension-show {
                padding: 8px 10px 30px;
            }

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-title-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .kp-header-actions {
                width: 100%;
            }

            .kp-header-actions .kp-btn {
                flex: 1;
            }

            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-column {
                grid-template-columns: 1fr;
            }

            .kp-status-card {
                grid-column: auto;
            }

            .kp-detail-grid {
                grid-template-columns: 1fr;
            }

            .kp-contribution-panel {
                grid-template-columns: 1fr;
            }

            .kp-contribution-rule {
                border-top: 1px solid #dce9ec;
                border-left: 0;
            }

            .kp-limit-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 500px) {

            .kp-card {
                padding: 15px;
            }

            .kp-card-header {
                flex-direction: column;
                gap: 9px;
            }

            .kp-header-actions {
                flex-direction: column;
            }

            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-table-footer {
                flex-direction: column;
            }

        }
    </style>

</x-app-layout>