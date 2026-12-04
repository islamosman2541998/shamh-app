{{-- Arabic | English tabs bound to {name}.ar / {name}.en. A dot marks a missing English value. --}}
@props(['name', 'label' => null, 'hint' => null, 'textarea' => false, 'rows' => 3, 'maxlength' => null, 'counter' => null])
@php($id = 'f-'.str_replace(['.', '[', ']'], '-', $name))
<div x-data="{ tab: 'ar', ar: @entangle($name.'.ar'), en: @entangle($name.'.en') }">
  <div class="flex items-center justify-between gap-2 mb-1.5">
    @if ($label)<label class="label mb-0" :for="'{{ $id }}-' + tab">{{ $label }}</label>@endif
    <div class="inline-flex rounded-full bg-surface-2 border border-line p-0.5 text-xs font-bold" role="tablist">
      <button type="button" role="tab" class="rounded-full px-3 min-h-7" :class="tab==='ar' ? 'bg-surface text-ink shadow-sm' : 'text-muted'" :aria-selected="tab==='ar'" @click="tab='ar'">العربية</button>
      <button type="button" role="tab" class="relative rounded-full px-3 min-h-7" :class="tab==='en' ? 'bg-surface text-ink shadow-sm' : 'text-muted'" :aria-selected="tab==='en'" @click="tab='en'">
        English
        <span x-show="(ar || '').length && !(en || '').length" class="absolute -top-0.5 -end-0.5 size-2 rounded-full bg-warn" title="{{ __('admin.form.missing_en') }}"></span>
      </button>
    </div>
  </div>
  @foreach (['ar' => 'rtl', 'en' => 'ltr'] as $loc => $dir)
    <div x-show="tab==='{{ $loc }}'" @if ($loc === 'en') x-cloak @endif>
      @if ($textarea)
        <textarea id="{{ $id }}-{{ $loc }}" dir="{{ $dir }}" lang="{{ $loc }}" rows="{{ $rows }}" x-model="{{ $loc }}" @if ($maxlength) maxlength="{{ $maxlength }}" @endif @class(['field', 'is-invalid' => $errors->has($name.'.'.$loc)])></textarea>
      @else
        <input id="{{ $id }}-{{ $loc }}" dir="{{ $dir }}" lang="{{ $loc }}" type="text" x-model="{{ $loc }}" @if ($maxlength) maxlength="{{ $maxlength }}" @endif @class(['field', 'is-invalid' => $errors->has($name.'.'.$loc)])>
      @endif
      @if ($counter)
        <p class="hint flex justify-end" :class="({{ $loc }} || '').length > {{ (int) $counter }} ? 'text-warn font-bold' : ''"><span x-text="({{ $loc }} || '').length"></span>&nbsp;/ {{ (int) $counter }}</p>
      @endif
    </div>
  @endforeach
  @if ($hint)<p class="hint">{{ $hint }}</p>@endif
  @error($name.'.ar')<p class="error" role="alert">{{ $message }}</p>@enderror
  @error($name.'.en')<p class="error" role="alert">{{ $message }}</p>@enderror
</div>
