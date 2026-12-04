@props(['title' => null])
{{-- Shared frame of the sign-in pages: brand image side + form side (stacks on mobile). --}}
@php
    $locale = app()->getLocale();
    $primary = preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) settings('login.primary')) ? settings('login.primary') : '#7B6B57';
    $image = \App\Support\ImageStore::url(settings('login.image') ?: \Database\Seeders\ContentSeeder::img(\Database\Seeders\ContentSeeder::IMG['dome'], 1600), 1600);
    $logo = \App\Support\ImageStore::url(settings('login.logo') ?: 'images/brand/logo-dark.png', 480);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>{{ $title ?? __('admin.auth.sign_in') }} | {{ t_field(settings('general.site_name')) }}</title>
@vite('resources/css/admin.css')
<style>:root{--brand:{{ $primary }}}</style>
</head>
<body class="min-h-dvh">
<div class="min-h-dvh grid lg:grid-cols-[1.05fr_1fr]">
  <aside class="relative hidden lg:block overflow-hidden">
    <img src="{{ $image }}" alt="" class="absolute inset-0 size-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-t from-[#261E17]/85 via-[#261E17]/30 to-transparent"></div>
    <div class="absolute bottom-0 inset-x-0 p-12 text-white">
      <img src="{{ \App\Support\ImageStore::url(settings('design.logo_light', 'images/brand/logo-light.png'), 480) }}" alt="" class="h-14 w-auto mb-6">
      <p class="text-lg/8 max-w-md text-white/85">{{ t_field(settings('general.tagline')) }}</p>
    </div>
  </aside>
  <main class="flex flex-col px-5 py-8 sm:px-10">
    <div class="flex items-center justify-between">
      <img src="{{ $logo }}" alt="{{ t_field(settings('general.site_name')) }}" class="h-11 w-auto">
      @if (settings('login.lang_switch', true))
        <a href="{{ route('admin.language', $locale === 'ar' ? 'en' : 'ar') }}" class="btn btn-outline btn-sm" lang="{{ $locale === 'ar' ? 'en' : 'ar' }}">{{ $locale === 'ar' ? 'English' : 'العربية' }}</a>
      @endif
    </div>
    <div class="flex-1 grid place-items-center py-10">
      <div class="w-full max-w-[400px]">
        {{ $slot }}
      </div>
    </div>
    <p class="text-center text-xs text-muted">{{ str_replace(':year', now()->year, t_field(settings('design.copyright'))) }}</p>
  </main>
</div>
<script>
document.querySelectorAll('[data-toggle-password]').forEach(function (b) {
  b.addEventListener('click', function () {
    var i = document.getElementById(b.dataset.togglePassword), show = i.type === 'password';
    i.type = show ? 'text' : 'password';
    b.setAttribute('aria-label', show ? b.dataset.hide : b.dataset.show);
    b.setAttribute('aria-pressed', show);
  });
});
</script>
</body>
</html>
