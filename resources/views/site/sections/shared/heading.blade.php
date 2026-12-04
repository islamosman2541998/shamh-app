{{-- Centered section heading: kicker (with lotus), title, optional text --}}
<div class="sec-head reveal">
  @if ($section->get('kicker'))<span class="kicker"><svg><use href="#lotus"/></svg>{{ $section->get('kicker') }}</span>@endif
  <h2>{!! nl2br(e($section->get('title'))) !!}</h2>
  @if (($withText ?? true) && $section->get('text'))<p>{{ $section->get('text') }}</p>@endif
</div>
