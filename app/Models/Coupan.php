<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupan extends Model
{
    use HasFactory;

    protected $table = 'coupons';
    protected $fillable = [
        'user_id',
        'code',
        'start_date',
        'end_date',
        'discount_percent',
        'usage_limit',
        'used_count',
        'created_by',
        'status',
		'once_per_user',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1)
                     ->where(function ($q) {
                         $q->whereNull('start_date')
                           ->orWhere('start_date', '<=', now());
                     })
                     ->where(function ($q) {
                         $q->whereNull('end_date')
                           ->orWhere('end_date', '>=', now());
                     });
    }
    
    // Relationship if coupon is applied to multiple orders
    public function orders()
    {
        return $this->hasMany(TherapyBooking::class, 'coupon_id');
    }


    // Increment used_count safely
    public function incrementUsage()
    {
        $this->increment('used_count');
    }
    

    public function hasUserUsed($userId,$coupan)
    {
        return TherapyBooking::where(['customer_id' => $userId,'coupon_id'=>$coupan])->exists();
    }


}
