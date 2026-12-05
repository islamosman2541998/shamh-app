{{-- General booking: saves the request, then opens WhatsApp (site.js). --}}
@php
    $services = $site->bookingServices();
    $days = $site->options('days');
    $times = $site->options('times');
@endphp
<section class="sec booking" id="booking">
  <div class="wrap">
    <div class="reveal right">
      <span class="kicker">{{ $section->get('kicker') }}</span>
      <h2>{!! nl2br(e($section->get('title'))) !!}</h2>
      <p class="lead">{{ $section->get('lead') }}</p>
      <ol class="b-steps">
        @foreach ($section->items('steps') as $i => $row)<li><span class="n">{{ app()->getLocale() === 'ar' ? ['١','٢','٣','٤','٥','٦'][$i] ?? $i + 1 : $i + 1 }}</span>{{ $row['text'] ?? '' }}</li>@endforeach
      </ol>
    </div>
    <form class="composer reveal left" id="composer" method="post" novalidate data-booking data-type="general"
          action="{{ route('site.booking.store') }}"
          data-hello="{{ __('site.booking.hello') }}" data-appointment="{{ __('site.booking.appointment') }}" data-day="{{ __('site.booking.on_day') }}"
          data-and="{{ __('site.booking.and') }}" data-open-wa="{{ __('site.booking.open_wa') }}" data-fix-errors="{{ __('site.booking.fix_errors') }}" data-failed="{{ __('site.booking.failed') }}">
      <h3>{{ $section->get('form_title') }}</h3>
      <input type="hidden" name="type" value="general">
      <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
      <input type="hidden" name="source_page" value="{{ $page->key }}">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="fields">
        <div><label class="lbl" for="b-name">{{ __('site.booking.name') }}</label><input class="field" id="b-name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="{{ __('site.booking.name_ph') }}" required maxlength="80"><span class="err" data-err-for="name">{{ $errors->first('name') }}</span></div>
        <div><label class="lbl" for="b-phone">{{ __('site.booking.phone') }}</label><input class="field" id="b-phone" name="phone" value="{{ old('phone') }}" type="tel" inputmode="tel" autocomplete="tel" dir="ltr" placeholder="{{ __('site.booking.phone_ph') }}" required><span class="err" data-err-for="phone">{{ $errors->first('phone') }}</span></div>
      </div>
      <div class="lbl">{{ __('site.booking.service') }}</div>
      <div class="chips" data-group="services" data-name="services[]" data-multi>
        @foreach ($services as $svc)<button type="button" class="chip" data-value="{{ $svc->id }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $svc->name }}</button>@endforeach
      </div>
      <span class="err" data-err-for="services">{{ $errors->first('services') }}</span>
      <div class="lbl">{{ __('site.booking.day') }}</div>
      <div class="chips" data-group="day" data-name="day">
        @foreach ($days as $d)<button type="button" class="chip" aria-pressed="false">{{ $d }}</button>@endforeach
      </div>
      <span class="err" data-err-for="day">{{ $errors->first('day') }}</span>
      <div class="lbl">{{ __('site.booking.time') }}</div>
      <div class="chips" data-group="time" data-name="time">
        @foreach ($times as $tm)<button type="button" class="chip" aria-pressed="false">{{ $tm }}</button>@endforeach
      </div>
      <span class="err" data-err-for="time">{{ $errors->first('time') }}</span>
      <label class="lbl" for="b-notes">{{ __('site.booking.notes') }}</label>
      <textarea class="field" id="b-notes" name="notes" maxlength="1000" placeholder="{{ __('site.booking.notes_ph') }}">{{ old('notes') }}</textarea>
      <span class="err" data-err-for="notes">{{ $errors->first('notes') }}</span>
      @include('site.partials.captcha')
      <div class="msg" aria-live="polite"></div>
      <button type="submit" class="btn btn-primary send"><svg><use href="#wa"/></svg>{{ $section->get('send_label') }}</button>
      <div class="form-note @if (session('booking_ok')) ok @endif" role="status">@if (session('booking_ok')){{ session('booking_ok') }} <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener">{{ __('site.booking.open_wa') }}</a>@endif</div>
    </form>
  </div>
</section>
