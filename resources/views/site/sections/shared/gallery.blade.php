@php($images = $site->gallery($place))
@if ($images->isNotEmpty())
<section class="sec gallery">
  <div class="wrap">
    @include('site.sections.shared.heading', ['withText' => false])
    <div class="g-grid">
      @foreach ($images->take(5) as $i => $img)
      <div class="g-item reveal zoom" style="--d:{{ number_format($i / 10, 1) }}s"><x-img :src="$img->image" :alt="$img->alt" :sizes="$loop->first ? '(max-width:760px) 100vw, 580px' : '(max-width:760px) 50vw, 280px'" :w="$loop->first ? 1200 : 700" /></div>
      @endforeach
    </div>
  </div>
</section>
@endif
