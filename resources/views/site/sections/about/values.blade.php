<section class="sec sand">
  <div class="wrap">
    @include('site.sections.shared.heading')
    <div class="v-grid">
      @foreach ($section->items('items') as $i => $item)
        @include('site.sections.shared.icon-card', ['item' => $item, 'i' => $i])
      @endforeach
    </div>
  </div>
</section>
