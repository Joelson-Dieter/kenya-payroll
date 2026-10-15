<section>

    <style>
        .kp-profile-form {
            width: 100%;
        }

        .kp-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .kp-form-group {
            min-width: 0;
        }

        .kp-form-group-full {
            grid-column: 1 / -1;
        }

        .kp-form-label {
            display: block;
            margin-bottom: 7px;
            color: #17313b;
            font-size: 16px;
            font-weight: 700;
        }

        .kp-form-input {
            width: 100%;
            min-height: 44px;
            padding: 9px 12px;
            border: 1px solid #cfdde2;
            border-radius: 9px;
            background: #ffffff;
            color: #17313b;
            font-size: 16px;
            line-height: 1.4;
            outline: none;
            transition:
                border-color .15s ease,
                box-shadow .15s ease;
            box-sizing: border-box;
        }

        .kp-form-input:hover {
            border-color: #aebfc6;
        }

        .kp-form-input:focus {
            border-color: #0d4154;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .10);
        }

        .kp-form-input::placeholder {
            color: #91a0a6;
        }

        .kp-form-error {
            margin-top: 6px;
            color: #b42318;
            font-size: 14px;
            line-height: 1.4;
        }

        .kp-form-help {
            margin-top: 6px;
            color: #6b7d84;
            font-size: 14px;
            line-height: 1.45;
        }

        .kp-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #d9e5e9;
        }

        .kp-save-button {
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
                transform .15s ease,
                box-shadow .15s ease;
        }

        .kp-save-button:hover {
            background: #092f3d;
            box-shadow: 0 5px 14px rgba(13, 65, 84, .18);
        }

        .kp-save-button:active {
            transform: translateY(1px);
        }

        .kp-save-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(13, 65, 84, .14);
        }

        .kp-saved-message {
            color: #16794c;
            font-size: 15px;
            font-weight: 650;
        }

        @media (max-width: 700px) {
            .kp-form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .kp-form-group-full {
                grid-column: auto;
            }

            .kp-form-actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }

            .kp-save-button {
                width: 100%;
            }
        }
    </style>

    <form
        method="post"
        action="{{ url('/profile') }}"
        class="kp-profile-form"
    >
        @csrf
        @method('patch')

        <div class="kp-form-grid">

            {{-- Name --}}
            <div class="kp-form-group">
                <label for="name" class="kp-form-label">
                    Full Name
                </label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    class="kp-form-input"
                    value="{{ old('name', $user->name) }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Enter your full name"
                >

                @if ($errors->has('name'))
                    <div class="kp-form-error">
                        {{ $errors->first('name') }}
                    </div>
                @endif
            </div>

            {{-- Email --}}
            <div class="kp-form-group">
                <label for="email" class="kp-form-label">
                    Email Address
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    class="kp-form-input"
                    value="{{ old('email', $user->email) }}"
                    required
                    autocomplete="username"
                    placeholder="name@example.com"
                >

                @if ($errors->has('email'))
                    <div class="kp-form-error">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <div class="kp-form-help">
                    This email address is used for your Kenya Payroll account.
                </div>
            </div>

        </div>

        <div class="kp-form-actions">

            @if (session('status') === 'profile-information-updated')
                <span
                    class="kp-saved-message"
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                >
                    Saved successfully.
                </span>
            @endif

            <button type="submit" class="kp-save-button">
                Save Changes
            </button>

        </div>

    </form>

</section>
