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
            'password' => Hash::make($request->password),
            'role' => 'student',
            'is_active' => true,
            'group_id' => $request->group_id,
        ]);

        return redirect()->route('admin.students.index')
                         ->with('success', 'Étudiant ajouté avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit(User $student)
    {
        abort_unless($student->role === 'student', 404);

        $groups = Group::all();

        return view('admin.students.edit', compact('student', 'groups'));
    }

    // Enregistrer les modifications
    public function update(Request $request, User $student)
    {
        abort_unless($student->role === 'student', 404);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->id,
            'password' => 'nullable|string|min:8',
            'group_id' => 'required|exists:groups,id',
        ]);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->group_id = $request->group_id;

        if ($request->filled('password')) {
            $student->password = Hash::make($request->password);
        }

        $student->save();

        return redirect()->route('admin.students.index')
                         ->with('success', 'Étudiant modifié avec succès.');
    }

    // Supprimer un étudiant
    public function destroy(User $student)
    {
        abort_unless($student->role === 'student', 404);

        $student->delete();

        return redirect()->route('admin.students.index')
                         ->with('success', 'Étudiant supprimé avec succès.');
    }
}
