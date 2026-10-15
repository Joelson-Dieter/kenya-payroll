<x-app-layout title="Create NITA Rate">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6b7f87;
            --kp-bg: #f5f8fa;
            --kp-white: #ffffff;
            --kp-success: #1f7a52;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6a00;
            --kp-warning-soft: #fff8e6;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff1f0;
            --kp-shadow: 0 10px 28px rgba(13, 65, 84, 0.08);
        }

        .bf-nita-create-page {
            width: 100%;
            max-width: 100%;
            padding: 18px 20px 32px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .bf-page-header {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 22px;
            margin-bottom: 18px;
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #f7fafb 58%,
                #f1f7f9 100%
            );
            border: 1px solid var(--kp-border);
            border-radius: 16px;
            box-shadow: var(--kp-shadow);
        }

        .bf-page-header::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 5px;
            background: var(--kp-primary);
        }

        .bf-header-left {
            min-width: 0;
        }

        .bf-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 8px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .bf-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .bf-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .bf-breadcrumb-separator {
            color: #9aabb1;
        }

        .bf-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 5px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .bf-eyebrow i {
            font-size: 13px;
        }

        .bf-page-title {
            margin: 0;
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
            color: var(--kp-text);
        }

        .bf-page-description {
            margin: 7px 0 0;
            max-width: 780px;
            color: var(--kp-muted);
            line-height: 1.55;
        }

        .bf-header-actions {
            flex-shrink: 0;
        }

        .bf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all .18s ease;
            white-space: nowrap;
        }

        .bf-btn-secondary {
            color: var(--kp-primary);
            background: #ffffff;
            border-color: var(--kp-border);
        }

        .bf-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #c5d9df;
        }

        .bf-btn-primary {
            color: #ffffff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 6px 16px rgba(13, 65, 84, .16);
        }

        .bf-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .bf-form-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 18px;
            align-items: start;
        }

        .bf-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(13, 65, 84, 0.06);
            overflow: hidden;
        }

        .bf-card + .bf-card {
            margin-top: 18px;
        }

        .bf-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbfc 100%);
            border-bottom: 1px solid var(--kp-border);
        }

        .bf-card-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d6e7ec;
        }

        .bf-card-heading {
            min-width: 0;
        }

        .bf-card-title {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: var(--kp-text);
        }

        .bf-card-subtitle {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .bf-card-body {
            padding: 18px;
        }

        .bf-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .bf-form-group {
            min-width: 0;
        }

        .bf-form-group.full-width {
            grid-column: 1 / -1;
        }

        .bf-label {
            display: block;
            margin-bottom: 7px;
            color: var(--kp-text);
            font-size: 15px;
            font-weight: 700;
        }

        .bf-required {
            color: var(--kp-danger);
        }

        .bf-input,
        .bf-textarea {
            width: 100%;
            border: 1px solid #cbdbe0;
            border-radius: 9px;
            background: #ffffff;
            color: var(--kp-text);
            font-size: 16px;
            line-height: 1.45;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .bf-input {
            height: 44px;
            padding: 9px 12px;
        }

        .bf-textarea {
            min-height: 110px;
            padding: 10px 12px;
            resize: vertical;
        }

        .bf-input:focus,
        .bf-textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .bf-input::placeholder,
        .bf-textarea::placeholder {
            color: #9aabb1;
        }

        .bf-help {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .bf-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 14px;
            font-weight: 600;
        }

        .bf-checkbox-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 14px;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            background: #fbfdfe;
        }

        .bf-checkbox {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: var(--kp-primary);
            flex-shrink: 0;
        }

        .bf-checkbox-content {
            min-width: 0;
        }

        .bf-checkbox-label {
            display: block;
            margin: 0;
            color: var(--kp-text);
            font-weight: 700;
            cursor: pointer;
        }

        .bf-checkbox-help {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .bf-info-box {
            display: flex;
            gap: 11px;
            padding: 14px;
            border: 1px solid #cfe1e7;
            border-radius: 11px;
            background: var(--kp-primary-soft);
            color: var(--kp-text);
        }

        .bf-info-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 9px;
            color: var(--kp-primary);
            background: #ffffff;
            border: 1px solid #d4e5ea;
        }

        .bf-info-content strong {
            display: block;
            margin-bottom: 3px;
            font-size: 15px;
        }

        .bf-info-content p {
            margin: 0;
            color: #536d77;
            font-size: 14px;
            line-height: 1.5;
        }

        .bf-sidebar-card {
            position: sticky;
            top: 18px;
        }

        .bf-rate-display {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(135deg, #f4fafc 0%, #ffffff 100%);
        }

        .bf-rate-label {
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .bf-rate-value {
            margin-top: 4px;
            color: var(--kp-primary);
            font-size: 31px;
            line-height: 1.15;
            font-weight: 900;
        }

        .bf-rate-caption {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .bf-workflow {
            padding: 18px;
        }

        .bf-workflow-title {
            margin: 0 0 13px;
            font-size: 16px;
            font-weight: 800;
            color: var(--kp-text);
        }

        .bf-workflow-step {
            position: relative;
            display: flex;
            gap: 11px;
            padding-bottom: 17px;
        }

        .bf-workflow-step:last-child {
            padding-bottom: 0;
        }

        .bf-workflow-step:not(:last-child)::before {
            content: "";
            position: absolute;
            top: 25px;
            left: 11px;
            width: 1px;
            height: calc(100% - 10px);
            background: #d7e4e8;
        }

        .bf-step-icon {
            position: relative;
            z-index: 1;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 50%;
            color: var(--kp-primary);
            background: #ffffff;
            border: 1px solid #bfd4db;
            font-size: 11px;
        }

        .bf-step-content strong {
            display: block;
            margin-bottom: 2px;
            color: var(--kp-text);
            font-size: 15px;
        }

        .bf-step-content span {
            display: block;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .bf-warning-box {
            margin-top: 18px;
            padding: 14px;
            border: 1px solid #eadcae;
            border-radius: 11px;
            background: var(--kp-warning-soft);
        }

        .bf-warning-box strong {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--kp-warning);
            font-size: 15px;
        }

        .bf-warning-box p {
            margin: 6px 0 0;
            color: #715f2d;
            font-size: 14px;
            line-height: 1.5;
        }

        .bf-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 15px 18px;
            border-top: 1px solid var(--kp-border);
            background: #fbfdfe;
        }

        @media (max-width: 1000px) {
            .bf-form-layout {
                grid-template-columns: 1fr;
            }

            .bf-sidebar-card {
                position: static;
            }
        }

        @media (max-width: 720px) {
            .bf-nita-create-page {
                padding: 14px 12px 25px;
            }

            .bf-page-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .bf-header-actions {
                width: 100%;
            }

            .bf-header-actions .bf-btn {
                width: 100%;
            }

            .bf-form-grid {
                grid-template-columns: 1fr;
            }

            .bf-form-group.full-width {
                grid-column: auto;
            }

            .bf-card-body {
                padding: 15px;
            }

            .bf-form-actions {
                flex-direction: column-reverse;
            }

            .bf-form-actions .bf-btn {
                width: 100%;
            }
        }
    </style>

    <div class="bf-nita-create-page">

        {{-- Page Header --}}
        <div class="bf-page-header">
            <div class="bf-header-left">

                <div class="bf-breadcrumbs">
                    <a href="{{ route('nita-rates.index') }}">
                        NITA Rates
                    </a>

                    <span class="bf-breadcrumb-separator">/</span>

                    <span>Create Rate</span>
                </div>

                <div class="bf-eyebrow">
                    <i class="fa-solid fa-landmark"></i>
                    Statutory Compliance
                </div>

                <h1 class="bf-page-title">
                    Create NITA Rate
                </h1>

                <p class="bf-page-description">
                    Configure a NITA Industrial Training Levy rate for use when calculating
                    the employer's monthly statutory liability.
                </p>

            </div>

            <div class="bf-header-actions">
                <a href="{{ route('nita-rates.index') }}" class="bf-btn bf-btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to NITA Rates
                </a>
            </div>
        </div>

        <form action="{{ route('nita-rates.store') }}" method="POST">
            @csrf

            <div class="bf-form-layout">

                {{-- Main Form --}}
                <div class="bf-form-main">

                    {{-- Rate Details --}}
                    <div class="bf-card">
                        <div class="bf-card-header">
                            <div class="bf-card-icon">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>

                            <div class="bf-card-heading">
                                <h2 class="bf-card-title">
                                    Rate Details
                                </h2>

                                <p class="bf-card-subtitle">
                                    Define the applicable NITA levy and its effective period.
                                </p>
                            </div>
                        </div>

                        <div class="bf-card-body">

                            <div class="bf-form-grid">

                                {{-- Name --}}
                                <div class="bf-form-group full-width">
                                    <label for="name" class="bf-label">
                                        Rate Name
                                        <span class="bf-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        class="bf-input"
                                        value="{{ old('name') }}"
                                        placeholder="e.g. NITA - Current Rate"
                                        required
                                    >

                                    <p class="bf-help">
                                        Give this configuration a clear name for identification
                                        in statutory settings and payroll processing.
                                    </p>

                                    @error('name')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Levy Amount --}}
                                <div class="bf-form-group">
                                    <label for="levy_amount" class="bf-label">
                                        Levy Amount per Employee
                                        <span class="bf-required">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        name="levy_amount"
                                        id="levy_amount"
                                        class="bf-input"
                                        value="{{ old('levy_amount', '50.00') }}"
                                        min="0"
                                        step="0.01"
                                        required
                                    >

                                    <p class="bf-help">
                                        Current statutory rate: KSh 50.00 per employee per month.
                                    </p>

                                    @error('levy_amount')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Effective From --}}
                                <div class="bf-form-group">
                                    <label for="effective_from" class="bf-label">
                                        Effective From
                                        <span class="bf-required">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        name="effective_from"
                                        id="effective_from"
                                        class="bf-input"
                                        value="{{ old('effective_from', now()->format('Y-m-d')) }}"
                                        required
                                    >

                                    <p class="bf-help">
                                        Date from which this levy configuration becomes applicable.
                                    </p>

                                    @error('effective_from')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Effective To --}}
                                <div class="bf-form-group">
                                    <label for="effective_to" class="bf-label">
                                        Effective To
                                    </label>

                                    <input
                                        type="date"
                                        name="effective_to"
                                        id="effective_to"
                                        class="bf-input"
                                        value="{{ old('effective_to') }}"
                                    >

                                    <p class="bf-help">
                                        Leave blank if this is the current active rate.
                                    </p>

                                    @error('effective_to')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Active --}}
                                <div class="bf-form-group">
                                    <label class="bf-label">
                                        Status
                                    </label>

                                    <div class="bf-checkbox-row">
                                        <input
                                            type="checkbox"
                                            name="is_active"
                                            id="is_active"
                                            value="1"
                                            class="bf-checkbox"
                                            {{ old('is_active', true) ? 'checked' : '' }}
                                        >

                                        <div class="bf-checkbox-content">
                                            <label for="is_active" class="bf-checkbox-label">
                                                Set this rate as active
                                            </label>

                                            <p class="bf-checkbox-help">
                                                Active rates are available for statutory payroll
                                                calculations.
                                            </p>
                                        </div>
                                    </div>

                                    @error('is_active')
                                        <div class="bf-error">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="bf-card">

                        <div class="bf-card-header">
                            <div class="bf-card-icon">
                                <i class="fa-solid fa-note-sticky"></i>
                            </div>

                            <div class="bf-card-heading">
                                <h2 class="bf-card-title">
                                    Notes
                                </h2>

                                <p class="bf-card-subtitle">
                                    Add supporting information about this rate.
                                </p>
                            </div>
                        </div>

                        <div class="bf-card-body">

                            <div class="bf-form-group">
                                <label for="notes" class="bf-label">
                                    Notes
                                </label>

                                <textarea
                                    name="notes"
                                    id="notes"
                                    class="bf-textarea"
                                    placeholder="Enter any relevant notes about this NITA rate..."
                                >{{ old('notes', 'Current NITA Industrial Training Levy. Flat KSh 50.00 per employee per month, payable by the employer and not deducted from employee salaries.') }}</textarea>

                                @error('notes')
                                    <div class="bf-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    {{-- Compliance Information --}}
                    <div class="bf-card">

                        <div class="bf-card-header">
                            <div class="bf-card-icon">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>

                            <div class="bf-card-heading">
                                <h2 class="bf-card-title">
                                    NITA Treatment in Payroll
                                </h2>

                                <p class="bf-card-subtitle">
                                    Important statutory treatment for this configuration.
                                </p>
                            </div>
                        </div>

                        <div class="bf-card-body">

                            <div class="bf-info-box">
                                <div class="bf-info-icon">
                                    <i class="fa-solid fa-building"></i>
                                </div>

                                <div class="bf-info-content">
                                    <strong>
                                        Employer-paid statutory levy
                                    </strong>

                                    <p>
                                        NITA is calculated as a flat levy per eligible employee
                                        per month. It is an employer liability and must not be
                                        deducted from the employee's gross or net salary.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="bf-card">

                        <div class="bf-form-actions">

                            <a
                                href="{{ route('nita-rates.index') }}"
                                class="bf-btn bf-btn-secondary"
                            >
                                <i class="fa-solid fa-xmark"></i>
                                Cancel
                            </a>

                            <button type="submit" class="bf-btn bf-btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Save NITA Rate
                            </button>

                        </div>

                    </div>

                </div>

                {{-- Sidebar --}}
                <aside class="bf-sidebar-card">

                    {{-- Current Reference Rate --}}
                    <div class="bf-card">

                        <div class="bf-rate-display">
                            <div class="bf-rate-label">
                                Current Reference Rate
                            </div>

                            <div class="bf-rate-value">
                                KSh 50.00
                            </div>

                            <div class="bf-rate-caption">
                                per employee / month
                            </div>
                        </div>

                        <div class="bf-workflow">

                            <h3 class="bf-workflow-title">
                                NITA Configuration
                            </h3>

                            <div class="bf-workflow-step">
                                <div class="bf-step-icon">
                                    <i class="fa-solid fa-1"></i>
                                </div>

                                <div class="bf-step-content">
                                    <strong>Configure Rate</strong>
                                    <span>
                                        Define the levy amount and effective dates.
                                    </span>
                                </div>
                            </div>

                            <div class="bf-workflow-step">
                                <div class="bf-step-icon">
                                    <i class="fa-solid fa-2"></i>
                                </div>

                                <div class="bf-step-content">
                                    <strong>Payroll Calculation</strong>
                                    <span>
                                        The applicable rate is multiplied by eligible employees.
                                    </span>
                                </div>
                            </div>

                            <div class="bf-workflow-step">
                                <div class="bf-step-icon">
                                    <i class="fa-solid fa-3"></i>
                                </div>

                                <div class="bf-step-content">
                                    <strong>Employer Liability</strong>
                                    <span>
                                        The resulting amount is recorded as an employer statutory
                                        liability.
                                    </span>
                                </div>
                            </div>

                            <div class="bf-warning-box">
                                <strong>
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    Important
                                </strong>

                                <p>
                                    NITA is not an employee deduction. Do not include the levy
                                    in employee statutory deductions or reduce employee net pay
                                    because of NITA.
                                </p>
                            </div>

                        </div>

                    </div>

                </aside>

            </div>

        </form>

    </div>

</x-app-layout>