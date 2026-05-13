<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CouponEmail extends Model
{
    use HasFactory;

    protected $table = 'couponemail';  // tera table ka exact naam

    protected $fillable = [
        'email_sent_to',
        'user_id',
        'sent_at',
        'sent_by',
        'coupan_code',
        'coupan_id',
        'created_at',
        'updated_at',
    ];

    public $timestamps = false; // kyunki hum manually created_at, updated_at set kar rahe hain
}
