<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasSortAndActive;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MenuItem extends Model
{
    use FlushesSiteCache, HasSortAndActive, HasTranslations;

    public const LOCATIONS = ['header', 'footer'];

    protected $fillable = ['location', 'label', 'link', 'is_active', 'sort'];

    public array $translatable = ['label'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function url(): string
    {
        return site_link($this->link);
    }

    /** True when this item points at the page being viewed. */
    public function isCurrent(): bool
    {
        return str_starts_with($this->link, 'route:')
            && \App\Support\Locale::baseName(request()->route()?->getName()) === substr($this->link, 6);
    }
}
