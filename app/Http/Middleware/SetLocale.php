<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['en', 'bn'];

    public function handle(Request $request, Closure $next): Response
    {
        $default = (string) setting('languages.default', 'en');
        $locale = $request->session()->get('locale')
            ?? $request->cookie('site_locale')
            ?? (auth()->check() ? auth()->user()->locale : null)
            ?? $default;

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = 'en';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
