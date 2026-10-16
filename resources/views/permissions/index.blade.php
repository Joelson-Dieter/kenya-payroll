<x-app-layout title="Permissions" pageTitle="Permissions">

    <div class="kp-permissions-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div class="kp-heading">
                <div class="kp-eyebrow">ADMINISTRATION / ACCESS CONTROL</div>
                <h1>Permissions</h1>
                <p>
                    Review system permissions, the modules they belong to,
                    and the roles associated with each permission.
                </p>
            </div>

            <div class="kp-header-actions">
                @if (Route::has('roles.index'))
                    <a href="{{ route('roles.index') }}" class="kp-btn kp-btn-light">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M19 8v6M22 11h-6"/>
                        </svg>
                        View Roles
                    </a>
                @endif
            </div>
        </div>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="kp-alert kp-alert-success" role="status">
                <span class="kp-alert-icon">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="kp-alert kp-alert-danger" role="alert">
                <span class="kp-alert-icon">!</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        <div class="kp-stats-grid">
            <div class="kp-stat-card kp-stat-total">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M8 6h13M8 12h13M8 18h13"/>
                        <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <span class="kp-stat-label">Total Permissions</span>
                    <strong>{{ number_format($totalPermissions) }}</strong>
                    <span class="kp-stat-note">Registered in the system</span>
                </div>
            </div>

            <div class="kp-stat-card kp-stat-active">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m5 12 4 4L19 6"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <span class="kp-stat-label">Active Permissions</span>
                    <strong>{{ number_format($activePermissions) }}</strong>
                    <span class="kp-stat-note">Currently marked active</span>
                </div>
            </div>

            <div class="kp-stat-card kp-stat-modules">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                </div>
                <div class="kp-stat-content">
                    <span class="kp-stat-label">Permission Modules</span>
                    <strong>{{ number_format($modulesCount) }}</strong>
                    <span class="kp-stat-note">Distinct configured modules</span>
                </div>
            </div>
        </div>

        {{-- FILTERS --}}
        <section class="kp-panel">
            <div class="kp-panel-heading">
                <div>
                    <h2>Find Permissions</h2>
                    <p>Search by name, permission slug, or module.</p>
                </div>
                <span class="kp-panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>
                </span>
            </div>

            <form method="GET" action="{{ route('permissions.index') }}" class="kp-filter-form">
                <div class="kp-field kp-search-field">
                    <label for="permission-search">Search</label>
                    <input
                        id="permission-search"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Name, slug, or module..."
                    >
                </div>

                <div class="kp-field">
                    <label for="permission-module">Module</label>
                    <select id="permission-module" name="module">
                        <option value="">All modules</option>
                        @foreach ($modules as $module)
                            <option
                                value="{{ $module }}"
                                @selected(request('module') === $module)
                            >
                                {{ \Illuminate\Support\Str::headline($module) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="kp-field">
                    <label for="permission-status">Status</label>
                    <select id="permission-status" name="status">
                        <option value="">All statuses</option>
                        <option value="active" @selected(request('status') === 'active')>
                            Active
                        </option>
                        <option value="inactive" @selected(request('status') === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="kp-filter-actions">
                    <button type="submit" class="kp-btn kp-btn-primary">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>
                        Apply Filters
                    </button>

                    <a href="{{ route('permissions.index') }}" class="kp-btn kp-btn-light">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        {{-- PERMISSIONS TABLE --}}
        <section class="kp-panel kp-table-panel">
            <div class="kp-panel-heading kp-table-heading">
                <div>
                    <h2>Permission Directory</h2>
                    <p>
                        Showing {{ $permissions->firstItem() ?? 0 }}
                        to {{ $permissions->lastItem() ?? 0 }}
                        of {{ number_format($permissions->total()) }} matching permissions.
                    </p>
                </div>

                <span class="kp-results-count">
                    {{ number_format($permissions->total()) }} results
                </span>
            </div>

            <div class="kp-table-wrap">
                <table class="kp-table">
                    <thead>
                        <tr>
                            <th scope="col">Permission</th>
                            <th scope="col">Module</th>
                            <th scope="col">Action</th>
                            <th scope="col">Type</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="kp-action-column">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($permissions as $permission)
                            <tr>
                                <td>
                                    <div class="kp-permission-name">
                                        <span class="kp-permission-mark" aria-hidden="true">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 3 20 7v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"/>
                                                <path d="m9 12 2 2 4-4"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="kp-primary-text">
                                                {{ $permission->name }}
                                            </span>
                                            <span class="kp-secondary-text">
                                                {{ $permission->slug }}
                                            </span>
                                            @if ($permission->description)
                                                <span class="kp-description">
                                                    {{ $permission->description }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="kp-module-badge">
                                        {{ $permission->module
                                            ? \Illuminate\Support\Str::headline($permission->module)
                                            : 'Unassigned' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="kp-action-text">
                                        {{ $permission->action
                                            ? \Illuminate\Support\Str::headline($permission->action)
                                            : '—' }}
                                    </span>
                                </td>

                                <td>
                                    @if ($permission->is_system)
                                        <span class="kp-badge kp-badge-system">System</span>
                                    @else
                                        <span class="kp-badge kp-badge-standard">Standard</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($permission->is_active)
                                        <span class="kp-badge kp-badge-active">
                                            <span class="kp-status-dot"></span> Active
                                        </span>
                                    @else
                                        <span class="kp-badge kp-badge-inactive">
                                            <span class="kp-status-dot"></span> Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="kp-action-column">
                                    @if (Route::has('permissions.show'))
                                        <a
                                            href="{{ route('permissions.show', $permission) }}"
                                            class="kp-view-link"
                                            aria-label="View details for {{ $permission->name }}"
                                        >
                                            View
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M5 12h14M13 6l6 6-6 6"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="kp-muted">Unavailable</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="kp-empty-state">
                                        <span class="kp-empty-icon">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <circle cx="11" cy="11" r="7"/>
                                                <path d="m20 20-4-4"/>
                                            </svg>
                                        </span>
                                        <strong>No permissions found</strong>
                                        <p>
                                            Try changing your search terms or filters.
                                        </p>
                                        @if (request()->hasAny(['search', 'module', 'status']))
                                            <a href="{{ route('permissions.index') }}" class="kp-btn kp-btn-light">
                                                Clear Filters
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($permissions->hasPages())
                <div class="kp-pagination">
                    <div class="kp-pagination-summary">
                        Page {{ $permissions->currentPage() }}
                        of {{ $permissions->lastPage() }}
                    </div>
                    <div class="kp-pagination-links">
                        {{ $permissions->links() }}
                    </div>
                </div>
            @endif
        </section>

        <div class="kp-information-note">
            <span class="kp-note-icon" aria-hidden="true">i</span>
            <p>
                <strong>Access-control information:</strong>
                This page displays permission records. Changes to role assignments
                should be made through the existing role-management workflow.
            </p>
        </div>
    </div>

    <style>
        .kp-permissions-page {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 0 24px;
            color: #24353b;
            font-size: 16px;
        }

        .kp-permissions-page *,
        .kp-permissions-page *::before,
        .kp-permissions-page *::after {
            box-sizing: border-box;
        }

        .kp-permissions-page svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .kp-heading {
            min-width: 0;
        }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: #547580;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .kp-heading h1 {
            margin: 0;
            color: #0d4154;
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
        }

        .kp-heading p {
            margin: 7px 0 0;
            max-width: 760px;
            color: #687b82;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-header-actions,
        .kp-filter-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
            text-decoration: none;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease, transform .18s ease;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            background: #0d4154;
            color: #fff;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .14);
        }

        .kp-btn-primary:hover {
            background: #083544;
            color: #fff;
        }

        .kp-btn-light {
            background: #fff;
            color: #294b57;
            border-color: #d8e3e7;
        }

        .kp-btn-light:hover {
            background: #f0f6f8;
            border-color: #b8cbd2;
        }

        .kp-alert {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid;
            border-radius: 10px;
            font-size: 16px;
        }

        .kp-alert-success {
            color: #17633f;
            background: #effaf4;
            border-color: #c8ead7;
        }

        .kp-alert-danger {
            color: #9a3030;
            background: #fff2f2;
            border-color: #f1d0d0;
        }

        .kp-alert-icon {
            display: grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .8);
            font-weight: 800;
        }

        .kp-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .kp-stat-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
            padding: 19px;
            overflow: hidden;
            border: 1px solid #e0e8eb;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 5px 16px rgba(23, 54, 65, .045);
        }

        .kp-stat-card::after {
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            border-radius: 0 0 0 80px;
            content: "";
            opacity: .65;
            pointer-events: none;
        }

        .kp-stat-total {
            background: linear-gradient(135deg, #fff 55%, #edf5f8);
        }

        .kp-stat-total::after {
            background: #e3f0f4;
        }

        .kp-stat-active {
            background: linear-gradient(135deg, #fff 55%, #eff9f3);
        }

        .kp-stat-active::after {
            background: #e2f4e9;
        }

        .kp-stat-modules {
            background: linear-gradient(135deg, #fff 55%, #f4f0fc);
        }

        .kp-stat-modules::after {
            background: #ebe3f8;
        }

        .kp-stat-icon {
            z-index: 1;
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #e5f0f4;
            color: #0d5268;
        }

        .kp-stat-active .kp-stat-icon {
            background: #e0f4e8;
            color: #21804e;
        }

        .kp-stat-modules .kp-stat-icon {
            background: #eee7fa;
            color: #7050a3;
        }

        .kp-stat-icon svg {
            width: 24px;
            height: 24px;
        }

        .kp-stat-content {
            z-index: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .kp-stat-label {
            color: #64767d;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-stat-content strong {
            margin: 3px 0;
            color: #173e4c;
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
        }

        .kp-stat-note {
            color: #7b8b90;
            font-size: 13px;
        }

        .kp-panel {
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid #dfe7ea;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(23, 54, 65, .04);
        }

        .kp-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 18px 20px;
            border-bottom: 1px solid #edf1f3;
            background: linear-gradient(110deg, #fff, #f8fbfc);
        }

        .kp-panel-heading h2 {
            margin: 0;
            color: #173f4d;
            font-size: 18px;
            font-weight: 800;
        }

        .kp-panel-heading p {
            margin: 4px 0 0;
            color: #74848a;
            font-size: 14px;
        }

        .kp-panel-icon {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #eaf3f6;
            color: #0d5268;
        }

        .kp-filter-form {
            display: grid;
            grid-template-columns: minmax(220px, 1.6fr) minmax(170px, 1fr) minmax(150px, .8fr) auto;
            align-items: end;
            gap: 14px;
            padding: 20px;
        }

        .kp-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
            min-width: 0;
        }

        .kp-field label {
            color: #334d56;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-field input,
        .kp-field select {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #d3dfe3;
            border-radius: 8px;
            outline: none;
            background: #fff;
            color: #273f48;
            font-family: inherit;
            font-size: 16px;
        }

        .kp-field input::placeholder {
            color: #9aa8ad;
        }

        .kp-field input:focus,
        .kp-field select:focus {
            border-color: #438092;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-filter-actions {
            padding-bottom: 1px;
        }

        .kp-results-count {
            flex-shrink: 0;
            padding: 6px 10px;
            border: 1px solid #dce9ed;
            border-radius: 20px;
            background: #edf5f7;
            color: #245667;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 15px;
            text-align: left;
        }

        .kp-table thead th {
            padding: 13px 15px;
            border-bottom: 1px solid #dfe8eb;
            background: #f4f8f9;
            color: #51666e;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .45px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-table tbody td {
            padding: 15px;
            border-bottom: 1px solid #edf1f3;
            vertical-align: middle;
        }

        .kp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-table tbody tr {
            transition: background .15s ease;
        }

        .kp-table tbody tr:hover {
            background: #f8fbfc;
        }

        .kp-permission-name {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-width: 230px;
        }

        .kp-permission-mark {
            display: grid;
            place-items: center;
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border: 1px solid #dce9ed;
            border-radius: 9px;
            background: #edf5f7;
            color: #0d5268;
        }

        .kp-permission-mark svg {
            width: 20px;
            height: 20px;
        }

        .kp-permission-name > div {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .kp-primary-text {
            color: #243f49;
            font-size: 15px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-secondary-text {
            color: #6b838b;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .kp-description {
            max-width: 340px;
            margin-top: 3px;
            color: #7c898e;
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-module-badge {
            display: inline-block;
            padding: 5px 9px;
            border: 1px solid #dce8ec;
            border-radius: 6px;
            background: #f1f6f8;
            color: #365c68;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .kp-action-text {
            color: #526870;
            font-size: 14px;
        }

        .kp-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border: 1px solid transparent;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-badge-system {
            border-color: #e3d9f5;
            background: #f4effc;
            color: #684a99;
        }

        .kp-badge-standard {
            border-color: #dce5e8;
            background: #f4f7f8;
            color: #5d7077;
        }

        .kp-badge-active {
            border-color: #cdebd8;
            background: #effaf3;
            color: #217547;
        }

        .kp-badge-inactive {
            border-color: #f0d8d8;
            background: #fff3f3;
            color: #a13e3e;
        }

        .kp-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-action-column {
            text-align: right;
            white-space: nowrap;
        }

        .kp-view-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 10px;
            border: 1px solid #d7e5e9;
            border-radius: 7px;
            background: #fff;
            color: #0d5268;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
        }

        .kp-view-link:hover {
            border-color: #9cbcc6;
            background: #edf5f7;
        }

        .kp-view-link svg {
            width: 16px;
            height: 16px;
        }

        .kp-muted {
            color: #9aa6aa;
            font-size: 13px;
        }

        .kp-empty-state {
            display: flex;
            align-items: center;
            flex-direction: column;
            gap: 8px;
            padding: 42px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: grid;
            place-items: center;
            width: 52px;
            height: 52px;
            margin-bottom: 4px;
            border-radius: 14px;
            background: #edf4f6;
            color: #47717e;
        }

        .kp-empty-icon svg {
            width: 26px;
            height: 26px;
        }

        .kp-empty-state strong {
            color: #244652;
            font-size: 17px;
        }

        .kp-empty-state p {
            margin: 0 0 8px;
            color: #78888e;
            font-size: 15px;
        }

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 15px 20px;
            border-top: 1px solid #e8eef0;
            background: #fbfcfd;
        }

        .kp-pagination-summary {
            color: #6d7e84;
            font-size: 14px;
        }

        .kp-pagination-links nav {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .kp-information-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 16px;
            border: 1px solid #dbe8ed;
            border-radius: 10px;
            background: #f0f7fa;
            color: #45636e;
        }

        .kp-note-icon {
            display: grid;
            place-items: center;
            width: 24px;
            height: 24px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dcecf2;
            color: #0d5268;
            font-size: 14px;
            font-weight: 800;
        }

        .kp-information-note p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
        }

        @media (max-width: 1100px) {
            .kp-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-actions {
                align-self: end;
            }
        }

        @media (max-width: 760px) {
            .kp-permissions-page {
                padding-bottom: 16px;
            }

            .kp-heading h1 {
                font-size: 25px;
            }

            .kp-stats-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .kp-stat-card {
                padding: 15px;
            }

            .kp-filter-form {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .kp-filter-actions {
                align-items: stretch;
            }

            .kp-filter-actions .kp-btn {
                flex: 1;
            }

            .kp-panel-heading {
                padding: 15px;
            }

            .kp-table-heading {
                align-items: flex-start;
            }

            .kp-pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions,
            .kp-header-actions .kp-btn {
                width: 100%;
            }

            .kp-results-count {
                display: none;
            }
        }
    </style>

</x-app-layout>
