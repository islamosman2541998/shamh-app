@php
    $wa = settings('contact.whatsapp'); $phone = settings('contact.phone'); $snap = settings('contact.snapchat');
    $cards = array_filter([
        $wa ? ['wa', __('site.contact.whatsapp'), '<bdi dir="ltr">'.e(\App\Support\Phone::display($wa)).'</bdi>', \App\Support\WhatsApp::url(), __('site.contact.whatsapp_btn'), true, $four ? 'btn-primary' : 'btn-outline'] : null,
        ($four && $phone) ? ['phone', __('site.contact.call'), '<bdi dir="ltr">'.e(\App\Support\Phone::display($phone)).'</bdi>', 'tel:'.$phone, __('site.contact.call_btn'), false, 'btn-outline'] : null,
        ['pin', __('site.contact.location'), e(t_field(settings('contact.address'))), $four ? '#map' : lroute('site.contact').'#map', $four ? __('site.contact.map_short') : __('site.contact.map_btn'), false, 'btn-outline'],
        $snap ? ['snap', __('site.contact.snapchat'), e($snap), 'https://www.snapchat.com/add/'.$snap, __('site.contact.snap_btn'), true, 'btn-outline'] : null,
    ]);
    if ($four) { // order on the contact page: whatsapp, call, snapchat, location
        usort($cards, fn ($a, $b) => array_search($a[0], ['wa', 'phone', 'snap', 'pin']) <=> array_search($b[0], ['wa', 'phone', 'snap', 'pin']));
    }
@endphp
<div class="ct-grid {{ $four ? 'four' : '' }}">
  @foreach (array_values($cards) as $i => [$icon, $title, $text, $href, $btn, $external, $btnClass])
  <div class="ct-card reveal" style="--d:{{ number_format($i * 0.1, 1) }}s"><div class="ct-ic"><svg><use href="#{{ $icon }}"/></svg></div><h3>{{ $title }}</h3><p>{!! $text !!}</p><a class="btn {{ $btnClass }}" href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif>{{ $btn }}</a></div>
  @endforeach
</div>
