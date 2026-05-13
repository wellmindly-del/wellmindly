<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Coupan;

class CouponMail extends Mailable 
{
    use Queueable, SerializesModels;

    public $coupon; 
    public $supportEmail; 
    public $companyName; 

    /** 
     * Create a new message instance. 
     *
     * @return void
     */
    public function __construct(Coupan $coupon, $supportEmail, $companyName)
    {
        $this->coupon = $coupon;
        $this->supportEmail = $supportEmail;
        $this->companyName = $companyName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $coupandata = $this->coupon;

        return $this->subject('Your Exclusive Coupon Code')
                    ->view('emails.coupon_discount',compact('coupandata'));
    }
}
 