<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewTherapistRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $therapist;

    public function __construct($therapist)
    {
        $this->therapist = $therapist;
    }

    public function build()
    {
        return $this->subject('Your Registration Submitted (Approval Needed)')
                    ->view('emails.new_therapist_request');
    }
}
