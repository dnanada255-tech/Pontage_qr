
<section class="delete-account-section">

    <style>
        .delete-account-section .section-title {
            color: #b91c1c;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .delete-account-section .section-description {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .delete-account-section .delete-button {
            background: #b91c1c !important;
            color: white !important;
            padding: 10px 22px !important;
            border-radius: 8px !important;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .delete-account-section .delete-button:hover {
            background: #991b1b !important;
        }

        .delete-account-section .cancel-button {
            background: #e5e7eb !important;
            color: #333 !important;
            padding: 10px 20px !important;
            border-radius: 8px !important;
            font-weight: 600;
            cursor: pointer;
        }

        .delete-account-section .cancel-button:hover {
            background: #d1d5db !important;
        }

        .delete-account-section .modal-title {
            color: #b91c1c;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .delete-account-section .modal-description {
            color: #666;
            font-size: 14px;
            line-height: 1.7;
        }

        .delete-account-section .password-input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }

        .delete-account-section .password-input:focus {
            border-color: #59418c;
            box-shadow: 0 0 0 3px rgba(89,65,140,0.10);
        }
    </style>

    <header>
        <h2 class="section-title">
            Suppression du compte
        </h2>

        <p class="section-description">
            Une fois votre compte supprimé, toutes vos données et informations
            seront définitivement effacées. Veuillez sauvegarder les informations
            que vous souhaitez conserver avant de procéder à la suppression.
        </p>
    </header>

    <button
        type="button"
        class="delete-button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        Supprimer mon compte
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>

        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">

            @csrf
            @method('delete')

            <h2 class="modal-title">
                Êtes-vous sûr de vouloir supprimer votre compte ?
            </h2>

            <p class="modal-description">
                Cette action est irréversible. Toutes vos données seront
                définitivement supprimées. Veuillez saisir votre mot de passe
                pour confirmer la suppression de votre compte.
            </p>

            <div class="mt-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    Mot de passe
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="password-input"
                    placeholder="Saisissez votre mot de passe"
                >

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"
                />
            </div>

            <div class="mt-6 flex justify-end gap-3">

                <button
                    type="button"
                    class="cancel-button"
                    x-on:click="$dispatch('close')"
                >
                    Annuler
                </button>

                <button type="submit" class="delete-button">
                    Confirmer la suppression
                </button>

            </div>

        </form>

    </x-modal>

</section>
