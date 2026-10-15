<x-app-layout title="Edit Role" pageTitle="Edit Role">

    <div class="kp-role-edit">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="header-left">

                <a href="{{ route('roles.show', $role) }}" class="back-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    Role Details
                </a>

                <div class="eyebrow">
                    ADMINISTRATION / USERS & ROLES
                </div>

                <h1>Edit Role</h1>

                <p>
                    Update the role name, description, status and permissions assigned
                    to this access profile.
                </p>

            </div>

            <div class="header-actions">

                <a href="{{ route('roles.show', $role) }}" class="btn btn-light">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    Cancel
                </a>

                <button type="submit" form="role-form" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                    Save Changes
                </button>

            </div>

        </div>


        {{-- ================================================================
            ALERTS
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
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>

                <div>
                    <strong>Action blocked</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error validation-alert">

                <div class="alert-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>

                <div>
                    <strong>Please correct the following:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            </div>
        @endif


        @php
            $assignedPermissionIds = collect($assignedPermissionIds ?? $role->permissions->pluck('id'))
                ->map(fn ($id) => (int) $id)
                ->all();

            $permissionGroups = collect($permissions ?? [])
                ->groupBy(fn ($permission) => $permission->module ?: 'General');
        @endphp


        {{-- ================================================================
            FORM
        ================================================================= --}}
        <form
            id="role-form"
            method="POST"
            action="{{ route('roles.update', $role) }}"
        >
            @csrf
            @method('PUT')

            <div class="content-grid">

                {{-- ========================================================
                    MAIN COLUMN
                ========================================================= --}}
                <div class="main-column">

                    {{-- Role Information --}}
                    <section class="panel">

                        <div class="panel-header">

                            <div>
                                <span class="panel-eyebrow">ROLE CONFIGURATION</span>
                                <h2>Role Information</h2>
                                <p>
                                    Define the identity and purpose of this access role.
                                </p>
                            </div>

                            <div class="panel-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                                    <path d="M9 12l2 2 4-4"/>
                                </svg>
                            </div>

                        </div>


                        <div class="form-grid">

                            {{-- Role Name --}}
                            <div class="field">

                                <label for="name">
                                    Role Name
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $role->name) }}"
                                    class="@error('name') input-error @enderror"
                                    placeholder="e.g. Payroll Manager"
                                    maxlength="255"
                                    required
                                >

                                @error('name')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror

                            </div>


                            {{-- Slug --}}
                            <div class="field">

                                <label for="slug">
                                    Role Slug
                                </label>

                                <input
                                    type="text"
                                    id="slug"
                                    name="slug"
                                    value="{{ old('slug', $role->slug) }}"
                                    class="@error('slug') input-error @enderror"
                                    placeholder="e.g. payroll-manager"
                                    maxlength="255"
                                >

                                <span class="field-help">
                                    Used internally to identify the role.
                                </span>

                                @error('slug')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror

                            </div>


                            {{-- Description --}}
                            <div class="field field-full">

                                <label for="description">
                                    Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    maxlength="1000"
                                    class="@error('description') input-error @enderror"
                                    placeholder="Describe what this role is responsible for..."
                                >{{ old('description', $role->description) }}</textarea>

                                <span class="field-help">
                                    Explain the purpose and access level of this role.
                                </span>

                                @error('description')
                                    <span class="field-error">{{ $message }}</span>
                                @enderror

                            </div>

                        </div>

                    </section>


                    {{-- Role Status --}}
                    <section class="panel">

                        <div class="panel-header">

                            <div>
                                <span class="panel-eyebrow">AVAILABILITY</span>
                                <h2>Role Status</h2>
                                <p>
                                    Control whether this role can be assigned to users.
                                </p>
                            </div>

                            <div class="panel-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8 12l2.5 2.5L16 9"/>
                                </svg>
                            </div>

                        </div>


                        @if($role->is_system)

                            <div class="system-role-notice">

                                <div class="notice-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="11" width="18" height="10" rx="2"/>
                                        <path d="M7 11V7a5 5 0 0110 0v4"/>
                                    </svg>
                                </div>

                                <div>
                                    <strong>Protected System Role</strong>
                                    <p>
                                        This is a system role created for the payroll
                                        application's core security structure. Its
                                        protected status cannot be changed here.
                                    </p>
                                </div>

                            </div>

                        @else

                            <label class="toggle-card" for="is_active">

                                <div class="toggle-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M8 12l2.5 2.5L16 9"/>
                                    </svg>
                                </div>

                                <div class="toggle-content">
                                    <strong>Active Role</strong>
                                    <span>
                                        Allow this role to be assigned to user accounts.
                                    </span>
                                </div>

                                <div class="switch">

                                    <input
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', $role->is_active) ? 'checked' : '' }}
                                    >

                                    <span class="slider"></span>

                                </div>

                            </label>

                        @endif

                    </section>


                    {{-- Permissions --}}
                    <section class="panel">

                        <div class="panel-header permission-header">

                            <div>
                                <span class="panel-eyebrow">ACCESS CONTROL</span>
                                <h2>Role Permissions</h2>
                                <p>
                                    Select the application actions users assigned to this
                                    role are allowed to perform.
                                </p>
                            </div>

                            <div class="permission-counter">
                                <strong id="selectedPermissionCount">
                                    {{ count($assignedPermissionIds) }}
                                </strong>
                                <span>selected</span>
                            </div>

                        </div>


                        @if($permissionGroups->isNotEmpty())

                            {{-- Permission Controls --}}
                            <div class="permission-toolbar">

                                <div class="toolbar-summary">

                                    <div class="toolbar-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="11" width="18" height="10" rx="2"/>
                                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $permissions->count() }}
                                            available permissions
                                        </strong>

                                        <span>
                                            Choose only the access required for this role.
                                        </span>
                                    </div>

                                </div>

                                <div class="toolbar-actions">

                                    <button
                                        type="button"
                                        class="tool-btn"
                                        id="selectAllPermissions"
                                    >
                                        Select All
                                    </button>

                                    <button
                                        type="button"
                                        class="tool-btn secondary"
                                        id="clearAllPermissions"
                                    >
                                        Clear All
                                    </button>

                                </div>

                            </div>


                            {{-- Permission Groups --}}
                            <div class="permission-groups">

                                @foreach($permissionGroups as $module => $modulePermissions)

                                    <div class="permission-group">

                                        <div class="permission-group-header">

                                            <div class="module-heading">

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

                                            <div class="module-actions">

                                                <button
                                                    type="button"
                                                    class="module-btn select-module"
                                                    data-module="{{ Str::slug($module) }}"
                                                >
                                                    Select
                                                </button>

                                                <button
                                                    type="button"
                                                    class="module-btn clear-module"
                                                    data-module="{{ Str::slug($module) }}"
                                                >
                                                    Clear
                                                </button>

                                            </div>

                                        </div>


                                        <div class="permission-list">

                                            @foreach($modulePermissions as $permission)

                                                @php
                                                    $permissionChecked = in_array(
                                                        (int) $permission->id,
                                                        $assignedPermissionIds,
                                                        true
                                                    );
                                                @endphp

                                                <label
                                                    class="permission-item {{ $permissionChecked ? 'selected' : '' }}"
                                                    data-module="{{ Str::slug($module) }}"
                                                >

                                                    <input
                                                        type="checkbox"
                                                        class="permission-checkbox"
                                                        name="permissions[]"
                                                        value="{{ $permission->id }}"
                                                        {{ $permissionChecked ? 'checked' : '' }}
                                                    >

                                                    <span class="permission-check">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="M20 6L9 17l-5-5"/>
                                                        </svg>
                                                    </span>

                                                    <span class="permission-content">

                                                        <strong>
                                                            {{ $permission->name }}
                                                        </strong>

                                                        @if($permission->description)
                                                            <span>
                                                                {{ $permission->description }}
                                                            </span>
                                                        @endif

                                                        @if($permission->slug)
                                                            <small>
                                                                {{ $permission->slug }}
                                                            </small>
                                                        @endif

                                                    </span>

                                                </label>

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

                                <h3>No permissions available</h3>

                                <p>
                                    There are currently no permissions configured in the
                                    payroll system. Create permissions first before
                                    assigning access to this role.
                                </p>

                                @if(Route::has('permissions.index'))
                                    <a href="{{ route('permissions.index') }}" class="btn btn-light">
                                        View Permissions
                                    </a>
                                @endif

                            </div>

                        @endif

                    </section>

                </div>


                {{-- ========================================================
                    SIDE COLUMN
                ========================================================= --}}
                <aside class="side-column">

                    {{-- Live Preview --}}
                    <section class="side-card">

                        <div class="side-card-header">

                            <div class="side-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </div>

                            <div>
                                <span>LIVE PREVIEW</span>
                                <h3>Role Profile</h3>
                            </div>

                        </div>


                        <div class="role-preview">

                            <div class="preview-avatar">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 3l8 4v5c0 5-3.4 8.7-8 10-4.6-1.3-8-5-8-10V7l8-4z"/>
                                    <path d="M9 12l2 2 4-4"/>
                                </svg>
                            </div>

                            <strong id="previewName">
                                {{ $role->name }}
                            </strong>

                            <span id="previewSlug">
                                {{ $role->slug }}
                            </span>

                            <div class="preview-status">
                                <span class="preview-status-dot"></span>
                                <span id="previewStatus">
                                    {{ $role->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                        </div>

                    </section>


                    {{-- Role Information --}}
                    <section class="side-card">

                        <div class="side-card-header">

                            <div class="side-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 16v-4"/>
                                    <path d="M12 8h.01"/>
                                </svg>
                            </div>

                            <div>
                                <span>ROLE GUIDANCE</span>
                                <h3>Access Design</h3>
                            </div>

                        </div>

                        <ul class="guidance-list">

                            <li>
                                <span class="guide-number">01</span>
                                <span>
                                    Give users only the permissions required for their
                                    responsibilities.
                                </span>
                            </li>

                            <li>
                                <span class="guide-number">02</span>
                                <span>
                                    Separate payroll preparation, approval and posting
                                    responsibilities where possible.
                                </span>
                            </li>

                            <li>
                                <span class="guide-number">03</span>
                                <span>
                                    Avoid granting sensitive salary and employee
                                    permissions unnecessarily.
                                </span>
                            </li>

                            <li>
                                <span class="guide-number">04</span>
                                <span>
                                    Review role access whenever an employee changes
                                    responsibilities.
                                </span>
                            </li>

                        </ul>

                    </section>


                    {{-- Current Assignment --}}
                    <section class="side-card">

                        <div class="side-card-header">

                            <div class="side-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 00-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 010 7.75"/>
                                </svg>
                            </div>

                            <div>
                                <span>CURRENT ASSIGNMENT</span>
                                <h3>Role Usage</h3>
                            </div>

                        </div>

                        <div class="usage-stat">

                            <strong>
                                {{ $role->users_count ?? $role->users()->count() }}
                            </strong>

                            <span>
                                {{ Str::plural('user', $role->users_count ?? $role->users()->count()) }}
                                currently assigned
                            </span>

                        </div>

                        <a href="{{ route('roles.show', $role) }}" class="view-role-link">
                            View Role Details
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14"/>
                                <path d="M13 6l6 6-6 6"/>
                            </svg>
                        </a>

                    </section>


                    {{-- Security Note --}}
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
                                Changes to permissions can immediately change what
                                users can view, calculate, approve or post in payroll.
                                Review access carefully before saving.
                            </p>
                        </div>

                    </section>

                </aside>

            </div>

        </form>

    </div>


    {{-- ================================================================
        STYLES
    ================================================================= --}}
    <style>

        .kp-role-edit {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #dce5e9;
            --kp-text: #18323d;
            --kp-muted: #6b7c84;

            width: 100%;
            max-width: none;
            padding: 0 18px 40px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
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

        .page-header h1 {
            margin: 5px 0 0;
            font-size: 26px;
            line-height: 1.2;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .page-header p {
            max-width: 760px;
            margin: 8px 0 0;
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
            border-color: var(--kp-primary);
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

        .validation-alert ul {
            margin: 7px 0 0;
            padding-left: 18px;
        }

        .validation-alert li {
            margin: 3px 0;
            font-size: 13px;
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
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding-bottom: 15px;
            margin-bottom: 18px;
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

        .panel-icon {
            width: 37px;
            height: 37px;
            flex: 0 0 37px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .panel-icon svg {
            width: 19px;
            height: 19px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .field {
            min-width: 0;
        }

        .field-full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #304953;
            font-size: 13px;
            font-weight: 800;
        }

        .required {
            color: #bd4138;
        }

        .field input,
        .field textarea {
            display: block;
            width: 100%;
            border: 1px solid #cfdde2;
            border-radius: 9px;
            background: #fff;
            color: var(--kp-text);
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: .18s ease;
            box-sizing: border-box;
        }

        .field input {
            height: 43px;
            padding: 10px 12px;
        }

        .field textarea {
            min-height: 105px;
            padding: 11px 12px;
            resize: vertical;
            line-height: 1.5;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .09);
        }

        .field input.input-error,
        .field textarea.input-error {
            border-color: #c54b43;
        }

        .field-help {
            display: block;
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 11px;
            line-height: 1.4;
        }

        .field-error {
            display: block;
            margin-top: 5px;
            color: #b23b33;
            font-size: 12px;
            font-weight: 600;
        }

        .system-role-notice {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px;
            border: 1px solid #cddfe5;
            border-radius: 10px;
            background: var(--kp-primary-soft);
        }

        .notice-icon {
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: var(--kp-primary);
            background: #fff;
        }

        .notice-icon svg {
            width: 18px;
            height: 18px;
        }

        .system-role-notice strong {
            display: block;
            font-size: 14px;
        }

        .system-role-notice p {
            margin: 4px 0 0;
            color: #5f737b;
            font-size: 13px;
            line-height: 1.55;
        }

        .toggle-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px;
            border: 1px solid #dce6e9;
            border-radius: 10px;
            background: #f9fbfc;
            cursor: pointer;
        }

        .toggle-card:hover {
            border-color: #bdd0d7;
        }

        .toggle-icon {
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            display: grid;
            place-items: center;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            border-radius: 9px;
        }

        .toggle-icon svg {
            width: 20px;
            height: 20px;
        }

        .toggle-content {
            flex: 1;
            min-width: 0;
        }

        .toggle-content strong,
        .toggle-content span {
            display: block;
        }

        .toggle-content strong {
            font-size: 14px;
        }

        .toggle-content span {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .switch {
            position: relative;
            width: 47px;
            height: 26px;
            flex: 0 0 47px;
        }

        .switch input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .slider {
            position: absolute;
            inset: 0;
            border-radius: 999px;
            background: #c7d3d8;
            transition: .2s ease;
        }

        .slider::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.18);
            transition: .2s ease;
        }

        .switch input:checked + .slider {
            background: var(--kp-primary);
        }

        .switch input:checked + .slider::after {
            transform: translateX(21px);
        }

        .permission-header {
            align-items: center;
        }

        .permission-counter {
            display: flex;
            align-items: baseline;
            gap: 5px;
            padding: 7px 10px;
            border-radius: 8px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
            white-space: nowrap;
        }

        .permission-counter strong {
            font-size: 18px;
        }

        .permission-counter span {
            font-size: 11px;
            font-weight: 700;
        }

        .permission-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 14px;
            padding: 12px;
            border: 1px solid #e1eaed;
            border-radius: 10px;
            background: #f7fafb;
        }

        .toolbar-summary {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .toolbar-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: var(--kp-primary);
            background: #fff;
        }

        .toolbar-icon svg {
            width: 17px;
            height: 17px;
        }

        .toolbar-summary strong,
        .toolbar-summary span {
            display: block;
        }

        .toolbar-summary strong {
            font-size: 13px;
        }

        .toolbar-summary span {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 11px;
        }

        .toolbar-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }

        .tool-btn,
        .module-btn {
            border: 1px solid #ccdce1;
            border-radius: 7px;
            background: #fff;
            color: var(--kp-primary);
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
        }

        .tool-btn {
            padding: 7px 10px;
        }

        .tool-btn.secondary {
            color: #60727a;
        }

        .tool-btn:hover,
        .module-btn:hover {
            border-color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .permission-groups {
            display: grid;
            gap: 12px;
        }

        .permission-group {
            overflow: hidden;
            border: 1px solid #e0e9ec;
            border-radius: 10px;
        }

        .permission-group-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 13px;
            background: #f6f9fa;
            border-bottom: 1px solid #e0e9ec;
        }

        .module-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .module-icon {
            width: 31px;
            height: 31px;
            flex: 0 0 31px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .module-icon svg {
            width: 16px;
            height: 16px;
        }

        .module-heading strong,
        .module-heading span {
            display: block;
        }

        .module-heading strong {
            font-size: 14px;
        }

        .module-heading span {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 11px;
        }

        .module-actions {
            display: flex;
            gap: 5px;
            flex-shrink: 0;
        }

        .module-btn {
            padding: 5px 8px;
        }

        .permission-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .permission-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border-bottom: 1px solid #edf1f3;
            cursor: pointer;
            transition: .15s ease;
        }

        .permission-item:nth-child(odd) {
            border-right: 1px solid #edf1f3;
        }

        .permission-item:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        .permission-item:hover {
            background: #f9fbfc;
        }

        .permission-item.selected {
            background: #f1f8fa;
        }

        .permission-checkbox {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .permission-check {
            width: 23px;
            height: 23px;
            flex: 0 0 23px;
            display: grid;
            place-items: center;
            margin-top: 1px;
            border: 1.5px solid #bdcdd2;
            border-radius: 6px;
            color: transparent;
            background: #fff;
            transition: .16s ease;
        }

        .permission-check svg {
            width: 14px;
            height: 14px;
        }

        .permission-checkbox:checked + .permission-check {
            border-color: var(--kp-primary);
            color: #fff;
            background: var(--kp-primary);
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
            font-size: 13px;
        }

        .permission-content span {
            margin-top: 2px;
            color: var(--kp-muted);
            font-size: 11px;
            line-height: 1.45;
        }

        .permission-content small {
            margin-top: 4px;
            color: #7b8c93;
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
            max-width: 550px;
            margin: 7px auto 15px;
            color: var(--kp-muted);
            font-size: 13px;
            line-height: 1.55;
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
            border-radius: 9px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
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

        .role-preview {
            padding: 18px 12px;
            text-align: center;
            border: 1px solid #e2eaed;
            border-radius: 10px;
            background: #f8fafb;
        }

        .preview-avatar {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin: 0 auto 10px;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(145deg, var(--kp-primary), #17647d);
            box-shadow: 0 5px 0 rgba(13,65,84,.12);
        }

        .preview-avatar svg {
            width: 25px;
            height: 25px;
        }

        .role-preview > strong,
        .role-preview > span {
            display: block;
        }

        .role-preview > strong {
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .role-preview > span {
            margin-top: 4px;
            color: var(--kp-muted);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .preview-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding: 5px 9px;
            border-radius: 999px;
            color: #287746;
            background: #eaf7ef;
            font-size: 11px;
            font-weight: 800;
        }

        .preview-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .guidance-list {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .guidance-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #53666e;
            font-size: 12px;
            line-height: 1.5;
        }

        .guide-number {
            width: 23px;
            height: 23px;
            flex: 0 0 23px;
            display: grid;
            place-items: center;
            border-radius: 7px;
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
            font-size: 9px;
            font-weight: 900;
        }

        .usage-stat {
            padding: 14px;
            border-radius: 9px;
            background: #f7fafb;
            text-align: center;
        }

        .usage-stat strong {
            display: block;
            color: var(--kp-primary);
            font-size: 27px;
            line-height: 1;
        }

        .usage-stat span {
            display: block;
            margin-top: 5px;
            color: var(--kp-muted);
            font-size: 12px;
        }

        .view-role-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 10px;
            padding: 9px 0 0;
            color: var(--kp-primary);
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
        }

        .view-role-link svg {
            width: 15px;
            height: 15px;
        }

        .security-note {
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

            .kp-role-edit {
                padding: 0 10px 30px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field-full {
                grid-column: auto;
            }

            .permission-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .toolbar-actions {
                width: 100%;
            }

            .toolbar-actions .tool-btn {
                flex: 1;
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

            .module-actions {
                display: none;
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


    {{-- ================================================================
        JAVASCRIPT
    ================================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const roleName = document.getElementById('name');
            const roleSlug = document.getElementById('slug');
            const activeCheckbox = document.getElementById('is_active');

            const previewName = document.getElementById('previewName');
            const previewSlug = document.getElementById('previewSlug');
            const previewStatus = document.getElementById('previewStatus');

            const permissionCheckboxes = Array.from(
                document.querySelectorAll('.permission-checkbox')
            );

            const selectedCount = document.getElementById(
                'selectedPermissionCount'
            );

            function updatePreview() {

                if (roleName && previewName) {
                    previewName.textContent =
                        roleName.value.trim() || 'Role Name';
                }

                if (roleSlug && previewSlug) {
                    previewSlug.textContent =
                        roleSlug.value.trim() || 'role-slug';
                }

                if (activeCheckbox && previewStatus) {
                    previewStatus.textContent =
                        activeCheckbox.checked ? 'Active' : 'Inactive';

                    const wrapper = previewStatus.closest('.preview-status');

                    if (wrapper) {
                        wrapper.style.color =
                            activeCheckbox.checked ? '#287746' : '#a33c34';

                        wrapper.style.background =
                            activeCheckbox.checked ? '#eaf7ef' : '#fceeed';
                    }
                }
            }


            function updatePermissionCount() {

                const count = permissionCheckboxes.filter(
                    checkbox => checkbox.checked
                ).length;

                if (selectedCount) {
                    selectedCount.textContent = count;
                }

                permissionCheckboxes.forEach(function (checkbox) {

                    const item = checkbox.closest('.permission-item');

                    if (!item) {
                        return;
                    }

                    item.classList.toggle(
                        'selected',
                        checkbox.checked
                    );

                });
            }


            function setModulePermissions(module, checked) {

                permissionCheckboxes.forEach(function (checkbox) {

                    const item = checkbox.closest('.permission-item');

                    if (!item) {
                        return;
                    }

                    if (item.dataset.module === module) {
                        checkbox.checked = checked;
                    }

                });

                updatePermissionCount();
            }


            if (roleName) {
                roleName.addEventListener('input', updatePreview);
            }

            if (roleSlug) {
                roleSlug.addEventListener('input', updatePreview);
            }

            if (activeCheckbox) {
                activeCheckbox.addEventListener('change', updatePreview);
            }


            permissionCheckboxes.forEach(function (checkbox) {
                checkbox.addEventListener(
                    'change',
                    updatePermissionCount
                );
            });


            const selectAll = document.getElementById(
                'selectAllPermissions'
            );

            const clearAll = document.getElementById(
                'clearAllPermissions'
            );


            if (selectAll) {

                selectAll.addEventListener('click', function () {

                    permissionCheckboxes.forEach(function (checkbox) {
                        checkbox.checked = true;
                    });

                    updatePermissionCount();
                });

            }


            if (clearAll) {

                clearAll.addEventListener('click', function () {

                    permissionCheckboxes.forEach(function (checkbox) {
                        checkbox.checked = false;
                    });

                    updatePermissionCount();
                });

            }


            document.querySelectorAll('.select-module').forEach(
                function (button) {

                    button.addEventListener('click', function () {

                        setModulePermissions(
                            button.dataset.module,
                            true
                        );

                    });

                }
            );


            document.querySelectorAll('.clear-module').forEach(
                function (button) {

                    button.addEventListener('click', function () {

                        setModulePermissions(
                            button.dataset.module,
                            false
                        );

                    });

                }
            );


            updatePreview();
            updatePermissionCount();

        });
    </script>

</x-app-layout>