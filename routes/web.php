<?php

use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\InscriptionVoyageurController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::view('/', 'accueil')->name('accueil');

// Connexion et inscriptions
Route::middleware('guest')->group(function () {

    Route::get('/connexion', [ConnexionController::class, 'create'])
        ->name('login');

    Route::post('/connexion', [ConnexionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('connexion');

    // VOY-00 : Inscription voyageur
    Route::get('/inscription/voyageur', [InscriptionVoyageurController::class, 'create'])
        ->name('inscription.voyageur');

    Route::post('/inscription/voyageur', [InscriptionVoyageurController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('inscription.voyageur.store');
});

// Déconnexion
Route::post('/deconnexion', [ConnexionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Espace convoyeur
Route::middleware(['auth', 'role:convoyeur'])
    ->prefix('convoyeur')
    ->name('convoyeur.')
    ->group(function () {
        Route::view('/', 'convoyeur.accueil')->name('accueil');
    });

// Espace voyageur
Route::middleware(['auth', 'role:voyageur'])
    ->prefix('voyageur')
    ->name('voyageur.')
    ->group(function () {
        Route::view('/', 'voyageur.accueil')->name('accueil');
    });

// Route temporaire pour tester le gabarit
Route::get('/test-layout', function () {
    return view('test');
});
