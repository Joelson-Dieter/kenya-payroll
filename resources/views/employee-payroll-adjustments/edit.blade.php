<x-app-layout title="Edit Employee Payroll Adjustment">

    <style>
        .epa-edit-page {
            --epa-primary: #0d4154;
            --epa-primary-dark: #093342;
            --epa-primary-soft: #eaf3f6;
            --epa-border: #d9e4e8;
            --epa-text: #1f2937;
            --epa-muted: #64748b;
            --epa-success: #166534;
            --epa-success-bg: #dcfce7;
            --epa-danger: #991b1b;
            --epa-danger-bg: #fee2e2;
            --epa-warning: #92400e;
            --epa-warning-bg: #fef3c7;

            font-size: 16px;
            color: var(--epa-text);
        }

        .epa-edit-page *,
        .epa-edit-page *::before,
        .epa-edit-page *::after {
            box-sizing: border-box;
        }

        .epa-container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 16px 18px 30px;
        }

        .epa-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .epa-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: var(--epa-muted);
            font-size: 14px;
        }

        .epa-breadcrumb a {
            color: var(--epa-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .epa-breadcrumb a:hover {
            text-decoration: underline;
        }

        .epa-title {
            margin: 0;
            color: var(--epa-primary);
            font-size: 24px;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .epa-subtitle {
            margin: 4px 0 0;
            color: var(--epa-muted);
            font-size: 15px;
        }

        .epa-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .epa-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: all .18s ease;
            white-space: nowrap;
        }

        .epa-btn-primary {
            color: #fff;
            background: var(--epa-primary);
            border-color: var(--epa-primary);
        }

        .epa-btn-primary:hover {
            color: #fff;
            background: var(--epa-primary-dark);
            border-color: var(--epa-primary-dark);
        }

        .epa-btn-secondary {
            color: var(--epa-primary);
            background: #fff;
            border-color: var(--epa-border);
        }

        .epa-btn-secondary:hover {
            background: var(--epa-primary-soft);
            border-color: #b9cfd7;
        }

        .epa-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, .75fr);
            gap: 16px;
            align-items: start;
        }

        .epa-card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--epa-border);
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(13, 65, 84, .07);
        }

        .epa-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--epa-primary), #3d7c91);
        }

        .epa-card-header {
            padding: 15px 17px;
            border-bottom: 1px solid var(--epa-border);
        }

        .epa-card-title {
            margin: 0;
            color: var(--epa-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .epa-card-subtitle {
            margin: 3px 0 0;
            color: var(--epa-muted);
            font-size: 14px;
        }

        .epa-card-body {
            padding: 17px;
        }

        .epa-section-title {
            margin: 0 0 10px;
            padding-bottom: 7px;
            color: var(--epa-primary);
            border-bottom: 1px solid var(--epa-border);
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .epa-section + .epa-section {
            margin-top: 22px;
        }

        .epa-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .epa-field {
            min-width: 0;
        }

        .epa-field.full {
            grid-column: 1 / -1;
        }

        .epa-label {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-size: 15px;
            font-weight: 750;
        }

        .epa-required {
            color: #b91c1c;
        }

        .epa-help {
            margin-top: 4px;
            color: var(--epa-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .epa-input,
        .epa-select,
        .epa-textarea {
            display: block;
            width: 100%;
            border: 1px solid #cbd8dd;
            border-radius: 8px;
            background: #fff;
            color: #1f2937;
            font-size: 16px;
            line-height: 1.4;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .epa-input,
        .epa-select {
            min-height: 42px;
            padding: 8px 11px;
        }

        .epa-textarea {
            min-height: 110px;
            padding: 9px 11px;
            resize: vertical;
        }

        .epa-input:focus,
        .epa-select:focus,
        .epa-textarea:focus {
            border-color: var(--epa-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .epa-input:disabled,
        .epa-select:disabled {
            color: #94a3b8;
            background: #f8fafc;
            cursor: not-allowed;
        }

        .epa-error {
            margin-top: 4px;
            color: #b91c1c;
            font-size: 13px;
            font-weight: 600;
        }

        .epa-adjustment-preview {
            margin-top: 13px;
            padding: 13px;
            border: 1px solid #cfe0e6;
            border-radius: 10px;
            background: linear-gradient(135deg, #f5fafb, #fff);
        }

        .epa-preview-empty {
            color: var(--epa-muted);
            font-size: 14px;
        }

        .epa-preview-title {
            margin: 0;
            color: var(--epa-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .epa-preview-code {
            margin-top: 2px;
            color: var(--epa-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .epa-preview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-top: 11px;
        }

        .epa-preview-item {
            padding: 8px 9px;
            border: 1px solid var(--epa-border);
            border-radius: 8px;
            background: #fff;
        }

        .epa-preview-label {
            margin-bottom: 2px;
            color: var(--epa-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .epa-preview-value {
            color: #263842;
            font-size: 14px;
            font-weight: 750;
        }

        .epa-check-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-height: 42px;
            padding: 10px 11px;
            border: 1px solid var(--epa-border);
            border-radius: 8px;
            background: #f9fcfd;
        }

        .epa-checkbox {
            width: 18px;
            height: 18px;
            margin-top: 1px;
            accent-color: var(--epa-primary);
            cursor: pointer;
        }

        .epa-check-content {
            min-width: 0;
        }

        .epa-check-label {
            display: block;
            color: #263842;
            font-size: 15px;
            font-weight: 750;
            cursor: pointer;
        }

        .epa-check-help {
            margin-top: 2px;
            color: var(--epa-muted);
            font-size: 13px;
            line-height: 1.35;
        }

        .epa-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            color: #991b1b;
            background: #fef2f2;
            font-size: 15px;
        }

        .epa-alert ul {
            margin: 4px 0 0 18px;
            padding: 0;
        }

        .epa-alert-success {
            border-color: #bbf7d0;
            color: #166534;
            background: #f0fdf4;
        }

        .epa-sidebar-card + .epa-sidebar-card {
            margin-top: 16px;
        }

        .epa-sidebar-list {
            display: grid;
            gap: 9px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .epa-sidebar-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #475569;
            font-size: 14px;
            line-height: 1.45;
        }

        .epa-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 20px;
            width: 20px;
            height: 20px;
            margin-top: 1px;
            border-radius: 50%;
            color: var(--epa-primary);
            background: var(--epa-primary-soft);
            font-size: 12px;
            font-weight: 900;
        }

        .epa-master-summary {
            padding: 13px;
            border: 1px solid #cfe0e6;
            border-radius: 10px;
            background: #f7fbfc;
        }

        .epa-master-name {
            margin: 0;
            color: var(--epa-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .epa-master-code {
            margin-top: 2px;
            color: var(--epa-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .epa-master-details {
            display: grid;
            gap: 8px;
            margin-top: 12px;
        }

        .epa-detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 7px;
            border-bottom: 1px dashed var(--epa-border);
            font-size: 14px;
        }

        .epa-detail-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .epa-detail-label {
            color: var(--epa-muted);
            font-weight: 600;
        }

        .epa-detail-value {
            color: #263842;
            text-align: right;
            font-weight: 750;
        }

        .epa-form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid var(--epa-border);
        }

        .epa-danger-zone {
            padding: 13px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fff7f7;
        }

        .epa-danger-title {
            margin: 0 0 4px;
            color: #991b1b;
            font-size: 15px;
            font-weight: 800;
        }

        .epa-danger-text {
            margin: 0 0 10px;
            color: #7f1d1d;
            font-size: 13px;
            line-height: 1.45;
        }

        .epa-status-badge {
            display: inline-flex;
            align-items: center;
            min-height: 27px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
        }

        .epa-status-active {
            color: var(--epa-success);
            background: var(--epa-success-bg);
        }

        .epa-status-inactive {
            color: var(--epa-danger);
            background: var(--epa-danger-bg);
        }

        @media (max-width: 1050px) {
            .epa-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .epa-container {
                padding: 12px 12px 24px;
            }

            .epa-header {
                flex-direction: column;
            }

            .epa-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .epa-grid {
                grid-template-columns: 1fr;
            }

            .epa-field.full {
                grid-column: auto;
            }

            .epa-preview-grid {
                grid-template-columns: 1fr;
            }

            .epa-card-body {
                padding: 14px;
            }

            .epa-card-header {
                padding: 14px;
            }

            .epa-form-actions {
                justify-content: stretch;
            }

            .epa-form-actions .epa-btn {
                flex: 1 1 auto;
            }
        }
    </style>

    @php
        $employee = $employeePayrollAdjustment->employee;
        $currentAdjustment = $employeePayrollAdjustment->payrollAdjustment;

        $selectedEmployee = old(
            'employee_id',
            $employeePayrollAdjustment->employee_id
        );

        $selectedAdjustment = old(
            'payroll_adjustment_id',
            $employeePayrollAdjustment->payroll_adjustment_id
        );

        $calculationType = old(
            'calculation_type',
            $employeePayrollAdjustment->calculation_type
        );

        $isFixed = $calculationType === \App\Models\PayrollAdjustment::CALCULATION_FIXED;

        $currentAmount = old(
            'amount',
            $employeePayrollAdjustment->amount !== null
                ? number_format((float) $employeePayrollAdjustment->amount, 2, '.', '')
                : ''
        );

        $currentRate = old(
            'rate',
            $employeePayrollAdjustment->rate !== null
                ? number_format((float) $employeePayrollAdjustment->rate, 4, '.', '')
                : ''
        );

        $effectiveFrom = old(
            'effective_from',
            $employeePayrollAdjustment->effective_from?->format('Y-m-d')
        );

        $effectiveTo = old(
            'effective_to',
            $employeePayrollAdjustment->effective_to?->format('Y-m-d')
        );

        $recurring = old(
            'recurring',
            $employeePayrollAdjustment->recurring
        );

        $status = old(
            'status',
            $employeePayrollAdjustment->status
        );

        $notes = old(
            'notes',
            $employeePayrollAdjustment->notes
        );
    @endphp

    <div class="epa-edit-page">
        <div class="epa-container">

            {{-- Header --}}
            <div class="epa-header">
                <div>
                    <div class="epa-breadcrumb">
                        <a href="{{ route('employee-payroll-adjustments.index') }}">
                            Employee Payroll Adjustments
                        </a>

                        <span>/</span>

                        <a href="{{ route('employee-payroll-adjustments.show', $employeePayrollAdjustment) }}">
                            Assignment #{{ $employeePayrollAdjustment->id }}
                        </a>

                        <span>/</span>

                        <span>Edit</span>
                    </div>

                    <h1 class="epa-title">Edit Payroll Adjustment Assignment</h1>

                    <p class="epa-subtitle">
                        Update the employee-specific payroll adjustment assignment while preserving payroll business rules.
                    </p>
                </div>

                <div class="epa-header-actions">
                    <a
                        href="{{ route('employee-payroll-adjustments.show', $employeePayrollAdjustment) }}"
                        class="epa-btn epa-btn-secondary"
                    >
                        ← Cancel
                    </a>
                </div>
            </div>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="epa-alert">
                    <span>!</span>

                    <div>
                        <strong>Please correct the following errors:</strong>

                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="epa-alert epa-alert-success">
                    <span>✓</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('employee-payroll-adjustments.update', $employeePayrollAdjustment) }}"
                id="employeePayrollAdjustmentForm"
            >
                @csrf
                @method('PUT')

                <div class="epa-layout">

                    {{-- Main Form --}}
                    <div>

                        <div class="epa-card">

                            <div class="epa-card-header">
                                <h2 class="epa-card-title">Assignment Details</h2>
                                <p class="epa-card-subtitle">
                                    Configure who receives this adjustment and how it applies.
                                </p>
                            </div>

                            <div class="epa-card-body">

                                {{-- Employee & Adjustment --}}
                                <div class="epa-section">

                                    <h3 class="epa-section-title">
                                        Employee & Adjustment
                                    </h3>

                                    <div class="epa-grid">

                                        <div class="epa-field">
                                            <label
                                                for="employee_id"
                                                class="epa-label"
                                            >
                                                Employee <span class="epa-required">*</span>
                                            </label>

                                            <select
                                                name="employee_id"
                                                id="employee_id"
                                                class="epa-select @error('employee_id') border-red-500 @enderror"
                                                required
                                            >
                                                <option value="">Select employee</option>

                                                @foreach($employees as $employeeOption)
                                                    @php
                                                        $employeeOptionName = trim(
                                                            collect([
                                                                $employeeOption->first_name ?? null,
                                                                $employeeOption->middle_name ?? null,
                                                                $employeeOption->last_name ?? null,
                                                                $employeeOption->other_name ?? null,
                                                            ])->filter()->implode(' ')
                                                        );

                                                        $employeeOptionName = $employeeOptionName
                                                            ?: ($employeeOption->name ?? 'Employee #' . $employeeOption->id);
                                                    @endphp

                                                    <option
                                                        value="{{ $employeeOption->id }}"
                                                        @selected((string) $selectedEmployee === (string) $employeeOption->id)
                                                    >
                                                        {{ $employeeOptionName }}
                                                        @if($employeeOption->employee_number)
                                                            — {{ $employeeOption->employee_number }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('employee_id')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="epa-field">
                                            <label
                                                for="payroll_adjustment_id"
                                                class="epa-label"
                                            >
                                                Payroll Adjustment <span class="epa-required">*</span>
                                            </label>

                                            <select
                                                name="payroll_adjustment_id"
                                                id="payroll_adjustment_id"
                                                class="epa-select @error('payroll_adjustment_id') border-red-500 @enderror"
                                                required
                                            >
                                                <option value="">Select adjustment</option>

                                                @foreach($payrollAdjustments as $adjustment)
                                                    <option
                                                        value="{{ $adjustment->id }}"
                                                        data-type="{{ $adjustment->adjustment_type }}"
                                                        data-calculation="{{ $adjustment->calculation_type }}"
                                                        data-default="{{ $adjustment->default_value }}"
                                                        data-taxable="{{ $adjustment->taxable ? 'Yes' : 'No' }}"
                                                        data-pensionable="{{ $adjustment->pensionable ? 'Yes' : 'No' }}"
                                                        data-statutory="{{ $adjustment->statutory ? 'Yes' : 'No' }}"
                                                        data-recurring="{{ $adjustment->recurring ? 'Yes' : 'No' }}"
                                                        data-minimum="{{ $adjustment->minimum_value }}"
                                                        data-maximum="{{ $adjustment->maximum_value }}"
                                                        @selected((string) $selectedAdjustment === (string) $adjustment->id)
                                                    >
                                                        {{ $adjustment->name }}
                                                        — {{ $adjustment->code }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('payroll_adjustment_id')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>

                                    <div
                                        class="epa-adjustment-preview"
                                        id="adjustmentPreview"
                                    >
                                        <div
                                            class="epa-preview-empty"
                                            id="previewEmpty"
                                        >
                                            Select a payroll adjustment to view its master configuration.
                                        </div>

                                        <div id="previewContent" style="display:none;">

                                            <h3
                                                class="epa-preview-title"
                                                id="previewName"
                                            ></h3>

                                            <div
                                                class="epa-preview-code"
                                                id="previewCode"
                                            ></div>

                                            <div class="epa-preview-grid">

                                                <div class="epa-preview-item">
                                                    <div class="epa-preview-label">
                                                        Type
                                                    </div>
                                                    <div
                                                        class="epa-preview-value"
                                                        id="previewType"
                                                    ></div>
                                                </div>

                                                <div class="epa-preview-item">
                                                    <div class="epa-preview-label">
                                                        Calculation
                                                    </div>
                                                    <div
                                                        class="epa-preview-value"
                                                        id="previewCalculation"
                                                    ></div>
                                                </div>

                                                <div class="epa-preview-item">
                                                    <div class="epa-preview-label">
                                                        Master Default
                                                    </div>
                                                    <div
                                                        class="epa-preview-value"
                                                        id="previewDefault"
                                                    ></div>
                                                </div>

                                                <div class="epa-preview-item">
                                                    <div class="epa-preview-label">
                                                        Taxable
                                                    </div>
                                                    <div
                                                        class="epa-preview-value"
                                                        id="previewTaxable"
                                                    ></div>
                                                </div>

                                                <div class="epa-preview-item">
                                                    <div class="epa-preview-label">
                                                        Pensionable
                                                    </div>
                                                    <div
                                                        class="epa-preview-value"
                                                        id="previewPensionable"
                                                    ></div>
                                                </div>

                                                <div class="epa-preview-item">
                                                    <div class="epa-preview-label">
                                                        Statutory
                                                    </div>
                                                    <div
                                                        class="epa-preview-value"
                                                        id="previewStatutory"
                                                    ></div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>

                                {{-- Effective Period --}}
                                <div class="epa-section">

                                    <h3 class="epa-section-title">
                                        Effective Period
                                    </h3>

                                    <div class="epa-grid">

                                        <div class="epa-field">
                                            <label
                                                for="effective_from"
                                                class="epa-label"
                                            >
                                                Effective From <span class="epa-required">*</span>
                                            </label>

                                            <input
                                                type="date"
                                                name="effective_from"
                                                id="effective_from"
                                                value="{{ $effectiveFrom }}"
                                                class="epa-input @error('effective_from') border-red-500 @enderror"
                                                required
                                            >

                                            @error('effective_from')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="epa-field">
                                            <label
                                                for="effective_to"
                                                class="epa-label"
                                            >
                                                Effective To
                                            </label>

                                            <input
                                                type="date"
                                                name="effective_to"
                                                id="effective_to"
                                                value="{{ $effectiveTo }}"
                                                class="epa-input @error('effective_to') border-red-500 @enderror"
                                            >

                                            <div class="epa-help">
                                                Leave blank for an open-ended recurring assignment.
                                            </div>

                                            @error('effective_to')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>

                                </div>

                                {{-- Value --}}
                                <div class="epa-section">

                                    <h3 class="epa-section-title">
                                        Employee-Specific Value
                                    </h3>

                                    <div class="epa-grid">

                                        <div
                                            class="epa-field"
                                            id="amountField"
                                        >
                                            <label
                                                for="amount"
                                                class="epa-label"
                                            >
                                                Amount
                                            </label>

                                            <input
                                                type="number"
                                                name="amount"
                                                id="amount"
                                                value="{{ $currentAmount }}"
                                                class="epa-input @error('amount') border-red-500 @enderror"
                                                min="0"
                                                max="999999999999.99"
                                                step="0.01"
                                                placeholder="e.g. 5000.00"
                                            >

                                            <div class="epa-help">
                                                For fixed adjustments. Leave blank to use the master default.
                                            </div>

                                            @error('amount')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div
                                            class="epa-field"
                                            id="rateField"
                                        >
                                            <label
                                                for="rate"
                                                class="epa-label"
                                            >
                                                Rate (%)
                                            </label>

                                            <input
                                                type="number"
                                                name="rate"
                                                id="rate"
                                                value="{{ $currentRate }}"
                                                class="epa-input @error('rate') border-red-500 @enderror"
                                                min="0"
                                                max="100"
                                                step="0.0001"
                                                placeholder="e.g. 10.0000"
                                            >

                                            <div class="epa-help">
                                                For percentage-based adjustments. Leave blank to use the master default rate.
                                            </div>

                                            @error('rate')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>

                                </div>

                                {{-- Frequency & Status --}}
                                <div class="epa-section">

                                    <h3 class="epa-section-title">
                                        Frequency & Status
                                    </h3>

                                    <div class="epa-grid">

                                        <div class="epa-field">

                                            <div class="epa-check-row">
                                                <input
                                                    type="hidden"
                                                    name="recurring"
                                                    value="0"
                                                >

                                                <input
                                                    type="checkbox"
                                                    name="recurring"
                                                    id="recurring"
                                                    value="1"
                                                    class="epa-checkbox"
                                                    @checked((bool) $recurring)
                                                >

                                                <div class="epa-check-content">
                                                    <label
                                                        for="recurring"
                                                        class="epa-check-label"
                                                    >
                                                        Recurring adjustment
                                                    </label>

                                                    <div class="epa-check-help">
                                                        Apply this adjustment repeatedly according to the payroll cycle.
                                                    </div>
                                                </div>
                                            </div>

                                            @error('recurring')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror

                                        </div>

                                        <div class="epa-field">
                                            <label
                                                for="status"
                                                class="epa-label"
                                            >
                                                Status <span class="epa-required">*</span>
                                            </label>

                                            <select
                                                name="status"
                                                id="status"
                                                class="epa-select @error('status') border-red-500 @enderror"
                                                required
                                            >
                                                <option
                                                    value="active"
                                                    @selected($status === 'active')
                                                >
                                                    Active
                                                </option>

                                                <option
                                                    value="inactive"
                                                    @selected($status === 'inactive')
                                                >
                                                    Inactive
                                                </option>
                                            </select>

                                            @error('status')
                                                <div class="epa-error">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>

                                </div>

                                {{-- Notes --}}
                                <div class="epa-section">

                                    <h3 class="epa-section-title">
                                        Notes
                                    </h3>

                                    <div class="epa-field">
                                        <label
                                            for="notes"
                                            class="epa-label"
                                        >
                                            Assignment Notes
                                        </label>

                                        <textarea
                                            name="notes"
                                            id="notes"
                                            class="epa-textarea @error('notes') border-red-500 @enderror"
                                            maxlength="5000"
                                            placeholder="Add any employee-specific instructions, justification or payroll notes..."
                                        >{{ $notes }}</textarea>

                                        @error('notes')
                                            <div class="epa-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>

                                {{-- Form Actions --}}
                                <div class="epa-form-actions">

                                    <a
                                        href="{{ route('employee-payroll-adjustments.show', $employeePayrollAdjustment) }}"
                                        class="epa-btn epa-btn-secondary"
                                    >
                                        Cancel
                                    </a>

                                    <button
                                        type="submit"
                                        class="epa-btn epa-btn-primary"
                                    >
                                        Save Changes
                                    </button>

                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- Sidebar --}}
                    <div>

                        <div class="epa-card epa-sidebar-card">

                            <div class="epa-card-header">
                                <h2 class="epa-card-title">Current Assignment</h2>
                                <p class="epa-card-subtitle">
                                    Record being updated
                                </p>
                            </div>

                            <div class="epa-card-body">

                                <div class="epa-master-summary">

                                    <h3 class="epa-master-name">
                                        {{ $employeePayrollAdjustment->employee_name }}
                                    </h3>

                                    @if($employee?->employee_number)
                                        <div class="epa-master-code">
                                            Employee No: {{ $employee->employee_number }}
                                        </div>
                                    @endif

                                    <div class="epa-master-details">

                                        <div class="epa-detail-row">
                                            <span class="epa-detail-label">
                                                Adjustment
                                            </span>

                                            <span class="epa-detail-value">
                                                {{ $employeePayrollAdjustment->adjustment_name }}
                                            </span>
                                        </div>

                                        <div class="epa-detail-row">
                                            <span class="epa-detail-label">
                                                Current status
                                            </span>

                                            <span class="epa-detail-value">
                                                <span class="epa-status-badge {{ $employeePayrollAdjustment->is_active ? 'epa-status-active' : 'epa-status-inactive' }}">
                                                    {{ $employeePayrollAdjustment->status_label }}
                                                </span>
                                            </span>
                                        </div>

                                        <div class="epa-detail-row">
                                            <span class="epa-detail-label">
                                                Effective from
                                            </span>

                                            <span class="epa-detail-value">
                                                {{ $employeePayrollAdjustment->formatted_effective_from }}
                                            </span>
                                        </div>

                                        <div class="epa-detail-row">
                                            <span class="epa-detail-label">
                                                Effective to
                                            </span>

                                            <span class="epa-detail-value">
                                                {{ $employeePayrollAdjustment->formatted_effective_to }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            </div>
                        </div>

                        <div class="epa-card epa-sidebar-card">

                            <div class="epa-card-header">
                                <h2 class="epa-card-title">Assignment Rules</h2>
                                <p class="epa-card-subtitle">
                                    Important payroll controls
                                </p>
                            </div>

                            <div class="epa-card-body">

                                <ul class="epa-sidebar-list">

                                    <li>
                                        <span class="epa-icon">✓</span>
                                        <span>
                                            The adjustment type and payroll treatment come from the master adjustment.
                                        </span>
                                    </li>

                                    <li>
                                        <span class="epa-icon">✓</span>
                                        <span>
                                            Fixed adjustments use an amount; percentage adjustments use a rate.
                                        </span>
                                    </li>

                                    <li>
                                        <span class="epa-icon">✓</span>
                                        <span>
                                            Leave the employee-specific value blank to use the master default.
                                        </span>
                                    </li>

                                    <li>
                                        <span class="epa-icon">✓</span>
                                        <span>
                                            Active assignments for the same employee and adjustment cannot overlap.
                                        </span>
                                    </li>

                                    <li>
                                        <span class="epa-icon">✓</span>
                                        <span>
                                            Taxable, pensionable and statutory treatment cannot be changed here.
                                        </span>
                                    </li>

                                </ul>

                            </div>
                        </div>

                        @if($currentAdjustment)

                            <div class="epa-card epa-sidebar-card">

                                <div class="epa-card-header">
                                    <h2 class="epa-card-title">Master Configuration</h2>
                                    <p class="epa-card-subtitle">
                                        Inherited payroll settings
                                    </p>
                                </div>

                                <div class="epa-card-body">

                                    <div class="epa-master-summary">

                                        <h3 class="epa-master-name">
                                            {{ $currentAdjustment->name }}
                                        </h3>

                                        <div class="epa-master-code">
                                            Code: {{ $currentAdjustment->code }}
                                        </div>

                                        <div class="epa-master-details">

                                            <div class="epa-detail-row">
                                                <span class="epa-detail-label">
                                                    Type
                                                </span>

                                                <span class="epa-detail-value">
                                                    {{ $currentAdjustment->typeLabel }}
                                                </span>
                                            </div>

                                            <div class="epa-detail-row">
                                                <span class="epa-detail-label">
                                                    Calculation
                                                </span>

                                                <span class="epa-detail-value">
                                                    {{ $currentAdjustment->calculationTypeLabel }}
                                                </span>
                                            </div>

                                            <div class="epa-detail-row">
                                                <span class="epa-detail-label">
                                                    Default
                                                </span>

                                                <span class="epa-detail-value">
                                                    {{ $currentAdjustment->formattedDefaultValue }}
                                                </span>
                                            </div>

                                            <div class="epa-detail-row">
                                                <span class="epa-detail-label">
                                                    Taxable
                                                </span>

                                                <span class="epa-detail-value">
                                                    {{ $currentAdjustment->taxable ? 'Yes' : 'No' }}
                                                </span>
                                            </div>

                                            <div class="epa-detail-row">
                                                <span class="epa-detail-label">
                                                    Pensionable
                                                </span>

                                                <span class="epa-detail-value">
                                                    {{ $currentAdjustment->pensionable ? 'Yes' : 'No' }}
                                                </span>
                                            </div>

                                            <div class="epa-detail-row">
                                                <span class="epa-detail-label">
                                                    Statutory
                                                </span>

                                                <span class="epa-detail-value">
                                                    {{ $currentAdjustment->statutory ? 'Yes' : 'No' }}
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endif

                        <div class="epa-card epa-sidebar-card">

                            <div class="epa-card-header">
                                <h2 class="epa-card-title">Record Protection</h2>
                                <p class="epa-card-subtitle">
                                    Payroll history
                                </p>
                            </div>

                            <div class="epa-card-body">

                                <div class="epa-danger-zone">

                                    <h3 class="epa-danger-title">
                                        Deactivation
                                    </h3>

                                    <p class="epa-danger-text">
                                        Payroll assignments are normally deactivated rather than permanently deleted so that payroll history remains traceable.
                                    </p>

                                    @if($employeePayrollAdjustment->is_active)

                                        <form
                                            method="POST"
                                            action="{{ route('employee-payroll-adjustments.deactivate', $employeePayrollAdjustment) }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="epa-btn"
                                                style="color:#991b1b;background:#fff;border:1px solid #fecaca;width:100%;"
                                                onclick="return confirm('Deactivate this payroll adjustment assignment?')"
                                            >
                                                Deactivate Assignment
                                            </button>
                                        </form>

                                    @else

                                        <form
                                            method="POST"
                                            action="{{ route('employee-payroll-adjustments.activate', $employeePayrollAdjustment) }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="epa-btn epa-btn-primary"
                                                style="width:100%;"
                                            >
                                                Activate Assignment
                                            </button>
                                        </form>

                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const adjustmentSelect = document.getElementById('payroll_adjustment_id');

            const amountField = document.getElementById('amountField');
            const rateField = document.getElementById('rateField');

            const amountInput = document.getElementById('amount');
            const rateInput = document.getElementById('rate');

            const previewEmpty = document.getElementById('previewEmpty');
            const previewContent = document.getElementById('previewContent');

            const previewName = document.getElementById('previewName');
            const previewCode = document.getElementById('previewCode');
            const previewType = document.getElementById('previewType');
            const previewCalculation = document.getElementById('previewCalculation');
            const previewDefault = document.getElementById('previewDefault');
            const previewTaxable = document.getElementById('previewTaxable');
            const previewPensionable = document.getElementById('previewPensionable');
            const previewStatutory = document.getElementById('previewStatutory');

            function formatMoney(value) {
                if (value === null || value === undefined || value === '') {
                    return '—';
                }

                const number = Number(value);

                if (Number.isNaN(number)) {
                    return value;
                }

                return new Intl.NumberFormat('en-KE', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(number);
            }

            function titleCase(value) {
                if (!value) {
                    return '—';
                }

                return value
                    .replace(/_/g, ' ')
                    .replace(/\b\w/g, function (letter) {
                        return letter.toUpperCase();
                    });
            }

            function updateValueFields(calculationType) {

                const isFixed =
                    calculationType === 'fixed';

                if (isFixed) {

                    amountField.style.display = '';
                    rateField.style.display = 'none';

                    amountInput.disabled = false;
                    rateInput.disabled = true;

                    rateInput.value = '';

                } else {

                    amountField.style.display = 'none';
                    rateField.style.display = '';

                    amountInput.disabled = true;
                    rateInput.disabled = false;

                    amountInput.value = '';
                }
            }

            function updatePreview() {

                const option =
                    adjustmentSelect.options[adjustmentSelect.selectedIndex];

                if (!option || !option.value) {

                    previewEmpty.style.display = '';
                    previewContent.style.display = 'none';

                    updateValueFields('');

                    return;
                }

                const calculation =
                    option.dataset.calculation || '';

                previewEmpty.style.display = 'none';
                previewContent.style.display = '';

                previewName.textContent =
                    option.textContent.split('—')[0].trim();

                const code =
                    option.textContent.includes('—')
                        ? option.textContent.split('—').slice(1).join('—').trim()
                        : '';

                previewCode.textContent =
                    code ? 'Code: ' + code : '';

                previewType.textContent =
                    titleCase(option.dataset.type);

                previewCalculation.textContent =
                    titleCase(calculation);

                previewDefault.textContent =
                    calculation === 'fixed'
                        ? formatMoney(option.dataset.default)
                        : (option.dataset.default || '—') + '%';

                previewTaxable.textContent =
                    option.dataset.taxable || 'No';

                previewPensionable.textContent =
                    option.dataset.pensionable || 'No';

                previewStatutory.textContent =
                    option.dataset.statutory || 'No';

                updateValueFields(calculation);
            }

            adjustmentSelect.addEventListener(
                'change',
                updatePreview
            );

            updatePreview();

        });
    </script>

</x-app-layout>
