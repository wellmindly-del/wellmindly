<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class TherapyBooking extends Model
{
    use HasFactory;


    protected $fillable = [
        'customer_id',
        'therapist_id',
        'service_id',
        'meeting_date',
        'meeting_slot',
        'notes', 
        'status',
        'coupon_id',
		'service_image',
		'price', 
        'discount_percentage',
		'subscription_code_id',
		'used_subscription',
		'currency',
		'pay_link_date_time'
    ];

    protected $appends = [
        'final_price',
        'original_price',
        'discount_amount',
        'price_label',
    ];

    public function therapist()
    {
        return $this->belongsTo(User::class, 'therapist_id');
    }

    public function therapistDetails()
    {
        return $this->hasOne(TherapistDetails::class, 'user_id', 'therapist_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
	
	    public function customerDetails()
    {
        return $this->belongsTo(UserDetail::class, 'customer_id');
    }	
	
	public function userDetails()
{
    return $this->belongsTo(UserDetail::class, 'customer_id', 'user_id');
}


		public function review()
	{
		return $this->hasOne(BookingReview::class, 'booking_id');
	}

 
    public function coupon()
    {
        return $this->belongsTo(Coupan::class, 'coupon_id'); 
    }
 
    public function zoommetting()
    {
        return $this->hasOne(ZoomMeeting::class, 'booking_id', 'id');
    }

// App\Models\TherapyBooking.php
// App\Models\TherapyBooking.php
public function subscription()
{
    return $this->belongsTo( 
        Subscription::class,
        'subscription_code_id',   // FK
        'subscription_code'       // owner key
    );
}



public function subscriptionCode()
{
    return $this->belongsTo(SubscriptionCode::class, 'subscription_code_id', 'id');
}
// App\Models\Subscription.php
public function college()
{
    return $this->belongsTo(College::class, 'college_id', 'university_id');
}



	

    protected static function booted()
    { 
        static::created(function ($booking) {   
            if ($booking->coupon_id) {
                $coupon = \App\Models\Coupan::where('code',$booking->coupon_id)->first();
                if ($coupon && $coupon->used_count < $coupon->usage_limit) {
                    $coupon->incrementUsage();
                }
            }
        });
    }

    // Always return original base price
    public function getOriginalPriceAttribute()
    {
        return (float) $this->price;
    }

    // Calculate discount amount
    public function getDiscountAmountAttribute()
    {
        if ($this->used_subscription == 1 && $this->subscription) {
            return (float) $this->price; // 100% covered by subscription
        }

        if ($this->discount_percentage) {
            return round($this->price * ($this->discount_percentage / 100), 2);
        }

        return 0;
    }

    // Final payable price
    public function getFinalPriceAttribute()
    {
        if ($this->used_subscription == 1 && $this->subscription) {
            return 0.00;
        }

        return max(0, round(
            $this->price - $this->discount_amount,
            2
        ));
    }

    // Nice human label
    public function getPriceLabelAttribute()
    {
        if ($this->used_subscription == 1 && $this->subscription) {
            return 'Covered by Subscription';
        }

        if ($this->discount_percentage) {
            return "{$this->discount_percentage}% Discount Applied";
        }

        return 'No Discount';
    }

    public function stripeTransactions()
    {
        return $this->hasMany(StripeTransaction::class, 'booking_id');
    }

    public function stripeTransaction()
    {
        return $this->hasOne(StripeTransaction::class, 'booking_id')->latest();
    }

    public function payments()
    {
        return $this->hasMany(Payments::class, 'booking_id');
    }

    public function payment()
    {
        return $this->hasOne(Payments::class, 'booking_id')->latest();
    }
	
	public function customerReview()
	{
		return $this->hasOne(\App\Models\CustomerReview::class, 'booking_id');
	}
	
	// Customer review edit history
public function customerReviewEdits()
{
    return $this->hasMany(\App\Models\ReviewEdit::class, 'booking_id')
                ->where('review_type', 'customer')
                ->latest();
}

// Therapist review edit history
public function therapistReviewEdits()
{
    return $this->hasMany(\App\Models\ReviewEdit::class, 'booking_id')
                ->where('review_type', 'therapist')
                ->latest();
}
    

}
