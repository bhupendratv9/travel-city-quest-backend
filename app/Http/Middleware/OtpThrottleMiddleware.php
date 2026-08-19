<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use App\Helpers\ApiResponse;

class OtpThrottleMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ) {

        if ($request->type !== 'otp') {
            return $next($request);
        }

        $key =
            $request->ip() .
            ':' .
            $request->mobile;

        if (RateLimiter::tooManyAttempts($key, 5)) {

            return ApiResponse::error(
                'Too many OTP attempts',
                429
            );
        }

        RateLimiter::hit($key, 60);

        return $next($request);
    }
}
