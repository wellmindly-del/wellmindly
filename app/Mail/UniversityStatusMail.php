<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;

class UniversityStatusMail extends Mailable
{
    public $requestData;
    public $status;
    public $remark;

    public function __construct($requestData, $status, $remark)
    {
        $this->requestData = $requestData;
        $this->status = $status;
        $this->remark = $remark;
    }

    public function build()
    {
        return $this->subject(
                $this->status === 'approved'
                ? 'University Approved 🎉'
                : 'University Request Rejected ❌'
            )
            ->view('emails.university_status');
    }
}