<?php

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Configuration du Rate Limiting
            RateLimiter::for('login', function (Request $request) {
                $email = strtolower($request->input('email', ''));
                
                return [
                    Limit::perMinute(5)->by($request->ip())->response(function () {
                        return response()->json([
                            'message' => 'Trop de tentatives de connexion. Veuillez réessayer dans 1 minute.',
                            'retry_after' => 60
                        ], 429);
                    }),
                    Limit::perMinute(5)->by($email)->response(function () {
                        return response()->json([
                            'message' => 'Trop de tentatives de connexion pour cet email. Veuillez réessayer dans 1 minute.',
                            'retry_after' => 60
                        ], 429);
                    }),
                ];
            });

            RateLimiter::for('register', function (Request $request) {
                return Limit::perHour(3)->by($request->ip())->response(function () {
                    return response()->json([
                        'message' => 'Trop de créations de compte. Veuillez réessayer plus tard.',
                        'retry_after' => 3600
                    ], 429);
                });
            });

            RateLimiter::for('refresh', function (Request $request) {
                return Limit::perMinute(30)->by($request->ip())->response(function () {
                    return response()->json([
                        'message' => 'Trop de demandes de rafraîchissement.',
                        'retry_after' => 60
                    ], 429);
                });
            });
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(append: [
            \App\Http\Middleware\ExtractTokenFromCookie::class,
         ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
