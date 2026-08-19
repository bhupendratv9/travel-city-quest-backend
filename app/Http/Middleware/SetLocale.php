<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Language;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $defaultLocale = Language::where('is_default', 1)
            ->value('code') ?? 'en';

        $locale = session('locale', $defaultLocale);

        app()->setLocale($locale);

        view()->share('currentLanguage', $locale);

        return $next($request);
    }
}
