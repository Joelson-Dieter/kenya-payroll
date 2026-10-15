<section>
    <style>
        .kp-password-form {
            width: 100%;
        }

        .kp-password-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .kp-password-group {
            min-width: 0;
        }

        .kp-password-label {
            display: block;
            margin-bottom: 7px;
            color: #17313b;
            font-size: 16px;
            font-weight: 700;
        }

        .kp-password-input-wrap {
            position: relative;
        }

        .kp-password-input {
            width: 100%;
            min-height: 44px;
            padding: 9px 44px 9px 12px;
            border: 1px solid #cfdde2;
            border-radius: 9px;
            background: #ffffff;
            color: #17313b;
            font-size: 16px;
            line-height: 1.4;
            outline: none;
            box-sizing: border-box;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .kp-password-input:hover {
            border-color: #aebfc6;
        }

        .kp-password-input:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-password-input::placeholder {
            color: #91a0a6;
        }

        .kp-password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translateY(-50%);
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #6b7d84;
            cursor: pointer;
        }

        .kp-password-toggle:hover {
            background: #eaf3f6;
            color: #0d4154;
        }

        .kp-password-error {
            margin-top: 6px;
            color: #b42318;
            font-size: 14px;
            line-height: 1.4;
        }

        .kp-password-help {
            margin-top: 6px;
            color: #6b7d84;
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-password-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #d9e5e9;
        }

        .kp-password-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 9px 18px;
            border: 0;
            border-radius: 9px;
            background: #0d4154;
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition:
                background .15s ease,
                box-shadow .15s ease,
                transform .15s ease;
        }

        .kp-password-button:hover {
            background: #092f3d;
            box-shadow: 0 5px 14px rgba(13, 65, 84, .18);
        }

        .kp-password-button:active {
            transform: translateY(1px);
        }

        .kp-password-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .14);
        }

        .kp-password-saved {
            color: #16794c;
            font-size: 15px;
            font-weight: 650;
        }

        @media (max-width: 900px) {
            .kp-password-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }

        @media (max-width: 700px) {
            .kp-password-actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .kp-password-button {
                width: 100%;
            }
        }
    </style>

    <form
        method="post"
        action="{{ route('password.update') }}"
        class="kp-password-form"
    >
        @csrf
        @method('put')

        <div class="kp-password-grid">

            {{-- Current Password --}}
            <div class="kp-password-group">
                <label
                    for="current_password"
                    class="kp-password-label"
                >
                    Current Password
                </label>

                <div class="kp-password-input-wrap">
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        class="kp-password-input"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="kp-password-toggle"
                        onclick="toggleKpPassword('current_password', this)"
                        aria-label="Show current password"
                    >
                        <svg width="17" height="17" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </button>
                </div>

                @if ($errors->updatePassword->has('current_password'))
                    <div class="kp-password-error">
                        {{ $errors->updatePassword->first('current_password') }}
                    </div>
                @endif
            </div>

            {{-- New Password --}}
            <div class="kp-password-group">
                <label
                    for="password"
                    class="kp-password-label"
                >
                    New Password
                </label>

                <div class="kp-password-input-wrap">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="kp-password-input"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="kp-password-toggle"
                        onclick="toggleKpPassword('password', this)"
                        aria-label="Show new password"
                    >
                        <svg width="17" height="17" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </button>
                </div>

                @if ($errors->updatePassword->has('password'))
                    <div class="kp-password-error">
                        {{ $errors->updatePassword->first('password') }}
                    </div>
                @endif

                <div class="kp-password-help">
                    Use a strong password with a combination of letters, numbers and symbols.
                </div>
            </div>

            {{-- Confirm Password --}}
            <div class="kp-password-group">
                <label
                    for="password_confirmation"
                    class="kp-password-label"
                >
                    Confirm New Password
                </label>

                <div class="kp-password-input-wrap">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="kp-password-input"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="kp-password-toggle"
                        onclick="toggleKpPassword('password_confirmation', this)"
                        aria-label="Show password confirmation"
                    >
                        <svg width="17" height="17" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </button>
                </div>

                @if ($errors->updatePassword->has('password_confirmation'))
                    <div class="kp-password-error">
                        {{ $errors->updatePassword->first('password_confirmation') }}
                    </div>
                @endif
            </div>

        </div>

        <div class="kp-password-actions">

            @if (session('status') === 'password-updated')
                <span class="kp-password-saved">
                    Password updated successfully.
                </span>
            @endif

            <button
                type="submit"
                class="kp-password-button"
            >
                Update Password
            </button>

        </div>

    </form>

    <script>
        function toggleKpPassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (!input) {
                return;
            }

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            button.setAttribute(
                'aria-label',
                isPassword
                    ? 'Hide password'
                    : 'Show password'
            );
        }
    </script>
</section>