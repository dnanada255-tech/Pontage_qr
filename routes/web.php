<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\AffectationController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\ReportController;

// Page d'accueil
Route::get('/', function () {
    return redirect('/login');
});

// Connexion
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Gestion des professeurs
Route::get('/professeurs', [ProfesseurController::class, 'index'])
    ->name('professeurs.index');

Route::get('/professeurs/create', [ProfesseurController::class, 'create'])
    ->name('professeurs.create');

Route::post('/professeurs', [ProfesseurController::class, 'store'])
    ->name('professeurs.store');

Route::get('/professeurs/{id}/edit', [ProfesseurController::class, 'edit'])
    ->name('professeurs.edit');

Route::put('/professeurs/{id}', [ProfesseurController::class, 'update'])
    ->name('professeurs.update');

Route::patch('/professeurs/{id}/status', [ProfesseurController::class, 'toggleStatus'])
    ->name('professeurs.toggleStatus');

Route::delete('/professeurs/{id}', [ProfesseurController::class, 'destroy'])
    ->name('professeurs.destroy');

// Espace professeur
Route::get('/espace-professeur', [ProfesseurController::class, 'espace'])
    ->middleware('auth')
    ->name('professeur.espace');

// Gestion des modules
Route::get('/modules', [ModuleController::class, 'index'])
    ->name('modules.index');

Route::get('/modules/create', [ModuleController::class, 'create'])
    ->name('modules.create');

Route::post('/modules', [ModuleController::class, 'store'])
    ->name('modules.store');

Route::get('/modules/{id}/edit', [ModuleController::class, 'edit'])
    ->name('modules.edit');

Route::put('/modules/{id}', [ModuleController::class, 'update'])
    ->name('modules.update');

Route::delete('/modules/{id}', [ModuleController::class, 'destroy'])
    ->name('modules.destroy');

// Gestion des affectations
Route::get('/affectations', [AffectationController::class, 'index'])
    ->name('affectations.index');

Route::get('/affectations/create', [AffectationController::class, 'create'])
    ->name('affectations.create');

Route::post('/affectations', [AffectationController::class, 'store'])
    ->name('affectations.store');

// Routes accessibles après connexion
Route::middleware('auth')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard selon le rôle
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'professor' => redirect()->route('professor.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default => abort(403),
        };
    })->name('dashboard');

    // Gestion des séances
    Route::get('/seances', [SeanceController::class, 'index'])
        ->name('seances.index');

    Route::get('/seances/create', [SeanceController::class, 'create'])
        ->name('seances.create');

    Route::post('/seances', [SeanceController::class, 'store'])
        ->name('seances.store');

    Route::patch('/seances/{id}/start', [SeanceController::class, 'start'])
        ->name('seances.start');

    Route::patch('/seances/{id}/close', [SeanceController::class, 'close'])
        ->name('seances.close');

    Route::get('/seances/{id}/presences', [SeanceController::class, 'presences'])
        ->name('seances.presences');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Espace administrateur
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [AuthController::class, 'showAdminDashboard'])
            ->name('admin.dashboard');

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

        Route::put('/admin/students/{student}', [StudentController::class, 'update'])
            ->name('admin.students.update');

        Route::delete('/admin/students/{student}', [StudentController::class, 'destroy'])
            ->name('admin.students.destroy');

        // Gestion des groupes
        Route::get('/admin/groups', [GroupController::class, 'index'])
            ->name('admin.groups.index');

        Route::get('/admin/groups/create', [GroupController::class, 'create'])
            ->name('admin.groups.create');

        Route::post('/admin/groups', [GroupController::class, 'store'])
            ->name('admin.groups.store');

        Route::get('/admin/groups/{group}', [GroupController::class, 'show'])
            ->name('admin.groups.show');

        Route::get('/admin/groups/{group}/edit', [GroupController::class, 'edit'])
            ->name('admin.groups.edit');

        Route::put('/admin/groups/{group}', [GroupController::class, 'update'])
            ->name('admin.groups.update');

        Route::delete('/admin/groups/{group}', [GroupController::class, 'destroy'])
            ->name('admin.groups.destroy');
    });

    // Espace professeur
    Route::middleware('role:professor')->group(function () {

        Route::get('/professor/dashboard', function () {
            return view('professor.dashboard');
        })->name('professor.dashboard');

        // Gestion des rapports
        Route::get('/professor/reports', [ReportController::class, 'index'])
            ->name('professor.reports');

        // Export CSV
        Route::get('/professor/reports/export', [ReportController::class, 'export'])
            ->name('professor.reports.export');

        // Export Excel
        Route::get('/professor/reports/export-excel', [ReportController::class, 'exportExcel'])
            ->name('professor.reports.exportExcel');

        // Export PDF
        Route::get('/professor/reports/export-pdf', [ReportController::class, 'exportPdf'])
            ->name('professor.reports.exportPdf');

        // Afficher le QR Code d'une séance
        Route::get('/professor/sessions/{session}/qrcode', [QrCodeController::class, 'show'])
            ->name('professor.sessions.qrcode');
    });

   
    // Espace étudiant
    Route::middleware('role:student')->group(function () {

        // Dashboard
        Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
            ->name('student.dashboard');

        // Mon groupe
        Route::get('/student/group', [StudentDashboardController::class, 'group'])
            ->name('student.group');

        // Mes modules
        Route::get('/student/modules', [StudentDashboardController::class, 'modules'])
            ->name('student.modules');

        // Mes présences
        Route::get('/student/presences', [StudentDashboardController::class, 'presences'])
            ->name('student.presences');

        // Mes absences
        Route::get('/student/absences', [StudentDashboardController::class, 'absences'])
            ->name('student.absences');

        // Scanner le QR Code
        Route::get('/attendance/scan/{token}', [AttendanceController::class, 'scan'])
            ->name('attendance.scan');

        // Résultat du pointage
        Route::get('/student/attendance-result', function () {
            return view('student.attendance-result');
        })->name('student.attendance-result');
    });

});

// Routes Breeze
require __DIR__.'/auth.php';
