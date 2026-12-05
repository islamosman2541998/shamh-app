@php($user = auth()->user())
<header class="sticky top-0 z-30 h-16 bg-surface/90 backdrop-blur border-b border-line">
  <div class="h-full max-w-[1280px] mx-auto px-3 sm:px-6 lg:px-8 flex items-center gap-1 sm:gap-2">
    <button type="button" class="icon-btn lg:hidden" @click="$store.ui.nav = true" aria-label="{{ __('admin.nav.open') }}" aria-controls="sidebar"><x-admin.icon name="menu"/></button>
    <h1 class="flex-1 min-w-0 truncate text-[17px] font-extrabold ps-1">{{ $title ?? '' }}</h1>

    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm max-sm:hidden"><x-admin.icon name="external" class="size-4"/>{{ __('admin.nav.view_site') }}</a>

    <livewire:admin.notification-bell />

    @php($toEn = app()->getLocale() === 'ar')
    <a href="{{ route('admin.language', $toEn ? 'en' : 'ar') }}" data-lang-switch lang="{{ $toEn ? 'en' : 'ar' }}" class="btn btn-outline btn-sm gap-1.5 px-3" title="{{ $toEn ? 'View the dashboard in English' : 'عرض اللوحة بالعربية' }}">
      <x-admin.icon name="globe" class="size-4"/>
      <span class="max-sm:hidden">{{ $toEn ? 'English' : 'العربية' }}</span>
      <span class="sm:hidden">{{ $toEn ? 'EN' : 'ع' }}</span>
    </a>

    <button type="button" class="icon-btn" @click="$store.theme.toggle()" :aria-label="$store.theme.dark ? @js(__('admin.theme.to_light')) : @js(__('admin.theme.to_dark'))" aria-label="{{ __('admin.theme.toggle') }}">
      <x-admin.icon name="moon" x-show="!$store.theme.dark"/>
      <x-admin.icon name="sun" x-show="$store.theme.dark" x-cloak/>
    </button>

    <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
      <button type="button" class="flex items-center gap-2 rounded-full p-1 hover:bg-surface-2" @click="open = !open" :aria-expanded="open" aria-haspopup="menu">
        @if ($user->avatar)
          <img src="{{ \App\Support\ImageStore::url($user->avatar, 480) }}" alt="" class="size-9 rounded-full object-cover">
        @else
          <span class="size-9 rounded-full bg-brand-soft text-brand grid place-items-center font-extrabold">{{ mb_substr($user->name, 0, 1) }}</span>
        @endif
      </button>
      <div x-cloak x-show="open" x-transition.origin.top class="absolute end-0 mt-2 w-60 card p-2 z-50" role="menu" style="box-shadow:var(--shadow-pop)">
        <div class="px-3 py-2 border-b border-line mb-1">
          <p class="font-bold truncate">{{ $user->name }}</p>
          <p class="text-xs text-muted truncate" dir="ltr">{{ $user->email }}</p>
        </div>
        @if (\Illuminate\Support\Facades\Route::has('admin.profile'))
          <a href="{{ route('admin.profile') }}" wire:navigate class="flex items-center gap-2 rounded-lg px-3 min-h-10 text-sm hover:bg-surface-2" role="menuitem"><x-admin.icon name="users" class="size-4"/>{{ __('admin.nav.profile') }}</a>
        @endif
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="sm:hidden flex items-center gap-2 rounded-lg px-3 min-h-10 text-sm hover:bg-surface-2" role="menuitem"><x-admin.icon name="external" class="size-4"/>{{ __('admin.nav.view_site') }}</a>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button type="submit" class="w-full flex items-center gap-2 rounded-lg px-3 min-h-10 text-sm text-bad hover:bg-bad-soft" role="menuitem"><x-admin.icon name="logout" class="size-4"/>{{ __('admin.auth.logout') }}</button>
        </form>
      </div>
    </div>
  </div>
</header>
