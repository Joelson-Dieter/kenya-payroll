<x-app-layout title="Roles" pageTitle="Roles">

    <div class="kp-roles-page">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="header-content">

                <div class="eyebrow">
                    ADMINISTRATION / USERS & ROLES
                </div>

                <h1>Roles</h1>

                <p>
                    Define role-based access for payroll administrators,
                    HR teams, finance users and other system users.
                </p>

            </div>

            <div class="header-actions">

                @if (Route::has('permissions.index'))
                    <a
                        href="{{ route('permissions.index') }}"
                        class="btn btn-light"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 6h16"></path>
                            <path d="M4 12h16"></path>
                            <path d="M4 18h16"></path>
                        </svg>

                        Permissions
                    </a>
                @endif

                @if (Route::has('roles.create'))
                    <a
                        href="{{ route('roles.create') }}"
                        class="btn btn-primary"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>

                        Add Role
                    </a>
                @endif

            </div>

        </div>


        {{-- ================================================================
            FLASH MESSAGES
        ================================================================= --}}
        @if (session('success'))
            <div class="alert alert-success">

                <div class="alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12l4 4L19 6"></path>
                    </svg>
                </div>

                <div>
                    {{ session('success') }}
                </div>

            </div>
        @endif


        @if (session('error'))
            <div class="alert alert-danger">

                <div class="alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>

                <div>
                    {{ session('error') }}
                </div>

            </div>
        @endif


        {{-- ================================================================
            SUMMARY CARDS
        ================================================================= --}}
        <div class="stats-grid">

            {{-- Total --}}
            <div class="stat-card">

                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M19 8v6"></path>
                        <path d="M22 11h-6"></path>
                    </svg>
                </div>

                <div class="stat-content">

                    <span class="stat-label">
                        Total Roles
                    </span>

                    <strong>
                        {{ number_format($totalRoles ?? $roles->total()) }}
                    </strong>

                    <span class="stat-note">
                        Configured in the system
                    </span>

                </div>

            </div>


            {{-- Active --}}
            <div class="stat-card">

                <div class="stat-icon success">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12l4 4L19 6"></path>
                        <circle cx="12" cy="12" r="9"></circle>
                    </svg>
                </div>

                <div class="stat-content">

                    <span class="stat-label">
                        Active Roles
                    </span>

                    <strong>
                        {{ number_format($activeRoles ?? 0) }}
                    </strong>

                    <span class="stat-note">
                        Available for assignment
                    </span>

                </div>

            </div>


            {{-- System --}}
            <div class="stat-card">

                <div class="stat-icon system">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                    </svg>
                </div>

                <div class="stat-content">

                    <span class="stat-label">
                        System Roles
                    </span>

                    <strong>
                        {{ number_format($systemRoles ?? 0) }}
                    </strong>

                    <span class="stat-note">
                        Protected system roles
                    </span>

                </div>

            </div>


            {{-- Custom --}}
            <div class="stat-card">

                <div class="stat-icon custom">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                    </svg>
                </div>

                <div class="stat-content">

                    <span class="stat-label">
                        Custom Roles
                    </span>

                    <strong>
                        {{ number_format($customRoles ?? 0) }}
                    </strong>

                    <span class="stat-note">
                        Company-specific access
                    </span>

                </div>

            </div>

        </div>


        {{-- ================================================================
            ROLE MANAGEMENT INFORMATION
        ================================================================= --}}
        <div class="info-grid">

            <div class="info-card">

                <div class="info-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>

                <div>
                    <strong>Role-Based Security</strong>

                    <p>
                        Roles determine what users can view, create,
                        process, approve and manage throughout the payroll
                        system.
                    </p>
                </div>

            </div>


            <div class="info-card">

                <div class="info-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16"></path>
                        <path d="M4 12h16"></path>
                        <path d="M4 18h16"></path>
                    </svg>
                </div>

                <div>
                    <strong>Permissions</strong>

                    <p>
                        Each role can contain multiple permissions grouped
                        by payroll, HR, statutory, reporting and
                        administration modules.
                    </p>
                </div>

            </div>

        </div>


        {{-- ================================================================
            ROLE DIRECTORY
        ================================================================= --}}
        <section class="directory-panel">

            <div class="directory-header">

                <div>

                    <div class="section-eyebrow">
                        ACCESS CONTROL
                    </div>

                    <h2>Role Directory</h2>

                    <p>
                        Review system roles, assigned users and effective
                        permissions.
                    </p>

                </div>

                <div class="directory-count">
                    {{ number_format($roles->total()) }}
                    {{ $roles->total() === 1 ? 'role' : 'roles' }}
                </div>

            </div>


            {{-- ============================================================
                FILTERS
            ============================================================= --}}
            <form
                method="GET"
                action="{{ route('roles.index') }}"
                class="filter-bar"
            >

                <div class="filter-field search-field">

                    <label for="search">
                        Search
                    </label>

                    <div class="input-with-icon">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>

                        <input
                            id="search"
                            name="search"
                            type="search"
                            value="{{ request('search') }}"
                            placeholder="Search roles..."
                        >

                    </div>

                </div>


                <div class="filter-field">

                    <label for="status">
                        Status
                    </label>

                    <select id="status" name="status">

                        <option value="">
                            All statuses
                        </option>

                        <option
                            value="active"
                            @selected(request('status') === 'active')
                        >
                            Active
                        </option>

                        <option
                            value="inactive"
                            @selected(request('status') === 'inactive')
                        >
                            Inactive
                        </option>

                    </select>

                </div>


                <div class="filter-field">

                    <label for="type">
                        Role Type
                    </label>

                    <select id="type" name="type">

                        <option value="">
                            All types
                        </option>

                        <option
                            value="system"
                            @selected(request('type') === 'system')
                        >
                            System
                        </option>

                        <option
                            value="custom"
                            @selected(request('type') === 'custom')
                        >
                            Custom
                        </option>

                    </select>

                </div>


                <div class="filter-actions">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>

                        Apply
                    </button>

                    @if (request()->hasAny(['search', 'status', 'type']))
                        <a
                            href="{{ route('roles.index') }}"
                            class="btn btn-light"
                        >
                            Clear
                        </a>
                    @endif

                </div>

            </form>


            {{-- ============================================================
                TABLE
            ============================================================= --}}
            <div class="table-wrap">

                <table class="roles-table">

                    <thead>

                        <tr>

                            <th>Role</th>

                            <th>Type</th>

                            <th>Users</th>

                            <th>Permissions</th>

                            <th>Status</th>

                            <th class="actions-column">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($roles as $role)

                            <tr>

                                {{-- ROLE --}}
                                <td>

                                    <div class="role-cell">

                                        <div class="role-avatar">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                            </svg>
                                        </div>

                                        <div class="role-details">

                                            <a
                                                href="{{ route('roles.show', $role) }}"
                                                class="role-name"
                                            >
                                                {{ $role->name }}
                                            </a>

                                            @if (!empty($role->slug))
                                                <span class="role-slug">
                                                    {{ $role->slug }}
                                                </span>
                                            @endif

                                            @if (!empty($role->description))
                                                <span class="role-description">
                                                    {{ \Illuminate\Support\Str::limit($role->description, 90) }}
                                                </span>
                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- TYPE --}}
                                <td>

                                    @if ($role->is_system ?? false)

                                        <span class="type-badge system">
                                            <span class="badge-dot"></span>
                                            System
                                        </span>

                                    @else

                                        <span class="type-badge custom">
                                            <span class="badge-dot"></span>
                                            Custom
                                        </span>

                                    @endif

                                </td>


                                {{-- USERS --}}
                                <td>

                                    <div class="metric-cell">

                                        <strong>
                                            {{ number_format($role->users_count ?? 0) }}
                                        </strong>

                                        <span>
                                            {{ ($role->users_count ?? 0) === 1 ? 'user' : 'users' }}
                                        </span>

                                    </div>

                                </td>


                                {{-- PERMISSIONS --}}
                                <td>

                                    <div class="metric-cell">

                                        <strong>
                                            {{ number_format($role->permissions_count ?? 0) }}
                                        </strong>

                                        <span>
                                            {{ ($role->permissions_count ?? 0) === 1 ? 'permission' : 'permissions' }}
                                        </span>

                                    </div>

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if ($role->is_active ?? false)

                                        <span class="status-badge active">
                                            <span class="status-dot"></span>
                                            Active
                                        </span>

                                    @else

                                        <span class="status-badge inactive">
                                            <span class="status-dot"></span>
                                            Inactive
                                        </span>

                                    @endif

                                </td>


                                {{-- ACTIONS --}}
                                <td>

                                    <div class="row-actions">

                                        @if (Route::has('roles.show'))
                                            <a
                                                href="{{ route('roles.show', $role) }}"
                                                class="action-button"
                                                title="View role"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </a>
                                        @endif


                                        @if (Route::has('roles.edit'))
                                            <a
                                                href="{{ route('roles.edit', $role) }}"
                                                class="action-button"
                                                title="Edit role"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M12 20h9"></path>
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                                </svg>
                                            </a>
                                        @endif


                                        @if (
                                            !($role->is_system ?? false)
                                            && Route::has('roles.destroy')
                                        )

                                            <form
                                                method="POST"
                                                action="{{ route('roles.destroy', $role) }}"
                                                onsubmit="return confirm('Delete this role? This action cannot be undone.')"
                                                class="inline-form"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="action-button danger"
                                                    title="Delete role"
                                                >
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M3 6h18"></path>
                                                        <path d="M8 6V4h8v2"></path>
                                                        <path d="M19 6l-1 15H6L5 6"></path>
                                                        <path d="M10 11v6"></path>
                                                        <path d="M14 11v6"></path>
                                                    </svg>
                                                </button>

                                            </form>

                                        @endif


                                        @if (
                                            $role->is_system ?? false
                                        )
                                            <span
                                                class="protected-label"
                                                title="System roles are protected"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <rect x="5" y="10" width="14" height="10" rx="2"></rect>
                                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                                </svg>
                                            </span>
                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="empty-table"
                                >

                                    <div class="empty-state">

                                        <div class="empty-icon">

                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                            </svg>

                                        </div>

                                        <h3>No roles found</h3>

                                        <p>
                                            No roles match the current
                                            search or filter criteria.
                                        </p>

                                        <div class="empty-actions">

                                            @if (request()->hasAny(['search', 'status', 'type']))
                                                <a
                                                    href="{{ route('roles.index') }}"
                                                    class="btn btn-light"
                                                >
                                                    Clear Filters
                                                </a>
                                            @endif

                                            @if (Route::has('roles.create'))
                                                <a
                                                    href="{{ route('roles.create') }}"
                                                    class="btn btn-primary"
                                                >
                                                    Create Role
                                                </a>
                                            @endif

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- ============================================================
                PAGINATION
            ============================================================= --}}
            @if ($roles->hasPages())

                <div class="pagination-area">

                    <div class="pagination-summary">

                        Showing
                        <strong>{{ $roles->firstItem() }}</strong>
                        to
                        <strong>{{ $roles->lastItem() }}</strong>
                        of
                        <strong>{{ $roles->total() }}</strong>
                        roles

                    </div>

                    <div class="pagination-links">
                        {{ $roles->onEachSide(1)->links() }}
                    </div>

                </div>

            @endif

        </section>


        {{-- ================================================================
            SECURITY NOTE
        ================================================================= --}}
        <section class="security-note">

            <div class="security-note-icon">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                    <path d="M12 8v4"></path>
                    <path d="M12 16h.01"></path>
                </svg>

            </div>

            <div>

                <strong>Payroll Security</strong>

                <p>
                    Keep sensitive payroll responsibilities separated.
                    Users who prepare payroll should not automatically
                    receive approval or statutory posting permissions unless
                    their role requires them.
                </p>

            </div>

        </section>

    </div>


    {{-- ====================================================================
        STYLES
    ===================================================================== --}}
    <style>

        .kp-roles-page {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dbe5e9;
            --kp-text: #17313b;
            --kp-muted: #6c7f87;
            --kp-success: #18794e;
            --kp-success-bg: #ecfdf3;
            --kp-warning: #9a6700;
            --kp-warning-bg: #fff8e6;
            --kp-danger: #b42318;
            --kp-danger-bg: #fff1f0;

            width: 100%;
            max-width: none;
            padding: 8px 10px 40px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-roles-page *,
        .kp-roles-page *::before,
        .kp-roles-page *::after {
            box-sizing: border-box;
        }

        /* ================================================================
           HEADER
        ================================================================ */

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .eyebrow,
        .section-eyebrow {
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .eyebrow {
            margin-bottom: 6px;
        }

        .header-content h1 {
            margin: 0;
            color: #102f3a;
            font-size: 29px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .header-content p {
            margin: 6px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
            line-height: 1.45;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        /* ================================================================
           BUTTONS
        ================================================================ */

        .btn {
            min-height: 41px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 750;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .btn svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-primary {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
            box-shadow: 0 4px 12px rgba(13, 65, 84, .14);
        }

        .btn-primary:hover {
            color: #fff;
            background: var(--kp-primary-dark);
            border-color: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .btn-light {
            color: #35505b;
            background: #fff;
            border-color: var(--kp-border);
        }

        .btn-light:hover {
            color: var(--kp-primary);
            background: #f8fbfc;
            border-color: #b9ccd3;
        }

        /* ================================================================
           ALERTS
        ================================================================ */

        .alert {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid;
            border-radius: 8px;
            font-size: 13px;
        }

        .alert-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 25px;
            height: 25px;
        }

        .alert-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .alert-success {
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-color: #b9e2cd;
        }

        .alert-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #efc5c0;
        }

        /* ================================================================
           STATS
        ================================================================ */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 15px;
        }

        .stat-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            padding: 15px;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            box-shadow: 0 4px 15px rgba(24, 52, 62, .045);
        }

        .stat-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto;
            height: 3px;
            background: var(--kp-primary);
        }

        .stat-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 40px;
            height: 40px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d4e5ea;
            border-radius: 9px;
        }

        .stat-icon.success {
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-color: #c8e9d8;
        }

        .stat-icon.system {
            color: #5e4a91;
            background: #f2effb;
            border-color: #ddd6f1;
        }

        .stat-icon.custom {
            color: #8b5d19;
            background: #fff7e7;
            border-color: #f1dfb9;
        }

        .stat-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .stat-content {
            min-width: 0;
        }

        .stat-label {
            display: block;
            color: #71838a;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-content strong {
            display: block;
            margin-top: 2px;
            color: #193945;
            font-size: 23px;
            line-height: 1.15;
            font-weight: 800;
        }

        .stat-note {
            display: block;
            margin-top: 3px;
            color: #96a3a8;
            font-size: 10px;
            line-height: 1.3;
        }

        /* ================================================================
           INFORMATION CARDS
        ================================================================ */

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 15px;
        }

        .info-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 15px;
            background: #f8fbfc;
            border: 1px solid #dce8eb;
            border-radius: 9px;
        }

        .info-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 35px;
            height: 35px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #d4e3e7;
            border-radius: 8px;
        }

        .info-icon svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .info-card strong {
            display: block;
            color: #34505b;
            font-size: 13px;
            font-weight: 800;
        }

        .info-card p {
            margin: 3px 0 0;
            color: #7b8c92;
            font-size: 12px;
            line-height: 1.45;
        }

        /* ================================================================
           DIRECTORY
        ================================================================ */

        .directory-panel {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 5px 18px rgba(24, 52, 62, .05);
        }

        .directory-panel::before {
            content: "";
            position: absolute;
            inset: 0 0 auto;
            height: 3px;
            background: linear-gradient(
                90deg,
                var(--kp-primary),
                #4f8293
            );
        }

        .directory-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            padding: 19px 20px 15px;
        }

        .directory-header h2 {
            margin: 4px 0 0;
            color: #1b3944;
            font-size: 19px;
            font-weight: 800;
        }

        .directory-header p {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .directory-count {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d3e4e9;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* ================================================================
           FILTER BAR
        ================================================================ */

        .filter-bar {
            display: grid;
            grid-template-columns: minmax(240px, 1fr) 170px 170px auto;
            align-items: end;
            gap: 10px;
            margin: 0 20px 15px;
            padding: 13px;
            background: #f8fafb;
            border: 1px solid #e1e9ec;
            border-radius: 8px;
        }

        .filter-field {
            min-width: 0;
        }

        .filter-field label {
            display: block;
            margin-bottom: 5px;
            color: #657981;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .filter-field input,
        .filter-field select {
            width: 100%;
            min-height: 39px;
            padding: 7px 10px;
            color: #38525c;
            background: #fff;
            border: 1px solid #d1dfe3;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
        }

        .filter-field input:focus,
        .filter-field select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .08);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon svg {
            position: absolute;
            top: 50%;
            left: 11px;
            width: 16px;
            height: 16px;
            color: #8b9ba0;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .input-with-icon input {
            padding-left: 35px;
        }

        .filter-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .filter-actions .btn {
            min-height: 39px;
        }

        /* ================================================================
           TABLE
        ================================================================ */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-top: 1px solid #edf2f4;
        }

        .roles-table {
            width: 100%;
            min-width: 920px;
            border-collapse: collapse;
        }

        .roles-table th {
            padding: 11px 15px;
            color: #71838a;
            background: #f9fbfc;
            border-bottom: 1px solid #e3eaed;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .06em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .roles-table td {
            padding: 13px 15px;
            border-bottom: 1px solid #edf2f4;
            vertical-align: middle;
        }

        .roles-table tbody tr {
            transition: background .14s ease;
        }

        .roles-table tbody tr:hover {
            background: #fbfdfe;
        }

        .roles-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .role-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 260px;
        }

        .role-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 40px;
            height: 40px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d4e5ea;
            border-radius: 9px;
        }

        .role-avatar svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .role-details {
            min-width: 0;
        }

        .role-name {
            display: block;
            color: #24444f;
            font-size: 14px;
            font-weight: 800;
            line-height: 1.3;
            text-decoration: none;
        }

        .role-name:hover {
            color: var(--kp-primary);
        }

        .role-details .role-slug {
            display: block;
            margin-top: 2px;
            color: #9aa7ab;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 10px;
        }

        .role-description {
            display: block;
            margin-top: 3px;
            color: #7f8f94;
            font-size: 11px;
            line-height: 1.35;
        }

        /* ================================================================
           BADGES
        ================================================================ */

        .type-badge,
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            border: 1px solid;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .type-badge.system {
            color: #5e4a91;
            background: #f3effc;
            border-color: #ddd5f0;
        }

        .type-badge.custom {
            color: #8a5d1a;
            background: #fff8e8;
            border-color: #eeddbb;
        }

        .badge-dot,
        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-badge.active {
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-color: #c5e6d5;
        }

        .status-badge.inactive {
            color: #7b858a;
            background: #f3f5f6;
            border-color: #dce2e4;
        }

        /* ================================================================
           METRICS
        ================================================================ */

        .metric-cell strong {
            display: block;
            color: #294650;
            font-size: 14px;
            font-weight: 800;
        }

        .metric-cell span {
            display: block;
            margin-top: 2px;
            color: #9aa7ab;
            font-size: 10px;
        }

        /* ================================================================
           ACTIONS
        ================================================================ */

        .actions-column {
            text-align: right !important;
        }

        .row-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
        }

        .inline-form {
            display: inline-flex;
            margin: 0;
        }

        .action-button {
            display: inline-grid;
            place-items: center;
            width: 32px;
            height: 32px;
            color: #55717b;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            transition: .15s ease;
        }

        .action-button:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #bfd4db;
        }

        .action-button.danger:hover {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #edc5c0;
        }

        .action-button svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .protected-label {
            display: inline-grid;
            place-items: center;
            width: 32px;
            height: 32px;
            color: #8c999d;
            background: #f5f7f8;
            border: 1px solid #e0e6e8;
            border-radius: 7px;
        }

        .protected-label svg {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ================================================================
           EMPTY
        ================================================================ */

        .empty-table {
            padding: 0 !important;
        }

        .empty-state {
            display: flex;
            align-items: center;
            flex-direction: column;
            padding: 45px 20px;
            text-align: center;
        }

        .empty-icon {
            display: grid;
            place-items: center;
            width: 56px;
            height: 56px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d3e5ea;
            border-radius: 14px;
        }

        .empty-icon svg {
            width: 27px;
            height: 27px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .empty-state h3 {
            margin: 11px 0 4px;
            color: #34515b;
            font-size: 16px;
            font-weight: 800;
        }

        .empty-state p {
            margin: 0;
            color: #849399;
            font-size: 12px;
        }

        .empty-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
        }

        /* ================================================================
           PAGINATION
        ================================================================ */

        .pagination-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 20px;
            border-top: 1px solid #edf2f4;
        }

        .pagination-summary {
            color: #819096;
            font-size: 11px;
        }

        .pagination-summary strong {
            color: #516a73;
        }

        .pagination-links {
            font-size: 12px;
        }

        .pagination-links nav {
            display: flex;
            align-items: center;
        }

        .pagination-links svg {
            width: 16px;
            height: 16px;
        }

        /* ================================================================
           SECURITY NOTE
        ================================================================ */

        .security-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 15px;
            padding: 14px 16px;
            background: #f7fbfc;
            border: 1px solid #d5e3e7;
            border-radius: 9px;
        }

        .security-note-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 36px;
            height: 36px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #d4e4e8;
            border-radius: 8px;
        }

        .security-note-icon svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .security-note strong {
            display: block;
            color: #35515b;
            font-size: 13px;
            font-weight: 800;
        }

        .security-note p {
            margin: 3px 0 0;
            color: #74868d;
            font-size: 12px;
            line-height: 1.5;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1100px) {

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-bar {
                grid-template-columns:
                    minmax(200px, 1fr)
                    150px
                    150px
                    auto;
            }

        }

        @media (max-width: 850px) {

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                grid-template-columns: 1fr 1fr;
            }

            .search-field {
                grid-column: 1 / -1;
            }

            .filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-start;
            }

        }

        @media (max-width: 600px) {

            .kp-roles-page {
                padding: 4px 0 25px;
            }

            .header-content h1 {
                font-size: 25px;
            }

            .header-actions {
                flex-wrap: wrap;
            }

            .header-actions .btn {
                flex: 1;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                grid-template-columns: 1fr;
                margin-left: 12px;
                margin-right: 12px;
            }

            .search-field {
                grid-column: auto;
            }

            .filter-actions {
                grid-column: auto;
                width: 100%;
            }

            .filter-actions .btn {
                flex: 1;
            }

            .directory-header {
                align-items: flex-start;
                flex-direction: column;
                padding-left: 15px;
                padding-right: 15px;
            }

            .pagination-area {
                align-items: flex-start;
                flex-direction: column;
                padding-left: 15px;
                padding-right: 15px;
            }

            .security-note {
                padding: 13px;
            }

        }

    </style>

</x-app-layout>