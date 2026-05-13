<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Demographic extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'age',
        'gender',
        'nationality',
        'student_status',
        'education_level',
        'year_of_study',
        'field_of_study',
        'living_arrangement',
        'language_preference',
        'physical_history',
        'mental_history',
		'full_name',
		'signature',
		'signature_date',
        'emergency_contact_name',
        'emergency_contact_location',
        'emergency_contact_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
