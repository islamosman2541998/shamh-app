<div class="space-y-4">
  {{-- Shown only when email is NOT set up in .env (otherwise request emails would be lost silently). --}}
  @unless ($mailConfigured)
    <div class="flex items-start gap-3 rounded-2xl border px-4 py-3 bg-warn-soft text-warn border-warn/30" role="alert">
      <x-admin.icon name="alert" class="mt-0.5"/>
      <div class="text-sm leading-6"><p class="font-bold">{{ __('admin.mail.env_missing') }}</p><p>{{ __('admin.mail.env_hint') }}</p></div>
    </div>
  @endunless

  <form wire:submit="save('mail')" x-data="dirty" class="space-y-4">
    <x-admin.card :title="__('admin.settings.recipients')" :subtitle="__('admin.settings.recipients_hint')">
      <div class="space-y-2">
        @foreach ($s['mail']['recipients'] as $i => $email)
          <div wire:key="rcpt-{{ $i }}">
            <div class="flex gap-2">
              <input type="email" dir="ltr" wire:model="s.mail.recipients.{{ $i }}" placeholder="name@gmail.com" class="field @error('s.mail.recipients.'.$i) is-invalid @enderror" aria-label="{{ __('admin.settings.f.recipient') }} {{ $i + 1 }}">
              <button type="button" wire:click="removeRecipient({{ $i }})" class="icon-btn text-bad shrink-0" aria-label="{{ __('admin.actions.delete') }}"><x-admin.icon name="x" class="size-4"/></button>
            </div>
            @error('s.mail.recipients.'.$i)<p class="error" role="alert">{{ $message }}</p>@enderror
          </div>
        @endforeach
      </div>
      @if (count($s['mail']['recipients']) < 10)
        <button type="button" wire:click="addRecipient" class="btn btn-soft btn-sm mt-3"><x-admin.icon name="plus" class="size-4"/>{{ __('admin.settings.add_recipient') }}</button>
      @endif
    </x-admin.card>

    <x-admin.card :title="__('admin.settings.notifications')">
      <div class="divide-y divide-line -my-2">
        <x-admin.toggle-row path="s.mail.enabled" :label="__('admin.settings.f.mail_enabled')" :hint="__('admin.settings.f.mail_enabled_hint')" />
        <x-admin.toggle-row path="s.mail.notify_general" :label="__('admin.settings.f.notify_general')" />
        <x-admin.toggle-row path="s.mail.notify_bride" :label="__('admin.settings.f.notify_bride')" />
      </div>
    </x-admin.card>

    <x-admin.card :title="__('admin.settings.spam')" :subtitle="__('admin.settings.spam_hint')">
      <div class="space-y-4">
        <x-admin.select name="s.spam.captcha" wire:model.live="s.spam.captcha" :label="__('admin.settings.f.captcha')" :options="['off' => __('admin.settings.captcha.off'), 'turnstile' => 'Cloudflare Turnstile', 'recaptcha' => 'Google reCAPTCHA v3']" />
        @if (($s['spam']['captcha'] ?? 'off') !== 'off')
          <div class="grid sm:grid-cols-2 gap-4">
            <x-admin.input name="s.spam.site_key" dir="ltr" :label="__('admin.settings.f.site_key')" />
            <x-admin.input name="s.spam.secret_key" dir="ltr" type="password" autocomplete="off" :label="__('admin.settings.f.secret_key')" />
          </div>
        @endif
      </div>
    </x-admin.card>
    <x-admin.save-bar target="save" />
  </form>

  <x-admin.card :title="__('admin.settings.test_email')" :subtitle="__('admin.settings.test_email_hint')">
    <form wire:submit="sendTest" class="flex flex-col sm:flex-row gap-2">
      <label class="sr-only" for="test-to">{{ __('admin.settings.f.test_to') }}</label>
      <input id="test-to" type="email" dir="ltr" wire:model="testTo" class="field @error('testTo') is-invalid @enderror">
      <button type="submit" class="btn btn-outline shrink-0" wire:loading.attr="disabled" wire:target="sendTest">
        <span wire:loading.remove wire:target="sendTest">{{ __('admin.settings.send_test') }}</span><span wire:loading wire:target="sendTest">{{ __('admin.settings.sending') }}</span>
      </button>
    </form>
    @error('testTo')<p class="error" role="alert">{{ $message }}</p>@enderror
    @if ($err = settings('mail.last_error'))
      <p class="mt-3 text-xs text-bad">{{ __('admin.settings.last_error', ['date' => \Illuminate\Support\Carbon::parse($err['at'] ?? now())->diffForHumans(), 'error' => \Illuminate\Support\Str::limit($err['message'] ?? '', 200)]) }}</p>
    @endif
  </x-admin.card>
</div>
