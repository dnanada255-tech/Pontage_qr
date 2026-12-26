<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports - Espace Professeur</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            padding: 30px;
            color: #222222;
        }

        h1 {
            color: #203F63;
            text-align: center;
        }

        .description {
            text-align: center;
            margin-bottom: 25px;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin: 25px 0;
            flex-wrap: wrap;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            flex: 1;
            min-width: 180px;
            text-align: center;
            border: 1px solid #DCE2EA;
        }

        .card h3 {
            color: #203F63;
        }

        .number {
            font-size: 28px;
            font-weight: bold;
        }

        .buttons {
            margin: 20px 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            margin: 4px;
        }

        .btn-primary {
            background: #203F63;
        }

        .btn-success {
            background: #198754;
        }

        .btn-danger {
            background: #C2185B;
        }

        .btn:hover {
            opacity: 0.85;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #DCE2EA;
            text-align: center;
        }

        th {
            background: #203F63;
            color: white;
        }

        tr:hover {
            background: #EEF2F7;
        }

        .empty {
            padding: 20px;
            text-align: center;
        }

        @media print {
            .buttons, .back {
                display: none;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body>

    <h1>Rapports et Statistiques</h1>

    <p class="description">
        Consultez les statistiques de vos séances et les résultats des présences.
    </p>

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

    <br>

    <a href="{{ route('professor.dashboard') }}" class="btn btn-primary back">
        ← Retour à l'espace professeur
    </a>

</body>
</html>