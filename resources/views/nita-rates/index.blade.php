<x-app-layout title="NITA Rates">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d7e3e7;
            --kp-border-dark: #c3d4d9;
            --kp-text: #17313b;
            --kp-muted: #6b7f86;
            --kp-success: #157347;
            --kp-success-soft: #eaf7ef;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
            --kp-shadow: 0 10px 28px rgba(13, 65, 84, 0.08);
            --kp-shadow-hover: 0 14px 34px rgba(13, 65, 84, 0.13);
        }

    .kp-nita-page {
        width: 100%;
        max-width: none;
        padding: 8px 12px 30px;
        color: var(--kp-text);
        font-size: 16px;
    }

    /* ============================================================
       Page Header
    ============================================================ */

    .kp-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px;
        padding: 18px 20px;
        background:
            linear-gradient(
                135deg,
                #ffffff 0%,
                #f7fafb 58%,
                #f1f7f9 100%
            );
        border: 1px solid var(--kp-border);
        border-radius: 15px;
        color: var(--kp-text);
        box-shadow: 0 7px 22px rgba(13, 65, 84, 0.055);
        position: relative;
        overflow: hidden;
    }

    .kp-page-header::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(
            180deg,
            #0d4154 0%,
            #6faabd 100%
        );
    }

    .kp-page-header::after {
        content: "";
        position: absolute;
        right: -80px;
        top: -100px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(13, 65, 84, 0.035);
        pointer-events: none;
    }

    .kp-header-left {
        min-width: 0;
        padding-left: 7px;
        position: relative;
        z-index: 1;
    }

    .kp-breadcrumbs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 650;
    }

    .kp-breadcrumbs a {
        color: var(--kp-primary);
        text-decoration: none;
    }

    .kp-breadcrumbs a:hover {
        text-decoration: underline;
    }

    .kp-breadcrumb-separator {
        color: #9aabb1;
    }

    .kp-eyebrow {
        margin-bottom: 4px;
        color: var(--kp-primary);
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 0.13em;
    }

    .kp-page-title {
        margin: 0;
        color: var(--kp-text);
        font-size: 25px;
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -0.02em;
    }

    .kp-page-description {
        margin: 7px 0 0;
        max-width: 900px;
        color: var(--kp-muted);
        font-size: 14px;
        line-height: 1.55;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
        flex-shrink: 0;
        position: relative;
        z-index: 2;
    }

    /* ============================================================
       Buttons
    ============================================================ */

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 15px;
        border-radius: 10px;
        border: 1px solid transparent;
        text-decoration: none;
        font-size: 15px;
        font-weight: 750;
        cursor: pointer;
        transition:
            transform 0.18s ease,
            box-shadow 0.18s ease,
            background 0.18s ease;
        white-space: nowrap;
    }

    .kp-btn:hover {
        transform: translateY(-1px);
    }

    .kp-btn-primary {
        background: var(--kp-primary);
        color: #ffffff;
        border-color: var(--kp-primary);
        box-shadow: 0 7px 18px rgba(13, 65, 84, 0.18);
    }

    .kp-btn-primary:hover {
        background: var(--kp-primary-dark);
        box-shadow: 0 9px 22px rgba(13, 65, 84, 0.23);
    }

    .kp-btn-secondary {
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        border-color: var(--kp-border);
    }

    .kp-btn-secondary:hover {
        background: #dcecf1;
    }

    .kp-btn-small {
        min-height: 36px;
        padding: 7px 11px;
        font-size: 14px;
        border-radius: 8px;
    }

    .kp-btn-view {
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        border-color: #c9dfe6;
    }

    .kp-btn-edit {
        background: #f4f7f8;
        color: var(--kp-text);
        border-color: var(--kp-border);
    }

    .kp-btn-delete {
        background: var(--kp-danger-soft);
        color: var(--kp-danger);
        border-color: #f2cbc7;
    }

    .kp-btn-view:hover {
        background: #dcecf1;
    }

    .kp-btn-edit:hover {
        background: #e9eff1;
    }

    .kp-btn-delete:hover {
        background: #ffe2de;
    }

    /* ============================================================
       Alerts
    ============================================================ */

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 11px;
        border: 1px solid;
        font-size: 15px;
    }

    .kp-alert-success {
        color: #145c38;
        background: var(--kp-success-soft);
        border-color: #bfe4cc;
    }

    .kp-alert-error {
        color: #8c1d15;
        background: var(--kp-danger-soft);
        border-color: #efc3bf;
    }

    /* ============================================================
       Summary Cards
    ============================================================ */

    .kp-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .kp-summary-card {
        position: relative;
        overflow: hidden;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 14px;
        padding: 16px 17px;
        box-shadow: 0 7px 20px rgba(13, 65, 84, 0.055);
        transition:
            transform 0.18s ease,
            box-shadow 0.18s ease;
    }

    .kp-summary-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--kp-shadow-hover);
    }

    .kp-summary-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 3px;
        background: var(--kp-primary);
    }

    .kp-summary-label {
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .kp-summary-value {
        color: var(--kp-primary);
        font-size: 24px;
        font-weight: 850;
        line-height: 1.15;
    }

    .kp-summary-note {
        margin-top: 4px;
        color: var(--kp-muted);
        font-size: 13px;
    }

    /* ============================================================
       Main Card
    ============================================================ */

    .kp-card {
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 15px;
        box-shadow: var(--kp-shadow);
        overflow: hidden;
    }

    .kp-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 17px;
        border-bottom: 1px solid var(--kp-border);
        background: linear-gradient(
            180deg,
            #ffffff,
            #f9fbfc
        );
    }

    .kp-card-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .kp-card-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        border-radius: 10px;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        border: 1px solid #cfe1e6;
    }

    .kp-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: var(--kp-text);
    }

    .kp-card-subtitle {
        margin: 2px 0 0;
        color: var(--kp-muted);
        font-size: 13px;
    }

    /* ============================================================
       Filters
    ============================================================ */

    .kp-filter-bar {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 180px auto;
        gap: 10px;
        padding: 14px 17px;
        background: #f8fafb;
        border-bottom: 1px solid var(--kp-border);
    }

    .kp-field {
        min-width: 0;
    }

    .kp-label {
        display: block;
        margin-bottom: 6px;
        color: var(--kp-text);
        font-size: 14px;
        font-weight: 750;
    }

    .kp-input,
    .kp-select {
        width: 100%;
        min-height: 42px;
        padding: 9px 11px;
        border: 1px solid var(--kp-border-dark);
        border-radius: 9px;
        background: #fff;
        color: var(--kp-text);
        font-size: 15px;
        outline: none;
        transition:
            border-color 0.18s ease,
            box-shadow 0.18s ease;
    }

    .kp-input:focus,
    .kp-select:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.10);
    }

    .kp-filter-action {
        display: flex;
        align-items: flex-end;
    }

    .kp-filter-action .kp-btn {
        width: 100%;
    }

    /* ============================================================
       Table
    ============================================================ */

    .kp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .kp-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .kp-table th {
        padding: 12px 14px;
        background: #f4f8f9;
        color: #49616a;
        border-bottom: 1px solid var(--kp-border);
        font-size: 12px;
        font-weight: 850;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-align: left;
        white-space: nowrap;
    }

    .kp-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #e7eef0;
        vertical-align: middle;
        font-size: 15px;
    }

    .kp-table tbody tr {
        transition: background 0.18s ease;
    }

    .kp-table tbody tr:hover {
        background: #f8fbfc;
    }

    .kp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .kp-rate-name {
        color: var(--kp-text);
        font-weight: 800;
    }

    .kp-rate-id {
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 12px;
    }

    .kp-amount {
        color: var(--kp-primary);
        font-weight: 850;
        white-space: nowrap;
    }

    .kp-date {
        color: var(--kp-text);
        font-weight: 650;
        white-space: nowrap;
    }

    .kp-muted {
        color: var(--kp-muted);
    }

    /* ============================================================
       Status
    ============================================================ */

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
        color: var(--kp-success);
        background: var(--kp-success-soft);
        border: 1px solid #bfe4cc;
    }

    .kp-status-inactive {
        color: #66747a;
        background: #f0f3f4;
        border: 1px solid #d9e1e4;
    }

    /* ============================================================
       Actions
    ============================================================ */

    .kp-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    /* ============================================================
       Empty State
    ============================================================ */

    .kp-empty {
        padding: 46px 20px;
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
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 22px;
    }

    .kp-empty-title {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 800;
        color: var(--kp-text);
    }

    .kp-empty-text {
        margin: 0;
        color: var(--kp-muted);
        font-size: 14px;
    }

    /* ============================================================
       Pagination
    ============================================================ */

    .kp-pagination {
        padding: 14px 17px;
        border-top: 1px solid var(--kp-border);
        background: #fbfcfd;
    }

    /* ============================================================
       Responsive
    ============================================================ */

    @media (max-width: 1050px) {
        .kp-page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .kp-header-actions {
            justify-content: flex-start;
        }

        .kp-summary-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 760px) {
        .kp-nita-page {
            padding: 6px 8px 24px;
        }

        .kp-page-header {
            padding: 17px;
        }

        .kp-page-title {
            font-size: 22px;
        }

        .kp-filter-bar {
            grid-template-columns: 1fr;
        }

        .kp-filter-action {
            align-items: stretch;
        }

        .kp-header-actions {
            width: 100%;
        }

        .kp-header-actions .kp-btn {
            flex: 1;
        }
    }
</style>

<div class="kp-nita-page">

    {{-- Page Header --}}
    <div class="kp-page-header">
        <div class="kp-header-left">

            <div class="kp-breadcrumbs">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span class="kp-breadcrumb-separator">/</span>
                <span>Payroll</span>
                <span class="kp-breadcrumb-separator">/</span>
                <span>NITA Rates</span>
            </div>

            <div class="kp-eyebrow">
                STATUTORY PAYROLL
            </div>

            <h1 class="kp-page-title">
                NITA Rates
            </h1>

            <p class="kp-page-description">
                Configure and manage the NITA statutory levy by effective period.
                The current NITA levy is a flat <strong>KSh 50 per employee per month</strong>,
                paid by the employer and not deducted from employee salaries.
            </p>

        </div>

        <div class="kp-header-actions">
            <a
                href="{{ route('nita-rates.create') }}"
                class="kp-btn kp-btn-primary"
            >
                <i class="fa-solid fa-plus"></i>
                <span>Add NITA Rate</span>
            </a>
        </div>
    </div>


    {{-- Flash Messages --}}

    @if (session('success'))
        <div class="kp-alert kp-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="kp-alert kp-alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif


    {{-- Summary --}}

    @php
        $activeCount = \App\Models\NitaRate::where('is_active', true)->count();
        $inactiveCount = \App\Models\NitaRate::where('is_active', false)->count();
        $totalCount = $activeCount + $inactiveCount;
    @endphp

    <div class="kp-summary-grid">

        <div class="kp-summary-card">
            <div class="kp-summary-label">
                Total NITA Rates
            </div>

            <div class="kp-summary-value">
                {{ number_format($totalCount) }}
            </div>

            <div class="kp-summary-note">
                Configured rate records
            </div>
        </div>


        <div class="kp-summary-card">
            <div class="kp-summary-label">
                Active Rates
            </div>

            <div class="kp-summary-value">
                {{ number_format($activeCount) }}
            </div>

            <div class="kp-summary-note">
                Available for payroll processing
            </div>
        </div>


        <div class="kp-summary-card">
            <div class="kp-summary-label">
                Historical Rates
            </div>

            <div class="kp-summary-value">
                {{ number_format($inactiveCount) }}
            </div>

            <div class="kp-summary-note">
                Inactive or previous configurations
            </div>
        </div>

    </div>


    {{-- Main Card --}}

    <div class="kp-card">

        <div class="kp-card-header">

            <div class="kp-card-heading">

                <div class="kp-card-icon">
                    <i class="fa-solid fa-landmark"></i>
                </div>

                <div>
                    <h2 class="kp-card-title">
                        NITA Rate Configuration
                    </h2>

                    <p class="kp-card-subtitle">
                        Manage the flat NITA levy and its effective periods.
                    </p>
                </div>

            </div>

        </div>


        {{-- Filters --}}

        <form
            method="GET"
            action="{{ route('nita-rates.index') }}"
            class="kp-filter-bar"
        >

            <div class="kp-field">
                <label
                    for="search"
                    class="kp-label"
                >
                    Search
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="kp-input"
                    placeholder="Search by rate name or notes..."
                >
            </div>


            <div class="kp-field">
                <label
                    for="status"
                    class="kp-label"
                >
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    class="kp-select"
                >
                    <option value="">
                        All statuses
                    </option>

                    <option
                        value="active"
                        @selected(request('status') === 'active')
                    >
                        Active
                    </option>

                    <option
                        value="inactive"
                        @selected(request('status') === 'inactive')
                    >
                        Inactive
                    </option>
                </select>
            </div>


            <div class="kp-filter-action">
                <button
                    type="submit"
                    class="kp-btn kp-btn-secondary"
                >
                    <i class="fa-solid fa-filter"></i>
                    <span>Apply Filters</span>
                </button>
            </div>

        </form>


        @if ($nitaRates->count())

            <div class="kp-table-wrap">

                <table class="kp-table">

                    <thead>
                        <tr>
                            <th>NITA Rate</th>
                            <th>Levy / Employee</th>
                            <th>Effective From</th>
                            <th>Effective To</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($nitaRates as $nitaRate)

                            <tr>

                                <td>
                                    <div class="kp-rate-name">
                                        {{ $nitaRate->name }}
                                    </div>

                                    <div class="kp-rate-id">
                                        Rate #{{ $nitaRate->id }}
                                    </div>
                                </td>


                                <td>
                                    <span class="kp-amount">
                                        KSh
                                        {{ number_format((float) $nitaRate->levy_amount, 2) }}
                                    </span>

                                    <div class="kp-rate-id">
                                        Flat levy per employee / month
                                    </div>
                                </td>


                                <td>
                                    <span class="kp-date">
                                        {{ $nitaRate->effective_from?->format('d M Y') ?? '—' }}
                                    </span>
                                </td>


                                <td>
                                    <span class="kp-date">
                                        {{ $nitaRate->effective_to?->format('d M Y') ?? 'Present' }}
                                    </span>
                                </td>


                                <td>
                                    @if ($nitaRate->isActive())

                                        <span class="kp-status kp-status-active">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Active
                                        </span>

                                    @else

                                        <span class="kp-status kp-status-inactive">
                                            <i class="fa-solid fa-circle-minus"></i>
                                            Inactive
                                        </span>

                                    @endif
                                </td>


                                <td>

                                    <div class="kp-actions">

                                        <a
                                            href="{{ route('nita-rates.show', $nitaRate) }}"
                                            class="kp-btn kp-btn-small kp-btn-view"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                            <span>View</span>
                                        </a>


                                        <a
                                            href="{{ route('nita-rates.edit', $nitaRate) }}"
                                            class="kp-btn kp-btn-small kp-btn-edit"
                                        >
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            <span>Edit</span>
                                        </a>


                                        @if (! $nitaRate->isActive())

                                            <form
                                                method="POST"
                                                action="{{ route('nita-rates.destroy', $nitaRate) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this inactive NITA rate?');"
                                                style="display:inline;"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="kp-btn kp-btn-small kp-btn-delete"
                                                >
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Delete</span>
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


            @if ($nitaRates->hasPages())

                <div class="kp-pagination">
                    {{ $nitaRates->links() }}
                </div>

            @endif

        @else

            <div class="kp-empty">

                <div class="kp-empty-icon">
                    <i class="fa-solid fa-landmark"></i>
                </div>

                <h3 class="kp-empty-title">
                    No NITA rates found
                </h3>

                <p class="kp-empty-text">
                    No NITA rate configurations match your current filters.
                </p>

                <div style="margin-top: 16px;">
                    <a
                        href="{{ route('nita-rates.create') }}"
                        class="kp-btn kp-btn-primary"
                    >
                        <i class="fa-solid fa-plus"></i>
                        <span>Add NITA Rate</span>
                    </a>
                </div>

            </div>

        @endif

    </div>

</div>

</x-app-layout>
