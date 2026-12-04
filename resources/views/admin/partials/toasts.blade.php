{{-- Toast stack: Livewire $this->toast(...) or session('success'|'error'|'warning'|'info') --}}
<div class="fixed z-[70] top-4 inset-x-0 flex flex-col items-center gap-2 px-4 pointer-events-none" aria-live="polite" aria-atomic="false"
     x-init="@foreach (['success', 'error', 'warning', 'info'] as $t) @if (session($t)) $store.toasts.add(@js($t), @js(session($t))); @endif @endforeach">
  <template x-for="t in $store.toasts.items" :key="t.id">
    <div x-show="t.show" x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0 -translate-y-2"
         class="pointer-events-auto w-full max-w-sm flex items-start gap-3 rounded-2xl border px-4 py-3 bg-surface text-ink" style="box-shadow:var(--shadow-pop)"
         :class="{ 'border-ok/30': t.type==='success', 'border-bad/30': t.type==='error', 'border-warn/30': t.type==='warning', 'border-info/30': t.type==='info' }"
         role="status">
      <span class="mt-0.5 grid place-items-center size-7 rounded-full shrink-0"
            :class="{ 'bg-ok-soft text-ok': t.type==='success', 'bg-bad-soft text-bad': t.type==='error', 'bg-warn-soft text-warn': t.type==='warning', 'bg-info-soft text-info': t.type==='info' }">
        <svg class="size-4"><use :href="'#i-' + ({success:'check', error:'x', warning:'alert', info:'info'})[t.type]"/></svg>
      </span>
      <p class="flex-1 text-sm font-medium leading-6" x-text="t.message"></p>
      <button type="button" class="icon-btn size-8 -me-1" @click="$store.toasts.remove(t.id)" aria-label="{{ __('admin.actions.close') }}"><svg class="size-4"><use href="#i-x"/></svg></button>
    </div>
  </template>
</div>
