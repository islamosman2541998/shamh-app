<?php

namespace App\Support;

use Illuminate\Support\Str;

class Slug
{
    /** Unique slug from the English name, else the Arabic one, else "{prefix}-n". */
    public static function unique(string $modelClass, array $name, string $prefix = 'item', ?int $ignoreId = null): string
    {
        $base = Str::slug((string) ($name['en'] ?? '')) ?: Str::slug((string) ($name['ar'] ?? ''), '-', 'ar') ?: $prefix;
        $base = Str::limit($base, 100, '');
        $slug = $base;
        $i = 2;
        while ($modelClass::withoutGlobalScopes()->when(method_exists($modelClass, 'bootSoftDeletes'), fn ($q) => $q->withTrashed())
            ->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
