@push('head')
@php($heroImg = $section->get('image'))
@if ($heroImg)
<link rel="preload" as="image" href="{{ \App\Support\ImageStore::url($heroImg, 1600) }}" @if ($ss = \App\Support\ImageStore::srcset($heroImg)) imagesrcset="{{ $ss }}" imagesizes="100vw" @endif fetchpriority="high">
@endif
@endpush
<section class="hero">
  <div class="hero-bg"><x-img :src="$section->get('image')" alt="" sizes="100vw" :w="1600" eager /></div>
  <div class="wrap">
    <div class="hero-text">
      <span class="pill in"><i class="dot"></i>{{ $section->get('badge') }}</span>
      <h1 class="in">{{ $section->get('title_1') }}<span>{{ $section->get('title_2') }}</span></h1>
      <p class="in">{{ $section->get('text') }}</p>
      <div class="ctas in">
        @if ($section->get('btn_label'))<a class="btn btn-light" href="{{ site_link($section->get('btn_link')) }}"><svg><use href="#wa"/></svg>{{ $section->get('btn_label') }}</a>@endif
        @if ($section->get('btn2_label'))<a class="btn btn-ghost" href="{{ site_link($section->get('btn2_link')) }}">{{ $section->get('btn2_label') }}</a>@endif
      </div>
    </div>
  </div>
  @if (settings('design.hero_info', true))
  <div class="hero-info">
    <div class="wrap">
      <div class="bar">
        <div class="it"><svg><use href="#pin"/></svg><span><small>{{ __('site.info.location') }}</small>{{ t_field(settings('contact.address')) }}</span></div>
        @if (settings('contact.whatsapp'))<div class="it"><svg><use href="#wa"/></svg><span><small>{{ __('site.info.whatsapp') }}</small><bdi dir="ltr">{{ \App\Support\Phone::display(settings('contact.whatsapp')) }}</bdi></span></div>@endif
        @if (settings('contact.snapchat'))<div class="it"><svg><use href="#snap"/></svg><span><small>{{ __('site.info.snapchat') }}</small>{{ settings('contact.snapchat') }}</span></div>@endif
      </div>
    </div>
  </div>
  @endif
  <div class="scroll-cue" aria-hidden="true"></div>
</section>
