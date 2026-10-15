<x-app-layout title="Edit User" pageTitle="Edit User">

    <div class="kp-user-edit">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="header-left">

                <div class="eyebrow">
                    ADMINISTRATION / USERS & ROLES
                </div>

                <h1>Edit User</h1>

                <p>
                    Update {{ $user->name }}'s account details, company
                    assignment and access roles.
                </p>

            </div>

            <div class="header-actions">

                <a
                    href="{{ route('users.show', $user) }}"
                    class="btn btn-light"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                    Cancel
                </a>

                <button
                    type="submit"
                    form="edit-user-form"
                    class="btn btn-primary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12l4 4L19 6"></path>
                    </svg>
                    Save Changes
                </button>

            </div>

        </div>


        {{-- ================================================================
            VALIDATION ERRORS
        ================================================================= --}}
        @if ($errors->any())
            <div class="alert alert-danger">

                <div class="alert-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 8v4"></path>
                        <path d="M12 16h.01"></path>
                    </svg>
                </div>

                <div>
                    <strong>Please correct the following errors</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            </div>
        @endif


        {{-- ================================================================
            MAIN FORM
        ================================================================= --}}
        <form
            id="edit-user-form"
            method="POST"
            action="{{ route('users.update', $user) }}"
            autocomplete="off"
        >
            @csrf
            @method('PUT')

            <div class="content-grid">

                {{-- ========================================================
                    MAIN COLUMN
                ========================================================= --}}
                <div class="content-main">

                    {{-- ----------------------------------------------------
                        ACCOUNT INFORMATION
                    ----------------------------------------------------- --}}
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
                                    <h2>Account Information</h2>
                                    <p>
                                        Basic identity and login information
                                        for this user account.
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="form-body">

                            <div class="form-grid">

                                {{-- Full name --}}
                                <div class="form-group">

                                    <label for="name">
                                        Full Name
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name', $user->name) }}"
                                        class="@error('name') input-error @enderror"
                                        placeholder="Enter the user's full name"
                                        required
                                    >

                                    @error('name')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                {{-- Email --}}
                                <div class="form-group">

                                    <label for="email">
                                        Email Address
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email', $user->email) }}"
                                        class="@error('email') input-error @enderror"
                                        placeholder="name@company.co.ke"
                                        required
                                    >

                                    @error('email')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        COMPANY ASSIGNMENT
                    ----------------------------------------------------- --}}
                    <section class="panel">

                        <div class="panel-header">

                            <div class="panel-title">

                                <div class="panel-icon">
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

                                <div>
                                    <h2>Company Assignment</h2>
                                    <p>
                                        Determine which employer this user
                                        belongs to.
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="form-body">

                            <div class="form-grid">

                                <div class="form-group full-width">

                                    <label for="company_id">
                                        Company
                                    </label>

                                    <select
                                        id="company_id"
                                        name="company_id"
                                        class="@error('company_id') input-error @enderror"
                                    >
                                        <option value="">
                                            No company assigned
                                        </option>

                                        @foreach ($companies as $company)
                                            <option
                                                value="{{ $company->id }}"
                                                @selected(
                                                    (string) old('company_id', $user->company_id)
                                                    === (string) $company->id
                                                )
                                            >
                                                {{ $company->trading_name ?: $company->name }}
                                                @if ($company->trading_name && $company->name !== $company->trading_name)
                                                    — {{ $company->name }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>

                                    <span class="field-help">
                                        Company assignment determines the
                                        employer context available to this
                                        user.
                                    </span>

                                    @error('company_id')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        ROLE ASSIGNMENTS
                    ----------------------------------------------------- --}}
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
                                        Select the roles that determine this
                                        user's payroll system permissions.
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="form-body">

                            @if ($roles->count())

                                <div class="role-selection">

                                    @foreach ($roles as $role)

                                        @php
                                            $roleId = (int) $role->id;
                                            $isAssigned = in_array(
                                                $roleId,
                                                $assignedRoleIds ?? [],
                                                true
                                            );
                                        @endphp

                                        <label
                                            class="role-option {{ $isAssigned ? 'selected' : '' }}"
                                        >

                                            <input
                                                type="checkbox"
                                                name="roles[]"
                                                value="{{ $role->id }}"
                                                @checked(
                                                    in_array(
                                                        $roleId,
                                                        old(
                                                            'roles',
                                                            $assignedRoleIds ?? []
                                                        ),
                                                        true
                                                    )
                                                )
                                            >

                                            <span class="role-checkbox">
                                                <svg
                                                    viewBox="0 0 24 24"
                                                    aria-hidden="true"
                                                >
                                                    <path d="M5 12l4 4L19 6"></path>
                                                </svg>
                                            </span>

                                            <span class="role-option-content">

                                                <span class="role-option-top">

                                                    <strong>
                                                        {{ $role->name }}
                                                    </strong>

                                                    @if ($role->is_system ?? false)
                                                        <span class="system-badge">
                                                            System
                                                        </span>
                                                    @endif

                                                </span>

                                                @if (!empty($role->description))
                                                    <span class="role-description">
                                                        {{ $role->description }}
                                                    </span>
                                                @else
                                                    <span class="role-description">
                                                        Permissions configured
                                                        for this role.
                                                    </span>
                                                @endif

                                                @if (!empty($role->slug))
                                                    <span class="role-slug">
                                                        {{ $role->slug }}
                                                    </span>
                                                @endif

                                            </span>

                                        </label>

                                    @endforeach

                                </div>

                                @error('roles')
                                    <span class="field-error role-error">
                                        {{ $message }}
                                    </span>
                                @enderror

                                @error('roles.*')
                                    <span class="field-error role-error">
                                        {{ $message }}
                                    </span>
                                @enderror

                            @else

                                <div class="empty-roles">

                                    <div class="empty-icon">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M12 8v4"></path>
                                            <path d="M12 16h.01"></path>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>
                                            No active roles available
                                        </strong>

                                        <p>
                                            Create and activate a role before
                                            assigning permissions to this user.
                                        </p>

                                        @if (Route::has('roles.create'))
                                            <a href="{{ route('roles.create') }}">
                                                Create Role
                                            </a>
                                        @endif
                                    </div>

                                </div>

                            @endif

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        PASSWORD
                    ----------------------------------------------------- --}}
                    <section class="panel">

                        <div class="panel-header">

                            <div class="panel-title">

                                <div class="panel-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <rect
                                            x="4"
                                            y="10"
                                            width="16"
                                            height="11"
                                            rx="2"
                                        ></rect>
                                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                        <circle cx="12" cy="15" r="1"></circle>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Change Password</h2>
                                    <p>
                                        Leave these fields blank to keep the
                                        user's current password.
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="form-body">

                            <div class="form-grid">

                                <div class="form-group">

                                    <label for="password">
                                        New Password
                                    </label>

                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        class="@error('password') input-error @enderror"
                                        placeholder="Enter a new password"
                                        autocomplete="new-password"
                                    >

                                    <span class="field-help">
                                        Only enter a value if you want to
                                        change the password.
                                    </span>

                                    @error('password')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                <div class="form-group">

                                    <label for="password_confirmation">
                                        Confirm New Password
                                    </label>

                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        placeholder="Repeat the new password"
                                        autocomplete="new-password"
                                    >

                                </div>

                            </div>

                            <div class="password-note">

                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>

                                <span>
                                    Use a strong password with a combination
                                    of uppercase and lowercase letters,
                                    numbers and symbols.
                                </span>

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        VERIFICATION
                    ----------------------------------------------------- --}}
                    <section class="panel">

                        <div class="panel-header">

                            <div class="panel-title">

                                <div class="panel-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12l4 4L19 6"></path>
                                        <circle cx="12" cy="12" r="9"></circle>
                                    </svg>
                                </div>

                                <div>
                                    <h2>Verification</h2>
                                    <p>
                                        Review the current email verification
                                        state of this account.
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="verification-box">

                            @if ($user->email_verified_at)

                                <div class="verification-icon verified">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12l4 4L19 6"></path>
                                    </svg>
                                </div>

                                <div class="verification-copy">

                                    <strong>
                                        Email verified
                                    </strong>

                                    <span>
                                        This account was verified on
                                        {{ $user->email_verified_at->format('d M Y, H:i') }}.
                                    </span>

                                </div>

                            @else

                                <div class="verification-icon pending">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 7v5l3 2"></path>
                                    </svg>
                                </div>

                                <div class="verification-copy">

                                    <strong>
                                        Email verification pending
                                    </strong>

                                    <span>
                                        This account has not yet been marked
                                        as verified.
                                    </span>

                                </div>

                                @if (Route::has('users.verify'))
                                    <button
                                        type="button"
                                        class="verify-button"
                                        onclick="verifyUser()"
                                    >
                                        Verify Now
                                    </button>
                                @endif

                            @endif

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        FORM ACTIONS
                    ----------------------------------------------------- --}}
                    <div class="bottom-actions">

                        <a
                            href="{{ route('users.show', $user) }}"
                            class="btn btn-light"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12l4 4L19 6"></path>
                            </svg>
                            Save Changes
                        </button>

                    </div>

                </div>


                {{-- ========================================================
                    SIDEBAR
                ========================================================= --}}
                <aside class="content-sidebar">

                    {{-- ----------------------------------------------------
                        USER SUMMARY
                    ----------------------------------------------------- --}}
                    <section class="side-panel profile-panel">

                        <div class="profile-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <h3>{{ $user->name }}</h3>

                        <p>{{ $user->email }}</p>

                        @if ($user->company)
                            <div class="company-badge">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M3 21h18"></path>
                                    <path d="M5 21V5l7-2 7 2v16"></path>
                                    <path d="M9 8h1"></path>
                                    <path d="M14 8h1"></path>
                                    <path d="M9 12h1"></path>
                                    <path d="M14 12h1"></path>
                                </svg>

                                {{ $user->company->display_name }}
                            </div>
                        @else
                            <div class="company-badge muted">
                                No company assigned
                            </div>
                        @endif

                    </section>


                    {{-- ----------------------------------------------------
                        CURRENT ACCESS
                    ----------------------------------------------------- --}}
                    <section class="side-panel">

                        <div class="side-panel-header">

                            <div class="side-panel-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                </svg>
                            </div>

                            <div>
                                <h3>Current Access</h3>
                                <span>Assigned roles</span>
                            </div>

                        </div>

                        @if ($user->roles->count())

                            <div class="current-roles">

                                @foreach ($user->roles as $role)

                                    <div class="current-role">

                                        <div class="current-role-icon">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                            </svg>
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $role->name }}
                                            </strong>

                                            @if (!empty($role->slug))
                                                <span>
                                                    {{ $role->slug }}
                                                </span>
                                            @endif
                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="no-access">

                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>

                                <span>
                                    No roles assigned.
                                </span>

                            </div>

                        @endif

                    </section>


                    {{-- ----------------------------------------------------
                        ACCOUNT SECURITY
                    ----------------------------------------------------- --}}
                    <section class="side-panel">

                        <div class="side-panel-header">

                            <div class="side-panel-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect
                                        x="4"
                                        y="10"
                                        width="16"
                                        height="11"
                                        rx="2"
                                    ></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                </svg>
                            </div>

                            <div>
                                <h3>Account Security</h3>
                                <span>Security indicators</span>
                            </div>

                        </div>

                        <div class="security-list">

                            <div class="security-row">

                                <span>
                                    Email verification
                                </span>

                                @if ($user->email_verified_at)
                                    <strong class="good">
                                        Verified
                                    </strong>
                                @else
                                    <strong class="warning">
                                        Pending
                                    </strong>
                                @endif

                            </div>

                            <div class="security-row">

                                <span>
                                    Roles assigned
                                </span>

                                @if ($user->roles->count())
                                    <strong class="good">
                                        {{ $user->roles->count() }}
                                    </strong>
                                @else
                                    <strong class="warning">
                                        None
                                    </strong>
                                @endif

                            </div>

                            <div class="security-row">

                                <span>
                                    Company assigned
                                </span>

                                @if ($user->company_id)
                                    <strong class="good">
                                        Yes
                                    </strong>
                                @else
                                    <strong class="warning">
                                        No
                                    </strong>
                                @endif

                            </div>

                            <div class="security-row">

                                <span>
                                    Last login
                                </span>

                                <strong class="neutral">
                                    {{ $user->last_login_at?->diffForHumans() ?? 'Never' }}
                                </strong>

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        ACCESS GUIDANCE
                    ----------------------------------------------------- --}}
                    <section class="side-panel guidance-panel">

                        <div class="guidance-title">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>

                            Access Management
                        </div>

                        <p>
                            Assign only the permissions required for the
                            employee's responsibilities. Payroll processing,
                            approval and statutory functions should be
                            separated where practical.
                        </p>

                    </section>

                </aside>

            </div>

        </form>


        {{-- ================================================================
            VERIFY USER FORM
        ================================================================= --}}
        @if (Route::has('users.verify'))
            <form
                id="verify-user-form"
                method="POST"
                action="{{ route('users.verify', $user) }}"
                style="display:none;"
            >
                @csrf
                @method('PATCH')
            </form>
        @endif

    </div>


    {{-- ====================================================================
        JAVASCRIPT
    ===================================================================== --}}
    <script>
        function verifyUser() {
            const form = document.getElementById('verify-user-form');

            if (!form) {
                return;
            }

            if (confirm('Mark this user account as verified?')) {
                form.submit();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {

            const roleOptions = document.querySelectorAll('.role-option');

            roleOptions.forEach(function (option) {

                const checkbox = option.querySelector(
                    'input[type="checkbox"]'
                );

                if (!checkbox) {
                    return;
                }

                const updateState = function () {
                    option.classList.toggle(
                        'selected',
                        checkbox.checked
                    );
                };

                checkbox.addEventListener('change', updateState);

                updateState();
            });

        });
    </script>


    {{-- ====================================================================
        STYLES
    ===================================================================== --}}
    <style>
        .kp-user-edit {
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

        .kp-user-edit *,
        .kp-user-edit *::before,
        .kp-user-edit *::after {
            box-sizing: border-box;
        }

        /* ================================================================
           PAGE HEADER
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
            margin-bottom: 6px;
            color: var(--kp-primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }

        .header-left h1 {
            margin: 0;
            color: #102f3a;
            font-size: 29px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .header-left p {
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
            background: #f8fbfc;
            border-color: #b9ccd3;
        }

        /* ================================================================
           ALERT
        ================================================================ */

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 17px;
            padding: 13px 15px;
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
            margin-bottom: 3px;
            font-size: 14px;
        }

        .alert ul {
            margin: 0;
            padding-left: 17px;
            color: inherit;
            font-size: 13px;
            line-height: 1.5;
        }

        .alert-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #f0c5c0;
        }

        /* ================================================================
           CONTENT GRID
        ================================================================ */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 310px;
            align-items: start;
            gap: 18px;
        }

        .content-main {
            display: grid;
            gap: 17px;
            min-width: 0;
        }

        .content-sidebar {
            display: grid;
            gap: 15px;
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
            width: 39px;
            height: 39px;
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

        .form-body {
            padding: 19px 20px 20px;
        }

        /* ================================================================
           FORM
        ================================================================ */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .form-group {
            min-width: 0;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #38525c;
            font-size: 14px;
            font-weight: 750;
        }

        .required {
            color: var(--kp-danger);
        }

        .form-group input,
        .form-group select {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 9px 12px;
            color: #304b55;
            background: #fff;
            border: 1px solid #cfdde1;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 15px;
            transition: .16s ease;
        }

        .form-group input::placeholder {
            color: #a0adb1;
        }

        .form-group input:hover,
        .form-group select:hover {
            border-color: #b7cbd1;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .input-error {
            border-color: #df8177 !important;
        }

        .field-help {
            display: block;
            margin-top: 5px;
            color: #89989e;
            font-size: 12px;
            line-height: 1.4;
        }

        .field-error {
            display: block;
            margin-top: 5px;
            color: var(--kp-danger);
            font-size: 12px;
            line-height: 1.4;
        }

        /* ================================================================
           ROLES
        ================================================================ */

        .role-selection {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .role-option {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
            padding: 13px;
            background: #fbfdfe;
            border: 1px solid #dce7ea;
            border-radius: 9px;
            cursor: pointer;
            transition: .16s ease;
        }

        .role-option:hover {
            border-color: #b8cdd4;
            background: #f9fcfd;
        }

        .role-option.selected {
            border-color: #8eb0bc;
            background: #f2f8fa;
            box-shadow: inset 0 0 0 1px rgba(13, 65, 84, .05);
        }

        .role-option input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        .role-checkbox {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 22px;
            height: 22px;
            margin-top: 1px;
            color: #fff;
            background: #fff;
            border: 1.5px solid #b8cbd1;
            border-radius: 6px;
            transition: .16s ease;
        }

        .role-checkbox svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.3;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0;
        }

        .role-option.selected .role-checkbox {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .role-option.selected .role-checkbox svg {
            opacity: 1;
        }

        .role-option-content {
            display: block;
            min-width: 0;
        }

        .role-option-top {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .role-option-top strong {
            color: #2f4a54;
            font-size: 14px;
            font-weight: 800;
        }

        .system-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 6px;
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
            display: block;
            margin-top: 4px;
            color: #7a8b91;
            font-size: 12px;
            line-height: 1.45;
        }

        .role-slug {
            display: block;
            margin-top: 6px;
            color: #a0adb1;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 10px;
            overflow-wrap: anywhere;
        }

        .role-error {
            margin-top: 10px;
        }

        /* ================================================================
           PASSWORD
        ================================================================ */

        .password-note {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 15px;
            padding: 11px 12px;
            color: #617780;
            background: #f7fafb;
            border: 1px solid #dce7ea;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.5;
        }

        .password-note svg {
            flex: 0 0 auto;
            width: 17px;
            height: 17px;
            margin-top: 1px;
            color: var(--kp-primary);
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ================================================================
           VERIFICATION
        ================================================================ */

        .verification-box {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 18px 20px 20px;
            padding: 13px;
            background: #f8fbfc;
            border: 1px solid #dce7ea;
            border-radius: 8px;
        }

        .verification-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 38px;
            height: 38px;
            border-radius: 8px;
        }

        .verification-icon svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .verification-icon.verified {
            color: var(--kp-success);
            background: var(--kp-success-bg);
        }

        .verification-icon.pending {
            color: var(--kp-warning);
            background: var(--kp-warning-bg);
        }

        .verification-copy {
            min-width: 0;
            flex: 1;
        }

        .verification-copy strong {
            display: block;
            color: #38535c;
            font-size: 14px;
        }

        .verification-copy span {
            display: block;
            margin-top: 2px;
            color: #7d8e94;
            font-size: 12px;
            line-height: 1.4;
        }

        .verify-button {
            flex: 0 0 auto;
            min-height: 35px;
            padding: 7px 11px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #c9dbe0;
            border-radius: 7px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 750;
            cursor: pointer;
        }

        .verify-button:hover {
            background: var(--kp-primary-soft);
            border-color: #a9c3cc;
        }

        /* ================================================================
           BOTTOM ACTIONS
        ================================================================ */

        .bottom-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            padding-top: 2px;
        }

        /* ================================================================
           SIDEBAR
        ================================================================ */

        .side-panel {
            padding: 17px;
        }

        .profile-panel {
            display: flex;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .profile-avatar {
            display: grid;
            place-items: center;
            width: 64px;
            height: 64px;
            margin-bottom: 10px;
            color: #fff;
            background: linear-gradient(
                145deg,
                var(--kp-primary),
                #3d7889
            );
            border: 3px solid #dcebef;
            border-radius: 16px;
            box-shadow: 0 5px 14px rgba(13, 65, 84, .15);
            font-size: 24px;
            font-weight: 800;
        }

        .profile-panel h3 {
            margin: 0;
            color: #24424d;
            font-size: 17px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .profile-panel > p {
            margin: 4px 0 10px;
            color: #7d8d93;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .company-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            max-width: 100%;
            padding: 6px 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d2e3e8;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .company-badge svg {
            width: 14px;
            height: 14px;
            flex: 0 0 auto;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .company-badge.muted {
            color: #7d8d93;
            background: #f5f8f9;
            border-color: #dfe8eb;
        }

        .side-panel-header {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding-bottom: 12px;
            margin-bottom: 5px;
            border-bottom: 1px solid #edf2f4;
        }

        .side-panel-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 35px;
            height: 35px;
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
            color: #294650;
            font-size: 15px;
            font-weight: 800;
        }

        .side-panel-header span {
            display: block;
            margin-top: 2px;
            color: #8a999e;
            font-size: 11px;
        }

        /* ================================================================
           CURRENT ROLES
        ================================================================ */

        .current-roles {
            display: grid;
            gap: 7px;
            padding-top: 7px;
        }

        .current-role {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px;
            background: #fafcfd;
            border: 1px solid #e1eaed;
            border-radius: 7px;
        }

        .current-role-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 29px;
            height: 29px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 6px;
        }

        .current-role-icon svg {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .current-role strong {
            display: block;
            color: #455e67;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .current-role span {
            display: block;
            margin-top: 1px;
            color: #98a5a9;
            font-size: 10px;
            overflow-wrap: anywhere;
        }

        .no-access {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 0 2px;
            color: var(--kp-warning);
            font-size: 12px;
        }

        .no-access svg {
            width: 18px;
            height: 18px;
            flex: 0 0 auto;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ================================================================
           SECURITY LIST
        ================================================================ */

        .security-list {
            display: grid;
            padding-top: 4px;
        }

        .security-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #edf2f4;
        }

        .security-row:last-child {
            border-bottom: 0;
            padding-bottom: 1px;
        }

        .security-row > span {
            color: #6c7f87;
            font-size: 12px;
        }

        .security-row strong {
            font-size: 11px;
        }

        .security-row .good {
            color: var(--kp-success);
        }

        .security-row .warning {
            color: var(--kp-warning);
        }

        .security-row .neutral {
            color: #6c7f87;
            text-align: right;
        }

        /* ================================================================
           GUIDANCE
        ================================================================ */

        .guidance-panel {
            background: #f7fbfc;
            border-color: #cfdee3;
        }

        .guidance-title {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 800;
        }

        .guidance-title svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .guidance-panel p {
            margin: 8px 0 0;
            color: #657a82;
            font-size: 12px;
            line-height: 1.55;
        }

        /* ================================================================
           EMPTY ROLES
        ================================================================ */

        .empty-roles {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px;
            border: 1px dashed #cadadd;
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
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .empty-roles strong {
            display: block;
            color: #3c555e;
            font-size: 13px;
        }

        .empty-roles p {
            margin: 3px 0 6px;
            color: #7b8c92;
            font-size: 12px;
            line-height: 1.45;
        }

        .empty-roles a {
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
        }

        .empty-roles a:hover {
            text-decoration: underline;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1050px) {
            .content-grid {
                grid-template-columns: minmax(0, 1fr) 280px;
            }

            .role-selection {
                grid-template-columns: 1fr;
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

            .content-grid {
                grid-template-columns: 1fr;
            }

            .content-sidebar {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .profile-panel {
                grid-column: 1 / -1;
            }

            .guidance-panel {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 650px) {
            .kp-user-edit {
                padding: 4px 0 25px;
            }

            .header-left h1 {
                font-size: 25px;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions .btn {
                flex: 1;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .content-sidebar {
                grid-template-columns: 1fr;
            }

            .profile-panel,
            .guidance-panel {
                grid-column: auto;
            }

            .panel-header {
                padding: 16px 15px;
            }

            .form-body {
                padding: 16px 15px;
            }

            .verification-box {
                margin-left: 15px;
                margin-right: 15px;
            }

            .verification-box {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .verify-button {
                margin-left: 49px;
            }

            .bottom-actions {
                width: 100%;
            }

            .bottom-actions .btn {
                flex: 1;
            }
        }
    </style>

</x-app-layout>