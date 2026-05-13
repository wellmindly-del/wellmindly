<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class BookingPaidUserMail extends Mailable
{
    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this
        ->subject('Payment Successful – Session Confirmed 🎉')
        ->view('emails.booking.user_paid')
        ->with([
            'booking' => $this->booking
        ]);
    }
} 
