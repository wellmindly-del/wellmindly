<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmotionalCheckin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mood',
        'feelings',
        'body_tension',
        'energy_level',
        'capacity_label',
        'grounding_taken',
    ];

    protected $casts = [
        'feelings' => 'array',
        'body_tension' => 'array',
        'grounding_taken' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
