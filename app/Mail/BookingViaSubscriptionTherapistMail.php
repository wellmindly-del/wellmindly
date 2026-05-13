<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class BookingViaSubscriptionTherapistMail extends Mailable
{
    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->subject('Session Booked via Subscription – Meeting Scheduled 💳')
            ->view('emails.booking.therapist_paid_viasubscription')->with([
            'booking' => $this->booking
        ]);
    }
}
