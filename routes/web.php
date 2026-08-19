<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\AvatarController;
use App\Http\Controllers\Admin\BadgeController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\TravelFeedbackController;

// Route::get('/', fn() => redirect()->route('login'));
Route::match(['get'], '/', function () {
    return redirect()->route('login');
});

// Route::get('/test-broadcast', function () {

//     broadcast(new \App\Events\GameAnswerUpdated(
//         '123',
//         [
//             'message' => 'hello'
//         ]
//     ));

//     return 'sent';
// });

Route::get('/language/{code}', [LanguageController::class, 'switch'])
    ->name('language.switch');

Route::middleware('guest')->group(function () {

    Route::controller(AuthController::class)->group(function () {

        Route::get('/login', 'showLogin')
            ->name('login');

        Route::post('/login', 'login')
            ->name('login.post');
    });
});
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('players', PlayerController::class);



    Route::resource('avatar', AvatarController::class);

    Route::resource('badge', BadgeController::class);

    Route::resource('cities', CityController::class);

    Route::resource('pages', PageController::class);

    Route::resource('languages', LanguageController::class);

    Route::get('/search', [GlobalSearchController::class, 'search'])
        ->name('global.search');

    Route::get('/language/{code}', [LanguageController::class, 'switch'])
        ->name('language.switch');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
Route::post('/question/upload-images', [QuestionController::class, 'uploadImages'])
    ->name('question.upload.images');

Route::patch(
    '/questions/{question}/toggle-status',
    [QuestionController::class, 'toggleStatus']
)->name('question.toggle-status');

Route::get(
    '/question/bulk-upload',
    [QuestionController::class, 'bulkUploadForm']
)->name('question.bulk-upload.form');

Route::post(
    '/question/bulk-upload',
    [QuestionController::class, 'bulkUpload']
)->name('question.bulk-upload');

Route::get(
    '/question/bulk-upload-progress',
    [QuestionController::class, 'bulkUploadProgress']
)->name('question.bulk-upload-progress');

Route::post(
    '/question/translate-missing',
    [QuestionController::class, 'translateMissingLanguages']
)->name('question.translate-missing');

Route::get(
    '/question/translation-progress',
    [QuestionController::class, 'translationProgress']
)->name('question.translation-progress');


Route::resource('question', QuestionController::class)->except(['show']);;
Route::get('/question/calendar', [QuestionController::class, 'calendar'])->name('question.calendar');

Route::post(
    '/pages/{page}/translate-missing',
    [PageController::class, 'translateMissing']
)->name('pages.translate');

Route::post(
    '/cities/{city}/translate-missing',
    [CityController::class, 'translateMissing']
)->name('cities.translate');

Route::post(
    '/questions/{question}/translate-missing',
    [QuestionController::class, 'translateMissing']
)->name('question.translate');
Route::prefix('travel-feedback')->group(function () {
    Route::get('/', [TravelFeedbackController::class, 'index'])
        ->name('travel-feedback.index');

    Route::get('/{id}', [TravelFeedbackController::class, 'show'])
        ->name('travel-feedback.show');

    Route::get('/city/{cityId}', [TravelFeedbackController::class, 'cityUsers'])
        ->name('travel-feedback.city-users');

    Route::get(
        '/travel-feedback/city/{cityId}/download',
        [TravelFeedbackController::class, 'downloadEmails']
    )->name('travel-feedback.download');

    Route::get(
        'travel-feedback/city/{cityId}',
        [TravelFeedbackController::class, 'cityView']
    )->name('travel-feedback.city-view');
});

// Route::middleware('auth')->group(function () {

//     Route::controller(DashboardController::class)->group(function () {

//         Route::get('/dashboard', 'index')
//             ->name('dashboard');
//     });

//         Route::controller(QuestionController::class)->group(function () {

//         Route::get('/question', 'index')
//             ->name('question');
//                Route::get('/question', 'index')
//             ->name('question');
//     });

//     Route::controller(SearchController::class)->group(function () {

//         Route::get('/search', 'index')
//             ->name('global.search');
//     });

//     Route::get('/language/{code}', [LanguageController::class, 'switch'])
//         ->name('language.switch');

//     Route::controller(AuthController::class)->group(function () {

//         Route::post('/logout', 'logout')
//             ->name('logout');
//     });
// });
