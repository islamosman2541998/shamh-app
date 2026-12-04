<x-auth-shell :title="__('admin.auth.reset_title')">
  <h1 class="text-[26px]/tight font-extrabold">{{ __('admin.auth.reset_title') }}</h1>
  <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5" novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div>
      <label class="label" for="email">{{ __('admin.auth.email') }}</label>
      <input id="email" name="email" type="email" dir="ltr" required value="{{ old('email', $email) }}" class="field @error('email') is-invalid @enderror">
      @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="label" for="password">{{ __('admin.auth.new_password') }}</label>
      <input id="password" name="password" type="password" dir="ltr" autocomplete="new-password" required class="field @error('password') is-invalid @enderror">
      @error('password')<p class="error" role="alert">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="label" for="password_confirmation">{{ __('admin.auth.confirm_password') }}</label>
      <input id="password_confirmation" name="password_confirmation" type="password" dir="ltr" autocomplete="new-password" required class="field">
    </div>
    <button type="submit" class="btn btn-primary w-full min-h-12">{{ __('admin.auth.save_password') }}</button>
  </form>
</x-auth-shell>
