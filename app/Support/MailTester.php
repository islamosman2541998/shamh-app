<?php

namespace App\Support;

use Illuminate\Support\Facades\Mail;
use Throwable;

/** "Send test email" button in settings: tells the user exactly what is wrong. */
class MailTester
{
    /** True when .env points mail at a real transport (log/array only write locally). */
    public static function configured(): bool
    {
        $mailer = (string) config('mail.default');

        return match ($mailer) {
            'log', 'array', '' => false,
            'smtp' => filled(config('mail.mailers.smtp.host')) && filled(config('mail.mailers.smtp.username')),
            default => true,
        };
    }

    /** @return array{ok: bool, error: ?string} */
    public static function send(string $to): array
    {
        if (! self::configured()) {
            return ['ok' => false, 'error' => 'env_missing'];
        }

        try {
            Mail::raw(__('admin.mail.test_body'), function ($m) use ($to) {
                $m->to($to)->subject(__('admin.mail.test_subject'));
            });
            settings()->setQuietly('mail.last_error', null);

            return ['ok' => true, 'error' => null];
        } catch (Throwable $e) {
            settings()->setQuietly('mail.last_error', ['message' => $e->getMessage(), 'at' => now()->toIso8601String()]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
