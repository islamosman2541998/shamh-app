@php($seo = \App\Support\Seo::for($page ?? null, $pageTitle ?? null))
<title>{{ $seo['title'] }}</title>
@if ($seo['description'])
<meta name="description" content="{{ $seo['description'] }}">
@endif
@if ($seo['noindex'])
<meta name="robots" content="noindex,follow">
@endif
<link rel="canonical" href="{{ $seo['canonical'] }}">
@foreach ($seo['alternates'] as $lang => $href)
<link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
@endforeach
@isset($seo['alternates']['ar'])
<link rel="alternate" hreflang="x-default" href="{{ $seo['alternates']['ar'] }}">
@endisset
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ t_field(settings('general.site_name')) }}">
<meta property="og:title" content="{{ $seo['title'] }}">
@if ($seo['description'])
<meta property="og:description" content="{{ $seo['description'] }}">
@endif
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:locale" content="{{ $seo['locale'] }}">
@if ($seo['og_image'])
<meta property="og:image" content="{{ $seo['og_image'] }}">
@if ($seo['og_size'])
<meta property="og:image:width" content="{{ $seo['og_size'][0] }}">
<meta property="og:image:height" content="{{ $seo['og_size'][1] }}">
@endif
@endif
<meta name="twitter:card" content="summary_large_image">
@if (settings('seo.google_verification'))
<meta name="google-site-verification" content="{{ settings('seo.google_verification') }}">
@endif
@if (settings('seo.bing_verification'))
<meta name="msvalidate.01" content="{{ settings('seo.bing_verification') }}">
@endif
<script type="application/ld+json">{!! json_encode(\App\Support\Seo::jsonLd(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@include('site.partials.analytics')
