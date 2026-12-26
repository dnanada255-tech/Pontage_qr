<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    // Afficher la liste des modules
    public function index()
    {
        $modules = Module::all();

        return view('modules.index', compact('modules'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('modules.create');
    }

    // Enregistrer un nouveau module
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:modules,name',
        ]);

        Module::create([
            'name' => $request->name,
        ]);

        return redirect()->route('modules.index')
            ->with('success', 'Module ajouté avec succès.');
    }

    // Afficher le formulaire de modification
    public function edit($id)
    {
        $module = Module::findOrFail($id);

        return view('modules.edit', compact('module'));
    }

    // Enregistrer les modifications
    public function update(Request $request, $id)
    {
        $module = Module::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:modules,name,' . $id,
        ]);

        $module->update([
            'name' => $request->name,
        ]);

        return redirect()->route('modules.index')
            ->with('success', 'Module modifié avec succès.');
    }

    // Supprimer un module
    public function destroy($id)
    {
        $module = Module::findOrFail($id);

        // Vérifier si le module possède des affectations
        if ($module->groupModules()->exists()) {
            return redirect()->route('modules.index')
                ->with('error', 'Impossible de supprimer ce module : il possède des affectations.');
        }

        $module->delete();

        return redirect()->route('modules.index')
            ->with('success', 'Module supprimé avec succès.');
    }
}