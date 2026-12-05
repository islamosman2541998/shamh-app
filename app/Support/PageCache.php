<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Full-page HTML cache for the public site (replaces spatie/laravel-responsecache,
 * which has no Laravel 13 release). Keys carry a version number, so a flush is a
 * single counter bump; old entries simply expire.
 */
class PageCache
{
    public const VERSION_KEY = 'pagecache.version';

    public static function version(): int
    {
        return (int) Cache::rememberForever(self::VERSION_KEY, fn () => 1);
    }

    public static function flush(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }

    public static function enabled(): bool
    {
        return (bool) config('pagecache.enabled', true) && (bool) settings('performance.page_cache', true);
    }

    public static function key(Request $request): string
    {
        return 'pagecache:'.self::version().':'.sha1($request->getSchemeAndHttpHost().$request->getPathInfo());
    }

    public static function get(Request $request): ?string
    {
        return Cache::get(self::key($request));
    }

    public static function put(Request $request, string $html): void
    {
        Cache::put(self::key($request), $html, (int) config('pagecache.ttl', 86400));
    }
}
