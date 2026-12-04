@php($cats = $site->careCategories())
<section class="sec services" style="padding-top:0">
  <div class="wrap">
    @if ($cats->isNotEmpty())
    <div class="care" style="margin-top:0">
      <h3 class="sub reveal">{{ $section->get('title') }}</h3>
      <div class="c-grid">
        @foreach ($cats as $i => $cat)
        <article class="c-card reveal" style="--d:{{ number_format($i * 0.12, 2) }}s">
          <x-img :src="$cat->image" alt="" sizes="(max-width:760px) 100vw, 380px" :w="960" />
          <div class="c-body"><h4>{{ $cat->name }}</h4><ul>@foreach ($cat->services as $svc)<li>{{ $svc->name }}</li>@endforeach</ul><a class="btn btn-light" href="{{ \App\Support\WhatsApp::serviceUrl($cat->name) }}" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>{{ __('site.card.book') }}</a></div>
        </article>
        @endforeach
      </div>
    </div>
    @endif
    @if ($section->get('more_label'))<div class="more reveal"><a class="btn btn-outline" href="{{ lroute('site.services') }}">{{ $section->get('more_label') }}</a></div>@endif
  </div>
</section>
