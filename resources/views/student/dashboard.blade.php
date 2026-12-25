
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Étudiant - Pointage QR</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f2f4f8;
        }

        header {
            background-color: #59418c;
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
            color: #59418c;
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
        <h2>Pointage QR - Espace Étudiant</h2>
    </header>

    <div class="container">

        <h1>Bienvenue dans votre espace Étudiant</h1>

        <p>Consultez vos informations et votre suivi de présence.</p>

        <div class="cards">

            <div class="card">
                <h3>Mon groupe</h3>
                <p>Consulter votre groupe et votre filière.</p>
            </div>

            <div class="card">
                <h3>Mes modules</h3>
                <p>Consulter les modules et les professeurs.</p>
            </div>

            <div class="card">
                <h3>Mes présences</h3>
                <p>Consulter votre historique de présence.</p>
            </div>

            <div class="card">
                <h3>Mes absences</h3>
                <p>Consulter vos absences.</p>
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>

    </div>

</body>
</html>
