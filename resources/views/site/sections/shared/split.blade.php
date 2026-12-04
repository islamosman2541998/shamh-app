{{-- Collage + text block (home about, about story, bride intro).
     $primaryHref / $primaryWa: where the main button goes and whether it shows the WhatsApp icon. --}}
<section class="sec about" @isset($anchor) id="{{ $anchor }}" @endisset>
  <div class="wrap">
    <div class="collage reveal right">
      <div class="a"><x-img :src="$section->get('image_main')" alt="" sizes="(max-width:760px) 72vw, 430px" :w="1100" /></div>
      <div class="b"><x-img :src="$section->get('image_small')" alt="" sizes="(max-width:760px) 50vw, 300px" :w="700" /></div>
      <div class="stamp"><div><svg width="34" height="18" style="color:#EADBC6"><use href="#lotus"/></svg><b>{{ $section->get('stamp_title') }}</b>{{ $section->get('stamp_text') }}</div></div>
    </div>
    <div class="reveal left">
      <span class="kicker">{{ $section->get('kicker') }}</span>
      <h2>{!! nl2br(e($section->get('title'))) !!}</h2>
      @foreach (preg_split("/\n\s*\n/", (string) $section->get('text')) as $para)
        <p @if (! $loop->first) style="margin-top:14px" @endif>{{ $para }}</p>
      @endforeach
      @if ($checks = $section->items('checks'))
      <ul class="checks">
        @foreach ($checks as $row)<li><svg><use href="#check"/></svg>{{ $row['text'] }}</li>@endforeach
      </ul>
      @endif
      <div class="btn-row">
        @if ($section->get('btn_label'))
        <a class="btn btn-primary" href="{{ $primaryHref }}" @if ($primaryWa ?? false) target="_blank" rel="noopener" @endif>@if ($primaryWa ?? false)<svg><use href="#wa"/></svg>@endif{{ $section->get('btn_label') }}</a>
        @endif
        @if ($section->get('btn2_label') && $section->get('btn2_link'))
        <a class="btn btn-outline" href="{{ site_link($section->get('btn2_link')) }}"><svg><use href="#wa"/></svg>{{ $section->get('btn2_label') }}</a>
        @endif
      </div>
    </div>
  </div>
</section>
