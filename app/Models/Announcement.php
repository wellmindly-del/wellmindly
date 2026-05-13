<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
			'description',
			'image',
			'status',
			'title',
			'college_id',
			'particular_college',
			'user_detail_ids',
		    'added_by',
		    'announcement_id',
    ];

    protected $casts = [ 
        'user_detail_ids' => 'array',
    ]; 
} 
   