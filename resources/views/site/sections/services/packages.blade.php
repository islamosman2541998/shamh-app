@foreach ($site->categories()->where('display', 'cards') as $cat)
<section class="sec cat-sec" id="{{ $cat->slug }}">
  <div class="wrap">
    @if ($loop->first)
      @include('site.sections.shared.heading')
    @else
      <div class="sec-head reveal"><h2>{{ $cat->name }}</h2>@if ($cat->subtitle)<p>{{ $cat->subtitle }}</p>@endif</div>
    @endif
    <div class="s-grid">
      @foreach ($cat->services as $i => $service)
        @include('site.sections.shared.service-card', ['service' => $service, 'i' => $i, 'detailed' => true])
      @endforeach
    </div>
  </div>
</section>
@endforeach
