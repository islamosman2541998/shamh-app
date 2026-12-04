@php($faqs = $site->faqs('services'))
@if ($faqs->isNotEmpty())
<section class="sec cat-sec" id="faq">
  <div class="wrap">
    @include('site.sections.shared.heading', ['withText' => false])
    <div class="faq">
      @foreach ($faqs as $i => $faq)
      <details class="reveal" style="--d:{{ number_format($i * 0.05, 2) }}s"><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
      @endforeach
    </div>
  </div>
</section>
@endif
