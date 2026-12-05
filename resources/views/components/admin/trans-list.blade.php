{{-- Repeatable rows of {ar, en} text, e.g. service tags. Bound to an array property. --}}
@props(['name', 'label' => null, 'hint' => null, 'max' => 12])
@php($rows = data_get($this, $name, []))
<div>
  @if ($label)<p class="label">{{ $label }}</p>@endif
  <div class="space-y-2">
    @foreach ($rows as $i => $row)
      <div class="grid grid-cols-[1fr_1fr_auto] gap-2" wire:key="{{ $name }}-{{ $i }}">
        <input type="text" dir="rtl" lang="ar" wire:model="{{ $name }}.{{ $i }}.ar" placeholder="العربية" class="field @error($name.'.'.$i.'.ar') is-invalid @enderror" aria-label="{{ $label }} ({{ $i + 1 }}) العربية">
        <input type="text" dir="ltr" lang="en" wire:model="{{ $name }}.{{ $i }}.en" placeholder="English" class="field" aria-label="{{ $label }} ({{ $i + 1 }}) English">
        <button type="button" class="icon-btn text-bad" wire:click="removeRow('{{ $name }}', {{ $i }})" aria-label="{{ __('admin.actions.remove_row') }}"><x-admin.icon name="x" class="size-4"/></button>
      </div>
    @endforeach
  </div>
  @if (count($rows) < $max)
    <button type="button" class="btn btn-ghost btn-sm mt-2" wire:click="addRow('{{ $name }}')"><x-admin.icon name="plus" class="size-4"/>{{ __('admin.actions.add_row') }}</button>
  @endif
  @if ($hint)<p class="hint">{{ $hint }}</p>@endif
</div>
