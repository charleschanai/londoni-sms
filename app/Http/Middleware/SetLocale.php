<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Priority: session > user preference > default
        if (session()->has('locale')) {
            app()->setLocale(session('locale'));
        } elseif (auth()->check() && auth()->user()->language) {
            $locale = auth()->user()->language;
            app()->setLocale($locale);
            session(['locale' => $locale]);
        } else {
            app()->setLocale(config('app.locale', 'sw'));
        }

        return $next($request);
    }
}
