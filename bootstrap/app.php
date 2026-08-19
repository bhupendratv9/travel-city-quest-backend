<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use App\Http\Middleware\SetLocale;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        channels: __DIR__ . '/../routes/channels.php',
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    /*
    |--------------------------------------------------------------------------
    | MIDDLEWARE (IMPORTANT FIXED ORDER)
    |--------------------------------------------------------------------------
    */
    ->withMiddleware(function (Middleware $middleware) {

        /**
         * 🚨 CRITICAL FOR SANCTUM COOKIE AUTH
         * This MUST be FIRST for API requests
         */
        // $middleware->api(prepend: [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        // ]);

        // $middleware->appendToGroup('api', [
        //     \Illuminate\Session\Middleware\StartSession::class,
        //     \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        //     \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        // ]);

        $middleware->validateCsrfTokens(except: [
            // 'api/v1/auth/login',
            // 'api/v1/auth/logout',
            // 'api/v1/auth/*',
            'api/v1/*',
            'Api/V1/*',
        ]);
        /**
         * Enable Sanctum SPA cookie authentication
         */
        // $middleware->statefulApi();

        /**
         * Global middleware
         */
        $middleware->append([
            \App\Http\Middleware\SetLocale::class,
        ]);

        /**
         * Middleware aliases
         */
        $middleware->alias([
            // 'otp.throttle' => \App\Http\Middleware\OtpThrottleMiddleware::class,
            'auth.cookie' => \App\Http\Middleware\AuthFromCookie::class,
            'optional.auth' => \App\Http\Middleware\OptionalAuthCookie::class,
          
        ]);
    })

    /*
    |--------------------------------------------------------------------------
    | EXCEPTIONS
    |--------------------------------------------------------------------------
    */
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })

    ->create();
