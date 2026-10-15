<x-guest-layout>
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-deep: #061f29;
            --kp-primary-soft: #eaf3f6;
            --kp-accent: #2b829d;
            --kp-accent-light: #8fd0df;
            --kp-text: #17313b;
            --kp-muted: #6c7f87;
            --kp-border: #d8e4e8;
            --kp-white: #ffffff;
            --kp-danger: #b42318;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            font-size: 16px;
            background: #f5f8f9;
            color: var(--kp-text);
        }

        .kp-login-page {
            width: 100%;
            min-height: 100vh;
            display: flex;
            overflow: hidden;
            background: #f5f8f9;
        }

        /* =========================================================
           LEFT BRAND PANEL
        ========================================================= */

        .kp-login-brand {
            position: relative;
            width: 52%;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 70px 7%;
            color: #ffffff;
            background:
                radial-gradient(
                    circle at 15% 15%,
                    rgba(71, 157, 181, 0.20),
                    transparent 31%
                ),
                radial-gradient(
                    circle at 85% 85%,
                    rgba(255, 255, 255, 0.07),
                    transparent 28%
                ),
                linear-gradient(
                    145deg,
                    var(--kp-primary-deep) 0%,
                    var(--kp-primary-dark) 48%,
                    var(--kp-primary) 100%
                );
        }

        .kp-login-brand::before {
            content: "";
            position: absolute;
            width: 680px;
            height: 680px;
            right: -330px;
            top: -280px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow:
                0 0 0 65px rgba(255, 255, 255, 0.025),
                0 0 0 130px rgba(255, 255, 255, 0.018),
                0 0 0 195px rgba(255, 255, 255, 0.012);
        }

        .kp-login-brand::after {
            content: "";
            position: absolute;
            width: 440px;
            height: 440px;
            left: -310px;
            bottom: -270px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .kp-brand-grid {
            position: absolute;
            inset: 0;
            opacity: 0.055;
            background-image:
                linear-gradient(
                    rgba(255, 255, 255, 0.5) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(255, 255, 255, 0.5) 1px,
                    transparent 1px
                );
            background-size: 46px 46px;
            mask-image: linear-gradient(
                to bottom right,
                black,
                transparent 75%
            );
        }

        .kp-brand-content {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 720px;
        }

        .kp-brand-logo {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
            border-radius: 18px;
            color: #ffffff;
            background:
                linear-gradient(
                    145deg,
                    rgba(255, 255, 255, 0.16),
                    rgba(255, 255, 255, 0.06)
                );
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.20),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .kp-brand-logo i {
            font-size: 31px;
        }

        .kp-brand-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 18px;
            padding: 7px 13px;
            border-radius: 999px;
            color: rgba(255, 255, 255, 0.86);
            background: rgba(255, 255, 255, 0.075);
            border: 1px solid rgba(255, 255, 255, 0.11);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.11em;
            text-transform: uppercase;
        }

        .kp-brand-eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--kp-accent-light);
            box-shadow:
                0 0 0 5px rgba(143, 208, 223, 0.10);
        }

        .kp-brand-title {
            max-width: 680px;
            margin: 0;
            color: #ffffff;
            font-size: clamp(40px, 4.5vw, 66px);
            line-height: 1.02;
            font-weight: 850;
            letter-spacing: -0.045em;
        }

        .kp-brand-title span {
            display: block;
            color: var(--kp-accent-light);
        }

        .kp-brand-description {
            max-width: 650px;
            margin: 25px 0 0;
            color: rgba(255, 255, 255, 0.70);
            font-size: 18px;
            line-height: 1.72;
        }

        /* =========================================================
           FEATURE CARDS
        ========================================================= */

        .kp-feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            max-width: 680px;
            margin-top: 39px;
        }

        .kp-feature-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 78px;
            padding: 15px 17px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.035),
                0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .kp-feature-icon {
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            color: #a5dce9;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .kp-feature-icon i {
            font-size: 17px;
        }

        .kp-feature-text strong {
            display: block;
            margin-bottom: 3px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 800;
        }

        .kp-feature-text span {
            display: block;
            color: rgba(255, 255, 255, 0.54);
            font-size: 13px;
            line-height: 1.45;
        }

        .kp-brand-footer {
            position: absolute;
            z-index: 5;
            left: 7%;
            bottom: 28px;
            color: rgba(255, 255, 255, 0.40);
            font-size: 13px;
        }

        /* =========================================================
           RIGHT LOGIN PANEL
        ========================================================= */

        .kp-login-panel {
            width: 48%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 7%;
            background:
                radial-gradient(
                    circle at 90% 10%,
                    rgba(13, 65, 84, 0.045),
                    transparent 30%
                ),
                #ffffff;
        }

        .kp-login-content {
            width: 100%;
            max-width: 540px;
        }

        .kp-login-heading {
            margin-bottom: 28px;
        }

        .kp-login-eyebrow {
            display: block;
            margin-bottom: 9px;
            color: var(--kp-accent);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.11em;
            text-transform: uppercase;
        }

        .kp-login-heading h2 {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 35px;
            line-height: 1.12;
            font-weight: 850;
            letter-spacing: -0.03em;
        }

        .kp-login-heading p {
            margin: 11px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.6;
        }

        .kp-form-card {
            position: relative;
            padding: 31px;
            overflow: hidden;
            border: 1px solid var(--kp-border);
            border-radius: 20px;
            background: #ffffff;
            box-shadow:
                0 25px 60px rgba(9, 47, 61, 0.12),
                0 5px 15px rgba(9, 47, 61, 0.045);
        }

        .kp-form-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background:
                linear-gradient(
                    90deg,
                    var(--kp-primary-deep),
                    var(--kp-primary),
                    var(--kp-accent)
                );
        }

        .kp-field {
            margin-bottom: 21px;
        }

        .kp-field-label {
            display: block;
            margin-bottom: 8px;
            color: var(--kp-primary-dark);
            font-size: 15px;
            font-weight: 750;
        }

        .kp-input-wrap {
            position: relative;
        }

        .kp-input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            z-index: 2;
            transform: translateY(-50%);
            color: #7b9098;
            pointer-events: none;
        }

        .kp-input {
            width: 100%;
            min-height: 53px;
            padding: 12px 15px 12px 44px;
            border: 1px solid #cddce1;
            border-radius: 10px;
            outline: none;
            color: var(--kp-text);
            background: #fbfdfe;
            font-size: 16px;
            transition:
                border-color 0.18s ease,
                box-shadow 0.18s ease,
                background 0.18s ease;
        }

        .kp-input::placeholder {
            color: #9aaab0;
        }

        .kp-input:hover {
            border-color: #a9c0c8;
        }

        .kp-input:focus {
            border-color: var(--kp-accent);
            background: #ffffff;
            box-shadow:
                0 0 0 4px rgba(43, 130, 157, 0.10);
        }

        .kp-input:focus + .kp-input-icon {
            color: var(--kp-accent);
        }

        .kp-password-button {
            position: absolute;
            top: 50%;
            right: 13px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translateY(-50%);
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            color: #71858d;
            background: transparent;
        }

        .kp-password-button:hover {
            color: var(--kp-primary);
            background: var(--kp-primary-soft);
        }

        .kp-password-input {
            padding-right: 48px;
        }

        .kp-error {
            margin-top: 7px;
            color: var(--kp-danger);
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-top: 3px;
        }

        .kp-remember {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #5d7078;
            font-size: 15px;
            cursor: pointer;
        }

        .kp-remember input {
            width: 17px;
            height: 17px;
            margin: 0;
            accent-color: var(--kp-primary);
            cursor: pointer;
        }

        .kp-forgot {
            color: var(--kp-accent);
            font-size: 15px;
            font-weight: 750;
            text-decoration: none;
        }

        .kp-forgot:hover {
            color: var(--kp-primary-dark);
            text-decoration: underline;
        }

        .kp-login-button {
            width: 100%;
            min-height: 54px;
            margin-top: 27px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 11px;
            cursor: pointer;
            color: #ffffff;
            background:
                linear-gradient(
                    135deg,
                    var(--kp-primary) 0%,
                    var(--kp-primary-dark) 100%
                );
            box-shadow:
                0 12px 25px rgba(13, 65, 84, 0.20),
                inset 0 1px 0 rgba(255, 255, 255, 0.10);
            font-size: 16px;
            font-weight: 800;
            transition:
                transform 0.18s ease,
                box-shadow 0.18s ease;
        }

        .kp-login-button:hover {
            transform: translateY(-1px);
            box-shadow:
                0 16px 30px rgba(13, 65, 84, 0.25),
                inset 0 1px 0 rgba(255, 255, 255, 0.10);
        }

        .kp-login-button:active {
            transform: translateY(0);
        }

        .kp-login-button:focus {
            outline: none;
            box-shadow:
                0 0 0 4px rgba(43, 130, 157, 0.13),
                0 12px 25px rgba(13, 65, 84, 0.20);
        }

        .kp-security-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 19px;
            padding: 13px 14px;
            border-radius: 10px;
            color: #5c7078;
            background: var(--kp-primary-soft);
            border: 1px solid #d5e5e9;
            font-size: 13px;
            line-height: 1.5;
        }

        .kp-security-note i {
            margin-top: 2px;
            color: var(--kp-primary);
        }

        .kp-copyright {
            margin-top: 21px;
            text-align: center;
            color: #93a2a8;
            font-size: 13px;
        }

        .kp-status {
            margin-bottom: 18px;
            padding: 13px 15px;
            border: 1px solid #cce5d5;
            border-radius: 10px;
            color: #17633a;
            background: #eef8f2;
            font-size: 15px;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1100px) {
            .kp-login-brand {
                width: 48%;
                padding-left: 5%;
                padding-right: 5%;
            }

            .kp-login-panel {
                width: 52%;
                padding-left: 5%;
                padding-right: 5%;
            }

            .kp-feature-grid {
                grid-template-columns: 1fr;
            }

            .kp-brand-footer {
                left: 5%;
            }
        }

        @media (max-width: 820px) {
            .kp-login-page {
                display: block;
                overflow: visible;
            }

            .kp-login-brand {
                width: 100%;
                min-height: auto;
                padding: 48px 7% 55px;
            }

            .kp-login-panel {
                width: 100%;
                min-height: auto;
                padding: 48px 7% 55px;
            }

            .kp-brand-title {
                font-size: 44px;
            }

            .kp-feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .kp-brand-footer {
                position: static;
                margin-top: 35px;
            }
        }

        @media (max-width: 600px) {
            .kp-login-brand {
                padding: 38px 22px 42px;
            }

            .kp-login-panel {
                padding: 38px 22px 45px;
            }

            .kp-brand-logo {
                width: 59px;
                height: 59px;
                border-radius: 15px;
            }

            .kp-brand-logo i {
                font-size: 26px;
            }

            .kp-brand-title {
                font-size: 37px;
            }

            .kp-brand-description {
                font-size: 16px;
            }

            .kp-feature-grid {
                grid-template-columns: 1fr;
                margin-top: 30px;
            }

            .kp-login-heading h2 {
                font-size: 30px;
            }

            .kp-form-card {
                padding: 23px;
                border-radius: 16px;
            }

            .kp-options {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>

    <div class="kp-login-page">

        {{-- =====================================================
             LEFT BRAND / PRODUCT PANEL
        ====================================================== --}}
        <section class="kp-login-brand">

            <div class="kp-brand-grid"></div>

            <div class="kp-brand-content">

                <div class="kp-brand-logo">
                    <i class="fa-solid fa-money-check-dollar"></i>
                </div>

                <div class="kp-brand-eyebrow">
                    <span class="kp-brand-eyebrow-dot"></span>
                    Kenya Payroll Management
                </div>

                <h1 class="kp-brand-title">
                    Payroll management,
                    <span>simplified.</span>
                </h1>

                <p class="kp-brand-description">
                    Manage your workforce, process payroll, control statutory
                    deductions and maintain accurate payroll records from one
                    professional platform built for Kenyan businesses.
                </p>

                <div class="kp-feature-grid">

                    <div class="kp-feature-card">
                        <div class="kp-feature-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <div class="kp-feature-text">
                            <strong>Employee Management</strong>
                            <span>
                                Manage employee records, assignments and payroll details.
                            </span>
                        </div>
                    </div>

                    <div class="kp-feature-card">
                        <div class="kp-feature-icon">
                            <i class="fa-solid fa-calculator"></i>
                        </div>

                        <div class="kp-feature-text">
                            <strong>Payroll Processing</strong>
                            <span>
                                Run controlled payroll calculations and approvals.
                            </span>
                        </div>
                    </div>

                    <div class="kp-feature-card">
                        <div class="kp-feature-icon">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>

                        <div class="kp-feature-text">
                            <strong>Payslips &amp; Reports</strong>
                            <span>
                                Produce professional payslips and payroll reports.
                            </span>
                        </div>
                    </div>

                    <div class="kp-feature-card">
                        <div class="kp-feature-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <div class="kp-feature-text">
                            <strong>Secure Payroll</strong>
                            <span>
                                Keep sensitive payroll information controlled and protected.
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="kp-brand-footer">
                Kenya Payroll Management System
            </div>

        </section>

        {{-- =====================================================
             RIGHT LOGIN PANEL
        ====================================================== --}}
        <section class="kp-login-panel">

            <div class="kp-login-content">

                <div class="kp-login-heading">
                    <span class="kp-login-eyebrow">
                        Secure Workspace
                    </span>

                    <h2>
                        Welcome back.
                    </h2>

                    <p>
                        Sign in to continue managing your payroll operations.
                    </p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status
                    class="kp-status"
                    :status="session('status')"
                />

                <div class="kp-form-card">

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="kp-field">

                            <label
                                for="email"
                                class="kp-field-label"
                            >
                                Email Address
                            </label>

                            <div class="kp-input-wrap">

                                <span class="kp-input-icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>

                                <input
                                    id="email"
                                    class="kp-input"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Enter your email address"
                                >

                            </div>

                            @if ($errors->has('email'))
                                <div class="kp-error">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif

                        </div>

                        {{-- Password --}}
                        <div class="kp-field">

                            <label
                                for="password"
                                class="kp-field-label"
                            >
                                Password
                            </label>

                            <div class="kp-input-wrap">

                                <span class="kp-input-icon">
                                    <i class="fa-solid fa-lock"></i>
                                </span>

                                <input
                                    id="password"
                                    class="kp-input kp-password-input"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                >

                                <button
                                    type="button"
                                    class="kp-password-button"
                                    id="togglePassword"
                                    aria-label="Show password"
                                >
                                    <i class="fa-solid fa-eye"></i>
                                </button>

                            </div>

                            @if ($errors->has('password'))
                                <div class="kp-error">
                                    {{ $errors->first('password') }}
                                </div>
                            @endif

                        </div>

                        {{-- Remember / Forgot --}}
                        <div class="kp-options">

                            <label
                                for="remember_me"
                                class="kp-remember"
                            >
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                >

                                <span>
                                    Remember me
                                </span>
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="kp-forgot"
                                >
                                    Forgot password?
                                </a>
                            @endif

                        </div>

                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="kp-login-button"
                        >
                            <i class="fa-solid fa-right-to-bracket"></i>

                            <span>
                                Sign in to Kenya Payroll
                            </span>
                        </button>

                    </form>

                    <div class="kp-security-note">
                        <i class="fa-solid fa-shield-halved"></i>

                        <span>
                            Your payroll workspace is protected by secure
                            authentication. Keep your login credentials private.
                        </span>
                    </div>

                </div>

                <div class="kp-copyright">
                    &copy; {{ date('Y') }} Kenya Payroll Management System.
                    All rights reserved.
                </div>

            </div>

        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');

            if (passwordInput && togglePassword) {
                togglePassword.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';

                    passwordInput.type = isPassword
                        ? 'text'
                        : 'password';

                    const icon = togglePassword.querySelector('i');

                    if (icon) {
                        icon.classList.toggle(
                            'fa-eye',
                            !isPassword
                        );

                        icon.classList.toggle(
                            'fa-eye-slash',
                            isPassword
                        );
                    }

                    togglePassword.setAttribute(
                        'aria-label',
                        isPassword
                            ? 'Hide password'
                            : 'Show password'
                    );
                });
            }
        });
    </script>

</x-guest-layout>