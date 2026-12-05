<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Full-page HTML cache for the public site (replaces spatie/laravel-responsecache,
 * which has no Laravel 13 release).
 *
 * Every stored key is listed in an index; a flush deletes those keys and bumps the
 * version, so nothing is left behind in the database/file cache store. Keys also
 * carry the current asset build, so a new `npm run build` never serves pages that
 * point at old CSS/JS files.
 */
class PageCache
{
    public const VERSION_KEY = 'pagecache.version';

    public const INDEX_KEY = 'pagecache.index';

    /** Overridable in tests; null = derived from public/build/manifest.json. */
    public static ?string $assetVersion = null;

    public static function version(): int
    {
        return (int) Cache::rememberForever(self::VERSION_KEY, fn () => 1);
    }

    public static function assetVersion(): string
    {
        if (self::$assetVersion !== null) {
            return self::$assetVersion;
        }
        $manifest = public_path('build/manifest.json');

        return is_file($manifest) ? substr((string) md5_file($manifest), 0, 8) : 'dev';
    }

    public static function flush(): void
    {
        foreach ((array) Cache::get(self::INDEX_KEY, []) as $key) {
            Cache::forget($key);
        }
        Cache::forget(self::INDEX_KEY);
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }

    public static function enabled(): bool
    {
        return (bool) config('pagecache.enabled', true) && (bool) settings('performance.page_cache', true);
    }

    public static function key(Request $request): string
    {
        return 'pagecache:'.self::version().':'.self::assetVersion().':'.sha1($request->getSchemeAndHttpHost().$request->getPathInfo());
    }

    public static function get(Request $request): ?string
    {
        return Cache::get(self::key($request));
    }

    public static function put(Request $request, string $html): void
    {
        $key = self::key($request);
        Cache::put($key, $html, (int) config('pagecache.ttl', 86400));

        $index = (array) Cache::get(self::INDEX_KEY, []);
        if (! in_array($key, $index, true)) {
            $index[] = $key;
            Cache::forever(self::INDEX_KEY, array_slice($index, -500));
        }
    }
}
