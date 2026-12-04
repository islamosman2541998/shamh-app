<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    use FlushesSiteCache;

    protected $fillable = ['from', 'to', 'code', 'hits', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'code' => 'integer', 'hits' => 'integer'];
    }
}
