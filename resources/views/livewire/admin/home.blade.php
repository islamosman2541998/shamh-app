<div class="space-y-6">
  <x-admin.page-header :title="__('admin.home.hello', ['name' => auth()->user()->name])" :subtitle="__('admin.home.subtitle')" />

  @foreach ($alerts as $a)
    @php($tone = ['warn' => 'bg-warn-soft text-warn border-warn/30', 'bad' => 'bg-bad-soft text-bad border-bad/30', 'info' => 'bg-info-soft text-info border-info/30'][$a['tone']])
    <div class="flex items-start gap-3 rounded-2xl border px-4 py-3 {{ $tone }}" role="alert">
      <x-admin.icon :name="$a['tone'] === 'info' ? 'info' : 'alert'" class="mt-0.5"/>
      <p class="flex-1 text-sm font-medium leading-6">{{ $a['text'] }}</p>
      @if ($a['url'])<a href="{{ $a['url'] }}" wire:navigate class="text-sm font-extrabold underline shrink-0">{{ __('admin.home.fix') }}</a>@endif
    </div>
  @endforeach

  @if ($canRequests)
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      @foreach (['new' => ['inbox', 'brand'], 'today' => ['calendar', 'info'], 'week' => ['history', 'ok'], 'month' => ['sparkle', 'warn']] as $key => [$icon, $tone])
        <a href="{{ route('admin.requests.index', $key === 'new' ? ['status' => 'new'] : []) }}" wire:navigate class="card p-4 sm:p-5 hover:-translate-y-0.5 transition">
          <span class="grid place-items-center size-10 rounded-xl bg-{{ $tone }}-soft text-{{ $tone }} mb-3 {{ $tone === 'brand' ? 'bg-brand-soft text-brand' : '' }}"><x-admin.icon :name="$icon"/></span>
          <p class="text-[28px] font-extrabold leading-none">{{ $stats[$key] }}</p>
          <p class="mt-1.5 text-sm text-muted">{{ __('admin.home.stat_'.$key) }}</p>
        </a>
      @endforeach
    </div>

    <div class="grid lg:grid-cols-[1.4fr_1fr] gap-4">
      <x-admin.card :title="__('admin.home.chart_title')" :subtitle="__('admin.home.chart_subtitle')">
        @php($max = max(1, $series->max('count')))
        <div class="flex items-end gap-[3px] h-40" role="img" aria-label="{{ __('admin.home.chart_title') }}">
          @foreach ($series as $p)
            <div class="flex-1 h-full flex items-end group relative">
              <div class="w-full rounded-t bg-brand/80 group-hover:bg-brand transition-all" style="height: {{ max(3, round($p['count'] / $max * 100)) }}%; opacity: {{ $p['count'] ? 1 : .25 }}"></div>
              <span class="pointer-events-none absolute bottom-full mb-1 start-1/2 -translate-x-1/2 rtl:translate-x-1/2 whitespace-nowrap rounded-md bg-ink text-surface text-[11px] px-1.5 py-0.5 opacity-0 group-hover:opacity-100">{{ $p['date']->translatedFormat('j M') }}: {{ $p['count'] }}</span>
            </div>
          @endforeach
        </div>
        <div class="mt-2 flex justify-between text-[11px] text-muted"><span>{{ $series->first()['date']->translatedFormat('j M') }}</span><span>{{ __('admin.home.today') }}</span></div>
      </x-admin.card>

      <x-admin.card :title="__('admin.home.latest')">
        <x-slot:actions><a href="{{ route('admin.requests.index') }}" wire:navigate class="text-sm font-bold text-brand hover:underline">{{ __('admin.home.see_all') }}</a></x-slot:actions>
        @if ($latest->isEmpty())
          <p class="text-sm text-muted py-6 text-center">{{ __('admin.requests.empty_title') }}</p>
        @else
          <ul class="divide-y divide-line -my-2">
            @foreach ($latest as $r)
              <li>
                <a href="{{ route('admin.requests.show', $r) }}" wire:navigate class="flex items-center gap-3 py-2.5 hover:text-brand">
                  <span class="grid place-items-center size-9 rounded-full bg-brand-soft text-brand font-extrabold shrink-0">{{ mb_substr($r->name, 0, 1) }}</span>
                  <span class="min-w-0 flex-1"><span class="block font-bold truncate">{{ $r->name }}</span><span class="block text-xs text-muted">{{ $r->created_at->diffForHumans() }}</span></span>
                  @include('livewire.admin.requests.status-badge', ['status' => $r->status])
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </x-admin.card>
    </div>
  @endif

  <x-admin.card :title="__('admin.home.shortcuts')">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
      @foreach ([['admin.services.create', 'plus', 'admin.home.sc_add_service', 'services.manage'], ['admin.pages.edit', 'pages', 'admin.home.sc_edit_home', 'pages.edit', ['page' => 'home']], ['admin.gallery.index', 'image', 'admin.home.sc_gallery', 'gallery.manage'], ['admin.settings', 'settings', 'admin.home.sc_settings', 'settings.manage']] as $sc)
        @if (\Illuminate\Support\Facades\Route::has($sc[0]) && auth()->user()->can($sc[3]))
          <a href="{{ route($sc[0], $sc[4] ?? []) }}" wire:navigate class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface-2 px-3 py-4 text-center text-sm font-bold hover:border-brand transition">
            <x-admin.icon :name="$sc[1]" class="text-brand"/>{{ __($sc[2]) }}
          </a>
        @endif
      @endforeach
      <a href="{{ url('/') }}" target="_blank" rel="noopener" class="flex flex-col items-center gap-2 rounded-2xl border border-line bg-surface-2 px-3 py-4 text-center text-sm font-bold hover:border-brand transition"><x-admin.icon name="external" class="text-brand"/>{{ __('admin.nav.view_site') }}</a>
    </div>
  </x-admin.card>
</div>
