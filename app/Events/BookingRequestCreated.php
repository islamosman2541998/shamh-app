<?php

namespace App\Events;

use App\Models\BookingRequest;
use Illuminate\Foundation\Events\Dispatchable;

class BookingRequestCreated
{
    use Dispatchable;

    public function __construct(public BookingRequest $request)
    {
    }
}
