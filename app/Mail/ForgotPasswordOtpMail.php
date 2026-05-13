<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForgotPasswordOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $otp;

    public function __construct($user, $otp)
    {
        $this->user = $user;
        $this->otp = $otp;
    }

    public function build()
    {
        return $this->subject('Your OTP for password reset')
                    ->view('emails.forgot_otp')
                    ->with([
                        'name' => $this->user->name ?? $this->user->full_name ?? 'User',
                        'otp'  => $this->otp
                    ]);
    }
}
