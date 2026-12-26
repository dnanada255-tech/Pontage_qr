<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfesseurController extends Controller
{
    // Afficher la liste des professeurs
    public function index()
    {
        $professeurs = User::where('role', 'professor')->get();

        return view('professeurs.index', compact('professeurs'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('professeurs.create');
    }

    // Enregistrer un professeur
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'professor',
            'is_active' => true,
        ]);

        return redirect()->route('professeurs.index')
            ->with('success', 'Professeur ajouté avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $professeur = User::where('role', 'professor')
            ->findOrFail($id);

        return view('professeurs.edit', compact('professeur'));
    }

    // Enregistrer les modifications
    public function update(Request $request, $id)
    {
        $professeur = User::where('role', 'professor')
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
        ]);

        $professeur->name = $request->name;
        $professeur->email = $request->email;

        if ($request->filled('password')) {
            $professeur->password = Hash::make($request->password);
        }

        $professeur->save();

        return redirect()->route('professeurs.index')
            ->with('success', 'Professeur modifié avec succès.');
    }

    // Activer ou désactiver un professeur
    public function toggleStatus($id)
    {
        $professeur = User::where('role', 'professor')
            ->findOrFail($id);

        $professeur->is_active = !$professeur->is_active;
        $professeur->save();

        $message = $professeur->is_active
            ? 'Professeur activé avec succès.'
            : 'Professeur désactivé avec succès.';

        return redirect()->route('professeurs.index')
            ->with('success', $message);
    }

    // Supprimer un professeur
    public function destroy($id)
    {
        $professeur = User::where('role', 'professor')
            ->findOrFail($id);

        $hasAssignments = DB::table('group_module')
            ->where('professor_id', $id)
            ->exists();

        if ($hasAssignments) {
            return redirect()->route('professeurs.index')
                ->with('error', 'Impossible de supprimer ce professeur : il possède des affectations.');
        }

        $professeur->delete();

        return redirect()->route('professeurs.index')
            ->with('success', 'Professeur supprimé avec succès.');
    }

    // Afficher l'espace du professeur
    public function espace()
    {
        $professeur = auth()->user();

        $affectations = DB::table('group_module')
            ->join('groups', 'group_module.group_id', '=', 'groups.id')
            ->join('modules', 'group_module.module_id', '=', 'modules.id')
            ->where('group_module.professor_id', $professeur->id)
            ->select(
                'groups.name as groupe',
                'modules.name as module'
            )
            ->get();

        return view('professeur.espace', compact('professeur', 'affectations'));
    }
}
