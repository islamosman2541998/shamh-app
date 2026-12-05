{{-- Drag & drop image field. wire:model a TemporaryUploadedFile property; :current is the stored base. --}}
@props(['model', 'current' => null, 'label' => null, 'hint' => null, 'remove' => null, 'aspect' => 'aspect-[16/10]', 'dark' => false, 'contain' => false])
@php
    $upload = data_get($this, $model);
    $preview = $upload && method_exists($upload, 'temporaryUrl') ? rescue(fn () => $upload->temporaryUrl(), null, false) : \App\Support\ImageStore::url($current, 960);
    $id = 'up-'.str_replace('.', '-', $model);
@endphp
<div x-data="{ over: false }">
  @if ($label)<p class="label">{{ $label }}</p>@endif
  <label for="{{ $id }}" class="relative block {{ $aspect }} rounded-2xl border-2 border-dashed overflow-hidden cursor-pointer transition"
         :class="over ? 'border-brand bg-brand-soft' : 'border-line {{ $dark ? 'bg-[#3B3128]' : 'bg-surface-2' }} hover:border-brand'"
         @dragover.prevent="over = true" @dragleave.prevent="over = false" @drop.prevent="over = false; $refs.file.files = $event.dataTransfer.files; $refs.file.dispatchEvent(new Event('change', { bubbles: true }))">
    @if ($preview)
      <img src="{{ $preview }}" alt="" class="absolute inset-0 size-full {{ $contain ? 'object-contain p-4' : 'object-cover' }}">
      <span class="absolute bottom-2 start-2 chip bg-surface/90 text-ink"><x-admin.icon name="edit" class="size-3.5"/>{{ __('admin.form.change_image') }}</span>
    @else
      <span class="absolute inset-0 grid place-items-center text-center p-4 text-muted">
        <span><x-admin.icon name="image" class="size-8 mx-auto mb-2"/><span class="block text-sm font-bold">{{ __('admin.form.drop_image') }}</span><span class="block text-xs mt-1">JPG · PNG · WEBP — 8MB</span></span>
      </span>
    @endif
    <span wire:loading.flex wire:target="{{ $model }}" class="absolute inset-0 items-center justify-center bg-surface/70 text-sm font-bold">{{ __('admin.form.uploading') }}</span>
    <input id="{{ $id }}" x-ref="file" type="file" accept="image/jpeg,image/png,image/webp" wire:model="{{ $model }}" class="sr-only">
  </label>
  <div class="flex items-center justify-between mt-1">
    @if ($hint)<p class="hint">{{ $hint }}</p>@else<span></span>@endif
    @if ($remove && ($current || $upload))
      <button type="button" wire:click="{{ $remove }}" class="text-xs font-bold text-bad hover:underline">{{ __('admin.form.remove_image') }}</button>
    @endif
  </div>
  @error($model)<p class="error" role="alert">{{ $message }}</p>@enderror
</div>
