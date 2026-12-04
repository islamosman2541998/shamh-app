<section class="bride" id="bride">
  <div class="bride-bg"><x-img :src="$section->get('image')" alt="" sizes="100vw" :w="1600" /></div>
  <div class="wrap">
    <div class="bride-box reveal right">
      <span class="pill"><i class="dot"></i>{{ $section->get('badge') }}</span>
      <h2>{{ $section->get('title') }}</h2>
      <p>{{ $section->get('text') }}</p>
      @if ($checks = $section->items('checks'))
      <ul>@foreach ($checks as $row)<li><svg><use href="#check"/></svg>{{ $row['text'] }}</li>@endforeach</ul>
      @endif
      <div class="btn-row">
        @if ($section->get('btn_label'))<a class="btn btn-light" href="{{ \App\Support\WhatsApp::serviceUrl($section->get('title')) }}" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>{{ $section->get('btn_label') }}</a>@endif
        @if ($section->get('btn2_label'))<a class="btn btn-ghost" href="{{ lroute('site.bride') }}">{{ $section->get('btn2_label') }}</a>@endif
      </div>
    </div>
  </div>
</section>
