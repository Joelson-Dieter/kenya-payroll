<x-app-layout title="Employee HELB Assignment">
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d7e3e7;
            --kp-border-dark: #c4d4d9;
            --kp-text: #17313b;
            --kp-muted: #6b7d84;
            --kp-success: #1f7a4d;
            --kp-success-soft: #eaf7f0;
            --kp-warning: #9a6700;
            --kp-warning-soft: #fff7df;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, 0.08);
            --kp-shadow-soft: 0 3px 12px rgba(13, 65, 84, 0.06);
        }

        .bf-helb-assignment-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 16px 20px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .bf-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        .bf-header-left {
            min-width: 0;
        }

        .bf-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 7px;
            color: var(--kp-muted);
            font-size: 14px;
        }

        .bf-breadcrumb a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .bf-breadcrumb a:hover {
            text-decoration: underline;
        }

        .bf-breadcrumb-separator {
            color: #a7b6bb;
        }

        .bf-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .bf-eyebrow i {
            font-size: 13px;
        }

        .bf-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            line-height: 1.2;
            font-weight: 800;
        }

        .bf-page-description {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .bf-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        .bf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: 0.18s ease;
            white-space: nowrap;
        }

        .bf-btn-primary {
            background: var(--kp-primary);
            color: #fff;
            border-color: var(--kp-primary);
            box-shadow: 0 4px 10px rgba(13, 65, 84, 0.16);
        }

        .bf-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .bf-btn-secondary {
            background: #fff;
            color: var(--kp-primary);
            border-color: var(--kp-border-dark);
        }

        .bf-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: var(--kp-primary);
            color: var(--kp-primary-dark);
        }

        .bf-btn-danger {
            background: #fff;
            color: var(--kp-danger);
            border-color: #efc9c5;
        }

        .bf-btn-danger:hover {
            background: var(--kp-danger-soft);
            border-color: var(--kp-danger);
        }

        .bf-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 9px;
            border: 1px solid;
            font-size: 15px;
            line-height: 1.45;
        }

        .bf-alert i {
            margin-top: 2px;
        }

        .bf-alert-success {
            background: var(--kp-success-soft);
            color: var(--kp-success);
            border-color: #c9e8d6;
        }

        .bf-alert-error {
            background: var(--kp-danger-soft);
            color: var(--kp-danger);
            border-color: #f0c9c5;
        }

        .bf-layout {
            display: grid;
            grid-template-columns: minmax(320px, 0.85fr) minmax(520px, 1.65fr);
            gap: 18px;
            align-items: start;
        }

        .bf-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            box-shadow: var(--kp-shadow-soft);
            overflow: hidden;
        }

        .bf-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 17px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(180deg, #ffffff 0%, #fbfdfe 100%);
        }

        .bf-card-header-left {
            min-width: 0;
        }

        .bf-card-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .bf-card-title-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 14px;
        }

        .bf-card-subtitle {
            margin: 3px 0 0 39px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-card-body {
            padding: 16px 17px;
        }

        .bf-search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .bf-search-wrap {
            position: relative;
            flex: 1;
        }

        .bf-search-wrap i {
            position: absolute;
            top: 50%;
            left: 12px;
            color: #8a9ba1;
            font-size: 14px;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .bf-input,
        .bf-select {
            width: 100%;
            min-height: 41px;
            padding: 9px 11px;
            border: 1px solid var(--kp-border-dark);
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: var(--kp-text);
            font-size: 15px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .bf-search-input {
            padding-left: 35px;
        }

        .bf-input:focus,
        .bf-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, 0.10);
        }

        .bf-employee-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 620px;
            overflow-y: auto;
            padding-right: 3px;
        }

        .bf-employee-item {
            display: block;
            padding: 12px;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            background: #fff;
            color: inherit;
            text-decoration: none;
            transition: 0.18s ease;
        }

        .bf-employee-item:hover {
            border-color: #a9c2cb;
            background: #fbfdfe;
            box-shadow: 0 3px 10px rgba(13, 65, 84, 0.06);
        }

        .bf-employee-item.is-selected {
            border-color: var(--kp-primary);
            background: var(--kp-primary-soft);
            box-shadow: inset 3px 0 0 var(--kp-primary);
        }

        .bf-employee-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .bf-employee-main {
            min-width: 0;
        }

        .bf-employee-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
            line-height: 1.35;
        }

        .bf-employee-number {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-employee-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 12px;
            margin-top: 8px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-employee-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .bf-employee-meta i {
            color: var(--kp-primary);
            font-size: 12px;
        }

        .bf-count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 27px;
            height: 25px;
            padding: 0 8px;
            border-radius: 20px;
            background: var(--kp-primary);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
        }

        .bf-empty {
            padding: 28px 18px;
            text-align: center;
            border: 1px dashed var(--kp-border-dark);
            border-radius: 9px;
            background: #fbfdfe;
            color: var(--kp-muted);
        }

        .bf-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            font-size: 18px;
        }

        .bf-empty-title {
            margin: 0 0 4px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .bf-empty-text {
            margin: 0;
            font-size: 14px;
        }

        .bf-pagination {
            margin-top: 14px;
        }

        .bf-selected-employee {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 16px;
            margin-bottom: 16px;
            border: 1px solid #c7dce3;
            border-radius: 10px;
            background: linear-gradient(135deg, #f2f8fa 0%, #ffffff 100%);
        }

        .bf-selected-main {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .bf-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex: 0 0 45px;
            border-radius: 10px;
            background: var(--kp-primary);
            color: #fff;
            font-size: 15px;
            font-weight: 800;
        }

        .bf-selected-name {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 17px;
            font-weight: 800;
        }

        .bf-selected-number {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-selected-stats {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .bf-stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 30px;
            padding: 5px 9px;
            border: 1px solid var(--kp-border);
            border-radius: 20px;
            background: #fff;
            color: var(--kp-text);
            font-size: 12px;
            font-weight: 700;
        }

        .bf-stat-pill i {
            color: var(--kp-primary);
        }

        .bf-assignment-form {
            padding: 15px;
            margin-bottom: 16px;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            background: #fbfdfe;
        }

        .bf-form-heading {
            margin-bottom: 11px;
        }

        .bf-form-heading h4 {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .bf-form-heading p {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-form-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 9px;
            align-items: end;
        }

        .bf-field-label {
            display: block;
            margin-bottom: 6px;
            color: var(--kp-text);
            font-size: 13px;
            font-weight: 700;
        }

        .bf-help {
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .bf-deductions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .bf-deduction-card {
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            background: #fff;
            overflow: hidden;
        }

        .bf-deduction-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 15px;
            border-bottom: 1px solid #edf2f3;
        }

        .bf-deduction-reference {
            min-width: 0;
        }

        .bf-deduction-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .bf-deduction-subtitle {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .bf-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 27px;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .bf-status-active {
            background: var(--kp-success-soft);
            color: var(--kp-success);
        }

        .bf-status-inactive {
            background: #f1f3f4;
            color: #65747a;
        }

        .bf-status-completed {
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .bf-status-default {
            background: var(--kp-warning-soft);
            color: var(--kp-warning);
        }

        .bf-deduction-details {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0;
        }

        .bf-detail {
            padding: 11px 13px;
            border-right: 1px solid #edf2f3;
        }

        .bf-detail:last-child {
            border-right: 0;
        }

        .bf-detail-label {
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .bf-detail-value {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 800;
        }

        .bf-deduction-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            padding: 10px 13px;
            border-top: 1px solid #edf2f3;
            background: #fbfdfe;
        }

        .bf-action-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            min-height: 32px;
            padding: 6px 10px;
            border: 1px solid var(--kp-border-dark);
            border-radius: 7px;
            background: #fff;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.18s ease;
        }

        .bf-action-link:hover {
            background: var(--kp-primary-soft);
            border-color: var(--kp-primary);
        }

        .bf-action-link.danger {
            color: var(--kp-danger);
            border-color: #efc9c5;
        }

        .bf-action-link.danger:hover {
            background: var(--kp-danger-soft);
            border-color: var(--kp-danger);
        }

        .bf-info-box {
            margin-top: 15px;
            padding: 12px 14px;
            border-left: 3px solid var(--kp-primary);
            border-radius: 7px;
            background: var(--kp-primary-soft);
            color: var(--kp-text);
            font-size: 13px;
            line-height: 1.5;
        }

        .bf-info-box strong {
            color: var(--kp-primary-dark);
        }

        @media (max-width: 1100px) {
            .bf-layout {
                grid-template-columns: 1fr;
            }

            .bf-employee-list {
                max-height: 420px;
            }

            .bf-deduction-details {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bf-detail:nth-child(2) {
                border-right: 0;
            }

            .bf-detail:nth-child(-n+2) {
                border-bottom: 1px solid #edf2f3;
            }
        }

        @media (max-width: 760px) {
            .bf-helb-assignment-page {
                padding: 12px 12px 24px;
            }

            .bf-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .bf-header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .bf-selected-employee {
                align-items: flex-start;
                flex-direction: column;
            }

            .bf-selected-stats {
                justify-content: flex-start;
            }

            .bf-form-row {
                grid-template-columns: 1fr;
            }

            .bf-deduction-details {
                grid-template-columns: 1fr;
            }

            .bf-detail {
                border-right: 0;
                border-bottom: 1px solid #edf2f3;
            }

            .bf-detail:last-child {
                border-bottom: 0;
            }

            .bf-deduction-top {
                flex-direction: column;
            }
        }
    </style>

    <div class="bf-helb-assignment-page">

        {{-- Page Header --}}
        <div class="bf-page-header">
            <div class="bf-header-left">
                <div class="bf-breadcrumb">
                    <a href="{{ route('helb-deductions.index') }}">HELB Deductions</a>
                    <span class="bf-breadcrumb-separator">/</span>
                    <span>Employee Assignment</span>
                </div>

                <div class="bf-eyebrow">
                    <i class="fa-solid fa-link"></i>
                    Payroll Deductions
                </div>

                <h1 class="bf-page-title">Employee HELB Assignment</h1>

                <p class="bf-page-description">
                    Assign and manage HELB deduction records against employees.
                </p>
            </div>

            <div class="bf-header-actions">
                <a href="{{ route('helb-deductions.index') }}" class="bf-btn bf-btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to HELB
                </a>

                <a href="{{ route('helb-deductions.create') }}" class="bf-btn bf-btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    New HELB Deduction
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="bf-alert bf-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="bf-alert bf-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="bf-alert bf-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <strong>Please correct the following:</strong>

                    <ul style="margin: 5px 0 0 18px; padding: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="bf-layout">

            {{-- Employee Selection --}}
            <div class="bf-card">
                <div class="bf-card-header">
                    <div class="bf-card-header-left">
                        <h2 class="bf-card-title">
                            <span class="bf-card-title-icon">
                                <i class="fa-solid fa-users"></i>
                            </span>
                            Employees
                        </h2>

                        <p class="bf-card-subtitle">
                            Select an employee to manage HELB assignments.
                        </p>
                    </div>
                </div>

                <div class="bf-card-body">

                    <form
                        method="GET"
                        action="{{ route('helb-deductions.assignment') }}"
                        class="bf-search-form"
                    >
                        <div class="bf-search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="bf-input bf-search-input"
                                placeholder="Search employee..."
                                autocomplete="off"
                            >
                        </div>

                        <button type="submit" class="bf-btn bf-btn-primary">
                            <i class="fa-solid fa-search"></i>
                            Search
                        </button>
                    </form>

                    @if($employees->count())
                        <div class="bf-employee-list">

                            @foreach($employees as $employee)
                                @php
                                    $isSelected = $selectedEmployee
                                        && $selectedEmployee->id === $employee->id;

                                    $employeeHelbCount = $employee->helbDeductions->count();

                                    $employeeName = trim(
                                        ($employee->first_name ?? '') . ' ' .
                                        ($employee->middle_name ?? '') . ' ' .
                                        ($employee->last_name ?? '')
                                    );

                                    if ($employeeName === '') {
                                        $employeeName = $employee->employee_number ?? 'Employee';
                                    }
                                @endphp

                                <a
                                    href="{{ route('helb-deductions.assignment', array_filter([
                                        'employee_id' => $employee->id,
                                        'search' => request('search'),
                                    ])) }}"
                                    class="bf-employee-item {{ $isSelected ? 'is-selected' : '' }}"
                                >
                                    <div class="bf-employee-top">
                                        <div class="bf-employee-main">
                                            <p class="bf-employee-name">
                                                {{ $employeeName }}
                                            </p>

                                            <div class="bf-employee-number">
                                                {{ $employee->employee_number ?? 'No employee number' }}
                                            </div>
                                        </div>

                                        <span class="bf-count-badge">
                                            {{ $employeeHelbCount }}
                                        </span>
                                    </div>

                                    <div class="bf-employee-meta">
                                        @if($employee->department)
                                            <span>
                                                <i class="fa-solid fa-building"></i>
                                                {{ $employee->department->name ?? $employee->department }}
                                            </span>
                                        @endif

                                        @if($employee->status)
                                            <span>
                                                <i class="fa-solid fa-circle"></i>
                                                {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach

                        </div>

                        @if($employees->hasPages())
                            <div class="bf-pagination">
                                {{ $employees->withQueryString()->links() }}
                            </div>
                        @endif
                    @else
                        <div class="bf-empty">
                            <div class="bf-empty-icon">
                                <i class="fa-solid fa-user-slash"></i>
                            </div>

                            <h3 class="bf-empty-title">
                                No employees found
                            </h3>

                            <p class="bf-empty-text">
                                Try changing your search criteria.
                            </p>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Assignment Details --}}
            <div class="bf-card">
                <div class="bf-card-header">
                    <div class="bf-card-header-left">
                        <h2 class="bf-card-title">
                            <span class="bf-card-title-icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>
                            HELB Assignments
                        </h2>

                        <p class="bf-card-subtitle">
                            Review and manage HELB deductions assigned to the selected employee.
                        </p>
                    </div>
                </div>

                <div class="bf-card-body">

                    @if($selectedEmployee)

                        @php
                            $selectedEmployeeName = trim(
                                ($selectedEmployee->first_name ?? '') . ' ' .
                                ($selectedEmployee->middle_name ?? '') . ' ' .
                                ($selectedEmployee->last_name ?? '')
                            );

                            if ($selectedEmployeeName === '') {
                                $selectedEmployeeName =
                                    $selectedEmployee->employee_number ?? 'Employee';
                            }

                            $initials = collect(
                                preg_split('/\s+/', trim($selectedEmployeeName))
                            )
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');

                            $selectedHelbDeductions = $selectedEmployee->helbDeductions ?? collect();

                            $activeCount = $selectedHelbDeductions
                                ->where('status', 'active')
                                ->count();

                            $monthlyDeduction = $selectedHelbDeductions
                                ->where('status', 'active')
                                ->where('is_recurring', true)
                                ->sum(fn ($item) => (float) $item->deduction_amount);

                            $outstandingBalance = $selectedHelbDeductions
                                ->where('status', 'active')
                                ->sum(fn ($item) => (float) ($item->outstanding_balance ?? 0));
                        @endphp

                        {{-- Selected Employee --}}
                        <div class="bf-selected-employee">
                            <div class="bf-selected-main">
                                <div class="bf-avatar">
                                    {{ $initials ?: 'E' }}
                                </div>

                                <div>
                                    <h3 class="bf-selected-name">
                                        {{ $selectedEmployeeName }}
                                    </h3>

                                    <div class="bf-selected-number">
                                        Employee No:
                                        <strong>
                                            {{ $selectedEmployee->employee_number ?? 'N/A' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>

                            <div class="bf-selected-stats">
                                <span class="bf-stat-pill">
                                    <i class="fa-solid fa-file-circle-check"></i>
                                    {{ $activeCount }} Active
                                </span>

                                <span class="bf-stat-pill">
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                    KSh {{ number_format($monthlyDeduction, 2) }}
                                </span>

                                <span class="bf-stat-pill">
                                    <i class="fa-solid fa-scale-balanced"></i>
                                    KSh {{ number_format($outstandingBalance, 2) }}
                                </span>
                            </div>
                        </div>

                        {{-- Assign Existing HELB Deduction --}}
                        <div class="bf-assignment-form">
                            <div class="bf-form-heading">
                                <h4>Assign Existing HELB Deduction</h4>

                                <p>
                                    Select an existing HELB deduction record and assign it to
                                    {{ $selectedEmployeeName }}.
                                </p>
                            </div>

                            <form
                                method="POST"
                                action="{{ route('helb-deductions.assign') }}"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="employee_id"
                                    value="{{ $selectedEmployee->id }}"
                                >

                                <div class="bf-form-row">
                                    <div>
                                        <label for="helb_deduction_id" class="bf-field-label">
                                            HELB Deduction
                                        </label>

                                        <select
                                            id="helb_deduction_id"
                                            name="helb_deduction_id"
                                            class="bf-select"
                                            required
                                        >
                                            <option value="">
                                                Select HELB deduction
                                            </option>

                                            @foreach($helbDeductions as $deduction)
                                                @php
                                                    $deductionEmployeeName = optional($deduction->employee)->first_name
                                                        ? trim(
                                                            ($deduction->employee->first_name ?? '') . ' ' .
                                                            ($deduction->employee->last_name ?? '')
                                                        )
                                                        : 'Unassigned';

                                                    $labelParts = [];

                                                    if ($deduction->helb_account_number) {
                                                        $labelParts[] = 'Account: ' . $deduction->helb_account_number;
                                                    }

                                                    if ($deduction->loan_reference) {
                                                        $labelParts[] = 'Loan: ' . $deduction->loan_reference;
                                                    }

                                                    $labelParts[] =
                                                        'KSh ' .
                                                        number_format(
                                                            (float) $deduction->deduction_amount,
                                                            2
                                                        );

                                                    if ($deduction->employee_id != $selectedEmployee->id) {
                                                        $labelParts[] =
                                                            'Currently: ' . $deductionEmployeeName;
                                                    }
                                                @endphp

                                                <option value="{{ $deduction->id }}">
                                                    {{ implode(' | ', $labelParts) }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <div class="bf-help">
                                            This reassigns the selected HELB deduction record to
                                            this employee.
                                        </div>
                                    </div>

                                    <button
                                        type="submit"
                                        class="bf-btn bf-btn-primary"
                                    >
                                        <i class="fa-solid fa-link"></i>
                                        Assign HELB
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Existing Assignments --}}
                        @if($selectedHelbDeductions->count())
                            <div class="bf-deductions">

                                @foreach($selectedHelbDeductions as $deduction)
                                    @php
                                        $statusClass = match ($deduction->status) {
                                            'active' => 'bf-status-active',
                                            'inactive' => 'bf-status-inactive',
                                            'completed' => 'bf-status-completed',
                                            default => 'bf-status-default',
                                        };

                                        $statusIcon = match ($deduction->status) {
                                            'active' => 'fa-circle-check',
                                            'inactive' => 'fa-circle-minus',
                                            'completed' => 'fa-circle-check',
                                            default => 'fa-circle-info',
                                        };
                                    @endphp

                                    <div class="bf-deduction-card">

                                        <div class="bf-deduction-top">
                                            <div class="bf-deduction-reference">
                                                <h3 class="bf-deduction-title">
                                                    @if($deduction->helb_account_number)
                                                        HELB Account:
                                                        {{ $deduction->helb_account_number }}
                                                    @else
                                                        HELB Deduction #{{ $deduction->id }}
                                                    @endif
                                                </h3>

                                                <div class="bf-deduction-subtitle">
                                                    @if($deduction->loan_reference)
                                                        Loan Reference:
                                                        {{ $deduction->loan_reference }}
                                                    @else
                                                        No loan reference provided
                                                    @endif
                                                </div>
                                            </div>

                                            <span class="bf-status {{ $statusClass }}">
                                                <i class="fa-solid {{ $statusIcon }}"></i>
                                                {{ ucfirst(str_replace('_', ' ', $deduction->status)) }}
                                            </span>
                                        </div>

                                        <div class="bf-deduction-details">

                                            <div class="bf-detail">
                                                <div class="bf-detail-label">
                                                    Deduction Amount
                                                </div>

                                                <div class="bf-detail-value">
                                                    KSh
                                                    {{ number_format((float) $deduction->deduction_amount, 2) }}
                                                </div>
                                            </div>

                                            <div class="bf-detail">
                                                <div class="bf-detail-label">
                                                    Outstanding Balance
                                                </div>

                                                <div class="bf-detail-value">
                                                    KSh
                                                    {{ number_format((float) ($deduction->outstanding_balance ?? 0), 2) }}
                                                </div>
                                            </div>

                                            <div class="bf-detail">
                                                <div class="bf-detail-label">
                                                    Start Date
                                                </div>

                                                <div class="bf-detail-value">
                                                    {{ $deduction->start_date?->format('d M Y') ?? '—' }}
                                                </div>
                                            </div>

                                            <div class="bf-detail">
                                                <div class="bf-detail-label">
                                                    Recurring
                                                </div>

                                                <div class="bf-detail-value">
                                                    {{ $deduction->is_recurring ? 'Yes' : 'No' }}
                                                </div>
                                            </div>

                                        </div>

                                        <div class="bf-deduction-actions">

                                            <a
                                                href="{{ route('helb-deductions.show', $deduction) }}"
                                                class="bf-action-link"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                                View
                                            </a>

                                            <a
                                                href="{{ route('helb-deductions.edit', $deduction) }}"
                                                class="bf-action-link"
                                            >
                                                <i class="fa-solid fa-pen"></i>
                                                Edit
                                            </a>

                                            @if($deduction->status === 'active')
                                                <form
                                                    method="POST"
                                                    action="{{ route('helb-deductions.unassign', $deduction) }}"
                                                    style="display:inline;"
                                                    onsubmit="return confirm('Deactivate this HELB assignment?');"
                                                >
                                                    @csrf

                                                    <button
                                                        type="submit"
                                                        class="bf-action-link danger"
                                                    >
                                                        <i class="fa-solid fa-link-slash"></i>
                                                        Unassign
                                                    </button>
                                                </form>
                                            @endif

                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="bf-empty">
                                <div class="bf-empty-icon">
                                    <i class="fa-solid fa-file-circle-plus"></i>
                                </div>

                                <h3 class="bf-empty-title">
                                    No HELB deductions assigned
                                </h3>

                                <p class="bf-empty-text">
                                    This employee currently has no HELB deduction records.
                                    Use the assignment form above or create a new HELB deduction.
                                </p>
                            </div>
                        @endif

                        <div class="bf-info-box">
                            <strong>
                                <i class="fa-solid fa-circle-info"></i>
                                Assignment workflow:
                            </strong>

                            HELB deductions are maintained as individual employee deduction
                            records. Once an active recurring deduction is assigned, it can be
                            picked up by payroll processing according to its effective dates and
                            payroll rules.
                        </div>

                    @else

                        {{-- No Employee Selected --}}
                        <div class="bf-empty" style="padding: 55px 25px;">
                            <div class="bf-empty-icon" style="width: 56px; height: 56px; font-size: 22px;">
                                <i class="fa-solid fa-user-check"></i>
                            </div>

                            <h3 class="bf-empty-title" style="font-size: 17px;">
                                Select an employee
                            </h3>

                            <p class="bf-empty-text" style="max-width: 480px; margin: 0 auto;">
                                Choose an employee from the list to view their current HELB
                                deductions and manage assignments.
                            </p>
                        </div>

                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>