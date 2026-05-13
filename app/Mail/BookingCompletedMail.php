<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $therapist;
    public $therapistFee;

    /**
     * Create a new message instance.
     */
    public function __construct($booking, $therapist, $therapistFee)
    {
        $this->booking = $booking;
        $this->therapist = $therapist;
        $this->therapistFee = $therapistFee;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Service Completed ✅')
                    ->view('emails.booking_completed')
                    ->with([
                        'booking' => $this->booking,
                        'therapist' => $this->therapist,
                        'therapistFee' => $this->therapistFee,
                    ]);
    }
}