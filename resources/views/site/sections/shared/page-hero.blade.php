@push('head')
@php($heroImg = $section->get('image'))
@if ($heroImg)
<link rel="preload" as="image" href="{{ \App\Support\ImageStore::url($heroImg, 1600) }}" @if ($ss = \App\Support\ImageStore::srcset($heroImg)) imagesrcset="{{ $ss }}" imagesizes="100vw" @endif fetchpriority="high">
@endif
@endpush
<section class="page-hero">
  <div class="hero-bg"><x-img :src="$section->get('image')" alt="" sizes="100vw" :w="1600" eager /></div>
  <div class="wrap">
    <nav class="crumbs in" aria-label="{{ __('site.nav.breadcrumb') }}"><a href="{{ lroute('site.home') }}">{{ __('site.nav.home') }}</a><i class="sep"></i><b>{{ $page->title }}</b></nav>
    <h1 class="in">{{ $section->get('title') }}</h1>
    <p class="in">{{ $section->get('text') }}</p>
    {{ $slot ?? '' }}
    @isset($ctas){!! $ctas !!}@endisset
  </div>
</section>
