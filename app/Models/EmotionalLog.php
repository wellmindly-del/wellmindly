<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmotionalLog extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'user_id',
        'emotion',
        'mood_score',
        'primary_concern',
        'impact_level',
        'reflection',
    ];
 
    protected $casts = [
        'mood_score' => 'integer',
    ];
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}