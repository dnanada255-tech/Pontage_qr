<?php

namespace App\Http\Controllers;

use App\Models\Session;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    public function show(Session $session)
    {
        $session->load(['groupModule.group', 'groupModule.module']);    
        // Vérifier que la séance appartient au professeur connecté
        abort_unless(
            $session->groupModule->professor_id === auth()->id(),
            403
        );

        // Générer un token unique si la séance n'en possède pas
        if (!$session->qr_token) {
            $session->qr_token = Str::random(64);
            $session->save();
        }

        // URL qui sera encodée dans le QR Code
        $url = route('attendance.scan', $session->qr_token);

        // Générer le QR Code
        $qrCode = \QrCode::size(300)->generate($url);

        return view('professor.qrcode', compact('session', 'qrCode'));
    }
}