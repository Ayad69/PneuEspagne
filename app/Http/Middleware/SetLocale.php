<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->hasSession()) {
            $locale = $request->session()->get('locale', config('app.locale'));

            if (in_array($locale, ['en', 'fr', 'es', 'ar', 'nl', 'uk'], true)) {
                app()->setLocale($locale);
            }
        }

        return $next($request);
    }
}
