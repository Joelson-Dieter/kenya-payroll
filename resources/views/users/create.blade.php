<x-app-layout title="Add User" pageTitle="Add User">

    <div class="kp-users-create">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">
            <div class="header-copy">
                <div class="eyebrow">ADMINISTRATION / USERS & ROLES</div>

                <h1>Add User</h1>

                <p>
                    Create a user account, assign the appropriate company and
                    establish the access role for the payroll system.
                </p>
            </div>

            <div class="header-actions">
                <a href="{{ route('users.index') }}" class="btn btn-light">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                    Back to Users
                </a>

                @if (Route::has('roles.index'))
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        Manage Roles
                    </a>
                @endif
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
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif


        {{-- ================================================================
            INFORMATION STRIP
        ================================================================= --}}
        <div class="info-strip">
            <div class="info-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 11v5"></path>
                    <path d="M12 8h.01"></path>
                </svg>
            </div>

            <div>
                <strong>Access management</strong>

                <span>
                    Give each user only the access required for their job.
                    Role permissions will determine what they can view,
                    create, update, approve and manage.
                </span>
            </div>
        </div>


        {{-- ================================================================
            FORM
        ================================================================= --}}
        <form method="POST" action="{{ route('users.store') }}" class="user-form">
            @csrf

            <div class="form-grid">

                {{-- ========================================================
                    LEFT COLUMN
                ========================================================= --}}
                <div class="form-main">

                    {{-- ----------------------------------------------------
                        ACCOUNT INFORMATION
                    ----------------------------------------------------- --}}
                    <section class="form-card">

                        <div class="card-heading">
                            <div class="heading-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                                </svg>
                            </div>

                            <div>
                                <h2>Account Information</h2>
                                <p>
                                    Basic information used to identify and
                                    authenticate the user.
                                </p>
                            </div>
                        </div>

                        <div class="field-grid">

                            {{-- Name --}}
                            <div class="field full">
                                <label for="name">
                                    Full Name
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="@error('name') input-error @enderror"
                                    placeholder="e.g. Jane Wanjiku"
                                    autocomplete="name"
                                    required
                                    autofocus
                                >

                                @error('name')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>


                            {{-- Email --}}
                            <div class="field">
                                <label for="email">
                                    Email Address
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="@error('email') input-error @enderror"
                                    placeholder="user@example.com"
                                    autocomplete="email"
                                    required
                                >

                                @error('email')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror

                                <small>
                                    This address will be used for login and
                                    account notifications.
                                </small>
                            </div>


                            {{-- Company --}}
                            <div class="field">
                                <label for="company_id">
                                    Company
                                    <span class="required">*</span>
                                </label>

                                <select
                                    id="company_id"
                                    name="company_id"
                                    class="@error('company_id') input-error @enderror"
                                    required
                                >
                                    <option value="">Select company</option>

                                    @foreach ($companies as $company)
                                        <option
                                            value="{{ $company->id }}"
                                            @selected(old('company_id') == $company->id)
                                        >
                                            {{ $company->display_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('company_id')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror

                                <small>
                                    Determines the company payroll data this
                                    user belongs to.
                                </small>
                            </div>

                        </div>
                    </section>


                    {{-- ----------------------------------------------------
                        SECURITY
                    ----------------------------------------------------- --}}
                    <section class="form-card">

                        <div class="card-heading">
                            <div class="heading-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    <circle cx="12" cy="15.5" r="1"></circle>
                                </svg>
                            </div>

                            <div>
                                <h2>Account Security</h2>
                                <p>
                                    Set the initial password for the new
                                    account.
                                </p>
                            </div>
                        </div>

                        <div class="field-grid">

                            {{-- Password --}}
                            <div class="field">
                                <label for="password">
                                    Password
                                    <span class="required">*</span>
                                </label>

                                <div class="password-wrap">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="@error('password') input-error @enderror"
                                        placeholder="Create a secure password"
                                        autocomplete="new-password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="password"
                                        aria-label="Show password"
                                    >
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path>
                                            <circle cx="12" cy="12" r="2.5"></circle>
                                        </svg>
                                    </button>
                                </div>

                                @error('password')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror

                                <small>
                                    Use a strong password containing a mixture
                                    of letters, numbers and symbols.
                                </small>
                            </div>


                            {{-- Password Confirmation --}}
                            <div class="field">
                                <label for="password_confirmation">
                                    Confirm Password
                                    <span class="required">*</span>
                                </label>

                                <div class="password-wrap">
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="@error('password_confirmation') input-error @enderror"
                                        placeholder="Repeat the password"
                                        autocomplete="new-password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="password_confirmation"
                                        aria-label="Show password"
                                    >
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"></path>
                                            <circle cx="12" cy="12" r="2.5"></circle>
                                        </svg>
                                    </button>
                                </div>

                                @error('password_confirmation')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>


                        {{-- Password guidance --}}
                        <div class="security-guidance">
                            <div class="guidance-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                    <path d="M9 12l2 2 4-4"></path>
                                </svg>
                            </div>

                            <div>
                                <strong>Security recommendation</strong>

                                <p>
                                    Never share user passwords. Each person
                                    should have their own account so payroll
                                    activity can be properly attributed and
                                    audited.
                                </p>
                            </div>
                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        ROLE ASSIGNMENT
                    ----------------------------------------------------- --}}
                    <section class="form-card">

                        <div class="card-heading">
                            <div class="heading-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M19 8v6"></path>
                                    <path d="M22 11h-6"></path>
                                </svg>
                            </div>

                            <div>
                                <h2>Role Assignment</h2>
                                <p>
                                    Assign the security role that determines
                                    the user's system permissions.
                                </p>
                            </div>
                        </div>


                        @if ($roles->count())
                            <div class="roles-list">

                                @foreach ($roles as $role)
                                    <label class="role-option">

                                        <input
                                            type="radio"
                                            name="role_id"
                                            value="{{ $role->id }}"
                                            @checked(old('role_id') == $role->id)
                                        >

                                        <span class="role-radio"></span>

                                        <span class="role-content">

                                            <span class="role-title">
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
                                                    Access permissions assigned
                                                    to this role.
                                                </span>
                                            @endif

                                        </span>

                                    </label>
                                @endforeach

                            </div>

                            @error('role_id')
                                <div class="field-error role-error">
                                    {{ $message }}
                                </div>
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
                                    <strong>No roles available</strong>

                                    <p>
                                        Create a role before assigning
                                        permissions to this user.
                                    </p>

                                    @if (Route::has('roles.create'))
                                        <a href="{{ route('roles.create') }}">
                                            Create a Role
                                        </a>
                                    @endif
                                </div>
                            </div>

                        @endif

                    </section>

                </div>


                {{-- ========================================================
                    RIGHT COLUMN
                ========================================================= --}}
                <aside class="form-sidebar">

                    {{-- Access preview --}}
                    <div class="side-card preview-card">

                        <div class="side-card-header">
                            <div class="side-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M3 3h7v7H3z"></path>
                                    <path d="M14 3h7v7h-7z"></path>
                                    <path d="M3 14h7v7H3z"></path>
                                    <path d="M14 14h7v7h-7z"></path>
                                </svg>
                            </div>

                            <div>
                                <h3>Access Preview</h3>
                                <p>Role-based access</p>
                            </div>
                        </div>

                        <div class="preview-body">

                            <div class="preview-row">
                                <span>Company</span>
                                <strong id="preview-company">
                                    Not selected
                                </strong>
                            </div>

                            <div class="preview-row">
                                <span>Role</span>
                                <strong id="preview-role">
                                    Not selected
                                </strong>
                            </div>

                            <div class="preview-row">
                                <span>Account</span>
                                <span class="status-pill">
                                    <span></span>
                                    New User
                                </span>
                            </div>

                        </div>

                    </div>


                    {{-- Permission explanation --}}
                    <div class="side-card">

                        <div class="side-card-header">
                            <div class="side-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                    <path d="M12 8v4"></path>
                                    <path d="M12 16h.01"></path>
                                </svg>
                            </div>

                            <div>
                                <h3>Role-Based Security</h3>
                                <p>How access works</p>
                            </div>
                        </div>

                        <ul class="security-list">

                            <li>
                                <span class="check-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12l4 4L19 6"></path>
                                    </svg>
                                </span>

                                <span>
                                    Users receive permissions through their
                                    assigned roles.
                                </span>
                            </li>

                            <li>
                                <span class="check-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12l4 4L19 6"></path>
                                    </svg>
                                </span>

                                <span>
                                    Multiple users can share the same role.
                                </span>
                            </li>

                            <li>
                                <span class="check-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12l4 4L19 6"></path>
                                    </svg>
                                </span>

                                <span>
                                    Permissions can be managed centrally.
                                </span>
                            </li>

                            <li>
                                <span class="check-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12l4 4L19 6"></path>
                                    </svg>
                                </span>

                                <span>
                                    Payroll actions should be restricted to
                                    authorized users.
                                </span>
                            </li>

                        </ul>

                    </div>


                    {{-- Important note --}}
                    <div class="side-card warning-card">

                        <div class="warning-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M10.3 4.3L2.6 18a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 4.3a2 2 0 0 0-3.4 0z"></path>
                                <path d="M12 9v4"></path>
                                <path d="M12 17h.01"></path>
                            </svg>

                            Important
                        </div>

                        <p>
                            Avoid assigning administrator roles unless the
                            employee genuinely needs access to company-wide
                            configuration or sensitive payroll functions.
                        </p>

                    </div>

                </aside>

            </div>


            {{-- ============================================================
                FORM ACTIONS
            ============================================================= --}}
            <div class="form-actions">

                <div class="action-note">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 11v5"></path>
                        <path d="M12 8h.01"></path>
                    </svg>

                    <span>
                        The user will be able to sign in after the account
                        has been created.
                    </span>
                </div>

                <div class="action-buttons">

                    <a
                        href="{{ route('users.index') }}"
                        class="btn btn-light"
                    >
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 5v14"></path>
                            <path d="M5 12h14"></path>
                        </svg>

                        Create User
                    </button>

                </div>

            </div>

        </form>

    </div>


    {{-- ====================================================================
        STYLES
    ===================================================================== --}}
    <style>
        .kp-users-create {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dbe5e9;
            --kp-text: #17313b;
            --kp-muted: #6c7f87;
            --kp-danger: #b42318;
            --kp-danger-bg: #fff1f0;
            --kp-success: #18794e;
            --kp-success-bg: #ecfdf3;
            --kp-warning: #9a6700;
            --kp-warning-bg: #fff8e6;

            width: 100%;
            max-width: none;
            padding: 8px 10px 36px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-users-create *,
        .kp-users-create *::before,
        .kp-users-create *::after {
            box-sizing: border-box;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .header-copy {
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

        .header-copy h1 {
            margin: 0;
            color: #102f3a;
            font-size: 30px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .header-copy p {
            max-width: 850px;
            margin: 7px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.55;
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

        .btn-secondary {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-color: #cfe0e6;
        }

        .btn-secondary:hover {
            background: #dcecf1;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 16px;
            padding: 13px 15px;
            border-radius: 9px;
            border: 1px solid;
        }

        .alert-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #f4c7c3;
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
            margin-bottom: 4px;
            font-size: 15px;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
            font-size: 14px;
            line-height: 1.55;
        }

        .info-strip {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            padding: 12px 15px;
            border: 1px solid #cfe0e6;
            border-left: 4px solid var(--kp-primary);
            border-radius: 9px;
            background: #f7fbfc;
        }

        .info-icon {
            flex: 0 0 auto;
            color: var(--kp-primary);
        }

        .info-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .info-strip strong {
            display: block;
            margin-bottom: 2px;
            color: #153e4b;
            font-size: 15px;
        }

        .info-strip span {
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .form-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            align-items: start;
            gap: 18px;
        }

        .form-main {
            display: grid;
            gap: 18px;
            min-width: 0;
        }

        .form-card,
        .side-card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 5px 18px rgba(24, 52, 62, .055);
        }

        .form-card::before,
        .side-card::before {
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

        .form-card {
            padding: 21px;
        }

        .card-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 17px;
            border-bottom: 1px solid #edf2f4;
        }

        .heading-icon,
        .side-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 40px;
            height: 40px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e6eb;
            border-radius: 9px;
        }

        .heading-icon svg,
        .side-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .card-heading h2 {
            margin: 0;
            color: #183641;
            font-size: 18px;
            font-weight: 800;
        }

        .card-heading p {
            margin: 4px 0 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #29434d;
            font-size: 14px;
            font-weight: 750;
        }

        .required {
            color: #c24135;
        }

        .field input,
        .field select {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            color: #203c47;
            background: #fff;
            border: 1px solid #cddbe0;
            border-radius: 7px;
            outline: none;
            font: inherit;
            font-size: 15px;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .field input::placeholder {
            color: #a1afb4;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .field input.input-error,
        .field select.input-error {
            border-color: #d65c51;
        }

        .field small {
            display: block;
            margin-top: 6px;
            color: #7a8a91;
            font-size: 13px;
            line-height: 1.4;
        }

        .field-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 45px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 8px;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            padding: 0;
            color: #71858d;
            background: transparent;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .password-toggle:hover {
            color: var(--kp-primary);
            background: #f1f6f8;
        }

        .password-toggle svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .security-guidance {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 17px;
            padding: 12px 13px;
            border: 1px solid #d7e6ea;
            border-radius: 8px;
            background: #f7fbfc;
        }

        .guidance-icon {
            flex: 0 0 auto;
            color: var(--kp-primary);
        }

        .guidance-icon svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .security-guidance strong {
            display: block;
            color: #25444f;
            font-size: 14px;
        }

        .security-guidance p {
            margin: 3px 0 0;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .roles-list {
            display: grid;
            gap: 9px;
        }

        .role-option {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px;
            border: 1px solid #d8e3e7;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            transition: .16s ease;
        }

        .role-option:hover {
            border-color: #b7cdd5;
            background: #fbfdfe;
        }

        .role-option:has(input:checked) {
            border-color: var(--kp-primary);
            background: #f5fafb;
            box-shadow: 0 0 0 2px rgba(13, 65, 84, .05);
        }

        .role-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .role-radio {
            position: relative;
            flex: 0 0 auto;
            width: 19px;
            height: 19px;
            margin-top: 1px;
            border: 2px solid #b8c9cf;
            border-radius: 50%;
        }

        .role-option input:checked + .role-radio {
            border-color: var(--kp-primary);
        }

        .role-option input:checked + .role-radio::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--kp-primary);
        }

        .role-content {
            display: block;
            min-width: 0;
        }

        .role-title {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .role-title strong {
            color: #25414b;
            font-size: 15px;
        }

        .system-badge {
            display: inline-flex;
            align-items: center;
            min-height: 21px;
            padding: 2px 7px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #cde0e6;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .role-description {
            display: block;
            margin-top: 4px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .role-error {
            margin-top: 10px;
        }

        .empty-roles {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            border: 1px dashed #cbdade;
            border-radius: 8px;
            background: #fafcfd;
        }

        .empty-icon {
            flex: 0 0 auto;
            color: #9a6700;
        }

        .empty-icon svg {
            width: 23px;
            height: 23px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .empty-roles strong {
            color: #304851;
            font-size: 15px;
        }

        .empty-roles p {
            margin: 3px 0 6px;
            color: var(--kp-muted);
            font-size: 13px;
        }

        .empty-roles a {
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .empty-roles a:hover {
            text-decoration: underline;
        }

        .form-sidebar {
            display: grid;
            gap: 16px;
            min-width: 0;
        }

        .side-card {
            padding: 18px;
        }

        .side-card-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding-bottom: 13px;
            margin-bottom: 13px;
            border-bottom: 1px solid #edf2f4;
        }

        .side-icon {
            width: 36px;
            height: 36px;
        }

        .side-icon svg {
            width: 18px;
            height: 18px;
        }

        .side-card-header h3 {
            margin: 0;
            color: #1d3c47;
            font-size: 16px;
            font-weight: 800;
        }

        .side-card-header p {
            margin: 2px 0 0;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .preview-body {
            display: grid;
            gap: 0;
        }

        .preview-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #edf2f4;
        }

        .preview-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .preview-row span:first-child {
            color: #7a8b92;
            font-size: 13px;
        }

        .preview-row strong {
            max-width: 175px;
            color: #2a4650;
            font-size: 13px;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--kp-success);
            font-size: 12px !important;
            font-weight: 700;
        }

        .status-pill span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .security-list {
            display: grid;
            gap: 11px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .security-list li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: #5e737b;
            font-size: 13px;
            line-height: 1.45;
        }

        .check-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 19px;
            height: 19px;
            margin-top: 1px;
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border-radius: 50%;
        }

        .check-icon svg {
            width: 12px;
            height: 12px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .warning-card {
            background: var(--kp-warning-bg);
            border-color: #eadcae;
        }

        .warning-card::before {
            background: #c58a00;
        }

        .warning-title {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #805900;
            font-size: 14px;
            font-weight: 800;
        }

        .warning-title svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .warning-card p {
            margin: 8px 0 0;
            color: #806f49;
            font-size: 13px;
            line-height: 1.55;
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 18px;
            padding: 14px 16px;
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 5px 18px rgba(24, 52, 62, .045);
        }

        .action-note {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #70838a;
            font-size: 13px;
        }

        .action-note svg {
            flex: 0 0 auto;
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
        }

        @media (max-width: 1100px) {
            .form-grid {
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-sidebar {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .warning-card {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 680px) {
            .kp-users-create {
                padding: 4px 0 25px;
            }

            .header-copy h1 {
                font-size: 25px;
            }

            .header-actions,
            .action-buttons {
                width: 100%;
            }

            .header-actions .btn,
            .action-buttons .btn {
                flex: 1;
            }

            .field-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .form-card {
                padding: 16px;
            }

            .form-sidebar {
                grid-template-columns: 1fr;
            }

            .warning-card {
                grid-column: auto;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .action-note {
                align-items: flex-start;
            }
        }
    </style>


    {{-- ====================================================================
        INTERACTION
    ===================================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
             * Password visibility
             */
            document.querySelectorAll('.password-toggle').forEach(function (button) {
                button.addEventListener('click', function () {
                    const targetId = this.dataset.target;
                    const input = document.getElementById(targetId);

                    if (!input) {
                        return;
                    }

                    const isPassword = input.type === 'password';

                    input.type = isPassword ? 'text' : 'password';

                    this.setAttribute(
                        'aria-label',
                        isPassword ? 'Hide password' : 'Show password'
                    );
                });
            });


            /*
             * Company preview
             */
            const companySelect = document.getElementById('company_id');
            const companyPreview = document.getElementById('preview-company');

            if (companySelect && companyPreview) {
                const updateCompanyPreview = function () {
                    const option = companySelect.options[companySelect.selectedIndex];

                    companyPreview.textContent =
                        option && option.value
                            ? option.text.trim()
                            : 'Not selected';
                };

                companySelect.addEventListener(
                    'change',
                    updateCompanyPreview
                );

                updateCompanyPreview();
            }


            /*
             * Role preview
             */
            const roleInputs = document.querySelectorAll(
                'input[name="role_id"]'
            );

            const rolePreview = document.getElementById('preview-role');

            roleInputs.forEach(function (input) {
                input.addEventListener('change', function () {

                    const selectedRole = document.querySelector(
                        'label.role-option:has(input[name="role_id"]:checked) .role-title strong'
                    );

                    if (selectedRole && rolePreview) {
                        rolePreview.textContent =
                            selectedRole.textContent.trim();
                    }
                });
            });

            /*
             * Restore selected role preview after validation errors.
             */
            const checkedRole = document.querySelector(
                'input[name="role_id"]:checked'
            );

            if (checkedRole && rolePreview) {
                const roleLabel = checkedRole.closest('.role-option');
                const roleName = roleLabel
                    ? roleLabel.querySelector('.role-title strong')
                    : null;

                rolePreview.textContent =
                    roleName
                        ? roleName.textContent.trim()
                        : 'Not selected';
            }

        });
    </script>

</x-app-layout>