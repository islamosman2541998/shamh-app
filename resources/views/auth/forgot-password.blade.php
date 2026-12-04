<x-auth-shell :title="__('admin.auth.forgot_title')">
  <h1 class="text-[26px]/tight font-extrabold">{{ __('admin.auth.forgot_title') }}</h1>
  <p class="mt-2 text-muted">{{ __('admin.auth.forgot_text') }}</p>
  @if (session('status'))
    <div class="mt-6 rounded-xl bg-ok-soft text-ok px-4 py-3 text-sm font-medium" role="status">{{ session('status') }}</div>
  @endif
  <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5" novalidate>
    @csrf
    <div>
      <label class="label" for="email">{{ __('admin.auth.email') }}</label>
      <input id="email" name="email" type="email" dir="ltr" required autofocus value="{{ old('email') }}" class="field @error('email') is-invalid @enderror">
      @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="btn btn-primary w-full min-h-12">{{ __('admin.auth.send_link') }}</button>
    <a href="{{ route('login') }}" class="btn btn-ghost w-full">{{ __('admin.auth.back_to_login') }}</a>
  </form>
</x-auth-shell>
