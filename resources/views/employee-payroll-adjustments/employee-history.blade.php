<x-app-layout title="Employee Adjustment History" pageTitle="Employee Adjustment History">

    <style>
        .kp-employee-adjustment-history {
            width: 100%;
            font-size: 16px;
            color: #24343a;
        }

        .kp-employee-adjustment-history * {
            box-sizing: border-box;
        }

        .kp-history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .kp-history-header h1 {
            margin: 0;
            color: #32515c;
            font-size: 24px;
            font-weight: 700;
        }

        .kp-history-header p {
            margin: 6px 0 0;
            color: #64748b;
        }

        .kp-history-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 7px;
            background: #32515c;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid #32515c;
        }

        .kp-history-btn:hover {
            background: #243f49;
            color: #fff;
        }

        .kp-history-btn-secondary {
            background: #fff;
            color: #32515c;
        }

        .kp-history-btn-secondary:hover {
            background: #f1f5f9;
            color: #32515c;
        }

        .kp-employee-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .kp-summary-card {
            padding: 17px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
        }

        .kp-summary-label {
            display: block;
            margin-bottom: 7px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .kp-summary-value {
            display: block;
            color: #32515c;
            font-size: 17px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .kp-history-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            overflow: hidden;
        }

        .kp-history-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kp-history-panel-header h2 {
            margin: 0;
            color: #32515c;
            font-size: 18px;
            font-weight: 700;
        }

        .kp-history-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .kp-history-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        .kp-history-table th {
            padding: 14px 16px;
            background: #f8fafc;
            color: #475569;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0;
        }

        .kp-history-table td {
            padding: 15px 16px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
            color: #334155;
        }

        .kp-history-table tbody tr:hover {
            background: #f8fafc;
        }

        .kp-adjustment-name {
            color: #32515c;
            font-weight: 700;
        }

        .kp-muted {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 13px;
        }

        .kp-status {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .kp-status-active {
            background: #dcfce7;
            color: #166534;
        }

        .kp-status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .kp-status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .kp-status-default {
            background: #e2e8f0;
            color: #475569;
        }

        .kp-history-action {
            display: inline-flex;
            padding: 7px 12px;
            border: 1px solid #32515c;
            border-radius: 6px;
            color: #32515c;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .kp-history-action:hover {
            background: #32515c;
            color: #fff;
        }

        .kp-history-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .kp-history-empty h3 {
            margin: 0 0 8px;
            color: #32515c;
            font-size: 18px;
        }

        .kp-history-empty p {
            margin: 0;
            color: #64748b;
        }

        .kp-history-pagination {
            padding: 18px 20px;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 900px) {
            .kp-employee-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .kp-employee-summary {
                grid-template-columns: 1fr;
            }

            .kp-history-header h1 {
                font-size: 21px;
            }
        }
    </style>

    @php
        $employeeName = trim(
            ($employee->first_name ?? '') . ' ' .
            ($employee->middle_name ?? '') . ' ' .
            ($employee->last_name ?? '')
        );

        $activeCount = $assignments->getCollection()
            ->filter(fn ($item) => strtolower((string) $item->status) === 'active')
            ->count();
    @endphp

    <div class="kp-employee-adjustment-history">

        {{-- PAGE HEADER --}}
        <div class="kp-history-header">
            <div>
                <h1>Employee Adjustment History</h1>
                <p>
                    View all salary allowances, deductions and other payroll adjustments
                    assigned to this employee.
                </p>
            </div>

            <a href="{{ url('/employees/' . $employee->id) }}"
               class="kp-history-btn kp-history-btn-secondary">
                Back to Employee
            </a>
        </div>

        {{-- EMPLOYEE SUMMARY --}}
        <div class="kp-employee-summary">

            <div class="kp-summary-card">
                <span class="kp-summary-label">Employee Name</span>
                <span class="kp-summary-value">
                    {{ $employeeName ?: 'N/A' }}
                </span>
            </div>

            <div class="kp-summary-card">
                <span class="kp-summary-label">Employee Number</span>
                <span class="kp-summary-value">
                    {{ $employee->employee_number ?? 'N/A' }}
                </span>
            </div>

            <div class="kp-summary-card">
                <span class="kp-summary-label">Department</span>
                <span class="kp-summary-value">
                    {{ $employee->department ?? 'Not assigned' }}
                </span>
            </div>

            <div class="kp-summary-card">
                <span class="kp-summary-label">Basic Salary</span>
                <span class="kp-summary-value">
                    KSh {{ number_format((float) ($employee->basic_salary ?? 0), 2) }}
                </span>
            </div>

        </div>

        {{-- ADJUSTMENT HISTORY --}}
        <div class="kp-history-panel">

            <div class="kp-history-panel-header">
                <h2>Payroll Adjustment Records</h2>

                <span class="kp-muted">
                    {{ $assignments->total() }} record(s) found
                </span>
            </div>

            @if($assignments->count())

                <div class="kp-history-table-wrapper">

                    <table class="kp-history-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Adjustment</th>
                                <th>Category</th>
                                <th>Calculation</th>
                                <th>Employee Value</th>
                                <th>Department / Position</th>
                                <th>Frequency</th>
                                <th>Effective Period</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($assignments as $assignment)

                                @php
                                    $adjustment = $assignment->payrollAdjustment;

                                    $status = strtolower(
                                        (string) ($assignment->status ?? 'unknown')
                                    );

                                    $statusClass = match ($status) {
                                        'active' => 'kp-status-active',
                                        'inactive', 'deactivated', 'cancelled' => 'kp-status-inactive',
                                        'pending' => 'kp-status-pending',
                                        default => 'kp-status-default',
                                    };

                                    $adjustmentType = $adjustment->adjustment_type ?? 'N/A';
                                    $calculationType = $adjustment->calculation_type ?? 'N/A';

                                    $amount = $assignment->amount ?? null;
                                    $rate = $assignment->rate ?? null;

                                    $department = $assignment->employeeAssignment?->department?->name
                                        ?? 'N/A';

                                    $position = $assignment->employeeAssignment?->position?->name
                                        ?? 'N/A';
                                @endphp

                                <tr>

                                    <td>
                                        {{ $assignments->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <span class="kp-adjustment-name">
                                            {{ $adjustment->name ?? 'Adjustment unavailable' }}
                                        </span>

                                        <span class="kp-muted">
                                            Code: {{ $adjustment->code ?? 'N/A' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $adjustmentType)) }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $calculationType)) }}
                                    </td>

                                    <td>
                                        @if($amount !== null && $amount !== '')
                                            KSh {{ number_format((float) $amount, 2) }}
                                        @elseif($rate !== null && $rate !== '')
                                            {{ number_format((float) $rate, 2) }}%
                                        @else
                                            <span class="kp-muted">Master default</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $department }}

                                        <span class="kp-muted">
                                            {{ $position }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ ($assignment->recurring ?? false) ? 'Recurring' : 'One-off' }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $assignment->effective_from
                                                ? \Carbon\Carbon::parse($assignment->effective_from)->format('d M Y')
                                                : 'N/A' }}
                                        </strong>

                                        <span class="kp-muted">
                                            To:
                                            {{ $assignment->effective_to
                                                ? \Carbon\Carbon::parse($assignment->effective_to)->format('d M Y')
                                                : 'Ongoing' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="kp-status {{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ url('/employee-payroll-adjustments/' . $assignment->id) }}"
                                           class="kp-history-action">
                                            View
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="kp-history-pagination">
                    {{ $assignments->links() }}
                </div>

            @else

                <div class="kp-history-empty">
                    <h3>No Payroll Adjustments Found</h3>

                    <p>
                        No payroll adjustments have been assigned to
                        {{ $employeeName ?: 'this employee' }} yet.
                    </p>
                </div>

            @endif

        </div>

    </div>

</x-app-layout>
