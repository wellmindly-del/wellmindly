<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class BookingAdminMail extends Mailable
{
    public $booking;
    public $supportEmail;
    public $companyName;

    public function __construct($booking, $supportEmail, $companyName)
    {
        $this->booking = $booking;
        $this->supportEmail = $supportEmail;
        $this->companyName = $companyName;
    }

    public function build()
    {
        return $this->subject('New Therapy Booking Created')
            ->view('emails.booking.admin');
    }
}
