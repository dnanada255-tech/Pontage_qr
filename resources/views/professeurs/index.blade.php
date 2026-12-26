<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des professeurs</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            padding: 30px;
        }

        h1 {
            color: #203F63;
            text-align: center;
        }

        .btn {
            display: inline-block;
            padding: 9px 13px;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin: 2px;
        }

        .btn-ajouter,
        .btn-modifier,
        .btn-retour {
            background: #203F63;
        }

        .btn-desactiver {
            background: #B45309;
        }

        .btn-activer {
            background: #15803D;
        }

        .btn-supprimer {
            background: #B91C1C;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .navigation {
            margin-bottom: 20px;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
            text-align: center;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
            text-align: center;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin-top: 25px;
            border-radius: 8px;
            overflow: hidden;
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

        td {
            color: #222222;
        }

        tr:hover {
            background: #EEF2F7;
        }

        .actif {
            color: #15803D;
            font-weight: bold;
        }

        .inactif {
            color: #B91C1C;
            font-weight: bold;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>

    <h1>Gestion des professeurs</h1>

    <div class="navigation">
        <a href="javascript:history.back()" class="btn btn-retour">
            ← Retour à la page précédente
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-retour">
            ← Retour à l'espace Administrateur
        </a>
    </div>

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

    <a href="{{ route('professeurs.create') }}" class="btn btn-ajouter">
        Ajouter un professeur
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($professeurs as $professeur)
                <tr>
                    <td>{{ $professeur->id }}</td>
                    <td>{{ $professeur->name }}</td>
                    <td>{{ $professeur->email }}</td>

                    <td>
                        @if($professeur->is_active)
                            <span class="actif">Actif</span>
                        @else
                            <span class="inactif">Inactif</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('professeurs.edit', $professeur->id) }}"
                           class="btn btn-modifier">
                            Modifier
                        </a>

                        <form method="POST"
                              action="{{ route('professeurs.toggleStatus', $professeur->id) }}">
                            @csrf
                            @method('PATCH')

                            @if($professeur->is_active)
                                <button type="submit" class="btn btn-desactiver">
                                    Désactiver
                                </button>
                            @else
                                <button type="submit" class="btn btn-activer">
                                    Activer
                                </button>
                            @endif
                        </form>

                        <form method="POST"
                              action="{{ route('professeurs.destroy', $professeur->id) }}"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce professeur ?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-supprimer">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun professeur trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>