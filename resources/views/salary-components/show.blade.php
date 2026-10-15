<x-app-layout title="Salary Component">

    <style>
        .sc-show-page {
            --sc-primary: #0d4154;
            --sc-primary-dark: #092f3d;
            --sc-primary-light: #eaf3f6;
            --sc-border: #d9e3e7;
            --sc-muted: #667780;
            --sc-text: #182a31;
            --sc-success: #16734a;
            --sc-success-bg: #e9f7f0;
            --sc-warning: #9a6700;
            --sc-warning-bg: #fff7df;
            --sc-danger: #b42318;
            --sc-danger-bg: #fff0ee;
            font-size: 16px;
            color: var(--sc-text);
            width: 100%;
            max-width: none;
        }

        .sc-show-page *,
        .sc-show-page *::before,
        .sc-show-page *::after {
            box-sizing: border-box;
        }

        .sc-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .sc-header-left {
            min-width: 0;
        }

        .sc-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 7px;
            color: var(--sc-muted);
            font-size: 14px;
        }

        .sc-breadcrumb a {
            color: var(--sc-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .sc-breadcrumb a:hover {
            text-decoration: underline;
        }

        .sc-breadcrumb-separator {
            color: #a5b3b9;
        }

        .sc-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .sc-title {
            margin: 0;
            font-size: 24px;
            line-height: 1.25;
            font-weight: 800;
            color: var(--sc-primary);
            letter-spacing: -0.02em;
        }

        .sc-subtitle {
            margin: 5px 0 0;
            color: var(--sc-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .sc-code-badge {
            display: inline-flex;
            align-items: center;
            min-height: 29px;
            padding: 4px 10px;
            border-radius: 7px;
            background: var(--sc-primary-light);
            border: 1px solid #c9dce3;
            color: var(--sc-primary);
            font-size: 13px;
            font-weight: 800;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        .sc-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            flex-shrink: 0;
        }

        .sc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            border-radius: 7px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: 0.18s ease;
            white-space: nowrap;
        }

        .sc-btn-primary {
            background: var(--sc-primary);
            color: #fff;
            border-color: var(--sc-primary);
        }

        .sc-btn-primary:hover {
            background: var(--sc-primary-dark);
            border-color: var(--sc-primary-dark);
        }

        .sc-btn-secondary {
            background: #fff;
            color: var(--sc-primary);
            border-color: var(--sc-border);
        }

        .sc-btn-secondary:hover {
            background: #f5f9fa;
            border-color: #b9ccd3;
        }

        .sc-btn-success {
            background: #eef9f3;
            color: var(--sc-success);
            border-color: #bfe4d0;
        }

        .sc-btn-success:hover {
            background: #e2f4eb;
        }

        .sc-btn-danger {
            background: #fff;
            color: var(--sc-danger);
            border-color: #e7c1bd;
        }

        .sc-btn-danger:hover {
            background: var(--sc-danger-bg);
        }

        .sc-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--sc-border);
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(13, 65, 84, 0.06);
            overflow: hidden;
        }

        .sc-card::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--sc-primary),
                #2d7187,
                transparent
            );
            opacity: 0.75;
        }

        .sc-card-header {
            padding: 15px 18px;
            border-bottom: 1px solid #e5ecef;
            background: #fbfdfe;
        }

        .sc-card-header h2,
        .sc-card-header h3 {
            margin: 0;
            color: var(--sc-primary);
            font-size: 17px;
            line-height: 1.35;
            font-weight: 800;
        }

        .sc-card-header p {
            margin: 4px 0 0;
            color: var(--sc-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .sc-card-body {
            padding: 18px;
        }

        .sc-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(300px, 0.85fr);
            gap: 16px;
            align-items: start;
        }

        .sc-left-stack,
        .sc-right-stack {
            display: grid;
            gap: 16px;
            min-width: 0;
        }

        .sc-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }

        .sc-summary {
            position: relative;
            padding: 15px;
            border: 1px solid var(--sc-border);
            border-radius: 9px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbfc 100%);
            overflow: hidden;
        }

        .sc-summary::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--sc-primary);
        }

        .sc-summary-label {
            margin-bottom: 6px;
            color: var(--sc-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .sc-summary-value {
            color: var(--sc-primary);
            font-size: 20px;
            line-height: 1.2;
            font-weight: 800;
        }

        .sc-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
        }

        .sc-status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .sc-status-active {
            color: var(--sc-success);
            background: var(--sc-success-bg);
        }

        .sc-status-inactive {
            color: #6d7478;
            background: #eef1f2;
        }

        .sc-type-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 800;
            border: 1px solid transparent;
        }

        .sc-type-earning {
            color: #146c43;
            background: #eaf7f0;
            border-color: #c7e8d5;
        }

        .sc-type-deduction {
            color: #a33b32;
            background: #fff0ee;
            border-color: #edcbc7;
        }

        .sc-type-employer {
            color: #345f8a;
            background: #edf4fb;
            border-color: #cfdfef;
        }

        .sc-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border: 1px solid var(--sc-border);
            border-radius: 8px;
            overflow: hidden;
        }

        .sc-detail {
            padding: 13px 15px;
            border-bottom: 1px solid #e7edef;
            min-width: 0;
        }

        .sc-detail:nth-child(odd) {
            border-right: 1px solid #e7edef;
        }

        .sc-detail:nth-last-child(-n + 2) {
            border-bottom: 0;
        }

        .sc-detail-label {
            margin-bottom: 4px;
            color: var(--sc-muted);
            font-size: 13px;
            font-weight: 700;
        }

        .sc-detail-value {
            color: var(--sc-text);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .sc-detail-value.muted {
            color: #87949a;
            font-weight: 500;
        }

        .sc-flag-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .sc-flag {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 12px;
            border: 1px solid var(--sc-border);
            border-radius: 8px;
            background: #fff;
        }

        .sc-flag-label {
            color: var(--sc-text);
            font-size: 14px;
            font-weight: 700;
        }

        .sc-yes,
        .sc-no {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 48px;
            padding: 4px 7px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 800;
        }

        .sc-yes {
            color: var(--sc-success);
            background: var(--sc-success-bg);
        }

        .sc-no {
            color: #707b80;
            background: #f0f2f3;
        }

        .sc-value-box {
            padding: 15px;
            border: 1px solid #d6e3e8;
            border-radius: 8px;
            background: #f7fbfc;
        }

        .sc-value-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #e1eaed;
        }

        .sc-value-row:first-child {
            padding-top: 0;
        }

        .sc-value-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .sc-value-label {
            color: var(--sc-muted);
            font-size: 14px;
            font-weight: 600;
        }

        .sc-value-number {
            color: var(--sc-primary);
            font-size: 15px;
            font-weight: 800;
            text-align: right;
        }

        .sc-info {
            padding: 13px 14px;
            border-radius: 8px;
            border: 1px solid #cbdfe6;
            background: #f0f7f9;
            color: #28505e;
            font-size: 14px;
            line-height: 1.55;
        }

        .sc-info strong {
            color: var(--sc-primary);
        }

        .sc-warning {
            padding: 13px 14px;
            border-radius: 8px;
            border: 1px solid #efd99e;
            background: var(--sc-warning-bg);
            color: #6e5000;
            font-size: 14px;
            line-height: 1.55;
        }

        .sc-warning strong {
            color: #7c5800;
        }

        .sc-table-wrap {
            overflow-x: auto;
            border: 1px solid var(--sc-border);
            border-radius: 8px;
        }

        .sc-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .sc-table th {
            padding: 11px 13px;
            background: #f7fafb;
            border-bottom: 1px solid var(--sc-border);
            color: var(--sc-muted);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            text-align: left;
            white-space: nowrap;
        }

        .sc-table td {
            padding: 12px 13px;
            border-bottom: 1px solid #e8edef;
            color: var(--sc-text);
            font-size: 14px;
            vertical-align: middle;
        }

        .sc-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .sc-table tbody tr:hover {
            background: #fbfdfe;
        }

        .sc-structure-name {
            color: var(--sc-primary);
            font-weight: 800;
            text-decoration: none;
        }

        .sc-structure-name:hover {
            text-decoration: underline;
        }

        .sc-mini-code {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 5px;
            background: #f1f5f6;
            color: #52646c;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            font-weight: 700;
        }

        .sc-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            flex-wrap: wrap;
        }

        .sc-action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid var(--sc-border);
            background: #fff;
            color: var(--sc-primary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .sc-action-link:hover {
            background: #f3f8fa;
        }

        .sc-danger-zone {
            border: 1px solid #e8c9c5;
            border-radius: 9px;
            background: #fffafa;
            overflow: hidden;
        }

        .sc-danger-zone-header {
            padding: 13px 15px;
            border-bottom: 1px solid #eed7d4;
            color: var(--sc-danger);
            font-size: 15px;
            font-weight: 800;
        }

        .sc-danger-zone-body {
            padding: 14px 15px;
        }

        .sc-danger-zone-body p {
            margin: 0 0 12px;
            color: #6f5b58;
            font-size: 14px;
            line-height: 1.5;
        }

        .sc-form-inline {
            display: inline;
        }

        .sc-flash {
            margin-bottom: 15px;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid;
            font-size: 14px;
            line-height: 1.45;
        }

        .sc-flash-success {
            color: #12603e;
            background: #edf9f3;
            border-color: #c6e7d5;
        }

        .sc-flash-error {
            color: #9f261c;
            background: #fff1ef;
            border-color: #edc9c4;
        }

        .sc-empty {
            padding: 28px 18px;
            text-align: center;
            color: var(--sc-muted);
            font-size: 14px;
        }

        .sc-empty strong {
            display: block;
            margin-bottom: 4px;
            color: var(--sc-primary);
            font-size: 15px;
        }

        @media (max-width: 1100px) {
            .sc-layout {
                grid-template-columns: 1fr;
            }

            .sc-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .sc-header {
                flex-direction: column;
            }

            .sc-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .sc-details,
            .sc-flag-grid {
                grid-template-columns: 1fr;
            }

            .sc-detail:nth-child(odd) {
                border-right: 0;
            }

            .sc-detail:nth-last-child(-n + 2) {
                border-bottom: 1px solid #e7edef;
            }

            .sc-detail:last-child {
                border-bottom: 0;
            }
        }

        @media (max-width: 520px) {
            .sc-summary-grid {
                grid-template-columns: 1fr;
            }

            .sc-title {
                font-size: 21px;
            }

            .sc-card-body {
                padding: 14px;
            }

            .sc-card-header {
                padding: 13px 14px;
            }

            .sc-btn {
                width: 100%;
            }

            .sc-header-actions {
                display: grid;
                grid-template-columns: 1fr;
                width: 100%;
            }
        }
    </style>

    @php
        $type = $salaryComponent->type;
        $calculationType = $salaryComponent->calculation_type;

        $typeLabel = match ($type) {
            'earning' => 'Earning',
            'deduction' => 'Deduction',
            'employer' => 'Employer Contribution',
            default => ucfirst($type),
        };

        $calculationLabel = match ($calculationType) {
            'fixed' => 'Fixed Amount',
            'percentage' => 'Percentage',
            'percentage_of_basic' => 'Percentage of Basic Salary',
            default => ucwords(str_replace('_', ' ', $calculationType)),
        };

        $defaultValue = (float) $salaryComponent->default_value;

        $formatAmount = function ($value) {
            if ($value === null || $value === '') {
                return 'Not set';
            }

            return 'KES ' . number_format((float) $value, 2);
        };

        $formatCalculationValue = function ($value) use ($calculationType) {
            if ($value === null || $value === '') {
                return 'Not set';
            }

            if ($calculationType === 'percentage' || $calculationType === 'percentage_of_basic') {
                return number_format((float) $value, 2) . '%';
            }

            return 'KES ' . number_format((float) $value, 2);
        };
    @endphp

    <div class="sc-show-page">

        {{-- ================================================================
             HEADER
        ================================================================= --}}
        <div class="sc-header">

            <div class="sc-header-left">

                <div class="sc-breadcrumb">
                    <a href="{{ route('salary-components.index') }}">
                        Salary Components
                    </a>

                    <span class="sc-breadcrumb-separator">/</span>

                    <span>{{ $salaryComponent->name }}</span>
                </div>

                <div class="sc-title-row">
                    <h1 class="sc-title">
                        {{ $salaryComponent->name }}
                    </h1>

                    <span class="sc-code-badge">
                        {{ $salaryComponent->code }}
                    </span>
                </div>

                <p class="sc-subtitle">
                    Review payroll configuration, statutory treatment and salary structure assignments.
                </p>

            </div>

            <div class="sc-header-actions">

                <a
                    href="{{ route('salary-components.index') }}"
                    class="sc-btn sc-btn-secondary"
                >
                    ← Back
                </a>

                <a
                    href="{{ route('salary-components.edit', $salaryComponent) }}"
                    class="sc-btn sc-btn-primary"
                >
                    Edit Component
                </a>

                @if($salaryComponent->status === 'active')

                    <form
                        method="POST"
                        action="{{ route('salary-components.deactivate', $salaryComponent) }}"
                        class="sc-form-inline"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="sc-btn sc-btn-danger"
                            onclick="return confirm('Deactivate this salary component?')"
                        >
                            Deactivate
                        </button>
                    </form>

                @else

                    <form
                        method="POST"
                        action="{{ route('salary-components.activate', $salaryComponent) }}"
                        class="sc-form-inline"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="sc-btn sc-btn-success"
                        >
                            Activate
                        </button>
                    </form>

                @endif

            </div>

        </div>

        {{-- ================================================================
             FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div class="sc-flash sc-flash-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="sc-flash sc-flash-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- ================================================================
             SUMMARY
        ================================================================= --}}
        <div class="sc-summary-grid" style="margin-bottom: 16px;">

            <div class="sc-summary">
                <div class="sc-summary-label">Component Type</div>

                <div class="sc-summary-value">
                    <span class="sc-type-badge sc-type-{{ $type }}">
                        {{ $typeLabel }}
                    </span>
                </div>
            </div>

            <div class="sc-summary">
                <div class="sc-summary-label">Calculation</div>

                <div class="sc-summary-value" style="font-size: 16px;">
                    {{ $calculationLabel }}
                </div>
            </div>

            <div class="sc-summary">
                <div class="sc-summary-label">Default Value</div>

                <div class="sc-summary-value">
                    {{ $formatCalculationValue($defaultValue) }}
                </div>
            </div>

            <div class="sc-summary">
                <div class="sc-summary-label">Status</div>

                <div class="sc-summary-value">
                    @if($salaryComponent->status === 'active')
                        <span class="sc-status sc-status-active">
                            Active
                        </span>
                    @else
                        <span class="sc-status sc-status-inactive">
                            Inactive
                        </span>
                    @endif
                </div>
            </div>

        </div>

        <div class="sc-layout">

            {{-- ============================================================
                 LEFT COLUMN
            ============================================================= --}}
            <div class="sc-left-stack">

                {{-- Component Details --}}
                <div class="sc-card">

                    <div class="sc-card-header">
                        <h2>Component Details</h2>
                        <p>Core information used when configuring payroll structures.</p>
                    </div>

                    <div class="sc-card-body">

                        <div class="sc-details">

                            <div class="sc-detail">
                                <div class="sc-detail-label">Name</div>
                                <div class="sc-detail-value">
                                    {{ $salaryComponent->name }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">Code</div>
                                <div class="sc-detail-value">
                                    <span class="sc-mini-code">
                                        {{ $salaryComponent->code }}
                                    </span>
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">Type</div>
                                <div class="sc-detail-value">
                                    <span class="sc-type-badge sc-type-{{ $type }}">
                                        {{ $typeLabel }}
                                    </span>
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">Calculation Type</div>
                                <div class="sc-detail-value">
                                    {{ $calculationLabel }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">Default Value</div>
                                <div class="sc-detail-value">
                                    {{ $formatCalculationValue($salaryComponent->default_value) }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">Sort Order</div>
                                <div class="sc-detail-value">
                                    {{ number_format((int) $salaryComponent->sort_order) }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">Minimum Value</div>
                                <div class="sc-detail-value">
                                    {{ $formatAmount($salaryComponent->minimum_value) }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">Maximum Value</div>
                                <div class="sc-detail-value">
                                    {{ $formatAmount($salaryComponent->maximum_value) }}
                                </div>
                            </div>

                            <div class="sc-detail" style="grid-column: 1 / -1;">
                                <div class="sc-detail-label">Description</div>

                                <div class="sc-detail-value {{ blank($salaryComponent->description) ? 'muted' : '' }}">
                                    @if(blank($salaryComponent->description))
                                        No description provided.
                                    @else
                                        {!! nl2br(e($salaryComponent->description)) !!}
                                    @endif
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Payroll Treatment --}}
                <div class="sc-card">

                    <div class="sc-card-header">
                        <h2>Payroll Treatment</h2>
                        <p>
                            These flags determine how the component will be treated when payroll calculations are performed.
                        </p>
                    </div>

                    <div class="sc-card-body">

                        <div class="sc-flag-grid">

                            <div class="sc-flag">
                                <span class="sc-flag-label">Taxable</span>

                                @if($salaryComponent->taxable)
                                    <span class="sc-yes">Yes</span>
                                @else
                                    <span class="sc-no">No</span>
                                @endif
                            </div>

                            <div class="sc-flag">
                                <span class="sc-flag-label">Pensionable</span>

                                @if($salaryComponent->pensionable)
                                    <span class="sc-yes">Yes</span>
                                @else
                                    <span class="sc-no">No</span>
                                @endif
                            </div>

                            <div class="sc-flag">
                                <span class="sc-flag-label">Statutory</span>

                                @if($salaryComponent->statutory)
                                    <span class="sc-yes">Yes</span>
                                @else
                                    <span class="sc-no">No</span>
                                @endif
                            </div>

                            <div class="sc-flag">
                                <span class="sc-flag-label">Recurring</span>

                                @if($salaryComponent->recurring)
                                    <span class="sc-yes">Yes</span>
                                @else
                                    <span class="sc-no">No</span>
                                @endif
                            </div>

                        </div>

                        @if($salaryComponent->statutory)
                            <div class="sc-warning" style="margin-top: 12px;">
                                <strong>Statutory component:</strong>
                                This component is marked as statutory. Its actual calculation should be handled by the payroll calculation engine using the applicable Kenyan statutory rules rather than relying only on the default value.
                            </div>
                        @endif

                    </div>

                </div>

                {{-- Assigned Salary Structures --}}
                <div class="sc-card">

                    <div class="sc-card-header">
                        <h2>Salary Structure Assignments</h2>
                        <p>
                            Salary structures currently using this component and their configured values.
                        </p>
                    </div>

                    <div class="sc-card-body" style="padding: 0;">

                        @if($salaryComponent->salaryStructures->isNotEmpty())

                            <div class="sc-table-wrap" style="border: 0; border-radius: 0;">

                                <table class="sc-table">

                                    <thead>
                                        <tr>
                                            <th>Salary Structure</th>
                                            <th>Code</th>
                                            <th>Calculation</th>
                                            <th>Configured Value</th>
                                            <th>Status</th>
                                            <th style="text-align: right;">Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($salaryComponent->salaryStructures as $structure)

                                            @php
                                                $pivot = $structure->pivot;

                                                $pivotCalculation = $pivot->calculation_type
                                                    ?: $salaryComponent->calculation_type;

                                                $pivotValue = $pivot->value;

                                                $pivotCalculationLabel = match ($pivotCalculation) {
                                                    'fixed' => 'Fixed',
                                                    'percentage' => 'Percentage',
                                                    'percentage_of_basic' => '% of Basic',
                                                    default => ucwords(str_replace('_', ' ', $pivotCalculation)),
                                                };

                                                $pivotDisplayValue = $pivotValue === null
                                                    ? $salaryComponent->default_value
                                                    : $pivotValue;

                                                $pivotValueLabel = $pivotCalculation === 'fixed'
                                                    ? 'KES ' . number_format((float) $pivotDisplayValue, 2)
                                                    : number_format((float) $pivotDisplayValue, 2) . '%';
                                            @endphp

                                            <tr>

                                                <td>
                                                    <a
                                                        href="{{ route('salary-structures.show', $structure) }}"
                                                        class="sc-structure-name"
                                                    >
                                                        {{ $structure->name }}
                                                    </a>
                                                </td>

                                                <td>
                                                    <span class="sc-mini-code">
                                                        {{ $structure->code }}
                                                    </span>
                                                </td>

                                                <td>
                                                    {{ $pivotCalculationLabel }}
                                                </td>

                                                <td>
                                                    <strong>{{ $pivotValueLabel }}</strong>
                                                </td>

                                                <td>
                                                    @if(($pivot->enabled ?? true))
                                                        <span class="sc-status sc-status-active">
                                                            Enabled
                                                        </span>
                                                    @else
                                                        <span class="sc-status sc-status-inactive">
                                                            Disabled
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="sc-actions">
                                                        <a
                                                            href="{{ route('salary-structures.show', $structure) }}"
                                                            class="sc-action-link"
                                                        >
                                                            View Structure
                                                        </a>
                                                    </div>
                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        @else

                            <div class="sc-empty">
                                <strong>No salary structures assigned</strong>
                                This component has not yet been assigned to any salary structure.
                            </div>

                        @endif

                    </div>

                </div>

            </div>

            {{-- ============================================================
                 RIGHT COLUMN
            ============================================================= --}}
            <div class="sc-right-stack">

                {{-- Calculation Configuration --}}
                <div class="sc-card">

                    <div class="sc-card-header">
                        <h3>Calculation Configuration</h3>
                        <p>Default calculation parameters for this component.</p>
                    </div>

                    <div class="sc-card-body">

                        <div class="sc-value-box">

                            <div class="sc-value-row">
                                <span class="sc-value-label">
                                    Calculation Method
                                </span>

                                <span class="sc-value-number">
                                    {{ $calculationLabel }}
                                </span>
                            </div>

                            <div class="sc-value-row">
                                <span class="sc-value-label">
                                    Default Value
                                </span>

                                <span class="sc-value-number">
                                    {{ $formatCalculationValue($salaryComponent->default_value) }}
                                </span>
                            </div>

                            <div class="sc-value-row">
                                <span class="sc-value-label">
                                    Minimum
                                </span>

                                <span class="sc-value-number">
                                    {{ $salaryComponent->minimum_value !== null
                                        ? $formatAmount($salaryComponent->minimum_value)
                                        : 'No limit' }}
                                </span>
                            </div>

                            <div class="sc-value-row">
                                <span class="sc-value-label">
                                    Maximum
                                </span>

                                <span class="sc-value-number">
                                    {{ $salaryComponent->maximum_value !== null
                                        ? $formatAmount($salaryComponent->maximum_value)
                                        : 'No limit' }}
                                </span>
                            </div>

                        </div>

                        @if($calculationType === 'fixed')

                            <div class="sc-info" style="margin-top: 12px;">
                                <strong>Fixed amount:</strong>
                                the component uses a fixed monetary amount unless a salary structure provides an override.
                            </div>

                        @elseif($calculationType === 'percentage')

                            <div class="sc-info" style="margin-top: 12px;">
                                <strong>Percentage:</strong>
                                the percentage basis will be determined by the payroll calculation configuration when the payroll engine processes the component.
                            </div>

                        @elseif($calculationType === 'percentage_of_basic')

                            <div class="sc-info" style="margin-top: 12px;">
                                <strong>Percentage of basic:</strong>
                                the configured percentage is applied against the employee's applicable basic salary.
                            </div>

                        @endif

                    </div>

                </div>

                {{-- Component Usage --}}
                <div class="sc-card">

                    <div class="sc-card-header">
                        <h3>Component Usage</h3>
                        <p>Where this component is currently used.</p>
                    </div>

                    <div class="sc-card-body">

                        <div class="sc-details">

                            <div class="sc-detail">
                                <div class="sc-detail-label">
                                    Salary Structures
                                </div>

                                <div class="sc-detail-value">
                                    {{ $salaryComponent->salaryStructures->count() }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">
                                    Structure Configurations
                                </div>

                                <div class="sc-detail-value">
                                    {{ $salaryComponent->structureComponents->count() }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">
                                    Active Structures
                                </div>

                                <div class="sc-detail-value">
                                    {{ $salaryComponent->salaryStructures->where('status', 'active')->count() }}
                                </div>
                            </div>

                            <div class="sc-detail">
                                <div class="sc-detail-label">
                                    Enabled Assignments
                                </div>

                                <div class="sc-detail-value">
                                    {{ $salaryComponent->structureComponents->where('enabled', true)->count() }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- System Guidance --}}
                <div class="sc-card">

                    <div class="sc-card-header">
                        <h3>Payroll Guidance</h3>
                    </div>

                    <div class="sc-card-body">

                        <div class="sc-info">
                            Salary components define <strong>what</strong> is included in payroll. Salary structures determine <strong>how</strong> components are grouped and configured for employees.
                        </div>

                        <div class="sc-info" style="margin-top: 10px;">
                            Components marked as taxable, pensionable or statutory should be reviewed carefully before payroll processing.
                        </div>

                        <div class="sc-warning" style="margin-top: 10px;">
                            <strong>Important:</strong>
                            Kenyan PAYE, NSSF, SHA and other statutory calculations should be handled by the payroll calculation layer so that rates and thresholds can be updated without changing the component master data.
                        </div>

                    </div>

                </div>

                {{-- Delete --}}
                @if($salaryComponent->structureComponents->isEmpty())

                    <div class="sc-danger-zone">

                        <div class="sc-danger-zone-header">
                            Delete Salary Component
                        </div>

                        <div class="sc-danger-zone-body">

                            <p>
                                This component is not currently assigned to any salary structure and can be deleted.
                                Deleting it is permanent.
                            </p>

                            <form
                                method="POST"
                                action="{{ route('salary-components.destroy', $salaryComponent) }}"
                                onsubmit="return confirm('Are you sure you want to permanently delete this salary component? This action cannot be undone.')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="sc-btn sc-btn-danger"
                                >
                                    Delete Component
                                </button>
                            </form>

                        </div>

                    </div>

                @else

                    <div class="sc-info">
                        <strong>Deletion disabled:</strong>
                        this component is currently assigned to one or more salary structures. Deactivate it instead of deleting it.
                    </div>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>