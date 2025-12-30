<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Get from session
        $locale = Session::get('locale');

        // If not set → detect browser language
        if (!$locale) {
            $browserLocale = substr($request->server('HTTP_ACCEPT_LANGUAGE'), 0, 2);
            $locale = in_array($browserLocale, ['en', 'ar']) ? $browserLocale : config('app.locale');
            Session::put('locale', $locale);
        }

        // Apply globally
        App::setLocale($locale);

        return $next($request);
    }
}
