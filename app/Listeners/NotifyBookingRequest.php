<?php

namespace App\Listeners;

use App\Events\BookingRequestCreated;
use App\Mail\BookingRequestMail;
use App\Models\BookingRequest;
use App\Models\User;
use App\Notifications\NewBookingRequest;
use App\Support\ActivityLogger;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Throwable;

class NotifyBookingRequest
{
    public function handle(BookingRequestCreated $event): void
    {
        $request = $event->request;

        try {
            $staff = User::permission('requests.view')->where('is_active', true)->get();
            if ($staff->isNotEmpty()) {
                Notification::send($staff, new NewBookingRequest($request));
            }
        } catch (Throwable $e) {
            report($e);
        }

        if (! self::shouldMail($request)) {
            return;
        }

        $send = fn () => self::mail($request);

        // On a web request, send after the visitor already has their response.
        app()->runningInConsole() ? $send() : dispatch($send)->afterResponse();
    }

    public static function shouldMail(BookingRequest $request): bool
    {
        $recipients = array_filter((array) settings('mail.recipients', []));

        return settings('mail.enabled', true)
            && $recipients
            && settings($request->type === 'bride' ? 'mail.notify_bride' : 'mail.notify_general', true);
    }

    public static function mail(BookingRequest $request): void
    {
        try {
            Mail::to(array_values(array_filter((array) settings('mail.recipients', []))))->send(new BookingRequestMail($request));
        } catch (Throwable $e) {
            ActivityLogger::log('mail.failed', $request, ['error' => $e->getMessage()]);
            settings()->set('mail.last_error', ['message' => $e->getMessage(), 'at' => now()->toIso8601String()]);
        }
    }
}
