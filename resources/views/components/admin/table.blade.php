{{-- Responsive table: rows become cards under 760px (td[data-label]). :sortable="'method'" enables wire:sort drag ordering. --}}
@props(['sortable' => null])
<div {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
  <table class="rtable w-full text-sm">
    <thead class="bg-surface-2 text-muted text-xs font-bold">
      <tr>{{ $head }}</tr>
    </thead>
    <tbody class="divide-y divide-line" @if ($sortable) wire:sort="{{ $sortable }}" @endif>
      {{ $slot }}
    </tbody>
  </table>
  @isset($footer)<div class="px-4 py-3 border-t border-line">{{ $footer }}</div>@endisset
</div>
