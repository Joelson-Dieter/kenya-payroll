<x-app-layout title="Employee Details">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #083444;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e4e8;
            --kp-text: #18323c;
            --kp-muted: #6b7c84;
            --kp-success: #18794e;
            --kp-success-bg: #eaf7f0;
            --kp-danger: #b42318;
            --kp-danger-bg: #fff0ee;
            --kp-warning: #9a6700;
            --kp-warning-bg: #fff8df;
        }

        .employee-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0 12px 30px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
            padding: 14px 0;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            color: var(--kp-muted);
            font-size: 14px;
            margin-bottom: 5px;
        }

        .breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .page-title {
            margin: 0;
            font-size: 25px;
            line-height: 1.25;
            font-weight: 750;
            color: var(--kp-primary-dark);
        }

        .page-subtitle {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #b9cdd4;
        }

        .btn-warning {
            color: var(--kp-warning);
            background: var(--kp-warning-bg);
            border-color: #eadba7;
        }

        .btn-warning:hover {
            background: #fff3c4;
        }

        .employee-hero {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(260px, 1.4fr) minmax(360px, 1fr);
            gap: 20px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 7px 20px rgba(13, 65, 84, .07);
        }

        .employee-hero::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(180deg, var(--kp-primary), #19708c);
        }

        .employee-identity {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 0;
        }

        .avatar {
            width: 76px;
            height: 76px;
            flex: 0 0 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            border: 1px solid #c9dce2;
            font-size: 25px;
            font-weight: 800;
        }

        .employee-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 24px;
            font-weight: 800;
            line-height: 1.25;
        }

        .employee-number {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 11px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            min-height: 27px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }

        .badge-success {
            color: var(--kp-success);
            background: var(--kp-success-bg);
        }

        .badge-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
        }

        .badge-neutral {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .badge-warning {
            color: var(--kp-warning);
            background: var(--kp-warning-bg);
        }

        .hero-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            align-content: center;
        }

        .summary-item {
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            background: #fbfdfe;
            padding: 11px 13px;
        }

        .summary-label {
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .summary-value {
            margin-top: 4px;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 750;
            word-break: break-word;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(280px, 330px);
            gap: 18px;
            align-items: start;
        }

        .main-column,
        .side-column {
            display: grid;
            gap: 18px;
        }

        .card {
            position: relative;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: 0 5px 16px rgba(13, 65, 84, .055);
            overflow: hidden;
        }

        .card::after {
            content: "";
            position: absolute;
            left: 9px;
            right: 9px;
            bottom: -4px;
            height: 4px;
            border-radius: 0 0 8px 8px;
            background: #edf4f6;
            z-index: -1;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 17px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(180deg, #fff, #fbfdfe);
        }

        .card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .card-description {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .card-body {
            padding: 17px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0;
        }

        .detail-item {
            min-width: 0;
            padding: 12px 14px;
            border-bottom: 1px solid #edf2f4;
        }

        .detail-item:nth-child(odd) {
            border-right: 1px solid #edf2f4;
        }

        .detail-item:last-child,
        .detail-item:nth-last-child(2) {
            border-bottom: 0;
        }

        .detail-label {
            color: var(--kp-muted);
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 4px;
        }

        .detail-value {
            color: var(--kp-text);
            font-size: 15px;
            font-weight: 650;
            min-height: 20px;
            word-break: break-word;
        }

        .detail-value.muted {
            color: #9aa7ad;
            font-weight: 500;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .salary-box {
            background: var(--kp-primary-soft);
            border: 1px solid #c9dce2;
            border-radius: 10px;
            padding: 15px;
        }

        .salary-amount {
            margin: 2px 0 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            font-weight: 850;
        }

        .salary-frequency {
            color: var(--kp-muted);
            font-size: 13px;
            margin-top: 2px;
        }

        /*
        |--------------------------------------------------------------------------
        | Salary Structure Assignment
        |--------------------------------------------------------------------------
        */

        .structure-card {
            border-color: #c8dce3;
        }

        .structure-card .card-header {
            background: linear-gradient(180deg, #fafdfe, #f4f9fb);
        }

        .structure-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(220px, .8fr);
            gap: 16px;
            align-items: stretch;
        }

        .structure-main {
            border: 1px solid #d5e3e7;
            border-radius: 10px;
            padding: 16px;
            background: #fff;
        }

        .structure-name-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
        }

        .structure-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 21px;
            font-weight: 800;
            line-height: 1.3;
        }

        .structure-caption {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .structure-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 9px;
            margin-top: 15px;
        }

        .structure-stat {
            border: 1px solid #e0eaed;
            border-radius: 8px;
            background: #fbfdfe;
            padding: 11px;
        }

        .structure-stat-label {
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .structure-stat-value {
            margin-top: 4px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .structure-actions {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 9px;
            border: 1px solid #d5e3e7;
            border-radius: 10px;
            padding: 14px;
            background: #f9fcfd;
        }

        .structure-actions .btn {
            width: 100%;
        }

        .structure-empty {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 16px;
            border: 1px solid #eadba7;
            border-radius: 10px;
            background: var(--kp-warning-bg);
        }

        .structure-empty-content {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-width: 0;
        }

        .structure-empty-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #fff1b9;
            color: var(--kp-warning);
            font-weight: 900;
        }

        .structure-empty-title {
            margin: 0;
            color: #725000;
            font-size: 15px;
            font-weight: 800;
        }

        .structure-empty-text {
            margin: 3px 0 0;
            color: #7b6a3c;
            font-size: 13px;
            line-height: 1.5;
        }

        .structure-empty-action {
            flex: 0 0 auto;
        }

        .stat-list {
            display: grid;
            gap: 0;
        }

        .stat-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #edf2f4;
        }

        .stat-row:last-child {
            border-bottom: 0;
        }

        .stat-label {
            color: var(--kp-muted);
            font-size: 14px;
        }

        .stat-value {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
            text-align: right;
            word-break: break-word;
        }

        .note-box {
            padding: 13px 14px;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            background: #fbfdfe;
            color: var(--kp-text);
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .empty {
            color: #9aa7ad;
            font-style: italic;
        }

        .danger-zone {
            border-color: #f0d2cf;
        }

        .danger-zone .card-header {
            background: #fff8f7;
            border-bottom-color: #f0d2cf;
        }

        .danger-zone .card-title {
            color: var(--kp-danger);
        }

        .action-stack {
            display: grid;
            gap: 9px;
        }

        .action-stack .btn {
            width: 100%;
        }

        .print-only {
            display: none;
        }

        @media (max-width: 1050px) {
            .employee-hero {
                grid-template-columns: 1fr;
            }

            .layout {
                grid-template-columns: 1fr;
            }

            .side-column {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .structure-layout {
                grid-template-columns: 1fr;
            }

            .structure-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .employee-page {
                padding-left: 8px;
                padding-right: 8px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .employee-identity {
                align-items: flex-start;
            }

            .employee-name {
                font-size: 21px;
            }

            .hero-summary,
            .detail-grid,
            .side-column,
            .structure-stats,
            .structure-actions {
                grid-template-columns: 1fr;
            }

            .detail-item:nth-child(odd) {
                border-right: 0;
            }

            .detail-item:last-child,
            .detail-item:nth-last-child(2) {
                border-bottom: 1px solid #edf2f4;
            }

            .detail-item:last-child {
                border-bottom: 0;
            }

            .card-body {
                padding: 13px;
            }

            .card-header {
                padding: 13px;
            }

            .structure-name-row,
            .structure-empty {
                align-items: flex-start;
                flex-direction: column;
            }

            .structure-empty-action {
                width: 100%;
            }

            .structure-empty-action .btn {
                width: 100%;
            }
        }

        @media print {
            .employee-page {
                padding: 0;
            }

            .header-actions,
            .side-column,
            .structure-actions {
                display: none !important;
            }

            .layout {
                display: block;
            }

            .main-column {
                display: block;
            }

            .card,
            .employee-hero {
                box-shadow: none;
                break-inside: avoid;
                margin-bottom: 12px;
            }

            .print-only {
                display: block;
            }
        }
    </style>

    @php
        /*
        |--------------------------------------------------------------------------
        | Employee Identity
        |--------------------------------------------------------------------------
        */

        $fullName = trim(collect([
            $employee->first_name ?? null,
            $employee->middle_name ?? null,
            $employee->last_name ?? null,
        ])->filter()->implode(' '));

        if (! $fullName) {
            $fullName = $employee->name ?? 'Employee';
        }

        $initials = collect([
            $employee->first_name ?? null,
            $employee->last_name ?? null,
        ])->filter()
            ->map(fn ($name) => mb_strtoupper(mb_substr($name, 0, 1)))
            ->implode('');

        if (! $initials) {
            $initials = mb_strtoupper(mb_substr($fullName, 0, 2));
        }

        /*
        |--------------------------------------------------------------------------
        | Employment Information
        |--------------------------------------------------------------------------
        */

        $status = strtolower((string) ($employee->status ?? 'active'));

        $isActive = in_array($status, [
            'active',
            '1',
            'enabled',
        ]);

        $employmentType = $employee->employment_type
            ? ucwords(str_replace('_', ' ', $employee->employment_type))
            : null;

        $payFrequency = $employee->pay_frequency
            ? ucwords(str_replace('_', ' ', $employee->pay_frequency))
            : 'Monthly';

        $paymentMethod = $employee->payment_method
            ? strtoupper($employee->payment_method) === 'MPESA'
                ? 'M-Pesa'
                : ucwords(str_replace('_', ' ', $employee->payment_method))
            : null;

        $formatDate = function ($date) {
            return $date
                ? \Illuminate\Support\Carbon::parse($date)->format('d M Y')
                : null;
        };

        $formatMoney = function ($amount) {
            return $amount !== null && $amount !== ''
                ? 'KES ' . number_format((float) $amount, 2)
                : null;
        };

        $department = $employee->department ?? null;
        $jobTitle = $employee->job_title ?? $employee->position ?? null;

        /*
        |--------------------------------------------------------------------------
        | Salary Structure Assignment
        |--------------------------------------------------------------------------
        |
        | The controller can provide $salaryStructureAssignment directly.
        | If not, the view also attempts to use the employee relationship.
        |
        */

        $salaryStructureAssignment = $salaryStructureAssignment
            ?? ($employee->currentSalaryStructureAssignment ?? null);

        if (! $salaryStructureAssignment) {
            $salaryStructureAssignment = $employee->activeSalaryStructureAssignment ?? null;
        }

        /*
        |--------------------------------------------------------------------------
        | Salary Structure
        |--------------------------------------------------------------------------
        */

        $salaryStructure = $salaryStructureAssignment?->salaryStructure
            ?? $salaryStructureAssignment?->salary_structure
            ?? null;

        $structureName = $salaryStructure?->name
            ?? $salaryStructureAssignment?->salaryStructure?->name
            ?? null;

        $assignmentStatus = strtolower((string) (
            $salaryStructureAssignment?->status
            ?? ($salaryStructureAssignment ? 'active' : '')
        ));

        $assignmentIsActive = $salaryStructureAssignment
            && in_array($assignmentStatus, [
                'active',
                '1',
                'enabled',
            ]);

        $structureEffectiveFrom = $salaryStructureAssignment?->effective_from
            ?? $salaryStructureAssignment?->start_date
            ?? $salaryStructureAssignment?->effective_date
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | Salary Structure Basic Salary
        |--------------------------------------------------------------------------
        |
        | Different versions of the salary structure module may store the
        | basic salary differently. We therefore check the common locations.
        |
        */

        $structureBasicSalary =
            $salaryStructureAssignment?->basic_salary
            ?? $salaryStructure?->basic_salary
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | Salary Components Count
        |--------------------------------------------------------------------------
        */

        $componentCount = null;

        if ($salaryStructure) {
            if ($salaryStructure->relationLoaded('components')) {
                $componentCount = $salaryStructure->components->count();
            } elseif (isset($salaryStructure->components_count)) {
                $componentCount = $salaryStructure->components_count;
            }
        }

        if ($componentCount === null && $salaryStructureAssignment) {
            if ($salaryStructureAssignment->relationLoaded('salaryStructure')
                && $salaryStructureAssignment->salaryStructure
                && $salaryStructureAssignment->salaryStructure->relationLoaded('components')) {
                $componentCount = $salaryStructureAssignment
                    ->salaryStructure
                    ->components
                    ->count();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Assignment Routes
        |--------------------------------------------------------------------------
        |
        | These are the actual registered routes for employee salary
        | structure assignments. Do not fall back to the old
        | employee-salary-structure-assignments.* route namespace.
        |
        */

        $assignmentIndexRoute = route(
            'employee-salary-structures.index',
            ['employee_id' => $employee->id]
        );

        $assignmentCreateRoute = url(
            '/employee-salary-structures/create'
        ) . '?employee_id=' . $employee->id;

        $assignmentHistoryRoute = route(
            'employee-salary-structures.employee-history',
            $employee
        );

        $assignmentEditRoute = $salaryStructureAssignment
            ? route(
                'employee-salary-structures.edit',
                $salaryStructureAssignment
            )
            : null;

        $assignmentShowRoute = $salaryStructureAssignment
            ? route(
                'employee-salary-structures.show',
                $salaryStructureAssignment
            )
            : null;
    @endphp

    <div class="employee-page">

        {{-- =====================================================================
            Page Header
        ====================================================================== --}}
        <div class="page-header">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('employees.index') }}">Employees</a>
                    <span>/</span>
                    <span>{{ $fullName }}</span>
                </div>

                <h1 class="page-title">Employee Details</h1>

                <p class="page-subtitle">
                    View employee information, employment details, salary structure and payroll settings.
                </p>
            </div>

            <div class="header-actions">

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    ← Back to Employees
                </a>

                <button type="button" class="btn btn-secondary" onclick="window.print()">
                    Print
                </button>

                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-primary">
                    Edit Employee
                </a>

            </div>
        </div>

        {{-- =====================================================================
            Employee Hero
        ====================================================================== --}}
        <section class="employee-hero">

            <div class="employee-identity">

                <div class="avatar">
                    {{ $initials }}
                </div>

                <div>
                    <h2 class="employee-name">
                        {{ $fullName }}
                    </h2>

                    <div class="employee-number">
                        Employee No:
                        <strong>{{ $employee->employee_number ?? '—' }}</strong>
                    </div>

                    <div class="hero-meta">

                        <span class="badge {{ $isActive ? 'badge-success' : 'badge-danger' }}">
                            <span>●</span>
                            {{ $isActive ? 'Active' : 'Inactive' }}
                        </span>

                        @if($employmentType)
                            <span class="badge badge-neutral">
                                {{ $employmentType }}
                            </span>
                        @endif

                        @if($department)
                            <span class="badge badge-neutral">
                                {{ $department }}
                            </span>
                        @endif

                        @if($salaryStructureAssignment && $assignmentIsActive)
                            <span class="badge badge-success">
                                Salary Structure Assigned
                            </span>
                        @else
                            <span class="badge badge-warning">
                                No Active Salary Structure
                            </span>
                        @endif

                    </div>
                </div>

            </div>

            <div class="hero-summary">

                <div class="summary-item">
                    <div class="summary-label">Job Title</div>
                    <div class="summary-value">
                        {{ $jobTitle ?: '—' }}
                    </div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Employment Date</div>
                    <div class="summary-value">
                        {{ $formatDate($employee->employment_date) ?: '—' }}
                    </div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Pay Frequency</div>
                    <div class="summary-value">
                        {{ $payFrequency }}
                    </div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Basic Salary</div>
                    <div class="summary-value">
                        {{ $formatMoney($employee->basic_salary) ?: '—' }}
                    </div>
                </div>

            </div>

        </section>

        <div class="layout">

            <main class="main-column">

                {{-- =================================================================
                    Current Salary Structure
                ================================================================== --}}
                <section class="card structure-card">

                    <div class="card-header">

                        <div>
                            <h3 class="card-title">
                                Current Salary Structure
                            </h3>

                            <p class="card-description">
                                The salary structure used by payroll processing for this employee.
                            </p>
                        </div>

                        @if($salaryStructureAssignment && $assignmentIsActive)
                            <span class="badge badge-success">
                                Active Assignment
                            </span>
                        @elseif($salaryStructureAssignment)
                            <span class="badge badge-warning">
                                {{ ucfirst($assignmentStatus ?: 'Inactive') }}
                            </span>
                        @else
                            <span class="badge badge-warning">
                                Not Assigned
                            </span>
                        @endif

                    </div>

                    <div class="card-body">

                        @if($salaryStructureAssignment && $structureName)

                            <div class="structure-layout">

                                <div class="structure-main">

                                    <div class="structure-name-row">

                                        <div>
                                            <h4 class="structure-name">
                                                {{ $structureName }}
                                            </h4>

                                            <div class="structure-caption">
                                                Employee salary structure assignment
                                            </div>
                                        </div>

                                        <span class="badge {{ $assignmentIsActive ? 'badge-success' : 'badge-warning' }}">
                                            {{ $assignmentIsActive ? 'Active' : ucfirst($assignmentStatus ?: 'Inactive') }}
                                        </span>

                                    </div>

                                    <div class="structure-stats">

                                        <div class="structure-stat">

                                            <div class="structure-stat-label">
                                                Effective From
                                            </div>

                                            <div class="structure-stat-value">
                                                {{ $formatDate($structureEffectiveFrom) ?: '—' }}
                                            </div>

                                        </div>

                                        <div class="structure-stat">

                                            <div class="structure-stat-label">
                                                Basic Salary
                                            </div>

                                            <div class="structure-stat-value">
                                                {{ $formatMoney($structureBasicSalary ?? $employee->basic_salary) ?: '—' }}
                                            </div>

                                        </div>

                                        <div class="structure-stat">

                                            <div class="structure-stat-label">
                                                Components
                                            </div>

                                            <div class="structure-stat-value">
                                                {{ $componentCount !== null ? $componentCount : '—' }}
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="structure-actions">

                                    @if($assignmentShowRoute)
                                        <a href="{{ $assignmentShowRoute }}" class="btn btn-secondary">
                                            View Assignment
                                        </a>
                                    @endif

                                    @if($assignmentEditRoute)
                                        <a href="{{ $assignmentEditRoute }}" class="btn btn-primary">
                                            Change Structure
                                        </a>
                                    @elseif($assignmentCreateRoute)
                                        <a href="{{ $assignmentCreateRoute }}" class="btn btn-primary">
                                            Change Structure
                                        </a>
                                    @endif

                                    <a href="{{ $assignmentHistoryRoute }}" class="btn btn-secondary">
                                        Assignment History
                                    </a>

                                </div>

                            </div>

                        @else

                            <div class="structure-empty">

                                <div class="structure-empty-content">

                                    <div class="structure-empty-icon">
                                        !
                                    </div>

                                    <div>
                                        <h4 class="structure-empty-title">
                                            No active salary structure assigned
                                        </h4>

                                        <p class="structure-empty-text">
                                            This employee does not currently have an active salary structure assignment.
                                            Assign a salary structure before processing the employee through normal payroll.
                                        </p>
                                    </div>

                                </div>

                                @if($assignmentCreateRoute)
                                    <div class="structure-empty-action">
                                        <a href="{{ $assignmentCreateRoute }}" class="btn btn-primary">
                                            Assign Salary Structure
                                        </a>
                                    </div>
                                @endif

                            </div>

                        @endif

                    </div>

                </section>

                {{-- =================================================================
                    Personal Information
                ================================================================== --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Personal Information
                            </h3>

                            <p class="card-description">
                                Employee identification and personal details.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="detail-grid">

                            <div class="detail-item">
                                <div class="detail-label">First Name</div>
                                <div class="detail-value">
                                    {{ $employee->first_name ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Middle Name</div>
                                <div class="detail-value {{ !$employee->middle_name ? 'muted' : '' }}">
                                    {{ $employee->middle_name ?: 'Not provided' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Last Name</div>
                                <div class="detail-value">
                                    {{ $employee->last_name ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Other Name</div>
                                <div class="detail-value {{ !$employee->other_name ? 'muted' : '' }}">
                                    {{ $employee->other_name ?: 'Not provided' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Gender</div>
                                <div class="detail-value">
                                    {{ $employee->gender ? ucfirst($employee->gender) : '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Date of Birth</div>
                                <div class="detail-value">
                                    {{ $formatDate($employee->date_of_birth) ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">National ID</div>
                                <div class="detail-value">
                                    {{ $employee->national_id ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Passport Number</div>
                                <div class="detail-value {{ !$employee->passport_number ? 'muted' : '' }}">
                                    {{ $employee->passport_number ?: 'Not provided' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- =================================================================
                    Contact Information
                ================================================================== --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Contact Information
                            </h3>

                            <p class="card-description">
                                Employee communication and location details.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="detail-grid">

                            <div class="detail-item">
                                <div class="detail-label">Phone</div>
                                <div class="detail-value">
                                    {{ $employee->phone ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Alternative Phone</div>
                                <div class="detail-value {{ !$employee->alternative_phone ? 'muted' : '' }}">
                                    {{ $employee->alternative_phone ?: 'Not provided' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Email</div>
                                <div class="detail-value">
                                    {{ $employee->email ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">County</div>
                                <div class="detail-value">
                                    {{ $employee->county ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">City / Town</div>
                                <div class="detail-value">
                                    {{ $employee->city ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Physical Address</div>
                                <div class="detail-value">
                                    {{ $employee->physical_address ?: '—' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- =================================================================
                    Employment Information
                ================================================================== --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Employment Information
                            </h3>

                            <p class="card-description">
                                Position, employment dates and work arrangement.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="detail-grid">

                            <div class="detail-item">
                                <div class="detail-label">Employee Number</div>
                                <div class="detail-value">
                                    {{ $employee->employee_number ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Employment Type</div>
                                <div class="detail-value">
                                    {{ $employmentType ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Employment Date</div>
                                <div class="detail-value">
                                    {{ $formatDate($employee->employment_date) ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Department</div>
                                <div class="detail-value">
                                    {{ $department ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Job Title</div>
                                <div class="detail-value">
                                    {{ $jobTitle ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Work Location</div>
                                <div class="detail-value">
                                    {{ $employee->work_location ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Supervisor</div>
                                <div class="detail-value">
                                    {{ $employee->supervisor ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Probation End Date</div>
                                <div class="detail-value">
                                    {{ $formatDate($employee->probation_end_date) ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Confirmation Date</div>
                                <div class="detail-value">
                                    {{ $formatDate($employee->confirmation_date) ?: '—' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- =================================================================
                    Payroll Information
                ================================================================== --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Payroll Information
                            </h3>

                            <p class="card-description">
                                Salary and payroll processing settings.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="salary-box">

                            <div class="summary-label">
                                Basic Salary
                            </div>

                            <div class="salary-amount">
                                {{ $formatMoney($employee->basic_salary) ?: 'KES 0.00' }}
                            </div>

                            <div class="salary-frequency">
                                {{ $payFrequency }} payroll frequency
                            </div>

                        </div>

                        <div class="detail-grid" style="margin-top: 10px;">

                            <div class="detail-item">
                                <div class="detail-label">Overtime Eligible</div>
                                <div class="detail-value">
                                    @if((bool) $employee->overtime_eligible)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-neutral">No</span>
                                    @endif
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Payment Method</div>
                                <div class="detail-value">
                                    {{ $paymentMethod ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Bank Name</div>
                                <div class="detail-value">
                                    {{ $employee->bank_name ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Bank Branch</div>
                                <div class="detail-value">
                                    {{ $employee->bank_branch ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Account Name</div>
                                <div class="detail-value">
                                    {{ $employee->bank_account_name ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Account Number</div>
                                <div class="detail-value">
                                    {{ $employee->bank_account_number ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">M-Pesa Phone</div>
                                <div class="detail-value">
                                    {{ $employee->mpesa_phone ?: '—' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- =================================================================
                    Kenyan Statutory / Tax Information
                ================================================================== --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Kenyan Statutory & Tax Information
                            </h3>

                            <p class="card-description">
                                Employee statutory identifiers and payroll tax settings.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="detail-grid">

                            <div class="detail-item">
                                <div class="detail-label">KRA PIN</div>
                                <div class="detail-value">
                                    {{ $employee->kra_pin ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">NSSF Number</div>
                                <div class="detail-value">
                                    {{ $employee->nssf_number ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">SHA Number</div>
                                <div class="detail-value">
                                    {{ $employee->sha_number ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">PAYE Applicable</div>
                                <div class="detail-value">
                                    @if((bool) $employee->paye_applicable)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-neutral">No</span>
                                    @endif
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Tax Relief Applicable</div>
                                <div class="detail-value">
                                    @if((bool) $employee->tax_relief_applicable)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-neutral">No</span>
                                    @endif
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Pension Applicable</div>
                                <div class="detail-value">
                                    @if((bool) $employee->pension_applicable)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-neutral">No</span>
                                    @endif
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Employee Pension Rate</div>
                                <div class="detail-value">
                                    {{ $employee->employee_pension_rate !== null
                                        ? number_format((float) $employee->employee_pension_rate, 2) . '%'
                                        : '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Employer Pension Rate</div>
                                <div class="detail-value">
                                    {{ $employee->employer_pension_rate !== null
                                        ? number_format((float) $employee->employer_pension_rate, 2) . '%'
                                        : '—' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- =================================================================
                    Next of Kin
                ================================================================== --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Next of Kin
                            </h3>

                            <p class="card-description">
                                Emergency and beneficiary contact information.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="detail-grid">

                            <div class="detail-item">
                                <div class="detail-label">Full Name</div>
                                <div class="detail-value">
                                    {{ $employee->next_of_kin_name ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Relationship</div>
                                <div class="detail-value">
                                    {{ $employee->next_of_kin_relationship ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Phone</div>
                                <div class="detail-value">
                                    {{ $employee->next_of_kin_phone ?: '—' }}
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-label">Address</div>
                                <div class="detail-value">
                                    {{ $employee->next_of_kin_address ?: '—' }}
                                </div>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- =================================================================
                    Notes
                ================================================================== --}}
                @if(!empty($employee->notes))

                    <section class="card">

                        <div class="card-header">
                            <div>
                                <h3 class="card-title">
                                    Notes
                                </h3>

                                <p class="card-description">
                                    Additional employee information.
                                </p>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="note-box">
                                {{ $employee->notes }}
                            </div>
                        </div>

                    </section>

                @endif

            </main>

            {{-- =====================================================================
                Sidebar
            ====================================================================== --}}
            <aside class="side-column">

                {{-- Employee Summary --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Employee Summary
                            </h3>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="stat-list">

                            <div class="stat-row">
                                <span class="stat-label">
                                    Employee No.
                                </span>

                                <span class="stat-value">
                                    {{ $employee->employee_number ?: '—' }}
                                </span>
                            </div>

                            <div class="stat-row">
                                <span class="stat-label">
                                    Status
                                </span>

                                <span class="stat-value">
                                    <span class="badge {{ $isActive ? 'badge-success' : 'badge-danger' }}">
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </span>
                            </div>

                            <div class="stat-row">
                                <span class="stat-label">
                                    Department
                                </span>

                                <span class="stat-value">
                                    {{ $department ?: '—' }}
                                </span>
                            </div>

                            <div class="stat-row">
                                <span class="stat-label">
                                    Job Title
                                </span>

                                <span class="stat-value">
                                    {{ $jobTitle ?: '—' }}
                                </span>
                            </div>

                            <div class="stat-row">
                                <span class="stat-label">
                                    Employment Type
                                </span>

                                <span class="stat-value">
                                    {{ $employmentType ?: '—' }}
                                </span>
                            </div>

                            <div class="stat-row">
                                <span class="stat-label">
                                    Pay Frequency
                                </span>

                                <span class="stat-value">
                                    {{ $payFrequency }}
                                </span>
                            </div>

                            <div class="stat-row">
                                <span class="stat-label">
                                    Salary Structure
                                </span>

                                <span class="stat-value">
                                    {{ $structureName ?: 'Not assigned' }}
                                </span>
                            </div>

                            <div class="stat-row">
                                <span class="stat-label">
                                    Structure Status
                                </span>

                                <span class="stat-value">

                                    @if($salaryStructureAssignment && $assignmentIsActive)
                                        <span class="badge badge-success">
                                            Active
                                        </span>
                                    @elseif($salaryStructureAssignment)
                                        <span class="badge badge-warning">
                                            {{ ucfirst($assignmentStatus ?: 'Inactive') }}
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            Not Assigned
                                        </span>
                                    @endif

                                </span>
                            </div>

                        </div>

                    </div>

                </section>

                {{-- Quick Actions --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Quick Actions
                            </h3>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="action-stack">

                            <a href="{{ route('employees.edit', $employee) }}"
                               class="btn btn-primary">
                                Edit Employee
                            </a>

                            @if($assignmentCreateRoute && ! $salaryStructureAssignment)

                                <a href="{{ $assignmentCreateRoute }}"
                                   class="btn btn-primary">
                                    Assign Salary Structure
                                </a>

                            @elseif($assignmentEditRoute)

                                <a href="{{ $assignmentEditRoute }}"
                                   class="btn btn-primary">
                                    Change Salary Structure
                                </a>

                            @endif

                            <a href="{{ $assignmentHistoryRoute }}"
                               class="btn btn-secondary">
                                Salary Structure History
                            </a>

                            <a href="{{ route('employees.index') }}"
                               class="btn btn-secondary">
                                View All Employees
                            </a>

                        </div>

                    </div>

                </section>

                {{-- Payroll Readiness --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Payroll Readiness
                            </h3>

                            <p class="card-description">
                                Basic payroll configuration check.
                            </p>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="stat-list">

                            <div class="stat-row">

                                <span class="stat-label">
                                    Employee Status
                                </span>

                                <span class="stat-value">
                                    @if($isActive)
                                        <span class="badge badge-success">
                                            Ready
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            Inactive
                                        </span>
                                    @endif
                                </span>

                            </div>

                            <div class="stat-row">

                                <span class="stat-label">
                                    Salary Structure
                                </span>

                                <span class="stat-value">
                                    @if($salaryStructureAssignment && $assignmentIsActive)
                                        <span class="badge badge-success">
                                            Assigned
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            Required
                                        </span>
                                    @endif
                                </span>

                            </div>

                            <div class="stat-row">

                                <span class="stat-label">
                                    Basic Salary
                                </span>

                                <span class="stat-value">
                                    @if($employee->basic_salary !== null && $employee->basic_salary !== '')
                                        <span class="badge badge-success">
                                            Configured
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            Missing
                                        </span>
                                    @endif
                                </span>

                            </div>

                            <div class="stat-row">

                                <span class="stat-label">
                                    KRA PIN
                                </span>

                                <span class="stat-value">
                                    @if($employee->kra_pin)
                                        <span class="badge badge-success">
                                            Configured
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            Missing
                                        </span>
                                    @endif
                                </span>

                            </div>

                        </div>

                    </div>

                </section>

                {{-- Record Information --}}
                <section class="card">

                    <div class="card-header">
                        <div>
                            <h3 class="card-title">
                                Record Information
                            </h3>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="stat-list">

                            <div class="stat-row">

                                <span class="stat-label">
                                    Created
                                </span>

                                <span class="stat-value">
                                    {{ $employee->created_at
                                        ? $employee->created_at->format('d M Y, H:i')
                                        : '—' }}
                                </span>

                            </div>

                            <div class="stat-row">

                                <span class="stat-label">
                                    Last Updated
                                </span>

                                <span class="stat-value">
                                    {{ $employee->updated_at
                                        ? $employee->updated_at->format('d M Y, H:i')
                                        : '—' }}
                                </span>

                            </div>

                        </div>

                    </div>

                </section>

            </aside>

        </div>

    </div>
</x-app-layout>