@php($locale = app()->getLocale())
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ \App\Support\Locale::dir() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ __('site.maintenance.title') }} | {{ t_field(settings('general.site_name')) }}</title>
@include('site.partials.theme-vars')
<style>
  body{margin:0;min-height:100vh;display:grid;place-items:center;background:var(--cream);color:var(--ink);font-family:var(--font),system-ui,sans-serif;text-align:center;padding:24px}
  img{height:64px;width:auto;margin-bottom:28px}
  h1{font-size:28px;margin:0 0 12px;color:var(--deep)}
  p{max-width:460px;margin:0 auto 28px;line-height:1.9;color:#7D7063}
  a{display:inline-block;background:var(--taupe);color:#fff;text-decoration:none;padding:14px 26px;border-radius:999px;font-weight:700}
</style>
</head>
<body>
  <main>
    <img src="{{ \App\Support\ImageStore::url(settings('design.logo_dark', 'images/brand/logo-dark.png'), 480) }}" alt="{{ t_field(settings('general.site_name')) }}">
    <h1>{{ __('site.maintenance.title') }}</h1>
    <p>{{ $message }}</p>
    <a href="{{ \App\Support\WhatsApp::generalUrl() }}" rel="noopener">{{ __('site.nav.book_wa') }}</a>
  </main>
</body>
</html>
