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
