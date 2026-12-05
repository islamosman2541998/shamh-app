<div>
  <x-admin.page-header :title="__('admin.nav.users')" :subtitle="__('admin.users.subtitle')">
    <x-slot:actions><button type="button" wire:click="create" class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.users.add') }}</button></x-slot:actions>
  </x-admin.page-header>

  <div class="relative mb-4 max-w-sm">
    <x-admin.icon name="search" class="absolute top-1/2 -translate-y-1/2 start-3.5 text-muted size-4"/>
    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.users.search_ph') }}" class="field ps-10" aria-label="{{ __('admin.actions.search') }}">
  </div>

  <x-admin.table>
    <x-slot:head>
      <x-admin.th field="name" :sort-field="$sortField" :sort-dir="$sortDir">{{ __('admin.users.f.name') }}</x-admin.th>
      <x-admin.th>{{ __('admin.users.f.role') }}</x-admin.th>
      <x-admin.th>{{ __('admin.users.f.active') }}</x-admin.th>
      <x-admin.th field="last_login_at" :sort-field="$sortField" :sort-dir="$sortDir">{{ __('admin.users.f.last_login') }}</x-admin.th>
      <x-admin.th><span class="sr-only">{{ __('admin.requests.col.actions') }}</span></x-admin.th>
    </x-slot:head>
    @foreach ($users as $u)
      <tr wire:key="user-{{ $u->id }}">
        <td class="cell-main">
          <div class="flex items-center gap-3">
            <span class="size-10 rounded-full bg-brand-soft text-brand grid place-items-center font-extrabold shrink-0">{{ mb_substr($u->name, 0, 1) }}</span>
            <div class="min-w-0"><p class="font-bold">{{ $u->name }} @if ($u->id === auth()->id())<span class="text-xs text-muted">({{ __('admin.users.you') }})</span>@endif</p><p class="text-xs text-muted truncate" dir="ltr">{{ $u->email }}</p></div>
          </div>
        </td>
        <td data-label="{{ __('admin.users.f.role') }}">@foreach ($u->roles as $r)<x-admin.badge :tone="$r->name === 'super-admin' ? 'brand' : 'neutral'">{{ __('admin.roles.names.'.$r->name) === 'admin.roles.names.'.$r->name ? $r->name : __('admin.roles.names.'.$r->name) }}</x-admin.badge>@endforeach</td>
        <td data-label="{{ __('admin.users.f.active') }}"><x-admin.toggle :on="$u->is_active" size="sm" :label="__('admin.users.f.active')" wire:click="toggleActive({{ $u->id }})"/></td>
        <td data-label="{{ __('admin.users.f.last_login') }}" class="text-muted whitespace-nowrap">{{ $u->last_login_at?->diffForHumans() ?? __('admin.users.never') }}</td>
        <td class="cell-actions"><div class="flex justify-end gap-1">
          <button type="button" wire:click="edit({{ $u->id }})" class="icon-btn size-9" aria-label="{{ __('admin.actions.edit') }}"><x-admin.icon name="edit" class="size-[18px]"/></button>
          @if ($u->id !== auth()->id())
            <button type="button" class="icon-btn size-9 text-bad" aria-label="{{ __('admin.actions.delete') }}" @click="$store.confirm.ask({ title: @js(__('admin.users.delete_title')), body: @js(__('admin.users.delete_body', ['name' => $u->name])), confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $u->id }}))"><x-admin.icon name="trash" class="size-[18px]"/></button>
          @endif
        </div></td>
      </tr>
    @endforeach
    <x-slot:footer>{{ $users->links() }}</x-slot:footer>
  </x-admin.table>

  <x-admin.modal wire:model="showForm" :title="$editingId ? __('admin.users.edit') : __('admin.users.add')">
    <form wire:submit="save" id="user-form" class="space-y-4">
      <x-admin.input name="form.name" :label="__('admin.users.f.name')" autocomplete="off" />
      <x-admin.input name="form.email" type="email" dir="ltr" :label="__('admin.users.f.email')" autocomplete="off" />
      <x-admin.input name="form.password" type="password" dir="ltr" autocomplete="new-password" :label="__('admin.users.f.password')" :hint="$editingId ? __('admin.users.password_keep') : __('admin.users.password_rule')" />
      <div>
        <p class="label">{{ __('admin.users.f.role') }}</p>
        <div class="space-y-2" role="radiogroup">
          @foreach ($roles as $r)
            <label @class(['flex items-start gap-3 rounded-2xl border p-3 cursor-pointer transition', 'border-brand bg-brand-soft' => $form['role'] === $r, 'border-line hover:border-brand' => $form['role'] !== $r])>
              <input type="radio" wire:model.live="form.role" value="{{ $r }}" class="mt-1 accent-[var(--brand)]">
              <span><span class="block text-sm font-bold">{{ __('admin.roles.names.'.$r) === 'admin.roles.names.'.$r ? $r : __('admin.roles.names.'.$r) }}</span>
                @if (__('admin.roles.desc.'.$r) !== 'admin.roles.desc.'.$r)<span class="block text-xs text-muted">{{ __('admin.roles.desc.'.$r) }}</span>@endif</span>
            </label>
          @endforeach
        </div>
        @error('form.role')<p class="error" role="alert">{{ $message }}</p>@enderror
      </div>
    </form>
    <x-slot:footer>
      <button type="button" class="btn btn-outline" @click="open = false">{{ __('admin.actions.cancel') }}</button>
      <button type="submit" form="user-form" class="btn btn-primary">{{ __('admin.actions.save') }}</button>
    </x-slot:footer>
  </x-admin.modal>
</div>
