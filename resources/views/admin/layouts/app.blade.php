@php
    $user = auth()->user();
    $locale = app()->getLocale();
    $setting = settings('admin.theme', 'light');
    $theme = in_array($user?->theme, ['light', 'dark', 'system'], true) ? $user->theme : (in_array($setting, ['light', 'dark', 'system'], true) ? $setting : 'light');
    $primary = preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) settings('admin.primary')) ? settings('admin.primary') : null;
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" data-theme="{{ $theme === 'dark' ? 'dark' : 'light' }}" data-theme-pref="{{ $theme }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? __('admin.nav.home') }} | {{ __('admin.brand') }}</title>
{{-- Resolve the theme before any CSS paints, so there is no light/dark flash. --}}
<script>
(function () {
  var d = document.documentElement, saved = localStorage.getItem('shamh-theme'), pref = saved || d.dataset.themePref;
  if (pref === 'system') pref = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  d.dataset.theme = pref === 'dark' ? 'dark' : 'light';
  if (localStorage.getItem('shamh-sidebar') === 'compact' || (localStorage.getItem('shamh-sidebar') === null && {{ settings('admin.sidebar_compact') ? 'true' : 'false' }})) d.classList.add('sb-compact');
})();
</script>
@vite(['resources/css/admin.css', 'resources/js/admin.js'])
@livewireStyles
@if ($primary)
<style>:root:not([data-theme=dark]){--brand:{{ $primary }}}</style>
@endif
</head>
<body class="min-h-dvh" x-data data-theme-url="{{ route('admin.theme') }}">
@include('admin.partials.icons')

<div class="min-h-dvh lg:flex">
  @include('admin.partials.sidebar')

  <div class="flex-1 min-w-0 flex flex-col">
    @include('admin.partials.topbar')
    <main id="main" class="flex-1 w-full max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-28 lg:pb-10">
      {{ $slot }}
    </main>
  </div>
</div>

@include('admin.partials.toasts')
@include('admin.partials.confirm')
@livewireScripts
</body>
</html>
