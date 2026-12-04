<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use FlushesSiteCache, HasTranslations;

    protected $fillable = ['key', 'title', 'seo_title', 'seo_description', 'og_image', 'in_sitemap', 'noindex', 'is_active'];

    public array $translatable = ['title', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return ['in_sitemap' => 'boolean', 'noindex' => 'boolean', 'is_active' => 'boolean'];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('sort');
    }

    public function section(string $key): ?PageSection
    {
        return $this->relationLoaded('sections')
            ? $this->sections->firstWhere('key', $key)
            : $this->sections()->where('key', $key)->first();
    }

    /** @return Collection<int, PageSection> */
    public function visibleSections(): Collection
    {
        return $this->sections->where('is_visible', true)->values();
    }

    public static function byKey(string $key): ?self
    {
        return static::with('sections')->where('key', $key)->first();
    }
}
