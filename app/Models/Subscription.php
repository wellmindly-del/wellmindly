<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $table = 'subscriptions';

    protected $fillable = [
        'college_id',
        'start_date',
        'end_date',
        'max_students',
        'max_sessions_per_user',
        'price',
        'status',
		'subscription_code',
		 'subscription_code_id',
		'maximum_session_allowed'
    ];
	
	    public function subscriptionCode()
    {
        return $this->belongsTo(SubscriptionCode::class);
    }
	
	public function bookings()
{
    return $this->hasMany(TherapyBooking::class, 'subscription_code_id', 'id'); 
    // agar subscription_code_id integer hai
}


public function college()
{
    return $this->belongsTo(
        College::class,
        'college_id',
        'university_id'
    );
}


}
