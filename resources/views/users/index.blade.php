<x-app-layout title="Users & Roles" pageTitle="Users & Roles">

    <div class="kp-users-page">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="kp-page-header">

            <div class="kp-page-heading">
                <div class="kp-eyebrow">
                    ADMINISTRATION
                </div>

                <h1>Users & Roles</h1>

                <p>
                    Manage system users, company access, roles, verification
                    and payroll permissions from one central administration
                    area.
                </p>
            </div>

            <div class="kp-page-actions">

                <a href="{{ route('roles.index') }}" class="kp-btn kp-btn-secondary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Roles
                </a>

                <a href="{{ route('users.create') }}" class="kp-btn kp-btn-primary">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14"/>
                        <path d="M5 12h14"/>
                    </svg>
                    Add User
                </a>

            </div>

        </div>


        {{-- ================================================================
            FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div class="kp-alert kp-alert-success">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                </div>

                <div>
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="kp-alert kp-alert-error">
                <div class="kp-alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 9v4"/>
                        <path d="M12 17h.01"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>

                <div>
                    <strong>Action unavailable</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif


        {{-- ================================================================
            KPI CARDS
        ================================================================= --}}
        <div class="kp-stat-grid">

            {{-- Total users --}}
            <div class="kp-stat-card">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Total Users</span>
                    <strong>{{ number_format($totalUsers) }}</strong>
                    <small>Registered system accounts</small>
                </div>
            </div>


            {{-- Verified --}}
            <div class="kp-stat-card kp-stat-card-success">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Verified</span>
                    <strong>{{ number_format($verifiedUsers) }}</strong>
                    <small>Email-verified accounts</small>
                </div>
            </div>


            {{-- Unverified --}}
            <div class="kp-stat-card kp-stat-card-warning">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 9v4"/>
                        <path d="M12 17h.01"/>
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Unverified</span>
                    <strong>{{ number_format($unverifiedUsers) }}</strong>
                    <small>Accounts requiring verification</small>
                </div>
            </div>


            {{-- Administrators --}}
            <div class="kp-stat-card kp-stat-card-purple">
                <div class="kp-stat-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2 15 8l6 .87-4.5 4.38L17.56 19 12 16l-5.56 3 1.06-5.75L3 8.87 9 8l3-6Z"/>
                    </svg>
                </div>

                <div class="kp-stat-content">
                    <span>Administrators</span>
                    <strong>{{ number_format($administrators) }}</strong>
                    <small>Super & company administrators</small>
                </div>
            </div>

        </div>


        {{-- ================================================================
            MANAGEMENT SUMMARY
        ================================================================= --}}
        <div class="kp-summary-grid">

            <div class="kp-summary-card">

                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 12h18"/>
                        <path d="M12 3v18"/>
                        <rect x="4" y="4" width="16" height="16" rx="2"/>
                    </svg>
                </div>

                <div>
                    <strong>User Access Management</strong>

                    <p>
                        Control who can access company payroll information
                        and which areas of the system each person can use.
                    </p>
                </div>

            </div>


            <div class="kp-summary-card">

                <div class="kp-summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

                <div>
                    <strong>Role-Based Security</strong>

                    <p>
                        Users receive permissions through roles, helping
                        separate payroll processing, approval and reporting.
                    </p>
                </div>

            </div>

        </div>


        {{-- ================================================================
            FILTER CARD
        ================================================================= --}}
        <div class="kp-filter-card">

            <div class="kp-filter-header">

                <div>
                    <span class="kp-section-label">USER DIRECTORY</span>
                    <h2>Search & Filter Users</h2>
                </div>

                <div class="kp-result-count">
                    {{ $users->total() }}
                    {{ $users->total() === 1 ? 'user' : 'users' }}
                </div>

            </div>

            <form
                method="GET"
                action="{{ route('users.index') }}"
                class="kp-filter-form"
            >

                {{-- Search --}}
                <div class="kp-field kp-field-search">

                    <label for="search">Search</label>

                    <div class="kp-input-wrap">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>

                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Name, email, company or role..."
                        >
                    </div>

                </div>


                {{-- Company --}}
                <div class="kp-field">

                    <label for="company_id">Company</label>

                    <select id="company_id" name="company_id">

                        <option value="">All companies</option>

                        @foreach($companies as $company)
                            <option
                                value="{{ $company->id }}"
                                @selected((string) request('company_id') === (string) $company->id)
                            >
                                {{ $company->trading_name ?: $company->name }}
                            </option>
                        @endforeach

                    </select>

                </div>


                {{-- Role --}}
                <div class="kp-field">

                    <label for="role_id">Role</label>

                    <select id="role_id" name="role_id">

                        <option value="">All roles</option>

                        @foreach($roles as $role)
                            <option
                                value="{{ $role->id }}"
                                @selected((string) request('role_id') === (string) $role->id)
                            >
                                {{ $role->name }}
                            </option>
                        @endforeach

                    </select>

                </div>


                {{-- Status --}}
                <div class="kp-field">

                    <label for="status">Verification</label>

                    <select id="status" name="status">

                        <option value="">All accounts</option>

                        <option
                            value="active"
                            @selected(request('status') === 'active')
                        >
                            Verified
                        </option>

                        <option
                            value="unverified"
                            @selected(request('status') === 'unverified')
                        >
                            Unverified
                        </option>

                    </select>

                </div>


                {{-- Buttons --}}
                <div class="kp-filter-actions">

                    <button type="submit" class="kp-btn kp-btn-primary">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>

                        Apply
                    </button>

                    @if(request()->hasAny([
                        'search',
                        'company_id',
                        'role_id',
                        'status',
                    ]))
                        <a
                            href="{{ route('users.index') }}"
                            class="kp-clear-filter"
                        >
                            Clear
                        </a>
                    @endif

                </div>

            </form>

        </div>


        {{-- ================================================================
            USERS DIRECTORY
        ================================================================= --}}
        <div class="kp-table-card">

            <div class="kp-table-header">

                <div>
                    <span class="kp-section-label">USER ACCOUNTS</span>

                    <h2>User Directory</h2>

                    <p>
                        Review company access, assigned roles, verification
                        status and recent account activity.
                    </p>
                </div>

                <a
                    href="{{ route('users.create') }}"
                    class="kp-btn kp-btn-primary kp-btn-small"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14"/>
                        <path d="M5 12h14"/>
                    </svg>

                    New User
                </a>

            </div>


            <div class="kp-table-wrapper">

                <table class="kp-users-table">

                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Company</th>
                            <th>Roles</th>
                            <th>Last Login</th>
                            <th>Verification</th>
                            <th class="kp-actions-column">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                {{-- =================================================
                                    USER
                                ================================================== --}}
                                <td>

                                    <div class="kp-user-cell">

                                        <div class="kp-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div class="kp-user-details">

                                            <a
                                                href="{{ route('users.show', $user) }}"
                                                class="kp-user-name"
                                            >
                                                {{ $user->name }}
                                            </a>

                                            <span class="kp-user-email">
                                                {{ $user->email }}
                                            </span>

                                            @if($user->isSuperAdmin())
                                                <span class="kp-mini-badge kp-mini-badge-admin">
                                                    Super Admin
                                                </span>
                                            @elseif($user->isCompanyAdmin())
                                                <span class="kp-mini-badge kp-mini-badge-admin">
                                                    Company Admin
                                                </span>
                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- =================================================
                                    COMPANY
                                ================================================== --}}
                                <td>

                                    @if($user->company)

                                        <div class="kp-company-cell">

                                            <span class="kp-company-name">
                                                {{ $user->company->trading_name ?: $user->company->name }}
                                            </span>

                                            @if($user->company->city)
                                                <span class="kp-company-location">
                                                    {{ $user->company->city }}
                                                    @if($user->company->county)
                                                        , {{ $user->company->county }}
                                                    @endif
                                                </span>
                                            @endif

                                        </div>

                                    @else

                                        <span class="kp-empty-value">
                                            No company assigned
                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                    ROLES
                                ================================================== --}}
                                <td>

                                    @if($user->roles->isNotEmpty())

                                        <div class="kp-role-list">

                                            @foreach($user->roles->take(3) as $role)

                                                <span
                                                    class="kp-role-badge
                                                    {{ $role->is_system
                                                        ? 'kp-role-system'
                                                        : 'kp-role-custom' }}"
                                                >
                                                    {{ $role->name }}
                                                </span>

                                            @endforeach

                                            @if($user->roles->count() > 3)

                                                <span class="kp-role-more">
                                                    +{{ $user->roles->count() - 3 }} more
                                                </span>

                                            @endif

                                        </div>

                                    @else

                                        <span class="kp-empty-value">
                                            No role assigned
                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                    LAST LOGIN
                                ================================================== --}}
                                <td>

                                    @if($user->last_login_at)

                                        <div class="kp-login-cell">

                                            <span class="kp-login-date">
                                                {{ $user->last_login_at->format('d M Y') }}
                                            </span>

                                            <span class="kp-login-time">
                                                {{ $user->last_login_at->format('H:i') }}
                                            </span>

                                        </div>

                                    @else

                                        <span class="kp-never-login">
                                            Never logged in
                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                    VERIFICATION
                                ================================================== --}}
                                <td>

                                    @if($user->email_verified_at)

                                        <span class="kp-status kp-status-success">

                                            <span class="kp-status-dot"></span>

                                            Verified

                                        </span>

                                    @else

                                        <span class="kp-status kp-status-warning">

                                            <span class="kp-status-dot"></span>

                                            Unverified

                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                    ACTIONS
                                ================================================== --}}
                                <td class="kp-actions-column">

                                    <div class="kp-actions">

                                        <a
                                            href="{{ route('users.show', $user) }}"
                                            class="kp-action-btn kp-action-view"
                                            title="View user"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </a>


                                        <a
                                            href="{{ route('users.edit', $user) }}"
                                            class="kp-action-btn kp-action-edit"
                                            title="Edit user"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                            </svg>
                                        </a>


                                        @if(!$user->email_verified_at)

                                            <form
                                                method="POST"
                                                action="{{ route('users.verify', $user) }}"
                                                class="kp-inline-form"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="kp-action-btn kp-action-verify"
                                                    title="Verify user"
                                                    onclick="return confirm('Verify this user account?')"
                                                >
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M20 6 9 17l-5-5"/>
                                                    </svg>
                                                </button>

                                            </form>

                                        @endif


                                        @if(auth()->id() !== $user->id && !$user->isSuperAdmin())

                                            <form
                                                method="POST"
                                                action="{{ route('users.destroy', $user) }}"
                                                class="kp-inline-form"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="kp-action-btn kp-action-delete"
                                                    title="Delete user"
                                                    onclick="return confirm('Are you sure you want to delete {{ addslashes($user->name) }}? This action cannot be undone.')"
                                                >
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M3 6h18"/>
                                                        <path d="M8 6V4h8v2"/>
                                                        <path d="M19 6l-1 14H6L5 6"/>
                                                        <path d="M10 11v5"/>
                                                        <path d="M14 11v5"/>
                                                    </svg>
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="kp-empty-state">

                                        <div class="kp-empty-icon">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                                <circle cx="9" cy="7" r="4"/>
                                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                            </svg>
                                        </div>

                                        <h3>No users found</h3>

                                        <p>
                                            @if(request()->hasAny([
                                                'search',
                                                'company_id',
                                                'role_id',
                                                'status',
                                            ]))
                                                No users match your current filters.
                                                Try adjusting the search or filters.
                                            @else
                                                No user accounts have been created yet.
                                                Add your first user to begin managing
                                                payroll access.
                                            @endif
                                        </p>

                                        <div class="kp-empty-actions">

                                            @if(request()->hasAny([
                                                'search',
                                                'company_id',
                                                'role_id',
                                                'status',
                                            ]))

                                                <a
                                                    href="{{ route('users.index') }}"
                                                    class="kp-btn kp-btn-secondary"
                                                >
                                                    Clear Filters
                                                </a>

                                            @endif

                                            <a
                                                href="{{ route('users.create') }}"
                                                class="kp-btn kp-btn-primary"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M12 5v14"/>
                                                    <path d="M5 12h14"/>
                                                </svg>

                                                Add User
                                            </a>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- =============================================================
                PAGINATION
            ============================================================== --}}
            @if($users->hasPages())

                <div class="kp-pagination">

                    <div class="kp-pagination-summary">

                        Showing
                        <strong>{{ $users->firstItem() }}</strong>
                        to
                        <strong>{{ $users->lastItem() }}</strong>
                        of
                        <strong>{{ $users->total() }}</strong>
                        users

                    </div>

                    <div class="kp-pagination-links">
                        {{ $users->links() }}
                    </div>

                </div>

            @endif

        </div>


        {{-- ================================================================
            SECURITY INFORMATION
        ================================================================= --}}
        <div class="kp-security-card">

            <div class="kp-security-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>
                </svg>
            </div>

            <div class="kp-security-content">

                <span class="kp-section-label">
                    SECURITY & ACCESS
                </span>

                <h3>
                    Protect payroll access with role-based permissions
                </h3>

                <p>
                    Users receive access through their assigned roles.
                    Payroll processing, approval, posting, statutory
                    reporting and administration can therefore be separated
                    between different members of the organisation.
                </p>

                <div class="kp-security-points">

                    <div>
                        <span class="kp-check">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        Role-based access
                    </div>

                    <div>
                        <span class="kp-check">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        Company-level access
                    </div>

                    <div>
                        <span class="kp-check">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        Payroll approval separation
                    </div>

                    <div>
                        <span class="kp-check">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                        Permission-controlled modules
                    </div>

                </div>

            </div>

            <a
                href="{{ route('roles.index') }}"
                class="kp-security-link"
            >
                Manage Roles
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m13 6 6 6-6 6"/>
                </svg>
            </a>

        </div>

    </div>


    {{-- ====================================================================
        PAGE STYLES
    ===================================================================== --}}
    <style>

        .kp-users-page {
            width: 100%;
            max-width: none;
            padding: 4px 0 34px;
            color: #24343b;
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 20px;
        }

        .kp-page-heading {
            min-width: 0;
        }

        .kp-eyebrow,
        .kp-section-label {
            display: block;
            color: #0d4154;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .kp-page-heading h1 {
            margin: 5px 0 5px;
            color: #123b49;
            font-size: 28px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .kp-page-heading p {
            margin: 0;
            max-width: 820px;
            color: #687a81;
            line-height: 1.55;
        }

        .kp-page-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .kp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            transition:
                background .18s ease,
                border-color .18s ease,
                color .18s ease,
                transform .18s ease,
                box-shadow .18s ease;
            white-space: nowrap;
        }

        .kp-btn svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-btn:hover {
            transform: translateY(-1px);
        }

        .kp-btn-primary {
            background: #0d4154;
            color: #fff;
            border-color: #0d4154;
            box-shadow: 0 5px 12px rgba(13, 65, 84, .14);
        }

        .kp-btn-primary:hover {
            background: #092f3e;
            border-color: #092f3e;
            color: #fff;
        }

        .kp-btn-secondary {
            background: #fff;
            color: #0d4154;
            border-color: #cbd8dc;
        }

        .kp-btn-secondary:hover {
            background: #f2f7f8;
            border-color: #0d4154;
        }

        .kp-btn-small {
            min-height: 38px;
            padding: 8px 13px;
            font-size: 14px;
        }


        /* ================================================================
           ALERTS
        ================================================================ */

        .kp-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 18px;
            border: 1px solid;
            border-radius: 9px;
        }

        .kp-alert-icon {
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            flex: 0 0 24px;
        }

        .kp-alert-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-alert strong,
        .kp-alert span {
            display: block;
        }

        .kp-alert strong {
            margin-bottom: 2px;
            font-size: 14px;
        }

        .kp-alert span {
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-alert-success {
            color: #1c6a46;
            background: #effaf4;
            border-color: #c8ead8;
        }

        .kp-alert-error {
            color: #a53d3d;
            background: #fff3f3;
            border-color: #f0caca;
        }


        /* ================================================================
           STATISTICS
        ================================================================ */

        .kp-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .kp-stat-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 116px;
            padding: 17px;
            overflow: hidden;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 10px;
            box-shadow:
                0 2px 5px rgba(17, 49, 60, .04),
                0 10px 24px rgba(17, 49, 60, .045);
        }

        .kp-stat-card::after {
            content: "";
            position: absolute;
            right: 0;
            bottom: 0;
            width: 62px;
            height: 4px;
            background: #0d4154;
        }

        .kp-stat-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            flex: 0 0 48px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d7e7eb;
            border-radius: 9px;
        }

        .kp-stat-icon svg {
            width: 23px;
            height: 23px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-stat-content {
            min-width: 0;
        }

        .kp-stat-content span,
        .kp-stat-content strong,
        .kp-stat-content small {
            display: block;
        }

        .kp-stat-content span {
            margin-bottom: 2px;
            color: #718189;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-stat-content strong {
            color: #163d4b;
            font-size: 27px;
            line-height: 1.15;
            font-weight: 800;
        }

        .kp-stat-content small {
            margin-top: 3px;
            color: #89979d;
            font-size: 12px;
        }

        .kp-stat-card-success::after {
            background: #238257;
        }

        .kp-stat-card-success .kp-stat-icon {
            color: #238257;
            background: #eff9f4;
            border-color: #d1eadc;
        }

        .kp-stat-card-warning::after {
            background: #c57b18;
        }

        .kp-stat-card-warning .kp-stat-icon {
            color: #b86e12;
            background: #fff8ea;
            border-color: #f0dfbd;
        }

        .kp-stat-card-purple::after {
            background: #63549a;
        }

        .kp-stat-card-purple .kp-stat-icon {
            color: #63549a;
            background: #f5f2fb;
            border-color: #e0d9f2;
        }


        /* ================================================================
           SUMMARY
        ================================================================ */

        .kp-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .kp-summary-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px;
            background: #f9fbfb;
            border: 1px solid #dfe8ea;
            border-left: 4px solid #0d4154;
            border-radius: 8px;
        }

        .kp-summary-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            flex: 0 0 39px;
            color: #0d4154;
            background: #e9f2f5;
            border-radius: 8px;
        }

        .kp-summary-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-summary-card strong {
            display: block;
            margin-bottom: 3px;
            color: #173f4c;
            font-size: 15px;
            font-weight: 800;
        }

        .kp-summary-card p {
            margin: 0;
            color: #718087;
            font-size: 14px;
            line-height: 1.5;
        }


        /* ================================================================
           FILTERS
        ================================================================ */

        .kp-filter-card,
        .kp-table-card {
            position: relative;
            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 10px;
            box-shadow:
                0 2px 5px rgba(17, 49, 60, .035),
                0 10px 24px rgba(17, 49, 60, .035);
        }

        .kp-filter-card {
            margin-bottom: 16px;
            padding: 18px;
        }

        .kp-filter-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 15px;
        }

        .kp-filter-header h2,
        .kp-table-header h2 {
            margin: 3px 0 0;
            color: #183f4c;
            font-size: 18px;
            font-weight: 800;
        }

        .kp-result-count {
            padding: 7px 11px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d7e7eb;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 800;
        }

        .kp-filter-form {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) repeat(3, minmax(150px, 1fr)) auto;
            align-items: end;
            gap: 12px;
        }

        .kp-field label {
            display: block;
            margin-bottom: 6px;
            color: #4f6269;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-field input,
        .kp-field select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            color: #263f48;
            background: #fff;
            border: 1px solid #cfdcdf;
            border-radius: 7px;
            outline: none;
            font: inherit;
            font-size: 14px;
            transition:
                border-color .18s ease,
                box-shadow .18s ease;
        }

        .kp-field input:focus,
        .kp-field select:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .kp-input-wrap {
            position: relative;
        }

        .kp-input-wrap svg {
            position: absolute;
            top: 50%;
            left: 12px;
            width: 17px;
            height: 17px;
            transform: translateY(-50%);
            color: #849399;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            pointer-events: none;
        }

        .kp-input-wrap input {
            padding-left: 38px;
        }

        .kp-filter-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .kp-clear-filter {
            color: #667980;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .kp-clear-filter:hover {
            color: #0d4154;
        }


        /* ================================================================
           TABLE
        ================================================================ */

        .kp-table-card {
            overflow: hidden;
        }

        .kp-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 20px;
            border-bottom: 1px solid #e1e8ea;
        }

        .kp-table-header p {
            margin: 4px 0 0;
            color: #75858b;
            font-size: 14px;
        }

        .kp-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .kp-users-table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        .kp-users-table th {
            padding: 12px 17px;
            color: #63757c;
            background: #f7f9fa;
            border-bottom: 1px solid #dfe7e9;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .055em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .kp-users-table td {
            padding: 14px 17px;
            color: #334b54;
            border-bottom: 1px solid #edf1f2;
            vertical-align: middle;
        }

        .kp-users-table tbody tr {
            transition: background .16s ease;
        }

        .kp-users-table tbody tr:hover {
            background: #fbfcfc;
        }

        .kp-users-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .kp-actions-column {
            width: 150px;
            text-align: right !important;
        }


        /* ================================================================
           USER CELL
        ================================================================ */

        .kp-user-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 210px;
        }

        .kp-avatar {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            flex: 0 0 42px;
            color: #0d4154;
            background: #e7f0f3;
            border: 1px solid #d1e1e5;
            border-radius: 50%;
            font-size: 15px;
            font-weight: 800;
        }

        .kp-user-details {
            min-width: 0;
        }

        .kp-user-name {
            display: block;
            overflow: hidden;
            color: #173e4c;
            font-weight: 800;
            text-decoration: none;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-user-name:hover {
            color: #0d4154;
            text-decoration: underline;
        }

        .kp-user-email {
            display: block;
            margin-top: 2px;
            overflow: hidden;
            color: #7b8b91;
            font-size: 13px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-mini-badge {
            display: inline-flex;
            margin-top: 5px;
            padding: 3px 7px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .025em;
            text-transform: uppercase;
        }

        .kp-mini-badge-admin {
            color: #0d4154;
            background: #e8f2f5;
        }


        /* ================================================================
           COMPANY
        ================================================================ */

        .kp-company-cell {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .kp-company-name {
            color: #334d56;
            font-size: 14px;
            font-weight: 700;
        }

        .kp-company-location {
            color: #89979d;
            font-size: 12px;
        }

        .kp-empty-value {
            color: #9aa6aa;
            font-size: 13px;
            font-style: italic;
        }


        /* ================================================================
           ROLES
        ================================================================ */

        .kp-role-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            max-width: 250px;
        }

        .kp-role-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 7px;
            border: 1px solid;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
        }

        .kp-role-system {
            color: #0d4154;
            background: #edf5f7;
            border-color: #d5e5e9;
        }

        .kp-role-custom {
            color: #5f596f;
            background: #f4f2f8;
            border-color: #e1ddeb;
        }

        .kp-role-more {
            color: #74838a;
            font-size: 11px;
            font-weight: 700;
            align-self: center;
        }


        /* ================================================================
           LOGIN
        ================================================================ */

        .kp-login-cell {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .kp-login-date {
            color: #425962;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-login-time {
            color: #8a989d;
            font-size: 12px;
        }

        .kp-never-login {
            color: #a16c2c;
            font-size: 13px;
            font-weight: 700;
        }


        /* ================================================================
           STATUS
        ================================================================ */

        .kp-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 8px;
            border: 1px solid;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .kp-status-success {
            color: #28724f;
            background: #eff9f4;
            border-color: #cde9d9;
        }

        .kp-status-warning {
            color: #a46b1d;
            background: #fff8eb;
            border-color: #efdfbf;
        }


        /* ================================================================
           ACTIONS
        ================================================================ */

        .kp-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 5px;
        }

        .kp-inline-form {
            display: inline-flex;
            margin: 0;
        }

        .kp-action-btn {
            width: 32px;
            height: 32px;
            display: inline-grid;
            place-items: center;
            color: #6d7c82;
            background: #fff;
            border: 1px solid #d7e0e2;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            transition:
                color .16s ease,
                border-color .16s ease,
                background .16s ease,
                transform .16s ease;
        }

        .kp-action-btn:hover {
            transform: translateY(-1px);
        }

        .kp-action-btn svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-action-view:hover {
            color: #0d4154;
            border-color: #a8c3cc;
            background: #eef6f8;
        }

        .kp-action-edit:hover {
            color: #6c5b9d;
            border-color: #d4cbe7;
            background: #f6f3fb;
        }

        .kp-action-verify:hover {
            color: #28724f;
            border-color: #b9dfcb;
            background: #eff9f4;
        }

        .kp-action-delete:hover {
            color: #a54242;
            border-color: #e6bcbc;
            background: #fff3f3;
        }


        /* ================================================================
           EMPTY STATE
        ================================================================ */

        .kp-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 290px;
            padding: 40px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            margin-bottom: 14px;
            color: #0d4154;
            background: #edf5f7;
            border: 1px solid #d5e5e9;
            border-radius: 50%;
        }

        .kp-empty-icon svg {
            width: 27px;
            height: 27px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-empty-state h3 {
            margin: 0 0 5px;
            color: #294954;
            font-size: 18px;
            font-weight: 800;
        }

        .kp-empty-state p {
            max-width: 500px;
            margin: 0;
            color: #7a898f;
            font-size: 14px;
            line-height: 1.55;
        }

        .kp-empty-actions {
            display: flex;
            gap: 9px;
            margin-top: 17px;
        }


        /* ================================================================
           PAGINATION
        ================================================================ */

        .kp-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 18px;
            border-top: 1px solid #e3e9eb;
            background: #fafcfc;
        }

        .kp-pagination-summary {
            color: #78888e;
            font-size: 13px;
        }

        .kp-pagination-summary strong {
            color: #405862;
        }

        .kp-pagination-links {
            min-width: 0;
        }

        .kp-pagination-links nav {
            display: flex;
            align-items: center;
        }

        .kp-pagination-links svg {
            width: 17px;
            height: 17px;
        }


        /* ================================================================
           SECURITY CARD
        ================================================================ */

        .kp-security-card {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 16px;
            padding: 18px 20px;
            background: #f5fafb;
            border: 1px solid #d4e5e9;
            border-left: 4px solid #0d4154;
            border-radius: 9px;
        }

        .kp-security-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            flex: 0 0 44px;
            color: #0d4154;
            background: #e6f1f4;
            border-radius: 8px;
        }

        .kp-security-icon svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-security-content {
            min-width: 0;
            flex: 1;
        }

        .kp-security-content h3 {
            margin: 3px 0 4px;
            color: #183f4c;
            font-size: 16px;
            font-weight: 800;
        }

        .kp-security-content p {
            max-width: 850px;
            margin: 0;
            color: #718087;
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-security-points {
            display: flex;
            flex-wrap: wrap;
            gap: 9px 18px;
            margin-top: 11px;
        }

        .kp-security-points > div {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #50656d;
            font-size: 12px;
            font-weight: 700;
        }

        .kp-check {
            width: 19px;
            height: 19px;
            display: grid;
            place-items: center;
            color: #28724f;
            background: #e6f5ed;
            border-radius: 50%;
        }

        .kp-check svg {
            width: 12px;
            height: 12px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .kp-security-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            color: #0d4154;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }

        .kp-security-link:hover {
            text-decoration: underline;
        }

        .kp-security-link svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }


        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1250px) {

            .kp-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-field-search {
                grid-column: span 2;
            }

            .kp-filter-actions {
                grid-column: span 2;
            }

        }


        @media (max-width: 900px) {

            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-page-actions {
                width: 100%;
            }

            .kp-page-actions .kp-btn {
                flex: 1;
            }

            .kp-summary-grid {
                grid-template-columns: 1fr;
            }

            .kp-security-card {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .kp-security-link {
                margin-left: 59px;
            }

        }


        @media (max-width: 640px) {

            .kp-users-page {
                padding-bottom: 20px;
            }

            .kp-page-heading h1 {
                font-size: 24px;
            }

            .kp-page-actions {
                flex-direction: column;
            }

            .kp-page-actions .kp-btn {
                width: 100%;
            }

            .kp-stat-grid {
                grid-template-columns: 1fr;
            }

            .kp-filter-form {
                grid-template-columns: 1fr;
            }

            .kp-field-search,
            .kp-filter-actions {
                grid-column: auto;
            }

            .kp-filter-actions {
                flex-wrap: wrap;
            }

            .kp-table-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-table-header .kp-btn {
                width: 100%;
            }

            .kp-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-security-link {
                width: 100%;
                margin-left: 0;
            }

            .kp-security-points {
                flex-direction: column;
                align-items: flex-start;
            }

        }

    </style>

</x-app-layout>