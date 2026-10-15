<x-app-layout title="My Profile">

    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #eaf3f6;
            --kp-border: #d9e5e9;
            --kp-text: #17313b;
            --kp-muted: #6b7d84;
            --kp-success: #16794c;
            --kp-danger: #b42318;
            --kp-white: #ffffff;
            --kp-shadow: 0 8px 24px rgba(13, 65, 84, .08);
            --kp-radius: 14px;
        }

        .kp-profile-page {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 18px 20px 30px;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 18px;
        }

        .kp-page-title-wrap {
            min-width: 0;
        }

        .kp-page-title {
            margin: 0;
            font-size: 24px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -.02em;
            color: var(--kp-primary-dark);
        }

        .kp-page-subtitle {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.45;
        }

        .kp-profile-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 18px;
            align-items: start;
        }

        .kp-main-column {
            display: grid;
            gap: 18px;
            min-width: 0;
        }

        .kp-sidebar-column {
            min-width: 0;
        }

        .kp-card {
            background: var(--kp-white);
            border: 1px solid var(--kp-border);
            border-radius: var(--kp-radius);
            box-shadow: var(--kp-shadow);
            overflow: hidden;
        }

        .kp-card-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--kp-border);
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                var(--kp-primary-soft) 100%
            );
        }

        .kp-card-title {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 18px;
            line-height: 1.3;
            font-weight: 750;
        }

        .kp-card-description {
            margin: 5px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-card-body {
            padding: 20px;
        }

        .kp-profile-summary {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px;
            background: linear-gradient(
                135deg,
                var(--kp-primary) 0%,
                var(--kp-primary-dark) 100%
            );
            color: #fff;
            border-radius: 14px;
            margin-bottom: 18px;
        }

        .kp-avatar {
            width: 58px;
            height: 58px;
            flex: 0 0 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .22);
            font-size: 21px;
            font-weight: 750;
        }

        .kp-profile-summary-content {
            min-width: 0;
        }

        .kp-profile-summary-name {
            margin: 0;
            font-size: 18px;
            font-weight: 750;
            line-height: 1.3;
        }

        .kp-profile-summary-email {
            margin: 3px 0 0;
            font-size: 15px;
            color: rgba(255, 255, 255, .78);
            overflow-wrap: anywhere;
        }

        .kp-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kp-info-item {
            min-width: 0;
            padding: 14px;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            background: #fbfdfe;
        }

        .kp-info-label {
            display: block;
            margin-bottom: 5px;
            color: var(--kp-muted);
            font-size: 14px;
            font-weight: 650;
        }

        .kp-info-value {
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .kp-help-list {
            display: grid;
            gap: 12px;
        }

        .kp-help-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 13px;
            border: 1px solid var(--kp-border);
            border-radius: 11px;
            background: #fbfdfe;
        }

        .kp-help-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--kp-primary-soft);
            color: var(--kp-primary);
        }

        .kp-help-content {
            min-width: 0;
        }

        .kp-help-title {
            margin: 0 0 2px;
            color: var(--kp-text);
            font-size: 15px;
            font-weight: 750;
        }

        .kp-help-text {
            margin: 0;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-danger-card {
            border-color: #f1d0cc;
        }

        .kp-danger-card .kp-card-header {
            background: #fff7f6;
            border-bottom-color: #f1d0cc;
        }

        .kp-danger-title {
            color: var(--kp-danger);
        }

        @media (max-width: 1050px) {
            .kp-profile-layout {
                grid-template-columns: 1fr;
            }

            .kp-sidebar-column {
                order: -1;
            }
        }

        @media (max-width: 700px) {
            .kp-profile-page {
                padding: 14px 12px 24px;
            }

            .kp-page-header {
                align-items: flex-start;
            }

            .kp-page-title {
                font-size: 21px;
            }

            .kp-page-subtitle {
                font-size: 15px;
            }

            .kp-card-header,
            .kp-card-body {
                padding: 16px;
            }

            .kp-info-grid {
                grid-template-columns: 1fr;
            }

            .kp-profile-summary {
                padding: 15px;
            }
        }
    </style>

    <div class="kp-profile-page">

        {{-- Page Header --}}
        <div class="kp-page-header">
            <div class="kp-page-title-wrap">
                <h1 class="kp-page-title">My Profile</h1>
                <p class="kp-page-subtitle">
                    Manage your personal information and account security.
                </p>
            </div>
        </div>

        <div class="kp-profile-layout">

            {{-- Main Content --}}
            <div class="kp-main-column">

                {{-- Profile Information --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <h2 class="kp-card-title">Profile Information</h2>
                        <p class="kp-card-description">
                            Update your name and email address associated with your payroll account.
                        </p>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-profile-summary">
                            <div class="kp-avatar">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>

                            <div class="kp-profile-summary-content">
                                <p class="kp-profile-summary-name">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="kp-profile-summary-email">
                                    {{ auth()->user()->email }}
                                </p>
                            </div>
                        </div>

                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                {{-- Password --}}
                <div class="kp-card">
                    <div class="kp-card-header">
                        <h2 class="kp-card-title">Update Password</h2>
                        <p class="kp-card-description">
                            Use a strong password to protect access to your payroll system.
                        </p>
                    </div>

                    <div class="kp-card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                {{-- Delete Account --}}
                <div class="kp-card kp-danger-card">
                    <div class="kp-card-header">
                        <h2 class="kp-card-title kp-danger-title">Delete Account</h2>
                        <p class="kp-card-description">
                            Permanently remove your account and associated personal access.
                        </p>
                    </div>

                    <div class="kp-card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>

            {{-- Right Sidebar --}}
            <aside class="kp-sidebar-column">

                <div class="kp-card">
                    <div class="kp-card-header">
                        <h2 class="kp-card-title">Account Overview</h2>
                        <p class="kp-card-description">
                            Your current account information.
                        </p>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-info-grid">

                            <div class="kp-info-item">
                                <span class="kp-info-label">Name</span>
                                <span class="kp-info-value">
                                    {{ auth()->user()->name }}
                                </span>
                            </div>

                            <div class="kp-info-item">
                                <span class="kp-info-label">Email</span>
                                <span class="kp-info-value">
                                    {{ auth()->user()->email }}
                                </span>
                            </div>

                            <div class="kp-info-item">
                                <span class="kp-info-label">Account ID</span>
                                <span class="kp-info-value">
                                    #{{ auth()->user()->id }}
                                </span>
                            </div>

                            <div class="kp-info-item">
                                <span class="kp-info-label">Member Since</span>
                                <span class="kp-info-value">
                                    {{ optional(auth()->user()->created_at)->format('d M Y') ?? '—' }}
                                </span>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="kp-card" style="margin-top: 18px;">
                    <div class="kp-card-header">
                        <h2 class="kp-card-title">Profile Security</h2>
                        <p class="kp-card-description">
                            Keep your payroll account secure.
                        </p>
                    </div>

                    <div class="kp-card-body">

                        <div class="kp-help-list">

                            <div class="kp-help-item">
                                <div class="kp-help-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor"
                                         stroke-width="2">
                                        <path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                                        <path d="M9 12l2 2 4-4"/>
                                    </svg>
                                </div>

                                <div class="kp-help-content">
                                    <p class="kp-help-title">Protect your password</p>
                                    <p class="kp-help-text">
                                        Use a unique password that is difficult for others to guess.
                                    </p>
                                </div>
                            </div>

                            <div class="kp-help-item">
                                <div class="kp-help-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor"
                                         stroke-width="2">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 8v4"/>
                                        <path d="M12 16h.01"/>
                                    </svg>
                                </div>

                                <div class="kp-help-content">
                                    <p class="kp-help-title">Keep information current</p>
                                    <p class="kp-help-text">
                                        Make sure your name and email address remain accurate.
                                    </p>
                                </div>
                            </div>

                            <div class="kp-help-item">
                                <div class="kp-help-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor"
                                         stroke-width="2">
                                        <rect x="4" y="10" width="16" height="10" rx="2"/>
                                        <path d="M8 10V7a4 4 0 018 0v3"/>
                                    </svg>
                                </div>

                                <div class="kp-help-content">
                                    <p class="kp-help-title">Payroll access</p>
                                    <p class="kp-help-text">
                                        Your permissions determine which payroll modules and actions you can access.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </aside>

        </div>

    </div>

</x-app-layout>