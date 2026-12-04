<?php

namespace App\Models\Concerns;

use App\Events\SiteContentChanged;

/** Any write to a model the public site renders tells listeners to flush caches. */
trait FlushesSiteCache
{
    public static function bootFlushesSiteCache(): void
    {
        $fire = fn ($model) => SiteContentChanged::dispatch(class_basename($model));

        static::saved($fire);
        static::deleted($fire);
        static::registerModelEvent('restored', $fire);
    }
}
