<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasSortAndActive;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    use FlushesSiteCache, HasFactory, HasSortAndActive, HasTranslations;

    public const PLACEMENTS = ['services', 'bride'];

    protected $fillable = ['question', 'answer', 'placement', 'is_active', 'sort'];

    public array $translatable = ['question', 'answer'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
