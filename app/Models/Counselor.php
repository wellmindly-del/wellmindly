<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Counselor extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'user_id',
        'specialization',
        'risk_supported',
        'availability',
        'status',
    ];

    protected $casts = [
        'availability' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function university()
    {
        return $this->belongsTo(College::class, 'university_id');
    }

    public function sessions()
    {
        return $this->hasMany(CounselingSession::class);
    }
}
