<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Professeur</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F4F5F9;
            color: #222222;
        }

        header {
            background: #203F63;
            color: white;
            padding: 22px 40px;
        }

        header h1 {
            font-size: 25px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid #DCE2EA;
        }

        .welcome h2 {
            color: #203F63;
            margin-bottom: 10px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #DCE2EA;
        }

        .card h3 {
            color: #203F63;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #DCE2EA;
            text-align: left;
        }

        th {
            background: #EEF2F7;
            color: #203F63;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 25px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #203F63;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #31577F;
        }
    </style>
</head>

<body>

    <header>
        <h1>Pointage QR - Espace Professeur</h1>
    </header>

    <div class="container">

        <div class="welcome">
            <h2>Bienvenue, {{ $professeur->name }}</h2>
            <p>Bienvenue dans votre espace personnel.</p>
            <p>Email : {{ $professeur->email }}</p>
        </div>

        <div class="card">
            <h3>Mes groupes et modules</h3>

            <table>
                <thead>
                    <tr>
                        <th>Groupe</th>
                        <th>Module</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($affectations as $affectation)
                        <tr>
                            <td>{{ $affectation->groupe }}</td>
                            <td>{{ $affectation->module }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="empty">
                                Aucune affectation pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('professor.dashboard') }}" class="back-btn">
            ← Retour à l'espace professeur
        </a>

    </div>

</body>
</html>