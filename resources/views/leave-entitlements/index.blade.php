<x-app-layout title="Employee Leave Entitlements">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #6c8189;
            --kp-success: #16845b;
            --kp-warning: #b7791f;
            --kp-danger: #c0394b;
        }

        .le-page { width: 100%; max-width: 1600px; margin: 0 auto; padding: 8px 12px 28px; color: var(--kp-text); font-size: 16px; }
        .le-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:22px; padding:24px; color:#fff; border-radius:15px; background:linear-gradient(120deg,var(--kp-primary-dark),var(--kp-primary),#1b718e); box-shadow:0 8px 24px rgba(13,65,84,.15); }
        .le-header h1 { margin:0 0 7px; font-size:25px; font-weight:800; letter-spacing:-.4px; }
        .le-header p { margin:0; color:#e0edf1; font-size:15px; }
        .le-header-icon { width:48px; height:48px; display:grid; place-items:center; border:1px solid #ffffff40; border-radius:13px; background:#ffffff18; font-size:24px; }
        .le-actions { display:flex; gap:9px; flex-wrap:wrap; }
        .le-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:10px 15px; border:1px solid transparent; border-radius:9px; font-size:14px; font-weight:700; text-decoration:none; cursor:pointer; transition:.18s ease; }
        .le-btn:hover { transform:translateY(-1px); }
        .le-btn-light { color:var(--kp-primary); background:#fff; }
        .le-btn-primary { color:#fff; background:var(--kp-primary); }
        .le-btn-outline { color:var(--kp-primary); border-color:var(--kp-border); background:#fff; }
        .le-btn-danger { color:var(--kp-danger); border-color:#f1c8cf; background:#fff; }
        .le-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:15px; margin-bottom:20px; }
        .le-stat { position:relative; overflow:hidden; padding:18px 20px; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 3px 12px #17313b08; }
        .le-stat:after { content:""; position:absolute; right:-20px; top:-25px; width:85px; height:85px; border-radius:50%; background:var(--stat-tint,#eaf3f6); opacity:.8; }
        .le-stat-label { position:relative; z-index:1; color:var(--kp-muted); font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; }
        .le-stat-value { position:relative; z-index:1; margin-top:8px; font-size:28px; font-weight:800; line-height:1.2; color:var(--stat-color,var(--kp-primary)); }
        .le-stat-note { margin-top:5px; color:var(--kp-muted); font-size:13px; }
        .le-panel { margin-bottom:18px; overflow:hidden; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 3px 12px #17313b07; }
        .le-panel-head { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:17px 20px; border-bottom:1px solid var(--kp-border); background:linear-gradient(90deg,#f8fbfc,#fff); }
        .le-panel-head h2 { margin:0; font-size:17px; font-weight:800; }
        .le-panel-head p { margin:4px 0 0; color:var(--kp-muted); font-size:13px; }
        .le-panel-body { padding:20px; }
        .le-filters { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:13px; align-items:end; }
        .le-field { min-width:0; }
        .le-field label { display:block; margin-bottom:7px; color:#344e58; font-size:13px; font-weight:700; }
        .le-input, .le-select, .le-textarea { width:100%; min-height:43px; padding:10px 12px; border:1px solid #cedde2; border-radius:8px; background:#fff; color:var(--kp-text); font-size:14px; outline:none; }
        .le-input:focus, .le-select:focus, .le-textarea:focus { border-color:var(--kp-accent); box-shadow:0 0 0 3px #1b718e18; }
        .le-filter-actions { display:flex; gap:8px; flex-wrap:wrap; }
        .le-table-wrap { width:100%; overflow-x:auto; }
        .le-table { width:100%; border-collapse:collapse; white-space:nowrap; }
        .le-table th { padding:13px 15px; background:#f4f8fa; color:#607781; text-align:left; font-size:12px; text-transform:uppercase; letter-spacing:.45px; }
        .le-table td { padding:14px 15px; border-top:1px solid #eaf0f2; font-size:14px; vertical-align:middle; }
        .le-table tbody tr:hover { background:#f9fcfd; }
        .le-person { display:flex; flex-direction:column; gap:4px; }
        .le-person strong { color:var(--kp-primary-dark); font-weight:750; }
        .le-sub { color:var(--kp-muted); font-size:12px; }
        .le-pill { display:inline-flex; align-items:center; padding:5px 9px; border-radius:20px; font-size:12px; font-weight:750; }
        .le-pill-blue { color:#14556c; background:#e5f3f8; }
        .le-pill-green { color:#176747; background:#e3f6ed; }
        .le-pill-amber { color:#875b15; background:#fff2d8; }
        .le-row-actions { display:flex; align-items:center; gap:7px; }
        .le-mini-btn { display:inline-flex; align-items:center; justify-content:center; padding:7px 10px; border:1px solid var(--kp-border); border-radius:7px; color:var(--kp-primary); background:#fff; font-size:12px; font-weight:750; text-decoration:none; }
        .le-empty { padding:42px 20px; text-align:center; color:var(--kp-muted); }
        .le-empty-icon { margin-bottom:10px; font-size:34px; }
        .le-empty h3 { margin:0 0 7px; color:var(--kp-primary); font-size:17px; }
        .le-empty p { margin:0 auto 15px; max-width:460px; font-size:14px; }
        .le-pagination { padding:15px 20px; border-top:1px solid var(--kp-border); }
        .le-alert { margin-bottom:16px; padding:13px 16px; border:1px solid; border-radius:9px; font-size:14px; }
        .le-alert-success { color:#176747; border-color:#b9e8d0; background:#eaf8f1; }
        .le-alert-error { color:#9b2637; border-color:#f0c5cc; background:#fff0f2; }
        @media(max-width:1000px) { .le-filters { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:650px) { .le-page { padding:5px 3px 20px; } .le-header { padding:19px; } .le-header h1 { font-size:22px; } .le-stats { grid-template-columns:1fr; gap:10px; } .le-filters { grid-template-columns:1fr; } .le-panel-body { padding:15px; } }
    </style>

    @php
        $user = auth()->user();
        $canCreate = $user && $user->hasPermission('leave-entitlements.create');
        $canUpdate = $user && $user->hasPermission('leave-entitlements.update');
        $currentRows = $entitlements->getCollection();
        $totalEntitled = $currentRows->sum(fn ($item) => (float) $item->entitled_days);
        $totalCarryForward = $currentRows->sum(fn ($item) => (float) $item->carry_forward_days);
    @endphp

    <div class="le-page">
        <div class="le-header">
            <div style="display:flex;align-items:center;gap:15px;">
                <div class="le-header-icon">📅</div>
                <div>
                    <h1>Employee Leave Entitlements</h1>
                    <p>Manage annual leave allocations, carry-forward days and adjustments.</p>
                </div>
            </div>
            <div class="le-actions">
                @if($canCreate)
                    <a href="{{ route('leave.entitlements.create') }}" class="le-btn le-btn-light">＋ Assign Entitlement</a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="le-alert le-alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="le-alert le-alert-error">{{ session('error') }}</div>
        @endif

        <div class="le-stats">
            <div class="le-stat" style="--stat-color:#0d4154;--stat-tint:#dceef4;">
                <div class="le-stat-label">Entitlement Records</div>
                <div class="le-stat-value">{{ number_format($entitlements->total()) }}</div>
                <div class="le-stat-note">Records matching your current filters</div>
            </div>
            <div class="le-stat" style="--stat-color:#16845b;--stat-tint:#dff5e9;">
                <div class="le-stat-label">Allocated Days</div>
                <div class="le-stat-value">{{ number_format($totalEntitled, 2) }}</div>
                <div class="le-stat-note">Across the records on this page</div>
            </div>
            <div class="le-stat" style="--stat-color:#b7791f;--stat-tint:#fff0d0;">
                <div class="le-stat-label">Carry-Forward Days</div>
                <div class="le-stat-value">{{ number_format($totalCarryForward, 2) }}</div>
                <div class="le-stat-note">Carried days on this page</div>
            </div>
        </div>

        <section class="le-panel">
            <div class="le-panel-head">
                <div>
                    <h2>Filter entitlements</h2>
                    <p>Find allocations by employee, leave type or entitlement year.</p>
                </div>
            </div>
            <div class="le-panel-body">
                <form method="GET" action="{{ route('leave.entitlements.index') }}" class="le-filters">
                    <div class="le-field">
                        <label for="employee_id">Employee</label>
                        <select class="le-select" id="employee_id" name="employee_id">
                            <option value="">All employees</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(request('employee_id') == $employee->id)>
                                    {{ trim($employee->first_name.' '.($employee->middle_name ?? '').' '.($employee->last_name ?? '')) }}
                                    @if($employee->employee_number) — {{ $employee->employee_number }} @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="le-field">
                        <label for="leave_type_id">Leave type</label>
                        <select class="le-select" id="leave_type_id" name="leave_type_id">
                            <option value="">All leave types</option>
                            @foreach($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->id }}" @selected(request('leave_type_id') == $leaveType->id)>
                                    {{ $leaveType->name }} ({{ $leaveType->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="le-field">
                        <label for="year">Entitlement year</label>
                        <input class="le-input" type="number" id="year" name="year" min="2000" max="2200" value="{{ request('year') }}" placeholder="{{ now()->year }}">
                    </div>
                    <div class="le-filter-actions">
                        <button type="submit" class="le-btn le-btn-primary">Apply Filters</button>
                        <a href="{{ route('leave.entitlements.index') }}" class="le-btn le-btn-outline">Reset</a>
                    </div>
                </form>
            </div>
        </section>

        <section class="le-panel">
            <div class="le-panel-head">
                <div>
                    <h2>Entitlement register</h2>
                    <p>{{ $entitlements->total() }} record(s) found. Select a record to view its calculated balance.</p>
                </div>
            </div>

            @if($entitlements->count())
                <div class="le-table-wrap">
                    <table class="le-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Leave type</th>
                                <th>Year</th>
                                <th>Entitled</th>
                                <th>Carry forward</th>
                                <th>Adjustment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($entitlements as $entitlement)
                                <tr>
                                    <td>
                                        <div class="le-person">
                                            <strong>{{ trim(($entitlement->employee->first_name ?? '').' '.($entitlement->employee->middle_name ?? '').' '.($entitlement->employee->last_name ?? '')) ?: 'Employee unavailable' }}</strong>
                                            <span class="le-sub">{{ $entitlement->employee->employee_number ?? 'No employee number' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="le-person">
                                            <strong>{{ $entitlement->leaveType->name ?? 'Leave type unavailable' }}</strong>
                                            <span class="le-sub">{{ $entitlement->leaveType->code ?? '—' }}</span>
                                        </div>
                                    </td>
                                    <td><span class="le-pill le-pill-blue">{{ $entitlement->entitlement_year }}</span></td>
                                    <td><strong>{{ number_format((float) $entitlement->entitled_days, 2) }}</strong> days</td>
                                    <td>{{ number_format((float) $entitlement->carry_forward_days, 2) }} days</td>
                                    <td>
                                        @if((float) $entitlement->adjustment_days > 0)
                                            <span class="le-pill le-pill-green">+{{ number_format((float) $entitlement->adjustment_days, 2) }}</span>
                                        @elseif((float) $entitlement->adjustment_days < 0)
                                            <span class="le-pill le-pill-amber">{{ number_format((float) $entitlement->adjustment_days, 2) }}</span>
                                        @else
                                            <span class="le-sub">0.00 days</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="le-row-actions">
                                            <a class="le-mini-btn" href="{{ route('leave.entitlements.show', $entitlement) }}">View</a>
                                            @if($canUpdate)
                                                <a class="le-mini-btn" href="{{ route('leave.entitlements.edit', $entitlement) }}">Edit</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="le-pagination">{{ $entitlements->links() }}</div>
            @else
                <div class="le-empty">
                    <div class="le-empty-icon">🗓️</div>
                    <h3>No leave entitlements found</h3>
                    <p>There are no records matching these filters. Assign an entitlement or adjust your search.</p>
                    @if($canCreate)
                        <a href="{{ route('leave.entitlements.create') }}" class="le-btn le-btn-primary">＋ Assign Entitlement</a>
                    @endif
                </div>
            @endif
        </section>
    </div>
</x-app-layout>