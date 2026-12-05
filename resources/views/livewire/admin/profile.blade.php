<div>
  <x-admin.page-header :title="__('admin.nav.profile')" :subtitle="__('admin.profile.subtitle')" />

  <div class="grid lg:grid-cols-2 gap-4 items-start">
    <form wire:submit="save" x-data="dirty">
      <x-admin.card :title="__('admin.profile.details')">
        <div class="space-y-4">
          <x-admin.image-upload model="avatar" :current="auth()->user()->avatar" :label="__('admin.profile.avatar')" aspect="aspect-square max-w-32 rounded-full" />
          <x-admin.input name="form.name" :label="__('admin.users.f.name')" />
          <x-admin.input name="form.email" type="email" dir="ltr" :label="__('admin.users.f.email')" />
          <x-admin.select name="form.locale" :label="__('admin.profile.language')" :options="['ar' => 'العربية', 'en' => 'English']" />
          <x-admin.select name="form.theme" :label="__('admin.profile.theme')" :options="['system' => __('admin.settings.theme.system'), 'light' => __('admin.settings.theme.light'), 'dark' => __('admin.settings.theme.dark')]" />
        </div>
      </x-admin.card>
      <x-admin.save-bar target="save" />
    </form>

    <form wire:submit="changePassword">
      <x-admin.card :title="__('admin.profile.password')">
        <div class="space-y-4">
          <x-admin.input name="pw.current" type="password" dir="ltr" autocomplete="current-password" :label="__('admin.profile.current_password')" />
          <x-admin.input name="pw.password" type="password" dir="ltr" autocomplete="new-password" :label="__('admin.profile.new_password')" :hint="__('admin.users.password_rule')" />
          <x-admin.input name="pw.password_confirmation" type="password" dir="ltr" autocomplete="new-password" :label="__('admin.profile.confirm_password')" />
          <button type="submit" class="btn btn-outline w-full sm:w-auto">{{ __('admin.profile.change_password') }}</button>
        </div>
      </x-admin.card>
    </form>
  </div>
</div>
