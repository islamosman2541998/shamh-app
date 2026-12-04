@php
    $alternates = \App\Support\Locale::alternates();
    $other = app()->getLocale() === 'ar' ? 'en' : 'ar';
    $logoLight = \App\Support\ImageStore::url(settings('design.logo_light', 'images/brand/logo-light.png'), 480);
    $logoDark = \App\Support\ImageStore::url(settings('design.logo_dark', 'images/brand/logo-dark.png'), 480);
@endphp
<header class="nav" id="nav">
  <div class="wrap">
    <a class="logo" href="{{ lroute('site.home') }}" aria-label="{{ t_field(settings('general.site_name')) }}"><img class="light" src="{{ $logoLight }}" alt="" width="128" height="56"><img class="dark" src="{{ $logoDark }}" alt="" width="128" height="56"></a>
    <ul>
      @foreach ($headerMenu as $item)
      <li><a href="{{ $item->url() }}" @if ($item->isCurrent()) class="on" aria-current="page" @endif>{{ $item->label }}</a></li>
      @endforeach
    </ul>
    <div class="tools">
      @isset($alternates[$other])
      <a class="lang" href="{{ $alternates[$other] }}" hreflang="{{ $other }}" lang="{{ $other }}" aria-label="{{ __('site.nav.switch_lang_label') }}">{{ __('site.nav.switch_lang_short') }}</a>
      @endisset
      <a class="btn btn-light" href="{{ $navCta ?? lroute('site.contact').'#booking' }}"><svg><use href="#wa"/></svg>{{ __('site.nav.book_now') }}</a>
      <button class="burger" id="burger" aria-label="{{ __('site.nav.open_menu') }}" data-open="{{ __('site.nav.open_menu') }}" data-close="{{ __('site.nav.close_menu') }}" aria-expanded="false" aria-controls="mnav"><i></i><i></i><i></i></button>
    </div>
  </div>
  <nav class="mnav" id="mnav" aria-label="{{ __('site.nav.menu') }}">
    <ul>
      @foreach ($headerMenu as $item)
      <li><a href="{{ $item->url() }}" @if ($item->isCurrent()) aria-current="page" @endif>{{ $item->label }}</a></li>
      @endforeach
    </ul>
    @isset($alternates[$other])
    <a class="lang" href="{{ $alternates[$other] }}" hreflang="{{ $other }}" lang="{{ $other }}">{{ __('site.nav.switch_lang') }}</a>
    @endisset
    <a class="btn btn-primary" href="{{ \App\Support\WhatsApp::generalUrl() }}" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>{{ __('site.nav.book_wa') }}</a>
  </nav>
</header>
<div class="mnav-bg" id="mnavBg"></div>
