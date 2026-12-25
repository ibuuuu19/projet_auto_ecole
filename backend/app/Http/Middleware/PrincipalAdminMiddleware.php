<?php

namespace App\Http\Middleware;

use Closure;

class PrincipalAdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_principal_admin) {
            abort(403, 'Accès réservé à l’Administrateur Principal.');
        }

        return $next($request);
    }
}
