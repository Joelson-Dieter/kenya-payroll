<x-app-layout title="Create Leave Type">
    <style>
        .kp-lt-page{--p:#0d4154;--pd:#092f3d;--soft:#eaf3f6;--border:#dce6ea;--text:#17313b;--muted:#6c818a;color:var(--text);font-size:16px;width:100%;padding:18px 20px 30px}
        .kp-lt-page *{box-sizing:border-box}
        .kp-lt-head{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:20px}
        .kp-lt-title{font-size:25px;font-weight:800;color:var(--pd);margin:0}
        .kp-lt-sub{margin:5px 0 0;color:var(--muted);font-size:15px}
        .kp-lt-btn{display:inline-flex;justify-content:center;align-items:center;padding:10px 15px;border-radius:9px;border:1px solid var(--border);font-weight:700;font-size:14px;text-decoration:none;cursor:pointer}
        .kp-lt-primary{background:var(--p);border-color:var(--p);color:white}.kp-lt-primary:hover{background:var(--pd);color:white}
        .kp-lt-light{background:white;color:var(--p)}.kp-lt-light:hover{background:var(--soft)}
        .kp-lt-card{background:white;border:1px solid var(--border);border-radius:14px;box-shadow:0 5px 18px #0d41540d;overflow:hidden}
        .kp-lt-cardhead{padding:17px 21px;background:linear-gradient(115deg,#eaf3f6,#fff);border-bottom:1px solid var(--border)}
        .kp-lt-cardhead h2{font-size:17px;font-weight:800;margin:0}.kp-lt-cardhead p{margin:5px 0 0;color:var(--muted);font-size:14px}
        .kp-lt-body{padding:22px}
        .kp-lt-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
        .kp-lt-field label{display:block;font-size:14px;font-weight:750;margin-bottom:7px;color:#36515b}
        .kp-lt-field input,.kp-lt-field select,.kp-lt-field textarea{width:100%;min-height:44px;border:1px solid #ccdbe0;border-radius:8px;padding:10px 12px;font:inherit;font-size:15px;background:white;color:var(--text)}
        .kp-lt-field textarea{min-height:115px;resize:vertical}
        .kp-lt-field input:focus,.kp-lt-field select:focus,.kp-lt-field textarea:focus{outline:2px solid #1b718e22;border-color:#1b718e}
        .kp-lt-help{font-size:12px;color:var(--muted);margin-top:6px;line-height:1.5}
        .kp-lt-error{font-size:13px;color:#b42318;margin-top:5px}
        .kp-lt-section{font-size:15px;font-weight:800;color:var(--pd);margin:24px 0 14px;padding-bottom:9px;border-bottom:1px solid #e7eef0}
        .kp-lt-options{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
        .kp-lt-option{display:flex;align-items:flex-start;gap:10px;border:1px solid var(--border);border-radius:10px;padding:14px;background:#fbfdfe}
        .kp-lt-option input{margin-top:4px;accent-color:var(--p);width:16px;height:16px}
        .kp-lt-option strong{display:block;font-size:14px}.kp-lt-option span{display:block;color:var(--muted);font-size:12px;line-height:1.45;margin-top:4px}
        .kp-lt-alert{background:#fff8e7;border:1px solid #f2dba0;color:#805c0a;padding:12px 14px;border-radius:9px;margin-bottom:18px;font-size:14px}
        .kp-lt-actions{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:24px;padding-top:18px;border-top:1px solid #e7eef0}
        @media(max-width:760px){.kp-lt-page{padding:14px 10px}.kp-lt-grid,.kp-lt-options{grid-template-columns:1fr}.kp-lt-body{padding:16px}.kp-lt-title{font-size:22px}}
    </style>

    <div class="kp-lt-page">
        <div class="kp-lt-head">
            <div>
                <h1 class="kp-lt-title">Create Leave Type</h1>
                <p class="kp-lt-sub">Define a leave category and its default rules.</p>
            </div>
            <a href="{{ route('leave.types.index') }}" class="kp-lt-btn kp-lt-light">← Back to Leave Types</a>
        </div>

        @if($errors->any())
            <div class="kp-lt-alert">Please correct the highlighted fields before saving.</div>
        @endif

        <form method="POST" action="{{ route('leave.types.store') }}" class="kp-lt-card">
            @csrf
            <div class="kp-lt-cardhead">
                <h2>Leave Type Information</h2>
                <p>Fields marked with * are required.</p>
            </div>
            <div class="kp-lt-body">
                @if(auth()->user()->isSuperAdmin())
                    <div class="kp-lt-field" style="max-width:600px">
                        <label for="company_id">Company</label>
                        <select name="company_id" id="company_id">
                            <option value="">Global / trial record (no company assigned)</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" @selected((string)old('company_id') === (string)$company->id)>{{ $company->name }}</option>
                            @endforeach
                        </select>
                        <div class="kp-lt-help">Choose a company when this leave type should belong to one company. Leave blank for a global trial record.</div>
                        @error('company_id')<div class="kp-lt-error">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div class="kp-lt-grid" style="margin-top:18px">
                    <div class="kp-lt-field">
                        <label for="name">Leave Type Name *</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="100" required placeholder="e.g. Annual Leave">
                        @error('name')<div class="kp-lt-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="kp-lt-field">
                        <label for="code">Unique Code *</label>
                        <input id="code" name="code" type="text" value="{{ old('code') }}" maxlength="40" pattern="[A-Za-z0-9_-]+" required placeholder="e.g. ANNUAL">
                        <div class="kp-lt-help">Letters, numbers, underscores and hyphens only. The code is saved in uppercase.</div>
                        @error('code')<div class="kp-lt-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="kp-lt-field">
                        <label for="default_entitlement_days">Default Annual Entitlement (days)</label>
                        <input id="default_entitlement_days" name="default_entitlement_days" type="number" min="0" max="366" step="0.01" value="{{ old('default_entitlement_days') }}" placeholder="e.g. 21">
                        <div class="kp-lt-help">This is a default value for setup. Employee entitlements are managed separately.</div>
                        @error('default_entitlement_days')<div class="kp-lt-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="kp-lt-field">
                        <label for="max_carry_forward_days">Maximum Carry-Forward Days</label>
                        <input id="max_carry_forward_days" name="max_carry_forward_days" type="number" min="0" max="366" step="0.01" value="{{ old('max_carry_forward_days') }}" placeholder="e.g. 5">
                        <div class="kp-lt-help">Only applies when carry-forward is enabled.</div>
                        @error('max_carry_forward_days')<div class="kp-lt-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="kp-lt-field" style="margin-top:18px">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" maxlength="5000" placeholder="Explain when this leave type applies and any relevant policy notes.">{{ old('description') }}</textarea>
                    @error('description')<div class="kp-lt-error">{{ $message }}</div>@enderror
                </div>

                <h3 class="kp-lt-section">Policy Settings</h3>
                <div class="kp-lt-options">
                    <label class="kp-lt-option">
                        <input type="checkbox" name="is_paid" value="1" @checked(old('is_paid', '1') == '1')>
                        <span><strong>Paid leave</strong><span>Employee receives normal pay during this leave.</span></span>
                    </label>
                    <label class="kp-lt-option">
                        <input type="checkbox" name="requires_documentation" value="1" @checked(old('requires_documentation') == '1')>
                        <span><strong>Documentation required</strong><span>Require a supporting document when applying.</span></span>
                    </label>
                    <label class="kp-lt-option">
                        <input type="checkbox" name="carry_forward_allowed" id="carry_forward_allowed" value="1" @checked(old('carry_forward_allowed') == '1')>
                        <span><strong>Allow carry-forward</strong><span>Allow eligible unused days to be carried into another period.</span></span>
                    </label>
                </div>
                <input type="hidden" name="is_paid" value="0">
                <input type="hidden" name="requires_documentation" value="0">
                <input type="hidden" name="carry_forward_allowed" value="0">
                <input type="hidden" name="is_active" value="1">

                @error('is_paid')<div class="kp-lt-error">{{ $message }}</div>@enderror
                @error('requires_documentation')<div class="kp-lt-error">{{ $message }}</div>@enderror
                @error('carry_forward_allowed')<div class="kp-lt-error">{{ $message }}</div>@enderror

                <div class="kp-lt-actions">
                    <a href="{{ route('leave.types.index') }}" class="kp-lt-btn kp-lt-light">Cancel</a>
                    <button type="submit" class="kp-lt-btn kp-lt-primary">Save Leave Type</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
