<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $appName = config('app.name', 'Dieterai Payroll');
        $currentPageTitle = $pageTitle ?? $title ?? 'Dashboard';
    @endphp

    <title>{{ $currentPageTitle }} | {{ $appName }}</title>

    {{-- Restore sidebar state before the page is painted. --}}
    <script>
        (function () {
            try {
                if (localStorage.getItem('dieteraiPayrollSidebarCollapsed') === 'true') {
                    document.documentElement.classList.add('kp-sidebar-collapsed');
                }
            } catch (error) {
                // Continue normally if browser storage is unavailable.
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800"
        rel="stylesheet"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')

    <style>
        :root {
            color-scheme: light;

            --kp-theme: #0d4154;
            --kp-theme-dark: #083544;
            --kp-theme-light: #eaf3f6;

            --kp-sidebar-width: 252px;
            --kp-sidebar-collapsed: 76px;
            --kp-header-height: 68px;

            --kp-page-bg: #f5f8f9;
            --kp-white: #ffffff;
            --kp-border: #dbe5e9;
            --kp-text: #24353b;
            --kp-muted: #718188;

            --kp-transition: 0.18s ease;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            margin: 0;
            padding: 0;
            font-size: 16px;
            background: var(--kp-page-bg);
            scroll-behavior: auto;
            -webkit-text-size-adjust: 100%;
        }

        html,
        body {
            width: 100%;
        }

        body {
            min-height: 100vh;
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: hidden;
            background: var(--kp-page-bg);
            color: var(--kp-text);

            font-family: "Figtree", ui-sans-serif, system-ui,
                -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;

            font-size: 16px;
            line-height: 1.5;

            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        [x-cloak],
        [hidden] {
            display: none !important;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        /*
         * Prevent oversized SVGs from appearing before their
         * intended page-specific dimensions are applied.
         *
         * Explicitly sized icons retain their dimensions.
         */
        svg {
            display: block;
            max-width: 100%;
            height: auto;
            flex-shrink: 0;
        }

        svg:not([width]):not([height]) {
            width: 24px;
            height: 24px;
        }

        img {
            display: block;
            max-width: 100%;
            height: auto;
        }

        /* Application wrapper. */
        .kp-app {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: var(--kp-page-bg);
        }

        /* Main content area. */
        .kp-main {
            position: relative;
            width: calc(100% - var(--kp-sidebar-width));
            min-width: 0;
            min-height: 100vh;
            margin: 0 0 0 var(--kp-sidebar-width);
            padding: var(--kp-header-height) 0 0;
            background: var(--kp-page-bg);

            transition:
                margin-left var(--kp-transition),
                width var(--kp-transition);
        }

        html.kp-sidebar-collapsed .kp-main,
        body.kp-sidebar-collapsed .kp-main {
            width: calc(100% - var(--kp-sidebar-collapsed));
            margin-left: var(--kp-sidebar-collapsed);
        }

        /* Fixed top header. */
        .kp-topbar {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            left: var(--kp-sidebar-width) !important;
            z-index: 900;

            display: flex;
            align-items: center;
            justify-content: space-between;

            width: auto;
            height: var(--kp-header-height);
            margin: 0 !important;
            padding: 0 20px;

            background: #ffffff;
            border: 0;
            border-bottom: 1px solid var(--kp-border);
            box-shadow: 0 2px 10px rgba(13, 65, 84, 0.035);

            transition: left var(--kp-transition);
        }

        html.kp-sidebar-collapsed .kp-topbar,
        body.kp-sidebar-collapsed .kp-topbar {
            left: var(--kp-sidebar-collapsed) !important;
        }

        .kp-topbar-left {
            display: flex;
            align-items: center;
            min-width: 0;
            gap: 13px;
        }

        .kp-mobile-menu {
            display: none;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            width: 38px;
            height: 38px;
            padding: 0;

            color: var(--kp-theme);
            background: #ffffff;
            border: 1px solid var(--kp-border);
            border-radius: 8px;

            cursor: pointer;
        }

        .kp-mobile-menu svg {
            width: 20px;
            height: 20px;
            stroke-width: 1.9;
        }

        .kp-topbar-title {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .kp-topbar-title-main {
            overflow: hidden;
            color: var(--kp-text);
            font-size: 17px;
            font-weight: 750;
            line-height: 1.2;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-topbar-title-sub {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 12px;
            font-weight: 500;
            line-height: 1.2;
            white-space: nowrap;
        }

        .kp-brand-inline {
            color: var(--kp-theme);
            font-weight: 800;
        }

        /* Header right side. */
        .kp-topbar-right {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            gap: 10px;
        }

        .kp-topbar-clock {
            display: flex;
            align-items: center;
            min-height: 38px;
            gap: 8px;
            padding: 0 11px;

            color: var(--kp-text);
            background: #ffffff;
            border: 1px solid var(--kp-border);
            border-radius: 8px;

            font-size: 13px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .kp-clock-icon,
        .kp-clock-icon svg {
            width: 18px;
            height: 18px;
            color: var(--kp-theme);
        }

        .kp-clock-icon svg {
            stroke-width: 1.8;
        }

        /* User dropdown. */
        .kp-header-user {
            position: relative;
        }

        .kp-header-user-button {
            display: flex;
            align-items: center;
            min-height: 42px;
            gap: 9px;
            padding: 3px 8px 3px 4px;

            background: #ffffff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;

            cursor: pointer;
            font-family: inherit;

            transition:
                border-color 0.15s ease,
                background-color 0.15s ease;
        }

        .kp-header-user-button:hover {
            background: #f8fbfc;
            border-color: #b8cbd2;
        }

        .kp-header-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;

            width: 34px;
            height: 34px;

            color: #ffffff;
            background: var(--kp-theme);
            border-radius: 50%;

            font-size: 13px;
            font-weight: 800;
        }

        .kp-header-user-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
            text-align: left;
        }

        .kp-header-user-name {
            overflow: hidden;
            max-width: 150px;

            color: var(--kp-text);
            font-size: 13px;
            font-weight: 700;

            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .kp-header-user-role {
            color: var(--kp-muted);
            font-size: 11px;
            font-weight: 500;
        }

        .kp-header-chevron,
        .kp-header-chevron svg {
            width: 15px;
            height: 15px;
            color: var(--kp-muted);
        }

        .kp-user-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            z-index: 1200;

            width: 225px;
            padding: 7px;

            background: #ffffff;
            border: 1px solid var(--kp-border);
            border-radius: 10px;
            box-shadow: 0 12px 30px rgba(13, 65, 84, 0.12);
        }

        .kp-dropdown-user {
            margin-bottom: 5px;
            padding: 9px 10px 11px;
            border-bottom: 1px solid var(--kp-border);
        }

        .kp-dropdown-user-name {
            color: var(--kp-text);
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .kp-dropdown-user-email {
            margin-top: 3px;
            color: var(--kp-muted);
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .kp-dropdown-link {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 39px;
            gap: 9px;
            padding: 0 10px;

            color: #53656b;
            background: transparent;
            border: 0;
            border-radius: 7px;

            text-align: left;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;

            cursor: pointer;
        }

        .kp-dropdown-link:hover {
            color: var(--kp-theme);
            background: #f0f6f8;
        }

        .kp-dropdown-link svg {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            stroke-width: 1.8;
        }

        .kp-dropdown-link form {
            width: 100%;
        }

        /* Page content. */
        .kp-content {
            display: flow-root;
            width: 100%;
            min-width: 0;
            min-height: calc(100vh - var(--kp-header-height));
            padding: 18px 20px 26px;
            background: var(--kp-page-bg);
        }

        .kp-page-heading {
            margin: 0;
            padding: 0 20px 14px;
        }

        .kp-content > :first-child {
            margin-top: 0;
        }

        /* Mobile sidebar overlay. */
        .kp-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 950;
            background: rgba(4, 25, 33, 0.42);
        }

        body.kp-mobile-sidebar-open .kp-sidebar-overlay {
            display: block;
        }

        /* Tablet. */
        @media (max-width: 1100px) {
            .kp-content {
                padding-right: 16px;
                padding-left: 16px;
            }

            .kp-topbar {
                padding-right: 16px;
                padding-left: 16px;
            }

            .kp-header-user-info,
            .kp-header-chevron {
                display: none;
            }

            .kp-header-user-button {
                padding-right: 4px;
            }
        }

        /* Mobile. */
        @media (max-width: 900px) {
            .kp-main,
            html.kp-sidebar-collapsed .kp-main,
            body.kp-sidebar-collapsed .kp-main {
                width: 100%;
                margin-left: 0;
                padding-top: 64px;
            }

            .kp-topbar,
            html.kp-sidebar-collapsed .kp-topbar,
            body.kp-sidebar-collapsed .kp-topbar {
                top: 0 !important;
                right: 0 !important;
                left: 0 !important;

                width: 100%;
                height: 64px;
                padding-right: 12px;
                padding-left: 12px;
            }

            .kp-mobile-menu {
                display: flex;
            }

            .kp-topbar-title-sub,
            .kp-topbar-clock {
                display: none;
            }

            .kp-topbar-title-main {
                font-size: 16px;
            }

            .kp-content {
                min-height: calc(100vh - 64px);
                padding: 15px 12px 22px;
            }

            .kp-page-heading {
                padding-right: 12px;
                padding-left: 12px;
            }
        }

        @media (max-width: 420px) {
            .kp-topbar-left {
                gap: 8px;
            }

            .kp-topbar-right {
                gap: 6px;
            }

            .kp-header-user-button {
                min-height: 38px;
                padding: 2px;
            }

            .kp-header-avatar {
                width: 32px;
                height: 32px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>
    {{-- Apply the stored sidebar state before rendering navigation. --}}
    <script>
        (function () {
            try {
                const collapsed =
                    document.documentElement.classList.contains('kp-sidebar-collapsed');

                document.body.classList.toggle('kp-sidebar-collapsed', collapsed);
            } catch (error) {
                // The page remains usable if browser storage is unavailable.
            }
        })();
    </script>

    <div class="kp-app">

        @include('layouts.navigation')

        <div
            class="kp-sidebar-overlay"
            id="kpSidebarOverlay"
            aria-hidden="true">
        </div>

        <div class="kp-main">

            <header class="kp-topbar">
                <div class="kp-topbar-left">

                    <button
                        type="button"
                        class="kp-mobile-menu"
                        id="kpMobileMenu"
                        aria-label="Open navigation"
                        aria-controls="kpSidebar"
                        aria-expanded="false">

                        <svg
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-linecap="round">

                            <path d="M4 6h16"></path>
                            <path d="M4 12h16"></path>
                            <path d="M4 18h16"></path>
                        </svg>
                    </button>

                    <div class="kp-topbar-title">
                        <div class="kp-topbar-title-main">
                            {{ $currentPageTitle }}
                        </div>

                        <div class="kp-topbar-title-sub">
                            <span class="kp-brand-inline">{{ $appName }}</span>
                            <span> · Kenya Payroll Management</span>
                        </div>
                    </div>
                </div>

                <div class="kp-topbar-right">

                    <div class="kp-topbar-clock" title="Current local time">
                        <span class="kp-clock-icon">
                            <svg
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                        </span>

                        <span id="kpClock">{{ now()->format('H:i') }}</span>
                    </div>

                    <div class="kp-header-user" x-data="{ open: false }">

                        <button
                            type="button"
                            class="kp-header-user-button"
                            @click="open = !open"
                            @click.outside="open = false"
                            @keydown.escape.window="open = false"
                            :aria-expanded="open.toString()"
                            aria-label="Open user menu">

                            <span class="kp-header-avatar">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </span>

                            <span class="kp-header-user-info">
                                <span class="kp-header-user-name">
                                    {{ auth()->user()->name ?? 'User' }}
                                </span>

                                <span class="kp-header-user-role">
                                    {{ auth()->user()->role ?? 'Account' }}
                                </span>
                            </span>

                            <span class="kp-header-chevron">
                                <svg
                                    width="15"
                                    height="15"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8">

                                    <path d="m6 9 6 6 6-6"></path>
                                </svg>
                            </span>
                        </button>

                        <div
                            class="kp-user-dropdown"
                            x-show="open"
                            x-cloak>

                            <div class="kp-dropdown-user">
                                <div class="kp-dropdown-user-name">
                                    {{ auth()->user()->name ?? 'User' }}
                                </div>

                                <div class="kp-dropdown-user-email">
                                    {{ auth()->user()->email ?? '' }}
                                </div>
                            </div>

                            @if (Route::has('profile.edit'))
                                <a
                                    href="{{ route('profile.edit') }}"
                                    class="kp-dropdown-link">

                                    <svg
                                        width="18"
                                        height="18"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8">

                                        <circle cx="12" cy="8" r="4"></circle>
                                        <path d="M4 21a8 8 0 0 1 16 0"></path>
                                    </svg>

                                    <span>My Profile</span>
                                </a>
                            @endif

                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit" class="kp-dropdown-link">
                                        <svg
                                            width="18"
                                            height="18"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">

                                            <path d="M10 17l5-5-5-5"></path>
                                            <path d="M15 12H3"></path>
                                            <path d="M21 19V5a2 2 0 0 0-2-2h-6"></path>
                                        </svg>

                                        <span>Logout</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </header>

            @isset($header)
                <div class="kp-page-heading">
                    {{ $header }}
                </div>
            @endisset

            <main class="kp-content">
                {{ $slot }}
            </main>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenu = document.getElementById('kpMobileMenu');
            const overlay = document.getElementById('kpSidebarOverlay');
            const sidebar = document.getElementById('kpSidebar');

            function closeMobileSidebar() {
                document.body.classList.remove('kp-mobile-sidebar-open');

                if (mobileMenu) {
                    mobileMenu.setAttribute('aria-expanded', 'false');
                }
            }

            function toggleMobileSidebar() {
                const isOpen = document.body.classList.toggle(
                    'kp-mobile-sidebar-open'
                );

                if (mobileMenu) {
                    mobileMenu.setAttribute(
                        'aria-expanded',
                        isOpen ? 'true' : 'false'
                    );
                }
            }

            if (mobileMenu) {
                mobileMenu.addEventListener('click', toggleMobileSidebar);
            }

            if (overlay) {
                overlay.addEventListener('click', closeMobileSidebar);
            }

            if (sidebar) {
                sidebar.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        if (window.innerWidth <= 900) {
                            closeMobileSidebar();
                        }
                    });
                });
            }

            window.addEventListener('resize', function () {
                if (window.innerWidth > 900) {
                    closeMobileSidebar();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMobileSidebar();
                }
            });

            // Live 24-hour clock.
            const clock = document.getElementById('kpClock');

            function updateClock() {
                if (!clock) {
                    return;
                }

                const currentTime = new Date();
                const hours = String(currentTime.getHours()).padStart(2, '0');
                const minutes = String(currentTime.getMinutes()).padStart(2, '0');

                clock.textContent = hours + ':' + minutes;
            }

            updateClock();
            window.setInterval(updateClock, 30000);
        });
    </script>

    @stack('scripts')
</body>

</html>
