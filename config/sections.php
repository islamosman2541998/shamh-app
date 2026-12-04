<?php

/*
|--------------------------------------------------------------------------
| Page section schemas
|--------------------------------------------------------------------------
| One entry per section of each page. The dashboard's section editor is
| rendered from these definitions, and the seeder fills `data` with the
| same field names.
|
| Field types: text | textarea | image | link | icon | repeater
|   - translatable: true → stored as {ar, en}
|   - repeater: has its own `fields`
|   - link: stores "route:site.x", "#anchor", "/path" or a full URL
| `label` / `hint` values are translation keys in lang/{ar,en}/admin.php.
*/

$t = fn (string $name, string $type = 'text', array $extra = []) => ['name' => $name, 'type' => $type, 'translatable' => true] + $extra;
$raw = fn (string $name, string $type, array $extra = []) => ['name' => $name, 'type' => $type, 'translatable' => false] + $extra;
$repeater = fn (string $name, array $fields, array $extra = []) => ['name' => $name, 'type' => 'repeater', 'translatable' => false, 'fields' => $fields] + $extra;

$heading = [$t('kicker'), $t('title'), $t('text', 'textarea')];
$cta = [$t('title'), $t('text', 'textarea'), $t('btn_label'), $t('btn2_label'), $raw('btn2_link', 'link')];
$splitBlock = [
    $t('kicker'), $t('title', 'textarea'), $t('text', 'textarea'),
    $repeater('checks', [$t('text')]),
    $raw('image_main', 'image'), $raw('image_small', 'image'),
    $t('stamp_title'), $t('stamp_text'),
    $t('btn_label'), $t('btn2_label'), $raw('btn2_link', 'link'),
];
$iconCards = $repeater('items', [$raw('icon', 'icon'), $t('title'), $t('text', 'textarea')]);
$bookingForm = [
    $t('kicker'), $t('title', 'textarea'), $t('lead', 'textarea'),
    $repeater('steps', [$t('text')]),
    $t('form_title'), $t('send_label'),
];
$pageHero = [$t('title'), $t('text', 'textarea'), $raw('image', 'image')];

return [

    'icons' => ['shield', 'leaf', 'spark', 'hand', 'users', 'wa', 'lotus', 'check', 'pin', 'clock'],

    'home' => [
        'hero' => ['fields' => [
            $t('badge'), $t('title_1'), $t('title_2'), $t('text', 'textarea'), $raw('image', 'image'),
            $t('btn_label'), $raw('btn_link', 'link'), $t('btn2_label'), $raw('btn2_link', 'link'),
        ]],
        'features' => ['fields' => [$iconCards]],
        'about' => ['fields' => $splitBlock],
        'ritual' => ['fields' => [...$heading, $repeater('steps', [$t('title'), $t('text', 'textarea')])]],
        'services' => ['fields' => $heading, 'hint' => 'sections.hint.services_from_catalog'],
        'care' => ['fields' => [$t('title'), $t('more_label')], 'hint' => 'sections.hint.care_from_categories'],
        'bride' => ['fields' => [
            $t('badge'), $t('title'), $t('text', 'textarea'), $raw('image', 'image'),
            $repeater('checks', [$t('text')]), $t('btn_label'), $t('btn2_label'),
        ]],
        'gallery' => ['fields' => [$t('kicker'), $t('title')], 'hint' => 'sections.hint.gallery'],
        'booking' => ['fields' => $bookingForm],
        'contact' => ['fields' => [$t('kicker'), $t('title'), $t('text'), $t('link_label')]],
    ],

    'about' => [
        'hero' => ['fields' => $pageHero],
        'story' => ['fields' => $splitBlock],
        'values' => ['fields' => [...$heading, $iconCards]],
        'experience' => ['fields' => [
            $t('kicker'), $t('title'),
            $repeater('steps', [$raw('image', 'image'), $t('title'), $t('text', 'textarea'), $t('link_label'), $raw('link', 'link')]),
        ]],
        'gallery' => ['fields' => [$t('kicker'), $t('title')], 'hint' => 'sections.hint.gallery'],
        'cta' => ['fields' => $cta],
    ],

    'services' => [
        'hero' => ['fields' => $pageHero],
        'packages' => ['fields' => $heading, 'hint' => 'sections.hint.services_from_catalog'],
        'categories' => ['fields' => [], 'hint' => 'sections.hint.categories_from_catalog'],
        'ritual' => ['fields' => [...$heading, $repeater('steps', [$t('title'), $t('text', 'textarea')])]],
        'faq' => ['fields' => [$t('kicker'), $t('title')], 'hint' => 'sections.hint.faq'],
        'cta' => ['fields' => $cta],
    ],

    'bride' => [
        'hero' => ['fields' => [...$pageHero, $t('btn_label'), $t('btn2_label')]],
        'intro' => ['fields' => $splitBlock],
        'included' => ['fields' => [...$heading, $t('label'), $iconCards]],
        'addons' => ['fields' => [$t('label'), $iconCards]],
        'form' => ['fields' => $bookingForm],
        'gallery' => ['fields' => [$t('kicker'), $t('title')], 'hint' => 'sections.hint.gallery'],
    ],

    'contact' => [
        'hero' => ['fields' => $pageHero],
        'channels' => ['fields' => [], 'hint' => 'sections.hint.channels_from_settings'],
        'map' => ['fields' => [$t('title')], 'hint' => 'sections.hint.map_from_settings'],
        'booking' => ['fields' => $bookingForm],
    ],
];
