<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class BookingPaidTherapistMail extends Mailable
{
    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->subject('Payment Received – Session Confirmed 💳')
            ->view('emails.booking.therapist_paid')->with([
            'booking' => $this->booking
        ]);
    }
}
