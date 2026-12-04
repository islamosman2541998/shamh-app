<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasSortAndActive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class ServiceCategory extends Model
{
    use FlushesSiteCache, HasSortAndActive, HasTranslations;

    public const DISPLAYS = ['cards', 'list'];

    protected $fillable = ['slug', 'name', 'subtitle', 'image', 'display', 'is_active', 'show_on_home', 'sort'];

    public array $translatable = ['name', 'subtitle'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'show_on_home' => 'boolean'];
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'category_id');
    }
}
