<x-app-layout title="Employee Payroll Adjustments">
    @php
        $totalAdjustments = $totalAdjustments
            ?? (isset($assignments) && method_exists($assignments, 'total')
                ? $assignments->total()
                : (isset($assignments) ? $assignments->count() : 0));

        $activeAdjustments = $activeAdjustments
            ?? (isset($assignments) ? $assignments->where('status', 'active')->count() : 0);

        $inactiveAdjustments = $inactiveAdjustments
            ?? (isset($assignments) ? $assignments->where('status', 'inactive')->count() : 0);

        $recurringAdjustments = $recurringAdjustments
            ?? (isset($assignments) ? $assignments->where('recurring', true)->count() : 0);

        $oneTimeAdjustments = $oneTimeAdjustments
            ?? (isset($assignments) ? $assignments->where('recurring', false)->count() : 0);

        $currentDate = now()->toDateString();

        $currentlyEffective = $currentlyEffective
            ?? (isset($assignments)
                ? $assignments->filter(function ($item) use ($currentDate) {
                    return $item->status === 'active'
                        && $item->effective_from
                        && $item->effective_from->format('Y-m-d') <= $currentDate
                        && (
                            !$item->effective_to
                            || $item->effective_to->format('Y-m-d') >= $currentDate
                        );
                })->count()
                : 0);

        $filters = [
            'search' => request('search', ''),
            'employee_id' => request('employee_id', ''),
            'payroll_adjustment_id' => request('payroll_adjustment_id', ''),
            'status' => request('status', ''),
            'recurring' => request('recurring', ''),
        ];
    @endphp

    <style>
        .epa-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 16px;
            color: #263b42;
            font-size: 16px;
        }

        .epa-page *,
        .epa-page *::before,
        .epa-page *::after {
            box-sizing: border-box;
        }

        .epa-page button,
        .epa-page input,
        .epa-page select {
            font: inherit;
        }

        .epa-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .epa-heading {
            min-width: 0;
        }

        .epa-heading h1 {
            margin: 0;
            color: #0d4154;
            font-size: 23px;
            line-height: 1.3;
            font-weight: 700;
        }

        .epa-heading p {
            margin: 5px 0 0;
            color: #687b82;
            font-size: 14px;
        }

        .epa-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 8px 13px;
            border: 1px solid #0d4154;
            border-radius: 6px;
            background: #0d4154;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .epa-button:hover {
            background: #123947;
            color: #fff;
        }

        .epa-button-secondary {
            border-color: #d3dfe3;
            background: #fff;
            color: #29444d;
        }

        .epa-button-secondary:hover {
            background: #f2f6f7;
            color: #0d4154;
        }

        .epa-stats {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .epa-stat {
            min-width: 0;
            padding: 14px;
            border: 1px solid #e0e8eb;
            border-radius: 7px;
            background: #fff;
        }

        .epa-stat-label {
            display: block;
            margin-bottom: 7px;
            color: #697c83;
            font-size: 13px;
        }

        .epa-stat-value {
            display: block;
            color: #0d4154;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.2;
        }

        .epa-panel {
            overflow: hidden;
            border: 1px solid #e0e8eb;
            border-radius: 7px;
            background: #fff;
        }

        .epa-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px 16px;
            border-bottom: 1px solid #e7edef;
        }

        .epa-panel-heading h2 {
            margin: 0;
            color: #0d4154;
            font-size: 17px;
            font-weight: 700;
        }

        .epa-count {
            color: #657981;
            font-size: 13px;
        }

        .epa-filters {
            display: grid;
            grid-template-columns: minmax(190px, 1.5fr) repeat(4, minmax(145px, 1fr)) auto;
            gap: 10px;
            padding: 14px 16px;
            border-bottom: 1px solid #e7edef;
            background: #fbfcfc;
        }

        .epa-field {
            min-width: 0;
        }

        .epa-field label {
            display: block;
            margin-bottom: 5px;
            color: #465d65;
            font-size: 13px;
            font-weight: 600;
        }

        .epa-control {
            width: 100%;
            min-height: 39px;
            padding: 8px 10px;
            border: 1px solid #cfdcdf;
            border-radius: 5px;
            outline: none;
            background: #fff;
            color: #263b42;
            font-size: 14px;
        }

        .epa-control:focus {
            border-color: #32515c;
            box-shadow: 0 0 0 2px rgba(50, 81, 92, .10);
        }

        .epa-filter-actions {
            display: flex;
            align-items: end;
            gap: 7px;
        }

        .epa-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .epa-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
        }

        .epa-table thead th {
            padding: 12px 13px;
            border-bottom: 1px solid #dfe7ea;
            background: #f4f7f8;
            color: #405861;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .025em;
            white-space: nowrap;
        }

        .epa-table tbody td {
            padding: 12px 13px;
            border-bottom: 1px solid #edf1f2;
            vertical-align: middle;
        }

        .epa-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .epa-table tbody tr:hover {
            background: #fafcfc;
        }

        .epa-primary-text {
            display: block;
            color: #263b42;
            font-weight: 600;
        }

        .epa-secondary-text {
            display: block;
            margin-top: 3px;
            color: #73848a;
            font-size: 12px;
        }

        .epa-status {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .epa-status-active {
            background: #e4f4eb;
            color: #17633c;
        }

        .epa-status-inactive {
            background: #eef1f3;
            color: #586970;
        }

        .epa-status-pending {
            background: #fff3d8;
            color: #805b10;
        }

        .epa-status-other {
            background: #e8eff8;
            color: #315b87;
        }

        .epa-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .epa-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 5px 9px;
            border: 1px solid #d6e1e4;
            border-radius: 5px;
            background: #fff;
            color: #0d4154;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .epa-action:hover {
            border-color: #0d4154;
            background: #f0f5f6;
        }

        .epa-action-danger {
            border-color: #f0d4d4;
            color: #a12c2c;
        }

        .epa-action-danger:hover {
            border-color: #c44b4b;
            background: #fff5f5;
        }

        .epa-inline-form {
            display: inline-flex;
            margin: 0;
        }

        .epa-empty {
            padding: 38px 16px !important;
            color: #697c83;
            text-align: center;
        }

        .epa-empty strong {
            display: block;
            margin-bottom: 5px;
            color: #344e57;
            font-size: 15px;
        }

        .epa-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 13px 16px;
            border-top: 1px solid #e7edef;
        }

        .epa-footer-note {
            color: #718188;
            font-size: 13px;
        }

        .epa-pagination {
            min-width: 0;
        }

        .epa-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .epa-alert {
            margin-bottom: 14px;
            padding: 11px 14px;
            border: 1px solid #cce7d6;
            border-radius: 6px;
            background: #eef8f1;
            color: #1b6339;
            font-size: 14px;
        }

        .epa-alert-error {
            border-color: #f0cccc;
            background: #fff1f1;
            color: #9c2828;
        }

        @media (max-width: 1500px) {
            .epa-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .epa-filters {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .epa-filter-actions {
                align-items: center;
            }
        }

        @media (max-width: 760px) {
            .epa-page {
                padding: 10px;
            }

            .epa-heading h1 {
                font-size: 21px;
            }

            .epa-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .epa-stat {
                padding: 11px;
            }

            .epa-stat-value {
                font-size: 21px;
            }

            .epa-filters {
                grid-template-columns: 1fr;
                padding: 12px;
            }

            .epa-filter-actions {
                align-items: stretch;
            }

            .epa-filter-actions .epa-button {
                flex: 1;
            }

            .epa-panel-heading,
            .epa-footer {
                padding: 12px;
            }
        }
    </style>

    <div class="epa-page">
        <div class="epa-header">
            <div class="epa-heading">
                <h1>Employee Payroll Adjustments</h1>
                <p>Manage employee-specific allowances, deductions and other payroll adjustments.</p>
            </div>

            <a href="{{ route('employee-payroll-adjustments.create') }}" class="epa-button">
                <span aria-hidden="true">+</span>
                Add Employee Adjustment
            </a>
        </div>

        @if (session('success'))
            <div class="epa-alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="epa-alert epa-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="epa-alert epa-alert-error">
                <strong>Please correct the following errors:</strong>
                <ul style="margin:7px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="epa-stats">
            <div class="epa-stat">
                <span class="epa-stat-label">Total adjustments</span>
                <span class="epa-stat-value">{{ number_format($totalAdjustments) }}</span>
            </div>

            <div class="epa-stat">
                <span class="epa-stat-label">Active</span>
                <span class="epa-stat-value">{{ number_format($activeAdjustments) }}</span>
            </div>

            <div class="epa-stat">
                <span class="epa-stat-label">Inactive</span>
                <span class="epa-stat-value">{{ number_format($inactiveAdjustments) }}</span>
            </div>

            <div class="epa-stat">
                <span class="epa-stat-label">Currently effective</span>
                <span class="epa-stat-value">{{ number_format($currentlyEffective) }}</span>
            </div>

            <div class="epa-stat">
                <span class="epa-stat-label">Recurring</span>
                <span class="epa-stat-value">{{ number_format($recurringAdjustments) }}</span>
            </div>

            <div class="epa-stat">
                <span class="epa-stat-label">One-time</span>
                <span class="epa-stat-value">{{ number_format($oneTimeAdjustments) }}</span>
            </div>
        </div>

        <section class="epa-panel">
            <div class="epa-panel-heading">
                <h2>Adjustment register</h2>

                <span class="epa-count">
                    @if (isset($assignments) && method_exists($assignments, 'total'))
                        {{ number_format($assignments->total()) }} record(s)
                    @else
                        {{ isset($assignments) ? number_format($assignments->count()) : '0' }} record(s)
                    @endif
                </span>
            </div>

            <form method="GET" action="{{ route('employee-payroll-adjustments.index') }}" class="epa-filters">
                <div class="epa-field">
                    <label for="epa-search">Search</label>
                    <input
                        type="text"
                        id="epa-search"
                        name="search"
                        class="epa-control"
                        value="{{ $filters['search'] }}"
                        placeholder="Employee or adjustment..."
                    >
                </div>

                <div class="epa-field">
                    <label for="epa-employee">Employee</label>
                    <select id="epa-employee" name="employee_id" class="epa-control">
                        <option value="">All employees</option>
                        @foreach (($employees ?? collect()) as $employee)
                            <option
                                value="{{ $employee->id }}"
                                @selected((string) $filters['employee_id'] === (string) $employee->id)
                            >
                                {{ trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')) }}
                                @if (!empty($employee->employee_number))
                                    ({{ $employee->employee_number }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="epa-field">
                    <label for="epa-adjustment">Adjustment type</label>
                    <select id="epa-adjustment" name="payroll_adjustment_id" class="epa-control">
                        <option value="">All adjustment types</option>
                        @foreach (($payrollAdjustments ?? collect()) as $payrollAdjustment)
                            <option
                                value="{{ $payrollAdjustment->id }}"
                                @selected((string) $filters['payroll_adjustment_id'] === (string) $payrollAdjustment->id)
                            >
                                {{ $payrollAdjustment->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="epa-field">
                    <label for="epa-status">Status</label>
                    <select id="epa-status" name="status" class="epa-control">
                        <option value="">All statuses</option>
                        <option value="active" @selected($filters['status'] === 'active')>Active</option>
                        <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive</option>
                    </select>
                </div>

                <div class="epa-field">
                    <label for="epa-recurring">Payment frequency</label>
                    <select id="epa-recurring" name="recurring" class="epa-control">
                        <option value="">All frequencies</option>
                        <option value="1" @selected((string) $filters['recurring'] === '1')>Recurring</option>
                        <option value="0" @selected((string) $filters['recurring'] === '0')>One-time</option>
                    </select>
                </div>

                <div class="epa-filter-actions">
                    <button type="submit" class="epa-button">Filter</button>

                    <a
                        href="{{ route('employee-payroll-adjustments.index') }}"
                        class="epa-button epa-button-secondary"
                    >
                        Reset
                    </a>
                </div>
            </form>

            <div class="epa-table-wrap">
                <table class="epa-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Adjustment</th>
                            <th>Assignment</th>
                            <th>Amount / Rate</th>
                            <th>Frequency</th>
                            <th>Effective period</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse (($assignments ?? collect()) as $assignment)
                            @php
                                $employeeName = trim(
                                    ($assignment->employee?->first_name ?? '')
                                    . ' '
                                    . ($assignment->employee?->last_name ?? '')
                                );

                                $adjustmentName = $assignment->payrollAdjustment?->name
                                    ?? 'Adjustment #' . $assignment->payroll_adjustment_id;

                                $assignmentDetails = $assignment->employeeAssignment;

                                $assignmentLabel = $assignmentDetails
                                    ? trim(
                                        ($assignmentDetails->position?->name ?? '')
                                        . (
                                            $assignmentDetails->department?->name
                                                ? ' / ' . $assignmentDetails->department->name
                                                : ''
                                        )
                                    )
                                    : 'No assignment linked';

                                $statusValue = strtolower((string) ($assignment->status ?? 'inactive'));

                                $statusClass = match ($statusValue) {
                                    'active' => 'epa-status-active',
                                    'inactive' => 'epa-status-inactive',
                                    'pending', 'draft' => 'epa-status-pending',
                                    default => 'epa-status-other',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <span class="epa-primary-text">
                                        {{ $employeeName !== '' ? $employeeName : 'Employee #' . $assignment->employee_id }}
                                    </span>

                                    @if ($assignment->employee?->employee_number)
                                        <span class="epa-secondary-text">
                                            {{ $assignment->employee->employee_number }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="epa-primary-text">{{ $adjustmentName }}</span>

                                    @if ($assignment->payrollAdjustment?->code)
                                        <span class="epa-secondary-text">
                                            {{ $assignment->payrollAdjustment->code }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="epa-primary-text">
                                        {{ $assignmentLabel !== '' ? $assignmentLabel : 'General assignment' }}
                                    </span>

                                    @if ($assignment->employee_assignment_id)
                                        <span class="epa-secondary-text">
                                            Assignment #{{ $assignment->employee_assignment_id }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($assignment->amount !== null)
                                        <span class="epa-primary-text">
                                            KES {{ number_format((float) $assignment->amount, 2) }}
                                        </span>
                                    @endif

                                    @if ($assignment->rate !== null)
                                        <span class="epa-secondary-text">
                                            Rate: {{ number_format((float) $assignment->rate, 2) }}%
                                        </span>
                                    @endif

                                    @if ($assignment->amount === null && $assignment->rate === null)
                                        <span class="epa-secondary-text">As configured</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $assignment->recurring ? 'Recurring' : 'One-time' }}
                                </td>

                                <td>
                                    <span class="epa-primary-text">
                                        {{ $assignment->effective_from?->format('d M Y') ?? 'Not set' }}
                                    </span>

                                    <span class="epa-secondary-text">
                                        To: {{ $assignment->effective_to?->format('d M Y') ?? 'No end date' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="epa-status {{ $statusClass }}">
                                        {{ str_replace('_', ' ', $statusValue) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="epa-actions">
                                        <a
                                            href="{{ route('employee-payroll-adjustments.show', $assignment) }}"
                                            class="epa-action"
                                            title="View adjustment"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route('employee-payroll-adjustments.edit', $assignment) }}"
                                            class="epa-action"
                                            title="Edit adjustment"
                                        >
                                            Edit
                                        </a>

                                        @if ($statusValue === 'active')
                                            <form
                                                method="POST"
                                                action="{{ route('employee-payroll-adjustments.deactivate', $assignment) }}"
                                                class="epa-inline-form"
                                                onsubmit="return confirm('Deactivate this employee payroll adjustment?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="epa-action epa-action-danger"
                                                    title="Deactivate adjustment"
                                                >
                                                    Deactivate
                                                </button>
                                            </form>
                                        @else
                                            <form
                                                method="POST"
                                                action="{{ route('employee-payroll-adjustments.activate', $assignment) }}"
                                                class="epa-inline-form"
                                                onsubmit="return confirm('Activate this employee payroll adjustment?');"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="epa-action"
                                                    title="Activate adjustment"
                                                >
                                                    Activate
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="epa-empty">
                                    <strong>No employee payroll adjustments found.</strong>
                                    Try changing your filters or create a new employee adjustment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="epa-footer">
                <span class="epa-footer-note">
                    Employee-specific payroll adjustments
                </span>

                @if (isset($assignments) && method_exists($assignments, 'links'))
                    <div class="epa-pagination">
                        {{ $assignments->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>