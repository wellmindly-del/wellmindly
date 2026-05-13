<?php

namespace App\Mail;

use App\Models\Subscription;
use App\Models\User;
use App\Models\SiteInfo;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionCouponMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subscription;
    public $student;
    public $supportEmail;

    public function __construct(Subscription $subscription, User $student, $supportEmail)
    {
        $this->subscription = $subscription;
        $this->student = $student;
		$this->supportEmail = $supportEmail;
    }

    public function build()
    {
        return $this->subject('Your Premium Subscription Coupon Inside')
                    ->markdown('emails.subscription_coupon');
    }
}
