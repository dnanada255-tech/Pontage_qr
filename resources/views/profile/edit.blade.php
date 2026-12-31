
<x-app-layout>

    <style>
        body {
            background: #F4F5F9;
        }

        .profile-container {
            max-width: 950px;
            margin: auto;
            padding: 35px 20px;
        }

        .profile-heading {
            margin-bottom: 25px;
        }

        .profile-heading h1 {
            color: #59418c;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .profile-heading p {
            color: #777;
            font-size: 14px;
        }

        .profile-card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            border: 1px solid #eee;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            margin-bottom: 22px;
        }

        .profile-card h3 {
            color: #59418c;
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .profile-card p {
            color: #777;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .profile-card button {
            background: #59418c !important;
            color: white !important;
            border-radius: 7px !important;
            padding: 9px 20px !important;
            transition: 0.3s;
        }

        .profile-card button:hover {
            background: #44316f !important;
        }

        @media (max-width: 640px) {
            .profile-container {
                padding: 20px 12px;
            }

            .profile-card {
                padding: 20px;
            }
        }
    </style>

    <x-slot name="header">
        <div style="display:flex; align-items:center; gap:10px;">
            <span style="font-size:23px;">👤</span>
            <h2 style="font-size:22px; font-weight:bold; color:#59418c;">
                Mon profil
            </h2>
        </div>
    </x-slot>

    <div class="profile-container">

        <div class="profile-heading">
            <h1>Paramètres du compte</h1>
            <p>Consultez et gérez vos informations personnelles et la sécurité de votre compte.</p>
        </div>

        <!-- Informations personnelles -->
        <div class="profile-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Mot de passe -->
        <div class="profile-card">
            @include('profile.partials.update-password-form')
        </div>

        <!-- Suppression du compte -->
        <div class="profile-card">
            @include('profile.partials.delete-user-form')
        </div>

        <div style="text-align:center; margin-top:25px;">
            <a href="{{ url()->previous() }}"
               style="color:#59418c; text-decoration:none; font-weight:600;">
                ← Retour
            </a>
        </div>

    </div>

</x-app-layout>
