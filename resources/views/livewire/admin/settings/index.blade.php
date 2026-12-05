<div>
  <x-admin.page-header :title="__('admin.nav.settings')" :subtitle="__('admin.settings.subtitle')" />

  <div class="grid grid-cols-1 lg:grid-cols-[220px_1fr] gap-4 items-start">
    <nav class="card p-2 lg:sticky lg:top-20 flex lg:flex-col gap-1 overflow-x-auto" aria-label="{{ __('admin.nav.settings') }}" role="tablist">
      @foreach (\App\Livewire\Admin\Settings\Index::TABS as $t)
        <button type="button" role="tab" wire:click="setTab('{{ $t }}')" aria-selected="{{ $tab === $t ? 'true' : 'false' }}"
                @class(['shrink-0 text-start rounded-xl px-3 min-h-11 text-sm font-bold transition whitespace-nowrap', 'bg-brand-soft text-ink' => $tab === $t, 'text-muted hover:bg-surface-2 hover:text-ink' => $tab !== $t])>
          {{ __('admin.settings.tabs.'.$t) }}
        </button>
      @endforeach
    </nav>

    <div wire:key="tab-{{ $tab }}" class="min-w-0">
      @include('livewire.admin.settings.tabs.'.$tab)
    </div>
  </div>
</div>
