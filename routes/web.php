
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;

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
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Espace Administrateur
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [AuthController::class, 'showAdminDashboard'])
            ->name('admin.dashboard');

        // Gestion des étudiants
        Route::get('/admin/students', [StudentController::class, 'index'])
            ->name('admin.students.index');

        Route::get('/admin/students/create', [StudentController::class, 'create'])
            ->name('admin.students.create');

        Route::post('/admin/students', [StudentController::class, 'store'])
            ->name('admin.students.store');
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
