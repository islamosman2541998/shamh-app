<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Arabic is the default locale (no URL prefix); English lives under /en.
 * Site route names: "site.x" for Arabic and "en.site.x" for English.
 */
class Locale
{
    public const DEFAULT = 'ar';

    public const SUPPORTED = ['ar', 'en'];

    public static function englishEnabled(): bool
    {
        return (bool) settings('general.english_enabled', true);
    }

    public static function dir(?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'ar' ? 'rtl' : 'ltr';
    }

    /** Base (Arabic) route name, with any "en." prefix removed. */
    public static function baseName(?string $name): ?string
    {
        return $name && str_starts_with($name, 'en.') ? substr($name, 3) : $name;
    }

    public static function route(string $name, array $params = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $name = self::baseName($name);

        if ($locale === 'en' && Route::has('en.'.$name)) {
            return route('en.'.$name, $params);
        }

        return route($name, $params);
    }

    /** @return array<string, string> locale => URL of the current page */
    public static function alternates(): array
    {
        $current = Route::current();
        $name = self::baseName($current?->getName());
        // Route defaults (e.g. page=services) are not URL parameters.
        $params = $current ? array_diff_key($current->parameters(), $current->defaults) : [];

        if (! $name || ! Route::has($name)) {
            $name = 'site.home';
            $params = [];
        }

        $out = ['ar' => self::route($name, $params, 'ar')];
        if (self::englishEnabled() && Route::has('en.'.$name)) {
            $out['en'] = self::route($name, $params, 'en');
        }

        return $out;
    }

    /** Pick the current-locale value of a {ar,en} array, falling back to Arabic. */
    public static function pick(array|string|null $value, ?string $locale = null): string
    {
        if ($value === null) {
            return '';
        }
        if (! is_array($value)) {
            return (string) $value;
        }

        $locale ??= app()->getLocale();
        $v = $value[$locale] ?? null;
        if ($v === null || $v === '' || $v === []) {
            $v = $value[self::DEFAULT] ?? '';
        }

        return is_array($v) ? '' : (string) $v;
    }
}
