{{-- Confirmation dialog: $store.confirm.ask({ title, body, confirm, danger }, () => $wire.delete(id)) --}}
<div x-cloak x-show="$store.confirm.open" class="fixed inset-0 z-[80] flex items-end sm:items-center justify-center p-0 sm:p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-title"
     @keydown.escape.window="$store.confirm.cancel()">
  <div x-show="$store.confirm.open" x-transition.opacity class="absolute inset-0 bg-[#1C1814]/55" @click="$store.confirm.cancel()"></div>
  <div x-show="$store.confirm.open" x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-0 sm:scale-95"
       class="relative w-full sm:max-w-md card rounded-b-none sm:rounded-card p-6" style="box-shadow:var(--shadow-pop)" x-trap.noscroll="$store.confirm.open">
    <div class="flex gap-4">
      <span class="grid place-items-center size-11 rounded-full shrink-0" :class="$store.confirm.danger ? 'bg-bad-soft text-bad' : 'bg-brand-soft text-brand'"><svg class="size-5"><use :href="$store.confirm.danger ? '#i-alert' : '#i-info'"/></svg></span>
      <div class="flex-1">
        <h2 id="confirm-title" class="text-lg font-extrabold" x-text="$store.confirm.title"></h2>
        <p class="mt-1 text-sm text-muted leading-6" x-text="$store.confirm.body"></p>
      </div>
    </div>
    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
      <button type="button" class="btn btn-outline" @click="$store.confirm.cancel()">{{ __('admin.actions.cancel') }}</button>
      <button type="button" class="btn" :class="$store.confirm.danger ? 'btn-danger' : 'btn-primary'" @click="$store.confirm.accept()" x-text="$store.confirm.confirm"></button>
    </div>
  </div>
</div>
