@props(['name', 'label' => null, 'hint' => null, 'options' => []])
@php($id = 'f-'.str_replace(['.', '[', ']'], '-', $name))
<div>
  @if ($label)<label class="label" for="{{ $id }}">{{ $label }}</label>@endif
  <select id="{{ $id }}" wire:model="{{ $name }}" {{ $attributes->class(['field', 'is-invalid' => $errors->has($name)]) }}>
    {{ $slot }}
    @foreach ($options as $value => $text)<option value="{{ $value }}">{{ $text }}</option>@endforeach
  </select>
  @if ($hint)<p class="hint">{{ $hint }}</p>@endif
  @error($name)<p class="error" role="alert">{{ $message }}</p>@enderror
</div>
