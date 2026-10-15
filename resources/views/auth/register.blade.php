 <x-guest-layout>
    <style>
        :root {
            --kp-primary: #0d4154;
            --kp-primary-dark: #092f3d;
            --kp-primary-soft: #edf5f7;
            --kp-border: #d8e4e8;
            --kp-text: #18343e;
            --kp-muted: #6b7e86;
            --kp-danger: #b42318;
        }

        .kp-register {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            color: var(--kp-text);
            font-size: 16px;
        }

        .kp-register * {
            box-sizing: border-box;
        }

        .kp-register-header {
            margin-bottom: 25px;
            text-align: center;
        }

        .kp-register-logo {
            display: grid;
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            place-items: center;
            color: #fff;
            background: linear-gradient(145deg, #155c73, var(--kp-primary-dark));
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 17px;
            box-shadow: 0 7px 18px rgba(13, 65, 84, .18);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .kp-register-brand {
            margin: 0;
            color: var(--kp-primary-dark);
            font-size: 25px;
            font-weight: 850;
            letter-spacing: -.7px;
            line-height: 1.25;
        }

        .kp-register-subtitle {
            margin: 7px 0 0;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.6;
        }

        .kp-register-heading {
            margin: 0 0 5px;
            color: var(--kp-primary-dark);
            font-size: 21px;
            font-weight: 800;
        }

        .kp-register-description {
            margin: 0 0 22px;
            color: var(--kp-muted);
            font-size: 16px;
            line-height: 1.6;
        }

        .kp-register-field {
            margin-bottom: 18px;
        }

        .kp-register-label {
            display: block;
            margin-bottom: 7px;
            color: var(--kp-text);
            font-size: 16px;
            font-weight: 700;
        }

        .kp-register-input-wrap {
            position: relative;
        }

        .kp-register-input {
            display: block;
            width: 100%;
            min-height: 47px;
            padding: 11px 13px;
            color: var(--kp-text);
            background: #fff;
            border: 1px solid var(--kp-border);
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 16px;
            line-height: 1.5;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .kp-register-input::placeholder {
            color: #9aaab0;
        }

        .kp-register-input:hover {
            border-color: #a9c2cb;
        }

        .kp-register-input:focus {
            border-color: var(--kp-primary);
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-register-input[aria-invalid="true"] {
            border-color: var(--kp-danger);
        }

        .kp-register-input[aria-invalid="true"]:focus {
            box-shadow: 0 0 0 3px rgba(180, 35, 24, .09);
        }

        .kp-register-error {
            margin-top: 6px;
            color: var(--kp-danger);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-register-error:empty {
            display: none;
        }

        .kp-password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            padding: 4px 5px;
            transform: translateY(-50%);
            color: var(--kp-primary);
            background: transparent;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: 750;
        }

        .kp-password-toggle:hover {
            color: var(--kp-primary-dark);
            background: var(--kp-primary-soft);
        }

        .kp-password-input {
            padding-right: 70px;
        }

        .kp-register-hint {
            margin-top: 6px;
            color: var(--kp-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .kp-register-submit {
            display: flex;
            width: 100%;
            min-height: 49px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 23px;
            padding: 12px 18px;
            color: #fff;
            background: linear-gradient(135deg, #15576c, var(--kp-primary-dark));
            border: 1px solid var(--kp-primary);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(13, 65, 84, .12);
            cursor: pointer;
            font-family: inherit;
            font-size: 16px;
            font-weight: 800;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .kp-register-submit:hover {
            background: var(--kp-primary-dark);
            box-shadow: 0 7px 16px rgba(13, 65, 84, .19);
            transform: translateY(-1px);
        }

        .kp-register-submit:focus-visible,
        .kp-password-toggle:focus-visible,
        .kp-register-login:focus-visible {
            outline: 3px solid rgba(21, 87, 108, .3);
            outline-offset: 3px;
        }

        .kp-register-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 22px;
            padding-top: 19px;
            border-top: 1px solid #edf1f3;
            color: var(--kp-muted);
            font-size: 16px;
            text-align: center;
        }

        .kp-register-login {
            color: var(--kp-primary);
            font-weight: 800;
            text-decoration: none;
        }

        .kp-register-login:hover {
            color: var(--kp-primary-dark);
            text-decoration: underline;
        }

        .kp-register-security {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 20px;
            color: var(--kp-muted);
            font-size: 14px;
            text-align: center;
        }

        .kp-register-security svg {
            flex: 0 0 auto;
            color: #247b62;
        }

        @media (max-width: 480px) {
            .kp-register-brand {
                font-size: 23px;
            }

            .kp-register-heading {
                font-size: 20px;
            }

            .kp-register-field {
                margin-bottom: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .kp-register * {
                transition: none !important;
            }
        }
    </style>

    <div class="kp-register">
        <header class="kp-register-header">
            <div class="kp-register-logo" aria-hidden="true">D</div>
            <h1 class="kp-register-brand">Dieterai Payroll</h1>
            <p class="kp-register-subtitle">
                Payroll management made clear, accurate and efficient.
            </p>
        </header>

        <section aria-labelledby="kp-register-heading">
            <h2 id="kp-register-heading" class="kp-register-heading">
                Create your account
            </h2>
            <p class="kp-register-description">
                Enter your details below to get started with your payroll workspace.
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="kp-register-field">
                    <label for="name" class="kp-register-label">Full name</label>
                    <input
                        id="name"
                        class="kp-register-input"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        autofocus
                        autocomplete="name"
                        maxlength="255"
                        @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
                    >
                    @if($errors->has('name'))
                        <div id="name-error" class="kp-register-error">
                            @foreach($errors->get('name') as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="kp-register-field">
                    <label for="email" class="kp-register-label">Email address</label>
                    <input
                        id="email"
                        class="kp-register-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autocomplete="username"
                        maxlength="255"
                        @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                    >
                    @if($errors->has('email'))
                        <div id="email-error" class="kp-register-error">
                            @foreach($errors->get('email') as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="kp-register-field">
                    <label for="password" class="kp-register-label">Password</label>
                    <div class="kp-register-input-wrap">
                        <input
                            id="password"
                            class="kp-register-input kp-password-input"
                            type="password"
                            name="password"
                            placeholder="Create a strong password"
                            required
                            autocomplete="new-password"
                            @if($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                        >
                        <button
                            type="button"
                            class="kp-password-toggle"
                            data-password-target="password"
                            aria-label="Show password"
                            aria-pressed="false"
                        >Show</button>
                    </div>
                    <p class="kp-register-hint">Choose a password that is difficult for others to guess.</p>
                    @if($errors->has('password'))
                        <div id="password-error" class="kp-register-error">
                            @foreach($errors->get('password') as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="kp-register-field">
                    <label for="password_confirmation" class="kp-register-label">
                        Confirm password
                    </label>
                    <div class="kp-register-input-wrap">
                        <input
                            id="password_confirmation"
                            class="kp-register-input kp-password-input"
                            type="password"
                            name="password_confirmation"
                            placeholder="Enter your password again"
                            required
                            autocomplete="new-password"
                            @if($errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password-confirmation-error" @endif
                        >
                        <button
                            type="button"
                            class="kp-password-toggle"
                            data-password-target="password_confirmation"
                            aria-label="Show password confirmation"
                            aria-pressed="false"
                        >Show</button>
                    </div>
                    @if($errors->has('password_confirmation'))
                        <div id="password-confirmation-error" class="kp-register-error">
                            @foreach($errors->get('password_confirmation') as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <button type="submit" class="kp-register-submit">
                    <span>Create account</span>
                    <span aria-hidden="true">→</span>
                </button>

                <div class="kp-register-footer">
                    <span>Already have an account?</span>
                    <a href="{{ route('login') }}" class="kp-register-login">
                        Sign in
                    </a>
                </div>

                <div class="kp-register-security">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                    </svg>
                    <span>Your account details are submitted securely.</span>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.querySelectorAll('[data-password-target]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.passwordTarget);

                if (!input) {
                    return;
                }

                const shouldShow = input.type === 'password';

                input.type = shouldShow ? 'text' : 'password';
                button.textContent = shouldShow ? 'Hide' : 'Show';
                button.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
                button.setAttribute(
                    'aria-label',
                    shouldShow ? 'Hide password' : 'Show password'
                );
            });
        });
    </script>
</x-guest-layout>