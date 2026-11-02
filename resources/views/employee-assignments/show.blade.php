<x-app-layout>
<div style="width:100%;padding:20px;font-size:16px;color:#243943">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:22px">
        <div>
            <h1 style="font-size:24px;font-weight:700;color:#0d4154;margin:0">Employee Assignment Details</h1>
            <p style="margin:6px 0 0;color:#667780">
                {{ $assignment->employee?->full_name }} Â· Assignment #{{ $assignment->id }}
            </p>
        </div>
        <div style="display:flex;gap:9px;flex-wrap:wrap">
            <a href="{{ route('employee-assignments.index') }}" style="padding:10px 14px;border:1px solid #ccd6da;border-radius:6px;color:#243943;text-decoration:none">Back to list</a>
            @if ($assignment->status === 'active')
                <a href="{{ route('employee-assignments.edit', $assignment) }}" style="padding:10px 14px;background:#0d4154;color:#fff;border-radius:6px;text-decoration:none">Edit assignment</a>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div style="padding:12px 14px;background:#eaf7ee;color:#17663a;border:1px solid #b8e2c5;border-radius:6px;margin-bottom:16px">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div style="padding:12px 14px;background:#fff1f0;color:#9f1d18;border:1px solid #f2b8b5;border-radius:6px;margin-bottom:16px">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div style="padding:12px 14px;background:#fff1f0;color:#9f1d18;border:1px solid #f2b8b5;border-radius:6px;margin-bottom:16px">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px">
        <section style="background:#fff;border:1px solid #e0e6e8;border-radius:8px;padding:20px">
            <h2 style="font-size:18px;color:#0d4154;margin:0 0 16px">Employee information</h2>
            @foreach ([
                'Employee name' => $assignment->employee?->full_name ?? 'â€”',
                'Employee number' => $assignment->employee?->employee_number ?? 'â€”',
                'Email' => $assignment->employee?->email ?? 'â€”',
                'Phone' => $assignment->employee?->phone ?? 'â€”',
            ] as $label => $value)
                <div style="display:flex;justify-content:space-between;gap:15px;padding:10px 0;border-bottom:1px solid #edf0f1">
                    <span style="color:#667780">{{ $label }}</span>
                    <strong style="text-align:right;overflow-wrap:anywhere">{{ $value }}</strong>
                </div>
            @endforeach
        </section>

        <section style="background:#fff;border:1px solid #e0e6e8;border-radius:8px;padding:20px">
            <h2 style="font-size:18px;color:#0d4154;margin:0 0 16px">Assignment information</h2>
            @foreach ([
                'Department' => $assignment->department?->name ?? 'â€”',
                'Position' => $assignment->position?->title ?? 'â€”',
                'Employment type' => $assignment->employment_type ? ucfirst(str_replace('_', ' ', $assignment->employment_type)) : 'â€”',
                'Supervisor' => $assignment->supervisor?->full_name ?? 'â€”',
                'Work location' => $assignment->work_location ?: 'â€”',
                'Basic salary' => $assignment->basic_salary !== null ? 'KES '.number_format((float)$assignment->basic_salary, 2) : 'â€”',
                'Salary frequency' => ucfirst(str_replace('_', '-', $assignment->salary_frequency)),
                'Status' => $assignment->status_label,
                'Effective from' => $assignment->effective_from?->format('d M Y') ?? 'â€”',
                'Effective to' => $assignment->effective_to?->format('d M Y') ?? 'Open-ended',
                'Reason' => $assignment->reason ?: 'â€”',
            ] as $label => $value)
                <div style="display:flex;justify-content:space-between;gap:15px;padding:10px 0;border-bottom:1px solid #edf0f1">
                    <span style="color:#667780">{{ $label }}</span>
                    <strong style="text-align:right;overflow-wrap:anywhere">{{ $value }}</strong>
                </div>
            @endforeach
            @if ($assignment->notes)
                <div style="padding-top:14px">
                    <div style="color:#667780;margin-bottom:6px">Notes</div>
                    <div style="white-space:pre-wrap">{{ $assignment->notes }}</div>
                </div>
            @endif
        </section>
    </div>

    @if ($assignment->status === 'active')
        <section style="margin-top:18px;background:#fff;border:1px solid #e0e6e8;border-radius:8px;padding:20px">
            <h2 style="font-size:18px;color:#0d4154;margin:0 0 8px">End this assignment</h2>
            <p style="margin:0 0 14px;color:#667780">Ending an assignment preserves its history. It does not delete the employee or previous payroll records.</p>
            <form method="POST" action="{{ route('employee-assignments.end', $assignment) }}" style="display:flex;gap:12px;align-items:end;flex-wrap:wrap">
                @csrf
                @method('PUT')
                <div style="display:flex;flex-direction:column;gap:7px">
                    <label for="effective_to" style="font-weight:600">Last effective date</label>
                    <input id="effective_to" type="date" name="effective_to" required
                        min="{{ $assignment->effective_from?->format('Y-m-d') }}"
                        max="{{ now()->toDateString() }}"
                        value="{{ old('effective_to', now()->toDateString()) }}"
                        style="min-height:43px;padding:9px 12px;border:1px solid #ccd6da;border-radius:6px;font:inherit">
                </div>
                <button type="submit" onclick="return confirm('End this employee assignment? The history will be retained.')" style="padding:11px 16px;background:#9f2d25;color:#fff;border:0;border-radius:6px;font:inherit;font-weight:600;cursor:pointer">End Assignment</button>
            </form>
        </section>
    @endif
</div>
</x-app-layout>
