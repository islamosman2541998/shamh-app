@props(['field' => null, 'sortField' => null, 'sortDir' => 'asc'])
<th {{ $attributes->merge(['class' => 'px-4 py-3 text-start whitespace-nowrap']) }} @if ($field) aria-sort="{{ $sortField === $field ? ($sortDir === 'asc' ? 'ascending' : 'descending') : 'none' }}" @endif>
  @if ($field)
    <button type="button" wire:click="sortBy('{{ $field }}')" class="inline-flex items-center gap-1 hover:text-ink">
      {{ $slot }}
      <svg class="size-3.5 transition {{ $sortField === $field ? 'opacity-100' : 'opacity-30' }} {{ $sortField === $field && $sortDir === 'desc' ? 'rotate-90' : '-rotate-90' }}"><use href="#i-chevron"/></svg>
    </button>
  @else
    {{ $slot }}
  @endif
</th>
