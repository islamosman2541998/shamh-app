<div>
  <a href="{{ route('admin.services.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-bold text-muted hover:text-ink mb-3"><x-admin.icon name="chevron" class="size-4 ltr:rotate-180"/>{{ __('admin.nav.services') }}</a>
  <x-admin.page-header :title="__('admin.categories.title')" :subtitle="__('admin.categories.subtitle')">
    <x-slot:actions><button type="button" wire:click="create" class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.categories.add') }}</button></x-slot:actions>
  </x-admin.page-header>

  <x-admin.table sortable="sortItem">
    <x-slot:head>
      <x-admin.th class="w-10"><span class="sr-only">{{ __('admin.actions.drag') }}</span></x-admin.th>
      <x-admin.th>{{ __('admin.categories.f.name') }}</x-admin.th>
      <x-admin.th>{{ __('admin.categories.f.display') }}</x-admin.th>
      <x-admin.th>{{ __('admin.categories.f.is_active') }}</x-admin.th>
      <x-admin.th>{{ __('admin.categories.f.show_on_home') }}</x-admin.th>
      <x-admin.th><span class="sr-only">{{ __('admin.requests.col.actions') }}</span></x-admin.th>
    </x-slot:head>
    @foreach ($categories as $cat)
      <tr wire:key="cat-{{ $cat->id }}" wire:sort:item="{{ $cat->id }}">
        <td class="max-md:hidden text-muted cursor-grab"><x-admin.icon name="grip" class="size-4"/></td>
        <td class="cell-main">
          <div class="flex items-center gap-3">
            @if ($cat->image)<img src="{{ \App\Support\ImageStore::url($cat->image, 480) }}" alt="" class="size-12 rounded-xl object-cover" loading="lazy">@endif
            <div><p class="font-bold">{{ $cat->getTranslation('name', 'ar') }}</p><p class="text-xs text-muted">{{ trans_choice('admin.categories.count', $cat->services_count, ['count' => $cat->services_count]) }}</p></div>
          </div>
        </td>
        <td data-label="{{ __('admin.categories.f.display') }}">{{ __('admin.categories.display.'.$cat->display) }}</td>
        <td data-label="{{ __('admin.categories.f.is_active') }}"><x-admin.toggle :on="$cat->is_active" size="sm" :label="__('admin.categories.f.is_active')" wire:click="toggle({{ $cat->id }}, 'is_active')"/></td>
        <td data-label="{{ __('admin.categories.f.show_on_home') }}"><x-admin.toggle :on="$cat->show_on_home" size="sm" :label="__('admin.categories.f.show_on_home')" wire:click="toggle({{ $cat->id }}, 'show_on_home')"/></td>
        <td class="cell-actions"><div class="flex justify-end gap-1">
          <button type="button" wire:click="edit({{ $cat->id }})" class="icon-btn size-9" aria-label="{{ __('admin.actions.edit') }}"><x-admin.icon name="edit" class="size-[18px]"/></button>
          <button type="button" class="icon-btn size-9 text-bad" aria-label="{{ __('admin.actions.delete') }}" @click="$store.confirm.ask({ title: @js(__('admin.categories.delete_title')), body: @js(__('admin.categories.delete_body')), confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $cat->id }}))"><x-admin.icon name="trash" class="size-[18px]"/></button>
        </div></td>
      </tr>
    @endforeach
  </x-admin.table>

  <x-admin.modal wire:model="showForm" :title="$editingId ? __('admin.categories.edit') : __('admin.categories.add')">
    <form wire:submit="save" id="cat-form" class="space-y-4">
      <x-admin.trans-input name="form.name" :label="__('admin.categories.f.name')" maxlength="80" />
      <x-admin.trans-input name="form.subtitle" :label="__('admin.categories.f.subtitle')" maxlength="120" />
      <x-admin.select name="form.display" :label="__('admin.categories.f.display')" :options="['cards' => __('admin.categories.display.cards'), 'list' => __('admin.categories.display.list')]" :hint="__('admin.categories.f.display_hint')" />
      <x-admin.image-upload model="photo" :current="$current?->image" :label="__('admin.categories.f.image')" />
      <div class="flex items-center justify-between"><span class="text-sm font-bold">{{ __('admin.categories.f.is_active') }}</span><x-admin.toggle :on="$form['is_active']" :label="__('admin.categories.f.is_active')" wire:click="$toggle('form.is_active')"/></div>
      <div class="flex items-center justify-between"><span class="text-sm font-bold">{{ __('admin.categories.f.show_on_home') }}</span><x-admin.toggle :on="$form['show_on_home']" :label="__('admin.categories.f.show_on_home')" wire:click="$toggle('form.show_on_home')"/></div>
    </form>
    <x-slot:footer>
      <button type="button" class="btn btn-outline" @click="open = false">{{ __('admin.actions.cancel') }}</button>
      <button type="submit" form="cat-form" class="btn btn-primary" wire:loading.attr="disabled">{{ __('admin.actions.save') }}</button>
    </x-slot:footer>
  </x-admin.modal>
</div>
