<x-app-layout title="Edit Salary Structure">

    <style>
        .ss-edit-page {
            --ss-primary: #0d4154;
            --ss-primary-dark: #083344;
            --ss-primary-light: #e8f1f4;
            --ss-border: #dbe4e8;
            --ss-muted: #64748b;
            --ss-success: #15803d;
            --ss-danger: #b91c1c;
            --ss-warning: #b45309;
            font-size: 16px;
            color: #17202a;
        }

        .ss-edit-page * {
            box-sizing: border-box;
        }

        .ss-container {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 18px 20px 30px;
        }

        .ss-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
            margin-bottom: 10px;
            color: var(--ss-muted);
            font-size: 14px;
        }

        .ss-breadcrumb a {
            color: var(--ss-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .ss-breadcrumb a:hover {
            text-decoration: underline;
        }

        .ss-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .ss-title-wrap {
            min-width: 0;
        }

        .ss-title {
            margin: 0;
            color: var(--ss-primary);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
        }

        .ss-subtitle {
            margin: 6px 0 0;
            color: var(--ss-muted);
            line-height: 1.5;
        }

        .ss-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .ss-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .ss-btn-primary {
            color: #fff;
            background: var(--ss-primary);
            border-color: var(--ss-primary);
        }

        .ss-btn-primary:hover {
            background: var(--ss-primary-dark);
        }

        .ss-btn-secondary {
            color: #334155;
            background: #fff;
            border-color: var(--ss-border);
        }

        .ss-btn-secondary:hover {
            background: #f8fafc;
        }

        .ss-btn-danger {
            color: #fff;
            background: var(--ss-danger);
            border-color: var(--ss-danger);
        }

        .ss-btn-danger:hover {
            background: #991b1b;
        }

        .ss-icon {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
        }

        .ss-alert {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 9px;
            border: 1px solid;
            line-height: 1.5;
        }

        .ss-alert-success {
            color: #166534;
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .ss-alert-danger {
            color: #991b1b;
            background: #fef2f2;
            border-color: #fecaca;
        }

        .ss-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 16px;
            align-items: start;
        }

        .ss-card {
            background: #fff;
            border: 1px solid var(--ss-border);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(15, 23, 42, .05);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .ss-card:last-child {
            margin-bottom: 0;
        }

        .ss-card-header {
            padding: 14px 16px;
            border-bottom: 1px solid var(--ss-border);
            background: linear-gradient(180deg, #fff, #fbfdfe);
        }

        .ss-card-title {
            margin: 0;
            color: var(--ss-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .ss-card-subtitle {
            margin: 3px 0 0;
            color: var(--ss-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .ss-card-body {
            padding: 16px;
        }

        .ss-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .ss-field {
            min-width: 0;
        }

        .ss-field-full {
            grid-column: 1 / -1;
        }

        .ss-field label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .ss-required {
            color: var(--ss-danger);
        }

        .ss-input,
        .ss-select,
        .ss-textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #17202a;
            font-size: 15px;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .ss-input,
        .ss-select {
            height: 42px;
            padding: 9px 11px;
        }

        .ss-textarea {
            min-height: 120px;
            padding: 10px 11px;
            resize: vertical;
            line-height: 1.55;
        }

        .ss-input:focus,
        .ss-select:focus,
        .ss-textarea:focus {
            border-color: var(--ss-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .ss-help {
            margin-top: 5px;
            color: var(--ss-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .ss-error {
            margin-top: 5px;
            color: var(--ss-danger);
            font-size: 12px;
            font-weight: 600;
        }

        .ss-status-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .ss-status-option {
            position: relative;
        }

        .ss-status-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .ss-status-label {
            display: block;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            background: #fff;
            transition: .18s ease;
        }

        .ss-status-label strong {
            display: block;
            color: #334155;
            font-size: 14px;
        }

        .ss-status-label span {
            display: block;
            margin-top: 3px;
            color: var(--ss-muted);
            font-size: 12px;
        }

        .ss-status-option input:checked + .ss-status-label {
            border-color: var(--ss-primary);
            background: var(--ss-primary-light);
            box-shadow: 0 0 0 2px rgba(13, 65, 84, .08);
        }

        .ss-status-option input:checked + .ss-status-label strong {
            color: var(--ss-primary);
        }

        .ss-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--ss-border);
        }

        .ss-info-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .ss-info-list li {
            position: relative;
            padding-left: 21px;
            margin-bottom: 13px;
            color: #475569;
            font-size: 13px;
            line-height: 1.55;
        }

        .ss-info-list li:last-child {
            margin-bottom: 0;
        }

        .ss-info-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            top: 0;
            color: var(--ss-primary);
            font-weight: 900;
        }

        .ss-summary {
            display: grid;
            gap: 10px;
        }

        .ss-summary-item {
            padding: 10px 11px;
            background: #f8fafc;
            border: 1px solid #e6edf1;
            border-radius: 7px;
        }

        .ss-summary-label {
            color: var(--ss-muted);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .ss-summary-value {
            margin-top: 3px;
            color: var(--ss-primary);
            font-size: 14px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .ss-warning {
            padding: 11px 12px;
            border-radius: 8px;
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fde68a;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 950px) {
            .ss-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 680px) {
            .ss-container {
                padding: 14px 12px 24px;
            }

            .ss-header {
                flex-direction: column;
            }

            .ss-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .ss-form-grid {
                grid-template-columns: 1fr;
            }

            .ss-field-full {
                grid-column: auto;
            }

            .ss-status-options {
                grid-template-columns: 1fr;
            }

            .ss-form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .ss-form-footer .ss-btn {
                width: 100%;
            }
        }
    </style>

    <div class="ss-edit-page">
        <div class="ss-container">

            {{-- Breadcrumb --}}
            <div class="ss-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('salary-structures.index') }}">Salary Structures</a>
                <span>/</span>
                <a href="{{ route('salary-structures.show', $salaryStructure) }}">
                    {{ $salaryStructure->name }}
                </a>
                <span>/</span>
                <span>Edit</span>
            </div>

            {{-- Header --}}
            <div class="ss-header">

                <div class="ss-title-wrap">
                    <h1 class="ss-title">Edit Salary Structure</h1>

                    <p class="ss-subtitle">
                        Update the basic configuration for
                        <strong>{{ $salaryStructure->name }}</strong>.
                    </p>
                </div>

                <div class="ss-actions">

                    <a href="{{ route('salary-structures.show', $salaryStructure) }}"
                       class="ss-btn ss-btn-secondary">

                        <svg class="ss-icon"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="M19 12H5"/>
                            <path d="M12 19l-7-7 7-7"/>
                        </svg>

                        View Structure
                    </a>

                </div>

            </div>

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="ss-alert ss-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="ss-alert ss-alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation errors --}}
            @if($errors->any())
                <div class="ss-alert ss-alert-danger">

                    <strong>Please correct the following errors:</strong>

                    <ul style="margin:7px 0 0 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <div class="ss-layout">

                {{-- Main form --}}
                <div>

                    <div class="ss-card">

                        <div class="ss-card-header">
                            <h2 class="ss-card-title">Structure Information</h2>

                            <p class="ss-card-subtitle">
                                Update the name, code, effective date, status and description.
                            </p>
                        </div>

                        <div class="ss-card-body">

                            <form method="POST"
                                  action="{{ route('salary-structures.update', $salaryStructure) }}">

                                @csrf
                                @method('PUT')

                                <div class="ss-form-grid">

                                    {{-- Name --}}
                                    <div class="ss-field">

                                        <label for="name">
                                            Structure Name
                                            <span class="ss-required">*</span>
                                        </label>

                                        <input type="text"
                                               name="name"
                                               id="name"
                                               class="ss-input"
                                               value="{{ old('name', $salaryStructure->name) }}"
                                               maxlength="255"
                                               required
                                               autofocus>

                                        @error('name')
                                            <div class="ss-error">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    {{-- Code --}}
                                    <div class="ss-field">

                                        <label for="code">
                                            Structure Code
                                            <span class="ss-required">*</span>
                                        </label>

                                        <input type="text"
                                               name="code"
                                               id="code"
                                               class="ss-input"
                                               value="{{ old('code', $salaryStructure->code) }}"
                                               maxlength="50"
                                               required>

                                        <div class="ss-help">
                                            Use a short unique code, for example:
                                            MONTHLY, MANAGEMENT, STAFF.
                                        </div>

                                        @error('code')
                                            <div class="ss-error">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    {{-- Effective date --}}
                                    <div class="ss-field">

                                        <label for="effective_date">
                                            Effective Date
                                        </label>

                                        <input type="date"
                                               name="effective_date"
                                               id="effective_date"
                                               class="ss-input"
                                               value="{{ old(
                                                   'effective_date',
                                                   $salaryStructure->effective_date?->format('Y-m-d')
                                               ) }}">

                                        <div class="ss-help">
                                            The date from which this salary structure becomes applicable.
                                        </div>

                                        @error('effective_date')
                                            <div class="ss-error">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    {{-- Status --}}
                                    <div class="ss-field">

                                        <label>
                                            Status
                                            <span class="ss-required">*</span>
                                        </label>

                                        @php
                                            $currentStatus = old(
                                                'status',
                                                $salaryStructure->status ?? 'active'
                                            );
                                        @endphp

                                        <div class="ss-status-options">

                                            <div class="ss-status-option">

                                                <input type="radio"
                                                       name="status"
                                                       id="status_active"
                                                       value="active"
                                                       {{ $currentStatus === 'active' ? 'checked' : '' }}>

                                                <label for="status_active"
                                                       class="ss-status-label">

                                                    <strong>Active</strong>

                                                    <span>
                                                        Available for employee assignment.
                                                    </span>

                                                </label>

                                            </div>

                                            <div class="ss-status-option">

                                                <input type="radio"
                                                       name="status"
                                                       id="status_inactive"
                                                       value="inactive"
                                                       {{ $currentStatus === 'inactive' ? 'checked' : '' }}>

                                                <label for="status_inactive"
                                                       class="ss-status-label">

                                                    <strong>Inactive</strong>

                                                    <span>
                                                        Retained for historical records.
                                                    </span>

                                                </label>

                                            </div>

                                        </div>

                                        @error('status')
                                            <div class="ss-error">{{ $message }}</div>
                                        @enderror

                                    </div>

                                    {{-- Description --}}
                                    <div class="ss-field ss-field-full">

                                        <label for="description">
                                            Description
                                        </label>

                                        <textarea name="description"
                                                  id="description"
                                                  class="ss-textarea"
                                                  maxlength="2000"
                                                  placeholder="Describe who this salary structure applies to or any relevant payroll notes...">{{ old('description', $salaryStructure->description) }}</textarea>

                                        @error('description')
                                            <div class="ss-error">{{ $message }}</div>
                                        @enderror

                                    </div>

                                </div>

                                {{-- Form footer --}}
                                <div class="ss-form-footer">

                                    <a href="{{ route('salary-structures.show', $salaryStructure) }}"
                                       class="ss-btn ss-btn-secondary">
                                        Cancel
                                    </a>

                                    <button type="submit"
                                            class="ss-btn ss-btn-primary">

                                        <svg class="ss-icon"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                                            <path d="M17 21v-8H7v8"/>
                                            <path d="M7 3v5h8"/>
                                        </svg>

                                        Save Changes
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

                {{-- Sidebar --}}
                <aside>

                    <div class="ss-card">

                        <div class="ss-card-header">
                            <h2 class="ss-card-title">Current Structure</h2>

                            <p class="ss-card-subtitle">
                                Existing configuration summary.
                            </p>
                        </div>

                        <div class="ss-card-body">

                            <div class="ss-summary">

                                <div class="ss-summary-item">
                                    <div class="ss-summary-label">Name</div>
                                    <div class="ss-summary-value">
                                        {{ $salaryStructure->name }}
                                    </div>
                                </div>

                                <div class="ss-summary-item">
                                    <div class="ss-summary-label">Code</div>
                                    <div class="ss-summary-value">
                                        {{ $salaryStructure->code }}
                                    </div>
                                </div>

                                <div class="ss-summary-item">
                                    <div class="ss-summary-label">Components</div>
                                    <div class="ss-summary-value">
                                        {{ $salaryStructure->structureComponents->count() }}
                                    </div>
                                </div>

                                <div class="ss-summary-item">
                                    <div class="ss-summary-label">Employees</div>
                                    <div class="ss-summary-value">
                                        {{ $salaryStructure->employeeSalaryStructures->count() }}
                                    </div>
                                </div>

                                <div class="ss-summary-item">
                                    <div class="ss-summary-label">Effective Date</div>
                                    <div class="ss-summary-value">
                                        {{ $salaryStructure->effective_date?->format('d M Y') ?? 'Not set' }}
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="ss-card">

                        <div class="ss-card-header">
                            <h2 class="ss-card-title">What You Can Configure</h2>

                            <p class="ss-card-subtitle">
                                Salary components are managed separately.
                            </p>
                        </div>

                        <div class="ss-card-body">

                            <ul class="ss-info-list">

                                <li>
                                    Basic salary and recurring earnings.
                                </li>

                                <li>
                                    House, commuter and other allowances.
                                </li>

                                <li>
                                    Employee deductions and statutory contributions.
                                </li>

                                <li>
                                    Employer contributions and payroll costs.
                                </li>

                                <li>
                                    Taxable and non-taxable components.
                                </li>

                                <li>
                                    Pensionable and non-pensionable components.
                                </li>

                            </ul>

                        </div>

                    </div>

                    @if($salaryStructure->employeeSalaryStructures->count())

                        <div class="ss-warning">
                            <strong>Employee assignments exist.</strong>

                            Changing the structure status or configuration can affect future
                            payroll processing. Historical employee salary assignments should
                            be preserved rather than deleted.
                        </div>

                    @endif

                </aside>

            </div>

        </div>
    </div>

</x-app-layout>