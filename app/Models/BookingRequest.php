<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingRequest extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['new', 'contacted', 'booked', 'cancelled'];

    public const TYPES = ['general', 'bride'];

    protected $fillable = [
        'type', 'name', 'phone', 'services', 'day', 'time', 'wedding_date', 'guests', 'extras', 'notes',
        'locale', 'source_page', 'status', 'admin_note', 'handled_by', 'handled_at', 'ip', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'extras' => 'array',
            'wedding_date' => 'date',
            'handled_at' => 'datetime',
        ];
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** Service names in the given locale (from the snapshot taken when the request was sent). */
    public function serviceNames(?string $locale = null): array
    {
        $locale ??= $this->locale;

        return array_values(array_filter(array_map(
            fn ($s) => t_field($s['name'] ?? null, $locale),
            $this->services ?? []
        )));
    }
}
