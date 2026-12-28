<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\SetLocale;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        // ✅ ALIASES (INCHANGÉS)
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'principal.admin' => \App\Http\Middleware\PrincipalAdminMiddleware::class,
            'super.admin' => \App\Http\Middleware\SuperAdminMiddleware::class,
            'track.visitor' => \App\Http\Middleware\TrackVisitor::class,
        ]);

        // 🌍 MIDDLEWARE GLOBAL POUR LA LANGUE
        $middleware->web(append: [
            SetLocale::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
