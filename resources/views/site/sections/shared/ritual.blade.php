<section class="sec ritual @isset($extraClass){{ $extraClass }}@endisset" id="ritual">
  <div class="wrap">
    @include('site.sections.shared.heading')
    <div class="steps">
      @foreach ($section->items('steps') as $i => $step)
      <div class="step reveal" style="--d:{{ number_format($i * 0.12, 2) }}s"><div class="num">{{ app()->getLocale() === 'ar' ? strtr((string) ($i + 1), ['0'=>'٠','1'=>'١','2'=>'٢','3'=>'٣','4'=>'٤','5'=>'٥','6'=>'٦','7'=>'٧','8'=>'٨','9'=>'٩']) : $i + 1 }}</div><div class="card"><h3>{{ $step['title'] ?? '' }}</h3><p>{{ $step['text'] ?? '' }}</p></div></div>
      @endforeach
    </div>
  </div>
</section>
