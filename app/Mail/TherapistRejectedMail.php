<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TherapistRejectedMail extends Mailable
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
        return $this->subject('Therapist Account Request Was Rejected')
                    ->view('emails.therapist_rejected')
                    ->with(['therapist' => $this->therapist]);
    }
}
