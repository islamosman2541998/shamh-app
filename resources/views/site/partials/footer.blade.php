@php
    $snap = settings('contact.snapchat');
    $wa = settings('contact.whatsapp');
@endphp
<footer class="footer">
  <div class="wrap">
    <div class="top">
      <div>
        <img class="logo" src="{{ \App\Support\ImageStore::url(settings('design.logo_light', 'images/brand/logo-light.png'), 480) }}" alt="{{ t_field(settings('general.site_name')) }}" width="160" height="70" loading="lazy">
        <p>{{ t_field(settings('general.footer_text')) }}</p>
        <div class="socials">
          @if ($wa)<a href="{{ \App\Support\WhatsApp::url() }}" target="_blank" rel="noopener" aria-label="{{ __('site.footer.whatsapp') }}"><svg><use href="#wa"/></svg></a>@endif
          @if ($snap)<a href="https://www.snapchat.com/add/{{ $snap }}" target="_blank" rel="noopener" aria-label="{{ __('site.footer.snapchat') }}"><svg><use href="#snap"/></svg></a>@endif
          @if (settings('contact.phone'))<a href="tel:{{ settings('contact.phone') }}" aria-label="{{ __('site.footer.call') }}"><svg><use href="#phone"/></svg></a>@endif
        </div>
      </div>
      <div><h2 class="fh">{{ __('site.footer.pages') }}</h2><ul>
        @foreach ($footerMenu as $item)<li><a href="{{ $item->url() }}">{{ $item->label }}</a></li>@endforeach
      </ul></div>
      <div><h2 class="fh">{{ __('site.footer.contact') }}</h2><ul>
        @if ($wa)<li><a href="{{ \App\Support\WhatsApp::url() }}" target="_blank" rel="noopener"><bdi dir="ltr">{{ \App\Support\Phone::display($wa) }}</bdi></a></li>@endif
        @if ($snap)<li><a href="https://www.snapchat.com/add/{{ $snap }}" target="_blank" rel="noopener">{{ $snap }}</a></li>@endif
        <li><a href="{{ lroute('site.contact') }}#map">{{ t_field(settings('contact.address')) }}</a></li>
      </ul></div>
    </div>
    <div class="bot"><span>{{ str_replace(':year', now()->year, t_field(settings('design.copyright'))) }}</span><span>{{ t_field(settings('general.tagline')) }}</span></div>
  </div>
</footer>
