<form wire:submit="save('contact')" x-data="dirty" class="space-y-4">
  <x-admin.card :title="__('admin.settings.tabs.contact')" :subtitle="__('admin.settings.contact_hint')">
    <div class="grid sm:grid-cols-2 gap-4">
      <x-admin.input name="s.contact.whatsapp" dir="ltr" :label="__('admin.settings.f.whatsapp')" :hint="__('admin.settings.f.whatsapp_hint')" />
      <x-admin.input name="s.contact.phone" dir="ltr" :label="__('admin.settings.f.phone')" />
      <x-admin.input name="s.contact.snapchat" dir="ltr" :label="__('admin.settings.f.snapchat')" />
      <x-admin.input name="s.contact.instagram" dir="ltr" :label="__('admin.settings.f.instagram')" :hint="__('admin.settings.f.optional_social')" />
      <x-admin.input name="s.contact.tiktok" dir="ltr" :label="__('admin.settings.f.tiktok')" :hint="__('admin.settings.f.optional_social')" />
    </div>
    <div class="mt-4 space-y-4">
      <x-admin.trans-input name="s.contact.address" :label="__('admin.settings.f.address')" maxlength="200" />
      <x-admin.trans-input name="s.contact.hours" :label="__('admin.settings.f.hours')" textarea rows="2" maxlength="300" />
      <x-admin.trans-input name="s.contact.wa_message" :label="__('admin.settings.f.wa_message')" textarea rows="2" maxlength="300" :hint="__('admin.settings.f.wa_message_hint')" />
    </div>
  </x-admin.card>
  <x-admin.card :title="__('admin.settings.map')" :subtitle="__('admin.settings.map_hint')">
    <div class="space-y-4">
      <x-admin.input name="s.contact.map_url" dir="ltr" :label="__('admin.settings.f.map_url')" :hint="__('admin.settings.f.map_url_hint')" />
      <x-admin.textarea name="s.contact.map_embed" dir="ltr" rows="3" :label="__('admin.settings.f.map_embed')" :hint="__('admin.settings.f.map_embed_hint')" />
      @if (str_starts_with((string) settings('contact.map_embed'), 'https://'))
        <iframe src="{{ settings('contact.map_embed') }}" loading="lazy" class="w-full aspect-[16/9] rounded-2xl border border-line" title="{{ __('admin.settings.map') }}"></iframe>
      @endif
    </div>
  </x-admin.card>
  <x-admin.save-bar target="save" />
</form>
