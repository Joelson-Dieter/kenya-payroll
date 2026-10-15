<x-app-layout title="NSSF Rates">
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
        --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.07);
        --kp-shadow-hover: 0 12px 30px rgba(13, 65, 84, 0.12);
    }

    .kp-nssf-page {
        width: 100%;
        max-width: 100%;
        padding: 18px 20px 28px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .kp-page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
    }

    .kp-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 7px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-breadcrumbs a {
        color: var(--kp-primary);
        text-decoration: none;
        font-weight: 600;
    }

    .kp-breadcrumbs .separator {
        color: #a6b5ba;
    }

    .kp-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 5px;
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .kp-eyebrow i {
        font-size: 12px;
    }

    .kp-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 27px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .kp-subtitle {
        margin: 6px 0 0;
        max-width: 760px;
        color: var(--kp-muted);
        font-size: 15px;
        line-height: 1.5;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        flex-shrink: 0;
        padding-top: 25px;
    }

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 15px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
        white-space: nowrap;
    }

    .kp-btn:hover {
        transform: translateY(-1px);
    }

    .kp-btn-primary {
        color: #fff;
        background: var(--kp-primary);
        box-shadow: 0 5px 14px rgba(13, 65, 84, .18);
    }

    .kp-btn-primary:hover {
        background: var(--kp-primary-dark);
        color: #fff;
    }

    .kp-btn-light {
        color: var(--kp-primary);
        background: var(--kp-white);
        border-color: var(--kp-border);
    }

    .kp-btn-light:hover {
        background: var(--kp-primary-soft);
    }

    .kp-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 16px;
    }

    .kp-summary-card {
        position: relative;
        overflow: hidden;
        min-height: 105px;
        padding: 16px 17px;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        box-shadow: var(--kp-shadow);
    }

    .kp-summary-card::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: var(--kp-primary);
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
        color: var(--kp-muted);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .kp-summary-value {
        color: var(--kp-primary-dark);
        font-size: 25px;
        line-height: 1;
        font-weight: 800;
    }

    .kp-summary-note {
        margin-top: 7px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    .kp-filter-card {
        margin-bottom: 16px;
        padding: 14px;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 12px;
        box-shadow: var(--kp-shadow);
    }

    .kp-filter-form {
        display: grid;
        grid-template-columns: minmax(260px, 1fr) 180px auto;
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
        width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        color: var(--kp-text);
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 8px;
        outline: none;
        font-size: 15px;
        transition: .18s ease;
    }

    .kp-input:focus,
    .kp-select:focus {
        border-color: var(--kp-accent);
        box-shadow: 0 0 0 3px rgba(31, 107, 131, .10);
    }

    .kp-filter-actions {
        display: flex;
        gap: 8px;
    }

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 12px 14px;
        border-radius: 9px;
        border: 1px solid;
        font-size: 15px;
        line-height: 1.45;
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

    .kp-table-card {
        overflow: hidden;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 13px;
        box-shadow: var(--kp-shadow);
    }

    .kp-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--kp-border-soft);
    }

    .kp-table-heading {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-table-description {
        margin: 3px 0 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .kp-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .kp-table th {
        padding: 11px 14px;
        color: #50666e;
        background: #f8fafb;
        border-bottom: 1px solid var(--kp-border);
        font-size: 13px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .035em;
        white-space: nowrap;
    }

    .kp-table td {
        padding: 13px 14px;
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

    .kp-muted {
        color: var(--kp-muted);
    }

    .kp-number {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .kp-effective {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .kp-effective-main {
        font-weight: 700;
        white-space: nowrap;
    }

    .kp-effective-sub {
        color: var(--kp-muted);
        font-size: 13px;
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

    .kp-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 34px;
        padding: 0 9px;
        border: 1px solid var(--kp-border);
        border-radius: 7px;
        color: var(--kp-primary);
        background: #fff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
    }

    .kp-action:hover {
        background: var(--kp-primary-soft);
        border-color: #bfd5dc;
    }

    .kp-action-success {
        color: #17643e;
    }

    .kp-action-success:hover {
        background: var(--kp-success-soft);
        border-color: #c9ead6;
    }

    .kp-action-danger {
        color: var(--kp-danger);
    }

    .kp-action-danger:hover {
        background: var(--kp-danger-soft);
        border-color: #f0c9c4;
    }

    .kp-empty {
        padding: 48px 20px;
        text-align: center;
    }

    .kp-empty-icon {
        width: 54px;
        height: 54px;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: var(--kp-primary);
        background: var(--kp-primary-soft);
        font-size: 21px;
    }

    .kp-empty-title {
        margin: 0;
        color: var(--kp-primary-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .kp-empty-text {
        margin: 5px auto 16px;
        max-width: 500px;
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-pagination {
        padding: 14px 17px;
        border-top: 1px solid var(--kp-border-soft);
    }

    @media (max-width: 1050px) {
        .kp-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .kp-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 720px) {
        .kp-nssf-page {
            padding: 14px 12px 24px;
        }

        .kp-page-header {
            flex-direction: column;
        }

        .kp-header-actions {
            width: 100%;
            padding-top: 0;
            justify-content: flex-start;
        }

        .kp-summary-grid {
            grid-template-columns: 1fr;
        }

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
            font-size: 23px;
        }
    }
</style>

<div class="kp-nssf-page">

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="kp-alert kp-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="kp-alert kp-alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if (session('info'))
        <div class="kp-alert kp-alert-info">
            <i class="fa-solid fa-circle-info"></i>
            <div>{{ session('info') }}</div>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="kp-page-header">
        <div>
            <div class="kp-breadcrumbs">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="separator">/</span>
                <span>Statutory Deductions</span>
                <span class="separator">/</span>
                <span>NSSF Rates</span>
            </div>

            <div class="kp-eyebrow">
                <i class="fa-solid fa-shield-halved"></i>
                STATUTORY DEDUCTIONS
            </div>

            <h1 class="kp-title">NSSF Rates</h1>

            <p class="kp-subtitle">
                Configure effective-dated NSSF contribution limits and
                employee and employer rates used by payroll calculations.
            </p>
        </div>

        <div class="kp-header-actions">
            <a href="{{ route('nssf-rates.create') }}" class="kp-btn kp-btn-primary">
                <i class="fa-solid fa-plus"></i>
                Add NSSF Rate
            </a>
        </div>
    </div>

    {{-- Summary --}}
    <div class="kp-summary-grid">

        <div class="kp-summary-card">
            <div class="kp-summary-label">Total Configurations</div>
            <div class="kp-summary-value">
                {{ number_format($summary['total']) }}
            </div>
            <div class="kp-summary-note">
                All NSSF rate records
            </div>
        </div>

        <div class="kp-summary-card success">
            <div class="kp-summary-label">Active</div>
            <div class="kp-summary-value">
                {{ number_format($summary['active']) }}
            </div>
            <div class="kp-summary-note">
                Available for calculations
            </div>
        </div>

        <div class="kp-summary-card warning">
            <div class="kp-summary-label">Inactive</div>
            <div class="kp-summary-value">
                {{ number_format($summary['inactive']) }}
            </div>
            <div class="kp-summary-note">
                Historical or disabled
            </div>
        </div>

        <div class="kp-summary-card accent">
            <div class="kp-summary-label">Currently Applicable</div>
            <div class="kp-summary-value">
                {{ number_format($summary['current']) }}
            </div>
            <div class="kp-summary-note">
                Effective today
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="kp-filter-card">
        <form method="GET" action="{{ route('nssf-rates.index') }}" class="kp-filter-form">

            <div class="kp-field">
                <label for="search" class="kp-label">Search</label>

                <input
                    type="text"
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
                    <option value="active" @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="kp-filter-actions">
                <button type="submit" class="kp-btn kp-btn-primary">
                    <i class="fa-solid fa-filter"></i>
                    Filter
                </button>

                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('nssf-rates.index') }}" class="kp-btn kp-btn-light">
                        <i class="fa-solid fa-rotate-left"></i>
                        Clear
                    </a>
                @endif
            </div>

        </form>
    </div>

    {{-- Table --}}
    <div class="kp-table-card">

        <div class="kp-table-header">
            <div>
                <h2 class="kp-table-heading">NSSF Rate Configurations</h2>

                <p class="kp-table-description">
                    Effective-dated statutory settings used for payroll processing.
                </p>
            </div>

            <div class="kp-muted">
                {{ number_format($nssfRates->total()) }} record(s)
            </div>
        </div>

        @if ($nssfRates->count())

            <div class="kp-table-wrap">
                <table class="kp-table">
                    <thead>
                        <tr>
                            <th>Configuration</th>
                            <th>Effective Period</th>
                            <th>Earnings Limits</th>
                            <th>Employee</th>
                            <th>Employer</th>
                            <th>Maximum Contributions</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($nssfRates as $nssfRate)

                            @php
                                $isCurrent = $nssfRate->isApplicableOn(now());
                            @endphp

                            <tr>

                                <td>
                                    <div class="kp-name">
                                        {{ $nssfRate->name }}
                                    </div>

                                    @if ($nssfRate->notes)
                                        <div class="kp-effective-sub">
                                            {{ \Illuminate\Support\Str::limit($nssfRate->notes, 70) }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="kp-effective">
                                        <span class="kp-effective-main">
                                            {{ $nssfRate->effective_from?->format('d M Y') }}
                                        </span>

                                        <span class="kp-effective-sub">
                                            @if ($nssfRate->effective_to)
                                                to {{ $nssfRate->effective_to->format('d M Y') }}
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
                                        to
                                        KSh {{ number_format((float) $nssfRate->upper_earnings_limit, 2) }}
                                    </div>
                                </td>

                                <td>
                                    <span class="kp-number">
                                        {{ number_format((float) $nssfRate->employee_rate, 2) }}%
                                    </span>
                                </td>

                                <td>
                                    <span class="kp-number">
                                        {{ number_format((float) $nssfRate->employer_rate, 2) }}%
                                    </span>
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
                                            <i class="fa-solid fa-circle-check"></i>
                                            Current
                                        </span>
                                    @elseif ($nssfRate->isActive())
                                        <span class="kp-status kp-status-active">
                                            <i class="fa-solid fa-circle"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="kp-status kp-status-inactive">
                                            <i class="fa-solid fa-circle"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="kp-actions">

                                        <a
                                            href="{{ route('nssf-rates.show', $nssfRate) }}"
                                            class="kp-action"
                                            title="View NSSF rate"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                            View
                                        </a>

                                        <a
                                            href="{{ route('nssf-rates.edit', $nssfRate) }}"
                                            class="kp-action"
                                            title="Edit NSSF rate"
                                        >
                                            <i class="fa-solid fa-pen"></i>
                                            Edit
                                        </a>

                                        @if ($nssfRate->isActive())

                                            <form
                                                method="POST"
                                                action="{{ route('nssf-rates.deactivate', $nssfRate) }}"
                                                style="display:inline;"
                                                onsubmit="return confirm('Deactivate this NSSF rate configuration?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="kp-action kp-action-danger"
                                                    title="Deactivate NSSF rate"
                                                >
                                                    <i class="fa-solid fa-toggle-off"></i>
                                                    Deactivate
                                                </button>
                                            </form>

                                        @else

                                            <form
                                                method="POST"
                                                action="{{ route('nssf-rates.activate', $nssfRate) }}"
                                                style="display:inline;"
                                                onsubmit="return confirm('Activate this NSSF rate configuration?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="kp-action kp-action-success"
                                                    title="Activate NSSF rate"
                                                >
                                                    <i class="fa-solid fa-toggle-on"></i>
                                                    Activate
                                                </button>
                                            </form>

                                        @endif

                                        @if ($nssfRate->isInactive())
                                            <form
                                                method="POST"
                                                action="{{ route('nssf-rates.destroy', $nssfRate) }}"
                                                style="display:inline;"
                                                onsubmit="return confirm('Delete this inactive NSSF rate configuration? This action cannot be undone.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="kp-action kp-action-danger"
                                                    title="Delete NSSF rate"
                                                >
                                                    <i class="fa-solid fa-trash"></i>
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

            <div class="kp-pagination">
                {{ $nssfRates->links() }}
            </div>

        @else

            <div class="kp-empty">
                <div class="kp-empty-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <h3 class="kp-empty-title">
                    No NSSF rate configurations found
                </h3>

                <p class="kp-empty-text">
                    No configurations match your current filters. Create
                    an NSSF rate configuration to make statutory
                    contribution settings available to payroll.
                </p>

                <a
                    href="{{ route('nssf-rates.create') }}"
                    class="kp-btn kp-btn-primary"
                >
                    <i class="fa-solid fa-plus"></i>
                    Add NSSF Rate
                </a>
            </div>

        @endif

    </div>

</div>

</x-app-layout>
