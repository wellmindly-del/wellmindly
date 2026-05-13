<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewTherapistCreateAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $therapist;

    /**
     * Create a new message instance.
     */
    public function __construct($therapist, $password = null)
    {
        $this->therapist = $therapist;
		$this->password = $password;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Mindly | Therapist Account Created by Admin')
                    ->view('emails.therapist_create_admin')
                    ->with(['therapist' => $this->therapist,
					'password' => $this->password]);
    }
}
