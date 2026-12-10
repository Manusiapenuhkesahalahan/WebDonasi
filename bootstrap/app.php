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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin'   => \App\Http\Middleware\AdminMiddleware::class,
            'donatur' => \App\Http\Middleware\DonaturMiddleware::class,
        ]);

        // Request API yang belum login -> 401 JSON (bukan redirect ke halaman login)
        $middleware->redirectGuestsTo(fn ($request) => $request->is('api/*') ? null : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Cetak ringkasan error 1 baris agar tidak terpotong di Vercel Logs
        $exceptions->report(function (\Throwable $e) {
            error_log('LARAVEL_ERROR: ' . get_class($e) . ' - ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')');
        });

        // Semua error di /api/* selalu berbentuk JSON
        $exceptions->shouldRenderJsonWhen(
            fn ($request, $e) => $request->is('api/*') || $request->expectsJson()
        );
    })->create();
