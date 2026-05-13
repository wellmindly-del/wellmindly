<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselorSession extends Model
{
    protected $fillable = [
        'user_id',
        'data',
        'started_at',
        'completed_at'
    ];

    protected $casts = [
        'data' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}