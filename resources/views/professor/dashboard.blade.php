
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Professeur - Pointage QR</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f2f4f8;
        }

        header {
            background-color: #176b68;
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
            width: 220px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .card h3 {
            color: #176b68;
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
        <h2>Pointage QR - Espace Professeur</h2>
    </header>

    <div class="container">

        <h1>Bienvenue dans votre espace Professeur</h1>

        <p>Gérez vos groupes, vos modules et les séances de pointage.</p>

        <div class="cards">

            <div class="card">
                <h3>Mes groupes</h3>
                <p>Consulter les groupes qui vous sont affectés.</p>
            </div>

            <div class="card">
                <h3>Mes modules</h3>
                <p>Consulter les modules que vous enseignez.</p>
            </div>

            <div class="card">
                <h3>Séances</h3>
                <p>Créer et gérer vos séances de cours.</p>
            </div>

            <div class="card">
                <h3>Présences</h3>
                <p>Consulter les listes de présence et d'absence.</p>
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>

    </div>

</body>
</html>
