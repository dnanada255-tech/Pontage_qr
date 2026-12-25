<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des modules</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            margin: 0;
            padding: 40px;
            color: #222222;
        }

        .container {
            width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border: 1px solid #DCE2EA;
            border-radius: 8px;
        }

        h2 {
            color: #203F63;
        }

        a.button, button {
            display: inline-block;
            padding: 10px 15px;
            background: #203F63;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
        }

        .modifier {
            background: #203F63;
        }

        .supprimer {
            background: #B91C1C;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #DCE2EA;
            text-align: left;
        }

        th {
            background: #203F63;
            color: white;
        }

        tr:hover {
            background: #EEF2F7;
        }

        .success {
            background: #DCFCE7;
            color: #166534;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Liste des modules</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <a href="{{ route('modules.create') }}" class="button">
        + Ajouter un module
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom du module</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($modules as $module)
                <tr>
                    <td>{{ $module->id }}</td>

                    <td>{{ $module->name }}</td>

                    <td>
                        <a href="{{ route('modules.edit', $module->id) }}"
                           class="button modifier">
                            Modifier
                        </a>

                        <form method="POST"
                              action="{{ route('modules.destroy', $module->id) }}"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce module ?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="supprimer">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Aucun module disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>