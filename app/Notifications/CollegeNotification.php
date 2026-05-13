<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollegeNotification extends Model
{
    protected $fillable = [
        'college_id',
        'subscription_id',
        'title',
        'message',
        'is_read',
    ];

    public function college()
    {
        return $this->belongsTo(\App\Models\College::class);
    }

    public function subscription()
    {
        return $this->belongsTo(\App\Models\Subscription::class);
    }
}
