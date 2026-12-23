<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);

    // Modo protegido: se aplica a todas las páginas (web y panel).
    $middleware->web(append: \App\Http\Middleware\SiteLock::class);
    $middleware->prependToPriorityList(
        before: \Illuminate\Session\Middleware\StartSession::class,
        prepend: \App\Http\Middleware\SiteLock::class,
    );
        })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
