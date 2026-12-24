<?php

namespace App\Http\Controllers;

use App\Models\User;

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
}