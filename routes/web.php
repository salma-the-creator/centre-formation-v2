<?php

use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\FormateurController;
use App\Http\Controllers\Admin\FormationController;
use App\Http\Controllers\Admin\InscriptionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Espace public (Membre A — A9)
|--------------------------------------------------------------------------
*/
// Temporaire, en attendant la page d'accueil publique (A9) :
// visiteur -> page de connexion ; utilisateur connecté -> son tableau de bord.
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route(auth()->user()->dashboardRoute())
        : redirect()->route('login');
})->name('accueil');

/*
|--------------------------------------------------------------------------
| Authentification (Membre A — A2)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');

    Route::get('/mot-de-passe-oublie', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [PasswordResetController::class, 'email'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reinitialiser-mot-de-passe/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reinitialiser-mot-de-passe', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/mot-de-passe', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

/*
|--------------------------------------------------------------------------
| Espace administrateur
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Temporaire : remplacé par Admin/DashboardController (Membre B — B9).
    Route::view('/', 'espace.accueil', ['titre' => 'Tableau de bord administrateur'])->name('dashboard');

    // Catégories (Membre A — A4)
    Route::resource('categories', CategorieController::class)
        ->parameters(['categories' => 'categorie']);

    // Étudiants (Membre A — A5)
    Route::resource('etudiants', EtudiantController::class);

    // Formateurs (Membre A — A6)
    Route::resource('formateurs', FormateurController::class);

    // Formations (Membre A — A7)
    Route::resource('formations', FormationController::class);

    // Inscriptions (Membre A — A8) : pas de suppression, on annule (historique).
    Route::resource('inscriptions', InscriptionController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('inscriptions/{inscription}/statut', [InscriptionController::class, 'updateStatut'])
        ->name('inscriptions.statut');

    // Comptes utilisateurs (Membre A — A3)
    Route::resource('comptes', UserController::class)
        ->except(['show', 'destroy'])
        ->parameters(['comptes' => 'user']);
    Route::put('comptes/{user}/mot-de-passe', [UserController::class, 'resetPassword'])
        ->name('comptes.password');
});

/*
|--------------------------------------------------------------------------
| Espace formateur
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:formateur'])->prefix('formateur')->name('formateur.')->group(function () {
    // Temporaire : remplacé par Formateur/EspaceFormateurController (Membre B — B8).
    Route::view('/', 'espace.accueil', ['titre' => 'Espace formateur'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Espace étudiant
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
    // Temporaire : remplacé par Etudiant/EspaceEtudiantController (Membre A — A9).
    Route::view('/', 'espace.accueil', ['titre' => 'Espace étudiant'])->name('dashboard');
});
