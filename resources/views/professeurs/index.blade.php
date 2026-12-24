<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des professeurs</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FCE7F3;
            padding: 30px;
        }

        h1 {
            color: #831843;
            text-align: center;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #C21870;
            text-align: center;
        }

        th {
            background: #831843;
            color: white;
        }
    </style>
</head>

<body>

    <h1>Gestion des professeurs</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
            </tr>
        </thead>

        <tbody>
            @forelse($professeurs as $professeur)
                <tr>
                    <td>{{ $professeur->id }}</td>
                    <td>{{ $professeur->name }}</td>
                    <td>{{ $professeur->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Aucun professeur trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>