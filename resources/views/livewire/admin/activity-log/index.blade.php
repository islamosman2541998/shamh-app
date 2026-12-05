<div>
  <x-admin.page-header :title="__('admin.nav.logs')" :subtitle="__('admin.logs.subtitle')" />

  <div class="card p-3 sm:p-4 mb-4 grid gap-3 sm:grid-cols-4">
    <select wire:model.live="user" class="field" aria-label="{{ __('admin.logs.user') }}">
      <option value="">{{ __('admin.logs.all_users') }}</option>
      <option value="system">{{ __('admin.logs.system') }}</option>
      @foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
    </select>
    <select wire:model.live="action" class="field" aria-label="{{ __('admin.logs.action') }}">
      <option value="">{{ __('admin.logs.all_actions') }}</option>
      @foreach ($actions as $a)<option value="{{ $a }}">{{ __('admin.logs.actions.'.$a) }}</option>@endforeach
    </select>
    <input type="date" wire:model.live="from" class="field" aria-label="{{ __('admin.requests.from') }}">
    <input type="date" wire:model.live="to" class="field" aria-label="{{ __('admin.requests.to') }}">
  </div>

  @if ($logs->isEmpty())
    <x-admin.empty icon="history" :title="__('admin.logs.empty')" />
  @else
    <div class="card divide-y divide-line">
      @foreach ($logs as $log)
        <div class="flex gap-3 p-4" wire:key="log-{{ $log->id }}">
          <span class="mt-1.5 size-2.5 rounded-full shrink-0 {{ str_contains($log->action, 'failed') ? 'bg-bad' : (str_contains($log->action, 'delete') ? 'bg-warn' : 'bg-brand') }}"></span>
          <div class="flex-1 min-w-0">
            <p class="text-sm"><span class="font-bold">{{ $log->user?->name ?? __('admin.logs.system') }}</span> {{ __('admin.logs.actions.'.$log->action) }}
              @if ($log->subject_label)<span class="text-muted">— {{ $log->subject_label }}</span>@endif
            </p>
            @if ($log->changes)
              <ul class="mt-1.5 space-y-0.5 text-xs text-muted">
                @foreach ($log->changes as $field => $change)
                  <li class="break-words"><span class="font-bold">{{ $field }}:</span>
                    @if (is_array($change) && array_key_exists('to', $change))
                      <span class="line-through opacity-70">{{ is_scalar($change['from'] ?? null) ? $change['from'] : json_encode($change['from'] ?? null, JSON_UNESCAPED_UNICODE) }}</span> ← {{ is_scalar($change['to']) ? $change['to'] : json_encode($change['to'], JSON_UNESCAPED_UNICODE) }}
                    @else
                      {{ is_scalar($change) ? $change : \Illuminate\Support\Str::limit(json_encode($change, JSON_UNESCAPED_UNICODE), 160) }}
                    @endif
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
          <div class="text-xs text-muted text-end shrink-0" title="{{ $log->created_at->format('Y-m-d H:i') }}">{{ $log->created_at->diffForHumans() }}@if ($log->ip)<div dir="ltr" class="max-sm:hidden">{{ $log->ip }}</div>@endif</div>
        </div>
      @endforeach
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
  @endif
</div>
