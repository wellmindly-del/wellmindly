<?php

namespace App\Notifications; 

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewCustomerCreate;

class CustomerWelcomeNotification extends Notification
{
    use Queueable;

    protected $customer;
    protected $createdBy;

    public function __construct($customer, $createdBy = 'self_registered')
    {
        $this->customer = $customer;
        $this->createdBy = $createdBy;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $email = $this->getValue('email');
        $name  = $this->getValue('name');
        $passwordmail  = $this->getValue('passwordmail');

        if (!$email) {
            return; 
        }
        if (cache()->has('customer_mail_sent_' . $email)) {
            return;
        }

        cache()->put('customer_mail_sent_' . $email, true, 60);
        $messageType = $this->createdBy === 'admin_created'
            ? 'Your account has been created by our admin team.'
            : 'Thank you for registering with us.';
        $customerData = [ 
            'name' => $name,
            'email' => $email,
            'passwordmail' => $passwordmail,
            'message_type' => $messageType,
        ];

        Mail::to($email)->send(new NewCustomerCreate($customerData));
    }

    /**
     * Helper function to safely fetch properties from object or array.
     */
    protected function getValue($key)
    {
        if (is_array($this->customer)) {
            return $this->customer[$key] ?? null;
        }

        if (is_object($this->customer)) {
            return $this->customer->$key ?? null;
        }

        return null;
    }
}
