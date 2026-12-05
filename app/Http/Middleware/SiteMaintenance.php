<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Settings → General → maintenance: visitors get a 503 page; signed-in staff still see the site. */
class SiteMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! settings('general.maintenance', false) || $request->user()?->can('dashboard.view')) {
            return $next($request);
        }

        $message = t_field(settings('general.maintenance_message'));

        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => $message], 503);
        }

        return response()->view('site.maintenance', ['message' => $message], 503)->header('Retry-After', '3600');
    }
}
