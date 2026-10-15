<x-app-layout title="Salary Structures">

    <style>
        .kp-salary-page {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-success: #16855b;
            --kp-success-soft: #eaf7f1;
            --kp-danger: #c94b4b;
            --kp-danger-soft: #fbeeee;
            --kp-warning: #a86d00;
            --kp-warning-soft: #fff7e5;
            --kp-border: #dbe5e9;
            --kp-muted: #6b7b83;
            --kp-text: #20343c;
            --kp-white: #ffffff;
            --kp-bg: #f5f8f9;

            width: 100%;
            max-width: none;
            margin: 0;
            padding: 8px 10px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-salary-page *,
        .kp-salary-page *::before,
        .kp-salary-page *::after {
            box-sizing: border-box;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--kp-muted);
            font-size: 14px;
            margin-bottom: 5px;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .kp-page-description {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        .kp-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 42px;
            padding: 0 15px;
            border-radius: 8px;
            border: 1px solid transparent;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition:
                background .15s ease,
                border-color .15s ease,
                color .15s ease,
                transform .15s ease;
            white-space: nowrap;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 10px rgba(13, 65, 84, .15);
        }

        .kp-btn-primary:hover {
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: #fff;
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
            border-color: #bdd0d7;
        }

        .kp-icon {
            width: 18px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* -----------------------------------------------------------------
           Stat cards
        ----------------------------------------------------------------- */

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 17px;
        }

        .kp-stat-card {
            position: relative;
            overflow: hidden;
            min-height: 108px;
            padding: 17px 18px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow:
                0 2px 4px rgba(21, 52, 62, .04),
                0 8px 20px rgba(21, 52, 62, .05);
        }

        .kp-stat-card::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .kp-stat-card::after {
            content: "";
            position: absolute;
            right: -32px;
            bottom: -36px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--kp-primary-soft);
            opacity: .65;
        }

        .kp-stat-card.success::before {
            background: var(--kp-success);
        }

        .kp-stat-card.success::after {
            background: var(--kp-success-soft);
        }

        .kp-stat-card.danger::before {
            background: var(--kp-danger);
        }

        .kp-stat-card.danger::after {
            background: var(--kp-danger-soft);
        }

        .kp-stat-card.warning::before {
            background: var(--kp-warning);
        }

        .kp-stat-card.warning::after {
            background: var(--kp-warning-soft);
        }

        .kp-stat-label {
            position: relative;
            z-index: 1;
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .kp-stat-value {
            position: relative;
            z-index: 1;
            color: var(--kp-primary-dark);
            font-size: 27px;
            line-height: 1;
            font-weight: 800;
        }

        .kp-stat-meta {
            position: relative;
            z-index: 1;
            margin-top: 8px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        /* -----------------------------------------------------------------
           Main card
        ----------------------------------------------------------------- */

        .kp-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow:
                0 2px 4px rgba(21, 52, 62, .04),
                0 10px 24px rgba(21, 52, 62, .05);
        }

        .kp-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 14px;
            right: 14px;
            height: 3px;
            border-radius: 0 0 4px 4px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #2f7184,
                var(--kp-primary)
            );
        }

        .kp-card-header {
            padding: 18px 18px 15px;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 14px;
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-card-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
        }

        /* -----------------------------------------------------------------
           Filters
        ----------------------------------------------------------------- */

        .kp-filters {
            display: grid;
            grid-template-columns: minmax(250px, 1.8fr) minmax(160px, .8fr) minmax(160px, .8fr) auto;
            gap: 10px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-label {
            display: block;
            margin-bottom: 6px;
            color: #425861;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #ccd9de;
            border-radius: 7px;
            background: #fff;
            color: var(--kp-text);
            font: inherit;
            font-size: 15px;
            outline: none;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-search-wrap {
            position: relative;
        }

        .kp-search-wrap .kp-input {
            padding-left: 38px;
        }

        .kp-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            width: 17px;
            height: 17px;
            transform: translateY(-50%);
            color: #7b8d94;
            pointer-events: none;
        }

        .kp-filter-actions {
            display: flex;
            gap: 8px;
        }

        .kp-filter-actions .kp-btn {
            height: 42px;
        }

        /* -----------------------------------------------------------------
           Table
        ----------------------------------------------------------------- */

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 12px 16px;
            text-align: left;
            background: #f7fafb;
            border-bottom: 1px solid var(--kp-border);
            color: #52666e;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .35px;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #edf1f3;
            vertical-align: middle;
            font-size: 15px;
        }

        .kp-table tbody tr {
            transition: background .12s ease;
        }

        .kp-table tbody tr:hover {
            background: #f9fbfc;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-structure-name {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .kp-structure-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border-radius: 8px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d3e3e8;
        }

        .kp-structure-main {
            min-width: 0;
        }

        .kp-structure-title {
            color: var(--kp-primary-dark);
            font-weight: 800;
            line-height: 1.35;
        }

        .kp-structure-description {
            max-width: 380px;
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .kp-code {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 5px;
            background: #f1f5f6;
            border: 1px solid #e1e8eb;
            color: #405761;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-date {
            color: #435962;
            white-space: nowrap;
        }

        .kp-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 28px;
            padding: 0 8px;
            border-radius: 6px;
            background: #f2f6f7;
            color: var(--kp-primary);
            border: 1px solid #dce7ea;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-active {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #ccebdd;
        }

        .kp-status-inactive {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border: 1px solid #f0d2d2;
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            white-space: nowrap;
        }

        .kp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid var(--kp-border);
            border-radius: 7px;
            background: #fff;
            color: #526a73;
            text-decoration: none;
            cursor: pointer;
            transition: all .15s ease;
        }

        .kp-action:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #c5d9df;
        }

        .kp-action-danger:hover {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border-color: #efcccc;
        }

        .kp-inline-form {
            display: inline-flex;
            margin: 0;
        }

        /* -----------------------------------------------------------------
           Empty state / pagination
        ----------------------------------------------------------------- */

        .kp-empty {
            padding: 48px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-empty-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            font-weight: 800;
        }

        .kp-empty-text {
            max-width: 500px;
            margin: 7px auto 17px;
            color: var(--kp-muted);
            line-height: 1.5;
            font-size: 14px;
        }

        .kp-pagination {
            padding: 15px 18px;
            border-top: 1px solid #edf1f3;
        }

        .kp-pagination-info {
            margin-bottom: 9px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        /* -----------------------------------------------------------------
           Responsive
        ----------------------------------------------------------------- */

        @media (max-width: 1100px) {
            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-start;
            }
        }

        @media (max-width: 720px) {
            .kp-salary-page {
                padding: 7px 8px 22px;
            }

            .kp-page-header {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-header-actions {
                justify-content: flex-start;
            }

            .kp-stat-grid {
                grid-template-columns: 1fr;
            }

            .kp-filters {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-card-header {
                padding: 15px;
            }

            .kp-table td,
            .kp-table th {
                padding-left: 12px;
                padding-right: 12px;
            }
        }
    </style>

    <div class="kp-salary-page">

        {{-- ================================================================
             PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">
            <div>
                <div class="kp-breadcrumbs">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span>/</span>
                    <span>Salary Structures</span>
                </div>

                <h1 class="kp-page-title">Salary Structures</h1>

                <p class="kp-page-description">
                    Define reusable salary structures, configure pay components,
                    and manage employee compensation frameworks.
                </p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('salary-structures.create') }}"
                   class="kp-btn kp-btn-primary">
                    <span class="kp-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>
                    </span>
                    New Salary Structure
                </a>
            </div>
        </div>

        {{-- ================================================================
             FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div style="
                margin-bottom: 15px;
                padding: 12px 15px;
                border: 1px solid #ccebdd;
                border-radius: 8px;
                background: #eaf7f1;
                color: #126844;
                font-size: 14px;
                font-weight: 600;
            ">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="
                margin-bottom: 15px;
                padding: 12px 15px;
                border: 1px solid #f0d2d2;
                border-radius: 8px;
                background: #fbeeee;
                color: #a83d3d;
                font-size: 14px;
                font-weight: 600;
            ">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div style="
                margin-bottom: 15px;
                padding: 12px 15px;
                border: 1px solid #f0d2d2;
                border-radius: 8px;
                background: #fbeeee;
                color: #a83d3d;
                font-size: 14px;
            ">
                <strong>Please correct the following:</strong>
                <ul style="margin: 7px 0 0 18px; padding: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ================================================================
             STATISTICS
        ================================================================= --}}
        @php
            $totalStructures = $stats['total'] ?? $salaryStructures->total();
            $activeStructures = $stats['active'] ?? $salaryStructures->where('status', 'active')->count();
            $inactiveStructures = $stats['inactive'] ?? $salaryStructures->where('status', 'inactive')->count();
            $structuresWithEmployees = $stats['with_employees'] ?? 0;
        @endphp

        <div class="kp-stat-grid">

            <div class="kp-stat-card">
                <div class="kp-stat-label">Total Structures</div>
                <div class="kp-stat-value">{{ number_format($totalStructures) }}</div>
                <div class="kp-stat-meta">Configured salary structures</div>
            </div>

            <div class="kp-stat-card success">
                <div class="kp-stat-label">Active</div>
                <div class="kp-stat-value">{{ number_format($activeStructures) }}</div>
                <div class="kp-stat-meta">Available for assignment</div>
            </div>

            <div class="kp-stat-card danger">
                <div class="kp-stat-label">Inactive</div>
                <div class="kp-stat-value">{{ number_format($inactiveStructures) }}</div>
                <div class="kp-stat-meta">Currently disabled</div>
            </div>

            <div class="kp-stat-card warning">
                <div class="kp-stat-label">With Employees</div>
                <div class="kp-stat-value">{{ number_format($structuresWithEmployees) }}</div>
                <div class="kp-stat-meta">Structures currently assigned</div>
            </div>

        </div>

        {{-- ================================================================
             DIRECTORY CARD
        ================================================================= --}}
        <div class="kp-card">

            <div class="kp-card-header">

                <div class="kp-card-heading">
                    <div>
                        <h2 class="kp-card-title">Salary Structure Directory</h2>
                        <p class="kp-card-subtitle">
                            Search and manage your organization's salary structures.
                        </p>
                    </div>
                </div>

                <form method="GET"
                      action="{{ route('salary-structures.index') }}"
                      class="kp-filters">

                    {{-- Search --}}
                    <div class="kp-field">
                        <label class="kp-label" for="search">Search</label>

                        <div class="kp-search-wrap">
                            <svg class="kp-search-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-3.5-3.5"></path>
                            </svg>

                            <input
                                type="text"
                                name="search"
                                id="search"
                                class="kp-input"
                                value="{{ request('search') }}"
                                placeholder="Search by name or code..."
                            >
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="kp-field">
                        <label class="kp-label" for="status">Status</label>

                        <select name="status" id="status" class="kp-select">
                            <option value="">All statuses</option>
                            <option value="active"
                                @selected(request('status') === 'active')>
                                Active
                            </option>
                            <option value="inactive"
                                @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    {{-- Effective From --}}
                    <div class="kp-field">
                        <label class="kp-label" for="effective_from">
                            Effective From
                        </label>

                        <input
                            type="date"
                            name="effective_from"
                            id="effective_from"
                            class="kp-input"
                            value="{{ request('effective_from') }}"
                        >
                    </div>

                    {{-- Actions --}}
                    <div class="kp-filter-actions">
                        <button type="submit"
                                class="kp-btn kp-btn-primary">
                            <span class="kp-icon">
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <path d="m20 20-3.5-3.5"></path>
                                </svg>
                            </span>
                            Filter
                        </button>

                        @if(request()->hasAny([
                            'search',
                            'status',
                            'effective_from',
                            'effective_to'
                        ]))
                            <a href="{{ route('salary-structures.index') }}"
                               class="kp-btn kp-btn-secondary">
                                Clear
                            </a>
                        @endif
                    </div>

                </form>
            </div>

            {{-- ============================================================
                 TABLE
            ============================================================= --}}
            @if($salaryStructures->count())

                <div class="kp-table-wrap">

                    <table class="kp-table">

                        <thead>
                            <tr>
                                <th>Salary Structure</th>
                                <th>Code</th>
                                <th>Effective Date</th>
                                <th>Components</th>
                                <th>Employees</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($salaryStructures as $salaryStructure)

                                @php
                                    $status = strtolower((string) $salaryStructure->status);
                                    $isActive = $status === 'active';

                                    $componentCount =
                                        $salaryStructure->structure_components_count
                                        ?? $salaryStructure->structureComponents->count();

                                    $employeeCount =
                                        $salaryStructure->employee_salary_structures_count
                                        ?? $salaryStructure->employeeSalaryStructures->count();
                                @endphp

                                <tr>

                                    {{-- Structure --}}
                                    <td>
                                        <div class="kp-structure-name">

                                            <div class="kp-structure-icon">
                                                <svg width="19"
                                                     height="19"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="1.9"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                                    <path d="M8 8h8"></path>
                                                    <path d="M8 12h8"></path>
                                                    <path d="M8 16h5"></path>
                                                </svg>
                                            </div>

                                            <div class="kp-structure-main">
                                                <div class="kp-structure-title">
                                                    {{ $salaryStructure->name }}
                                                </div>

                                                @if($salaryStructure->description)
                                                    <div class="kp-structure-description">
                                                        {{ \Illuminate\Support\Str::limit(
                                                            $salaryStructure->description,
                                                            90
                                                        ) }}
                                                    </div>
                                                @else
                                                    <div class="kp-structure-description">
                                                        No description provided.
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                    </td>

                                    {{-- Code --}}
                                    <td>
                                        <span class="kp-code">
                                            {{ $salaryStructure->code }}
                                        </span>
                                    </td>

                                    {{-- Effective date --}}
                                    <td>
                                        <span class="kp-date">
                                            @if($salaryStructure->effective_date)
                                                {{ $salaryStructure->effective_date->format('d M Y') }}
                                            @else
                                                <span style="color:#8a9aa1;">
                                                    Not specified
                                                </span>
                                            @endif
                                        </span>
                                    </td>

                                    {{-- Components --}}
                                    <td>
                                        <span class="kp-count">
                                            {{ number_format($componentCount) }}
                                        </span>
                                    </td>

                                    {{-- Employees --}}
                                    <td>
                                        <span class="kp-count">
                                            {{ number_format($employeeCount) }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="kp-status {{ $isActive ? 'kp-status-active' : 'kp-status-inactive' }}">
                                            {{ $isActive ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="kp-actions">

                                            {{-- View --}}
                                            <a href="{{ route('salary-structures.show', $salaryStructure) }}"
                                               class="kp-action"
                                               title="View salary structure"
                                               aria-label="View salary structure">

                                                <svg width="17"
                                                     height="17"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                                                    <circle cx="12" cy="12" r="2.5"></circle>
                                                </svg>
                                            </a>

                                            {{-- Edit --}}
                                            <a href="{{ route('salary-structures.edit', $salaryStructure) }}"
                                               class="kp-action"
                                               title="Edit salary structure"
                                               aria-label="Edit salary structure">

                                                <svg width="17"
                                                     height="17"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                                    <path d="M12 20h9"></path>
                                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                                </svg>
                                            </a>

                                            {{-- Activate / Deactivate --}}
                                            @if($isActive)

                                                <form
                                                    method="POST"
                                                    action="{{ route('salary-structures.deactivate', $salaryStructure) }}"
                                                    class="kp-inline-form"
                                                    onsubmit="return confirm('Deactivate this salary structure?');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="kp-action"
                                                            title="Deactivate"
                                                            aria-label="Deactivate">

                                                        <svg width="17"
                                                             height="17"
                                                             viewBox="0 0 24 24"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             stroke-width="2"
                                                             stroke-linecap="round"
                                                             stroke-linejoin="round">
                                                            <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                                            <path d="M9 9l6 6"></path>
                                                            <path d="m15 9-6 6"></path>
                                                        </svg>

                                                    </button>
                                                </form>

                                            @else

                                                <form
                                                    method="POST"
                                                    action="{{ route('salary-structures.activate', $salaryStructure) }}"
                                                    class="kp-inline-form"
                                                    onsubmit="return confirm('Activate this salary structure?');"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="kp-action"
                                                            title="Activate"
                                                            aria-label="Activate">

                                                        <svg width="17"
                                                             height="17"
                                                             viewBox="0 0 24 24"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             stroke-width="2"
                                                             stroke-linecap="round"
                                                             stroke-linejoin="round">
                                                            <path d="m5 12 4 4L19 6"></path>
                                                        </svg>

                                                    </button>
                                                </form>

                                            @endif

                                            {{-- Delete --}}
                                            <form
                                                method="POST"
                                                action="{{ route('salary-structures.destroy', $salaryStructure) }}"
                                                class="kp-inline-form"
                                                onsubmit="return confirm('Delete this salary structure? This action cannot be undone.');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="kp-action kp-action-danger"
                                                        title="Delete"
                                                        aria-label="Delete">

                                                    <svg width="17"
                                                         height="17"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">
                                                        <path d="M3 6h18"></path>
                                                        <path d="M8 6V4h8v2"></path>
                                                        <path d="M19 6l-1 14H6L5 6"></path>
                                                        <path d="M10 11v5"></path>
                                                        <path d="M14 11v5"></path>
                                                    </svg>

                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                @if($salaryStructures->hasPages())
                    <div class="kp-pagination">

                        <div class="kp-pagination-info">
                            Showing
                            <strong>{{ $salaryStructures->firstItem() }}</strong>
                            to
                            <strong>{{ $salaryStructures->lastItem() }}</strong>
                            of
                            <strong>{{ $salaryStructures->total() }}</strong>
                            salary structures
                        </div>

                        {{ $salaryStructures->withQueryString()->links() }}

                    </div>
                @endif

            @else

                {{-- ========================================================
                     EMPTY STATE
                ========================================================= --}}
                <div class="kp-empty">

                    <div class="kp-empty-icon">
                        <svg width="28"
                             height="28"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                            <path d="M8 8h8"></path>
                            <path d="M8 12h8"></path>
                            <path d="M8 16h5"></path>
                        </svg>
                    </div>

                    <h3 class="kp-empty-title">
                        No salary structures found
                    </h3>

                    <p class="kp-empty-text">
                        @if(request()->hasAny([
                            'search',
                            'status',
                            'effective_from',
                            'effective_to'
                        ]))
                            No salary structures match your current filters.
                            Try changing your search criteria or clear the filters.
                        @else
                            You have not created any salary structures yet.
                            Create your first structure to begin configuring employee pay.
                        @endif
                    </p>

                    @if(request()->hasAny([
                        'search',
                        'status',
                        'effective_from',
                        'effective_to'
                    ]))
                        <a href="{{ route('salary-structures.index') }}"
                           class="kp-btn kp-btn-secondary">
                            Clear Filters
                        </a>
                    @else
                        <a href="{{ route('salary-structures.create') }}"
                           class="kp-btn kp-btn-primary">
                            <span class="kp-icon">
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M12 5v14"></path>
                                    <path d="M5 12h14"></path>
                                </svg>
                            </span>
                            Create Salary Structure
                        </a>
                    @endif

                </div>

            @endif

        </div>

    </div>

</x-app-layout>