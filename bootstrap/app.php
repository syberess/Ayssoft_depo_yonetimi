<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Illuminate\Foundation\Configuration\Middleware $middleware) {
        $middleware->alias([
            'central.only' => \App\Http\Middleware\CentralOnly::class,
            'jwt.auth' => \Tymon\JWTAuth\Http\Middleware\Authenticate::class, // ✅ ekle
        ]);
    })
    // 3️⃣ Hata yönetimi
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();


    