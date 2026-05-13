<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class BookingUserMail extends Mailable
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
        return $this->subject('Your Therapy Booking is Sent Successfully!📨')
            ->view('emails.booking.user');
    }
}
   