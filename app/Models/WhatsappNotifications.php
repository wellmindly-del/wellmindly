<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappNotifications extends Model
{
    protected $table = 'whatsapp_notifications';

    protected $fillable = [
        'title',
        'slug',
        'message',
		'dynamic_fields',
        'status',
        'created_by',
        'updated_by'
    ];
}