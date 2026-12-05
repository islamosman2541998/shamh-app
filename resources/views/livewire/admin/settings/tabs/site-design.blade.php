<form wire:submit="save('site-design')" x-data="dirty" class="space-y-4">
  <x-admin.card :title="__('admin.settings.logos')">
    <div class="grid sm:grid-cols-2 gap-4">
      <x-admin.setting-image upload="design_logo_light" :label="__('admin.settings.f.logo_light')" :hint="__('admin.settings.f.logo_light_hint')" />
      <x-admin.setting-image upload="design_logo_dark" :label="__('admin.settings.f.logo_dark')" :hint="__('admin.settings.f.logo_dark_hint')" />
      <x-admin.setting-image upload="design_favicon" :label="__('admin.settings.f.favicon')" :hint="__('admin.settings.f.favicon_hint')" aspect="aspect-square max-w-40" />
      <x-admin.setting-image upload="design_og_default" :label="__('admin.settings.f.og_default')" :hint="__('admin.seo.og_image_hint')" aspect="aspect-[1200/630]" />
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.colors')" :subtitle="__('admin.settings.colors_hint')">
    <x-slot:actions><button type="button" wire:click="resetColors" class="btn btn-ghost btn-sm">{{ __('admin.settings.reset_colors') }}</button></x-slot:actions>
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
      @foreach (\App\Livewire\Admin\Settings\Index::COLORS as $c)
        <x-admin.color-field :path="'s.design.'.$c" :label="__('admin.settings.f.'.$c)" />
      @endforeach
    </div>
    {{-- Live preview built from the colours above --}}
    <div class="mt-5 rounded-2xl overflow-hidden border border-line" x-data
         :style="`--p:${$wire.s.design.color_taupe};--d:${$wire.s.design.color_deep};--c:${$wire.s.design.color_cream};--s:${$wire.s.design.color_sand};--g:${$wire.s.design.color_gold};--i:${$wire.s.design.color_ink}`">
      <div class="p-5" style="background:var(--d);color:#fff">
        <p class="text-xs opacity-75">{{ __('admin.settings.preview') }}</p>
        <p class="text-xl font-extrabold mt-1">{{ t_field(settings('general.site_name')) }}</p>
        <span class="inline-block mt-3 rounded-full px-4 py-2 text-sm font-bold" style="background:var(--c);color:var(--d)">{{ __('site.nav.book_wa') }}</span>
      </div>
      <div class="p-5 flex flex-wrap items-center gap-3" style="background:var(--c);color:var(--i)">
        <span class="rounded-full px-4 py-2 text-sm font-bold text-white" style="background:var(--p)">{{ __('site.card.book') }}</span>
        <span class="rounded-full px-3 py-1 text-xs font-bold" style="background:var(--s)">{{ __('admin.settings.preview_tag') }}</span>
        <span class="size-3 rounded-full" style="background:var(--g)"></span>
      </div>
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.font')">
    <div class="grid sm:grid-cols-2 gap-2" role="radiogroup">
      @foreach (\App\Livewire\Admin\Settings\Index::FONTS as $key => $name)
        <button type="button" role="radio" aria-checked="{{ ($s['design']['font'] ?? '') === $key ? 'true' : 'false' }}" wire:click="$set('s.design.font', '{{ $key }}')"
                @class(['text-start rounded-2xl border p-4 transition', 'border-brand bg-brand-soft' => ($s['design']['font'] ?? '') === $key, 'border-line hover:border-brand' => ($s['design']['font'] ?? '') !== $key])>
          <span class="block font-bold">{{ $name }}</span>
          <span class="block text-sm text-muted mt-1">{{ __('admin.settings.font_sample') }}</span>
        </button>
      @endforeach
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.motion')">
    <div class="divide-y divide-line -my-2">
      <x-admin.toggle-row path="s.design.preloader" :label="__('admin.settings.f.preloader')" :hint="__('admin.settings.f.preloader_hint')" />
      <x-admin.toggle-row path="s.design.animations" :label="__('admin.settings.f.animations')" :hint="__('admin.settings.f.animations_hint')" />
      <x-admin.toggle-row path="s.design.hero_motion" :label="__('admin.settings.f.hero_motion')" :hint="__('admin.settings.f.hero_motion_hint')" />
      <x-admin.toggle-row path="s.design.wa_fab" :label="__('admin.settings.f.wa_fab')" :hint="__('admin.settings.f.wa_fab_hint')" />
      <x-admin.toggle-row path="s.design.hero_info" :label="__('admin.settings.f.hero_info')" :hint="__('admin.settings.f.hero_info_hint')" />
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.footer')">
    <x-admin.trans-input name="s.design.copyright" :label="__('admin.settings.f.copyright')" maxlength="200" :hint="__('admin.settings.f.copyright_hint')" />
  </x-admin.card>
  <x-admin.save-bar target="save" />
</form>
