<section class="sec cat-sec" id="map" style="padding-top:0">
  <div class="wrap">
    <div class="visit">
      @if (settings('contact.map_embed'))
      <div class="map reveal right"><iframe src="{{ settings('contact.map_embed') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ __('site.contact.map_title') }}"></iframe></div>
      @endif
      <div class="visit-card reveal left">
        <h3>{{ $section->get('title') }}</h3>
        <div class="v-row"><div class="ct-ic"><svg><use href="#pin"/></svg></div><div><b>{{ __('site.contact.address') }}</b><span>{{ t_field(settings('contact.address')) }}</span></div></div>
        @if (t_field(settings('contact.hours')))<div class="v-row"><div class="ct-ic"><svg><use href="#clock"/></svg></div><div><b>{{ __('site.contact.hours') }}</b><span>{{ t_field(settings('contact.hours')) }}</span></div></div>@endif
        <div class="v-row"><div class="ct-ic"><svg><use href="#shield"/></svg></div><div><b>{{ __('site.contact.women_only') }}</b><span>{{ __('site.contact.women_only_text') }}</span></div></div>
        <div class="btn-row">
          @if (settings('contact.map_url'))<a class="btn btn-primary" href="{{ settings('contact.map_url') }}" target="_blank" rel="noopener"><svg><use href="#pin"/></svg>{{ __('site.contact.open_maps') }}</a>@endif
          <a class="btn btn-outline" href="{{ \App\Support\WhatsApp::generalUrl() }}" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>{{ __('site.contact.whatsapp') }}</a>
        </div>
      </div>
    </div>
  </div>
</section>
