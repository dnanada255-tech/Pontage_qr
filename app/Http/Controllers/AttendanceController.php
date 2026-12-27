<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function scan($token)
    {
        // Rechercher la séance
        $session = Seance::where('qr_token', $token)
            ->with('affectation')
            ->firstOrFail();

        // Étudiant connecté
        $student = auth()->user();

        // Vérifier que la séance possède une affectation
        if (!$session->affectation) {
            abort(404);
        }

        // Vérifier le groupe de l'étudiant
        if ($student->group_id != $session->affectation->group_id) {
            return redirect()->route('student.attendance-result')
                ->with('error', 'Vous n’appartenez pas à ce groupe.');
        }

        // Vérifier si la séance est active
        $now = now();

        if (
            !$session->start_time ||
            $session->end_time !== null ||
            $now->lt($session->start_time)
        ) {
            return redirect()->route('student.attendance-result')
                ->with('error', 'Cette séance n’est pas active actuellement.');
        }

        // Enregistrer la présence une seule fois
        $attendance = Attendance::firstOrCreate(
            [
                'session_id' => $session->id,
                'student_id' => $student->id,
            ],
            [
                'status' => 'present',
                'marked_at' => now(),
            ]
        );

        if (!$attendance->wasRecentlyCreated) {
            return redirect()->route('student.attendance-result')
                ->with('error', 'Votre présence est déjà enregistrée.');
        }

        return redirect()->route('student.attendance-result')
            ->with('success', 'Votre présence a été enregistrée avec succès.');
    }
}
