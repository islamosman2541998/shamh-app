<div>
  <x-admin.page-header :title="__('admin.nav.roles')" :subtitle="__('admin.roles.subtitle')">
    <x-slot:actions><button type="button" wire:click="create" class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.roles.add') }}</button></x-slot:actions>
  </x-admin.page-header>

  <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach ($roles as $role)
      @php($builtin = array_key_exists($role->name, \Database\Seeders\RolesSeeder::ROLES))
      <article class="card p-5 flex flex-col">
        <div class="flex items-start justify-between gap-2">
          <h3 class="text-lg font-extrabold">{{ __('admin.roles.names.'.$role->name) === 'admin.roles.names.'.$role->name ? $role->name : __('admin.roles.names.'.$role->name) }}</h3>
          @if ($role->name === 'super-admin')<x-admin.badge tone="brand">{{ __('admin.roles.all_permissions') }}</x-admin.badge>@endif
        </div>
        @if (__('admin.roles.desc.'.$role->name) !== 'admin.roles.desc.'.$role->name)<p class="mt-1 text-sm text-muted">{{ __('admin.roles.desc.'.$role->name) }}</p>@endif
        <p class="mt-3 text-sm">{{ trans_choice('admin.roles.users_count', $role->users_count, ['count' => $role->users_count]) }} · {{ trans_choice('admin.roles.perms_count', $role->permissions_count, ['count' => $role->permissions_count]) }}</p>
        <div class="mt-auto pt-4 flex gap-2">
          @if ($role->name !== 'super-admin')
            <button type="button" wire:click="edit({{ $role->id }})" class="btn btn-soft btn-sm flex-1"><x-admin.icon name="edit" class="size-4"/>{{ __('admin.roles.edit_permissions') }}</button>
          @endif
          @unless ($builtin)
            <button type="button" class="icon-btn text-bad" aria-label="{{ __('admin.actions.delete') }}" @click="$store.confirm.ask({ title: @js(__('admin.roles.delete_title')), body: '', confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $role->id }}))"><x-admin.icon name="trash" class="size-4"/></button>
          @endunless
        </div>
      </article>
    @endforeach
  </div>

  <x-admin.modal wire:model="showForm" wide :title="$editingId ? __('admin.roles.edit_permissions') : __('admin.roles.add')">
    <form wire:submit="save" id="role-form" class="space-y-5">
      @if (! $editingId || ! array_key_exists($form['name'], \Database\Seeders\RolesSeeder::ROLES))
        <x-admin.input name="form.name" dir="ltr" :label="__('admin.roles.f.name')" :hint="__('admin.roles.f.name_hint')" />
      @endif
      @foreach ($groups as $group => $perms)
        <fieldset class="rounded-2xl border border-line p-4">
          <legend class="px-2 text-sm font-extrabold">{{ __('admin.roles.groups.'.$group) }}</legend>
          <div class="grid sm:grid-cols-2 gap-2">
            @foreach ($perms as $perm)
              <label class="flex items-start gap-2.5 rounded-xl p-2 hover:bg-surface-2 cursor-pointer">
                <input type="checkbox" wire:model="form.permissions" value="{{ $perm }}" class="mt-1 size-4 accent-[var(--brand)]" @disabled($perm === 'dashboard.view')>
                <span class="text-sm">{{ __('admin.roles.perms.'.$perm) }}</span>
              </label>
            @endforeach
          </div>
        </fieldset>
      @endforeach
    </form>
    <x-slot:footer>
      <button type="button" class="btn btn-outline" @click="open = false">{{ __('admin.actions.cancel') }}</button>
      <button type="submit" form="role-form" class="btn btn-primary">{{ __('admin.actions.save') }}</button>
    </x-slot:footer>
  </x-admin.modal>
</div>
