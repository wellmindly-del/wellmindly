<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Therapist;

class TherapistAvailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'therapist_id',
        'day_name',
        'start_time',
        'end_time',
        'is_available',
    ];

    public function therapist()
    {
        return $this->belongsTo(Therapist::class);
    }
}