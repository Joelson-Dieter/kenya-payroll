<x-app-layout>
    <style>
        .ea-page {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 16px 24px;
            color: #243943;
            font-size: 16px;
            line-height: 1.5;
            box-sizing: border-box;
        }

        .ea-page *,
        .ea-page *::before,
        .ea-page *::after {
            box-sizing: border-box;
        }

        .ea-page a {
            text-decoration: none;
        }

        .ea-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin: 0 0 18px;
        }

        .ea-title {
            margin: 0;
            color: #0d4154;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.3;
        }

        .ea-subtitle {
            margin: 4px 0 0;
            color: #667780;
            font-size: 16px;
        }

        .ea-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.4;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease;
            white-space: nowrap;
        }

        .ea-btn-primary {
            background: #0d4154;
            color: #fff;
        }

        .ea-btn-primary:hover {
            background: #092f3d;
            color: #fff;
        }

        .ea-btn-secondary {
            background: #fff;
            border-color: #cbd5da;
            color: #243943;
        }

        .ea-btn-secondary:hover {
            background: #f4f7f8;
        }

        .ea-notice {
            padding: 11px 14px;
            margin-bottom: 14px;
            border: 1px solid;
            border-radius: 6px;
            font-size: 16px;
        }

        .ea-notice-success {
            color: #17663a;
            background: #eaf7ee;
            border-color: #b8e2c5;
        }

        .ea-notice-error {
            color: #9f1d18;
            background: #fff1f0;
            border-color: #f2b8b5;
        }

        .ea-notice-info {
            color: #234f68;
            background: #edf5fa;
            border-color: #c7dce8;
        }

        .ea-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .ea-stat {
            min-width: 0;
            padding: 15px 17px;
            background: #fff;
            border: 1px solid #e0e6e8;
            border-radius: 7px;
            border-left: 4px solid #0d4154;
        }

        .ea-stat-label {
            color: #667780;
            font-size: 16px;
            font-weight: 500;
        }

        .ea-stat-value {
            margin-top: 4px;
            color: #0d4154;
            font-size: 27px;
            font-weight: 700;
            line-height: 1.3;
            font-variant-numeric: tabular-nums;
        }

        .ea-panel {
            margin-bottom: 16px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e0e6e8;
            border-radius: 7px;
        }

        .ea-panel-heading {
            padding: 13px 16px;
            border-bottom: 1px solid #edf0f1;
            color: #243943;
            font-size: 16px;
            font-weight: 700;
        }

        .ea-filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 14px 16px;
        }

        .ea-control {
            display: block;
            min-width: 0;
            min-height: 43px;
            padding: 9px 12px;
            border: 1px solid #cbd5da;
            border-radius: 6px;
            background: #fff;
            color: #243943;
            font-family: inherit;
            font-size: 16px;
            line-height: 1.4;
        }

        .ea-control:focus {
            outline: none;
            border-color: #0d4154;
            box-shadow: 0 0 0 2px rgba(13, 65, 84, .12);
        }

        .ea-search {
            flex: 1 1 300px;
            width: 100%;
        }

        .ea-status-filter {
            flex: 0 1 190px;
            width: 100%;
        }

        .ea-table-wrap {
            width: 100%;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .ea-table {
            width: 100%;
            min-width: 1450px;
            border-collapse: collapse;
            text-align: left;
        }

        .ea-table thead th {
            padding: 12px 14px;
            background: #f3f6f7;
            color: #435861;
            border-bottom: 1px solid #dfe6e9;
            font-size: 16px;
            font-weight: 600;
            white-space: nowrap;
        }

        .ea-table tbody td {
            padding: 13px 14px;
            border-bottom: 1px solid #edf0f1;
            vertical-align: middle;
            font-size: 16px;
        }

        .ea-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .ea-table tbody tr:hover {
            background: #fafcfc;
        }

        .ea-employee-name {
            color: #243943;
            font-weight: 600;
        }

        .ea-secondary-text {
            margin-top: 2px;
            color: #667780;
            font-size: 14px;
        }

        .ea-nowrap {
            white-space: nowrap;
        }

        .ea-money {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .ea-status {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .ea-status-active {
            background: #eaf7ee;
            color: #17663a;
        }

        .ea-status-ended {
            background: #f0f1f2;
            color: #5f6b70;
        }

        .ea-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .ea-action-link {
            color: #0d4154;
            font-size: 16px;
            font-weight: 600;
        }

        .ea-action-link:hover {
            color: #176d89;
            text-decoration: underline;
        }

        .ea-empty {
            padding: 38px 18px !important;
            text-align: center;
            color: #667780;
        }

        .ea-empty-title {
            margin-bottom: 5px;
            color: #243943;
            font-size: 17px;
            font-weight: 700;
        }

        .ea-pagination {
            padding: 14px 16px;
            border-top: 1px solid #e0e6e8;
        }

        .ea-pagination nav {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        @media (max-width: 700px) {
            .ea-page {
                padding: 6px 10px 18px;
            }

            .ea-header {
                align-items: flex-start;
            }

            .ea-title {
                font-size: 22px;
            }

            .ea-header .ea-btn {
                width: 100%;
            }

            .ea-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .ea-stat {
                padding: 12px 14px;
            }

            .ea-stat-value {
                font-size: 24px;
            }

            .ea-filter-form {
                align-items: stretch;
                padding: 12px;
            }

            .ea-search,
            .ea-status-filter {
                flex: 1 1 100%;
                width: 100%;
            }

            .ea-filter-form .ea-btn {
                flex: 1;
            }
        }
    </style>

    <div class="ea-page">
        <div class="ea-header">
            <div>
                <h1 class="ea-title">Employee Assignments</h1>
                <p class="ea-subtitle">
                    Manage employee placements, positions, salaries and assignment history.
                </p>
            </div>

            <a href="{{ route('employee-assignments.create') }}"
               class="ea-btn ea-btn-primary">
                <span aria-hidden="true">+</span>
                New Assignment
            </a>
        </div>

        @if (session('success'))
            <div class="ea-notice ea-notice-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="ea-notice ea-notice-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('info'))
            <div class="ea-notice ea-notice-info" role="status">
                {{ session('info') }}
            </div>
        @endif

        <div class="ea-stats">
            <div class="ea-stat">
                <div class="ea-stat-label">Total Assignments</div>
                <div class="ea-stat-value">
                    {{ number_format($stats['total'] ?? 0) }}
                </div>
            </div>

            <div class="ea-stat">
                <div class="ea-stat-label">Active Assignments</div>
                <div class="ea-stat-value">
                    {{ number_format($stats['active'] ?? 0) }}
                </div>
            </div>

            <div class="ea-stat">
                <div class="ea-stat-label">Ended Assignments</div>
                <div class="ea-stat-value">
                    {{ number_format($stats['ended'] ?? 0) }}
                </div>
            </div>
        </div>

        <section class="ea-panel">
            <div class="ea-panel-heading">Search and Filter Assignments</div>

            <form method="GET"
                  action="{{ route('employee-assignments.index') }}"
                  class="ea-filter-form">

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search employee name or number"
                    aria-label="Search employee name or number"
                    class="ea-control ea-search"
                >

                <select
                    name="status"
                    aria-label="Filter by assignment status"
                    class="ea-control ea-status-filter"
                >
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>
                        Active
                    </option>
                    <option value="ended" @selected(request('status') === 'ended')>
                        Ended
                    </option>
                </select>

                <button type="submit" class="ea-btn ea-btn-primary">
                    Search
                </button>

                <a href="{{ route('employee-assignments.index') }}"
                   class="ea-btn ea-btn-secondary">
                    Reset
                </a>
            </form>
        </section>

        <section class="ea-panel">
            <div class="ea-panel-heading">Assignment Records</div>

            <div class="ea-table-wrap">
                <table class="ea-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employee No.</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th style="text-align: right;">Basic Salary (KES)</th>
                            <th>Pay Frequency</th>
                            <th>Effective From</th>
                            <th>Effective To</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($assignments as $assignment)
                            <tr>
                                <td>
                                    <div class="ea-employee-name">
                                        {{ $assignment->employee?->full_name ?? 'Employee unavailable' }}
                                    </div>
                                </td>

                                <td class="ea-nowrap">
                                    {{ $assignment->employee?->employee_number ?? '—' }}
                                </td>

                                <td>
                                    {{ $assignment->department?->name ?? '—' }}
                                </td>

                                <td>
                                    {{ $assignment->position?->title ?? '—' }}
                                </td>

                                <td class="ea-money">
                                    @if ($assignment->basic_salary !== null)
                                        <span class="ea-employee-name">
                                            {{ number_format((float) $assignment->basic_salary, 2) }}
                                        </span>
                                    @else
                                        <span title="No basic salary recorded">—</span>
                                    @endif
                                </td>

                                <td class="ea-nowrap">
                                    {{ $assignment->salary_frequency
                                        ? ucfirst(str_replace('_', ' ', $assignment->salary_frequency))
                                        : 'Not specified' }}
                                </td>

                                <td class="ea-nowrap">
                                    {{ $assignment->effective_from?->format('d M Y') ?? '—' }}
                                </td>

                                <td class="ea-nowrap">
                                    {{ $assignment->effective_to?->format('d M Y') ?? 'Open-ended' }}
                                </td>

                                <td>
                                    <span class="ea-status {{ $assignment->status === 'active' ? 'ea-status-active' : 'ea-status-ended' }}">
                                        {{ $assignment->status_label }}
                                    </span>
                                </td>

                                <td>
                                    <div class="ea-actions">
                                        <a href="{{ route('employee-assignments.show', $assignment) }}"
                                           class="ea-action-link">
                                            View
                                        </a>

                                        @if ($assignment->status === 'active')
                                            <a href="{{ route('employee-assignments.edit', $assignment) }}"
                                               class="ea-action-link">
                                                Edit
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="ea-empty">
                                    <div class="ea-empty-title">
                                        No employee assignments found
                                    </div>

                                    <div>
                                        Try changing your search filters, or create an assignment
                                        for an existing employee.
                                    </div>

                                    <div style="margin-top: 14px;">
                                        <a href="{{ route('employee-assignments.create') }}"
                                           class="ea-btn ea-btn-primary">
                                            Create Assignment
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($assignments->hasPages())
                <div class="ea-pagination">
                    {{ $assignments->withQueryString()->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>