<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AffectationController extends Controller
{
    // Afficher la liste des affectations
    public function index()
    {
        $affectations = DB::table('group_module')
            ->join('groups', 'group_module.group_id', '=', 'groups.id')
            ->join('modules', 'group_module.module_id', '=', 'modules.id')
            ->join('users', 'group_module.professor_id', '=', 'users.id')
            ->select(
                'group_module.id',
                'groups.name as groupe',
                'modules.name as module',
                'users.name as professeur'
            )
            ->get();

        return view('affectations.index', compact('affectations'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $groupes = Group::all();

        $modules = Module::all();

        // Récupérer uniquement les professeurs actifs
        $professeurs = User::where('role', 'professor')
            ->where('is_active', 1)
            ->get();

        return view('affectations.create', compact(
            'groupes',
            'modules',
            'professeurs'
        ));
    }

    // Enregistrer une affectation
    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',

            'module_id' => 'required|exists:modules,id',

            'professor_id' => 'required|exists:users,id',
        ]);

        // Vérifier que le professeur existe, possède le bon rôle et est actif
        $professeur = User::where('id', $request->professor_id)
            ->where('role', 'professor')
            ->where('is_active', 1)
            ->first();

        if (!$professeur) {
            return back()
                ->withInput()
                ->with('error', 'Veuillez choisir un professeur actif.');
        }

        // Vérifier si le module est déjà affecté à ce groupe
        $exists = DB::table('group_module')
            ->where('group_id', $request->group_id)
            ->where('module_id', $request->module_id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Ce module est déjà affecté à ce groupe.');
        }

        // Enregistrer l'affectation
        DB::table('group_module')->insert([
            'group_id' => $request->group_id,
            'module_id' => $request->module_id,
            'professor_id' => $professeur->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('affectations.index')
            ->with('success', 'Affectation ajoutée avec succès.');
    }
}
