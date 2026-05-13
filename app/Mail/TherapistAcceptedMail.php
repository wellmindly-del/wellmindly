<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TherapistAcceptedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $therapist;

    /**
     * Create a new message instance.
     */
    public function __construct($therapist)
    {
        $this->therapist = $therapist;
    }

    /**
     * Build the message.
     */
    public function build()
    {
    return $this->subject('Account Verification Completed')
            ->view('emails.therapist_accepted')
            ->with(['therapist' => $this->therapist]);

    }
}
