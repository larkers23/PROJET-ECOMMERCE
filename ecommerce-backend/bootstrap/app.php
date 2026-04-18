<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // Active les routes API
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Activation du middleware pour les API avec état (Sanctum)
        // Cela aide à gérer les sessions et les cookies entre Angular et Laravel
        $middleware->statefulApi();

        // Configuration du CORS (Cross-Origin Resource Sharing)
        // On autorise Angular à communiquer avec Laravel
        $middleware->validateCsrfTokens(except: [
            'api/*', // On désactive la protection CSRF pour les routes API pour faciliter les tests
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();