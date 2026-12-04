@foreach ($site->categories()->where('display', 'list')->values() as $n => $cat)
<section class="sec cat-sec tight" id="{{ $cat->slug }}">
  <div class="wrap">
    <div class="cat {{ $n % 2 ? 'flip' : '' }}">
      <div class="cat-img reveal {{ $n % 2 ? 'left' : 'right' }}"><x-img :src="$cat->image" alt="" sizes="(max-width:760px) 100vw, 440px" :w="960" /><h3>@if ($cat->subtitle)<small>{{ $cat->subtitle }}</small>@endif{{ $cat->name }}</h3></div>
      <div class="cat-list reveal {{ $n % 2 ? 'right' : 'left' }}">
        @foreach ($cat->services as $service)
        <div class="item"><div><h4>{{ $service->name }}</h4>@if ($service->short)<p>{{ $service->short }}</p>@endif</div><a class="btn btn-outline btn-sm" href="{{ \App\Support\WhatsApp::serviceUrl($service->name) }}" target="_blank" rel="noopener" aria-label="{{ __('site.card.book_named', ['name' => $service->name]) }}"><svg><use href="#wa"/></svg><span>{{ __('site.card.book_short') }}</span></a></div>
        @endforeach
      </div>
    </div>
  </div>
</section>
@endforeach
