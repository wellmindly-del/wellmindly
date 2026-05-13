<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class BookingViaSubscriptionMail extends Mailable
{
    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this
        ->subject('Session Confirmed – Covered by Your Subscription🎉')
        ->view('emails.booking.subscription_paid')
        ->with([
            'booking' => $this->booking
        ]);
    }
} 
