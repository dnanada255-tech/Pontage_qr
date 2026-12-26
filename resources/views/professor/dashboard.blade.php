<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Professeur - Pointage QR</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #F4F5F9;
            color: #222222;
        }

        header {
            background-color: #203F63;
            color: white;
            padding: 20px;
        }

        .container {
            padding: 30px;
        }

        h1 {
            color: #203F63;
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
            border: 1px solid #DCE2EA;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-decoration: none;
            color: inherit;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            background: #EEF2F7;
        }

        .card h3 {
            color: #203F63;
        }

        button {
            background-color: #B91C1C;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 25px;
        }

        button:hover {
            opacity: 0.85;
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

            <a href="{{ route('professeur.espace') }}" class="card">
                <h3>Mes groupes</h3>
                <p>Consulter les groupes qui vous sont affectés.</p>
            </a>

            <a href="{{ route('professeur.espace') }}" class="card">
                <h3>Mes modules</h3>
                <p>Consulter les modules que vous enseignez.</p>
            </a>

            <a href="{{ route('seances.index') }}" class="card">
                <h3>Séances</h3>
                <p>Créer et gérer vos séances de cours.</p>
            </a>

            <a href="{{ route('seances.presences', 1) }}" class="card">
                <h3>Présences</h3>
                <p>Consulter les listes de présence et d'absence.</p>
            </a>

            <a href="{{ route('professor.reports') }}" class="card">
                <h3>Rapports</h3>
                <p>Consulter les statistiques des séances et des présences.</p>
            </a>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>

    </div>

</body>
</html>