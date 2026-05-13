<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerReview extends Model
{
    protected $table = 'customer_reviews';

    protected $fillable = [
        'booking_id',
        'therapist_id',
        'customer_id',
        'rating',
        'comment',
    ];

    public function booking()
    {
        return $this->belongsTo(TherapyBooking::class, 'booking_id');
    }

    public function therapist()
    {
        return $this->belongsTo(User::class, 'therapist_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}