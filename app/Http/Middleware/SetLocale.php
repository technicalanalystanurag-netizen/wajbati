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
        $locale = Session::get('locale', $request->cookie('locale', config('app.locale')));

        if (in_array($locale, config('app.locales', ['en']), true)) {
            App::setLocale($locale);
        }

        \Carbon\Carbon::setLocale(App::getLocale());

        return $next($request);
    }
}
