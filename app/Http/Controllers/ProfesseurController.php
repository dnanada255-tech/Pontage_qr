<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfesseurController extends Controller
{
    // Afficher la liste des professeurs
    public function index()
    {
        $professeurs = User::where('role', 'professeur')->get();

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
            'password' => $request->password,
            'role' => 'professeur',
            'is_active' => true,
        ]);

        return redirect()->route('professeurs.index')
            ->with('success', 'Professeur ajouté avec succès.');
    }
}
