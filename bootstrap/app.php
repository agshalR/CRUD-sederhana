<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php')
    ->withMiddleware(function (Middleware $middleware): void {
        // Middleware web bawaan Laravel dipakai melalui bootstrap Laravel 11.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Tempat konfigurasi exception bila aplikasi berkembang.
    })->create();
