<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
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
}