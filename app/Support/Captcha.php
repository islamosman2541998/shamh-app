<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

/** Optional reCAPTCHA v3 / Cloudflare Turnstile check, switched from settings('spam.captcha'). */
class Captcha
{
    public const ENDPOINTS = [
        'recaptcha' => 'https://www.google.com/recaptcha/api/siteverify',
        'turnstile' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
    ];

    public static function enabled(): bool
    {
        return array_key_exists(settings('spam.captcha', 'off'), self::ENDPOINTS) && settings('spam.secret_key');
    }

    public static function verify(?string $token, ?string $ip): bool
    {
        if (! self::enabled()) {
            return true;
        }
        if (! $token) {
            return false;
        }

        try {
            $res = Http::asForm()->timeout(6)->post(self::ENDPOINTS[settings('spam.captcha')], [
                'secret' => settings('spam.secret_key'),
                'response' => $token,
                'remoteip' => $ip,
            ])->json();
        } catch (Throwable) {
            return false;
        }

        if (! ($res['success'] ?? false)) {
            return false;
        }

        // reCAPTCHA v3 returns a score; treat < 0.5 as a bot.
        return ! isset($res['score']) || $res['score'] >= 0.5;
    }
}
