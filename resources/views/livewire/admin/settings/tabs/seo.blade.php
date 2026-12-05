<form wire:submit="save('seo')" x-data="dirty" class="space-y-4">
  <x-admin.card :title="__('admin.settings.seo_defaults')" :subtitle="__('admin.settings.seo_defaults_hint')">
    <div class="space-y-4" x-data="{ get title() { return ($wire.s.seo.title_pattern || '').replace('{page}', @js(__('admin.pages.names.services'))).replace('{site}', $wire.s.general.site_name.ar) }, get desc() { return $wire.s.seo.description.ar } }">
      <x-admin.google-preview :url="url('/services')" />
      <x-admin.input name="s.seo.title_pattern" dir="ltr" :label="__('admin.settings.f.title_pattern')" :hint="__('admin.settings.f.title_pattern_hint')" />
      <x-admin.trans-input name="s.seo.description" :label="__('admin.settings.f.seo_description')" textarea rows="3" :counter="160" maxlength="300" />
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.verification')" :subtitle="__('admin.settings.verification_hint')">
    <div class="grid sm:grid-cols-2 gap-4">
      <x-admin.input name="s.seo.google_verification" dir="ltr" :label="__('admin.settings.f.google_verification')" />
      <x-admin.input name="s.seo.bing_verification" dir="ltr" :label="__('admin.settings.f.bing_verification')" />
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.tracking')" :subtitle="__('admin.settings.tracking_hint')">
    <div class="space-y-3">
      @foreach (['ga4' => 'G-XXXXXXX', 'gtm' => 'GTM-XXXXXX', 'snap_pixel' => '0000-…'] as $key => $ph)
        @php($flag = $key === 'snap_pixel' ? 'snap_on' : $key.'_on')
        <div class="grid sm:grid-cols-[1fr_auto] gap-3 items-end">
          <x-admin.input :name="'s.seo.'.$key" dir="ltr" :label="__('admin.settings.f.'.$key)" :placeholder="$ph" />
          <x-admin.toggle :on="(bool) $s['seo'][$flag]" :label="__('admin.settings.f.tracking_on')" :show-label="true" wire:click="$toggle('s.seo.{{ $flag }}')" />
        </div>
      @endforeach
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.business')" :subtitle="__('admin.settings.business_hint')">
    <div class="space-y-4">
      <x-admin.trans-input name="s.seo.business.name" :label="__('admin.settings.f.business_name')" maxlength="120" />
      <div class="grid sm:grid-cols-2 gap-4">
        <x-admin.select name="s.seo.business.type" :label="__('admin.settings.f.business_type')" :options="collect(\App\Livewire\Admin\Settings\Index::BUSINESS_TYPES)->mapWithKeys(fn ($t) => [$t => __('admin.settings.business_types.'.$t)])->all()" />
        <x-admin.input name="s.seo.business.phone" dir="ltr" :label="__('admin.settings.f.phone')" />
      </div>
      <x-admin.trans-input name="s.seo.business.address" :label="__('admin.settings.f.address')" maxlength="200" />
      <div class="grid sm:grid-cols-3 gap-4">
        <x-admin.input name="s.seo.business.city" :label="__('admin.settings.f.city')" />
        <x-admin.input name="s.seo.business.lat" dir="ltr" :label="__('admin.settings.f.lat')" placeholder="24.7136" />
        <x-admin.input name="s.seo.business.lng" dir="ltr" :label="__('admin.settings.f.lng')" placeholder="46.6753" />
      </div>
      <x-admin.input name="s.seo.business.hours" dir="ltr" :label="__('admin.settings.f.business_hours')" :hint="__('admin.settings.f.business_hours_hint')" placeholder="Sa-Th 10:00-22:00" />
    </div>
  </x-admin.card>
  <x-admin.save-bar target="save" />
</form>
