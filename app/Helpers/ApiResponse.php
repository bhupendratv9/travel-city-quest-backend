<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(
        string $message = 'Success',
        $data = [],
        int $code = 200
    ): JsonResponse {

        return response()->json([
            'status'  => $code,
            'message' => $message,
            'data'    => $data ?? [],
            'errors'  => null,
        ], $code);
    }

    public static function error(
        string $message = 'Error',
        int $code = 400,
        $errors = null
    ): JsonResponse {

        return response()->json([
            'status'  => $code,
            'message' => $message,
            'data'    => null,
            'errors'  => $errors,
        ], $code);
    }

    public static function validation($errors): JsonResponse
    {
        return self::error(
            'Validation failed',
            422,
            $errors
        );
    }

    public static function unauthorized(
        string $message = 'Unauthenticated'
    ): JsonResponse {

        return self::error($message, 401);
    }

    public static function forbidden(
        string $message = 'Forbidden'
    ): JsonResponse {

        return self::error($message, 403);
    }

    public static function notFound(
        string $message = 'Not Found'
    ): JsonResponse {

        return self::error($message, 404);
    }

    public static function serverError(
        string $message = 'Server Error'
    ): JsonResponse {

        return self::error($message, 500);
    }
}
