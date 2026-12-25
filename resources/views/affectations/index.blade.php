<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des affectations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            margin: 0;
            padding: 30px;
            color: #222222;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #203F63;
            text-align: center;
        }

        .btn {
            display: inline-block;
            background: #203F63;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .btn:hover {
            background: #172F4A;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Gestion des affectations</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <a href="{{ route('affectations.create') }}" class="btn">
        + Nouvelle affectation
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Groupe</th>
                <th>Module</th>
                <th>Professeur</th>
            </tr>
        </thead>

        <tbody>
            @forelse($affectations as $affectation)
                <tr>
                    <td>{{ $affectation->id }}</td>
                    <td>{{ $affectation->groupe }}</td>
                    <td>{{ $affectation->module }}</td>
                    <td>{{ $affectation->professeur }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Aucune affectation pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>