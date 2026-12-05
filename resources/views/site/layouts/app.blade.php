@php
    $locale = app()->getLocale();
    $fontKey = array_key_exists(settings('design.font'), ['tajawal' => 1, 'cairo' => 1, 'almarai' => 1, 'ibm-plex-sans-arabic' => 1]) ? settings('design.font') : 'tajawal';
    $htmlClass = trim((settings('design.animations', true) ? '' : 'no-motion').' '.(settings('design.hero_motion', true) ? '' : 'no-hero-motion'));
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ \App\Support\Locale::dir() }}" @if ($htmlClass) class="{{ $htmlClass }}" @endif>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@include('site.partials.seo')
@if (settings('design.favicon'))
<link rel="icon" href="{{ \App\Support\ImageStore::url(settings('design.favicon'), 480) }}">
@endif
@vite(['resources/css/fonts/'.$fontKey.'.css', 'resources/css/site.css'])
@include('site.partials.theme-vars')
@stack('head')
</head>
<body>
@if (($pageKey ?? null) === 'home' && settings('design.preloader', true))
@include('site.partials.preloader')
@endif

@include('site.partials.sprite')
@include('site.partials.nav')

<main id="top">
@yield('content')
</main>

@include('site.partials.footer')
@if (settings('design.wa_fab', true))
<a class="fab" href="{{ \App\Support\WhatsApp::generalUrl() }}" target="_blank" rel="noopener" aria-label="{{ __('site.nav.book_wa') }}"><svg><use href="#wa"/></svg></a>
@endif

@vite('resources/js/site.js')
@stack('scripts')
</body>
</html>
