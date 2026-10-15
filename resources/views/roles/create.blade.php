<x-app-layout title="Create Role" pageTitle="Create Role">

    <div class="kp-role-create">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="header-content">

                <div class="eyebrow">
                    ADMINISTRATION / USERS & ROLES
                </div>

                <h1>Create Role</h1>

                <p>
                    Create a role and define the permissions available to
                    users assigned to it.
                </p>

            </div>

            <div class="header-actions">

                <a
                    href="{{ route('roles.index') }}"
                    class="btn btn-light"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>

                    Back to Roles
                </a>

                <button
                    type="submit"
                    form="create-role-form"
                    class="btn btn-primary"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12l4 4L19 6"></path>
                    </svg>

                    Create Role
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

                    <strong>
                        Please correct the following errors
                    </strong>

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
            id="create-role-form"
            method="POST"
            action="{{ route('roles.store') }}"
            autocomplete="off"
        >

            @csrf

            <div class="content-grid">

                {{-- ========================================================
                    MAIN CONTENT
                ========================================================= --}}
                <div class="content-main">

                    {{-- ----------------------------------------------------
                        ROLE INFORMATION
                    ----------------------------------------------------- --}}
                    <section class="panel">

                        <div class="panel-header">

                            <div class="panel-title">

                                <div class="panel-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                    </svg>
                                </div>

                                <div>

                                    <h2>Role Information</h2>

                                    <p>
                                        Define the identity and purpose of
                                        this role.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <div class="form-body">

                            <div class="form-grid">

                                {{-- Role Name --}}
                                <div class="form-group">

                                    <label for="name">
                                        Role Name
                                        <span class="required">*</span>
                                    </label>

                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name') }}"
                                        class="@error('name') input-error @enderror"
                                        placeholder="e.g. Payroll Officer"
                                        required
                                        autofocus
                                    >

                                    <span class="field-help">
                                        Use a clear business-friendly name
                                        that users will understand.
                                    </span>

                                    @error('name')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                {{-- Slug --}}
                                <div class="form-group">

                                    <label for="slug">
                                        Role Slug
                                    </label>

                                    <input
                                        id="slug"
                                        name="slug"
                                        type="text"
                                        value="{{ old('slug') }}"
                                        class="@error('slug') input-error @enderror"
                                        placeholder="e.g. payroll-officer"
                                    >

                                    <span class="field-help">
                                        Leave blank if your controller
                                        automatically generates the slug.
                                    </span>

                                    @error('slug')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>


                                {{-- Description --}}
                                <div class="form-group full-width">

                                    <label for="description">
                                        Description
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="4"
                                        class="@error('description') input-error @enderror"
                                        placeholder="Describe what this role is responsible for..."
                                    >{{ old('description') }}</textarea>

                                    <span class="field-help">
                                        Explain the responsibilities and
                                        access level associated with this
                                        role.
                                    </span>

                                    @error('description')
                                        <span class="field-error">
                                            {{ $message }}
                                        </span>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        ROLE STATUS
                    ----------------------------------------------------- --}}
                    <section class="panel">

                        <div class="panel-header">

                            <div class="panel-title">

                                <div class="panel-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                        <path d="M5 12l4 4L19 6"></path>
                                    </svg>
                                </div>

                                <div>

                                    <h2>Role Status</h2>

                                    <p>
                                        Control whether this role can be
                                        assigned to users.
                                    </p>

                                </div>

                            </div>

                        </div>

                        <div class="form-body">

                            <label class="toggle-option">

                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    @checked(old('is_active', true))
                                >

                                <span class="toggle-switch">
                                    <span></span>
                                </span>

                                <span class="toggle-content">

                                    <strong>
                                        Active Role
                                    </strong>

                                    <small>
                                        Active roles are available when
                                        assigning access to users.
                                    </small>

                                </span>

                            </label>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        PERMISSIONS
                    ----------------------------------------------------- --}}
                    <section class="panel">

                        <div class="panel-header permission-header">

                            <div class="panel-title">

                                <div class="panel-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M4 6h16"></path>
                                        <path d="M4 12h16"></path>
                                        <path d="M4 18h16"></path>
                                    </svg>
                                </div>

                                <div>

                                    <h2>Role Permissions</h2>

                                    <p>
                                        Select the permissions users with
                                        this role should receive.
                                    </p>

                                </div>

                            </div>

                            @if (isset($permissions) && $permissions->count())

                                <div class="permission-tools">

                                    <button
                                        type="button"
                                        class="tool-button"
                                        onclick="selectAllPermissions()"
                                    >
                                        Select All
                                    </button>

                                    <button
                                        type="button"
                                        class="tool-button"
                                        onclick="clearAllPermissions()"
                                    >
                                        Clear All
                                    </button>

                                </div>

                            @endif

                        </div>


                        <div class="form-body">

                            @if (isset($permissions) && $permissions->count())

                                @php
                                    $groupedPermissions = $permissions->groupBy(
                                        fn ($permission) => $permission->module ?: 'General'
                                    );

                                    $selectedPermissions = old('permissions', []);
                                @endphp

                                <div class="permission-summary">

                                    <div class="permission-summary-icon">

                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                        </svg>

                                    </div>

                                    <div>

                                        <strong>
                                            Configure access carefully
                                        </strong>

                                        <span>
                                            Permissions control what users
                                            can actually do inside the
                                            payroll system.
                                        </span>

                                    </div>

                                    <div class="permission-counter">
                                        <strong id="selected-permission-count">
                                            0
                                        </strong>

                                        <span>
                                            selected
                                        </span>
                                    </div>

                                </div>


                                <div class="permission-groups">

                                    @foreach ($groupedPermissions as $module => $modulePermissions)

                                        <div class="permission-group">

                                            <div class="permission-group-header">

                                                <div>

                                                    <h3>
                                                        {{ \Illuminate\Support\Str::headline($module) }}
                                                    </h3>

                                                    <span>
                                                        {{ $modulePermissions->count() }}
                                                        {{ $modulePermissions->count() === 1 ? 'permission' : 'permissions' }}
                                                    </span>

                                                </div>

                                                <button
                                                    type="button"
                                                    class="module-select-button"
                                                    data-module="{{ \Illuminate\Support\Str::slug($module) }}"
                                                >
                                                    Select Group
                                                </button>

                                            </div>


                                            <div class="permission-list">

                                                @foreach ($modulePermissions as $permission)

                                                    @php
                                                        $permissionSelected = in_array(
                                                            (string) $permission->id,
                                                            array_map('strval', $selectedPermissions),
                                                            true
                                                        );
                                                    @endphp

                                                    <label
                                                        class="permission-option"
                                                        data-module="{{ \Illuminate\Support\Str::slug($module) }}"
                                                    >

                                                        <input
                                                            type="checkbox"
                                                            name="permissions[]"
                                                            value="{{ $permission->id }}"
                                                            class="permission-checkbox"
                                                            @checked($permissionSelected)
                                                        >

                                                        <span class="permission-checkbox-ui">

                                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                                <path d="M5 12l4 4L19 6"></path>
                                                            </svg>

                                                        </span>

                                                        <span class="permission-copy">

                                                            <strong>
                                                                {{ $permission->name }}
                                                            </strong>

                                                            @if (!empty($permission->description))

                                                                <small>
                                                                    {{ $permission->description }}
                                                                </small>

                                                            @endif

                                                            @if (!empty($permission->slug))

                                                                <code>
                                                                    {{ $permission->slug }}
                                                                </code>

                                                            @endif

                                                        </span>

                                                    </label>

                                                @endforeach

                                            </div>

                                        </div>

                                    @endforeach

                                </div>


                                @error('permissions')
                                    <span class="field-error permission-error">
                                        {{ $message }}
                                    </span>
                                @enderror

                                @error('permissions.*')
                                    <span class="field-error permission-error">
                                        {{ $message }}
                                    </span>
                                @enderror

                            @else

                                <div class="permissions-empty">

                                    <div class="empty-icon">

                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M12 8v4"></path>
                                            <path d="M12 16h.01"></path>
                                        </svg>

                                    </div>

                                    <div>

                                        <strong>
                                            No permissions available
                                        </strong>

                                        <p>
                                            Create permissions first before
                                            assigning them to this role.
                                        </p>

                                        @if (Route::has('permissions.index'))
                                            <a
                                                href="{{ route('permissions.index') }}"
                                            >
                                                View Permissions
                                            </a>
                                        @endif

                                    </div>

                                </div>

                            @endif

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        FORM ACTIONS
                    ----------------------------------------------------- --}}
                    <div class="bottom-actions">

                        <a
                            href="{{ route('roles.index') }}"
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

                            Create Role
                        </button>

                    </div>

                </div>


                {{-- ========================================================
                    SIDEBAR
                ========================================================= --}}
                <aside class="content-sidebar">

                    {{-- ----------------------------------------------------
                        ROLE PREVIEW
                    ----------------------------------------------------- --}}
                    <section class="side-panel preview-panel">

                        <div class="preview-icon">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                            </svg>

                        </div>

                        <h3 id="role-preview-name">
                            New Role
                        </h3>

                        <p id="role-preview-description">
                            Role description will appear here.
                        </p>

                        <div class="preview-status">
                            <span class="status-dot"></span>
                            <span id="role-preview-status">
                                Active
                            </span>
                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        ROLE DESIGN GUIDANCE
                    ----------------------------------------------------- --}}
                    <section class="side-panel">

                        <div class="side-panel-header">

                            <div class="side-panel-icon">

                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                </svg>

                            </div>

                            <div>

                                <h3>Role Design</h3>

                                <span>Recommended approach</span>

                            </div>

                        </div>

                        <div class="guidance-list">

                            <div class="guidance-item">

                                <span class="guidance-number">
                                    01
                                </span>

                                <div>
                                    <strong>
                                        Define responsibility
                                    </strong>

                                    <p>
                                        Give the role a clear business
                                        purpose.
                                    </p>
                                </div>

                            </div>


                            <div class="guidance-item">

                                <span class="guidance-number">
                                    02
                                </span>

                                <div>
                                    <strong>
                                        Limit permissions
                                    </strong>

                                    <p>
                                        Grant only the access required by
                                        the user's duties.
                                    </p>
                                </div>

                            </div>


                            <div class="guidance-item">

                                <span class="guidance-number">
                                    03
                                </span>

                                <div>
                                    <strong>
                                        Separate approvals
                                    </strong>

                                    <p>
                                        Payroll preparation and approval
                                        should normally be separated.
                                    </p>
                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- ----------------------------------------------------
                        PAYROLL SECURITY
                    ----------------------------------------------------- --}}
                    <section class="side-panel security-panel">

                        <div class="security-title">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3l8 4v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"></path>
                                <path d="M12 8v4"></path>
                                <path d="M12 16h.01"></path>
                            </svg>

                            Payroll Security
                        </div>

                        <p>
                            Avoid giving one role unrestricted access to
                            employee data, payroll calculation, approval,
                            payment preparation and statutory submission
                            unless the business specifically requires it.
                        </p>

                    </section>

                </aside>

            </div>

        </form>

    </div>


    {{-- ====================================================================
        JAVASCRIPT
    ===================================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const nameInput = document.getElementById('name');
            const descriptionInput = document.getElementById('description');
            const activeInput = document.querySelector(
                'input[name="is_active"]'
            );

            const previewName = document.getElementById(
                'role-preview-name'
            );

            const previewDescription = document.getElementById(
                'role-preview-description'
            );

            const previewStatus = document.getElementById(
                'role-preview-status'
            );

            const permissionCheckboxes = document.querySelectorAll(
                '.permission-checkbox'
            );

            function updatePreview() {

                if (nameInput && previewName) {
                    previewName.textContent =
                        nameInput.value.trim() || 'New Role';
                }

                if (descriptionInput && previewDescription) {
                    previewDescription.textContent =
                        descriptionInput.value.trim()
                        || 'Role description will appear here.';
                }

                if (activeInput && previewStatus) {
                    previewStatus.textContent =
                        activeInput.checked
                            ? 'Active'
                            : 'Inactive';
                }
            }


            function updatePermissionCount() {

                const counter = document.getElementById(
                    'selected-permission-count'
                );

                if (!counter) {
                    return;
                }

                const selected = document.querySelectorAll(
                    '.permission-checkbox:checked'
                ).length;

                counter.textContent = selected;

                document.querySelectorAll(
                    '.permission-option'
                ).forEach(function (option) {

                    const checkbox = option.querySelector(
                        '.permission-checkbox'
                    );

                    option.classList.toggle(
                        'selected',
                        checkbox && checkbox.checked
                    );

                });
            }


            if (nameInput) {
                nameInput.addEventListener(
                    'input',
                    updatePreview
                );
            }

            if (descriptionInput) {
                descriptionInput.addEventListener(
                    'input',
                    updatePreview
                );
            }

            if (activeInput) {
                activeInput.addEventListener(
                    'change',
                    updatePreview
                );
            }


            permissionCheckboxes.forEach(function (checkbox) {

                checkbox.addEventListener(
                    'change',
                    updatePermissionCount
                );

            });


            document.querySelectorAll(
                '.module-select-button'
            ).forEach(function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        const module = this.dataset.module;

                        const checkboxes =
                            document.querySelectorAll(
                                '.permission-option[data-module="' +
                                module +
                                '"] .permission-checkbox'
                            );

                        const allSelected =
                            Array.from(checkboxes).every(
                                checkbox => checkbox.checked
                            );

                        checkboxes.forEach(function (checkbox) {
                            checkbox.checked = !allSelected;
                        });

                        this.textContent =
                            allSelected
                                ? 'Select Group'
                                : 'Clear Group';

                        updatePermissionCount();
                    }
                );

            });


            updatePreview();
            updatePermissionCount();

        });


        function selectAllPermissions() {

            document.querySelectorAll(
                '.permission-checkbox'
            ).forEach(function (checkbox) {
                checkbox.checked = true;
            });

            document.querySelectorAll(
                '.module-select-button'
            ).forEach(function (button) {
                button.textContent = 'Clear Group';
            });

            updateRolePermissionState();
        }


        function clearAllPermissions() {

            document.querySelectorAll(
                '.permission-checkbox'
            ).forEach(function (checkbox) {
                checkbox.checked = false;
            });

            document.querySelectorAll(
                '.module-select-button'
            ).forEach(function (button) {
                button.textContent = 'Select Group';
            });

            updateRolePermissionState();
        }


        function updateRolePermissionState() {

            const checkboxes = document.querySelectorAll(
                '.permission-checkbox'
            );

            const counter = document.getElementById(
                'selected-permission-count'
            );

            if (counter) {
                counter.textContent =
                    document.querySelectorAll(
                        '.permission-checkbox:checked'
                    ).length;
            }

            document.querySelectorAll(
                '.permission-option'
            ).forEach(function (option) {

                const checkbox = option.querySelector(
                    '.permission-checkbox'
                );

                option.classList.toggle(
                    'selected',
                    checkbox && checkbox.checked
                );

            });
        }
    </script>


    {{-- ====================================================================
        STYLES
    ===================================================================== --}}
    <style>

        .kp-role-create {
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

        .kp-role-create *,
        .kp-role-create *::before,
        .kp-role-create *::after {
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

        .header-content {
            min-width: 0;
        }

        .eyebrow {
            margin-bottom: 6px;
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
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
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 15px;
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
            box-shadow: 0 4px 12px rgba(13, 65, 84, .15);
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
            font-size: 13px;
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
        }

        .alert ul {
            margin: 0;
            padding-left: 17px;
            line-height: 1.5;
        }

        .alert-danger {
            color: var(--kp-danger);
            background: var(--kp-danger-bg);
            border-color: #efc5c0;
        }

        /* ================================================================
           CONTENT GRID
        ================================================================ */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 305px;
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
        .form-group textarea {
            display: block;
            width: 100%;
            padding: 10px 12px;
            color: #304b55;
            background: #fff;
            border: 1px solid #cfdde1;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 15px;
            transition: .16s ease;
        }

        .form-group input {
            min-height: 44px;
        }

        .form-group textarea {
            min-height: 105px;
            resize: vertical;
            line-height: 1.5;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #a0adb1;
        }

        .form-group input:focus,
        .form-group textarea:focus {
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
           STATUS TOGGLE
        ================================================================ */

        .toggle-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            background: #f8fbfc;
            border: 1px solid #dce7ea;
            border-radius: 9px;
            cursor: pointer;
        }

        .toggle-option input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        .toggle-switch {
            position: relative;
            display: flex;
            align-items: center;
            flex: 0 0 auto;
            width: 43px;
            height: 24px;
            padding: 3px;
            background: #bdcbd0;
            border-radius: 999px;
            transition: .18s ease;
        }

        .toggle-switch span {
            width: 18px;
            height: 18px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 1px 4px rgba(0,0,0,.16);
            transition: .18s ease;
        }

        .toggle-option input:checked + .toggle-switch {
            background: var(--kp-primary);
        }

        .toggle-option input:checked + .toggle-switch span {
            transform: translateX(19px);
        }

        .toggle-content {
            min-width: 0;
        }

        .toggle-content strong {
            display: block;
            color: #3b5660;
            font-size: 14px;
            font-weight: 800;
        }

        .toggle-content small {
            display: block;
            margin-top: 2px;
            color: #829298;
            font-size: 12px;
        }

        /* ================================================================
           PERMISSIONS
        ================================================================ */

        .permission-header {
            align-items: flex-start;
        }

        .permission-tools {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .tool-button {
            min-height: 32px;
            padding: 6px 9px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #cbdde2;
            border-radius: 6px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
        }

        .tool-button:hover {
            background: var(--kp-primary-soft);
            border-color: #abc5cd;
        }

        .permission-summary {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding: 12px 13px;
            background: #f6fafb;
            border: 1px solid #d9e6ea;
            border-radius: 8px;
        }

        .permission-summary-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 35px;
            height: 35px;
            color: var(--kp-primary);
            background: #fff;
            border: 1px solid #d5e5e9;
            border-radius: 8px;
        }

        .permission-summary-icon svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .permission-summary > div:nth-child(2) {
            min-width: 0;
            flex: 1;
        }

        .permission-summary strong {
            display: block;
            color: #38535c;
            font-size: 13px;
            font-weight: 800;
        }

        .permission-summary span {
            display: block;
            margin-top: 2px;
            color: #7f9096;
            font-size: 11px;
            line-height: 1.4;
        }

        .permission-counter {
            flex: 0 0 auto;
            min-width: 64px;
            padding-left: 10px;
            border-left: 1px solid #dce7ea;
            text-align: center;
        }

        .permission-counter strong {
            margin: 0;
            color: var(--kp-primary);
            font-size: 19px;
        }

        .permission-counter span {
            margin: 0;
            font-size: 10px;
        }

        .permission-groups {
            display: grid;
            gap: 12px;
        }

        .permission-group {
            overflow: hidden;
            border: 1px solid #dce6e9;
            border-radius: 9px;
        }

        .permission-group-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 13px;
            background: #f8fafb;
            border-bottom: 1px solid #e3eaed;
        }

        .permission-group-header h3 {
            margin: 0;
            color: #3c5660;
            font-size: 14px;
            font-weight: 800;
        }

        .permission-group-header span {
            display: block;
            margin-top: 2px;
            color: #95a2a6;
            font-size: 10px;
        }

        .module-select-button {
            color: var(--kp-primary);
            background: transparent;
            border: 0;
            font-family: inherit;
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
        }

        .module-select-button:hover {
            text-decoration: underline;
        }

        .permission-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .permission-option {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            min-width: 0;
            padding: 12px;
            background: #fff;
            border-bottom: 1px solid #edf2f4;
            cursor: pointer;
            transition: .14s ease;
        }

        .permission-option:nth-child(odd) {
            border-right: 1px solid #edf2f4;
        }

        .permission-option:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        .permission-option:hover {
            background: #fbfdfe;
        }

        .permission-option.selected {
            background: #f4f9fa;
        }

        .permission-option input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        .permission-checkbox-ui {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 21px;
            height: 21px;
            margin-top: 1px;
            color: #fff;
            background: #fff;
            border: 1.5px solid #b9cbd0;
            border-radius: 5px;
            transition: .16s ease;
        }

        .permission-checkbox-ui svg {
            width: 13px;
            height: 13px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.3;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0;
        }

        .permission-option.selected .permission-checkbox-ui {
            color: #fff;
            background: var(--kp-primary);
            border-color: var(--kp-primary);
        }

        .permission-option.selected .permission-checkbox-ui svg {
            opacity: 1;
        }

        .permission-copy {
            min-width: 0;
        }

        .permission-copy strong {
            display: block;
            color: #405b64;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.35;
        }

        .permission-copy small {
            display: block;
            margin-top: 2px;
            color: #89989d;
            font-size: 10px;
            line-height: 1.35;
        }

        .permission-copy code {
            display: inline-block;
            max-width: 100%;
            margin-top: 4px;
            padding: 2px 4px;
            color: #8d9ba0;
            background: #f5f7f8;
            border-radius: 4px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 9px;
            overflow-wrap: anywhere;
        }

        .permission-error {
            margin-top: 10px;
        }

        .permissions-empty {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 15px;
            background: #fafcfd;
            border: 1px dashed #cbdadd;
            border-radius: 8px;
        }

        .empty-icon {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 38px;
            height: 38px;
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

        .permissions-empty strong {
            display: block;
            color: #405a63;
            font-size: 13px;
        }

        .permissions-empty p {
            margin: 3px 0 6px;
            color: #829197;
            font-size: 12px;
        }

        .permissions-empty a {
            color: var(--kp-primary);
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
        }

        .permissions-empty a:hover {
            text-decoration: underline;
        }

        /* ================================================================
           SIDEBAR
        ================================================================ */

        .side-panel {
            padding: 17px;
        }

        .preview-panel {
            display: flex;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .preview-icon {
            display: grid;
            place-items: center;
            width: 62px;
            height: 62px;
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
        }

        .preview-icon svg {
            width: 29px;
            height: 29px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .preview-panel h3 {
            margin: 0;
            color: #24424d;
            font-size: 18px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .preview-panel > p {
            min-height: 35px;
            margin: 5px 0 10px;
            color: #819197;
            font-size: 12px;
            line-height: 1.45;
        }

        .preview-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            color: var(--kp-success);
            background: var(--kp-success-bg);
            border: 1px solid #c7e6d6;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 800;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .side-panel-header {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding-bottom: 12px;
            margin-bottom: 4px;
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
           GUIDANCE
        ================================================================ */

        .guidance-list {
            display: grid;
            gap: 11px;
            padding-top: 8px;
        }

        .guidance-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .guidance-number {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 27px;
            height: 27px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border: 1px solid #d5e5ea;
            border-radius: 7px;
            font-size: 9px;
            font-weight: 850;
        }

        .guidance-item strong {
            display: block;
            color: #435d66;
            font-size: 12px;
            font-weight: 800;
        }

        .guidance-item p {
            margin: 2px 0 0;
            color: #819197;
            font-size: 11px;
            line-height: 1.45;
        }

        /* ================================================================
           SECURITY
        ================================================================ */

        .security-panel {
            background: #f7fbfc;
            border-color: #cfdee3;
        }

        .security-title {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--kp-primary);
            font-size: 14px;
            font-weight: 800;
        }

        .security-title svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .security-panel p {
            margin: 8px 0 0;
            color: #657a82;
            font-size: 12px;
            line-height: 1.55;
        }

        /* ================================================================
           BOTTOM ACTIONS
        ================================================================ */

        .bottom-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
        }

        /* ================================================================
           RESPONSIVE
        ================================================================ */

        @media (max-width: 1050px) {

            .content-grid {
                grid-template-columns: minmax(0, 1fr) 280px;
            }

            .permission-list {
                grid-template-columns: 1fr;
            }

            .permission-option:nth-child(odd) {
                border-right: 0;
            }

            .permission-option:nth-last-child(-n+2) {
                border-bottom: 1px solid #edf2f4;
            }

            .permission-option:last-child {
                border-bottom: 0;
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

            .preview-panel {
                grid-column: 1 / -1;
            }

            .security-panel {
                grid-column: 1 / -1;
            }

        }

        @media (max-width: 650px) {

            .kp-role-create {
                padding: 4px 0 25px;
            }

            .header-content h1 {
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

            .permission-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .permission-tools {
                width: 100%;
            }

            .permission-tools .tool-button {
                flex: 1;
            }

            .content-sidebar {
                grid-template-columns: 1fr;
            }

            .preview-panel,
            .security-panel {
                grid-column: auto;
            }

            .panel-header {
                padding: 16px 15px;
            }

            .form-body {
                padding: 16px 15px;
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