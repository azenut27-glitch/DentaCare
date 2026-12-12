<section class="dc-delete-section">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .dc-delete-section {
            font-family: 'Poppins', sans-serif;
            color: #244C3B;
        }

        .dc-delete-card {
            background: #ffffff;
            border: 1px solid #eee7d5;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .dc-delete-header {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }

        .dc-delete-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            background: #fff8e5;
            border: 1px solid #f5e5b5;
            border-radius: 12px;
            color: #b45309;
        }

        .dc-delete-icon svg {
            width: 24px;
            height: 24px;
        }

        .dc-delete-title {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 8px;
        }

        .dc-delete-description {
            color: #68736c;
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        .dc-delete-warning {
            background: #fffaf0;
            border: 1px solid #f5e5b5;
            border-left: 4px solid #F7C447;
            border-radius: 10px;
            padding: 16px 18px;
            margin-bottom: 22px;
        }

        .dc-delete-warning strong {
            display: block;
            color: #244C3B;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .dc-delete-warning p {
            color: #68736c;
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        .dc-delete-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: #244C3B;
            color: #ffffff;
            border: 2px solid #244C3B;
            border-radius: 10px;
            padding: 12px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease,
                        border-color 0.2s ease,
                        transform 0.2s ease;
        }

        .dc-delete-button:hover {
            background: #FF0000;
            border-color: #FF0000;
            transform: translateY(-1px);
        }

        .dc-delete-button svg {
            width: 17px;
            height: 17px;
        }

        .dc-delete-modal {
            padding: 30px;
            font-family: 'Poppins', sans-serif;
        }

        .dc-delete-modal h2 {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 12px;
        }

        .dc-delete-modal p {
            color: #68736c;
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        .dc-password-label {
            display: block;
            color: #244C3B;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .dc-password-input {
            display: block;
            width: 100%;
            box-sizing: border-box;
            background: #fdfcf9;
            border: 1px solid #e4dfd2;
            border-radius: 10px;
            padding: 12px 14px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #374151;
            outline: none;
            transition: border-color 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .dc-password-input:focus {
            border-color: #F7C447;
            box-shadow: 0 0 0 3px rgba(247, 196, 71, 0.18);
        }

        .dc-modal-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .dc-cancel-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #244C3B;
            border: 1px solid #d9dfd9;
            border-radius: 10px;
            padding: 11px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .dc-cancel-button:hover {
            background: #f7f8f5;
        }

        .dc-confirm-delete-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #b91c1c;
            color: #ffffff;
            border: 1px solid #b91c1c;
            border-radius: 10px;
            padding: 11px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .dc-confirm-delete-button:hover {
            background: #991b1b;
        }

        .dc-confirm-delete-button svg {
            width: 16px;
            height: 16px;
        }

        @media (max-width: 600px) {
            .dc-delete-card {
                padding: 22px 18px;
            }

            .dc-delete-header {
                gap: 12px;
            }

            .dc-delete-icon {
                width: 42px;
                height: 42px;
            }

            .dc-delete-title {
                font-size: 21px;
            }

            .dc-delete-modal {
                padding: 24px 20px;
            }

            .dc-delete-modal h2 {
                font-size: 21px;
            }

            .dc-modal-actions {
                flex-direction: column-reverse;
            }

            .dc-modal-actions button {
                width: 100%;
            }
        }
    </style>

    <!-- Delete Account Card -->
    <div class="dc-delete-card">

        <header class="dc-delete-header">

            <div class="dc-delete-icon">
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="M3 6h18"></path>
                    <path d="M8 6V4h8v2"></path>
                    <path d="m19 6-1 14H6L5 6"></path>
                    <path d="M10 11v5M14 11v5"></path>
                </svg>
            </div>

            <div>
                <h2 class="dc-delete-title">
                    {{ __('Delete Account') }}
                </h2>

                <p class="dc-delete-description">
                    {{ __('Deleting your account will permanently remove your account and its associated data. Please make sure you have saved any information you wish to keep before continuing.') }}
                </p>
            </div>

        </header>

        <div class="dc-delete-warning">
            <strong>Important Notice</strong>
            <p>
                This action cannot be undone. You will need to confirm your
                password before your account can be deleted.
            </p>
        </div>

        <button
            type="button"
            class="dc-delete-button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        >
            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M3 6h18"></path>
                <path d="M8 6V4h8v2"></path>
                <path d="m19 6-1 14H6L5 6"></path>
            </svg>

            {{ __('Delete Account') }}
        </button>

    </div>

    <!-- Confirmation Modal -->
    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable
    >
        <form
            method="post"
            action="{{ route('profile.destroy') }}"
            class="dc-delete-modal"
            x-data="{ showPassword: false }"
        >
            @csrf
            @method('delete')

            <div class="dc-delete-header">
                <div class="dc-delete-icon">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M12 9v4"></path>
                        <path d="M12 17h.01"></path>
                        <path d="M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"></path>
                    </svg>
                </div>

                <div>
                    <h2>
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>

                    <p>
                        {{ __('To confirm this action, please enter your password below. Your account deletion will be permanent.') }}
                    </p>
                </div>
            </div>

            <!-- Password Field -->
            <div style="margin-top: 24px;">
                <label for="delete_account_password" class="dc-password-label">
                    {{ __('Password') }}
                </label>

                <input
                    id="delete_account_password"
                    name="password"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    class="dc-password-input"
                    placeholder="{{ __('Enter your password') }}"
                    autocomplete="current-password"
                    required
                >

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    style="margin-top: 8px;"
                />
            </div>

            <!-- Modal Actions -->
            <div class="dc-modal-actions">

                <button
                    type="button"
                    class="dc-cancel-button"
                    x-on:click="$dispatch('close')"
                >
                    {{ __('Cancel') }}
                </button>

                <button type="submit" class="dc-confirm-delete-button">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M3 6h18"></path>
                        <path d="M8 6V4h8v2"></path>
                        <path d="m19 6-1 14H6L5 6"></path>
                    </svg>

                    {{ __('Permanently Delete Account') }}
                </button>

            </div>
        </form>
    </x-modal>

</section>