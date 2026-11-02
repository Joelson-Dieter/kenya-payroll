<x-app-layout title="NSSF Rates">
@php
    $summary = array_merge([
        'total' => 0,
        'active' => 0,
        'inactive' => 0,
        'current' => 0,
    ], $summary ?? []);

    $nssfRates = $nssfRates ?? collect();

    $isPaginated = is_object($nssfRates)
        && method_exists($nssfRates, 'total')
        && method_exists($nssfRates, 'links');

    $totalRecords = $isPaginated
        ? $nssfRates->total()
        : $nssfRates->count();

    $hasFilters = request()->filled('search')
        || request()->filled('status');
@endphp

<style>
    :root {
        --kp-primary: #0d4154;
        --kp-primary-dark: #092f3d;
        --kp-primary-soft: #eaf3f6;
        --kp-accent: #1f6b83;
        --kp-success: #177245;
        --kp-success-soft: #eaf7ef;
        --kp-warning: #9a6700;
        --kp-warning-soft: #fff7df;
        --kp-danger: #b42318;
        --kp-danger-soft: #fff0ee;
        --kp-text: #17313b;
        --kp-muted: #6b7d84;
        --kp-border: #d7e3e7;
        --kp-border-soft: #e7eef1;
        --kp-white: #ffffff;
        --kp-bg: #f5f8f9;
        --kp-shadow: 0 4px 15px rgba(13, 65, 84, .055);
    }

    .kp-nssf-page,
    .kp-nssf-page * {
        box-sizing: border-box;
    }

    .kp-nssf-page {
        width: 100%;
        max-width: 100%;
        padding: 16px 18px 26px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .kp-nssf-page a {
        text-decoration: none;
    }

    .kp-page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .kp-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-breadcrumbs a {
        color: var(--kp-primary);
        font-weight: 700;
    }

    .kp-breadcrumbs .separator {
        color: #a6b5ba;
    }

    .kp-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 5px;
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .07em;
    }

    .kp-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 27px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .kp-subtitle {
        max-width: 780px;
        margin: 7px 0 0;
        color: var(--kp-muted);
        font-size: 16px;
        line-height: 1.5;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 25px;
        flex-shrink: 0;
    }

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 41px;
        padding: 9px 14px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background .15s ease, border-color .15s ease;
    }

    .kp-btn-primary {
        color: #fff;
        background: var(--kp-primary);
    }

    .kp-btn-primary:hover {
        color: #fff;
        background: var(--kp-primary-dark);
    }

    .kp-btn-light {
        color: var(--kp-primary);
        background: #fff;
        border-color: var(--kp-border);
    }

    .kp-btn-light:hover {
        background: var(--kp-primary-soft);
    }

    .kp-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 15px;
    }

    .kp-summary-card {
        position: relative;
        min-width: 0;
        min-height: 105px;
        padding: 15px 16px;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        box-shadow: var(--kp-shadow);
    }

    .kp-summary-card::before {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: var(--kp-primary);
        content: "";
    }

    .kp-summary-card.success::before {
        background: var(--kp-success);
    }

    .kp-summary-card.warning::before {
        background: #d99a00;
    }

    .kp-summary-card.accent::before {
        background: var(--kp-accent);
    }

    .kp-summary-label {
        margin-bottom: 8px;
        color: var(--kp-muted);
        font-size: 14px;
        font-weight: 700;
    }

    .kp-summary-value {
        color: var(--kp-primary-dark);
        font-size: 25px;
        line-height: 1.1;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .kp-summary-note {
        margin-top: 7px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
        padding: 12px 14px;
        border: 1px solid;
        border-radius: 8px;
        font-size: 15px;
        line-height: 1.5;
    }

    .kp-alert-success {
        color: #135c38;
        background: var(--kp-success-soft);
        border-color: #c9ead6;
    }

    .kp-alert-error {
        color: #8f1d15;
        background: var(--kp-danger-soft);
        border-color: #f0c9c4;
    }

    .kp-alert-info {
        color: #14526a;
        background: var(--kp-primary-soft);
        border-color: #c8e0e8;
    }

    .kp-filter-card {
        margin-bottom: 15px;
        padding: 14px;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        box-shadow: var(--kp-shadow);
    }

    .kp-filter-form {
        display: grid;
        grid-template-columns: minmax(220px, 1fr) 190px auto;
        gap: 10px;
        align-items: end;
    }

    .kp-field {
        min-width: 0;
    }

    .kp-label {
        display: block;
        margin-bottom: 6px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 700;
    }

    .kp-input,
    .kp-select {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 9px 11px;
        color: var(--kp-text);
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 7px;
        outline: none;
        font-size: 15px;
    }

    .kp-input:focus,
    .kp-select:focus {
        border-color: var(--kp-accent);
        box-shadow: 0 0 0 3px rgba(31, 107, 131, .1);
    }

    .kp-filter-actions {
        display: flex;
        gap: 8px;
    }

    .kp-table-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 10px;
        box-shadow: var(--kp-shadow);
    }

    .kp-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 15px 16px;
        border-bottom: 1px solid var(--kp-border-soft);
    }

    .kp-table-heading {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-table-description {
        margin: 4px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.45;
    }

    .kp-muted {
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .kp-table {
        width: 100%;
        min-width: 1080px;
        border-collapse: collapse;
    }

    .kp-table th {
        padding: 12px;
        color: #50666e;
        background: #f8fafb;
        border-bottom: 1px solid var(--kp-border);
        font-size: 13px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .025em;
        white-space: nowrap;
    }

    .kp-table td {
        padding: 13px 12px;
        color: var(--kp-text);
        border-bottom: 1px solid var(--kp-border-soft);
        font-size: 15px;
        vertical-align: middle;
    }

    .kp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .kp-table tbody tr:hover {
        background: #fbfcfd;
    }

    .kp-name {
        color: var(--kp-primary-dark);
        font-weight: 800;
    }

    .kp-number {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .kp-effective {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .kp-effective-main {
        font-weight: 700;
        white-space: nowrap;
    }

    .kp-effective-sub {
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.4;
    }

    .kp-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .kp-status-active {
        color: #17643e;
        background: var(--kp-success-soft);
    }

    .kp-status-inactive {
        color: #68777d;
        background: #eef2f3;
    }

    .kp-status-current {
        color: #14526a;
        background: var(--kp-primary-soft);
    }

    .kp-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        white-space: nowrap;
    }

    .kp-actions form {
        display: inline-flex;
        margin: 0;
    }

    .kp-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 33px;
        padding: 0 9px;
        color: var(--kp-primary);
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .kp-action:hover {
        background: var(--kp-primary-soft);
        border-color: #bfd5dc;
    }

    .kp-action-success {
        color: #17643e;
    }

    .kp-action-danger {
        color: var(--kp-danger);
    }

    .kp-action-danger:hover {
        background: var(--kp-danger-soft);
        border-color: #f0c9c4;
    }

    .kp-empty {
        padding: 38px 20px;
        text-align: center;
    }

    .kp-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        border-radius: 12px;
        font-size: 20px;
    }

    .kp-empty-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-empty-text {
        max-width: 600px;
        margin: 7px auto 16px;
        color: var(--kp-muted);
        font-size: 15px;
        line-height: 1.55;
    }

    .kp-pagination {
        padding: 13px 16px;
        border-top: 1px solid var(--kp-border-soft);
    }

    .kp-recovery-note {
        max-width: 720px;
        margin: 0 auto 16px;
        padding: 12px 14px;
        color: #765400;
        background: var(--kp-warning-soft);
        border: 1px solid #f0dfaa;
        border-radius: 8px;
        text-align: left;
        font-size: 14px;
        line-height: 1.5;
    }

    @media (max-width: 1100px) {
        .kp-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-filter-form {
            grid-template-columns: minmax(0, 1fr) minmax(160px, .7fr);
        }

        .kp-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 700px) {
        .kp-nssf-page {
            padding: 12px 10px 22px;
        }

        .kp-page-header {
            flex-direction: column;
        }

        .kp-header-actions {
            width: 100%;
            padding-top: 0;
        }

        .kp-header-actions .kp-btn {
            width: 100%;
        }

        .kp-summary-grid,
        .kp-filter-form {
            grid-template-columns: 1fr;
        }

        .kp-filter-actions {
            grid-column: auto;
        }

        .kp-filter-actions .kp-btn {
            flex: 1;
        }

        .kp-title {
            font-size: 24px;
        }

        .kp-table-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="kp-nssf-page">

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="kp-alert kp-alert-success" role="status">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="kp-alert kp-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if (session('info'))
        <div class="kp-alert kp-alert-info" role="status">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
            <div>{{ session('info') }}</div>
        </div>
    @endif

    {{-- Page header --}}
    <header class="kp-page-header">
        <div>
            <nav class="kp-breadcrumbs" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="separator">/</span>
                <span>Statutory Deductions</span>
                <span class="separator">/</span>
                <span aria-current="page">NSSF Rates</span>
            </nav>

            <div class="kp-eyebrow">
                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                STATUTORY DEDUCTIONS
            </div>

            <h1 class="kp-title">NSSF Rates</h1>

            <p class="kp-subtitle">
                Manage effective-dated NSSF contribution limits and employee
                and employer rates used during payroll processing.
            </p>
        </div>

        <div class="kp-header-actions">
            <a href="{{ route('nssf-rates.create') }}"
               class="kp-btn kp-btn-primary">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Add NSSF Rate
            </a>
        </div>
    </header>

    {{-- Summary --}}
    <section class="kp-summary-grid" aria-label="NSSF configuration summary">
        <div class="kp-summary-card">
            <div class="kp-summary-label">Total Configurations</div>
            <div class="kp-summary-value">
                {{ number_format((int) $summary['total']) }}
            </div>
            <div class="kp-summary-note">All stored NSSF rate records</div>
        </div>

        <div class="kp-summary-card success">
            <div class="kp-summary-label">Active</div>
            <div class="kp-summary-value">
                {{ number_format((int) $summary['active']) }}
            </div>
            <div class="kp-summary-note">Marked active in configuration</div>
        </div>

        <div class="kp-summary-card warning">
            <div class="kp-summary-label">Inactive</div>
            <div class="kp-summary-value">
                {{ number_format((int) $summary['inactive']) }}
            </div>
            <div class="kp-summary-note">Historical or disabled records</div>
        </div>

        <div class="kp-summary-card accent">
            <div class="kp-summary-label">Currently Applicable</div>
            <div class="kp-summary-value">
                {{ number_format((int) $summary['current']) }}
            </div>
            <div class="kp-summary-note">Effective today and active</div>
        </div>
    </section>

    {{-- Empty configuration warning --}}
    @if ((int) $summary['total'] === 0)
        <div class="kp-alert kp-alert-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            <div>
                <strong>No NSSF configurations are stored.</strong>
                This page cannot restore deleted statutory records. Check the
                database backup and original configuration before adding rates,
                so historical payroll calculations are not changed accidentally.
            </div>
        </div>
    @endif

    {{-- Filters --}}
    <section class="kp-filter-card">
        <form method="GET"
              action="{{ route('nssf-rates.index') }}"
              class="kp-filter-form">

            <div class="kp-field">
                <label for="search" class="kp-label">Search</label>
                <input
                    type="search"
                    name="search"
                    id="search"
                    class="kp-input"
                    value="{{ request('search') }}"
                    placeholder="Search rate name or notes..."
                >
            </div>

            <div class="kp-field">
                <label for="status" class="kp-label">Status</label>
                <select name="status" id="status" class="kp-select">
                    <option value="">All statuses</option>
                    <option value="active"
                        @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="inactive"
                        @selected(request('status') === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="kp-filter-actions">
                <button type="submit" class="kp-btn kp-btn-primary">
                    <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    Filter
                </button>

                @if ($hasFilters)
                    <a href="{{ route('nssf-rates.index') }}"
                       class="kp-btn kp-btn-light">
                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </section>

    {{-- Configuration table --}}
    <section class="kp-table-card">
        <div class="kp-table-header">
            <div>
                <h2 class="kp-table-heading">NSSF Rate Configurations</h2>
                <p class="kp-table-description">
                    Stored statutory settings and their effective periods.
                </p>
            </div>

            <div class="kp-muted">
                {{ number_format($totalRecords) }} record(s)
            </div>
        </div>

        @if ($nssfRates->count() > 0)
            <div class="kp-table-wrap">
                <table class="kp-table">
                    <thead>
                        <tr>
                            <th>Configuration</th>
                            <th>Effective Period</th>
                            <th>Earnings Limits</th>
                            <th>Employee Rate</th>
                            <th>Employer Rate</th>
                            <th>Maximum Contributions</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($nssfRates as $nssfRate)
                            @php
                                $today = now()->toDateString();

                                $startsOn = $nssfRate->effective_from
                                    ? \Illuminate\Support\Carbon::parse($nssfRate->effective_from)->toDateString()
                                    : null;

                                $endsOn = $nssfRate->effective_to
                                    ? \Illuminate\Support\Carbon::parse($nssfRate->effective_to)->toDateString()
                                    : null;

                                $active = (bool) $nssfRate->is_active;

                                $isCurrent = $active
                                    && $startsOn !== null
                                    && $startsOn <= $today
                                    && ($endsOn === null || $endsOn >= $today);
                            @endphp

                            <tr>
                                <td>
                                    <div class="kp-name">
                                        {{ $nssfRate->name }}
                                    </div>

                                    @if ($nssfRate->notes)
                                        <div class="kp-effective-sub">
                                            {{ \Illuminate\Support\Str::limit($nssfRate->notes, 90) }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="kp-effective">
                                        <span class="kp-effective-main">
                                            {{ $nssfRate->effective_from
                                                ? \Illuminate\Support\Carbon::parse($nssfRate->effective_from)->format('d M Y')
                                                : 'Not specified' }}
                                        </span>
                                        <span class="kp-effective-sub">
                                            @if ($nssfRate->effective_to)
                                                to {{ \Illuminate\Support\Carbon::parse($nssfRate->effective_to)->format('d M Y') }}
                                            @else
                                                Open-ended
                                            @endif
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="kp-number">
                                        KSh {{ number_format((float) $nssfRate->lower_earnings_limit, 2) }}
                                    </div>
                                    <div class="kp-effective-sub">
                                        to KSh {{ number_format((float) $nssfRate->upper_earnings_limit, 2) }}
                                    </div>
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) $nssfRate->employee_rate, 2) }}%
                                </td>

                                <td class="kp-number">
                                    {{ number_format((float) $nssfRate->employer_rate, 2) }}%
                                </td>

                                <td>
                                    <div class="kp-number">
                                        Employee:
                                        @if ($nssfRate->employee_max_contribution !== null)
                                            KSh {{ number_format((float) $nssfRate->employee_max_contribution, 2) }}
                                        @else
                                            No limit
                                        @endif
                                    </div>

                                    <div class="kp-effective-sub">
                                        Employer:
                                        @if ($nssfRate->employer_max_contribution !== null)
                                            KSh {{ number_format((float) $nssfRate->employer_max_contribution, 2) }}
                                        @else
                                            No limit
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    @if ($isCurrent)
                                        <span class="kp-status kp-status-current">
                                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                            Current
                                        </span>
                                    @elseif ($active)
                                        <span class="kp-status kp-status-active">
                                            <i class="fa-solid fa-circle" aria-hidden="true"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="kp-status kp-status-inactive">
                                            <i class="fa-solid fa-circle" aria-hidden="true"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="kp-actions">
                                        <a href="{{ route('nssf-rates.show', $nssfRate) }}"
                                           class="kp-action"
                                           title="View NSSF rate">
                                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                            View
                                        </a>

                                        <a href="{{ route('nssf-rates.edit', $nssfRate) }}"
                                           class="kp-action"
                                           title="Edit NSSF rate">
                                            <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                            Edit
                                        </a>

                                        @if ($active)
                                            <form method="POST"
                                                  action="{{ route('nssf-rates.deactivate', $nssfRate) }}"
                                                  onsubmit="return confirm('Deactivate this NSSF rate configuration?');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="kp-action kp-action-danger">
                                                    <i class="fa-solid fa-toggle-off" aria-hidden="true"></i>
                                                    Deactivate
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('nssf-rates.activate', $nssfRate) }}"
                                                  onsubmit="return confirm('Activate this NSSF rate configuration?');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="kp-action kp-action-success">
                                                    <i class="fa-solid fa-toggle-on" aria-hidden="true"></i>
                                                    Activate
                                                </button>
                                            </form>
                                        @endif

                                        @if (!$active)
                                            <form method="POST"
                                                  action="{{ route('nssf-rates.destroy', $nssfRate) }}"
                                                  onsubmit="return confirm('Permanently delete this inactive NSSF rate?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="kp-action kp-action-danger">
                                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($isPaginated)
                <div class="kp-pagination">
                    {{ $nssfRates->withQueryString()->links() }}
                </div>
            @endif
        @else
            <div class="kp-empty">
                <div class="kp-empty-icon">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                </div>

                <h3 class="kp-empty-title">
                    {{ $hasFilters
                        ? 'No matching NSSF configurations'
                        : 'No NSSF configurations found' }}
                </h3>

                <p class="kp-empty-text">
                    @if ((int) $summary['total'] === 0)
                        The database returned no NSSF rate records. Recover the
                        original statutory configuration before creating
                        replacement records.
                    @elseif ($hasFilters)
                        Try changing your search term or status filter to find
                        an existing configuration.
                    @else
                        No records are available to display. Check the stored
                        configurations and their status.
                    @endif
                </p>

                @if ((int) $summary['total'] > 0 && $hasFilters)
                    <a href="{{ route('nssf-rates.index') }}"
                       class="kp-btn kp-btn-light">
                        Clear filters
                    </a>
                @elseif ((int) $summary['total'] > 0)
                    <a href="{{ route('nssf-rates.create') }}"
                       class="kp-btn kp-btn-primary">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        Add NSSF Rate
                    </a>
                @endif
            </div>
        @endif
    </section>
</div>
</x-app-layout>