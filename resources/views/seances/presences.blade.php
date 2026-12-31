<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présences et absences - Pointage QR</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #F4F5F9;
            color: #444;
        }

        .navbar {
            background: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .brand {
            color: #59418C;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #444;
            font-size: 16px;
        }

        .nav-links a:hover {
            color: #59418C;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-name {
            color: #444;
            font-size: 15px;
        }

        .logout-btn {
            background: #DC3545;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #BB2D3B;
        }

        .container {
            max-width: 1350px;
            margin: auto;
            padding: 55px 35px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: #59418C;
            font-size: 32px;
            margin: 0 0 10px;
        }

        .page-header p {
            color: #777;
            font-size: 16px;
            margin: 0;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .info-card h2 {
            color: #59418C;
            font-size: 20px;
            margin: 0 0 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .info-item {
            background: #F8F7FB;
            padding: 16px;
            border-radius: 10px;
        }

        .info-item strong {
            display: block;
            color: #59418C;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-item span {
            color: #555;
            font-size: 15px;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .table-card h2 {
            color: #59418C;
            font-size: 21px;
            margin: 0 0 22px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: #F0EBF8;
        }

        th {
            color: #59418C;
            padding: 16px;
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #EEEEF2;
            font-size: 14px;
            color: #555;
        }

        tbody tr:hover {
            background: #FAF9FC;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .present {
            background: #D1E7DD;
            color: #0F5132;
        }

        .absent {
            background: #F8D7DA;
            color: #842029;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 30px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
        }

        .btn-primary {
            background: #59418C;
            color: white;
        }

        .btn-primary:hover {
            background: #46336F;
        }

        .btn-outline {
            background: white;
            color: #59418C;
            border: 1px solid #59418C;
        }

        .btn-outline:hover {
            background: #F0EBF8;
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 18px 20px;
            }

            .nav-links {
                gap: 15px;
            }

            .container {
                padding: 35px 18px;
            }

            .page-header h1 {
                font-size: 26px;
            }

            .info-card, .table-card {
                padding: 20px;
            }

            .user-info {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">

    <a href="{{ route('professeur.espace') }}" class="brand">
        Pointage QR
    </a>

    <div class="nav-links">
        <a href="{{ route('professeur.espace') }}">Dashboard</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
    </div>

    <div class="user-info">
        <span class="user-name">{{ Auth::user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Log Out</button>
        </form>
    </div>

</nav>

<div class="container">

    <div class="page-header">
        <h1>Présences et absences</h1>
        <p>Consultez la liste des étudiants présents et absents pendant cette séance.</p>
    </div>

    <div class="info-card">

        <h2>Informations de la séance</h2>

        <div class="info-grid">

            <div class="info-item">
                <strong>Groupe</strong>
                <span>{{ $seance->affectation->groupe->name ?? 'Non défini' }}</span>
            </div>

            <div class="info-item">
                <strong>Module</strong>
                <span>{{ $seance->affectation->module->name ?? 'Non défini' }}</span>
            </div>

            <div class="info-item">
                <strong>Date de début</strong>
                <span>
                    {{ $seance->start_time ? $seance->start_time->format('d/m/Y H:i') : '-' }}
                </span>
            </div>

        </div>

    </div>

    <div class="table-card">

        <h2>Liste des étudiants</h2>

        <div class="table-wrapper">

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
                                    <span class="status present">Présent</span>
                                @else
                                    <span class="status absent">Absent</span>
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

        </div>

    </div>

    <div class="buttons">

        <a href="{{ route('seances.index') }}" class="btn btn-outline">
            ← Retour aux séances
        </a>

        <a href="{{ route('professor.dashboard') }}" class="btn btn-primary">
            Retour à l'espace professeur
        </a>

    </div>

</div>

</body>
</html>