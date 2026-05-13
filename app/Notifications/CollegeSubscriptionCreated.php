<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CollegeSubscriptionCreated extends Notification
{
    use Queueable;

    public $subscription;

    public function __construct($subscription)
    {
        $this->subscription = $subscription;
    }

    public function via($notifiable)
    {
        return ['database']; 
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'New Subscription Created',
            'message' => 'A new subscription has been created for your college.',
            'subscription_id' => $this->subscription->id,
        ];
    }
}
