<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CustomerRegistered
{
    use Dispatchable, SerializesModels;

    public $customer;
    public $createdBy; // 'admin' or 'self'
    public $type;
	public $supportEmail;

    public function __construct(User $customer, $supportEmail, string $createdBy = 'self', string $type = 'register')
    {
							
        $this->customer = $customer;
        $this->createdBy = $createdBy;
        $this->type = $type;
    }
}
