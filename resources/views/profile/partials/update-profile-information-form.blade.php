<section class="dc-profile-section">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap');

        .dc-profile-section {
            font-family: 'Poppins', sans-serif;
            color: #244C3B;
        }

        .dc-profile-card {
            background: #ffffff;
            border: 1px solid #eee7d5;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 8px 25px rgba(36, 76, 59, 0.06);
        }

        .dc-profile-header {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 28px;
        }

        .dc-profile-icon {
            width: 54px;
            height: 54px;
            min-width: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: #fff7dc;
            color: #244C3B;
        }

        .dc-profile-title {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: #244C3B;
            line-height: 1.3;
        }

        .dc-profile-description {
            margin-top: 7px;
            color: #777d77;
            font-size: 13px;
            line-height: 1.8;
        }

        .dc-profile-form {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .dc-profile-field label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #244C3B;
        }

        .dc-profile-input {
            display: block;
            width: 100%;
            min-height: 48px;
            padding: 12px 15px;
            border: 1px solid #e4e5dc;
            border-radius: 11px;
            background: #fcfcf9;
            color: #244C3B;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        .dc-profile-input:focus {
            border-color: #F7C447;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(247, 196, 71, 0.18);
        }

        .dc-profile-input::placeholder {
            color: #a2a69f;
        }

        .dc-profile-error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 12px;
        }

        .dc-verification-notice {
            margin-top: 14px;
            padding: 15px;
            border: 1px solid #f1dfaa;
            border-radius: 12px;
            background: #fffaf0;
        }

        .dc-verification-text {
            color: #706345;
            font-size: 12px;
            line-height: 1.8;
        }

        .dc-verification-button {
            display: inline-block;
            margin-top: 8px;
            border: none;
            background: transparent;
            color: #244C3B;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
        }

        .dc-verification-button:hover {
            color: #b58a17;
        }

        .dc-verification-success {
            margin-top: 10px;
            color: #247449;
            font-size: 12px;
            font-weight: 500;
        }

        .dc-profile-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 5px;
        }

        .dc-profile-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            background: #244C3B;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }

        .dc-profile-save:hover {
            background: #183b2c;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(36, 76, 59, 0.16);
        }

        .dc-profile-save svg {
            width: 17px;
            height: 17px;
        }

        .dc-profile-saved {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #247449;
            font-size: 12px;
            font-weight: 500;
        }

        @media (max-width: 600px) {
            .dc-profile-card {
                padding: 22px 18px;
                border-radius: 16px;
            }

            .dc-profile-header {
                gap: 12px;
            }

            .dc-profile-icon {
                width: 46px;
                height: 46px;
                min-width: 46px;
            }

            .dc-profile-title {
                font-size: 22px;
            }

            .dc-profile-actions {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="dc-profile-card">
        <header class="dc-profile-header">
            <div class="dc-profile-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="27" height="27" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round"
                     stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                </svg>
            </div>

            <div>
                <h2 class="dc-profile-title">
                    {{ __('Profile Information') }}
                </h2>

                <p class="dc-profile-description">
                    {{ __("Manage your personal details and the email address connected to your DentaCare account.") }}
                </p>
            </div>
        </header>

        <form id="send-verification"
              method="post"
              action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post"
              action="{{ route('profile.update') }}"
              class="dc-profile-form">
            @csrf
            @method('patch')

            {{-- Name --}}
            <div class="dc-profile-field">
                <label for="name">{{ __('Full Name') }}</label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    class="dc-profile-input"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Enter your full name"
                    required
                    autofocus
                    autocomplete="name"
                >

                @if ($errors->get('name'))
                    <div class="dc-profile-error">
                        @foreach ($errors->get('name') as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Email --}}
            <div class="dc-profile-field">
                <label for="email">{{ __('Email Address') }}</label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    class="dc-profile-input"
                    value="{{ old('email', $user->email) }}"
                    placeholder="Enter your email address"
                    required
                    autocomplete="username"
                >

                @if ($errors->get('email'))
                    <div class="dc-profile-error">
                        @foreach ($errors->get('email') as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- Email Verification --}}
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="dc-verification-notice">
                        <p class="dc-verification-text">
                            <strong>Your email is not verified yet.</strong>
                            Please verify your email address to help keep your account secure.
                        </p>

                        <button
                            type="submit"
                            form="send-verification"
                            class="dc-verification-button">
                            {{ __('Resend verification email') }}
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <p class="dc-verification-success">
                                ✓ {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Save Button --}}
            <div class="dc-profile-actions">
                <button type="submit" class="dc-profile-save">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h8"/>
                    </svg>

                    {{ __('Save Changes') }}
                </button>

                @if (session('status') === 'profile-updated')
                    <p
                        class="dc-profile-saved"
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12 4 4L19 6"/>
                        </svg>

                        {{ __('Your profile has been saved!') }}
                    </p>
                @endif
            </div>
        </form>
    </div>
</section>