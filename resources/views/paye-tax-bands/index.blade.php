<x-app-layout title="PAYE Tax Bands">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #1f6b83;
            --kp-border: #d7e3e7;
            --kp-border-soft: #e7eef1;
            --kp-text: #17313b;
            --kp-muted: #667b83;
            --kp-success: #16794c;
            --kp-success-soft: #eaf7f0;
            --kp-danger: #b42318;
            --kp-danger-soft: #fff0ee;
            --kp-white: #fff;
            --kp-shadow: 0 5px 18px rgba(13, 65, 84, .06);
        }

        .kp-paye-page,
        .kp-paye-page * {
            box-sizing: border-box;
        }

        /* Compact top spacing */
        .kp-paye-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 8px 18px 28px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 0 0 14px;
        }

        .kp-page-header-left {
            min-width: 0;
        }

        .kp-breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin: 0 0 5px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .kp-breadcrumbs a {
            color: var(--kp-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .kp-breadcrumbs a:hover {
            text-decoration: underline;
        }

        .kp-breadcrumb-separator {
            color: #9aaeb5;
        }

        .kp-eyebrow {
            margin: 0 0 3px;
            color: var(--kp-primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .kp-page-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .kp-page-description {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-header-action {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            gap: 8px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 8px 13px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s ease, transform .15s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            color: var(--kp-white);
            background: var(--kp-primary);
            box-shadow: 0 3px 10px rgba(13, 65, 84, .13);
        }

        .kp-btn-primary:hover {
            color: var(--kp-white);
            background: var(--kp-primary-dark);
        }

        .kp-btn-secondary {
            color: var(--kp-primary);
            background: var(--kp-white);
            border-color: var(--kp-border);
        }

        .kp-btn-secondary:hover {
            background: var(--kp-primary-soft);
        }

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .kp-summary-card {
            position: relative;
            min-width: 0;
            overflow: hidden;
            padding: 13px 15px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(13, 65, 84, .045);
        }

        .kp-summary-card::before {
            position: absolute;
            inset: 0 auto 0 0;
            width: 3px;
            background: var(--kp-primary);
            content: "";
        }

        .kp-summary-card.success::before {
            background: var(--kp-success);
        }

        .kp-summary-card.warning::before {
            background: #d59a00;
        }

        .kp-summary-card.accent::before {
            background: var(--kp-accent);
        }

        .kp-summary-label {
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .kp-summary-value {
            color: var(--kp-primary-dark);
            font-size: 23px;
            line-height: 1.2;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-summary-note {
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.35;
        }

        .kp-card {
            margin-bottom: 14px;
            overflow: hidden;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            box-shadow: var(--kp-shadow);
        }

        .kp-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: #fbfdfe;
            border-bottom: 1px solid var(--kp-border-soft);
        }

        .kp-section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .kp-section-icon {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 8px;
        }

        .kp-section-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .kp-section-subtitle {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .kp-effective-badge {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #cce8d8;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 10px 13px;
            color: #60757d;
            background: #f8fafb;
            border-bottom: 1px solid var(--kp-border);
            font-size: 12px;
            font-weight: 800;
            text-align: left;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 11px 13px;
            color: var(--kp-text);
            border-bottom: 1px solid var(--kp-border-soft);
            font-size: 14px;
            vertical-align: middle;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-table tbody tr:hover {
            background: #fbfdfe;
        }

        .kp-band-order {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 27px;
            height: 27px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 50%;
            font-size: 12px;
            font-weight: 800;
        }

        .kp-band-name {
            color: var(--kp-primary-dark);
            font-weight: 750;
        }

        .kp-rate {
            color: var(--kp-primary);
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-money {
            font-variant-numeric: tabular-nums;
            font-weight: 650;
        }

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-active {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border: 1px solid #cce8d8;
        }

        .kp-status-inactive {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border: 1px solid #f0d0cb;
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 5px;
            min-width: 220px;
        }

        .kp-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 31px;
            padding: 6px 8px;
            color: var(--kp-primary);
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
        }

        .kp-action-btn:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
        }

        .kp-action-btn-edit {
            color: #49606a;
        }

        .kp-action-btn-success {
            color: var(--kp-success);
            background: var(--kp-success-soft);
            border-color: #cce8d8;
        }

        .kp-action-btn-success:hover {
            background: #def2e7;
        }

        .kp-action-btn-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-soft);
            border-color: #f0d0cb;
        }

        .kp-action-btn-danger:hover {
            background: #ffe4e0;
        }

        .kp-action-form {
            display: inline;
            margin: 0;
        }

        .kp-filter-card {
            margin-bottom: 14px;
            padding: 13px;
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(13, 65, 84, .045);
        }

        .kp-filter-grid {
            display: grid;
            grid-template-columns: minmax(200px, 1.8fr) minmax(145px, 1fr) minmax(160px, 1fr) auto;
            gap: 10px;
            align-items: end;
        }

        .kp-field {
            min-width: 0;
        }

        .kp-field label {
            display: block;
            margin-bottom: 5px;
            color: #405a63;
            font-size: 12px;
            font-weight: 750;
        }

        .kp-input,
        .kp-select {
            width: 100%;
            height: 38px;
            padding: 7px 10px;
            color: var(--kp-text);
            background: var(--kp-white);
            border: 1px solid #cbd9de;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .kp-input:focus,
        .kp-select:focus {
            border-color: var(--kp-accent);
            box-shadow: 0 0 0 3px rgba(31, 107, 131, .10);
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .kp-empty {
            padding: 30px 18px;
            color: var(--kp-muted);
            text-align: center;
        }

        .kp-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            margin-bottom: 8px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 50%;
        }

        .kp-empty-title {
            margin-bottom: 4px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 800;
        }

        .kp-empty-text {
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-pagination {
            padding: 12px 15px;
            border-top: 1px solid var(--kp-border-soft);
        }

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
        }

        .kp-alert-success {
            color: #155b3b;
            background: var(--kp-success-soft);
            border: 1px solid #cce8d8;
        }

        .kp-alert-error {
            color: #8c2119;
            background: var(--kp-danger-soft);
            border: 1px solid #f0d0cb;
        }

        .kp-table-note {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        @media (min-width: 1600px) {
            .kp-paye-page {
                padding-right: 22px;
                padding-left: 22px;
            }
        }

        @media (max-width: 1100px) {
            .kp-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 760px) {
            .kp-paye-page {
                padding: 8px 11px 24px;
            }

            .kp-page-header {
                align-items: stretch;
                flex-direction: column;
                gap: 10px;
            }

            .kp-page-title {
                font-size: 23px;
            }

            .kp-header-action,
            .kp-header-action .kp-btn {
                width: 100%;
            }

            .kp-summary-grid,
            .kp-filter-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-actions {
                grid-column: auto;
                flex-wrap: wrap;
            }

            .kp-section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-effective-badge {
                align-self: flex-start;
                white-space: normal;
            }

            .kp-table th,
            .kp-table td {
                padding: 10px;
            }

            .kp-actions {
                justify-content: flex-start;
                min-width: 0;
            }
        }
    </style>

    <div class="kp-paye-page">

        {{-- Page Header --}}
        <header class="kp-page-header">
            <div class="kp-page-header-left">
                <nav class="kp-breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>Statutory Deductions</span>
                    <span class="kp-breadcrumb-separator">/</span>
                    <span>PAYE Tax Bands</span>
                </nav>

                <div class="kp-eyebrow">Statutory Deductions</div>

                <h1 class="kp-page-title">PAYE Tax Bands</h1>

                <p class="kp-page-description">
                    Manage Kenya PAYE tax bands, rates and effective dates used during payroll processing.
                </p>
            </div>

            <div class="kp-header-action">
                <a href="{{ route('paye-tax-bands.create') }}" class="kp-btn kp-btn-primary">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Add PAYE Tax Band
                </a>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="kp-alert kp-alert-success" role="status">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="kp-alert kp-alert-error" role="alert">
                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                <div>
                    <strong>Please review the following:</strong>
                    <ul style="margin: 5px 0 0 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Summary Cards --}}
        <section class="kp-summary-grid" aria-label="PAYE summary">
            <div class="kp-summary-card success">
                <div class="kp-summary-label">Current Bands</div>
                <div class="kp-summary-value">{{ $currentBands->count() }}</div>
                <div class="kp-summary-note">Bands in the current configuration</div>
            </div>

            <div class="kp-summary-card">
                <div class="kp-summary-label">Highest Rate</div>
                <div class="kp-summary-value">
                    @if ($currentBands->isNotEmpty())
                        {{ number_format((float) $currentBands->max('tax_rate'), 2) }}%
                    @else
                        —
                    @endif
                </div>
                <div class="kp-summary-note">Highest current marginal tax rate</div>
            </div>

            <div class="kp-summary-card accent">
                <div class="kp-summary-label">Effective Versions</div>
                <div class="kp-summary-value">{{ $versionCount }}</div>
                <div class="kp-summary-note">Historical PAYE configurations</div>
            </div>

            <div class="kp-summary-card warning">
                <div class="kp-summary-label">Configuration Status</div>
                <div class="kp-summary-value">
                    {{ $currentBands->isNotEmpty() ? 'Active' : 'Not Set' }}
                </div>
                <div class="kp-summary-note">Current bands available to payroll</div>
            </div>
        </section>

        {{-- Current PAYE Bands --}}
        <section class="kp-card">
            <div class="kp-section-header">
                <div class="kp-section-heading">
                    <div class="kp-section-icon">
                        <i class="fa-solid fa-percent" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h2 class="kp-section-title">Current PAYE Tax Bands</h2>
                        <p class="kp-section-subtitle">
                            Tax bands displayed by the current configuration.
                        </p>
                    </div>
                </div>

                @if ($currentBands->isNotEmpty())
                    <div class="kp-effective-badge">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        Effective
                        {{ $currentBands->first()->effective_from
                            ? \Illuminate\Support\Carbon::parse($currentBands->first()->effective_from)->format('d M Y')
                            : 'date not set' }}
                    </div>
                @endif
            </div>

            @if ($currentBands->isNotEmpty())
                <div class="kp-table-wrap">
                    <table class="kp-table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Tax Band</th>
                                <th>Taxable Income Range</th>
                                <th>Rate</th>
                                <th>Effective From</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($currentBands as $band)
                                <tr>
                                    <td>
                                        <span class="kp-band-order">{{ $band->sort_order }}</span>
                                    </td>
                                    <td>
                                        <div class="kp-band-name">{{ $band->name }}</div>
                                    </td>
                                    <td>
                                        <span class="kp-money">{{ $band->formatted_range }}</span>
                                    </td>
                                    <td>
                                        <span class="kp-rate">{{ $band->formatted_rate }}</span>
                                    </td>
                                    <td>
                                        {{ $band->effective_from
                                            ? \Illuminate\Support\Carbon::parse($band->effective_from)->format('d M Y')
                                            : '—' }}
                                    </td>
                                    <td>
                                        @if ($band->is_active)
                                            <span class="kp-status kp-status-active">
                                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                Active
                                            </span>
                                        @else
                                            <span class="kp-status kp-status-inactive">
                                                <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="kp-actions">
                                            <a href="{{ route('paye-tax-bands.show', $band) }}"
                                               class="kp-action-btn" aria-label="View {{ $band->name }}">
                                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                                View
                                            </a>

                                            <a href="{{ route('paye-tax-bands.edit', $band) }}"
                                               class="kp-action-btn kp-action-btn-edit"
                                               aria-label="Edit {{ $band->name }}">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                                Edit
                                            </a>

                                            @if ($band->is_active)
                                                <form method="POST"
                                                      action="{{ route('paye-tax-bands.deactivate', $band) }}"
                                                      class="kp-action-form"
                                                      onsubmit="return confirm('Deactivate this PAYE tax band?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="kp-action-btn kp-action-btn-danger">
                                                        <i class="fa-solid fa-toggle-off" aria-hidden="true"></i>
                                                        Deactivate
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('paye-tax-bands.activate', $band) }}"
                                                      class="kp-action-form"
                                                      onsubmit="return confirm('Activate this PAYE tax band?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="kp-action-btn kp-action-btn-success">
                                                        <i class="fa-solid fa-toggle-on" aria-hidden="true"></i>
                                                        Activate
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="kp-empty">
                    <div class="kp-empty-icon">
                        <i class="fa-solid fa-percent" aria-hidden="true"></i>
                    </div>
                    <div class="kp-empty-title">No current PAYE tax bands found</div>
                    <div class="kp-empty-text">
                        Add or activate a tax-band configuration to make PAYE rates available to payroll.
                    </div>
                </div>
            @endif
        </section>

        {{-- Filters --}}
        <section class="kp-filter-card">
            <form method="GET" action="{{ route('paye-tax-bands.index') }}">
                <div class="kp-filter-grid">
                    <div class="kp-field">
                        <label for="search">Search</label>
                        <input type="text"
                               id="search"
                               name="search"
                               class="kp-input"
                               value="{{ request('search') }}"
                               placeholder="Search band name or rate...">
                    </div>

                    <div class="kp-field">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="kp-select">
                            <option value="">All statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div class="kp-field">
                        <label for="effective_date">Effective On</label>
                        <input type="date"
                               id="effective_date"
                               name="effective_date"
                               class="kp-input"
                               value="{{ request('effective_date') }}">
                    </div>

                    <div class="kp-filter-actions">
                        <button type="submit" class="kp-btn kp-btn-primary">
                            <i class="fa-solid fa-filter" aria-hidden="true"></i>
                            Filter
                        </button>
                        <a href="{{ route('paye-tax-bands.index') }}" class="kp-btn kp-btn-secondary">
                            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </section>

        {{-- PAYE History --}}
        <section class="kp-card">
            <div class="kp-section-header">
                <div class="kp-section-heading">
                    <div class="kp-section-icon">
                        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h2 class="kp-section-title">PAYE Tax Band History</h2>
                        <p class="kp-section-subtitle">
                            Historical and current statutory tax-band records matching your filters.
                        </p>
                    </div>
                </div>
            </div>

            @if ($taxBands->count())
                <div class="kp-table-wrap">
                    <table class="kp-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Tax Band</th>
                                <th>Income Range</th>
                                <th>Rate</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($taxBands as $band)
                                <tr>
                                    <td>
                                        <span class="kp-band-order">{{ $band->sort_order }}</span>
                                    </td>
                                    <td>
                                        <div class="kp-band-name">{{ $band->name }}</div>
                                    </td>
                                    <td>
                                        <span class="kp-money">{{ $band->formatted_range }}</span>
                                    </td>
                                    <td>
                                        <span class="kp-rate">{{ $band->formatted_rate }}</span>
                                    </td>
                                    <td>
                                        {{ $band->effective_from
                                            ? \Illuminate\Support\Carbon::parse($band->effective_from)->format('d M Y')
                                            : '—' }}
                                    </td>
                                    <td>
                                        @if ($band->effective_to)
                                            {{ \Illuminate\Support\Carbon::parse($band->effective_to)->format('d M Y') }}
                                        @else
                                            <span class="kp-table-note">
                                                <i class="fa-solid fa-infinity" aria-hidden="true"></i>
                                                Open-ended
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($band->is_active)
                                            <span class="kp-status kp-status-active">
                                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                Active
                                            </span>
                                        @else
                                            <span class="kp-status kp-status-inactive">
                                                <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="kp-actions">
                                            <a href="{{ route('paye-tax-bands.show', $band) }}"
                                               class="kp-action-btn" aria-label="View {{ $band->name }}">
                                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                                View
                                            </a>

                                            <a href="{{ route('paye-tax-bands.edit', $band) }}"
                                               class="kp-action-btn kp-action-btn-edit"
                                               aria-label="Edit {{ $band->name }}">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                                Edit
                                            </a>

                                            @if ($band->is_active)
                                                <form method="POST"
                                                      action="{{ route('paye-tax-bands.deactivate', $band) }}"
                                                      class="kp-action-form"
                                                      onsubmit="return confirm('Deactivate this PAYE tax band?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="kp-action-btn kp-action-btn-danger">
                                                        <i class="fa-solid fa-toggle-off" aria-hidden="true"></i>
                                                        Deactivate
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('paye-tax-bands.activate', $band) }}"
                                                      class="kp-action-form"
                                                      onsubmit="return confirm('Activate this PAYE tax band?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="kp-action-btn kp-action-btn-success">
                                                        <i class="fa-solid fa-toggle-on" aria-hidden="true"></i>
                                                        Activate
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($taxBands->hasPages())
                    <div class="kp-pagination">
                        {{ $taxBands->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="kp-empty">
                    <div class="kp-empty-icon">
                        <i class="fa-solid fa-database" aria-hidden="true"></i>
                    </div>
                    <div class="kp-empty-title">No PAYE tax bands found</div>
                    <div class="kp-empty-text">
                        No PAYE tax-band records match the current filters.
                    </div>
                </div>
            @endif
        </section>

    </div>

</x-app-layout>