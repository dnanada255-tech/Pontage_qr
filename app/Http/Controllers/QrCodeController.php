<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    public function show(Seance $session)
    {
        // Charger les relations
        $session->load([
            'affectation.group',
            'affectation.module'
        ]);

        // Vérifier l'affectation
        if (!$session->affectation) {
            abort(404, 'Cette séance ne possède aucune affectation valide.');
        }

        // Vérifier le professeur connecté
        abort_unless(
            $session->affectation->professor_id == auth()->id(),
            403
        );

        // Vérifier que la séance est active
        if (
            !$session->start_time ||
            $session->end_time !== null
        ) {
            abort(403, 'Cette séance n’est pas active.');
        }

        // Vérifier le groupe
        if (!$session->affectation->group) {
            abort(404, 'Le groupe associé à cette séance est introuvable.');
        }

        // Vérifier le module
        if (!$session->affectation->module) {
            abort(404, 'Le module associé à cette séance est introuvable.');
        }

        // Générer le token si nécessaire
        if (!$session->qr_token) {
            $session->qr_token = Str::random(64);
            $session->save();
        }

        // Générer l'URL du QR Code
        request()->getSchemeAndHttpHost() .
        route(
            'attendance.scan',
            ['token' => $session->qr_token],
            false
        );
        
        // Générer le QR Code
        $qrCode = \QrCode::size(300)->generate($url);

        return view('professor.qrcode', compact('session', 'qrCode'));
    }
}