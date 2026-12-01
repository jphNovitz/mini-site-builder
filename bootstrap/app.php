<?php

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
        // Apache (reverse proxy du VPS) gère le HTTPS et transmet les requêtes au conteneur.
        $middleware->trustProxies(at: '*');

        // Rejette (400) les requêtes dont le Host n'est pas celui d'APP_URL (ou un de ses sous-domaines) :
        // le vhost 443 par défaut d'Apache peut nous router n'importe quel domaine pointant vers le VPS.
        // Inactif en environnement local.
        $middleware->trustHosts();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
