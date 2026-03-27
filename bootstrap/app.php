<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'nocache' => \App\Http\Middleware\PreventBackHistory::class,
        ]);

        // Exclude Midtrans webhook from CSRF — Midtrans posts without a session cookie
        // Exclude QRIS provider callback from CSRF as well
        $middleware->validateCsrfTokens(except: [
            'webhook/midtrans',
            'payment/qris/callback',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $exception, Request $request) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi sudah kedaluwarsa. Silakan refresh dan coba lagi.',
                ], 419);
            }

            return redirect()
                ->route('login')
                ->with('error', 'Sesi sudah kedaluwarsa. Silakan login ulang.');
        });
    })->create();
