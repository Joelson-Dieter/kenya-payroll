<x-app-layout title="Leave Application Details">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #647983;
        }

        .leave-page {
            max-width: 1450px;
            margin: 0 auto;
            padding: 16px 20px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .leave-hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 23px 25px;
            margin-bottom: 18px;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(120deg, #092f3d, #0d4154, #1b718e);
            box-shadow: 0 8px 22px rgba(13,65,84,.13);
        }

        .leave-hero h1 { margin: 0 0 6px; font-size: 24px; font-weight: 750; }
        .leave-hero p { margin: 0; color: #dcecf1; font-size: 14px; }

        .leave-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 41px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-light { background: #fff; color: var(--kp-primary); }
        .btn-outline { background: #fff; color: var(--kp-primary); border-color: var(--kp-border); }
        .btn-primary { background: var(--kp-primary); color: #fff; }
        .btn-danger { background: #b42332; color: #fff; }
        .btn-success { background: #197044; color: #fff; }

        .leave-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(300px, .85fr);
            gap: 17px;
            align-items: start;
        }

        .leave-card {
            margin-bottom: 17px;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(19,54,67,.045);
        }

        .leave-card-heading {
            padding: 16px 19px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(100deg, #f4f9fb, #fff);
        }

        .leave-card-heading h2 { margin: 0; font-size: 17px; font-weight: 750; }
        .leave-card-body { padding: 19px; }

        .leave-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 18px;
        }

        .detail-label {
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .detail-value {
            color: var(--kp-text);
            font-size: 15px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .detail-full { grid-column: 1 / -1; }

        .leave-status {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .status-pending { color: #8a5700; background: #fff3d7; }
        .status-approved { color: #17653c; background: #e1f5e9; }
        .status-rejected { color: #a52b36; background: #fde8ea; }
        .status-cancelled { color: #52636b; background: #eaf0f2; }
        .status-review { color: #145a83; background: #e3f2fc; }

        .leave-alert {
            margin-bottom: 17px;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.6;
        }

        .alert-success { border: 1px solid #bce3cb; color: #17653c; background: #effaf3; }
        .alert-warning { border: 1px solid #f0d79d; color: #805300; background: #fff8e8; }

        .leave-field { margin-bottom: 15px; }
        .leave-field label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 750;
            color: #344f5a;
        }

        .leave-field textarea {
            width: 100%;
            min-height: 90px;
            padding: 10px 12px;
            border: 1px solid #cbdbe1;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
        }

        .leave-actions { display: flex; flex-wrap: wrap; gap: 9px; }
        .leave-muted { color: var(--kp-muted); font-size: 13px; }
        .leave-divider { border: 0; border-top: 1px solid #eaf0f2; margin: 17px 0; }

        @media(max-width: 850px) {
            .leave-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 600px) {
            .leave-page { padding: 12px 10px 22px; }
            .leave-hero { align-items: flex-start; flex-direction: column; padding: 19px; }
            .leave-details { grid-template-columns: 1fr; }
            .detail-full { grid-column: auto; }
        }
    </style>

    @php
        $employee = $leaveApplication->employee;
        $leaveType = $leaveApplication->leaveType;
        $employeeName = $employee
            ? trim(implode(' ', array_filter([
                $employee->first_name,
                $employee->middle_name,
                $employee->last_name,
                $employee->other_name,
            ])))
            : 'Employee unavailable';
    @endphp

    <div class="leave-page">
        @if (session('success'))
            <div class="leave-alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($leaveApplication->is_unpaid && $leaveApplication->status === 'approved')
            <div class="leave-alert alert-warning">
                <strong>Unpaid leave:</strong>
                approval does not automatically deduct salary. Check the payroll review status below and apply any appropriate payroll treatment through your established payroll process.
            </div>
        @endif

        <section class="leave-hero">
            <div>
                <h1>Leave Application Details</h1>
                <p>
                    Application #{{ $leaveApplication->id }}
                    · Submitted {{ $leaveApplication->created_at?->format('d M Y, H:i') }}
                </p>
            </div>

            <a href="{{ route('leave.applications.index') }}" class="leave-btn btn-light">
                ← Back to Applications
            </a>
        </section>

        <div class="leave-grid">
            <div>
                <section class="leave-card">
                    <div class="leave-card-heading">
                        <h2>Request information</h2>
                    </div>

                    <div class="leave-card-body">
                        <div class="leave-details">
                            <div>
                                <div class="detail-label">Employee</div>
                                <div class="detail-value">{{ $employeeName }}</div>
                                <div class="leave-muted">
                                    Employee number: {{ $employee?->employee_number ?? '—' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Application status</div>
                                <div>
                                    <span class="leave-status status-{{ $leaveApplication->status }}">
                                        {{ ucfirst($leaveApplication->status) }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Leave type</div>
                                <div class="detail-value">
                                    {{ $leaveType?->name ?? 'Leave type unavailable' }}
                                </div>
                                <div class="leave-muted">{{ $leaveType?->code ?? '' }}</div>
                            </div>

                            <div>
                                <div class="detail-label">Leave classification</div>
                                <div class="detail-value">
                                    {{ $leaveApplication->is_unpaid ? 'Unpaid leave' : 'Paid leave' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Start date</div>
                                <div class="detail-value">
                                    {{ $leaveApplication->start_date?->format('l, d F Y') ?? '—' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">End date</div>
                                <div class="detail-value">
                                    {{ $leaveApplication->end_date?->format('l, d F Y') ?? '—' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Requested days</div>
                                <div class="detail-value">
                                    {{ number_format((float) $leaveApplication->requested_days, 2) }} days
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">Submitted by</div>
                                <div class="detail-value">
                                    {{ $leaveApplication->creator?->name ?? '—' }}
                                </div>
                            </div>

                            <div class="detail-full">
                                <div class="detail-label">Reason for leave</div>
                                <div class="detail-value" style="font-weight:400;white-space:pre-line">{{ $leaveApplication->reason }}</div>
                            </div>

                            @if ($leaveApplication->handover_notes)
                                <div class="detail-full">
                                    <div class="detail-label">Handover notes</div>
                                    <div class="detail-value" style="font-weight:400;white-space:pre-line">{{ $leaveApplication->handover_notes }}</div>
                                </div>
                            @endif

                            @if ($leaveApplication->attachment_path)
                                <div class="detail-full">
                                    <div class="detail-label">Supporting document</div>
                                    <div class="detail-value">Attachment uploaded</div>
                                    <div class="leave-muted">
                                        A supporting document is stored with this application. Secure download access can be added through a permission-checked route.
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                <section class="leave-card">
                    <div class="leave-card-heading">
                        <h2>Review history</h2>
                    </div>
                    <div class="leave-card-body">
                        <div class="leave-details">
                            <div>
                                <div class="detail-label">Reviewed by</div>
                                <div class="detail-value">{{ $leaveApplication->reviewer?->name ?? 'Not yet reviewed' }}</div>
                            </div>

                            <div>
                                <div class="detail-label">Review date</div>
                                <div class="detail-value">
                                    {{ $leaveApplication->reviewed_at?->format('d M Y, H:i') ?? '—' }}
                                </div>
                            </div>

                            <div class="detail-full">
                                <div class="detail-label">Review notes</div>
                                <div class="detail-value" style="font-weight:400;white-space:pre-line">
                                    {{ $leaveApplication->review_notes ?: 'No review notes recorded.' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside>
                <section class="leave-card">
                    <div class="leave-card-heading">
                        <h2>Application actions</h2>
                    </div>

                    <div class="leave-card-body">
                        @if ($leaveApplication->isPending() && auth()->user()->hasPermission('leave-applications.update'))
                            <a href="{{ route('leave.applications.edit', $leaveApplication) }}"
                               class="leave-btn btn-outline"
                               style="width:100%;margin-bottom:10px">
                                Edit Application
                            </a>
                        @endif

                        @if ($leaveApplication->isPending() && auth()->user()->hasPermission('leave-applications.approve'))
                            <form method="POST" action="{{ route('leave.applications.approve', $leaveApplication) }}">
                                @csrf
                                <div class="leave-field">
                                    <label for="approve_notes">Approval notes (optional)</label>
                                    <textarea id="approve_notes" name="review_notes" maxlength="5000"
                                              placeholder="Add any approval conditions or notes..."></textarea>
                                </div>
                                <button type="submit" class="leave-btn btn-success" style="width:100%"
                                        onclick="return confirm('Approve this leave application?')">
                                    Approve Leave
                                </button>
                            </form>
                            <hr class="leave-divider">
                        @endif

                        @if ($leaveApplication->isPending() && auth()->user()->hasPermission('leave-applications.reject'))
                            <form method="POST" action="{{ route('leave.applications.reject', $leaveApplication) }}">
                                @csrf
                                <div class="leave-field">
                                    <label for="reject_notes">Reason for rejection <span style="color:#b42332">*</span></label>
                                    <textarea id="reject_notes" name="review_notes" maxlength="5000"
                                              required placeholder="Explain why the application is being rejected..."></textarea>
                                </div>
                                <button type="submit" class="leave-btn btn-danger" style="width:100%"
                                        onclick="return confirm('Reject this leave application?')">
                                    Reject Application
                                </button>
                            </form>
                            <hr class="leave-divider">
                        @endif

                        @if (in_array($leaveApplication->status, ['pending', 'approved'], true)
                            && auth()->user()->hasPermission('leave-applications.cancel'))
                            <form method="POST" action="{{ route('leave.applications.cancel', $leaveApplication) }}">
                                @csrf
                                <div class="leave-field">
                                    <label for="cancel_notes">Cancellation notes (optional)</label>
                                    <textarea id="cancel_notes" name="review_notes" maxlength="5000"
                                              placeholder="Reason for cancellation..."></textarea>
                                </div>
                                <button type="submit" class="leave-btn btn-outline" style="width:100%"
                                        onclick="return confirm('Cancel this leave application? Check any related payroll separately.')">
                                    Cancel Application
                                </button>
                            </form>
                        @endif

                        @if (!$leaveApplication->isPending()
                            && !($leaveApplication->status === 'approved'
                                && $leaveApplication->is_unpaid
                                && $leaveApplication->payroll_review_status === 'pending'))
                            <p class="leave-muted" style="margin:0">
                                No further application actions are available for this status.
                            </p>
                        @endif
                    </div>
                </section>

                @if ($leaveApplication->is_unpaid && $leaveApplication->status === 'approved')
                    <section class="leave-card">
                        <div class="leave-card-heading">
                            <h2>Payroll review</h2>
                        </div>
                        <div class="leave-card-body">
                            <div class="detail-label">Review status</div>
                            <p>
                                @if ($leaveApplication->payroll_review_status === 'pending')
                                    <span class="leave-status status-review">Pending review</span>
                                @elseif ($leaveApplication->payroll_review_status === 'reviewed')
                                    <span class="leave-status status-approved">Reviewed</span>
                                @else
                                    <span class="leave-status status-pending">Not required</span>
                                @endif
                            </p>

                            @if ($leaveApplication->payroll_review_status === 'reviewed')
                                <div class="detail-label">Reviewed by</div>
                                <div class="detail-value">{{ $leaveApplication->payrollReviewer?->name ?? '—' }}</div>
                                <div class="detail-label" style="margin-top:12px">Review date</div>
                                <div class="detail-value">{{ $leaveApplication->payroll_reviewed_at?->format('d M Y, H:i') ?? '—' }}</div>
                                <div class="detail-label" style="margin-top:12px">Payroll notes</div>
                                <div class="detail-value" style="font-weight:400;white-space:pre-line">{{ $leaveApplication->payroll_review_notes ?: '—' }}</div>
                            @elseif ($leaveApplication->payroll_review_status === 'pending'
                                && auth()->user()->hasPermission('leave-applications.payroll-review'))
                                <form method="POST"
                                      action="{{ route('leave.applications.payroll-review', $leaveApplication) }}"
                                      style="margin-top:14px">
                                    @csrf
                                    <div class="leave-field">
                                        <label for="payroll_review_notes">Payroll review notes <span style="color:#b42332">*</span></label>
                                        <textarea id="payroll_review_notes"
                                                  name="payroll_review_notes"
                                                  required maxlength="5000"
                                                  placeholder="Record the payroll impact assessment or next steps..."></textarea>
                                    </div>
                                    <button type="submit" class="leave-btn btn-primary" style="width:100%">
                                        Record Payroll Review
                                    </button>
                                </form>
                            @else
                                <p class="leave-muted">
                                    This approved unpaid leave is awaiting review by an authorised payroll user.
                                </p>
                            @endif

                            <p class="leave-muted" style="margin-bottom:0">
                                Recording a review does not itself calculate or apply a salary deduction.
                            </p>
                        </div>
                    </section>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
