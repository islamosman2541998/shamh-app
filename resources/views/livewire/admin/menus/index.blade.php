<div>
  <x-admin.page-header :title="__('admin.nav.menus')" :subtitle="__('admin.menus.subtitle')" />
  <div class="grid lg:grid-cols-2 gap-4 items-start">
    @foreach (\App\Models\MenuItem::LOCATIONS as $loc)
      <x-admin.card :title="__('admin.menus.locations.'.$loc)">
        <x-slot:actions><button type="button" wire:click="create('{{ $loc }}')" class="btn btn-soft btn-sm"><x-admin.icon name="plus" class="size-4"/>{{ __('admin.menus.add') }}</button></x-slot:actions>
        <ul class="divide-y divide-line -my-2" wire:sort="sortItem">
          @forelse ($menus[$loc] ?? [] as $item)
            <li wire:key="menu-{{ $item->id }}" wire:sort:item="{{ $item->id }}" class="flex items-center gap-3 py-2">
              <span class="text-muted cursor-grab max-md:hidden"><x-admin.icon name="grip" class="size-4"/></span>
              <div class="flex-1 min-w-0"><p class="font-bold truncate">{{ $item->getTranslation('label', 'ar') }}</p><p class="text-xs text-muted truncate" dir="ltr">{{ str_starts_with($item->link, 'route:') ? __('admin.menus.page').': '.__('admin.pages.names.'.\Illuminate\Support\Str::after(\Illuminate\Support\Str::before($item->link.'#', '#'), 'route:site.')) : $item->link }}</p></div>
              <x-admin.toggle :on="$item->is_active" size="sm" :label="__('admin.menus.f.is_active')" wire:click="toggle({{ $item->id }}, 'is_active')"/>
              <button type="button" wire:click="edit({{ $item->id }})" class="icon-btn size-9" aria-label="{{ __('admin.actions.edit') }}"><x-admin.icon name="edit" class="size-[18px]"/></button>
              <button type="button" class="icon-btn size-9 text-bad" aria-label="{{ __('admin.actions.delete') }}" @click="$store.confirm.ask({ title: @js(__('admin.menus.delete_title')), body: '', confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $item->id }}))"><x-admin.icon name="trash" class="size-[18px]"/></button>
            </li>
          @empty
            <li class="py-6 text-center text-sm text-muted">{{ __('admin.menus.empty') }}</li>
          @endforelse
        </ul>
      </x-admin.card>
    @endforeach
  </div>

  <x-admin.modal wire:model="showForm" :title="$editingId ? __('admin.menus.edit') : __('admin.menus.add')">
    <form wire:submit="save" id="menu-form" class="space-y-4" x-data="{ mode: @js(str_starts_with($form['link'] ?? '', 'route:') ? 'page' : 'custom') }">
      <x-admin.trans-input name="form.label" :label="__('admin.menus.f.label')" maxlength="40" />
      <div>
        <p class="label">{{ __('admin.menus.f.link') }}</p>
        <div class="inline-flex rounded-full bg-surface-2 border border-line p-0.5 text-xs font-bold mb-2">
          <button type="button" class="rounded-full px-3 min-h-8" :class="mode==='page' ? 'bg-surface shadow-sm' : 'text-muted'" @click="mode='page'; $wire.set('form.link', 'route:site.home')">{{ __('admin.menus.page') }}</button>
          <button type="button" class="rounded-full px-3 min-h-8" :class="mode==='custom' ? 'bg-surface shadow-sm' : 'text-muted'" @click="mode='custom'; $wire.set('form.link', '')">{{ __('admin.menus.custom') }}</button>
        </div>
        <select x-show="mode==='page'" wire:model="form.link" class="field" aria-label="{{ __('admin.menus.page') }}">
          @foreach (\App\Livewire\Admin\Menus\Index::PAGES as $r)<option value="route:{{ $r }}">{{ __('admin.pages.names.'.\Illuminate\Support\Str::after($r, 'site.')) }}</option>@endforeach
        </select>
        <input x-show="mode==='custom'" x-cloak type="text" dir="ltr" wire:model="form.link" placeholder="https://… / #booking / /services" class="field @error('form.link') is-invalid @enderror" aria-label="{{ __('admin.menus.custom') }}">
        @error('form.link')<p class="error" role="alert">{{ $message }}</p>@enderror
      </div>
      <x-admin.select name="form.location" :label="__('admin.menus.f.location')" :options="collect(\App\Models\MenuItem::LOCATIONS)->mapWithKeys(fn ($l) => [$l => __('admin.menus.locations.'.$l)])->all()" />
    </form>
    <x-slot:footer>
      <button type="button" class="btn btn-outline" @click="open = false">{{ __('admin.actions.cancel') }}</button>
      <button type="submit" form="menu-form" class="btn btn-primary">{{ __('admin.actions.save') }}</button>
    </x-slot:footer>
  </x-admin.modal>
</div>
