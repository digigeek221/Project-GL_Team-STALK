<?php

use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\InscriptionConvoyeurController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique (E3-04)
Route::view('/', 'accueil')->name('accueil');

// Connexion et déconnexion (E3-02 : Mouhamed)
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'create'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'store'])
        ->middleware('throttle:5,1') // au maximum 5 essais par minute
        ->name('connexion');
    Route::get('/inscription/convoyeur', [InscriptionConvoyeurController::class, 'create'])
        ->name('inscription.convoyeur');
    Route::post('/inscription/convoyeur', [InscriptionConvoyeurController::class, 'store'])
        ->name('inscription.convoyeur.store');
    // VOY-00 (inscription voyageur) : Souleyemane
});

Route::post('/deconnexion', [ConnexionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Espace convoyeur : réservé aux utilisateurs connectés avec le rôle « convoyeur »
Route::middleware(['auth', 'role:convoyeur'])->prefix('convoyeur')->name('convoyeur.')->group(function () {
    Route::view('/', 'convoyeur.accueil')->name('accueil');
    // CONV-01, CONV-04 : Benimianz — CONV-02, CONV-03, CONV-05 : Babacar
});

// Espace voyageur : réservé aux utilisateurs connectés avec le rôle « voyageur »
Route::middleware(['auth', 'role:voyageur'])->prefix('voyageur')->name('voyageur.')->group(function () {
    Route::view('/', 'voyageur.accueil')->name('accueil');
    // VOY-01, VOY-02 : Abdoulaye — VOY-03, VOY-04 : Sérigne
});

// Route temporaire pour tester le gabarit (Issue #16)
Route::get('/test-layout', function () {
    return view('test');
});
