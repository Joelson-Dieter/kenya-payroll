<x-app-layout title="Department Details" pageTitle="Department Details">
    <div class="kp-department-page">

        <div class="kp-page-header">
            <div>
                <div class="kp-eyebrow">HUMAN RESOURCES</div>
                <h1>{{ $department->name }}</h1>
                <p>View department details, company assignment and department status.</p>

                <div class="kp-title-meta">
                    @if ($department->formatted_code)
                        <span class="kp-code">{{ $department->formatted_code }}</span>
                    @endif

                    <span class="kp-status {{ $department->isActive() ? 'active' : 'inactive' }}">
                        {{ $department->isActive() ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>

            <div class="kp-actions">
                <a href="{{ route('departments.index') }}" class="kp-btn kp-btn-secondary">
                    ← Back to Departments
                </a>

                <a href="{{ route('departments.edit', $department) }}"
                   class="kp-btn kp-btn-primary">
                    ✎ Edit Department
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="kp-alert kp-alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="kp-alert kp-alert-error">{{ session('error') }}</div>
        @endif

        <div class="kp-summary-grid">
            <div class="kp-summary-card">
                <span class="kp-summary-icon green">✓</span>
                <div>
                    <span class="kp-label">Department Status</span>
                    <strong>{{ $department->isActive() ? 'Active' : 'Inactive' }}</strong>
                </div>
            </div>

            <div class="kp-summary-card">
                <span class="kp-summary-icon blue">▦</span>
                <div>
                    <span class="kp-label">Company</span>
                    <strong>{{ $department->company?->display_name ?? 'Not assigned' }}</strong>
                </div>
            </div>

            <div class="kp-summary-card">
                <span class="kp-summary-icon purple">♙</span>
                <div>
                    <span class="kp-label">Department Head</span>
                    <strong>
                        {{ $department->department_head_id
                            ? 'Employee #' . $department->department_head_id
                            : 'Not assigned' }}
                    </strong>
                </div>
            </div>

            <div class="kp-summary-card">
                <span class="kp-summary-icon orange">#</span>
                <div>
                    <span class="kp-label">Department Code</span>
                    <strong>{{ $department->formatted_code ?: 'Not assigned' }}</strong>
                </div>
            </div>
        </div>

        <div class="kp-content-grid">
            <main>
                <section class="kp-panel">
                    <div class="kp-panel-header">
                        <div>
                            <h2>Department Information</h2>
                            <p>Basic department details.</p>
                        </div>

                        <a href="{{ route('departments.edit', $department) }}"
                           class="kp-btn kp-btn-secondary kp-btn-small">
                            Edit Details
                        </a>
                    </div>

                    <div class="kp-details-grid">
                        <div class="kp-detail">
                            <span>Department Name</span>
                            <strong>{{ $department->name }}</strong>
                        </div>

                        <div class="kp-detail">
                            <span>Department Code</span>
                            <strong>{{ $department->formatted_code ?: 'Not assigned' }}</strong>
                        </div>

                        <div class="kp-detail">
                            <span>Company</span>
                            <strong>{{ $department->company?->display_name ?? 'Not assigned' }}</strong>
                        </div>

                        <div class="kp-detail">
                            <span>Status</span>
                            <strong>{{ $department->isActive() ? 'Active' : 'Inactive' }}</strong>
                        </div>

                        <div class="kp-detail full">
                            <span>Description</span>
                            <p>{{ $department->description ?: 'No description provided.' }}</p>
                        </div>

                        <div class="kp-detail full">
                            <span>Notes</span>
                            <p>{{ $department->notes ?: 'No additional notes recorded.' }}</p>
                        </div>
                    </div>
                </section>

                <section class="kp-panel">
                    <div class="kp-panel-header">
                        <div>
                            <h2>Company Assignment</h2>
                            <p>Company associated with this department.</p>
                        </div>
                    </div>

                    @if ($department->company)
                        <div class="kp-profile">
                            <div class="kp-avatar">
                                {{ strtoupper(substr($department->company->display_name ?: $department->company->name, 0, 1)) }}
                            </div>

                            <div class="kp-profile-content">
                                <strong>{{ $department->company->display_name }}</strong>

                                @if ($department->company->trading_name &&
                                     $department->company->name !== $department->company->trading_name)
                                    <span>Legal name: {{ $department->company->name }}</span>
                                @endif

                                @if ($department->company->kra_pin)
                                    <span>KRA PIN: {{ $department->company->kra_pin }}</span>
                                @endif
                            </div>

                            @if (Route::has('companies.show'))
                                <a href="{{ route('companies.show', $department->company) }}"
                                   class="kp-btn kp-btn-secondary kp-btn-small">
                                    View Company
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="kp-empty">
                            No company is currently assigned to this department.
                        </div>
                    @endif
                </section>

                <section class="kp-panel">
                    <div class="kp-panel-header">
                        <div>
                            <h2>Department Head</h2>
                            <p>Leadership assignment.</p>
                        </div>
                    </div>

                    <div class="kp-detail">
                        <span>Assigned Employee</span>
                        <strong>
                            {{ $department->department_head_id
                                ? 'Employee #' . $department->department_head_id
                                : 'No department head assigned' }}
                        </strong>
                    </div>
                </section>
            </main>

            <aside>
                <section class="kp-panel kp-side-panel">
                    <h2>Quick Actions</h2>

                    <a class="kp-side-link" href="{{ route('departments.edit', $department) }}">
                        <span>✎</span>
                        <div>
                            <strong>Edit Department</strong>
                            <small>Update department information</small>
                        </div>
                        <span class="kp-arrow">→</span>
                    </a>

                    <a class="kp-side-link" href="{{ route('departments.index') }}">
                        <span>☷</span>
                        <div>
                            <strong>All Departments</strong>
                            <small>Return to the department directory</small>
                        </div>
                        <span class="kp-arrow">→</span>
                    </a>
                </section>

                <section class="kp-panel kp-side-panel">
                    <h2>Record Information</h2>

                    <div class="kp-record">
                        <span>Department ID</span>
                        <strong>#{{ $department->id }}</strong>
                    </div>

                    <div class="kp-record">
                        <span>Created</span>
                        <strong>{{ $department->created_at?->format('d M Y, H:i') ?? '—' }}</strong>
                    </div>

                    <div class="kp-record">
                        <span>Last Updated</span>
                        <strong>{{ $department->updated_at?->format('d M Y, H:i') ?? '—' }}</strong>
                    </div>
                </section>
            </aside>
        </div>
    </div>

    <style>
        .kp-department-page{width:100%;padding:8px 14px 32px;color:#17313b;font-size:16px}
        .kp-department-page *{box-sizing:border-box}
        .kp-page-header{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:22px}
        .kp-eyebrow{font-size:13px;font-weight:800;letter-spacing:.13em;color:#0d4154;margin-bottom:7px}
        .kp-page-header h1{margin:0;font-size:28px;font-weight:800;color:#102f3a}
        .kp-page-header p{margin:8px 0;color:#657780;line-height:1.5}
        .kp-title-meta,.kp-actions{display:flex;align-items:center;flex-wrap:wrap;gap:9px}
        .kp-actions{justify-content:flex-end}
        .kp-code,.kp-status{display:inline-block;padding:5px 9px;border-radius:7px;font-size:13px;font-weight:750}
        .kp-code{color:#0d4154;background:#edf5f7;border:1px solid #d5e6ea}
        .kp-status.active{color:#23744f;background:#eff9f4}
        .kp-status.inactive{color:#8b5960;background:#fbf3f4}
        .kp-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:10px 14px;border:1px solid #cfdee2;border-radius:8px;text-decoration:none;font-size:14px;font-weight:750;cursor:pointer}
        .kp-btn-primary{background:#0d4154;color:#fff;border-color:#0d4154}
        .kp-btn-primary:hover{background:#092f3d}
        .kp-btn-secondary{background:#fff;color:#0d4154}
        .kp-btn-secondary:hover{background:#f2f7f8}
        .kp-btn-small{padding:8px 11px}
        .kp-alert{padding:13px 15px;margin-bottom:16px;border:1px solid;border-radius:8px}
        .kp-alert-success{color:#145c3b;background:#f0faf5;border-color:#b9e5cf}
        .kp-alert-error{color:#8b2d2d;background:#fff5f5;border-color:#efc1c1}
        .kp-summary-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:18px}
        .kp-summary-card{display:flex;align-items:center;gap:12px;min-width:0;padding:16px;background:#fff;border:1px solid #dbe5e8;border-radius:10px;box-shadow:0 3px 9px #132a3409}
        .kp-summary-icon{display:grid;place-items:center;flex:0 0 40px;width:40px;height:40px;border-radius:9px;font-size:20px;font-weight:800}
        .green{color:#23744f;background:#eff9f4}.blue{color:#176d87;background:#eaf6fa}.purple{color:#7152a8;background:#f3effa}.orange{color:#95651b;background:#fff6e8}
        .kp-label{display:block;color:#71838a;font-size:13px;margin-bottom:4px}
        .kp-summary-card strong{display:block;overflow-wrap:anywhere;color:#153b49;font-size:15px}
        .kp-content-grid{display:grid;grid-template-columns:minmax(0,1fr) 310px;align-items:start;gap:18px}
        .kp-panel{margin-bottom:17px;overflow:hidden;background:#fff;border:1px solid #dbe5e8;border-radius:10px;box-shadow:0 3px 9px #132a3409}
        .kp-panel-header{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 18px;border-bottom:1px solid #e8eef0}
        .kp-panel h2{margin:0;color:#173c49;font-size:16px;font-weight:800}
        .kp-panel-header p{margin:4px 0 0;color:#7a8a91;font-size:13px}
        .kp-details-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}
        .kp-detail{min-width:0;padding:16px 18px;border-bottom:1px solid #edf1f2}
        .kp-detail:nth-child(odd):not(.full){border-right:1px solid #edf1f2}
        .kp-detail.full{grid-column:1/-1}
        .kp-detail>span{display:block;color:#77888f;font-size:13px;font-weight:700;margin-bottom:6px}
        .kp-detail strong{display:block;color:#294651;overflow-wrap:anywhere}
        .kp-detail p{margin:0;color:#435c65;line-height:1.6;white-space:pre-line}
        .kp-profile{display:flex;align-items:center;flex-wrap:wrap;gap:13px;padding:18px}
        .kp-avatar{flex:0 0 46px;width:46px;height:46px;display:grid;place-items:center;color:#0d4154;background:#edf5f7;border-radius:10px;font-weight:800;font-size:20px}
        .kp-profile-content{flex:1;min-width:0}
        .kp-profile-content strong,.kp-profile-content span{display:block;overflow-wrap:anywhere}
        .kp-profile-content span{margin-top:4px;color:#71838a;font-size:13px}
        .kp-empty{padding:18px;color:#829197}
        .kp-side-panel{padding:17px}
        .kp-side-panel h2{margin-bottom:13px}
        .kp-side-link{display:flex;align-items:center;gap:10px;padding:11px 9px;margin-top:8px;border:1px solid #e0e8ea;border-radius:8px;text-decoration:none;color:#0d4154}
        .kp-side-link:hover{background:#f5f9fa;border-color:#cbdde2}
        .kp-side-link>span:first-child{font-size:20px}
        .kp-side-link>div{flex:1;min-width:0}
        .kp-side-link strong,.kp-side-link small{display:block}
        .kp-side-link strong{font-size:14px;color:#35515b}
        .kp-side-link small{font-size:12px;color:#85939a;margin-top:3px}
        .kp-arrow{font-size:19px}
        .kp-record{display:flex;justify-content:space-between;gap:10px;padding:11px 0;border-bottom:1px solid #edf1f2}
        .kp-record:last-child{border-bottom:0}
        .kp-record span{color:#7a8a91;font-size:13px}
        .kp-record strong{color:#405a63;font-size:13px;text-align:right}
        @media(max-width:1100px){.kp-summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.kp-content-grid{grid-template-columns:1fr}}
        @media(max-width:650px){.kp-page-header{align-items:stretch;flex-direction:column}.kp-actions{justify-content:stretch}.kp-actions .kp-btn{flex:1}.kp-summary-grid,.kp-details-grid{grid-template-columns:1fr}.kp-detail.full{grid-column:auto}.kp-detail:nth-child(odd):not(.full){border-right:0}.kp-panel-header{align-items:flex-start;flex-wrap:wrap}}
    </style>
</x-app-layout>