<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Full-page HTML cache for the public site (replaces spatie/laravel-responsecache,
 * which has no Laravel 13 release). Entries are keyed by a version number, so a
 * flush is one counter bump. The middleware is added in Task 17.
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
}
