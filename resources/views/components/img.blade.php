@props(['src' => null, 'alt' => '', 'sizes' => '100vw', 'eager' => false, 'w' => 960])
@php
    $url = \App\Support\ImageStore::url($src, (int) $w);
    $srcset = \App\Support\ImageStore::srcset($src);
    $size = \App\Support\ImageStore::size($src);
@endphp
@if ($url)
<img src="{{ $url }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="{{ $alt }}" @if ($size) width="{{ $size[0] }}" height="{{ $size[1] }}" @endif @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async" {{ $attributes }}>
@endif
