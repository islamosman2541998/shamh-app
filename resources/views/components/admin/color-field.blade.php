@props(['path', 'label'])
@php($id = 'c-'.str_replace('.', '-', $path))
<div>
  <label class="label" for="{{ $id }}">{{ $label }}</label>
  <div class="flex items-center gap-2" x-data="{ v: @entangle($path) }">
    <input type="color" :value="v" @input="v = $event.target.value" class="size-11 shrink-0 rounded-xl border border-line bg-surface p-1 cursor-pointer" aria-label="{{ $label }}">
    <input id="{{ $id }}" type="text" dir="ltr" x-model="v" maxlength="7" class="field font-mono uppercase @error($path) is-invalid @enderror">
  </div>
  @error($path)<p class="error" role="alert">{{ $message }}</p>@enderror
</div>
