@php($services = $site->homeServices())
<section class="sec services" id="services">
  <div class="wrap">
    @include('site.sections.shared.heading')
    <div class="s-grid">
      @foreach ($services as $i => $service)
        @include('site.sections.shared.service-card', ['service' => $service, 'i' => $i])
      @endforeach
    </div>
  </div>
</section>
