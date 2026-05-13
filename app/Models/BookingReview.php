<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingReview extends Model
{
    protected $fillable = [
        'booking_id',
        'customer_id',
        'therapist_id',
        'rating',
        'comment'
    ];
	

}
