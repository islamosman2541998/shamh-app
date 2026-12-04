<?php

namespace App\Support;

use Illuminate\Support\Facades\Mail;
use Throwable;

/** "Send test email" button in settings: tells the user exactly what is wrong. */
class MailTester
{
    /** @return array{ok: bool, error: ?string} */
    public static function send(string $to): array
    {
        if (config('mail.default') === 'smtp' && ! config('mail.mailers.smtp.username')) {
            return ['ok' => false, 'error' => 'env_missing'];
        }

        try {
            Mail::raw(__('admin.mail.test_body'), function ($m) use ($to) {
                $m->to($to)->subject(__('admin.mail.test_subject'));
            });
            settings()->set('mail.last_error', null);

            return ['ok' => true, 'error' => null];
        } catch (Throwable $e) {
            settings()->set('mail.last_error', ['message' => $e->getMessage(), 'at' => now()->toIso8601String()]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
