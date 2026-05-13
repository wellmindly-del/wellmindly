<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class TherapistDetails extends Model
{
     use HasFactory, Notifiable;
     
     protected $table = 'therapists';
     protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'profile_photo',
        'gender',
        'dob',
        'phone_number',
        'websitelink',
        
        'state',
		
		'billing_state',
		'billing_country',
		'full_name',
		'postal_code',
		'address_line1',
		'address_line2',
		'phone',
        'country',
		'billing_email',
        'online_method',
        'specialization',
        'qualification',
        'reg_no',
        'experience',
        'language',
        'mode_session',
        'session_duration',
        'availability',
        'fee',
		'wallet',
        'free_session',
        'bio',
        'therapy_style',
        'achievements',
        'certificates',
        'linkedin',
		'currency',
        'instagram',
        'facebook',
        'status',
        'aproovestatus',
        'user_id',
        'email',
    ];
	


   // 'email',
    /**
     * Relation with User
     */
   public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

    
    public function userdetail()
    {
        return $this->hasOne(User::class, 'user_id','id');
    }

    public function availabilities()
    {
        return $this->hasMany(TherapistAvailability::class, 'therapist_id', 'id');
    }

    public function getFullNameAttribute()
    {
        return implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name
        ]));
    }
	
	public function users()
{
    return $this->belongsTo(User::class, 'user_id');
}

	  public function bookings()
    {
        return $this->hasMany(TherapyBooking::class, 'therapist_id', 'user_id');
    }
	  public function service()
    {
        return $this->belongsTo(Service::class, 'services_id');
    }
	
	
	  public function therapyBookings()
    {
        return $this->hasManyThrough(
            TherapyBooking::class,
            TherapistDetails::class,
            'id', // Foreign key on Therapist table
            'therapist_id', // Foreign key on TherapyBooking table
            'therapist_id', // Local key on TherapistDetails table
            'id' // Local key on Therapist table
        );
    }


}
