<div>
  <x-admin.page-header :title="__('admin.nav.pages')" :subtitle="__('admin.pages.subtitle')" />
  <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach ($pages as $p)
      <article class="card p-5 flex flex-col">
        <div class="flex items-start justify-between gap-3">
          <div>
            <h3 class="text-lg font-extrabold">{{ __('admin.pages.names.'.$p->key) }}</h3>
            <p class="text-xs text-muted mt-0.5" dir="ltr">{{ $p->key === 'home' ? '/' : '/'.$p->key }}</p>
          </div>
          @if (! $p->is_active)<x-admin.badge tone="warn">{{ __('admin.pages.off') }}</x-admin.badge>@elseif ($p->noindex)<x-admin.badge>{{ __('admin.pages.noindex_badge') }}</x-admin.badge>@endif
        </div>
        <p class="mt-3 text-sm text-muted">{{ __('admin.pages.sections_count', ['visible' => $p->visible_count, 'total' => $p->sections_count]) }}</p>
        <div class="mt-auto pt-5 flex gap-2">
          <a href="{{ route('admin.pages.edit', $p->key) }}" wire:navigate class="btn btn-primary flex-1"><x-admin.icon name="edit"/>{{ __('admin.pages.edit') }}</a>
          <a href="{{ lroute('site.'.$p->key) }}" target="_blank" rel="noopener" class="btn btn-outline" aria-label="{{ __('admin.nav.view_site') }}" title="{{ __('admin.nav.view_site') }}"><x-admin.icon name="external"/></a>
        </div>
      </article>
    @endforeach
  </div>
</div>
