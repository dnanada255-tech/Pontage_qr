
<section class="profile-information">

    <style>
        .profile-information .section-title {
            color: #59418c;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .profile-information .section-description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .profile-information .field-group {
            margin-bottom: 20px;
        }

        .profile-information .field-label {
            display: block;
            color: #444;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .profile-information .field-input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .profile-information .field-input:focus {
            border-color: #59418c;
            box-shadow: 0 0 0 3px rgba(89,65,140,0.10);
        }

        .profile-information .save-button {
            background: #59418c;
            color: white;
            padding: 10px 23px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .profile-information .save-button:hover {
            background: #44316f;
        }

        .profile-information .saved-message {
            color: #16803c;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-information .verification-button {
            color: #59418c;
            text-decoration: underline;
            font-size: 13px;
            cursor: pointer;
        }
    </style>

    <header>
        <h2 class="section-title">
            Informations personnelles
        </h2>

        <p class="section-description">
            Modifiez votre nom et votre adresse email.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6">
        @csrf
        @method('patch')

        <!-- Nom -->
        <div class="field-group">
            <label for="name" class="field-label">
                Nom complet
            </label>

            <input
                id="name"
                name="name"
                type="text"
                class="field-input"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email -->
        <div class="field-group">
            <label for="email" class="field-label">
                Adresse email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                class="field-input"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="text-sm text-gray-700">
                        Votre adresse email n'est pas encore vérifiée.
                    </p>

                    <button
                        form="send-verification"
                        class="verification-button mt-2"
                    >
                        Renvoyer le lien de vérification
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-green-600">
                            Un nouveau lien de vérification a été envoyé.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Bouton -->
        <div class="flex items-center gap-4">

            <button type="submit" class="save-button">
                Enregistrer les modifications
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="saved-message"
                >
                    Modifications enregistrées !
                </p>
            @endif

        </div>

    </form>

</section>
