@php($nums = ['١','٢','٣','٤','٥','٦','٧','٨'])
<section class="sec">
  <div class="wrap">
    @include('site.sections.shared.heading', ['withText' => false])
    <div class="zz">
      @foreach ($section->items('steps') as $i => $step)
      <div class="zz-row">
        <div class="zz-img reveal {{ $i % 2 ? 'left' : 'right' }}"><x-img :src="$step['image'] ?? null" alt="" sizes="(max-width:760px) 100vw, 540px" :w="1100" /></div>
        <div class="zz-text reveal {{ $i % 2 ? 'right' : 'left' }}">
          <div class="zz-n">{{ app()->getLocale() === 'ar' ? ($nums[$i] ?? $i + 1) : $i + 1 }}</div>
          <h3>{{ $step['title'] ?? '' }}</h3>
          <p>{{ $step['text'] ?? '' }}</p>
          @if (! empty($step['link_label']) && ! empty($step['link']))<a class="link" href="{{ site_link($step['link']) }}">{{ $step['link_label'] }}</a>@endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
