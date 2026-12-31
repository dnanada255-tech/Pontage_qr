
<section class="password-section">

    <style>
        .password-section .section-title {
            color: #59418c;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .password-section .section-description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .password-section .field-group {
            margin-bottom: 20px;
        }

        .password-section .field-label {
            display: block;
            color: #444;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .password-section .field-input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .password-section .field-input:focus {
            border-color: #59418c;
            box-shadow: 0 0 0 3px rgba(89,65,140,0.10);
        }

        .password-section .save-button {
            background: #59418c;
            color: white;
            padding: 10px 23px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .password-section .save-button:hover {
            background: #44316f;
        }

        .password-section .saved-message {
            color: #16803c;
            font-size: 13px;
            font-weight: 600;
        }
    </style>

    <header>
        <h2 class="section-title">
            Sécurité du compte
        </h2>

        <p class="section-description">
            Modifiez votre mot de passe pour protéger votre compte.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6">
        @csrf
        @method('put')

        <!-- Mot de passe actuel -->
        <div class="field-group">
            <label for="update_password_current_password" class="field-label">
                Mot de passe actuel
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="field-input"
                autocomplete="current-password"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        <!-- Nouveau mot de passe -->
        <div class="field-group">
            <label for="update_password_password" class="field-label">
                Nouveau mot de passe
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                class="field-input"
                autocomplete="new-password"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Confirmation -->
        <div class="field-group">
            <label for="update_password_password_confirmation" class="field-label">
                Confirmer le nouveau mot de passe
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="field-input"
                autocomplete="new-password"
            >

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <!-- Bouton -->
        <div class="flex items-center gap-4">

            <button type="submit" class="save-button">
                Modifier le mot de passe
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="saved-message"
                >
                    Mot de passe modifié avec succès !
                </p>
            @endif

        </div>

    </form>

</section>
