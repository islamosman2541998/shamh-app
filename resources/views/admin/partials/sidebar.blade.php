@php
    $groups = [
        null => [
            ['admin.home', 'home', 'admin.nav.home', 'dashboard.view'],
            ['admin.requests.index', 'inbox', 'admin.nav.requests', 'requests.view', 'requests'],
        ],
        'admin.nav.group_content' => [
            ['admin.pages.index', 'pages', 'admin.nav.pages', 'pages.edit'],
            ['admin.services.index', 'sparkle', 'admin.nav.services', 'services.manage'],
            ['admin.faqs.index', 'help', 'admin.nav.faqs', 'faqs.manage'],
            ['admin.gallery.index', 'image', 'admin.nav.gallery', 'gallery.manage'],
            ['admin.menus.index', 'links', 'admin.nav.menus', 'menus.manage'],
        ],
        'admin.nav.group_system' => [
            ['admin.settings', 'settings', 'admin.nav.settings', 'settings.manage'],
            ['admin.users.index', 'users', 'admin.nav.users', 'users.manage'],
            ['admin.roles.index', 'shield', 'admin.nav.roles', 'roles.manage'],
            ['admin.logs.index', 'history', 'admin.nav.logs', 'logs.view'],
            ['admin.trash.index', 'trash', 'admin.nav.trash', 'trash.manage'],
        ],
    ];
    $user = auth()->user();
    $newRequests = $user->can('requests.view') ? \App\Models\BookingRequest::where('status', 'new')->count() : 0;
@endphp
{{-- Mobile backdrop --}}
<div x-cloak x-show="$store.ui.nav" x-transition.opacity class="fixed inset-0 z-40 bg-[#1C1814]/50 lg:hidden" @click="$store.ui.nav = false"></div>

<aside id="sidebar"
       class="sidebar fixed lg:sticky top-0 z-50 h-dvh w-[272px] shrink-0 bg-surface border-e border-line flex flex-col"
       :class="{ 'is-open': $store.ui.nav }"
       @keydown.escape.window="$store.ui.nav = false"
       aria-label="{{ __('admin.nav.label') }}">
  <div class="h-16 flex items-center justify-between gap-2 px-5 border-b border-line">
    <a href="{{ route('admin.home') }}" class="flex items-center gap-3 min-w-0">
      <img src="{{ \App\Support\ImageStore::url(settings('admin.logo') ?: 'images/brand/logo-dark.png', 480) }}" alt="{{ __('admin.brand') }}" class="sb-logo h-9 w-auto dark:invert dark:brightness-125">
    </a>
    <button type="button" class="icon-btn lg:hidden" @click="$store.ui.nav = false" aria-label="{{ __('admin.nav.close') }}"><x-admin.icon name="x"/></button>
  </div>
  <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
    @foreach ($groups as $heading => $items)
      @php($visible = array_filter($items, fn ($i) => \Illuminate\Support\Facades\Route::has($i[0]) && $user->can($i[3])))
      @if ($visible)
      <div>
        @if ($heading)<p class="sb-heading px-3 mb-2 text-[11px] font-extrabold text-muted/80 tracking-wide">{{ __($heading) }}</p>@endif
        <ul class="space-y-0.5">
          @foreach ($visible as $item)
            @php($active = request()->routeIs(\Illuminate\Support\Str::beforeLast($item[0], '.').'*') && ($item[0] !== 'admin.home' || request()->routeIs('admin.home')))
            <li>
              <a href="{{ route($item[0]) }}" wire:navigate @class(['sb-link group flex items-center gap-3 rounded-xl px-3 min-h-11 text-[15px] font-medium transition', 'bg-brand-soft text-ink font-bold' => $active, 'text-muted hover:bg-surface-2 hover:text-ink' => ! $active]) @if ($active) aria-current="page" @endif title="{{ __($item[2]) }}">
                <x-admin.icon :name="$item[1]" @class(['text-brand' => $active])/>
                <span class="sb-label flex-1 truncate">{{ __($item[2]) }}</span>
                @if (($item[4] ?? null) === 'requests' && $newRequests)
                  <span class="sb-badge chip bg-brand text-white dark:text-[#1C1814]" aria-label="{{ trans_choice('admin.requests.new_count', $newRequests, ['count' => $newRequests]) }}">{{ $newRequests }}</span>
                @endif
              </a>
            </li>
          @endforeach
        </ul>
      </div>
      @endif
    @endforeach
  </nav>
  <div class="p-3 border-t border-line hidden lg:block">
    <button type="button" class="sb-link w-full flex items-center gap-3 rounded-xl px-3 min-h-11 text-sm text-muted hover:bg-surface-2 hover:text-ink" @click="$store.ui.toggleCompact()">
      <x-admin.icon name="sidebar"/><span class="sb-label">{{ __('admin.nav.collapse') }}</span>
    </button>
  </div>
</aside>
