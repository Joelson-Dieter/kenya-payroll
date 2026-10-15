<x-app-layout title="Assign Leave Entitlement">
    <style>
        :root { --kp-primary:#0d4154; --kp-dark:#092f3d; --kp-soft:#eaf3f6; --kp-accent:#1b718e; --kp-border:#d8e4e8; --kp-text:#17313b; --kp-muted:#6c8189; --kp-danger:#c0394b; }
        .le-page { width:100%; max-width:1450px; margin:0 auto; padding:8px 12px 28px; color:var(--kp-text); font-size:16px; }
        .le-header { display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:20px; padding:23px; border-radius:15px; color:#fff; background:linear-gradient(120deg,var(--kp-dark),var(--kp-primary),#1b718e); box-shadow:0 8px 24px #0d41541c; }
        .le-header h1 { margin:0 0 6px; font-size:24px; font-weight:800; }
        .le-header p { margin:0; color:#e0edf1; font-size:14px; }
        .le-btn { display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:41px; padding:10px 15px; border:1px solid transparent; border-radius:8px; text-decoration:none; font-size:14px; font-weight:750; cursor:pointer; }
        .le-primary { color:#fff; background:var(--kp-primary); }
        .le-light { color:var(--kp-primary); background:#fff; }
        .le-outline { color:var(--kp-primary); border-color:var(--kp-border); background:#fff; }
        .le-panel { overflow:hidden; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 4px 16px #17313b08; }
        .le-panel-head { padding:18px 22px; border-bottom:1px solid var(--kp-border); background:linear-gradient(90deg,#f6fafb,#fff); }
        .le-panel-head h2 { margin:0 0 5px; font-size:17px; font-weight:800; }
        .le-panel-head p { margin:0; color:var(--kp-muted); font-size:13px; }
        .le-panel-body { padding:23px; }
        .le-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:19px; }
        .le-field { min-width:0; }
        .le-field.full { grid-column:1/-1; }
        .le-field label { display:block; margin-bottom:7px; color:#344e58; font-size:14px; font-weight:750; }
        .le-help { display:block; margin-top:6px; color:var(--kp-muted); font-size:12px; line-height:1.5; }
        .le-input,.le-select,.le-textarea { display:block; width:100%; min-height:44px; padding:10px 12px; border:1px solid #cedde2; border-radius:8px; background:#fff; color:var(--kp-text); font-size:14px; outline:none; }
        .le-textarea { min-height:110px; resize:vertical; }
        .le-input:focus,.le-select:focus,.le-textarea:focus { border-color:var(--kp-accent); box-shadow:0 0 0 3px #1b718e18; }
        .le-error { margin-top:5px; color:var(--kp-danger); font-size:12px; }
        .le-notice { margin-bottom:20px; padding:14px 16px; border:1px solid #c8e1ea; border-radius:9px; color:#28596b; background:#f0f8fb; font-size:13px; line-height:1.6; }
        .le-footer { display:flex; justify-content:flex-end; gap:9px; flex-wrap:wrap; margin-top:23px; padding-top:20px; border-top:1px solid #e8eff2; }
        @media(max-width:650px) { .le-page { padding:5px 3px 20px; } .le-grid { grid-template-columns:1fr; } .le-field.full { grid-column:auto; } .le-panel-body { padding:16px; } .le-header { padding:18px; } }
    </style>

    <div class="le-page">
        <div class="le-header">
            <div>
                <h1>Assign Leave Entitlement</h1>
                <p>Set an employee's leave allowance for a selected year.</p>
            </div>
            <a href="{{ route('leave.entitlements.index') }}" class="le-btn le-light">← Entitlement Register</a>
        </div>

        <div class="le-notice">
            <strong>Before you save:</strong> choose the employee, leave type and entitlement year carefully. The system stores one entitlement record per employee, leave type and year. If a record already exists, the controller updates that record and requires update permission.
        </div>

        @if($errors->any())
            <div class="le-notice" style="color:#9b2637;border-color:#f0c5cc;background:#fff0f2;margin-bottom:18px;">
                Please review the highlighted fields. {{ $errors->first() }}
            </div>
        @endif

        <section class="le-panel">
            <div class="le-panel-head">
                <h2>Entitlement details</h2>
                <p>Enter the allocation and any approved balance adjustments.</p>
            </div>
            <div class="le-panel-body">
                <form method="POST" action="{{ route('leave.entitlements.store') }}">
                    @csrf

                    <div class="le-grid">
                        <div class="le-field">
                            <label for="employee_id">Employee <span style="color:#c0394b">*</span></label>
                            <select class="le-select" id="employee_id" name="employee_id" required>
                                <option value="">Select employee</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                        {{ trim($employee->first_name.' '.($employee->middle_name ?? '').' '.($employee->last_name ?? '')) }}
                                        @if($employee->employee_number) — {{ $employee->employee_number }} @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id') <div class="le-error">{{ $message }}</div> @enderror
                            @if($employees->isEmpty())
                                <span class="le-help">No employees are available under your current access scope.</span>
                            @endif
                        </div>

                        <div class="le-field">
                            <label for="leave_type_id">Leave type <span style="color:#c0394b">*</span></label>
                            <select class="le-select" id="leave_type_id" name="leave_type_id" required>
                                <option value="">Select leave type</option>
                                @foreach($leaveTypes as $leaveType)
                                    <option value="{{ $leaveType->id }}" @selected(old('leave_type_id') == $leaveType->id)>
                                        {{ $leaveType->name }} ({{ $leaveType->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('leave_type_id') <div class="le-error">{{ $message }}</div> @enderror
                            @if($leaveTypes->isEmpty())
                                <span class="le-help">Create or activate a leave type before assigning entitlements.</span>
                            @endif
                        </div>

                        <div class="le-field">
                            <label for="entitlement_year">Entitlement year <span style="color:#c0394b">*</span></label>
                            <input class="le-input" type="number" id="entitlement_year" name="entitlement_year" min="2000" max="2200" required value="{{ old('entitlement_year', now()->year) }}">
                            @error('entitlement_year') <div class="le-error">{{ $message }}</div> @enderror
                            <span class="le-help">The calendar year this allocation belongs to.</span>
                        </div>

                        <div class="le-field">
                            <label for="entitled_days">Entitled days <span style="color:#c0394b">*</span></label>
                            <input class="le-input" type="number" id="entitled_days" name="entitled_days" min="0" max="366" step="0.01" required value="{{ old('entitled_days') }}" placeholder="e.g. 21">
                            @error('entitled_days') <div class="le-error">{{ $message }}</div> @enderror
                            <span class="le-help">The base allocation before carry-forward and adjustments.</span>
                        </div>

                        <div class="le-field">
                            <label for="carry_forward_days">Carry-forward days</label>
                            <input class="le-input" type="number" id="carry_forward_days" name="carry_forward_days" min="0" max="366" step="0.01" value="{{ old('carry_forward_days', '0') }}" placeholder="0.00">
                            @error('carry_forward_days') <div class="le-error">{{ $message }}</div> @enderror
                            <span class="le-help">Must comply with the selected leave type's carry-forward rules.</span>
                        </div>

                        <div class="le-field">
                            <label for="adjustment_days">Adjustment days</label>
                            <input class="le-input" type="number" id="adjustment_days" name="adjustment_days" min="-366" max="366" step="0.01" value="{{ old('adjustment_days', '0') }}" placeholder="0.00">
                            @error('adjustment_days') <div class="le-error">{{ $message }}</div> @enderror
                            <span class="le-help">Use a positive number to add days or a negative number to deduct days.</span>
                        </div>

                        <div class="le-field full">
                            <label for="notes">Notes / reason for adjustment</label>
                            <textarea class="le-textarea" id="notes" name="notes" maxlength="5000" placeholder="Optional explanation or internal reference...">{{ old('notes') }}</textarea>
                            @error('notes') <div class="le-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="le-footer">
                        <a href="{{ route('leave.entitlements.index') }}" class="le-btn le-outline">Cancel</a>
                        <button type="submit" class="le-btn le-primary" @disabled($employees->isEmpty() || $leaveTypes->isEmpty())>Save Entitlement</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>