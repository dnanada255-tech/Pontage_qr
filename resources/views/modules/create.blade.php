<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un module - Pointage QR</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #F4F5F9;
            color: #444;
        }

        .navbar {
            background: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .brand {
            color: #59418C;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #444;
            font-size: 16px;
        }

        .nav-links a:hover {
            color: #59418C;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-name {
            color: #444;
        }

        .logout-btn {
            background: #DC3545;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 9px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #BB2D3B;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 55px 20px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: #59418C;
            font-size: 32px;
            margin: 0 0 10px;
        }

        .page-header p {
            color: #777;
            margin: 0;
            font-size: 16px;
        }

        .form-card {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .form-card h2 {
            color: #59418C;
            font-size: 22px;
            margin: 0 0 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #DCE2EA;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #59418C;
            box-shadow: 0 0 0 3px rgba(89,65,140,0.10);
        }

        .error {
            color: #DC3545;
            font-size: 13px;
            margin-top: 7px;
        }

        .alert-error {
            background: #F8D7DA;
            color: #842029;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 22px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            text-align: center;
        }

        .btn-primary {
            background: #59418C;
            color: white;
        }

        .btn-primary:hover {
            background: #46336F;
        }

        .btn-outline {
            background: white;
            color: #59418C;
            border: 1px solid #59418C;
        }

        .btn-outline:hover {
            background: #F0EBF8;
        }

        @media(max-width: 650px) {
            .navbar {
                padding: 18px 20px;
            }

            .container {
                padding: 35px 18px;
            }

            .page-header h1 {
                font-size: 26px;
            }

            .form-card {
                padding: 25px 20px;
            }

            .user-info {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">

    <a href="{{ route('professeur.espace') }}" class="brand">
        Pointage QR
    </a>

    <div class="nav-links">
        <a href="{{ route('professeur.espace') }}">Dashboard</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
    </div>

    <div class="user-info">
        <span class="user-name">{{ Auth::user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Log Out</button>
        </form>
    </div>

</nav>

<div class="container">

    <div class="page-header">
        <h1>Ajouter un module</h1>
        <p>Remplissez les informations pour créer un nouveau module.</p>
    </div>

    <div class="form-card">

        <h2>Informations du module</h2>

        @if($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('modules.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nom du module</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Exemple : Administration des réseaux"
                    value="{{ old('name') }}"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-primary">
                    Ajouter le module
                </button>

                <a href="{{ route('modules.index') }}" class="btn btn-outline">
                    Retour à la liste
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
