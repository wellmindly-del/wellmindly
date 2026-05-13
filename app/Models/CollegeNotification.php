<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CollegeNotification extends Model
{
    use HasFactory;

    protected $table = 'college_notifications'; // table name

    protected $fillable = [
        'college_id',
        'subscription_id',
        'notifiable_id',
        'notifiable_type',
        'data',
        'read_at',
        'type',
    ];

    protected $casts = [
        'data' => 'array', // if you want to store JSON data
        'read_at' => 'datetime',
    ];
}
