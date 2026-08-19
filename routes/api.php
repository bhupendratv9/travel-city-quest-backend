<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Common\AppController;
use App\Http\Controllers\Api\V1\Game\GameController;
use App\Http\Controllers\Api\V1\Game\LeaderboardController;
use App\Http\Controllers\Api\V1\Profile\ProfileController;
use App\Http\Controllers\Api\V1\Server\ServerInfoController;
use App\Http\Controllers\Api\V1\Upload\UploadController;

Route::prefix('v1')->group(function () {

    Route::prefix('auth')->group(function () {

        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware(['auth.cookie'])->group(function () {

            Route::get('/me', [AuthController::class, 'me']);

            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::prefix('profile')->group(function () {

        Route::middleware(['auth.cookie'])->group(function () {

            Route::get('/details', [ProfileController::class, 'profileDetails']);

            Route::post('/update', [ProfileController::class, 'profileUpdate']);
        });

        Route::get('/avatars', [ProfileController::class, 'avatars']);

        Route::get('/badges', [ProfileController::class, 'badges']);

        Route::post('/get-user', [ProfileController::class, 'getUser']);

        Route::post('/delete-user', [ProfileController::class, 'deleteUser']);
    });

    Route::prefix('game')->group(function () {

        Route::middleware(['optional.auth'])->group(function () {

            Route::post('/start-game', [GameController::class, 'startGame']);

            Route::post('/next-question', [GameController::class, 'nextQuestion']);

            Route::post('/click-answer', [GameController::class, 'clickAnswer']);

            Route::post('/question-status', [GameController::class, 'questionStatus']);

            Route::post('/check-game', [GameController::class, 'checkGame']);

            Route::post('/result', [GameController::class, 'resultGame']);

            Route::post('/save-travel-feedback', [GameController::class, 'saveTravelFeedback']);
            Route::post('/check-travel-feedback', [GameController::class, 'checkTravelFeedback']);
        });

        Route::middleware(['auth.cookie'])->group(function () {

            Route::post('/leaderboard', [LeaderboardController::class, 'leaderboardGame']);
        });
    });
    Route::prefix('common')->group(function () {
        Route::get('/language', [AppController::class, 'language']);
        Route::get('/server-info', [ServerInfoController::class, 'index']);
    });
    Route::prefix('server')->group(function () {
        Route::get('/server-info', [ServerInfoController::class, 'index']);
    });
    Route::prefix('upload')->group(function () {
        Route::post('/upload-json', [UploadController::class, 'uploadJson']);
        Route::post('/get-page-content', [UploadController::class, 'getPageContent']);
        Route::post('/bulk-city-upload', [UploadController::class, 'bulkCityUpload']);
    });
});
