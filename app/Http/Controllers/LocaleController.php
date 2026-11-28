<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    /**
     * Persist the chosen locale in the session and a long-lived cookie, then
     * return to the previous page so the switch keeps the visitor in place.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $available = array_keys(config('locales.available', []));

        if (in_array($locale, $available, true)) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }

        return back()->withCookie(Cookie::make('locale', $locale, 60 * 24 * 365));
    }
}