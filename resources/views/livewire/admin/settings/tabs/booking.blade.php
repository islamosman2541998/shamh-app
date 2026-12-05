<form wire:submit="save('booking')" x-data="dirty" class="space-y-4">
  <x-admin.card :title="__('admin.settings.tabs.booking')" :subtitle="__('admin.settings.booking_hint')">
    <p class="text-sm text-muted">{{ __('admin.settings.booking_services_note') }}
      @if (\Illuminate\Support\Facades\Route::has('admin.services.index'))<a href="{{ route('admin.services.index') }}" wire:navigate class="font-bold text-brand hover:underline">{{ __('admin.nav.services') }}</a>@endif
    </p>
  </x-admin.card>
  @foreach (\App\Livewire\Admin\Settings\Index::BOOKING_LISTS as $list)
    <x-admin.card :title="__('admin.settings.booking_lists.'.$list)" :subtitle="__('admin.settings.one_per_line')">
      <div class="grid sm:grid-cols-2 gap-4">
        <x-admin.textarea :name="'lists.'.$list.'.ar'" dir="rtl" rows="5" label="العربية" />
        <x-admin.textarea :name="'lists.'.$list.'.en'" dir="ltr" rows="5" label="English" />
      </div>
    </x-admin.card>
  @endforeach
  <x-admin.save-bar target="save" />
</form>
