<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // <--- TAMBAHKAN BARIS INI
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class, // Added custom RedirectIfAuthenticated
            'role' => \App\Http\Middleware\CheckRole::class,
            // 'owner' => \App\Http\Middleware\OwnerMiddleware::class, // Dihapus karena kelas tidak ada
        ]);

        $middleware->append(\App\Http\Middleware\StoreIntendedUrl::class);

        // Mengkonfigurasi TrustProxies agar Laravel mempercayai semua proxy (penting untuk ngrok)
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR |
                     Request::HEADER_X_FORWARDED_HOST |
                     Request::HEADER_X_FORWARDED_PORT |
                     Request::HEADER_X_FORWARDED_PROTO |
                     Request::HEADER_X_FORWARDED_AWS_ELB
        );

        // Kecualikan rute Midtrans callback dari verifikasi CSRF
        $middleware->validateCsrfTokens(except: [
            'payment/callback',
            'api/payment/callback',
        ]);

        if (env('APP_ENV') === 'testing') {
            $middleware->remove(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        }
    })
    ->withProviders([
        App\Providers\AuthServiceProvider::class,
        App\Providers\AppServiceProvider::class, // Added this line
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
