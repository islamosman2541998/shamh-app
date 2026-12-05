<?php

return [
    // Full-page cache for public site pages (see App\Http\Middleware\CachePage).
    // Also switchable from Settings → Performance.
    'enabled' => env('PAGE_CACHE_ENABLED', true),
    'ttl' => (int) env('PAGE_CACHE_TTL', 86400),
];
