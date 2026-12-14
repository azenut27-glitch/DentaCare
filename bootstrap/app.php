<?php

use App\Http\Middleware\IsAdmin; // Ini-import ang custom IsAdmin middleware class para magamit sa app configuration
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // Nagko-configure kung saan naka-locate ang routes at health check endpoint ng Laravel app
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Nagko-configure ng middleware settings at mga custom route middleware aliases
    ->withMiddleware(function (Middleware $middleware): void {
        // Pinagkakatiwalaan ang reverse proxy (Render) para tama ang HTTPS URL generation
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            // Gumagawa ng shortcut name na 'admin' na tumutukoy sa IsAdmin middleware
            'admin' => IsAdmin::class,
        ]);
    })
    // Nagko-configure kung paano hinahandle ng application ang mga error at exceptions
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create(); // Binubuo at ibinabalik ang configured Laravel application instance