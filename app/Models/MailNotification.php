<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailNotification extends Model
{
    protected $table = 'mail_notifications';

    protected $fillable = [
        'title',
        'slug',
        'subject',
        'message',
		'dynamic_fields',
        'status',
        'created_by',
        'updated_by'
    ];
}