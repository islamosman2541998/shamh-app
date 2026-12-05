<div>
  <a href="{{ route('admin.services.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-bold text-muted hover:text-ink mb-3"><x-admin.icon name="chevron" class="size-4 ltr:rotate-180"/>{{ __('admin.nav.services') }}</a>
  <x-admin.page-header :title="$service ? __('admin.services.edit_title') : __('admin.services.create_title')" :subtitle="$service?->getTranslation('name', 'ar')" />

  <form wire:submit="save" x-data="dirty" class="grid grid-cols-1 lg:grid-cols-[1.5fr_1fr] gap-4 items-start">
    <div class="space-y-4">
      <x-admin.card :title="__('admin.services.basics')">
        <div class="space-y-4">
          <x-admin.select name="form.category_id" :label="__('admin.services.f.category')">
            <option value="">{{ __('admin.services.choose_category') }}</option>
            @foreach ($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
          </x-admin.select>
          <x-admin.trans-input name="form.name" :label="__('admin.services.f.name')" maxlength="120" />
          <x-admin.trans-input name="form.short" :label="__('admin.services.f.short')" textarea rows="3" maxlength="400" :hint="__('admin.services.f.short_hint')" />
          <x-admin.trans-input name="form.badge" :label="__('admin.services.f.badge')" maxlength="30" :hint="__('admin.services.f.badge_hint')" />
        </div>
      </x-admin.card>
      <x-admin.card :title="__('admin.services.details')" :subtitle="__('admin.services.details_hint')">
        <div class="space-y-5">
          <x-admin.trans-list name="form.tags" :label="__('admin.services.f.tags')" :max="8" />
          <x-admin.trans-list name="form.includes" :label="__('admin.services.f.includes')" :max="12" />
        </div>
      </x-admin.card>
    </div>
    <div class="space-y-4">
      <x-admin.card :title="__('admin.services.f.image')">
        <x-admin.image-upload model="photo" :current="$removeImage ? null : $service?->image" remove="clearImage" :hint="__('admin.services.f.image_hint')" />
      </x-admin.card>
      <x-admin.card :title="__('admin.services.visibility')">
        <div class="divide-y divide-line -my-2">
          @foreach (['is_active', 'show_on_home', 'in_booking_form'] as $flag)
            <div class="flex items-center justify-between gap-4 py-2">
              <div><p class="text-sm font-bold">{{ __('admin.services.f.'.$flag) }}</p><p class="text-xs text-muted">{{ __('admin.services.f.'.$flag.'_hint') }}</p></div>
              <x-admin.toggle :on="$form[$flag]" :label="__('admin.services.f.'.$flag)" wire:click="$toggle('form.{{ $flag }}')" />
            </div>
          @endforeach
        </div>
      </x-admin.card>
      <x-admin.save-bar :label="$service ? __('admin.actions.save') : __('admin.services.add')" />
    </div>
  </form>
</div>
