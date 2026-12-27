@extends('layouts.app')

@section('content')

<div class="container" style="max-width:1100px; padding:35px 20px;">

    <h2 style="color:#59418c; font-size:28px; font-weight:bold;">
        Mon groupe
    </h2>

    <p style="color:#777; margin-bottom:25px;">
        Consultez les informations de votre groupe.
    </p>

    <div style="background:white; padding:25px; border-radius:12px;
                box-shadow:0 2px 10px rgba(0,0,0,0.06);
                border:1px solid #eee;">

        @if($student->group)

            <h3 style="color:#59418c; font-size:22px; font-weight:bold;">
                {{ $student->group->name }}
            </h3>

            <p style="color:#666; margin-top:15px;">
                Nom du groupe :
                <strong>{{ $student->group->name }}</strong>
            </p>

        @else

            <p style="color:#888;">
                Vous n'êtes affecté à aucun groupe pour le moment.
            </p>

        @endif

    </div>

    <a href="{{ route('student.dashboard') }}"
       style="display:inline-block; margin-top:25px;
              background:#59418c; color:white;
              padding:11px 22px; border-radius:8px;
              text-decoration:none;">
        Retour au dashboard
    </a>

</div>

@endsection
