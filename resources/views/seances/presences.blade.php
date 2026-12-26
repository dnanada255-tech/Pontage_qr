<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Présences et absences</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #F4F5F9;
            margin: 0;
            padding: 30px;
            color: #222222;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border: 1px solid #DCE2EA;
            border-radius: 12px;
        }

        h1 {
            color: #203F63;
        }

        .info {
            margin-bottom: 20px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border: 1px solid #DCE2EA;
            text-align: center;
        }

        th {
            background-color: #203F63;
            color: white;
        }

        .present {
            color: #047857;
            font-weight: bold;
        }

        .absent {
            color: #B91C1C;
            font-weight: bold;
        }

        .empty {
            padding: 20px;
            color: #777;
        }

        .btn {
            display: inline-block;
            background-color: #203F63;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
            margin-right: 10px;
        }

        .btn:hover {
            background-color: #172F4A;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Présences et absences</h1>

    <div class="info">
        <p><strong>Groupe :</strong>
            {{ $seance->affectation->groupe->name ?? 'Non défini' }}
        </p>

        <p><strong>Module :</strong>
            {{ $seance->affectation->module->name ?? 'Non défini' }}
        </p>

        <p><strong>Date de début :</strong>
            {{ $seance->start_time ? $seance->start_time->format('d/m/Y H:i') : '-' }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nom et prénom</th>
                <th>Email</th>
                <th>Statut</th>
                <th>Date et heure</th>
            </tr>
        </thead>

        <tbody>
            @forelse($presences as $presence)
                <tr>
                    <td>{{ $presence->etudiant }}</td>
                    <td>{{ $presence->email }}</td>

                    <td>
                        @if($presence->status == 'present')
                            <span class="present">Présent</span>
                        @else
                            <span class="absent">Absent</span>
                        @endif
                    </td>

                    <td>{{ $presence->marked_at ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">
                        Aucun étudiant enregistré pour cette séance.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('seances.index') }}" class="btn">
        Retour aux séances
    </a>

    <a href="{{ route('professor.dashboard') }}" class="btn">
        ← Retour à l'espace professeur
    </a>

</div>

</body>
</html>