<?php

namespace App\Mail;

use App\Models\WithdrawalRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WithdrawalStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $withdrawal;
	public $supportEmail;
	public $companyName;

    public function __construct(WithdrawalRequest $withdrawal, $supportEmail, $companyName)
    {
        $this->withdrawal = $withdrawal;
		$this->supportEmail = $supportEmail;
		$this->companyName = $companyName;
    }

    public function build()
    {
        return $this->subject('Withdrawal Request Update')
            ->view('emails.withdrawal_status');
    }
}




