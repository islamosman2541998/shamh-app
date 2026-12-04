<x-auth-shell :title="__('admin.auth.sign_in')">
  <h1 class="text-[28px]/tight font-extrabold">{{ t_field(settings('login.title')) }}</h1>
  <p class="mt-2 text-muted">{{ t_field(settings('login.subtitle')) }}</p>

  @if (session('status'))
    <div class="mt-6 rounded-xl bg-ok-soft text-ok px-4 py-3 text-sm font-medium" role="status">{{ session('status') }}</div>
  @endif

  <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5" novalidate>
    @csrf
    <div>
      <label class="label" for="email">{{ __('admin.auth.email') }}</label>
      <input id="email" name="email" type="email" dir="ltr" autocomplete="username" required autofocus value="{{ old('email') }}" class="field @error('email') is-invalid @enderror">
      @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
    </div>
    <div>
      <div class="flex items-center justify-between">
        <label class="label" for="password">{{ __('admin.auth.password') }}</label>
        @if (\Illuminate\Support\Facades\Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="text-xs font-bold text-brand hover:underline mb-1.5">{{ __('admin.auth.forgot') }}</a>
        @endif
      </div>
      <div class="relative">
        <input id="password" name="password" type="password" dir="ltr" autocomplete="current-password" required class="field pe-12 @error('password') is-invalid @enderror">
        <button type="button" class="absolute inset-y-0 end-1 my-auto icon-btn size-9" data-toggle-password="password" data-show="{{ __('admin.auth.show_password') }}" data-hide="{{ __('admin.auth.hide_password') }}" aria-pressed="false" aria-label="{{ __('admin.auth.show_password') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
      </div>
      @error('password')<p class="error" role="alert">{{ $message }}</p>@enderror
    </div>
    @if (settings('login.remember', true))
      <label class="flex items-center gap-2.5 text-sm cursor-pointer select-none">
        <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-[var(--brand)]" @checked(old('remember'))>
        {{ __('admin.auth.remember') }}
      </label>
    @endif
    <button type="submit" class="btn btn-primary w-full min-h-12 text-[15px]">{{ __('admin.auth.sign_in') }}</button>
  </form>
</x-auth-shell>
