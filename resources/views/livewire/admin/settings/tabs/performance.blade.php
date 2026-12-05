<div class="space-y-4">
  <form wire:submit="save('performance')" x-data="dirty" class="space-y-4">
    <x-admin.card :title="__('admin.settings.tabs.performance')" :subtitle="__('admin.settings.performance_hint')">
      <x-admin.toggle-row path="s.performance.page_cache" :label="__('admin.settings.f.page_cache')" :hint="__('admin.settings.f.page_cache_hint')" />
      <div class="mt-4" x-data="{ q: @entangle('s.performance.image_quality') }">
        <label class="label" for="iq">{{ __('admin.settings.f.image_quality') }}: <span x-text="q"></span></label>
        <input id="iq" type="range" min="50" max="95" step="5" x-model.number="q" class="w-full accent-[var(--brand)]">
        <p class="hint">{{ __('admin.settings.f.image_quality_hint') }}</p>
      </div>
    </x-admin.card>
    <x-admin.save-bar target="save" />
  </form>

  <x-admin.card :title="__('admin.settings.cache')" :subtitle="__('admin.settings.cache_hint')">
    <button type="button" wire:click="clearCache" class="btn btn-outline">{{ __('admin.settings.clear_cache') }}</button>
  </x-admin.card>

  @role('super-admin')
    <x-admin.card :title="__('admin.settings.system')">
      <dl class="grid grid-cols-2 gap-2 text-sm" dir="ltr">
        <dt class="text-muted">PHP</dt><dd>{{ PHP_VERSION }}</dd>
        <dt class="text-muted">Laravel</dt><dd>{{ app()->version() }}</dd>
        <dt class="text-muted">Environment</dt><dd>{{ app()->environment() }}</dd>
        <dt class="text-muted">Mail driver</dt><dd>{{ config('mail.default') }}</dd>
      </dl>
    </x-admin.card>
  @endrole
</div>
