<div>
  <x-admin.page-header :title="__('admin.nav.notifications')" :subtitle="trans_choice('admin.notifications.unread_count', $unread, ['count' => $unread])">
    <x-slot:actions>
      @if ($unread)<button type="button" wire:click="markAllRead" class="btn btn-outline"><x-admin.icon name="check"/>{{ __('admin.notifications.mark_all') }}</button>@endif
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mb-4">
    <x-admin.toggle :on="$unreadOnly" :label="__('admin.notifications.unread_only')" :show-label="true" wire:click="$toggle('unreadOnly')" />
  </div>

  @if ($items->isEmpty())
    <x-admin.empty icon="bell" :title="__('admin.notifications.empty')" />
  @else
    <div class="card divide-y divide-line">
      @foreach ($items as $n)
        <button type="button" wire:key="n-{{ $n->id }}" wire:click="open('{{ $n->id }}')" @class(['w-full text-start flex items-center gap-3 p-4 hover:bg-surface-2 transition', 'bg-brand-soft/40' => ! $n->read_at])>
          <span class="grid place-items-center size-10 rounded-full bg-brand-soft text-brand shrink-0"><x-admin.icon name="inbox" class="size-5"/></span>
          <span class="min-w-0 flex-1">
            <span class="block font-bold truncate">{{ ($n->data['type'] ?? '') === 'bride' ? __('admin.notifications.new_bride') : __('admin.notifications.new_request') }}: {{ $n->data['name'] ?? '' }}</span>
            <span class="block text-xs text-muted" title="{{ $n->created_at->format('Y-m-d H:i') }}">{{ $n->created_at->diffForHumans() }}</span>
          </span>
          @unless ($n->read_at)<span class="size-2.5 rounded-full bg-brand shrink-0" aria-label="{{ __('admin.notifications.unread') }}"></span>@endunless
        </button>
      @endforeach
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
  @endif
</div>
