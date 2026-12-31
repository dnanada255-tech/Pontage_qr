<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des présences</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333333;
            margin: 25px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #59418C;
            padding-bottom: 15px;
        }

        h2 {
            color: #59418C;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777777;
            font-size: 10px;
        }

        .date {
            text-align: right;
            margin-bottom: 15px;
            color: #555555;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #DCD6E8;
            padding: 8px 5px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #59418C;
            color: white;
            font-size: 9px;
        }

        tr:nth-child(even) {
            background-color: #F0ECF7;
        }

        .present {
            color: #287A58;
            font-weight: bold;
        }

        .absent {
            color: #C0392B;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 15px;
            color: #777777;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #888888;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Liste des présences des étudiants</h2>
        <p class="subtitle">
            Application de gestion des présences par QR Code
        </p>
    </div>

    <p class="date">
        Date d'édition : {{ date('d/m/Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Groupe</th>
                <th>Module</th>
                <th>Date de séance</th>
                <th>Nom étudiant</th>
                <th>Email</th>
                <th>Statut</th>
                <th>Heure de présence</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sessions as $session)

                @foreach($session->groupModule->group->students as $student)

                    @php
                        $attendance = $session->attendances
                            ->firstWhere('student_id', $student->id);

                        $status = $attendance->status ?? 'absent';
                    @endphp

                    <tr>
                        <td>{{ $session->groupModule->group->name ?? '-' }}</td>

                        <td>{{ $session->groupModule->module->name ?? '-' }}</td>

                        <td>
                            {{ $session->start_time?->format('d/m/Y H:i') ?? '-' }}
                        </td>

                        <td>{{ $student->name }}</td>

                        <td>{{ $student->email }}</td>

                        <td class="{{ $status === 'present' ? 'present' : 'absent' }}">
                            {{ $status === 'present' ? 'Présent' : 'Absent' }}
                        </td>

                        <td>
                            {{ $attendance?->marked_at?->format('H:i') ?? '-' }}
                        </td>
                    </tr>

                @endforeach

            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Aucune séance disponible.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Document généré automatiquement par l'application de gestion des présences.
    </div>

</body>
</html>
