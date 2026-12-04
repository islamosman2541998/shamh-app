<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** When English is switched off, send /en/... to its Arabic twin. */
class EnsureEnglishEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Locale::englishEnabled()) {
            $path = preg_replace('#^en(/|$)#', '', $request->path());
            $query = $request->getQueryString();

            return redirect('/'.ltrim($path, '/').($query ? '?'.$query : ''));
        }

        return $next($request);
    }
}
