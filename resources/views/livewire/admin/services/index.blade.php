<div>
  <x-admin.page-header :title="__('admin.nav.services')" :subtitle="__('admin.services.subtitle')">
    <x-slot:actions>
      <a href="{{ route('admin.categories.index') }}" wire:navigate class="btn btn-outline">{{ __('admin.services.manage_categories') }}</a>
      <a href="{{ route('admin.services.create', ['category' => $category]) }}" wire:navigate class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.services.add') }}</a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1 mb-4" role="tablist" aria-label="{{ __('admin.services.categories') }}">
    @foreach ($categories as $cat)
      <button type="button" role="tab" wire:click="$set('category', '{{ $cat->slug }}')" aria-selected="{{ $category === $cat->slug ? 'true' : 'false' }}"
              @class(['shrink-0 rounded-full px-4 min-h-10 text-sm font-bold border transition', 'bg-brand text-white border-brand dark:text-[#1C1814]' => $category === $cat->slug, 'bg-surface border-line text-muted hover:text-ink' => $category !== $cat->slug])>
        {{ $cat->name }} <span class="ms-1 opacity-70">{{ $cat->services_count }}</span>
        @unless ($cat->is_active)<span class="ms-1 text-[10px]">({{ __('admin.services.hidden') }})</span>@endunless
      </button>
    @endforeach
  </div>

  <div class="relative mb-4 max-w-sm">
    <x-admin.icon name="search" class="absolute top-1/2 -translate-y-1/2 start-3.5 text-muted size-4"/>
    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('admin.services.search_ph') }}" class="field ps-10" aria-label="{{ __('admin.actions.search') }}">
  </div>

  @if ($services->isEmpty())
    <x-admin.empty icon="sparkle" :title="__('admin.services.empty_title')" :text="__('admin.services.empty_text')">
      <a href="{{ route('admin.services.create', ['category' => $category]) }}" wire:navigate class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.services.add') }}</a>
    </x-admin.empty>
  @else
    <x-admin.table :sortable="$search === '' ? 'sortItem' : null">
      <x-slot:head>
        <x-admin.th class="w-10"><span class="sr-only">{{ __('admin.actions.drag') }}</span></x-admin.th>
        <x-admin.th>{{ __('admin.services.f.name') }}</x-admin.th>
        <x-admin.th>{{ __('admin.services.f.is_active') }}</x-admin.th>
        <x-admin.th>{{ __('admin.services.f.show_on_home') }}</x-admin.th>
        <x-admin.th>{{ __('admin.services.f.in_booking_form') }}</x-admin.th>
        <x-admin.th><span class="sr-only">{{ __('admin.requests.col.actions') }}</span></x-admin.th>
      </x-slot:head>
      @foreach ($services as $svc)
        <tr wire:key="svc-{{ $svc->id }}" wire:sort:item="{{ $svc->id }}">
          <td class="max-md:hidden w-10 text-muted cursor-grab" title="{{ __('admin.actions.drag') }}"><x-admin.icon name="grip" class="size-4"/></td>
          <td class="cell-main">
            <div class="flex items-center gap-3">
              @if ($svc->image)<img src="{{ \App\Support\ImageStore::url($svc->image, 480) }}" alt="" class="size-12 rounded-xl object-cover shrink-0" loading="lazy">@else<span class="size-12 rounded-xl bg-brand-soft grid place-items-center text-brand shrink-0"><x-admin.icon name="sparkle"/></span>@endif
              <div class="min-w-0">
                <a href="{{ route('admin.services.edit', $svc) }}" wire:navigate class="font-bold hover:text-brand">{{ $svc->getTranslation('name', 'ar') }}</a>
                <div class="text-xs text-muted truncate">{{ $svc->getTranslation('name', 'en', false) ?: __('admin.form.missing_en') }}</div>
              </div>
              @if ($svc->badge)<x-admin.badge tone="brand" class="max-sm:hidden">{{ $svc->badge }}</x-admin.badge>@endif
            </div>
          </td>
          <td data-label="{{ __('admin.services.f.is_active') }}"><x-admin.toggle :on="$svc->is_active" size="sm" :label="__('admin.services.f.is_active')" wire:click="toggle({{ $svc->id }}, 'is_active')"/></td>
          <td data-label="{{ __('admin.services.f.show_on_home') }}"><x-admin.toggle :on="$svc->show_on_home" size="sm" :label="__('admin.services.f.show_on_home')" wire:click="toggle({{ $svc->id }}, 'show_on_home')"/></td>
          <td data-label="{{ __('admin.services.f.in_booking_form') }}"><x-admin.toggle :on="$svc->in_booking_form" size="sm" :label="__('admin.services.f.in_booking_form')" wire:click="toggle({{ $svc->id }}, 'in_booking_form')"/></td>
          <td class="cell-actions">
            <div class="flex justify-end gap-1">
              <a href="{{ route('admin.services.edit', $svc) }}" wire:navigate class="icon-btn size-9" aria-label="{{ __('admin.actions.edit') }}" title="{{ __('admin.actions.edit') }}"><x-admin.icon name="edit" class="size-[18px]"/></a>
              <button type="button" class="icon-btn size-9 text-bad" aria-label="{{ __('admin.actions.delete') }}" title="{{ __('admin.actions.delete') }}"
                      @click="$store.confirm.ask({ title: @js(__('admin.services.delete_title')), body: @js(__('admin.services.delete_body', ['name' => $svc->name])), confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $svc->id }}))"><x-admin.icon name="trash" class="size-[18px]"/></button>
            </div>
          </td>
        </tr>
      @endforeach
    </x-admin.table>
    @if ($search === '')<p class="hint mt-2 max-md:hidden">{{ __('admin.services.sort_hint') }}</p>@endif
  @endif
</div>
