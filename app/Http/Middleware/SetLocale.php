<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('locales.supported', ['en' => []]));
        $default = config('locales.default', config('app.locale', 'en'));

        $locale = $default;

        if ($request->filled('lang') && in_array($request->query('lang'), $supported, true)) {
            $locale = $request->query('lang');
            $request->session()->put('locale', $locale);
            Cookie::queue('app_locale', $locale, 60 * 24 * 365);
        } elseif ($request->hasSession() && in_array($request->session()->get('locale'), $supported, true)) {
            $locale = $request->session()->get('locale');
        } elseif (in_array($request->cookie('app_locale'), $supported, true)) {
            $locale = $request->cookie('app_locale');
            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
