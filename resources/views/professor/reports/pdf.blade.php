<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des présences</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #831843;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: center;
        }

        th {
            background-color: #831843;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #FCE7F3;
        }

        .present {
            color: green;
            font-weight: bold;
        }

        .absent {
            color: red;
            font-weight: bold;
        }

        .date {
            text-align: right;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <h2>Liste des présences des étudiants</h2>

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
                    <td colspan="7">Aucune séance disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>