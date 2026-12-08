<?php

use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Middleware\VerifierRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ->middleware('role:convoyeur') dans les routes (E3-02)
        $middleware->alias([
            'role' => VerifierRole::class,
        ]);

        // Un utilisateur déjà connecté qui ouvre la page de connexion va directement dans son espace.
        $middleware->redirectUsersTo(fn (Request $request) => ConnexionController::espaceDe($request->user()));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
