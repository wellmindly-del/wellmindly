<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $otp;
	public $supportEmail;
	public $companyName;

    public function __construct($user, $otp, $supportEmail, $companyName)
    {
        $this->user = $user;
        $this->otp = $otp;
		$this->supportEmail = $supportEmail;
		$this->companyName = $companyName;
    }

    public function build()
    {
        return $this->subject('Verify Your Email Address')
                    ->view('emails.register-otp')
                    ->with([
                        'name' => $this->user->name ?? 'User',
                        'otp'  => $this->otp,
                    ]);
    }
}
