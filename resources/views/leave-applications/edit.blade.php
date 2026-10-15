<x-app-layout title="Edit Leave Application">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #647983;
        }

        .leave-page { max-width:1200px; margin:0 auto; padding:16px 20px 28px; color:var(--kp-text); font-size:16px; }
        .leave-hero { padding:23px 25px; margin-bottom:18px; border-radius:14px; color:#fff; background:linear-gradient(120deg,#092f3d,#0d4154,#1b718e); box-shadow:0 8px 22px rgba(13,65,84,.13); }
        .leave-hero h1 { margin:0 0 6px; font-size:24px; font-weight:750; }
        .leave-hero p { margin:0; color:#dcecf1; font-size:14px; }
        .leave-card { overflow:hidden; border:1px solid var(--kp-border); border-radius:13px; background:#fff; box-shadow:0 4px 15px rgba(19,54,67,.045); }
        .leave-card-heading { padding:17px 20px; border-bottom:1px solid var(--kp-border); background:linear-gradient(100deg,#f4f9fb,#fff); }
        .leave-card-heading h2 { margin:0; font-size:17px; font-weight:750; }
        .leave-card-body { padding:22px 20px; }
        .leave-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px 20px; }
        .leave-field label { display:block; margin-bottom:7px; color:#344f5a; font-size:14px; font-weight:750; }
        .leave-field input,.leave-field textarea { width:100%; min-height:44px; padding:10px 12px; border:1px solid #cbdbe1; border-radius:8px; background:#fff; color:var(--kp-text); font:inherit; font-size:15px; outline:none; }
        .leave-field textarea { min-height:115px; resize:vertical; }
        .leave-field input:focus,.leave-field textarea:focus { border-color:#1b718e; box-shadow:0 0 0 3px rgba(27,113,142,.10); }
        .leave-readonly { padding:11px 12px; border:1px solid #e0e9ed; border-radius:8px; background:#f5f9fa; font-size:15px; }
        .leave-help { display:block; margin-top:6px; color:var(--kp-muted); font-size:13px; }
        .leave-error { margin-top:6px; color:#b42332; font-size:13px; }
        .field-full { grid-column:1/-1; }
        .leave-alert { margin-bottom:16px; padding:13px 16px; border:1px solid #f2c6ca; border-radius:9px; color:#9f2633; background:#fff1f2; }
        .leave-actions { display:flex; justify-content:flex-end; flex-wrap:wrap; gap:10px; padding-top:20px; margin-top:22px; border-top:1px solid #eaf0f2; }
        .leave-btn { display:inline-flex; align-items:center; justify-content:center; min-height:43px; padding:10px 17px; border:1px solid #d8e4e8; border-radius:9px; background:#fff; color:#0d4154; font-size:15px; font-weight:750; text-decoration:none; cursor:pointer; }
        .leave-btn-primary { border-color:#0d4154; background:#0d4154; color:#fff; }
        @media(max-width:700px) { .leave-page{padding:12px 10px 22px}.leave-grid{grid-template-columns:1fr}.field-full{grid-column:auto}.leave-card-body{padding:16px 14px}.leave-hero{padding:19px}.leave-hero h1{font-size:22px} }
    </style>

    <div class="leave-page">
        <section class="leave-hero">
            <h1>Edit Leave Application</h1>
            <p>Update the dates, requested days, and notes while the application is pending.</p>
        </section>

        @if ($errors->any())
            <div class="leave-alert">
                <strong>Please correct the following:</strong>
                <ul style="margin:7px 0 0;padding-left:22px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('leave.applications.update', $leaveApplication) }}">
            @csrf
            @method('PUT')

            <section class="leave-card">
                <div class="leave-card-heading">
                    <h2>Application information</h2>
                </div>

                <div class="leave-card-body">
                    <div class="leave-grid">
                        <div class="leave-field">
                            <label>Employee</label>
                            <div class="leave-readonly">
                                {{ $leaveApplication->employee?->employee_number }}
                                —
                                {{ $leaveApplication->employee?->first_name }}
                                {{ $leaveApplication->employee?->middle_name }}
                                {{ $leaveApplication->employee?->last_name }}
                            </div>
                            <span class="leave-help">The employee cannot be changed after submission.</span>
                        </div>

                        <div class="leave-field">
                            <label>Leave type</label>
                            <div class="leave-readonly">
                                {{ $leaveApplication->leaveType?->name ?? 'Leave type unavailable' }}
                                · {{ $leaveApplication->is_unpaid ? 'Unpaid' : 'Paid' }}
                            </div>
                            <span class="leave-help">The leave type and paid/unpaid classification cannot be changed here.</span>
                        </div>

                        <div class="leave-field">
                            <label for="start_date">Start date <span style="color:#b42332">*</span></label>
                            <input type="date"
                                   id="start_date"
                                   name="start_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('start_date', $leaveApplication->start_date?->format('Y-m-d')) }}"
                                   required>
                            @error('start_date')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field">
                            <label for="end_date">End date <span style="color:#b42332">*</span></label>
                            <input type="date"
                                   id="end_date"
                                   name="end_date"
                                   min="{{ old('start_date', $leaveApplication->start_date?->format('Y-m-d')) }}"
                                   value="{{ old('end_date', $leaveApplication->end_date?->format('Y-m-d')) }}"
                                   required>
                            @error('end_date')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field">
                            <label for="requested_days">Requested leave days <span style="color:#b42332">*</span></label>
                            <input type="number"
                                   id="requested_days"
                                   name="requested_days"
                                   min="0.01"
                                   max="366"
                                   step="0.01"
                                   value="{{ old('requested_days', $leaveApplication->requested_days) }}"
                                   required>
                            @error('requested_days')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field field-full">
                            <label for="reason">Reason for leave <span style="color:#b42332">*</span></label>
                            <textarea id="reason" name="reason" maxlength="5000" required>{{ old('reason', $leaveApplication->reason) }}</textarea>
                            @error('reason')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field field-full">
                            <label for="handover_notes">Handover notes</label>
                            <textarea id="handover_notes" name="handover_notes" maxlength="5000">{{ old('handover_notes', $leaveApplication->handover_notes) }}</textarea>
                            @error('handover_notes')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="leave-actions">
                        <a href="{{ route('leave.applications.show', $leaveApplication) }}"
                           class="leave-btn">Cancel</a>
                        <button type="submit" class="leave-btn leave-btn-primary">
                            Save Changes
                        </button>
                    </div>
                </div>
            </section>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const start = document.getElementById('start_date');
            const end = document.getElementById('end_date');

            start.addEventListener('change', function () {
                end.min = start.value;

                if (end.value && end.value < start.value) {
                    end.value = start.value;
                }
            });
        });
    </script>
</x-app-layout>
