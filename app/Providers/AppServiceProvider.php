<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

use App\Models\Language;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Active Languages
        |--------------------------------------------------------------------------
        */

        View::composer('*', function ($view) {

            $view->with(
                'languages',
                Language::where('is_active', 1)
                    ->orderByDesc('is_default')
                    ->get()
            );

            $view->with(
                'currentLanguage',
                session('locale', app()->getLocale())
            );
        });
    }
}
