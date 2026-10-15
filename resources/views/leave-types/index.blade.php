<x-app-layout title="Leave Types">
    <style>
        .kp-leave-page {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dce6ea;
            --kp-text: #17313b;
            --kp-muted: #6c818a;
            color: var(--kp-text);
            font-size: 16px;
            width: 100%;
            padding: 18px 20px 28px;
        }
        .kp-leave-page * { box-sizing: border-box; }
        .kp-leave-header {
            display: flex; align-items: center; justify-content: space-between;
            gap: 18px; flex-wrap: wrap; margin-bottom: 20px;
        }
        .kp-leave-title { margin: 0; font-size: 25px; font-weight: 800; color: var(--kp-primary-dark); }
        .kp-leave-subtitle { margin: 5px 0 0; color: var(--kp-muted); font-size: 15px; }
        .kp-leave-btn {
            display: inline-flex; align-items: center; justify-content: center;
            gap: 8px; padding: 10px 15px; border-radius: 9px; border: 1px solid transparent;
            font-weight: 700; font-size: 14px; text-decoration: none; cursor: pointer;
            transition: .18s ease;
        }
        .kp-leave-btn-primary { background: var(--kp-primary); color: #fff; }
        .kp-leave-btn-primary:hover { background: var(--kp-primary-dark); color: #fff; }
        .kp-leave-btn-light { background: #fff; color: var(--kp-primary); border-color: var(--kp-border); }
        .kp-leave-btn-light:hover { background: var(--kp-primary-soft); }
        .kp-leave-card {
            background: #fff; border: 1px solid var(--kp-border); border-radius: 14px;
            box-shadow: 0 5px 18px rgba(13,65,84,.055); overflow: hidden; margin-bottom: 18px;
        }
        .kp-leave-card-head {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 17px 20px; border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(115deg,#f5fafb,#fff);
        }
        .kp-leave-card-head h2 { font-size: 17px; margin: 0; font-weight: 800; }
        .kp-leave-card-body { padding: 18px 20px; }
        .kp-leave-filters {
            display: grid; grid-template-columns: minmax(200px,2fr) repeat(2,minmax(140px,1fr)) auto;
            align-items: end; gap: 12px;
        }
        .kp-leave-field label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 7px; color: #36515b; }
        .kp-leave-field input, .kp-leave-field select, .kp-leave-field textarea {
            width: 100%; min-height: 43px; padding: 9px 11px; border: 1px solid #ccdbe0;
            border-radius: 8px; background: #fff; color: var(--kp-text); font-size: 15px;
        }
        .kp-leave-field input:focus, .kp-leave-field select:focus {
            outline: 2px solid rgba(27,113,142,.15); border-color: #1b718e;
        }
        .kp-leave-table-wrap { overflow-x: auto; }
        .kp-leave-table { width: 100%; border-collapse: collapse; min-width: 850px; }
        .kp-leave-table th {
            padding: 12px 16px; text-align: left; background: #f5f8f9; color: #536a73;
            font-size: 12px; text-transform: uppercase; letter-spacing: .045em; white-space: nowrap;
        }
        .kp-leave-table td { padding: 15px 16px; border-top: 1px solid #edf1f3; vertical-align: middle; }
        .kp-leave-table tbody tr:hover { background: #fbfdfe; }
        .kp-leave-name { font-weight: 800; color: var(--kp-primary-dark); }
        .kp-leave-code { display: inline-block; margin-top: 4px; color: var(--kp-muted); font-size: 13px; }
        .kp-leave-badge {
            display: inline-flex; align-items: center; gap: 5px; padding: 5px 9px;
            border-radius: 999px; font-size: 12px; font-weight: 800; white-space: nowrap;
        }
        .kp-badge-green { color: #166534; background: #dcfce7; }
        .kp-badge-red { color: #991b1b; background: #fee2e2; }
        .kp-badge-blue { color: #075985; background: #e0f2fe; }
        .kp-badge-amber { color: #92400e; background: #fef3c7; }
        .kp-leave-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
        .kp-leave-action {
            display: inline-flex; padding: 6px 9px; border: 1px solid var(--kp-border);
            border-radius: 7px; color: var(--kp-primary); background: white; text-decoration: none;
            font-size: 13px; font-weight: 700; cursor: pointer;
        }
        .kp-leave-action:hover { background: var(--kp-primary-soft); }
        .kp-leave-action-danger { color: #b42318; }
        .kp-leave-alert { border-radius: 10px; padding: 12px 15px; margin-bottom: 15px; font-size: 14px; }
        .kp-leave-alert-success { background: #e9f9ef; border: 1px solid #b8e6c8; color: #176536; }
        .kp-leave-alert-error { background: #fff0f0; border: 1px solid #f1c5c5; color: #9d2020; }
        .kp-leave-empty { text-align: center; padding: 44px 20px; color: var(--kp-muted); }
        .kp-leave-empty strong { display: block; color: var(--kp-primary-dark); font-size: 17px; margin-bottom: 7px; }
        .kp-leave-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 15px 20px; flex-wrap: wrap; }
        .kp-leave-footer nav p { margin: 0; }
        @media(max-width:900px) {
            .kp-leave-filters { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }
        @media(max-width:600px) {
            .kp-leave-page { padding: 14px 10px 22px; }
            .kp-leave-title { font-size: 22px; }
            .kp-leave-filters { grid-template-columns: 1fr; }
            .kp-leave-card-body, .kp-leave-card-head { padding: 14px; }
        }
    </style>

    <div class="kp-leave-page">
        <div class="kp-leave-header">
            <div>
                <h1 class="kp-leave-title">Leave Types</h1>
                <p class="kp-leave-subtitle">Configure leave categories, entitlement defaults and carry-forward rules.</p>
            </div>
            @if(auth()->user()->hasPermission('leave-types.create'))
                <a class="kp-leave-btn kp-leave-btn-primary" href="{{ route('leave.types.create') }}">
                    <span aria-hidden="true">＋</span> Add Leave Type
                </a>
            @endif
        </div>

        @if(session('success'))
            <div class="kp-leave-alert kp-leave-alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="kp-leave-alert kp-leave-alert-error">{{ session('error') }}</div>
        @endif

        <section class="kp-leave-card">
            <div class="kp-leave-card-head">
                <h2>Find Leave Types</h2>
                <span class="kp-leave-badge kp-badge-blue">{{ $leaveTypes->total() }} total</span>
            </div>
            <div class="kp-leave-card-body">
                <form method="GET" action="{{ route('leave.types.index') }}" class="kp-leave-filters">
                    <div class="kp-leave-field">
                        <label for="leave-search">Search</label>
                        <input id="leave-search" type="search" name="search" value="{{ request('search') }}" placeholder="Name, code or description">
                    </div>
                    <div class="kp-leave-field">
                        <label for="leave-status">Status</label>
                        <select id="leave-status" name="status">
                            <option value="">All statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>
                    <div class="kp-leave-field">
                        <label for="leave-paid">Payment type</label>
                        <select id="leave-paid" name="paid">
                            <option value="">All types</option>
                            <option value="paid" @selected(request('paid') === 'paid')>Paid leave</option>
                            <option value="unpaid" @selected(request('paid') === 'unpaid')>Unpaid leave</option>
                        </select>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <button class="kp-leave-btn kp-leave-btn-primary" type="submit">Filter</button>
                        <a class="kp-leave-btn kp-leave-btn-light" href="{{ route('leave.types.index') }}">Reset</a>
                    </div>
                </form>
            </div>
        </section>

        <section class="kp-leave-card">
            <div class="kp-leave-card-head">
                <h2>Leave Type Register</h2>
                <span style="color:#6c818a;font-size:13px">15 records per page</span>
            </div>

            @if($leaveTypes->count())
                <div class="kp-leave-table-wrap">
                    <table class="kp-leave-table">
                        <thead>
                            <tr>
                                <th>Leave type</th>
                                <th>Default days</th>
                                <th>Payment</th>
                                <th>Carry forward</th>
                                <th>Usage</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leaveTypes as $leaveType)
                                <tr>
                                    <td>
                                        <div class="kp-leave-name">{{ $leaveType->name }}</div>
                                        <span class="kp-leave-code">{{ $leaveType->code }}</span>
                                        @if(auth()->user()->isSuperAdmin())
                                            <div style="margin-top:5px;color:#71858c;font-size:12px">
                                                {{ $leaveType->company?->name ?? 'Global / trial record' }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($leaveType->default_entitlement_days !== null)
                                            <strong>{{ number_format((float)$leaveType->default_entitlement_days, 2) }}</strong> days
                                        @else
                                            <span style="color:#6c818a">Not set</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($leaveType->is_paid)
                                            <span class="kp-leave-badge kp-badge-green">Paid</span>
                                        @else
                                            <span class="kp-leave-badge kp-badge-amber">Unpaid</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($leaveType->carry_forward_allowed)
                                            <span class="kp-leave-badge kp-badge-blue">Allowed</span>
                                            <div style="margin-top:4px;color:#6c818a;font-size:12px">
                                                Limit: {{ $leaveType->max_carry_forward_days !== null ? number_format((float)$leaveType->max_carry_forward_days, 2).' days' : 'No limit set' }}
                                            </div>
                                        @else
                                            <span style="color:#6c818a">Not allowed</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $leaveType->entitlements_count }} entitlements</div>
                                        <div style="margin-top:3px;color:#6c818a;font-size:13px">{{ $leaveType->applications_count }} applications</div>
                                    </td>
                                    <td>
                                        @if($leaveType->is_active)
                                            <span class="kp-leave-badge kp-badge-green">Active</span>
                                        @else
                                            <span class="kp-leave-badge kp-badge-red">Inactive</span>
                                        @endif
                                        @if($leaveType->requires_documentation)
                                            <div style="margin-top:5px;color:#6c818a;font-size:12px">Document required</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="kp-leave-actions">
                                            @if(auth()->user()->hasPermission('leave-types.view'))
                                                <a class="kp-leave-action" href="{{ route('leave.types.show', $leaveType) }}">View</a>
                                            @endif
                                            @if(auth()->user()->hasPermission('leave-types.update'))
                                                <a class="kp-leave-action" href="{{ route('leave.types.edit', $leaveType) }}">Edit</a>
                                            @endif
                                            @if(auth()->user()->hasPermission('leave-types.delete'))
                                                <form method="POST" action="{{ route('leave.types.destroy', $leaveType) }}" onsubmit="return confirm('Delete this leave type? Types already in use cannot be deleted.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="kp-leave-action kp-leave-action-danger" type="submit">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="kp-leave-footer">
                    <span style="color:#6c818a;font-size:13px">
                        Showing {{ $leaveTypes->firstItem() }}–{{ $leaveTypes->lastItem() }} of {{ $leaveTypes->total() }}
                    </span>
                    {{ $leaveTypes->links() }}
                </div>
            @else
                <div class="kp-leave-empty">
                    <strong>No leave types found</strong>
                    Try changing the search or filters, or create your first leave type.
                    @if(auth()->user()->hasPermission('leave-types.create'))
                        <div style="margin-top:16px">
                            <a class="kp-leave-btn kp-leave-btn-primary" href="{{ route('leave.types.create') }}">Create Leave Type</a>
                        </div>
                    @endif
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
