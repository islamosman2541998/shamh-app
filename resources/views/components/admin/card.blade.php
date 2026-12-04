@props(['title' => null, 'subtitle' => null])
<section {{ $attributes->merge(['class' => 'card p-5 sm:p-6']) }}>
  @if ($title)
    <header class="mb-5 flex items-start justify-between gap-3">
      <div><h3 class="text-base font-extrabold">{{ $title }}</h3>@if ($subtitle)<p class="text-sm text-muted mt-0.5">{{ $subtitle }}</p>@endif</div>
      @isset($actions)<div class="flex gap-2">{{ $actions }}</div>@endisset
    </header>
  @endif
  {{ $slot }}
</section>
