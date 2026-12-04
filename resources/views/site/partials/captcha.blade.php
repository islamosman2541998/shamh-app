{{-- Optional anti-spam widget, switched from dashboard settings (spam.captcha). --}}
@if (\App\Support\Captcha::enabled() && settings('spam.site_key'))
  @if (settings('spam.captcha') === 'turnstile')
    <div class="cf-turnstile" data-sitekey="{{ settings('spam.site_key') }}" data-response-field-name="captcha_token" style="margin-bottom:16px"></div>
    @once @push('scripts')<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>@endpush @endonce
  @else
    <input type="hidden" name="captcha_token" data-recaptcha="{{ settings('spam.site_key') }}">
    @once @push('scripts')<script src="https://www.google.com/recaptcha/api.js?render={{ urlencode(settings('spam.site_key')) }}" async defer></script>@endpush @endonce
  @endif
@endif
