<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\QueryException;
use App\Helpers\ApiResponse;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        // return ApiResponse::unauthorized('Please login first');
        return response()->json([
            'status' => 401,
            'message' => 'Unauthenticated',
            'force_logout' => true,
        ], 401)->withoutCookie('access_token');
    }

    public function render($request, Throwable $exception)
    {
        // Auth error
        if ($exception instanceof AuthenticationException) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthenticated',
                'force_logout' => true,
            ], 401)->withoutCookie('access_token');
        }

        // Validation error
        if ($exception instanceof ValidationException) {
            return ApiResponse::validation($exception->errors());
        }

        // DB error (IMPORTANT FIX)
        if ($exception instanceof QueryException) {

            if ($exception->getCode() == 23000) {

                if ($request->expectsJson()) {
                    return ApiResponse::error('Priority already exists', 422);
                }

                return back()
                    ->withInput()
                    ->with('error', 'Priority already exists');
            }

            if ($request->expectsJson()) {
                return ApiResponse::error('Database error', 500);
            }

            return back()->with('error', 'Something went wrong');
        }

        // API error
        if ($request->expectsJson()) {
            return ApiResponse::serverError($exception->getMessage());
        }

        return parent::render($request, $exception);
    }
}
