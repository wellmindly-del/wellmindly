<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserDetail extends Model
{
    use HasFactory;
    protected $table = 'user_details';
    protected $fillable = [
                'full_name',
				'nick_name',
                'profile_photo',
                'gender',
                'dob',

                'user_id',
                'phone_number',
                'preferred_contact',

                'city',
                'state',
                'country',
                'online_method',

                'looking_for',
                'concerns',
                'therapist_gender',
                'therapist_lang',
                'preferred_session_mode',
                'budget',

                'preferred_days',
                'time_slot',

                'current_medications',
                'prev_therapy_details',
                'prev_therapy_experience',

                'emergency_name',
                'emergency_phone',
                'emergency_relation',

                'notifications',
				'status',
				'is_student',
				'university_id',
				'added_by',
				'age',
				'nationality',
				'student_status',
				'education_level',
				'year_of_study',
				'field_of_study',
				'living_arrangement',
				'language_preference',
				'physical_history',
				'mental_history'
				
     ];

 
      /**
     * Relation with User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
	
	// App\Models\UserDetail.php

public function college()
{
    return $this->belongsTo(College::class, 'university_id', 'id');
}

    
 
}
