<form wire:submit="save('general')" x-data="dirty" class="space-y-4">
  <x-admin.card :title="__('admin.settings.tabs.general')" :subtitle="__('admin.settings.general_hint')">
    <div class="space-y-4">
      <x-admin.trans-input name="s.general.site_name" :label="__('admin.settings.f.site_name')" maxlength="60" />
      <x-admin.trans-input name="s.general.tagline" :label="__('admin.settings.f.tagline')" maxlength="120" />
      <x-admin.trans-input name="s.general.footer_text" :label="__('admin.settings.f.footer_text')" textarea rows="2" maxlength="300" />
    </div>
  </x-admin.card>
  <x-admin.card :title="__('admin.settings.time')">
    <x-admin.select name="s.general.timezone" :label="__('admin.settings.f.timezone')" :hint="__('admin.settings.f.timezone_hint')" :options="array_combine(\App\Livewire\Admin\Settings\Index::TIMEZONES, \App\Livewire\Admin\Settings\Index::TIMEZONES)" />
  </x-admin.card>
  <x-admin.card :title="__('admin.settings.languages')">
    <x-admin.toggle-row path="s.general.english_enabled" :label="__('admin.settings.f.english_enabled')" :hint="__('admin.settings.f.english_enabled_hint')" />
  </x-admin.card>
  <x-admin.card :title="__('admin.settings.maintenance')">
    <x-admin.toggle-row path="s.general.maintenance" :label="__('admin.settings.f.maintenance')" :hint="__('admin.settings.f.maintenance_hint')" />
    <div class="mt-3"><x-admin.trans-input name="s.general.maintenance_message" :label="__('admin.settings.f.maintenance_message')" textarea rows="2" maxlength="500" /></div>
  </x-admin.card>
  <x-admin.save-bar target="save" />
</form>
