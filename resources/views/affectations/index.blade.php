
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des affectations - Pointage QR</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            margin: 0;
            padding: 35px;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: white;
            padding: 18px 35px;
            margin: -35px -35px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            color: #2563EB;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .navbar-links a {
            color: #475569;
            text-decoration: none;
            font-size: 14px;
        }

        .navbar-links a:hover {
            color: #2563EB;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        /* En-tête */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #203F63;
            font-size: 28px;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #777;
            margin: 0;
        }

        /* Boutons */
        .btn {
            display: inline-block;
            padding: 9px 15px;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            margin: 2px;
            transition: 0.2s;
        }

        .btn:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        .btn-retour {
            background: #64748B;
        }

        .btn-ajouter {
            background: #2563EB;
            padding: 11px 18px;
            font-size: 14px;
        }

        /* Messages */
        .success {
            background: #DCFCE7;
            color: #166534;
            padding: 13px;
            margin: 15px 0;
            border-radius: 7px;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 13px;
            margin: 15px 0;
            border-radius: 7px;
        }

        /* Tableau */
        .table-box {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #E5E7EB;
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #F1F5F9;
            color: #203F63;
            font-weight: 600;
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
        }

        td {
            padding: 15px 16px;
            border-bottom: 1px solid #E5E7EB;
            color: #444;
            text-align: left;
        }

        tbody tr:hover {
            background: #F8FAFC;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        @media(max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .navbar {
                margin: -20px -12px 25px;
                padding: 16px 12px;
            }

            .navbar-links {
                gap: 12px;
            }

            .header {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar">

    <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
        Pointage QR
    </a>

    <div class="navbar-links">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
    </div>

</nav>

<div class="container">

    <!-- En-tête -->
    <div class="header">

        <div>
            <h1>Gestion des affectations</h1>

            <p class="subtitle">
                Consulter les affectations des professeurs aux groupes et modules.
            </p>
        </div>

        <a href="{{ route('affectations.create') }}" class="btn btn-ajouter">
            + Nouvelle affectation
        </a>

    </div>

    <!-- Navigation -->
    <div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-retour">
            ← Retour à l'espace administrateur
        </a>
    </div>

    <!-- Messages -->
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tableau -->
    <div class="table-box">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Groupe</th>
                    <th>Module</th>
                    <th>Professeur</th>
                </tr>
            </thead>

            <tbody>

                @forelse($affectations as $affectation)

                    <tr>
                        <td>{{ $affectation->id }}</td>

                        <td>{{ $affectation->groupe }}</td>

                        <td>{{ $affectation->module }}</td>

                        <td>{{ $affectation->professeur }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="empty">
                            Aucune affectation pour le moment.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
