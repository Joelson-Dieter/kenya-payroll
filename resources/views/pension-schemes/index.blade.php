<x-app-layout title="Pension Schemes">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-success: #176b48;
            --kp-success-soft: #eaf7f1;
            --kp-warning: #996c00;
            --kp-warning-soft: #fff7df;
            --kp-danger: #a33b3b;
            --kp-danger-soft: #fbeeee;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.08);
        }

    .kp-pension-page {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 16px 18px 28px;
        color: var(--kp-text);
        font-size: 16px;
    }

    .kp-page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
    }

    .kp-header-left {
        min-width: 0;
    }

    .kp-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-bottom: 7px;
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

    .kp-eyebrow {
        margin-bottom: 4px;
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .kp-title {
        margin: 0;
        font-size: 25px;
        line-height: 1.2;
        font-weight: 800;
        color: var(--kp-primary-dark);
    }

    .kp-subtitle {
        margin: 6px 0 0;
        color: var(--kp-muted);
        font-size: 15px;
        line-height: 1.5;
    }

    .kp-header-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-shrink: 0;
    }

    .kp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
        white-space: nowrap;
    }

    .kp-btn-primary {
        background: var(--kp-primary);
        color: #fff;
        box-shadow: 0 5px 14px rgba(13, 65, 84, .16);
    }

    .kp-btn-primary:hover {
        background: var(--kp-primary-dark);
        transform: translateY(-1px);
    }

    .kp-btn-secondary {
        background: #fff;
        color: var(--kp-primary);
        border-color: var(--kp-border);
    }

    .kp-btn-secondary:hover {
        background: var(--kp-primary-soft);
    }

    .kp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 12px 14px;
        border: 1px solid;
        border-radius: 9px;
        font-size: 15px;
    }

    .kp-alert-success {
        color: var(--kp-success);
        background: var(--kp-success-soft);
        border-color: #c8e7d8;
    }

    .kp-alert-danger {
        color: var(--kp-danger);
        background: var(--kp-danger-soft);
        border-color: #efcccc;
    }

    .kp-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .kp-summary-card {
        position: relative;
        overflow: hidden;
        background: var(--kp-white);
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        padding: 15px 16px;
        box-shadow: var(--kp-shadow);
    }

    .kp-summary-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--kp-primary);
    }

    .kp-summary-label {
        margin-bottom: 5px;
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .kp-summary-value {
        color: var(--kp-primary-dark);
        font-size: 23px;
        line-height: 1.2;
        font-weight: 800;
    }

    .kp-filter-card {
        margin-bottom: 16px;
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        box-shadow: var(--kp-shadow);
        overflow: hidden;
    }

    .kp-filter-inner {
        display: flex;
        align-items: flex-end;
        gap: 11px;
        padding: 14px;
    }

    .kp-field {
        min-width: 0;
        flex: 1;
    }

    .kp-field-status {
        max-width: 190px;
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
        min-height: 40px;
        padding: 8px 11px;
        border: 1px solid var(--kp-border);
        border-radius: 7px;
        background: #fff;
        color: var(--kp-text);
        font-size: 15px;
        outline: none;
    }

    .kp-input:focus,
    .kp-select:focus {
        border-color: var(--kp-primary);
        box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
    }

    .kp-filter-actions {
        display: flex;
        gap: 8px;
    }

    .kp-table-card {
        background: #fff;
        border: 1px solid var(--kp-border);
        border-radius: 11px;
        box-shadow: var(--kp-shadow);
        overflow: hidden;
    }

    .kp-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--kp-border);
    }

    .kp-card-heading-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .kp-card-icon {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
    }

    .kp-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: var(--kp-primary-dark);
    }

    .kp-card-meta {
        color: var(--kp-muted);
        font-size: 14px;
    }

    .kp-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .kp-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .kp-table th {
        padding: 11px 13px;
        background: #f7fafb;
        border-bottom: 1px solid var(--kp-border);
        color: var(--kp-muted);
        font-size: 13px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .035em;
        white-space: nowrap;
    }

    .kp-table td {
        padding: 13px;
        border-bottom: 1px solid #edf2f4;
        vertical-align: middle;
        font-size: 15px;
    }

    .kp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .kp-table tbody tr:hover {
        background: #fbfdfe;
    }

    .kp-scheme-name {
        color: var(--kp-primary-dark);
        font-weight: 800;
        text-decoration: none;
    }

    .kp-scheme-name:hover {
        color: var(--kp-primary);
        text-decoration: underline;
    }

    .kp-description {
        max-width: 270px;
        margin-top: 3px;
        color: var(--kp-muted);
        font-size: 13px;
        line-height: 1.4;
    }

    .kp-type {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 999px;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 13px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .kp-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
    }

    .kp-status-active {
        background: var(--kp-success-soft);
        color: var(--kp-success);
    }

    .kp-status-inactive {
        background: var(--kp-danger-soft);
        color: var(--kp-danger);
    }

    .kp-rate {
        font-weight: 800;
        color: var(--kp-text);
    }

    .kp-rate small {
        color: var(--kp-muted);
        font-weight: 600;
    }

    .kp-enrollment-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 30px;
        padding: 0 8px;
        border-radius: 7px;
        background: #f1f5f6;
        color: var(--kp-primary-dark);
        font-weight: 800;
    }

    .kp-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
    }

    .kp-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--kp-border);
        border-radius: 7px;
        background: #fff;
        color: var(--kp-primary);
        text-decoration: none;
        cursor: pointer;
        transition: .15s ease;
    }

    .kp-action:hover {
        background: var(--kp-primary-soft);
        border-color: #bfd2d8;
    }

    .kp-action-danger {
        color: var(--kp-danger);
    }

    .kp-action-danger:hover {
        background: var(--kp-danger-soft);
        border-color: #e6bebe;
    }

    .kp-action-success {
        color: var(--kp-success);
    }

    .kp-action-success:hover {
        background: var(--kp-success-soft);
        border-color: #b9ddca;
    }

    .kp-empty {
        padding: 48px 20px;
        text-align: center;
    }

    .kp-empty-icon {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 11px;
        border-radius: 12px;
        background: var(--kp-primary-soft);
        color: var(--kp-primary);
        font-size: 21px;
    }

    .kp-empty h3 {
        margin: 0 0 5px;
        color: var(--kp-primary-dark);
        font-size: 18px;
    }

    .kp-empty p {
        margin: 0 0 15px;
        color: var(--kp-muted);
        font-size: 15px;
    }

    .kp-pagination {
        padding: 13px 16px;
        border-top: 1px solid var(--kp-border);
    }

    @media (max-width: 1050px) {
        .kp-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kp-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .kp-header-actions {
            width: 100%;
        }
    }

    @media (max-width: 700px) {
        .kp-pension-page {
            padding: 12px 10px 22px;
        }

        .kp-summary-grid {
            grid-template-columns: 1fr;
        }

        .kp-filter-inner {
            flex-direction: column;
            align-items: stretch;
        }

        .kp-field-status {
            max-width: none;
        }

        .kp-filter-actions {
            width: 100%;
        }

        .kp-filter-actions .kp-btn {
            flex: 1;
        }
    }
</style>

<div class="kp-pension-page">

    <div class="kp-page-header">
        <div class="kp-header-left">
            <div class="kp-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <span>Pension</span>
                <span>/</span>
                <strong>Pension Schemes</strong>
            </div>

            <div class="kp-eyebrow">Retirement Benefits</div>

            <h1 class="kp-title">Pension Schemes</h1>

            <p class="kp-subtitle">
                Configure pension and provident fund schemes used for employee retirement contributions.
            </p>
        </div>

        <div class="kp-header-actions">
            <a href="{{ route('employee-pension-enrollments.index') }}"
               class="kp-btn kp-btn-secondary">
                <i class="fa-solid fa-users"></i>
                Employee Enrollments
            </a>

            <a href="{{ route('pension-schemes.create') }}"
               class="kp-btn kp-btn-primary">
                <i class="fa-solid fa-plus"></i>
                Add Pension Scheme
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="kp-alert kp-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="kp-alert kp-alert-danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @php
        $schemeCollection = $pensionSchemes instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator
            ? $pensionSchemes->getCollection()
            : collect($pensionSchemes);

        $totalSchemes = $pensionSchemes instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator
            ? $pensionSchemes->total()
            : $schemeCollection->count();

        $activeSchemes = $schemeCollection->where('is_active', true)->count();

        $inactiveSchemes = $schemeCollection->where('is_active', false)->count();

        $totalEnrollments = $schemeCollection->sum(function ($scheme) {
            return (int) ($scheme->employee_enrollments_count ?? 0);
        });
    @endphp

    <div class="kp-summary-grid">
        <div class="kp-summary-card">
            <div class="kp-summary-label">Total Schemes</div>
            <div class="kp-summary-value">{{ number_format($totalSchemes) }}</div>
        </div>

        <div class="kp-summary-card">
            <div class="kp-summary-label">Active Schemes</div>
            <div class="kp-summary-value">{{ number_format($activeSchemes) }}</div>
        </div>

        <div class="kp-summary-card">
            <div class="kp-summary-label">Inactive Schemes</div>
            <div class="kp-summary-value">{{ number_format($inactiveSchemes) }}</div>
        </div>

        <div class="kp-summary-card">
            <div class="kp-summary-label">Employee Enrollments</div>
            <div class="kp-summary-value">{{ number_format($totalEnrollments) }}</div>
        </div>
    </div>

    <div class="kp-filter-card">
        <form method="GET" action="{{ route('pension-schemes.index') }}">
            <div class="kp-filter-inner">

                <div class="kp-field">
                    <label for="search" class="kp-label">Search</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        class="kp-input"
                        placeholder="Search scheme name, provider or registration number..."
                    >
                </div>

                <div class="kp-field kp-field-status">
                    <label for="status" class="kp-label">Status</label>
                    <select id="status" name="status" class="kp-select">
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
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('pension-schemes.index') }}"
                           class="kp-btn kp-btn-secondary">
                            Clear
                        </a>
                    @endif
                </div>

            </div>
        </form>
    </div>

    <div class="kp-table-card">

        <div class="kp-card-heading">
            <div class="kp-card-heading-left">
                <div class="kp-card-icon">
                    <i class="fa-solid fa-piggy-bank"></i>
                </div>

                <div>
                    <h2 class="kp-card-title">Configured Pension Schemes</h2>
                    <div class="kp-card-meta">
                        Pension and provident contribution configurations
                    </div>
                </div>
            </div>

            <div class="kp-card-meta">
                {{ number_format($totalSchemes) }} scheme{{ $totalSchemes == 1 ? '' : 's' }}
            </div>
        </div>

        @if($pensionSchemes->count())

            <div class="kp-table-wrapper">
                <table class="kp-table">
                    <thead>
                        <tr>
                            <th>Scheme</th>
                            <th>Type</th>
                            <th>Employee Contribution</th>
                            <th>Employer Contribution</th>
                            <th>Tax Limit</th>
                            <th>Employees</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pensionSchemes as $scheme)
                            <tr>

                                <td>
                                    <a href="{{ route('pension-schemes.show', $scheme) }}"
                                       class="kp-scheme-name">
                                        {{ $scheme->name }}
                                    </a>

                                    @if($scheme->provider_name)
                                        <div class="kp-description">
                                            Provider: {{ $scheme->provider_name }}
                                        </div>
                                    @elseif($scheme->description)
                                        <div class="kp-description">
                                            {{ \Illuminate\Support\Str::limit($scheme->description, 90) }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="kp-type">
                                        {{ ucfirst($scheme->scheme_type) }}
                                    </span>
                                </td>

                                <td>
                                    @if($scheme->employee_contribution_type === 'percentage')
                                        <span class="kp-rate">
                                            {{ number_format((float) $scheme->employee_contribution_rate, 2) }}%
                                        </span>
                                        <br>
                                        <small>of pensionable salary</small>
                                    @else
                                        <span class="kp-rate">
                                            KSh {{ number_format((float) $scheme->employee_fixed_amount, 2) }}
                                        </span>
                                        <br>
                                        <small>fixed monthly</small>
                                    @endif
                                </td>

                                <td>
                                    @if($scheme->employer_contribution_type === 'percentage')
                                        <span class="kp-rate">
                                            {{ number_format((float) $scheme->employer_contribution_rate, 2) }}%
                                        </span>
                                        <br>
                                        <small>of pensionable salary</small>
                                    @else
                                        <span class="kp-rate">
                                            KSh {{ number_format((float) $scheme->employer_fixed_amount, 2) }}
                                        </span>
                                        <br>
                                        <small>fixed monthly</small>
                                    @endif
                                </td>

                                <td>
                                    @if($scheme->tax_deductible_monthly_limit !== null)
                                        <span class="kp-rate">
                                            KSh {{ number_format((float) $scheme->tax_deductible_monthly_limit, 2) }}
                                        </span>
                                        <br>
                                        <small>monthly</small>
                                    @else
                                        <span style="color:var(--kp-muted);">
                                            No limit
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="kp-enrollment-count">
                                        {{ number_format((int) ($scheme->employee_enrollments_count ?? 0)) }}
                                    </span>
                                </td>

                                <td>
                                    @if($scheme->is_active)
                                        <span class="kp-status kp-status-active">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="kp-status kp-status-inactive">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="kp-actions">

                                        <a href="{{ route('pension-schemes.show', $scheme) }}"
                                           class="kp-action"
                                           title="View scheme">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('pension-schemes.edit', $scheme) }}"
                                           class="kp-action"
                                           title="Edit scheme">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        @if($scheme->is_active)
                                            <form method="POST"
                                                  action="{{ route('pension-schemes.deactivate', $scheme) }}"
                                                  onsubmit="return confirm('Deactivate this pension scheme? Existing payroll records will remain unchanged.');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="kp-action kp-action-danger"
                                                        title="Deactivate scheme">
                                                    <i class="fa-solid fa-toggle-off"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('pension-schemes.activate', $scheme) }}"
                                                  onsubmit="return confirm('Activate this pension scheme?');">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="kp-action kp-action-success"
                                                        title="Activate scheme">
                                                    <i class="fa-solid fa-toggle-on"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if(($scheme->employee_enrollments_count ?? 0) == 0 &&
                                            ($scheme->contributions_count ?? 0) == 0)
                                            <form method="POST"
                                                  action="{{ route('pension-schemes.destroy', $scheme) }}"
                                                  onsubmit="return confirm('Delete this pension scheme permanently? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="kp-action kp-action-danger"
                                                        title="Delete scheme">
                                                    <i class="fa-solid fa-trash"></i>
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

            @if(method_exists($pensionSchemes, 'links'))
                <div class="kp-pagination">
                    {{ $pensionSchemes->withQueryString()->links() }}
                </div>
            @endif

        @else

            <div class="kp-empty">
                <div class="kp-empty-icon">
                    <i class="fa-solid fa-piggy-bank"></i>
                </div>

                <h3>No pension schemes found</h3>

                @if(request()->hasAny(['search', 'status']))
                    <p>
                        No schemes match the current search or filter criteria.
                    </p>

                    <a href="{{ route('pension-schemes.index') }}"
                       class="kp-btn kp-btn-secondary">
                        Clear Filters
                    </a>
                @else
                    <p>
                        Create your first pension or provident fund scheme to begin
                        enrolling employees.
                    </p>

                    <a href="{{ route('pension-schemes.create') }}"
                       class="kp-btn kp-btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Add Pension Scheme
                    </a>
                @endif
            </div>

        @endif

    </div>
</div>

</x-app-layout>
