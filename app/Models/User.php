<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
		'full_name',
		'nick_name',
		'phone',
		'address_line1',
		'address_line2',
		
		'state',
		'postal_code',
		'billing_email',
		'country',
        'password',
        'role',
		'is_student',
		'university_id',
		'added_by',
		'risk_level',
		'first_login_popup',
		'onboarding_step',
		'onboarding_completed',
		'is_active'
    ];
 
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }
    
    public function detail()
    {
        return $this->hasOne(UserDetail::class, 'user_id');
    }
	



     public function zoomdetail()
    {
        return $this->hasMany(ZoomMetting::class, 'user_id');
    }
   
    public function therepistdetail()
    {
        return $this->hasOne(TherapistDetails::class, 'user_id');
    }

    public function therapyBookings()
    {
        return $this->hasMany(TherapyBooking::class, 'customer_id');
    }

    /* Relationship with TherapyBooking where subscription was used
     */
    public function subscriptionUsageBookings()
    {
        return $this->hasMany(TherapyBooking::class, 'customer_id')
                    ->where('used_subscription', 1);
    }



	// App\Models\User.php
public function userDetail()
{
    return $this->hasOne(UserDetail::class, 'user_id', 'id');
}

public function university()
{
    return $this->belongsTo(College::class, 'university_id');
}

public function consents()
{
    return $this->hasMany(Consent::class);
}

public function demographic()
{
    return $this->hasOne(Demographic::class); 
}

public function assessments()
{
    return $this->hasMany(Assessment::class);
}


}
