<form wire:submit="save('login')" x-data="dirty" class="space-y-4">
  <x-admin.card :title="__('admin.settings.login_address')" :subtitle="__('admin.settings.login_address_hint')">
    <div x-data="{ path: @entangle('s.login.path'), current: @js(settings('login.path')) }">
      <label class="label" for="login-path">{{ __('admin.settings.f.login_path') }}</label>
      <div class="flex items-stretch rounded-xl border border-line bg-surface-2 overflow-hidden focus-within:border-brand" dir="ltr">
        <span class="px-3 grid place-items-center text-sm text-muted border-e border-line max-sm:hidden">{{ rtrim(url('/'), '/') }}/</span>
        <input id="login-path" x-model="path" class="flex-1 min-w-0 bg-transparent px-3 min-h-11 text-[15px] focus:outline-none" autocomplete="off">
      </div>
      @error('s.login.path')<p class="error" role="alert">{{ $message }}</p>@enderror
      <p class="mt-2 text-sm text-warn" x-show="path !== current" x-cloak>{{ __('admin.settings.login_path_warning') }} <bdi dir="ltr" class="font-bold" x-text="@js(rtrim(url('/'), '/').'/') + path"></bdi></p>
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.login_look')">
    <div class="space-y-4">
      <x-admin.trans-input name="s.login.title" :label="__('admin.settings.f.login_title')" maxlength="120" />
      <x-admin.trans-input name="s.login.subtitle" :label="__('admin.settings.f.login_subtitle')" textarea rows="2" maxlength="300" />
      <div class="grid sm:grid-cols-2 gap-4">
        <x-admin.setting-image upload="login_image" :label="__('admin.settings.f.login_image')" aspect="aspect-[4/3]" />
        <x-admin.setting-image upload="login_logo" :label="__('admin.settings.f.login_logo')" />
      </div>
      <x-admin.color-field path="s.login.primary" :label="__('admin.settings.f.login_primary')" />
      <a href="{{ route('login') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><x-admin.icon name="external" class="size-4"/>{{ __('admin.settings.login_preview') }}</a>
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.login_options')">
    <div class="divide-y divide-line -my-2">
      <x-admin.toggle-row path="s.login.remember" :label="__('admin.settings.f.remember')" :hint="__('admin.settings.f.remember_hint')" />
      <x-admin.toggle-row path="s.login.forgot" :label="__('admin.settings.f.forgot')" :hint="__('admin.settings.f.forgot_hint')" />
      <x-admin.toggle-row path="s.login.lang_switch" :label="__('admin.settings.f.lang_switch')" />
    </div>
  </x-admin.card>

  <x-admin.card :title="__('admin.settings.login_security')">
    <div class="grid sm:grid-cols-2 gap-4">
      <x-admin.input name="s.login.max_attempts" type="number" min="1" max="20" :label="__('admin.settings.f.max_attempts')" :hint="__('admin.settings.f.max_attempts_hint')" />
      <x-admin.input name="s.login.lockout_minutes" type="number" min="1" max="1440" :label="__('admin.settings.f.lockout_minutes')" />
    </div>
  </x-admin.card>
  <x-admin.save-bar target="save" />
</form>
