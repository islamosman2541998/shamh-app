<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Settings → General → timezone: used for every date shown on the site, in the dashboard and in emails. */
class ApplyTimezone
{
    public function handle(Request $request, Closure $next): Response
    {
        $tz = (string) settings('general.timezone', config('app.timezone'));

        if ($tz !== '' && in_array($tz, timezone_identifiers_list(), true)) {
            config(['app.timezone' => $tz]);
            date_default_timezone_set($tz);
        }

        return $next($request);
    }
}
