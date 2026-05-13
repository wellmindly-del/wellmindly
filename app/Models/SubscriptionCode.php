<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionCode extends Model
{
    protected $fillable = ['code', 'status'];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
