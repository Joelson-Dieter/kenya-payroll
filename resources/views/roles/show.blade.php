<x-app-layout title="Role Details" pageTitle="Role Details">

    <div class="kp-role-show">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="header-left">

                <a href="{{ route('roles.index') }}" class="back-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    Roles
                </a>

                <div class="eyebrow">
                    ADMINISTRATION / USERS & ROLES
                </div>

                <div class="title-row">

                    <div class="role-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                    </div>

                    <div>
                        <h1>{{ $role->name }}</h1>

                        <div class="title-meta">
                            <span class="slug-badge">
                                {{ $role->slug }}
                            </span>

                            @if($role->is_system)
                                <span class="status-badge system">
                                    <span class="status-dot"></span>
                                    System Role
                                </span>
                            @else
                                <span class="status-badge custom">
                                    <span class="status-dot"></span>
                                    Custom Role
                                </span>
                            @endif

                            @if($role->is_active)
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
                        </div>
                    </div>

                </div>

                <p class="header-description">
                    Review role configuration, assigned users and effective payroll permissions.
                </p>

            </div>

            <div class="header-actions">

                <a href="{{ route('roles.index') }}" class="btn btn-light">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    Back
                </a>

                @unless($role->is_system)
                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4L16.5 3.5z"/>
                        </svg>
                        Edit Role
                    </a>
                @endunless

            </div>

        </div>


        {{-- ================================================================
            FLASH MESSAGES
        ================================================================= --}}
        @if(session('success'))
            <div class="alert alert-success">
                <div class="alert-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </div>

                <div>
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <div class="alert-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>

                <div>
                    <strong>Action blocked</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif


        {{-- ================================================================
            SUMMARY CARDS
        ================================================================= --}}
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 00-3-3.87"/>
                        <path d="M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Assigned Users</span>
                    <strong>{{ $role->users_count ?? $role->users()->count() }}</strong>
                    <small>Accounts using this role</small>
                </div>
            </div>


            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="11" width="18" height="10" rx="2"/>
                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Permissions</span>
                    <strong>{{ $role->permissions_count ?? $role->permissions()->count() }}</strong>
                    <small>Effective permissions</small>
                </div>
            </div>


            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Role Type</span>
                    <strong>{{ $role->is_system ? 'System' : 'Custom' }}</strong>
                    <small>
                        {{ $role->is_system ? 'Protected system role' : 'Administrator-defined role' }}
                    </small>
                </div>
            </div>


            <div class="summary-card">
                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </div>

                <div>
                    <span class="summary-label">Status</span>

                    <strong>
                        {{ $role->is_active ? 'Active' : 'Inactive' }}
                    </strong>

                    <small>
                        {{ $role->is_active
                            ? 'Available for assignment'
                            : 'Unavailable for assignment'
                        }}
                    </small>
                </div>
            </div>

        </div>


        {{-- ================================================================
            MAIN CONTENT
        ================================================================= --}}
        <div class="content-grid">

            {{-- ============================================================
                LEFT COLUMN
            ============================================================= --}}
            <div class="main-column">

                {{-- Role Information --}}
                <section class="panel">

                    <div class="panel-header">
                        <div>
                            <span class="panel-eyebrow">ROLE CONFIGURATION</span>
                            <h2>Role Information</h2>
                        </div>

                        <div class="panel-header-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="information-grid">

                        <div class="info-item">
                            <span class="info-label">Role Name</span>
                            <strong>{{ $role->name }}</strong>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Role Slug</span>
                            <strong class="mono">{{ $role->slug }}</strong>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Role Type</span>
                            <strong>
                                {{ $role->is_system ? 'System Role' : 'Custom Role' }}
                            </strong>
                        </div>

                        <div class="info-item">
                            <span class="info-label">Status</span>

                            <span class="inline-status {{ $role->is_active ? 'active' : 'inactive' }}">
                                <span class="status-dot"></span>
                                {{ $role->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                    </div>

                    @if($role->description)
                        <div class="description-box">
                            <span class="info-label">Description</span>
                            <p>{{ $role->description }}</p>
                        </div>
                    @endif

                </section>


                {{-- Permissions --}}
                <section class="panel">

                    <div class="panel-header">
                        <div>
                            <span class="panel-eyebrow">ACCESS CONTROL</span>
                            <h2>Effective Permissions</h2>
                            <p>
                                Permissions granted to users assigned to this role.
                            </p>
                        </div>

                        <div class="permission-total">
                            {{ $role->permissions_count ?? $role->permissions()->count() }}
                            <span>permissions</span>
                        </div>
                    </div>

                    @php
                        $permissions = $role->permissions
                            ->sortBy([
                                ['module', 'asc'],
                                ['name', 'asc'],
                            ]);

                        $permissionGroups = $permissions
                            ->groupBy(fn ($permission) => $permission->module ?: 'General');
                    @endphp

                    @if($permissionGroups->isNotEmpty())

                        <div class="permission-groups">

                            @foreach($permissionGroups as $module => $modulePermissions)

                                <div class="permission-group">

                                    <div class="permission-group-header">

                                        <div class="module-title">
                                            <div class="module-icon">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path d="M4 5h16"/>
                                                    <path d="M4 12h16"/>
                                                    <path d="M4 19h16"/>
                                                </svg>
                                            </div>

                                            <div>
                                                <strong>{{ $module }}</strong>
                                                <span>
                                                    {{ $modulePermissions->count() }}
                                                    {{ Str::plural('permission', $modulePermissions->count()) }}
                                                </span>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="permission-list">

                                        @foreach($modulePermissions as $permission)

                                            <div class="permission-item">

                                                <div class="permission-check">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M20 6L9 17l-5-5"/>
                                                    </svg>
                                                </div>

                                                <div class="permission-content">
                                                    <strong>{{ $permission->name }}</strong>

                                                    @if($permission->description)
                                                        <span>{{ $permission->description }}</span>
                                                    @endif

                                                    @if($permission->slug)
                                                        <small>{{ $permission->slug }}</small>
                                                    @endif
                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="empty-permissions">

                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="11" width="18" height="10" rx="2"/>
                                    <path d="M7 11V7a5 5 0 0110 0v4"/>
                                </svg>
                            </div>

                            <h3>No permissions assigned</h3>

                            <p>
                                This role currently does not have any permissions.
                                Users assigned to this role will have no application permissions.
                            </p>

                            @unless($role->is_system)
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-primary">
                                    Assign Permissions
                                </a>
                            @endunless

                        </div>

                    @endif

                </section>


                {{-- Assigned Users --}}
                <section class="panel">

                    <div class="panel-header">
                        <div>
                            <span class="panel-eyebrow">USER ASSIGNMENTS</span>
                            <h2>Users Assigned to This Role</h2>
                            <p>
                                Accounts currently using this role.
                            </p>
                        </div>

                        <div class="user-count">
                            {{ $role->users_count ?? $role->users()->count() }}
                        </div>
                    </div>

                    @php
                        $assignedUsers = $role->users()
                            ->with('company')
                            ->latest('users.id')
                            ->get();
                    @endphp

                    @if($assignedUsers->isNotEmpty())

                        <div class="users-table-wrap">

                            <table class="users-table">

                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Company</th>
                                        <th>Verification</th>
                                        <th>Last Login</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($assignedUsers as $user)

                                        <tr>

                                            <td>
                                                <div class="user-cell">

                                                    <div class="user-avatar">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>

                                                    <div>
                                                        <strong>{{ $user->name }}</strong>
                                                        <span>{{ $user->email }}</span>
                                                    </div>

                                                </div>
                                            </td>

                                            <td>
                                                <span class="company-name">
                                                    {{ $user->company_name }}
                                                </span>
                                            </td>

                                            <td>

                                                @if($user->email_verified_at)
                                                    <span class="verification-badge verified">
                                                        <span class="status-dot"></span>
                                                        Verified
                                                    </span>
                                                @else
                                                    <span class="verification-badge pending">
                                                        <span class="status-dot"></span>
                                                        Unverified
                                                    </span>
                                                @endif

                                            </td>

                                            <td>
                                                <span class="last-login">
                                                    {{ $user->last_login_label }}
                                                </span>
                                            </td>

                                            <td class="text-right">

                                                @if(Route::has('users.show'))
                                                    <a href="{{ route('users.show', $user) }}" class="table-action">
                                                        View
                                                    </a>
                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty-users">

                            <div class="empty-user-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                </svg>
                            </div>

                            <div>
                                <strong>No users assigned</strong>
                                <span>
                                    No user accounts are currently using this role.
                                </span>
                            </div>

                        </div>

                    @endif

                </section>

            </div>


            {{-- ============================================================
                RIGHT COLUMN
            ============================================================= --}}
            <aside class="side-column">

                {{-- Status --}}
                <section class="side-card">

                    <div class="side-card-header">
                        <div class="side-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4"/>
                                <path d="M12 16h.01"/>
                            </svg>
                        </div>

                        <div>
                            <span>ROLE STATUS</span>
                            <h3>Current State</h3>
                        </div>
                    </div>

                    <div class="state-box {{ $role->is_active ? 'active' : 'inactive' }}">

                        <div class="state-indicator">
                            <span></span>
                        </div>

                        <div>
                            <strong>
                                {{ $role->is_active ? 'Active Role' : 'Inactive Role' }}
                            </strong>

                            <p>
                                {{ $role->is_active
                                    ? 'This role is available for assignment to users.'
                                    : 'This role should not be assigned to new users.'
                                }}
                            </p>
                        </div>

                    </div>

                    @if(!$role->is_system)

                        <div class="state-actions">

                            @if($role->is_active)

                                <form method="POST" action="{{ route('roles.deactivate', $role) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-warning btn-full">
                                        Deactivate Role
                                    </button>
                                </form>

                            @else

                                <form method="POST" action="{{ route('roles.activate', $role) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success btn-full">
                                        Activate Role
                                    </button>
                                </form>

                            @endif

                        </div>

                    @endif

                </section>


                {{-- System protection --}}
                <section class="side-card">

                    <div class="side-card-header">

                        <div class="side-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="11" width="18" height="10" rx="2"/>
                                <path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                        </div>

                        <div>
                            <span>SECURITY</span>
                            <h3>Role Protection</h3>
                        </div>

                    </div>

                    @if($role->is_system)

                        <div class="security-message protected">

                            <div class="security-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                                    <path d="M9 12l2 2 4-4"/>
                                </svg>
                            </div>

                            <div>
                                <strong>System Role</strong>
                                <p>
                                    This role is protected because it is part of the
                                    payroll system's core security structure.
                                </p>
                            </div>

                        </div>

                    @else

                        <div class="security-message">

                            <div class="security-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                                    <path d="M12 8v4"/>
                                    <path d="M12 16h.01"/>
                                </svg>
                            </div>

                            <div>
                                <strong>Custom Role</strong>
                                <p>
                                    This role can be adjusted by an authorized administrator.
                                </p>
                            </div>

                        </div>

                    @endif

                </section>


                {{-- Role summary --}}
                <section class="side-card">

                    <div class="side-card-header">

                        <div class="side-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 6h16"/>
                                <path d="M4 12h16"/>
                                <path d="M4 18h16"/>
                            </svg>
                        </div>

                        <div>
                            <span>SUMMARY</span>
                            <h3>Access Overview</h3>
                        </div>

                    </div>

                    <div class="summary-list">

                        <div>
                            <span>Users</span>
                            <strong>
                                {{ $role->users_count ?? $role->users()->count() }}
                            </strong>
                        </div>

                        <div>
                            <span>Permissions</span>
                            <strong>
                                {{ $role->permissions_count ?? $role->permissions()->count() }}
                            </strong>
                        </div>

                        <div>
                            <span>Type</span>
                            <strong>
                                {{ $role->is_system ? 'System' : 'Custom' }}
                            </strong>
                        </div>

                        <div>
                            <span>Status</span>
                            <strong>
                                {{ $role->is_active ? 'Active' : 'Inactive' }}
                            </strong>
                        </div>

                    </div>

                </section>


                {{-- Payroll security --}}
                <section class="security-note">

                    <div class="security-note-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                    </div>

                    <div>
                        <strong>Payroll Security</strong>

                        <p>
                            Role permissions control access to employee records,
                            salary information, payroll processing, statutory
                            calculations and payroll reports.
                        </p>
                    </div>

                </section>

            </aside>

        </div>

    </div>


    {{-- ================================================================
        STYLES
    ================================================================= --}}
    <style>

        .kp-role-show {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dce5e9;
            --kp-text: #18323d;
            --kp-muted: #6b7c84;
            --kp-bg: #f5f8f9;

            width: 100%;
            max-width: none;
            padding: 0 18px 40px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
            margin-bottom: 22px;
        }

        .header-left {
            min-width: 0;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 13px;
            color: var(--kp-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link:hover {
            color: var(--kp-primary);
        }

        .back-link svg {
            width: 17px;
            height: 17px;
        }

        .eyebrow,
        .panel-eyebrow {
            display: block;
            color: var(--kp-primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .title-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 6px;
        }

        .role-icon {
            width: 50px;
            height: 50px;
            flex: 0 0 50px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(145deg, var(--kp-primary), #17647d);
            box-shadow:
                0 7px 0 rgba(13, 65, 84, .13),
                0 12px 24px rgba(13, 65, 84, .14);
        }

        .role-icon svg {
            width: 25px;
            height: 25px;
        }

        .title-row h1 {
            margin: 0;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .title-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            margin-top: 8px;
        }

        .slug-badge {
            display: inline-flex;
            padding: 4px 8px;
            border-radius: 6px;
            background: #eef2f4;
            color: #53656d;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
        }

        .status-badge,
        .verification-badge,
        .inline-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 5px 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-badge.active,
        .inline-status.active,
        .verification-badge.verified {
            background: #eaf7ef;
            color: #237444;
        }

        .status-badge.inactive,
        .inline-status.inactive {
            background: #fceeed;
            color: #a23a31;
        }

        .status-badge.system {
            background: #eaf3f6;
            color: var(--kp-primary);
        }

        .status-badge.custom {
            background: #f1f3f5;
            color: #56656c;
        }

        .verification-badge.pending {
            background: #fff6df;
            color: #8a681d;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .header-description {
            max-width: 760px;
            margin: 10px 0 0;
            color: var(--kp-muted);
            line-height: 1.55;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
            white-space: nowrap;
        }

        .btn svg {
            width: 17px;
            height: 17px;
        }

        .btn-primary {
            color: #fff;
            background: var(--kp-primary);
            box-shadow: 0 3px 0 var(--kp-primary-dark);
        }

        .btn-primary:hover {
            background: var(--kp-primary-dark);
            transform: translateY(-1px);
        }

        .btn-light {
            color: #344a54;
            background: #fff;
            border-color: var(--kp-border);
        }

        .btn-light:hover {
            border-color: var(--kp-primary);
            color: var(--kp-primary);
        }

        .btn-warning {
            color: #8a5b09;
            background: #fff5d9;
            border-color: #f1dc9d;
        }

        .btn-success {
            color: #216d3c;
            background: #eaf7ef;
            border-color: #c8e8d2;
        }

        .btn-full {
            width: 100%;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 18px;
            padding: 13px 15px;
            border-radius: 10px;
            border: 1px solid;
        }

        .alert-icon svg {
            width: 19px;
            height: 19px;
        }

        .alert strong,
        .alert span {
            display: block;
        }

        .alert strong {
            margin-bottom: 2px;
            font-size: 14px;
        }

        .alert span {
            font-size: 13px;
        }

        .alert-success {
            color: #216d3c;
            background: #eef9f2;
            border-color: #cdebd5;
        }

        .alert-error {
            color: #9b3730;
            background: #fff0ef;
            border-color: #f0cfcc;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 18px;
        }

        .summary-card {
            position: relative;
            display: flex;
            gap: 12px;
            min-width: 0;
            padding: 17px;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 12px;
            background: #fff;
            box-shadow:
                0 4px 0 #edf1f3,
                0 10px 24px rgba(23, 51, 62, .05);
        }

        .summary-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--kp-primary);
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .summary-icon svg {
            width: 21px;
            height: 21px;
        }

        .summary-label {
            display: block;
            margin-bottom: 3px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .summary-card strong {
            display: block;
            font-size: 21px;
            line-height: 1.2;
        }

        .summary-card small {
            display: block;
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 18px;
            align-items: start;
        }

        .main-column,
        .side-column {
            min-width: 0;
        }

        .main-column {
            display: grid;
            gap: 18px;
        }

        .side-column {
            display: grid;
            gap: 18px;
        }

        .panel,
        .side-card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 13px;
            background: #fff;
            box-shadow:
                0 4px 0 #edf1f3,
                0 12px 26px rgba(23, 51, 62, .05);
        }

        .panel {
            padding: 20px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 15px;
            margin-bottom: 17px;
            border-bottom: 1px solid #edf1f3;
        }

        .panel-header h2 {
            margin: 4px 0 0;
            font-size: 19px;
            font-weight: 800;
        }

        .panel-header p {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .panel-header-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            flex: 0 0 37px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .panel-header-icon svg {
            width: 19px;
            height: 19px;
        }

        .information-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .info-item {
            min-width: 0;
        }

        .info-label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .info-item strong {
            display: block;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: var(--kp-primary);
        }

        .description-box {
            margin-top: 18px;
            padding: 14px;
            border-radius: 9px;
            background: #f7fafb;
            border: 1px solid #e6edef;
        }

        .description-box p {
            margin: 0;
            color: #465a63;
            line-height: 1.6;
        }

        .permission-total {
            display: flex;
            align-items: baseline;
            gap: 5px;
            color: var(--kp-primary);
            font-weight: 800;
            font-size: 18px;
            white-space: nowrap;
        }

        .permission-total span {
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .permission-groups {
            display: grid;
            gap: 12px;
        }

        .permission-group {
            border: 1px solid #e4ecef;
            border-radius: 10px;
            overflow: hidden;
        }

        .permission-group-header {
            padding: 11px 13px;
            background: #f6f9fa;
            border-bottom: 1px solid #e4ecef;
        }

        .module-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .module-icon {
            width: 31px;
            height: 31px;
            display: grid;
            place-items: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 8px;
        }

        .module-icon svg {
            width: 16px;
            height: 16px;
        }

        .module-title strong {
            display: block;
            font-size: 14px;
        }

        .module-title span {
            display: block;
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .permission-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .permission-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border-bottom: 1px solid #edf1f3;
        }

        .permission-item:nth-child(odd) {
            border-right: 1px solid #edf1f3;
        }

        .permission-item:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        .permission-check {
            width: 24px;
            height: 24px;
            flex: 0 0 24px;
            display: grid;
            place-items: center;
            margin-top: 1px;
            border-radius: 7px;
            color: #fff;
            background: var(--kp-primary);
        }

        .permission-check svg {
            width: 14px;
            height: 14px;
        }

        .permission-content {
            min-width: 0;
        }

        .permission-content strong,
        .permission-content span,
        .permission-content small {
            display: block;
        }

        .permission-content strong {
            font-size: 14px;
        }

        .permission-content span {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
            line-height: 1.45;
        }

        .permission-content small {
            margin-top: 4px;
            color: #7a8b92;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 10px;
            overflow-wrap: anywhere;
        }

        .empty-permissions {
            padding: 35px 20px;
            text-align: center;
            border: 1px dashed #ccd9de;
            border-radius: 10px;
            background: #f9fbfc;
        }

        .empty-icon {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            margin: 0 auto 12px;
            border-radius: 13px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .empty-icon svg {
            width: 23px;
            height: 23px;
        }

        .empty-permissions h3 {
            margin: 0;
            font-size: 16px;
        }

        .empty-permissions p {
            max-width: 520px;
            margin: 7px auto 15px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.55;
        }

        .user-count {
            min-width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            font-weight: 800;
        }

        .users-table-wrap {
            overflow-x: auto;
            border: 1px solid #e4ecef;
            border-radius: 9px;
        }

        .users-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        .users-table th {
            padding: 11px 12px;
            text-align: left;
            background: #f6f9fa;
            color: #64767e;
            border-bottom: 1px solid #e4ecef;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .users-table td {
            padding: 12px;
            border-bottom: 1px solid #edf1f3;
            vertical-align: middle;
        }

        .users-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: #fff;
            background: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
        }

        .user-cell strong,
        .user-cell span {
            display: block;
        }

        .user-cell strong {
            font-size: 14px;
        }

        .user-cell span {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .company-name,
        .last-login {
            color: #50636b;
            font-size: 13px;
        }

        .text-right {
            text-align: right !important;
        }

        .table-action {
            display: inline-flex;
            padding: 6px 9px;
            border-radius: 7px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
        }

        .table-action:hover {
            background: #dcebf0;
        }

        .empty-users {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px;
            border: 1px dashed #ccd9de;
            border-radius: 9px;
            background: #f9fbfc;
        }

        .empty-user-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .empty-user-icon svg {
            width: 21px;
            height: 21px;
        }

        .empty-users strong,
        .empty-users span {
            display: block;
        }

        .empty-users strong {
            font-size: 14px;
        }

        .empty-users span {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .side-card {
            padding: 17px;
        }

        .side-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 13px;
            margin-bottom: 14px;
            border-bottom: 1px solid #edf1f3;
        }

        .side-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: grid;
            place-items: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .side-icon svg {
            width: 18px;
            height: 18px;
        }

        .side-card-header span {
            display: block;
            color: var(--kp-primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .1em;
        }

        .side-card-header h3 {
            margin: 2px 0 0;
            font-size: 15px;
            font-weight: 800;
        }

        .state-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border-radius: 9px;
        }

        .state-box.active {
            background: #eef9f2;
        }

        .state-box.inactive {
            background: #fff1ef;
        }

        .state-indicator {
            padding-top: 5px;
        }

        .state-indicator span {
            display: block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: currentColor;
        }

        .state-box.active {
            color: #287746;
        }

        .state-box.inactive {
            color: #a33c34;
        }

        .state-box strong {
            display: block;
            color: currentColor;
            font-size: 14px;
        }

        .state-box p {
            margin: 3px 0 0;
            color: #61737a;
            font-size: 12px;
            line-height: 1.5;
        }

        .state-actions {
            margin-top: 12px;
        }

        .security-message {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border-radius: 9px;
            background: #f7fafb;
        }

        .security-message.protected {
            background: var(--kp-primary-soft);
        }

        .security-icon {
            width: 31px;
            height: 31px;
            flex: 0 0 31px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: var(--kp-primary);
            background: #fff;
        }

        .security-icon svg {
            width: 16px;
            height: 16px;
        }

        .security-message strong {
            display: block;
            font-size: 13px;
        }

        .security-message p {
            margin: 3px 0 0;
            color: #61737a;
            font-size: 12px;
            line-height: 1.5;
        }

        .summary-list {
            display: grid;
            gap: 0;
        }

        .summary-list > div {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #edf1f3;
        }

        .summary-list > div:first-child {
            padding-top: 0;
        }

        .summary-list > div:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .summary-list span {
            color: var(--kp-muted);
            font-size: 13px;
        }

        .summary-list strong {
            color: var(--kp-text);
            font-size: 13px;
        }

        .security-note {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 15px;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(145deg, var(--kp-primary), #17647d);
            box-shadow:
                0 5px 0 rgba(9, 47, 61, .18),
                0 12px 25px rgba(13, 65, 84, .12);
        }

        .security-note-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: rgba(255,255,255,.12);
        }

        .security-note-icon svg {
            width: 18px;
            height: 18px;
        }

        .security-note strong {
            display: block;
            font-size: 14px;
        }

        .security-note p {
            margin: 5px 0 0;
            color: rgba(255,255,255,.82);
            font-size: 12px;
            line-height: 1.55;
        }

        @media (max-width: 1150px) {

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-grid {
                grid-template-columns: minmax(0, 1fr) 290px;
            }

        }

        @media (max-width: 900px) {

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .side-column {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .security-note {
                grid-column: 1 / -1;
            }

        }

        @media (max-width: 650px) {

            .kp-role-show {
                padding: 0 10px 30px;
            }

            .title-row h1 {
                font-size: 22px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .information-grid {
                grid-template-columns: 1fr;
            }

            .permission-list {
                grid-template-columns: 1fr;
            }

            .permission-item:nth-child(odd) {
                border-right: 0;
            }

            .permission-item:last-child {
                border-bottom: 0;
            }

            .side-column {
                grid-template-columns: 1fr;
            }

            .security-note {
                grid-column: auto;
            }

            .panel {
                padding: 15px;
            }

            .header-actions {
                flex-direction: column;
            }

            .header-actions .btn {
                width: 100%;
            }

        }

    </style>

</x-app-layout>