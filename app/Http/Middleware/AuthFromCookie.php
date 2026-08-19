<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Laravel\Sanctum\PersonalAccessToken;
use App\Helpers\ApiResponse;

class AuthFromCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = null;

        // X-Access-Token header
        if ($request->header('X-Access-Token')) {

            $token = $request->header('X-Access-Token');
        }
        // Authorization: Bearer xxx
        elseif ($request->bearerToken()) {

            $token = $request->bearerToken();
        }
        // Cookie fallback
        else {

            $token = $request->cookie('access_token');
        }

        if (!$token) {

            return ApiResponse::unauthorized('Unauthenticated');
        }

        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken) {

            return ApiResponse::unauthorized('Invalid token');
        }

        $user = $accessToken->tokenable;

        if (!$user) {

            $accessToken->delete();

            return ApiResponse::unauthorized('Account unavailable');
        }

        if (
            property_exists($user, 'is_active')
            && !$user->is_active
        ) {

            $accessToken->delete();

            return ApiResponse::unauthorized('Account disabled');
        }

        // Authenticate user for this request
        auth()->setUser($user);

        // Make $request->user() work
        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        return $next($request);
    }
}
