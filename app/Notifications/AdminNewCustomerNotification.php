<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class AdminNewCustomerNotification extends Notification
{
    use Queueable;

    protected $customer;

    public function __construct($customer)
    {
        $this->customer = $customer;
    }

    public function via($notifiable)
    {
        return ['database'];  
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'New Customer Registered',
            'message' => $this->customer->name . ' has just registered.',
            'target_id' => $this->customer->id,
            'email' => $this->customer->email,
            'created_at' => now(),
        ];
    }
}
