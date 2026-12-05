@php
    $guests = $site->options('guests');
    $extras = $site->options('bride_extras');
@endphp
<section class="sec booking cat-sec" id="bride-form">
  <div class="wrap">
    <div class="reveal right">
      <span class="kicker">{{ $section->get('kicker') }}</span>
      <h2>{!! nl2br(e($section->get('title'))) !!}</h2>
      <p class="lead">{{ $section->get('lead') }}</p>
      <ol class="b-steps">
        @foreach ($section->items('steps') as $i => $row)<li><span class="n">{{ app()->getLocale() === 'ar' ? ['١','٢','٣','٤','٥','٦'][$i] ?? $i + 1 : $i + 1 }}</span>{{ $row['text'] ?? '' }}</li>@endforeach
      </ol>
    </div>
    <form class="composer reveal left" id="brideForm" method="post" novalidate data-booking data-type="bride"
          action="{{ route('site.booking.store') }}"
          data-hello="{{ __('site.booking.bride_hello') }}" data-date="{{ __('site.booking.wedding_line') }}" data-guests="{{ __('site.booking.guests_line') }}"
          data-extras="{{ __('site.booking.extras_line') }}" data-and="{{ __('site.booking.and') }}" data-open-wa="{{ __('site.booking.open_wa') }}"
          data-fix-errors="{{ __('site.booking.fix_errors') }}" data-failed="{{ __('site.booking.failed') }}">
      <h3>{{ $section->get('form_title') }}</h3>
      <input type="hidden" name="type" value="bride">
      <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
      <input type="hidden" name="source_page" value="{{ $page->key }}">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="fields">
        <div><label class="lbl" for="w-name">{{ __('site.booking.name') }}</label><input class="field" id="w-name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="{{ __('site.booking.name_ph') }}" required maxlength="80"><span class="err" data-err-for="name">{{ $errors->first('name') }}</span></div>
        <div><label class="lbl" for="w-phone">{{ __('site.booking.phone') }}</label><input class="field" id="w-phone" name="phone" value="{{ old('phone') }}" type="tel" inputmode="tel" autocomplete="tel" dir="ltr" placeholder="{{ __('site.booking.phone_ph') }}" required><span class="err" data-err-for="phone">{{ $errors->first('phone') }}</span></div>
      </div>
      <label class="lbl" for="w-date">{{ __('site.booking.wedding_date') }}</label>
      <input class="field" id="w-date" name="wedding_date" type="date" min="{{ now()->toDateString() }}">
      <span class="err" data-err-for="wedding_date">{{ $errors->first('wedding_date') }}</span>
      <div class="lbl">{{ __('site.booking.guests') }}</div>
      <div class="chips" data-group="guests" data-name="guests">
        @foreach ($guests as $g)<button type="button" class="chip" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $g }}</button>@endforeach
      </div>
      @if ($extras)
      <div class="lbl">{{ __('site.booking.extras') }}</div>
      <div class="chips" data-group="extras" data-name="extras[]" data-multi>
        @foreach ($extras as $x)<button type="button" class="chip" aria-pressed="false">{{ $x }}</button>@endforeach
      </div>
      @endif
      <label class="lbl" for="w-notes">{{ __('site.booking.notes') }}</label>
      <textarea class="field" id="w-notes" name="notes" maxlength="1000" placeholder="{{ __('site.booking.notes_ph') }}"></textarea>
      <span class="err" data-err-for="notes"></span>
      @include('site.partials.captcha')
      <div class="msg" aria-live="polite"></div>
      <button type="submit" class="btn btn-primary send"><svg><use href="#wa"/></svg>{{ $section->get('send_label') }}</button>
      <div class="form-note @if (session('booking_ok')) ok @endif" role="status">@if (session('booking_ok')){{ session('booking_ok') }} <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener">{{ __('site.booking.open_wa') }}</a>@endif</div>
    </form>
  </div>
</section>
