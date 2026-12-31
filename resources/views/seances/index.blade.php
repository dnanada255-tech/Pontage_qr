<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes séances - Pointage QR</title>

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
            font-weight: 500;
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
            max-width: 1450px;
            margin: auto;
            padding: 55px 40px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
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

        .header-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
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

        .btn-success {
            background: #198754;
            color: white;
        }

        .btn-success:hover {
            background: #146C43;
        }

        .btn-danger {
            background: #DC3545;
            color: white;
        }

        .btn-danger:hover {
            background: #BB2D3B;
        }

        .alert {
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #D1E7DD;
            color: #0F5132;
        }

        .alert-error {
            background: #F8D7DA;
            color: #842029;
        }

        .errors {
            background: #F8D7DA;
            color: #842029;
            padding: 15px 35px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .table-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #F0EBF8;
        }

        th {
            color: #59418C;
            font-size: 14px;
            font-weight: 700;
            padding: 17px 15px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 17px 15px;
            border-bottom: 1px solid #EEEEF2;
            font-size: 14px;
            color: #555;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #FAF9FC;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }

        .status-running {
            background: #D1E7DD;
            color: #0F5132;
        }

        .status-finished {
            background: #E2E3E5;
            color: #41464B;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .actions .btn {
            padding: 9px 12px;
            font-size: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 45px 20px;
            color: #888;
        }

        .empty-state h3 {
            color: #59418C;
            margin-bottom: 10px;
        }

        @media (max-width: 750px) {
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

            .table-card {
                padding: 15px;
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
        <span class="user-name">
            {{ Auth::user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Log Out
            </button>
        </form>
    </div>

</nav>

<div class="container">

    <div class="page-header">

        <div>
            <h1>Mes séances</h1>
            <p>Consultez et gérez vos séances de pointage.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('seances.create') }}" class="btn btn-primary">
                + Nouvelle séance
            </a>

            <a href="{{ route('professeur.espace') }}" class="btn btn-outline">
                Retour au dashboard
            </a>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-card">

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Groupe</th>
                        <th>Module</th>
                        <th>Date de début</th>
                        <th>Date de fin</th>
                        <th>Statut</th>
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

                            <td>

                                @if(!$seance->start_time)
                                    <span class="status status-pending">
                                        En attente
                                    </span>

                                @elseif(!$seance->end_time)
                                    <span class="status status-running">
                                        En cours
                                    </span>

                                @else
                                    <span class="status status-finished">
                                        Terminée
                                    </span>
                                @endif

                            </td>

                            <td>

                                <div class="actions">

                                    @if(!$seance->start_time)

                                        <form method="POST" action="{{ route('seances.start', $seance->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-primary">
                                                Démarrer
                                            </button>
                                        </form>

                                    @elseif(!$seance->end_time)

                                        <form method="POST" action="{{ route('seances.close', $seance->id) }}">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-danger">
                                                Terminer
                                            </button>
                                        </form>

                                        <a href="{{ route('professor.sessions.qrcode', $seance->id) }}"
                                           class="btn btn-success">
                                            QR Code
                                        </a>

                                    @else

                                        <span style="color:#888;">
                                            Séance terminée
                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <h3>Aucune séance disponible</h3>
                                    <p>Vous n'avez pas encore créé de séance.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>