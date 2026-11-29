<x-app-layout title="Adjustment Employee History" pageTitle="Adjustment Employee History">

    <style>
        .kp-adjustment-history {
            width: 100%;
            color: #263b42;
            font-size: 16px;
        }

        .kp-adjustment-history * {
            box-sizing: border-box;
        }

        .kp-ah-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .kp-ah-header h1 {
            margin: 0;
            color: #32515c;
            font-size: 24px;
            font-weight: 700;
        }

        .kp-ah-header p {
            margin: 6px 0 0;
            color: #64748b;
        }

        .kp-ah-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: 1px solid #32515c;
            border-radius: 7px;
            background: #32515c;
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .kp-ah-btn:hover {
            background: #243f49;
            color: white;
        }

        .kp-ah-btn-light {
            background: white;
            color: #32515c;
        }

        .kp-ah-btn-light:hover {
            background: #f1f5f9;
            color: #32515c;
        }

        .kp-ah-summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .kp-ah-card {
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: white;
        }

        .kp-ah-label {
            display: block;
            margin-bottom: 7px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .kp-ah-value {
            display: block;
            color: #32515c;
            font-size: 19px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .kp-ah-panel {
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: white;
        }

        .kp-ah-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kp-ah-panel-header h2 {
            margin: 0;
            color: #32515c;
            font-size: 18px;
            font-weight: 700;
        }

        .kp-ah-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-ah-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        .kp-ah-table th {
            padding: 14px 16px;
            background: #f8fafc;
            color: #475569;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0;
        }

        .kp-ah-table td {
            padding: 15px 16px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        .kp-ah-table tbody tr:hover {
            background: #f8fafc;
        }

        .kp-ah-employee {
            color: #32515c;
            font-weight: 700;
        }

        .kp-ah-muted {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 13px;
        }

        .kp-ah-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .kp-ah-active {
            background: #dcfce7;
            color: #166534;
        }

        .kp-ah-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .kp-ah-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .kp-ah-default {
            background: #e2e8f0;
            color: #475569;
        }

        .kp-ah-action {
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

        .kp-ah-action:hover {
            background: #32515c;
            color: white;
        }

        .kp-ah-empty {
            padding: 55px 20px;
            text-align: center;
            color: #64748b;
        }

        .kp-ah-empty h3 {
            margin: 0 0 8px;
            color: #32515c;
            font-size: 18px;
        }

        .kp-ah-pagination {
            padding: 18px 20px;
            border-top: 1px solid #e2e8f0;
        }

        @media(max-width: 900px) {
            .kp-ah-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 520px) {
            .kp-ah-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $adjustmentType = $payrollAdjustment->adjustment_type ?? 'N/A';
        $calculationType = $payrollAdjustment->calculation_type ?? 'N/A';

        $activeCount = $assignments->getCollection()
            ->filter(fn($item) => strtolower((string) $item->status) === 'active')
            ->count();

        $totalAssigned = $assignments->total();
    @endphp

    <div class="kp-adjustment-history">

        {{-- HEADER --}}
        <div class="kp-ah-header">
            <div>
                <h1>Employee Assignment History</h1>
                <p>
                    View employees assigned to this payroll adjustment.
                </p>
            </div>

            <a href="{{ route('payroll-adjustments.index') }}"
               class="kp-ah-btn kp-ah-btn-light">
                Back to Adjustments
            </a>
        </div>

        {{-- ADJUSTMENT SUMMARY --}}
        <div class="kp-ah-summary">

            <div class="kp-ah-card">
                <span class="kp-ah-label">Adjustment Name</span>
                <span class="kp-ah-value">
                    {{ $payrollAdjustment->name }}
                </span>
            </div>

            <div class="kp-ah-card">
                <span class="kp-ah-label">Adjustment Code</span>
                <span class="kp-ah-value">
                    {{ $payrollAdjustment->code }}
                </span>
            </div>

            <div class="kp-ah-card">
                <span class="kp-ah-label">Adjustment Type</span>
                <span class="kp-ah-value">
                    {{ ucfirst(str_replace('_', ' ', $adjustmentType)) }}
                </span>
            </div>

            <div class="kp-ah-card">
                <span class="kp-ah-label">Calculation Method</span>
                <span class="kp-ah-value">
                    {{ ucfirst(str_replace('_', ' ', $calculationType)) }}
                </span>
            </div>

            <div class="kp-ah-card">
                <span class="kp-ah-label">Master Default</span>
                <span class="kp-ah-value">
                    @if($calculationType === 'percentage')
                        {{ number_format((float) $payrollAdjustment->default_value, 2) }}%
                    @else
                        KSh {{ number_format((float) $payrollAdjustment->default_value, 2) }}
                    @endif
                </span>
            </div>

            <div class="kp-ah-card">
                <span class="kp-ah-label">Minimum Value</span>
                <span class="kp-ah-value">
                    {{ $payrollAdjustment->minimum_value !== null
                        ? 'KSh ' . number_format((float) $payrollAdjustment->minimum_value, 2)
                        : 'Not set' }}
                </span>
            </div>

            <div class="kp-ah-card">
                <span class="kp-ah-label">Maximum Value</span>
                <span class="kp-ah-value">
                    {{ $payrollAdjustment->maximum_value !== null
                        ? 'KSh ' . number_format((float) $payrollAdjustment->maximum_value, 2)
                        : 'Not set' }}
                </span>
            </div>

            <div class="kp-ah-card">
                <span class="kp-ah-label">Total Assignments</span>
                <span class="kp-ah-value">
                    {{ number_format($totalAssigned) }}
                </span>
            </div>

        </div>

        {{-- EMPLOYEE LIST --}}
        <div class="kp-ah-panel">

            <div class="kp-ah-panel-header">
                <h2>Assigned Employees</h2>

                <span class="kp-ah-muted">
                    {{ $assignments->firstItem() ?? 0 }}
                    -
                    {{ $assignments->lastItem() ?? 0 }}
                    of {{ $totalAssigned }}
                </span>
            </div>

            @if($assignments->count())

                <div class="kp-ah-table-wrap">

                    <table class="kp-ah-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Employee Value</th>
                                <th>Frequency</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($assignments as $assignment)

                                @php
                                    $employee = $assignment->employee;

                                    $employeeName = $employee
                                        ? trim(
                                            ($employee->first_name ?? '') . ' ' .
                                            ($employee->middle_name ?? '') . ' ' .
                                            ($employee->last_name ?? '')
                                        )
                                        : 'Employee unavailable';

                                    $status = strtolower(
                                        (string) ($assignment->status ?? 'unknown')
                                    );

                                    $badgeClass = match($status) {
                                        'active' => 'kp-ah-active',
                                        'inactive', 'deactivated', 'cancelled' => 'kp-ah-inactive',
                                        'pending' => 'kp-ah-pending',
                                        default => 'kp-ah-default',
                                    };

                                    $amount = $assignment->amount ?? null;
                                    $rate = $assignment->rate ?? null;

                                    $department = $assignment->employeeAssignment?->department?->name
                                        ?? $employee?->department
                                        ?? 'N/A';

                                    $position = $assignment->employeeAssignment?->position?->name
                                        ?? $employee?->job_title
                                        ?? 'N/A';
                                @endphp

                                <tr>

                                    <td>
                                        {{ $assignments->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <span class="kp-ah-employee">
                                            {{ $employeeName }}
                                        </span>

                                        <span class="kp-ah-muted">
                                            {{ $employee->employee_number ?? 'N/A' }}
                                        </span>
                                    </td>

                                    <td>{{ $department }}</td>

                                    <td>{{ $position }}</td>

                                    <td>
                                        @if($amount !== null && $amount !== '')
                                            KSh {{ number_format((float) $amount, 2) }}
                                        @elseif($rate !== null && $rate !== '')
                                            {{ number_format((float) $rate, 2) }}%
                                        @else
                                            Master default
                                        @endif
                                    </td>

                                    <td>
                                        {{ ($assignment->recurring ?? false) ? 'Recurring' : 'One-off' }}
                                    </td>

                                    <td>
                                        {{ $assignment->effective_from
                                            ? \Carbon\Carbon::parse($assignment->effective_from)->format('d M Y')
                                            : 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $assignment->effective_to
                                            ? \Carbon\Carbon::parse($assignment->effective_to)->format('d M Y')
                                            : 'Ongoing' }}
                                    </td>

                                    <td>
                                        <span class="kp-ah-badge {{ $badgeClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ url('/employee-payroll-adjustments/' . $assignment->id) }}"
                                           class="kp-ah-action">
                                            View
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="kp-ah-pagination">
                    {{ $assignments->links() }}
                </div>

            @else

                <div class="kp-ah-empty">
                    <h3>No Employees Assigned</h3>
                    <p>
                        No employees have been assigned to this payroll adjustment yet.
                    </p>
                </div>

            @endif

        </div>

    </div>

</x-app-layout>
