<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // 👈 Laravel Auth base
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Notifications\Notifiable;

class College extends Authenticatable
{
	use HasFactory, Notifiable;


    protected $table = 'colleges';

    protected $fillable = [
        'college_name',
        'short_name',
        'college_code',
        'established_year',
        'college_type',
        'affiliated_university',
        'accreditation',
        'college_category',
        'official_email',
        'alternate_email',
        'phone',
        'alternate_phone',
        'website',
        'fax',
        'address_line1',
        'address_line2',
        'city',
        'district',
        'state',
        'country',
        'pincode',
        'university_id',
        'is_student',
        'username',
        'password',
        'role',
		'email_suffix',
        'login_status',
        'college_logo',
        'affiliation_certificate',
        'accreditation_certificate',
        'college_status',
        'remarks',
		  'two_factor_enabled',
    'two_factor_otp',
    'two_factor_otp_expires_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'established_year' => 'integer',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function subscriptions()
    {
        // Note: third param should be 'id' (college primary key), not university_id
        return $this->hasMany(Subscription::class, 'college_id', 'id');
    }
}
