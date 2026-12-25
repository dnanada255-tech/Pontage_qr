
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GroupController;

// Page d'accueil
Route::get('/', function () {
    return redirect('/login');
});

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Routes accessibles après connexion
Route::middleware('auth')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard général
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'professeur' => redirect()->route('professor.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default => abort(403),
        };
    })->name('dashboard');

    // Gestion du profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Espace Administrateur
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [AuthController::class, 'showAdminDashboard'])
            ->name('admin.dashboard');

        // Test temporaire du middleware
        Route::get('/admin/test-role', function () {
            return 'Admin middleware works!';
        });

        // Gestion des étudiants
        Route::get('/admin/students', [StudentController::class, 'index'])
            ->name('admin.students.index');

        Route::get('/admin/students/create', [StudentController::class, 'create'])
            ->name('admin.students.create');

        Route::post('/admin/students', [StudentController::class, 'store'])
            ->name('admin.students.store');

        Route::get('/admin/students/{student}/edit', [StudentController::class, 'edit'])
            ->name('admin.students.edit');

        // Enregistrer les modifications
        Route::put('/admin/students/{student}', [StudentController::class, 'update'])
            ->name('admin.students.update');

        // Supprimer un étudiant
        Route::delete('/admin/students/{student}', [StudentController::class, 'destroy'])
            ->name('admin.students.destroy');

        // Gestion des groupes
        Route::get('/admin/groups', [GroupController::class, 'index'])
            ->name('admin.groups.index');

        // Afficher le formulaire d'ajout d'un groupe
        Route::get('/admin/groups/create', [GroupController::class, 'create'])
            ->name('admin.groups.create');

        // Afficher les étudiants d'un groupe
        Route::get('/admin/groups/{group}', [GroupController::class, 'show'])
            ->name('admin.groups.show');    

        // Modifier un groupe
        Route::get('/admin/groups/{group}/edit', [GroupController::class, 'edit'])
            ->name('admin.groups.edit');
            
        // Enregistrer les modifications d'un groupe
        Route::put('/admin/groups/{group}', [GroupController::class, 'update'])
            ->name('admin.groups.update');    
        
        // Supprimer un groupe
        Route::delete('/admin/groups/{group}', [GroupController::class, 'destroy'])
            ->name('admin.groups.destroy');    

        // Enregistrer un nouveau groupe
        Route::post('/admin/groups', [GroupController::class, 'store'])
            ->name('admin.groups.store');    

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

// Routes Breeze
require __DIR__.'/auth.php';
