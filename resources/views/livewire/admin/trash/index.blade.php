<div>
  <x-admin.page-header :title="__('admin.nav.trash')" :subtitle="__('admin.trash.subtitle')" />

  <div class="flex gap-2 overflow-x-auto pb-1 mb-4" role="tablist">
    @foreach (array_keys(\App\Livewire\Admin\Trash\Index::TYPES) as $t)
      <button type="button" role="tab" wire:click="$set('type', '{{ $t }}')" aria-selected="{{ $type === $t ? 'true' : 'false' }}"
              @class(['shrink-0 rounded-full px-4 min-h-10 text-sm font-bold border transition', 'bg-brand text-white border-brand dark:text-[#1C1814]' => $type === $t, 'bg-surface border-line text-muted hover:text-ink' => $type !== $t])>
        {{ __('admin.trash.types.'.$t) }} <span class="ms-1 opacity-70">{{ $counts[$t] }}</span>
      </button>
    @endforeach
  </div>

  @if ($items->isEmpty())
    <x-admin.empty icon="trash" :title="__('admin.trash.empty')" :text="__('admin.trash.empty_text')" />
  @else
    <div class="card divide-y divide-line">
      @foreach ($items as $item)
        <div class="flex items-center gap-3 p-4" wire:key="trash-{{ $type }}-{{ $item->id }}">
          @if (in_array($type, ['services', 'gallery']) && $item->image)
            <img src="{{ \App\Support\ImageStore::url($item->image, 480) }}" alt="" class="size-12 rounded-xl object-cover shrink-0" loading="lazy">
          @endif
          <div class="flex-1 min-w-0">
            <p class="font-bold truncate">{{ \App\Support\ActivityLogger::label($item) }}</p>
            <p class="text-xs text-muted">{{ __('admin.trash.deleted_at', ['date' => $item->deleted_at->diffForHumans()]) }}</p>
          </div>
          <button type="button" wire:click="restore({{ $item->id }})" class="btn btn-soft btn-sm"><x-admin.icon name="restore" class="size-4"/>{{ __('admin.actions.restore') }}</button>
          <button type="button" class="icon-btn text-bad" aria-label="{{ __('admin.actions.delete_forever') }}" title="{{ __('admin.actions.delete_forever') }}"
                  @click="$store.confirm.ask({ title: @js(__('admin.trash.force_title')), body: @js(__('admin.trash.force_body')), confirm: @js(__('admin.actions.delete_forever')) }, () => $wire.forceDelete({{ $item->id }}))"><x-admin.icon name="trash" class="size-4"/></button>
        </div>
      @endforeach
    </div>
  @endif
</div>
