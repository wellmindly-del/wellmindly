<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignLog extends Model
{
    use HasFactory;

    protected $table = 'campaign_logs';

    protected $fillable = [
        'user_id',
		'subscriber_id',
        'campaign_id',
        'email_sent_to',
        'mail', 
        'subject',
        'status',
        'message',
    ];

    /* ── Relationships ── */

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
	
	    public function subscriber()
    {
        return $this->belongsTo(NewsletterSubscriber::class, 'subscriber_id');  // 👈 add kiya
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    /* ── Scopes ── */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
