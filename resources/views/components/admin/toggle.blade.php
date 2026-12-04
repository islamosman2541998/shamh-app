{{-- Accessible on/off switch. Pass wire:click / x-on:click via attributes. --}}
@props(['on' => false, 'label' => null, 'size' => 'md', 'showLabel' => false])
@php($dims = $size === 'sm' ? ['w-9 h-5', 'size-4', 'translate-x-4'] : ['w-11 h-6', 'size-5', 'translate-x-5'])
<button type="button" role="switch" aria-checked="{{ $on ? 'true' : 'false' }}" @if ($label) aria-label="{{ $label }}" @endif
    {{ $attributes->merge(['class' => 'group inline-flex items-center gap-2.5 align-middle min-h-11 disabled:opacity-50']) }}
    wire:loading.attr="disabled">
  <span @class(['relative inline-flex shrink-0 rounded-full p-0.5 transition-colors', $dims[0], 'bg-brand' => $on, 'bg-line' => ! $on])>
    <span @class(['rounded-full bg-white shadow transition-transform', $dims[1], 'ltr:'.$dims[2].' rtl:-'.$dims[2] => $on])></span>
  </span>
  @if ($showLabel && $label)<span class="text-sm">{{ $label }}</span>@endif
</button>
