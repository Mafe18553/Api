<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Sanctum usa tokens Bearer para la app móvil de vendedores.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Error intencional #3 de la guía: sin "Accept: application/json" Laravel
        // respondía HTML o redirigía. Aquí toda ruta /api/* responde siempre JSON
        // (401 sin token, 404, 422, 429...).
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e) => $request->is('api/*') || $request->expectsJson()
        );
    })
    ->create();
