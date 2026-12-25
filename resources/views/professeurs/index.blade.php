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