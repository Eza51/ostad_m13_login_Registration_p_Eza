<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\checkUserCookieMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(([
             'guest-cookie' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            "user-cookie" => checkUserCookieMiddleware::class

        ]));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
