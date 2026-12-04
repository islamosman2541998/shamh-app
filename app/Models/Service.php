<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Models\Concerns\HasSortAndActive;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Service extends Model
{
    use FlushesSiteCache, HasSortAndActive, HasTranslations, SoftDeletes;

    protected $fillable = [
        'category_id', 'slug', 'name', 'short', 'description', 'tags', 'includes', 'badge',
        'image', 'is_active', 'show_on_home', 'in_booking_form', 'sort', 'seo',
    ];

    public array $translatable = ['name', 'short', 'description', 'badge'];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'includes' => 'array',
            'seo' => 'array',
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'in_booking_form' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function scopeOnHome(Builder $q): Builder
    {
        return $q->where('show_on_home', true);
    }

    public function scopeInBookingForm(Builder $q): Builder
    {
        return $q->active()->where('in_booking_form', true);
    }

    /** @return list<string> */
    public function tagList(): array
    {
        return self::localiseList($this->tags);
    }

    /** @return list<string> */
    public function includeList(): array
    {
        return self::localiseList($this->includes);
    }

    /** @return list<string> */
    public static function localiseList(?array $rows): array
    {
        return array_values(array_filter(array_map(fn ($r) => t_field($r), $rows ?? []), fn ($v) => $v !== ''));
    }
}
