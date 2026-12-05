<div class="space-y-4">
  <x-admin.card :title="__('admin.settings.sitemap')" :subtitle="__('admin.settings.sitemap_hint')">
    <div class="flex flex-col sm:flex-row gap-2" x-data>
      <input type="text" readonly dir="ltr" value="{{ url('/sitemap.xml') }}" class="field" aria-label="{{ __('admin.settings.sitemap') }}">
      <button type="button" class="btn btn-outline shrink-0" @click="navigator.clipboard.writeText(@js(url('/sitemap.xml'))); $store.toasts.add('success', @js(__('admin.actions.copied')))"><x-admin.icon name="copy"/>{{ __('admin.actions.copy') }}</button>
      <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener" class="btn btn-ghost shrink-0"><x-admin.icon name="external"/>{{ __('admin.actions.view') }}</a>
    </div>
    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
      <p class="text-xs text-muted">{{ settings('seo.sitemap_generated_at') ? __('admin.settings.sitemap_last', ['date' => \Illuminate\Support\Carbon::parse(settings('seo.sitemap_generated_at'))->diffForHumans()]) : __('admin.settings.sitemap_auto') }}</p>
      <button type="button" wire:click="regenerateSitemap" class="btn btn-soft btn-sm">{{ __('admin.settings.regenerate') }}</button>
    </div>
  </x-admin.card>

  <form wire:submit="save('sitemap')" x-data="dirty">
    <x-admin.card :title="__('admin.settings.robots')" :subtitle="__('admin.settings.robots_hint')">
      <x-slot:actions><button type="button" wire:click="resetRobots" class="btn btn-ghost btn-sm">{{ __('admin.settings.reset_default') }}</button></x-slot:actions>
      <textarea wire:model="s.seo.robots" dir="ltr" rows="7" class="field font-mono text-sm @error('s.seo.robots') is-invalid @enderror" aria-label="robots.txt"></textarea>
      <p class="hint">{{ __('admin.settings.robots_sitemap_note') }}</p>
    </x-admin.card>
    <x-admin.save-bar target="save" />
  </form>

  <x-admin.card :title="__('admin.settings.redirects')" :subtitle="__('admin.settings.redirects_hint')">
    <form wire:submit="addRedirect" class="grid sm:grid-cols-[1fr_1fr_auto_auto] gap-2 items-start">
      <div><input type="text" dir="ltr" wire:model="redirect.from" placeholder="/old-page" class="field @error('redirect.from') is-invalid @enderror" aria-label="{{ __('admin.settings.f.redirect_from') }}">@error('redirect.from')<p class="error">{{ $message }}</p>@enderror</div>
      <div><input type="text" dir="ltr" wire:model="redirect.to" placeholder="/services" class="field @error('redirect.to') is-invalid @enderror" aria-label="{{ __('admin.settings.f.redirect_to') }}">@error('redirect.to')<p class="error">{{ $message }}</p>@enderror</div>
      <select wire:model="redirect.code" class="field sm:w-28" aria-label="{{ __('admin.settings.f.redirect_code') }}"><option value="301">301</option><option value="302">302</option></select>
      <button type="submit" class="btn btn-primary"><x-admin.icon name="plus"/>{{ __('admin.actions.add') }}</button>
    </form>
    @if ($redirects->isNotEmpty())
      <ul class="mt-4 divide-y divide-line">
        @foreach ($redirects as $r)
          <li class="flex items-center gap-3 py-2 text-sm" wire:key="rd-{{ $r->id }}">
            <span class="flex-1 min-w-0 truncate" dir="ltr"><span class="font-mono">{{ $r->from }}</span> → <span class="font-mono text-muted">{{ $r->to }}</span></span>
            <x-admin.badge>{{ $r->code }}</x-admin.badge>
            <span class="text-xs text-muted whitespace-nowrap max-sm:hidden">{{ trans_choice('admin.settings.hits', $r->hits, ['count' => $r->hits]) }}</span>
            <x-admin.toggle :on="$r->is_active" size="sm" :label="__('admin.settings.f.redirect_active')" wire:click="toggleRedirect({{ $r->id }})"/>
            <button type="button" wire:click="deleteRedirect({{ $r->id }})" class="icon-btn size-9 text-bad" aria-label="{{ __('admin.actions.delete') }}"><x-admin.icon name="trash" class="size-4"/></button>
          </li>
        @endforeach
      </ul>
    @endif
  </x-admin.card>
</div>
