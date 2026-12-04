@props(['name', 'label' => null, 'hint' => null, 'rows' => 3])
@php($id = 'f-'.str_replace(['.', '[', ']'], '-', $name))
<div>
  @if ($label)<label class="label" for="{{ $id }}">{{ $label }}</label>@endif
  <textarea id="{{ $id }}" rows="{{ $rows }}" wire:model="{{ $name }}" {{ $attributes->class(['field', 'is-invalid' => $errors->has($name)]) }}></textarea>
  @if ($hint)<p class="hint">{{ $hint }}</p>@endif
  @error($name)<p class="error" role="alert">{{ $message }}</p>@enderror
</div>
