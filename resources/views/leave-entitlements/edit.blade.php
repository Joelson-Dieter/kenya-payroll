<x-app-layout title="Edit Leave Entitlement">
    <style>
        :root { --kp-primary:#0d4154; --kp-dark:#092f3d; --kp-accent:#1b718e; --kp-border:#d8e4e8; --kp-text:#17313b; --kp-muted:#6c8189; --kp-danger:#c0394b; }
        .le-page { width:100%; max-width:1450px; margin:0 auto; padding:8px 12px 28px; color:var(--kp-text); font-size:16px; }
        .le-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:20px; padding:23px; border-radius:15px; color:#fff; background:linear-gradient(120deg,var(--kp-dark),var(--kp-primary),#1b718e); box-shadow:0 8px 24px #0d41541c; }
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
        .le-input,.le-textarea { display:block; width:100%; min-height:44px; padding:10px 12px; border:1px solid #cedde2; border-radius:8px; background:#fff; color:var(--kp-text); font-size:14px; outline:none; }
        .le-input:focus,.le-textarea:focus { border-color:var(--kp-accent); box-shadow:0 0 0 3px #1b718e18; }
        .le-textarea { min-height:110px; resize:vertical; }
        .le-readonly { min-height:44px; display:flex; align-items:center; padding:10px 12px; border:1px solid #e0e9ec; border-radius:8px; background:#f5f8fa; font-size:14px; font-weight:650; }
        .le-help { display:block; margin-top:6px; color:var(--kp-muted); font-size:12px; line-height:1.5; }
        .le-error { margin-top:5px; color:var(--kp-danger); font-size:12px; }
        .le-footer { display:flex; justify-content:flex-end; gap:9px; flex-wrap:wrap; margin-top:23px; padding-top:20px; border-top:1px solid #e8eff2; }
        .le-alert { margin-bottom:18px; padding:13px 16px; border:1px solid #f0c5cc; border-radius:9px; color:#9b2637; background:#fff0f2; font-size:14px; }
        @media(max-width:650px) { .le-page { padding:5px 3px 20px; } .le-grid { grid-template-columns:1fr; } .le-field.full { grid-column:auto; } .le-panel-body { padding:16px; } .le-header { padding:18px; } }
    </style>

    @php
        $employee = $entitlement->employee;
        $leaveType = $entitlement->leaveType;
        $employeeName = trim(($employee->first_name ?? '').' '.($employee->middle_name ?? '').' '.($employee->last_name ?? ''));
    @endphp

    <div class="le-page">
        <div class="le-header">
            <div>
                <h1>Edit Leave Entitlement</h1>
                <p>Update allocated days, carry-forward days and adjustments.</p>
            </div>
            <a href="{{ route('leave.entitlements.show', $entitlement) }}" class="le-btn le-light">← Entitlement Details</a>
        </div>

        @if($errors->any())
            <div class="le-alert">Please correct the highlighted fields. {{ $errors->first() }}</div>
        @endif

        <section class="le-panel">
            <div class="le-panel-head">
                <h2>Allocation details</h2>
                <p>The employee, leave type and year are fixed for this record.</p>
            </div>
            <div class="le-panel-body">
                <form method="POST" action="{{ route('leave.entitlements.update', $entitlement) }}">
                    @csrf
                    @method('PUT')

                    <div class="le-grid">
                        <div class="le-field">
                            <label>Employee</label>
                            <div class="le-readonly">{{ $employeeName ?: 'Employee unavailable' }} @if($employee?->employee_number) — {{ $employee->employee_number }} @endif</div>
                        </div>

                        <div class="le-field">
                            <label>Leave type</label>
                            <div class="le-readonly">{{ $leaveType->name ?? 'Leave type unavailable' }} @if($leaveType?->code) ({{ $leaveType->code }}) @endif</div>
                        </div>

                        <div class="le-field">
                            <label>Entitlement year</label>
                            <div class="le-readonly">{{ $entitlement->entitlement_year }}</div>
                        </div>

                        <div class="le-field">
                            <label for="entitled_days">Entitled days <span style="color:#c0394b">*</span></label>
                            <input class="le-input" type="number" id="entitled_days" name="entitled_days" min="0" max="366" step="0.01" required value="{{ old('entitled_days', $entitlement->entitled_days) }}">
                            @error('entitled_days') <div class="le-error">{{ $message }}</div> @enderror
                        </div>

                        <div class="le-field">
                            <label for="carry_forward_days">Carry-forward days</label>
                            <input class="le-input" type="number" id="carry_forward_days" name="carry_forward_days" min="0" max="366" step="0.01" value="{{ old('carry_forward_days', $entitlement->carry_forward_days) }}">
                            @error('carry_forward_days') <div class="le-error">{{ $message }}</div> @enderror
                            <span class="le-help">
                                @if($leaveType?->carry_forward_allowed)
                                    Carry-forward is allowed for this leave type.
                                    @if($leaveType->max_carry_forward_days !== null)
                                        Maximum: {{ number_format((float) $leaveType->max_carry_forward_days, 2) }} days.
                                    @endif
                                @else
                                    Carry-forward is not allowed for this leave type. Keep this value at zero.
                                @endif
                            </span>
                        </div>

                        <div class="le-field">
                            <label for="adjustment_days">Adjustment days</label>
                            <input class="le-input" type="number" id="adjustment_days" name="adjustment_days" min="-366" max="366" step="0.01" value="{{ old('adjustment_days', $entitlement->adjustment_days) }}">
                            @error('adjustment_days') <div class="le-error">{{ $message }}</div> @enderror
                            <span class="le-help">Positive values add days; negative values deduct days.</span>
                        </div>

                        <div class="le-field full">
                            <label for="notes">Notes / reason for adjustment</label>
                            <textarea class="le-textarea" id="notes" name="notes" maxlength="5000" placeholder="Record the reason for this change...">{{ old('notes', $entitlement->notes) }}</textarea>
                            @error('notes') <div class="le-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="le-footer">
                        <a href="{{ route('leave.entitlements.show', $entitlement) }}" class="le-btn le-outline">Cancel</a>
                        <button type="submit" class="le-btn le-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>