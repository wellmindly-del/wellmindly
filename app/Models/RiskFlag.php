<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiskFlag extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'university_id',
        'level',
        'reason',
        'escalated_to_university',
        'escalated_at',
    ];

    protected $casts = [
        'escalated_to_university' => 'boolean',
        'escalated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function university()
    {
        return $this->belongsTo(College::class, 'university_id');
    }
}
