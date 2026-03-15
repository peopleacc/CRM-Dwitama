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
    ->withMiddleware(function (Middleware $middleware) {

        // Daftarkan alias middleware
        $middleware->alias([
            'auth.crm'  => \App\Http\Middleware\AuthMiddleware::class,
            'guest.crm' => \App\Http\Middleware\GuestMiddleware::class,
            'admin'     => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Exclude route login dari CSRF (opsional, hapus jika tidak perlu)
        // $middleware->validateCsrfTokens(except: [
        //     'login',
        // ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();