<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserRegistered
{
    use Dispatchable, SerializesModels;

    public $user;
    public $type;
    public $password;

    public function __construct(User $user, string $type = 'register', ?string $password = null)
    {
        $this->user = $user;
        $this->type = strtolower(trim($type)); // safety
        $this->password = $password;
    }
}