<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = Locale::DEFAULT): Response
    {
        $locale = in_array($locale, Locale::SUPPORTED, true) ? $locale : Locale::DEFAULT;
        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
