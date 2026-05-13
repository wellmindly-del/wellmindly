<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewEdit extends Model
{
    protected $table = 'review_edits';

    protected $fillable = [
        'booking_id',
        'review_type',
        'original_rating',
        'original_comment',
        'edited_rating',
        'edited_comment',
        'edited_by',
        'edit_reason',
    ];

    public function booking()
    {
        return $this->belongsTo(TherapyBooking::class, 'booking_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}