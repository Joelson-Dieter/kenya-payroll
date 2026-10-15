<x-app-layout title="Leave Balance Summary">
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
        .le-identity { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:13px; margin-bottom:19px; }
        .le-identity-card { padding:17px 19px; border:1px solid var(--kp-border); border-radius:12px; background:#fff; box-shadow:0 3px 12px #17313b08; }
        .le-label { margin-bottom:7px; color:var(--kp-muted); font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.45px; }
        .le-identity-value { color:var(--kp-primary); font-size:16px; font-weight:800; overflow-wrap:anywhere; }
        .le-identity-sub { margin-top:5px; color:var(--kp-muted); font-size:12px; }
        .le-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:13px; margin-bottom:19px; }
        .le-stat { position:relative; overflow:hidden; padding:20px; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 4px 14px #17313b08; }
        .le-stat:after { content:""; position:absolute; top:-24px; right:-20px; width:90px; height:90px; border-radius:50%; background:var(--stat-tint,#eaf3f6); opacity:.8; }
        .le-stat-label,.le-stat-value,.le-stat-note { position:relative; z-index:1; }
        .le-stat-label { color:var(--kp-muted); font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.4px; }
        .le-stat-value { margin-top:10px; color:var(--stat-color,var(--kp-primary)); font-size:29px; font-weight:850; line-height:1.2; }
        .le-stat-note { margin-top:6px; color:var(--kp-muted); font-size:12px; }
        .le-grid { display:grid; grid-template-columns:minmax(0,1.1fr) minmax(300px,.9fr); gap:18px; }
        .le-panel { overflow:hidden; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 3px 14px #17313b08; }
        .le-panel-head { padding:17px 20px; border-bottom:1px solid var(--kp-border); background:linear-gradient(90deg,#f6fafb,#fff); }
        .le-panel-head h2 { margin:0 0 5px; font-size:17px; font-weight:800; }
        .le-panel-head p { margin:0; color:var(--kp-muted); font-size:13px; }
        .le-panel-body { padding:20px; }
        .le-line { display:flex; justify-content:space-between; align-items:center; gap:14px; padding:14px 0; border-bottom:1px solid #edf2f4; font-size:14px; }
        .le-line:last-child { border-bottom:0; }
        .le-line span:first-child { color:var(--kp-muted); }
        .le-line strong { text-align:right; color:var(--kp-text); }
        .le-total { margin-top:14px; padding:16px; border-radius:10px; background:#eaf3f6; }
        .le-total .le-line { padding:7px 0; border:0; }
        .le-total .le-line strong { color:var(--kp-primary); }
        .le-callout { margin-top:15px; padding:14px; border:1px solid #c8e1ea; border-radius:9px; color:#28596b; background:#f0f8fb; font-size:13px; line-height:1.65; }
        .le-empty { padding:14px; border-radius:9px; background:#f5f9fa; color:var(--kp-muted); font-size:13px; line-height:1.6; }
        @media(max-width:1000px) { .le-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .le-grid { grid-template-columns:1fr; } }
        @media(max-width:650px) { .le-page { padding:5px 3px 20px; } .le-header { padding:18px; } .le-identity { grid-template-columns:1fr; } .le-stats { gap:9px; } .le-stat { padding:15px; } .le-stat-value { font-size:24px; } .le-panel-body { padding:15px; } }
    </style>

    @php
        $employeeName = trim(($employee->first_name ?? '').' '.($employee->middle_name ?? '').' '.($employee->last_name ?? ''));

        $entitled = (float) data_get($balance, 'entitled_days', data_get($balance, 'entitled', data_get($balance, 'entitlement_days', 0)));
        $carry = (float) data_get($balance, 'carry_forward_days', data_get($balance, 'carry_forward', 0));
        $adjustment = (float) data_get($balance, 'adjustment_days', data_get($balance, 'adjustments', 0));
        $used = (float) data_get($balance, 'used_days', data_get($balance, 'used', data_get($balance, 'approved_used_days', 0)));
        $available = (float) data_get($balance, 'total_available_days', data_get($balance, 'available_days', data_get($balance, 'total_entitlement', $entitled + $carry + $adjustment)));
        $remaining = (float) data_get($balance, 'remaining_days', data_get($balance, 'remaining', data_get($balance, 'balance', $available - $used)));
    @endphp

    <div class="le-page">
        <div class="le-header">
            <div>
                <h1>Leave Balance Summary</h1>
                <p>Review the selected employee's leave allocation and approved usage.</p>
            </div>
            <div class="le-actions">
                <a href="{{ route('leave.entitlements.index', ['employee_id' => $employee->id, 'leave_type_id' => $leaveType->id, 'year' => request('year', now()->year)]) }}" class="le-btn le-light">← Entitlement Register</a>
                <a href="{{ route('leave.entitlements.create') }}" class="le-btn le-light">＋ Assign Entitlement</a>
            </div>
        </div>

        <div class="le-identity">
            <div class="le-identity-card">
                <div class="le-label">Employee</div>
                <div class="le-identity-value">{{ $employeeName ?: 'Employee unavailable' }}</div>
                <div class="le-identity-sub">Employee number: {{ $employee->employee_number ?? '—' }}</div>
            </div>
            <div class="le-identity-card">
                <div class="le-label">Leave type</div>
                <div class="le-identity-value">{{ $leaveType->name }}</div>
                <div class="le-identity-sub">Code: {{ $leaveType->code }}</div>
            </div>
            <div class="le-identity-card">
                <div class="le-label">Entitlement year</div>
                <div class="le-identity-value">{{ request('year', now()->year) }}</div>
                <div class="le-identity-sub">{{ $leaveType->is_paid ? 'Paid leave type' : 'Unpaid leave type' }}</div>
            </div>
        </div>

        <div class="le-stats">
            <div class="le-stat" style="--stat-color:#0d4154;--stat-tint:#dceef4;">
                <div class="le-stat-label">Base entitlement</div>
                <div class="le-stat-value">{{ number_format($entitled, 2) }}</div>
                <div class="le-stat-note">Allocated days for the year</div>
            </div>
            <div class="le-stat" style="--stat-color:#1b718e;--stat-tint:#e2f3f8;">
                <div class="le-stat-label">Total available</div>
                <div class="le-stat-value">{{ number_format($available, 2) }}</div>
                <div class="le-stat-note">Allocation, carry-forward and adjustments</div>
            </div>
            <div class="le-stat" style="--stat-color:#b7791f;--stat-tint:#fff0d0;">
                <div class="le-stat-label">Approved leave used</div>
                <div class="le-stat-value">{{ number_format($used, 2) }}</div>
                <div class="le-stat-note">Approved leave days counted</div>
            </div>
            <div class="le-stat" style="--stat-color:{{ $remaining < 0 ? '#c0394b' : '#16845b' }};--stat-tint:{{ $remaining < 0 ? '#fde6e9' : '#dff5e9' }};">
                <div class="le-stat-label">Remaining balance</div>
                <div class="le-stat-value">{{ number_format($remaining, 2) }}</div>
                <div class="le-stat-note">Days remaining</div>
            </div>
        </div>

        <div class="le-grid">
            <section class="le-panel">
                <div class="le-panel-head">
                    <h2>Balance calculation</h2>
                    <p>Review each component contributing to the current balance.</p>
                </div>
                <div class="le-panel-body">
                    <div class="le-line"><span>Base entitlement</span><strong>{{ number_format($entitled, 2) }} days</strong></div>
                    <div class="le-line"><span>Carry-forward days</span><strong>{{ number_format($carry, 2) }} days</strong></div>
                    <div class="le-line"><span>Adjustments</span><strong>{{ number_format($adjustment, 2) }} days</strong></div>
                    <div class="le-total">
                        <div class="le-line"><span>Total available</span><strong>{{ number_format($available, 2) }} days</strong></div>
                        <div class="le-line"><span>Less approved leave used</span><strong>− {{ number_format($used, 2) }} days</strong></div>
                        <div class="le-line"><span>Remaining balance</span><strong>{{ number_format($remaining, 2) }} days</strong></div>
                    </div>
                    <div class="le-callout">
                        <strong>Important:</strong> this summary uses the leave balance calculation returned by the application. Confirm that entitlement and approved leave records are correct before making manual adjustments.
                    </div>
                </div>
            </section>

            <section class="le-panel">
                <div class="le-panel-head">
                    <h2>Entitlement record</h2>
                    <p>Open the underlying allocation to review or update it.</p>
                </div>
                <div class="le-panel-body">
                    @if(isset($balance['entitlement']) && $balance['entitlement'])
                        <div class="le-line"><span>Record status</span><strong>Allocation recorded</strong></div>
                        <div class="le-line"><span>Record year</span><strong>{{ $balance['entitlement']->entitlement_year ?? request('year', now()->year) }}</strong></div>
                    @else
                        <div class="le-empty">
                            This summary was calculated for the selected employee, leave type and year. If an entitlement record is missing, assign one from the entitlement register.
                        </div>
                    @endif

                    <div style="display:flex;gap:9px;flex-wrap:wrap;margin-top:18px;">
                        <a href="{{ route('leave.entitlements.index', ['employee_id' => $employee->id, 'leave_type_id' => $leaveType->id, 'year' => request('year', now()->year)]) }}" class="le-btn le-outline">Find Entitlement Record</a>
                        <a href="{{ route('leave.entitlements.create') }}" class="le-btn le-primary">Assign Entitlement</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>