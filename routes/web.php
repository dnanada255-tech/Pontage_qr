<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfesseurController;

Route::get('/', function () {
    return view('welcome');
});

// Gestion des professeurs
Route::get('/professeurs', [ProfesseurController::class, 'index'])
    ->name('professeurs.index');

// Afficher le formulaire d'ajout
Route::get('/professeurs/create', [ProfesseurController::class, 'create'])
    ->name('professeurs.create');

// Enregistrer un professeur
Route::post('/professeurs', [ProfesseurController::class, 'store'])
    ->name('professeurs.store');