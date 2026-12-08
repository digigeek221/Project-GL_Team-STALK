<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * E3-02 – Ne laisse passer que les utilisateurs qui ont l'un des rôles demandés.
 *
 * Dans les routes : ->middleware('role:convoyeur') ou ->middleware('role:convoyeur,voyageur')
 */
class VerifierRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! in_array($request->user()?->role, $roles, true)) {
            abort(403, "Cette page n'est pas accessible avec votre compte.");
        }

        return $next($request);
    }
}
