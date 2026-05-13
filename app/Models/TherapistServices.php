<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class TherapistServices extends Model
{
     use HasFactory, Notifiable;
     
     protected $table = 'therapist_services';
     protected $fillable = [
        'therapist_id',
        'services_id',
        'status'
    ];


    /**
     * Relation with User
     */
    public function user()
    {
        return $this->belongsTo(User::class,'therapist_id','id');
    }
    
    public function serviceDetails()
    {
        return $this->hasOne(Service::class, 'id','services_id');
    }
    public function therapist()
    {
        return $this->belongsTo(TherapistDetails::class,'therapist_id','user_id');
    }
}
