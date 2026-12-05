<section class="features">
  <div class="wrap f-grid">
    @foreach ($section->items('items') as $i => $item)
      @include('site.sections.shared.icon-card', ['item' => $item, 'i' => $i, 'level' => 'h2'])
    @endforeach
  </div>
</section>
