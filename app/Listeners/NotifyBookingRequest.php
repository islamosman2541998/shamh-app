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
    /** Set when the last mail was queued to run after the HTTP response (lets tests see the web path). */
    public static bool $lastSentAfterResponse = false;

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

        $id = $request->id;
        $send = fn () => self::mail(BookingRequest::findOrFail($id));

        // On a web request, send after the visitor already has their response.
        self::$lastSentAfterResponse = request()->route() !== null;
        self::$lastSentAfterResponse ? dispatch($send)->afterResponse() : $send();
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
            settings()->setQuietly('mail.last_error', ['message' => $e->getMessage(), 'at' => now()->toIso8601String()]);
        }
    }
}
