<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_title',
        'page_headline',
        'content',
        'display_image',
		'category_id',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
	
	public function category()
{
    return $this->belongsTo(BlogCategory::class, 'category_id');
}
}