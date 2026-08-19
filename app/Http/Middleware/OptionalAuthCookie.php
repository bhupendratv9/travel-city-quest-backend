<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class OptionalAuthCookie
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('X-Access-Token')
            ?? $request->bearerToken()
            ?? $request->cookie('access_token');

        logger()->info('AUTH DEBUG', [
            'token_exists' => !empty($token),
            'bearer' => $request->bearerToken(),
            'user_before' => auth()->id(),
        ]);

        if ($token) {

            $accessToken = PersonalAccessToken::findToken($token);

            logger()->info('AUTH TOKEN', [
                'token_found' => !!$accessToken,
            ]);

            if ($accessToken && $accessToken->tokenable) {

                auth()->setUser($accessToken->tokenable);

                logger()->info('AUTH USER', [
                    'user_id' => auth()->id(),
                ]);
            }
        }

        return $next($request);
    }
}
