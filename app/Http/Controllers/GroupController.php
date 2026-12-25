<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    // Afficher la liste des groupes
    public function index()
    {
        $groups = Group::with('students')->get();

        return view('admin.groups.index', compact('groups'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('admin.groups.create');
    }

    // Enregistrer un nouveau groupe
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:groups,name',
        ]);

        Group::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.groups.index')
                    ->with('success', 'Groupe ajouté avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit(Group $group)
    {
        return view('admin.groups.edit', compact('group'));
    }

    // Enregistrer les modifications d'un groupe
    public function update(Request $request, Group $group)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:groups,name,' . $group->id,
        ]);

        $group->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.groups.index')
                         ->with('success', 'Groupe modifié avec succès.');
    }

    // Supprimer un groupe
    public function destroy(Group $group)
    {
        if ($group->students()->exists()) {
            return redirect()->route('admin.groups.index')
                             ->with('error', 'Impossible de supprimer ce groupe car il contient des étudiants.');
        }

        $group->delete();

        return redirect()->route('admin.groups.index')
                         ->with('success', 'Groupe supprimé avec succès.');
    }

    // Afficher les étudiants d'un groupe
    public function show(Group $group)
    {
        $students = $group->students()->get();

        return view('admin.groups.show', compact('group', 'students'));
    }
}