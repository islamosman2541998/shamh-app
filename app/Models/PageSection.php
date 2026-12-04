<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A block of a page. `data` holds the section's fields as described by
 * config/sections.php; translatable leaves are stored as {ar, en}.
 */
class PageSection extends Model
{
    use FlushesSiteCache;

    protected $fillable = ['page_id', 'key', 'is_visible', 'sort', 'data'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean', 'data' => 'array'];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function schema(): array
    {
        return config('sections.'.$this->page->key.'.'.$this->key, ['fields' => []]);
    }

    /** Localised value of a field (repeater arrays come back raw). */
    public function get(string $field, mixed $default = null): mixed
    {
        $value = $this->data[$field] ?? null;

        if ($value === null) {
            return $default;
        }

        return self::isTranslation($value) ? t_field($value) : $value;
    }

    /** Repeater rows with every translatable leaf localised. */
    public function items(string $field): array
    {
        $rows = $this->data[$field] ?? [];

        return array_values(array_map(
            fn ($row) => is_array($row)
                ? array_map(fn ($v) => self::isTranslation($v) ? t_field($v) : $v, $row)
                : $row,
            is_array($rows) ? $rows : []
        ));
    }

    public static function isTranslation(mixed $value): bool
    {
        return is_array($value) && $value !== []
            && array_diff(array_keys($value), ['ar', 'en']) === []
            && ! array_is_list($value);
    }
}
