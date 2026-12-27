
@extends('layouts.app')

@section('content')

<div class="container" style="max-width:1100px; padding:35px 20px;">

    <h2 style="color:#59418c; font-size:28px; font-weight:bold;">
        Mes présences
    </h2>

    <p style="color:#777; margin-bottom:25px;">
        Consultez l'historique de vos présences.
    </p>

    <div style="background:white; border-radius:12px;
                box-shadow:0 2px 10px rgba(0,0,0,0.06);
                border:1px solid #eee; overflow-x:auto;">

        <table style="width:100%; border-collapse:collapse;">

            <thead style="background:#f8f9fc;">
                <tr style="color:#59418c;">
                    <th style="padding:16px; text-align:left;">Module</th>
                    <th style="padding:16px; text-align:left;">Date</th>
                    <th style="padding:16px; text-align:left;">Heure</th>
                    <th style="padding:16px; text-align:left;">Statut</th>
                </tr>
            </thead>

            <tbody>

                @forelse($presences as $presence)

                    <tr style="border-top:1px solid #eee;">

                        <td style="padding:16px;">
                            {{ $presence->session?->affectation?->module?->name ?? 'Module inconnu' }}
                        </td>

                        <td style="padding:16px;">
                            {{ $presence->marked_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td style="padding:16px;">
                            {{ $presence->marked_at?->format('H:i') ?? '-' }}
                        </td>

                        <td style="padding:16px;">
                            <span style="background:#d1fae5; color:#15803d;
                                         padding:6px 12px; border-radius:6px;">
                                Présent
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4"
                            style="padding:25px; text-align:center; color:#888;">
                            Aucune présence enregistrée.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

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
