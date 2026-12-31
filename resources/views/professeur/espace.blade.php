
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Professeur - Pointage QR</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #F4F5F9;
            color: #444;
        }

        /* Navbar */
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
            gap: 25px;
            align-items: center;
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

        /* Main container */
        .container {
            max-width: 1250px;
            margin: auto;
            padding: 55px 35px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: #59418C;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #777;
            font-size: 16px;
        }

        /* Welcome card */
        .welcome {
            background: white;
            padding: 28px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .welcome h2 {
            color: #59418C;
            font-size: 23px;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #666;
            font-size: 15px;
            margin-top: 8px;
        }

        /* Table card */
        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card h3 {
            color: #59418C;
            font-size: 21px;
            margin-bottom: 22px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
        }

        th {
            background: #F0EBF8;
            color: #59418C;
            padding: 16px;
            text-align: left;
            font-size: 14px;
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

        .empty {
            text-align: center;
            color: #888;
            padding: 30px;
        }

        /* Back button */
        .back-btn {
            display: inline-block;
            margin-top: 28px;
            padding: 12px 22px;
            background: #59418C;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-btn:hover {
            background: #46336F;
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

            .user-info {
                width: 100%;
                justify-content: space-between;
            }

            .welcome, .card {
                padding: 20px;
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
            <span class="user-name">{{ $professeur->name }}</span>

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
            <h1>Espace professeur</h1>
            <p>Consultez vos informations, vos groupes et vos modules.</p>
        </div>

        <div class="welcome">
            <h2>Bienvenue, {{ $professeur->name }}</h2>
            <p>Bienvenue dans votre espace personnel.</p>
            <p>Email : {{ $professeur->email }}</p>
        </div>

        <div class="card">

            <h3>Mes groupes et modules</h3>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Groupe</th>
                            <th>Module</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($affectations as $affectation)
                            <tr>
                                <td>{{ $affectation->groupe }}</td>
                                <td>{{ $affectation->module }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="empty">
                                    Aucune affectation pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

        </div>

        <a href="{{ route('professor.dashboard') }}" class="back-btn">
            ← Retour à l'espace professeur
        </a>

    </div>

</body>
</html>
