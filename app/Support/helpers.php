<?php

use App\Support\Settings;

if (! function_exists('settings')) {
    /**
     * settings() → the store; settings('group.key', $default) → a value.
     */
    function settings(?string $key = null, mixed $default = null): mixed
    {
        $store = app(Settings::class);

        return $key === null ? $store : $store->get($key, $default);
    }
}

if (! function_exists('lroute')) {
    /** URL of a site route in the current (or given) locale. */
    function lroute(string $name, array $params = [], ?string $locale = null): string
    {
        return \App\Support\Locale::route($name, $params, $locale);
    }
}

if (! function_exists('t_field')) {
    /** Current-locale value of a {ar,en} field, falling back to Arabic. */
    function t_field(array|string|null $value, ?string $locale = null): string
    {
        return \App\Support\Locale::pick($value, $locale);
    }
}

if (! function_exists('site_link')) {
    /**
     * Resolve a stored link: "route:site.about" → localised URL,
     * "#booking" → anchor, "/x" → site URL, absolute URLs unchanged.
     */
    function site_link(?string $link): string
    {
        $link = trim((string) $link);

        if ($link === '') {
            return '#';
        }
        if (str_starts_with($link, 'route:')) {
            [$name, $hash] = array_pad(explode('#', substr($link, 6), 2), 2, null);
            // A link to a page that doesn't exist must never break the site.
            if (! \Illuminate\Support\Facades\Route::has((string) $name)) {
                return '#';
            }

            return \App\Support\Locale::route($name).($hash ? '#'.$hash : '');
        }
        if (str_starts_with($link, '/') && app()->getLocale() === 'en' && ! str_starts_with($link, '/en')) {
            return url('/en'.($link === '/' ? '' : $link));
        }
        if (str_starts_with($link, '/')) {
            return url($link);
        }

        return $link;
    }
}
