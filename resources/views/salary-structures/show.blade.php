<x-app-layout title="Salary Structure">

    <style>
        .ss-show-page {
            --ss-primary: #0d4154;
            --ss-primary-dark: #083344;
            --ss-primary-light: #e8f1f4;
            --ss-border: #dbe4e8;
            --ss-muted: #64748b;
            --ss-success: #15803d;
            --ss-danger: #b91c1c;
            --ss-warning: #b45309;
            --ss-purple: #6b21a8;
            font-size: 16px;
            color: #17202a;
        }

        .ss-show-page * {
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
            font-weight: 700;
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

        .ss-actions form {
            margin: 0;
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

        .ss-btn:hover {
            transform: translateY(-1px);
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

        .ss-btn-success {
            color: #fff;
            background: var(--ss-success);
            border-color: var(--ss-success);
        }

        .ss-btn-warning {
            color: #fff;
            background: var(--ss-warning);
            border-color: var(--ss-warning);
        }

        .ss-btn-sm {
            min-height: 34px;
            padding: 7px 10px;
            font-size: 13px;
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

        .ss-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .ss-stat {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--ss-border);
            border-radius: 10px;
            padding: 15px 16px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, .05);
        }

        .ss-stat::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--ss-primary);
        }

        .ss-stat-label {
            color: var(--ss-muted);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .ss-stat-value {
            color: var(--ss-primary);
            font-size: 23px;
            line-height: 1.15;
            font-weight: 800;
        }

        .ss-card {
            background: #fff;
            border: 1px solid var(--ss-border);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(15, 23, 42, .05);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .ss-card-header {
            padding: 14px 16px;
            border-bottom: 1px solid var(--ss-border);
            background: linear-gradient(180deg, #fff, #fbfdfe);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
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
        }

        .ss-card-body {
            padding: 16px;
        }

        .ss-details {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .ss-detail {
            min-width: 0;
        }

        .ss-detail-label {
            color: var(--ss-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: 4px;
        }

        .ss-detail-value {
            color: #17202a;
            font-weight: 600;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .ss-description {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--ss-border);
        }

        .ss-description-text {
            color: #475569;
            line-height: 1.65;
            white-space: pre-line;
        }

        .ss-badge {
            display: inline-flex;
            align-items: center;
            min-height: 26px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .ss-badge-active {
            color: #166534;
            background: #dcfce7;
        }

        .ss-badge-inactive {
            color: #991b1b;
            background: #fee2e2;
        }

        .ss-badge-earning {
            color: #075985;
            background: #e0f2fe;
        }

        .ss-badge-deduction {
            color: #92400e;
            background: #fef3c7;
        }

        .ss-badge-employer {
            color: #6b21a8;
            background: #f3e8ff;
        }

        .ss-badge-neutral {
            color: #475569;
            background: #f1f5f9;
        }

        .ss-badge-statutory {
            color: #9f1239;
            background: #ffe4e6;
        }

        .ss-badge-taxable {
            color: #166534;
            background: #dcfce7;
        }

        .ss-badge-pensionable {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .ss-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .ss-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1120px;
        }

        .ss-table th {
            padding: 11px 12px;
            text-align: left;
            color: #475569;
            background: #f8fafc;
            border-bottom: 1px solid var(--ss-border);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .035em;
            white-space: nowrap;
        }

        .ss-table td {
            padding: 12px;
            border-bottom: 1px solid #edf2f5;
            vertical-align: middle;
            color: #334155;
        }

        .ss-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .ss-table tbody tr:hover {
            background: #fbfdfe;
        }

        .ss-component-name {
            color: var(--ss-primary);
            font-weight: 800;
        }

        .ss-component-code {
            color: var(--ss-muted);
            font-size: 12px;
            margin-top: 2px;
        }

        .ss-number {
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .ss-actions-cell {
            white-space: nowrap;
        }

        .ss-inline-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            flex-wrap: wrap;
        }

        .ss-form {
            margin: 0;
        }

        .ss-config-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
            align-items: end;
        }

        .ss-edit-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr 1fr .8fr;
            gap: 10px;
            align-items: end;
        }

        .ss-field {
            min-width: 0;
        }

        .ss-field label {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-size: 12px;
            font-weight: 800;
        }

        .ss-input,
        .ss-select,
        .ss-textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            color: #17202a;
            font-size: 14px;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .ss-input,
        .ss-select {
            height: 39px;
            padding: 8px 10px;
        }

        .ss-textarea {
            min-height: 90px;
            padding: 9px 10px;
            resize: vertical;
        }

        .ss-input:focus,
        .ss-select:focus,
        .ss-textarea:focus {
            border-color: var(--ss-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .ss-checkbox {
            display: flex;
            align-items: center;
            gap: 7px;
            min-height: 39px;
            padding: 8px 9px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .ss-checkbox input {
            width: 16px;
            height: 16px;
            accent-color: var(--ss-primary);
        }

        .ss-add-component {
            padding: 15px;
            background: #f8fbfc;
            border: 1px dashed #b8cbd2;
            border-radius: 8px;
        }

        .ss-add-title {
            margin: 0 0 11px;
            color: var(--ss-primary);
            font-size: 15px;
            font-weight: 800;
        }

        .ss-component-meta {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .ss-component-meta .ss-badge {
            min-height: 22px;
            padding: 3px 7px;
            font-size: 11px;
        }

        .ss-edit-panel {
            margin-top: 10px;
            padding: 13px;
            background: #f8fafc;
            border: 1px solid #dbe4e8;
            border-radius: 8px;
        }

        .ss-edit-panel summary {
            cursor: pointer;
            color: var(--ss-primary);
            font-size: 13px;
            font-weight: 800;
            list-style: none;
        }

        .ss-edit-panel summary::-webkit-details-marker {
            display: none;
        }

        .ss-edit-panel summary::before {
            content: "＋";
            margin-right: 6px;
        }

        .ss-edit-panel[open] summary::before {
            content: "−";
        }

        .ss-edit-form {
            margin-top: 12px;
        }

        .ss-edit-form-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 10px;
            align-items: end;
        }

        .ss-edit-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            margin-top: 10px;
        }

        .ss-empty {
            padding: 35px 20px;
            text-align: center;
            color: var(--ss-muted);
        }

        .ss-empty strong {
            display: block;
            color: var(--ss-primary);
            font-size: 16px;
            margin-bottom: 5px;
        }

        .ss-employee {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ss-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--ss-primary-light);
            color: var(--ss-primary);
            font-size: 13px;
            font-weight: 800;
            flex: 0 0 36px;
        }

        .ss-employee-name {
            color: #17202a;
            font-weight: 750;
        }

        .ss-employee-meta {
            color: var(--ss-muted);
            font-size: 12px;
            margin-top: 2px;
        }

        .ss-note {
            margin-top: 10px;
            color: var(--ss-muted);
            font-size: 13px;
            line-height: 1.55;
        }

        .ss-section-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
            color: var(--ss-primary);
            font-size: 14px;
            font-weight: 800;
        }

        .ss-section-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--ss-primary);
        }

        @media (max-width: 1200px) {
            .ss-edit-form-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1100px) {
            .ss-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ss-details {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ss-config-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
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

            .ss-grid,
            .ss-details,
            .ss-config-grid,
            .ss-edit-form-grid {
                grid-template-columns: 1fr;
            }

            .ss-card-body {
                padding: 12px;
            }
        }
    </style>

    @php
        /*
        |--------------------------------------------------------------------------
        | Component data
        |--------------------------------------------------------------------------
        |
        | The original view expected these variables from the controller.
        | We resolve them here so the existing SalaryStructureController
        | does not need duplicate changes just to render this page.
        |
        */

        $structureComponents = $salaryStructure->structureComponents
            ->sortBy([
                ['sort_order', 'asc'],
                ['id', 'asc'],
            ]);

        $assignedComponentIds = $structureComponents
            ->pluck('salary_component_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $availableComponents = \App\Models\SalaryComponent::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $earningComponents = $structureComponents
            ->filter(fn ($item) => $item->salaryComponent?->type === 'earning');

        $deductionComponents = $structureComponents
            ->filter(fn ($item) => $item->salaryComponent?->type === 'deduction');

        $employerComponents = $structureComponents
            ->filter(fn ($item) => $item->salaryComponent?->type === 'employer');

        $employeeAssignments = $salaryStructure->employeeSalaryStructures
            ->sortByDesc('effective_from');

        $activeAssignments = $employeeAssignments
            ->where('status', 'active');

        $currentAssignments = $employeeAssignments
            ->filter(function ($assignment) {
                if ($assignment->status !== 'active') {
                    return false;
                }

                $today = now()->startOfDay();

                if (
                    $assignment->effective_from
                    && $assignment->effective_from->startOfDay()->gt($today)
                ) {
                    return false;
                }

                if (
                    $assignment->effective_to
                    && $assignment->effective_to->startOfDay()->lt($today)
                ) {
                    return false;
                }

                return true;
            });

        $basicSalaryComponent = $structureComponents
            ->first(function ($structureComponent) {
                $component = $structureComponent->salaryComponent;

                return $component
                    && (
                        strtoupper((string) $component->code) === 'BASIC'
                        || strtolower((string) $component->name) === 'basic salary'
                    );
            });
    @endphp

    <div class="ss-show-page">
        <div class="ss-container">

            {{-- Breadcrumb --}}
            <div class="ss-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('salary-structures.index') }}">
                    Salary Structures
                </a>
                <span>/</span>
                <span>{{ $salaryStructure->name }}</span>
            </div>

            {{-- Header --}}
            <div class="ss-header">
                <div class="ss-title-wrap">
                    <h1 class="ss-title">
                        {{ $salaryStructure->name }}
                    </h1>

                    <p class="ss-subtitle">
                        Salary structure
                        @if($salaryStructure->code)
                            · {{ $salaryStructure->code }}
                        @endif
                    </p>
                </div>

                <div class="ss-actions">

                    <a href="{{ route('salary-structures.index') }}"
                       class="ss-btn ss-btn-secondary">
                        <svg class="ss-icon" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5"/>
                            <path d="M12 19l-7-7 7-7"/>
                        </svg>
                        Back
                    </a>

                    <a href="{{ route('salary-structures.edit', $salaryStructure) }}"
                       class="ss-btn ss-btn-primary">
                        <svg class="ss-icon" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                        Edit
                    </a>

                    @if($salaryStructure->status === 'active')

                        <form method="POST"
                              action="{{ route('salary-structures.deactivate', $salaryStructure) }}"
                              onsubmit="return confirm('Deactivate this salary structure?');">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="ss-btn ss-btn-warning">
                                Deactivate
                            </button>
                        </form>

                    @else

                        <form method="POST"
                              action="{{ route('salary-structures.activate', $salaryStructure) }}">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="ss-btn ss-btn-success">
                                Activate
                            </button>
                        </form>

                    @endif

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

            @if($errors->any())
                <div class="ss-alert ss-alert-danger">
                    <strong>Please correct the following:</strong>

                    <ul style="margin:7px 0 0 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Summary --}}
            <div class="ss-grid">

                <div class="ss-stat">
                    <div class="ss-stat-label">Status</div>

                    <div class="ss-stat-value" style="font-size:18px;">
                        @if($salaryStructure->status === 'active')
                            <span class="ss-badge ss-badge-active">
                                Active
                            </span>
                        @else
                            <span class="ss-badge ss-badge-inactive">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

                <div class="ss-stat">
                    <div class="ss-stat-label">Components</div>

                    <div class="ss-stat-value">
                        {{ $structureComponents->count() }}
                    </div>
                </div>

                <div class="ss-stat">
                    <div class="ss-stat-label">Employees</div>

                    <div class="ss-stat-value">
                        {{ $employeeAssignments->count() }}
                    </div>
                </div>

                <div class="ss-stat">
                    <div class="ss-stat-label">Effective Date</div>

                    <div class="ss-stat-value" style="font-size:18px;">
                        {{ $salaryStructure->effective_date?->format('d M Y') ?? 'Not set' }}
                    </div>
                </div>

            </div>

            {{-- Structure Details --}}
            <div class="ss-card">

                <div class="ss-card-header">
                    <div>
                        <h2 class="ss-card-title">
                            Structure Details
                        </h2>

                        <p class="ss-card-subtitle">
                            Basic information and payroll configuration status.
                        </p>
                    </div>
                </div>

                <div class="ss-card-body">

                    <div class="ss-details">

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Name
                            </div>

                            <div class="ss-detail-value">
                                {{ $salaryStructure->name }}
                            </div>
                        </div>

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Code
                            </div>

                            <div class="ss-detail-value">
                                {{ $salaryStructure->code }}
                            </div>
                        </div>

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Effective Date
                            </div>

                            <div class="ss-detail-value">
                                {{ $salaryStructure->effective_date?->format('d M Y') ?? 'Not set' }}
                            </div>
                        </div>

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Status
                            </div>

                            <div class="ss-detail-value">
                                @if($salaryStructure->status === 'active')
                                    <span class="ss-badge ss-badge-active">
                                        Active
                                    </span>
                                @else
                                    <span class="ss-badge ss-badge-inactive">
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>

                    @if($salaryStructure->description)

                        <div class="ss-description">

                            <div class="ss-detail-label">
                                Description
                            </div>

                            <div class="ss-description-text">
                                {{ $salaryStructure->description }}
                            </div>

                        </div>

                    @endif

                </div>
            </div>

            {{-- Component Summary --}}
            <div class="ss-card">

                <div class="ss-card-header">
                    <div>
                        <h2 class="ss-card-title">
                            Component Summary
                        </h2>

                        <p class="ss-card-subtitle">
                            Quick breakdown of what this salary structure contains.
                        </p>
                    </div>
                </div>

                <div class="ss-card-body">

                    <div class="ss-details">

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Earnings
                            </div>

                            <div class="ss-detail-value">
                                {{ $earningComponents->count() }}
                            </div>
                        </div>

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Deductions
                            </div>

                            <div class="ss-detail-value">
                                {{ $deductionComponents->count() }}
                            </div>
                        </div>

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Employer Contributions
                            </div>

                            <div class="ss-detail-value">
                                {{ $employerComponents->count() }}
                            </div>
                        </div>

                        <div class="ss-detail">
                            <div class="ss-detail-label">
                                Basic Salary Component
                            </div>

                            <div class="ss-detail-value">

                                @if($basicSalaryComponent?->salaryComponent)

                                    <span class="ss-badge ss-badge-earning">
                                        {{ $basicSalaryComponent->salaryComponent->name }}
                                    </span>

                                @else

                                    <span class="ss-badge ss-badge-neutral">
                                        Not configured
                                    </span>

                                @endif

                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Salary Components --}}
            <div class="ss-card">

                <div class="ss-card-header">

                    <div>
                        <h2 class="ss-card-title">
                            Salary Components
                        </h2>

                        <p class="ss-card-subtitle">
                            Configure the earnings, deductions and employer contributions included in this structure.
                        </p>
                    </div>

                    <div>
                        <span class="ss-badge ss-badge-neutral">
                            {{ $structureComponents->count() }} assigned
                        </span>
                    </div>

                </div>

                <div class="ss-card-body">

                    {{-- Add Component --}}
                    <div class="ss-add-component">

                        <h3 class="ss-add-title">
                            Add Component
                        </h3>

                        @if($availableComponents->whereNotIn('id', $assignedComponentIds)->count())

                            <form method="POST"
                                  action="{{ route('salary-structures.components.assign', $salaryStructure) }}"
                                  class="ss-form">

                                @csrf

                                <div class="ss-config-grid">

                                    <div class="ss-field">

                                        <label for="salary_component_id">
                                            Component
                                        </label>

                                        <select name="salary_component_id"
                                                id="salary_component_id"
                                                class="ss-select"
                                                required>

                                            <option value="">
                                                Select component
                                            </option>

                                            @foreach($availableComponents as $component)

                                                @if(!in_array($component->id, $assignedComponentIds))

                                                    <option value="{{ $component->id }}">
                                                        {{ $component->name }}
                                                        ({{ $component->code }})
                                                    </option>

                                                @endif

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="ss-field">

                                        <label for="calculation_type">
                                            Calculation
                                        </label>

                                        <select name="calculation_type"
                                                id="calculation_type"
                                                class="ss-select">

                                            <option value="">
                                                Use component default
                                            </option>

                                            <option value="fixed">
                                                Fixed Amount
                                            </option>

                                            <option value="percentage">
                                                Percentage
                                            </option>

                                            <option value="percentage_of_basic">
                                                Percentage of Basic
                                            </option>

                                        </select>

                                    </div>

                                    <div class="ss-field">

                                        <label for="value">
                                            Value / Rate
                                        </label>

                                        <input type="number"
                                               name="value"
                                               id="value"
                                               class="ss-input"
                                               step="0.01"
                                               min="0"
                                               placeholder="Default">

                                    </div>

                                    <div class="ss-field">

                                        <label for="minimum_value">
                                            Minimum
                                        </label>

                                        <input type="number"
                                               name="minimum_value"
                                               id="minimum_value"
                                               class="ss-input"
                                               step="0.01"
                                               min="0"
                                               placeholder="Optional">

                                    </div>

                                    <div class="ss-field">

                                        <label for="maximum_value">
                                            Maximum
                                        </label>

                                        <input type="number"
                                               name="maximum_value"
                                               id="maximum_value"
                                               class="ss-input"
                                               step="0.01"
                                               min="0"
                                               placeholder="Optional">

                                    </div>

                                    <div class="ss-field">

                                        <label>&nbsp;</label>

                                        <label class="ss-checkbox">

                                            <input type="checkbox"
                                                   name="enabled"
                                                   value="1"
                                                   checked>

                                            Enabled

                                        </label>

                                    </div>

                                </div>

                                <div style="display:flex; justify-content:flex-end; margin-top:10px;">

                                    <button type="submit"
                                            class="ss-btn ss-btn-primary">

                                        <svg class="ss-icon"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="2">
                                            <path d="M12 5v14"/>
                                            <path d="M5 12h14"/>
                                        </svg>

                                        Add Component

                                    </button>

                                </div>

                            </form>

                        @else

                            <div class="ss-note" style="margin-top:0;">
                                All active salary components are already assigned to this structure.
                            </div>

                        @endif

                    </div>

                    <div style="height:16px;"></div>

                    @if($structureComponents->count())

                        <div class="ss-table-wrap">

                            <table class="ss-table">

                                <thead>

                                    <tr>
                                        <th>#</th>
                                        <th>Component</th>
                                        <th>Type</th>
                                        <th>Calculation</th>
                                        <th>Value / Rate</th>
                                        <th>Limits</th>
                                        <th>Attributes</th>
                                        <th>Status</th>
                                        <th style="text-align:right;">
                                            Actions
                                        </th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($structureComponents as $structureComponent)

                                        @php
                                            $component = $structureComponent->salaryComponent;

                                            $calculationType =
                                                $structureComponent->effective_calculation_type;

                                            $value =
                                                $structureComponent->effective_value;

                                            $minimumValue =
                                                $structureComponent->effective_minimum_value;

                                            $maximumValue =
                                                $structureComponent->effective_maximum_value;
                                        @endphp

                                        @if($component)

                                            <tr>

                                                {{-- Number --}}
                                                <td>
                                                    <strong>
                                                        {{ $loop->iteration }}
                                                    </strong>
                                                </td>

                                                {{-- Component --}}
                                                <td>

                                                    <div class="ss-component-name">
                                                        {{ $component->name }}
                                                    </div>

                                                    <div class="ss-component-code">
                                                        {{ $component->code }}
                                                    </div>

                                                    <div class="ss-component-meta">

                                                        @if($component->statutory)
                                                            <span class="ss-badge ss-badge-statutory">
                                                                Statutory
                                                            </span>
                                                        @endif

                                                        @if($component->taxable)
                                                            <span class="ss-badge ss-badge-taxable">
                                                                Taxable
                                                            </span>
                                                        @endif

                                                        @if($component->pensionable)
                                                            <span class="ss-badge ss-badge-pensionable">
                                                                Pensionable
                                                            </span>
                                                        @endif

                                                    </div>

                                                </td>

                                                {{-- Type --}}
                                                <td>

                                                    @if($component->type === 'earning')

                                                        <span class="ss-badge ss-badge-earning">
                                                            Earning
                                                        </span>

                                                    @elseif($component->type === 'deduction')

                                                        <span class="ss-badge ss-badge-deduction">
                                                            Deduction
                                                        </span>

                                                    @else

                                                        <span class="ss-badge ss-badge-employer">
                                                            Employer
                                                        </span>

                                                    @endif

                                                </td>

                                                {{-- Calculation --}}
                                                <td>

                                                    @if($calculationType === 'percentage_of_basic')

                                                        Percentage of Basic

                                                    @elseif($calculationType === 'percentage')

                                                        Percentage

                                                    @else

                                                        Fixed Amount

                                                    @endif

                                                </td>

                                                {{-- Value --}}
                                                <td class="ss-number">

                                                    {{ number_format((float) $value, 2) }}

                                                    @if(
                                                        in_array(
                                                            $calculationType,
                                                            ['percentage', 'percentage_of_basic']
                                                        )
                                                    )
                                                        %
                                                    @endif

                                                </td>

                                                {{-- Limits --}}
                                                <td class="ss-number">

                                                    @if($minimumValue !== null)

                                                        Min:
                                                        {{ number_format((float) $minimumValue, 2) }}

                                                    @endif

                                                    @if(
                                                        $minimumValue !== null &&
                                                        $maximumValue !== null
                                                    )
                                                        <br>
                                                    @endif

                                                    @if($maximumValue !== null)

                                                        Max:
                                                        {{ number_format((float) $maximumValue, 2) }}

                                                    @endif

                                                    @if(
                                                        $minimumValue === null &&
                                                        $maximumValue === null
                                                    )
                                                        —
                                                    @endif

                                                </td>

                                                {{-- Attributes --}}
                                                <td>

                                                    <div style="display:flex; gap:4px; flex-wrap:wrap;">

                                                        @if($component->taxable)
                                                            <span class="ss-badge ss-badge-taxable">
                                                                Taxable
                                                            </span>
                                                        @endif

                                                        @if($component->pensionable)
                                                            <span class="ss-badge ss-badge-pensionable">
                                                                Pensionable
                                                            </span>
                                                        @endif

                                                        @if(!$component->taxable && !$component->pensionable)
                                                            <span class="ss-badge ss-badge-neutral">
                                                                Non-taxable
                                                            </span>
                                                        @endif

                                                    </div>

                                                </td>

                                                {{-- Status --}}
                                                <td>

                                                    @if($structureComponent->enabled)

                                                        <span class="ss-badge ss-badge-active">
                                                            Enabled
                                                        </span>

                                                    @else

                                                        <span class="ss-badge ss-badge-inactive">
                                                            Disabled
                                                        </span>

                                                    @endif

                                                </td>

                                                {{-- Actions --}}
                                                <td class="ss-actions-cell">

                                                    <div class="ss-inline-actions">

                                                        {{-- Configure --}}
                                                        <details class="ss-edit-panel">

                                                            <summary>
                                                                Configure
                                                            </summary>

                                                            <form method="POST"
                                                                  action="{{ route('salary-structures.components.update', [$salaryStructure, $structureComponent]) }}"
                                                                  class="ss-edit-form">

                                                                @csrf
                                                                @method('PATCH')

                                                                <div class="ss-edit-form-grid">

                                                                    <div class="ss-field">

                                                                        <label>
                                                                            Calculation
                                                                        </label>

                                                                        <select name="calculation_type"
                                                                                class="ss-select">

                                                                            <option value="">
                                                                                Component Default
                                                                            </option>

                                                                            <option value="fixed"
                                                                                @selected($calculationType === 'fixed')>
                                                                                Fixed Amount
                                                                            </option>

                                                                            <option value="percentage"
                                                                                @selected($calculationType === 'percentage')>
                                                                                Percentage
                                                                            </option>

                                                                            <option value="percentage_of_basic"
                                                                                @selected($calculationType === 'percentage_of_basic')>
                                                                                Percentage of Basic
                                                                            </option>

                                                                        </select>

                                                                    </div>

                                                                    <div class="ss-field">

                                                                        <label>
                                                                            Value / Rate
                                                                        </label>

                                                                        <input type="number"
                                                                               name="value"
                                                                               class="ss-input"
                                                                               step="0.01"
                                                                               min="0"
                                                                               value="{{ $structureComponent->value !== null ? number_format((float) $structureComponent->value, 2, '.', '') : '' }}">

                                                                    </div>

                                                                    <div class="ss-field">

                                                                        <label>
                                                                            Minimum
                                                                        </label>

                                                                        <input type="number"
                                                                               name="minimum_value"
                                                                               class="ss-input"
                                                                               step="0.01"
                                                                               min="0"
                                                                               value="{{ $structureComponent->minimum_value !== null ? number_format((float) $structureComponent->minimum_value, 2, '.', '') : '' }}">

                                                                    </div>

                                                                    <div class="ss-field">

                                                                        <label>
                                                                            Maximum
                                                                        </label>

                                                                        <input type="number"
                                                                               name="maximum_value"
                                                                               class="ss-input"
                                                                               step="0.01"
                                                                               min="0"
                                                                               value="{{ $structureComponent->maximum_value !== null ? number_format((float) $structureComponent->maximum_value, 2, '.', '') : '' }}">

                                                                    </div>

                                                                    <div class="ss-field">

                                                                        <label>
                                                                            Sort Order
                                                                        </label>

                                                                        <input type="number"
                                                                               name="sort_order"
                                                                               class="ss-input"
                                                                               min="0"
                                                                               step="1"
                                                                               value="{{ $structureComponent->sort_order }}">

                                                                    </div>

                                                                </div>

                                                                <div class="ss-field"
                                                                     style="margin-top:10px;">

                                                                    <label>
                                                                        Notes
                                                                    </label>

                                                                    <textarea name="notes"
                                                                              class="ss-textarea"
                                                                              placeholder="Optional structure-specific notes...">{{ $structureComponent->notes }}</textarea>

                                                                </div>

                                                                <div class="ss-edit-form-actions">

                                                                    <label class="ss-checkbox">

                                                                        <input type="checkbox"
                                                                               name="enabled"
                                                                               value="1"
                                                                               @checked($structureComponent->enabled)>

                                                                        Enabled

                                                                    </label>

                                                                    <button type="submit"
                                                                            class="ss-btn ss-btn-primary ss-btn-sm">

                                                                        Save Configuration

                                                                    </button>

                                                                </div>

                                                            </form>

                                                        </details>

                                                        {{-- Enable / Disable --}}
                                                        @if($structureComponent->enabled)

                                                            <form method="POST"
                                                                  action="{{ route('salary-structures.components.disable', [$salaryStructure, $structureComponent]) }}"
                                                                  onsubmit="return confirm('Disable this salary component?');">

                                                                @csrf
                                                                @method('PATCH')

                                                                <button type="submit"
                                                                        class="ss-btn ss-btn-secondary ss-btn-sm">
                                                                    Disable
                                                                </button>

                                                            </form>

                                                        @else

                                                            <form method="POST"
                                                                  action="{{ route('salary-structures.components.enable', [$salaryStructure, $structureComponent]) }}">

                                                                @csrf
                                                                @method('PATCH')

                                                                <button type="submit"
                                                                        class="ss-btn ss-btn-success ss-btn-sm">
                                                                    Enable
                                                                </button>

                                                            </form>

                                                        @endif

                                                        {{-- Remove --}}
                                                        <form method="POST"
                                                              action="{{ route('salary-structures.components.remove', [$salaryStructure, $structureComponent]) }}"
                                                              onsubmit="return confirm('Remove this component from the salary structure?');">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="ss-btn ss-btn-danger ss-btn-sm">
                                                                Remove
                                                            </button>

                                                        </form>

                                                    </div>

                                                </td>

                                            </tr>

                                        @endif

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                        <div class="ss-note">
                            Component settings stored here override the component defaults for this
                            salary structure. This allows the same component to be reused across
                            different salary structures with different rates or values.
                        </div>

                    @else

                        <div class="ss-empty">

                            <strong>
                                No salary components assigned
                            </strong>

                            Add components above to define the earnings, deductions and employer
                            contributions included in this salary structure.

                        </div>

                    @endif

                </div>
            </div>

            {{-- Employee Assignments --}}
            <div class="ss-card">

                <div class="ss-card-header">

                    <div>
                        <h2 class="ss-card-title">
                            Employee Assignments
                        </h2>

                        <p class="ss-card-subtitle">
                            Employees currently or previously assigned to this salary structure.
                        </p>
                    </div>

                    <div style="display:flex; gap:6px; flex-wrap:wrap;">

                        <span class="ss-badge ss-badge-neutral">
                            {{ $employeeAssignments->count() }} total
                        </span>

                        <span class="ss-badge ss-badge-active">
                            {{ $currentAssignments->count() }} current
                        </span>

                    </div>

                </div>

                <div class="ss-card-body">

                    @if($employeeAssignments->count())

                        <div class="ss-table-wrap">

                            <table class="ss-table"
                                   style="min-width:850px;">

                                <thead>

                                    <tr>
                                        <th>Employee</th>
                                        <th>Effective From</th>
                                        <th>Effective To</th>
                                        <th>Basic Salary</th>
                                        <th>Status</th>
                                        <th style="text-align:right;">
                                            Action
                                        </th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($employeeAssignments as $assignment)

                                        @php
                                            $employee = $assignment->employee;

                                            $employeeName = $employee
                                                ? trim(
                                                    ($employee->first_name ?? '') . ' ' .
                                                    ($employee->middle_name ?? '') . ' ' .
                                                    ($employee->last_name ?? '')
                                                )
                                                : 'Employee unavailable';

                                            $initials = $employee
                                                ? strtoupper(
                                                    substr($employee->first_name ?? '', 0, 1) .
                                                    substr($employee->last_name ?? '', 0, 1)
                                                )
                                                : 'NA';
                                        @endphp

                                        <tr>

                                            <td>

                                                <div class="ss-employee">

                                                    <div class="ss-avatar">
                                                        {{ $initials ?: 'NA' }}
                                                    </div>

                                                    <div>

                                                        <div class="ss-employee-name">
                                                            {{ $employeeName }}
                                                        </div>

                                                        @if($employee?->employee_number)

                                                            <div class="ss-employee-meta">
                                                                {{ $employee->employee_number }}
                                                            </div>

                                                        @endif

                                                    </div>

                                                </div>

                                            </td>

                                            <td>
                                                {{ $assignment->effective_from?->format('d M Y') ?? '—' }}
                                            </td>

                                            <td>
                                                {{ $assignment->effective_to?->format('d M Y') ?? 'Current' }}
                                            </td>

                                            <td class="ss-number">

                                                @if($assignment->basic_salary !== null)

                                                    KSh
                                                    {{ number_format((float) $assignment->basic_salary, 2) }}

                                                @else

                                                    Employee Basic Salary

                                                @endif

                                            </td>

                                            <td>

                                                @if($assignment->status === 'active')

                                                    <span class="ss-badge ss-badge-active">
                                                        Active
                                                    </span>

                                                @else

                                                    <span class="ss-badge ss-badge-inactive">
                                                        {{ ucfirst($assignment->status) }}
                                                    </span>

                                                @endif

                                            </td>

                                            <td style="text-align:right;">

                                                <a href="{{ route('employee-salary-structures.show', $assignment) }}"
                                                   class="ss-btn ss-btn-secondary ss-btn-sm">
                                                    View
                                                </a>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="ss-empty">

                            <strong>
                                No employees assigned
                            </strong>

                            Employees can be assigned to this salary structure through
                            the Employee Salary Structure Assignment workflow.

                        </div>

                    @endif

                </div>
            </div>

            {{-- Delete --}}
            @if($employeeAssignments->count() === 0)

                <div class="ss-card">

                    <div class="ss-card-body"
                         style="display:flex; align-items:center; justify-content:space-between; gap:15px; flex-wrap:wrap;">

                        <div>

                            <div style="font-weight:800; color:#991b1b;">
                                Delete Salary Structure
                            </div>

                            <div class="ss-note" style="margin-top:3px;">
                                This action permanently removes this structure and its component assignments.
                            </div>

                        </div>

                        <form method="POST"
                              action="{{ route('salary-structures.destroy', $salaryStructure) }}"
                              onsubmit="return confirm('Delete this salary structure permanently? This cannot be undone.');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="ss-btn ss-btn-danger">
                                Delete Structure
                            </button>

                        </form>

                    </div>

                </div>

            @else

                <div class="ss-note"
                     style="padding:0 4px 10px;">
                    This salary structure cannot be deleted while employee assignments exist.
                    Deactivate it instead if it should no longer be used.
                </div>

            @endif

        </div>
    </div>

</x-app-layout>