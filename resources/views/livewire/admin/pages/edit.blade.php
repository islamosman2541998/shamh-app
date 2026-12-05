<div>
  {{-- the site icon sprite, so icon pickers can preview the same symbols the site uses --}}
  <div class="hidden">@include('site.partials.sprite-prefixed')</div>
  <datalist id="link-suggestions">
    @foreach (['route:site.home', 'route:site.about', 'route:site.services', 'route:site.bride', 'route:site.contact', '#booking', 'route:site.contact#booking', 'route:site.bride#bride-form'] as $s)<option value="{{ $s }}">@endforeach
  </datalist>

  <a href="{{ route('admin.pages.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-bold text-muted hover:text-ink mb-3"><x-admin.icon name="chevron" class="size-4 ltr:rotate-180"/>{{ __('admin.nav.pages') }}</a>
  <x-admin.page-header :title="__('admin.pages.names.'.$page->key)" :subtitle="__('admin.pages.edit_subtitle')">
    <x-slot:actions><a href="{{ lroute('site.'.$page->key) }}" target="_blank" rel="noopener" class="btn btn-outline"><x-admin.icon name="external"/>{{ __('admin.pages.preview') }}</a></x-slot:actions>
  </x-admin.page-header>

  <div class="grid grid-cols-1 xl:grid-cols-[1.4fr_1fr] gap-4 items-start">
    <section class="min-w-0">
      <h3 class="font-extrabold mb-3">{{ __('admin.pages.sections') }}</h3>
      <ul class="space-y-2" wire:sort="sortItem">
        @foreach ($sections as $s)
          @php
            $schema = config('sections.'.$page->key.'.'.$s->key, ['fields' => []]);
            $summary = t_field($s->data['title'] ?? $s->data['title_1'] ?? $s->data['label'] ?? null);
            $rows = collect($s->data ?? [])->first(fn ($v) => is_array($v) && array_is_list($v));
          @endphp
          <li wire:key="sec-{{ $s->id }}" wire:sort:item="{{ $s->id }}" @class(['card flex items-center gap-3 p-3 sm:p-4', 'opacity-60' => ! $s->is_visible])>
            <span class="text-muted cursor-grab max-md:hidden" title="{{ __('admin.actions.drag') }}"><x-admin.icon name="grip" class="size-4"/></span>
            <span class="grid place-items-center size-9 rounded-xl bg-brand-soft text-brand font-extrabold text-sm shrink-0">{{ $loop->iteration }}</span>
            <div class="flex-1 min-w-0">
              <p class="font-bold">{{ __('admin.sections.names.'.$s->key) }}</p>
              <p class="text-xs text-muted truncate">{{ isset($schema['hint']) ? __('admin.'.$schema['hint']) : (\Illuminate\Support\Str::limit($summary, 60) ?: ($rows ? trans_choice('admin.sections.items_count', count($rows), ['count' => count($rows)]) : (empty($schema['fields']) ? __('admin.sections.no_fields') : ''))) }}</p>
            </div>
            <x-admin.toggle :on="$s->is_visible" size="sm" :label="__('admin.pages.visible')" wire:click="toggle({{ $s->id }}, 'is_visible')"/>
            @if (! empty($schema['fields']))
              <button type="button" wire:click="editSection('{{ $s->key }}')" class="btn btn-soft btn-sm" aria-label="{{ __('admin.sections.edit', ['name' => __('admin.sections.names.'.$s->key)]) }}"><x-admin.icon name="edit" class="size-4"/><span class="max-sm:hidden">{{ __('admin.actions.edit') }}</span></button>
            @endif
          </li>
        @endforeach
      </ul>
      <p class="hint mt-2">{{ __('admin.pages.sort_hint') }}</p>
    </section>

    <form wire:submit="saveSeo" x-data="dirty" class="min-w-0">
      <x-admin.card :title="__('admin.seo.title')" :subtitle="__('admin.seo.subtitle')">
        <div class="space-y-4" x-data="{ get title() { return $wire.seo.title.ar }, get desc() { return $wire.seo.description.ar } }">
          <x-admin.google-preview :url="lroute('site.'.$page->key, [], 'ar')" />
          <x-admin.trans-input name="seo.title" :label="__('admin.seo.page_title')" :counter="60" maxlength="120" :hint="__('admin.seo.page_title_hint')" />
          <x-admin.trans-input name="seo.description" :label="__('admin.seo.page_description')" textarea rows="3" :counter="160" maxlength="300" />
          <x-admin.image-upload model="ogImage" :current="$page->og_image" :label="__('admin.seo.og_image')" :hint="__('admin.seo.og_image_hint')" aspect="aspect-[1200/630]" />
          <div class="divide-y divide-line">
            @foreach (array_filter(['in_sitemap', 'noindex', $page->key === 'home' ? null : 'is_active']) as $flag)
              <div class="flex items-center justify-between gap-3 py-2">
                <div><p class="text-sm font-bold">{{ __('admin.seo.'.$flag) }}</p><p class="text-xs text-muted">{{ __('admin.seo.'.$flag.'_hint') }}</p></div>
                <x-admin.toggle :on="$seo[$flag]" :label="__('admin.seo.'.$flag)" wire:click="$toggle('seo.{{ $flag }}')" />
              </div>
            @endforeach
          </div>
        </div>
      </x-admin.card>
      <x-admin.save-bar target="saveSeo" :label="__('admin.seo.save')" />
    </form>
  </div>

  <x-admin.modal wire:model="showForm" wide :title="$editingKey ? __('admin.sections.edit', ['name' => __('admin.sections.names.'.$editingKey)]) : ''">
    @if ($editingSchema)
      <form wire:submit="saveSection" id="section-form" class="space-y-5">
        @if (isset($editingSchema['hint']))<p class="rounded-xl bg-info-soft text-info px-3 py-2 text-sm">{{ __('admin.'.$editingSchema['hint']) }}</p>@endif
        @foreach ($editingSchema['fields'] as $f)
          @include('livewire.admin.pages.field', ['f' => $f, 'path' => $f['name']])
        @endforeach
      </form>
    @endif
    <x-slot:footer>
      <button type="button" class="btn btn-outline" @click="open = false">{{ __('admin.actions.cancel') }}</button>
      <button type="submit" form="section-form" class="btn btn-primary" wire:loading.attr="disabled" wire:target="saveSection,uploads">{{ __('admin.actions.save') }}</button>
    </x-slot:footer>
  </x-admin.modal>
</div>
