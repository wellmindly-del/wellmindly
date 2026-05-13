<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ZoomMeeting extends Model
{
    use HasFactory;

    protected $table = 'zoom_meetings';

    protected $fillable = [
                    'user_id'.
                    'meeting_id',
                    'topic',
                    'agenda',
                    'start_url',
                    'join_url',
                    'password',
                    'start_time',
                    'duration',
                    'timezone',
                    'status',
                    'settings',
                    'color',
                    'start_time_h',
                    'start_date',
                    'booking_id',
                ];


       /**
     * Relation with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

           /**
     * Relation with booking
     */
    public function booking()
    {
        return $this->belongsTo(TherapyBooking::class,'booking_id','id');
    }
}
