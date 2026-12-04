<section class="sec cta-sec">
  <div class="wrap">
    <div class="cta-box reveal">
      <div><h2>{{ $section->get('title') }}</h2><p>{{ $section->get('text') }}</p></div>
      <div class="btn-row">
        <a class="btn btn-light" href="{{ \App\Support\WhatsApp::generalUrl() }}" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>{{ $section->get('btn_label') }}</a>
        @if ($section->get('btn2_label'))<a class="btn btn-ghost" href="{{ site_link($section->get('btn2_link')) }}">{{ $section->get('btn2_label') }}</a>@endif
      </div>
    </div>
  </div>
</section>
