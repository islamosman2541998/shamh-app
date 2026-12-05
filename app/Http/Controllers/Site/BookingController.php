<?php

namespace App\Http\Controllers\Site;

use App\Events\BookingRequestCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\BookingRequest;
use App\Support\WhatsApp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class BookingController extends Controller
{
    /** Save the request, notify staff (listeners), then hand the visitor to WhatsApp. */
    public function store(StoreBookingRequest $request): JsonResponse|RedirectResponse
    {
        $booking = BookingRequest::create($request->toAttributes());

        BookingRequestCreated::dispatch($booking);

        $url = WhatsApp::url(WhatsApp::bookingText($booking));
        $message = __('site.booking.saved');

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'whatsapp_url' => $url], 201);
        }

        // Back to the form's own page (never trust the Referer header).
        $page = in_array($booking->source_page, ['home', 'about', 'services', 'bride', 'contact'], true) ? $booking->source_page : 'contact';
        $back = \App\Support\Locale::route('site.'.$page, [], $booking->locale).($booking->type === 'bride' ? '#bride-form' : '#booking');

        return redirect()->to($back)->with(['booking_ok' => $message, 'whatsapp_url' => $url]);
    }
}
