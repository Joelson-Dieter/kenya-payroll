<x-app-layout title="Pension Enrollment Details">
<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-border: #d7e3e8;
        --kp-text: #17313b;
        --kp-muted: #6b7d85;
        --kp-success: #16794c;
        --kp-success-soft: #e9f7f0;
        --kp-warning: #9a6700;
        --kp-warning-soft: #fff7df;
        --kp-danger: #b42318;
        --kp-danger-soft: #fff0ee;
        --kp-white: #ffffff;
        --kp-shadow: 0 10px 28px rgba(13, 65, 84, 0.08);
        --kp-radius: 14px;
    }

    .kp-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 18px 18px 36px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .kp-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-breadcrumb a {
        color: var(--kp-primary);
        text-decoration: none;
        font-weight: 600;
    }

    .kp-breadcrumb a:hover {
        text-decoration: underline;
    }

    .kp-breadcrumb .current {
        color: var(--kp-text);
        font-weight: 600;
    }

    .kp-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
        padding: 20px 22px;
        background: linear-gradient(135deg, var(--kp-primary) 0%, #14566d 100%);
        border-radius: var(--kp-radius);
        color: #fff;
        box-shadow: 0 12px 30px rgba(13, 65, 84, 0.18);
        position: relative;
        overflow: hidden;
    }

    .kp-header::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: -55px;
        top: -95px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
    }

    .kp-header-main {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        position: relative;
        z-index: 1;
    }

    .kp-header-icon {
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.13);
        border: 1px solid rgba(255, 255, 255, 0.18);
        font-size: 22px;
    }

    .kp-eyebrow {
        margin-bottom: 4px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.15px;
        text-transform: uppercase;
        opacity: 0.78;
    }

    .kp-title {
        margin: 0;
        font-size: 25px;
        line-height: 1.25;
        font-weight: 800;
    }

    .kp-subtitle {
        margin: 6px 0 0;
        color: rgba(255, 255, 255, 0.84);
        font-size: 14px;
        line-height: 1.5;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 2;
        flex-shrink: 0;
    }

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 41px;
        padding: 9px 14px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .kp-btn-light {
        background: #fff;
        color: var(--kp-primary);
        border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .kp-btn-light:hover {
        background: #f2f7f8;
        transform: translateY(-1px);
    }

    .kp-btn-outline {
        background: transparent;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.38);
    }

    .kp-btn-outline:hover {
        background: rgba(255, 255, 255, 0.08);
    }

    .kp-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 330px;
        gap: 18px;
        align-items: start;
    }

    .kp-main {
        min-width: 0;
    }

    .kp-sidebar {
        min-width: 0;
        position: sticky;
        top: 18px;
    }

    .kp-card {
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: var(--kp-radius);
        box-shadow: var(--kp-shadow);
        overflow: hidden;
        margin-bottom: 18px;
    }

    .kp-card:last-child {
        margin-bottom: 0;
    }

    .kp-card-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 15px 18px;
        border-bottom: 1px solid var(--kp-border);
        background: linear-gradient(to bottom, #ffffff, #fbfdfe);
    }

    .kp-accent {
        width: 4px;
        height: 28px;
        flex: 0 0 4px;
        border-radius: 4px;
        background: var(--kp-primary);
    }

    .kp-card-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
    }

    .kp-card-title {
        margin: 0;
        color: var(--kp-text);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-card-description {
        margin: 2px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-card-body {
        padding: 18px;
    }

    .kp-profile {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        background: #fbfdfe;
    }

    .kp-avatar {
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 21px;
        font-weight: 800;
    }

    .kp-profile-name {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: var(--kp-text);
    }

    .kp-profile-meta {
        margin-top: 4px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-meta-separator {
        color: #a4b4ba;
    }

    .kp-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1px;
        margin-top: 16px;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        overflow: hidden;
        background: var(--kp-border);
    }

    .kp-detail {
        padding: 13px 14px;
        background: #fff;
    }

    .kp-detail-label {
        margin-bottom: 4px;
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.45px;
    }

    .kp-detail-value {
        color: var(--kp-text);
        font-size: 15px;
        font-weight: 750;
    }

    .kp-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .kp-badge-active {
        color: var(--kp-success);
        background: var(--kp-success-soft);
        border: 1px solid #bfe6d2;
    }

    .kp-badge-inactive {
        color: var(--kp-danger);
        background: var(--kp-danger-soft);
        border: 1px solid #efc8c3;
    }

    .kp-badge-neutral {
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        border: 1px solid #c9dce2;
    }

    .kp-contributions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .kp-contribution-card {
        padding: 16px;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        background: #fbfdfe;
    }

    .kp-contribution-card.employee {
        border-top: 4px solid var(--kp-primary);
    }

    .kp-contribution-card.employer {
        border-top: 4px solid #4f7f8d;
    }

    .kp-contribution-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 13px;
    }

    .kp-contribution-title {
        margin: 0;
        color: var(--kp-text);
        font-size: 15px;
        font-weight: 800;
    }

    .kp-contribution-amount {
        color: var(--kp-primary);
        font-size: 22px;
        font-weight: 850;
    }

    .kp-contribution-caption {
        color: var(--kp-muted);
        font-size: 12px;
    }

    .kp-contribution-method {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 11px;
        margin-top: 11px;
        border-top: 1px dashed #d9e4e8;
    }

    .kp-method-label {
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-method-value {
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 750;
        text-align: right;
    }

    .kp-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .kp-stat {
        padding: 14px;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        background: #fff;
    }

    .kp-stat-label {
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 650;
    }

    .kp-stat-value {
        margin-top: 5px;
        color: var(--kp-primary);
        font-size: 21px;
        font-weight: 850;
    }

    .kp-stat-subtitle {
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 11px;
    }

    .kp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .kp-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .kp-table th {
        padding: 11px 13px;
        text-align: left;
        background: #f5f9fa;
        border-bottom: 1px solid var(--kp-border);
        color: var(--kp-muted);
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        white-space: nowrap;
    }

    .kp-table td {
        padding: 13px;
        border-bottom: 1px solid #e7eef1;
        color: var(--kp-text);
        font-size: 14px;
        vertical-align: middle;
    }

    .kp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .kp-table tbody tr:hover {
        background: #fbfdfe;
    }

    .kp-period {
        font-weight: 750;
    }

    .kp-number {
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .kp-empty {
        padding: 28px 15px;
        text-align: center;
        color: var(--kp-muted);
    }

    .kp-empty-icon {
        margin-bottom: 8px;
        font-size: 25px;
        color: #9bb0b8;
    }

    .kp-info-list {
        display: grid;
        gap: 10px;
    }

    .kp-info-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 9px;
        border-bottom: 1px dashed #dbe5e8;
    }

    .kp-info-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .kp-info-label {
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-info-value {
        text-align: right;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 750;
    }

    .kp-workflow {
        display: grid;
        gap: 10px;
    }

    .kp-workflow-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 12px;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        background: #fff;
    }

    .kp-workflow-icon {
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 12px;
    }

    .kp-workflow-title {
        color: var(--kp-text);
        font-size: 13px;
        font-weight: 800;
    }

    .kp-workflow-text {
        margin-top: 2px;
        color: var(--kp-muted);
        font-size: 12px;
        line-height: 1.4;
    }

    .kp-notice {
        padding: 13px;
        border-radius: 10px;
        border: 1px solid #f0dfaa;
        background: var(--kp-warning-soft);
        color: #715000;
        font-size: 13px;
        line-height: 1.5;
    }

    .kp-actions {
        display: grid;
        gap: 9px;
    }

    .kp-side-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 41px;
        padding: 9px 12px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .kp-side-edit {
        color: #fff;
        background: var(--kp-primary);
        border: 1px solid var(--kp-primary);
    }

    .kp-side-edit:hover {
        background: var(--kp-primary-dark);
    }

    .kp-side-outline {
        color: var(--kp-primary);
        background: #fff;
        border: 1px solid #cbd9de;
    }

    .kp-side-outline:hover {
        background: var(--kp-primary-soft);
    }

    .kp-side-danger {
        color: var(--kp-danger);
        background: #fff;
        border: 1px solid #efc8c3;
    }

    .kp-side-danger:hover {
        background: var(--kp-danger-soft);
    }

    @media (max-width: 1100px) {
        .kp-layout {
            grid-template-columns: 1fr;
        }

        .kp-sidebar {
            position: static;
        }
    }

    @media (max-width: 760px) {
        .kp-page {
            padding: 12px 10px 25px;
        }

        .kp-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 17px;
        }

        .kp-header-actions {
            width: 100%;
        }

        .kp-header-actions .kp-btn {
            flex: 1;
        }

        .kp-title {
            font-size: 21px;
        }

        .kp-grid,
        .kp-contributions,
        .kp-stats {
            grid-template-columns: 1fr;
        }

        .kp-card-body {
            padding: 14px;
        }

        .kp-profile {
            align-items: flex-start;
        }
    }
</style>

@php
    $employee = $employeePensionEnrollment->employee;
    $scheme = $employeePensionEnrollment->pensionScheme;

    $employeeName = $employee->full_name
        ?? $employee->name
        ?? trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''));

    $employeeNumber = $employee->employee_number
        ?? $employee->staff_number
        ?? $employee->number
        ?? null;

    $joinDate = $employeePensionEnrollment->join_date
        ?? $employeePensionEnrollment->joined_date
        ?? null;

    $employeeContributionType =
        $employeePensionEnrollment->employee_contribution_type
        ?? 'percentage';

    $employerContributionType =
        $employeePensionEnrollment->employer_contribution_type
        ?? 'percentage';

    $employeeRate =
        (float) ($employeePensionEnrollment->employee_contribution_rate ?? 0);

    $employeeFixed =
        (float) ($employeePensionEnrollment->employee_fixed_amount ?? 0);

    $employerRate =
        (float) ($employeePensionEnrollment->employer_contribution_rate ?? 0);

    $employerFixed =
        (float) ($employeePensionEnrollment->employer_fixed_amount ?? 0);

    $contributions = $employeePensionEnrollment->contributions ?? collect();

    $totalEmployeeContributions = $contributions->sum(
        fn ($contribution) => (float) (
            $contribution->employee_contribution
            ?? $contribution->employee_amount
            ?? 0
        )
    );

    $totalEmployerContributions = $contributions->sum(
        fn ($contribution) => (float) (
            $contribution->employer_contribution
            ?? $contribution->employer_amount
            ?? 0
        )
    );

    $totalContributions =
        $totalEmployeeContributions + $totalEmployerContributions;

    $contributionCount = $contributions->count();
@endphp

<div class="kp-page">

    {{-- Breadcrumb --}}
    <div class="kp-breadcrumb">
        <a href="{{ route('employee-pension-enrollments.index') }}">
            Pension Enrollments
        </a>

        <span>/</span>

        <span class="current">
            {{ $employeeName ?: 'Enrollment Details' }}
        </span>
    </div>

    {{-- Header --}}
    <div class="kp-header">

        <div class="kp-header-main">

            <div class="kp-header-icon">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <div>
                <div class="kp-eyebrow">
                    PENSION & RETIREMENT
                </div>

                <h1 class="kp-title">
                    Pension Enrollment Details
                </h1>

                <p class="kp-subtitle">
                    View employee membership, contribution configuration,
                    enrollment status and pension contribution history.
                </p>
            </div>

        </div>

        <div class="kp-header-actions">

            <a href="{{ route('employee-pension-enrollments.index') }}"
               class="kp-btn kp-btn-outline">
                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('employee-pension-enrollments.edit', $employeePensionEnrollment) }}"
               class="kp-btn kp-btn-light">
                <i class="fa-solid fa-pen"></i>
                Edit Enrollment
            </a>

        </div>

    </div>

    <div class="kp-layout">

        <main class="kp-main">

            {{-- Employee Details --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-accent"></div>

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Employee & Scheme
                        </h2>

                        <p class="kp-card-description">
                            Employee membership and pension scheme information.
                        </p>
                    </div>

                </div>

                <div class="kp-card-body">

                    <div class="kp-profile">

                        <div class="kp-avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <h3 class="kp-profile-name">
                                {{ $employeeName ?: 'Unnamed Employee' }}
                            </h3>

                            <div class="kp-profile-meta">

                                @if ($employeeNumber)
                                    <span>
                                        Employee No. {{ $employeeNumber }}
                                    </span>
                                @endif

                                @if ($employeeNumber && $scheme)
                                    <span class="kp-meta-separator">•</span>
                                @endif

                                @if ($scheme)
                                    <span>
                                        {{ $scheme->name }}
                                    </span>
                                @endif

                            </div>
                        </div>

                    </div>

                    <div class="kp-grid">

                        <div class="kp-detail">
                            <div class="kp-detail-label">
                                Pension Scheme
                            </div>

                            <div class="kp-detail-value">
                                {{ $scheme?->name ?? '—' }}
                            </div>
                        </div>

                        <div class="kp-detail">
                            <div class="kp-detail-label">
                                Scheme Type
                            </div>

                            <div class="kp-detail-value">
                                {{ ucfirst($scheme?->scheme_type ?? '—') }}
                            </div>
                        </div>

                        <div class="kp-detail">
                            <div class="kp-detail-label">
                                Membership Number
                            </div>

                            <div class="kp-detail-value">
                                {{ $employeePensionEnrollment->membership_number ?: 'Not provided' }}
                            </div>
                        </div>

                        <div class="kp-detail">
                            <div class="kp-detail-label">
                                Join Date
                            </div>

                            <div class="kp-detail-value">
                                {{ $joinDate ? \Carbon\Carbon::parse($joinDate)->format('d M Y') : '—' }}
                            </div>
                        </div>

                        <div class="kp-detail">
                            <div class="kp-detail-label">
                                Contribution Basis
                            </div>

                            <div class="kp-detail-value">
                                {{ ucwords(str_replace('_', ' ', $scheme?->contribution_basis ?? '—')) }}
                            </div>
                        </div>

                        <div class="kp-detail">
                            <div class="kp-detail-label">
                                Enrollment Status
                            </div>

                            <div class="kp-detail-value">

                                @if ($employeePensionEnrollment->is_active)
                                    <span class="kp-badge kp-badge-active">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="kp-badge kp-badge-inactive">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        Inactive
                                    </span>
                                @endif

                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Contribution Configuration --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-accent"></div>

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-coins"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Contribution Configuration
                        </h2>

                        <p class="kp-card-description">
                            Employee and employer contribution rules attached to this enrollment.
                        </p>
                    </div>

                </div>

                <div class="kp-card-body">

                    <div class="kp-contributions">

                        {{-- Employee --}}
                        <div class="kp-contribution-card employee">

                            <div class="kp-contribution-heading">

                                <div>
                                    <h3 class="kp-contribution-title">
                                        Employee Contribution
                                    </h3>

                                    <div class="kp-contribution-caption">
                                        Employee payroll deduction
                                    </div>
                                </div>

                                <i class="fa-solid fa-user-minus"
                                   style="color: var(--kp-primary);"></i>

                            </div>

                            @if ($employeeContributionType === 'fixed')

                                <div class="kp-contribution-amount">
                                    KES {{ number_format($employeeFixed, 2) }}
                                </div>

                                <div class="kp-contribution-caption">
                                    Fixed amount per payroll period
                                </div>

                            @else

                                <div class="kp-contribution-amount">
                                    {{ number_format($employeeRate, 2) }}%
                                </div>

                                <div class="kp-contribution-caption">
                                    Percentage of pensionable salary
                                </div>

                            @endif

                            <div class="kp-contribution-method">

                                <span class="kp-method-label">
                                    Method
                                </span>

                                <span class="kp-method-value">
                                    {{ ucfirst($employeeContributionType) }}
                                </span>

                            </div>

                        </div>

                        {{-- Employer --}}
                        <div class="kp-contribution-card employer">

                            <div class="kp-contribution-heading">

                                <div>
                                    <h3 class="kp-contribution-title">
                                        Employer Contribution
                                    </h3>

                                    <div class="kp-contribution-caption">
                                        Employer pension contribution
                                    </div>
                                </div>

                                <i class="fa-solid fa-building"
                                   style="color: #4f7f8d;"></i>

                            </div>

                            @if ($employerContributionType === 'fixed')

                                <div class="kp-contribution-amount">
                                    KES {{ number_format($employerFixed, 2) }}
                                </div>

                                <div class="kp-contribution-caption">
                                    Fixed amount per payroll period
                                </div>

                            @else

                                <div class="kp-contribution-amount">
                                    {{ number_format($employerRate, 2) }}%
                                </div>

                                <div class="kp-contribution-caption">
                                    Percentage of pensionable salary
                                </div>

                            @endif

                            <div class="kp-contribution-method">

                                <span class="kp-method-label">
                                    Method
                                </span>

                                <span class="kp-method-value">
                                    {{ ucfirst($employerContributionType) }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Contribution Statistics --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-accent"></div>

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Contribution Summary
                        </h2>

                        <p class="kp-card-description">
                            Contributions recorded against this pension enrollment.
                        </p>
                    </div>

                </div>

                <div class="kp-card-body">

                    <div class="kp-stats">

                        <div class="kp-stat">
                            <div class="kp-stat-label">
                                Employee Contributions
                            </div>

                            <div class="kp-stat-value">
                                KES {{ number_format($totalEmployeeContributions, 2) }}
                            </div>

                            <div class="kp-stat-subtitle">
                                Total employee portion
                            </div>
                        </div>

                        <div class="kp-stat">
                            <div class="kp-stat-label">
                                Employer Contributions
                            </div>

                            <div class="kp-stat-value">
                                KES {{ number_format($totalEmployerContributions, 2) }}
                            </div>

                            <div class="kp-stat-subtitle">
                                Total employer portion
                            </div>
                        </div>

                        <div class="kp-stat">
                            <div class="kp-stat-label">
                                Total Contributions
                            </div>

                            <div class="kp-stat-value">
                                KES {{ number_format($totalContributions, 2) }}
                            </div>

                            <div class="kp-stat-subtitle">
                                {{ $contributionCount }} recorded period(s)
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Contribution History --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-accent"></div>

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Contribution History
                        </h2>

                        <p class="kp-card-description">
                            Pension contributions generated through payroll processing.
                        </p>
                    </div>

                </div>

                <div class="kp-card-body" style="padding: 0;">

                    @if ($contributions->count())

                        <div class="kp-table-wrap">

                            <table class="kp-table">

                                <thead>
                                    <tr>
                                        <th>Payroll Period</th>
                                        <th>Payroll Run</th>
                                        <th>Employee</th>
                                        <th>Employer</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($contributions as $contribution)

                                        @php
                                            $employeeAmount = (float) (
                                                $contribution->employee_contribution
                                                ?? $contribution->employee_amount
                                                ?? 0
                                            );

                                            $employerAmount = (float) (
                                                $contribution->employer_contribution
                                                ?? $contribution->employer_amount
                                                ?? 0
                                            );

                                            $totalAmount = (float) (
                                                $contribution->total_contribution
                                                ?? $contribution->total_amount
                                                ?? ($employeeAmount + $employerAmount)
                                            );

                                            $period = $contribution->payrollPeriod;
                                            $run = $contribution->payrollRun;
                                        @endphp

                                        <tr>

                                            <td>
                                                <div class="kp-period">
                                                    {{ $period?->name
                                                        ?? $period?->period_name
                                                        ?? ($period?->start_date
                                                            ? \Carbon\Carbon::parse($period->start_date)->format('M Y')
                                                            : '—') }}
                                                </div>

                                                @if ($period?->start_date || $period?->end_date)
                                                    <div style="margin-top: 3px; color: var(--kp-muted); font-size: 12px;">
                                                        {{ $period?->start_date ? \Carbon\Carbon::parse($period->start_date)->format('d M Y') : '—' }}
                                                        –
                                                        {{ $period?->end_date ? \Carbon\Carbon::parse($period->end_date)->format('d M Y') : '—' }}
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $run?->reference
                                                    ?? $run?->run_number
                                                    ?? $run?->payroll_number
                                                    ?? '—' }}
                                            </td>

                                            <td class="kp-number">
                                                KES {{ number_format($employeeAmount, 2) }}
                                            </td>

                                            <td class="kp-number">
                                                KES {{ number_format($employerAmount, 2) }}
                                            </td>

                                            <td class="kp-number">
                                                <strong>
                                                    KES {{ number_format($totalAmount, 2) }}
                                                </strong>
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="kp-empty">

                            <div class="kp-empty-icon">
                                <i class="fa-solid fa-receipt"></i>
                            </div>

                            <strong style="display: block; color: var(--kp-text);">
                                No contribution history yet
                            </strong>

                            <div style="margin-top: 4px;">
                                Contributions will appear here after payroll processing
                                creates pension contribution records for this enrollment.
                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </main>

        {{-- Sidebar --}}
        <aside class="kp-sidebar">

            {{-- Status --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-toggle-on"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Enrollment Status
                        </h2>
                    </div>

                </div>

                <div class="kp-card-body">

                    <div style="text-align: center; padding: 5px 0 15px;">

                        @if ($employeePensionEnrollment->is_active)

                            <span class="kp-badge kp-badge-active"
                                  style="font-size: 14px; padding: 7px 12px;">
                                <i class="fa-solid fa-circle-check"></i>
                                Active Enrollment
                            </span>

                            <p style="margin: 10px 0 0; color: var(--kp-muted); font-size: 13px;">
                                This enrollment is currently eligible for payroll processing.
                            </p>

                        @else

                            <span class="kp-badge kp-badge-inactive"
                                  style="font-size: 14px; padding: 7px 12px;">
                                <i class="fa-solid fa-circle-xmark"></i>
                                Inactive Enrollment
                            </span>

                            <p style="margin: 10px 0 0; color: var(--kp-muted); font-size: 13px;">
                                This enrollment is not currently active for payroll processing.
                            </p>

                        @endif

                    </div>

                    <div class="kp-actions">

                        <a href="{{ route('employee-pension-enrollments.edit', $employeePensionEnrollment) }}"
                           class="kp-side-btn kp-side-edit">
                            <i class="fa-solid fa-pen"></i>
                            Edit Enrollment
                        </a>

                        @if ($employeePensionEnrollment->is_active)

                            <form method="POST"
                                  action="{{ route('employee-pension-enrollments.deactivate', $employeePensionEnrollment) }}"
                                  onsubmit="return confirm('Deactivate this pension enrollment?');">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="kp-side-btn kp-side-danger">
                                    <i class="fa-solid fa-toggle-off"></i>
                                    Deactivate Enrollment
                                </button>

                            </form>

                        @else

                            <form method="POST"
                                  action="{{ route('employee-pension-enrollments.activate', $employeePensionEnrollment) }}"
                                  onsubmit="return confirm('Activate this pension enrollment?');">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="kp-side-btn kp-side-outline">
                                    <i class="fa-solid fa-toggle-on"></i>
                                    Activate Enrollment
                                </button>

                            </form>

                        @endif

                        <a href="{{ route('employee-pension-enrollments.index') }}"
                           class="kp-side-btn kp-side-outline">
                            <i class="fa-solid fa-list"></i>
                            All Enrollments
                        </a>

                    </div>

                </div>

            </div>

            {{-- Enrollment Summary --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Enrollment Summary
                        </h2>
                    </div>

                </div>

                <div class="kp-card-body">

                    <div class="kp-info-list">

                        <div class="kp-info-row">
                            <span class="kp-info-label">
                                Employee
                            </span>

                            <span class="kp-info-value">
                                {{ $employeeName ?: '—' }}
                            </span>
                        </div>

                        <div class="kp-info-row">
                            <span class="kp-info-label">
                                Scheme
                            </span>

                            <span class="kp-info-value">
                                {{ $scheme?->name ?? '—' }}
                            </span>
                        </div>

                        <div class="kp-info-row">
                            <span class="kp-info-label">
                                Membership No.
                            </span>

                            <span class="kp-info-value">
                                {{ $employeePensionEnrollment->membership_number ?: '—' }}
                            </span>
                        </div>

                        <div class="kp-info-row">
                            <span class="kp-info-label">
                                Employee Method
                            </span>

                            <span class="kp-info-value">
                                {{ ucfirst($employeeContributionType) }}
                            </span>
                        </div>

                        <div class="kp-info-row">
                            <span class="kp-info-label">
                                Employer Method
                            </span>

                            <span class="kp-info-value">
                                {{ ucfirst($employerContributionType) }}
                            </span>
                        </div>

                        <div class="kp-info-row">
                            <span class="kp-info-label">
                                Join Date
                            </span>

                            <span class="kp-info-value">
                                {{ $joinDate ? \Carbon\Carbon::parse($joinDate)->format('d M Y') : '—' }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Workflow --}}
            <div class="kp-card">

                <div class="kp-card-header">

                    <div class="kp-card-icon">
                        <i class="fa-solid fa-route"></i>
                    </div>

                    <div>
                        <h2 class="kp-card-title">
                            Payroll Workflow
                        </h2>
                    </div>

                </div>

                <div class="kp-card-body">

                    <div class="kp-workflow">

                        <div class="kp-workflow-item">

                            <div class="kp-workflow-icon">
                                <i class="fa-solid fa-user-check"></i>
                            </div>

                            <div>
                                <div class="kp-workflow-title">
                                    Enrollment
                                </div>

                                <div class="kp-workflow-text">
                                    Employee is linked to a pension scheme.
                                </div>
                            </div>

                        </div>

                        <div class="kp-workflow-item">

                            <div class="kp-workflow-icon">
                                <i class="fa-solid fa-calculator"></i>
                            </div>

                            <div>
                                <div class="kp-workflow-title">
                                    Payroll Calculation
                                </div>

                                <div class="kp-workflow-text">
                                    Contribution is calculated according to the enrollment rules.
                                </div>
                            </div>

                        </div>

                        <div class="kp-workflow-item">

                            <div class="kp-workflow-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>

                            <div>
                                <div class="kp-workflow-title">
                                    Contribution Record
                                </div>

                                <div class="kp-workflow-text">
                                    Employee and employer amounts are recorded against payroll.
                                </div>
                            </div>

                        </div>

                        <div class="kp-workflow-item">

                            <div class="kp-workflow-icon">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>

                            <div>
                                <div class="kp-workflow-title">
                                    Pension Reporting
                                </div>

                                <div class="kp-workflow-text">
                                    Contribution history can be used for pension reports and reconciliation.
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Notice --}}
            <div class="kp-card">

                <div class="kp-card-body">

                    <div class="kp-notice">
                        <strong>
                            <i class="fa-solid fa-circle-info"></i>
                            Payroll note
                        </strong>

                        <div style="margin-top: 5px;">
                            Changes to an active enrollment may affect future payroll
                            calculations. Historical contribution records should remain
                            unchanged.
                        </div>
                    </div>

                </div>

            </div>

        </aside>

    </div>

</div>

</x-app-layout>
