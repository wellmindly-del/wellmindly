<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TherapyChatbot extends Model
{
    use HasFactory;

    protected $table = 'therapy_chatbots';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'slug',
        'name',
        'summary',
        'decisions',
        'image',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'summary'   => 'string',
        'decisions' => 'string',
        'image'     => 'string',
    ];
}