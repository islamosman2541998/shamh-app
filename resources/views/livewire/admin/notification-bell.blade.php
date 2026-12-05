<div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false" wire:poll.30s>
  <button type="button" class="icon-btn relative" @click="open = !open" :aria-expanded="open" aria-label="{{ __('admin.nav.notifications') }}@if ($unread) ({{ $unread }})@endif">
    <x-admin.icon name="bell"/>
    @if ($unread)<span class="absolute top-1.5 end-1.5 min-w-[18px] h-[18px] px-1 grid place-items-center rounded-full bg-bad text-white text-[10px] font-extrabold">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
  </button>
  <div x-cloak x-show="open" x-transition.origin.top class="absolute end-0 mt-2 w-[min(22rem,calc(100vw-1.5rem))] card z-50 overflow-hidden" style="box-shadow:var(--shadow-pop)">
    <div class="flex items-center justify-between px-4 py-3 border-b border-line">
      <p class="font-extrabold">{{ __('admin.nav.notifications') }}</p>
      @if ($unread)<button type="button" wire:click="markAllRead" class="text-xs font-bold text-brand hover:underline">{{ __('admin.notifications.mark_all') }}</button>@endif
    </div>
    <ul class="max-h-96 overflow-y-auto divide-y divide-line">
      @forelse ($items as $n)
        <li>
          <button type="button" wire:click="open('{{ $n->id }}')" class="w-full text-start flex gap-3 px-4 py-3 hover:bg-surface-2 {{ $n->read_at ? '' : 'bg-brand-soft/40' }}">
            <span class="mt-0.5 grid place-items-center size-9 rounded-full bg-brand-soft text-brand shrink-0"><x-admin.icon name="inbox" class="size-4"/></span>
            <span class="min-w-0 flex-1">
              <span class="block text-sm font-bold truncate">{{ ($n->data['type'] ?? '') === 'bride' ? __('admin.notifications.new_bride') : __('admin.notifications.new_request') }}: {{ $n->data['name'] ?? '' }}</span>
              <span class="block text-xs text-muted">{{ $n->created_at->diffForHumans() }}</span>
            </span>
            @unless ($n->read_at)<span class="mt-2 size-2 rounded-full bg-brand shrink-0" aria-label="{{ __('admin.notifications.unread') }}"></span>@endunless
          </button>
        </li>
      @empty
        <li class="px-4 py-10 text-center text-sm text-muted">{{ __('admin.notifications.empty') }}</li>
      @endforelse
    </ul>
    <a href="{{ route('admin.notifications') }}" wire:navigate class="block text-center text-sm font-bold text-brand hover:underline px-4 py-3 border-t border-line">{{ __('admin.notifications.see_all') }}</a>
  </div>
</div>
