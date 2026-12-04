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
