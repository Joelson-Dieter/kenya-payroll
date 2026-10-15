<x-app-layout title="Edit Salary Component">

    <style>
        .sce-page {
            --sce-primary: #0d4154;
            --sce-primary-dark: #092f3d;
            --sce-primary-light: #eaf3f6;
            --sce-border: #d9e3e7;
            --sce-muted: #667780;
            --sce-text: #182a31;
            --sce-success: #16734a;
            --sce-success-bg: #e9f7f0;
            --sce-warning: #8a6100;
            --sce-warning-bg: #fff8e5;
            --sce-danger: #b42318;
            --sce-danger-bg: #fff1ef;

            width: 100%;
            max-width: none;
            color: var(--sce-text);
            font-size: 16px;
        }

        .sce-page *,
        .sce-page *::before,
        .sce-page *::after {
            box-sizing: border-box;
        }

        .sce-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .sce-header-left {
            min-width: 0;
        }

        .sce-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 7px;
            color: var(--sce-muted);
            font-size: 14px;
        }

        .sce-breadcrumb a {
            color: var(--sce-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .sce-breadcrumb a:hover {
            text-decoration: underline;
        }

        .sce-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .sce-title {
            margin: 0;
            color: var(--sce-primary);
            font-size: 24px;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .sce-code {
            display: inline-flex;
            align-items: center;
            min-height: 29px;
            padding: 4px 10px;
            border: 1px solid #c9dce3;
            border-radius: 7px;
            background: var(--sce-primary-light);
            color: var(--sce-primary);
            font-size: 13px;
            font-weight: 800;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        .sce-subtitle {
            margin: 5px 0 0;
            color: var(--sce-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .sce-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            flex-shrink: 0;
        }

        .sce-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: 0.18s ease;
            white-space: nowrap;
        }

        .sce-btn-primary {
            background: var(--sce-primary);
            color: #fff;
            border-color: var(--sce-primary);
        }

        .sce-btn-primary:hover {
            background: var(--sce-primary-dark);
            border-color: var(--sce-primary-dark);
        }

        .sce-btn-secondary {
            background: #fff;
            color: var(--sce-primary);
            border-color: var(--sce-border);
        }

        .sce-btn-secondary:hover {
            background: #f5f9fa;
            border-color: #b9ccd3;
        }

        .sce-btn-danger {
            background: #fff;
            color: var(--sce-danger);
            border-color: #e6c4c0;
        }

        .sce-btn-danger:hover {
            background: var(--sce-danger-bg);
        }

        .sce-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--sce-border);
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(13, 65, 84, 0.06);
            overflow: hidden;
        }

        .sce-card::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--sce-primary),
                #2d7187,
                transparent
            );
            opacity: 0.75;
        }

        .sce-card-header {
            padding: 15px 18px;
            border-bottom: 1px solid #e5ecef;
            background: #fbfdfe;
        }

        .sce-card-header h2,
        .sce-card-header h3 {
            margin: 0;
            color: var(--sce-primary);
            font-size: 17px;
            line-height: 1.35;
            font-weight: 800;
        }

        .sce-card-header p {
            margin: 4px 0 0;
            color: var(--sce-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .sce-card-body {
            padding: 18px;
        }

        .sce-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(300px, 0.8fr);
            gap: 16px;
            align-items: start;
        }

        .sce-stack {
            display: grid;
            gap: 16px;
            min-width: 0;
        }

        .sce-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .sce-field {
            min-width: 0;
        }

        .sce-field-full {
            grid-column: 1 / -1;
        }

        .sce-label {
            display: block;
            margin-bottom: 6px;
            color: var(--sce-text);
            font-size: 14px;
            font-weight: 800;
        }

        .sce-required {
            color: var(--sce-danger);
        }

        .sce-help {
            margin-top: 5px;
            color: var(--sce-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .sce-input,
        .sce-select,
        .sce-textarea {
            width: 100%;
            border: 1px solid #cfdde2;
            border-radius: 7px;
            background: #fff;
            color: var(--sce-text);
            font-size: 16px;
            line-height: 1.4;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .sce-input,
        .sce-select {
            min-height: 43px;
            padding: 9px 11px;
        }

        .sce-textarea {
            min-height: 120px;
            padding: 10px 11px;
            resize: vertical;
        }

        .sce-input:focus,
        .sce-select:focus,
        .sce-textarea:focus {
            border-color: var(--sce-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.10);
        }

        .sce-input.is-invalid,
        .sce-select.is-invalid,
        .sce-textarea.is-invalid {
            border-color: #c94b40;
        }

        .sce-error {
            margin-top: 5px;
            color: var(--sce-danger);
            font-size: 13px;
            line-height: 1.4;
        }

        .sce-input-group {
            position: relative;
        }

        .sce-input-suffix {
            position: absolute;
            top: 1px;
            right: 1px;
            bottom: 1px;
            display: flex;
            align-items: center;
            padding: 0 11px;
            border-left: 1px solid #dce6e9;
            border-radius: 0 6px 6px 0;
            background: #f5f8f9;
            color: var(--sce-muted);
            font-size: 14px;
            font-weight: 800;
            pointer-events: none;
        }

        .sce-input.has-suffix {
            padding-right: 62px;
        }

        .sce-radio-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 9px;
        }

        .sce-radio {
            position: relative;
        }

        .sce-radio input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .sce-radio label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 8px 10px;
            border: 1px solid #cfdde2;
            border-radius: 7px;
            background: #fff;
            color: var(--sce-text);
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
            transition: 0.15s ease;
        }

        .sce-radio input:checked + label {
            border-color: var(--sce-primary);
            background: var(--sce-primary-light);
            color: var(--sce-primary);
            box-shadow: inset 0 0 0 1px var(--sce-primary);
        }

        .sce-radio label:hover {
            border-color: #a9c1c9;
            background: #f9fbfc;
        }

        .sce-check-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .sce-check {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border: 1px solid var(--sce-border);
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
        }

        .sce-check:hover {
            background: #fbfdfe;
            border-color: #bfd1d7;
        }

        .sce-check input {
            width: 18px;
            height: 18px;
            margin: 1px 0 0;
            accent-color: var(--sce-primary);
            flex-shrink: 0;
        }

        .sce-check-content {
            min-width: 0;
        }

        .sce-check-title {
            display: block;
            color: var(--sce-text);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.35;
        }

        .sce-check-description {
            display: block;
            margin-top: 3px;
            color: var(--sce-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .sce-alert {
            padding: 12px 14px;
            border: 1px solid;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.5;
        }

        .sce-alert-info {
            color: #28505e;
            background: #f0f7f9;
            border-color: #cbdfe6;
        }

        .sce-alert-warning {
            color: #6d5000;
            background: var(--sce-warning-bg);
            border-color: #efd99e;
        }

        .sce-alert-success {
            color: #12603e;
            background: var(--sce-success-bg);
            border-color: #c6e7d5;
        }

        .sce-alert strong {
            color: var(--sce-primary);
        }

        .sce-warning-title {
            color: #795700 !important;
        }

        .sce-status-box {
            display: grid;
            gap: 8px;
        }

        .sce-status-option {
            position: relative;
        }

        .sce-status-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .sce-status-option label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border: 1px solid #cfdde2;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
        }

        .sce-status-option input:checked + label {
            border-color: var(--sce-primary);
            background: var(--sce-primary-light);
        }

        .sce-status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .sce-status-dot-active {
            background: #1c8b59;
        }

        .sce-status-dot-inactive {
            background: #7b8589;
        }

        .sce-status-text {
            min-width: 0;
        }

        .sce-status-title {
            display: block;
            color: var(--sce-text);
            font-size: 14px;
            font-weight: 800;
        }

        .sce-status-description {
            display: block;
            margin-top: 2px;
            color: var(--sce-muted);
            font-size: 13px;
        }

        .sce-side-list {
            display: grid;
            gap: 0;
        }

        .sce-side-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e6edef;
        }

        .sce-side-row:first-child {
            padding-top: 0;
        }

        .sce-side-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .sce-side-label {
            color: var(--sce-muted);
            font-size: 14px;
        }

        .sce-side-value {
            color: var(--sce-primary);
            font-size: 14px;
            font-weight: 800;
            text-align: right;
        }

        .sce-flash {
            margin-bottom: 15px;
            padding: 12px 14px;
            border: 1px solid;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.45;
        }

        .sce-flash-success {
            color: #12603e;
            background: #edf9f3;
            border-color: #c6e7d5;
        }

        .sce-flash-error {
            color: #9f261c;
            background: #fff1ef;
            border-color: #edc9c4;
        }

        .sce-validation {
            margin-bottom: 15px;
            padding: 13px 15px;
            border: 1px solid #edc9c4;
            border-radius: 8px;
            background: #fff4f2;
            color: #8e2d25;
            font-size: 14px;
        }

        .sce-validation strong {
            display: block;
            margin-bottom: 5px;
        }

        .sce-validation ul {
            margin: 0;
            padding-left: 19px;
        }

        .sce-validation li + li {
            margin-top: 3px;
        }

        .sce-form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 4px;
        }

        .sce-form-actions-left,
        .sce-form-actions-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .sce-danger-zone {
            border: 1px solid #e7cbc7;
            border-radius: 9px;
            background: #fffafa;
            overflow: hidden;
        }

        .sce-danger-header {
            padding: 13px 15px;
            border-bottom: 1px solid #eed7d4;
            color: var(--sce-danger);
            font-size: 15px;
            font-weight: 800;
        }

        .sce-danger-body {
            padding: 14px 15px;
        }

        .sce-danger-body p {
            margin: 0 0 12px;
            color: #6f5b58;
            font-size: 14px;
            line-height: 1.5;
        }

        .sce-assignment-note {
            padding: 12px 14px;
            border: 1px solid #cbdfe6;
            border-radius: 8px;
            background: #f0f7f9;
            color: #28505e;
            font-size: 14px;
            line-height: 1.5;
        }

        @media (max-width: 1050px) {
            .sce-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .sce-header {
                flex-direction: column;
            }

            .sce-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .sce-grid {
                grid-template-columns: 1fr;
            }

            .sce-field-full {
                grid-column: auto;
            }

            .sce-check-grid {
                grid-template-columns: 1fr;
            }

            .sce-radio-grid {
                grid-template-columns: 1fr;
            }

            .sce-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .sce-form-actions-left,
            .sce-form-actions-right {
                width: 100%;
                display: grid;
                grid-template-columns: 1fr;
            }

            .sce-btn {
                width: 100%;
            }
        }

        @media (max-width: 520px) {
            .sce-title {
                font-size: 21px;
            }

            .sce-card-body {
                padding: 14px;
            }

            .sce-card-header {
                padding: 13px 14px;
            }
        }
    </style>

    @php
        $component = $salaryComponent;

        $type = old('type', $component->type);
        $calculationType = old('calculation_type', $component->calculation_type);
        $status = old('status', $component->status);

        $structureCount = $component->structureComponents()->count();

        $typeLabel = match ($type) {
            'earning' => 'Earning',
            'deduction' => 'Deduction',
            'employer' => 'Employer Contribution',
            default => ucfirst($type),
        };
    @endphp

    <div class="sce-page">

        {{-- ================================================================
             HEADER
        ================================================================= --}}
        <div class="sce-header">

            <div class="sce-header-left">

                <div class="sce-breadcrumb">
                    <a href="{{ route('salary-components.index') }}">
                        Salary Components
                    </a>

                    <span>/</span>

                    <a href="{{ route('salary-components.show', $component) }}">
                        {{ $component->name }}
                    </a>

                    <span>/</span>

                    <span>Edit</span>
                </div>

                <div class="sce-title-row">

                    <h1 class="sce-title">
                        Edit Salary Component
                    </h1>

                    <span class="sce-code">
                        {{ $component->code }}
                    </span>

                </div>

                <p class="sce-subtitle">
                    Update the payroll configuration for this salary component.
                </p>

            </div>

            <div class="sce-header-actions">

                <a
                    href="{{ route('salary-components.show', $component) }}"
                    class="sce-btn sce-btn-secondary"
                >
                    ← View Component
                </a>

                <a
                    href="{{ route('salary-components.index') }}"
                    class="sce-btn sce-btn-secondary"
                >
                    Components
                </a>

            </div>

        </div>

        {{-- ================================================================
             FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div class="sce-flash sce-flash-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="sce-flash sce-flash-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- ================================================================
             VALIDATION ERRORS
        ================================================================= --}}
        @if($errors->any())

            <div class="sce-validation">

                <strong>
                    Please correct the following errors:
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        {{-- ================================================================
             MAIN FORM
        ================================================================= --}}
        <form
            method="POST"
            action="{{ route('salary-components.update', $component) }}"
            id="salaryComponentForm"
        >
            @csrf
            @method('PUT')

            <div class="sce-layout">

                {{-- ========================================================
                     MAIN FORM COLUMN
                ========================================================= --}}
                <div class="sce-stack">

                    {{-- Basic Information --}}
                    <div class="sce-card">

                        <div class="sce-card-header">
                            <h2>Basic Information</h2>
                            <p>
                                Identify the component and define how it should appear throughout payroll.
                            </p>
                        </div>

                        <div class="sce-card-body">

                            <div class="sce-grid">

                                {{-- Name --}}
                                <div class="sce-field">

                                    <label for="name" class="sce-label">
                                        Component Name
                                        <span class="sce-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $component->name) }}"
                                        class="sce-input @error('name') is-invalid @enderror"
                                        placeholder="e.g. House Allowance"
                                        maxlength="255"
                                        required
                                    >

                                    @error('name')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Code --}}
                                <div class="sce-field">

                                    <label for="code" class="sce-label">
                                        Component Code
                                        <span class="sce-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="code"
                                        name="code"
                                        value="{{ old('code', $component->code) }}"
                                        class="sce-input @error('code') is-invalid @enderror"
                                        placeholder="e.g. HOUSE"
                                        maxlength="50"
                                        required
                                    >

                                    <div class="sce-help">
                                        Use a short, unique code such as BASIC, HOUSE, OVERTIME or NSSF.
                                    </div>

                                    @error('code')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Type --}}
                                <div class="sce-field sce-field-full">

                                    <label class="sce-label">
                                        Component Type
                                        <span class="sce-required">*</span>
                                    </label>

                                    <div class="sce-radio-grid">

                                        <div class="sce-radio">
                                            <input
                                                type="radio"
                                                id="type_earning"
                                                name="type"
                                                value="earning"
                                                {{ $type === 'earning' ? 'checked' : '' }}
                                            >

                                            <label for="type_earning">
                                                Earning
                                            </label>
                                        </div>

                                        <div class="sce-radio">
                                            <input
                                                type="radio"
                                                id="type_deduction"
                                                name="type"
                                                value="deduction"
                                                {{ $type === 'deduction' ? 'checked' : '' }}
                                            >

                                            <label for="type_deduction">
                                                Deduction
                                            </label>
                                        </div>

                                        <div class="sce-radio">
                                            <input
                                                type="radio"
                                                id="type_employer"
                                                name="type"
                                                value="employer"
                                                {{ $type === 'employer' ? 'checked' : '' }}
                                            >

                                            <label for="type_employer">
                                                Employer Contribution
                                            </label>
                                        </div>

                                    </div>

                                    @error('type')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Description --}}
                                <div class="sce-field sce-field-full">

                                    <label for="description" class="sce-label">
                                        Description
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        class="sce-textarea @error('description') is-invalid @enderror"
                                        placeholder="Describe what this salary component represents and how it is normally used."
                                    >{{ old('description', $component->description) }}</textarea>

                                    @error('description')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Calculation --}}
                    <div class="sce-card">

                        <div class="sce-card-header">
                            <h2>Calculation Configuration</h2>
                            <p>
                                Define the default calculation method and value for this component.
                            </p>
                        </div>

                        <div class="sce-card-body">

                            <div class="sce-grid">

                                {{-- Calculation Type --}}
                                <div class="sce-field sce-field-full">

                                    <label for="calculation_type" class="sce-label">
                                        Calculation Type
                                        <span class="sce-required">*</span>
                                    </label>

                                    <select
                                        id="calculation_type"
                                        name="calculation_type"
                                        class="sce-select @error('calculation_type') is-invalid @enderror"
                                        required
                                    >
                                        <option value="fixed" {{ $calculationType === 'fixed' ? 'selected' : '' }}>
                                            Fixed Amount
                                        </option>

                                        <option value="percentage" {{ $calculationType === 'percentage' ? 'selected' : '' }}>
                                            Percentage
                                        </option>

                                        <option value="percentage_of_basic" {{ $calculationType === 'percentage_of_basic' ? 'selected' : '' }}>
                                            Percentage of Basic Salary
                                        </option>
                                    </select>

                                    <div
                                        class="sce-help"
                                        id="calculationHelp"
                                    ></div>

                                    @error('calculation_type')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Default Value --}}
                                <div class="sce-field">

                                    <label for="default_value" class="sce-label">
                                        Default Value
                                        <span class="sce-required">*</span>
                                    </label>

                                    <div class="sce-input-group">

                                        <input
                                            type="number"
                                            id="default_value"
                                            name="default_value"
                                            value="{{ old('default_value', $component->default_value) }}"
                                            class="sce-input has-suffix @error('default_value') is-invalid @enderror"
                                            min="0"
                                            step="0.01"
                                            required
                                        >

                                        <span
                                            class="sce-input-suffix"
                                            id="valueSuffix"
                                        >
                                            KES
                                        </span>

                                    </div>

                                    @error('default_value')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Sort Order --}}
                                <div class="sce-field">

                                    <label for="sort_order" class="sce-label">
                                        Sort Order
                                    </label>

                                    <input
                                        type="number"
                                        id="sort_order"
                                        name="sort_order"
                                        value="{{ old('sort_order', $component->sort_order ?? 0) }}"
                                        class="sce-input @error('sort_order') is-invalid @enderror"
                                        min="0"
                                        step="1"
                                    >

                                    <div class="sce-help">
                                        Lower numbers appear earlier when components are listed.
                                    </div>

                                    @error('sort_order')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Minimum --}}
                                <div class="sce-field">

                                    <label for="minimum_value" class="sce-label">
                                        Minimum Value
                                    </label>

                                    <div class="sce-input-group">

                                        <input
                                            type="number"
                                            id="minimum_value"
                                            name="minimum_value"
                                            value="{{ old('minimum_value', $component->minimum_value) }}"
                                            class="sce-input has-suffix @error('minimum_value') is-invalid @enderror"
                                            min="0"
                                            step="0.01"
                                        >

                                        <span
                                            class="sce-input-suffix"
                                            id="minimumSuffix"
                                        >
                                            KES
                                        </span>

                                    </div>

                                    <div class="sce-help">
                                        Optional lower limit applied to the calculated amount.
                                    </div>

                                    @error('minimum_value')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- Maximum --}}
                                <div class="sce-field">

                                    <label for="maximum_value" class="sce-label">
                                        Maximum Value
                                    </label>

                                    <div class="sce-input-group">

                                        <input
                                            type="number"
                                            id="maximum_value"
                                            name="maximum_value"
                                            value="{{ old('maximum_value', $component->maximum_value) }}"
                                            class="sce-input has-suffix @error('maximum_value') is-invalid @enderror"
                                            min="0"
                                            step="0.01"
                                        >

                                        <span
                                            class="sce-input-suffix"
                                            id="maximumSuffix"
                                        >
                                            KES
                                        </span>

                                    </div>

                                    <div class="sce-help">
                                        Optional upper limit applied to the calculated amount.
                                    </div>

                                    @error('maximum_value')
                                        <div class="sce-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>

                            <div
                                class="sce-alert sce-alert-info"
                                id="calculationExample"
                                style="margin-top: 14px;"
                            ></div>

                        </div>

                    </div>

                    {{-- Payroll Treatment --}}
                    <div class="sce-card">

                        <div class="sce-card-header">
                            <h2>Payroll Treatment</h2>
                            <p>
                                Configure how this component should be treated during payroll processing.
                            </p>
                        </div>

                        <div class="sce-card-body">

                            <div class="sce-check-grid">

                                {{-- Taxable --}}
                                <label class="sce-check">

                                    <input
                                        type="hidden"
                                        name="taxable"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="taxable"
                                        value="1"
                                        {{ old('taxable', $component->taxable) ? 'checked' : '' }}
                                    >

                                    <span class="sce-check-content">
                                        <span class="sce-check-title">
                                            Taxable
                                        </span>

                                        <span class="sce-check-description">
                                            Include this component when determining taxable income.
                                        </span>
                                    </span>

                                </label>

                                {{-- Pensionable --}}
                                <label class="sce-check">

                                    <input
                                        type="hidden"
                                        name="pensionable"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="pensionable"
                                        value="1"
                                        {{ old('pensionable', $component->pensionable) ? 'checked' : '' }}
                                    >

                                    <span class="sce-check-content">
                                        <span class="sce-check-title">
                                            Pensionable
                                        </span>

                                        <span class="sce-check-description">
                                            Include this component in pensionable earnings where applicable.
                                        </span>
                                    </span>

                                </label>

                                {{-- Statutory --}}
                                <label class="sce-check">

                                    <input
                                        type="hidden"
                                        name="statutory"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="statutory"
                                        value="1"
                                        {{ old('statutory', $component->statutory) ? 'checked' : '' }}
                                    >

                                    <span class="sce-check-content">
                                        <span class="sce-check-title">
                                            Statutory
                                        </span>

                                        <span class="sce-check-description">
                                            Marks this as a statutory payroll component.
                                        </span>
                                    </span>

                                </label>

                                {{-- Recurring --}}
                                <label class="sce-check">

                                    <input
                                        type="hidden"
                                        name="recurring"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        name="recurring"
                                        value="1"
                                        {{ old('recurring', $component->recurring) ? 'checked' : '' }}
                                    >

                                    <span class="sce-check-content">
                                        <span class="sce-check-title">
                                            Recurring
                                        </span>

                                        <span class="sce-check-description">
                                            Indicates that the component normally repeats each payroll period.
                                        </span>
                                    </span>

                                </label>

                            </div>

                            <div
                                class="sce-alert sce-alert-warning"
                                style="margin-top: 14px;"
                            >
                                <strong class="sce-warning-title">
                                    Kenyan statutory calculations:
                                </strong>
                                do not use the default component value as a permanent statutory rate. The payroll engine should apply the applicable PAYE, NSSF, SHA and other statutory rules when payroll is calculated.
                            </div>

                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="sce-card">

                        <div class="sce-card-body">

                            <div class="sce-form-actions">

                                <div class="sce-form-actions-left">

                                    <a
                                        href="{{ route('salary-components.show', $component) }}"
                                        class="sce-btn sce-btn-secondary"
                                    >
                                        Cancel
                                    </a>

                                </div>

                                <div class="sce-form-actions-right">

                                    <button
                                        type="submit"
                                        class="sce-btn sce-btn-primary"
                                    >
                                        Save Changes
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ========================================================
                     SIDEBAR
                ========================================================= --}}
                <div class="sce-stack">

                    {{-- Current Component --}}
                    <div class="sce-card">

                        <div class="sce-card-header">
                            <h3>Current Component</h3>
                            <p>Existing configuration summary.</p>
                        </div>

                        <div class="sce-card-body">

                            <div class="sce-side-list">

                                <div class="sce-side-row">
                                    <span class="sce-side-label">
                                        Name
                                    </span>

                                    <span class="sce-side-value">
                                        {{ $component->name }}
                                    </span>
                                </div>

                                <div class="sce-side-row">
                                    <span class="sce-side-label">
                                        Code
                                    </span>

                                    <span class="sce-side-value">
                                        {{ $component->code }}
                                    </span>
                                </div>

                                <div class="sce-side-row">
                                    <span class="sce-side-label">
                                        Type
                                    </span>

                                    <span class="sce-side-value">
                                        {{ $typeLabel }}
                                    </span>
                                </div>

                                <div class="sce-side-row">
                                    <span class="sce-side-label">
                                        Status
                                    </span>

                                    <span class="sce-side-value">
                                        {{ ucfirst($component->status) }}
                                    </span>
                                </div>

                                <div class="sce-side-row">
                                    <span class="sce-side-label">
                                        Structures
                                    </span>

                                    <span class="sce-side-value">
                                        {{ $structureCount }}
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Assignment Warning --}}
                    @if($structureCount > 0)

                        <div class="sce-card">

                            <div class="sce-card-header">
                                <h3>Structure Assignments</h3>
                            </div>

                            <div class="sce-card-body">

                                <div class="sce-assignment-note">
                                    This component is currently assigned to
                                    <strong>{{ $structureCount }}</strong>
                                    salary {{ $structureCount === 1 ? 'structure' : 'structures' }}.
                                </div>

                                <div
                                    class="sce-alert sce-alert-warning"
                                    style="margin-top: 10px;"
                                >
                                    Changes made here affect the component's master configuration. Structure-specific overrides should continue to be managed from the salary structure.
                                </div>

                            </div>

                        </div>

                    @endif

                    {{-- Status --}}
                    <div class="sce-card">

                        <div class="sce-card-header">
                            <h3>Component Status</h3>
                            <p>Control whether this component is available for new payroll configuration.</p>
                        </div>

                        <div class="sce-card-body">

                            <div class="sce-status-box">

                                <div class="sce-status-option">

                                    <input
                                        type="radio"
                                        id="status_active"
                                        name="status"
                                        value="active"
                                        form="salaryComponentForm"
                                        {{ $status === 'active' ? 'checked' : '' }}
                                    >

                                    <label for="status_active">

                                        <span class="sce-status-dot sce-status-dot-active"></span>

                                        <span class="sce-status-text">
                                            <span class="sce-status-title">
                                                Active
                                            </span>

                                            <span class="sce-status-description">
                                                Available for salary structure configuration.
                                            </span>
                                        </span>

                                    </label>

                                </div>

                                <div class="sce-status-option">

                                    <input
                                        type="radio"
                                        id="status_inactive"
                                        name="status"
                                        value="inactive"
                                        form="salaryComponentForm"
                                        {{ $status === 'inactive' ? 'checked' : '' }}
                                    >

                                    <label for="status_inactive">

                                        <span class="sce-status-dot sce-status-dot-inactive"></span>

                                        <span class="sce-status-text">
                                            <span class="sce-status-title">
                                                Inactive
                                            </span>

                                            <span class="sce-status-description">
                                                Hidden from normal active component selection.
                                            </span>
                                        </span>

                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Guidance --}}
                    <div class="sce-card">

                        <div class="sce-card-header">
                            <h3>Configuration Guide</h3>
                        </div>

                        <div class="sce-card-body">

                            <div class="sce-alert sce-alert-info">
                                <strong>Fixed Amount</strong><br>
                                Use when the component has a specific monetary amount, such as a fixed allowance.
                            </div>

                            <div
                                class="sce-alert sce-alert-info"
                                style="margin-top: 9px;"
                            >
                                <strong>Percentage</strong><br>
                                Use when the component is calculated as a percentage of a defined payroll basis.
                            </div>

                            <div
                                class="sce-alert sce-alert-info"
                                style="margin-top: 9px;"
                            >
                                <strong>Percentage of Basic</strong><br>
                                Use when the component should be calculated directly against the employee's applicable basic salary.
                            </div>

                        </div>

                    </div>

                    {{-- Delete --}}
                    @if($structureCount === 0)

                        <div class="sce-danger-zone">

                            <div class="sce-danger-header">
                                Delete Component
                            </div>

                            <div class="sce-danger-body">

                                <p>
                                    This component is not assigned to any salary structure, so it can be permanently deleted.
                                </p>

                                <button
                                    type="submit"
                                    form="deleteSalaryComponentForm"
                                    class="sce-btn sce-btn-danger"
                                    onclick="return confirm('Are you sure you want to permanently delete this salary component? This action cannot be undone.')"
                                >
                                    Delete Component
                                </button>

                            </div>

                        </div>

                    @else

                        <div class="sce-alert sce-alert-success">
                            <strong>Deletion protected.</strong>
                            This component is assigned to salary structures and cannot be deleted until those assignments are removed.
                        </div>

                    @endif

                </div>

            </div>

        </form>

        {{-- ================================================================
             DELETE FORM
        ================================================================= --}}
        @if($structureCount === 0)

            <form
                method="POST"
                action="{{ route('salary-components.destroy', $component) }}"
                id="deleteSalaryComponentForm"
                style="display: none;"
            >
                @csrf
                @method('DELETE')
            </form>

        @endif

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const calculationType = document.getElementById('calculation_type');
            const defaultValue = document.getElementById('default_value');
            const minimumValue = document.getElementById('minimum_value');
            const maximumValue = document.getElementById('maximum_value');

            const valueSuffix = document.getElementById('valueSuffix');
            const minimumSuffix = document.getElementById('minimumSuffix');
            const maximumSuffix = document.getElementById('maximumSuffix');

            const calculationHelp = document.getElementById('calculationHelp');
            const calculationExample = document.getElementById('calculationExample');

            function updateCalculationUI() {

                if (!calculationType) {
                    return;
                }

                const type = calculationType.value;

                if (
                    type === 'percentage' ||
                    type === 'percentage_of_basic'
                ) {
                    valueSuffix.textContent = '%';
                    minimumSuffix.textContent = 'KES';
                    maximumSuffix.textContent = 'KES';

                    if (type === 'percentage') {

                        calculationHelp.textContent =
                            'Enter the default percentage. The payroll engine will determine the applicable calculation basis.';

                        calculationExample.innerHTML =
                            '<strong>Example:</strong> A value of 10 means 10% of the configured payroll calculation basis.';

                    } else {

                        calculationHelp.textContent =
                            'Enter the percentage to apply directly against the employee’s applicable basic salary.';

                        calculationExample.innerHTML =
                            '<strong>Example:</strong> If basic salary is KES 50,000 and the value is 10%, the calculated component is KES 5,000 before any configured limits.';

                    }

                } else {

                    valueSuffix.textContent = 'KES';
                    minimumSuffix.textContent = 'KES';
                    maximumSuffix.textContent = 'KES';

                    calculationHelp.textContent =
                        'Enter the default monetary amount for this component.';

                    calculationExample.innerHTML =
                        '<strong>Example:</strong> A value of 5,000 means a default component amount of KES 5,000 before any applicable payroll adjustments.';
                }
            }

            calculationType?.addEventListener('change', updateCalculationUI);

            updateCalculationUI();

            const codeInput = document.getElementById('code');

            codeInput?.addEventListener('input', function () {
                this.value = this.value
                    .toUpperCase()
                    .replace(/\s+/g, '_');
            });

            const minimumInput = document.getElementById('minimum_value');
            const maximumInput = document.getElementById('maximum_value');

            function validateLimits() {

                if (!minimumInput || !maximumInput) {
                    return;
                }

                const minimum = parseFloat(minimumInput.value);
                const maximum = parseFloat(maximumInput.value);

                if (
                    !Number.isNaN(minimum) &&
                    !Number.isNaN(maximum) &&
                    maximum < minimum
                ) {
                    maximumInput.setCustomValidity(
                        'Maximum value must be greater than or equal to minimum value.'
                    );
                } else {
                    maximumInput.setCustomValidity('');
                }
            }

            minimumInput?.addEventListener('input', validateLimits);
            maximumInput?.addEventListener('input', validateLimits);

            document
                .getElementById('salaryComponentForm')
                ?.addEventListener('submit', function () {
                    validateLimits();
                });

        });
    </script>

</x-app-layout>