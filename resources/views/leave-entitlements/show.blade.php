<x-app-layout title="Leave Entitlement Details">
    <style>
        :root { --kp-primary:#0d4154; --kp-dark:#092f3d; --kp-accent:#1b718e; --kp-border:#d8e4e8; --kp-text:#17313b; --kp-muted:#6c8189; }
        .le-page { width:100%; max-width:1500px; margin:0 auto; padding:8px 12px 28px; color:var(--kp-text); font-size:16px; }
        .le-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:20px; padding:23px; border-radius:15px; color:#fff; background:linear-gradient(120deg,var(--kp-dark),var(--kp-primary),#1b718e); box-shadow:0 8px 24px #0d41541c; }
        .le-header h1 { margin:0 0 6px; font-size:24px; font-weight:800; }
        .le-header p { margin:0; color:#e0edf1; font-size:14px; }
        .le-actions { display:flex; gap:8px; flex-wrap:wrap; }
        .le-btn { display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:40px; padding:10px 14px; border:1px solid transparent; border-radius:8px; text-decoration:none; font-size:14px; font-weight:750; }
        .le-light { color:var(--kp-primary); background:#fff; }
        .le-primary { color:#fff; background:var(--kp-primary); }
        .le-outline { color:var(--kp-primary); border-color:var(--kp-border); background:#fff; }
        .le-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:13px; margin-bottom:19px; }
        .le-stat { padding:18px; border:1px solid var(--kp-border); border-radius:12px; background:#fff; box-shadow:0 3px 12px #17313b08; }
        .le-stat-negative { --stat-color:#c0394b; }
        .le-stat-positive { --stat-color:#16845b; }
        .le-stat-label { color:var(--kp-muted); font-size:12px; font-weight:800; letter-spacing:.4px; text-transform:uppercase; }
        .le-stat-value { margin-top:9px; color:var(--stat-color,var(--kp-primary)); font-size:26px; font-weight:850; }
        .le-stat-note { margin-top:4px; color:var(--kp-muted); font-size:12px; }
        .le-grid { display:grid; grid-template-columns:minmax(0,1.2fr) minmax(300px,.8fr); gap:18px; }
        .le-panel { overflow:hidden; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 3px 14px #17313b08; }
        .le-panel-head { padding:17px 20px; border-bottom:1px solid var(--kp-border); background:linear-gradient(90deg,#f6fafb,#fff); }
        .le-panel-head h2 { margin:0 0 5px; font-size:17px; font-weight:800; }
        .le-panel-head p { margin:0; color:var(--kp-muted); font-size:13px; }
        .le-panel-body { padding:20px; }
        .le-detail { display:grid; grid-template-columns: minmax(130px,.8fr) minmax(0,1.2fr); gap:12px; padding:13px 0; border-bottom:1px solid #edf2f4; font-size:14px; }
        .le-detail:last-child { border-bottom:0; }
        .le-detail-label { color:var(--kp-muted); }
        .le-detail-value { color:var(--kp-text); font-weight:750; overflow-wrap:anywhere; }
        .le-pill { display:inline-flex; padding:5px 9px; border-radius:20px; color:#14556c; background:#e5f3f8; font-size:12px; font-weight:800; }
        .le-notes { padding:13px; border-radius:8px; background:#f5f9fa; font-size:14px; line-height:1.7; white-space:pre-wrap; overflow-wrap:anywhere; }
        .le-empty { padding:15px; border-radius:9px; color:var(--kp-muted); background:#f5f9fa; font-size:14px; }
        @media(max-width:1050px) { .le-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .le-grid { grid-template-columns:1fr; } }
        @media(max-width:600px) { .le-page { padding:5px 3px 20px; } .le-header { padding:18px; } .le-stats { grid-template-columns:1fr 1fr; gap:9px; } .le-stat { padding:14px; } .le-stat-value { font-size:22px; } .le-panel-body { padding:15px; } .le-detail { grid-template-columns:1fr; gap:5px; } }
    </style>

    @php
        $employee = $entitlement->employee;
        $leaveType = $entitlement->leaveType;
        $employeeName = trim(($employee->first_name ?? '').' '.($employee->middle_name ?? '').' '.($employee->last_name ?? ''));

        $entitled = (float) data_get($balance, 'entitled_days', data_get($balance, 'entitled', data_get($balance, 'entitlement_days', $entitlement->entitled_days)));
        $carry = (float) data_get($balance, 'carry_forward_days', data_get($balance, 'carry_forward', $entitlement->carry_forward_days));
        $adjustment = (float) data_get($balance, 'adjustment_days', data_get($balance, 'adjustments', $entitlement->adjustment_days));
        $used = (float) data_get($balance, 'used_days', data_get($balance, 'used', data_get($balance, 'approved_used_days', 0)));
        $available = (float) data_get($balance, 'total_available_days', data_get($balance, 'available_days', data_get($balance, 'total_entitlement', $entitled + $carry + $adjustment)));
        $remaining = (float) data_get($balance, 'remaining_days', data_get($balance, 'remaining', data_get($balance, 'balance', $available - $used)));
        $canUpdate = auth()->user()?->hasPermission('leave-entitlements.update');
    @endphp

    <div class="le-page">
        <div class="le-header">
            <div>
                <h1>Leave Entitlement Details</h1>
                <p>{{ $employeeName ?: 'Employee unavailable' }} · {{ $leaveType->name ?? 'Leave type unavailable' }} · {{ $entitlement->entitlement_year }}</p>
            </div>
            <div class="le-actions">
                <a href="{{ route('leave.entitlements.index') }}" class="le-btn le-light">← Register</a>
                <a href="{{ route('leave.entitlements.balance', ['employee_id' => $entitlement->employee_id, 'leave_type_id' => $entitlement->leave_type_id, 'year' => $entitlement->entitlement_year]) }}" class="le-btn le-light">View Balance</a>
                @if($canUpdate)
                    <a href="{{ route('leave.entitlements.edit', $entitlement) }}" class="le-btn le-light">Edit Entitlement</a>
                @endif
            </div>
        </div>

        <div class="le-stats">
            <div class="le-stat" style="--stat-color:#0d4154;">
                <div class="le-stat-label">Base entitlement</div>
                <div class="le-stat-value">{{ number_format($entitled, 2) }}</div>
                <div class="le-stat-note">Allocated days</div>
            </div>
            <div class="le-stat" style="--stat-color:#1b718e;">
                <div class="le-stat-label">Total available</div>
                <div class="le-stat-value">{{ number_format($available, 2) }}</div>
                <div class="le-stat-note">Entitlement plus adjustments</div>
            </div>
            <div class="le-stat" style="--stat-color:#b7791f;">
                <div class="le-stat-label">Approved leave used</div>
                <div class="le-stat-value">{{ number_format($used, 2) }}</div>
                <div class="le-stat-note">Approved days deducted</div>
            </div>
            <div class="le-stat" style="--stat-color:{{ $remaining < 0 ? '#c0394b' : '#16845b' }};">
                <div class="le-stat-label">Remaining balance</div>
                <div class="le-stat-value">{{ number_format($remaining, 2) }}</div>
                <div class="le-stat-note">Days remaining for this year</div>
            </div>
        </div>

        <div class="le-grid">
            <section class="le-panel">
                <div class="le-panel-head">
                    <h2>Allocation breakdown</h2>
                    <p>How the employee's leave allocation is recorded.</p>
                </div>
                <div class="le-panel-body">
                    <div class="le-detail"><span class="le-detail-label">Employee</span><span class="le-detail-value">{{ $employeeName ?: 'Employee unavailable' }}</span></div>
                    <div class="le-detail"><span class="le-detail-label">Employee number</span><span class="le-detail-value">{{ $employee->employee_number ?? '—' }}</span></div>
                    <div class="le-detail"><span class="le-detail-label">Leave type</span><span class="le-detail-value">{{ $leaveType->name ?? '—' }} @if($leaveType?->code)<span class="le-pill">{{ $leaveType->code }}</span>@endif</span></div>
                    <div class="le-detail"><span class="le-detail-label">Entitlement year</span><span class="le-detail-value">{{ $entitlement->entitlement_year }}</span></div>
                    <div class="le-detail"><span class="le-detail-label">Base entitlement</span><span class="le-detail-value">{{ number_format($entitled, 2) }} days</span></div>
                    <div class="le-detail"><span class="le-detail-label">Carry-forward</span><span class="le-detail-value">{{ number_format($carry, 2) }} days</span></div>
                    <div class="le-detail"><span class="le-detail-label">Adjustment</span><span class="le-detail-value">{{ number_format($adjustment, 2) }} days</span></div>
                    <div class="le-detail"><span class="le-detail-label">Approved leave used</span><span class="le-detail-value">{{ number_format($used, 2) }} days</span></div>
                    <div class="le-detail"><span class="le-detail-label">Remaining balance</span><span class="le-detail-value">{{ number_format($remaining, 2) }} days</span></div>
                </div>
            </section>

            <section class="le-panel">
                <div class="le-panel-head">
                    <h2>Notes and record</h2>
                    <p>Internal notes and entitlement record information.</p>
                </div>
                <div class="le-panel-body">
                    <div style="margin-bottom:18px;">
                        <div style="margin-bottom:8px;font-size:13px;font-weight:800;color:#607781;">ALLOCATION NOTES</div>
                        @if($entitlement->notes)
                            <div class="le-notes">{{ $entitlement->notes }}</div>
                        @else
                            <div class="le-empty">No notes have been added to this entitlement.</div>
                        @endif
                    </div>
                    <div class="le-detail"><span class="le-detail-label">Record ID</span><span class="le-detail-value">#{{ $entitlement->id }}</span></div>
                    <div class="le-detail"><span class="le-detail-label">Created</span><span class="le-detail-value">{{ $entitlement->created_at?->format('d M Y, H:i') ?? '—' }}</span></div>
                    <div class="le-detail"><span class="le-detail-label">Last updated</span><span class="le-detail-value">{{ $entitlement->updated_at?->format('d M Y, H:i') ?? '—' }}</span></div>
                    <div style="margin-top:20px;">
                        <a href="{{ route('leave.entitlements.balance', ['employee_id' => $entitlement->employee_id, 'leave_type_id' => $entitlement->leave_type_id, 'year' => $entitlement->entitlement_year]) }}" class="le-btn le-primary">Open Full Balance Summary</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>