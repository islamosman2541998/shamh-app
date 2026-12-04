@props(['name'])
<svg {{ $attributes->merge(['class' => 'size-5 shrink-0']) }} aria-hidden="true"><use href="#i-{{ $name }}"/></svg>
