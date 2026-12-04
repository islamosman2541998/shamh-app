<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasSortAndActive;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class GalleryImage extends Model
{
    use FlushesSiteCache, HasSortAndActive, HasTranslations, SoftDeletes;

    public const PLACES = ['on_home', 'on_about', 'on_bride'];

    protected $fillable = ['image', 'alt', 'on_home', 'on_about', 'on_bride', 'is_active', 'sort'];

    public array $translatable = ['alt'];

    protected function casts(): array
    {
        return ['on_home' => 'boolean', 'on_about' => 'boolean', 'on_bride' => 'boolean', 'is_active' => 'boolean'];
    }
}
