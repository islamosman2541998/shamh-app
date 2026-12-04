@php($wa = settings('contact.whatsapp'))
<section class="sec contact" id="contact">
  <div class="wrap">
    <div class="sec-head reveal">
      <span class="kicker"><svg><use href="#lotus"/></svg>{{ $section->get('kicker') }}</span>
      <h2>{{ $section->get('title') }}</h2>
      @if ($section->get('text'))<p>{{ $section->get('text') }} <a class="link" href="{{ lroute('site.contact') }}">{{ $section->get('link_label') }}</a>.</p>@endif
    </div>
    @include('site.sections.shared.contact-cards', ['four' => false])
  </div>
</section>
