<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Fired whenever anything that the public site renders changes
 * (settings, content models). Listeners flush the page cache, sitemap, etc.
 */
class SiteContentChanged
{
    use Dispatchable;

    public function __construct(public ?string $reason = null)
    {
    }
}
