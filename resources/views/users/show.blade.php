<x-app-layout title="User Details" pageTitle="User Details">

    <div class="kp-user-show">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="header-left">

                <div class="eyebrow">
                    ADMINISTRATION / USERS & ROLES
                </div>

                <div class="title-row">

                    <div class="user-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div class="title-copy">
                        <h1>{{ $user->name }}</h1>

                        <p>
                            {{ $user->email }}
                            @if ($user->company)
                                <span class="title-divider">•</span>
                                {{ $user->company->display_name }}
                            @endif
                        </p>
                    </div>

                </div>

            </div>

            <div class="header-actions">

                <a
                    href="{{ route('users.index') }}"
                    class="btn btn-light"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                    Back to Users
                </a>

                @if (Route::has('users.edit'))
                    <a
                        href="{{ route('users.edit', $user) }}"
                        class="btn btn-primary"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                        </svg>
                        Edit User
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
                    <strong>Success</strong>
                    <span>{{ session('success') }}</span>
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
                    <strong>Action unavailable</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif


        {{-- ================================================================
            ACCOUNT SUMMARY
        ================================================================= --}}
        <div class="summary-grid">

            {{-- Account status --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"></circle>
                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Account Status</span>

                    @if ($user->email_verified_at)
                        <strong class="status-text status-active">
                            Verified
                        </strong>

                        <small>
                            Email verified
                        </small>
                    @else
                        <strong class="status-text status-pending">
                            Unverified
                        </strong>

                        <small>
                            Email verification pending
                        </small>
                    @endif
                </div>

            </div>


            {{-- Company --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 21h18"></path>
                        <path d="M5 21V5l7-2 7 2v16"></path>
                        <path d="M9 8h1"></path>
                        <path d="M14 8h1"></path>
                        <path d="M9 12h1"></path>
                        <path d="M14 12h1"></path>
                        <path d="M9 16h1"></path>
                        <path d="M14 16h1"></path>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Company</span>

                    <strong>
                        {{ $user->company?->display_name ?? 'No company assigned' }}
                    </strong>

                    <small>
                        {{ $user->company?->city ?? 'Company not specified' }}
                    </small>
                </div>

            </div>


            {{-- Roles --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M19 8v6"></path>
                        <path d="M22 11h-6"></path>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Assigned Roles</span>

                    <strong>
                        {{ $user->roles->count() }}
                    </strong>

                    <small>
                        {{ $user->role_names ?: 'No roles assigned' }}
                    </small>
                </div>

            </div>


            {{-- Last login --}}
            <div class="summary-card">

                <div class="summary-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>
                    </svg>
                </div>

                <div class="summary-content">
                    <span>Last Login</span>

                    <strong>
                        {{ $user->last_login_at?->diffForHumans() ?? 'Never' }}
                    </strong>

                    <small>
                        @if ($user->last_login_at)
                            {{ $user->last_login_at->format('d M Y, H:i') }}
                        @else
                            No login recorded
                        @endif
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
            <div class="content-main">

                {{-- --------------------------------------------------------
                    USER INFORMATION
                --------------------------------------------------------- --}}
                <section class="panel">

                    <div class="panel-header">

                        <div class="panel-title">

                            <div class="panel-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                            </div>

                            <div>
                                <h2>User Information</h2>
                                <p>
                                    Account identity and company assignment.
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="details-grid">

                        <div class="detail-item">
                            <span class="detail-label">Full Name</span>
                            <strong>{{ $user->name }}</strong>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Email Address</span>
                            <strong class="breakable">
                                {{ $user->email }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Company</span>

                            <strong>
                                {{ $user->company?->display_name ?? 'No company assigned' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Company Email</span>

                            <strong class="breakable">
                                {{ $user->company?->email ?? 'Not provided' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Created</span>

                            <strong>
                                {{ $user->created_at?->format('d M Y, H:i') ?? '—' }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Last Updated</span>

                            <strong>
                                {{ $user->updated_at?->format('d M Y, H:i') ?? '—' }}
                            </strong>
                        </div>

                    </div>

                </section>


                {{-- --------------------------------------------------------
                    ROLE ASSIGNMENTS
                --------------------------------------------------------- --}}
                <section class="panel">

                    <div class="panel-header">

                        <div class="panel-title">

                            <div class="panel-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M19 8v6"></path>
                                    <path d="M22 11h-6"></path>
                                </svg>
                            </div>

                            <div>
                                <h2>Role Assignments</h2>
                                <p>
                                    Roles determine what this user is
                                    authorized to access.
                                </p>
                            </div>

                        </div>

                        @if (Route::has('users.edit'))
                            <a
                                href="{{ route('users.edit', $user) }}"
                                class="panel-action"
                            >
                                Manage Roles
                            </a>
                        @endif

                    </div>


                    @if ($user->roles->count())

                        <div class="roles-grid">

                            @foreach ($user->roles as $role)

                                <div class="role-card">

                                    <div class="role-card-top">

                                        <div class="role-avatar">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                                <path d="M9 12l2 2 4-4"></path>
                                            </svg>
                                        </div>

                                        <div class="role-name-wrap">

                                            <div class="role-name">
                                                {{ $role->name }}
                                            </div>

                                            @if ($role->is_system ?? false)
                                                <span class="system-badge">
                                                    System Role
                                                </span>
                                            @endif

                                        </div>

                                    </div>

                                    @if (!empty($role->description))
                                        <p class="role-description">
                                            {{ $role->description }}
                                        </p>
                                    @else
                                        <p class="role-description">
                                            Permissions assigned through this
                                            role.
                                        </p>
                                    @endif

                                    <div class="role-meta">

                                        <span>
                                            <strong>
                                                {{ $role->permissions->count() }}
                                            </strong>
                                            permissions
                                        </span>

                                        @if ($role->is_active ?? true)
                                            <span class="role-active">
                                                <i></i>
                                                Active
                                            </span>
                                        @else
                                            <span class="role-inactive">
                                                <i></i>
                                                Inactive
                                            </span>
                                        @endif

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="empty-state">

                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>
                            </div>

                            <div>
                                <strong>No roles assigned</strong>

                                <p>
                                    This user currently has no roles and
                                    therefore has no role-based permissions.
                                </p>

                                @if (Route::has('users.edit'))
                                    <a href="{{ route('users.edit', $user) }}">
                                        Assign a Role
                                    </a>
                                @endif
                            </div>

                        </div>

                    @endif

                </section>


                {{-- --------------------------------------------------------
                    PERMISSIONS
                --------------------------------------------------------- --}}
                <section class="panel">

                    <div class="panel-header">

                        <div class="panel-title">

                            <div class="panel-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                    <path d="M9 12l2 2 4-4"></path>
                                </svg>
                            </div>

                            <div>
                                <h2>Effective Permissions</h2>
                                <p>
                                    Permissions inherited from the user's
                                    assigned roles.
                                </p>
                            </div>

                        </div>

                    </div>


                    @if ($permissionGroups->count())

                        <div class="permission-groups">

                            @foreach ($permissionGroups as $module => $permissions)

                                <div class="permission-group">

                                    <div class="permission-group-header">

                                        <div class="module-icon">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M4 4h16v16H4z"></path>
                                                <path d="M8 8h8"></path>
                                                <path d="M8 12h8"></path>
                                                <path d="M8 16h5"></path>
                                            </svg>
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $module ? ucwords(str_replace(['-', '_'], ' ', $module)) : 'General' }}
                                            </strong>

                                            <span>
                                                {{ $permissions->count() }}
                                                {{ $permissions->count() === 1 ? 'permission' : 'permissions' }}
                                            </span>
                                        </div>

                                    </div>

                                    <div class="permission-list">

                                        @foreach ($permissions as $permission)

                                            <div class="permission-item">

                                                <span class="permission-check">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M5 12l4 4L19 6"></path>
                                                    </svg>
                                                </span>

                                                <div class="permission-copy">

                                                    <strong>
                                                        {{ $permission->name }}
                                                    </strong>

                                                    @if (!empty($permission->description))
                                                        <span>
                                                            {{ $permission->description }}
                                                        </span>
                                                    @endif

                                                    @if (!empty($permission->slug))
                                                        <small>
                                                            {{ $permission->slug }}
                                                        </small>
                                                    @endif

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="empty-state">

                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>
                            </div>

                            <div>
                                <strong>No effective permissions</strong>

                                <p>
                                    This user does not currently inherit any
                                    permissions from their assigned roles.
                                </p>
                            </div>

                        </div>

                    @endif

                </section>

            </div>


            {{-- ============================================================
                RIGHT COLUMN
            ============================================================= --}}
            <aside class="content-sidebar">

                {{-- --------------------------------------------------------
                    SECURITY STATUS
                --------------------------------------------------------- --}}
                <section class="side-panel">

                    <div class="side-panel-header">

                        <div class="side-panel-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                            </svg>
                        </div>

                        <div>
                            <h3>Security Status</h3>
                            <span>Account security overview</span>
                        </div>

                    </div>


                    <div class="security-status-list">

                        <div class="security-row">

                            <div class="security-label">
                                <span class="security-dot
                                    {{ $user->email_verified_at ? 'dot-success' : 'dot-warning' }}">
                                </span>

                                Email Verification
                            </div>

                            @if ($user->email_verified_at)
                                <strong class="security-good">
                                    Verified
                                </strong>
                            @else
                                <strong class="security-warning">
                                    Pending
                                </strong>
                            @endif

                        </div>


                        <div class="security-row">

                            <div class="security-label">
                                <span class="security-dot dot-neutral"></span>
                                Password
                            </div>

                            <strong class="security-good">
                                Protected
                            </strong>

                        </div>


                        <div class="security-row">

                            <div class="security-label">
                                <span class="security-dot
                                    {{ $user->roles->count() ? 'dot-success' : 'dot-warning' }}">
                                </span>

                                Role Assignment
                            </div>

                            @if ($user->roles->count())
                                <strong class="security-good">
                                    Assigned
                                </strong>
                            @else
                                <strong class="security-warning">
                                    Missing
                                </strong>
                            @endif

                        </div>


                        <div class="security-row">

                            <div class="security-label">
                                <span class="security-dot
                                    {{ $user->company_id ? 'dot-success' : 'dot-warning' }}">
                                </span>

                                Company
                            </div>

                            @if ($user->company_id)
                                <strong class="security-good">
                                    Assigned
                                </strong>
                            @else
                                <strong class="security-warning">
                                    Missing
                                </strong>
                            @endif

                        </div>

                    </div>

                </section>


                {{-- --------------------------------------------------------
                    LOGIN ACTIVITY
                --------------------------------------------------------- --}}
                <section class="side-panel">

                    <div class="side-panel-header">

                        <div class="side-panel-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                        </div>

                        <div>
                            <h3>Login Activity</h3>
                            <span>Recent account activity</span>
                        </div>

                    </div>


                    <div class="activity-list">

                        <div class="activity-item">

                            <div class="activity-marker">
                                <span></span>
                            </div>

                            <div class="activity-copy">
                                <strong>Last Login</strong>

                                @if ($user->last_login_at)
                                    <span>
                                        {{ $user->last_login_at->format('d M Y, H:i') }}
                                    </span>

                                    <small>
                                        {{ $user->last_login_at->diffForHumans() }}
                                    </small>
                                @else
                                    <span>
                                        No login recorded
                                    </span>

                                    <small>
                                        User has not logged in yet
                                    </small>
                                @endif
                            </div>

                        </div>


                        <div class="activity-item">

                            <div class="activity-marker">
                                <span></span>
                            </div>

                            <div class="activity-copy">
                                <strong>Account Created</strong>

                                <span>
                                    {{ $user->created_at?->format('d M Y, H:i') ?? '—' }}
                                </span>

                                <small>
                                    {{ $user->created_at?->diffForHumans() ?? '—' }}
                                </small>
                            </div>

                        </div>


                        <div class="activity-item">

                            <div class="activity-marker">
                                <span></span>
                            </div>

                            <div class="activity-copy">
                                <strong>Last Updated</strong>

                                <span>
                                    {{ $user->updated_at?->format('d M Y, H:i') ?? '—' }}
                                </span>

                                <small>
                                    {{ $user->updated_at?->diffForHumans() ?? '—' }}
                                </small>
                            </div>

                        </div>

                    </div>

                </section>


                {{-- --------------------------------------------------------
                    USER ACTIONS
                --------------------------------------------------------- --}}
                <section class="side-panel">

                    <div class="side-panel-header">

                        <div class="side-panel-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                            </svg>
                        </div>

                        <div>
                            <h3>User Actions</h3>
                            <span>Manage this account</span>
                        </div>

                    </div>


                    <div class="side-actions">

                        @if (!$user->email_verified_at)
                            <form
                                method="POST"
                                action="{{ route('users.verify', $user) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="side-action action-success"
                                >
                                    <span class="action-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M5 12l4 4L19 6"></path>
                                        </svg>
                                    </span>

                                    <span>
                                        <strong>Verify Account</strong>
                                        <small>Mark email as verified</small>
                                    </span>
                                </button>
                            </form>
                        @endif


                        @if (Route::has('users.edit'))
                            <a
                                href="{{ route('users.edit', $user) }}"
                                class="side-action"
                            >
                                <span class="action-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"></path>
                                    </svg>
                                </span>

                                <span>
                                    <strong>Edit User</strong>
                                    <small>Update account details</small>
                                </span>
                            </a>
                        @endif


                        @if (!$user->hasRole('super-admin'))
                            <form
                                method="POST"
                                action="{{ route('users.clear-roles', $user) }}"
                                onsubmit="return confirm('Are you sure you want to remove all role assignments from this user?');"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="side-action action-warning"
                                >
                                    <span class="action-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M18 6L6 18"></path>
                                            <path d="M6 6l12 12"></path>
                                        </svg>
                                    </span>

                                    <span>
                                        <strong>Clear Roles</strong>
                                        <small>Remove role assignments</small>
                                    </span>
                                </button>
                            </form>
                        @endif


                        @if (
                            auth()->id() !== $user->id &&
                            !$user->hasRole('super-admin')
                        )
                            <form
                                method="POST"
                                action="{{ route('users.destroy', $user) }}"
                                onsubmit="return confirm('Are you sure you want to remove this user account? This action cannot be undone.');"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="side-action action-danger"
                                >
                                    <span class="action-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M3 6h18"></path>
                                            <path d="M8 6V4h8v2"></path>
                                            <path d="M19 6l-1 15H6L5 6"></path>
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                        </svg>
                                    </span>

                                    <span>
                                        <strong>Delete User</strong>
                                        <small>Remove this account</small>
                                    </span>
                                </button>
                            </form>
                        @endif

                    </div>

                </section>


                {{-- --------------------------------------------------------
                    SECURITY NOTE
                --------------------------------------------------------- --}}
                <section class="side-panel security-note">

                    <div class="security-note-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                            <path d="M12 8v4"></path>
                            <path d="M12 16h.01"></path>
                        </svg>

                        Payroll Security
                    </div>

                    <p>
                        User access should follow the principle of least
                        privilege. Sensitive payroll functions such as
                        calculation, approval, posting and statutory reporting
                        should only be available to authorized roles.
                    </p>

                </section>

            </aside>

        </div>

    </div>


    {{-- ====================================================================
        STYLES
    ===================================================================== --}}
    <style>
        .kp-user-show {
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
            padding: 8px 10px 38px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-user-show *,
        .kp-user-show *::before,
        .kp-user-show *::after {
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

        .header-left {
            min-width: 0;
        }

        .eyebrow {
            margin-bottom: 7px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .title-row {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .user-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 54px;
            height: 54px;
            color: #fff;
            background: linear-gradient(
                145deg,
                var(--kp-primary),
                #356e7f
            );
            border: 3px solid #dcebef;
            border-radius: 13px;
            box-shadow: 0 5px 15px rgba(13, 65, 84, .16);
            font-size: 21px;
            font-weight: 800;
        }

        .title-copy {
            min-width: 0;
        }

        .title-copy h1 {
            margin: 0;
            color: #102f3a;
            font-size: 29px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .title-copy p {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 15px;
        }

        .title-divider {
            color: #a5b5ba;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        .btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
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
            box-shadow: 0 4px 12px rgba(13, 65, 84, .16);
        }

        .btn-primary:hover {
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
            border-color: #b9ccd3;
            background: #f8fbfc;
        }

        /* ================================================================
           ALERTS
        ================================================================ */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
            padding: 12px 14px;
            border: 1px solid;
            border-radius: 9px;
        }

        .alert-icon {
            flex: 0 0 auto;
            margin-top: 1px;
        }

        .alert-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .alert strong {
            display: block;
            margin-bottom: 2px;
            font-size: 14px;
        }

        .alert span {
            display: block;
            font-size: 14px;
            line-height: 1.45;
        }

        .alert-success {
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-color: #bfe5cf;
        }

        .alert-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #f2c4bf;
        }

        /* ================================================================
           SUMMARY CARDS
        ================================================================ */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .summary-card {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-width: 0;
            padding: 15px;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 5px 17px rgba(24, 52, 62, .05);
        }

        .summary-card::before {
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

        .summary-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 39px;
            height: 39px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 9px;
        }

        .summary-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .summary-content {
            min-width: 0;
        }

        .summary-content > span {
            display: block;
            margin-bottom: 3px;
            color: #74868d;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .045em;
        }

        .summary-content > strong {
            display: block;
            color: #29444e;
            font-size: 16px;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .summary-content small {
            display: block;
            margin-top: 4px;
            color: #819198;
            font-size: 12px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .status-active {
            color: var(--kp-success) !important;
        }

        .status-pending {
            color: var(--kp-warning) !important;
        }

        /* ================================================================
           MAIN GRID
        ================================================================ */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 325px;
            align-items: start;
            gap: 18px;
        }

        .content-main {
            display: grid;
            gap: 18px;
            min-width: 0;
        }

        .content-sidebar {
            display: grid;
            gap: 16px;
            min-width: 0;
        }

        /* ================================================================
           PANELS
        ================================================================ */

        .panel,
        .side-panel {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 5px 18px rgba(24, 52, 62, .05);
        }

        .panel::before,
        .side-panel::before {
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

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 20px;
            border-bottom: 1px solid #edf2f4;
        }

        .panel-title {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .panel-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 38px;
            height: 38px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 9px;
        }

        .panel-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .panel-title h2 {
            margin: 0;
            color: #1b3944;
            font-size: 18px;
            font-weight: 800;
        }

        .panel-title p {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .panel-action {
            flex-shrink: 0;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 750;
            text-decoration: none;
        }

        .panel-action:hover {
            text-decoration: underline;
        }

        /* ================================================================
           USER DETAILS
        ================================================================ */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            padding: 4px 20px 18px;
        }

        .detail-item {
            min-width: 0;
            padding: 14px 12px;
            border-bottom: 1px solid #edf2f4;
        }

        .detail-item:nth-last-child(-n + 2) {
            border-bottom: 0;
        }

        .detail-item:nth-child(odd) {
            border-right: 1px solid #edf2f4;
            padding-left: 0;
        }

        .detail-item:nth-child(even) {
            padding-right: 0;
        }

        .detail-label {
            display: block;
            margin-bottom: 5px;
            color: #829197;
            font-size: 12px;
            font-weight: 750;
            letter-spacing: .025em;
            text-transform: uppercase;
        }

        .detail-item strong {
            display: block;
            color: #29454f;
            font-size: 15px;
            line-height: 1.4;
        }

        .breakable {
            overflow-wrap: anywhere;
        }

        /* ================================================================
           ROLES
        ================================================================ */

        .roles-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding: 18px 20px 20px;
        }

        .role-card {
            position: relative;
            min-width: 0;
            padding: 14px;
            background: #fbfdfe;
            border: 1px solid #dce7ea;
            border-radius: 9px;
        }

        .role-card:hover {
            border-color: #bfd2d8;
            box-shadow: 0 4px 13px rgba(13, 65, 84, .045);
        }

        .role-card-top {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .role-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 38px;
            height: 38px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d2e3e8;
            border-radius: 8px;
        }

        .role-avatar svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .role-name-wrap {
            min-width: 0;
        }

        .role-name {
            color: #29444e;
            font-size: 15px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .system-badge {
            display: inline-flex;
            align-items: center;
            min-height: 20px;
            margin-top: 3px;
            padding: 2px 7px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #ccdee4;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .role-description {
            min-height: 38px;
            margin: 12px 0;
            color: #6d8088;
            font-size: 13px;
            line-height: 1.48;
        }

        .role-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 10px;
            border-top: 1px solid #e5edef;
            color: #819198;
            font-size: 12px;
        }

        .role-meta strong {
            color: #3b555e;
        }

        .role-active,
        .role-inactive {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 700;
        }

        .role-active {
            color: var(--kp-success);
        }

        .role-inactive {
            color: var(--kp-danger);
        }

        .role-active i,
        .role-inactive i {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        /* ================================================================
           PERMISSIONS
        ================================================================ */

        .permission-groups {
            display: grid;
            gap: 12px;
            padding: 18px 20px 20px;
        }

        .permission-group {
            overflow: hidden;
            border: 1px solid #dce7ea;
            border-radius: 9px;
        }

        .permission-group-header {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 11px 13px;
            background: #f7fafb;
            border-bottom: 1px solid #e4ecef;
        }

        .module-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 31px;
            height: 31px;
            color: var(--kp-primary);
            background: #eaf3f6;
            border-radius: 7px;
        }

        .module-icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .permission-group-header strong {
            display: block;
            color: #304b55;
            font-size: 14px;
        }

        .permission-group-header span {
            display: block;
            margin-top: 1px;
            color: #87969c;
            font-size: 11px;
        }

        .permission-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .permission-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            min-width: 0;
            padding: 11px 13px;
            border-bottom: 1px solid #edf2f4;
        }

        .permission-item:nth-child(odd) {
            border-right: 1px solid #edf2f4;
        }

        .permission-check {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 20px;
            height: 20px;
            margin-top: 1px;
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-radius: 50%;
        }

        .permission-check svg {
            width: 12px;
            height: 12px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .permission-copy {
            min-width: 0;
        }

        .permission-copy strong {
            display: block;
            color: #3a535c;
            font-size: 13px;
            line-height: 1.4;
        }

        .permission-copy span {
            display: block;
            margin-top: 2px;
            color: #7b8b91;
            font-size: 12px;
            line-height: 1.4;
        }

        .permission-copy small {
            display: block;
            margin-top: 4px;
            color: #9aa7ab;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        /* ================================================================
           EMPTY STATE
        ================================================================ */

        .empty-state {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin: 18px 20px 20px;
            padding: 15px;
            border: 1px dashed #cbdade;
            border-radius: 8px;
            background: #fafcfd;
        }

        .empty-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 36px;
            height: 36px;
            color: var(--kp-warning);
            background: var(--kp-warning-bg);
            border-radius: 8px;
        }

        .empty-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .empty-state strong {
            display: block;
            color: #344d56;
            font-size: 14px;
        }

        .empty-state p {
            margin: 3px 0 6px;
            color: #7a8b91;
            font-size: 13px;
            line-height: 1.45;
        }

        .empty-state a {
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 750;
            text-decoration: none;
        }

        .empty-state a:hover {
            text-decoration: underline;
        }

        /* ================================================================
           SIDEBAR PANELS
        ================================================================ */

        .side-panel {
            padding: 17px;
        }

        .side-panel-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding-bottom: 13px;
            margin-bottom: 4px;
            border-bottom: 1px solid #edf2f4;
        }

        .side-panel-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 36px;
            height: 36px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 8px;
        }

        .side-panel-icon svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .side-panel-header h3 {
            margin: 0;
            color: #1d3c47;
            font-size: 16px;
            font-weight: 800;
        }

        .side-panel-header span {
            display: block;
            margin-top: 2px;
            color: #87969c;
            font-size: 12px;
        }

        /* ================================================================
           SECURITY
        ================================================================ */

        .security-status-list {
            display: grid;
        }

        .security-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #edf2f4;
        }

        .security-row:last-child {
            border-bottom: 0;
            padding-bottom: 1px;
        }

        .security-label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #63777f;
            font-size: 13px;
        }

        .security-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 auto;
            border-radius: 50%;
        }

        .dot-success {
            background: var(--kp-success);
        }

        .dot-warning {
            background: #c58a00;
        }

        .dot-neutral {
            background: #71858d;
        }

        .security-good,
        .security-warning {
            font-size: 12px;
        }

        .security-good {
            color: var(--kp-success);
        }

        .security-warning {
            color: var(--kp-warning);
        }

        /* ================================================================
           ACTIVITY
        ================================================================ */

        .activity-list {
            display: grid;
        }

        .activity-item {
            display: flex;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid #edf2f4;
        }

        .activity-item:last-child {
            border-bottom: 0;
            padding-bottom: 1px;
        }

        .activity-marker {
            position: relative;
            flex: 0 0 auto;
            width: 15px;
        }

        .activity-marker::after {
            content: "";
            position: absolute;
            top: 13px;
            bottom: -14px;
            left: 6px;
            width: 1px;
            background: #dce7ea;
        }

        .activity-item:last-child .activity-marker::after {
            display: none;
        }

        .activity-marker span {
            position: relative;
            z-index: 1;
            display: block;
            width: 11px;
            height: 11px;
            margin-top: 3px;
            border: 2px solid #fff;
            border-radius: 50%;
            background: var(--kp-primary);
            box-shadow: 0 0 0 1px #c6d9df;
        }

        .activity-copy {
            min-width: 0;
        }

        .activity-copy strong {
            display: block;
            color: #405962;
            font-size: 13px;
        }

        .activity-copy span {
            display: block;
            margin-top: 2px;
            color: #61757d;
            font-size: 12px;
        }

        .activity-copy small {
            display: block;
            margin-top: 2px;
            color: #96a3a8;
            font-size: 11px;
        }

        /* ================================================================
           ACTIONS
        ================================================================ */

        .side-actions {
            display: grid;
            gap: 7px;
            padding-top: 8px;
        }

        .side-actions form {
            margin: 0;
        }

        .side-action {
            display: flex;
            align-items: center;
            width: 100%;
            gap: 10px;
            padding: 10px;
            color: #526a73;
            background: #fff;
            border: 1px solid #dfe8eb;
            border-radius: 8px;
            text-decoration: none;
            text-align: left;
            cursor: pointer;
            transition: .16s ease;
        }

        .side-action:hover {
            color: var(--kp-primary);
            background: #f8fbfc;
            border-color: #c7d9df;
        }

        .side-action .action-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 32px;
            height: 32px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 7px;
        }

        .side-action .action-icon svg {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .side-action > span:last-child {
            min-width: 0;
        }

        .side-action strong {
            display: block;
            color: inherit;
            font-size: 13px;
            font-weight: 750;
        }

        .side-action small {
            display: block;
            margin-top: 2px;
            color: #89989e;
            font-size: 11px;
        }

        .action-success:hover {
            color: var(--kp-success);
            border-color: #bfe2ce;
            background: #f7fcf9;
        }

        .action-success .action-icon {
            color: var(--kp-success);
            background: var(--kp-success-bg);
        }

        .action-warning:hover {
            color: var(--kp-warning);
            border-color: #eadcae;
            background: #fffdf5;
        }

        .action-warning .action-icon {
            color: var(--kp-warning);
            background: var(--kp-warning-bg);
        }

        .action-danger:hover {
            color: var(--kp-danger);
            border-color: #efc8c4;
            background: #fffafa;
        }

        .action-danger .action-icon {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
        }

        /* ================================================================
           SECURITY NOTE
        ================================================================ */

        .security-note {
            background: #f7fbfc;
            border-color: #cfe0e6;
        }

        .security-note::before {
            background: var(--kp-primary);
        }

        .security-note-title {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 800;
        }

        .security-note-title svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .security-note p {
            margin: 8px 0 0;
            color: #657a82;
            font-size: 12px;
            line-height: 1.55;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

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
                justify-content: flex-start;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .content-sidebar {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .security-note {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 680px) {
            .kp-user-show {
                padding: 4px 0 25px;
            }

            .title-copy h1 {
                font-size: 25px;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .details-grid {
                grid-template-columns: 1fr;
                padding-left: 15px;
                padding-right: 15px;
            }

            .detail-item:nth-child(odd) {
                border-right: 0;
                padding-left: 0;
            }

            .detail-item:nth-child(even) {
                padding-right: 0;
            }

            .detail-item:nth-last-child(-n + 2) {
                border-bottom: 1px solid #edf2f4;
            }

            .detail-item:last-child {
                border-bottom: 0;
            }

            .roles-grid {
                grid-template-columns: 1fr;
                padding-left: 15px;
                padding-right: 15px;
            }

            .permission-list {
                grid-template-columns: 1fr;
            }

            .permission-item:nth-child(odd) {
                border-right: 0;
            }

            .content-sidebar {
                grid-template-columns: 1fr;
            }

            .security-note {
                grid-column: auto;
            }

            .panel-header {
                padding-left: 15px;
                padding-right: 15px;
            }

            .panel-title p {
                display: none;
            }
        }
    </style>

</x-app-layout>