<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RateLimitIA
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (RateLimiter::tooManyAttempts('ai-'.$request->user()->id, 3)) {
            return back()->withErrors('⛔ Trop de requêtes IA, patientez.');
        }

        RateLimiter::hit('ai-'.$request->user()->id, 60);
        return $next($request);
    }

}
