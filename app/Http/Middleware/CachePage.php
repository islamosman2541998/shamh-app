<?php

namespace App\Http\Middleware;

use App\Support\PageCache;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves public pages from the full-page cache. Skipped for signed-in staff,
 * URLs with a query string, responses carrying a flash message, and anything
 * other than a successful HTML GET.
 */
class CachePage
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->cacheable($request)) {
            return tap($next($request), fn ($r) => $r->headers->set('X-Page-Cache', 'BYPASS'));
        }

        if ($html = PageCache::get($request)) {
            return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8', 'X-Page-Cache' => 'HIT']);
        }

        $response = $next($request);

        if ($response->getStatusCode() === 200 && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            PageCache::put($request, (string) $response->getContent());
        }
        $response->headers->set('X-Page-Cache', 'MISS');

        return $response;
    }

    protected function cacheable(Request $request): bool
    {
        return PageCache::enabled()
            && $request->isMethod('GET')
            && $request->getQueryString() === null
            && ! $request->user()
            && ! $request->session()->has('booking_ok')
            && ! $request->session()->has('_old_input')
            && ! $request->session()->has('errors');
    }
}
