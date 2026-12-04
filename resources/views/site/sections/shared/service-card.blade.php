<article class="s-card reveal" style="--d:{{ number_format(($i % 3) / 10, 1) }}s">
  <div class="s-img">@if ($service->badge)<span class="badge">{{ $service->badge }}</span>@endif<x-img :src="$service->image" alt="" sizes="(max-width:760px) 100vw, (max-width:1024px) 50vw, 380px" :w="960" /></div>
  <div class="s-body">
    <h3>{{ $service->name }}</h3>
    @if ($tags = $service->tagList())<div class="tags">@foreach ($tags as $tag)<span>{{ $tag }}</span>@endforeach</div>@endif
    <p>{{ $service->short }}</p>
    @if (($detailed ?? false) && ($inc = $service->includeList()))
    <ul class="inc">@foreach ($inc as $line)<li><svg><use href="#check"/></svg>{{ $line }}</li>@endforeach</ul>
    @endif
    <a class="btn btn-primary" href="{{ \App\Support\WhatsApp::serviceUrl($service->name) }}" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>{{ __('site.card.book') }}</a>
  </div>
</article>
