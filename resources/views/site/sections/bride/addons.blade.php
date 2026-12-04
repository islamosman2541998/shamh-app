{{-- Rendered inside the "included" section so both groups share one band. --}}
@if (! $page->visibleSections()->contains('key', 'included'))
<section class="sec sand cat-sec" id="package">
  <div class="wrap">
    @if ($section->get('label'))<h3 class="pk-label reveal">{{ $section->get('label') }}</h3>@endif
    <div class="pk-grid">
      @foreach ($section->items('items') as $i => $item)
        @include('site.sections.shared.icon-card', ['item' => $item, 'i' => $i, 'variant' => 'add'])
      @endforeach
    </div>
  </div>
</section>
@endif
