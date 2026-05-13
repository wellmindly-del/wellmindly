<?php

namespace App\Listeners;

use App\Events\CustomerRegistered;
use App\Notifications\CustomerWelcomeNotification;
use App\Notifications\AdminNewCustomerNotification;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class SendCustomerWelcomeMail
{
    public function handle(CustomerRegistered $event)
    {
        $customer = $event->customer;
        $createdBy = $event->createdBy;
        $type = $event->type;

        // prevent duplicate mails
        $cacheKey = 'customer_mail_sent_' . $customer->id;
        if (Cache::has($cacheKey)) {
            return;
        }
        Cache::put($cacheKey, true, 60);

        // --- If Admin created the customer ---
        if ($createdBy === 'admin') {
            // Send mail to the customer only
            $customer->notify(new CustomerWelcomeNotification($customer, 'admin_created'));
        }

        // --- If Customer registered themselves ---
        else {
			 // Notify admin
            $admin = User::where('role', 'admin')->first();
            if ($admin) {

                $admin->notify(new AdminNewCustomerNotification($customer));
            }
            // Send mail to customer
            $customer->notify(new CustomerWelcomeNotification($customer, 'self_registered'));
   
        }
    }
}
