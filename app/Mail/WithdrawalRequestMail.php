<?php
namespace App\Mail;

use App\Models\WithdrawalRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WithdrawalRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $request;

    public function __construct(WithdrawalRequest $request)
    {
        $this->request = $request;
    }

    public function build()
    {
        return $this->subject('New Withdrawal Request Received')
                    ->view('emails.withdrawal_request');
    }
}
