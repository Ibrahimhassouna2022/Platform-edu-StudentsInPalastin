<?php

use App\Http\Middleware\CheckDevice;
use App\Http\Middleware\CustomGuestRedirect;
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
        // ✅ تسجيل الـ Middleware
        $middleware->alias([
            'device.check' => CheckDevice::class,
        ]);
        
        // ✅ إضافته لمجموعة web (لكل الصفحات)
        $middleware->appendToGroup('web', [
            CheckDevice::class,
        ]);
          
    })
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
             'custom.guest' => CustomGuestRedirect::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
        
    })->create();