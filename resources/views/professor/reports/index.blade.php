<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports - Espace Professeur</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        /* Navbar */
        .navbar {
            background: white;
            padding: 16px 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: #59418C;
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #444;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #59418C;
        }

        .logout-btn {
            background: #C0392B;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        /* Header */
        .page-header {
            text-align: center;
            margin: 35px 0;
        }

        h1 {
            color: #59418C;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .description {
            color: #777;
            font-size: 15px;
        }

        /* Statistics */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 30px 0;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #E8E4F0;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .card h3 {
            color: #59418C;
            font-size: 16px;
            margin-top: 0;
        }

        .number {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-top: 12px;
        }

        /* Export buttons */
        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            text-decoration: none;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
            text-align: center;
        }

        .btn:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        .btn-primary {
            background: #59418C;
            color: white;
        }

        .btn-success {
            background: #287A58;
            color: white;
        }

        .btn-danger {
            background: #C0392B;
            color: white;
        }

        /* Table */
        .table-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        .table-title {
            color: #59418C;
            font-size: 19px;
            margin: 0 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #EAE7F0;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #F0ECF7;
            color: #59418C;
            font-weight: bold;
        }

        tbody tr:hover {
            background: #F9F7FC;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: #777;
        }

        /* Back button */
        .back-container {
            margin-top: 25px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .navbar {
                padding: 15px;
            }

            .nav-links {
                gap: 12px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons .btn {
                width: 100%;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .navbar,
            .buttons,
            .back-container {
                display: none;
            }

            .card,
            .table-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .container {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">Espace Professeur</div>

        <div class="nav-links">
            <a href="{{ route('professor.dashboard') }}">Tableau de bord</a>
            <a href="{{ route('professeur.espace') }}">Mes groupes</a>
            <a href="{{ route('seances.index') }}">Mes séances</a>
            <a href="{{ route('professor.reports') }}">Rapports</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    Déconnexion
                </button>
            </form>
        </div>
    </nav>

    <!-- Header -->
    <div class="page-header">
        <h1>Rapports et Statistiques</h1>

        <p class="description">
            Consultez les statistiques de vos séances et les résultats des présences.
        </p>
    </div>

    <!-- Statistics -->
    <div class="cards">

        <div class="card">
            <h3>Total des séances</h3>
            <div class="number">{{ $statistics['sessions'] }}</div>
        </div>

        <div class="card">
            <h3>Total des présences</h3>
            <div class="number">{{ $statistics['present'] }}</div>
        </div>

        <div class="card">
            <h3>Total des absences</h3>
            <div class="number">{{ $statistics['absent'] }}</div>
        </div>

    </div>

    <!-- Export buttons -->
    <div class="buttons">

        <button class="btn btn-primary" onclick="window.print()">
            Imprimer
        </button>

        <a href="{{ route('professor.reports.export') }}" class="btn btn-primary">
            Télécharger CSV
        </a>

        <a href="{{ route('professor.reports.exportExcel') }}" class="btn btn-success">
            Télécharger Excel
        </a>

        <a href="{{ route('professor.reports.exportPdf') }}" class="btn btn-danger">
            Télécharger PDF
        </a>

    </div>

    <!-- Sessions table -->
    <div class="table-card">

        <h2 class="table-title">Détails des séances</h2>

        <table>
            <thead>
                <tr>
                    <th>Groupe</th>
                    <th>Module</th>
                    <th>Date de début</th>
                    <th>Date de fin</th>
                    <th>Étudiants</th>
                    <th>Présents</th>
                    <th>Absents</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sessions as $session)
                    <tr>
                        <td>{{ $session->groupModule->group->name ?? '-' }}</td>
                        <td>{{ $session->groupModule->module->name ?? '-' }}</td>
                        <td>{{ $session->start_time?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>{{ $session->end_time?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>{{ $session->total_students }}</td>
                        <td>{{ $session->total_present }}</td>
                        <td>{{ $session->total_absent }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Aucune séance disponible pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <!-- Back -->
    <div class="back-container">
        <a href="{{ route('professor.dashboard') }}" class="btn btn-primary">
            ← Retour à l'espace professeur
        </a>
    </div>

</div>

</body>
</html>
