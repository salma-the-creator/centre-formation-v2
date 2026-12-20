<?php

use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\FormateurController;
use App\Http\Controllers\Admin\FormationController;
use App\Http\Controllers\Admin\InscriptionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Etudiant\EspaceEtudiantController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GroupeController;
use App\Http\Controllers\Admin\SalleController;
use App\Http\Controllers\Admin\SeanceController;
use App\Http\Controllers\Admin\PaiementController;
use App\Http\Controllers\Admin\PresenceController;
use App\Http\Controllers\Formateur\EspaceFormateurController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Espace public (Membre A — A9)
|--------------------------------------------------------------------------
*/

// Groupes (Membre B — B4)
Route::get('/', [SiteController::class, 'accueil'])->name('accueil');
Route::get('/le-centre', [SiteController::class, 'presentation'])->name('presentation');
Route::get('/formations', [SiteController::class, 'catalogue'])->name('catalogue');
Route::get('/formations/{formation}', [SiteController::class, 'formation'])->name('formation.detail');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'envoyerContact'])
    ->middleware('throttle:5,1')->name('contact.envoyer');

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
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Catégories (Membre A — A4)
    Route::resource('categories', CategorieController::class)
        ->parameters(['categories' => 'categorie']);

    // Étudiants (Membre A — A5)
    Route::resource('etudiants', EtudiantController::class);

    // Formateurs (Membre A — A6)
    Route::resource('formateurs', FormateurController::class);

    // Formations (Membre A — A7)
    Route::resource('formations', FormationController::class);

    // Groupes (Membre B — B4)
    Route::resource('groupes', GroupeController::class);

    // Salles (Membre B — B5)
    Route::resource('salles', SalleController::class);
    Route::resource('seances', SeanceController::class);
    // Inscriptions (Membre A — A8) : pas de suppression, on annule (historique).
    Route::resource('inscriptions', InscriptionController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('inscriptions/{inscription}/statut', [InscriptionController::class, 'updateStatut'])
        ->name('inscriptions.statut');

    // Paiements et reçus PDF (Membre B — B7)
    Route::resource('paiements', PaiementController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::get('paiements/{paiement}/recu', [PaiementController::class, 'recu'])
        ->name('paiements.recu');
    // Présences (Membre B — B8)
    Route::get('presences', [PresenceController::class, 'index'])
        ->name('presences.index');

    Route::get('presences/{seance}', [PresenceController::class, 'show'])
        ->name('presences.show');

    Route::post('presences/{seance}', [PresenceController::class, 'enregistrer'])
        ->name('presences.enregistrer');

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

    Route::get('/', [EspaceFormateurController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/seances/{seance}', [EspaceFormateurController::class, 'show'])
        ->name('seances.show');

    Route::post('/seances/{seance}/presences', [EspaceFormateurController::class, 'enregistrer'])
        ->name('presences.enregistrer');
});

/*
|--------------------------------------------------------------------------
| Espace étudiant
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:etudiant'])->prefix('etudiant')->name('etudiant.')->group(function () {
    // Espace étudiant (Membre A — A9) : uniquement le dossier de l'étudiant connecté.
    Route::get('/', [EspaceEtudiantController::class, 'dashboard'])->name('dashboard');
    Route::get('/formations', [EspaceEtudiantController::class, 'formations'])->name('formations');
    Route::get('/emploi-du-temps', [EspaceEtudiantController::class, 'emploiDuTemps'])->name('emploi-du-temps');
    Route::get('/absences', [EspaceEtudiantController::class, 'absences'])->name('absences');
    Route::get('/paiements', [EspaceEtudiantController::class, 'paiements'])->name('paiements');
});
