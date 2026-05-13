<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MeetingSummary extends Model
{
    use HasFactory;

    protected $table = 'meeting_summaries';

    protected $fillable = [
        'meeting_id',
        'zoom_meeting_id',
        'transcript',
        'summary',
        'tldr',
        'action_items',
        'decisions',
        'key_points',
        'transcript_file_path',
        'summary_txt_path',
        'summary_pdf_path',
        'status',
        'error_message',
    ];

    protected $casts = [
        'action_items' => 'array',
        'decisions' => 'array',
        'key_points' => 'array',
    ];

    /**
     * Relation with ZoomMeeting
     */
    public function zoomMeeting()
    {
        return $this->belongsTo(ZoomMeeting::class, 'zoom_meeting_id');
    }

    /**
     * Get zoom meeting by meeting_id string
     */
    public function getZoomMeetingByMeetingId()
    {
        return ZoomMeeting::where('meeting_id', $this->meeting_id)->first();
    }
}

