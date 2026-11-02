@php
    $current = $assignment ?? null;
    $selectedEmployee = old('employee_id', $current?->employee_id);
    $selectedDepartment = old('department_id', $current?->department_id);
    $selectedPosition = old('position_id', $current?->position_id);
    $selectedSupervisor = old('supervisor_id', $current?->supervisor_id);
@endphp

<style>
    .ea-form{font-size:16px;color:#243943;width:100%}
    .ea-form *{box-sizing:border-box}
    .ea-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
    .ea-field{display:flex;flex-direction:column;gap:7px;min-width:0}
    .ea-field.full{grid-column:1/-1}
    .ea-field label{font-weight:600}
    .ea-field input,.ea-field select,.ea-field textarea{width:100%;min-height:44px;padding:10px 12px;border:1px solid #ccd6da;border-radius:6px;background:#fff;color:#243943;font:inherit}
    .ea-field textarea{min-height:100px;resize:vertical}
    .ea-field input:focus,.ea-field select:focus,.ea-field textarea:focus{outline:2px solid #32515c33;border-color:#32515c}
    .ea-help{font-size:13px;color:#667780}
    .ea-error{font-size:13px;color:#b42318}
    .ea-actions{display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:22px}
    .ea-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:6px;text-decoration:none;font:inherit;font-weight:600;border:1px solid transparent;cursor:pointer}
    .ea-primary{background:#0d4154;color:#fff}
    .ea-secondary{background:#fff;border-color:#cbd5d9;color:#243943}
    @media(max-width:700px){.ea-grid{grid-template-columns:1fr}.ea-field.full{grid-column:auto}}
</style>

<div class="ea-form">
    @if ($errors->any())
        <div style="background:#fff1f0;border:1px solid #f2b8b5;color:#9f1d18;padding:14px;border-radius:6px;margin-bottom:18px">
            <strong>Please correct the following:</strong>
            <ul style="margin:8px 0 0 20px">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ea-grid">
        <div class="ea-field full">
            <label for="employee_id">Employee <span style="color:#b42318">*</span></label>
            <select id="employee_id" name="employee_id" required>
                <option value="">Select employee</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                        @selected((string) $selectedEmployee === (string) $employee->id)>
                        {{ $employee->employee_number }} — {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
            <span class="ea-help">Only employees available to your company are listed.</span>
            @error('employee_id')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="department_id">Department</label>
            <select id="department_id" name="department_id">
                <option value="">Select department</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}"
                        @selected((string) $selectedDepartment === (string) $department->id)>
                        {{ $department->name }}{{ $department->code ? ' ('.$department->code.')' : '' }}
                    </option>
                @endforeach
            </select>
            @error('department_id')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="position_id">Position</label>
            <select id="position_id" name="position_id">
                <option value="">Select position</option>
                @foreach ($positions as $position)
                    <option value="{{ $position->id }}"
                        @selected((string) $selectedPosition === (string) $position->id)>
                        {{ $position->title }}{{ $position->code ? ' ('.$position->code.')' : '' }}
                    </option>
                @endforeach
            </select>
            @error('position_id')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="employment_type">Employment type</label>
            <select id="employment_type" name="employment_type">
                <option value="">Select type</option>
                @foreach ([
                    'permanent' => 'Permanent',
                    'contract' => 'Contract',
                    'temporary' => 'Temporary',
                    'casual' => 'Casual',
                    'part_time' => 'Part-time',
                    'intern' => 'Intern',
                    'apprentice' => 'Apprentice',
                ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('employment_type', $current?->employment_type ?? '') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('employment_type')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="supervisor_id">Supervisor</label>
            <select id="supervisor_id" name="supervisor_id">
                <option value="">No supervisor selected</option>
                @foreach ($supervisors as $supervisor)
                    <option value="{{ $supervisor->id }}"
                        @selected((string) $selectedSupervisor === (string) $supervisor->id)>
                        {{ $supervisor->employee_number }} — {{ $supervisor->full_name }}
                    </option>
                @endforeach
            </select>
            @error('supervisor_id')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="work_location">Work location</label>
            <input id="work_location" name="work_location" type="text"
                maxlength="255" value="{{ old('work_location', $current?->work_location) }}"
                placeholder="e.g. Nairobi office">
            @error('work_location')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="basic_salary">Basic salary (KES)</label>
            <input id="basic_salary" name="basic_salary" type="number"
                min="0" step="0.01" value="{{ old('basic_salary', $current?->basic_salary) }}"
                placeholder="0.00">
            @error('basic_salary')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="salary_frequency">Salary frequency <span style="color:#b42318">*</span></label>
            <select id="salary_frequency" name="salary_frequency" required>
                @foreach ([
                    'monthly' => 'Monthly',
                    'weekly' => 'Weekly',
                    'bi_weekly' => 'Bi-weekly',
                    'daily' => 'Daily',
                ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('salary_frequency', $current?->salary_frequency ?? 'monthly') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('salary_frequency')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="effective_from">Effective from <span style="color:#b42318">*</span></label>
            <input id="effective_from" name="effective_from" type="date" required
                value="{{ old('effective_from', $current?->effective_from?->format('Y-m-d')) }}">
            @error('effective_from')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field">
            <label for="effective_to">Effective to</label>
            <input id="effective_to" name="effective_to" type="date"
                value="{{ old('effective_to', $current?->effective_to?->format('Y-m-d')) }}">
            <span class="ea-help">Leave blank for an open-ended assignment.</span>
            @error('effective_to')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field full">
            <label for="reason">Reason for assignment</label>
            <input id="reason" name="reason" type="text" maxlength="255"
                value="{{ old('reason', $current?->reason) }}"
                placeholder="e.g. Initial appointment, promotion or transfer">
            @error('reason')<span class="ea-error">{{ $message }}</span>@enderror
        </div>

        <div class="ea-field full">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" maxlength="10000"
                placeholder="Additional assignment information">{{ old('notes', $current?->notes) }}</textarea>
            @error('notes')<span class="ea-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="ea-actions">
        <a class="ea-btn ea-secondary" href="{{ route('employee-assignments.index') }}">Cancel</a>
        <button class="ea-btn ea-primary" type="submit">{{ $submitLabel }}</button>
    </div>
</div>