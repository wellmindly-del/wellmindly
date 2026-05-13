<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TherapistEarning extends Model
{
    protected $fillable = [
        'rel_id', /* This is booking id or withdrawal id based on keyword */
        'therapist_id',
		'therapist_fee',
        'user_id',
        'service_id',
        'amount',
        'currency',
        'keyword',
		'payment_type'
    ];
	
	public function booking()
{
    return $this->belongsTo(\App\Models\TherapyBooking::class, 'rel_id', 'id');
}

public function userDetail()
{
    // TherapistEarning.user_id belongs to UserDetail.user_id
    return $this->belongsTo(UserDetail::class, 'user_id', 'user_id');
}

 public function customer()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

public function therapist()
{
    return $this->belongsTo(\App\Models\TherapistDetails::class, 'therapist_id', 'user_id');
}
}
