<div>
  <a href="{{ route('admin.requests.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-bold text-muted hover:text-ink mb-3"><x-admin.icon name="chevron" class="size-4 rtl:rotate-0 ltr:rotate-180"/>{{ __('admin.nav.requests') }}</a>
  <x-admin.page-header :title="$r->name" :subtitle="__('admin.requests.sent_at', ['date' => $r->created_at->translatedFormat('j F Y، g:i a')])">
    <x-slot:actions>
      <a href="{{ \App\Support\WhatsApp::url('', $r->phone) }}" target="_blank" rel="noopener" class="btn btn-primary"><x-admin.icon name="wa"/>{{ __('admin.requests.whatsapp') }}</a>
      <a href="tel:{{ $r->phone }}" class="btn btn-outline"><x-admin.icon name="phone"/>{{ __('admin.requests.call') }}</a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="grid grid-cols-1 lg:grid-cols-[1.4fr_1fr] gap-4 items-start">
    <x-admin.card :title="__('admin.requests.details')">
      @php
        $rows = array_filter([
          'phone' => '<bdi dir="ltr">'.e(\App\Support\Phone::display($r->phone)).'</bdi>',
          'type' => e(__('admin.requests.type.'.$r->type)),
          'services' => e(implode('، ', $r->serviceNames(app()->getLocale()))),
          'day' => e($r->day), 'time' => e($r->time),
          'wedding_date' => $r->wedding_date ? e($r->wedding_date->translatedFormat('j F Y')) : null,
          'guests' => e($r->guests), 'extras' => e(implode('، ', $r->extras ?? [])),
          'notes' => nl2br(e($r->notes)),
          'site_language' => e($r->locale === 'en' ? 'English' : 'العربية'),
          'source' => $r->source_page ? e(__('admin.pages.names.'.$r->source_page)) : null,
        ], fn ($v) => $v !== null && $v !== '');
      @endphp
      <dl class="divide-y divide-line -my-2">
        @foreach ($rows as $k => $v)
          <div class="grid grid-cols-[120px_1fr] gap-3 py-2.5 text-sm"><dt class="text-muted">{{ __('admin.requests.col.'.$k) }}</dt><dd class="font-medium">{!! $v !!}</dd></div>
        @endforeach
      </dl>
    </x-admin.card>

    <form wire:submit="save" x-data="dirty" class="space-y-4">
      <x-admin.card :title="__('admin.requests.follow_up')">
        <div class="space-y-4">
          <x-admin.select name="status" :label="__('admin.requests.col.status')" :options="collect(\App\Models\BookingRequest::STATUSES)->mapWithKeys(fn ($s) => [$s => __('admin.requests.status.'.$s)])->all()" :disabled="! auth()->user()->can('requests.update')" />
          <x-admin.textarea name="note" :label="__('admin.requests.internal_note')" :hint="__('admin.requests.internal_note_hint')" rows="4" :disabled="! auth()->user()->can('requests.update')" />
          @if ($r->handler)
            <p class="text-xs text-muted">{{ __('admin.requests.handled_by', ['name' => $r->handler->name, 'date' => $r->handled_at?->diffForHumans()]) }}</p>
          @endif
        </div>
      </x-admin.card>
      @can('requests.update')<x-admin.save-bar />@endcan

      <x-admin.card :title="__('admin.requests.history')">
        @forelse ($history as $h)
          <div class="flex gap-3 py-2 text-sm">
            <span class="mt-2 size-2 rounded-full bg-brand shrink-0"></span>
            <div>
              <p><span class="font-bold">{{ $h->user?->name ?? __('admin.logs.system') }}</span> — {{ __('admin.logs.actions.'.$h->action) }}
                @if (isset($h->changes['status']))<span class="text-muted">({{ __('admin.requests.status.'.$h->changes['status']['from']) }} ← {{ __('admin.requests.status.'.$h->changes['status']['to']) }})</span>@endif
              </p>
              <p class="text-xs text-muted">{{ $h->created_at->diffForHumans() }}</p>
            </div>
          </div>
        @empty
          <p class="text-sm text-muted">{{ __('admin.requests.no_history') }}</p>
        @endforelse
      </x-admin.card>
    </form>
  </div>
</div>
