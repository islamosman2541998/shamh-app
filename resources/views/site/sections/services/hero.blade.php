@include('site.sections.shared.page-hero')
@php
    $cats = $site->categories();
    $visible = $page->visibleSections()->pluck('key');
@endphp
<nav class="subnav" aria-label="{{ __('site.services.subnav') }}">
  <div class="wrap">
    @foreach ($cats as $cat)<a href="#{{ $cat->slug }}">{{ $cat->display === 'cards' && $visible->contains('packages') ? $cat->subtitle : $cat->name }}</a>@endforeach
    @if ($visible->contains('ritual'))<a href="#ritual">{{ __('site.services.ritual') }}</a>@endif
    @if ($visible->contains('faq') && $site->faqs('services')->isNotEmpty())<a href="#faq">{{ __('site.services.faq') }}</a>@endif
  </div>
</nav>
