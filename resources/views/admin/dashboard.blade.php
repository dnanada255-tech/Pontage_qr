
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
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

        .card {
            background: white;
            padding: 25px;
            width: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .card h3 {
            color: #1e3a5f;
        }

        button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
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

            <div class="card">
                <h3>Étudiants</h3>
                <p>Gestion des étudiants</p>
            </div>

            <div class="card">
                <h3>Professeurs</h3>
                <p>Gestion des professeurs</p>
            </div>

            <div class="card">
                <h3>Groupes</h3>
                <p>Gestion des groupes</p>
            </div>

            <div class="card">
                <h3>Modules</h3>
                <p>Gestion des modules</p>
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>

    </div>

</body>
</html>
