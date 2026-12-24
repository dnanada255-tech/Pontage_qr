
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Page d'accueil
Route::get('/', function () {
    return redirect('/login');
});

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Routes accessibles uniquement après connexion
Route::middleware('auth')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Espace Administrateur
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AuthController::class, 'showAdminDashboard'])
            ->name('admin.dashboard');
    });

    // Espace Professeur
    Route::middleware('role:professeur')->group(function () {
        Route::get('/professor/dashboard', function () {
            return view('professor.dashboard');
        })->name('professor.dashboard');
    });

    // Espace Étudiant
    Route::middleware('role:student')->group(function () {
        Route::get('/student/dashboard', function () {
            return view('student.dashboard');
        })->name('student.dashboard');
    });

});
