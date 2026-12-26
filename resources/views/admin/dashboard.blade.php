
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pointage QR</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f2f4f8;
        }

        header {
            background-color: #1e3a5f;
            color: white;
            padding: 20px;
        }

        .container {
            padding: 30px;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card {
            background: white;
            padding: 25px;
            width: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: 0.2s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        .card h3 {
            color: #1e3a5f;
        }

        .card p {
            color: #666;
        }

        button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 30px;
        }

        button:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>

<body>

    <header>
        <h2>Pointage QR - Administration</h2>
    </header>

    <div class="container">

        <h1>Bienvenue dans l'espace Administrateur</h1>

        <p>Gérez les éléments de votre plateforme.</p>

        <div class="cards">

            <!-- Étudiants -->
            <a href="{{ route('admin.students.index') }}" class="card-link">
                <div class="card">
                    <h3>Étudiants</h3>
                    <p>Gestion des étudiants</p>
                </div>
            </a>

            <!-- Professeurs -->
            <a href="{{ route('professeurs.index') }}" class="card-link">
                <div class="card">
                    <h3>Professeurs</h3>
                    <p>Gestion des professeurs</p>
                </div>
            </a>

            <!-- Groupes -->
            <a href="{{ route('admin.groups.index') }}" class="card-link">
                <div class="card">
                    <h3>Groupes</h3>
                    <p>Gestion des groupes</p>
                </div>
            </a>

            <!-- Modules -->
            <a href="{{ route('modules.index') }}" class="card-link">
                <div class="card">
                    <h3>Modules</h3>
                    <p>Gestion des modules</p>
                </div>
            </a>

            <!-- Affectations -->
            <a href="{{ route('affectations.index') }}" class="card-link">
                <div class="card">
                    <h3>Affectations</h3>
                    <p>Gestion des affectations</p>
                </div>
            </a>

        </div>

        <!-- Déconnexion -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>

    </div>

</body>
</html>
