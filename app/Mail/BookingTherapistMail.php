<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class BookingTherapistMail extends Mailable
{
    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->subject('🧘 New Therapy Booking Assigned')
            ->view('emails.booking.therapist');
    }
}
