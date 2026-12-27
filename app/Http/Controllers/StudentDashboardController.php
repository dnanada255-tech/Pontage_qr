<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Seance;
use App\Models\Attendance;

class StudentDashboardController extends Controller
{
    // Dashboard étudiant
    public function index()
    {
        $student = Auth::user();

        $student->load([
            'group.groupModules.module',
            'group.groupModules.professeur'
        ]);

        $groupModules = $student->group
            ? $student->group->groupModules
            : collect();

        return view('student.dashboard', compact(
            'student',
            'groupModules'
        ));
    }

    // Informations du groupe
    public function group()
    {
        $student = Auth::user();

        $student->load('group');

        return view('student.group', compact('student'));
    }

    // Modules de l'étudiant
    public function modules()
    {
        $student = Auth::user();

        $student->load([
            'group.groupModules.module',
            'group.groupModules.professeur'
        ]);

        $groupModules = $student->group
            ? $student->group->groupModules
            : collect();

        return view('student.modules', compact(
            'student',
            'groupModules'
        ));
    }

    // Présences de l'étudiant
    public function presences()
    {
        $student = Auth::user();

        $presences = Attendance::with([
            'session.affectation.module'
        ])
        ->where('student_id', $student->id)
        ->where('status', 'present')
        ->latest('marked_at')
        ->get();

        return view('student.presences', compact('presences'));
    }

    // Absences de l'étudiant
    public function absences()
    {
        $student = Auth::user();

        $absences = collect();

        if ($student->group_id) {
            $absences = Seance::with([
                'affectation.module'
            ])
            ->whereNotNull('end_time')
            ->whereHas('affectation', function ($query) use ($student) {
                $query->where('group_id', $student->group_id);
            })
            ->whereDoesntHave('attendances', function ($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->latest('end_time')
            ->get();
        }

        return view('student.absences', compact('absences'));
    }
}
