<x-app-layout title="Leave Applications">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #647983;
        }

        .leave-page {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 16px 20px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .leave-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 23px 25px;
            color: #fff;
            background: linear-gradient(120deg, var(--kp-primary-dark), var(--kp-primary), #1b718e);
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(13, 65, 84, .14);
            margin-bottom: 18px;
        }

        .leave-hero h1 {
            margin: 0 0 6px;
            font-size: 25px;
            font-weight: 750;
            line-height: 1.3;
        }

        .leave-hero p {
            margin: 0;
            color: #dcecf1;
            font-size: 15px;
        }

        .leave-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .leave-btn-primary {
            background: #fff;
            color: var(--kp-primary-dark);
        }

        .leave-btn-primary:hover {
            background: #eaf3f6;
        }

        .leave-btn-outline {
            background: #fff;
            color: var(--kp-primary);
            border-color: var(--kp-border);
        }

        .leave-btn-outline:hover {
            background: var(--kp-primary-soft);
        }

        .leave-card {
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(19, 54, 67, .045);
            overflow: hidden;
            margin-bottom: 17px;
        }

        .leave-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 17px 20px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(100deg, #f4f9fb, #fff);
        }

        .leave-card-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 750;
        }

        .leave-card-body {
            padding: 19px 20px;
        }

        .leave-filters {
            display: grid;
            grid-template-columns: repeat(4, minmax(150px, 1fr)) auto;
            align-items: end;
            gap: 13px;
        }

        .leave-field label {
            display: block;
            margin-bottom: 7px;
            color: #344f5a;
            font-size: 14px;
            font-weight: 700;
        }

        .leave-field input,
        .leave-field select,
        .leave-field textarea {
            width: 100%;
            min-height: 43px;
            padding: 9px 11px;
            border: 1px solid #cbdbe1;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            font-size: 15px;
            outline: none;
        }

        .leave-field input:focus,
        .leave-field select:focus,
        .leave-field textarea:focus {
            border-color: var(--kp-accent);
            box-shadow: 0 0 0 3px rgba(27, 113, 142, .10);
        }

        .leave-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .leave-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        .leave-table th {
            padding: 13px 16px;
            background: #f3f8fa;
            color: #49636e;
            font-size: 12px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .045em;
            white-space: nowrap;
        }

        .leave-table td {
            padding: 15px 16px;
            border-top: 1px solid #eaf0f2;
            vertical-align: middle;
        }

        .leave-table tbody tr:hover {
            background: #fbfdfe;
        }

        .leave-employee {
            font-weight: 750;
            color: var(--kp-primary-dark);
        }

        .leave-subtext {
            display: block;
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .leave-status {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            text-transform: capitalize;
        }

        .status-pending {
            color: #8a5700;
            background: #fff3d7;
        }

        .status-approved {
            color: #17653c;
            background: #e1f5e9;
        }

        .status-rejected {
            color: #a52b36;
            background: #fde8ea;
        }

        .status-cancelled {
            color: #52636b;
            background: #eaf0f2;
        }

        .status-review {
            color: #145a83;
            background: #e3f2fc;
        }

        .leave-action-link {
            color: #12617b;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
        }

        .leave-action-link:hover {
            text-decoration: underline;
        }

        .leave-alert {
            margin-bottom: 16px;
            padding: 13px 16px;
            border: 1px solid #bce3cb;
            border-radius: 9px;
            color: #17653c;
            background: #effaf3;
            font-size: 15px;
        }

        .leave-empty {
            padding: 42px 20px;
            text-align: center;
            color: var(--kp-muted);
        }

        .leave-empty strong {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-primary);
            font-size: 17px;
        }

        .leave-pagination {
            padding: 16px 20px;
            border-top: 1px solid #eaf0f2;
        }

        .leave-footer-note {
            color: var(--kp-muted);
            font-size: 13px;
        }

        @media (max-width: 1050px) {
            .leave-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .leave-page {
                padding: 12px 10px 22px;
            }

            .leave-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 19px;
            }

            .leave-hero h1 {
                font-size: 22px;
            }

            .leave-filters {
                grid-template-columns: 1fr;
            }

            .leave-card-body {
                padding: 14px;
            }
        }
    </style>

    <div class="leave-page">
        @if (session('success'))
            <div class="leave-alert">
                {{ session('success') }}
            </div>
        @endif

        <section class="leave-hero">
            <div>
                <h1>Leave Applications</h1>
                <p>Submit, track, and review employee leave requests.</p>
            </div>

            @if (auth()->user()->hasPermission('leave-applications.create'))
                <a href="{{ route('leave.applications.create') }}"
                   class="leave-btn leave-btn-primary">
                    <span aria-hidden="true">＋</span>
                    New Application
                </a>
            @endif
        </section>

        <section class="leave-card">
            <div class="leave-card-heading">
                <h2>Filter applications</h2>
                <span class="leave-footer-note">Refine the register below</span>
            </div>

            <div class="leave-card-body">
                <form method="GET"
                      action="{{ route('leave.applications.index') }}"
                      class="leave-filters">
                    <div class="leave-field">
                        <label for="status">Application status</label>
                        <select name="status" id="status">
                            <option value="">All statuses</option>
                            @foreach (['pending', 'approved', 'rejected', 'cancelled'] as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="leave-field">
                        <label for="year">Leave year</label>
                        <input type="number"
                               id="year"
                               name="year"
                               min="2000"
                               max="2200"
                               value="{{ request('year') }}"
                               placeholder="{{ now()->year }}">
                    </div>

                    <div class="leave-field">
                        <label for="employee_id">Employee ID</label>
                        <input type="number"
                               id="employee_id"
                               name="employee_id"
                               min="1"
                               value="{{ request('employee_id') }}"
                               placeholder="Employee record ID">
                    </div>

                    <div class="leave-field">
                        <label for="leave_type_id">Leave type ID</label>
                        <input type="number"
                               id="leave_type_id"
                               name="leave_type_id"
                               min="1"
                               value="{{ request('leave_type_id') }}"
                               placeholder="Leave type record ID">
                    </div>

                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <button type="submit" class="leave-btn"
                                style="background:#0d4154;color:#fff">
                            Apply Filters
                        </button>
                        <a href="{{ route('leave.applications.index') }}"
                           class="leave-btn leave-btn-outline">
                            Reset
                        </a>
                    </div>

                    @if (request('payroll_review') === 'pending')
                        <input type="hidden" name="payroll_review" value="pending">
                    @endif
                </form>
            </div>
        </section>

        <section class="leave-card">
            <div class="leave-card-heading">
                <div>
                    <h2>Application register</h2>
                    <span class="leave-footer-note">
                        {{ $applications->total() }} application(s) found
                    </span>
                </div>

                @if (auth()->user()->hasPermission('leave-applications.payroll-review.view'))
                    <a href="{{ route('leave.applications.payroll-review.index') }}"
                       class="leave-btn leave-btn-outline">
                        Payroll Review
                    </a>
                @endif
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
                                <th>Classification</th>
                                <th>Status</th>
                                <th>Payroll review</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td>
                                        <span class="leave-employee">
                                            {{ $application->employee?->first_name }}
                                            {{ $application->employee?->middle_name }}
                                            {{ $application->employee?->last_name }}
                                        </span>
                                        <span class="leave-subtext">
                                            ID: {{ $application->employee_id }}
                                            @if ($application->creator)
                                                · Submitted by {{ $application->creator->name }}
                                            @endif
                                        </span>
                                    </td>

                                    <td>
                                        <strong>{{ $application->leaveType?->name ?? 'Leave type unavailable' }}</strong>
                                        <span class="leave-subtext">
                                            {{ $application->leaveType?->code }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $application->start_date?->format('d M Y') }}
                                        <span class="leave-subtext">
                                            to {{ $application->end_date?->format('d M Y') }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong>{{ number_format((float) $application->requested_days, 2) }}</strong>
                                    </td>

                                    <td>
                                        @if ($application->is_unpaid)
                                            <span class="leave-status status-review">Unpaid</span>
                                        @else
                                            <span class="leave-status status-approved">Paid</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="leave-status status-{{ $application->status }}">
                                            {{ ucfirst($application->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($application->payroll_review_status === 'pending')
                                            <span class="leave-status status-pending">Pending</span>
                                        @elseif ($application->payroll_review_status === 'reviewed')
                                            <span class="leave-status status-approved">Reviewed</span>
                                        @else
                                            <span class="leave-footer-note">Not required</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a class="leave-action-link"
                                           href="{{ route('leave.applications.show', $application) }}">
                                            View details →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="leave-pagination">
                    {{ $applications->links() }}
                </div>
            @else
                <div class="leave-empty">
                    <strong>No leave applications found</strong>
                    Try changing your filters or create a new application.
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
