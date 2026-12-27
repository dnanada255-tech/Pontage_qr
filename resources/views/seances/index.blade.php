
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes séances</title>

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
            border-radius: 12px;
            border: 1px solid #DCE2EA;
        }

        h1 {
            color: #203F63;
            margin-bottom: 25px;
        }

        .btn {
            display: inline-block;
            background-color: #203F63;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .btn:hover {
            background-color: #172F4A;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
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

        .success {
            background: #D1FAE5;
            color: #065F46;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .status {
            font-weight: bold;
        }

        .pending {
            color: #B45309;
        }

        .running {
            color: #047857;
        }

        .finished {
            color: #203F63;
        }

        .actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        button {
            border: none;
            padding: 9px 13px;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            background-color: #203F63;
        }

        button:hover {
            background-color: #172F4A;
        }

        .presence-btn {
            display: inline-block;
            padding: 9px 12px;
            background: #059669;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .presence-btn:hover {
            background: #047857;
        }

        .empty {
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Mes séances</h1>

    <a href="{{ route('seances.create') }}" class="btn">
        + Nouvelle séance
    </a>

    <a href="{{ route('professor.dashboard') }}" class="btn">
        ← Retour à l'espace professeur
    </a>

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

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Groupe</th>
                <th>Module</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($seances as $seance)

                <tr>
                    <td>
                        {{ $seance->affectation->group->name ?? 'Non défini' }}
                    </td>

                    <td>
                        {{ $seance->affectation->module->name ?? 'Non défini' }}
                    </td>

                    <td>
                        {{ $seance->start_time ? $seance->start_time->format('d/m/Y H:i') : '-' }}
                    </td>

                    <td>
                        {{ $seance->end_time ? $seance->end_time->format('d/m/Y H:i') : '-' }}
                    </td>

                    <td class="status">

                        @if($seance->end_time)
                            <span class="finished">Terminée</span>
                        @elseif($seance->start_time)
                            <span class="running">En cours</span>
                        @else
                            <span class="pending">En attente</span>
                        @endif

                    </td>

                    <td>
                        <div class="actions">

                            @if(!$seance->start_time)

                                <form action="{{ route('seances.start', $seance->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">
                                        Démarrer
                                    </button>
                                </form>

                            @elseif(!$seance->end_time)

                                <form action="{{ route('seances.close', $seance->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">
                                        Terminer
                                    </button>
                                </form>

                                <a href="{{ route('professor.sessions.qrcode', $seance->id) }}"
                                   class="presence-btn">
                                    Afficher QR Code
                                </a>

                            @else

                                <span class="finished">Séance terminée</span>

                            @endif

                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="empty">
                        Aucune séance pour le moment.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

</div>

</body>
</html>
