<form wire:submit="save('admin-design')" x-data="dirty" class="space-y-4">
  <x-admin.card :title="__('admin.settings.tabs.admin-design')" :subtitle="__('admin.settings.admin_design_hint')">
    <div class="space-y-4">
      <div>
        <p class="label">{{ __('admin.settings.f.default_theme') }}</p>
        <div class="grid grid-cols-3 gap-2" role="radiogroup">
          @foreach (['light' => 'sun', 'dark' => 'moon', 'system' => 'settings'] as $mode => $icon)
            <button type="button" role="radio" aria-checked="{{ $s['admin']['theme'] === $mode ? 'true' : 'false' }}" wire:click="$set('s.admin.theme', '{{ $mode }}')"
                    @class(['flex flex-col items-center gap-2 rounded-2xl border p-4 text-sm font-bold transition', 'border-brand bg-brand-soft' => $s['admin']['theme'] === $mode, 'border-line hover:border-brand' => $s['admin']['theme'] !== $mode])>
              <x-admin.icon :name="$icon"/>{{ __('admin.settings.theme.'.$mode) }}
            </button>
          @endforeach
        </div>
        <p class="hint">{{ __('admin.settings.f.default_theme_hint') }}</p>
      </div>
      <x-admin.color-field path="s.admin.primary" :label="__('admin.settings.f.admin_primary')" />
      <x-admin.toggle-row path="s.admin.sidebar_compact" :label="__('admin.settings.f.sidebar_compact')" :hint="__('admin.settings.f.sidebar_compact_hint')" />
      <x-admin.setting-image upload="admin_logo" :label="__('admin.settings.f.admin_logo')" />
    </div>
  </x-admin.card>
  <x-admin.save-bar target="save" />
</form>
