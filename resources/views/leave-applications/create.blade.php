<x-app-layout title="New Leave Application">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1b718e;
            --kp-border: #d8e4e8;
            --kp-text: #17313b;
            --kp-muted: #647983;
        }

        .leave-page {
            max-width: 1300px;
            width: 100%;
            margin: 0 auto;
            padding: 16px 20px 30px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .leave-hero {
            padding: 23px 25px;
            color: white;
            background: linear-gradient(120deg, var(--kp-primary-dark), var(--kp-primary), #1b718e);
            border-radius: 14px;
            margin-bottom: 18px;
            box-shadow: 0 8px 22px rgba(13,65,84,.13);
        }

        .leave-hero h1 {
            margin: 0 0 6px;
            font-size: 25px;
            font-weight: 750;
        }

        .leave-hero p {
            margin: 0;
            color: #dcecf1;
            font-size: 15px;
        }

        .leave-card {
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(19,54,67,.045);
            overflow: hidden;
            margin-bottom: 17px;
        }

        .leave-card-heading {
            padding: 17px 20px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(100deg, #f4f9fb, #fff);
        }

        .leave-card-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 750;
        }

        .leave-card-heading p {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .leave-card-body {
            padding: 22px 20px;
        }

        .leave-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 20px;
        }

        .leave-field label {
            display: block;
            margin-bottom: 7px;
            color: #344f5a;
            font-size: 14px;
            font-weight: 750;
        }

        .leave-field input,
        .leave-field select,
        .leave-field textarea {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #cbdbe1;
            border-radius: 8px;
            background: #fff;
            color: var(--kp-text);
            font: inherit;
            font-size: 15px;
            outline: none;
        }

        .leave-field textarea {
            min-height: 115px;
            resize: vertical;
        }

        .leave-field input:focus,
        .leave-field select:focus,
        .leave-field textarea:focus {
            border-color: var(--kp-accent);
            box-shadow: 0 0 0 3px rgba(27,113,142,.10);
        }

        .leave-help {
            display: block;
            margin-top: 6px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .leave-error {
            margin-top: 6px;
            color: #b42332;
            font-size: 13px;
        }

        .leave-field-full {
            grid-column: 1 / -1;
        }

        .leave-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 20px;
            margin-top: 22px;
            border-top: 1px solid #eaf0f2;
        }

        .leave-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
        }

        .leave-btn-primary {
            background: var(--kp-primary);
            color: #fff;
        }

        .leave-btn-primary:hover {
            background: var(--kp-primary-dark);
        }

        .leave-btn-outline {
            background: #fff;
            border-color: var(--kp-border);
            color: var(--kp-primary);
        }

        .leave-btn-outline:hover {
            background: var(--kp-primary-soft);
        }

        .leave-notice {
            padding: 13px 15px;
            border: 1px solid #c8e1eb;
            border-radius: 9px;
            background: #f0f8fb;
            color: #25596b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 19px;
        }

        @media(max-width: 700px) {
            .leave-page { padding: 12px 10px 22px; }
            .leave-grid { grid-template-columns: 1fr; }
            .leave-field-full { grid-column: auto; }
            .leave-card-body { padding: 16px 14px; }
            .leave-hero { padding: 19px; }
            .leave-hero h1 { font-size: 22px; }
        }
    </style>

    <div class="leave-page">
        <section class="leave-hero">
            <h1>New Leave Application</h1>
            <p>Record an employee's leave request for review and approval.</p>
        </section>

        @if ($errors->any())
            <div role="alert"
                 style="margin-bottom:16px;padding:14px 17px;border:1px solid #f2c6ca;border-radius:9px;background:#fff1f2;color:#9f2633">
                <strong>Please correct the following:</strong>
                <ul style="margin:7px 0 0;padding-left:22px">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('leave.applications.store') }}"
              enctype="multipart/form-data">
            @csrf

            <section class="leave-card">
                <div class="leave-card-heading">
                    <h2>Employee and leave details</h2>
                    <p>Select the employee and the leave category for this request.</p>
                </div>

                <div class="leave-card-body">
                    <div class="leave-grid">
                        <div class="leave-field">
                            <label for="employee_id">Employee <span style="color:#b42332">*</span></label>
                            <select name="employee_id" id="employee_id" required>
                                <option value="">Select employee</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        @selected((string) old('employee_id') === (string) $employee->id)>
                                        {{ $employee->employee_number ? $employee->employee_number . ' — ' : '' }}
                                        {{ $employee->first_name }}
                                        {{ $employee->middle_name }}
                                        {{ $employee->last_name }}
                                        {{ $employee->other_name ? ' ' . $employee->other_name : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field">
                            <label for="leave_type_id">Leave type <span style="color:#b42332">*</span></label>
                            <select name="leave_type_id" id="leave_type_id" required>
                                <option value="">Select leave type</option>
                                @foreach ($leaveTypes as $leaveType)
                                    <option value="{{ $leaveType->id }}"
                                        @selected((string) old('leave_type_id') === (string) $leaveType->id)>
                                        {{ $leaveType->name }}
                                        ({{ $leaveType->code }})
                                        — {{ $leaveType->is_paid ? 'Paid' : 'Unpaid' }}
                                        {{ $leaveType->requires_documentation ? '— Document required' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('leave_type_id')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                            <span class="leave-help">The paid or unpaid classification comes from the selected leave type.</span>
                        </div>

                        <div class="leave-field">
                            <label for="start_date">Start date <span style="color:#b42332">*</span></label>
                            <input type="date"
                                   name="start_date"
                                   id="start_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('start_date') }}"
                                   required>
                            @error('start_date')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field">
                            <label for="end_date">End date <span style="color:#b42332">*</span></label>
                            <input type="date"
                                   name="end_date"
                                   id="end_date"
                                   min="{{ old('start_date', now()->toDateString()) }}"
                                   value="{{ old('end_date') }}"
                                   required>
                            @error('end_date')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field">
                            <label for="requested_days">Requested leave days <span style="color:#b42332">*</span></label>
                            <input type="number"
                                   name="requested_days"
                                   id="requested_days"
                                   min="0.01"
                                   max="366"
                                   step="0.01"
                                   value="{{ old('requested_days') }}"
                                   placeholder="e.g. 5"
                                   required>
                            @error('requested_days')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                            <span class="leave-help">Enter the actual leave days requested according to your organisation's leave policy.</span>
                        </div>

                        <div class="leave-field">
                            <label for="attachment">Supporting document</label>
                            <input type="file"
                                   name="attachment"
                                   id="attachment"
                                   accept=".pdf,.jpg,.jpeg,.png">
                            @error('attachment')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                            <span class="leave-help">PDF, JPG or PNG; maximum 5 MB. Required for leave types configured to require documentation.</span>
                        </div>

                        <div class="leave-field leave-field-full">
                            <label for="reason">Reason for leave <span style="color:#b42332">*</span></label>
                            <textarea name="reason"
                                      id="reason"
                                      rows="4"
                                      maxlength="5000"
                                      required
                                      placeholder="Explain the reason for the leave request...">{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="leave-field leave-field-full">
                            <label for="handover_notes">Handover notes</label>
                            <textarea name="handover_notes"
                                      id="handover_notes"
                                      rows="3"
                                      maxlength="5000"
                                      placeholder="Describe work handover arrangements, cover arrangements, or pending tasks...">{{ old('handover_notes') }}</textarea>
                            @error('handover_notes')
                                <div class="leave-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="leave-notice" style="margin-top:20px;margin-bottom:0">
                        <strong>Before submitting:</strong>
                        the application must fall within one calendar year, start today or later, and not overlap another pending or approved leave application for the employee. Paid leave is also checked against the available leave balance.
                    </div>

                    <div class="leave-actions">
                        <a href="{{ route('leave.applications.index') }}"
                           class="leave-btn leave-btn-outline">
                            Cancel
                        </a>

                        <button type="submit" class="leave-btn leave-btn-primary">
                            Submit for Review
                        </button>
                    </div>
                </div>
            </section>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');

            startDate.addEventListener('change', function () {
                endDate.min = startDate.value || '{{ now()->toDateString() }}';

                if (endDate.value && endDate.value < startDate.value) {
                    endDate.value = startDate.value;
                }
            });

            endDate.addEventListener('change', function () {
                if (startDate.value && endDate.value < startDate.value) {
                    endDate.setCustomValidity('The end date must be on or after the start date.');
                } else {
                    endDate.setCustomValidity('');
                }
            });
        });
    </script>
</x-app-layout>
