<x-app-layout title="Edit Leave Type">
    <style>
        .kp-lte{--p:#0d4154;--pd:#092f3d;--soft:#eaf3f6;--border:#dce6ea;--text:#17313b;--muted:#6c818a;color:var(--text);font-size:16px;width:100%;padding:18px 20px 30px}
        .kp-lte *{box-sizing:border-box}
        .kp-lte-head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px}
        .kp-lte-title{font-size:25px;font-weight:800;color:var(--pd);margin:0}.kp-lte-sub{margin:5px 0 0;color:var(--muted);font-size:15px}
        .kp-lte-btn{display:inline-flex;justify-content:center;align-items:center;padding:10px 15px;border-radius:9px;border:1px solid var(--border);font-weight:700;font-size:14px;text-decoration:none;cursor:pointer}
        .kp-lte-primary{background:var(--p);border-color:var(--p);color:white}.kp-lte-primary:hover{background:var(--pd);color:white}
        .kp-lte-light{background:white;color:var(--p)}.kp-lte-light:hover{background:var(--soft)}
        .kp-lte-card{background:white;border:1px solid var(--border);border-radius:14px;box-shadow:0 5px 18px #0d41540d;overflow:hidden}
        .kp-lte-cardhead{padding:17px 21px;background:linear-gradient(115deg,#eaf3f6,#fff);border-bottom:1px solid var(--border)}
        .kp-lte-cardhead h2{font-size:17px;font-weight:800;margin:0}.kp-lte-cardhead p{margin:5px 0 0;color:var(--muted);font-size:14px}
        .kp-lte-body{padding:22px}.kp-lte-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
        .kp-lte-field label{display:block;font-size:14px;font-weight:750;margin-bottom:7px;color:#36515b}
        .kp-lte-field input,.kp-lte-field select,.kp-lte-field textarea{width:100%;min-height:44px;border:1px solid #ccdbe0;border-radius:8px;padding:10px 12px;font:inherit;font-size:15px;background:white;color:var(--text)}
        .kp-lte-field textarea{min-height:115px;resize:vertical}.kp-lte-field input:focus,.kp-lte-field select:focus,.kp-lte-field textarea:focus{outline:2px solid #1b718e22;border-color:#1b718e}
        .kp-lte-help{font-size:12px;color:var(--muted);margin-top:6px;line-height:1.5}.kp-lte-error{font-size:13px;color:#b42318;margin-top:5px}
        .kp-lte-section{font-size:15px;font-weight:800;color:var(--pd);margin:24px 0 14px;padding-bottom:9px;border-bottom:1px solid #e7eef0}
        .kp-lte-options{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
        .kp-lte-option{display:flex;align-items:flex-start;gap:10px;border:1px solid var(--border);border-radius:10px;padding:14px;background:#fbfdfe}
        .kp-lte-option input{margin-top:4px;accent-color:var(--p);width:16px;height:16px}
        .kp-lte-option strong{display:block;font-size:14px}.kp-lte-option span{display:block;color:var(--muted);font-size:12px;line-height:1.45;margin-top:4px}
        .kp-lte-alert{background:#fff8e7;border:1px solid #f2dba0;color:#805c0a;padding:12px 14px;border-radius:9px;margin-bottom:18px;font-size:14px}
        .kp-lte-actions{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:24px;padding-top:18px;border-top:1px solid #e7eef0}
        @media(max-width:760px){.kp-lte{padding:14px 10px}.kp-lte-grid,.kp-lte-options{grid-template-columns:1fr}.kp-lte-body{padding:16px}.kp-lte-title{font-size:22px}}
    </style>

    <div class="kp-lte">
        <div class="kp-lte-head">
            <div>
                <h1 class="kp-lte-title">Edit Leave Type</h1>
                <p class="kp-lte-sub">Update the category, entitlement defaults and policy rules.</p>
            </div>
            <a href="{{ route('leave.types.show', $leaveType) }}" class="kp-lte-btn kp-lte-light">View Details</a>
        </div>

        @if($errors->any())
            <div class="kp-lte-alert">Please correct the highlighted fields before saving.</div>
        @endif

        <form method="POST" action="{{ route('leave.types.update', $leaveType) }}" class="kp-lte-card">
            @csrf
            @method('PUT')
            <div class="kp-lte-cardhead">
                <h2>{{ $leaveType->name }} <span style="color:#6c818a;font-size:13px;font-weight:600">({{ $leaveType->code }})</span></h2>
                <p>Changes apply to this leave type. Existing applications and entitlements are retained.</p>
            </div>
            <div class="kp-lte-body">
                @if(auth()->user()->isSuperAdmin())
                    <div class="kp-lte-field" style="max-width:600px">
                        <label for="company_id">Company</label>
                        <select name="company_id" id="company_id">
                            <option value="">Global / trial record (no company assigned)</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" @selected((string)old('company_id', $leaveType->company_id) === (string)$company->id)>{{ $company->name }}</option>
                            @endforeach
                        </select>
                        <div class="kp-lte-help">Only change the company assignment if you intend to move this leave type.</div>
                        @error('company_id')<div class="kp-lte-error">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div class="kp-lte-grid" style="margin-top:18px">
                    <div class="kp-lte-field">
                        <label for="name">Leave Type Name *</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $leaveType->name) }}" maxlength="100" required>
                        @error('name')<div class="kp-lte-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="kp-lte-field">
                        <label for="code">Unique Code *</label>
                        <input id="code" name="code" type="text" value="{{ old('code', $leaveType->code) }}" maxlength="40" pattern="[A-Za-z0-9_-]+" required>
                        <div class="kp-lte-help">Letters, numbers, underscores and hyphens only.</div>
                        @error('code')<div class="kp-lte-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="kp-lte-field">
                        <label for="default_entitlement_days">Default Annual Entitlement (days)</label>
                        <input id="default_entitlement_days" name="default_entitlement_days" type="number" min="0" max="366" step="0.01" value="{{ old('default_entitlement_days', $leaveType->default_entitlement_days) }}">
                        @error('default_entitlement_days')<div class="kp-lte-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="kp-lte-field">
                        <label for="max_carry_forward_days">Maximum Carry-Forward Days</label>
                        <input id="max_carry_forward_days" name="max_carry_forward_days" type="number" min="0" max="366" step="0.01" value="{{ old('max_carry_forward_days', $leaveType->max_carry_forward_days) }}">
                        <div class="kp-lte-help">Only applies when carry-forward is enabled.</div>
                        @error('max_carry_forward_days')<div class="kp-lte-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="kp-lte-field" style="margin-top:18px">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="5000">{{ old('description', $leaveType->description) }}</textarea>
                    @error('description')<div class="kp-lte-error">{{ $message }}</div>@enderror
                </div>

                <h3 class="kp-lte-section">Policy Settings</h3>
                <div class="kp-lte-options">
                    <label class="kp-lte-option">
                        <input type="hidden" name="is_paid" value="0">
                        <input type="checkbox" name="is_paid" value="1" @checked((string)old('is_paid', (int)$leaveType->is_paid) === '1')>
                        <span><strong>Paid leave</strong><span>Employee receives normal pay during this leave.</span></span>
                    </label>
                    <label class="kp-lte-option">
                        <input type="hidden" name="requires_documentation" value="0">
                        <input type="checkbox" name="requires_documentation" value="1" @checked((string)old('requires_documentation', (int)$leaveType->requires_documentation) === '1')>
                        <span><strong>Documentation required</strong><span>Require supporting documentation for an application.</span></span>
                    </label>
                    <label class="kp-lte-option">
                        <input type="hidden" name="carry_forward_allowed" value="0">
                        <input type="checkbox" id="carry_forward_allowed" name="carry_forward_allowed" value="1" @checked((string)old('carry_forward_allowed', (int)$leaveType->carry_forward_allowed) === '1')>
                        <span><strong>Allow carry-forward</strong><span>Allow eligible unused days to be carried forward.</span></span>
                    </label>
                </div>

                <h3 class="kp-lte-section">Availability</h3>
                <label class="kp-lte-option" style="max-width:480px">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked((string)old('is_active', (int)$leaveType->is_active) === '1')>
                    <span><strong>Active leave type</strong><span>Inactive types should no longer be offered for new applications.</span></span>
                </label>

                @foreach(['is_paid','requires_documentation','carry_forward_allowed','is_active'] as $field)
                    @error($field)<div class="kp-lte-error">{{ $message }}</div>@enderror
                @endforeach

                <div class="kp-lte-actions">
                    <a href="{{ route('leave.types.index') }}" class="kp-lte-btn kp-lte-light">Cancel</a>
                    <button type="submit" class="kp-lte-btn kp-lte-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
