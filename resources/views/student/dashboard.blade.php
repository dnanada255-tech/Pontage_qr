
@extends('layouts.app')

@section('content')

<div class="container" style="padding: 30px;">

    <h2 style="color: #59418c; margin-bottom: 8px;">
        Espace étudiant
    </h2>

    <p style="color: #777; margin-bottom: 25px;">
        Bienvenue, {{ $student->name }}
    </p>

    <div style="
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        align-items: stretch;
    ">

        <!-- Carte Groupe -->
        <div style="background: white; padding: 20px; border-radius: 12px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
                    border: 1px solid #eee; flex: 1; min-width: 180px;">
            <h4 style="color: #59418c;">Mon groupe</h4>
            <p style="font-size: 20px; font-weight: bold; margin: 10px 0;">
                {{ $student->group->name ?? 'Non affecté' }}
            </p>
        </div>

        <!-- Carte Modules -->
        <div style="background: white; padding: 20px; border-radius: 12px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
                    border: 1px solid #eee; flex: 1; min-width: 180px;">
            <h4 style="color: #59418c;">Mes modules</h4>
            <p style="font-size: 20px; font-weight: bold; margin: 10px 0;">
                {{ $groupModules->count() }}
            </p>
        </div>

        <!-- Carte Présences -->
        <div style="background: white; padding: 20px; border-radius: 12px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
                    border: 1px solid #eee; flex: 1; min-width: 180px;">
            <h4 style="color: #59418c;">Mes présences</h4>
            <p style="font-size: 20px; font-weight: bold; margin: 10px 0;">
                Consulter
            </p>
        </div>

        <!-- Carte Absences -->
        <div style="background: white; padding: 20px; border-radius: 12px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
                    border: 1px solid #eee; flex: 1; min-width: 180px;">
            <h4 style="color: #59418c;">Mes absences</h4>
            <p style="font-size: 20px; font-weight: bold; margin: 10px 0;">
                Consulter
            </p>
        </div>

    </div>

    <!-- Liste des modules -->
    <h3 style="color: #59418c; margin-top: 35px; margin-bottom: 18px;">
        Détails de mes modules
    </h3>

    <div style="display: flex; flex-wrap: wrap; gap: 15px;">

        @forelse($groupModules as $groupModule)

            <div style="
                background: white;
                border: 1px solid #eee;
                border-radius: 12px;
                padding: 18px;
                min-width: 200px;
                flex: 1;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            ">
                <h4 style="color: #59418c;">
                    {{ $groupModule->module->name ?? 'Module' }}
                </h4>

                <p style="color: #777; margin-top: 10px;">
                    Professeur :
                    {{ $groupModule->professeur->name ?? 'Non affecté' }}
                </p>
            </div>

        @empty

            <p style="color: #888;">
                Aucun module disponible pour le moment.
            </p>

        @endforelse

    </div>

    <!-- Déconnexion -->
    <form method="POST" action="{{ route('logout') }}" style="margin-top: 30px;">
        @csrf
        <button type="submit" style="
            background: #59418c;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 8px;
            cursor: pointer;
        ">
            Déconnexion
        </button>
    </form>

</div>

@endsection
