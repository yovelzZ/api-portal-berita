<?php

use App\Http\Middleware\CorsMiddleware; // Import Middleware CORS kustom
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
    ->withMiddleware(function (Middleware $middleware) {
        // --- KONFIGURASI MIDDLEWARE ---

        // Konfigurasi untuk grup 'api'
        $middleware->api(prepend: [
            // Daftarkan Middleware CORS kustom kita ke group 'api'
            // Ini akan memastikan CORS berjalan untuk semua endpoint API kita
            CorsMiddleware::class, 
        ]);

        // Tambahkan middleware lain jika diperlukan
        // Contoh: $middleware->alias([
        //     'is.admin' => \App\Http\Middleware\IsAdmin::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();