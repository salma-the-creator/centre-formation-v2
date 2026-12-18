<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Utilisation : ->middleware('role:admin') ou 'role:admin,formateur'.
 * À placer après le middleware auth.
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Accès refusé : cette page est réservée à un autre profil.');
        }

        return $next($request);
    }
}
