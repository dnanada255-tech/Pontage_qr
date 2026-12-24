<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // Afficher la liste des étudiants
    public function index()
    {
        $students = User::where('role', 'student')
                        ->with('group')
                        ->get();

        return view('admin.students.index', compact('students'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $groups = Group::all();

        return view('admin.students.create', compact('groups'));
    }

    // Enregistrer un nouvel étudiant
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'group_id' => 'required|exists:groups,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'student',
            'is_active' => true,
            'group_id' => $request->group_id,
        ]);

        return redirect()->route('admin.students.index')
                         ->with('success', 'Étudiant ajouté avec succès.');
    }
}
