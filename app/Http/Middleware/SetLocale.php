<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Resolve and persist the active locale for every web request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $available = array_keys(config('locales.available', []));
        $default = config('locales.default', 'en');

        $requested = $request->query('lang');
        $locale = in_array($requested, $available, true)
            ? $requested
            : Session::get('locale', $request->cookie('locale', $default));

        if (! in_array($locale, $available, true)) {
            $locale = $default;
        }

        Session::put('locale', $locale);
        App::setLocale($locale);

        return $next($request);
    }
}