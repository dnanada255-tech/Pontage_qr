
@extends('layouts.app')

@section('content')

<style>
    .student-page {
        background: #f4f5f8;
        min-height: calc(100vh - 70px);
        padding: 45px 20px;
    }

    .student-container {
        max-width: 1250px;
        margin: auto;
    }

    .student-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 30px;
    }

    .student-header h2 {
        color: #59418c;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .student-header p {
        color: #777;
        margin: 0;
    }

    .welcome-box {
        background: white;
        padding: 13px 20px;
        border-radius: 10px;
        color: #59418c;
        border: 1px solid #eee;
    }

    .student-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .student-card {
        display: block;
        background: white;
        padding: 25px 22px;
        border-radius: 12px;
        border: 1px solid #eee;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        text-decoration: none !important;
        color: inherit !important;
        transition: 0.2s ease;
        min-height: 145px;
    }

    .student-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(89,65,140,0.13);
        border-color: #59418c;
    }

    .card-icon {
        width: 42px;
        height: 42px;
        background: #f1ecf8;
        color: #59418c;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        margin-bottom: 15px;
    }

    .student-card h4 {
        color: #59418c;
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .student-card p {
        color: #555;
        font-size: 21px;
        font-weight: 700;
        margin: 0;
    }

    .section-title {
        color: #59418c;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .modules-box {
        background: white;
        border-radius: 12px;
        border: 1px solid #eee;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .modules-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modules-table thead {
        background: #f8f9fc;
    }

    .modules-table th {
        color: #59418c;
        font-weight: 600;
        padding: 17px 22px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .modules-table td {
        padding: 17px 22px;
        color: #555;
        border-bottom: 1px solid #eee;
    }

    .modules-table tbody tr:last-child td {
        border-bottom: none;
    }

    .modules-table tbody tr:hover {
        background: #faf9fc;
    }

    .module-name {
        color: #59418c;
        font-weight: 600;
    }

    .empty-message {
        text-align: center;
        padding: 30px;
        color: #888;
    }

    .student-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .logout-button {
        background: #dc3545;
        color: white;
        border: none;
        padding: 11px 23px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .logout-button:hover {
        background: #bb2d3b;
    }

    @media (max-width: 900px) {
        .student-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .student-page {
            padding: 25px 12px;
        }

        .student-header h2 {
            font-size: 25px;
        }

        .student-cards {
            grid-template-columns: 1fr;
        }

        .modules-box {
            overflow-x: auto;
        }

        .modules-table {
            min-width: 500px;
        }
    }
</style>

<div class="student-page">

    <div class="student-container">

        <!-- En-tête -->
        <div class="student-header">

            <div>
                <h2>Espace étudiant</h2>
                <p>Consultez vos informations et suivez votre activité académique.</p>
            </div>

            <div class="welcome-box">
                Bienvenue, <strong>{{ $student->name }}</strong>
            </div>

        </div>

        <!-- Cards -->
        <div class="student-cards">

            <a href="{{ route('student.group') }}" class="student-card">
                <div class="card-icon">👥</div>
                <h4>Mon groupe</h4>
                <p>{{ $student->group->name ?? 'Non affecté' }}</p>
            </a>

            <a href="{{ route('student.modules') }}" class="student-card">
                <div class="card-icon">📚</div>
                <h4>Mes modules</h4>
                <p>{{ $groupModules->count() }}</p>
            </a>

            <a href="{{ route('student.presences') }}" class="student-card">
                <div class="card-icon">✓</div>
                <h4>Mes présences</h4>
                <p>Consulter</p>
            </a>

            <a href="{{ route('student.absences') }}" class="student-card">
                <div class="card-icon">✕</div>
                <h4>Mes absences</h4>
                <p>Consulter</p>
            </a>

        </div>

        <!-- Liste des modules -->
        <h3 class="section-title">Détails de mes modules</h3>

        <div class="modules-box">

            <table class="modules-table">

                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Professeur</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($groupModules as $groupModule)

                        <tr>
                            <td class="module-name">
                                {{ $groupModule->module->name ?? 'Module inconnu' }}
                            </td>

                            <td>
                                {{ $groupModule->professeur->name ?? 'Non affecté' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="2" class="empty-message">
                                Aucun module disponible pour le moment.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Déconnexion -->
        <div class="student-footer">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-button">
                    Déconnexion
                </button>
            </form>

        </div>

    </div>

</div>

@endsection
