@props(['name', 'label' => null, 'hint' => null, 'type' => 'text'])
@php($id = 'f-'.str_replace(['.', '[', ']'], '-', $name))
<div>
  @if ($label)<label class="label" for="{{ $id }}">{{ $label }}</label>@endif
  <input id="{{ $id }}" type="{{ $type }}" wire:model="{{ $name }}" {{ $attributes->class(['field', 'is-invalid' => $errors->has($name)]) }}>
  @if ($hint)<p class="hint">{{ $hint }}</p>@endif
  @error($name)<p class="error" role="alert">{{ $message }}</p>@enderror
</div>
