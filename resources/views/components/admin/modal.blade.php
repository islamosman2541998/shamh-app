{{-- Slide-over form panel (full-height sheet from the end side; bottom sheet on mobile). Bind with wire:model="showForm". --}}
@props(['title' => '', 'wide' => false])
<div x-data="{ open: @entangle($attributes->wire('model')) }" x-cloak x-show="open" class="fixed inset-0 z-[60]" role="dialog" aria-modal="true" @keydown.escape.window="open = false">
  <div x-show="open" x-transition.opacity class="absolute inset-0 bg-[#1C1814]/50" @click="open = false"></div>
  <div x-show="open" x-trap.noscroll="open"
       x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="max-sm:translate-y-full sm:ltr:translate-x-full sm:rtl:-translate-x-full" x-transition:enter-end="translate-x-0 translate-y-0"
       x-transition:leave="transition duration-200" x-transition:leave-end="max-sm:translate-y-full sm:ltr:translate-x-full sm:rtl:-translate-x-full"
       class="absolute bottom-0 sm:top-0 inset-x-0 sm:inset-x-auto sm:end-0 w-full {{ $wide ? 'sm:max-w-2xl' : 'sm:max-w-lg' }} max-h-[92dvh] sm:max-h-none sm:h-full bg-surface rounded-t-3xl sm:rounded-none flex flex-col" style="box-shadow:var(--shadow-pop)">
    <header class="flex items-center justify-between gap-3 px-5 sm:px-6 h-16 border-b border-line shrink-0">
      <h2 class="text-lg font-extrabold truncate">{{ $title }}</h2>
      <button type="button" class="icon-btn" @click="open = false" aria-label="{{ __('admin.actions.close') }}"><x-admin.icon name="x"/></button>
    </header>
    <div class="flex-1 overflow-y-auto px-5 sm:px-6 py-5">{{ $slot }}</div>
    @isset($footer)<footer class="shrink-0 border-t border-line px-5 sm:px-6 py-3 flex justify-end gap-2">{{ $footer }}</footer>@endisset
  </div>
</div>
