<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CounselingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'counselor_id',
        'university_id',
        'scheduled_at',
        'session_mode',
        'meeting_link',
        'notes',
        'status',
        'consent_reconfirmed',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'consent_reconfirmed' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function counselor()
    {
        return $this->belongsTo(Counselor::class);
    }

    public function university()
    {
        return $this->belongsTo(College::class, 'university_id');
    }
}
