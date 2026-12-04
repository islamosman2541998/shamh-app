<?php

namespace App\Notifications;

use App\Models\BookingRequest;
use Illuminate\Notifications\Notification;

/** In-dashboard bell notification. Email goes separately to the recipients in settings. */
class NewBookingRequest extends Notification
{
    public function __construct(public BookingRequest $request)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'kind' => 'booking_request',
            'request_id' => $this->request->id,
            'name' => $this->request->name,
            'type' => $this->request->type,
            'url' => route('admin.requests.show', $this->request, false),
        ];
    }
}
