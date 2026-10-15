<x-app-layout title="Unpaid Leave Payroll Review">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #647983;
        }

        .leave-page { max-width: 1500px; margin: 0 auto; padding: 16px 20px 28px; color: var(--kp-text); font-size: 16px; }
        .leave-hero { display:flex; justify-content:space-between; align-items:center; gap:16px; padding:23px 25px; margin-bottom:18px; border-radius:14px; color:#fff; background:linear-gradient(120deg,#092f3d,#0d4154,#1b718e); box-shadow:0 8px 22px rgba(13,65,84,.13); }
        .leave-hero h1 { margin:0 0 6px; font-size:24px; font-weight:750; }
        .leave-hero p { margin:0; color:#dcecf1; font-size:14px; }
        .leave-card { overflow:hidden; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 4px 15px rgba(19,54,67,.045); }
        .leave-card-heading { padding:16px 20px; border-bottom:1px solid var(--kp-border); background:linear-gradient(100deg,#f4f9fb,#fff); }
        .leave-card-heading h2 { margin:0; font-size:17px; font-weight:750; }
        .leave-muted { color:var(--kp-muted); font-size:13px; }
        .leave-btn { display:inline-flex; align-items:center; justify-content:center; min-height:41px; padding:9px 14px; border:1px solid #d8e4e8; border-radius:8px; background:#fff; color:var(--kp-primary); font-size:14px; font-weight:750; text-decoration:none; }
        .leave-table-wrap { width:100%; overflow-x:auto; }
        .leave-table { width:100%; border-collapse:collapse; font-size:15px; }
        .leave-table th { padding:13px 16px; background:#f3f8fa; color:#49636e; font-size:12px; font-weight:800; text-align:left; text-transform:uppercase; white-space:nowrap; }
        .leave-table td { padding:15px 16px; border-top:1px solid #eaf0f2; vertical-align:middle; }
        .leave-table tbody tr:hover { background:#fbfdfe; }
        .leave-employee { color:var(--kp-primary-dark); font-weight:750; }
        .leave-status { display:inline-flex; padding:5px 10px; border-radius:20px; background:#e3f2fc; color:#145a83; font-size:12px; font-weight:800; }
        .leave-empty { padding:42px 20px; text-align:center; color:var(--kp-muted); }
        .leave-empty strong { display:block; margin-bottom:6px; color:var(--kp-primary); font-size:17px; }
        .leave-pagination { padding:16px 20px; border-top:1px solid #eaf0f2; }
        .leave-alert { margin-bottom:16px; padding:13px 16px; border:1px solid #bce3cb; border-radius:9px; color:#17653c; background:#effaf3; font-size:15px; }
        @media(max-width:650px) { .leave-page{padding:12px 10px 22px}.leave-hero{align-items:flex-start;flex-direction:column;padding:19px}.leave-hero h1{font-size:22px} }
    </style>

    <div class="leave-page">
        @if (session('success'))
            <div class="leave-alert">{{ session('success') }}</div>
        @endif

        <section class="leave-hero">
            <div>
                <h1>Unpaid Leave Payroll Review</h1>
                <p>Review approved unpaid leave and record the payroll assessment.</p>
            </div>
            <a href="{{ route('leave.applications.index') }}" class="leave-btn">← All Applications</a>
        </section>

        <section class="leave-card">
            <div class="leave-card-heading">
                <h2>Applications awaiting review</h2>
                <span class="leave-muted">{{ $applications->total() }} record(s)</span>
            </div>

            @if ($applications->count())
                <div class="leave-table-wrap">
                    <table class="leave-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Leave type</th>
                                <th>Leave dates</th>
                                <th>Days</th>
                                <th>Approved by</th>
                                <th>Payroll status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $application)
                                @php
                                    $employee = $application->employee;
                                    $employeeName = $employee
                                        ? trim(implode(' ', array_filter([
                                            $employee->first_name,
                                            $employee->middle_name,
                                            $employee->last_name,
                                            $employee->other_name,
                                        ])))
                                        : 'Employee unavailable';
                                @endphp
                                <tr>
                                    <td>
                                        <span class="leave-employee">{{ $employeeName }}</span>
                                        <span class="leave-muted" style="display:block;margin-top:4px">
                                            {{ $employee?->employee_number ?? 'ID: ' . $application->employee_id }}
                                        </span>
                                    </td>
                                    <td>{{ $application->leaveType?->name ?? 'Leave type unavailable' }}</td>
                                    <td>
                                        {{ $application->start_date?->format('d M Y') }}
                                        <span class="leave-muted" style="display:block;margin-top:4px">
                                            to {{ $application->end_date?->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td><strong>{{ number_format((float) $application->requested_days, 2) }}</strong></td>
                                    <td>{{ $application->reviewer?->name ?? '—' }}</td>
                                    <td><span class="leave-status">Pending review</span></td>
                                    <td>
                                        <a href="{{ route('leave.applications.show', $application) }}"
                                           style="color:#12617b;font-weight:750;text-decoration:none;white-space:nowrap">
                                            Review application →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="leave-pagination">{{ $applications->links() }}</div>
            @else
                <div class="leave-empty">
                    <strong>No unpaid leave is awaiting payroll review</strong>
                    Approved unpaid leave applications will appear here.
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
