<div>
  <x-admin.page-header :title="__('admin.nav.requests')" :subtitle="__('admin.requests.subtitle')">
    <x-slot:actions>
      @can('requests.export')
        <a href="{{ route('admin.requests.export', array_filter(['status' => $status, 'type' => $type, 'from' => $from, 'to' => $to])) }}" class="btn btn-outline"><x-admin.icon name="download"/>{{ __('admin.requests.export') }}</a>
      @endcan
    </x-slot:actions>
  </x-admin.page-header>

  {{-- Status tabs --}}
  <div class="flex gap-2 overflow-x-auto pb-1 -mx-1 px-1 mb-4" role="tablist">
    @foreach (['' => 'all', 'new' => 'new', 'contacted' => 'contacted', 'booked' => 'booked', 'cancelled' => 'cancelled'] as $val => $key)
      <button type="button" role="tab" wire:click="$set('status', '{{ $val }}')" aria-selected="{{ $status === $val ? 'true' : 'false' }}"
              @class(['shrink-0 rounded-full px-4 min-h-10 text-sm font-bold border transition', 'bg-brand text-white border-brand dark:text-[#1C1814]' => $status === $val, 'bg-surface border-line text-muted hover:text-ink' => $status !== $val])>
        {{ $key === 'all' ? __('admin.requests.all') : __('admin.requests.status.'.$key) }}
        <span class="ms-1 opacity-70">{{ $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0) }}</span>
      </button>
    @endforeach
  </div>

  <div class="card p-3 sm:p-4 mb-4 grid gap-3 sm:grid-cols-[1fr_auto_auto_auto] items-end">
    <div class="relative">
      <x-admin.icon name="search" class="absolute top-1/2 -translate-y-1/2 start-3.5 text-muted size-4"/>
      <input type="search" wire:model.live.debounce.350ms="search" placeholder="{{ __('admin.requests.search_ph') }}" class="field ps-10" aria-label="{{ __('admin.actions.search') }}">
    </div>
    <select wire:model.live="type" class="field sm:w-40" aria-label="{{ __('admin.requests.col.type') }}">
      <option value="">{{ __('admin.requests.all_types') }}</option>
      @foreach (\App\Models\BookingRequest::TYPES as $t)<option value="{{ $t }}">{{ __('admin.requests.type.'.$t) }}</option>@endforeach
    </select>
    <div class="grid grid-cols-2 gap-2 sm:contents">
      <label class="sr-only" for="from">{{ __('admin.requests.from') }}</label>
      <input id="from" type="date" wire:model.live="from" class="field sm:w-40" title="{{ __('admin.requests.from') }}">
      <label class="sr-only" for="to">{{ __('admin.requests.to') }}</label>
      <input id="to" type="date" wire:model.live="to" class="field sm:w-40" title="{{ __('admin.requests.to') }}">
    </div>
    @if ($search || $type || $from || $to || $status)
      <button type="button" wire:click="clearFilters" class="btn btn-ghost btn-sm sm:col-span-4 justify-self-start">{{ __('admin.actions.clear') }}</button>
    @endif
  </div>

  @if ($rows->isEmpty())
    <x-admin.empty icon="inbox" :title="__('admin.requests.empty_title')" :text="__('admin.requests.empty_text')" />
  @else
    <x-admin.table wire:loading.class="opacity-60">
      <x-slot:head>
        <x-admin.th field="name" :sort-field="$sortField" :sort-dir="$sortDir">{{ __('admin.requests.col.name') }}</x-admin.th>
        <x-admin.th>{{ __('admin.requests.col.type') }}</x-admin.th>
        <x-admin.th>{{ __('admin.requests.col.services') }}</x-admin.th>
        <x-admin.th>{{ __('admin.requests.col.when') }}</x-admin.th>
        <x-admin.th field="status" :sort-field="$sortField" :sort-dir="$sortDir">{{ __('admin.requests.col.status') }}</x-admin.th>
        <x-admin.th field="created_at" :sort-field="$sortField" :sort-dir="$sortDir">{{ __('admin.requests.col.date') }}</x-admin.th>
        <x-admin.th><span class="sr-only">{{ __('admin.requests.col.actions') }}</span></x-admin.th>
      </x-slot:head>
      @foreach ($rows as $r)
        <tr wire:key="req-{{ $r->id }}">
          <td class="cell-main">
            <a href="{{ route('admin.requests.show', $r) }}" wire:navigate class="font-bold hover:text-brand">{{ $r->name }}</a>
            <div class="text-xs text-muted" dir="ltr">{{ \App\Support\Phone::display($r->phone) }}</div>
          </td>
          <td data-label="{{ __('admin.requests.col.type') }}">{{ __('admin.requests.type.'.$r->type) }}</td>
          <td data-label="{{ __('admin.requests.col.services') }}" class="max-w-56"><span class="line-clamp-2">{{ $r->type === 'bride' ? ($r->wedding_date ? __('admin.requests.wedding_on', ['date' => $r->wedding_date->translatedFormat('j M Y')]) : '—') : (implode('، ', $r->serviceNames(app()->getLocale())) ?: '—') }}</span></td>
          <td data-label="{{ __('admin.requests.col.when') }}">{{ trim(($r->day ?? '').' '.($r->time ?? '')) ?: '—' }}</td>
          <td data-label="{{ __('admin.requests.col.status') }}">
            @can('requests.update')
              <select wire:change="setStatus({{ $r->id }}, $event.target.value)" class="field min-h-9 py-1 text-sm w-auto" aria-label="{{ __('admin.requests.col.status') }}">
                @foreach (\App\Models\BookingRequest::STATUSES as $st)<option value="{{ $st }}" @selected($r->status === $st)>{{ __('admin.requests.status.'.$st) }}</option>@endforeach
              </select>
            @else
              @include('livewire.admin.requests.status-badge', ['status' => $r->status])
            @endcan
          </td>
          <td data-label="{{ __('admin.requests.col.date') }}" class="whitespace-nowrap text-muted" title="{{ $r->created_at->format('Y-m-d H:i') }}">{{ $r->created_at->diffForHumans() }}</td>
          <td class="cell-actions">
            <div class="flex items-center justify-end gap-1">
              <a href="{{ \App\Support\WhatsApp::url('', $r->phone) }}" target="_blank" rel="noopener" class="icon-btn size-9 text-ok" title="{{ __('admin.requests.whatsapp') }}" aria-label="{{ __('admin.requests.whatsapp') }}"><x-admin.icon name="wa" class="size-[18px]"/></a>
              <a href="tel:{{ $r->phone }}" class="icon-btn size-9" title="{{ __('admin.requests.call') }}" aria-label="{{ __('admin.requests.call') }}"><x-admin.icon name="phone" class="size-[18px]"/></a>
              <button type="button" class="icon-btn size-9" x-data @click="navigator.clipboard.writeText(@js($r->phone)); $store.toasts.add('success', @js(__('admin.requests.phone_copied')))" title="{{ __('admin.requests.copy_phone') }}" aria-label="{{ __('admin.requests.copy_phone') }}"><x-admin.icon name="copy" class="size-[18px]"/></button>
              @can('requests.delete')
                <button type="button" class="icon-btn size-9 text-bad" title="{{ __('admin.actions.delete') }}" aria-label="{{ __('admin.actions.delete') }}"
                        @click="$store.confirm.ask({ title: @js(__('admin.requests.delete_title')), body: @js(__('admin.requests.delete_body', ['name' => $r->name])), confirm: @js(__('admin.actions.yes_delete')) }, () => $wire.delete({{ $r->id }}))"><x-admin.icon name="trash" class="size-[18px]"/></button>
              @endcan
            </div>
          </td>
        </tr>
      @endforeach
      <x-slot:footer>{{ $rows->links() }}</x-slot:footer>
    </x-admin.table>
  @endif
</div>
