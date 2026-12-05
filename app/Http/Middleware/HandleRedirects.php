<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/** 301/302 redirects managed from Settings → Sitemap & redirects. */
class HandleRedirects
{
    public const CACHE_KEY = 'redirects.map';

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->method(), ['GET', 'HEAD'], true) || $request->is('dashboard', 'dashboard/*', 'livewire/*')) {
            return $next($request);
        }

        $path = '/'.trim(rawurldecode($request->path()), '/'); // Arabic paths arrive percent-encoded
        $map = $this->map();

        if (isset($map[$path])) {
            [$to, $code, $id] = $map[$path];
            Redirect::whereKey($id)->increment('hits');

            return redirect($to, $code);
        }

        return $next($request);
    }

    /** @return array<string, array{0:string,1:int,2:int}> */
    protected function map(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => Redirect::where('is_active', true)->get()
                ->mapWithKeys(fn ($r) => ['/'.trim(rawurldecode($r->from), '/') => [$r->to, (int) $r->code, $r->id]])->all());
        } catch (Throwable) {
            return [];
        }
    }
}
