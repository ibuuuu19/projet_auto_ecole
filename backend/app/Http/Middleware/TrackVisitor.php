<?php

namespace App\Http\Middleware;

use App\Models\Statistique;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldTrack($request)) {
            $today = now()->toDateString();
            $sessionKey = 'public_visitor_tracked_' . $today;

            if (!$request->session()->has($sessionKey)) {
                $stat = Statistique::firstOrCreate(
                    ['nom' => 'visiteurs', 'date' => $today],
                    ['valeur' => 0]
                );

                $stat->increment('valeur');
                $request->session()->put($sessionKey, true);
            }
        }

        return $next($request);
    }

    protected function shouldTrack(Request $request): bool
    {
        return $request->isMethod('GET')
            && !$request->expectsJson()
            && !$request->ajax();
    }
}
