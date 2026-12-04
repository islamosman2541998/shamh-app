<?php

namespace App\Mail;

use App\Models\BookingRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BookingRequestMail extends Mailable
{
    public function __construct(public BookingRequest $booking)
    {
        $this->locale('ar');
    }

    public function envelope(): Envelope
    {
        $type = $this->booking->type === 'bride' ? 'طلب حمّام عروس' : 'طلب حجز جديد';

        return new Envelope(subject: $type.' — '.$this->booking->name);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.booking-request');
    }
}
