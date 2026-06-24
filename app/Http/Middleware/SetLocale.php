<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', 'km');
        if (!in_array($locale, ['km', 'en', 'zh'])) {
            $locale = 'km';
        }
        app()->setLocale($locale);
        return $next($request);
    }
}
