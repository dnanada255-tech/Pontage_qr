<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace administrateur - Pointage QR</title>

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

        /* Navbar */
        .navbar {
            background: white;
            padding: 22px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            color: #2563EB;
            font-size: 26px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #374151;
            font-size: 17px;
        }

        .nav-links a:hover {
            color: #2563EB;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-name {
            color: #374151;
            font-size: 17px;
        }

        .logout-btn {
            background: #DC3545;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 15px;
        }

        .logout-btn:hover {
            background: #BB2D3B;
        }

        /* Contenu */
        .container {
            max-width: 1700px;
            margin: auto;
            padding: 90px 60px 50px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }

        .welcome h1 {
            color: #59418C;
            font-size: 38px;
            margin: 0 0 12px;
        }

        .welcome p {
            color: #777;
            font-size: 19px;
            margin: 0;
        }

        .welcome-box {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            color: #59418C;
            font-size: 17px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }

        /* Cartes */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card {
            background: white;
            padding: 30px;
            min-height: 220px;
            border-radius: 17px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            transition: 0.2s;
            border: 1px solid #F0F0F0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 7px 18px rgba(0,0,0,0.09);
        }

        .icon-box {
            width: 58px;
            height: 58px;
            background: #F0EBF8;
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            margin-bottom: 22px;
        }

        .card h3 {
            color: #59418C;
            font-size: 21px;
            margin: 0 0 12px;
        }

        .card p {
            color: #666;
            font-size: 17px;
            margin: 0;
            line-height: 1.5;
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 18px;
            }

            .nav-links {
                gap: 15px;
            }

            .container {
                padding: 40px 18px;
            }

            .welcome h1 {
                font-size: 28px;
            }

            .welcome p {
                font-size: 16px;
            }

            .user-info {
                gap: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            Pointage QR
        </a>

        <div class="nav-links">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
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

    <!-- Dashboard -->
    <div class="container">

        <div class="welcome">

            <div>
                <h1>Espace administrateur</h1>

                <p>
                    Gérez les utilisateurs et les éléments de votre plateforme.
                </p>
            </div>

            <div class="welcome-box">
                Bienvenue,
                <strong>{{ Auth::user()->name }}</strong>
            </div>

        </div>

        <!-- Cartes de gestion -->
        <div class="cards">

            <!-- Étudiants -->
            <a href="{{ route('admin.students.index') }}" class="card-link">
                <div class="card">

                    <div class="icon-box">👨‍🎓</div>

                    <h3>Étudiants</h3>

                    <p>
                        Consulter et gérer les comptes des étudiants.
                    </p>

                </div>
            </a>

            <!-- Professeurs -->
            <a href="{{ route('professeurs.index') }}" class="card-link">
                <div class="card">

                    <div class="icon-box">👨‍🏫</div>

                    <h3>Professeurs</h3>

                    <p>
                        Consulter et gérer les comptes des professeurs.
                    </p>

                </div>
            </a>

            <!-- Groupes -->
            <a href="{{ route('admin.groups.index') }}" class="card-link">
                <div class="card">

                    <div class="icon-box">👥</div>

                    <h3>Groupes</h3>

                    <p>
                        Consulter et gérer les groupes des étudiants.
                    </p>

                </div>
            </a>

            <!-- Modules -->
            <a href="{{ route('modules.index') }}" class="card-link">
                <div class="card">

                    <div class="icon-box">📚</div>

                    <h3>Modules</h3>

                    <p>
                        Consulter et gérer les modules enseignés.
                    </p>

                </div>
            </a>

            <!-- Affectations -->
            <a href="{{ route('affectations.index') }}" class="card-link">
                <div class="card">

                    <div class="icon-box">📋</div>

                    <h3>Affectations</h3>

                    <p>
                        Gérer les affectations des professeurs aux groupes et modules.
                    </p>

                </div>
            </a>

        </div>

    </div>

</body>
</html>
