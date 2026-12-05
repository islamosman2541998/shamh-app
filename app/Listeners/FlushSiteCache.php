<?php

namespace App\Listeners;

use App\Events\SiteContentChanged;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Middleware\HandleRedirects;
use App\Support\PageCache;
use Illuminate\Support\Facades\Cache;

/** Anything the site renders changed: drop cached pages, the sitemap and the redirect map. */
class FlushSiteCache
{
    public function handle(SiteContentChanged $event): void
    {
        PageCache::flush();
        Cache::forget(SitemapController::CACHE_KEY);
        Cache::forget(HandleRedirects::CACHE_KEY);
    }
}
