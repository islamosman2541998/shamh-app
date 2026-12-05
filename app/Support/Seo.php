<?php

namespace App\Support;

use App\Models\Page;

/** Builds the head metadata (title, description, canonical, Open Graph, hreflang, JSON-LD). */
class Seo
{
    /** Logo on the brand cream, 1200×630 (the logo stays inside the centre square WhatsApp crops to). */
    public const DEFAULT_OG = 'images/brand/og-logo.jpg';

    /**
     * @return array{title:string, description:string, canonical:string, og_image:?string, noindex:bool, alternates:array<string,string>, locale:string}
     */
    public static function for(?Page $page, ?string $fallbackTitle = null): array
    {
        $site = t_field(settings('general.site_name')) ?: 'Shamh';
        $pageTitle = $page ? (t_field($page->getTranslations('seo_title')) ?: $page->title) : ($fallbackTitle ?? $site);

        $title = $page || $fallbackTitle
            ? str_replace(['{page}', '{site}'], [$pageTitle, $site], (string) settings('seo.title_pattern', '{page} | {site}'))
            : $site;

        $description = ($page ? t_field($page->getTranslations('seo_description')) : '') ?: t_field(settings('seo.description'));
        $alternates = Locale::alternates();
        $locale = app()->getLocale();

        // Link previews (WhatsApp, Snapchat…): the page's own image, else the one from settings, else the logo card.
        $og = $page?->og_image ?: settings('design.og_default') ?: self::DEFAULT_OG;

        return [
            'title' => $title,
            'description' => mb_substr(trim(preg_replace('/\s+/u', ' ', $description)), 0, 300),
            'canonical' => $alternates[$locale] ?? url()->current(),
            'og_image' => ImageStore::url($og, 1600),
            'og_size' => $og === self::DEFAULT_OG ? [1200, 630] : ImageStore::size($og),
            'noindex' => (bool) ($page?->noindex),
            'alternates' => $alternates,
            'locale' => $locale === 'ar' ? 'ar_SA' : 'en_US',
        ];
    }

    /** schema.org business data for Google (never includes prices). */
    public static function jsonLd(): array
    {
        $b = (array) settings('seo.business', []);
        $locale = app()->getLocale();

        $data = [
            '@context' => 'https://schema.org',
            '@type' => in_array($b['type'] ?? '', ['DaySpa', 'BeautySalon', 'HealthAndBeautyBusiness'], true) ? $b['type'] : 'DaySpa',
            'name' => t_field($b['name'] ?? null) ?: t_field(settings('general.site_name')),
            'url' => Locale::route('site.home', [], $locale),
            'telephone' => ($b['phone'] ?? '') ?: settings('contact.phone'),
            'image' => ImageStore::url(settings('design.og_default') ?: settings('design.logo_dark'), 1600),
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => t_field($b['address'] ?? null) ?: t_field(settings('contact.address')),
                'addressLocality' => $b['city'] ?? null,
                'addressCountry' => $b['country'] ?? 'SA',
            ]),
        ];

        if (is_numeric($b['lat'] ?? null) && is_numeric($b['lng'] ?? null)) {
            $data['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => (float) $b['lat'], 'longitude' => (float) $b['lng']];
        }
        if (! empty($b['hours'])) {
            $data['openingHours'] = $b['hours'];
        }

        $sameAs = array_values(array_filter([
            settings('contact.snapchat') ? 'https://www.snapchat.com/add/'.settings('contact.snapchat') : null,
            settings('contact.instagram') ? 'https://www.instagram.com/'.ltrim(settings('contact.instagram'), '@') : null,
            settings('contact.tiktok') ? 'https://www.tiktok.com/@'.ltrim(settings('contact.tiktok'), '@') : null,
        ]));
        if ($sameAs) {
            $data['sameAs'] = $sameAs;
        }

        return array_filter($data, fn ($v) => $v !== null && $v !== '' && $v !== []);
    }
}
