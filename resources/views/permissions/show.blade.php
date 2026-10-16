
<x-app-layout title="Permission Details" pageTitle="Permission Details">

    <div class="kp-permission-show-page">

        {{-- PAGE HEADER --}}
        <div class="kp-page-header">
            <div class="kp-heading">
                <div class="kp-eyebrow">ADMINISTRATION / ACCESS CONTROL</div>
                <h1>Permission Details</h1>
                <p>
                    Review this permission's configuration and the roles
                    associated with it.
                </p>
            </div>

            <div class="kp-header-actions">
                <a href="{{ route('permissions.index') }}" class="kp-btn kp-btn-light">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M9 12h12"/>
                    </svg>
                    Back to Permissions
                </a>
            </div>
        </div>

        {{-- PERMISSION SUMMARY --}}
        <section class="kp-panel kp-permission-hero">
            <div class="kp-hero-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3 20 7v5c0 5-3.4 8-8 9-4.6-1-8-4-8-9V7l8-4z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>

            <div class="kp-hero-content">
                <div class="kp-hero-eyebrow">PERMISSION RECORD</div>
                <h2>{{ $permission->name }}</h2>
                <p>{{ $permission->description ?: 'No description has been provided for this permission.' }}</p>

                <div class="kp-hero-badges">
                    @if ($permission->is_active)
                        <span class="kp-badge kp-badge-active">
                            <span class="kp-status-dot"></span> Active
                        </span>
                    @else
                        <span class="kp-badge kp-badge-inactive">
                            <span class="kp-status-dot"></span> Inactive
                        </span>
                    @endif

                    @if ($permission->is_system)
                        <span class="kp-badge kp-badge-system">System Permission</span>
                    @else
                        <span class="kp-badge kp-badge-standard">Standard Permission</span>
                    @endif
                </div>
            </div>
        </section>

        {{-- DETAILS --}}
        <section class="kp-panel">
            <div class="kp-panel-heading">
                <div>
                    <h2>Permission Information</h2>
                    <p>Recorded properties for this permission.</p>
                </div>
                <span class="kp-panel-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5M12 8h.01"/>
                    </svg>
                </span>
            </div>

            <div class="kp-details-grid">
                <div class="kp-detail-item">
                    <span class="kp-detail-label">Permission Name</span>
                    <span class="kp-detail-value">{{ $permission->name }}</span>
                </div>

                <div class="kp-detail-item">
                    <span class="kp-detail-label">Permission Slug</span>
                    <code class="kp-slug">{{ $permission->slug }}</code>
                </div>

                <div class="kp-detail-item">
                    <span class="kp-detail-label">Module</span>
                    <span class="kp-detail-value">
                        {{ $permission->module
                            ? \Illuminate\Support\Str::headline($permission->module)
                            : 'Unassigned' }}
                    </span>
                </div>

                <div class="kp-detail-item">
                    <span class="kp-detail-label">Action</span>
                    <span class="kp-detail-value">
                        {{ $permission->action
                            ? \Illuminate\Support\Str::headline($permission->action)
                            : 'Not specified' }}
                    </span>
                </div>

                <div class="kp-detail-item">
                    <span class="kp-detail-label">Permission Type</span>
                    <span class="kp-detail-value">
                        {{ $permission->is_system ? 'System permission' : 'Standard permission' }}
                    </span>
                </div>

                <div class="kp-detail-item">
                    <span class="kp-detail-label">Status</span>
                    <span class="kp-detail-value">
                        {{ $permission->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <div class="kp-detail-item kp-detail-full">
                    <span class="kp-detail-label">Description</span>
                    <span class="kp-detail-value kp-description-value">
                        {{ $permission->description ?: 'No description provided.' }}
                    </span>
                </div>

                <div class="kp-detail-item">
                    <span class="kp-detail-label">Created</span>
                    <span class="kp-detail-value">
                        {{ $permission->created_at?->format('d M Y, H:i') ?? 'Not available' }}
                    </span>
                </div>

                <div class="kp-detail-item">
                    <span class="kp-detail-label">Last Updated</span>
                    <span class="kp-detail-value">
                        {{ $permission->updated_at?->format('d M Y, H:i') ?? 'Not available' }}
                    </span>
                </div>
            </div>
        </section>

        {{-- ASSOCIATED ROLES --}}
        <section class="kp-panel">
            <div class="kp-panel-heading kp-roles-heading">
                <div>
                    <h2>Associated Roles</h2>
                    <p>Roles currently linked to this permission.</p>
                </div>
                <span class="kp-role-count">
                    {{ number_format($roles->count()) }}
                    {{ \Illuminate\Support\Str::plural('role', $roles->count()) }}
                </span>
            </div>

            @if ($roles->isNotEmpty())
                <div class="kp-associated-roles">
                    @foreach ($roles as $role)
                        <div class="kp-role-card">
                            <span class="kp-role-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M19 8v6M22 11h-6"/>
                                </svg>
                            </span>

                            <div class="kp-role-content">
                                <strong>{{ $role->name }}</strong>
                                <span>
                                    {{ $role->description ?: 'Role assigned to this permission.' }}
                                </span>
                            </div>

                            @if (Route::has('roles.show'))
                                <a
                                    href="{{ route('roles.show', $role) }}"
                                    class="kp-view-link"
                                >
                                    View Role
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12h14M13 6l6 6-6 6"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="kp-empty-state">
                    <span class="kp-empty-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M19 8v6M22 11h-6"/>
                        </svg>
                    </span>
                    <strong>No roles are associated</strong>
                    <p>
                        This permission is not currently linked to any roles.
                    </p>
                    @if (Route::has('roles.index'))
                        <a href="{{ route('roles.index') }}" class="kp-btn kp-btn-primary">
                            View Roles
                        </a>
                    @endif
                </div>
            @endif
        </section>

        <div class="kp-information-note">
            <span class="kp-note-icon" aria-hidden="true">i</span>
            <p>
                <strong>Access-control information:</strong>
                This page is for viewing permission details. Use the existing
                role-management process to review or change role assignments.
            </p>
        </div>
    </div>

    <style>
        .kp-permission-show-page {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 0 0 24px;
            color: #24353b;
            font-size: 16px;
        }

        .kp-permission-show-page *,
        .kp-permission-show-page *::before,
        .kp-permission-show-page *::after {
            box-sizing: border-box;
        }

        .kp-permission-show-page svg {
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

        .kp-heading h1 {
            margin: 0;
            color: #0d4154;
            font-size: 28px;
            font-weight: 800;
            line-height: 1.25;
        }

        .kp-eyebrow {
            margin-bottom: 5px;
            color: #547580;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .kp-heading p {
            margin: 7px 0 0;
            color: #687b82;
            font-size: 16px;
            line-height: 1.55;
        }

        .kp-header-actions {
            display: flex;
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
            text-decoration: none;
            cursor: pointer;
        }

        .kp-btn-primary {
            background: #0d4154;
            color: #fff;
        }

        .kp-btn-primary:hover {
            background: #083544;
            color: #fff;
        }

        .kp-btn-light {
            border-color: #d8e3e7;
            background: #fff;
            color: #294b57;
        }

        .kp-btn-light:hover {
            background: #f0f6f8;
        }

        .kp-panel {
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid #dfe7ea;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 5px 18px rgba(23, 54, 65, .04);
        }

        .kp-permission-hero {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 24px;
            border-color: #d8e7ec;
            background: linear-gradient(120deg, #fff 45%, #edf6f8);
        }

        .kp-hero-icon {
            display: grid;
            place-items: center;
            width: 62px;
            height: 62px;
            flex-shrink: 0;
            border: 1px solid #d3e6ec;
            border-radius: 15px;
            background: #e3f0f4;
            color: #0d5268;
        }

        .kp-hero-icon svg {
            width: 31px;
            height: 31px;
        }

        .kp-hero-content {
            min-width: 0;
        }

        .kp-hero-eyebrow {
            margin-bottom: 4px;
            color: #64808a;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .kp-hero-content h2 {
            margin: 0;
            color: #173f4d;
            font-size: 23px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-hero-content p {
            margin: 8px 0 13px;
            color: #687b82;
            font-size: 16px;
            line-height: 1.6;
        }

        .kp-hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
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

        .kp-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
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

        .kp-details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0;
            padding: 6px 20px;
        }

        .kp-detail-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            padding: 15px 12px;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-detail-item:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        .kp-detail-full {
            grid-column: 1 / -1;
        }

        .kp-detail-label {
            color: #718188;
            font-size: 13px;
            font-weight: 700;
        }

        .kp-detail-value {
            color: #29444e;
            font-size: 16px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .kp-description-value {
            font-weight: 400;
            line-height: 1.6;
        }

        .kp-slug {
            align-self: flex-start;
            max-width: 100%;
            padding: 5px 8px;
            overflow-wrap: anywhere;
            border: 1px solid #dfe8eb;
            border-radius: 6px;
            background: #f4f8f9;
            color: #285968;
            font-size: 14px;
        }

        .kp-role-count {
            padding: 6px 10px;
            border: 1px solid #dce9ed;
            border-radius: 20px;
            background: #edf5f7;
            color: #245667;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .kp-associated-roles {
            padding: 8px 20px;
        }

        .kp-role-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid #edf1f3;
        }

        .kp-role-card:last-child {
            border-bottom: 0;
        }

        .kp-role-icon {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #eaf3f6;
            color: #0d5268;
        }

        .kp-role-content {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .kp-role-content strong {
            color: #29444e;
            font-size: 16px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kp-role-content span {
            color: #78888e;
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-view-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            flex-shrink: 0;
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
            background: #edf5f7;
        }

        .kp-view-link svg {
            width: 16px;
            height: 16px;
        }

        .kp-empty-state {
            display: flex;
            align-items: center;
            flex-direction: column;
            gap: 9px;
            padding: 38px 20px;
            text-align: center;
        }

        .kp-empty-icon {
            display: grid;
            place-items: center;
            width: 52px;
            height: 52px;
            margin-bottom: 3px;
            border-radius: 14px;
            background: #edf4f6;
            color: #47717e;
        }

        .kp-empty-state strong {
            color: #244652;
            font-size: 17px;
        }

        .kp-empty-state p {
            margin: 0 0 7px;
            color: #78888e;
            font-size: 15px;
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

        @media (max-width: 700px) {
            .kp-page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-heading h1 {
                font-size: 25px;
            }

            .kp-permission-hero {
                padding: 17px;
            }

            .kp-details-grid {
                grid-template-columns: 1fr;
                padding: 5px 14px;
            }

            .kp-detail-item,
            .kp-detail-item:nth-last-child(-n+2) {
                border-bottom: 1px solid #edf1f3;
            }

            .kp-detail-item:last-child {
                border-bottom: 0;
            }

            .kp-detail-full {
                grid-column: auto;
            }

            .kp-role-card {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .kp-role-content {
                flex-basis: calc(100% - 60px);
            }

            .kp-role-card .kp-view-link {
                margin-left: 56px;
            }
        }

        @media (max-width: 430px) {
            .kp-permission-hero {
                flex-direction: column;
            }

            .kp-roles-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .kp-header-actions,
            .kp-header-actions .kp-btn {
                width: 100%;
            }
        }
    </style>

</x-app-layout>
