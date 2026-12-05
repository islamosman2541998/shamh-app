<div>
  <x-admin.page-header :title="__('admin.nav.gallery')" :subtitle="__('admin.gallery.subtitle')" />

  <label x-data="{ over: false }" @dragover.prevent="over = true" @dragleave.prevent="over = false"
         @drop.prevent="over = false; $refs.files.files = $event.dataTransfer.files; $refs.files.dispatchEvent(new Event('change', { bubbles: true }))"
         :class="over ? 'border-brand bg-brand-soft' : 'border-line bg-surface hover:border-brand'"
         class="mb-5 flex flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed px-6 py-8 text-center cursor-pointer transition">
    <span class="grid place-items-center size-12 rounded-2xl bg-brand-soft text-brand"><x-admin.icon name="image" class="size-6"/></span>
    <span class="font-bold">{{ __('admin.gallery.drop') }}</span>
    <span class="text-xs text-muted">{{ __('admin.gallery.drop_hint') }}</span>
    <span wire:loading wire:target="uploads" class="text-sm font-bold text-brand">{{ __('admin.form.uploading') }}</span>
    <input x-ref="files" type="file" multiple accept="image/jpeg,image/png,image/webp" wire:model="uploads" class="sr-only">
  </label>
  @error('uploads.*')<p class="error mb-3" role="alert">{{ $message }}</p>@enderror

  @if ($images->isEmpty())
    <x-admin.empty icon="image" :title="__('admin.gallery.empty_title')" :text="__('admin.gallery.empty_text')" />
  @else
    <ul class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3" wire:sort="sortItem">
      @foreach ($images as $img)
        <li wire:key="img-{{ $img->id }}" wire:sort:item="{{ $img->id }}" class="card overflow-hidden flex flex-col">
          <div class="relative aspect-[4/3] bg-surface-2 cursor-grab">
            <img src="{{ \App\Support\ImageStore::url($img->image, 480) }}" alt="{{ $img->alt }}" class="size-full object-cover" loading="lazy">
            @unless ($img->is_active)<span class="absolute top-2 start-2 chip bg-ink/80 text-surface">{{ __('admin.gallery.hidden') }}</span>@endunless
          </div>
          <div class="p-3 space-y-2 text-xs">
            <p class="truncate text-muted" title="{{ $img->getTranslation('alt', 'ar', false) }}">{{ $img->getTranslation('alt', 'ar', false) ?: __('admin.gallery.no_alt') }}</p>
            <div class="flex flex-wrap gap-1">
              @foreach (['on_home', 'on_about', 'on_bride'] as $place)
                <button type="button" wire:click="toggle({{ $img->id }}, '{{ $place }}')" aria-pressed="{{ $img->{$place} ? 'true' : 'false' }}"
                        @class(['chip border transition', 'bg-brand-soft border-brand/40 text-ink' => $img->{$place}, 'border-line text-muted line-through' => ! $img->{$place}])>{{ __('admin.gallery.places.'.$place) }}</button>
              @endforeach
            </div>
            <div class="flex items-center justify-between pt-1">
              <x-admin.toggle :on="$img->is_active" size="sm" :label="__('admin.gallery.visible')" wire:click="toggle({{ $img->id }}, 'is_active')"/>
              <div class="flex">
                <button type="button" wire:click="edit({{ $img->id }})" class="icon-btn size-9" aria-label="{{ __('admin.gallery.edit_alt') }}"><x-admin.icon name="edit" class="size-4"/></button>
                <button type="button" class="icon-btn size-9 text-bad" aria-label="{{ __('admin.actions.delete') }}" @click="$store.confirm.ask({ title: @js(__('admin.gallery.delete_title')), body: @js(__('admin.gallery.delete_body')), confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $img->id }}))"><x-admin.icon name="trash" class="size-4"/></button>
              </div>
            </div>
          </div>
        </li>
      @endforeach
    </ul>
    <p class="hint mt-2">{{ __('admin.gallery.sort_hint') }}</p>
  @endif

  <x-admin.modal wire:model="showForm" :title="__('admin.gallery.edit_alt')">
    @if ($current)<img src="{{ \App\Support\ImageStore::url($current->image, 960) }}" alt="" class="w-full rounded-xl mb-4 aspect-[16/10] object-cover">@endif
    <form wire:submit="saveAlt" id="alt-form" class="space-y-4">
      <x-admin.trans-input name="alt" :label="__('admin.gallery.alt')" maxlength="160" :hint="__('admin.gallery.alt_hint')" />
    </form>
    <x-slot:footer>
      <button type="button" class="btn btn-outline" @click="open = false">{{ __('admin.actions.cancel') }}</button>
      <button type="submit" form="alt-form" class="btn btn-primary">{{ __('admin.actions.save') }}</button>
    </x-slot:footer>
  </x-admin.modal>
</div>
