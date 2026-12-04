@php($addons = $page->visibleSections()->firstWhere('key', 'addons'))
<section class="sec sand cat-sec" id="package">
  <div class="wrap">
    @include('site.sections.shared.heading')
    @if ($section->get('label'))<h3 class="pk-label reveal">{{ $section->get('label') }}</h3>@endif
    <div class="pk-grid">
      @foreach ($section->items('items') as $i => $item)
        @include('site.sections.shared.icon-card', ['item' => $item, 'i' => $i])
      @endforeach
    </div>
    @if ($addons)
      @if ($addons->get('label'))<h3 class="pk-label reveal">{{ $addons->get('label') }}</h3>@endif
      <div class="pk-grid">
        @foreach ($addons->items('items') as $i => $item)
          @include('site.sections.shared.icon-card', ['item' => $item, 'i' => $i, 'variant' => 'add'])
        @endforeach
      </div>
    @endif
  </div>
</section>
