<section class="dc-password-section">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .dc-password-section {
            font-family: 'Poppins', sans-serif;
            color: #244C3B;
        }

        .dc-password-card {
            background: #ffffff;
            border: 1px solid #eee7d5;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .dc-password-header {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 26px;
        }

        .dc-password-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #244C3B;
            background: #fff8e5;
            border: 1px solid #f5e5b5;
            border-radius: 12px;
        }

        .dc-password-icon svg {
            width: 24px;
            height: 24px;
        }

        .dc-password-title {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 25px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 8px;
        }

        .dc-password-description {
            color: #68736c;
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        .dc-security-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 17px;
            margin-bottom: 24px;
            background: #fffaf0;
            border: 1px solid #f5e5b5;
            border-left: 4px solid #F7C447;
            border-radius: 10px;
        }

        .dc-security-note svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            color: #244C3B;
            margin-top: 1px;
        }

        .dc-security-note p {
            color: #68736c;
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        .dc-security-note strong {
            color: #244C3B;
            font-weight: 600;
        }

        .dc-password-form {
            display: flex;
            flex-direction: column;
            gap: 21px;
        }

        .dc-password-group {
            min-width: 0;
        }

        .dc-password-label {
            display: block;
            color: #244C3B;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .dc-password-input-wrap {
            position: relative;
        }

        .dc-password-input {
            display: block;
            width: 100%;
            min-height: 47px;
            box-sizing: border-box;
            padding: 12px 48px 12px 14px;
            border: 1px solid #e4dfd2;
            border-radius: 10px;
            background: #fdfcf9;
            color: #374151;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .dc-password-input::placeholder {
            color: #a0a59f;
        }

        .dc-password-input:focus {
            border-color: #F7C447;
            box-shadow: 0 0 0 3px rgba(247, 196, 71, 0.18);
        }

        .dc-password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            padding: 0;
            color: #68736c;
            background: transparent;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .dc-password-toggle:hover {
            color: #244C3B;
            background: #f3f4f1;
        }

        .dc-password-toggle svg {
            width: 19px;
            height: 19px;
        }

        .dc-password-error {
            color: #b91c1c;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 7px;
        }

        .dc-password-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 4px;
        }

        .dc-password-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 24px;
            color: #ffffff;
            background: #244C3B;
            border: 2px solid #244C3B;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease,
                        border-color 0.2s ease,
                        transform 0.2s ease;
        }

        .dc-password-save:hover {
            background: #193a2c;
            border-color: #193a2c;
            transform: translateY(-1px);
        }

        .dc-password-save:focus-visible {
            outline: 3px solid rgba(247, 196, 71, 0.6);
            outline-offset: 3px;
        }

        .dc-password-save svg {
            width: 17px;
            height: 17px;
        }

        .dc-password-saved {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #15803d;
            font-size: 13px;
            font-weight: 500;
        }

        .dc-password-saved svg {
            width: 18px;
            height: 18px;
        }

        @media (max-width: 600px) {
            .dc-password-card {
                padding: 23px 19px;
            }

            .dc-password-header {
                gap: 12px;
            }

            .dc-password-icon {
                width: 42px;
                height: 42px;
            }

            .dc-password-title {
                font-size: 22px;
            }

            .dc-password-description {
                font-size: 12px;
            }

            .dc-password-save {
                width: 100%;
            }

            .dc-password-actions {
                align-items: stretch;
            }
        }
    </style>

    <div class="dc-password-card">

        <!-- Section Header -->
        <header class="dc-password-header">

            <div class="dc-password-icon">
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <rect x="3" y="11" width="18" height="10" rx="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    <path d="M12 15v2"></path>
                </svg>
            </div>

            <div>
                <h2 class="dc-password-title">
                    {{ __('Update Password') }}
                </h2>

                <p class="dc-password-description">
                    {{ __('Keep your DentaCare account secure by using a strong, unique password.') }}
                </p>
            </div>

        </header>

        <!-- Security Reminder -->
        <div class="dc-security-note">
            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"></path>
                <path d="m9 12 2 2 4-4"></path>
            </svg>

            <p>
                <strong>Security Tip</strong><br>
                Use a password that is difficult to guess. Avoid reusing
                passwords from your other accounts.
            </p>
        </div>

        <!-- Update Password Form -->
        <form
            method="post"
            action="{{ route('password.update') }}"
            class="dc-password-form"
            x-data="{
                showCurrent: false,
                showNew: false,
                showConfirmation: false
            }"
        >
            @csrf
            @method('put')

            <!-- Current Password -->
            <div class="dc-password-group">
                <label
                    for="update_password_current_password"
                    class="dc-password-label"
                >
                    {{ __('Current Password') }}
                </label>

                <div class="dc-password-input-wrap">
                    <input
                        id="update_password_current_password"
                        name="current_password"
                        x-bind:type="showCurrent ? 'text' : 'password'"
                        class="dc-password-input"
                        autocomplete="current-password"
                        placeholder="Enter your current password"
                        required
                    >

                    <button
                        type="button"
                        class="dc-password-toggle"
                        x-on:click="showCurrent = !showCurrent"
                        x-bind:aria-label="showCurrent ? 'Hide current password' : 'Show current password'"
                        x-bind:title="showCurrent ? 'Hide password' : 'Show password'"
                    >
                        <svg x-show="!showCurrent"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>

                        <svg x-cloak
                             x-show="showCurrent"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="m3 3 18 18"></path>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                            <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a14 14 0 0 1-3 3.8"></path>
                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"></path>
                        </svg>
                    </button>
                </div>

                @if ($errors->updatePassword->get('current_password'))
                    <div class="dc-password-error">
                        @foreach ($errors->updatePassword->get('current_password') as $message)
                            <div>{{ $message }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- New Password -->
            <div class="dc-password-group">
                <label
                    for="update_password_password"
                    class="dc-password-label"
                >
                    {{ __('New Password') }}
                </label>

                <div class="dc-password-input-wrap">
                    <input
                        id="update_password_password"
                        name="password"
                        x-bind:type="showNew ? 'text' : 'password'"
                        class="dc-password-input"
                        autocomplete="new-password"
                        placeholder="Enter your new password"
                        required
                    >

                    <button
                        type="button"
                        class="dc-password-toggle"
                        x-on:click="showNew = !showNew"
                        x-bind:aria-label="showNew ? 'Hide new password' : 'Show new password'"
                        x-bind:title="showNew ? 'Hide password' : 'Show password'"
                    >
                        <svg x-show="!showNew"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>

                        <svg x-cloak
                             x-show="showNew"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="m3 3 18 18"></path>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                            <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a14 14 0 0 1-3 3.8"></path>
                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"></path>
                        </svg>
                    </button>
                </div>

                @if ($errors->updatePassword->get('password'))
                    <div class="dc-password-error">
                        @foreach ($errors->updatePassword->get('password') as $message)
                            <div>{{ $message }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Confirm Password -->
            <div class="dc-password-group">
                <label
                    for="update_password_password_confirmation"
                    class="dc-password-label"
                >
                    {{ __('Confirm New Password') }}
                </label>

                <div class="dc-password-input-wrap">
                    <input
                        id="update_password_password_confirmation"
                        name="password_confirmation"
                        x-bind:type="showConfirmation ? 'text' : 'password'"
                        class="dc-password-input"
                        autocomplete="new-password"
                        placeholder="Re-enter your new password"
                        required
                    >

                    <button
                        type="button"
                        class="dc-password-toggle"
                        x-on:click="showConfirmation = !showConfirmation"
                        x-bind:aria-label="showConfirmation ? 'Hide password confirmation' : 'Show password confirmation'"
                        x-bind:title="showConfirmation ? 'Hide password' : 'Show password'"
                    >
                        <svg x-show="!showConfirmation"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>

                        <svg x-cloak
                             x-show="showConfirmation"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="m3 3 18 18"></path>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                            <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a14 14 0 0 1-3 3.8"></path>
                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"></path>
                        </svg>
                    </button>
                </div>

                @if ($errors->updatePassword->get('password_confirmation'))
                    <div class="dc-password-error">
                        @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                            <div>{{ $message }}</div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Save Button and Success Message -->
            <div class="dc-password-actions">

                <button type="submit" class="dc-password-save">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"></path>
                        <path d="M17 21v-8H7v8"></path>
                        <path d="M7 3v5h8"></path>
                    </svg>

                    {{ __('Save Password') }}
                </button>

                @if (session('status') === 'password-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="dc-password-saved"
                        role="status"
                    >
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="m5 12 4 4L19 6"></path>
                        </svg>

                        {{ __('Password updated successfully!') }}
                    </p>
                @endif

            </div>
        </form>

    </div>
</section>