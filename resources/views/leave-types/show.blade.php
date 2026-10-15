<x-app-layout title="Leave Type Details">
    <style>
        .kp-lts{--p:#0d4154;--pd:#092f3d;--soft:#eaf3f6;--border:#dce6ea;--text:#17313b;--muted:#6c818a;color:var(--text);font-size:16px;width:100%;padding:18px 20px 30px}
        .kp-lts *{box-sizing:border-box}
        .kp-lts-head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px}
        .kp-lts-title{font-size:25px;font-weight:800;color:var(--pd);margin:0}.kp-lts-sub{margin:5px 0 0;color:var(--muted);font-size:15px}
        .kp-lts-actions{display:flex;gap:8px;flex-wrap:wrap}
        .kp-lts-btn{display:inline-flex;justify-content:center;align-items:center;padding:10px 15px;border-radius:9px;border:1px solid var(--border);font-weight:700;font-size:14px;text-decoration:none;cursor:pointer}
        .kp-lts-primary{background:var(--p);border-color:var(--p);color:white}.kp-lts-primary:hover{background:var(--pd);color:white}
        .kp-lts-light{background:white;color:var(--p)}.kp-lts-light:hover{background:var(--soft)}
        .kp-lts-hero{padding:23px;background:linear-gradient(120deg,#0d4154,#1b718e);color:white;border-radius:15px;box-shadow:0 8px 22px #0d415426;margin-bottom:18px}
        .kp-lts-hero-top{display:flex;align-items:flex-start;justify-content:space-between;gap:15px;flex-wrap:wrap}
        .kp-lts-name{font-size:24px;font-weight:800;margin:0}.kp-lts-code{font-size:14px;opacity:.85;margin-top:6px}
        .kp-lts-hero-desc{margin:15px 0 0;line-height:1.65;max-width:900px;color:#edf8fb}
        .kp-lts-badge{display:inline-flex;align-items:center;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:800}
        .kp-lts-on{background:#dcfce7;color:#166534}.kp-lts-off{background:#fee2e2;color:#991b1b}
        .kp-lts-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:18px}
        .kp-lts-stat{background:white;border:1px solid var(--border);border-radius:13px;padding:18px;box-shadow:0 5px 18px #0d41540b}
        .kp-lts-stat:nth-child(1){border-top:4px solid #1b718e}.kp-lts-stat:nth-child(2){border-top:4px solid #26966c}.kp-lts-stat:nth-child(3){border-top:4px solid #b7791f}
        .kp-lts-stat-label{font-size:13px;color:var(--muted);font-weight:700}.kp-lts-stat-value{font-size:26px;font-weight:850;color:var(--pd);margin-top:7px}
        .kp-lts-card{background:white;border:1px solid var(--border);border-radius:14px;overflow:hidden;box-shadow:0 5px 18px #0d41540b;margin-bottom:18px}
        .kp-lts-cardhead{padding:16px 20px;background:linear-gradient(115deg,#f0f7f9,#fff);border-bottom:1px solid var(--border)}
        .kp-lts-cardhead h2{font-size:17px;font-weight:800;margin:0}.kp-lts-body{padding:20px}
        .kp-lts-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 22px}
        .kp-lts-detail{padding:14px 0;border-bottom:1px solid #edf1f3}.kp-lts-detail:nth-last-child(-n+2){border-bottom:0}
        .kp-lts-label{display:block;font-size:13px;color:var(--muted);font-weight:700;margin-bottom:6px}
        .kp-lts-value{font-weight:750;color:var(--text);overflow-wrap:anywhere}
        .kp-lts-note{font-size:13px;color:var(--muted);line-height:1.6;margin-top:5px}
        .kp-lts-alert{padding:12px 15px;border-radius:9px;margin-bottom:15px;background:#e9f9ef;border:1px solid #b8e6c8;color:#176536;font-size:14px}
        .kp-lts-alert-error{background:#fff0f0;border-color:#f1c5c5;color:#9d2020}
        @media(max-width:760px){.kp-lts{padding:14px 10px}.kp-lts-stats{grid-template-columns:1fr}.kp-lts-grid{grid-template-columns:1fr}.kp-lts-detail:nth-last-child(-n+2){border-bottom:1px solid #edf1f3}.kp-lts-title{font-size:22px}.kp-lts-body{padding:15px}}
    </style>

    <div class="kp-lts">
        <div class="kp-lts-head">
            <div>
                <h1 class="kp-lts-title">Leave Type Details</h1>
                <p class="kp-lts-sub">Review the leave policy and its current usage.</p>
            </div>
            <div class="kp-lts-actions">
                <a href="{{ route('leave.types.index') }}" class="kp-lts-btn kp-lts-light">← All Leave Types</a>
                @if(auth()->user()->hasPermission('leave-types.update'))
                    <a href="{{ route('leave.types.edit', $leaveType) }}" class="kp-lts-btn kp-lts-primary">Edit Leave Type</a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="kp-lts-alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="kp-lts-alert kp-lts-alert-error">{{ session('error') }}</div>
        @endif

        <section class="kp-lts-hero">
            <div class="kp-lts-hero-top">
                <div>
                    <h2 class="kp-lts-name">{{ $leaveType->name }}</h2>
                    <div class="kp-lts-code">Policy code: {{ $leaveType->code }}</div>
                </div>
                <div>
                    @if($leaveType->is_active)
                        <span class="kp-lts-badge kp-lts-on">Active</span>
                    @else
                        <span class="kp-lts-badge kp-lts-off">Inactive</span>
                    @endif
                </div>
            </div>
            <p class="kp-lts-hero-desc">{{ $leaveType->description ?: 'No description has been provided for this leave type.' }}</p>
        </section>

        <div class="kp-lts-stats">
            <div class="kp-lts-stat">
                <div class="kp-lts-stat-label">Default Entitlement</div>
                <div class="kp-lts-stat-value">
                    {{ $leaveType->default_entitlement_days !== null ? number_format((float)$leaveType->default_entitlement_days, 2) : '—' }}
                    @if($leaveType->default_entitlement_days !== null)<span style="font-size:14px;font-weight:650">days</span>@endif
                </div>
            </div>
            <div class="kp-lts-stat">
                <div class="kp-lts-stat-label">Employee Entitlements</div>
                <div class="kp-lts-stat-value">{{ number_format($leaveType->entitlements_count) }}</div>
            </div>
            <div class="kp-lts-stat">
                <div class="kp-lts-stat-label">Leave Applications</div>
                <div class="kp-lts-stat-value">{{ number_format($leaveType->applications_count) }}</div>
            </div>
        </div>

        <section class="kp-lts-card">
            <div class="kp-lts-cardhead"><h2>Policy Configuration</h2></div>
            <div class="kp-lts-body">
                <div class="kp-lts-grid">
                    <div class="kp-lts-detail">
                        <span class="kp-lts-label">Payment classification</span>
                        <div class="kp-lts-value">
                            @if($leaveType->is_paid)
                                <span class="kp-lts-badge kp-lts-on">Paid leave</span>
                            @else
                                <span class="kp-lts-badge" style="background:#fef3c7;color:#92400e">Unpaid leave</span>
                            @endif
                        </div>
                        <div class="kp-lts-note">This classification does not itself change payroll; payroll review is handled separately.</div>
                    </div>
                    <div class="kp-lts-detail">
                        <span class="kp-lts-label">Supporting documentation</span>
                        <div class="kp-lts-value">{{ $leaveType->requires_documentation ? 'Required' : 'Not required' }}</div>
                    </div>
                    <div class="kp-lts-detail">
                        <span class="kp-lts-label">Carry-forward</span>
                        <div class="kp-lts-value">{{ $leaveType->carry_forward_allowed ? 'Allowed' : 'Not allowed' }}</div>
                    </div>
                    <div class="kp-lts-detail">
                        <span class="kp-lts-label">Maximum carry-forward</span>
                        <div class="kp-lts-value">
                            @if($leaveType->carry_forward_allowed && $leaveType->max_carry_forward_days !== null)
                                {{ number_format((float)$leaveType->max_carry_forward_days, 2) }} days
                            @elseif($leaveType->carry_forward_allowed)
                                No limit configured
                            @else
                                Not applicable
                            @endif
                        </div>
                    </div>
                    <div class="kp-lts-detail">
                        <span class="kp-lts-label">Company</span>
                        <div class="kp-lts-value">
                            @if($leaveType->company)
                                {{ $leaveType->company->name }}
                            @else
                                Global / trial record
                            @endif
                        </div>
                    </div>
                    <div class="kp-lts-detail">
                        <span class="kp-lts-label">Created</span>
                        <div class="kp-lts-value">{{ $leaveType->created_at?->format('d M Y, H:i') ?? '—' }}</div>
                    </div>
                    <div class="kp-lts-detail">
                        <span class="kp-lts-label">Last updated</span>
                        <div class="kp-lts-value">{{ $leaveType->updated_at?->format('d M Y, H:i') ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </section>

        @if(auth()->user()->hasPermission('leave-types.delete'))
            <section class="kp-lts-card">
                <div class="kp-lts-cardhead"><h2>Administrative Action</h2></div>
                <div class="kp-lts-body" style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap">
                    <div>
                        <div style="font-weight:800">Delete this leave type</div>
                        <div class="kp-lts-note">A type that has existing entitlements or applications cannot be deleted. Deactivate it instead.</div>
                    </div>
                    <form method="POST" action="{{ route('leave.types.destroy', $leaveType) }}" onsubmit="return confirm('Are you sure you want to delete this leave type?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="kp-lts-btn" style="background:#fff0f0;color:#a61b1b;border-color:#f1c5c5">Delete Leave Type</button>
                    </form>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
